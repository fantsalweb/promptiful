<?php

namespace App\Controllers;

use App\Libraries\MethodologyService;
use App\Models\AiToolModel;
use App\Models\PromptCategoryAiToolModel;
use App\Models\PromptCategoryModalityModel;
use App\Models\PromptCategoryModel;
use App\Models\PromptCategoryRuleModel;
use App\Models\PromptParameterModel;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Model;

/**
 * Panel CRUD para que el superadmin administre la metodología oficial de Promptiful (/admin/methodology).
 */
class AdminMethodology extends BaseController
{
    public function index(): string
    {
        $catModel  = new PromptCategoryModel();
        $modModel  = new PromptCategoryModalityModel();
        $paramModel = new PromptParameterModel();
        $ruleModel = new PromptCategoryRuleModel();
        $aiModel   = new AiToolModel();
        $relModel  = new PromptCategoryAiToolModel();

        $categories = $catModel->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        $modalities = $modModel->orderBy('category_id', 'ASC')->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        $parameters = $paramModel->orderBy('category_id', 'ASC')->orderBy('modality_id', 'ASC')->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        $rules      = $ruleModel->orderBy('category_id', 'ASC')->orderBy('modality_id', 'ASC')->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        $aiTools    = $aiModel->orderBy('name', 'ASC')->orderBy('id', 'ASC')->findAll();
        $relations  = $relModel->orderBy('category_id', 'ASC')->orderBy('modality_id', 'ASC')->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->findAll();

        $recentReg = (new VisitorAnalyticsModel())->countRecentConversions();
        $userEmail = (string) (session()->get('user_email') ?? '');

        return view('admin/methodology', [
            'categories'     => $categories,
            'modalities'     => $modalities,
            'parameters'     => $parameters,
            'rules'          => $rules,
            'aiTools'        => $aiTools,
            'relations'      => $relations,
            'userEmail'      => $userEmail,
            'adminUrl'       => site_url('admin'),
            'usersUrl'       => site_url('admin/users'),
            'analyticsUrl'   => site_url('admin/analytics'),
            'methodologyUrl' => site_url('admin/methodology'),
            'recentRegCount' => $recentReg,
            'logoutUrl'      => site_url('logout'),
            'csrf'           => csrf_hash(),
            'csrfHeader'     => csrf_header(),
            'enums'          => [
                'origins'      => MethodologyService::METHODOLOGY_ORIGINS,
                'priorities'   => MethodologyService::PRIORITIES,
                'captureModes' => MethodologyService::CAPTURE_MODES,
                'inputTypes'   => MethodologyService::INPUT_TYPES,
                'ruleTypes'    => MethodologyService::RULE_TYPES,
                'toolTypes'    => MethodologyService::TOOL_TYPES,
            ],
        ]);
    }

    public function save(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Cuerpo JSON inválido.');
        }

        $entity = (string) ($payload['entity'] ?? '');
        $id     = isset($payload['id']) && (int) $payload['id'] > 0 ? (int) $payload['id'] : null;

        return match ($entity) {
            'category'       => $this->saveCategory($id, $payload),
            'modality'       => $this->saveModality($id, $payload),
            'parameter'      => $this->saveParameter($id, $payload),
            'rule'           => $this->saveRule($id, $payload),
            'ai_tool'        => $this->saveAiTool($id, $payload),
            'recommendation' => $this->saveRecommendation($id, $payload),
            default          => $this->jsonError('Entidad desconocida.'),
        };
    }

    public function toggleActive(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Cuerpo JSON inválido.');
        }

        $entity  = (string) ($payload['entity'] ?? '');
        $id      = (int) ($payload['id'] ?? 0);
        $preview = ! empty($payload['preview']);
        $model   = $this->resolveModel($entity);
        if (! $model || $id <= 0) {
            return $this->jsonError('Registro no válido.');
        }

        $row = $model->find($id);
        if (! is_array($row)) {
            return $this->jsonError('Registro no encontrado.', 404);
        }

        $newState = ((int) ($row['is_active'] ?? 1)) === 1 ? 0 : 1;

        if (! in_array($entity, ['category', 'modality'], true)) {
            if ($preview) {
                return $this->response->setJSON(['ok' => true, 'preview' => true, 'new_state' => $newState, 'counts' => []]);
            }
            $model->update($id, ['is_active' => $newState]);

            return $this->response->setJSON(['ok' => true, 'is_active' => $newState]);
        }

        $cascade = $this->computeCascade($entity, $id, $newState);
        if ($preview) {
            return $this->response->setJSON([
                'ok'        => true,
                'preview'   => true,
                'new_state' => $newState,
                'counts'    => $cascade['counts'],
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $model->update($id, ['is_active' => $newState]);
        $this->applyCascade($entity, $id, $newState, $cascade['aiToolIds']);
        $db->transComplete();

        return $this->response->setJSON([
            'ok'        => true,
            'is_active' => $newState,
            'counts'    => $cascade['counts'],
        ]);
    }

    /**
     * Calcula cuántos hijos y herramientas IA se verían afectados al activar/desactivar una categoría o modalidad.
     *
     * @return array{counts:array<string,int>,aiToolIds:list<int>}
     */
    private function computeCascade(string $entity, int $id, int $newState): array
    {
        $col      = $entity === 'category' ? 'category_id' : 'modality_id';
        $modModel = new PromptCategoryModalityModel();
        $parModel = new PromptParameterModel();
        $rulModel = new PromptCategoryRuleModel();
        $recModel = new PromptCategoryAiToolModel();
        $aiModel  = new AiToolModel();

        $modalitiesCount = $entity === 'category'
            ? (int) $modModel->where('category_id', $id)->where('is_active !=', $newState)->countAllResults()
            : 0;
        $parametersCount = (int) $parModel->where($col, $id)->where('is_active !=', $newState)->countAllResults();
        $rulesCount      = (int) $rulModel->where($col, $id)->where('is_active !=', $newState)->countAllResults();
        $recsCount       = (int) $recModel->where($col, $id)->where('is_active !=', $newState)->countAllResults();

        $linkedRecs  = $recModel->select('ai_tool_id')->where($col, $id)->findAll();
        $candidateIds = array_values(array_unique(array_map(
            static fn (array $r): int => (int) $r['ai_tool_id'],
            $linkedRecs
        )));

        $aiToolIds = [];
        if ($candidateIds !== []) {
            if ($newState === 0) {
                $db = \Config\Database::connect();
                foreach ($candidateIds as $toolId) {
                    $tool = $aiModel->find($toolId);
                    if (! is_array($tool) || (int) ($tool['is_active'] ?? 0) !== 1) {
                        continue;
                    }
                    $otherQ = $db->table('prompt_category_ai_tools r')
                        ->join('prompt_categories c', 'c.id = r.category_id', 'inner')
                        ->where('r.ai_tool_id', $toolId)
                        ->where('r.is_active', 1)
                        ->where('c.is_active', 1);
                    if ($entity === 'category') {
                        $otherQ->where('r.category_id !=', $id);
                    } else {
                        $otherQ->groupStart()
                            ->where('r.modality_id IS NULL', null, false)
                            ->orWhere('r.modality_id !=', $id)
                            ->groupEnd();
                    }
                    $otherActive = $otherQ->countAllResults();
                    if ($otherActive === 0) {
                        $aiToolIds[] = $toolId;
                    }
                }
            } else {
                foreach ($candidateIds as $toolId) {
                    $tool = $aiModel->find($toolId);
                    if (is_array($tool) && (int) ($tool['is_active'] ?? 1) === 0) {
                        $aiToolIds[] = $toolId;
                    }
                }
            }
        }

        return [
            'counts' => [
                'modalities'      => $modalitiesCount,
                'parameters'      => $parametersCount,
                'rules'           => $rulesCount,
                'recommendations' => $recsCount,
                'ai_tools'        => count($aiToolIds),
            ],
            'aiToolIds' => $aiToolIds,
        ];
    }

    /**
     * Aplica en cascada el cambio de is_active sobre hijos y herramientas IA exclusivas.
     *
     * @param list<int> $aiToolIds
     */
    private function applyCascade(string $entity, int $id, int $newState, array $aiToolIds): void
    {
        $col = $entity === 'category' ? 'category_id' : 'modality_id';
        $db  = \Config\Database::connect();

        if ($entity === 'category') {
            $db->table('prompt_category_modalities')->where('category_id', $id)->update(['is_active' => $newState]);
        }
        $db->table('prompt_parameters')->where($col, $id)->update(['is_active' => $newState]);
        $db->table('prompt_category_rules')->where($col, $id)->update(['is_active' => $newState]);
        $db->table('prompt_category_ai_tools')->where($col, $id)->update(['is_active' => $newState]);

        if ($aiToolIds !== []) {
            $db->table('ai_tools')->whereIn('id', $aiToolIds)->update(['is_active' => $newState]);
        }
    }

    public function reorder(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Cuerpo JSON inválido.');
        }

        $entity    = (string) ($payload['entity'] ?? '');
        $id        = (int) ($payload['id'] ?? 0);
        $direction = (string) ($payload['direction'] ?? '');

        if (! in_array($entity, ['category', 'modality', 'parameter', 'rule', 'recommendation'], true)) {
            return $this->jsonError('Esta entidad no admite ordenación por display_order.');
        }

        $model = $this->resolveModel($entity);
        if (! $model || $id <= 0) {
            return $this->jsonError('Registro no encontrado.', 404);
        }

        $target = $model->find($id);
        if (! is_array($target)) {
            return $this->jsonError('Registro no encontrado.', 404);
        }

        if ($direction !== '') {
            if (! in_array($direction, ['up', 'down'], true)) {
                return $this->jsonError('Dirección de ordenación no válida.');
            }

            return $this->swapSiblingOrder($entity, $target, $direction);
        }

        $newOrder = max(0, (int) ($payload['display_order'] ?? 0));
        $model->update($id, ['display_order' => $newOrder]);

        return $this->response->setJSON(['ok' => true, 'display_order' => $newOrder]);
    }

    /**
     * Intercambia la posición de un registro con su vecino inmediato dentro del mismo grupo
     * (categoría / modalidad) y normaliza los display_order para evitar empates o huecos.
     *
     * @param array<string,mixed> $target
     */
    private function swapSiblingOrder(string $entity, array $target, string $direction): ResponseInterface
    {
        $siblingModel = $this->resolveModel($entity);
        if (! $siblingModel) {
            return $this->jsonError('Entidad no válida.');
        }

        if ($entity === 'modality') {
            $siblingModel->where('category_id', (int) $target['category_id']);
        } elseif (in_array($entity, ['parameter', 'rule', 'recommendation'], true)) {
            $siblingModel->where('category_id', (int) $target['category_id']);
            if (isset($target['modality_id']) && $target['modality_id'] !== null && $target['modality_id'] !== '') {
                $siblingModel->where('modality_id', (int) $target['modality_id']);
            } else {
                $siblingModel->where('modality_id IS NULL', null, false);
            }
        }

        $siblings = $siblingModel->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        $targetId = (int) $target['id'];

        $index = null;
        foreach ($siblings as $i => $row) {
            if ((int) $row['id'] === $targetId) {
                $index = $i;
                break;
            }
        }

        if ($index === null) {
            return $this->jsonError('Registro no encontrado.', 404);
        }

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;
        if ($swapIndex < 0 || $swapIndex >= count($siblings)) {
            return $this->response->setJSON([
                'ok'            => true,
                'changed'       => false,
                'display_order' => (int) ($target['display_order'] ?? 0),
            ]);
        }

        [$siblings[$index], $siblings[$swapIndex]] = [$siblings[$swapIndex], $siblings[$index]];

        $updateModel = $this->resolveModel($entity);
        $db          = $updateModel->db;
        $db->transStart();
        $newTargetOrder = (int) ($target['display_order'] ?? 0);
        foreach ($siblings as $pos => $row) {
            $desiredOrder = $pos + 1;
            $rowId        = (int) $row['id'];
            if ((int) ($row['display_order'] ?? 0) !== $desiredOrder) {
                $this->resolveModel($entity)->update($rowId, ['display_order' => $desiredOrder]);
            }
            if ($rowId === $targetId) {
                $newTargetOrder = $desiredOrder;
            }
        }
        $db->transComplete();

        return $this->response->setJSON([
            'ok'            => true,
            'changed'       => true,
            'display_order' => $newTargetOrder,
        ]);
    }

    public function delete(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Cuerpo JSON inválido.');
        }

        $entity = (string) ($payload['entity'] ?? '');
        $id     = (int) ($payload['id'] ?? 0);
        $model  = $this->resolveModel($entity);
        if (! $model || $id <= 0) {
            return $this->jsonError('Registro no válido.');
        }

        $row = $model->find($id);
        if (! is_array($row)) {
            return $this->jsonError('Registro no encontrado.', 404);
        }

        if ($entity === 'category') {
            $hasChildren = (new PromptCategoryModalityModel())->where('category_id', $id)->countAllResults() > 0
                || (new PromptParameterModel())->where('category_id', $id)->countAllResults() > 0
                || (new PromptCategoryRuleModel())->where('category_id', $id)->countAllResults() > 0
                || (new PromptCategoryAiToolModel())->where('category_id', $id)->countAllResults() > 0;
            if ($hasChildren) {
                return $this->jsonError('No se puede eliminar una categoría con elementos asociados. Desactívala con is_active.');
            }
        } elseif ($entity === 'modality') {
            $hasChildren = (new PromptParameterModel())->where('modality_id', $id)->countAllResults() > 0
                || (new PromptCategoryRuleModel())->where('modality_id', $id)->countAllResults() > 0
                || (new PromptCategoryAiToolModel())->where('modality_id', $id)->countAllResults() > 0;
            if ($hasChildren) {
                return $this->jsonError('No se puede eliminar una modalidad con elementos asociados. Desactívala con is_active.');
            }
        } elseif ($entity === 'ai_tool') {
            $used = (new PromptCategoryAiToolModel())->where('ai_tool_id', $id)->countAllResults() > 0;
            if ($used) {
                return $this->jsonError('Esta IA está recomendada en una o más categorías. Elimina antes sus recomendaciones o desactívala.');
            }
        }

        $model->delete($id);

        return $this->response->setJSON(['ok' => true]);
    }

    private function saveCategory(?int $id, array $p): ResponseInterface
    {
        $code           = $this->cleanCode((string) ($p['code'] ?? ''));
        $name           = trim((string) ($p['name'] ?? ''));
        $description    = trim((string) ($p['description'] ?? ''));
        $exampleQuote   = trim((string) ($p['example_quote'] ?? ''));
        $exampleExcerpt = trim((string) ($p['example_excerpt'] ?? ''));
        $origin         = trim((string) ($p['methodology_origin'] ?? 'promptiful'));
        $version        = trim((string) ($p['methodology_version'] ?? '1.0'));
        $order          = max(0, (int) ($p['display_order'] ?? 0));
        $isActive       = isset($p['is_active']) ? ((int) $p['is_active'] ? 1 : 0) : 1;

        if ($code === '' || $name === '') {
            return $this->jsonError('El código y el nombre son obligatorios.');
        }
        if (! in_array($origin, MethodologyService::METHODOLOGY_ORIGINS, true)) {
            return $this->jsonError('Origen metodológico no válido.');
        }

        $model = new PromptCategoryModel();
        $dup   = $model->where('code', $code)->first();
        if ($dup && (int) $dup['id'] !== (int) $id) {
            return $this->jsonError('Ya existe una categoría con ese código.');
        }

        $data = [
            'code'                => $code,
            'name'                => $name,
            'description'         => $description,
            'example_quote'       => $exampleQuote !== '' ? $exampleQuote : null,
            'example_excerpt'     => $exampleExcerpt !== '' ? $exampleExcerpt : null,
            'methodology_origin'  => $origin,
            'methodology_version' => $version !== '' ? $version : '1.0',
            'display_order'       => $order,
            'is_active'           => $isActive,
        ];

        return $this->persist($model, $id, $data);
    }

    private function saveModality(?int $id, array $p): ResponseInterface
    {
        $catId       = (int) ($p['category_id'] ?? 0);
        $code        = $this->cleanCode((string) ($p['code'] ?? ''));
        $name        = trim((string) ($p['name'] ?? ''));
        $description = trim((string) ($p['description'] ?? ''));
        $order       = max(0, (int) ($p['display_order'] ?? 0));
        $isActive    = isset($p['is_active']) ? ((int) $p['is_active'] ? 1 : 0) : 1;

        if ($catId <= 0 || ! (new PromptCategoryModel())->find($catId)) {
            return $this->jsonError('Categoría no válida.');
        }
        if ($code === '' || $name === '') {
            return $this->jsonError('El código y el nombre son obligatorios.');
        }

        $model = new PromptCategoryModalityModel();
        $dup   = $model->where('category_id', $catId)->where('code', $code)->first();
        if ($dup && (int) $dup['id'] !== (int) $id) {
            return $this->jsonError('Ya existe una modalidad con ese código en la categoría.');
        }

        return $this->persist($model, $id, [
            'category_id'   => $catId,
            'code'          => $code,
            'name'          => $name,
            'description'   => $description,
            'display_order' => $order,
            'is_active'     => $isActive,
        ]);
    }

    private function saveParameter(?int $id, array $p): ResponseInterface
    {
        $catId       = (int) ($p['category_id'] ?? 0);
        $modId       = isset($p['modality_id']) && (int) $p['modality_id'] > 0 ? (int) $p['modality_id'] : null;
        $code        = $this->cleanCode((string) ($p['code'] ?? ''));
        $name        = trim((string) ($p['name'] ?? ''));
        $description = trim((string) ($p['description'] ?? ''));
        $priority    = (string) ($p['priority'] ?? 'optional');
        $captureMode = (string) ($p['capture_mode'] ?? 'user');
        $inputType   = (string) ($p['input_type'] ?? 'text');
        $sectionKey  = $this->cleanCode((string) ($p['prompt_section_key'] ?? $code));
        $legacyKey   = trim((string) ($p['legacy_key'] ?? ''));
        $order       = max(0, (int) ($p['display_order'] ?? 0));
        $isActive    = isset($p['is_active']) ? ((int) $p['is_active'] ? 1 : 0) : 1;

        if ($catId <= 0 || ! (new PromptCategoryModel())->find($catId)) {
            return $this->jsonError('Categoría no válida.');
        }
        if ($modId !== null) {
            $mod = (new PromptCategoryModalityModel())->find($modId);
            if (! $mod || (int) $mod['category_id'] !== $catId) {
                return $this->jsonError('La modalidad no pertenece a la categoría seleccionada.');
            }
        }
        if ($code === '' || $name === '' || $description === '') {
            return $this->jsonError('Código, nombre y descripción son obligatorios.');
        }
        if (! in_array($priority, MethodologyService::PRIORITIES, true)) {
            return $this->jsonError('Prioridad no válida.');
        }
        if (! in_array($captureMode, MethodologyService::CAPTURE_MODES, true)) {
            return $this->jsonError('Modo de captura no válido.');
        }
        if (! in_array($inputType, MethodologyService::INPUT_TYPES, true)) {
            return $this->jsonError('Tipo de entrada no válido.');
        }

        $uiConfig        = $this->decodeOptionalJson($p['ui_config'] ?? null, 'ui_config');
        $conditionConfig = $this->decodeOptionalJson($p['condition_config'] ?? null, 'condition_config');
        if ($uiConfig === false || $conditionConfig === false) {
            return $this->jsonError('ui_config o condition_config no contiene JSON válido.');
        }

        $model = new PromptParameterModel();
        $dupQ  = $model->where('category_id', $catId)->where('code', $code);
        if ($modId === null) {
            $dupQ->where('modality_id IS NULL', null, false);
        } else {
            $dupQ->where('modality_id', $modId);
        }
        $dup = $dupQ->first();
        if ($dup && (int) $dup['id'] !== (int) $id) {
            return $this->jsonError('Ya existe un parámetro con ese código en esta categoría/modalidad.');
        }

        return $this->persist($model, $id, [
            'category_id'        => $catId,
            'modality_id'        => $modId,
            'code'               => $code,
            'name'               => $name,
            'description'        => $description,
            'priority'           => $priority,
            'capture_mode'       => $captureMode,
            'input_type'         => $inputType,
            'prompt_section_key' => $sectionKey !== '' ? $sectionKey : $code,
            'legacy_key'         => $legacyKey !== '' ? $legacyKey : null,
            'display_order'      => $order,
            'ui_config'          => $uiConfig,
            'condition_config'   => $conditionConfig,
            'is_active'          => $isActive,
        ]);
    }

    private function saveRule(?int $id, array $p): ResponseInterface
    {
        $catId       = (int) ($p['category_id'] ?? 0);
        $modId       = isset($p['modality_id']) && (int) $p['modality_id'] > 0 ? (int) $p['modality_id'] : null;
        $code        = $this->cleanCode((string) ($p['code'] ?? ''));
        $title       = trim((string) ($p['title'] ?? ''));
        $description = trim((string) ($p['description'] ?? ''));
        $ruleType    = (string) ($p['rule_type'] ?? 'generation');
        $order       = max(0, (int) ($p['display_order'] ?? 0));
        $isActive    = isset($p['is_active']) ? ((int) $p['is_active'] ? 1 : 0) : 1;

        if ($catId <= 0 || ! (new PromptCategoryModel())->find($catId)) {
            return $this->jsonError('Categoría no válida.');
        }
        if ($modId !== null) {
            $mod = (new PromptCategoryModalityModel())->find($modId);
            if (! $mod || (int) $mod['category_id'] !== $catId) {
                return $this->jsonError('La modalidad no pertenece a la categoría seleccionada.');
            }
        }
        if ($code === '' || $title === '' || $description === '') {
            return $this->jsonError('Código, título y descripción son obligatorios.');
        }
        if (! in_array($ruleType, MethodologyService::RULE_TYPES, true)) {
            return $this->jsonError('Tipo de regla no válido.');
        }

        $model = new PromptCategoryRuleModel();
        $dupQ  = $model->where('category_id', $catId)->where('code', $code);
        if ($modId === null) {
            $dupQ->where('modality_id IS NULL', null, false);
        } else {
            $dupQ->where('modality_id', $modId);
        }
        $dup = $dupQ->first();
        if ($dup && (int) $dup['id'] !== (int) $id) {
            return $this->jsonError('Ya existe una regla con ese código en esta categoría/modalidad.');
        }

        return $this->persist($model, $id, [
            'category_id'   => $catId,
            'modality_id'   => $modId,
            'code'          => $code,
            'title'         => $title,
            'description'   => $description,
            'rule_type'     => $ruleType,
            'display_order' => $order,
            'is_active'     => $isActive,
        ]);
    }

    private function saveAiTool(?int $id, array $p): ResponseInterface
    {
        $code        = $this->cleanCode((string) ($p['code'] ?? ''));
        $name        = trim((string) ($p['name'] ?? ''));
        $description = trim((string) ($p['description'] ?? ''));
        $websiteUrl  = trim((string) ($p['website_url'] ?? ''));
        $toolType    = (string) ($p['tool_type'] ?? 'llm');
        $isActive    = isset($p['is_active']) ? ((int) $p['is_active'] ? 1 : 0) : 1;

        if ($code === '' || $name === '' || $description === '') {
            return $this->jsonError('Código, nombre y descripción son obligatorios.');
        }
        if (! in_array($toolType, MethodologyService::TOOL_TYPES, true)) {
            return $this->jsonError('Tipo de herramienta no válido.');
        }

        $model = new AiToolModel();
        $dup   = $model->where('code', $code)->first();
        if ($dup && (int) $dup['id'] !== (int) $id) {
            return $this->jsonError('Ya existe una herramienta IA con ese código.');
        }

        return $this->persist($model, $id, [
            'code'        => $code,
            'name'        => $name,
            'description' => $description,
            'website_url' => $websiteUrl !== '' ? $websiteUrl : null,
            'tool_type'   => $toolType,
            'is_active'   => $isActive,
        ]);
    }

    private function saveRecommendation(?int $id, array $p): ResponseInterface
    {
        $catId    = (int) ($p['category_id'] ?? 0);
        $modId    = isset($p['modality_id']) && (int) $p['modality_id'] > 0 ? (int) $p['modality_id'] : null;
        $toolId   = (int) ($p['ai_tool_id'] ?? 0);
        $note     = trim((string) ($p['recommendation_note'] ?? ''));
        $order    = max(0, (int) ($p['display_order'] ?? 0));
        $isActive = isset($p['is_active']) ? ((int) $p['is_active'] ? 1 : 0) : 1;

        if ($catId <= 0 || ! (new PromptCategoryModel())->find($catId)) {
            return $this->jsonError('Categoría no válida.');
        }
        if ($modId !== null) {
            $mod = (new PromptCategoryModalityModel())->find($modId);
            if (! $mod || (int) $mod['category_id'] !== $catId) {
                return $this->jsonError('La modalidad no pertenece a la categoría seleccionada.');
            }
        }
        if ($toolId <= 0 || ! (new AiToolModel())->find($toolId)) {
            return $this->jsonError('Herramienta IA no válida.');
        }
        if ($note === '') {
            return $this->jsonError('El motivo de recomendación es obligatorio.');
        }

        $model = new PromptCategoryAiToolModel();
        $dupQ  = $model->where('category_id', $catId)->where('ai_tool_id', $toolId);
        if ($modId === null) {
            $dupQ->where('modality_id IS NULL', null, false);
        } else {
            $dupQ->where('modality_id', $modId);
        }
        $dup = $dupQ->first();
        if ($dup && (int) $dup['id'] !== (int) $id) {
            return $this->jsonError('Esta herramienta ya está recomendada en esta categoría/modalidad.');
        }

        return $this->persist($model, $id, [
            'category_id'         => $catId,
            'modality_id'         => $modId,
            'ai_tool_id'          => $toolId,
            'recommendation_note' => $note,
            'display_order'       => $order,
            'is_active'           => $isActive,
        ]);
    }

    private function persist(Model $model, ?int $id, array $data): ResponseInterface
    {
        if ($id !== null) {
            if (! $model->find($id)) {
                return $this->jsonError('Registro no encontrado.', 404);
            }
            $model->update($id, $data);

            return $this->response->setJSON(['ok' => true, 'id' => $id]);
        }

        $newId = $model->insert($data, true);

        return $this->response->setJSON(['ok' => true, 'id' => (int) $newId]);
    }

    private function resolveModel(string $entity): ?Model
    {
        return match ($entity) {
            'category'       => new PromptCategoryModel(),
            'modality'       => new PromptCategoryModalityModel(),
            'parameter'      => new PromptParameterModel(),
            'rule'           => new PromptCategoryRuleModel(),
            'ai_tool'        => new AiToolModel(),
            'recommendation' => new PromptCategoryAiToolModel(),
            default          => null,
        };
    }

    private function cleanCode(string $raw): string
    {
        $code = strtolower(trim($raw));
        $code = preg_replace('/[^a-z0-9_]+/', '_', $code) ?? '';

        return trim($code, '_');
    }

    /**
     * @param mixed $raw
     * @return array<string,mixed>|null|false
     */
    private function decodeOptionalJson(mixed $raw, string $field): array|null|false
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        if (is_array($raw)) {
            return $raw;
        }
        if (! is_string($raw)) {
            return false;
        }
        $trimmed = trim($raw);
        if ($trimmed === '') {
            return null;
        }
        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : false;
    }

    private function jsonError(string $message, int $status = 422): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON(['ok' => false, 'error' => $message]);
    }
}

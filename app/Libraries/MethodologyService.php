<?php

namespace App\Libraries;

use App\Models\AiToolModel;
use App\Models\PromptCategoryAiToolModel;
use App\Models\PromptCategoryModalityModel;
use App\Models\PromptCategoryModel;
use App\Models\PromptCategoryRuleModel;
use App\Models\PromptParameterModel;

/**
 * Repositorio/servicio centralizado para consultar la configuración metodológica de Promptiful.
 * Todas las consultas ordenan explícitamente por display_order ASC (nunca por id ni alfabéticamente).
 */
class MethodologyService
{
    public const PRIORITIES          = ['required', 'optional', 'conditional'];
    public const CAPTURE_MODES       = ['user', 'backend', 'mixed'];
    public const INPUT_TYPES         = ['text', 'textarea', 'select', 'multiselect', 'number', 'boolean', 'url', 'file', 'json'];
    public const RULE_TYPES          = ['generation', 'validation', 'conditional', 'technical', 'safety'];
    public const TOOL_TYPES          = ['llm', 'image', 'video', 'audio', 'code', 'app_builder'];
    public const METHODOLOGY_ORIGINS = ['course_reference', 'promptiful'];

    private PromptCategoryModel $categories;
    private PromptCategoryModalityModel $modalities;
    private PromptParameterModel $parameters;
    private PromptCategoryRuleModel $rules;
    private AiToolModel $aiTools;
    private PromptCategoryAiToolModel $categoryAiTools;

    public function __construct(
        ?PromptCategoryModel $categories = null,
        ?PromptCategoryModalityModel $modalities = null,
        ?PromptParameterModel $parameters = null,
        ?PromptCategoryRuleModel $rules = null,
        ?AiToolModel $aiTools = null,
        ?PromptCategoryAiToolModel $categoryAiTools = null
    ) {
        $this->categories      = $categories ?? new PromptCategoryModel();
        $this->modalities      = $modalities ?? new PromptCategoryModalityModel();
        $this->parameters      = $parameters ?? new PromptParameterModel();
        $this->rules           = $rules ?? new PromptCategoryRuleModel();
        $this->aiTools         = $aiTools ?? new AiToolModel();
        $this->categoryAiTools = $categoryAiTools ?? new PromptCategoryAiToolModel();
    }

    /**
     * 1. Obtener todas las categorías ordenadas por display_order ASC.
     *
     * @return list<array<string,mixed>>
     */
    public function getCategories(bool $onlyActive = true): array
    {
        $builder = $this->categories->builder();
        if ($onlyActive) {
            $builder->where('is_active', 1);
        }

        return $builder->orderBy('display_order', 'ASC')->get()->getResultArray();
    }

    /**
     * 2. Obtener una categoría por su code.
     *
     * @return array<string,mixed>|null
     */
    public function getCategoryByCode(string $code, bool $onlyActive = true): ?array
    {
        $builder = $this->categories->builder()->where('code', $code);
        if ($onlyActive) {
            $builder->where('is_active', 1);
        }

        $row = $builder->get()->getRowArray();

        return is_array($row) ? $row : null;
    }

    /**
     * 3. Obtener las modalidades de una categoría ordenadas por display_order ASC.
     *
     * @return list<array<string,mixed>>
     */
    public function getModalities(string $categoryCode, bool $onlyActive = true): array
    {
        $cat = $this->getCategoryByCode($categoryCode, $onlyActive);
        if (! $cat) {
            return [];
        }

        $builder = $this->modalities->builder()->where('category_id', (int) $cat['id']);
        if ($onlyActive) {
            $builder->where('is_active', 1);
        }

        return $builder->orderBy('display_order', 'ASC')->get()->getResultArray();
    }

    /**
     * Obtener una modalidad concreta por categoría y código.
     *
     * @return array<string,mixed>|null
     */
    public function getModalityByCode(string $categoryCode, string $modalityCode, bool $onlyActive = true): ?array
    {
        $cat = $this->getCategoryByCode($categoryCode, $onlyActive);
        if (! $cat) {
            return null;
        }

        $builder = $this->modalities->builder()
            ->where('category_id', (int) $cat['id'])
            ->where('code', $modalityCode);
        if ($onlyActive) {
            $builder->where('is_active', 1);
        }

        $row = $builder->get()->getRowArray();

        return is_array($row) ? $row : null;
    }

    /**
     * 4, 5, 10, 11. Obtener parámetros ordenados por display_order ASC,
     * filtrables por modalidad, prioridad y capture_mode.
     *
     * @return list<array<string,mixed>>
     */
    public function getParameters(
        string $categoryCode,
        ?string $modalityCode = null,
        ?string $priority = null,
        ?string $captureMode = null,
        bool $onlyActive = true
    ): array {
        $cat = $this->getCategoryByCode($categoryCode, $onlyActive);
        if (! $cat) {
            return [];
        }

        $modId = null;
        if ($modalityCode !== null) {
            $mod = $this->getModalityByCode($categoryCode, $modalityCode, $onlyActive);
            if (! $mod) {
                return [];
            }
            $modId = (int) $mod['id'];
        }

        $q = $this->parameters->where('category_id', (int) $cat['id']);
        if ($modId !== null) {
            $q->where('modality_id', $modId);
        } else {
            $q->where('modality_id IS NULL', null, false);
        }

        if ($onlyActive) {
            $q->where('is_active', 1);
        }
        if ($priority !== null) {
            $q->where('priority', $priority);
        }
        if ($captureMode !== null) {
            $q->where('capture_mode', $captureMode);
        }

        return $q->orderBy('display_order', 'ASC')->findAll();
    }

    /**
     * 6, 7. Obtener reglas particulares de una categoría o modalidad ordenadas por display_order ASC.
     *
     * @return list<array<string,mixed>>
     */
    public function getRules(
        string $categoryCode,
        ?string $modalityCode = null,
        ?string $ruleType = null,
        bool $onlyActive = true
    ): array {
        $cat = $this->getCategoryByCode($categoryCode, $onlyActive);
        if (! $cat) {
            return [];
        }

        $modId = null;
        if ($modalityCode !== null) {
            $mod = $this->getModalityByCode($categoryCode, $modalityCode, $onlyActive);
            if (! $mod) {
                return [];
            }
            $modId = (int) $mod['id'];
        }

        $builder = $this->rules->builder()->where('category_id', (int) $cat['id']);
        if ($modId !== null) {
            $builder->where('modality_id', $modId);
        } else {
            $builder->where('modality_id IS NULL', null, false);
        }

        if ($onlyActive) {
            $builder->where('is_active', 1);
        }
        if ($ruleType !== null) {
            $builder->where('rule_type', $ruleType);
        }

        return $builder->orderBy('display_order', 'ASC')->get()->getResultArray();
    }

    /**
     * 8, 9. Obtener las IAs recomendadas para una categoría o modalidad ordenadas por display_order ASC.
     * Las recomendaciones de una modalidad nunca se mezclan con las generales de categoría.
     *
     * @return list<array<string,mixed>>
     */
    public function getRecommendedAiTools(
        string $categoryCode,
        ?string $modalityCode = null,
        bool $onlyActive = true
    ): array {
        $cat = $this->getCategoryByCode($categoryCode, $onlyActive);
        if (! $cat) {
            return [];
        }

        $modId = null;
        if ($modalityCode !== null) {
            $mod = $this->getModalityByCode($categoryCode, $modalityCode, $onlyActive);
            if (! $mod) {
                return [];
            }
            $modId = (int) $mod['id'];
        }

        $builder = $this->categoryAiTools->builder()
            ->select('prompt_category_ai_tools.*, ai_tools.code AS tool_code, ai_tools.name AS tool_name, ai_tools.description AS tool_description, ai_tools.website_url, ai_tools.tool_type')
            ->join('ai_tools', 'ai_tools.id = prompt_category_ai_tools.ai_tool_id', 'inner')
            ->where('prompt_category_ai_tools.category_id', (int) $cat['id']);

        if ($modId !== null) {
            $builder->where('prompt_category_ai_tools.modality_id', $modId);
        } else {
            $builder->where('prompt_category_ai_tools.modality_id IS NULL', null, false);
        }

        if ($onlyActive) {
            $builder->where('prompt_category_ai_tools.is_active', 1);
            $builder->where('ai_tools.is_active', 1);
        }

        return $builder->orderBy('prompt_category_ai_tools.display_order', 'ASC')->get()->getResultArray();
    }

    /**
     * Obtener el catálogo centralizado de herramientas de IA.
     *
     * @return list<array<string,mixed>>
     */
    public function getAllAiTools(bool $onlyActive = true): array
    {
        $builder = $this->aiTools->builder();
        if ($onlyActive) {
            $builder->where('is_active', 1);
        }

        return $builder->orderBy('name', 'ASC')->get()->getResultArray();
    }

    /**
     * Obtener el paquete completo de una categoría (y modalidad si se indica).
     *
     * @return array<string,mixed>|null
     */
    public function getCategoryBundle(string $categoryCode, ?string $modalityCode = null, bool $onlyActive = true): ?array
    {
        $cat = $this->getCategoryByCode($categoryCode, $onlyActive);
        if (! $cat) {
            return null;
        }

        $modalities = $this->getModalities($categoryCode, $onlyActive);

        return [
            'category'   => $cat,
            'modalities' => $modalities,
            'modality'   => $modalityCode !== null ? $this->getModalityByCode($categoryCode, $modalityCode, $onlyActive) : null,
            'parameters' => $this->getParameters($categoryCode, $modalityCode, null, null, $onlyActive),
            'rules'      => $this->getRules($categoryCode, $modalityCode, null, $onlyActive),
            'ai_tools'   => $this->getRecommendedAiTools($categoryCode, $modalityCode, $onlyActive),
        ];
    }
}

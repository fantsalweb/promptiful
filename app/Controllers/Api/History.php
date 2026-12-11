<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\SettingsService;
use App\Libraries\Visitor;
use App\Models\HistoryModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Promptiful;

/** Historial de prompts del usuario autenticado o visitante. GET /api/history lista; POST /api/history {action: add|update|delete|clear|get}. */
class History extends BaseController
{
    private const TYPES = ['texto', 'imagen', 'video', 'audio', 'datos', 'codigo', 'proyecto', 'otro'];

    public function index(): ResponseInterface
    {
        $userId = $this->currentUserId();
        $vid    = (new Visitor($this->request, $this->response))->id();

        return $this->items($userId, $vid, []);
    }

    public function action(): ResponseInterface
    {
        $cfg    = config(Promptiful::class);
        $input  = $this->request->getJSON(true);
        if (! is_array($input)) {
            return $this->fail('Petición no válida.', 400);
        }
        $action  = $this->str($input['action'] ?? '', 20);
        $userId  = $this->currentUserId();
        $visitor = new Visitor($this->request, $this->response, $cfg);
        $vid     = $visitor->id();
        if ($userId === null && $vid === null) {
            if ($action !== 'add') {
                return $this->items(null, null, []);          // sin cuenta ni cookie todavía no hay historial
            }
            $vid = $visitor->ensure();
        }

        $model = new HistoryModel();

        switch ($action) {
            case 'get':
                $item = $model->getForOwner($userId, $vid, $this->str($input['id'] ?? '', 32));

                return $item === null ? $this->fail('No encontrado.', 404) : $this->items($userId, $vid, ['item' => $item]);

            case 'add':
                $settings = (new SettingsService())->getQuotaConfig();
                $max      = $userId !== null
                    ? $settings[SettingsService::KEY_USER_HISTORY_MAX]
                    : $settings[SettingsService::KEY_VISITOR_HISTORY_MAX];
                if ($max <= 0) {
                    return $this->items($userId, $vid, ['id' => null, 'disabled' => true]);
                }

                $request = $this->str($input['request'] ?? '', 1500);
                $prompt  = $this->str($input['prompt'] ?? '', 20000);
                if ($request === '' || $prompt === '') {
                    return $this->fail('Datos incompletos.', 400);
                }
                $type = $this->str($input['type'] ?? '', 10);
                $id   = $model->addForOwner(
                    $userId,
                    $vid,
                    $request,
                    $prompt,
                    in_array($type, self::TYPES, true) ? $type : 'otro',
                    ! empty($input['fuentes']),
                    $this->cleanMessages($input['messages'] ?? [], $cfg),
                    $max,
                );

                return $this->items($userId, $vid, ['id' => $id]);

            case 'update':
                $changes = [];
                if (isset($input['title'])) {
                    $title = $this->str($input['title'], 120);
                    if ($title !== '') {
                        $changes['title'] = $title;
                    }
                }
                if (array_key_exists('fav', $input)) {
                    $changes['fav'] = $input['fav'] ? 1 : 0;
                }
                $touch = false;
                if (isset($input['prompt'])) {
                    $prompt = $this->str($input['prompt'], 20000);
                    if ($prompt !== '') {
                        $changes['prompt'] = $prompt;
                        $touch             = true;
                    }
                }
                if (isset($input['messages'])) {
                    $changes['messages'] = json_encode($this->cleanMessages($input['messages'], $cfg), JSON_UNESCAPED_UNICODE);
                    $touch               = true;
                }
                if ($touch) {
                    $changes['updated_at'] = time();
                }

                return $model->updateForOwner($userId, $vid, $this->str($input['id'] ?? '', 32), $changes)
                    ? $this->items($userId, $vid, [])
                    : $this->fail('No encontrado.', 404);

            case 'delete':
                $model->deleteForOwner($userId, $vid, $this->str($input['id'] ?? '', 32));

                return $this->items($userId, $vid, []);

            case 'clear':
                $model->clearForOwner($userId, $vid);

                return $this->items($userId, $vid, []);
        }

        return $this->fail('Acción no válida.', 400);
    }

    private function currentUserId(): ?int
    {
        $id = (int) (session()->get('user_id') ?? 0);

        return $id > 0 ? $id : null;
    }

    /** @param array<string,mixed> $extra */
    private function items(?int $userId, ?string $vid, array $extra): ResponseInterface
    {
        $items    = (new HistoryModel())->listForOwner($userId, $vid);
        $settings = (new SettingsService())->getQuotaConfig();
        $max      = $userId !== null
            ? $settings[SettingsService::KEY_USER_HISTORY_MAX]
            : $settings[SettingsService::KEY_VISITOR_HISTORY_MAX];

        return $this->response->setJSON(array_merge([
            'ok'          => true,
            'items'       => $items,
            'history_max' => $max,
        ], $extra));
    }

    private function fail(string $message, int $status): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON(['ok' => false, 'error' => $message]);
    }

    private function str(mixed $v, int $max): string
    {
        return mb_substr(trim(is_scalar($v) ? (string) $v : ''), 0, $max);
    }

    /** @return list<array{role:string,content:string}> */
    private function cleanMessages(mixed $m, Promptiful $cfg): array
    {
        if (! is_array($m)) {
            return [];
        }
        $res = [];
        foreach ($m as $x) {
            if (! is_array($x) || ! isset($x['role'], $x['content']) || ! is_string($x['content'])) {
                continue;
            }
            if (! in_array($x['role'], ['user', 'assistant'], true)) {
                continue;
            }
            $res[] = ['role' => $x['role'], 'content' => mb_substr($x['content'], 0, $cfg->maxCharsMessage)];
        }

        return array_slice($res, -$cfg->maxMessages);
    }
}

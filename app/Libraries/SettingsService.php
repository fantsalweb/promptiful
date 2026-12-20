<?php

namespace App\Libraries;

use App\Models\AppSettingModel;
use App\Models\UserModel;
use Config\Promptiful;

/**
 * Gestión centralizada de la configuración persistente en `app_settings`.
 * Inicializa valores faltantes desde Config\Promptiful (.env o valores por defecto)
 * y garantiza que los cambios del superadministrador prevalezcan.
 */
class SettingsService
{
    public const KEY_VISITOR_MAX         = 'visitor_max_generations';
    public const KEY_VISITOR_WINDOW      = 'visitor_window_days';
    public const KEY_IP_MAX              = 'ip_max_generations';
    public const KEY_USER_MAX            = 'user_max_generations';
    public const KEY_USER_PERIOD         = 'user_quota_period';
    public const KEY_VISITOR_HISTORY_MAX = 'visitor_history_max';
    public const KEY_USER_HISTORY_MAX    = 'user_history_max';
    public const KEY_DEEPSEEK_MAX_TOKENS = 'deepseek_max_tokens';

    public const PERIOD_MONTHLY = 'monthly';
    public const PERIOD_WEEKLY  = 'weekly';
    public const PERIOD_DAILY   = 'daily';

    public const ALLOWED_PERIODS = [
        self::PERIOD_MONTHLY => 'Mes natural',
        self::PERIOD_WEEKLY  => 'Semana natural (lunes a domingo)',
        self::PERIOD_DAILY   => 'Día natural',
    ];

    private AppSettingModel $model;
    private Promptiful $cfg;

    public function __construct(?AppSettingModel $model = null, ?Promptiful $cfg = null)
    {
        $this->model = $model ?? new AppSettingModel();
        $this->cfg   = $cfg ?? config(Promptiful::class);
    }

    /** @return array<string, string> */
    public function initialDefaults(): array
    {
        return [
            self::KEY_VISITOR_MAX         => (string) max(0, $this->cfg->trialPerVisitor),
            self::KEY_VISITOR_WINDOW      => (string) max(1, $this->cfg->trialWindowDays),
            self::KEY_IP_MAX              => (string) max(0, $this->cfg->trialPerIp),
            self::KEY_USER_MAX            => '20',
            self::KEY_USER_PERIOD         => self::PERIOD_MONTHLY,
            self::KEY_VISITOR_HISTORY_MAX => (string) max(0, $this->cfg->anonHistoryMax),
            self::KEY_USER_HISTORY_MAX    => '50',
            self::KEY_DEEPSEEK_MAX_TOKENS => (string) min(8192, max(1000, $this->cfg->maxTokens)),
        ];
    }

    public function ensureInitialized(): void
    {
        $defaults = $this->initialDefaults();
        $existing = $this->model->whereIn('setting_key', array_keys($defaults))->findAll();
        $present  = array_column($existing, 'setting_key');

        foreach ($defaults as $key => $value) {
            if (! in_array($key, $present, true)) {
                $this->model->insert([
                    'setting_key'   => $key,
                    'setting_value' => $value,
                    'updated_by'    => null,
                ]);
            }
        }
    }

    /**
     * @return array{
     *     visitor_max_generations:int,
     *     visitor_window_days:int,
     *     ip_max_generations:int,
     *     user_max_generations:int,
     *     user_quota_period:string,
     *     visitor_history_max:int,
     *     user_history_max:int
     * }
     */
    public function getQuotaConfig(): array
    {
        $this->ensureInitialized();
        $rows = $this->model->whereIn('setting_key', array_keys($this->initialDefaults()))->findAll();
        $map  = [];
        foreach ($rows as $row) {
            $map[(string) $row['setting_key']] = (string) $row['setting_value'];
        }

        $period = (string) ($map[self::KEY_USER_PERIOD] ?? self::PERIOD_MONTHLY);
        if (! array_key_exists($period, self::ALLOWED_PERIODS)) {
            $period = self::PERIOD_MONTHLY;
        }

        return [
            self::KEY_VISITOR_MAX         => max(0, (int) ($map[self::KEY_VISITOR_MAX] ?? 5)),
            self::KEY_VISITOR_WINDOW      => max(1, (int) ($map[self::KEY_VISITOR_WINDOW] ?? 30)),
            self::KEY_IP_MAX              => max(0, (int) ($map[self::KEY_IP_MAX] ?? 15)),
            self::KEY_USER_MAX            => max(0, (int) ($map[self::KEY_USER_MAX] ?? 20)),
            self::KEY_USER_PERIOD         => $period,
            self::KEY_VISITOR_HISTORY_MAX => max(0, (int) ($map[self::KEY_VISITOR_HISTORY_MAX] ?? 5)),
            self::KEY_USER_HISTORY_MAX    => max(0, (int) ($map[self::KEY_USER_HISTORY_MAX] ?? 50)),
            self::KEY_DEEPSEEK_MAX_TOKENS => min(8192, max(1000, (int) ($map[self::KEY_DEEPSEEK_MAX_TOKENS] ?? $this->cfg->maxTokens))),
        ];
    }

    /**
     * Devuelve todas las claves con su valor, fecha de modificación y email del superadmin.
     *
     * @return array<string, array{value:string,updated_at:?string,updated_by:?int,updated_by_email:?string}>
     */
    public function getAllWithMeta(): array
    {
        $this->ensureInitialized();
        $rows = $this->model->whereIn('setting_key', array_keys($this->initialDefaults()))->findAll();

        $userIds = array_values(array_unique(array_filter(array_map(
            static fn (array $r): int => (int) ($r['updated_by'] ?? 0),
            $rows
        ))));

        $emails = [];
        if ($userIds !== []) {
            foreach ((new UserModel())->whereIn('id', $userIds)->findAll() as $u) {
                $emails[(int) $u['id']] = (string) $u['email'];
            }
        }

        $out = [];
        foreach ($rows as $r) {
            $uid = isset($r['updated_by']) && $r['updated_by'] !== null ? (int) $r['updated_by'] : null;
            $out[(string) $r['setting_key']] = [
                'value'            => (string) $r['setting_value'],
                'updated_at'       => isset($r['updated_at']) ? (string) $r['updated_at'] : null,
                'updated_by'       => $uid,
                'updated_by_email' => $uid !== null ? ($emails[$uid] ?? ('Usuario #' . $uid)) : null,
            ];
        }

        return $out;
    }

    /**
     * Valida y guarda las 5 configuraciones administrables.
     *
     * @param array<string, mixed> $input
     * @return array{ok:bool, error?:string, config?:array<string, int|string>}
     */
    public function validateAndSave(array $input, int $adminUserId): array
    {
        $this->ensureInitialized();

        $intRules = [
            self::KEY_VISITOR_MAX         => ['label' => 'Máximo de generaciones por visitante', 'min' => 0, 'required' => true],
            self::KEY_VISITOR_WINDOW      => ['label' => 'Ventana de visitantes (días)', 'min' => 1, 'required' => true],
            self::KEY_IP_MAX              => ['label' => 'Máximo de generaciones por IP', 'min' => 0, 'required' => true],
            self::KEY_USER_MAX            => ['label' => 'Máximo de generaciones por usuario registrado', 'min' => 0, 'required' => true],
            self::KEY_VISITOR_HISTORY_MAX => ['label' => 'Máximo de historial para visitantes', 'min' => 0, 'required' => false],
            self::KEY_USER_HISTORY_MAX    => ['label' => 'Máximo de historial para usuarios registrados', 'min' => 0, 'required' => false],
            self::KEY_DEEPSEEK_MAX_TOKENS => ['label' => 'Tokens máximos de respuesta de la IA', 'min' => 1000, 'max' => 8192, 'required' => false],
        ];

        $defaults  = $this->initialDefaults();
        $validated = [];
        foreach ($intRules as $key => $rule) {
            if (! array_key_exists($key, $input)) {
                if (! $rule['required']) {
                    continue;
                }
                return ['ok' => false, 'error' => "Falta el campo {$rule['label']}."];
            }
            $raw = $input[$key];
            if (is_bool($raw) || (is_string($raw) && trim($raw) === '')) {
                return ['ok' => false, 'error' => "{$rule['label']} debe ser un número entero."];
            }
            $intVal = filter_var($raw, FILTER_VALIDATE_INT);
            $maxVal = $rule['max'] ?? null;
            if ($intVal === false || $intVal < $rule['min'] || ($maxVal !== null && $intVal > $maxVal)) {
                $minMsg = $maxVal !== null
                    ? "entre {$rule['min']} y {$maxVal}"
                    : ($rule['min'] === 1 ? 'al menos 1' : '0 o superior (sin negativos)');
                return ['ok' => false, 'error' => "{$rule['label']} debe ser un entero {$minMsg}."];
            }
            $validated[$key] = (string) $intVal;
        }

        $period = trim((string) ($input[self::KEY_USER_PERIOD] ?? ''));
        if (! array_key_exists($period, self::ALLOWED_PERIODS)) {
            return ['ok' => false, 'error' => 'El período de consumo del usuario registrado no es válido.'];
        }
        $validated[self::KEY_USER_PERIOD] = $period;

        $db = $this->model->db;
        $db->transStart();
        foreach ($validated as $key => $val) {
            $existing = $this->model->where('setting_key', $key)->first();
            if (is_array($existing)) {
                $this->model->update((int) $existing['id'], [
                    'setting_value' => $val,
                    'updated_by'    => $adminUserId,
                ]);
            } else {
                $this->model->insert([
                    'setting_key'   => $key,
                    'setting_value' => $val,
                    'updated_by'    => $adminUserId,
                ]);
            }
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            return ['ok' => false, 'error' => 'No se pudieron guardar los ajustes en base de datos.'];
        }

        return ['ok' => true, 'config' => $this->getQuotaConfig()];
    }
}

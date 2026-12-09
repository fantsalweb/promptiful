<?php

namespace App\Libraries;

use App\Models\QuotaReservationModel;
use App\Models\TrialUsageModel;
use App\Models\UserModel;
use App\Models\UserQuotaUsageModel;
use CodeIgniter\Database\BaseConnection;

/**
 * Servicio centralizado de cuotas para visitantes (pf_vid + IP) y usuarios registrados (user_id + período).
 * Soporta reservas transaccionales compatibles con SQLite3 y MySQL/MariaDB e idempotencia por request_id.
 */
class QuotaService
{
    private const RESERVATION_TTL_SECONDS = 120;

    private SettingsService $settings;
    private TrialUsageModel $trialModel;
    private UserQuotaUsageModel $usageModel;
    private QuotaReservationModel $reservationModel;
    private BaseConnection $db;

    public function __construct(
        ?SettingsService $settings = null,
        ?TrialUsageModel $trialModel = null,
        ?UserQuotaUsageModel $usageModel = null,
        ?QuotaReservationModel $reservationModel = null
    ) {
        $this->settings         = $settings ?? new SettingsService();
        $this->trialModel       = $trialModel ?? new TrialUsageModel();
        $this->usageModel       = $usageModel ?? new UserQuotaUsageModel();
        $this->reservationModel = $reservationModel ?? new QuotaReservationModel();
        $this->db               = $this->reservationModel->db;
    }

    /**
     * Calcula el rango de fechas del período vigente y la fecha de próxima renovación.
     *
     * @return array{period_start:string,period_end:string,renew_at:string}
     */
    public function periodRange(string $period, ?int $timestamp = null): array
    {
        $ts = $timestamp ?? time();

        return match ($period) {
            SettingsService::PERIOD_DAILY => [
                'period_start' => date('Y-m-d', $ts),
                'period_end'   => date('Y-m-d', $ts),
                'renew_at'     => date('Y-m-d', strtotime('+1 day', strtotime(date('Y-m-d', $ts)))),
            ],
            SettingsService::PERIOD_WEEKLY => [
                'period_start' => date('Y-m-d', strtotime('monday this week', $ts)),
                'period_end'   => date('Y-m-d', strtotime('sunday this week', $ts)),
                'renew_at'     => date('Y-m-d', strtotime('monday next week', $ts)),
            ],
            default => [
                'period_start' => date('Y-m-01', $ts),
                'period_end'   => date('Y-m-t', $ts),
                'renew_at'     => date('Y-m-01', strtotime('first day of next month', $ts)),
            ],
        };
    }

    /**
     * Estado actual de cuota para el frontend y validaciones previas.
     *
     * @return array{
     *     user_type:string,
     *     limit:int,
     *     used:int,
     *     remaining:int,
     *     blocked:bool,
     *     period:string,
     *     renew_at:string
     * }
     */
    public function status(?int $userId, ?string $userRole, ?string $visitorId, string $ipHash, ?int $nowTs = null): array
    {
        $cfg = $this->settings->getQuotaConfig();
        $ts  = $nowTs ?? time();

        if ($userId !== null && $userId > 0) {
            $period = $cfg[SettingsService::KEY_USER_PERIOD];
            $range  = $this->periodRange($period, $ts);
            $limit  = $cfg[SettingsService::KEY_USER_MAX];
            $used   = $this->getUserUsed($userId, $range['period_start']);
            $resv   = $this->countActiveUserReservations($userId, $range['period_start'], $ts);
            $total  = $used + $resv;
            $isSuper = $userRole === UserModel::ROLE_SUPERADMIN;

            if ($isSuper) {
                return [
                    'user_type' => 'superadmin',
                    'limit'     => $limit,
                    'used'      => $used,
                    'remaining' => max(0, $limit - $total),
                    'blocked'   => false,
                    'period'    => $period,
                    'renew_at'  => $range['renew_at'],
                ];
            }

            $blocked = $limit <= 0 || $total >= $limit;

            return [
                'user_type' => 'registered',
                'limit'     => $limit,
                'used'      => $used,
                'remaining' => $blocked ? 0 : max(0, $limit - $total),
                'blocked'   => $blocked,
                'period'    => $period,
                'renew_at'  => $range['renew_at'],
            ];
        }

        $windowDays   = $cfg[SettingsService::KEY_VISITOR_WINDOW];
        $visitorLimit = $cfg[SettingsService::KEY_VISITOR_MAX];
        $ipLimit      = $cfg[SettingsService::KEY_IP_MAX];

        $visitorUsed     = $visitorId !== null ? $this->trialModel->countVisitor($visitorId, $windowDays) : 0;
        $visitorReserved = $visitorId !== null ? $this->countActiveVisitorReservations($visitorId, $ts) : 0;
        $ipUsed          = $this->trialModel->countIp($ipHash, $windowDays);
        $ipReserved      = $this->countActiveIpReservations($ipHash, $ts);

        $visitorTotal = $visitorUsed + $visitorReserved;
        $ipTotal      = $ipUsed + $ipReserved;

        $blocked = $visitorLimit <= 0
            || $ipLimit <= 0
            || $visitorTotal >= $visitorLimit
            || $ipTotal >= $ipLimit;

        $renewAt = date('Y-m-d', $ts + $windowDays * 86400);

        return [
            'user_type' => 'visitor',
            'limit'     => $visitorLimit,
            'used'      => $visitorUsed,
            'remaining' => $blocked ? 0 : max(0, $visitorLimit - $visitorTotal),
            'blocked'   => $blocked,
            'period'    => 'rolling_' . $windowDays . 'd',
            'renew_at'  => $renewAt,
        ];
    }

    /**
     * Reserva atómicamente 1 slot antes de llamar a DeepSeek o resuelve por idempotencia si request_id ya existe.
     *
     * @return array<string, mixed>
     */
    public function reserve(string $requestId, ?int $userId, ?string $userRole, ?string $visitorId, string $ipHash, ?int $nowTs = null): array
    {
        $ts        = $nowTs ?? time();
        $nowStr    = date('Y-m-d H:i:s', $ts);
        $expiresAt = date('Y-m-d H:i:s', $ts + self::RESERVATION_TTL_SECONDS);
        $cfg       = $this->settings->getQuotaConfig();
        $isUser    = $userId !== null && $userId > 0;
        $isSuper   = $isUser && $userRole === UserModel::ROLE_SUPERADMIN;

        $existing = $this->reservationModel->where('request_id', $requestId)->first();
        if (is_array($existing)) {
            if ($existing['status'] === 'consumed' && is_string($existing['response_json']) && $existing['response_json'] !== '') {
                $decoded = json_decode($existing['response_json'], true);
                if (is_array($decoded)) {
                    return [
                        'ok'         => true,
                        'idempotent' => true,
                        'response'   => $decoded,
                        'quota'      => $this->status($userId, $userRole, $visitorId, $ipHash, $ts),
                    ];
                }
            }
            if ($existing['status'] === 'reserved' && (string) $existing['expires_at'] > $nowStr) {
                return [
                    'ok'     => false,
                    'status' => 409,
                    'code'   => 'duplicate_request',
                    'error'  => 'Ya hay una generación en curso para esta petición.',
                    'quota'  => $this->status($userId, $userRole, $visitorId, $ipHash, $ts),
                ];
            }
        }

        $this->beginImmediateTx();

        try {
            if ($isUser) {
                $period = $cfg[SettingsService::KEY_USER_PERIOD];
                $range  = $this->periodRange($period, $ts);
                $limit  = $cfg[SettingsService::KEY_USER_MAX];

                $this->ensureAndLockUserUsageRow($userId, $range['period_start'], $range['period_end'], $nowStr);
                $used   = $this->getUserUsed($userId, $range['period_start']);
                $active = $this->countActiveUserReservations($userId, $range['period_start'], $ts);

                if (! $isSuper && ($limit <= 0 || ($used + $active) >= $limit)) {
                    $this->rollbackTx();

                    return [
                        'ok'     => false,
                        'status' => 429,
                        'code'   => 'quota_exhausted',
                        'error'  => 'Has alcanzado el límite de generaciones de tu período actual.',
                        'quota'  => $this->status($userId, $userRole, $visitorId, $ipHash, $ts),
                    ];
                }

                $this->upsertReservation($existing, [
                    'request_id'    => $requestId,
                    'subject_type'  => 'user',
                    'user_id'       => $userId,
                    'visitor_id'    => $visitorId,
                    'ip_hash'       => $ipHash,
                    'period_start'  => $range['period_start'],
                    'status'        => 'reserved',
                    'response_json' => null,
                    'expires_at'    => $expiresAt,
                ]);
            } else {
                $windowDays   = $cfg[SettingsService::KEY_VISITOR_WINDOW];
                $visitorLimit = $cfg[SettingsService::KEY_VISITOR_MAX];
                $ipLimit      = $cfg[SettingsService::KEY_IP_MAX];

                $visitorUsed = $visitorId !== null ? $this->trialModel->countVisitor($visitorId, $windowDays) : 0;
                $visitorResv = $visitorId !== null ? $this->countActiveVisitorReservations($visitorId, $ts) : 0;
                $ipUsed      = $this->trialModel->countIp($ipHash, $windowDays);
                $ipResv      = $this->countActiveIpReservations($ipHash, $ts);

                if ($visitorLimit <= 0 || $ipLimit <= 0 || ($visitorUsed + $visitorResv) >= $visitorLimit || ($ipUsed + $ipResv) >= $ipLimit) {
                    $this->rollbackTx();

                    return [
                        'ok'     => false,
                        'status' => 429,
                        'code'   => 'trial_exhausted',
                        'error'  => 'Has agotado tus generaciones gratuitas disponibles.',
                        'quota'  => $this->status($userId, $userRole, $visitorId, $ipHash, $ts),
                    ];
                }

                $this->upsertReservation($existing, [
                    'request_id'    => $requestId,
                    'subject_type'  => 'visitor',
                    'user_id'       => null,
                    'visitor_id'    => $visitorId,
                    'ip_hash'       => $ipHash,
                    'period_start'  => null,
                    'status'        => 'reserved',
                    'response_json' => null,
                    'expires_at'    => $expiresAt,
                ]);
            }

            $this->commitTx();

            return [
                'ok'         => true,
                'idempotent' => false,
                'quota'      => $this->status($userId, $userRole, $visitorId, $ipHash, $ts),
            ];
        } catch (\Throwable $e) {
            $this->rollbackTx();
            log_message('error', '[Promptiful] Quota reserve error: ' . $e->getMessage());

            return [
                'ok'     => false,
                'status' => 500,
                'code'   => 'quota_error',
                'error'  => 'No se pudo verificar la cuota en este momento.',
            ];
        }
    }

    /**
     * Confirma el consumo de la reserva cuando la IA devuelve un prompt final válido.
     *
     * @param array<string, mixed> $normalizedResponse
     * @return array<string, mixed>
     */
    public function commit(
        string $requestId,
        array $normalizedResponse,
        ?int $userId,
        ?string $userRole,
        ?string $visitorId,
        string $ipHash,
        ?int $nowTs = null
    ): array {
        $ts     = $nowTs ?? time();
        $nowStr = date('Y-m-d H:i:s', $ts);
        $cfg    = $this->settings->getQuotaConfig();

        $this->beginImmediateTx();
        try {
            $res = $this->reservationModel->where('request_id', $requestId)->first();
            if (! is_array($res) || $res['status'] === 'consumed') {
                $this->commitTx();

                return $this->status($userId, $userRole, $visitorId, $ipHash, $ts);
            }

            $this->reservationModel->update((int) $res['id'], [
                'status'        => 'consumed',
                'response_json' => json_encode($normalizedResponse, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);

            if ($userId !== null && $userId > 0) {
                $period = $cfg[SettingsService::KEY_USER_PERIOD];
                $range  = $this->periodRange($period, $ts);
                $pStart = (string) ($res['period_start'] ?? $range['period_start']);
                $this->ensureAndLockUserUsageRow($userId, $pStart, $range['period_end'], $nowStr);

                $this->db->table('user_quota_usage')
                    ->set('generations_used', 'generations_used + 1', false)
                    ->set('updated_at', $nowStr)
                    ->where('user_id', $userId)
                    ->where('period_start', $pStart)
                    ->update();
            } elseif ($visitorId !== null) {
                $this->trialModel->insert([
                    'visitor_id' => $visitorId,
                    'ip_hash'    => $ipHash,
                ]);
            }

            $this->commitTx();
        } catch (\Throwable $e) {
            $this->rollbackTx();
            log_message('error', '[Promptiful] Quota commit error: ' . $e->getMessage());
        }

        return $this->status($userId, $userRole, $visitorId, $ipHash, $ts);
    }

    /** Libera una reserva cuando la petición falla o solo devuelve una ronda de preguntas. */
    public function release(string $requestId): void
    {
        $res = $this->reservationModel->where('request_id', $requestId)->first();
        if (is_array($res) && $res['status'] === 'reserved') {
            $this->reservationModel->update((int) $res['id'], ['status' => 'released']);
        }
    }

    private function getUserUsed(int $userId, string $periodStart): int
    {
        $row = $this->usageModel
            ->where('user_id', $userId)
            ->where('period_start', $periodStart)
            ->first();

        return is_array($row) ? (int) ($row['generations_used'] ?? 0) : 0;
    }

    private function countActiveUserReservations(int $userId, string $periodStart, int $nowTs): int
    {
        return $this->reservationModel
            ->where('subject_type', 'user')
            ->where('user_id', $userId)
            ->where('period_start', $periodStart)
            ->where('status', 'reserved')
            ->where('expires_at >', date('Y-m-d H:i:s', $nowTs))
            ->countAllResults();
    }

    private function countActiveVisitorReservations(string $visitorId, int $nowTs): int
    {
        return $this->reservationModel
            ->where('subject_type', 'visitor')
            ->where('visitor_id', $visitorId)
            ->where('status', 'reserved')
            ->where('expires_at >', date('Y-m-d H:i:s', $nowTs))
            ->countAllResults();
    }

    private function countActiveIpReservations(string $ipHash, int $nowTs): int
    {
        return $this->reservationModel
            ->where('subject_type', 'visitor')
            ->where('ip_hash', $ipHash)
            ->where('status', 'reserved')
            ->where('expires_at >', date('Y-m-d H:i:s', $nowTs))
            ->countAllResults();
    }

    private function ensureAndLockUserUsageRow(int $userId, string $periodStart, string $periodEnd, string $nowStr): void
    {
        $existing = $this->usageModel
            ->where('user_id', $userId)
            ->where('period_start', $periodStart)
            ->first();

        if (! is_array($existing)) {
            try {
                $this->usageModel->insert([
                    'user_id'          => $userId,
                    'period_start'     => $periodStart,
                    'period_end'       => $periodEnd,
                    'generations_used' => 0,
                    'updated_at'       => $nowStr,
                ]);
            } catch (\Throwable $e) {
                // Posible condición de carrera benigna por índice único (user_id, period_start)
            }
        }

        if ($this->isMySqlDriver()) {
            $table = $this->db->prefixTable('user_quota_usage');
            $this->db->query(
                "SELECT id FROM {$table} WHERE user_id = ? AND period_start = ? FOR UPDATE",
                [$userId, $periodStart]
            );
        }
    }

    /**
     * @param array<string, mixed>|null $existing
     * @param array<string, mixed>      $data
     */
    private function upsertReservation(?array $existing, array $data): void
    {
        if (is_array($existing)) {
            $this->reservationModel->update((int) $existing['id'], $data);
        } else {
            $this->reservationModel->insert($data);
        }
    }

    private function isSqliteDriver(): bool
    {
        return stripos($this->db->DBDriver, 'SQLite') !== false;
    }

    private function isMySqlDriver(): bool
    {
        return stripos($this->db->DBDriver, 'MySQL') !== false;
    }

    private function beginImmediateTx(): void
    {
        if ($this->isSqliteDriver()) {
            $this->db->simpleQuery('BEGIN IMMEDIATE');
        } else {
            $this->db->transBegin();
        }
    }

    private function commitTx(): void
    {
        if ($this->isSqliteDriver()) {
            $this->db->simpleQuery('COMMIT');
        } else {
            $this->db->transCommit();
        }
    }

    private function rollbackTx(): void
    {
        if ($this->isSqliteDriver()) {
            try {
                $this->db->simpleQuery('ROLLBACK');
            } catch (\Throwable $e) {
                // Sin transacción activa
            }
        } else {
            $this->db->transRollback();
        }
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Registro auditable de decisiones de consentimiento de cookies.
 * No almacena IP, email, cuenta de usuario, `pf_vid` ni `pf_aid`.
 */
class ConsentLogModel extends Model
{
    public const VERSION = '1.0';

    protected $table         = 'consent_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['receipt_id', 'consent_version', 'action', 'analytics_accepted', 'created_at'];

    public function recordDecision(string $action, bool $analyticsAccepted, ?string $existingReceiptId = null): string
    {
        $validActions = ['accept_all', 'reject_optional', 'custom', 'withdraw'];
        if (! in_array($action, $validActions, true)) {
            $action = $analyticsAccepted ? 'custom' : 'reject_optional';
        }

        $receiptId = ($existingReceiptId !== null && preg_match('/^[a-f0-9-]{36}$/i', $existingReceiptId) === 1)
            ? strtolower($existingReceiptId)
            : $this->uuidV4();

        $this->insert([
            'receipt_id'         => $receiptId,
            'consent_version'    => self::VERSION,
            'action'             => $action,
            'analytics_accepted' => $analyticsAccepted ? 1 : 0,
            'created_at'         => date('Y-m-d H:i:s'),
        ]);

        return $receiptId;
    }

    private function uuidV4(): string
    {
        $data    = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}

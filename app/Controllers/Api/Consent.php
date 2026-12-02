<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\AnalyticsAid;
use App\Models\ConsentLogModel;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;

/** Guarda y actualiza las preferencias de consentimiento de cookies en `consent_logs` y `pf_consent`. */
class Consent extends BaseController
{
    public function save(): ResponseInterface
    {
        $input = $this->request->getJSON(true);
        if (! is_array($input)) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'error' => 'Petición no válida.']);
        }

        $action            = (string) ($input['action'] ?? 'reject_optional');
        $analyticsAccepted = ! empty($input['analytics']);

        // Recuperar receipt_id previo si existe en la cookie pf_consent para registrar cambios posteriores
        $existingReceiptId = null;
        $rawCookie         = $this->request->getCookie(AnalyticsAid::CONSENT_COOKIE);
        if (is_string($rawCookie) && $rawCookie !== '') {
            $decoded = json_decode($rawCookie, true);
            if (is_array($decoded) && isset($decoded['receipt_id']) && is_string($decoded['receipt_id'])) {
                $existingReceiptId = $decoded['receipt_id'];
            }
        }

        $receiptId = (new ConsentLogModel())->recordDecision($action, $analyticsAccepted, $existingReceiptId);

        $cookiePayload = json_encode([
            'v'          => ConsentLogModel::VERSION,
            'receipt_id' => $receiptId,
            'analytics'  => $analyticsAccepted,
            'action'     => $action,
            'ts'         => time(),
        ], JSON_UNESCAPED_SLASHES);

        $this->response->setCookie([
            'name'     => AnalyticsAid::CONSENT_COOKIE,
            'value'    => (string) $cookiePayload,
            'expire'   => AnalyticsAid::TTL_SECONDS,
            'httponly' => false, // La interfaz necesita leer el estado para el Centro de Preferencias
            'samesite' => 'Lax',
            'secure'   => $this->request->isSecure(),
        ]);

        $aidLib = new AnalyticsAid($this->request, $this->response);
        if ($analyticsAccepted) {
            // Al aceptar, se genera pf_aid únicamente en ese momento
            $this->request->setGlobal('cookie', array_merge(
                $this->request->getCookie() ?? [],
                [AnalyticsAid::CONSENT_COOKIE => (string) $cookiePayload]
            ));
            $aidLib->ensure();
        } else {
            // Al rechazar o retirar consentimiento, se elimina pf_aid y se desvincula el histórico previo del dispositivo
            $oldAid = $aidLib->clear();
            if ($oldAid !== null) {
                (new VisitorAnalyticsModel())->revokeAnalyticsId($oldAid);
            }
        }

        return $this->response->setJSON([
            'ok'         => true,
            'receipt_id' => $receiptId,
            'analytics'  => $analyticsAccepted,
            'version'    => ConsentLogModel::VERSION,
        ]);
    }
}

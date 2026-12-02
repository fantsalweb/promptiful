<?php

namespace App\Libraries;

use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Identificador exclusivo para analítica avanzada (Nivel 2): `pf_aid`.
 * Estrictamente separado de `pf_vid` (funcional). Solo se lee o crea tras consentimiento expreso.
 */
class AnalyticsAid
{
    public const COOKIE         = 'pf_aid';
    public const CONSENT_COOKIE = 'pf_consent';
    public const TTL_SECONDS    = 15552000; // 180 días

    public function __construct(
        private IncomingRequest $request,
        private ResponseInterface $response,
    ) {
    }

    /** Comprueba si el visitante ha otorgado consentimiento expreso para cookies analíticas. */
    public function hasConsent(): bool
    {
        $raw = $this->request->getCookie(self::CONSENT_COOKIE);
        if (! is_string($raw) || $raw === '') {
            return false;
        }
        if ($raw === 'analytics') {
            return true;
        }
        $decoded = json_decode($raw, true);

        return is_array($decoded) && ! empty($decoded['analytics']);
    }

    /** Devuelve el `pf_aid` actual únicamente si existe consentimiento analítico válido. */
    public function id(): ?string
    {
        if (! $this->hasConsent()) {
            return null;
        }
        $v = $this->request->getCookie(self::COOKIE);

        return (is_string($v) && preg_match('/^[a-f0-9]{32}$/', $v) === 1) ? $v : null;
    }

    /** Crea o devuelve `pf_aid` únicamente si existe consentimiento analítico. */
    public function ensure(): ?string
    {
        if (! $this->hasConsent()) {
            return null;
        }
        $id = $this->id();
        if ($id !== null) {
            return $id;
        }
        $id = bin2hex(random_bytes(16));
        $this->response->setCookie([
            'name'     => self::COOKIE,
            'value'    => $id,
            'expire'   => self::TTL_SECONDS,
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => $this->request->isSecure(),
        ]);

        return $id;
    }

    /** Elimina la cookie `pf_aid` del navegador al retirar el consentimiento. */
    public function clear(): ?string
    {
        $old = $this->request->getCookie(self::COOKIE);
        $this->response->setCookie([
            'name'     => self::COOKIE,
            'value'    => '',
            'expire'   => -3600,
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => $this->request->isSecure(),
        ]);

        return (is_string($old) && preg_match('/^[a-f0-9]{32}$/', $old) === 1) ? $old : null;
    }
}

<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\AnalyticsAid;
use App\Models\DailyAnalyticsModel;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Registra:
 * - Nivel 1: Contadores diarios puramente agregados (sin cookies, sin IDs, sin IP).
 * - Nivel 2: Analítica avanzada individual (solo con consentimiento expreso y cookie `pf_aid`).
 */
class Analytics extends BaseController
{
    public function track(): ResponseInterface
    {
        $input = $this->request->getJSON(true);
        $path  = is_array($input) && isset($input['path']) && is_string($input['path']) ? $input['path'] : '/';
        $ref   = is_array($input) && isset($input['referrer']) && is_string($input['referrer']) ? $input['referrer'] : '';

        $utmSource   = is_array($input) && isset($input['utm_source']) && is_string($input['utm_source']) ? $input['utm_source'] : '';
        $utmMedium   = is_array($input) && isset($input['utm_medium']) && is_string($input['utm_medium']) ? $input['utm_medium'] : '';
        $utmCampaign = is_array($input) && isset($input['utm_campaign']) && is_string($input['utm_campaign']) ? $input['utm_campaign'] : '';

        $ua     = strtolower((string) $this->request->getUserAgent()->getAgentString());
        $device = 'desktop';
        if (preg_match('/ipad|tablet|playbook|silk/i', $ua) === 1) {
            $device = 'tablet';
        } elseif (preg_match('/mobile|android|iphone|ipod/i', $ua) === 1) {
            $device = 'mobile';
        }

        $refHost = 'directo';
        if ($ref !== '') {
            $parsedHost = parse_url($ref, PHP_URL_HOST);
            if (is_string($parsedHost) && $parsedHost !== '') {
                $ownHost = parse_url(base_url(), PHP_URL_HOST);
                if ($ownHost !== $parsedHost) {
                    $refHost = mb_substr(strtolower($parsedHost), 0, 191);
                }
            }
        }

        // Nivel 1: medición puramente agregada (sin cookies ni identificadores)
        (new DailyAnalyticsModel())->recordPageview($path, $device, $refHost, $utmSource, $utmMedium, $utmCampaign);

        // Nivel 2: solo si el visitante ha consentido expresamente las cookies analíticas
        $aidLib   = new AnalyticsAid($this->request, $this->response);
        $tracked2 = false;
        if ($aidLib->hasConsent()) {
            $aid = $aidLib->ensure();
            if ($aid !== null) {
                $utmSrc  = DailyAnalyticsModel::sanitizeUtm($utmSource, 48);
                $utmCamp = DailyAnalyticsModel::sanitizeUtm($utmCampaign, 64);
                (new VisitorAnalyticsModel())->recordPageview($aid, $path, $device, $refHost, $utmSrc, $utmCamp);
                $tracked2 = true;
            }
        }

        return $this->response->setJSON(['ok' => true, 'level1' => true, 'level2' => $tracked2]);
    }
}

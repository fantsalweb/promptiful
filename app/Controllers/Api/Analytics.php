<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\Visitor;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Promptiful;

/** Registra visitas y eventos de analítica pública cuando el visitante ha aceptado cookies de analítica. */
class Analytics extends BaseController
{
    public function track(): ResponseInterface
    {
        $consent = $this->request->getCookie('pf_consent');
        if ($consent !== 'analytics') {
            return $this->response->setJSON(['ok' => true, 'tracked' => false]);
        }

        $input = $this->request->getJSON(true);
        $path  = is_array($input) && isset($input['path']) && is_string($input['path']) ? $input['path'] : '/';
        $ref   = is_array($input) && isset($input['referrer']) && is_string($input['referrer']) ? $input['referrer'] : '';

        $cfg     = config(Promptiful::class);
        $visitor = new Visitor($this->request, $this->response, $cfg);
        $vid     = $visitor->ensure();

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

        (new VisitorAnalyticsModel())->recordPageview($vid, $path, $device, $refHost);

        return $this->response->setJSON(['ok' => true, 'tracked' => true]);
    }
}

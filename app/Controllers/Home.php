<?php

namespace App\Controllers;

use App\Libraries\MethodologyService;
use App\Libraries\TrialQuota;
use App\Libraries\Visitor;
use Config\Database;
use Config\Promptiful;

class Home extends BaseController
{
    /** Landing page, con la herramienta interactiva y las pruebas gratuitas que le quedan al visitante. */
    public function index(): string
    {
        helper('form');
        $cfg       = config(Promptiful::class);
        $visitor   = new Visitor($this->request, $this->response, $cfg);
        $quota     = (new TrialQuota($cfg))->status($visitor->id(), $visitor->ipHash());
        $userEmail = (string) (session()->get('user_email') ?? '');
        $userRole  = (string) (session()->get('user_role') ?? 'user');

        return view('landing', [
            'appUrl'    => site_url('app'),
            'adminUrl'  => $userRole === 'superadmin' ? site_url('admin/users') : site_url('admin'),
            'userEmail' => $userEmail,
            'quota'     => $quota,
            'media'     => $this->heroMedia(),
            'anatomy'   => $this->landingAnatomy(),
            'pf'        => [
                'api'            => site_url('api/generate'),
                'history'        => site_url('api/history'),
                'analyticsTrack' => site_url('api/analytics/track'),
                'consentUrl'     => site_url('api/consent'),
                'authLogin'      => site_url('api/auth/login'),
                'authRegister'   => site_url('api/auth/register'),
                'csrf'           => csrf_hash(),
                'csrfHeader'     => csrf_header(),
                'quota'          => $quota,
                'historyMax'     => $cfg->anonHistoryMax,
                'appUrl'         => site_url('app'),
            ],
        ]);
    }

    /**
     * Carga la anatomía de categorías, modalidades, parámetros e IAs recomendadas desde la BBDD.
     *
     * @return list<array<string,mixed>>
     */
    private function landingAnatomy(): array
    {
        if (! Database::connect()->tableExists('prompt_categories')) {
            return [];
        }

        $icons = [
            'text'        => '📝',
            'image'       => '🎨',
            'video'       => '🎬',
            'audio_music' => '🎵',
            'data_sql'    => '📊',
            'code'        => '💻',
            'project_app' => '🚀',
        ];

        $mapParams = static fn (array $params): array => array_map(
            static fn (array $p): array => [
                'code'        => (string) $p['code'],
                'name'        => (string) $p['name'],
                'description' => (string) $p['description'],
                'priority'    => (string) $p['priority'],
            ],
            $params
        );

        $mapTools = static fn (array $tools): string => implode(', ', array_map(
            static fn (array $t): string => (string) $t['tool_name'],
            $tools
        ));

        $service = new MethodologyService();
        $out     = [];

        foreach ($service->getCategories(true) as $cat) {
            $code = (string) $cat['code'];
            $mods = $service->getModalities($code, true);
            $modList = [];

            foreach ($mods as $m) {
                $mCode     = (string) $m['code'];
                $modList[] = [
                    'code'        => $mCode,
                    'name'        => (string) $m['name'],
                    'description' => (string) $m['description'],
                    'tools'       => $mapTools($service->getRecommendedAiTools($code, $mCode, true)),
                    'items'       => $mapParams($service->getParameters($code, $mCode, null, null, true)),
                ];
            }

            $out[] = [
                'code'        => $code,
                'name'        => (string) $cat['name'],
                'icon'        => $icons[$code] ?? '📌',
                'description' => (string) $cat['description'],
                'tools'       => $modList === [] ? $mapTools($service->getRecommendedAiTools($code, null, true)) : '',
                'items'       => $modList === [] ? $mapParams($service->getParameters($code, null, null, null, true)) : [],
                'modalities'  => $modList,
            ];
        }

        return $out;
    }

    /**
     * Recurso del hero: si existe public/media/demo.mp4 (o .webm) se muestra el vídeo; si no, public/media/demo.gif;
     * y si no hay nada, un hueco «próximamente». Basta con copiar el archivo: no hace falta tocar código.
     *
     * @return array{state:string,mp4:bool,webm:bool,poster:bool}
     */
    private function heroMedia(): array
    {
        $has = static fn (string $file): bool => is_file(FCPATH . 'media/' . $file);
        $mp4 = $has('demo.mp4');
        $webm = $has('demo.webm');

        return [
            'state'  => ($mp4 || $webm) ? 'video' : ($has('demo.gif') ? 'gif' : 'placeholder'),
            'mp4'    => $mp4,
            'webm'   => $webm,
            'poster' => $has('poster.jpg'),
        ];
    }

    /** La herramienta. Recibe las rutas de la API, el token CSRF y el estado de la prueba gratuita. */
    public function tool(): string
    {
        helper('form');
        $cfg     = config(Promptiful::class);
        $visitor = new Visitor($this->request, $this->response, $cfg);
        $quota   = (new TrialQuota($cfg))->status($visitor->id(), $visitor->ipHash());

        return view('tool', [
            'appUrl' => site_url('app'),
            'pf'     => [
                'api'            => site_url('api/generate'),
                'history'        => site_url('api/history'),
                'analyticsTrack' => site_url('api/analytics/track'),
                'consentUrl'     => site_url('api/consent'),
                'csrf'           => csrf_hash(),
                'csrfHeader'     => csrf_header(),
                'quota'          => $quota,
                'historyMax'     => $cfg->anonHistoryMax,
                'appUrl'         => site_url('app'),
            ],
        ]);
    }

    public function cookiesPolicy(): string
    {
        return view('legal/cookies');
    }

    public function privacyPolicy(): string
    {
        return view('legal/privacy');
    }

    public function legalNotice(): string
    {
        return view('legal/notice');
    }
}

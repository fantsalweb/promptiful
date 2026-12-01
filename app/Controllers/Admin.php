<?php

namespace App\Controllers;

use App\Libraries\TrialQuota;
use App\Libraries\Visitor;
use Config\Promptiful;

class Admin extends BaseController
{
    /** Área privada de la herramienta para usuarios registrados (/admin). */
    public function index(): string
    {
        helper('form');
        $cfg     = config(Promptiful::class);
        $visitor = new Visitor($this->request, $this->response, $cfg);
        $quota   = (new TrialQuota($cfg))->status($visitor->id(), $visitor->ipHash());
        $userEmail = (string) (session()->get('user_email') ?? '');

        return view('admin/tool', [
            'appUrl'    => site_url('admin'),
            'userEmail' => $userEmail,
            'pf'        => [
                'api'        => site_url('api/generate'),
                'history'    => site_url('api/history'),
                'csrf'       => csrf_hash(),
                'csrfHeader' => csrf_header(),
                'quota'      => $quota,
                'historyMax' => $cfg->anonHistoryMax,
                'appUrl'     => site_url('admin'),
                'userEmail'  => $userEmail,
                'logoutUrl'  => site_url('logout'),
            ],
        ]);
    }
}

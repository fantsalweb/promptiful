<?php

namespace App\Controllers;

use App\Libraries\TrialQuota;
use App\Libraries\Visitor;
use App\Models\UserModel;
use Config\Promptiful;

class Admin extends BaseController
{
    /** Área privada de la herramienta para usuarios registrados (/admin). */
    public function index(): string
    {
        helper('form');
        $cfg       = config(Promptiful::class);
        $visitor   = new Visitor($this->request, $this->response, $cfg);
        $quota     = (new TrialQuota($cfg))->status($visitor->id(), $visitor->ipHash());
        $userEmail = (string) (session()->get('user_email') ?? '');
        $userRole  = (string) (session()->get('user_role') ?? UserModel::ROLE_USER);

        return view('admin/tool', [
            'appUrl'    => site_url('admin'),
            'userEmail' => $userEmail,
            'userRole'  => $userRole,
            'pf'        => [
                'api'        => site_url('api/generate'),
                'history'    => site_url('api/history'),
                'csrf'       => csrf_hash(),
                'csrfHeader' => csrf_header(),
                'quota'      => $quota,
                'historyMax' => $cfg->anonHistoryMax,
                'appUrl'     => site_url('admin'),
                'userEmail'  => $userEmail,
                'userRole'   => $userRole,
                'usersUrl'   => site_url('admin/users'),
                'logoutUrl'  => site_url('logout'),
            ],
        ]);
    }

    /** Listado de usuarios registrados (solo superadmin). */
    public function users(): string
    {
        $users     = (new UserModel())->listAll();
        $userEmail = (string) (session()->get('user_email') ?? '');

        return view('admin/users', [
            'users'     => $users,
            'userEmail' => $userEmail,
            'adminUrl'  => site_url('admin'),
            'logoutUrl' => site_url('logout'),
        ]);
    }
}

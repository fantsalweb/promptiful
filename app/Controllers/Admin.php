<?php

namespace App\Controllers;

use App\Libraries\TrialQuota;
use App\Libraries\Visitor;
use App\Models\DailyAnalyticsModel;
use App\Models\UserModel;
use App\Models\VisitorAnalyticsModel;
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
        $recentReg = $userRole === UserModel::ROLE_SUPERADMIN
            ? (new VisitorAnalyticsModel())->countRecentConversions()
            : 0;

        return view('admin/tool', [
            'appUrl'    => site_url('admin'),
            'userEmail' => $userEmail,
            'userRole'  => $userRole,
            'pf'        => [
                'api'              => site_url('api/generate'),
                'history'          => site_url('api/history'),
                'csrf'             => csrf_hash(),
                'csrfHeader'       => csrf_header(),
                'quota'            => $quota,
                'historyMax'       => $cfg->anonHistoryMax,
                'appUrl'           => site_url('admin'),
                'userEmail'        => $userEmail,
                'userRole'         => $userRole,
                'usersUrl'         => site_url('admin/users'),
                'analyticsUrl'     => site_url('admin/analytics'),
                'methodologyUrl'   => site_url('admin/methodology'),
                'recentRegCount'   => $recentReg,
                'logoutUrl'        => site_url('logout'),
            ],
        ]);
    }

    /** Listado de usuarios registrados (solo superadmin). */
    public function users(): string
    {
        $users     = (new UserModel())->listAll();
        $userEmail = (string) (session()->get('user_email') ?? '');
        $recentReg = (new VisitorAnalyticsModel())->countRecentConversions();

        return view('admin/users', [
            'users'          => $users,
            'userEmail'      => $userEmail,
            'adminUrl'       => site_url('admin'),
            'analyticsUrl'   => site_url('admin/analytics'),
            'recentRegCount' => $recentReg,
            'logoutUrl'      => site_url('logout'),
        ]);
    }

    /** Analítica de visitantes públicos, retorno y conversiones (solo superadmin). */
    public function analytics(): string
    {
        $range = (string) ($this->request->getGet('range') ?? '30d');
        if (! in_array($range, ['today', '7d', '30d', 'all'], true)) {
            $range = '30d';
        }

        $model     = new VisitorAnalyticsModel();
        $data      = $model->dashboard($range);
        $daily     = (new DailyAnalyticsModel())->summary($range);
        $recentReg = $model->countRecentConversions();
        $userEmail = (string) (session()->get('user_email') ?? '');

        return view('admin/analytics', [
            'range'          => $range,
            'daily'          => $daily,
            'data'           => $data,
            'recentRegCount' => $recentReg,
            'userEmail'      => $userEmail,
            'adminUrl'       => site_url('admin'),
            'usersUrl'       => site_url('admin/users'),
            'analyticsUrl'   => site_url('admin/analytics'),
            'logoutUrl'      => site_url('logout'),
        ]);
    }
}

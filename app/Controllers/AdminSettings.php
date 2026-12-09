<?php

namespace App\Controllers;

use App\Libraries\SettingsService;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Panel de configuración centralizada para superadministradores (/admin/settings).
 */
class AdminSettings extends BaseController
{
    public function index(): string
    {
        $service   = new SettingsService();
        $meta      = $service->getAllWithMeta();
        $config    = $service->getQuotaConfig();
        $recentReg = (new VisitorAnalyticsModel())->countRecentConversions();
        $userEmail = (string) (session()->get('user_email') ?? '');

        return view('admin/settings', [
            'config'         => $config,
            'meta'           => $meta,
            'periods'        => SettingsService::ALLOWED_PERIODS,
            'userEmail'      => $userEmail,
            'adminUrl'       => site_url('admin'),
            'usersUrl'       => site_url('admin/users'),
            'analyticsUrl'   => site_url('admin/analytics'),
            'methodologyUrl' => site_url('admin/methodology'),
            'settingsUrl'    => site_url('admin/settings'),
            'profileUrl'     => site_url('admin/profile'),
            'recentRegCount' => $recentReg,
            'logoutUrl'      => site_url('logout'),
            'csrf'           => csrf_hash(),
            'csrfHeader'     => csrf_header(),
            'saveUrl'        => site_url('admin/settings/save'),
        ]);
    }

    public function save(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'error' => 'Petición JSON no válida.']);
        }

        $adminUserId = (int) (session()->get('user_id') ?? 0);
        if ($adminUserId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'error' => 'Sesión no válida.']);
        }

        $service = new SettingsService();
        $result  = $service->validateAndSave($payload, $adminUserId);
        if (! $result['ok']) {
            return $this->response->setStatusCode(422)->setJSON($result);
        }

        return $this->response->setJSON([
            'ok'     => true,
            'config' => $result['config'],
            'meta'   => $service->getAllWithMeta(),
        ]);
    }
}

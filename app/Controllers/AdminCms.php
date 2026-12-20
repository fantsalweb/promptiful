<?php

namespace App\Controllers;

use App\Libraries\LandingCmsService;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Panel CMS para editar, activar/ocultar y reordenar las secciones de la landing (/admin/cms).
 */
class AdminCms extends BaseController
{
    public function index(): string
    {
        $service   = new LandingCmsService();
        $sections  = $service->listAll();
        $recentReg = (new VisitorAnalyticsModel())->countRecentConversions();

        return view('admin/cms', [
            'sections'         => $sections,
            'categoryExamples' => $service->getCategoryExamples(),
            'validColors'      => LandingCmsService::VALID_COLORS,
            'validIcons'       => LandingCmsService::VALID_ICONS,
            'validModes'       => LandingCmsService::VALID_MODES,
            'validPreloads'    => LandingCmsService::VALID_PRELOADS,
            'recentRegCount' => $recentReg,
            'userEmail'      => (string) (session()->get('user_email') ?? ''),
            'adminUrl'       => site_url('admin'),
            'dashboardUrl'   => site_url('admin/dashboard'),
            'usersUrl'       => site_url('admin/users'),
            'analyticsUrl'   => site_url('admin/analytics'),
            'methodologyUrl' => site_url('admin/methodology'),
            'cmsUrl'         => site_url('admin/cms'),
            'settingsUrl'    => site_url('admin/settings'),
            'profileUrl'     => site_url('admin/profile'),
            'landingUrl'     => site_url('/'),
            'logoutUrl'      => site_url('logout'),
            'csrf'           => csrf_hash(),
            'csrfHeader'     => csrf_header(),
            'saveUrl'        => site_url('admin/cms/save'),
            'toggleUrl'      => site_url('admin/cms/toggle'),
            'reorderUrl'     => site_url('admin/cms/reorder'),
        ]);
    }

    public function save(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Petición JSON no válida.');
        }

        $key      = (string) ($payload['section_key'] ?? '');
        $navLabel = (string) ($payload['nav_label'] ?? '');
        $content  = is_array($payload['content'] ?? null) ? $payload['content'] : [];
        $examples = is_array($payload['examples'] ?? null) ? $payload['examples'] : null;
        $userId   = (int) (session()->get('user_id') ?? 0) ?: null;

        if ($key === '' || ! (new LandingCmsService())->saveSection($key, $navLabel, $content, $userId, $examples)) {
            return $this->jsonError('Sección no encontrada.', 404);
        }

        return $this->response->setJSON([
            'ok'   => true,
            'csrf' => csrf_hash(),
        ]);
    }

    public function toggle(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        $key     = is_array($payload) ? (string) ($payload['section_key'] ?? '') : '';
        $next    = $key !== '' ? (new LandingCmsService())->toggleActive($key) : null;

        if ($next === null) {
            return $this->jsonError('Sección no encontrada.', 404);
        }

        return $this->response->setJSON([
            'ok'        => true,
            'is_active' => $next,
            'csrf'      => csrf_hash(),
        ]);
    }

    public function reorder(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        $keys    = is_array($payload['keys'] ?? null) ? $payload['keys'] : [];
        if ($keys === []) {
            return $this->jsonError('Lista de orden no válida.');
        }

        (new LandingCmsService())->reorder($keys);

        return $this->response->setJSON([
            'ok'   => true,
            'csrf' => csrf_hash(),
        ]);
    }

    private function jsonError(string $msg, int $status = 400): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'error' => $msg,
            'csrf'  => csrf_hash(),
        ]);
    }
}

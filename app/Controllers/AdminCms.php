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
            'saveUrl'          => site_url('admin/cms/save'),
            'toggleUrl'        => site_url('admin/cms/toggle'),
            'reorderUrl'       => site_url('admin/cms/reorder'),
            'uploadUrl'        => site_url('admin/cms/upload'),
            'mediaFiles'       => $this->listMediaFiles(),
            'maxUploadLabel'   => ini_get('upload_max_filesize') ?: '2M',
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

    public function upload(): ResponseInterface
    {
        $kind = (string) ($this->request->getPost('kind') ?? 'video');
        if (! in_array($kind, ['video', 'poster'], true)) {
            return $this->jsonError('Tipo de archivo no válido.');
        }

        $file = $this->request->getFile('file');
        if ($file === null) {
            return $this->jsonError('No se recibió ningún archivo (puede superar post_max_size: ' . (ini_get('post_max_size') ?: '8M') . ').', 413);
        }

        if (! $file->isValid()) {
            $errCode = $file->getError();
            if ($errCode === UPLOAD_ERR_INI_SIZE || $errCode === UPLOAD_ERR_FORM_SIZE) {
                return $this->jsonError('El archivo supera el límite máximo permitido por PHP (' . (ini_get('upload_max_filesize') ?: '2M') . ').', 413);
            }

            return $this->jsonError('Error al subir el archivo: ' . $file->getErrorString());
        }

        $ext         = strtolower($file->getClientExtension());
        $allowedExts = $kind === 'video' ? ['mp4', 'webm'] : ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (! in_array($ext, $allowedExts, true)) {
            return $this->jsonError('Extensión no permitida. Usa: ' . implode(', ', $allowedExts) . '.');
        }

        $mime         = strtolower((string) $file->getMimeType());
        $allowedMimes = $kind === 'video'
            ? ['video/mp4', 'video/webm', 'application/octet-stream']
            : ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (! in_array($mime, $allowedMimes, true)) {
            return $this->jsonError('Tipo MIME no permitido (' . $mime . ').');
        }

        $dir = FCPATH . 'media';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $baseName = pathinfo($file->getClientName(), PATHINFO_FILENAME);
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $baseName) ?: $kind;
        $safeBase = trim($safeBase, '-_') ?: $kind;
        $target   = $safeBase . '.' . $ext;
        if (is_file($dir . DIRECTORY_SEPARATOR . $target)) {
            $target = $safeBase . '-' . date('His') . '.' . $ext;
        }

        $file->move($dir, $target);

        return $this->response->setJSON([
            'ok'         => true,
            'path'       => 'media/' . $target,
            'mediaFiles' => $this->listMediaFiles(),
            'csrf'       => csrf_hash(),
        ]);
    }

    /**
     * @return array{videos:list<string>,images:list<string>}
     */
    private function listMediaFiles(): array
    {
        $dir    = FCPATH . 'media';
        $videos = [];
        $images = [];
        if (! is_dir($dir)) {
            return ['videos' => [], 'images' => []];
        }

        foreach (scandir($dir) ?: [] as $name) {
            if ($name === '.' || $name === '..' || $name === '.gitkeep') {
                continue;
            }
            if (! is_file($dir . DIRECTORY_SEPARATOR . $name)) {
                continue;
            }
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, ['mp4', 'webm'], true)) {
                $videos[] = 'media/' . $name;
            } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                $images[] = 'media/' . $name;
            }
        }

        sort($videos);
        sort($images);

        return ['videos' => $videos, 'images' => $images];
    }

    private function jsonError(string $msg, int $status = 400): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'error' => $msg,
            'csrf'  => csrf_hash(),
        ]);
    }
}

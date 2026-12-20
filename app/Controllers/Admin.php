<?php

namespace App\Controllers;

use App\Libraries\QuotaService;
use App\Libraries\SettingsService;
use App\Libraries\Visitor;
use App\Models\AiToolModel;
use App\Models\DailyAnalyticsModel;
use App\Models\PromptCategoryModalityModel;
use App\Models\PromptCategoryModel;
use App\Models\PromptCategoryRuleModel;
use App\Models\PromptParameterModel;
use App\Models\UserModel;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Promptiful;

class Admin extends BaseController
{
    /** Área privada de la herramienta para usuarios registrados (/admin). */
    public function index(): string
    {
        helper('form');
        $cfg       = config(Promptiful::class);
        $visitor   = new Visitor($this->request, $this->response, $cfg);
        $userId    = (int) (session()->get('user_id') ?? 0);
        $userEmail = (string) (session()->get('user_email') ?? '');
        $userRole  = (string) (session()->get('user_role') ?? UserModel::ROLE_USER);
        $quota     = (new QuotaService())->status($userId > 0 ? $userId : null, $userRole, $visitor->id(), $visitor->ipHash());
        $settings  = (new SettingsService())->getQuotaConfig();
        $histMax   = $userId > 0
            ? $settings[SettingsService::KEY_USER_HISTORY_MAX]
            : $settings[SettingsService::KEY_VISITOR_HISTORY_MAX];
        $recentReg = $userRole === UserModel::ROLE_SUPERADMIN
            ? (new VisitorAnalyticsModel())->countRecentConversions()
            : 0;
        $userRow   = $userId > 0 ? (new UserModel())->find($userId) : null;
        $showTour  = $userRole === UserModel::ROLE_USER
            && is_array($userRow)
            && empty($userRow['tour_completed_at']);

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
                'historyMax'       => $histMax,
                'appUrl'           => site_url('admin'),
                'userEmail'        => $userEmail,
                'userRole'         => $userRole,
                'showTour'         => $showTour,
                'tourCompleteUrl'  => site_url('admin/tour/complete'),
                'usersUrl'         => site_url('admin/users'),
                'analyticsUrl'     => site_url('admin/analytics'),
                'methodologyUrl'   => site_url('admin/methodology'),
                'settingsUrl'      => site_url('admin/settings'),
                'profileUrl'       => site_url('admin/profile'),
                'recentRegCount'   => $recentReg,
                'logoutUrl'        => site_url('logout'),
            ],
        ]);
    }

    /** Marca el recorrido guiado inicial como completado para el usuario autenticado. */
    public function completeTour(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return $this->jsonError('Sesión no válida.', 401);
        }

        (new UserModel())->update($userId, [
            'tour_completed_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'ok'   => true,
            'csrf' => csrf_hash(),
        ]);
    }

    /** Dashboard principal de resumen para superadmin (/admin/dashboard). */
    public function dashboard(): string
    {
        $range = (string) ($this->request->getGet('range') ?? '30d');
        if (! in_array($range, ['today', '7d', '30d', 'all'], true)) {
            $range = '30d';
        }

        $users = (new UserModel())->listAll();
        $userStats = [
            'total'       => count($users),
            'active'      => 0,
            'blocked'     => 0,
            'superadmins' => 0,
        ];
        foreach ($users as $u) {
            if (! empty($u['is_blocked'])) {
                $userStats['blocked']++;
            } else {
                $userStats['active']++;
            }
            if (($u['role'] ?? '') === UserModel::ROLE_SUPERADMIN) {
                $userStats['superadmins']++;
            }
        }

        $dailyModel   = new DailyAnalyticsModel();
        $daily        = $dailyModel->summary($range);
        $series       = $dailyModel->dailySeries($range);
        $visitorModel = new VisitorAnalyticsModel();
        $visitorData  = $visitorModel->dashboard($range);
        $recentReg    = $visitorModel->countRecentConversions();

        $methodologyEntities = [
            'categories' => ['label' => 'Categorías',       'model' => PromptCategoryModel::class],
            'modalities' => ['label' => 'Modalidades',      'model' => PromptCategoryModalityModel::class],
            'parameters' => ['label' => 'Parámetros',       'model' => PromptParameterModel::class],
            'rules'      => ['label' => 'Reglas',           'model' => PromptCategoryRuleModel::class],
            'aiTools'    => ['label' => 'Herramientas IA',  'model' => AiToolModel::class],
        ];
        $methodologyStats = [];
        foreach ($methodologyEntities as $key => $cfg) {
            /** @var \CodeIgniter\Model $m */
            $m      = new $cfg['model']();
            $total  = $m->countAllResults(false);
            $active = $m->where('is_active', 1)->countAllResults();
            $methodologyStats[$key] = [
                'label'    => $cfg['label'],
                'total'    => (int) $total,
                'active'   => (int) $active,
                'inactive' => max(0, (int) $total - (int) $active),
            ];
        }

        return view('admin/dashboard', [
            'range'            => $range,
            'userStats'        => $userStats,
            'daily'            => $daily,
            'series'           => $series,
            'visitorData'      => $visitorData,
            'methodologyStats' => $methodologyStats,
            'recentRegCount'   => $recentReg,
            'userEmail'        => (string) (session()->get('user_email') ?? ''),
            'adminUrl'         => site_url('admin'),
            'dashboardUrl'     => site_url('admin/dashboard'),
            'usersUrl'         => site_url('admin/users'),
            'analyticsUrl'     => site_url('admin/analytics'),
            'methodologyUrl'   => site_url('admin/methodology'),
            'settingsUrl'      => site_url('admin/settings'),
            'profileUrl'       => site_url('admin/profile'),
            'logoutUrl'        => site_url('logout'),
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
            'currentUserId'  => (int) (session()->get('user_id') ?? 0),
            'userEmail'      => $userEmail,
            'adminUrl'       => site_url('admin'),
            'usersUrl'       => site_url('admin/users'),
            'analyticsUrl'   => site_url('admin/analytics'),
            'methodologyUrl' => site_url('admin/methodology'),
            'profileUrl'     => site_url('admin/profile'),
            'recentRegCount' => $recentReg,
            'logoutUrl'      => site_url('logout'),
            'csrf'           => csrf_hash(),
            'csrfHeader'     => csrf_header(),
            'saveUserUrl'    => site_url('admin/users/save'),
            'toggleUserUrl'  => site_url('admin/users/toggle'),
        ]);
    }

    /** Crear o editar un usuario (solo superadmin). */
    public function saveUser(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Petición JSON no válida.', 400);
        }

        $id       = isset($payload['id']) && (int) $payload['id'] > 0 ? (int) $payload['id'] : null;
        $email    = mb_strtolower(trim((string) ($payload['email'] ?? '')));
        $role     = (string) ($payload['role'] ?? UserModel::ROLE_USER);
        $password = (string) ($payload['password'] ?? '');

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 191) {
            return $this->jsonError('Introduce un correo electrónico válido.');
        }
        if (! in_array($role, [UserModel::ROLE_USER, UserModel::ROLE_SUPERADMIN], true)) {
            return $this->jsonError('Rol no válido.');
        }

        $model = new UserModel();
        $dup   = $model->findByEmail($email);
        if ($dup !== null && (int) $dup['id'] !== (int) $id) {
            return $this->jsonError('Ya existe una cuenta registrada con ese correo electrónico.', 409);
        }

        if ($id === null) {
            if (mb_strlen($password) < 8) {
                return $this->jsonError('La contraseña debe tener al menos 8 caracteres.');
            }
            $created = $model->createUser($email, $password, $role, 1);

            return $this->response->setStatusCode(201)->setJSON([
                'ok' => true,
                'id' => $created['id'],
            ]);
        }

        $existing = $model->find($id);
        if (! is_array($existing)) {
            return $this->jsonError('Usuario no encontrado.', 404);
        }

        $currentUserId = (int) (session()->get('user_id') ?? 0);
        if ($id === $currentUserId && $role !== UserModel::ROLE_SUPERADMIN) {
            return $this->jsonError('No puedes quitarte a ti mismo el rol de superadmin.');
        }

        $data = [
            'email' => $email,
            'role'  => $role,
        ];
        if ($password !== '') {
            if (mb_strlen($password) < 8) {
                return $this->jsonError('La nueva contraseña debe tener al menos 8 caracteres.');
            }
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);
        if ($id === $currentUserId) {
            session()->set('user_email', $email);
        }

        return $this->response->setJSON(['ok' => true, 'id' => $id]);
    }

    /** Bloquea o desbloquea un usuario registrado (solo superadmin; nunca a sí mismo). */
    public function toggleUserBlock(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Petición JSON no válida.', 400);
        }

        $id            = (int) ($payload['id'] ?? 0);
        $currentUserId = (int) (session()->get('user_id') ?? 0);
        if ($id <= 0) {
            return $this->jsonError('Usuario no válido.');
        }
        if ($id === $currentUserId) {
            return $this->jsonError('No puedes bloquear tu propia cuenta.');
        }

        $model = new UserModel();
        $user  = $model->find($id);
        if (! is_array($user)) {
            return $this->jsonError('Usuario no encontrado.', 404);
        }

        $newState = ((int) ($user['is_active'] ?? 1)) === 1 ? 0 : 1;
        $model->update($id, ['is_active' => $newState]);

        return $this->response->setJSON(['ok' => true, 'is_active' => $newState]);
    }

    /** Página de perfil del usuario autenticado (editar email/contraseña o eliminar cuenta). */
    public function profile(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $user   = (new UserModel())->find($userId);
        if (! is_array($user)) {
            return view('errors/html/error_404', ['message' => 'Usuario no encontrado.']);
        }

        $userRole  = (string) ($user['role'] ?? UserModel::ROLE_USER);
        $recentReg = $userRole === UserModel::ROLE_SUPERADMIN
            ? (new VisitorAnalyticsModel())->countRecentConversions()
            : 0;

        return view('admin/profile', [
            'user'           => $user,
            'userEmail'      => (string) $user['email'],
            'userRole'       => $userRole,
            'adminUrl'       => site_url('admin'),
            'usersUrl'       => site_url('admin/users'),
            'analyticsUrl'   => site_url('admin/analytics'),
            'methodologyUrl' => site_url('admin/methodology'),
            'profileUrl'     => site_url('admin/profile'),
            'recentRegCount' => $recentReg,
            'logoutUrl'      => site_url('logout'),
            'csrf'           => csrf_hash(),
            'csrfHeader'     => csrf_header(),
            'saveUrl'        => site_url('admin/profile/save'),
            'deleteUrl'      => site_url('admin/profile/delete'),
        ]);
    }

    /** Actualiza el email y/o contraseña del usuario autenticado. */
    public function saveProfile(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Petición JSON no válida.', 400);
        }

        $userId = (int) (session()->get('user_id') ?? 0);
        $model  = new UserModel();
        $user   = $model->find($userId);
        if (! is_array($user)) {
            return $this->jsonError('Usuario no encontrado.', 404);
        }

        $currentPassword = (string) ($payload['current_password'] ?? '');
        if ($currentPassword === '' || ! password_verify($currentPassword, (string) $user['password_hash'])) {
            return $this->jsonError('La contraseña actual no es correcta.', 401);
        }

        $email       = mb_strtolower(trim((string) ($payload['email'] ?? '')));
        $newPassword = (string) ($payload['new_password'] ?? '');
        $confirm     = (string) ($payload['new_password_confirm'] ?? '');

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 191) {
            return $this->jsonError('Introduce un correo electrónico válido.');
        }

        $dup = $model->findByEmail($email);
        if ($dup !== null && (int) $dup['id'] !== $userId) {
            return $this->jsonError('Ese correo electrónico ya está en uso.', 409);
        }

        $data = ['email' => $email];
        if ($newPassword !== '') {
            if (mb_strlen($newPassword) < 8) {
                return $this->jsonError('La nueva contraseña debe tener al menos 8 caracteres.');
            }
            if ($newPassword !== $confirm) {
                return $this->jsonError('Las contraseñas nuevas no coinciden.');
            }
            $data['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $model->update($userId, $data);
        session()->set('user_email', $email);

        return $this->response->setJSON(['ok' => true, 'email' => $email]);
    }

    /** Elimina la cuenta del usuario autenticado tras verificar su contraseña actual. */
    public function deleteAccount(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->jsonError('Petición JSON no válida.', 400);
        }

        $userId = (int) (session()->get('user_id') ?? 0);
        $model  = new UserModel();
        $user   = $model->find($userId);
        if (! is_array($user)) {
            return $this->jsonError('Usuario no encontrado.', 404);
        }

        $currentPassword = (string) ($payload['current_password'] ?? '');
        if ($currentPassword === '' || ! password_verify($currentPassword, (string) $user['password_hash'])) {
            return $this->jsonError('La contraseña actual no es correcta.', 401);
        }

        if (($user['role'] ?? UserModel::ROLE_USER) === UserModel::ROLE_SUPERADMIN) {
            $superCount = $model->where('role', UserModel::ROLE_SUPERADMIN)->countAllResults();
            if ($superCount <= 1) {
                return $this->jsonError('No puedes eliminar el único superadmin del sistema.');
            }
        }

        $db = $model->db;
        if ($db->tableExists('visitor_profiles')) {
            $db->table('visitor_profiles')->where('converted_user_id', $userId)->update(['converted_user_id' => null]);
        }
        if ($db->tableExists('history_entries')) {
            $db->table('history_entries')->where('user_id', $userId)->delete();
        }

        $model->delete($userId);

        $session = session();
        $session->remove(['user_id', 'user_email', 'user_role']);
        $session->regenerate(true);

        return $this->response->setJSON(['ok' => true, 'redirect' => site_url('/')]);
    }

    private function jsonError(string $message, int $status = 422): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON(['ok' => false, 'error' => $message]);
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

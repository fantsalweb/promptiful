<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\AnalyticsAid;
use App\Libraries\SettingsService;
use App\Libraries\Visitor;
use App\Models\DailyAnalyticsModel;
use App\Models\HistoryModel;
use App\Models\UserModel;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;

/** Autenticación de usuarios: login, registro y cierre de sesión. */
class Auth extends BaseController
{
    public function login(): ResponseInterface
    {
        $input = $this->request->getJSON(true);
        if (! is_array($input)) {
            return $this->fail('Petición no válida.', 400);
        }

        $email    = mb_strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->fail('Introduce un correo electrónico válido.', 422);
        }
        if ($password === '') {
            return $this->fail('Introduce tu contraseña.', 422);
        }

        $users = new UserModel();
        $user  = $users->findByEmail($email);
        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return $this->fail('El correo electrónico o la contraseña no son correctos.', 401);
        }
        if ((int) ($user['is_active'] ?? 1) !== 1) {
            return $this->fail('Tu cuenta está bloqueada. Contacta con un administrador.', 403);
        }

        $role = (string) ($user['role'] ?? UserModel::ROLE_USER);
        $this->startUserSession((int) $user['id'], $user['email'], $role);
        $this->claimBrowserHistory((int) $user['id']);

        return $this->response->setJSON([
            'ok'       => true,
            'redirect' => $this->redirectForRole($role),
            'user'     => ['email' => $user['email'], 'role' => $role],
        ]);
    }

    public function register(): ResponseInterface
    {
        $input = $this->request->getJSON(true);
        if (! is_array($input)) {
            return $this->fail('Petición no válida.', 400);
        }

        $email           = mb_strtolower(trim((string) ($input['email'] ?? '')));
        $password        = (string) ($input['password'] ?? '');
        $passwordConfirm = (string) ($input['password_confirm'] ?? '');

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 191) {
            return $this->fail('Introduce un correo electrónico válido.', 422);
        }
        if (mb_strlen($password) < 8) {
            return $this->fail('La contraseña debe tener al menos 8 caracteres.', 422);
        }
        if ($password !== $passwordConfirm) {
            return $this->fail('Las contraseñas no coinciden.', 422);
        }

        $users = new UserModel();
        if ($users->findByEmail($email) !== null) {
            return $this->fail('Ya existe una cuenta registrada con ese correo electrónico.', 409);
        }

        $created = $users->createUser($email, $password);
        $this->startUserSession($created['id'], $email, $created['role']);
        $this->claimBrowserHistory((int) $created['id']);

        // Nivel 1: conteo agregado diario de registros (sin vincular visita con usuario)
        (new DailyAnalyticsModel())->recordRegistration();

        // Nivel 2: atribución individual únicamente con consentimiento expreso y cookie `pf_aid`
        $aid = (new AnalyticsAid($this->request, $this->response))->id();
        if ($aid !== null) {
            (new VisitorAnalyticsModel())->recordRegistration($aid, $created['id']);
        }

        return $this->response->setStatusCode(201)->setJSON([
            'ok'       => true,
            'redirect' => $this->redirectForRole($created['role']),
            'user'     => ['email' => $email, 'role' => $created['role']],
        ]);
    }

    public function logout()
    {
        $session = session();
        $session->remove(['user_id', 'user_email', 'user_role']);
        $session->regenerate(true);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'       => true,
                'redirect' => site_url('/'),
            ]);
        }

        return redirect()->to('/');
    }

    private function claimBrowserHistory(int $userId): void
    {
        $vid = (new Visitor($this->request, $this->response))->id();
        if ($vid === null || $vid === '') {
            return;
        }
        $settings = (new SettingsService())->getQuotaConfig();
        (new HistoryModel())->claimVisitorHistory($vid, $userId, $settings[SettingsService::KEY_USER_HISTORY_MAX]);
    }

    private function startUserSession(int $userId, string $email, string $role): void
    {
        $session = session();
        $session->regenerate();
        $session->set([
            'user_id'    => $userId,
            'user_email' => $email,
            'user_role'  => $role,
        ]);
    }

    private function redirectForRole(string $role): string
    {
        return $role === UserModel::ROLE_SUPERADMIN
            ? site_url('admin/dashboard')
            : site_url('admin');
    }

    private function fail(string $message, int $status): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'ok'    => false,
            'error' => $message,
        ]);
    }
}

<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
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

        $this->startUserSession((int) $user['id'], $user['email']);

        return $this->response->setJSON([
            'ok'       => true,
            'redirect' => site_url('admin'),
            'user'     => ['email' => $user['email']],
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

        $userId = $users->createUser($email, $password);
        $this->startUserSession($userId, $email);

        return $this->response->setStatusCode(201)->setJSON([
            'ok'       => true,
            'redirect' => site_url('admin'),
            'user'     => ['email' => $email],
        ]);
    }

    public function logout()
    {
        $session = session();
        $session->remove(['user_id', 'user_email']);
        $session->regenerate(true);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'       => true,
                'redirect' => site_url('/'),
            ]);
        }

        return redirect()->to('/');
    }

    private function startUserSession(int $userId, string $email): void
    {
        $session = session();
        $session->regenerate();
        $session->set([
            'user_id'    => $userId,
            'user_email' => $email,
        ]);
    }

    private function fail(string $message, int $status): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'ok'    => false,
            'error' => $message,
        ]);
    }
}

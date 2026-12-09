<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Protege las rutas privadas (/admin): requiere sesión de usuario autenticado. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            if ($request->isAJAX()) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['ok' => false, 'error' => 'Debes iniciar sesión para continuar.']);
            }

            return redirect()->to('/');
        }

        $user = (new UserModel())->find($userId);
        if (! is_array($user) || (int) ($user['is_active'] ?? 1) !== 1) {
            session()->remove(['user_id', 'user_email', 'user_role']);
            if ($request->isAJAX()) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON(['ok' => false, 'error' => 'Tu cuenta no está disponible o ha sido bloqueada.']);
            }

            return redirect()->to('/');
        }

        $role = (string) ($user['role'] ?? UserModel::ROLE_USER);
        session()->set([
            'user_email' => (string) $user['email'],
            'user_role'  => $role,
        ]);

        if (is_array($arguments) && $arguments !== []) {
            if (! in_array($role, $arguments, true)) {
                if ($request->isAJAX()) {
                    return service('response')
                        ->setStatusCode(403)
                        ->setJSON(['ok' => false, 'error' => 'No tienes permisos para acceder a esta sección.']);
                }

                return redirect()->to('/admin');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Sin acciones posteriores
    }
}

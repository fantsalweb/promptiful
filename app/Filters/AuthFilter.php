<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Protege las rutas privadas (/admin): requiere sesión de usuario autenticado. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('user_id')) {
            if ($request->isAJAX()) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['ok' => false, 'error' => 'Debes iniciar sesión para continuar.']);
            }

            return redirect()->to('/');
        }

        if (is_array($arguments) && $arguments !== []) {
            $role = (string) (session()->get('user_role') ?? 'user');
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

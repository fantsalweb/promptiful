<?php

namespace Tests\Unit;

use App\Controllers\Admin;
use App\Controllers\Api\Auth;
use App\Models\UserModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\SiteURI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\App;
use Psr\Log\NullLogger;

/**
 * Pruebas para gestión de usuarios por superadmin (crear, editar, bloquear)
 * y edición/eliminación de perfil por usuarios registrados.
 */
final class UserManagementAndProfileTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate   = true;
    protected $namespace = 'App';

    private function jsonRequest(string $controllerClass, string $method, array $payload): array
    {
        $config  = new App();
        $request = new IncomingRequest($config, new SiteURI($config), json_encode($payload), new UserAgent());
        $request->setHeader('Content-Type', 'application/json');

        $controller = new $controllerClass();
        $controller->initController($request, new Response($config), new NullLogger());
        $response = $controller->{$method}();

        return [
            'status' => $response->getStatusCode(),
            'body'   => json_decode((string) $response->getBody(), true) ?? [],
        ];
    }

    public function testSuperadminCanCreateEditAndBlockUsersAndBlockedCannotLogin(): void
    {
        $model = new UserModel();
        $admin = $model->createUser('admin@example.com', 'password123', UserModel::ROLE_SUPERADMIN);
        session()->set([
            'user_id'    => $admin['id'],
            'user_email' => 'admin@example.com',
            'user_role'  => UserModel::ROLE_SUPERADMIN,
        ]);

        // Crear usuario estándar y otro superadmin
        $resUser = $this->jsonRequest(Admin::class, 'saveUser', [
            'email'    => 'normal@example.com',
            'role'     => 'user',
            'password' => 'secret1234',
        ]);
        $this->assertSame(201, $resUser['status']);
        $normalId = (int) ($resUser['body']['id'] ?? 0);
        $this->assertGreaterThan(0, $normalId);

        $resSuper = $this->jsonRequest(Admin::class, 'saveUser', [
            'email'    => 'super2@example.com',
            'role'     => 'superadmin',
            'password' => 'secret1234',
        ]);
        $this->assertSame(201, $resSuper['status']);
        $super2 = $model->find((int) $resSuper['body']['id']);
        $this->assertSame('superadmin', $super2['role']);

        // Superadmin no puede quitarse el rol a sí mismo
        $selfDemote = $this->jsonRequest(Admin::class, 'saveUser', [
            'id'    => $admin['id'],
            'email' => 'admin@example.com',
            'role'  => 'user',
        ]);
        $this->assertSame(422, $selfDemote['status']);

        // Superadmin no puede bloquearse a sí mismo
        $selfBlock = $this->jsonRequest(Admin::class, 'toggleUserBlock', ['id' => $admin['id']]);
        $this->assertSame(422, $selfBlock['status']);

        // Bloquear al usuario normal
        $blockRes = $this->jsonRequest(Admin::class, 'toggleUserBlock', ['id' => $normalId]);
        $this->assertSame(200, $blockRes['status']);
        $this->assertSame(0, $blockRes['body']['is_active'] ?? null);

        // El usuario bloqueado no puede hacer login
        $loginBlocked = $this->jsonRequest(Auth::class, 'login', [
            'email'    => 'normal@example.com',
            'password' => 'secret1234',
        ]);
        $this->assertSame(403, $loginBlocked['status']);

        // Desbloquear permite volver a hacer login
        $unblockRes = $this->jsonRequest(Admin::class, 'toggleUserBlock', ['id' => $normalId]);
        $this->assertSame(1, $unblockRes['body']['is_active'] ?? null);

        $loginOk = $this->jsonRequest(Auth::class, 'login', [
            'email'    => 'normal@example.com',
            'password' => 'secret1234',
        ]);
        $this->assertSame(200, $loginOk['status']);
    }

    public function testRegisteredUserCanEditProfileAndDeleteOwnAccount(): void
    {
        $model = new UserModel();
        $user  = $model->createUser('user@example.com', 'oldpass123', UserModel::ROLE_USER);
        session()->set([
            'user_id'    => $user['id'],
            'user_email' => 'user@example.com',
            'user_role'  => UserModel::ROLE_USER,
        ]);

        // Contraseña actual errónea
        $badSave = $this->jsonRequest(Admin::class, 'saveProfile', [
            'email'            => 'user2@example.com',
            'current_password' => 'wrongpass',
        ]);
        $this->assertSame(401, $badSave['status']);

        // Actualizar email y contraseña
        $okSave = $this->jsonRequest(Admin::class, 'saveProfile', [
            'email'                => 'user2@example.com',
            'new_password'         => 'newpass1234',
            'new_password_confirm' => 'newpass1234',
            'current_password'     => 'oldpass123',
        ]);
        $this->assertSame(200, $okSave['status']);
        $updated = $model->find($user['id']);
        $this->assertSame('user2@example.com', $updated['email']);
        $this->assertTrue(password_verify('newpass1234', (string) $updated['password_hash']));

        // Eliminar su propia cuenta
        $delRes = $this->jsonRequest(Admin::class, 'deleteAccount', [
            'current_password' => 'newpass1234',
        ]);
        $this->assertSame(200, $delRes['status']);
        $this->assertTrue($delRes['body']['ok'] ?? false);
        $this->assertNull($model->find($user['id']));
        $this->assertNull(session()->get('user_id'));
    }
}

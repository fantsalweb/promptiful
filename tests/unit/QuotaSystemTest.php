<?php

namespace Tests\Unit;

use App\Controllers\AdminSettings;
use App\Libraries\QuotaService;
use App\Libraries\SettingsService;
use App\Models\UserModel;
use App\Models\UserQuotaUsageModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\SiteURI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\App;
use Psr\Log\NullLogger;

/**
 * Pruebas del sistema de cuotas configurables:
 * - Configuración persistente en app_settings y validación en /admin/settings.
 * - Significado explícito de 0 = bloqueado.
 * - Límites dinámicos para visitantes (pf_vid + IP) y usuarios registrados (user_id + período).
 * - Renovación automática de período y exención de superadmin.
 * - Reservas transaccionales, idempotencia por request_id y liberación.
 */
final class QuotaSystemTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate   = true;
    protected $namespace = 'App';

    private function callSaveSettings(array $payload): array
    {
        $config  = new App();
        $request = new IncomingRequest($config, new SiteURI($config), json_encode($payload), new UserAgent());
        $request->setHeader('Content-Type', 'application/json');

        $controller = new AdminSettings();
        $controller->initController($request, new Response($config), new NullLogger());
        $response = $controller->save();

        return [
            'status' => $response->getStatusCode(),
            'body'   => json_decode((string) $response->getBody(), true) ?? [],
        ];
    }

    public function testSettingsValidationAndPersistenceWithAuditMetadata(): void
    {
        $userModel = new UserModel();
        $admin     = $userModel->createUser('super@example.com', 'secret1234', UserModel::ROLE_SUPERADMIN);
        session()->set([
            'user_id'    => $admin['id'],
            'user_email' => 'super@example.com',
            'user_role'  => UserModel::ROLE_SUPERADMIN,
        ]);

        // Rechaza negativos, ventana < 1 y períodos desconocidos
        $badNeg = $this->callSaveSettings([
            'visitor_max_generations' => -1,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 20,
            'user_quota_period'       => 'monthly',
        ]);
        $this->assertSame(422, $badNeg['status']);

        $badWin = $this->callSaveSettings([
            'visitor_max_generations' => 5,
            'visitor_window_days'     => 0,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 20,
            'user_quota_period'       => 'monthly',
        ]);
        $this->assertSame(422, $badWin['status']);

        $badPeriod = $this->callSaveSettings([
            'visitor_max_generations' => 5,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 20,
            'user_quota_period'       => 'yearly',
        ]);
        $this->assertSame(422, $badPeriod['status']);

        // Guardado válido
        $ok = $this->callSaveSettings([
            'visitor_max_generations' => 2,
            'visitor_window_days'     => 7,
            'ip_max_generations'      => 3,
            'user_max_generations'    => 4,
            'user_quota_period'       => 'monthly',
        ]);
        $this->assertSame(200, $ok['status']);
        $this->assertTrue($ok['body']['ok'] ?? false);
        $this->assertSame(2, $ok['body']['config']['visitor_max_generations'] ?? null);
        $this->assertSame('super@example.com', $ok['body']['meta']['user_max_generations']['updated_by_email'] ?? null);
    }

    public function testZeroMeansBlockedAndVisitorIpLimitsApplyDynamically(): void
    {
        $settings = new SettingsService();
        $user     = (new UserModel())->createUser('u1@example.com', 'secret1234', UserModel::ROLE_USER);

        // 0 en visitante y 0 en usuario => bloqueado (nunca ilimitado)
        $settings->validateAndSave([
            'visitor_max_generations' => 0,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 0,
            'user_quota_period'       => 'monthly',
        ], 1);

        $quota = new QuotaService($settings);
        $vRes  = $quota->reserve('req-v0', null, null, 'vid_a', 'ip_1');
        $this->assertFalse($vRes['ok']);
        $this->assertSame(429, $vRes['status']);

        $uRes = $quota->reserve('req-u0', $user['id'], UserModel::ROLE_USER, null, 'ip_1');
        $this->assertFalse($uRes['ok']);
        $this->assertSame(429, $uRes['status']);

        // Ampliar límite visitante a 2 e IP a 1 => segundo visitante en la misma IP queda bloqueado tras el primero
        $settings->validateAndSave([
            'visitor_max_generations' => 2,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 1,
            'user_max_generations'    => 20,
            'user_quota_period'       => 'monthly',
        ], 1);

        $r1 = $quota->reserve('req-ip-1', null, null, 'vid_1', 'ip_shared');
        $this->assertTrue($r1['ok']);
        $quota->commit('req-ip-1', ['type' => 'final', 'prompt' => ['a' => 'b']], null, null, 'vid_1', 'ip_shared');

        $r2 = $quota->reserve('req-ip-2', null, null, 'vid_2', 'ip_shared');
        $this->assertFalse($r2['ok']);
        $this->assertSame(429, $r2['status']);
    }

    public function testRegisteredUserQuotaRolloverMidPeriodChangeSuperadminAndIdempotency(): void
    {
        $settings  = new SettingsService();
        $userModel = new UserModel();
        $super     = $userModel->createUser('s@example.com', 'secret1234', UserModel::ROLE_SUPERADMIN);
        $user      = $userModel->createUser('u@example.com', 'secret1234', UserModel::ROLE_USER);

        $settings->validateAndSave([
            'visitor_max_generations' => 5,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 2,
            'user_quota_period'       => 'monthly',
        ], $super['id']);

        $quota = new QuotaService($settings);
        $decTs = strtotime('2026-12-15 12:00:00');
        $janTs = strtotime('2027-01-02 10:00:00');

        // Reserva en curso bloquea duplicado con mismo request_id
        $res1 = $quota->reserve('req-dup', $user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $this->assertTrue($res1['ok']);
        $dupInFlight = $quota->reserve('req-dup', $user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $this->assertFalse($dupInFlight['ok']);
        $this->assertSame(409, $dupInFlight['status']);

        // Commit consume 1; reintento con mismo request_id devuelve respuesta cacheada sin volver a descontar
        $state1 = $quota->commit('req-dup', ['type' => 'final', 'categoria' => 'text'], $user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $this->assertSame(1, $state1['used']);
        $this->assertSame(1, $state1['remaining']);
        $this->assertSame('2027-01-01', $state1['renew_at']);

        $retry = $quota->reserve('req-dup', $user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $this->assertTrue($retry['ok']);
        $this->assertTrue($retry['idempotent'] ?? false);
        $this->assertSame(1, $retry['quota']['used']);

        // Segunda generación agotaría el límite de 2; si falla y se libera, sigue quedando 1 disponible
        $res2 = $quota->reserve('req-rel', $user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $this->assertTrue($res2['ok']);
        $quota->release('req-rel');
        $afterRel = $quota->status($user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $this->assertSame(1, $afterRel['remaining']);

        // Consumir la segunda
        $quota->reserve('req-2', $user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $quota->commit('req-2', ['type' => 'final'], $user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $blockedDec = $quota->reserve('req-3', $user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $this->assertFalse($blockedDec['ok']);
        $this->assertSame(429, $blockedDec['status']);

        // Subir el límite a mitad de mes aplica de inmediato conservando las 2 ya usadas
        $settings->validateAndSave([
            'visitor_max_generations' => 5,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 5,
            'user_quota_period'       => 'monthly',
        ], $super['id']);
        $midMonth = $quota->status($user['id'], UserModel::ROLE_USER, null, 'ip_u', $decTs);
        $this->assertSame(5, $midMonth['limit']);
        $this->assertSame(2, $midMonth['used']);
        $this->assertSame(3, $midMonth['remaining']);
        $this->assertFalse($midMonth['blocked']);

        // Al cambiar a enero 2027, el contador arranca en 0 automáticamente y diciembre se conserva
        $janStatus = $quota->status($user['id'], UserModel::ROLE_USER, null, 'ip_u', $janTs);
        $this->assertSame(0, $janStatus['used']);
        $this->assertSame(5, $janStatus['remaining']);
        $this->assertSame('2027-02-01', $janStatus['renew_at']);

        $decRow = (new UserQuotaUsageModel())
            ->where('user_id', $user['id'])
            ->where('period_start', '2026-12-01')
            ->first();
        $this->assertSame(2, (int) ($decRow['generations_used'] ?? 0));

        // Superadmin no queda bloqueado incluso con límite 0, y su uso se sigue registrando
        $settings->validateAndSave([
            'visitor_max_generations' => 5,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 0,
            'user_quota_period'       => 'monthly',
        ], $super['id']);
        $sRes = $quota->reserve('req-super', $super['id'], UserModel::ROLE_SUPERADMIN, null, 'ip_s', $decTs);
        $this->assertTrue($sRes['ok']);
        $sState = $quota->commit('req-super', ['type' => 'final'], $super['id'], UserModel::ROLE_SUPERADMIN, null, 'ip_s', $decTs);
        $this->assertFalse($sState['blocked']);
        $this->assertSame(1, $sState['used']);
    }
}

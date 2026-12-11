<?php

namespace Tests\Unit;

use App\Controllers\Api\History;
use App\Libraries\SettingsService;
use App\Models\HistoryModel;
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
 * Pruebas para el límite configurable de historial en usuarios registrados y visitantes.
 */
final class HistoryLimitTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate   = true;
    protected $namespace = 'App';

    private function callHistoryAction(array $payload): array
    {
        $config  = new App();
        $request = new IncomingRequest($config, new SiteURI($config), json_encode($payload), new UserAgent());
        $request->setHeader('Content-Type', 'application/json');

        $controller = new History();
        $controller->initController($request, new Response($config), new NullLogger());
        $response = $controller->action();

        return [
            'status' => $response->getStatusCode(),
            'body'   => json_decode((string) $response->getBody(), true) ?? [],
        ];
    }

    public function testUserHistoryLimitIsConfigurableFavoritesPreservedAndZeroDisables(): void
    {
        $settings = new SettingsService();
        $user     = (new UserModel())->createUser('hist@example.com', 'secret1234', UserModel::ROLE_USER);

        $bad = $settings->validateAndSave([
            'visitor_max_generations' => 5,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 20,
            'user_quota_period'       => 'monthly',
            'visitor_history_max'     => 5,
            'user_history_max'        => -2,
        ], $user['id']);
        $this->assertFalse($bad['ok']);

        $ok = $settings->validateAndSave([
            'visitor_max_generations' => 5,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 20,
            'user_quota_period'       => 'monthly',
            'visitor_history_max'     => 2,
            'user_history_max'        => 2,
        ], $user['id']);
        $this->assertTrue($ok['ok']);

        session()->set([
            'user_id'    => $user['id'],
            'user_email' => 'hist@example.com',
            'user_role'  => UserModel::ROLE_USER,
        ]);

        // Añadir 3 prompts, marcando el primero como favorito -> se conserva el favorito + el más reciente
        $r1 = $this->callHistoryAction(['action' => 'add', 'request' => 'Req 1', 'prompt' => 'Prompt 1', 'type' => 'texto']);
        $id1 = (string) ($r1['body']['id'] ?? '');
        $this->assertNotSame('', $id1);
        $this->callHistoryAction(['action' => 'update', 'id' => $id1, 'fav' => true]);

        $this->callHistoryAction(['action' => 'add', 'request' => 'Req 2', 'prompt' => 'Prompt 2', 'type' => 'texto']);
        $r3 = $this->callHistoryAction(['action' => 'add', 'request' => 'Req 3', 'prompt' => 'Prompt 3', 'type' => 'texto']);

        $items  = $r3['body']['items'] ?? [];
        $titles = array_column($items, 'title');
        $this->assertSame(2, $r3['body']['history_max'] ?? null);
        $this->assertCount(2, $items);
        $this->assertContains('Req 1', $titles);
        $this->assertContains('Req 3', $titles);
        $this->assertNotContains('Req 2', $titles);

        // Con user_history_max = 0, no guarda nuevos prompts
        $settings->validateAndSave([
            'visitor_max_generations' => 5,
            'visitor_window_days'     => 30,
            'ip_max_generations'      => 15,
            'user_max_generations'    => 20,
            'user_quota_period'       => 'monthly',
            'visitor_history_max'     => 2,
            'user_history_max'        => 0,
        ], $user['id']);

        $r4 = $this->callHistoryAction(['action' => 'add', 'request' => 'Req 4', 'prompt' => 'Prompt 4', 'type' => 'texto']);
        $this->assertSame(0, $r4['body']['history_max'] ?? null);
        $this->assertTrue($r4['body']['disabled'] ?? false);
        $this->assertCount(2, $r4['body']['items'] ?? []);
    }

    public function testClaimVisitorHistoryImportsAndPrunesToUserMax(): void
    {
        $model = new HistoryModel();
        $user  = (new UserModel())->createUser('claim@example.com', 'secret1234', UserModel::ROLE_USER);

        $model->addForOwner(null, 'vid_abc', 'Anon 1', 'P1', 'texto', false, [], 5);
        $model->addForOwner(null, 'vid_abc', 'Anon 2', 'P2', 'texto', false, [], 5);
        $model->addForOwner(null, 'vid_abc', 'Anon 3', 'P3', 'texto', false, [], 5);

        $model->claimVisitorHistory('vid_abc', $user['id'], 2);

        $userItems = $model->listForOwner($user['id'], null);
        $this->assertCount(2, $userItems);
        $this->assertSame([], $model->listForOwner(null, 'vid_abc'));
    }
}

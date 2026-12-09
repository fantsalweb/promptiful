<?php

namespace Tests\Unit;

use App\Controllers\AdminMethodology;
use App\Models\PromptCategoryModalityModel;
use App\Models\PromptCategoryModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\SiteURI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\App;
use Psr\Log\NullLogger;

/**
 * Pruebas unitarias para la ordenación por intercambio de vecinos en AdminMethodology::reorder().
 */
final class AdminMethodologyReorderTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate   = true;
    protected $namespace = 'App';

    private function callReorder(array $payload): array
    {
        $config  = new App();
        $uri     = new SiteURI($config);
        $request = new IncomingRequest($config, $uri, json_encode($payload), new UserAgent());
        $request->setHeader('Content-Type', 'application/json');

        $controller = new AdminMethodology();
        $controller->initController($request, new Response($config), new NullLogger());

        $response = $controller->reorder();

        return json_decode((string) $response->getBody(), true) ?? [];
    }

    public function testReorderSwapsAdjacentCategoriesEvenWithTiesOrGaps(): void
    {
        $catModel = new PromptCategoryModel();
        $id1      = (int) $catModel->insert([
            'code'          => 'cat_a',
            'name'          => 'Cat A',
            'description'   => '',
            'display_order' => 1,
            'is_active'     => 1,
        ], true);
        $id2 = (int) $catModel->insert([
            'code'          => 'cat_b',
            'name'          => 'Cat B',
            'description'   => '',
            'display_order' => 1, // empate intencionado
            'is_active'     => 1,
        ], true);
        $id3 = (int) $catModel->insert([
            'code'          => 'cat_c',
            'name'          => 'Cat C',
            'description'   => '',
            'display_order' => 10, // hueco intencionado
            'is_active'     => 1,
        ], true);

        // Subir cat_c debe intercambiarla con cat_b y normalizar 1, 2, 3
        $res = $this->callReorder(['entity' => 'category', 'id' => $id3, 'direction' => 'up']);
        $this->assertTrue($res['ok'] ?? false);
        $this->assertTrue($res['changed'] ?? false);
        $this->assertSame(2, $res['display_order'] ?? null);

        $ordered = $catModel->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        $this->assertSame([$id1, $id3, $id2], array_map(static fn (array $r): int => (int) $r['id'], $ordered));
        $this->assertSame([1, 2, 3], array_map(static fn (array $r): int => (int) $r['display_order'], $ordered));

        // Subir el primero no cambia nada
        $resTop = $this->callReorder(['entity' => 'category', 'id' => $id1, 'direction' => 'up']);
        $this->assertTrue($resTop['ok'] ?? false);
        $this->assertFalse($resTop['changed'] ?? true);
    }

    public function testReorderModalityOnlySwapsWithinSameCategory(): void
    {
        $catModel = new PromptCategoryModel();
        $modModel = new PromptCategoryModalityModel();

        $cat1 = (int) $catModel->insert(['code' => 'c1', 'name' => 'C1', 'description' => '', 'display_order' => 1, 'is_active' => 1], true);
        $cat2 = (int) $catModel->insert(['code' => 'c2', 'name' => 'C2', 'description' => '', 'display_order' => 2, 'is_active' => 1], true);

        $m1 = (int) $modModel->insert(['category_id' => $cat1, 'code' => 'm1', 'name' => 'M1', 'description' => '', 'display_order' => 1, 'is_active' => 1], true);
        $m2 = (int) $modModel->insert(['category_id' => $cat1, 'code' => 'm2', 'name' => 'M2', 'description' => '', 'display_order' => 2, 'is_active' => 1], true);
        $m3 = (int) $modModel->insert(['category_id' => $cat2, 'code' => 'm3', 'name' => 'M3', 'description' => '', 'display_order' => 1, 'is_active' => 1], true);

        // Bajar m1 intercambia con m2 dentro de cat1, sin afectar m3
        $res = $this->callReorder(['entity' => 'modality', 'id' => $m1, 'direction' => 'down']);
        $this->assertTrue($res['ok'] ?? false);
        $this->assertTrue($res['changed'] ?? false);
        $this->assertSame(2, $res['display_order'] ?? null);

        $cat1Mods = $modModel->where('category_id', $cat1)->orderBy('display_order', 'ASC')->findAll();
        $this->assertSame([$m2, $m1], array_map(static fn (array $r): int => (int) $r['id'], $cat1Mods));

        // m3 es única en cat2: intentar subir no debe cambiar nada
        $resOther = $this->callReorder(['entity' => 'modality', 'id' => $m3, 'direction' => 'up']);
        $this->assertTrue($resOther['ok'] ?? false);
        $this->assertFalse($resOther['changed'] ?? true);
    }
}

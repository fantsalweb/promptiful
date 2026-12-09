<?php

namespace Tests\Unit;

use App\Controllers\AdminMethodology;
use App\Controllers\Home;
use App\Database\Seeds\MethodologySeeder;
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
 * Pruebas para ejemplos dinámicos por categoría activa en la landing y edición desde superadmin.
 */
final class LandingExamplesTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate   = true;
    protected $namespace = 'App';
    protected $seed      = MethodologySeeder::class;

    public function testSaveCategoryPersistsExampleFieldsAndLandingFiltersInactiveAndEmpty(): void
    {
        $catModel = new PromptCategoryModel();
        $textCat  = $catModel->where('code', 'text')->first();
        $this->assertNotNull($textCat);

        // 1. Actualizar ejemplo de 'text' desde AdminMethodology::save()
        $config  = new App();
        $request = new IncomingRequest($config, new SiteURI($config), json_encode([
            'entity'          => 'category',
            'id'              => (int) $textCat['id'],
            'code'            => 'text',
            'name'            => 'Texto',
            'description'     => (string) $textCat['description'],
            'example_quote'   => 'Idea editada desde superadmin',
            'example_excerpt' => '**Rol:** Editor experto <script>alert(1)</script>.',
            'display_order'   => 1,
            'is_active'       => 1,
        ]), new UserAgent());
        $request->setHeader('Content-Type', 'application/json');

        $admin = new AdminMethodology();
        $admin->initController($request, new Response($config), new NullLogger());
        $saveRes = json_decode((string) $admin->save()->getBody(), true);
        $this->assertTrue($saveRes['ok'] ?? false);

        // 2. Desactivar 'image' y vaciar ejemplo de 'video'
        $imageCat = $catModel->where('code', 'image')->first();
        $videoCat = $catModel->where('code', 'video')->first();
        $catModel->update((int) $imageCat['id'], ['is_active' => 0]);
        $catModel->update((int) $videoCat['id'], ['example_quote' => null, 'example_excerpt' => null]);

        // 3. Construir $anatomy solo con categorías activas (mismo filtro que Home::landingAnatomy)
        $activeCats = $catModel->where('is_active', 1)->orderBy('display_order', 'ASC')->findAll();
        $anatomy    = array_map(static fn (array $c): array => [
            'code'            => (string) $c['code'],
            'name'            => (string) $c['name'],
            'icon'            => '📝',
            'description'     => (string) $c['description'],
            'example_quote'   => trim((string) ($c['example_quote'] ?? '')),
            'example_excerpt' => trim((string) ($c['example_excerpt'] ?? '')),
            'tools'           => '',
            'items'           => [],
            'modalities'      => [],
        ], $activeCats);

        $html = view('partials/landing_examples', ['anatomy' => $anatomy]);

        $this->assertStringContainsString('«Idea editada desde superadmin»', $html);
        $this->assertStringContainsString('<strong>Rol:</strong> Editor experto &lt;script&gt;alert(1)&lt;/script&gt;.', $html);
        $this->assertStringNotContainsString('BLACK FRIDAY -40%', $html, 'Categoría inactiva no debe aparecer en #ejemplos');
        $this->assertStringNotContainsString('Travelling aéreo fluido', $html, 'Categoría sin ejemplo no debe aparecer en #ejemplos');
        $this->assertStringContainsString('Tablero Kanban ágil', $html, 'Las demás categorías activas deben seguir apareciendo');
    }
}

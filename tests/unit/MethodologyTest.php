<?php

namespace Tests\Unit;

use App\Database\Seeds\MethodologySeeder;
use App\Libraries\MethodologyService;
use App\Libraries\PromptRules;
use App\Models\AiToolModel;
use App\Models\PromptParameterModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;
use PHPUnit\Framework\TestCase;

/**
 * Pruebas de validación para la infraestructura metodológica de Promptiful.
 */
final class MethodologyTest extends TestCase
{
    private MethodologyService $service;
    private BaseConnection $db;

    protected function setUp(): void
    {
        parent::setUp();
        $this->db      = Database::connect();
        $this->service = new MethodologyService();
    }

    public function testSevenOfficialCategoriesExistInDisplayOrder(): void
    {
        $cats = $this->service->getCategories();
        $this->assertCount(7, $cats);

        $expectedCodes = ['text', 'image', 'video', 'audio_music', 'data_sql', 'code', 'project_app'];
        $actualCodes   = array_column($cats, 'code');
        $this->assertSame($expectedCodes, $actualCodes);

        $orders = array_map(static fn (array $c): int => (int) $c['display_order'], $cats);
        $this->assertSame([1, 2, 3, 4, 5, 6, 7], $orders);
    }

    public function testAudioMusicHasThreeOfficialModalities(): void
    {
        $mods = $this->service->getModalities('audio_music');
        $this->assertCount(3, $mods);
        $this->assertSame(['music', 'voice', 'sound_effects'], array_column($mods, 'code'));
    }

    public function testAllParametersFollowDisplayOrderAndExactCounts(): void
    {
        $expectedCounts = [
            ['text', null, 8],
            ['image', null, 8],
            ['video', null, 5],
            ['audio_music', 'music', 12],
            ['audio_music', 'voice', 10],
            ['audio_music', 'sound_effects', 8],
            ['data_sql', null, 11],
            ['code', null, 11],
            ['project_app', null, 16],
        ];

        $total = 0;
        foreach ($expectedCounts as [$cat, $mod, $count]) {
            $params = $this->service->getParameters($cat, $mod);
            $this->assertCount($count, $params, "Conteo de parámetros en {$cat}/" . ($mod ?? 'general'));

            $orders = array_map(static fn (array $p): int => (int) $p['display_order'], $params);
            $sorted = $orders;
            sort($sorted);
            $this->assertSame($sorted, $orders, "Orden display_order ASC en {$cat}");
            $total += count($params);
        }

        $this->assertSame(89, $total);
    }

    public function testTextRequiredParametersAndPriorities(): void
    {
        $required = $this->service->getParameters('text', null, 'required');
        $this->assertSame(['role', 'context', 'topic'], array_column($required, 'code'));

        $optional = $this->service->getParameters('text', null, 'optional');
        $this->assertSame(['format', 'tone', 'example', 'restrictions', 'success_indicators'], array_column($optional, 'code'));
    }

    public function testRulesAreStoredWithFullDescriptions(): void
    {
        $expectedRules = [
            ['text', null, 9],
            ['image', null, 9],
            ['video', null, 9],
            ['audio_music', 'music', 4],
            ['audio_music', 'voice', 4],
            ['audio_music', 'sound_effects', 4],
            ['data_sql', null, 9],
            ['code', null, 9],
            ['project_app', null, 9],
        ];

        foreach ($expectedRules as [$cat, $mod, $count]) {
            $rules = $this->service->getRules($cat, $mod);
            $this->assertCount($count, $rules, "Conteo de reglas en {$cat}/" . ($mod ?? 'general'));
            foreach ($rules as $r) {
                $this->assertNotEmpty(trim((string) $r['description']));
            }
        }
    }

    public function testAiToolsAreCentralizedWithoutDuplicatesAndScopedByModality(): void
    {
        $allTools = $this->service->getAllAiTools(false);
        $codes    = array_column($allTools, 'code');
        $this->assertCount(24, $allTools);
        $this->assertSame(count($codes), count(array_unique($codes)));

        $musicTools = $this->service->getRecommendedAiTools('audio_music', 'music');
        $this->assertSame(['suno', 'eleven_music', 'udio'], array_column($musicTools, 'tool_code'));

        $voiceTools = $this->service->getRecommendedAiTools('audio_music', 'voice');
        $this->assertSame(['elevenlabs'], array_column($voiceTools, 'tool_code'));

        $sfxTools = $this->service->getRecommendedAiTools('audio_music', 'sound_effects');
        $this->assertSame(['suno', 'elevenlabs'], array_column($sfxTools, 'tool_code'));

        // Las recomendaciones de modalidad no deben aparecer como generales de audio_music
        $generalAudioTools = $this->service->getRecommendedAiTools('audio_music', null);
        $this->assertSame([], $generalAudioTools);
    }

    public function testInactiveParametersAreExcludedFromActiveQueries(): void
    {
        $paramModel = new PromptParameterModel();
        $first      = $paramModel->where('code', 'example')->first();
        $this->assertNotNull($first);

        $paramModel->update($first['id'], ['is_active' => 0]);
        try {
            $activeCodes = array_column($this->service->getParameters('text'), 'code');
            $this->assertNotContains('example', $activeCodes);

            $allCodes = array_column($this->service->getParameters('text', null, null, null, false), 'code');
            $this->assertContains('example', $allCodes);
        } finally {
            $paramModel->update($first['id'], ['is_active' => 1]);
        }
    }

    public function testSeedersAreIdempotent(): void
    {
        $beforeParams = $this->db->table('prompt_parameters')->countAllResults();
        $beforeTools  = (new AiToolModel())->countAllResults();

        $seeder = new MethodologySeeder(new Database());
        $seeder->run();

        $afterParams = $this->db->table('prompt_parameters')->countAllResults();
        $afterTools  = (new AiToolModel())->countAllResults();

        $this->assertSame($beforeParams, $afterParams);
        $this->assertSame($beforeTools, $afterTools);
    }

    public function testExistingCoreTablesRemainIntact(): void
    {
        foreach (['users', 'history_entries', 'trial_usage', 'api_calls', 'visitor_profiles'] as $table) {
            $this->assertTrue($this->db->tableExists($table), "La tabla {$table} debe seguir existiendo");
        }
    }

    public function testPromptRulesSystemPromptAndNormalizeUseDatabaseMethodology(): void
    {
        $discoveryPrompt = PromptRules::systemPrompt(false);
        $this->assertStringContainsString('"text"', $discoveryPrompt);
        $this->assertStringContainsString('"audio_music"', $discoveryPrompt);
        $this->assertStringContainsString('role (Rol)', $discoveryPrompt);
        $this->assertStringContainsString('restrictions_permissions', $discoveryPrompt);

        $voicePrompt = PromptRules::systemPrompt(false, 'audio_music', 'voice');
        $this->assertStringContainsString('vocal_profile', $voicePrompt);
        $this->assertStringContainsString('Autorización en clonación de voces', $voicePrompt);

        $normQ = PromptRules::normalize([
            'type'      => 'questions',
            'categoria' => 'audio_music',
            'modalidad' => 'voice',
            'intro'     => 'Afina la locución',
            'questions' => [
                ['apartado' => 'vocal_profile', 'pregunta' => '¿Qué tipo de voz?', 'tipo' => 'abierta'],
                ['apartado' => 'tono', 'pregunta' => '¿Qué emoción?', 'tipo' => 'abierta'],
            ],
        ], false);
        $this->assertNotNull($normQ);
        $this->assertSame('audio_music', $normQ['categoria']);
        $this->assertSame('voice', $normQ['modalidad']);
        $this->assertSame('vocal_profile', $normQ['questions'][0]['apartado']);
        $this->assertSame('tone', $normQ['questions'][1]['apartado']);

        $normFinal = PromptRules::normalize([
            'type'      => 'final',
            'categoria' => 'text',
            'prompt'    => [
                'tone'    => 'Cercano',
                'topic'   => 'Redacta un artículo',
                'role'    => 'Redactor senior',
                'context' => 'Blog de viajes',
            ],
        ], true);
        $this->assertNotNull($normFinal);
        $this->assertSame(['role', 'context', 'topic', 'tone', 'tipo_salida', 'modalidad', 'necesita_fuentes'], array_keys($normFinal['prompt']));

        $cfg = PromptRules::frontendConfig();
        $this->assertCount(7, $cfg['categories']);
        $this->assertCount(3, $cfg['categories']['audio_music']['modalities']);
        $this->assertNotEmpty($cfg['paramHelp']['vocal_profile'] ?? '');
        $this->assertSame('elevenlabs', $cfg['categories']['audio_music']['modalities'][1]['aiTools'][0]['code']);
    }
}

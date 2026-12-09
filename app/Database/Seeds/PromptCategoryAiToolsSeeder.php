<?php

namespace App\Database\Seeds;

use App\Models\AiToolModel;
use App\Models\PromptCategoryAiToolModel;
use App\Models\PromptCategoryModalityModel;
use App\Models\PromptCategoryModel;
use CodeIgniter\Database\Seeder;

class PromptCategoryAiToolsSeeder extends Seeder
{
    public function run(): void
    {
        $catModel = new PromptCategoryModel();
        $modModel = new PromptCategoryModalityModel();
        $aiModel  = new AiToolModel();
        $relModel = new PromptCategoryAiToolModel();

        $categories = [];
        foreach ($catModel->findAll() as $c) {
            $categories[$c['code']] = (int) $c['id'];
        }

        $modalities = [];
        foreach ($modModel->findAll() as $m) {
            $modalities[(int) $m['category_id'] . ':' . $m['code']] = (int) $m['id'];
        }

        $tools = [];
        foreach ($aiModel->findAll() as $t) {
            $tools[$t['code']] = (int) $t['id'];
        }

        $upsert = static function (string $catCode, ?string $modCode, int $order, string $toolCode, string $note) use ($categories, $modalities, $tools, $relModel): void {
            if (! isset($categories[$catCode], $tools[$toolCode])) {
                return;
            }
            $catId = $categories[$catCode];
            $modId = null;
            if ($modCode !== null) {
                if (! isset($modalities[$catId . ':' . $modCode])) {
                    return;
                }
                $modId = $modalities[$catId . ':' . $modCode];
            }
            $toolId = $tools[$toolCode];

            $q = $relModel
                ->where('category_id', $catId)
                ->where('ai_tool_id', $toolId);

            if ($modId === null) {
                $q->where('modality_id IS NULL', null, false);
            } else {
                $q->where('modality_id', $modId);
            }

            $data = [
                'category_id'         => $catId,
                'modality_id'         => $modId,
                'ai_tool_id'          => $toolId,
                'recommendation_note' => $note,
                'display_order'       => $order,
                'is_active'           => 1,
            ];

            $existing = $q->first();
            if ($existing) {
                $relModel->update($existing['id'], $data);
            } else {
                $relModel->insert($data);
            }
        };

        // 1. Texto
        $upsert('text', null, 1, 'chatgpt', 'Muy versátil para redacción general, creatividad, síntesis, análisis y contenido estructurado.');
        $upsert('text', null, 2, 'claude', 'Especialmente interesante para redacción extensa, documentación y textos naturales.');
        $upsert('text', null, 3, 'gemini', 'Interesante para redacción, investigación, trabajo multimodal e integración con herramientas de Google.');

        // 2. Imagen
        $upsert('image', null, 1, 'chatgpt_images', 'Generación y edición de imágenes mediante instrucciones en lenguaje natural.');
        $upsert('image', null, 2, 'midjourney', 'Imágenes artísticas, conceptuales y composiciones visualmente elaboradas.');
        $upsert('image', null, 3, 'flux', 'Generación y edición de imágenes y flujos de trabajo personalizables.');
        $upsert('image', null, 4, 'adobe_firefly', 'Generación y edición de imágenes para flujos de trabajo creativos.');

        // 3. Vídeo
        $upsert('video', null, 1, 'runway', 'Generación de vídeo desde texto e imagen, movimiento y dirección de cámara.');
        $upsert('video', null, 2, 'veo', 'Generación audiovisual de escenas, personajes, movimiento y sonido.');
        $upsert('video', null, 3, 'kling', 'Generación de vídeo y animación de imágenes.');
        $upsert('video', null, 4, 'luma_ray', 'Generación de secuencias y contenido audiovisual.');

        // 4. Audio/Música por modalidad
        $upsert('audio_music', 'music', 1, 'suno', 'Generación de canciones completas y composiciones musicales.');
        $upsert('audio_music', 'music', 2, 'eleven_music', 'Generación de composiciones musicales.');
        $upsert('audio_music', 'music', 3, 'udio', 'Generación musical, sujeto a las condiciones operativas y de exportación vigentes.');

        $upsert('audio_music', 'voice', 1, 'elevenlabs', 'Generación de voz, locuciones, narraciones y diálogos.');

        $upsert('audio_music', 'sound_effects', 1, 'suno', 'Generación de efectos y sonidos mediante Suno Sounds.');
        $upsert('audio_music', 'sound_effects', 2, 'elevenlabs', 'Generación de efectos sonoros.');

        // 5. Datos/SQL
        $upsert('data_sql', null, 1, 'chatgpt', 'Análisis de archivos, Python, estadísticas, tablas y gráficos.');
        $upsert('data_sql', null, 2, 'claude', 'Análisis de información y generación de código para procesar datos.');
        $upsert('data_sql', null, 3, 'gemini', 'Análisis, SQL y trabajo con datos en herramientas de Google.');

        // 6. Código
        $upsert('code', null, 1, 'claude_code', 'Desarrollo, corrección de errores y tareas sobre repositorios.');
        $upsert('code', null, 2, 'openai_codex', 'Programación mediante agentes, implementación y verificación.');
        $upsert('code', null, 3, 'cursor', 'Desarrollo asistido dentro del editor y gestión del código.');
        $upsert('code', null, 4, 'github_copilot', 'Asistencia de programación, agentes e instrucciones de repositorio.');
        $upsert('code', null, 5, 'google_antigravity', 'Desarrollo con agentes, planificación y ejecución de tareas.');

        // 7. Proyecto/App
        $upsert('project_app', null, 1, 'v0_vercel', 'Interfaces web, prototipos y aplicaciones full-stack.');
        $upsert('project_app', null, 2, 'lovable', 'Construcción de aplicaciones mediante instrucciones conversacionales.');
        $upsert('project_app', null, 3, 'replit_agent', 'Desarrollo y ejecución de aplicaciones en entorno Replit.');
        $upsert('project_app', null, 4, 'google_stitch', 'Diseño de interfaces y prototipos visuales.');
        $upsert('project_app', null, 5, 'google_antigravity', 'Implementación y desarrollo mediante agentes.');
    }
}

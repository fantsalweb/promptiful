<?php

namespace App\Database\Seeds;

use App\Models\AiToolModel;
use CodeIgniter\Database\Seeder;

class AiToolsSeeder extends Seeder
{
    public function run(): void
    {
        $model = new AiToolModel();

        $tools = [
            ['code' => 'chatgpt', 'name' => 'ChatGPT', 'description' => 'Modelo conversacional multimodal versátil para redacción, análisis, datos y programación.', 'website_url' => 'https://chatgpt.com', 'tool_type' => 'llm'],
            ['code' => 'claude', 'name' => 'Claude', 'description' => 'Asistente de IA destacado en redacción extensa, documentación, análisis y código.', 'website_url' => 'https://claude.ai', 'tool_type' => 'llm'],
            ['code' => 'gemini', 'name' => 'Gemini', 'description' => 'Modelo multimodal de Google integrado con su ecosistema y herramientas de productividad.', 'website_url' => 'https://gemini.google.com', 'tool_type' => 'llm'],
            ['code' => 'chatgpt_images', 'name' => 'ChatGPT Images', 'description' => 'Generación y edición de imágenes integrada en ChatGPT mediante lenguaje natural.', 'website_url' => 'https://chatgpt.com', 'tool_type' => 'image'],
            ['code' => 'midjourney', 'name' => 'Midjourney', 'description' => 'Plataforma especializada en generación de imágenes artísticas y composiciones elaboradas.', 'website_url' => 'https://www.midjourney.com', 'tool_type' => 'image'],
            ['code' => 'flux', 'name' => 'FLUX', 'description' => 'Familia de modelos de generación y edición de imágenes con flujos personalizables.', 'website_url' => 'https://bfl.ai', 'tool_type' => 'image'],
            ['code' => 'adobe_firefly', 'name' => 'Adobe Firefly', 'description' => 'Suite de generación y edición de imágenes orientada a flujos de trabajo creativos.', 'website_url' => 'https://firefly.adobe.com', 'tool_type' => 'image'],
            ['code' => 'runway', 'name' => 'Runway', 'description' => 'Plataforma de generación y edición de vídeo desde texto e imagen con control de cámara.', 'website_url' => 'https://runwayml.com', 'tool_type' => 'video'],
            ['code' => 'veo', 'name' => 'Google Veo', 'description' => 'Modelo audiovisual de Google para generar escenas, movimiento y sonido.', 'website_url' => 'https://deepmind.google/technologies/veo/', 'tool_type' => 'video'],
            ['code' => 'kling', 'name' => 'Kling', 'description' => 'Herramienta de generación de vídeo y animación de imágenes.', 'website_url' => 'https://klingai.com', 'tool_type' => 'video'],
            ['code' => 'luma_ray', 'name' => 'Luma Ray', 'description' => 'Modelo de generación de secuencias y contenido audiovisual de Luma AI.', 'website_url' => 'https://lumalabs.ai', 'tool_type' => 'video'],
            ['code' => 'suno', 'name' => 'Suno', 'description' => 'Plataforma de generación musical completa y efectos sonoros mediante Suno Sounds.', 'website_url' => 'https://suno.com', 'tool_type' => 'audio'],
            ['code' => 'eleven_music', 'name' => 'Eleven Music', 'description' => 'Generador de composiciones musicales de ElevenLabs.', 'website_url' => 'https://elevenlabs.io', 'tool_type' => 'audio'],
            ['code' => 'udio', 'name' => 'Udio', 'description' => 'Plataforma de creación musical generativa.', 'website_url' => 'https://www.udio.com', 'tool_type' => 'audio'],
            ['code' => 'elevenlabs', 'name' => 'ElevenLabs', 'description' => 'Plataforma especializada en generación de voz, locuciones, diálogos y efectos sonoros.', 'website_url' => 'https://elevenlabs.io', 'tool_type' => 'audio'],
            ['code' => 'claude_code', 'name' => 'Claude Code', 'description' => 'Agente de desarrollo de Anthropic orientado a trabajo sobre repositorios y corrección de errores.', 'website_url' => 'https://claude.ai', 'tool_type' => 'code'],
            ['code' => 'openai_codex', 'name' => 'OpenAI Codex', 'description' => 'Agente de ingeniería de software de OpenAI para implementación y verificación.', 'website_url' => 'https://openai.com', 'tool_type' => 'code'],
            ['code' => 'cursor', 'name' => 'Cursor', 'description' => 'Editor de código con asistencia e indexación profunda de repositorios.', 'website_url' => 'https://www.cursor.com', 'tool_type' => 'code'],
            ['code' => 'github_copilot', 'name' => 'GitHub Copilot', 'description' => 'Asistente de programación con agentes e instrucciones de repositorio en el IDE y GitHub.', 'website_url' => 'https://github.com/features/copilot', 'tool_type' => 'code'],
            ['code' => 'google_antigravity', 'name' => 'Google Antigravity', 'description' => 'Entorno de desarrollo agéntico para planificación, implementación y verificación de tareas y aplicaciones.', 'website_url' => 'https://antigravity.google', 'tool_type' => 'code'],
            ['code' => 'v0_vercel', 'name' => 'v0 by Vercel', 'description' => 'Generador de interfaces web, prototipos y aplicaciones full-stack.', 'website_url' => 'https://v0.dev', 'tool_type' => 'app_builder'],
            ['code' => 'lovable', 'name' => 'Lovable', 'description' => 'Plataforma de construcción de aplicaciones web mediante instrucciones conversacionales.', 'website_url' => 'https://lovable.dev', 'tool_type' => 'app_builder'],
            ['code' => 'replit_agent', 'name' => 'Replit Agent', 'description' => 'Agente de desarrollo y ejecución de aplicaciones directamente en entorno Replit.', 'website_url' => 'https://replit.com', 'tool_type' => 'app_builder'],
            ['code' => 'google_stitch', 'name' => 'Google Stitch', 'description' => 'Herramienta de diseño de interfaces y prototipos visuales.', 'website_url' => 'https://stitch.withgoogle.com', 'tool_type' => 'app_builder'],
        ];

        foreach ($tools as $row) {
            $row['is_active'] = 1;
            $existing = $model->where('code', $row['code'])->first();
            if ($existing) {
                $model->update($existing['id'], $row);
            } else {
                $model->insert($row);
            }
        }
    }
}

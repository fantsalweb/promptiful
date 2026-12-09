<?php

namespace App\Database\Seeds;

use App\Models\PromptCategoryModel;
use CodeIgniter\Database\Seeder;

class PromptCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $model = new PromptCategoryModel();

        $rows = [
            [
                'code'                => 'text',
                'name'                => 'Texto',
                'description'         => 'Generación, redacción, síntesis y análisis textual basada en la fórmula oficial de ocho parámetros (material formativo de referencia, págs. 20-29).',
                'methodology_origin'  => 'course_reference',
                'methodology_version' => '1.0',
                'display_order'       => 1,
                'is_active'           => 1,
            ],
            [
                'code'                => 'image',
                'name'                => 'Imagen',
                'description'         => 'Generación y edición de imágenes basada en la estructura oficial de ocho parámetros visuales (material formativo de referencia, págs. 44-55).',
                'methodology_origin'  => 'course_reference',
                'methodology_version' => '1.0',
                'display_order'       => 2,
                'is_active'           => 1,
            ],
            [
                'code'                => 'video',
                'name'                => 'Vídeo',
                'description'         => 'Generación de escenas y secuencias audiovisuales basada en la estructura oficial de cinco parámetros temporales (material formativo de referencia, págs. 56-62).',
                'methodology_origin'  => 'course_reference',
                'methodology_version' => '1.0',
                'display_order'       => 3,
                'is_active'           => 1,
            ],
            [
                'code'                => 'audio_music',
                'name'                => 'Audio/Música',
                'description'         => 'Generación sonora organizada en tres modalidades específicas: Música, Voz y Efectos de sonido.',
                'methodology_origin'  => 'promptiful',
                'methodology_version' => '1.0',
                'display_order'       => 4,
                'is_active'           => 1,
            ],
            [
                'code'                => 'data_sql',
                'name'                => 'Datos/SQL',
                'description'         => 'Análisis de datos, generación y optimización de consultas SQL, limpieza y transformación con reglas estrictas de seguridad.',
                'methodology_origin'  => 'promptiful',
                'methodology_version' => '1.0',
                'display_order'       => 5,
                'is_active'           => 1,
            ],
            [
                'code'                => 'code',
                'name'                => 'Código',
                'description'         => 'Desarrollo, corrección, refactorización, pruebas y documentación de software con alcance y criterios de aceptación explícitos.',
                'methodology_origin'  => 'promptiful',
                'methodology_version' => '1.0',
                'display_order'       => 6,
                'is_active'           => 1,
            ],
            [
                'code'                => 'project_app',
                'name'                => 'Proyecto/App',
                'description'         => 'Diseño funcional y técnico de aplicaciones, prototipos, SaaS y sistemas completos por fases verificables.',
                'methodology_origin'  => 'promptiful',
                'methodology_version' => '1.0',
                'display_order'       => 7,
                'is_active'           => 1,
            ],
        ];

        foreach ($rows as $row) {
            $existing = $model->where('code', $row['code'])->first();
            if ($existing) {
                $model->update($existing['id'], $row);
            } else {
                $model->insert($row);
            }
        }
    }
}

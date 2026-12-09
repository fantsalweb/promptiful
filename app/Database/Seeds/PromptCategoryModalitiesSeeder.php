<?php

namespace App\Database\Seeds;

use App\Models\PromptCategoryModalityModel;
use App\Models\PromptCategoryModel;
use CodeIgniter\Database\Seeder;

class PromptCategoryModalitiesSeeder extends Seeder
{
    public function run(): void
    {
        $catModel = new PromptCategoryModel();
        $modModel = new PromptCategoryModalityModel();

        $audio = $catModel->where('code', 'audio_music')->first();
        if (! $audio) {
            return;
        }

        $rows = [
            [
                'category_id'   => (int) $audio['id'],
                'code'          => 'music',
                'name'          => 'Música',
                'description'   => 'Composición de canciones con voz, piezas instrumentales o híbridas.',
                'display_order' => 1,
                'is_active'     => 1,
            ],
            [
                'category_id'   => (int) $audio['id'],
                'code'          => 'voice',
                'name'          => 'Voz',
                'description'   => 'Locuciones, narraciones, publicidad, audiolibros, diálogos y doblaje.',
                'display_order' => 2,
                'is_active'     => 1,
            ],
            [
                'category_id'   => (int) $audio['id'],
                'code'          => 'sound_effects',
                'name'          => 'Efectos de sonido',
                'description'   => 'Efectos puntuales, transiciones, ambientes sonoros y bucles.',
                'display_order' => 3,
                'is_active'     => 1,
            ],
        ];

        foreach ($rows as $row) {
            $existing = $modModel
                ->where('category_id', $row['category_id'])
                ->where('code', $row['code'])
                ->first();

            if ($existing) {
                $modModel->update($existing['id'], $row);
            } else {
                $modModel->insert($row);
            }
        }
    }
}

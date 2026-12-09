<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder maestro idempotente para toda la metodología oficial de Promptiful.
 */
class MethodologySeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PromptCategoriesSeeder::class);
        $this->call(PromptCategoryModalitiesSeeder::class);
        $this->call(PromptParametersSeeder::class);
        $this->call(PromptCategoryRulesSeeder::class);
        $this->call(AiToolsSeeder::class);
        $this->call(PromptCategoryAiToolsSeeder::class);
    }
}

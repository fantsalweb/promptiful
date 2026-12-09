<?php

namespace App\Models;

use CodeIgniter\Model;

/** Relación muchos-a-muchos entre categorías/modalidades y herramientas de IA recomendadas. */
class PromptCategoryAiToolModel extends Model
{
    protected $table         = 'prompt_category_ai_tools';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id',
        'modality_id',
        'ai_tool_id',
        'recommendation_note',
        'display_order',
        'is_active',
    ];
}

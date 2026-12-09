<?php

namespace App\Models;

use CodeIgniter\Model;

/** Categorías metodológicas oficiales de Promptiful. */
class PromptCategoryModel extends Model
{
    protected $table         = 'prompt_categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'code',
        'name',
        'description',
        'example_quote',
        'example_excerpt',
        'methodology_origin',
        'methodology_version',
        'display_order',
        'is_active',
    ];
}

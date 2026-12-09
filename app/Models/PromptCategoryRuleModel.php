<?php

namespace App\Models;

use CodeIgniter\Model;

/** Reglas particulares de generación, validación y seguridad por categoría/modalidad. */
class PromptCategoryRuleModel extends Model
{
    protected $table         = 'prompt_category_rules';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id',
        'modality_id',
        'code',
        'title',
        'description',
        'rule_type',
        'display_order',
        'is_active',
    ];
}

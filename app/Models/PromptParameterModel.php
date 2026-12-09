<?php

namespace App\Models;

use CodeIgniter\Model;

/** Parámetros oficiales de cada categoría y modalidad. */
class PromptParameterModel extends Model
{
    protected $table         = 'prompt_parameters';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected array $casts         = [
        'ui_config'        => '?json-array',
        'condition_config' => '?json-array',
    ];
    protected $allowedFields = [
        'category_id',
        'modality_id',
        'code',
        'name',
        'description',
        'priority',
        'capture_mode',
        'input_type',
        'prompt_section_key',
        'legacy_key',
        'display_order',
        'ui_config',
        'condition_config',
        'is_active',
    ];
}

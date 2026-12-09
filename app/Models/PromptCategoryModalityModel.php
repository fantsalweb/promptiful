<?php

namespace App\Models;

use CodeIgniter\Model;

/** Modalidades internas de una categoría (p. ej., Música, Voz y Efectos en Audio/Música). */
class PromptCategoryModalityModel extends Model
{
    protected $table         = 'prompt_category_modalities';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id',
        'code',
        'name',
        'description',
        'display_order',
        'is_active',
    ];
}

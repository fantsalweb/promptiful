<?php

namespace App\Models;

use CodeIgniter\Model;

/** Catálogo centralizado de herramientas de IA sin duplicados. */
class AiToolModel extends Model
{
    protected $table         = 'ai_tools';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'code',
        'name',
        'description',
        'website_url',
        'tool_type',
        'is_active',
    ];
}

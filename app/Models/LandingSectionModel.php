<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Secciones configurables de la landing page (CMS).
 */
class LandingSectionModel extends Model
{
    protected $table         = 'landing_sections';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'section_key',
        'label',
        'nav_label',
        'is_active',
        'display_order',
        'content_json',
        'updated_by',
    ];
}

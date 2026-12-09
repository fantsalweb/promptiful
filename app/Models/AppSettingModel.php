<?php

namespace App\Models;

use CodeIgniter\Model;

/** Configuración persistente de la aplicación (app_settings). */
class AppSettingModel extends Model
{
    protected $table         = 'app_settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['setting_key', 'setting_value', 'updated_by'];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

/** Consumo mensual/periódico de generaciones por usuario registrado. */
class UserQuotaUsageModel extends Model
{
    protected $table         = 'user_quota_usage';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = '';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = ['user_id', 'period_start', 'period_end', 'generations_used', 'updated_at'];
}

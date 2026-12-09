<?php

namespace App\Models;

use CodeIgniter\Model;

/** Reservas transaccionales e idempotencia para generación de prompts. */
class QuotaReservationModel extends Model
{
    protected $table         = 'quota_reservations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'request_id',
        'subject_type',
        'user_id',
        'visitor_id',
        'ip_hash',
        'period_start',
        'status',
        'response_json',
        'expires_at',
    ];
}

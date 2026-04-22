<?php

namespace App\Models;

use CodeIgniter\Model;

class KalabModel extends Model
{
    protected $table = 'kalab';
    protected $primaryKey = 'id_kalab';
    protected $allowedFields = ['nama_kalab', 'nis', 'status'];
}

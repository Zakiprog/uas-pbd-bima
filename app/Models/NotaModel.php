<?php

namespace App\Models;

use CodeIgniter\Model;

class NotaModel extends Model
{
    protected $table = 'nota';
    protected $primaryKey = 'id_nota';
    protected $allowedFields = ['no_nota', 'nota', 'tanggal_nota', 'nama_penerima', 'status_user'];
    protected $useTimestamps = false;

}

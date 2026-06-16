<?php

namespace App\Models;

use CodeIgniter\Model;

class DataPerkara extends Model
{
    protected $table            = 'data_perkara';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'nama',
        'alamat',
        'jenis_kelamin',
        'jenis_perkara',
        'no_perkara',
        'pasal',
        'dokumen',
        'status',
        'desc'
    ];
}

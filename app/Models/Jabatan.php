<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'tbl_jabatan';

    protected $primaryKey = 'id_jabatan';

    public $timestamps = false;

    protected $fillable = [
        'kode_jabatan',
        'nama_jabatan',
        'qr_ttd'
    ];
}
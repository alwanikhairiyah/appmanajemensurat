<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instansi extends Model
{
    protected $table = 'tbl_instansi';

    protected $primaryKey = 'id_instansi';

    public $timestamps = false;

    protected $fillable = [
        'institusi',
        'nama',
        'alamat',
        'pemimpin',
        'nip',
        'email',
        'logo',
        'id_user'
    ];
}
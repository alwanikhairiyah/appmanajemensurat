<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klasifikasi extends Model
{
    protected $table = 'tbl_klasifikasi';

    protected $primaryKey = 'id_klasifikasi';

    public $timestamps = false;

    protected $fillable = [
        'parent_id',
        'kode_klasifikasi',
        'nama_klasifikasi',
        'uraian',
        'id_user'
    ];

    public function children()
    {
        return $this->hasMany(
            Klasifikasi::class,
            'parent_id',
            'id_klasifikasi'
        );
    }
}
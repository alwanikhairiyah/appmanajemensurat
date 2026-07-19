<?php

namespace App\Models;
use App\Models\DisposisiMasuk;
use App\Models\SuratKeluar;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $table = 'tbl_surat_masuk';

    protected $primaryKey = 'id_surat_masuk';

protected $fillable = [
    'no_agenda',
    'no_surat',
    'asal_surat',
    'isi',
    'kode',
    'indeks',
    'tgl_surat',
    'tgl_diterima',
    'file',
    'keterangan',
    'jenis_surat',
    'sifat',
    'status',
    'id_user'
];

public function suratKeluar()
{
    return $this->hasOne(
        SuratKeluar::class,
        'id_surat_masuk',
        'id_surat_masuk'
    );
}

public function disposisi()
{
    return $this->hasOne(
        DisposisiMasuk::class,
        'id_surat_masuk',
        'id_surat_masuk'
    );
}

    public $timestamps = true;
}




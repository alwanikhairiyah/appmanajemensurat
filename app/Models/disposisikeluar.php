<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SuratKeluar;

class DisposisiKeluar extends Model
{
    protected $table = 'tbl_disposisi_keluar';

protected $primaryKey = 'id_disposisi_keluar';

public $timestamps = false;

protected $fillable = [

    'id_surat_keluar',
    'id_jabatan',
    'id_user',

    'status',
    'tanggal_disposisi',
    'keterangan',

    'tujuan_1',
    'tujuan_2',
    'tujuan_3',
    'tujuan_4',

    'status_tujuan_1',
    'status_tujuan_2',
    'status_tujuan_3',
    'status_tujuan_4',

    'validasi',

];

public function suratKeluar()
{
    return $this->belongsTo(
        SuratKeluar::class,
        'id_surat_keluar',
        'id_surat_keluar'
    );
}

}
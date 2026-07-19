<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SuratMasuk;

class DisposisiMasuk extends Model
{
    protected $table = 'tbl_disposisi_masuk';

    protected $primaryKey = 'id_disposisi_masuk';

    public $timestamps = false;

   protected $fillable = [
    'id_surat_masuk',

    'tujuan_1',
    'tujuan_2',
    'tujuan_3',
    'tujuan_4',

    'status_tujuan_1',
    'status_tujuan_2',
    'status_tujuan_3',
    'status_tujuan_4',

    'status',
'status_penyerahan',
'tanggal_disposisi',
'keterangan',
'sifat',
'validasi',
'qr_surat'
];


    public function suratMasuk()
{
return $this->belongsTo(
SuratMasuk::class,
'id_surat_masuk',
'id_surat_masuk'
);
}

}
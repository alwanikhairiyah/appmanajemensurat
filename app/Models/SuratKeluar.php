<?php

namespace App\Models;
use App\Models\User;
use App\Models\Jabatan;
use App\Models\SuratMasuk;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'tbl_surat_keluar';

    protected $primaryKey = 'id_surat_keluar';

    protected $fillable = [
        'id_surat_masuk',
        'no_agenda',
        'tujuan',
        'no_surat',
        'isi',
        'kode',
        'tgl_surat',
        'tgl_catat',
        'file',
        'keterangan',
        'jenis_surat',
        'id_user',
        'id_klasifikasi',
        'id_jabatan',
        'status',
        'qr_surat'
    ];

    public $timestamps = true;

    public function jabatan()
{
    return $this->belongsTo(Jabatan::class,'id_jabatan','id_jabatan');
}

public function user()
{
    return $this->belongsTo(User::class,'id_user','id_user');
}

public function suratMasuk()
{
    return $this->belongsTo(
        SuratMasuk::class,
        'id_surat_masuk',
        'id_surat_masuk'
    );
}

}
?>

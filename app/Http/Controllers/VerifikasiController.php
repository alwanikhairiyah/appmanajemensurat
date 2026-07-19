<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;

class VerifikasiController extends Controller
{
    public function index($token)
{
    $surat = SuratKeluar::with([
        'jabatan',
        'user'
    ])
    ->where('qr_surat',$token)
    ->first();

    return view(
        'verifikasi.index',
        compact('surat')
    );
}
}
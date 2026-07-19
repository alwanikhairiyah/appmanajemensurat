<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;

class SuratController extends Controller
{
   public function pdf($id)
{
    $surat = SuratKeluar::findOrFail($id);

    switch ($surat->jenis_surat) {

    case 'Surat Keterangan':
        return app(SuratKeteranganController::class)->pdf($id);

    case 'Surat Cuti':
        return app(SuratCutiController::class)->pdf($id);

    case 'Surat Tugas':
        return app(SuratTugasController::class)->pdf($id);

    case 'Surat PLH':
        return app(SuratPLHController::class)->pdf($id);

    case 'Surat Undangan':
        return app(SuratUndanganController::class)->pdf($id);

    default:
        abort(404,'Template surat tidak ditemukan');
}
}
}
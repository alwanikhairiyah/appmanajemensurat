<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
        public function index(Request $request)
{
    $jumlahSuratMasuk = SuratMasuk::count();
    $jumlahSuratKeluar = SuratKeluar::count();

    $jenis = $request->jenis ?? 'masuk';

    if ($jenis == 'masuk') {

        $query = SuratMasuk::query();

    } else {

        $query = SuratKeluar::query();

    }

        if ($request->tanggal_awal && $request->tanggal_akhir) {

    if ($jenis == 'masuk') {

        $query->whereBetween(
            'tgl_diterima',
            [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]
        );

    } else {

        $query->whereBetween(
            'tgl_surat',
            [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]
        );

    }

}

       $laporan = $query->latest()->paginate(20);

        return view(
    'auth.admin.laporan.index',
    compact(
        'laporan',
        'jumlahSuratMasuk',
        'jumlahSuratKeluar',
        'jenis'
    )
);
    }

    public function cetak(Request $request)
{
    $jenis = $request->jenis ?? 'masuk';

    if ($jenis == 'masuk') {

        $query = SuratMasuk::query();

        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $query->whereBetween(
                'tgl_diterima',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );

        }

        $surat = $query->latest()->get();

    } else {

        $query = SuratKeluar::query();

        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $query->whereBetween(
                'tgl_surat',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );

        }

        $surat = $query->latest()->get();

    }

    $pdf = Pdf::loadView(
        'auth.admin.laporan.cetak',
        compact(
            'surat',
            'jenis'
        )
    );

    return $pdf->stream('laporan.pdf');
}
}
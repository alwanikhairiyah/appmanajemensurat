<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OperatorController extends Controller
{
    public function dashboard()
{
    $totalMasuk = SuratMasuk::count();
    $totalKeluar = SuratKeluar::count();

    $suratMasukTerbaru = SuratMasuk::latest('id_surat_masuk')
        ->take(5)
        ->get();

    $suratKeluarTerbaru = SuratKeluar::latest('id_surat_keluar')
        ->take(5)
        ->get();

    $labels = [];
    $dataMasuk = [];
    $dataKeluar = [];

    $periode = CarbonPeriod::create(
        now()->subDays(6),
        now()
    );

    foreach ($periode as $tanggal) {

        $labels[] = $tanggal->format('d M');

        $dataMasuk[] = SuratMasuk::whereDate(
            'tgl_diterima',
            $tanggal->format('Y-m-d')
        )->count();

        $dataKeluar[] = SuratKeluar::whereDate(
            'tgl_catat',
            $tanggal->format('Y-m-d')
        )->count();
    }

    return view('auth.operator.dashboard', compact(
        'totalMasuk',
        'totalKeluar',
        'suratMasukTerbaru',
        'suratKeluarTerbaru',
        'labels',
        'dataMasuk',
        'dataKeluar'
    ));
}

public function laporan(Request $request)
{
    $jenis = $request->jenis;
    $tanggalAwal = $request->tanggal_awal;
    $tanggalAkhir = $request->tanggal_akhir;

    $totalMasuk = SuratMasuk::count();
    $totalKeluar = SuratKeluar::count();

    $data = collect();

    if($jenis == 'masuk'){

        $query = SuratMasuk::query();

        if($tanggalAwal && $tanggalAkhir){

            $query->whereBetween(
                'tgl_diterima',
                [$tanggalAwal,$tanggalAkhir]
            );
        }

        $data = $query->latest()->get();
    }

    elseif($jenis == 'keluar'){

        $query = SuratKeluar::query();

        if($tanggalAwal && $tanggalAkhir){

            $query->whereBetween(
                'tgl_surat',
                [$tanggalAwal,$tanggalAkhir]
            );
        }

        $data = $query->latest()->get();
    }

    return view(
        'auth.operator.laporan.index',
        compact(
            'data',
            'jenis',
            'totalMasuk',
            'totalKeluar'
        )
    );
}
public function laporanPdf(Request $request)
{
    $jenis = $request->jenis;

    if($jenis == 'masuk'){

        $query = SuratMasuk::query();

        if($request->tanggal_awal && $request->tanggal_akhir){

            $query->whereBetween(
                'tgl_diterima',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        $data = $query->get();

    }else{

        $query = SuratKeluar::query();

        if($request->tanggal_awal && $request->tanggal_akhir){

            $query->whereBetween(
                'tgl_surat',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        $data = $query->get();
    }

    $pdf = Pdf::loadView(
        'auth.operator.laporan.pdf',
        compact('data','jenis')
    );

    return $pdf->download('laporan-surat.pdf');
}
}
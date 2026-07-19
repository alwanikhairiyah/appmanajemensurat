<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahSuratMasuk = SuratMasuk::count();
        $jumlahSuratKeluar = SuratKeluar::count();

        $suratTerbaru = SuratMasuk::orderBy('tgl_surat', 'desc')->take(5)->get();

        $tanggal = collect(range(0, 6))->map(function ($i) {
            return Carbon::today()->subDays($i)->format('Y-m-d');
        })->reverse()->values();

        $masuk = SuratMasuk::selectRaw('DATE(tgl_surat) as tanggal, COUNT(*) as total')
            ->whereBetween('tgl_surat', [Carbon::today()->subDays(6), Carbon::today()])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $keluar = SuratKeluar::selectRaw('DATE(tgl_surat) as tanggal, COUNT(*) as total')
            ->whereBetween('tgl_surat', [Carbon::today()->subDays(6), Carbon::today()])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $statistik = $tanggal->map(function ($tgl) use ($masuk, $keluar) {
            return [
                'tanggal' => Carbon::parse($tgl)->format('d M'),
                'masuk' => $masuk[$tgl] ?? 0,
                'keluar' => $keluar[$tgl] ?? 0,
            ];
        });

            return view('auth.admin.dashboard', compact(
            'jumlahSuratMasuk',
            'jumlahSuratKeluar',
            'suratTerbaru',
            'statistik'
        ));
    }
}


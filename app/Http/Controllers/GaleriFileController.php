<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;

class GaleriFileController extends Controller
{
    public function index()
    {
        return view('auth.admin.galeri.index');
    }

    public function suratMasuk(Request $request)
    {
        $query = SuratMasuk::whereNotNull('file')
                    ->where('file', '!=', '');

        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $query->whereBetween(
                'tgl_diterima',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        $files = $query->latest()
                      ->get();

        return view(
            'auth.admin.galeri.surat_masuk',
            compact('files')
        );
    }

    public function suratKeluar(Request $request)
    {
        $query = SuratKeluar::whereNotNull('file')
                    ->where('file', '!=', '');

        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $query->whereBetween(
                'tgl_catat',
                [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ]
            );
        }

        $files = $query->latest()
                      ->get();

        return view(
            'auth.admin.galeri.surat_keluar',
            compact('files')
        );
    }

    public function operatorIndex()
{
    return view('auth.operator.galeri.index');
}

public function operatorSuratMasuk(Request $request)
{
    $query = SuratMasuk::whereNotNull('file')
                ->where('file','!=','');

    if($request->tanggal_awal && $request->tanggal_akhir){

        $query->whereBetween(
            'tgl_diterima',
            [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]
        );
    }

    $files = $query->latest()->get();

    return view(
        'auth.operator.galeri.surat_masuk',
        compact('files')
    );
}

public function operatorSuratKeluar(Request $request)
{
    $query = SuratKeluar::whereNotNull('file')
                ->where('file','!=','');

    if($request->tanggal_awal && $request->tanggal_akhir){

        $query->whereBetween(
            'tgl_catat',
            [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]
        );
    }

    $files = $query->latest()->get();

    return view(
        'auth.operator.galeri.surat_keluar',
        compact('files')
    );
}

}
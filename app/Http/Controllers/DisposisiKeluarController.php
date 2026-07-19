<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\SuratKeluar;
use App\Models\DisposisiKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DisposisiKeluarController extends Controller
{
    public function create($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        $jabatan = Jabatan::orderBy('nama_jabatan')->get();

        return view(
            'auth.admin.disposisi_keluar.create',
            compact('surat','jabatan')
        );
    }

   public function store(Request $request)
{
    $request->validate([
    'id_surat_keluar' => 'required',
]);

    $disposisi = DisposisiKeluar::create([

        'id_surat_keluar'   => $request->id_surat_keluar,

        'tujuan_1' => $request->tujuan_1,
        'tujuan_2' => $request->tujuan_2,
        'tujuan_3' => $request->tujuan_3,
        'tujuan_4' => $request->tujuan_4,

        'status_tujuan_1' => 'menunggu',
        'status_tujuan_2' => 'belum',
        'status_tujuan_3' => 'belum',
        'status_tujuan_4' => 'belum',

        'status'            => 'diajukan',
        'tanggal_disposisi' => now(),
        'keterangan'        => $request->keterangan,

    ]);

    // ==================== WA ====================

    $surat = SuratKeluar::findOrFail(
        $request->id_surat_keluar
    );

    $jabatan = Jabatan::where(
        'nama_jabatan',
        $request->tujuan_1
    )->first();

    if($jabatan && $jabatan->no_hp){

        $pesan =
        "📨 *DISPOSISI SURAT KELUAR*\n\n".
        "Nomor Surat : ".$surat->no_surat."\n".
        "Tujuan : ".$surat->tujuan."\n".
        "Jenis Surat : ".$surat->jenis_surat."\n\n".
        "Silakan login ke Sistem Manajemen Surat untuk melakukan persetujuan.";

        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN')
        ])->post(
            'https://api.fonnte.com/send',
            [
                'target'  => $jabatan->no_hp,
                'message' => $pesan
            ]
        );
    }

    // ==================== END WA ====================

    return redirect()
        ->route('operator.surat-keluar')
        ->with(
            'success',
            'Disposisi Surat Keluar berhasil dikirim'
        );
}


    public function createOperator($id)
{
    $surat = SuratKeluar::findOrFail($id);

    $jabatan = Jabatan::orderBy('nama_jabatan')->get();

    return view(
        'auth.operator.disposisi_keluar.create',
        compact('surat','jabatan')
    );
}
}

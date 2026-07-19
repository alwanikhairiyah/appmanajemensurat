<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\User;
use App\Models\Jabatan;
use App\Models\Klasifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\File;
use App\Models\SuratMasuk;

class SuratKeluarController extends Controller
{
    public function dashboard()
{
    $surat = SuratKeluar::where(
        'id_user',
        Auth::user()->id_user
    )
    ->latest('id_surat_keluar')
    ->paginate(10);

    return view(
        'auth.pegawai.dashboard',
        compact('surat')
    );
}

    public function formatSurat(Request $request)
{
    $idSuratMasuk = $request->id_surat_masuk;

    return view('auth.pegawai.format_surat', compact('idSuratMasuk'));
}

    public function suratKeterangan()
{
    $pegawai = User::with('jabatan')
        ->whereIn('role', ['pegawai', 'pejabat'])
        ->orderBy('nama')
        ->get();

    $klasifikasi = Klasifikasi::orderBy('nama_klasifikasi')->get();

    $penandatangan = Jabatan::orderBy('nama_jabatan')->get();

    return view(
        'auth.pegawai.surat_keterangan',
        compact(
            'pegawai',
            'klasifikasi',
            'penandatangan'
        )
    );
}
public function index()
{
    $surat = SuratKeluar::latest()->paginate(20);

    $diajukan = SuratKeluar::where('status','diajukan')->count();

    $disetujui = SuratKeluar::where('status','disetujui')->count();

    $ditolak = SuratKeluar::where('status','ditolak')->count();

    return view(
        'auth.admin.surat_keluar.index',
        compact(
            'surat',
            'diajukan',
            'disetujui',
            'ditolak'
        )
    );
}

public function updateStatus(Request $request, $id)
{
    $surat = SuratKeluar::findOrFail($id);

    $data = [
        'status' => $request->status,
        'qr_surat' => (string) Str::uuid(),
    ];

    dd($data);
}

public function operatorIndex()
{
    $surat = SuratKeluar::latest()->paginate(20);

    $diajukan = SuratKeluar::where(
        'status',
        'diajukan'
    )->count();

    $disetujui = SuratKeluar::where(
        'status',
        'disetujui'
    )->count();

    $ditolak = SuratKeluar::where(
        'status',
        'ditolak'
    )->count();

    return view(
        'auth.operator.surat_keluar.index',
        compact(
            'surat',
            'diajukan',
            'disetujui',
            'ditolak'
        )
    );
}

public function pilihTemplate($id)
{
    $suratMasuk = SuratMasuk::findOrFail($id);

    return view('......', compact('suratMasuk'));
}

public function suratMasuk()
{
    $suratMasuk = SuratMasuk::with('suratKeluar')
        ->where('status', 'disetujui')
        ->latest()
        ->get();

    return view('auth.pegawai.surat_masuk.index', compact('suratMasuk'));
}

}
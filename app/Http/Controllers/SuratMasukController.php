<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\Auth;
use App\Models\DisposisiMasuk;

class SuratMasukController extends Controller
{
    public function dashboard()
{
    $surat = SuratMasuk::with([
            'disposisi',
            'suratKeluar'
        ])
        ->where('id_user', Auth::user()->id_user)
        ->orderBy('id_surat_masuk', 'desc')
        ->get();

    return view('auth.pemohon.dashboard', compact('surat'));
}

    public function store(Request $request)
    {
        $request->validate([
            'no_surat'   => 'required',
            'asal_surat' => 'required',
            'isi'        => 'required',
            'tgl_surat'  => 'required|date',
            'sifat'      => 'required',
            'file' => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
        ]);

        // Generate nomor agenda otomatis
        $lastAgenda = SuratMasuk::max('no_agenda');
        $noAgenda = $lastAgenda ? $lastAgenda + 1 : 1;

        $namaFile = null;

        if ($request->hasFile('file')) {

            $file = $request->file('file');

            $namaFile = time() . '_' . $file->getClientOriginalName();

            $file->move(
                public_path('uploads/surat_masuk'),
                $namaFile
            );
        }

        SuratMasuk::create([
            'no_agenda'     => $noAgenda,
            'no_surat'      => $request->no_surat,
            'asal_surat'    => $request->asal_surat,
            'isi'           => $request->isi,

            'kode'          => $request->kode ?? '-',
            'indeks'        => $request->indeks ?? '-',
            'keterangan'    => $request->keterangan ?? '-',
            'jenis_surat'   => $request->jenis_surat ?? 'Umum',

            'tgl_surat'     => $request->tgl_surat,
            'tgl_diterima'  => now(),
            'file'          => $namaFile,

            'sifat'         => $request->sifat,
            'status'        => 'menunggu',

            'id_user'       => Auth::user()->id_user,
        ]);

        return redirect('/auth/pemohon/dashboard')
            ->with('success', 'Surat berhasil diajukan');
    }

    public function indexAdmin()
{
    $surat = SuratMasuk::latest()->paginate(20);

    $suratBaru = SuratMasuk::where('status','menunggu')->count();
    $diproses = SuratMasuk::where('status','diproses')->count();
    $disetujui = SuratMasuk::where('status','disetujui')->count();
    $ditolak = SuratMasuk::where('status','ditolak')->count();

    return view(
        'auth.admin.surat_masuk.index',
        compact(
            'surat',
            'suratBaru',
            'diproses',
            'disetujui',
            'ditolak'
        )
    );
}

public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required'
    ]);

    $surat = SuratMasuk::findOrFail($id);

    $surat->update([
        'status' => $request->status
    ]);

    return back()->with(
        'success',
        'Status berhasil diperbarui'
    );
}

public function operatorIndex()
{
    $surat = SuratMasuk::latest()
        ->paginate(10);

    $suratBaru = SuratMasuk::where('status','menunggu')->count();

$diproses = SuratMasuk::where('status','diproses')->count();

$disetujui = SuratMasuk::where('status','disetujui')->count();

$ditolak = SuratMasuk::where('status','ditolak')->count();

    return view(
    'auth.operator.surat_masuk.index',
    compact(
        'surat',
        'suratBaru',
        'diproses',
        'disetujui',
        'ditolak'
    )
);
}

public function create()
{
    return view('auth.operator.surat_masuk.create');
}

public function storeManual(Request $request)
{
    $request->validate([
        'no_surat'      => 'required',
        'asal_surat'    => 'required',
        'isi'           => 'required',
        'tgl_surat'     => 'required|date',
        'tgl_diterima'  => 'required|date',
        'sifat'         => 'required',
        'file'          => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
    ]);

    // Nomor agenda otomatis
    $lastAgenda = SuratMasuk::max('no_agenda');
    $noAgenda = $lastAgenda ? $lastAgenda + 1 : 1;

    $namaFile = null;

    if ($request->hasFile('file')) {

        $file = $request->file('file');

        $namaFile = time() . '_' . $file->getClientOriginalName();

        $file->move(
            public_path('uploads/surat_masuk'),
            $namaFile
        );
    }

    SuratMasuk::create([

        'no_agenda'     => $noAgenda,
        'no_surat'      => $request->no_surat,
        'asal_surat'    => $request->asal_surat,
        'isi'           => $request->isi,

        'kode'          => $request->kode ?? '-',
        'indeks'        => $request->indeks ?? '-',
        'keterangan'    => $request->keterangan ?? '-',
        'jenis_surat'   => $request->jenis_surat ?? 'Umum',

        'tgl_surat'     => $request->tgl_surat,
        'tgl_diterima'  => $request->tgl_diterima,

        'file'          => $namaFile,
        'sifat'         => $request->sifat,

        // Langsung diproses karena dicatat operator
        'status'        => 'diproses',

        // Operator yang menginput
        'id_user'       => Auth::user()->id_user,
    ]);

    return redirect()
        ->route('operator.surat-masuk')
        ->with('success', 'Surat berhasil ditambahkan.');
}

public function createAdmin()
{
    return view('surat_masuk.create');
}

public function storeAdmin(Request $request)
{
    $request->validate([
        'no_surat'      => 'required',
        'asal_surat'    => 'required',
        'isi'           => 'required',
        'tgl_surat'     => 'required|date',
        'tgl_diterima'  => 'required|date',
        'sifat'         => 'required',
        'file'          => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048',
    ]);

    $lastAgenda = SuratMasuk::max('no_agenda');
    $noAgenda = $lastAgenda ? $lastAgenda + 1 : 1;

    $namaFile = null;

    if ($request->hasFile('file')) {

        $file = $request->file('file');

        $namaFile = time().'_'.$file->getClientOriginalName();

        $file->move(
            public_path('uploads/surat_masuk'),
            $namaFile
        );
    }

    SuratMasuk::create([

        'no_agenda'     => $noAgenda,
        'no_surat'      => $request->no_surat,
        'asal_surat'    => $request->asal_surat,
        'isi'           => $request->isi,

        'kode'          => $request->kode ?? '-',
        'indeks'        => $request->indeks ?? '-',
        'keterangan'    => $request->keterangan ?? '-',
        'jenis_surat'   => $request->jenis_surat ?? 'Umum',

        'tgl_surat'     => $request->tgl_surat,
        'tgl_diterima'  => $request->tgl_diterima,

        'file'          => $namaFile,
        'sifat'         => $request->sifat,

        'status'        => 'diproses',

        'id_user'       => auth()->user()->id_user,
    ]);

    return redirect()
        ->route('admin.surat-masuk')
        ->with('success', 'Surat berhasil ditambahkan.');
}

public function lihatFile($id)
{
    $surat = SuratMasuk::findOrFail($id);

    // Kalau bukan surat rahasia, semua boleh lihat
    if (strtoupper($surat->sifat) != 'RAHASIA') {
        return response()->file(
            public_path('uploads/surat_masuk/' . $surat->file)
        );
    }

    // Cari data disposisi
    $disposisi = DisposisiMasuk::where('id_surat_masuk', $id)->first();

    if (!$disposisi) {
        abort(403, 'Surat rahasia belum memiliki disposisi.');
    }

    $user = auth()->user();

    // Kalau user tidak punya jabatan (misalnya admin)
    if (!$user->id_jabatan) {
        abort(403, 'Anda tidak memiliki hak akses.');
    }

    // Cek apakah jabatan user termasuk tujuan disposisi
    if (
        $user->id_jabatan == $disposisi->tujuan_1 ||
        $user->id_jabatan == $disposisi->tujuan_2 ||
        $user->id_jabatan == $disposisi->tujuan_3 ||
        $user->id_jabatan == $disposisi->tujuan_4
    ) {
        return response()->file(
            public_path('uploads/surat_masuk/' . $surat->file)
        );
    }

    abort(403, 'Anda tidak memiliki hak akses untuk melihat surat rahasia.');
}

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use App\Models\User;
use App\Models\DisposisiMasuk;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Http;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class DisposisiMasukController extends Controller
{
    public function create($id)
{
    $surat = SuratMasuk::findOrFail($id);

    $jabatan = Jabatan::orderBy('nama_jabatan')->get();

    return view(
        'auth.admin.disposisi.create',
        compact('surat','jabatan')
    );
}

    public function store(Request $request)
{
    $surat = SuratMasuk::findOrFail(
        $request->id_surat_masuk
    );

   DisposisiMasuk::create([

    'id_surat_masuk'    => $request->id_surat_masuk,

    'tujuan_1'          => $request->tujuan_1,
    'tujuan_2'          => $request->tujuan_2,
    'tujuan_3'          => $request->tujuan_3,
    'tujuan_4'          => $request->tujuan_4,

    // STATUS BERJENJANG
    'status_tujuan_1'   => 'menunggu',
    'status_tujuan_2'   => 'belum',
    'status_tujuan_3'   => 'belum',
    'status_tujuan_4'   => 'belum',

    'sifat'             => $surat->sifat,
    'status'            => 'diajukan',
    'status_penyerahan'  => 'belum',
    'tanggal_disposisi' => now(),
    'keterangan'        => $request->keterangan,
]);

// ==================== WA TUJUAN PERTAMA ====================

if($request->tujuan_1){

    $jabatan = Jabatan::where(
        'nama_jabatan',
        $request->tujuan_1
    )->first();

    if($jabatan && $jabatan->no_hp){

        $pesan =
        "📨 *DISPOSISI SURAT BARU*\n\n".
        "Nomor Surat : ".$surat->no_surat."\n".
        "Asal Surat : ".$surat->asal_surat."\n".
        "Sifat : ".$surat->sifat."\n\n".
        "Silakan login ke Sistem Manajemen Surat untuk melihat detail disposisi.";

        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN')
        ])->post('https://api.fonnte.com/send',[
            'target'  => $jabatan->no_hp,
            'message' => $pesan
        ]);
    }
}

// ==================== END WA ====================

SuratMasuk::where(
    'id_surat_masuk',
    $request->id_surat_masuk
)->update([
    'status' => 'diproses'
]);

    if(auth()->user()->role == 'pegawai'){

    return redirect()
        ->route('operator.surat-masuk')
        ->with(
            'success',
            'Disposisi berhasil dikirim'
        );
}

return redirect()
    ->route('admin.surat-masuk.index')
    ->with(
        'success',
        'Disposisi berhasil dikirim'
    );
}

public function suratMasuk()
{
    return $this->belongsTo(
        SuratMasuk::class,
        'id_surat_masuk',
        'id_surat_masuk'
    );
}

public function createOperator($id)
{
    $surat = SuratMasuk::findOrFail($id);
    $jabatan = Jabatan::all();

    return view(
        'auth.operator.disposisi.create',
        compact('surat','jabatan')
    );
}

public function cetak($id)
{
    $disposisi = DisposisiMasuk::with('suratMasuk')
        ->findOrFail($id);

    $qr = null;

    if ($disposisi->status == 'disetujui' && $disposisi->qr_surat) {

        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'scale'      => 5,
        ]);

        $qr = (new QRCode($options))->render(
            route('verifikasi.disposisi', $disposisi->qr_surat)
        );

        $qr = preg_replace(
            '#^data:image/[^;]+;base64,#',
            '',
            $qr
        );
    }

    return view(
        'auth.operator.disposisi.cetak',
        compact('disposisi', 'qr')
    );
}

public function indexOperator()
{
    $disposisi = DisposisiMasuk::with(
        'suratMasuk'
    )
    ->orderBy(
        'id_disposisi_masuk',
        'DESC'
    )
    ->get();

    return view(
        'auth.operator.disposisi.index',
        compact('disposisi')
    );
}

public function serahkan($id)
{
    $disposisi = DisposisiMasuk::findOrFail($id);

    $disposisi->update([
        'status_penyerahan' => 'sudah'
    ]);

    return back()->with(
    'success',
    'Disposisi berhasil dikirim ke pemohon.'
);
}

public function verifikasi($uuid)
{
    $disposisi = DisposisiMasuk::where(
        'qr_surat',
        $uuid
    )->firstOrFail();

    return view(
        'verifikasi_disposisi',
        compact('disposisi')
    );
}
public function index()
{
    $disposisi = DisposisiMasuk::with('suratMasuk')
        ->orderBy('id_disposisi_masuk', 'DESC')
        ->get();

    return view(
        'auth.admin.disposisi.index',
        compact('disposisi')
    );
}

}
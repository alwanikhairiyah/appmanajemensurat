<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Jabatan;
use App\Models\Klasifikasi;
use App\Models\SuratKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use App\Models\DisposisiMasuk;


class SuratKeteranganController extends Controller
{
    public function create(Request $request)
{
    $klasifikasiKeterangan = Klasifikasi::where(
        'kode_klasifikasi',
        'KP7.2'
    )->firstOrFail();

    $ketua = User::where('role','pejabat')
    ->whereHas('jabatan', function($q){
        $q->where('nama_jabatan','Ketua');
    })
    ->first();

    $idSuratMasuk = $request->id_surat_masuk;

    return view(
    'auth.pegawai.surat_keterangan',
    compact(
        'klasifikasiKeterangan',
        'ketua',
        'idSuratMasuk'
    )
);
}

    public function store(Request $request)
    {

        $request->validate([
    'nama'           => 'required|string|max:255',
    'nip'            => 'required|string|max:30',
    'golongan'       => 'nullable|string|max:100',
    'jabatan'        => 'required|string|max:255',
    'unit_satker'    => 'required|string|max:255',
    'id_jabatan'     => 'required',
    'id_klasifikasi' => 'required',
]);

        $jabatanTtd = Jabatan::findOrFail(
            $request->id_jabatan
        );

        $klasifikasi = Klasifikasi::findOrFail(
            $request->id_klasifikasi
        );

        /*
        |--------------------------------------------------------------------------
        | Kode Penandatangan
        |--------------------------------------------------------------------------
        */

        $namaJabatanTtd = strtolower(
            trim($jabatanTtd->nama_jabatan)
        );

        switch ($namaJabatanTtd) {

            case 'ketua':
                $kodePejabat = 'KPA';
                break;

            case 'wakil ketua':
                $kodePejabat = 'WKPA';
                break;

            case 'sekretaris':
                $kodePejabat = 'SEKPA';
                break;

            case 'panitera':
                $kodePejabat = 'PANPA';
                break;

            default:
                $kodePejabat = 'PA';
        }

        /*
        |--------------------------------------------------------------------------
        | Nomor Agenda Reset Per Tahun
        |--------------------------------------------------------------------------
        */

        $tahun = now()->year;

        $lastAgenda = SuratKeluar::whereYear(
            'tgl_surat',
            $tahun
        )->max('no_agenda');

        $nomorUrut = $lastAgenda
            ? $lastAgenda + 1
            : 1;

        /*
        |--------------------------------------------------------------------------
        | Bulan Romawi
        |--------------------------------------------------------------------------
        */

        $romawi = [
            1  => 'I',
            2  => 'II',
            3  => 'III',
            4  => 'IV',
            5  => 'V',
            6  => 'VI',
            7  => 'VII',
            8  => 'VIII',
            9  => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII'
        ];

        /*
        |--------------------------------------------------------------------------
        | Nomor Surat
        |--------------------------------------------------------------------------
        */

        $noSurat =
            sprintf('%03d', $nomorUrut)
            . '/'
            . $kodePejabat
            . '.W4-A5'
            . '/SKET.'
            . $klasifikasi->kode_klasifikasi
            . '/'
            . $romawi[now()->month]
            . '/'
            . now()->year;

        /*
        |--------------------------------------------------------------------------
        | Isi Surat
        |--------------------------------------------------------------------------
        */

        $isi = [
    'nama'     => $request->nama,
    'nip'      => $request->nip,
    'golongan' => $request->golongan,
    'jabatan'  => $request->jabatan,
    'unit_satker' => $request->unit_satker,
    'poin'      => $request->poin,
];

$qrSurat = null;

if ($request->filled('id_surat_masuk')) {

    $disposisi = DisposisiMasuk::where(
        'id_surat_masuk',
        $request->id_surat_masuk
    )->first();

    if ($disposisi) {
        $qrSurat = $disposisi->qr_surat;
    }
}

        /*
        |--------------------------------------------------------------------------
        | Simpan Surat
        |--------------------------------------------------------------------------
        */

        $surat = SuratKeluar::create([

            'id_surat_masuk' => $request->id_surat_masuk,

            'no_agenda'      => $nomorUrut,

            'tujuan'         => $jabatanTtd->nama_jabatan,

            'no_surat'       => $noSurat,

            'isi' => json_encode($isi),

            'kode'           => 'SKET',

            'tgl_surat'      => now()->toDateString(),

            'tgl_catat'      => now()->toDateString(),

            'keterangan'     => 'Pengajuan Surat Keterangan',

            'jenis_surat'    => 'Surat Keterangan',

            'id_user'        => auth()->user()->id_user,

            'id_klasifikasi' => $request->id_klasifikasi,

            'id_jabatan'     => $request->id_jabatan,

            'status'         => 'disetujui',

            'qr_surat'       => $qrSurat,
        ]);
        /*
        |--------------------------------------------------------------------------
        | Generate PDF
        |--------------------------------------------------------------------------
        */

        $namaFile = str_replace('/', '-', $surat->no_surat).'.pdf';

$surat->update([
    'file' => $namaFile
]);

$this->generatePdf($surat);

        return redirect()
            ->route('pegawai.dashboard')
            ->with(
                'success',
                'Surat berhasil diajukan dengan nomor : '
                . $noSurat
            );
    }

public function pdf($id)
{
    $surat = SuratKeluar::findOrFail($id);

    $data = json_decode($surat->isi, true);

    $pejabat = User::with('jabatan')
        ->where('role', 'pejabat')
        ->where('id_jabatan', $surat->id_jabatan)
        ->first();

    $qr = null;

    if($surat->status == 'disetujui' && $surat->qr_surat){

        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'scale'      => 5,
        ]);

        $qr = (new QRCode($options))->render(
    route('verifikasi', $surat->qr_surat)
);

$qr = preg_replace(
    '#^data:image/[^;]+;base64,#',
    '',
    $qr
);
    }

    $pdf = Pdf::loadView(
        'auth.pdf.surat_keterangan',
        compact(
            'surat',
            'data',
            'pejabat',
            'qr'
        )
    );

    $pdf->setPaper('A4','portrait');

    return $pdf->stream(
    str_replace('/', '-', $surat->no_surat).'.pdf'
);
}

public function generatePdf($surat)
{
    $data = json_decode($surat->isi, true);

    $pejabat = User::with('jabatan')
        ->where('role', 'pejabat')
        ->where('id_jabatan', $surat->id_jabatan)
        ->first();

    $qr = null;

    if ($surat->status == 'disetujui' && $surat->qr_surat) {

        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'scale'      => 5,
        ]);

        $qr = (new QRCode($options))->render(
    route('verifikasi', $surat->qr_surat)
);

$qr = preg_replace(
    '#^data:image/[^;]+;base64,#',
    '',
    $qr
);
    }

    $pdf = Pdf::loadView(
        'auth.pdf.surat_keterangan',
        compact(
            'surat',
            'data',
            'pejabat',
            'qr'
        )
    );

    $pdf->setPaper('A4', 'portrait');

    $pdf->save(
        public_path('uploads/surat_keluar/'.$surat->file)
    );
}

}
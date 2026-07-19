<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Jabatan;
use App\Models\Klasifikasi;
use App\Models\SuratKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use App\Models\DisposisiMasuk;

class SuratPlhController extends Controller
{
    public function create(Request $request)
{

    $idSuratMasuk = $request->id_surat_masuk;

    $klasifikasiPlh = Klasifikasi::where(
        'kode_klasifikasi',
        'KP7.4'
    )->firstOrFail();

    $ketua = User::with('jabatan')
        ->where('role', 'pejabat')
        ->where('id_jabatan', 1)
        ->firstOrFail();

    $pegawai = User::with('jabatan')
        ->whereIn('role', ['pegawai','pejabat'])
        ->whereNotNull('id_jabatan')
        ->orderBy('nama')
        ->get();

    return view(
        'auth.pegawai.surat_plh',
        compact(
            'klasifikasiPlh',
            'ketua',
            'pegawai',
            'idSuratMasuk'
        )
    );
}

    public function store(Request $request)
    {
        $request->validate([

    'id_jabatan'     => 'required',

    'id_klasifikasi' => 'required',

    'id_user'        => 'required|exists:tbl_user,id_user',

]);

$pegawai = User::with('jabatan')
    ->findOrFail($request->id_user);

        $jabatanTtd = Jabatan::findOrFail(
            $request->id_jabatan
        );

        $klasifikasi = Klasifikasi::findOrFail(
            $request->id_klasifikasi
        );

        /*
        |--------------------------------------------------------------------------
        | KODE PEJABAT
        |--------------------------------------------------------------------------
        */

        switch (
            strtolower(
                trim(
                    $jabatanTtd->nama_jabatan
                )
            )
        ) {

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
        | NOMOR AGENDA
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
        | BULAN ROMAWI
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
        | NOMOR SURAT
        |--------------------------------------------------------------------------
        */

        $noSurat =
            sprintf('%03d', $nomorUrut)
            . '/'
            . $kodePejabat
            . '.W4-A5'
            . '/SP.'
            . $klasifikasi->kode_klasifikasi
            . '/'
            . $romawi[now()->month]
            . '/'
            . now()->year;

        /*
        |--------------------------------------------------------------------------
        | ISI JSON
        |--------------------------------------------------------------------------
        */

        $isi = [

    'nama'      => $pegawai->nama,

    'nip'       => $pegawai->nip,

    'golongan'  => $pegawai->golongan,

    'jabatan'   => optional($pegawai->jabatan)->nama_jabatan,

            'untuk'    => []

        ];

        /*
        |--------------------------------------------------------------------------
        | UNTUK
        |--------------------------------------------------------------------------
        */

        if ($request->untuk) {

            foreach ($request->untuk as $u) {

                if (!empty($u)) {

                    $isi['untuk'][] = $u;
                }
            }
        }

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
        | SIMPAN SURAT
        |--------------------------------------------------------------------------
        */

        $surat = SuratKeluar::create([

            'id_surat_masuk' => $request->id_surat_masuk,

            'no_agenda'      => $nomorUrut,

            'tujuan'         => 'Ketua',

            'no_surat'       => $noSurat,

            'isi'            => json_encode($isi),

            'kode'           => 'SP',

            'tgl_surat'      => now()->toDateString(),

            'tgl_catat'      => now()->toDateString(),

            'keterangan'     => 'Pengajuan Surat PLH',

            'jenis_surat'    => 'Surat PLH',

            'id_user'        => auth()->user()->id_user,

            'id_klasifikasi' => $request->id_klasifikasi,

            'id_jabatan'     => $request->id_jabatan,

            'status'         => 'disetujui',

            'qr_surat' => $qrSurat,
        ]);

        /*
        |--------------------------------------------------------------------------
        | GENERATE PDF
        |--------------------------------------------------------------------------
        */

        $data = json_decode(
            $surat->isi,
            true
        );

        $pejabat = User::with('jabatan')
            ->where('role', 'pejabat')
            ->where('id_jabatan', $surat->id_jabatan)
            ->first();

        $pdf = Pdf::loadView(
            'auth.pdf.surat_plh',
            compact(
                'surat',
                'data',
                'pejabat'
            )
        );

        $pdf->setPaper(
            'A4',
            'portrait'
        );

        /*
        |--------------------------------------------------------------------------
        | SIMPAN PDF
        |--------------------------------------------------------------------------
        */

        $namaFile =
            str_replace(
                '/',
                '-',
                $surat->no_surat
            )
            . '.pdf';

        $pdf->save(
            public_path(
                'uploads/surat_keluar/'
                . $namaFile
            )
        );

        $surat->update([
            'file' => $namaFile
        ]);

        return redirect()
            ->route('pegawai.dashboard')
            ->with(
                'success',
                'Surat Tugas berhasil diajukan'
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

    if ($surat->status == 'disetujui' && $surat->qr_surat) {

        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'scale' => 5,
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
        'auth.pdf.surat_plh',
        compact('surat','data','pejabat','qr')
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
        ->where('role','pejabat')
        ->where('id_jabatan',$surat->id_jabatan)
        ->first();

    $qr = null;

    if($surat->status == 'disetujui' && $surat->qr_surat){

        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'scale' => 5,
        ]);

        $qr = (new QRCode($options))->render(
            route('verifikasi',$surat->qr_surat)
        );

        $qr = preg_replace(
            '#^data:image/[^;]+;base64,#',
            '',
            $qr
        );
    }

    $pdf = Pdf::loadView(
        'auth.pdf.surat_plh',
        compact('surat','data','pejabat','qr')
    );

    $pdf->setPaper('A4','portrait');

    $pdf->save(
        public_path('uploads/surat_keluar/'.$surat->file)
    );
}
}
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

class SuratCutiController extends Controller
{
    public function create(Request $request)
{
    $idSuratMasuk = $request->id_surat_masuk;

    $klasifikasiCuti = Klasifikasi::where(
        'kode_klasifikasi',
        'KP5.2'
    )->firstOrFail();

    return view(
        'auth.pegawai.surat_cuti',
        compact(
            'klasifikasiCuti',
            'idSuratMasuk'
        )
    );
}

    public function store(Request $request)
    {
        $request->validate([
            'id_jabatan'     => 'required',
            'id_klasifikasi' => 'required'
        ]);

        $jabatan = Jabatan::findOrFail(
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
                    $jabatan->nama_jabatan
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
        | NOMOR AGENDA TAHUN BERJALAN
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
            . '/SKET.'
            . $klasifikasi->kode_klasifikasi
            . '/'
            . $romawi[now()->month]
            . '/'
            . now()->year;

        /*
        |--------------------------------------------------------------------------
        | JSON ISI SURAT
        |--------------------------------------------------------------------------
        */

        $isi = [

            'sifat' => $request->sifat,

            'perihal' => $request->perihal,

            'kepada' => $request->kepada,

            'isi_keterangan' => $request->isi_keterangan,

            'cuti' => [],

            'pangkat' => [],

            'kgb' => [],

            'penghargaan' => []

        ];

        /*
        |--------------------------------------------------------------------------
        | CUTI
        |--------------------------------------------------------------------------
        */

        if ($request->cuti_jenis) {

            foreach ($request->cuti_jenis as $i => $v) {

                if (!empty($v)) {

                    $isi['cuti'][] = [

                        'jenis'   => $request->cuti_jenis[$i],

                        'hak'     => $request->cuti_hak[$i],

                        'diambil' => $request->cuti_diambil[$i],

                        'sisa'    => $request->cuti_sisa[$i]

                    ];
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PANGKAT
        |--------------------------------------------------------------------------
        */

        if ($request->pangkat_lama) {

            foreach ($request->pangkat_lama as $i => $v) {

                if (!empty($v)) {

                    $isi['pangkat'][] = [

                        'lama'       => $request->pangkat_lama[$i],

                        'baru'       => $request->pangkat_baru[$i],

                        'tmt'        => $request->pangkat_tmt[$i],

                        'keterangan' => $request->pangkat_keterangan[$i]

                    ];
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | KGB
        |--------------------------------------------------------------------------
        */

        if ($request->kgb_lama) {

            foreach ($request->kgb_lama as $i => $v) {

                if (!empty($v)) {

                    $isi['kgb'][] = [

                        'lama'       => $request->kgb_lama[$i],

                        'baru'       => $request->kgb_baru[$i],

                        'tmt'        => $request->kgb_tmt[$i],

                        'keterangan' => $request->kgb_keterangan[$i]

                    ];
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PENGHARGAAN
        |--------------------------------------------------------------------------
        */

        if ($request->penghargaan_nama) {

            foreach (
                $request->penghargaan_nama
                as $i => $v
            ) {

                if (!empty($v)) {

                    $isi['penghargaan'][] = [

                        'nama'       => $request->penghargaan_nama[$i],

                        'masa'       => $request->penghargaan_masa[$i],

                        'tmt'        => $request->penghargaan_tmt[$i],

                        'keterangan' => $request->penghargaan_keterangan[$i]

                    ];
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
$jabatanTtd = Jabatan::find($request->id_jabatan);
        /*
        |--------------------------------------------------------------------------
        | SIMPAN SURAT
        |--------------------------------------------------------------------------
        */

        $surat = SuratKeluar::create([

            'id_surat_masuk' => $request->id_surat_masuk,

            'no_agenda'      => $nomorUrut,

            'tujuan' => $jabatanTtd->nama_jabatan,

            'no_surat'       => $noSurat,

            'isi'            => json_encode($isi),

            'kode'           => 'SKET',

            'tgl_surat'      => now()->toDateString(),

            'tgl_catat'      => now()->toDateString(),

            'keterangan'     => 'Pengajuan Surat Cuti',

            'jenis_surat'    => 'Surat Cuti',

            'id_user'        => auth()->user()->id_user,

            'id_klasifikasi' => $request->id_klasifikasi,

            'id_jabatan'     => $request->id_jabatan,

            'status'         => 'disetujui',

            'qr_surat' => $qrSurat,
        ]);

        $data = json_decode(
    $surat->isi,
    true
);

$pejabat = User::with('jabatan')
    ->where('role', 'pejabat')
    ->where('id_jabatan', $surat->id_jabatan)
    ->first();

$pdf = Pdf::loadView(
    'auth.pdf.surat_cuti',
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

$namaFile =
    str_replace('/', '-', $surat->no_surat)
    . '.pdf';

$pdf->save(
    public_path(
        'uploads/surat_keluar/' . $namaFile
    )
);

$surat->update([
    'file' => $namaFile
]);

        return redirect()
            ->route('pegawai.dashboard')
            ->with(
                'success',
                'Surat Cuti berhasil diajukan'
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
        'auth.pdf.surat_cuti',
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
        'auth.pdf.surat_cuti',
        compact('surat','data','pejabat','qr')
    );

    $pdf->setPaper('A4','portrait');

    $pdf->save(
        public_path('uploads/surat_keluar/'.$surat->file)
    );
}

}
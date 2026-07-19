<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\DisposisiMasuk;
use App\Models\DisposisiKeluar;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Http;
use App\Models\Jabatan;
use Illuminate\Support\Str;
use App\Http\Controllers\SuratKeteranganController;
use App\Http\Controllers\SuratCutiController;
use App\Http\Controllers\SuratTugasController;
use App\Http\Controllers\SuratPLHController;
use App\Http\Controllers\SuratUndanganController;

class PejabatController extends Controller
{
    public function dashboard()
    {
        $jumlahSuratMasuk = SuratMasuk::count();
        $jumlahSuratKeluar = SuratKeluar::count();

        $menunggu = SuratKeluar::where('status','Pending')->count();
        $revisi = SuratKeluar::where('status','Ditolak')->count();

        $statistik = collect();

        for($i=6; $i>=0; $i--)
        {
            $tanggal = Carbon::now()->subDays($i);

            $statistik->push([
                'tanggal' => $tanggal->format('d M'),
                'masuk' => SuratMasuk::whereDate(
                    'tgl_diterima',
                    $tanggal
                )->count(),

                'keluar' => SuratKeluar::whereDate(
                    'tgl_surat',
                    $tanggal
                )->count(),
            ]);
        }

        return view(
            'auth.pejabat.dashboard',
            compact(
                'jumlahSuratMasuk',
                'jumlahSuratKeluar',
                'menunggu',
                'revisi',
                'statistik'
            )
        );
    }

    public function suratMasuk()
{
    $jabatan = Auth::user()->jabatan->nama_jabatan;

    $surat = DisposisiMasuk::with('suratMasuk')
        ->where(function ($q) use ($jabatan) {

            $q->where(function ($qq) use ($jabatan) {
                $qq->where('tujuan_1', $jabatan)
                   ->where('status_tujuan_1', 'menunggu');
            })

            ->orWhere(function ($qq) use ($jabatan) {
                $qq->where('tujuan_2', $jabatan)
                   ->where('status_tujuan_2', 'menunggu');
            })

            ->orWhere(function ($qq) use ($jabatan) {
                $qq->where('tujuan_3', $jabatan)
                   ->where('status_tujuan_3', 'menunggu');
            })

            ->orWhere(function ($qq) use ($jabatan) {
                $qq->where('tujuan_4', $jabatan)
                   ->where('status_tujuan_4', 'menunggu');
            });

        })
        ->orderBy('id_disposisi_masuk', 'DESC')
        ->get();

    return view('auth.pejabat.surat_masuk', compact('surat'));
}

    public function suratKeluar()
{
    $jabatan = auth()->user()->jabatan->nama_jabatan;

    $surat = DisposisiKeluar::with('suratKeluar')
        ->where(function ($q) use ($jabatan) {

            $q->where(function ($qq) use ($jabatan) {
                $qq->where('tujuan_1', $jabatan)
                   ->where('status_tujuan_1', 'menunggu');
            });

            $q->orWhere(function ($qq) use ($jabatan) {
                $qq->where('tujuan_2', $jabatan)
                   ->where('status_tujuan_2', 'menunggu');
            });

            $q->orWhere(function ($qq) use ($jabatan) {
                $qq->where('tujuan_3', $jabatan)
                   ->where('status_tujuan_3', 'menunggu');
            });

            $q->orWhere(function ($qq) use ($jabatan) {
                $qq->where('tujuan_4', $jabatan)
                   ->where('status_tujuan_4', 'menunggu');
            });

        })
        ->orderBy('id_disposisi_keluar', 'DESC')
        ->get();

    return view(
        'auth.pejabat.surat_keluar',
        compact('surat')
    );
}

    public function laporan(Request $request)
{
    $jenis = $request->jenis;
    $dari  = $request->dari;
    $sampai = $request->sampai;

    $data = collect();

    if($jenis == 'masuk')
    {
        $data = SuratMasuk::when($dari,function($q) use($dari){
                    $q->whereDate('tgl_surat','>=',$dari);
                })
                ->when($sampai,function($q) use($sampai){
                    $q->whereDate('tgl_surat','<=',$sampai);
                })
                ->latest()
                ->get();
    }

    if($jenis == 'keluar')
    {
        $data = SuratKeluar::when($dari,function($q) use($dari){
                    $q->whereDate('tgl_surat','>=',$dari);
                })
                ->when($sampai,function($q) use($sampai){
                    $q->whereDate('tgl_surat','<=',$sampai);
                })
                ->latest()
                ->get();
    }

    return view('auth.pejabat.laporan',compact(
        'data',
        'jenis',
        'dari',
        'sampai'
    ));
}

public function cetakLaporan(Request $request)
{
    $jenis = $request->jenis;
    $dari = $request->dari;
    $sampai = $request->sampai;

    if($jenis == 'masuk')
    {
        $data = SuratMasuk::when($dari,function($q) use($dari){
                    $q->whereDate('tgl_surat','>=',$dari);
                })
                ->when($sampai,function($q) use($sampai){
                    $q->whereDate('tgl_surat','<=',$sampai);
                })
                ->get();
    }
    else
    {
        $data = SuratKeluar::when($dari,function($q) use($dari){
                    $q->whereDate('tgl_surat','>=',$dari);
                })
                ->when($sampai,function($q) use($sampai){
                    $q->whereDate('tgl_surat','<=',$sampai);
                })
                ->get();
    }

    return view(
        'auth.pejabat.cetak',
        compact(
            'data',
            'jenis',
            'dari',
            'sampai'
        )
    );
}
public function disposisi()
{
$disposisi = DisposisiMasuk::with('suratMasuk')
->latest()
->get();

return view(
    'auth.pejabat.disposisi',
    compact('disposisi')
);
}

public function setuju($id)
{
    $disposisi = DisposisiMasuk::findOrFail($id);

    $namaJabatan = Auth::user()->jabatan->nama_jabatan;
    

    // ================= VALIDASI =================
    $validasi = $disposisi->validasi;

if (empty($validasi)) {

    $validasi = $namaJabatan;

} else {

    $listValidasi = array_map('trim', explode(',', $validasi));

    if (!in_array($namaJabatan, $listValidasi)) {
        $validasi .= ',' . $namaJabatan;
    }
}

    // ================= DAFTAR TUJUAN =================
    $tujuan = [
        1 => $disposisi->tujuan_1,
        2 => $disposisi->tujuan_2,
        3 => $disposisi->tujuan_3,
        4 => $disposisi->tujuan_4,
    ];

    // Cari posisi pejabat yang sedang login
    $posisi = null;

    foreach ($tujuan as $index => $jabatan) {
        if ($jabatan == $namaJabatan) {
            $posisi = $index;
            break;
        }
    }

    if (!$posisi) {
        return back()->with('error', 'Anda bukan tujuan disposisi.');
    }

    // Pastikan memang sedang gilirannya
    $fieldStatus = "status_tujuan_$posisi";

    if ($disposisi->$fieldStatus != 'menunggu') {
        return back()->with('error', 'Belum giliran Anda untuk menyetujui.');
    }

    // Setuju
    $disposisi->$fieldStatus = 'setuju';

    // Cari tujuan berikutnya yang tidak kosong
    $berikutnya = false;

    for ($i = $posisi + 1; $i <= 4; $i++) {

        $fieldTujuan = "tujuan_$i";

        if (!empty($disposisi->$fieldTujuan)) {

            $fieldStatusBerikut = "status_tujuan_$i";
            $disposisi->$fieldStatusBerikut = 'menunggu';

            $berikutnya = true;
            break;
        }
    }

    // Kalau tidak ada tujuan berikutnya berarti selesai
    if (!$berikutnya) {
        $disposisi->status = 'disetujui';
    }

    // ================= KIRIM WA KE TUJUAN BERIKUTNYA =================

if ($berikutnya) {

    $fieldTujuan = "tujuan_" . ($i);

    $namaTujuan = $disposisi->$fieldTujuan;

    $jabatan = Jabatan::where(
        'nama_jabatan',
        $namaTujuan
    )->first();

    if ($jabatan && $jabatan->no_hp) {

        $pesan =
            "📨 *DISPOSISI SURAT*\n\n" .
            "Nomor Surat : " . $disposisi->suratMasuk->no_surat . "\n" .
            "Asal Surat : " . $disposisi->suratMasuk->asal_surat . "\n" .
            "Sifat : " . $disposisi->sifat . "\n\n" .
            "Silakan login ke Sistem Manajemen Surat untuk melakukan persetujuan.";

        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN')
        ])->post('https://api.fonnte.com/send', [
            'target' => $jabatan->no_hp,
            'message' => $pesan
        ]);
    }
}

    $disposisi->validasi = $validasi;

// QR dibuat HANYA jika semua tujuan selesai
if ($disposisi->status == 'disetujui') {

    if (empty($disposisi->qr_surat)) {

        $disposisi->qr_surat = (string) Str::uuid();

    }

}

$disposisi->save();

// Kalau semua pejabat sudah menyetujui,
// ubah status surat masuk menjadi disetujui
if ($disposisi->status == 'disetujui') {

    SuratMasuk::where(
        'id_surat_masuk',
        $disposisi->id_surat_masuk
    )->update([
        'status' => 'disetujui'
    ]);

}

return back()->with(
    'success',
    'Surat berhasil disetujui.'
);
}

public function tolak($id)
{
    DisposisiMasuk::where(
        'id_disposisi_masuk',
        $id
    )->update([
        'status' => 'ditolak'
    ]);

    return back()->with(
        'success',
        'Surat berhasil ditolak'
    );
}

public function setujuSuratKeluar($id)
{
    $disposisi = DisposisiKeluar::findOrFail($id);

    $namaJabatan = Auth::user()->jabatan->nama_jabatan;

    // ================= VALIDASI =================

    $validasi = $disposisi->validasi;

    if (empty($validasi)) {

        $validasi = $namaJabatan;

    } else {

        $listValidasi = array_map('trim', explode(',', $validasi));

        if (!in_array($namaJabatan, $listValidasi)) {
            $validasi .= ',' . $namaJabatan;
        }
    }

    // ================= DAFTAR TUJUAN =================

    $tujuan = [
        1 => $disposisi->tujuan_1,
        2 => $disposisi->tujuan_2,
        3 => $disposisi->tujuan_3,
        4 => $disposisi->tujuan_4,
    ];

    $posisi = null;

    foreach ($tujuan as $index => $jabatan) {

        if ($jabatan == $namaJabatan) {

            $posisi = $index;
            break;
        }
    }

    if (!$posisi) {

        return back()->with(
            'error',
            'Anda bukan tujuan disposisi.'
        );
    }

    $fieldStatus = "status_tujuan_$posisi";

    if ($disposisi->$fieldStatus != 'menunggu') {

        return back()->with(
            'error',
            'Belum giliran Anda untuk menyetujui.'
        );
    }

    // ================= SETUJUI =================

    $disposisi->$fieldStatus = 'setuju';

    $berikutnya = false;

    for ($i = $posisi + 1; $i <= 4; $i++) {

        $fieldTujuan = "tujuan_$i";

        if (!empty($disposisi->$fieldTujuan)) {

            $fieldStatusBerikut = "status_tujuan_$i";

            $disposisi->$fieldStatusBerikut = 'menunggu';

            $berikutnya = true;

            break;
        }
    }

    // ================= WA =================

    if ($berikutnya) {

        $namaTujuan = $disposisi->$fieldTujuan;

        $jabatan = Jabatan::where(
            'nama_jabatan',
            $namaTujuan
        )->first();

        if ($jabatan && $jabatan->no_hp) {

            $pesan =
                "📨 *DISPOSISI SURAT KELUAR*\n\n" .
                "Nomor Surat : " . $disposisi->suratKeluar->no_surat . "\n" .
                "Jenis Surat : " . $disposisi->suratKeluar->jenis_surat . "\n" .
                "Tujuan : " . $disposisi->suratKeluar->tujuan . "\n\n" .
                "Silakan login ke Sistem Manajemen Surat untuk melakukan persetujuan.";

            Http::withHeaders([
                'Authorization' => env('FONNTE_TOKEN')
            ])->post(
                'https://api.fonnte.com/send',
                [
                    'target' => $jabatan->no_hp,
                    'message' => $pesan
                ]
            );
        }

    } else {

        // ================= SELESAI =================

        $disposisi->status = 'disetujui';

        $surat = $disposisi->suratKeluar;

        if (empty($surat->qr_surat)) {

            $surat->qr_surat = (string) Str::uuid();

        }

        $surat->status = 'disetujui';

        $surat->save();

        switch ($surat->jenis_surat) {

            case 'Surat Keterangan':
                app(SuratKeteranganController::class)
                    ->generatePdf($surat);
                break;

            case 'Surat Cuti':
                app(SuratCutiController::class)
                    ->generatePdf($surat);
                break;

            case 'Surat Tugas':
                app(SuratTugasController::class)
                    ->generatePdf($surat);
                break;

            case 'Surat PLH':
                app(SuratPLHController::class)
                    ->generatePdf($surat);
                break;

            case 'Surat Undangan':
                app(SuratUndanganController::class)
                    ->generatePdf($surat);
                break;
        }
    }

    $disposisi->validasi = $validasi;

    $disposisi->save();

    return back()->with(
        'success',
        'Surat berhasil disetujui.'
    );
}

public function tolakSuratKeluar($id)
{
    $disposisi = DisposisiKeluar::findOrFail($id);

    $disposisi->update([
        'status' => 'ditolak'
    ]);

    $disposisi->suratKeluar()->update([
        'status' => 'ditolak'
    ]);

    return back()->with(
        'success',
        'Surat keluar ditolak'
    );
}
}

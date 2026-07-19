<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratKeteranganController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriFileController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\InstansiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PejabatController;
use App\Http\Controllers\SuratCutiController;
use App\Http\Controllers\DisposisiMasukController;
use App\Http\Controllers\DisposisiKeluarController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\SuratTugasController;
use App\Http\Controllers\SuratPlhController;
use App\Http\Controllers\SuratUndanganController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\SuratController;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Http;

// Login & Register
Route::get('/', [AuthController::class, 'showLogin']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Dashboard
Route::get('/auth/pemohon/dashboard', [SuratMasukController::class, 'dashboard'])
    ->name('pemohon.dashboard');

// Ajukan Surat
Route::view('/auth/pemohon/ajukan_surat', 'auth.pemohon.ajukan_surat')
    ->name('pemohon.ajukan_surat');

// Simpan Surat
Route::post('/surat-masuk/store', [SuratMasukController::class, 'store'])
    ->name('surat.store');

    Route::get('/tes-session', function () {
    session(['test' => 'ok']);
    return session('test');
});

Route::get(
    '/pegawai/dashboard',
    [SuratKeluarController::class, 'dashboard']
)->name('pegawai.dashboard');

Route::get(
    '/pegawai/format-surat',
    [SuratKeluarController::class, 'formatSurat']
)->name('pegawai.format');

Route::get(
    '/pegawai/surat-keterangan',
    [SuratKeteranganController::class, 'create']
)->name('pegawai.surat-keterangan');

Route::post(
    '/pegawai/surat-keterangan',
    [SuratKeteranganController::class, 'store']
)->name('pegawai.surat-keterangan.store');

Route::get(
    '/klasifikasi/{parent}',
    function ($parent) {
        return \App\Models\Klasifikasi::where(
            'parent_id',
            $parent
        )->get();
    }

);

Route::get('/admin/dashboard', [DashboardController::class, 'index']);
Route::get('/admin/galeri-file', [GaleriFileController::class, 'index'])
    ->name('galeri.index');

Route::post('/admin/galeri-file', [GaleriFileController::class, 'filter'])
    ->name('galeri.filter');

Route::get('/admin/galeri-file', [GaleriFileController::class, 'index'])
    ->name('galeri.index');

Route::get('/admin/galeri-file/surat-masuk', [GaleriFileController::class, 'suratMasuk'])
    ->name('galeri.suratmasuk');

Route::get('/admin/galeri-file/surat-keluar', [GaleriFileController::class, 'suratKeluar'])
    ->name('galeri.suratkeluar');

Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Route::get('/admin/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

Route::get('/admin/laporan/cetak', [LaporanController::class, 'cetak'])
    ->name('laporan.cetak');

Route::get('/admin/backup-database',
    [BackupController::class,'index'])
    ->name('backup.index');

Route::post('/admin/backup-database',
    [BackupController::class,'backup'])
    ->name('backup.database');

Route::get('/admin/restore-database',
    [BackupController::class,'restoreForm'])
    ->name('restore.index');

Route::post('/admin/restore-database',
    [BackupController::class,'restore'])
    ->name('restore.database');

Route::get('/admin/instansi',
    [InstansiController::class,'index'])
    ->name('instansi.index');

Route::post('/admin/instansi',
    [InstansiController::class,'update'])
    ->name('instansi.update');

Route::get(
    '/admin/user',
    [UserController::class,'index']
)->name('user.index');

Route::get(
    '/admin/user/create',
    [UserController::class,'create']
)->name('user.create');

Route::post(
    '/admin/user/store',
    [UserController::class,'store']
)->name('user.store');

Route::get(
    '/admin/user/{id}/edit',
    [UserController::class,'edit']
)->name('user.edit');

Route::put(
    '/admin/user/{id}',
    [UserController::class,'update']
)->name('user.update');

Route::delete(
    '/admin/user/{id}',
    [UserController::class,'destroy']
)->name('user.destroy');

Route::middleware(['auth'])->group(function () {

    Route::prefix('pejabat')->group(function () {

        Route::get('/dashboard',
            [PejabatController::class,'dashboard'])
            ->name('pejabat.dashboard');

        Route::get('/surat-masuk',
            [PejabatController::class,'suratMasuk'])
            ->name('pejabat.surat_masuk');

        Route::get('/surat-keluar',
            [PejabatController::class,'suratKeluar'])
            ->name('pejabat.surat_keluar');

        Route::get('/laporan',
            [PejabatController::class,'laporan'])
            ->name('pejabat.laporan');

    });

});

Route::get('/pejabat/laporan',
    [PejabatController::class,'laporan'])
    ->name('pejabat.laporan');

Route::get('/pejabat/laporan/cetak',
    [PejabatController::class,'cetakLaporan'])
    ->name('pejabat.laporan.cetak');

Route::get(
    '/pegawai/surat-cuti',
    [SuratCutiController::class,'create']
)->name('surat_cuti.create');

Route::post(
    '/pegawai/surat-cuti',
    [SuratCutiController::class,'store']
)->name('surat_cuti.store');

Route::get(
    '/admin/surat-masuk',
    [SuratMasukController::class,'indexAdmin']
)->name('admin.surat-masuk.index');

Route::put(
    '/admin/surat-masuk/{id}/status',
    [SuratMasukController::class,'updateStatus']
)->name('admin.surat-masuk.status');

Route::get(
    '/admin/surat-keluar',
    [SuratKeluarController::class,'index']
)->name('admin.surat-keluar.index');

Route::put(
    '/admin/surat-keluar/{id}/status',
    [SuratKeluarController::class,'updateStatus']
)->name('admin.surat-keluar.status');

Route::get(
    '/disposisi/create/{id}',
    [DisposisiMasukController::class, 'create']
)->name('disposisi.create');

Route::post(
    '/disposisi/store',
    [DisposisiMasukController::class,'store']
)->name('disposisi.store');

Route::get(
    '/pejabat/disposisi',
    [PejabatController::class,'disposisi']
)->name('pejabat.disposisi');

Route::get(
    '/pejabat/disposisi/{id}/setuju',
    [PejabatController::class,'setuju']
)->name('pejabat.disposisi.setuju');

Route::get(
    '/pejabat/disposisi/{id}/tolak',
    [PejabatController::class,'tolak']
)->name('pejabat.disposisi.tolak');

Route::get(
    '/disposisi-keluar/create/{id}',
    [DisposisiKeluarController::class,'create']
)->name('disposisi-keluar.create');

Route::post(
    '/disposisi-keluar/store',
    [DisposisiKeluarController::class,'store']
)->name('disposisi-keluar.store');

Route::prefix('operator')
->middleware('auth')
->group(function () {

    Route::get('/dashboard',
        [OperatorController::class,'dashboard'])
        ->name('operator.dashboard');

    Route::get('/surat-masuk',
        [SuratMasukController::class,'operatorIndex'])
        ->name('operator.surat-masuk');

    Route::get(
    '/surat-masuk/create',
    [SuratMasukController::class, 'create']
)->name('operator.surat-masuk.create');

Route::post(
    '/surat-masuk/store',
    [SuratMasukController::class,'storeManual']
)->name('operator.surat-masuk.store');

    Route::put('/surat-masuk/status/{id}',
        [SuratMasukController::class,'updateStatus'])
        ->name('operator.surat-masuk.status');

    Route::get('/surat-keluar',
        [SuratKeluarController::class,'operatorIndex'])
        ->name('operator.surat-keluar');

    Route::put('/surat-keluar/status/{id}',
        [SuratKeluarController::class,'updateStatus'])
        ->name('operator.surat-keluar.status');
    
    Route::get(
    '/galeri-file',
    [GaleriFileController::class,'operatorIndex']
)->name('operator.galeri');

Route::get(
    '/galeri-file/surat-masuk',
    [GaleriFileController::class,'suratMasuk']
)->name('operator.galeri.suratmasuk');

Route::get(
    '/galeri-file/surat-keluar',
    [GaleriFileController::class,'suratKeluar']
)->name('operator.galeri.suratkeluar');

Route::get(
    '/galeri-file/surat-keluar',
    [GaleriFileController::class,'suratKeluar']
)->name('operator.galeri.suratkeluar');

Route::get(
    '/galeri-file/surat-masuk',
    [GaleriFileController::class,'operatorSuratMasuk']
)->name('operator.galeri.suratmasuk');

Route::get(
    '/galeri-file/surat-keluar',
    [GaleriFileController::class,'operatorSuratKeluar']
)->name('operator.galeri.suratkeluar');

Route::get(
    '/laporan',
    [OperatorController::class,'laporan']
)->name('operator.laporan');

Route::get(
    '/laporan/pdf',
    [OperatorController::class,'laporanPdf']
)->name('operator.laporan.pdf');

  Route::get(
    '/operator/disposisi/{id}',
    [DisposisiMasukController::class, 'createOperator']
)->name('operator.disposisi.create');

Route::get(
    '/admin/disposisi/{id}',
    [DisposisiMasukController::class,'create']
)->name('admin.disposisi.create');

Route::get(
    '/operator/disposisi-keluar/create/{id}',
    [DisposisiKeluarController::class,'createOperator']
)->name('operator.disposisi-keluar.create');

Route::get('/surat-keluar',
    [SuratKeluarController::class,'operatorIndex'])
    ->name('operator.surat-keluar');

});

Route::get('/tes-wa', function () {

    $response = Http::withHeaders([
        'Authorization' => env('FONNTE_TOKEN')
    ])->post('https://api.fonnte.com/send', [

        'target'  => '6285374112004',

        'message' => "🚀 Tes Notifikasi WA dari Sistem Manajemen Surat"

    ]);

    dd($response->body());
});

Route::get(
    '/disposisi/cetak/{id}',
    [DisposisiMasukController::class,'cetak']
)->name('disposisi.cetak');

Route::get(
    '/operator/disposisi',
    [DisposisiMasukController::class,'indexOperator']
)->name('operator.disposisi');

Route::get(
    '/disposisi',
    [DisposisiMasukController::class,'indexOperator']
)->name('operator.disposisi');

Route::get(
    '/surat-keterangan/pdf/{id}',
    [SuratKeteranganController::class, 'pdf']
)->name('surat-keterangan.pdf');

Route::get(
    '/pegawai/surat-cuti/create',
    [SuratCutiController::class,'create']
)->name('pegawai.surat-cuti.create');

Route::post(
    '/pegawai/surat-cuti/store',
    [SuratCutiController::class,'store']
)->name('pegawai.surat-cuti.store');

Route::get(
    '/pegawai/surat-plh',
    [SuratPlhController::class,'create']
)->name('pegawai.surat-plh');

Route::post(
    '/pegawai/surat-plh/store',
    [SuratPlhController::class,'store']
)->name('pegawai.surat-plh.store');

Route::get(
    '/surat-plh/pdf/{id}',
    [SuratPlhController::class,'pdf']
)->name('surat-plh.pdf');

Route::get(
    '/pegawai/surat-tugas',
    [SuratTugasController::class,'create']
)->name('pegawai.surat-tugas');

Route::post(
    '/pegawai/surat-tugas/store',
    [SuratTugasController::class,'store']
)->name('pegawai.surat-tugas.store');

Route::get(
    '/surat-tugas/pdf/{id}',
    [SuratTugasController::class,'pdf']
)->name('surat-tugas.pdf');

Route::get(
    '/pegawai/surat-undangan',
    [SuratUndanganController::class,'create']
)->name('pegawai.surat-undangan');

Route::post(
    '/pegawai/surat-undangan/store',
    [SuratUndanganController::class,'store']
)->name('pegawai.surat-undangan.store');

Route::get(
    '/surat-undangan/pdf/{id}',
    [SuratUndanganController::class,'pdf']
)->name('surat-undangan.pdf');

Route::get('/test-email', function () {

    Mail::to('alwanikhairiyah25@gmail.com')->send(new TestMail());

    return 'Email berhasil dikirim.';
});

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot.password');
Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->name('forgot.password.send');
Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('otp.form');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');

Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset.form');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');
Route::get('/verifikasi/{token}', [VerifikasiController::class, 'index'])
    ->name('verifikasi');

Route::get('/surat-masuk/file/{id}', [SuratMasukController::class, 'lihatFile'])
    ->name('surat-masuk.file');

    Route::put('/disposisi/{id}/serahkan',
    [DisposisiMasukController::class,'serahkan'])
    ->name('disposisi.serahkan');

    Route::get('/tes-gd', function () {
    dd(
        extension_loaded('gd'),
        php_ini_loaded_file(),
        PHP_BINARY
    );
});

Route::get('/surat/pdf/{id}', [SuratController::class, 'pdf'])
    ->name('surat.pdf');

Route::get(
    '/verifikasi-disposisi/{uuid}',
    [DisposisiMasukController::class, 'verifikasi']
)->name('verifikasi.disposisi');

Route::get('/admin/disposisi/index', [DisposisiMasukController::class, 'index'])
    ->name('admin.disposisi.index');

Route::get(
    '/pegawai/search',
    [SuratTugasController::class,'searchPegawai']
);

Route::get(
    '/pegawai/surat-keluar/pilih-template/{id}',
    [SuratKeluarController::class, 'pilihTemplate']
)->name('pegawai.surat-keluar.pilih-template');

Route::get('/pegawai/surat-masuk', [SuratKeluarController::class, 'suratMasuk'])
    ->name('pegawai.surat-masuk');

Route::get(
    '/surat-masuk/create',
    [SuratMasukController::class, 'createAdmin']
)->name('admin.surat-masuk.create');

Route::post(
    '/surat-masuk/store',
    [SuratMasukController::class, 'storeAdmin']
)->name('admin.surat-masuk.store');

Route::middleware(['auth'])->group(function () {

    Route::post('/auth/pemohon/ajukan-surat', [SuratMasukController::class, 'store'])
        ->name('surat.store');

});
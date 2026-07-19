@extends('auth.layouts.pegawai')

@section('content')

<div class="page-header">
    <h1>Format Surat</h1>
    <p>Pilih jenis surat yang ingin diajukan.</p>
</div>

<div class="surat-grid">

   <a href="{{ route('surat_cuti.create', [
    'id_surat_masuk' => $idSuratMasuk
]) }}" class="surat-card">

    <div class="icon-box cuti">
        <i class="bi bi-calendar-check-fill"></i>
    </div>

    <h3>Surat Cuti</h3>

    <p>
        Pengajuan cuti tahunan, cuti sakit,
        dan cuti penting lainnya.
    </p>

</a>

     <a href="{{ route('pegawai.surat-keterangan', [
    'id_surat_masuk' => $idSuratMasuk
]) }}" class="surat-card">

    <div class="icon-box keterangan">
        <i class="bi bi-file-earmark-text-fill"></i>
    </div>

    <h3>Surat Keterangan</h3>

    <p>
        Digunakan untuk pembuatan surat
        keterangan sesuai kebutuhan pegawai.
    </p>

</a>

   <a href="{{ route('pegawai.surat-tugas', [
    'id_surat_masuk' => $idSuratMasuk
]) }}" class="surat-card">

    <div class="icon-box tugas">
        <i class="bi bi-briefcase-fill"></i>
    </div>

    <h3>Surat Tugas</h3>

    <p>
        Pengajuan Surat Tugas
    </p>

</a>

   <a href="{{ route('pegawai.surat-plh', [
    'id_surat_masuk' => $idSuratMasuk
]) }}" class="surat-card">

        <div class="icon-box plh">
            <i class="bi bi-person-workspace"></i>
        </div>

        <h3>Surat PLH</h3>

        <p>
            Surat Perintah Pelaksana Harian
            untuk menggantikan pejabat sementara.
        </p>
    </a>



     <a href="{{ route('pegawai.surat-undangan', [
    'id_surat_masuk' => $idSuratMasuk
]) }}" class="surat-card">

        <div class="icon-box undangan">
            <i class="bi bi-envelope-paper-fill"></i>
        </div>

        <h3>Surat Undangan</h3>

        <p>
            Digunakan untuk pembuatan surat
            undangan rapat maupun kegiatan resmi.
        </p>
    </a>

</div>

<style>

.page-header{
    margin-bottom:30px;
}

.page-header h1{
    color:#1f2937;
    font-size:30px;
    margin-bottom:5px;
    font-weight:700;
}

.page-header p{
    color:#6b7280;
    font-size:15px;
}

.surat-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

.surat-card{
    background:white;
    border-radius:20px;
    padding:30px;
    text-decoration:none;
    box-shadow:0 8px 25px rgba(0,0,0,.06);
    transition:.3s ease;
    color:inherit;
    border:1px solid #f1f5f9;
}

.surat-card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 30px rgba(0,0,0,.12);
}

.icon-box{
    width:70px;
    height:70px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:20px;
}

.icon-box i{
    font-size:30px;
    color:white;
}

.cuti{
    background:linear-gradient(135deg,#10b981,#34d399);
}

.keterangan{
    background:linear-gradient(135deg,#f59e0b,#fbbf24);
}

.tugas{
    background:linear-gradient(135deg,#8b5cf6,#a78bfa);
}

.plh{
    background:linear-gradient(135deg,#ef4444,#f87171);
}

.undangan{
    background:linear-gradient(135deg,#06b6d4,#67e8f9);
}

.surat-card h3{
    margin-bottom:10px;
    color:#111827;
    font-size:20px;
    font-weight:600;
}

.surat-card p{
    color:#6b7280;
    line-height:1.6;
    font-size:14px;
    margin:0;
}

</style>

@endsection
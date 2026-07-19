@extends('auth.layouts.admin')

@section('content')

<style>

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    font-size:30px;
    color:#333;
    margin-bottom:8px;
}

.page-header p{
    color:#777;
}

.backup-card{
    background:white;
    border-radius:20px;
    padding:35px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    border-left:6px solid #4f7cff;
}

.backup-icon{
    width:80px;
    height:80px;
    border-radius:50%;
    background:#eef3ff;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:20px;
}

.backup-icon i{
    font-size:40px;
    color:#4f7cff;
}

.backup-title{
    font-size:24px;
    font-weight:700;
    color:#333;
    margin-bottom:15px;
}

.backup-desc{
    color:#555;
    line-height:1.8;
    margin-bottom:25px;
}

.note-box{
    background:#fff8e6;
    border-left:5px solid #ffc107;
    padding:15px;
    border-radius:10px;
    margin-bottom:25px;
    color:#666;
}

.backup-btn{
    background:linear-gradient(135deg,#4f7cff,#6b96ff);
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.backup-btn:hover{
    transform:translateY(-2px);
}

</style>

<div class="page-header">

    <h1>Backup Database</h1>

    <p>
        Kelola cadangan database sistem untuk menjaga keamanan data aplikasi.
    </p>

</div>

<div class="backup-card">

    <div class="backup-icon">
        <i class="bi bi-database-down"></i>
    </div>

    <div class="backup-title">
        Backup Database Sistem
    </div>

    <div class="backup-desc">

        Lakukan backup database secara berkala untuk membuat cadangan data
        yang dapat digunakan kembali apabila terjadi kehilangan data,
        kerusakan sistem, atau kebutuhan pemulihan database.

        <br><br>

        Klik tombol <b>"Backup Database"</b> untuk memulai proses backup.
        Setelah proses selesai, file backup akan otomatis diunduh dan dapat
        disimpan pada lokasi yang aman.

    </div>

    <div class="note-box">

        <b>Perhatian :</b><br>

        Tidak disarankan menyimpan file backup pada folder sementara atau
        drive sistem. Simpan file backup pada media penyimpanan yang aman
        seperti harddisk eksternal, flashdisk, atau cloud storage.

    </div>

    <form action="{{ route('backup.database') }}"
          method="POST">

        @csrf

        <button type="submit"
                class="backup-btn">

            <i class="bi bi-download"></i>
            Backup Database

        </button>

    </form>

</div>

@endsection
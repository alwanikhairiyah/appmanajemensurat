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

.restore-card{
    background:white;
    border-radius:20px;
    padding:35px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    border-left:6px solid #6b96ff;
}

.restore-icon{
    width:80px;
    height:80px;
    border-radius:50%;
    background:#eef3ff;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:20px;
}

.restore-icon i{
    font-size:40px;
    color:#6b96ff;
}

.restore-title{
    font-size:24px;
    font-weight:700;
    color:#333;
    margin-bottom:15px;
}

.restore-desc{
    color:#555;
    line-height:1.8;
    margin-bottom:20px;
}

.warning-box{
    background:#fff0f0;
    border-left:5px solid #dc3545;
    padding:15px;
    border-radius:10px;
    margin-bottom:25px;
}

.warning-box h5{
    color:#dc3545;
    margin-bottom:8px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.form-control{
    width:100%;
    padding:12px 15px;
    border:1px solid #ddd;
    border-radius:12px;
}

.restore-btn{
    background:linear-gradient(135deg,#6b96ff,#4f7cff);
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.restore-btn:hover{
    transform:translateY(-2px);
}

</style>

<div class="page-header">

    <h1>Restore Database</h1>

    <p>
        Pulihkan database dari file backup yang telah disimpan sebelumnya.
    </p>

</div>

<div class="restore-card">

    <div class="restore-icon">
        <i class="bi bi-database-up"></i>
    </div>

    <div class="restore-title">
        Restore Database Sistem
    </div>

    <div class="restore-desc">

        Silakan pilih file database hasil backup (.sql),
        kemudian klik tombol <b>Restore Database</b>
        untuk memulai proses pemulihan database.

        <br><br>

        Pastikan file yang dipilih merupakan file backup
        yang valid dan berasal dari sistem ini.

    </div>

    <div class="warning-box">

        <h5>
            <i class="bi bi-exclamation-triangle-fill"></i>
            PERINGATAN
        </h5>

        Merestore database akan mengganti data yang ada saat ini
        dengan data yang terdapat pada file backup.

        <br><br>

        Pastikan Anda telah melakukan backup terlebih dahulu
        sebelum menjalankan proses restore.

    </div>

    <form action="{{ route('restore.database') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">

            <label>File Backup Database (.sql)</label>

            <input type="file"
                   name="database_file"
                   accept=".sql"
                   class="form-control">

        </div>

        <div class="form-group">

            <label>Password Admin</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan password admin">

        </div>

        <button type="submit"
                class="restore-btn">

            <i class="bi bi-arrow-repeat"></i>
            Restore Database

        </button>

    </form>

</div>

@endsection
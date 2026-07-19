@extends('auth.layouts.admin')

@section('content')

<style>

:root{
    --primary:#6366f1;
    --primary2:#8b5cf6;
    --success:#10b981;
    --success2:#34d399;
    --dark:#0f172a;
    --muted:#64748b;
}

body{
    background:
        radial-gradient(circle at top right,#6366f115,transparent 25%),
        radial-gradient(circle at bottom left,#10b98115,transparent 25%),
        #f8fafc;
}

.page-header{
    margin-bottom:35px;
}

.page-title{
    font-size:34px;
    font-weight:800;
    color:var(--dark);
    margin:0;
}

.page-subtitle{
    margin-top:8px;
    color:var(--muted);
    font-size:15px;
}

.galeri-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
    gap:30px;
}

.galeri-card{
    position:relative;
    overflow:hidden;

    text-decoration:none;
    color:white;

    padding:35px;
    min-height:220px;

    border-radius:28px;

    backdrop-filter:blur(20px);

    box-shadow:
        0 25px 50px rgba(0,0,0,.10),
        0 10px 20px rgba(0,0,0,.05);

    transition:.4s ease;
}

.galeri-card:hover{
    transform:translateY(-10px);
}

.galeri-card::before{
    content:'';
    position:absolute;
    width:220px;
    height:220px;
    border-radius:50%;
    top:-90px;
    right:-90px;
    background:rgba(255,255,255,.15);
}

.galeri-card::after{
    content:'';
    position:absolute;
    width:150px;
    height:150px;
    border-radius:50%;
    bottom:-60px;
    left:-60px;
    background:rgba(255,255,255,.08);
}

.card-masuk{
    background:
        linear-gradient(
            135deg,
            #4f46e5,
            #6366f1,
            #818cf8
        );
}

.card-keluar{
    background:
        linear-gradient(
            135deg,
            #059669,
            #10b981,
            #34d399
        );
}

.galeri-badge{
    display:inline-block;
    padding:8px 14px;
    border-radius:999px;

    background:rgba(255,255,255,.15);

    backdrop-filter:blur(10px);

    font-size:12px;
    font-weight:600;

    margin-bottom:20px;
}

.galeri-icon{
    font-size:72px;
    margin-bottom:20px;
    line-height:1;
}

.galeri-card h3{
    font-size:28px;
    font-weight:700;
    margin-bottom:10px;
}

.galeri-card p{
    margin:0;
    opacity:.95;
    font-size:15px;
    line-height:1.7;
}

.galeri-arrow{
    position:absolute;
    right:30px;
    bottom:25px;

    font-size:28px;

    transition:.3s;
}

.galeri-card:hover .galeri-arrow{
    transform:translateX(8px);
}

@media(max-width:768px){

    .page-title{
        font-size:28px;
    }

    .galeri-container{
        grid-template-columns:1fr;
    }

    .galeri-card{
        min-height:200px;
    }

    .galeri-icon{
        font-size:60px;
    }
}

</style>

<div class="page-header">
    <h2 class="page-title">
        📁 Galeri File
    </h2>

    <div class="page-subtitle">
        Kelola dan lihat arsip dokumen surat masuk maupun surat keluar.
    </div>
</div>

<div class="galeri-container">

    <a href="{{ route('galeri.suratmasuk') }}"
       class="galeri-card card-masuk">

        <div class="galeri-badge">
            Arsip Dokumen
        </div>

        <div class="galeri-icon">
            📥
        </div>

        <h3>Surat Masuk</h3>

        <p>
            Lihat seluruh file dan dokumen yang telah diterima dan tersimpan dalam sistem.
        </p>

        <div class="galeri-arrow">
            →
        </div>

    </a>

    <a href="{{ route('galeri.suratkeluar') }}"
       class="galeri-card card-keluar">

        <div class="galeri-badge">
            Arsip Dokumen
        </div>

        <div class="galeri-icon">
            📤
        </div>

        <h3>Surat Keluar</h3>

        <p>
            Kelola dan lihat seluruh dokumen surat keluar yang telah dikirim.
        </p>

        <div class="galeri-arrow">
            →
        </div>

    </a>

</div>

@endsection

@extends('auth.layouts.admin')

@section('content')

<style>

:root{
    --primary:#6366f1;
    --primary2:#8b5cf6;
    --success:#10b981;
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
    margin-bottom:30px;
}

.page-header h1{
    font-size:34px;
    font-weight:800;
    margin:0;
    color:var(--dark);
}

.page-header p{
    margin-top:8px;
    color:var(--muted);
}

.filter-card{
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(20px);

    border-radius:25px;
    padding:25px;

    border:1px solid rgba(255,255,255,.7);

    box-shadow:
        0 20px 40px rgba(0,0,0,.05);

    margin-bottom:30px;
}

.form-row{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    align-items:end;
}

.form-group{
    flex:1;
    min-width:220px;
}

.form-group label{
    display:block;
    margin-bottom:10px;
    font-size:14px;
    font-weight:700;
    color:var(--dark);
}

.form-control{
    width:100%;
    border:none;
    outline:none;

    padding:14px 16px;

    background:white;

    border-radius:14px;

    box-shadow:
        inset 0 0 0 1px #e5e7eb;
}

.form-control:focus{
    box-shadow:
        inset 0 0 0 2px var(--primary);
}

.btn-filter{
    border:none;
    cursor:pointer;

    padding:14px 24px;

    border-radius:14px;

    background:
        linear-gradient(
            135deg,
            var(--primary),
            var(--primary2)
        );

    color:white;
    font-weight:600;

    transition:.3s;
}

.btn-filter:hover{
    transform:translateY(-2px);
}

.file-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(290px,1fr));
    gap:25px;
}

.file-card{
    position:relative;

    background:rgba(255,255,255,.85);

    backdrop-filter:blur(20px);

    border-radius:28px;

    padding:25px;

    overflow:hidden;

    border:1px solid rgba(255,255,255,.7);

    box-shadow:
        0 20px 40px rgba(0,0,0,.06);

    transition:.35s ease;
}

.file-card:hover{
    transform:translateY(-8px);
}

.file-card::before{
    content:'';
    position:absolute;
    width:160px;
    height:160px;
    border-radius:50%;

    top:-60px;
    right:-60px;

    background:
        linear-gradient(
            135deg,
            rgba(99,102,241,.12),
            rgba(139,92,246,.12)
        );
}

.file-type{
    display:inline-block;

    padding:6px 12px;

    border-radius:999px;

    background:#eef2ff;

    color:var(--primary);

    font-size:12px;
    font-weight:700;

    margin-bottom:20px;
}

.file-icon{
    font-size:70px;
    text-align:center;
    margin-bottom:18px;
}

.file-name{
    font-weight:700;
    font-size:15px;
    color:var(--dark);

    margin-bottom:12px;

    word-break:break-word;
}

.file-date{
    color:var(--muted);
    font-size:13px;

    margin-bottom:18px;
}

.btn-download{
    display:block;

    text-align:center;
    text-decoration:none;

    padding:12px;

    border-radius:14px;

    background:
        linear-gradient(
            135deg,
            var(--success),
            #34d399
        );

    color:white;
    font-weight:600;

    transition:.3s;
}

.btn-download:hover{
    transform:translateY(-2px);
}

.empty-data{
    background:white;

    padding:70px 20px;

    text-align:center;

    border-radius:28px;

    box-shadow:
        0 15px 30px rgba(0,0,0,.05);
}

.empty-icon{
    font-size:80px;
    margin-bottom:15px;
}

.empty-data h3{
    margin-bottom:10px;
    color:var(--dark);
}

.empty-data p{
    color:var(--muted);
}

@media(max-width:768px){

    .page-header h1{
        font-size:28px;
    }

    .file-grid{
        grid-template-columns:1fr;
    }
}

</style>

<div class="page-header">
    <h1>📤 Galeri Surat Keluar</h1>
    <p>Arsip file surat keluar yang tersimpan dalam sistem.</p>
</div>

<div class="filter-card">

    <form method="GET"
          action="{{ route('galeri.suratkeluar') }}">

        <div class="form-row">

            <div class="form-group">
                <label>Tanggal Awal</label>
                <input type="date"
                       name="tanggal_awal"
                       class="form-control"
                       value="{{ request('tanggal_awal') }}">
            </div>

            <div class="form-group">
                <label>Tanggal Akhir</label>
                <input type="date"
                       name="tanggal_akhir"
                       class="form-control"
                       value="{{ request('tanggal_akhir') }}">
            </div>

            <button type="submit"
                    class="btn-filter">
                🔍 Tampilkan
            </button>

        </div>

    </form>

</div>

@if($files->count())

<div class="file-grid">

@foreach($files as $file)

    @php

        $ext = strtolower(pathinfo($file->file, PATHINFO_EXTENSION));

        if(in_array($ext,['jpg','jpeg','png'])){
            $icon = '🖼️';
            $type = 'IMAGE';
        }elseif($ext == 'pdf'){
            $icon = '📄';
            $type = 'PDF';
        }elseif(in_array($ext,['doc','docx'])){
            $icon = '📝';
            $type = 'WORD';
        }else{
            $icon = '📁';
            $type = strtoupper($ext);
        }

    @endphp

    <div class="file-card">

        <div class="file-type">
            {{ $type }}
        </div>

        <div class="file-icon">
            {{ $icon }}
        </div>

        <div class="file-name">
            {{ basename($file->file) }}
        </div>

        <div class="file-date">
            📅 {{ $file->tgl_catat }}
        </div>

      @php

$namaFile = basename($file->file);

$paths = [
    'uploads/'.$file->file,
    'uploads/surat_keluar/'.$file->file,
    'uploads/surat_keluar/'.$namaFile,
    'uploads/surat_keluar/surat_keluar/'.$namaFile,
];

$url = '#';

foreach($paths as $p){
    if(file_exists(public_path($p))){
        $url = asset($p);
        break;
    }
}

@endphp

<a href="{{ $url }}"
   target="_blank"
   class="btn-download">
    Lihat File
</a>

    </div>

@endforeach

</div>

@else

<div class="empty-data">

    <div class="empty-icon">
        📂
    </div>

    <h3>Tidak Ada File Ditemukan</h3>

    <p>
        Tidak ada arsip surat keluar pada rentang tanggal yang dipilih.
    </p>

</div>

@endif

@endsection

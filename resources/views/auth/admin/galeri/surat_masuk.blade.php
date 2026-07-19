@extends('auth.layouts.admin')

@section('content')

<style>

:root{
    --primary:#4f46e5;
    --primary-light:#eef2ff;
    --success:#10b981;
    --dark:#0f172a;
    --muted:#64748b;
}

body{
    background:
        radial-gradient(circle at top left,#4f46e515,transparent 25%),
        radial-gradient(circle at bottom right,#06b6d415,transparent 25%),
        #f8fafc;
}

.page-header{
    margin-bottom:35px;
}

.page-header h1{
    margin:0;
    font-size:34px;
    font-weight:800;
    color:var(--dark);
}

.page-header p{
    margin-top:8px;
    color:var(--muted);
}

.filter-card{
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,.7);

    border-radius:24px;
    padding:25px;

    box-shadow:
        0 15px 35px rgba(0,0,0,.05);

    margin-bottom:35px;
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
    font-weight:700;
    color:var(--dark);
}

.form-control{
    width:100%;
    padding:14px 16px;

    border:none;
    outline:none;

    border-radius:14px;

    background:white;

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

    color:white;
    font-weight:600;

    background:
        linear-gradient(
            135deg,
            #4f46e5,
            #6366f1
        );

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
    overflow:hidden;

    background:rgba(255,255,255,.85);
    backdrop-filter:blur(20px);

    border-radius:28px;

    padding:24px;

    border:1px solid rgba(255,255,255,.8);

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

    width:180px;
    height:180px;

    border-radius:50%;

    top:-70px;
    right:-70px;

    background:
        linear-gradient(
            135deg,
            rgba(79,70,229,.12),
            rgba(99,102,241,.12)
        );
}

.file-type{
    display:inline-block;

    padding:6px 12px;

    border-radius:999px;

    background:#eef2ff;
    color:#4f46e5;

    font-size:12px;
    font-weight:700;

    margin-bottom:15px;
}

.file-icon{
    text-align:center;
    font-size:72px;
    margin-bottom:15px;
}

.file-name{
    font-size:15px;
    font-weight:700;
    color:var(--dark);

    margin-bottom:10px;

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

    color:white;
    font-weight:600;

    background:
        linear-gradient(
            135deg,
            var(--success),
            #34d399
        );

    transition:.3s;
}

.btn-download:hover{
    transform:translateY(-2px);
}

.empty-data{
    background:white;

    border-radius:28px;

    padding:70px 20px;

    text-align:center;

    box-shadow:
        0 15px 30px rgba(0,0,0,.05);
}

.empty-icon{
    font-size:80px;
    margin-bottom:15px;
}

.empty-data h3{
    color:var(--dark);
    margin-bottom:10px;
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

.btn-view{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;

    width:100%;

    padding:12px 18px;

    background:linear-gradient(135deg,#2563eb,#3b82f6);

    color:#fff;
    text-decoration:none;

    border-radius:14px;

    font-size:14px;
    font-weight:600;

    transition:.3s ease;

    box-shadow:0 8px 20px rgba(37,99,235,.25);
}

.btn-view i{
    font-size:16px;
}

.btn-view:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 25px rgba(37,99,235,.35);
    color:#fff;
}

.btn-view:active{
    transform:scale(.98);
}

</style>

<div class="page-header">
    <h1>📥 Galeri Surat Masuk</h1>
    <p>Arsip file surat masuk yang tersimpan dalam sistem.</p>
</div>

<div class="filter-card">

    <form method="GET"
          action="{{ route('galeri.suratmasuk') }}">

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
                📅 {{ $file->tgl_diterima }}
            </div>

            @php

$namaFile = basename($file->file);

$paths = [
    'uploads/'.$file->file,
    'uploads/surat_masuk/'.$file->file,
    'uploads/surat_masuk/'.$namaFile,
    'uploads/surat_masuk/surat_masuk/'.$namaFile,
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
   class="btn-view">

    <i class="bi bi-eye-fill"></i>

    <span>Lihat File</span>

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
        Tidak ada arsip surat masuk pada rentang tanggal yang dipilih.
    </p>

</div>

@endif

@endsection

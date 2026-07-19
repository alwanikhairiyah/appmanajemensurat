@extends('auth.layouts.operator')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/operator/galeri-surat.css') }}">
@endpush

@section('content')

<div class="page-header">
    <h1>📤 Galeri Surat Keluar</h1>
    <p>Arsip file surat keluar yang tersimpan dalam sistem.</p>
</div>

<div class="filter-card">

    <form method="GET"
          action="{{ route('operator.galeri.suratkeluar') }}">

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

<div class="arsip-info">
    <h3>{{ $files->count() }}</h3>
    <span>Total Arsip Ditemukan</span>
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

            <div class="file-top">

                <div class="file-icon">
                    {{ $icon }}
                </div>

                <span class="file-badge">
                    {{ $type }}
                </span>

            </div>

            <div class="file-info">

                <h4>
                    {{ Str::limit($file->no_surat ?? basename($file->file),25) }}
                </h4>

                <span>
                    {{ $file->tujuan }}
                </span>

                <br>

                <small>
                    {{ \Carbon\Carbon::parse($file->tgl_surat)->format('d M Y') }}
                </small>

            </div>

            @php

$namaFile = basename($file->file);

if(file_exists(public_path('uploads/surat_keluar/'.$namaFile))){
    $url = asset('uploads/surat_keluar/'.$namaFile);

}elseif(file_exists(public_path('uploads/surat_keluar/surat_keluar/'.$namaFile))){
    $url = asset('uploads/surat_keluar/surat_keluar/'.$namaFile);

}else{
    $url = '#';
}

@endphp

<a href="{{ $url }}"
   target="_blank"
   class="btn-view">

    <i class="bi bi-eye-fill"></i>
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
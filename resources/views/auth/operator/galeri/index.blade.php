@extends('auth.layouts.operator')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/operator/galeri.css') }}">
@endpush

@section('content')

<div class="page-header">
    <h2 class="page-title">
        📁 Galeri File
    </h2>

    <div class="page-subtitle">
        Kelola dan lihat arsip dokumen surat masuk maupun surat keluar.
    </div>
</div>

<div class="galeri-container">

    <a href="{{ route('operator.galeri.suratmasuk') }}"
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

    <a href="{{ route('operator.galeri.suratkeluar') }}"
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
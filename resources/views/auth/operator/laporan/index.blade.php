@extends('auth.layouts.operator')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/operator/laporan.css') }}">
@endpush

@section('content')

<div class="page-header">
    <h1>📊 Laporan Surat</h1>
    <p>Lihat dan filter laporan surat masuk maupun surat keluar.</p>
</div>

<div class="card-grid">

    <div class="stat-card masuk">
        <h2>{{ $totalMasuk }}</h2>
        <p>Total Surat Masuk</p>
    </div>

    <div class="stat-card keluar">
        <h2>{{ $totalKeluar }}</h2>
        <p>Total Surat Keluar</p>
    </div>

</div>

<div class="filter-card">

    <form method="GET">

        <div class="form-row">

            <select name="jenis" class="form-control">

                <option value="">
                    Pilih Jenis Laporan
                </option>

                <option value="masuk"
                    {{ $jenis=='masuk' ? 'selected':'' }}>
                    Surat Masuk
                </option>

                <option value="keluar"
                    {{ $jenis=='keluar' ? 'selected':'' }}>
                    Surat Keluar
                </option>

            </select>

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

            <button class="btn-filter">
                Tampilkan
            </button>

        </div>

    </form>

</div>

@if($jenis)

<div class="action-bar">

    <a href="{{ route('operator.laporan.pdf',[
        'jenis'=>$jenis,
        'tanggal_awal'=>request('tanggal_awal'),
        'tanggal_akhir'=>request('tanggal_akhir')
    ]) }}"
       class="btn-pdf">

        <i class="bi bi-file-earmark-pdf-fill"></i>
        Export PDF

    </a>

</div>

<div class="desktop-table">

<div class="table-card">

    <table class="laporan-table">

        <thead>

        @if($jenis=='masuk')

        <tr>
            <th>No Surat</th>
            <th>Asal Surat</th>
            <th>Tanggal</th>
            <th>Status</th>
        </tr>

        @else

        <tr>
            <th>No Surat</th>
            <th>Tujuan</th>
            <th>Tanggal</th>
            <th>Status</th>
        </tr>

        @endif

        </thead>

        <tbody>

        @forelse($data as $item)

            @if($jenis=='masuk')

            <tr>
                <td>{{ $item->no_surat }}</td>
                <td>{{ $item->asal_surat }}</td>
                <td>{{ $item->tgl_diterima }}</td>
                <td>{{ $item->status }}</td>
            </tr>

            @else

            <tr>
                <td>{{ $item->no_surat }}</td>
                <td>{{ $item->tujuan }}</td>
                <td>{{ $item->tgl_surat }}</td>
                <td>{{ $item->status }}</td>
            </tr>

            @endif

        @empty

            <tr>
                <td colspan="4" align="center">
                    Tidak Ada Data
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</div> {{-- table-card --}}

<div class="mobile-card-list">

@forelse($data as $item)

<div class="mobile-card">

    <div class="mobile-title">
        {{ $item->no_surat }}
    </div>

    @if($jenis=='masuk')

    <div class="mobile-item">
        <strong>Asal Surat</strong>
        <span>{{ $item->asal_surat }}</span>
    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>{{ $item->tgl_diterima }}</span>
    </div>

    @else

    <div class="mobile-item">
        <strong>Tujuan</strong>
        <span>{{ $item->tujuan }}</span>
    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>{{ $item->tgl_surat }}</span>
    </div>

    @endif

    <div class="mobile-item">
        <strong>Status</strong>

        @php
            $warna = '#e5e7eb';
            $teks = '#374151';

            if(strtolower($item->status)=='disetujui'){
                $warna='#dcfce7';
                $teks='#15803d';
            }

            if(strtolower($item->status)=='ditolak'){
                $warna='#fee2e2';
                $teks='#dc2626';
            }

            if(strtolower($item->status)=='pending'){
                $warna='#fef3c7';
                $teks='#b45309';
            }
        @endphp

        <span class="status-badge"
              style="background:{{ $warna }};color:{{ $teks }};">
            {{ ucfirst($item->status) }}
        </span>

    </div>

</div>

@empty

<div class="empty-mobile">
    Tidak Ada Data
</div>

@endforelse

</div>

</div> {{-- desktop-table --}}

@endif

@endsection
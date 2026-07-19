@extends('auth.layouts.operator')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/operator/surat-keluar.css') }}">
@endpush

@section('content')

<div class="page-header">
    <h1>Surat Keluar</h1>
    <p>Kelola seluruh surat keluar.</p>
</div>

<div class="stat-grid">

    <div class="stat-card warning">
        <h3>{{ $diajukan }}</h3>
        <p>Diajukan</p>
    </div>

    <div class="stat-card success">
        <h3>{{ $disetujui }}</h3>
        <p>Disetujui</p>
    </div>

    <div class="stat-card danger">
        <h3>{{ $ditolak }}</h3>
        <p>Ditolak</p>
    </div>

</div>

@if(session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif

<div class="desktop-table">

<div class="table-card">

    <div class="table-header">

        <h3>Daftar Surat Keluar</h3>

        <input
            type="text"
            id="searchInput"
            class="search-box"
            placeholder="Cari surat...">

    </div>

    <table class="surat-table" id="suratTable">

        <thead>
<tr>
    <th>No</th>
    <th>No Surat</th>
    <th>Jenis Surat</th>
    <th>Tujuan</th>
    <th>Tanggal</th>
    <th>File</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

@forelse($surat as $item)

<tr>

    <td>
        {{ ($surat->currentPage()-1) * $surat->perPage() + $loop->iteration }}
    </td>

    <td>{{ $item->no_surat }}</td>

    <td>

        {{ $item->jenis_surat }}

       @if($item->status == 'diajukan')
    <span class="badge-baru">
        BARU
    </span>
@endif

    </td>

    <td>{{ $item->tujuan }}</td>

    <td>
        {{ \Carbon\Carbon::parse($item->tgl_surat)->format('d-m-Y') }}
    </td>

    <td>

        @if($item->file)

            <a href="{{ asset('uploads/surat_keluar/'.$item->file) }}"
               target="_blank"
               class="btn-file">

                Lihat

            </a>

        @else

            -

        @endif

    </td>

    <td>

@if($item->status == 'diajukan')

    <span class="badge-menunggu">
        Diajukan
    </span>

@elseif($item->status == 'diproses')

    <span class="badge-proses">
        Diproses
    </span>

@elseif($item->status == 'disetujui')

    <span class="badge-setuju">
        Disetujui
    </span>

@elseif($item->status == 'ditolak')

    <span class="badge-tolak">
        Ditolak
    </span>

@endif

</td>

</tr>

@empty

<tr>
    <td colspan="7" align="center">
        Belum ada data surat keluar
    </td>
</tr>

@endforelse

</tbody>

    </table>

    @if ($surat->hasPages())

    <div class="custom-pagination">

        @if (!$surat->onFirstPage())

        <a href="{{ $surat->previousPageUrl() }}"
           class="page-btn">
            <i class="bi bi-chevron-left"></i>
        </a>

        @endif

        <span class="page-info">
            Halaman {{ $surat->currentPage() }}
            dari
            {{ $surat->lastPage() }}
        </span>

        @if ($surat->hasMorePages())

        <a href="{{ $surat->nextPageUrl() }}"
           class="page-btn">
            <i class="bi bi-chevron-right"></i>
        </a>

        @endif

    </div>

    @endif

</div> {{-- table-card --}}
</div> {{-- desktop-table --}}

<div class="mobile-card-list">

@forelse($surat as $item)

<div class="mobile-card">

    <div class="mobile-title">
        {{ $item->no_surat }}
    </div>

    <div class="mobile-item">
        <strong>Jenis</strong>
        <span>
            {{ $item->jenis_surat }}

            @if($item->status=='diajukan')
                <span class="badge-baru">BARU</span>
            @endif
        </span>
    </div>

    <div class="mobile-item">
        <strong>Tujuan</strong>
        <span>{{ $item->tujuan }}</span>
    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>{{ \Carbon\Carbon::parse($item->tgl_surat)->format('d-m-Y') }}</span>
    </div>

    <div class="mobile-item">

        <strong>Status</strong>

        @if($item->status=='diajukan')
            <span class="badge-menunggu">Diajukan</span>
        @elseif($item->status=='diproses')
            <span class="badge-proses">Diproses</span>
        @elseif($item->status=='disetujui')
            <span class="badge-setuju">Disetujui</span>
        @else
            <span class="badge-tolak">Ditolak</span>
        @endif

    </div>

    <div class="mobile-action">

        @if($item->file)

        <a href="{{ asset('uploads/surat_keluar/'.$item->file) }}"
           target="_blank"
           class="btn-file">
            File
        </a>

        @endif

    </div>

</div>

@empty

<div class="alert-success">
    Belum ada data surat keluar
</div>

@endforelse

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/operator/surat-keluar.js') }}"></script>
@endpush

<style>

.badge-menunggu{
    background:#fef3c7;
    color:#d97706;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.badge-proses{
    background:#dbeafe;
    color:#2563eb;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.badge-setuju{
    background:#dcfce7;
    color:#16a34a;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.badge-tolak{
    background:#fee2e2;
    color:#dc2626;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.table-responsive{
    overflow-x:auto;
}

.desktop-table{
    display:block;
}

.mobile-card-list{
    display:none;
}

.mobile-card{
    background:#fff;
    border-radius:18px;
    padding:18px;
    margin-bottom:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.mobile-title{
    font-size:18px;
    font-weight:700;
    color:#2c2c88;
    margin-bottom:15px;
    word-break:break-word;
}

.mobile-item{
    display:flex;
    justify-content:space-between;
    gap:12px;
    margin-bottom:12px;
}

.mobile-item strong{
    color:#555;
    flex:1;
}

.mobile-item span{
    flex:1;
    text-align:right;
    word-break:break-word;
}

.mobile-action{
    display:flex;
    gap:10px;
    margin-top:15px;
}

@media(max-width:768px){

    .desktop-table{
        display:none;
    }

    .mobile-card-list{
        display:block;
    }

    .table-header{
        flex-direction:column;
        gap:15px;
        align-items:stretch;
    }

    .search-box{
        width:100%;
    }

    .page-header h1{
        font-size:24px;
    }

    .page-header p{
        font-size:14px;
    }

}

</style>
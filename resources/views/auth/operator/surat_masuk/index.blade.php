@extends('auth.layouts.operator')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/operator/surat-masuk.css') }}">
@endpush

@section('content')

<div class="page-header">
    <h1>Surat Masuk</h1>
    <p>Kelola surat yang diajukan oleh pemohon.</p>
</div>

<div class="stat-grid">

    <div class="stat-card baru">
        <h3>{{ $suratBaru }}</h3>
        <p>Menunggu</p>
    </div>

    <div class="stat-card proses">
        <h3>{{ $diproses }}</h3>
        <p>Diproses</p>
    </div>

    <div class="stat-card selesai">
        <h3>{{ $disetujui }}</h3>
        <p>Disetujui</p>
    </div>

    <div class="stat-card ditolak">
        <h3>{{ $ditolak }}</h3>
        <p>Ditolak</p>
    </div>

</div>

@if(session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="desktop-table">
<div class="table-card">

    <div class="table-header">

    <h3>Daftar Surat Masuk</h3>

    <div class="header-action">

        <input
            type="text"
            id="searchInput"
            placeholder="Cari surat..."
            class="search-box">

        <a href="{{ route('operator.surat-masuk.create') }}"
           class="btn-tambah">
            <i class="bi bi-plus-circle"></i>
            Tambah Surat
        </a>

    </div>

</div>

    <div class="table-responsive">

        <table class="surat-table" id="suratTable">

            <thead>
                <tr>
                    <th>No</th>
                    <th>No Surat</th>
                    <th>Asal Surat</th>
                    <th>Tanggal</th>
                    <th>File</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($surat as $item)

<tr class="{{ $item->status == 'menunggu' ? 'row-baru' : '' }}">

<td>{{ $loop->iteration }}</td>

<td>{{ $item->no_surat }}</td>

<td>
    {{ $item->asal_surat }}

    @if($item->status == 'menunggu')
        <span class="badge-baru">
            BARU
        </span>
    @endif

    @if(strtolower($item->sifat) == 'rahasia')
        <span class="badge-sifat rahasia">
            RAHASIA
        </span>

    @elseif(strtolower($item->sifat) == 'penting')
        <span class="badge-sifat penting">
            PENTING
        </span>

    @else
        <span class="badge-sifat biasa">
            BIASA
        </span>
    @endif

</td>

<td>
    {{ \Carbon\Carbon::parse($item->tgl_surat)->format('d-m-Y') }}
</td>

<td>
    @if($item->file)

    @if(strtolower($item->sifat) == 'rahasia')

        <span class="btn-file-disabled">
            🔒 Rahasia
        </span>

    @else

        <a href="{{ route('surat-masuk.file', $item->id_surat_masuk) }}"
           target="_blank"
           class="btn-file">
            Lihat
        </a>

    @endif

@else

    -

@endif
</td>

<td>

    @if($item->status == 'menunggu')

        <span class="badge-menunggu">
            Menunggu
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
<td>

    <div class="aksi-group">

        <a href="{{ route('operator.disposisi.create',$item->id_surat_masuk) }}"
           class="btn-disposisi"
           title="Disposisi">
            <i class="bi bi-send-fill"></i>
        </a>

    </div>

</td>

</tr>

@empty

<tr>
    <td colspan="7" align="center">
        Belum ada data surat masuk
    </td>
</tr>

@endforelse


            </tbody>

        </table>

    </div>

    @if ($surat->hasPages())

<div class="custom-pagination">

    @if (!$surat->onFirstPage())

        <a href="{{ $surat->appends(request()->query())->previousPageUrl() }}"
           class="page-btn">
            <i class="bi bi-chevron-left"></i>
        </a>

    @endif

    <span class="page-info">
        Halaman {{ $surat->currentPage() }}
        dari {{ $surat->lastPage() }}
    </span>

    @if ($surat->hasMorePages())

        <a href="{{ $surat->appends(request()->query())->nextPageUrl() }}"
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
        <strong>Asal Surat</strong>

        <span>
            {{ $item->asal_surat }}

            @if(strtolower($item->sifat)=='rahasia')
                <span class="badge-sifat rahasia">RAHASIA</span>
            @elseif(strtolower($item->sifat)=='penting')
                <span class="badge-sifat penting">PENTING</span>
            @else
                <span class="badge-sifat biasa">BIASA</span>
            @endif

        </span>
    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>{{ \Carbon\Carbon::parse($item->tgl_surat)->format('d-m-Y') }}</span>
    </div>

    <div class="mobile-item">

        <strong>Status</strong>

        @if($item->status=='menunggu')
            <span class="badge-menunggu">Menunggu</span>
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

            @if(strtolower($item->sifat)=='rahasia')

                <span class="btn-file-disabled">
                    🔒 Rahasia
                </span>

            @else

                <a href="{{ route('surat-masuk.file',$item->id_surat_masuk) }}"
                   target="_blank"
                   class="btn-file">

                    File

                </a>

            @endif

        @endif

        <a href="{{ route('operator.disposisi.create',$item->id_surat_masuk) }}"
           class="btn-disposisi">

            <i class="bi bi-send-fill"></i>

        </a>

    </div>

</div>

@empty

<div class="alert-danger">
    Belum ada data surat masuk
</div>

@endforelse

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/operator/surat-masuk.js') }}"></script>
@endpush

<style>
.badge-sifat{
    display:inline-block;
    padding:4px 8px;
    border-radius:20px;
    font-size:11px;
    font-weight:600;
    margin-left:4px;
}

.badge-sifat.rahasia{
    background:#fee2e2;
    color:#dc2626;
}

.badge-sifat.penting{
    background:#fef3c7;
    color:#d97706;
}

.badge-sifat.biasa{
    background:#dcfce7;
    color:#16a34a;
}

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

.alert-danger{
    background:#fee2e2;
    color:#b91c1c;
    border:1px solid #fecaca;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
}
.btn-file-disabled{
    display:inline-block;
    padding:6px 12px;
    background:#e5e7eb;
    color:#6b7280;
    border-radius:6px;
    font-size:13px;
    font-weight:600;
    cursor:not-allowed;
}

.table-responsive{
    overflow-x:auto;
}

.desktop-table{
    display:block;
}

.header-action{
    display:flex;
    align-items:center;
    gap:12px;
}

.btn-tambah{
    background:#16a34a;
    color:#fff;
    padding:10px 18px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.btn-tambah:hover{
    background:#15803d;
    color:#fff;
}

.search-box{
    width:250px;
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
    color:#2d2c8d;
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
        align-items:stretch;
        gap:15px;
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

    .table-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

}

</style>
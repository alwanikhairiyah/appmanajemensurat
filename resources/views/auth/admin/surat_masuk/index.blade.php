@extends('auth.layouts.admin')

@section('content')

<div class="page-header">
    <h1>Surat Masuk</h1>
    <p>Kelola surat yang diajukan oleh pemohon.</p>
</div>

<div class="stat-grid">

    <div class="stat-card baru">
        <h3>{{ $suratBaru }}</h3>
        <p>Surat Baru</p>
    </div>

    <div class="stat-card proses">
        <h3>{{ $diproses }}</h3>
        <p>Diproses</p>
    </div>

    <div class="stat-card disetujui">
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

        <a href="{{ route('admin.surat-masuk.create') }}"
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
        <span class="badge-baru">BARU</span>
    @endif

    @if($item->sifat)
        <span class="badge-sifat
            {{ strtolower(trim($item->sifat)) == 'rahasia' ? 'rahasia' : '' }}
            {{ strtolower(trim($item->sifat)) == 'penting' ? 'penting' : '' }}
            {{ strtolower(trim($item->sifat)) == 'biasa' ? 'biasa' : '' }}">
            {{ strtoupper($item->sifat) }}
        </span>
    @endif

</td> <!-- WAJIB DITUTUP -->

<td>
    {{ \Carbon\Carbon::parse($item->tgl_surat)->format('d-m-Y') }}
</td>

<td>
    @if($item->file)

        @if(strtoupper($item->sifat) == 'RAHASIA')

            <button class="btn-file" disabled
                    style="background:#6c757d; cursor:not-allowed; opacity:0.7;">
                🔒 Rahasia
            </button>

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

    <form action="{{ route('admin.surat-masuk.status',$item->id_surat_masuk) }}"
          method="POST">

        @csrf
        @method('PUT')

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

    </form>

</td>

<td>

    <div class="aksi-group">

    <a href="{{ route('admin.disposisi.create',$item->id_surat_masuk) }}"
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

    </div>

    <div class="mobile-card-list">

@forelse($surat as $item)

<div class="mobile-card">

    <div class="mobile-title">
        {{ $item->no_surat }}

        @if($item->status=='menunggu')
            <span class="badge-baru">BARU</span>
        @endif

    </div>

    <div class="mobile-item">
        <strong>Asal Surat</strong>

        <span>
            {{ $item->asal_surat }}

            @if($item->sifat)

                <span class="badge-sifat
                {{ strtolower(trim($item->sifat))=='rahasia'?'rahasia':'' }}
                {{ strtolower(trim($item->sifat))=='penting'?'penting':'' }}
                {{ strtolower(trim($item->sifat))=='biasa'?'biasa':'' }}">

                    {{ strtoupper($item->sifat) }}

                </span>

            @endif

        </span>

    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>{{ \Carbon\Carbon::parse($item->tgl_surat)->format('d-m-Y') }}</span>
    </div>

   <div class="mobile-item">

    <strong>Status</strong>

    <span>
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
    </span>

</div>

    <div class="mobile-action">

    @if($item->file)

    @if(strtoupper($item->sifat) == 'RAHASIA')

        <button class="btn btn-secondary btn-sm" disabled
                style="cursor:not-allowed;">
            <i class="bi bi-lock-fill"></i> Rahasia
        </button>

    @else

        <a href="{{ route('surat-masuk.file', $item->id_surat_masuk) }}"
           class="btn btn-success btn-sm">
            <i class="bi bi-eye-fill"></i> Lihat
        </a>

    @endif

@endif

</div>

        <a href="{{ route('admin.disposisi.create',$item->id_surat_masuk) }}"
           class="btn-disposisi">

            <i class="bi bi-send-fill"></i>

        </a>

    </div>

</div>

@empty

<div class="empty-state">

    <i class="bi bi-inbox"></i>

    <h3>Belum ada data surat masuk</h3>

</div>

@endforelse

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

</div>

<style>

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    font-size:30px;
    font-weight:700;
}

.page-header p{
    color:#777;
}

.stat-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    margin-bottom:25px;
}

.stat-card{
    color:#fff;
    border-radius:18px;
    padding:20px;
}

.stat-card h3{
    margin:0;
    font-size:28px;
}

.stat-card p{
    margin-top:8px;
}

.baru{
    background:#ef4444;
}

.proses{
    background:#3b82f6;
}

.stat-card.disetujui{
    background:#22c55e;
    color:#fff;
}

.stat-card.ditolak{
    background:#ef4444;
    color:#fff;
}

.table-card{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.table-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.search-box{
    width:280px;
    padding:10px 15px;
    border-radius:12px;
    border:1px solid #ddd;
}

.surat-table{
    width:100%;
    border-collapse:collapse;
}

.surat-table th{
    background:#f5f7fa;
    padding:14px;
}

.surat-table td{
    padding:14px;
    border-bottom:1px solid #eee;
}

.row-baru{
    background:#fff8f8;
}

.badge-baru{
    background:#ef4444;
    color:white;
    font-size:10px;
    padding:4px 8px;
    border-radius:20px;
    margin-left:8px;
}

.status-select{
    padding:8px;
    border-radius:10px;
    border:1px solid #ddd;
}

.aksi-group{
    display:flex;
    justify-content:center;
    align-items:center;
}

.btn-disposisi{
    width:48px;
    height:48px;
    background:#4338ca;
    color:white;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    transition:.3s;
}

.btn-disposisi:hover{
    transform:translateY(-2px);
    color:white;
}

.btn-disposisi i{
    font-size:20px;
}

.surat-table td:last-child{
    text-align:center;
}

.btn-file{
    background:#10b981;
    color:white;
    padding:7px 12px;
    border-radius:8px;
    text-decoration:none;
}

.alert-success{
    background:#d1fae5;
    color:#065f46;
    padding:12px;
    border-radius:12px;
    margin-bottom:20px;
}

.pagination-box{
    margin-top:20px;
}

.custom-pagination{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
    margin-top:25px;
}

.page-btn{
    width:40px;
    height:40px;
    border-radius:10px;
    background:#1e3a8a;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    transition:.3s;
}

.page-btn:hover{
    transform:translateY(-2px);
    color:#fff;
}

.page-info{
    font-weight:600;
    color:#374151;
}

.badge-sifat{
    display:inline-block;
    padding:4px 8px;
    border-radius:20px;
    font-size:11px;
    font-weight:600;
    margin-left:5px;
}

.rahasia{
    background:#fee2e2;
    color:#dc2626;
}

.penting{
    background:#fef3c7;
    color:#d97706;
}

.biasa{
    background:#dcfce7;
    color:#16a34a;
}

/* ===========================
   STATUS BADGE
=========================== */

.badge-menunggu,
.badge-proses,
.badge-setuju,
.badge-tolak{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:110px;
    padding:8px 18px;
    border-radius:999px;
    font-size:14px;
    font-weight:600;
    text-align:center;
    white-space:nowrap;
}

/* Menunggu */
.badge-menunggu{
    background:#FEF3C7;
    color:#B45309;
}

/* Diproses */
.badge-proses{
    background:#DBEAFE;
    color:#2563EB;
}

/* Disetujui */
.badge-setuju{
    background:#DCFCE7;
    color:#15803D;
}

/* Ditolak */
.badge-tolak{
    background:#FEE2E2;
    color:#DC2626;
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

/* ================= MOBILE CARD ================= */

.mobile-card-list{
    display:none;
}

.mobile-card{

    background:#fff;
    border-radius:18px;
    padding:18px;
    margin-bottom:18px;
    box-shadow:0 10px 20px rgba(0,0,0,.08);

}

.mobile-title{

    font-size:18px;
    font-weight:700;
    color:#2c2c88;
    margin-bottom:15px;

}

.mobile-item{

    display:flex;
    flex-direction:column;
    gap:6px;
    margin-bottom:15px;

}

.mobile-item strong{

    color:#64748b;
    font-size:13px;

}

.mobile-action{

    display:flex;
    gap:10px;
    margin-top:15px;

}

.mobile-action a{

    flex:1;
    text-align:center;

}

 .badge-menunggu,
    .badge-proses,
    .badge-setuju,
    .badge-tolak{
        min-width:95px;
        padding:6px 14px;
        font-size:12px;
    }


@media(max-width:768px){

    .page-header h1{
        font-size:24px;
    }

    .page-header p{
        font-size:14px;
    }

    .stat-grid{
        grid-template-columns:1fr;
    }

    .table-header{

        flex-direction:column;
        align-items:stretch;
        gap:15px;

    }

    .search-box{

        width:100%;

    }

    .desktop-table{
        display:none;
    }

    .mobile-card-list{
        display:block;
    }

}

</style>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {

    let filter = this.value.toLowerCase();

    let rows = document.querySelectorAll('#suratTable tbody tr');

    rows.forEach(function(row) {

        let text = row.textContent.toLowerCase();

        if(text.includes(filter)){
            row.style.display = '';
        }else{
            row.style.display = 'none';
        }

    });

});
</script>

@endsection
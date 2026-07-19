@extends('auth.layouts.admin')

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

        <form action="{{ route('admin.surat-keluar.status',$item->id_surat_keluar) }}"
              method="POST">

            @csrf
            @method('PUT')

            <select name="status"
        class="status-select"
        onchange="this.form.submit()">

    <option value="diajukan"
        {{ $item->status=='diajukan'?'selected':'' }}>
        Diajukan
    </option>

    <option value="disetujui"
        {{ $item->status=='disetujui'?'selected':'' }}>
        Disetujui
    </option>

    <option value="ditolak"
        {{ $item->status=='ditolak'?'selected':'' }}>
        Ditolak
    </option>

</select>

        </form>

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

    </div>
</div>

<div class="mobile-card-list">

@forelse($surat as $item)

<div class="mobile-card">

    <div class="mobile-title">
        {{ $item->no_surat }}

        @if($item->status=='diajukan')
            <span class="badge-baru">BARU</span>
        @endif
    </div>

    <div class="mobile-item">
        <strong>Jenis Surat</strong>
        <span>{{ $item->jenis_surat }}</span>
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

        <form action="{{ route('admin.surat-keluar.status',$item->id_surat_keluar) }}"
              method="POST">

            @csrf
            @method('PUT')

            <select
                name="status"
                class="status-select"
                onchange="this.form.submit()">

                <option value="diajukan"
                    {{ $item->status=='diajukan'?'selected':'' }}>
                    Diajukan
                </option>

                <option value="disetujui"
                    {{ $item->status=='disetujui'?'selected':'' }}>
                    Disetujui
                </option>

                <option value="ditolak"
                    {{ $item->status=='ditolak'?'selected':'' }}>
                    Ditolak
                </option>

            </select>

        </form>

    </div>

    <div class="mobile-action">

        @if($item->file)

            <a href="{{ asset('uploads/surat_keluar/'.$item->file) }}"
               target="_blank"
               class="btn-file">

                File

            </a>

        @endif

        <a href="{{ route('disposisi-keluar.create',$item->id_surat_keluar) }}"
           class="btn-disposisi">

            <i class="bi bi-send-fill"></i>

        </a>

    </div>

</div>

@empty

<div class="empty-state">

    <i class="bi bi-inbox"></i>

    <h3>Belum ada data surat keluar</h3>

</div>

@endforelse

</div>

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

</div>

<script>

document.getElementById('searchInput')
.addEventListener('keyup', function(){

    let filter = this.value.toLowerCase();

    let rows = document.querySelectorAll(
        '#suratTable tbody tr'
    );

    rows.forEach(function(row){

        let text = row.textContent.toLowerCase();

        row.style.display =
            text.includes(filter)
            ? ''
            : 'none';

    });

});

</script>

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
    border-radius:20px;
    padding:22px;
    color:white;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.stat-card h3{
    margin:0;
    font-size:28px;
}

.stat-card p{
    margin-top:8px;
}

.baru{
    background:linear-gradient(135deg,#f59e0b,#f97316);
}

.proses{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.disposisi{
    background:linear-gradient(135deg,#8b5cf6,#7c3aed);
}

.selesai{
    background:linear-gradient(135deg,#10b981,#059669);
}

.ditolak{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.warning{
    background:linear-gradient(135deg,#f59e0b,#f97316);
}

.primary{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.success{
    background:linear-gradient(135deg,#10b981,#059669);
}

.danger{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.stat-card{
    border-radius:20px;
    padding:22px;
    color:white;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.stat-card h3{
    margin:0;
    font-size:32px;
    font-weight:700;
}

.stat-card p{
    margin-top:8px;
    font-size:14px;
    opacity:.9;
}

.stat-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:25px;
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
    gap:8px;
}

.btn-edit,
.btn-disposisi,
.btn-hapus{
    width:35px;
    height:35px;
    border-radius:10px;
    display:flex;
    justify-content:center;
    align-items:center;
    text-decoration:none;
    color:white;
}

.btn-edit{
    background:#f59e0b;
}

.btn-disposisi{
    background:#3b82f6;
}

.btn-hapus{
    background:#ef4444;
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

.desktop-table{
    display:block;
}

.mobile-card-list{
    display:none;
}

.mobile-card{
    background:#fff;
    border-radius:16px;
    padding:18px;
    margin-bottom:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.mobile-title{
    font-size:18px;
    font-weight:700;
    color:#2c2c88;
    margin-bottom:15px;
}

.mobile-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin-bottom:12px;
}

.mobile-item strong{
    color:#666;
    font-size:14px;
}

.mobile-item span{
    text-align:right;
}

.mobile-action{
    display:flex;
    justify-content:space-between;
    gap:10px;
    margin-top:15px;
}

.mobile-action .btn-file,
.mobile-action .btn-disposisi{
    flex:1;
    text-align:center;
}

@media(max-width:768px){

    .stat-grid{
        grid-template-columns:1fr;
    }

    .table-header{
        flex-direction:column;
        align-items:stretch;
        gap:12px;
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
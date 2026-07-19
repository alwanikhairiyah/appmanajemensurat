@extends('auth.layouts.admin')

@section('content')

<style>

:root{
    --primary:#4f46e5;
    --primary2:#6366f1;

    --success:#22c55e;
    --danger:#ef4444;
    --warning:#f59e0b;

    --dark:#0f172a;
    --muted:#64748b;

    --glass:rgba(255,255,255,.75);
}

body{
    background:
        radial-gradient(circle at top right,#6366f115,transparent 25%),
        radial-gradient(circle at bottom left,#22c55e15,transparent 25%),
        #f8fafc;
}

.card-row{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
    margin-bottom:30px;
}

.laporan-card{
    position:relative;
    overflow:hidden;

    text-decoration:none;
    color:white;

    min-height:190px;

    padding:30px;

    border-radius:30px;

    box-shadow:
        0 20px 40px rgba(0,0,0,.08);

    transition:.35s ease;
}

.laporan-card:hover{
    transform:translateY(-8px);
}

.laporan-card.active{
    box-shadow:
        0 0 0 4px rgba(255,255,255,.7),
        0 20px 40px rgba(0,0,0,.12);
}

.laporan-card::before{
    content:'';

    position:absolute;

    width:220px;
    height:220px;

    border-radius:50%;

    top:-100px;
    right:-80px;

    background:rgba(255,255,255,.12);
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
            #16a34a,
            #22c55e,
            #4ade80
        );
}

.laporan-card h3{
    position:relative;
    z-index:2;

    font-size:34px;
    font-weight:800;
    line-height:1.2;

    margin:0;
}

.laporan-card i{
    position:absolute;

    right:30px;
    bottom:25px;

    font-size:60px;

    opacity:.2;
}

.filter-box{
    background:var(--glass);

    backdrop-filter:blur(18px);

    border-radius:24px;

    padding:25px;

    border:1px solid rgba(255,255,255,.8);

    box-shadow:
        0 15px 35px rgba(0,0,0,.05);

    margin-bottom:25px;
}

.filter-row{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    align-items:end;
}

.form-control{
    min-width:200px;

    border:none;
    outline:none;

    padding:14px 16px;

    border-radius:14px;

    background:white;

    box-shadow:
        inset 0 0 0 1px #e5e7eb;
}

.form-control:focus{
    box-shadow:
        inset 0 0 0 2px var(--primary);
}

.btn-tampil,
.btn-cetak{
    border:none;
    cursor:pointer;

    padding:14px 22px;

    border-radius:14px;

    color:white;
    font-weight:600;

    transition:.3s;
}

.btn-tampil{
    background:
        linear-gradient(
            135deg,
            #22c55e,
            #16a34a
        );
}

.btn-cetak{
    background:
        linear-gradient(
            135deg,
            #8b5cf6,
            #6366f1
        );
}

.btn-cetak-pdf{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:12px 22px;
    background:linear-gradient(135deg,#dc2626,#ef4444);
    color:#fff;
    text-decoration:none;
    border-radius:12px;
    font-weight:600;
    box-shadow:0 8px 20px rgba(220,38,38,.25);
    transition:.3s;
}

.btn-cetak-pdf:hover{
    color:#fff;
    transform:translateY(-3px);
    box-shadow:0 12px 28px rgba(220,38,38,.35);
}

.btn-cetak-pdf i{
    font-size:18px;
}

.btn-tampil:hover,
.btn-cetak:hover{
    transform:translateY(-2px);
}

.table-box{
    background:var(--glass);

    backdrop-filter:blur(18px);

    border-radius:28px;

    padding:25px;

    border:1px solid rgba(255,255,255,.8);

    box-shadow:
        0 15px 35px rgba(0,0,0,.05);
}

.table-box h3{
    font-size:24px;
    font-weight:700;
    color:var(--dark);
}

.table{
    width:100%;
    border-collapse:collapse;
}

.table thead th{
    background:#0f172a;
    color:white;

    padding:16px;

    text-align:left;

    font-weight:600;
}

.table thead th:first-child{
    border-top-left-radius:12px;
}

.table thead th:last-child{
    border-top-right-radius:12px;
}

.table td{
    padding:16px;
    border-bottom:1px solid #edf2f7;
}

.table tbody tr{
    transition:.2s;
}

.table tbody tr:hover{
    background:#f8fafc;
}

.badge{
    padding:8px 14px;

    border-radius:999px;

    font-size:12px;
    font-weight:700;
}

.badge-success{
    background:#dcfce7;
    color:#15803d;
}

.badge-danger{
    background:#fee2e2;
    color:#b91c1c;
}

.badge-warning{
    background:#fef3c7;
    color:#92400e;
}

.custom-pagination{
    margin-top:30px;

    display:flex;
    justify-content:center;
    align-items:center;
    gap:18px;
}

.page-btn{
    width:46px;
    height:46px;

    border-radius:50%;

    text-decoration:none;

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;

    background:
        linear-gradient(
            135deg,
            var(--primary),
            var(--primary2)
        );

    transition:.3s;
}

.page-btn:hover{
    transform:translateY(-2px);
    color:white;
}

.page-info{
    padding:12px 18px;

    border-radius:14px;

    background:white;

    font-weight:600;

    color:var(--dark);

    box-shadow:
        0 5px 15px rgba(0,0,0,.05);
}

@media(max-width:768px){

    .laporan-card h3{
        font-size:28px;
    }

    .laporan-card{
        min-height:160px;
    }

    .table-box{
        overflow-x:auto;
    }
}

@media print{

    .card-row,
    .filter-box,
    .custom-pagination{
        display:none !important;
    }

    .table-box{
        box-shadow:none;
        border:none;
        background:white;
    }
}

/* ================= MOBILE ================= */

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
    color:#4f46e5;
    margin-bottom:15px;
    word-break:break-word;
}

.mobile-item{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:12px;
    margin-bottom:12px;
}

.mobile-item strong{
    color:#475569;
    min-width:95px;
}

.mobile-item span{
    text-align:right;
    word-break:break-word;
}

@media(max-width:768px){

    .desktop-table{
        display:none;
    }

    .mobile-card-list{
        display:block;
    }

    .filter-row{
        flex-direction:column;
        align-items:stretch;
    }

    .form-control,
    .btn-tampil,
    .btn-cetak{
        width:100%;
    }

    .card-row{
        grid-template-columns:1fr;
    }

    .page-header h1{
        font-size:28px;
    }

}

.form-group{
    display:flex;
    flex-direction:column;
    flex:1;
}

.form-group label{
    font-size:14px;
    font-weight:600;
    color:#374151;
    margin-bottom:8px;
}

.button-group{
    display:flex;
    gap:12px;
    align-items:flex-end;
}

@media(max-width:768px){

    .filter-row{
        display:flex;
        flex-direction:column;
        gap:18px;
    }

    .button-group{
        width:100%;
        flex-direction:column;
    }

    .btn-tampil,
    .btn-cetak{
        width:100%;
    }

    .btn-cetak-pdf{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:12px 22px;
    background:linear-gradient(135deg,#dc2626,#ef4444);
    color:#fff;
    text-decoration:none;
    border-radius:12px;
    font-weight:600;
    box-shadow:0 8px 20px rgba(220,38,38,.25);
    transition:.3s;
}

.btn-cetak-pdf:hover{
    color:#fff;
    transform:translateY(-3px);
    box-shadow:0 12px 28px rgba(220,38,38,.35);
}

.btn-cetak-pdf i{
    font-size:18px;
}

}

</style>


<div class="card-row">

    <a href="{{ route('laporan.index',['jenis'=>'masuk']) }}"
       class="laporan-card card-masuk {{ request('jenis','masuk') == 'masuk' ? 'active' : '' }}">

        <h3>
            SURAT<br>
            MASUK
        </h3>

        <i class="bi bi-envelope-fill"></i>

    </a>

    <a href="{{ route('laporan.index',['jenis'=>'keluar']) }}"
       class="laporan-card card-keluar {{ request('jenis') == 'keluar' ? 'active' : '' }}">

        <h3>
            SURAT<br>
            KELUAR
        </h3>

        <i class="bi bi-send-fill"></i>

    </a>

</div>

<div class="filter-box">

    <form method="GET">

        <input type="hidden"
               name="jenis"
               value="{{ request('jenis','masuk') }}">

        <div class="filter-row">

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

            <div class="button-group">

                <button type="submit"
                        class="btn-tampil">
                    Tampilkan
                </button>

                <a href="{{ route('laporan.cetak', request()->all()) }}"
   target="_blank"
   class="btn-cetak-pdf">

    <i class="bi bi-file-earmark-pdf-fill"></i>

    <span>Cetak Laporan</span>

</a>

            </div>

        </div>

    </form>

</div>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h3>
        @if(request('jenis') == 'keluar')
            📤 Laporan Surat Keluar
        @else
            📥 Laporan Surat Masuk
        @endif
    </h3>

    <span class="badge badge-success">
        Total: {{ $laporan->total() }} Data
    </span>
</div>

   <div class="desktop-table">

<table class="table">

        @if(request('jenis') == 'keluar')

            <thead>
                <tr>
                    <th>No Surat</th>
                    <th>Tujuan</th>
                    <th>Tanggal Surat</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            @forelse($laporan as $item)

                <tr>

                    <td>{{ $item->no_surat }}</td>

                    <td>{{ $item->tujuan }}</td>

                    <td>{{ $item->tgl_surat }}</td>

                    <td>

                        @if($item->status == 'disetujui')
                            <span class="badge badge-success">
                                Disetujui
                            </span>

                        @elseif($item->status == 'ditolak')
                            <span class="badge badge-danger">
                                Ditolak
                            </span>

                        @else
                            <span class="badge badge-warning">
                                Diajukan
                            </span>
                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4" align="center">
                        Tidak ada data
                    </td>
                </tr>

            @endforelse

            </tbody>

        @else

            <thead>
                <tr>
                    <th>No Surat</th>
                    <th>Asal Surat</th>
                    <th>Tanggal Diterima</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            @forelse($laporan as $item)

                <tr>

                    <td>{{ $item->no_surat }}</td>

                    <td>{{ $item->asal_surat }}</td>

                    <td>{{ $item->tgl_diterima }}</td>

                    <td>

                        @if($item->status == 'disetujui')
                            <span class="badge badge-success">
                                Disetujui
                            </span>

                        @elseif($item->status == 'ditolak')
                            <span class="badge badge-danger">
                                Ditolak
                            </span>

                        @else
                            <span class="badge badge-warning">
                                Menunggu
                            </span>
                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4" align="center">
                        Tidak ada data
                    </td>
                </tr>

            @endforelse

            </tbody>

        @endif

    </table>

    </div>

    <div class="mobile-card-list">

@if(request('jenis') == 'keluar')

    @forelse($laporan as $item)

    <div class="mobile-card">

        <div class="mobile-title">
            {{ $item->no_surat }}
        </div>

        <div class="mobile-item">
            <strong>Tujuan</strong>
            <span>{{ $item->tujuan }}</span>
        </div>

        <div class="mobile-item">
            <strong>Tanggal</strong>
            <span>{{ $item->tgl_surat }}</span>
        </div>

        <div class="mobile-item">
            <strong>Status</strong>

            @if($item->status=='disetujui')
                <span class="badge badge-success">Disetujui</span>
            @elseif($item->status=='ditolak')
                <span class="badge badge-danger">Ditolak</span>
            @else
                <span class="badge badge-warning">Diajukan</span>
            @endif

        </div>

    </div>

    @empty

    <div class="mobile-card">
        Tidak ada data
    </div>

    @endforelse

@else

    @forelse($laporan as $item)

    <div class="mobile-card">

        <div class="mobile-title">
            {{ $item->no_surat }}
        </div>

        <div class="mobile-item">
            <strong>Asal Surat</strong>
            <span>{{ $item->asal_surat }}</span>
        </div>

        <div class="mobile-item">
            <strong>Tanggal</strong>
            <span>{{ $item->tgl_diterima }}</span>
        </div>

        <div class="mobile-item">
            <strong>Status</strong>

            @if($item->status=='disetujui')
                <span class="badge badge-success">Disetujui</span>
            @elseif($item->status=='ditolak')
                <span class="badge badge-danger">Ditolak</span>
            @else
                <span class="badge badge-warning">Menunggu</span>
            @endif

        </div>

    </div>

    @empty

    <div class="mobile-card">
        Tidak ada data
    </div>

    @endforelse

@endif

</div>

    @if ($laporan->hasPages())

<div class="custom-pagination">

    @if (!$laporan->onFirstPage())

        <a href="{{ $laporan->appends(request()->query())->previousPageUrl() }}"
           class="page-btn">
            <i class="bi bi-chevron-left"></i>
        </a>

    @endif

    <span class="page-info">
        Halaman {{ $laporan->currentPage() }}
        dari
        {{ $laporan->lastPage() }}
    </span>

    @if ($laporan->hasMorePages())

        <a href="{{ $laporan->appends(request()->query())->nextPageUrl() }}"
           class="page-btn">
            <i class="bi bi-chevron-right"></i>
        </a>

    @endif

</div>

@endif

</div>

@endsection
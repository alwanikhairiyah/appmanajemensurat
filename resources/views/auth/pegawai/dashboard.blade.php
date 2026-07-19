@extends('auth.layouts.pegawai')

@section('content')

<div class="dashboard-header">
    <h1>Dashboard Pegawai</h1>
    <p>Pantau seluruh pengajuan surat keluar Anda.</p>
</div>

<div class="stats-grid">

<div class="stat-card total">
    <i class="bi bi-file-earmark-text-fill"></i>
    <div>
        <h2>{{ $surat->count() }}</h2>
        <p>Total Surat</p>
    </div>
</div>

<div class="stat-card diajukan">
    <i class="bi bi-clock-history"></i>
    <div>
        <h2>{{ $surat->where('status','diajukan')->count() }}</h2>
        <p>Diajukan</p>
    </div>
</div>

<div class="stat-card disetujui">
    <i class="bi bi-check-circle-fill"></i>
    <div>
        <h2>{{ $surat->where('status','disetujui')->count() }}</h2>
        <p>Disetujui</p>
    </div>
</div>

<div class="stat-card ditolak">
    <i class="bi bi-x-circle-fill"></i>
    <div>
        <h2>{{ $surat->where('status','ditolak')->count() }}</h2>
        <p>Ditolak</p>
    </div>
</div>


</div>

<div class="desktop-table">

<div class="table-card">

<table class="surat-table">

    <thead>
    <tr>
        <th>No Surat</th>
        <th>Tanggal Surat</th>
        <th>Jenis Surat</th>
        <th>Status</th>
        <th>File</th>
    </tr>
</thead>

    <tbody>

    @forelse($surat as $s)

        <tr>

            <td>
                <strong>{{ $s->no_surat }}</strong>
            </td>

            <td>{{ date('d-m-Y', strtotime($s->tgl_surat)) }}</td>

            <td>{{ $s->jenis_surat }}</td>

            <td>

                @if($s->status == 'diajukan')
                    <span class="badge badge-warning">
                        Diajukan
                    </span>

                @elseif($s->status == 'disetujui')
                    <span class="badge badge-success">
                        Disetujui
                    </span>

                @elseif($s->status == 'ditolak')
                    <span class="badge badge-danger">
                        Ditolak
                    </span>
                @endif

            </td>
<td>

    @if($s->file)

        <a href="{{ route('surat.pdf', $s->id_surat_keluar) }}"
   target="_blank"
   class="btn-file">

            <i class="bi bi-file-earmark-pdf-fill"></i>
            Lihat

        </a>

    @else

        -

    @endif

</td>
        </tr>

    @empty

        <tr>
            <td colspan="5">

                <div class="empty-state">

                    <i class="bi bi-inbox"></i>

                    <h3>Belum Ada Surat</h3>

                    <p>
                        Anda belum mengajukan surat keluar.
                    </p>

                </div>

            </td>
        </tr>

    @endforelse

    </tbody>

</table>

</div>

</div> 

<div class="mobile-card-list">

@forelse($surat as $s)

<div class="mobile-card">

    <div class="mobile-title">
        {{ $s->no_surat }}
    </div>

    <div class="mobile-item">
        <strong>Tujuan</strong>
        <span>{{ $s->tujuan }}</span>
    </div>

    <div class="mobile-item">
    <strong>Tanggal Surat</strong>
    <span>{{ \Carbon\Carbon::parse($s->tgl_surat)->format('d-m-Y') }}</span>
</div>

    <div class="mobile-item">

        <strong>Status</strong>

        @if($s->status=='diajukan')

            <span class="badge badge-warning">
                Diajukan
            </span>

        @elseif($s->status=='disetujui')

            <span class="badge badge-success">
                Disetujui
            </span>

        @else

            <span class="badge badge-danger">
                Ditolak
            </span>

        @endif

    </div>

    <div class="mobile-item">

        <strong>File</strong>

        @if($s->file)

            <a href="{{ route('surat.pdf',$s->id_surat_keluar) }}"
               target="_blank"
               class="btn-file">

                Lihat PDF

            </a>

        @else

            -

        @endif

    </div>

</div>

@empty

<div class="empty-state">

    <i class="bi bi-inbox"></i>

    <h3>Belum Ada Surat</h3>

    <p>Anda belum mengajukan surat keluar.</p>

</div>

@endforelse

</div>

<div class="d-flex justify-content-center mt-4">
    {{ $surat->links() }}
</div>

</div>

<style>

.dashboard-header{
    margin-bottom:25px;
}

.dashboard-header h1{
    font-size:30px;
    color:#1f2937;
    margin-bottom:5px;
}

.dashboard-header p{
    color:#6b7280;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.stat-card{
    background:white;
    padding:25px;
    border-radius:20px;
    display:flex;
    align-items:center;
    gap:18px;
    box-shadow:0 8px 25px rgba(0,0,0,.06);
}

.stat-card i{
    font-size:35px;
    color:white;
}

.stat-card h2{
    margin:0;
    font-size:28px;
}

.stat-card p{
    margin:0;
    color:#6b7280;
}

.total{
    background:linear-gradient(135deg,#4f46e5,#6366f1);
    color:white;
}

.diajukan{
    background:linear-gradient(135deg,#f59e0b,#fbbf24);
    color:white;
}

.disetujui{
    background:linear-gradient(135deg,#10b981,#34d399);
    color:white;
}

.ditolak{
    background:linear-gradient(135deg,#ef4444,#f87171);
    color:white;
}

.total p,
.diajukan p,
.disetujui p,
.ditolak p{
    color:white;
}

.table-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,.06);
}

.surat-table{
    width:100%;
    border-collapse:collapse;
}

.surat-table thead{
    background:#f8fafc;
}

.surat-table th{
    padding:18px;
    text-align:left;
    color:#475569;
}

.surat-table td{
    padding:18px;
    border-top:1px solid #eef2f7;
}

.surat-table tr:hover{
    background:#f8fafc;
}

.badge{
    padding:8px 14px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
}

.badge-warning{
    background:#fff7e6;
    color:#d97706;
}

.badge-success{
    background:#dcfce7;
    color:#16a34a;
}

.badge-danger{
    background:#fee2e2;
    color:#dc2626;
}

.empty-state{
    padding:60px;
    text-align:center;
}

.empty-state i{
    font-size:60px;
    color:#2c2c88;
}

.empty-state h3{
    margin-top:15px;
    color:#1f2937;
}

.empty-state p{
    color:#6b7280;
}

.btn-file{
    display:inline-block;
    padding:6px 12px;
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    font-size:13px;
    font-weight:600;
}

.btn-file:hover{
    background:#1d4ed8;
    color:#fff;
}

/* ===========================
DESKTOP & MOBILE
=========================== */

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
    margin-bottom:12px;
    gap:10px;
}

.mobile-item strong{
    color:#555;
    font-size:14px;
}

.mobile-item span{
    text-align:right;
}

@media(max-width:768px){

    .stats-grid{
        grid-template-columns:1fr;
    }

    .stat-card{
        padding:18px;
    }

    .dashboard-header h1{
        font-size:24px;
    }

    .dashboard-header p{
        font-size:14px;
    }

    .desktop-table{
        display:none;
    }

    .mobile-card-list{
        display:block;
    }

    .btn-file{
        padding:8px 14px;
        font-size:12px;
    }

}

</style>

@endsection

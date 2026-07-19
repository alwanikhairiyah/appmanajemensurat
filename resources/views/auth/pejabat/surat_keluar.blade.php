@extends('auth.layouts.pejabat')

@section('content')

<div class="page-header">
    <h1>📤 Surat Keluar</h1>
    <p>Daftar surat keluar yang menunggu validasi pejabat.</p>
</div>

@if(session('success'))

<div class="alert-success">
    <i class="bi bi-check-circle-fill"></i>
    {{ session('success') }}
</div>
@endif

<div class="desktop-table">

<div class="table-card">

<div class="table-header">

    <h3>Daftar Surat Keluar</h3>

    <input type="text"
           id="searchInput"
           class="search-box"
           placeholder="Cari surat...">

</div>

<div class="table-responsive">

    <table class="surat-table" id="suratTable">

        <thead>
            <tr>
                <th>No</th>
                <th>No Surat</th>
                <th>Tujuan</th>
                <th>Tanggal</th>
                <th>File</th>
                <th>Status</th>
                <th width="120">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($surat as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                <strong>
                    {{ $item->suratKeluar->no_surat ?? '-' }}
                </strong>
            </td>

            <td>
                {{ $item->suratKeluar->tujuan ?? '-' }}
            </td>

            <td>
                {{ \Carbon\Carbon::parse($item->tanggal_disposisi)->format('d-m-Y') }}
            </td>

            <td>

                @if($item->suratKeluar && $item->suratKeluar->file)

               <a href="{{ route('surat.pdf', $item->suratKeluar->id_surat_keluar) }}"
   target="_blank"
   class="btn-file">

                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    Lihat

                </a>

                @else

                -

                @endif

            </td>

            <td>

                @if($item->status == 'diajukan')

                    <span class="badge-menunggu">
                        Menunggu
                    </span>

                @elseif($item->status == 'disetujui')

                    <span class="badge-setuju">
                        Disetujui
                    </span>

                @else

                    <span class="badge-tolak">
                        Ditolak
                    </span>

                @endif

            </td>

            <td>

                @if($item->status == 'diajukan')

                <div class="aksi-group">

                    <a href="{{ route('pejabat.suratkeluar.setuju',$item->id_disposisi_keluar) }}"
                       class="btn-setuju"
                       onclick="return confirm('Setujui surat ini?')">

                        <i class="bi bi-check-lg"></i>

                    </a>

                    <a href="{{ route('pejabat.suratkeluar.tolak',$item->id_disposisi_keluar) }}"
                       class="btn-tolak"
                       onclick="return confirm('Tolak surat ini?')">

                        <i class="bi bi-x-lg"></i>

                    </a>

                </div> {{-- table-responsive --}}

</div> {{-- table-card --}}

                @else

                -

                @endif

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="7" align="center">
                Belum ada surat keluar
            </td>
        </tr>

        @endforelse

                </tbody>

    </table>

</div> {{-- table-responsive --}}

</div> {{-- table-card --}}

</div> {{-- desktop-table --}}

<div class="mobile-card-list">

@forelse($surat as $item)

<div class="mobile-card">

    <div class="mobile-title">
        {{ $item->suratKeluar->no_surat ?? '-' }}
    </div>

    <div class="mobile-item">
        <strong>Tujuan</strong>
        <span>{{ $item->suratKeluar->tujuan ?? '-' }}</span>
    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>{{ \Carbon\Carbon::parse($item->tanggal_disposisi)->format('d-m-Y') }}</span>
    </div>

    <div class="mobile-item">

        <strong>Status</strong>

        @if($item->status=='diajukan')
            <span class="badge-menunggu">Menunggu</span>
        @elseif($item->status=='disetujui')
            <span class="badge-setuju">Disetujui</span>
        @else
            <span class="badge-tolak">Ditolak</span>
        @endif

    </div>

    <div class="mobile-action">

        @if($item->suratKeluar && $item->suratKeluar->file)

        <a href="{{ route('surat.pdf',$item->suratKeluar->id_surat_keluar) }}"
           target="_blank"
           class="btn-file">

            File

        </a>

        @endif

        @if($item->status=='diajukan')

        <a href="{{ route('pejabat.suratkeluar.setuju',$item->id_disposisi_keluar) }}"
           class="btn-setuju">

            <i class="bi bi-check-lg"></i>

        </a>

        <a href="{{ route('pejabat.suratkeluar.tolak',$item->id_disposisi_keluar) }}"
           class="btn-tolak">

            <i class="bi bi-x-lg"></i>

        </a>

        @endif

    </div>

</div>

@empty

<div class="alert-success">
    Belum ada surat keluar
</div>

@endforelse

</div> {{-- mobile-card-list --}}

<style>

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    font-size:30px;
    font-weight:700;
    margin-bottom:5px;
}

.page-header p{
    color:#6b7280;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
    padding:14px 18px;
    border-radius:14px;
    margin-bottom:20px;
    font-weight:500;
}

.table-card{
    background:#fff;
    border-radius:24px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.table-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.search-box{
    width:280px;
    padding:11px 15px;
    border:1px solid #d1d5db;
    border-radius:12px;
}

.surat-table{
    width:100%;
    border-collapse:collapse;
}

.surat-table th{
    background:#f8fafc;
    color:#475569;
    padding:15px;
    font-weight:600;
}

.surat-table td{
    padding:15px;
    border-bottom:1px solid #e5e7eb;
}

.surat-table tr:hover{
    background:#f8fafc;
}

.btn-file{
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    padding:8px 14px;
    border-radius:10px;
    font-size:13px;
}

.badge-menunggu{
    background:#fef3c7;
    color:#92400e;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}

.badge-setuju{
    background:#dcfce7;
    color:#166534;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}

.badge-tolak{
    background:#fee2e2;
    color:#991b1b;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}

.aksi-group{
    display:flex;
    gap:8px;
}

.btn-setuju,
.btn-tolak{
    width:38px;
    height:38px;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    text-decoration:none;
}

.btn-setuju{
    background:#10b981;
}

.btn-tolak{
    background:#ef4444;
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

}

</style>

<script>

document.getElementById('searchInput').addEventListener('keyup', function() {

    let filter = this.value.toLowerCase();

    let rows = document.querySelectorAll('#suratTable tbody tr');

    rows.forEach(function(row) {

        let text = row.textContent.toLowerCase();

        row.style.display = text.includes(filter)
            ? ''
            : 'none';

    });

});

</script>

@endsection

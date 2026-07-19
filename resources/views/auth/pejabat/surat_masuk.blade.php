@extends('auth.layouts.pejabat')

@section('content')

<div class="page-header">
    <h1>📥 Surat Masuk</h1>
    <p>Daftar surat disposisi yang perlu ditindaklanjuti.</p>
</div>

@if(session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif

<div class="desktop-table">
<div class="table-card">

    <div class="table-header">

        <h3>Daftar Surat Disposisi</h3>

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
                    <th>Asal Surat</th>
                    <th>Sifat</th>
                    <th>Tanggal</th>
                    <th>File Surat</th>
                    <th>Status</th>
                    <th>Validasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($surat as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->suratMasuk->no_surat ?? '-' }}
                    </td>

                    <td>
                        {{ $item->suratMasuk->asal_surat ?? '-' }}
                    </td>

                    <td>
                        {{ ucfirst($item->sifat) }}
                    </td>

                    <td>
                        {{ $item->tanggal_disposisi }}
                    </td>

                    <td>

                        @if($item->suratMasuk && $item->suratMasuk->file)

                        <a href="{{ asset('uploads/surat_masuk/'.$item->suratMasuk->file) }}"
                           target="_blank"
                           class="btn-file">

                            <i class="bi bi-file-earmark-pdf"></i>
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

                        @elseif($item->status == 'ditolak')

                            <span class="badge-tolak">
                                Ditolak
                            </span>

                        @else

                            <span class="badge-proses">
                                Diproses
                            </span>

                        @endif

                    </td>

<td>

@if($item->validasi)

    @foreach(explode(',', $item->validasi) as $v)

        <span class="badge-validasi">
            {{ trim($v) }}
        </span>

    @endforeach

@else

    -

@endif

</td>
                    <td>



@php
    $jabatan = auth()->user()->jabatan->nama_jabatan;

    $boleh = false;

    if($jabatan == $item->tujuan_1 && $item->status_tujuan_1 == 'menunggu'){
        $boleh = true;
    }

    if($jabatan == $item->tujuan_2 && $item->status_tujuan_2 == 'menunggu'){
        $boleh = true;
    }

    if($jabatan == $item->tujuan_3 && $item->status_tujuan_3 == 'menunggu'){
        $boleh = true;
    }

    if($jabatan == $item->tujuan_4 && $item->status_tujuan_4 == 'menunggu'){
        $boleh = true;
    }
@endphp

@if($boleh)

<div class="aksi-group">

    <a href="{{ route('pejabat.disposisi.setuju',$item->id_disposisi_masuk) }}"
       class="btn-setuju"
       onclick="return confirm('Setujui surat ini?')">

        <i class="bi bi-check-lg"></i>

    </a>

    <a href="{{ route('pejabat.disposisi.tolak',$item->id_disposisi_masuk) }}"
       class="btn-tolak"
       onclick="return confirm('Tolak surat ini?')">

        <i class="bi bi-x-lg"></i>

    </a>

</div>

@else

<span class="badge-proses">
    Menunggu Pejabat Lain
</span>

@endif

</td>

                </tr>

                @empty

                <tr>
                    <td colspan="8" align="center">
                        Belum ada surat masuk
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

@php
    $jabatan = auth()->user()->jabatan->nama_jabatan;
    $boleh = false;

    if($jabatan == $item->tujuan_1 && $item->status_tujuan_1 == 'menunggu') $boleh = true;
    if($jabatan == $item->tujuan_2 && $item->status_tujuan_2 == 'menunggu') $boleh = true;
    if($jabatan == $item->tujuan_3 && $item->status_tujuan_3 == 'menunggu') $boleh = true;
    if($jabatan == $item->tujuan_4 && $item->status_tujuan_4 == 'menunggu') $boleh = true;
@endphp

<div class="mobile-card">

    <div class="mobile-title">
        {{ $item->suratMasuk->no_surat ?? '-' }}
    </div>

    <div class="mobile-item">
        <strong>Asal Surat</strong>
        <span>{{ $item->suratMasuk->asal_surat ?? '-' }}</span>
    </div>

    <div class="mobile-item">
        <strong>Sifat</strong>
        <span>{{ ucfirst($item->sifat) }}</span>
    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>{{ $item->tanggal_disposisi }}</span>
    </div>

    <div class="mobile-item">
        <strong>Status</strong>

        @if($item->status=='diajukan')
            <span class="badge-menunggu">Menunggu</span>
        @elseif($item->status=='disetujui')
            <span class="badge-setuju">Disetujui</span>
        @elseif($item->status=='ditolak')
            <span class="badge-tolak">Ditolak</span>
        @else
            <span class="badge-proses">Diproses</span>
        @endif

    </div>

    <div class="mobile-item">

        <strong>Validasi</strong>

        <span>

        @if($item->validasi)

            @foreach(explode(',', $item->validasi) as $v)

                <span class="badge-validasi">
                    {{ trim($v) }}
                </span>

            @endforeach

        @else

            -

        @endif

        </span>

    </div>

    <div class="mobile-action">

        @if($item->suratMasuk && $item->suratMasuk->file)

        <a href="{{ asset('uploads/surat_masuk/'.$item->suratMasuk->file) }}"
           target="_blank"
           class="btn-file">

            File

        </a>

        @endif

        @if($boleh)

        <a href="{{ route('pejabat.disposisi.setuju',$item->id_disposisi_masuk) }}"
           class="btn-setuju">

            <i class="bi bi-check-lg"></i>

        </a>

        <a href="{{ route('pejabat.disposisi.tolak',$item->id_disposisi_masuk) }}"
           class="btn-tolak">

            <i class="bi bi-x-lg"></i>

        </a>

        @else

        <span class="badge-proses">
            Menunggu
        </span>

        @endif

    </div>

</div>

@empty

<div class="alert-success">

Belum ada surat masuk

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
    padding:10px 15px;
    border-radius:12px;
    border:1px solid #ddd;
}

.surat-table{
    width:100%;
    border-collapse:collapse;
}

.surat-table th{
    background:#f8fafc;
    color:#475569;
    padding:15px;
    text-align:left;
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
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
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

.badge-proses{
    background:#dbeafe;
    color:#1d4ed8;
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
    justify-content:center;
    align-items:center;
    text-decoration:none;
    color:white;
}

.btn-setuju{
    background:#10b981;
}

.btn-tolak{
    background:#ef4444;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:12px;
    margin-bottom:20px;
}

.badge-validasi{
    display:inline-block;
    padding:4px 10px;
    background:#dcfce7;
    color:#166534;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    margin:2px;
}

.badge-validasi{
    display:inline-block;
    padding:4px 10px;
    border-radius:20px;
    background:#dcfce7;
    color:#166534;
    font-size:12px;
    font-weight:600;
    margin:2px;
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
    color:#2f2b8f;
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
    color:#555;
    min-width:90px;
}

.mobile-item span{
    text-align:right;
    word-break:break-word;
}

.mobile-action{
    display:flex;
    gap:10px;
    margin-top:15px;
    align-items:center;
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
@extends('auth.layouts.operator')

@section('content')

<div class="page-header">
    <h1>Disposisi Surat</h1>
    <p>Daftar disposisi surat masuk.</p>
</div>

<div class="desktop-table">

<div class="table-card">

<div class="table-responsive">

    <table class="surat-table">

        <thead>
            <tr>
                <th>No</th>
<th>No Surat</th>
<th>Asal Surat</th>
<th>Status</th>
<th>Validasi</th>
<th>Cetak</th>
            </tr>
        </thead>

        <tbody>

@forelse($disposisi as $item)

<tr>

    <td>{{ $loop->iteration }}</td>

    <td>
        {{ $item->suratMasuk->no_surat ?? '-' }}
    </td>

    <td>
        {{ $item->suratMasuk->asal_surat ?? '-' }}
    </td>

    <td>

        @if($item->status == 'disetujui')

            <span class="badge-setuju">
                Disetujui
            </span>

        @elseif($item->status == 'ditolak')

            <span class="badge-tolak">
                Ditolak
            </span>

        @elseif($item->status == 'diproses')

            <span class="badge-proses">
                Diproses
            </span>

        @else

            <span class="badge-menunggu">
                Diajukan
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

        @if($item->status == 'disetujui' || $item->status == 'ditolak')

            <a href="{{ route('disposisi.cetak',$item->id_disposisi_masuk) }}"
               target="_blank"
               class="btn-cetak">

                <i class="bi bi-printer-fill"></i>

            </a>

        @else

            <span class="badge-proses">
                Menunggu
            </span>

        @endif

    </td>

</tr>

@empty

<tr>
    <td colspan="6" align="center">
        Belum ada disposisi
    </td>
</tr>

@endforelse

</tbody>

    </table>

</div> {{-- table-responsive --}}
</div> {{-- table-card --}}
</div> {{-- desktop-table --}}

<div class="mobile-card-list">

@forelse($disposisi as $item)

<div class="mobile-card">

    <div class="mobile-title">
        {{ $item->suratMasuk->no_surat ?? '-' }}
    </div>

    <div class="mobile-item">
        <strong>Asal Surat</strong>
        <span>{{ $item->suratMasuk->asal_surat ?? '-' }}</span>
    </div>

    <div class="mobile-item">
        <strong>Status</strong>
        <span>{{ ucfirst($item->status) }}</span>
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

    @if($item->status == 'disetujui' || $item->status == 'ditolak')

        <a href="{{ route('disposisi.cetak',$item->id_disposisi_masuk) }}"
           target="_blank"
           class="btn-cetak">

            <i class="bi bi-printer-fill"></i>

        </a>

    @else

        <span class="badge-proses">
            Menunggu
        </span>

    @endif

</div>

</div>

@empty

<div class="empty-state">

    Belum ada disposisi

</div>

@endforelse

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
    color:#6b7280;
}

.table-card{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.surat-table{
    width:100%;
    border-collapse:collapse;
}

.surat-table th{
    background:#f5f7fa;
    padding:14px;
    text-align:left;
}

.surat-table td{
    padding:14px;
    border-bottom:1px solid #eee;
}

.badge-validasi{
    display:inline-block;
    padding:4px 10px;
    border-radius:20px;
    background:#dcfce7;
    color:#166534;
    margin:2px;
    font-size:12px;
    font-weight:600;
}

.btn-cetak{
    width:45px;
    height:45px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    background:#2563eb;
    color:white;
    text-decoration:none;
}

.btn-cetak:hover{
    color:white;
}

.btn-serahkan{
    background:#16a34a;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

.btn-serahkan:hover{
    background:#15803d;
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
    flex:1;
    color:#555;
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
    flex-wrap:wrap;
}

@media(max-width:768px){

    .desktop-table{
        display:none;
    }

    .mobile-card-list{
        display:block;
    }

}

</style>

@endsection
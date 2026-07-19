@extends('auth.layouts.pejabat')

@section('content')

<style>

.page-title{
    font-size:28px;
    font-weight:700;
    margin-bottom:25px;
}

.filter-card{
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
    margin-bottom:25px;
}

.filter-form{
    display:grid;
    grid-template-columns:1fr 1fr 1fr auto auto;
    gap:15px;
}

.form-control{
    width:100%;
    padding:12px 15px;
    border:1px solid #ddd;
    border-radius:12px;
    font-size:14px;
}

.btn{
    border:none;
    padding:12px 20px;
    border-radius:12px;
    cursor:pointer;
    color:white;
    font-weight:600;
}

.btn-tampil{
    background:#16a34a;
}

.btn-cetak{
    background:#6366f1;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
}

.table-card{
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
}

.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f8fafc;
    padding:15px;
    text-align:left;
}

td{
    padding:15px;
    border-top:1px solid #eee;
}

.badge{
    padding:6px 10px;
    border-radius:20px;
    font-size:12px;
}

.badge-success{
    background:#dcfce7;
    color:#15803d;
}

.badge-warning{
    background:#fef3c7;
    color:#b45309;
}

.badge-danger{
    background:#fee2e2;
    color:#dc2626;
}

@media(max-width:768px){

    .filter-form{
        grid-template-columns:1fr;
    }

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
    margin-top:18px;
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

@media(max-width:768px){

    .desktop-table{
        display:none;
    }

    .mobile-card-list{
        display:block;
    }

    .page-title{
        font-size:24px;
    }

    .filter-card{
        padding:18px;
    }

    .filter-form{
        grid-template-columns:1fr;
        gap:15px;
    }

    .table-card{
        display:none;
    }

}

</style>

<h2 class="page-title">
    Laporan Surat
</h2>

<div class="filter-card">

<form method="GET" action="{{ route('pejabat.laporan') }}">

    <div class="filter-form">

        <select name="jenis" class="form-control">

            <option value="">Pilih Surat</option>

            <option value="masuk"
            {{ request('jenis')=='masuk'?'selected':'' }}>
                Surat Masuk
            </option>

            <option value="keluar"
            {{ request('jenis')=='keluar'?'selected':'' }}>
                Surat Keluar
            </option>

        </select>

        <input
            type="date"
            name="dari"
            value="{{ request('dari') }}"
            class="form-control">

        <input
            type="date"
            name="sampai"
            value="{{ request('sampai') }}"
            class="form-control">

        <button class="btn btn-tampil">
            Tampilkan
        </button>

        @if(request('jenis'))

        <a
            href="{{ route('pejabat.laporan.cetak',[
                'jenis'=>request('jenis'),
                'dari'=>request('dari'),
                'sampai'=>request('sampai')
            ]) }}"
            target="_blank"
            class="btn btn-cetak">

            <i class="bi bi-printer"></i>
            &nbsp;Cetak

        </a>

        @endif

    </div>

</form>

</div>

<div class="desktop-table">
<div class="table-card">

<div class="table-responsive">

<table>

<thead>

<tr>

<th>No</th>
<th>Nomor Surat</th>

@if($jenis=='masuk')
<th>Asal Surat</th>
@else
<th>Tujuan</th>
@endif

<th>Tanggal Surat</th>
<th>Status</th>

</tr>

</thead>

<tbody>

@forelse($data as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->no_surat }}</td>

@if($jenis=='masuk')
<td>{{ $item->asal_surat }}</td>
@else
<td>{{ $item->tujuan }}</td>
@endif

<td>
{{ \Carbon\Carbon::parse($item->tgl_surat)->format('d-m-Y') }}
</td>

<td>

@if($item->status=='Disetujui')
<span class="badge badge-success">
    Disetujui
</span>

@elseif($item->status=='Pending')
<span class="badge badge-warning">
    Pending
</span>

@else
<span class="badge badge-danger">
    Ditolak
</span>
@endif

</td>

</tr>

@empty

<tr>
    <td colspan="5" align="center">
        Tidak ada data
    </td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

<div class="mobile-card-list">

@forelse($data as $item)

<div class="mobile-card">

    <div class="mobile-title">
        {{ $item->no_surat }}
    </div>

    <div class="mobile-item">
        <strong>
            {{ $jenis=='masuk' ? 'Asal Surat' : 'Tujuan' }}
        </strong>

        <span>
            {{ $jenis=='masuk' ? $item->asal_surat : $item->tujuan }}
        </span>
    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>{{ \Carbon\Carbon::parse($item->tgl_surat)->format('d-m-Y') }}</span>
    </div>

    <div class="mobile-item">
        <strong>Status</strong>

        @if($item->status=='Disetujui')
            <span class="badge badge-success">Disetujui</span>
        @elseif($item->status=='Pending')
            <span class="badge badge-warning">Pending</span>
        @else
            <span class="badge badge-danger">Ditolak</span>
        @endif

    </div>

</div>

@empty

<div class="mobile-card">
    Tidak ada data
</div>

@endforelse

</div>

@endsection
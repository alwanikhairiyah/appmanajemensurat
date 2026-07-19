<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

body{
    font-family:Arial,sans-serif;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table,
th,
td{
    border:1px solid #000;
}

th,
td{
    padding:8px;
    font-size:12px;
}

th{
    background:#eee;
}

</style>

</head>
<body>

<h2>
    LAPORAN
    {{ $jenis == 'masuk'
        ? 'SURAT MASUK'
        : 'SURAT KELUAR'
    }}
</h2>

<p>
Periode :
{{ $dari }}
s/d
{{ $sampai }}
</p>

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

@foreach($data as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->no_surat }}</td>

@if($jenis=='masuk')
<td>{{ $item->asal_surat }}</td>
@else
<td>{{ $item->tujuan }}</td>
@endif

<td>{{ $item->tgl_surat }}</td>

<td>{{ $item->status }}</td>

</tr>

@endforeach

</tbody>

</table>

<script>
window.print();
</script>

</body>
</html>
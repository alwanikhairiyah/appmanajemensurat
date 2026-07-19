<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

body{
    font-family: DejaVu Sans;
    font-size:12px;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #000;
    padding:8px;
}

th{
    background:#eee;
}

</style>

</head>
<body>

<h2>

@if($jenis=='masuk')
Laporan Surat Masuk
@else
Laporan Surat Keluar
@endif

</h2>

<table>

<thead>

@if($jenis=='masuk')

<tr>
    <th>No Surat</th>
    <th>Asal Surat</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

@else

<tr>
    <th>No Surat</th>
    <th>Tujuan</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

@endif

</thead>

<tbody>

@foreach($data as $item)

@if($jenis=='masuk')

<tr>
    <td>{{ $item->no_surat }}</td>
    <td>{{ $item->asal_surat }}</td>
    <td>{{ $item->tgl_diterima }}</td>
    <td>{{ $item->status }}</td>
</tr>

@else

<tr>
    <td>{{ $item->no_surat }}</td>
    <td>{{ $item->tujuan }}</td>
    <td>{{ $item->tgl_surat }}</td>
    <td>{{ $item->status }}</td>
</tr>

@endif

@endforeach

</tbody>

</table>

</body>
</html>
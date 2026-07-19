<!DOCTYPE html>
<html>
<head>

<style>

body{

font-family:DejaVu Sans;

font-size:12px;

}

table{

width:100%;

border-collapse:collapse;

}

th,td{

border:1px solid black;

padding:8px;

}

th{

background:#eee;

}

h2{

text-align:center;

}

</style>

</head>

<body>

<h2>

LAPORAN SURAT {{ strtoupper($jenis) }}

</h2>

<table>

<thead>

<tr>

<th>No</th>

<th>No Surat</th>

@if($jenis=='masuk')

<th>Asal Surat</th>

@else

<th>Tujuan</th>

@endif

<th>Tanggal</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($surat as $s)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $s->no_surat }}</td>

<td>

{{ $jenis=='masuk'
? $s->asal_surat
: $s->tujuan }}

</td>

<td>

{{ date('d-m-Y',strtotime($s->tgl_surat)) }}

</td>

<td>

{{ ucfirst($s->status) }}

</td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>
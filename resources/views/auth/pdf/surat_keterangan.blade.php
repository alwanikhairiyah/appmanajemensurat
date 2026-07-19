@php

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

$options = new QROptions([
    'outputType' => QRCode::OUTPUT_IMAGE_PNG,
]);

@endphp

<!DOCTYPE html>

<html>

<head>
<meta charset="utf-8">

<title>Surat Keterangan</title>

<style>

@page{
    size:A4;
    margin:1.5cm;
}

body{
    font-family:"Times New Roman", serif;
    font-size:11pt;
    line-height:1.2;
    color:#000;
}

.kop-table{
    width:100%;
    border-collapse:collapse;
}

.logo{
    width:100px;
    vertical-align:middle;
}

.logo img{
    width:100px;
}

.kop-text{
    text-align:center;
}

.kop-text .baris1{
    font-size:15pt;
    font-weight:bold;
}

.kop-text .baris2{
    font-size:14pt;
    font-weight:bold;
}

.kop-text .baris3{
    font-size:14pt;
    font-weight:bold;
}

.kop-text .baris4{
    font-size:18pt;
    font-weight:bold;
}

.alamat{
    font-size:9pt;
    line-height:1.1;
}

.garis{
    border-bottom:2px solid #000;
    margin-top:5px;
    margin-bottom:15px;
}

.judul{
    text-align:center;
    font-size:13pt;
    font-weight:bold;
    text-decoration:underline;
    margin-bottom:3px;
}

.nomor{
    text-align:center;
    margin-bottom:12px;
}

p{
    margin:4px 0;
}

.identitas{
    width:100%;
    border-collapse:collapse;
    margin-bottom:4px;
}

.identitas td{
    padding:1px 0;
    vertical-align:top;
}

.identitas td:nth-child(1){
    width:170px;
}

.identitas td:nth-child(2){
    width:15px;
}

.paragraf{
    text-align:justify;
}

ol{
    margin-top:3px;
    margin-bottom:5px;
    padding-left:20px;
}

ol li{
    margin-bottom:1px;
}

.ttd{
    width:220px;
    margin-left:auto;
    margin-top:10px;
}

.ttd strong{
    text-decoration:underline;
}

</style>

</head>

<body>

<table class="kop-table">

<tr>

<td class="logo">

<img src="{{ public_path('logo/logo-pa.jpg') }}">

</td>

<td class="kop-text">

<div class="baris1">
MAHKAMAH AGUNG REPUBLIK INDONESIA
</div>

<div class="baris2">
DIREKTORAT JENDERAL BADAN PERADILAN AGAMA
</div>

<div class="baris3">
PENGADILAN TINGGI AGAMA PEKANBARU
</div>

<div class="baris4">
PENGADILAN AGAMA BENGKALIS
</div>

<div class="alamat">
Jalan Lembaga No.01 Senggoro Kabupaten Bengkalis (28751)
</div>

<div class="alamat">
Telp/Fax (0766) 21441
</div>

<div class="alamat">
Homepage: www.pa-bengkalis.go.id
Email: admin@pa-bengkalis.go.id
</div>

</td>

</tr>

</table>

<div class="garis"></div>

<div class="judul">
SURAT KETERANGAN
</div>

<div class="nomor">
Nomor : {{ $surat->no_surat }}
</div>

<p>
Yang bertanda tangan di bawah ini :
</p>

<table class="identitas">

<tr>
    <td>Nama</td>
    <td>:</td>
    <td>{{ $pejabat->nama ?? '-' }}</td>
</tr>

<tr>
    <td>NIP</td>
    <td>:</td>
    <td>{{ $pejabat->nip ?? '-' }}</td>
</tr>

<tr>
    <td>Jabatan</td>
    <td>:</td>
    <td>{{ $pejabat->jabatan->nama_jabatan ?? '-' }}</td>
</tr>

<tr>
<td>Unit Satker</td>
<td>:</td>
<td>Pengadilan Agama Bengkalis</td>
</tr>

</table>

<br>

<p>
Dengan ini menerangkan bahwa :
</p>

<table class="identitas">

<tr>
<td>Nama</td>
<td>:</td>
<td>{{ $data['nama'] ?? '-' }}</td>
</tr>

<tr>
<td>NIP</td>
<td>:</td>
<td>{{ $data['nip'] ?? '-' }}</td>
</tr>

<tr>
<td>Pangkat/Gol Ruang</td>
<td>:</td>
<td>{{ $data['golongan'] ?? '-' }}</td>
</tr>

<tr>
<td>Jabatan</td>
<td>:</td>
<td>{{ $data['jabatan'] ?? '-' }}</td>
</tr>

<tr>
<td>Unit Satker</td>
<td>:</td>
<td>{{ $data['unit_satker'] ?? '-' }}</td>
</tr>

</table>

<br>

<p>
Yang bersangkutan :
</p>

<ol type="a">

@foreach($data['poin'] ?? [] as $poin)

    @if(!empty($poin))

        <li>{{ $poin }}</li>

    @endif

@endforeach

</ol>

<div class="ttd">

Bengkalis,
{{ \Carbon\Carbon::parse($surat->tgl_surat)->translatedFormat('d F Y') }}

<br><br>

{{ $surat->status }}

<br>

@if(isset($qr) && $qr)
    <img src="data:image/png;base64,{{ $qr }}" width="90">

    <br>

    <span style="font-size:11px">
        Scan untuk Verifikasi
    </span>
@endif


<strong>

{{ $pejabat->nama ?? '-' }}

</strong>

<br>

NIP. {{ $pejabat->nip ?? '-' }}

</div>

</body>

</html>

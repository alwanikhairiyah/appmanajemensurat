<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

@page{
    size:A4;
    margin:1.8cm;
}

body{
    font-family:"Times New Roman";
    font-size:12pt;
    line-height:1.3;
}

/* KOP */

.kop-table{
    width:100%;
    border:none;
    border-collapse:collapse;
}

.kop-table td{
    border:none;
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

.baris1{
    font-size:14pt;
    font-weight:bold;
}

.baris2,
.baris3{
    font-size:13pt;
    font-weight:bold;
}

.baris4{
    font-size:16pt;
    font-weight:bold;
}

.alamat{
    font-size:10pt;
}

.garis{
    border-bottom:3px solid #000;
    margin-top:5px;
    margin-bottom:15px;
}

/* JUDUL */

.judul{
    text-align:center;
    font-size:14pt;
    font-weight:bold;
    text-decoration:underline;
}

.nomor{
    text-align:center;
    margin-bottom:15px;
}

.center{
    text-align:center;
}

.bold{
    font-weight:bold;
}

/* ISI */

.no-border{
    width:100%;
    border-collapse:collapse;
}

.no-border td{
    border:none;
    vertical-align:top;
    padding:2px;
}

.ttd{
    width:260px;
    margin-left:auto;
    margin-top:25px;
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
SURAT PERINTAH PELAKSANAAN HARIAN
</div>

<div class="nomor">
Nomor : {{ $surat->no_surat }}
</div>

<p class="center bold">
KETUA PENGADILAN AGAMA BENGKALIS
</p>

<table class="no-border">

<tr>

<td width="70">
Dasar
</td>

<td width="10">
:
</td>

<td>

1. Undang-undang Nomor 3 Tahun 2009 tentang perubahan kedua atas Undang-undang Nomor 14 Tahun 1985 Tentang Mahkamah Agung;<br>

2. Undang-undang Nomor 50 Tahun 2009 tentang perubahan kedua atas Undang-undang Nomor 7 Tahun 1989 Tentang Peradilan Agama;<br>

3. Peraturan Mahkamah Agung RI Nomor 9 Tahun 2022 tentang perubahan kelima atas Peraturan Mahkamah Agung RI Nomor 7 Tahun 2015;<br>

4. Surat Edaran Nomor 1/SE/1/2021 Tentang Kewenangan Pelaksana Harian dan Pelaksana Tugas.

</td>

</tr>

</table>

<br>

<p class="center bold">
M E N U N J U K
</p>

<table class="no-border">

<tr>

<td width="70">
Kepada
</td>

<td width="10">
:
</td>

<td>

<table class="no-border">

<tr>
<td width="180">Nama</td>
<td width="15">:</td>
<td>{{ $data['nama'] }}</td>
</tr>

<tr>
<td>NIP</td>
<td>:</td>
<td>{{ $data['nip'] }}</td>
</tr>

<tr>
<td>Pangkat / Gol</td>
<td>:</td>
<td>{{ $data['golongan'] }}</td>
</tr>

<tr>
<td>Jabatan</td>
<td>:</td>
<td>{{ $data['jabatan'] }}</td>
</tr>

</table>

</td>

</tr>

<tr>

<td>
Untuk
</td>

<td>
:
</td>

<td>

@foreach($data['untuk'] as $i => $u)

{{ $i + 1 }}.
{{ $u }}
<br>

@endforeach

</td>

</tr>

</table>

<div class="ttd">

Bengkalis,
{{ \Carbon\Carbon::parse($surat->tgl_surat)->translatedFormat('d F Y') }}

<br><br>

{{ $pejabat->jabatan->nama_jabatan ?? '-' }}

<br><br>

@if(isset($qr) && $qr)
        <img src="data:image/png;base64,{{ $qr }}" width="90">
        <br>
        <span style="font-size:11px">
            Scan untuk Verifikasi
        </span>
    @endif

        <br>

<strong>
{{ $pejabat->nama ?? '-' }}
</strong>

<br>

NIP.
{{ $pejabat->nip ?? '-' }}

</div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

@page{
    size:A4;
    margin:2cm;
}

body{
    font-family:"Times New Roman";
    font-size:12pt;
    line-height:1.4;
}

/* =========================
   KOP
========================= */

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

/* =========================
   JUDUL
========================= */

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

/* =========================
   ISI
========================= */

.no-border{
    width:100%;
    border-collapse:collapse;
}

.no-border td{
    border:none;
    padding:2px;
    vertical-align:top;
}

.tabel-pegawai{
    width:100%;
    border-collapse:collapse;
    margin-top:8px;
    margin-bottom:15px;
}

.tabel-pegawai th,
.tabel-pegawai td{
    border:1px solid #000;
    padding:6px;
    vertical-align:top;
}

.tabel-pegawai th{
    text-align:center;
}

.ttd{
    width:250px;
    margin-left:auto;
    margin-top:30px;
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
SURAT TUGAS
</div>

<div class="nomor">
Nomor : {{ $surat->no_surat }}
</div>

<p class="center bold">
KETUA PENGADILAN AGAMA BENGKALIS
</p>

<table class="no-border">

<tr>
<td width="90">Menimbang</td>
<td width="10">:</td>
<td>
a. {{ $data['menimbang_a'] }}<br>
b. {{ $data['menimbang_b'] }}
</td>
</tr>

<tr>
<td>Dasar</td>
<td>:</td>
<td>

1. Undang-Undang Nomor 3 Tahun 2009 tentang Perubahan Kedua atas Undang-Undang Nomor 14 Tahun 1985 tentang Mahkamah Agung;<br>

2. Undang-Undang Nomor 50 Tahun 2009 tentang Perubahan Kedua atas Undang-Undang Nomor 7 Tahun 1989 tentang Peradilan Agama;<br>

3. Peraturan Mahkamah Agung Republik Indonesia Nomor 7 Tahun 2015 beserta perubahannya.

</td>
</tr>

</table>

<br>

<p class="center bold">
M E N U G A S K A N
</p>

<table class="tabel-pegawai">

<tr>

<th width="30%">
Nama dan NIP
</th>

<th width="35%">
Jabatan dan Satker
</th>

<th width="15%">
Gol
</th>

<th width="20%">
Tanggal
</th>

</tr>

@foreach($data['pegawai'] as $p)

<tr>

<td>

{{ $p['nama'] }}

<br>

NIP.
{{ $p['nip'] }}

</td>

<td>

{{ $p['jabatan'] }}

<br>

Pengadilan Agama Bengkalis

</td>

<td>

{{ $p['gol'] }}

</td>

<td>

{{ $p['tanggal'] }}

</td>

</tr>

@endforeach

</table>

<table class="no-border">

<tr>

<td width="90">
Untuk
</td>

<td width="10">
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

<br>

<p style="text-align:justify;">
Demikian Surat Tugas ini dibuat untuk dilaksanakan
dengan penuh tanggung jawab dan sebagaimana mestinya.
</p>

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

    <strong>{{ $pejabat->nama ?? '-' }}</strong>

    <br>

    NIP. {{ $pejabat->nip ?? '-' }}

</div>

</body>
</html>
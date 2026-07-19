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
    line-height:1.5;
}

.kop-table{
    width:100%;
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
    margin-bottom:20px;
}

.info{
    width:100%;
    border-collapse:collapse;
    margin-bottom:15px;
}

.info td{
    border:none;
    padding:2px;
    vertical-align:top;
}

.ttd{
    width:250px;
    margin-left:auto;
    margin-top:30px;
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

<table class="info">

<tr>

<td width="90">
Nomor
</td>

<td width="10">
:
</td>

<td>
{{ $surat->no_surat }}
</td>

<td width="120" align="right">
{{ \Carbon\Carbon::parse($surat->tgl_surat)->translatedFormat('d F Y') }}
</td>

</tr>

<tr>

<td>
Lampiran
</td>

<td>
:
</td>

<td colspan="2">
-
</td>

</tr>

<tr>

<td>
Perihal
</td>

<td>
:
</td>

<td colspan="2">
{{ $data['perihal'] }}
</td>

</tr>

</table>

<br>

Kepada Yth,<br>

{!! nl2br(e($data['kepada'])) !!}

<br>

di –

<br>

Tempat

<br><br>

<i>
Assalamu'alaikum Wr. Wb
</i>
Dengan hormat,

<br><br>

{!! nl2br(e($data['isi_undangan'])) !!}

<br>
<table class="info">

<tr>

<td width="150">
<b>Hari / Tanggal</b>
</td>

<td width="10">
:
</td>

<td>
{{ \Carbon\Carbon::parse($data['hari'])->translatedFormat('l, d F Y') }}
</td>

</tr>

<tr>

<td>
<b>Pukul</b>
</td>

<td>
:
</td>

<td>
{{ $data['pukul'] }}
</td>

</tr>

<tr>

<td>
<b>Tempat</b>
</td>

<td>
:
</td>

<td>
{{ $data['tempat'] }}
</td>

</tr>

<tr>

<td>
<b>Pakaian</b>
</td>

<td>
:
</td>

<td>
{!! nl2br(e($data['pakaian'])) !!}
</td>

</tr>

</table>

<br>

<p align="justify">

Demikian undangan ini kami sampaikan,
mengingat pentingnya acara tersebut,
mohon kehadirannya tepat pada waktunya.

</p>

<p>

Atas perhatian dan kehadirannya,
kami ucapkan terima kasih.

</p>

<div class="ttd">

Wassalam,

<br>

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
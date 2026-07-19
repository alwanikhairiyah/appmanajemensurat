<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">

<style>

@page{
    size:A4;
    margin:1.5cm;
}

body{
    font-family:"Times New Roman";
    font-size:12pt;
    line-height:1.2;
    color:#000;
}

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
    margin-bottom:10px;
}

.judul{
    text-align:center;
    font-size:16pt;
    font-weight:bold;
    text-decoration:underline;
    margin-bottom:10px;
}

.surat-info{
    margin-top:5px;
    margin-bottom:10px;
}

.surat-info td{
    border:none !important;
    padding:2px 0;
}

p{
    margin:5px 0;
    text-align:justify;
}

h4{
    margin:10px 0 5px 0;
    font-size:12pt;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #000;
    padding:4px;
}

.ttd{
    width:240px;
    margin-left:auto;
    margin-top:15px;
    text-align:left;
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
SURAT CUTI
</div>

<table class="surat-info" style="border:none; margin-bottom:20px;">

<tr>
    <td width="120" style="border:none;">Nomor</td>
    <td width="10" style="border:none;">:</td>
    <td style="border:none;">{{ $surat->no_surat }}</td>
</tr>

<tr>
    <td style="border:none;">Sifat</td>
    <td style="border:none;">:</td>
    <td style="border:none;">
        {{ $data['sifat'] ?? '-' }}
    </td>
</tr>

<tr>
    <td style="border:none;">Lampiran</td>
    <td style="border:none;">:</td>
    <td style="border:none;">-</td>
</tr>

<tr>
    <td style="border:none;">Perihal</td>
    <td style="border:none;">:</td>
    <td style="border:none;">
        {{ $data['perihal'] ?? '-' }}
    </td>
</tr>

</table>

<p>
<b>Kepada Yth.</b><br>
{{ $data['kepada'] ?? '-' }}
</p>

<p>
di -<br>
Tempat
</p>

<p>
Assalamu'alaikum Wr. Wb.
</p>

{{ $data['isi_keterangan'] ?? '-' }}

<br><br>

Adapun Sisa Cuti Tahunan, Kenaikan Pangkat, KGB dan
Penghargaan yang bersangkutan adalah sebagai berikut :

@if(count($data['cuti']) > 0)

<h4>DATA CUTI</h4>

<table>

<tr>
<th>Jenis</th>
<th>Hak</th>
<th>Diambil</th>
<th>Sisa</th>
</tr>

@foreach($data['cuti'] as $c)

<tr>
<td>{{ $c['jenis'] }}</td>
<td>{{ $c['hak'] }}</td>
<td>{{ $c['diambil'] }}</td>
<td>{{ $c['sisa'] }}</td>
</tr>

@endforeach

</table>

@endif

@if(!empty($data['pangkat']) && count($data['pangkat']) > 0)

<h4>DATA KENAIKAN PANGKAT</h4>

<table>

<tr>
    <th>Pangkat Lama</th>
    <th>Pangkat Baru</th>
    <th>TMT</th>
    <th>Keterangan</th>
</tr>

@foreach($data['pangkat'] as $p)

<tr>
    <td>{{ $p['lama'] }}</td>
    <td>{{ $p['baru'] }}</td>
    <td>{{ $p['tmt'] }}</td>
    <td>{{ $p['keterangan'] }}</td>
</tr>

@endforeach

</table>

@endif

@if(!empty($data['kgb']) && count($data['kgb']) > 0)

<h4>DATA KGB</h4>

<table>

<tr>
    <th>Masa Kerja Lama</th>
    <th>Masa Kerja Baru</th>
    <th>TMT</th>
    <th>Keterangan</th>
</tr>

@foreach($data['kgb'] as $k)

<tr>
    <td>{{ $k['lama'] }}</td>
    <td>{{ $k['baru'] }}</td>
    <td>{{ $k['tmt'] }}</td>
    <td>{{ $k['keterangan'] }}</td>
</tr>

@endforeach

</table>

@endif

@if(!empty($data['penghargaan']) && count($data['penghargaan']) > 0)

<h4>DATA PENGHARGAAN</h4>

<table>

<tr>
    <th>Nama Penghargaan</th>
    <th>Masa Pengabdian</th>
    <th>TMT</th>
    <th>Keterangan</th>
</tr>

@foreach($data['penghargaan'] as $p)

<tr>
    <td>{{ $p['nama'] }}</td>
    <td>{{ $p['masa'] }}</td>
    <td>{{ $p['tmt'] }}</td>
    <td>{{ $p['keterangan'] }}</td>
</tr>

@endforeach

</table>

@endif

<br>

<p>
Demikian disampaikan, atas perhatian dan kerjasamanya diucapkan terima kasih.
</p>

<p>
Wassalamu'alaikum Wr. Wb.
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

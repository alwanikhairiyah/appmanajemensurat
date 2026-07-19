<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Verifikasi Disposisi</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f1f5f9;
    padding:50px;
}

.container{
    max-width:750px;
    margin:auto;
}

.card{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.header{
    background:#0f4c81;
    color:#fff;
    text-align:center;
    padding:30px;
}

.header h2{
    font-size:30px;
    margin-bottom:10px;
}

.header p{
    opacity:.9;
}

.success{
    text-align:center;
    padding:30px;
}

.check{
    width:90px;
    height:90px;
    background:#22c55e;
    color:#fff;
    border-radius:50%;
    margin:auto;
    line-height:90px;
    font-size:50px;
    font-weight:bold;
}

.success h3{
    margin-top:20px;
    color:#15803d;
    font-size:28px;
}

.success p{
    margin-top:10px;
    color:#64748b;
}

.info{
    padding:30px;
}

.info table{
    width:100%;
    border-collapse:collapse;
}

.info td{
    padding:12px;
    border-bottom:1px solid #e5e7eb;
}

.info td:first-child{
    width:220px;
    font-weight:bold;
    color:#334155;
}

.tujuan{
    margin-top:25px;
}

.tujuan h4{
    margin-bottom:15px;
    color:#0f172a;
}

.tujuan ul{
    list-style:none;
}

.tujuan li{
    padding:10px 15px;
    background:#eff6ff;
    margin-bottom:10px;
    border-left:5px solid #2563eb;
    border-radius:8px;
}

.footer{
    background:#f8fafc;
    text-align:center;
    padding:20px;
    color:#64748b;
    font-size:14px;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="header">

<h2>VERIFIKASI DISPOSISI</h2>

<p>Pengadilan Agama Bengkalis</p>

</div>

<div class="success">

<div class="check">
✓
</div>

<h3>Dokumen Terverifikasi</h3>

<p>
QR Code berhasil diverifikasi dan dokumen ini dinyatakan sah.
</p>

</div>

<div class="info">

<table>

<tr>
<td>Nomor Surat</td>
<td>{{ $disposisi->suratMasuk->no_surat }}</td>
</tr>

<tr>
<td>Asal Surat</td>
<td>{{ $disposisi->suratMasuk->asal_surat }}</td>
</tr>

<tr>
<td>Tanggal Disposisi</td>
<td>{{ \Carbon\Carbon::parse($disposisi->tanggal_disposisi)->translatedFormat('d F Y') }}</td>
</tr>

<tr>
<td>Status</td>
<td>
<span style="color:#16a34a;font-weight:bold;">
{{ strtoupper($disposisi->status) }}
</span>
</td>
</tr>

</table>

<div class="tujuan">

<h4>Tujuan Disposisi</h4>

<ul>

@if($disposisi->tujuan_1)
<li>{{ $disposisi->tujuan_1 }}</li>
@endif

@if($disposisi->tujuan_2)
<li>{{ $disposisi->tujuan_2 }}</li>
@endif

@if($disposisi->tujuan_3)
<li>{{ $disposisi->tujuan_3 }}</li>
@endif

@if($disposisi->tujuan_4)
<li>{{ $disposisi->tujuan_4 }}</li>
@endif

</ul>

</div>

</div>

<div class="footer">

Dokumen ini telah diverifikasi melalui QR Code Sistem Manajemen Surat
<br>
Pengadilan Agama Bengkalis

</div>

</div>

</div>

</body>
</html>
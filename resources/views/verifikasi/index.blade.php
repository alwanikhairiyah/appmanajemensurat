<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Verifikasi QR TTD</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;
}

body{
    background:#f1f5f9;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:30px;
}

.card{

    width:700px;
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 35px rgba(0,0,0,.12);

}

.header{

    background:#0f3d75;
    color:white;
    text-align:center;
    padding:30px;

}

.header img{

    width:80px;
    margin-bottom:15px;

}

.header h2{

    font-size:28px;
    margin-bottom:8px;

}

.header p{

    opacity:.9;
    font-size:15px;

}

.status{

    text-align:center;
    padding:30px;

}

.status .icon{

    font-size:70px;
    margin-bottom:10px;

}

.status h3{

    font-size:28px;
    margin-bottom:8px;

}

.status.valid{

    color:#16a34a;

}

.status.invalid{

    color:#dc2626;

}

.content{

    padding:30px;

}

table{

    width:100%;
    border-collapse:collapse;

}

td{

    padding:14px 10px;
    border-bottom:1px solid #e2e8f0;

}

td:first-child{

    width:220px;
    font-weight:600;
    color:#475569;

}

.footer{

    background:#f8fafc;
    text-align:center;
    padding:18px;
    font-size:14px;
    color:#64748b;

}

</style>

</head>

<body>

<div class="card">

<div class="header">

<img src="{{ asset('logo/logo-pa.jpg') }}" alt="Logo">

<h2>Verifikasi QR TTD</h2>

<p>Pengadilan Agama Bengkalis</p>

</div>

@if($surat)

<div class="status valid">

<div class="icon">✅</div>

<h3>Dokumen Asli</h3>

<p>Dokumen telah berhasil diverifikasi oleh sistem.</p>

</div>

<div class="content">

<table>

<tr>
<td>Nomor Surat</td>
<td>{{ $surat->no_surat }}</td>
</tr>

<tr>
<td>Status</td>
<td>
<span style="color:green;font-weight:bold;">
{{ ucfirst($surat->status) }}
</span>
</td>
</tr>

<tr>
<td>Tanggal Surat</td>
<td>
{{ \Carbon\Carbon::parse($surat->tgl_surat)->translatedFormat('d F Y') }}
</td>
</tr>

<tr>
<td>Nomor Agenda</td>
<td>{{ $surat->no_agenda }}</td>
</tr>

<tr>
<td>Jenis Surat</td>
<td>{{ $surat->jenis_surat }}</td>
</tr>

<tr>
<td>Tujuan</td>
<td>{{ $surat->tujuan }}</td>
</tr>

</table>

</div>

@else

<div class="status invalid">

<div class="icon">❌</div>

<h3>Dokumen Tidak Valid</h3>

<p>QR TTD tidak terdaftar pada sistem.</p>

</div>

@endif

<div class="footer">

Sistem Manajemen Surat<br>

Pengadilan Agama Bengkalis

</div>

</div>

</body>
</html>
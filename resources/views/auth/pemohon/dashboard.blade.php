@extends('auth.layouts.pemohon')

@section('content')

<div class="dashboard-header">
    <h1>Status Surat Terbaru</h1>
    <p>Pantau perkembangan surat yang telah Anda ajukan.</p>
</div>

<div class="stats-grid">

    <div class="stat-card total">
        <i class="bi bi-envelope-paper-fill"></i>
        <div>
            <h2>{{ $surat->count() }}</h2>
            <p>Total Surat</p>
        </div>
    </div>

    <div class="stat-card menunggu">
        <i class="bi bi-hourglass-split"></i>
        <div>
            <h2>{{ $surat->where('status','menunggu')->count() }}</h2>
            <p>Menunggu</p>
        </div>
    </div>

    <div class="stat-card disetujui">
        <i class="bi bi-check-circle-fill"></i>
        <div>
            <h2>{{ $surat->where('status','disetujui')->count() }}</h2>
            <p>Disetujui</p>
        </div>
    </div>

    <div class="stat-card ditolak">
        <i class="bi bi-x-circle-fill"></i>
        <div>
            <h2>{{ $surat->where('status','ditolak')->count() }}</h2>
            <p>Ditolak</p>
        </div>
    </div>

</div>

<!-- ================= DESKTOP ================= -->

<div class="desktop-view">

<div class="table-card">

    <table class="surat-table">

        <thead>
            <tr>
                <th>Nomor Surat</th>
                <th>File Surat</th>
                <th>Tanggal Pengiriman</th>
                <th>Status</th>
                <th>Surat Balasan</th>
            </tr>
        </thead>

        <tbody>

@if($surat->count() > 0)

@foreach($surat as $s)

<tr>

    <td>
        <strong>{{ $s->no_surat }}</strong>
    </td>

    <td>

@if($s->file)

<a href="{{ asset('uploads/surat_masuk/'.$s->file) }}"
target="_blank"
class="file-link">

<i class="bi bi-file-earmark-pdf-fill"></i>

Lihat File

</a>

@else

-

@endif

    </td>

    <td>

{{ \Carbon\Carbon::parse($s->tgl_diterima)->format('d M Y') }}

    </td>

    <td>

@if($s->status=='menunggu')

<span class="status status-menunggu">

Menunggu

</span>

@elseif($s->status=='diproses')

<span class="status status-diproses">

Diproses

</span>

@elseif($s->status=='disetujui')

<span class="status status-disetujui">

Disetujui

</span>

@else

<span class="status status-ditolak">

Ditolak

</span>

@endif

    </td>

<td>

@if($s->suratKeluar)

<a href="{{ asset('uploads/surat_keluar/'.$s->suratKeluar->file) }}"
   target="_blank"
   class="file-link">

    <i class="bi bi-download"></i>

    Download

</a>

@else

<span class="status status-diproses">
    Belum Ada
</span>

@endif

</td>

</tr>

@endforeach

@else

<tr>

<td colspan="5">

<div class="empty-state">

<i class="bi bi-inbox-fill"></i>

<h3>Belum Ada Surat</h3>

<p>

Anda belum mengajukan surat apapun.

</p>

<a href="/auth/pemohon/ajukan_surat"
class="btn-ajukan">

Ajukan Surat Sekarang

</a>

</div>

</td>

</tr>

@endif

</tbody>

</table>

</div>

</div>

<!-- ================= MOBILE ================= -->

<div class="mobile-view">

@if($surat->count()>0)

@foreach($surat as $s)

<div class="surat-card">

<h4>

<i class="bi bi-envelope-fill"></i>

{{ $s->no_surat }}

</h4>

<div class="card-item">

<strong>Tanggal</strong>

<span>

{{ \Carbon\Carbon::parse($s->tgl_diterima)->format('d M Y') }}

</span>

</div>

<div class="card-item">

<strong>Status</strong>

<span>

@if($s->status=='menunggu')

<span class="status status-menunggu">Menunggu</span>

@elseif($s->status=='diproses')

<span class="status status-diproses">Diproses</span>

@elseif($s->status=='disetujui')

<span class="status status-disetujui">Disetujui</span>

@else

<span class="status status-ditolak">Ditolak</span>

@endif

</span>

</div>

<div class="card-action">

@if($s->file)

<a href="{{ asset('uploads/surat_masuk/'.$s->file) }}"
target="_blank"
class="file-link">

<i class="bi bi-file-earmark-pdf-fill"></i>

File

</a>

@endif

@if($s->disposisi && $s->disposisi->status_penyerahan=='sudah')

<a href="{{ route('disposisi.cetak',$s->disposisi->id_disposisi_masuk) }}"
target="_blank"
class="file-link">

<i class="bi bi-download"></i>

Download

</a>

@endif

</div>

</div>

@endforeach

@else

<div class="empty-state">

<i class="bi bi-inbox-fill"></i>

<h3>Belum Ada Surat</h3>

<p>

Anda belum mengajukan surat apapun.

</p>

<a href="/auth/pemohon/ajukan_surat"
class="btn-ajukan">

Ajukan Surat Sekarang

</a>

</div>

@endif

</div>

</div>

<style>

.dashboard-header{
    margin-bottom:25px;
}

.dashboard-header h1{
    font-size:32px;
    color:#1f2937;
    margin-bottom:6px;
    font-weight:700;
}

.dashboard-header p{
    color:#6b7280;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.stat-card{
    border-radius:22px;
    padding:25px;
    display:flex;
    align-items:center;
    gap:18px;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.stat-card i{
    font-size:38px;
}

.stat-card h2{
    margin:0;
    font-size:30px;
    color:white !important;
    font-weight:700;
}

.stat-card p{
    margin:0;
    color:white !important;
    opacity:.95;
}

.total{
    background:linear-gradient(135deg,#4f46e5,#6366f1);
}

.menunggu{
    background:linear-gradient(135deg,#f59e0b,#fbbf24);
}

.disetujui{
    background:linear-gradient(135deg,#10b981,#34d399);
}

.ditolak{
    background:linear-gradient(135deg,#ef4444,#f87171);
}

.table-card{
    background:white;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,.08);
}

.surat-table{
    width:100%;
    border-collapse:collapse;
}

.surat-table thead{
    background:linear-gradient(
        90deg,
        #f8fafc,
        #eef2ff
    );
}

.surat-table th{
    padding:18px;
    text-align:left;
    font-size:14px;
    color:#475569;
    font-weight:700;
}

.surat-table td{
    padding:18px;
    border-top:1px solid #eef2f7;
    color:#374151;
}

.surat-table tr{
    transition:.25s;
}

.surat-table tr:hover{
    background:#f8fafc;
}

.file-link{
    background:#eef4ff;
    color:#2c2c88;
    padding:8px 14px;
    border-radius:999px;
    text-decoration:none;
    font-weight:600;
    font-size:13px;
}

.file-link:hover{
    background:#dce8ff;
}

.status{
    padding:8px 15px;
    border-radius:999px;
    font-size:13px;
    font-weight:700;
}

.status-menunggu{
    background:#f59e0b;
    color:white;
}

.status-diproses{
    background:#0ea5e9;
    color:white;
}

.status-disetujui{
    background:#10b981;
    color:white;
}

.status-ditolak{
    background:#ef4444;
    color:white;
}

.empty-state{
    padding:90px 20px;
    text-align:center;
}

.empty-state i{
    font-size:80px;
    color:#6366f1;
    margin-bottom:15px;
}

.empty-state h3{
    color:#1f2937;
    margin-bottom:10px;
}

.empty-state p{
    color:#6b7280;
    margin-bottom:25px;
}

.btn-ajukan{
    display:inline-block;
    background:linear-gradient(
        135deg,
        #4f46e5,
        #6366f1
    );
    color:white;
    text-decoration:none;
    padding:12px 25px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.btn-ajukan:hover{
    transform:translateY(-2px);
}

@media (max-width:768px){

.dashboard-header h1{
    font-size:26px;
}

.dashboard-header p{
    font-size:14px;
}

}

@media (max-width:768px){

.stats-grid{
    grid-template-columns:1fr;
    gap:15px;
}

.stat-card{
    padding:18px;
}

.stat-card i{
    font-size:30px;
}

.stat-card h2{
    font-size:24px;
}

}

.table-card{
    overflow-x:auto;
}

.surat-table{
    min-width:850px;
}

@media(max-width:480px){

.dashboard-header h1{
    font-size:22px;
}

.dashboard-header p{
    font-size:13px;
}

.stat-card{
    padding:15px;
}

.stat-card i{
    font-size:26px;
}

.stat-card h2{
    font-size:22px;
}

.stat-card p{
    font-size:13px;
}

.table-card{
    border-radius:15px;
}

.surat-table th,
.surat-table td{

    padding:12px;
    font-size:13px;

}

.file-link{

    padding:6px 10px;
    font-size:12px;

}

.status{

    padding:6px 10px;
    font-size:12px;

}

.empty-state{

    padding:50px 15px;

}

.empty-state i{

    font-size:55px;

}

}

.desktop-view{
    display:block;
}

.mobile-view{
    display:none;
}

.surat-card{

background:#fff;
padding:18px;
border-radius:18px;
margin-bottom:18px;
box-shadow:0 8px 20px rgba(0,0,0,.08);

}

.surat-card h4{

margin-bottom:18px;
color:#2c2c88;

}

.card-item{

display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:15px;
font-size:14px;

}

.card-action{

display:flex;
gap:10px;
margin-top:15px;
flex-wrap:wrap;

}

@media(max-width:768px){

.desktop-view{

display:none;

}

.mobile-view{

display:block;

}

}

</style>

@endsection
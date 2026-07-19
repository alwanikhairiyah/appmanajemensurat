@extends('auth.layouts.pejabat')

@section('content')

<style>
:root{
    --blue:#4f46e5;
    --blue2:#60a5fa;

    --green:#22c55e;
    --green2:#4ade80;

    --orange:#f59e0b;
    --orange2:#fbbf24;

    --red:#ef4444;
    --red2:#f87171;

    --dark:#0f172a;
    --muted:#64748b;
}

.dashboard-header{
    margin-bottom:30px;
}

.dashboard-header h1{
    font-size:32px;
    font-weight:800;
    color:var(--dark);
}

.dashboard-header p{
    color:var(--muted);
    margin-top:8px;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.stat-card{
    position:relative;
    overflow:hidden;
    padding:28px;
    border-radius:25px;
    color:white;
    box-shadow:0 15px 35px rgba(0,0,0,.08);
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-6px);
}

.stat-card::before{
    content:'';
    position:absolute;
    width:180px;
    height:180px;
    right:-70px;
    top:-70px;
    border-radius:50%;
    background:rgba(255,255,255,.15);
}

.stat-card h5{
    font-size:15px;
    margin-bottom:10px;
    opacity:.9;
}

.stat-card h2{
    font-size:42px;
    margin:0;
    font-weight:800;
}

.stat-card span{
    display:block;
    margin-top:8px;
    font-size:13px;
    opacity:.85;
}

.card-blue{
    background:linear-gradient(135deg,var(--blue),var(--blue2));
}

.card-green{
    background:linear-gradient(135deg,var(--green),var(--green2));
}

.card-orange{
    background:linear-gradient(135deg,var(--orange),var(--orange2));
}

.card-red{
    background:linear-gradient(135deg,var(--red),var(--red2));
}

.chart-box{
    margin-top:30px;
    background:white;
    border-radius:30px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
}

.chart-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.chart-header h3{
    margin:0;
    font-size:22px;
    color:var(--dark);
}

.badge-live{
    padding:8px 14px;
    background:#eef2ff;
    color:#4f46e5;
    border-radius:999px;
    font-size:13px;
    font-weight:600;
}

.info-grid{
    margin-top:30px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

.info-card{
    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.info-card h4{
    margin-bottom:15px;
    color:#0f172a;
}

.info-item{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
    color:#475569;
}

canvas{
    max-height:420px;
}
</style>

<div class="dashboard-header">
    <h1>Dashboard Pejabat</h1>
    <p>Monitoring dan statistik persuratan Pengadilan Agama Bengkalis.</p>
</div>

<div class="stats-grid">

    <div class="stat-card card-blue">
        <h5>Surat Masuk</h5>
        <h2>{{ $jumlahSuratMasuk }}</h2>
        <span>Total surat masuk</span>
    </div>

    <div class="stat-card card-green">
        <h5>Surat Keluar</h5>
        <h2>{{ $jumlahSuratKeluar }}</h2>
        <span>Total surat keluar</span>
    </div>

    <div class="stat-card card-orange">
        <h5>Menunggu Persetujuan</h5>
        <h2>{{ $menunggu ?? 0 }}</h2>
        <span>Surat belum ditandatangani</span>
    </div>

    <div class="stat-card card-red">
        <h5>Ditolak / Revisi</h5>
        <h2>{{ $revisi ?? 0 }}</h2>
        <span>Perlu perbaikan</span>
    </div>

</div>

<div class="chart-box">

    <div class="chart-header">
        <h3>📊 Statistik Surat 7 Hari Terakhir</h3>
        <span class="badge-live">Realtime</span>
    </div>

    <canvas id="barChart"></canvas>

</div>

<div class="info-grid">

    <div class="info-card">
        <h4>📈 Ringkasan Persuratan</h4>

        <div class="info-item">
            <span>Total Surat Masuk</span>
            <strong>{{ $jumlahSuratMasuk }}</strong>
        </div>

        <div class="info-item">
            <span>Total Surat Keluar</span>
            <strong>{{ $jumlahSuratKeluar }}</strong>
        </div>

        <div class="info-item">
            <span>Menunggu Persetujuan</span>
            <strong>{{ $menunggu ?? 0 }}</strong>
        </div>

        <div class="info-item">
            <span>Ditolak/Revisi</span>
            <strong>{{ $revisi ?? 0 }}</strong>
        </div>

    </div>

    <div class="info-card">
        <h4>⚡ Status Sistem</h4>

        <div class="info-item">
            <span>Role Aktif</span>
            <strong>Pejabat</strong>
        </div>

        <div class="info-item">
            <span>Tanggal</span>
            <strong>{{ date('d M Y') }}</strong>
        </div>

        <div class="info-item">
            <span>Data Surat</span>
            <strong>Aktif</strong>
        </div>

        <div class="info-item">
            <span>Monitoring</span>
            <strong>Realtime</strong>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('barChart').getContext('2d');

const gradMasuk = ctx.createLinearGradient(0,0,0,400);
gradMasuk.addColorStop(0,'#4f46e5');
gradMasuk.addColorStop(1,'#60a5fa');

const gradKeluar = ctx.createLinearGradient(0,0,0,400);
gradKeluar.addColorStop(0,'#22c55e');
gradKeluar.addColorStop(1,'#4ade80');

new Chart(ctx,{
    type:'bar',
    data:{
        labels:{!! json_encode($statistik->pluck('tanggal')) !!},
        datasets:[
            {
                label:'Surat Masuk',
                data:{!! json_encode($statistik->pluck('masuk')) !!},
                backgroundColor:gradMasuk,
                borderRadius:15
            },
            {
                label:'Surat Keluar',
                data:{!! json_encode($statistik->pluck('keluar')) !!},
                backgroundColor:gradKeluar,
                borderRadius:15
            }
        ]
    },
    options:{
    responsive:true,
    plugins:{
        legend:{
            position:'top'
        }
    },
    scales:{
        y:{
            beginAtZero:true,
            ticks:{
                stepSize:1,
                callback:function(value){
                    if(Number.isInteger(value)){
                        return value;
                    }
                }
            }
        }
    }
}
});
</script>

@endsection
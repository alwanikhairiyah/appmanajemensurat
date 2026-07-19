@extends('auth.layouts.admin')

@section('content')

<style>
:root{
    --bg:#f4f7ff;
    --card:#ffffffcc;
    --text:#0f172a;
    --muted:#64748b;
    --border:rgba(255,255,255,.6);

    --blue:#4f46e5;
    --blue2:#60a5fa;

    --green:#22c55e;
    --green2:#4ade80;

    --shadow:
        0 20px 40px rgba(15,23,42,.08),
        0 8px 16px rgba(15,23,42,.04);
}

body{
    background:
    radial-gradient(circle at top left,#6366f122,transparent 30%),
    radial-gradient(circle at top right,#06b6d422,transparent 35%),
    radial-gradient(circle at bottom left,#22c55e22,transparent 35%),
    #f6f8fc;
}

.dashboard-header{
    margin-bottom:30px;
}

.dashboard-header h1{
    margin:0;
    font-size:32px;
    font-weight:800;
    color:var(--text);
}

.dashboard-header p{
    margin-top:8px;
    color:var(--muted);
}

.card-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
}

.stat-card{
    position:relative;
    overflow:hidden;

    background:rgba(255,255,255,.75);
    backdrop-filter:blur(18px);

    border:1px solid var(--border);
    border-radius:28px;

    padding:30px;

    box-shadow:var(--shadow);

    transition:.4s ease;

    display:flex;
    justify-content:space-between;
    align-items:center;
}

.stat-card:hover{
    transform:translateY(-8px);
}

.stat-card::before{
    content:'';
    position:absolute;
    width:180px;
    height:180px;
    border-radius:50%;
    top:-70px;
    right:-70px;
    opacity:.15;
}

.stat-card.masuk::before{
    background:linear-gradient(135deg,var(--blue),var(--blue2));
}

.stat-card.keluar::before{
    background:linear-gradient(135deg,var(--green),var(--green2));
}

.stat-title{
    font-size:15px;
    color:var(--muted);
    font-weight:600;
}

.stat-value{
    font-size:52px;
    font-weight:800;
    color:var(--text);
    margin-top:10px;
    line-height:1;
}

.stat-desc{
    margin-top:10px;
    font-size:13px;
    color:var(--muted);
}

.stat-icon{
    width:80px;
    height:80px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:22px;
    font-size:38px;
}

.masuk .stat-icon{
    background:linear-gradient(
        135deg,
        rgba(79,70,229,.15),
        rgba(96,165,250,.15)
    );
}

.keluar .stat-icon{
    background:linear-gradient(
        135deg,
        rgba(34,197,94,.15),
        rgba(74,222,128,.15)
    );
}

.chart-container{
    margin-top:30px;

    background:rgba(255,255,255,.78);
    backdrop-filter:blur(18px);

    border-radius:30px;
    padding:30px;

    border:1px solid var(--border);

    box-shadow:var(--shadow);
}

.section-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.section-title h3{
    margin:0;
    font-size:20px;
    font-weight:700;
    color:var(--text);
}

.section-badge{
    padding:8px 14px;
    border-radius:999px;
    background:#eef2ff;
    color:var(--blue);
    font-size:13px;
    font-weight:600;
}

.table-container{
    margin-top:30px;

    background:rgba(255,255,255,.78);
    backdrop-filter:blur(18px);

    border-radius:30px;
    padding:30px;

    border:1px solid var(--border);

    box-shadow:var(--shadow);
}

.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead th{
    background:#0f172a;
    color:white;
    padding:18px;
    text-align:left;
    font-size:14px;
    font-weight:700;
}

thead th:first-child{
    border-top-left-radius:16px;
}

thead th:last-child{
    border-top-right-radius:16px;
}

tbody td{
    padding:18px;
    border-bottom:1px solid #edf2f7;
}

tbody tr{
    transition:.25s;
}

tbody tr:hover{
    background:#f8fafc;
}

.nomor{
    display:inline-flex;
    align-items:center;
    justify-content:center;

    width:34px;
    height:34px;

    border-radius:10px;

    background:#eef2ff;
    color:#4f46e5;
    font-weight:700;
}

.empty-state{
    text-align:center;
    padding:40px;
    color:var(--muted);
}

canvas#barChart{
    max-height:380px;
}

@media(max-width:768px){

    .dashboard-header h1{
        font-size:24px;
    }

    .stat-value{
        font-size:40px;
    }

    .stat-card{
        padding:22px;
    }

    .chart-container,
    .table-container{
        padding:20px;
    }
}

.table-wrapper{
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
}

table{
    min-width:650px;
}

@media(max-width:768px){

.table-container{
    padding:15px;
}

thead th,
tbody td{
    padding:10px;
    font-size:13px;
}

.nomor{
    width:30px;
    height:30px;
    font-size:13px;
}

.section-title{
    flex-direction:column;
    align-items:flex-start;
    gap:10px;
}

.section-badge{
    font-size:12px;
}

}

.desktop-table{
    display:block;
}

.mobile-card-list{
    display:none;
}

.mobile-card{
    background:#fff;
    padding:20px;
    border-radius:18px;
    margin-bottom:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.mobile-number{
    width:38px;
    height:38px;
    border-radius:50%;
    background:#4f46e5;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:700;
    margin-bottom:15px;
}

.mobile-title{
    font-size:18px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:15px;
    word-break:break-word;
}

.mobile-item{
    display:flex;
    justify-content:space-between;
    gap:10px;
    margin-bottom:12px;
}

.mobile-item strong{
    color:#64748b;
}

.mobile-item span{
    text-align:right;
    word-break:break-word;
}

@media(max-width:768px){

    .desktop-table{
        display:none;
    }

    .mobile-card-list{
        display:block;
    }

    .card-container{
        grid-template-columns:1fr;
    }

    .chart-container{
        padding:18px;
    }

    .chart-container canvas{
        max-height:220px !important;
    }

}

</style>

<div class="dashboard-header">
    <h1>Dashboard Persuratan</h1>
    <p>Ringkasan aktivitas surat masuk dan surat keluar.</p>
</div>

<div class="card-container">

    <div class="stat-card masuk">
        <div>
            <div class="stat-title">Surat Masuk</div>
            <div class="stat-value">{{ $jumlahSuratMasuk }}</div>
            <div class="stat-desc">Total seluruh surat masuk</div>
        </div>

        <div class="stat-icon">
            📥
        </div>
    </div>

    <div class="stat-card keluar">
        <div>
            <div class="stat-title">Surat Keluar</div>
            <div class="stat-value">{{ $jumlahSuratKeluar }}</div>
            <div class="stat-desc">Total seluruh surat keluar</div>
        </div>

        <div class="stat-icon">
            📤
        </div>
    </div>

</div>

<div class="chart-container">

    <div class="section-title">
        <h3>📊 Statistik Surat 7 Hari Terakhir</h3>
        <span class="section-badge">Realtime</span>
    </div>

    <canvas id="barChart"></canvas>

</div>

<div class="desktop-table">

<div class="table-container">

    <div class="section-title">
        <h3>📄 Surat Masuk Terbaru</h3>
        <span class="section-badge">
            {{ $suratTerbaru->count() }} Data
        </span>
    </div>

    @if($suratTerbaru->count() > 0)

    <div class="table-wrapper">
        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Pengirim</th>
                    <th>Tanggal Surat</th>
                </tr>
            </thead>

            <tbody>
                @foreach($suratTerbaru as $index => $surat)
                <tr>
                    <td>
                        <span class="nomor">
                            {{ $index + 1 }}
                        </span>
                    </td>
                    <td>{{ $surat->no_surat }}</td>
                    <td>{{ $surat->asal_surat }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($surat->tgl_surat)->format('d-m-Y') }}
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    @else

    <div class="empty-state">
        Tidak ada surat masuk terbaru.
    </div>

    @endif

</div> {{-- table-container --}}
</div> {{-- desktop-table --}}

<div class="mobile-card-list">

@if($suratTerbaru->count())

@foreach($suratTerbaru as $index => $surat)

<div class="mobile-card">

    <div class="mobile-number">
        {{ $index+1 }}
    </div>

    <div class="mobile-title">
        {{ $surat->no_surat }}
    </div>

    <div class="mobile-item">
        <strong>Pengirim</strong>
        <span>{{ $surat->asal_surat }}</span>
    </div>

    <div class="mobile-item">
        <strong>Tanggal</strong>
        <span>
            {{ \Carbon\Carbon::parse($surat->tgl_surat)->format('d-m-Y') }}
        </span>
    </div>

</div>

@endforeach

@else

<div class="empty-state">
    Tidak ada surat masuk terbaru.
</div>

@endif

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('barChart').getContext('2d');

const gradientMasuk = ctx.createLinearGradient(0,0,0,400);
gradientMasuk.addColorStop(0,'#4f46e5');
gradientMasuk.addColorStop(1,'#93c5fd');

const gradientKeluar = ctx.createLinearGradient(0,0,0,400);
gradientKeluar.addColorStop(0,'#22c55e');
gradientKeluar.addColorStop(1,'#bbf7d0');

new Chart(ctx,{
    type:'bar',
    data:{
        labels:{!! json_encode($statistik->pluck('tanggal')) !!},
        datasets:[
            {
                label:'Surat Masuk',
                data:{!! json_encode($statistik->pluck('masuk')) !!},
                backgroundColor:gradientMasuk,
                borderRadius:12,
                borderSkipped:false,
                barThickness:35
            },
            {
                label:'Surat Keluar',
                data:{!! json_encode($statistik->pluck('keluar')) !!},
                backgroundColor:gradientKeluar,
                borderRadius:12,
                borderSkipped:false,
                barThickness:35
            }
        ]
    },
    options:{
        responsive:true,
        animation:{
            duration:1800,
            easing:'easeOutQuart'
        },
        plugins:{
            legend:{
                position:'top',
                labels:{
                    usePointStyle:true,
                    pointStyle:'circle',
                    padding:20
                }
            }
        },
        scales:{
            y:{
                beginAtZero:true,
                max:20,
                ticks:{
                    stepSize:2
                },
                grid:{
                    color:'#e5e7eb'
                }
            },
            x:{
                grid:{
                    display:false
                }
            }
        }
    }
});
</script>

@endsection

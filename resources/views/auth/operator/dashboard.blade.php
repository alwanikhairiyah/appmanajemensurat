@extends('auth.layouts.operator')

@section('content')

<div class="page-header">
    <h1>Dashboard Operator</h1>
    <p>Monitoring surat masuk dan surat keluar.</p>
</div>

<div class="card-grid">

    <div class="card-stat masuk">

        <div class="card-icon">
            <i class="bi bi-envelope-fill"></i>
        </div>

        <div class="card-info">
            <h2>{{ $totalMasuk }}</h2>
            <p>Total Surat Masuk</p>
        </div>

    </div>

    <div class="card-stat keluar">

        <div class="card-icon">
            <i class="bi bi-send-fill"></i>
        </div>

        <div class="card-info">
            <h2>{{ $totalKeluar }}</h2>
            <p>Total Surat Keluar</p>
        </div>

    </div>

</div>

<div class="chart-section">

    <div class="chart-card">

        <div class="card-header">
            <h3>Aktivitas Surat</h3>
        </div>

        <canvas id="barChart"></canvas>

    </div>

    <div class="chart-card">

        <div class="card-header">
            <h3>Komposisi Surat</h3>
        </div>

        <canvas id="pieChart"></canvas>

    </div>

</div>

<div class="table-grid">

    <div class="table-card">

        <div class="card-header">
            <h3>5 Surat Masuk Terbaru</h3>
        </div>

        <table class="data-table">

            <thead>
                <tr>
                    <th>No Surat</th>
                    <th>Asal Surat</th>
                </tr>
            </thead>

            <tbody>

            @forelse($suratMasukTerbaru as $item)

                <tr>
                    <td>{{ $item->no_surat }}</td>
                    <td>{{ $item->asal_surat }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="2" align="center">
                        Belum ada data
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="table-card">

        <div class="card-header">
            <h3>5 Surat Keluar Terbaru</h3>
        </div>

        <table class="data-table">

            <thead>
                <tr>
                    <th>No Surat</th>
                    <th>Tujuan</th>
                </tr>
            </thead>

            <tbody>

            @forelse($suratKeluarTerbaru as $item)

                <tr>
                    <td>{{ $item->no_surat }}</td>
                    <td>{{ $item->tujuan }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="2" align="center">
                        Belum ada data
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/operator/dashboard.css') }}">
@endpush

@push('scripts')

<script>

const totalMasuk = {{ $totalMasuk }};
const totalKeluar = {{ $totalKeluar }};

const labels = @json($labels);
const dataMasuk = @json($dataMasuk);
const dataKeluar = @json($dataKeluar);

</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/operator/dashboard.js') }}"></script>

@endpush
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@section('content')

@stop
<div class="container-fluid">

    <!-- Welcome -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5>👋 Selamat Datang di Laundry In Aja</h5>
            <p class="mb-0 text-muted">
                Kelola data laundry, transaksi, dan pelanggan dengan mudah & cepat.
            </p>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row mt-3">
        <div class="col-md-3">
            <div class="small-box bg-light shadow-sm">
                <div class="inner">
                    <h3>{{ $totalPelanggan }}</h3>
                    <p>Total Pelanggan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-light shadow-sm">
                <div class="inner">
                    <h3>{{ $totalLayanan }}</h3>
                    <p>Layanan Laundry</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tshirt"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-light shadow-sm">
                <div class="inner">
                    <h3>{{ $totalTransaksi }}</h3>
                    <p>Total Transaksi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-light shadow-sm">
                <div class="inner">
                    <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    <p>Pendapatan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik -->
    <div class="card shadow-sm mt-3">
        <div class="card-header">
            <strong>📊 Grafik Transaksi Bulanan</strong>
        </div>
        <div class="card-body">
            <canvas id="transaksiChart" height="100"></canvas>
        </div>
    </div>

    <!-- Informasi -->
    <div class="card shadow-sm mt-3">
        <div class="card-header">
            <strong>ℹ Informasi</strong>
        </div>
        <div class="card-body">
            <ul>
                <li>Pastikan data pelanggan selalu update</li>
                <li>Cek transaksi setiap hari</li>
                <li>Gunakan layanan sesuai kebutuhan pelanggan</li>
            </ul>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('transaksiChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Januari', 'Februari', 'Maret', 'April'],
        datasets: [{
            label: 'Jumlah Transaksi',
            data: [2, 4, 8, 12],
            borderWidth: 2,
            fill: false
        }]
    }
});
</script>
@endpush

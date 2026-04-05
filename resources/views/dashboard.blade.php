@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="filter-bar">
    <label><i class="fas fa-calendar-alt"></i> Tahun:</label>
    <select class="filter-select" onchange="window.location.href='?tahun='+this.value">
        @foreach($years as $y)
            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
        @endforeach
    </select>
</div>

<!-- Stats -->
<div class="stat-grid animate-in">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-file-contract"></i></div>
        <div class="stat-label">Total Paket RUP</div>
        <div class="stat-value">{{ number_format($stats['total_paket_rup']) }}</div>
        <div class="stat-sub">Pagu: {{ 'Rp ' . number_format($stats['total_pagu_rup'], 0, ',', '.') }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-gavel"></i></div>
        <div class="stat-label">Total Tender</div>
        <div class="stat-value">{{ number_format($stats['total_tender']) }}</div>
        <div class="stat-sub">Kontrak: {{ 'Rp ' . number_format($stats['total_nilai_tender'], 0, ',', '.') }}</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon"><i class="fas fa-handshake"></i></div>
        <div class="stat-label">Total Non Tender</div>
        <div class="stat-value">{{ number_format($stats['total_nontender']) }}</div>
        <div class="stat-sub">Kontrak: {{ 'Rp ' . number_format($stats['total_nilai_nontender'], 0, ',', '.') }}</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="stat-label">Total E-Purchasing</div>
        <div class="stat-value">{{ number_format($stats['total_epurchasing']) }}</div>
        <div class="stat-sub">Nilai: {{ 'Rp ' . number_format($stats['total_nilai_epurchasing'], 0, ',', '.') }}</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-check-double"></i></div>
        <div class="stat-label">Swakelola</div>
        <div class="stat-value">{{ number_format($stats['total_swakelola']) }}</div>
        <div class="stat-sub">Realisasi: {{ 'Rp ' . number_format($stats['total_realisasi_swakelola'], 0, ',', '.') }}</div>
    </div>
</div>

<!-- Charts -->
<div class="chart-grid">
    <div class="chart-card animate-in">
        <h3><i class="fas fa-chart-doughnut"></i> Status Tender</h3>
        <canvas id="chartTenderStatus" height="260"></canvas>
    </div>
    <div class="chart-card animate-in">
        <h3><i class="fas fa-chart-bar"></i> Jenis Pengadaan Tender</h3>
        <canvas id="chartTenderJenis" height="260"></canvas>
    </div>
    <div class="chart-card animate-in">
        <h3><i class="fas fa-chart-pie"></i> Status Non Tender</h3>
        <canvas id="chartNontenderStatus" height="260"></canvas>
    </div>
    <div class="chart-card animate-in" style="grid-column: span 1;">
        <h3><i class="fas fa-building"></i> Top 10 Satker (by Pagu)</h3>
        <canvas id="chartTopSatker" height="300"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const colors = ['#00d4ff','#7b2ff7','#00ff88','#ff8c00','#ff3d71','#ff6bc1','#36a2eb','#ffce56','#4bc0c0','#9966ff'];

    // Tender Status
    new Chart(document.getElementById('chartTenderStatus'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($tenderByStatus->keys()) !!},
            datasets: [{
                data: {!! json_encode($tenderByStatus->values()) !!},
                backgroundColor: colors,
                borderWidth: 0,
                spacing: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, pointStyle: 'circle' } }
            },
            cutout: '65%',
        }
    });

    // Tender by Jenis
    new Chart(document.getElementById('chartTenderJenis'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($tenderByJenis->keys()) !!},
            datasets: [{
                label: 'Jumlah Paket',
                data: {!! json_encode($tenderByJenis->values()) !!},
                backgroundColor: 'rgba(0, 212, 255, 0.6)',
                borderColor: '#00d4ff',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.03)' } }, x: { grid: { display: false } } }
        }
    });

    // Non Tender Status
    new Chart(document.getElementById('chartNontenderStatus'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($nontenderByStatus->keys()) !!},
            datasets: [{
                data: {!! json_encode($nontenderByStatus->values()) !!},
                backgroundColor: colors.slice(2),
                borderWidth: 0,
                spacing: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, pointStyle: 'circle' } } },
            cutout: '65%',
        }
    });

    // Top Satker
    const satkerData = @json($topSatker);
    new Chart(document.getElementById('chartTopSatker'), {
        type: 'bar',
        data: {
            labels: satkerData.map(s => s.nama_satker ? (s.nama_satker.length > 30 ? s.nama_satker.substring(0,30)+'...' : s.nama_satker) : '-'),
            datasets: [{
                label: 'Total Pagu',
                data: satkerData.map(s => s.total_pagu),
                backgroundColor: 'rgba(123, 47, 247, 0.5)',
                borderColor: '#7b2ff7',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) { return formatRupiah(ctx.raw); }
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: 'rgba(255,255,255,0.03)' },
                    ticks: { callback: v => 'Rp ' + (v/1000000000).toFixed(1) + 'M' }
                },
                y: { grid: { display: false } }
            }
        }
    });
</script>
@endsection

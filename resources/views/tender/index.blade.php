@extends('layouts.app')
@section('title', 'Tender')
@section('page-title', 'Data Tender')

@section('content')
<div class="filter-bar">
    <label><i class="fas fa-calendar-alt"></i> Tahun:</label>
    <select class="filter-select" onchange="window.location.href='?tahun='+this.value+'&tab={{ $tab }}'">
        @foreach($years as $y)
            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
        @endforeach
    </select>
    <form action="" method="GET" style="display:flex;gap:8px;margin-left:auto">
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="search" class="filter-input" placeholder="Cari nama paket / satker..." value="{{ $search }}">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
    </form>
</div>

<!-- Stats -->
<div class="stat-grid animate-in">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-bullhorn"></i></div>
        <div class="stat-label">Pengumuman</div>
        <div class="stat-value">{{ number_format($stats['total_pengumuman']) }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-file-signature"></i></div>
        <div class="stat-label">Kontrak</div>
        <div class="stat-value">{{ number_format($stats['total_kontrak']) }}</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-label">Selesai</div>
        <div class="stat-value">{{ number_format($stats['total_selesai']) }}</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-label">Total Pagu</div>
        <div class="stat-value" style="font-size:1.1rem">Rp {{ number_format($stats['total_pagu'], 0, ',', '.') }}</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-coins"></i></div>
        <div class="stat-label">Total Nilai Kontrak</div>
        <div class="stat-value" style="font-size:1.1rem">Rp {{ number_format($stats['total_nilai_kontrak'], 0, ',', '.') }}</div>
    </div>
</div>

<!-- Charts -->
<div class="chart-grid">
    <div class="chart-card"><h3><i class="fas fa-chart-doughnut"></i> Status Tender</h3><canvas id="chartStatus" height="220"></canvas></div>
    <div class="chart-card"><h3><i class="fas fa-chart-bar"></i> Jenis Pengadaan</h3><canvas id="chartJenis" height="220"></canvas></div>
    <div class="chart-card"><h3><i class="fas fa-chart-pie"></i> Metode Pemilihan</h3><canvas id="chartMetode" height="220"></canvas></div>
</div>

<!-- Tabs -->
<div class="tab-nav">
    <a href="?tahun={{ $tahun }}&tab=pengumuman" class="tab-link {{ $tab=='pengumuman'?'active':'' }}">Pengumuman</a>
    <a href="?tahun={{ $tahun }}&tab=kontrak" class="tab-link {{ $tab=='kontrak'?'active':'' }}">Kontrak</a>
    <a href="?tahun={{ $tahun }}&tab=selesai" class="tab-link {{ $tab=='selesai'?'active':'' }}">Selesai</a>
</div>

<!-- Data Table -->
<div class="data-card">
    <div class="data-card-header">
        <h3><i class="fas fa-table"></i> Data Tender - {{ ucfirst($tab) }}</h3>
        @include('partials.export-buttons', ['type' => 'tender_'.$tab, 'tahun' => $tahun])
    </div>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                @if($tab == 'pengumuman')
                <tr>
                    <th>No</th><th>Kode Tender</th><th>Nama Paket</th><th>Satker</th>
                    <th>Jenis</th><th>Metode</th><th class="text-right">Pagu</th>
                    <th class="text-right">HPS</th><th>Status</th>
                </tr>
                @elseif($tab == 'kontrak')
                <tr>
                    <th>No</th><th>Kode Tender</th><th>Nama Paket</th><th>Satker</th>
                    <th>Jenis Kontrak</th><th class="text-right">Nilai Kontrak</th><th>Status</th>
                </tr>
                @else
                <tr>
                    <th>No</th><th>Kode Tender</th><th>Satker</th>
                    <th class="text-right">Pagu</th><th class="text-right">HPS</th>
                    <th class="text-right">Nilai Kontrak</th><th class="text-right">Nilai Negosiasi</th>
                </tr>
                @endif
            </thead>
            <tbody>
                @forelse($data as $i => $row)
                <tr>
                    @if($tab == 'pengumuman')
                    <td>{{ $data->firstItem() + $i }}</td>
                    <td><code style="font-size:0.72rem">{{ $row->kd_tender }}</code></td>
                    <td class="text-truncate" title="{{ $row->nama_paket }}">{{ $row->nama_paket }}</td>
                    <td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td>{{ $row->jenis_pengadaan }}</td>
                    <td>{{ $row->mtd_pemilihan }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu, 0, ',', '.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->hps, 0, ',', '.') }}</td>
                    <td><span class="status-badge status-process">{{ $row->status_tender }}</span></td>
                    @elseif($tab == 'kontrak')
                    <td>{{ $data->firstItem() + $i }}</td>
                    <td><code style="font-size:0.72rem">{{ $row->kd_tender }}</code></td>
                    <td class="text-truncate" title="{{ $row->nama_paket }}">{{ $row->nama_paket }}</td>
                    <td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td>{{ $row->jenis_kontrak }}</td>
                    <td class="text-right rupiah">{{ number_format($row->nilai_kontrak, 0, ',', '.') }}</td>
                    <td><span class="status-badge status-active">{{ $row->status_kontrak }}</span></td>
                    @else
                    <td>{{ $data->firstItem() + $i }}</td>
                    <td><code style="font-size:0.72rem">{{ $row->kd_tender }}</code></td>
                    <td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu, 0, ',', '.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->hps, 0, ',', '.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->nilai_kontrak, 0, ',', '.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->nilai_negosiasi, 0, ',', '.') }}</td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="10" class="text-center" style="padding:40px;color:#5a6478">Belum ada data. Silakan sync data terlebih dahulu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $data->links('partials.pagination') }}
</div>
@endsection

@section('scripts')
<script>
const colors = ['#00d4ff','#7b2ff7','#00ff88','#ff8c00','#ff3d71','#ff6bc1','#36a2eb','#ffce56','#4bc0c0','#9966ff'];
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: { labels: {!! json_encode($byStatus->keys()) !!}, datasets: [{ data: {!! json_encode($byStatus->values()) !!}, backgroundColor: colors, borderWidth: 0 }] },
    options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 12 } } } }
});
new Chart(document.getElementById('chartJenis'), {
    type: 'bar',
    data: { labels: {!! json_encode($byJenis->keys()) !!}, datasets: [{ data: {!! json_encode($byJenis->values()) !!}, backgroundColor: 'rgba(0,212,255,0.5)', borderColor: '#00d4ff', borderWidth: 1, borderRadius: 6 }] },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true }, x: { grid: { display: false } } } }
});
new Chart(document.getElementById('chartMetode'), {
    type: 'doughnut',
    data: { labels: {!! json_encode($byMetode->keys()) !!}, datasets: [{ data: {!! json_encode($byMetode->values()) !!}, backgroundColor: colors.slice(3), borderWidth: 0 }] },
    options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 12 } } } }
});
</script>
@endsection

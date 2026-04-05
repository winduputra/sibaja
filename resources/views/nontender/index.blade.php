@extends('layouts.app')
@section('title', 'Non Tender')
@section('page-title', 'Data Non Tender')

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

<div class="stat-grid animate-in">
    <div class="stat-card blue"><div class="stat-icon"><i class="fas fa-bullhorn"></i></div><div class="stat-label">Pengumuman</div><div class="stat-value">{{ number_format($stats['total_pengumuman']) }}</div></div>
    <div class="stat-card green"><div class="stat-icon"><i class="fas fa-file-signature"></i></div><div class="stat-label">Kontrak</div><div class="stat-value">{{ number_format($stats['total_kontrak']) }}</div></div>
    <div class="stat-card purple"><div class="stat-icon"><i class="fas fa-check-circle"></i></div><div class="stat-label">Selesai</div><div class="stat-value">{{ number_format($stats['total_selesai']) }}</div></div>
    <div class="stat-card orange"><div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div><div class="stat-label">Total Pagu</div><div class="stat-value" style="font-size:1.1rem">Rp {{ number_format($stats['total_pagu'], 0, ',', '.') }}</div></div>
</div>

<div class="chart-grid">
    <div class="chart-card"><h3><i class="fas fa-chart-doughnut"></i> Status Non Tender</h3><canvas id="c1" height="220"></canvas></div>
    <div class="chart-card"><h3><i class="fas fa-chart-bar"></i> Jenis Pengadaan</h3><canvas id="c2" height="220"></canvas></div>
</div>

<div class="tab-nav">
    <a href="?tahun={{ $tahun }}&tab=pengumuman" class="tab-link {{ $tab=='pengumuman'?'active':'' }}">Pengumuman</a>
    <a href="?tahun={{ $tahun }}&tab=kontrak" class="tab-link {{ $tab=='kontrak'?'active':'' }}">Kontrak</a>
    <a href="?tahun={{ $tahun }}&tab=selesai" class="tab-link {{ $tab=='selesai'?'active':'' }}">Selesai</a>
    <a href="?tahun={{ $tahun }}&tab=pencatatan" class="tab-link {{ $tab=='pencatatan'?'active':'' }}">Pencatatan</a>
</div>

<div class="data-card">
    <div class="data-card-header">
        <h3><i class="fas fa-table"></i> Data Non Tender - {{ ucfirst($tab) }}</h3>
        @php $exportType = $tab == 'pencatatan' ? 'pencatatan_nontender' : 'nontender_'.$tab; @endphp
        @include('partials.export-buttons', ['type' => $exportType, 'tahun' => $tahun])
    </div>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                @if($tab == 'pengumuman')
                <tr><th>No</th><th>Kode</th><th>Nama Paket</th><th>Satker</th><th>Jenis</th><th>Metode</th><th class="text-right">Pagu</th><th class="text-right">HPS</th><th>Status</th></tr>
                @elseif($tab == 'kontrak')
                <tr><th>No</th><th>Kode</th><th>Nama Paket</th><th>Satker</th><th>Metode</th><th class="text-right">Nilai Kontrak</th><th>Status</th></tr>
                @elseif($tab == 'selesai')
                <tr><th>No</th><th>Kode</th><th>Nama Paket</th><th>Satker</th><th class="text-right">Pagu</th><th class="text-right">Nilai Kontrak</th><th class="text-right">Nilai Negosiasi</th></tr>
                @else
                <tr><th>No</th><th>Kode</th><th>Nama Paket</th><th>Satker</th><th class="text-right">Pagu</th><th class="text-right">Realisasi</th><th>Jenis</th></tr>
                @endif
            </thead>
            <tbody>
                @forelse($data as $i => $row)
                <tr>
                    @if($tab == 'pengumuman')
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_nontender }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td>{{ $row->jenis_pengadaan }}</td><td>{{ $row->mtd_pemilihan }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu,0,',','.') }}</td><td class="text-right rupiah">{{ number_format($row->hps,0,',','.') }}</td>
                    <td><span class="status-badge status-process">{{ $row->status_nontender }}</span></td>
                    @elseif($tab == 'kontrak')
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_nontender }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td>{{ $row->mtd_pengadaan }}</td><td class="text-right rupiah">{{ number_format($row->nilai_kontrak,0,',','.') }}</td>
                    <td><span class="status-badge status-active">{{ $row->status_kontrak }}</span></td>
                    @elseif($tab == 'selesai')
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_nontender }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu,0,',','.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->nilai_kontrak,0,',','.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->nilai_negosiasi,0,',','.') }}</td>
                    @else
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_nontender_pct }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu,0,',','.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->nilai_realisasi,0,',','.') }}</td>
                    <td>{{ $row->jenis_realisasi }}</td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="10" class="text-center" style="padding:40px;color:#5a6478">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $data->links('partials.pagination') }}
</div>
@endsection

@section('scripts')
<script>
const colors = ['#00d4ff','#7b2ff7','#00ff88','#ff8c00','#ff3d71','#ff6bc1','#36a2eb','#ffce56'];
new Chart(document.getElementById('c1'), { type: 'doughnut', data: { labels: {!! json_encode($byStatus->keys()) !!}, datasets: [{ data: {!! json_encode($byStatus->values()) !!}, backgroundColor: colors, borderWidth: 0 }] }, options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 10 } } } } });
new Chart(document.getElementById('c2'), { type: 'bar', data: { labels: {!! json_encode($byJenis->keys()) !!}, datasets: [{ data: {!! json_encode($byJenis->values()) !!}, backgroundColor: 'rgba(123,47,247,0.5)', borderColor: '#7b2ff7', borderWidth: 1, borderRadius: 6 }] }, options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } } });
</script>
@endsection

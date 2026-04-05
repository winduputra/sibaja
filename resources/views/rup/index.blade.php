@extends('layouts.app')
@section('title', 'RUP')
@section('page-title', 'Rencana Umum Pengadaan')

@section('content')
<div class="filter-bar">
    <label><i class="fas fa-calendar-alt"></i> Tahun:</label>
    <select class="filter-select" onchange="window.location.href='?tahun='+this.value+'&tab={{ $tab }}'">
        @foreach($years as $y) <option value="{{ $y }}" {{ $tahun==$y?'selected':'' }}>{{ $y }}</option> @endforeach
    </select>
    <form action="" method="GET" style="display:flex;gap:8px;margin-left:auto">
        <input type="hidden" name="tahun" value="{{ $tahun }}"><input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="search" class="filter-input" placeholder="Cari nama paket / satker..." value="{{ $search }}">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
    </form>
</div>

<div class="stat-grid animate-in">
    <div class="stat-card blue"><div class="stat-icon"><i class="fas fa-boxes"></i></div><div class="stat-label">Paket Penyedia</div><div class="stat-value">{{ number_format($stats['total_penyedia']) }}</div><div class="stat-sub">Pagu: Rp {{ number_format($stats['total_pagu_penyedia'],0,',','.') }}</div></div>
    <div class="stat-card green"><div class="stat-icon"><i class="fas fa-people-carry"></i></div><div class="stat-label">Paket Swakelola</div><div class="stat-value">{{ number_format($stats['total_swakelola']) }}</div><div class="stat-sub">Pagu: Rp {{ number_format($stats['total_pagu_swakelola'],0,',','.') }}</div></div>
    <div class="stat-card purple"><div class="stat-icon"><i class="fas fa-building"></i></div><div class="stat-label">Total Satker</div><div class="stat-value">{{ number_format($stats['total_satker']) }}</div></div>
    <div class="stat-card orange"><div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div><div class="stat-label">Total Pagu</div><div class="stat-value" style="font-size:1.1rem">Rp {{ number_format($stats['total_pagu_penyedia']+$stats['total_pagu_swakelola'],0,',','.') }}</div></div>
</div>

<div class="chart-grid">
    <div class="chart-card"><h3><i class="fas fa-chart-bar"></i> Per Jenis Pengadaan</h3><canvas id="c1" height="220"></canvas></div>
    <div class="chart-card"><h3><i class="fas fa-chart-doughnut"></i> Per Metode Pengadaan</h3><canvas id="c2" height="220"></canvas></div>
</div>

<div class="tab-nav">
    <a href="?tahun={{ $tahun }}&tab=penyedia" class="tab-link {{ $tab=='penyedia'?'active':'' }}">Penyedia</a>
    <a href="?tahun={{ $tahun }}&tab=swakelola" class="tab-link {{ $tab=='swakelola'?'active':'' }}">Swakelola</a>
</div>

<div class="data-card">
    <div class="data-card-header">
        <h3><i class="fas fa-table"></i> RUP - {{ ucfirst($tab) }}</h3>
        @include('partials.export-buttons', ['type' => 'rup_'.$tab, 'tahun' => $tahun])
    </div>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                @if($tab == 'penyedia')
                <tr><th>No</th><th>KD RUP</th><th>Nama Paket</th><th>Satker</th><th>Jenis</th><th>Metode</th><th class="text-right">Pagu</th><th>Tipe</th></tr>
                @else
                <tr><th>No</th><th>KD RUP</th><th>Nama Paket</th><th>Satker</th><th class="text-right">Pagu</th><th>Tgl Pengumuman</th></tr>
                @endif
            </thead>
            <tbody>
                @forelse($data as $i => $row)
                <tr>
                    @if($tab == 'penyedia')
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_rup }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td>{{ $row->jenis_pengadaan }}</td><td>{{ $row->metode_pengadaan }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu,0,',','.') }}</td><td>{{ $row->tipe_paket }}</td>
                    @else
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_rup }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu,0,',','.') }}</td>
                    <td>{{ $row->tgl_pengumuman_paket }}</td>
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
const jenisData = @json($byJenis);
new Chart(document.getElementById('c1'), { type: 'bar', data: { labels: jenisData.map(j=>j.jenis_pengadaan||'-'), datasets: [{ label: 'Jumlah', data: jenisData.map(j=>j.total), backgroundColor: 'rgba(0,212,255,0.5)', borderRadius: 6 }] }, options: { responsive: true, plugins: { legend: { display: false } } } });
new Chart(document.getElementById('c2'), { type: 'doughnut', data: { labels: {!! json_encode($byMetode->keys()) !!}, datasets: [{ data: {!! json_encode($byMetode->values()) !!}, backgroundColor: colors, borderWidth: 0 }] }, options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 10 } } } } });
</script>
@endsection

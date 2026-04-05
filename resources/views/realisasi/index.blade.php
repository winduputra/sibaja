@extends('layouts.app')
@section('title', 'Realisasi')
@section('page-title', 'Realisasi Pengadaan')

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
    <div class="stat-card blue"><div class="stat-icon"><i class="fas fa-tasks"></i></div><div class="stat-label">Total Swakelola</div><div class="stat-value">{{ number_format($stats['total_swakelola']) }}</div></div>
    <div class="stat-card green"><div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div><div class="stat-label">Total Pagu Swakelola</div><div class="stat-value" style="font-size:1.1rem">Rp {{ number_format($stats['total_pagu_swakelola'],0,',','.') }}</div></div>
    <div class="stat-card purple"><div class="stat-icon"><i class="fas fa-chart-line"></i></div><div class="stat-label">Realisasi Swakelola</div><div class="stat-value" style="font-size:1.1rem">Rp {{ number_format($stats['total_realisasi_swakelola'],0,',','.') }}</div></div>
    <div class="stat-card orange"><div class="stat-icon"><i class="fas fa-receipt"></i></div><div class="stat-label">Realisasi Non Tender</div><div class="stat-value" style="font-size:1.1rem">Rp {{ number_format($stats['total_realisasi_nt'],0,',','.') }}</div></div>
</div>

<div class="chart-grid">
    <div class="chart-card"><h3><i class="fas fa-chart-bar"></i> Per Tipe Swakelola</h3><canvas id="c1" height="220"></canvas></div>
</div>

<div class="tab-nav">
    <a href="?tahun={{ $tahun }}&tab=swakelola" class="tab-link {{ $tab=='swakelola'?'active':'' }}">Swakelola</a>
    <a href="?tahun={{ $tahun }}&tab=realisasi" class="tab-link {{ $tab=='realisasi'?'active':'' }}">Detail Realisasi</a>
    <a href="?tahun={{ $tahun }}&tab=pencatatan_nt" class="tab-link {{ $tab=='pencatatan_nt'?'active':'' }}">Pencatatan NT</a>
</div>

<div class="data-card">
    <div class="data-card-header">
        <h3><i class="fas fa-table"></i> Realisasi - {{ ucfirst(str_replace('_', ' ', $tab)) }}</h3>
        @php $exportType = $tab == 'pencatatan_nt' ? 'pencatatan_nontender' : ($tab == 'realisasi' ? 'swakelola_realisasi' : 'swakelola'); @endphp
        @include('partials.export-buttons', ['type' => $exportType, 'tahun' => $tahun])
    </div>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                @if($tab == 'swakelola')
                <tr><th>No</th><th>Kode</th><th>Nama Paket</th><th>Satker</th><th>Tipe</th><th class="text-right">Pagu</th><th class="text-right">Realisasi</th><th>Status</th></tr>
                @elseif($tab == 'realisasi')
                <tr><th>No</th><th>Kode</th><th>Jenis</th><th class="text-right">Nilai Realisasi</th><th>Tgl Realisasi</th><th>Keterangan</th></tr>
                @else
                <tr><th>No</th><th>Kode</th><th>Nama Paket</th><th>Satker</th><th class="text-right">Pagu</th><th class="text-right">Realisasi</th><th>Jenis</th></tr>
                @endif
            </thead>
            <tbody>
                @forelse($data as $i => $row)
                <tr>
                    @if($tab == 'swakelola')
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_swakelola_pct }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td>{{ $row->tipe_swakelola_nama }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu,0,',','.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->total_realisasi,0,',','.') }}</td>
                    <td><span class="status-badge status-active">{{ $row->status_swakelola_pct }}</span></td>
                    @elseif($tab == 'realisasi')
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_swakelola_pct }}</code></td>
                    <td>{{ $row->jenis_realisasi }}</td>
                    <td class="text-right rupiah">{{ number_format($row->nilai_realisasi,0,',','.') }}</td>
                    <td>{{ $row->tgl_realisasi }}</td><td class="text-truncate">{{ $row->ket_realisasi }}</td>
                    @else
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_nontender_pct }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td class="text-right rupiah">{{ number_format($row->pagu,0,',','.') }}</td>
                    <td class="text-right rupiah">{{ number_format($row->nilai_realisasi,0,',','.') }}</td><td>{{ $row->jenis_realisasi }}</td>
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
const tipeData = @json($byTipe);
const colors = ['#00d4ff','#7b2ff7','#00ff88','#ff8c00','#ff3d71'];
new Chart(document.getElementById('c1'), { type: 'bar', data: { labels: tipeData.map(t=>t.tipe_swakelola_nama||'-'), datasets: [{ label: 'Jumlah', data: tipeData.map(t=>t.total), backgroundColor: 'rgba(0,255,136,0.5)', borderRadius: 6 }] }, options: { responsive: true, plugins: { legend: { display: false } } } });
</script>
@endsection

@extends('layouts.app')
@section('title', 'E-Purchasing')
@section('page-title', 'E-Purchasing (E-Katalog)')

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
    <div class="stat-card blue"><div class="stat-icon"><i class="fas fa-shopping-cart"></i></div><div class="stat-label">E-Katalog V6</div><div class="stat-value">{{ number_format($stats['total_v6']) }}</div><div class="stat-sub">Nilai: Rp {{ number_format($stats['total_nilai_v6'],0,',','.') }}</div></div>
    <div class="stat-card purple"><div class="stat-icon"><i class="fas fa-archive"></i></div><div class="stat-label">E-Katalog V5 (Archive)</div><div class="stat-value">{{ number_format($stats['total_v5']) }}</div><div class="stat-sub">Nilai: Rp {{ number_format($stats['total_nilai_v5'],0,',','.') }}</div></div>
    <div class="stat-card green"><div class="stat-icon"><i class="fas fa-coins"></i></div><div class="stat-label">Total Nilai</div><div class="stat-value" style="font-size:1.1rem">Rp {{ number_format($stats['total_nilai_v6']+$stats['total_nilai_v5'],0,',','.') }}</div></div>
</div>

<div class="chart-grid">
    <div class="chart-card"><h3><i class="fas fa-chart-doughnut"></i> Status E-Katalog V6</h3><canvas id="c1" height="220"></canvas></div>
</div>

<div class="tab-nav">
    <a href="?tahun={{ $tahun }}&tab=v6" class="tab-link {{ $tab=='v6'?'active':'' }}">E-Katalog V6</a>
    <a href="?tahun={{ $tahun }}&tab=v5" class="tab-link {{ $tab=='v5'?'active':'' }}">E-Katalog V5 (Archive)</a>
</div>

<div class="data-card">
    <div class="data-card-header">
        <h3><i class="fas fa-table"></i> {{ $tab == 'v6' ? 'E-Katalog V6' : 'E-Katalog V5 (Archive)' }}</h3>
        @include('partials.export-buttons', ['type' => 'ekatalog_'.$tab, 'tahun' => $tahun])
    </div>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                @if($tab == 'v6')
                <tr><th>No</th><th>Order ID</th><th>Paket RUP</th><th>Satker</th><th class="text-right">Total</th><th>Qty</th><th>Status</th><th>Tgl Order</th></tr>
                @else
                <tr><th>No</th><th>KD Paket</th><th>Nama Paket</th><th>Satker</th><th class="text-right">Total Harga</th><th>Status</th><th>Tahun Anggaran</th></tr>
                @endif
            </thead>
            <tbody>
                @forelse($data as $i => $row)
                <tr>
                    @if($tab == 'v6')
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->order_id }}</code></td>
                    <td class="text-truncate">{{ $row->rup_name }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td class="text-right rupiah">{{ number_format($row->total,0,',','.') }}</td><td class="text-center">{{ $row->total_qty }}</td>
                    <td><span class="status-badge {{ in_array($row->status,['COMPLETED'])?'status-done':(in_array($row->status,['ON_PROCESS','ON_ADDENDUM'])?'status-process':'status-active') }}">{{ $row->status }}</span></td>
                    <td>{{ $row->order_date }}</td>
                    @else
                    <td>{{ $data->firstItem()+$i }}</td><td><code style="font-size:0.72rem">{{ $row->kd_paket }}</code></td>
                    <td class="text-truncate">{{ $row->nama_paket }}</td><td class="text-truncate">{{ $row->nama_satker }}</td>
                    <td class="text-right rupiah">{{ number_format($row->total_harga,0,',','.') }}</td>
                    <td><span class="status-badge status-process">{{ $row->paket_status_str }}</span></td>
                    <td>{{ $row->tahun_anggaran }}</td>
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
const colors = ['#00d4ff','#7b2ff7','#00ff88','#ff8c00','#ff3d71','#ff6bc1'];
new Chart(document.getElementById('c1'), { type: 'doughnut', data: { labels: {!! json_encode($v6ByStatus->keys()) !!}, datasets: [{ data: {!! json_encode($v6ByStatus->values()) !!}, backgroundColor: colors, borderWidth: 0 }] }, options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 10 } } } } });
</script>
@endsection

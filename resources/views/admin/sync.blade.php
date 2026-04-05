@extends('layouts.app')
@section('title', 'Sync Data')
@section('page-title', 'Sync Data API')

@section('content')
<div class="stat-grid animate-in" style="margin-bottom:30px">
    <div class="data-card" style="padding:24px">
        <h3 style="margin-bottom:16px"><i class="fas fa-sync-alt" style="color:#00d4ff"></i> Trigger Sync Manual</h3>
        <form action="{{ route('admin.sync.run') }}" method="POST" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end">
            @csrf
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">API Group</label>
                <select name="group" class="filter-select">
                    <option value="all">Semua API</option>
                    <option value="rup">RUP</option>
                    <option value="tender">Tender</option>
                    <option value="nontender">Non Tender</option>
                    <option value="swakelola">Swakelola</option>
                    <option value="ekatalog">E-Katalog</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="filter-select">
                    @for($y = 2025; $y <= date('Y')+1; $y++)
                        <option value="{{ $y }}" {{ $y == env('INAPROC_TAHUN', 2026) ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="btn btn-primary" onclick="this.innerHTML='<i class=\'fas fa-spinner fa-spin\'></i> Syncing...';this.disabled=true;this.form.submit()">
                <i class="fas fa-play"></i> Jalankan Sync
            </button>
        </form>
        <p style="font-size:0.75rem;color:#5a6478;margin-top:12px">
            <i class="fas fa-info-circle"></i> Sync otomatis berjalan setiap 6 jam via Laravel Scheduler. Gunakan fitur ini untuk sync manual.
        </p>
    </div>
</div>

<div class="data-card">
    <div class="data-card-header"><h3><i class="fas fa-history" style="color:#7b2ff7"></i> Log Sync</h3></div>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead><tr><th>API</th><th>Status</th><th>Synced</th><th>Skipped</th><th>Tahun</th><th>Mulai</th><th>Selesai</th><th>Error</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="font-weight:600">{{ $log->api_name }}</td>
                    <td>
                        @if($log->status == 'success') <span class="status-badge status-active">Success</span>
                        @elseif($log->status == 'running') <span class="status-badge status-process">Running</span>
                        @else <span class="status-badge status-cancel">Failed</span>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($log->records_synced) }}</td>
                    <td class="text-center">{{ number_format($log->records_skipped) }}</td>
                    <td class="text-center">{{ $log->tahun }}</td>
                    <td style="font-size:0.72rem">{{ $log->started_at?->format('d/m/Y H:i:s') }}</td>
                    <td style="font-size:0.72rem">{{ $log->completed_at?->format('d/m/Y H:i:s') }}</td>
                    <td class="text-truncate" style="max-width:200px;color:#ff3d71;font-size:0.72rem">{{ $log->error_message }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center" style="padding:40px;color:#5a6478">Belum ada log sync.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $logs->links('partials.pagination') }}
</div>
@endsection

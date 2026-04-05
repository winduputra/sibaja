@auth
    <div class="export-bar">
        <a href="{{ route('export.pdf', $type) }}?tahun={{ $tahun }}" class="btn btn-outline btn-sm" title="Export PDF">
            <i class="fas fa-file-pdf"></i> PDF
        </a>
        <a href="{{ route('export.excel', $type) }}?tahun={{ $tahun }}" class="btn btn-outline btn-sm" title="Export Excel">
            <i class="fas fa-file-excel"></i> Excel
        </a>
    </div>
@else
    <div class="export-bar">
        <span class="btn btn-outline btn-sm login-required" style="opacity:0.5;cursor:not-allowed">
            <i class="fas fa-file-pdf"></i> PDF
        </span>
        <span class="btn btn-outline btn-sm login-required" style="opacity:0.5;cursor:not-allowed">
            <i class="fas fa-file-excel"></i> Excel
        </span>
    </div>
@endauth

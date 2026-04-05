@extends('layouts.app')
@section('title', 'Pengaturan API')
@section('page-title', 'Pengaturan API')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    <div class="data-card" style="margin-bottom:24px">
        <div class="data-card-header"><h3><i class="fas fa-key" style="color:#ff8c00"></i> Konfigurasi API</h3></div>
        <div style="padding:24px">
            <div class="form-group">
                <label class="form-label">Bearer Token</label>
                <input type="text" name="bearer_token" class="form-input" value="{{ $settings['bearer_token'] }}" required>
                <small style="color:#5a6478;font-size:0.72rem">Token autentikasi untuk akses API INAPROC</small>
            </div>
            <div class="form-group">
                <label class="form-label">Base URL API</label>
                <input type="url" name="base_url" class="form-input" value="{{ $settings['base_url'] }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kode KLPD</label>
                <input type="text" name="kode_klpd" class="form-input" value="{{ $settings['kode_klpd'] }}">
            </div>
            <div style="margin-top:20px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
            </div>
        </div>
    </div>
</form>

<div class="data-card">
    <div class="data-card-header"><h3><i class="fas fa-link" style="color:#00d4ff"></i> Endpoint API</h3></div>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead><tr><th>Nama API</th><th>Endpoint</th><th>Full URL</th></tr></thead>
            <tbody>
                @foreach($apiEndpoints as $name => $endpoint)
                <tr>
                    <td style="font-weight:600">{{ $name }}</td>
                    <td><code style="font-size:0.72rem;color:#00d4ff">{{ $endpoint }}</code></td>
                    <td style="font-size:0.72rem;color:#5a6478">{{ $settings['base_url'] }}{{ $endpoint }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

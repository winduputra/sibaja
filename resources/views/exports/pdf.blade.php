<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>SIBAJA - {{ $title }} - {{ $tahun }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1a73e8; padding-bottom: 15px; }
        .header h1 { font-size: 16px; margin: 0; color: #1a73e8; }
        .header h2 { font-size: 12px; margin: 3px 0; font-weight: normal; }
        .header p { font-size: 9px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a73e8; color: #fff; padding: 6px 8px; text-align: left; font-size: 9px; }
        td { padding: 5px 8px; border-bottom: 1px solid #eee; font-size: 9px; }
        tr:nth-child(even) { background: #f8f9fa; }
        .text-right { text-align: right; }
        .footer { margin-top: 20px; text-align: center; font-size: 8px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SIBAJA - Sistem Informasi Pengadaan Barang dan Jasa</h1>
        <h2>{{ $title }} - Tahun {{ $tahun }}</h2>
        <p>Biro Pengadaan Barang dan Jasa - Pemerintah Provinsi Lampung | Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        @if($data->isNotEmpty())
        <thead>
            <tr>
                <th>No</th>
                @php
                    $columns = collect($data->first()->toArray())->keys()->filter(fn($k) => !in_array($k, ['id','created_at','updated_at']))->values();
                @endphp
                @foreach($columns as $col)
                    <th>{{ ucwords(str_replace('_', ' ', $col)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                @foreach($columns as $col)
                    <td class="{{ is_numeric($row->$col) && $row->$col > 1000 ? 'text-right' : '' }}">
                        @if(is_numeric($row->$col) && $row->$col > 1000)
                            {{ number_format($row->$col, 0, ',', '.') }}
                        @else
                            {{ $row->$col }}
                        @endif
                    </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
        @else
            <tr><td colspan="20" style="text-align:center;padding:30px">Tidak ada data</td></tr>
        @endif
    </table>

    <div class="footer">
        <p>Dokumen ini digenerate otomatis oleh SIBAJA &copy; {{ date('Y') }} Pemprov Lampung</p>
    </div>
</body>
</html>

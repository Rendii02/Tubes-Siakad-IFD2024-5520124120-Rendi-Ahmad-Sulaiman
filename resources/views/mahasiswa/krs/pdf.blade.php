<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>KRS - {{ $user->name ?? 'Mahasiswa' }}</title>
    <style>
        body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .right { text-align: right; }
        .small { font-size: 11px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Kartu Rencana Studi (KRS)</h2>
        <div class="small">Nama: {{ $user->name ?? '-' }} | NPM: {{ $user->npm ?? '-' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 15%">Kode</th>
                <th>Nama Mata Kuliah</th>
                <th style="width: 10%">SKS</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($krs as $item)
                @php $sks = $item->matakuliah->sks ?? 0; $total += $sks; @endphp
                <tr>
                    <td>{{ $item->matakuliah->kode_matakuliah ?? '-' }}</td>
                    <td>{{ $item->matakuliah->nama_matakuliah ?? 'Mata kuliah tidak ditemukan' }}</td>
                    <td class="right">{{ $sks }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2" class="right">Total SKS</th>
                <th class="right">{{ $total }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="small">Dicetak pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</div>
</body>
</html>

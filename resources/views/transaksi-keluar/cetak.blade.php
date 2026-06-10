<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Transaksi Keluar - #{{ $record->id }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .details { margin-bottom: 20px; }
        .details table { width: 100%; border-collapse: collapse; }
        .details td { padding: 5px; }
        .details .label { width: 150px; font-weight: bold; }
        .batches { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .batches th, .batches td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .batches th { background-color: #f5f5f5; }
        .footer { margin-top: 50px; display: flex; justify-content: space-between; text-align: center; }
        .signature { width: 200px; }
        .signature p { margin-top: 80px; text-decoration: underline; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>BUKTI TRANSAKSI KELUAR</h2>
        <p>No: TK-{{ str_pad($record->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    <div class="details">
        <table>
            <tr>
                <td class="label">Tanggal</td>
                <td>: {{ \Carbon\Carbon::parse($record->tgl_keluar)->format('d F Y') }}</td>
                <td class="label">Dikeluarkan Oleh</td>
                <td>: {{ $record->user->name ?? 'System' }}</td>
            </tr>
            <tr>
                <td class="label">Bahan Baku</td>
                <td>: {{ $record->bahanBaku->nama }}</td>
                <td class="label">Ref. Permintaan</td>
                <td>: {{ $record->permintaan_bahan_id ? '#'.$record->permintaan_bahan_id : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Total Jumlah</td>
                <td>: {{ $record->jumlah }} {{ $record->bahanBaku->satuan }}</td>
            </tr>
        </table>
    </div>

    <h3>Rincian Batch (FIFO)</h3>
    <table class="batches">
        <thead>
            <tr>
                <th>No.</th>
                <th>No. Batch</th>
                <th>Tgl Masuk Batch</th>
                <th>Jumlah Diambil</th>
            </tr>
        </thead>
        <tbody>
            @foreach($record->batches as $index => $batchRecord)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $batchRecord->penerimaanBahan->no_batch ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($batchRecord->penerimaanBahan->tgl_masuk)->format('d/m/Y') }}</td>
                <td>{{ $batchRecord->jumlah_diambil }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($record->keterangan)
    <div style="margin-top: 20px;">
        <strong>Keterangan:</strong><br>
        {{ $record->keterangan }}
    </div>
    @endif

    <div class="footer">
        <div class="signature">
            <span>Mengetahui,</span>
            <p>Admin Gudang</p>
        </div>
        <div class="signature">
            <span>Penerima,</span>
            <p>(.........................)</p>
        </div>
    </div>

    <div class="no-print" style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px;">Cetak Sekarang</button>
    </div>
</body>
</html>

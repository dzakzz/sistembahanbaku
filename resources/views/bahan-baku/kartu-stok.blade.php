<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Stok — {{ $record->nama }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f7ff;
            color: #1e3a5f;
            padding: 24px;
            font-size: 13px;
        }
        .page-header {
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: white;
            border-radius: 12px;
            padding: 20px 28px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-header h1 { font-size: 22px; font-weight: 700; letter-spacing: 0.5px; }
        .page-header .sub { font-size: 12px; opacity: 0.85; margin-top: 4px; }
        .card {
            background: white;
            border-radius: 10px;
            padding: 18px 22px;
            margin-bottom: 16px;
            border: 1px solid #dbeafe;
            box-shadow: 0 1px 4px rgba(59,130,246,0.08);
        }
        .card h2 {
            font-size: 13px;
            font-weight: 700;
            color: #1d4ed8;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #dbeafe;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
        .info-item .label { font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase; }
        .info-item .value { font-size: 14px; font-weight: 600; color: #1e3a5f; margin-top: 2px; }
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-stok { background: #dbeafe; color: #1d4ed8; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        thead th {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
            padding: 9px 10px;
            text-align: left;
            border-bottom: 2px solid #bfdbfe;
        }
        tbody tr:nth-child(even) { background: #f8faff; }
        tbody td { padding: 8px 10px; border-bottom: 1px solid #e8f0fe; color: #374151; }
        .badge-masuk { background: #dcfce7; color: #166534; }
        .badge-keluar { background: #fee2e2; color: #991b1b; }
        .badge-karantina { background: #fef9c3; color: #92400e; }
        .badge-ditolak { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }
        .signature-box {
            flex: 1;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 14px;
            text-align: center;
            background: #eff6ff;
        }
        .signature-box .role { font-weight: 700; color: #1d4ed8; font-size: 12px; }
        .signature-box .line { border-top: 1px solid #93c5fd; margin: 50px 10px 6px; }
        .signature-box .name { font-size: 11px; color: #64748b; }
        .no-print { margin-top: 20px; text-align: center; }
        .btn-print {
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: white;
            border: none;
            padding: 10px 28px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(59,130,246,0.3);
        }
        @media print {
            body { background: white; padding: 10px; }
            .no-print { display: none; }
            .page-header { background: #1d4ed8 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div>
            <h1>KARTU STOK BAHAN BAKU</h1>
            <div class="sub">CV Bengawan Jaya Abadi — Dicetak: {{ now()->format('d F Y, H:i') }}</div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:11px;opacity:.8;">No. Dokumen</div>
            <div style="font-size:16px;font-weight:700;">KS-{{ str_pad($record->id, 5, '0', STR_PAD_LEFT) }}</div>
        </div>
    </div>

    {{-- Info Bahan Baku --}}
    <div class="card">
        <h2>Informasi Bahan Baku</h2>
        <div class="info-grid">
            <div class="info-item">
                <div class="label">Kode Bahan</div>
                <div class="value">{{ $record->kode_bahan ?: '-' }}</div>
            </div>
            <div class="info-item">
                <div class="label">Nama Bahan Baku</div>
                <div class="value">{{ $record->nama }}</div>
            </div>
            <div class="info-item">
                <div class="label">Satuan</div>
                <div class="value">{{ $record->satuan }}</div>
            </div>
            <div class="info-item">
                <div class="label">Stok Saat Ini</div>
                <div class="value"><span class="badge badge-stok">{{ $record->stok }} {{ $record->satuan }}</span></div>
            </div>
            <div class="info-item" style="grid-column: span 2">
                <div class="label">Deskripsi</div>
                <div class="value">{{ $record->deskripsi ?: '-' }}</div>
            </div>
        </div>
    </div>

    {{-- Riwayat Penerimaan --}}
    <div class="card">
        <h2>Riwayat Penerimaan (Bahan Masuk)</h2>
        @if($record->penerimaanBahans->isEmpty())
            <p style="color:#94a3b8; text-align:center; padding: 20px 0;">Belum ada data penerimaan</p>
        @else
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Batch</th>
                    <th>Tgl Masuk</th>
                    <th>Tgl Expired</th>
                    <th>Supplier</th>
                    <th>Jumlah</th>
                    <th>Sisa Stok</th>
                    <th>Status QC</th>
                    <th>Catatan Kondisi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($record->penerimaanBahans->sortByDesc('tgl_masuk') as $i => $penerimaan)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $penerimaan->no_batch ?: '-' }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($penerimaan->tgl_masuk)->format('d/m/Y') }}</td>
                    <td>{{ $penerimaan->tgl_expired ? \Carbon\Carbon::parse($penerimaan->tgl_expired)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $penerimaan->supplier->nama_supplier ?? '-' }}</td>
                    <td>{{ $penerimaan->jumlah }} {{ $penerimaan->satuan }}</td>
                    <td>{{ $penerimaan->sisa_stok ?? 0 }} {{ $penerimaan->satuan }}</td>
                    <td>
                        @php
                            $statusClass = match($penerimaan->status_qc) {
                                'Lulus' => 'badge-masuk',
                                'Ditolak' => 'badge-ditolak',
                                default => 'badge-karantina',
                            };
                        @endphp
                        <span class="badge {{ $statusClass }}">{{ $penerimaan->status_qc }}</span>
                    </td>
                    <td>{{ $penerimaan->catatan_kondisi_fisik ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- Riwayat Pengeluaran --}}
    <div class="card">
        <h2>Riwayat Pengeluaran (Bahan Keluar)</h2>
        @if($transaksiKeluar->isEmpty())
            <p style="color:#94a3b8; text-align:center; padding: 20px 0;">Belum ada data pengeluaran</p>
        @else
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tgl Keluar</th>
                    <th>Jumlah Keluar</th>
                    <th>Ref Permintaan</th>
                    <th>Dikeluarkan Oleh</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksiKeluar as $i => $keluar)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($keluar->tgl_keluar)->format('d/m/Y') }}</td>
                    <td><span class="badge badge-keluar">{{ $keluar->jumlah }} {{ $record->satuan }}</span></td>
                    <td>{{ $keluar->permintaan_bahan_id ? 'Req #'.$keluar->permintaan_bahan_id : '-' }}</td>
                    <td>{{ $keluar->user->name ?? 'System' }}</td>
                    <td>{{ $keluar->keterangan ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- Tanda Tangan --}}
    <div class="footer">
        <div class="signature-box">
            <div class="role">Admin Gudang</div>
            <div class="line"></div>
            <div class="name">(....................................)</div>
        </div>
        <div class="signature-box">
            <div class="role">Kepala Produksi</div>
            <div class="line"></div>
            <div class="name">(....................................)</div>
        </div>
        <div class="signature-box">
            <div class="role">Pimpinan</div>
            <div class="line"></div>
            <div class="name">(....................................)</div>
        </div>
    </div>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Kartu Stok</button>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Batch — {{ $record->no_batch ?: 'Batch-'.$record->id }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f7ff;
            color: #1e3a5f;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        .no-print-header {
            width: 100%;
            max-width: 720px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: white;
            border-radius: 12px;
            padding: 14px 22px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .no-print-header h1 { font-size: 16px; font-weight: 700; }
        .btn-print {
            background: white;
            color: #1d4ed8;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        /* === LABEL UTAMA === */
        .label-container {
            width: 720px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Label Besar (A5 size) */
        .label-card {
            background: white;
            border: 2px solid #bfdbfe;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(59,130,246,0.12);
        }
        .label-top-bar {
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: white;
            padding: 14px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .label-top-bar .company { font-size: 13px; font-weight: 700; opacity: 0.9; }
        .label-top-bar .doc-type { font-size: 18px; font-weight: 800; letter-spacing: 1px; }
        .label-top-bar .batch-no {
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .label-body {
            padding: 22px 24px;
        }
        .product-name {
            font-size: 26px;
            font-weight: 800;
            color: #1e3a5f;
            margin-bottom: 4px;
        }
        .product-code {
            font-size: 13px;
            color: #3b82f6;
            font-weight: 600;
            margin-bottom: 18px;
        }
        .info-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 16px;
        }
        .info-box {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            padding: 12px 14px;
        }
        .info-box .ib-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
        }
        .info-box .ib-value {
            font-size: 16px;
            font-weight: 700;
            color: #1e3a5f;
            margin-top: 3px;
        }
        .info-box.highlight { background: #1d4ed8; border-color: #1d4ed8; }
        .info-box.highlight .ib-label { color: rgba(255,255,255,0.7); }
        .info-box.highlight .ib-value { color: white; }
        .info-box.expired { background: #fff7ed; border-color: #fed7aa; }
        .info-box.expired .ib-value { color: #c2410c; }

        .qc-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 99px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .qc-lulus { background: #dcfce7; color: #166534; border: 1.5px solid #86efac; }
        .qc-karantina { background: #fef9c3; color: #92400e; border: 1.5px solid #fde68a; }
        .qc-ditolak { background: #fee2e2; color: #991b1b; border: 1.5px solid #fca5a5; }

        .catatan-box {
            background: #f8faff;
            border: 1px dashed #93c5fd;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 14px;
        }
        .catatan-box .cb-label { font-size: 10px; font-weight: 700; color: #3b82f6; text-transform: uppercase; }
        .catatan-box .cb-value { font-size: 13px; color: #374151; margin-top: 4px; }

        .label-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 14px;
            border-top: 1px solid #e0f0ff;
        }
        .label-footer .supplier-info { font-size: 11px; color: #64748b; }
        .label-footer .print-date { font-size: 10px; color: #94a3b8; }

        /* Label Kecil untuk ditempel (ukuran 10x5cm sekitar) */
        .label-small-set {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .label-small {
            background: white;
            border: 1.5px solid #bfdbfe;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(59,130,246,0.1);
        }
        .ls-header {
            background: #1d4ed8;
            color: white;
            padding: 6px 12px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
        }
        .ls-body { padding: 10px 12px; }
        .ls-name { font-size: 14px; font-weight: 800; color: #1e3a5f; margin-bottom: 6px; }
        .ls-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; }
        .ls-item .ls-lbl { font-size: 9px; color: #64748b; font-weight: 700; text-transform: uppercase; }
        .ls-item .ls-val { font-size: 12px; font-weight: 700; color: #1e3a5f; }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #1d4ed8;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 10px;
            padding-left: 4px;
            border-left: 3px solid #3b82f6;
            padding-left: 10px;
        }

        @media print {
            body { background: white; }
            .no-print { display: none; }
            .label-card, .label-small { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="no-print no-print-header">
        <h1>🏷️ Label Batch — {{ $record->no_batch ?: 'Batch-'.$record->id }}</h1>
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Label</button>
    </div>

    <div class="label-container">

        {{-- === LABEL BESAR (Kartu / A5) === --}}
        <div class="section-title">Label Kartu Batch (A5)</div>
        <div class="label-card">
            <div class="label-top-bar">
                <div>
                    <div class="company">CV Bengawan Jaya Abadi</div>
                    <div class="doc-type">LABEL BATCH BAHAN BAKU</div>
                </div>
                <div class="batch-no">{{ $record->no_batch ?: 'BATCH-'.str_pad($record->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="label-body">
                <div class="product-name">{{ $record->bahanBaku->nama }}</div>
                <div class="product-code">Kode: {{ $record->bahanBaku->kode_bahan ?: '-' }}</div>

                @php
                    $qcClass = match($record->status_qc) {
                        'Lulus' => 'qc-lulus',
                        'Ditolak' => 'qc-ditolak',
                        default => 'qc-karantina',
                    };
                    $qcIcon = match($record->status_qc) {
                        'Lulus' => '✅',
                        'Ditolak' => '❌',
                        default => '⏳',
                    };
                @endphp
                <span class="qc-badge {{ $qcClass }}">{{ $qcIcon }} Status QC: {{ $record->status_qc }}</span>

                <div class="info-row">
                    <div class="info-box highlight">
                        <div class="ib-label">Jumlah</div>
                        <div class="ib-value">{{ $record->jumlah }} {{ $record->satuan }}</div>
                    </div>
                    <div class="info-box">
                        <div class="ib-label">Tanggal Masuk</div>
                        <div class="ib-value">{{ \Carbon\Carbon::parse($record->tgl_masuk)->format('d M Y') }}</div>
                    </div>
                    <div class="info-box {{ $record->tgl_expired && \Carbon\Carbon::parse($record->tgl_expired)->lte(now()->addMonths(3)) ? 'expired' : '' }}">
                        <div class="ib-label">Tanggal Expired</div>
                        <div class="ib-value">{{ $record->tgl_expired ? \Carbon\Carbon::parse($record->tgl_expired)->format('d M Y') : 'Tidak ada' }}</div>
                    </div>
                </div>

                @if($record->catatan_kondisi_fisik)
                <div class="catatan-box">
                    <div class="cb-label">📋 Catatan Kondisi Fisik (QC)</div>
                    <div class="cb-value">{{ $record->catatan_kondisi_fisik }}</div>
                </div>
                @endif

                <div class="label-footer">
                    <div class="supplier-info">
                        <strong>Supplier:</strong> {{ $record->supplier->nama_supplier ?? '-' }}
                        @if($record->supplier->no_telp) — {{ $record->supplier->no_telp }} @endif
                    </div>
                    <div class="print-date">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>

        {{-- === LABEL KECIL (untuk ditempel di kardus) === --}}
        <div class="section-title" style="margin-top: 8px;">Label Tempel Kecil (4 per halaman)</div>
        <div class="label-small-set">
            @for($i = 0; $i < 4; $i++)
            <div class="label-small">
                <div class="ls-header">
                    <span>CV BENGAWAN JAYA ABADI</span>
                    <span>{{ $record->no_batch ?: 'B-'.str_pad($record->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="ls-body">
                    <div class="ls-name">{{ $record->bahanBaku->nama }}</div>
                    <div class="ls-grid">
                        <div class="ls-item">
                            <div class="ls-lbl">Jumlah</div>
                            <div class="ls-val">{{ $record->jumlah }} {{ $record->satuan }}</div>
                        </div>
                        <div class="ls-item">
                            <div class="ls-lbl">Status QC</div>
                            <div class="ls-val">{{ $record->status_qc }}</div>
                        </div>
                        <div class="ls-item">
                            <div class="ls-lbl">Tgl Masuk</div>
                            <div class="ls-val">{{ \Carbon\Carbon::parse($record->tgl_masuk)->format('d/m/Y') }}</div>
                        </div>
                        <div class="ls-item">
                            <div class="ls-lbl">Expired</div>
                            <div class="ls-val" style="{{ $record->tgl_expired && \Carbon\Carbon::parse($record->tgl_expired)->lte(now()->addMonths(3)) ? 'color:#c2410c' : '' }}">
                                {{ $record->tgl_expired ? \Carbon\Carbon::parse($record->tgl_expired)->format('d/m/Y') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>

    </div>
</body>
</html>

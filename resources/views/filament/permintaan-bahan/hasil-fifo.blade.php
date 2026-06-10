{{-- Hasil FIFO setelah permintaan bahan disetujui --}}
<div class="space-y-4 p-1">

    {{-- Ringkasan Transaksi --}}
    <div class="rounded-xl border border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-950 p-4">
        <h3 class="text-sm font-semibold text-green-800 dark:text-green-200 mb-3 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Permintaan Telah Disetujui & Stok Dipotong
        </h3>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <span class="text-green-600 dark:text-green-400">Bahan Baku</span>
                <p class="font-semibold text-gray-900 dark:text-gray-100 mt-0.5">{{ $bahanBaku->nama }}</p>
            </div>
            <div>
                <span class="text-green-600 dark:text-green-400">Total Dikeluarkan</span>
                <p class="font-semibold text-gray-900 dark:text-gray-100 mt-0.5">{{ number_format($jumlah) }} {{ $bahanBaku->satuan }}</p>
            </div>
            @if($transaksi)
            <div>
                <span class="text-green-600 dark:text-green-400">Tanggal Keluar</span>
                <p class="font-semibold text-gray-900 dark:text-gray-100 mt-0.5">{{ \Carbon\Carbon::parse($transaksi->tgl_keluar)->format('d M Y') }}</p>
            </div>
            <div>
                <span class="text-green-600 dark:text-green-400">Diproses Oleh</span>
                <p class="font-semibold text-gray-900 dark:text-gray-100 mt-0.5">{{ $transaksi->user?->name ?? '-' }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Batch yang dikonsumsi --}}
    @if($transaksi && $transaksi->batches->isNotEmpty())
        <div>
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h7" />
                </svg>
                Batch yang Dikonsumsi (Urutan FIFO — Terlama Diambil Duluan)
            </h4>
            <div class="space-y-2">
                @foreach($transaksi->batches->sortBy('penerimaanBahan.tgl_masuk') as $index => $batch)
                    <div class="rounded-xl border border-orange-200 dark:border-orange-800 bg-orange-50 dark:bg-orange-950 p-3">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-7 h-7 shrink-0 rounded-full bg-orange-500 text-white text-xs font-bold flex items-center justify-center">
                                    {{ $index + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono text-sm font-bold text-orange-800 dark:text-orange-200">
                                            {{ $batch->penerimaanBahan?->no_batch ?? '(Tanpa No. Batch)' }}
                                        </span>
                                        @if($index === 0)
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-orange-500 text-white uppercase tracking-wide">Pertama</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 flex items-center gap-3 flex-wrap">
                                        @if($batch->penerimaanBahan?->tgl_masuk)
                                            <span>📅 Masuk: <strong>{{ \Carbon\Carbon::parse($batch->penerimaanBahan->tgl_masuk)->format('d M Y') }}</strong></span>
                                        @endif
                                        @if($batch->penerimaanBahan?->supplier?->nama_supplier)
                                            <span>🏭 {{ $batch->penerimaanBahan->supplier->nama_supplier }}</span>
                                        @endif
                                        @if($batch->penerimaanBahan?->tgl_expired)
                                            <span>⏳ Expired: {{ \Carbon\Carbon::parse($batch->penerimaanBahan->tgl_expired)->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="text-xs font-bold text-orange-700 dark:text-orange-300 bg-orange-100 dark:bg-orange-900 px-2 py-1 rounded-lg block">
                                    −{{ number_format($batch->jumlah_diambil) }} {{ $bahanBaku->satuan }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-2.5 ml-10 grid grid-cols-2 gap-2 text-xs border-t border-orange-100 dark:border-orange-900 pt-2">
                            <div>
                                <span class="text-gray-500 block">Diambil dari Batch Ini</span>
                                <span class="font-semibold text-orange-600 dark:text-orange-400">{{ number_format($batch->jumlah_diambil) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block">Sisa Stok Batch Sekarang</span>
                                <span class="font-semibold {{ $batch->penerimaanBahan?->sisa_stok > 0 ? 'text-green-600 dark:text-green-400' : 'text-gray-400' }}">
                                    {{ number_format($batch->penerimaanBahan?->sisa_stok ?? 0) }}
                                    @if(($batch->penerimaanBahan?->sisa_stok ?? 0) === 0) <span class="text-gray-400">(Habis)</span> @endif
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 rounded-xl bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-3 flex items-center justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">Total batch yang dikonsumsi:</span>
                <span class="font-bold text-gray-900 dark:text-gray-100">{{ $transaksi->batches->count() }} batch</span>
            </div>
        </div>
    @else
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 p-6 text-center text-sm text-gray-500">
            Data transaksi FIFO tidak ditemukan untuk permintaan ini.
        </div>
    @endif

</div>

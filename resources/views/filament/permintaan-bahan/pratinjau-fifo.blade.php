{{-- Pratinjau FIFO sebelum persetujuan permintaan bahan --}}
<div class="space-y-4 p-1">

    {{-- Ringkasan Permintaan --}}
    <div class="rounded-xl border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-950 p-4">
        <h3 class="text-sm font-semibold text-blue-800 dark:text-blue-200 mb-3 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Ringkasan Permintaan
        </h3>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <span class="text-blue-600 dark:text-blue-400">Bahan Baku</span>
                <p class="font-semibold text-gray-900 dark:text-gray-100 mt-0.5">{{ $bahanBaku->nama }}</p>
            </div>
            <div>
                <span class="text-blue-600 dark:text-blue-400">Jumlah Diminta</span>
                <p class="font-semibold text-gray-900 dark:text-gray-100 mt-0.5">{{ number_format($jumlah) }} {{ $bahanBaku->satuan }}</p>
            </div>
            <div>
                <span class="text-blue-600 dark:text-blue-400">Stok Tersedia</span>
                <p class="font-semibold mt-0.5 {{ $bahanBaku->stok >= $jumlah ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                    {{ number_format($bahanBaku->stok) }} {{ $bahanBaku->satuan }}
                </p>
            </div>
            <div>
                <span class="text-blue-600 dark:text-blue-400">Status Stok</span>
                <p class="font-semibold mt-0.5 {{ $cukup ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                    @if($cukup)
                        ✓ Stok Cukup
                    @else
                        ✗ Stok Tidak Cukup
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if(!$cukup)
        <div class="rounded-xl border border-red-300 dark:border-red-700 bg-red-50 dark:bg-red-950 p-4 text-sm text-red-700 dark:text-red-300 flex items-center gap-2">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
            </svg>
            <span><strong>Peringatan:</strong> Stok tidak mencukupi. Persetujuan akan gagal diproses.</span>
        </div>
    @endif

    {{-- FIFO Batch Preview --}}
    <div>
        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h7" />
            </svg>
            Simulasi Pemakaian Batch (Metode FIFO — Terlama Diambil Duluan)
        </h4>

        @if($simulasi->isEmpty())
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 p-6 text-center text-sm text-gray-500">
                Tidak ada batch tersedia untuk bahan baku ini.
            </div>
        @else
            <div class="space-y-2">
                @foreach($simulasi as $index => $item)
                    @php $terpakai = $item['diambil'] > 0; @endphp
                    <div class="rounded-xl border {{ $terpakai ? 'border-orange-200 dark:border-orange-800 bg-orange-50 dark:bg-orange-950' : 'border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 opacity-50' }} p-3 transition-all">
                        <div class="flex items-center justify-between gap-3">
                            {{-- Urutan & Batch Info --}}
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-7 h-7 shrink-0 rounded-full text-xs font-bold flex items-center justify-center
                                    {{ $terpakai ? 'bg-orange-500 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-300' }}">
                                    {{ $index + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono text-sm font-bold {{ $terpakai ? 'text-orange-800 dark:text-orange-200' : 'text-gray-500' }}">
                                            {{ $item['no_batch'] ?? '(Tanpa No. Batch)' }}
                                        </span>
                                        @if($index === 0 && $terpakai)
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-orange-500 text-white uppercase tracking-wide">Pertama</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 flex items-center gap-3 flex-wrap">
                                        <span>📅 Masuk: <strong>{{ \Carbon\Carbon::parse($item['tgl_masuk'])->format('d M Y') }}</strong></span>
                                        @if($item['supplier'])
                                            <span>🏭 {{ $item['supplier'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Jumlah Info --}}
                            @if($terpakai)
                                <div class="shrink-0 text-right">
                                    <span class="text-xs font-bold text-orange-700 dark:text-orange-300 bg-orange-100 dark:bg-orange-900 px-2 py-1 rounded-lg block">
                                        −{{ number_format($item['diambil']) }} {{ $bahanBaku->satuan }}
                                    </span>
                                </div>
                            @else
                                <span class="shrink-0 text-xs text-gray-400">Tidak terpakai</span>
                            @endif
                        </div>

                        {{-- Detail stok hanya jika terpakai --}}
                        @if($terpakai)
                            <div class="mt-2.5 ml-10 grid grid-cols-3 gap-2 text-xs border-t border-orange-100 dark:border-orange-900 pt-2">
                                <div>
                                    <span class="text-gray-500 block">Stok Batch Saat Ini</span>
                                    <span class="font-semibold text-gray-700 dark:text-gray-300">{{ number_format($item['sisa_stok']) }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500 block">Akan Diambil</span>
                                    <span class="font-semibold text-orange-600 dark:text-orange-400">{{ number_format($item['diambil']) }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500 block">Sisa Setelah Ini</span>
                                    @php $sisaSetelah = $item['sisa_stok'] - $item['diambil']; @endphp
                                    <span class="font-semibold {{ $sisaSetelah > 0 ? 'text-green-600 dark:text-green-400' : 'text-gray-400' }}">
                                        {{ number_format($sisaSetelah) }}
                                        @if($sisaSetelah === 0) <span class="text-gray-400">(Habis)</span> @endif
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Summary Footer --}}
            <div class="mt-3 rounded-xl bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-3 flex items-center justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">Total batch yang digunakan:</span>
                <span class="font-bold text-gray-900 dark:text-gray-100">
                    {{ $simulasi->where('diambil', '>', 0)->count() }} dari {{ $simulasi->count() }} batch tersedia
                </span>
            </div>
        @endif
    </div>

</div>

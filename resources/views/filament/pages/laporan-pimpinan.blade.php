<x-filament-panels::page>
<style>
    @media print {
        /* Force browsers to print background colors (bg-blue-50, dll) */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Sembunyikan elemen UI yang tidak perlu di-print */
        .fi-sidebar,
        .fi-topbar,
        .fi-header-actions,
        .print-hidden-ui {
            display: none !important;
        }
        
        /* Maksimalkan area print */
        .fi-main {
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }
        
        /* Hapus shadow dan border tebal untuk print */
        .border, .shadow-sm {
            border-color: #e5e7eb !important;
            box-shadow: none !important;
        }
    }
</style>
<div class="space-y-6">
  {{-- Filter Bar --}}
  <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4">
    <div class="flex flex-wrap gap-4 items-end print-hidden-ui">
      <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
        <input type="date" wire:model.live="tgl_mulai" class="rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm px-3 py-2">
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
        <input type="date" wire:model.live="tgl_selesai" class="rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm px-3 py-2">
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">Bahan Baku</label>
        <select wire:model.live="filter_bahan_id" class="rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm px-3 py-2">
          <option value="">Semua Bahan</option>
          @foreach($this->getAllBahanBaku() as $bb)
            <option value="{{ $bb->id }}">{{ $bb->nama }}</option>
          @endforeach
        </select>
      </div>
      <button wire:click="resetFilter" class="px-4 py-2 text-sm rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Reset</button>
      <button type="button" onclick="window.print()" class="px-4 py-2 text-sm rounded-lg bg-primary-600 text-white hover:bg-primary-500 transition shadow-sm flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6.728 13.633A2.25 2.25 0 0 0 5.25 15.25v2.25A2.25 2.25 0 0 0 7.5 19.75h9a2.25 2.25 0 0 0 2.25-2.25v-2.25a2.25 2.25 0 0 0-1.478-1.617m-10.5 0a2.25 2.25 0 0 1 1.478-1.617m8.022 0a2.25 2.25 0 0 0-1.478-1.617m-6.544 0a2.25 2.25 0 0 1 1.478-1.617m4.066 0a2.25 2.25 0 0 0-1.478-1.617M10.5 2.25h3a2.25 2.25 0 0 1 2.25 2.25v2.25a2.25 2.25 0 0 1-2.25 2.25h-3a2.25 2.25 0 0 1-2.25-2.25V4.5a2.25 2.25 0 0 1 2.25-2.25Z" />
        </svg>
        Print Laporan
      </button>
    </div>
    <p class="mt-2 text-xs text-gray-400">Periode: {{ $this->getPeriodeLabel() }} 
      @if($filter_bahan_id) 
        &mdash; Filter: {{ \App\Models\BahanBaku::find($filter_bahan_id)->nama ?? '' }}
      @endif
    </p>
  </div>

  {{-- Tabs --}}
  <div class="flex gap-2 border-b border-gray-200 dark:border-gray-700 print-hidden-ui">
    @foreach(['masuk'=>'📥 Bahan Masuk','keluar'=>'📤 Bahan Keluar','permintaan'=>'📋 Permintaan'] as $key=>$label)
      <button wire:click="setTab('{{ $key }}')"
        class="px-4 py-2 text-sm font-medium border-b-2 transition {{ $tab === $key ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
        {{ $label }}
      </button>
    @endforeach
  </div>

  {{-- Print Header (Only visible on print) --}}
  <div class="hidden print:block print:mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Laporan Pimpinan - @if($tab === 'masuk') Bahan Masuk @elseif($tab === 'keluar') Bahan Keluar @else Permintaan Bahan @endif</h1>
      <p class="text-sm text-gray-500">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
  </div>

  {{-- Tab: Bahan Masuk --}}
  @if($tab === 'masuk')
    @php $stats = $this->getStatsMasuk(); $rows = $this->getLaporanMasukGrouped(); @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="rounded-xl bg-blue-50 dark:bg-blue-950 border border-blue-200 dark:border-blue-800 p-4">
        <p class="text-xs text-blue-500">Total Transaksi</p>
        <p class="text-2xl font-bold text-blue-700 dark:text-blue-300">{{ $stats['total_transaksi'] }}</p>
      </div>
      <div class="rounded-xl bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 p-4">
        <p class="text-xs text-green-500">Total Jumlah Masuk</p>
        <p class="text-2xl font-bold text-green-700 dark:text-green-300">{{ number_format($stats['total_jumlah']) }}</p>
      </div>
      <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950 border border-emerald-200 dark:border-emerald-800 p-4">
        <p class="text-xs text-emerald-500">Lulus QC</p>
        <p class="text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ $stats['lulus_qc'] }}</p>
      </div>
      <div class="rounded-xl bg-yellow-50 dark:bg-yellow-950 border border-yellow-200 dark:border-yellow-800 p-4">
        <p class="text-xs text-yellow-500">Pending QC</p>
        <p class="text-2xl font-bold text-yellow-700 dark:text-yellow-300">{{ $stats['pending_qc'] }}</p>
      </div>
    </div>
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden bg-white dark:bg-gray-900">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-800">
          <tr>
            <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Bahan Baku</th>
            <th class="text-right px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Jumlah Masuk</th>
            <th class="text-right px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Transaksi</th>
            <th class="text-right px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Lulus QC</th>
            <th class="text-right px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Pending QC</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @forelse($rows as $r)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
              <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $r['nama_bahan'] }} <span class="text-xs text-gray-400">({{ $r['satuan'] }})</span></td>
              <td class="px-4 py-3 text-right font-bold text-blue-600">{{ number_format($r['total_jumlah']) }}</td>
              <td class="px-4 py-3 text-right text-gray-500">{{ $r['total_transaksi'] }}</td>
              <td class="px-4 py-3 text-right text-green-600">{{ $r['lulus_qc'] }}</td>
              <td class="px-4 py-3 text-right text-yellow-600">{{ $r['pending_qc'] }}</td>
            </tr>
            @foreach($r['detail'] as $d)
              <tr class="bg-gray-50/50 dark:bg-gray-800/50 text-xs">
                <td class="pl-8 pr-4 py-2 text-gray-500">↳ {{ $d->supplier?->nama_supplier ?? '-' }} &mdash; Batch: {{ $d->no_batch ?? '-' }} &mdash; {{ \Carbon\Carbon::parse($d->tgl_masuk)->format('d M Y') }}</td>
                <td class="px-4 py-2 text-right text-gray-600">{{ number_format($d->jumlah) }}</td>
                <td class="px-4 py-2 text-right">—</td>
                <td class="px-4 py-2 text-right">
                  @if($d->status_qc === 'Lulus') <span class="text-green-600">✓ Lulus</span>
                  @elseif($d->status_qc === 'Pending') <span class="text-yellow-600">⏳ Pending</span>
                  @else <span class="text-red-600">✗ Ditolak</span>
                  @endif
                </td>
                <td></td>
              </tr>
            @endforeach
          @empty
            <tr><td colspan="5" class="text-center py-8 text-gray-400">Tidak ada data bahan masuk pada periode ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  @endif

  {{-- Tab: Bahan Keluar --}}
  @if($tab === 'keluar')
    @php $stats = $this->getStatsKeluar(); $rows = $this->getLaporanKeluarGrouped(); @endphp
    <div class="grid grid-cols-2 gap-4">
      <div class="rounded-xl bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 p-4">
        <p class="text-xs text-red-500">Total Transaksi Keluar</p>
        <p class="text-2xl font-bold text-red-700 dark:text-red-300">{{ $stats['total_transaksi'] }}</p>
      </div>
      <div class="rounded-xl bg-orange-50 dark:bg-orange-950 border border-orange-200 dark:border-orange-800 p-4">
        <p class="text-xs text-orange-500">Total Jumlah Keluar</p>
        <p class="text-2xl font-bold text-orange-700 dark:text-orange-300">{{ number_format($stats['total_jumlah']) }}</p>
      </div>
    </div>
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden bg-white dark:bg-gray-900">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-800">
          <tr>
            <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Bahan Baku</th>
            <th class="text-right px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Total Keluar</th>
            <th class="text-right px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Transaksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @forelse($rows as $r)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
              <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $r['nama_bahan'] }} <span class="text-xs text-gray-400">({{ $r['satuan'] }})</span></td>
              <td class="px-4 py-3 text-right font-bold text-red-600">{{ number_format($r['total_jumlah']) }}</td>
              <td class="px-4 py-3 text-right text-gray-500">{{ $r['total_transaksi'] }}</td>
            </tr>
            @foreach($r['detail'] as $d)
              <tr class="bg-gray-50/50 dark:bg-gray-800/50 text-xs">
                <td class="pl-8 pr-4 py-2 text-gray-500">↳ {{ \Carbon\Carbon::parse($d->tgl_keluar)->format('d M Y') }} &mdash; {{ $d->user?->name ?? '-' }} @if($d->permintaan_bahan_id) &mdash; Req #{{ $d->permintaan_bahan_id }} @endif</td>
                <td class="px-4 py-2 text-right text-red-500">{{ number_format($d->jumlah) }}</td>
                <td></td>
              </tr>
            @endforeach
          @empty
            <tr><td colspan="3" class="text-center py-8 text-gray-400">Tidak ada data bahan keluar pada periode ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  @endif

  {{-- Tab: Permintaan Bahan --}}
  @if($tab === 'permintaan')
    @php $stats = $this->getStatsPermintaan(); $rows = $this->getLaporanPermintaan(); @endphp
    <div>
      <div class="mb-3">
        <label class="block text-xs font-medium text-gray-500 mb-1">Filter Status</label>
        <select wire:model.live="filter_status" class="rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm px-3 py-2">
          <option value="">Semua Status</option>
          <option value="Pending">Pending</option>
          <option value="Diproses">Diproses</option>
          <option value="Disetujui">Disetujui</option>
          <option value="Ditolak">Ditolak</option>
          <option value="Selesai">Selesai</option>
        </select>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-4">
        <div class="rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-3 text-center">
          <p class="text-xs text-gray-500">Total</p>
          <p class="text-xl font-bold text-gray-700 dark:text-gray-200">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-xl bg-yellow-50 dark:bg-yellow-950 border border-yellow-200 dark:border-yellow-800 p-3 text-center">
          <p class="text-xs text-yellow-500">Pending</p>
          <p class="text-xl font-bold text-yellow-700 dark:text-yellow-300">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-xl bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 p-3 text-center">
          <p class="text-xs text-green-500">Disetujui</p>
          <p class="text-xl font-bold text-green-700 dark:text-green-300">{{ $stats['disetujui'] }}</p>
        </div>
        <div class="rounded-xl bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 p-3 text-center">
          <p class="text-xs text-red-500">Ditolak</p>
          <p class="text-xl font-bold text-red-700 dark:text-red-300">{{ $stats['ditolak'] }}</p>
        </div>
        <div class="rounded-xl bg-blue-50 dark:bg-blue-950 border border-blue-200 dark:border-blue-800 p-3 text-center">
          <p class="text-xs text-blue-500">Selesai</p>
          <p class="text-xl font-bold text-blue-700 dark:text-blue-300">{{ $stats['selesai'] }}</p>
        </div>
      </div>
    </div>
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden bg-white dark:bg-gray-900">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-800">
          <tr>
            <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">#</th>
            <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Bahan Baku</th>
            <th class="text-right px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Jumlah</th>
            <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Tgl Permintaan</th>
            <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Pemohon</th>
            <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Status</th>
            <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Diproses Oleh</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @forelse($rows as $i => $r)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
              <td class="px-4 py-3 text-gray-400">{{ $i+1 }}</td>
              <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $r->bahanBaku?->nama ?? '-' }}</td>
              <td class="px-4 py-3 text-right">{{ number_format($r->jumlah) }} {{ $r->bahanBaku?->satuan }}</td>
              <td class="px-4 py-3 text-gray-500">{{ \Carbon\Carbon::parse($r->tgl_permintaan)->format('d M Y') }}</td>
              <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $r->user?->name ?? '-' }}</td>
              <td class="px-4 py-3">
                @php $colors = ['Pending'=>'yellow','Diproses'=>'blue','Disetujui'=>'green','Ditolak'=>'red','Selesai'=>'purple']; $c = $colors[$r->status] ?? 'gray'; @endphp
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 dark:bg-{{ $c }}-900 text-{{ $c }}-700 dark:text-{{ $c }}-300">{{ $r->status }}</span>
              </td>
              <td class="px-4 py-3 text-gray-500">{{ $r->pemroses?->name ?? '-' }}</td>
            </tr>
            @if($r->alasan_penolakan)
              <tr class="bg-red-50/50 dark:bg-red-950/50 text-xs">
                <td colspan="7" class="pl-8 pr-4 py-2 text-red-500">↳ Alasan: {{ $r->alasan_penolakan }}</td>
              </tr>
            @endif
          @empty
            <tr><td colspan="7" class="text-center py-8 text-gray-400">Tidak ada data permintaan pada periode ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  @endif
</div>
</x-filament-panels::page>
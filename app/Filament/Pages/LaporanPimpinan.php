<?php

namespace App\Filament\Pages;

use App\Models\BahanBaku;
use App\Models\PenerimaanBahan;
use App\Models\PermintaanBahan;
use App\Models\TransaksiKeluar;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;

class LaporanPimpinan extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Pimpinan';
    protected static ?string $title = 'Laporan Pimpinan';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.laporan-pimpinan';

    public ?string $tab = 'masuk';

    // Filter fields
    public ?string $tgl_mulai = null;
    public ?string $tgl_selesai = null;
    public ?string $filter_bahan_id = null;
    public ?string $filter_status = null;

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Pimpinan']);
    }

    public function mount(): void
    {
        $this->tgl_mulai  = now()->startOfMonth()->format('Y-m-d');
        $this->tgl_selesai = now()->format('Y-m-d');
    }

    // ─── Stats Cards ───────────────────────────────────────────────────────

    public function getStatsMasuk(): array
    {
        $q = PenerimaanBahan::whereBetween('tgl_masuk', [$this->tgl_mulai, $this->tgl_selesai]);
        if ($this->filter_bahan_id) {
            $q->where('bahan_baku_id', $this->filter_bahan_id);
        }
        return [
            'total_transaksi' => $q->count(),
            'total_jumlah'    => $q->sum('jumlah'),
            'lulus_qc'        => (clone $q)->where('status_qc', 'Lulus')->count(),
            'pending_qc'      => (clone $q)->where('status_qc', 'Pending')->count(),
        ];
    }

    public function getStatsKeluar(): array
    {
        $q = TransaksiKeluar::whereBetween('tgl_keluar', [$this->tgl_mulai, $this->tgl_selesai]);
        if ($this->filter_bahan_id) {
            $q->where('bahan_baku_id', $this->filter_bahan_id);
        }
        return [
            'total_transaksi' => $q->count(),
            'total_jumlah'    => $q->sum('jumlah'),
        ];
    }

    public function getStatsPermintaan(): array
    {
        $q = PermintaanBahan::whereBetween('tgl_permintaan', [$this->tgl_mulai, $this->tgl_selesai]);
        if ($this->filter_bahan_id) {
            $q->where('bahan_baku_id', $this->filter_bahan_id);
        }
        if ($this->filter_status) {
            $q->where('status', $this->filter_status);
        }
        return [
            'total'     => $q->count(),
            'pending'   => (clone $q)->where('status', 'Pending')->count(),
            'disetujui' => (clone $q)->where('status', 'Disetujui')->count(),
            'ditolak'   => (clone $q)->where('status', 'Ditolak')->count(),
            'selesai'   => (clone $q)->where('status', 'Selesai')->count(),
        ];
    }

    // ─── Laporan Bahan Masuk ───────────────────────────────────────────────

    public function getLaporanMasuk(): \Illuminate\Support\Collection
    {
        $q = PenerimaanBahan::with(['bahanBaku', 'supplier'])
            ->whereBetween('tgl_masuk', [$this->tgl_mulai, $this->tgl_selesai]);

        if ($this->filter_bahan_id) {
            $q->where('bahan_baku_id', $this->filter_bahan_id);
        }

        return $q->orderBy('tgl_masuk', 'desc')->get();
    }

    public function getLaporanMasukGrouped(): \Illuminate\Support\Collection
    {
        return $this->getLaporanMasuk()
            ->groupBy('bahan_baku_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'nama_bahan'      => $first->bahanBaku?->nama ?? '-',
                    'satuan'          => $first->bahanBaku?->satuan ?? '-',
                    'total_jumlah'    => $items->sum('jumlah'),
                    'total_transaksi' => $items->count(),
                    'lulus_qc'        => $items->where('status_qc', 'Lulus')->count(),
                    'pending_qc'      => $items->where('status_qc', 'Pending')->count(),
                    'detail'          => $items,
                ];
            })
            ->values();
    }

    // ─── Laporan Bahan Keluar ──────────────────────────────────────────────

    public function getLaporanKeluar(): \Illuminate\Support\Collection
    {
        $q = TransaksiKeluar::with(['bahanBaku', 'user', 'permintaanBahan'])
            ->whereBetween('tgl_keluar', [$this->tgl_mulai, $this->tgl_selesai]);

        if ($this->filter_bahan_id) {
            $q->where('bahan_baku_id', $this->filter_bahan_id);
        }

        return $q->orderBy('tgl_keluar', 'desc')->get();
    }

    public function getLaporanKeluarGrouped(): \Illuminate\Support\Collection
    {
        return $this->getLaporanKeluar()
            ->groupBy('bahan_baku_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'nama_bahan'      => $first->bahanBaku?->nama ?? '-',
                    'satuan'          => $first->bahanBaku?->satuan ?? '-',
                    'total_jumlah'    => $items->sum('jumlah'),
                    'total_transaksi' => $items->count(),
                    'detail'          => $items,
                ];
            })
            ->values();
    }

    // ─── Laporan Permintaan Bahan ──────────────────────────────────────────

    public function getLaporanPermintaan(): \Illuminate\Support\Collection
    {
        $q = PermintaanBahan::with(['bahanBaku', 'user', 'pemroses'])
            ->whereBetween('tgl_permintaan', [$this->tgl_mulai, $this->tgl_selesai]);

        if ($this->filter_bahan_id) {
            $q->where('bahan_baku_id', $this->filter_bahan_id);
        }

        if ($this->filter_status) {
            $q->where('status', $this->filter_status);
        }

        return $q->orderBy('tgl_permintaan', 'desc')->get();
    }

    public function getLaporanPermintaanGrouped(): \Illuminate\Support\Collection
    {
        return $this->getLaporanPermintaan()
            ->groupBy('bahan_baku_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'nama_bahan'      => $first->bahanBaku?->nama ?? '-',
                    'satuan'          => $first->bahanBaku?->satuan ?? '-',
                    'total_jumlah'    => $items->sum('jumlah'),
                    'total_transaksi' => $items->count(),
                    'disetujui'       => $items->where('status', 'Disetujui')->count(),
                    'ditolak'         => $items->where('status', 'Ditolak')->count(),
                    'pending'         => $items->where('status', 'Pending')->count(),
                    'detail'          => $items,
                ];
            })
            ->values();
    }

    // ─── Helper ───────────────────────────────────────────────────────────

    public function getAllBahanBaku(): \Illuminate\Support\Collection
    {
        return BahanBaku::orderBy('nama')->get(['id', 'nama']);
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function applyFilter(): void
    {
        // Livewire reactivity — state already updated by wire:model
    }

    public function resetFilter(): void
    {
        $this->tgl_mulai      = now()->startOfMonth()->format('Y-m-d');
        $this->tgl_selesai    = now()->format('Y-m-d');
        $this->filter_bahan_id = null;
        $this->filter_status  = null;
    }

    public function getPeriodeLabel(): string
    {
        $dari    = $this->tgl_mulai  ? Carbon::parse($this->tgl_mulai)->translatedFormat('d F Y')  : '-';
        $sampai  = $this->tgl_selesai ? Carbon::parse($this->tgl_selesai)->translatedFormat('d F Y') : '-';
        return "{$dari} s/d {$sampai}";
    }
}

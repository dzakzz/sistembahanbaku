<?php

namespace App\Filament\Widgets;

use App\Models\BahanBaku;
use App\Models\PenerimaanBahan;
use App\Models\PermintaanBahan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Kepala Produksi', 'Staff QC', 'Pimpinan']);
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Bahan Baku', BahanBaku::count())
                ->description('Jumlah jenis bahan baku terdaftar')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),
            Stat::make('Menunggu QC', PenerimaanBahan::whereIn('status_qc', ['Pending', 'Karantina'])->count())
                ->description('Transaksi bahan masuk yang belum divalidasi')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('warning'),
            Stat::make('Akan Expired', PenerimaanBahan::where('status_qc', 'Lulus')
                ->where('sisa_stok', '>', 0)
                ->where('tgl_expired', '<=', now()->addMonths(3))
                ->count())
                ->description('Bahan dengan masa kadaluarsa < 3 bulan')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
            Stat::make('Permintaan Baru', PermintaanBahan::where('status', 'Pending')->count())
                ->description('Permintaan bahan yang belum diproses')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
        ];
    }
}

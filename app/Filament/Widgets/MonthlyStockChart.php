<?php

namespace App\Filament\Widgets;

use App\Models\PenerimaanBahan;
use App\Models\TransaksiKeluar;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class MonthlyStockChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Grafik Stok Bulanan (Incoming vs Outgoing)';
    
    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Pimpinan']);
    }

    protected function getData(): array
    {
        $months = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i)->format('M Y'));
        
        $incoming = collect(range(11, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            return PenerimaanBahan::whereYear('tgl_masuk', $date->year)
                ->whereMonth('tgl_masuk', $date->month)
                ->where('status_qc', 'Lulus')
                ->sum('jumlah');
        });

        $outgoing = collect(range(11, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            return TransaksiKeluar::whereYear('tgl_keluar', $date->year)
                ->whereMonth('tgl_keluar', $date->month)
                ->sum('jumlah');
        });

        return [
            'datasets' => [
                [
                    'label' => 'Bahan Masuk',
                    'data' => $incoming->toArray(),
                    'borderColor' => '#3b82f6',
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                ],
                [
                    'label' => 'Bahan Keluar',
                    'data' => $outgoing->toArray(),
                    'borderColor' => '#ef4444',
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                ],
            ],
            'labels' => $months->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

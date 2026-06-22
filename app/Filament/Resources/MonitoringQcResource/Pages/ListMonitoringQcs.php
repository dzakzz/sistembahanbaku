<?php

namespace App\Filament\Resources\MonitoringQcResource\Pages;

use App\Filament\Resources\MonitoringQcResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListMonitoringQcs extends ListRecords
{
    protected static string $resource = MonitoringQcResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('Menunggu QC')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status_qc', ['Pending', 'Karantina']))
                ->badge(fn () => \App\Models\PenerimaanBahan::whereIn('status_qc', ['Pending', 'Karantina'])->count())
                ->badgeColor('warning'),
            'lulus' => Tab::make('Lulus')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status_qc', 'Lulus'))
                ->badge(fn () => \App\Models\PenerimaanBahan::where('status_qc', 'Lulus')->count())
                ->badgeColor('success'),
            'ditolak' => Tab::make('Ditolak')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status_qc', 'Ditolak'))
                ->badge(fn () => \App\Models\PenerimaanBahan::where('status_qc', 'Ditolak')->count())
                ->badgeColor('danger'),
            'semua' => Tab::make('Semua'),
        ];
    }
}

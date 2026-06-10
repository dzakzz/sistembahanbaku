<?php

namespace App\Filament\Resources\MonitoringQcResource\Pages;

use App\Filament\Resources\MonitoringQcResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMonitoringQcs extends ListRecords
{
    protected static string $resource = MonitoringQcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

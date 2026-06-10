<?php

namespace App\Filament\Resources\MonitoringQcResource\Pages;

use App\Filament\Resources\MonitoringQcResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMonitoringQc extends EditRecord
{
    protected static string $resource = MonitoringQcResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

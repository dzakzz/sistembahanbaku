<?php

namespace App\Filament\Resources\MonitoringQcResource\Pages;

use App\Filament\Resources\MonitoringQcResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMonitoringQc extends CreateRecord
{
    protected static string $resource = MonitoringQcResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

<?php

namespace App\Filament\Resources\PermintaanBahanResource\Pages;

use App\Filament\Resources\PermintaanBahanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePermintaanBahan extends CreateRecord
{
    protected static string $resource = PermintaanBahanResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

<?php

namespace App\Filament\Resources\PenerimaanBahanResource\Pages;

use App\Filament\Resources\PenerimaanBahanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePenerimaanBahan extends CreateRecord
{
    protected static string $resource = PenerimaanBahanResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

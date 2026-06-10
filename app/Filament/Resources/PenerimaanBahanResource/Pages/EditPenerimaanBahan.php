<?php

namespace App\Filament\Resources\PenerimaanBahanResource\Pages;

use App\Filament\Resources\PenerimaanBahanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPenerimaanBahan extends EditRecord
{
    protected static string $resource = PenerimaanBahanResource::class;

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

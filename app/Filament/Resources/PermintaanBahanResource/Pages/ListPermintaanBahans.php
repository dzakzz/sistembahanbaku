<?php

namespace App\Filament\Resources\PermintaanBahanResource\Pages;

use App\Filament\Resources\PermintaanBahanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPermintaanBahans extends ListRecords
{
    protected static string $resource = PermintaanBahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

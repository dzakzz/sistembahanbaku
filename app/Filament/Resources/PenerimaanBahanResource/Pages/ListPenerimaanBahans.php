<?php

namespace App\Filament\Resources\PenerimaanBahanResource\Pages;

use App\Filament\Resources\PenerimaanBahanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPenerimaanBahans extends ListRecords
{
    protected static string $resource = PenerimaanBahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

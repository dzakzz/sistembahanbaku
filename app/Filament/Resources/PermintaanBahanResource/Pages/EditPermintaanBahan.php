<?php

namespace App\Filament\Resources\PermintaanBahanResource\Pages;

use App\Filament\Resources\PermintaanBahanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPermintaanBahan extends EditRecord
{
    protected static string $resource = PermintaanBahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // If status changes from default/pending, and user is an admin/processor
        if (isset($data['status']) && $data['status'] !== 'Pending') {
            $data['diproses_oleh'] = auth()->id();
        }

        return $data;
    }

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MonitoringQcResource\Pages;
use App\Filament\Resources\MonitoringQcResource\RelationManagers;
use App\Models\PenerimaanBahan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MonitoringQcResource extends Resource
{
    protected static ?string $model = PenerimaanBahan::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Quality Control';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Monitoring Stock & QC';
    protected static ?string $pluralModelLabel = 'Monitoring QC';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Staff QC']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bahanBaku.kode_bahan')
                    ->label('Kode Bahan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('bahanBaku.nama')
                    ->label('Nama Bahan Baku')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('no_batch')
                    ->label('No. Batch')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl_masuk')
                    ->label('Tgl Masuk')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_expired')
                    ->label('Tgl Expired')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status_qc')
                    ->label('Status QC')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending', 'Karantina' => 'warning',
                        'Lulus' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('catatan_kondisi_fisik')
                    ->label('Catatan Kondisi Fisik')
                    ->limit(50)
                    ->placeholder('Belum ada catatan')
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('luluskan')
                    ->label('Luluskan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->form([
                        Forms\Components\Textarea::make('catatan_kondisi_fisik')
                            ->label('Catatan Kondisi Fisik')
                            ->placeholder('Contoh: Warna normal, tidak berbau, kemasan utuh...')
                            ->rows(3)
                            ->nullable(),
                    ])
                    ->action(function (array $data, PenerimaanBahan $record) {
                        if ($record->status_qc !== 'Lulus') {
                            $record->update([
                                'status_qc' => 'Lulus',
                                'catatan_kondisi_fisik' => $data['catatan_kondisi_fisik'] ?? null,
                            ]);
                            $bahanBaku = $record->bahanBaku;
                            $bahanBaku->stok += $record->jumlah;
                            $bahanBaku->save();
                        }
                    })
                    ->visible(fn (PenerimaanBahan $record): bool =>
                        ($record->status_qc === 'Pending' || $record->status_qc === 'Karantina') &&
                        auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Staff QC'])
                    ),
                    
                Tables\Actions\Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->form([
                        Forms\Components\Textarea::make('catatan_kondisi_fisik')
                            ->label('Alasan / Catatan Kondisi Fisik')
                            ->placeholder('Contoh: Warna berubah, terdapat kontaminasi, kemasan rusak...')
                            ->rows(3)
                            ->required(),
                    ])
                    ->action(function (array $data, PenerimaanBahan $record) {
                        if ($record->status_qc !== 'Ditolak') {
                            $record->update([
                                'status_qc' => 'Ditolak',
                                'catatan_kondisi_fisik' => $data['catatan_kondisi_fisik'],
                            ]);
                        }
                    })
                    ->visible(fn (PenerimaanBahan $record): bool =>
                        ($record->status_qc === 'Pending' || $record->status_qc === 'Karantina') &&
                        auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Staff QC'])
                    ),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMonitoringQcs::route('/'),
            'create' => Pages\CreateMonitoringQc::route('/create'),
            'edit' => Pages\EditMonitoringQc::route('/{record}/edit'),
        ];
    }
}

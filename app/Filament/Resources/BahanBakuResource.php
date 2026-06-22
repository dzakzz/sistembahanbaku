<?php

namespace App\Filament\Resources;

use App\Filament\Exports\BahanBakuExporter;
use App\Filament\Imports\BahanBakuImporter;
use App\Filament\Resources\BahanBakuResource\Pages;
use App\Filament\Resources\BahanBakuResource\RelationManagers\RiwayatMasukRelationManager;
use App\Filament\Resources\BahanBakuResource\RelationManagers\RiwayatKeluarRelationManager;
use App\Models\BahanBaku;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Actions\ImportAction;
use Filament\Tables\Table;

class BahanBakuResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = BahanBaku::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Bahan Baku';

    protected static ?string $modelLabel = 'Bahan Baku';

    protected static ?string $pluralModelLabel = 'Bahan Baku';

    protected static ?string $slug = 'bahan-baku';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Kepala Produksi', 'Pimpinan']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang']);
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang']);
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang']);
    }

    public static function getPermissionPrefixes(): array
    {
        return [
            'view',
            'view_any',
            'create',
            'update',
            'restore',
            'restore_any',
            'replicate',
            'reorder',
            'delete',
            'delete_any',
            'force_delete',
            'force_delete_any',
            'bahan_baku:create',
            'bahan_baku:update',
            'bahan_baku:delete',
            'bahan_baku:pagination',
            'bahan_baku:detail',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('kode_bahan')
                    ->label('Kode Bahan')
                    ->maxLength(255),
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Bahan Baku')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('satuan')
                    ->label('Satuan')
                    ->options(function () {
                        $satuanBahan = \App\Models\BahanBaku::pluck('satuan');
                        $satuanPenerimaan = \App\Models\PenerimaanBahan::pluck('satuan');
                        return $satuanBahan->merge($satuanPenerimaan)->unique()->filter()->mapWithKeys(fn($item) => [$item => $item])->toArray();
                    })
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('stok')
                    ->label('Stok')
                    ->numeric()
                    ->default(0),
                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_bahan')
                    ->label('Kode Bahan')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Bahan Baku')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('satuan')
                    ->label('Satuan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('stok')
                    ->label('Stok Saat Ini')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordUrl(
                fn (BahanBaku $record): string => static::getUrl('view', ['record' => $record]),
            )
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('cetak_kartu_stok')
                    ->label('Kartu Stok')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (BahanBaku $record): string => route('bahan-baku.kartu-stok', $record))
                    ->openUrlInNewTab()
                    ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang'])),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                //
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
            RiwayatMasukRelationManager::class,
            RiwayatKeluarRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBahanBakus::route('/'),
            'create' => Pages\CreateBahanBaku::route('/create'),
            'view' => Pages\ViewBahanBaku::route('/{record}'),
            'edit' => Pages\EditBahanBaku::route('/{record}/edit'),
        ];
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Bahan Baku')
                    ->icon('heroicon-o-cube')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('kode_bahan')
                                ->label('Kode Bahan')
                                ->badge()
                                ->color('gray'),
                            TextEntry::make('nama')
                                ->label('Nama Bahan Baku')
                                ->weight('bold'),
                            TextEntry::make('satuan')
                                ->label('Satuan'),
                            TextEntry::make('stok')
                                ->label('Stok Saat Ini')
                                ->badge()
                                ->color(fn ($state) => $state > 0 ? 'success' : 'danger'),
                        ]),
                        TextEntry::make('deskripsi')
                            ->label('Deskripsi')
                            ->placeholder('Tidak ada deskripsi')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}

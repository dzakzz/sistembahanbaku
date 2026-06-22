<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PenerimaanBahanResource\Pages;
use App\Filament\Resources\PenerimaanBahanResource\RelationManagers;
use App\Models\PenerimaanBahan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PenerimaanBahanResource extends Resource
{
    protected static ?string $model = PenerimaanBahan::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-down-tray';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Transaksi Bahan Masuk';
    protected static ?string $pluralModelLabel = 'Transaksi Bahan Masuk';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Staff QC', 'Pimpinan']);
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

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('supplier_id')
                    ->relationship('supplier', 'nama_supplier')
                    ->label('Supplier')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('bahan_baku_id')
                    ->relationship('bahanBaku', 'nama')
                    ->label('Nama Bahan Baku')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        if ($state) {
                            $bahanBaku = \App\Models\BahanBaku::find($state);
                            if ($bahanBaku) {
                                $set('satuan', $bahanBaku->satuan);
                            }
                        }
                    }),
                Forms\Components\TextInput::make('no_batch')
                    ->label('No. Batch')
                    ->maxLength(255),
                Forms\Components\DatePicker::make('tgl_masuk')
                    ->label('Tanggal Masuk')
                    ->default(now())
                    ->required(),
                Forms\Components\DatePicker::make('tgl_expired')
                    ->label('Tanggal Expired'),
                Forms\Components\TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->required(),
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
                Forms\Components\Hidden::make('status_qc')
                    ->default('Pending'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bahanBaku.nama')
                    ->label('Bahan Baku')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('no_batch')
                    ->label('No. Batch')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_masuk')
                    ->label('Tgl Masuk')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status_qc')
                    ->label('Status QC')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Lulus' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->defaultSort('id', 'desc')
            ->actions([
                Tables\Actions\Action::make('cetak_label_batch')
                    ->label('Label Batch')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (PenerimaanBahan $record): string => route('penerimaan-bahan.label-batch', $record))
                    ->openUrlInNewTab()
                    ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang'])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListPenerimaanBahans::route('/'),
            'create' => Pages\CreatePenerimaanBahan::route('/create'),
            'edit' => Pages\EditPenerimaanBahan::route('/{record}/edit'),
        ];
    }
}

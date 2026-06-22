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
use Filament\Resources\Pages\ListRecords\Tab;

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
        return auth()->user()->hasAnyRole(['super_admin']);
    }

    public static function getEloquentQuery(): Builder
    {
        return PenerimaanBahan::query()->latest('id');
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
                Tables\Filters\SelectFilter::make('status_qc')
                    ->label('Status QC')
                    ->options([
                        'Pending'  => 'Karantina / Pending',
                        'Lulus'    => 'Lulus',
                        'Ditolak'  => 'Ditolak',
                    ]),
            ])
            ->defaultSort('id', 'desc')
            ->actions([
                Tables\Actions\Action::make('verifikasi_qc')
                    ->label('Verifikasi QC')
                    ->icon('heroicon-o-shield-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Kualitas Bahan Baku')
                    ->modalDescription(fn (PenerimaanBahan $record) => "Masukkan jumlah bahan yang lulus uji kelayakan QC. Total bahan masuk adalah {$record->jumlah} {$record->satuan}.")
                    ->form([
                        Forms\Components\TextInput::make('jumlah_lulus')
                            ->label('Jumlah Lulus')
                            ->numeric()
                            ->required()
                            ->default(fn (PenerimaanBahan $record) => $record->jumlah)
                            ->maxValue(fn (PenerimaanBahan $record) => $record->jumlah)
                            ->minValue(0)
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set, PenerimaanBahan $record) {
                                $lulus = floatval($state);
                                $ditolak = max(0, $record->jumlah - $lulus);
                                $set('jumlah_ditolak', $ditolak);
                            }),
                        Forms\Components\TextInput::make('jumlah_ditolak')
                            ->label('Jumlah Ditolak')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false)
                            ->default(0),
                        Forms\Components\Fieldset::make('Keterangan Bagian Lulus')
                            ->schema([
                                Forms\Components\Textarea::make('catatan_lulus')
                                    ->label('Catatan Kondisi Fisik (Bagian Lulus)')
                                    ->placeholder('Contoh: Warna normal, tidak berbau, kemasan utuh...')
                                    ->rows(3)
                                    ->nullable(),
                            ])
                            ->visible(fn (Forms\Get $get) => floatval($get('jumlah_lulus')) > 0),
                        Forms\Components\Fieldset::make('Keterangan Bagian Ditolak')
                            ->schema([
                                Forms\Components\Textarea::make('catatan_ditolak')
                                    ->label('Alasan Penolakan (Bagian Ditolak)')
                                    ->placeholder('Contoh: Warna berubah, terdapat kontaminasi, kemasan rusak...')
                                    ->rows(3)
                                    ->nullable(),
                            ])
                            ->visible(fn (Forms\Get $get, PenerimaanBahan $record) => floatval($get('jumlah_lulus')) < $record->jumlah),
                    ])
                    ->action(function (array $data, PenerimaanBahan $record) {
                        $jumlahLulus   = floatval($data['jumlah_lulus']);
                        $jumlahDitolak = $record->jumlah - $jumlahLulus;
                        $catatanLulus  = $data['catatan_lulus'] ?? null;
                        $catatanDitolak = $data['catatan_ditolak'] ?? null;

                        if ($jumlahLulus === floatval($record->jumlah)) {
                            // Seluruhnya lulus
                            $record->update([
                                'status_qc'             => 'Lulus',
                                'catatan_kondisi_fisik' => $catatanLulus,
                            ]);
                        } elseif ($jumlahLulus === 0.0) {
                            // Seluruhnya ditolak
                            $record->update([
                                'status_qc'             => 'Ditolak',
                                'catatan_kondisi_fisik' => $catatanDitolak,
                            ]);
                        } else {
                            // Sebagian lulus, sebagian ditolak → split record
                            // 1. Buat record baru untuk bagian yang DITOLAK
                            $rejectedRecord = $record->replicate();
                            $rejectedRecord->jumlah             = $jumlahDitolak;
                            $rejectedRecord->status_qc          = 'Ditolak';
                            $rejectedRecord->sisa_stok          = 0;
                            $rejectedRecord->catatan_kondisi_fisik = $catatanDitolak;
                            $rejectedRecord->save();

                            // 2. Update record asli untuk bagian yang LULUS
                            $record->update([
                                'jumlah'                => $jumlahLulus,
                                'status_qc'             => 'Lulus',
                                'catatan_kondisi_fisik' => $catatanLulus,
                            ]);
                        }
                    })
                    ->visible(fn (PenerimaanBahan $record): bool =>
                        ($record->status_qc === 'Pending' || $record->status_qc === 'Karantina') &&
                        auth()->user()->hasAnyRole(['super_admin', 'Staff QC'])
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

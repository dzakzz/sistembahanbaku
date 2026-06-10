<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermintaanBahanResource\Pages;
use App\Filament\Resources\PermintaanBahanResource\RelationManagers;
use App\Models\PermintaanBahan;
use App\Models\PenerimaanBahan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PermintaanBahanResource extends Resource
{
    protected static ?string $model = PermintaanBahan::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 3;
    protected static ?string $modelLabel = 'Permintaan Bahan';
    protected static ?string $pluralModelLabel = 'Permintaan Bahan';
    protected static ?string $slug = 'permintaan-bahan';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Kepala Produksi', 'Pimpinan']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Kepala Produksi']);
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'Admin Gudang'])) {
            return true;
        }
        // Kepala Produksi hanya bisa edit miliknya sendiri yang masih Pending
        if ($user->hasRole('Kepala Produksi')) {
            return $record->user_id === $user->id && $record->status === 'Pending';
        }
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'Admin Gudang'])) {
            return true;
        }
        return false;
    }

    /**
     * Simulasikan pemotongan FIFO tanpa menyimpan ke database.
     * Digunakan untuk pratinjau sebelum persetujuan.
     */
    private static function buildFifoPreview(PermintaanBahan $record): array
    {
        $bahanBaku = $record->bahanBaku;
        $jumlah    = $record->jumlah;

        $batches = PenerimaanBahan::where('bahan_baku_id', $record->bahan_baku_id)
            ->where('status_qc', 'Lulus')
            ->where('sisa_stok', '>', 0)
            ->orderBy('tgl_masuk', 'asc')
            ->orderBy('id', 'asc')
            ->with('supplier')
            ->get();

        $remaining = $jumlah;
        $simulasi  = collect();

        foreach ($batches as $batch) {
            $diambil = min($batch->sisa_stok, $remaining);
            $simulasi->push([
                'no_batch'  => $batch->no_batch,
                'tgl_masuk' => $batch->tgl_masuk,
                'sisa_stok' => $batch->sisa_stok,
                'diambil'   => $diambil,
                'supplier'  => $batch->supplier?->nama_supplier,
            ]);
            $remaining -= $diambil;
            if ($remaining <= 0) break;
        }

        return [
            'bahanBaku' => $bahanBaku,
            'jumlah'    => $jumlah,
            'simulasi'  => $simulasi,
            'cukup'     => $remaining <= 0,
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('user_id')
                    ->default(fn () => auth()->id())
                    ->required(),
                Forms\Components\Select::make('bahan_baku_id')
                    ->relationship('bahanBaku', 'nama')
                    ->searchable()
                    ->required()
                    ->label('Bahan Baku'),
                Forms\Components\TextInput::make('jumlah')
                    ->required()
                    ->numeric()
                    ->label('Jumlah (Sesuai Satuan Bahan)'),
                Forms\Components\DatePicker::make('tgl_permintaan')
                    ->required()
                    ->default(now())
                    ->label('Tanggal Permintaan'),
                Forms\Components\DatePicker::make('tgl_dibutuhkan')
                    ->required()
                    ->label('Tanggal Dibutuhkan'),
                Forms\Components\Select::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Diproses' => 'Diproses',
                        'Disetujui' => 'Disetujui',
                        'Ditolak' => 'Ditolak',
                        'Selesai' => 'Selesai',
                    ])
                    ->required()
                    ->default('Pending')
                    ->visible(fn () => auth()->user()->hasRole(['Admin Gudang', 'super_admin']))
                    ->visibleOn('edit'),
                Forms\Components\Textarea::make('keterangan')
                    ->columnSpanFull()
                    ->label('Keterangan Tambahan'),
                Forms\Components\Textarea::make('alasan_penolakan')
                    ->columnSpanFull()
                    ->label('Alasan Penolakan')
                    ->visible(fn (Forms\Get $get) => $get('status') === 'Ditolak'),
                Forms\Components\Hidden::make('diproses_oleh')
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
                Tables\Columns\TextColumn::make('jumlah')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_permintaan')
                    ->date('d M Y')
                    ->label('Tgl Permintaan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_dibutuhkan')
                    ->date('d M Y')
                    ->label('Tgl Dibutuhkan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Diproses' => 'info',
                        'Disetujui' => 'success',
                        'Ditolak' => 'danger',
                        'Selesai' => 'success',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pemohon')
                    ->sortable(),
                Tables\Columns\TextColumn::make('pemroses.name')
                    ->label('Diproses Oleh')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Diproses' => 'Diproses',
                        'Disetujui' => 'Disetujui',
                        'Ditolak' => 'Ditolak',
                        'Selesai' => 'Selesai',
                    ]),
            ])
            ->actions([
                // ──────────────────────────────────────
                // Tombol SETUJUI — khusus dengan pratinjau FIFO
                // ──────────────────────────────────────
                Tables\Actions\Action::make('setujui_fifo')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PermintaanBahan $record) =>
                        in_array($record->status, ['Pending', 'Diproses']) &&
                        auth()->user()->hasAnyRole(['Admin Gudang', 'super_admin']) &&
                        auth()->id() !== $record->user_id
                    )
                    ->modalHeading(fn (PermintaanBahan $record) => 'Konfirmasi Persetujuan — ' . $record->bahanBaku?->nama)
                    ->modalDescription('Periksa simulasi FIFO di bawah sebelum mengkonfirmasi persetujuan.')
                    ->modalWidth('2xl')
                    ->modalContent(fn (PermintaanBahan $record) => view(
                        'filament.permintaan-bahan.pratinjau-fifo',
                        static::buildFifoPreview($record)
                    ))
                    ->modalSubmitActionLabel('✓ Setujui & Proses FIFO')
                    ->modalCancelActionLabel('Batal')
                    ->action(function (PermintaanBahan $record): void {
                        $record->status       = 'Disetujui';
                        $record->diproses_oleh = auth()->id();
                        $record->save();

                        Notification::make()
                            ->title('Permintaan disetujui')
                            ->body('Stok dipotong otomatis menggunakan metode FIFO.')
                            ->success()
                            ->send();
                    }),

                // ──────────────────────────────────────
                // Tombol VALIDASI — untuk Diproses & Ditolak saja
                // ──────────────────────────────────────
                Tables\Actions\Action::make('validasi')
                    ->label('Proses / Tolak')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->color('warning')
                    ->visible(fn (PermintaanBahan $record) =>
                        in_array($record->status, ['Pending', 'Diproses']) &&
                        auth()->user()->hasAnyRole(['Admin Gudang', 'super_admin']) &&
                        auth()->id() !== $record->user_id
                    )
                    ->form([
                        Forms\Components\Select::make('status')
                            ->label('Status Baru')
                            ->options([
                                'Diproses' => 'Diproses',
                                'Ditolak'  => 'Ditolak',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->visible(fn (Forms\Get $get) => $get('status') === 'Ditolak'),
                    ])
                    ->action(function (array $data, PermintaanBahan $record): void {
                        $record->status = $data['status'];
                        if ($data['status'] === 'Ditolak') {
                            $record->alasan_penolakan = $data['alasan_penolakan'];
                        }
                        $record->diproses_oleh = auth()->id();
                        $record->save();

                        Notification::make()
                            ->title('Status berhasil diubah')
                            ->success()
                            ->send();
                    }),

                // ──────────────────────────────────────
                // Tombol LIHAT HASIL FIFO — untuk yang sudah disetujui
                // ──────────────────────────────────────
                Tables\Actions\Action::make('hasil_fifo')
                    ->label('Lihat Hasil FIFO')
                    ->icon('heroicon-o-queue-list')
                    ->color('info')
                    ->visible(fn (PermintaanBahan $record) =>
                        in_array($record->status, ['Disetujui', 'Selesai'])
                    )
                    ->modalHeading(fn (PermintaanBahan $record) => 'Hasil FIFO — ' . $record->bahanBaku?->nama)
                    ->modalWidth('2xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(fn (PermintaanBahan $record) => view(
                        'filament.permintaan-bahan.hasil-fifo',
                        [
                            'bahanBaku' => $record->bahanBaku,
                            'jumlah'    => $record->jumlah,
                            'transaksi' => $record->transaksiKeluar?->load(['batches.penerimaanBahan.supplier', 'user']),
                        ]
                    )),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListPermintaanBahans::route('/'),
            'create' => Pages\CreatePermintaanBahan::route('/create'),
            'edit' => Pages\EditPermintaanBahan::route('/{record}/edit'),
        ];
    }
}

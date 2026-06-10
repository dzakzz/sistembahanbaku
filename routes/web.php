<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/admin/transaksi-keluar/{record}/cetak', function (\App\Models\TransaksiKeluar $record) {
    return view('transaksi-keluar.cetak', compact('record'));
})->name('filament.admin.resources.transaksi-keluars.cetak')->middleware('web');

Route::get('/admin/bahan-baku/{record}/kartu-stok', function (\App\Models\BahanBaku $record) {
    $record->load(['penerimaanBahans.supplier', 'permintaanBahans']);
    $transaksiKeluar = \App\Models\TransaksiKeluar::with(['batches.penerimaanBahan', 'user'])
        ->where('bahan_baku_id', $record->id)
        ->orderBy('tgl_keluar', 'desc')
        ->get();
    return view('bahan-baku.kartu-stok', compact('record', 'transaksiKeluar'));
})->name('bahan-baku.kartu-stok')->middleware(['web', 'auth']);

Route::get('/admin/penerimaan-bahan/{record}/label-batch', function (\App\Models\PenerimaanBahan $record) {
    $record->load(['bahanBaku', 'supplier']);
    return view('penerimaan-bahan.label-batch', compact('record'));
})->name('penerimaan-bahan.label-batch')->middleware(['web', 'auth']);

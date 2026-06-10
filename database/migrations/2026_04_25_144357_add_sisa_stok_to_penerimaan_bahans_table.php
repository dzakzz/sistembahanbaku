<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('penerimaan_bahans', function (Blueprint $table) {
            $table->integer('sisa_stok')->default(0)->after('jumlah');
        });

        // Initialize sisa_stok for existing records where status_qc is 'Lulus'
        // For simplicity in migration, just set sisa_stok = jumlah for all records
        \Illuminate\Support\Facades\DB::table('penerimaan_bahans')
            ->update(['sisa_stok' => \Illuminate\Support\Facades\DB::raw('jumlah')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerimaan_bahans', function (Blueprint $table) {
            $table->dropColumn('sisa_stok');
        });
    }
};

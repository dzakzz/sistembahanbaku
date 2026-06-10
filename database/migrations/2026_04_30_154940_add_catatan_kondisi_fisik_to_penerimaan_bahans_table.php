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
            $table->text('catatan_kondisi_fisik')->nullable()->after('status_qc');
        });
    }

    public function down(): void
    {
        Schema::table('penerimaan_bahans', function (Blueprint $table) {
            $table->dropColumn('catatan_kondisi_fisik');
        });
    }
};

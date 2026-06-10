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
        Schema::rename('books', 'bahan_bakus');

        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->renameColumn('title', 'nama');
            $table->renameColumn('author', 'satuan');
            $table->renameColumn('description', 'deskripsi');
        });

        // Make deskripsi nullable
        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->text('deskripsi')->nullable(false)->change();
        });

        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->renameColumn('nama', 'title');
            $table->renameColumn('satuan', 'author');
            $table->renameColumn('deskripsi', 'description');
        });

        Schema::rename('bahan_bakus', 'books');
    }
};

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
        Schema::create('pemasukans', function (Blueprint $table) {
            $table->id();
            $table->string('jenis'); 
            $table->string('status'); 
            $table->integer('nominal'); // atau bisa pakai $table->decimal('nominal', 15, 2); jika ada desimal
            $table->text('catatan')->nullable();
            $table->string('file')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Fungsi down gunanya untuk MENGHAPUS tabel jika di-rollback
        Schema::dropIfExists('pemasukans');
    }
};
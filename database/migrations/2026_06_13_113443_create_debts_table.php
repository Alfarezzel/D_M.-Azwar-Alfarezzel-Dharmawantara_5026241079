<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            // relasi ke supplier; kalau supplier dihapus, hutangnya ikut terhapus
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->decimal('jumlah', 12, 2);
            $table->text('keterangan')->nullable();
            $table->date('tgl_ambil');
            $table->date('tgl_jatuh_tempo');
            $table->enum('status', ['belum', 'lunas'])->default('belum');
            $table->string('foto_nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};
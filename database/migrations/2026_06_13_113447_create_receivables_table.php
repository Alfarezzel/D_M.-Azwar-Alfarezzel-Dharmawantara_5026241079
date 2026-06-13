<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receivables', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan', 100);
            $table->string('no_hp', 15)->nullable();
            $table->decimal('total_hutang', 12, 2);
            $table->decimal('sudah_dibayar', 12, 2)->default(0);
            $table->date('tgl_hutang');
            $table->text('keterangan')->nullable();
            $table->string('foto_nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receivables');
    }
};
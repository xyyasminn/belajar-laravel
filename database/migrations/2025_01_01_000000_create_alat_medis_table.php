<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_medis', function (Blueprint $table) {
            $table->id();

            // Field yang cocok dengan form
            $table->string('nama_alat');
            $table->string('kode_alat')->unique();
            $table->string('kategori');
            $table->integer('stok');
            $table->integer('harga');
            $table->text('deskripsi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_medis');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bumdes_products', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori')->nullable();
            $table->unsignedBigInteger('harga')->default(0);
            $table->string('satuan')->nullable();
            $table->string('status')->default('Tampil');
            $table->unsignedInteger('urutan')->default(1);
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('tampil_beranda')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bumdes_products');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('umkm_id')->constrained('umkms')->onDelete('cascade');
            $table->string('nama');
            $table->string('kategori')->nullable();
            $table->unsignedBigInteger('harga')->default(0);
            $table->string('satuan')->nullable();
            $table->string('status')->default('Tampil');
            $table->integer('urutan')->default(1);
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('tampil_beranda')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['umkm_id']);
            $table->dropColumn([
                'umkm_id', 'nama', 'kategori', 'harga', 'satuan',
                'status', 'urutan', 'foto', 'deskripsi', 'tampil_beranda',
            ]);
        });
    }
};

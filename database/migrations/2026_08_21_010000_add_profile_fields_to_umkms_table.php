<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->string('nama');
            $table->string('kategori')->nullable();
            $table->string('pemilik')->nullable();
            $table->string('kontak')->nullable();
            $table->string('alamat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->string('status')->default('Aktif');
            $table->boolean('tampil_beranda')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropColumn([
                'nama', 'kategori', 'pemilik', 'kontak', 'alamat',
                'deskripsi', 'foto', 'status', 'tampil_beranda',
            ]);
        });
    }
};

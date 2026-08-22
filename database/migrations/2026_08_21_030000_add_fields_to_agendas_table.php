<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->string('judul');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('jam_mulai')->nullable();
            $table->string('jam_selesai')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('kategori')->nullable();
            $table->string('penyelenggara')->nullable();
            $table->string('peserta')->nullable();
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('Akan Datang');
            $table->boolean('tampil_publik')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->dropColumn([
                'judul', 'tanggal_mulai', 'tanggal_selesai', 'jam_mulai', 'jam_selesai',
                'lokasi', 'kategori', 'penyelenggara', 'peserta', 'foto',
                'deskripsi', 'status', 'tampil_publik',
            ]);
        });
    }
};

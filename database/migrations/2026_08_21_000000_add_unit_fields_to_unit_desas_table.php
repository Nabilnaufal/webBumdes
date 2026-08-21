<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unit_desas', function (Blueprint $table) {
            $table->string('nama');
            $table->string('penanggung_jawab')->nullable();
            $table->string('kategori')->nullable();
            $table->string('kontak')->nullable();
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('program_kerja')->nullable();
            $table->string('status')->default('Aktif');
            $table->unsignedInteger('urutan')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('unit_desas', function (Blueprint $table) {
            $table->dropColumn([
                'nama', 'penanggung_jawab', 'kategori', 'kontak', 'foto',
                'deskripsi', 'program_kerja', 'status', 'urutan',
            ]);
        });
    }
};
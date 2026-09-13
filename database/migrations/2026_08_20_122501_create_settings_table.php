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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa')->default('Bumdes Desa Marindal');
            $table->string('email')->nullable();
            $table->string('alamat')->nullable();
            $table->string('deskripsi')->nullable()->default('Portal resmi Bumdes Desa Marindal dan UMKM lokal.');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

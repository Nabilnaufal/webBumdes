<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitDesa extends Model
{
    protected $fillable = [
        'nama',
        'penanggung_jawab',
        'kategori',
        'kontak',
        'foto',
        'deskripsi',
        'program_kerja',
        'status',
        'urutan',
    ];
}


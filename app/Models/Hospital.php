<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $table = "hospitals"; // atau nama tabel kamu

    protected $fillable = [
        'nama_rumah_sakit',
        'alamat',
        'telepon',
        'kapasitas',
        'pasien_dirawat',
    ];
}


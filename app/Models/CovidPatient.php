<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CovidPatient extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'covid_patients';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'nama_pasien',
        'umur',
        'jenis_kelamin',
        'alamat',
        'status_covid',
        'tanggal_periksa',
    ];

    /**
     * Relasi ke tabel test_results
     * Satu pasien bisa punya banyak hasil tes
     */
    public function testResults()
    {
        return $this->hasMany(TestResult::class, 'covid_patient_id');
    }

    /**
     * (Opsional) Relasi ke rumah sakit jika nanti ditambahkan hospital_id di tabel pasien
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }
}

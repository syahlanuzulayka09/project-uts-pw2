<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    use HasFactory;

    protected $table = 'test_results';

    protected $fillable = [
        'covid_patient_id',
        'tanggal_tes',
        'hasil_tes',
        'keterangan'
    ];

    public function patient()
    {
        return $this->belongsTo(CovidPatient::class, 'covid_patient_id');
    }
}

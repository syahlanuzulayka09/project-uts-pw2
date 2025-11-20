<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CovidController;
use App\Http\Controllers\HospitalController; // ← WAJIB DITAMBAHKAN
use App\Models\CovidPatient;
use App\Http\Controllers\TestResultController;
use App\Http\Controllers\ReportController;





// Dashboard
Route::get('/', function () {
    $totalPasien = CovidPatient::count();
    $positif = CovidPatient::where('status_covid', 'Positif')->count();
    $negatif = CovidPatient::where('status_covid', 'Negatif')->count();
    $sembuh = CovidPatient::where('status_covid', 'Sembuh')->count();

    return view('dashboard', compact('totalPasien', 'positif', 'negatif', 'sembuh'));
})->name('dashboard');

// CRUD pasien
Route::get('/covid', [CovidController::class, 'index'])->name('covid.index');
Route::get('/covid/create', [CovidController::class, 'create'])->name('covid.create');
Route::post('/covid', [CovidController::class, 'store'])->name('covid.store');
Route::get('/covid/{id}', [CovidController::class, 'show'])->name('covid.show');
Route::get('/covid/{id}/edit', [CovidController::class, 'edit'])->name('covid.edit');
Route::put('/covid/{id}', [CovidController::class, 'update'])->name('covid.update');
Route::delete('/covid/{id}', [CovidController::class, 'destroy'])->name('covid.destroy');

// CRUD Rumah Sakit
Route::resource('hospitals', HospitalController::class);
Route::get('/hospital', [HospitalController::class, 'index'])->name('hospital.index');
Route::get('/hospital/create', [HospitalController::class, 'create'])->name('hospital.create');
Route::post('/hospital/store', [HospitalController::class, 'store'])->name('hospital.store');



Route::get('/testresult', [TestResultController::class, 'index'])->name('testresultIndex');
Route::get('/testresult-create', [TestResultController::class, 'create'])->name('testresultCreate');
Route::post('/testresult-simpan', [TestResultController::class, 'store'])->name('testresultStore');
Route::get('/testresult-show/{id}', [TestResultController::class, 'show'])->name('testresultShow');
Route::get('/testresult-edit/{id}', [TestResultController::class, 'edit'])->name('testresultEdit');
Route::put('/testresult-update/{id}', [TestResultController::class, 'update'])->name('testresultUpdate');
Route::get('/testresult-delete/{id}', [TestResultController::class, 'destroy'])->name('testresultDelete');



Route::get('/report', [ReportController::class, 'index'])->name('reportIndex');
Route::get('/report/create', [ReportController::class, 'create'])->name('reportCreate');
Route::post('/report/store', [ReportController::class, 'store'])->name('reportStore');
Route::get('/report/edit/{id}', [ReportController::class, 'edit'])->name('reportEdit');
Route::post('/report/update/{id}', [ReportController::class, 'update'])->name('reportUpdate');
Route::get('/report/delete/{id}', [ReportController::class, 'destroy'])->name('reportDelete');


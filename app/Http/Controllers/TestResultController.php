<?php

namespace App\Http\Controllers;

use App\Models\TestResult;
use App\Models\CovidPatient;
use Illuminate\Http\Request;

class TestResultController extends Controller
{
    // Tampilkan semua hasil tes
    public function index()
    {
        // DEBUG: pastikan model bisa dipanggil
        $results = TestResult::with('patient')->get();

        // Jika ingin memeriksa isi sebelum render, bisa uncomment baris berikut:
        // dd($results->toArray());

        // Pastikan ini sesuai nama folder view: resources/views/testresults/index.blade.php
        return view('testresults.index', compact('results'));
    }

    // Form tambah hasil tes
    public function create()
    {
        $patients = CovidPatient::all();
        return view('testresults.create', compact('patients'));
    }

    // Simpan hasil tes baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'covid_patient_id' => 'required|exists:covid_patients,id',
            'tanggal_tes' => 'required|date',
            'hasil_tes' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        TestResult::create($validated);

        return redirect()->route('testresultIndex')
            ->with('success', 'Hasil tes berhasil ditambahkan.');
    }

    // Detail hasil tes
    public function show($id)
    {
        $result = TestResult::with('patient')->findOrFail($id);
        return view('testresults.show', compact('result'));
    }

    // Form edit hasil tes
    public function edit($id)
    {
        $result = TestResult::findOrFail($id);
        $patients = CovidPatient::all();
        return view('testresults.edit', compact('result', 'patients'));
    }

    // Update hasil tes
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'covid_patient_id' => 'required|exists:covid_patients,id',
            'tanggal_tes' => 'required|date',
            'hasil_tes' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $result = TestResult::findOrFail($id);
        $result->update($validated);

        return redirect()->route('testresultIndex')
            ->with('success', 'Data hasil tes berhasil diupdate.');
    }

    // Hapus hasil tes
    public function destroy($id)
    {
        $result = TestResult::findOrFail($id);
        $result->delete();

        return redirect()->route('testresultIndex')
            ->with('success', 'Data hasil tes berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CovidPatient;
use App\Models\TestResult;
use App\Models\Hospital;


class CovidController extends Controller
{
    // 🔹 Menampilkan semua data pasien
    public function index()
    {
        $pasiens = CovidPatient::with('testResults')->get();
        return view('covid-patient.index', compact('pasiens'));
    }

    // 🔹 Menampilkan form tambah pasien baru
    public function create()
    {
        $hospitals = Hospital::all();
        return view('covid-patient.create', compact('hospitals'));
    }

    // 🔹 Menyimpan data pasien baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'umur' => 'required|integer',
            'jenis_kelamin' => 'required|string',
            'alamat' => 'required|string',
            'status_covid' => 'required|string',
            'tanggal_periksa' => 'required|date',
        ]);

        CovidPatient::create($request->all());

        return redirect()->route('covid.index')->with('success', 'Data pasien berhasil ditambahkan!');
    }

    // 🔹 Menampilkan detail pasien
    public function show($id)
    {
        $pasien = CovidPatient::findOrFail($id);
        return view('covid-patient.show', compact('pasien'));
    }

    // 🔹 Menampilkan form edit pasien
    public function edit($id)
    {
        $pasien = CovidPatient::findOrFail($id);
        return view('covid-patient.edit', compact('pasien'));
    }

    // 🔹 Update data pasien
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'umur' => 'required|integer',
            'jenis_kelamin' => 'required|string',
            'alamat' => 'required|string',
            'status_covid' => 'required|string',
            'tanggal_periksa' => 'required|date',
        ]);

        $pasien = CovidPatient::findOrFail($id);
        $pasien->update($request->all());

        return redirect()->route('covid.index')->with('success', 'Data pasien berhasil diperbarui!');
    }

    // 🔹 Menghapus data pasien
    public function destroy($id)
    {
        $pasien = CovidPatient::findOrFail($id);
        $pasien->delete();

        return redirect()->route('covid.index')->with('success', 'Data pasien berhasil dihapus.');
    }
}

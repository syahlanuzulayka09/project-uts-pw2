<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function index()
    {
        $hospitals = Hospital::all();
        return view('hospital.index', compact('hospitals'));
    }

    public function create()
    {
        return view('hospital.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'nullable|string',
            'kapasitas' => 'nullable|integer',
            'pasien_dirawat' => 'nullable|integer',
        ]);

        Hospital::create($request->all());

        return redirect()->route('hospitals.index')
                         ->with('success', 'Data rumah sakit berhasil ditambahkan!');
    }

    public function show($id)
    {
        $hospital = Hospital::findOrFail($id);
        return view('hospital.show', compact('hospital'));
    }

    public function edit($id)
    {
        $hospital = Hospital::findOrFail($id);
        return view('hospital.edit', compact('hospital'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'nullable|string',
            'kapasitas' => 'nullable|integer',
            'pasien_dirawat' => 'nullable|integer',
        ]);

        $hospital = Hospital::findOrFail($id);
        $hospital->update($request->all());

        return redirect()->route('hospitals.index')
                         ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->delete();

        return redirect()->route('hospitals.index')
                         ->with('success', 'Data berhasil dihapus!');
    }
}

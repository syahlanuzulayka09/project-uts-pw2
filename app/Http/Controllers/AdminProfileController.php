<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminProfileController extends Controller
{
    public function index()
    {
        $admin = Admin::find(session('admin_id'));
        return view('admin.profile', compact('admin'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'password' => 'nullable|min:6'
        ]);

        $admin = Admin::find(session('admin_id'));

        $admin->name = $request->nama;

        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('adminProfile')->with('success', 'Profil berhasil diperbarui!');
    }
}

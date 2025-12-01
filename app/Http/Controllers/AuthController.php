<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginPage()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $admin = Admin::where('email', $request->email)->first();

    if ($admin && Hash::check($request->password, $admin->password)) {
        session(['admin_id' => $admin->id]);
        return redirect()->route('dashboard');
    }

    return redirect()->back()->with('error', 'Email atau Password salah!');
}


    public function logout()
    {
        session()->forget('admin_id');
        return redirect()->route('loginAdmin');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        return view('login');
    }

    // Proses login
    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            session([
                'login' => true,
                'admin' => $admin,
            ]);

            return redirect()->route('furniture.index');
        }

        return back()->with('error', 'Username atau Password salah.');
    }

    // Logout
    public function logout()
    {
        session()->flush();

        return redirect()->route('login');
    }
}
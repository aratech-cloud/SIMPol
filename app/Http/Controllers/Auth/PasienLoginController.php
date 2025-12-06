<?php

namespace App\Http\Controllers\Auth;

use App\Models\Pasien;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PasienLoginController extends Controller
{
    /**
     * Show the Pasien login form.
     */
    public function showLoginForm()
    {
        // Redirect jika sudah login
        if (Auth::guard('pasien')->check()) {
            return redirect()->route('pasien.dashboard');
        }
        
        return view('auth.pasien-login');
    }

    /**
     * Handle Pasien login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
        ]);

        $pasien = Pasien::where('nama', $request->nama)
                      ->where('alamat', $request->alamat)
                      ->first();

        if ($pasien) {
            Auth::guard('pasien')->login($pasien);
            return redirect()->intended(route('pasien.dashboard'));
        }

        return back()->withInput()->withErrors([
            'message' => 'Kredensial tidak valid'
        ]);
    }

    /**
     * Log the pasien out of the application.
     */
    public function logout()
    {
        Auth::guard('pasien')->logout();
        return redirect()->route('pasien.login');
    }
}
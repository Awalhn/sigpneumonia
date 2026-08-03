<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (\Illuminate\Support\Facades\Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $role = auth()->user()->role;
            if ($role === 'superadmin') {
                return redirect()->intended('/superadmin/dashboard');
            } elseif ($role === 'dinkes') {
                return redirect()->intended('/dinkes/dashboard');
            } else {
                return redirect()->intended('/puskesmas/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Method untuk melakukan Impersonation (Superadmin menyamar sebagai user lain)
    public function impersonate(Request $request, $id)
    {
        $currentUser = auth()->user();

        // Hanya superadmin atau user yang sedang impersonating yang boleh memicu impersonate
        if (!$currentUser->isSuperadmin() && !session()->has('impersonator_id')) {
            abort(403, 'Aksi ini hanya diperbolehkan untuk Superadmin.');
        }

        $targetUser = \App\Models\User::findOrFail($id);

        // Jika belum dalam mode impersonating, simpan ID superadmin ke session
        if (!session()->has('impersonator_id')) {
            session(['impersonator_id' => $currentUser->id]);
        }

        // Login sebagai user target
        \Illuminate\Support\Facades\Auth::loginUsingId($targetUser->id);

        // Redirect ke dashboard target
        if ($targetUser->isDinkes()) {
            return redirect('/dinkes/dashboard')->with('success', "Berhasil menyamar sebagai {$targetUser->name}.");
        } else {
            return redirect('/puskesmas/dashboard')->with('success', "Berhasil menyamar sebagai {$targetUser->name}.");
        }
    }

    // Method untuk menghentikan mode Impersonation dan kembali ke akun Superadmin
    public function stopImpersonate(Request $request)
    {
        if (session()->has('impersonator_id')) {
            $impersonatorId = session('impersonator_id');
            session()->forget('impersonator_id');

            // Login kembali sebagai Superadmin
            \Illuminate\Support\Facades\Auth::loginUsingId($impersonatorId);

            return redirect('/superadmin/dashboard')->with('success', 'Kembali ke akun Superadmin.');
        }

        return redirect('/')->with('error', 'Sesi penyamaran tidak ditemukan.');
    }

    public function logout(Request $request)
    {
        // Hapus session impersonate jika ada saat logout
        session()->forget('impersonator_id');

        \Illuminate\Support\Facades\Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

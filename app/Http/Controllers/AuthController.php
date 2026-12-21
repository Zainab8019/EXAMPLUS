<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Authentification par e-mail + mot de passe. Responsable : Membre 1 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => __('Identifiants incorrects.')])->onlyInput('email');
        }

        $request->session()->regenerate();
        // Une seule session active : on memorise la session courante
        $request->user()->forceFill(['current_session_id' => $request->session()->getId()])->save();
        session(['locale' => $request->user()->locale]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->user()->forceFill(['current_session_id' => null])->save();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard()
    {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            default => redirect()->route('student.exams.index'),
        };
    }
}

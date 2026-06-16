<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Inscription
    public function register(Request $request)
    {
        $request->validate([
            'prenom' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'prenom' => $request->prenom,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profil' => $request->profil ?? 'MEMBRE',
        ]);

        Auth::login($user);

        return $this->redirectByRole($user);
    }

    // Connexion
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            return $this->redirectByRole($user);
        }

        return back()->withErrors([
            'email' => 'Identifiants invalides.',
        ]);
    }

    // Redirection selon rôle
    private function redirectByRole($user)
    {
        switch ($user->profil) {
            case 'ADMIN':
                return redirect()->route('dashboard.admin');
            case 'GERANT':
                return redirect()->route('dashboard.gerant');
            case 'MEMBRE':
                return redirect()->route('dashboard.membre');
            default:
                return redirect('/')->with('error', 'Profil inconnu');
        }
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Déconnexion réussie !');
    }


    /*  private function redirectByRole($user)
    {
        switch ($user->profil) {
            case 'SUPER_ADMIN':
                return redirect()->route('dashboard.superadmin');
            case 'GERANT':
                return redirect()->route('dashboard.gerant');
            case 'PARTICIPANT':
            case 'MEMBRE':
                return redirect()->route('dashboard.participant');
            default:
                return redirect('/')->with('error', 'Profil inconnu');
        }
    } */
}

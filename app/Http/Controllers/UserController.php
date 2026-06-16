<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Liste des utilisateurs (Admin uniquement)
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Formulaire de création
    public function create()
    {
        return view('users.create');
    }

    // Enregistrer un nouvel utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'prenom'   => 'required|string|max:255',
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'profil'   => 'required|string',
        ]);

        User::create([
            'prenom'   => $request->prenom,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'profil'   => $request->profil,
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès');
    }

    // Afficher un utilisateur
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // Formulaire d’édition
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Mettre à jour un utilisateur
    public function update(Request $request, User $user)
    {
        $request->validate([
            'prenom' => 'required|string|max:255',
            'name'   => 'required|string|max:255',
            'email'  => 'required|string|email|unique:users,email,' . $user->id,
            'profil' => 'required|string',
        ]);

        $user->update($request->only('name', 'email', 'profil'));

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour');
    }

    // Supprimer un utilisateur
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé');
    }

    // Profil personnel (utilisateur connecté)
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    // Paramètres personnels
    public function settings()
    {
        $user = Auth::user();
        return view('user.settings', compact('user'));
    }
}

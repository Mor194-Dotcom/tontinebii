<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tontine;
use App\Models\Cotisation;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $usersCount = User::count();
        $tontinesCount = Tontine::count();
        $cotisationsCount = Cotisation::count();

        return view('dashboard.admin', compact('usersCount', 'tontinesCount', 'cotisationsCount'));
    }

    public function gerant()
    {
        // Le gérant ne voit que les tontines qu'il gère
        $tontines = Tontine::where('gerant_id', Auth::id())->get();
        $cotisations = Cotisation::whereIn('tontine_id', $tontines->pluck('id'))->get();

        return view('dashboard.gerant', compact('tontines', 'cotisations'));
    }

    public function membre()
    {
        // Le membre ne voit que ses tontines via la relation belongsToMany
        $tontines = Auth::user()->tontines;
        $cotisations = Auth::user()->cotisations;

        return view('dashboard.membre', compact('tontines', 'cotisations'));
    }
}

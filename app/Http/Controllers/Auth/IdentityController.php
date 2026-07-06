<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IdentityController extends Controller
{
    public function create()
    {
        return view('auth.identity');
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required|in:tailleur,client',
        ]);

        // On stocke le choix en session pour l'étape suivante
        session(['register_role' => $request->role]);

        return redirect()->route('register');
    }
}
<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function connecter(Request $request)
    {
        $data = $request->validate([
            'identifiant' => 'required|string',
            'password'    => 'required|string',
        ]);

        $champ = str_contains($data['identifiant'], '@') ? 'email' : 'phone';

        if (! Auth::attempt([$champ => $data['identifiant'], 'password' => $data['password'], 'role' => 'vendeur'])) {
            return back()->withErrors(['identifiant' => 'Identifiants incorrects.'])->onlyInput('identifiant');
        }

        $request->session()->regenerate();

        return redirect()->route('vendeur.activation');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Acheteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcheteurController extends Controller
{
    private const MESSAGES = [
        'required' => 'Veuillez remplir tous les champs.',
        'email' => 'Adresse e-mail invalide.',
        'email.unique' => 'Cette adresse e-mail a déjà un compte.',
        'telephone.unique' => 'Ce numéro est déjà utilisé.',
        'telephone.regex' => 'Numéro de téléphone invalide.',
        'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'password.confirmed' => 'Les deux mots de passe sont différents.',
    ];

    public function verifier(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:255'], self::MESSAGES);

        return response()->json(['existe' => Acheteur::where('email', mb_strtolower($data['email']))->exists()]);
    }

    public function connexion(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string'], self::MESSAGES);
        $data['email'] = mb_strtolower($data['email']);

        if (! Auth::guard('acheteur')->attempt($data, $request->boolean('remember'))) {
            return response()->json(['message' => 'Mot de passe incorrect.'], 422);
        }
        $request->session()->regenerate();

        return response()->json(['ok' => true]);
    }

    public function inscription(Request $request)
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->email))]);

        $data = $request->validate([
            'prenom' => 'required|string|max:60',
            'nom' => 'required|string|max:60',
            'email' => 'required|email|max:255|unique:acheteurs,email',
            'telephone' => ['required', 'regex:/^\+?[\d\s.\-]{8,20}$/', 'unique:acheteurs,telephone'],
            'password' => 'required|string|min:8|confirmed',
        ], self::MESSAGES);

        Auth::guard('acheteur')->login(Acheteur::create($data));
        $request->session()->regenerate();

        return response()->json(['ok' => true]);
    }

    // ne déconnecte que l'acheteur : le panier est conservé
    public function deconnexion(Request $request)
    {
        Auth::guard('acheteur')->logout();
        $request->session()->regenerate();

        return redirect()->route('accueil');
    }
}
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = mb_strtolower(trim($credentials['email']));

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if ($request->user()->role === 'vendeur') {
    return redirect()->away('http://127.0.0.1:8012/vendeur/activation');
}

// un client revient à la page qu'il consultait
return redirect()->intended(route('accueil'));

            $user = $request->user();
            $vendeurUrl = rtrim((string) config('services.vendeur.url', 'http://127.0.0.1:8012'), '/');

            if (auth()->user()->role === 'vendeur') {
            return redirect()->away('http://127.0.0.1:8012/vendeur/activation');
            }

            if (optional($user?->shop)->is_active) {
                return redirect()->away($vendeurUrl . '/vendeur/dashboard');
            }

            return redirect()->away($vendeurUrl . '/vendeur/activation');
        }

        throw ValidationException::withMessages([
            'email' => 'Adresse e-mail ou mot de passe incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('connexion');
    }
}

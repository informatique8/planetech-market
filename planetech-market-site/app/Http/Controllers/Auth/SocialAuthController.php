<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $provider)
    {
        abort_unless(
            in_array($provider, ['google', 'facebook']),
            404
        );

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        abort_unless(
            in_array($provider, ['google', 'facebook']),
            404
        );

        try {
            $socialUser = Socialite::driver($provider)->user();

            $user = User::where('social_provider', $provider)
                ->where('social_id', $socialUser->getId())
                ->first();

            if (!$user) {
                $user = User::where('email', $socialUser->getEmail())
                    ->first();

                if ($user) {
                    $user->update([
                        'social_provider' => $provider,
                        'social_id' => $socialUser->getId(),
                    ]);
                } else {
                    $user = User::create([
                        'name' => $socialUser->getName()
                            ?? $socialUser->getNickname()
                            ?? 'Vendeur',
                        'email' => $socialUser->getEmail(),
                        'password' => Str::random(40),
                        'social_provider' => $provider,
                        'social_id' => $socialUser->getId(),
                    ]);
                }
            }

            Auth::login($user);
            request()->session()->regenerate();

            return redirect()->route('accueil');

        } catch (\Exception $e) {
            return redirect()->route('connexion')
                ->withErrors([
                    'social' => 'La connexion avec ce service a échoué. Réessayez.'
                ]);
        }
    }
}
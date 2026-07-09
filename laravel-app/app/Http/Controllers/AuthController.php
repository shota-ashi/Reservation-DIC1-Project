<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Authentification par session Laravel (Auth natif).
 * Après connexion : redirect()->intended() ramène l'utilisateur
 * vers la page protégée d'où il venait (ex: réservation en cours).
 */
class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        $this->rememberRedirect($request);

        return view('auth.login');
    }

    public function showRegister(Request $request): View
    {
        $this->rememberRedirect($request);

        return view('auth.register');
    }

    /**
     * Mémorise ?redirect=... comme destination post-connexion
     * (uniquement un chemin relatif : anti open-redirect).
     * Utilisé quand on vient de "Réserver" sur une page chambre.
     */
    private function rememberRedirect(Request $request): void
    {
        $target = $request->query('redirect');
        if ($target && !preg_match('#^(https?:)?//#i', $target) && str_starts_with($target, '/')) {
            session(['url.intended' => url($target)]);
        }
    }

    /** POST /connexion */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            // Message identique pour email inconnu / mauvais mot de passe
            return back()->withErrors(['email' => __('auth.failed')])->onlyInput('email');
        }

        // Regénère l'ID de session (anti-fixation)
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    /** POST /inscription — Nom et Prénom séparés, rôle client imposé. */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'last_name' => ['required', 'string', 'max:60'],
            'first_name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            ...$data,
            'role' => 'client', // jamais fourni par le client (les admins sont créés en base)
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    /** POST /deconnexion */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

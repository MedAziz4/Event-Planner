<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AeAuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLogin()
    {
        return view('Ae-auth.login');
    }

    // Traiter la connexion
    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'email'    => 'required|email',
                'password' => 'required',
            ],
            [
                'email.required'    => 'L\'email est obligatoire.',
                'email.email'       => 'L\'email doit être valide.',
                'password.required' => 'Le mot de passe est obligatoire.',
            ]
        );

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended(route('Ae.admin.dashboard'));
            }

            return redirect()->intended(route('Ae.events.index'));
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    // Afficher le formulaire d'inscription
    public function showRegister()
    {
        return view('Ae-auth.register');
    }

    // Traiter l'inscription
    public function register(Request $request)
    {
        $validated = $request->validate(
            [
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'phone'    => 'nullable|string|max:20',
                'password' => ['required', 'confirmed', Password::min(8)],
            ],
            [
                'name.required'     => 'Le nom est obligatoire.',
                'email.required'    => 'L\'email est obligatoire.',
                'email.email'       => 'L\'email doit être valide.',
                'email.unique'      => 'Cet email est déjà utilisé.',
                'password.required' => 'Le mot de passe est obligatoire.',
                'password.confirmed'=> 'Les mots de passe ne correspondent pas.',
                'password.min'      => 'Le mot de passe doit contenir au moins 8 caractères.',
            ]
        );

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role'     => 'user',
        ]);

        Auth::login($user);

        return redirect()
            ->route('Ae.events.index')
            ->with('success', 'Compte créé avec succès ! Bienvenue sur Event Planner.');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('Ae.events.index');
    }
}

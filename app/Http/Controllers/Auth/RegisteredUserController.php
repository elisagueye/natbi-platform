<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

use App\Notifications\NouvelleInscriptionNotification; // Notification ajoutée

class RegisteredUserController extends Controller
{
    /**
     * Affiche le formulaire d'inscription.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Traite l'inscription d'un nouvel utilisateur.
     */
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', 'in:client,investisseur,membre'],
            'sous_role' => ['required_if:role,membre', 'nullable', 'string', 'max:255'],
            'justificatif' => ['required_if:role,membre,investisseur', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Traitement du justificatif
        $justificatifPath = null;
        if ($request->hasFile('justificatif')) {
            $justificatifPath = $request->file('justificatif')->store('justificatifs', 'public');
        }

        // Création de l'utilisateur
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'sous_role' => $validated['role'] === 'membre' ? $validated['sous_role'] : null,
            'valide' => $validated['role'] === 'client',
            'justificatif' => $justificatifPath,
        ]);

        // Événement Laravel
        event(new Registered($user));

        //  Notification admin si inscription membre ou investisseur
        if (in_array($user->role, ['membre', 'investisseur'])) {
            $admin = User::where('role', 'admin')->first();
            if ($admin) {
                $admin->notify(new NouvelleInscriptionNotification($user));
            }
        }

        // Détermination de la redirection
        $redirectRoute = match($user->role) {
            'client' => 'commandes.client',
            'membre', 'investisseur' => 'en-attente',
            default => 'login',
        };

        // Connexion automatique si client
        if ($user->valide) {
            Auth::login($user);
            return response()->json([
                'redirect' => route($redirectRoute),
                'message' => 'Inscription réussie! Vous êtes maintenant connecté.',
            ]);
        }

        // Message pour membre/investisseur
        return response()->json([
            'redirect' => route('en-attente'),
            'message' => 'Votre demande est en cours de validation.',
        ]);
    }
}

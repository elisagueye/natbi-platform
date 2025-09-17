<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserValidationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Affiche les utilisateurs en attente de validation avec filtres.
     */
    public function index(Request $request)
    {
        $query = User::where('valide', false);

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->role === 'membre' && $request->filled('sous_role')) {
            $query->where('sous_role', $request->sous_role);
        }

        $utilisateurs = $query->orderByDesc('created_at')->get();

        return view('admin.validations.index', compact('utilisateurs'));
    }

    /**
     * Valide un utilisateur.
     */
    public function valider(User $user)
    {
        $user->update(['valide' => true]);
        return redirect()->back()->with('success', 'Utilisateur validé.');
    }

    /**
     * Bloque un utilisateur validé.
     */
    public function bloquer(User $user)
    {
        $user->update(['valide' => false]);
        return redirect()->back()->with('success', 'Utilisateur bloqué.');
    }

    /**
     * Supprime un utilisateur sauf les administrateurs.
     */
    public function supprimer(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Impossible de supprimer un administrateur.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Utilisateur supprimé.');
    }

    /**
     * Liste des utilisateurs validés avec filtres.
     */
    public function utilisateursValides(Request $request)
    {
        $query = User::where('valide', true);

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('sous_role')) {
            $query->where('sous_role', $request->sous_role);
        }

        if ($request->filled('date_inscription')) {
            $query->whereDate('created_at', $request->date_inscription);
        }

        $utilisateurs = $query->latest()->get();

        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }
}

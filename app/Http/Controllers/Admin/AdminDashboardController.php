<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Produit;
use App\Models\Projet;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
   public function index()
{
    $usersEnAttente = User::where('valide', false)->count();
    
    return view('admin.dashboard', [
        'totalMembres' => User::where('role', 'membre')->count(),
        'totalInvestisseurs' => User::where('role', 'investisseur')->count(),
        'totalClients' => User::where('role', 'client')->count(),
        'enAttente' => $usersEnAttente,
        'pendingValidations' => $usersEnAttente, // Utilisation de la même variable
        
        'totalProduits' => Produit::count(),
        'stockTotal' => Produit::sum('stock'),
        
        'projetsSoumis' => Projet::count(),
        'projetsValidés' => Projet::where('valide', true)->count(),
    ]);
}
}

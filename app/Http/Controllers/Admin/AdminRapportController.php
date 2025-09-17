<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; 
 

class AdminRapportController extends Controller
{
    public function global()
{
    return view('admin.rapports.global', [
        'nbUsers' => \App\Models\User::count(),
        'nbProduits' => \App\Models\Produit::count(),
        'stockTotal' => \App\Models\Produit::sum('stock'),
        'nbCotisations' => \App\Models\Cotisation::count(),
        'nbProjets' => \App\Models\Projet::count(),
        'nbParticipations' => \App\Models\Participation::count(),
    ]);
}
public function generate()
{
    $data = [
        'nbUsers' => \App\Models\User::count(),
        'nbProduits' => \App\Models\Produit::count(),
        'stockTotal' => \App\Models\Produit::sum('stock'),
        'nbCotisations' => \App\Models\Cotisation::count(),
        'nbProjets' => \App\Models\Projet::count(),
        'nbParticipations' => \App\Models\Participation::count(),
    ];

    $pdf = PDF::loadView('admin.rapports.pdf', $data);

    return $pdf->download('rapport-global.pdf');
}



}

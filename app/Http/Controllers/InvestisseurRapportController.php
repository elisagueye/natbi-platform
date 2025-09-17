<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvestisseurRapportController extends Controller
{
   public function index()
{
    $user = Auth::user();
    $projets = $user->projetsInvestis()->withPivot('montant_investi')->get();

    return view('rapports.rapport_projet', compact('user', 'projets'));
}

public function telecharger()
{
    $user = Auth::user();
    $projets = $user->projetsInvestis()->withPivot('montant_investi')->get();

    $pdf = Pdf::loadView('rapports.rapport_projet', compact('user', 'projets'));
    return $pdf->download('rapport_investisseur.pdf');
}
public function genererPdf()
{
    $user = auth()->user();
    $projets = $user->projetsInvestis()->with('membre')->get();

    $pdf = PDF::loadView('rapports.rapport_investisseur', compact('user', 'projets'));

    return $pdf->download('rapport_projet.pdf');
}


}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\NouvelleCotisationNotification;

class AdminCotisationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $cotisations = Cotisation::with('membre')->latest()->get();
        return view('admin.cotisations.index', compact('cotisations'));
    }

    public function create()
    {
        $membres = User::where('role', 'membre')->get();
        return view('admin.cotisations.create', compact('membres'));
    }

    public function store(Request $request)
    {
        // ✅ Validation sécurisée
        $validated = $request->validate([
            'membre_id' => 'required|exists:users,id',
            'montant'   => 'required|numeric|min:0',
            'date'      => 'required|date',
        ]);

        // ✅ Création via tableau validé
        $cotisation = Cotisation::create([
            'membre_id' => $validated['membre_id'],
            'montant'   => $validated['montant'],
            'date'      => $validated['date'],
            'type'      => 'mensuelle', // Valeur par défaut
        ]);

        //  Envoi de la notification
        $membre = User::find($validated['membre_id']);
        if ($membre) {
            $membre->notify(new NouvelleCotisationNotification($cotisation));
        }

        return redirect()->route('admin.cotisations.index')->with('success', 'Cotisation enregistrée.');
    }

    public function destroy(Cotisation $cotisation)
    {
        $cotisation->delete();
        return back()->with('success', 'Cotisation supprimée.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use Illuminate\Http\Request;
use App\Notifications\NouvelleActiviteNotification;
use App\Models\User;


class AdminActiviteController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Affiche la liste des activités
     */
    public function index()
    {
        $activites = Activite::latest()->get();
        return view('admin.activites.index', compact('activites'));
    }

    /**
     * Formulaire de création d'une activité
     */
    public function create()
    {
        return view('admin.activites.create');
    }

    /**
     * Enregistre une nouvelle activité
     */
   

public function store(Request $request)
{
    $request->validate([
        'titre'       => 'required|string|max:255',
        'type'        => 'required|string',
        'date'        => 'required|date',
        'lieu'        => 'required|string|max:255',
        'description' => 'nullable|string',
        'publie'      => 'nullable|boolean',
    ]);

    $activite = Activite::create([
        'titre'       => $request->titre,
        'type'        => $request->type,
        'date'        => $request->date,
        'lieu'        => $request->lieu,
        'description' => $request->description,
        'publie'      => $request->has('publie') ? 1 : 0,
    ]);

    if ($activite->publie) {
        $membres = User::where('role', 'membre')->get();
        foreach ($membres as $membre) {
            $membre->notify(new NouvelleActiviteNotification($activite));
        }
    }

    return redirect()->route('admin.activites.index')->with('success', 'Activité créée avec succès.');
}


    /**
     * Publie une activité
     */
    public function publier($id)
    {
        $activite = Activite::findOrFail($id);
        $activite->publie = true;
        $activite->save();

        return redirect()->back()->with('success', 'Activité publiée avec succès.');
    }
     public function edit($id)
    {
        $activite = Activite::findOrFail($id);
        return view('admin.activites.edit', compact('activite'));
    }
    Public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'type' => 'required|string', // réunion, formation, récolte
        ]);

        $activite = Activite::findOrFail($id);
        $activite->update($request->all());

        return redirect()->route('admin.activites.index')->with('success', 'Activité mise à jour avec succès.');
    }

    public function destroy($id)
{
    $activite = Activite::findOrFail($id);
    $activite->delete();

    return redirect()->back()->with('success', 'Activité supprimée avec succès.');
}

}

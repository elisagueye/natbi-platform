<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participation;
use App\Models\User;
use Illuminate\Http\Request;

class AdminParticipationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $query = Participation::with('membre');

        if ($request->filled('membre_id')) {
            $query->where('membre_id', $request->membre_id);
        }

        if ($request->filled('activite')) {
            $query->where('activite', 'like', '%' . $request->activite . '%');
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $participations = Participation::paginate(10);
        $participations = Participation::with(['user', 'activite'])->paginate(10);



        $membres = User::where('role', 'membre')->get();

        return view('admin.participations.index', compact('participations', 'membres'));
    }
}

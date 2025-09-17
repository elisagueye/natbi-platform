<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model {
    use HasFactory;
    protected $fillable = ['titre', 'description', 'montant_total', 'statut', 'membre_id', 'valide',
    'statut','desactive'];

    public function membre() {
        return $this->belongsTo(User::class, 'membre_id');
    }

    
    public function investisseurs()
{
    return $this->belongsToMany(User::class, 'investisseur_projet')
                ->withPivot('montant_investi')
                ->withTimestamps();
}
public function estFinance()
{
    return $this->montant_collecte >= $this->montant_total;
}

public function montantCollecte()
{
    return $this->investisseurs()->sum('montant_investi');
}

public function progressionFinancement()
{
    if ($this->montant_total > 0) {
        return round(($this->montantCollecte() / $this->montant_total) * 100);
    }
    return 0;
}

public function getMontantCollecteAttribute()
{
    return $this->investisseurs->sum(function ($investisseur) {
        return $investisseur->pivot->montant_investi;
    });
}


}


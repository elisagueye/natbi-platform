<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

   protected $fillable = [
    'nom',
    'description',
    'prix',
    'quantite',
    'categorie',
    'membre_id',
    'stock',
    'image',
    'telephone',
];

    // Relation : un produit appartient à un membre (vendeur)
    public function membre()
    {
        return $this->belongsTo(User::class, 'membre_id');
    }

    public function commandes()
{
    return $this->belongsToMany(Commande::class, 'produit_commande')
                ->withPivot('quantite', 'prix_unitaire')
                ->withTimestamps();
}

}
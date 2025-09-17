<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
  protected $attributes = [
    'statut' => 'prete_a_expedier',
    'transporteur' => 'Natbi Express',
    'numero_suivi' => 'N/A',
    'adresse' => 'Adresse non spécifiée'
];

protected $fillable = [
    'commande_id',
    'statut',
    'transporteur', 
    'numero_suivi',
    'date_livraison',
    'adresse',
    'type'
];
protected $casts = [
    'date_livraison' => 'date'
];

   public function commande()
{
    return $this->belongsTo(Commande::class)->withDefault();
}
    // app/Models/Livraison.php
const STATUTS = [
    'prete_a_expedier' => 'Prête à expédier',
    'en_preparation' => 'En préparation',
    'expediee' => 'Expédiée',
    'livree' => 'Livrée'
];
}
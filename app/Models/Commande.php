<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Commande extends Model
{
    use HasFactory, SoftDeletes;

    // Constantes pour les statuts
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_PAYEE = 'payée';
    const STATUT_LIVREE = 'livrée';
    const STATUT_ANNULEE = 'annulée';

    protected $fillable = [
        'reference_paiement',
        'total', 
        'statut', 
        'client_id',
        'is_hidden',
        'deleted_at' // Ajouté pour SoftDeletes
    ];

    protected $casts = [
        'total' => 'float',
        'is_hidden' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    protected $attributes = [
        'statut' => self::STATUT_EN_ATTENTE,
        'is_hidden' => false
    ];

    /**
     * Relation avec le client
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Relation avec les produits
     */
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'produit_commande')
            ->withPivot([
                'quantite', 
                'prix_unitaire',
                'variante'
            ])
            ->withTimestamps();
    }

    /**
     * Relation avec la livraison
     */
    public function livraison()
    {
        return $this->hasOne(Livraison::class)->withDefault();
    }

    /**
     * Scope pour les commandes visibles
     */
    public function scopeVisible($query)
    {
        return $query->where('is_hidden', false);
    }

    /**
     * Scope pour les commandes actives (non supprimées)
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Scope pour les commandes par statut
     */
    public function scopeByStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Vérifie si la commande peut être annulée
     */
    public function canBeCancelled()
    {
        return $this->statut === self::STATUT_EN_ATTENTE;
    }

    /**
     * Vérifie si la commande peut être payée
     */
    public function canBePaid()
    {
        return $this->statut === self::STATUT_EN_ATTENTE;
    }

    /**
     * Vérifie si la commande peut être masquée
     */
    public function canBeHidden()
    {
        return !$this->is_hidden;
    }

    /**
     * Accesseur pour le statut lisible
     */
    public function getStatutLibelleAttribute()
    {
        $statuts = [
            self::STATUT_EN_ATTENTE => 'En attente',
            self::STATUT_PAYEE => 'Payée',
            self::STATUT_LIVREE => 'Livrée',
            self::STATUT_ANNULEE => 'Annulée'
        ];

        return $statuts[$this->statut] ?? $this->statut;
    }

    /**
     * Accesseur pour le total formaté
     */
    public function getTotalFormateAttribute()
    {
        return number_format($this->total, 2, ',', ' ') . ' FCFA';
    }

    /**
     * Accesseur pour vérifier si la commande est supprimée
     */
    public function getEstSupprimeeAttribute()
    {
        return !is_null($this->deleted_at);
    }

    public function paiement()
{
    return $this->hasOne(Paiement::class);
}

public function getEstPayeeAttribute()
{
    return $this->statut === self::STATUT_PAYEE && 
           ($this->relationLoaded('paiement') ? $this->paiement : null);
}
}
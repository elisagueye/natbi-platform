<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Database\Eloquent\Collection;
use App\Models\{
    Produit,
    Projet,
    Cotisation,
    Commande,
    Participation,
    Rapport
};

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $role
 * @property string|null $sous_role
 * @property bool|null $valide
 * @property string|null $justificatif
 * @property string $password
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Collection<int, Produit> $produits
 * @property-read Collection<int, Projet> $projets
 * @property-read Collection<int, Projet> $projetsInvestis
 * @property-read Collection<int, Cotisation> $cotisations
 * @property-read Collection<int, Commande> $commandes
 * @property-read Collection<int, Participation> $participations
 * @property-read Collection<int, Rapport> $rapports
 * @property-read Collection<int, DatabaseNotification> $notifications
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'sous_role',
        'valide',
        'justificatif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'valide' => 'boolean',
        'password' => 'hashed',
    ];

    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class, 'membre_id');
    }

    public function projets(): HasMany
    {
        return $this->hasMany(Projet::class, 'membre_id');
    }

    public function projetsInvestis(): BelongsToMany
    {
        return $this->belongsToMany(Projet::class, 'investisseur_projet')
                    ->withPivot('montant_investi')
                    ->withTimestamps();
    }

    public function cotisations(): HasMany
    {
        return $this->hasMany(Cotisation::class, 'membre_id');
    }

    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class, 'client_id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(Participation::class, 'membre_id');
    }

    public function rapports(): HasMany
    {
        return $this->hasMany(Rapport::class, 'user_id');
    }

    public function paiements()
{
    return $this->hasMany(Paiement::class);
}

public function livraisons()
{
    return $this->hasManyThrough(
        Livraison::class,
        Commande::class,
        'client_id', // Clé étrangère sur la table commandes
        'commande_id', // Clé étrangère sur la table livraisons
        'id', // Clé locale sur users
        'id' // Clé locale sur commandes
    );
}
}

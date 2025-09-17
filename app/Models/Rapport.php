<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Rapport extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'contenu',
        'date',
        'type',
        'user_id',
    ];

    /**
     * Relation : un rapport appartient à un utilisateur
     */
    public function user()
{
    return $this->belongsTo(User::class);
}

    /**
     * Générer un rapport individuel pour un membre
     */
    public static function genererIndividuelPour(User $membre)
    {
        return static::create([
            'titre'     => 'Rapport individuel de ' . $membre->name,
            'contenu'   => 'Contenu généré automatiquement : cotisations, participations, produits, etc.',
            'date'      => now(),
            'type'      => 'individuel',
            'user_id'   => $membre->id,
        ]);
    }

    /**
     * Générer un rapport de projet pour un investisseur
     */
    public static function genererProjetPour(User $investisseur, Projet $projet)
    {
        return static::create([
            'titre'     => 'Rapport du projet : ' . $projet->titre,
            'contenu'   => 'Contenu généré : avancement, fonds collectés, détails...',
            'date'      => now(),
            'type'      => 'projet',
            'user_id'   => $investisseur->id,
        ]);
    }

    /**
     * Générer un rapport global (admin)
     */
    public static function genererGlobalPour(User $admin)
    {
        return static::create([
            'titre'     => 'Rapport global coopérative',
            'contenu'   => 'Statistiques globales sur les ventes, projets, membres, etc.',
            'date'      => now(),
            'type'      => 'global',
            'user_id'   => $admin->id,
        ]);
    }
}

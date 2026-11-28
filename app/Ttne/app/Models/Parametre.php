<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parametre extends Model
{
    /** @use HasFactory<\Database\Factories\ParametreFactory> */
    use HasFactory;


    /*
    |--------------------------------------------------------------------------
    | ATTRIBUT PRINCIPAL D'AFFICHAGE
    |--------------------------------------------------------------------------
    */

    protected $nomAttribut = 'libelle';


    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'code',
        'libelle',
        'type_parametre_id',
        'is_active',
        'description',
        'supprimer',
        'created_at',
        'updated_at',
    ];


    /*
    |--------------------------------------------------------------------------
    | NOM D'AFFICHAGE UNIVERSEL
    |--------------------------------------------------------------------------
    */

    public function getDisplayName(): string
    {
        return $this->{$this->nomAttribut}
            ?? class_basename($this) . ' #' . $this->id;
    }


    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC TYPE PARAMÈTRE
    |--------------------------------------------------------------------------
    */

    public function typeParametre()
    {
        return $this->belongsTo(
            TypeParametre::class,
            'type_parametre_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PIÈCES — TYPE
    |--------------------------------------------------------------------------
    */

    public function piecesType(): HasMany
    {
        return $this->hasMany(
            Piece::class,
            'type_piece_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PIÈCES — STATUT
    |--------------------------------------------------------------------------
    */

    public function piecesStatut(): HasMany
    {
        return $this->hasMany(
            Piece::class,
            'statut_piece_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UTILISATEURS — STATUT DU COMPTE
    |--------------------------------------------------------------------------
    */

    public function utilisateursStatut(): HasMany
    {
        return $this->hasMany(
            User::class,
            'statut_compte_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GROUPES — MODE DE DISTRIBUTION
    |--------------------------------------------------------------------------
    */

    public function groupesModeDistribution(): HasMany
    {
        return $this->hasMany(
            Groupe::class,
            'mode_distribution_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GROUPES — VALIDATION MEMBRE
    |--------------------------------------------------------------------------
    */

    public function groupesValidationMembre(): HasMany
    {
        return $this->hasMany(
            Groupe::class,
            'validation_membre_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GROUPES — VISIBILITÉ
    |--------------------------------------------------------------------------
    */

    public function groupesVisibilite(): HasMany
    {
        return $this->hasMany(
            Groupe::class,
            'visibilite_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GROUPES — STATUT
    |--------------------------------------------------------------------------
    */

    public function groupesStatut(): HasMany
    {
        return $this->hasMany(
            Groupe::class,
            'statut_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PARTICIPATIONS — STATUT
    |--------------------------------------------------------------------------
    |
    | Type de paramètre :
    | STATUT-PARTICIPATION-GROUPE (type 9).
    |
    | Attente, actif, refusé, exclu ou démission.
    |
    */

    public function membres(): HasMany
    {
        return $this->hasMany(
            GroupeMembre::class,
            'statut_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | INVITATIONS — STATUT
    |--------------------------------------------------------------------------
    |
    | Type de paramètre :
    | STATUT-INVITATION-GROUPE (type 8).
    |
    | Attente, acceptée, refusée, expirée ou annulée.
    |
    */

    public function groupeInvitations(): HasMany
    {
        return $this->hasMany(
            GroupeInvitation::class,
            'statut_id'
        );
    }
}

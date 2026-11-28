<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupeInvitation extends Model
{
    use HasFactory;


    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'groupe_invitations';


    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTS AUTORISÉS
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'groupe_id',
        'utilisateur_id',
        'telephone',
        'invite_par',
        'canal',
        'statut_id',
        'date_envoi',
        'date_reponse',
        'date_expiration',
        'token',
        'supprimer',
    ];


    /*
    |--------------------------------------------------------------------------
    | CONVERSIONS DES ATTRIBUTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'groupe_id' => 'integer',
        'utilisateur_id' => 'integer',
        'invite_par' => 'integer',
        'statut_id' => 'integer',

        'date_envoi' => 'datetime',
        'date_reponse' => 'datetime',
        'date_expiration' => 'datetime',

        'supprimer' => 'boolean',
    ];


    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC LE GROUPE
    |--------------------------------------------------------------------------
    */

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(
            Groupe::class,
            'groupe_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC L'UTILISATEUR INVITÉ
    |--------------------------------------------------------------------------
    |
    | Nullable : une invitation peut être envoyée à un
    | numéro de téléphone sans compte utilisateur.
    |
    */

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'utilisateur_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC L'UTILISATEUR QUI INVITE
    |--------------------------------------------------------------------------
    */

    public function invitant(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'invite_par'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC LE STATUT DE L'INVITATION
    |--------------------------------------------------------------------------
    |
    | Attente, acceptée, refusée, expirée ou annulée.
    |
    */

    public function statut(): BelongsTo
    {
        return $this->belongsTo(
            Parametre::class,
            'statut_id'
        );
    }
}

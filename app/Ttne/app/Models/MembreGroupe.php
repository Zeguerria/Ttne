<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembreGroupe extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'membre_groupes';

    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTS AUTORISÉS
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'groupe_id',
        'utilisateur_id',
        'role_groupe_id',
        'statut_id',
        'position',
        'montant_depot',
        'date_demande',
        'date_validation',
        'valider_par',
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
        'role_groupe_id' => 'integer',
        'statut_id' => 'integer',
        'position' => 'integer',
        'montant_depot' => 'integer',
        'date_demande' => 'datetime',
        'date_validation' => 'datetime',
        'valider_par' => 'integer',
        'supprimer' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC GROUPE
    |--------------------------------------------------------------------------
    */

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class, 'groupe_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC RÔLE GROUPE
    |--------------------------------------------------------------------------
    */

    public function roleGroupe(): BelongsTo
    {
        return $this->belongsTo(RoleGroupe::class, 'role_groupe_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC PARAMÈTRE (STATUT)
    |--------------------------------------------------------------------------
    */

    public function statut(): BelongsTo
    {
        return $this->belongsTo(Parametre::class, 'statut_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION AVEC LE VALIDATEUR
    |--------------------------------------------------------------------------
    */

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valider_par');
    }

    /*
|--------------------------------------------------------------------------
| SCOPE : PARTICIPATIONS ACTIVES
|--------------------------------------------------------------------------
*/

public function scopeActifs($query)
{
    return $query
        ->where('supprimer', 0)
        ->whereHas('statut', function ($q) {
            $q->where('code', 'S-GM-ACTIF')
                ->where('supprimer', 0)
                ->where('is_active', 1);
        });
}
}

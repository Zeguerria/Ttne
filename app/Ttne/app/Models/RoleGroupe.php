<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoleGroupe extends Model
{
    /** @use HasFactory<\Database\Factories\RoleGroupeFactory> */
    use HasFactory;


    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'nom',
        'code',
        'slug',
        'description',
        'supprimer',
        'active',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'supprimer' => 'boolean',
        'active' => 'boolean',
    ];


    /*
    |--------------------------------------------------------------------------
    | MEMBRES AYANT CE RÔLE
    |--------------------------------------------------------------------------
    |
    | Récupère les membres qui possèdent ce rôle dans un groupe.
    |
    */

    public function membres(): HasMany
    {
        return $this->hasMany(
            GroupeMembre::class,
            'role_groupe_id'
        );
    }
}

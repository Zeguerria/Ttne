<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategorieNotification extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | ATTRIBUT PRINCIPAL D'AFFICHAGE
    |--------------------------------------------------------------------------
    */

    protected $nomAttribut = 'nom';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'code',
        'nom',
        'slug',
        'description',
        'icone',
        'couleur',
        'ordre',
        'actif',
        'supprimer',
        'created_at',
        'updated_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'ordre' => 'integer',
        'actif' => 'boolean',
        'supprimer' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function notifications()
    {
        return $this->hasMany(
            NotificationUtilisateur::class,
            'categorie_notification_id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActives($query)
    {
        return $query
            ->where('actif', true)
            ->where('supprimer', false);
    }

    public function scopeNonSupprimees($query)
    {
        return $query->where('supprimer', false);
    }
        public function scopeSupprimees($query)
    {
        return $query->where('supprimer', true);
    }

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
}

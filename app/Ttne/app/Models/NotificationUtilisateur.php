<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationUtilisateur extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TABLE ET ATTRIBUT PRINCIPAL
    |--------------------------------------------------------------------------
    */

    protected $table = 'notifications_utilisateurs';

    protected $nomAttribut = 'titre';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'categorie_notification_id',
        'code',
        'titre',
        'message',
        'donnees',
        'lien',
        'lu_le',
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
        'donnees' => 'array',
        'lu_le' => 'datetime',
        'supprimer' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Utilisateur destinataire.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Catégorie de la notification.
     */
    public function categorieNotification()
    {
        return $this->belongsTo(
            CategorieNotification::class,
            'categorie_notification_id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeNonSupprimees($query)
    {
        return $query->where('supprimer', false);
    }

    public function scopeSupprimees($query)
    {
        return $query->where('supprimer', true);
    }

    public function scopeNonLues($query)
    {
        return $query->whereNull('lu_le');
    }

    public function scopeLues($query)
    {
        return $query->whereNotNull('lu_le');
    }

    public function scopeDeCategorie($query, $categorieId)
    {
        return $query->where('categorie_notification_id', $categorieId);
    }

    public function scopePourUtilisateur($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeDisponibles($query)
    {
        return $query
            ->where('supprimer', false)
            ->with('categorieNotification');
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES DE GESTION
    |--------------------------------------------------------------------------
    */

    public function estLue(): bool
    {
        return !is_null($this->lu_le);
    }

    public function estNonLue(): bool
    {
        return is_null($this->lu_le);
    }

    public function estSupprimee(): bool
    {
        return (bool) $this->supprimer;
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

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Groupe;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;


    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'prenom',
        'slug',
        'date_refus',
        'photo',
        'telephone',
        'email',
        'profile_photo_path',
        'password',
        'date_naissance',
        'profil_id',
        'statut_compte_id',
        'derniere_connexion',
        'derniere_ip',
        'supprimer',
        'current_team_id',
    ];


    /*
    |--------------------------------------------------------------------------
    | HIDDEN
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];


    /*
    |--------------------------------------------------------------------------
    | APPENDS
    |--------------------------------------------------------------------------
    */

    protected $appends = [
        'profile_photo_url',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getNomCompletAttribute()
    {
        return "{$this->prenom} {$this->name}";
    }


    /*
    |--------------------------------------------------------------------------
    | RELATIONS : PROFIL ET COMPTE
    |--------------------------------------------------------------------------
    */

    public function profil()
    {
        return $this->belongsTo(Profil::class);
    }


    public function statutCompte()
    {
        return $this->belongsTo(
            Parametre::class,
            'statut_compte_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PIÈCES
    |--------------------------------------------------------------------------
    */

    public function pieces()
    {
        return $this->hasMany(Piece::class);
    }


    /*
    |--------------------------------------------------------------------------
    | GROUPES CRÉÉS
    |--------------------------------------------------------------------------
    |
    | Groupes dont l'utilisateur est le créateur.
    |
    */

    public function groupesCrees(): HasMany
    {
        return $this->hasMany(
            Groupe::class,
            'createur_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GROUPES AUXQUELS L'UTILISATEUR APPARTIENT
    |--------------------------------------------------------------------------
    |
    | Participations de l'utilisateur aux différents groupes.
    |
    */

    public function groupesMembres(): HasMany
    {
        return $this->hasMany(
            MembreGroupe::class,
            'utilisateur_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | MEMBRES VALIDÉS PAR L'UTILISATEUR
    |--------------------------------------------------------------------------
    |
    | Participations dont l'utilisateur est le validateur.
    |
    */

    public function membresValides(): HasMany
    {
        return $this->hasMany(
            MembreGroupe::class,
            'valider_par'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | INVITATIONS REÇUES
    |--------------------------------------------------------------------------
    |
    | Invitations adressées à cet utilisateur.
    | Les invitations par téléphone sans compte ne sont pas
    | directement rattachées à un utilisateur.
    |
    */

    public function invitationsRecues(): HasMany
    {
        return $this->hasMany(
            GroupeInvitation::class,
            'utilisateur_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | INVITATIONS ENVOYÉES
    |--------------------------------------------------------------------------
    |
    | Invitations envoyées par cet utilisateur.
    |
    */

    public function invitationsEnvoyees(): HasMany
    {
        return $this->hasMany(
            GroupeInvitation::class,
            'invite_par'
        );
    }


/*
|--------------------------------------------------------------------------
| NOTIFICATIONS
|--------------------------------------------------------------------------
*/

public function notifications()
{
    return $this->hasMany(
        NotificationUtilisateur::class,
        'user_id',
        'id'
    );
}

public function groupeFavori(): BelongsTo
{
    return $this->belongsTo(Groupe::class, 'groupe_favori_id');
}

}

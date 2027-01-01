<?php

namespace App\Services\Core;

use App\Models\Groupe;
use App\Models\MembreGroupe;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Exception;

class GroupeFavoriService
{
    /*
    |--------------------------------------------------------------------------
    | DÉFINIR LE GROUPE FAVORI
    |--------------------------------------------------------------------------
    */

    public static function choisir(
        User $utilisateur,
        int $groupeId
    ): Groupe {

        return DB::transaction(function () use ($utilisateur, $groupeId) {

            /*
            |--------------------------------------------------------------------------
            | 1. VERROUILLER ET VÉRIFIER L'UTILISATEUR
            |--------------------------------------------------------------------------
            */

            $user = User::whereKey($utilisateur->id)
                ->where('supprimer', 0)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                throw new Exception(
                    'Votre compte utilisateur est introuvable ou indisponible.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. VÉRIFIER QUE LE GROUPE EST ACTIF
            |--------------------------------------------------------------------------
            */

            $groupe = Groupe::whereKey($groupeId)
                ->where('supprimer', 0)
                ->whereHas('statut', function ($query) {
                    $query->where('code', 'S-G-ACTIF')
                        ->where('supprimer', 0)
                        ->where('is_active', 1);
                })
                ->lockForUpdate()
                ->first();

            if (!$groupe) {
                throw new Exception(
                    'Ce groupe est indisponible. Seuls les groupes actifs peuvent être sélectionnés.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. VÉRIFIER ET VERROUILLER LA PARTICIPATION
            |--------------------------------------------------------------------------
            */

            $participation = MembreGroupe::where('groupe_id', $groupe->id)
                ->where('utilisateur_id', $user->id)
                ->where('supprimer', 0)
                ->whereHas('statut', function ($query) {
                    $query->where('code', 'S-GM-ACTIF')
                        ->where('supprimer', 0)
                        ->where('is_active', 1);
                })
                ->lockForUpdate()
                ->first();

            if (!$participation) {
                throw new Exception(
                    'Vous ne possédez pas de participation active dans ce groupe.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 4. ÉVITER UN CHANGEMENT INUTILE
            |--------------------------------------------------------------------------
            */

            if ((int) $user->groupe_favori_id === (int) $groupe->id) {
                return $groupe;
            }

            /*
            |--------------------------------------------------------------------------
            | 5. REMPLACER L'ANCIEN GROUPE FAVORI
            |--------------------------------------------------------------------------
            |
            | L'utilisateur ne possède qu'une seule référence de groupe favori.
            | En attribuant le nouvel identifiant, l'ancien groupe cesse
            | automatiquement d'être son favori.
            |
            */

            $user->groupe_favori_id = $groupe->id;
            $user->save();

            /*
            |--------------------------------------------------------------------------
            | 6. RETOURNER LE NOUVEAU GROUPE FAVORI
            |--------------------------------------------------------------------------
            */

            return $groupe;
        });
    }


    /*
    |--------------------------------------------------------------------------
    | RÉCUPÉRER LE GROUPE FAVORI VALIDE
    |--------------------------------------------------------------------------
    */

    public static function obtenir(User $utilisateur): ?Groupe
    {
        /*
        |--------------------------------------------------------------------------
        | 1. RÉCUPÉRER L'IDENTIFIANT DU FAVORI
        |--------------------------------------------------------------------------
        */

        $groupeId = $utilisateur->groupe_favori_id;

        if (!$groupeId) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | 2. VÉRIFIER LA VALIDITÉ DU GROUPE FAVORI
        |--------------------------------------------------------------------------
        */

        return Groupe::whereKey($groupeId)
            ->where('supprimer', 0)

            // Le groupe doit être actif.
            ->whereHas('statut', function ($query) {
                $query->where('code', 'S-G-ACTIF')
                    ->where('supprimer', 0)
                    ->where('is_active', 1);
            })

            // L'utilisateur doit toujours être membre actif.
            ->whereHas('membres', function ($query) use ($utilisateur) {
                $query->where('utilisateur_id', $utilisateur->id)
                    ->where('supprimer', 0)
                    ->whereHas('statut', function ($q) {
                        $q->where('code', 'S-GM-ACTIF')
                            ->where('supprimer', 0)
                            ->where('is_active', 1);
                    });
            })

            // Charger les informations nécessaires à l'espace du groupe.
            ->with([
                'statut',
                'periodicite',
                'membresActifs',
            ])
            ->first();
    }


    /*
    |--------------------------------------------------------------------------
    | VÉRIFIER SI UN GROUPE EST LE FAVORI DE L'UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public static function estFavori(
        User $utilisateur,
        int $groupeId
    ): bool {

        $groupeFavori = self::obtenir($utilisateur);

        return $groupeFavori !== null
            && (int) $groupeFavori->id === $groupeId;
    }
}

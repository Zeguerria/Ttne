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
            | 1. VERROUILLER L'UTILISATEUR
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
            | 2. VÉRIFIER LE GROUPE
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
            | 3. VÉRIFIER LA PARTICIPATION DE L'UTILISATEUR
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
            | 5. ENREGISTRER LE NOUVEAU FAVORI
            |--------------------------------------------------------------------------
            */

            $user->groupe_favori_id = $groupe->id;
            $user->save();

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
        $groupeId = $utilisateur->groupe_favori_id;

        if (!$groupeId) {
            return null;
        }

        $groupe = Groupe::whereKey($groupeId)
            ->where('supprimer', 0)
            ->whereHas('statut', function ($query) {
                $query->where('code', 'S-G-ACTIF')
                    ->where('supprimer', 0)
                    ->where('is_active', 1);
            })
            ->whereHas('membres', function ($query) use ($utilisateur) {
                $query->where('utilisateur_id', $utilisateur->id)
                    ->where('supprimer', 0)
                    ->whereHas('statut', function ($q) {
                        $q->where('code', 'S-GM-ACTIF')
                            ->where('supprimer', 0)
                            ->where('is_active', 1);
                    });
            })
            ->with([
                'statut',
                'periodicite',
                'membresActifs',
            ])
            ->first();

        return $groupe;
    }
}

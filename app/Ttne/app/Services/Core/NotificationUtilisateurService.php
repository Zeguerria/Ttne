<?php

namespace App\Services\Core;

use App\Models\CategorieNotification;
use App\Models\NotificationUtilisateur;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class NotificationUtilisateurService
{
    /*
    |--------------------------------------------------------------------------
    | 1. CRÉER UNE NOTIFICATION POUR UN UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public static function creerPourUtilisateur(
        int $userId,
        string $categorieCode,
        string $code,
        string $titre,
        string $message,
        array $options = []
    ): NotificationUtilisateur {

        return DB::transaction(function () use (
            $userId,
            $categorieCode,
            $code,
            $titre,
            $message,
            $options
        ) {

            $categorie = self::obtenirCategorieActive($categorieCode);

            return NotificationUtilisateur::create([
                'user_id' => $userId,
                'categorie_notification_id' => $categorie->id,
                'code' => $code,
                'titre' => $titre,
                'message' => $message,
                'donnees' => $options['donnees'] ?? null,
                'lien' => $options['lien'] ?? null,
                'lu_le' => null,
                'supprimer' => false,
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | 2. CRÉER UNE NOTIFICATION POUR PLUSIEURS UTILISATEURS
    |--------------------------------------------------------------------------
    */

    public static function creerPourPlusieursUtilisateurs(
        array $userIds,
        string $categorieCode,
        string $code,
        string $titre,
        string $message,
        array $options = []
    ): Collection {

        $userIds = collect($userIds)
            ->filter(function ($id) {
                return is_numeric($id) && (int) $id > 0;
            })
            ->map(function ($id) {
                return (int) $id;
            })
            ->unique()
            ->values();

        if ($userIds->isEmpty()) {
            return new Collection();
        }

        return DB::transaction(function () use (
            $userIds,
            $categorieCode,
            $code,
            $titre,
            $message,
            $options
        ) {

            $categorie = self::obtenirCategorieActive($categorieCode);

            $notifications = new Collection();

            foreach ($userIds as $userId) {

                $notifications->push(NotificationUtilisateur::create([
                    'user_id' => $userId,
                    'categorie_notification_id' => $categorie->id,
                    'code' => $code,
                    'titre' => $titre,
                    'message' => $message,
                    'donnees' => $options['donnees'] ?? null,
                    'lien' => $options['lien'] ?? null,
                    'lu_le' => null,
                    'supprimer' => false,
                ]));
            }

            return $notifications;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | 3. LISTER LES NOTIFICATIONS D'UN UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public static function listerPourUtilisateur(
        int $userId,
        array $filtres = [],
        int $parPage = 15
    ): LengthAwarePaginator {

        $requete = NotificationUtilisateur::query()
            ->where('user_id', $userId)
            ->where('supprimer', false)
            ->with('categorieNotification')
            ->latest();

        if (!empty($filtres['etat'])) {

            if ($filtres['etat'] === 'non_lues') {
                $requete->whereNull('lu_le');
            }

            if ($filtres['etat'] === 'lues') {
                $requete->whereNotNull('lu_le');
            }
        }

        if (!empty($filtres['categorie'])) {

            $categorie = strtoupper(trim($filtres['categorie']));

            $requete->whereHas(
                'categorieNotification',
                function ($query) use ($categorie) {
                    $query->where('code', $categorie);
                }
            );
        }

        $parPage = max(1, min($parPage, 100));

        return $requete->paginate($parPage);
    }

    /*
    |--------------------------------------------------------------------------
    | 4. RÉCUPÉRER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public static function trouverPourUtilisateur(
        int $notificationId,
        int $userId
    ): ?NotificationUtilisateur {

        return NotificationUtilisateur::query()
            ->where('id', $notificationId)
            ->where('user_id', $userId)
            ->where('supprimer', false)
            ->with('categorieNotification')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | 5. MARQUER UNE NOTIFICATION COMME LUE
    |--------------------------------------------------------------------------
    */

    public static function marquerCommeLue(
        int $notificationId,
        int $userId
    ): bool {

        $notification = NotificationUtilisateur::query()
            ->where('id', $notificationId)
            ->where('user_id', $userId)
            ->where('supprimer', false)
            ->first();

        if (!$notification) {
            return false;
        }

        if ($notification->lu_le !== null) {
            return true;
        }

        $notification->lu_le = now();

        return $notification->save();
    }

    /*
    |--------------------------------------------------------------------------
    | 6. MARQUER TOUTES LES NOTIFICATIONS COMME LUES
    |--------------------------------------------------------------------------
    */

    public static function marquerToutesCommeLues(int $userId): int
    {
        return NotificationUtilisateur::query()
            ->where('user_id', $userId)
            ->where('supprimer', false)
            ->whereNull('lu_le')
            ->update([
                'lu_le' => now(),
                'updated_at' => now(),
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 7. SUPPRIMER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public static function supprimer(
        int $notificationId,
        int $userId
    ): bool {

        $notification = NotificationUtilisateur::query()
            ->where('id', $notificationId)
            ->where('user_id', $userId)
            ->where('supprimer', false)
            ->first();

        if (!$notification) {
            return false;
        }

        $notification->supprimer = true;

        return $notification->save();
    }

    /*
    |--------------------------------------------------------------------------
    | 8. COMPTER LES NOTIFICATIONS NON LUES
    |--------------------------------------------------------------------------
    */

    public static function compterNonLues(int $userId): int
    {
        return NotificationUtilisateur::query()
            ->where('user_id', $userId)
            ->where('supprimer', false)
            ->whereNull('lu_le')
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | 9. COMPTER TOUTES LES NOTIFICATIONS DISPONIBLES
    |--------------------------------------------------------------------------
    */

    public static function compterToutes(int $userId): int
    {
        return NotificationUtilisateur::query()
            ->where('user_id', $userId)
            ->where('supprimer', false)
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | 10. RÉCUPÉRER LES DERNIÈRES NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    public static function dernieresPourUtilisateur(
        int $userId,
        int $limite = 5
    ): Collection {

        $limite = max(1, min($limite, 50));

        return NotificationUtilisateur::query()
            ->where('user_id', $userId)
            ->where('supprimer', false)
            ->with('categorieNotification')
            ->latest()
            ->limit($limite)
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | 11. OBTENIR UNE CATÉGORIE ACTIVE
    |--------------------------------------------------------------------------
    */

    protected static function obtenirCategorieActive(
        string $code
    ): CategorieNotification {

        $categorie = CategorieNotification::query()
            ->where('code', strtoupper(trim($code)))
            ->where('actif', true)
            ->where('supprimer', false)
            ->first();

        if (!$categorie) {
            throw new InvalidArgumentException(
                "La catégorie de notification [{$code}] est introuvable ou inactive."
            );
        }

        return $categorie;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\NotificationUtilisateur;
use App\Services\Core\NotificationUtilisateurService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class NotificationUtilisateurController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. ACTUALISER LES NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    public function actualiser(Request $request)
    {
        try {

            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expirée. Veuillez vous reconnecter.',
                ], 401);
            }

            $userId = $user->id;

            $notifications = NotificationUtilisateurService::dernieresPourUtilisateur(
                $userId,
                6
            );

            $resultats = $notifications->map(function ($notification) {

                return [
                    'id' => $notification->id,
                    'code' => $notification->code,
                    'titre' => $notification->titre,
                    'message' => $notification->message,
                    'lien' => $notification->lien,
                    'lu' => !empty($notification->lu_le),
                    'date' => optional($notification->created_at)->diffForHumans(),
                    'date_complete' => optional($notification->created_at)->format('d/m/Y à H:i'),
                ];

            });

            return response()->json([
                'success' => true,
                'non_lues' => NotificationUtilisateurService::compterNonLues($userId),
                'total' => NotificationUtilisateurService::compterToutes($userId),
                'notifications' => $resultats,
            ]);

        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Impossible de récupérer les notifications.',
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 2. MARQUER UNE NOTIFICATION COMME LUE
    |--------------------------------------------------------------------------
    */

    public function marquerCommeLue(Request $request, $notification)
    {
        try {

            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expirée.',
                ], 401);
            }

            $resultat = NotificationUtilisateurService::marquerCommeLue(
                $notification,
                $user->id
            );

            if (!$resultat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification introuvable ou non accessible.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Notification marquée comme lue.',
                'non_lues' => NotificationUtilisateurService::compterNonLues($user->id),
            ]);

        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 3. MARQUER TOUTES LES NOTIFICATIONS COMME LUES
    |--------------------------------------------------------------------------
    */

    public function marquerToutesCommeLues()
    {
        try {

            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expirée.',
                ], 401);
            }

            $nombre = NotificationUtilisateurService::marquerToutesCommeLues(
                $user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Toutes les notifications ont été marquées comme lues.',
                'modifiees' => $nombre,
                'non_lues' => NotificationUtilisateurService::compterNonLues($user->id),
            ]);

        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 4. LISTE DES NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        //
        // Centre de notifications à développer.
        //
    }

    /*
    |--------------------------------------------------------------------------
    | 5. FORMULAIRE DE CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        //
        // Pas de formulaire de création pour le moment.
        //
    }

    /*
    |--------------------------------------------------------------------------
    | 6. ENREGISTRER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $data = $request->validate([
            // À définir selon les champs réels du modèle.
        ]);

        try {

            // Appel du service à définir.

        } catch (Exception $e) {

            toast($e->getMessage(), 'error');
        }

        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | 7. AFFICHER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        //
    }

    /*
    |--------------------------------------------------------------------------
    | 8. FORMULAIRE DE MODIFICATION
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        //
    }

    /*
    |--------------------------------------------------------------------------
    | 9. MODIFIER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        //
    }

    /*
    |--------------------------------------------------------------------------
    | 10. SUPPRIMER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        //
    }
}

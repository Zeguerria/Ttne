<?php

namespace App\Http\Controllers;

use App\Services\Core\GroupeInvitationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class GroupeInvitationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ACCEPTER UNE INVITATION
    |--------------------------------------------------------------------------
    */

    public function accepter(string $token)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | 1. TRAITEMENT DE L'INVITATION
            |--------------------------------------------------------------------------
            */

            GroupeInvitationService::accepter($token);

            /*
            |--------------------------------------------------------------------------
            | 2. NOTIFICATION DE SUCCÈS
            |--------------------------------------------------------------------------
            */

            toast(
                'Vous avez accepté l’invitation. Bienvenue dans le groupe !',
                'success'
            );

            return back();

        } catch (Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | 3. GESTION DE L'ERREUR
            |--------------------------------------------------------------------------
            */

            $this->journaliserErreur(
                'ACCEPTATION INVITATION GROUPE',
                $e
            );

            toast(
                $e->getMessage() ?: 'Impossible d’accepter cette invitation.',
                'error'
            );

            return back();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | REFUSER UNE INVITATION
    |--------------------------------------------------------------------------
    */

    public function refuser(string $token)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | 1. TRAITEMENT DE L'INVITATION
            |--------------------------------------------------------------------------
            */

            GroupeInvitationService::refuser($token);

            /*
            |--------------------------------------------------------------------------
            | 2. NOTIFICATION DE SUCCÈS
            |--------------------------------------------------------------------------
            */

            toast(
                'Vous avez refusé l’invitation au groupe.',
                'success'
            );

            return back();

        } catch (Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | 3. GESTION DE L'ERREUR
            |--------------------------------------------------------------------------
            */

            $this->journaliserErreur(
                'REFUS INVITATION GROUPE',
                $e
            );

            toast(
                $e->getMessage() ?: 'Impossible de refuser cette invitation.',
                'error'
            );

            return back();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | JOURNALISATION DES ERREURS
    |--------------------------------------------------------------------------
    */

    private function journaliserErreur(
        string $operation,
        Throwable $e
    ): void {

        /*
        |--------------------------------------------------------------------------
        | RÉCUPÉRATION DE L'ERREUR D'ORIGINE
        |--------------------------------------------------------------------------
        */

        $exceptionOrigine = $e;

        while ($exceptionOrigine->getPrevious()) {
            $exceptionOrigine = $exceptionOrigine->getPrevious();
        }

        /*
        |--------------------------------------------------------------------------
        | JOURNALISATION
        |--------------------------------------------------------------------------
        */

        Log::error(
            'ERREUR ' . $operation,
            [
                'message' => $e->getMessage(),

                'exception' => get_class($e),

                'message_origine' => $exceptionOrigine->getMessage(),

                'exception_origine' => get_class($exceptionOrigine),

                'fichier_origine' => $exceptionOrigine->getFile(),

                'ligne_origine' => $exceptionOrigine->getLine(),

                'trace' => $exceptionOrigine->getTraceAsString(),

                'user_id' => Auth::id(),
            ]
        );
    }
}

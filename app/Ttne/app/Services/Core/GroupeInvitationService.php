<?php

namespace App\Services\Core;

use App\Models\Groupe;
use App\Models\GroupeInvitation;
use App\Models\MembreGroupe;
use App\Models\Parametre;
use App\Models\RoleGroupe;
use App\Models\User;

use App\Services\Core\HistoriqueService;
use App\Services\Core\NotificationUtilisateurService;

use Exception;
use Throwable;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GroupeInvitationService
{
    /*
    |--------------------------------------------------------------------------
    | ACCEPTER UNE INVITATION
    |--------------------------------------------------------------------------
    */

    public static function accepter(string $token): GroupeInvitation
    {
        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | 1. UTILISATEUR CONNECTÉ
            |--------------------------------------------------------------------------
            */

            $utilisateurId = Auth::id();

            if (!$utilisateurId) {
                throw new Exception(
                    'Vous devez être connecté pour accepter une invitation.'
                );
            }

            $utilisateur = User::with('profil')
                ->where('id', $utilisateurId)
                ->where('supprimer', 0)
                ->first();

            if (!$utilisateur) {
                throw new Exception(
                    'Votre compte utilisateur est introuvable ou désactivé.'
                );
            }

            if (
                !$utilisateur->profil ||
                !$utilisateur->profil->is_active ||
                $utilisateur->profil->supprimer
            ) {
                throw new Exception(
                    'Votre profil utilisateur est introuvable ou désactivé.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. RÉCUPÉRATION DE L'INVITATION
            |--------------------------------------------------------------------------
            |
            | Le token est utilisé à la place d'un identifiant numérique.
            | Le verrouillage évite deux traitements simultanés.
            |
            */

            $invitation = GroupeInvitation::where('token', $token)
                ->lockForUpdate()
                ->first();

            if (!$invitation) {
                throw new Exception(
                    'Cette invitation est introuvable.'
                );
            }

            if ($invitation->supprimer) {
                throw new Exception(
                    'Cette invitation n’est plus disponible.'
                );
            }

            if (
                (int) $invitation->utilisateur_id !==
                (int) $utilisateurId
            ) {
                throw new Exception(
                    'Vous n’êtes pas autorisé à répondre à cette invitation.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. VÉRIFICATION DU STATUT
            |--------------------------------------------------------------------------
            */

            $statutInvitationAttente = self::obtenirParametre(
                'S-GI-ATTENTE'
            );

            if (
                (int) $invitation->statut_id !==
                (int) $statutInvitationAttente->id
            ) {
                throw new Exception(
                    'Cette invitation a déjà été traitée.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 4. VÉRIFICATION DE L'EXPIRATION
            |--------------------------------------------------------------------------
            */

            if (
                $invitation->date_expiration &&
                $invitation->date_expiration->isPast()
            ) {
                throw new Exception(
                    'Cette invitation a expiré.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 5. RÉCUPÉRATION DU GROUPE
            |--------------------------------------------------------------------------
            */

            $groupe = Groupe::where('supprimer', 0)
                ->lockForUpdate()
                ->find($invitation->groupe_id);

            if (!$groupe) {
                throw new Exception(
                    'Le groupe concerné par cette invitation est introuvable.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 6. VÉRIFICATION DES STATUTS DE PARTICIPATION
            |--------------------------------------------------------------------------
            */

            $statutMembreActif = self::obtenirParametre(
                'S-GM-ACTIF'
            );

            $statutMembreAttente = self::obtenirParametre(
                'S-GM-ATTENTE'
            );

            $statutInvitationAcceptee = self::obtenirParametre(
                'S-GI-ACCEPTE'
            );

            /*
            |--------------------------------------------------------------------------
            | 7. ÉVITER UNE DOUBLE PARTICIPATION
            |--------------------------------------------------------------------------
            */

            $participationExistante = MembreGroupe::where(
                'groupe_id',
                $groupe->id
            )
                ->where('utilisateur_id', $utilisateurId)
                ->whereIn('statut_id', [
                    $statutMembreActif->id,
                    $statutMembreAttente->id,
                ])
                ->where('supprimer', 0)
                ->exists();

            if ($participationExistante) {
                throw new Exception(
                    'Vous êtes déjà membre de ce groupe ou votre adhésion est déjà en attente.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 8. VÉRIFICATION DE LA CAPACITÉ DU GROUPE
            |--------------------------------------------------------------------------
            |
            | L'invitation actuelle réserve déjà une place.
            | On vérifie donc que les membres et invitations réservées
            | ne dépassent pas la capacité maximale.
            |
            */

            $nombreMembres = MembreGroupe::where(
                'groupe_id',
                $groupe->id
            )
                ->whereIn('statut_id', [
                    $statutMembreActif->id,
                    $statutMembreAttente->id,
                ])
                ->where('supprimer', 0)
                ->count();

            $nombreInvitationsEnAttente = GroupeInvitation::where(
                'groupe_id',
                $groupe->id
            )
                ->where('statut_id', $statutInvitationAttente->id)
                ->where('supprimer', 0)
                ->count();

            $placesOccupeesOuReservees =
                $nombreMembres + $nombreInvitationsEnAttente;

            if (
                $placesOccupeesOuReservees >
                (int) $groupe->nombre_participants_max
            ) {
                throw new Exception(
                    'La capacité maximale du groupe est dépassée. '
                    . 'Le créateur doit vérifier les places disponibles.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 9. RÉCUPÉRATION DU MODE DE VALIDATION
            |--------------------------------------------------------------------------
            */

            $validationMembre = Parametre::where(
                'id',
                $groupe->validation_membre_id
            )
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->first();

            if (!$validationMembre) {
                throw new Exception(
                    'Le mode de validation des membres du groupe est introuvable ou désactivé.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 10. DÉTERMINER LE STATUT DU NOUVEAU MEMBRE
            |--------------------------------------------------------------------------
            */

            if ($validationMembre->code === 'V-M-AUTOMATIQUE') {

                $statutNouveauMembre = $statutMembreActif;
                $dateValidation = now();

            } elseif ($validationMembre->code === 'V-M-CREATEUR') {

                $statutNouveauMembre = $statutMembreAttente;
                $dateValidation = null;

            } else {

                throw new Exception(
                    'Le mode de validation du groupe n’est pas reconnu.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 11. RÉCUPÉRER LE RÔLE SIMPLE MEMBRE
            |--------------------------------------------------------------------------
            */

            $roleMembre = RoleGroupe::where('code', 'SIMPLE_MEMBRE')
                ->where('supprimer', 0)
                ->where('active', 1)
                ->first();

            if (!$roleMembre) {
                throw new Exception(
                    'Le rôle SIMPLE_MEMBRE est introuvable ou désactivé.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 12. DÉTERMINER LA PROCHAINE POSITION
            |--------------------------------------------------------------------------
            */

            $position = (int) MembreGroupe::where(
                'groupe_id',
                $groupe->id
            )
                ->where('supprimer', 0)
                ->max('position');

            $position++;

            /*
            |--------------------------------------------------------------------------
            | 13. CRÉER LA PARTICIPATION
            |--------------------------------------------------------------------------
            */

            $membre = MembreGroupe::create([

                'groupe_id' => $groupe->id,

                'utilisateur_id' => $utilisateurId,

                'role_groupe_id' => $roleMembre->id,

                'statut_id' => $statutNouveauMembre->id,

                'position' => $position,

                'montant_depot' => 0,

                'date_demande' => now(),

                'date_validation' => $dateValidation,

                'valider_par' => null,

                'supprimer' => 0,

            ]);

            /*
            |--------------------------------------------------------------------------
            | 14. METTRE À JOUR L'INVITATION
            |--------------------------------------------------------------------------
            */

            $ancienneValeur = $invitation->toArray();

            $invitation->update([

                'statut_id' => $statutInvitationAcceptee->id,

                'date_reponse' => now(),

            ]);

            /*
            |--------------------------------------------------------------------------
            | 15. HISTORIQUE
            |--------------------------------------------------------------------------
            */

            HistoriqueService::creer($membre);

            HistoriqueService::modifier(
                $invitation,
                $ancienneValeur,
                $invitation->fresh()->toArray()
            );

            /*
            |--------------------------------------------------------------------------
            | 16. NOTIFIER LE CRÉATEUR
            |--------------------------------------------------------------------------
            */

            self::notifierCreateur(
                $invitation,
                $groupe,
                $utilisateur,
                'ACCEPTEE'
            );

            /*
            |--------------------------------------------------------------------------
            | 17. VALIDER LA TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return $invitation->fresh([
                'groupe',
                'utilisateur',
                'invitant',
                'statut',
            ]);

        } catch (Throwable $e) {

            DB::rollBack();

            throw new Exception(
                'Erreur lors de l’acceptation de l’invitation : '
                . $e->getMessage(),
                0,
                $e
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | REFUSER UNE INVITATION
    |--------------------------------------------------------------------------
    */

    public static function refuser(string $token): GroupeInvitation
    {
        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | 1. UTILISATEUR CONNECTÉ
            |--------------------------------------------------------------------------
            */

            $utilisateurId = Auth::id();

            if (!$utilisateurId) {
                throw new Exception(
                    'Vous devez être connecté pour refuser une invitation.'
                );
            }

            $utilisateur = User::where('id', $utilisateurId)
                ->where('supprimer', 0)
                ->first();

            if (!$utilisateur) {
                throw new Exception(
                    'Votre compte utilisateur est introuvable ou désactivé.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. RÉCUPÉRER L'INVITATION
            |--------------------------------------------------------------------------
            */

            $invitation = GroupeInvitation::where('token', $token)
                ->lockForUpdate()
                ->first();

            if (!$invitation) {
                throw new Exception(
                    'Cette invitation est introuvable.'
                );
            }

            if ($invitation->supprimer) {
                throw new Exception(
                    'Cette invitation n’est plus disponible.'
                );
            }

            if (
                (int) $invitation->utilisateur_id !==
                (int) $utilisateurId
            ) {
                throw new Exception(
                    'Vous n’êtes pas autorisé à répondre à cette invitation.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. VÉRIFIER LE STATUT
            |--------------------------------------------------------------------------
            */

            $statutInvitationAttente = self::obtenirParametre(
                'S-GI-ATTENTE'
            );

            if (
                (int) $invitation->statut_id !==
                (int) $statutInvitationAttente->id
            ) {
                throw new Exception(
                    'Cette invitation a déjà été traitée.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 4. RÉCUPÉRER LE GROUPE
            |--------------------------------------------------------------------------
            */

            $groupe = Groupe::where('supprimer', 0)
                ->find($invitation->groupe_id);

            if (!$groupe) {
                throw new Exception(
                    'Le groupe concerné par cette invitation est introuvable.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 5. STATUT REFUSÉ
            |--------------------------------------------------------------------------
            */

            $statutInvitationRefusee = self::obtenirParametre(
                'S-GI-REFUSE'
            );

            /*
            |--------------------------------------------------------------------------
            | 6. METTRE L'INVITATION EN CORBEILLE
            |--------------------------------------------------------------------------
            |
            | On conserve l'enregistrement pour l'historique.
            | Il ne sera plus considéré comme une invitation en attente.
            |
            */

            $ancienneValeur = $invitation->toArray();

            $invitation->update([

                'statut_id' => $statutInvitationRefusee->id,

                'date_reponse' => now(),

                'supprimer' => 1,

            ]);

            /*
            |--------------------------------------------------------------------------
            | 7. HISTORIQUE
            |--------------------------------------------------------------------------
            */

            HistoriqueService::modifier(
                $invitation,
                $ancienneValeur,
                $invitation->fresh()->toArray()
            );

            /*
            |--------------------------------------------------------------------------
            | 8. NOTIFIER LE CRÉATEUR
            |--------------------------------------------------------------------------
            */

            self::notifierCreateur(
                $invitation,
                $groupe,
                $utilisateur,
                'REFUSEE'
            );

            /*
            |--------------------------------------------------------------------------
            | 9. VALIDER LA TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return $invitation->fresh([
                'groupe',
                'utilisateur',
                'invitant',
                'statut',
            ]);

        } catch (Throwable $e) {

            DB::rollBack();

            throw new Exception(
                'Erreur lors du refus de l’invitation : '
                . $e->getMessage(),
                0,
                $e
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | NOTIFIER LE CRÉATEUR DU GROUPE
    |--------------------------------------------------------------------------
    */

    private static function notifierCreateur(
        GroupeInvitation $invitation,
        Groupe $groupe,
        User $utilisateur,
        string $reponse
            ): void {

        $createur = User::where('id', $groupe->createur_id)
            ->where('supprimer', 0)
            ->first();

        if (!$createur) {
            return;
        }

        $nomUtilisateur = trim(
            $utilisateur->prenom . ' ' . $utilisateur->name
        );

        if ($reponse === 'ACCEPTEE') {

            $titre = 'Invitation acceptée';

            $message = $nomUtilisateur
                . ' a accepté votre invitation à rejoindre le groupe « '
                . $groupe->nom . ' ».';

        } else {

            $titre = 'Invitation refusée';

            $message = $nomUtilisateur
                . ' a refusé votre invitation à rejoindre le groupe « '
                . $groupe->nom . ' ».';
        }

        app(NotificationUtilisateurService::class)->creerPourUtilisateur(

            (int) $createur->id,

            'INVITATION',

            'INVITATION_GROUPE_REPONSE',

            $titre,

            $message,

            [
                'donnees' => [

                    'type' => 'INVITATION_GROUPE_REPONSE',

                    'reponse' => $reponse,

                    'groupe_id' => $groupe->id,

                    'invitation_id' => $invitation->id,

                    'utilisateur_id' => $utilisateur->id,

                    'utilisateur_nom' => $nomUtilisateur,

                ],

                'lien' => null,
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RÉCUPÉRER UN PARAMÈTRE
    |--------------------------------------------------------------------------
    */

    private static function obtenirParametre(string $code): Parametre
    {
        $parametre = Parametre::where('code', $code)
            ->where('supprimer', 0)
            ->where('is_active', 1)
            ->first();

        if (!$parametre) {
            throw new Exception(
                'Le paramètre ' . $code
                . ' est introuvable ou désactivé.'
            );
        }

        return $parametre;
    }
}

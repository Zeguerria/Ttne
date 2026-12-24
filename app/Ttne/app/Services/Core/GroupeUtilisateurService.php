<?php

namespace App\Services\Core;

use App\Models\Groupe;
use App\Models\MembreGroupe;
use App\Models\GroupeInvitation;
use App\Models\RoleGroupe;
use App\Models\Parametre;
use App\Models\User;
use App\Services\Core\HistoriqueService;
use App\Services\Core\NotificationUtilisateurService;

use Exception;
use Throwable;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GroupeUtilisateurService
{
    /*
    |--------------------------------------------------------------------------
    | PROFILS AUTORISÉS À CRÉER UN GROUPE
    |--------------------------------------------------------------------------
    */

    private static array $profilsCreateur = [
        'MEMBRE-COMMUNAUTE',
        'OPERATEUR',
        'JURISTE',
        'RH',
        'DRH',
        'ADMIN',
        'DIRECTEUR-GENERAL',
        'DEVELOPPEUR',
        'SUPER-DEVELOPPEUR',
    ];

    /*
    |--------------------------------------------------------------------------
    | PROFILS AUTORISÉS À ÊTRE INVITÉS
    |--------------------------------------------------------------------------
    */

    public static function profilsInvitablesPour(string $profilCreateur): array
    {
        $profilsAdministratifs = [
            'OPERATEUR',
            'JURISTE',
            'RH',
            'DRH',
            'ADMIN',
            'DIRECTEUR-GENERAL',
        ];

        if ($profilCreateur === 'MEMBRE-COMMUNAUTE') {
            return ['MEMBRE-COMMUNAUTE'];
        }

        if (in_array($profilCreateur, $profilsAdministratifs, true)) {
            return [
                'MEMBRE-COMMUNAUTE',
                'OPERATEUR',
                'JURISTE',
                'RH',
                'DRH',
                'ADMIN',
                'DIRECTEUR-GENERAL',
            ];
        }

        if ($profilCreateur === 'DEVELOPPEUR') {
            return [
                'MEMBRE-COMMUNAUTE',
                'OPERATEUR',
                'JURISTE',
                'RH',
                'DRH',
                'ADMIN',
                'DIRECTEUR-GENERAL',
                'DEVELOPPEUR',
            ];
        }

        if ($profilCreateur === 'SUPER-DEVELOPPEUR') {
            return [
                'MEMBRE-COMMUNAUTE',
                'OPERATEUR',
                'JURISTE',
                'RH',
                'DRH',
                'ADMIN',
                'DIRECTEUR-GENERAL',
                'DEVELOPPEUR',
                'SUPER-DEVELOPPEUR',
            ];
        }

        return [];
    }

    /*
    |--------------------------------------------------------------------------
    | VÉRIFICATION DES DROITS D'INVITATION
    |--------------------------------------------------------------------------
    */

    public static function peutInviterProfil(
        string $profilCreateur,
        string $profilInvite
    ): bool {
        if ($profilInvite === 'SIMPLE-UTILISATEUR') {
            return false;
        }

        return in_array(
            $profilInvite,
            self::profilsInvitablesPour($profilCreateur),
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CRÉATION D'UN GROUPE
    |--------------------------------------------------------------------------
    */

    public static function store(array $data): Groupe
    {
        DB::beginTransaction();

        try {
            /*
            |--------------------------------------------------------------------------
            | 1. UTILISATEUR CONNECTÉ
            |--------------------------------------------------------------------------
            */

            $createurId = Auth::id();

            if (!$createurId) {
                throw new Exception(
                    'Vous devez être connecté pour créer un groupe.'
                );
            }

            $createur = User::with('profil')
                ->where('id', $createurId)
                ->where('supprimer', 0)
                ->first();

            if (!$createur || !$createur->profil) {
                throw new Exception(
                    'Impossible de récupérer votre profil utilisateur.'
                );
            }

            if (
                !$createur->profil->is_active ||
                $createur->profil->supprimer
            ) {
                throw new Exception(
                    'Votre profil utilisateur est désactivé.'
                );
            }

            $profilCreateur = $createur->profil->code;

            if (!in_array($profilCreateur, self::$profilsCreateur, true)) {
                throw new Exception(
                    'Votre profil ne vous autorise pas à créer un groupe.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. RÉCUPÉRATION DES INVITATIONS
            |--------------------------------------------------------------------------
            */

            $membresInvites = $data['membres_invites'] ?? [];
            $telephonesInvites = $data['telephones_invitation'] ?? [];

            $canalInvitation = $data['canal_invitation'] ?? 'AUTOMATIQUE';

            if (
                !is_array($membresInvites) ||
                !is_array($telephonesInvites)
            ) {
                throw new Exception(
                    'Les listes d’invitation sont invalides.'
                );
            }

            if ($canalInvitation !== 'AUTOMATIQUE') {
                throw new Exception(
                    'Seul le canal d’invitation automatique est actuellement disponible.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. VALIDATION DES IDENTIFIANTS
            |--------------------------------------------------------------------------
            */

            $membresInvites = array_map('intval', $membresInvites);

            if (in_array(0, $membresInvites, true)) {
                throw new Exception(
                    'Un identifiant utilisateur est invalide.'
                );
            }

            if (
                count($membresInvites) !==
                count(array_unique($membresInvites))
            ) {
                throw new Exception(
                    'Un même utilisateur ne peut pas être invité plusieurs fois.'
                );
            }

            if (in_array($createurId, $membresInvites, true)) {
                throw new Exception(
                    'Vous ne pouvez pas vous inviter vous-même.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 4. RÉCUPÉRATION ET CONTRÔLE DES UTILISATEURS
            |--------------------------------------------------------------------------
            */

            $utilisateursInvites = collect();

            if (!empty($membresInvites)) {
                $utilisateursInvites = User::with('profil')
                    ->whereIn('id', $membresInvites)
                    ->where('supprimer', 0)
                    ->get();

                if (
                    $utilisateursInvites->count() !==
                    count($membresInvites)
                ) {
                    throw new Exception(
                        'Un ou plusieurs utilisateurs sélectionnés sont introuvables.'
                    );
                }

                foreach ($utilisateursInvites as $utilisateur) {
                    if (!$utilisateur->profil) {
                        throw new Exception(
                            'Un utilisateur invité ne possède pas de profil valide.'
                        );
                    }

                    if (
                        !$utilisateur->profil->is_active ||
                        $utilisateur->profil->supprimer
                    ) {
                        throw new Exception(
                            'Un des profils sélectionnés est désactivé.'
                        );
                    }

                    if (!self::peutInviterProfil(
                        $profilCreateur,
                        $utilisateur->profil->code
                    )) {
                        throw new Exception(
                            'Vous n’êtes pas autorisé à inviter '
                            . $utilisateur->prenom . ' '
                            . $utilisateur->name . '.'
                        );
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 5. VALIDATION DES NUMÉROS DE TÉLÉPHONE
            |--------------------------------------------------------------------------
            */

            $telephonesInvites = array_map(
                fn ($telephone) => trim((string) $telephone),
                $telephonesInvites
            );

            foreach ($telephonesInvites as $telephone) {
                if (!preg_match('/^\+[1-9]\d{7,14}$/', $telephone)) {
                    throw new Exception(
                        'Un numéro de téléphone est invalide. '
                        . 'Utilisez le format international, par exemple +241XXXXXXXXX.'
                    );
                }
            }

            $telephonesNormalises = array_map(
                fn ($telephone) => self::normaliserTelephone($telephone),
                $telephonesInvites
            );

            if (
                count($telephonesNormalises) !==
                count(array_unique($telephonesNormalises))
            ) {
                throw new Exception(
                    'Un même numéro de téléphone ne peut pas être invité plusieurs fois.'
                );
            }

            $telephoneCreateur = self::normaliserTelephone(
                $createur->telephone
            );

            if (
                $telephoneCreateur !== '' &&
                in_array($telephoneCreateur, $telephonesNormalises, true)
            ) {
                throw new Exception(
                    'Vous ne pouvez pas vous inviter vous-même.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 5.1. ÉVITER LES DOUBLONS ENTRE COMPTES ET TÉLÉPHONES
            |--------------------------------------------------------------------------
            */

            $telephonesComptesSelectionnes = $utilisateursInvites
                ->pluck('telephone')
                ->map(
                    fn ($telephone) => self::normaliserTelephone($telephone)
                )
                ->filter()
                ->values()
                ->all();

            foreach ($telephonesNormalises as $telephone) {
                if (
                    in_array(
                        $telephone,
                        $telephonesComptesSelectionnes,
                        true
                    )
                ) {
                    throw new Exception(
                        'Une personne est sélectionnée à la fois par son compte '
                        . 'et par son numéro de téléphone.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 5.2. VÉRIFIER LES NUMÉROS DÉJÀ ENREGISTRÉS
            |--------------------------------------------------------------------------
            */

            if (!empty($telephonesNormalises)) {
                $utilisateursAvecTelephone = User::where('supprimer', 0)
                    ->whereNotNull('telephone')
                    ->get(['id', 'telephone']);

                foreach ($utilisateursAvecTelephone as $utilisateur) {
                    $telephoneExistant = self::normaliserTelephone(
                        $utilisateur->telephone
                    );

                    if (
                        in_array(
                            $telephoneExistant,
                            $telephonesNormalises,
                            true
                        )
                    ) {
                        throw new Exception(
                            'Un ou plusieurs numéros appartiennent déjà à des utilisateurs enregistrés. '
                            . 'Sélectionnez ces utilisateurs dans la liste des membres.'
                        );
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6. VÉRIFICATION DE LA CAPACITÉ
            |--------------------------------------------------------------------------
            */

            $capaciteMaximale = (int) $data['nombre_participants_max'];

            if ($capaciteMaximale < 1) {
                throw new Exception(
                    'La capacité maximale du groupe doit être au minimum de 1.'
                );
            }

            $nombrePlacesNecessaires =
                1 +
                count($membresInvites) +
                count($telephonesInvites);

            if ($nombrePlacesNecessaires > $capaciteMaximale) {
                throw new Exception(
                    'Le nombre de membres et d’invitations dépasse '
                    . 'la capacité maximale du groupe.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 7. GÉNÉRATION DU SLUG
            |--------------------------------------------------------------------------
            */

            $slugBase = Str::slug($data['nom']);

            if ($slugBase === '') {
                throw new Exception(
                    'Le nom du groupe ne permet pas de créer un slug valide.'
                );
            }

            $slug = self::genererSlugUnique($slugBase);

            /*
            |--------------------------------------------------------------------------
            | 8. RÉCUPÉRATION DES PARAMÈTRES ET DU RÔLE
            |--------------------------------------------------------------------------
            */

            $statutBrouillon = self::obtenirParametre('S-G-BROUILLON');
            $statutMembreActif = self::obtenirParametre('S-GM-ACTIF');
            $statutInvitationAttente = self::obtenirParametre('S-GI-ATTENTE');

            $roleCreateur = RoleGroupe::where('code', 'CREATEUR')
                ->where('supprimer', 0)
                ->where('active', 1)
                ->first();

            if (!$roleCreateur) {
                throw new Exception(
                    'Le rôle CREATEUR est introuvable ou désactivé.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 9. CRÉATION DU GROUPE
            |--------------------------------------------------------------------------
            */

            $groupe = Groupe::create([
                'nom' => $data['nom'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'icone' => $data['icone'] ?? 'fa-users',

                'createur_id' => $createurId,

                'montant_cotisation' => $data['montant_cotisation'],

                'penalite_pourcentage' =>
                    $data['penalite_pourcentage'] ?? 0,

                'fonds_assurance_pourcentage' =>
                    $data['fonds_assurance_pourcentage'] ?? 0,

                'delai_grace_heures' =>
                    $data['delai_grace_heures'] ?? 0,

                'nombre_participants_max' => $capaciteMaximale,

                'periodicite_id' => $data['periodicite_id'],
                'date_debut' => $data['date_debut'],

                'date_fin_estimee' =>
                    $data['date_fin_estimee'] ?? null,

                'mode_distribution_id' => $data['mode_distribution_id'],
                'validation_membre_id' => $data['validation_membre_id'],
                'visibilite_id' => $data['visibilite_id'],
                'statut_id' => $statutBrouillon->id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | 10. AJOUT DU CRÉATEUR COMME PREMIER MEMBRE
            |--------------------------------------------------------------------------
            |
            | Modèle : GroupeMembre
            | Table  : membre_groupes
            |--------------------------------------------------------------------------
            */

            MembreGroupe::create([
                'groupe_id' => $groupe->id,
                'utilisateur_id' => $createurId,
                'role_groupe_id' => $roleCreateur->id,
                'statut_id' => $statutMembreActif->id,

                'position' => 1,
                'montant_depot' => 0,

                'date_demande' => now(),
                'date_validation' => now(),
                'valider_par' => null,

                'supprimer' => 0,
            ]);

            /*
            |--------------------------------------------------------------------------
            | 11. INVITATIONS DES UTILISATEURS POSSÉDANT UN COMPTE
            |--------------------------------------------------------------------------
            */


            /*
            |--------------------------------------------------------------------------
            | 11. INVITATIONS DES UTILISATEURS POSSÉDANT UN COMPTE
            |--------------------------------------------------------------------------
            */

            foreach ($utilisateursInvites as $utilisateur) {

                /*
                |--------------------------------------------------------------------------
                | 11.1. CRÉATION DE L'INVITATION
                |--------------------------------------------------------------------------
                */

                $invitation = GroupeInvitation::create([
                    'groupe_id' => $groupe->id,
                    'utilisateur_id' => $utilisateur->id,
                    'telephone' => null,

                    'invite_par' => $createurId,
                    'canal' => $canalInvitation,

                    'statut_id' => $statutInvitationAttente->id,

                    'date_envoi' => null,
                    'date_reponse' => null,
                    'date_expiration' => null,

                    'token' => self::genererTokenUnique(),

                    'supprimer' => 0,
                ]);

                /*
                |--------------------------------------------------------------------------
                | 11.2. NOTIFICATION DU MEMBRE INVITÉ
                |--------------------------------------------------------------------------
                |
                | La notification est créée dans la même transaction
                | que le groupe et l'invitation.
                |
                */

                app(NotificationUtilisateurService::class)->creerPourUtilisateur(
                    (int) $utilisateur->id,
                    'INVITATION',
                    'INVITATION_GROUPE',
                    'Nouvelle invitation à un groupe',
                    $createur->prenom . ' ' . $createur->name
                        . ' vous invite à rejoindre le groupe « '
                        . $groupe->nom . ' ».',

                    [
                        'donnees' => [
                            'type' => 'INVITATION_GROUPE',
                            'groupe_id' => $groupe->id,
                            'invitation_id' => $invitation->id,
                            'createur_id' => $createurId,
                            'createur_nom' => trim(
                                $createur->prenom . ' ' . $createur->name
                            ),
                        ],

                        'lien' => null,
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 12. INVITATIONS EXTERNES PAR TÉLÉPHONE
            |--------------------------------------------------------------------------
            */

            foreach ($telephonesInvites as $telephone) {
                GroupeInvitation::create([
                    'groupe_id' => $groupe->id,
                    'utilisateur_id' => null,
                    'telephone' => $telephone,

                    'invite_par' => $createurId,
                    'canal' => $canalInvitation,

                    'statut_id' => $statutInvitationAttente->id,

                    'date_envoi' => null,
                    'date_reponse' => null,
                    'date_expiration' => null,

                    'token' => self::genererTokenUnique(),

                    'supprimer' => 0,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 13. HISTORIQUE
            |--------------------------------------------------------------------------
            */

            HistoriqueService::creer($groupe);

            /*
            |--------------------------------------------------------------------------
            | 14. VALIDATION DE LA TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return $groupe;

        } catch (Throwable $e) {
            DB::rollBack();

            throw new Exception(
                'Erreur lors de la création du groupe : ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFICATION D'UN GROUPE
    |--------------------------------------------------------------------------
    */

    public static function update(array $data): Groupe
    {
        DB::beginTransaction();

        try {
            $createurId = Auth::id();

            if (!$createurId) {
                throw new Exception(
                    'Vous devez être connecté pour modifier un groupe.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 1. RÉCUPÉRATION DU GROUPE AVEC VERROUILLAGE
            |--------------------------------------------------------------------------
            */

            $groupe = Groupe::where('supprimer', 0)
                ->lockForUpdate()
                ->findOrFail($data['id']);

            if ((int) $groupe->createur_id !== (int) $createurId) {
                throw new Exception(
                    "Vous n’êtes pas autorisé à modifier ce groupe."
                );
            }

            $ancienneValeur = $groupe->toArray();

            /*
            |--------------------------------------------------------------------------
            | 2. VÉRIFICATION DE LA CAPACITÉ
            |--------------------------------------------------------------------------
            */

            $capaciteMaximale = (int) $data['nombre_participants_max'];

            if ($capaciteMaximale < 1) {
                throw new Exception(
                    'La capacité maximale doit être au minimum de 1.'
                );
            }

            $statutMembreActif = self::obtenirParametre('S-GM-ACTIF');
            $statutMembreAttente = self::obtenirParametre('S-GM-ATTENTE');
            $statutInvitationAttente = self::obtenirParametre('S-GI-ATTENTE');

            /*
            |--------------------------------------------------------------------------
            | 2.1. COMPTAGE DES PARTICIPANTS
            |--------------------------------------------------------------------------
            */

            $nombreMembres = MembreGroupe::where('groupe_id', $groupe->id)
                ->whereIn('statut_id', [
                    $statutMembreActif->id,
                    $statutMembreAttente->id,
                ])
                ->where('supprimer', 0)
                ->count();

            /*
            |--------------------------------------------------------------------------
            | 2.2. COMPTAGE DES INVITATIONS EN ATTENTE
            |--------------------------------------------------------------------------
            */

            $nombreInvitationsEnAttente = GroupeInvitation::where(
                'groupe_id',
                $groupe->id
            )
                ->where('statut_id', $statutInvitationAttente->id)
                ->where('supprimer', 0)
                ->count();

            $placesNecessaires =
                $nombreMembres + $nombreInvitationsEnAttente;

            if ($capaciteMaximale < $placesNecessaires) {
                throw new Exception(
                    'La nouvelle capacité est insuffisante. '
                    . 'Le groupe compte actuellement '
                    . $nombreMembres
                    . ' participation(s) active(s) ou en attente et '
                    . $nombreInvitationsEnAttente
                    . ' invitation(s) en attente.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. GÉNÉRATION DU SLUG SI LE NOM CHANGE
            |--------------------------------------------------------------------------
            */

            $slug = $groupe->slug;

            if ($groupe->nom !== $data['nom']) {
                $slugBase = Str::slug($data['nom']);

                if ($slugBase === '') {
                    throw new Exception(
                        'Le nom du groupe ne permet pas de créer un slug valide.'
                    );
                }

                $slug = self::genererSlugUnique(
                    $slugBase,
                    $groupe->id
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 4. MISE À JOUR DU GROUPE
            |--------------------------------------------------------------------------
            */

            $groupe->update([
                'nom' => $data['nom'],
                'slug' => $slug,

                'description' => $data['description'] ?? null,

                'icone' => $data['icone']
                    ?? $groupe->icone
                    ?? 'fa-users',

                // Le créateur ne change pas lors d'une modification.
                'createur_id' => $groupe->createur_id,

                'montant_cotisation' => $data['montant_cotisation'],

                'penalite_pourcentage' =>
                    $data['penalite_pourcentage'] ?? 0,

                'fonds_assurance_pourcentage' =>
                    $data['fonds_assurance_pourcentage'] ?? 0,

                'delai_grace_heures' =>
                    $data['delai_grace_heures'] ?? 0,

                'nombre_participants_max' => $capaciteMaximale,

                'periodicite_id' => $data['periodicite_id'],
                'date_debut' => $data['date_debut'],

                'date_fin_estimee' =>
                    $data['date_fin_estimee'] ?? null,

                'mode_distribution_id' => $data['mode_distribution_id'],
                'validation_membre_id' => $data['validation_membre_id'],
                'visibilite_id' => $data['visibilite_id'],

                // Le statut du groupe reste inchangé.
                'statut_id' => $groupe->statut_id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | 5. HISTORIQUE DE MODIFICATION
            |--------------------------------------------------------------------------
            */

            HistoriqueService::modifier(
                $groupe,
                $ancienneValeur,
                $groupe->toArray()
            );

            DB::commit();

            return $groupe;

        } catch (Throwable $e) {
            DB::rollBack();

            throw new Exception(
                'Erreur lors de la modification du groupe : ' . $e->getMessage(),
                0,
                $e
            );
        }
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
                'Le paramètre ' . $code . ' est introuvable ou désactivé.'
            );
        }

        return $parametre;
    }

    /*
    |--------------------------------------------------------------------------
    | GÉNÉRER UN SLUG UNIQUE
    |--------------------------------------------------------------------------
    */

    private static function genererSlugUnique(
        string $slugBase,
        ?int $groupeId = null
    ): string {
        $slug = $slugBase;
        $compteur = 1;

        while (
            Groupe::where('slug', $slug)
                ->when($groupeId, function ($query) use ($groupeId) {
                    $query->where('id', '!=', $groupeId);
                })
                ->exists()
        ) {
            $slug = $slugBase . '-' . $compteur;
            $compteur++;
        }

        return $slug;
    }

    /*
    |--------------------------------------------------------------------------
    | GÉNÉRER UN TOKEN UNIQUE
    |--------------------------------------------------------------------------
    */

    private static function genererTokenUnique(): string
    {
        do {
            $token = Str::random(64);
        } while (
            GroupeInvitation::where('token', $token)->exists()
        );

        return $token;
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISER UN NUMÉRO DE TÉLÉPHONE
    |--------------------------------------------------------------------------
    */

    public static function normaliserTelephone(?string $telephone): string
    {
        if (!$telephone) {
            return '';
        }

        return preg_replace('/\D+/', '', $telephone);
    }
}

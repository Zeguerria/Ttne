<?php

namespace App\Services\Core;

use App\Models\Groupe;
use App\Models\GroupeMembre;
use App\Models\GroupeInvitation;
use App\Models\RoleGroupe;
use App\Models\Parametre;
use App\Models\User;
use App\Services\Core\HistoriqueService;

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
    | CRÉATION D'UN GROUPE PAR UN UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public static function store(array $data)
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

            if (!in_array(
                $profilCreateur,
                self::$profilsCreateur,
                true
            )) {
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

            $canalInvitation = $data['canal_invitation']
                ?? 'AUTOMATIQUE';

            if (!is_array($membresInvites)) {
                throw new Exception(
                    'La liste des membres invités est invalide.'
                );
            }

            if (!is_array($telephonesInvites)) {
                throw new Exception(
                    'La liste des numéros de téléphone est invalide.'
                );
            }

            if (!in_array(
                $canalInvitation,
                ['AUTOMATIQUE', 'SMS', 'WHATSAPP'],
                true
            )) {
                throw new Exception(
                    'Le canal d\'invitation sélectionné est invalide.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 3. VALIDATION DES UTILISATEURS INVITÉS
            |--------------------------------------------------------------------------
            */

            $membresInvites = array_map(
                'intval',
                $membresInvites
            );

            if (count($membresInvites) !== count(array_unique($membresInvites))) {
                throw new Exception(
                    'Un même utilisateur ne peut pas être invité plusieurs fois.'
                );
            }

            if (in_array($createurId, $membresInvites, true)) {
                throw new Exception(
                    'Vous ne pouvez pas vous inviter vous-même.'
                );
            }

            $utilisateursInvites = collect();

            if (!empty($membresInvites)) {

                $utilisateursInvites = User::with('profil')
                    ->whereIn('id', $membresInvites)
                    ->where('supprimer', 0)
                    ->get();

                if ($utilisateursInvites->count() !== count($membresInvites)) {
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

                    $profilInvite = $utilisateur->profil->code;

                    if (!self::peutInviterProfil(
                        $profilCreateur,
                        $profilInvite
                    )) {
                        throw new Exception(
                            'Vous n\'êtes pas autorisé à inviter '
                            . $utilisateur->nom_complet . '.'
                        );
                    }
                }
            }


            /*
            |--------------------------------------------------------------------------
            | 4. VALIDATION DES NUMÉROS DE TÉLÉPHONE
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

            if (
                count($telephonesInvites) !==
                count(array_unique($telephonesInvites))
            ) {
                throw new Exception(
                    'Un même numéro de téléphone ne peut pas être invité plusieurs fois.'
                );
            }

            $telephoneCreateur = self::normaliserTelephone(
                $createur->telephone
            );

            foreach ($telephonesInvites as $telephone) {

                if (
                    self::normaliserTelephone($telephone) ===
                    $telephoneCreateur
                ) {
                    throw new Exception(
                        'Vous ne pouvez pas vous inviter vous-même.'
                    );
                }
            }

            /*
             * On évite d'inviter par téléphone une personne
             * qui possède déjà un compte.
             *
             * Les numéros doivent idéalement être enregistrés
             * dans le même format international.
             */

            if (!empty($telephonesInvites)) {

                $telephonesExistants = User::whereIn(
                    'telephone',
                    $telephonesInvites
                )
                    ->where('supprimer', 0)
                    ->pluck('telephone');

                if ($telephonesExistants->isNotEmpty()) {
                    throw new Exception(
                        'Un ou plusieurs numéros appartiennent déjà à des utilisateurs enregistrés. '
                        . 'Sélectionnez ces utilisateurs dans la liste des membres.'
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | 5. VÉRIFICATION DE LA CAPACITÉ
            |--------------------------------------------------------------------------
            */

            $capaciteMaximale = (int) $data['nombre_participants_max'];

            if ($capaciteMaximale < 1) {
                throw new Exception(
                    'La capacité maximale du groupe doit être au minimum de 1.'
                );
            }

            /*
             * Le créateur occupe déjà une place.
             * Les invitations en attente réservent également une place.
             */

            $nombrePlacesNecessaires =
                1
                + count($membresInvites)
                + count($telephonesInvites);

            if ($nombrePlacesNecessaires > $capaciteMaximale) {
                throw new Exception(
                    'Le nombre de membres et d\'invitations dépasse '
                    . 'la capacité maximale du groupe.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 6. GÉNÉRATION DU SLUG
            |--------------------------------------------------------------------------
            */

            $slugBase = Str::slug($data['nom']);

            $slug = $slugBase;

            $compteur = 1;

            while (Groupe::where('slug', $slug)->exists()) {

                $slug = $slugBase . '-' . $compteur;

                $compteur++;
            }


            /*
            |--------------------------------------------------------------------------
            | 7. RÉCUPÉRATION DES PARAMÈTRES
            |--------------------------------------------------------------------------
            */

            $statutBrouillon = self::obtenirParametre(
                'S-G-BROUILLON'
            );

            $statutMembreActif = self::obtenirParametre(
                'S-GM-ACTIF'
            );

            $statutInvitationAttente = self::obtenirParametre(
                'S-GI-ATTENTE'
            );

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
            | 8. CRÉATION DU GROUPE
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

                'mode_distribution_id' =>
                    $data['mode_distribution_id'],

                'validation_membre_id' =>
                    $data['validation_membre_id'],

                'visibilite_id' => $data['visibilite_id'],

                'statut_id' => $statutBrouillon->id,

            ]);


            /*
            |--------------------------------------------------------------------------
            | 9. AJOUT AUTOMATIQUE DU CRÉATEUR
            |--------------------------------------------------------------------------
            |
            | Le créateur devient le premier membre du groupe.
            | Il occupe donc la position 1.
            |
            */

            GroupeMembre::create([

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
            | 10. CRÉATION DES INVITATIONS PAR COMPTE
            |--------------------------------------------------------------------------
            |
            | Les utilisateurs ne deviennent pas membres à ce stade.
            | Ils doivent d'abord accepter leur invitation.
            |
            */

            foreach ($utilisateursInvites as $utilisateur) {

                GroupeInvitation::create([

                    'groupe_id' => $groupe->id,

                    'utilisateur_id' => $utilisateur->id,

                    'telephone' => null,

                    'invite_par' => $createurId,

                    'canal' => $canalInvitation,

                    'statut_id' => $statutInvitationAttente->id,

                    'date_envoi' => null,

                    'date_reponse' => null,

                    'date_expiration' => null,

                    'token' => Str::random(64),

                    'supprimer' => 0,

                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | 11. CRÉATION DES INVITATIONS PAR TÉLÉPHONE
            |--------------------------------------------------------------------------
            |
            | Aucun utilisateur fictif n'est créé.
            | L'invitation reste associée au numéro de téléphone.
            |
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

                    'token' => Str::random(64),

                    'supprimer' => 0,

                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | 12. HISTORIQUE
            |--------------------------------------------------------------------------
            */

            HistoriqueService::creer($groupe);


            /*
            |--------------------------------------------------------------------------
            | 13. VALIDATION TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return $groupe;

        } catch (Throwable $e) {

            DB::rollBack();

            throw new Exception(
                'Erreur lors de la création du groupe : '
                . $e->getMessage(),
                0,
                $e
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | MODIFICATION D'UN GROUPE PAR SON CRÉATEUR
    |--------------------------------------------------------------------------
    */

    public static function update(array $data)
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
                    'Vous devez être connecté pour modifier un groupe.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 2. RÉCUPÉRATION DU GROUPE
            |--------------------------------------------------------------------------
            */

            $groupe = Groupe::where('supprimer', 0)
                ->findOrFail($data['id']);


            /*
            |--------------------------------------------------------------------------
            | 3. VÉRIFICATION DU CRÉATEUR
            |--------------------------------------------------------------------------
            */

            if ((int) $groupe->createur_id !== (int) $createurId) {
                throw new Exception(
                    'Vous n\'êtes pas autorisé à modifier ce groupe.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 4. ANCIENNES VALEURS
            |--------------------------------------------------------------------------
            */

            $ancienneValeur = $groupe->toArray();


            /*
            |--------------------------------------------------------------------------
            | 5. VÉRIFICATION DE LA CAPACITÉ
            |--------------------------------------------------------------------------
            */

            $capaciteMaximale = (int) $data['nombre_participants_max'];

            if ($capaciteMaximale < 1) {
                throw new Exception(
                    'La capacité maximale doit être au minimum de 1.'
                );
            }

            $nombreMembresActifs = GroupeMembre::where(
                'groupe_id',
                $groupe->id
            )
                ->where('statut_id', self::obtenirParametre('S-GM-ACTIF')->id)
                ->where('supprimer', 0)
                ->count();

            $nombreInvitationsEnAttente = GroupeInvitation::where(
                'groupe_id',
                $groupe->id
            )
                ->where('statut_id', self::obtenirParametre('S-GI-ATTENTE')->id)
                ->where('supprimer', 0)
                ->count();

            $placesNecessaires =
                $nombreMembresActifs + $nombreInvitationsEnAttente;

            if ($capaciteMaximale < $placesNecessaires) {
                throw new Exception(
                    'La nouvelle capacité est insuffisante. '
                    . 'Le groupe compte actuellement '
                    . $nombreMembresActifs
                    . ' membre(s) actif(s) et '
                    . $nombreInvitationsEnAttente
                    . ' invitation(s) en attente.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 6. GÉNÉRATION DU SLUG
            |--------------------------------------------------------------------------
            */

            $slug = $groupe->slug;

            if ($groupe->nom !== $data['nom']) {

                $slugBase = Str::slug($data['nom']);

                $slug = $slugBase;

                $compteur = 1;

                while (
                    Groupe::where('slug', $slug)
                        ->where('id', '!=', $groupe->id)
                        ->exists()
                ) {

                    $slug = $slugBase . '-' . $compteur;

                    $compteur++;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | 7. MODIFICATION DU GROUPE
            |--------------------------------------------------------------------------
            */

            $groupe->update([

                'nom' => $data['nom'],

                'slug' => $slug,

                'description' => $data['description'] ?? null,

                'icone' => $data['icone']
                    ?? $groupe->icone
                    ?? 'fa-users',

                // Le créateur reste inchangé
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

                'mode_distribution_id' =>
                    $data['mode_distribution_id'],

                'validation_membre_id' =>
                    $data['validation_membre_id'],

                'visibilite_id' => $data['visibilite_id'],

                // Le statut actuel est conservé
                'statut_id' => $groupe->statut_id,

            ]);


            /*
            |--------------------------------------------------------------------------
            | 8. HISTORIQUE
            |--------------------------------------------------------------------------
            */

            HistoriqueService::modifier(
                $groupe,
                $ancienneValeur,
                $groupe->toArray()
            );


            /*
            |--------------------------------------------------------------------------
            | 9. VALIDATION TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return $groupe;

        } catch (Throwable $e) {

            DB::rollBack();

            throw new Exception(
                'Erreur lors de la modification du groupe : '
                . $e->getMessage(),
                0,
                $e
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | RÉCUPÉRER UN PARAMÈTRE ACTIF PAR SON CODE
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
    | VÉRIFIER LES DROITS D'INVITATION SELON LES PROFILS
    |--------------------------------------------------------------------------
    */

    private static function peutInviterProfil(
        string $profilCreateur,
        string $profilInvite
    ): bool {

        /*
         * Les simples utilisateurs ne peuvent jamais être invités.
         */

        if ($profilInvite === 'SIMPLE-UTILISATEUR') {
            return false;
        }

        /*
         * Un membre de la communauté peut inviter
         * uniquement un autre membre de la communauté.
         */

        if ($profilCreateur === 'MEMBRE-COMMUNAUTE') {
            return $profilInvite === 'MEMBRE-COMMUNAUTE';
        }

        /*
         * Les profils administratifs peuvent inviter
         * tous les profils sauf DEVELOPPEUR et SUPER-DEVELOPPEUR.
         */

        $profilsAdministratifs = [
            'OPERATEUR',
            'JURISTE',
            'RH',
            'DRH',
            'ADMIN',
            'DIRECTEUR-GENERAL',
        ];

        if (in_array(
            $profilCreateur,
            $profilsAdministratifs,
            true
        )) {
            return !in_array(
                $profilInvite,
                ['DEVELOPPEUR', 'SUPER-DEVELOPPEUR'],
                true
            );
        }

        /*
         * Un développeur peut inviter tout le monde
         * sauf un super-développeur.
         */

        if ($profilCreateur === 'DEVELOPPEUR') {
            return $profilInvite !== 'SUPER-DEVELOPPEUR';
        }

        /*
         * Un super-développeur peut inviter tous les profils,
         * à l'exception de lui-même (vérifié par l'identifiant).
         */

        if ($profilCreateur === 'SUPER-DEVELOPPEUR') {
            return true;
        }

        return false;
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALISER UN NUMÉRO DE TÉLÉPHONE
    |--------------------------------------------------------------------------
    */

    private static function normaliserTelephone(?string $telephone): string
    {
        if (!$telephone) {
            return '';
        }

        return preg_replace('/\D+/', '', $telephone);
    }
}

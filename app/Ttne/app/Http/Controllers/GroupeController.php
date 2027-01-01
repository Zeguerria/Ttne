<?php

namespace App\Http\Controllers;

use App\Models\Groupe;
use App\Models\Historique;
use App\Models\Parametre;
use App\Models\Periodicite;
use App\Models\GroupeInvitation;
use App\Services\Core\GroupeFavoriService;
use App\Models\User;
use App\Services\Core\GroupeService;
use App\Services\Core\GroupeUtilisateurService;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use Exception;
use Illuminate\Http\Request;

class GroupeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $historiques = Historique::where(
            'record_type',
            Groupe::class
        )
            ->latest()
            ->paginate(
                5,
                ['*'],
                'history_page'
            );

        /*
        |--------------------------------------------------------------------------
        | AJAX
        |--------------------------------------------------------------------------
        */

        if ($request->ajax()) {

            return response()->json([
                'historiques' => view(
                    'dependances.templates.admins.gestions.delicatesses.groupes._consoms.historique',
                    compact('historiques')
                )->render(),

                'current_page' => $historiques->currentPage(),

                'last_page' => $historiques->lastPage(),

                'has_more_pages' => $historiques->hasMorePages(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PARAMÈTRES DU CRUD GROUPE
        |--------------------------------------------------------------------------
        */

        $periodicites = Periodicite::where(
            'active',
            false
        )
            ->orderBy('id')
            ->get();
            $userCreateur = User::where('supprimer', 0)
                ->whereHas('profil', function ($query) {
                    $query->where('code', '!=', 'SIMPLE-UTILISATEUR');
                })
                ->orderBy('name')
                ->get();

        $modesDistribution = Parametre::where(
            'type_parametre_id',
            4
        )
            ->orderBy('id')
            ->get();

        $validationsMembre = Parametre::where(
            'type_parametre_id',
            5
        )
            ->orderBy('id')
            ->get();

        $visibilites = Parametre::where(
            'type_parametre_id',
            6
        )
            ->orderBy('id')
            ->get();

        $statutsGroupe = Parametre::where(
            'type_parametre_id',
            7
        )
            ->orderBy('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | VUE
        |--------------------------------------------------------------------------
        */

        return view(
            'dependances.templates.admins.gestions.delicatesses.groupes.groupe',
            [

                /*
                |--------------------------------------------------------------------------
                | COMPTEURS
                |--------------------------------------------------------------------------
                */

                'GroupeT' => Groupe::where(
                    'supprimer',
                    0
                )->count(),

                'GroupeTC' => Groupe::where(
                    'supprimer',
                    1
                )->count(),

                /*
                |--------------------------------------------------------------------------
                | GROUPES
                |--------------------------------------------------------------------------
                */

                'groupes' => Groupe::where(
                    'supprimer',
                    0
                )
                    ->orderBy('nom')
                    ->get(),

                /*
                |--------------------------------------------------------------------------
                | HISTORIQUES
                |--------------------------------------------------------------------------
                */

                'historiques' => $historiques,

                /*
                |--------------------------------------------------------------------------
                | PERIODICITES
                |--------------------------------------------------------------------------
                */

                'periodicites' => $periodicites,

                /*
                |--------------------------------------------------------------------------
                | PARAMETRES GROUPE
                |--------------------------------------------------------------------------
                */

                'modesDistribution' => $modesDistribution,

                'validationsMembre' => $validationsMembre,

                'visibilites' => $visibilites,

                'statutsGroupe' => $statutsGroupe,

                'users' => $userCreateur,
            ]
        );
    }


    /**
     *--------------------------------------------------------------------------
    * CREATION
    *--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $data = $request->validate([

            'nom' => 'required|string|max:255',

            'description' => 'nullable|string',

            'createur_id' => 'required|exists:users,id',

            'montant_cotisation' => 'required|numeric|min:0',

            'penalite_pourcentage' =>
                'nullable|numeric|min:0',

            'fonds_assurance_pourcentage' =>
                'nullable|numeric|min:0',

            'delai_grace_heures' =>
                'nullable|integer|min:0',

            'nombre_participants_max' =>
                'required|integer|min:1',

            'periodicite_id' =>
                'required|exists:periodicites,id',

            'date_debut' =>
                'required|date',

            'date_fin_estimee' =>
                'nullable|date|after_or_equal:date_debut',

            'mode_distribution_id' =>
                'required|exists:parametres,id',

            'validation_membre_id' =>
                'required|exists:parametres,id',

            'visibilite_id' =>
                'required|exists:parametres,id',

            'statut_id' =>
                'required|exists:parametres,id',
        ]);

        try {

            GroupeService::store($data);

            toast(
                'Groupe créé avec succès',
                'success'
            );

        } catch (Exception $e) {

            toast(
                $e->getMessage(),
                'error'
            );
        }

        return back();
    }


    /**
     *--------------------------------------------------------------------------
    * MODIFICATION
    *--------------------------------------------------------------------------
    */
    public function update(Request $request)
    {
        $data = $request->validate([

            'id' =>
                'required|exists:groupes,id',

            'nom' =>
                'required|string|max:255',

            'description' =>
                'nullable|string',

            'createur_id' =>
                'required|exists:users,id',

            'montant_cotisation' =>
                'required|numeric|min:0',

            'penalite_pourcentage' =>
                'nullable|numeric|min:0',

            'fonds_assurance_pourcentage' =>
                'nullable|numeric|min:0',

            'delai_grace_heures' =>
                'nullable|integer|min:0',

            'nombre_participants_max' =>
                'required|integer|min:1',

            'periodicite_id' =>
                'required|exists:periodicites,id',

            'date_debut' =>
                'required|date',

            'date_fin_estimee' =>
                'nullable|date|after_or_equal:date_debut',

            'mode_distribution_id' =>
                'required|exists:parametres,id',

            'validation_membre_id' =>
                'required|exists:parametres,id',

            'visibilite_id' =>
                'required|exists:parametres,id',

            'statut_id' =>
                'required|exists:parametres,id',
        ]);

        try {

            GroupeService::update($data);

            toast(
                'Groupe modifié avec succès',
                'success'
            );

        } catch (Exception $e) {

            toast(
                $e->getMessage(),
                'error'
            );
        }

        return back();
    }









    /*
    |--------------------------------------------------------------------------
    | METTRE EN CORBEILLE
    |--------------------------------------------------------------------------
    */

    public function corbeille(Request $request)
    {
        $data = $request->validate([

            'id' => 'required|exists:groupes,id',

        ]);

        try {

            GroupeService::mettreEnCorbeille(
                $data
            );

            toast(
                'Groupe supprimé',
                'success'
            );

        } catch (Exception $e) {

            toast(
                $e->getMessage(),
                'error'
            );
        }

        return back();
    }


    /*
    |--------------------------------------------------------------------------
    | METTRE UNE SELECTION EN CORBEILLE
    |--------------------------------------------------------------------------
    */

    public function corbeilleSelection(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'ids' => 'required|array',

            'ids.*' => 'exists:groupes,id',

        ]);

        try {

            /*
            |--------------------------------------------------------------------------
            | APPEL SERVICE
            |--------------------------------------------------------------------------
            */

            $count = GroupeService::mettreSelectionEnCorbeille(
                $data['ids']
            );

            /*
            |--------------------------------------------------------------------------
            | SUCCESS MESSAGE
            |--------------------------------------------------------------------------
            */

            toast(
                $count . ' élément(s) mis en corbeille avec succès',
                'success'
            );

        } catch (Exception $e) {

            /*
            |--------------------------------------------------------------------------
            | ERREUR
            |--------------------------------------------------------------------------
            */

            toast(
                $e->getMessage(),
                'error'
            );
        }

        return back();
    }


    /*
    |--------------------------------------------------------------------------
    | TOUT METTRE EN CORBEILLE
    |--------------------------------------------------------------------------
    */

    public function corbeilleAll(Request $request)
    {
        try {

            $count = GroupeService::mettreEnCorbeilleAll();

            toast(
                $count . ' élément(s) supprimé(s)',
                'success'
            );

        } catch (Exception $e) {

            toast(
                $e->getMessage(),
                'error'
            );
        }

        return back();
    }

    // COTE UTILISATEUR DEBUT
        /**
         * Liste des icônes disponibles pour la personnalisation des groupes.
         */
        private function obtenirIconesGroupe(): array
        {
            return [
                [
                    'value' => 'fa-users',
                    'label' => 'Communauté',
                    'category' => 'communaute',
                    'keywords' => 'groupe membres collectif association'
                ],
                [
                    'value' => 'fa-handshake-o',
                    'label' => 'Entraide',
                    'category' => 'solidarite',
                    'keywords' => 'aide soutien partage coopération'
                ],
                [
                    'value' => 'fa-heart',
                    'label' => 'Solidarité',
                    'category' => 'solidarite',
                    'keywords' => 'amour entraide union'
                ],
                [
                    'value' => 'fa-home',
                    'label' => 'Famille',
                    'category' => 'famille',
                    'keywords' => 'maison foyer proches'
                ],
                [
                    'value' => 'fa-child',
                    'label' => 'Enfants',
                    'category' => 'famille',
                    'keywords' => 'jeunesse enfant'
                ],
                [
                    'value' => 'fa-briefcase',
                    'label' => 'Professionnel',
                    'category' => 'professionnel',
                    'keywords' => 'travail métier carrière'
                ],
                [
                    'value' => 'fa-building',
                    'label' => 'Entreprise',
                    'category' => 'professionnel',
                    'keywords' => 'société bureau organisation'
                ],
                [
                    'value' => 'fa-industry',
                    'label' => 'Industrie',
                    'category' => 'professionnel',
                    'keywords' => 'production usine activité'
                ],
                [
                    'value' => 'fa-graduation-cap',
                    'label' => 'Éducation',
                    'category' => 'education',
                    'keywords' => 'école études formation diplôme'
                ],
                [
                    'value' => 'fa-book',
                    'label' => 'Savoir',
                    'category' => 'education',
                    'keywords' => 'livre lecture connaissance'
                ],
                [
                    'value' => 'fa-flask',
                    'label' => 'Recherche',
                    'category' => 'education',
                    'keywords' => 'science laboratoire innovation'
                ],
                [
                    'value' => 'fa-trophy',
                    'label' => 'Réussite',
                    'category' => 'reussite',
                    'keywords' => 'victoire succès récompense'
                ],
                [
                    'value' => 'fa-star',
                    'label' => 'Prestige',
                    'category' => 'reussite',
                    'keywords' => 'étoile distinction'
                ],
                [
                    'value' => 'fa-bullseye',
                    'label' => 'Objectif',
                    'category' => 'reussite',
                    'keywords' => 'cible ambition but'
                ],
                [
                    'value' => 'fa-lightbulb-o',
                    'label' => 'Innovation',
                    'category' => 'reussite',
                    'keywords' => 'idée créativité inspiration'
                ],
                [
                    'value' => 'fa-shield',
                    'label' => 'Protection',
                    'category' => 'protection',
                    'keywords' => 'sécurité défense confiance'
                ],
                [
                    'value' => 'fa-lock',
                    'label' => 'Sécurité',
                    'category' => 'protection',
                    'keywords' => 'verrou privé confidentialité'
                ],
                [
                    'value' => 'fa-leaf',
                    'label' => 'Nature',
                    'category' => 'nature',
                    'keywords' => 'écologie plante environnement'
                ],
                [
                    'value' => 'fa-tree',
                    'label' => 'Arbre',
                    'category' => 'nature',
                    'keywords' => 'forêt croissance'
                ],
                [
                    'value' => 'fa-globe',
                    'label' => 'Réseau',
                    'category' => 'communaute',
                    'keywords' => 'monde planète connexion'
                ],
                [
                    'value' => 'fa-comments',
                    'label' => 'Discussion',
                    'category' => 'communaute',
                    'keywords' => 'échange parole dialogue'
                ],
                [
                    'value' => 'fa-bell',
                    'label' => 'Information',
                    'category' => 'divers',
                    'keywords' => 'notification alerte annonce'
                ],
                [
                    'value' => 'fa-calendar',
                    'label' => 'Événement',
                    'category' => 'divers',
                    'keywords' => 'date agenda rencontre'
                ],
                [
                    'value' => 'fa-gift',
                    'label' => 'Cadeau',
                    'category' => 'solidarite',
                    'keywords' => 'don générosité offrande'
                ],
                [
                    'value' => 'fa-money',
                    'label' => 'Finance',
                    'category' => 'divers',
                    'keywords' => 'argent cotisation économie'
                ],
                [
                    'value' => 'fa-credit-card',
                    'label' => 'Cotisation',
                    'category' => 'divers',
                    'keywords' => 'paiement contribution'
                ],
                [
                    'value' => 'fa-rocket',
                    'label' => 'Projet',
                    'category' => 'reussite',
                    'keywords' => 'lancement évolution ambition'
                ],
                [
                    'value' => 'fa-map-marker',
                    'label' => 'Localité',
                    'category' => 'communaute',
                    'keywords' => 'lieu quartier ville'
                ],
                [
                    'value' => 'fa-flag',
                    'label' => 'Engagement',
                    'category' => 'communaute',
                    'keywords' => 'cause objectif drapeau'
                ],
                [
                    'value' => 'fa-life-ring',
                    'label' => 'Assistance',
                    'category' => 'solidarite',
                    'keywords' => 'secours aide urgence'
                ],
                [
                    'value' => 'fa-diamond',
                    'label' => 'Excellence',
                    'category' => 'reussite',
                    'keywords' => 'qualité valeur distinction'
                ],
                [
                    'value' => 'fa-bicycle',
                    'label' => 'Activité',
                    'category' => 'divers',
                    'keywords' => 'sport loisir mouvement'
                ],
            ];
        }
        /**
         * |--------------------------------------------------------------------------
         * | ESPACE COMMUNAUTAIRE
         * |--------------------------------------------------------------------------
         */






        public function indexProfilUtilisateur()
        {
            /*
            |--------------------------------------------------------------------------
            | 1. UTILISATEUR CONNECTÉ
            |--------------------------------------------------------------------------
            */

            $user = Auth::user();

            if (!$user || $user->supprimer) {
                abort(403, 'Accès non autorisé.');
            }

            /*
            |--------------------------------------------------------------------------
            | 2. PROFIL CONNECTÉ
            |--------------------------------------------------------------------------
            */

            $profilConnecte = $user->profil;

            if (!$profilConnecte) {
                abort(403, 'Aucun profil associé à cet utilisateur.');
            }

            if (!$profilConnecte->is_active || $profilConnecte->supprimer) {
                abort(403, 'Votre profil est désactivé.');
            }

            /*
            |--------------------------------------------------------------------------
            | 3. INITIALISATION DES DONNÉES
            |--------------------------------------------------------------------------
            */

            $data = [];

            $data['user'] = $user;
            $data['profileUser'] = $user;
            $data['profilConnecte'] = $profilConnecte;

            $data['profileFullName'] = trim(
                ($user->prenom ?? '') . ' ' . ($user->name ?? '')
            );

            $data['profileInitials'] = mb_strtoupper(
                mb_substr($user->prenom ?? '', 0, 1) .
                mb_substr($user->name ?? '', 0, 1)
            );

            /*
            |--------------------------------------------------------------------------
            | 4. INVITATIONS DE GROUPE REÇUES
            |--------------------------------------------------------------------------
            */

            $invitationsQuery = GroupeInvitation::where('utilisateur_id', $user->id)
                ->where('supprimer', 0)
                ->whereHas('statut', function ($query) {
                    $query->where('code', 'S-GI-ATTENTE')
                        ->where('supprimer', 0)
                        ->where('is_active', 1);
                })
                ->where(function ($query) {
                    $query->whereNull('date_expiration')
                        ->orWhere('date_expiration', '>=', now());
                });

            $data['nombreInvitations'] = (clone $invitationsQuery)->count();

            $data['invitationsRecues'] = $invitationsQuery
                ->with([
                    'groupe',
                    'invitant',
                    'statut',
                ])
                ->orderByDesc('date_envoi')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | 5. GROUPES DE L'UTILISATEUR CONNECTÉ
            |--------------------------------------------------------------------------
            |
            | - Groupes actifs, suspendus et terminés :
            |   participation active obligatoire.
            |
            | - Groupes brouillons :
            |   visibles uniquement par leur créateur.
            |
            */

            $data['groupesUtilisateur'] = Groupe::query()

                ->where('supprimer', 0)

                ->where(function ($query) use ($user) {

                    /*
                    |--------------------------------------------------------------------------
                    | GROUPES AUXQUELS L'UTILISATEUR PARTICIPE
                    |--------------------------------------------------------------------------
                    */

                    $query->where(function ($membreQuery) use ($user) {

                        $membreQuery

                            ->whereHas('membres', function ($participationQuery) use ($user) {

                                $participationQuery
                                    ->where('utilisateur_id', $user->id)
                                    ->where('supprimer', 0)

                                    ->whereHas('statut', function ($statutQuery) {
                                        $statutQuery
                                            ->where('code', 'S-GM-ACTIF')
                                            ->where('supprimer', 0)
                                            ->where('is_active', 1);
                                    });

                            })

                            ->whereHas('statut', function ($statutQuery) {
                                $statutQuery
                                    ->whereIn('code', [
                                        'S-G-ACTIF',
                                        'S-G-SUSPENDU',
                                        'S-G-TERMINE',
                                    ])
                                    ->where('supprimer', 0)
                                    ->where('is_active', 1);
                            });

                    })

                    /*
                    |--------------------------------------------------------------------------
                    | BROUILLONS DU CRÉATEUR
                    |--------------------------------------------------------------------------
                    */

                    ->orWhere(function ($brouillonQuery) use ($user) {

                        $brouillonQuery
                            ->where('createur_id', $user->id)

                            ->whereHas('statut', function ($statutQuery) {
                                $statutQuery
                                    ->where('code', 'S-G-BROUILLON')
                                    ->where('supprimer', 0)
                                    ->where('is_active', 1);
                            });

                    });

                })

                /*
                |--------------------------------------------------------------------------
                | 6. CHARGEMENT DES RELATIONS
                |--------------------------------------------------------------------------
                */

                ->with([
                    'createur',
                    'periodicite',
                    'modeDistribution',
                    'validationMembre',
                    'visibilite',
                    'statut',

                    'membres' => function ($query) use ($user) {
                        $query
                            ->where('utilisateur_id', $user->id)
                            ->where('supprimer', 0)
                            ->with([
                                'roleGroupe',
                                'statut',
                            ]);
                    },
                ])

                /*
                |--------------------------------------------------------------------------
                | 7. NOMBRE DE MEMBRES ACTIFS
                |--------------------------------------------------------------------------
                */

                ->withCount([
                    'membres as nombre_membres' => function ($query) {

                        $query
                            ->where('supprimer', 0)

                            ->whereHas('statut', function ($statutQuery) {
                                $statutQuery
                                    ->where('code', 'S-GM-ACTIF')
                                    ->where('supprimer', 0)
                                    ->where('is_active', 1);
                            });

                    },
                ])

                ->orderByDesc('created_at')
                ->get();


            /*
            |--------------------------------------------------------------------------
            | 8. GROUPES ACCESSIBLES
            |--------------------------------------------------------------------------
            |
            | Un groupe est accessible uniquement si :
            | - son statut est ACTIF ;
            | - l'utilisateur possède une participation ACTIVE.
            |
            | Les brouillons, groupes suspendus et terminés restent
            | dans groupesUtilisateur, mais ne sont pas accessibles.
            |
            */

            $data['groupesAccessibles'] = $data['groupesUtilisateur']
                ->filter(function ($groupe) {

                    if (($groupe->statut->code ?? null) !== 'S-G-ACTIF') {
                        return false;
                    }

                    return $groupe->membres->contains(function ($membre) {

                        return ($membre->statut->code ?? null) === 'S-GM-ACTIF';

                    });

                })
                ->values();


            /*
            |--------------------------------------------------------------------------
            | 9. GROUPE FAVORI
            |--------------------------------------------------------------------------
            |
            | On récupère uniquement le groupe favori réellement valide.
            |
            | Aucun groupe n'est sélectionné automatiquement.
            | Si le favori est absent ou devenu inaccessible,
            | l'utilisateur devra effectuer un nouveau choix.
            |
            */

            $data['groupeFavori'] = GroupeFavoriService::obtenir($user);

            $data['groupeFavoriId'] = $data['groupeFavori']?->id;


            /*
            |--------------------------------------------------------------------------
            | 10. ICÔNES
            |--------------------------------------------------------------------------
            */

            $data['groupIcons'] = $this->obtenirIconesGroupe();


            /*
            |--------------------------------------------------------------------------
            | 11. PÉRIODICITÉS ACTIVES
            |--------------------------------------------------------------------------
            */

            $data['periodicites'] = Periodicite::where('active', true)
                ->where('supprimer', 0)
                ->orderBy('nom')
                ->get();


            /*
            |--------------------------------------------------------------------------
            | 12. UTILISATEURS POUVANT ÊTRE CRÉATEURS
            |--------------------------------------------------------------------------
            */

            $data['userCreateur'] = User::where('supprimer', 0)
                ->whereHas('profil', function ($query) {
                    $query->where('code', '!=', 'SIMPLE-UTILISATEUR')
                        ->where('is_active', 1)
                        ->where('supprimer', 0);
                })
                ->with('profil')
                ->orderBy('name')
                ->get();


            /*
            |--------------------------------------------------------------------------
            | 13. MODES DE DISTRIBUTION
            |--------------------------------------------------------------------------
            */

            $data['modesDistribution'] = Parametre::where('type_parametre_id', 4)
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();


            /*
            |--------------------------------------------------------------------------
            | 14. MODES DE VALIDATION DES MEMBRES
            |--------------------------------------------------------------------------
            */

            $data['validationsMembre'] = Parametre::where('type_parametre_id', 5)
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();


            /*
            |--------------------------------------------------------------------------
            | 15. VISIBILITÉS DES GROUPES
            |--------------------------------------------------------------------------
            */

            $data['visibilites'] = Parametre::where('type_parametre_id', 6)
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();


            /*
            |--------------------------------------------------------------------------
            | 16. STATUTS DES GROUPES
            |--------------------------------------------------------------------------
            */

            $data['statutsGroupe'] = Parametre::where('type_parametre_id', 7)
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();


            /*
            |--------------------------------------------------------------------------
            | 17. AFFICHAGE
            |--------------------------------------------------------------------------
            */

            return view(
                'dependances.templates.admins.gestions.communautes.profils.profil',
                $data
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHOISIR LE GROUPE FAVORI
        |--------------------------------------------------------------------------
        */

        public function choisirGroupeFavori(Request $request)
        {
            /*
            |--------------------------------------------------------------------------
            | 1. UTILISATEUR CONNECTÉ
            |--------------------------------------------------------------------------
            */

            $user = Auth::user();

            if (!$user || $user->supprimer) {

                return response()->json([
                    'success' => false,
                    'changed' => false,
                    'message' => 'Votre compte utilisateur est indisponible.',
                ], 403);
            }


            /*
            |--------------------------------------------------------------------------
            | 2. VALIDATION
            |--------------------------------------------------------------------------
            */

            $data = $request->validate([
                'groupe_id' => [
                    'required',
                    'integer',
                    'exists:groupes,id',
                ],
            ]);


            try {

                /*
                |--------------------------------------------------------------------------
                | 3. RÉCUPÉRER L'ANCIEN FAVORI
                |--------------------------------------------------------------------------
                |
                | On conserve son identifiant afin que le JavaScript
                | puisse retirer son badge après le changement.
                |
                */

                $ancienGroupeFavoriId = $user->groupe_favori_id;


                /*
                |--------------------------------------------------------------------------
                | 4. ENREGISTRER LE NOUVEAU FAVORI
                |--------------------------------------------------------------------------
                */

                $groupe = GroupeFavoriService::choisir(
                    $user,
                    (int) $data['groupe_id']
                );


                /*
                |--------------------------------------------------------------------------
                | 5. DÉTERMINER SI LE FAVORI A CHANGÉ
                |--------------------------------------------------------------------------
                */

                $favoriModifie = (int) $ancienGroupeFavoriId !== (int) $groupe->id;

                $message = $favoriModifie
                    ? 'Votre groupe favori a été modifié avec succès.'
                    : 'Ce groupe est déjà votre groupe favori.';


                /*
                |--------------------------------------------------------------------------
                | 6. RÉPONSE AJAX
                |--------------------------------------------------------------------------
                */

                if ($request->expectsJson() || $request->ajax()) {

                    return response()->json([

                        'success' => true,

                        'changed' => $favoriModifie,

                        'message' => $message,

                        'ancien_groupe_id' => $ancienGroupeFavoriId,

                        'groupe' => [
                            'id' => $groupe->id,
                            'nom' => $groupe->nom,
                            'icone' => $groupe->icone,
                        ],

                    ]);
                }


                /*
                |--------------------------------------------------------------------------
                | 7. RÉPONSE CLASSIQUE
                |--------------------------------------------------------------------------
                */

                toast($message, 'success');

                return back();


            } catch (Exception $e) {

                /*
                |--------------------------------------------------------------------------
                | 8. JOURNALISER L'ERREUR
                |--------------------------------------------------------------------------
                */

                Log::warning(
                    'ÉCHEC DU CHANGEMENT DE GROUPE FAVORI',
                    [
                        'user_id' => $user->id,
                        'groupe_id' => $data['groupe_id'],
                        'message' => $e->getMessage(),
                    ]
                );


                /*
                |--------------------------------------------------------------------------
                | 9. RÉPONSE AJAX EN CAS D'ÉCHEC
                |--------------------------------------------------------------------------
                */

                if ($request->expectsJson() || $request->ajax()) {

                    return response()->json([

                        'success' => false,

                        'changed' => false,

                        'message' => $e->getMessage(),

                    ], 422);
                }


                /*
                |--------------------------------------------------------------------------
                | 10. RÉPONSE CLASSIQUE EN CAS D'ÉCHEC
                |--------------------------------------------------------------------------
                */

                toast($e->getMessage(), 'error');

                return back();
            }
        }



        public function indexCommunaute()
        {
            $user = Auth::user();

            if (!$user || $user->supprimer) {
                abort(403, 'Accès non autorisé.');
            }

            /*
            |--------------------------------------------------------------------------
            | PROFIL CONNECTÉ
            |--------------------------------------------------------------------------
            */

            $profilConnecte = $user->profil;

            if (!$profilConnecte) {
                abort(403, 'Aucun profil associé à cet utilisateur.');
            }

            if (!$profilConnecte->is_active || $profilConnecte->supprimer) {
                abort(403, 'Votre profil est désactivé.');
            }

            /*
            |--------------------------------------------------------------------------
            | DONNÉES DE LA VUE
            |--------------------------------------------------------------------------
            */

            $data = [];

            $data['user'] = $user;
            $data['profilConnecte'] = $profilConnecte;
            $data['groupIcons'] = $this->obtenirIconesGroupe();

            /*
            |--------------------------------------------------------------------------
            | PÉRIODICITÉS ACTIVES
            |--------------------------------------------------------------------------
            */

            $data['periodicites'] = Periodicite::where('active', true)
                ->where('supprimer', 0)
                ->orderBy('nom')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | UTILISATEURS POUVANT ÊTRE CRÉATEURS
            |--------------------------------------------------------------------------
            */

            $data['userCreateur'] = User::where('supprimer', 0)
                ->whereHas('profil', function ($query) {
                    $query->where('code', '!=', 'SIMPLE-UTILISATEUR')
                        ->where('is_active', 1)
                        ->where('supprimer', 0);
                })
                ->with('profil')
                ->orderBy('name')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | MODES DE DISTRIBUTION
            |--------------------------------------------------------------------------
            */

            $data['modesDistribution'] = Parametre::where('type_parametre_id', 4)
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | MODES DE VALIDATION DES MEMBRES
            |--------------------------------------------------------------------------
            */

            $data['validationsMembre'] = Parametre::where('type_parametre_id', 5)
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | VISIBILITÉS DES GROUPES
            |--------------------------------------------------------------------------
            */

            $data['visibilites'] = Parametre::where('type_parametre_id', 6)
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | STATUTS DES GROUPES
            |--------------------------------------------------------------------------
            */

            $data['statutsGroupe'] = Parametre::where('type_parametre_id', 7)
                ->where('supprimer', 0)
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | AFFICHAGE
            |--------------------------------------------------------------------------
            */

            return view(
                'dependances.templates.admins.gestions.communautes.groupes.groupe',
                $data
            );
        }


        public function rechercherMembres(Request $request)
        {
            $user = Auth::user();

            if (!$user || $user->supprimer) {
                return response()->json([
                    'message' => 'Accès non autorisé.',
                ], 403);
            }

            /*
            |--------------------------------------------------------------------------
            | VÉRIFICATION DU PROFIL CONNECTÉ
            |--------------------------------------------------------------------------
            */

            $profilConnecte = $user->profil;

            if (
                !$profilConnecte ||
                !$profilConnecte->is_active ||
                $profilConnecte->supprimer
            ) {
                return response()->json([
                    'message' => 'Votre profil est désactivé.',
                ], 403);
            }

            /*
            |--------------------------------------------------------------------------
            | TERME DE RECHERCHE
            |--------------------------------------------------------------------------
            */

            $recherche = trim((string) $request->query('q', ''));

            if (mb_strlen($recherche) < 2) {
                return response()->json([
                    'data' => [],
                    'message' => 'Saisissez au moins deux caractères.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | NORMALISATION DU NUMÉRO
            |--------------------------------------------------------------------------
            */

            // Conserve uniquement les chiffres du terme recherché.
            $telephoneRecherche = preg_replace('/\D+/', '', $recherche);

            /*
            |--------------------------------------------------------------------------
            | PROFILS AUTORISÉS
            |--------------------------------------------------------------------------
            */

            $profilsInvitables = GroupeUtilisateurService::profilsInvitablesPour(
                $profilConnecte->code
            );

            if (empty($profilsInvitables)) {
                return response()->json([
                    'data' => [],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | RECHERCHE DES UTILISATEURS
            |--------------------------------------------------------------------------
            */

            $membres = User::query()

                ->where('supprimer', 0)

                ->where('id', '!=', $user->id)

                ->whereHas('profil', function ($query) use ($profilsInvitables) {
                    $query->whereIn('code', $profilsInvitables)
                        ->where('is_active', 1)
                        ->where('supprimer', 0);
                })

                ->where(function ($query) use ($recherche, $telephoneRecherche) {

                    // Recherche par prénom et nom.
                    $query->where('prenom', 'LIKE', '%' . $recherche . '%')
                        ->orWhere('name', 'LIKE', '%' . $recherche . '%');

                    // Recherche par téléphone si la saisie contient des chiffres.
                    if (strlen($telephoneRecherche) >= 2) {

                        $query->orWhereRaw(
                            "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(telephone, ' ', ''), '+', ''), '-', ''), '(', ''), ')', '') LIKE ?",
                            ['%' . $telephoneRecherche . '%']
                        );
                    }
                })

                ->with('profil:id,code')

                ->orderBy('prenom')
                ->orderBy('name')

                ->limit(15)

                ->get([
                    'id',
                    'prenom',
                    'name',
                    'photo',
                    'telephone',
                ]);

            /*
            |--------------------------------------------------------------------------
            | FORMATAGE DE LA RÉPONSE AJAX
            |--------------------------------------------------------------------------
            */

            return response()->json([
                'data' => $membres->map(function ($membre) {
                    return [
                        'id' => $membre->id,
                        'prenom' => $membre->prenom,
                        'name' => $membre->name,
                        'nom_complet' => trim(
                            $membre->prenom . ' ' . $membre->name
                        ),
                        'photo' => $membre->photo,
                        'profil' => $membre->profil->code ?? null,
                        'telephone' => $membre->telephone,
                    ];
                })->values(),
            ]);
        }




public function storeUtilisateur(Request $request)
{
    try {

        /*
        |--------------------------------------------------------------------------
        | 1. VALIDATION DES DONNÉES
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | INFORMATIONS DU GROUPE
            |--------------------------------------------------------------------------
            */

            'nom' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'icone' => [
                'nullable',
                'string',
                'max:100',
            ],

            'montant_cotisation' => [
                'required',
                'numeric',
                'min:0',
            ],

            'penalite_pourcentage' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'fonds_assurance_pourcentage' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'delai_grace_heures' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'nombre_participants_max' => [
                'required',
                'integer',
                'min:1',
            ],

            /*
            |--------------------------------------------------------------------------
            | PÉRIODICITÉ
            |--------------------------------------------------------------------------
            */

            'periodicite_id' => [
                'required',
                'integer',
                \Illuminate\Validation\Rule::exists('periodicites', 'id')
                    ->where('active', 1)
                    ->where('supprimer', 0),
            ],

            /*
            |--------------------------------------------------------------------------
            | DATES
            |--------------------------------------------------------------------------
            */

            'date_debut' => [
                'required',
                'date',
            ],

            'date_fin_estimee' => [
                'nullable',
                'date',
                'after_or_equal:date_debut',
            ],

            /*
            |--------------------------------------------------------------------------
            | PARAMÈTRES DU GROUPE
            |--------------------------------------------------------------------------
            */

            'mode_distribution_id' => [
                'required',
                'integer',
                \Illuminate\Validation\Rule::exists('parametres', 'id')
                    ->where('type_parametre_id', 4)
                    ->where('supprimer', 0)
                    ->where('is_active', 1),
            ],

            'validation_membre_id' => [
                'required',
                'integer',
                \Illuminate\Validation\Rule::exists('parametres', 'id')
                    ->where('type_parametre_id', 5)
                    ->where('supprimer', 0)
                    ->where('is_active', 1),
            ],

            'visibilite_id' => [
                'required',
                'integer',
                \Illuminate\Validation\Rule::exists('parametres', 'id')
                    ->where('type_parametre_id', 6)
                    ->where('supprimer', 0)
                    ->where('is_active', 1),
            ],

            /*
            |--------------------------------------------------------------------------
            | PARTICIPANTS POSSÉDANT UN COMPTE
            |--------------------------------------------------------------------------
            */

            'membres_invites' => [
                'nullable',
                'array',
            ],

            'membres_invites.*' => [
                'required',
                'integer',
                'distinct',
                \Illuminate\Validation\Rule::exists('users', 'id')
                    ->where('supprimer', 0),
            ],

            /*
            |--------------------------------------------------------------------------
            | INVITATIONS EXTERNES
            |--------------------------------------------------------------------------
            */

            'telephones_invitation' => [
                'nullable',
                'array',
            ],

            'telephones_invitation.*' => [
                'required',
                'string',
                'regex:/^\+[1-9]\d{7,14}$/',
                'distinct',
            ],

            /*
            |--------------------------------------------------------------------------
            | CANAL D'INVITATION
            |--------------------------------------------------------------------------
            */

            'canal_invitation' => [
                'required',
                'in:AUTOMATIQUE',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. CRÉATION DU GROUPE
        |--------------------------------------------------------------------------
        */

        $groupe = GroupeUtilisateurService::store($data);

        /*
        |--------------------------------------------------------------------------
        | 3. NOTIFICATION DE SUCCÈS
        |--------------------------------------------------------------------------
        */

        toast(
            'Groupe créé avec succès.',
            'success'
        );

        return back();

    } catch (\Illuminate\Validation\ValidationException $e) {

        /*
        |--------------------------------------------------------------------------
        | 4. ERREURS DE VALIDATION
        |--------------------------------------------------------------------------
        */

        $message = collect($e->errors())->flatten()->first();

        toast(
            $message ?? 'Veuillez vérifier les informations saisies.',
            'error'
        );

        return back()
            ->withErrors($e->errors())
            ->withInput();

    } catch (\Throwable $e) {

        /*
        |--------------------------------------------------------------------------
        | 5. RÉCUPÉRATION DE L'ERREUR D'ORIGINE
        |--------------------------------------------------------------------------
        */

        $exceptionOrigine = $e;

        while ($exceptionOrigine->getPrevious()) {
            $exceptionOrigine = $exceptionOrigine->getPrevious();
        }

        /*
        |--------------------------------------------------------------------------
        | 6. JOURNALISATION
        |--------------------------------------------------------------------------
        */

        \Illuminate\Support\Facades\Log::error(
            'ERREUR CRÉATION GROUPE COMMUNAUTAIRE',
            [
                'message' => $e->getMessage(),

                'exception' => get_class($e),

                'message_origine' => $exceptionOrigine->getMessage(),

                'exception_origine' => get_class($exceptionOrigine),

                'fichier_origine' => $exceptionOrigine->getFile(),

                'ligne_origine' => $exceptionOrigine->getLine(),

                'trace' => $exceptionOrigine->getTraceAsString(),

                'user_id' => \Illuminate\Support\Facades\Auth::id(),
            ]
        );

        toast(
            'Une erreur est survenue lors de la création du groupe. Consultez les journaux pour plus de détails.',
            'error'
        );

        return back()->withInput();
    }
}




        /**
         * |--------------------------------------------------------------------------
         * | MODIFICATION UTILISATEUR
         * |--------------------------------------------------------------------------
         */
        public function updateUtilisateur(Request $request)
        {
            $data = $request->validate([

                'id' =>
                    'required|exists:groupes,id',

                'nom' =>
                    'required|string|max:255',

                'description' =>
                    'nullable|string',

                // IDENTITÉ VISUELLE
                'icone' =>
                    'nullable|string|max:100',

                'montant_cotisation' =>
                    'required|numeric|min:0',

                'penalite_pourcentage' =>
                    'nullable|numeric|min:0',

                'fonds_assurance_pourcentage' =>
                    'nullable|numeric|min:0',

                'delai_grace_heures' =>
                    'nullable|integer|min:0',

                'nombre_participants_max' =>
                    'required|integer|min:1',

                'periodicite_id' =>
                    'required|exists:periodicites,id',

                'date_debut' =>
                    'required|date',

                'date_fin_estimee' =>
                    'nullable|date|after_or_equal:date_debut',

                'mode_distribution_id' =>
                    'required|exists:parametres,id',

                'validation_membre_id' =>
                    'required|exists:parametres,id',

                'visibilite_id' =>
                    'required|exists:parametres,id',
            ]);

            try {

                GroupeUtilisateurService::update($data);

                toast(
                    'Groupe modifié avec succès',
                    'success'
                );

            } catch (Exception $e) {

                toast(
                    $e->getMessage(),
                    'error'
                );
            }

            return back();
        }
    // COTE UTILISATEUR N
}

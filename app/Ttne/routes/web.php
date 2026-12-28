<?php

use App\Http\Controllers\CorbeilleController;
use App\Http\Controllers\GroupeController;
use App\Http\Controllers\HabilitationController;
use App\Http\Controllers\NotificationUtilisateurController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\PeriodiciteController;
use App\Http\Controllers\PieceController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RoleGroupeController;
use App\Http\Controllers\GroupeInvitationController;
use App\Http\Controllers\TypeParametreController;
use App\Http\Controllers\UserController;
use App\Models\Historique;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
// Route::get('/test-historique', function () {
//     Historique::create([
//         'user_id' => 1, // assure-toi que l'utilisateur existe
//         'action' => 'Test',
//     ]);

//     return "OK";h
// });
// LES REDIRECTIONS DEBUT
Route::get('/dashboard', 'App\Http\Controllers\RouteController@lesdirections')->name('redirects');
Route::get('Admin/Home','App\Http\Controllers\RouteController@AdminHome')->name('AdminHome');
Route::get('Admin/Communaute/Groupe','App\Http\Controllers\GroupeController@IndexCommunaute')->name('AdminCommunaute');
Route::get('Admin/Communaute/Profil/Utilisateur','App\Http\Controllers\GroupeController@IndexProfilUtilisateur')->name('AdminProfilUtilisateur');
//TYPE DE PARAMETRE DEBUT
                // CHEMIN DES PAGES DEBUT
                Route::get('Admin/Parametrages/Type-Parametre', [TypeParametreController::class, 'index'])->name('ADM-TP-type');
                Route::get('Admin/Corebeille/Type-Parametre', [TypeParametreController::class, 'indexCorbeille'])->name('ADM-TPC-tp');
                //CHEMIN DES PAGE FIN
            //AUTRES FUNCTION DEBUT
                Route::post('/select/corbeille/typeparametre',[TypeParametreController::class, 'corbeilleSelection']);
                Route::post('/Admin/Parametrages/Type-Parametre/Statut', [TypeParametreController::class, 'StatutTp'])->name('StatutTp');

                // Route::get('Admin/Corebeille/Type-Parametre/Tout-Destroy', [TypeParametreController::class, 'destroyTous'])->name('D-All-AD-TPP');
                Route::post('Admin/Corebeille/Type-Parametre/Tout-Soft', [TypeParametreController::class, 'corbeilleAll'])->name('C-All-TPP-TP');
                Route::get('Admin/Corebeille/Type-Parametre/Tout-Refresh', [TypeParametreController::class, 'recupTousCorbeille'])->name('R-All-AD-TPP');
            //AUTRES FUNCTION FIN
            //FONCTIONS DEBUT
                Route::post('AjouterTypeParametre', [TypeParametreController::class, 'store'])->name('AjouterTypeParametre');
                Route::post('ModifierTypeParametre', [TypeParametreController::class, 'update'])->name('ModifierTypeParametre');
                Route::post('CorbeilleTypeParametre', [TypeParametreController::class, 'corbeille'])->name('CorbeilleTypeParametre');
                Route::post('SupprimerTypeParametre', [TypeParametreController::class, 'destroy'])->name('SupprimerTypeParametre');
                Route::post('RecupTypeParametre', [TypeParametreController::class, 'recupUnCorbeille'])->name('RecupTypeParametre');
            // FONCTION FIN
        //TYPE DE PARAMETRE FIN
        //PARAMETRE DEBUT
                // CHEMIN DES PAGES DEBUT
                Route::get('Admin/Parametrages/Parametre', [ParametreController::class, 'index'])->name('ADM-P-par');
                //CHEMIN DES PAGE FIN
            //AUTRES FUNCTION DEBUT
                // Route::post('/Admin/Parametrages/Parametre/Statut', [ParametreController::class, 'StatutTp'])->name('StatutTp');

                Route::get('Admin/Corebeille/Parametre/Tout-Destroy', [ParametreController::class, 'destroyTous'])->name('D-All-AD-PAR');
                Route::post('Admin/Corebeille/Parametre/Tout-Soft', [ParametreController::class, 'corbeilleAll'])->name('C-All-PARAM-P');
            //AUTRES FUNCTION FIN
            //FONCTIONS DEBUT
                Route::post('AjouterParametre', [ParametreController::class, 'store'])->name('AjouterParametre');
                Route::post('ModifierParametre', [ParametreController::class, 'update'])->name('ModifierParametre');
                Route::post('CorbeilleParametre', [ParametreController::class, 'corbeille'])->name('CorbeilleParametre');
                Route::post('/select/corbeille/parametre',[ParametreController::class, 'corbeilleSelection']);



            // FONCTION FIN
        //PARAMETRE FIN
        //PERIODICITE DEBUT
                // CHEMIN DES PAGES DEBUT
                Route::get('Admin/Delicatesses/Periodicite', [PeriodiciteController::class, 'index'])->name('ADM-P-perio');
                //CHEMIN DES PAGE FIN
            //AUTRES FUNCTION DEBUT
                // Route::post('/Admin/Parametrages/Parametre/Statut', [ParametreController::class, 'StatutTp'])->name('StatutTp');

                Route::get('Admin/Corebeille/Periodicite/Tout-Destroy', [PeriodiciteController::class, 'destroyTous'])->name('D-All-AD-PERIO');
                Route::post('Admin/Corebeille/Periodicite/Tout-Soft', [PeriodiciteController::class, 'corbeilleAll'])->name('C-All-PARAM-PERIO');
            //AUTRES FUNCTION FIN
            //FONCTIONS DEBUT
                Route::post('AjouterPeriodicite', [PeriodiciteController::class, 'store'])->name('AjouterPeriodicite');
                Route::post('ModifierPeriodicite', [PeriodiciteController::class, 'update'])->name('ModifierPeriodicite');
                Route::post('CorbeillePeriodicite', [PeriodiciteController::class, 'corbeille'])->name('CorbeillePeriodicite');
                Route::post('/select/corbeille/periodicite',[PeriodiciteController::class, 'corbeilleSelection']);

            // FONCTION FIN
        //PERIODICITE FIN
        //ROLE DE GROUPE DEBUT
                // CHEMIN DES PAGES DEBUT
                Route::get('Admin/Delicatesses/RoleGroupe', [RoleGroupeController::class, 'index'])->name('ADM-PRO-pro');
                //CHEMIN DES PAGE FIN
            //AUTRES FUNCTION DEBUT
                // Route::post('/Admin/Parametrages/Parametre/Statut', [ParametreController::class, 'StatutTp'])->name('StatutTp');
                // Route::patch('profils/switch-validateur',[ProfilController::class, 'switchValidateur'])->name('profils.switchValidateur');

                Route::get('Admin/Corebeille/RoleGroupe/Tout-Destroy', [RoleGroupeController::class, 'destroyTous'])->name('D-All-AD-RGP');
                Route::post('Admin/Corebeille/RoleGroupe/Tout-Soft', [RoleGroupeController::class, 'corbeilleAll'])->name('C-All-AD-RGP');
            //AUTRES FUNCTION FIN
            //FONCTIONS DEBUT
                Route::post('AjouterRoleGroupe', [RoleGroupeController::class, 'store'])->name('AjouterRoleGroupe');
                Route::post('ModifierRoleGroupe', [RoleGroupeController::class, 'update'])->name('ModifierRoleGroupe');
                Route::post('CorbeilleRoleGroupe', [RoleGroupeController::class, 'corbeille'])->name('CorbeilleRoleGroupe');
                Route::post('/select/corbeille/role_groupes',[RoleGroupeController::class, 'corbeilleSelection']);
            // FONCTION FIN
        //ROLE DE GROUPE FIN
        //GROUPE DEBUT
                // CHEMIN DES PAGES DEBUT
                Route::get('Admin/Delicatesse/Groupe', [GroupeController::class, 'index'])->name('ADM-G-groupe');
                //CHEMIN DES PAGE FIN
            //AUTRES FUNCTION DEBUT
                // Route::post('/Admin/Parametrages/Parametre/Statut', [ParametreController::class, 'StatutTp'])->name('StatutTp');

                Route::get('Admin/Corebeille/Groupe/Tout-Destroy', [GroupeController::class, 'destroyTous'])->name('D-All-AD-GROUPE');
                Route::post('Admin/Corebeille/Groupe/Tout-Soft', [GroupeController::class, 'corbeilleAll'])->name('C-All-AD-GROUPE');

                // ==========================================================
                // COMMUNAUTÉ — RECHERCHE AJAX DES PARTICIPANTS
                // ==========================================================

                Route::get(
                    'Admin/Communaute/RechercheMembres',
                    [GroupeController::class, 'rechercherMembres']
                )->name('RechercheMembresCommunaute');
            //AUTRES FUNCTION FIN
            //FONCTIONS DEBUT
                Route::post('AjouterGroupe', [GroupeController::class, 'store'])->name('AjouterGroupe');
                Route::post('AjouterGroupeUtilisateur', [GroupeController::class, 'storeUtilisateur'])->name('AjouterGroupeUtilisateur');
                Route::post('ModifierGroupe', [GroupeController::class, 'update'])->name('ModifierGroupe');
                Route::post('CorbeillePeriodicite', [GroupeController::class, 'corbeille'])->name('CorbeilleGroupe');
                Route::post('/select/corbeille/groupes',[GroupeController::class, 'corbeilleSelection']);

            // FONCTION FIN
        //GROUPE FIN
        //PROFIL DEBUT
                // CHEMIN DES PAGES DEBUT
                Route::get('Admin/Access/Profil', [ProfilController::class, 'index'])->name('ADM-PRO-pro');
                //CHEMIN DES PAGE FIN
            //AUTRES FUNCTION DEBUT
                // Route::post('/Admin/Parametrages/Parametre/Statut', [ParametreController::class, 'StatutTp'])->name('StatutTp');
                Route::patch('profils/switch-validateur',[ProfilController::class, 'switchValidateur'])->name('profils.switchValidateur');

                Route::get('Admin/Corebeille/Profil/Tout-Destroy', [ProfilController::class, 'destroyTous'])->name('D-All-AD-PRO');
                Route::post('Admin/Corebeille/Profil/Tout-Soft', [ProfilController::class, 'corbeilleAll'])->name('C-All-PRO-PRO');
            //AUTRES FUNCTION FIN
            //FONCTIONS DEBUT
                Route::post('AjouterProfil', [ProfilController::class, 'store'])->name('AjouterProfil');
                Route::post('ModifierProfil', [ProfilController::class, 'update'])->name('ModifierProfil');
                Route::post('CorbeilleProfil', [ProfilController::class, 'corbeille'])->name('CorbeilleProfil');
                Route::post('/select/corbeille/profil',[ProfilController::class, 'corbeilleSelection']);
            // FONCTION FIN
        //PROFIL FIN
        //HABILITATION DEBUT
                // CHEMIN DES PAGES DEBUT
                Route::get('Admin/Access/Habilitation', [HabilitationController::class, 'index'])->name('ADM-HBL-hbl');
                //CHEMIN DES PAGE FIN
            //AUTRES FUNCTION DEBUT
                // Route::post('/Admin/Parametrages/Parametre/Statut', [ParametreController::class, 'StatutTp'])->name('StatutTp');

                Route::get('Admin/Corebeille/Habilitation/Tout-Destroy', [HabilitationController::class, 'destroyTous'])->name('D-All-AD-PRO');
                Route::post('Admin/Corebeille/Habilitation/Tout-Soft', [HabilitationController::class, 'corbeilleAll'])->name('C-All-HAB-H');
            //AUTRES FUNCTION FIN
            //FONCTIONS DEBUT
                Route::post('AjouterHabilitation', [HabilitationController::class, 'store'])->name('AjouterHabilitation');
                Route::post('ModifierHabilitation', [HabilitationController::class, 'update'])->name('ModifierHabilitation');
                Route::post('CorbeilleHabilitation', [HabilitationController::class, 'corbeille'])->name('CorbeilleHabilitation');
                Route::post('/select/corbeille/habilitations',[HabilitationController::class, 'corbeilleSelection']);
            // FONCTION FIN
        //HABILITATION FIN
        //USER DEBUT
                // CHEMIN DES PAGES DEBUT
                Route::get('Admin/Users/Personnel', [UserController::class, 'index'])->name('ADM-USER-pers');
                Route::get('Admin/Users/Membre', [UserController::class, 'indexmembre'])->name('ADM-USER-membre');
                Route::get('Admin/Users/Demande', [UserController::class, 'indexdemande'])->name('ADM-USER-demande');
                Route::get('Admin/Users/Rejete', [UserController::class, 'indexdemandeRejete'])->name('ADM-USER-rejeter');
                //CHEMIN DES PAGE FIN
            //AUTRES FUNCTION DEBUT
                // Route::post('/Admin/Parametrages/Parametre/Statut', [ParametreController::class, 'StatutTp'])->name('StatutTp');

                // Route::get('Admin/Corebeille/Personnels/Tout-Destroy', [UserController::class, 'destroyTous'])->name('D-All-AD-PRO');
                Route::post('Admin/Corebeille/Personnel/Tout-Soft', [UserController::class, 'corbeilleAll'])->name('C-All-PERS-pers');
                Route::post('Admin/Corebeille/Membre/Tout-Soft', [UserController::class, 'corbeilleMembreAll'])->name('C-All-MEMB-memb');
                Route::post('Admin/Corebeille/Demande/Tout-Soft', [UserController::class, 'corbeilleDemandeAll'])->name('C-All-DEMAN-deman');
                Route::post('Admin/Corebeille/Rejeter/Tout-Soft', [UserController::class, 'corbeilleDemandeRejeteeAll'])->name('C-All-REJE-reje');
                Route::post('Admin/Users/Demandes/Valider', [UserController::class, 'validerdemande'])->name('ValiderDemandeUser');
                Route::post('Admin/Users/Demandes/Refuser',[UserController::class, 'refuserdemande'])->name('RefuserDemandeUser');
                Route::post('Admin/Users/Demandes/Rejet/Restaurer',[UserController::class, 'restaurerdemande'])->name('RestaurerDemandeUser');
                Route::post('Admin/Users/Demandes/Rejet/Restaurer-Et-Valider',[UserController::class, 'restaureretvaliderdemande'])->name('RestaurerEtValiderDemandeUser');
            //AUTRES FUNCTION FIN
            //FONCTIONS DEBUT
                Route::post('AjouterUser', [UserController::class, 'store'])->name('AjouterUser');
                Route::post('AjouterMembre', [UserController::class, 'storemembre'])->name('AjouterMembre');
                Route::post('AjouterDemande', [UserController::class, 'storedemande'])->name('AjouterDemande');
                Route::post('ModifierUser', [UserController::class, 'update'])->name('ModifierUser');
                Route::post('ModifierMembre', [UserController::class, 'updatemembre'])->name('ModifierMembre');
                Route::post('ModifierDemande', [UserController::class, 'updatedemande'])->name('ModifierDemande');
                Route::post('CorbeilleUser', [UserController::class, 'corbeille'])->name('CorbeilleUser');
                Route::post('/select/corbeille/personnels',[UserController::class, 'corbeilleSelection']);
                Route::post('/select/corbeille/membres',[UserController::class, 'corbeilleSelectionMembre']);
                Route::post('/select/corbeille/demandes',[UserController::class, 'corbeilleSelectionDemande']);
                Route::post('/select/corbeille/rejets',[UserController::class, 'corbeilleSelectionDemandeRejetee']);
            // FONCTION FIN
        //USER FIN


/*
|--------------------------------------------------------------------------
| NOTIFICATIONS UTILISATEUR DEBUT
|--------------------------------------------------------------------------
*/

// CHEMIN DES PAGES DEBUT

Route::get(
    'Notifications/Utilisateur',
    [NotificationUtilisateurController::class, 'index']
)->name('NTF-UTIL');

// CHEMIN DES PAGES FIN


// AUTRES FONCTIONS DEBUT

// Actualiser les notifications (AJAX)
Route::get(
    'Notifications/Utilisateur/Actualiser',
    [NotificationUtilisateurController::class, 'actualiser']
)->name('NTF-UTIL-ACTUALISER');

// Marquer toutes les notifications comme lues
Route::post(
    'Notifications/Utilisateur/Tout-Lire',
    [NotificationUtilisateurController::class, 'marquerToutesCommeLues']
)->name('NTF-UTIL-TOUT-LIRE');

// AUTRES FONCTIONS FIN


// FONCTIONS DEBUT

// Marquer une notification comme lue
Route::post(
    'Notifications/Utilisateur/Lire/{notification}',
    [NotificationUtilisateurController::class, 'marquerCommeLue']
)->name('NTF-UTIL-LIRE');

// Supprimer une notification
Route::post(
    'Notifications/Utilisateur/Corbeille/{notification}',
    [NotificationUtilisateurController::class, 'destroy']
)->name('NTF-UTIL-CORBEILLE');
// Choisir ou changer le groupe favori
Route::post(
    'Groupes/Utilisateur/Favori',
    [GroupeController::class, 'choisirGroupeFavori']
)->name('GRP-UTIL-FAVORI');

// FONCTIONS FIN

        // ==========================================================
        // GROUPE — GESTION DES INVITATIONS
        // ==========================================================

        Route::post(
            'Admin/Communaute/Invitation/Accepter/{token}',
            [GroupeInvitationController::class, 'accepter']
        )->name('AccepterInvitationGroupe');

        Route::post(
            'Admin/Communaute/Invitation/Refuser/{token}',
            [GroupeInvitationController::class, 'refuser']
        )->name('RefuserInvitationGroupe');

/*
|--------------------------------------------------------------------------
| NOTIFICATIONS UTILISATEUR FIN
|--------------------------------------------------------------------------
*/





// CORBEILLE DEBUT
    // ROUTE DEBUT
        Route::get('Admin/Corbeilles/Corbeille', [CorbeilleController::class, 'index'])->name('ADM-CRB-CBL');
        Route::post('/select/supprimer/corbeille',[CorbeilleController::class, 'supprimerSelectionCorbeille'])->name('C-SEL-SUPP-CORBEILLE');
        Route::post('/select/restaurer/corbeille',[CorbeilleController::class, 'restaurerSelectionCorbeille'])->name('C-SEL-REST-CORBEILLE');
        Route::post('Restorer/Element/Corbeille',[CorbeilleController::class, 'restaurerCorbeille'])->name('RestorerCorbeille');
        Route::post('/Supprimer/Element/Corbeille',[CorbeilleController::class, 'supprimerDefinitivement'])->name('SupprimerCorbeille');
        Route::post('Admin/Corebeilles/Tout-Supprimer', [CorbeilleController::class, 'supprimerToutCorbeille'])->name('C-All-CBL-CBL');
        Route::post('Admin/Corebeilles/restaurer/Tout-Restorer', [CorbeilleController::class, 'restaurerTout'])->name('C-All-Restore-Corbeille');


    // ROUTE FIN
// CORBEILLE FIN




Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

<?php

namespace Database\Seeders;

use App\Models\CategorieNotification;
use Illuminate\Database\Seeder;

class CategorieNotificationSeeder extends Seeder
{
    /**
     * Exécuter le seeder.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | CATÉGORIES DE NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        $categories = [

            /*
            |--------------------------------------------------------------------------
            | 1. INVITATIONS
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'INVITATION',
                'nom' => 'Invitations',
                'slug' => 'invitations',
                'description' => 'Notifications relatives aux invitations à rejoindre des groupes et communautés.',
                'icone' => 'fa-user-plus',
                'couleur' => '#00D9EF',
                'ordre' => 1,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 2. GROUPES
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'GROUPE',
                'nom' => 'Groupes',
                'slug' => 'groupes',
                'description' => 'Notifications concernant la création, la gestion et la vie des groupes.',
                'icone' => 'fa-users',
                'couleur' => '#9B72FF',
                'ordre' => 2,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 3. MESSAGES
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'MESSAGE',
                'nom' => 'Messages',
                'slug' => 'messages',
                'description' => 'Notifications relatives aux nouveaux messages et aux conversations.',
                'icone' => 'fa-comments',
                'couleur' => '#00E5FF',
                'ordre' => 3,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 4. PAIEMENTS
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'PAIEMENT',
                'nom' => 'Paiements',
                'slug' => 'paiements',
                'description' => 'Notifications concernant les paiements effectués, reçus ou en attente.',
                'icone' => 'fa-credit-card',
                'couleur' => '#39D6A1',
                'ordre' => 4,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 5. COTISATIONS
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'COTISATION',
                'nom' => 'Cotisations',
                'slug' => 'cotisations',
                'description' => 'Notifications concernant les cotisations, les échéances et les validations.',
                'icone' => 'fa-money',
                'couleur' => '#39D6A1',
                'ordre' => 5,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 6. PROPOSITIONS
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'PROPOSITION',
                'nom' => 'Propositions',
                'slug' => 'propositions',
                'description' => 'Notifications relatives aux propositions, consultations et décisions des groupes.',
                'icone' => 'fa-lightbulb-o',
                'couleur' => '#FFB86B',
                'ordre' => 6,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 7. DISTRIBUTIONS
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'DISTRIBUTION',
                'nom' => 'Distributions',
                'slug' => 'distributions',
                'description' => 'Notifications concernant les tours de distribution et les bénéficiaires.',
                'icone' => 'fa-exchange',
                'couleur' => '#9B72FF',
                'ordre' => 7,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 8. DOCUMENTS
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'DOCUMENT',
                'nom' => 'Documents',
                'slug' => 'documents',
                'description' => 'Notifications relatives aux documents ajoutés, modifiés ou arrivant à expiration.',
                'icone' => 'fa-file-text-o',
                'couleur' => '#00D9EF',
                'ordre' => 8,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 9. SÉCURITÉ
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'SECURITE',
                'nom' => 'Sécurité',
                'slug' => 'securite',
                'description' => 'Notifications concernant la sécurité du compte et les opérations sensibles.',
                'icone' => 'fa-shield',
                'couleur' => '#FF6B6B',
                'ordre' => 9,
                'actif' => true,
                'supprimer' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | 10. SYSTÈME
            |--------------------------------------------------------------------------
            */

            [
                'code' => 'SYSTEME',
                'nom' => 'Système',
                'slug' => 'systeme',
                'description' => 'Notifications générales, annonces et informations provenant de TTNE.',
                'icone' => 'fa-cogs',
                'couleur' => '#848283',
                'ordre' => 10,
                'actif' => true,
                'supprimer' => false,
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | ENREGISTREMENT DES CATÉGORIES
        |--------------------------------------------------------------------------
        */

        foreach ($categories as $categorie) {

            CategorieNotification::firstOrCreate(
                [
                    'code' => $categorie['code'],
                ],
                $categorie
            );

        }
    }
}

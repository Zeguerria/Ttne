<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleGroupeSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nom' => 'Créateur',
                'code' => 'CREATEUR',
                'description' => 'Personne ayant créé le groupe et responsable de sa configuration.',
            ],
            [
                'nom' => 'Simple membre',
                'code' => 'SIMPLE_MEMBRE',
                'description' => 'Participe aux cotisations et aux activités du groupe.',
            ],
            [
                'nom' => 'Mandataire',
                'code' => 'MANDATAIRE',
                'description' => 'Représente un membre dans le cadre d’un mandat.',
            ],
            [
                'nom' => 'Trésorier',
                'code' => 'TRESORIER',
                'description' => 'Assure le suivi financier des cotisations et des opérations.',
            ],
            [
                'nom' => 'Secrétaire',
                'code' => 'SECRETAIRE',
                'description' => 'Assure le suivi administratif et les comptes rendus.',
            ],
            [
                'nom' => 'Gestionnaire',
                'code' => 'GESTIONNAIRE',
                'description' => 'Participe à la gestion quotidienne du groupe.',
            ],
            [
                'nom' => 'Contrôleur',
                'code' => 'CONTROLEUR',
                'description' => 'Contrôle les opérations et leur conformité.',
            ],
            [
                'nom' => 'Observateur',
                'code' => 'OBSERVATEUR',
                'description' => 'Dispose d’un accès en consultation aux informations du groupe.',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('role_groupes')->updateOrInsert(
                ['code' => $role['code']],
                [
                    'nom' => $role['nom'],
                    'slug' => Str::slug($role['nom']),
                    'description' => $role['description'],
                    'active' => true,
                    'supprimer' => false,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groupe_invitations', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | GROUPE CONCERNÉ
            |--------------------------------------------------------------------------
            */

            $table->foreignId('groupe_id')
                ->constrained('groupes')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | UTILISATEUR INVITÉ
            |--------------------------------------------------------------------------
            | Nullable pour permettre d'inviter une personne sans compte.
            */

            $table->foreignId('utilisateur_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | PERSONNE À INVITER
            |--------------------------------------------------------------------------
            */

            $table->string('telephone', 20)->nullable();

            /*
            |--------------------------------------------------------------------------
            | UTILISATEUR À L'ORIGINE DE L'INVITATION
            |--------------------------------------------------------------------------
            */

            $table->foreignId('invite_par')
                ->constrained('users')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | CANAL D'INVITATION
            |--------------------------------------------------------------------------
            */

            $table->enum('canal', [
                'AUTOMATIQUE',
                'SMS',
                'WHATSAPP',
            ])->default('AUTOMATIQUE');

            /*
            |--------------------------------------------------------------------------
            | STATUT DE L'INVITATION
            |--------------------------------------------------------------------------
            | Référence à la table parametres.
            */

            $table->foreignId('statut_id')
                ->constrained('parametres')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | DATES DE SUIVI
            |--------------------------------------------------------------------------
            */

            $table->timestamp('date_envoi')->nullable();

            $table->timestamp('date_reponse')->nullable();

            $table->timestamp('date_expiration')->nullable();

            /*
            |--------------------------------------------------------------------------
            | SÉCURITÉ DU LIEN D'INVITATION
            |--------------------------------------------------------------------------
            */

            $table->string('token', 100)->unique();

            /*
            |--------------------------------------------------------------------------
            | CORBEILLE
            |--------------------------------------------------------------------------
            */

            $table->boolean('supprimer')->default(false);

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | INDEX
            |--------------------------------------------------------------------------
            */

            $table->index(['groupe_id', 'statut_id']);

            $table->index(['utilisateur_id', 'statut_id']);

            $table->index('telephone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groupe_invitations');
    }
};

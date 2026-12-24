<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications_utilisateurs', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | DESTINATAIRE
            |--------------------------------------------------------------------------
            */

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | CATÉGORIE
            |--------------------------------------------------------------------------
            */

            $table->foreignId('categorie_notification_id')
                ->constrained('categorie_notifications')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | IDENTIFICATION DE L'ÉVÉNEMENT
            |--------------------------------------------------------------------------
            */

            $table->string('code', 100);

            /*
            |--------------------------------------------------------------------------
            | CONTENU
            |--------------------------------------------------------------------------
            */

            $table->string('titre', 255);
            $table->text('message');

            $table->json('donnees')->nullable();

            $table->string('lien', 500)->nullable();

            /*
            |--------------------------------------------------------------------------
            | ÉTAT DE LA NOTIFICATION
            |--------------------------------------------------------------------------
            */

            $table->timestamp('lu_le')->nullable();

            $table->boolean('supprimer')->default(false);

            /*
            |--------------------------------------------------------------------------
            | DATES
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | INDEX
            |--------------------------------------------------------------------------
            */

            $table->index(
                ['user_id', 'supprimer', 'lu_le'],
                'notifications_user_etat_index'
            );

            $table->index(
                ['categorie_notification_id', 'created_at'],
                'notifications_categorie_date_index'
            );

            $table->index('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications_utilisateurs');
    }
};

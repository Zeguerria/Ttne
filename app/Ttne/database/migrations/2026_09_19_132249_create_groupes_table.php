
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('groupes', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | INFORMATIONS DU GROUPE
            |--------------------------------------------------------------------------
            */

            $table->string('nom');
            $table->string('slug')->unique();
            $table->string('icone')->default('fa-users');
            $table->text('description')->nullable();

            /*
            |--------------------------------------------------------------------------
            | CRÉATEUR
            |--------------------------------------------------------------------------
            */

            $table->foreignId('createur_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | COTISATION
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('montant_cotisation')->default(0);
            $table->decimal('penalite_pourcentage', 5, 2)->default(0);
            $table->decimal('fonds_assurance_pourcentage', 5, 2)->default(0);
            $table->unsignedInteger('delai_grace_heures')->default(0);

            /*
            |--------------------------------------------------------------------------
            | PARTICIPANTS
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('nombre_participants_max');

            /*
            |--------------------------------------------------------------------------
            | PÉRIODICITÉ
            |--------------------------------------------------------------------------
            */

            $table->foreignId('periodicite_id')
                ->constrained('periodicites')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | DATES
            |--------------------------------------------------------------------------
            */

            $table->date('date_debut');
            $table->date('date_fin_estimee')->nullable();

            /*
            |--------------------------------------------------------------------------
            | PARAMÈTRES
            |--------------------------------------------------------------------------
            */

            $table->foreignId('mode_distribution_id')
                ->constrained('parametres')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('validation_membre_id')
                ->constrained('parametres')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('visibilite_id')
                ->constrained('parametres')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('statut_id')
                ->constrained('parametres')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | CORBEILLE
            |--------------------------------------------------------------------------
            */

            $table->boolean('supprimer')->default(false);

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | GROUPE FAVORI DE L'UTILISATEUR
        |--------------------------------------------------------------------------
        |
        | La table users existe déjà et possède groupe_favori_id.
        | On ajoute la contrainte maintenant que groupes existe.
        |
        */

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('groupe_favori_id')
                ->references('id')
                ->on('groupes')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groupes');
    }
};

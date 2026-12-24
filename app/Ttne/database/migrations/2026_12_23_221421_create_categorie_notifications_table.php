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
        Schema::create('categorie_notifications', function (Blueprint $table) {
            $table->id();
            /*
            |--------------------------------------------------------------------------
            | IDENTIFICATION
            |--------------------------------------------------------------------------
            */

            $table->string('code', 100)->unique();
            $table->string('nom', 100)->unique();
            $table->string('slug', 150)->unique();
            /*
            |--------------------------------------------------------------------------
            | PRESENTATION
            |--------------------------------------------------------------------------
            */

            $table->text('description')->nullable();

            $table->string('icone', 100)->nullable();
            $table->string('couleur', 30)->nullable();

            $table->unsignedInteger('ordre')->default(0);

            /*
            |--------------------------------------------------------------------------
            | GESTION
            |--------------------------------------------------------------------------
            */

            $table->boolean('actif')->default(true);
            $table->boolean('supprimer')->default(false);

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | INDEX
            |--------------------------------------------------------------------------
            */

            $table->index(['actif', 'supprimer']);
            $table->index('ordre');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorie_notifications');
    }
};

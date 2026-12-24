<?php

namespace App\Services\Core;

use App\Models\CategorieNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class CategorieNotificationService
{
    /*
    |--------------------------------------------------------------------------
    | MODÈLE
    |--------------------------------------------------------------------------
    */

    protected CategorieNotification $categorieNotification;

    public function __construct(CategorieNotification $categorieNotification)
    {
        $this->categorieNotification = $categorieNotification;
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE DES CATÉGORIES
    |--------------------------------------------------------------------------
    */

    /**
     * Récupérer toutes les catégories non supprimées.
     */
    public function lister(): Collection
    {
        return $this->categorieNotification
            ->newQuery()
            ->nonSupprimees()
            ->withCount('notifications')
            ->orderBy('ordre')
            ->orderBy('nom')
            ->get();
    }

    /**
     * Récupérer uniquement les catégories actives.
     */
    public function listerActives(): Collection
    {
        return $this->categorieNotification
            ->newQuery()
            ->actives()
            ->orderBy('ordre')
            ->orderBy('nom')
            ->get();
    }

    /**
     * Récupérer les catégories avec leurs notifications.
     */
    public function listerAvecNotifications(): Collection
    {
        return $this->categorieNotification
            ->newQuery()
            ->nonSupprimees()
            ->with('notifications')
            ->withCount('notifications')
            ->orderBy('ordre')
            ->get();
    }

    /**
     * Récupérer les catégories supprimées logiquement.
     */
    public function listerSupprimees(): Collection
    {
        return $this->categorieNotification
            ->newQuery()
            ->supprimees()
            ->orderBy('nom')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | RECHERCHE
    |--------------------------------------------------------------------------
    */

    /**
     * Trouver une catégorie par son identifiant.
     */
    public function trouverParId(int $id): CategorieNotification
    {
        return $this->categorieNotification
            ->newQuery()
            ->nonSupprimees()
            ->withCount('notifications')
            ->findOrFail($id);
    }

    /**
     * Trouver une catégorie par son code.
     */
    public function trouverParCode(string $code): ?CategorieNotification
    {
        return $this->categorieNotification
            ->newQuery()
            ->nonSupprimees()
            ->where('code', Str::upper(trim($code)))
            ->first();
    }

    /**
     * Trouver une catégorie par son slug.
     */
    public function trouverParSlug(string $slug): ?CategorieNotification
    {
        return $this->categorieNotification
            ->newQuery()
            ->nonSupprimees()
            ->where('slug', $slug)
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | CRÉATION
    |--------------------------------------------------------------------------
    */

    /**
     * Créer une nouvelle catégorie.
     */
    public function creer(array $data): CategorieNotification
    {
        return DB::transaction(function () use ($data) {

            if (empty($data['code']) || empty($data['nom'])) {
                throw new InvalidArgumentException(
                    'Le code et le nom de la catégorie sont obligatoires.'
                );
            }

            $code = Str::upper(trim($data['code']));

            $nom = trim($data['nom']);

            $slug = $this->genererSlugUnique(
                $data['slug'] ?? $nom
            );

            $categorie = $this->categorieNotification->newQuery()->create([

                'code' => $code,

                'nom' => $nom,

                'slug' => $slug,

                'description' => $data['description'] ?? null,

                'icone' => $data['icone'] ?? null,

                'couleur' => $data['couleur'] ?? null,

                'ordre' => $data['ordre'] ?? 0,

                'actif' => $data['actif'] ?? true,

                'supprimer' => false,

            ]);

            return $categorie->fresh();

        });
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFICATION
    |--------------------------------------------------------------------------
    */

    /**
     * Modifier une catégorie existante.
     *
     * Le code technique reste stable après la création.
     */
    public function modifier(int $id, array $data): CategorieNotification
    {
        return DB::transaction(function () use ($id, $data) {

            $categorie = $this->categorieNotification
                ->newQuery()
                ->nonSupprimees()
                ->lockForUpdate()
                ->findOrFail($id);

            if (isset($data['nom'])) {
                $data['nom'] = trim($data['nom']);
            }

            if (isset($data['slug']) || isset($data['nom'])) {

                $slugSource = $data['slug'] ?? $data['nom'];

                $data['slug'] = $this->genererSlugUnique(
                    $slugSource,
                    $categorie->id
                );
            }

            /*
            |--------------------------------------------------------------------------
            | PROTECTION DU CODE TECHNIQUE
            |--------------------------------------------------------------------------
            */

            unset($data['code']);

            $champsAutorises = [
                'nom',
                'slug',
                'description',
                'icone',
                'couleur',
                'ordre',
                'actif',
            ];

            $categorie->fill(
                array_intersect_key(
                    $data,
                    array_flip($champsAutorises)
                )
            );

            $categorie->save();

            return $categorie->fresh();

        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVATION / DÉSACTIVATION
    |--------------------------------------------------------------------------
    */

    /**
     * Activer une catégorie.
     */
    public function activer(int $id): CategorieNotification
    {
        return $this->changerEtat($id, true);
    }

    /**
     * Désactiver une catégorie.
     */
    public function desactiver(int $id): CategorieNotification
    {
        return $this->changerEtat($id, false);
    }

    /**
     * Modifier l'état d'une catégorie.
     */
    public function changerEtat(
        int $id,
        bool $actif
    ): CategorieNotification {

        return DB::transaction(function () use ($id, $actif) {

            $categorie = $this->categorieNotification
                ->newQuery()
                ->nonSupprimees()
                ->lockForUpdate()
                ->findOrFail($id);

            $categorie->actif = $actif;

            $categorie->save();

            return $categorie->fresh();

        });
    }

    /**
     * Inverser l'état actuel d'une catégorie.
     */
    public function basculerEtat(int $id): CategorieNotification
    {
        return DB::transaction(function () use ($id) {

            $categorie = $this->categorieNotification
                ->newQuery()
                ->nonSupprimees()
                ->lockForUpdate()
                ->findOrFail($id);

            $categorie->actif = !$categorie->actif;

            $categorie->save();

            return $categorie->fresh();

        });
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRESSION LOGIQUE
    |--------------------------------------------------------------------------
    */

    /**
     * Supprimer logiquement une catégorie.
     */
    public function supprimer(int $id): CategorieNotification
    {
        return DB::transaction(function () use ($id) {

            $categorie = $this->categorieNotification
                ->newQuery()
                ->nonSupprimees()
                ->lockForUpdate()
                ->findOrFail($id);

            /*
            |--------------------------------------------------------------------------
            | UNE CATÉGORIE UTILISÉE N'EST JAMAIS SUPPRIMÉE PHYSIQUEMENT
            |--------------------------------------------------------------------------
            */

            $categorie->supprimer = true;

            $categorie->actif = false;

            $categorie->save();

            return $categorie->fresh();

        });
    }

    /*
    |--------------------------------------------------------------------------
    | RESTAURATION
    |--------------------------------------------------------------------------
    */

    /**
     * Restaurer une catégorie supprimée logiquement.
     */
    public function restaurer(int $id): CategorieNotification
    {
        return DB::transaction(function () use ($id) {

            $categorie = $this->categorieNotification
                ->newQuery()
                ->supprimees()
                ->lockForUpdate()
                ->findOrFail($id);

            $categorie->supprimer = false;

            $categorie->actif = true;

            $categorie->save();

            return $categorie->fresh();

        });
    }

    /*
    |--------------------------------------------------------------------------
    | GÉNÉRATION DU SLUG
    |--------------------------------------------------------------------------
    */

    /**
     * Générer un slug unique.
     */
    protected function genererSlugUnique(
        string $valeur,
        ?int $id = null
    ): string {

        $slugBase = Str::slug($valeur);

        if ($slugBase === '') {
            throw new InvalidArgumentException(
                'Impossible de générer un slug à partir de cette valeur.'
            );
        }

        $slug = $slugBase;

        $compteur = 1;

        while (
            $this->categorieNotification
                ->newQuery()
                ->where('slug', $slug)
                ->when($id, function ($query) use ($id) {
                    $query->where('id', '!=', $id);
                })
                ->exists()
        ) {

            $slug = $slugBase . '-' . $compteur;

            $compteur++;
        }

        return $slug;
    }
}

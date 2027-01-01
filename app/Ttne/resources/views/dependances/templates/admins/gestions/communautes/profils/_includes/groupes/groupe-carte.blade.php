
@php
    /*
    |--------------------------------------------------------------------------
    | DONNÉES DU GROUPE
    |--------------------------------------------------------------------------
    */

    $statutCode = $groupe->statut->code ?? null;

    $participation = $groupe->membres
        ->firstWhere('utilisateur_id', auth()->id());

    $roleGroupe = $participation?->roleGroupe?->nom
        ?? ($groupe->createur_id == auth()->id() ? 'Créateur' : 'Membre');

    $nombreMembres = $groupe->membres_count
        ?? $groupe->nombre_membres
        ?? $groupe->membres->count();

    $periodicite = $groupe->periodicite->libelle
        ?? $groupe->periodicite->nom
        ?? 'Non définie';

    $nomStatut = $groupe->statut->libelle
        ?? 'Statut inconnu';

    /*
    |--------------------------------------------------------------------------
    | STATUTS ET FAVORI
    |--------------------------------------------------------------------------
    */

    $classeBadge = match ($statutCode) {
        'S-G-BROUILLON' => 'p-badge-warning',
        'S-G-ACTIF'     => 'p-badge-success',
        'S-G-SUSPENDU'  => 'p-badge-danger',
        'S-G-TERMINE'   => 'p-badge-secondary',
        default         => 'p-badge-secondary',
    };

    $estBrouillon = $statutCode === 'S-G-BROUILLON';

    $estActif = $statutCode === 'S-G-ACTIF';

    $estMembreActif = ($participation?->statut?->code ?? null)
        === 'S-GM-ACTIF';

    $estAccessible = $estActif && $estMembreActif;

    $estFavori = $estAccessible
        && (int) ($groupeFavoriId ?? 0) === (int) $groupe->id;
@endphp

<div
    class="p-group-card"
    data-group-card
    data-group-id="{{ $groupe->id }}"
    data-group-status="{{ $statutCode }}"
    data-is-favorite="{{ $estFavori ? '1' : '0' }}"
>

    {{-- EN-TÊTE --}}
    <div class="p-group-head">

        <div class="p-group-icon">
            <i class="fa {{ $groupe->icone ?: 'fa-users' }}"></i>
        </div>

        <div class="p-group-badges">

            <span class="p-badge {{ $classeBadge }}">
                {{ $nomStatut }}
            </span>

            {{-- INDICATEUR DU GROUPE FAVORI --}}
            @if($estFavori)
                <span
                    class="p-badge p-badge-cyan"
                    data-favorite-badge
                >
                    <i class="fa fa-star"></i>
                    Groupe favori
                </span>
            @endif

        </div>

    </div>

    {{-- INFORMATIONS DU GROUPE --}}
    <div class="p-group-body">

        <h4 class="p-group-title">
            {{ $groupe->nom }}
        </h4>

        <p class="p-group-description">
            {{ $groupe->description ?: 'Aucune description disponible.' }}
        </p>

        {{-- MÉTADONNÉES --}}
        <div class="p-group-meta">

            <div class="p-group-meta-item">
                <i class="fa fa-users"></i>

                <span>
                    {{ $nombreMembres }}
                    {{ $nombreMembres > 1 ? 'membres' : 'membre' }}
                </span>
            </div>

            <div class="p-group-meta-item">
                <i class="fa fa-refresh"></i>

                <span>{{ $periodicite }}</span>
            </div>

            <div class="p-group-meta-item">
                <i class="fa fa-user-circle"></i>

                <span>{{ $roleGroupe }}</span>
            </div>

            <div class="p-group-meta-item">
                <i class="fa fa-money"></i>

                <span>
                    {{ number_format((float) $groupe->montant_cotisation, 0, ',', ' ') }}
                    FCFA
                </span>
            </div>

        </div>

    </div>

    {{-- PIED DE CARTE --}}
    <div class="p-group-footer">

        @if($estBrouillon)

            {{-- BROUILLON : REPRISE DE CRÉATION CONSERVÉE --}}
            <button
                type="button"
                class="p-btn p-btn-sm"
                data-resume-group="{{ $groupe->id }}"
            >
                <i class="fa fa-pencil"></i>
                Reprendre la création
            </button>

        @else

            {{-- ACCÈS À L'ESPACE DU GROUPE --}}
            <button
                type="button"
                class="p-btn p-btn-primary p-btn-sm"
                data-select-group="{{ $groupe->id }}"
                @disabled(!$estAccessible)
            >
                <i class="fa fa-arrow-right"></i>

                {{ $estAccessible
                    ? 'Accéder au groupe'
                    : 'Groupe indisponible'
                }}
            </button>

            {{-- SÉLECTION DU GROUPE FAVORI --}}
            @if($estAccessible)

                <button
                    type="button"
                    class="p-btn p-btn-sm {{ $estFavori ? 'p-btn-favorite-active' : 'p-btn-favorite' }}"
                    data-favorite-group="{{ $groupe->id }}"
                    data-favorite-current="{{ $estFavori ? '1' : '0' }}"
                    aria-pressed="{{ $estFavori ? 'true' : 'false' }}"
                    @disabled($estFavori)
                >
                    <i class="fa {{ $estFavori ? 'fa-star' : 'fa-star-o' }}"></i>

                    <span data-favorite-label>
                        {{ $estFavori ? 'Groupe favori' : 'Définir comme favori' }}
                    </span>
                </button>

            @endif

        @endif

    </div>

</div>

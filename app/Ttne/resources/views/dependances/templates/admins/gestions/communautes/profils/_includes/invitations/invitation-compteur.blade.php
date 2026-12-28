
@php
    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION DU COMPTEUR
    |--------------------------------------------------------------------------
    */

    $emplacement = $emplacement ?? 'metric';

    $nombreInvitations = (int) ($nombreInvitations ?? 0);
@endphp

{{-- ==========================================================
    COMPTEUR DANS LES INDICATEURS
========================================================== --}}
@if($emplacement === 'metric')

    <div class="p-card p-metric">

        <div class="p-metric-label">
            INVITATIONS

            <span class="p-metric-icon">
                <i class="fa fa-envelope"></i>
            </span>
        </div>

        <strong id="metricInvitations">
            {{ $nombreInvitations }}
        </strong>

        <small>
            {{ $nombreInvitations > 0
                ? 'Invitation(s) en attente'
                : 'Aucune invitation en attente'
            }}
        </small>

    </div>

{{-- ==========================================================
    COMPTEUR DANS LE MENU LATÉRAL
========================================================== --}}
@elseif($emplacement === 'menu')

    <button
        type="button"
        class="p-nav"
        data-view="profile-invitations"
    >

        <i class="fa fa-envelope-open"></i>

        Mes invitations

        @if($nombreInvitations > 0)

            <span class="p-badge p-badge-orange">
                {{ $nombreInvitations }}
            </span>

        @endif

    </button>

@endif

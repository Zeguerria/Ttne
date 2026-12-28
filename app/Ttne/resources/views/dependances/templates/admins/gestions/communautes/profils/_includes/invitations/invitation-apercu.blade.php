
@php
    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION DE L'APERÇU
    |--------------------------------------------------------------------------
    */

    $emplacement = $emplacement ?? 'overview';

    $invitation = $premiereInvitation ?? null;

    $groupeInvitation = $invitation
        ? (optional($invitation->groupe)->nom ?? 'Groupe communautaire')
        : 'Groupe communautaire';

    $dateInvitation = $invitation && $invitation->date_envoi
        ? \Carbon\Carbon::parse($invitation->date_envoi)->diffForHumans()
        : 'Récemment';
@endphp

@if($invitation)

    {{-- ==========================================================
        APERÇU DANS LA VUE D'ENSEMBLE
    ========================================================== --}}
    @if($emplacement === 'overview')

        <div class="p-group-card">

            <div class="p-group-head">
                <div class="p-group-icon">
                    <i class="fa fa-envelope-open"></i>
                </div>

                <span class="p-badge p-badge-orange">
                    Invitation
                </span>
            </div>

            <h4>{{ $groupeInvitation }}</h4>

            <p>
                Vous avez reçu une invitation pour rejoindre cette communauté.
            </p>

            <div class="p-group-meta">
                <span>
                    <i class="fa fa-user"></i>
                    Invitation reçue
                </span>

                <span>
                    <i class="fa fa-clock-o"></i>
                    En attente de réponse
                </span>
            </div>

            <div class="p-group-footer">
                <small class="p-muted">Rôle : Non membre</small>

                <button
                    class="p-btn p-btn-sm"
                    type="button"
                    data-open-view="profile-invitations"
                >
                    Voir l'invitation
                    <i class="fa fa-arrow-right"></i>
                </button>
            </div>

        </div>

    {{-- ==========================================================
        APERÇU DANS L'ACTIVITÉ RÉCENTE
    ========================================================== --}}
    @elseif($emplacement === 'activite')

        <div class="p-mini-member">

            <div class="p-mini-avatar">
                <i class="fa fa-envelope"></i>
            </div>

            <div>
                <strong>
                    Nouvelle invitation reçue :
                    {{ $groupeInvitation }}
                </strong>

                <small>
                    {{ $dateInvitation }}
                </small>
            </div>

        </div>

    {{-- ==========================================================
        APERÇU DANS LES NOTIFICATIONS
    ========================================================== --}}
    @elseif($emplacement === 'notification')

        <div class="p-mini-member">

            <div class="p-mini-avatar">
                <i class="fa fa-envelope"></i>
            </div>

            <div>
                <strong>Nouvelle invitation reçue</strong>

                <small>
                    {{ $groupeInvitation }}
                    ·
                    {{ $dateInvitation }}
                </small>
            </div>

            <span class="p-badge p-badge-cyan">
                Nouveau
            </span>

        </div>

    @endif

@endif

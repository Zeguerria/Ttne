
@php
    /*
    |--------------------------------------------------------------------------
    | PREMIÈRE INVITATION
    |--------------------------------------------------------------------------
    */

    $invitation = $premiereInvitation ?? null;

    $groupeInvitation = $invitation
        ? (optional($invitation->groupe)->nom ?? 'Groupe indisponible')
        : null;
@endphp

@if($invitation)

    <div class="p-group-card">

        {{-- EN-TÊTE --}}
        <div class="p-group-head">

            <div class="p-group-icon">
                <i class="fa fa-envelope-open"></i>
            </div>

            <span class="p-badge p-badge-orange">
                Invitation reçue
            </span>

        </div>

        {{-- NOM DU GROUPE --}}
        <h4>
            {{ $groupeInvitation }}
        </h4>

        {{-- DESCRIPTION --}}
        <p>
            Ce groupe vous a envoyé une invitation.
            Vous devez l'accepter avant de devenir membre.
        </p>

        {{-- INFORMATIONS --}}
        <div class="p-group-meta">

            <span>
                <i class="fa fa-clock-o"></i>
                En attente de réponse
            </span>

        </div>

        {{-- ACTION --}}
        <div class="p-group-footer">

            <small class="p-muted">
                Pas encore membre
            </small>

            <button
                class="p-btn p-btn-sm"
                type="button"
                data-open-view="profile-invitations"
            >
                Consulter l'invitation
                <i class="fa fa-arrow-right"></i>
            </button>

        </div>

    </div>

@endif

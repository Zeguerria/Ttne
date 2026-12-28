
@php
    /*
    |--------------------------------------------------------------------------
    | DONNÉES DES INVITATIONS
    |--------------------------------------------------------------------------
    */

    $invitationsRecues = $invitationsRecues ?? collect();

    $nombreInvitations = (int) (
        $nombreInvitations ?? $invitationsRecues->count()
    );
@endphp

{{-- ==========================================================
    SECTION DES INVITATIONS REÇUES
========================================================== --}}
<section class="profile-view" id="profile-invitations">

    <div class="p-card p-panel">

        {{-- ======================================================
            EN-TÊTE
        ====================================================== --}}
        <div class="p-panel-header">

            <div>

                <div class="p-kicker">
                    INVITATIONS REÇUES
                </div>

                <h3>
                    Rejoindre une communauté
                </h3>

                <p>
                    Consultez les invitations qui vous ont été adressées
                    et choisissez librement de rejoindre ou non un groupe.
                </p>

            </div>

            <span class="p-badge p-badge-orange">
                {{ $nombreInvitations }} en attente
            </span>

        </div>

        {{-- ======================================================
            LISTE DES INVITATIONS
        ====================================================== --}}
        <div id="invitationList">

            @forelse($invitationsRecues as $invitation)

                <div class="p-group-card mb-3">

                    {{-- ==================================================
                        EN-TÊTE DE L'INVITATION
                    ================================================== --}}
                    <div class="p-group-head">

                        <div>

                            <h4>
                                {{ optional($invitation->groupe)->nom ?? 'Groupe indisponible' }}
                            </h4>

                            <p>
                                Invitation envoyée par

                                @if($invitation->invitant)

                                    {{ trim(
                                        ($invitation->invitant->prenom ?? '') . ' ' .
                                        ($invitation->invitant->name ?? '')
                                    ) }}

                                @else

                                    Utilisateur inconnu

                                @endif

                            </p>

                        </div>

                        <span class="p-badge p-badge-orange">
                            En attente
                        </span>

                    </div>

                    {{-- ==================================================
                        DESCRIPTION DU GROUPE
                    ================================================== --}}
                    @if(optional($invitation->groupe)->description)

                        <p class="p-muted">
                            {{ $invitation->groupe->description }}
                        </p>

                    @endif

                    {{-- ==================================================
                        INFORMATIONS
                    ================================================== --}}
                    <div class="p-group-meta">

                        <span>
                            <i class="fa fa-calendar"></i>

                            Reçue le

                            {{ $invitation->date_envoi
                                ? \Carbon\Carbon::parse($invitation->date_envoi)->format('d/m/Y à H:i')
                                : 'Date inconnue'
                            }}
                        </span>

                        @if($invitation->date_expiration)

                            <span>
                                <i class="fa fa-clock-o"></i>

                                Expire le

                                {{ \Carbon\Carbon::parse($invitation->date_expiration)->format('d/m/Y à H:i') }}
                            </span>

                        @endif

                    </div>

                    {{-- ==================================================
                        ACTIONS : REFUSER / ACCEPTER
                    ================================================== --}}
                    <div class="p-group-footer">

                        {{-- REFUSER --}}
                        <form
                            method="POST"
                            action="{{ route('RefuserInvitationGroupe', [
                                'token' => $invitation->token
                            ]) }}"
                            onsubmit="return confirm('Voulez-vous vraiment refuser cette invitation ?');"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="p-btn p-btn-danger p-btn-sm"
                            >
                                <i class="fa fa-times"></i>
                                Refuser
                            </button>

                        </form>

                        {{-- ACCEPTER --}}
                        <form
                            method="POST"
                            action="{{ route('AccepterInvitationGroupe', [
                                'token' => $invitation->token
                            ]) }}"
                            onsubmit="return confirm('Confirmez-vous votre souhait de rejoindre ce groupe ?');"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="p-btn p-btn-primary p-btn-sm"
                            >
                                <i class="fa fa-check"></i>
                                Accepter l'invitation
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                {{-- ==================================================
                    AUCUNE INVITATION
                ================================================== --}}
                <div class="p-empty">

                    <i class="fa fa-envelope-open-o"></i>

                    <h4>
                        Aucune invitation en attente
                    </h4>

                    <p>
                        Vous n'avez actuellement aucune invitation de groupe
                        à traiter. Lorsqu'un membre vous invitera,
                        celle-ci apparaîtra ici.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>

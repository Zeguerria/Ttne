{{-- ==========================================================
     ÉTAPE 5 — PARTICIPANTS ET INVITATIONS
     MULTI-SELECT AVEC RECHERCHE
========================================================== --}}

<section class="steep-5" data-community-participants>

    <div class="steep-05">
        <div class="container-fluid">
            <div class="row p-2">

                {{-- ==================================================
                     MULTI-SELECT : PARTICIPANTS
                ================================================== --}}
                <div class="col-md-12 mb-3">

                    <div class="community-member-selector">

                        <div class="community-selector-heading">
                            <div>
                                <i class="fa fa-users"></i>
                                <strong>Ajouter des participants</strong>
                            </div>

                            <small>
                                Recherchez les membres par nom, prénom ou téléphone
                            </small>
                        </div>

                       {{-- BARRE DE RECHERCHE --}}
<div class="community-search-box">

    <i class="fa fa-search"></i>

    <input
        type="search"
        class="form-control community-search-input"
        data-member-search
        autocomplete="off"
        placeholder="Rechercher par nom, prénom ou téléphone..."
        aria-label="Rechercher un membre"
        aria-expanded="false"
    >

    <button
        type="button"
        class="community-search-clear"
        data-clear-search
        title="Effacer la recherche"
        aria-label="Effacer la recherche"
        style="display:none;"
    >
        <i class="fa fa-times"></i>
    </button>

</div>

<div class="community-search-info">
    <span>
        <i class="fa fa-info-circle"></i>
        Vous pouvez sélectionner plusieurs personnes.
    </span>

    <span data-search-counter style="display:none;"></span>
</div>

{{-- LISTE DÉROULANTE DES RÉSULTATS AJAX --}}
<div
    class="community-member-list"
    data-member-results
    style="display:none;"
>

    <div class="community-search-loading" data-search-loading style="display:none;">
        <i class="fa fa-spinner fa-spin"></i>
        Recherche des membres...
    </div>

    <div data-member-result-items></div>

    <div class="community-no-result" data-no-search-result style="display:none;">
        <i class="fa fa-search"></i>
        <p>Aucun membre ne correspond à votre recherche.</p>
    </div>

</div>

                        {{-- <div class="community-search-info">
                            <span>
                                <i class="fa fa-info-circle"></i>
                                Vous pouvez sélectionner plusieurs personnes.
                            </span>

                            <span data-search-counter style="display:none;"></span>
                        </div> --}}

                        {{-- LISTE DÉROULANTE DES RÉSULTATS --}}
                        <div
                            class="community-member-list"
                            data-member-results
                            style="display:none;"
                        >

                            @forelse($membresInvitables ?? [] as $membre)

                                <label
                                    class="community-member-option"
                                    data-member-option
                                    data-member-id="{{ $membre->id }}"
                                    data-member-name="{{ trim(($membre->prenom ?? '') . ' ' . ($membre->name ?? '')) }}"
                                    data-member-phone="{{ $membre->telephone ?? '' }}"
                                    style="display:none;"
                                >

                                    <span class="community-member-check">
                                        <input
                                            type="checkbox"
                                            data-member-checkbox
                                            value="{{ $membre->id }}"
                                            aria-label="Sélectionner {{ $membre->prenom }} {{ $membre->name }}"
                                        >

                                        <span class="custom-check">
                                            <i class="fa fa-check"></i>
                                        </span>
                                    </span>

                                    <span class="community-member-avatar">

                                        @if(!empty($membre->photo))
                                            <img
                                                src="{{ asset('storage/' . $membre->photo) }}"
                                                alt="Photo de {{ $membre->prenom }} {{ $membre->name }}"
                                            >
                                        @else
                                            <i class="fa fa-user"></i>
                                        @endif

                                    </span>

                                    <span class="community-member-details">
                                        <strong>
                                            {{ $membre->prenom }} {{ $membre->name }}
                                        </strong>

                                        <small>
                                            <i class="fa fa-phone"></i>
                                            {{ $membre->telephone ?? 'Aucun numéro renseigné' }}
                                        </small>
                                    </span>

                                    <span class="community-member-status">
                                        <i class="fa fa-check"></i>
                                        Sélectionné
                                    </span>

                                </label>

                            @empty

                                <div class="community-no-result">
                                    <i class="fa fa-users"></i>
                                    <p>Aucun membre disponible.</p>
                                </div>

                            @endforelse

                            {{-- AUCUN RÉSULTAT --}}
                            <div
                                class="community-no-result"
                                data-no-search-result
                                style="display:none;"
                            >
                                <i class="fa fa-search"></i>
                                <p>Aucun membre ne correspond à votre recherche.</p>
                            </div>

                        </div>

                        {{-- PARTICIPANTS SÉLECTIONNÉS --}}
                        <div class="community-selection-panel">

                            <div class="community-selection-header">
                                <div>
                                    <i class="fa fa-user-plus"></i>
                                    <strong>Participants sélectionnés</strong>
                                </div>

                                <span class="community-selection-counter">
                                    <b data-selected-count>0</b>
                                    membre(s)
                                </span>
                            </div>

                            {{-- Champs cachés générés par JavaScript --}}
                            <div data-selected-inputs></div>

                            {{-- Pastilles des membres sélectionnés --}}
                            <div
                                class="community-selected-members"
                                data-selected-display
                            >
                                <span class="community-selection-empty">
                                    Aucun participant sélectionné pour le moment.
                                </span>
                            </div>

                            <div class="community-selection-actions">
                                <small>
                                    <i class="fa fa-info-circle"></i>
                                    Chaque membre ne peut être ajouté qu'une seule fois.
                                </small>

                                <button
                                    type="button"
                                    class="btn btn-link"
                                    data-clear-selected
                                >
                                    <i class="fa fa-trash"></i>
                                    Tout désélectionner
                                </button>
                            </div>

                        </div>

                    </div>
                </div>


                {{-- ==================================================
                     INVITATION PAR TÉLÉPHONE
                ================================================== --}}
                <div class="col-md-12 mb-3">

                    <div class="community-external-invitation">

                        <div class="community-selector-heading">
                            <div>
                                <i class="fa fa-phone"></i>
                                <strong>Inviter une personne sans compte</strong>
                            </div>
                        </div>

                        <div class="community-phone-add">

                            <div class="futureInput">
                                <i class="fa fa-phone inputIcon"></i>

                                <input
                                    type="tel"
                                    class="form-control"
                                    data-invite-phone
                                    autocomplete="tel"
                                    placeholder="Ex : +241 07 00 00 00"
                                >
                            </div>

                            <button
                                type="button"
                                class="futureBtn successBtn"
                                data-add-phone
                            >
                                <i class="fa fa-plus"></i>
                                Ajouter
                            </button>

                        </div>

                        <small class="community-field-hint">
                            Cette personne recevra une invitation et devra
                            l'accepter avant de rejoindre le groupe.
                        </small>

                        <div
                            class="community-phone-list"
                            data-phone-invitations
                        ></div>

                    </div>
                </div>


                {{-- ==================================================
                     CANAL D'INVITATION
                ================================================== --}}
                <div class="col-md-12">

                    <div class="community-invitation-channel">

                        <div class="community-selector-heading">
                            <div>
                                <i class="fa fa-cogs"></i>
                                <strong>Mode de gestion des invitations</strong>
                            </div>
                        </div>

                        <label class="community-channel-option selected">

                            <input
                                type="radio"
                                name="canal_invitation"
                                value="AUTOMATIQUE"
                                checked
                            >

                            <span class="community-channel-content">
                                <i class="fa fa-cogs"></i>

                                <span>
                                    <strong>Automatique</strong>

                                    <small>
                                        Enregistrement de l'invitation dans le système.
                                        Aucun SMS ou WhatsApp n'est envoyé pour le moment.
                                    </small>
                                </span>
                            </span>

                        </label>

                    </div>
                </div>

            </div>
        </div>
    </div>

</section>

{{-- CSS ET JAVASCRIPT PROPRES À L'ÉTAPE 5 --}}
@include('dependances.templates.admins.gestions.communautes.groupes._groupes.modalcreations.cssstep5')
@include('dependances.templates.admins.gestions.communautes.groupes._groupes.modalcreations.jsstep5')

{{-- ==========================================================
     ÉTAPE 5 — PARTICIPANTS ET INVITATIONS
     MULTI-SELECT AVEC RECHERCHE AJAX
     Recherche : NOM ET PRÉNOM UNIQUEMENT
========================================================== --}}

<section class="steep-5" data-community-participants>

    <div class="steep-05">
        <div class="container-fluid">
            <div class="row p-2">

                {{-- ==================================================
                     1. MULTI-SELECT : PARTICIPANTS AVEC COMPTE
                ================================================== --}}
                <div class="col-md-12 mb-3">

                    <div class="community-member-selector">

                        <div class="community-selector-heading">
                            <div>
                                <i class="fa fa-users"></i>
                                <strong>Ajouter des participants</strong>
                            </div>

                            <small>
                                Recherchez les membres par nom ou prénom.
                            </small>
                        </div>

                        {{-- BARRE DE RECHERCHE --}}
                        <div class="community-search-box">

                            <i class="fa fa-search"></i>

                            <input
                                type="search"
                                class="form-control community-search-input"
                                data-member-search
                                data-search-url="{{ route('RechercheMembresCommunaute') }}"
                                autocomplete="off"
                                placeholder="Rechercher par nom ou prénom..."
                                aria-label="Rechercher un membre par nom ou prénom"
                                aria-controls="communityMemberResults"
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

                        {{-- INFORMATIONS DE RECHERCHE --}}
                        <div class="community-search-info">

                            <span>
                                <i class="fa fa-info-circle"></i>
                                Vous pouvez sélectionner plusieurs personnes.
                            </span>

                            <span
                                data-search-counter
                                style="display:none;"
                            ></span>

                        </div>

                        {{-- MESSAGE : MINIMUM 2 CARACTÈRES --}}
                        <div
                            class="community-search-minimum"
                            data-search-minimum
                            style="display:none;"
                        >
                            <i class="fa fa-info-circle"></i>
                            Saisissez au moins 2 caractères pour lancer la recherche.
                        </div>

                        {{-- RÉSULTATS AJAX --}}
                        <div
                            class="community-member-list"
                            id="communityMemberResults"
                            data-member-results
                            style="display:none;"
                        >

                            {{-- Chargement --}}
                            <div
                                class="community-search-loading"
                                data-search-loading
                                style="display:none;"
                                aria-live="polite"
                            >
                                <i class="fa fa-spinner fa-spin"></i>
                                Recherche des membres...
                            </div>

                            {{-- Résultats injectés par JavaScript --}}
                            <div
                                data-member-result-items
                                aria-live="polite"
                            ></div>

                            {{-- Aucun résultat --}}
                            <div
                                class="community-no-result"
                                data-no-search-result
                                style="display:none;"
                            >
                                <i class="fa fa-search"></i>

                                <p>
                                    Aucun membre ne correspond à votre recherche.
                                </p>
                            </div>

                        </div>

                        {{-- ==================================================
                             PARTICIPANTS SÉLECTIONNÉS
                        ================================================== --}}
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

                            {{-- CHAMPS CACHÉS GÉNÉRÉS PAR JAVASCRIPT --}}
                            <div data-selected-inputs></div>

                            {{-- AFFICHAGE DES MEMBRES SÉLECTIONNÉS --}}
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
                     2. INVITATION PAR TÉLÉPHONE
                     PERSONNES SANS COMPTE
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
                                    aria-label="Numéro de téléphone de la personne à inviter"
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

                        {{-- LISTE DES INVITATIONS EXTERNES --}}
                        <div
                            class="community-phone-list"
                            data-phone-invitations
                        ></div>

                    </div>

                </div>


                {{-- ==================================================
                     3. CANAL DE GESTION DES INVITATIONS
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
                                        L'invitation est enregistrée dans le système.
                                        Aucun SMS ou message WhatsApp n'est envoyé pour le moment.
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
{{-- Une erreur est survenue lors de la création du groupe. Consultez les journaux pour plus de détails. --}}

{{-- ==========================================================
     CSS ET JAVASCRIPT PROPRES À L'ÉTAPE 5
========================================================== --}}

{{-- @include('dependances.templates.admins.gestions.communautes.groupes._groupes.modalcreations.cssstep5')

@include('dependances.templates.admins.gestions.communautes.groupes._groupes.modalcreations.jsstep5') --}}

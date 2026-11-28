
{{-- ==========================================================
     ÉTAPE 5 — PARTICIPANTS ET INVITATIONS
     COMPOSANT RÉUTILISABLE
========================================================== --}}

<section class="steep-5" data-community-participants>

    <div class="steep-05">

        <div class="container-fluid">

            <div class="row p-2">

                {{-- ==================================================
                     PARTICIPANTS SÉLECTIONNÉS
                ================================================== --}}

                <div class="col-md-12 mb-3">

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

                        {{-- Champs hidden générés par JavaScript --}}
                        <div data-selected-inputs></div>

                        {{-- Affichage des participants sélectionnés --}}
                        <div class="community-selected-members"
                             data-selected-display>

                            <span class="community-selection-empty">
                                Aucun participant sélectionné pour le moment.
                            </span>

                        </div>

                        <div class="community-selection-actions">

                            <small>
                                <i class="fa fa-info-circle"></i>
                                Une même personne ne peut être ajoutée qu'une fois.
                            </small>

                            <button type="button"
                                    class="btn btn-link"
                                    data-clear-selected>

                                <i class="fa fa-trash"></i>
                                Tout désélectionner

                            </button>

                        </div>

                    </div>

                </div>


                {{-- ==================================================
                     RECHERCHE DES MEMBRES
                ================================================== --}}

                <div class="col-md-12 mb-3">

                    <div class="community-member-selector">

                        <div class="community-selector-heading">

                            <div>
                                <i class="fa fa-users"></i>
                                <strong>Rechercher des membres</strong>
                            </div>

                            <small>
                                Nom, prénom ou numéro de téléphone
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
                                placeholder="Rechercher un nom, un prénom ou un numéro..."
                            >

                            <button
                                type="button"
                                class="community-search-clear"
                                data-clear-search
                                title="Effacer la recherche"
                                aria-label="Effacer la recherche"
                                style="display:none;">

                                <i class="fa fa-times"></i>

                            </button>

                        </div>


                        {{-- INFORMATIONS DE RECHERCHE --}}

                        <div class="community-search-info">

                            <span>
                                <i class="fa fa-info-circle"></i>
                                Sélectionnez les personnes que vous souhaitez inviter.
                            </span>

                            <span data-search-counter style="display:none;"></span>

                        </div>


                        {{-- RÉSULTATS DE RECHERCHE --}}

                        <div class="community-member-list"
                             data-member-results
                             style="display:none;">

                            @forelse($membresInvitables ?? [] as $membre)

                                <label
                                    class="community-member-option"
                                    data-member-option
                                    data-member-id="{{ $membre->id }}"
                                    data-member-name="{{ trim(($membre->prenom ?? '') . ' ' . ($membre->name ?? '')) }}"
                                    data-member-phone="{{ $membre->telephone ?? '' }}"
                                >

                                    {{-- CASE À COCHER --}}

                                    <span class="community-member-check">

                                        <input
                                            type="checkbox"
                                            class="group-member-checkbox"
                                            data-member-checkbox
                                            data-member-id="{{ $membre->id }}"
                                        >

                                        <span class="custom-check">
                                            <i class="fa fa-check"></i>
                                        </span>

                                    </span>


                                    {{-- PHOTO / AVATAR --}}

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


                                    {{-- INFORMATIONS --}}

                                    <span class="community-member-details">

                                        <strong>
                                            {{ $membre->prenom }} {{ $membre->name }}
                                        </strong>

                                        <small>
                                            <i class="fa fa-phone"></i>
                                            {{ $membre->telephone ?? 'Aucun numéro renseigné' }}
                                        </small>

                                    </span>


                                    {{-- INDICATEUR DE SÉLECTION --}}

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


                            {{-- MESSAGE AUCUN RÉSULTAT DE RECHERCHE --}}

                            <div
                                class="community-no-result js-member-no-result"
                                data-no-search-result
                                style="display:none;"
                            >

                                <i class="fa fa-search"></i>

                                <p>
                                    Aucun membre ne correspond à votre recherche.
                                </p>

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


                        {{-- SAISIE DU NUMÉRO --}}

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
                            accepter avant de rejoindre le groupe.

                        </small>


                        {{-- LISTE DES NUMÉROS EXTERNES --}}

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


{{-- ==========================================================
     CSS DE L'ÉTAPE 5
========================================================== --}}

@include('dependances.templates.admins.gestions.communautes.groupes._groupes.modalcreations.cssstep5')
<script>

(function ($, window, document) {

    'use strict';

    if (!$) {
        console.error('CommunityParticipants : jQuery est requis.');
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | PROTECTION CONTRE LES CHARGEMENTS MULTIPLES
    |--------------------------------------------------------------------------
    */

    if (window.CommunityParticipants) {
        window.CommunityParticipants.init(document);
        return;
    }

    const namespace = '.communityParticipants';

    const ROOT = '[data-community-participants]';

    const SEARCH = '[data-member-search]';

    const OPTION = '[data-member-option]';

    const CHECKBOX = '[data-member-checkbox]';


    /*
    |--------------------------------------------------------------------------
    | OUTILS
    |--------------------------------------------------------------------------
    */

    function normaliserTexte(value) {

        return String(value || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();

    }


    function normaliserNumero(value) {

        return String(value || '').replace(/\D/g, '');

    }


    function afficherMessage(message, type) {

        if (typeof window.toast === 'function') {

            window.toast(message);

            return;
        }

        if (window.Swal && typeof window.Swal.fire === 'function') {

            window.Swal.fire({

                toast: true,

                position: 'top-end',

                icon: type || 'info',

                title: message,

                showConfirmButton: false,

                timer: 3000

            });

            return;
        }

        alert(message);

    }


    function obtenirEtat($root) {

        let state = $root.data('community-state');

        if (!state) {

            state = {

                participants: Object.create(null)

            };

            $root.data('community-state', state);

        }

        return state;

    }


    function obtenirOptions($root) {

        return $root.find(OPTION);

    }


    /*
    |--------------------------------------------------------------------------
    | SYNCHRONISATION DES CASES
    |--------------------------------------------------------------------------
    */

    function synchroniserCases($root, id, checked) {

        obtenirOptions($root).filter(function () {

            return String($(this).attr('data-member-id')) === String(id);

        }).each(function () {

            const $option = $(this);

            $option.find(CHECKBOX).prop('checked', checked);

            $option.toggleClass('selected', checked);

        });

    }


    /*
    |--------------------------------------------------------------------------
    | AFFICHAGE DES PARTICIPANTS SÉLECTIONNÉS
    |--------------------------------------------------------------------------
    */

    function actualiserSelection($root) {

        const state = obtenirEtat($root);

        const participants = state.participants;

        const ids = Object.keys(participants);

        const $inputs = $root.find('[data-selected-inputs]');

        const $display = $root.find('[data-selected-display]');

        $inputs.empty();

        $display.empty();

        $root.find('[data-selected-count]').text(ids.length);

        if (!ids.length) {

            $('<span>', {

                class: 'community-selection-empty',

                text: 'Aucun participant sélectionné pour le moment.'

            }).appendTo($display);

            return;
        }

        ids.forEach(function (id) {

            const membre = participants[id];

            $('<input>', {

                type: 'hidden',

                name: 'membres_invites[]',

                value: id

            }).appendTo($inputs);


            const $chip = $('<div>', {

                class: 'community-selected-chip'

            });


            $('<span>', {

                text: membre.nom

            }).appendTo($chip);


            const $remove = $('<button>', {

                type: 'button',

                title: 'Retirer ce participant',

                'aria-label': 'Retirer ' + membre.nom,

                'data-remove-member': id

            });


            $('<i>', {

                class: 'fa fa-times'

            }).appendTo($remove);


            $chip.append($remove);

            $display.append($chip);

        });

    }


    /*
    |--------------------------------------------------------------------------
    | AJOUT D'UN PARTICIPANT
    |--------------------------------------------------------------------------
    */

    function ajouterParticipant($root, $option) {

        const state = obtenirEtat($root);

        const id = String($option.attr('data-member-id') || '');

        if (!id) return;

        if (state.participants[id]) {

            synchroniserCases($root, id, true);

            return;
        }


        const telephone = normaliserNumero(
            $option.attr('data-member-phone')
        );


        // Vérifier les invitations externes.
        if (telephone) {

            let doublon = false;

            $root.find('.community-phone-chip').each(function () {

                if (
                    normaliserNumero($(this).attr('data-phone')) === telephone
                ) {

                    doublon = true;

                    return false;
                }

            });


            if (doublon) {

                synchroniserCases($root, id, false);

                afficherMessage(
                    'Ce numéro figure déjà dans les invitations externes.',
                    'warning'
                );

                return;
            }

        }


        const nom = $option
            .find('.community-member-details strong')
            .first()
            .text()
            .trim();


        state.participants[id] = {

            id: id,

            nom: nom || 'Membre #' + id,

            telephone: telephone

        };


        synchroniserCases($root, id, true);

        actualiserSelection($root);

    }


    /*
    |--------------------------------------------------------------------------
    | RETRAIT D'UN PARTICIPANT
    |--------------------------------------------------------------------------
    */

    function retirerParticipant($root, id) {

        const state = obtenirEtat($root);

        id = String(id);

        if (!state.participants[id]) return;

        delete state.participants[id];

        synchroniserCases($root, id, false);

        actualiserSelection($root);

    }


    /*
    |--------------------------------------------------------------------------
    | MOTEUR DE RECHERCHE
    |--------------------------------------------------------------------------
    */

    function effectuerRecherche($root) {

        const $search = $root.find(SEARCH);

        const $list = $root.find('[data-member-results]');

        const $counter = $root.find('[data-search-counter]');

        const $clear = $root.find('[data-clear-search]');

        const $noResult = $root.find('[data-no-search-result]');

        const recherche = normaliserTexte($search.val());

        const $options = obtenirOptions($root);


        /*
        | Champ vide : aucun résultat affiché.
        */

        if (!recherche) {

            $options.hide();

            $list.hide();

            $counter.hide();

            $clear.hide();

            $noResult.hide();

            return;
        }


        /*
        | Afficher la zone des résultats.
        */

        $list.show();

        $counter.show();

        $clear.show();


        const termes = recherche.split(/\s+/).filter(Boolean);

        let resultats = 0;


        $options.each(function () {

            const $option = $(this);

            const nom = normaliserTexte(
                $option.attr('data-member-name')
            );

            const telephone = normaliserNumero(
                $option.attr('data-member-phone')
            );

            const texteVisible = normaliserTexte(
                $option.find('.community-member-details').text()
            );

            const texteComplet = nom + ' ' + texteVisible;


            /*
            | Tous les termes doivent correspondre.
            | Les chiffres peuvent correspondre au téléphone.
            */

            const correspond = termes.every(function (terme) {

                const termeNumero = normaliserNumero(terme);

                const correspondTexte =
                    texteComplet.includes(terme);

                const correspondTelephone =
                    termeNumero.length > 0 &&
                    telephone.includes(termeNumero);

                return correspondTexte || correspondTelephone;

            });


            $option.toggle(correspond);

            if (correspond) {

                resultats++;

            }

        });


        /*
        | Compteur et message aucun résultat.
        */

        $counter.text(
            resultats + ' utilisateur(s) trouvé(s)'
        );

        $noResult.toggle(resultats === 0);

    }


    /*
    |--------------------------------------------------------------------------
    | INITIALISATION D'UN COMPOSANT
    |--------------------------------------------------------------------------
    */

    function initialiserComposant(element) {

        const $root = $(element);

        if (!$root.length) return;

        if ($root.data('community-initialized')) return;

        $root.data('community-initialized', true);


        // Créer un état indépendant pour cette étape.
        obtenirEtat($root);


        // Récupérer les cases déjà cochées.
        $root.find(CHECKBOX + ':checked').each(function () {

            ajouterParticipant(
                $root,
                $(this).closest(OPTION)
            );

        });


        // État initial de la recherche.
        $root.find(SEARCH).val('');

        effectuerRecherche($root);


        // État initial des participants.
        actualiserSelection($root);


        // Canal sélectionné.
        $root.find('.community-channel-option')
            .removeClass('selected');

        $root.find('input[name="canal_invitation"]:checked')
            .closest('.community-channel-option')
            .addClass('selected');

    }


    /*
    |--------------------------------------------------------------------------
    | INITIALISATION DE TOUS LES COMPOSANTS
    |--------------------------------------------------------------------------
    */

    function initialiserDans(conteneur) {

        const $conteneur = $(conteneur);

        if ($conteneur.is(ROOT)) {

            initialiserComposant($conteneur[0]);

        }

        $conteneur.find(ROOT).each(function () {

            initialiserComposant(this);

        });

    }


    /*
    |--------------------------------------------------------------------------
    | ÉVÉNEMENTS GLOBAUX — UN SEUL ENREGISTREMENT
    |--------------------------------------------------------------------------
    */

    $(document).off(namespace);


    /*
    | Recherche
    */

    $(document).on(
        'input' + namespace,
        ROOT + ' ' + SEARCH,
        function () {

            const $root = $(this).closest(ROOT);

            initialiserComposant($root[0]);

            effectuerRecherche($root);

        }
    );


    /*
    | Effacer la recherche
    */

    $(document).on(
        'click' + namespace,
        ROOT + ' [data-clear-search]',
        function (event) {

            event.preventDefault();

            const $root = $(this).closest(ROOT);

            const $search = $root.find(SEARCH);

            initialiserComposant($root[0]);

            $search.val('');

            effectuerRecherche($root);

            $search.trigger('focus');

        }
    );


    /*
    | Sélection d'un membre
    */

    $(document).on(
        'change' + namespace,
        ROOT + ' ' + CHECKBOX,
        function () {

            const $checkbox = $(this);

            const $root = $checkbox.closest(ROOT);

            const $option = $checkbox.closest(OPTION);

            const id = String(
                $checkbox.attr('data-member-id') || ''
            );

            initialiserComposant($root[0]);

            if ($checkbox.is(':checked')) {

                ajouterParticipant($root, $option);

            } else {

                retirerParticipant($root, id);

            }

        }
    );


    /*
    | Retirer un participant depuis sa pastille
    */

    $(document).on(
        'click' + namespace,
        ROOT + ' [data-remove-member]',
        function (event) {

            event.preventDefault();

            const $root = $(this).closest(ROOT);

            const id = $(this).attr('data-remove-member');

            initialiserComposant($root[0]);

            retirerParticipant($root, id);

        }
    );


    /*
    | Tout désélectionner
    */

    $(document).on(
        'click' + namespace,
        ROOT + ' [data-clear-selected]',
        function (event) {

            event.preventDefault();

            const $root = $(this).closest(ROOT);

            const state = obtenirEtat($root);

            Object.keys(state.participants).forEach(function (id) {

                synchroniserCases($root, id, false);

            });

            state.participants = Object.create(null);

            actualiserSelection($root);

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INVITATION PAR TÉLÉPHONE
    |--------------------------------------------------------------------------
    */

    function ajouterInvitationTelephone($root) {

        const $input = $root.find('[data-invite-phone]');

        const numero = String($input.val() || '')
            .trim()
            .replace(/[\s().-]/g, '');


        if (!/^\+[1-9]\d{7,14}$/.test(numero)) {

            afficherMessage(
                'Saisissez un numéro international valide, par exemple +241070000000.',
                'warning'
            );

            $input.trigger('focus');

            return;
        }


        const numeroNormalise = normaliserNumero(numero);


        // Vérifier si le numéro appartient déjà à un compte.
        let compteExiste = false;

        obtenirOptions($root).each(function () {

            const telephone = normaliserNumero(
                $(this).attr('data-member-phone')
            );

            if (telephone && telephone === numeroNormalise) {

                compteExiste = true;

                return false;
            }

        });


        if (compteExiste) {

            afficherMessage(
                'Ce numéro appartient déjà à un compte. Retrouvez cette personne dans la liste des membres.',
                'warning'
            );

            return;
        }


        // Vérifier les invitations externes existantes.
        let invitationExiste = false;

        $root.find('.community-phone-chip').each(function () {

            if (
                normaliserNumero($(this).attr('data-phone')) === numeroNormalise
            ) {

                invitationExiste = true;

                return false;
            }

        });


        if (invitationExiste) {

            afficherMessage(
                'Ce numéro a déjà été ajouté.',
                'warning'
            );

            return;
        }


        // Créer la pastille.
        const $chip = $('<div>', {

            class: 'community-phone-chip',

            'data-phone': numeroNormalise

        });


        $('<span>', {

            text: numero

        }).appendTo($chip);


        // Champ transmis au contrôleur Laravel.
        $('<input>', {

            type: 'hidden',

            name: 'telephones_invitation[]',

            value: numero

        }).appendTo($chip);


        const $remove = $('<button>', {

            type: 'button',

            title: 'Retirer ce numéro',

            'aria-label': 'Retirer le numéro ' + numero

        });


        $('<i>', {

            class: 'fa fa-times'

        }).appendTo($remove);


        $remove.on('click', function () {

            $chip.remove();

        });


        $chip.append($remove);

        $root.find('[data-phone-invitations]').append($chip);

        $input.val('').trigger('focus');

    }


    /*
    | Ajouter un numéro
    */

    $(document).on(
        'click' + namespace,
        ROOT + ' [data-add-phone]',
        function (event) {

            event.preventDefault();

            const $root = $(this).closest(ROOT);

            initialiserComposant($root[0]);

            ajouterInvitationTelephone($root);

        }
    );


    /*
    | Ajouter avec la touche Entrée
    */

    $(document).on(
        'keydown' + namespace,
        ROOT + ' [data-invite-phone]',
        function (event) {

            if (event.key !== 'Enter') return;

            event.preventDefault();

            const $root = $(this).closest(ROOT);

            initialiserComposant($root[0]);

            ajouterInvitationTelephone($root);

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CANAL D'INVITATION
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'change' + namespace,
        ROOT + ' input[name="canal_invitation"]',
        function () {

            const $root = $(this).closest(ROOT);

            $root.find('.community-channel-option')
                .removeClass('selected');

            $(this)
                .closest('.community-channel-option')
                .addClass('selected');

        }
    );


    /*
    |--------------------------------------------------------------------------
    | API PUBLIQUE DU COMPOSANT
    |--------------------------------------------------------------------------
    */

    window.CommunityParticipants = {

        init: function (conteneur) {

            initialiserDans(conteneur || document);

        },

        search: function (element) {

            const $root = $(element).closest(ROOT);

            if ($root.length) {

                initialiserComposant($root[0]);

                effectuerRecherche($root);

            }

        }

    };


    /*
    |--------------------------------------------------------------------------
    | INITIALISATION AU CHARGEMENT
    |--------------------------------------------------------------------------
    */

    $(function () {

        initialiserDans(document);

    });


})(window.jQuery, window, document);

</script>

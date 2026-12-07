<script>
(function ($, window, document) {

    'use strict';

    if (!$) {
        console.error('CommunityStep5 : jQuery est requis.');
        return;
    }

    const ROOT = '[data-community-participants]';
    const NS = '.communityStep5';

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

        window.alert(message);
    }

    function obtenirEtat($root) {

        let state = $root.data('community-step5-state');

        if (!state) {
            state = {
                participants: Object.create(null)
            };

            $root.data('community-step5-state', state);
        }

        return state;
    }

    function obtenirOptions($root) {
        return $root.find('[data-member-option]');
    }

    /*
    |--------------------------------------------------------------------------
    | SYNCHRONISATION DE LA SÉLECTION
    |--------------------------------------------------------------------------
    */

    function synchroniserOption($root, id, selected) {

        obtenirOptions($root).filter(function () {
            return String($(this).attr('data-member-id')) === String(id);
        }).each(function () {

            const $option = $(this);

            $option.find('[data-member-checkbox]')
                .prop('checked', selected);

            $option.toggleClass('selected', selected);
        });
    }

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
                'data-remove-member': id,
                title: 'Retirer ce participant',
                'aria-label': 'Retirer ' + membre.nom
            });

            $('<i>', {
                class: 'fa fa-times'
            }).appendTo($remove);

            $chip.append($remove);
            $display.append($chip);
        });
    }

    function ajouterParticipant($root, $option) {

        const state = obtenirEtat($root);

        const id = String($option.attr('data-member-id') || '');

        if (!id) return;

        // Empêcher toute sélection en double.
        if (state.participants[id]) {
            synchroniserOption($root, id, true);
            return;
        }

        const telephone = normaliserNumero(
            $option.attr('data-member-phone')
        );

        // Vérifier que le numéro n'est pas déjà dans les invitations externes.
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

                synchroniserOption($root, id, false);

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

        synchroniserOption($root, id, true);
        actualiserSelection($root);
    }

    function retirerParticipant($root, id) {

        const state = obtenirEtat($root);

        id = String(id);

        if (!state.participants[id]) return;

        delete state.participants[id];

        synchroniserOption($root, id, false);
        actualiserSelection($root);
    }

    /*
    |--------------------------------------------------------------------------
    | RECHERCHE MULTI-CRITÈRES
    |--------------------------------------------------------------------------
    */

    function effectuerRecherche($root) {

        const $search = $root.find('[data-member-search]');
        const $list = $root.find('[data-member-results]');
        const $counter = $root.find('[data-search-counter]');
        const $clear = $root.find('[data-clear-search]');
        const $noResult = $root.find('[data-no-search-result]');

        const rechercheTexte = normaliserTexte($search.val());
        const rechercheNumero = normaliserNumero($search.val());

        const $options = obtenirOptions($root);

        // Recherche vide : on masque simplement les résultats.
        if (!rechercheTexte && !rechercheNumero) {

            $options.hide();

            $list.hide();
            $counter.hide();
            $clear.hide();
            $noResult.hide();

            $search.attr('aria-expanded', 'false');

            return;
        }

        $list.show();
        $counter.show();
        $clear.show();

        $search.attr('aria-expanded', 'true');

        const termes = rechercheTexte.split(/\s+/).filter(Boolean);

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

            const correspondNom = termes.length > 0 && termes.every(function (terme) {
                return texteComplet.includes(terme);
            });

            const correspondTelephone =
                rechercheNumero.length > 0 &&
                telephone.includes(rechercheNumero);

            const correspond = correspondNom || correspondTelephone;

            $option.toggle(correspond);

            if (correspond) {
                resultats++;
            }

        });

        $counter.text(
            resultats + ' membre(s) trouvé(s)'
        );

        $noResult.toggle(resultats === 0);
    }

    function fermerResultats($root) {

        $root.find('[data-member-results]').hide();
        $root.find('[data-search-counter]').hide();
        $root.find('[data-no-search-result]').hide();

        $root.find('[data-member-search]')
            .attr('aria-expanded', 'false');
    }

    /*
    |--------------------------------------------------------------------------
    | EFFACER LA RECHERCHE
    |--------------------------------------------------------------------------
    */

    function effacerRecherche($root) {

        const $search = $root.find('[data-member-search]');

        $search.val('');

        obtenirOptions($root).hide();

        fermerResultats($root);

        $root.find('[data-clear-search]').hide();

        $search.trigger('focus');
    }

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

        // Format international : + suivi de 8 à 15 chiffres.
        if (!/^\+[1-9]\d{7,14}$/.test(numero)) {

            afficherMessage(
                'Saisissez un numéro international valide, par exemple +241 07 00 00 00.',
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
                'Ce numéro appartient déjà à un compte. Retrouvez cette personne dans la recherche des membres.',
                'warning'
            );

            return;
        }

        // Vérifier les invitations externes déjà ajoutées.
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

        $('<input>', {
            type: 'hidden',
            name: 'telephones_invitation[]',
            value: numero
        }).appendTo($chip);

        const $remove = $('<button>', {
            type: 'button',
            'data-remove-phone': '',
            title: 'Retirer ce numéro',
            'aria-label': 'Retirer le numéro ' + numero
        });

        $('<i>', {
            class: 'fa fa-times'
        }).appendTo($remove);

        $chip.append($remove);

        $root.find('[data-phone-invitations]').append($chip);

        $input.val('').trigger('focus');
    }

    /*
    |--------------------------------------------------------------------------
    | INITIALISATION
    |--------------------------------------------------------------------------
    */

    function initialiserComposant(element) {

        const $root = $(element);

        if (!$root.length) return;

        obtenirEtat($root);

        // Synchroniser les éventuelles cases initialement cochées.
        $root.find('[data-member-checkbox]:checked').each(function () {

            ajouterParticipant(
                $root,
                $(this).closest('[data-member-option]')
            );

        });

        actualiserSelection($root);

        // Initialiser le canal d'invitation.
        $root.find('.community-channel-option')
            .removeClass('selected');

        $root.find('input[name="canal_invitation"]:checked')
            .closest('.community-channel-option')
            .addClass('selected');
    }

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
    | ÉVÉNEMENTS
    |--------------------------------------------------------------------------
    */

    $(document).off(NS);

    // Recherche.
    $(document).on(
        'input' + NS,
        ROOT + ' [data-member-search]',
        function () {

            const $root = $(this).closest(ROOT);

            effectuerRecherche($root);
        }
    );

    // Effacer la recherche.
    $(document).on(
        'click' + NS,
        ROOT + ' [data-clear-search]',
        function (event) {

            event.preventDefault();

            effacerRecherche($(this).closest(ROOT));
        }
    );

    // Sélection ou désélection d'un membre.
    $(document).on(
        'change' + NS,
        ROOT + ' [data-member-checkbox]',
        function () {

            const $checkbox = $(this);
            const $root = $checkbox.closest(ROOT);
            const $option = $checkbox.closest('[data-member-option]');

            const id = String($option.attr('data-member-id') || '');

            if ($checkbox.is(':checked')) {
                ajouterParticipant($root, $option);
            } else {
                retirerParticipant($root, id);
            }
        }
    );

    // Retirer un membre depuis sa pastille.
    $(document).on(
        'click' + NS,
        ROOT + ' [data-remove-member]',
        function (event) {

            event.preventDefault();

            const $root = $(this).closest(ROOT);
            const id = $(this).attr('data-remove-member');

            retirerParticipant($root, id);
        }
    );

    // Tout désélectionner.
    $(document).on(
        'click' + NS,
        ROOT + ' [data-clear-selected]',
        function (event) {

            event.preventDefault();

            const $root = $(this).closest(ROOT);
            const state = obtenirEtat($root);

            Object.keys(state.participants).forEach(function (id) {
                synchroniserOption($root, id, false);
            });

            state.participants = Object.create(null);

            actualiserSelection($root);
        }
    );

    // Ajouter un numéro externe.
    $(document).on(
        'click' + NS,
        ROOT + ' [data-add-phone]',
        function (event) {

            event.preventDefault();

            ajouterInvitationTelephone(
                $(this).closest(ROOT)
            );
        }
    );

    // Ajouter un numéro avec Entrée.
    $(document).on(
        'keydown' + NS,
        ROOT + ' [data-invite-phone]',
        function (event) {

            if (event.key !== 'Enter') return;

            event.preventDefault();

            ajouterInvitationTelephone(
                $(this).closest(ROOT)
            );
        }
    );

    // Retirer un numéro externe.
    $(document).on(
        'click' + NS,
        ROOT + ' [data-remove-phone]',
        function (event) {

            event.preventDefault();

            $(this).closest('.community-phone-chip').remove();
        }
    );

    // Canal d'invitation.
    $(document).on(
        'change' + NS,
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

    // Fermer la liste lorsqu'on clique à l'extérieur.
    $(document).on(
        'click' + NS,
        function (event) {

            $(ROOT).each(function () {

                const $root = $(this);

                if (
                    !$(event.target).closest(ROOT).length
                ) {
                    fermerResultats($root);
                }

            });
        }
    );

    /*
    |--------------------------------------------------------------------------
    | API PUBLIQUE
    |--------------------------------------------------------------------------
    */

    window.CommunityStep5 = {

        init: function (conteneur) {
            initialiserDans(conteneur || document);
        },

        refresh: function (conteneur) {
            initialiserDans(conteneur || document);
        },

        search: function (element) {

            const $root = $(element).closest(ROOT);

            if ($root.length) {
                effectuerRecherche($root);
            }
        }

    };

    // Initialisation au chargement.
    $(function () {
        initialiserDans(document);
    });

})(window.jQuery, window, document);
</script>
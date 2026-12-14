
<script>
(function ($, window, document) {

    'use strict';

    if (!$) {
        console.error('CommunityStep5 : jQuery est requis.');
        return;
    }

    const ROOT = '[data-community-participants]';
    const NS = '.communityStep5';

    const DELAI_RECHERCHE = 350;
    const LONGUEUR_MINIMALE = 2;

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

    /*
    |--------------------------------------------------------------------------
    | ÉTAT INDIVIDUEL DU COMPOSANT
    |--------------------------------------------------------------------------
    */

    function obtenirEtat($root) {

        let state = $root.data('community-step5-state');

        if (!state) {

            state = {

                participants: Object.create(null),

                rechercheXHR: null,

                rechercheTimer: null,

                derniereRecherche: '',

                derniereRequete: 0
            };

            $root.data('community-step5-state', state);
        }

        return state;
    }

    /*
    |--------------------------------------------------------------------------
    | ANNULER UNE RECHERCHE
    |--------------------------------------------------------------------------
    */

    function annulerRecherche($root) {

        const state = obtenirEtat($root);

        clearTimeout(state.rechercheTimer);

        state.rechercheTimer = null;

        /*
         * Invalider immédiatement les anciennes réponses.
         */

        state.derniereRequete++;

        if (state.rechercheXHR) {

            const xhr = state.rechercheXHR;

            state.rechercheXHR = null;

            xhr.abort();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GESTION DES PARTICIPANTS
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

        /*
        |--------------------------------------------------------------------------
        | ÉTAT VIDE
        |--------------------------------------------------------------------------
        */

        if (!ids.length) {

            $('<span>', {

                class: 'community-selection-empty',

                text: 'Aucun participant sélectionné pour le moment.'

            }).appendTo($display);

        } else {

            /*
            |--------------------------------------------------------------------------
            | RECONSTRUCTION DES PARTICIPANTS
            |--------------------------------------------------------------------------
            */

            ids.forEach(function (id) {

                const membre = participants[id];

                /*
                 * Champ transmis au contrôleur.
                 */

                $('<input>', {

                    type: 'hidden',

                    name: 'membres_invites[]',

                    value: id

                }).appendTo($inputs);

                /*
                 * Pastille du participant.
                 */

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

        /*
        |--------------------------------------------------------------------------
        | SYNCHRONISATION DES CASES À COCHER
        |--------------------------------------------------------------------------
        */

        $root.find('[data-member-option]').each(function () {

            const $option = $(this);

            const id = String(
                $option.attr('data-member-id')
            );

            const selected = Boolean(participants[id]);

            $option.find('[data-member-checkbox]')
                .prop('checked', selected);

            $option.toggleClass('selected', selected);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | AJOUTER UN PARTICIPANT
    |--------------------------------------------------------------------------
    */

    function ajouterParticipant($root, membre) {

        const state = obtenirEtat($root);

        const id = String(membre.id || '');

        if (!id) return;

        /*
         * Éviter les doublons par identifiant.
         */

        if (state.participants[id]) {

            actualiserSelection($root);

            return;
        }

        const telephone = normaliserNumero(
            membre.telephone
        );

        /*
        |--------------------------------------------------------------------------
        | CONTRÔLE AVEC LES INVITATIONS TÉLÉPHONIQUES
        |--------------------------------------------------------------------------
        */

        if (telephone) {

            let doublon = false;

            $root.find('.community-phone-chip').each(function () {

                const numeroExistant = normaliserNumero(
                    $(this).attr('data-phone')
                );

                if (numeroExistant === telephone) {

                    doublon = true;

                    return false;
                }
            });

            if (doublon) {

                afficherMessage(
                    'Ce membre figure déjà dans les invitations téléphoniques.',
                    'warning'
                );

                actualiserSelection($root);

                return;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ENREGISTREMENT EN MÉMOIRE
        |--------------------------------------------------------------------------
        */

        state.participants[id] = {

            id: id,

            nom: membre.nom || 'Membre #' + id,

            telephone: telephone
        };

        actualiserSelection($root);
    }

    /*
    |--------------------------------------------------------------------------
    | RETIRER UN PARTICIPANT
    |--------------------------------------------------------------------------
    */

    function retirerParticipant($root, id) {

        const state = obtenirEtat($root);

        id = String(id || '');

        if (!state.participants[id]) return;

        delete state.participants[id];

        actualiserSelection($root);
    }

    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTION D'UN RÉSULTAT AJAX
    |--------------------------------------------------------------------------
    */

    function construireOption(membre, $root) {

        const state = obtenirEtat($root);

        const id = String(membre.id || '');

        const prenom = String(membre.prenom || '');

        const nom = String(
            membre.name || membre.nom || ''
        );

        const nomComplet = String(
            membre.nom_complet || (prenom + ' ' + nom)
        ).trim();

        const telephone = String(membre.telephone || '');

        const selected = Boolean(
            state.participants[id]
        );

        const $option = $('<label>', {

            class: 'community-member-option' +
                (selected ? ' selected' : ''),

            'data-member-option': '',

            'data-member-id': id,

            'data-member-name': nomComplet,

            'data-member-phone': telephone
        });

        /*
        |--------------------------------------------------------------------------
        | CASE À COCHER
        |--------------------------------------------------------------------------
        */

        const $checkContainer = $('<span>', {

            class: 'community-member-check'
        });

        const $checkbox = $('<input>', {

            type: 'checkbox',

            'data-member-checkbox': '',

            value: id,

            checked: selected,

            'aria-label': 'Sélectionner ' + nomComplet
        });

        const $customCheck = $('<span>', {

            class: 'custom-check'

        }).append(

            $('<i>', {
                class: 'fa fa-check'
            })

        );

        $checkContainer.append(
            $checkbox,
            $customCheck
        );

        /*
        |--------------------------------------------------------------------------
        | AVATAR
        |--------------------------------------------------------------------------
        */

        const $avatar = $('<span>', {

            class: 'community-member-avatar'
        });

        if (membre.photo) {

            $('<img>', {

                src: membre.photo,

                alt: 'Photo de ' + nomComplet,

                loading: 'lazy'

            }).appendTo($avatar);

        } else {

            $('<i>', {

                class: 'fa fa-user'

            }).appendTo($avatar);
        }

        /*
        |--------------------------------------------------------------------------
        | INFORMATIONS DU MEMBRE
        |--------------------------------------------------------------------------
        */

        const $details = $('<span>', {

            class: 'community-member-details'
        });

        $('<strong>', {

            text: nomComplet

        }).appendTo($details);

        const $phone = $('<small>');

        $('<i>', {

            class: 'fa fa-phone'

        }).appendTo($phone);

        $phone.append(

            document.createTextNode(
                ' ' + (
                    telephone || 'Aucun numéro renseigné'
                )
            )

        );

        $details.append($phone);

        /*
        |--------------------------------------------------------------------------
        | STATUT DE SÉLECTION
        |--------------------------------------------------------------------------
        */

        const $status = $('<span>', {

            class: 'community-member-status'
        });

        $('<i>', {

            class: 'fa fa-check'

        }).appendTo($status);

        $status.append(

            document.createTextNode(' Sélectionné')

        );

        /*
        |--------------------------------------------------------------------------
        | ASSEMBLAGE
        |--------------------------------------------------------------------------
        */

        $option.append(
            $checkContainer,
            $avatar,
            $details,
            $status
        );

        return $option;
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHER LE MESSAGE DES 2 CARACTÈRES
    |--------------------------------------------------------------------------
    */

    function actualiserMinimumRecherche($root, terme) {

        const $minimum = $root.find('[data-search-minimum]');

        const afficher = (
            terme.length > 0 &&
            terme.length < LONGUEUR_MINIMALE
        );

        $minimum.toggle(afficher);
    }

    /*
    |--------------------------------------------------------------------------
    | RECHERCHE AJAX
    | NOM ET PRÉNOM UNIQUEMENT
    |--------------------------------------------------------------------------
    */

    function effectuerRecherche($root) {

        const state = obtenirEtat($root);

        const $search = $root.find('[data-member-search]');

        const $list = $root.find('[data-member-results]');

        const $items = $root.find('[data-member-result-items]');

        const $counter = $root.find('[data-search-counter]');

        const $clear = $root.find('[data-clear-search]');

        const $loading = $root.find('[data-search-loading]');

        const $noResult = $root.find('[data-no-search-result]');

        const terme = String(
            $search.val() || ''
        ).trim();

        const url = $search.attr('data-search-url');

        /*
        |--------------------------------------------------------------------------
        | CONTRÔLE DE LA LONGUEUR
        |--------------------------------------------------------------------------
        */

        actualiserMinimumRecherche($root, terme);

        if (terme.length < LONGUEUR_MINIMALE) {

            $items.empty();

            $list.hide();

            $counter.hide();

            $loading.hide();

            $noResult.hide();

            $clear.toggle(Boolean(terme));

            $search.attr('aria-expanded', 'false');

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | INVALIDATION DE LA REQUÊTE PRÉCÉDENTE
        |--------------------------------------------------------------------------
        */

        if (state.rechercheXHR) {

            const ancienneXHR = state.rechercheXHR;

            state.rechercheXHR = null;

            ancienneXHR.abort();
        }

        const numeroRequete = ++state.derniereRequete;

        state.derniereRecherche = terme;

        /*
        |--------------------------------------------------------------------------
        | VÉRIFICATION DE L'URL
        |--------------------------------------------------------------------------
        */

        if (!url) {

            console.error(
                'CommunityStep5 : data-search-url est absent.'
            );

            $loading.hide();

            $list.hide();

            $search.attr('aria-expanded', 'false');

            afficherMessage(
                'La route de recherche des membres n’est pas configurée.',
                'error'
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | AFFICHAGE DU CHARGEMENT
        |--------------------------------------------------------------------------
        */

        $list.show();

        $loading.show();

        $noResult.hide();

        $items.empty();

        $counter.hide();

        $clear.show();

        $search.attr('aria-expanded', 'true');

        $list.attr('aria-busy', 'true');

        /*
        |--------------------------------------------------------------------------
        | REQUÊTE AJAX
        |--------------------------------------------------------------------------
        */

        const xhr = $.ajax({

            url: url,

            method: 'GET',

            dataType: 'json',

            data: {
                q: terme
            }
        });

        state.rechercheXHR = xhr;

        /*
        |--------------------------------------------------------------------------
        | SUCCÈS
        |--------------------------------------------------------------------------
        */

        xhr.done(function (response) {

            /*
             * Ignorer toute réponse obsolète.
             */

            if (numeroRequete !== state.derniereRequete) {
                return;
            }

            if (terme !== state.derniereRecherche) {
                return;
            }

            const membres = (
                response &&
                Array.isArray(response.data)
            ) ? response.data : [];

            $items.empty();

            membres.forEach(function (membre) {

                if (!membre || !membre.id) return;

                const $option = construireOption(
                    membre,
                    $root
                );

                $items.append($option);
            });

            $counter
                .text(membres.length + ' membre(s) trouvé(s)')
                .show();

            $noResult.toggle(membres.length === 0);
        });

        /*
        |--------------------------------------------------------------------------
        | ERREUR
        |--------------------------------------------------------------------------
        */

        xhr.fail(function (xhr, status) {

            if (status === 'abort') return;

            if (numeroRequete !== state.derniereRequete) {
                return;
            }

            $items.empty();

            $counter.hide();

            $noResult.hide();

            $list.hide();

            $search.attr('aria-expanded', 'false');

            let message = 'Impossible de récupérer les membres. Réessayez.';

            if (xhr.status === 401 || xhr.status === 403) {

                message = 'Vous n’êtes pas autorisé à rechercher ces membres.';

            } else if (xhr.status === 419) {

                message = 'Votre session a expiré. Actualisez la page.';
            }

            afficherMessage(message, 'error');
        });

        /*
        |--------------------------------------------------------------------------
        | FIN DE REQUÊTE
        |--------------------------------------------------------------------------
        */

        xhr.always(function () {

            /*
             * Ne jamais modifier le chargement d'une nouvelle requête.
             */

            if (state.rechercheXHR === xhr) {

                state.rechercheXHR = null;

                $loading.hide();

                $list.attr('aria-busy', 'false');
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | PROGRAMMER UNE RECHERCHE
    |--------------------------------------------------------------------------
    */

    function programmerRecherche($root) {

        const state = obtenirEtat($root);

        const $search = $root.find('[data-member-search]');

        const terme = String(
            $search.val() || ''
        ).trim();

        /*
         * Annuler immédiatement l'ancien timer et l'ancienne requête.
         * Cela évite qu'une réponse obsolète s'affiche pendant le délai.
         */

        annulerRecherche($root);

        state.derniereRecherche = terme;

        const $list = $root.find('[data-member-results]');

        const $items = $root.find('[data-member-result-items]');

        const $counter = $root.find('[data-search-counter]');

        const $loading = $root.find('[data-search-loading]');

        const $noResult = $root.find('[data-no-search-result]');

        const $clear = $root.find('[data-clear-search]');

        actualiserMinimumRecherche($root, terme);

        /*
        |--------------------------------------------------------------------------
        | SAISIE VIDE
        |--------------------------------------------------------------------------
        */

        if (!terme.length) {

            $items.empty();

            $list.hide();

            $counter.hide();

            $loading.hide();

            $noResult.hide();

            $clear.hide();

            $search.attr('aria-expanded', 'false');

            return;
        }

        $clear.show();

        /*
        |--------------------------------------------------------------------------
        | MOINS DE 2 CARACTÈRES
        |--------------------------------------------------------------------------
        */

        if (terme.length < LONGUEUR_MINIMALE) {

            $items.empty();

            $list.hide();

            $counter.hide();

            $loading.hide();

            $noResult.hide();

            $search.attr('aria-expanded', 'false');

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | DÉLAI AVANT RECHERCHE
        |--------------------------------------------------------------------------
        */

        $list.hide();

        $items.empty();

        $counter.hide();

        $loading.hide();

        $noResult.hide();

        $search.attr('aria-expanded', 'false');

        state.rechercheTimer = setTimeout(function () {

            /*
             * Vérifier que la saisie n'a pas changé.
             */

            if (
                String($search.val() || '').trim() !==
                state.derniereRecherche
            ) {
                return;
            }

            effectuerRecherche($root);

        }, DELAI_RECHERCHE);
    }

    /*
    |--------------------------------------------------------------------------
    | FERMER LES RÉSULTATS
    |--------------------------------------------------------------------------
    */

    function fermerResultats($root) {

        $root.find('[data-member-results]').hide();

        $root.find('[data-search-counter]').hide();

        $root.find('[data-member-search]')
            .attr('aria-expanded', 'false');
    }

    /*
    |--------------------------------------------------------------------------
    | EFFACER LA RECHERCHE
    |--------------------------------------------------------------------------
    */

    function effacerRecherche($root) {

        const state = obtenirEtat($root);

        const $search = $root.find('[data-member-search]');

        annulerRecherche($root);

        state.derniereRecherche = '';

        $search.val('');

        $root.find('[data-member-result-items]').empty();

        $root.find('[data-member-results]').hide();

        $root.find('[data-search-counter]').hide();

        $root.find('[data-search-loading]').hide();

        $root.find('[data-no-search-result]').hide();

        $root.find('[data-search-minimum]').hide();

        $root.find('[data-clear-search]').hide();

        $search
            .attr('aria-expanded', 'false')
            .trigger('focus');
    }

    /*
    |--------------------------------------------------------------------------
    | INVITATION PAR TÉLÉPHONE
    |--------------------------------------------------------------------------
    */

    function ajouterInvitationTelephone($root) {

        const $input = $root.find('[data-invite-phone]');

        const numero = String(
            $input.val() || ''
        )
            .trim()
            .replace(/[\s().-]/g, '');

        /*
        |--------------------------------------------------------------------------
        | VALIDATION DU FORMAT INTERNATIONAL
        |--------------------------------------------------------------------------
        */

        if (!/^\+[1-9]\d{7,14}$/.test(numero)) {

            afficherMessage(
                'Saisissez un numéro international valide, par exemple +241 07 00 00 00.',
                'warning'
            );

            $input.trigger('focus');

            return;
        }

        const numeroNormalise = normaliserNumero(numero);

        /*
        |--------------------------------------------------------------------------
        | DOUBLONS DANS LES INVITATIONS EXTERNES
        |--------------------------------------------------------------------------
        */

        let invitationExiste = false;

        $root.find('.community-phone-chip').each(function () {

            const existant = normaliserNumero(
                $(this).attr('data-phone')
            );

            if (existant === numeroNormalise) {

                invitationExiste = true;

                return false;
            }
        });

        if (invitationExiste) {

            afficherMessage(
                'Ce numéro a déjà été ajouté.',
                'warning'
            );

            $input.trigger('focus');

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | DOUBLONS AVEC LES PARTICIPANTS SÉLECTIONNÉS
        |--------------------------------------------------------------------------
        */

        const state = obtenirEtat($root);

        const membreDejaSelectionne = Object.values(
            state.participants
        ).some(function (membre) {

            return membre.telephone === numeroNormalise;
        });

        if (membreDejaSelectionne) {

            afficherMessage(
                'Cette personne est déjà sélectionnée parmi les participants.',
                'warning'
            );

            $input.trigger('focus');

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | CRÉATION DE LA PASTILLE
        |--------------------------------------------------------------------------
        */

        const $chip = $('<div>', {

            class: 'community-phone-chip',

            'data-phone': numeroNormalise
        });

        $('<span>', {

            text: numero

        }).appendTo($chip);

        /*
         * Champ transmis au contrôleur.
         */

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

        $root.find('[data-phone-invitations]')
            .append($chip);

        $input.val('').trigger('focus');
    }

    /*
    |--------------------------------------------------------------------------
    | INITIALISATION DU COMPOSANT
    |--------------------------------------------------------------------------
    */

    function initialiserComposant(element) {

        const $root = $(element);

        if (!$root.length) return;

        obtenirEtat($root);

        actualiserSelection($root);

        /*
         * Synchroniser le canal sélectionné.
         */

        $root.find('.community-channel-option')
            .removeClass('selected');

        $root.find(
            'input[name="canal_invitation"]:checked'
        )
            .closest('.community-channel-option')
            .addClass('selected');

        /*
         * Initialiser les éléments de recherche.
         */

        const terme = String(
            $root.find('[data-member-search]').val() || ''
        ).trim();

        actualiserMinimumRecherche($root, terme);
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

    /*
    |--------------------------------------------------------------------------
    | RECHERCHE
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'input' + NS,
        ROOT + ' [data-member-search]',
        function () {

            programmerRecherche(
                $(this).closest(ROOT)
            );
        }
    );

    /*
    |--------------------------------------------------------------------------
    | EFFACER LA RECHERCHE
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click' + NS,
        ROOT + ' [data-clear-search]',
        function (event) {

            event.preventDefault();

            effacerRecherche(
                $(this).closest(ROOT)
            );
        }
    );

    /*
    |--------------------------------------------------------------------------
    | SÉLECTIONNER OU DÉSÉLECTIONNER UN MEMBRE
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'change' + NS,
        ROOT + ' [data-member-checkbox]',
        function () {

            const $checkbox = $(this);

            const $root = $checkbox.closest(ROOT);

            const $option = $checkbox.closest(
                '[data-member-option]'
            );

            const id = String(
                $option.attr('data-member-id') || ''
            );

            if ($checkbox.is(':checked')) {

                ajouterParticipant($root, {

                    id: id,

                    nom: $option.attr('data-member-name'),

                    telephone: $option.attr('data-member-phone')
                });

            } else {

                retirerParticipant($root, id);
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | RETIRER UN PARTICIPANT
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click' + NS,
        ROOT + ' [data-remove-member]',
        function (event) {

            event.preventDefault();

            const $root = $(this).closest(ROOT);

            retirerParticipant(
                $root,
                $(this).attr('data-remove-member')
            );
        }
    );

    /*
    |--------------------------------------------------------------------------
    | TOUT DÉSÉLECTIONNER
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click' + NS,
        ROOT + ' [data-clear-selected]',
        function (event) {

            event.preventDefault();

            const $root = $(this).closest(ROOT);

            const state = obtenirEtat($root);

            state.participants = Object.create(null);

            actualiserSelection($root);
        }
    );

    /*
    |--------------------------------------------------------------------------
    | AJOUTER UN NUMÉRO EXTERNE
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | AJOUTER UN NUMÉRO AVEC ENTRÉE
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | RETIRER UNE INVITATION TÉLÉPHONIQUE
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click' + NS,
        ROOT + ' [data-remove-phone]',
        function (event) {

            event.preventDefault();

            $(this)
                .closest('.community-phone-chip')
                .remove();
        }
    );

    /*
    |--------------------------------------------------------------------------
    | CANAL D'INVITATION
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | FERMER LES RÉSULTATS EN CLIQUANT AILLEURS
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click' + NS,
        function (event) {

            if ($(event.target).closest(ROOT).length) {
                return;
            }

            $(ROOT).each(function () {

                fermerResultats($(this));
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

            const $element = $(element);

            const $root = $element.closest(ROOT);

            if ($root.length) {

                effectuerRecherche($root);
            }
        },

        clear: function (element) {

            const $element = $(element);

            const $root = $element.closest(ROOT);

            if ($root.length) {

                effacerRecherche($root);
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

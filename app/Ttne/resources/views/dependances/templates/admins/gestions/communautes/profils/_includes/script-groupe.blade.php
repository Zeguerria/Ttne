
/* ==========================================================
   MODULE GROUPES — DONNÉES, ANNUAIRE, FAVORI,
   SÉLECTION, SYNCHRONISATION ET AFFICHAGE
========================================================== */


/* ==========================================================
   3. GROUPES RÉCUPÉRÉS DEPUIS LARAVEL
========================================================== */

const groupesBruts = @json($groupesAccessibles ?? []);

const groupesLaravel = (
    Array.isArray(groupesBruts)
        ? groupesBruts
        : Object.values(groupesBruts || {})
).map(function (groupe) {

    const createurId = Number(groupe.createur_id || 0);
    const utilisateurId = Number(@json(auth()->id()));

    return {
        id: Number(groupe.id),
        name: groupe.nom || 'Groupe sans nom',
        description: groupe.description || '',
        members: Number(
            groupe.membres_count ??
            groupe.nombre_membres ??
            0
        ),

        status: groupe.statut
            ? (
                groupe.statut.libelle ||
                groupe.statut.nom ||
                'Non défini'
            )
            : 'Non défini',

        statusCode: groupe.statut?.code || '',

        amount: Number(
            groupe.montant_cotisation || 0
        ).toLocaleString('fr-FR'),

        period: groupe.periodicite
            ? (
                groupe.periodicite.nom ||
                groupe.periodicite.libelle ||
                'Non définie'
            )
            : 'Non définie',

        activity: '—',
        unread: 0,

        role: createurId === utilisateurId
            ? 'Créateur'
            : 'Membre',

        icon: groupe.icone || 'fa-users'
    };
});


/* ==========================================================
   3.1. INDEX DES GROUPES
========================================================== */

const groups = Object.fromEntries(
    groupesLaravel.map(group => [
        String(group.id),
        group
    ])
);

const groupIds = Object.keys(groups);


/* ==========================================================
   3.2. GROUPE FAVORI ENREGISTRÉ PAR LARAVEL
========================================================== */

const groupeFavoriInitial = @json($groupeFavoriId ?? null);

let favoriteGroupId = groupeFavoriInitial
    ? String(groupeFavoriInitial)
    : null;


/*
|--------------------------------------------------------------------------
| Vérification du favori reçu depuis Laravel
|--------------------------------------------------------------------------
*/

if (
    !favoriteGroupId ||
    !groups[favoriteGroupId] ||
    groups[favoriteGroupId].statusCode !== 'S-G-ACTIF'
) {
    favoriteGroupId = null;
}


/* ==========================================================
   3.3. GROUPE ACTUELLEMENT OUVERT
========================================================== */

/*
|--------------------------------------------------------------------------
| Le groupe ouvert est initialisé avec le favori.
| Aucun premier groupe actif n'est choisi automatiquement.
|--------------------------------------------------------------------------
*/

let selectedGroupId = favoriteGroupId;

let selectedGroupTab = 'group-discussions';
let selectedChatFilter = 'all';
let replyTargetId = null;
let selectedMember = null;


/* ==========================================================
   4. ANNUAIRE DES GROUPES
========================================================== */

let groupSearchTerm = '';
let groupStatusFilter = 'all';
let groupSortMode = 'activity';
let favoritesOnly = false;


/* ==========================================================
   4.1. OUTILS DE STATUT
========================================================== */

function getGroupStatusLabel(group) {

    const statuses = {
        'S-G-BROUILLON': 'En préparation',
        'S-G-ACTIF': 'Actif',
        'S-G-SUSPENDU': 'Suspendu',
        'S-G-TERMINE': 'Terminé'
    };

    return statuses[group.statusCode]
        || group.status
        || 'Non défini';
}


function isFavoriteGroup(groupId) {
    return favoriteGroupId === String(groupId);
}


function isGroupOperational(group) {
    return !!group && group.statusCode === 'S-G-ACTIF';
}


/* ==========================================================
   4.2. CONFIGURATION DE LA ROUTE FAVORI
========================================================== */

const favoriteUrl = @json(
    \Illuminate\Support\Facades\Route::has('GRP-UTIL-FAVORI')
        ? route('GRP-UTIL-FAVORI')
        : null
);


function obtenirJetonCsrf() {

    return document.querySelector(
        'meta[name="csrf-token"]'
    )?.content || '';

}


/* ==========================================================
   4.3. SYNCHRONISATION DE L'INTERFACE
========================================================== */

function synchroniserFavoriInterface() {

    /* CARTES MES TONTINES */

    $$('[data-group-card]').forEach(card => {

        const id = String(card.dataset.groupId || '');
        const isFavorite = isFavoriteGroup(id);

        card.dataset.isFavorite = isFavorite ? '1' : '0';

        const head = card.querySelector('.p-group-head');

        if (!head) return;

        let badges = head.querySelector('.p-group-badges');

        if (!badges) {
            badges = element('div', 'p-group-badges');
            head.appendChild(badges);
        }

        badges.querySelector('[data-favorite-badge]')?.remove();

        if (isFavorite) {

            const badge = element(
                'span',
                'p-badge p-badge-cyan'
            );

            badge.dataset.favoriteBadge = '';

            badge.append(
                element('i', 'fa fa-star'),
                document.createTextNode(' Groupe favori')
            );

            badges.appendChild(badge);
        }
    });


    /* BOUTONS DE FAVORI */

    $$('[data-favorite-group]').forEach(button => {

        const id = String(button.dataset.favoriteGroup || '');
        const isFavorite = isFavoriteGroup(id);

        button.dataset.favoriteCurrent = isFavorite ? '1' : '0';

        button.setAttribute(
            'aria-pressed',
            isFavorite ? 'true' : 'false'
        );

        button.disabled = isFavorite;

        button.classList.toggle(
            'p-btn-favorite-active',
            isFavorite
        );

        button.classList.toggle(
            'p-btn-favorite',
            !isFavorite
        );

        const icon = button.querySelector('i');

        if (icon) {
            icon.className = 'fa ' + (
                isFavorite ? 'fa-star' : 'fa-star-o'
            );
        }

        const label = button.querySelector('[data-favorite-label]');

        if (label) {
            label.textContent = isFavorite
                ? 'Groupe favori'
                : 'Définir comme favori';
        }
    });


    /* BOUTON FILTRE FAVORI */

    const favoriteFilter = $('#groupFavoritesOnly');

    if (favoriteFilter) {

        favoriteFilter.classList.toggle(
            'active',
            favoritesOnly
        );

        favoriteFilter.setAttribute(
            'aria-pressed',
            String(favoritesOnly)
        );
    }

    renderGroupDirectory();
}


/* ==========================================================
   4.4. ENREGISTRER UN GROUPE COMME FAVORI
========================================================== */

async function choisirGroupeFavori(groupeId, button = null) {

    const id = String(groupeId || '');
    const group = groups[id];

    if (!group) {
        showLocalNotice(
            'Ce groupe ne figure pas parmi vos groupes accessibles.'
        );
        return;
    }

    if (!isGroupOperational(group)) {
        showLocalNotice(
            'Seuls les groupes actifs peuvent être sélectionnés comme favoris.'
        );
        return;
    }

    if (isFavoriteGroup(id)) {
        showLocalNotice(
            'Ce groupe est déjà votre groupe favori.'
        );
        return;
    }

    if (!favoriteUrl) {
        showLocalNotice(
            'La route de sélection du groupe favori est introuvable.'
        );
        console.error('Route GRP-UTIL-FAVORI introuvable.');
        return;
    }

    if (button?.dataset.processing === '1') return;

    const csrfToken = obtenirJetonCsrf();

    if (!csrfToken) {
        showLocalNotice(
            'Le jeton de sécurité est introuvable. Rechargez la page.'
        );
        return;
    }

    if (button) {
        button.dataset.processing = '1';
        button.disabled = true;
        button.classList.add('loading');
    }

    try {

        const response = await fetch(favoriteUrl, {
            method: 'POST',
            credentials: 'same-origin',

            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },

            body: JSON.stringify({
                groupe_id: Number(id)
            })
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok || !result.success) {

            if (response.status === 401) {
                throw new Error(
                    'Votre session a expiré. Veuillez vous reconnecter.'
                );
            }

            if (response.status === 419) {
                throw new Error(
                    'Votre session de sécurité a expiré. Rechargez la page.'
                );
            }

            throw new Error(
                result.message ||
                'Impossible de modifier votre groupe favori.'
            );
        }

        const nouveauFavoriId = result.groupe?.id;

        if (!nouveauFavoriId) {
            throw new Error(
                'Le serveur n’a pas retourné le groupe favori.'
            );
        }

        const nouveauId = String(nouveauFavoriId);

        if (
            !groups[nouveauId] ||
            !isGroupOperational(groups[nouveauId])
        ) {
            throw new Error(
                'Le groupe retourné par le serveur n’est pas accessible.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Mise à jour locale après confirmation du serveur
        |--------------------------------------------------------------------------
        */

        favoriteGroupId = nouveauId;

        /*
         * Le nouveau favori devient immédiatement le groupe ouvert.
         */
        selectedGroupId = nouveauId;

        replyTargetId = null;

        synchroniserFavoriInterface();

        updateGroupSelectors();
        updateGroupInformation();

        resetReplyIndicator();

        renderCurrentGroup();

        openGroupTab('group-discussions');

        renderAllMembers();
        renderPersonalFinance();
        renderAllProposals();

        /*
         * On ouvre directement l'espace du nouveau favori.
         */
        openView('profile-group-chat');

        showLocalNotice(
            result.message ||
            'Votre groupe favori a été mis à jour.'
        );

    } catch (error) {

        console.error(
            'Erreur lors du changement de groupe favori :',
            error
        );

        showLocalNotice(
            error.message ||
            'Une erreur est survenue lors de la sélection du favori.'
        );

    } finally {

        if (button) {

            delete button.dataset.processing;

            button.classList.remove('loading');

            button.disabled = isFavoriteGroup(id);
        }
    }
}


/* ==========================================================
   4.5. AFFICHAGE DE L'ANNUAIRE
========================================================== */

function renderGroupDirectory() {

    const container = $('#groupDirectoryList');

    if (!container) return;

    container.replaceChildren();

    let list = Object.values(groups).filter(group => {

        const search = groupSearchTerm.toLowerCase();

        const matchesSearch =
            group.name.toLowerCase().includes(search) ||
            group.description.toLowerCase().includes(search);

        let matchesStatus = true;

        if (groupStatusFilter === 'active') {
            matchesStatus = group.statusCode === 'S-G-ACTIF';
        }

        if (groupStatusFilter === 'suspended') {
            matchesStatus = group.statusCode === 'S-G-SUSPENDU';
        }

        if (groupStatusFilter === 'finished') {
            matchesStatus = group.statusCode === 'S-G-TERMINE';
        }

        const matchesFavorite =
            !favoritesOnly || isFavoriteGroup(group.id);

        return matchesSearch && matchesStatus && matchesFavorite;
    });


    /* TRI */

    if (groupSortMode === 'alphabetical') {

        list.sort((a, b) =>
            a.name.localeCompare(b.name, 'fr')
        );

    } else if (groupSortMode === 'unread') {

        list.sort((a, b) =>
            b.unread - a.unread
        );

    } else if (groupSortMode === 'members') {

        list.sort((a, b) =>
            b.members - a.members
        );

    } else {

        list.sort((a, b) =>
            Number(b.id) - Number(a.id)
        );
    }


    /* AUCUN RÉSULTAT */

    if (!list.length) {

        emptyState(
            container,
            'fa-users',
            'Aucun groupe trouvé',
            favoritesOnly && !favoriteGroupId
                ? 'Vous n’avez pas encore défini de groupe favori.'
                : favoritesOnly
                    ? 'Aucun groupe favori ne correspond à votre recherche.'
                    : 'Modifiez votre recherche ou vos filtres.'
        );

        return;
    }


    /* CARTES */

    list.forEach(group => {

        const id = String(group.id);
        const isFavorite = isFavoriteGroup(id);
        const isActive = isGroupOperational(group);

        const card = element(
            'article',
            'p-directory-card' +
            (id === selectedGroupId ? ' active' : '') +
            (isFavorite ? ' favorite' : '')
        );

        card.dataset.groupId = id;

        const top = element('div', 'p-directory-card-top');

        const identity = element('div', 'p-directory-title');

        identity.append(
            element('h4', '', group.name),
            element('small', '', group.role)
        );

        const status = element(
            'span',
            'p-badge ' + (
                isActive ? 'p-badge-green' : 'p-badge-orange'
            ),
            getGroupStatusLabel(group)
        );

        top.append(identity, status);

        const description = element(
            'p',
            '',
            group.description || 'Aucune description.'
        );

        const metadata = element('div', 'p-group-meta');

        metadata.append(
            element('span', '', group.members + ' membres'),
            element('span', '', group.amount + ' FCFA'),
            element('span', '', group.period)
        );

        const activity = element(
            'small',
            'p-muted',
            'Activité : ' + group.activity
        );

        const actions = element('div', 'p-directory-actions');

        const favoriteButton = element(
            'button',
            'p-favorite-btn',
            isFavorite ? '★ Favori' : '☆ Ajouter aux favoris'
        );

        favoriteButton.type = 'button';
        favoriteButton.dataset.favoriteGroup = id;
        favoriteButton.setAttribute(
            'aria-pressed',
            String(isFavorite)
        );
        favoriteButton.disabled = isFavorite;

        const selectButton = element(
            'button',
            'p-btn p-btn-sm p-btn-primary',
            isActive ? 'Ouvrir le groupe' : 'Consulter le groupe'
        );

        selectButton.type = 'button';
        selectButton.dataset.openGroup = id;

        actions.append(favoriteButton, selectButton);

        card.append(
            top,
            description,
            metadata,
            activity,
            actions
        );

        container.appendChild(card);
    });
}


/* ==========================================================
   4.6. FILTRES DE L'ANNUAIRE
========================================================== */

const groupSearch = $('#groupDirectorySearch');
const groupStatusSelect = $('#groupDirectoryFilter');
const groupSortSelect = $('#groupDirectorySort');
const favoritesCheckbox = $('#groupFavoritesOnly');


groupSearch?.addEventListener('input', function () {
    groupSearchTerm = this.value.trim();
    renderGroupDirectory();
});


groupStatusSelect?.addEventListener('change', function () {
    groupStatusFilter = this.value;
    renderGroupDirectory();
});


groupSortSelect?.addEventListener('change', function () {
    groupSortMode = this.value;
    renderGroupDirectory();
});


/*
|--------------------------------------------------------------------------
| Le filtre favori est un bouton, pas une checkbox.
|--------------------------------------------------------------------------
*/

favoritesCheckbox?.addEventListener('click', function () {

    favoritesOnly = !favoritesOnly;

    this.classList.toggle('active', favoritesOnly);

    this.setAttribute(
        'aria-pressed',
        String(favoritesOnly)
    );

    renderGroupDirectory();
});


/* ==========================================================
   4.7. CLICS DANS L'ANNUAIRE
========================================================== */

const groupDirectory = $('#groupDirectoryList');

groupDirectory?.addEventListener('click', function (event) {

    const target = event.target;

    if (!(target instanceof Element)) return;

    const favoriteButton = target.closest('[data-favorite-group]');

    if (favoriteButton) {

        choisirGroupeFavori(
            favoriteButton.dataset.favoriteGroup,
            favoriteButton
        );

        return;
    }

    const openButton = target.closest('[data-open-group]');

    if (openButton) {

        selectGroup(
            openButton.dataset.openGroup,
            true
        );
    }
});


/* ==========================================================
   4.8. CLICS SUR LES CARTES MES TONTINES
========================================================== */

document.addEventListener('click', function (event) {

    const target = event.target;

    if (!(target instanceof Element)) return;

    const favoriteButton = target.closest(
        '[data-group-card] [data-favorite-group]'
    );

    if (!favoriteButton) return;

    event.preventDefault();
    event.stopPropagation();

    choisirGroupeFavori(
        favoriteButton.dataset.favoriteGroup,
        favoriteButton
    );
});


/* ==========================================================
   5. SÉLECTION ET SYNCHRONISATION DU GROUPE
========================================================== */

const operationalSelectors = [
    '#groupSelector',
    '#memberGroupSelector',
    '#financeGroupSelector',
    '#proposalGroupSelector'
];


/* ==========================================================
   5.1. MISE À JOUR DES SÉLECTEURS
========================================================== */

function updateGroupSelectors() {

    operationalSelectors.forEach(selector => {

        const select = $(selector);

        if (!select) return;

        if (
            selectedGroupId &&
            Array.from(select.options).some(
                option => option.value === selectedGroupId
            )
        ) {
            select.value = selectedGroupId;
        } else {
            select.value = '';
        }
    });
}


/* ==========================================================
   5.2. INFORMATIONS DU GROUPE
========================================================== */

function updateGroupInformation() {

    const group = selectedGroupId
        ? groups[selectedGroupId]
        : null;

    const values = group
        ? {
            '#selectedGroupName': group.name,
            '#selectedGroupDescription': group.description,
            '#selectedGroupMembers': group.members,
            '#selectedGroupStatus': getGroupStatusLabel(group),
            '#selectedGroupAmount': group.amount,
            '#selectedGroupPeriod': group.period
        }
        : {
            '#selectedGroupName': 'Aucun groupe sélectionné',
            '#selectedGroupDescription': 'Choisissez un groupe actif pour commencer.',
            '#selectedGroupMembers': '0',
            '#selectedGroupStatus': 'Aucun groupe',
            '#selectedGroupAmount': '—',
            '#selectedGroupPeriod': '—'
        };

    Object.entries(values).forEach(([selector, value]) => {

        const node = $(selector);

        if (node) node.textContent = value ?? '';
    });
}


/* ==========================================================
   5.3. SÉLECTIONNER UN GROUPE POUR L'OUVRIR
========================================================== */

function selectGroup(groupId, navigate = true) {

    const id = String(groupId || '');
    const group = groups[id];

    if (!group) {
        showLocalNotice(
            'Ce groupe ne figure pas parmi vos groupes accessibles.'
        );
        return;
    }

    /*
     * Cette sélection ne change jamais le favori enregistré.
     */
    selectedGroupId = id;

    replyTargetId = null;

    updateGroupSelectors();
    updateGroupInformation();

    resetReplyIndicator();
    renderGroupDirectory();

    if (!isGroupOperational(group)) {

        showLocalNotice(
            'Ce groupe est « ' +
            getGroupStatusLabel(group) +
            ' ». Son espace opérationnel n’est pas accessible.'
        );

        if (navigate) {
            openView('profile-overview');
        }

        return;
    }

    renderCurrentGroup();
    openGroupTab('group-discussions');

    if (navigate) {
        openView('profile-group-chat');
    }
}


/* ==========================================================
   5.4. CHANGEMENT DE GROUPE DEPUIS LES SÉLECTEURS
========================================================== */

operationalSelectors.forEach(selector => {

    const select = $(selector);

    if (!select) return;

    select.addEventListener('change', function () {

        const group = groups[String(this.value)];

        if (!isGroupOperational(group)) {

            this.value = selectedGroupId || '';

            showLocalNotice(
                'Seuls les groupes actifs peuvent être ouverts.'
            );

            return;
        }

        selectGroup(this.value, false);

        if (selector === '#memberGroupSelector') {
            renderAllMembers();
        }

        if (selector === '#financeGroupSelector') {
            renderPersonalFinance();
        }

        if (selector === '#proposalGroupSelector') {
            renderAllProposals();
        }
    });
});


/* ==========================================================
   5.5. ACCÈS DEPUIS MES TONTINES
========================================================== */

$$('[data-select-group]').forEach(button => {

    button.addEventListener('click', function () {

        selectGroup(
            this.dataset.selectGroup,
            true
        );
    });
});


/* ==========================================================
   6. SOUS-ONGLETS DU GROUPE
========================================================== */

function openGroupTab(tabId) {

    const target = document.getElementById(tabId);

    if (
        !target ||
        !target.classList.contains('p-group-subview')
    ) {
        return;
    }

    const group = selectedGroupId
        ? groups[selectedGroupId]
        : null;

    if (!isGroupOperational(group)) {

        showLocalNotice(
            'Cet espace est réservé aux groupes actifs.'
        );

        return;
    }

    selectedGroupTab = tabId;

    $$('.p-group-subview').forEach(view => {
        view.classList.toggle('active', view === target);
    });

    $$('.p-group-tab').forEach(button => {
        button.classList.toggle(
            'active',
            button.dataset.groupTab === tabId
        );
    });

    if (tabId === 'group-discussions') renderMessages();
    if (tabId === 'group-members') renderGroupMembers();
    if (tabId === 'group-proposals') renderGroupProposals();
    if (tabId === 'group-finance') renderGroupFinance();
}


$$('.p-group-tab[data-group-tab]').forEach(button => {

    button.addEventListener('click', function () {
        openGroupTab(this.dataset.groupTab);
    });
});


$$('[data-open-group-tab]').forEach(button => {

    button.addEventListener('click', function () {
        openGroupTab(this.dataset.openGroupTab);
    });
});


/* ==========================================================
   7. MINI-MEMBRES ET AFFICHAGE DU GROUPE
========================================================== */

function renderMiniMembers() {

    const container = $('#chatMiniMembers');

    if (!container) return;

    container.replaceChildren();

    const members = (
        membersByGroup[selectedGroupId] || []
    ).slice(0, 5);

    members.forEach(member => {

        const row = element('div', 'p-mini-member');

        const avatar = element(
            'div',
            'p-mini-avatar',
            initials(member.name)
        );

        const identity = element('div');

        appendText(identity, 'strong', '', member.name);
        appendText(identity, 'small', '', member.role);

        row.append(avatar, identity);

        container.appendChild(row);
    });
}


/* ==========================================================
   7.1. AFFICHAGE DE L'ESPACE DU GROUPE
========================================================== */

function renderCurrentGroup() {

    const group = selectedGroupId
        ? groups[selectedGroupId]
        : null;

    if (!group) {

        [
            '#groupMessages',
            '#groupMemberGrid',
            '#proposalList',
            '#financeTable',
            '#chatMiniMembers'
        ].forEach(selector => {

            const container = $(selector);

            if (container) {
                emptyState(
                    container,
                    'fa-users',
                    'Aucun groupe sélectionné',
                    'Définissez un groupe favori ou choisissez un groupe actif pour afficher cet espace.'
                );
            }
        });

        return;
    }

    if (!isGroupOperational(group)) {

        showLocalNotice(
            'Cet espace est indisponible tant que le groupe n’est pas actif.'
        );

        return;
    }

    updateGroupInformation();

    renderMessages();
    renderMiniMembers();
    renderGroupMembers();
    renderGroupProposals();
    renderGroupFinance();
}


/* ==========================================================
   8. INITIALISATION DU MODULE GROUPES
========================================================== */

function initialiserModuleGroupes() {

    /*
     * Le groupe ouvert est obligatoirement le favori Laravel.
     * Aucun premier groupe actif n'est choisi automatiquement.
     */

    selectedGroupId = favoriteGroupId;

    if (
        !selectedGroupId ||
        !groups[selectedGroupId] ||
        !isGroupOperational(groups[selectedGroupId])
    ) {
        selectedGroupId = null;
    }

    updateGroupSelectors();
    updateGroupInformation();

    synchroniserFavoriInterface();

    if (!selectedGroupId) {

        renderCurrentGroup();

        /*
         * On garde l'espace vide tant que l'utilisateur
         * n'a pas défini de favori ou choisi un groupe.
         */

        return;
    }

    renderCurrentGroup();

    openGroupTab('group-discussions');

    renderAllMembers();
    renderPersonalFinance();
    renderAllProposals();
}

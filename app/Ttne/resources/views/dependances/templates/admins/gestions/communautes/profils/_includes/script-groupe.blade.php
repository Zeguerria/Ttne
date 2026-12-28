{{-- ==========================================================
    MODULE GROUPES — DONNÉES, ANNUAIRE, SÉLECTION ET AFFICHAGE
========================================================== --}}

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
        members: Number(groupe.membres_count || 0),

        status: groupe.statut
            ? (groupe.statut.libelle || groupe.statut.nom || 'Non défini')
            : 'Non défini',

        statusCode: groupe.statut
            ? (groupe.statut.code || '')
            : '',

        amount: Number(groupe.montant_cotisation || 0)
            .toLocaleString('fr-FR'),

        period: groupe.periodicite
            ? (groupe.periodicite.nom || groupe.periodicite.libelle || 'Non définie')
            : 'Non définie',

        activity: '—',
        unread: 0,
        role: createurId === utilisateurId ? 'Créateur' : 'Membre',
        icon: groupe.icone || 'fa-users'
    };
});

const groups = Object.fromEntries(
    groupesLaravel.map(function (group) {
        return [String(group.id), group];
    })
);

const groupIds = Object.keys(groups);

const firstActiveGroup = groupesLaravel.find(function (group) {
    return group.statusCode === 'S-G-ACTIF';
});

let selectedGroupId = firstActiveGroup
    ? String(firstActiveGroup.id)
    : (groupIds[0] || null);

let selectedGroupTab = 'group-discussions';
let selectedChatFilter = 'all';
let replyTargetId = null;
let selectedMember = null;


/* ==========================================================
   4. ANNUAIRE DES GROUPES
========================================================== */

let favoriteGroups = [];
let groupSearchTerm = '';
let groupStatusFilter = 'all';
let groupSortMode = 'activity';
let favoritesOnly = false;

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
            !favoritesOnly ||
            favoriteGroups.includes(String(group.id));

        return matchesSearch && matchesStatus && matchesFavorite;
    });

    if (groupSortMode === 'alphabetical') {
        list.sort((a, b) => a.name.localeCompare(b.name, 'fr'));

    } else if (groupSortMode === 'unread') {
        list.sort((a, b) => b.unread - a.unread);

    } else if (groupSortMode === 'members') {
        list.sort((a, b) => b.members - a.members);

    } else {
        list.sort((a, b) => Number(b.id) - Number(a.id));
    }

    if (!list.length) {
        emptyState(
            container,
            'fa-users',
            'Aucun groupe trouvé',
            'Modifiez votre recherche ou vos filtres.'
        );

        return;
    }

    list.forEach(group => {
        const id = String(group.id);
        const isFavorite = favoriteGroups.includes(id);
        const isActive = group.statusCode === 'S-G-ACTIF';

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
            isFavorite ? 'true' : 'false'
        );

        const selectButton = element(
            'button',
            'p-btn p-btn-sm p-btn-primary',
            isActive ? 'Ouvrir le groupe' : 'Consulter le groupe'
        );

        selectButton.type = 'button';
        selectButton.dataset.openGroup = id;

        actions.append(favoriteButton, selectButton);

        card.append(top, description, metadata, activity, actions);
        container.appendChild(card);
    });
}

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

favoritesCheckbox?.addEventListener('change', function () {
    favoritesOnly = this.checked;
    renderGroupDirectory();
});

const groupDirectory = $('#groupDirectoryList');

groupDirectory?.addEventListener('click', function (event) {
    const target = event.target;

    if (!(target instanceof Element)) return;

    const favoriteButton = target.closest('[data-favorite-group]');

    if (favoriteButton) {
        const id = String(favoriteButton.dataset.favoriteGroup);

        if (favoriteGroups.includes(id)) {
            favoriteGroups = favoriteGroups.filter(item => item !== id);
        } else {
            favoriteGroups.push(id);
        }

        renderGroupDirectory();
        return;
    }

    const openButton = target.closest('[data-open-group]');

    if (openButton) {
        selectGroup(openButton.dataset.openGroup, true);
    }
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

function isGroupOperational(group) {
    return !!group && group.statusCode === 'S-G-ACTIF';
}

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
        }
    });
}

function updateGroupInformation() {
    const group = groups[selectedGroupId];

    if (!group) return;

    const values = {
        '#selectedGroupName': group.name,
        '#selectedGroupDescription': group.description,
        '#selectedGroupMembers': group.members,
        '#selectedGroupStatus': getGroupStatusLabel(group),
        '#selectedGroupAmount': group.amount,
        '#selectedGroupPeriod': group.period
    };

    Object.entries(values).forEach(([selector, value]) => {
        const node = $(selector);

        if (node) {
            node.textContent = value ?? '';
        }
    });
}

function selectGroup(groupId, navigate = true) {
    const id = String(groupId);
    const group = groups[id];

    if (!group) {
        showLocalNotice(
            'Ce groupe ne figure pas parmi vos groupes accessibles.'
        );

        return;
    }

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

$$('[data-select-group]').forEach(button => {
    button.addEventListener('click', function () {
        selectGroup(this.dataset.selectGroup, true);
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

    const group = groups[selectedGroupId];

    if (!isGroupOperational(group)) {
        showLocalNotice('Cet espace est réservé aux groupes actifs.');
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

function renderCurrentGroup() {
    const group = groups[selectedGroupId];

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
                    'Vous ne disposez actuellement d’aucun groupe actif à afficher.'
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
    updateGroupSelectors();
    updateGroupInformation();
    renderGroupDirectory();

    if (
        selectedGroupId &&
        isGroupOperational(groups[selectedGroupId])
    ) {
        renderCurrentGroup();
        openGroupTab('group-discussions');

        renderAllMembers();
        renderPersonalFinance();
        renderAllProposals();

    } else {
        renderCurrentGroup();
    }
}

<style>

/* ==========================================================
   COMMUNAUTÉ — ÉTAPE 5
   MULTI-SELECT ET INVITATIONS
   Bootstrap 4 — Font Awesome 4.7
========================================================== */

.steep-5 {
    --step5-bg: #080708;
    --step5-panel: #111013;
    --step5-panel-light: #19171b;
    --step5-border: rgba(255,255,255,.09);
    --step5-text: #fffdfd;
    --step5-muted: #848283;
    --step5-cyan: #00d9ef;
    --step5-red: #a31621;
    --step5-green: #20c997;

    color: var(--step5-text);
}

.steep-5 *,
.steep-5 *::before,
.steep-5 *::after {
    box-sizing: border-box;
}

/* ==========================================================
   PANNEAUX
========================================================== */

.steep-5 .community-member-selector,
.steep-5 .community-selection-panel,
.steep-5 .community-external-invitation,
.steep-5 .community-invitation-channel {
    position: relative;
    width: 100%;
    min-width: 0;
    padding: 20px;
    background: var(--step5-panel);
    border: 1px solid var(--step5-border);
    border-radius: 15px;
}

.steep-5 .community-selection-panel {
    margin-top: 20px;
    background: rgba(255,255,255,.018);
}

/* ==========================================================
   TITRES
========================================================== */

.steep-5 .community-selector-heading,
.steep-5 .community-selection-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 17px;
}

.steep-5 .community-selector-heading > div,
.steep-5 .community-selection-header > div {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.steep-5 .community-selector-heading i,
.steep-5 .community-selection-header > div > i {
    color: var(--step5-cyan);
    font-size: 17px;
}

.steep-5 .community-selector-heading strong,
.steep-5 .community-selection-header strong {
    color: var(--step5-text);
    font-size: 14px;
    font-weight: 700;
}

.steep-5 .community-selector-heading > small {
    color: var(--step5-muted);
    font-size: 11px;
}

/* ==========================================================
   BARRE DE RECHERCHE
========================================================== */

.steep-5 .community-search-box {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
    min-width: 0;
    height: 52px;
    padding: 0 45px 0 43px;
    background: #090809;
    border: 1px solid rgba(0,217,239,.20);
    border-radius: 10px;
    transition: border-color .25s, box-shadow .25s;
}

.steep-5 .community-search-box:focus-within {
    border-color: var(--step5-cyan);
    box-shadow:
        0 0 0 3px rgba(0,217,239,.07),
        0 0 18px rgba(0,217,239,.06);
}

.steep-5 .community-search-box > i {
    position: absolute;
    left: 16px;
    color: var(--step5-cyan);
    font-size: 15px;
}

.steep-5 .community-search-input {
    width: 100%;
    min-width: 0;
    height: 100%;
    padding: 0;
    color: var(--step5-text);
    background: transparent;
    border: 0;
    outline: 0;
    box-shadow: none !important;
    font-size: 13px;
}

.steep-5 .community-search-input:focus {
    color: var(--step5-text);
    background: transparent;
}

.steep-5 .community-search-input::placeholder {
    color: #777477;
    opacity: 1;
}

.steep-5 .community-search-clear {
    position: absolute;
    top: 50%;
    right: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 27px;
    height: 27px;
    padding: 0;
    color: var(--step5-muted);
    background: rgba(255,255,255,.06);
    border: 0;
    border-radius: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    transition: .2s;
}

.steep-5 .community-search-clear:hover {
    color: #fff;
    background: var(--step5-red);
}

.steep-5 .community-search-clear:focus,
.steep-5 .community-search-clear:focus-visible {
    outline: 2px solid var(--step5-cyan);
    outline-offset: 3px;
}

/* ==========================================================
   INFORMATIONS DE RECHERCHE
========================================================== */

.steep-5 .community-search-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 11px;
    color: var(--step5-muted);
    font-size: 11px;
}

.steep-5 .community-search-info i {
    margin-right: 4px;
    color: var(--step5-cyan);
}

.steep-5 [data-search-counter] {
    color: var(--step5-cyan);
    font-weight: 600;
}

/* ==========================================================
   MESSAGE : MINIMUM 2 CARACTÈRES
========================================================== */

.steep-5 .community-search-minimum {
    margin-top: 10px;
    padding: 9px 12px;
    color: #b6a77d;
    background: rgba(255,193,7,.055);
    border: 1px solid rgba(255,193,7,.14);
    border-radius: 8px;
    font-size: 11px;
    line-height: 1.5;
    animation: communityFadeIn .2s ease;
}

.steep-5 .community-search-minimum i {
    margin-right: 5px;
    color: #d6ad42;
}

/* ==========================================================
   LISTE DÉROULANTE DES RÉSULTATS
========================================================== */

.steep-5 .community-member-list {
    width: 100%;
    max-height: 280px;
    margin-top: 12px;
    overflow-y: auto;
    overflow-x: hidden;
    background: #0b0a0c;
    border: 1px solid var(--step5-border);
    border-radius: 11px;
    scrollbar-width: thin;
    scrollbar-color: #454047 transparent;
}

.steep-5 .community-member-list::-webkit-scrollbar {
    width: 5px;
}

.steep-5 .community-member-list::-webkit-scrollbar-track {
    background: transparent;
}

.steep-5 .community-member-list::-webkit-scrollbar-thumb {
    background: #454047;
    border-radius: 10px;
}

/* ==========================================================
   CHARGEMENT AJAX
========================================================== */

.steep-5 .community-search-loading {
    padding: 16px;
    color: var(--step5-muted);
    font-size: 11px;
    text-align: center;
}

.steep-5 .community-search-loading i {
    margin-right: 7px;
    color: var(--step5-cyan);
    font-size: 14px;
}

/* ==========================================================
   RÉSULTAT INDIVIDUEL
========================================================== */

.steep-5 .community-member-option {
    display: flex;
    align-items: center;
    gap: 13px;
    width: 100%;
    min-width: 0;
    margin: 0;
    padding: 12px 14px;
    cursor: pointer;
    border-bottom: 1px solid rgba(255,255,255,.055);
    transition: background .2s, border-color .2s;
}

.steep-5 .community-member-option:last-child {
    border-bottom: 0;
}

.steep-5 .community-member-option:hover {
    background: rgba(0,217,239,.055);
}

.steep-5 .community-member-option.selected {
    background: rgba(0,217,239,.075);
}

.steep-5 .community-member-option:focus-within {
    outline: 1px solid rgba(0,217,239,.6);
    outline-offset: -2px;
}

/* ==========================================================
   CASE À COCHER PERSONNALISÉE
========================================================== */

.steep-5 .community-member-check {
    position: relative;
    display: flex;
    flex: 0 0 20px;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 20px;
}

.steep-5 .community-member-check input {
    position: absolute;
    width: 1px;
    height: 1px;
    margin: 0;
    opacity: 0;
}

.steep-5 .community-member-check .custom-check {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 19px;
    height: 19px;
    color: transparent;
    background: #171519;
    border: 1px solid #555057;
    border-radius: 5px;
    transition: .2s;
}

.steep-5 .community-member-check .custom-check i {
    font-size: 10px;
}

.steep-5 .community-member-option.selected .custom-check {
    color: #080708;
    background: var(--step5-cyan);
    border-color: var(--step5-cyan);
}

.steep-5 .community-member-check input:focus-visible + .custom-check {
    outline: 2px solid var(--step5-cyan);
    outline-offset: 3px;
}

/* ==========================================================
   AVATAR
========================================================== */

.steep-5 .community-member-avatar {
    display: flex;
    flex: 0 0 39px;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    overflow: hidden;
    color: var(--step5-cyan);
    background: rgba(0,217,239,.09);
    border: 1px solid rgba(0,217,239,.18);
    border-radius: 50%;
}

.steep-5 .community-member-avatar > i {
    font-size: 15px;
}

.steep-5 .community-member-avatar img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ==========================================================
   INFORMATIONS DU MEMBRE
========================================================== */

.steep-5 .community-member-details {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    min-width: 0;
    gap: 4px;
}

.steep-5 .community-member-details strong {
    overflow: hidden;
    color: var(--step5-text);
    font-size: 12px;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.steep-5 .community-member-details small {
    overflow: hidden;
    color: var(--step5-muted);
    font-size: 10px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.steep-5 .community-member-details small i {
    margin-right: 4px;
}

/* ==========================================================
   INDICATEUR SÉLECTIONNÉ
========================================================== */

.steep-5 .community-member-status {
    display: none;
    flex: 0 0 auto;
    color: var(--step5-cyan);
    font-size: 10px;
    font-weight: 600;
}

.steep-5 .community-member-option.selected .community-member-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* ==========================================================
   AUCUN RÉSULTAT
========================================================== */

.steep-5 .community-no-result {
    padding: 25px 15px;
    color: var(--step5-muted);
    text-align: center;
}

.steep-5 .community-no-result > i {
    display: block;
    margin-bottom: 10px;
    color: var(--step5-cyan);
    font-size: 24px;
}

.steep-5 .community-no-result p {
    margin: 0;
    font-size: 12px;
}

/* ==========================================================
   COMPTEUR DE SÉLECTION
========================================================== */

.steep-5 .community-selection-counter {
    padding: 6px 11px;
    color: var(--step5-cyan);
    background: rgba(0,217,239,.08);
    border: 1px solid rgba(0,217,239,.16);
    border-radius: 20px;
    font-size: 11px;
}

.steep-5 .community-selection-counter b {
    font-size: 13px;
}

/* ==========================================================
   PASTILLES DES MEMBRES SÉLECTIONNÉS
========================================================== */

.steep-5 .community-selected-members {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    min-height: 48px;
}

.steep-5 .community-selection-empty {
    color: var(--step5-muted);
    font-size: 12px;
    font-style: italic;
}

.steep-5 .community-selected-chip,
.steep-5 .community-phone-chip {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    max-width: 100%;
    min-height: 34px;
    padding: 5px 7px 5px 12px;
    color: var(--step5-text);
    background: rgba(0,217,239,.075);
    border: 1px solid rgba(0,217,239,.20);
    border-radius: 30px;
    animation: communityChipIn .2s ease;
}

.steep-5 .community-selected-chip > span,
.steep-5 .community-phone-chip > span {
    overflow: hidden;
    max-width: 240px;
    font-size: 11px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.steep-5 .community-selected-chip button,
.steep-5 .community-phone-chip button {
    display: flex;
    flex: 0 0 22px;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    padding: 0;
    color: var(--step5-muted);
    background: rgba(255,255,255,.07);
    border: 0;
    border-radius: 50%;
    cursor: pointer;
    transition: .2s;
}

.steep-5 .community-selected-chip button:hover,
.steep-5 .community-phone-chip button:hover {
    color: #fff;
    background: var(--step5-red);
}

.steep-5 .community-selected-chip button:focus-visible,
.steep-5 .community-phone-chip button:focus-visible {
    outline: 2px solid var(--step5-cyan);
    outline-offset: 2px;
}

/* ==========================================================
   ACTIONS DE SÉLECTION
========================================================== */

.steep-5 .community-selection-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
    padding-top: 13px;
    border-top: 1px solid var(--step5-border);
}

.steep-5 .community-selection-actions small {
    color: var(--step5-muted);
    font-size: 10px;
}

.steep-5 .community-selection-actions small i {
    margin-right: 4px;
    color: var(--step5-cyan);
}

.steep-5 .community-selection-actions .btn-link {
    padding: 4px 0;
    color: #d18b8b;
    font-size: 11px;
    text-decoration: none;
}

.steep-5 .community-selection-actions .btn-link:hover {
    color: #ff7777;
}

.steep-5 .community-selection-actions .btn-link:focus-visible {
    outline: 2px solid var(--step5-cyan);
    outline-offset: 3px;
}

/* ==========================================================
   INVITATION PAR TÉLÉPHONE
========================================================== */

.steep-5 .community-phone-add {
    display: flex;
    align-items: stretch;
    gap: 12px;
    width: 100%;
}

.steep-5 .community-phone-add .futureInput {
    position: relative;
    display: flex;
    flex: 1 1 auto;
    align-items: center;
    min-width: 0;
    height: 48px;
    padding: 0 13px 0 40px;
    background: #090809;
    border: 1px solid var(--step5-border);
    border-radius: 9px;
}

.steep-5 .community-phone-add .futureInput:focus-within {
    border-color: var(--step5-cyan);
    box-shadow: 0 0 0 3px rgba(0,217,239,.06);
}

.steep-5 .community-phone-add .inputIcon {
    position: absolute;
    left: 14px;
    color: var(--step5-cyan);
}

.steep-5 .community-phone-add .futureInput input {
    flex: 1 1 auto;
    width: 1%;
    min-width: 0;
    max-width: 100%;
    height: 100%;
    margin: 0;
    padding: 0;
    color: var(--step5-text);
    background: transparent;
    border: 0;
    outline: 0;
    box-shadow: none;
    font-size: 12px;
}

.steep-5 .community-phone-add .futureInput input:focus {
    color: var(--step5-text);
    background: transparent;
}

.steep-5 .community-phone-add .futureInput input::placeholder {
    color: var(--step5-muted);
}

.steep-5 .community-phone-add .futureBtn {
    flex: 0 0 auto;
    min-height: 48px;
    white-space: nowrap;
}

.steep-5 .community-field-hint {
    display: block;
    margin-top: 12px;
    color: var(--step5-muted);
    font-size: 10px;
    line-height: 1.6;
}

.steep-5 .community-phone-list {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 15px;
}

/* ==========================================================
   CANAL D'INVITATION
========================================================== */

.steep-5 .community-channel-option {
    position: relative;
    display: block;
    margin: 0;
    padding: 14px;
    background: rgba(255,255,255,.025);
    border: 1px solid var(--step5-border);
    border-radius: 10px;
    cursor: pointer;
    transition: .2s;
}

.steep-5 .community-channel-option:hover,
.steep-5 .community-channel-option.selected {
    background: rgba(0,217,239,.055);
    border-color: rgba(0,217,239,.35);
}

.steep-5 .community-channel-option input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
}

.steep-5 .community-channel-option:focus-within {
    outline: 1px solid var(--step5-cyan);
    outline-offset: 3px;
}

.steep-5 .community-channel-content {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.steep-5 .community-channel-content > i {
    display: flex;
    flex: 0 0 37px;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    color: var(--step5-cyan);
    background: rgba(0,217,239,.09);
    border-radius: 9px;
    font-size: 16px;
}

.steep-5 .community-channel-content > span {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.steep-5 .community-channel-content strong {
    color: var(--step5-text);
    font-size: 12px;
}

.steep-5 .community-channel-content small {
    color: var(--step5-muted);
    font-size: 10px;
    line-height: 1.6;
}

/* ==========================================================
   ANIMATIONS
========================================================== */

@keyframes communityChipIn {

    from {
        opacity: 0;
        transform: scale(.94) translateY(4px);
    }

    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

@keyframes communityFadeIn {

    from {
        opacity: 0;
        transform: translateY(-3px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==========================================================
   RESPONSIVE — TABLETTES ET MOBILES
========================================================== */

@media (max-width: 767.98px) {

    .steep-5 .community-member-selector,
    .steep-5 .community-selection-panel,
    .steep-5 .community-external-invitation,
    .steep-5 .community-invitation-channel {
        padding: 15px;
        border-radius: 12px;
    }

    .steep-5 .community-selector-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 6px;
    }

    .steep-5 .community-member-option {
        gap: 9px;
        padding: 11px 9px;
    }

    .steep-5 .community-member-status {
        font-size: 9px;
    }

    .steep-5 .community-phone-add {
        flex-direction: column;
    }

    .steep-5 .community-phone-add .futureBtn {
        width: 100%;
    }

    .steep-5 .community-selection-actions {
        align-items: flex-start;
        flex-direction: column;
    }
}

/* ==========================================================
   RESPONSIVE — PETITS ÉCRANS
========================================================== */

@media (max-width: 420px) {

    .steep-5 .community-member-status {
        display: none !important;
    }

    .steep-5 .community-member-avatar {
        flex-basis: 34px;
        width: 34px;
        height: 34px;
    }

    .steep-5 .community-member-details strong {
        font-size: 11px;
    }

    .steep-5 .community-member-details small {
        font-size: 9px;
    }

    .steep-5 .community-selection-counter {
        font-size: 10px;
    }

    .steep-5 .community-selected-chip > span,
    .steep-5 .community-phone-chip > span {
        max-width: 170px;
    }
}

/* ==========================================================
   ACCESSIBILITÉ — RÉDUCTION DES ANIMATIONS
========================================================== */

@media (prefers-reduced-motion: reduce) {

    .steep-5 *,
    .steep-5 *::before,
    .steep-5 *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}

</style>

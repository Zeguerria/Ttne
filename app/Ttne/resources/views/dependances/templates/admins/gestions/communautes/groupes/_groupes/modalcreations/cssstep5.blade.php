
<style>
/* ==========================================================
   COMMUNAUTE — STEEP 5
   PARTICIPANTS ET INVITATIONS
   VERSION COMPACTE — SCROLL INTEGRE
========================================================== */

/* ==========================================================
   1. CONTENEUR PRINCIPAL
========================================================== */

.steep-5 {
    width: 100%;
    max-width: 100%;
    min-width: 0;

    max-height: 55vh;
    overflow-x: hidden;
    overflow-y: auto;

    padding: 3px 6px 9px 2px;

    scrollbar-width: thin;
    scrollbar-color: rgba(0,217,239,.35) transparent;

    overscroll-behavior: contain;
}

.steep-5::-webkit-scrollbar {
    width: 4px;
}

.steep-5::-webkit-scrollbar-track {
    background: transparent;
}

.steep-5::-webkit-scrollbar-thumb {
    border-radius: 10px;
    background: rgba(0,217,239,.35);
}

.steep-5::-webkit-scrollbar-thumb:hover {
    background: rgba(0,217,239,.65);
}

.steep-5 *,
.steep-5 *::before,
.steep-5 *::after {
    box-sizing: border-box;
}

/* ==========================================================
   2. PANNEAUX
========================================================== */

.steep-5 .community-selection-panel,
.steep-5 .community-member-selector {
    width: 100%;
    max-width: 100%;
    min-width: 0;

    padding: 11px;

    border: 1px solid var(--community-border);
    border-radius: 12px;

    background:
        linear-gradient(145deg, rgba(255,255,255,.035), transparent 55%),
        var(--community-panel);

    box-shadow: 0 8px 20px rgba(0,0,0,.12);
}

.steep-5 .community-selection-panel {
    border-color: rgba(0,217,239,.18);

    background:
        radial-gradient(
            ellipse at top right,
            rgba(0,217,239,.055),
            transparent 55%
        ),
        var(--community-panel);
}

/* ==========================================================
   3. EN-TETE DE SELECTION
========================================================== */

.steep-5 .community-selection-header,
.steep-5 .community-selection-header > div,
.steep-5 .community-selection-actions,
.steep-5 .community-selector-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.steep-5 .community-selection-header {
    padding-bottom: 8px;
    border-bottom: 1px solid var(--community-border);
}

.steep-5 .community-selection-header > div {
    justify-content: flex-start;
    min-width: 0;

    color: #fff;
    font-size: 11px;
}

.steep-5 .community-selection-header > div i {
    flex-shrink: 0;
    color: var(--community-cyan);
    font-size: 13px;
}

.steep-5 .community-selection-counter {
    flex-shrink: 0;

    padding: 4px 8px;

    border: 1px solid rgba(0,217,239,.20);
    border-radius: 30px;

    background: var(--community-cyan-soft);
    color: #b9cbd1;

    font-size: 9px;
}

.steep-5 .community-selection-counter b {
    color: var(--community-cyan);
    font-size: 12px;
}

/* ==========================================================
   4. MEMBRES SELECTIONNES
========================================================== */

.steep-5 .community-selected-members {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 6px;

    width: 100%;
    max-width: 100%;
    min-width: 0;

    min-height: 35px;
    max-height: 65px;

    overflow-x: hidden;
    overflow-y: auto;

    padding: 7px 3px 5px 0;

    scrollbar-width: thin;
    scrollbar-color: rgba(0,217,239,.3) transparent;

    overscroll-behavior: contain;
}

.steep-5 .community-selected-members::-webkit-scrollbar {
    width: 3px;
}

.steep-5 .community-selected-members::-webkit-scrollbar-thumb {
    border-radius: 10px;
    background: rgba(0,217,239,.3);
}

.steep-5 .community-selection-empty {
    color: var(--community-muted);
    font-size: 10px;
}

.steep-5 .community-selected-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    max-width: 100%;
    min-width: 0;

    padding: 5px 7px 5px 9px;

    border: 1px solid rgba(0,217,239,.20);
    border-radius: 30px;

    background: rgba(0,217,239,.075);
    color: #eaf9fb;

    font-size: 9px;

    animation: communityChipIn .2s ease both;
}

.steep-5 .community-selected-chip span {
    min-width: 0;
    max-width: 145px;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.steep-5 .community-selected-chip button {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 17px;
    height: 17px;
    flex: 0 0 17px;

    padding: 0;

    border: 0;
    border-radius: 50%;

    background: rgba(255,255,255,.08);
    color: #ff8585;

    font-size: 9px;
    cursor: pointer;

    transition: background .2s ease, color .2s ease;
}

.steep-5 .community-selected-chip button:hover {
    background: rgba(255,95,95,.17);
    color: #fff;
}

/* ==========================================================
   5. ACTIONS DE SELECTION
========================================================== */

.steep-5 .community-selection-actions {
    flex-wrap: wrap;

    width: 100%;
    min-width: 0;

    padding-top: 7px;
    border-top: 1px solid rgba(255,255,255,.055);
}

.steep-5 .community-selection-actions small {
    color: var(--community-muted);
    font-size: 9px;
    line-height: 1.5;
}

.steep-5 .community-selection-actions small i {
    margin-right: 4px;
    color: var(--community-cyan);
}

.steep-5 .community-selection-actions .btn {
    padding: 3px 0;

    color: var(--community-cyan);
    font-size: 9px;

    text-decoration: none;
    white-space: nowrap;
}

.steep-5 .community-selection-actions .btn:hover {
    color: #fff;
}

/* ==========================================================
   6. TITRES DES SELECTEURS
========================================================== */

.steep-5 .community-selector-heading {
    align-items: center;
    min-width: 0;
    margin-bottom: 8px;
}

.steep-5 .community-selector-heading > span {
    display: flex;
    align-items: center;
    gap: 7px;

    min-width: 0;

    color: #f1f6f8;
    font-size: 11px;
    font-weight: 600;
}

.steep-5 .community-selector-heading > span i {
    flex-shrink: 0;
    color: var(--community-cyan);
}

.steep-5 .community-selector-heading small {
    color: var(--community-muted);
    font-size: 9px;
    text-align: right;
}

/* ==========================================================
   7. BARRE DE RECHERCHE UNIQUE
========================================================== */

.steep-5 .community-member-selector .futureField {
    margin-bottom: 8px;
}

.steep-5 .community-member-selector .futureInput {
    width: 100%;
    min-width: 0;
}

.steep-5 .community-member-selector .futureInput input {
    width: 100%;
    min-width: 0;
    height: 38px;

    padding-left: 38px;
    padding-right: 35px;

    font-size: 11px;
}

.steep-5 #clearGroupMemberSearch {
    flex-shrink: 0;
}

/* ==========================================================
   8. LISTE DES MEMBRES — SCROLL INDEPENDANT
========================================================== */

.steep-5 .community-member-list {
    display: flex;
    flex-direction: column;
    gap: 5px;

    width: 100%;
    max-width: 100%;
    min-width: 0;

    height: 165px;
    max-height: 165px;

    overflow-x: hidden;
    overflow-y: auto;

    padding: 3px 5px 3px 2px;

    scrollbar-width: thin;
    scrollbar-color: rgba(0,217,239,.38) transparent;

    overscroll-behavior: contain;
}

.steep-5 .community-member-list::-webkit-scrollbar {
    width: 4px;
}

.steep-5 .community-member-list::-webkit-scrollbar-track {
    background: transparent;
}

.steep-5 .community-member-list::-webkit-scrollbar-thumb {
    border-radius: 10px;
    background: rgba(0,217,239,.38);
}

.steep-5 .community-member-list::-webkit-scrollbar-thumb:hover {
    background: rgba(0,217,239,.7);
}

/* ==========================================================
   9. CARTE MEMBRE
========================================================== */

.steep-5 .community-member-option {
    position: relative;

    display: flex;
    align-items: center;
    gap: 8px;

    width: 100%;
    max-width: 100%;
    min-width: 0;

    min-height: 47px;
    margin: 0;
    padding: 6px 8px;

    border: 1px solid rgba(255,255,255,.065);
    border-radius: 9px;

    background: rgba(255,255,255,.018);

    cursor: pointer;

    transition:
        border-color .2s ease,
        background .2s ease,
        transform .2s ease;
}

.steep-5 .community-member-option:hover {
    border-color: rgba(0,217,239,.27);
    background: rgba(0,217,239,.035);
}

.steep-5 .community-member-option.selected {
    border-color: rgba(0,217,239,.42);
    background: rgba(0,217,239,.075);
}

.steep-5 .community-member-option.hidden-by-search {
    display: none !important;
}

/* ==========================================================
   10. CHECKBOX PERSONNALISE
========================================================== */

.steep-5 .community-member-check {
    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 16px;
    height: 16px;
    flex: 0 0 16px;
}

.steep-5 .community-member-check input {
    position: absolute;
    z-index: 2;
    inset: 0;

    width: 100%;
    height: 100%;
    margin: 0;

    opacity: 0;
    cursor: pointer;
}

.steep-5 .community-member-check .custom-check {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 16px;
    height: 16px;

    border: 1px solid rgba(255,255,255,.25);
    border-radius: 5px;

    background: rgba(255,255,255,.025);
    color: transparent;

    font-size: 9px;

    transition: .2s ease;
}

.steep-5 .community-member-option.selected .custom-check {
    border-color: var(--community-cyan);
    background: var(--community-cyan);

    color: #071014;

    box-shadow: 0 0 10px rgba(0,217,239,.18);
}

.steep-5 .community-member-check input:focus-visible + .custom-check {
    outline: 2px solid var(--community-cyan);
    outline-offset: 3px;
}

/* ==========================================================
   11. AVATAR
========================================================== */

.steep-5 .community-member-avatar {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 30px;
    height: 30px;
    flex: 0 0 30px;

    overflow: hidden;

    border: 1px solid rgba(0,217,239,.20);
    border-radius: 50%;

    background: rgba(0,217,239,.07);
    color: var(--community-cyan);

    font-size: 12px;
}

.steep-5 .community-member-avatar img {
    display: block;

    width: 100%;
    height: 100%;

    object-fit: cover;
}

/* ==========================================================
   12. INFORMATIONS DU MEMBRE
========================================================== */

.steep-5 .community-member-details {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    gap: 2px;

    min-width: 0;
    overflow: hidden;
}

.steep-5 .community-member-details strong,
.steep-5 .community-member-details small {
    display: block;

    max-width: 100%;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.steep-5 .community-member-details strong {
    color: #edf5f7;
    font-size: 10px;
    font-weight: 600;
}

.steep-5 .community-member-details small {
    color: var(--community-muted);
    font-size: 9px;
}

/* ==========================================================
   13. AUCUN RESULTAT
========================================================== */

.steep-5 .community-no-result {
    padding: 14px 8px;

    color: var(--community-muted);
    text-align: center;
}

.steep-5 .community-no-result i {
    display: block;

    margin-bottom: 6px;

    color: var(--community-cyan);
    font-size: 17px;
}

.steep-5 .community-no-result p {
    margin: 0;
    font-size: 10px;
}

/* ==========================================================
   14. INVITATION PAR TELEPHONE
========================================================== */

.steep-5 .community-phone-add {
    display: flex;
    align-items: stretch;
    gap: 7px;

    width: 100%;
    max-width: 100%;
    min-width: 0;
}

.steep-5 .community-phone-add .futureInput {
    flex: 1 1 auto;
    min-width: 0;
}

.steep-5 .community-phone-add .futureInput input {
    width: 100%;
    height: 38px;

    padding-left: 38px;
    padding-right: 10px;
}

.steep-5 .community-phone-add .futureBtn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    flex: 0 0 auto;
    min-width: 90px;

    padding: 7px 10px;
    white-space: nowrap;

    font-size: 10px;
}

/* Aide */

.steep-5 .community-field-hint {
    display: block;

    margin-top: 5px;

    color: var(--community-muted);
    font-size: 9px;
    line-height: 1.5;
}

/* ==========================================================
   15. NUMEROS AJOUTES
========================================================== */

.steep-5 .community-phone-list {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;

    width: 100%;
    max-width: 100%;
    min-width: 0;

    max-height: 60px;
    overflow-x: hidden;
    overflow-y: auto;

    margin-top: 7px;
    padding: 2px 4px 4px 0;

    scrollbar-width: thin;
    scrollbar-color: rgba(0,217,239,.3) transparent;
}

.steep-5 .community-phone-list::-webkit-scrollbar {
    width: 3px;
}

.steep-5 .community-phone-list::-webkit-scrollbar-thumb {
    border-radius: 10px;
    background: rgba(0,217,239,.3);
}

.steep-5 .community-phone-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    max-width: 100%;
    min-width: 0;

    padding: 5px 8px;

    border: 1px solid rgba(0,217,239,.20);
    border-radius: 30px;

    background: rgba(0,217,239,.065);
    color: #e8f5f8;

    font-size: 9px;
}

.steep-5 .community-phone-chip span {
    min-width: 0;
    overflow-wrap: anywhere;
}

.steep-5 .community-phone-chip button {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 17px;
    height: 17px;
    flex: 0 0 17px;

    padding: 0;

    border: 0;
    border-radius: 50%;

    background: rgba(255,255,255,.08);
    color: #ff8585;

    cursor: pointer;
}

.steep-5 .community-phone-chip button:hover {
    background: rgba(255,95,95,.17);
    color: #fff;
}

/* ==========================================================
   16. CANAUX D'INVITATION
========================================================== */

.steep-5 .community-channel-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 7px;

    width: 100%;
    max-width: 100%;
    min-width: 0;
}

.steep-5 .community-channel-option {
    position: relative;

    display: block;

    min-width: 0;
    max-width: 100%;
    margin: 0;

    cursor: pointer;
}

.steep-5 .community-channel-option input {
    position: absolute;

    width: 1px;
    height: 1px;

    opacity: 0;
    pointer-events: none;
}

.steep-5 .community-channel-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;

    width: 100%;
    min-width: 0;
    min-height: 85px;

    padding: 9px 7px;

    border: 1px solid var(--community-border);
    border-radius: 11px;

    background: rgba(255,255,255,.02);

    text-align: center;

    transition:
        border-color .22s ease,
        background .22s ease,
        transform .22s ease,
        box-shadow .22s ease;
}

.steep-5 .community-channel-content > i {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 29px;
    height: 29px;

    border: 1px solid rgba(255,255,255,.08);
    border-radius: 9px;

    background: rgba(255,255,255,.035);
    color: #9aaab3;

    font-size: 13px;
}

.steep-5 .community-channel-content strong {
    color: #edf5f7;
    font-size: 10px;
    font-weight: 600;
}

.steep-5 .community-channel-content small {
    max-width: 180px;

    color: var(--community-muted);
    font-size: 9px;
    line-height: 1.4;
}

.steep-5 .community-channel-option:hover .community-channel-content {
    transform: translateY(-1px);

    border-color: rgba(0,217,239,.27);
    background: rgba(0,217,239,.035);
}

.steep-5 .community-channel-option.selected .community-channel-content {
    border-color: rgba(0,217,239,.52);

    background:
        linear-gradient(
            145deg,
            rgba(0,217,239,.09),
            rgba(0,217,239,.025)
        );

    box-shadow:
        0 6px 18px rgba(0,0,0,.12),
        inset 0 0 15px rgba(0,217,239,.025);
}

.steep-5 .community-channel-option.selected .community-channel-content > i {
    border-color: rgba(0,217,239,.25);
    background: rgba(0,217,239,.10);
    color: var(--community-cyan);
}

.steep-5 .community-channel-option input:focus-visible + .community-channel-content {
    outline: 2px solid var(--community-cyan);
    outline-offset: 3px;
}

/* ==========================================================
   17. MESSAGE FINAL
========================================================== */

.steep-5 .futureFinal {
    width: 100%;
    max-width: 100%;

    padding: 10px 12px;

    border: 1px solid rgba(0,217,239,.15);
    border-radius: 11px;

    background:
        linear-gradient(110deg, rgba(0,217,239,.065), transparent 75%),
        rgba(255,255,255,.018);
}

.steep-5 .futureFinal > i {
    color: var(--community-cyan);
    font-size: 15px;
}

.steep-5 .futureFinal h3 {
    margin: 5px 0;

    color: #f2f8fa;
    font-size: 12px;
    font-weight: 700;
}

.steep-5 .futureFinal p {
    margin: 0;

    color: var(--community-muted);
    font-size: 9px;
    line-height: 1.5;
}

/* ==========================================================
   18. ANIMATION
========================================================== */

@keyframes communityChipIn {
    from {
        opacity: 0;
        transform: translateY(4px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==========================================================
   19. TABLETTES
========================================================== */

@media (max-width: 991.98px) {
    .steep-5 {
        max-height: 53vh;
    }

    .steep-5 .community-selection-panel,
    .steep-5 .community-member-selector {
        padding: 10px;
    }

    .steep-5 .community-member-list {
        height: 145px;
        max-height: 145px;
    }

    .steep-5 .community-selected-members {
        max-height: 60px;
    }
}

/* ==========================================================
   20. MOBILES
========================================================== */

@media (max-width: 767.98px) {
    .steep-5 {
        max-height: 50vh;
        padding-right: 5px;
    }

    .steep-5 .community-selection-panel,
    .steep-5 .community-member-selector {
        padding: 9px;
        border-radius: 11px;
    }

    .steep-5 .community-member-list {
        height: 130px;
        max-height: 130px;
    }

    .steep-5 .community-selected-members {
        max-height: 55px;
    }

    .steep-5 .community-channel-grid {
        grid-template-columns: 1fr;
        gap: 6px;
    }

    .steep-5 .community-channel-content {
        display: grid;
        grid-template-columns: 35px minmax(0, 1fr);
        grid-template-rows: auto auto;
        justify-content: start;

        min-height: 0;
        padding: 8px;

        text-align: left;
    }

    .steep-5 .community-channel-content > i {
        grid-row: 1 / 3;

        width: 29px;
        height: 29px;
    }

    .steep-5 .community-channel-content strong,
    .steep-5 .community-channel-content small {
        max-width: none;
        text-align: left;
    }

    .steep-5 .community-channel-content strong {
        align-self: end;
    }

    .steep-5 .community-channel-content small {
        align-self: start;
    }
}

/* ==========================================================
   21. PETITS MOBILES
========================================================== */

@media (max-width: 480px) {
    .steep-5 {
        max-height: 48vh;
    }

    .steep-5 .community-selection-header {
        align-items: flex-start;
    }

    .steep-5 .community-selection-header > div {
        font-size: 10px;
    }

    .steep-5 .community-selection-counter {
        padding: 4px 7px;
        font-size: 9px;
    }

    .steep-5 .community-selection-actions {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
    }

    .steep-5 .community-selector-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 4px;
    }

    .steep-5 .community-selector-heading small {
        text-align: left;
    }

    .steep-5 .community-phone-add {
        flex-direction: row;
    }

    .steep-5 .community-phone-add .futureBtn {
        width: auto;
        min-width: 85px;
        min-height: 38px;
    }

    .steep-5 .community-member-option {
        gap: 7px;
        min-height: 43px;
        padding: 5px 7px;
    }

    .steep-5 .community-member-avatar {
        width: 28px;
        height: 28px;
        flex-basis: 28px;
    }

    .steep-5 .community-member-list {
        height: 115px;
        max-height: 115px;
    }

    .steep-5 .community-selected-chip span {
        max-width: 125px;
    }

    .steep-5 .futureFinal {
        padding: 9px 10px;
    }
}

/* ==========================================================
   22. ACCESSIBILITE
========================================================== */

@media (prefers-reduced-motion: reduce) {
    .steep-5 *,
    .steep-5 *::before,
    .steep-5 *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}

/* ==========================================================
   RECHERCHE COMMUNAUTÉ — AFFICHAGE DYNAMIQUE
========================================================== */

/* Aucun résultat avant la recherche */
[data-community-participants] [data-member-results] {
    display: none;
}

/* Les utilisateurs filtrés restent réellement masqués */
[data-community-participants] .community-member-option[style*="display: none"] {
    display: none !important;
}

/* Message aucun résultat */
[data-community-participants] [data-no-search-result] {
    display: none;
}

/* Compteur */
[data-community-participants] [data-search-counter] {
    display: none;
}

/* Bouton effacer */
[data-community-participants] [data-clear-search] {
    display: none;
}

</style>

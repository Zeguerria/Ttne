
@extends('dependances.templates.admins.navigations.menus.menu')

@section('titre')
    MON ESPACE PERSONNEL
@endsection

@section('header')
<style>

/* ==========================================================
   ESPACE PERSONNEL TTNE
   VERSION STATIQUE — INTERFACE DE DÉMONSTRATION

   Les données et interactions seront raccordées à Laravel
   progressivement.
========================================================== */

.profile-page {
    --p-bg: #080708;
    --p-panel: #111116;
    --p-panel-2: #17171e;
    --p-border: rgba(255,255,255,.08);
    --p-text: #fffdfd;
    --p-muted: #848283;
    --p-cyan: #00e5ff;
    --p-purple: #9b72ff;
    --p-green: #39d6a1;
    --p-orange: #ffb86b;

    width: 100%;
    min-width: 0;
    color: var(--p-text);
    padding: 22px 0 45px;
    overflow-x: clip;
}

.profile-page *,
.profile-page *::before,
.profile-page *::after {
    box-sizing: border-box;
}

.profile-container {
    width: 100%;
    max-width: 1550px;
    min-width: 0;
    margin: auto;
    padding: 0 22px;
}

.profile-page button,
.profile-page input,
.profile-page textarea,
.profile-page select {
    font-family: inherit;
    max-width: 100%;
}

/* ==========================================================
   HERO
========================================================== */

.profile-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    min-width: 0;
    padding: 28px;
    margin-bottom: 20px;
    border: 1px solid var(--p-border);
    border-radius: 20px;
    background:
        radial-gradient(circle at 90% 5%, rgba(0,229,255,.13), transparent 27%),
        radial-gradient(circle at 0 100%, rgba(155,114,255,.12), transparent 35%),
        linear-gradient(135deg,#17171e,#0d0d12);
}

.profile-hero > div:first-child {
    min-width: 0;
}

.profile-eyebrow {
    color: var(--p-cyan);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 9px;
}

.profile-hero h2 {
    color: var(--p-text);
    font-size: clamp(23px,3vw,34px);
    font-weight: 800;
    margin: 0 0 8px;
    overflow-wrap: anywhere;
}

.profile-hero p {
    color: var(--p-muted);
    font-size: 12px;
    margin: 0;
    line-height: 1.7;
}

.profile-hero-actions {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
    min-width: 0;
}

/* ==========================================================
   BOUTONS
========================================================== */

.p-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 14px;
    min-height: 40px;
    border: 1px solid var(--p-border);
    border-radius: 10px;
    background: rgba(255,255,255,.04);
    color: var(--p-text);
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
    cursor: pointer;
    transition: .2s ease;
}

.p-btn:hover {
    color: var(--p-cyan);
    border-color: rgba(0,229,255,.4);
    background: rgba(0,229,255,.07);
}

.p-btn-primary {
    color: #061014;
    background: var(--p-cyan);
    border-color: var(--p-cyan);
}

.p-btn-primary:hover {
    color: #061014;
    background: #7bf2ff;
}

.p-btn-danger {
    color: #ff8e9a;
    border-color: rgba(255,100,120,.2);
}

.p-btn-sm {
    min-height: 32px;
    padding: 7px 10px;
    font-size: 10px;
}

/* ==========================================================
   CARTES ET TABLEAU DE BORD
========================================================== */

.p-card {
    min-width: 0;
    border: 1px solid var(--p-border);
    border-radius: 16px;
    background: var(--p-panel);
}

.profile-top-grid {
    display: grid;
    grid-template-columns: minmax(260px,.85fr) minmax(0,2fr);
    gap: 15px;
    margin-bottom: 20px;
    min-width: 0;
}

.profile-user-card {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
    padding: 20px;
}

.profile-user-card > div:last-child {
    min-width: 0;
}

.p-avatar {
    width: 65px;
    height: 65px;
    flex: 0 0 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 1px solid rgba(0,229,255,.3);
    border-radius: 19px;
    background: linear-gradient(135deg,rgba(0,229,255,.17),rgba(155,114,255,.2));
    color: var(--p-cyan);
    font-size: 20px;
    font-weight: 800;
}

.p-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-user-card h3 {
    color: var(--p-text);
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 5px;
    overflow-wrap: anywhere;
}

.profile-user-card p {
    color: var(--p-muted);
    font-size: 10px;
    margin: 0 0 7px;
}

.p-online {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--p-green);
    font-size: 9px;
    font-weight: 800;
}

.p-online:before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--p-green);
}

.profile-metrics {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 12px;
    min-width: 0;
}

.p-metric {
    min-width: 0;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.p-metric-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 5px;
    color: var(--p-muted);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .5px;
}

.p-metric-icon {
    width: 30px;
    height: 30px;
    flex: 0 0 30px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    color: var(--p-cyan);
    background: rgba(0,229,255,.09);
}

.p-metric strong {
    display: block;
    margin-top: 9px;
    color: var(--p-text);
    font-size: 23px;
    font-weight: 800;
}

.p-metric small {
    color: var(--p-muted);
    font-size: 9px;
}

/* ==========================================================
   NAVIGATION PRINCIPALE
========================================================== */

.profile-layout {
    display: grid;
    grid-template-columns: 225px minmax(0,1fr);
    gap: 17px;
    align-items: start;
    min-width: 0;
}

.profile-sidebar {
    position: sticky;
    top: 15px;
    min-width: 0;
    padding: 11px;
}

.p-nav-title {
    padding: 11px 9px 8px;
    color: var(--p-muted);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.p-nav {
    display: flex;
    align-items: center;
    gap: 11px;
    width: 100%;
    padding: 11px;
    margin-bottom: 4px;
    border: 1px solid transparent;
    border-radius: 9px;
    background: transparent;
    color: #aaa8ad;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.p-nav i {
    width: 17px;
    flex: 0 0 17px;
    text-align: center;
    font-size: 13px;
}

.p-nav:hover {
    color: white;
    background: rgba(255,255,255,.04);
}

.p-nav.active {
    color: var(--p-cyan);
    border-color: rgba(0,229,255,.16);
    background: rgba(0,229,255,.075);
}

.p-nav-separator {
    height: 1px;
    margin: 10px 4px;
    background: var(--p-border);
}

.profile-main {
    min-width: 0;
    width: 100%;
}

.profile-view {
    display: none;
    min-width: 0;
    animation: pFade .25s ease;
}

.profile-view.active {
    display: block;
}

@keyframes pFade {
    from {
        opacity: 0;
        transform: translateY(6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==========================================================
   PANNEAUX
========================================================== */

.p-panel {
    min-width: 0;
    padding: 20px;
    margin-bottom: 15px;
}

.p-panel-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    min-width: 0;
    margin-bottom: 18px;
}

.p-panel-header > div:first-child {
    min-width: 0;
}

.p-panel-header h3 {
    color: var(--p-text);
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 5px;
}

.p-panel-header p {
    color: var(--p-muted);
    font-size: 10px;
    line-height: 1.6;
    margin: 0;
}

.p-kicker {
    color: var(--p-cyan);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 7px;
}

.p-muted { color: var(--p-muted); }
.p-small { font-size: 10px; }
.p-text { color: var(--p-text); }

.p-divider {
    height: 1px;
    background: var(--p-border);
    margin: 15px 0;
}

/* ==========================================================
   BADGES
========================================================== */

.p-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 8px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.p-badge-green {
    color: var(--p-green);
    background: rgba(57,214,161,.1);
}

.p-badge-orange {
    color: var(--p-orange);
    background: rgba(255,184,107,.1);
}

.p-badge-red {
    color: #ff8290;
    background: rgba(255,100,120,.1);
}

.p-badge-cyan {
    color: var(--p-cyan);
    background: rgba(0,229,255,.1);
}

.p-badge-purple {
    color: #b99cff;
    background: rgba(155,114,255,.12);
}

/* ==========================================================
   LISTE DES GROUPES
========================================================== */

.p-group-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 13px;
    min-width: 0;
}

.p-group-card {
    min-width: 0;
    padding: 16px;
    border: 1px solid var(--p-border);
    border-radius: 13px;
    background: linear-gradient(145deg,#17171e,#101015);
    transition: .2s ease;
}

.p-group-card:hover {
    border-color: rgba(0,229,255,.3);
    transform: translateY(-2px);
}

.p-group-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    min-width: 0;
}

.p-group-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    color: var(--p-cyan);
    background: rgba(0,229,255,.09);
    font-size: 17px;
}

.p-group-card h4 {
    color: var(--p-text);
    font-size: 13px;
    font-weight: 800;
    margin: 12px 0 5px;
    overflow-wrap: anywhere;
}

.p-group-card p {
    color: var(--p-muted);
    font-size: 10px;
    line-height: 1.6;
    margin-bottom: 12px;
}

.p-group-meta {
    display: flex;
    gap: 13px;
    flex-wrap: wrap;
    color: var(--p-muted);
    font-size: 9px;
    margin-bottom: 13px;
}

.p-group-meta i {
    margin-right: 4px;
    color: var(--p-cyan);
}

.p-group-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    padding-top: 12px;
    border-top: 1px solid var(--p-border);
}

/* ==========================================================
   ESPACE GROUPE
========================================================== */

.p-context {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    min-width: 0;
    padding: 14px;
    margin-bottom: 14px;
    border: 1px solid rgba(0,229,255,.18);
    border-radius: 12px;
    background: rgba(0,229,255,.045);
}

.p-context label {
    display: block;
    color: var(--p-muted);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 6px;
}

.p-control {
    display: block;
    width: 100%;
    min-width: 0;
    max-width: 100%;
    min-height: 39px;
    padding: 9px 11px;
    border: 1px solid var(--p-border);
    border-radius: 9px;
    outline: none;
    color: var(--p-text);
    background: #0c0c11;
    font-size: 11px;
}

.p-context select {
    min-width: 0;
    max-width: 100%;
    width: 100%;
}

.p-control:focus {
    border-color: rgba(0,229,255,.5);
    box-shadow: 0 0 0 3px rgba(0,229,255,.06);
}

/* Onglets */

.p-group-tabs {
    display: flex;
    gap: 5px;
    overflow-x: auto;
    min-width: 0;
    padding: 5px;
    margin-bottom: 14px;
    border: 1px solid var(--p-border);
    border-radius: 11px;
    background: var(--p-panel);
    scrollbar-width: thin;
}

.p-group-tab {
    flex: 0 0 auto;
    padding: 9px 12px;
    border: 1px solid transparent;
    border-radius: 8px;
    background: transparent;
    color: var(--p-muted);
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.p-group-tab.active {
    color: var(--p-cyan);
    border-color: rgba(0,229,255,.15);
    background: rgba(0,229,255,.08);
}

.p-group-subview {
    display: none;
    min-width: 0;
}

.p-group-subview.active {
    display: block;
}

/* Statistiques du groupe */

.p-group-overview-grid {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 10px;
    min-width: 0;
    margin-bottom: 14px;
}

.p-group-stat {
    min-width: 0;
    padding: 13px;
    border: 1px solid var(--p-border);
    border-radius: 11px;
    background: var(--p-panel);
}

.p-group-stat span {
    display: block;
    color: var(--p-muted);
    font-size: 9px;
}

.p-group-stat strong {
    display: block;
    margin-top: 7px;
    font-size: 18px;
    color: var(--p-text);
}

/* ==========================================================
   DISCUSSIONS
========================================================== */

.p-chat-layout {
    display: grid;
    grid-template-columns: minmax(0,1fr) 245px;
    gap: 13px;
    align-items: start;
    min-width: 0;
}

.p-chat-window {
    min-width: 0;
    overflow: hidden;
}

.p-chat-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    min-width: 0;
    padding: 13px 15px;
    border-bottom: 1px solid var(--p-border);
}

.p-chat-toolbar strong {
    color: var(--p-text);
    font-size: 12px;
}

.p-chat-filters {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
    min-width: 0;
}

.p-chat-filter {
    padding: 6px 9px;
    border: 1px solid var(--p-border);
    border-radius: 20px;
    color: var(--p-muted);
    background: transparent;
    font-size: 9px;
    cursor: pointer;
}

.p-chat-filter.active {
    color: var(--p-cyan);
    border-color: rgba(0,229,255,.25);
    background: rgba(0,229,255,.07);
}

.p-chat-messages {
    height: 430px;
    overflow-y: auto;
    padding: 15px;
    background:
        radial-gradient(circle at 50% 0,rgba(155,114,255,.045),transparent 45%),
        #0d0d12;
}

.p-message {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-bottom: 16px;
    min-width: 0;
}

.p-message.mine {
    flex-direction: row-reverse;
}

.p-message-avatar {
    width: 32px;
    height: 32px;
    flex: 0 0 32px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    color: white;
    background: #38465b;
    font-size: 9px;
    font-weight: 800;
}

.p-message-content {
    max-width: min(82%,540px);
    min-width: 0;
}

.p-message.mine .p-message-content {
    text-align: right;
}

.p-message-author {
    color: var(--p-muted);
    font-size: 9px;
    margin-bottom: 5px;
}

.p-message-bubble {
    display: inline-block;
    max-width: 100%;
    padding: 10px 12px;
    border: 1px solid var(--p-border);
    border-radius: 4px 12px 12px 12px;
    background: #191920;
    color: #e7e5e9;
    font-size: 11px;
    line-height: 1.65;
    text-align: left;
    overflow-wrap: anywhere;
}

.p-message.mine .p-message-bubble {
    border-color: rgba(0,229,255,.15);
    border-radius: 12px 4px 12px 12px;
    background: rgba(0,229,255,.08);
}

.p-message-time {
    display: block;
    margin-top: 5px;
    color: #77747b;
    font-size: 8px;
}

.p-message-actions {
    display: flex;
    gap: 10px;
    margin-top: 6px;
}

.p-message-actions button {
    padding: 0;
    border: 0;
    background: transparent;
    color: var(--p-cyan);
    font-size: 9px;
    cursor: pointer;
}

.p-replies {
    margin-top: 9px;
    padding-left: 11px;
    border-left: 2px solid rgba(0,229,255,.25);
}

.p-reply {
    margin: 7px 0;
    color: #c7c4cb;
    font-size: 10px;
    line-height: 1.6;
}

.p-reply strong {
    color: var(--p-cyan);
}

.p-chat-composer {
    min-width: 0;
    padding: 12px;
    border-top: 1px solid var(--p-border);
    background: var(--p-panel);
}

.p-replying {
    display: none;
    padding: 7px 9px;
    margin-bottom: 8px;
    border-radius: 7px;
    background: rgba(0,229,255,.06);
    color: var(--p-cyan);
    font-size: 9px;
}

.p-composer-row {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    min-width: 0;
}

.p-composer-row textarea {
    flex: 1 1 auto;
    width: 100%;
    min-width: 0;
    min-height: 42px;
    max-height: 110px;
    resize: vertical;
    padding: 11px;
    border: 1px solid var(--p-border);
    border-radius: 10px;
    outline: none;
    background: #0c0c11;
    color: white;
    font-size: 11px;
}

.p-composer-row textarea:focus {
    border-color: rgba(0,229,255,.4);
}

.p-chat-side {
    min-width: 0;
    padding: 14px;
}

.p-chat-side h4 {
    color: var(--p-text);
    font-size: 11px;
    font-weight: 800;
    margin: 0 0 12px;
}

.p-mini-member {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    padding: 8px 0;
    border-bottom: 1px solid var(--p-border);
}

.p-mini-member:last-child {
    border-bottom: 0;
}

.p-mini-avatar {
    width: 28px;
    height: 28px;
    flex: 0 0 28px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: rgba(155,114,255,.15);
    color: #c4aaff;
    font-size: 8px;
    font-weight: 800;
}

.p-mini-member strong {
    display: block;
    color: var(--p-text);
    font-size: 9px;
}

.p-mini-member small {
    color: var(--p-muted);
    font-size: 8px;
}

/* ==========================================================
   MEMBRES
========================================================== */

.p-member-grid {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 11px;
    min-width: 0;
}

.p-member-card {
    min-width: 0;
    padding: 14px;
    border: 1px solid var(--p-border);
    border-radius: 12px;
    background: #15151b;
}

.p-member-card-top {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    margin-bottom: 11px;
}

.p-member-card h4 {
    color: var(--p-text);
    font-size: 10px;
    font-weight: 800;
    margin: 0 0 4px;
}

.p-member-card small {
    color: var(--p-muted);
    font-size: 8px;
}

.p-member-card p {
    color: var(--p-muted);
    font-size: 9px;
    line-height: 1.5;
    margin: 0 0 10px;
}

/* ==========================================================
   TABLES ET FORMULAIRES
========================================================== */

.p-table-wrap {
    width: 100%;
    min-width: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.p-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 500px;
}

.p-table th {
    padding: 11px;
    color: var(--p-muted);
    font-size: 9px;
    font-weight: 800;
    text-align: left;
    border-bottom: 1px solid var(--p-border);
}

.p-table td {
    padding: 12px 11px;
    color: #d7d4da;
    font-size: 10px;
    border-bottom: 1px solid var(--p-border);
}

.p-field {
    min-width: 0;
    margin-bottom: 14px;
}

.p-field label {
    display: block;
    margin-bottom: 7px;
    color: #aaa8ad;
    font-size: 10px;
    font-weight: 700;
}

.p-field .p-control {
    min-height: 41px;
}

.p-field textarea.p-control {
    min-height: 100px;
    resize: vertical;
}

/* ==========================================================
   MESSAGERIE ADMIN
========================================================== */

.p-support-layout {
    display: grid;
    grid-template-columns: 230px minmax(0,1fr);
    gap: 12px;
    min-width: 0;
}

.p-support-list {
    min-width: 0;
    padding: 10px;
}

.p-support-ticket {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 12px;
    margin-bottom: 7px;
    border: 1px solid transparent;
    border-radius: 10px;
    background: transparent;
    color: var(--p-text);
    text-align: left;
    cursor: pointer;
}

.p-support-ticket.active {
    border-color: rgba(0,229,255,.18);
    background: rgba(0,229,255,.07);
}

.p-support-ticket strong {
    display: block;
    font-size: 10px;
    margin-bottom: 5px;
}

.p-support-ticket small {
    color: var(--p-muted);
    font-size: 8px;
}

.p-support-chat {
    min-width: 0;
    overflow: hidden;
}

.p-support-chat-body {
    height: 330px;
    overflow-y: auto;
    padding: 15px;
    background: #0d0d12;
}

.p-support-line {
    max-width: 80%;
    padding: 10px 12px;
    margin-bottom: 11px;
    border: 1px solid var(--p-border);
    border-radius: 10px;
    background: #191920;
    color: #e7e5e9;
    font-size: 10px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.p-support-line.mine {
    margin-left: auto;
    border-color: rgba(0,229,255,.15);
    background: rgba(0,229,255,.08);
}

/* ==========================================================
   ÉTATS VIDES
========================================================== */

.p-empty {
    padding: 30px 18px;
    text-align: center;
    border: 1px dashed rgba(255,255,255,.13);
    border-radius: 12px;
    background: rgba(255,255,255,.015);
}

.p-empty i {
    display: block;
    color: var(--p-cyan);
    font-size: 25px;
    margin-bottom: 10px;
}

.p-empty h4 {
    color: var(--p-text);
    font-size: 12px;
    font-weight: 800;
}

.p-empty p {
    max-width: 440px;
    margin: auto;
    color: var(--p-muted);
    font-size: 10px;
    line-height: 1.7;
}

/* ==========================================================
   MODALE PROFIL MEMBRE
========================================================== */

#pMemberModal .modal-content {
    color: var(--p-text);
    border: 1px solid var(--p-border);
    border-radius: 16px;
    background: #111116;
}

#pMemberModal .modal-header,
#pMemberModal .modal-footer {
    border-color: var(--p-border);
}

#pMemberModal .modal-title {
    color: var(--p-text);
    font-size: 14px;
    font-weight: 800;
}

#pMemberModal .close {
    color: white;
    text-shadow: none;
    opacity: .8;
}

.p-profile-detail {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 10px 0;
    border-bottom: 1px solid var(--p-border);
    font-size: 10px;
}

.p-profile-detail span {
    color: var(--p-muted);
}

.p-profile-detail strong {
    color: var(--p-text);
    text-align: right;
    overflow-wrap: anywhere;
}

/* ==========================================================
   RÉPERTOIRE DES GROUPES
   Recherche, filtres, favoris et activité
========================================================== */

.p-group-directory {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    padding: 17px;
    margin-bottom: 15px;
    border: 1px solid var(--p-border);
    border-radius: 14px;
    background: linear-gradient(145deg,#14141b,#0f0f14);
    overflow: hidden;
}

/* EN-TÊTE DU RÉPERTOIRE */

.p-directory-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    width: 100%;
    min-width: 0;
    margin-bottom: 15px;
}

.p-directory-header > div:first-child {
    flex: 1 1 auto;
    min-width: 0;
}

.p-directory-header h3 {
    color: var(--p-text);
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 5px;
    overflow-wrap: anywhere;
}

.p-directory-header p {
    color: var(--p-muted);
    font-size: 10px;
    margin: 0;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.p-directory-count {
    flex: 0 0 auto;
    max-width: 100%;
    padding: 6px 9px;
    border: 1px solid rgba(0,229,255,.2);
    border-radius: 20px;
    color: var(--p-cyan);
    background: rgba(0,229,255,.06);
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

/* BARRE DE RECHERCHE ET FILTRES */

.p-directory-tools {
    display: grid;
    grid-template-columns:
        minmax(0,1.5fr)
        minmax(0,.8fr)
        minmax(0,.8fr)
        auto;
    gap: 9px;
    align-items: stretch;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    margin-bottom: 13px;
}

.p-directory-tools > * {
    min-width: 0;
    max-width: 100%;
}

.p-directory-search {
    position: relative;
    width: 100%;
    min-width: 0;
}

.p-directory-search i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: var(--p-muted);
    font-size: 11px;
    pointer-events: none;
}

.p-directory-search input {
    display: block;
    width: 100%;
    min-width: 0;
    max-width: 100%;
    height: 39px;
    padding: 9px 10px 9px 34px;
    border: 1px solid var(--p-border);
    border-radius: 9px;
    outline: none;
    color: var(--p-text);
    background: #0c0c11;
    font-size: 11px;
    box-sizing: border-box;
}

.p-directory-search input:focus {
    border-color: rgba(0,229,255,.5);
    box-shadow: 0 0 0 3px rgba(0,229,255,.06);
}

.p-directory-tools select {
    display: block;
    width: 100%;
    min-width: 0;
    max-width: 100%;
    height: 39px;
    padding: 8px 25px 8px 10px;
    border: 1px solid var(--p-border);
    border-radius: 9px;
    outline: none;
    color: var(--p-text);
    background-color: #0c0c11;
    font-size: 10px;
    box-sizing: border-box;
}

.p-directory-tools select:focus {
    border-color: rgba(0,229,255,.5);
    box-shadow: 0 0 0 3px rgba(0,229,255,.06);
}

/* FAVORIS */

.p-directory-favorite {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 0;
    max-width: 100%;
    min-height: 39px;
    padding: 8px 11px;
    border: 1px solid var(--p-border);
    border-radius: 9px;
    background: rgba(255,255,255,.035);
    color: var(--p-muted);
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.p-directory-favorite.active {
    color: var(--p-orange);
    border-color: rgba(255,184,107,.3);
    background: rgba(255,184,107,.08);
}

/* LISTE DES GROUPES */

.p-directory-list {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 10px;
    width: 100%;
    min-width: 0;
}

.p-directory-card {
    min-width: 0;
    max-width: 100%;
    padding: 13px;
    border: 1px solid var(--p-border);
    border-radius: 11px;
    background: rgba(255,255,255,.018);
    transition: .2s ease;
}

.p-directory-card:hover {
    border-color: rgba(0,229,255,.28);
    background: rgba(0,229,255,.025);
}

.p-directory-card.selected {
    border-color: rgba(0,229,255,.42);
    box-shadow: inset 0 0 0 1px rgba(0,229,255,.08);
    background: rgba(0,229,255,.045);
}

.p-directory-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 9px;
    min-width: 0;
}

.p-directory-identity {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    flex: 1 1 auto;
}

.p-directory-icon {
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    color: var(--p-cyan);
    background: rgba(0,229,255,.09);
    font-size: 15px;
}

.p-directory-identity > div {
    min-width: 0;
}

.p-directory-identity h4 {
    overflow: hidden;
    color: var(--p-text);
    font-size: 11px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
    margin: 0 0 4px;
}

.p-directory-identity small {
    color: var(--p-muted);
    font-size: 8px;
}

.p-favorite-toggle {
    width: 29px;
    height: 29px;
    flex: 0 0 29px;
    border: 1px solid var(--p-border);
    border-radius: 8px;
    color: var(--p-muted);
    background: transparent;
    cursor: pointer;
}

.p-favorite-toggle.active {
    color: var(--p-orange);
    border-color: rgba(255,184,107,.25);
    background: rgba(255,184,107,.08);
}

.p-directory-description {
    min-height: 31px;
    margin: 11px 0;
    color: var(--p-muted);
    font-size: 9px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.p-directory-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    min-width: 0;
    color: var(--p-muted);
    font-size: 8px;
}

.p-directory-meta i {
    margin-right: 4px;
    color: var(--p-cyan);
}

.p-directory-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    min-width: 0;
    padding-top: 10px;
    margin-top: 11px;
    border-top: 1px solid var(--p-border);
}

.p-directory-activity {
    flex: 1 1 auto;
    min-width: 0;
    color: var(--p-muted);
    font-size: 8px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.p-unread-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    border-radius: 20px;
    color: #071014;
    background: var(--p-cyan);
    font-size: 8px;
    font-weight: 900;
}

.p-directory-empty {
    grid-column: 1 / -1;
    padding: 24px 15px;
    border: 1px dashed var(--p-border);
    border-radius: 10px;
    color: var(--p-muted);
    text-align: center;
    font-size: 10px;
}

/* MESSAGE D'ACCÈS AU GROUPE */

.p-group-access-notice {
    display: none;
    padding: 11px 13px;
    margin-bottom: 13px;
    border: 1px solid rgba(255,184,107,.2);
    border-radius: 9px;
    color: var(--p-orange);
    background: rgba(255,184,107,.06);
    font-size: 10px;
    line-height: 1.6;
}

.p-group-access-notice.show {
    display: block;
}

.p-group-tab:disabled {
    opacity: .35;
    cursor: not-allowed;
}

/* ==========================================================
   RESPONSIVE — GRANDS ÉCRANS ET TABLETTES
========================================================== */

@media (max-width: 1100px) {

    .profile-metrics {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .p-member-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .p-directory-tools {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .p-directory-search {
        grid-column: 1 / -1;
    }

    .p-directory-favorite {
        width: 100%;
    }
}

/* ==========================================================
   RESPONSIVE — ÉCRANS DE 900 PX
========================================================== */

@media (max-width: 900px) {

    .profile-layout {
        grid-template-columns: minmax(0,1fr);
    }

    .profile-sidebar {
        position: static;
        display: flex;
        overflow-x: auto;
        gap: 5px;
        min-width: 0;
        max-width: 100%;
        scrollbar-width: thin;
    }

    .p-nav-title,
    .p-nav-separator {
        display: none;
    }

    .p-nav {
        flex: 0 0 auto;
        width: auto;
        white-space: nowrap;
    }

    .p-chat-layout {
        grid-template-columns: minmax(0,1fr);
    }

    .p-chat-side {
        display: none;
    }

    .profile-top-grid {
        grid-template-columns: minmax(0,1fr);
    }
}

/* ==========================================================
   RESPONSIVE — MOBILES ET PETITES TABLETTES
========================================================== */

@media (max-width: 700px) {

    .profile-container {
        padding: 0 12px;
    }

    .profile-hero {
        align-items: flex-start;
        flex-direction: column;
        padding: 21px;
    }

    .profile-hero-actions {
        width: 100%;
    }

    .profile-hero-actions .p-btn {
        flex: 1 1 auto;
    }

    .profile-top-grid {
        grid-template-columns: minmax(0,1fr);
    }

    .p-group-grid {
        grid-template-columns: minmax(0,1fr);
    }

    .p-group-overview-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .p-support-layout {
        grid-template-columns: minmax(0,1fr);
    }

    .p-support-list {
        display: flex;
        overflow-x: auto;
        gap: 5px;
        max-width: 100%;
    }

    .p-support-ticket {
        flex: 0 0 auto;
        min-width: 160px;
        width: auto;
    }

    .p-directory-list {
        grid-template-columns: minmax(0,1fr);
    }

    .p-directory-tools {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 9px;
        width: 100%;
        min-width: 0;
    }

    .p-directory-tools > *,
    .p-directory-search,
    .p-directory-search input,
    .p-directory-tools select,
    .p-directory-favorite {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .p-directory-search input,
    .p-directory-tools select,
    .p-directory-favorite {
        min-height: 42px;
    }

    .p-directory-header {
        flex-direction: column;
        align-items: stretch;
        gap: 9px;
    }

    .p-directory-count {
        align-self: flex-start;
    }

    .p-group-directory {
        padding: 13px;
    }
}

/* ==========================================================
   RESPONSIVE — PETITS TÉLÉPHONES
========================================================== */

@media (max-width: 480px) {

    .profile-container {
        padding: 0 10px;
    }

    .profile-metrics {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .p-member-grid {
        grid-template-columns: minmax(0,1fr);
    }

    .p-panel {
        padding: 14px;
    }

    .p-message-content {
        max-width: 88%;
    }

    .p-directory-card {
        padding: 11px;
    }

    .p-directory-footer {
        align-items: flex-start;
    }

    .p-directory-activity {
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .p-profile-detail {
        gap: 8px;
    }
}

/* ==========================================================
   RESPONSIVE — TRÈS PETITS ÉCRANS
========================================================== */

@media (max-width: 380px) {

    .profile-container {
        padding: 0 8px;
    }

    .profile-hero {
        padding: 16px;
    }

    .profile-user-card {
        padding: 13px;
        gap: 10px;
    }

    .p-avatar {
        width: 52px;
        height: 52px;
        flex-basis: 52px;
    }

    .profile-metrics {
        gap: 8px;
    }

    .p-metric {
        padding: 11px;
    }

    .p-metric strong {
        font-size: 19px;
    }

    .p-panel {
        padding: 11px;
    }

    .p-group-overview-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 7px;
    }

    .p-group-stat {
        padding: 10px;
    }

    .p-group-stat strong {
        font-size: 16px;
    }

    .p-group-directory {
        padding: 10px;
    }

    .p-directory-header h3 {
        font-size: 12px;
    }

    .p-directory-header p {
        font-size: 9px;
    }

    .p-directory-tools {
        gap: 8px;
    }

    .p-directory-search input,
    .p-directory-tools select {
        font-size: 10px;
    }

    .p-directory-favorite {
        justify-content: flex-start;
        font-size: 9px;
    }

    .p-directory-card {
        padding: 10px;
    }

    .p-directory-meta {
        gap: 7px;
    }

    .p-directory-footer {
        align-items: flex-start;
    }

    .p-composer-row {
        flex-wrap: wrap;
    }

    .p-composer-row textarea {
        flex-basis: 100%;
    }
}

/* ==========================================================
   SÉCURITÉ GÉNÉRALE CONTRE LES DÉBORDEMENTS
========================================================== */

.profile-page .profile-main,
.profile-page .profile-view,
.profile-page .p-panel,
.profile-page .p-card,
.profile-page .p-group-directory,
.profile-page .p-directory-tools,
.profile-page .p-directory-list,
.profile-page .p-chat-layout,
.profile-page .p-support-layout {
    min-width: 0;
}

.profile-page img,
.profile-page video,
.profile-page iframe {
    max-width: 100%;
}

.profile-page input,
.profile-page select,
.profile-page textarea {
    max-width: 100%;
}

@media (max-width: 700px) {

    .profile-page {
        overflow-x: clip;
    }

    .profile-page .profile-main {
        width: 100%;
    }

    .profile-page .p-directory-tools > * {
        flex-shrink: 1;
    }
}

</style>
@endsection

@section('corps')

    @php
        /*
        |--------------------------------------------------------------------------
        | UTILISATEUR CONNECTÉ
        |--------------------------------------------------------------------------
        */

        $profileUser = $profileUser ?? $user ?? auth()->user();

        $profileFullName = $profileFullName ?? trim(
            ($profileUser->prenom ?? '') . ' ' . ($profileUser->name ?? '')
        );

        $profileInitials = $profileInitials ?? mb_strtoupper(
            mb_substr($profileUser->prenom ?? 'U', 0, 1) .
            mb_substr($profileUser->name ?? '', 0, 1)
        );

        /*
        |--------------------------------------------------------------------------
        | INVITATIONS REÇUES
        |--------------------------------------------------------------------------
        */

        $invitationsRecues = $invitationsRecues ?? collect();

        $nombreInvitations = (int) (
            $nombreInvitations ?? $invitationsRecues->count()
        );

        $premiereInvitation = $invitationsRecues->first();

        /*
        |--------------------------------------------------------------------------
        | GROUPES DE L'UTILISATEUR
        |--------------------------------------------------------------------------
        */

        $groupesUtilisateur = $groupesUtilisateur ?? collect();

        /*
        |--------------------------------------------------------------------------
        | GROUPES AFFICHABLES DANS LES DISCUSSIONS
        |--------------------------------------------------------------------------
        */

        $groupesAccessibles = $groupesUtilisateur
            ->filter(function ($groupe) {
                return ($groupe->statut->code ?? null) !== 'S-G-BROUILLON';
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | GROUPE FAVORI ENREGISTRÉ
        |--------------------------------------------------------------------------
        */

        $groupeFavori = $groupeFavori ?? null;

        $groupeFavoriId = $groupeFavoriId
            ?? ($groupeFavori->id ?? null);

        $groupeFavoriAccessible = $groupesAccessibles->first(function ($groupe) use ($groupeFavoriId) {
            return (int) $groupe->id === (int) $groupeFavoriId
                && ($groupe->statut->code ?? null) === 'S-G-ACTIF';
        });

        $groupeFavoriId = $groupeFavoriAccessible
            ? (int) $groupeFavoriAccessible->id
            : null;

        /*
        |--------------------------------------------------------------------------
        | COMPTEURS
        |--------------------------------------------------------------------------
        */

        $nombreGroupes = $groupesUtilisateur->count();

        $nombreGroupesActifs = $groupesUtilisateur
            ->filter(function ($groupe) {
                return ($groupe->statut->code ?? null) === 'S-G-ACTIF';
            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | FORMATAGE DES STATUTS
        |--------------------------------------------------------------------------
        */

        $classeStatutGroupe = function ($code) {
            return match ($code) {
                'S-G-ACTIF'     => 'p-badge-green',
                'S-G-SUSPENDU'  => 'p-badge-orange',
                'S-G-TERMINE'   => 'p-badge-cyan',
                'S-G-BROUILLON' => 'p-badge-orange',
                default         => '',
            };
        };

        /*
        |--------------------------------------------------------------------------
        | PARTICIPATION DE L'UTILISATEUR
        |--------------------------------------------------------------------------
        */

        $obtenirParticipation = function ($groupe) use ($profileUser) {
            return $groupe->membres
                ->firstWhere('utilisateur_id', $profileUser->id);
        };
    @endphp

    <div class="profile-page">
        <div class="profile-container">

            {{-- ======================================================
                EN-TÊTE GÉNÉRAL
            ====================================================== --}}

            <div class="profile-hero">
                <div>
                    <div class="profile-eyebrow">TTNE / ESPACE PERSONNEL</div>

                    <h2>Mon espace communautaire</h2>

                    <p>
                        Votre identité, vos tontines, vos échanges et vos activités
                        réunis dans un seul espace.
                    </p>
                </div>

                <div class="profile-hero-actions">
                    <button type="button" class="p-btn" data-open-view="profile-identity">
                        <i class="fa fa-user"></i> Mon profil
                    </button>

                    <button type="button" class="p-btn p-btn-primary" data-open-view="profile-groups">
                        <i class="fa fa-users"></i> Mes tontines
                    </button>
                </div>
            </div>

            {{-- ======================================================
                IDENTITÉ ET INDICATEURS
            ====================================================== --}}

            <div class="profile-top-grid">

                <div class="p-card profile-user-card">
                    <div class="p-avatar">
                        @if(!empty($profileUser->photo))
                            <img src="{{ asset('storage/' . $profileUser->photo) }}" alt="Photo">
                        @else
                            {{ $profileInitials }}
                        @endif
                    </div>

                    <div>
                        <h3>{{ $profileFullName ?: 'Utilisateur' }}</h3>
                        <p>{{ $profileUser->email ?? 'Adresse e-mail non renseignée' }}</p>
                        <span class="p-online">COMPTE CONNECTÉ</span>
                    </div>
                </div>

                <div class="profile-metrics">

                    <div class="p-card p-metric">
                        <div class="p-metric-label">
                            TONTINES
                            <span class="p-metric-icon">
                                <i class="fa fa-users"></i>
                            </span>
                        </div>

                        <strong id="metricGroups">{{ $nombreGroupes }}</strong>
                        <small>Groupes et brouillons</small>
                    </div>

                    <div class="p-card p-metric">
                        <div class="p-metric-label">
                            GROUPES ACTIFS
                            <span class="p-metric-icon">
                                <i class="fa fa-check-circle"></i>
                            </span>
                        </div>

                        <strong id="metricActiveGroups">{{ $nombreGroupesActifs }}</strong>
                        <small>Groupes opérationnels</small>
                    </div>

                    {{-- COMPTEUR DES INVITATIONS --}}

                    @include(
                        'dependances.templates.admins.gestions.communautes.profils._includes.invitations.invitation-compteur',
                        ['emplacement' => 'metric']
                    )

                    <div class="p-card p-metric">
                        <div class="p-metric-label">
                            NON LUS
                            <span class="p-metric-icon">
                                <i class="fa fa-bell"></i>
                            </span>
                        </div>

                        <strong>4</strong>
                        <small>Messages et notifications fictifs</small>
                    </div>

                </div>
            </div>

            {{-- ======================================================
                STRUCTURE PRINCIPALE
            ====================================================== --}}

            <div class="profile-layout">

                {{-- MENU DE NAVIGATION --}}

                <aside class="p-card profile-sidebar">

                    <div class="p-nav-title">Mon compte</div>

                    <button class="p-nav active" data-view="profile-overview">
                        <i class="fa fa-th-large"></i> Vue d'ensemble
                    </button>

                    <button class="p-nav" data-view="profile-identity">
                        <i class="fa fa-user-circle"></i> Mon identité
                    </button>

                    <button class="p-nav" data-view="profile-groups">
                        <i class="fa fa-users"></i> Mes tontines
                    </button>

                    {{-- NAVIGATION DES INVITATIONS --}}

                    @include(
                        'dependances.templates.admins.gestions.communautes.profils._includes.invitations.invitation-compteur',
                        ['emplacement' => 'menu']
                    )

                    <div class="p-nav-separator"></div>
                    <div class="p-nav-title">Communication</div>

                    <button class="p-nav" data-view="profile-group-chat">
                        <i class="fa fa-comments"></i> Discussions de groupe
                    </button>

                    <button class="p-nav" data-view="profile-private-chat">
                        <i class="fa fa-commenting"></i> Messages privés
                    </button>

                    <button class="p-nav" data-view="profile-support">
                        <i class="fa fa-headphones"></i> Administration
                        <span class="p-badge p-badge-cyan">1</span>
                    </button>

                    <div class="p-nav-separator"></div>
                    <div class="p-nav-title">Vie communautaire</div>

                    <button class="p-nav" data-view="profile-members">
                        <i class="fa fa-address-book"></i> Membres et profils
                    </button>

                    <button class="p-nav" data-view="profile-finance">
                        <i class="fa fa-money"></i> Cotisations et suivi
                    </button>

                    <button class="p-nav" data-view="profile-proposals">
                        <i class="fa fa-lightbulb-o"></i> Propositions et votes
                    </button>

                    <div class="p-nav-separator"></div>
                    <div class="p-nav-title">Informations</div>

                    <button class="p-nav" data-view="profile-notifications">
                        <i class="fa fa-bell"></i> Notifications
                    </button>

                    <button class="p-nav" data-view="profile-documents">
                        <i class="fa fa-folder-open"></i> Mes documents
                    </button>

                    <button class="p-nav" data-view="profile-security">
                        <i class="fa fa-shield"></i> Sécurité et aide
                    </button>

                </aside>

                <main class="profile-main">

                    {{-- ==================================================
                        VUE D'ENSEMBLE
                    ================================================== --}}

                    <section class="profile-view active" id="profile-overview">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">VOTRE ESPACE</div>
                                    <h3>Bienvenue {{ $profileUser->prenom ?? '' }}</h3>
                                    <p>Voici les éléments importants de votre activité communautaire.</p>
                                </div>

                                <span class="p-badge p-badge-green">Compte connecté</span>
                            </div>

                            <div class="p-group-grid">

                                @forelse($groupesUtilisateur as $groupe)

                                    @include(
                                        'dependances.templates.admins.gestions.communautes.profils._includes.groupes.groupe-carte',
                                        ['groupe' => $groupe, 'emplacement' => 'overview']
                                    )

                                @empty

                                    <div class="p-empty">
                                        <i class="fa fa-users"></i>
                                        <h4>Aucune tontine pour le moment</h4>
                                        <p>
                                            Vous n'avez encore rejoint aucun groupe.
                                            Vos futures tontines apparaîtront ici.
                                        </p>
                                    </div>

                                @endforelse

                                {{-- APERÇU D'INVITATION --}}

                                @include(
                                    'dependances.templates.admins.gestions.communautes.profils._includes.invitations.invitation-apercu',
                                    ['emplacement' => 'overview']
                                )

                            </div>
                        </div>

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <h3>Activité récente</h3>
                                    <p>Exemples d'événements qui pourront être chargés depuis ton historique.</p>
                                </div>
                            </div>

                            <div class="p-mini-member">
                                <div class="p-mini-avatar">
                                    <i class="fa fa-comments"></i>
                                </div>

                                <div>
                                    <strong>Nouveau message dans Les Bâtisseurs</strong>
                                    <small>Il y a quelques minutes</small>
                                </div>
                            </div>

                            {{-- ACTIVITÉ LIÉE AUX INVITATIONS --}}

                            @include(
                                'dependances.templates.admins.gestions.communautes.profils._includes.invitations.invitation-apercu',
                                ['emplacement' => 'activite']
                            )

                            <div class="p-mini-member">
                                <div class="p-mini-avatar">
                                    <i class="fa fa-money"></i>
                                </div>

                                <div>
                                    <strong>Une cotisation a été enregistrée</strong>
                                    <small>Hier · Solidarité Plus</small>
                                </div>
                            </div>

                        </div>
                    </section>

                    {{-- ==================================================
                        IDENTITÉ
                    ================================================== --}}

                    <section class="profile-view" id="profile-identity">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">IDENTITÉ PERSONNELLE</div>
                                    <h3>Mes informations</h3>
                                    <p>Présentation statique des informations de ton compte.</p>
                                </div>

                                <span class="p-badge p-badge-orange">Démo</span>
                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="p-field">
                                        <label>Prénom</label>
                                        <input class="p-control" value="{{ $profileUser->prenom ?? '' }}" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-field">
                                        <label>Nom</label>
                                        <input class="p-control" value="{{ $profileUser->name ?? '' }}" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-field">
                                        <label>Adresse e-mail</label>
                                        <input class="p-control" value="{{ $profileUser->email ?? '' }}" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-field">
                                        <label>Téléphone</label>
                                        <input class="p-control" value="{{ $profileUser->telephone ?? '' }}" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-field">
                                        <label>Date de naissance</label>
                                        <input class="p-control" value="{{ $profileUser->date_naissance ?? '' }}" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-field">
                                        <label>Identifiant du compte</label>
                                        <input class="p-control" value="{{ $profileUser->slug ?? 'Non renseigné' }}" disabled>
                                    </div>
                                </div>

                            </div>

                            <div class="p-empty">
                                <i class="fa fa-id-card-o"></i>
                                <h4>Gestion de l'identité</h4>
                                <p>
                                    Le formulaire de modification, la photo et la validation
                                    des coordonnées seront activés dans une prochaine étape.
                                </p>
                            </div>

                        </div>
                    </section>

                    {{-- ==================================================
                        MES TONTINES
                    ================================================== --}}

                    @include(
                        'dependances.templates.admins.gestions.communautes.profils._includes.groupes.groupe-liste'
                    )

                    {{-- ==================================================
                        ESPACE DE TRAVAIL DU GROUPE
                    ================================================== --}}

                    @php
                        $groupeFavoriPourAffichage = $groupeFavoriId
                            ? $groupesAccessibles->first(function ($groupe) use ($groupeFavoriId) {
                                return (int) $groupe->id === (int) $groupeFavoriId
                                    && ($groupe->statut->code ?? null) === 'S-G-ACTIF';
                            })
                            : null;

                        $groupeFavoriId = $groupeFavoriPourAffichage
                            ? (int) $groupeFavoriPourAffichage->id
                            : null;

                        $nomGroupeInitial = $groupeFavoriPourAffichage?->nom
                            ?? 'Aucun groupe sélectionné';

                        $descriptionGroupeInitial = $groupeFavoriPourAffichage
                            ? ($groupeFavoriPourAffichage->description ?: 'Aucune description disponible.')
                            : 'Choisissez un groupe actif pour commencer.';

                        $nombreMembresInitial = $groupeFavoriPourAffichage
                            ? (
                                $groupeFavoriPourAffichage->membres_count
                                ?? $groupeFavoriPourAffichage->nombre_membres
                                ?? $groupeFavoriPourAffichage->membres->count()
                            )
                            : 0;

                        $statutGroupeInitial = $groupeFavoriPourAffichage
                            ? ($groupeFavoriPourAffichage->statut->libelle ?? 'Actif')
                            : 'Aucun groupe';

                        $montantInitial = $groupeFavoriPourAffichage
                            ? number_format(
                                (float) $groupeFavoriPourAffichage->montant_cotisation,
                                0,
                                ',',
                                ' '
                            ) . ' FCFA'
                            : '—';

                        $periodiciteInitiale = $groupeFavoriPourAffichage
                            ? (
                                $groupeFavoriPourAffichage->periodicite->libelle
                                ?? $groupeFavoriPourAffichage->periodicite->nom
                                ?? 'Non définie'
                            )
                            : '—';
                    @endphp

                    <section
                        class="profile-view"
                        id="profile-group-chat"
                        data-favorite-group-id="{{ $groupeFavoriId ?? '' }}"
                    >

                        <div class="p-context">

                            {{-- ==================================================
                                RÉPERTOIRE DES GROUPES
                            ================================================== --}}

                            <div class="p-group-directory">

                                <div class="p-directory-header">

                                    <div>
                                        <div class="p-kicker">MON RÉSEAU COMMUNAUTAIRE</div>

                                        <h3>Choisir un espace de discussion</h3>

                                        <p>
                                            Recherchez un groupe, consultez son activité et ouvrez
                                            l'espace correspondant. Définissez votre groupe favori
                                            pour retrouver directement ses discussions.
                                        </p>
                                    </div>

                                    <span class="p-directory-count" id="directoryGroupCount">
                                        {{ $groupesAccessibles->count() }}
                                        {{ $groupesAccessibles->count() > 1 ? 'groupes accessibles' : 'groupe accessible' }}
                                    </span>

                                </div>

                                {{-- ==================================================
                                    CONTEXTE DU GROUPE FAVORI
                                ================================================== --}}

                                <div
                                    class="p-favorite-context"
                                    id="favoriteGroupContext"
                                    data-favorite-id="{{ $groupeFavoriId ?? '' }}"
                                >

                                    <div class="p-favorite-context-icon">
                                        <i class="fa fa-star"></i>
                                    </div>

                                    <div class="p-favorite-context-info">

                                        <span>VOTRE GROUPE FAVORI</span>

                                        <strong id="favoriteGroupName">
                                            {{ $groupeFavoriPourAffichage?->nom ?? 'Aucun groupe favori' }}
                                        </strong>

                                        <small id="favoriteGroupDescription">
                                            @if($groupeFavoriPourAffichage)
                                                Vos discussions s'ouvriront par défaut sur ce groupe.
                                            @else
                                                Choisissez un groupe actif pour définir votre espace de discussion par défaut.
                                            @endif
                                        </small>

                                    </div>

                                    <span
                                        class="p-badge p-badge-favorite"
                                        id="favoriteGroupBadge"
                                        @if(!$groupeFavoriId) hidden @endif
                                    >
                                        <i class="fa fa-star"></i>
                                        Favori
                                    </span>

                                </div>

                                {{-- ==================================================
                                    OUTILS DE RECHERCHE ET DE FILTRAGE
                                ================================================== --}}

                                <div class="p-directory-tools">

                                    <div class="p-directory-search">
                                        <i class="fa fa-search"></i>

                                        <input
                                            type="search"
                                            class="p-control"
                                            id="groupDirectorySearch"
                                            placeholder="Rechercher un groupe..."
                                            autocomplete="off"
                                        >
                                    </div>

                                    <select class="p-control" id="groupDirectoryFilter">
                                        <option value="all">Tous mes groupes</option>
                                        <option value="active">Groupes actifs</option>
                                        <option value="suspended">Groupes suspendus</option>
                                        <option value="finished">Groupes terminés</option>
                                    </select>

                                    <select class="p-control" id="groupDirectorySort">
                                        <option value="activity">Activité récente</option>
                                        <option value="alphabetical">Ordre alphabétique</option>
                                        <option value="unread">Messages non lus</option>
                                        <option value="members">Nombre de membres</option>
                                    </select>

                                    {{-- FILTRE DU GROUPE FAVORI --}}

                                    <button
                                        type="button"
                                        class="p-favorite-filter"
                                        id="groupFavoritesOnly"
                                        aria-pressed="false"
                                        title="Afficher uniquement mon groupe favori"
                                    >
                                        <span class="p-favorite-filter-icon">
                                            <i class="fa fa-star"></i>
                                        </span>

                                        <span class="p-favorite-filter-label">
                                            Mon favori
                                        </span>

                                        <span class="p-favorite-filter-indicator"></span>
                                    </button>

                                </div>

                                {{-- ==================================================
                                    LISTE DES GROUPES
                                    Générée par script-groupe.blade.php.
                                ================================================== --}}

                                <div
                                    class="p-directory-list"
                                    id="groupDirectoryList"
                                    data-favorite-url="{{ route('GRP-UTIL-FAVORI') }}"
                                ></div>

                            </div>

                            {{-- ==================================================
                                MESSAGE D'ACCESSIBILITÉ
                            ================================================== --}}

                            <div
                                class="p-group-access-notice"
                                id="groupAccessNotice"
                                role="status"
                                aria-live="polite"
                            ></div>

                            {{-- ==================================================
                                GROUPE ACTUELLEMENT CONSULTÉ
                            ================================================== --}}

                            <div class="p-current-group-context">

                                <div>
                                    <label>GROUPE ACTUELLEMENT SÉLECTIONNÉ</label>

                                    <strong id="selectedGroupName">
                                        {{ $nomGroupeInitial }}
                                    </strong>

                                    <div
                                        class="p-muted p-small"
                                        id="selectedGroupDescription"
                                    >
                                        {{ $descriptionGroupeInitial }}
                                    </div>
                                </div>

                                <div>
                                    <label>CHANGER DE GROUPE</label>

                                    <select class="p-control" id="groupSelector">

                                        <option value="">
                                            Sélectionner un groupe
                                        </option>

                                        @foreach($groupesAccessibles as $groupe)

                                            @php
                                                $statutCode = $groupe->statut->code ?? null;
                                            @endphp

                                            <option
                                                value="{{ $groupe->id }}"
                                                @selected(
                                                    $groupeFavoriId
                                                    && (int) $groupe->id === $groupeFavoriId
                                                )
                                            >
                                                {{ $groupe->nom }}

                                                @if($statutCode === 'S-G-SUSPENDU')
                                                    (Suspendu)
                                                @elseif($statutCode === 'S-G-TERMINE')
                                                    (Terminé)
                                                @endif

                                            </option>

                                        @endforeach

                                    </select>
                                </div>

                            </div>

                        </div>

                        {{-- ==================================================
                            INDICATEURS DU GROUPE
                        ================================================== --}}

                        <div class="p-group-overview-grid">

                            <div class="p-group-stat">
                                <span>Participants</span>
                                <strong id="selectedGroupMembers">
                                    {{ $nombreMembresInitial }}
                                </strong>
                            </div>

                            <div class="p-group-stat">
                                <span>Statut</span>
                                <strong id="selectedGroupStatus">
                                    {{ $statutGroupeInitial }}
                                </strong>
                            </div>

                            <div class="p-group-stat">
                                <span>Cotisation</span>
                                <strong id="selectedGroupAmount">
                                    {{ $montantInitial }}
                                </strong>
                            </div>

                            <div class="p-group-stat">
                                <span>Périodicité</span>
                                <strong id="selectedGroupPeriod">
                                    {{ $periodiciteInitiale }}
                                </strong>
                            </div>

                        </div>

                        {{-- ==================================================
                            NAVIGATION ENTRE LES RUBRIQUES
                        ================================================== --}}

                        <div class="p-group-tabs">

                            <button
                                type="button"
                                class="p-group-tab active"
                                data-group-tab="group-discussions"
                            >
                                <i class="fa fa-comments"></i>
                                Discussions
                            </button>

                            <button
                                type="button"
                                class="p-group-tab"
                                data-group-tab="group-members"
                            >
                                <i class="fa fa-users"></i>
                                Membres
                            </button>

                            <button
                                type="button"
                                class="p-group-tab"
                                data-group-tab="group-proposals"
                            >
                                <i class="fa fa-lightbulb-o"></i>
                                Propositions
                            </button>

                            <button
                                type="button"
                                class="p-group-tab"
                                data-group-tab="group-finance"
                            >
                                <i class="fa fa-money"></i>
                                Cotisations
                            </button>

                            <button
                                type="button"
                                class="p-group-tab"
                                data-group-tab="group-documents"
                            >
                                <i class="fa fa-folder"></i>
                                Documents
                            </button>

                        </div>

                        {{-- ==================================================
                            FIL DE DISCUSSION
                        ================================================== --}}

                        <div class="p-group-subview active" id="group-discussions">

                            <div class="p-chat-layout">

                                <div class="p-card p-chat-window">

                                    <div class="p-chat-toolbar">

                                        <strong>
                                            <i class="fa fa-comments-o"></i>
                                            Fil de discussion général
                                        </strong>

                                        <div class="p-chat-filters">

                                            <button
                                                type="button"
                                                class="p-chat-filter active"
                                                data-chat-filter="all"
                                            >
                                                Tout
                                            </button>

                                            <button
                                                type="button"
                                                class="p-chat-filter"
                                                data-chat-filter="general"
                                            >
                                                Général
                                            </button>

                                            <button
                                                type="button"
                                                class="p-chat-filter"
                                                data-chat-filter="proposal"
                                            >
                                                Propositions
                                            </button>

                                            <button
                                                type="button"
                                                class="p-chat-filter"
                                                data-chat-filter="announcement"
                                            >
                                                Annonces
                                            </button>

                                        </div>

                                    </div>

                                    <div class="p-chat-messages" id="groupMessages"></div>

                                    <div class="p-chat-composer">

                                        <div class="p-replying" id="replyingIndicator">
                                            Réponse à un message

                                            <button
                                                type="button"
                                                id="cancelReply"
                                                class="p-btn p-btn-sm"
                                                style="float:right;"
                                            >
                                                Annuler
                                            </button>
                                        </div>

                                        <form id="groupMessageForm">

                                            <div class="p-composer-row">

                                                <textarea
                                                    id="groupMessageInput"
                                                    placeholder="Écrivez un message au groupe..."
                                                    required
                                                ></textarea>

                                                <button
                                                    class="p-btn p-btn-primary"
                                                    type="submit"
                                                    title="Envoyer"
                                                >
                                                    <i class="fa fa-paper-plane"></i>
                                                </button>

                                            </div>

                                            <div class="p-muted p-small mt-2">
                                                <i class="fa fa-info-circle"></i>
                                                Démonstration locale : aucun message n'est enregistré sur le serveur.
                                            </div>

                                        </form>

                                    </div>

                                </div>

                                {{-- PANNEAU LATÉRAL DES DISCUSSIONS --}}

                                <aside class="p-card p-chat-side">

                                    <h4>Membres présents</h4>

                                    <div id="chatMiniMembers"></div>

                                    <button
                                        type="button"
                                        class="p-btn p-btn-sm mt-3"
                                        data-open-group-tab="group-members"
                                    >
                                        Voir tous les membres
                                    </button>

                                    <div class="p-divider"></div>

                                    <h4>À retenir</h4>

                                    <p class="p-muted p-small">
                                        Les échanges sont propres au groupe sélectionné.
                                    </p>

                                    <p class="p-muted p-small">
                                        Les propositions peuvent être consultées dans l'onglet dédié.
                                    </p>

                                </aside>

                            </div>

                        </div>

                        {{-- ==================================================
                            MEMBRES DU GROUPE
                        ================================================== --}}

                        <div class="p-group-subview" id="group-members">

                            <div class="p-card p-panel">

                                <div class="p-panel-header">

                                    <div>
                                        <h3>Participants du groupe</h3>
                                        <p>Consultez les fiches des membres.</p>
                                    </div>

                                    <input
                                        type="search"
                                        id="memberSearch"
                                        class="p-control"
                                        style="max-width:220px;"
                                        placeholder="Rechercher un membre..."
                                    >

                                </div>

                                <div class="p-member-grid" id="groupMemberGrid"></div>

                            </div>

                        </div>

                        {{-- ==================================================
                            PROPOSITIONS
                        ================================================== --}}

                        <div class="p-group-subview" id="group-proposals">

                            <div class="p-card p-panel">

                                <div class="p-panel-header">

                                    <div>
                                        <h3>Propositions et décisions</h3>
                                        <p>Les membres peuvent soumettre des idées et voter.</p>
                                    </div>

                                    <button
                                        type="button"
                                        class="p-btn p-btn-primary p-btn-sm"
                                        id="showProposalForm"
                                    >
                                        <i class="fa fa-plus"></i>
                                        Nouvelle proposition
                                    </button>

                                </div>

                                <form
                                    id="proposalForm"
                                    style="display:none;"
                                    class="mb-3"
                                >

                                    <div class="p-field">
                                        <label>Titre de la proposition</label>

                                        <input
                                            class="p-control"
                                            id="proposalTitle"
                                            required
                                            placeholder="Ex. : Changer la date de cotisation"
                                        >
                                    </div>

                                    <div class="p-field">
                                        <label>Description</label>

                                        <textarea
                                            class="p-control"
                                            id="proposalDescription"
                                            required
                                            placeholder="Expliquez votre proposition..."
                                        ></textarea>
                                    </div>

                                    <button type="submit" class="p-btn p-btn-primary">
                                        Publier la proposition
                                    </button>

                                    <button
                                        type="button"
                                        class="p-btn"
                                        id="cancelProposal"
                                    >
                                        Annuler
                                    </button>

                                </form>

                                <div id="proposalList"></div>

                            </div>

                        </div>

                        {{-- ==================================================
                            COTISATIONS
                        ================================================== --}}

                        <div class="p-group-subview" id="group-finance">

                            <div class="p-card p-panel">

                                <div class="p-panel-header">

                                    <div>
                                        <h3>Suivi des cotisations</h3>
                                        <p>
                                            Exemples de suivi financier du groupe sélectionné.
                                        </p>
                                    </div>

                                    <span class="p-badge p-badge-orange">
                                        Données de démonstration
                                    </span>

                                </div>

                                <div class="p-table-wrap">

                                    <table class="p-table">

                                        <thead>
                                            <tr>
                                                <th>Participant</th>
                                                <th>Période</th>
                                                <th>Montant</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>

                                        <tbody id="financeTable"></tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                        {{-- ==================================================
                            DOCUMENTS DU GROUPE
                        ================================================== --}}

                        <div class="p-group-subview" id="group-documents">

                            <div class="p-card p-panel">

                                <div class="p-panel-header">
                                    <div>
                                        <h3>Documents du groupe</h3>
                                        <p>Règlements, comptes rendus et documents partagés.</p>
                                    </div>
                                </div>

                                <div class="p-empty">
                                    <i class="fa fa-folder-open-o"></i>

                                    <h4>Bibliothèque documentaire</h4>

                                    <p>
                                        Cette zone accueillera les documents accessibles
                                        aux membres autorisés du groupe.
                                    </p>
                                </div>

                            </div>

                        </div>

                    </section>

                    {{-- ==================================================
                        INVITATIONS REÇUES
                    ================================================== --}}

                    @include(
                        'dependances.templates.admins.gestions.communautes.profils._includes.invitations.invitation-liste'
                    )

                    {{-- ==================================================
                        MESSAGES PRIVÉS
                    ================================================== --}}

                    <section class="profile-view" id="profile-private-chat">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">MESSAGERIE PERSONNELLE</div>
                                    <h3>Mes conversations privées</h3>
                                    <p>Échanges individuels de démonstration entre participants.</p>
                                </div>
                            </div>

                            <div class="p-support-layout">

                                <div class="p-card p-support-list">

                                    <button class="p-support-ticket active" data-private-contact="1">
                                        <strong>Anne-Marie</strong>
                                        <small>À propos de la prochaine réunion</small>
                                    </button>

                                    <button class="p-support-ticket" data-private-contact="2">
                                        <strong>Patrick</strong>
                                        <small>Une question sur le groupe</small>
                                    </button>

                                </div>

                                <div class="p-card p-support-chat">

                                    <div class="p-chat-toolbar">
                                        <strong id="privateContactName">Conversation avec Anne-Marie</strong>
                                        <span class="p-badge p-badge-green">Privé</span>
                                    </div>

                                    <div class="p-support-chat-body" id="privateChatBody">
                                        <div class="p-support-line">
                                            Bonjour, as-tu vu la proposition concernant la réunion ?
                                        </div>

                                        <div class="p-support-line mine">
                                            Oui, je vais la consulter.
                                        </div>
                                    </div>

                                    <form class="p-chat-composer" id="privateMessageForm">

                                        <div class="p-composer-row">

                                            <textarea
                                                id="privateMessageInput"
                                                placeholder="Écrire un message..."
                                                required
                                            ></textarea>

                                            <button class="p-btn p-btn-primary" type="submit">
                                                <i class="fa fa-paper-plane"></i>
                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>
                    </section>

                    {{-- ==================================================
                        ASSISTANCE ADMINISTRATIVE
                    ================================================== --}}

                    <section class="profile-view" id="profile-support">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">SERVICE ADMINISTRATIF</div>
                                    <h3>Contacter l'administration</h3>
                                    <p>Un espace distinct des discussions entre membres.</p>
                                </div>

                                <span class="p-badge p-badge-cyan">Support</span>
                            </div>

                            <div class="p-support-layout">

                                <div class="p-card p-support-list">

                                    <button class="p-support-ticket active" data-support-ticket="1">
                                        <strong>Problème de compte</strong>
                                        <small>Demande en cours · #DEMO-001</small>
                                    </button>

                                    <button class="p-support-ticket" data-support-ticket="2">
                                        <strong>Question sur une tontine</strong>
                                        <small>Réponse disponible · #DEMO-002</small>
                                    </button>

                                    <button class="p-btn p-btn-primary p-btn-sm mt-2" id="newSupportTicket">
                                        <i class="fa fa-plus"></i> Nouvelle demande
                                    </button>

                                </div>

                                <div class="p-card p-support-chat">

                                    <div class="p-chat-toolbar">
                                        <strong id="supportTicketTitle">Problème de compte</strong>
                                        <span class="p-badge p-badge-orange" id="supportTicketStatus">
                                            En cours
                                        </span>
                                    </div>

                                    <div class="p-support-chat-body" id="supportChatBody">

                                        <div class="p-support-line">
                                            <strong>Administration</strong><br>
                                            Bonjour, nous avons bien reçu votre demande.
                                            Pouvez-vous préciser le problème rencontré ?
                                        </div>

                                        <div class="p-support-line mine">
                                            Bonjour, j'aimerais obtenir des informations
                                            sur la mise à jour de mon compte.
                                        </div>

                                    </div>

                                    <form class="p-chat-composer" id="supportMessageForm">

                                        <div class="p-composer-row">

                                            <textarea
                                                id="supportMessageInput"
                                                placeholder="Répondre à l'administration..."
                                                required
                                            ></textarea>

                                            <button class="p-btn p-btn-primary" type="submit">
                                                <i class="fa fa-paper-plane"></i>
                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>
                    </section>

                    {{-- ==================================================
                        MEMBRES ET PROFILS
                    ================================================== --}}

                    <section class="profile-view" id="profile-members">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">ANNUAIRE COMMUNAUTAIRE</div>
                                    <h3>Les membres de mes groupes</h3>
                                    <p>Sélectionnez un groupe puis consultez les profils autorisés.</p>
                                </div>
                            </div>

                            <div class="p-context">

                                <div>
                                    <label>GROUPE À CONSULTER</label>
                                    <span class="p-muted p-small">
                                        Les membres affichés changent selon le groupe choisi.
                                    </span>
                                </div>

                                <select class="p-control" id="memberGroupSelector">
                                    <option value="">Sélectionner un groupe</option>

                                    @foreach($groupesAccessibles as $groupe)
                                        <option value="{{ $groupe->id }}">
                                            {{ $groupe->nom }}

                                            @if(($groupe->statut->code ?? null) === 'S-G-SUSPENDU')
                                                (Suspendu)
                                            @elseif(($groupe->statut->code ?? null) === 'S-G-TERMINE')
                                                (Terminé)
                                            @endif
                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            <div class="p-member-grid" id="allMembersGrid"></div>

                        </div>
                    </section>

                    {{-- ==================================================
                        COTISATIONS ET SUIVI
                    ================================================== --}}

                    <section class="profile-view" id="profile-finance">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">SUIVI FINANCIER</div>
                                    <h3>Mes cotisations</h3>
                                    <p>Exemples fictifs de contributions dans les groupes.</p>
                                </div>
                            </div>

                            <div class="p-context">

                                <div>
                                    <label>FILTRER PAR GROUPE</label>
                                    <span class="p-muted p-small">Sélectionnez une tontine.</span>
                                </div>

                                <select class="p-control" id="financeGroupSelector">
                                    <option value="">Sélectionner un groupe</option>

                                    @foreach($groupesAccessibles as $groupe)
                                        <option value="{{ $groupe->id }}">
                                            {{ $groupe->nom }}

                                            @if(($groupe->statut->code ?? null) === 'S-G-SUSPENDU')
                                                (Suspendu)
                                            @elseif(($groupe->statut->code ?? null) === 'S-G-TERMINE')
                                                (Terminé)
                                            @endif
                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            <div class="p-table-wrap">

                                <table class="p-table">

                                    <thead>
                                        <tr>
                                            <th>Groupe</th>
                                            <th>Période</th>
                                            <th>Montant</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>

                                    <tbody id="personalFinanceTable"></tbody>

                                </table>

                            </div>

                        </div>
                    </section>

                    {{-- ==================================================
                        PROPOSITIONS ET VOTES
                    ================================================== --}}

                    <section class="profile-view" id="profile-proposals">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">PARTICIPATION COLLECTIVE</div>
                                    <h3>Propositions et votes</h3>
                                    <p>Retrouvez les propositions des groupes auxquels vous participez.</p>
                                </div>
                            </div>

                            <div class="p-context">

                                <div>
                                    <label>GROUPE</label>
                                    <span class="p-muted p-small">Filtrer les propositions.</span>
                                </div>

                                <select class="p-control" id="proposalGroupSelector">
                                    <option value="">Sélectionner un groupe</option>

                                    @foreach($groupesAccessibles as $groupe)
                                        <option value="{{ $groupe->id }}">
                                            {{ $groupe->nom }}

                                            @if(($groupe->statut->code ?? null) === 'S-G-SUSPENDU')
                                                (Suspendu)
                                            @elseif(($groupe->statut->code ?? null) === 'S-G-TERMINE')
                                                (Terminé)
                                            @endif
                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            <div id="allProposalList"></div>

                        </div>
                    </section>

                    {{-- ==================================================
                        NOTIFICATIONS
                    ================================================== --}}

                    <section class="profile-view" id="profile-notifications">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">

                                <div>
                                    <div class="p-kicker">CENTRE DE NOTIFICATIONS</div>
                                    <h3>Mes notifications</h3>
                                    <p>Les événements importants de votre compte et de vos groupes.</p>
                                </div>

                                <button class="p-btn p-btn-sm" id="markNotificationsRead">
                                    Tout marquer comme lu
                                </button>

                            </div>

                            <div id="notificationList">

                                {{-- NOTIFICATION LIÉE AUX INVITATIONS --}}

                                @include(
                                    'dependances.templates.admins.gestions.communautes.profils._includes.invitations.invitation-apercu',
                                    ['emplacement' => 'notification']
                                )

                                <div class="p-mini-member">

                                    <div class="p-mini-avatar">
                                        <i class="fa fa-comments"></i>
                                    </div>

                                    <div>
                                        <strong>Nouvelle réponse dans une discussion</strong>
                                        <small>Les Bâtisseurs · Aujourd'hui</small>
                                    </div>

                                    <span class="p-badge p-badge-cyan">Nouveau</span>

                                </div>

                                <div class="p-mini-member">

                                    <div class="p-mini-avatar">
                                        <i class="fa fa-money"></i>
                                    </div>

                                    <div>
                                        <strong>Une cotisation a été validée</strong>
                                        <small>Solidarité Plus · Hier</small>
                                    </div>

                                </div>

                                <div class="p-mini-member">

                                    <div class="p-mini-avatar">
                                        <i class="fa fa-shield"></i>
                                    </div>

                                    <div>
                                        <strong>Réponse de l'administration</strong>
                                        <small>Votre demande de compte · Hier</small>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </section>

                    {{-- ==================================================
                        DOCUMENTS PERSONNELS
                    ================================================== --}}

                    <section class="profile-view" id="profile-documents">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">DOCUMENTS PERSONNELS</div>
                                    <h3>Mes pièces justificatives</h3>
                                    <p>Documents associés à votre identité et à votre compte.</p>
                                </div>
                            </div>

                            <div class="p-empty">
                                <i class="fa fa-folder-open-o"></i>

                                <h4>Votre espace documentaire</h4>

                                <p>
                                    Cette rubrique sera raccordée à tes pièces justificatives existantes :
                                    type, numéro, fichier et date d'expiration.
                                </p>
                            </div>

                        </div>
                    </section>

                    {{-- ==================================================
                        SÉCURITÉ ET AIDE
                    ================================================== --}}

                    <section class="profile-view" id="profile-security">

                        <div class="p-card p-panel">

                            <div class="p-panel-header">
                                <div>
                                    <div class="p-kicker">PROTECTION DU COMPTE</div>
                                    <h3>Sécurité, confidentialité et assistance</h3>
                                    <p>Les paramètres de protection de votre compte.</p>
                                </div>
                            </div>

                            <div class="p-mini-member">

                                <div class="p-mini-avatar">
                                    <i class="fa fa-key"></i>
                                </div>

                                <div>
                                    <strong>Mot de passe</strong>
                                    <small>Gestion de votre accès.</small>
                                </div>

                                <button class="p-btn p-btn-sm">Consulter</button>

                            </div>

                            <div class="p-mini-member">

                                <div class="p-mini-avatar">
                                    <i class="fa fa-lock"></i>
                                </div>

                                <div>
                                    <strong>Confidentialité</strong>
                                    <small>Informations personnelles et visibilité.</small>
                                </div>

                                <button class="p-btn p-btn-sm">Consulter</button>

                            </div>

                            <div class="p-mini-member">

                                <div class="p-mini-avatar">
                                    <i class="fa fa-question-circle"></i>
                                </div>

                                <div>
                                    <strong>Centre d'aide</strong>
                                    <small>Questions et demandes d'assistance.</small>
                                </div>

                                <button class="p-btn p-btn-sm" data-open-view="profile-support">
                                    Contacter
                                </button>

                            </div>

                        </div>
                    </section>

                </main>
            </div>
        </div>
    </div>

    {{-- ==========================================================
        MODALE DE CONSULTATION D'UN MEMBRE
    ========================================================== --}}

    <div class="modal fade" id="pMemberModal" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Profil du participant</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="d-flex align-items-center mb-3">

                        <div class="p-avatar mr-3" id="modalMemberInitials">JD</div>

                        <div>
                            <h4
                                id="modalMemberName"
                                style="font-size:15px;font-weight:800;margin:0 0 5px;"
                            >
                                Jean-Daniel
                            </h4>

                            <span class="p-badge p-badge-green" id="modalMemberRole">
                                Membre
                            </span>
                        </div>

                    </div>

                    <div class="p-profile-detail">
                        <span>Groupe</span>
                        <strong id="modalMemberGroup">Les Bâtisseurs</strong>
                    </div>

                    <div class="p-profile-detail">
                        <span>Participation depuis</span>
                        <strong id="modalMemberSince">Janvier 2026</strong>
                    </div>

                    <div class="p-profile-detail">
                        <span>Statut</span>
                        <strong id="modalMemberStatus">Actif</strong>
                    </div>

                    <div class="p-profile-detail">
                        <span>Contribution</span>
                        <strong id="modalMemberContribution">Information de démonstration</strong>
                    </div>

                    <div class="p-security-note mt-3" style="color:var(--p-muted);font-size:10px;line-height:1.6;">
                        <i class="fa fa-lock"></i>
                        Les coordonnées privées et les pièces justificatives ne sont pas exposées
                        dans cette fiche de démonstration.
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="p-btn" data-dismiss="modal">
                        Fermer
                    </button>

                    <button type="button" class="p-btn p-btn-primary" id="modalPrivateMessage">
                        <i class="fa fa-comment"></i> Écrire un message
                    </button>

                </div>

            </div>
        </div>
    </div>

    {{-- ==========================================================
        STYLE DU FILTRE FAVORI
        À déplacer dans la feuille CSS principale si possible.
    ========================================================== --}}

    <style>
        .p-favorite-filter {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 118px;
            height: 43px;
            padding: 0 15px;
            overflow: hidden;
            border: 1px solid rgba(132, 130, 131, .19);
            border-radius: 11px;
            background: rgba(255, 255, 255, .025);
            color: #929096;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .45px;
            white-space: nowrap;
            cursor: pointer;
            transition:
                background .25s ease,
                border-color .25s ease,
                color .25s ease,
                box-shadow .25s ease,
                transform .25s ease;
        }

        .p-favorite-filter::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                110deg,
                transparent 20%,
                rgba(0, 217, 239, .08) 50%,
                transparent 80%
            );
            opacity: 0;
            transform: translateX(-100%);
            transition: opacity .3s ease, transform .5s ease;
        }

        .p-favorite-filter:hover::before {
            opacity: 1;
            transform: translateX(100%);
        }

        .p-favorite-filter:hover {
            color: #e8fcff;
            border-color: rgba(0, 217, 239, .35);
            background: rgba(0, 217, 239, .045);
            transform: translateY(-1px);
        }

        .p-favorite-filter-icon {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 23px;
            height: 23px;
            border-radius: 7px;
            background: rgba(255, 255, 255, .045);
            transition: background .25s ease, color .25s ease;
        }

        .p-favorite-filter-icon i {
            font-size: 11px;
            color: #85838b;
            transition: color .25s ease, transform .25s ease;
        }

        .p-favorite-filter-label {
            position: relative;
            z-index: 1;
        }

        .p-favorite-filter-indicator {
            position: relative;
            z-index: 1;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #55535a;
            transition: background .25s ease, box-shadow .25s ease;
        }

        .p-favorite-filter.active,
        .p-favorite-filter[aria-pressed="true"] {
            color: #00e5ff;
            border-color: rgba(0, 217, 239, .48);
            background: linear-gradient(
                135deg,
                rgba(0, 217, 239, .12),
                rgba(0, 217, 239, .035)
            );
            box-shadow:
                inset 0 0 15px rgba(0, 217, 239, .035),
                0 0 16px rgba(0, 217, 239, .055);
        }

        .p-favorite-filter.active .p-favorite-filter-icon,
        .p-favorite-filter[aria-pressed="true"] .p-favorite-filter-icon {
            background: rgba(0, 217, 239, .13);
        }

        .p-favorite-filter.active .p-favorite-filter-icon i,
        .p-favorite-filter[aria-pressed="true"] .p-favorite-filter-icon i {
            color: #00e5ff;
            transform: scale(1.12);
        }

        .p-favorite-filter.active .p-favorite-filter-indicator,
        .p-favorite-filter[aria-pressed="true"] .p-favorite-filter-indicator {
            background: #00e5ff;
            box-shadow: 0 0 8px rgba(0, 229, 255, .8);
        }

        .p-favorite-filter:focus-visible {
            outline: 2px solid rgba(0, 217, 239, .65);
            outline-offset: 3px;
        }

        .p-favorite-filter:active {
            transform: scale(.97);
        }

        @media (max-width: 576px) {
            .p-favorite-filter {
                min-width: 108px;
                height: 40px;
                padding: 0 11px;
                gap: 8px;
            }
        }
    </style>

@endsection





@section('footer')
<script>
(function () {
    'use strict';

    /* ==========================================================
       PROTECTION CONTRE UNE DOUBLE INITIALISATION
    ========================================================== */

    if (window.__personalSpaceInitialized) return;
    window.__personalSpaceInitialized = true;

    document.addEventListener('DOMContentLoaded', function () {

        /* ==========================================================
           1. OUTILS GÉNÉRAUX
        ========================================================== */

        const $ = (selector, root = document) =>
            root.querySelector(selector);

        const $$ = (selector, root = document) =>
            Array.from(root.querySelectorAll(selector));

        const escapeText = value => String(value ?? '');

        function element(tag, className, content) {
            const node = document.createElement(tag);

            if (className) node.className = className;

            if (content !== undefined) {
                node.textContent = escapeText(content);
            }

            return node;
        }

        function appendText(parent, tag, className, content) {
            const node = element(tag, className, content);
            parent.appendChild(node);
            return node;
        }

        function initials(name) {
            return String(name || 'Utilisateur')
                .trim()
                .split(/\s+/)
                .slice(0, 2)
                .map(part => part.charAt(0).toUpperCase())
                .join('');
        }

        function currentTime() {
            return new Date().toLocaleTimeString('fr-FR', {
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function emptyState(container, icon, title, description) {
            if (!container) return;

            container.replaceChildren();

            const wrapper = element('div', 'p-empty');
            const symbol = element('i', 'fa ' + icon);
            const heading = element('h4', '', title);
            const paragraph = element('p', '', description);

            wrapper.append(symbol, heading, paragraph);
            container.appendChild(wrapper);
        }

        function showLocalNotice(message) {
            let notice = $('#profileLocalNotice');

            if (!notice) {
                notice = element('div');
                notice.id = 'profileLocalNotice';

                notice.style.cssText = [
                    'position:fixed',
                    'right:20px',
                    'bottom:20px',
                    'z-index:99999',
                    'max-width:340px',
                    'padding:13px 17px',
                    'border:1px solid rgba(0,229,255,.3)',
                    'border-radius:10px',
                    'background:#111116',
                    'color:#fff',
                    'font-size:11px',
                    'box-shadow:0 10px 35px rgba(0,0,0,.4)'
                ].join(';');

                document.body.appendChild(notice);
            }

            notice.textContent = message;
            notice.style.display = 'block';

            clearTimeout(notice._hideTimer);

            notice._hideTimer = setTimeout(function () {
                notice.style.display = 'none';
            }, 3000);
        }

        function getCurrentUserName() {
            return @json($profileFullName ?: 'Vous');
        }

        function getCurrentUserInitials() {
            return @json($profileInitials ?: 'VO');
        }

        /* ==========================================================
           2. SÉCURISATION DE LA MODALE PROFIL
        ========================================================== */

        const memberModal = $('#pMemberModal');

        if (
            memberModal &&
            window.jQuery &&
            typeof window.jQuery.fn.modal === 'function'
        ) {
            window.jQuery(memberModal).on(
                'hidden.bs.modal',
                function () {
                    if (!document.querySelector('.modal.show')) {
                        document.body.classList.remove('modal-open');
                    }
                }
            );
        }

        /* ==========================================================
           3. MODULE GROUPES
           Le fichier inclus partage le même scope JavaScript.
        ========================================================== */

        @include('dependances.templates.admins.gestions.communautes.profils._includes.script-groupe')


        /* ==========================================================
           4. ÉTAT ET VALIDATION DU GROUPE COURANT
        ========================================================== */

        function obtenirGroupeOperationnel() {

            if (
                typeof selectedGroupId === 'undefined' ||
                !selectedGroupId ||
                typeof groups === 'undefined'
            ) {
                return null;
            }

            const group = groups[String(selectedGroupId)];

            if (!group || !isGroupOperational(group)) {
                return null;
            }

            return group;
        }

        function exigerGroupeOperationnel(message) {

            const group = obtenirGroupeOperationnel();

            if (!group) {
                showLocalNotice(
                    message ||
                    'Choisissez un groupe actif avant de continuer.'
                );

                return false;
            }

            return true;
        }


        /* ==========================================================
           5. MEMBRES PAR GROUPE

           DONNÉES DE DÉMONSTRATION :
           Elles seront remplacées par les données Laravel.
        ========================================================== */

        const membersByGroup = {

            1: [
                {
                    id: 101,
                    name: 'Jean-Daniel Moussavou',
                    role: 'Créateur',
                    since: 'Janvier 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                },
                {
                    id: 102,
                    name: 'Anne-Marie Obame',
                    role: 'Membre',
                    since: 'Janvier 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                },
                {
                    id: 103,
                    name: 'Patrick Mba',
                    role: 'Trésorier',
                    since: 'Février 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                },
                {
                    id: 104,
                    name: 'Marie-Louise Nguema',
                    role: 'Membre',
                    since: 'Février 2026',
                    status: 'Actif',
                    contribution: 'En attente'
                },
                {
                    id: 105,
                    name: 'David Essono',
                    role: 'Secrétaire',
                    since: 'Mars 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                },
                {
                    id: 106,
                    name: 'Sarah Ndong',
                    role: 'Membre',
                    since: 'Mars 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                }
            ],

            2: [
                {
                    id: 201,
                    name: 'Patrick Mba',
                    role: 'Créateur',
                    since: 'Février 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                },
                {
                    id: 202,
                    name: 'Anne-Marie Obame',
                    role: 'Membre',
                    since: 'Février 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                },
                {
                    id: 203,
                    name: 'David Essono',
                    role: 'Membre',
                    since: 'Mars 2026',
                    status: 'Actif',
                    contribution: 'En attente'
                },
                {
                    id: 204,
                    name: 'Clarisse Andeme',
                    role: 'Trésorière',
                    since: 'Mars 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                },
                {
                    id: 205,
                    name: 'Kevin Mba',
                    role: 'Membre',
                    since: 'Avril 2026',
                    status: 'Actif',
                    contribution: 'À jour'
                }
            ]
        };


        /* ==========================================================
           6. DISCUSSIONS PAR GROUPE

           DONNÉES DE DÉMONSTRATION
        ========================================================== */

        let messageSequence = 100;

        const messagesByGroup = {

            1: [
                {
                    id: 1,
                    author: 'Jean-Daniel Moussavou',
                    initials: 'JM',
                    time: '09:15',
                    type: 'general',
                    text: 'Bonjour à tous ! J’espère que chacun se porte bien. Nous pouvons commencer à préparer notre prochaine rencontre.',
                    mine: false,
                    replies: [
                        {
                            author: 'Anne-Marie Obame',
                            text: 'Bonjour ! Je suis disponible pour la rencontre.',
                            time: '09:22'
                        }
                    ]
                },
                {
                    id: 2,
                    author: 'Patrick Mba',
                    initials: 'PM',
                    time: '10:05',
                    type: 'announcement',
                    text: 'Petit rappel : pensez à vérifier votre situation de cotisation avant la prochaine échéance.',
                    mine: false,
                    replies: []
                },
                {
                    id: 3,
                    author: 'Anne-Marie Obame',
                    initials: 'AO',
                    time: '10:30',
                    type: 'proposal',
                    text: 'Je propose que nous étudiions la possibilité de décaler notre prochaine réunion au samedi.',
                    mine: false,
                    replies: []
                }
            ],

            2: [
                {
                    id: 4,
                    author: 'Patrick Mba',
                    initials: 'PM',
                    time: '08:40',
                    type: 'general',
                    text: 'Bienvenue dans notre espace de discussion. N’hésitez pas à partager vos idées.',
                    mine: false,
                    replies: []
                },
                {
                    id: 5,
                    author: 'Clarisse Andeme',
                    initials: 'CA',
                    time: '09:10',
                    type: 'announcement',
                    text: 'La prochaine vérification des cotisations sera effectuée cette semaine.',
                    mine: false,
                    replies: []
                }
            ]
        };


        /* ==========================================================
           7. PROPOSITIONS PAR GROUPE

           DONNÉES DE DÉMONSTRATION
        ========================================================== */

        let proposalSequence = 20;

        const proposalsByGroup = {

            1: [
                {
                    id: 1,
                    title: 'Décaler la prochaine réunion au samedi',
                    description: 'Organiser notre prochaine rencontre le samedi afin de permettre à davantage de membres d’être présents.',
                    author: 'Anne-Marie Obame',
                    votesYes: 7,
                    votesNo: 2,
                    status: 'En cours',
                    voted: null
                },
                {
                    id: 2,
                    title: 'Créer un fonds de solidarité',
                    description: 'Étudier la mise en place d’un fonds destiné à accompagner les membres en difficulté.',
                    author: 'Patrick Mba',
                    votesYes: 9,
                    votesNo: 1,
                    status: 'En cours',
                    voted: null
                }
            ],

            2: [
                {
                    id: 3,
                    title: 'Organiser une rencontre communautaire',
                    description: 'Prévoir une rencontre pour faire le point sur les objectifs du groupe.',
                    author: 'Clarisse Andeme',
                    votesYes: 5,
                    votesNo: 1,
                    status: 'En cours',
                    voted: null
                }
            ]
        };


        /* ==========================================================
           8. DONNÉES FINANCIÈRES

           DONNÉES DE DÉMONSTRATION
        ========================================================== */

        const financeByGroup = {

            1: [
                {
                    member: 'Jean-Daniel Moussavou',
                    period: 'Décembre 2026',
                    amount: '25 000 FCFA',
                    date: '05/12/2026',
                    status: 'Validée'
                },
                {
                    member: 'Anne-Marie Obame',
                    period: 'Décembre 2026',
                    amount: '25 000 FCFA',
                    date: '06/12/2026',
                    status: 'Validée'
                },
                {
                    member: 'Patrick Mba',
                    period: 'Décembre 2026',
                    amount: '25 000 FCFA',
                    date: '08/12/2026',
                    status: 'Validée'
                },
                {
                    member: 'Marie-Louise Nguema',
                    period: 'Décembre 2026',
                    amount: '25 000 FCFA',
                    date: '—',
                    status: 'En attente'
                }
            ],

            2: [
                {
                    member: 'Patrick Mba',
                    period: 'Semaine 50',
                    amount: '10 000 FCFA',
                    date: '14/12/2026',
                    status: 'Validée'
                },
                {
                    member: 'Anne-Marie Obame',
                    period: 'Semaine 50',
                    amount: '10 000 FCFA',
                    date: '15/12/2026',
                    status: 'Validée'
                },
                {
                    member: 'David Essono',
                    period: 'Semaine 50',
                    amount: '10 000 FCFA',
                    date: '—',
                    status: 'En attente'
                }
            ]
        };


        /* ==========================================================
           9. NAVIGATION ENTRE LES RUBRIQUES
        ========================================================== */

        let currentViewId = null;

        function openView(viewId) {

            const target = document.getElementById(viewId);

            if (
                !target ||
                !target.classList.contains('profile-view')
            ) {
                return;
            }

            /*
             * L'espace Discussions nécessite un groupe actif.
             * On ne laisse pas l'utilisateur entrer dans une vue vide
             * ou dans un groupe non opérationnel.
             */

            if (
                viewId === 'profile-group-chat' &&
                !obtenirGroupeOperationnel()
            ) {
                showLocalNotice(
                    'Définissez ou ouvrez un groupe actif pour accéder aux discussions.'
                );

                return;
            }

            const viewChanged = currentViewId !== viewId;

            $$('.profile-view').forEach(view => {
                view.classList.toggle('active', view === target);
            });

            $$('.p-nav[data-view]').forEach(button => {
                button.classList.toggle(
                    'active',
                    button.dataset.view === viewId
                );
            });

            currentViewId = viewId;

            switch (viewId) {

                case 'profile-group-chat':
                    renderCurrentGroup();
                    break;

                case 'profile-members':
                    renderAllMembers();
                    break;

                case 'profile-finance':
                    renderPersonalFinance();
                    break;

                case 'profile-proposals':
                    renderAllProposals();
                    break;

                case 'profile-private-chat':
                    renderPrivateConversation();
                    break;

                case 'profile-support':
                    renderSupportConversation();
                    break;

                case 'profile-notifications':
                    updateUnreadMetric();
                    break;
            }

            if (viewChanged) {
                window.scrollTo(0, 0);
            }
        }


        document.addEventListener('click', function (event) {

            const target = event.target;

            if (!(target instanceof Element)) return;

            const navButton = target.closest('.p-nav[data-view]');

            if (navButton) {
                event.preventDefault();
                openView(navButton.dataset.view);
                return;
            }

            const openButton = target.closest('[data-open-view]');

            if (openButton) {
                event.preventDefault();
                openView(openButton.dataset.openView);
            }
        });


        /* ==========================================================
           10. DISCUSSIONS : AFFICHAGE
        ========================================================== */

        function renderMessages() {

            const container = $('#groupMessages');

            if (!container) return;

            container.replaceChildren();

            if (!obtenirGroupeOperationnel()) {
                emptyState(
                    container,
                    'fa-comments-o',
                    'Aucun groupe sélectionné',
                    'Choisissez un groupe actif pour consulter ses discussions.'
                );

                return;
            }

            const messages = messagesByGroup[selectedGroupId] || [];

            const filtered = messages.filter(message =>
                selectedChatFilter === 'all' ||
                message.type === selectedChatFilter
            );

            if (!filtered.length) {
                emptyState(
                    container,
                    'fa-comments-o',
                    'Aucun message',
                    'Aucun message ne correspond à ce filtre dans ce groupe.'
                );

                return;
            }

            filtered.forEach(message => {

                const row = element(
                    'div',
                    'p-message' + (message.mine ? ' mine' : '')
                );

                const avatar = element(
                    'div',
                    'p-message-avatar',
                    message.initials || initials(message.author)
                );

                const content = element('div', 'p-message-content');

                const author = element(
                    'div',
                    'p-message-author',
                    message.author + ' · ' + message.time
                );

                const bubble = element(
                    'div',
                    'p-message-bubble',
                    message.text
                );

                const typeLabel =
                    message.type === 'announcement'
                        ? 'Annonce'
                        : message.type === 'proposal'
                            ? 'Proposition'
                            : 'Discussion générale';

                const time = element(
                    'small',
                    'p-message-time',
                    typeLabel
                );

                const actions = element('div', 'p-message-actions');

                const replyButton = element(
                    'button',
                    '',
                    'Répondre'
                );

                replyButton.type = 'button';
                replyButton.dataset.replyId = message.id;

                actions.appendChild(replyButton);

                content.append(author, bubble, time, actions);

                if (message.replies && message.replies.length) {

                    const replies = element('div', 'p-replies');

                    message.replies.forEach(reply => {

                        const line = element('div', 'p-reply');

                        line.append(
                            element('strong', '', reply.author + ' : '),
                            document.createTextNode(reply.text)
                        );

                        if (reply.time) {
                            line.appendChild(
                                element(
                                    'small',
                                    'p-message-time',
                                    reply.time
                                )
                            );
                        }

                        replies.appendChild(line);
                    });

                    content.appendChild(replies);
                }

                row.append(avatar, content);
                container.appendChild(row);
            });

            container.scrollTop = container.scrollHeight;
        }


        function renderMiniMembers() {

            const container = $('#chatMiniMembers');

            if (!container) return;

            container.replaceChildren();

            if (!obtenirGroupeOperationnel()) {
                emptyState(
                    container,
                    'fa-users',
                    'Aucun groupe sélectionné',
                    'Les membres apparaîtront ici lorsque vous ouvrirez un groupe actif.'
                );

                return;
            }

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
           11. RÉPONSES AUX MESSAGES
        ========================================================== */

        function resetReplyIndicator() {

            const indicator = $('#replyingIndicator');

            if (!indicator) return;

            const cancel = $('#cancelReply');

            indicator.style.display = 'none';
            indicator.textContent = 'Réponse à un message';

            if (cancel) {
                indicator.appendChild(cancel);
            }
        }


        function setReplyTarget(messageId) {

            if (!exigerGroupeOperationnel()) return;

            const messages = messagesByGroup[selectedGroupId] || [];

            const message = messages.find(item =>
                String(item.id) === String(messageId)
            );

            if (!message) return;

            replyTargetId = message.id;

            const indicator = $('#replyingIndicator');
            const cancel = $('#cancelReply');

            if (indicator) {

                indicator.style.display = 'block';

                indicator.textContent =
                    'Réponse à ' +
                    message.author +
                    ' : ' +
                    message.text.substring(0, 65) +
                    (message.text.length > 65 ? '…' : ' ');

                if (cancel) {
                    indicator.appendChild(cancel);
                }
            }

            $('#groupMessageInput')?.focus();
        }


        /* ==========================================================
           12. FILTRES DE DISCUSSION
        ========================================================== */

        $$('.p-chat-filter[data-chat-filter]').forEach(button => {

            button.addEventListener('click', function () {

                selectedChatFilter = this.dataset.chatFilter;

                $$('.p-chat-filter').forEach(item => {
                    item.classList.toggle('active', item === this);
                });

                renderMessages();
            });
        });


        $('#groupMessages')?.addEventListener('click', function (event) {

            const target = event.target;

            if (!(target instanceof Element)) return;

            const button = target.closest('[data-reply-id]');

            if (!button) return;

            setReplyTarget(button.dataset.replyId);
        });


        $('#cancelReply')?.addEventListener('click', function () {

            replyTargetId = null;
            resetReplyIndicator();
        });


        /* ==========================================================
           13. DISCUSSIONS : ENVOI ET RÉPONSES
        ========================================================== */

        const groupMessageForm = $('#groupMessageForm');

        groupMessageForm?.addEventListener('submit', function (event) {

            event.preventDefault();

            if (!exigerGroupeOperationnel()) return;

            const input = $('#groupMessageInput');
            const text = input ? input.value.trim() : '';

            if (!text) return;

            /*
             * IMPORTANT :
             * Initialiser et conserver le tableau pour les groupes
             * qui n'ont pas encore de données de démonstration.
             */

            if (!messagesByGroup[selectedGroupId]) {
                messagesByGroup[selectedGroupId] = [];
            }

            const messages = messagesByGroup[selectedGroupId];

            if (replyTargetId !== null) {

                const parent = messages.find(item =>
                    String(item.id) === String(replyTargetId)
                );

                if (!parent) {
                    replyTargetId = null;
                    resetReplyIndicator();

                    showLocalNotice(
                        'Le message auquel vous souhaitez répondre est introuvable.'
                    );

                    return;
                }

                parent.replies = parent.replies || [];

                parent.replies.push({
                    author: getCurrentUserName(),
                    text,
                    time: currentTime()
                });

                replyTargetId = null;
                resetReplyIndicator();

            } else {

                messages.push({
                    id: ++messageSequence,
                    author: getCurrentUserName(),
                    initials: getCurrentUserInitials(),
                    time: currentTime(),
                    type: 'general',
                    text,
                    mine: true,
                    replies: []
                });
            }

            input.value = '';

            selectedChatFilter = 'all';

            $$('.p-chat-filter').forEach(button => {
                button.classList.toggle(
                    'active',
                    button.dataset.chatFilter === 'all'
                );
            });

            renderMessages();

            /*
             * FUTURE CONNEXION LARAVEL :
             * Envoyer le message avec :
             * - groupe_id ;
             * - contenu ;
             * - message_parent_id éventuel.
             *
             * Le serveur doit vérifier l'adhésion et les autorisations.
             */
        });


        /* ==========================================================
           14. MEMBRES : ANNUAIRE ET FICHES
        ========================================================== */

        function createMemberCard(member) {

            const card = element('div', 'p-member-card');
            const top = element('div', 'p-member-card-top');

            const avatar = element(
                'div',
                'p-mini-avatar',
                initials(member.name)
            );

            const identity = element('div');

            appendText(identity, 'h4', '', member.name);
            appendText(identity, 'small', '', member.role);

            top.append(avatar, identity);

            const status = element(
                'span',
                'p-badge ' +
                (member.status === 'Actif'
                    ? 'p-badge-green'
                    : 'p-badge-orange'),
                member.status
            );

            const description = element(
                'p',
                '',
                'Membre depuis : ' + member.since
            );

            const button = element(
                'button',
                'p-btn p-btn-sm',
                'Consulter le profil'
            );

            button.type = 'button';
            button.dataset.memberId = member.id;

            card.append(top, status, description, button);

            return card;
        }


        function renderGroupMembers() {

            const container = $('#groupMemberGrid');

            if (!container) return;

            container.replaceChildren();

            if (!obtenirGroupeOperationnel()) {
                emptyState(
                    container,
                    'fa-users',
                    'Aucun groupe sélectionné',
                    'Ouvrez un groupe actif pour consulter ses membres.'
                );

                return;
            }

            const search = ($('#memberSearch')?.value || '')
                .trim()
                .toLowerCase();

            const members = (membersByGroup[selectedGroupId] || [])
                .filter(member =>
                    member.name.toLowerCase().includes(search)
                );

            if (!members.length) {
                emptyState(
                    container,
                    'fa-user-times',
                    'Aucun membre trouvé',
                    'Essayez avec un autre nom ou prénom.'
                );

                return;
            }

            members.forEach(member => {
                container.appendChild(createMemberCard(member));
            });
        }


        function renderAllMembers() {

            const container = $('#allMembersGrid');

            if (!container) return;

            container.replaceChildren();

            if (!obtenirGroupeOperationnel()) {
                emptyState(
                    container,
                    'fa-users',
                    'Aucun groupe sélectionné',
                    'Choisissez un groupe actif pour consulter ses membres.'
                );

                return;
            }

            const members = membersByGroup[selectedGroupId] || [];

            if (!members.length) {
                emptyState(
                    container,
                    'fa-users',
                    'Aucun membre disponible',
                    'Aucune donnée de membre de démonstration n’est associée à ce groupe.'
                );

                return;
            }

            members.forEach(member => {
                container.appendChild(createMemberCard(member));
            });
        }


        $('#memberSearch')?.addEventListener(
            'input',
            renderGroupMembers
        );


        function openMemberProfile(memberId) {

            if (!exigerGroupeOperationnel()) return;

            const member = (membersByGroup[selectedGroupId] || [])
                .find(item =>
                    String(item.id) === String(memberId)
                );

            if (!member) return;

            const group = groups[selectedGroupId];

            if (!group) return;

            selectedMember = member;

            const values = {
                '#modalMemberInitials': initials(member.name),
                '#modalMemberName': member.name,
                '#modalMemberRole': member.role,
                '#modalMemberGroup': group.name,
                '#modalMemberSince': member.since,
                '#modalMemberStatus': member.status,
                '#modalMemberContribution': member.contribution
            };

            Object.entries(values).forEach(([selector, value]) => {

                const node = $(selector);

                if (node) {
                    node.textContent = value ?? '';
                }
            });

            const modal = $('#pMemberModal');

            if (!modal) return;

            if (
                window.jQuery &&
                typeof window.jQuery.fn.modal === 'function'
            ) {
                window.jQuery(modal).modal({
                    backdrop: true,
                    keyboard: true,
                    show: true
                });

            } else {

                console.error(
                    'Bootstrap Modal est indisponible. Vérifiez le chargement de jQuery et Bootstrap 4.'
                );

                showLocalNotice(
                    'Impossible d’ouvrir le profil : Bootstrap Modal est indisponible.'
                );
            }
        }


        [$('#groupMemberGrid'), $('#allMembersGrid')].forEach(container => {

            if (!container) return;

            container.addEventListener('click', function (event) {

                const target = event.target;

                if (!(target instanceof Element)) return;

                const button = target.closest('[data-member-id]');

                if (button) {
                    openMemberProfile(button.dataset.memberId);
                }
            });
        });


        $('#modalPrivateMessage')?.addEventListener('click', function () {

            if (!selectedMember) return;

            if (
                window.jQuery &&
                $('#pMemberModal') &&
                typeof window.jQuery.fn.modal === 'function'
            ) {
                window.jQuery('#pMemberModal').modal('hide');
            }

            const contactName = $('#privateContactName');

            if (contactName) {
                contactName.textContent =
                    'Conversation avec ' + selectedMember.name;
            }

            openView('profile-private-chat');

            showLocalNotice(
                'Conversation de démonstration ouverte.'
            );

            /*
             * FUTURE CONNEXION LARAVEL :
             * Ouvrir ou créer une conversation privée avec l'utilisateur.
             */
        });


        /* ==========================================================
           15. PROPOSITIONS ET VOTES
        ========================================================== */

        function createProposalCard(proposal) {

            const card = element('div', 'p-group-card mb-3');
            const head = element('div', 'p-group-head');

            const title = element('h4', '', proposal.title);

            const status = element(
                'span',
                'p-badge p-badge-orange',
                proposal.status
            );

            head.append(title, status);

            const description = element(
                'p',
                '',
                proposal.description
            );

            const author = element(
                'small',
                'p-muted',
                'Proposée par ' + proposal.author
            );

            const divider = element('div', 'p-divider');
            const voteInfo = element('div', 'p-group-meta');

            voteInfo.append(
                element('span', '', 'Pour : ' + proposal.votesYes),
                element('span', '', 'Contre : ' + proposal.votesNo)
            );

            const actions = element('div', 'p-group-footer');

            const yes = element(
                'button',
                'p-btn p-btn-sm p-btn-primary',
                proposal.voted === 'yes'
                    ? 'Vous avez voté pour'
                    : 'Voter pour'
            );

            yes.type = 'button';
            yes.dataset.voteProposal = proposal.id;
            yes.dataset.vote = 'yes';
            yes.disabled = !!proposal.voted;

            const no = element(
                'button',
                'p-btn p-btn-sm',
                proposal.voted === 'no'
                    ? 'Vous avez voté contre'
                    : 'Voter contre'
            );

            no.type = 'button';
            no.dataset.voteProposal = proposal.id;
            no.dataset.vote = 'no';
            no.disabled = !!proposal.voted;

            actions.append(yes, no);

            card.append(
                head,
                description,
                author,
                divider,
                voteInfo,
                actions
            );

            return card;
        }


        function renderGroupProposals() {

            const container = $('#proposalList');

            if (!container) return;

            container.replaceChildren();

            if (!obtenirGroupeOperationnel()) {
                emptyState(
                    container,
                    'fa-lightbulb-o',
                    'Aucun groupe sélectionné',
                    'Ouvrez un groupe actif pour consulter ses propositions.'
                );

                return;
            }

            const proposals = proposalsByGroup[selectedGroupId] || [];

            if (!proposals.length) {
                emptyState(
                    container,
                    'fa-lightbulb-o',
                    'Aucune proposition',
                    'Les propositions créées dans ce groupe apparaîtront ici.'
                );

                return;
            }

            proposals.forEach(proposal => {
                container.appendChild(createProposalCard(proposal));
            });
        }


        function renderAllProposals() {

            const container = $('#allProposalList');

            if (!container) return;

            container.replaceChildren();

            if (!obtenirGroupeOperationnel()) {
                emptyState(
                    container,
                    'fa-lightbulb-o',
                    'Aucun groupe sélectionné',
                    'Choisissez un groupe actif pour consulter les propositions.'
                );

                return;
            }

            const proposals = proposalsByGroup[selectedGroupId] || [];

            if (!proposals.length) {
                emptyState(
                    container,
                    'fa-lightbulb-o',
                    'Aucune proposition',
                    'Aucune proposition disponible pour ce groupe.'
                );

                return;
            }

            proposals.forEach(proposal => {
                container.appendChild(createProposalCard(proposal));
            });
        }


        [$('#proposalList'), $('#allProposalList')].forEach(container => {

            if (!container) return;

            container.addEventListener('click', function (event) {

                const target = event.target;

                if (!(target instanceof Element)) return;

                const button = target.closest(
                    '[data-vote-proposal]'
                );

                if (!button) return;

                if (!exigerGroupeOperationnel()) return;

                const proposal = (
                    proposalsByGroup[selectedGroupId] || []
                ).find(item =>
                    String(item.id) ===
                    String(button.dataset.voteProposal)
                );

                if (!proposal || proposal.voted) return;

                proposal.voted = button.dataset.vote;

                if (proposal.voted === 'yes') {
                    proposal.votesYes++;
                } else {
                    proposal.votesNo++;
                }

                renderGroupProposals();
                renderAllProposals();

                /*
                 * FUTURE CONNEXION LARAVEL :
                 * Enregistrer le vote côté serveur.
                 * Empêcher les votes multiples en base de données.
                 */
            });
        });


        const showProposalForm = $('#showProposalForm');
        const proposalForm = $('#proposalForm');
        const cancelProposal = $('#cancelProposal');


        if (showProposalForm && proposalForm) {

            showProposalForm.addEventListener('click', function () {

                if (!exigerGroupeOperationnel()) return;

                proposalForm.style.display = 'block';
                $('#proposalTitle')?.focus();
            });
        }


        if (cancelProposal && proposalForm) {

            cancelProposal.addEventListener('click', function () {

                proposalForm.reset();
                proposalForm.style.display = 'none';
            });
        }


        proposalForm?.addEventListener('submit', function (event) {

            event.preventDefault();

            if (!exigerGroupeOperationnel()) return;

            const title = $('#proposalTitle')?.value.trim();
            const description = $('#proposalDescription')?.value.trim();

            if (!title || !description) return;

            if (!proposalsByGroup[selectedGroupId]) {
                proposalsByGroup[selectedGroupId] = [];
            }

            proposalsByGroup[selectedGroupId].unshift({
                id: ++proposalSequence,
                title,
                description,
                author: getCurrentUserName(),
                votesYes: 0,
                votesNo: 0,
                status: 'En cours',
                voted: null
            });

            proposalForm.reset();
            proposalForm.style.display = 'none';

            renderGroupProposals();
            renderAllProposals();

            showLocalNotice(
                'Proposition ajoutée à la démonstration.'
            );

            /*
             * FUTURE CONNEXION LARAVEL :
             * Créer la proposition dans le groupe sélectionné.
             */
        });


        /* ==========================================================
           16. COTISATIONS ET SUIVI FINANCIER
        ========================================================== */

        function statusBadge(status) {

            return element(
                'span',
                'p-badge ' +
                (status === 'Validée'
                    ? 'p-badge-green'
                    : status === 'En attente'
                        ? 'p-badge-orange'
                        : 'p-badge-cyan'),
                status
            );
        }


        function renderGroupFinance() {

            const container = $('#financeTable');

            if (!container) return;

            container.replaceChildren();

            if (!obtenirGroupeOperationnel()) {

                const row = document.createElement('tr');
                const cell = appendText(
                    row,
                    'td',
                    '',
                    'Aucun groupe actif sélectionné.'
                );

                cell.colSpan = 4;
                container.appendChild(row);

                return;
            }

            const rows = financeByGroup[selectedGroupId] || [];

            if (!rows.length) {

                const row = document.createElement('tr');

                const cell = appendText(
                    row,
                    'td',
                    '',
                    'Aucune donnée financière disponible.'
                );

                cell.colSpan = 4;
                container.appendChild(row);

                return;
            }

            rows.forEach(item => {

                const row = document.createElement('tr');

                appendText(row, 'td', '', item.member);
                appendText(row, 'td', '', item.period);
                appendText(row, 'td', '', item.amount);

                const statusCell = document.createElement('td');

                statusCell.appendChild(statusBadge(item.status));

                row.appendChild(statusCell);
                container.appendChild(row);
            });
        }


        function renderPersonalFinance() {

            const container = $('#personalFinanceTable');

            if (!container) return;

            container.replaceChildren();

            if (!obtenirGroupeOperationnel()) {

                const row = document.createElement('tr');

                const cell = appendText(
                    row,
                    'td',
                    '',
                    'Aucun groupe actif sélectionné.'
                );

                cell.colSpan = 5;
                container.appendChild(row);

                return;
            }

            const rows = financeByGroup[selectedGroupId] || [];

            if (!rows.length) {

                const row = document.createElement('tr');

                const cell = appendText(
                    row,
                    'td',
                    '',
                    'Aucune donnée financière disponible.'
                );

                cell.colSpan = 5;
                container.appendChild(row);

                return;
            }

            rows.forEach(item => {

                const row = document.createElement('tr');

                appendText(
                    row,
                    'td',
                    '',
                    groups[selectedGroupId].name
                );

                appendText(row, 'td', '', item.period);
                appendText(row, 'td', '', item.amount);
                appendText(row, 'td', '', item.date);

                const statusCell = document.createElement('td');

                statusCell.appendChild(statusBadge(item.status));

                row.appendChild(statusCell);
                container.appendChild(row);
            });
        }


        /* ==========================================================
           17. MESSAGERIE PRIVÉE
        ========================================================== */

        let selectedPrivateContact = '1';

        const privateConversations = {

            1: {
                name: 'Anne-Marie',
                messages: [
                    {
                        text: 'Bonjour, as-tu vu la proposition concernant la réunion ?',
                        mine: false,
                        time: '09:10'
                    },
                    {
                        text: 'Oui, je vais la consulter.',
                        mine: true,
                        time: '09:15'
                    }
                ]
            },

            2: {
                name: 'Patrick',
                messages: [
                    {
                        text: 'Bonjour, j’ai une question sur le fonctionnement du groupe.',
                        mine: false,
                        time: 'Hier'
                    },
                    {
                        text: 'Bonjour Patrick, je t’écoute.',
                        mine: true,
                        time: 'Hier'
                    }
                ]
            }
        };


        function renderPrivateConversation() {

            const contact =
                privateConversations[selectedPrivateContact];

            const container = $('#privateChatBody');
            const title = $('#privateContactName');

            if (!container) return;

            if (!contact) {

                container.replaceChildren();

                emptyState(
                    container,
                    'fa-comments-o',
                    'Aucune conversation',
                    'Sélectionnez un contact pour consulter vos échanges.'
                );

                return;
            }

            if (title) {
                title.textContent =
                    'Conversation avec ' + contact.name;
            }

            container.replaceChildren();

            contact.messages.forEach(message => {

                const line = element(
                    'div',
                    'p-support-line' + (
                        message.mine ? ' mine' : ''
                    ),
                    message.text
                );

                line.appendChild(
                    element(
                        'small',
                        'p-message-time',
                        message.time || ''
                    )
                );

                container.appendChild(line);
            });

            container.scrollTop = container.scrollHeight;
        }


        $$('[data-private-contact]').forEach(button => {

            button.addEventListener('click', function () {

                selectedPrivateContact = this.dataset.privateContact;

                $$('[data-private-contact]').forEach(item => {
                    item.classList.toggle('active', item === this);
                });

                renderPrivateConversation();
            });
        });


        const privateMessageForm = $('#privateMessageForm');

        privateMessageForm?.addEventListener('submit', function (event) {

            event.preventDefault();

            const input = $('#privateMessageInput');
            const message = input?.value.trim();

            if (!message) return;

            if (!privateConversations[selectedPrivateContact]) return;

            privateConversations[selectedPrivateContact].messages.push({
                text: message,
                mine: true,
                time: currentTime()
            });

            input.value = '';

            renderPrivateConversation();

            /*
             * FUTURE CONNEXION LARAVEL :
             * Envoyer le message privé au destinataire.
             */
        });


        /* ==========================================================
           18. ASSISTANCE ADMINISTRATIVE
        ========================================================== */

        let selectedSupportTicket = '1';
        let supportSequence = 3;

        const supportTickets = {

            1: {
                title: 'Problème de compte',
                status: 'En cours',
                reference: '#DEMO-001',
                messages: [
                    {
                        author: 'Administration',
                        text: 'Bonjour, nous avons bien reçu votre demande. Pouvez-vous préciser le problème rencontré ?',
                        mine: false
                    },
                    {
                        author: 'Vous',
                        text: 'Bonjour, j’aimerais obtenir des informations sur la mise à jour de mon compte.',
                        mine: true
                    }
                ]
            },

            2: {
                title: 'Question sur une tontine',
                status: 'Réponse disponible',
                reference: '#DEMO-002',
                messages: [
                    {
                        author: 'Administration',
                        text: 'Bonjour, nous sommes disponibles pour répondre à votre question sur les tontines.',
                        mine: false
                    }
                ]
            }
        };


        function renderSupportConversation() {

            const ticket = supportTickets[selectedSupportTicket];
            const container = $('#supportChatBody');

            if (!container) return;

            if (!ticket) {

                container.replaceChildren();

                emptyState(
                    container,
                    'fa-life-ring',
                    'Aucune demande sélectionnée',
                    'Sélectionnez une demande pour consulter son historique.'
                );

                return;
            }

            const title = $('#supportTicketTitle');
            const status = $('#supportTicketStatus');

            if (title) title.textContent = ticket.title;
            if (status) status.textContent = ticket.status;

            container.replaceChildren();

            ticket.messages.forEach(message => {

                const line = element(
                    'div',
                    'p-support-line' + (
                        message.mine ? ' mine' : ''
                    )
                );

                if (!message.mine) {

                    appendText(line, 'strong', '', message.author);

                    line.appendChild(document.createElement('br'));
                }

                line.appendChild(
                    document.createTextNode(message.text)
                );

                container.appendChild(line);
            });

            container.scrollTop = container.scrollHeight;

            $$('[data-support-ticket]').forEach(button => {

                button.classList.toggle(
                    'active',
                    button.dataset.supportTicket === selectedSupportTicket
                );
            });
        }


        $$('[data-support-ticket]').forEach(button => {

            button.addEventListener('click', function () {

                selectedSupportTicket = this.dataset.supportTicket;

                renderSupportConversation();
            });
        });


        const supportMessageForm = $('#supportMessageForm');

        supportMessageForm?.addEventListener('submit', function (event) {

            event.preventDefault();

            const input = $('#supportMessageInput');
            const message = input?.value.trim();

            if (!message) return;

            const ticket = supportTickets[selectedSupportTicket];

            if (!ticket) return;

            ticket.messages.push({
                author: 'Vous',
                text: message,
                mine: true
            });

            input.value = '';

            renderSupportConversation();

            /*
             * FUTURE CONNEXION LARAVEL :
             * Ajouter une réponse au ticket sélectionné.
             */
        });


        const newSupportTicket = $('#newSupportTicket');

        newSupportTicket?.addEventListener('click', function () {

            const title = window.prompt(
                'Quel est le sujet de votre demande ?'
            );

            if (!title || !title.trim()) return;

            const id = String(supportSequence++);

            supportTickets[id] = {
                title: title.trim(),
                status: 'Nouveau',
                reference: '#DEMO-' + String(id).padStart(3, '0'),
                messages: [
                    {
                        author: 'Vous',
                        text: 'Nouvelle demande créée. Vous pouvez préciser votre besoin ici.',
                        mine: true
                    }
                ]
            };

            const button = element('button', 'p-support-ticket');

            button.type = 'button';
            button.dataset.supportTicket = id;

            appendText(button, 'strong', '', title.trim());

            appendText(
                button,
                'small',
                '',
                'Nouvelle demande · ' + supportTickets[id].reference
            );

            const list = $('.p-support-list', $('#profile-support'));
            const createButton = $('#newSupportTicket');

            if (list && createButton) {
                list.insertBefore(button, createButton);
            }

            selectedSupportTicket = id;

            renderSupportConversation();

            showLocalNotice(
                'Demande créée dans la démonstration.'
            );

            /*
             * FUTURE CONNEXION LARAVEL :
             * Créer un ticket d'assistance.
             */
        });


        /* ==========================================================
           19. NOTIFICATIONS
        ========================================================== */

        function updateUnreadMetric() {

            const notificationList = $('#notificationList');

            if (!notificationList) return;

            const unread = $$('.p-badge-cyan', notificationList)
                .filter(badge =>
                    badge.textContent.trim() === 'Nouveau'
                ).length;

            const metrics = $('.profile-metrics');

            const unreadMetric =
                metrics?.children[3]?.querySelector('strong');

            if (unreadMetric) {
                unreadMetric.textContent = unread;
            }
        }


        const markNotificationsRead = $('#markNotificationsRead');

        markNotificationsRead?.addEventListener('click', function () {

            const list = $('#notificationList');

            if (!list) return;

            $$('.p-badge', list).forEach(badge => {

                if (badge.textContent.trim() === 'Nouveau') {
                    badge.remove();
                }
            });

            updateUnreadMetric();

            showLocalNotice(
                'Toutes les notifications sont marquées comme lues dans la démonstration.'
            );

            /*
             * FUTURE CONNEXION LARAVEL :
             * Mettre à jour le statut de lecture des notifications.
             */
        });


        /* ==========================================================
           20. INITIALISATION GÉNÉRALE
        ========================================================== */

        /*
         * IMPORTANT :
         * Les tableaux de démonstration ont été déclarés.
         * Les fonctions de chaque module sont disponibles.
         * On peut maintenant initialiser le module des groupes.
         */

        initialiserModuleGroupes();


        /* ==========================================================
           21. INITIALISATION DES AUTRES MODULES
        ========================================================== */

        renderPrivateConversation();

        renderSupportConversation();

        updateUnreadMetric();


        /* ==========================================================
           22. INITIALISATION DES FILTRES DE DISCUSSION
        ========================================================== */

        $$('.p-chat-filter').forEach(button => {

            button.classList.toggle(
                'active',
                button.dataset.chatFilter === 'all'
            );
        });


        /* ==========================================================
           23. DÉTECTION DE LA VUE INITIALEMENT ACTIVE
        ========================================================== */

        const initiallyActiveView = $('.profile-view.active');

        if (initiallyActiveView) {

            /*
             * Si le HTML a ouvert directement Discussions alors
             * qu'aucun groupe actif n'est disponible, on revient
             * à l'aperçu.
             */

            if (
                initiallyActiveView.id === 'profile-group-chat' &&
                !obtenirGroupeOperationnel()
            ) {
                openView('profile-overview');

            } else {
                currentViewId = initiallyActiveView.id;
            }

        } else {

            const defaultView = $('#profile-overview');

            if (defaultView) {
                openView('profile-overview');
            }
        }


        /* ==========================================================
           24. FIN DU MOTEUR STATIQUE

           FUTURE CONNEXION LARAVEL :

           1. GROUPES
              - Charger les groupes accessibles.
              - Vérifier l'adhésion effective.
              - Exclure les invitations en attente de l'espace groupe.
              - Charger les statuts et les droits de consultation.
              - Charger le favori depuis users.groupe_favori_id.

           2. DISCUSSIONS
              - Associer chaque message à un groupe.
              - Associer les réponses à leur message parent.
              - Vérifier l'adhésion avant toute lecture ou écriture.
              - Charger les messages du groupe sélectionné.

           3. MEMBRES
              - Charger les membres du groupe sélectionné.
              - Contrôler les autorisations d'accès aux profils.

           4. PROPOSITIONS
              - Contrôler les droits de création.
              - Enregistrer les votes côté serveur.
              - Empêcher les votes multiples.

           5. FINANCES
              - Contrôler les droits de consultation.
              - Charger les cotisations et leurs statuts réels.

           6. INVITATIONS
              - Charger les invitations depuis Laravel.
              - Traiter les réponses côté serveur.
              - Créer l'adhésion après validation effective.

           7. MESSAGERIE PRIVÉE
              - Contrôler les autorisations entre utilisateurs.
              - Charger les conversations depuis le serveur.

           8. ASSISTANCE
              - Enregistrer les tickets et leurs réponses.

           9. NOTIFICATIONS
              - Charger les notifications de l'utilisateur.
              - Synchroniser leur statut de lecture.

           10. DOCUMENTS
               - Charger les documents autorisés.
               - Vérifier les droits de téléchargement.
        ========================================================== */

    });

})();
</script>

{{-- ==========================================================
    SCRIPT DE CONFIRMATION DES INVITATIONS
========================================================== --}}

@include('dependances.templates.admins.gestions.communautes.profils._includes.script-invitation')

@endsection


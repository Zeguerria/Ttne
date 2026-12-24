{{-- ==========================================================
    TTNE — CENTRE DE NOTIFICATIONS
    VERSION DYNAMIQUE — FUTURISTIC UI
    Bootstrap 4 / Font Awesome 4.7
========================================================== --}}


@php
    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION DES NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    $estConnecteTTNE = auth()->check();

    $notificationsTTNE = collect();
    $notificationsNonLuesTTNE = 0;
    $notificationsTotalTTNE = 0;

    $notificationRefreshUrl = '';
    $notificationReadUrl = '';
    $notificationReadAllUrl = '';

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS RÉELLES
    |--------------------------------------------------------------------------
    */

    if ($estConnecteTTNE) {
        $userIdTTNE = (int) auth()->id();

        $notificationServiceTTNE = app(
            \App\Services\Core\NotificationUtilisateurService::class
        );

        $notificationsTTNE = $notificationServiceTTNE
            ->dernieresPourUtilisateur($userIdTTNE, 6);

        $notificationsNonLuesTTNE = $notificationServiceTTNE
            ->compterNonLues($userIdTTNE);

        $notificationsTotalTTNE = $notificationServiceTTNE
            ->compterToutes($userIdTTNE);

        $notificationRefreshUrl = route('NTF-UTIL-ACTUALISER');

        $notificationReadUrl = route('NTF-UTIL-LIRE', [
            'notification' => '__ID__'
        ]);

        $notificationReadAllUrl = route('NTF-UTIL-TOUT-LIRE');
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS STATIQUES DE DÉMONSTRATION
    |--------------------------------------------------------------------------
    */

    if (!$estConnecteTTNE) {
        $notificationsTTNE = collect([
            (object) [
                'id' => 'demo-1',
                'code' => 'INVITATION_GROUPE',
                'titre' => 'Nouvelle invitation',
                'message' => 'Vous avez été invité à rejoindre un groupe communautaire.',
                'lien' => '#',
                'lu_le' => null,
                'created_at' => now()->subMinutes(5),
            ],
            (object) [
                'id' => 'demo-2',
                'code' => 'PAIEMENT_CONFIRME',
                'titre' => 'Paiement confirmé',
                'message' => 'Une opération de démonstration a été confirmée.',
                'lien' => '#',
                'lu_le' => null,
                'created_at' => now()->subMinutes(32),
            ],
            (object) [
                'id' => 'demo-3',
                'code' => 'RAPPEL_COTISATION',
                'titre' => 'Rappel de cotisation',
                'message' => 'Pensez à consulter vos prochaines échéances.',
                'lien' => '#',
                'lu_le' => now(),
                'created_at' => now()->subHours(2),
            ],
            (object) [
                'id' => 'demo-4',
                'code' => 'GROUPE_ACTIF',
                'titre' => 'Groupe activé',
                'message' => 'Votre espace communautaire est prêt.',
                'lien' => '#',
                'lu_le' => now(),
                'created_at' => now()->subHours(4),
            ],
        ]);

        $notificationsNonLuesTTNE = 2;
        $notificationsTotalTTNE = 4;
    }
@endphp


<li class="nav-item dropdown ttne-notification-item"
    id="ttneNotificationRoot"

    data-authenticated="{{ $estConnecteTTNE ? 'true' : 'false' }}"
    data-refresh-url="{{ $notificationRefreshUrl }}"
    data-read-url-template="{{ $notificationReadUrl }}"
    data-read-all-url="{{ $notificationReadAllUrl }}"
    data-csrf="{{ csrf_token() }}">

    {{-- CLOCHE --}}

    <a href="#"
       class="nav-link dropdown-toggle ttne-notification-trigger"
       id="ttneNotificationTrigger"
       data-toggle="dropdown"
       role="button"
       aria-haspopup="true"
       aria-expanded="false"
       aria-label="Afficher les notifications">

        <i class="educate-icon educate-bell" aria-hidden="true"></i>

        <span class="ttne-notification-indicator"
              id="ttneNotificationIndicator"
              @if($notificationsNonLuesTTNE <= 0) hidden @endif>
        </span>

        <span class="ttne-notification-badge"
              id="ttneNotificationBadge"
              @if($notificationsNonLuesTTNE <= 0) hidden @endif>
            {{ $notificationsNonLuesTTNE > 99 ? '99+' : $notificationsNonLuesTTNE }}
        </span>

    </a>


    {{-- PANNEAU --}}

    <div class="dropdown-menu notification-author ttne-notification-panel"
         aria-labelledby="ttneNotificationTrigger">

        {{-- EN-TÊTE --}}

        <div class="ttne-notification-header">

            <div class="ttne-notification-heading">

                <span class="ttne-notification-eyebrow">
                    CENTRE D'ACTIVITÉ
                </span>

                <h2>Notifications</h2>

                <p>
                    Suivez les activités de votre compte.
                </p>

            </div>

            <span class="ttne-notification-count"
                  id="ttneNotificationCount">
                {{ $notificationsNonLuesTTNE }}
            </span>

        </div>


        {{-- BARRE D'INFORMATION --}}

        <div class="ttne-notification-toolbar">

            <span class="ttne-notification-status">
                <span class="ttne-status-light"></span>
                Activité récente
            </span>

            <span class="ttne-notification-total"
                  id="ttneNotificationTotal">
                {{ $notificationsTotalTTNE }} notifications
            </span>

        </div>


        {{-- LISTE --}}

        <ul class="notification-menu ttne-notification-list"
            id="ttneNotificationList">

            @forelse($notificationsTTNE as $notification)

                @php
                    $codeNotification = strtoupper($notification->code ?? '');

                    $iconeNotification = 'fa-bell';
                    $typeNotification = 'neutral';

                    if (
                        strpos($codeNotification, 'INVITATION') !== false ||
                        strpos($codeNotification, 'GROUPE') !== false
                    ) {
                        $iconeNotification = 'fa-users';
                        $typeNotification = 'info';

                    } elseif (strpos($codeNotification, 'VALID') !== false) {
                        $iconeNotification = 'fa-check';
                        $typeNotification = 'success';

                    } elseif (strpos($codeNotification, 'REFUS') !== false) {
                        $iconeNotification = 'fa-times';
                        $typeNotification = 'warning';

                    } elseif (strpos($codeNotification, 'RAPPEL') !== false) {
                        $iconeNotification = 'fa-clock-o';
                        $typeNotification = 'warning';

                    } elseif (strpos($codeNotification, 'PAIEMENT') !== false) {
                        $iconeNotification = 'fa-credit-card';
                        $typeNotification = 'success';
                    }

                    $estNonLue = empty($notification->lu_le);
                @endphp

                <li class="{{ $estNonLue ? 'ttne-notification-unread' : '' }}"
                    data-notification-id="{{ $notification->id }}">

                    <a href="{{ $notification->lien ?: '#' }}"
                       class="ttne-notification-link"
                       data-notification-link
                       data-notification-id="{{ $notification->id }}">

                        <span class="ttne-notification-icon icon-{{ $typeNotification }}">
                            <i class="fa {{ $iconeNotification }}"
                               aria-hidden="true"></i>
                        </span>

                        <span class="ttne-notification-content">

                            <span class="ttne-notification-meta">

                                <span class="ttne-notification-category">
                                    {{ $notification->code ?: 'ACTIVITÉ' }}
                                </span>

                                <span class="ttne-notification-date"
                                      title="{{ optional($notification->created_at)->format('d/m/Y à H:i') }}">
                                    {{ optional($notification->created_at)->diffForHumans() }}
                                </span>

                            </span>

                            <strong>{{ $notification->titre }}</strong>

                            <span class="ttne-notification-message">
                                {{ $notification->message }}
                            </span>

                        </span>

                        @if($estNonLue)
                            <span class="ttne-notification-dot"></span>
                        @endif

                    </a>

                </li>

            @empty

                <li class="ttne-notification-empty">

                    <span class="ttne-empty-icon">
                        <i class="fa fa-bell-slash-o"></i>
                    </span>

                    <strong>Aucune notification</strong>

                    <span>
                        Vous êtes à jour. Nous vous informerons des prochaines activités.
                    </span>

                </li>

            @endforelse

        </ul>


        {{-- PIED --}}

        <div class="ttne-notification-footer">

            <span class="ttne-notification-footer-info">
                <i class="fa fa-shield"></i>
                {{ $estConnecteTTNE ? 'Vos notifications personnelles' : 'Mode démonstration' }}
            </span>

            <button type="button"
                    class="ttne-notification-mark-all"
                    id="ttneNotificationMarkAll"
                    @if($notificationsNonLuesTTNE <= 0) disabled @endif>

                <i class="fa fa-check-double"></i>
                Tout marquer comme lu

            </button>

        </div>


        {{-- CHARGEMENT --}}

        <div class="ttne-notification-loading"
             id="ttneNotificationLoading"
             aria-hidden="true">

            <span></span>
            Actualisation...

        </div>

    </div>

</li>

<style>

/* ==========================================================
   TTNE — NOTIFICATIONS
   FUTURISTIC DARK INTERFACE
   EDUCATE / BOOTSTRAP 4
========================================================== */

#ttneNotificationRoot {
    position: relative;
    --nt-cyan: #42d9ed;
    --nt-pink: #ff526f;
    --nt-bg: #141a29;
    --nt-white: #ffffff;
}

/* ==========================================================
   01. CLOCHE — ALIGNEMENT NATIF
========================================================== */

#ttneNotificationRoot > .ttne-notification-trigger {
    position: relative;
    text-decoration: none !important;
}

#ttneNotificationRoot > .ttne-notification-trigger::after {
    display: none !important;
}

.ttne-notification-trigger .educate-bell {
    display: inline-block;
    transform-origin: 50% 10%;
    transition: color .25s ease, filter .25s ease;
}

.ttne-notification-trigger:hover .educate-bell {
    color: var(--nt-cyan);
    filter: drop-shadow(0 0 7px var(--nt-cyan));
    animation: ntBell .55s ease;
}

@keyframes ntBell {
    0%, 100% { transform: rotate(0); }
    20% { transform: rotate(13deg); }
    40% { transform: rotate(-11deg); }
    60% { transform: rotate(7deg); }
    80% { transform: rotate(-4deg); }
}

/* ==========================================================
   02. INDICATEUR ET BADGE
========================================================== */

.ttne-notification-indicator {
    position: absolute;
    top: 7px;
    right: 3px;
    width: 8px;
    height: 8px;
    border: 1.5px solid #fff;
    border-radius: 50%;
    background: var(--nt-pink);
    box-shadow: 0 0 10px rgba(255, 82, 111, .7);
    animation: ntPulse 2s infinite;
}

.ttne-notification-indicator[hidden],
.ttne-notification-badge[hidden] {
    display: none !important;
}

.ttne-notification-badge {
    position: absolute;
    top: 0;
    right: -7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 17px;
    height: 17px;
    padding: 0 4px;
    color: #fff;
    background: #e84866;
    border: 2px solid #10131d;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    line-height: 1;
    box-shadow: 0 0 10px rgba(232, 72, 102, .35);
}

@keyframes ntPulse {
    0%, 100% {
        box-shadow: 0 0 0 2px rgba(255, 82, 111, .12),
                    0 0 7px rgba(255, 82, 111, .55);
    }
    50% {
        box-shadow: 0 0 0 6px rgba(255, 82, 111, .04),
                    0 0 14px rgba(255, 82, 111, .9);
    }
}

/* ==========================================================
   03. PANNEAU PRINCIPAL
========================================================== */

#ttneNotificationRoot > .ttne-notification-panel {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    left: auto;

    width: 370px;
    max-width: calc(100vw - 20px);
    min-width: 0;

    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden;

    color: #fff !important;

    background-color: var(--nt-bg) !important;
    background-image:
        radial-gradient(
            circle at 90% 0%,
            rgba(0, 213, 240, .11),
            transparent 36%
        ),
        linear-gradient(
            145deg,
            #20283a,
            #141a29 65%,
            #101522
        ) !important;

    border: 1px solid rgba(110, 208, 225, .18) !important;
    border-radius: 15px !important;

    box-shadow:
        0 22px 55px rgba(0, 0, 0, .48),
        0 0 25px rgba(0, 213, 240, .07),
        inset 0 1px 0 rgba(255, 255, 255, .04) !important;

    z-index: 1050;
    transform-origin: top right;
}

/* Trait lumineux */

#ttneNotificationRoot > .ttne-notification-panel::before {
    content: "";
    position: absolute;
    top: 0;
    left: 12%;
    right: 12%;
    height: 1px;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(76, 222, 241, .9),
        transparent
    );
    pointer-events: none;
    z-index: 3;
}

/* ==========================================================
   04. ANIMATION D'OUVERTURE
========================================================== */

#ttneNotificationRoot.show > .ttne-notification-panel {
    animation: ntPanelOpen .32s cubic-bezier(.16, 1, .3, 1) both;
}

@keyframes ntPanelOpen {
    from {
        opacity: 0;
        transform: translateY(13px) scale(.96);
        filter: blur(3px);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
        filter: blur(0);
    }
}

/* Animation de fermeture */

#ttneNotificationRoot:not(.show) > .ttne-notification-panel {
    animation: none;
}

.ttne-notification-panel,
.ttne-notification-panel * {
    box-sizing: border-box;
}

/* ==========================================================
   05. NEUTRALISATION EDUCATE
========================================================== */

.ttne-notification-panel .notification-menu,
.ttne-notification-panel .notification-menu > li,
.ttne-notification-panel .notification-menu > li > a {
    background-color: transparent !important;
}

.ttne-notification-panel .notification-menu {
    list-style: none !important;
}

/* ==========================================================
   06. EN-TÊTE
========================================================== */

.ttne-notification-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 19px 19px 16px;
    background: rgba(255, 255, 255, .018);
    border-bottom: 1px solid rgba(255, 255, 255, .07);
}

.ttne-notification-eyebrow {
    display: block;
    margin-bottom: 5px;
    color: #51d9eb;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.ttne-notification-heading h2 {
    margin: 0 !important;
    color: #fff !important;
    font-size: 18px !important;
    font-weight: 700;
    line-height: 1.4;
}

.ttne-notification-heading p {
    margin: 4px 0 0 !important;
    color: rgba(255, 255, 255, .53) !important;
    font-size: 11px;
    line-height: 1.5;
}

.ttne-notification-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 35px;
    height: 35px;
    padding: 0 8px;
    color: #65e2f0;
    background: rgba(0, 213, 240, .09);
    border: 1px solid rgba(0, 213, 240, .23);
    border-radius: 10px;
    font-size: 13px;
    font-weight: 800;
}

/* ==========================================================
   07. BARRE D'INFORMATION
========================================================== */

.ttne-notification-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 19px;
    border-bottom: 1px solid rgba(255, 255, 255, .055);
}

.ttne-notification-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: rgba(255, 255, 255, .76);
    font-size: 10px;
    font-weight: 600;
}

.ttne-status-light {
    width: 6px;
    height: 6px;
    flex: 0 0 6px;
    border-radius: 50%;
    background: #49dca6;
    box-shadow: 0 0 8px rgba(73, 220, 166, .7);
}

.ttne-notification-total {
    color: rgba(255, 255, 255, .42);
    font-size: 10px;
}

/* ==========================================================
   08. LISTE
========================================================== */

.ttne-notification-list {
    display: block !important;
    max-height: 355px;
    margin: 0 !important;
    padding: 5px 0 !important;
    overflow-x: hidden;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(76, 193, 211, .4) transparent;
}

.ttne-notification-list::-webkit-scrollbar {
    width: 5px;
}

.ttne-notification-list::-webkit-scrollbar-thumb {
    background: rgba(76, 193, 211, .4);
    border-radius: 10px;
}

.ttne-notification-list > li {
    display: block !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
}

/* Apparition successive des éléments */

#ttneNotificationRoot.show .ttne-notification-list > li {
    animation: ntItemAppear .35s ease both;
}

#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(1) { animation-delay: .04s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(2) { animation-delay: .08s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(3) { animation-delay: .12s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(4) { animation-delay: .16s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(5) { animation-delay: .20s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(6) { animation-delay: .24s; }

@keyframes ntItemAppear {
    from {
        opacity: 0;
        transform: translateY(7px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==========================================================
   09. CARTE NOTIFICATION
========================================================== */

.ttne-notification-list .ttne-notification-link {
    position: relative;
    display: flex !important;
    align-items: flex-start;
    gap: 12px;
    width: 100%;
    min-width: 0;
    margin: 0 !important;
    padding: 13px 17px !important;
    color: #fff !important;
    background: transparent !important;
    border: 0 !important;
    border-left: 2px solid transparent !important;
    border-radius: 0 !important;
    text-decoration: none !important;
    white-space: normal !important;
    transition: background .2s ease, border-color .2s ease, padding-left .2s ease;
}

.ttne-notification-list .ttne-notification-link:hover {
    color: #fff !important;
    background: rgba(255, 255, 255, .055) !important;
    border-left-color: var(--nt-cyan) !important;
    padding-left: 20px !important;
}

.ttne-notification-unread .ttne-notification-link {
    background: rgba(0, 213, 240, .045) !important;
}

.ttne-notification-unread .ttne-notification-link:hover {
    background: rgba(0, 213, 240, .085) !important;
}

/* ==========================================================
   10. ICÔNES
========================================================== */

.ttne-notification-icon {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    margin: 0 !important;
    border: 1px solid rgba(255, 255, 255, .08);
    border-radius: 11px;
    font-size: 15px;
    transition: transform .25s ease;
}

.ttne-notification-link:hover .ttne-notification-icon {
    transform: scale(1.08) rotate(-4deg);
}

.ttne-notification-icon.icon-success {
    color: #4be0a0;
    background: rgba(75, 224, 160, .10) !important;
}

.ttne-notification-icon.icon-info {
    color: #48d9ed;
    background: rgba(72, 217, 237, .10) !important;
}

.ttne-notification-icon.icon-warning {
    color: #ffc46b;
    background: rgba(255, 196, 107, .10) !important;
}

.ttne-notification-icon.icon-neutral {
    color: #b7a6ff;
    background: rgba(183, 166, 255, .10) !important;
}

/* ==========================================================
   11. CONTENU
========================================================== */

.ttne-notification-content {
    display: block;
    flex: 1 1 auto;
    min-width: 0;
}

.ttne-notification-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 5px;
}

.ttne-notification-category {
    color: #56dbea;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .6px;
    text-transform: uppercase;
}

.ttne-notification-date {
    flex-shrink: 0;
    color: rgba(255, 255, 255, .42);
    font-size: 10px;
}

.ttne-notification-content strong {
    display: block;
    margin: 0 0 4px !important;
    color: rgba(255, 255, 255, .95) !important;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
}

.ttne-notification-message {
    display: block;
    color: rgba(255, 255, 255, .57) !important;
    font-size: 11px;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

/* ==========================================================
   12. NON LUE
========================================================== */

.ttne-notification-dot {
    flex: 0 0 6px;
    width: 6px;
    height: 6px;
    margin-top: 7px;
    border-radius: 50%;
    background: #49dced;
    box-shadow: 0 0 8px rgba(73, 220, 237, .75);
}

/* ==========================================================
   13. AUCUNE NOTIFICATION
========================================================== */

.ttne-notification-empty {
    display: flex !important;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    padding: 30px 20px !important;
    text-align: center;
    color: rgba(255, 255, 255, .55);
}

.ttne-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    margin-bottom: 4px;
    color: #59dceb;
    background: rgba(0, 213, 240, .08);
    border-radius: 14px;
    font-size: 18px;
}

.ttne-notification-empty strong {
    color: #fff;
    font-size: 12px;
}

.ttne-notification-empty > span:last-child {
    max-width: 230px;
    font-size: 10px;
    line-height: 1.6;
}

/* ==========================================================
   14. PIED
========================================================== */

.ttne-notification-footer {
    display: flex;
    flex-direction: column;
    gap: 11px;
    padding: 13px 18px;
    background: rgba(255, 255, 255, .025);
    border-top: 1px solid rgba(255, 255, 255, .07);
}

.ttne-notification-footer-info {
    color: rgba(255, 255, 255, .38);
    font-size: 9px;
    text-align: center;
}

.ttne-notification-footer-info i {
    margin-right: 4px;
    color: #54dceb;
}

.ttne-notification-mark-all {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 9px 12px;
    color: #57dbea;
    background: rgba(0, 213, 240, .065);
    border: 1px solid rgba(0, 213, 240, .16);
    border-radius: 8px;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease, color .2s ease, border-color .2s ease;
}

.ttne-notification-mark-all:hover:not(:disabled) {
    color: #fff;
    background: rgba(0, 213, 240, .15);
    border-color: rgba(0, 213, 240, .4);
}

.ttne-notification-mark-all:disabled {
    opacity: .35;
    cursor: not-allowed;
}

/* ==========================================================
   15. CHARGEMENT
========================================================== */

.ttne-notification-loading {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px;
    color: rgba(255, 255, 255, .5);
    background: rgba(0, 0, 0, .15);
    font-size: 9px;
}

.ttne-notification-loading.active {
    display: flex;
}

.ttne-notification-loading span {
    width: 8px;
    height: 8px;
    border: 1px solid rgba(75, 220, 240, .3);
    border-top-color: #4bd9e9;
    border-radius: 50%;
    animation: ntSpin .7s linear infinite;
}

@keyframes ntSpin {
    to { transform: rotate(360deg); }
}

/* ==========================================================
   16. RESPONSIVE
========================================================== */

@media (max-width: 767.98px) {
    #ttneNotificationRoot > .ttne-notification-panel {
        right: -8px;
    }
}

@media (max-width: 575.98px) {
    #ttneNotificationRoot > .ttne-notification-panel {
        top: calc(100% + 8px);
        right: -8px;
        width: min(350px, calc(100vw - 20px));
        max-width: calc(100vw - 20px);
        border-radius: 12px !important;
    }

    .ttne-notification-header {
        padding: 15px;
    }

    .ttne-notification-heading h2 {
        font-size: 16px !important;
    }

    .ttne-notification-toolbar {
        padding: 10px 15px;
    }

    .ttne-notification-list {
        max-height: 55vh;
    }

    .ttne-notification-list .ttne-notification-link {
        padding: 12px 13px !important;
        gap: 10px;
    }

    .ttne-notification-icon {
        flex-basis: 34px;
        width: 34px;
        height: 34px;
    }
}

@media (max-width: 350px) {
    #ttneNotificationRoot > .ttne-notification-panel {
        right: -5px;
        width: calc(100vw - 16px);
        max-width: calc(100vw - 16px);
    }
}

/* ==========================================================
   17. ACCESSIBILITÉ
========================================================== */

.ttne-notification-trigger:focus-visible,
.ttne-notification-link:focus-visible,
.ttne-notification-mark-all:focus-visible {
    outline: 2px solid #54dceb;
    outline-offset: 3px;
}

@media (prefers-reduced-motion: reduce) {
    #ttneNotificationRoot *,
    #ttneNotificationRoot *::before,
    #ttneNotificationRoot *::after {
        animation: none !important;
        transition: none !important;
    }
}

</style>

<script>

/* ==========================================================
   TTNE — NOTIFICATIONS
   AJAX / DYNAMIC UPDATE / BOOTSTRAP 4
========================================================== */

(function ($) {
    'use strict';

    $(function () {

        const root = document.getElementById('ttneNotificationRoot');

        if (!root) return;

        const list = document.getElementById('ttneNotificationList');
        const badge = document.getElementById('ttneNotificationBadge');
        const indicator = document.getElementById('ttneNotificationIndicator');
        const count = document.getElementById('ttneNotificationCount');
        const total = document.getElementById('ttneNotificationTotal');
        const markAll = document.getElementById('ttneNotificationMarkAll');
        const loading = document.getElementById('ttneNotificationLoading');

        const refreshUrl = root.dataset.refreshUrl;
        const readUrlTemplate = root.dataset.readUrlTemplate;
        const readAllUrl = root.dataset.readAllUrl;

        let refreshing = false;
        let markingAll = false;

        const csrf = document.querySelector('meta[name="csrf-token"]');

        function csrfToken() {
            return csrf ? csrf.getAttribute('content') : '';
        }

        /* ======================================================
           OUTILS
        ====================================================== */

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        function setLoading(active) {
            if (loading) {
                loading.classList.toggle('active', active);
            }
        }

        function setCount(value) {
            value = Math.max(0, parseInt(value, 10) || 0);

            if (count) count.textContent = value;

            if (badge) {
                badge.textContent = value > 99 ? '99+' : value;
                badge.hidden = value <= 0;
            }

            if (indicator) {
                indicator.hidden = value <= 0;
            }

            if (markAll) {
                markAll.disabled = value <= 0;
            }
        }

        function setTotal(value) {
            value = Math.max(0, parseInt(value, 10) || 0);

            if (total) {
                total.textContent = value + (
                    value > 1 ? ' notifications' : ' notification'
                );
            }
        }

        function getIcon(code) {
            code = String(code || '').toUpperCase();

            if (code.includes('INVITATION') || code.includes('GROUPE')) {
                return { icon: 'fa-users', type: 'info' };
            }

            if (code.includes('VALID')) {
                return { icon: 'fa-check', type: 'success' };
            }

            if (code.includes('REFUS')) {
                return { icon: 'fa-times', type: 'warning' };
            }

            if (code.includes('RAPPEL')) {
                return { icon: 'fa-clock-o', type: 'warning' };
            }

            if (code.includes('PAIEMENT')) {
                return { icon: 'fa-credit-card', type: 'success' };
            }

            return { icon: 'fa-bell', type: 'neutral' };
        }

        /* ======================================================
           RENDU D'UNE NOTIFICATION
        ====================================================== */

        function renderNotification(notification) {

            const unread = !notification.lu;
            const icon = getIcon(notification.code);

            const href = notification.lien
                ? escapeHTML(notification.lien)
                : '#';

            return `
                <li class="${unread ? 'ttne-notification-unread' : ''}"
                    data-notification-id="${escapeHTML(notification.id)}">

                    <a href="${href}"
                       class="ttne-notification-link"
                       data-notification-link
                       data-notification-id="${escapeHTML(notification.id)}">

                        <span class="ttne-notification-icon icon-${icon.type}">
                            <i class="fa ${icon.icon}" aria-hidden="true"></i>
                        </span>

                        <span class="ttne-notification-content">

                            <span class="ttne-notification-meta">

                                <span class="ttne-notification-category">
                                    ${escapeHTML(notification.code || 'ACTIVITÉ')}
                                </span>

                                <span class="ttne-notification-date"
                                      title="${escapeHTML(notification.date_complete || '')}">
                                    ${escapeHTML(notification.date || '')}
                                </span>

                            </span>

                            <strong>${escapeHTML(notification.titre || '')}</strong>

                            <span class="ttne-notification-message">
                                ${escapeHTML(notification.message || '')}
                            </span>

                        </span>

                        ${unread ? '<span class="ttne-notification-dot"></span>' : ''}

                    </a>

                </li>
            `;
        }

        /* ======================================================
           RENDU DE LA LISTE
        ====================================================== */

        function renderList(notifications) {

            if (!Array.isArray(notifications) || notifications.length === 0) {

                list.innerHTML = `
                    <li class="ttne-notification-empty">

                        <span class="ttne-empty-icon">
                            <i class="fa fa-bell-slash-o"></i>
                        </span>

                        <strong>Aucune notification</strong>

                        <span>
                            Vous êtes à jour. Nous vous informerons des prochaines activités.
                        </span>

                    </li>
                `;

                return;
            }

            list.innerHTML = notifications
                .map(renderNotification)
                .join('');
        }

        /* ======================================================
           ACTUALISATION AJAX
        ====================================================== */

        async function actualiserNotifications() {

            if (refreshing || !refreshUrl) return;

            refreshing = true;
            setLoading(true);

            try {

                const response = await fetch(refreshUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                if (response.status === 401) {
                    window.location.reload();
                    return;
                }

                if (!response.ok) {
                    throw new Error('Erreur de récupération des notifications.');
                }

                const data = await response.json();

                if (!data.success) {
                    throw new Error(data.message || 'Actualisation impossible.');
                }

                renderList(data.notifications);

                setCount(data.non_lues);
                setTotal(data.total);

            } catch (error) {

                console.error('[TTNE Notifications]', error);

            } finally {

                refreshing = false;
                setLoading(false);
            }
        }

        /* ======================================================
           MARQUER UNE NOTIFICATION COMME LUE
        ====================================================== */

        async function marquerCommeLue(id) {

            const url = readUrlTemplate.replace('__ID__', encodeURIComponent(id));

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken()
                },
                credentials: 'same-origin'
            });

            if (response.status === 401) {
                window.location.reload();
                return null;
            }

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Impossible de lire cette notification.');
            }

            setCount(data.non_lues);

            return data;
        }

        /* ======================================================
           CLIC SUR UNE NOTIFICATION
        ====================================================== */

        list.addEventListener('click', async function (event) {

            const link = event.target.closest('[data-notification-link]');

            if (!link) return;

            const id = link.dataset.notificationId;
            const item = link.closest('[data-notification-id]');

            if (!id || !item || !item.classList.contains('ttne-notification-unread')) {
                return;
            }

            event.preventDefault();

            const destination = link.getAttribute('href');

            link.style.pointerEvents = 'none';

            try {

                await marquerCommeLue(id);

                item.classList.remove('ttne-notification-unread');

                const dot = item.querySelector('.ttne-notification-dot');

                if (dot) dot.remove();

                if (destination && destination !== '#') {
                    window.location.href = destination;
                }

            } catch (error) {

                console.error('[TTNE Notifications]', error);

                link.style.pointerEvents = '';

            }
        });

        /* ======================================================
           TOUT MARQUER COMME LU
        ====================================================== */

        if (markAll) {

            markAll.addEventListener('click', async function () {

                if (markingAll || markAll.disabled) return;

                markingAll = true;
                markAll.disabled = true;

                const originalHTML = markAll.innerHTML;

                markAll.innerHTML = `
                    <i class="fa fa-spinner fa-spin"></i>
                    Traitement...
                `;

                try {

                    const response = await fetch(readAllUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken()
                        },
                        credentials: 'same-origin'
                    });

                    if (response.status === 401) {
                        window.location.reload();
                        return;
                    }

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Opération impossible.');
                    }

                    await actualiserNotifications();

                } catch (error) {

                    console.error('[TTNE Notifications]', error);

                } finally {

                    markingAll = false;
                    markAll.innerHTML = originalHTML;
                }
            });
        }

        /* ======================================================
           ACTUALISATION À L'OUVERTURE
        ====================================================== */

        $('#ttneNotificationRoot').on(
            'shown.bs.dropdown',
            function () {
                actualiserNotifications();
            }
        );

        /* ======================================================
           FERMETURE AVEC ESCAPE
        ====================================================== */

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape' && root.classList.contains('show')) {
                $('#ttneNotificationTrigger').dropdown('hide');
            }

        });

    });

})(jQuery);

</script>

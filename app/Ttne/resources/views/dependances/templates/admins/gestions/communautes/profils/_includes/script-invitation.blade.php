
<script>
(function () {
    'use strict';

    /* ==========================================================
       INVITATIONS — MODALE DE CONFIRMATION

       Script autonome :
       - Ne dépend pas du script général du profil.
       - Intercepte Accepter / Refuser.
       - Gère les soumissions directes et la touche Entrée.
       - Conserve le formulaire Blade, le token et le CSRF.
       - Évite requestSubmit() pour ne pas relancer les anciens
         gestionnaires JavaScript.
    ========================================================== */

    if (window.__invitationConfirmationInitialized) return;
    window.__invitationConfirmationInitialized = true;

    function initialiserInvitations() {

        /* ======================================================
           OUTILS LOCAUX
        ====================================================== */

        const $ = (selector, root = document) =>
            root.querySelector(selector);

        function creerElement(tag, className, content) {
            const node = document.createElement(tag);

            if (className) {
                node.className = className;
            }

            if (content !== undefined) {
                node.textContent = String(content ?? '');
            }

            return node;
        }

        function afficherNotice(message) {
            let notice = $('#profileLocalNotice');

            if (!notice) {
                notice = creerElement('div');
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

        /* ======================================================
           CLASSE DE GESTION DE LA MODALE
        ====================================================== */

        class InvitationConfirmationModal {

            constructor() {
                this.modal = null;
                this.modalBox = null;
                this.title = null;
                this.message = null;
                this.description = null;
                this.icon = null;
                this.confirmButton = null;
                this.closeButton = null;
                this.cancelButton = null;

                this.pendingForm = null;
                this.pendingAction = null;
                this.isSubmitting = false;

                this.createModal();
                this.init();
            }

            /* ==================================================
               CRÉATION OU RÉCUPÉRATION DE LA MODALE
            ================================================== */

            createModal() {

                const existingModal =
                    $('#invitationConfirmationModal');

                if (existingModal) {
                    this.modal = existingModal;
                    this.modalBox =
                        $('#invitationConfirmationBox');

                    this.title =
                        $('#invitationModalTitle');

                    this.message =
                        $('#invitationModalMessage');

                    this.description =
                        $('#invitationModalDescription');

                    this.icon =
                        $('#invitationModalIcon');

                    this.confirmButton =
                        $('#confirmInvitationAction');

                    this.closeButton =
                        $('#closeInvitationModal');

                    this.cancelButton =
                        $('#cancelInvitationModal');

                    if (
                        this.modalBox &&
                        this.title &&
                        this.message &&
                        this.description &&
                        this.icon &&
                        this.confirmButton &&
                        this.closeButton &&
                        this.cancelButton
                    ) {
                        this.modal.style.display = 'none';

                        this.modal.setAttribute(
                            'aria-hidden',
                            'true'
                        );

                        return;
                    }

                    existingModal.remove();
                }

                const overlay = creerElement(
                    'div',
                    'futureModalOverlay'
                );

                overlay.id = 'invitationConfirmationModal';
                overlay.style.display = 'none';

                overlay.setAttribute('aria-hidden', 'true');
                overlay.setAttribute('role', 'dialog');
                overlay.setAttribute('aria-modal', 'true');

                overlay.setAttribute(
                    'aria-labelledby',
                    'invitationModalTitle'
                );

                const box = creerElement(
                    'div',
                    'futureModalBox'
                );

                box.id = 'invitationConfirmationBox';

                /* EN-TÊTE */

                const header = creerElement(
                    'div',
                    'futureModalHeader'
                );

                const title = creerElement(
                    'h3',
                    '',
                    'Confirmation'
                );

                title.id = 'invitationModalTitle';

                const closeButton = creerElement(
                    'button',
                    'futureModalClose',
                    '×'
                );

                closeButton.type = 'button';
                closeButton.id = 'closeInvitationModal';

                closeButton.setAttribute(
                    'aria-label',
                    'Fermer la fenêtre'
                );

                header.append(title, closeButton);

                /* CORPS */

                const body = creerElement(
                    'div',
                    'futureModalBody'
                );

                const icon = creerElement('div', 'mb-3');
                icon.id = 'invitationModalIcon';

                const message = creerElement(
                    'p',
                    '',
                    'Voulez-vous confirmer cette action ?'
                );

                message.id = 'invitationModalMessage';

                const description = creerElement(
                    'small',
                    '',
                    'Cette opération sera enregistrée.'
                );

                description.id =
                    'invitationModalDescription';

                body.append(icon, message, description);

                /* PIED DE MODALE */

                const footer = creerElement(
                    'div',
                    'futureModalFooter'
                );

                const cancelButton = creerElement(
                    'button',
                    'futureBtn darkBtn',
                    'Annuler'
                );

                cancelButton.type = 'button';
                cancelButton.id = 'cancelInvitationModal';

                const confirmButton = creerElement(
                    'button',
                    'futureBtn successBtn glowBtn',
                    'Confirmer'
                );

                confirmButton.type = 'button';
                confirmButton.id = 'confirmInvitationAction';

                footer.append(cancelButton, confirmButton);

                box.append(header, body, footer);
                overlay.appendChild(box);

                document.body.appendChild(overlay);

                this.modal = overlay;
                this.modalBox = box;
                this.title = title;
                this.message = message;
                this.description = description;
                this.icon = icon;
                this.confirmButton = confirmButton;
                this.closeButton = closeButton;
                this.cancelButton = cancelButton;
            }

            /* ==================================================
               IDENTIFICATION DE L'ACTION
            ================================================== */

            getInvitationAction(form, button = null) {

                if (!form) return null;

                if (button?.dataset?.invitationAction) {
                    const value = button.dataset.invitationAction
                        .trim()
                        .toLowerCase();

                    if (
                        value === 'accept' ||
                        value === 'accepter'
                    ) {
                        return 'accepter';
                    }

                    if (
                        value === 'refuse' ||
                        value === 'refuser'
                    ) {
                        return 'refuser';
                    }
                }

                const actionUrl =
                    form.getAttribute('action') || '';

                const match = actionUrl.match(
                    /Invitation\/(Accepter|Refuser)(?:\/|$)/i
                );

                if (match) {
                    return match[1].toLowerCase();
                }

                return null;
            }

            /* ==================================================
               INITIALISATION DES ÉVÉNEMENTS
            ================================================== */

            init() {

                if (!this.modal || !this.confirmButton) return;

                /*
                 * INTERCEPTION DES CLICS
                 */

                document.addEventListener('click', (event) => {

                    const target = event.target;

                    if (!(target instanceof Element)) return;

                    const button = target.closest(
                        '[data-invitation-action], button[type="submit"], input[type="submit"]'
                    );

                    if (!button) return;

                    const form = button.closest('form');

                    if (!form) return;

                    const action = this.getInvitationAction(
                        form,
                        button
                    );

                    if (!action) return;

                    event.preventDefault();
                    event.stopPropagation();
                    event.stopImmediatePropagation();

                    this.open(form, action);

                }, true);

                /*
                 * INTERCEPTION DES SOUMISSIONS DIRECTES
                 */

                document.addEventListener('submit', (event) => {

                    const form = event.target;

                    if (!(form instanceof HTMLFormElement)) return;

                    if (
                        form.dataset.invitationConfirmed === '1'
                    ) {
                        return;
                    }

                    const action =
                        this.getInvitationAction(form);

                    if (!action) return;

                    event.preventDefault();
                    event.stopPropagation();
                    event.stopImmediatePropagation();

                    this.open(form, action);

                }, true);

                /* FERMETURE */

                this.closeButton?.addEventListener('click', () => {
                    this.close();
                });

                this.cancelButton?.addEventListener('click', () => {
                    this.close();
                });

                this.modal.addEventListener('click', (event) => {
                    if (event.target === this.modal) {
                        this.close();
                    }
                });

                document.addEventListener('keydown', (event) => {

                    if (
                        event.key === 'Escape' &&
                        this.modal.style.display !== 'none'
                    ) {
                        this.close();
                    }

                });

                /* CONFIRMATION */

                this.confirmButton.addEventListener('click', () => {
                    this.confirm();
                });
            }

            /* ==================================================
               OUVERTURE
            ================================================== */

            open(form, action) {

                if (
                    !form ||
                    !action ||
                    this.isSubmitting ||
                    !form.isConnected
                ) {
                    return;
                }

                this.pendingForm = form;
                this.pendingAction = action;

                if (action === 'accepter') {

                    this.title.textContent =
                        'Accepter l’invitation';

                    this.message.textContent =
                        'Voulez-vous réellement rejoindre ce groupe ?';

                    this.description.textContent =
                        'Votre réponse sera enregistrée. Selon les règles de validation du groupe, votre adhésion pourra nécessiter une approbation du créateur.';

                    this.icon.innerHTML =
                        '<i class="fa fa-check-circle"></i>';

                    this.confirmButton.textContent =
                        'Oui, rejoindre le groupe';

                    this.confirmButton.className =
                        'futureBtn successBtn glowBtn';

                    this.modalBox.classList.remove('danger');

                } else if (action === 'refuser') {

                    this.title.textContent =
                        'Refuser l’invitation';

                    this.message.textContent =
                        'Voulez-vous réellement refuser cette invitation ?';

                    this.description.textContent =
                        'Votre refus sera enregistré. Vous ne serez pas ajouté à ce groupe.';

                    this.icon.innerHTML =
                        '<i class="fa fa-times-circle"></i>';

                    this.confirmButton.textContent =
                        'Oui, refuser';

                    this.confirmButton.className =
                        'futureBtn dangerBtn glowBtn';

                    this.modalBox.classList.add('danger');

                } else {
                    this.pendingForm = null;
                    this.pendingAction = null;
                    return;
                }

                this.isSubmitting = false;

                this.confirmButton.disabled = false;
                this.cancelButton.disabled = false;
                this.closeButton.disabled = false;

                this.modal.style.display = 'flex';

                this.modal.setAttribute(
                    'aria-hidden',
                    'false'
                );

                document.body.style.overflow = 'hidden';

                setTimeout(() => {
                    this.confirmButton?.focus();
                }, 50);
            }

            /* ==================================================
               CONFIRMATION ET SOUMISSION LARAVEL
            ================================================== */

            confirm() {

                if (
                    !this.pendingForm ||
                    !this.pendingAction ||
                    this.isSubmitting
                ) {
                    return;
                }

                const form = this.pendingForm;

                if (!form.isConnected) {
                    this.close();
                    return;
                }

                const currentAction =
                    this.getInvitationAction(form);

                if (currentAction !== this.pendingAction) {
                    this.close();

                    afficherNotice(
                        'Le formulaire d’invitation a changé. Veuillez réessayer.'
                    );

                    return;
                }

                this.isSubmitting = true;

                this.confirmButton.disabled = true;
                this.cancelButton.disabled = true;
                this.closeButton.disabled = true;

                this.confirmButton.textContent = 'Traitement...';

                this.modal.style.display = 'none';

                this.modal.setAttribute(
                    'aria-hidden',
                    'true'
                );

                document.body.style.overflow = '';

                form.dataset.invitationConfirmed = '1';

                /*
                 * SOUMISSION NATIVE
                 *
                 * Pas de requestSubmit() :
                 * on évite de redéclencher les anciens événements submit.
                 *
                 * Le formulaire original conserve :
                 * - son URL Laravel ;
                 * - sa méthode POST ;
                 * - son token d'invitation ;
                 * - son champ CSRF.
                 */

                try {

                    HTMLFormElement.prototype.submit.call(form);

                } catch (error) {

                    console.error(
                        'Erreur lors de la soumission de l’invitation :',
                        error
                    );

                    delete form.dataset.invitationConfirmed;

                    this.isSubmitting = false;

                    this.modal.style.display = 'flex';

                    this.modal.setAttribute(
                        'aria-hidden',
                        'false'
                    );

                    document.body.style.overflow = 'hidden';

                    this.confirmButton.disabled = false;
                    this.cancelButton.disabled = false;
                    this.closeButton.disabled = false;

                    this.confirmButton.textContent =
                        this.pendingAction === 'accepter'
                            ? 'Oui, rejoindre le groupe'
                            : 'Oui, refuser';

                    afficherNotice(
                        'Impossible d’envoyer votre réponse. Veuillez réessayer.'
                    );
                }
            }

            /* ==================================================
               FERMETURE ET RÉINITIALISATION
            ================================================== */

            close() {

                if (!this.modal || this.isSubmitting) return;

                this.modal.style.display = 'none';

                this.modal.setAttribute(
                    'aria-hidden',
                    'true'
                );

                document.body.style.overflow = '';

                this.pendingForm = null;
                this.pendingAction = null;

                this.confirmButton.disabled = false;
                this.cancelButton.disabled = false;
                this.closeButton.disabled = false;

                this.confirmButton.textContent = 'Confirmer';

                this.modalBox.classList.remove('danger');
            }
        }

        /* ======================================================
           INITIALISATION UNIQUE
        ====================================================== */

        window.invitationConfirmationModal =
            new InvitationConfirmationModal();
    }

    /*
     * Le script peut être inclus dans le footer.
     * On gère aussi le cas où le DOM est déjà chargé.
     */

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialiserInvitations,
            { once: true }
        );
    } else {
        initialiserInvitations();
    }

})();
</script>

@php
    $tvUsine = isset($verifyTicketUsineId) && $verifyTicketUsineId !== '' && $verifyTicketUsineId !== null
        ? (int) $verifyTicketUsineId
        : null;
@endphp
{{-- Modal : nombre de tickets puis champs avec vérification API (id usine optionnel) --}}
<div
    id="ticket-verify-modal"
    class="modal fade"
    tabindex="-1"
    aria-hidden="true"
    data-bs-backdrop="static"
    data-verify-url="{{ route('api.tickets.verify') }}"
    data-report-introuvable-url="{{ route('api.tickets.report-introuvable') }}"
    data-agents-url="{{ route('api.catalog.agents') }}"
    data-vehicules-url="{{ route('api.catalog.vehicules') }}"
    data-mark-verified-url="{{ route('api.tickets.mark-verified') }}"
    data-reject-url="{{ route('api.tickets.reject') }}"
    data-conform-url="{{ route('api.tickets.conform') }}"
    data-store-url="{{ route('api.tickets.store') }}"
    data-csrf-token="{{ csrf_token() }}"
    data-verify-usine-id="{{ $tvUsine !== null ? $tvUsine : '' }}"
>
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ticket-verify-modal-title">Vérifier des tickets</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div id="tv-step-count">
                    <p class="text-muted small mb-3">Indiquez combien de tickets vous souhaitez vérifier.</p>
                    <label class="form-label" for="tv-ticket-count">Nombre de tickets</label>
                    <input
                        type="number"
                        class="form-control"
                        id="tv-ticket-count"
                        min="1"
                        max="50"
                        value="1"
                    />
                    <p id="tv-count-error" class="text-danger small mt-2 d-none" role="alert"></p>
                </div>
                <div id="tv-step-fields" class="d-none">
                    <p class="text-muted small mb-3">Pour chaque ticket, saisissez le numéro, choisissez le chargé de mission et le véhicule, indiquez la date et le poids, puis lancez la vérification.</p>
                    <div id="tv-fields-container" class="d-flex flex-column gap-3"></div>
                </div>
            </div>
            <div class="modal-footer flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
                <div class="ms-auto d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-primary d-none" id="tv-btn-back">Modifier le nombre</button>
                    <button type="button" class="btn btn-primary" id="tv-btn-next">Valider</button>
                    <button type="button" class="btn btn-primary d-none" id="tv-btn-submit">Enregistrer les informations</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal détails ticket (après vérification OK) --}}
<div
    id="ticket-detail-modal"
    class="modal fade"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header text-white border-0 py-3" style="background-color: #3b4253">
                <h5 class="modal-title d-flex align-items-center gap-2 mb-0" id="ticket-detail-modal-title">
                    <i class="bx bx-ticket fs-4"></i>
                    <span id="td-title-text">Détails du ticket</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body pt-4" id="ticket-detail-modal-body"></div>
            <div class="modal-footer border-top-0 d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-danger" id="td-btn-reject">Non conforme</button>
                <button type="button" class="btn btn-primary ms-auto" id="td-btn-verify">Vérifier</button>
                <div id="td-reject-box" class="d-none w-100 mt-2">
                    <label class="form-label" for="td-reject-motif">Pourquoi ce ticket n'est pas conforme ?</label>
                    <textarea
                        class="form-control"
                        id="td-reject-motif"
                        rows="2"
                        maxlength="500"
                        placeholder="Ex. le poids ou le véhicule ne correspond pas au ticket papier"
                    ></textarea>
                    <p id="td-reject-error" class="text-danger small mt-2 mb-0 d-none" role="alert"></p>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <button type="button" class="btn btn-outline-secondary" id="td-btn-reject-cancel">Annuler</button>
                        <button type="button" class="btn btn-danger ms-auto" id="td-btn-reject-confirm">Confirmer le rejet</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal retour utilisateur (succès / erreur) — remplace alert() --}}
<div id="tv-feedback-modal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 420px">
        <div class="modal-content border-0 shadow-lg">
            <div
                class="modal-header text-white border-0 py-3 rounded-top tv-feedback-header bg-success"
                id="tv-feedback-header"
            >
                <div class="d-flex align-items-center gap-3 w-100">
                    <div
                        class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 tv-feedback-icon-wrap"
                        style="width: 3rem; height: 3rem; background: rgba(255, 255, 255, 0.2)"
                    >
                        <i class="bx tv-feedback-icon fs-2 text-white bx-check-circle" aria-hidden="true"></i>
                    </div>
                    <h5 class="modal-title mb-0 flex-grow-1 fw-semibold" id="tv-feedback-title">Succès</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
            </div>
            <div class="modal-body px-4 pt-3 pb-2">
                <p class="mb-0 text-body lh-lg" id="tv-feedback-message"></p>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0 d-flex flex-column gap-2">
                <button type="button" class="btn btn-warning w-100 py-2 fw-medium d-none" id="tv-feedback-action">Mettre en introuvable</button>
                <button type="button" class="btn btn-primary w-100 py-2 fw-medium" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

@push('page-scripts')
        <script>
            (function () {
                const MAX = 50;
                const modalEl = document.getElementById('ticket-verify-modal');
                if (!modalEl || typeof bootstrap === 'undefined') return;

                const verifyUrl = modalEl.getAttribute('data-verify-url');
                const reportIntrouvableUrl = modalEl.getAttribute('data-report-introuvable-url');
                const agentsUrl = modalEl.getAttribute('data-agents-url');
                const vehiculesUrl = modalEl.getAttribute('data-vehicules-url');
                const markVerifiedUrl = modalEl.getAttribute('data-mark-verified-url');
                const rejectUrl = modalEl.getAttribute('data-reject-url');
                const conformUrl = modalEl.getAttribute('data-conform-url');
                const storeUrl = modalEl.getAttribute('data-store-url');
                const csrfToken = modalEl.getAttribute('data-csrf-token');
                const usineIdRaw = modalEl.getAttribute('data-verify-usine-id');
                const usineId = usineIdRaw && String(usineIdRaw).trim() !== '' ? String(usineIdRaw).trim() : '';

                const modal = new bootstrap.Modal(modalEl);
                const stepCount = document.getElementById('tv-step-count');
                const stepFields = document.getElementById('tv-step-fields');
                const countInput = document.getElementById('tv-ticket-count');
                const countError = document.getElementById('tv-count-error');
                const fieldsBox = document.getElementById('tv-fields-container');
                const btnNext = document.getElementById('tv-btn-next');
                const btnBack = document.getElementById('tv-btn-back');
                const btnSubmit = document.getElementById('tv-btn-submit');
                const detailModalEl = document.getElementById('ticket-detail-modal');
                let detailModal = null;
                if (detailModalEl) {
                    detailModal = new bootstrap.Modal(detailModalEl);
                }

                let pendingDetailTicket = null;
                let pendingDetailConform = false;
                let currentDetailTicket = null;
                let currentDetailConform = false;
                let detailReturnRow = null;
                let reopenVerifyAfterDetail = false;
                let referenceAgents = [];
                let referenceVehicules = [];
                let catalogsPromise = null;

                const feedbackModalEl = document.getElementById('tv-feedback-modal');
                let feedbackModalBs = null;
                let verificationPendingFeedbackActive = false;
                if (feedbackModalEl) {
                    feedbackModalBs = new bootstrap.Modal(feedbackModalEl);
                    feedbackModalEl.addEventListener('hidden.bs.modal', function () {
                        verificationPendingFeedbackActive = false;
                    });
                }

                function isInputVerificationSettled(inputEl) {
                    const row = inputEl.closest('.tv-ticket-row');
                    if (row && (row.classList.contains('tv-introuvable-recorded') || row.classList.contains('tv-non-conforme'))) return true;
                    const v = inputEl.value.trim();
                    if (v.length < 2) return true;
                    return inputEl.classList.contains('is-valid') || inputEl.classList.contains('is-invalid');
                }

                function allVerificationsSettled() {
                    const inputs = fieldsBox.querySelectorAll('input[name="tickets[]"]');
                    if (!inputs.length) return true;
                    return Array.from(inputs).every(isInputVerificationSettled);
                }

                function dismissVerificationPendingFeedbackIfReady() {
                    if (!verificationPendingFeedbackActive || !feedbackModalBs || !feedbackModalEl) return;
                    if (!feedbackModalEl.classList.contains('show')) return;
                    if (!allVerificationsSettled()) return;
                    verificationPendingFeedbackActive = false;
                    feedbackModalBs.hide();
                }

                /**
                 * @param {'success'|'danger'|'warning'} variant
                 * @param {string} title
                 * @param {string} message
                 * @param {function(): void} [onHidden]
                 * @param {{label: string, onClick: function(): void}|null} [action]
                 */
                function showFeedbackModal(variant, title, message, onHidden, action) {
                    if (!feedbackModalEl || !feedbackModalBs) {
                        window.alert(message);
                        if (typeof onHidden === 'function') {
                            onHidden();
                        }
                        return;
                    }
                    var hdr = document.getElementById('tv-feedback-header');
                    var icon = feedbackModalEl.querySelector('.tv-feedback-icon');
                    var titleEl = document.getElementById('tv-feedback-title');
                    var msgEl = document.getElementById('tv-feedback-message');
                    var closeBtn = hdr ? hdr.querySelector('.btn-close') : null;

                    if (hdr) {
                        hdr.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'text-white', 'text-dark');
                    }
                    if (titleEl) {
                        titleEl.classList.remove('text-dark');
                    }
                    if (icon) {
                        icon.classList.remove(
                            'bx-check-circle',
                            'bx-error-circle',
                            'bx-info-circle',
                            'text-white',
                            'text-dark'
                        );
                    }
                    if (closeBtn) {
                        closeBtn.classList.remove('btn-close-white');
                    }

                    if (variant === 'success') {
                        if (hdr) hdr.classList.add('bg-success', 'text-white');
                        if (icon) icon.classList.add('bx-check-circle', 'text-white');
                        if (closeBtn) closeBtn.classList.add('btn-close-white');
                    } else if (variant === 'warning') {
                        if (hdr) hdr.classList.add('bg-warning', 'text-dark');
                        if (titleEl) titleEl.classList.add('text-dark');
                        if (icon) icon.classList.add('bx-info-circle', 'text-dark');
                    } else {
                        if (hdr) hdr.classList.add('bg-danger', 'text-white');
                        if (icon) icon.classList.add('bx-error-circle', 'text-white');
                        if (closeBtn) closeBtn.classList.add('btn-close-white');
                    }

                    if (titleEl) titleEl.textContent = title;
                    if (msgEl) msgEl.textContent = message;

                    var actionBtn = document.getElementById('tv-feedback-action');
                    if (actionBtn) {
                        actionBtn.onclick = null;
                        if (action && action.label && typeof action.onClick === 'function') {
                            actionBtn.textContent = action.label;
                            actionBtn.classList.remove('d-none');
                            actionBtn.disabled = false;
                            actionBtn.onclick = function () {
                                actionBtn.disabled = true;
                                action.onClick();
                            };
                        } else {
                            actionBtn.classList.add('d-none');
                            actionBtn.disabled = false;
                        }
                    }

                    verificationPendingFeedbackActive = title === 'Vérification en cours';

                    if (typeof onHidden === 'function') {
                        feedbackModalEl.addEventListener('hidden.bs.modal', onHidden, { once: true });
                    }

                    feedbackModalBs.show();
                }

                function esc(s) {
                    return String(s == null ? '' : s)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');
                }

                function nz(v) {
                    if (v == null || String(v).trim() === '' || String(v) === 'null') return '—';
                    return String(v);
                }

                function fmtDate(v) {
                    if (!v) return '—';
                    var d = String(v).split(' ')[0].split('T')[0];
                    var p = d.split('-');
                    if (p.length !== 3) return esc(String(v));
                    return esc(p[2] + '/' + p[1] + '/' + p[0]);
                }

                function fmtDateTime(v) {
                    if (!v) return '—';
                    var s = String(v).replace('T', ' ');
                    var datePart = s.split(' ')[0];
                    var timePart = (s.split(' ')[1] || '').slice(0, 5);
                    var p = datePart.split('-');
                    if (p.length !== 3) return esc(s);
                    var out = p[2] + '/' + p[1] + '/' + p[0];
                    if (timePart) out += ' ' + timePart;
                    return esc(out);
                }

                function fmtNum(v) {
                    if (v == null || v === '' || String(v).trim() === 'null') return '—';
                    var n = parseFloat(String(v).replace(',', '.'));
                    if (isNaN(n)) return esc(String(v));
                    return esc(
                        n.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                    );
                }

                function fmtDashMoney(v) {
                    if (v == null || v === '' || String(v).trim() === 'null') return '–';
                    var n = parseFloat(String(v).replace(',', '.'));
                    if (isNaN(n) || n === 0) return '–';
                    return esc(
                        n.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                    );
                }

                function fmtPoids(v) {
                    if (v == null || v === '' || String(v) === 'null') return '—';
                    var n = parseFloat(String(v).replace(',', '.'));
                    if (isNaN(n)) return esc(String(v)) + ' kg';
                    return esc(String(n)) + ' kg';
                }

                function joinAgent(t) {
                    var a = [t.agent_nom, t.agent_prenom]
                        .filter(function (x) {
                            return x && String(x).trim();
                        })
                        .join(' ')
                        .trim();
                    return a ? esc(a) : '—';
                }

                function vehLabel(t) {
                    if (t.matricule_vehicule != null && String(t.matricule_vehicule).trim() !== '') {
                        return esc(String(t.matricule_vehicule));
                    }
                    if (t.type_vehicule != null && String(t.type_vehicule).trim() !== '') {
                        return esc(String(t.type_vehicule));
                    }
                    return '—';
                }

                function fmtDatePlain(v) {
                    if (!v) return '—';
                    var d = String(v).split(' ')[0].split('T')[0];
                    var p = d.split('-');
                    if (p.length !== 3) return String(v);
                    return p[2] + '/' + p[1] + '/' + p[0];
                }

                function nzPlain(v) {
                    if (v == null || String(v).trim() === '' || String(v) === 'null') return '—';
                    return String(v);
                }

                function joinAgentPlain(t) {
                    var a = [t.agent_nom, t.agent_prenom]
                        .filter(function (x) {
                            return x && String(x).trim();
                        })
                        .join(' ')
                        .trim();
                    return a || '—';
                }

                function vehPlain(t) {
                    if (t.matricule_vehicule != null && String(t.matricule_vehicule).trim() !== '') {
                        return String(t.matricule_vehicule);
                    }
                    if (t.type_vehicule != null && String(t.type_vehicule).trim() !== '') {
                        return String(t.type_vehicule);
                    }
                    return '—';
                }

                function fmtPoidsPlain(v) {
                    if (v == null || v === '' || String(v) === 'null') return '—';
                    var n = parseFloat(String(v).replace(',', '.'));
                    if (isNaN(n)) return String(v) + ' kg';
                    return String(n) + ' kg';
                }

                function fmtNumPlain(v) {
                    if (v == null || v === '' || String(v).trim() === 'null') return '—';
                    var n = parseFloat(String(v).replace(',', '.'));
                    if (isNaN(n)) return String(v);
                    return n.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

                function clearRowTicket(row) {
                    row.tvTicketPayload = null;
                    var box = row.querySelector('.tv-ticket-summary');
                    if (box) box.classList.add('d-none');
                }

                function attachTicketToRow(row, ticket) {
                    row.tvTicketPayload = ticket;
                    var box = row.querySelector('.tv-ticket-summary');
                    if (!box) return;
                    var d = box.querySelector('.tv-sum-date');
                    if (d) d.textContent = fmtDatePlain(ticket.date_ticket);
                    var u = box.querySelector('.tv-sum-usine');
                    if (u) u.textContent = nzPlain(ticket.nom_usine);
                    var ag = box.querySelector('.tv-sum-agent');
                    if (ag) ag.textContent = joinAgentPlain(ticket);
                    var vh = box.querySelector('.tv-sum-veh');
                    if (vh) vh.textContent = vehPlain(ticket);
                    var po = box.querySelector('.tv-sum-poids');
                    if (po) po.textContent = fmtPoidsPlain(ticket.poids);
                    var pr = box.querySelector('.tv-sum-prix');
                    if (pr) pr.textContent = fmtNumPlain(ticket.prix_unitaire);
                    box.classList.remove('d-none');
                }

                function showTicketDetail(t, conform) {
                    if (!detailModal || !detailModalEl) return;
                    currentDetailTicket = t;
                    currentDetailConform = !!conform;
                    var titleEl = document.getElementById('td-title-text');
                    if (titleEl) {
                        var n = t.numero_ticket != null && String(t.numero_ticket).trim() !== '' ? String(t.numero_ticket) : '';
                        titleEl.textContent = 'Détails du Ticket #' + n;
                    }

                    var veh = vehLabel(t);

                    var cree =
                        t.cree_par ||
                        t.createur_nom ||
                        t.utilisateur_nom ||
                        (t.id_utilisateur != null ? 'Utilisateur #' + t.id_utilisateur : null);
                    var creeTxt = cree ? esc(String(cree)) : '—';

                    var left =
                        '<div class="col-md-6">' +
                        '<div class="mb-3"><strong>Date du ticket :</strong><br><span>' +
                        fmtDate(t.date_ticket) +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Usine :</strong><br><span>' +
                        esc(nz(t.nom_usine)) +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Chargé de mission :</strong><br><span>' +
                        joinAgent(t) +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Véhicule :</strong><br><span>' +
                        veh +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Poids ticket :</strong><br><span>' +
                        fmtPoids(t.poids) +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Créé par :</strong><br><span>' +
                        creeTxt +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Date de création :</strong><br><span>' +
                        fmtDateTime(t.created_at) +
                        '</span></div>' +
                        '</div>';

                    var right =
                        '<div class="col-md-6">' +
                        '<div class="mb-3"><strong>Prix unitaire :</strong><br><span>' +
                        fmtNum(t.prix_unitaire) +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Montant à payer :</strong><br><span class="text-primary fw-semibold">' +
                        fmtNum(t.montant_paie) +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Montant payé :</strong><br><span>' +
                        fmtDashMoney(t.montant_payer) +
                        '</span></div>' +
                        '<div class="mb-3"><strong>Reste à payer :</strong><br><span>' +
                        fmtDashMoney(t.montant_reste) +
                        '</span></div>' +
                        '</div>';

                    var motif = t.motif_non_conforme != null ? String(t.motif_non_conforme).trim() : '';
                    var banner = currentDetailConform
                        ? '<div class="alert alert-warning mb-3">Ce ticket a été signalé non conforme'
                            + (motif !== '' ? ' : ' + esc(motif) : '')
                            + '. Si ces informations étaient fausses, vous pouvez le rendre conforme.</div>'
                        : '';

                    var body = document.getElementById('ticket-detail-modal-body');
                    if (body) body.innerHTML = banner + '<div class="row">' + left + right + '</div>';
                    var rejectBox = document.getElementById('td-reject-box');
                    var rejectMotif = document.getElementById('td-reject-motif');
                    var rejectError = document.getElementById('td-reject-error');
                    if (rejectBox) rejectBox.classList.add('d-none');
                    if (rejectMotif) rejectMotif.value = '';
                    if (rejectError) {
                        rejectError.textContent = '';
                        rejectError.classList.add('d-none');
                    }
                    var verifyBtn = document.getElementById('td-btn-verify');
                    if (verifyBtn) verifyBtn.textContent = currentDetailConform ? 'Rendre conforme' : 'Vérifier';
                    var rejectBtn = document.getElementById('td-btn-reject');
                    if (rejectBtn) rejectBtn.classList.toggle('d-none', currentDetailConform);

                    detailModal.show();
                }

                function showErr(msg) {
                    countError.textContent = msg;
                    countError.classList.remove('d-none');
                }
                function hideErr() {
                    countError.classList.add('d-none');
                    countError.textContent = '';
                }

                function markRowIntrouvable(row, message) {
                    if (!row) return;
                    const icon = row.querySelector('.tv-ticket-icon');
                    const fb = row.querySelector('.tv-ticket-feedback');
                    const inp = row.querySelector('.tv-ticket-input');
                    row.classList.add('tv-introuvable-recorded');
                    row.classList.remove('tv-user-verified');
                    clearRowTicket(row);
                    if (icon) {
                        icon.classList.remove('d-none', 'bg-label-secondary', 'bg-label-success', 'bg-label-danger');
                        icon.classList.add('bg-label-warning');
                        icon.innerHTML = '<i class="bx bx-error-circle text-warning fs-4"></i>';
                    }
                    if (inp) {
                        inp.classList.remove('is-valid', 'is-invalid');
                    }
                    if (fb) {
                        fb.classList.remove('text-danger', 'text-success');
                        fb.classList.add('text-warning');
                        fb.textContent = message || 'Ticket introuvable — enregistré pour suivi.';
                    }
                    hideIntrouvableButton(row);
                }

                function resetRowUI(row) {
                    const icon = row.querySelector('.tv-ticket-icon');
                    const fb = row.querySelector('.tv-ticket-feedback');
                    const inp = row.querySelector('.tv-ticket-input');
                    row.classList.remove('tv-user-verified', 'tv-introuvable-recorded', 'tv-non-conforme');
                    clearRowTicket(row);
                    if (icon) {
                        icon.classList.add('d-none');
                        icon.innerHTML = '';
                        icon.classList.remove('bg-label-success', 'bg-label-danger', 'bg-label-secondary');
                    }
                    if (fb) {
                        fb.textContent = '';
                        fb.classList.remove('text-success');
                        fb.classList.add('text-danger');
                    }
                    if (inp) {
                        inp.classList.remove('is-valid', 'is-invalid');
                    }
                    hideIntrouvableButton(row);
                }

                function hideIntrouvableButton(row) {
                    if (!row) return;
                    row.tvIntrouvableRaison = '';
                    row.tvIntrouvableMotif = '';
                    const btn = row.querySelector('.tv-ticket-introuvable-btn');
                    if (!btn) return;
                    btn.classList.add('d-none');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bx bx-error-circle me-1"></i>Mettre en introuvable';
                }

                function reportIntrouvable(row) {
                    if (!row || !reportIntrouvableUrl || !csrfToken) {
                        showFeedbackModal('danger', 'Configuration', 'Enregistrement dans les introuvables indisponible.');
                        return;
                    }
                    const numero = String((row.querySelector('.tv-ticket-input') || {}).value || '').trim();
                    const raison = row.tvIntrouvableRaison || '';
                    if (numero.length < 2 || !raison) {
                        showFeedbackModal('warning', 'Ticket', 'Vérifiez d’abord le ticket.');
                        return;
                    }
                    const btn = row.querySelector('.tv-ticket-introuvable-btn');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Enregistrement…';
                    }
                    const payload = {
                        numero: numero,
                        raison: raison,
                        motif: row.tvIntrouvableMotif || '',
                    };
                    if (usineId) payload.id_usine = parseInt(usineId, 10);
                    fetch(reportIntrouvableUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(payload),
                    })
                        .then(function (r) {
                            return r.text().then(function (text) {
                                var j = {};
                                try {
                                    j = JSON.parse(text);
                                } catch (e) {}
                                return { ok: r.ok, body: j };
                            });
                        })
                        .then(function (res) {
                            var body = res.body || {};
                            if (!res.ok || body.ok === false) {
                                if (btn) {
                                    btn.disabled = false;
                                    btn.innerHTML = '<i class="bx bx-error-circle me-1"></i>Mettre en introuvable';
                                }
                                showFeedbackModal(
                                    'danger',
                                    'Échec',
                                    body.message || 'Impossible d’enregistrer ce ticket dans les introuvables.'
                                );
                                return;
                            }
                            markRowIntrouvable(row, body.message || 'Ticket enregistré dans les introuvables.');
                            showFeedbackModal(
                                'success',
                                'Introuvable',
                                body.message || 'Ticket enregistré dans les introuvables.'
                            );
                        })
                        .catch(function () {
                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = '<i class="bx bx-error-circle me-1"></i>Mettre en introuvable';
                            }
                            showFeedbackModal('danger', 'Réseau', 'Erreur réseau. Réessayez dans un instant.');
                        });
                }

                function showIntrouvableButton(row, raison, motif) {
                    const btn = row.querySelector('.tv-ticket-introuvable-btn');
                    if (!btn) return;
                    row.tvIntrouvableRaison = raison === 'mismatch' ? 'incorrect' : raison;
                    row.tvIntrouvableMotif = motif || '';
                    btn.classList.remove('d-none');
                    btn.disabled = false;
                }

                function resetSteps() {
                    hideErr();
                    stepCount.classList.remove('d-none');
                    stepFields.classList.add('d-none');
                    fieldsBox.innerHTML = '';
                    btnNext.classList.remove('d-none');
                    btnBack.classList.add('d-none');
                    btnSubmit.classList.add('d-none');
                }

                function setRowLoading(row, loading) {
                    const icon = row.querySelector('.tv-ticket-icon');
                    if (!icon) return;
                    if (loading) {
                        icon.classList.remove('d-none', 'bg-label-success', 'bg-label-danger');
                        icon.classList.add('bg-label-secondary');
                        icon.innerHTML = '<i class="bx bx-loader-alt bx-spin text-primary"></i>';
                    }
                }

                function setRowResult(row, ok, message) {
                    const icon = row.querySelector('.tv-ticket-icon');
                    const fb = row.querySelector('.tv-ticket-feedback');
                    const inp = row.querySelector('.tv-ticket-input');
                    if (!icon || !inp) return;
                    icon.classList.remove('d-none', 'bg-label-secondary', 'bg-label-success', 'bg-label-danger');
                    inp.classList.remove('is-valid', 'is-invalid');
                    if (ok) {
                        icon.classList.add('bg-label-success');
                        icon.innerHTML = '<i class="bx bx-check text-success fs-4"></i>';
                        if (fb) fb.textContent = '';
                        inp.classList.add('is-valid');
                    } else {
                        clearRowTicket(row);
                        icon.classList.add('bg-label-danger');
                        icon.innerHTML = '<i class="bx bx-x text-danger fs-4"></i>';
                        if (fb) fb.textContent = message || 'Ticket introuvable.';
                        inp.classList.add('is-invalid');
                    }
                }

                function markUserVerified(row, message) {
                    if (!row) return;
                    row.classList.add('tv-user-verified');
                    row.classList.remove('tv-non-conforme', 'tv-introuvable-recorded');
                    const inp = row.querySelector('.tv-ticket-input');
                    if (inp) {
                        inp.classList.remove('is-invalid');
                        inp.classList.add('is-valid');
                    }
                    const fb = row.querySelector('.tv-ticket-feedback');
                    if (fb) {
                        fb.classList.remove('text-danger', 'text-warning');
                        fb.classList.add('text-success');
                        fb.textContent = message || 'Vérification confirmée.';
                    }
                }

                function setRowVerifyButtonBusy(row, busy) {
                    const btn = row.querySelector('.tv-ticket-verify-btn');
                    if (!btn) return;
                    btn.disabled = busy;
                    btn.innerHTML = busy
                        ? '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Vérification…'
                        : '<i class="bx bx-check-circle me-1"></i>Vérifier';
                }

                function fetchJson(url) {
                    return fetch(url, {
                        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    }).then(function (r) {
                        return r.text().then(function (text) {
                            var j = {};
                            try {
                                j = JSON.parse(text);
                            } catch (e) {}
                            return { ok: r.ok, body: j };
                        });
                    });
                }

                function catalogItems(list, idKey, labelOf) {
                    return (Array.isArray(list) ? list : [])
                        .map(function (item) {
                            return { id: item[idKey], label: labelOf(item) };
                        })
                        .filter(function (item) {
                            return item.id && item.label;
                        })
                        .sort(function (a, b) {
                            return a.label.localeCompare(b.label, 'fr', { sensitivity: 'base' });
                        });
                }

                function loadCatalogs() {
                    if (referenceAgents.length && referenceVehicules.length) {
                        return Promise.resolve();
                    }
                    if (catalogsPromise) return catalogsPromise;
                    catalogsPromise = Promise.all([fetchJson(agentsUrl), fetchJson(vehiculesUrl)])
                        .then(function (pair) {
                            var agentsBody = pair[0].body || {};
                            var vehiculesBody = pair[1].body || {};
                            if (!pair[0].ok || !pair[1].ok) {
                                throw new Error(
                                    agentsBody.message ||
                                        vehiculesBody.message ||
                                        'Impossible de charger les chargés de mission et les véhicules.'
                                );
                            }
                            referenceAgents = catalogItems(agentsBody.agents, 'id_agent', function (agent) {
                                return [agent.nom, agent.prenom]
                                    .filter(function (part) {
                                        return part && String(part).trim();
                                    })
                                    .join(' ')
                                    .trim();
                            });
                            referenceVehicules = catalogItems(vehiculesBody.vehicules, 'vehicules_id', function (vehicule) {
                                var matricule = vehicule.matricule_vehicule ? String(vehicule.matricule_vehicule).trim() : '';
                                var type = vehicule.type_label ? String(vehicule.type_label).trim() : '';
                                if (matricule && type) return matricule + ' — ' + type;
                                return matricule || type;
                            });
                            if (!referenceAgents.length || !referenceVehicules.length) {
                                throw new Error('Les listes des chargés de mission ou des véhicules sont vides.');
                            }
                        })
                        .catch(function (err) {
                            referenceAgents = [];
                            referenceVehicules = [];
                            catalogsPromise = null;
                            throw err;
                        });
                    return catalogsPromise;
                }

                function readRowCriteria(row) {
                    const numero = String((row.querySelector('.tv-ticket-input') || {}).value || '').trim();
                    const idAgent = String((row.querySelector('.tv-agent-id') || {}).value || '').trim();
                    const vehiculeId = String((row.querySelector('.tv-vehicule-id') || {}).value || '').trim();
                    const dateTicket = String((row.querySelector('.tv-date') || {}).value || '').trim();
                    const poids = String((row.querySelector('.tv-poids') || {}).value || '').trim();
                    if (numero.length < 2) {
                        return { error: 'Saisissez le numéro du ticket (au moins 2 caractères).', focus: '.tv-ticket-input' };
                    }
                    if (!idAgent) {
                        return { error: 'Sélectionnez le chargé de mission dans la liste.', focus: '.tv-agent-input' };
                    }
                    if (!vehiculeId) {
                        return { error: 'Sélectionnez le véhicule dans la liste.', focus: '.tv-vehicule-input' };
                    }
                    if (!dateTicket) {
                        return { error: 'Sélectionnez la date du ticket.', focus: '.tv-date' };
                    }
                    if (poids === '' || isNaN(parseFloat(poids)) || parseFloat(poids) < 0) {
                        return { error: 'Saisissez le poids en kilogrammes.', focus: '.tv-poids' };
                    }
                    return { numero: numero, idAgent: idAgent, vehiculeId: vehiculeId, dateTicket: dateTicket, poids: poids };
                }

                function bindCombo(row, inputClass, valueClass, items) {
                    const input = row.querySelector(inputClass);
                    const hidden = row.querySelector(valueClass);
                    const menu = input ? input.parentElement.querySelector('.tv-combo-menu') : null;
                    if (!input || !hidden || !menu) return;
                    let shown = [];
                    let active = -1;

                    function closeMenu() {
                        menu.classList.add('d-none');
                        menu.innerHTML = '';
                        active = -1;
                    }

                    function highlight() {
                        menu.querySelectorAll('.tv-combo-item').forEach(function (el, index) {
                            el.classList.toggle('active', index === active);
                        });
                    }

                    function choose(index) {
                        const item = shown[index];
                        if (!item) return;
                        input.value = item.label;
                        hidden.value = String(item.id);
                        closeMenu();
                        resetRowUI(row);
                    }

                    function render(query) {
                        const q = String(query || '').trim().toLowerCase();
                        shown = items
                            .filter(function (item) {
                                return q === '' || item.label.toLowerCase().indexOf(q) !== -1;
                            })
                            .slice(0, 40);
                        menu.innerHTML = '';
                        if (!shown.length) {
                            menu.innerHTML = '<div class="tv-combo-empty">Aucun résultat</div>';
                        } else {
                            shown.forEach(function (item, index) {
                                const btn = document.createElement('button');
                                btn.type = 'button';
                                btn.className = 'tv-combo-item';
                                btn.textContent = item.label;
                                btn.addEventListener('mousedown', function (e) {
                                    e.preventDefault();
                                    choose(index);
                                });
                                menu.appendChild(btn);
                            });
                        }
                        menu.classList.remove('d-none');
                        active = -1;
                    }

                    input.addEventListener('focus', function () {
                        render(input.value);
                    });
                    input.addEventListener('input', function () {
                        hidden.value = '';
                        const typed = input.value.trim().toLowerCase();
                        const matches = items.filter(function (item) {
                            return item.label.toLowerCase() === typed;
                        });
                        if (matches.length === 1) {
                            hidden.value = String(matches[0].id);
                        }
                        render(input.value);
                    });
                    input.addEventListener('keydown', function (e) {
                        if (menu.classList.contains('d-none')) return;
                        if (e.key === 'ArrowDown') {
                            e.preventDefault();
                            active = Math.min(shown.length - 1, active + 1);
                            highlight();
                        } else if (e.key === 'ArrowUp') {
                            e.preventDefault();
                            active = Math.max(0, active - 1);
                            highlight();
                        } else if (e.key === 'Enter') {
                            e.preventDefault();
                            e.stopPropagation();
                            if (active >= 0) choose(active);
                        } else if (e.key === 'Escape') {
                            closeMenu();
                        }
                    });
                    input.addEventListener('blur', function () {
                        setTimeout(closeMenu, 150);
                    });
                }

                function verifyInput(inputEl) {
                    const row = inputEl.closest('.tv-ticket-row');
                    if (!row || !verifyUrl) return;

                    const criteria = readRowCriteria(row);
                    if (criteria.error) {
                        resetRowUI(row);
                        const fb = row.querySelector('.tv-ticket-feedback');
                        if (fb) fb.textContent = criteria.error;
                        const focusEl = row.querySelector(criteria.focus);
                        if (focusEl) focusEl.focus();
                        return;
                    }

                    resetRowUI(row);
                    setRowLoading(row, true);
                    setRowVerifyButtonBusy(row, true);
                    const q = new URLSearchParams();
                    q.set('numero', criteria.numero);
                    q.set('id_agent', criteria.idAgent);
                    q.set('vehicule_id', criteria.vehiculeId);
                    q.set('date_ticket', criteria.dateTicket);
                    q.set('poids', criteria.poids);
                    if (usineId) q.set('id_usine', usineId);

                    fetch(verifyUrl + '?' + q.toString(), {
                        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    })
                        .then(function (r) {
                            return r.text().then(function (text) {
                                var j = {};
                                try {
                                    j = JSON.parse(text);
                                } catch (e) {}
                                return { ok: r.ok, body: j };
                            });
                        })
                        .then(function (res) {
                            var body = res.body || {};
                            if (res.ok && body.valid === true) {
                                setRowResult(row, true, '');
                                if (body.ticket) {
                                    attachTicketToRow(row, body.ticket);
                                }
                                dismissVerificationPendingFeedbackIfReady();
                                if (body.ticket && detailModal) {
                                    pendingDetailTicket = body.ticket;
                                    detailReturnRow = row;
                                    reopenVerifyAfterDetail = true;
                                    modal.hide();
                                }
                            } else {
                                var msg =
                                    (body.errors && (function () {
                                        var keys = Object.keys(body.errors);
                                        return keys.length && body.errors[keys[0]] && body.errors[keys[0]][0]
                                            ? body.errors[keys[0]][0]
                                            : '';
                                    })()) ||
                                    body.message ||
                                    body.error ||
                                    'Ticket introuvable.';
                                var reportHint = body.can_report
                                    ? ' Vous pouvez le mettre dans les introuvables.'
                                    : '';
                                if (body.reason === 'not_found') {
                                    setRowResult(row, false, msg);
                                    showIntrouvableButton(row, body.reason, msg);
                                    showFeedbackModal(
                                        'warning',
                                        'Ticket introuvable',
                                        (msg || 'Ticket introuvable dans la base générale.') + reportHint,
                                        null,
                                        { label: 'Mettre en introuvable', onClick: function () { reportIntrouvable(row); } }
                                    );
                                } else {
                                    setRowResult(row, false, msg);
                                    if (body.can_report) {
                                        showIntrouvableButton(row, body.reason, msg);
                                    }
                                    if (body.reason === 'mismatch') {
                                        showFeedbackModal(
                                            'warning',
                                            'Informations non conformes',
                                            (msg || 'Les informations saisies ne correspondent pas à ce ticket.') + reportHint,
                                            null,
                                            { label: 'Mettre en introuvable', onClick: function () { reportIntrouvable(row); } }
                                        );
                                    } else if (body.reason === 'wrong_usine') {
                                        showFeedbackModal(
                                            'warning',
                                            'Autre usine',
                                            (msg || 'Ticket trouvé mais il n’appartient pas à cette usine.') + reportHint,
                                            null,
                                            { label: 'Mettre en introuvable', onClick: function () { reportIntrouvable(row); } }
                                        );
                                    } else if (body.reason === 'already_verified') {
                                        showFeedbackModal(
                                            'warning',
                                            'Ticket déjà vérifié',
                                            msg || 'Ce ticket a déjà été vérifié.'
                                        );
                                    } else if (body.reason === 'non_conforme' && body.ticket && detailModal) {
                                        setRowResult(row, false, msg);
                                        pendingDetailTicket = body.ticket;
                                        pendingDetailConform = true;
                                        detailReturnRow = row;
                                        reopenVerifyAfterDetail = true;
                                        modal.hide();
                                    } else if (body.reason === 'non_conforme') {
                                        setRowResult(row, false, msg);
                                        showFeedbackModal(
                                            'danger',
                                            'Ticket non conforme',
                                            msg || 'Ce ticket a été rejeté : les informations ne sont pas conformes.'
                                        );
                                    } else if (body.reason === 'already_reported_introuvable') {
                                        markRowIntrouvable(row, msg);
                                        showFeedbackModal(
                                            'warning',
                                            'Déjà signalé introuvable',
                                            msg || 'Ce numéro a déjà été signalé comme introuvable.'
                                        );
                                    }
                                }
                            }
                            dismissVerificationPendingFeedbackIfReady();
                        })
                        .catch(function () {
                            setRowResult(row, false, 'Erreur réseau.');
                            dismissVerificationPendingFeedbackIfReady();
                        })
                        .finally(function () {
                            setRowVerifyButtonBusy(row, false);
                        });
                }

                function buildFields(n) {
                    fieldsBox.innerHTML = '';
                    for (let i = 1; i <= n; i++) {
                        const row = document.createElement('div');
                        row.className = 'tv-ticket-row border rounded p-3';
                        row.innerHTML =
                            '<div class="fw-semibold mb-3">Ticket ' +
                            i +
                            '</div>' +
                            '<div class="row g-3">' +
                            '<div class="col-md-6">' +
                            '<label class="form-label" for="tv-ticket-' +
                            i +
                            '">Numéro de ticket</label>' +
                            '<div class="input-group">' +
                            '<input type="text" class="form-control tv-ticket-input" id="tv-ticket-' +
                            i +
                            '" name="tickets[]" autocomplete="off" placeholder="Numéro ou identifiant" />' +
                            '<span class="input-group-text tv-ticket-icon d-none px-3" style="min-width:3rem;justify-content:center;" aria-hidden="true"></span>' +
                            '</div></div>' +
                            '<div class="col-md-6">' +
                            '<label class="form-label" for="tv-agent-' +
                            i +
                            '">Chargé de mission</label>' +
                            '<div class="tv-combo position-relative">' +
                            '<input type="text" class="form-control tv-combo-input tv-agent-input" id="tv-agent-' +
                            i +
                            '" autocomplete="off" placeholder="Rechercher un chargé de mission" />' +
                            '<input type="hidden" class="tv-agent-id" />' +
                            '<div class="tv-combo-menu d-none"></div>' +
                            '</div></div>' +
                            '<div class="col-md-6">' +
                            '<label class="form-label" for="tv-vehicule-' +
                            i +
                            '">Véhicule</label>' +
                            '<div class="tv-combo position-relative">' +
                            '<input type="text" class="form-control tv-combo-input tv-vehicule-input" id="tv-vehicule-' +
                            i +
                            '" autocomplete="off" placeholder="Rechercher un véhicule" />' +
                            '<input type="hidden" class="tv-vehicule-id" />' +
                            '<div class="tv-combo-menu d-none"></div>' +
                            '</div></div>' +
                            '<div class="col-md-3">' +
                            '<label class="form-label" for="tv-date-' +
                            i +
                            '">Date ticket</label>' +
                            '<input type="date" class="form-control tv-date" id="tv-date-' +
                            i +
                            '" />' +
                            '</div>' +
                            '<div class="col-md-3">' +
                            '<label class="form-label" for="tv-poids-' +
                            i +
                            '">Poids (kg)</label>' +
                            '<input type="number" class="form-control tv-poids" id="tv-poids-' +
                            i +
                            '" min="0" step="0.01" placeholder="Ex. 5020" />' +
                            '</div></div>' +
                            '<div class="d-flex justify-content-end gap-2 mt-3">' +
                            '<button type="button" class="btn btn-warning d-none tv-ticket-introuvable-btn">' +
                            '<i class="bx bx-error-circle me-1"></i>Mettre en introuvable' +
                            '</button>' +
                            '<button type="button" class="btn btn-primary tv-ticket-verify-btn">' +
                            '<i class="bx bx-check-circle me-1"></i>Vérifier' +
                            '</button></div>' +
                            '<div class="small tv-ticket-feedback text-danger mt-2"></div>' +
                            '<div class="tv-ticket-summary d-none mt-2 p-2 rounded border bg-label-secondary bg-opacity-10 small">' +
                            '<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-2">' +
                            '<div><strong>Date du ticket :</strong> <span class="tv-sum-date"></span></div>' +
                            '<div><strong>Usine :</strong> <span class="tv-sum-usine"></span></div>' +
                            '<div><strong>Chargé de mission :</strong> <span class="tv-sum-agent"></span></div>' +
                            '<div><strong>Véhicule :</strong> <span class="tv-sum-veh"></span></div>' +
                            '<div><strong>Poids ticket :</strong> <span class="tv-sum-poids"></span></div>' +
                            '<div><strong>Prix unitaire :</strong> <span class="tv-sum-prix"></span></div>' +
                            '</div></div>';
                        fieldsBox.appendChild(row);
                        bindCombo(row, '.tv-agent-input', '.tv-agent-id', referenceAgents);
                        bindCombo(row, '.tv-vehicule-input', '.tv-vehicule-id', referenceVehicules);
                    }
                }

                fieldsBox.addEventListener('input', function (e) {
                    const el = e.target;
                    if (
                        !el.classList.contains('tv-ticket-input') &&
                        !el.classList.contains('tv-date') &&
                        !el.classList.contains('tv-poids') &&
                        !el.classList.contains('tv-combo-input')
                    ) {
                        return;
                    }
                    const row = el.closest('.tv-ticket-row');
                    if (row) resetRowUI(row);
                });

                fieldsBox.addEventListener('click', function (e) {
                    const reportBtn = e.target.closest('.tv-ticket-introuvable-btn');
                    if (reportBtn) {
                        if (reportBtn.disabled) return;
                        reportIntrouvable(reportBtn.closest('.tv-ticket-row'));
                        return;
                    }
                    const btn = e.target.closest('.tv-ticket-verify-btn');
                    if (!btn || btn.disabled) return;
                    const row = btn.closest('.tv-ticket-row');
                    const inp = row ? row.querySelector('.tv-ticket-input') : null;
                    if (inp) verifyInput(inp);
                });

                fieldsBox.addEventListener('change', function (e) {
                    const el = e.target;
                    if (!el.classList.contains('tv-date') && !el.classList.contains('tv-poids')) return;
                    const row = el.closest('.tv-ticket-row');
                    if (row) resetRowUI(row);
                });

                fieldsBox.addEventListener('keydown', function (e) {
                    const el = e.target;
                    if (e.key !== 'Enter') return;
                    if (
                        !el.classList.contains('tv-ticket-input') &&
                        !el.classList.contains('tv-date') &&
                        !el.classList.contains('tv-poids')
                    ) {
                        return;
                    }
                    e.preventDefault();
                    const row = el.closest('.tv-ticket-row');
                    const btn = row ? row.querySelector('.tv-ticket-verify-btn') : null;
                    const inp = row ? row.querySelector('.tv-ticket-input') : null;
                    if (btn && !btn.disabled && inp) verifyInput(inp);
                });

                document.querySelectorAll('.js-open-ticket-verify-modal').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        resetSteps();
                        modal.show();
                        setTimeout(function () {
                            countInput.focus();
                        }, 300);
                    });
                });

                modalEl.addEventListener('hidden.bs.modal', function () {
                    if (pendingDetailTicket && detailModal) {
                        var t = pendingDetailTicket;
                        var conform = pendingDetailConform;
                        pendingDetailTicket = null;
                        pendingDetailConform = false;
                        showTicketDetail(t, conform);
                        return;
                    }
                    resetSteps();
                });

                if (detailModalEl) {
                    detailModalEl.addEventListener('hidden.bs.modal', function () {
                        if (reopenVerifyAfterDetail) {
                            reopenVerifyAfterDetail = false;
                            modal.show();
                        }
                        detailReturnRow = null;
                        currentDetailTicket = null;
                        currentDetailConform = false;
                    });

                    var tdBtnVerify = document.getElementById('td-btn-verify');
                    if (tdBtnVerify) {
                        tdBtnVerify.addEventListener('click', function () {
                            var ticket = currentDetailTicket;
                            var row = detailReturnRow;
                            var conform = currentDetailConform;
                            if (!ticket || !ticket.id_ticket) {
                                showFeedbackModal('danger', 'Erreur', 'Données ticket manquantes.');
                                return;
                            }
                            var actionUrl = conform ? conformUrl : markVerifiedUrl;
                            if (!actionUrl || !csrfToken) {
                                showFeedbackModal('danger', 'Configuration', 'Vérification indisponible (configuration serveur).');
                                return;
                            }
                            var prevLabel = tdBtnVerify.textContent;
                            tdBtnVerify.disabled = true;
                            tdBtnVerify.textContent = conform ? 'Confirmation…' : 'Vérification…';
                            fetch(actionUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    Accept: 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                                credentials: 'same-origin',
                                body: JSON.stringify({
                                    id_ticket: ticket.id_ticket,
                                    numero_ticket: ticket.numero_ticket || '',
                                }),
                            })
                                .then(function (r) {
                                    return r.text().then(function (text) {
                                        var j = {};
                                        try {
                                            j = JSON.parse(text);
                                        } catch (e) {}
                                        return { ok: r.ok, body: j };
                                    });
                                })
                                .then(function (res) {
                                    var body = res.body || {};
                                    if (!res.ok || body.ok === false) {
                                        showFeedbackModal(
                                            'danger',
                                            'Échec',
                                            body.message || 'Impossible de marquer le ticket comme vérifié.'
                                        );
                                        return;
                                    }
                                    if (body.ticket) {
                                        currentDetailTicket = body.ticket;
                                        if (row) {
                                            attachTicketToRow(row, body.ticket);
                                        }
                                    }
                                    markUserVerified(row, conform ? 'Ticket rendu conforme.' : 'Vérification confirmée.');
                                    detailReturnRow = null;
                                    currentDetailConform = false;
                                    if (detailModal) detailModal.hide();
                                    showFeedbackModal(
                                        'success',
                                        conform ? 'Ticket conforme' : 'Ticket vérifié',
                                        body.message || (conform
                                            ? 'Le ticket a été revérifié et rendu conforme.'
                                            : 'Le ticket a été marqué comme vérifié.')
                                    );
                                })
                                .catch(function () {
                                    showFeedbackModal('danger', 'Réseau', 'Erreur réseau. Réessayez dans un instant.');
                                })
                                .finally(function () {
                                    tdBtnVerify.disabled = false;
                                    tdBtnVerify.textContent = prevLabel;
                                });
                        });
                    }
                }

                var tdBtnReject = document.getElementById('td-btn-reject');
                var tdRejectBox = document.getElementById('td-reject-box');
                var tdRejectMotif = document.getElementById('td-reject-motif');
                var tdRejectError = document.getElementById('td-reject-error');
                var tdBtnRejectCancel = document.getElementById('td-btn-reject-cancel');
                var tdBtnRejectConfirm = document.getElementById('td-btn-reject-confirm');

                function hideRejectBox() {
                    if (tdRejectBox) tdRejectBox.classList.add('d-none');
                    if (tdRejectMotif) tdRejectMotif.value = '';
                    if (tdRejectError) {
                        tdRejectError.textContent = '';
                        tdRejectError.classList.add('d-none');
                    }
                }

                function markRowNonConforme(row, message) {
                    if (!row) return;
                    const icon = row.querySelector('.tv-ticket-icon');
                    const fb = row.querySelector('.tv-ticket-feedback');
                    const inp = row.querySelector('.tv-ticket-input');
                    row.classList.add('tv-non-conforme');
                    row.classList.remove('tv-user-verified', 'tv-introuvable-recorded');
                    clearRowTicket(row);
                    if (icon) {
                        icon.classList.remove('d-none', 'bg-label-secondary', 'bg-label-success', 'bg-label-warning');
                        icon.classList.add('bg-label-danger');
                        icon.innerHTML = '<i class="bx bx-x-circle text-danger fs-4"></i>';
                    }
                    if (inp) {
                        inp.classList.remove('is-valid');
                        inp.classList.add('is-invalid');
                    }
                    if (fb) {
                        fb.classList.remove('text-success', 'text-warning');
                        fb.classList.add('text-danger');
                        fb.textContent = message || 'Ticket non conforme.';
                    }
                }

                if (tdBtnReject) {
                    tdBtnReject.addEventListener('click', function () {
                        if (tdRejectBox) tdRejectBox.classList.remove('d-none');
                        if (tdRejectMotif) tdRejectMotif.focus();
                    });
                }
                if (tdBtnRejectCancel) {
                    tdBtnRejectCancel.addEventListener('click', hideRejectBox);
                }
                if (tdBtnRejectConfirm) {
                    tdBtnRejectConfirm.addEventListener('click', function () {
                        var ticket = currentDetailTicket;
                        var row = detailReturnRow;
                        var motif = tdRejectMotif ? tdRejectMotif.value.trim() : '';
                        if (tdRejectError) {
                            tdRejectError.textContent = '';
                            tdRejectError.classList.add('d-none');
                        }
                        if (!ticket || !ticket.id_ticket) {
                            showFeedbackModal('danger', 'Erreur', 'Données ticket manquantes.');
                            return;
                        }
                        if (motif.length < 3) {
                            if (tdRejectError) {
                                tdRejectError.textContent = 'Indiquez pourquoi le ticket n\'est pas conforme (au moins 3 caractères).';
                                tdRejectError.classList.remove('d-none');
                            }
                            return;
                        }
                        if (!rejectUrl || !csrfToken) {
                            showFeedbackModal('danger', 'Configuration', 'Rejet indisponible (configuration serveur).');
                            return;
                        }
                        var prevLabel = tdBtnRejectConfirm.textContent;
                        tdBtnRejectConfirm.disabled = true;
                        tdBtnRejectConfirm.textContent = 'Rejet…';
                        fetch(rejectUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({
                                id_ticket: ticket.id_ticket,
                                numero_ticket: ticket.numero_ticket || '',
                                id_usine: ticket.id_usine || null,
                                motif: motif,
                            }),
                        })
                            .then(function (r) {
                                return r.text().then(function (text) {
                                    var j = {};
                                    try {
                                        j = JSON.parse(text);
                                    } catch (e) {}
                                    return { ok: r.ok, body: j };
                                });
                            })
                            .then(function (res) {
                                var body = res.body || {};
                                if (!res.ok || body.ok === false) {
                                    showFeedbackModal(
                                        'danger',
                                        'Échec',
                                        body.message || 'Impossible de marquer le ticket comme non conforme.'
                                    );
                                    return;
                                }
                                markRowNonConforme(row, 'Ticket non conforme.');
                                hideRejectBox();
                                detailReturnRow = null;
                                if (detailModal) detailModal.hide();
                                showFeedbackModal(
                                    'danger',
                                    'Ticket non conforme',
                                    body.message || 'Le ticket a été rejeté : les informations ne sont pas conformes.'
                                );
                            })
                            .catch(function () {
                                showFeedbackModal('danger', 'Réseau', 'Erreur réseau. Réessayez dans un instant.');
                            })
                            .finally(function () {
                                tdBtnRejectConfirm.disabled = false;
                                tdBtnRejectConfirm.textContent = prevLabel;
                            });
                    });
                }

                btnNext.addEventListener('click', function () {
                    hideErr();
                    const raw = parseInt(String(countInput.value).trim(), 10);
                    if (isNaN(raw) || raw < 1) {
                        showErr('Entrez un nombre entier ≥ 1.');
                        return;
                    }
                    if (raw > MAX) {
                        showErr('Maximum : ' + MAX + ' tickets.');
                        return;
                    }
                    const prevLabel = btnNext.textContent;
                    btnNext.disabled = true;
                    btnNext.textContent = 'Chargement…';
                    loadCatalogs()
                        .then(function () {
                            buildFields(raw);
                            stepCount.classList.add('d-none');
                            stepFields.classList.remove('d-none');
                            btnNext.classList.add('d-none');
                            btnBack.classList.remove('d-none');
                            btnSubmit.classList.remove('d-none');
                            const first = fieldsBox.querySelector('input');
                            if (first) first.focus();
                        })
                        .catch(function (err) {
                            showErr(err && err.message ? err.message : 'Impossible de charger les listes.');
                        })
                        .finally(function () {
                            btnNext.disabled = false;
                            btnNext.textContent = prevLabel;
                        });
                });

                btnBack.addEventListener('click', function () {
                    stepFields.classList.add('d-none');
                    stepCount.classList.remove('d-none');
                    fieldsBox.innerHTML = '';
                    btnNext.classList.remove('d-none');
                    btnBack.classList.add('d-none');
                    btnSubmit.classList.add('d-none');
                    countInput.focus();
                });

                btnSubmit.addEventListener('click', function () {
                    const inputs = fieldsBox.querySelectorAll('input[name="tickets[]"]');
                    const vals = Array.from(inputs).map(function (i) {
                        return i.value.trim();
                    });
                    const incompleteRow = Array.from(fieldsBox.querySelectorAll('.tv-ticket-row')).find(function (r) {
                        if (r.classList.contains('tv-introuvable-recorded') || r.classList.contains('tv-non-conforme')) return false;
                        return !!readRowCriteria(r).error;
                    });
                    if (incompleteRow) {
                        const criteria = readRowCriteria(incompleteRow);
                        showFeedbackModal('warning', 'Champs incomplets', criteria.error || 'Veuillez remplir tous les champs.');
                        const focusEl = incompleteRow.querySelector(criteria.focus);
                        if (focusEl) focusEl.focus();
                        return;
                    }
                    const invalid = Array.from(inputs).filter(function (i) {
                        const r = i.closest('.tv-ticket-row');
                        return i.classList.contains('is-invalid') && !(r && (r.classList.contains('tv-introuvable-recorded') || r.classList.contains('tv-non-conforme')));
                    });
                    if (invalid.length) {
                        showFeedbackModal(
                            'warning',
                            'Tickets invalides',
                            'Corrigez les tickets invalides avant d’enregistrer.'
                        );
                        return;
                    }
                    const pending = Array.from(inputs).filter(function (i) {
                        const r = i.closest('.tv-ticket-row');
                        if (r && (r.classList.contains('tv-introuvable-recorded') || r.classList.contains('tv-non-conforme'))) return false;
                        const v = i.value.trim();
                        return v.length >= 2 && !i.classList.contains('is-valid');
                    });
                    if (pending.length) {
                        showFeedbackModal(
                            'warning',
                            'Tickets non vérifiés',
                            'Cliquez sur « Vérifier » pour chaque numéro avant d’enregistrer.'
                        );
                        return;
                    }
                    const ticketRows = fieldsBox.querySelectorAll('.tv-ticket-row');
                    const payloads = [];
                    var missingData = false;
                    ticketRows.forEach(function (r) {
                        if (r.classList.contains('tv-introuvable-recorded') || r.classList.contains('tv-non-conforme')) return;
                        var inp = r.querySelector('.tv-ticket-input');
                        if (!inp || !inp.value.trim()) return;
                        if (!r.tvTicketPayload) {
                            missingData = true;
                            return;
                        }
                        payloads.push(r.tvTicketPayload);
                    });
                    if (missingData) {
                        showFeedbackModal(
                            'warning',
                            'Données incomplètes',
                            'Données ticket incomplètes. Vérifiez que chaque numéro a bien été validé par l’API.'
                        );
                        return;
                    }
                    var valsToSave = vals.filter(function (v, idx) {
                        var row = ticketRows[idx];
                        return v && row && !row.classList.contains('tv-introuvable-recorded') && !row.classList.contains('tv-non-conforme');
                    });
                    if (payloads.length !== valsToSave.length) {
                        showFeedbackModal(
                            'warning',
                            'Enregistrement impossible',
                            'Chaque ligne doit avoir des données vérifiées avant l’enregistrement.'
                        );
                        return;
                    }
                    if (payloads.length === 0) {
                        showFeedbackModal(
                            'warning',
                            'Aucun ticket à enregistrer',
                            'Les tickets introuvables ont déjà été enregistrés pour suivi. Aucun ticket valide à enregistrer en local.'
                        );
                        return;
                    }
                    if (!storeUrl || !csrfToken) {
                        showFeedbackModal(
                            'danger',
                            'Configuration',
                            'Enregistrement indisponible (configuration serveur).'
                        );
                        return;
                    }
                    var prevLabel = btnSubmit.textContent;
                    btnSubmit.disabled = true;
                    btnSubmit.textContent = 'Enregistrement…';
                    fetch(storeUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ tickets: payloads }),
                    })
                        .then(function (r) {
                            return r.text().then(function (text) {
                                var j = {};
                                try {
                                    j = JSON.parse(text);
                                } catch (e) {}
                                return { ok: r.ok, body: j };
                            });
                        })
                        .then(function (res) {
                            btnSubmit.disabled = false;
                            btnSubmit.textContent = prevLabel;
                            if (res.ok && res.body && res.body.ok) {
                                showFeedbackModal(
                                    'success',
                                    'Enregistrement réussi',
                                    res.body.message || 'Les tickets ont été enregistrés en local.',
                                    function () {
                                        modal.hide();
                                    }
                                );
                                return;
                            }
                            var msg =
                                (res.body && res.body.message) ||
                                (res.body && res.body.errors && JSON.stringify(res.body.errors)) ||
                                'Erreur lors de l’enregistrement.';
                            var title =
                                res.body && res.body.reason === 'already_verified'
                                    ? 'Ticket déjà vérifié'
                                    : 'Erreur';
                            var variant =
                                res.body && res.body.reason === 'already_verified' ? 'warning' : 'danger';
                            showFeedbackModal(variant, title, msg);
                        })
                        .catch(function () {
                            btnSubmit.disabled = false;
                            btnSubmit.textContent = prevLabel;
                            showFeedbackModal('danger', 'Réseau', 'Erreur réseau. Réessayez dans un instant.');
                        });
                });
            })();
        </script>
<style>
    .tv-combo-menu {
        position: absolute;
        z-index: 30;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        max-height: 220px;
        overflow: auto;
        background: #fff;
        border: 1px solid #d9dee3;
        border-radius: 0.375rem;
        box-shadow: 0 0.25rem 1rem rgba(67, 89, 113, 0.12);
    }
    .tv-combo-item,
    .tv-combo-empty {
        display: block;
        width: 100%;
        padding: 0.45rem 0.75rem;
        border: 0;
        background: transparent;
        text-align: left;
        font-size: 0.9rem;
    }
    .tv-combo-item:hover,
    .tv-combo-item.active {
        background: #f5f5f9;
    }
    .tv-combo-empty {
        color: #a1acb8;
    }
</style>
@endpush

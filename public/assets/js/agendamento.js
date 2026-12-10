/**
 * HomeSports&Bar — Lógica de Agendamento de Quadra Futebol 7 & Quiosque/Churrasqueira
 * - Consulta em tempo real de api/disponibilidade.php respeitando paralelismo Quadra vs Quiosque
 * - Envio de reserva formatada com protocolo #JG-... para o WhatsApp
 */
(function () {
    'use strict';

    const state = {
        mode: 'quadra', // 'quadra' | 'quadra_quiosque' | 'quiosque'
        date: document.getElementById('scheduleDateInput')?.value || '',
        selectedTime: ''
    };

    const dateInput = document.getElementById('scheduleDateInput');
    const quickDaysStrip = document.getElementById('quickDaysStrip');
    const slotsGrid = document.getElementById('slotsGridContainer');
    const dayHeaderLabel = document.getElementById('dayHeaderLabel');
    const dayNotesFooter = document.getElementById('dayNotesFooter');
    const needsBbqCheckbox = document.getElementById('needsBbqCheckbox');
    const durationWrapper = document.getElementById('durationFieldWrapper');
    const durationSelect = document.getElementById('courtDuration');

    const summaryMode = document.getElementById('summaryCourtMode');
    const summaryDate = document.getElementById('summaryCourtDate');
    const summaryTime = document.getElementById('summaryCourtTime');

    const modeLabels = {
        quadra: '⚽ Apenas Quadra Futebol 7',
        quadra_quiosque: '⚽🥩 Quadra + Quiosque/Churrasqueira',
        quiosque: '🥩 Apenas Quiosque (4h)'
    };

    // Monta faixa rápida dos próximos 7 dias
    function buildQuickDaysStrip() {
        if (!quickDaysStrip) return;
        const weekShort = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
        const today = new Date();
        const buttons = [];

        for (let i = 0; i < 7; i++) {
            const d = new Date(today.getFullYear(), today.getMonth(), today.getDate() + i);
            const yyyy = d.getFullYear();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            const iso = `${yyyy}-${mm}-${dd}`;
            const active = iso === state.date;

            buttons.push(`
                <button type="button" data-iso="${iso}"
                        class="quick-day-btn p-2.5 rounded-2xl border text-center transition ${
                            active
                                ? 'bg-turf-500 text-arena-950 border-turf-400 font-extrabold shadow'
                                : 'bg-arena-950 border-slate-800 text-slate-300 hover:border-slate-700'
                        }">
                    <span class="text-[10px] uppercase block ${active ? 'text-arena-950/80' : 'text-slate-400'}">${i === 0 ? 'Hoje' : weekShort[d.getDay()]}</span>
                    <span class="font-display font-bold text-sm block">${dd}/${mm}</span>
                </button>
            `);
        }

        quickDaysStrip.innerHTML = buttons.join('');
        quickDaysStrip.querySelectorAll('.quick-day-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                state.date = btn.dataset.iso;
                if (dateInput) dateInput.value = state.date;
                buildQuickDaysStrip();
                loadAvailability();
            });
        });
    }

    function setMode(newMode) {
        state.mode = newMode;
        document.querySelectorAll('.mode-card').forEach((card) => {
            if (card.dataset.bookingMode === newMode) {
                card.className = 'mode-card p-4 rounded-2xl border-2 border-turf-500 bg-turf-500/10 text-left transition space-y-1';
            } else {
                card.className = 'mode-card p-4 rounded-2xl border border-slate-800 bg-arena-950 hover:border-slate-700 text-left transition space-y-1';
            }
        });

        if (needsBbqCheckbox) {
            needsBbqCheckbox.checked = (newMode === 'quadra_quiosque' || newMode === 'quiosque');
            needsBbqCheckbox.disabled = (newMode === 'quiosque');
        }

        if (durationWrapper && durationSelect) {
            if (newMode === 'quiosque') {
                durationSelect.value = '4';
                durationSelect.disabled = true;
            } else {
                durationSelect.disabled = false;
            }
        }

        updateSummaryPanel();
        loadAvailability();
    }

    document.querySelectorAll('.mode-card').forEach((card) => {
        card.addEventListener('click', () => setMode(card.dataset.bookingMode));
    });

    if (needsBbqCheckbox) {
        needsBbqCheckbox.addEventListener('change', () => {
            if (state.mode !== 'quiosque') {
                setMode(needsBbqCheckbox.checked ? 'quadra_quiosque' : 'quadra');
            }
        });
    }

    function updateSummaryPanel() {
        if (summaryMode) summaryMode.textContent = modeLabels[state.mode] || 'Apenas Quadra';
        if (summaryDate && state.date) {
            const [y, m, d] = state.date.split('-');
            summaryDate.textContent = `${d}/${m}/${y}`;
        }
        if (summaryTime) {
            summaryTime.textContent = state.selectedTime ? `${state.selectedTime}` : 'Clique em um horário livre';
        }
    }

    async function loadAvailability() {
        if (!slotsGrid || !state.date) return;
        slotsGrid.innerHTML = `<div class="sm:col-span-2 p-8 text-center text-xs text-slate-400">Consultando grade de horários...</div>`;

        try {
            const resp = await fetch(`../api/disponibilidade.php?date=${encodeURIComponent(state.date)}&mode=${encodeURIComponent(state.mode)}`);
            const json = await resp.json();

            if (!json.ok) {
                throw new Error(json.error || 'Erro ao carregar agenda.');
            }

            if (dayHeaderLabel) {
                dayHeaderLabel.textContent = `${json.day_name} — Expediente: ${json.open_time} às ${json.close_time}`;
            }
            if (dayNotesFooter) {
                dayNotesFooter.textContent = json.notes ? `ℹ️ ${json.notes}` : '';
            }

            const slots = json.slots || [];
            if (slots.length === 0) {
                slotsGrid.innerHTML = `<div class="sm:col-span-2 p-6 rounded-2xl bg-arena-950 border border-slate-800 text-center text-xs text-slate-400">Nenhum horário aberto nesta data.</div>`;
                return;
            }

            // Se o horário selecionado anteriormente não estiver livre, seleciona o primeiro livre
            const stillFree = slots.some((s) => s.available && s.start === state.selectedTime);
            if (!stillFree) {
                const firstFree = slots.find((s) => s.available);
                state.selectedTime = firstFree ? firstFree.start : '';
            }

            renderSlots(slots);
            updateSummaryPanel();
        } catch (err) {
            slotsGrid.innerHTML = `<div class="sm:col-span-2 p-6 rounded-2xl bg-red-500/10 border border-red-500/30 text-xs text-red-300">${err.message}</div>`;
        }
    }

    function renderSlots(slots) {
        slotsGrid.innerHTML = slots.map((slot) => {
            const isSelected = slot.available && slot.start === state.selectedTime;

            if (!slot.available) {
                return `
                    <div class="p-3.5 rounded-2xl bg-arena-950/50 border border-slate-800/70 opacity-60 flex items-center justify-between cursor-not-allowed">
                        <div>
                            <span class="font-mono font-bold text-sm text-slate-500 line-through block">${slot.label}</span>
                            <span class="text-[11px] text-slate-500">${slot.reason}</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-slate-800 text-slate-400">Ocupado</span>
                    </div>
                `;
            }

            return `
                <button type="button" data-slot-start="${slot.start}"
                        class="slot-btn p-3.5 rounded-2xl border text-left transition flex items-center justify-between ${
                            isSelected
                                ? 'bg-turf-500/20 border-2 border-turf-400 shadow-lg shadow-turf-500/10'
                                : 'bg-arena-950 border-slate-800 hover:border-turf-500/50'
                        }">
                    <div>
                        <span class="font-mono font-extrabold text-sm text-white block">${slot.label}</span>
                        <span class="text-[11px] ${slot.consult ? 'text-amber-300' : 'text-turf-400'}">${slot.reason}</span>
                    </div>
                    <span class="text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full ${
                        isSelected
                            ? 'bg-turf-400 text-arena-950'
                            : slot.consult
                            ? 'bg-amber-400/15 text-amber-300'
                            : 'bg-turf-500/15 text-turf-300'
                    }">
                        ${isSelected ? '✓ Escolhido' : 'Selecionar'}
                    </span>
                </button>
            `;
        }).join('');

        slotsGrid.querySelectorAll('.slot-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                state.selectedTime = btn.dataset.slotStart;
                renderSlots(slots);
                updateSummaryPanel();
            });
        });
    }

    if (dateInput) {
        dateInput.addEventListener('change', () => {
            state.date = dateInput.value;
            buildQuickDaysStrip();
            loadAvailability();
        });
    }

    // Submissão do formulário de reserva de quadra/quiosque
    const form = document.getElementById('courtBookingForm');
    const errorBox = document.getElementById('courtErrorBox');
    const submitBtn = document.getElementById('submitCourtBtn');
    const modal = document.getElementById('courtWaModal');
    const protocolBadge = document.getElementById('courtProtocolBadge');
    const waDirectLink = document.getElementById('courtWaDirectLink');
    const closeModalBtn = document.getElementById('closeCourtModalBtn');

    if (closeModalBtn && modal) {
        closeModalBtn.addEventListener('click', () => modal.classList.add('hidden'));
    }

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (errorBox) errorBox.classList.add('hidden');

            if (!state.selectedTime) {
                if (errorBox) {
                    errorBox.textContent = 'Selecione um horário disponível na grade ao lado antes de continuar.';
                    errorBox.classList.remove('hidden');
                }
                return;
            }

            const bookingTypeMap = {
                quadra: 'jogo_quadra',
                quadra_quiosque: 'jogo_quadra_quiosque',
                quiosque: 'quiosque_avulso'
            };

            const payload = {
                booking_type: bookingTypeMap[state.mode] || 'jogo_quadra',
                event_date: state.date,
                start_time: state.selectedTime,
                duration_hours: parseInt(durationSelect?.value || '1', 10) || 1,
                needs_bbq: Boolean(needsBbqCheckbox?.checked),
                adults_count: parseInt(document.getElementById('playersEstimate')?.value || '14', 10) || 14,
                children_count: 0,
                customer_name: document.getElementById('courtCustomerName')?.value.trim() || '',
                customer_phone: document.getElementById('courtCustomerPhone')?.value.trim() || '',
                customer_notes: document.getElementById('courtNotes')?.value.trim() || '',
                payment_method: 'presencial'
            };

            const origHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Preparando mensagem do WhatsApp...</span>';

            try {
                const resp = await fetch('../api/salvar_orcamento.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const res = await resp.json();

                if (!resp.ok || !res.ok) {
                    throw new Error(res.error || 'Erro ao registrar solicitação.');
                }

                if (protocolBadge) protocolBadge.textContent = `Protocolo #${res.protocol}`;
                if (waDirectLink) waDirectLink.href = res.whatsapp_url;
                if (modal) modal.classList.remove('hidden');

                window.open(res.whatsapp_url, '_blank', 'noopener');
            } catch (err) {
                if (errorBox) {
                    errorBox.textContent = err.message || 'Falha de comunicação com o servidor.';
                    errorBox.classList.remove('hidden');
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = origHtml;
            }
        });
    }

    // Inicializa
    buildQuickDaysStrip();
    updateSummaryPanel();
    loadAvailability();
})();

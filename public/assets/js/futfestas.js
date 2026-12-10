/**
 * HomeSports&Bar — Lógica Interativa da Aba FutFestas
 * - Pacotes Fixos com variação Sexta / Sábado / Domingo + Hora Extra + Convidado Extra (Ouro)
 * - Configurador Personalizado com Drag & Drop (SortableJS + clique rápido Mobile)
 * - Cálculo em tempo real, validação de capacidade (60 c/ infláveis / 80 s/ infláveis) e Checkout WhatsApp
 */
(function () {
    'use strict';

    const data = window.FUTFESTA_DATA || { arena: {}, packages: [], customItems: [] };
    const arenaCfg = data.arena;
    const packages = data.packages || [];
    const catalog = data.customItems || [];

    // Estado reativo da página
    const state = {
        mode: 'fixed', // 'fixed' | 'custom'
        tier: 'saturday', // 'friday' | 'saturday' | 'sunday'
        selectedPackageId: packages.length > 0 ? Number(packages[0].id) : null,
        fixedExtraHours: 0,
        adults: 25,
        children: 15,
        // Mapa dos itens selecionados no modo personalizado: Map<itemId, quantity>
        customSelected: new Map()
    };

    // Inicializa itens obrigatórios no pacote personalizado (ex: 1h de Espaço Completo)
    function initMandatoryCustomItems() {
        state.customSelected.clear();
        catalog.forEach((item) => {
            if (Number(item.is_mandatory) === 1) {
                const defaultQty = Math.max(1, Number(item.min_qty) || 4);
                // Inicia com 4h sugeridas ou mínimo 1h (usuário pode reduzir até 1h!)
                state.customSelected.set(Number(item.id), Math.max(1, Number(item.min_qty)));
            }
        });
    }

    initMandatoryCustomItems();

    // Formatador BRL
    const fmtBRL = (val) =>
        Number(val || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

    // Referências DOM
    const tabFixedBtn = document.getElementById('tabFixedBtn');
    const tabCustomBtn = document.getElementById('tabCustomBtn');
    const fixedPackagesView = document.getElementById('fixedPackagesView');
    const customBuilderView = document.getElementById('customBuilderView');
    const fixedExtraHoursField = document.getElementById('fixedExtraHoursField');

    const availableListEl = document.getElementById('availableItemsList');
    const selectedDropzoneEl = document.getElementById('selectedItemsDropzone');
    const dropZoneWrapperEl = document.getElementById('packageDropZoneWrapper');

    const adultsInput = document.getElementById('adultsCount');
    const childrenInput = document.getElementById('childrenCount');
    const totalGuestsDisplay = document.getElementById('totalGuestsDisplay');
    const capacityWarningBox = document.getElementById('capacityWarningBox');
    const partyDateInput = document.getElementById('partyDate');
    const partyStartTimeSelect = document.getElementById('partyStartTime');
    const fixedExtraHoursSelect = document.getElementById('fixedExtraHours');
    const dateAvailabilityHint = document.getElementById('dateAvailabilityHint');

    const summaryTitleDisplay = document.getElementById('summaryTitleDisplay');
    const summaryModeBadge = document.getElementById('summaryModeBadge');
    const summaryItemsList = document.getElementById('summaryItemsList');
    const summaryTotalDisplay = document.getElementById('summaryTotalDisplay');
    const summaryDepositDisplay = document.getElementById('summaryDepositDisplay');
    const summaryBalanceDisplay = document.getElementById('summaryBalanceDisplay');

    const customLiveTotal = document.getElementById('customLiveTotal');
    const customLiveDeposit = document.getElementById('customLiveDeposit');
    const customCapacityBadge = document.getElementById('customCapacityBadge');
    const availableCountBadge = document.getElementById('availableCountBadge');
    const selectedCountBadge = document.getElementById('selectedCountBadge');

    // =========================================================================
    // ALTERNÂNCIA ENTRE PACOTES FIXOS E PERSONALIZADO
    // =========================================================================
    function setMode(newMode) {
        state.mode = newMode;
        if (newMode === 'fixed') {
            fixedPackagesView.classList.remove('hidden');
            customBuilderView.classList.add('hidden');
            fixedExtraHoursField.classList.remove('hidden');

            tabFixedBtn.className = 'px-5 py-3 rounded-xl font-display font-bold text-sm transition bg-amber-400 text-arena-950 shadow';
            tabCustomBtn.className = 'px-5 py-3 rounded-xl font-display font-bold text-sm transition text-slate-300 hover:text-white flex items-center gap-2';
        } else {
            fixedPackagesView.classList.add('hidden');
            customBuilderView.classList.remove('hidden');
            fixedExtraHoursField.classList.add('hidden');

            tabCustomBtn.className = 'px-5 py-3 rounded-xl font-display font-bold text-sm transition bg-turf-500 text-arena-950 shadow flex items-center gap-2';
            tabFixedBtn.className = 'px-5 py-3 rounded-xl font-display font-bold text-sm transition text-slate-300 hover:text-white';
            renderCustomBuilder();
        }
        updateCheckoutSummary();
    }

    if (tabFixedBtn) tabFixedBtn.addEventListener('click', () => setMode('fixed'));
    if (tabCustomBtn) tabCustomBtn.addEventListener('click', () => setMode('custom'));

    const btnJumpCustom = document.getElementById('btnJumpCustom');
    if (btnJumpCustom) {
        btnJumpCustom.addEventListener('click', () => setMode('custom'));
    }
    const cardOpenCustomBtn = document.getElementById('cardOpenCustomBtn');
    if (cardOpenCustomBtn) {
        cardOpenCustomBtn.addEventListener('click', () => {
            setMode('custom');
            document.getElementById('configurador')?.scrollIntoView({ behavior: 'smooth' });
        });
    }

    // =========================================================================
    // SELETOR DE TARIFA POR DIA (SEXTA / SÁBADO / DOMINGO) NOS PACOTES FIXOS
    // =========================================================================
    function setTier(tier) {
        state.tier = tier;
        const tierLabels = {
            friday: 'Valor p/ Sexta-feira',
            saturday: 'Valor p/ Sábado',
            sunday: 'Valor p/ Domingo'
        };

        document.querySelectorAll('.tier-btn').forEach((btn) => {
            if (btn.dataset.tier === tier) {
                btn.className = 'tier-btn px-4 py-2 rounded-lg text-xs font-bold transition bg-turf-500 text-arena-950';
            } else {
                btn.className = 'tier-btn px-4 py-2 rounded-lg text-xs font-bold transition text-slate-300 hover:text-white';
            }
        });

        document.querySelectorAll('[data-tier-label]').forEach((el) => {
            el.textContent = tierLabels[tier] || 'Valor do Pacote';
        });

        document.querySelectorAll('.pkg-price-display').forEach((el) => {
            const val = Number(el.dataset[tier] || el.dataset.saturday || 0);
            el.textContent = fmtBRL(val);
            el.classList.remove('price-bump');
            void el.offsetWidth;
            el.classList.add('price-bump');
        });

        updateCheckoutSummary();
    }

    document.querySelectorAll('.tier-btn').forEach((btn) => {
        btn.addEventListener('click', () => setTier(btn.dataset.tier));
    });

    // Seleção de um pacote fixo
    function highlightSelectedPackageCard() {
        document.querySelectorAll('.package-card').forEach((card) => {
            const pid = Number(card.dataset.packageId);
            const btn = card.querySelector('.select-fixed-pkg-btn');
            if (pid === state.selectedPackageId) {
                card.classList.add('ring-2', 'ring-turf-400');
                if (btn) {
                    btn.innerHTML = '✓ Pacote Selecionado';
                }
            } else {
                card.classList.remove('ring-2', 'ring-turf-400');
                const pkgObj = packages.find((p) => Number(p.id) === pid);
                if (btn && pkgObj) {
                    btn.innerHTML = 'Escolher ' + pkgObj.name;
                }
            }
        });
    }

    document.querySelectorAll('.select-fixed-pkg-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            state.selectedPackageId = Number(btn.dataset.pkgId);
            state.mode = 'fixed';
            highlightSelectedPackageCard();
            updateCheckoutSummary();
            document.getElementById('checkoutFutfesta')?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    highlightSelectedPackageCard();

    // =========================================================================
    // CONFIGURADOR PERSONALIZADO (DRAG & DROP COM SORTABLEJS + CONTROLES)
    // =========================================================================
    function addCustomItemToBag(itemId) {
        const id = Number(itemId);
        const item = catalog.find((i) => Number(i.id) === id);
        if (!item) return;

        // Se o item pertence a um grupo exclusivo (ex: 'alimentacao'), remove outro do mesmo grupo
        if (item.exclusive_group) {
            catalog.forEach((other) => {
                if (other.exclusive_group === item.exclusive_group && Number(other.id) !== id) {
                    state.customSelected.delete(Number(other.id));
                }
            });
        }

        if (!state.customSelected.has(id)) {
            const totalGuests = state.adults + state.children;
            let initialQty = Math.max(1, Number(item.min_qty) || 1);
            if (item.unit_type === 'person') {
                initialQty = Math.max(1, totalGuests);
            } else if (item.unit_type === 'hour' && Number(item.is_mandatory) !== 1) {
                // Sugere acompanhar as horas de espaço selecionadas
                const spaceItem = catalog.find((c) => c.code === 'hora_festa');
                if (spaceItem && state.customSelected.has(Number(spaceItem.id))) {
                    initialQty = state.customSelected.get(Number(spaceItem.id));
                }
            }
            state.customSelected.set(id, initialQty);
        }

        renderCustomBuilder();
        updateCheckoutSummary();
    }

    function removeCustomItemFromBag(itemId) {
        const id = Number(itemId);
        const item = catalog.find((i) => Number(i.id) === id);
        if (!item || Number(item.is_mandatory) === 1) return; // Não remove o mínimo obrigatório de 1h de espaço
        state.customSelected.delete(id);
        renderCustomBuilder();
        updateCheckoutSummary();
    }

    function changeCustomItemQty(itemId, delta) {
        const id = Number(itemId);
        const item = catalog.find((i) => Number(i.id) === id);
        if (!item || !state.customSelected.has(id)) return;
        if (item.unit_type === 'person') return; // Calculado automaticamente pelos convidados

        const current = state.customSelected.get(id);
        const minQ = Math.max(1, Number(item.min_qty) || 1);
        const maxQ = Number(item.max_qty) || 50;
        const next = current + delta;

        if (next < minQ) {
            if (Number(item.is_mandatory) === 1) return;
            removeCustomItemFromBag(id);
            return;
        }
        if (next <= maxQ) {
            state.customSelected.set(id, next);
            renderCustomBuilder();
            updateCheckoutSummary();
        }
    }

    function renderCustomBuilder() {
        if (!availableListEl || !selectedDropzoneEl) return;

        const totalGuests = Math.max(1, state.adults + state.children);

        // Mantém itens 'person' sincronizados com o total de convidados
        catalog.forEach((item) => {
            const id = Number(item.id);
            if (item.unit_type === 'person' && state.customSelected.has(id)) {
                state.customSelected.set(id, totalGuests);
            }
        });

        const availableItems = catalog.filter((i) => !state.customSelected.has(Number(i.id)));
        const selectedItems = catalog.filter((i) => state.customSelected.has(Number(i.id)));

        if (availableCountBadge) {
            availableCountBadge.textContent = `${availableItems.length} disponíveis`;
        }
        if (selectedCountBadge) {
            selectedCountBadge.textContent = `${selectedItems.length} ${selectedItems.length === 1 ? 'item' : 'itens'}`;
        }

        // Renderiza Prateleira da Esquerda (Itens Disponíveis)
        if (availableItems.length === 0) {
            availableListEl.innerHTML = `
                <div class="sm:col-span-2 p-6 rounded-2xl border border-dashed border-slate-800 text-center text-xs text-slate-400">
                    🎉 Todos os itens disponíveis já foram adicionados ao seu pacote!
                </div>
            `;
        } else {
            availableListEl.innerHTML = availableItems.map((item) => {
                const priceText = item.unit_type === 'person'
                    ? `${fmtBRL(item.price)} / pessoa`
                    : `${fmtBRL(item.price)} / ${item.unit_label}`;

                return `
                    <div class="draggable-item p-4 rounded-2xl bg-arena-900 border border-slate-800 hover:border-amber-400/50 flex flex-col justify-between gap-3"
                         data-item-id="${item.id}">
                        <div class="space-y-1.5">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-display font-bold text-sm text-white leading-snug">${item.name}</span>
                                <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-800 text-amber-300 shrink-0">Arraste</span>
                            </div>
                            <p class="text-[11px] text-slate-400 leading-relaxed">${item.description || ''}</p>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-800/80">
                            <span class="font-display font-extrabold text-sm text-turf-400">${priceText}</span>
                            <button type="button" data-add-id="${item.id}"
                                    class="px-3 py-1.5 rounded-lg bg-turf-500/15 hover:bg-turf-500 text-turf-300 hover:text-arena-950 font-bold text-xs transition">
                                + Adicionar
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Renderiza Dropzone da Direita (Itens no Pacote)
        selectedDropzoneEl.innerHTML = selectedItems.map((item) => {
            const id = Number(item.id);
            const qty = state.customSelected.get(id) || 1;
            const subtotal = Number(item.price) * qty;
            const isMandatory = Number(item.is_mandatory) === 1;
            const isPerson = item.unit_type === 'person';
            const isFixedSingle = Number(item.min_qty) === 1 && Number(item.max_qty) === 1 && !isPerson;

            let controlsHtml = '';
            if (isPerson) {
                controlsHtml = `
                    <span class="text-[11px] text-slate-400 bg-arena-950 px-2.5 py-1 rounded-lg border border-slate-800">
                        ${qty} convidados × ${fmtBRL(item.price)}
                    </span>
                `;
            } else if (isFixedSingle) {
                controlsHtml = `
                    <span class="text-[11px] text-slate-400 bg-arena-950 px-2.5 py-1 rounded-lg border border-slate-800">
                        ${item.unit_label}
                    </span>
                `;
            } else {
                controlsHtml = `
                    <div class="inline-flex items-center gap-2 bg-arena-950 border border-slate-800 rounded-xl px-2 py-1">
                        <button type="button" data-qty-minus="${id}" class="w-6 h-6 rounded-lg bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs">-</button>
                        <span class="text-xs font-bold text-white min-w-[54px] text-center">${qty} ${item.unit_label}</span>
                        <button type="button" data-qty-plus="${id}" class="w-6 h-6 rounded-lg bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs">+</button>
                    </div>
                `;
            }

            return `
                <div class="draggable-item p-3.5 rounded-2xl bg-arena-950 border ${isMandatory ? 'border-turf-500/40' : 'border-slate-800'} space-y-2.5"
                     data-item-id="${id}">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="font-display font-bold text-sm text-white block">${item.name}</span>
                            ${isMandatory ? '<span class="text-[10px] text-turf-400 font-semibold">Item base obrigatório (mínimo 1h)</span>' : ''}
                        </div>
                        ${!isMandatory ? `
                            <button type="button" data-remove-id="${id}" title="Remover item"
                                    class="text-xs text-slate-500 hover:text-red-400 px-1.5 py-0.5">
                                ✕
                            </button>
                        ` : ''}
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        ${controlsHtml}
                        <span class="font-display font-extrabold text-sm text-amber-300">${fmtBRL(subtotal)}</span>
                    </div>
                </div>
            `;
        }).join('');

        // Eventos de clique nos botões (+ Adicionar, +, -, Remover)
        availableListEl.querySelectorAll('[data-add-id]').forEach((btn) => {
            btn.addEventListener('click', () => addCustomItemToBag(btn.dataset.addId));
        });
        selectedDropzoneEl.querySelectorAll('[data-remove-id]').forEach((btn) => {
            btn.addEventListener('click', () => removeCustomItemFromBag(btn.dataset.removeId));
        });
        selectedDropzoneEl.querySelectorAll('[data-qty-minus]').forEach((btn) => {
            btn.addEventListener('click', () => changeCustomItemQty(btn.dataset.qtyMinus, -1));
        });
        selectedDropzoneEl.querySelectorAll('[data-qty-plus]').forEach((btn) => {
            btn.addEventListener('click', () => changeCustomItemQty(btn.dataset.qtyPlus, 1));
        });
    }

    // Inicializa SortableJS nas duas listas para permitir arrastar de um lado para o outro!
    if (window.Sortable && availableListEl && selectedDropzoneEl) {
        Sortable.create(availableListEl, {
            group: { name: 'futfestaBuilder', pull: true, put: true },
            animation: 180,
            sort: false,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onStart: () => dropZoneWrapperEl?.classList.add('dropzone-active'),
            onEnd: () => dropZoneWrapperEl?.classList.remove('dropzone-active'),
            onAdd: (evt) => {
                const itemId = evt.item?.dataset?.itemId;
                if (itemId) {
                    removeCustomItemFromBag(itemId);
                }
            }
        });

        Sortable.create(selectedDropzoneEl, {
            group: { name: 'futfestaBuilder', pull: true, put: true },
            animation: 180,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onAdd: (evt) => {
                const itemId = evt.item?.dataset?.itemId;
                if (itemId) {
                    addCustomItemToBag(itemId);
                }
            }
        });
    }

    const resetCustomBtn = document.getElementById('resetCustomBuilderBtn');
    if (resetCustomBtn) {
        resetCustomBtn.addEventListener('click', () => {
            initMandatoryCustomItems();
            renderCustomBuilder();
            updateCheckoutSummary();
        });
    }

    // =========================================================================
    // CÁLCULO UNIFICADO DO RESUMO E VALIDAÇÃO DE CONVIDADOS / DATA
    // =========================================================================
    function updateCheckoutSummary() {
        state.adults = Math.max(0, parseInt(adultsInput?.value || '0', 10) || 0);
        state.children = Math.max(0, parseInt(childrenInput?.value || '0', 10) || 0);
        state.fixedExtraHours = Math.max(0, parseInt(fixedExtraHoursSelect?.value || '0', 10) || 0);

        const totalGuests = state.adults + state.children;
        if (totalGuestsDisplay) {
            totalGuestsDisplay.textContent = `${totalGuests} ${totalGuests === 1 ? 'pessoa' : 'pessoas'}`;
        }

        let total = 0;
        let hasInflatables = false;
        let hasDecoration = false;
        const lines = [];

        const themeWrapperEl = document.getElementById('themeFieldWrapper');
        const themeSelectEl = document.getElementById('themeNotes');

        if (state.mode === 'fixed') {
            const pkg = packages.find((p) => Number(p.id) === state.selectedPackageId) || packages[0];
            if (pkg) {
                hasInflatables = Number(pkg.has_inflatables) === 1;
                hasDecoration = ['ouro', 'prata', 'bronze'].includes(String(pkg.slug || '').toLowerCase()) ||
                    (Array.isArray(pkg.items) && pkg.items.some((txt) => /decora/i.test(txt)));
                const basePrice = Number(
                    state.tier === 'sunday'
                        ? pkg.price_sunday
                        : state.tier === 'saturday'
                        ? pkg.price_saturday
                        : pkg.price_friday
                );
                const tierName = state.tier === 'sunday' ? 'Domingo' : state.tier === 'saturday' ? 'Sábado' : 'Sexta/Dia Útil';

                total += basePrice;
                lines.push({
                    label: `${pkg.name} (${pkg.duration_hours}h — ${tierName})`,
                    value: basePrice
                });

                if (state.fixedExtraHours > 0) {
                    const extraCost = state.fixedExtraHours * Number(arenaCfg.extraHourPrice || 450);
                    total += extraCost;
                    lines.push({
                        label: `+${state.fixedExtraHours}h Hora Adicional`,
                        value: extraCost
                    });
                }

                const incFood = Number(pkg.included_food_guests || 0);
                if (incFood > 0 && totalGuests > incFood) {
                    const extraGuests = totalGuests - incFood;
                    const extraFoodCost = extraGuests * Number(arenaCfg.extraGuestFoodPrice || 65);
                    total += extraFoodCost;
                    lines.push({
                        label: `+${extraGuests} convidado(s) extra alimentação`,
                        value: extraFoodCost
                    });
                }

                if (summaryTitleDisplay) summaryTitleDisplay.textContent = pkg.name;
                if (summaryModeBadge) {
                    summaryModeBadge.textContent = 'Pacote Pronto';
                    summaryModeBadge.className = 'px-2.5 py-1 rounded-full bg-amber-400/15 text-amber-300 font-bold text-xs';
                }
            }
        } else {
            // Modo Personalizado
            catalog.forEach((item) => {
                const id = Number(item.id);
                if (!state.customSelected.has(id)) return;
                let qty = state.customSelected.get(id);
                if (item.unit_type === 'person') {
                    qty = Math.max(1, totalGuests);
                    state.customSelected.set(id, qty);
                }
                if (Number(item.triggers_inflatable_limit) === 1) {
                    hasInflatables = true;
                }
                if (item.code === 'decoracao_tematica') {
                    hasDecoration = true;
                }
                const sub = Number(item.price) * qty;
                total += sub;
                lines.push({
                    label: `${qty} ${item.unit_label} — ${item.name}`,
                    value: sub
                });
            });

            if (summaryTitleDisplay) summaryTitleDisplay.textContent = 'Pacote Personalizado';
            if (summaryModeBadge) {
                summaryModeBadge.textContent = 'Sob Medida';
                summaryModeBadge.className = 'px-2.5 py-1 rounded-full bg-turf-500/15 text-turf-300 font-bold text-xs';
            }
        }

        const deposit = total * (Number(arenaCfg.depositPercent || 30) / 100);
        const balance = Math.max(0, total - deposit);

        // Atualiza termômetros do Configurador Personalizado
        if (customLiveTotal) {
            customLiveTotal.textContent = fmtBRL(total);
            customLiveTotal.classList.remove('price-bump');
            void customLiveTotal.offsetWidth;
            customLiveTotal.classList.add('price-bump');
        }
        if (customLiveDeposit) customLiveDeposit.textContent = fmtBRL(deposit);

        const maxCap = hasInflatables
            ? Number(arenaCfg.maxGuestsInflatable || 60)
            : Number(arenaCfg.maxGuestsNoInflatable || 80);

        if (customCapacityBadge) {
            customCapacityBadge.textContent = hasInflatables
                ? `Até ${maxCap} pessoas (c/ brinquedos)`
                : `Até ${maxCap} pessoas`;
        }

        // Alerta de capacidade máxima recomendada
        if (capacityWarningBox) {
            if (totalGuests > maxCap) {
                capacityWarningBox.classList.remove('hidden');
                capacityWarningBox.innerHTML = `⚠️ <strong>Atenção:</strong> Para festas ${hasInflatables ? 'com brinquedos infláveis' : 'sem brinquedos infláveis'}, o limite padrão é de <strong>${maxCap} convidados</strong>. Acima disso, sua solicitação será avaliada sob consulta especial pelo proprietário no WhatsApp.`;
            } else {
                capacityWarningBox.classList.add('hidden');
            }
        }

        state.hasDecoration = hasDecoration;
        if (themeWrapperEl) {
            if (hasDecoration) {
                themeWrapperEl.classList.remove('hidden');
            } else {
                themeWrapperEl.classList.add('hidden');
            }
        }

        const chosenTheme = (hasDecoration && themeSelectEl) ? themeSelectEl.value : '';

        // Renderiza linhas do resumo lateral
        if (summaryItemsList) {
            const themeRowHtml = chosenTheme
                ? `<li class="flex items-center justify-between gap-3 py-1.5 border-b border-slate-800/70">
                       <span class="text-amber-300 font-semibold">🎨 Tema da Decoração</span>
                       <strong class="text-white shrink-0">${chosenTheme}</strong>
                   </li>`
                : '';
            summaryItemsList.innerHTML = lines.map((ln) => `
                <li class="flex items-start justify-between gap-3 py-1.5 border-b border-slate-800/70 last:border-0">
                    <span class="text-slate-300">${ln.label}</span>
                    <strong class="text-white shrink-0">${fmtBRL(ln.value)}</strong>
                </li>
            `).join('') + themeRowHtml;
        }

        if (summaryTotalDisplay) summaryTotalDisplay.textContent = fmtBRL(total);
        if (summaryDepositDisplay) summaryDepositDisplay.textContent = fmtBRL(deposit);
        if (summaryBalanceDisplay) summaryBalanceDisplay.textContent = fmtBRL(balance);
    }

    // Sincroniza data escolhida com a tabela Sexta / Sábado / Domingo e consulta disponibilidade real
    async function handlePartyDateChange() {
        const val = partyDateInput?.value;
        if (!val) return;

        const parts = val.split('-').map(Number);
        if (parts.length === 3) {
            const dt = new Date(parts[0], parts[1] - 1, parts[2]);
            const dow = dt.getDay(); // 0=Dom, 6=Sáb
            const mappedTier = dow === 0 ? 'sunday' : dow === 6 ? 'saturday' : 'friday';
            setTier(mappedTier);
        }

        // Consulta slots disponíveis considerando buffer de 1h antes/depois
        try {
            const resp = await fetch(`../api/disponibilidade.php?date=${encodeURIComponent(val)}&mode=futfesta`);
            const json = await resp.json();
            if (json.ok && Array.isArray(json.slots) && partyStartTimeSelect) {
                const freeSlots = json.slots.filter((s) => s.available);
                if (freeSlots.length > 0) {
                    const prevVal = partyStartTimeSelect.value;
                    partyStartTimeSelect.innerHTML = freeSlots.map((s) =>
                        `<option value="${s.start}">${s.start} (${s.reason})</option>`
                    ).join('');
                    if (freeSlots.some((s) => s.start === prevVal)) {
                        partyStartTimeSelect.value = prevVal;
                    }
                    if (dateAvailabilityHint) {
                        dateAvailabilityHint.textContent = `✅ ${json.day_name}: ${freeSlots.length} horários de início livres (já considerando 1h de preparo).`;
                        dateAvailabilityHint.className = 'text-xs text-turf-400';
                    }
                } else if (dateAvailabilityHint) {
                    dateAvailabilityHint.textContent = `⚠️ Esta data possui horários ocupados na grade padrão. Você ainda pode enviar consulta ao proprietário no WhatsApp.`;
                    dateAvailabilityHint.className = 'text-xs text-amber-300';
                }
            }
        } catch (_) {
            // Mantém horários padrão caso offline
        }
    }

    [adultsInput, childrenInput, fixedExtraHoursSelect, document.getElementById('themeNotes')].forEach((el) => {
        if (el) {
            el.addEventListener('input', () => {
                if (state.mode === 'custom') renderCustomBuilder();
                updateCheckoutSummary();
            });
            el.addEventListener('change', () => {
                if (state.mode === 'custom') renderCustomBuilder();
                updateCheckoutSummary();
            });
        }
    });

    if (partyDateInput) {
        partyDateInput.addEventListener('change', handlePartyDateChange);
        handlePartyDateChange();
    }

    // =========================================================================
    // ENVIO DO PEDIDO E REDIRECIONAMENTO FORMATADO PARA O WHATSAPP
    // =========================================================================
    const checkoutForm = document.getElementById('futfestaCheckoutForm');
    const errorBox = document.getElementById('checkoutErrorBox');
    const submitBtn = document.getElementById('submitWhatsappBtn');
    const waModal = document.getElementById('waSuccessModal');
    const modalProtocolBadge = document.getElementById('modalProtocolBadge');
    const modalDirectLink = document.getElementById('modalWhatsappDirectLink');
    const closeWaModalBtn = document.getElementById('closeWaModalBtn');

    if (closeWaModalBtn && waModal) {
        closeWaModalBtn.addEventListener('click', () => waModal.classList.add('hidden'));
    }

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (errorBox) errorBox.classList.add('hidden');

            const paymentRadio = document.querySelector('input[name="paymentMethod"]:checked');
            const payload = {
                booking_type: state.mode === 'fixed' ? 'futfesta_fixo' : 'futfesta_personalizado',
                package_id: state.mode === 'fixed' ? state.selectedPackageId : null,
                extra_hours: state.mode === 'fixed' ? state.fixedExtraHours : 0,
                adults_count: state.adults,
                children_count: state.children,
                event_date: partyDateInput?.value || '',
                start_time: partyStartTimeSelect?.value || '16:00',
                customer_name: document.getElementById('customerName')?.value.trim() || '',
                customer_phone: document.getElementById('customerPhone')?.value.trim() || '',
                theme_notes: state.hasDecoration ? (document.getElementById('themeNotes')?.value.trim() || '') : '',
                customer_notes: document.getElementById('customerNotes')?.value.trim() || '',
                payment_method: paymentRadio ? paymentRadio.value : 'pix',
                items: []
            };

            if (state.mode === 'custom') {
                state.customSelected.forEach((qty, id) => {
                    payload.items.push({ id, qty });
                });
            }

            const originalBtnHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Gerando protocolo e abrindo WhatsApp...</span>';

            try {
                const resp = await fetch('../api/salvar_orcamento.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const res = await resp.json();

                if (!resp.ok || !res.ok) {
                    throw new Error(res.error || 'Não foi possível concluir o pedido.');
                }

                if (modalProtocolBadge) modalProtocolBadge.textContent = `Protocolo #${res.protocol}`;
                if (modalDirectLink) modalDirectLink.href = res.whatsapp_url;
                if (waModal) waModal.classList.remove('hidden');

                window.open(res.whatsapp_url, '_blank', 'noopener');
            } catch (err) {
                if (errorBox) {
                    errorBox.textContent = err.message || 'Erro de conexão ao enviar pedido.';
                    errorBox.classList.remove('hidden');
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        });
    }

    // Renderização inicial
    renderCustomBuilder();
    updateCheckoutSummary();
})();

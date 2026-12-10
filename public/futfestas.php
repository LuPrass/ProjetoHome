<?php
// ============================================================================
// PÁGINA FUTFESTAS — Vitrine Instagram, Pacotes Fixos e Configurador Drag & Drop
// ============================================================================

$currentPage = 'futfestas';
$pageTitle = 'FutFestas — Pacotes e Monte sua Festa | HomeSports&Bar';

require_once __DIR__ . '/../includes/header.php';

$packages = getActivePackages();
$customItems = getActiveCustomItems();
$fotosBanco = getGalleryMedia();

// Fotos ilustrativas padrão caso o dono ainda não tenha cadastrado fotos no painel Admin
$fotosPadraoInstagram = [
    [
        'title'   => 'Futebol com Monitor em Quadra',
        'caption' => 'Torneio organizado com coletes, bola e recreação na grama sintética coberta!',
        'media_url' => 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?auto=format&fit=crop&w=800&q=80',
    ],
    [
        'title'   => 'Brinquedos Infláveis & Fliperama',
        'caption' => 'Cama elástica, inflável e fliperama em espaço seguro com 1 única entrada!',
        'media_url' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=800&q=80',
    ],
    [
        'title'   => 'Decoração Temática Esportiva',
        'caption' => 'Mesa decorada do time favorito integrada ao salão e quiosque.',
        'media_url' => 'https://images.unsplash.com/photo-1464349153735-7db50ed83c84?auto=format&fit=crop&w=800&q=80',
    ],
    [
        'title'   => 'Buffet Completo & Salsipão',
        'caption' => 'Salgadinhos, docinhos, bebidas e buffet de salsipão com garçons.',
        'media_url' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=800&q=80',
    ],
];

$listaFotos = !empty($fotosBanco) ? $fotosBanco : $fotosPadraoInstagram;

// Dados enviados para o JavaScript calcular os valores em tempo real
$dadosParaJS = [
    'arena' => [
        'extraHourPrice'        => (float) $arena['extra_hour_price'],
        'extraGuestFoodPrice'   => (float) $arena['extra_guest_food_price'],
        'depositPercent'        => (float) $arena['party_deposit_percent'],
        'maxGuestsInflatable'   => (int) $arena['capacity_party_inflatable'],
        'maxGuestsNoInflatable' => (int) $arena['capacity_party_no_inflatable'],
        'whatsapp'              => cleanWhatsAppNumber($arena['whatsapp']),
    ],
    'packages'    => $packages,
    'customItems' => $customItems,
];
?>

<!-- Biblioteca SortableJS para arrastar e soltar itens -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

<!-- 1. APRESENTAÇÃO: O QUE É A FUTFESTA -->
<section class="bg-turf-grid border-b border-slate-800 py-14">
    <div class="secao max-w-4xl text-center space-y-4">
        <span class="inline-block px-3 py-1 rounded-full bg-amber-400/15 text-amber-300 text-xs font-bold uppercase">
            🎉 Aniversários na HomeSports&amp;Bar
        </span>
        <h1 class="font-display font-black text-4xl sm:text-5xl text-white">
            O que é a nossa <span class="text-amber-400">FutFesta</span>?
        </h1>
        <p class="text-slate-300 text-base leading-relaxed">
            É a festa de aniversário realizada dentro da nossa estrutura completa: <strong>quadra de Futebol 7 coberta, salão, tendas, quiosque com churrasqueira e sinuca</strong>, com portão único controlado e pacotes que vão desde o espaço livre até o serviço completo com brinquedos infláveis, monitor e buffet!
        </p>
        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="#pacotes" class="btn-amarelo text-sm">Escolher Pacote Pronto</a>
            <a href="#configurador" id="btnJumpCustom" class="btn-cinza text-sm">Personalizar Meu Pacote</a>
        </div>
    </div>
</section>

<!-- 2. GALERIA DE IMAGENS (INSTAGRAM) -->
<section class="secao py-12 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <span class="text-xs font-bold uppercase text-pink-400">Instagram <?= e($arena['instagram_handle']) ?></span>
            <h2 class="font-display font-extrabold text-2xl text-white">Veja como funcionam as FutFestas</h2>
        </div>
        <a href="https://instagram.com/<?= e($igUser) ?>" target="_blank" class="btn-cinza text-xs py-2 px-4">
            Abrir Instagram Oficial ↗
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach (array_slice($listaFotos, 0, 4) as $foto): ?>
            <a href="<?= e($foto['instagram_permalink'] ?? ('https://instagram.com/' . $igUser)) ?>"
               target="_blank"
               class="card-escuro p-3 space-y-3 hover:border-amber-400/50 transition block">
                <img src="<?= e($foto['media_url']) ?>" alt="<?= e($foto['title']) ?>" class="w-full h-44 object-cover rounded-xl">
                <div>
                    <h3 class="font-bold text-sm text-white"><?= e($foto['title']) ?></h3>
                    <p class="text-xs text-slate-400 mt-1"><?= e($foto['caption'] ?? '') ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. ESCOLHA SEU PACOTE (FIXOS OU PERSONALIZADO DRAG & DROP) -->
<section id="pacotes" class="secao py-6 scroll-mt-24">
    <div class="card-escuro space-y-8">

        <!-- Topo com botões de alternar entre Pacotes Prontos e Personalizar -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800 pb-6">
            <div>
                <h2 class="font-display font-black text-2xl sm:text-3xl text-white">Escolha o seu Pacote</h2>
                <p class="text-xs text-slate-400 mt-1">Selecione um pacote fixo ou monte do zero arrastando os itens.</p>
            </div>

            <div id="configurador" class="inline-flex p-1.5 rounded-2xl bg-arena-950 border border-slate-800">
                <button type="button" id="tabFixedBtn" class="px-4 py-2.5 rounded-xl font-display font-bold text-sm bg-amber-400 text-arena-950">
                    📦 Pacotes Fixos
                </button>
                <button type="button" id="tabCustomBtn" class="px-4 py-2.5 rounded-xl font-display font-bold text-sm text-slate-300">
                    ✨ Personalize seu Pacote
                </button>
            </div>
        </div>

        <!-- ABA A: PACOTES FIXOS -->
        <div id="fixedPackagesView" class="space-y-6">

            <!-- Seletor de Dia (Sexta, Sábado ou Domingo) -->
            <div class="subcard flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <span class="text-xs text-slate-300">Selecione o dia da festa para atualizar os valores dos pacotes:</span>
                <div class="inline-flex gap-1 bg-arena-900 p-1 rounded-xl border border-slate-800">
                    <button type="button" data-tier="friday" class="tier-btn px-4 py-2 rounded-lg text-xs font-bold text-slate-300">Sexta</button>
                    <button type="button" data-tier="saturday" class="tier-btn px-4 py-2 rounded-lg text-xs font-bold bg-turf-500 text-arena-950">Sábado</button>
                    <button type="button" data-tier="sunday" class="tier-btn px-4 py-2 rounded-lg text-xs font-bold text-slate-300">Domingo</button>
                </div>
            </div>

            <!-- Lista de Pacotes Fixos vindos do MySQL -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($packages as $pkg): ?>
                    <div class="package-card subcard flex flex-col justify-between space-y-4" data-package-id="<?= (int) $pkg['id'] ?>">
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-xs">
                                <span class="px-2.5 py-1 rounded-full bg-amber-400/15 text-amber-300 font-bold"><?= e($pkg['badge_label']) ?></span>
                                <span class="text-slate-400"><?= (int) $pkg['duration_hours'] ?>h de festa</span>
                            </div>

                            <h3 class="font-display font-black text-2xl text-white"><?= e($pkg['name']) ?></h3>

                            <!-- Preço atualizado via JS conforme Sexta/Sábado/Domingo -->
                            <div class="p-3 rounded-xl bg-arena-900 border border-slate-800">
                                <span class="text-[11px] text-slate-400 block" data-tier-label>Valor p/ Sábado</span>
                                <strong class="font-display font-black text-3xl text-white pkg-price-display"
                                        data-friday="<?= (float) $pkg['price_friday'] ?>"
                                        data-saturday="<?= (float) $pkg['price_saturday'] ?>"
                                        data-sunday="<?= (float) $pkg['price_sunday'] ?>">
                                    <?= formatBRL($pkg['price_saturday']) ?>
                                </strong>
                            </div>

                            <ul class="space-y-1.5 text-xs text-slate-300">
                                <?php foreach ($pkg['items'] as $itemTexto): ?>
                                    <li>✓ <?= e($itemTexto) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <button type="button"
                                class="select-fixed-pkg-btn btn-amarelo w-full text-sm"
                                data-pkg-id="<?= (int) $pkg['id'] ?>">
                            Escolher <?= e($pkg['name']) ?>
                        </button>
                    </div>
                <?php endforeach; ?>

                <!-- Card de Atalho para o Personalizado -->
                <div class="subcard border-dashed border-2 border-turf-500/50 flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <span class="text-xs font-bold text-turf-400 uppercase">Sob Medida</span>
                        <h3 class="font-display font-black text-2xl text-white">Personalize o seu Pacote</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Arraste apenas os itens que você quer (a partir de 1h de espaço) e veja o valor somando automaticamente!
                        </p>
                    </div>
                    <button type="button" id="cardOpenCustomBtn" class="btn-verde w-full text-sm">
                        Montar Pacote Personalizado
                    </button>
                </div>
            </div>
        </div>

        <!-- ABA B: CONFIGURADOR PERSONALIZADO (ARRASTAR E SOLTAR) -->
        <div id="customBuilderView" class="hidden space-y-6">
            <div class="subcard flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <span>💡 <strong>Arraste os itens da esquerda para a direita</strong> (ou clique em <strong>+ Adicionar</strong>) para montar sua festa.</span>
                <button type="button" id="resetCustomBuilderBtn" class="text-slate-400 hover:text-white underline">Limpar opcionais</button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Coluna Esquerda: Itens Disponíveis -->
                <div class="lg:col-span-7 subcard space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="font-display font-bold text-base text-white">Itens Disponíveis</h3>
                        <span id="availableCountBadge" class="text-xs text-slate-400"></span>
                    </div>
                    <div id="availableItemsList" class="grid grid-cols-1 sm:grid-cols-2 gap-3 min-h-[140px]"></div>
                </div>

                <!-- Coluna Direita: Seu Pacote (Dropzone) -->
                <div id="packageDropZoneWrapper" class="lg:col-span-5 subcard border-2 border-dashed border-turf-500/50 space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="font-display font-bold text-base text-white">🛍️ Meu Pacote FutFesta</h3>
                        <span id="selectedCountBadge" class="text-xs font-bold text-turf-400">1 item</span>
                    </div>

                    <div id="selectedItemsDropzone" class="space-y-3 min-h-[160px] p-2 rounded-xl bg-arena-900/60"></div>

                    <div class="p-4 rounded-xl bg-arena-900 border border-slate-800 space-y-1 text-xs">
                        <div class="flex justify-between text-slate-400">
                            <span>Capacidade recomendada:</span>
                            <strong id="customCapacityBadge" class="text-turf-400">Até 80 pessoas</strong>
                        </div>
                        <div class="flex justify-between items-baseline pt-2 border-t border-slate-800">
                            <span class="text-sm text-white font-bold">Total Estimado:</span>
                            <strong id="customLiveTotal" class="font-display font-black text-2xl text-turf-400">R$ 400,00</strong>
                        </div>
                        <div class="flex justify-between text-amber-300">
                            <span>Sinal de <?= (int) $arena['party_deposit_percent'] ?>% p/ reserva:</span>
                            <strong id="customLiveDeposit">R$ 120,00</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- 4. FORMULÁRIO FINAL: DADOS, PAGAMENTO E ENVIO AO WHATSAPP -->
<section id="checkoutFutfesta" class="secao py-8 scroll-mt-24">
    <form id="futfestaCheckoutForm" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Campos do Cliente e Pagamento -->
        <div class="lg:col-span-7 card-escuro space-y-5">
            <h2 class="font-display font-extrabold text-2xl text-white border-b border-slate-800 pb-3">
                Dados do Evento e Forma de Pagamento
            </h2>

            <!-- Convidados -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div>
                    <label class="block text-slate-300 mb-1">Qtd. Adultos *</label>
                    <input type="number" id="adultsCount" min="1" max="150" value="25" required class="campo-input">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Qtd. Crianças *</label>
                    <input type="number" id="childrenCount" min="0" max="150" value="15" required class="campo-input">
                </div>
                <div class="subcard flex flex-col justify-center">
                    <span class="text-slate-400">Total Convidados</span>
                    <strong id="totalGuestsDisplay" class="text-lg text-white">40 pessoas</strong>
                </div>
            </div>
            <div id="capacityWarningBox" class="hidden p-3 rounded-xl bg-amber-500/15 border border-amber-500/40 text-xs text-amber-200"></div>

            <!-- Data e Horário -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div>
                    <label class="block text-slate-300 mb-1">Data Desejada *</label>
                    <input type="date" id="partyDate" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('next saturday')) ?>" required class="campo-input">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Horário de Início *</label>
                    <select id="partyStartTime" required class="campo-input">
                        <option value="10:00">10:00</option>
                        <option value="14:00">14:00</option>
                        <option value="16:00" selected>16:00</option>
                        <option value="18:00">18:00</option>
                        <option value="19:00">19:00</option>
                    </select>
                </div>
                <div id="fixedExtraHoursField">
                    <label class="block text-slate-300 mb-1">Hora Extra (+<?= formatBRL($arena['extra_hour_price']) ?>)</label>
                    <select id="fixedExtraHours" class="campo-input">
                        <option value="0">Sem hora extra</option>
                        <option value="1">+1 hora</option>
                        <option value="2">+2 horas</option>
                    </select>
                </div>
            </div>
            <p id="dateAvailabilityHint" class="text-xs text-slate-400"></p>

            <!-- Contato e Tema -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="block text-slate-300 mb-1">Seu Nome *</label>
                    <input type="text" id="customerName" placeholder="Nome completo" required class="campo-input">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Seu WhatsApp com DDD *</label>
                    <input type="tel" id="customerPhone" placeholder="(51) 99999-9999" required class="campo-input">
                </div>
                <div id="themeFieldWrapper">
                    <label class="block text-slate-300 mb-1">Tema da Decoração *</label>
                    <select id="themeNotes" class="campo-input">
                        <option value="Inter">🔴⚪ Inter</option>
                        <option value="Grêmio">🔵⚫⚪ Grêmio</option>
                        <option value="Champions League">🏆 Champions League</option>
                        <option value="Brasil">🇧🇷 Brasil</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Observações (Opcional)</label>
                    <input type="text" id="customerNotes" placeholder="Algum detalhe adicional?" class="campo-input">
                </div>
            </div>

            <!-- Forma de Pagamento -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-amber-400 uppercase">Forma de Pagamento</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                    <?php
                    $formasPagamento = [
                        'pix'      => '💠 PIX',
                        'credito'  => '💳 Crédito',
                        'debito'   => '🏧 Débito',
                        'dinheiro' => '💵 Dinheiro',
                    ];
                    foreach ($formasPagamento as $valor => $rotulo):
                    ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="paymentMethod" value="<?= $valor ?>" <?= $valor === 'pix' ? 'checked' : '' ?> class="peer sr-only">
                            <div class="subcard text-center font-bold peer-checked:border-turf-400 peer-checked:bg-turf-500/15">
                                <?= $rotulo ?>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Resumo Lateral e Botão WhatsApp -->
        <div class="lg:col-span-5 card-escuro space-y-4 lg:sticky lg:top-24">
            <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                <h3 id="summaryTitleDisplay" class="font-display font-black text-xl text-white">Resumo</h3>
                <span id="summaryModeBadge" class="text-xs font-bold px-2.5 py-1 rounded-full bg-amber-400/15 text-amber-300">Pacote</span>
            </div>

            <ul id="summaryItemsList" class="space-y-2 text-xs text-slate-300"></ul>

            <div class="subcard space-y-2">
                <div class="flex justify-between items-baseline">
                    <span class="text-sm font-bold text-white">Total Estimado:</span>
                    <strong id="summaryTotalDisplay" class="font-display font-black text-2xl text-white">R$ 0,00</strong>
                </div>
                <div class="flex justify-between text-xs text-turf-400">
                    <span>Reserva (<?= (int) $arena['party_deposit_percent'] ?>%):</span>
                    <strong id="summaryDepositDisplay">R$ 0,00</strong>
                </div>
                <div class="flex justify-between text-xs text-slate-400">
                    <span>Saldo até o evento:</span>
                    <span id="summaryBalanceDisplay">R$ 0,00</span>
                </div>
            </div>

            <label class="flex items-start gap-2 text-xs text-slate-400 cursor-pointer">
                <input type="checkbox" id="acceptPolicyCheck" required checked class="mt-0.5">
                <span>Concordo que o valor passa por revisão e com a política de cancelamento (30 dias: 100%, 15 dias: 50%, &lt;15 dias: sem devolução).</span>
            </label>

            <div id="checkoutErrorBox" class="hidden p-3 rounded-xl bg-red-500/15 text-xs text-red-300"></div>

            <button type="submit" id="submitWhatsappBtn" class="btn-verde w-full text-sm py-4">
                <i data-lucide="send" class="w-4 h-4"></i>
                <span>Confirmar pedido e enviar para o WhatsApp</span>
            </button>
        </div>

    </form>
</section>

<!-- MODAL DE REDIRECIONAMENTO WHATSAPP -->
<div id="waSuccessModal" class="hidden fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4">
    <div class="card-escuro max-w-md w-full text-center space-y-4">
        <span id="modalProtocolBadge" class="text-xs font-mono font-bold px-3 py-1 rounded-full bg-slate-800 text-amber-300">Protocolo</span>
        <h3 class="font-display font-extrabold text-2xl text-white">Pedido Formatado!</h3>
        <p class="text-xs text-slate-300">Clique abaixo caso o WhatsApp não tenha aberto automaticamente:</p>
        <a id="modalWhatsappDirectLink" href="#" target="_blank" class="btn-verde w-full text-sm">
            Abrir Mensagem no WhatsApp
        </a>
        <button type="button" id="closeWaModalBtn" class="text-xs text-slate-400 underline">Fechar</button>
    </div>
</div>

<script>
    window.FUTFESTA_DATA = <?= json_encode($dadosParaJS, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="assets/js/futfestas.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
// ============================================================================
// PÁGINA DE AGENDAMENTO — Quadra de Futebol 7 e Quiosque com Churrasqueira
// ============================================================================

$currentPage = 'agendamento';
$pageTitle = 'Agendar Quadra e Churrasqueira | HomeSports&Bar';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- 1. TOPO DA PÁGINA -->
<section class="bg-turf-grid border-b border-slate-800 py-12">
    <div class="secao flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="text-xs font-bold uppercase text-turf-400">⚽ Locação de Horários</span>
            <h1 class="font-display font-black text-3xl sm:text-4xl text-white">
                Agendar Quadra &amp; Churrasqueira
            </h1>
            <p class="text-sm text-slate-300">
                Escolha o dia, veja os horários disponíveis e informe se precisará do quiosque com churrasqueira após o jogo.
            </p>
        </div>

        <!-- Link opcional do WebArena caso configurado no Admin -->
        <?php if (!empty($arena['webarena_url'])): ?>
            <div class="card-escuro p-4 max-w-xs space-y-1">
                <strong class="text-xs text-white block">Usa o app WebArena?</strong>
                <a href="<?= e($arena['webarena_url']) ?>" target="_blank" class="text-xs text-sky-400 font-bold hover:underline">
                    Acessar agenda pelo WebArena ↗
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 2. GRADE DE HORÁRIOS + FORMULÁRIO -->
<section class="secao py-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <!-- COLUNA ESQUERDA: ESCOLHA DO ESPAÇO E HORÁRIO -->
    <div class="lg:col-span-7 space-y-6">

        <!-- Modalidade -->
        <div class="card-escuro space-y-3">
            <h2 class="font-display font-bold text-base text-white">1. O que você deseja reservar?</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <button type="button" data-booking-mode="quadra" class="mode-card p-4 rounded-2xl border-2 border-turf-500 bg-turf-500/10 text-left">
                    <strong class="text-sm text-white block">⚽ Só Quadra</strong>
                    <span class="text-xs text-slate-300">A partir de 1 hora</span>
                </button>
                <button type="button" data-booking-mode="quadra_quiosque" class="mode-card p-4 rounded-2xl border border-slate-800 bg-arena-950 text-left">
                    <strong class="text-sm text-white block">⚽🥩 Quadra + Churrasco</strong>
                    <span class="text-xs text-slate-400">Jogo + Quiosque 4h</span>
                </button>
                <button type="button" data-booking-mode="quiosque" class="mode-card p-4 rounded-2xl border border-slate-800 bg-arena-950 text-left">
                    <strong class="text-sm text-white block">🥩 Só Quiosque (4h)</strong>
                    <span class="text-xs text-slate-400">Até 40 pessoas</span>
                </button>
            </div>
        </div>

        <!-- Calendário e Slots -->
        <div class="card-escuro space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h2 class="font-display font-bold text-base text-white">2. Selecione o Dia e o Horário</h2>
                <input type="date" id="scheduleDateInput" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" class="campo-input sm:w-auto py-2">
            </div>

            <!-- Botões rápidos dos próximos 7 dias -->
            <div id="quickDaysStrip" class="grid grid-cols-4 sm:grid-cols-7 gap-2"></div>

            <div class="subcard flex justify-between items-center text-xs">
                <span id="dayHeaderLabel" class="font-bold text-white">Carregando...</span>
                <span class="text-turf-400 font-bold">Destaque Ouro = Horário Livre</span>
            </div>

            <!-- Lista de Horários -->
            <div id="slotsGridContainer" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
            <p id="dayNotesFooter" class="text-xs text-slate-400"></p>
        </div>

    </div>

    <!-- COLUNA DIREITA: CONFIRMAÇÃO E ENVIO WHATSAPP -->
    <div class="lg:col-span-5 card-escuro space-y-4 lg:sticky lg:top-24">
        <h2 class="font-display font-extrabold text-xl text-white border-b border-slate-800 pb-3">
            3. Confirmar Solicitação
        </h2>

        <form id="courtBookingForm" class="space-y-3 text-xs">
            <div class="subcard space-y-1.5">
                <div class="flex justify-between"><span class="text-slate-400">Espaço:</span> <strong id="summaryCourtMode" class="text-white">Só Quadra</strong></div>
                <div class="flex justify-between"><span class="text-slate-400">Data:</span> <strong id="summaryCourtDate" class="text-turf-400">--/--/----</strong></div>
                <div class="flex justify-between"><span class="text-slate-400">Início:</span> <strong id="summaryCourtTime" class="text-amber-300">Escolha ao lado</strong></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div id="durationFieldWrapper">
                    <label class="block text-slate-300 mb-1">Duração</label>
                    <select id="courtDuration" class="campo-input">
                        <option value="1">1 hora</option>
                        <option value="2">2 horas</option>
                        <option value="3">3 horas</option>
                        <option value="4">4 horas</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Qtd. Pessoas</label>
                    <input type="number" id="playersEstimate" min="2" max="120" value="14" class="campo-input">
                </div>
            </div>

            <label class="subcard flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" id="needsBbqCheckbox">
                <span class="font-bold text-white">🥩 Vou precisar de Churrasqueira / Quiosque</span>
            </label>

            <div>
                <label class="block text-slate-300 mb-1">Seu Nome / Time *</label>
                <input type="text" id="courtCustomerName" placeholder="Ex: Lucas — Amigos FC" required class="campo-input">
            </div>

            <div>
                <label class="block text-slate-300 mb-1">Seu WhatsApp com DDD *</label>
                <input type="tel" id="courtCustomerPhone" placeholder="(51) 99999-9999" required class="campo-input">
            </div>

            <div>
                <label class="block text-slate-300 mb-1">Observações (Opcional)</label>
                <input type="text" id="courtNotes" placeholder="Alguma observação?" class="campo-input">
            </div>

            <p class="text-[11px] text-slate-400">
                * Pagamento presencial no dia do jogo. Cancelamento sem custo até <?= (int) $arena['game_cancel_days'] ?> dias antes.
            </p>

            <div id="courtErrorBox" class="hidden p-3 rounded-xl bg-red-500/15 text-red-300"></div>

            <button type="submit" id="submitCourtBtn" class="btn-verde w-full text-sm py-3.5">
                <i data-lucide="send" class="w-4 h-4"></i>
                <span>Enviar Reserva no WhatsApp</span>
            </button>
        </form>
    </div>

</section>

<!-- MODAL WHATSAPP -->
<div id="courtWaModal" class="hidden fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4">
    <div class="card-escuro max-w-md w-full text-center space-y-4">
        <span id="courtProtocolBadge" class="text-xs font-mono font-bold px-3 py-1 rounded-full bg-slate-800 text-turf-300">Protocolo</span>
        <h3 class="font-display font-extrabold text-2xl text-white">Reserva Pronta!</h3>
        <a id="courtWaDirectLink" href="#" target="_blank" class="btn-verde w-full text-sm">Abrir no WhatsApp</a>
        <button type="button" id="closeCourtModalBtn" class="text-xs text-slate-400 underline">Fechar</button>
    </div>
</div>

<script src="assets/js/agendamento.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
// ============================================================================
// PÁGINA INICIAL (HOME) — Vitrine do Espaço, Diferenciais, Depoimentos e Regras
// ============================================================================

$currentPage = 'home';
$pageTitle = 'HomeSports&Bar — Futebol 7, Quiosque e FutFestas em Canoas';

require_once __DIR__ . '/../includes/header.php';

$depoimentos = getActiveTestimonials();

// Se existir foto real da quadra em public/assets/img/capa.jpg (ou .png/.webp), usa ela automaticamente
$imagemCapa = 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?auto=format&fit=crop&w=900&q=80';
foreach (['capa.jpg', 'capa.png', 'capa.webp'] as $arqCapa) {
    if (file_exists(__DIR__ . '/assets/img/' . $arqCapa)) {
        $imagemCapa = 'assets/img/' . $arqCapa;
        break;
    }
}

// Lista simples dos 4 diferenciais principais para exibir em loop limpo
$diferenciais = [
    [
        'icone' => 'shield-check',
        'titulo' => 'Entrada e Saída Única',
        'texto'  => 'Acesso único e controlado. Nas FutFestas o espaço fica exclusivo para seus convidados, dando segurança total aos pais.',
    ],
    [
        'icone' => 'umbrella',
        'titulo' => 'Quadra Coberta',
        'texto'  => 'Futebol 7 em grama sintética coberta: seu jogo ou festa acontece normalmente com sol ou chuva.',
    ],
    [
        'icone' => 'flame',
        'titulo' => 'Quiosque & Churrasqueira',
        'texto'  => 'Quiosque equipado para até ' . $arena['capacity_kiosk'] . ' pessoas e espaço integrado para até ' . $arena['capacity_total'] . ' pessoas.',
    ],
    [
        'icone' => 'car',
        'titulo' => 'Bar, Sinuca & Estacionamento',
        'texto'  => 'Estrutura integrada com bar completo, mesa de sinuca, som ambiente e estacionamento próprio.',
    ],
];
?>

<!-- 1. BANNER PRINCIPAL (HERO) -->
<section class="bg-turf-grid border-b border-slate-800 py-16">
    <div class="secao grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

        <div class="lg:col-span-7 space-y-5">
            <span class="inline-block px-3 py-1 rounded-full bg-turf-500/15 text-turf-400 text-xs font-bold uppercase">
                <?= e($arena['city']) ?> • Espaço Integrado e Coberto
            </span>

            <h1 class="font-display font-black text-4xl sm:text-5xl text-white leading-tight">
                Futebol 7, Churrasco e a melhor <span class="text-amber-400">FutFesta</span> de Canoas.
            </h1>

            <p class="text-slate-300 text-base leading-relaxed">
                Alugue nossa quadra com opção de churrasqueira para a resenha do seu time ou realize uma festa de aniversário inesquecível com pacotes completos e segurança de portão único.
            </p>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="futfestas.php" class="btn-amarelo">
                    <i data-lucide="party-popper" class="w-5 h-5"></i>
                    Ver Pacotes de FutFesta
                </a>
                <a href="agendamento.php" class="btn-cinza">
                    <i data-lucide="calendar" class="w-5 h-5 text-turf-400"></i>
                    Agendar Quadra / Churrasqueira
                </a>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="card-escuro space-y-3">
                <img src="<?= e($imagemCapa) ?>"
                     alt="Quadra HomeSports&Bar"
                     class="w-full h-64 object-cover rounded-2xl">
                <div class="grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="subcard">
                        <strong class="text-white text-base block"><?= (int) $arena['capacity_total'] ?></strong>
                        <span class="text-slate-400">Capacidade</span>
                    </div>
                    <div class="subcard">
                        <strong class="text-turf-400 text-base block">Coberta</strong>
                        <span class="text-slate-400">Grama Sintética</span>
                    </div>
                    <div class="subcard">
                        <strong class="text-amber-400 text-base block">1 Portão</strong>
                        <span class="text-slate-400">Controlado</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- 2. NOSSA ESTRUTURA E DIFERENCIAIS -->
<section id="espacos" class="secao py-16 space-y-8">
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-turf-400 text-xs font-bold uppercase">Diferenciais do Espaço</span>
        <h2 class="font-display font-extrabold text-3xl text-white">Tudo integrado no mesmo lugar</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ($diferenciais as $item): ?>
            <div class="card-escuro space-y-3">
                <div class="w-11 h-11 rounded-xl bg-turf-500/15 text-turf-400 flex items-center justify-center">
                    <i data-lucide="<?= e($item['icone']) ?>" class="w-5 h-5"></i>
                </div>
                <h3 class="font-display font-bold text-lg text-white"><?= e($item['titulo']) ?></h3>
                <p class="text-xs text-slate-400 leading-relaxed"><?= e($item['texto']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. CHAMADA PARA A ABA FUTFESTAS -->
<section class="secao py-4">
    <div class="card-escuro border-amber-400/40 bg-gradient-to-r from-amber-500/10 to-arena-900 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="text-xs font-bold uppercase text-amber-400">Aniversários na Quadra</span>
            <h2 class="font-display font-black text-2xl sm:text-3xl text-white">
                Conheça nossas FutFestas ou personalize seu próprio pacote!
            </h2>
            <p class="text-sm text-slate-300">
                Temos pacotes prontos (com opção de brinquedos infláveis, monitor e buffet de salsipão) e um configurador online onde você arrasta os itens e recebe o valor na hora.
            </p>
        </div>
        <a href="futfestas.php" class="btn-amarelo shrink-0">
            Acessar Aba FutFestas →
        </a>
    </div>
</section>

<!-- 4. DEPOIMENTOS DE CLIENTES -->
<?php if (!empty($depoimentos)): ?>
<section class="secao py-16 space-y-8">
    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-white">O que dizem nossos clientes</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <?php foreach ($depoimentos as $dep): ?>
            <div class="card-escuro flex flex-col justify-between space-y-4">
                <p class="text-sm text-slate-300 italic">"<?= e($dep['comment']) ?>"</p>
                <div class="pt-3 border-t border-slate-800">
                    <strong class="text-sm text-white block"><?= e($dep['author_name']) ?></strong>
                    <span class="text-xs text-turf-400"><?= e($dep['author_role']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- 5. REGRAS DE USO E POLÍTICA DE CANCELAMENTO -->
<section id="regras" class="secao py-8 grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Regras -->
    <div class="card-escuro space-y-4">
        <h2 class="font-display font-bold text-xl text-white">📋 Regras de Uso do Espaço</h2>
        <ul class="space-y-2 text-xs text-slate-300">
            <?php foreach ($arena['rules'] as $regra): ?>
                <li class="subcard flex items-center gap-2">
                    <span class="text-amber-400 font-bold">•</span>
                    <span><?= e($regra) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Cancelamento e Pagamento -->
    <div class="card-escuro space-y-4">
        <h2 class="font-display font-bold text-xl text-white">🔐 Reservas e Cancelamentos</h2>
        <div class="space-y-3 text-xs text-slate-300">
            <div class="subcard space-y-1">
                <strong class="text-turf-400 block">⚽ Jogos Avulsos (Pagamento no dia)</strong>
                <p><?= e($arena['cancellation_policy']['jogos'] ?? '') ?></p>
            </div>
            <div class="subcard space-y-1">
                <strong class="text-amber-400 block">🎉 FutFestas (Reserva com <?= (int) $arena['party_deposit_percent'] ?>% de sinal)</strong>
                <p>• <?= e($arena['cancellation_policy']['festas_30_dias'] ?? '') ?></p>
                <p>• <?= e($arena['cancellation_policy']['festas_15_dias'] ?? '') ?></p>
                <p>• <?= e($arena['cancellation_policy']['festas_menos_15'] ?? '') ?></p>
            </div>
            <div class="subcard space-y-1">
                <strong class="text-white block">📅 Mensalistas</strong>
                <p><?= e($arena['cancellation_policy']['mensalistas'] ?? '') ?></p>
            </div>
        </div>
    </div>

</section>

<!-- 6. MAPA DE LOCALIZAÇÃO -->
<section class="secao py-8">
    <div class="card-escuro grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-5 space-y-3">
            <span class="text-xs font-bold uppercase text-turf-400">Localização</span>
            <h2 class="font-display font-bold text-2xl text-white">Estamos em Canoas / RS</h2>
            <p class="text-xs text-slate-400"><?= e($arena['address']) ?></p>
            <a href="https://wa.me/<?= e($waClean) ?>" target="_blank" class="btn-verde text-xs">
                Tirar Dúvidas no WhatsApp
            </a>
        </div>
        <div class="lg:col-span-7">
            <iframe title="Mapa HomeSports&Bar"
                    src="https://www.google.com/maps?q=<?= urlencode((string) $arena['address']) ?>&amp;output=embed"
                    class="w-full h-64 rounded-2xl border-0"
                    loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

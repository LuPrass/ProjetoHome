<?php
$arena = $arena ?? getArenaData();
$horarios = getOperatingHours();
$waClean = cleanWhatsAppNumber($arena['whatsapp']);
$igUser = ltrim((string) $arena['instagram_handle'], '@');
?>
    </main>

    <!-- RODAPÉ -->
    <footer class="bg-arena-900 border-t border-slate-800 mt-16">
        <div class="secao py-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">

            <!-- Sobre -->
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <img src="assets/img/logo_home.jpg" alt="<?= e($arena['name']) ?>" class="w-12 h-12 rounded-full object-cover">
                    <h3 class="font-display font-extrabold text-lg text-white">
                        Home<span class="text-turf-400">Sports</span><span class="text-amber-400">&amp;Bar</span>
                    </h3>
                </div>
                <p class="text-slate-400 text-xs leading-relaxed">
                    Quadra de Futebol 7 coberta, bar, churrasqueira, quiosque e as melhores FutFestas de aniversário em <?= e($arena['city']) ?>.
                </p>
                <div class="flex flex-wrap gap-3 pt-1 text-xs font-bold">
                    <a href="https://wa.me/<?= e($waClean) ?>" target="_blank" class="text-turf-400 hover:underline">WhatsApp</a>
                    <span class="text-slate-700">•</span>
                    <a href="https://instagram.com/<?= e($igUser) ?>" target="_blank" class="text-amber-400 hover:underline"><?= e($arena['instagram_handle']) ?></a>
                    <span class="text-slate-700">•</span>
                    <a href="https://www.facebook.com/<?= e($igUser) ?>" target="_blank" class="text-sky-400 hover:underline">Facebook</a>
                </div>
            </div>

            <!-- Links -->
            <div class="space-y-2 text-xs text-slate-400">
                <h3 class="font-bold text-white uppercase">Navegação</h3>
                <p><a href="index.php" class="hover:text-white">Página Inicial &amp; Estrutura</a></p>
                <p><a href="futfestas.php" class="hover:text-amber-400">Pacotes de FutFestas</a></p>
                <p><a href="futfestas.php#configurador" class="hover:text-amber-400">Personalize sua Festa</a></p>
                <p><a href="agendamento.php" class="hover:text-turf-400">Agendar Quadra e Quiosque</a></p>
                <p><a href="../admin/login.php" class="hover:text-white">Painel do Proprietário</a></p>
            </div>

            <!-- Horários vindos do banco -->
            <div class="space-y-2 text-xs">
                <h3 class="font-bold text-white uppercase">Horários de Funcionamento</h3>
                <div class="subcard space-y-1.5">
                    <?php foreach ($horarios as $h): ?>
                        <div class="flex justify-between">
                            <span class="text-slate-300"><?= e($h['day_name']) ?></span>
                            <span class="text-turf-400 font-mono">
                                <?= e(substr($h['open_time'], 0, 5)) ?> às <?= e(substr($h['close_time'], 0, 5)) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
            &copy; <?= date('Y') ?> <?= e($arena['name']) ?> — <?= e($arena['address']) ?>
        </div>
    </footer>

    <!-- Botão Flutuante WhatsApp -->
    <a href="https://wa.me/<?= e($waClean) ?>" target="_blank" title="WhatsApp"
       class="fixed bottom-5 right-5 z-40 w-14 h-14 rounded-full bg-turf-500 hover:bg-turf-400 text-arena-950 shadow-xl flex items-center justify-center">
        <i data-lucide="message-circle" class="w-7 h-7"></i>
    </a>

    <script>
        if (window.lucide) lucide.createIcons();

        const btnMenu = document.getElementById('mobileMenuBtn');
        const menuMobile = document.getElementById('mobileMenuDrawer');
        if (btnMenu && menuMobile) {
            btnMenu.addEventListener('click', function () {
                menuMobile.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>

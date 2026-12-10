<?php
require_once __DIR__ . '/helpers.php';

$arena = getArenaData();
$currentPage = $currentPage ?? 'home';
$pageTitle = $pageTitle ?? ($arena['name'] . ' — Futebol 7 e FutFestas em Canoas');
$waClean = cleanWhatsAppNumber($arena['whatsapp']);
$igUser = ltrim((string) $arena['instagram_handle'], '@');
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>

    <!-- Fontes Google -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS + Ícones Lucide -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Outfit"', 'sans-serif']
                    },
                    colors: {
                        turf: { 300: '#6ee7b7', 400: '#34d399', 500: '#10b981', 600: '#059669' },
                        arena: { 800: '#1e293b', 900: '#0f172a', 950: '#070b14' }
                    }
                }
            }
        };
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-arena-950 text-slate-100 font-sans min-h-screen flex flex-col">

    <!-- MENU DE NAVEGAÇÃO -->
    <header class="sticky top-0 z-50 bg-arena-950/90 backdrop-blur border-b border-slate-800">
        <div class="secao h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="index.php" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-turf-500 text-arena-950 flex items-center justify-center font-black">
                    <i data-lucide="trophy" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="font-display font-extrabold text-xl text-white block leading-none">
                        Home<span class="text-turf-400">Sports</span><span class="text-amber-400">&amp;Bar</span>
                    </span>
                    <span class="text-[11px] text-slate-400"><?= e($arena['city']) ?></span>
                </div>
            </a>

            <!-- Links Desktop -->
            <nav class="hidden md:flex items-center gap-2 text-sm font-semibold">
                <a href="index.php" class="px-4 py-2 rounded-lg <?= $currentPage === 'home' ? 'bg-slate-800 text-white' : 'text-slate-300 hover:text-white' ?>">
                    O Espaço
                </a>
                <a href="futfestas.php" class="px-4 py-2 rounded-lg <?= $currentPage === 'futfestas' ? 'bg-amber-400 text-arena-950 font-bold' : 'text-amber-300 hover:bg-amber-500/10' ?>">
                    🎉 FutFestas
                </a>
                <a href="agendamento.php" class="px-4 py-2 rounded-lg <?= $currentPage === 'agendamento' ? 'bg-turf-500 text-arena-950 font-bold' : 'text-slate-300 hover:text-white' ?>">
                    ⚽ Quadra &amp; Churrasqueira
                </a>
                <a href="../admin/login.php" class="px-3 py-2 text-xs text-slate-400 hover:text-white">
                    Admin
                </a>
            </nav>

            <!-- Botão Menu Celular -->
            <button id="mobileMenuBtn" type="button" class="md:hidden p-2 rounded-lg bg-slate-800 text-white">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Menu Celular -->
        <div id="mobileMenuDrawer" class="hidden md:hidden bg-arena-900 border-t border-slate-800 p-4 space-y-2 text-sm font-semibold">
            <a href="index.php" class="block p-3 rounded-lg bg-slate-800/50">🏟️ O Espaço</a>
            <a href="futfestas.php" class="block p-3 rounded-lg bg-amber-500/15 text-amber-300">🎉 FutFestas (Pacotes)</a>
            <a href="agendamento.php" class="block p-3 rounded-lg bg-slate-800/50">⚽ Quadra &amp; Churrasqueira</a>
            <a href="../admin/login.php" class="block p-3 text-xs text-slate-400">🔒 Área do Proprietário</a>
        </div>
    </header>

    <main class="flex-1">

<?php
require_once __DIR__ . '/helpers.php';

$arena = getArenaData();
$currentPage = $currentPage ?? 'home';
$pageTitle = $pageTitle ?? ($arena['name'] . ' — Futebol 7 e FutFestas em Canoas');
$waClean = cleanWhatsAppNumber($arena['whatsapp']);
$igUser = ltrim((string) $arena['instagram_handle'], '@');

// Logo oficial da HomeSports&Bar
$arquivoLogo = 'assets/img/logo_home.jpg';
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/jpeg" href="<?= e($arquivoLogo) ?>">

    <!-- Fontes Google -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS configurado com a Paleta Oficial da Logo -->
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
                        arena: {
                            800: '#1F1F1F',
                            900: '#111111',
                            950: '#000000'
                        },
                        turf: {
                            300: '#FFF8DC',
                            400: '#FFDE00',
                            500: '#FFD200',
                            600: '#F5820D'
                        },
                        amber: {
                            200: '#FFF8DC',
                            300: '#FFDE00',
                            400: '#FFD200',
                            500: '#F5820D'
                        }
                    }
                }
            }
        };
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-arena-950 text-white font-sans min-h-screen flex flex-col">

    <!-- MENU DE NAVEGAÇÃO -->
    <header class="sticky top-0 z-50 bg-arena-950/95 backdrop-blur border-b border-[#FFDE00]/25">
        <div class="secao h-20 flex items-center justify-between">
            <!-- Logo Original Oficial -->
            <a href="index.php" class="flex items-center gap-3">
                <img src="<?= e($arquivoLogo) ?>" alt="<?= e($arena['name']) ?>" class="h-14 w-14 rounded-full object-cover drop-shadow">
                <div>
                    <span class="font-display font-extrabold text-xl text-white block leading-none">
                        Home<span class="text-[#FFDE00]">Sports</span><span class="text-[#F5820D]">&amp;Bar</span>
                    </span>
                    <span class="text-[11px] text-[#FFF8DC]/75">Av. Inconfidência, 740 • Canoas</span>
                </div>
            </a>

            <!-- Links Desktop -->
            <nav class="hidden md:flex items-center gap-2 text-sm font-semibold">
                <a href="index.php" class="px-4 py-2 rounded-lg <?= $currentPage === 'home' ? 'bg-arena-800 text-[#FFDE00] border border-[#FFDE00]/40' : 'text-slate-200 hover:text-[#FFDE00]' ?>">
                    O Espaço
                </a>
                <a href="futfestas.php" class="px-4 py-2 rounded-lg <?= $currentPage === 'futfestas' ? 'bg-[#FFDE00] text-black font-extrabold' : 'text-[#FFDE00] hover:bg-[#FFDE00]/10' ?>">
                    🎉 FutFestas
                </a>
                <a href="agendamento.php" class="px-4 py-2 rounded-lg <?= $currentPage === 'agendamento' ? 'bg-[#F5820D] text-black font-extrabold' : 'text-slate-200 hover:text-[#FFD200]' ?>">
                    ⚽ Quadra &amp; Churrasqueira
                </a>
                <a href="../admin/login.php" class="px-3 py-2 text-xs text-slate-400 hover:text-white">
                    Admin
                </a>
            </nav>

            <!-- Botão Menu Celular -->
            <button id="mobileMenuBtn" type="button" class="md:hidden p-2 rounded-lg bg-arena-800 text-[#FFDE00]">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Menu Celular -->
        <div id="mobileMenuDrawer" class="hidden md:hidden bg-arena-900 border-t border-neutral-800 p-4 space-y-2 text-sm font-semibold">
            <a href="index.php" class="block p-3 rounded-lg bg-arena-800 text-white">🏟️ O Espaço</a>
            <a href="futfestas.php" class="block p-3 rounded-lg bg-[#FFDE00]/15 text-[#FFDE00]">🎉 FutFestas (Pacotes)</a>
            <a href="agendamento.php" class="block p-3 rounded-lg bg-[#F5820D]/15 text-[#FFD200]">⚽ Quadra &amp; Churrasqueira</a>
            <a href="../admin/login.php" class="block p-3 text-xs text-slate-400">🔒 Área do Proprietário</a>
        </div>
    </header>

    <main class="flex-1">

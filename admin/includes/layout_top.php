<?php
require_once __DIR__ . '/auth.php';
requireAdminLogin();

$adminSection = $adminSection ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — HomeSports&amp;Bar</title>
    <link rel="icon" type="image/jpeg" href="../public/assets/img/logo_home.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], display: ['"Outfit"', 'sans-serif'] },
                    colors: {
                        arena: { 800: '#1F1F1F', 900: '#111111', 950: '#000000' },
                        turf: { 300: '#FFF8DC', 400: '#FFDE00', 500: '#FFD200', 600: '#F5820D' },
                        amber: { 200: '#FFF8DC', 300: '#FFDE00', 400: '#FFD200', 500: '#F5820D' }
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body class="bg-arena-950 text-white font-sans min-h-screen flex flex-col">

    <header class="bg-arena-900 border-b border-[#FFDE00]/25">
        <div class="secao h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="index.php" class="font-display font-extrabold text-lg text-white flex items-center gap-2">
                    <img src="../public/assets/img/logo_home.jpg" alt="Logo" class="w-9 h-9 rounded-full object-cover">
                    <span>Admin <span class="text-[#FFDE00]">HomeSports</span><span class="text-[#F5820D]">&amp;Bar</span></span>
                </a>
                <nav class="hidden md:flex gap-2 text-xs font-bold">
                    <a href="index.php" class="px-3 py-2 rounded-lg <?= $adminSection === 'dashboard' ? 'bg-[#FFDE00] text-black' : 'text-slate-300 hover:text-white' ?>">📋 Pedidos</a>
                    <a href="pacotes.php" class="px-3 py-2 rounded-lg <?= $adminSection === 'pacotes' ? 'bg-[#FFDE00] text-black' : 'text-slate-300 hover:text-white' ?>">💰 Preços e Contatos</a>
                    <a href="agenda.php" class="px-3 py-2 rounded-lg <?= $adminSection === 'agenda' ? 'bg-[#FFDE00] text-black' : 'text-slate-300 hover:text-white' ?>">📅 Bloqueios e Fotos</a>
                </nav>
            </div>

            <div class="flex items-center gap-3 text-xs font-bold">
                <a href="../public/index.php" target="_blank" class="text-[#FFDE00] hover:underline">Ver Site ↗</a>
                <a href="logout.php" class="text-red-400 hover:underline">Sair</a>
            </div>
        </div>
    </header>

    <main class="secao flex-1 w-full py-8">

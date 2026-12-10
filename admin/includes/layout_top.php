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
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], display: ['"Outfit"', 'sans-serif'] },
                    colors: {
                        turf: { 300: '#6ee7b7', 400: '#34d399', 500: '#10b981' },
                        arena: { 800: '#1e293b', 900: '#0f172a', 950: '#070b14' }
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body class="bg-arena-950 text-slate-100 font-sans min-h-screen flex flex-col">

    <header class="bg-arena-900 border-b border-slate-800">
        <div class="secao h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="index.php" class="font-display font-extrabold text-lg text-white">
                    Admin <span class="text-turf-400">HomeSports&amp;Bar</span>
                </a>
                <nav class="hidden md:flex gap-2 text-xs font-bold">
                    <a href="index.php" class="px-3 py-2 rounded-lg <?= $adminSection === 'dashboard' ? 'bg-slate-800 text-white' : 'text-slate-400' ?>">📋 Pedidos</a>
                    <a href="pacotes.php" class="px-3 py-2 rounded-lg <?= $adminSection === 'pacotes' ? 'bg-slate-800 text-white' : 'text-slate-400' ?>">💰 Preços e Contatos</a>
                    <a href="agenda.php" class="px-3 py-2 rounded-lg <?= $adminSection === 'agenda' ? 'bg-slate-800 text-white' : 'text-slate-400' ?>">📅 Bloqueios e Fotos</a>
                </nav>
            </div>

            <div class="flex items-center gap-3 text-xs font-bold">
                <a href="../public/index.php" target="_blank" class="text-slate-300 hover:text-white">Ver Site ↗</a>
                <a href="logout.php" class="text-red-400 hover:underline">Sair</a>
            </div>
        </div>
    </header>

    <main class="secao flex-1 w-full py-8">

<?php
// ============================================================================
// FUNÇÕES AUXILIARES DO SITE (Carregadas em todas as páginas)
// ============================================================================

require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protege textos contra HTML malicioso ao exibir na tela
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Formata número para moeda brasileira (Ex: R$ 1.550,00)
function formatBRL($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

// Deixa apenas números no telefone e adiciona o código 55 do Brasil se faltar
function cleanWhatsAppNumber($telefone)
{
    $apenasNumeros = preg_replace('/\D+/', '', (string) $telefone);

    if (strlen($apenasNumeros) >= 10 && strlen($apenasNumeros) <= 11) {
        $apenasNumeros = '55' . $apenasNumeros;
    }

    return $apenasNumeros;
}

// Busca as informações principais da HomeSports&Bar no banco
function getArenaData()
{
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM arenas WHERE id = ? LIMIT 1');
    $stmt->execute([DEFAULT_ARENA_ID]);
    $arena = $stmt->fetch();

    // Transforma os textos JSON de regras e cancelamento em arrays PHP comuns
    $arena['rules'] = json_decode($arena['rules_json'] ?? '[]', true) ?: [];
    $arena['cancellation_policy'] = json_decode($arena['cancellation_policy_json'] ?? '{}', true) ?: [];

    return $arena;
}

// Busca os horários de funcionamento da semana
function getOperatingHours()
{
    $pdo = getDB();
    $sql = 'SELECT * FROM operating_hours
            WHERE arena_id = ?
            ORDER BY CASE WHEN day_of_week = 0 THEN 7 ELSE day_of_week END ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([DEFAULT_ARENA_ID]);

    return $stmt->fetchAll();
}

// Busca os pacotes fixos ativos (Ouro, Prata, Bronze, Light, Mini)
function getActivePackages()
{
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM packages WHERE arena_id = ? AND is_active = 1 ORDER BY display_order ASC');
    $stmt->execute([DEFAULT_ARENA_ID]);
    $pacotes = $stmt->fetchAll();

    foreach ($pacotes as $i => $pacote) {
        $pacotes[$i]['items'] = json_decode($pacote['items_json'] ?? '[]', true) ?: [];
    }

    return $pacotes;
}

// Busca os itens avulsos do configurador "Personalize seu Pacote"
function getActiveCustomItems()
{
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM custom_items WHERE arena_id = ? AND is_active = 1 ORDER BY display_order ASC');
    $stmt->execute([DEFAULT_ARENA_ID]);

    return $stmt->fetchAll();
}

// Busca os depoimentos de clientes
function getActiveTestimonials()
{
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM testimonials WHERE arena_id = ? AND is_active = 1 ORDER BY id DESC');
    $stmt->execute([DEFAULT_ARENA_ID]);

    return $stmt->fetchAll();
}

// Busca as fotos da galeria / Instagram
function getGalleryMedia()
{
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM gallery_media WHERE arena_id = ? AND is_active = 1 ORDER BY id DESC');
    $stmt->execute([DEFAULT_ARENA_ID]);

    return $stmt->fetchAll();
}

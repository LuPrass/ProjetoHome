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

// Busca mídias cadastradas no banco + fotos/vídeos soltos na pasta public/assets/img/galeria/
function getGalleryMedia()
{
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM gallery_media WHERE arena_id = ? AND is_active = 1 ORDER BY id DESC');
    $stmt->execute([DEFAULT_ARENA_ID]);
    $midias = $stmt->fetchAll();

    // Também lê automaticamente qualquer foto ou vídeo colocado na pasta assets/img/galeria/ (exceto a logo)
    $pastaGaleria = __DIR__ . '/../public/assets/img/galeria';
    if (is_dir($pastaGaleria)) {
        $arquivos = scandir($pastaGaleria) ?: [];
        foreach ($arquivos as $arq) {
            if ($arq === '.' || $arq === '..' || $arq === '.gitkeep' || stripos($arq, 'logo') !== false) {
                continue;
            }
            $ext = strtolower(pathinfo($arq, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'mp4', 'webm'], true)) {
                $midias[] = [
                    'id'                  => 0,
                    'title'               => 'HomeSports&Bar',
                    'caption'             => '',
                    'media_type'          => in_array($ext, ['mp4', 'webm'], true) ? 'video' : 'image',
                    'media_url'           => 'assets/img/galeria/' . $arq,
                    'instagram_permalink' => null,
                ];
            }
        }
    }

    return $midias;
}

// Gera o HTML correto para exibir Post/Reel do Instagram, Vídeo/Post do Facebook, Vídeo MP4 ou Foto
function renderMediaHtml($midia, $prefixoLocal = '')
{
    $url = trim((string) ($midia['media_url'] ?? ''));
    $titulo = e($midia['title'] ?? 'HomeSports&Bar');

    // 1. Link de Post ou Reel do Instagram (ex: instagram.com/reel/CODIGO ou instagram.com/p/CODIGO)
    if (preg_match('~instagram\.com/(p|reel|reels|tv)/([A-Za-z0-9_-]+)~i', $url, $m)) {
        $tipoIg = strtolower($m[1]) === 'p' ? 'p' : 'reel';
        $codigo = $m[2];
        $embedUrl = "https://www.instagram.com/{$tipoIg}/{$codigo}/embed";
        return '<iframe src="' . e($embedUrl) . '" class="w-full h-[420px] rounded-xl border-0 bg-white" loading="lazy" allowfullscreen></iframe>';
    }

    // 2. Link de Vídeo do Facebook (facebook.com/.../videos/... ou fb.watch/...)
    if (stripos($url, 'fb.watch') !== false || (stripos($url, 'facebook.com') !== false && preg_match('~/(videos|reel|watch)~i', $url))) {
        $embedFbVideo = 'https://www.facebook.com/plugins/video.php?href=' . rawurlencode($url) . '&show_text=false';
        return '<iframe src="' . e($embedFbVideo) . '" class="w-full h-64 rounded-xl border-0 bg-black" loading="lazy" allowfullscreen></iframe>';
    }

    // 3. Link de Post/Foto do Facebook
    if (stripos($url, 'facebook.com') !== false) {
        $embedFbPost = 'https://www.facebook.com/plugins/post.php?href=' . rawurlencode($url) . '&show_text=true';
        return '<iframe src="' . e($embedFbPost) . '" class="w-full h-80 rounded-xl border-0 bg-white" loading="lazy"></iframe>';
    }

    // Ajusta caminho caso seja arquivo local (uploads/... ou assets/...) visto de dentro do /admin
    $srcFinal = $url;
    if (!preg_match('~^https?://~i', $url) && $prefixoLocal !== '') {
        $srcFinal = $prefixoLocal . $url;
    }

    // 4. Arquivo de Vídeo Local ou Direto (.mp4 / .webm)
    $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
    if (($midia['media_type'] ?? '') === 'video' || in_array($ext, ['mp4', 'webm', 'ogg'], true)) {
        return '<video src="' . e($srcFinal) . '" controls playsinline preload="metadata" class="w-full h-56 object-cover rounded-xl bg-black"></video>';
    }

    // 5. Foto padrão (.jpg, .png, .webp)
    return '<img src="' . e($srcFinal) . '" alt="' . $titulo . '" class="w-full h-56 object-cover rounded-xl">';
}

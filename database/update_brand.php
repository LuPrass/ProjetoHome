<?php
// ============================================================================
// ATUALIZA OS DADOS REAIS DO CLIENTE NO BANCO ATIVO (SEM APAGAR PEDIDOS)
// ============================================================================

require_once __DIR__ . '/../config/database.php';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 2,
    ]);

    // 1. Atualiza WhatsApp, Instagram oficial e Endereço completo em Canoas
    $stmtArena = $pdo->prepare(
        'UPDATE arenas
         SET whatsapp = ?, instagram_handle = ?, address = ?
         WHERE id = ?'
    );
    $stmtArena->execute([
        '5551983310317',
        '@homesportsebar',
        'Av. Inconfidência, 740 - Centro, Canoas - RS',
        DEFAULT_ARENA_ID,
    ]);

    // 2. Atualiza a descrição da Decoração Temática com os 4 temas oficiais
    $stmtDeco = $pdo->prepare(
        'UPDATE custom_items
         SET description = ?
         WHERE arena_id = ? AND code = ?'
    );
    $stmtDeco->execute([
        'Mesa decorada com um dos 4 temas disponíveis: Inter, Grêmio, Champions League ou Brasil.',
        DEFAULT_ARENA_ID,
        'decoracao_tematica',
    ]);

    echo "Dados oficiais da HomeSports&Bar atualizados no MySQL com sucesso!\n";
} catch (PDOException $e) {
    fwrite(STDERR, "Erro MySQL: " . $e->getMessage() . "\n");
    exit(1);
}

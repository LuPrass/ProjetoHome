<?php
// ============================================================================
// INSTALADOR DO BANCO DE DADOS VIA TERMINAL
// Comando: C:\xampp\php\php.exe database/install.php
// ============================================================================

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE                => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
    ]);

    $sql = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($sql);

    echo "Banco '" . DB_NAME . "' instalado com sucesso!\n";
    echo "Login Admin: admin@homesportebar.com | Senha: admin123\n";
} catch (PDOException $erro) {
    echo "Erro ao conectar no MySQL: " . $erro->getMessage() . "\n";
    exit(1);
}

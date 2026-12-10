<?php
// ============================================================================
// CONFIGURAÇÃO DO BANCO DE DADOS (MySQL / XAMPP)
// ============================================================================

date_default_timezone_set('America/Sao_Paulo');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'homesportsbar_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DEFAULT_ARENA_ID', 1);

// Função simples que retorna a conexão PDO com o MySQL
function getDB()
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    return $pdo;
}

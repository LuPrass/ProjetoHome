<?php
// ============================================================================
// CONTROLE DE SESSÃO DO PAINEL ADMINISTRATIVO
// ============================================================================

require_once __DIR__ . '/../../includes/helpers.php';

function isAdminLoggedIn()
{
    return !empty($_SESSION['admin_id']);
}

function requireAdminLogin()
{
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

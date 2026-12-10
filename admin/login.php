<?php
// ============================================================================
// LOGIN DO PROPRIETÁRIO (/admin/login.php)
// ============================================================================

require_once __DIR__ . '/includes/auth.php';

if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['password'] ?? '';

    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['password_hash'])) {
        $_SESSION['admin_id'] = (int) $usuario['id'];
        $_SESSION['admin_arena_id'] = (int) $usuario['arena_id'];
        $_SESSION['admin_name'] = $usuario['name'];

        header('Location: index.php');
        exit;
    }

    $erro = 'E-mail ou senha incorretos.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — HomeSports&amp;Bar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="card-escuro max-w-md w-full space-y-5">
        <div class="text-center">
            <h1 class="font-extrabold text-2xl text-white">Painel do Proprietário</h1>
            <p class="text-xs text-slate-400 mt-1">HomeSports&amp;Bar</p>
        </div>

        <?php if ($erro !== ''): ?>
            <div class="p-3 rounded-xl bg-red-500/15 text-xs text-red-300 text-center"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4 text-xs">
            <div>
                <label class="block text-slate-300 mb-1">E-mail</label>
                <input type="email" name="email" value="admin@homesportebar.com" required class="campo-input">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Senha</label>
                <input type="password" name="password" required class="campo-input">
            </div>
            <button type="submit" class="btn-verde w-full text-sm">Entrar</button>
        </form>

        <div class="text-center">
            <a href="../public/index.php" class="text-xs text-slate-400 hover:text-white">← Voltar ao site</a>
        </div>
    </div>
</body>
</html>

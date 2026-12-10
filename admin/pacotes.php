<?php
// ============================================================================
// PAINEL ADMIN: EDIÇÃO DE PREÇOS, PACOTES, ITENS AVULSOS E CONTATOS
// ============================================================================

$adminSection = 'pacotes';
require_once __DIR__ . '/includes/layout_top.php';

$pdo = getDB();
$arenaId = (int) $_SESSION['admin_arena_id'];
$aviso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['action'] ?? '';

    // 1. Salvar contatos, endereço e taxas gerais
    if ($acao === 'update_arena') {
        $sql = 'UPDATE arenas SET whatsapp = ?, instagram_handle = ?, address = ?, webarena_url = ?,
                extra_hour_price = ?, extra_guest_food_price = ?, party_deposit_percent = ?
                WHERE id = ?';
        $pdo->prepare($sql)->execute([
            trim($_POST['whatsapp'] ?? ''),
            trim($_POST['instagram_handle'] ?? ''),
            trim($_POST['address'] ?? 'Canoas, Rio Grande do Sul'),
            trim($_POST['webarena_url'] ?? '') ?: null,
            (float) ($_POST['extra_hour_price'] ?? 450),
            (float) ($_POST['extra_guest_food_price'] ?? 65),
            (float) ($_POST['party_deposit_percent'] ?? 30),
            $arenaId,
        ]);
        $aviso = 'Contatos, endereço e taxas atualizados!';
    }

    // 2. Salvar preços de um pacote fixo
    elseif ($acao === 'update_package') {
        $sql = 'UPDATE packages SET name = ?, duration_hours = ?, price_friday = ?,
                price_saturday = ?, price_sunday = ?, is_active = ?
                WHERE id = ? AND arena_id = ?';
        $pdo->prepare($sql)->execute([
            trim($_POST['name'] ?? ''),
            max(1, (int) ($_POST['duration_hours'] ?? 4)),
            (float) ($_POST['price_friday'] ?? 0),
            (float) ($_POST['price_saturday'] ?? 0),
            (float) ($_POST['price_sunday'] ?? 0),
            isset($_POST['is_active']) ? 1 : 0,
            (int) ($_POST['package_id'] ?? 0),
            $arenaId,
        ]);
        $aviso = 'Pacote atualizado!';
    }

    // 3. Salvar preço de um item avulso do configurador
    elseif ($acao === 'update_custom_item') {
        $sql = 'UPDATE custom_items SET name = ?, price = ?, is_active = ? WHERE id = ? AND arena_id = ?';
        $pdo->prepare($sql)->execute([
            trim($_POST['name'] ?? ''),
            (float) ($_POST['price'] ?? 0),
            isset($_POST['is_active']) ? 1 : 0,
            (int) ($_POST['item_id'] ?? 0),
            $arenaId,
        ]);
        $aviso = 'Item personalizado atualizado!';
    }
}

$arena = getArenaData();

$stmt = $pdo->prepare('SELECT * FROM packages WHERE arena_id = ? ORDER BY display_order ASC');
$stmt->execute([$arenaId]);
$pacotes = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM custom_items WHERE arena_id = ? ORDER BY display_order ASC');
$stmt->execute([$arenaId]);
$itens = $stmt->fetchAll();
?>

<div class="space-y-8 text-xs">
    <h1 class="font-display font-extrabold text-2xl text-white">Preços, Pacotes e Contatos</h1>

    <?php if ($aviso !== ''): ?>
        <div class="p-3 rounded-xl bg-turf-500/15 text-turf-300 font-bold">✅ <?= e($aviso) ?></div>
    <?php endif; ?>

    <!-- 1. DADOS GERAIS -->
    <form method="POST" class="card-escuro space-y-4">
        <input type="hidden" name="action" value="update_arena">
        <h2 class="font-display font-bold text-lg text-white">1. Contatos, WebArena e Taxas</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-slate-400 mb-1">WhatsApp (com 55 + DDD)</label>
                <input type="text" name="whatsapp" value="<?= e($arena['whatsapp']) ?>" class="campo-input">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Instagram</label>
                <input type="text" name="instagram_handle" value="<?= e($arena['instagram_handle']) ?>" class="campo-input">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Link WebArena (Opcional)</label>
                <input type="url" name="webarena_url" value="<?= e($arena['webarena_url'] ?? '') ?>" class="campo-input">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-slate-400 mb-1">Endereço Completo em Canoas (atualiza o Google Maps automaticamente)</label>
                <input type="text" name="address" value="<?= e($arena['address'] ?? '') ?>" placeholder="Ex: Rua Exemplo, 123 - Bairro, Canoas - RS" class="campo-input">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Hora Extra Festa (R$)</label>
                <input type="number" step="0.01" name="extra_hour_price" value="<?= e($arena['extra_hour_price']) ?>" class="campo-input">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Convidado Extra Ouro (R$)</label>
                <input type="number" step="0.01" name="extra_guest_food_price" value="<?= e($arena['extra_guest_food_price']) ?>" class="campo-input">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Sinal Reserva (%)</label>
                <input type="number" name="party_deposit_percent" value="<?= e($arena['party_deposit_percent']) ?>" class="campo-input">
            </div>
        </div>
        <button type="submit" class="btn-verde text-xs py-2.5">Salvar Configurações</button>
    </form>

    <!-- 2. PACOTES FIXOS -->
    <div class="card-escuro space-y-3">
        <h2 class="font-display font-bold text-lg text-white">2. Pacotes Fixos de FutFesta</h2>
        <?php foreach ($pacotes as $p): ?>
            <form method="POST" class="subcard grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
                <input type="hidden" name="action" value="update_package">
                <input type="hidden" name="package_id" value="<?= (int) $p['id'] ?>">

                <div>
                    <label class="block text-slate-400 mb-1">Pacote</label>
                    <input type="text" name="name" value="<?= e($p['name']) ?>" class="campo-input py-2">
                </div>
                <div>
                    <label class="block text-slate-400 mb-1">Horas</label>
                    <input type="number" name="duration_hours" value="<?= (int) $p['duration_hours'] ?>" class="campo-input py-2">
                </div>
                <div>
                    <label class="block text-slate-400 mb-1">Sexta (R$)</label>
                    <input type="number" step="0.01" name="price_friday" value="<?= e($p['price_friday']) ?>" class="campo-input py-2">
                </div>
                <div>
                    <label class="block text-slate-400 mb-1">Sábado (R$)</label>
                    <input type="number" step="0.01" name="price_saturday" value="<?= e($p['price_saturday']) ?>" class="campo-input py-2">
                </div>
                <div>
                    <label class="block text-slate-400 mb-1">Domingo (R$)</label>
                    <input type="number" step="0.01" name="price_sunday" value="<?= e($p['price_sunday']) ?>" class="campo-input py-2">
                </div>
                <div class="flex items-center justify-between gap-2">
                    <label class="flex items-center gap-1">
                        <input type="checkbox" name="is_active" <?= $p['is_active'] ? 'checked' : '' ?>> Ativo
                    </label>
                    <button type="submit" class="btn-amarelo py-2 px-3 text-xs">Salvar</button>
                </div>
            </form>
        <?php endforeach; ?>
    </div>

    <!-- 3. ITENS DO CONFIGURADOR -->
    <div class="card-escuro space-y-3">
        <h2 class="font-display font-bold text-lg text-white">3. Itens Avulsos (Personalize seu Pacote)</h2>
        <?php foreach ($itens as $it): ?>
            <form method="POST" class="subcard grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                <input type="hidden" name="action" value="update_custom_item">
                <input type="hidden" name="item_id" value="<?= (int) $it['id'] ?>">

                <div class="sm:col-span-2">
                    <label class="block text-slate-400 mb-1">Item (<?= e($it['unit_label']) ?>)</label>
                    <input type="text" name="name" value="<?= e($it['name']) ?>" class="campo-input py-2">
                </div>
                <div>
                    <label class="block text-slate-400 mb-1">Preço (R$)</label>
                    <input type="number" step="0.01" name="price" value="<?= e($it['price']) ?>" class="campo-input py-2">
                </div>
                <div class="flex items-center justify-between gap-2">
                    <?php if ($it['is_mandatory']): ?>
                        <input type="hidden" name="is_active" value="1">
                        <span class="text-turf-400 font-bold">Obrigatório</span>
                    <?php else: ?>
                        <label class="flex items-center gap-1">
                            <input type="checkbox" name="is_active" <?= $it['is_active'] ? 'checked' : '' ?>> Ativo
                        </label>
                    <?php endif; ?>
                    <button type="submit" class="btn-verde py-2 px-3 text-xs">Salvar</button>
                </div>
            </form>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

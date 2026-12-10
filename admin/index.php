<?php
// ============================================================================
// PAINEL ADMIN: LISTA DE ORÇAMENTOS DE FUTFESTAS E RESERVAS DE QUADRA
// ============================================================================

$adminSection = 'dashboard';
require_once __DIR__ . '/includes/layout_top.php';

$pdo = getDB();
$arenaId = (int) $_SESSION['admin_arena_id'];
$aviso = '';

// Se o proprietário alterou o status de um pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_booking') {
    $idPedido = (int) ($_POST['booking_id'] ?? 0);
    $novoStatus = $_POST['status'] ?? 'pendente_revisao';
    $anotacao = trim($_POST['admin_notes'] ?? '') ?: null;

    $stmt = $pdo->prepare('UPDATE bookings SET status = ?, admin_notes = ? WHERE id = ? AND arena_id = ?');
    $stmt->execute([$novoStatus, $anotacao, $idPedido, $arenaId]);
    $aviso = 'Pedido atualizado com sucesso!';
}

// Busca todos os pedidos mais recentes
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE arena_id = ? ORDER BY created_at DESC LIMIT 100');
$stmt->execute([$arenaId]);
$pedidos = $stmt->fetchAll();

$nomesStatus = [
    'pendente_revisao' => 'Pendente de Revisão',
    'aguardando_sinal' => 'Aguardando Sinal (30%)',
    'confirmado'       => 'Confirmado (Bloqueia Agenda)',
    'concluido'        => 'Concluído',
    'cancelado'        => 'Cancelado',
];
?>

<div class="space-y-6">
    <div>
        <h1 class="font-display font-extrabold text-2xl text-white">Orçamentos e Reservas Recebidas</h1>
        <p class="text-xs text-slate-400">Marque como <strong>Confirmado</strong> para bloquear o horário automaticamente no calendário do site.</p>
    </div>

    <?php if ($aviso !== ''): ?>
        <div class="p-3 rounded-xl bg-turf-500/15 text-xs text-turf-300 font-bold">✅ <?= e($aviso) ?></div>
    <?php endif; ?>

    <?php if (empty($pedidos)): ?>
        <div class="card-escuro text-center py-10 text-sm text-slate-400">
            Nenhum orçamento ou reserva registrado até o momento.
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($pedidos as $ped): ?>
                <?php
                    $itens = json_decode($ped['items_snapshot_json'] ?? '[]', true) ?: [];
                    $waCliente = cleanWhatsAppNumber($ped['customer_phone']);
                    $dataBr = date('d/m/Y', strtotime($ped['event_date']));
                ?>
                <div class="card-escuro space-y-4 text-xs">
                    <!-- Cabeçalho do Pedido -->
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-800 pb-3">
                        <div class="flex items-center gap-3">
                            <strong class="font-mono text-amber-300">#<?= e($ped['protocol']) ?></strong>
                            <span class="px-2.5 py-1 rounded-full bg-slate-800 text-white font-bold">
                                <?= e($nomesStatus[$ped['status']] ?? $ped['status']) ?>
                            </span>
                        </div>
                        <a href="https://wa.me/<?= e($waCliente) ?>" target="_blank" class="text-turf-400 font-bold hover:underline">
                            Chamar Cliente no WhatsApp ↗
                        </a>
                    </div>

                    <!-- Informações em 3 colunas simples -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                        <div class="space-y-1">
                            <p><strong>Cliente:</strong> <?= e($ped['customer_name']) ?> (<?= e($ped['customer_phone']) ?>)</p>
                            <p><strong>Data:</strong> <?= $dataBr ?> — <?= e(substr($ped['start_time'], 0, 5)) ?> às <?= e(substr($ped['end_time'], 0, 5)) ?></p>
                            <p><strong>Convidados:</strong> <?= (int) $ped['total_guests'] ?> pessoas</p>
                            <?php if (!empty($ped['theme_notes'])): ?>
                                <p><strong>Tema:</strong> <?= e($ped['theme_notes']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="subcard space-y-1">
                            <strong class="text-white block">Itens do Pedido:</strong>
                            <?php foreach ($itens as $it): ?>
                                <div class="flex justify-between">
                                    <span>• <?= (int) ($it['qty'] ?? 1) ?>x <?= e($it['label'] ?? '') ?></span>
                                    <?php if (!empty($it['subtotal'])): ?>
                                        <span><?= formatBRL($it['subtotal']) ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            <?php if ((float) $ped['total_amount'] > 0): ?>
                                <p class="pt-2 border-t border-slate-800 font-bold text-amber-300">
                                    Total: <?= formatBRL($ped['total_amount']) ?> (Sinal: <?= formatBRL($ped['deposit_amount']) ?>)
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Formulário para mudar status -->
                        <form method="POST" class="subcard space-y-2">
                            <input type="hidden" name="action" value="update_booking">
                            <input type="hidden" name="booking_id" value="<?= (int) $ped['id'] ?>">

                            <select name="status" class="campo-input py-2 text-xs">
                                <?php foreach ($nomesStatus as $chave => $rotulo): ?>
                                    <option value="<?= e($chave) ?>" <?= $ped['status'] === $chave ? 'selected' : '' ?>>
                                        <?= e($rotulo) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <input type="text" name="admin_notes" value="<?= e($ped['admin_notes'] ?? '') ?>"
                                   placeholder="Anotação interna..." class="campo-input py-2 text-xs">

                            <button type="submit" class="btn-verde w-full py-2 text-xs">Salvar Status</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

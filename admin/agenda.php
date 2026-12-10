<?php
// ============================================================================
// PAINEL ADMIN: BLOQUEIOS FIXOS (MENSALISTAS/ESCOLINHAS) E FOTOS INSTAGRAM
// ============================================================================

$adminSection = 'agenda';
require_once __DIR__ . '/includes/layout_top.php';

$pdo = getDB();
$arenaId = (int) $_SESSION['admin_arena_id'];
$aviso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['action'] ?? '';

    if ($acao === 'add_block') {
        $sql = 'INSERT INTO fixed_blocks (arena_id, day_of_week, start_time, end_time, block_type, space_target, title, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, 1)';
        $pdo->prepare($sql)->execute([
            $arenaId,
            (int) ($_POST['day_of_week'] ?? 1),
            ($_POST['start_time'] ?? '19:30') . ':00',
            ($_POST['end_time'] ?? '20:30') . ':00',
            $_POST['block_type'] ?? 'mensalista',
            'quadra',
            trim($_POST['title'] ?? 'Mensalista'),
        ]);
        $aviso = 'Bloqueio adicionado!';
    } elseif ($acao === 'delete_block') {
        $pdo->prepare('DELETE FROM fixed_blocks WHERE id = ? AND arena_id = ?')
            ->execute([(int) ($_POST['block_id'] ?? 0), $arenaId]);
        $aviso = 'Bloqueio removido!';
    } elseif ($acao === 'add_gallery') {
        $url = trim($_POST['media_url'] ?? '');

        // Se o proprietário enviou um arquivo de foto direto do computador/celular
        if (!empty($_FILES['photo_file']['tmp_name']) && $_FILES['photo_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['photo_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $nomeArquivo = 'futfesta_' . time() . '_' . random_int(100, 999) . '.' . $ext;
                $destino = __DIR__ . '/../public/uploads/' . $nomeArquivo;
                if (move_uploaded_file($_FILES['photo_file']['tmp_name'], $destino)) {
                    $url = 'uploads/' . $nomeArquivo;
                }
            }
        }

        if ($url !== '') {
            $sql = 'INSERT INTO gallery_media (arena_id, title, caption, category, media_url, instagram_permalink, is_active)
                    VALUES (?, ?, ?, "futfesta", ?, ?, 1)';
            $pdo->prepare($sql)->execute([
                $arenaId,
                trim($_POST['title'] ?? 'FutFesta'),
                trim($_POST['caption'] ?? '') ?: null,
                $url,
                trim($_POST['instagram_permalink'] ?? '') ?: null,
            ]);
            $aviso = 'Foto real adicionada na vitrine!';
        }
    } elseif ($acao === 'delete_gallery') {
        $pdo->prepare('DELETE FROM gallery_media WHERE id = ? AND arena_id = ?')
            ->execute([(int) ($_POST['media_id'] ?? 0), $arenaId]);
        $aviso = 'Foto excluída!';
    }
}

$diasSemana = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];

$stmt = $pdo->prepare('SELECT * FROM fixed_blocks WHERE arena_id = ? ORDER BY day_of_week ASC, start_time ASC');
$stmt->execute([$arenaId]);
$bloqueios = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM gallery_media WHERE arena_id = ? ORDER BY id DESC');
$stmt->execute([$arenaId]);
$fotos = $stmt->fetchAll();
?>

<div class="space-y-8 text-xs">
    <h1 class="font-display font-extrabold text-2xl text-white">Agenda Fixa e Vitrine de Fotos</h1>

    <?php if ($aviso !== ''): ?>
        <div class="p-3 rounded-xl bg-turf-500/15 text-turf-300 font-bold">✅ <?= e($aviso) ?></div>
    <?php endif; ?>

    <!-- 1. BLOQUEIOS SEMANAIS -->
    <div class="card-escuro space-y-4">
        <h2 class="font-display font-bold text-lg text-white">1. Mensalistas e Escolinhas</h2>

        <form method="POST" class="subcard grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
            <input type="hidden" name="action" value="add_block">
            <div>
                <label class="block text-slate-400 mb-1">Dia</label>
                <select name="day_of_week" class="campo-input py-2">
                    <?php foreach ($diasSemana as $num => $nome): ?>
                        <option value="<?= $num ?>"><?= e($nome) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Início</label>
                <input type="time" name="start_time" value="19:30" required class="campo-input py-2">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Fim</label>
                <input type="time" name="end_time" value="20:30" required class="campo-input py-2">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Tipo</label>
                <select name="block_type" class="campo-input py-2">
                    <option value="mensalista">Mensalista</option>
                    <option value="escolinha">Escolinha</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Descrição</label>
                <input type="text" name="title" placeholder="Ex: Turma Quinta" required class="campo-input py-2">
            </div>
            <button type="submit" class="btn-verde py-2 text-xs">+ Adicionar</button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <?php foreach ($bloqueios as $b): ?>
                <div class="subcard flex justify-between items-center">
                    <div>
                        <strong class="text-turf-400"><?= e($diasSemana[(int) $b['day_of_week']]) ?></strong>
                        <span class="text-white ml-1"><?= e(substr($b['start_time'], 0, 5)) ?> - <?= e(substr($b['end_time'], 0, 5)) ?></span>
                        <span class="block text-slate-400"><?= e($b['title']) ?></span>
                    </div>
                    <form method="POST">
                        <input type="hidden" name="action" value="delete_block">
                        <input type="hidden" name="block_id" value="<?= (int) $b['id'] ?>">
                        <button type="submit" class="text-red-400 hover:underline">Excluir</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 2. FOTOS DA VITRINE INSTAGRAM -->
    <div class="card-escuro space-y-4">
        <h2 class="font-display font-bold text-lg text-white">2. Fotos da Vitrine FutFestas / Instagram</h2>

        <form method="POST" enctype="multipart/form-data" class="subcard grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <input type="hidden" name="action" value="add_gallery">
            <div class="sm:col-span-3">
                <label class="block text-slate-400 mb-1">Título *</label>
                <input type="text" name="title" placeholder="Ex: FutFesta Pedro" required class="campo-input py-2">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-slate-400 mb-1">Enviar Foto do Computador</label>
                <input type="file" name="photo_file" accept=".jpg,.jpeg,.png,.webp" class="campo-input py-1.5 text-xs">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-slate-400 mb-1">Ou Link da Imagem (URL)</label>
                <input type="url" name="media_url" placeholder="https://..." class="campo-input py-2">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-slate-400 mb-1">Legenda Curta (Opcional)</label>
                <input type="text" name="caption" placeholder="Ex: Tema Grêmio + Buffet" class="campo-input py-2">
            </div>
            <div class="sm:col-span-9">
                <label class="block text-slate-400 mb-1">Link do Post no Instagram (Opcional)</label>
                <input type="url" name="instagram_permalink" placeholder="https://instagram.com/p/..." class="campo-input py-2">
            </div>
            <div class="sm:col-span-3">
                <button type="submit" class="btn-amarelo w-full py-2 text-xs">+ Publicar Foto</button>
            </div>
        </form>

        <?php if (!empty($fotos)): ?>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <?php foreach ($fotos as $f): ?>
                    <?php $imgSrc = str_starts_with($f['media_url'], 'uploads/') ? ('../public/' . $f['media_url']) : $f['media_url']; ?>
                    <div class="subcard p-2 space-y-2">
                        <img src="<?= e($imgSrc) ?>" alt="<?= e($f['title']) ?>" class="w-full h-32 object-cover rounded-lg">
                        <div class="flex justify-between items-center">
                            <span class="truncate font-bold"><?= e($f['title']) ?></span>
                            <form method="POST">
                                <input type="hidden" name="action" value="delete_gallery">
                                <input type="hidden" name="media_id" value="<?= (int) $f['id'] ?>">
                                <button type="submit" class="text-red-400">✕</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

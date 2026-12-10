<?php
// ============================================================================
// API: SALVAR ORÇAMENTO / RESERVA E GERAR MENSAGEM FORMATADA PARA O WHATSAPP
// ============================================================================

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método inválido.']);
    exit;
}

try {
    // 1. Recebe os dados enviados pelo formulário (em JSON)
    $dados = json_decode(file_get_contents('php://input'), true);
    if (!is_array($dados)) {
        throw new Exception('Dados inválidos.');
    }

    $pdo = getDB();
    $arena = getArenaData();

    $tipo         = trim($dados['booking_type'] ?? '');
    $nomeCliente  = trim($dados['customer_name'] ?? '');
    $telefone     = trim($dados['customer_phone'] ?? '');
    $dataEvento   = trim($dados['event_date'] ?? '');
    $horaInicio   = trim($dados['start_time'] ?? '19:00');
    $pagamento    = trim($dados['payment_method'] ?? 'pix');
    $temaEnviado  = trim($dados['theme_notes'] ?? '');
    $observacoes  = trim($dados['customer_notes'] ?? '') ?: null;

    // Aceita somente um dos 4 temas de decoração disponíveis no espaço
    $temasPermitidos = ['Inter', 'Grêmio', 'Champions League', 'Brasil'];
    $temaFesta = in_array($temaEnviado, $temasPermitidos, true) ? $temaEnviado : null;

    if ($nomeCliente === '' || $telefone === '' || $dataEvento === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Preencha nome, WhatsApp e data desejada.']);
        exit;
    }

    $adultos        = max(0, (int) ($dados['adults_count'] ?? 0));
    $criancas       = max(0, (int) ($dados['children_count'] ?? 0));
    $totalPessoas   = $adultos + $criancas;
    $horasExtras    = max(0, (int) ($dados['extra_hours'] ?? 0));
    $querChurrasco  = !empty($dados['needs_bbq']) ? 1 : 0;

    $diaSemana = (int) date('w', strtotime($dataEvento));
    $nomesDias = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
    $dataFormatada = $nomesDias[$diaSemana] . ', ' . date('d/m/Y', strtotime($dataEvento));

    // Variáveis que serão calculadas conforme o tipo de reserva
    $packageId      = null;
    $duracaoHoras   = 1;
    $temBrinquedos  = 0;
    $espacoReservado = 'quadra';
    $bufferMinutos  = 0;
    $valorTotal     = 0;
    $valorSinal     = 0;
    $tituloResumo   = '';
    $itensResumo    = [];
    $itensBanco     = [];

    // ========================================================================
    // OPÇÃO A: FUTFESTA — PACOTE FIXO (Ouro, Prata, Bronze, Light, Mini)
    // ========================================================================
    if ($tipo === 'futfesta_fixo') {
        $packageId = (int) ($dados['package_id'] ?? 0);
        $stmt = $pdo->prepare('SELECT * FROM packages WHERE id = ? AND arena_id = ? LIMIT 1');
        $stmt->execute([$packageId, DEFAULT_ARENA_ID]);
        $pacote = $stmt->fetch();

        if (!$pacote) {
            throw new Exception('Pacote não encontrado.');
        }

        $espacoReservado = 'espaco_completo';
        $bufferMinutos   = (int) $arena['party_buffer_minutes'];
        $temBrinquedos   = (int) $pacote['has_inflatables'];
        $duracaoHoras    = (int) $pacote['duration_hours'] + $horasExtras;

        // Escolhe o preço de Domingo (0), Sábado (6) ou Sexta/Dia útil
        if ($diaSemana === 0) {
            $precoBase = (float) $pacote['price_sunday'];
        } elseif ($diaSemana === 6) {
            $precoBase = (float) $pacote['price_saturday'];
        } else {
            $precoBase = (float) $pacote['price_friday'];
        }

        $valorTotal += $precoBase;
        $itensResumo[] = [
            'qty'      => 1,
            'label'    => $pacote['name'] . ' (' . $pacote['duration_hours'] . 'h)',
            'subtotal' => $precoBase,
        ];

        // Soma horas extras se houver (R$ 450/h)
        if ($horasExtras > 0) {
            $custoHoraExtra = $horasExtras * (float) $arena['extra_hour_price'];
            $valorTotal += $custoHoraExtra;
            $itensResumo[] = [
                'qty'      => $horasExtras,
                'label'    => 'Hora(s) Adicional(is)',
                'subtotal' => $custoHoraExtra,
            ];
        }

        // Soma convidados excedentes no Pacote Ouro (acima de 40 pessoas: +R$ 65/pessoa)
        $convidadosInclusos = (int) $pacote['included_food_guests'];
        if ($convidadosInclusos > 0 && $totalPessoas > $convidadosInclusos) {
            $excedentes = $totalPessoas - $convidadosInclusos;
            $custoExcedentes = $excedentes * (float) $arena['extra_guest_food_price'];
            $valorTotal += $custoExcedentes;
            $itensResumo[] = [
                'qty'      => $excedentes,
                'label'    => 'Convidado(s) Extra Alimentação',
                'subtotal' => $custoExcedentes,
            ];
        }

        $valorSinal = round($valorTotal * ((float) $arena['party_deposit_percent'] / 100), 2);
        $tituloResumo = 'FutFesta — ' . $pacote['name'];
    }

    // ========================================================================
    // OPÇÃO B: FUTFESTA — PACOTE PERSONALIZADO (Itens Arrastados)
    // ========================================================================
    elseif ($tipo === 'futfesta_personalizado') {
        $espacoReservado = 'espaco_completo';
        $bufferMinutos   = (int) $arena['party_buffer_minutes'];

        // Indexa os itens do banco pelo ID para conferir os preços reais
        $catalogo = [];
        foreach (getActiveCustomItems() as $item) {
            $catalogo[(int) $item['id']] = $item;
        }

        $temHoraEspaco = false;
        foreach (($dados['items'] ?? []) as $escolhido) {
            $idItem = (int) ($escolhido['id'] ?? 0);
            $qtd    = (int) ($escolhido['qty'] ?? 0);

            if (!isset($catalogo[$idItem]) || $qtd <= 0) {
                continue;
            }

            $itemDb = $catalogo[$idItem];

            // Se for alimentação por pessoa, usa o total de convidados
            if ($itemDb['unit_type'] === 'person') {
                $qtd = max(1, $totalPessoas);
            }

            if ($itemDb['code'] === 'hora_festa') {
                $temHoraEspaco = true;
                $duracaoHoras = $qtd;
            }
            if ((int) $itemDb['triggers_inflatable_limit'] === 1) {
                $temBrinquedos = 1;
            }

            $precoUnit = (float) $itemDb['price'];
            $subtotal  = $precoUnit * $qtd;
            $valorTotal += $subtotal;

            $itensResumo[] = [
                'qty'      => $qtd,
                'label'    => $itemDb['name'],
                'subtotal' => $subtotal,
            ];

            $itensBanco[] = [
                'id'       => $idItem,
                'name'     => $itemDb['name'],
                'unit_lbl' => $itemDb['unit_label'],
                'qty'      => $qtd,
                'price'    => $precoUnit,
                'subtotal' => $subtotal,
            ];
        }

        if (!$temHoraEspaco) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Inclua pelo menos 1 hora de espaço na sua festa.']);
            exit;
        }

        $valorSinal = round($valorTotal * ((float) $arena['party_deposit_percent'] / 100), 2);
        $tituloResumo = 'FutFesta — Pacote Personalizado';
    }

    // ========================================================================
    // OPÇÃO C: ALUGUEL DE QUADRA E/OU QUIOSQUE COM CHURRASQUEIRA
    // ========================================================================
    else {
        $duracaoHoras = max(1, (int) ($dados['duration_hours'] ?? 1));
        $pagamento = 'presencial';

        if ($tipo === 'quiosque_avulso') {
            $espacoReservado = 'quiosque';
            $duracaoHoras = 4;
            $querChurrasco = 1;
            $tituloResumo = 'Reserva Apenas Quiosque/Churrasqueira (4h)';
        } elseif ($tipo === 'jogo_quadra_quiosque') {
            $espacoReservado = 'espaco_completo';
            $querChurrasco = 1;
            $tituloResumo = "Quadra ({$duracaoHoras}h) + Quiosque/Churrasqueira (4h)";
        } else {
            $espacoReservado = 'quadra';
            $tituloResumo = "Aluguel de Quadra Futebol 7 ({$duracaoHoras}h)";
        }

        $itensResumo[] = ['qty' => 1, 'label' => $tituloResumo, 'subtotal' => 0];
    }

    // 2. Calcula horário de término e protocolo único
    $partesHora = explode(':', $horaInicio);
    $minFim = (((int) $partesHora[0]) * 60 + ((int) ($partesHora[1] ?? 0)) + ($duracaoHoras * 60)) % 1440;
    $horaInicioBanco = sprintf('%02d:%02d:00', (int) $partesHora[0], (int) ($partesHora[1] ?? 0));
    $horaFimBanco    = sprintf('%02d:%02d:00', intdiv($minFim, 60), $minFim % 60);

    $ehFesta = str_starts_with($tipo, 'futfesta');
    $protocolo = ($ehFesta ? 'FF-' : 'JG-') . date('Y') . '-' . random_int(1000, 9999);

    // 3. Salva o pedido na tabela bookings
    $sql = 'INSERT INTO bookings (
                arena_id, protocol, booking_type, space_reserved, package_id,
                customer_name, customer_phone, event_date, start_time, end_time,
                duration_hours, extra_hours, buffer_before_minutes, buffer_after_minutes,
                adults_count, children_count, total_guests, has_inflatables, needs_bbq,
                theme_notes, customer_notes, items_snapshot_json,
                subtotal_amount, total_amount, deposit_amount, payment_method, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        DEFAULT_ARENA_ID,
        $protocolo,
        $tipo,
        $espacoReservado,
        $packageId,
        $nomeCliente,
        $telefone,
        $dataEvento,
        $horaInicioBanco,
        $horaFimBanco,
        $duracaoHoras,
        $horasExtras,
        $bufferMinutos,
        $bufferMinutos,
        $adultos,
        $criancas,
        $totalPessoas,
        $temBrinquedos,
        $querChurrasco,
        $temaFesta,
        $observacoes,
        json_encode($itensResumo, JSON_UNESCAPED_UNICODE),
        $valorTotal,
        $valorTotal,
        $valorSinal,
        $pagamento,
        'pendente_revisao',
    ]);

    $bookingId = (int) $pdo->lastInsertId();

    // Se for pacote personalizado, salva também os itens individuais
    foreach ($itensBanco as $ib) {
        $stmtItem = $pdo->prepare(
            'INSERT INTO booking_items (booking_id, custom_item_id, item_name, unit_label, quantity, unit_price, subtotal)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmtItem->execute([$bookingId, $ib['id'], $ib['name'], $ib['unit_lbl'], $ib['qty'], $ib['price'], $ib['subtotal']]);
    }

    // 4. Monta o texto organizado para abrir direto no WhatsApp do proprietário
    $nomesPagamento = [
        'pix'        => 'PIX',
        'credito'    => 'Cartão de Crédito',
        'debito'     => 'Cartão de Débito',
        'dinheiro'   => 'Dinheiro',
        'presencial' => 'Presencial no dia do jogo',
    ];

    $linhas = [];
    if ($ehFesta) {
        $linhas[] = "⚽🎉 *SOLICITAÇÃO DE FUTFESTA — HOMESPORTS&BAR*";
        $linhas[] = "📋 *Protocolo:* #{$protocolo}";
        $linhas[] = "";
        $linhas[] = "👤 *Cliente:* {$nomeCliente} ({$telefone})";
        $linhas[] = "📅 *Data:* {$dataFormatada}";
        $linhas[] = "⏰ *Horário:* " . substr($horaInicioBanco, 0, 5) . " às " . substr($horaFimBanco, 0, 5) . " ({$duracaoHoras}h)";
        $linhas[] = "👥 *Convidados:* {$totalPessoas} ({$adultos} adultos + {$criancas} crianças)";
        if ($temaFesta) $linhas[] = "🎨 *Tema:* {$temaFesta}";
        $linhas[] = "";
        $linhas[] = "📦 *{$tituloResumo}:*";
        foreach ($itensResumo as $ir) {
            $linhas[] = "• {$ir['qty']}x {$ir['label']} — " . formatBRL($ir['subtotal']);
        }
        $linhas[] = "";
        $linhas[] = "💰 *Total Estimado:* " . formatBRL($valorTotal);
        $linhas[] = "🔐 *Sinal Reserva (30%):* " . formatBRL($valorSinal);
        $linhas[] = "💳 *Pagamento:* " . ($nomesPagamento[$pagamento] ?? 'PIX');
        if ($observacoes) $linhas[] = "📝 *Obs:* {$observacoes}";
        $linhas[] = "";
        $linhas[] = "Olá! Montei minha FutFesta pelo site e gostaria de confirmar a data!";
    } else {
        $linhas[] = "⚽🔥 *RESERVA DE HORÁRIO — HOMESPORTS&BAR*";
        $linhas[] = "📋 *Protocolo:* #{$protocolo}";
        $linhas[] = "";
        $linhas[] = "👤 *Responsável:* {$nomeCliente} ({$telefone})";
        $linhas[] = "📅 *Data:* {$dataFormatada}";
        $linhas[] = "⏰ *Horário:* " . substr($horaInicioBanco, 0, 5) . " às " . substr($horaFimBanco, 0, 5);
        $linhas[] = "🏟️ *Modalidade:* {$tituloResumo}";
        $linhas[] = "🥩 *Churrasqueira:* " . ($querChurrasco ? 'Sim' : 'Não');
        if ($observacoes) $linhas[] = "📝 *Obs:* {$observacoes}";
        $linhas[] = "";
        $linhas[] = "Olá! Gostaria de confirmar este horário na HomeSports&Bar!";
    }

    $mensagemFinal = implode("\n", $linhas);
    $numeroWa = cleanWhatsAppNumber($arena['whatsapp']);
    $urlWhatsapp = "https://wa.me/{$numeroWa}?text=" . rawurlencode($mensagemFinal);

    echo json_encode([
        'ok'             => true,
        'protocol'       => $protocolo,
        'total_amount'   => $valorTotal,
        'deposit_amount' => $valorSinal,
        'whatsapp_url'   => $urlWhatsapp,
    ]);
} catch (Exception $erro) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => $erro->getMessage()]);
}

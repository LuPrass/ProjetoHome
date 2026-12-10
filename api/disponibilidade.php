<?php
// ============================================================================
// API: CONSULTA DE HORÁRIOS DISPONÍVEIS
// Verifica expediente, escolinhas, mensalistas e reservas já confirmadas
// ============================================================================

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/helpers.php';

// Converte "19:30:00" em minutos totais (ex: 1170) para facilitar contas
function horaParaMinutos($horaTexto)
{
    $partes = explode(':', $horaTexto);
    $horas = (int) $partes[0];
    $minutos = (int) ($partes[1] ?? 0);
    return ($horas * 60) + $minutos;
}

// Converte minutos totais de volta para "HH:MM"
function minutosParaHora($minutosTotais)
{
    $normalizado = $minutosTotais % 1440;
    $horas = intdiv($normalizado, 60);
    $minutos = $normalizado % 60;
    return sprintf('%02d:%02d', $horas, $minutos);
}

// Regra de paralelismo: Quadra sozinha NÃO conflita com Quiosque sozinho
function espacosConflitam($espacoDesejado, $espacoOcupado)
{
    if ($espacoDesejado === 'espaco_completo' || $espacoOcupado === 'espaco_completo') {
        return true;
    }
    return $espacoDesejado === $espacoOcupado;
}

try {
    $data = $_GET['date'] ?? date('Y-m-d');
    $modo = $_GET['mode'] ?? 'quadra'; // quadra | quiosque | quadra_quiosque | futfesta

    $pdo = getDB();
    $arena = getArenaData();
    $diaSemana = (int) date('w', strtotime($data)); // 0 = Domingo ... 6 = Sábado

    // Define qual espaço o cliente quer usar
    $espacoDesejado = 'quadra';
    if ($modo === 'quiosque') {
        $espacoDesejado = 'quiosque';
    } elseif ($modo === 'quadra_quiosque' || $modo === 'futfesta') {
        $espacoDesejado = 'espaco_completo';
    }

    // 1. Busca o horário de funcionamento desse dia da semana
    $stmt = $pdo->prepare('SELECT * FROM operating_hours WHERE arena_id = ? AND day_of_week = ? LIMIT 1');
    $stmt->execute([DEFAULT_ARENA_ID, $diaSemana]);
    $expediente = $stmt->fetch();

    if (!$expediente || !$expediente['is_open']) {
        echo json_encode(['ok' => true, 'slots' => [], 'day_name' => 'Fechado']);
        exit;
    }

    // 2. Busca bloqueios fixos do dia (Escolinhas, Karuna e Mensalistas)
    $stmt = $pdo->prepare('SELECT * FROM fixed_blocks WHERE arena_id = ? AND day_of_week = ? AND is_active = 1');
    $stmt->execute([DEFAULT_ARENA_ID, $diaSemana]);
    $bloqueiosFixos = $stmt->fetchAll();

    // 3. Busca reservas reais já confirmadas nessa data
    $sqlReservas = "SELECT * FROM bookings
                    WHERE arena_id = ? AND event_date = ?
                    AND status IN ('aguardando_sinal', 'confirmado')";
    $stmt = $pdo->prepare($sqlReservas);
    $stmt->execute([DEFAULT_ARENA_ID, $data]);
    $reservasDoDia = $stmt->fetchAll();

    // 4. Monta a lista de horários de início do dia (de 1 em 1 hora)
    $aberturaMin = horaParaMinutos($expediente['open_time']);
    $fechamentoMin = horaParaMinutos($expediente['close_time']);
    if ($expediente['closes_next_day'] || $fechamentoMin <= $aberturaMin) {
        $fechamentoMin += 1440; // Ex: 00:30 do dia seguinte
    }

    $inicios = [];
    if ($diaSemana >= 1 && $diaSemana <= 5) {
        // Terça (2) e Quinta (4) podem ter horários durante o dia sob consulta
        if ($expediente['has_daytime_slots']) {
            for ($m = 600; $m + 60 <= 1080; $m += 60) { // 10:00 até 18:00
                $inicios[] = $m;
            }
        }
        // Horário noturno padrão
        $inicioNoite = 1170; // 19:30 (Seg a Qua)
        if ($diaSemana === 4) $inicioNoite = 1110; // Quinta 18:30
        if ($diaSemana === 5) $inicioNoite = 1140; // Sexta 19:00

        for ($m = $inicioNoite; $m + 60 <= $fechamentoMin; $m += 60) {
            $inicios[] = $m;
        }
    } else {
        // Sábado e Domingo
        for ($m = $aberturaMin; $m + 60 <= $fechamentoMin; $m += 60) {
            $inicios[] = $m;
        }
    }

    // Se for FutFesta, exige 60 minutos livres antes e depois para preparo/limpeza
    $bufferFesta = ($modo === 'futfesta') ? (int) $arena['party_buffer_minutes'] : 0;

    // 5. Verifica cada horário para dizer se está Livre ou Ocupado
    $slots = [];
    foreach ($inicios as $inicioSlot) {
        $fimSlot = $inicioSlot + 60;
        $inicioComBuffer = $inicioSlot - $bufferFesta;
        $fimComBuffer = $fimSlot + $bufferFesta;

        $disponivel = true;
        $motivo = 'Disponível';

        // Checa contra Escolinhas e Mensalistas
        foreach ($bloqueiosFixos as $bloco) {
            if (!espacosConflitam($espacoDesejado, $bloco['space_target'])) {
                continue;
            }
            $bInicio = horaParaMinutos($bloco['start_time']);
            $bFim = horaParaMinutos($bloco['end_time']);
            if ($bFim <= $bInicio) $bFim += 1440;

            if ($inicioComBuffer < $bFim && $fimComBuffer > $bInicio) {
                $disponivel = false;
                $motivo = ($bloco['block_type'] === 'mensalista') ? 'Ocupado (Mensalista)' : $bloco['title'];
                break;
            }
        }

        // Checa contra Reservas Confirmadas no site
        if ($disponivel) {
            foreach ($reservasDoDia as $res) {
                if (!espacosConflitam($espacoDesejado, $res['space_reserved'])) {
                    continue;
                }
                $rInicio = horaParaMinutos($res['start_time']) - (int) $res['buffer_before_minutes'];
                $rFim = horaParaMinutos($res['end_time']);
                if ($rFim <= horaParaMinutos($res['start_time'])) $rFim += 1440;
                $rFim += (int) $res['buffer_after_minutes'];

                if ($inicioComBuffer < $rFim && $fimComBuffer > $rInicio) {
                    $disponivel = false;
                    $motivo = 'Reservado';
                    break;
                }
            }
        }

        $ehDiurnoSobConsulta = ($diaSemana === 2 || $diaSemana === 4) && ($inicioSlot < 1110);

        $slots[] = [
            'start'     => minutosParaHora($inicioSlot),
            'end'       => minutosParaHora($fimSlot),
            'label'     => minutosParaHora($inicioSlot) . ' às ' . minutosParaHora($fimSlot),
            'available' => $disponivel,
            'consult'   => $disponivel && $ehDiurnoSobConsulta,
            'reason'    => ($disponivel && $ehDiurnoSobConsulta) ? 'Diurno (sob consulta)' : $motivo,
        ];
    }

    echo json_encode([
        'ok'         => true,
        'date'       => $data,
        'day_name'   => $expediente['day_name'],
        'open_time'  => substr($expediente['open_time'], 0, 5),
        'close_time' => substr($expediente['close_time'], 0, 5),
        'notes'      => $expediente['notes'],
        'slots'      => $slots,
    ]);
} catch (Exception $erro) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $erro->getMessage()]);
}

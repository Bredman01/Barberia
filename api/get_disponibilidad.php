<?php
header('Content-Type: application/json');
require '../includes/db.php';

// --- 1. Obtener parámetros ---
$servicio_id = $_GET['servicio_id'] ?? 0;
$fecha = $_GET['fecha'] ?? '';

if (empty($servicio_id) || empty($fecha)) {
    echo json_encode(['error' => 'Datos incompletos.']);
    exit;
}

// Convertir fecha a objeto DateTime
try {
    $fecha_obj = new DateTime($fecha);
} catch (Exception $e) {
    echo json_encode(['error' => 'Formato de fecha inválido.']);
    exit;
}

// --- 2. Obtener datos necesarios de la DB ---

// a) Duración del servicio
$stmt = $pdo->prepare("SELECT duracion_minutos FROM servicios WHERE id = ?");
$stmt->execute([$servicio_id]);
$duracion = $stmt->fetchColumn();
if (!$duracion) {
    echo json_encode(['error' => 'Servicio no encontrado.']);
    exit;
}

// b) Horario de trabajo para ese día
$dia_semana = $fecha_obj->format('w'); // 0 (Domingo) - 6 (Sábado)
$stmt = $pdo->prepare("SELECT hora_apertura, hora_cierre, esta_activo FROM horarios_trabajo WHERE dia_semana = ?");
$stmt->execute([$dia_semana]);
$horario_trabajo = $stmt->fetch();

if (!$horario_trabajo || !$horario_trabajo['esta_activo']) {
    echo json_encode(['error' => 'El negocio está cerrado ese día.']);
    exit;
}

// c) Días bloqueados
$stmt = $pdo->prepare("SELECT * FROM dias_bloqueados WHERE fecha = ?");
$stmt->execute([$fecha]);
if ($stmt->fetch()) {
    echo json_encode(['error' => 'Día bloqueado (feriado o vacaciones).']);
    exit;
}

// d) Reservas YA existentes para ese día
$stmt = $pdo->prepare("SELECT fecha_hora_inicio, fecha_hora_fin FROM reservas 
                     WHERE DATE(fecha_hora_inicio) = ? 
                     AND estado IN ('confirmada', 'pendiente')");
$stmt->execute([$fecha]);
$reservas_existentes = $stmt->fetchAll();

// --- 3. El Algoritmo: Generar Slots Libres ---

$slots_disponibles = [];
$intervalo_slot = 15; // Revisar disponibilidad cada 15 minutos (puedes ajustarlo)

$hora_apertura = new DateTime($fecha . ' ' . $horario_trabajo['hora_apertura']);
$hora_cierre = new DateTime($fecha . ' ' . $horario_trabajo['hora_cierre']);

$slot_actual = clone $hora_apertura;

while ($slot_actual < $hora_cierre) {
    $hora_inicio_slot = clone $slot_actual;
    $hora_fin_slot = clone $slot_actual;
    $hora_fin_slot->modify("+" . $duracion . " minutes");

    // Condición 1: El slot no puede terminar después del cierre
    if ($hora_fin_slot > $hora_cierre) {
        break; // Ya no caben más slots hoy
    }

    // Condición 2: El slot no puede chocar con una reserva existente
    $esta_ocupado = false;
    foreach ($reservas_existentes as $reserva) {
        $reserva_inicio = new DateTime($reserva['fecha_hora_inicio']);
        $reserva_fin = new DateTime($reserva['fecha_hora_fin']);

        // Lógica de solapamiento (Overlap check)
        // (NewStart < OldEnd) AND (NewEnd > OldStart)
        if ($hora_inicio_slot < $reserva_fin && $hora_fin_slot > $reserva_inicio) {
            $esta_ocupado = true;
            break; // Este slot choca con una reserva
        }
    }

    if (!$esta_ocupado) {
        $slots_disponibles[] = $hora_inicio_slot->format('H:i');
    }

    // Avanzar al siguiente slot potencial
    $slot_actual->modify("+" . $intervalo_slot . " minutes");
}

echo json_encode($slots_disponibles);
?>
<?php
// Usar los namespaces de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Cargar el autoloader de Composer
require '../vendor/autoload.php';

// Incluir la conexión a la DB
require '../includes/db.php';

// Establecer la cabecera como JSON
header('Content-Type: application/json');

// --- 1. Recolección de Datos ---
// (Podrías iniciar session_start() si fuera necesario, pero para esta API no lo es)

$servicio_id = $_POST['servicio'] ?? 0;
$fecha = $_POST['fecha'] ?? '';
$hora = $_POST['hora'] ?? ''; // ej: "10:30"
$nombre_cliente = trim($_POST['nombre'] ?? '');
$email_cliente = trim($_POST['email'] ?? '');
$telefono_cliente = trim($_POST['telefono'] ?? '');

// --- 2. Validación de Datos (Básica) ---
if (empty($servicio_id) || empty($fecha) || empty($hora) || empty($nombre_cliente) || empty($email_cliente)) {
    echo json_encode(['success' => false, 'error' => 'Todos los campos obligatorios deben ser completados.']);
    exit;
}

if (!filter_var($email_cliente, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'El formato del correo electrónico no es válido.']);
    exit;
}

try {
    // --- 3. Lógica de Base de Datos ---

    // a) Obtener duración del servicio
    $stmt = $pdo->prepare("SELECT duracion_minutos, nombre FROM servicios WHERE id = ?");
    $stmt->execute([$servicio_id]);
    $servicio = $stmt->fetch();
    
    if (!$servicio) {
        throw new Exception("Servicio no encontrado.");
    }
    $duracion = $servicio['duracion_minutos'];
    $nombre_servicio = $servicio['nombre'];

    // b) Calcular fechas de inicio y fin
    $fecha_hora_inicio_str = $fecha . ' ' . $hora; // "2023-10-25 10:30"
    $fecha_hora_inicio = new DateTime($fecha_hora_inicio_str);
    $fecha_hora_fin = (clone $fecha_hora_inicio)->modify("+" . $duracion . " minutes");

    // c) [IMPORTANTE] Verificación de doble reserva (seguridad en el backend)
    // Comprueba si ya existe una reserva que se solape con este nuevo horario
    $stmt_check = $pdo->prepare("
        SELECT * FROM reservas 
        WHERE estado IN ('pendiente', 'confirmada') 
        AND (
            (fecha_hora_inicio < ? AND fecha_hora_fin > ?) OR -- Se solapa con el inicio
            (fecha_hora_inicio < ? AND fecha_hora_fin > ?) OR -- Se solapa con el fin
            (fecha_hora_inicio >= ? AND fecha_hora_fin <= ?)   -- Está contenida dentro
        )
    ");
    $stmt_check->execute([
        $fecha_hora_fin->format('Y-m-d H:i:s'), $fecha_hora_inicio->format('Y-m-d H:i:s'),
        $fecha_hora_fin->format('Y-m-d H:i:s'), $fecha_hora_inicio->format('Y-m-d H:i:s'),
        $fecha_hora_inicio->format('Y-m-d H:i:s'), $fecha_hora_fin->format('Y-m-d H:i:s')
    ]);
    
    if ($stmt_check->rowCount() > 0) {
        throw new Exception("La hora seleccionada acaba de ser reservada. Por favor, elija otro horario.");
    }

    // d) Insertar la reserva
    $stmt_insert = $pdo->prepare("
        INSERT INTO reservas (id_servicio, nombre_cliente, email_cliente, telefono_cliente, fecha_hora_inicio, fecha_hora_fin, estado)
        VALUES (?, ?, ?, ?, ?, ?, 'pendiente')
    ");
    $stmt_insert->execute([
        $servicio_id,
        $nombre_cliente,
        $email_cliente,
        $telefono_cliente,
        $fecha_hora_inicio->format('Y-m-d H:i:s'),
        $fecha_hora_fin->format('Y-m-d H:i:s')
    ]);
    
    $reserva_id = $pdo->lastInsertId();

    // --- 4. Envío de Correo de Confirmación ---
    
    $mail = new PHPMailer(true); // Poner 'true' habilita excepciones
    
    $mail_error_message = ''; // Variable para guardar un posible error de correo

    try {
        // Configuración del servidor SMTP (Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = ''; // Correo destinatario
        $mail->Password   = ''; // clave de aplicación
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Usar SSL/TLS
        $mail->Port       = 465; // Puerto SSL de Gmail

        // Remitente y Destinatario
        $mail->setFrom('Correo', 'Barbería "The Gentlemans Cut"'); // <-- REEMPLAZA ESTO
        $mail->addAddress($email_cliente, $nombre_cliente); // Se envía al cliente
        // $mail->addBCC('copia_admin@gmail.com'); // (Opcional) Copia oculta para ti

        // Contenido del correo
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = 'Confirmación de tu reserva (ID: ' . $reserva_id . ')';
        
        // Cuerpo del mensaje (plantilla HTML)
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; line-height: 1.6;'>
                <h2>¡Hola, " . htmlspecialchars($nombre_cliente) . "!</h2>
                <p>Tu reserva en la <strong>Barbería \"El Tajo\"</strong> ha sido registrada con éxito.</p>
                <p>Aquí están los detalles:</p>
                <ul>
                    <li><strong>Servicio:</strong> " . htmlspecialchars($nombre_servicio) . "</li>
                    <li><strong>Día:</strong> " . $fecha_hora_inicio->format('d/m/Y') . "</li>
                    <li><strong>Hora:</strong> " . $fecha_hora_inicio->format('H:i') . "</li>
                </ul>
                <p>Tu reserva está <strong>pendiente de aprobación</strong> por nuestro equipo. Recibirás otro correo cuando sea confirmada.</p>
                <p>¡Te esperamos!</p>
                <br>
                <p style='font-size: 0.9em; color: #777;'>
                    (Este es un correo automático, por favor no respondas a esta dirección).
                </p>
            </div>
        ";
        // Cuerpo alternativo (para clientes de correo que no leen HTML)
        $mail->AltBody = "¡Hola, " . $nombre_cliente . "!\nTu reserva para el servicio '" . $nombre_servicio . "' el día " . $fecha_hora_inicio->format('d/m/Y') . " a las " . $fecha_hora_inicio->format('H:i') . " ha sido registrada y está pendiente de aprobación.";

        $mail->send();
        
        // Si todo va bien (DB y Email)
        echo json_encode(['success' => true, 'reserva_id' => $reserva_id]);

    } catch (Exception $e) {
        // El correo falló, PERO la reserva SÍ se guardó en la DB
        // Informamos del éxito de la reserva, pero registramos el error del email
        $mail_error_message = $e->getMessage(); // O $mail->ErrorInfo
        
        // (En un sistema real, guardarías $mail_error_message en un log)
        
        echo json_encode([
            'success' => true, 
            'reserva_id' => $reserva_id, 
            'mail_error' => 'Reserva creada, pero falló el envío de correo de confirmación. Error: ' . $mail_error_message
        ]);
    }

} catch (Exception $e) {
    // Captura cualquier error (de la DB o de validación)
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
<?php
// --- ¡NUEVO! ---
// Cargar PHPMailer ANTES de cualquier otra cosa
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Cargar el autoloader de Composer (la ruta es '../' porque estamos en la carpeta 'admin')
require '../vendor/autoload.php';
// --- FIN NUEVO ---


// 1. Incluir el header (que ya tiene el session_start y la conexión a DB)
require 'admin_header.php';

// 2. Lógica para procesar acciones (si se envía el formulario)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reserva_id'])) {
    $reserva_id = $_POST['reserva_id'];
    $nuevo_estado = $_POST['nuevo_estado'];
    
    // Validar que el estado sea uno de los permitidos
    $estados_validos = ['confirmada', 'cancelada', 'completada'];
    if (in_array($nuevo_estado, $estados_validos)) {
        
        try {
            // ----- PASO A: Actualizar la Base de Datos (esto ya lo tenías) -----
            $stmt = $pdo->prepare("UPDATE reservas SET estado = ? WHERE id = ?");
            $stmt->execute([$nuevo_estado, $reserva_id]);
            
           // Cambiamos el género de la palabra para el mensaje
            $texto_estado = str_replace(['confirmada', 'cancelada', 'completada'], ['confirmado', 'cancelado', 'completado'], $nuevo_estado);
            echo "<p style='color:green;'>¡Estado de la reserva #$reserva_id actualizado a '$texto_estado'!</p>";

            // ----- PASO B: ¡NUEVO! Enviar correo si se confirma o cancela -----
            if ($nuevo_estado == 'confirmada' || $nuevo_estado == 'cancelada') {
                
                // 1. Necesitamos los datos del cliente y la reserva
                $stmt_reserva = $pdo->prepare("
                    SELECT r.nombre_cliente, r.email_cliente, r.fecha_hora_inicio, s.nombre AS servicio_nombre
                    FROM reservas r
                    JOIN servicios s ON r.id_servicio = s.id
                    WHERE r.id = ?
                ");
                $stmt_reserva->execute([$reserva_id]);
                $reserva_info = $stmt_reserva->fetch();

                if ($reserva_info) {
                    $nombre_cliente = $reserva_info['nombre_cliente'];
                    $email_cliente = $reserva_info['email_cliente'];
                    $fecha_obj = new DateTime($reserva_info['fecha_hora_inicio']);
                    $nombre_servicio = $reserva_info['servicio_nombre'];

                    // 2. Configurar PHPMailer (¡recuerda reemplazar tus datos!)
                    $mail = new PHPMailer(true);
                    
                    // Configuración SMTP de Gmail
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'Correo de destinatario'; // <-- REEMPLAZA
                    $mail->Password   = 'Clave de la aplicación'; // <-- REEMPLAZA
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port       = 465;

                    // Remitente y Destinatario
                    $mail->setFrom('Correo de remitente', 'Barbería "The Gentlemans Cut"'); // <-- REEMPLAZA
                    $mail->addAddress($email_cliente, $nombre_cliente);

                    // Contenido del correo
                    $mail->isHTML(true);
                    $mail->CharSet = 'UTF-8';

                    // 3. Crear el mensaje (diferente si se confirma o cancela)
                    if ($nuevo_estado == 'confirmada') {
                        $mail->Subject = '¡Tu reserva ha sido CONFIRMADA! (ID: ' . $reserva_id . ')';
                        $mail->Body    = "
                            <div style='font-family: Arial, sans-serif;'>
                                <h2>¡Hola, " . htmlspecialchars($nombre_cliente) . "!</h2>
                                <p>¡Buenas noticias! Tu reserva en la <strong>Barbería \"El Tajo\"</strong> ha sido <strong>CONFIRMADA</strong>.</p>
                                <p>Detalles de la cita:</p>
                                <ul>
                                    <li><strong>Servicio:</strong> " . htmlspecialchars($nombre_servicio) . "</li>
                                    <li><strong>Día:</strong> " . $fecha_obj->format('d/m/Y') . "</li>
                                    <li><strong>Hora:</strong> " . $fecha_obj->format('H:i') . "</li>
                                </ul>
                                <p>¡Te esperamos!</p>
                            </div>
                        ";
                    } else { // ($nuevo_estado == 'cancelada')
                        $mail->Subject = 'Tu reserva ha sido CANCELADA (ID: ' . $reserva_id . ')';
                        $mail->Body    = "
                            <div style='font-family: Arial, sans-serif;'>
                                <h2>¡Hola, " . htmlspecialchars($nombre_cliente) . "!</h2>
                                <p>Te informamos que tu reserva en la <strong>Barbería \"El Tajo\"</strong> (Servicio: " . htmlspecialchars($nombre_servicio) . " para el " . $fecha_obj->format('d/m/Y') . ") ha sido <strong>CANCELADA</strong>.</p>
                                <p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
                            </div>
                        ";
                    }
                    
                    $mail->send();
                   // Cambiamos el sustantivo para el mensaje
                    $texto_correo = ($nuevo_estado == 'confirmada') ? 'confirmación' : 'cancelación';
                    echo "<p style='color:blue;'>¡Correo de '$texto_correo' enviado al cliente!</p>";

                } // fin if $reserva_info
            } // fin if 'confirmada' o 'cancelada'

        } catch (Exception $e) {
            // Captura errores (ya sea de la DB o del envío de correo)
            echo "<p style='color:red;'>Error al procesar la solicitud: " . $e->getMessage() . "</p>";
        }
    }
} // Fin del procesamiento del POST


// 3. Lógica para OBTENER las reservas de la base de datos
// (Esta parte es la misma que ya tenías)
$stmt = $pdo->prepare("
    SELECT r.*, s.nombre AS servicio_nombre 
    FROM reservas r
    JOIN servicios s ON r.id_servicio = s.id
    WHERE r.estado IN ('pendiente', 'confirmada')
    ORDER BY r.fecha_hora_inicio ASC
");
$stmt->execute();
$reservas = $stmt->fetchAll();

?>

<h2>Reservas Próximas (Pendientes y Confirmadas)</h2>

<?php if (empty($reservas)): ?>
    <p>No hay reservas próximas.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Contacto</th>
                <th>Servicio</th>
                <th>Fecha y Hora</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservas as $reserva): ?>
                <tr>
                    <td><?php echo htmlspecialchars($reserva['nombre_cliente']); ?></td>
                    <td>
                        <?php echo htmlspecialchars($reserva['email_cliente']); ?><br>
                        <?php echo htmlspecialchars($reserva['telefono_cliente']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($reserva['servicio_nombre']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($reserva['fecha_hora_inicio'])); ?></td>
                    <td>
                        <span class="estado-<?php echo $reserva['estado']; ?>">
                            <?php echo ucfirst($reserva['estado']); ?>
                        </span>
                    </td>
                    <td class="acciones">
                        <form action="dashboard.php" method="POST" style="display:inline;">
                            <input type="hidden" name="reserva_id" value="<?php echo $reserva['id']; ?>">
                            
                            <?php if ($reserva['estado'] == 'pendiente'): ?>
                                <input type="hidden" name="nuevo_estado" value="confirmada">
                                <button type="submit" style="color:green; cursor:pointer; border:none; background:none;">Confirmar</button>
                            <?php endif; ?>
                        </form>
                        
                        <form action="dashboard.php" method="POST" style="display:inline;">
                            <input type="hidden" name="reserva_id" value="<?php echo $reserva['id']; ?>">
                            <input type="hidden" name="nuevo_estado" value="cancelada">
                            <button type="submit" style="color:red; cursor:pointer; border:none; background:none;">Cancelar</button>
                        </form>
                        
                        <form action="dashboard.php" method="POST" style="display:inline;">
                            <input type="hidden" name="reserva_id" value="<?php echo $reserva['id']; ?>">
                            <input type="hidden" name="nuevo_estado" value="completada">
                            <button type="submit" style="color:blue; cursor:pointer; border:none; background:none;">Marcar Completada</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
// 5. Incluir el footer
require 'admin_footer.php';
?>
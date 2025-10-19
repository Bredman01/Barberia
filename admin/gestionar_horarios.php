<?php
// 1. INCLUIR EL HEADER
require 'admin_header.php'; // Esto ya incluye session_start() y la conexión a la DB

$mensaje = ''; // Para mensajes de éxito/error

// 2. LÓGICA DE ACCIONES (Procesar formularios)
// -----------------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- ACCIÓN: Actualizar Horario Semanal ---
    if (isset($_POST['action']) && $_POST['action'] == 'update_weekly') {
        try {
            $pdo->beginTransaction(); // Iniciar transacción para múltiples actualizaciones
            
            $stmt = $pdo->prepare(
                "UPDATE horarios_trabajo 
                 SET hora_apertura = ?, hora_cierre = ?, esta_activo = ? 
                 WHERE dia_semana = ?"
            );
            
            // Recorrer los 7 días de la semana (0=Domingo a 6=Sábado)
            for ($i = 0; $i <= 6; $i++) {
                $apertura = $_POST['apertura'][$i] ?: NULL; // Guardar NULL si está vacío
                $cierre = $_POST['cierre'][$i] ?: NULL;
                
                // Si el checkbox 'esta_activo[i]' no fue enviado, no está en $_POST
                // Por eso verificamos con isset()
                $esta_activo = isset($_POST['esta_activo'][$i]) ? 1 : 0;
                
                $stmt->execute([$apertura, $cierre, $esta_activo, $i]);
            }
            
            $pdo->commit(); // Confirmar todos los cambios
            $mensaje = "<p style='color:green;'>¡Horario semanal actualizado con éxito!</p>";
            
        } catch (PDOException $e) {
            $pdo->rollBack(); // Revertir cambios si algo falla
            $mensaje = "<p style='color:red;'>Error al actualizar el horario: " . $e->getMessage() . "</p>";
        }
    }
    
    // --- ACCIÓN: Añadir Día Bloqueado ---
    if (isset($_POST['action']) && $_POST['action'] == 'add_blocked') {
        try {
            $stmt = $pdo->prepare("INSERT INTO dias_bloqueados (fecha, motivo) VALUES (?, ?)");
            $stmt->execute([$_POST['fecha_bloqueada'], $_POST['motivo_bloqueo']]);
            $mensaje = "<p style='color:green;'>¡Día bloqueado añadido con éxito!</p>";
        } catch (PDOException $e) {
            $mensaje = "<p style='color:red;'>Error al añadir día bloqueado: " . $e->getMessage() . "</p>";
        }
    }
}

// --- ACCIÓN: Eliminar Día Bloqueado (viene por GET) ---
if (isset($_GET['action']) && $_GET['action'] == 'delete_blocked' && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM dias_bloqueados WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $mensaje = "<p style='color:green;'>Día bloqueado eliminado.</p>";
    } catch (PDOException $e) {
        $mensaje = "<p style='color:red;'>Error al eliminar día bloqueado: " . $e->getMessage() . "</p>";
    }
}


// 3. OBTENER DATOS (para mostrar en los formularios)
// -----------------------------------------------------------------

// Cargar horario semanal
$stmt_horarios = $pdo->query("SELECT * FROM horarios_trabajo ORDER BY dia_semana ASC");
$horarios_db = $stmt_horarios->fetchAll();

// Re-organizar por `dia_semana` para fácil acceso en el bucle
$horarios = [];
foreach ($horarios_db as $h) {
    $horarios[$h['dia_semana']] = $h;
}

// Nombres de los días
$dias_semana_nombres = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

// Cargar días bloqueados (solo futuros)
$stmt_bloqueados = $pdo->query("SELECT * FROM dias_bloqueados WHERE fecha >= CURDATE() ORDER BY fecha ASC");
$dias_bloqueados = $stmt_bloqueados->fetchAll();

?>

<h2>Gestionar Horarios de Trabajo</h2>

<?php echo $mensaje; // Mostrar mensajes de éxito o error ?>

<div style="margin-bottom: 2rem; border-bottom: 1px solid #ddd; padding-bottom: 2rem;">
    <h3>Horario Semanal</h3>
    <p>Define las horas de apertura y cierre para cada día. Si un día no se trabaja, simplemente desmarca la casilla "Activo".</p>
    
    <form action="gestionar_horarios.php" method="POST">
        <input type="hidden" name="action" value="update_weekly">
        <table>
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Hora Apertura</th>
                    <th>Hora Cierre</th>
                    <th>Activo (Abierto)</th>
                </tr>
            </thead>
            <tbody>
                <?php for ($i = 0; $i <= 6; $i++): ?>
                    <?php $horario_dia = $horarios[$i]; // Obtener el horario para este día ?>
                    <tr>
                        <td><strong><?php echo $dias_semana_nombres[$i]; ?></strong></td>
                        <td>
                            <input type="time" name="apertura[<?php echo $i; ?>]" value="<?php echo $horario_dia['hora_apertura']; ?>">
                        </td>
                        <td>
                            <input type="time" name="cierre[<?php echo $i; ?>]" value="<?php echo $horario_dia['hora_cierre']; ?>">
                        </td>
                        <td style="text-align: center;">
                            <input type="checkbox" name="esta_activo[<?php echo $i; ?>]" value="1" 
                                <?php echo $horario_dia['esta_activo'] ? 'checked' : ''; ?>>
                        </td>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
        <br>
        <button type="submit" style="padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer;">
            Guardar Horario Semanal
        </button>
    </form>
</div>


<div>
    <h3>Bloquear Días Específicos (Feriados, Vacaciones)</h3>
    <p>Añade fechas específicas en las que el negocio no trabajará.</p>
    
    <form action="gestionar_horarios.php" method="POST" style="margin-bottom: 1.5rem;">
        <input type="hidden" name="action" value="add_blocked">
        
        <label for="fecha_bloqueada">Fecha:</label>
        <input type="date" id="fecha_bloqueada" name="fecha_bloqueada" required>
        
        <label for="motivo_bloqueo" style="margin-left: 10px;">Motivo (opcional):</label>
        <input type="text" id="motivo_bloqueo" name="motivo_bloqueo" placeholder="Ej. Feriado Nacional">
        
        <button type="submit" style="padding: 8px 12px; background-color: #dc3545; color: white; border: none; cursor: pointer; margin-left: 10px;">
            Bloquear Día
        </button>
    </form>

    <h4>Próximos Días Bloqueados</h4>
    <?php if (empty($dias_bloqueados)): ?>
        <p>No hay días bloqueados próximamente.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Motivo</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dias_bloqueados as $dia): ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($dia['fecha'])); ?></td>
                    <td><?php echo htmlspecialchars($dia['motivo']); ?></td>
                    <td class="acciones">
                        <a href="gestionar_horarios.php?action=delete_blocked&id=<?php echo $dia['id']; ?>" 
                           onclick="return confirm('¿Estás seguro de que quieres desbloquear este día?');"
                           style="color: red;">
                           Eliminar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
// 5. INCLUIR EL FOOTER
require 'admin_footer.php';
?>
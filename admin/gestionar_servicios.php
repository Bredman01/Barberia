<?php
// 1. INCLUIR EL HEADER
// ¡OJO! No hay session_start() aquí. admin_header.php ya lo hace.
require 'admin_header.php';

// 2. LÓGICA DE ACCIONES (Procesar formularios antes de mostrar nada)
// -----------------------------------------------------------------

$mensaje = ''; // Para mostrar mensajes de éxito o error
$servicio_a_editar = null; // Para saber si estamos editando o creando

// --- ACCIÓN: Eliminar Servicio (viene por GET) ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_a_eliminar = $_GET['id'];
    
    try {
        // (¡IMPORTANTE!) Primero, verificar que el servicio no tenga reservas asociadas
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM reservas WHERE id_servicio = ?");
        $stmt_check->execute([$id_a_eliminar]);
        
        if ($stmt_check->fetchColumn() > 0) {
            // Si hay reservas, no se puede borrar
            $mensaje = "<p style='color:red;'>Error: No se puede eliminar el servicio porque tiene reservas asociadas.</p>";
        } else {
            // Si no hay reservas, proceder a eliminar
            $stmt_delete = $pdo->prepare("DELETE FROM servicios WHERE id = ?");
            $stmt_delete->execute([$id_a_eliminar]);
            $mensaje = "<p style='color:green;'>¡Servicio eliminado con éxito!</p>";
        }
    } catch (PDOException $e) {
        $mensaje = "<p style='color:red;'>Error al eliminar el servicio: " . $e->getMessage() . "</p>";
    }
}

// --- ACCIÓN: Crear o Actualizar Servicio (viene por POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger datos del formulario
    $nombre = $_POST['nombre'];
    $duracion = $_POST['duracion_minutos'];
    $precio = $_POST['precio'];

    // --- Si es una ACTUALIZACIÓN (Update) ---
    if (isset($_POST['action']) && $_POST['action'] == 'update' && isset($_POST['id'])) {
        try {
            $stmt_update = $pdo->prepare("UPDATE servicios SET nombre = ?, duracion_minutos = ?, precio = ? WHERE id = ?");
            $stmt_update->execute([$nombre, $duracion, $precio, $_POST['id']]);
            $mensaje = "<p style='color:green;'>¡Servicio actualizado con éxito!</p>";
        } catch (PDOException $e) {
            $mensaje = "<p style='color:red;'>Error al actualizar el servicio: " . $e->getMessage() . "</p>";
        }
    }
    // --- Si es una CREACIÓN (Add) ---
    elseif (isset($_POST['action']) && $_POST['action'] == 'add') {
        try {
            $stmt_insert = $pdo->prepare("INSERT INTO servicios (nombre, duracion_minutos, precio) VALUES (?, ?, ?)");
            $stmt_insert->execute([$nombre, $duracion, $precio]);
            $mensaje = "<p style='color:green;'>¡Servicio añadido con éxito!</p>";
        } catch (PDOException $e) {
            $mensaje = "<p style='color:red;'>Error al añadir el servicio: " . $e->getMessage() . "</p>";
        }
    }
}

// --- ACCIÓN: Cargar datos para el formulario de EDICIÓN (viene por GET) ---
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $stmt_edit = $pdo->prepare("SELECT * FROM servicios WHERE id = ?");
    $stmt_edit->execute([$_GET['id']]);
    $servicio_a_editar = $stmt_edit->fetch();
}


// 3. OBTENER LISTA DE SERVICIOS (Siempre se hace, para mostrar la tabla)
// -----------------------------------------------------------------
$stmt_servicios = $pdo->query("SELECT * FROM servicios ORDER BY nombre ASC");
$servicios = $stmt_servicios->fetchAll();

?>

<h2>Gestionar Servicios</h2>

<?php echo $mensaje; // Muestra mensajes de éxito o error de las acciones ?>

<h3><?php echo $servicio_a_editar ? 'Editar Servicio' : 'Añadir Nuevo Servicio'; ?></h3>

<form action="gestionar_servicios.php" method="POST" style="margin-bottom: 2rem; border-bottom: 1px solid #ddd; padding-bottom: 2rem;">
    
    <?php if ($servicio_a_editar): ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo $servicio_a_editar['id']; ?>">
    <?php else: ?>
        <input type="hidden" name="action" value="add">
    <?php endif; ?>

    <div style="margin-bottom: 10px;">
        <label for="nombre">Nombre del Servicio:</label><br>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($servicio_a_editar['nombre'] ?? ''); ?>" required style="width: 300px; padding: 5px;">
    </div>
    <div style="margin-bottom: 10px;">
        <label for="duracion_minutos">Duración (en minutos):</label><br>
        <input type="number" id="duracion_minutos" name="duracion_minutos" value="<?php echo htmlspecialchars($servicio_a_editar['duracion_minutos'] ?? ''); ?>" required style="width: 100px; padding: 5px;">
    </div>
    <div style="margin-bottom: 10px;">
        <label for="precio">Precio (ej. 15.00):</label><br>
        <input type="text" id="precio" name="precio" value="<?php echo htmlspecialchars($servicio_a_editar['precio'] ?? '0.00'); ?>" required style="width: 100px; padding: 5px;">
    </div>
    
    <button type="submit" style="padding: 8px 12px; background-color: #007bff; color: white; border: none; cursor: pointer;">
        <?php echo $servicio_a_editar ? 'Actualizar Servicio' : 'Añadir Servicio'; ?>
    </button>
    
    <?php if ($servicio_a_editar): ?>
        <a href="gestionar_servicios.php" style="margin-left: 10px; text-decoration: none; padding: 8px 12px; background-color: #6c757d; color: white;">Cancelar Edición</a>
    <?php endif; ?>
</form>


<h3>Servicios Actuales</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Duración (min)</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($servicios as $servicio): ?>
        <tr>
            <td><?php echo $servicio['id']; ?></td>
            <td><?php echo htmlspecialchars($servicio['nombre']); ?></td>
            <td><?php echo htmlspecialchars($servicio['duracion_minutos']); ?></td>
            <td>$<?php echo htmlspecialchars($servicio['precio']); ?></td>
            <td class="acciones">
                <a href="gestionar_servicios.php?action=edit&id=<?php echo $servicio['id']; ?>">Editar</a>
                
                <a href="gestionar_servicios.php?action=delete&id=<?php echo $servicio['id']; ?>" 
                   onclick="return confirm('¿Estás seguro de que quieres eliminar este servicio? Esta acción no se puede deshacer.');" 
                   style="color: red; margin-left: 10px;">
                   Eliminar
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
// 5. INCLUIR EL FOOTER
require 'admin_footer.php';
?>
<?php
// (Opcional pero recomendado)
// Obtenemos el ID de la reserva desde la URL para mostrarlo
// Ej: confirmacion.php?id=12
$reserva_id = $_GET['id'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva Confirmada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: grid;
            place-items: center;
            min-height: 90vh;
            margin: 0;
            color: #333;
        }
        .container {
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 2rem 3rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            max-width: 500px;
        }
        .container h1 {
            color: #28a745; /* Un verde de éxito */
            margin-top: 0;
        }
        .container p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
        .container .reserva-id {
            font-size: 1.2rem;
            font-weight: bold;
            color: #007bff;
        }
        .container a {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.75rem 1.5rem;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .container a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>✔ ¡Reserva Registrada!</h1>
        <p>¡Muchas gracias por elegirnos!</p>
        
        <?php if ($reserva_id): ?>
            <p>Tu cita ha sido registrada con el número de ID:</p>
            <p class="reserva-id"><?php echo htmlspecialchars($reserva_id); ?></p>
        <?php endif; ?>

        <p>Hemos enviado un correo de confirmación a tu email con todos los detalles. Por favor, revisa tu bandeja de entrada (y no olvides la carpeta de spam, por si acaso).</p>
        
        <a href="index.php">Hacer otra reserva</a>
    </div>

</body>
</html>
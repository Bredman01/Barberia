<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Gentleman's Cut - Reserva tu Cita</title>
    <link rel="icon" href="img/barberr.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary-dark: #1a1a1a;
            --color-accent-gold: #b8860b;
            --color-neutral-light: #f8f8f8;
            --color-text-secondary: #aaaaaa;
            --color-text-light: #ffffff;
            --font-heading: 'Merriweather', serif;
            --font-body: 'Open Sans', sans-serif;
        }

        body {
            font-family: var(--font-body);
            margin: 0;
            background-color: var(--color-primary-dark);
            color: var(--color-text-light);
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: url('https://source.unsplash.com/random/1600x900/?barbershop,interior'); /* Imagen de fondo elegante */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .container {
            background-color: rgba(26, 26, 26, 0.95); /* Fondo semitransparente oscuro */
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            max-width: 600px;
            width: 90%;
            text-align: center;
            border: 1px solid var(--color-accent-gold); /* Borde dorado */
        }
        
        .reserva-logo {
            width: 150px;
            height: auto;
            margin-bottom: 0.2rem;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        h2 {
            font-family: var(--font-heading);
            color: var(--color-accent-gold);
            font-size: 2.8rem;
            margin-bottom: 2rem;
            letter-spacing: 1.5px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--color-text-light);
            font-size: 1.1rem;
        }

        select, input[type="date"], input[type="text"], input[type="email"], input[type="tel"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid var(--color-accent-gold); /* Borde dorado */
            border-radius: 5px;
            background-color: #333; /* Fondo oscuro para inputs */
            color: var(--color-text-light);
            font-size: 1rem;
            box-sizing: border-box; /* Incluir padding en el ancho */
            appearance: none; /* Eliminar estilo nativo del select */
            -webkit-appearance: none;
            -moz-appearance: none;
        }
        select:focus, input:focus {
            outline: none;
            border-color: #ffd700; /* Oro brillante al enfocar */
            box-shadow: 0 0 8px rgba(184, 134, 11, 0.5);
        }

        /* Estilo para el input[type="date"] */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1); /* Pone el icono del calendario en blanco */
        }

        #horasDisponibles {
            margin-top: 2rem;
            margin-bottom: 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 10px; /* Espacio entre botones */
            justify-content: center;
            border-top: 1px solid var(--color-text-secondary);
            border-bottom: 1px solid var(--color-text-secondary);
            padding: 1.5rem 0;
        }

        .hora-btn {
            background-color: #444; /* Botón oscuro */
            color: var(--color-text-light);
            border: 1px solid var(--color-accent-gold);
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            font-size: 1rem;
            flex: 0 0 calc(33% - 10px); /* 3 botones por fila en pantallas medianas */
            max-width: 150px; /* Ancho máximo para el botón */
        }
        .hora-btn:hover {
            background-color: var(--color-accent-gold);
            color: var(--color-primary-dark);
            border-color: var(--color-accent-gold);
        }
        .hora-btn.seleccionado {
            background-color: var(--color-accent-gold);
            color: var(--color-primary-dark);
            border-color: #ffd700;
            box-shadow: 0 0 10px rgba(184, 134, 11, 0.7);
        }
        
        #datosCliente {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--color-text-secondary);
        }

        button[type="submit"] {
            background-color: var(--color-accent-gold);
            color: var(--color-primary-dark);
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: 100%;
        }
        button[type="submit"]:hover {
            background-color: #ffd700; /* Oro más brillante */
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 2rem;
            }
            h2 {
                font-size: 2rem;
            }
            .hora-btn {
                flex: 0 0 calc(48% - 10px); /* 2 botones por fila en móviles */
            }
        }
        @media (max-width: 480px) {
            .hora-btn {
                flex: 0 0 calc(100% - 10px); /* 1 botón por fila en móviles muy pequeños */
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <img src="img/barberr.png" alt="Logo Barbería" class="reserva-logo">
        <h2>Bienvenido a The Gentleman's Cut</h2>
        <p style="color: var(--color-text-secondary); margin-bottom: 2rem;">Experiencia, estilo y tradición en cada corte.</p>

        <form id="reservaForm">
            <div>
                <label for="servicio">Selecciona un Servicio:</label>
                <select id="servicio" name="servicio" required>
                    <option value="">-- Elija un servicio --</option>
                    <?php
                    require 'includes/db.php';
                    $stmt = $pdo->query("SELECT * FROM servicios");
                    while ($row = $stmt->fetch()) {
                        echo "<option value='{$row['id']}' data-duracion='{$row['duracion_minutos']}'>
                            " . htmlspecialchars($row['nombre']) . " (" . htmlspecialchars($row['duracion_minutos']) . " min) - $" . htmlspecialchars(number_format($row['precio'], 2)) . "
                        </option>";
                    }
                    ?>
                </select>
            </div>
            
            <div>
                <label for="fecha">Selecciona una Fecha:</label>
                <input type="date" id="fecha" name="fecha" required>
            </div>
            
            <div id="horasDisponibles">
                <p style="color: var(--color-text-secondary);">Selecciona un servicio y una fecha para ver las horas disponibles.</p>
            </div>
            
            <div id="datosCliente" style="display:none;">
                <input type="hidden" id="horaSeleccionada" name="hora">
                
                <label for="nombre">Tu Nombre:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej. Juan Pérez" required>
                
                <label for="email">Tu Correo Electrónico:</label>
                <input type="email" id="email" name="email" placeholder="ejemplo@dominio.com" required>
                
                <label for="telefono">Tu Teléfono (opcional):</label>
                <input type="tel" id="telefono" name="telefono" placeholder="Ej. +52 55 1234 5678">
                
                <button type="submit">Confirmar Mi Reserva</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
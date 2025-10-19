<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}
require '../includes/db.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Barbería The Gentleman's Cut</title>
    <link rel="icon" href="../img/barberr.png" type="image/png">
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
            background-color: var(--color-primary-dark); /* Fondo oscuro */
            color: var(--color-text-light); /* Texto claro por defecto */
            line-height: 1.6;
        }
        
        header { 
            background-color: var(--color-primary-dark); 
            padding: 1.5rem; 
            border-bottom: 2px solid var(--color-accent-gold); /* Borde dorado */
            text-align: center;
        }
        header h1 { 
            margin: 0; 
            font-family: var(--font-heading);
            font-size: 2.5rem;
            color: var(--color-accent-gold);
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }
        
        .header-logo {
            height: 6.5rem;
            width: auto;
            vertical-align: middle;
        }
        
        nav { 
            background: #2b2b2b; /* Un poco más claro que el primary-dark */
            padding: 0.75rem 0; 
            text-align: center;
        }
        nav ul { 
            list-style: none; 
            margin: 0; 
            padding: 0; 
            display: flex; 
            justify-content: center; /* Centrar los ítems del menú */
        }
        nav li { 
            margin: 0 1.5rem; /* Espaciado entre ítems */
        }
        nav a { 
            color: var(--color-text-light); 
            text-decoration: none; 
            font-weight: 600; 
            padding: 0.5rem 0;
            transition: color 0.3s ease, border-bottom 0.3s ease;
            border-bottom: 2px solid transparent; /* Para el efecto hover */
        }
        nav a:hover { 
            color: var(--color-accent-gold); 
            border-bottom: 2px solid var(--color-accent-gold);
        }
        
        main { 
            max-width: 1200px; 
            margin: 2rem auto; 
            padding: 2rem; 
            background: var(--color-neutral-light); /* Fondo claro para el contenido */
            border-radius: 8px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.2); /* Sombra más pronunciada */
            color: var(--color-primary-dark); /* Texto oscuro en el main */
        }

        h2, h3 {
            font-family: var(--font-heading);
            color: var(--color-primary-dark);
            border-bottom: 1px solid var(--color-text-secondary);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 1.5rem; 
            border: 1px solid var(--color-text-secondary);
        }
        th, td { 
            border: 1px solid #e0e0e0; 
            padding: 12px; 
            text-align: left; 
        }
        th { 
            background-color: var(--color-primary-dark); 
            color: var(--color-text-light);
            font-family: var(--font-heading);
        }
        tr:nth-child(even) { background-color: #f0f0f0; } /* Filas pares un poco más oscuras */
        
        .acciones a, button { 
            color: var(--color-accent-gold); 
            text-decoration: none; 
            margin-right: 10px; 
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .acciones a:hover { 
            text-decoration: underline; 
            background-color: var(--color-accent-gold);
            color: var(--color-text-light);
        }
        button {
            background-color: var(--color-accent-gold);
            color: var(--color-text-light);
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #a3750a; /* Tono más oscuro del dorado */
        }

        /* Estilos específicos para los estados */
        .estado-pendiente { color: #ffc107; font-weight: bold; } /* Amarillo */
        .estado-confirmada { color: #28a745; font-weight: bold; } /* Verde */
        .estado-cancelada { color: #dc3545; font-weight: bold; } /* Rojo */
        .estado-completada { color: #6c757d; font-weight: bold; } /* Gris */

        form div { margin-bottom: 15px; }
        form label { display: block; margin-bottom: 5px; font-weight: 600; color: var(--color-primary-dark); }
        form input[type="text"], 
        form input[type="number"], 
        form input[type="email"], 
        form input[type="tel"], 
        form input[type="date"], 
        form input[type="time"],
        form select {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
            box-sizing: border-box;
            background-color: #fff;
            color: var(--color-primary-dark);
        }
        form button[type="submit"] {
            background-color: var(--color-accent-gold);
            color: var(--color-text-light);
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        form button[type="submit"]:hover {
            background-color: #a3750a;
        }
        .error-message, .success-message {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 5px;
            font-weight: bold;
        }
        .error-message { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .success-message { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <header>
        <h1>
            <img src="../img/barberr.png" alt="Logo Barbería" class="header-logo">
            <span>Panel de Administración</span>
        </h1>
    </header>
    <nav>
        <ul>
            <li><a href="dashboard.php">Ver Reservas</a></li>
            <li><a href="gestionar_servicios.php">Gestionar Servicios</a></li>
            <li><a href="gestionar_horarios.php">Gestionar Horarios</a></li>
            <li><a href="logout.php">Cerrar Sesión (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</a></li>
        </ul>
    </nav>
    <main>
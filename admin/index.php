<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error_message = '';
if (isset($_GET['error']) && $_GET['error'] == '1') {
    $error_message = 'Usuario o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Admin - The Gentleman's Cut</title>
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
            background-color: var(--color-primary-dark);
            color: var(--color-text-light);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            
            /* (Opcional) Misma imagen de fondo que el index del cliente */
            background-image: url('https://source.unsplash.com/random/1600x900/?barbershop,interior');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .login-container {
            background-color: rgba(26, 26, 26, 0.95); /* Fondo semitransparente oscuro */
            padding: 2.5rem 3rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            width: 350px;
            max-width: 90%;
            text-align: center;
            border: 1px solid var(--color-accent-gold); /* Borde dorado */
        }
        
        .login-logo {
            width: 150px;
            height: auto;
            margin-bottom: 0.8rem;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        
        .login-container h2 {
            font-family: var(--font-heading);
            color: var(--color-accent-gold);
            font-size: 2.2rem;
            margin-bottom: 2rem;
            letter-spacing: 1px;
        }
        
        .login-container form div {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        
        .login-container label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--color-text-light);
            font-size: 1.1rem;
        }
        
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--color-accent-gold);
            border-radius: 5px;
            background-color: #333;
            color: var(--color-text-light);
            font-size: 1rem;
            box-sizing: border-box; /* Importante para que el padding no desborde */
        }
        
        .login-container input:focus {
            outline: none;
            border-color: #ffd700;
            box-shadow: 0 0 8px rgba(184, 134, 11, 0.5);
        }

        .login-container button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 5px;
            background-color: var(--color-accent-gold);
            color: var(--color-primary-dark); /* Texto oscuro en el botón */
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        
        .login-container button:hover {
            background-color: #ffd700; /* Oro más brillante */
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        
        .error-message {
            color: #f8d7da; /* Rojo claro para el texto */
            background-color: rgba(220, 53, 69, 0.3); /* Fondo rojo oscuro semitransparente */
            border: 1px solid #dc3545; /* Borde rojo */
            border-radius: 5px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <img src="../img/barberr.png" alt="Logo Barbería" class="login-logo">
        <h2>Acceso Admin</h2>

        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div>
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Ingresar</button>
        </form>
    </div>

</body>
</html>
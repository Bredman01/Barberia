"The Gentleman's Cut" es una aplicación web de reservas elegante y funcional diseñada para una barbería moderna y exclusiva. Permite a los clientes ver servicios, comprobar la disponibilidad en tiempo real y reservar citas. Incluye un panel de administración seguro para que el propietario gestione las reservas, los servicios y los horarios de trabajo.

El diseño sigue una estética "Clásico Moderno", utilizando una paleta de colores oscuros con acentos dorados para reflejar elegancia y exclusividad.

## ✨ Características Clave

### 🤵 Vista del Cliente (`index.php`)

* **Ver Servicios:** Lista de todos los servicios ofrecidos (corte, barba, tinte, etc.) cargados desde la base de datos.
* **Calendario Dinámico:** Selección de servicio y fecha que consulta la base de datos en tiempo real.
* **Lógica de Disponibilidad:** Muestra solo los *slots* de tiempo disponibles. Los horarios no laborales, días bloqueados (feriados) y citas ya reservadas no aparecen como opción.
* **Formulario de Reserva:** Formulario sencillo para que el cliente ingrese su nombre, email y teléfono.
* **Confirmación por Email:** El cliente recibe un correo de confirmación (estado "pendiente") al instante, enviado vía PHPMailer.

### 🔒 Panel de Administración (`/admin`)

* **Inicio de Sesión Seguro:** Acceso protegido por contraseña (hasheada con `password_hash`).
* **Dashboard de Reservas:** Vista cronológica de todas las reservas pendientes y confirmadas.
* **Gestión de Reservas:** El admin puede "Confirmar", "Cancelar" o "Marcar como Completada" cualquier reserva.
* **Notificaciones por Email:** Al "Confirmar" o "Cancelar", el cliente recibe automáticamente un segundo correo notificando el cambio de estado.
* **Gestión de Servicios (CRUD):** El admin puede Añadir, Editar o Eliminar los servicios que ofrece la barbería.
* **Gestión de Horarios:**
    * **Horario Semanal:** Permite definir las horas de apertura y cierre para cada día de la semana (Dom-Sáb).
    * **Bloqueo de Días:** Permite bloquear fechas específicas (feriados, vacaciones) para que no se puedan reservar.

## 💻 Tech Stack (Tecnologías Usadas)

* **Backend:** PHP 8.2 (Scripting del lado del servidor)
* **Frontend:** HTML5, CSS3, JavaScript (ES6)
* **Base de Datos:** MySQL (Gestionada con phpMyAdmin en XAMPP)
* **Servidor:** Apache (Servido a través de XAMPP)
* **Asincronismo:** jQuery-AJAX (Para la carga dinámica de horarios sin recargar la página)
* **Email:** PHPMailer (Para el envío de correos transaccionales vía SMTP de Gmail)
* **Dependencias:** Composer (Para gestionar PHPMailer)

## 🚀 Instalación y Puesta en Marcha (Local)

Sigue estos pasos para ejecutar el proyecto en tu máquina local.

### Prerrequisitos

* **XAMPP:** (v3.3.0 o similar) con **Apache** y **MySQL**.
* **Composer:** (v2 o superior) para la gestión de dependencias de PHP.
* **Navegador Web:** (Chrome, Firefox, etc.)
* **Cuenta de Gmail:** Con una **"Contraseña de Aplicación"** de 16 dígitos para el envío de correos.

### Pasos de Instalación

1.  **Clonar/Descargar el Repositorio:**
    Coloca la carpeta completa del proyecto (`barberia`) dentro de tu directorio `htdocs` de XAMPP.
    * Ruta: `C:\xampp\htdocs\barberia`

2.  **Iniciar XAMPP:**
    Abre el panel de control de XAMPP e inicia los módulos de **Apache** y **MySQL**.

3.  **Configurar la Base de Datos:**
    * Abre tu navegador y ve a `http://localhost/phpmyadmin`.
    * Crea una nueva base de datos llamada `barberia_db`.
    * Ve a la pestaña "SQL" y ejecuta el script de abajo para crear todas las tablas necesarias. (Ver "Estructura de la Base de Datos").

4.  **Instalar Dependencias de PHP:**
    * Abre una terminal (CMD o Git Bash).
    * Navega hasta la raíz de tu proyecto: `cd C:\xampp\htdocs\barberia`
    * Ejecuta Composer para instalar PHPMailer:
        ```bash
        composer install
        ```
    * Esto creará la carpeta `vendor` y el archivo `vendor/autoload.php`.

5.  **Configurar Credenciales de Email (¡Muy Importante!)**
    El envío de correos no funcionará hasta que configures tus credenciales SMTP. Debes editar **DOS** archivos:

    * `api/crear_reserva.php`
    * `admin/dashboard.php`

    En ambos archivos, busca y reemplaza las siguientes líneas con tu correo y tu **Contraseña de Aplicación de 16 letras** de Gmail:

    ```php
    $mail->Username   = 'TU_CORREO@gmail.com';
    $mail->Password   = 'LA_CONTRASENA_DE_16_LETRAS';
    $mail->setFrom('TU_CORREO@gmail.com', 'The Gentleman\'s Cut');
    ```


<br>

## 🗃️ Estructura de la Base de Datos (`barberia_db`)

<details>
  <summary>Haz clic para ver el script SQL de la base de datos</summary>

  ```sql
  -- Tabla para los servicios
  CREATE TABLE `servicios` (
    `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nombre` varchar(100) NOT NULL,
    `duracion_minutos` int(11) NOT NULL,
    `precio` decimal(10,2) NOT NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

  -- Tabla para los horarios de trabajo (0=Domingo, 1=Lunes...)
  CREATE TABLE `horarios_trabajo` (
    `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `dia_semana` int(11) NOT NULL,
    `hora_apertura` time DEFAULT NULL,
    `hora_cierre` time DEFAULT NULL,
    `esta_activo` tinyint(1) DEFAULT 1
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

  -- Tabla para bloquear días específicos
  CREATE TABLE `dias_bloqueados` (
    `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `fecha` date NOT NULL,
    `motivo` varchar(255) DEFAULT NULL,
    UNIQUE KEY `fecha` (`fecha`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

  -- Tabla principal para las reservas
  CREATE TABLE `reservas` (
    `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id_servicio` int(11) NOT NULL,
    `nombre_cliente` varchar(100) NOT NULL,
    `email_cliente` varchar(100) NOT NULL,
    `telefono_cliente` varchar(20) DEFAULT NULL,
    `fecha_hora_inicio` datetime NOT NULL,
    `fecha_hora_fin` datetime NOT NULL,
    `estado` enum('pendiente','confirmada','cancelada','completada') DEFAULT 'pendiente',
    `creada_en` timestamp NOT NULL DEFAULT current_timestamp(),
    KEY `id_servicio` (`id_servicio`),
    CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

  -- Tabla para el administrador
  CREATE TABLE `admin_usuarios` (
    `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `username` varchar(50) NOT NULL,
    `password_hash` varchar(255) NOT NULL,
    UNIQUE KEY `username` (`username`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

  -- Inserts de datos iniciales
  INSERT INTO `servicios` (`nombre`, `duracion_minutos`, `precio`) VALUES
  ('Corte de cabello', 30, 15.00),
  ('Barba', 20, 10.00),
  ('Cejas', 15, 8.00),
  ('Corte + Barba + Cejas', 60, 30.00),
  ('Tinte de cabello', 90, 40.00);

  INSERT INTO `horarios_trabajo` (`dia_semana`, `hora_apertura`, `hora_cierre`, `esta_activo`) VALUES
  (0, '09:00:00', '17:00:00', 0),
  (1, '09:00:00', '17:00:00', 1),
  (2, '09:00:00', '17:00:00', 1),
  (3, '09:00:00', '17:00:00', 1),
  (4, '09:00:00', '17:00:00', 1),
  (5, '09:00:00', '17:00:00', 1),
  (6, '10:00:00', '14:00:00', 1);
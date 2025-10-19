// js/main.js
$(document).ready(function() {
    
    // 1. Cuando el usuario cambia el servicio O la fecha
    $('#servicio, #fecha').on('change', function() {
        var servicioId = $('#servicio').val();
        var fecha = $('#fecha').val();
        
        if (servicioId && fecha) {
            // Escondemos el form de cliente por si estaba visible
            $('#datosCliente').hide();
            
            // Hacemos la llamada AJAX a nuestro script PHP
            $.ajax({
                url: 'api/get_disponibilidad.php',
                type: 'GET',
                data: {
                    servicio_id: servicioId,
                    fecha: fecha
                },
                dataType: 'json',
                success: function(response) {
                    var $horasDiv = $('#horasDisponibles');
                    $horasDiv.empty(); // Limpiamos horas anteriores
                    
                    if (response.error) {
                        $horasDiv.html('<p>' + response.error + '</p>');
                    } else if (response.length === 0) {
                        $horasDiv.html('<p>No hay horas disponibles para este día.</p>');
                    } else {
                        // Creamos botones para cada hora disponible
                        response.forEach(function(hora) {
                            var btn = $('<button type="button" class="hora-btn">' + hora + '</button>');
                            btn.data('hora', hora); // Guardamos la hora en el botón
                            $horasDiv.append(btn);
                        });
                    }
                },
                error: function() {
                    $('#horasDisponibles').html('<p>Error al cargar la disponibilidad.</p>');
                }
            });
        }
    });

    // 2. Cuando el usuario HACE CLIC en una hora
    $('#horasDisponibles').on('click', '.hora-btn', function() {
        var hora = $(this).data('hora');
        
        // Marcamos el botón seleccionado
        $('.hora-btn').removeClass('seleccionado');
        $(this).addClass('seleccionado');
        
        // Guardamos la hora en el input oculto
        $('#horaSeleccionada').val(hora);
        
        // Mostramos el formulario de datos del cliente
        $('#datosCliente').slideDown();
    });

    // 3. Cuando el usuario ENVÍA la reserva
    $('#reservaForm').on('submit', function(e) {
        e.preventDefault(); // Evitamos que el formulario se envíe normalmente

        // (Aquí deberías añadir validación de campos)
        
        var formData = $(this).serialize(); // Recoge todos los datos del form

        $.ajax({
            url: 'api/crear_reserva.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Redirigir a la página de confirmación
                    window.location.href = 'confirmacion.php?id=' + response.reserva_id;
                } else {
                    alert('Error: ' + response.error);
                }
            },
            error: function() {
                alert('Ocurrió un error en el servidor.');
            }
        });
    });
});
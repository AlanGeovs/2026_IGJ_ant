</main>
    <footer class="bg-primary-custom text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">© <?php echo date("Y"); ?> Sistema Integral de Seguimiento a Evaluaciones para Titulación 286. Todos los derechos reservados.</p>
        </div>
    </footer>
     <!--<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>-->
    
    <!--<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RMRDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>-->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


    <!--paginación prueba-->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

    <script src="../../assets/js/main.js"></script>


    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"/>
    
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>




    <script src="https://www.paypal.com/sdk/js?client-id=AQB0NZ0H54w8oKnPvGjXAyW0HKGVVMc8W0roJ9wFEcgAqpY0WKRsxsCO2Bm2oYxhmBiGQDveHDrLixLP&currency=MXN"></script>




<!--logica paypal-->
<script>
    // Lógica para renderizar los botones de PayPal
    <?php foreach ($costos as $key => $costo): ?>
    <?php if (!$costo['pagado']): ?>
    
    // Genera el botón solo si el pago está PENDIENTE
    paypal.Buttons({
        
        // 1. CREACIÓN DE LA ORDEN: Define el monto y la descripción
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    description: "Pago de <?php echo $costo['nombre']; ?>",
                    amount: {
                        value: '<?php echo $costo['monto']; ?>',
                        currency_code: 'MXN'
                    }
                }]
            });
        },
        
        // 2. CAPTURA DE LA ORDEN: Se ejecuta después de que el usuario aprueba el pago en PayPal
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                // 3. ENVÍO AL SERVIDOR: Confirma el pago al script PHP (`procesar_pago.php`)
                fetch('procesar_pago.php', {
                    method: 'post',
                    headers: {
                        'content-type': 'application/json'
                    },
                    body: JSON.stringify({
                        orderID: data.orderID,
                        concepto: '<?php echo $key; ?>', // 'teorica' o 'practica'
                        monto: '<?php echo $costo['monto']; ?>'
                    })
                }).then(function(response) {
                    return response.json();
                }).then(function(serverDetails) {
                    if (serverDetails.success) {
                        alert('✅ Pago completado con éxito. Su estado ha sido actualizado.');
                        window.location.reload(); // Recargar para mostrar el estado 'COMPLETADO'
                    } else {
                        alert('⚠️ El pago se completó en PayPal, pero falló el registro en el sistema. Contacte a soporte.');
                    }
                }).catch(function(error) {
                     alert('🔴 Error de conexión con el servidor.');
                });
            });
        },
        
        // 4. MANEJO DE ERRORES:
        onCancel: function (data) {
            console.log('Pago cancelado:', data);
        },
        onError: function (err) {
            alert("❌ Ocurrió un error con PayPal. Consulte la consola.");
            console.error('Error de PayPal:', err);
        }
    }).render('#paypal-button-container-<?php echo $key; ?>'); // RENDERIZAR el botón en el div correspondiente

    <?php endif; ?>
    <?php endforeach; ?>
</script>




<!--select2 para el ancho de los que fallaban-->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        
        // 1. Perfil (Carrera)
        $('#select_perfil').select2({
            dropdownAutoWidth: true,
            width: '100%',
            placeholder: "Seleccione Carrera",
            allowClear: true 
        });

        // 2. Institución Educativa de Procedencia
        $('#select_institucion').select2({
            dropdownAutoWidth: true,
            width: '100%',
            placeholder: "-- Seleccione una Institución --",
            allowClear: true 
        });
        
        // 3. Entidad de Solicitud (Nuevo)
        $('#select_entidad').select2({
            dropdownAutoWidth: true,
            width: '100%',
            placeholder: "-- Seleccione un Estado --",
            allowClear: true 
        });
    });
</script>

<script>
    $(document).ready(function() {
        
        // 1. Inicializar Perfil (Carrera)
        $('#select_perfil').select2({
            dropdownAutoWidth: true,
            width: '100%',
            placeholder: "Seleccione Carrera",
            allowClear: true 
        });

        // 2. Inicializar Institución Educativa de Procedencia
        $('#select_institucion').select2({
            dropdownAutoWidth: true,
            width: '100%',
            placeholder: "-- Seleccione una Institución --",
            allowClear: true 
        });
    });
</script>
</body>
</html>
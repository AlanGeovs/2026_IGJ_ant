<?php
require_once '../../includes/config.php';
require_once '../../includes/_header.php';
// CRÍTICO: Incluir la configuración de Mercado Pago para usar la PUBLIC KEY en el frontend
require_once '../../includes/mp_config.php'; 

// Asegurar que solo el alumno acceda
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "alumno") {
    header("location: /acuerdo286/index.php");
    exit;
}

$user_id = $_SESSION['id']; 

// 1. OBTENER EL ESTADO DE PAGO DEL ALUMNO
$sql = "SELECT pago_teorica, pago_practica FROM alumnos286 WHERE id = ?";
$pago_status = ['pago_teorica' => 0, 'pago_practica' => 0];

if ($stmt = mysqli_prepare($link, $sql)) {
    // Usaremos el folio como identificador para asegurar la consulta
    $folio_alumno = $_SESSION['username']; // Usar el folio que es el username
    
    // Cambiar la consulta para usar folio si el ID de SESSION es de la tabla USERS
    $sql_status = "SELECT pago_teorica, pago_practica FROM alumnos286 WHERE folio_identificacion = ?"; 

    if ($stmt = mysqli_prepare($link, $sql_status)) {
        mysqli_stmt_bind_param($stmt, "s", $folio_alumno); // Usar 's' para string/folio
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) == 1) {
            $pago_status = mysqli_fetch_assoc($result);
        }
        mysqli_stmt_close($stmt);
    }
}

// 2. DEFINICIÓN DE COSTOS
$costos = [
    'teorica' => ['nombre' => 'Evaluación Teórica', 'monto' => 3000.00, 'pagado' => $pago_status['pago_teorica']],
    'practica' => ['nombre' => 'Evaluación Práctica', 'monto' => 12000.00, 'pagado' => $pago_status['pago_practica']]
];
?>

<div class="container my-5">
    <h2 class="mb-4 text-academia-dark">💳 Realización de Pagos</h2>
    <p>A continuación se muestra el desglose de costos de su evaluación. Utilice los botones para realizar el pago de las cuotas pendientes.</p>

    <div class="card shadow-lg">
        <div class="card-header bg-academia text-white">
            <h5 class="mb-0">Tabla de Costos de Evaluación</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="thead-light">
                    <tr>
                        <th>Concepto de Pago</th>
                        <th>Costo</th>
                        <th>Estado</th>
                        <th>PayPal (Tarjeta / Cuenta)</th> <th>Mercado Pago</th> </tr>
                </thead>
                <tbody>
                    <?php foreach ($costos as $key => $costo): ?>
                    <tr>
                        <td><?php echo $costo['nombre']; ?></td>
                        <td>$<?php echo number_format($costo['monto'], 2); ?> MXN</td>
                        <td class="text-black">
                            <?php if ($costo['pagado']): ?>
                                <span class="badge bg-success text-white">COMPLETADO</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-white">PENDIENTE</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-black">
                            <?php if (!$costo['pagado']): ?>
                                <div id="paypal-button-container-<?php echo $key; ?>"></div>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>Pagado</button>
                            <?php endif; ?>
                        </td>
                        <td class="text-black">
                            <?php if (!$costo['pagado']): ?>
                                <button class="btn btn-primary mp-checkout-btn" 
                                        data-concepto="<?php echo $key; ?>" 
                                        data-monto="<?php echo $costo['monto']; ?>">
                                    Pagar con Mercado Pago
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>Pagado</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://www.paypal.com/sdk/js?client-id=AQB0NZ0H54w8oKnPvGjXAyW0HKGVVMc8W0roJ9wFEcgAqpY0WKRsxsCO2Bm2oYxhmBiGQDveHDrLixLP&currency=MXN"></script>

<script src="https://sdk.mercadopago.com/js/v2"></script>


<script>
    // ====================================================================
    // LÓGICA DE PAYPAL (EXISTENTE)
    // ====================================================================
    <?php foreach ($costos as $key => $costo): ?>
    <?php if (!$costo['pagado']): ?>
    
    paypal.Buttons({
        // 1. Configuración de la transacción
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
        
        // 2. Captura de la transacción (cuando el usuario aprueba)
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                
                // Envía el orderID al servidor para la VERIFICACIÓN CRÍTICA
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
                        alert('✅ Pago completado con éxito. Su estado ha sido actualizado. ID de Orden: ' + data.orderID);
                        window.location.reload(); 
                    } else {
                        alert('⚠️ Error en el registro del pago: ' + serverDetails.message);
                        window.location.reload(); 
                    }
                }).catch(function(error) {
                     alert('🔴 Error de conexión con el servidor. Intente más tarde.');
                     window.location.reload(); 
                });
            });
        },
        
        // 4. Manejo de cancelación o error
        onCancel: function (data) {
            alert("El pago fue cancelado.");
        },
        onError: function (err) {
            alert("❌ Ocurrió un error con PayPal. Revise la consola.");
            console.error('Error de PayPal:', err);
        }
    }).render('#paypal-button-container-<?php echo $key; ?>'); // Renderiza en el div específico

    <?php endif; ?>
    <?php endforeach; ?>


    // ====================================================================
    // LÓGICA DE MERCADO PAGO (NUEVA)
    // ====================================================================
    
    // CRÍTICO: Inicializar Mercado Pago con la Clave Pública
    const mp = new MercadoPago('<?php echo MP_PUBLIC_KEY; ?>', {
        locale: 'es-MX'
    });

    document.querySelectorAll('.mp-checkout-btn').forEach(button => {
        button.addEventListener('click', function() {
            const concepto = this.getAttribute('data-concepto');
            const monto = this.getAttribute('data-monto');
            const buttonElement = this;

            buttonElement.disabled = true;
            buttonElement.textContent = 'Procesando...';

            // 1. Llamar al servidor PHP (procesar_mp.php) para crear la Preferencia de Pago
            fetch('procesar_mp.php', { 
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    concepto: concepto,
                    monto: monto
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.preferenceId) {
                    // 2. Inicializa el checkout con el ID de preferencia obtenido
                    mp.checkout({
                        preference: { id: data.preferenceId }
                    }).open(); // Abre la ventana de pago de Mercado Pago
                    
                    // Nota: No se recarga la página aquí. La recarga la manejará el retorno de Mercado Pago
                    // al script procesar_pago.php (que configuramos anteriormente).
                } else {
                    alert('Error al crear la orden de pago: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error de conexión con el servidor. Intente más tarde.');
            })
            .finally(() => {
                 // Rehabilitar el botón si no se pudo abrir el checkout
                 buttonElement.disabled = false;
                 buttonElement.textContent = 'Pagar con Mercado Pago';
            });
        });
    });
</script>

<?php 
mysqli_close($link);
require_once '../../includes/_footer.php'; 
?>
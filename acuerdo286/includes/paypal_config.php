<?php
// Configuración de credenciales de PayPal

// CRÍTICO: Reemplaza estos valores con tus credenciales REALES (Live)
// o con tus credenciales de SANDBOX si estás en entorno de prueba.

// Entorno de prueba (Sandbox)
define('PAYPAL_CLIENT_ID', 'AQB0NZ0H54w8oKnPvGjXAyW0HKGVVMc8W0roJ9wFEcgAqpY0WKRsxsCO2Bm2oYxhmBiGQDveHDrLixLP');
define('PAYPAL_SECRET', 'EFtUy8vaDKvKKJVKpTOQoS-wavD0Wmavfk8-kr8BdZPXfSTnuepDUqNmMFoRur-9mioLUZxPUuIodgPU');
define('PAYPAL_API_BASE_URL', 'https://api-m.sandbox.paypal.com');

// Para entorno de producción (Live), usarías:
/*
define('PAYPAL_CLIENT_ID', 'TU_CLIENT_ID_DE_LIVE');
define('PAYPAL_SECRET', 'TU_SECRET_DE_LIVE');
define('PAYPAL_API_BASE_URL', 'https://api-m.paypal.com');
*/
?>
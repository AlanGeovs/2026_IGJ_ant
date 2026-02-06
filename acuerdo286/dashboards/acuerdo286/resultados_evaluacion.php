<?php
// /acuerdo286/dashboards/acuerdo286/resultados_evaluacion.php

// ***************************************************************
// SOLUCIÓN AL WARNING "Cannot modify header information"
// Inicia el buffering de salida para permitir redirecciones tardías
// ***************************************************************
ob_start(); 

// Asegúrate de que las rutas a config.php y _header.php sean correctas
require_once '../../includes/config.php';
// Iniciar sesión (si no está ya en config.php)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../../includes/_header.php'; 

// VERIFICACIÓN DE ROL
if (!isset($_SESSION["role"]) || ($_SESSION["role"] != "administrador" && $_SESSION["role"] != "acuerdo286")) {
    header("location: /acuerdo286/index");
    exit;
}

$usuario_id = isset($_SESSION["id"]) ? (int)$_SESSION["id"] : NULL;

$search_id = $_GET['search_id'] ?? '';
$alumno_data = null;
$resultado_data = [];
$general_msg = "";

// Variables para los nuevos campos y las sumas
$calificacion_trabajo_escrito = null;
$calificacion_presentacion = null;
$calificacion_sinodales = null;
$calificacion_practica = null; // Se calculará
$calificacion_global = null;   // Se calculará
// ***************************************************************
// ** NUEVO CAMPO **
$calificacion_numerica_global = null; // Se calculará en PHP y JS
// ***************************************************************


// ***************************************************************
// ** NUEVO: Manejo de Mensajes de Sesión **
// ***************************************************************
if (isset($_SESSION['success_message'])) {
    $general_msg = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Limpia el mensaje para que no aparezca de nuevo
}
if (isset($_SESSION['error_message'])) {
    $general_msg = $_SESSION['error_message'];
    unset($_SESSION['error_message']); // Limpia el mensaje
}
// ***************************************************************


// ***************************************************************
// 1. LÓGICA DE BÚSQUEDA DEL ALUMNO Y CARGA DE RESULTADOS
// ** MODIFICACIÓN: Captura de parámetros de filtrado y paginación **
// ***************************************************************

// Parámetros de filtrado
$filtro_folio = $_GET['filtro_folio'] ?? '';
$filtro_fecha_inicio = $_GET['filtro_fecha_inicio'] ?? '';
$filtro_fecha_fin = $_GET['filtro_fecha_fin'] ?? '';

// Parámetros de paginación
$registros_por_pagina = 3;
$pagina_actual = $_GET['pagina'] ?? 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;


if (!empty($search_id)) {
    // Buscar alumno por ID (integer) o Folio (string).
    $sql_alumno = "SELECT id, nombres, primer_apellido, folio_identificacion FROM alumnos286 WHERE id = ? OR folio_identificacion = ?";
    if ($stmt = mysqli_prepare($link, $sql_alumno)) {
        mysqli_stmt_bind_param($stmt, "is", $search_id, $search_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($result)) {
            $alumno_data = $row;
            
            // 2. Cargar resultados existentes usando el folio_identificacion
            $sql_resultados = "SELECT * FROM resultados_evaluacion WHERE folio_identificacion = ?";
            if ($stmt_res = mysqli_prepare($link, $sql_resultados)) {
                mysqli_stmt_bind_param($stmt_res, "s", $alumno_data['folio_identificacion']);
                mysqli_stmt_execute($stmt_res);
                $result_res = mysqli_stmt_get_result($stmt_res);
                $resultado_data = mysqli_fetch_assoc($result_res);
                mysqli_stmt_close($stmt_res);

                // Cargar los desgloses (si existen datos)
                if ($resultado_data) {
                    $calificacion_trabajo_escrito = $resultado_data['calificacion_trabajo_escrito'] ?? null;
                    $calificacion_presentacion = $resultado_data['calificacion_presentacion'] ?? null;
                    $calificacion_sinodales = $resultado_data['calificacion_sinodales'] ?? null;
                    $calificacion_practica = $resultado_data['calificacion_practica'] ?? null;
                    $calificacion_global = $resultado_data['calificacion_global'] ?? null;
                    // ***************************************************************
                    // ** NUEVO: Cargar la calificación numérica global existente **
                    $calificacion_numerica_global = $resultado_data['calificacion_numerica_global'] ?? null;
                    // ***************************************************************
                }
            }
            
        } else {
            $general_msg = "<div class='alert alert-warning'>⚠️ Sustentante no encontrado con el ID/Folio proporcionado.</div>";
        }
        mysqli_stmt_close($stmt);
    }
}

// ***************************************************************
// ** FUNCIÓN PARA CALCULAR LA CALIFICACIÓN NUMÉRICA GLOBAL EN PHP **
// ***************************************************************
function calcular_calificacion_numerica($calificacion_global) {
    if ($calificacion_global === null) return null;
    $global = (int)$calificacion_global;

    if ($global >= 169 && $global <= 191) return 5;
    if ($global >= 192 && $global <= 234) return 6;
    if ($global >= 235 && $global <= 275) return 7;
    if ($global >= 276 && $global <= 322) return 8;
    if ($global >= 323 && $global <= 395) return 9; // Fusiona 323-369 y 370-395
    if ($global >= 396 && $global <= 420) return 10;
    
    return null; // Si está fuera del rango definido o si el valor es menor a 169
}


// ***************************************************************
// 2. LÓGICA DE PROCESAMIENTO (UPDATE/INSERT)
// ** MODIFICACIÓN: Agregar manejo del nuevo campo calculado **
// ***************************************************************
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['folio_identificacion'])) {
    
    // Capturar el folio como string
    $folio_id = trim($_POST['folio_identificacion']); 
    $is_update = $_POST['is_update'] == 'true'; // Determinar si es UPDATE o INSERT
    
    // Captura de los 3 Desgloses y Calificación Teórica
    // Usar NULL si el campo de texto está vacío
    $calificacion_teorica = $_POST['update_calificacion_teorica'] !== '' ? (int)$_POST['update_calificacion_teorica'] : null;
    $calificacion_trabajo_escrito = $_POST['update_calificacion_trabajo_escrito'] !== '' ? (int)$_POST['update_calificacion_trabajo_escrito'] : null;
    $calificacion_presentacion = $_POST['update_calificacion_presentacion'] !== '' ? (int)$_POST['update_calificacion_presentacion'] : null;
    $calificacion_sinodales = $_POST['update_calificacion_sinodales'] !== '' ? (int)$_POST['update_calificacion_sinodales'] : null;
    
    // CÁLCULO AUTOMÁTICO DE CALIFICACIONES SUMADAS
    $suma_practica = 0;
    $has_practica_data = false;
    
    if ($calificacion_trabajo_escrito !== null) { $suma_practica += $calificacion_trabajo_escrito; $has_practica_data = true; }
    if ($calificacion_presentacion !== null) { $suma_practica += $calificacion_presentacion; $has_practica_data = true; }
    if ($calificacion_sinodales !== null) { $suma_practica += $calificacion_sinodales; $has_practica_data = true; }
    
    // Si se capturó algún desglose, calificacion_practica es la suma, sino es NULL.
    $calificacion_practica = $has_practica_data ? $suma_practica : null;
    
    // Calificación Global (Práctica + Teórica). Debe ser NULL si alguna es NULL.
    if ($calificacion_practica !== null && $calificacion_teorica !== null) {
        $calificacion_global = $calificacion_practica + $calificacion_teorica;
    } else {
        $calificacion_global = null;
    }
    
    // ***************************************************************
    // ** NUEVO: Cálculo de Calificación Numérica Global **
    $calificacion_numerica_global = calcular_calificacion_numerica($calificacion_global);
    // ***************************************************************
    // FIN CÁLCULO
    
    // Capturar el resto de los campos de fecha y resultado (usar NULL si está vacío)
    $fecha_teorica = $_POST['update_fecha_teorica'] ?: null;
    $resultado_teorica = $_POST['update_resultado_teorica'] ?: null;
    
    $fecha_practica = $_POST['update_fecha_practica'] ?: null;
    $resultado_practica = $_POST['update_resultado_practica'] ?: null;
    
    $resultado_global = $_POST['update_resultado_global'] ?: null;
    $fecha_global = $_POST['update_fecha_global'] ?: null;

    $params = [];
    $tipos = "";
    $success_msg = "";
    $error_msg = "";

    // Lógica para INSERT o UPDATE
    if ($is_update) {
        // UPDATE (Modificación de registro existente)
        $sql = "UPDATE resultados_evaluacion SET 
                    fecha_teorica = ?, resultado_teorica = ?, calificacion_teorica = ?, 
                    fecha_practica = ?, resultado_practica = ?, 
                    calificacion_trabajo_escrito = ?, calificacion_presentacion = ?, calificacion_sinodales = ?, calificacion_practica = ?,
                    resultado_global = ?, calificacion_global = ?, fecha_global = ?, calificacion_numerica_global = ?, 
                    usuario_modificacion_id = ?
                WHERE folio_identificacion = ?"; // <-- TOTAL: 15
        
        // MODIFICACIÓN: 15 tipos (14 del SET + 1 del WHERE). 
        // Tipos: s s i s s i i i i s i s i i s
        $tipos = "ssissiiiisisiis"; // CORREGIDO (15 caracteres)
        
        $params = [
            $fecha_teorica, $resultado_teorica, $calificacion_teorica,
            $fecha_practica, $resultado_practica,
            $calificacion_trabajo_escrito, $calificacion_presentacion, $calificacion_sinodales, $calificacion_practica, 
            $resultado_global, $calificacion_global, $fecha_global, $calificacion_numerica_global,
            $usuario_id, 
            $folio_id 
        ];
        $success_msg = "<div class='alert alert-success'>✅ Resultados del sustentante actualizados con éxito.</div>";
        $error_msg = "❌ Error al actualizar los resultados.";

    } else {
        // INSERT (Creación de un nuevo registro)
        $sql = "INSERT INTO resultados_evaluacion (
                    folio_identificacion, fecha_teorica, resultado_teorica, calificacion_teorica, 
                    fecha_practica, resultado_practica, 
                    calificacion_trabajo_escrito, calificacion_presentacion, calificacion_sinodales, calificacion_practica,
                    resultado_global, calificacion_global, fecha_global, calificacion_numerica_global, usuario_alta_id, usuario_modificacion_id
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // 14 Parámetros: s s s i s s i i i i s i s i
        
        // ***************************************************************
        // ** CORRECCIÓN DEFINITIVA DE ERROR FATAL (ArgumentCountError) **
        // La cadena debe tener exactamente 14 caracteres:
        $tipos = "sssissiiiisisiii"; 
        // ***************************************************************
        
        $params = [
            $folio_id, // Folio de identificación para el INSERT
            $fecha_teorica, $resultado_teorica, $calificacion_teorica,
            $fecha_practica, $resultado_practica,
            $calificacion_trabajo_escrito, $calificacion_presentacion, $calificacion_sinodales, $calificacion_practica, 
            $resultado_global, $calificacion_global, $fecha_global, $calificacion_numerica_global, $usuario_id, $usuario_id
        ];
        $success_msg = "<div class='alert alert-success'>✅ Registro de resultados creado con éxito.</div>";
        $error_msg = "❌ Error al crear el registro de resultados.";
    }

    if ($stmt = mysqli_prepare($link, $sql)) {
        
        // Manejo de parámetros de referencia
        $bind_types = $tipos;
        $bind_params = array($stmt, $bind_types); 
        for ($i = 0; $i < count($params); $i++) {
            $bind_params[] = &$params[$i]; 
        }
        // Esta línea es la que causaba el error 257 cuando $tipos era incorrecto:
        call_user_func_array('mysqli_stmt_bind_param', $bind_params);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_message'] = $success_msg; 
            
            // Redirigir usando el folio_id para recargar los datos
            header("location: resultados_evaluacion.php?search_id=" . urlencode($folio_id));
            exit;
        } else {
            $full_error_msg = "<div class='alert alert-danger'>{$error_msg} (MySQL Error: " . mysqli_error($link) . ")</div>";
            $_SESSION['error_message'] = $full_error_msg;
            
            // Redirigir para limpiar el POST y mostrar el mensaje de error.
            header("location: resultados_evaluacion.php?search_id=" . urlencode($folio_id));
            exit;
        }
        mysqli_stmt_close($stmt);
    }
}

// ***************************************************************
// 3. LISTA DE ALUMNOS PENDIENTES DE EVALUACIÓN (INCOMPLETA O INEXISTENTE)
// ** MODIFICACIÓN: Aplicar FILTROS y PAGINACIÓN **
// ***************************************************************
$alumnos_pendientes = [];

// Lista de campos clave que deben estar llenos
$campos_requeridos = [
    'calificacion_global', 'calificacion_trabajo_escrito', 'calificacion_presentacion',
    'calificacion_sinodales', 'calificacion_practica', 'calificacion_teorica',
    'fecha_global', 'fecha_teorica', 'fecha_practica',
    'resultado_global', 'resultado_teorica', 'resultado_practica',
    'calificacion_numerica_global' // ** NUEVO CAMPO REQUERIDO **
];

// Generar la condición WHERE dinámica para verificar campos NULL
// La condición base es: (r.folio_identificacion IS NULL) OR (cualquier campo requerido IS NULL)
$or_conditions = [];
foreach ($campos_requeridos as $campo) {
    // Verificamos si alguno de los campos clave es NULL.
    $or_conditions[] = "r.{$campo} IS NULL";
}
$base_condition = "r.folio_identificacion IS NULL OR (" . implode(" OR ", $or_conditions) . ")";

// Array para parámetros de la consulta filtrada
$bind_params_filtered = [];
$bind_types_filtered = "";

// Lógica de filtrado dinámico
$filter_conditions = "";

// Filtro por Folio
if (!empty($filtro_folio)) {
    $filter_conditions .= " AND a.folio_identificacion LIKE ?";
    $bind_types_filtered .= "s";
    $bind_params_filtered[] = "%" . $filtro_folio . "%"; // Búsqueda parcial con comodines
}

// Filtro por Rango de Fechas
if (!empty($filtro_fecha_inicio) && !empty($filtro_fecha_fin)) {
    $filter_conditions .= " AND a.fecha_registro BETWEEN ? AND ?";
    $bind_types_filtered .= "ss";
    $bind_params_filtered[] = $filtro_fecha_inicio;
    // Se añade ' 23:59:59' a la fecha fin para incluir todo el día
    $bind_params_filtered[] = $filtro_fecha_fin . ' 23:59:59'; 
} elseif (!empty($filtro_fecha_inicio)) {
    $filter_conditions .= " AND a.fecha_registro >= ?";
    $bind_types_filtered .= "s";
    $bind_params_filtered[] = $filtro_fecha_inicio;
} elseif (!empty($filtro_fecha_fin)) {
    $filter_conditions .= " AND a.fecha_registro <= ?";
    $bind_types_filtered .= "s";
    $bind_params_filtered[] = $filtro_fecha_fin . ' 23:59:59';
}

// ----------------------------------------------------
// 3.1. Consulta para CONTAR el total de registros filtrados
// ----------------------------------------------------
$sql_count = "SELECT 
    COUNT(DISTINCT a.folio_identificacion) AS total
FROM 
    alumnos286 a
LEFT JOIN 
    resultados_evaluacion r ON a.folio_identificacion = r.folio_identificacion
WHERE 
    ({$base_condition})
    {$filter_conditions}";

$total_registros = 0;
if ($stmt_count = mysqli_prepare($link, $sql_count)) {
    // Vincular parámetros de filtro si existen
    if (!empty($bind_types_filtered)) {
        $bind_refs = array($stmt_count, $bind_types_filtered);
        for ($i = 0; $i < count($bind_params_filtered); $i++) {
            $bind_refs[] = &$bind_params_filtered[$i];
        }
        call_user_func_array('mysqli_stmt_bind_param', $bind_refs);
    }

    mysqli_stmt_execute($stmt_count);
    $result_count = mysqli_stmt_get_result($stmt_count);
    $row_count = mysqli_fetch_assoc($result_count);
    $total_registros = $row_count['total'];
    mysqli_stmt_close($stmt_count);
}
$total_paginas = ceil($total_registros / $registros_por_pagina);
// Asegurarse de que la página actual esté dentro de los límites
$pagina_actual = max(1, min($pagina_actual, $total_paginas > 0 ? $total_paginas : 1));
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// ----------------------------------------------------
// 3.2. Consulta para OBTENER los registros con límites y filtros
// ----------------------------------------------------
$sql_pendientes = "SELECT 
    a.folio_identificacion, 
    a.nombres, 
    a.primer_apellido,
    a.fecha_registro,
    r.id AS resultado_id
FROM 
    alumnos286 a
LEFT JOIN 
    resultados_evaluacion r ON a.folio_identificacion = r.folio_identificacion
WHERE 
    ({$base_condition})
    {$filter_conditions}
GROUP BY
    a.folio_identificacion, a.nombres, a.primer_apellido, a.fecha_registro, r.id
ORDER BY 
    a.fecha_registro ASC
LIMIT ?, ?"; // Añadir LIMIT y OFFSET

if ($stmt_pendientes = mysqli_prepare($link, $sql_pendientes)) {
    
    // Preparar el array de parámetros para la sentencia con LIMIT
    $bind_types_final = $bind_types_filtered . "ii"; // Añade 'ii' para LIMIT y OFFSET
    $bind_params_final = $bind_params_filtered;
    $bind_params_final[] = $offset;
    $bind_params_final[] = $registros_por_pagina;

    // Vincular todos los parámetros
    $bind_refs = array($stmt_pendientes, $bind_types_final);
    for ($i = 0; $i < count($bind_params_final); $i++) {
        $bind_refs[] = &$bind_params_final[$i];
    }
    call_user_func_array('mysqli_stmt_bind_param', $bind_refs);

    mysqli_stmt_execute($stmt_pendientes);
    $result_pendientes = mysqli_stmt_get_result($stmt_pendientes);

    while ($row = mysqli_fetch_assoc($result_pendientes)) {
        $alumnos_pendientes[] = $row;
    }
    mysqli_stmt_close($stmt_pendientes);
}

// Función auxiliar para generar los parámetros de la URL manteniendo los filtros
function get_pagination_url_params($new_page = null) {
    global $filtro_folio, $filtro_fecha_inicio, $filtro_fecha_fin;
    $params = [];
    if (!empty($filtro_folio)) $params['filtro_folio'] = $filtro_folio;
    if (!empty($filtro_fecha_inicio)) $params['filtro_fecha_inicio'] = $filtro_fecha_inicio;
    if (!empty($filtro_fecha_fin)) $params['filtro_fecha_fin'] = $filtro_fecha_fin;
    if (!is_null($new_page)) $params['pagina'] = $new_page;
    return http_build_query($params);
}


// ***************************************************************
// 4. ESTRUCTURA HTML Y FORMULARIO
// ** MODIFICACIÓN: Agregar campo Calificación Numérica Global **
// ***************************************************************
?>

<div class="container my-5">
    <h2 class="mb-4 text-academia-dark">🏆 Gestión de resultados de evaluación</h2>
    
    <?php echo $general_msg; ?>

    <div class="card shadow-lg mb-5">
        <div class="card-header bg-primary text-white">Buscar sustentante por folio</div>
        <div class="card-body">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="GET">
                <div class="input-group">
                    <input type="text" name="search_id" class="form-control" placeholder="Ingrese folio del sustentante" value="<?php echo htmlspecialchars($search_id); ?>" required>
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card shadow-lg mb-5">
        <div class="card-header bg-info text-white">
            Sustentantes pendientes o con evaluación incompleta (<?php echo $total_registros; ?> encontrados)
        </div>
        <div class="card-body">
            
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="GET" class="mb-4">
                <div class="form-row align-items-end">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label for="filtro_folio">Filtrar por Folio:</label>
                            <input type="text" name="filtro_folio" id="filtro_folio" class="form-control" placeholder="Ingresa folio" value="<?php echo htmlspecialchars($filtro_folio); ?>">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="filtro_fecha_inicio">Fecha de Registro Inicio:</label>
                            <input type="date" name="filtro_fecha_inicio" id="filtro_fecha_inicio" class="form-control" value="<?php echo htmlspecialchars($filtro_fecha_inicio); ?>">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="filtro_fecha_fin">Fecha de Registro Fin:</label>
                            <input type="date" name="filtro_fecha_fin" id="filtro_fecha_fin" class="form-control" value="<?php echo htmlspecialchars($filtro_fecha_fin); ?>">
                        </div>
                        <div class="col-md-2 mb-2"><br>
                            <button class="btn btn-success btn-block" type="submit">Aplicar Filtros</button>
                        </div>
                    </div>
                </div>
                <?php if (!empty($search_id)): ?>
                    <input type="hidden" name="search_id" value="<?php echo htmlspecialchars($search_id); ?>">
                <?php endif; ?>
            </form>
            <?php if ($total_registros == 0): ?>
                <div class="alert alert-success mb-0">🥳 ¡Excelente! No se encontraron sustentantes pendientes con los filtros aplicados.</div>
            <?php else: ?>
                <div class="alert alert-warning">
                    Se listan sustentantes que no tienen registro **o** a los que les faltan datos clave de evaluación (calificaciones y fechas).
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-3">
                        <thead>
                            <tr>
                                <th>Folio de Identificación</th>
                                <th>Nombre Completo</th>
                                <th>Fecha Registro</th>
                                <th>Estado</th>
                                <th style="width: 100px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alumnos_pendientes as $alumno): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($alumno['folio_identificacion']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['nombres'] . ' ' . $alumno['primer_apellido']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($alumno['fecha_registro'])); ?></td>
                                <td>
                                    <?php if (is_null($alumno['resultado_id'])): ?>
                                        <span class="badge badge-danger bg-danger text-white">Sin registro de evaluación</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning bg-warning text-white">Registro incompleto</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="resultados_evaluacion.php?search_id=<?php echo urlencode($alumno['folio_identificacion']); ?>" class="btn btn-sm btn-primary">
                                        Evaluar
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if ($total_paginas > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?<?php echo get_pagination_url_params($pagina_actual - 1); ?>" tabindex="-1">Anterior</a>
                        </li>
                        
                        <?php 
                        $start_page = max(1, $pagina_actual - 1);
                        $end_page = min($total_paginas, $pagina_actual + 1);

                        // Asegurar que mostramos al menos 3 páginas si es posible
                        if ($pagina_actual == 1 && $total_paginas >= 3) $end_page = 3;
                        if ($pagina_actual == $total_paginas && $total_paginas >= 3) $start_page = $total_paginas - 2;

                        for ($i = $start_page; $i <= $end_page; $i++): 
                        ?>
                        <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                            <a class="page-link" href="?<?php echo get_pagination_url_params($i); ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?<?php echo get_pagination_url_params($pagina_actual + 1); ?>">Siguiente</a>
                        </li>
                    </ul>
                    <p class="text-center text-muted">Mostrando página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?> (Total: <?php echo $total_registros; ?> registros)</p>
                </nav>
                <?php endif; ?>
                <?php endif; ?>
        </div>
    </div>
    
    <?php if ($alumno_data): ?>
    <div class="card shadow-lg mb-5">
        <div class="card-header bg-success text-white">
            Resultados para: **<?php echo htmlspecialchars($alumno_data['nombres'] . ' ' . $alumno_data['primer_apellido']); ?>** (Folio: <?php echo htmlspecialchars($alumno_data['folio_identificacion']); ?>)
        </div>
        <div class="card-body">
            
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <input type="hidden" name="folio_identificacion" value="<?php echo htmlspecialchars($alumno_data['folio_identificacion']); ?>">
                <input type="hidden" name="is_update" value="<?php echo !empty($resultado_data) ? 'true' : 'false'; ?>">

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h5 class="text-academia-dark border-bottom pb-2">1. Evaluación Teórica</h5>
                        <div class="form-group">
                            <label>Fecha de Aplicación</label>
                            <input type="date" name="update_fecha_teorica" class="form-control" 
                                value="<?php echo htmlspecialchars($resultado_data['fecha_teorica'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Resultado</label>
                            <select name="update_resultado_teorica" class="form-control">
                                <option value="" <?php echo empty($resultado_data['resultado_teorica']) ? 'selected' : ''; ?>>Seleccionar</option>
                                <?php 
                                $opciones = ['NO ACREDITADO', 'ACREDITADO', 'BUENO', 'EXCELENTE'];
                                $current = $resultado_data['resultado_teorica'] ?? '';
                                foreach ($opciones as $opt) {
                                    echo "<option value='{$opt}' " . (strtoupper($current) == $opt ? 'selected' : '') . ">{$opt}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Calificación Teórica (Max. 200)</label>
                            <input type="number" min="0" max="200" name="update_calificacion_teorica" id="calificacion_teorica_input" class="form-control" 
                                value="<?php echo htmlspecialchars($resultado_data['calificacion_teorica'] ?? ''); ?>"
                                oninput="calcularCalificaciones()">
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <h5 class="text-academia-dark border-bottom pb-2">2. Evaluación Práctica</h5>
                        <div class="form-group">
                            <label>Fecha de Aplicación</label>
                            <input type="date" name="update_fecha_practica" class="form-control" 
                                value="<?php echo htmlspecialchars($resultado_data['fecha_practica'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Resultado</label>
                            <select name="update_resultado_practica" class="form-control">
                                <option value="" <?php echo empty($resultado_data['resultado_practica']) ? 'selected' : ''; ?>>Seleccionar</option>
                                <?php 
                                $opciones = ['NO ACREDITADO', 'ACREDITADO', 'BUENO', 'EXCELENTE'];
                                $current = $resultado_data['resultado_practica'] ?? '';
                                foreach ($opciones as $opt) {
                                    echo "<option value='{$opt}' " . (strtoupper($current) == $opt ? 'selected' : '') . ">{$opt}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <label class="d-block mt-3">Desglose de Calificación Práctica (Max. 220)</label>
                        <div class="form-row">
                            <div class="col">
                                <input type="number" min="0" max="100" name="update_calificacion_trabajo_escrito" id="calificacion_trabajo_escrito_input" class="form-control form-control-sm" placeholder="Trabajo Escrito" 
                                    value="<?php echo htmlspecialchars($calificacion_trabajo_escrito ?? ''); ?>"
                                    oninput="calcularCalificaciones()">
                            </div>
                            <div class="col">
                                <input type="number" min="0" max="90" name="update_calificacion_presentacion" id="calificacion_presentacion_input" class="form-control form-control-sm" placeholder="Presentación" 
                                    value="<?php echo htmlspecialchars($calificacion_presentacion ?? ''); ?>"
                                    oninput="calcularCalificaciones()">
                            </div>
                            <div class="col">
                                <input type="number" min="0" max="30" name="update_calificacion_sinodales" id="calificacion_sinodales_input" class="form-control form-control-sm" placeholder="Sinodales" 
                                    value="<?php echo htmlspecialchars($calificacion_sinodales ?? ''); ?>"
                                    oninput="calcularCalificaciones()">
                            </div>
                        </div>

                        <div class="form-group mt-2">
                            <label>Total Calificación Práctica (Automático)</label>
                            <input type="number" name="update_calificacion_practica_display" id="calificacion_practica_display" class="form-control font-weight-bold bg-light" 
                                value="<?php echo htmlspecialchars($calificacion_practica ?? ''); ?>" readonly>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4 border-top pt-4">
                    <div class="col-md-12">
                        <h5 class="text-academia-dark border-bottom pb-2">3. Resultado Global Final</h5>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Resultado Global</label>
                            <select name="update_resultado_global" class="form-control">
                                <option value="" <?php echo empty($resultado_data['resultado_global']) ? 'selected' : ''; ?>>Seleccionar</option>
                                <?php 
                                $opciones = ['NO ACREDITADO', 'ACREDITADO', 'BUENO', 'EXCELENTE'];
                                $current = $resultado_data['resultado_global'] ?? '';
                                foreach ($opciones as $opt) {
                                    echo "<option value='{$opt}' " . (strtoupper($current) == $opt ? 'selected' : '') . ">{$opt}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Calificación Global (Automático)</label>
                            <input type="number" name="update_calificacion_global" id="calificacion_global_display" class="form-control font-weight-bold bg-light" 
                                value="<?php echo htmlspecialchars($calificacion_global ?? ''); ?>" readonly>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Calificación Numérica Global</label>
                            <input type="number" min="0" max="10" name="update_calificacion_numerica_global_display" id="calificacion_numerica_global_display" class="form-control font-weight-bold bg-secondary text-white" 
                                value="<?php echo htmlspecialchars($calificacion_numerica_global ?? ''); ?>" readonly>
                            <input type="hidden" name="update_calificacion_numerica_global" id="calificacion_numerica_global_hidden" value="<?php echo htmlspecialchars($calificacion_numerica_global ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Fecha de Resultado Global</label>
                            <input type="date" name="update_fecha_global" class="form-control" 
                                value="<?php echo htmlspecialchars($resultado_data['fecha_global'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group mt-5 text-center">
                    <button type="submit" class="btn btn-lg btn-success">
                        💾 Guardar / Actualizar Resultados
                    </button>
                    <a href="resultados_evaluacion" class="btn btn-lg btn-secondary ml-3">Limpiar Formulario</a>
                </div>
            </form>

        </div>
    </div>
    <?php endif; ?>

</div>

<script>
    // ***************************************************************
    // ** FUNCIÓN PARA CALCULAR LA CALIFICACIÓN NUMÉRICA GLOBAL EN JS **
    // ***************************************************************
    function calcularCalificacionNumerica(global) {
        // Asegura que el valor sea un número entero
        global = parseInt(global);

        if (global === null || isNaN(global) || global < 169) return '';

        if (global >= 169 && global <= 191) return 5;
        if (global >= 192 && global <= 234) return 6;
        if (global >= 235 && global <= 275) return 7;
        if (global >= 276 && global <= 322) return 8;
        if (global >= 323 && global <= 395) return 9; // 323-369 y 370-395
        if (global >= 396 && global <= 420) return 10;
        
        return ''; // Si está fuera del rango de 169 a 420
    }
    
    // ***************************************************************
    // ** FUNCIÓN PRINCIPAL DE CÁLCULO **
    // ***************************************************************
    function calcularCalificaciones() {
        // 1. Recolección y conversión a números (0 si es NULL/vacío)
        let teorica = parseInt(document.getElementById('calificacion_teorica_input').value) || 0;
        let escrito = parseInt(document.getElementById('calificacion_trabajo_escrito_input').value) || 0;
        let presentacion = parseInt(document.getElementById('calificacion_presentacion_input').value) || 0;
        let sinodales = parseInt(document.getElementById('calificacion_sinodales_input').value) || 0;

        // 2. Cálculo de Calificación Práctica (Suma de los 3 desgloses)
        let sumaPractica = escrito + presentacion + sinodales;

        // 3. Cálculo de Calificación Global
        let sumaGlobal = teorica + sumaPractica;
        
        // ***************************************************************
        // ** NUEVO: Cálculo de Calificación Numérica Global **
        let califNumerica = calcularCalificacionNumerica(sumaGlobal);
        // ***************************************************************

        // 4. Actualizar campos de solo lectura para el usuario
        document.getElementById('calificacion_practica_display').value = sumaPractica;
        document.getElementById('calificacion_global_display').value = sumaGlobal;
        
        // ***************************************************************
        // ** NUEVO: Actualizar Calificación Numérica Global **
        document.getElementById('calificacion_numerica_global_display').value = califNumerica;
        document.getElementById('calificacion_numerica_global_hidden').value = califNumerica;
        // ***************************************************************
    }

    // Ejecutar la función al cargar la página para reflejar los datos existentes
    document.addEventListener('DOMContentLoaded', calcularCalificaciones);
</script>

<?php 
require_once '../../includes/_footer.php'; 
mysqli_close($link);
// Finaliza el buffering y envía la salida
ob_end_flush();
?>
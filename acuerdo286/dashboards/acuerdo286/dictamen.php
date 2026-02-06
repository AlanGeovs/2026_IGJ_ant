<?php
// 1. INICIO DE SESIÓN Y SEGURIDAD
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Incluye configuración de la base de datos
require_once '../../includes/config.php';

// Asegura que solo los roles autorizados puedan ver esta página
$allowed_roles = ['administrador', 'acuerdo286'];

// Se verifica que el rol exista y que esté autorizado.
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: /acuerdo286/dashboards/");
    exit;
}

// Incluye el header (asume que trae Bootstrap y jQuery)
include_once '../../includes/_header.php';

// Variable para la conexión (asumimos que $link está definido en config.php)
global $link;
$alumnos_dictamen = [];
$error_message = "";
$status_message = ''; // Inicializamos la variable del mensaje de estado (Para Alerta)
$status_type = '';    // Inicializamos el tipo de estado (success/danger) (Para Alerta)
$modal_title = "Error en la Operación"; 

// --- LÓGICA PARA MOSTRAR ALERTA DE ÉXITO TRAS GENERACIÓN DE PDF ---
if (isset($_GET['status']) && $_GET['status'] === 'generado' && isset($_GET['folio'])) {
    $folio = htmlspecialchars($_GET['folio']);
    $status_type = 'success';
    $modal_title = "Operación Exitosa";
    $status_message = "¡Dictamen generado y guardado exitosamente! Folio de Identificación: <strong>{$folio}</strong>.";
}
// --- FIN LÓGICA DE ALERTA ---
// --- LÓGICA PARA FILTROS (dictamen_status y folio) ---
// Usamos 'dictamen_status' para el estado del dictamen para no conflictuar con el GET['status'] de las alertas.
$filtro_estado_dictamen = '';
$filtro_folio = '';
$estados_permitidos = ['PENDIENTE', 'GENERADO', 'FIRMADO']; // Valores de la columna ENUM

// 1. Manejar el filtro de folio (Folio de Identificación)
if (isset($_GET['folio']) && $_GET['folio'] !== '') {
    // Usamos mysqli_real_escape_string para seguridad y sanitizamos el valor.
    $filtro_folio = mysqli_real_escape_string($link, trim($_GET['folio']));
}

// 2. Manejar el filtro de status (estado_dictamen)
if (isset($_GET['dictamen_status']) && $_GET['dictamen_status'] !== '') {
    $estado_raw = strtoupper(trim($_GET['dictamen_status']));
    if (in_array($estado_raw, $estados_permitidos)) {
        $filtro_estado_dictamen = mysqli_real_escape_string($link, $estado_raw);
    }
}
// --------------------------------------------------------


// --- FUNCIÓN PARA CONSTRUIR LA URL PÚBLICA DEL PDF ---
// Esta función construye la URL del PDF guardado para visualizarlo directamente
function get_pdf_public_url($folio, $modo) {
    // Definimos la ruta base web donde están accesibles los documentos (AJUSTAR SI ES NECESARIO)
    // Se asume que la carpeta 'documentos_sustentantes' es accesible desde la raíz del sitio web (/)
    $BASE_PATH = "/documentos_sustentantes/";
    $folder = '';
    $filename_suffix = '';

    // *** MODIFICACIÓN INICIO: Sanitizar el folio para la ruta (reemplazar '/' por '_') ***
    $sanitized_folio = str_replace('/', '_', $folio);
    // URL-encode del folio sanitizado para la URL
    $clean_folio = urlencode($sanitized_folio);
    // *** MODIFICACIÓN FIN ***

    if ($modo === 'sin_firma' || $modo === 'generado') {
        $folder = 'dictamenes_sin_firmar';
        $filename_suffix = 'sin_firma';
    } elseif ($modo === 'firmado') {
        $folder = 'dictamenes_firmados'; // Asumiendo que los firmados se guardan en otra carpeta
        $filename_suffix = 'firmado';
    } else {
        return '#'; // URL de fallback en caso de modo inválido
    }

    // Estructura del path: /documentos_sustentantes/{folder}/{FOLIO}/dictamen_de_resultado_{FOLIO}_{suffix}.pdf
    $url = $BASE_PATH . $folder . '/' . $clean_folio . '/dictamen_de_resultado_' . $clean_folio . '_' . $filename_suffix . '.pdf';
    
    return $url;
}
// --------------------------------------------------------


// --- LÓGICA DE OBTENCIÓN DE ALUMNOS ---

// Consulta base para obtener alumnos con resultados completos
$sql = "
    SELECT 
        a.id AS alumno_id,
        a.nombres,
        a.primer_apellido,
        a.segundo_apellido,
        a.folio_identificacion,
        a.perfil,
        r.calificacion_teorica, 
        r.calificacion_practica,
        r.resultado_teorica,
        r.fecha_teorica,
        r.fecha_practica,
        r.resultado_practica, 
        r.calificacion_global,
        r.resultado_global,
        r.fecha_global,
        r.calificacion_trabajo_escrito, 
        r.calificacion_presentacion, 
        r.calificacion_sinodales,
        r.estado_dictamen /* ESTADO DEL DICTAMEN */
    FROM 
        alumnos286 a
    INNER JOIN 
        resultados_evaluacion r ON a.folio_identificacion = r.folio_identificacion
    WHERE
        r.calificacion_teorica IS NOT NULL 
        AND r.calificacion_practica IS NOT NULL
        AND r.calificacion_global IS NOT NULL
";

// AÑADIR FILTROS DE BÚSQUEDA A LA CLÁUSULA WHERE
$where_clauses = [];

if ($filtro_folio) {
    // Filtro por Folio: usamos LIKE para búsqueda parcial
    $where_clauses[] = "a.folio_identificacion LIKE '%{$filtro_folio}%'";
}

if ($filtro_estado_dictamen) {
    // Filtro por Estado de Dictamen: usamos coincidencia exacta
    $where_clauses[] = "r.estado_dictamen = '{$filtro_estado_dictamen}'";
}

// Si hay cláusulas WHERE, las concatenamos a la consulta principal
if (!empty($where_clauses)) {
    // Concatenamos las cláusulas con AND, ya que la consulta base ya tiene una cláusula WHERE.
    $sql .= " AND " . implode(" AND ", $where_clauses);
}

// Opcional: Agregar ordenamiento
$sql .= " ORDER BY a.primer_apellido ASC";


if ($result = mysqli_query($link, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        // Almacena los resultados completos
        while ($row = mysqli_fetch_assoc($result)) {
            $alumnos_dictamen[] = $row;
        }
    } else {
        $error_message = "No hay alumnos con todas las evaluaciones completadas que coincidan con los filtros aplicados.";
    }
    mysqli_free_result($result);
} else {
    $error_message = "ERROR: No se pudo ejecutar la consulta SQL. " . mysqli_error($link);
    error_log("Error en dictamen: " . $error_message);
}

// --- LÓGICA DE MENSAJES DE ESTADO (GENERACIÓN DE DICTAMEN) ---

if (isset($_GET['status']) && isset($_GET['message'])) {
    $status_type = ($_GET['status'] == 'success') ? 'alert-success' : 'alert-danger';
    $status_message = htmlspecialchars(urldecode($_GET['message']));

    // Limpiamos los parámetros GET para que el mensaje no persista si se recarga la página
    // Nota: Dejé comentado el header() para que el usuario alcance a ver el mensaje.
    // $current_url = explode('?', $_SERVER['REQUEST_URI'])[0];
    // header("Location: {$current_url}"); 
    // exit;
}

// Función auxiliar para generar el badge de resultado
function get_resultado_badge_html($resultado) {
    $class = 'bg-secondary';
    $resultado = strtoupper($resultado);
    if ($resultado == 'ACREDITADO' || $resultado == 'BUENO' || $resultado == 'EXCELENTE' || $resultado == 'SATISFACTORIO') {
        $class = 'bg-success text-white';
    } elseif ($resultado == 'NO ACREDITADO' || $resultado == 'DEFICIENTE') {
        $class = 'bg-danger text-white';
    } elseif ($resultado == 'PENDIENTE' || $resultado == 'N/A' || $resultado == '') {
        $class = 'bg-warning text-dark';
        $resultado = 'PENDIENTE';
    }
    return "<span class='badge {$class}'>{$resultado}</span>";
}

// Función auxiliar para generar el badge de estado de dictamen
function get_estado_dictamen_badge_html($estado) {
    $estado = strtoupper($estado ?? 'PENDIENTE');
    $class = 'bg-secondary';
    switch ($estado) {
        case 'FIRMADO':
            $class = 'bg-dark text-white';
            break;
        case 'GENERADO':
            $class = 'bg-info text-white';
            break;
        case 'PENDIENTE':
        default:
            $class = 'bg-secondary text-white';
            break;
    }
    return "<span class='badge {$class}'>DICTAMEN: {$estado}</span>";
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4 text-center">Emisión de Dictamen Global de Resultados</h2>
            
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-academia text-white">
                    <h5 class="mb-0">Filtros de Búsqueda</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="dictamen.php">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label for="folio" class="form-label">Filtrar por Folio de Identificación</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="folio" 
                                       name="folio" 
                                       placeholder="Ej: IGJ-ADM-202509-001"
                                       value="<?php echo htmlspecialchars($filtro_folio); ?>">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="dictamen_status" class="form-label">Filtrar por Estado del Dictamen</label>
                                <select id="dictamen_status" name="dictamen_status" class="form-select">
                                    <option value="">-- Mostrar Todos --</option>
                                    <?php
                                    // Estados permitidos (debe coincidir con la variable $estados_permitidos definida arriba)
                                    foreach ($estados_permitidos as $opcion) {
                                        // Compara con el valor actual del filtro y marca como seleccionado
                                        $selected = ($filtro_estado_dictamen === $opcion) ? 'selected' : '';
                                        echo "<option value='{$opcion}' {$selected}>" . ucfirst(strtolower($opcion)) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="col-md-3 d-flex justify-content-end align-items-end">
                                <button type="submit" class="btn btn-primary me-2 flex-grow-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filter" viewBox="0 0 16 16"><path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/></svg>
                                    Filtrar
                                </button>
                                <?php if ($filtro_folio || $filtro_estado_dictamen): ?>
                                    <a href="dictamen.php" class="btn btn-secondary flex-grow-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle-fill" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293l-2.646-2.647z"/></svg>
                                        Limpiar
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php if ($status_message): ?>
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="alert <?php echo $status_type; ?> text-center alert-dismissible fade show shadow-lg" role="alert">
                            <h4 class="alert-heading">
                                <?php if ($status_type == 'alert-success'): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill me-2" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.497 5.354 7.373a.75.75 0 0 0-1.06 1.06l2.5 2.5a.75.75 0 0 0 1.06 0l5-5a.75.75 0 0 0-.022-1.08z"/></svg>
                                    ¡Éxito en la Operación!
                                <?php else: ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x-octagon-fill me-2" viewBox="0 0 16 16"><path d="M10.146 1.146a.5.5 0 0 0-.708 0L8 2.5 6.562 1.146a.5.5 0 0 0-.708.708L7.293 4l-1.437 1.438a.5.5 0 1 0 .708.708L8 4.707l1.438 1.438a.5.5 0 0 0 .708-.708L8.707 4l1.438-1.438a.5.5 0 0 0 0-.708z"/><path d="M11.536 3.464l-8 8A.5.5 0 0 0 3.5 12h8a.5.5 0 0 0 0-1h-8.086l7.792-7.793a.5.5 0 0 0-.708-.707z"/></svg>
                                    <h5 class="modal-title"><?php echo $modal_title; ?></h5>
                                <?php endif; ?>
                            </h4>
                            <hr>
                            <p class="mb-0 fs-5"><?php echo $status_message; ?></p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-warning" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($alumnos_dictamen)): ?>
                <p class="text-muted">Mostrando resultados <?php echo ($filtro_folio || $filtro_estado_dictamen) ? 'filtrados' : 'completos'; ?>.</p>
                <div class="table-responsive">
                    <table id="tablaDictamenes" class="table table-striped table-bordered table-hover" style="width:100%">
                        <thead class="bg-academia text-white">
                            <tr>
                                <th>Folio Identificación</th>
                                <th>Nombre Completo</th>
                                <th>Resultado Final</th>
                                <th>Estado Dictamen</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alumnos_dictamen as $alumno): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($alumno['folio_identificacion']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['nombres'] . ' ' . $alumno['primer_apellido'] . ' ' . $alumno['segundo_apellido']); ?></td>
                                <td>
                                    <?php echo get_resultado_badge_html($alumno['resultado_global']); ?>
                                </td>
                                <td>
                                    <?php echo get_estado_dictamen_badge_html($alumno['estado_dictamen']); ?>
                                </td>
                                <td class="text-center" style="min-width: 280px;">
                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-info text-white me-2 ver-resultados-btn"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#resultadosModal"
                                            data-alumno='<?php echo json_encode($alumno); ?>'> 
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/></svg>
                                            Ver
                                    </button>

                                    <?php 
                                    $folio = urlencode($alumno['folio_identificacion']);
                                    // Convierte el estado a mayúsculas o asigna 'PENDIENTE' si es NULL/vacío
                                    $estado = strtoupper($alumno['estado_dictamen'] ?? 'PENDIENTE'); 
                                    // URL base para GENERACIÓN/ACCIÓN (solo para Emitir Dictamen, NO para ver)
                                    $url_base_generacion = "generar_dictamen_pdf.php?folio={$folio}";
                                    ?>
                                    
                                    <?php if ($estado === 'FIRMADO'): ?>
                                        <a href="<?php echo get_pdf_public_url($alumno['folio_identificacion'], 'firmado'); ?>" 
                                            class="btn btn-sm btn-dark" 
                                            target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-check-fill" viewBox="0 0 16 16"><path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707l-2-2zM4.5 10.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5z"/></svg>
                                            Ver Dictamen Firmado
                                        </a>
                                    <?php if ($_SESSION['role'] === 'administrador'): ?>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger desfirmar-btn"
                                                    data-folio="<?php echo htmlspecialchars($alumno['folio_identificacion']); ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M12.83 2.17a.5.5 0 0 0-.81.65l.65.65c-.75.75-1.5.75-2.25.75a4.5 4.5 0 1 0 4.5-4.5h-1a3.5 3.5 0 1 1-3.5 3.5c.67 0 1.25-.25 1.7-.7l-.65-.65a.5.5 0 0 0-.65-.81L12.83 2.17z"/></svg>
                                                Desfirmar/Retornar
                                            </button>
                                        <?php endif; ?>
                                        
                                    <?php elseif ($estado === 'GENERADO'): ?>
                                        <a href="<?php echo get_pdf_public_url($alumno['folio_identificacion'], 'sin_firma'); ?>" 
                                            class="btn btn-sm btn-warning text-dark me-2" 
                                            target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-pdf" viewBox="0 0 16 16"><path d="M14 14V4.707L9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM4 1s.885 0 1.5.013V12h-.5a.5.5 0 0 0 0 1h12a.5.5 0 0 0 0-1h-.5V1.013C12.115 1 13 1 13 1h-9zM3 14a1 1 0 0 1 1-1h6v3H4a1 1 0 0 1-1-1v-1z"/></svg>
                                            Ver Sin Firma
                                        </a>
                                        <a href="procesar_firma_dictamen.php?folio=<?php echo $folio; ?>" 
                                            class="btn btn-sm btn-success">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen-fill" viewBox="0 0 16 16"><path d="m13.498.795.149.149a1.207 1.207 0 1 1-1.707 1.708L8.794 8.293 8 10l2.707-.794 4.094-4.093a1.208 1.208 0 0 0-.07-.07zm-4.3 9.3l4.004-4.003L16 6.333 13.667 4z"/></svg>
                                            Firmar
                                        </a>
                                    <?php else: // PENDIENTE (o cualquier otro estado no 'FIRMADO' o 'GENERADO') ?>
                                        <a href="<?php echo $url_base_generacion . "&modo=generar"; ?>" 
                                            class="btn btn-sm btn-primary" 
                                            target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-pdf-fill" viewBox="0 0 16 16"><path d="M5.523 12.424q.215-.71 1.147-1.428a13 13 0 0 0 2.227-1.474l.799-.998.113-.122a1.45 1.45 0 0 0 .19-.382.72.72 0 0 1 .4-.582v-.591q-.286.075-.487.098l-.132.015a1.41 1.41 0 0 1-.368-.152l-.466-.282q-.524-.314-.73-.559a.7.7 0 0 1-.227-.514c0-.288.214-.492.518-.492a.66.66 0 0 1 .533.246l.298.37q.22.3.473.454.457.293.719.525.263.23.493.424.23.195.5.385.27.189.596.38a2.58 2.58 0 0 0 1.258.423c.783 0 1.5-.471 1.5-1.161 0-.398-.242-.756-.74-1.173a11 11 0 0 1-1.353-1.07q-.465-.436-.788-.934t-.423-1.055a1.86 1.86 0 0 1-.168-.962q-.016-.298.05-1.006q.065-.708.257-1.43c.19-.722.463-1.488.76-2.193.308-.71.7-1.55 1.25-2.52l.142-.258a.48.48 0 0 1 .458-.292h.113c.27 0 .428.188.428.437 0 .148-.052.285-.125.467l-.142.258c-.377.712-.647 1.498-.775 2.197-.12.656-.165 1.237-.152 1.55a.73.73 0 0 0 .127.352c.083.082.17.151.272.224.58.42 1.002.825 1.002 1.455 0 .616-.407 1.127-1.393 1.127a3 3 0 0 1-1.29-2.613 2.5 2.5 0 0 1 .15-1.036q.01-.06.012-.08.002-.02.002-.03c0-.03-.004-.055-.005-.08a.7.7 0 0 0-.012-.08l-.008-.04-.002-.02h-.142q-.265.578-.654 1.35-1.319 2.686-1.574 3.19zM4.697 6.756l.407-.245q.232-.14.492-.28a.5.5 0 0 1 .452-.069l.169.053q.128.04.286.11a.7.7 0 0 0 .445-.044.5.5 0 0 1 .442-.224l.02-.007q.233-.069.54-.083a.5.5 0 0 1 .521.411v.575a.5.5 0 0 1-.506.5l-.106-.01q-.422-.054-.836-.184l-.53-.162q-.118-.035-.285-.098t-.2-.047q-.11-.02-.136.002a.5.5 0 0 0-.256.446l-.002.022v.566l.011.13c.045.54.34 1.144.975 1.838.647.702 1.626 1.488 2.53 1.502a1.5 1.5 0 0 0 .653-.131.5.5 0 0 1 .5.474v.054a.5.5 0 0 1-.225.433 3.5 3.5 0 0 1-1.126.315c-1.17 0-2.42-.892-3.326-1.854-.64-.678-1.196-1.583-1.464-2.222a.5.5 0 0 1 .374-.636l.044-.008.127-.014.28-.029.083.003zM14 14V4.707L9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2z"/></svg>
                                            Emitir Dictamen
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="resultadosModal" tabindex="-1" aria-labelledby="resultadosModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-academia text-white">
                <h5 class="modal-title" id="resultadosModalLabel">Resultados Detallados del Sustentante</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="modal-body-content">
                    <p class="text-center text-muted">Cargando resultados...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                
                <a href="#" id="emitirDictamenLink" class="btn btn-primary d-none" target="_blank">Emitir Dictamen</a>
                <a href="#" id="verDictamenSinFirmaLink" class="btn btn-warning text-dark d-none" target="_blank">Ver Dictamen Sin Firma</a>
                <a href="#" id="procederFirmaLink" class="btn btn-success d-none">Proceder a Firma</a>
                <a href="#" id="verDictamenFirmadoLink" class="btn btn-dark d-none" target="_blank">Ver Dictamen Firmado</a>
                <?php if ($_SESSION['role'] === 'administrador'): ?>
                    <button type="button" id="desfirmarLinkModal" class="btn btn-danger d-none">Desfirmar</button>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php 
include_once '../../includes/_footer.php'; 
?>

<script>
    // Se necesita una función de utilidad en JavaScript para generar los badges de resultado
    function getResultadoBadgeHtmlJs(resultado) {
        let className = 'bg-secondary';
        resultado = resultado ? resultado.toUpperCase() : 'PENDIENTE';
        if (resultado == 'ACREDITADO' || resultado == 'BUENO' || resultado == 'EXCELENTE' || resultado == 'SATISFACTORIO') {
            className = 'bg-success text-white';
        } else if (resultado == 'NO ACREDITADO' || resultado == 'DEFICIENTE') {
            className = 'bg-danger text-white';
        } else if (resultado == 'PENDIENTE' || resultado == 'N/A' || resultado == '') {
            className = 'bg-warning text-dark';
            resultado = 'PENDIENTE';
        }
        return `<span class="badge ${className}">${resultado}</span>`;
    }

    // Nueva función JS para obtener la URL pública del PDF (replica la lógica PHP)
    function getPdfPublicUrlJs(folio, modo) {
        const BASE_PATH = "/documentos_sustentantes/";
        let folder = '';
        let filename_suffix = '';
        
        // *** MODIFICACIÓN INICIO: Sanitizar el folio para la ruta (reemplazar '/' por '_') ***
        const sanitizedFolio = folio.replace(/\//g, '_');
        // URL-encode del folio sanitizado para la URL
        const cleanFolio = encodeURIComponent(sanitizedFolio);
        // *** MODIFICACIÓN FIN ***

        if (modo === 'sin_firma' || modo === 'generado') {
            folder = 'dictamenes_sin_firmar';
            filename_suffix = 'sin_firma';
        } else if (modo === 'firmado') {
            folder = 'dictamenes_firmados';
            filename_suffix = 'firmado';
        } else {
            return '#';
        }

        // Estructura: /documentos_sustentantes/{folder}/{FOLIO}/dictamen_de_resultado_{FOLIO}_{suffix}.pdf
        return `${BASE_PATH}${folder}/${cleanFolio}/dictamen_de_resultado_${cleanFolio}_${filename_suffix}.pdf`;
    }
    
    // Función de Desfirmar con confirmación (Fuera del ready para ser global y reutilizable)
    function confirmarDesfirmado(folio) {
        if (confirm(`ADVERTENCIA: ¿Está seguro de que desea DESFIRMAR el dictamen con folio ${folio}? Esto revertirá el estado a 'PENDIENTE' y requerirá una nueva firma.`)) {
            // Redirigir al script de backend (desfirmar_dictamen.php)
            window.location.href = `desfirmar_dictamen.php?folio=${encodeURIComponent(folio)}`;
        }
    }

    $(document).ready(function() {
        // Inicializa DataTables
        const urlParams = new URLSearchParams(window.location.search);
        const hasFilters = urlParams.has('folio') && urlParams.get('folio') !== '' || 
                           urlParams.has('dictamen_status') && urlParams.get('dictamen_status') !== '';

        if (!hasFilters) {
            $('#tablaDictamenes').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
                },
                "order": [[ 0, "asc" ]] 
            });
        }
        
        // Manejador del evento clic en el botón "Ver" (Modal)
        $('.ver-resultados-btn').on('click', function() {
            // ... (TODA LA LÓGICA DEL MODAL PERMANECE IGUAL AQUÍ) ...
            
            // 1. Obtener los datos del alumno directamente del atributo data-alumno
            const alumno = $(this).data('alumno');
            const folio = alumno.folio_identificacion;
            // Obtener el estado para la lógica de los botones en el modal
            const estadoDictamen = alumno.estado_dictamen ? alumno.estado_dictamen.toUpperCase() : 'PENDIENTE';
            
            // 2. Construir el contenido HTML para el modal
            let htmlContent = `
                <h5 class="text-academia-dark">Información del Sustentante</h5>
                <hr>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Nombre:</strong> ${alumno.nombres} ${alumno.primer_apellido} ${alumno.segundo_apellido}</p>
                        <p><strong>Perfil:</strong> ${alumno.perfil || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Folio:</strong> ${folio}</p>
                        <p><strong>Estado del Dictamen:</strong> ${estadoDictamen}</p>
                    </div>
                </div>

                <h5 class="text-academia-dark mt-4">Detalle de Calificaciones</h5>
                <hr>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th>Etapa</th>
                                <th>Calificación</th>
                                <th>Resultado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Evaluación Teórica</td>
                                <td>${alumno.calificacion_teorica || 'N/A'}</td>
                                <td>${getResultadoBadgeHtmlJs(alumno.resultado_teorica || 'PENDIENTE')}</td>
                                <td>${alumno.fecha_teorica || 'N/A'}</td>
                            </tr>
                            
                            <tr class="table-primary">
                                <td><strong>Evaluación Práctica (Total)</strong></td>
                                <td><strong>${alumno.calificacion_practica || 'N/A'}</strong></td>
                                <td>${getResultadoBadgeHtmlJs(alumno.resultado_practica || 'PENDIENTE')}</td>
                                <td>${alumno.fecha_practica || 'N/A'}</td>
                            </tr>
                            
                            <tr class="table-secondary">
                                <td>&nbsp;&nbsp;&nbsp;&nbsp;• Calificación Trabajo Escrito</td>
                                <td>${alumno.calificacion_trabajo_escrito || 'N/A'}</td>
                                <td colspan="2" class="text-muted small"></td>
                            </tr>
                            <tr class="table-secondary">
                                <td>&nbsp;&nbsp;&nbsp;&nbsp;• Calificación Presentación</td>
                                <td>${alumno.calificacion_presentacion || 'N/A'}</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr class="table-secondary">
                                <td>&nbsp;&nbsp;&nbsp;&nbsp;• Calificación Sinodales</td>
                                <td>${alumno.calificacion_sinodales || 'N/A'}</td>
                                <td></td>
                                <td></td>
                            </tr>
                            
                            <tr class="table-info">
                                <td>DICTAMEN GLOBAL</td>
                                <td><strong>${alumno.calificacion_global || 'N/A'}</strong></td>
                                <td>${getResultadoBadgeHtmlJs(alumno.resultado_global || 'PENDIENTE')}</td>
                                <td>${alumno.fecha_global || 'N/A'}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            `;

            // 3. Insertar el contenido
            $('#modal-body-content').html(htmlContent);
            
            // 4. Lógica de botones en el footer del modal basada en el estado
            
            // Ocultar todos los botones de acción primero
            $('#emitirDictamenLink').addClass('d-none');
            $('#verDictamenSinFirmaLink').addClass('d-none');
            $('#procederFirmaLink').addClass('d-none');
            $('#verDictamenFirmadoLink').addClass('d-none'); 
            $('#desfirmarLinkModal').addClass('d-none'); 

            // Definir enlaces base
            const folioEncoded = encodeURIComponent(folio);
            const linkBaseGeneracion = `generar_dictamen_pdf.php?folio=${folioEncoded}`;
            const linkProcederFirma = `procesar_firma_dictamen.php?folio=${folioEncoded}`;
            const linkVerSinFirma = getPdfPublicUrlJs(folio, 'sin_firma');
            const linkVerFirmado = getPdfPublicUrlJs(folio, 'firmado');
            // const linkDesfirmar = `desfirmar_dictamen.php?folio=${folioEncoded}`; // Ya no es necesario aquí

            if (estadoDictamen === 'FIRMADO') {
                $('#verDictamenFirmadoLink')
                    .attr('href', linkVerFirmado) 
                    .removeClass('d-none');
                // Mostrar botón de Desfirmar en el modal si está FIRMADO
                $('#desfirmarLinkModal')
                    .data('folio', folio) // Almacenar el folio para usarlo en el manejador
                    .removeClass('d-none');
            } else if (estadoDictamen === 'GENERADO') {
                $('#verDictamenSinFirmaLink')
                    .attr('href', linkVerSinFirma) 
                    .removeClass('d-none');
                $('#procederFirmaLink')
                    .attr('href', linkProcederFirma)
                    .removeClass('d-none');
            } else {
                $('#emitirDictamenLink')
                    .attr('href', `${linkBaseGeneracion}&modo=generar`) 
                    .removeClass('d-none');
            }
        });
        
        // --- MANEJADORES DE EVENTOS PARA DESFIRMAR (AQUÍ DENTRO DEL READY) ---
        
        // 1. Manejador para el botón de Desfirmar en la tabla (delegación)
        $('#tablaDictamenes').on('click', '.desfirmar-btn', function() {
            const folio = $(this).data('folio');
            confirmarDesfirmado(folio);
        });

        // 2. Manejador para el botón de Desfirmar en el footer del Modal
        $('#desfirmarLinkModal').on('click', function() {
            const folio = $(this).data('folio');
            // Cierra el modal antes de la confirmación para evitar problemas
            $('#resultadosModal').modal('hide'); 
            confirmarDesfirmado(folio);
        });
        
        // --- FIN MANEJADORES DE DESFIRMAR ---

    });
</script>
<?php 
// Cerramos la conexión si sigue abierta
if (isset($link) && is_object($link)) {
    mysqli_close($link);
}
?>
<!-- El esquema de la tabla resultados_evaluacion se mantiene aquí solo como referencia:
CREATE TABLE `resultados_evaluacion` (
    `id` int(11) NOT NULL,
    `folio_identificacion` varchar(50) NOT NULL,
    `calificacion_global` int(3) DEFAULT NULL,
    `calificacion_trabajo_escrito` int(3) DEFAULT NULL,
    `calificacion_presentacion` int(3) DEFAULT NULL,
    `calificacion_sinodales` int(3) DEFAULT NULL,
    `calificacion_practica` int(3) GENERATED ALWAYS AS (`calificacion_trabajo_escrito` + `calificacion_presentacion` + `calificacion_sinodales`) STORED,
    `calificacion_teorica` int(3) DEFAULT NULL,
    `fecha_global` date DEFAULT NULL,
    `fecha_practica` date DEFAULT NULL,
    `fecha_teorica` date DEFAULT NULL,
    `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
    `resultado_global` enum('NO ACREDITADO','ACREDITADO','BUENO','EXCELENTE') DEFAULT 'NO ACREDITADO',
    `resultado_practica` enum('NO ACREDITADO','ACREDITADO','BUENO','EXCELENTE') DEFAULT 'NO ACREDITADO',
    `resultado_teorica` enum('NO ACREDITADO','ACREDITADO','BUENO','EXCELENTE') DEFAULT 'NO ACREDITADO',
    `ultima_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    `estado_dictamen` enum('PENDIENTE','GENERADO','FIRMADO') DEFAULT 'PENDIENTE' -- Asumo que tienes esta columna o es un varchar que maneja estos estados.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
-->

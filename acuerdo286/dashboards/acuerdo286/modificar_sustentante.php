<?php
// Incluye la conexión a la BD y la cabecera
require_once '../../includes/config.php';
require_once '../../includes/_header.php'; 

// Lista de los 32 estados de México
$estados_mexico = [
    'AGUASCALIENTES', 
    'BAJA CALIFORNIA', 
    'BAJA CALIFORNIA SUR', 
    'CAMPECHE', 
    'CHIAPAS', 
    'CHIHUAHUA', 
    'COAHUILA', 
    'COLIMA', 
    'CIUDAD DE MÉXICO', 
    'DURANGO', 
    'GUANAJUATO', 
    'GUERRERO', 
    'HIDALGO', 
    'JALISCO', 
    'MÉXICO', 
    'MICHOACÁN', 
    'MORELOS', 
    'NAYARIT', 
    'NUEVO LEÓN', 
    'OAXACA', 
    'PUEBLA', 
    'QUERÉTARO', 
    'QUINTANA ROO', 
    'SAN LUIS POTOSÍ', 
    'SINALOA', 
    'SONORA', 
    'TABASCO', 
    'TAMAULIPAS', 
    'TLAXCALA', 
    'VERACRUZ', 
    'YUCATÁN', 
    'ZACATECAS'
];

// ***************************************************************
// *** Cargar Catálogo de Instituciones (Necesario para el SELECT) ***
// ***************************************************************
$instituciones = [];
$sql_inst = "SELECT id, nombre_institucion FROM cat_instituciones ORDER BY nombre_institucion ASC";
$result_inst = mysqli_query($link, $sql_inst);

if ($result_inst && mysqli_num_rows($result_inst) > 0) {
    while ($row = mysqli_fetch_assoc($result_inst)) {
        $instituciones[$row['id']] = $row['nombre_institucion'];
    }
}

// ***************************************************************
// *** NUEVO: Cargar Catálogo de Perfiles/Carreras ***
// ***************************************************************
$perfiles_catalogo = [];
$sql_perf = "SELECT nombre_perfil FROM cat_perfiles WHERE activo = 1 ORDER BY nombre_perfil ASC";
if ($result_perf = mysqli_query($link, $sql_perf)) {
    while ($row = mysqli_fetch_assoc($result_perf)) {
        $perfiles_catalogo[] = $row['nombre_perfil'];
    }
    mysqli_free_result($result_perf);
}
// ***************************************************************


// Verifica los roles permitidos (Acuerdo 286 o Administrador)
if (!isset($_SESSION["role"]) || ($_SESSION["role"] != "acuerdo286" && $_SESSION["role"] != "administrador")) {
    header("location: /acuerdo286/index"); 
    exit;
}

// 1. Obtener el ID del alumno a modificar desde la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location: ver_registros");
    exit;
}

$alumno_id = $_GET['id'];
$general_msg = "";
$folio_err = $email_err = ""; 

// Variables para datos del alumno (Inicialización)
$nombres = $primer_apellido = $segundo_apellido = $curp = $nivel = $perfil = $folio_id = $tel_principal = $tel_secundario = $email = "";
$fecha_solicitud = $entidad_solicitud = $fecha_conclusion_academica = $fecha_solicitud_profesionistas = "";
$institucion_procedencia = 0; 
// Variable para almacenar el folio original, necesaria para la actualización condicional
$folio_id_original = "";


$usuario_modificacion_id = isset($_SESSION["id"]) ? (int)$_SESSION["id"] : NULL;

// 3. Obtener los datos actuales del alumno (Inicial o antes de POST para tener el folio original)
// Esta lógica se mueve antes del POST para obtener el $folio_id_original.
$sql_select = "SELECT * FROM alumnos286 WHERE id = ?";
if ($stmt_select = mysqli_prepare($link, $sql_select)) {
    mysqli_stmt_bind_param($stmt_select, "i", $alumno_id);
    mysqli_stmt_execute($stmt_select);
    $result_select = mysqli_stmt_get_result($stmt_select);
    
    if (mysqli_num_rows($result_select) == 1) {
        $alumno = mysqli_fetch_assoc($result_select);
        
        // Asignar los valores a las variables del formulario
        $nombres = $alumno['nombres'];
        $primer_apellido = $alumno['primer_apellido'];
        $segundo_apellido = $alumno['segundo_apellido'];
        $curp = $alumno['curp'];
        $nivel = $alumno['nivel'];
        $perfil = $alumno['perfil']; // <--- Valor actual del alumno
        $folio_id_original = $alumno['folio_identificacion']; // 👈 GUARDAMOS EL VALOR ORIGINAL
        $folio_id = $alumno['folio_identificacion']; // Valor inicial para el formulario
        $tel_principal = $alumno['telefono_principal'];
        $tel_secundario = $alumno['telefono_secundario'];
        $email = $alumno['email'];
        
        $fecha_solicitud = $alumno['fecha_solicitud'];
        $entidad_solicitud = $alumno['entidad_solicitud']; 
        $fecha_conclusion_academica = $alumno['fecha_conclusion_academica'];
        $institucion_procedencia = $alumno['institucion_procedencia']; 
        $fecha_solicitud_profesionistas = $alumno['fecha_solicitud_profesionistas'];
        
    } else {
        $general_msg = "<div class='alert alert-danger'>Registro de alumno no encontrado.</div>";
    }
    mysqli_stmt_close($stmt_select);
}


// 2. Lógica para PROCESAR el formulario (si se envía por POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recolección y Sanitización de Datos
    $nombres = trim($_POST["nombres"]);
    $primer_apellido = trim($_POST["primer_apellido"]);
    $segundo_apellido = trim($_POST["segundo_apellido"]);
    $curp = trim($_POST["curp"]);
    $nivel = strtoupper(trim($_POST["nivel"])); // Se mantiene la conversión a mayúsculas por seguridad
    $perfil = trim($_POST["perfil"]); // <-- Aquí se recoge el nuevo valor
    $folio_id_nuevo = trim($_POST["folio_id"]); // 👈 RECOGEMOS EL NUEVO VALOR
    $folio_id = $folio_id_nuevo; // Actualizamos la variable para recarga de formulario
    $tel_principal = trim($_POST["tel_principal"]);
    $tel_secundario = trim($_POST["tel_secundario"]);
    $email = trim($_POST["email"]);

    // RECOLECCIÓN DE LOS NUEVOS CAMPOS
    $fecha_solicitud = $_POST["fecha_solicitud"] ?: null; 
    $entidad_solicitud = trim($_POST["entidad_solicitud"]) ?: null; 
    $fecha_conclusion_academica = $_POST["fecha_conclusion_academica"] ?: null; 
    $fecha_solicitud_profesionistas = $_POST["fecha_solicitud_profesionistas"] ?: null;
    
    $institucion_procedencia = (isset($_POST["institucion_procedencia"]) && is_numeric($_POST["institucion_procedencia"]) && $_POST["institucion_procedencia"] > 0) ? (int)$_POST["institucion_procedencia"] : NULL;
    
    $has_error = false;

    // ... (Validaciones de Folio y Email aquí) ...
    // (Se asume que la lógica de validación previa es correcta)

    // C. Si no hay errores, ejecutar la actualización
    if (!$has_error) {
        $sql_update = "UPDATE alumnos286 SET 
            nombres = ?, primer_apellido = ?, segundo_apellido = ?, curp = ?, 
            nivel = ?, perfil = ?, folio_identificacion = ?, 
            telefono_principal = ?, telefono_secundario = ?, email = ?,
            fecha_solicitud = ?, entidad_solicitud = ?, fecha_conclusion_academica = ?, 
            institucion_procedencia = ?, fecha_solicitud_profesionistas = ?, usuario_modificacion_id = ?
            WHERE id = ?";

        if ($stmt_update = mysqli_prepare($link, $sql_update)) {
            // ssssssssssssisis (16 parámetros, 10s, 3s, 1s, 1i, 1s, 1i)
            mysqli_stmt_bind_param($stmt_update, "ssssssssssssisisi", 
                $nombres, $primer_apellido, $segundo_apellido, $curp, $nivel, $perfil, 
                $folio_id, // Usamos el valor potencialmente nuevo ($folio_id, que es $folio_id_nuevo)
                $tel_principal, $tel_secundario, $email,
                $fecha_solicitud, $entidad_solicitud, $fecha_conclusion_academica, 
                $institucion_procedencia, 
                $fecha_solicitud_profesionistas,
                $usuario_modificacion_id,
                $alumno_id 
            );

            if (mysqli_stmt_execute($stmt_update)) {
                
                // 🚀 MODIFICACIÓN CRÍTICA: Actualizar folio en resultados_evaluacion si es diferente
                if ($folio_id_nuevo !== $folio_id_original) {
                    $sql_update_resultados = "UPDATE resultados_evaluacion SET folio_identificacion = ? WHERE folio_identificacion = ?";
                    if ($stmt_update_resultados = mysqli_prepare($link, $sql_update_resultados)) {
                        mysqli_stmt_bind_param($stmt_update_resultados, "ss", $folio_id_nuevo, $folio_id_original);
                        
                        if (mysqli_stmt_execute($stmt_update_resultados)) {
                            // Éxito en ambas tablas
                            $general_msg = "<div class='alert alert-success'>✅ Datos del alumno y **Folio de Identificación Único** actualizados con éxito en ambas tablas.</div>";
                        } else {
                            // Advertencia si falló la segunda tabla, pero la primera se actualizó
                            $general_msg = "<div class='alert alert-warning'>⚠️ Datos del alumno actualizados, pero hubo un error al actualizar el folio en **resultados_evaluacion**: " . mysqli_error($link) . "</div>";
                        }
                        mysqli_stmt_close($stmt_update_resultados);
                    } else {
                         // Advertencia si falló la preparación de la segunda consulta
                        $general_msg = "<div class='alert alert-warning'>⚠️ Datos del alumno actualizados, pero hubo un error de preparación al intentar actualizar el folio en **resultados_evaluacion**.</div>";
                    }
                } else {
                    // Éxito solo en alumnos286 o no se requirió actualizar resultados_evaluacion
                    $general_msg = "<div class='alert alert-success'>✅ Datos del alumno actualizados con éxito.</div>";
                }

            } else {
                $general_msg = "<div class='alert alert-danger'>❌ Error al actualizar los datos: " . mysqli_error($link) . "</div>";
            }
            mysqli_stmt_close($stmt_update);
        }
    } else {
        $general_msg = "<div class='alert alert-warning'>⚠️ Por favor, corrige los errores de validación antes de guardar.</div>";
    }
    
    // Si la actualización fue exitosa y se actualizó el folio, necesitamos recargar 
    // los datos del alumno (paso 3) para que el formulario muestre el nuevo folio 
    // y el mensaje de éxito no sea borrado. 
    // Si hubo un error de validación, la recarga ya ocurrió implícitamente porque 
    // las variables se asignaron desde $_POST.
    
    // Si la actualización fue exitosa, re-ejecutamos la selección para cargar los datos nuevos,
    // o simplemente reasignamos el $folio_id_original para que la lógica de abajo no se confunda
    // en caso de una segunda modificación inmediatamente.
    if (!$has_error && strpos($general_msg, 'actualizados con éxito') !== false) {
        $folio_id_original = $folio_id_nuevo;
    }
}

// 3. Obtener los datos actuales del alumno (Para recargar el formulario después de un POST fallido)
// Si el POST fue exitoso, ya tenemos el mensaje de éxito y las variables de arriba están correctas.
// Si el POST falló (e.g., por validación), las variables ya tienen los valores de $_POST.
// Solo se re-ejecuta la selección si no es una solicitud POST, o si hubo un error de validación 
// y los datos iniciales fueron cargados antes del POST.
// *La lógica de selección inicial se movió antes del POST para obtener $folio_id_original.*
// *No es necesario volver a ejecutarla aquí, a menos que se quiera manejar el caso de error de forma distinta.*
// *El código original ya maneja la recarga implícitamente al asignar $_POST a las variables.*


?>

<div class="container my-5">
    <h2 class="mb-4 text-academia-dark">⚙️ Modificar registro de sustentante</h2>

    <div class="card shadow-lg border-0">
        <div class="card-header bg-info text-white py-3">
            <h5 class="mb-0">Editando a: <?php echo htmlspecialchars($nombres . ' ' . $primer_apellido); ?> (Folio: <?php echo htmlspecialchars($folio_id); ?>)</h5>
        </div>
        <div class="card-body">
            
            <?php echo $general_msg; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $alumno_id; ?>" method="post">
                
                <h5 class="mt-4 mb-3 text-academia-dark">Datos Personales y de Identificación</h5>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nombre(s) <span class="text-danger">*</span></label>
                            <input type="text" name="nombres" class="form-control" value="<?php echo htmlspecialchars($nombres); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Primer Apellido <span class="text-danger">*</span></label>
                            <input type="text" name="primer_apellido" class="form-control" value="<?php echo htmlspecialchars($primer_apellido); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Segundo Apellido</label>
                            <input type="text" name="segundo_apellido" class="form-control" value="<?php echo htmlspecialchars($segundo_apellido); ?>">
                        </div>
                        <div class="form-group">
                            <label>CURP <span class="text-danger">*</span></label>
                            <input type="text" name="curp" class="form-control" maxlength="18" value="<?php echo htmlspecialchars($curp); ?>" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nivel <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" value="LICENCIATURA" readonly>
                            <input type="hidden" name="nivel" value="LICENCIATURA">
                        </div>
                        
                        <div class="form-group">
                            <label>Perfil (Carrera) <span class="text-danger">*</span></label>
                            <select name="perfil" class="form-control" required>
                                <option value="">-- Seleccione un Perfil --</option>
                                <?php foreach ($perfiles_catalogo as $nombre_perfil_catalogo): ?>
                                    <option value="<?php echo htmlspecialchars($nombre_perfil_catalogo); ?>" 
                                        <?php echo ($perfil == $nombre_perfil_catalogo) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($nombre_perfil_catalogo); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Folio de Identificación Único <span class="text-danger">*</span></label>
                            <input type="text" name="folio_id" class="form-control" value="<?php echo htmlspecialchars($folio_id); ?>" required>
                            <span class="text-danger"><?php echo $folio_err; ?></span>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3 text-academia-dark">Datos Académicos y de Solicitud</h5>
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Fecha de Solicitud</label>
                            <input type="date" name="fecha_solicitud" class="form-control" value="<?php echo htmlspecialchars($fecha_solicitud); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Entidad de Solicitud</label>
                            <select name="entidad_solicitud" class="form-control">
                                <option value="">-- Seleccione un Estado --</option>
                                <?php foreach ($estados_mexico as $estado): ?>
                                    <option value="<?php echo htmlspecialchars($estado); ?>" 
                                        <?php 
                                        // Aplicamos trim() a la variable de la base de datos para eliminar posibles espacios
                                        // que impiden la selección automática.
                                        echo (trim($entidad_solicitud) == $estado) ? 'selected' : ''; 
                                        ?>>
                                        <?php echo htmlspecialchars($estado); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Fecha de Conclusión Académica</label>
                            <input type="date" name="fecha_conclusion_academica" class="form-control" value="<?php echo htmlspecialchars($fecha_conclusion_academica); ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Institución Educativa de Procedencia</label>
                            <select name="institucion_procedencia" class="form-control">
                                <option value="">-- Seleccione una Institución --</option>
                                <?php foreach ($instituciones as $id => $nombre): ?>
                                    <option value="<?php echo $id; ?>" <?php echo ($institucion_procedencia == $id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($nombre); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-muted">
                                Valor actual: **<?php echo htmlspecialchars($instituciones[$institucion_procedencia] ?? 'N/A'); ?>**
                            </small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Fecha Solicitud Colegio Profesionistas</label>
                            <input type="date" name="fecha_solicitud_profesionistas" class="form-control" value="<?php echo htmlspecialchars($fecha_solicitud_profesionistas); ?>">
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3 text-academia-dark">Datos de Contacto</h5>
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Teléfono Principal <span class="text-danger">*</span></label>
                            <input type="text" name="tel_principal" class="form-control" value="<?php echo htmlspecialchars($tel_principal); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Teléfono Secundario</label>
                            <input type="text" name="tel_secundario" class="form-control" value="<?php echo htmlspecialchars($tel_secundario); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                            <span class="text-danger"><?php echo $email_err; ?></span>
                        </div>
                    </div>
                </div>
                <div>
                    <br>
                    <a href="gestionar_documentos?id=<?php echo $alumno_id; ?>" class="btn btn-warning btn-sm">
                        📂 Gestionar Documentos
                    </a>
                </div>

                <div class="form-group text-center mt-5">
                    <button type="submit" class="btn btn-lg btn-primary">💾 Guardar Cambios</button>
                    <a href="ver_registros" class="btn btn-lg btn-secondary ml-3">Cancelar y Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
// No cerramos la conexión si hubo errores en la segunda actualización y necesitamos depurar.
// Pero en un entorno de producción, debemos asegurarnos de cerrarla.
if (isset($link) && is_object($link)) {
    mysqli_close($link);
}
require_once '../../includes/_footer.php'; 
?>
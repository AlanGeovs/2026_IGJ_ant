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
// *** MODIFICACIÓN CLAVE 1: Cargar Catálogo de Instituciones ***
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

// ***************************************************************
// *** NUEVO BLOQUE: Cargar Catálogo de Perfiles (Carreras) ***
// ***************************************************************
$perfiles = [];
// Asumimos que la tabla alumnos286 guarda el NOMBRE del perfil (VARCHAR)
$sql_perfiles = "SELECT nombre_perfil FROM cat_perfiles WHERE activo = TRUE ORDER BY nombre_perfil ASC";
$result_perfiles = mysqli_query($link, $sql_perfiles);

if ($result_perfiles && mysqli_num_rows($result_perfiles) > 0) {
    while ($row = mysqli_fetch_assoc($result_perfiles)) {
        // El valor y la etiqueta serán el nombre de la carrera
        $perfiles[] = $row['nombre_perfil'];
    }
}
// ***************************************************************

// Verifica si el usuario no tiene los roles permitidos (Acuerdo 286 o Administrador)
if (!isset($_SESSION["role"]) || ($_SESSION["role"] != "acuerdo286" && $_SESSION["role"] != "administrador")) {
    header("location: /acuerdo286/index");
    exit;
}

//Obtener el ID del usuario logueado ***
$usuario_alta_id = isset($_SESSION["id"]) ? (int)$_SESSION["id"] : NULL;

// Variables para manejo de datos y errores
$nombres = $primer_apellido = $segundo_apellido = $curp = $nivel = $perfil = $folio_id = $tel_principal = $tel_secundario = $email = "";
$fecha_solicitud = $entidad_solicitud = $fecha_conclusion_academica = $fecha_solicitud_profesionistas = "";
// *** MODIFICACIÓN CLAVE 2: La variable ahora guarda el ID (entero)
$institucion_procedencia = 0;

$nombre_err = $curp_err = $folio_err = $email_err = $upload_err = $general_msg = "";
$user_creation_error = "";

// Lógica de POST (procesamiento)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recolección, Sanitización y CONVERSIÓN A MAYÚSCULAS (strtoupper) de Datos
    // ********************************************************************************
    $nombres = strtoupper(trim($_POST["nombres"]));
    $primer_apellido = strtoupper(trim($_POST["primer_apellido"]));
    $segundo_apellido = strtoupper(trim($_POST["segundo_apellido"]));
    $curp = strtoupper(trim($_POST["curp"]));
    $nivel = trim($_POST["nivel"]);
    // $perfil viene del SELECT como el nombre, por lo que se convierte a mayúsculas.
    $perfil = strtoupper(trim($_POST["perfil"]));
    $folio_id = strtoupper(trim($_POST["folio_id"])); // Folio y CURP siempre en mayúsculas
    $entidad_solicitud = strtoupper(trim($_POST["entidad_solicitud"]));
    // El Email se deja en minúsculas/tal cual, ya que es sensible a mayúsculas en algunos sistemas.
    $email = trim($_POST["email"]);

    // Campos que no requieren conversión a mayúsculas (fechas y números de teléfono)
    $tel_principal = trim($_POST["tel_principal"]);
    $tel_secundario = trim($_POST["tel_secundario"]);
    $fecha_solicitud = $_POST["fecha_solicitud"];
    $fecha_conclusion_academica = $_POST["fecha_conclusion_academica"];
    $fecha_solicitud_profesionistas = $_POST["fecha_solicitud_profesionistas"];

    // ***************************************************************
    // *** MODIFICACIÓN CLAVE 3: Recolección del ID (INT) ***
    // ***************************************************************
    $institucion_procedencia = (isset($_POST["institucion_procedencia"]) && is_numeric($_POST["institucion_procedencia"])) ? (int)$_POST["institucion_procedencia"] : NULL;
    // ***************************************************************

    // 2. Validación del Folio de Identificación (ÚNICO en alumnos286)
    $sql_folio = "SELECT id FROM alumnos286 WHERE folio_identificacion = ?";
    if ($stmt_folio = mysqli_prepare($link, $sql_folio)) {
        mysqli_stmt_bind_param($stmt_folio, "s", $param_folio);
        $param_folio = $folio_id;
        if (mysqli_stmt_execute($stmt_folio)) {
            mysqli_stmt_store_result($stmt_folio);
            if (mysqli_stmt_num_rows($stmt_folio) > 0) {
                $folio_err = "❌ Este Folio de Identificación ya está registrado como sustentante.";
            }
        } else {
            $general_msg = "<div class='alert alert-danger'>Error de consulta al validar folio en sustentantes.</div>";
        }
        mysqli_stmt_close($stmt_folio);
    }

    // 3. Validación del Email (ÚNICO en alumnos286)
    $sql_email = "SELECT id FROM alumnos286 WHERE email = ?";
    if ($stmt_email = mysqli_prepare($link, $sql_email)) {
        mysqli_stmt_bind_param($stmt_email, "s", $param_email);
        $param_email = $email;
        if (mysqli_stmt_execute($stmt_email)) {
            mysqli_stmt_store_result($stmt_email);
            if (mysqli_stmt_num_rows($stmt_email) > 0) {
                $email_err = "❌ Este Email ya está registrado en la tabla de sustentantes.";
            }
        }
        mysqli_stmt_close($stmt_email);
    }

    // *********************************************************************************
    // *** NUEVA VALIDACIÓN CLAVE 4: Email ÚNICO en la tabla users ***
    // *********************************************************************************
    if (empty($email_err)) {
        $sql_user_email_check = "SELECT id FROM users WHERE email = ?";
        if ($stmt_user_email_check = mysqli_prepare($link, $sql_user_email_check)) {
            mysqli_stmt_bind_param($stmt_user_email_check, "s", $param_email_user);
            $param_email_user = $email;
            if (mysqli_stmt_execute($stmt_user_email_check)) {
                mysqli_stmt_store_result($stmt_user_email_check);
                if (mysqli_stmt_num_rows($stmt_user_email_check) > 0) {
                    $email_err = "❌ **ERROR DE USUARIO:** Este email ya está registrado y asociado a otro usuario del sistema.";
                }
            }
            mysqli_stmt_close($stmt_user_email_check);
        }
    }
    // *********************************************************************************

    // 5. Validación: Folio como Username (ÚNICO en users)
    if (empty($folio_err) && empty($email_err)) { // Revisar también si el email_err está vacío
        $sql_user_check = "SELECT id FROM users WHERE username = ?";
        if ($stmt_user_check = mysqli_prepare($link, $sql_user_check)) {
            mysqli_stmt_bind_param($stmt_user_check, "s", $param_user);
            $param_user = $folio_id;
            if (mysqli_stmt_execute($stmt_user_check)) {
                mysqli_stmt_store_result($stmt_user_check);
                if (mysqli_stmt_num_rows($stmt_user_check) > 0) {
                    $folio_err = "❌ Este folio ya existe como usuario de acceso (Username).";
                }
            }
            mysqli_stmt_close($stmt_user_check);
        }
    }


    // 6. Procesar el Registro si NO HAY ERRORES
    if (empty($folio_err) && empty($email_err) && empty($nombre_err) && empty($curp_err)) {

        $ruta_documentos = '';

        // ***************************************************************
        // *** Sentencia INSERT a alumnos286 ***
        // ***************************************************************
        $sql_insert = "INSERT INTO alumnos286 (nombres, primer_apellido, segundo_apellido, curp, nivel, perfil, folio_identificacion, telefono_principal, telefono_secundario, email, ruta_documentos, fecha_solicitud, entidad_solicitud, fecha_conclusion_academica, institucion_procedencia, fecha_solicitud_profesionistas,usuario_alta_id, usuario_modificacion_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {

            $ruta_documentos_base = '/acuerdo286/documentos_sustentantes_286/' . $folio_id . '/';
            $param_usuario_modificacion_id = $usuario_alta_id;

            // Tipos de parámetros: ssssssssss(10) s(ruta) s(f_solic) s(entidad) s(f_concl) i(inst_ID) s(f_profesionistas)
            mysqli_stmt_bind_param($stmt_insert, "ssssssssssssssisii",
                $nombres, $primer_apellido, $segundo_apellido, $curp, $nivel, $perfil,
                $folio_id, $tel_principal, $tel_secundario, $email,
                $ruta_documentos_base,
                // NUEVOS PARÁMETROS
                $fecha_solicitud, $entidad_solicitud, $fecha_conclusion_academica,
                $institucion_procedencia, // <-- Es un INT (i)
                $fecha_solicitud_profesionistas,
                $usuario_alta_id, // <-- Es un INT (i)
                $param_usuario_modificacion_id // <-- Es un INT (i)
            );

            if (mysqli_stmt_execute($stmt_insert)) {

                // Obtener el ID del alumno recién insertado para potencial rollback
                $last_alumno_id = mysqli_insert_id($link);

                // *** CREACIÓN DEL USUARIO DE INICIO DE SESIÓN ***
                $alumno_user = $folio_id;
                $initial_password = $folio_id;
                $hashed_password = password_hash($initial_password, PASSWORD_DEFAULT);
                $alumno_role_id = 4;

                // *********************************************************************************
                // *** MODIFICACIÓN CLAVE 7: Insertar Correo en la tabla users ***
                // *********************************************************************************
                $sql_user_insert = "INSERT INTO users (username, password, email, role_id) VALUES (?, ?, ?, ?)";
                if ($stmt_user = mysqli_prepare($link, $sql_user_insert)) {
                    // Tipos: s (username), s (password), s (email), i (role_id)
                    mysqli_stmt_bind_param($stmt_user, "sssi", $alumno_user, $hashed_password, $email, $alumno_role_id);

                    if (!mysqli_stmt_execute($stmt_user)) {

                        // *** MODIFICACIÓN CLAVE 8: Rollback Manual ***
                        // Si la creación del usuario falla (probablemente por email duplicado), eliminamos el registro de alumnos286
                        $user_creation_error = "<div class='alert alert-danger'>❌ **ERROR DE USUARIO:** Falló la creación del usuario. El email **{$email}** ya podría estar en uso. Se revirtió el registro del sustentante. Razón: " . mysqli_error($link) . "</div>";

                        // Rollback: Eliminar el alumno recién creado
                        $sql_rollback = "DELETE FROM alumnos286 WHERE id = ?";
                        if ($stmt_rollback = mysqli_prepare($link, $sql_rollback)) {
                            mysqli_stmt_bind_param($stmt_rollback, "i", $last_alumno_id);
                            mysqli_stmt_execute($stmt_rollback);
                            mysqli_stmt_close($stmt_rollback);
                        }

                    } else {
                        // ** Éxito en ambas inserciones **

                        // B. Lógica de Carga de Documentos
                        $upload_dir_physical = $_SERVER['DOCUMENT_ROOT'] . '/acuerdo286/documentos_sustentantes_286/' . $folio_id . '/';

                        if (!is_dir($upload_dir_physical)) {
                            if (!mkdir($upload_dir_physical, 0777, true)) {
                                $upload_err = "❌ Error: No se pudo crear el directorio de documentos.";
                            }
                        }

                        $uploaded_count = 0;
                        $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];

                        if (isset($_FILES['documentos']) && $upload_err == "") {
                            foreach ($_FILES['documentos']['name'] as $key => $name) {
                                $file_tmp = $_FILES['documentos']['tmp_name'][$key];
                                $file_type = $_FILES['documentos']['type'][$key];

                                if (in_array($file_type, $allowed_types) && $file_tmp != "") {
                                    $sanitized_name = str_replace(' ', '_', $name);
                                    $target_file = $upload_dir_physical . basename($sanitized_name);

                                    if (move_uploaded_file($file_tmp, $target_file)) {
                                        $uploaded_count++;
                                    }
                                }
                            }
                        }

                        // Mensaje final de éxito
                        $general_msg = $user_creation_error . "<div class='alert alert-success'>✅ Sustentante y usuario registrados con éxito. Se cargaron {$uploaded_count} documentos.</div>";

                        // Limpiar los campos del formulario
                        $nombres = $primer_apellido = $segundo_apellido = $curp = $nivel = $perfil = $folio_id = $tel_principal = $tel_secundario = $email = "";
                        $fecha_solicitud = $entidad_solicitud = $fecha_conclusion_academica = $fecha_solicitud_profesionistas = "";
                        $institucion_procedencia = 0; // Limpiar el ID
                    }

                    mysqli_stmt_close($stmt_user);
                } else {
                    $user_creation_error = "<div class='alert alert-danger'>❌ Error al preparar la consulta para crear el usuario.</div>";
                    // Si falla la preparación, no se puede hacer mucho más que reportar
                }

                // Si hubo un error en la creación del usuario y se realizó el rollback, mostrar el mensaje de error de usuario
                if (!empty($user_creation_error)) {
                    $general_msg = $user_creation_error;
                }

            } else {
                $general_msg = "<div class='alert alert-danger'>❌ Error al insertar al sustentante: " . mysqli_error($link) . "</div>";
            }
            mysqli_stmt_close($stmt_insert);
        }

    } else {
        $general_msg = "<div class='alert alert-warning'>⚠️ Por favor, corrige los errores de validación.</div>";
    }
}
?>

<div class="container my-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-academia text-white py-3">
            <h4 class="mb-0">📝 Registro de nuevo sustentante</h4>
        </div>
        <div class="card-body">

            <?php echo $general_msg; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">

                <h5 class="mt-4 mb-3 text-academia-dark">Datos Personales y de Identificación</h5>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nombre(s) <span class="text-danger">*</span></label>
                            <input type="text" name="nombres" class="form-control" value="<?php echo htmlspecialchars($nombres); ?>" required 
                                       style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                            <span class="text-danger"><?php echo $nombre_err; ?></span>
                        </div>
                        <div class="form-group">
                            <label>Primer Apellido <span class="text-danger">*</span></label>
                            <input type="text" name="primer_apellido" class="form-control" value="<?php echo htmlspecialchars($primer_apellido); ?>" required 
                                       style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="form-group">
                            <label>Segundo Apellido</label>
                            <input type="text" name="segundo_apellido" class="form-control" value="<?php echo htmlspecialchars($segundo_apellido); ?>" 
                                       style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="form-group">
                            <label>CURP <span class="text-danger">*</span></label>
                            <input type="text" name="curp" class="form-control" maxlength="18" value="<?php echo htmlspecialchars($curp); ?>" required 
                                       style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                            <span class="text-danger"><?php echo $curp_err; ?></span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nivel <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" value="LICENCIATURA" readonly><input type="hidden" name="nivel" value="LICENCIATURA">
                        </div>
                        <div class="form-group">
                            <label>Perfil (Carrera) <span class="text-danger">*</span></label>
                             <select name="perfil" class="form-control" required>
                                 <option value="">Seleccione Carrera</option>
                                 <?php foreach ($perfiles as $nombre_perfil): ?>
                                     <option value="<?php echo htmlspecialchars($nombre_perfil); ?>" <?php echo (strtoupper($nombre_perfil) == $perfil) ? 'selected' : ''; ?>>
                                         <?php echo htmlspecialchars($nombre_perfil); ?>
                                     </option>
                                 <?php endforeach; ?>
                             </select>
                        </div>
                        <div class="form-group">
                            <label>Folio de Identificación Único <span class="text-danger">*</span></label>
                            <input type="text" name="folio_id" class="form-control" value="<?php echo htmlspecialchars($folio_id); ?>" required 
                                       style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                            <small class="form-text text-muted">Folio único para validación.</small>
                            <span class="text-danger"><?php echo $folio_err; ?></span>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3 text-academia-dark">Datos Académicos y de Solicitud (Nuevos)</h5>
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
                                    <option value="<?php echo htmlspecialchars($estado); ?>" <?php echo (strtoupper($estado) == $entidad_solicitud) ? 'selected' : ''; ?>>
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
                            <label>Institución Educativa de Procedencia <span class="text-danger">*</span></label>
                            <select name="institucion_procedencia" class="form-control" required>
                                <option value="">-- Seleccione una Institución --</option>
                                <?php foreach ($instituciones as $id => $nombre): ?>
                                    <option value="<?php echo $id; ?>" <?php echo ($institucion_procedencia == $id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($nombre); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-muted">El valor guardado en la BD es el ID del catálogo.</small>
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
                            <input type="text" name="tel_principal" class="form-control" maxlength="10" 
                                pattern="\d{10}" 
                                title="Debe contener exactamente 10 dígitos numéricos." value="<?php echo htmlspecialchars($tel_principal); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Teléfono Secundario</label>
                            <input type="text" name="tel_secundario" maxlength="10" 
                                pattern="\d{10}" 
                                title="Debe contener exactamente 10 dígitos numéricos." class="form-control" value="<?php echo htmlspecialchars($tel_secundario); ?>">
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

                <h5 class="mt-4 mb-3 text-academia-dark">Documentación y Constancias</h5>
                <hr>
                <div class="form-group">
                    <label for="documentos">Cargar documentos del sustentante (PDF)</label>
                    <input type="file" name="documentos[]" class="form-control-file" id="documentos" multiple accept=".pdf">
                    <small class="form-text text-muted">Seleccione todas las constancias y documentos a cargar.</small>
                    <span class="text-danger"><?php echo $upload_err; ?></span>
                </div>

                <div class="form-group text-center mt-5">
                    <button type="submit" class="btn btn-lg btn-success">Registrar sustentante</button>
                    <a href="acuerdo286" class="btn btn-lg btn-secondary ml-3">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
// Incluye el pie de página (incluyendo scripts de Bootstrap)
require_once '../../includes/_footer.php';
?>
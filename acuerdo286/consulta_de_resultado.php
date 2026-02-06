<?php
// consulta_de_evaluacion.php

// --------------------------------------------------------
// 1. INCLUSIÓN DE LA CONFIGURACIÓN DE LA BASE DE DATOS (NO MODIFICADA)
// --------------------------------------------------------

// Asegúrate de que la ruta a tu archivo config.php sea correcta
require_once __DIR__ . '/includes/config.php';

// --------------------------------------------------------
// 2. PROCESAMIENTO DE LA SOLICITUD DEL FORMULARIO
// --------------------------------------------------------

$datos_alumno = null;
$folio_busqueda = '';
$error_busqueda = '';
$error_consulta = '';

// Valores estáticos solicitados
$institucion_evaluadora = 'Instituto Especializado en Computación y Administración';
$institucion_evaluadora2 = '"Gauss Jordan"';
$sede_aplicacion = 'INSTITUTO "GAUSS JORDAN"';
$antecedente_academico = 'BACHILLERATO';
$tipo_documento_expedir = 'TÍTULO';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_folio = $_POST['folio_identificacion'] ?? '';
}
// Prioridad 2: Obtener el folio del parámetro GET (escaneo de QR)
elseif (isset($_GET['folio']) && !empty(trim($_GET['folio']))) {
    $input_folio = $_GET['folio'];
} else {
    $input_folio = ''; // No hay folio que buscar
}

// Lógica de búsqueda si hay un folio proporcionado (por POST o GET)
if (!empty(trim($input_folio))) {
    $folio_busqueda = trim($input_folio);
    
    // ** Consulta SQL actualizada para incluir CURP, Calificación Numérica Global y Fecha de Firma.
    // ** Se asume una tabla 'cat_instituciones' con id y nombre_institucion
    $sql = "
        SELECT
            A.nombres, A.primer_apellido, A.segundo_apellido, A.nivel, A.perfil,
            A.curp,
            CI.nombre_institucion AS institucion_procedencia_nombre,
            R.calificacion_global, R.resultado_global, R.calificacion_numerica_global, R.fecha_firma,
            R.calificacion_teorica, R.resultado_teorica, R.fecha_teorica,
            R.calificacion_practica, R.resultado_practica, R.fecha_practica
        FROM
            alumnos286 A
        LEFT JOIN
            resultados_evaluacion R ON A.folio_identificacion = R.folio_identificacion
        LEFT JOIN
            cat_instituciones CI ON A.institucion_procedencia = CI.id
        WHERE
            A.folio_identificacion = ?
    ";

    // Usando consultas preparadas de mysqli para seguridad
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $param_folio);
        $param_folio = $folio_busqueda;
        
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) === 1) {
                $datos_alumno = mysqli_fetch_assoc($result);
            } else {
                // Si viene de GET (QR), no se encontró el folio.
                if ($_SERVER["REQUEST_METHOD"] != "POST") {
                    $error_consulta = "Folio de Identificación no encontrado o datos incompletos.";
                }
            }
            mysqli_stmt_close($stmt);

        } else {
            $error_consulta = "Error al ejecutar la consulta: " . mysqli_error($link);
        }
    } else {
        $error_consulta = "Error al preparar la consulta: " . mysqli_error($link);
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error_busqueda = "Por favor, ingrese un Folio de Identificación.";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Evaluación de Alumno</title>
    <style>
        /* Estilos generales y del cuerpo */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5; /* Fondo gris claro */
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Alineación al inicio (arriba) */
            min-height: 100vh;
            margin: 0;
            padding: 40px 20px;
        }

        /* Contenedor principal del diseño */
        .card-container {
            width: 100%;
            max-width: 900px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
            padding: 30px 40px; /* Padding original */
        }
        /* Aplicar un padding más compacto en pantallas pequeñas (usando Media Query) */
        @media (max-width: 600px) {
            .card-container {
                padding: 20px 15px; /* Reducir padding horizontal para móviles */
                margin: 20px 10px; /* Asegurar un pequeño margen en los bordes */
            }
        }


        /* Estilo para el encabezado de la Institución */
        .header-institucion {
            text-align: center;
            margin-bottom: 25px;
        }
        .header-institucion .logo {
            height: 50px; /* Tamaño del logo */
            margin-bottom: 10px;
        }
        .header-institucion .institucion-evaluadora {
            font-size: 0.9em;
            color: #6c757d;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .header-institucion h1 {
            color: #212529; /* Título principal oscuro */
            font-size: 1.8em;
            font-weight: 600;
            line-height: 1.3;
            margin: 0;
        }
        .divider {
            border: none;
            height: 1px;
            background-color: #e9ecef;
            margin: 25px 0;
        }

        /* Estilo para la sección de consulta */
        .consulta-header h2 {
            color: #8b0000; /* Color vino tinto */
            font-size: 1.8em;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .consulta-header p {
            color: #495057;
            margin-bottom: 25px;
        }

        /* Estilos del formulario */
        .form-busqueda {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .form-busqueda input[type="text"] {
            flex-grow: 1; /* Ocupa el espacio disponible */
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        .form-busqueda input[type="text"]:focus {
            border-color: #8b0000;
            outline: none;
            box-shadow: 0 0 0 0.1rem rgba(139, 0, 0, 0.25);
        }
        .form-busqueda button[type="submit"] {
            background-color: #8b0000; /* Color vino tinto */
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .form-busqueda button[type="submit"]:hover {
            background-color: #a01010; /* Un poco más claro al pasar el mouse */
        }

        /* Estilos de mensajes */
        .message-box {
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            font-weight: 600;
        }
        .error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }
        .alerta {
            color: #856404;
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
        }
        .not-found {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }


        /* Estilos para la sección de resultados */
        .resultados-section {
            margin-top: 30px;
            border-top: 1px solid #e9ecef;
            padding-top: 20px;
        }
        .resultados-section h2 {
            color: #212529;
            font-size: 1.5em;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .resultado-tabla {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .resultado-tabla th, .resultado-tabla td {
            padding: 10px 15px;
            border-bottom: 1px solid #e9ecef;
            text-align: left;
            font-size: 0.95em;
        }
        .resultado-tabla th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
            width: 25%; /* Esto causa el desbordamiento en móviles */
        }


        /* AJUSTE 1: Media Query para optimizar la visualización en tablets y móviles */
        @media (max-width: 768px) { 
            
            /* Configuración de Flexbox para la tabla de Datos Personales y Académicos */
            .resultado-tabla:not(.evaluacion-global):not(.resultados-area) tr {
                display: flex; /* Usar flexbox para alinear contenido */
                flex-wrap: wrap; /* Permitir que los elementos salten de línea */
                border: none; /* Eliminar el borde de la fila */
                margin-bottom: 0;
            }
            
            /* Ocultar todos los TH (Encabezados) y THEAD en este modo */
            .resultado-tabla th, .resultado-tabla thead {
                display: none !important;
            }

            /* Convertir cada par de TH/TD en un bloque que ocupa la mitad del ancho */
            .resultado-tabla:not(.evaluacion-global):not(.resultados-area) td {
                display: flex; /* Permitir que el contenido dentro de TD se alinee */
                justify-content: space-between; /* Título a la izquierda, valor a la derecha */
                width: 100%; /* Ahora cada campo ocupa el 100% de la fila */
                padding: 8px 0; /* Espacio vertical reducido */
                border-bottom: 1px dashed #e9ecef; /* Separador sutil */
                text-align: right;
                font-size: 1em;
            }
            
            /* Mostrar la etiqueta (data-label) para los campos de Datos Personales */
            .resultado-tabla:not(.evaluacion-global):not(.resultados-area) td:before {
                content: attr(data-label);
                position: static; /* No usar posición absoluta */
                font-weight: 600; /* Menos negrita */
                color: #495057;
                text-align: left;
            }
            
            /* ---------------------------------------------------------------------- */
            /* AJUSTE 2: Mejoras para la Tabla de Resultados Global y de Áreas */
            /* ---------------------------------------------------------------------- */

            /* Tabla de Resultados Global (la que tiene Puntaje, Calificación, Resultado) */
            .evaluacion-global td {
                display: flex;
                justify-content: space-between;
                width: 100%;
                padding: 10px 15px;
                border-bottom: 1px solid #e9ecef;
            }
            
            .evaluacion-global td:before {
                content: attr(data-label);
                font-weight: 600;
                color: #212529;
                font-size: 1em;
            }
            
            /* Estilos para la tabla de Áreas (Teórica / Práctica) */
            .resultados-area tr {
                border: 1px solid #e9ecef;
                margin-bottom: 15px;
                border-radius: 6px;
                padding: 15px 15px 0 15px; /* Padding interno para separar */
                display: block;
            }

            .resultados-area tr td {
                display: flex;
                justify-content: space-between;
                padding: 5px 0;
                border-bottom: none;
            }

            .resultados-area tr td:before {
                content: attr(data-label);
                font-weight: 600;
                color: #495057;
                text-align: left;
            }
            
            .resultados-area tr td:not(:nth-child(1)) { /* Aplicar a todo menos al título de Área */
                display: flex;
                justify-content: space-between;
                padding: 5px 0; /* <--- QUITAR EL PADDING HORIZONTAL YA QUE YA ESTÁ EN EL TR PADRE */
                border-bottom: none;
                /* Para asegurar el espacio si fuera necesario (aunque no debería) */
                /* margin: 0 15px; */
            }
            
            .resultados-area tr td:nth-child(1) { /* Estilo para el campo 'Área' (Teórica/Práctica) */
                font-size: 1.2em;
                font-weight: 700;
                color: #8b0000;
                border-bottom: 2px solid #8b0000;
                margin-bottom: 10px;
                padding-bottom: 10px;
                /* Asegurar que el título de área también tenga el mismo espacio lateral */
                /* Si está dentro del TR que tiene 15px de padding, esto no es necesario */
            }
        }













        /* Estilos específicos para resultados de evaluación */
        .evaluacion-global th {
            background-color: #f0f8ff; /* Azul claro para destacar */
            font-size: 1.05em;
        }
        .evaluacion-global td {
            font-weight: 700;
            font-size: 1.1em;
        }
        .res-acreditado { color: #228B22; } /* Verde oscuro */
        .res-no-acreditado { color: #8b0000; } /* Rojo/Vino */
        .res-bueno { color: #228B22; } /* Amarillo/Naranja */
        .res-excelente { color: #228B22; } /* Azul brillante */
        
        /* Estilos para el glosario */
        .glosario-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #ced4da; /* Línea de división suave */
        }
        .glosario-section h3 {
            color: #495057;
            font-size: 1.2em;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .glosario-section dl {
            margin: 0;
            padding: 0;
        }
        .glosario-section dt {
            font-weight: 700;
            color: #8b0000; /* Destacar el término */
            margin-top: 10px;
        }
        .glosario-section dd {
            margin-left: 0;
            padding-left: 0;
            margin-bottom: 10px;
            font-size: 0.9em;
            color: #343a40;
        }

    </style>
</head>
<body>
    <div class="card-container">
        
        <div class="header-institucion">
            <img src="img/ugj.webp" alt="Gauss Jordan Logo" class="logo">
            <p class="institucion-evaluadora">INSTITUCIÓN EVALUADORA</p>
            <h1><?php echo htmlspecialchars($institucion_evaluadora); ?></h1>
            <h1><?php echo htmlspecialchars($institucion_evaluadora2); ?></h1>
        </div>

        <hr class="divider">
        
        <div class="consulta-header">
            <h2>Consulta de Resultados de Evaluación</h2>
            <p>Ingrese el Folio de Identificación para acceder a su dictamen.</p>
        </div>
<!--//echo htmlspecialchars($_SERVER["PHP_SELF"]); -->
<!--consulta_de_resultado-->
        <form action="consulta_de_resultado" method="POST" class="form-busqueda">
            <input type="text" id="folio_identificacion" name="folio_identificacion" 
                    value="<?php echo htmlspecialchars($folio_busqueda); ?>" 
                    placeholder="E.g., IGJ-20250926-002"
                    required>
            <button type="submit">Buscar Resultados</button>
        </form>

        <?php 
            if (!empty($error_busqueda)) { echo "<p class='message-box error'>$error_busqueda</p>"; }
            if (!empty($error_consulta)) { echo "<p class='message-box error'>$error_consulta</p>"; }
        ?>

        <?php if ($datos_alumno): // Si se encontraron datos del alumno ?>

            <div class="resultados-section">
                <h2>Datos Personales y Académicos</h2>
                <table class="resultado-tabla">
                    <tr>
                        <th>Nombre Completo</th>
                        <td data-label="Nombre Completo"><?php echo htmlspecialchars("{$datos_alumno['nombres']} {$datos_alumno['primer_apellido']} {$datos_alumno['segundo_apellido']}"); ?></td>
                        <th>CURP</th>
                        <td data-label="CURP"><?php echo htmlspecialchars($datos_alumno['curp'] ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Nivel / Perfil</th>
                        <td data-label="Nivel / Perfil"><?php echo htmlspecialchars("{$datos_alumno['nivel']} / {$datos_alumno['perfil']}"); ?></td>
                        <th>Institución de Procedencia</th>
                        <td data-label="Inst. Procedencia"><?php echo htmlspecialchars(strtoupper($datos_alumno['institucion_procedencia_nombre']) ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th data-label="Antecedente">Antecedente Académico Previo</th>
                        <td><?php echo htmlspecialchars($antecedente_academico); ?></td>
                        <th>Tipo de Documento a Expedir</th>
                        <td data-label="Documento"><?php echo htmlspecialchars($tipo_documento_expedir); ?></td>
                    </tr>
                    <tr>
                        <th>Sede de Aplicación Autorizada</th>
                        <td data-label="Sede de Aplicación"><?php echo htmlspecialchars($sede_aplicacion); ?></td>
                        <th>Fecha y Hora de Emisión</th>
                        <td data-label="Fecha de Emisión"><?php echo htmlspecialchars($datos_alumno['fecha_firma'] ?? 'Pendiente'); ?></td>
                    </tr>
                </table>

                <?php if ($datos_alumno['resultado_global'] !== null): // Si hay resultados de evaluación ?>
                    
                    <h2>Resultados de Evaluación</h2>
                    
                    <table class="resultado-tabla resultados-area evaluacion-global">
                        <tr>
                            <th>Puntaje global</th>
                            <td data-label="Puntaje global"><?php echo htmlspecialchars($datos_alumno['calificacion_global'] ?? 'N/A'); ?></td>
                            <th>Calificación numérica global</th>
                            <td data-label="Calificación numérica global"><?php echo htmlspecialchars($datos_alumno['calificacion_numerica_global'] ?? 'N/A'); ?></td>
                            <th>Resultado global</th>
                            <td data-label="Resultado global" class="<?php 
                                $res_global = $datos_alumno['resultado_global'];
                                if ($res_global === 'ACREDITADO') echo 'res-acreditado';
                                elseif ($res_global === 'BUENO') echo 'res-bueno';
                                elseif ($res_global === 'EXCELENTE') echo 'res-excelente';
                                else echo 'res-no-acreditado';
                            ?>">
                                <?php echo htmlspecialchars($datos_alumno['resultado_global']); ?>
                            </td>
                        </tr>
                    </table>
                    
                    <table class="resultado-tabla resultados-area"> <thead>
                        <tr>
                            <th style="width: 20%;">Área</th>
                            <th style="width: 20%;">Calificación</th>
                            <th style="width: 30%;">Resultado</th>
                            <th style="width: 30%;">Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-label="Área">Teórica</td> <td data-label="Calificación"><?php echo htmlspecialchars($datos_alumno['calificacion_teorica'] ?? 'N/A'); ?></td>
                            <td data-label="Resultado" class="<?php echo ($datos_alumno['resultado_teorica'] === 'NO ACREDITADO' ? 'res-no-acreditado' : 'res-acreditado'); ?>;">
                                <?php echo htmlspecialchars($datos_alumno['resultado_teorica'] ?? 'Pendiente'); ?>
                            </td>
                            <td data-label="Fecha"><?php echo htmlspecialchars($datos_alumno['fecha_teorica'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td data-label="Área">Práctica</td> <td data-label="Calificación"><?php echo htmlspecialchars($datos_alumno['calificacion_practica'] ?? 'N/A'); ?></td>
                            <td data-label="Resultado" class="<?php echo ($datos_alumno['resultado_practica'] === 'NO ACREDITADO' ? 'res-no-acreditado' : 'res-acreditado'); ?>;">
                                <?php echo htmlspecialchars($datos_alumno['resultado_practica'] ?? 'Pendiente'); ?>
                            </td>
                            <td data-label="Fecha"><?php echo htmlspecialchars($datos_alumno['fecha_practica'] ?? 'N/A'); ?></td>
                        </tr>
                    </tbody>
                </table>

                    <div class="glosario-section">
                        <h3>Glosario de Resultados de Evaluación</h3>
                        <dl>
                            <dt>No Acreditado</dt>
                            <dd>El sustentante no cuenta con los conocimientos para acreditar el nivel.</dd>
                            
                            <dt>Acreditado</dt>
                            <dd>Cuando ha logrado los resultados satisfactorios, donde posee un conjunto de conocimientos y habilidades que son indispensables para un egresado de licenciatura.</dd>
                            
                            <dt>Bueno</dt>
                            <dd>Cuando posee conocimientos, habilidades y destrezas superiores, cumpliendo con el perfil de egreso de la licenciatura, que en conjunto este nivel representa más del 70%, además de poseer los niveles cognitivos necesarios para demostrar en un campo profesional.</dd>
                            
                            <dt>Excelente</dt>
                            <dd>Cuando domina los conocimientos, habilidades y destrezas; puede desarrollarlos en contextos y condiciones de una mayor complejidad, mismos que son asociados a niveles cognitivos superiores.</dd>
                        </dl>
                    </div>


                <?php else: // Si no hay resultados de evaluación ?>
                    <div class="message-box alerta">
                        ⚠️ **Aún no hay resultados de evaluación** registrados para este Folio de Identificación.
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error_busqueda) && empty($error_consulta)): // Si se buscó pero no se encontró ?>
            <div class="message-box not-found">
                ❌ **Folio de Identificación no encontrado.** Verifique que el folio sea correcto.
            </div>
        <?php endif; ?>

    </div>
</body>
</html>
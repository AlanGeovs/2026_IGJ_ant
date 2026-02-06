<?php
date_default_timezone_set('America/Mexico_City');
// ====================================================================
// CONFIGURACIÓN DE LIBRERÍAS
// ====================================================================

// --- 1. Librería QR Code ---


// USANDO EL AUTOLOAD DE COMPOSER
require_once '../../vendor/autoload.php';


require_once '../../libs/phpqrcode/qrlib.php';

// --- 2. Librería FPDF y Configuración ---
// Este archivo incluye FPDF y, crucialmente, establece la conexión $link a la BD.
require_once '../../includes/config.php';


// ====================================================================
// FUNCIÓN DE GENERACIÓN DE QR (LOCAL Y TEMPORAL)
// ====================================================================

/**
* Genera el archivo PNG del Código QR usando PHP QR Code
* y lo guarda en una ubicación temporal.
*
* NOTA: La clase QRcode se llama utilizando su namespace global \QRcode
* o el alias definido por el autoloader (si aplica).
*/
function generate_qr_local($data_to_encode, $folio_identificacion) {
// Directorio temporal para guardar la imagen (debe existir y tener permisos de escritura)
// Usar una ruta absoluta o relativa a un punto de referencia conocido
// Usaremos el mismo esquema de ruta relativa (subiendo 3 niveles desde dashboards/acuerdo286)
$temp_dir = '../../temp/';

// **MODIFICACIÓN INICIO: Sanitizar el folio para el nombre del archivo temporal**
$folio_para_archivo = str_replace('/', '_', $folio_identificacion);
// **MODIFICACIÓN FIN**

// Crear la carpeta temporal si no existe
if (!is_dir($temp_dir)) {
if (!mkdir($temp_dir, 0777, true)) {
error_log("ERROR: No se pudo crear el directorio temporal para el QR: " . $temp_dir);
return '';
}
}

// **USAR el folio sanitizado aquí**
$qr_filename = 'qr_' . $folio_para_archivo . '.png';
$file_path = $temp_dir . $qr_filename;

try {
// Generar el QR: ECC: H (Alto), Size: 6, Margin: 2
// Se utiliza el namespace completo o global \QRcode para asegurar la carga.
\QRcode::png($data_to_encode, $file_path, QR_ECLEVEL_H, 6, 2);

return $file_path;

} catch (Exception $e) {
error_log("ERROR al generar el QR con PHP QR Code: " . $e->getMessage());
return '';
}
}


// ====================================================================
// AUTENTICACIÓN Y EXTRACCIÓN DE DATOS
// ====================================================================

session_start();
$allowed_roles = ['administrador', 'acuerdo286'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
die("Acceso denegado.");
}

$folio_identificacion = $_GET['folio'] ?? '';

// **MODIFICACIÓN INICIO: Limpiar el folio para su uso en rutas y nombres de archivo**
// Reemplazar el carácter '/' por '_' para evitar errores de ruta/archivo
$folio_sanitizado = str_replace('/', '_', $folio_identificacion);
// **MODIFICACIÓN FIN**

// --- 1. Parámetros de Control (NUEVO) ---
// Define la acción: 'ver' (ver archivo guardado) o 'generar' (generar y guardar)
$accion = $_GET['accion'] ?? 'generar';
// Define el modo (si se necesita distinguir entre sin_firma o firmado)
$modo = $_GET['modo'] ?? 'sin_firma'; // <<--- ESTA VARIABLE DEFINE EL SUFIJO

if (empty($folio_identificacion)) {
die("Error: Folio de identificación no proporcionado.");
}

// ====================================================================
// --- 2. Definición de la Ruta de Guardado (IMPORTANTE: Se usa DOCUMENT_ROOT para ruta ABSOLUTA) ---
// ====================================================================

// Paso 1: Obtener la ruta absoluta de la raíz del servidor (C:\xampp\htdocs o similar)
$document_root = $_SERVER['DOCUMENT_ROOT'];

// Paso 2: Definir la ruta relativa al DOCUMENT_ROOT (sin los ../../..)
// Asumimos que la carpeta 'documentos_sustentantes' está directamente dentro de la raíz de la web (htdocs)
// Si está en 'C:\xampp\htdocs\academia\documentos_sustentantes', debes ajustar $base_path_segment.

// Para el contexto de XAMPP, donde 'academia' es la carpeta del proyecto,
// y el script está en /acuerdo286/dashboards/acuerdo286/, usamos la constante
// de PHP __DIR__ y subimos los niveles necesarios, luego concatenamos.

$project_root = dirname(dirname(dirname(__DIR__))) . '/'; // Sube a la raíz del proyecto (e.g., /acuerdo286/)

// La ruta absoluta de la carpeta de guardado en el DISCO
$base_save_dir = $project_root . 'documentos_sustentantes/dictamenes_sin_firmar/';

// Definición de las variables finales de ruta
// *****************************************************************************************
// *** ZONA DE CAMBIO: AQUÍ SE CONSTRUYE EL NOMBRE DEL ARCHIVO
// *** SOLUCIÓN: Usamos el modo solo si NO es 'sin_firma', de lo contrario,// *** forzamos el sufijo deseado.
// *****************************************************************************************

// Definimos el sufijo del archivo basado en el modo (siempre .pdf)
$sufijo_archivo = '';

if ($modo === 'firmado') {
// Si el modo es 'firmado', usamos el sufijo 'firmado'
$sufijo_archivo = "_firmado.pdf";
} else {
// Para cualquier otro modo (incluido 'sin_firma', 'generar', o vacío/null)
// forzamos el uso del sufijo deseado: _sin_firma.pdf
$sufijo_archivo = "_sin_firma.pdf";
}

// Construcción final del nombre del archivo con el sufijo correcto
// **MODIFICACIÓN: USAR $folio_sanitizado para el nombre del archivo**
$nombre_archivo_base = "dictamen_de_resultado_{$folio_sanitizado}{$sufijo_archivo}";

// *****************************************************************************************

// **MODIFICACIÓN: USAR $folio_sanitizado para el nombre del directorio**
$specific_save_dir = $base_save_dir . $folio_sanitizado . '/';
$ruta_archivo_guardado = $specific_save_dir . $nombre_archivo_base;


// --- 3. Lógica principal: Comprobar si SOLO se debe ver un archivo existente (NUEVO) ---
if ($accion === 'ver') {
if (file_exists($ruta_archivo_guardado)) {
// Enviar cabeceras y mostrar el PDF. ¡Esto detiene la ejecución!
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($ruta_archivo_guardado) . '"');
readfile($ruta_archivo_guardado);
exit;
} else {
// Si no existe, cambiamos la acción a generar para que el script lo cree.
$accion = 'generar';
error_log("ADVERTENCIA: Archivo de dictamen no encontrado en la ruta '{$ruta_archivo_guardado}'. Procediendo a generar.");
// El flujo continúa hacia la lógica de extracción de datos...
}
}


// ====================================================================
// EXTRACCIÓN DE DATOS (Solo se ejecuta si la acción es 'generar' o si 'ver' falló)
// ====================================================================

global $link; // Asegura que la conexión de config.php esté disponible
$data = [];
$sql = "
SELECT
a.nombres, a.primer_apellido, a.segundo_apellido, a.curp, a.nivel, a.perfil, a.folio_identificacion,
i.nombre_institucion,
r.calificacion_teorica, r.calificacion_practica, r.calificacion_global,
r.calificacion_trabajo_escrito, r.calificacion_presentacion, r.calificacion_sinodales,
r.resultado_teorica, r.resultado_practica, r.resultado_global,
r.fecha_teorica, r.fecha_practica, r.fecha_global, r.calificacion_numerica_global
FROM
alumnos286 a
INNER JOIN
resultados_evaluacion r ON a.folio_identificacion = r.folio_identificacion
LEFT JOIN
cat_instituciones i ON a.institucion_procedencia = i.id
WHERE
a.folio_identificacion = ?
";

if ($stmt = mysqli_prepare($link, $sql)) {
// Se usa el folio original ($folio_identificacion) para la consulta
mysqli_stmt_bind_param($stmt, "s", $folio_identificacion);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 1) {
$data = mysqli_fetch_assoc($result);
} else {
die("Error: No se encontraron resultados completos para el folio {$folio_identificacion}.");
}
mysqli_stmt_close($stmt);
} else {
die("Error al preparar la consulta de datos: " . mysqli_error($link));
}

// **NOTA IMPORTANTE:** Se remueve el cierre de conexión aquí para poder reutilizar $link en el UPDATE.

// LÓGICA DE DICTAMEN FINAL (ACREDITADO/NO ACREDITADO)
$dictamen_final = "NO ACREDITADO";
if (isset($data['resultado_global'])) {
$res_global = strtoupper($data['resultado_global']);
if ($res_global == 'ACREDITADO' || $res_global == 'BUENO' || $res_global == 'EXCELENTE') {
$dictamen_final = "ACREDITADO";
}
}


// ====================================================================
// DATOS SIMULADOS DE TIMBRADO (Reemplazar con consulta a la BD real)
// ====================================================================
$timbrado_data = [
'representante_legal' => 'Mtra. Mónica Limón Ocampo',
'cargo' => 'Directora General',
'no_certificado_sat' => '00001000000504780975',
'sello_digital' => 'Q4wV/0jV4fI1rYqQ6f+K/XjP6h+C/D5g/H7l/G8k/J9m/L1o/N3s/P5u/R7x/T9z/V0a/X2c/Z4e/b6g/d8i/f0k/h2l/j4n/l6p/n8r/p0t/r2v/t4x/v6z/x8b/z+d/B1f/D3h/F5j/H7l/J9n/L1o/N3q/P5s/R7u/T9w/V0y/X2a/Z4c/b6e/d8g/f0i/h2k/j4m/l6o/n8q/p0s/r2u/t4w/v6y/x8a/z+c/',
'fecha_hora_timbrado' => '2025-09-30T10:30:00',
];


// ====================================================================
// PASO 3: GENERACIÓN DEL PDF (usando FPDF)
// ====================================================================

// Almacenar la ruta del archivo QR generado temporalmente.
$qr_file_path = '';

class PDF extends FPDF {
// Definición de colores principales
const COLOR_AZUL_OSCURO = [31, 65, 126];
const COLOR_ROJO = [176, 30, 37];
const COLOR_GRIS_CLARO = [240, 240, 240];

function Header() {
// Logo (Lado Izquierdo)
$this->Image('../../img/logopdf.jpg', 15, 7, 30, 20);

// Texto (Centrado)
$this->SetY(13);
$this->SetFont('Arial', 'B', 12);
$this->SetTextColor(0, 0, 0);
$this->SetX(0);

$this->Cell(0, 5, utf8_decode('            Institución Evaluadora'), 0, 1, 'C');
$this->Ln(1);
$this->SetY($this->GetY() - 1);
$this->SetFont('Arial', '', 12);
$this->SetX(0);
$this->Cell(0, 5, utf8_decode('             Instituto Especializado en Computación y Administración'), 0, 1, 'C');
//$this->Ln(1);
$this->Cell(0, 5, utf8_decode('"Gauss Jordan"'), 0, 1, 'C');

$this->Ln(3);
}

function Footer() {
$page_width = $this->w;
$y_start = $this->h - 22;

// --- 1. Banda Azul Oscuro (Dirección) ---
$this->SetFillColor(self::COLOR_AZUL_OSCURO[0], self::COLOR_AZUL_OSCURO[1], self::COLOR_AZUL_OSCURO[2]);
$this->Rect(0, $y_start, $page_width, 10, 'F');

$this->SetY($y_start + 2);
$this->SetFont('Arial', 'B', 10);
$this->SetTextColor(255, 255, 255);
$direccion = utf8_decode("Dvorak No.59 Col. Vallejo. Alcaldía Gustavo A. Madero C.P. 07870 CDMX");
$this->SetX(15);
$this->Cell(0, 5, $direccion, 0, 1, 'L');

// --- 2. Banda Roja (Contacto) ---
$y_start_red = $y_start + 10;
$this->SetFillColor(self::COLOR_ROJO[0], self::COLOR_ROJO[1], self::COLOR_ROJO[2]);
$this->Rect(0, $y_start_red, $page_width, 10, 'F');

$this->SetY($y_start_red + 2);
$this->SetFont('Arial', 'B', 10);
$contacto = "55 55374400 55 55372220 www.gaussjordan.edu.mx 286@gaussjordan.edu.mx";

$this->Cell(0, 5, $contacto, 0, 0, 'C');
}

// Hoja 1: Dictamen Global (Tabla 1 con desglose práctico)
function DrawDictamen($data, $dictamen_final) {
$this->SetAutoPageBreak(true, 25);
$this->AddPage();

$nombre_completo = utf8_decode("{$data['nombres']} {$data['primer_apellido']} {$data['segundo_apellido']}");
$curp = utf8_decode($data['curp'] ?? 'N/A');
$folio = utf8_decode($data['folio_identificacion']);
$nivel = utf8_decode($data['nivel'] ?? 'N/A');
$perfil = utf8_decode($data['perfil'] ?? 'N/A');
$nombre_institucion_completo = utf8_decode('Instituto Especializado en Computación y Administración "Gauss Jordan"');
    $direccion_sede = utf8_decode('Dvorak No.59 Col. Vallejo, Gustavo A. Madero, CDMX');
//$institucion = utf8_decode('IECA Gauss Jordan - Dvorak No.59 Col. Vallejo');
$fecha_emision = date('d/m/Y');


// --- 1. TÍTULO ---
$this->SetFont('Arial', 'B', 16);
$this->SetTextColor(self::COLOR_AZUL_OSCURO[0], self::COLOR_AZUL_OSCURO[1], self::COLOR_AZUL_OSCURO[2]);
$this->Cell(0, 10, utf8_decode('DICTAMEN GLOBAL DE RESULTADOS'), 0, 1, 'C');
$this->Ln(5);

$this->SetTextColor(0, 0, 0);
// --- 2. FECHA DE EMISIÓN ---
$this->SetFont('Arial', '', 10);
$this->SetX(120);
$this->Cell(80, 5, utf8_decode("Fecha de Emisión: {$fecha_emision}"), 0, 1, 'R');
$this->Ln(3);

// --- 3. DATOS DEL SOLICITANTE ---
$this->SetFont('Arial', 'B', 11);
$this->Cell(0, 7, utf8_decode('Datos del Sustentante:'), 0, 1, 'L');

// Fila 1: VALORES
$this->SetFont('Arial', '', 8);
$this->SetTextColor(0, 0, 0);
$this->Cell(90, 5, $nombre_completo, 'B', 0, 'L');
$this->Cell(45, 5, $curp, 'B', 0, 'L');
$this->Cell(45, 5, $folio, 'B', 1, 'L');

// Fila 1: ETIQUETAS
$this->SetFont('Arial', 'B', 8);
$this->Cell(90, 5, utf8_decode('Nombre(s) Primer Apellido Segundo Apellido'), 0, 0, 'L');
$this->Cell(45, 5, 'CURP', 0, 0, 'L');
$this->Cell(45, 5, utf8_decode('Folio de Identificación'), 0, 1, 'L');
$this->Ln(3);

// Fila 2: VALORES y ETIQUETAS (COMBINADO USANDO MultiCell)
$w_nivel = 25;
$w_perfil = 55;
$w_sede = 100;
$h_linea = 5; // Altura normal de una línea

// Textos de la Sede (se mantienen)
$nombre_institucion_completo = utf8_decode('Instituto Especializado en Computación y Administración "Gauss Jordan"');
$direccion_sede = utf8_decode('Dvorak No.59 Col. Vallejo, Gustavo A. Madero, CDMX');

// --- 1. Imprimir la Línea Superior (5mm de altura) ---
$y_start = $this->GetY();
$this->SetFont('Arial', '', 8);

// A. Nivel (Celda vacía de 5mm, sin borde)
$this->Cell($w_nivel, $h_linea, '', 0, 0, 'L'); 

// B. Perfil (Celda vacía de 5mm, sin borde)
$this->Cell($w_perfil, $h_linea, '', 0, 0, 'L'); 

// C. Sede (Primera línea de texto, sin borde, SALTO DE LÍNEA)
$this->Cell($w_sede, $h_linea, $nombre_institucion_completo, 0, 1, 'C'); // 'C' para centrar

// --- 2. Imprimir la Línea Inferior (5mm de altura con valores y bordes) ---

// El cursor Y ya se movió 5mm abajo. El cursor X ya regresó al margen izquierdo.

// A. Nivel (Valor real, con borde inferior 'B', avanza en X)
$this->Cell($w_nivel, $h_linea, $nivel, 'B', 0, 'L'); // Alineación a la izquierda

// B. Perfil (Valor real, con borde inferior 'B', avanza en X)
$this->Cell($w_perfil, $h_linea, $perfil, 'B', 0, 'L'); // Alineación a la izquierda

// C. Sede (Segunda línea de texto, con borde inferior 'B', SALTO DE LÍNEA)
$this->Cell($w_sede, $h_linea, $direccion_sede, 'B', 1, 'C'); // 'C' para centrar

// --- 3. Fila 2: ETIQUETAS ---
// La posición Y ya está 10mm más abajo, lista para la siguiente línea.
$this->SetFont('Arial', 'B', 8);
$this->Cell($w_nivel, 5, 'Nivel', 0, 0, 'L');
$this->Cell($w_perfil, 5, 'Perfil', 0, 0, 'L');
$this->Cell($w_sede, 5, utf8_decode('Nombre de la Sede / Dirección de la Sede'), 0, 1, 'C');
$this->Ln(8);



// --- 4. ETAPAS DE LA EVALUACIÓN (Tabla 1) ---
$this->SetFillColor(self::COLOR_AZUL_OSCURO[0], self::COLOR_AZUL_OSCURO[1], self::COLOR_AZUL_OSCURO[2]);
$this->SetTextColor(255, 255, 255);
$this->SetFont('Arial', 'B', 8);

// ANCHOS DE COLUMNA
$w_aspecto = 65;
$w_etapa = 45;
$w_fecha = 35;
$w_puntaje = 35;

$this->Cell($w_aspecto, 7, utf8_decode('Aspectos / Áreas de Conocimiento'), 1, 0, 'C', true);
$this->Cell($w_etapa, 7, utf8_decode('Etapa de Evaluación'), 1, 0, 'C', true);
$this->Cell($w_fecha, 7, 'Fecha', 1, 0, 'C', true);
$this->Cell($w_puntaje, 7, 'Puntaje', 1, 1, 'C', true);

$this->SetTextColor(0, 0, 0); // Vuelve a color negro para los datos
$this->SetFont('Arial', '', 8);
$this->SetDrawColor(0, 0, 0);
$fecha_practica = $data['fecha_practica'] ?? 'N/A';
$tab = ''; // Identación (Espacios no rompibles para sangría)

// Resultados Teóricos
$this->Cell($w_aspecto, 7, utf8_decode('1. Conocimientos Teóricos'), 'LR', 0, 'L');
$this->Cell($w_etapa, 7, 'Primera etapa', 'R', 0, 'C');
$this->Cell($w_fecha, 7, $data['fecha_teorica'] ?? 'N/A', 'R', 0, 'C');
$this->Cell($w_puntaje, 7, $data['calificacion_teorica'], 'R', 1, 'C');

// --- FILA DE EVALUACIÓN PRÁCTICA (Encabezado del grupo) ---
//Quite B entre las '' para que no sean negrita
$this->SetFont('Arial', '', 8);
// Usamos 'LR' en el borde para que parezca una sola celda
$this->Cell($w_aspecto, 7, utf8_decode('2. Competencias Prácticas'), 'LR', 0, 'L');
$this->Cell($w_etapa, 7, 'Segunda etapa', 'R', 0, 'C'); // Opcional: Mantener la etapa
$this->Cell($w_fecha, 7, $fecha_practica, 'R', 0, 'C'); // Opcional: Mantener la fecha práctica
$this->Cell($w_puntaje, 7, $data['calificacion_practica'], 'R', 0, 'C');
$this->Cell($w_aspecto + $w_etapa + $w_fecha + $w_puntaje, 7, $data['calificacion_practica'], 'R', 1, 'C'); // Corrección: Celdas combinadas para la fila práctica. Se usa 'LR' para el borde izquierdo y 'R' para los demás.
/*
$this->SetFont('Arial', 'B', 10);
$this->Cell($w_aspecto, 7, utf8_decode('Competencias Prácticas'), 'LR', 0, 'L');
$this->Cell($w_etapa, 7, 'Segunda etapa', 'R', 0, 'C');
$this->Cell($w_fecha, 7, $fecha_practica, 'R', 0, 'C');
$this->Cell($w_puntaje, 7, $data['calificacion_practica'], 'R', 1, 'C');
$this->SetFont('Arial', '', 10); // Volver a normal
*/
// --- FILAS DE EVALUACIÓN PRÁCTICA (Desglose) ---

// 1. Trabajo Escrito
$this->Cell($w_aspecto, 7, utf8_decode($tab . '    2.1 Trabajo escrito'), 'LR', 0, 'L');
$this->Cell($w_etapa, 7, '', 'R', 0, 'C'); // Se vacía el texto para dar jerarquía
$this->Cell($w_fecha, 7, '', 'R', 0, 'C');
$this->Cell($w_puntaje, 7, $data['calificacion_trabajo_escrito'], 'R', 1, 'C');

// 2. Presentación
$this->Cell($w_aspecto, 7, utf8_decode($tab . '    2.2 Presentación'), 'LR', 0, 'L');
$this->Cell($w_etapa, 7, '', 'R', 0, 'C');
$this->Cell($w_fecha, 7, '', 'R', 0, 'C');
$this->Cell($w_puntaje, 7, $data['calificacion_presentacion'], 'R', 1, 'C');

// 3. Sinodales
$this->Cell($w_aspecto, 7, utf8_decode($tab . '    2.3 Replica ante sinodales'), 'LR', 0, 'L');
$this->Cell($w_etapa, 7, '', 'R', 0, 'C');
$this->Cell($w_fecha, 7, '', 'R', 0, 'C');
$this->Cell($w_puntaje, 7, $data['calificacion_sinodales'], 'R', 1, 'C');


// Línea de separación inferior
$this->Cell(180, 0, '', 'T', 1, 'C');
$this->Ln(0);

// Puntaje Total y Resultado Final (Global)
$this->SetFont('Arial', 'B', 8);
$this->SetFillColor(230, 230, 230);

// ANCHOS PARA LOS TOTALES
$total_margin = $w_aspecto + $w_etapa; // 110
$total_label_width = $w_fecha; // 35
$total_value_width = $w_puntaje; // 35

// Puntaje Total (Global)
$this->Cell($total_margin, 7, '', 0, 0, 'R', false);
$this->Cell($total_label_width, 7, 'Puntaje Total:', 1, 0, 'L', true);
$this->Cell($total_value_width, 7, $data['calificacion_global'], 1, 1, 'C', true);


//Calificación númerica global
$this->Cell($total_margin, 7, '', 0, 0, 'R', false);
$this->Cell($total_label_width, 7, utf8_decode('Calificación númerica:'), 1, 0, 'L', true);
$this->Cell($total_value_width, 7, $data['calificacion_numerica_global'], 1, 1, 'C', true);

// Resultado Global
$this->Cell($total_margin, 7, '', 0, 0, 'R', false);
$this->Cell($total_label_width, 7, utf8_decode('Resultado Global:'), 1, 0, 'L', true);
$this->Cell($total_value_width, 7, utf8_decode($data['resultado_global']), 1, 1, 'C', true);
$this->Ln(5);

// --- 5. TEXTO DE DICTAMEN ---
$this->SetFont('Arial', '', 8);

// Se usa un reemplazo simple para simular negritas en FPDF
$nombre_completo_txt = "{$data['nombres']} {$data['primer_apellido']} {$data['segundo_apellido']}";

if ($dictamen_final == "ACREDITADO") {
$texto_dictamen = "La Institución Evaluadora dictamina que el C. {$nombre_completo_txt}, con folio de identificación {$folio}, ha ACREDITADO la evaluación global de conocimientos y competencias con un resultado {$data['resultado_global']}. Por lo tanto, es acreedor a la certificación correspondiente al nivel educativo de {$nivel}. El resultado final fue: {$dictamen_final} en la fecha de " . ($data['fecha_global'] ?? $fecha_emision) . ".";
} else {
$texto_dictamen = "La Institución Evaluadora dictamina que el C. {$nombre_completo_txt}, con Folio de Identificación {$folio}, ha NO ACREDITADO la Evaluación Global de Conocimientos y Competencias. Por lo tanto, no es acreedor a la certificación correspondiente. El resultado final fue: {$dictamen_final} en la fecha de " . ($data['fecha_global'] ?? $fecha_emision) . ".";
}

$this->MultiCell(0, 5, utf8_decode($texto_dictamen), 0, 'J');
$this->Ln(15);

// --- 6. FIRMAS ---/*$this->SetFont('Arial', '', 10);
/*$this->Cell(0, 5, utf8_decode('ATENTAMENTE'), 0, 1, 'C');
$this->Ln(15);
$this->Cell(0, 5, '__________________________________', 0, 1, 'C');
$this->Cell(0, 5, utf8_decode('Nombre y Cargo del Responsable de la Evaluación'), 0, 1, 'C');*
*/
}


// ====================================================================
// Hoja 2: Detalle y QR (Tabla 2 con desglose práctico)
// ====================================================================
function DrawHojaDetalle($data, $dictamen_final, $timbrado_data) {
global $qr_file_path;

$this->AddPage();
$this->SetAutoPageBreak(true, 25);

// --- Pesos asumidos para el desglose práctico (ajustar si se conocen los valores reales)
$max_escrito = 100;
$max_presentacion = 90;
$max_sinodales = 30;
// ---

// --- 1. TÍTULO ---
$this->SetFont('Arial', 'B', 16);
$this->SetTextColor(self::COLOR_AZUL_OSCURO[0], self::COLOR_AZUL_OSCURO[1], self::COLOR_AZUL_OSCURO[2]);
$this->Cell(0, 10, utf8_decode('DETALLE DE EVALUACIÓN Y COMPETENCIAS'), 0, 1, 'C');
$this->Ln(5);

// --- 2. DATOS DEL SOLICITANTE (Resumido) ---
$this->SetFont('Arial', 'B', 11);
$this->SetTextColor(0, 0, 0); // Volvemos a color negro
$this->Cell(0, 7, utf8_decode('Información del Sustentante:'), 0, 1, 'L');

$nombre_completo = utf8_decode("{$data['nombres']} {$data['primer_apellido']} {$data['segundo_apellido']}");
$folio = utf8_decode($data['folio_identificacion']);

$this->SetFont('Arial', '', 8);
$this->Cell(135, 5, $nombre_completo, 'B', 0, 'L');
$this->Cell(45, 5, $folio, 'B', 1, 'L');

$this->SetFont('Arial', 'B', 8);
$this->Cell(135, 5, utf8_decode('Nombre Completo'), 0, 0, 'L');
$this->Cell(45, 5, utf8_decode('Folio de Identificación'), 0, 1, 'L');
$this->Ln(5);

// --- 3. TABLA DE RESULTADOS DETALLADOS (Tabla 2) ---
$this->SetFont('Arial', 'B',8);
$this->Cell(0, 7, utf8_decode('Resultados por Área de Evaluación:'), 0, 1, 'L');
$this->Ln(1);

// Cabecera de la tabla (Fondo Azul Oscuro, Letras Blancas)
$this->SetFillColor(self::COLOR_AZUL_OSCURO[0], self::COLOR_AZUL_OSCURO[1], self::COLOR_AZUL_OSCURO[2]);
$this->SetTextColor(255, 255, 255);
$this->SetFont('Arial', 'B', 10);

// ANCHOS DE COLUMNA
$w_area = 55;
$w_min = 30;
$w_max = 30;
$w_calif = 30;
$w_res = 35;

$this->Cell($w_area, 7, utf8_decode('Área de Evaluación'), 1, 0, 'C', true);
$this->Cell($w_min, 7, utf8_decode('Puntaje Mín.'), 1, 0, 'C', true);
$this->Cell($w_max, 7, utf8_decode('Puntaje Máx.'), 1, 0, 'C', true);
$this->Cell($w_calif, 7, utf8_decode('Calificación'), 1, 0, 'C', true);
$this->Cell($w_res, 7, utf8_decode('Resultado'), 1, 1, 'C', true);

// Filas de Datos (Letras Negras)
$this->SetTextColor(0, 0, 0);
$this->SetFont('Arial', '', 8);
$this->SetDrawColor(0, 0, 0); // Borde negro
$tab = ''; // Identación (Espacios no rompibles para sangría)

// --- FILA DE CONOCIMIENTOS TEÓRICOS ---
$score_min_teorica = 0;
$score_max_teorica = 200;

$this->SetFillColor(self::COLOR_GRIS_CLARO[0], self::COLOR_GRIS_CLARO[1], self::COLOR_GRIS_CLARO[2]);
$this->Cell($w_area, 7, utf8_decode('1. Conocimientos Teóricos'), 'LR', 0, 'L', true);
$this->Cell($w_min, 7, $score_min_teorica, 'R', 0, 'C', true);
$this->Cell($w_max, 7, $score_max_teorica, 'R', 0, 'C', true);
$this->Cell($w_calif, 7, $data['calificacion_teorica'], 'R', 0, 'C', true);
$this->Cell($w_res, 7, utf8_decode($data['resultado_teorica']), 'R', 1, 'C', true);


// --- FILA DE COMPETENCIAS PRÁCTICAS (TOTAL/ENCABEZADO) ---
$score_min_practica = 110;
$score_max_practica = 220;

$this->SetFillColor(255, 255, 255); // Fondo blanco
$this->SetFont('Arial', '', 8); // Negritas para el total práctico
$this->Cell($w_area, 7, utf8_decode('2. Competencias Prácticas'), 'LR', 0, 'L', true);
$this->Cell($w_min, 7, $score_min_practica, 'R', 0, 'C', true);
$this->Cell($w_max, 7, $score_max_practica, 'R', 0, 'C', true);
$this->Cell($w_calif, 7, $data['calificacion_practica'], 'R', 0, 'C', true);
$this->Cell($w_res, 7, utf8_decode($data['resultado_practica']), 'R', 1, 'C', true);
$this->SetFont('Arial', '', 8); // Volver a normal

// --- FILAS DE DESGLOSE PRÁCTICO ---
$this->SetFillColor(self::COLOR_GRIS_CLARO[0], self::COLOR_GRIS_CLARO[1], self::COLOR_GRIS_CLARO[2]);



// 1. Trabajo Escrito
// Quitamos el borde izquierdo ('L') para dar continuidad con la fila de arriba.
$this->Cell($w_area, 7, utf8_decode($tab . '    2.1 Trabajo Escrito'), 'LR', 0, 'L', true);
$this->Cell($w_min, 7, '50', 'R', 0, 'C', true);
$this->Cell($w_max, 7, $max_escrito . '', 'R', 0, 'C', true); // Máximo asumido con *
$this->Cell($w_calif, 7, $data['calificacion_trabajo_escrito'], 'R', 0, 'C', true);
$this->Cell($w_res, 7, utf8_decode('---'), 'R', 1, 'C', true); // No tiene resultado individual

// 2. Presentación
$this->Cell($w_area, 7, utf8_decode($tab . '    2.2 Presentación'), 'LR', 0, 'L', true);
$this->Cell($w_min, 7, '45', 'R', 0, 'C', true);
$this->Cell($w_max, 7, $max_presentacion . '', 'R', 0, 'C', true);
$this->Cell($w_calif, 7, $data['calificacion_presentacion'], 'R', 0, 'C', true);
$this->Cell($w_res, 7, utf8_decode('---'), 'R', 1, 'C', true);

// 3. Sinodales
$this->Cell($w_area, 7, utf8_decode($tab . '    2.3 Replica ante sinodales'), 'LR', 0, 'L', true);
$this->Cell($w_min, 7, '15', 'R', 0, 'C', true);
$this->Cell($w_max, 7, $max_sinodales . '', 'LR', 0, 'C', true);
$this->Cell($w_calif, 7, $data['calificacion_sinodales'], 'R', 0, 'C', true);
$this->Cell($w_res, 7, utf8_decode('---'), 'R', 1, 'C', true);

// Línea inferior de la tabla
$this->SetFillColor(255, 255, 255); // Fondo blanco
$this->Cell(180, 0, '', 'T', 1, 'C');
$this->Ln(1);


$this->Ln(5);


// ====================================================================
// --- 4. BLOQUE DE RESULTADO GLOBAL DESTACADO ---
// ====================================================================
$this->SetFont('Arial', 'B', 10);

$total_width = $w_area + $w_min + $w_max + $w_calif + $w_res; // 180mm
$label_width = $total_width - 50;
$result_width = 50;

// Texto RESULTADO GLOBAL DE EVALUACIÓN
$this->Cell($label_width, 7, utf8_decode('RESULTADO GLOBAL DE EVALUACIÓN:'), 0, 0, 'R');

// Celda del Resultado
$this->SetFont('Arial', 'B', 10);

// Color de texto dinámico
if ($dictamen_final == "ACREDITADO") {
$text_color = [34, 139, 34]; // Verde
} else {
$text_color = [self::COLOR_ROJO[0], self::COLOR_ROJO[1], self::COLOR_ROJO[2]]; // Rojo
}

$this->SetTextColor($text_color[0], $text_color[1], $text_color[2]);
$this->Cell($result_width, 7, utf8_decode(strtoupper($data['resultado_global'])), 0, 1, 'C', false);

// Volvemos a la configuración de texto negro por defecto para el resto
$this->SetTextColor(0, 0, 0);
$this->Ln(10);


// ====================================================================
// --- 5. BLOQUE DE TIMBRADO Y SELLOS DIGITALES (FIN DE SECCIÓN REMOVIDA) ---
// ====================================================================

// ====================================================================
// --- 6. CÓDIGO QR Y TEXTO LEGAL (POSICIONAMIENTO HACIA EL PIE DE PÁGINA) ---
// ====================================================================

// 6a. Generar la data y el archivo QR
$base_url = "www.gaussjordan.edu.mx/acuerdo286/consulta_de_resultado";
$verification_link = $base_url . "?folio=" . urlencode($data['folio_identificacion']);
$qr_data = $verification_link;
// Usamos el folio original ($data['folio_identificacion']) ya que generate_qr_local lo sanitiza internamente.
$qr_file_path = generate_qr_local($qr_data, $data['folio_identificacion']);

// Definiciones de posicionamiento
$qr_size = 35;
$qr_x = 15;
$target_y = 190; // Posición Y fija (en mm) para el inicio del bloque QR, justo antes del Footer.

$current_y = $this->GetY();

// ******* LÓGICA DE POSICIONAMIENTO AÑADIDA *******
// Forzar la posición Y si el contenido actual termina antes de la posición deseada.
if ($current_y < $target_y) {
$this->SetY($target_y);
}
// ******* FIN LÓGICA DE POSICIONAMIENTO *******

$current_y = $this->GetY(); // Re-obtener la Y después del ajuste.

// 6b. Dibujar QR
$this->SetY($current_y);
$this->SetX($qr_x);

if (!empty($qr_file_path)) {
$this->Image($qr_file_path, $qr_x, $current_y, $qr_size, $qr_size, 'PNG');
} else {
// Mensaje de error si la generación del QR falló
$this->SetFont('Arial', 'B', 8);
$this->SetTextColor(255, 0, 0);
$this->Text($qr_x, $current_y + $qr_size / 2, utf8_decode('ERROR: QR no generado.'));
$this->SetTextColor(0, 0, 0); // Restaurar color
}

// 6c. Texto de Etiqueta del QR
$this->SetY($current_y + $qr_size + 1);
$this->SetX($qr_x);
$this->SetFont('Arial', 'B', 6);
$this->Cell(0, 4, utf8_decode('CÓDIGO DE VERIFICACIÓN'), 0, 1, 'L');

// 6d. Texto de Aviso Legal (A la derecha del bloque de QR)
$this->SetY($current_y);
$this->SetX(55); // Comienza a la derecha del QR
$this->SetFont('Arial', '', 8);
$texto_legal = "La integridad y autoría del presente dictamen se podrán comprobar por medio del código QR o en: http://www.gaussjordan.edu.mx/acuerdo286/consulta_de_resultado";
$this->MultiCell(140, 3.5, utf8_decode($texto_legal), 0, 'J');
}
}

// Inicializar y dibujar el PDF
$pdf = new PDF('P', 'mm', 'Letter'); // Tamaño Carta
$pdf->SetMargins(15, 15, 15);
$pdf->AliasNbPages();

// Dibuja la Hoja 1: Dictamen Global
$pdf->DrawDictamen($data, $dictamen_final);

// Dibuja la Hoja 2: Detalle y QR (Pasamos los datos simulados de timbrado)
$pdf->DrawHojaDetalle($data, $dictamen_final, $timbrado_data);


// ====================================================================
// PASO 4: SALIDA Y LIMPIEZA
// ====================================================================

// La acción 'generar' procede a guardar el archivo.
if ($accion === 'generar') {

// 1. Crear la estructura de directorios si no existe (recursivamente)
if (!is_dir($specific_save_dir)) {
// Intentamos crear los directorios con permisos 0777 (adaptar según la seguridad del servidor)
if (!mkdir($specific_save_dir, 0777, true)) {
error_log("ERROR: No se pudo crear el directorio para guardar el dictamen: " . $specific_save_dir);
// Mostrar error y detener la ejecución si no se puede guardar
die("Error: No se pudo crear la ruta de almacenamiento de archivos. Por favor, contacte a soporte.");
}
}

// 2. Salida del PDF: Guardar en el archivo (F)
// NOTA: 'F' es forzar guardado en archivo, a diferencia de 'I' (Inline) que muestra.
$pdf->Output('F', $ruta_archivo_guardado);

// ====================================================================
// NUEVO: 3. Actualizar el estado del dictamen en la base de datos
// ====================================================================
global $link;
if (isset($link) && $link) {
// Asumiendo que el campo estado_dictamen está en la tabla alumnos286
$update_sql = "UPDATE resultados_evaluacion SET estado_dictamen = 'GENERADO' WHERE folio_identificacion = ?";

if ($update_stmt = mysqli_prepare($link, $update_sql)) {
// Se usa el folio original ($folio_identificacion) para actualizar la BD
mysqli_stmt_bind_param($update_stmt, "s", $folio_identificacion);
if (mysqli_stmt_execute($update_stmt)) {
// Registro de éxito
error_log("DEBUG: Estado de dictamen actualizado a 'GENERADO' para folio: {$folio_identificacion}");
} else {
error_log("ERROR al actualizar estado_dictamen: " . mysqli_stmt_error($update_stmt));
}
mysqli_stmt_close($update_stmt);
} else {
error_log("ERROR al preparar la consulta UPDATE: " . mysqli_error($link));
}
} else {
error_log("ADVERTENCIA: La conexión a la base de datos (\$link) no está disponible para actualizar el estado del dictamen.");
}
// ====================================================================

// ** INICIO DE MODIFICACIÓN **

// 4. ELIMINAR EL ARCHIVO QR TEMPORAL
if (!empty($qr_file_path) && file_exists($qr_file_path)) {
    @unlink($qr_file_path);
}

// 5. Cierre final de la conexión a la base de datos
if (isset($link) && is_object($link)) {
    mysqli_close($link);
}

// 6. Redirigir al usuario a la página de dictamen.php
// Se incluye un parámetro 'status' y el folio ORIGINAL para que la página de destino pueda
// mostrar un mensaje de éxito contextualizado.
$redirect_url = "dictamen.php?status=generado&folio=" . urlencode($folio_identificacion);
header("Location: " . $redirect_url);
exit; // Es crucial detener la ejecución después de la redirección
// ** FIN DE MODIFICACIÓN **

// El antiguo 'echo' ha sido reemplazado por la redirección y el exit
/*
$relative_display_path = '../../../documentos_sustentantes/dictamenes_sin_firmar/' . $folio_sanitizado . '/' . $nombre_archivo_base;
echo "El dictamen ha sido generado y guardado exitosamente en la ruta: <br><strong>" . htmlspecialchars($relative_display_path) . "</strong>";
*/
}
// Las siguientes líneas eran el cierre y limpieza finales,
// pero se movieron dentro del bloque 'generar' para asegurar su ejecución antes del 'exit'.
/*
// ELIMINAR EL ARCHIVO QR TEMPORAL (Se ejecuta siempre, ya sea que se haya generado o no el PDF)
if (!empty($qr_file_path) && file_exists($qr_file_path)) {
@unlink($qr_file_path);
}

// Cierre final de la conexión a la base de datos
global $link;
if (isset($link) && is_object($link)) {
mysqli_close($link);
}
*/
?>
<?php
date_default_timezone_set('America/Mexico_City');
// 1. CONFIGURACIÓN E INCLUSIONES
use setasign\Fpdi\Fpdi;

if (session_status() == PHP_SESSION_NONE) {
session_start();
}

// Incluye configuración de la base de datos
require_once '../../includes/config.php';

// USANDO EL AUTOLOAD DE COMPOSER
require_once '../../vendor/autoload.php';

// Asegura que solo los roles autorizados puedan acceder
$allowed_roles = ['administrador', 'acuerdo286'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
header("Location: /acuerdo286/dashboards/");
exit;
}

// =========================================================================
// --- CONFIGURACIÓN DE RUTAS ---
// La ruta base se define para ser robusta.
// Asumo que estamos en /acuerdo286/procesar_firma_dictamen.php
// La ruta de la carpeta raíz de la aplicación es 3 niveles arriba: ../../../
// =========================================================================

// Subir 3 niveles desde el script actual para llegar a la raíz (e.g., /htdocs/academia)
$base_dir = dirname(dirname(dirname(__DIR__)));$documentos_sustentantes_dir = $base_dir . DIRECTORY_SEPARATOR . 'documentos_sustentantes' . DIRECTORY_SEPARATOR;

// Directorios específicos para PDFs generados y PDFs firmados
$pdf_generados_base = $documentos_sustentantes_dir . 'dictamenes_sin_firmar' . DIRECTORY_SEPARATOR;
$pdf_firmados_base = $documentos_sustentantes_dir . 'dictamenes_firmados' . DIRECTORY_SEPARATOR;


// Variables de estado (Se mantienen para la vista GET)
$status_message = '';
$status_type = '';
$folio_identificacion = $_REQUEST['folio'] ?? null;

// Validación inicial del folio
if (empty($folio_identificacion)) {
$status_message = "ERROR: No se especificó un folio de identificación para firmar.";
$status_type = 'alert-danger';
$folio_identificacion = null;
}


// --- CLASE EXTENDIDA PARA MANEJAR LA FIRMA (USANDO FPDI) ---
/**
* Clase para importar un PDF existente y estampar la firma digital
*/
class PDF_Signer extends setasign\Fpdi\Fpdi
{
private $signature_data = [];

public function setSignatureData($data) {
$this->signature_data = $data;
}

/**
 * Escribe el bloque de datos de la firma en la posición X, Y actual.
 * El posicionamiento SetY/SetX debe hacerse antes de llamar a este método.
 */
public function WriteSignatureBlock() {
// Obtenemos los datos de la firma
$representante_legal = $this->signature_data['representante_legal'] ?? 'N/A';
$no_certificado = $this->signature_data['no_certificado'] ?? 'N/A';
$sello_digital = $this->signature_data['sello_digital'] ?? 'N/A';
$fecha_timbrado = $this->signature_data['fecha_timbrado'] ?? 'N/A';

// Ancho de la celda de firma (asumiendo un margen de 15mm, 180mm de ancho total)
$block_width = 180;
$start_x = $this->GetX();

// Bloque de datos de firma
$this->SetFont('Arial', 'B', 8);
$this->Cell($block_width, 4, utf8_decode('FIRMA ELECTRÓNICA AVANZADA (E.FIRMA)'), 0, 1, 'L');
$this->SetLineWidth(0.2);
$this->Line($start_x, $this->GetY(), $start_x + $block_width, $this->GetY()); // Línea separadora
$this->Ln(1);

// Representante Legal
$this->SetFont('Arial', '', 7);
$this->MultiCell($block_width, 3, utf8_decode('Control escolar: ' . $representante_legal), 0, 'L');

// Número de Certificado
$this->MultiCell($block_width, 3, utf8_decode('No. de Certificado (Serial): ' . $no_certificado), 0, 'L');

// Sello Digital (se muestra en varias líneas por ser muy largo)
// Usamos una fuente más pequeña para el sello.
$this->SetFont('Arial', '', 6);
$this->MultiCell($block_width, 2.5, utf8_decode('Sello digital: ' . $sello_digital), 0, 'L');
$this->SetFont('Arial', '', 7); // Volver al tamaño de fuente normal
// Fecha y Hora de Timbrado
$this->MultiCell($block_width, 3, utf8_decode('Fecha y tora del timbrado: ' . $fecha_timbrado), 0, 'L');
$this->Ln(3); // Espacio después del bloque de firma
}
}
// --- FIN CLASE EXTENDIDA ---


// =========================================================================
// --- LÓGICA DE PROCESAMIENTO (POST) ---
// Si hay un POST, procesamos, redirigimos y salimos.
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $folio_identificacion) {

// ----------------------------------------------------------------------------------
// --- MODIFICACIÓN CLAVE: SANITIZAR EL FOLIO PARA RUTA DE ARCHIVOS ---
// Reemplazar el carácter '/' por '_' para evitar errores de ruta/archivo en el sistema operativo
$folio_sanitizado = str_replace('/', '_', $folio_identificacion);
// ----------------------------------------------------------------------------------

$clave_privada = $_POST['clave_privada'] ?? '';
$cer_file = $_FILES['cer_file'] ?? null;
$key_file = $_FILES['key_file'] ?? null;
// La URL de redirección debe seguir usando el folio original para que dictamen.php lo pueda buscar
$redirect_url = "dictamen.php?folio=" . urlencode($folio_identificacion) . "&"; 

// Se valida que la contraseña no esté vacía.
if (!$cer_file || $cer_file['error'] !== UPLOAD_ERR_OK || !$key_file || $key_file['error'] !== UPLOAD_ERR_OK) {
$status_message = "ERROR: Todos los campos (archivos .cer, .key y contraseña) son obligatorios.";
$status_type = 'alert-danger';
} else {

// --- 1. DEFINIR RUTAS DE ARCHIVOS (USANDO EL FOLIO SANITIZADO) ---
$cer_path = $cer_file['tmp_name'];
$key_path = $key_file['tmp_name'];

// Ruta del directorio específico del folio (USANDO $folio_sanitizado)
$folio_pdf_dir = $pdf_generados_base . $folio_sanitizado . DIRECTORY_SEPARATOR;
// Nombre de archivo original y final basados en la imagen proporcionada (dictamen_de_resultado_{folio}_sin_firma.pdf)
$original_pdf_name = 'dictamen_de_resultado_' . $folio_sanitizado . '_sin_firma.pdf';
$signed_pdf_name = 'dictamen_de_resultado_' . $folio_sanitizado . '_firmado.pdf';

$original_pdf_path = $folio_pdf_dir . $original_pdf_name;

// Ruta y directorios para el PDF firmado (USANDO $folio_sanitizado)
$signed_folio_dir = $pdf_firmados_base . $folio_sanitizado . DIRECTORY_SEPARATOR;
$signed_pdf_path = $signed_folio_dir . $signed_pdf_name;


// --- 1.1. COMPROBAR EXISTENCIA DEL ORIGINAL Y CREAR DIRECTORIO FIRMADO ---
if (!file_exists($original_pdf_path)) {
$status_message = "ERROR: El dictamen pre-generado para el folio {$folio_identificacion} no fue encontrado en la ruta esperada. Asegúrate de haber presionado 'Emitir Dictamen' primero.";
$status_type = 'alert-danger';
goto end_process;
}

// Crear el directorio para el PDF firmado si no existe
if (!is_dir($signed_folio_dir)) {
if (!mkdir($signed_folio_dir, 0777, true)) {
$status_message = "ERROR: No se pudo crear el directorio de destino para el dictamen firmado: " . $signed_folio_dir;
$status_type = 'alert-danger';
goto end_process;
}
}

$signature_data = [
'representante_legal' => 'N/A',
'no_certificado' => 'N/A',
'sello_digital' => '',
'fecha_timbrado' => date('Y-m-d H:i:s'),
];

// --- PASO 2: OBTENER DATOS DEL CERTIFICADO (.cer) ---
if (!extension_loaded('openssl')) {
$status_message = "ERROR: La extensión OpenSSL de PHP no está habilitada. Es indispensable para el proceso de e.firma.";
$status_type = 'alert-danger';
goto end_process;
}

try {
$cert_content = file_get_contents($cer_path);
// ATENCIÓN: openssl_x509_parse requiere que el contenido del certificado esté en formato PEM
// Si el usuario sube un CER en formato DER, esto fallará. Asumimos que el usuario lo sube en PEM.
$cert_info = openssl_x509_parse($cert_content);
if ($cert_info === false) {
// Si la función falla, intentamos obtener el error específico de OpenSSL
$open_ssl_error = openssl_error_string();
if ($open_ssl_error) {
throw new Exception("Error al leer o parsear el certificado .cer. Revise el formato del archivo. Detalle: " . $open_ssl_error);
}
throw new Exception("Error al leer o parsear el certificado .cer. Revise el formato del archivo.");
}

$signature_data['no_certificado'] = $cert_info['serialNumber'] ?? 'SERIAL_NO_ENCONTRADO';

$representante = $cert_info['subject']['CN'] ?? $cert_info['subject']['O'] ?? 'Representante Desconocido';
$signature_data['representante_legal'] = $representante;

} catch (Exception $e) {
error_log("Error al parsear el CER: " . $e->getMessage());
$status_message = "ERROR al procesar el archivo .cer: " . $e->getMessage();
$status_type = 'alert-danger';
goto end_process;
}

// --- PASO 3: GENERAR EL HASH DEL PDF A FIRMAR ---
$pdf_hash = hash_file('sha256', $original_pdf_path);
$hash_binario = hex2bin($pdf_hash);

// --- PASO 4: CIFRAR EL HASH CON LA LLAVE PRIVADA (.key) (Generación del Sello Digital) ---
$private_key_content = file_get_contents($key_path);

// openssl_pkey_get_private intentará descifrar la clave con la contraseña
$private_key_resource = openssl_pkey_get_private($private_key_content, $clave_privada);
if ($private_key_resource === false) {
// Obtener el error específico de OpenSSL (incluirá el código como 'error:1E08010C:...')
$open_ssl_error = openssl_error_string();
// Limpiamos el error para no dejar rastros del intento en el buffer de OpenSSL
while ($msg = openssl_error_string()) {}
$status_message = "ERROR: La llave privada (.key) o la contraseña son incorrectas. ";
if ($open_ssl_error) {
// Añadimos el mensaje de error de OpenSSL, que es el que contiene el detalle de cifrado incompatible.
$status_message .= "Detalle: " . $open_ssl_error;
}
$status_type = 'alert-danger';
goto end_process;
}

if (openssl_sign($hash_binario, $sello_binario, $private_key_resource, OPENSSL_ALGO_SHA256)) {
$sello_digital = base64_encode($sello_binario);
$signature_data['sello_digital'] = $sello_digital;
} else {
$status_message = "ERROR: Falló el proceso de generación del sello digital (firma). " . openssl_error_string();
$status_type = 'alert-danger';
goto end_process;
}
openssl_free_key($private_key_resource);


// --- PASO 5: ESTAMPAR LOS DATOS DE FIRMA EN EL PDF ---
try {
$pdf = new PDF_Signer();
$pdf->setSignatureData($signature_data);

$pageCount = $pdf->setSourceFile($original_pdf_path);

// Bucle para importar todas las páginas del PDF original.
for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
$templateId = $pdf->importPage($pageNo);
$pdf->AddPage();
$pdf->useTemplate($templateId);

// ** CÓDIGO CLAVE MODIFICADO **
// Aplicar la firma solo en la página 2.
if ($pageNo === 2) {
    // Posicionamiento de la firma: Ajustamos a la mitad de la segunda hoja (100mm desde arriba).
    $pdf->SetY(135); 
    $pdf->SetX(20); // Mismo margen izquierdo que la versión anterior.
    
    // Llama al método para estampar el bloque de firma en la posición actual (WriteSignatureBlock).
    $pdf->WriteSignatureBlock(); 
}
// ** FIN CÓDIGO CLAVE MODIFICADO **
}

// Se elimina la llamada a StampSignatureBlock() que estaba fuera del bucle, 
// ya que ahora la firma se aplica dentro del bucle en la página 2.

$pdf->Output('F', $signed_pdf_path);


// --- PASO 6: ACTUALIZAR EL ESTADO EN LA BASE DE DATOS ---
global $link;

$update_sql = "
UPDATE resultados_evaluacion
SET estado_dictamen = 'FIRMADO',
sello_digital = ?,
no_certificado = ?,
representante_legal = ?,
fecha_firma = NOW()
WHERE folio_identificacion = ?
";

if ($stmt = mysqli_prepare($link, $update_sql)) {
mysqli_stmt_bind_param($stmt, "ssss",
$signature_data['sello_digital'],
$signature_data['no_certificado'],
$signature_data['representante_legal'],
$folio_identificacion
);

if (mysqli_stmt_execute($stmt)) {
$status_message = "¡Firma Exitosa! El Dictamen con folio <{$folio_identificacion}> ha sido firmado digitalmente y guardado en: " . str_replace($base_dir . DIRECTORY_SEPARATOR, '', $signed_pdf_path);
$status_type = 'alert-success';
} else {
$status_message = "ERROR: El Dictamen se firmó en PDF, pero falló la actualización en la BD. " . mysqli_error($link);
$status_type = 'alert-danger';
}
mysqli_stmt_close($stmt);
} else {
$status_message = "ERROR: Falló la preparación de la consulta de actualización. " . mysqli_error($link);
$status_type = 'alert-danger';
}

} catch (Exception $e) {
$status_message = "ERROR al estampar la firma en el PDF: " . $e->getMessage();
$status_type = 'alert-danger';
error_log("Error FPDI/FPDF: " . $e->getMessage());
}

end_process:
// Redirigir para evitar reenvío del formulario (POST-Redirect-GET)
$redirect_url .= "status=" . urlencode(str_replace('alert-', '', $status_type)) . "&message=" . urlencode($status_message);
header("Location: {$redirect_url}");
exit; // Detener el script aquí para evitar la salida HTML
} // Cierra el 'else' de la validación de archivos
// Cierra el bloque principal IF para la solicitud POST
}
// =========================================================================
// --- VISTA (GET REQUEST) - Incluida si NO es un POST exitoso que ya redirigió ---
// =========================================================================

// Incluye el header (genera la salida HTML)
include_once '../../includes/_header.php';

// Ahora solo mostramos la vista si el procesamiento POST NO se ejecutó.
?>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-lg-8 col-md-10">
<h2 class="mb-4 text-center">Firma Digital del Dictamen</h2>
<p class="text-center text-muted">A continuación, firme el Dictamen con folio: <strong><?php echo htmlspecialchars($folio_identificacion); ?></strong></p>

<?php
// Manejo de mensajes en la vista GET (vienen por URL)
$get_status = $_GET['status'] ?? '';
$get_message = $_GET['message'] ?? '';

if ($get_message) {
$display_status_type = 'alert-' . ($get_status === 'success' ? 'success' : 'danger');
?>
<div class="alert <?php echo $display_status_type; ?> text-center shadow-lg" role="alert">
<p class="mb-0 fs-5"><?php echo htmlspecialchars($get_message); ?></p>
</div>
<?php
}
// Limpia los mensajes de la URL para que no aparezcan en futuras recargas si el usuario navega a otra parte.
unset($_GET['status'], $_GET['message']);
?>

<?php if ($folio_identificacion && $get_status !== 'danger'): ?>
<div class="card shadow-lg border-primary">
<div class="card-header bg-primary text-white">
<h5 class="mb-0">Carga de Archivos E.Firma</h5>
</div>
<div class="card-body">
<p class="card-text text-muted">
Por favor, asegúrate de que el dictamen ya haya sido **generado** (estado "GENERADO") antes de intentar firmarlo.
</p>
<form action="procesar_firma_dictamen.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="folio" value="<?php echo htmlspecialchars($folio_identificacion); ?>">

<div class="mb-4">
<label for="cer_file" class="form-label fw-bold">Archivo .CER (Certificado Público):</label>
<input class="form-control" type="file" id="cer_file" name="cer_file" accept=".cer" required>
</div>

<div class="mb-4">
<label for="key_file" class="form-label fw-bold">Archivo .KEY (Llave Privada):</label>
<input class="form-control" type="file" id="key_file" name="key_file" accept=".key" required>
</div>

<div class="mb-4">
<label for="clave_privada" class="form-label fw-bold">Contraseña de la Clave Privada:</label>
<input type="password" class="form-control" id="clave_privada" name="clave_privada" required>
<div class="form-text">Contraseña de tu archivo .key.</div>
</div>

<hr>
<div class="d-grid">
<button type="submit" class="btn btn-success btn-lg">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-file-earmark-lock-fill me-2" viewBox="0 0 16 16"><path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707L9.293 0zM10 5.5v1h1a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H9.5v1h-3v-1H5a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1h1.5v-1h3zm0-1H9.5v1h1a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H9.5v1h-3v-1H5a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1h1.5v-1h3z"/></svg>
Firmar Dictamen Digitalmente
</button>
</div>
</form>
</div>
</div>
<?php endif; ?>

<div class="text-center mt-3">
<a href="dictamen.php" class="btn btn-outline-secondary">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/></svg>
Volver al Listado
</a>
</div>
</div>
</div>
</div>

<?php
include_once '../../includes/_footer.php';
// Cerramos la conexión si sigue abierta
global $link;
if (isset($link) && is_object($link)) {
mysqli_close($link);
}
?>
<?php
// /acuerdo286/includes/mail_config.php

// Ruta al autoloader de Composer (Ajusta la ruta si tu carpeta 'includes' está en otro nivel)
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Función para enviar correos usando PHPMailer con configuración SMTP de Gmail.
 * @param string $destinatario_email Correo del destinatario.
 * @param string $asunto Asunto del correo.
 * @param string $cuerpo_html Contenido del correo en formato HTML.
 * @return bool True si el correo se envía con éxito, false en caso contrario.
 */
function enviarCorreoRecuperacion($destinatario_email, $asunto, $cuerpo_html) {
    
    $mail = new PHPMailer(true);

    try {
        // Configuraciones del Servidor
        //$mail->SMTPDebug = 2; 
        //$mail->Debugoutput = 'html';
        $mail->isSMTP();
	$mail->Host       = 'svgil72.cloud-mx-ns.net';

        //$mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        // Credenciales de Autenticación de Gmail (App Password)
        $mail->Username   = 'sistema@gaussjordan.edu.mx';          
        $mail->Password   = 'System/*2025';
        
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port       = 587; 

        // Remitentes y Destinatarios
        $mail->setFrom('sistema@gaussjordan.edu.mx', 'SISET Recuperación de contraseña'); // Usar el mismo correo para el remitente
        $mail->addAddress($destinatario_email);

        // Contenido del Correo
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpo_html;
        $mail->AltBody = strip_tags($cuerpo_html);
        $mail->CharSet = 'UTF-8';

        $mail->send();
        return true;

    } catch (Exception $e) {
        // *** 2. MOSTRAR EL ERROR DE PHPMailer ***
        // Esto mostrará el error específico y el log de la comunicación SMTP.
        echo "<h3>❌ Error de envío de correo, por favor comunicarse con soporte técnico</h3>";
        //echo "<p>El mensaje no pudo ser enviado. Mailer Error: <strong>{$mail->ErrorInfo}</strong></p>";
        echo "<h4>Log de Debugging:</h4>";
        // La salida del debug ya fue manejada por $mail->Debugoutput = 'html';
        return false;
    }
}
?>
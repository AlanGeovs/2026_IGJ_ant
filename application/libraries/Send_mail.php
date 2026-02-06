<?php defined('BASEPATH') OR exit('No direct script access allowed');

// Cargamos PHPMailer (Asegúrate de que la ruta a vendor sea la correcta)
require_once APPPATH . 'libraries/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Send_mail {

    public function __send_mail_contact($data) {
        $mail = new PHPMailer(true);
        try {
            //--- CONFIGURACIÓN DEL SERVIDOR SMTP ---//
            $mail->isSMTP();
            $mail->Host       = 'svgil72.cloud-mx-ns.net';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'no-reply@gaussjordan.edu.mx';
            $mail->Password   = '-8ngcYufKYF#K#ZI';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            //--- REMITENTE Y DESTINATARIO ---//
            $mail->setFrom('no-reply@gaussjordan.edu.mx', 'Web Gauss Jordan');
            $mail->addAddress('contacto@gaussjordan.edu.mx'); 

            //--- CUERPO DEL CORREO (AQUÍ ESTÁ EL CAMBIO) ---//
            $mail->isHTML(true);
            $mail->Subject = 'Nuevo Registro Website: ' . $data['ma_nombre'];

            // Creamos un diseño HTML para que lleguen TODOS los campos
            $mensaje_html = "
            <html>
            <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
                <div style='background-color: #124a77; color: white; padding: 15px; text-align: center;'>
                    <h2>Nuevo Mensaje de Contacto</h2>
                </div>
                <div style='padding: 20px; border: 1px solid #eee;'>
                    <p><strong>Nombre:</strong> " . $data['ma_nombre'] . "</p>
                    <p><strong>Correo electrónico:</strong> " . $data['ma_email'] . "</p>
                    <p><strong>Teléfono:</strong> " . (isset($data['ma_telefono']) ? $data['ma_telefono'] : 'No proporcionado') . "</p>
                    <p><strong>Medio por el que se enteró:</strong> " . (isset($data['ma_medio']) ? $data['ma_medio'] : 'No especificado') . "</p>
                    <p><strong>Mensaje:</strong><br>" . nl2br($data['ma_comentario']) . "</p>
                </div>
                <div style='font-size: 10px; color: #777; margin-top: 20px;'>
                    Este correo fue generado automáticamente desde el sitio web del Instituto Gauss Jordan.
                </div>
            </body>
            </html>";

            $mail->Body = $mensaje_html;

            // Enviar
            return $mail->send();

        } catch (Exception $e) {
            // En caso de error, lo mostramos para debug
            die("Error al enviar el correo: " . $mail->ErrorInfo);
        }
    }
}
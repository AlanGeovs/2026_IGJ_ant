<?php defined('BASEPATH') or exit('No direct script access allowed');

class Acuerdo286_api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'security']);
        $this->load->library(['email']);

        // Config base de Email (ajusta a SMTP en application/config/email.php si aplica)
        $this->email->initialize([
            'mailtype' => 'text',
            'charset'  => 'utf-8',
            'newline'  => "\r\n",
            'crlf'     => "\r\n",
        ]);
    }

    /**
     * Endpoint AJAX: POST /acuerdo286_api/registro
     * Recibe FormData (incluye CSRF), guarda en BD y envía correo.
     * Responde JSON: { success: bool, message: string }
     */
    public function registro()
    {
        // Solo POST
        if (strtoupper($this->input->method(TRUE)) !== 'POST') {
            return $this->_json(false, 'Método no permitido.', 405);
        }

        try {
            // Honeypot anti-spam
            $hp = $this->input->post('website', TRUE);
            if (!empty($hp)) {
                return $this->_json(false, 'No se pudo enviar tu registro. Intenta nuevamente.', 400);
            }

            // Inputs
            $firstname = trim((string)$this->input->post('firstname', TRUE));
            $email     = trim((string)$this->input->post('email', TRUE));
            $phone     = trim((string)$this->input->post('phone', TRUE));
            $branding  = trim((string)$this->input->post('branding', TRUE));
            $carrera   = trim((string)$this->input->post('carrera', TRUE));

            // Validación server-side mínima
            if ($firstname === '' || mb_strlen($firstname) < 3 || mb_strlen($firstname) > 120) {
                return $this->_json(false, 'Por favor ingresa tu nombre completo.', 422);
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
                return $this->_json(false, 'Por favor ingresa un correo válido.', 422);
            }
            if ($phone === '' || mb_strlen($phone) < 8 || mb_strlen($phone) > 20) {
                return $this->_json(false, 'Por favor ingresa un teléfono válido.', 422);
            }
            if ($branding === '' || $branding === 'Opcion' || mb_strlen($branding) > 60) {
                return $this->_json(false, 'Selecciona cómo te enteraste.', 422);
            }
            if ($carrera === '' || $carrera === 'Opcion' || mb_strlen($carrera) > 80) {
                return $this->_json(false, 'Selecciona una carrera.', 422);
            }

            // Guardado en BD (tabla nueva)
            $table = 'leads_acuerdo286';

            $row = [
                'firstname'  => $firstname,
                'email'      => $email,
                'phone'      => $phone,
                'branding'   => $branding,
                'carrera'    => $carrera,
                'ip_address' => $this->input->ip_address(),
                'user_agent' => substr((string)$this->input->user_agent(), 0, 255),
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $saved = $this->db->insert($table, $row);
            if (!$saved) {
                return $this->_json(false, 'No se pudo guardar tu registro. Intenta más tarde.', 500);
            }

            // Envío de correo
            $to = '286@gaussjordan.edu.mx';

            $subject = 'Nuevo registro – Acuerdo 286 (Licenciaturas)';
            $message = "Se registró un nuevo prospecto:\n\n"
                . "Nombre: {$firstname}\n"
                . "Email: {$email}\n"
                . "Teléfono: {$phone}\n"
                . "¿Cómo se enteró?: {$branding}\n"
                . "Carrera: {$carrera}\n"
                . "IP: {$row['ip_address']}\n"
                . "Fecha: {$row['created_at']}\n";

            // Nota: Si tu servidor no envía por mail(), configura SMTP en application/config/email.php
            $this->email->from('286@gaussjordan.edu.mx', 'Gauss Jordan');
            $this->email->to($to);
            $this->email->subject($subject);
            $this->email->message($message);

            // No bloqueamos al usuario si falla el correo (pero devolvemos aviso)
            $mail_ok = $this->email->send();

            if ($mail_ok) {
                return $this->_json(true, '¡Listo! Tu registro fue enviado correctamente.', 200, ['redirect' => '']);
            }

            return $this->_json(true, 'Tu registro se guardó correctamente. (Aviso: no se pudo enviar el correo en este momento).', 200, ['redirect' => '']);
        } catch (Throwable $e) {
            // Evita romper JSON por errores inesperados
            return $this->_json(false, 'Ocurrió un error inesperado. Intenta más tarde.', 500);
        }
    }

    private function _json($success, $message, $status_code = 200, $extra = [])
    {
        // Limpiar buffers para evitar que HTML/espacios rompan el JSON
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        $payload = array_merge([
            'success' => (bool)$success,
            'message' => (string)$message,
        ], (array)$extra, [
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash(),
        ]);

        $this->output
            ->set_status_header((int)$status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0')
            ->set_header('Pragma: no-cache')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE));

        return;
    }
}

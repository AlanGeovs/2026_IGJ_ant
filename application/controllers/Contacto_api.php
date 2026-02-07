<?php defined('BASEPATH') or exit('No direct script access allowed');

class Contacto_api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'security']);
        $this->load->library(['email']);

        $this->email->initialize([
            'mailtype' => 'text',
            'charset'  => 'utf-8',
            'newline'  => "\r\n",
            'crlf'     => "\r\n",
        ]);
    }

    // POST /contacto_api/enviar
    public function enviar()
    {
        if (strtoupper($this->input->method(TRUE)) !== 'POST') {
            return $this->_json(false, 'Método no permitido.', 405);
        }

        try {
            // Honeypot
            $hp = $this->input->post('website', TRUE);
            if (!empty($hp)) {
                return $this->_json(false, 'No se pudo enviar tu mensaje. Intenta nuevamente.', 400);
            }

            $firstname = trim((string)$this->input->post('firstname', TRUE));
            $email     = trim((string)$this->input->post('email', TRUE));
            $phone     = trim((string)$this->input->post('phone', TRUE));
            $branding  = trim((string)$this->input->post('branding', TRUE));
            $message   = trim((string)$this->input->post('message', TRUE));

            // Validación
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
            if ($message === '' || mb_strlen($message) > 2000) {
                return $this->_json(false, 'Por favor escribe un mensaje (máx. 2000 caracteres).', 422);
            }

            // Guardar en BD
            $table = 'contacto_leads';
            $row = [
                'firstname'  => $firstname,
                'email'      => $email,
                'phone'      => $phone,
                'branding'   => $branding,
                'message'    => $message,
                'ip_address' => $this->input->ip_address(),
                'user_agent' => substr((string)$this->input->user_agent(), 0, 255),
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $saved = $this->db->insert($table, $row);
            if (!$saved) {
                return $this->_json(false, 'No se pudo guardar tu mensaje. Intenta más tarde.', 500);
            }

            // Enviar correo
            $to = 'contacto@gaussjordan.edu.mx';

            $subject = 'Nuevo mensaje – Contacto Gauss Jordan';
            $body = "Nuevo mensaje recibido:\n\n"
                . "Nombre: {$firstname}\n"
                . "Email: {$email}\n"
                . "Teléfono: {$phone}\n"
                . "¿Cómo se enteró?: {$branding}\n"
                . "Mensaje:\n{$message}\n\n"
                . "IP: {$row['ip_address']}\n"
                . "Fecha: {$row['created_at']}\n";

            $this->email->from('no-reply@gaussjordan.edu.mx', 'Gauss Jordan');
            $this->email->to($to);
            $this->email->subject($subject);
            $this->email->message($body);

            $mail_ok = $this->email->send();

            if ($mail_ok) {
                return $this->_json(true, '¡Listo! Tu mensaje fue enviado correctamente.', 200, ['redirect' => '']);
            }

            return $this->_json(true, 'Tu mensaje se guardó correctamente. (Aviso: no se pudo enviar el correo en este momento).', 200, ['redirect' => '']);
        } catch (Throwable $e) {
            return $this->_json(false, 'Ocurrió un error inesperado. Intenta más tarde.', 500);
        }
    }

    private function _json($success, $message, $status_code = 200, $extra = [])
    {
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

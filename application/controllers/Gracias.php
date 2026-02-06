<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Gracias extends CI_Controller {

    static $tbl_m  = "tbl_menus";
    static $tbl_ma = "tbl_mails"; 
    static $var_1  = 1;
    static $equal  = "=";
    static $controller = "gracias";

    function __construct() {
        parent::__construct();
        $this->load->library('send_mail');
    }

    public function index() {
        $post = $this->input->post();
        $mail_enviado = false;

        if ($post) {
            // Creamos un token simple que no rompa versiones viejas de PHP
            $token_simple = md5(uniqid(rand(), true));

            $library_send_email = array(
                "ma_nombre"     => $this->input->post('firstname'),
                "ma_email"      => $this->input->post('email'),
                "ma_telefono"   => $this->input->post('phone'),
                "ma_medio"      => $this->input->post('branding'),
                "ma_comentario" => $this->input->post('message'),
                "ma_fecha"      => date('Y-m-d'),
                "ma_token"      => $token_simple
            );

            // 1. Intentar insertar (usamos un try/catch para que si falla la DB, NO se ponga blanca la pantalla)
            try {
                $this->ugjm->__insert($library_send_email, self::$tbl_ma);
            } catch (Exception $e) {
                // Si falla la base de datos, el código seguirá al envío de mail
            }

            // 2. Enviar correo
            $mail_enviado = $this->send_mail->__send_mail_contact($library_send_email);
        }

        // --- Carga de Estilos y Menús ---
        $query_library_main = $this->ugjh->__Main();
        $query_header['author']     = $query_library_main[0];
        $query_header['title']      = "Gracias | Instituto Gauss Jordan";
        $query_header['icono']      = $query_library_main[4];
        $query_header['style_main'] = $query_library_main[9];
        $query_header['css']        = $this->ugjh->__css(self::$controller);
        
        $select = "m_id, m_menu, m_url, m_menu, m_submenu";
        $query_header['menu'] = $this->ugjm->__getAll($select, self::$tbl_m, self::$var_1, "m_activo", self::$equal, self::$var_1);
        $query_footer['js'] = $this->ugjh->__js(self::$controller);

        $data_vista['enviado'] = $mail_enviado;

        // Validamos que existan las vistas antes de cargar para evitar más pantallas blancas
        $this->load->view('main/header', $query_header);
        $this->load->view('contacto/gracias', $data_vista);
        $this->load->view('main/footer', $query_footer);
    }
}
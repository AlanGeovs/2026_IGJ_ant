<?php defined('BASEPATH') or exit('No direct script access allowed');
class Acuerdo286 extends CI_Controller
{
	//---------- TABLAS ----------//
	static $tbl_m = "tbl_menus";
	static $tbl_sm = "tbl_sub_menus";
	static $tbl_i = "tbl_instituciones";
	static $tbl_oe = "tbl_oferta_educativa";
	static $tbl_pv = "tbl_private";
	static $tbl_a = "tbl_acuerdo286";
	//---------- CAMPOS ----------//
	static $th_m_a = "m_activo";
	static $th_sm_a = "sm_activo";
	static $th_i_i = "i_id";
	static $th_i_a = "i_activo";
	static $th_oe_i = "oe_institucion";
	static $th_oe_a = "oe_activa";
	static $th_pv_pr = "pv_producto";
	//---------- VALORES ----------//
	static $var_1 = 1;
	static $var_3 = 3;
	static $var_8 = 8;
	static $empty = "";
	static $equal = "=";
	static $controller = "evaluaciones286";
	function __construct()
	{
		parent::__construct();
		$this->load->helper(['url']);
		$this->load->library(['session']);
	}
	//--------------- FUNCIÓN PARA ACEPTAR VARIABLES EN LA FUNCIÓN PRINCIPAL ---------------//
	public function _remap($method, $params = array())
	{
		if (!method_exists($this, $method)) {
			$this->index($method, $params);
		} else {
			return call_user_func_array(array($this, $method), $params);
		}
	}

	//--------------- REGISTRO (POST) ---------------//
	public function registro()
	{
		// Forward to the existing switch-case logic handled in index()
		return $this->index('registro');
	}
	//--------------- FUNCIÓN PRINCIPAL ---------------//
	public function index($query_option = NULL)
	{
		//---------- HEADER ----------//
		$query_library_main = $this->ugjh->__Main();
		$query_header['author'] = $query_library_main[0];
		$query_header['type'] = $query_library_main[1];
		$query_header['imagen_rrss'] = $query_library_main[2];
		// $query_header['google'] = $query_library_main[3];
		$query_header['facebook'] = $query_library_main[3];
		$query_header['icono'] = $query_library_main[4];
		$query_header['tag'] = $query_library_main[5];
		$query_header['tag_iframe'] = $query_library_main[6];
		$query_header['sweetalert'] = $query_library_main[7];
		$query_header['fontawesome'] = $query_library_main[8];
		$query_header['style_main'] = $query_library_main[9];
		// $query_header['title'] = $this -> ugjh -> __title(self::$controller);
		// $query_header['descripcion'] = $this -> ugjh -> __descripcion(self::$controller);
		$query_header['keywords'] = $this->ugjh->__keywords(self::$controller);
		// $query_header['imagen'] = $this -> ugjh -> __imagen(self::$controller);
		$query_header['css'] = $this->ugjh->__css(self::$controller);
		$select = "m_id, m_menu, m_url, m_menu, m_submenu";
		$query_header['menu'] = $this->ugjm->__getAll($select, self::$tbl_m, self::$var_1, self::$th_m_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "sm_menu, sm_submenu, sm_ruta";
		$query_header['submenu'] = $this->ugjm->__getAll($select, self::$tbl_sm, self::$var_1, self::$th_sm_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "i_id, i_institucion";
		$query_header['instituciones'] = $this->ugjm->__getAll($select, self::$tbl_i, self::$var_1, self::$th_i_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "oe_oferta_academica, oe_institucion, oe_nombre, oe_url";
		$query_header['oferta_educativa'] = $this->ugjm->__getAll($select, self::$tbl_oe, self::$var_1, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$query_header['text_whatsapp'] = 'deseo%20saber%20más%20información';
		//---------- HOME ----------//
		$select = "pv_site_key, pv_secret_key";
		$valor = "reCAPTCHA v2";
		$query_home['private'] = $this->ugjm->__getRow($select, self::$tbl_pv, self::$var_1, self::$th_pv_pr, self::$equal, $valor, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "pv_email, pv_password";
		$valor = "ugj-mail";
		$query_mail = $this->ugjm->__getRow($select, self::$tbl_pv, self::$var_1, self::$th_pv_pr, self::$equal, $valor, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		if (!empty($query_mail)) { // VALIDAMOS SI LA VARIABLE VIENE VACIA
			$query_user = $query_mail->pv_email;
			$query_pass = $query_mail->pv_password;
		} else { // LA VARIABLE NO EXISTE | LE AGREGAMOS EL VALOR DE VACIO
			$query_user = "";
			$query_pass = "";
		}
		//---------- FOOTER ----------//
		$query_footer['js'] = $this->ugjh->__js(self::$controller);
		//---------- QUERYS ----------//
		if (!empty($query_option)) {
			switch ($query_option) {
				case 'normatividad':
					//---------- HEADER ----------//
					$query_header['title'] = 'Normatividad | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = '';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/que-es.webp";
					//---------- HOME ----------//
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/normatividad');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'evag-lic':
					//---------- HEADER ----------//
					$query_header['title'] = 'Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es una evaluación para la acreditación de conocimientos que se hayan obtenido de manera autodidacta o mediante la experiencia laboral, los interesados adquieran su Título de Licenciatura.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/que-es.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/evag-lic', $query_home);
					$this->load->view('main/footer', $query_footer);
					break;
				case 'convocatorias':
					//---------- HEADER ----------//
					$query_header['title'] = '| Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = '';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/que-es.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/convocatorias');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'registro':
					// Honeypot anti-spam
					$hp = $this->input->post('website', true);
					if (!empty($hp)) {
						$this->session->set_flashdata('acuerdo286_err', 'No se pudo enviar tu registro. Intenta nuevamente.');
						redirect('acuerdo286/evag-lic#formAcuerdo286');
						return;
					}
					// ================== reCAPTCHA DESHABILITADO TEMPORALMENTE ==================
					// Se volverá a habilitar cuando se configure correctamente site_key y secret_key
					// ==========================================================================
					$recaptcha_ok = true;

					if ($recaptcha_ok) { // antes: validación de reCAPTCHA
						$query_form['a_nombre'] = $this->input->post('firstname');
						if (!empty($query_form['a_nombre'])) {
							$query_form['a_nombre'] = trim(mb_strtoupper($query_form['a_nombre'], "UTF-8"));
							$query_form['a_email'] = trim(mb_strtoupper($this->input->post('email'), "UTF-8"));
							$query_form['a_telefono'] = trim(mb_strtoupper($this->input->post('phone'), "UTF-8"));
							$query_form['a_carrera'] = trim(mb_strtoupper($this->input->post('carrera'), "UTF-8"));
							$query_form['a_medio'] = trim(mb_strtoupper($this->input->post('branding'), "UTF-8"));
							if (preg_match('/^[a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $query_form['a_nombre']) && preg_match('/^[^0-9][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[@][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,4}$/', $query_form['a_email']) && preg_match('/^[-0-9.() ]+$/', $query_form['a_telefono']) && preg_match('/^[a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $query_form['a_carrera'])) {
								$query_form['a_fecha'] = date('Y-m-d');
								$query_form['a_hora'] = date('H:i:s');
								$select = "a_hora";
								$campo1 = "a_email";
								$campo2 = "a_carrera";
								$campo3 = "a_fecha";
								$query_email = $this->ugjm->__getRow($select, self::$tbl_a, self::$var_3, $campo1, self::$equal, $query_form['a_email'], $campo2, self::$equal, $query_form['a_carrera'], $campo3, self::$equal, $query_form['a_fecha'], self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
								if (empty($query_email)) { // VALIDAMOS SI LA VARIABLE VIENE VACIA
									$query_db_insert = $this->ugjm->__insert(self::$tbl_a, $query_form);
									if ($query_db_insert == 'true') { // VALIDAMOS QUE SE INSERTO LA VARIABLE
										if ($query_form['a_carrera'] == 'Contaduría') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/contaduria/guia-contaduria.pdf';
										} elseif ($query_form['a_carrera'] == 'Ingeniería computacional') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/ingenieria-computacional/guia-ingenieria-computacional.pdf';
										} elseif ($query_form['a_carrera'] == 'Derecho') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/derecho/guia-derecho.pdf';
										} elseif ($query_form['a_carrera'] == 'Pedagogía') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/pedagogia/guia-pedagogia.pdf.pdf';
										} elseif ($query_form['a_carrera'] == 'Administración') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/administracion/guia-administracion.pdf';
										} elseif ($query_form['a_carrera'] == 'Enseñanza del inglés') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/ensenanza-del-ingles/guia-ensenanza-del-ingles.pdf';
										} elseif ($query_form['a_carrera'] == 'Informática') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/informatica/guia-informatica.pdf';
										} elseif ($query_form['a_carrera'] == 'Ciencias de la comunicación') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/ciencias-de-la-comunicacion/guia-ciencias-de-la-comunicacion.pdf';
										} elseif ($query_form['a_carrera'] == 'Gestión y administración pública') {
											$query_form['link'] = 'https://www.gaussjordan.edu.mx/docs/evaluaciones286/gestion-y-administracion-publica/guia-gestion-y-administracion-publica.pdf';
										} else {
										}
										$query_form['e_username'] = $query_user;
										$query_form['e_pass'] = $query_pass;
										$library_mail = $this->ugjsm->__send_mail_286($query_form);
										$library_mail = $this->ugjsm->__send_mail_robot_286($query_form);
										$this->session->set_flashdata('acuerdo286_ok', '¡Gracias! Tu registro fue enviado correctamente.');
										$this->load->view('main/header', $query_header);
										$this->load->view('contacto/gracias');
										$this->load->view('main/footer', $query_footer);
									} else {
										//---------- POPUP ----------//
										$query_view_popup['title'] = "¡ERROR!";
										$query_view_popup['text'] = "Lo sentimos hubo un error. Intentalo nuevamente.";
										$query_view_popup['type'] = "error";
										$query_view_popup['ruta'] = "ruta";
										//--------------- VISTAS --------------- //
										$this->load->view('main/header', $query_header);
										$this->load->view('popup/popup_time', $query_view_popup);
										$this->load->view('evaluaciones286/evag-lic', $query_home);
										$this->load->view('main/footer', $query_footer);
									}
								} else {
									$this->load->view('main/header', $query_header);
									$this->load->view('contacto/gracias');
									$this->load->view('main/footer', $query_footer);
								}
							} else {
								//---------- POPUP ----------//
								$query_view_popup['title'] = "¡ERROR!";
								$query_view_popup['text'] = "La información ingresada no es correcta.";
								$query_view_popup['type'] = "error";
								$query_view_popup['ruta'] = "ruta";
								//--------------- VISTAS --------------- //
								$this->load->view('main/header', $query_header);
								$this->load->view('popup/popup_time', $query_view_popup);
								$this->load->view('evaluaciones286/evag-lic', $query_home);
								$this->load->view('main/footer', $query_footer);
							}
						}
					}
					break;
				case 'preguntas-frecuentes':
					//---------- HEADER ----------//
					$query_header['title'] = 'Preguntas frecuentes | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = '';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/que-es.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/faq');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'contaduria':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Contaduría | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Contaduría, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/contaduria/contarrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/contaduria');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'ingenieria-computacional':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Ingeniería Computacional | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Ingeniería Computacional, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/computacional/computacionalrrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/ingenieria-computacional');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'derecho':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Derecho | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Derecho, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/derecho/derechorrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/derecho');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'pedagogia':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Pedagogía | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Pedagogía, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/pedagogia/pedagogiarrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/pedagogia');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'administracion':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Administración | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Administración, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/administracion/administracionrrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/administracion');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'ensenanza-del-ingles':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Administración | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Administración, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/administracion/administracionrrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/ingles');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'informatica':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Administración | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Administración, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/administracion/administracionrrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/informatica');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'ciencias-de-la-comunicacion':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Administración | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Administración, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/administracion/administracionrrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/comunicacion');
					$this->load->view('main/footer', $query_footer);
					break;
				case 'gestion-y-administracion-publica':
					//---------- HEADER ----------//
					$query_header['title'] = 'Licenciatura en Administración | Acuerdo 286 | Instituto Gauss Jordan';
					$query_header['descripcion'] = 'Es un proceso de evaluación por el cual podrás obtener tu título y cédula profesional en la Licenciatura en Administración, acreditando por medio de los conocimientos adquiridos de manera autodidacta o a través de la experiencia laboral.';
					$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/administracion/administracionrrss.webp";
					//---------- VIEWS ----------//
					$this->load->view('main/header', $query_header);
					$this->load->view('evaluaciones286/gestion');
					$this->load->view('main/footer', $query_footer);
					break;
				default:
					redirect(base_url());
					exit();
					break;
			}
		} else {
			//---------- HEADER ----------//
			$query_header['title'] = 'Acuerdo 286 | Instituto Gauss Jordan';
			$query_header['descripcion'] = 'Es una evaluación para la acreditación de conocimientos que se hayan obtenido de manera autodidacta o mediante la experiencia laboral, los interesados adquieran su Título de Licenciatura.';
			$query_header['imagen_rrss'] = base_url() . "images/evaluaciones286/que-es.webp";
			//---------- VIEWS ----------//
			$this->load->view('main/header', $query_header);
			$this->load->view('evaluaciones286/evag-lic', $query_home);
			$this->load->view('main/footer', $query_footer);
		}
	}
}

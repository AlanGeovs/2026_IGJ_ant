<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Admision extends CI_Controller
	{
		//---------- TABLAS ----------//
		static $tbl_m = "tbl_menus";
		static $tbl_sm = "tbl_sub_menus";
		static $tbl_i = "tbl_instituciones";
		static $tbl_oe = "tbl_oferta_educativa";
		static $tbl_pv = "tbl_private";
		static $tbl_ni = "tbl_nuevos_ingresos";
		//---------- CAMPOS ----------//
		static $th_m_a = "m_activo";
		static $th_sm_a = "sm_activo";
		static $th_i_a = "i_activo";
		static $th_oe_a = "oe_activa";
		static $th_pv_pr = "pv_producto";
		static $th_ni_t = "ni_token";
		//---------- VALORES ----------//
		static $th_ni_f = "ni_folio";
		static $var_1 = 1;
		static $var_2 = 2;
		static $empty = "";
		static $equal = "=";
		static $controller = "admision";
		function __construct()
		{
			parent:: __construct();
		}
    //--------------- FUNCIÓN PARA ACEPTAR VARIABLES EN LA FUNCIÓN PRINCIPAL ---------------//
    public function _remap($method, $params = array())
    {
      if (!method_exists($this, $method)) {
        $this -> index($method, $params);
      } else {
        return call_user_func_array(array($this, $method), $params);
      }
    }
		//--------------- FUNCIÓN PRINCIPAL ---------------//
		public function index($query_tipo_inscricion = NULL) {
  		//---------- HEADER ----------//
  		$query_library_main = $this -> ugjh -> __Main();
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
  		$query_header['title'] = $this -> ugjh -> __title(self::$controller);
  		$query_header['descripcion'] = $this -> ugjh -> __descripcion(self::$controller);
  		$query_header['keywords'] = $this -> ugjh -> __keywords(self::$controller);
  		$query_header['imagen'] = $this -> ugjh -> __imagen(self::$controller);
  		$query_header['css'] = $this -> ugjh -> __css(self::$controller);
      $select = "m_id, m_menu, m_url, m_menu, m_submenu";
      $query_header['menu'] = $this -> ugjm -> __getAll($select, self::$tbl_m, self::$var_1, self::$th_m_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
      $select = "sm_menu, sm_submenu, sm_ruta";
      $query_header['submenu'] = $this -> ugjm -> __getAll($select, self::$tbl_sm, self::$var_1, self::$th_sm_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$select = "i_id, i_institucion";
		 	$query_header['instituciones'] = $this -> ugjm -> __getAll($select, self::$tbl_i, self::$var_1, self::$th_i_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$select = "oe_id, oe_oferta_academica, oe_institucion, oe_nombre, oe_url";
			$query_header['oferta_educativa'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_1, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$query_header['text_whatsapp'] = 'deseo%20contruir%20mi%20futuro%20con%20ustedes';
  		//---------- HOME ----------//
			$query_home['oferta_educativa'] = $query_header['oferta_educativa'];
			$select = "pv_site_key, pv_secret_key";
			$valor = "reCAPTCHA v2";
			$query_home['private'] = $this -> ugjm -> __getRow($select, self::$tbl_pv, self::$var_1, self::$th_pv_pr, self::$equal, $valor, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$select = "pv_email, pv_password";
			$valor = "ugj-mail";
			$query_mail = $this -> ugjm -> __getRow($select, self::$tbl_pv, self::$var_1, self::$th_pv_pr, self::$equal, $valor, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			if (!empty($query_mail)) { // VALIDAMOS SI LA VARIABLE VIENE VACIA
				$query_user = $query_mail -> pv_email;
	      $query_pass = $query_mail -> pv_password;
			} else { // LA VARIABLE NO EXISTE | LE AGREGAMOS EL VALOR DE VACIO
				$query_user = "";
	      $query_pass = "";
			}
  		//---------- FOOTER ----------//
  		$query_footer['js'] = $this -> ugjh -> __js(self::$controller);
  		//---------- QUERYS ----------//
      if (!empty($query_tipo_inscricion)) {
        switch ($query_tipo_inscricion) {
          case 'nuevo-ingreso':
						//---------- HEADER ----------//
						$query_header['title'] = 'Construye tu futuro | Universidad Gauss Jordan (UGJ)';
						$query_header['imagen_rrss'] = base_url()."images/rrss/nuevo_ingreso.webp";
						$query_header['descripcion'] = 'Ven y estudia en nuestro Bachillerato Tecnológico, contamos con planes de estudio incorporados al IPN y DGETI.';
            //---------- VIEWS ----------//
            $this -> load -> view('main/header', $query_header);
            $this -> load -> view('admision/nuevo_ingreso', $query_home);
            $this -> load -> view('main/footer');
            break;
					case 'inscripcion':
						//---------- HEADER ----------//
						$query_header['title'] = 'Construye tu futuro | Universidad Gauss Jordan (UGJ)';
						$query_header['imagen_rrss'] = base_url()."images/rrss/inscripcion.webp";
						$query_header['descripcion'] = 'Ven y estudia en nuestro Bachillerato Tecnológico, contamos con planes de estudio incorporados al IPN y DGETI.';
						$query_form['ni_apellidos'] = trim(mb_strtoupper($this -> input -> post('lastname'), "UTF-8"));
						$query_form['ni_nombre'] = trim(mb_strtoupper($this -> input -> post('firstname'), "UTF-8"));
						$query_form['ni_nacionalidad'] = trim(mb_strtoupper($this -> input -> post('country'), "UTF-8"));
						$query_form['ni_fnacimiento'] = trim(mb_strtoupper($this -> input -> post('date_of_birth'), "UTF-8"));
						$query_form['ni_curp'] = trim(mb_strtoupper($this -> input -> post('curp'), "UTF-8"));
						$query_form['ni_email'] = trim(mb_strtoupper($this -> input -> post('email'), "UTF-8"));
						$query_form['ni_telefono'] = trim(mb_strtoupper($this -> input -> post('phone'), "UTF-8"));
						$query_form['ni_movil'] = trim(mb_strtoupper($this -> input -> post('mobilephone'), "UTF-8"));
						$query_form['ni_oferta'] = trim(mb_strtoupper($this -> input -> post('oferta_educativa'), "UTF-8"));
						// echo "<pre>"; print_r($query_form); die(); echo "</pre>";
						// if (preg_match('/^[a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $query_form['ni_apellidos']) &&
			      //     preg_match('/^[a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $query_form['ni_nombre']) &&
			      //     preg_match('/^[a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $query_form['ni_nacionalidad'])&&
			      //     preg_match('/^[-a-zA-Z0-9]+$/', $query_form['ni_curp'])){
						// } else {
						// 	// code...
						// }
						$email_replace = trim($this -> ugjc -> __replace($query_form['ni_email']));
						$email_replace = trim($this -> ugjc -> __replace_space($email_replace));
						$email_replace = trim($this -> ugjc -> __replace_mayus($email_replace));
						$nombre_replace = trim($this -> ugjc -> __replace($query_form['ni_nombre']));
						$nombre_replace = trim($this -> ugjc -> __replace_space($nombre_replace));
						$nombre_replace = trim($this -> ugjc -> __replace_mayus($nombre_replace));
						do { // ASIGNAMOS UN TOKEN AL REGISTRO Y VALIDAMOS QUE NO EXISTA UN TOKEN IGUAL EN LA BASE DE DATOS
							$library_code = 4;
							$query_form['ni_token'] = 'UGJ-'.$email_replace[0].$email_replace[1].$email_replace[2].'-'.$nombre_replace[0].$nombre_replace[1].$nombre_replace[2].'-'.trim($this -> ugjc -> __index($library_code));
							$select = "ni_token";
							$query_code = $this -> ugjm -> __getRow($select, self::$tbl_ni, self::$var_1, self::$th_ni_t, self::$equal, $query_form['ni_token'], self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
						} while (!empty($query_code));
						$query_form['ni_token_encrypt'] = trim(hash('whirlpool', $query_form['ni_token']));
						do { // ASIGNAMOS UN TOKEN AL REGISTRO Y VALIDAMOS QUE NO EXISTA UN TOKEN IGUAL EN LA BASE DE DATOS
							$library_code = 10;
							$query_form['ni_folio'] = mb_strtoupper('UGJ-'.$email_replace[0].$nombre_replace[0].trim($this -> ugjc -> __number($library_code)));
							$select = "ni_folio";
							$query_code = $this -> ugjm -> __getRow($select, self::$tbl_ni, self::$var_1, self::$th_ni_f, self::$equal, $query_form['ni_folio'], self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
						} while (!empty($query_code));
						$campo1 = "ni_apellidos";
            $campo2 = "ni_nombre";
            $query_alumno = $this -> ugjm -> __getRow($select, self::$tbl_ni, self::$var_2, $campo1, self::$equal, $query_form['ni_apellidos'], $campo2, self::$equal, $query_form['ni_nombre'], self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
						if (empty($query_alumno)) { // VALIDAMOS SI LA VARIABLE VIENE VACIA
							$alumno_doc = $query_form['ni_apellidos'].'_'.$query_form['ni_nombre'];
							$alumno_doc = trim($this -> ugjc -> __replace_space($alumno_doc));
							$name_file = "././docs/nuevo-ingreso/".date('Y')."/".$query_form['ni_folio']; // obtenemos datos | Foto de emplpeado
			        if (!file_exists($name_file)) { // validamos si existe la carpeta creada
			            mkdir($name_file, 0777, true);
			        }
			        $controller_folder = opendir($name_file);
							if (!empty($_FILES['acta']['name'])) {
			          move_uploaded_file($_FILES['acta']['tmp_name'],"$name_file/acta_de_nacimiento_$alumno_doc".".pdf");
			          $query_doc_acta = "acta_de_nacimiento_$alumno_doc".".pdf";
			        }
							if (!empty($_FILES['secundaria']['name'])) {
			          move_uploaded_file($_FILES['secundaria']['tmp_name'],"$name_file/certificado_secundaria_$alumno_doc".".pdf");
			          $query_doc_secundaria = "certificado_secundaria_$alumno_doc".".pdf";
			        }
							if (!empty($_FILES['bachillerato']['name'])) {
			          move_uploaded_file($_FILES['bachillerato']['tmp_name'],"$name_file/certificado_bachillerato_$alumno_doc".".pdf");
			          $query_doc_bachillerato = "certificado_bachillerato_$alumno_doc".".pdf";
			        }
							if (!empty($_FILES['medico']['name'])) {
			          move_uploaded_file($_FILES['medico']['tmp_name'],"$name_file/certificado_medico_$alumno_doc".".pdf");
			          $query_doc_medico = "certificado_medico_$alumno_doc".".pdf";
			        }
							if (!empty($_FILES['curpPdf']['name'])) {
			          move_uploaded_file($_FILES['curpPdf']['tmp_name'],"$name_file/CURP_$alumno_doc".".pdf");
			          $query_doc_curpPdf = "CURP_$alumno_doc".".pdf";
			        }
							if (!empty($_FILES['domicilio']['name'])) {
			          move_uploaded_file($_FILES['domicilio']['tmp_name'],"$name_file/comprobante_de_domicilio_$alumno_doc".".pdf");
			          $query_doc_domicilio = "comprobante_de_domicilio_$alumno_doc".".pdf";
			        }
							closedir($controller_folder); //Cerramos el directorio de destino
			        $zip = new ZipArchive();
			        $zipname = "docs/nuevo-ingreso/".date('Y')."/".$query_form['ni_folio'].".zip";
			        if ($zip -> open($zipname, ZipArchive::CREATE) !== TRUE) {
			          exit("cannot open <$zipname>\n");
			        }
							$zip -> addFile($name_file."/".$query_doc_acta, $query_doc_acta);
							$zip -> addFile($name_file."/".$query_doc_secundaria, $query_doc_secundaria);
							$zip -> addFile($name_file."/".$query_doc_bachillerato, $query_doc_bachillerato);
							$zip -> addFile($name_file."/".$query_doc_medico, $query_doc_medico);
							$zip -> addFile($name_file."/".$query_doc_curpPdf, $query_doc_curpPdf);
							$zip -> addFile($name_file."/".$query_doc_domicilio, $query_doc_domicilio);
							$zip -> close();
			        $query_form['ni_link_docs'] = base_url()."docs/nuevo-ingreso/".date('Y')."/".$query_form['ni_folio'].".zip";
							$query_form['ni_fecha'] = date('Y-m-d');
							$query_form['ni_hora'] = date('H:i:s');
							$query_db_insert = $this -> ugjm -> __insert(self::$tbl_ni, $query_form);
							if ($query_db_insert == 'true') { // VALIDAMOS QUE SE INSERTO LA VARIABLE
								$select = "oe_nombre";
								$campo1 = "oe_id";
								$query_form['ni_oferta'] = $this -> ugjm -> __getRow($select, self::$tbl_oe, self::$var_1, $campo1, self::$equal, $query_form['ni_oferta'], self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
								$query_form['e_username'] = $query_user;
								$query_form['e_pass'] = $query_pass;
								$library_mail = $this -> ugjsm -> __send_mail_nuevo_ingreso($query_form);
								$library_mail = $this -> ugjsm -> __send_mail_robot_nuevo_ingreso($query_form);
                $this -> load -> view('main/header', $query_header);
                $this -> load -> view('admision/gracias');
                $this -> load -> view('main/footer', $query_footer);
              } else {
                //---------- POPUP ----------//
      					$query_view_popup['title'] = "¡ERROR!";
                $query_view_popup['text'] = "Lo sentimos hubo un error. Intentalo nuevamente.";
      					$query_view_popup['type'] = "error";
      					$query_view_popup['ruta'] = "ruta";
                //--------------- VISTAS --------------- //
                $this -> load -> view('main/header', $query_header);
            		$this -> load -> view('popup/popup_time',$query_view_popup);
            		$this -> load -> view('main/footer', $query_footer);
              }
						} else {
							$this -> load -> view('main/header', $query_header);
							$this -> load -> view('admision/gracias');
							$this -> load -> view('main/footer', $query_footer);
						}
						break;
          case 'reinscripcion':
						//---------- HEADER ----------//
						$query_header['title'] = 'Reinscripciones | Universidad Gauss Jordan (UGJ)';
						$query_header['imagen_rrss'] = base_url()."images/rrss/reinscripcion.webp";
						$query_header['descripcion'] = 'Ven y estudia en nuestro Bachillerato Tecnológico, contamos con planes de estudio incorporados al IPN y DGETI.';
            //---------- VIEWS ----------//
            $this -> load -> view('main/header', $query_header);
            $this -> load -> view('admision/reinscripcion');
            $this -> load -> view('main/footer');
            break;
          default:
            redirect(base_url());
            exit();
            break;
        }
      } else {
        redirect(base_url());
        exit();
      }
		}
	}

<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Alumnos extends CI_Controller
	{
		//---------- TABLAS ----------//
		static $tbl_m = "tbl_menus";
		static $tbl_sm = "tbl_sub_menus";
    static $tbl_oe = "tbl_oferta_educativa";
    static $tbl_r = "tbl_reglamentos";
		static $tbl_i = "tbl_instituciones";
		//---------- CAMPOS ----------//
		static $th_oe_a = "oe_activa";
		static $th_m_a = "m_activo";
		static $th_sm_a = "sm_activo";
		static $th_r_a = "r_activo";
		static $th_i_a = "i_activo";
		//---------- VALORES ----------//
    static $var_1 = 1;
		static $empty = "";
		static $equal = "=";
		static $controller = "alumnos";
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
		public function index($query_option = NULL, $query_horarios = NULL) {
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
  		// $query_header['title'] = $this -> ugjh -> __title(self::$controller);
  		// $query_header['descripcion'] = $this -> ugjh -> __descripcion(self::$controller);
  		$query_header['keywords'] = $this -> ugjh -> __keywords(self::$controller);
  		// $query_header['imagen'] = $this -> ugjh -> __imagen(self::$controller);
  		$query_header['css'] = $this -> ugjh -> __css(self::$controller);
      $select = "m_id, m_menu, m_url, m_menu, m_submenu";
      $query_header['menu'] = $this -> ugjm -> __getAll($select, self::$tbl_m, self::$var_1, self::$th_m_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
      $select = "sm_menu, sm_submenu, sm_ruta";
      $query_header['submenu'] = $this -> ugjm -> __getAll($select, self::$tbl_sm, self::$var_1, self::$th_sm_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$select = "i_id, i_institucion";
			$query_header['instituciones'] = $this -> ugjm -> __getAll($select, self::$tbl_i, self::$var_1, self::$th_i_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$select = "oe_oferta_academica, oe_institucion, oe_nombre, oe_url";
			$query_header['oferta_educativa'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_1, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$query_header['text_whatsapp'] = 'deseo+saber+más+información';
  		//---------- FOOTER ----------//
  		$query_footer['js'] = $this -> ugjh -> __js(self::$controller);
  		//---------- QUERYS ----------//
      if (!empty($query_option)) {
        switch ($query_option) {
          case 'reglamentos':
						//---------- HEADER ----------//
						$query_header['title'] = 'Reglamentos | Universidad Gauss Jordan (UGJ)';
			  		$query_header['descripcion'] = 'En esta sección podrás consultar los reglamentos que rigen nuestra vida universitaria.';
						$query_header['imagen_rrss'] = base_url()."images/rrss/reglamentos.webp";
            //---------- HOME ----------//
            $select = "r_nombre, r_url, r_imagen, r_imagen_alt";
            $query_home['reglamentos'] = $this -> ugjm -> __getAll($select, self::$tbl_r, self::$var_1, self::$th_r_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
            //---------- VIEWS ----------//
            $this -> load -> view('main/header', $query_header);
            $this -> load -> view('alumnos/reglamentos', $query_home);
            $this -> load -> view('main/footer', $query_footer);
            break;
					case 'biblioteca':
						//---------- HEADER ----------//
						$query_header['title'] = 'Biblioteca | Universidad Gauss Jordan (UGJ)';
						$query_header['descripcion'] = 'Encuentra todos tus libros digitales en un solo lugar';
						$query_header['imagen_rrss'] = base_url()."images/rrss/biblioteca.webp";
						//---------- VIEWS ----------//
						$this -> load -> view('main/header', $query_header);
						$this -> load -> view('alumnos/biblioteca');
						$this -> load -> view('main/footer', $query_footer);
						break;
					case 'titulacion':
						//---------- HEADER ----------//
						$query_header['title'] = 'Titulación | Universidad Gauss Jordan (UGJ)';
						$query_header['descripcion'] = 'Egresados de Bachillerato y Licenciatura';
						$query_header['imagen_rrss'] = base_url()."images/rrss/titulacion.webp";
						//---------- VIEWS ----------//
						$this -> load -> view('main/header', $query_header);
						$this -> load -> view('alumnos/titulacion');
						$this -> load -> view('main/footer', $query_footer);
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
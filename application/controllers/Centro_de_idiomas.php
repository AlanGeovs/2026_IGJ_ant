<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Centro_de_idiomas extends CI_Controller
	{
		//---------- TABLAS ----------//
		static $tbl_m = "tbl_menus";
		static $tbl_sm = "tbl_sub_menus";
    static $tbl_oa = "tbl_oferta_academica";
    static $tbl_oe = "tbl_oferta_educativa";
		static $tbl_i = "tbl_instituciones";
		//---------- CAMPOS ----------//
		static $th_m_a = "m_activo";
		static $th_sm_a = "sm_activo";
    static $th_oa_u = "oa_url";
    static $th_oa_a = "oa_activo";
    static $th_oe_oa = "oe_oferta_academica";
    static $th_oe_a = "oe_activa";
    static $th_oe_i = "oe_id";
    static $th_oe_u = "oe_url";
		static $th_i_a = "i_activo";
		//---------- VALORES ----------//
    static $var_1 = 1;
		static $var_2 = 2;
		static $empty = "";
		static $equal = "=";
    static $DESC = "DESC";
		static $controller = "oferta";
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
		public function index($oferta_educativa = NULL) {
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
			$select = "oe_oferta_academica, oe_institucion, oe_nombre, oe_url";
			$query_header['oferta_educativa'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_1, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		  //---------- FOOTER ----------//
		  $query_footer['js'] = $this -> ugjh -> __js(self::$controller);
			//---------- HOME ----------//
			// echo "<pre>"; print_r($oferta_educativa); die(); echo "</pre>";
		  if (!empty($oferta_educativa)) {
		  	$select = "oe_id, oe_banner, oe_nombre, oe_url, oe_imagen, oe_objetivo, oe_perfil_ingreso, oe_perfil_egresado, oe_campo_laboral, oe_horarios, oe_plan_estudios";
				$query_home['oferta_educativa'] = $this -> ugjm -> __getRow($select, self::$tbl_oe, self::$var_2, self::$th_oe_u, self::$equal, $oferta_educativa, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
				if (!empty($query_home['oferta_educativa'])) {
					// echo "<pre>"; print_r($query_home); die(); echo "</pre>";
					// $select = "oe_id, oe_nombre, oe_url";
					// $query_home['menu'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_2, self::$th_oe_oa, self::$equal, $query_home['oferta_academica'] -> oa_id, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$th_oe_i, self::$DESC, self::$empty, self::$empty, self::$empty);
					$query_header['text_whatsapp'] = 'deseo%20saber%20más%20información%20sobre%20la%20oferta%20educativa%20de%20*'.$query_home['oferta_educativa'] -> oe_nombre.'*';
					//---------- HEADER ----------//
					$query_header['title'] = $query_home['oferta_educativa'] -> oe_nombre.' | Instituto Gauss Jordan';
					$query_header['descripcion'] = substr($query_home['oferta_educativa'] -> oe_objetivo, 0, 159).'...';
					$query_header['imagen_rrss'] = base_url().'images/'.$query_home['oferta_educativa'] -> oe_imagen;
					switch ($oferta_educativa) {
	  				case 'certificacion-toeic':
	    				//---------- VIEWS ----------//
	  					$this -> load -> view('main/header', $query_header);
	    				$this -> load -> view('oferta_academica/idiomas/toeic', $query_home);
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
		  } else {
				$query_header['title'] = $query_home['oferta_academica'] -> oa_titulo.' | Instituto Gauss Jordan';
				$query_header['descripcion'] = $query_home['oferta_academica'] -> oa_descripcion;
				if ($query_home['oferta_academica'] -> oa_id == 1) {
					$query_header['imagen_rrss'] = base_url()."images/rrss/bachilleratos.webp";
				} else {
					$query_header['imagen_rrss'] = base_url()."images/rrss/licenciaturas.webp";
				}
				$query_header['text_whatsapp'] = 'deseo%20saber%20más%20información%20sobre%20la%20oferta%20acádemica%20de%20*'.$query_home['oferta_academica'] ->oa_titulo.'*';
		    $select = "oe_id, oe_nombre, oe_imagen, oe_descripcion, oe_url";
		    $query_home['carreras'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_2, self::$th_oe_oa, self::$equal, $query_home['oferta_academica'] -> oa_id, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$th_oe_i, self::$DESC, self::$empty, self::$empty, self::$empty);
		    //---------- VIEWS ----------//
		    $this -> load -> view('main/header', $query_header);
		    $this -> load -> view('oferta_academica/home', $query_home);
		    $this -> load -> view('main/footer', $query_footer);
		  }
		}
	}

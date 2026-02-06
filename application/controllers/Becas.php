<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Becas extends CI_Controller
	{
		//---------- TABLAS ----------//
		static $tbl_m = "tbl_menus";
		static $tbl_sm = "tbl_sub_menus";
		static $tbl_i = "tbl_instituciones";
		static $tbl_oe = "tbl_oferta_educativa";
		//---------- CAMPOS ----------//
		static $th_m_a = "m_activo";
		static $th_sm_a = "sm_activo";
		static $th_i_a = "i_activo";
		static $th_oe_a = "oe_activa";
		//---------- VALORES ----------//
		static $var_1 = 1;
		static $empty = "";
		static $equal = "=";
		static $controller = "becas";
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
		public function index() {
  		//---------- HEADER ----------//
  		$query_library_main = $this -> ugjh -> __Main();
  		$query_header['author'] = $query_library_main[0];
  		$query_header['type'] = $query_library_main[1];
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
			$query_header['imagen_rrss'] = $query_header['imagen'];
  		$query_header['css'] = $this -> ugjh -> __css(self::$controller);
      $select = "m_id, m_menu, m_url, m_menu, m_submenu";
      $query_header['menu'] = $this -> ugjm -> __getAll($select, self::$tbl_m, self::$var_1, self::$th_m_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
      $select = "sm_menu, sm_submenu, sm_ruta";
      $query_header['submenu'] = $this -> ugjm -> __getAll($select, self::$tbl_sm, self::$var_1, self::$th_sm_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$select = "i_id, i_institucion";
		 	$query_header['instituciones'] = $this -> ugjm -> __getAll($select, self::$tbl_i, self::$var_1, self::$th_i_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$select = "oe_oferta_academica, oe_institucion, oe_nombre, oe_url";
			$query_header['oferta_educativa'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_1, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
			$query_header['text_whatsapp'] = 'deseo%20saber%20más%20información%20sobre%20los%20programas%20de%20becas';
  		//---------- HOME ----------//
  		//---------- FOOTER ----------//
  		$query_footer['js'] = $this -> ugjh -> __js(self::$controller);
  		//---------- QUERYS ----------//
      //---------- VIEWS ----------//
			$this -> load -> view('main/header', $query_header);
			$this -> load -> view('becas/home');
			$this -> load -> view('main/footer', $query_footer);
		}
	}

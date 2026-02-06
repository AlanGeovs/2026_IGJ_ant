<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Nosotros extends CI_Controller
	{
		//---------- TABLAS ----------//
		static $tbl_oe = "tbl_oferta_educativa";
		static $tbl_i = "tbl_instituciones";
		static $tbl_m = "tbl_menus";
		static $tbl_sm = "tbl_sub_menus";
		static $tbl_t = "tbl_testimoniales";
		static $tbl_g = "tbl_galeria";
		static $tbl_l = "tbl_logros";
		//---------- CAMPOS ----------//
		static $th_oe_a = "oe_activa";
		static $th_m_a = "m_activo";
		static $th_sm_a = "sm_activo";
		static $th_i_a = "i_activo";
		static $th_t_a = "t_activo";
		static $th_l_a = "l_activo";
		static $th_g_i = "g_id";
		static $th_g_a = "g_activo";
		static $th_l_i = "l_id";
		static $th_l_f = "l_fecha";
		//---------- VALORES ----------//
		static $var_0 = 0;
		static $var_1 = 1;
		static $var_4 = 4;
		static $var_12 = 12;
		static $var_14 = 14;
		static $var_15 = 15;
		static $var_16 = 16;
		static $DESC = "DESC";
		static $ASC = "ASC";
		static $empty = "";
		static $equal = "=";
		static $controller = "nosotros";
		function __construct()
		{
			parent:: __construct();
		}
		//--------------- FUNCIÓN PRINCIPAL ---------------//
		public function index() {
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
		$query_header['imagen_rrss'] = $query_header['imagen'];
		$query_header['css'] = $this -> ugjh -> __css(self::$controller);
		$query_header['text_whatsapp'] = 'deseo%20saber%20más%20información';
    $select = "m_id, m_menu, m_url, m_menu, m_submenu";
    $query_header['menu'] = $this -> ugjm -> __getAll($select, self::$tbl_m, self::$var_1, self::$th_m_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
    $select = "sm_menu, sm_submenu, sm_ruta";
    $query_header['submenu'] = $this -> ugjm -> __getAll($select, self::$tbl_sm, self::$var_1, self::$th_sm_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "i_id, i_institucion";
		$query_header['instituciones'] = $this -> ugjm -> __getAll($select, self::$tbl_i, self::$var_1, self::$th_i_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "oe_oferta_academica, oe_institucion, oe_nombre, oe_url";
		$query_header['oferta_educativa'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_1, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		//---------- HOME ----------//
		// $select = "t_id, t_imagen, t_imagen_alt, t_nombre, t_testimonio";
		// $query_home['testimoniales'] = $this -> ugjm -> __getAll($select, self::$tbl_t, self::$var_1, self::$th_t_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "g_nombre, g_descripcion, g_imagen, g_imagen_alt";
		$query_home['galeria'] = $this -> ugjm -> __getAll($select, self::$tbl_g, self::$var_1, self::$th_g_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$var_0, self::$var_4, self::$empty);
		$select = "l_class, l_nombre, l_titulo, l_descripcion, l_fecha, l_fecha_format";
		$query_home['logros'] = $this -> ugjm -> __getAll($select, self::$tbl_l, self::$var_1, self::$th_l_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$th_l_i, self::$ASC, self::$empty, self::$empty, self::$empty);
		// echo "<pre>"; print_r($query_header); die(); echo "</pre>";
		//---------- FOOTER ----------//
		$query_footer['js'] = $this -> ugjh -> __js(self::$controller);
		//---------- QUERYS ----------//
		//---------- POPUP ----------//
		//---------- VIEWS ----------//
		$this -> load -> view('main/header', $query_header);
		$this -> load -> view('nosotros/home', $query_home);
		$this -> load -> view('main/footer', $query_footer);
		}
	}

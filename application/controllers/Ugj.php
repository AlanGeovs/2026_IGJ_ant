<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Ugj extends CI_Controller
	{
		//---------- TABLAS ----------//
		static $tbl_oe = "tbl_oferta_educativa";
		static $tbl_i = "tbl_instituciones";
		static $tbl_m = "tbl_menus";
		static $tbl_oa = "tbl_oferta_academica";
		static $tbl_s = "tbl_sliders";
		static $tbl_sm = "tbl_sub_menus";
		//---------- CAMPOS ----------//
		static $th_oe_i = "oe_institucion";
		static $th_c_oe = "oe_oferta_academica";
		static $th_oe_a = "oe_activa";
		static $th_s_a = "s_activo";
		static $th_m_a = "m_activo";
		static $th_oa_a = "oa_activo";
		static $th_i_i = "i_id";
		static $th_i_a = "i_activo";
		static $th_sm_a = "sm_activo";
		//---------- VALORES ----------//
		static $var_1 = 1;
		static $var_2 = 2;
		static $var_3 = 3;
		static $var_7 = 7;
		static $var_8 = 8;
		static $empty = "";
		static $equal = "=";
		static $controller = "main";
		function __construct()
		{
			parent:: __construct();
		}
		//--------------- FUNCIÓN PÁGINA EN CONSTRUCCIÓN ---------------//
		public function indexFix()
		{
			$this -> load -> view('fix/fix');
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
		$select = "s_imagen, s_imagen_alt, s_texto1, s_texto2, s_texto3, s_url, s_boton";
		$query_home['sliders'] = $this -> ugjm -> __getAll($select, self::$tbl_s, self::$var_1, self::$th_s_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "oa_icono, oa_titulo, oa_descripcion, oa_url, oa_boton, oa_imagen, oa_imagen_alt";
		$query_home['oferta_academica'] = $this -> ugjm -> __getAll($select, self::$tbl_oa, self::$var_1, self::$th_oa_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		$select = "i_institucion, oe_nombre, oe_url, oe_descripcion, oe_imagen";
		$query_home['bachilleratos'] = $this -> ugjm -> __getAllInner($select, self::$var_2, self::$tbl_oe, self::$tbl_i, self::$th_oe_i, self::$th_i_i, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$var_2, self::$th_c_oe, self::$equal, self::$var_1, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		if (!empty($query_home['bachilleratos'])) {
			$query_home['randbachilleratos'] = array_rand($query_home['bachilleratos'], 3);
		} else {
			$query_home['randbachilleratos'] = "";
		}
		$query_home['licenciaturas'] = $this -> ugjm -> __getAllInner($select, self::$var_2, self::$tbl_oe, self::$tbl_i, self::$th_oe_i, self::$th_i_i, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$var_2, self::$th_c_oe, self::$equal, self::$var_2, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		if (!empty($query_home['licenciaturas'])) {
			$query_home['randlicenciaturas'] = array_rand($query_home['licenciaturas'], 3);
		} else {
			$query_home['randlicenciaturas'] = "";
		}
		$select = "oe_nombre, oe_url, oe_descripcion, oe_imagen";
		$query_home['cursos'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_2, self::$th_c_oe, self::$equal, self::$var_3, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		if (!empty($query_home['cursos'])) {
			$query_home['randcursos'] = array_rand($query_home['cursos'], 3);
		} else {
			$query_home['randcursos'] = "";
		}
		$query_home['diplomados'] = $this -> ugjm -> __getAllInner($select, self::$var_2, self::$tbl_oe, self::$tbl_i, self::$th_oe_i, self::$th_i_i, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$var_2, self::$th_c_oe, self::$equal, self::$var_7, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		if (!empty($query_home['diplomados'])) {
			$query_home['randdiplomados'] = array_rand($query_home['diplomados'], 3);
		} else {
			$query_home['randdiplomados'] = "";
		}
		$query_home['acuerdo286'] = $this -> ugjm -> __getAllInner($select, self::$var_2, self::$tbl_oe, self::$tbl_i, self::$th_oe_i, self::$th_i_i, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$var_2, self::$th_c_oe, self::$equal, self::$var_8, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
		if (!empty($query_home['acuerdo286'])) {
			$query_home['randacuerdo286'] = array_rand($query_home['acuerdo286'], 3);
		} else {
			$query_home['randacuerdo286'] = "";
		}
		
		// echo "<pre>"; print_r($query_home); die(); echo "</pre>";
		//---------- FOOTER ----------//
		$query_footer['js'] = $this -> ugjh -> __js(self::$controller);
		//---------- QUERYS ----------//
		//---------- POPUP ----------//
		//---------- VIEWS ----------//
		$this -> load -> view('main/header', $query_header);
		$this -> load -> view('home/home', $query_home);
		$this -> load -> view('main/footer', $query_footer);
		}
	}

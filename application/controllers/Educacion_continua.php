<p>En la era de la tecnología y la innovación, el aprendizaje práctico se ha convertido en una herramienta esencial para preparar a los estudiantes de secundaria y preparatoria para los desafíos del futuro. El Arduino® Education Student Kit es una puerta de entrada a este mundo, proporcionando una experiencia de aprendizaje interactiva y enriquecedora que fomenta la creatividad, el pensamiento crítico y las habilidades en STEM (Ciencia, Tecnología, Ingeniería y Matemáticas).</p>
<h3>¿Qué es el Arduino® Education Student Kit?</h3>
<blockquote>
  <i>
    <p>El Arduino® Education Student Kit es un paquete completo diseñado para introducir a los estudiantes en el fascinante mundo de la electrónica y la programación. Este kit incluye todo lo necesario para que los estudiantes comiencen a aprender de manera práctica y divertida, sin necesidad de experiencia previa.</p>
  </i>
</blockquote>
<h3>Ventajas de la Marca Arduino®</h3>
<p>Arduino es una marca reconocida mundialmente por su calidad y fiabilidad en productos de electrónica educativa. Utilizar productos originales de Arduino garantiza una experiencia de aprendizaje sin contratiempos, con componentes de alta calidad que aseguran un rendimiento óptimo y duradero. Además, al optar por productos originales, los usuarios tienen acceso a una amplia comunidad y soporte técnico, lo que facilita la resolución de dudas y problemas.</p>
<h3>Ventajas de Usar el Original</h3>
<p>Comprar productos originales de Arduino no solo garantiza la calidad, sino que también apoya el desarrollo continuo de nuevas tecnologías y recursos educativos. Los productos originales están diseñados y probados para cumplir con los más altos estándares, asegurando que los estudiantes puedan aprender de manera efectiva y segura.</p>
<h3>Proyectos que Puedes Realizar</h3>
<p>El Arduino® Education Student Kit permite a los estudiantes llevar a cabo una variedad de proyectos emocionantes y educativos. Algunos de los proyectos que se pueden realizar incluyen:</p>
<ul>
	<li>Construcción de Circuitos Básicos: Aprender los fundamentos de la electrónica creando circuitos simples.</li>
	<li>Programación de LEDs: Encender y apagar LEDs usando el lenguaje de programación Arduino.</li>
	<li>Sensores de Luz y Temperatura: Medir y responder a cambios en el entorno utilizando sensores.</li>
	<li>Control de Motores: Aprender a controlar motores y otros actuadores.</li>
</ul>
<p>Estos proyectos no solo enseñan habilidades técnicas, sino que también fomentan la creatividad y el pensamiento crítico, esenciales para cualquier carrera en STEM.</p>
<h3>Componentes del Kit</h3>
<p>El Arduino® Education Student Kit incluye una variedad de componentes que permiten realizar múltiples proyectos educativos. Algunos de los componentes clave son:</p>
<ul>
	<li>Placa Arduino Uno: El corazón del kit, donde se cargan y ejecutan los programas.</li>
	<li>Sensores: Incluye sensores de luz y temperatura.</li>
	<li>Actuadores: Motores y servomotores para proyectos de movimiento.</li>
	<li>LEDs y Resistencias: Componentes básicos para construir y experimentar con circuitos.</li>
	<li>Manual de Proyectos: Una guía detallada con instrucciones paso a paso para cada proyecto.</li>
</ul>
<p>El Arduino® Education Student Kit es una herramienta invaluable para profesores y estudiantes que desean explorar el mundo de la electrónica y la programación. Con su enfoque práctico y su alta calidad, este kit es ideal para introducir conceptos STEM de una manera interactiva y efectiva.</p>











<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Educacion_continua extends CI_Controller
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
		static $th_l_f = "l_fecha";
		//---------- VALORES ----------//
		static $var_1 = 1;
		static $var_12 = 12;
		static $var_14 = 14;
		static $var_15 = 15;
		static $var_16 = 16;
		static $DESC = "DESC";
		static $empty = "";
		static $equal = "=";
		static $controller = "nosotros";
		function __construct()
		{
			parent:: __construct();
		}
		//--------------- FUNCIÓN PRINCIPAL ---------------//
		public function index() {
		}
		public function diplomados() {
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
		$query_home['galeria'] = $this -> ugjm -> getAllWhere4Iqual($select, self::$tbl_g, self::$th_g_i, self::$var_12, self::$var_14, self::$var_15, self::$var_16);
		$select = "l_nombre, l_titulo, l_descripcion, l_fecha";
		$query_home['logros'] = $this -> ugjm -> __getAll($select, self::$tbl_l, self::$var_1, self::$th_l_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$th_l_f, self::$DESC, self::$empty, self::$empty, self::$empty);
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

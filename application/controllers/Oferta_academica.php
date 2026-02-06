<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Oferta_academica extends CI_Controller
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
		public function index($oferta_academica = NULL, $oferta_educativa = NULL) {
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
    if (!empty($oferta_academica)) {
      $select = "oa_id, oa_titulo, oa_descripcion, oa_url, oa_imagen, oa_imagen_alt, oa_banner";
      $query_home['oferta_academica'] = $this -> ugjm -> __getRow($select, self::$tbl_oa, self::$var_1, self::$th_oa_u, self::$equal, $oferta_academica, self::$th_oa_a, self::$empty, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
      if (!empty($query_home['oferta_academica'])) {
        if (!empty($oferta_educativa[0])) {
        	$select = "oe_id, oe_plan, oe_ciclos, oe_banner, oe_nombre, oe_url, oe_descripcion, oe_imagen, oe_objetivo, oe_leyenda, oe_perfil_ingreso, oe_perfil_ingresoIMG, oe_perfil_egresado, oe_perfil_egresadoIMG, oe_campo_laboral, oe_campo_laboralIMG, eo_inicioCiclo, oe_horarios, oe_plan_estudios, oe_plan_estudiosPDF";
					$query_home['oferta_educativa'] = $this -> ugjm -> __getRow($select, self::$tbl_oe, self::$var_2, self::$th_oe_u, self::$equal, $oferta_educativa[0], self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty);
					$select = "oe_id, oe_nombre, oe_url";
					$query_home['menu'] = $this -> ugjm -> __getAll($select, self::$tbl_oe, self::$var_2, self::$th_oe_oa, self::$equal, $query_home['oferta_academica'] -> oa_id, self::$th_oe_a, self::$equal, self::$var_1, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$empty, self::$th_oe_i, self::$DESC, self::$empty, self::$empty, self::$empty);
					$query_header['text_whatsapp'] = 'deseo%20saber%20más%20información%20sobre%20la%20oferta%20educativa%20de%20*'.$query_home['oferta_academica'] ->oa_titulo.'*%20en%20*'.$query_home['oferta_educativa'] -> oe_nombre.'*';
					//---------- HEADER ----------//
					$query_header['title'] = ucwords(mb_strtolower($query_home['oferta_academica'] -> oa_titulo, "UTF-8")).' en '.ucwords(mb_strtolower($query_home['oferta_educativa'] -> oe_nombre, "UTF-8")).' | Instituto Gauss Jordan';
					$query_header['descripcion'] = substr($query_home['oferta_educativa'] -> oe_objetivo, 0, 159).'...';
					$query_header['imagen_rrss'] = base_url().'images/oferta_educativa/'.$query_home['oferta_educativa'] -> oe_imagen;
        	switch ($oferta_academica) {
        		case 'cursos':
        			switch ($oferta_educativa[0]) {
        				case 'comipems':
        					// echo "<pre>"; print_r($oferta_academica); die(); echo "</pre>";
          				//---------- VIEWS ----------//
        					$this -> load -> view('main/header', $query_header);
          				$this -> load -> view('oferta_academica/cursos/comipems', $query_home);
          				$this -> load -> view('main/footer', $query_footer);
        					break;
        				case 'ingreso-ugj':
        					// echo "<pre>"; print_r($oferta_academica); die(); echo "</pre>";
          				//---------- VIEWS ----------//
        					$this -> load -> view('main/header', $query_header);
          				$this -> load -> view('oferta_academica/cursos/ingreso', $query_home);
          				$this -> load -> view('main/footer', $query_footer);
        					break;
        				case 'personalizado':
        					// echo "<pre>"; print_r($oferta_academica); die(); echo "</pre>";
          				//---------- VIEWS ----------//
        					$this -> load -> view('main/header', $query_header);
          				$this -> load -> view('oferta_academica/cursos/personalizado', $query_home);
          				$this -> load -> view('main/footer', $query_footer);
        					break;
        				default:
        					$this -> load -> view('main/header', $query_header);
		      				$this -> load -> view('oferta_academica/cursos/home', $query_home);
		      				$this -> load -> view('main/footer', $query_footer);
        					break;
        			}
        			break;
        		case 'bachilleratos':
        					// echo "<pre>"; print_r($query_home); die(); echo "</pre>";
        			// switch ($oferta_educativa[0]) {
        			// 	case 'bachillerato-en-administracion':
        			// 	$query_home["oferta_educativa"] -> text = "Aprende a gestionar recursos, optimizar procesos y tomar decisiones estratégicas para impulsar el crecimiento empresarial.";
        					// echo "<pre>"; print_r($query_home); die(); echo "</pre>";
          				//---------- VIEWS ----------//
        					$this -> load -> view('main/header', $query_header);
          				$this -> load -> view('oferta_academica/bachilleratos/home', $query_home);
          				$this -> load -> view('main/footer', $query_footer);
        			// 		break;        				
        			// 	default:
        			// 		redirect(base_url());
        			// 		exit();
        			// 		break;
        			// }
        			break;
      			case 'licenciaturas':
    					// echo "<pre>"; print_r($query_home); die(); echo "</pre>";
	      			// switch ($oferta_educativa[0]) {
	      			// 	case 'bachillerato-en-administracion':
	      			// 	$query_home["oferta_educativa"] -> text = "Aprende a gestionar recursos, optimizar procesos y tomar decisiones estratégicas para impulsar el crecimiento empresarial.";
	      					// echo "<pre>"; print_r($query_home); die(); echo "</pre>";
	        				//---------- VIEWS ----------//
	      					$this -> load -> view('main/header', $query_header);
	        				$this -> load -> view('oferta_academica/bachilleratos/home', $query_home);
	        				$this -> load -> view('main/footer', $query_footer);
	      			// 		break;        				
	      			// 	default:
	      			// 		redirect(base_url());
	      			// 		exit();
	      			// 		break;
	      			// }
        			break;
        		case 'diplomados':
      				$this -> load -> view('main/header', $query_header);
      				$this -> load -> view('oferta_academica/diplomados/home', $query_home);
      				$this -> load -> view('main/footer', $query_footer);
      				break;
        		default:
        			redirect(base_url());
        			exit();
        			break;
        	}
          // $this -> load -> view('main/header', $query_header);
          // $this -> load -> view('oferta_academica/oferta_educativa', $query_home);
          // $this -> load -> view('main/footer', $query_footer);
        } else {
        	// echo "<pre>"; print_r($query_home); die(); echo "</pre>";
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
      } else {
        redirect(base_url());
        exit();
      }
    } else {
        redirect(base_url());
        exit();
      }
		}
	}

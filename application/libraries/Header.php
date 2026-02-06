<?php defined('BASEPATH') OR exit('No direct script access allowed');
  class Header extends CI_Controller
  {
    function __construct()
    {
      /* $this  -> ci = & get_instance();*/
    }
    //--------------- FUNCIÓN PRINCIPAL ---------------//
    public function __Main($data = NULL)
    {
      $author = "Instituto Gauss Jordan";
      $type = "website";
      $imagen_rrss = base_url()."images/rrss/logo.webp";
      // $google = "";
      $facebook = "vuvzgg4hyl6ya8f6088icow9134sxn";
      $icono = base_url()."images/logo/ico.webp";
      // $hubspot = '';
      $tag = "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-P2BHJW8');</script>";
      $tag_iframe = '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P2BHJW8"height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
      // $fb_pixel = "";
      // $fb_pixel_img = '';
      $sweetalert = "//cdn.jsdelivr.net/npm/sweetalert2@11";
      $fontawesome = 'ee84617fc7';
      $style_main = '<link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/hover-min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/ugj_ccs_menu.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/ugj_ccs_home.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/ugj_ccs_nosotros.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/ugj_ccs_directorio.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/ugj_ccs_oferta_academica.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/ugj_ccs_horarios.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/ugj_ccs_contacto.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/ugj_ccs_footer.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <script src="https://unpkg.com/scrollreveal"></script>
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/main.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/responsive.min.css">
      ';
      return array($author, $type, $imagen_rrss, $facebook, $icono, $tag, $tag_iframe, $sweetalert, $fontawesome, $style_main);
      // return array($author, $type, $imagen_rrss, $google, $facebook, $icono, $hubspot, $tag, $tag_iframe, $fb_pixel, $fb_pixel_img, $sweetalert, $fontawesome, $style_main);
    }
    //--------------- FUNCIÓN KEYWORDS ---------------//
    public function __keywords($controller = NULL)
    {
      if (!empty($controller)) {
        switch ($controller) {
          case 'main':
            $keywords = "beca, instituto, ipn, incorporacion ipn, incorporados, incorporadas, escuelas";
            break;
          case 'nosotros':
            $keywords = "beca, instituto, ipn, incorporacion ipn, incorporados, incorporadas, escuelas";
            break;
          case 'egresados':
            $keywords = "";
            break;
          case 'directorio':
            $keywords = "";
            break;
          case 'oferta':
            $keywords = "";
            break;
          case 'becas':
            $keywords = "";
            break;
          case 'admision':
            $keywords = "";
            break;
          case 'alumnos':
            $keywords = "";
            break;
          case 'contacto':
            $keywords = "";
            break;
          case 'gracias':
            $keywords = "";
            break;
          case 'evaluaciones286':
            $keywords = "";
            break;
          case 'privacidad':
            $keywords = "";
            break;
          case 'cookies':
            $keywords = "";
            break;
          case '404':
          $keywords = "";
            break;
          default:
            $keywords = "";
            break;
        }
      } else {
        $keywords = "";
      }
      return $keywords;
    }
    //--------------- FUNCIÓN DESCRIPCIÓN ---------------//
    public function __descripcion($controller = NULL)
    {
      if (!empty($controller)) {
        switch ($controller) {
          case 'main':
            $descripcion = "Instituto Gauss Jordan. Bachilleratos y Licenciaturas incorporadas al IPN, SEP y UEMSTIS.";
            break;
          case 'nosotros':
            $descripcion = "Instituto Gauss Jordan. Bachilleratos y Licenciaturas incorporadas al IPN, SEP y UEMSTIS.";
            break;
          case 'directorio':
            $descripcion = "Instituto Gauss Jordan. Bachilleratos y Licenciaturas incorporadas al IPN, SEP y UEMSTIS.";
            break;
          case 'oferta':
            $descripcion = "";
            break;
          case 'becas':
            $descripcion = "Reconocemos el esfuerzo que es estudiar hoy en día, así como el talento de los jovenes en México. La Instituto Gauss Jordan cuenta con un amplio programa de becas de hasta el 70%.";
            break;
          case 'admision':
            $descripcion = "Ven y estudia en nuestro Bachillerato Tecnológico, contamos con planes de estudio incorporados al IPN y DGETI.";
            break;
          case 'alumnos':
            $descripcion = "";
            break;
          case 'contacto':
            $descripcion = "Ven y estudia en nuestro Bachillerato Tecnológico, contamos con planes de estudio incorporados al IPN y DGETI.";
            break;
          case 'gracias':
            $descripcion = "Ven y estudia en nuestro Bachillerato Tecnológico, contamos con planes de estudio incorporados al IPN y DGETI.";
            break;
          case 'evaluaciones286':
            $keywords = "El Acuerdo Secretarial 286 fue elaborado por la Secretaría de Educación Pública (SEP) en el año 2000, y es el mecanismo por cual se permite acreditar un nivel o grado académico, a través de la experiencia laboral o de forma autodidacta.";
            break;
          case 'privacidad':
            $descripcion = "Aviso de privacidad";
            break;
          case 'cookies':
            $descripcion = "Política de Cookies";
            break;
          case '404':
            $descripcion = "Error | Página no encontrada | Instituto Gauss Jordan";
            break;
          default:
            $descripcion = "";
            break;
        }
      } else {
        $descripcion = "";
      }
      return $descripcion;
    }
    //--------------- FUNCIÓN TITLE ---------------//
    public function __title($controller = NULL)
    {
      if (!empty($controller)) {
        switch ($controller) {
          case 'main':
            $title = "Instituto Gauss Jordan";
            break;
          case 'nosotros':
            $title = "Nosotros | Instituto Gauss Jordan";
            break;
          case 'directorio':
            $title = "Directorio | Instituto Gauss Jordan";
            break;
          case 'oferta':
            $title = "Oferta Academica | Instituto Gauss Jordan";
            break;
          case 'becas':
            $title = "Apoyos económicos | Instituto Gauss Jordan";
            break;
          case 'admision':
            $title = "Ven y estudia con nosotros | Instituto Gauss Jordan";
            break;
          case 'alumnos':
            $title = "Alumnos | Instituto Gauss Jordan";
            break;
          case 'contacto':
            $title = "Contacto | Instituto Gauss Jordan";
            break;
          case 'gracias':
            $title = "Mensaje enviado | Instituto Gauss Jordan";
            break;
          case 'evaluaciones286':
            $title = "Acuerdo Secretarial 286 | Instituto Gauss Jordan";
            break;
          case 'privacidad':
            $title = "Aviso de privacidad | Instituto Gauss Jordan";
            break;
          case 'cookies':
            $title = "Política de Cookies | Instituto Gauss Jordan";
            break;
          case '404':
            $title = "Error | Página no encontrada | Instituto Gauss Jordan";
            break;
          default:
            $title = "";
            break;
        }
      } else {
        $title = "";
      }
      return $title;
    }
    //--------------- FUNCIÓN IMAGEN ---------------//
    public function __imagen($controller = NULL)
    {
      if (!empty($controller)) {
        switch ($controller) {
          case 'main':
            $imagen = base_url()."images/rrss/logo.webp";
            break;
          case 'nosotros':
            $imagen = base_url()."images/rrss/nosotros.webp";
            break;
          case 'directorio':
            $imagen = base_url()."images/rrss/directorio.webp";
            break;
          case 'becas':
            $imagen = base_url()."images/rrss/becas.webp";
            break;
          case 'alumnos':
            $imagen = base_url()."images/rrss/";
            break;
          case 'contacto':
            $imagen = base_url()."images/rrss/contacto.webp";
            break;
          case 'gracias':
            $imagen = base_url()."images/rrss/gracias.webp";
            break;
          case 'evaluaciones286':
            $imagen = base_url()."images/rrss/logo.webp";
            break;
          case 'privacidad':
            $imagen = base_url()."images/rrss/privacidad.webp";
            break;
          case 'cookies':
            $imagen = base_url()."images/rrss/cookies.webp";
            break;
          case '404':
            $imagen = base_url()."images/rrss/404.webp";
            break;
          default:
            $imagen = base_url()."images/rrss/";
            break;
        }
      } else {
        $imagen = base_url()."images/rrss/logo.webp";
      }
      return $imagen;
    }
    //--------------- FUNCIÓN CSS ---------------//
    public function __css($controller = NULL)
    {
      if (!empty($controller)) {
        switch ($controller) {
          case 'main':
            $css = '';
            break;
          case 'nosotros':
            $css = '<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>';
            break;
          case 'egresados':
            $css = '';
            break;
          case 'directorio':
            $css = '';
            break;
          case 'oferta':
            $css = '';
            break;
          case 'becas':
            $css = '
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/color.min.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/selectric.min.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/jquery.sidr.dark.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/magnific-popup.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/fullcalendar.min.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/prettyPhoto.min.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/jquery.bxslider.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/typography.min.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/shortcodes.min.css">
            <link rel="stylesheet" type="text/css" media="screen" href="'.base_url().'css/plugins/hover-min.css">';
            break;
          case 'admision':
            $css = '';
            break;
          case 'alumnos':
            $css = '';
            break;
          case 'contacto':
            $css = '';
            break;
          case 'gracias':
            $css = '';
            break;
          case 'evaluaciones286':
            $css = '';
            break;
          case 'privacidad':
            $css = '';
            break;
          case 'cookies':
            $css = '';
            break;
          case '404':
            $css = '';
            break;
          default:
            $css = '';
            break;
        }
      } else {
        $css = '';
      }
      return $css;
    }
    //--------------- FUNCIÓN JS ---------------//
    public function __js($controller = NULL)
    {
      if (!empty($controller)) {
        switch ($controller) {
          case 'main':
            $js = '';
            break;
          case 'nosotros':
            $js = '<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
            <script>
              var swiper = new Swiper(".mySwiper", {navigation: {nextEl: ".swiper-button-next",prevEl: ".swiper-button-prev",},});
            </script>';
            break;
          case 'egresados':
            $js = '';
            break;
          case 'directorio':
            $js = '';
            break;
          case 'oferta':
            $js = '';
            break;
          case 'becas':
            $js = '';
            break;
          case 'alumnos':
            $js = '';
            break;
          case 'contacto':
            $js = '';
            break;
          case 'gracias':
            $js = '';
            break;
          case 'evaluaciones286':
            $js = '';
            break;
          case 'privacidad':
            $js = '';
            break;
          case 'cookies':
            $js = '';
            break;
          case '404':
            $js = '';
            break;
          default:
            $js = '';
            break;
        }
      } else {
        $js = '';
      }
      return $js;
    }
  }

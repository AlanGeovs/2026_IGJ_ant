<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es" lang="es">
  <head>
    <meta charset="utf-8"/>
    <title><?=(!empty($title))?$title:''?></title>
    <meta name="author" content="<?=(!empty($author))?$author:''?>"/>
    <meta name="owner" content="<?=(!empty($author))?$author:''?>"/>
    <meta name="description" lang="es-MX" content="<?=(!empty($descripcion))?$descripcion:''?>"/>
    <meta name="keywords" content="<?=(!empty($keywords))?$keywords:''?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta property="og:title" content="<?=(!empty($title))?$title:''?>"/>
    <meta property="og:type" content="<?=(!empty($type))?$type:''?>"/>
    <meta property="og:description" content="<?=(!empty($descripcion))?$descripcion:''?>"/>
    <meta property="og:image" content="<?=(!empty($imagen))?$imagen:''?>"/>
    <link rel="image_src" type="image/webp" href="<?=(!empty($imagen_rrss))?$imagen_rrss:''?>" title="<?=(!empty($author))?$author:''?>"/>
    <meta property="og:url" content="<?=base_url()?>"/>
    <meta name="robots" content="index,follow"/>
    <meta name="google-site-verification" content="<?=(!empty($google))?$google:''?>"/>
    <meta name="facebook-domain-verification" content="<?=(!empty($facebook))?$facebook:''?>"/>
    <link rel="canonical" href="<?=base_url()?>"/>
    <link rel="shortcut icon" type="image/ico" href="<?=(!empty($icono))?$icono:''?>"/>
    <script src="<?=(!empty($sweetalert))?$sweetalert:''?>"></script>
    <script src="https://kit.fontawesome.com/<?=(!empty($fontawesome))?$fontawesome:''?>.js" crossorigin="anonymous"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?=(!empty($style_main))?$style_main:''?>
    <?=(!empty($css))?$css:''?>
    <style>
			.ugj_label_beca { color: #fff !important; }
		</style>
    <?php $base_url = base_url();
      if ($base_url != "http://192.168.30.177/gaussjordan.edu.mx/") { ?>
        <!-- Google Tag Manager -->
        <?=(!empty($tag))?$tag:''?>
        <!-- End Google Tag Manager -->
      <?php } else {} ?>
  </head>
  <body class="ugj_fondo_backgruound">
    <?php if ($base_url != "http://192.168.30.177/gaussjordan.edu.mx/") { ?>
      <?=(!empty($tag_iframe))?$tag_iframe:''?>
    <?php } else {} ?>
    <!-- header -->
    <!-- End header -->
    <!-- home -->
    <div class="contanier">
      <div class="row">
        <div class="col-md-7 col-xs-12" style="padding: 1% 1% 3% 10%; background-color:rgba(0, 0, 0, 0.5);">
          <h2 style="color: #fff !important; margin-bottom: 2%; font-weight:bold;" class="text-center"> Alumnos del Instituto </h2>
          <p class="ugj_text_left_white"> Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt </p>
          <hr style="border: 1px solid #124a77; background-color:#124a77; height: 5px;" width="60%">
          <p class="ugj_text_left_white"> Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
          <form class="" action="index.html" method="post">
            <div class="row" style="margin:2% 0%;">
              <div class="col-md-4 col-sm-12">
                <div class="form-group">
                  <label for="apellidop" class="ugj_label_beca"> Apellido paterno </label>
                  <input type="text" class="form-control" id="apellidop" placeholder="Ingrese su apellido paterno">
                </div>
              </div>
              <div class="col-md-4 col-sm-12">
                <div class="form-group">
                  <label for="apellidom" class="ugj_label_beca"> Apellido materno </label>
                  <input type="text" class="form-control" id="apellidom" placeholder="Ingrese su apellido materno">
                </div>
              </div>
              <div class="col-md-4 col-sm-12">
                <div class="form-group">
                  <label for="nombre" class="ugj_label_beca"> Nombre(s) </label>
                  <input type="text" class="form-control" id="nombre" placeholder="Ingrese su nombre(s)">
                </div>
              </div>
            </div>
            <div class="row" style="margin:2% 0%;">
              <div class="col-md-3 col-sm-12">
                <div class="form-group">
                  <label for="telefono" class="ugj_label_beca"> Teléfono </label>
                  <input type="text" class="form-control" id="telefono" placeholder="Ingrese su teléfono a 10 digitos">
                </div>
              </div>
              <div class="col-md-3 col-sm-12">
                <div class="form-group">
                  <label for="email" class="ugj_label_beca"> Email </label>
                  <input type="text" class="form-control" id="email" placeholder="Ingrese su email">
                </div>
              </div>
              <div class="col-md-3 col-sm-12">
                <div class="form-group">
                  <label for="carrera" class="ugj_label_beca"> Carrera de interes </label>
                  <input type="text" class="form-control" id="carrera" placeholder="Ingrese su apellido materno">
                </div>
              </div>
              <div class="col-md-3 col-sm-12">
                <div class="form-group">
                  <label for="promedio" class="ugj_label_beca"> Promedio </label>
                  <input type="text" class="form-control" id="promedio" placeholder="Ingrese su promedio">
                </div>
              </div>
            </div>
            <div class="row" style="margin:2% 0%;">
              <div class="col-md-12 col-xs-12">
                <span> </span>
              </div>
            </div>
            <div class="row" style="margin:2% 0%;">
              <div class="col-md-12 col-xs-12">
                <input type="submit" name="" value="Comenzar a calcular" class="btn-block" style="border: 1px solid #124a77; color: #124a77; padding:2% 3%; font-size:20px; background-color: inherit;">
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="aviso-cookies" id="aviso-cookies">
      <img class="galleta" src="<?=base_url()?>images/iconos/cookie.webp" alt="Aviso de Cookies">
      <h3 class="titulo-cookies">Cookies</h3>
      <p class="text-cookies">Utilizamos cookies propias y de terceros para mejorar nuestros servicios.</p>
      <button class="btn-cookies eduR" id="btn-cookies">De acuerdo</button>
      <a class="link-cookies eduR" href="<?=base_url()?>cookies" target="_blank">Aviso de Cookies</a>
    </div>
    <div class="ctn-aviso-cookies" id="ctn-aviso-cookies"></div>
    <!-- End footer -->
    <!-- plugins js -->
    <?=(!empty($js))?$js:""?>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery.min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/plugin.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery.bxslider.min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery.magnific-popup.min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/owl.carousel.min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery.prettyPhoto.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery-filterable.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery.accordion.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/waypoints-min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery.vticker.min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery.sidr.min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/jquery.cookie.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/custom.js"></script>
    <script type="text/javascript" src="<?=base_url()?>js/plugins/main.js"></script>
    <!-- js personalizados -->
    <script defer type="text/javascript" src="<?=base_url()?>js/main.js"></script>
  </body>
</html>

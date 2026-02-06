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
    <meta property="og:image" content="<?=(!empty($imagen_rrss))?$imagen_rrss:''?>"/>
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
    <?php $base_url = base_url();
      if ($base_url != "http://192.168.1.73/gaussjordan.edu.mx/") { ?>
        <!-- Google Tag Manager -->
        <?=(!empty($tag))?$tag:''?>
        <!-- End Google Tag Manager -->
      <?php } else {} ?>
      
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '2172063469594437');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=2172063469594437&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
  </head>
  <body>
    <?php if ($base_url != "http://192.168.1.73/gaussjordan.edu.mx/") { ?>
      <?=(!empty($tag_iframe))?$tag_iframe:''?>
      <div id="fb-root"></div>
      <script>
      window.fbAsyncInit = function() {
        FB.init({
          xfbml            : true,
          version          : 'v10.0'
        });
      };

      (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/es_LA/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));</script>
      <div class="fb-customerchat" attribution="install_email" page_id="188327301241555"></div>
    <?php } else {} ?>
    <a id="gj_io" href="https://wa.me/525532078759?text=Hola%20*Instituto%20Gauss%20Jordan*%20<?=(!empty($text_whatsapp))?$text_whatsapp:''?>" class="btn_wh" data-toggle="tooltip" title="Contáctanos por WhatsApp" data-placement="right" target="_blank"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
    <div class="kode_wrapper">
      <div class="modal fade bd-example-modal-lg" id="rvoe_sep" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fas fa-times"></i></button>
          <div class="modal-content">
            <div class="user-box">
              <h4 class="ugj_title_bb_doble_center">Reconocimiento de Validez Oficial de Estudios</h4>
              <div class="row">
                <div class="col-md-12">
                  <img class="img-responsive2" src="<?=base_url()?>images/popup/ugj_pop_rvoe_sep.Webp" alt="Reconocimiento de Validez Oficial de Estudios SEP" title="Reconocimiento de Validez Oficial de Estudios SEP">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal fade bd-example-modal-lg" id="rvoe_uemstis" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fas fa-times"></i></button>
          <div class="modal-content">
            <div class="user-box">
              <h4 class="ugj_title_bb_doble_center">Reconocimiento de Validez Oficial de Estudios</h4>
              <div class="row">
                <div class="col-md-12">
                  <img class="img-responsive2" src="<?=base_url()?>images/popup/ugj_pop_rvoe_dgeti.Webp" alt="Reconocimiento de Validez Oficial de Estudios DGETI" title="Reconocimiento de Validez Oficial de Estudios DGETI">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- <div class="popup gee-popup">
        <div class="popup-inner">
          <a class="close-button popup-close-button"> &times; </a>
          <div class="popup-header">
            <h3 class="popup-title"></h3>
          </div>
          <p class="paragraph" ></p>
          <div class="user-content"></div>
          <button class="btn btn-info btn-block btn-lg"></button>
        </div>
      </div> -->
      <!-- header -->
      <header id="header_2">
        <div class="top_poli">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-6 col-sm-6 col-xs-12">
                <?php if (!empty($instituciones)){
                  foreach ($instituciones as $instituion){
                    if ($instituion -> i_id == 1) { ?>
                      <div class="lng_wrap">
                        <div class="dropdown">
                          <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <?=$instituion -> i_institucion?>
                            <span class="caret"></span>
                          </button>
                          <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                            <?php if (!empty($oferta_educativa)){
                              foreach ($oferta_educativa as $oferta) {
                                if ($oferta -> oe_institucion == 1) { ?>
                                  <li>
                                    <!-- <a data-toggle="modal" href="<?=$oferta -> oe_url?>" class="dropdown-item"> -->
                                    <a href="<?=base_url()?>oferta_academica/<?=(!empty($oferta -> oe_oferta_academica) && $oferta -> oe_oferta_academica == 1)?"bachilleratos/":"licenciaturas/"?><?=$oferta -> oe_url?>" data-toggle="modal" class="dropdown-item" title="<?=(!empty($oferta -> oe_oferta_academica) && $oferta -> oe_oferta_academica == 1)?"Bachillerato en ":"Licenciatura en "?><?=$oferta -> oe_nombre?>">
                                      <?=(!empty($oferta -> oe_oferta_academica) && $oferta -> oe_oferta_academica == 1)?"Bachillerato en ":"Licenciatura en "?><?=$oferta -> oe_nombre?>
                                    </a>
                                  </li>
                                <?php }
                              }
                            } ?>
                          </ul>
                        </div>
                      </div>
                    <?php }
                    elseif ($instituion -> i_id == 2) { ?>
                      <div class="lng_wrap">
                        <div class="dropdown">
                          <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <?=$instituion -> i_institucion?>
                            <span class="caret"></span>
                          </button>
                          <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                            <?php if (!empty($oferta_educativa)){
                              foreach ($oferta_educativa as $oferta) {
                                if ($oferta -> oe_institucion == 2) { ?>
                                  <li>
                                    <!-- <a data-toggle="modal" href="<?=$oferta -> oe_url?>" class="dropdown-item"> -->
                                    <a href="<?=base_url()?>oferta_academica/<?=(!empty($oferta -> oe_oferta_academica) && $oferta -> oe_oferta_academica == 1)?"bachilleratos/":"licenciaturas/"?><?=$oferta -> oe_url?>" data-toggle="modal" class="dropdown-item" title="<?=(!empty($oferta -> oe_oferta_academica) && $oferta -> oe_oferta_academica == 1)?"Bachillerato en ":"Licenciatura en "?><?=$oferta -> oe_nombre?>">
                                      <?=(!empty($oferta -> oe_oferta_academica) && $oferta -> oe_oferta_academica == 1)?"Bachillerato en ":"Licenciatura en "?><?=$oferta -> oe_nombre?>
                                    </a>
                                  </li>
                                <?php }
                              }
                            } ?>
                          </ul>
                        </div>
                      </div>
                    <?php }
                    elseif ($instituion -> i_id == 3) { ?>
                      <div class="lng_wrap">
                        <div class="dropdown">
                          <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <?=$instituion -> i_institucion?>
                            <span class="caret"></span>
                          </button>
                          <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                            <?php if (!empty($oferta_educativa)){
                              foreach ($oferta_educativa as $oferta) {
                                if ($oferta -> oe_institucion == 3) { ?>
                                  <li>
                                    <!-- <a data-toggle="modal" href="<?=$oferta -> oe_url?>" class="dropdown-item"> -->
                                    <a href="<?=base_url()?>oferta_academica/<?=(!empty($oferta -> oe_oferta_academica) && $oferta -> oe_oferta_academica == 1)?"bachilleratos/":"licenciaturas/"?><?=$oferta -> oe_url?>" data-toggle="modal" class="dropdown-item" title="<?=$oferta -> oe_nombre?>">
                                      <?=$oferta -> oe_nombre?>
                                    </a>
                                  </li>
                                <?php }
                              }
                            } ?>
                          </ul>
                        </div>
                      </div>
                    <?php }
                    elseif ($instituion -> i_id == 4) { ?>
                      <div class="lng_wrap">
                        <div class="dropdown">
                          <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <?=$instituion -> i_institucion?>
                            <span class="caret"></span>
                          </button>
                          <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                            <li>
                              <a data-toggle="modal" href="https://www.ipn.mx/seacademica/revalidacion/rvoe/plantelrvoe.html" target="_blank" class="dropdown-item" title="RVOE IPN">RVOE IPN</a>
                            </li>
                            <li>
                              <!-- <a data-toggle="modal" href="#rvoe_sep" class="dropdown-item">RVOE SEP</a> -->
                              <a href="https://sirvoes.sep.gob.mx/sirvoes/mvc/consultas" target="_blank" class="dropdown-item" title="RVOE SEP">RVOE SEP</a>
                            </li>
                            <li>
                              <a href="https://sirvoems.sep.gob.mx/sirvoems/RedirectCustomCNT;jsessionid=bf27790757781b72d143a9e1c69a?method=index" target="_blank" class="dropdown-item" title="RVOE DGETI">RVOE DGETI</a>
                              <!-- <a data-toggle="modal" href="#rvoe_uemstis" class="dropdown-item">RVOE DGETI</a> -->
                            </li>
                          </ul>
                        </div>
                      </div>
                    <?php }
                    else { }
                  }
                } ?>
              </div>
              <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="menu-logos">
                  <!-- <div class="img-left"> -->
                    <a href="<?=base_url()?>">
                      <img src="<?=base_url()?>images/logo/logo.webp" class="gj_img_logo ugjR" alt="Instituto Gauss Jordan | Logo" title="Instituto Gauss Jordan | Logo">
                    </a>
                  <!-- </div> -->
                  <!-- <div class="img-right"> -->
                    <a href="https://www.ipn.mx/" target="_blank">
                      <img src="<?=base_url()?>images/logo/ipn_white.webp" class="gj_img_logo ugjR" alt="Instituto Politécnico Nacional" title="Instituto Politécnico Nacional">
                    </a>
                  <!-- </div> -->
                </div>
              </div>
            </div>
            <!-- <div class="row">
              <div class="col-md-7">
                <div class="lng_wrap ugj_ctn_social">
                  <a href="https://www.facebook.com/InstitutoGaussJordan" target="_blank" class="lng_wrap_socials">
                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                  </a>
                  <a href="https://www.instagram.com/institutogaussjordan/" target="_blank" class="lng_wrap_socials">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                  </a>
                  <a href="https://twitter.com/iecagaussjordan" target="_blank" class="lng_wrap_socials">
                    <i class="fab fa-twitter" aria-hidden="true"></i>
                  </a>
                  <a href="https://www.youtube.com/c/IECAGaussJordanDF" target="_blank" class="lng_wrap_socials">
                    <i class="fab fa-youtube" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div> -->
          </div>
        </div>
        <div class="kode_navigation" id="header">
          <div id="mobile-header">
            <div class="ugj_menu_mobile">
              <a id="responsive-menu-button" href="#sidr-main" title="Menú"><i class="fa fa-bars"></i></a>
            </div>
          </div>
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-1 col-sm-6 col-xs-6 col-pd-0">
                <div class="logo_wrap text-center">
                  <a href="<?=base_url()?>" title="Instituto Gauss Jordan | Logo">
                    <img src="<?=base_url()?>images/logo/ugj.webp" class="ugj_logo ugjR" alt="Instituto Gauss Jordan | Logo" title="Instituto Gauss Jordan | Logo">
                  </a>
                </div>
              </div>
              <!-- <div class="col-md-2 col-sm-6 col-xs-6">
                <div class="logo_wrap text-center">
                  <a href="<?=base_url()?>">
                    <img src="<?=base_url()?>images/logo/ugj.webp" alt="Instituto Gauss Jordan | Logo" class="gj_img_logo">
                  </a>
                </div>
              </div> -->
              <!-- <div class="col-md-3">
                <div class="row">
                  <div class="col-md-6">
                    <div class="logo_wrap">
                      <a href="<?=base_url()?>inscripcion-online" class="gj_a_io text-center">
                        <img src="<?=base_url()?>images/header/ugj_hea_io.Webp" alt="Instituto Gauss Jordan | Inscripcion online" id="gj_img_io" class="gj_img_io" onmouseover="gjChangeIo()" onmouseout="gjNoChangeIo()">
                      </a>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="logo_wrap">
                      <a href="<?=base_url()?>reinscripcion-online" class="gj_a_io text-center">
                        <img src="<?=base_url()?>images/header/ugj_hea_ro.Webp" alt="Instituto Gauss Jordan | Renscripcion online" id="gj_img_ro" class="gj_img_io" onmouseover="gjChangeRo()" onmouseout="gjNoChangeRo()">
                      </a>
                    </div>
                  </div>
                </div>
              </div> -->
              <div class="col-md-11 col-sm-12 col-xs-6 col-pd-0">
                <div class="nav_2 text-left" id="navigation">
                  <ul>
                    <?php if (!empty($menu)){
                      foreach ($menu as $row){ ?>
                        <li>
                          <a href="<?=base_url().$row -> m_url?>" class="hvr-underline-from-center ugjR" title="<?=ucfirst(mb_strtolower($row -> m_menu, "UTF-8"))?>"><?=ucfirst(mb_strtolower($row -> m_menu, "UTF-8"))?></a>
                          <?php if ($row -> m_submenu == 1){ ?>
                            <ul>
                              <?php if (!empty($submenu)){
                                foreach ($submenu as $sub){
                                  if ($sub -> sm_menu == $row -> m_id) { ?>
                                    <li class="dropdown-submenu">
                                      <a href="<?=base_url().$sub -> sm_ruta?>" class="dropdown-toggle ugjR" title="<?=ucfirst(mb_strtolower($sub -> sm_submenu, "UTF-8"))?>"><?=ucfirst(mb_strtolower($sub -> sm_submenu, "UTF-8"))?></a>
                                    </li>
                                  <?php }
                                }
                              } ?>
                            </ul>
                          <?php } ?>
                        </li>
                      <?php }
                    } ?>
                  </ul>
                </div>
              </div>
              <!-- <div class="col-md-1 col-sm-6 col-xs-6 col-pd-0">
                <div id="ugj_logo_ipn" class="logo_wrap logo_wrap_poli_0 transition-all text-center">
                  <a href="http://www.ipn.mx" target="_blank">
                    <img src="<?=base_url()?>images/logo/ipn.webp" alt="Instituto Politécnico Nacional" class="ugj_logo ugjR">
                  </a>
                </div>
              </div> -->
            </div>
          </div>
        </div>
        <!-- <div class="btn-float">
          <ul>
            <li class="ugj_io">
              <a id="ugj_io" href="#">Inscripción online<i class="far fa-file" aria-hidden="true"></i></a>
            </li>
            <li class="ugj_ro">
              <a id="ugj_ro" href="#">Re-inscripción online<i class="fas fa-paperclip" aria-hidden="true"></i></a>
            </li>
            <li class="ugj_wh">
              <a id="ugj_wh" href="https://wa.me/525532078759?text=Me%20gustaría%20saber%20más%20sobre%20Gauss%20Jordan" target="_blank">WhatsApp<i class="fab fa-whatsapp" aria-hidden="true"></i></a>
            </li>
          </ul>
        </div> -->
      </header>
      <!-- End header -->
      <!-- home -->

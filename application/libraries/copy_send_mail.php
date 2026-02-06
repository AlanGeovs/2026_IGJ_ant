<?php defined('BASEPATH') OR exit('No direct script access allowed');
  // ini_set('allow_url_include','1');
  // include_once ($_SERVER['DOCUMENT_ROOT'].'/application/libraries/vendor/autoload.php');
  require 'vendor/autoload.php';
  class Send_mail{
    public function __construct() {
      // $this -> ci = & get_instance();
    }
    //--------------- FUNCIÓN DEL CUERPO DEL MAIL CON LOS DATOS DEL CLIENTE ---------------//
    public function __send_mail_contact($library_send_email = NULL)
    { // CUERPO DEL MAIL
      $txtbody = '<!DOCTYPE html>
        <html lang="es">
          <head>
            <title>Email de Contacto | Instituto Gauss Jordan</title>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
            <style media="screen">
              body{font-family: "Open Sans", sans-serif; color: #333; height: 100%;margin: 0;padding: 0;width: 100%;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #f2f2f2}
              body a, body a:hover{text-decoration: none}
              body a:focus, a:hover{text-decoration: none}
              h3, h1{color: #124a77}
              .title{color: #124a77; font-weight: bold}
              .text-center{text-align: center}
              table{border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td.td_main{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;height: 100%;margin: 0;padding: 0;width: 100%;border-top: 0}
              td.td_img{padding:1% 0; text-align: center;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; background-color: #fff}
              td.td_body, td.td_footer{padding: 1% 10%}
              td.td_copy{padding: 1% 10%; background-color: #124a77; color: #fff; font-size:10px}
              hr{border: 1px #000 dashed}
              tr.tr_productos td{padding: 0 2% 2% 2%}
              .btn_wh{color: #67b065}
              td.td_productos_imagen img, .banner{padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic}
              .banner{height:200px}
              td.td_productos_text h3{text-align: center}
              td.td_btn{padding: 3% 0}
              .btn-vermas{background-color: #124a77; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #fff; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              .btn-vermas:hover{background-color: #fff; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #124a77; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              td.td_footer p{font-size: 11px}
            </style>
          </head>
          <body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" style="">
            <center>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
              <table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" style="height: 100%;margin: 3% 0;padding: 0;width: 100%">
                <tr>
                  <td align="center" valign="top" class="td_main">
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                      <tr>
                        <td align="center" valign="top">
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                          <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f2f2f2;border-top: 1px none;border-bottom: 10px none #000000;">
                            <tr>
                              <td align="center" valign="top">
                                <!-- ------------------------------------------------------------------------ header ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top" class="td_img">
                                              <img align="center" alt="Instituto Gauss Jordan" src="https://gaussjordan.edu.mx/images/logo/ugj.webp" width="100%" style="max-width: 60px;padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end header ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ banner ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top">
                                              <img align="center" class="banner" src="https://gaussjordan.edu.mx/images/banners/gracias.webp" width="100%" alt="Banner">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end banner ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ body ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                        <tbody>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3>Hola Instituto Gauss Jordan</h3>
                                              <p>Buen día. </p>
                                              <p>Tenemos información de un posible Alumno.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                          <td align="left" valign="top" class="td_body">
                                            <p> <span class="title">Nombre Completo:</span> '.$library_send_email["ma_nombre"].'</p>
                                            <p> <span class="title">Correo electrónico:</span> '.$library_send_email["ma_email"].'</p>
                                            <p> <span class="title">Número de Teléfono:</span> '.$library_send_email["ma_telefono"].'</p>
                                            <p> <span class="title">¿Cómo te enteraste de nosotros?:</span> '.$library_send_email["ma_medio"].'</p>
                                            <p> <span class="title">Comentarios:</span> '.$library_send_email["ma_comentario"].'</p>
                                          </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3 class="text-center">Síguenos</h3>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                                <tr>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.facebook.com/InstitutoGaussJordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/facebook.webp" alt="Facebook"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.instagram.com/universidadgaussjordan/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/instagram.webp" alt="Instagram"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.linkedin.com/in/universidadgaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/linkedin.webp" alt="Linkedin"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.youtube.com/channel/UCFF07ywEcFD-23CbyEbloeg" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/youtube.webp" alt="Youtube"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*+" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/whatsapp.webp" alt="Whatsapp"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://twitter.com/iecagaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/twitter.webp" alt="Twitter"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://gaussjordan.edu.mx/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/internet.webp" alt="Website"></a>
                                                  </td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_footer">
                                              <p>Si no reconoce este correo o si no quieres recibir estos correos electrónicos de Instituto Gauss Jordan en el futuro, favor de avisar al remitente. <br/><br/> Sus datos son tratados por Instituto Gauss Jordan para remitirle comunicaciones comerciales de su interés. Instituto Gauss Jordan no tiene previsto realizar ninguna cesión de sus datos. La base legitimadora del tratamiento es su consentimiento, el cumplimiento de la relación contractual y el interés legítimo. Para más información acceda a nuestra política de privacidad.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_copy">
                                              <p>©2022. Todos los derechos reservados.</p>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end body ---------------------------------------------------------------------------------------- -->
                              </td>
                            </tr>
                          </table>
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                        </td>
                      </tr>
                    </table>
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                  </td>
                </tr>
              </table>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
            </center>
          </body>
        </html>';
      $datosMail['username'] = $library_send_email['e_username']; // MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['pass'] = $library_send_email['e_pass']; // PASSWORD DEL MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['to_name'] = 'Instituto Gauss Jordan'; // PARA: | NOMBRE
      $datosMail['to_mail'] = 'contacto@gaussjordan.edu.mx'; // PARA: | MAIL
      $datosMail['subject'] = 'Correo del website | Contacto'; // ASUNTO:
      $datosMail['txtbody'] = $txtbody; // CUERPO:
      $datosMail['doc'] = 0; //ADJUNTO
      $this -> __index_mail($datosMail);
    }
    public function __send_mail_robot_contact($library_send_email = NULL)
    { // CUERPO DEL MAIL
      $txtbody = '<!DOCTYPE html>
        <html lang="es">
          <head>
            <title>Email de Contacto | Instituto Gauss Jordan</title>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
            <style media="screen">
              body{font-family: "Open Sans", sans-serif; color: #333; height: 100%;margin: 0;padding: 0;width: 100%;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #f2f2f2}
              body a, body a:hover{text-decoration: none}
              body a:focus, a:hover{text-decoration: none}
              h3, h1{color: #124a77}
              .title{color: #124a77; font-weight: bold}
              .text-center{text-align: center}
              table{border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td.td_main{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;height: 100%;margin: 0;padding: 0;width: 100%;border-top: 0}
              td.td_img{padding:1% 0; text-align: center;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; background-color: #fff}
              td.td_body, td.td_footer{padding: 1% 10%}
              td.td_copy{padding: 1% 10%; background-color: #124a77; color: #fff; font-size:10px}
              hr{border: 1px #000 dashed}
              tr.tr_productos td{padding: 0 2% 2% 2%}
              .btn_wh{color: #67b065}
              td.td_productos_imagen img, .banner{padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic}
              .banner{height:200px}
              td.td_productos_text h3{text-align: center}
              td.td_btn{padding: 3% 0}
              .btn-vermas{background-color: #124a77; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #fff; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              .btn-vermas:hover{background-color: #fff; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #124a77; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              td.td_footer p{font-size: 11px}
            </style>
          </head>
          <body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" style="">
            <center>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
              <table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" style="height: 100%;margin: 3% 0;padding: 0;width: 100%">
                <tr>
                  <td align="center" valign="top" class="td_main">
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                      <tr>
                        <td align="center" valign="top">
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                          <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f2f2f2;border-top: 1px none;border-bottom: 10px none #000000;">
                            <tr>
                              <td align="center" valign="top">
                                <!-- ------------------------------------------------------------------------ header ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top" class="td_img">
                                              <img align="center" alt="Instituto Gauss Jordan" src="https://gaussjordan.edu.mx/images/logo/ugj.webp" width="100%" style="max-width: 60px;padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end header ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ banner ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top">
                                              <img align="center" class="banner" src="https://gaussjordan.edu.mx/images/banners/gracias.webp" width="100%" alt="Banner">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end banner ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ body ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                        <tbody>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3>Hola buen día.</h3>
                                              <p>'.$library_send_email['ma_nombre'].' gracias por tus comentarios <br/> <br/>Tan pronto nos sea posible un ejecutivo te contactará.</p>
                                              <p>También te damos la opción de contactarnos por <b>WhatsApp</b> dando clic <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*.+Mi+nombre+es+*'.$library_send_email['ma_nombre'].'*+y+quisiera+saber+más+información+" target="_blank">aquí</a>.
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3 class="text-center">Síguenos</h3>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                                <tr>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.facebook.com/InstitutoGaussJordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/facebook.webp" alt="Facebook"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.instagram.com/universidadgaussjordan/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/instagram.webp" alt="Instagram"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.linkedin.com/in/universidadgaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/linkedin.webp" alt="Linkedin"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.youtube.com/channel/UCFF07ywEcFD-23CbyEbloeg" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/youtube.webp" alt="Youtube"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*+" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/whatsapp.webp" alt="Whatsapp"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://twitter.com/iecagaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/twitter.webp" alt="Twitter"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://gaussjordan.edu.mx/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/internet.webp" alt="Website"></a>
                                                  </td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_footer">
                                              <p>Si no reconoce este correo o si no quieres recibir estos correos electrónicos de Instituto Gauss Jordan en el futuro, favor de avisar al remitente. <br/><br/> Sus datos son tratados por Instituto Gauss Jordan para remitirle comunicaciones comerciales de su interés. Instituto Gauss Jordan no tiene previsto realizar ninguna cesión de sus datos. La base legitimadora del tratamiento es su consentimiento, el cumplimiento de la relación contractual y el interés legítimo. Para más información acceda a nuestra política de privacidad.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_copy">
                                              <p>©2022. Todos los derechos reservados.</p>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end body ---------------------------------------------------------------------------------------- -->
                              </td>
                            </tr>
                          </table>
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                        </td>
                      </tr>
                    </table>
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                  </td>
                </tr>
              </table>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
            </center>
          </body>
        </html>';
      $datosMail['username'] = $library_send_email['e_username']; // MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['pass'] = $library_send_email['e_pass']; // PASSWORD DEL MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['to_name'] = $library_send_email['ma_nombre']; // PARA: | NOMBRE
      $datosMail['to_mail'] = $library_send_email['ma_email']; // PARA: | MAIL
      $datosMail['subject'] = 'Gracias por interesarte en la Instituto Gauss Jordan'; // ASUNTO:
      $datosMail['txtbody'] = $txtbody; //CUERPO:
      $datosMail['doc'] = 0; //ADJUNTO
      $this -> __index_mail($datosMail);
    }
    //--------------- FUNCIÓN DEL CUERPO DEL MAIL DE NUEVO INGRESO ---------------//
    public function __send_mail_nuevo_ingreso($library_send_email = NULL)
    { // CUERPO DEL MAIL
      $txtbody = '<!DOCTYPE html>
        <html lang="es">
          <head>
            <title>Email de Contacto | Instituto Gauss Jordan</title>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
            <style media="screen">
              body{font-family: "Open Sans", sans-serif; color: #333; height: 100%;margin: 0;padding: 0;width: 100%;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #f2f2f2}
              body a, body a:hover{text-decoration: none}
              body a:focus, a:hover{text-decoration: none}
              h3, h1{color: #124a77}
              .title{color: #124a77; font-weight: bold}
              .text-center{text-align: center}
              table{border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td.td_main{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;height: 100%;margin: 0;padding: 0;width: 100%;border-top: 0}
              td.td_img{padding:1% 0; text-align: center;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; background-color: #fff}
              td.td_body, td.td_footer{padding: 1% 10%}
              td.td_copy{padding: 1% 10%; background-color: #124a77; color: #fff; font-size:10px}
              hr{border: 1px #000 dashed}
              tr.tr_productos td{padding: 0 2% 2% 2%}
              .btn_wh{color: #67b065}
              td.td_productos_imagen img, .banner{padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic}
              .banner{height:200px}
              td.td_productos_text h3{text-align: center}
              td.td_btn{padding: 3% 0}
              .btn-vermas{background-color: #124a77; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #fff; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              .btn-vermas:hover{background-color: #fff; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #124a77; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              td.td_footer p{font-size: 11px}
            </style>
          </head>
          <body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" style="">
            <center>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
              <table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" style="height: 100%;margin: 3% 0;padding: 0;width: 100%">
                <tr>
                  <td align="center" valign="top" class="td_main">
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                      <tr>
                        <td align="center" valign="top">
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                          <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f2f2f2;border-top: 1px none;border-bottom: 10px none #000000;">
                            <tr>
                              <td align="center" valign="top">
                                <!-- ------------------------------------------------------------------------ header ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top" class="td_img">
                                              <img align="center" alt="Instituto Gauss Jordan" src="https://gaussjordan.edu.mx/images/logo/ugj.webp" width="100%" style="max-width: 60px;padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end header ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ banner ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top">
                                              <img align="center" class="banner" src="https://gaussjordan.edu.mx/images/banners/inscripcion.webp" width="100%" alt="Banner">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end banner ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ body ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                        <tbody>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3>Hola Instituto Gauss Jordan</h3>
                                              <p>Buen día. </p>
                                              <p>Tenemos información y documentos de un posible Alumno.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                          <td align="left" valign="top" class="td_body">
                                            <p> <span class="title">Nombre Completo:</span> '.$library_send_email["ni_apellidos"].' '.$library_send_email["ni_nombre"].'</p>
                                            <p> <span class="title">Nacionalidad:</span> '.$library_send_email["ni_nacionalidad"].'</p>
                                            <p> <span class="title">Fecha de nacimiento:</span> '.$library_send_email["ni_fnacimiento"].'</p>
                                            <p> <span class="title">CURP:</span> '.$library_send_email["ni_curp"].'</p>
                                            <p> <span class="title">Correo electrónico:</span> '.$library_send_email["ni_email"].'</p>
                                            <p> <span class="title">Número de Teléfono:</span> '.$library_send_email["ni_telefono"].'</p>
                                            <p> <span class="title">Número de Teléfono Móvil:</span> '.$library_send_email["ni_movil"].'</p>
                                            <p> <span class="title">Oferta educativa:</span> '.$library_send_email['ni_oferta'] -> oe_nombre.'</p>
                                            <p> <span class="title">Descarga de documentos:</span><a href="'.$library_send_email["ni_link_docs"].'" target="_blank">Da clic aquí</a></p>
                                          </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3 class="text-center">Síguenos</h3>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                                <tr>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.facebook.com/InstitutoGaussJordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/facebook.webp" alt="Facebook"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.instagram.com/universidadgaussjordan/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/instagram.webp" alt="Instagram"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.linkedin.com/in/universidadgaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/linkedin.webp" alt="Linkedin"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.youtube.com/channel/UCFF07ywEcFD-23CbyEbloeg" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/youtube.webp" alt="Youtube"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*+" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/whatsapp.webp" alt="Whatsapp"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://twitter.com/iecagaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/twitter.webp" alt="Twitter"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://gaussjordan.edu.mx/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/internet.webp" alt="Website"></a>
                                                  </td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_footer">
                                              <p>Si no reconoce este correo o si no quieres recibir estos correos electrónicos de Instituto Gauss Jordan en el futuro, favor de avisar al remitente. <br/><br/> Sus datos son tratados por Instituto Gauss Jordan para remitirle comunicaciones comerciales de su interés. Instituto Gauss Jordan no tiene previsto realizar ninguna cesión de sus datos. La base legitimadora del tratamiento es su consentimiento, el cumplimiento de la relación contractual y el interés legítimo. Para más información acceda a nuestra política de privacidad.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_copy">
                                              <p>©2022. Todos los derechos reservados.</p>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end body ---------------------------------------------------------------------------------------- -->
                              </td>
                            </tr>
                          </table>
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                        </td>
                      </tr>
                    </table>
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                  </td>
                </tr>
              </table>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
            </center>
          </body>
        </html>';
      $datosMail['username'] = $library_send_email['e_username']; // MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['pass'] = $library_send_email['e_pass']; // PASSWORD DEL MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['to_name'] = 'Instituto Gauss Jordan'; // PARA: | NOMBRE
      $datosMail['to_mail'] = 'admisiones@gaussjordan.edu.mx'; // PARA: | MAIL
      $datosMail['subject'] = 'Correo del website | Nuevo ingreso'; // ASUNTO:
      $datosMail['txtbody'] = $txtbody; //CUERPO:
      $datosMail['doc'] = 0; //ADJUNTO
      $this -> __index_mail($datosMail);
    }
    public function __send_mail_robot_nuevo_ingreso($library_send_email = NULL)
    { // CUERPO DEL MAIL
      $txtbody = '<!DOCTYPE html>
        <html lang="es">
          <head>
            <title>Email de Contacto | Instituto Gauss Jordan</title>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
            <style media="screen">
              body{font-family: "Open Sans", sans-serif; color: #333; height: 100%;margin: 0;padding: 0;width: 100%;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #f2f2f2}
              body a, body a:hover{text-decoration: none}
              body a:focus, a:hover{text-decoration: none}
              h3, h1{color: #124a77}
              .title{color: #124a77; font-weight: bold}
              .text-center{text-align: center}
              table{border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td.td_main{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;height: 100%;margin: 0;padding: 0;width: 100%;border-top: 0}
              td.td_img{padding:1% 0; text-align: center;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; background-color: #fff}
              td.td_body, td.td_footer{padding: 1% 10%}
              td.td_copy{padding: 1% 10%; background-color: #124a77; color: #fff; font-size:10px}
              hr{border: 1px #000 dashed}
              tr.tr_productos td{padding: 0 2% 2% 2%}
              .btn_wh{color: #67b065}
              td.td_productos_imagen img, .banner{padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic}
              .banner{height:200px}
              td.td_productos_text h3{text-align: center}
              td.td_btn{padding: 3% 0}
              .btn-vermas{background-color: #124a77; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #fff; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              .btn-vermas:hover{background-color: #fff; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #124a77; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              td.td_footer p{font-size: 11px}
            </style>
          </head>
          <body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" style="">
            <center>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
              <table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" style="height: 100%;margin: 3% 0;padding: 0;width: 100%">
                <tr>
                  <td align="center" valign="top" class="td_main">
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                      <tr>
                        <td align="center" valign="top">
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                          <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f2f2f2;border-top: 1px none;border-bottom: 10px none #000000;">
                            <tr>
                              <td align="center" valign="top">
                                <!-- ------------------------------------------------------------------------ header ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top" class="td_img">
                                              <img align="center" alt="Instituto Gauss Jordan" src="https://gaussjordan.edu.mx/images/logo/ugj.webp" width="100%" style="max-width: 60px;padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end header ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ banner ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top">
                                              <img align="center" class="banner" src="https://gaussjordan.edu.mx/images/banners/inscripcion.webp" width="100%" alt="Banner">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end banner ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ body ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                        <tbody>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h1 class="text-center">FELICIDADES.</h1>
                                              <h3>Hola buen día.</h3>
                                              <p>'.$library_send_email['ni_apellidos'].' '.$library_send_email['ni_nombre'].' gracias por tu inscripción <br/> <br/>Tan pronto nos sea posible un ejecutivo te contactará.</p>
                                              <p>También te damos la opción de contactarnos por <b>WhatsApp</b> dando clic <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*.+Mi+nombre+es+*'.$library_send_email['ni_apellidos'].' '.$library_send_email['ni_nombre'].'*+y+acabo+de+realizar+mi+inscripción+mi+folio+es+*'.$library_send_email['ni_folio'].'*+" target="_blank">aquí</a>.
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3 class="text-center">Síguenos</h3>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                                <tr>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.facebook.com/InstitutoGaussJordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/facebook.webp" alt="Facebook"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.instagram.com/universidadgaussjordan/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/instagram.webp" alt="Instagram"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.linkedin.com/in/universidadgaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/linkedin.webp" alt="Linkedin"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.youtube.com/channel/UCFF07ywEcFD-23CbyEbloeg" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/youtube.webp" alt="Youtube"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*+" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/whatsapp.webp" alt="Whatsapp"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://twitter.com/iecagaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/twitter.webp" alt="Twitter"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://gaussjordan.edu.mx/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/internet.webp" alt="Website"></a>
                                                  </td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_footer">
                                              <p>Si no reconoce este correo o si no quieres recibir estos correos electrónicos de Instituto Gauss Jordan en el futuro, favor de avisar al remitente. <br/><br/> Sus datos son tratados por Instituto Gauss Jordan para remitirle comunicaciones comerciales de su interés. Instituto Gauss Jordan no tiene previsto realizar ninguna cesión de sus datos. La base legitimadora del tratamiento es su consentimiento, el cumplimiento de la relación contractual y el interés legítimo. Para más información acceda a nuestra política de privacidad.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_copy">
                                              <p>©2022. Todos los derechos reservados.</p>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end body ---------------------------------------------------------------------------------------- -->
                              </td>
                            </tr>
                          </table>
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                        </td>
                      </tr>
                    </table>
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                  </td>
                </tr>
              </table>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
            </center>
          </body>
        </html>';
      $datosMail['username'] = $library_send_email['e_username']; // MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['pass'] = $library_send_email['e_pass']; // PASSWORD DEL MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['to_name'] = $library_send_email['ni_apellidos']; // PARA: | NOMBRE
      $datosMail['to_mail'] = $library_send_email['ni_email']; // PARA: | MAIL
      $datosMail['subject'] = 'Gracias por tu inscripción en la Instituto Gauss Jordan'; // ASUNTO:
      $datosMail['txtbody'] = $txtbody; //CUERPO:
      $datosMail['doc'] = 0; //ADJUNTO
      $this -> __index_mail($datosMail);
    }
    //--------------- FUNCIÓN DEL CUERPO DEL MAIL DE ACUERDO 286 ---------------//
    public function __send_mail_286($library_send_email = NULL){
      $txtbody = '<!DOCTYPE html>
        <html lang="es">
          <head>
            <title>Email de Contacto | Instituto Gauss Jordan</title>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
            <style media="screen">
              body{font-family: "Open Sans", sans-serif; color: #333; height: 100%;margin: 0;padding: 0;width: 100%;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #f2f2f2}
              body a, body a:hover{text-decoration: none}
              body a:focus, a:hover{text-decoration: none}
              h3, h1{color: #124a77}
              .title{color: #124a77; font-weight: bold}
              .text-center{text-align: center}
              table{border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td.td_main{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;height: 100%;margin: 0;padding: 0;width: 100%;border-top: 0}
              td.td_img{padding:1% 0; text-align: center;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; background-color: #fff}
              td.td_body, td.td_footer{padding: 1% 10%}
              td.td_copy{padding: 1% 10%; background-color: #124a77; color: #fff; font-size:10px}
              hr{border: 1px #000 dashed}
              tr.tr_productos td{padding: 0 2% 2% 2%}
              .btn_wh{color: #67b065}
              td.td_productos_imagen img, .banner{padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic}
              .banner{height:200px}
              td.td_productos_text h3{text-align: center}
              td.td_btn{padding: 3% 0}
              .btn-vermas{background-color: #124a77; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #fff; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              .btn-vermas:hover{background-color: #fff; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #124a77; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              td.td_footer p{font-size: 11px}
            </style>
          </head>
          <body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" style="">
            <center>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
              <table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" style="height: 100%;margin: 3% 0;padding: 0;width: 100%">
                <tr>
                  <td align="center" valign="top" class="td_main">
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                      <tr>
                        <td align="center" valign="top">
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                          <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f2f2f2;border-top: 1px none;border-bottom: 10px none #000000;">
                            <tr>
                              <td align="center" valign="top">
                                <!-- ------------------------------------------------------------------------ header ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top" class="td_img">
                                              <img align="center" alt="Instituto Gauss Jordan" src="https://gaussjordan.edu.mx/images/logo/ugj.webp" width="100%" style="max-width: 60px;padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end header ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ banner ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top">
                                              <img align="center" class="banner" src="https://gaussjordan.edu.mx/images/evaluaciones286/que-es.webp" width="100%" alt="Banner">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end banner ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ body ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                        <tbody>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3>Hola Instituto Gauss Jordan</h3>
                                              <p>Buen día. </p>
                                              <p>Tenemos información de un posible Alumno.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                          <td align="left" valign="top" class="td_body">
                                            <p> <span class="title">Nombre Completo:</span> '.$library_send_email["a_nombre"].'</p>
                                            <p> <span class="title">Correo electrónico:</span> '.$library_send_email["a_email"].'</p>
                                            <p> <span class="title">Número de teléfono:</span> '.$library_send_email["a_telefono"].'</p>
                                            <p> <span class="title">Carrera:</span> '.$library_send_email["a_carrera"].'</p>
                                            <p> <span class="title">Medio de contacto:</span> '.$library_send_email["a_medio"].'</p>
                                          </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3 class="text-center">Síguenos</h3>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                                <tr>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.facebook.com/InstitutoGaussJordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/facebook.webp" alt="Facebook"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.instagram.com/universidadgaussjordan/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/instagram.webp" alt="Instagram"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.linkedin.com/in/universidadgaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/linkedin.webp" alt="Linkedin"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.youtube.com/channel/UCFF07ywEcFD-23CbyEbloeg" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/youtube.webp" alt="Youtube"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*+" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/whatsapp.webp" alt="Whatsapp"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://twitter.com/iecagaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/twitter.webp" alt="Twitter"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://gaussjordan.edu.mx/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/internet.webp" alt="Website"></a>
                                                  </td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_footer">
                                              <p>Si no reconoce este correo o si no quieres recibir estos correos electrónicos de Instituto Gauss Jordan en el futuro, favor de avisar al remitente. <br/><br/> Sus datos son tratados por Instituto Gauss Jordan para remitirle comunicaciones comerciales de su interés. Instituto Gauss Jordan no tiene previsto realizar ninguna cesión de sus datos. La base legitimadora del tratamiento es su consentimiento, el cumplimiento de la relación contractual y el interés legítimo. Para más información acceda a nuestra política de privacidad.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_copy">
                                              <p>©2022. Todos los derechos reservados.</p>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end body ---------------------------------------------------------------------------------------- -->
                              </td>
                            </tr>
                          </table>
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                        </td>
                      </tr>
                    </table>
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                  </td>
                </tr>
              </table>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
            </center>
          </body>
        </html>';
      $datosMail['username'] = $library_send_email['e_username']; // MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['pass'] = $library_send_email['e_pass']; // PASSWORD DEL MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['to_name'] = 'Instituto Gauss Jordan'; // PARA: | NOMBRE
      $datosMail['to_mail'] = '286@gaussjordan.edu.mx'; // PARA: | MAIL
      $datosMail['subject'] = 'Correo del website | Acuerdo 286'; // ASUNTO:
      $datosMail['txtbody'] = $txtbody; //CUERPO:
      $datosMail['doc'] = 0; //ADJUNTO
      $this -> __index_mail($datosMail);
    }
    public function __send_mail_robot_286($library_send_email = NULL)
    { // CUERPO DEL MAIL
      $txtbody = '<!DOCTYPE html>
        <html lang="es">
          <head>
            <title>Email de Contacto | Instituto Gauss Jordan</title>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
            <style media="screen">
              body{font-family: "Open Sans", sans-serif; color: #333; height: 100%;margin: 0;padding: 0;width: 100%;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #f2f2f2}
              body a, body a:hover{text-decoration: none}
              body a:focus, a:hover{text-decoration: none}
              h3, h1{color: #124a77}
              .title{color: #124a77; font-weight: bold}
              .text-center{text-align: center}
              table{border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%}
              td.td_main{mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;height: 100%;margin: 0;padding: 0;width: 100%;border-top: 0}
              td.td_img{padding:1% 0; text-align: center;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; background-color: #fff}
              td.td_body, td.td_footer{padding: 1% 10%}
              td.td_copy{padding: 1% 10%; background-color: #124a77; color: #fff; font-size:10px}
              hr{border: 1px #000 dashed}
              tr.tr_productos td{padding: 0 2% 2% 2%}
              .btn_wh{color: #67b065}
              td.td_productos_imagen img, .banner{padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic}
              .banner{height:200px}
              td.td_productos_text h3{text-align: center}
              td.td_btn{padding: 3% 0}
              .btn-vermas{background-color: #124a77; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #fff; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              .btn-vermas:hover{background-color: #fff; border: 1px solid #124a77; border-radius: 6px; padding: 3% 5%; font-size: 15px; color: #124a77; width: 100%; -webkit-transition: all 0.5s ease-in-out 0s; -moz-transition: all 0.5s ease-in-out 0s; transition: all 0.5s ease-in-out 0s}
              td.td_footer p{font-size: 11px}
            </style>
          </head>
          <body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" style="">
            <center>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
              <table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" style="height: 100%;margin: 3% 0;padding: 0;width: 100%">
                <tr>
                  <td align="center" valign="top" class="td_main">
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                      <tr>
                        <td align="center" valign="top">
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                          <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f2f2f2;border-top: 1px none;border-bottom: 10px none #000000;">
                            <tr>
                              <td align="center" valign="top">
                                <!-- ------------------------------------------------------------------------ header ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top" class="td_img">
                                              <img align="center" alt="Instituto Gauss Jordan" src="https://gaussjordan.edu.mx/images/logo/ugj.webp" width="100%" style="max-width: 60px;padding-bottom: 0;display: inline !important;vertical-align: bottom;border: 0;height: auto;outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end header ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ banner ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;">
                                        <tbody>
                                          <tr>
                                            <td align="center" valign="top">
                                              <img align="center" class="banner" src="https://gaussjordan.edu.mx/images/evaluaciones286/que-es.webp" width="100%" alt="Banner">
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end banner ---------------------------------------------------------------------------------------- -->
                                <!-- ------------------------------------------------------------------------ body ---------------------------------------------------------------------------------------- -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                  <tr>
                                    <td align="center" valign="top">
                                      <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                        <tbody>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h1 class="text-center">FELICIDADES.</h1>
                                              <h3>Hola buen día.</h3>
                                              <p>'.$library_send_email['a_nombre'].' gracias por tu registro <br/> <br/>Tan pronto nos sea posible un ejecutivo te contactará.</p>
                                              <p>Te dejamos el link de la guía da clic <a href="'.$library_send_email['link'].'" target="_blank">aquí</a>
                                              <p>También te damos la opción de contactarnos por <b>WhatsApp</b> dando clic <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*.+Mi+nombre+es+*'.$library_send_email['a_nombre'].'*+y+acabo+de+realizar+mi+registro+para+el+acuerdo+286+en+la+carrera+de+*'.$library_send_email['a_carrera'].'*+" target="_blank">aquí</a>.
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <h3 class="text-center">Síguenos</h3>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="left" valign="top" class="td_body">
                                              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%; background-color: #fff;">
                                                <tr>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.facebook.com/InstitutoGaussJordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/facebook.webp" alt="Facebook"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.instagram.com/universidadgaussjordan/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/instagram.webp" alt="Instagram"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.linkedin.com/in/universidadgaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/linkedin.webp" alt="Linkedin"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://www.youtube.com/channel/UCFF07ywEcFD-23CbyEbloeg" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/youtube.webp" alt="Youtube"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://wa.me/525532078759?text=Hola+*Instituto+Gauss+Jordan*+" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/whatsapp.webp" alt="Whatsapp"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://twitter.com/iecagaussjordan" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/twitter.webp" alt="Twitter"></a>
                                                  </td>
                                                  <td align="center" valign="top">
                                                    <a href="https://gaussjordan.edu.mx/" target="_blank"><img src="https://gaussjordan.edu.mx/images/iconos/internet.webp" alt="Website"></a>
                                                  </td>
                                                </tr>
                                              </table>
                                            </td>
                                          </tr>
                                          <tr><td colspan="2"><hr></td></tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_footer">
                                              <p>Si no reconoce este correo o si no quieres recibir estos correos electrónicos de Instituto Gauss Jordan en el futuro, favor de avisar al remitente. <br/><br/> Sus datos son tratados por Instituto Gauss Jordan para remitirle comunicaciones comerciales de su interés. Instituto Gauss Jordan no tiene previsto realizar ninguna cesión de sus datos. La base legitimadora del tratamiento es su consentimiento, el cumplimiento de la relación contractual y el interés legítimo. Para más información acceda a nuestra política de privacidad.</p>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td colspan="2" align="center" valign="top" class="td_copy">
                                              <p>©2022. Todos los derechos reservados.</p>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </table>
                                <!-- -------------------------------------------------------------------- end body ---------------------------------------------------------------------------------------- -->
                              </td>
                            </tr>
                          </table>
                          <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                        </td>
                      </tr>
                    </table>
                    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
                  </td>
                </tr>
              </table>
              <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
            </center>
          </body>
        </html>';
      $datosMail['username'] = $library_send_email['e_username']; // MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['pass'] = $library_send_email['e_pass']; // PASSWORD DEL MAIL | PARA CREAR LA CONNEXIÓN
      $datosMail['to_name'] = $library_send_email['a_nombre']; // PARA: | NOMBRE
      $datosMail['to_mail'] = $library_send_email['a_email']; // PARA: | MAIL
      $datosMail['subject'] = 'Gracias por tu registro al acuerdo 286'; // ASUNTO:
      $datosMail['txtbody'] = $txtbody; //CUERPO:
      $datosMail['carrera'] = $library_send_email['a_carrera'];
      $datosMail['doc'] = 1; //ADJUNTO
      $this -> __index_mail($datosMail);
    }
    //--------------- FUNCIÓN PRINCIPAL PARA ENVIAR EL MAIL AL COLABORADOR ---------------//
    public function __index_mail($datosMail = NULL)
    {
      $sendMail = new PHPMailer\PHPMailer\PHPMailer();
      // $sendMail -> isSMTP();
      $sendMail -> SMTPDebug = 0;
      $sendMail -> Helo = "gaussjordan.edu.mx"; // SERVIDOR SMTP
      //--------------- LOCAL ---------------//
      $sendMail -> Host = 'smtp.gmail.com';
      $sendMail -> SMTPAuth = TRUE; // AUTENTICACIÓN SMTP
      $sendMail -> Port = 465; // PUERTO SMTP
      $sendMail -> SMTPSecure = 'TLS'; // SSL ENCRYPTION
      //--------------- DATOS PARA EL ACCESO DEL MAIL ---------------//
      $sendMail -> Username = $datosMail['username'];
      $sendMail -> Password = $datosMail['pass'];
      $sendMail -> setFrom('no-reply@gaussjordan.edu.mx', 'Instituto Gauss Jordan');
      $sendMail -> addAddress($datosMail['to_mail'], $datosMail['to_name']);
      //$sendMail -> addBCC('webmaster@grupomerik.com.mx', 'Webmaster');
      $sendMail -> IsHTML(true);
      // $sendMail -> headers = 'MIME-Version: 1.0' . "\r\n";
      // $sendMail -> headers .= 'Content-type: text/html;' . "\r\n";
      $sendMail -> Subject = $datosMail['subject'];
      $sendMail -> AltBody = $datosMail['txtbody'];
      $sendMail -> Body = $datosMail['txtbody'];
      $sendMail -> MsgHTML($datosMail['txtbody']);
      $sendMail -> CharSet = 'UTF-8';
      // $sendMail -> send();
      // echo "<pre>"; print_r($sendMail); die(); echo "</pre>";
      do { // BUSCAMOS UN DATO DENTRO DE LA BASE DE DATOS
        $flag = 0;
        $query_send = $sendMail -> send();
        $flag = $flag + 1;
        sleep(10);
      } while ((!$query_send) && ($flag < 5));
      $sendMail -> clearAddresses(); // BORRAMOS TODOS LOS MAILS
    }
  }

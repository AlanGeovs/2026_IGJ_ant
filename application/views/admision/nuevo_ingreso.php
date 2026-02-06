      <div class="kf_inr_banner ugj_bann_ni">
        <div class="container ctn-breadcrumb">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h1>Nuevo ingreso</h1>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li><a href="<?=base_url()?>"><i class="fas fa-home"></i></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="#">Admisión</a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>admision/nuevo-ingreso">Nuevo ingreso</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="ugj_ctn_gray">
        <div class="container">
          <div class="row ugj_ctn_oa">
            <div class="col-md-7 aBIL animate__animated">
              <section>
                <h3 class="ugj_title_bb_doble">Construye tu futuro</h3>
                <p class="ugj_text">Ven y estudia en nuestro Bachillerato Tecnológico, contamos con planes de estudio incorporados al IPN y DGETI.</p>
              </section>
            </div>
            <div class="col-md-5 aZoom animate__animated">
              <img src="<?=base_url()?>images/backgrounds/nuevo_ingreso.webp" alt="Construye tu futuro">
            </div>
          </div>
          <div class="ugj_ctn_ofertas">
            <section>
              <div class="row ctn-form">
                <div class="col-12">
                  <h3>Llena los campos y comienza tu inscripción en línea</h3>
                </div>
              </div>
              <hr>
              <div class="row ctn-form aZoom animate__animated">
                <div class="col-12">
                  <form id="formNuevoIngreso" onsubmit="return __validateNuevoIngreso()" action="<?=base_url()?>admision/inscripcion" method="post" enctype="multipart/form-data">
                    <div class="row">
                      <div class="col-md-4 col-sm-4 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-user"></i>Apellido paterno y materno</span>
                          <input type="text" id="lastname" name="lastname">
                        </div>
                      </div>
                      <div class="col-md-4 col-sm-4 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-user"></i>Nombre(s)</span>
                          <input type="text" id="firstname" name="firstname">
                        </div>
                      </div>
                      <div class="col-sm-4 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-home"></i>Nacionalidad</span>
                          <select class="custom-select" id="country" name="country">
                            <option value="mexicana">Mexicana</option>
                            <option value="extranjera">Extranjera</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <br>
                    <div class="row">
                      <div class="col-sm-4 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-user"></i>Fecha de nacimiento</span>
                          <input type="date" id="date_of_birth" name="date_of_birth">
                        </div>
                      </div>
                      <div class="col-sm-4 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-user"></i>CURP</span>
                          <input type="text" id="curp" name="curp">
                          <span>Consulta tu CURP <a href="https://www.gob.mx/curp/" target="_blank">aquí</a></span>
                        </div>
                      </div>
                      <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-envelope"></i>Correo electrónico</span>
                          <input type="email" id="email" name="email">
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-phone"></i>Teléfono</span>
                          <input type="tel" id="phone" name="phone">
                        </div>
                      </div>
                      <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-phone"></i>Teléfono móvil</span>
                          <input type="tel" id="mobilephone" name="mobilephone">
                        </div>
                      </div>
                      <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fa fa-filter"></i>Selecciona la Oferta educativa:</span>
                          <select id="oferta_educativa" name="oferta_educativa" class="custom-select">
                            <option value="oferta-educativa">Oferta educativa</option>
                            <?php if (!empty($oferta_educativa)){
                              foreach ($oferta_educativa as $oferta) { ?>
                                <option value="<?=$oferta -> oe_id?>"> <?=($oferta -> oe_oferta_academica == 1)?"LICENCIATURA EN":"BACHILLERATO EN"?> <?=$oferta -> oe_nombre?></option>
                              <?php }
                            } ?>
                          </select>
                        </div>
                      </div>
                    </div>
                    <h5>Adjunta los siguientes documentos</h5>
                    <br>
                    <p><b>NOTAS:</b></p>
                    <ul>
                      <li>Todos los documentos son <b>escaneados</b> y en formato <b>PDF</b></li>
                      <li>Solo para <b>LICENCIATURAS</b> subir el <b>Certificado de Bachillerato</b></li>
                    </ul>
                    <p><b>IMPORTANTE:</b> Las copias de tus documentos originales deberás entregarlos en el plantel para completar tu proceso de inscripción, así como las 6 fotografías tamaño infantil (a color, sin retoque, con fondo blanco en papel mate. Usando una prenda clara).</p>
                    <div class="row">
                      <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fas fa-file-alt"></i>Acta de nacimiento reciente</span>
                          <input type="file" id="acta" name="acta" accept="application/pdf">
                        </div>
                      </div>
                      <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fas fa-file-alt"></i>Certificado de secundaria</span>
                          <input type="file" id="secundaria" name="secundaria" accept="application/pdf">
                        </div>
                      </div>
                      <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fas fa-file-alt"></i>Certificado de bachillerato</span>
                          <input type="file" id="bachillerato" name="bachillerato" accept="application/pdf">
                        </div>
                      </div>
                      <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fas fa-file-alt"></i>Certificado médico</span>
                          <input type="file" id="medico" name="medico" accept="application/pdf">
                        </div>
                      </div>
                      <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fas fa-file-alt"></i>Registro de la CURP actualizado</span>
                          <input type="file" id="curpPdf" name="curpPdf" accept="application/pdf">
                        </div>
                      </div>
                      <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="inputs_des">
                          <span><i class="fas fa-file-alt"></i>Comprobante de domicilio (No mayor a 3 meses)</span>
                          <input type="file" id="domicilio" name="domicilio" accept="application/pdf">
                        </div>
                      </div>
                    </div>
                    <p>Al enviar el formulario, acepto la <a href="<?=base_url()?>privacidad" target="_blank">Política de privacidad.</a> y el <a href="<?=base_url()?>docs/reglamentos-2021-1/UGJ-R-GA.pdf" target="_blank">reglamento escolar</a>
                    </p>
                    <div class="inputs_des">
                      <div class="g-recaptcha" data-sitekey="<?=$private -> pv_site_key?>"></div>
                    </div>
                    <div class="contact_des">
                      <div class="row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-8">
                          <span id="ugjErrorNuevoIngreso"></span>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-6">
                          <input type="submit" name="" value="Enviar" class="ugj_btn btn-block hvr-bounce-to-right ugjR">
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </section>
          </div>
        </div>
      </div>
    </div>

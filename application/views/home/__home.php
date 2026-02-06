      <div class="edu2_main_bn_wrap">
        <div id="owl-demo-main" class="owl-carousel owl-theme">
          <?php if (!empty($sliders)){
            foreach ($sliders as $slider) { ?>
              <div class="item">
                <figure>
                  <img src="<?=base_url()?>images/sliders/<?=$slider -> s_imagen?>" alt="<?=$slider -> s_imagen_alt?>"/>
                  <figcaption>
                    <?php if (!empty($slider -> s_texto1)){ ?>
                      <span><?=$slider -> s_texto1?></span>
                    <?php } ?>
                    <?php if (!empty($slider -> s_texto2)){ ?>
                      <h2><?=$slider -> s_texto2?></h2>
                    <?php } ?>
                    <?php if (!empty($slider -> s_texto3)){ ?>
                      <p><?=$slider -> s_texto3?></p>
                    <?php } ?>
                    <?php if (!empty($slider -> s_boton)){ ?>
                      <!-- <a href="<?=$slider -> s_url?>" class="btn-1" <?php if($slider -> s_url == 'http://gaussjordan.ddns.net/'){ echo 'target="_blank"'; } else { echo ""; } ?> ><?=$slider -> s_boton?></a> -->
                      <a href="<?=$slider -> s_url?>" class="btn-1" <?=($slider -> s_url == 'http://gaussjordan.ddns.net/')?'target="_blank"':""?>><?=$slider -> s_boton?></a>
                    <?php } ?>
                  </figcaption>
                </figure>
              </div>
            <?php }
          } ?>
				</div>
      </div>
      <div class="container ugj_p_2_5_0">
        <div class="row">
          <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="ugj_f_l_w_100">
              <div class="ugj_ctn_tittle">
                <h3 class="ugj_title">¿Quiénes somos?</h3>
              </div>
              <div class="contectqs">
                <p class="ugj_text">Somos una institución con 32 años de experiencia en el ámbito educativo</p>
              </div>
              <!-- <div class="contectqs2"></div> -->
            </div>
          </div>
          <!-- <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="ugj_f_l_w_100">
              <div class="ugj_ctn_tittle">
                <h3 class="ugj_title">Instituto Gauss Jordan</h3>
              </div>
              <p class="ugj_text">El <b>Instituto Especializado en Computación y Administración Gauss Jordan, A.C.</b> inició sus operaciones el <b>24 de Octubre de 1990</b> en la calle de Plan de Ayala cerca de la zona del Casco de Santo Tomas y en 1992 se estableció en el domicilio actual. <br><br>En 1994 obtuvo el <b>Reconocimiento de Validez Oficial de Estudios</b> por parte del <b>Instituto Politécnico Nacional (IPN)</b> para los niveles <b>medio superior (Bachillerato) y superior (Licenciatura)</b>, convirtiéndose en una alternativa para los jóvenes que deseaan continuar su preparación.</p>
            </div>
          </div> -->
          <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="ugj_ctn_img">
              <figure>
                <img src="<?=base_url()?>images/oferta_academica/plantel.webp" alt="Instituto Gauss Jordan"/>
              </figure>
            </div>
          </div>
        </div>
      </div>
      <div class="kf_content_wrap">
        <!-- <section class="ugj_ctn_gray ugj_w_100 ugj_oe_desktop">
          <div class="row">
            <div class="col-md-12">
              <div class="ugj_ctn_tittle">
                <h3 class="ugj_title">Oferta Académica</h3>
              </div>
            </div>
          </div>
          <div class="row">
            <?php if (!empty($oferta_academica)){
              $query_total  = count($oferta_academica);
              $query_width = round(100/$query_total, 2);
              foreach ($oferta_academica as $oferta) { ?>
                <div class="kf_intro_des" style="width:<?=$query_width?>%;">
                  <div class="kf_intro_des_caption">
                    <span>
                      <i class="<?=$oferta -> oa_icono?>"></i>
                    </span>
                    <h6><?=$oferta -> oa_titulo?></h6>
                    <p class="ugj_text_center"><?php echo substr($oferta -> oa_descripcion, 0, 90).'...'?></p>
                    <a href="<?=base_url()?>oferta_academica/<?=$oferta -> oa_url?>"><?=$oferta -> oa_boton?></a>
                  </div>
                  <figure>
                    <img src="<?=base_url()?>images/backgrounds/<?=$oferta -> oa_imagen?>" alt="<?=$oferta -> oa_imagen_alt?>"/>
                    <figcaption><a href="#bachillerato">Conócela</a></figcaption>
                  </figure>
                </div>
              <?php }
            } ?>
          </div>
				</section> -->

        <section>
          <div class="container">
            <div class="row">
              <div class="col-md-4">
                <div class="kf_edu2_heading1">
                  <h3 class="ugj_title_bb_doble">Oferta educativa</h3>
                </div>
              </div>
              <div class="col-md-8">
                <div class="kf_edu2_tab_wrap">
                  <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active"><a href="#bachilleratos" aria-controls="bachilleratos" role="tab" data-toggle="tab">Bachilleratos</a></li>
                    <li role="presentation"><a href="#licenciaturas" aria-controls="licenciaturas" role="tab" data-toggle="tab">Licenciaturas</a></li>
                    <li role="presentation"><a href="#economics" aria-controls="economics" role="tab" data-toggle="tab">Economics</a></li>
                    <li role="presentation"><a href="#finance" aria-controls="finance" role="tab" data-toggle="tab">Finance</a></li>
                    <li role="presentation"><a href="#technologies" aria-controls="technologies" role="tab" data-toggle="tab">Technologies</a></li>
                    <li role="presentation"><a href="#management" aria-controls="management" role="tab" data-toggle="tab">Management </a></li>
                    <li role="presentation"><a href="#other" aria-controls="other" role="tab" data-toggle="tab">Other</a></li>
                  </ul>
                </div>
              </div>
              <div class="kf_edu2_tab_des">
                <div class="col-md-12">
                  <div class="tab-content lic-286">
                    <div role="tabpanel" class="tab-pane fade in active" id="bachilleratos">
                      <div class="row ugj_ctn_ofertas_flex">
                        <?php if (!empty($bachilleratos)){ ?>
                          <div class="col-md-4 col-sm-6 col-xs-12 transition-all">
                            <div class="ugj_ctn_ofertas_item">
                              <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[0]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                                <p>
                                  <span><b>1.</b></span>
                                  <span class="ugj_title2"><?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[0]] -> oe_nombre, "UTF-8"))?></span>
                                </p>
                                <div class="img">
                                  <img src="<?=base_url()?>images/<?=$bachilleratos[$randbachilleratos[0]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[0]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[0]] -> oe_nombre, "UTF-8"))?>">
                                </div>
                                <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[0]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                                <!-- <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[0]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                              </a>
                            </div>
                          </div>
                          <div class="col-md-4 col-sm-6 col-xs-12 transition-all">
                            <div class="ugj_ctn_ofertas_item">
                              <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[1]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                                <p>
                                  <span><b>2.</b></span>
                                  <span class="ugj_title2"><?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[1]] -> oe_nombre, "UTF-8"))?></span>
                                </p>
                                <div class="img">
                                  <img src="<?=base_url()?>images/<?=$bachilleratos[$randbachilleratos[1]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[1]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[1]] -> oe_nombre, "UTF-8"))?>">
                                </div>
                                <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[1]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                                <!-- <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[1]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                              </a>
                            </div>
                          </div>
                          <div class="col-md-4 col-sm-6 col-xs-12 transition-all">
                            <div class="ugj_ctn_ofertas_item">
                              <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[2]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                                <p>
                                  <span><b>3.</b></span>
                                  <span class="ugj_title2"><?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[2]] -> oe_nombre, "UTF-8"))?></span>
                                </p>
                                <div class="img">
                                  <img src="<?=base_url()?>images/<?=$bachilleratos[$randbachilleratos[2]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[2]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[2]] -> oe_nombre, "UTF-8"))?>">
                                </div>
                                <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[2]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                                <!-- <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[2]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                              </a>
                            </div>
                          </div>
                        <?php } ?>
                      </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="licenciaturas">
                      <div class="row ugj_ctn_ofertas_flex">
                        <?php if (!empty($licenciaturas)){ ?>
                          <div class="col-md-4 col-sm-6 col-xs-12 transition-all">
                            <div class="ugj_ctn_ofertas_item">
                              <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[0]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                                <p>
                                  <span><b>1.</b></span>
                                  <span class="ugj_title2"><?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[0]] -> oe_nombre, "UTF-8"))?></span>
                                </p>
                                <div class="img">
                                  <img src="<?=base_url()?>images/<?=$licenciaturas[$randlicenciaturas[0]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[0]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[0]] -> oe_nombre, "UTF-8"))?>">
                                </div>
                                <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[0]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                                <!-- <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[0]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                              </a>
                            </div>
                          </div>
                          <div class="col-md-4 col-sm-6 col-xs-12 transition-all">
                            <div class="ugj_ctn_ofertas_item">
                              <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[1]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                                <p>
                                  <span><b>2.</b></span>
                                  <span class="ugj_title2"><?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[1]] -> oe_nombre, "UTF-8"))?></span>
                                </p>
                                <div class="img">
                                  <img src="<?=base_url()?>images/<?=$licenciaturas[$randlicenciaturas[1]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[1]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[1]] -> oe_nombre, "UTF-8"))?>">
                                </div>
                                <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[1]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                                <!-- <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[1]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                              </a>
                            </div>
                          </div>
                          <div class="col-md-4 col-sm-6 col-xs-12 transition-all">
                            <div class="ugj_ctn_ofertas_item">
                              <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[2]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                                <p>
                                  <span><b>3.</b></span>
                                  <span class="ugj_title2"><?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[2]] -> oe_nombre, "UTF-8"))?></span>
                                </p>
                                <div class="img">
                                  <img src="<?=base_url()?>images/<?=$licenciaturas[$randlicenciaturas[2]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[2]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[2]] -> oe_nombre, "UTF-8"))?>">
                                </div>
                                <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[2]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                                <!-- <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[2]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                              </a>
                            </div>
                          </div>
                        <?php } ?>
                      </div>
                    </div>
                    
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>





        <div class="ugj_f_l_w_100 container-fluid">
          <div class="row">
            <div id="bachillerato" class="col-md-12 bachillerato">
              <div class="row ugj_f_l_w_100 ugj_p_2_5_0">
                <div class="col-md-12">
                  <h3 class="ugj_title_bb_doble">Bachilleratos</h3>
                  <a href="<?=base_url()?>oferta_academica/bachilleratos" class="btn_ver_mas transition-all">Ver más</a>
                </div>
                <?php if (!empty($bachilleratos)){ ?>
                  <div class="col-md-4 col-sm-6 col-xs-12">
                    <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[0]] -> oe_url?>">
                      <div class="kf_cur_catg_des transition-all-5 color-1">
                        <span>
                          <!-- <i> -->
                            <img src="<?=base_url()?>images/iconos/<?=$bachilleratos[$randbachilleratos[0]] -> oe_icono?>" alt="<?=$bachilleratos[$randbachilleratos[0]] -> oe_imagen_alt?>">
                          <!-- </i> -->
                        </span>
                        <div class="kf_cur_catg_capstion">
                          <h5><?=$bachilleratos[$randbachilleratos[0]] -> oe_nombre?></h5>
                          <!-- <h6><?=$bachilleratos[$randbachilleratos[0]] -> i_institucion?></h6> -->
                          <!-- <p class="ugj_text_left"><?php echo substr($bachilleratos[$randbachilleratos[0]] -> oe_descripcion, 0, 90).'...'?></p> -->
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="col-md-4 col-sm-6 col-xs-12">
                    <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[1]] -> oe_url?>">
                      <div class="kf_cur_catg_des transition-all-5 color-1">
                        <span>
                          <!-- <i> -->
                            <img src="<?=base_url()?>images/iconos/<?=$bachilleratos[$randbachilleratos[1]] -> oe_icono?>" alt="<?=$bachilleratos[$randbachilleratos[1]] -> oe_imagen_alt?>">
                          <!-- </i> -->
                        </span>
                        <div class="kf_cur_catg_capstion">
                          <h5><?=$bachilleratos[$randbachilleratos[1]] -> oe_nombre?></h5>
                          <!-- <h6><?=$bachilleratos[$randbachilleratos[1]] -> i_institucion?></h6> -->
                          <!-- <p class="ugj_text_left"><?php echo substr($bachilleratos[$randbachilleratos[1]] -> oe_descripcion, 0, 90).'...'?></p> -->
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="col-md-4 col-sm-6 col-xs-12">
                    <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[2]] -> oe_url?>">
                      <div class="kf_cur_catg_des transition-all-5 color-1">
                        <span>
                          <!-- <i> -->
                            <img src="<?=base_url()?>images/iconos/<?=$bachilleratos[$randbachilleratos[2]] -> oe_icono?>" alt="<?=$bachilleratos[$randbachilleratos[2]] -> oe_imagen_alt?>">
                          <!-- </i> -->
                        </span>
                        <div class="kf_cur_catg_capstion">
                          <h5><?=$bachilleratos[$randbachilleratos[2]] -> oe_nombre?></h5>
                          <!-- <h6><?=$bachilleratos[$randbachilleratos[2]] -> i_institucion?></h6> -->
                          <!-- <p class="ugj_text_left"><?php echo substr($bachilleratos[$randbachilleratos[2]] -> oe_descripcion, 0, 90).'...'?></p> -->
                        </div>
                      </div>
                    </a>
                  </div>
                <?php } ?>
              </div>
            </div>
            <div id="licenciatura" class="col-md-12 licenciatura">
              <div class="row ugj_f_l_w_100 ugj_p_2_5_0">
                <div class="col-md-12">
                  <h3 class="ugj_title_bb_doble">Licenciaturas</h3>
                  <a href="<?=base_url()?>oferta_academica/licenciaturas" class="btn_ver_mas transition-all">Ver más</a>
                </div>
                <?php if (!empty($licenciaturas)){ ?>
                  <div class="col-md-4 col-sm-6 col-xs-12">
                    <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[0]] -> oe_url?>">
                      <div class="kf_cur_catg_des transition-all-5 color-1">
                        <span>
                          <!-- <i> -->
                            <img src="<?=base_url()?>images/iconos/<?=$licenciaturas[$randlicenciaturas[0]] -> oe_icono?>" alt="<?=$licenciaturas[$randlicenciaturas[0]] -> oe_imagen_alt?>">
                          <!-- </i> -->
                        </span>
                        <br>
                        <div class="kf_cur_catg_capstion">
                          <h5><?=$licenciaturas[$randlicenciaturas[0]] -> oe_nombre?></h5>
                          <!-- <h6><?=$licenciaturas[$randlicenciaturas[0]] -> i_institucion?></h6> -->
                          <!-- <p class="ugj_text_left"><?php echo substr($licenciaturas[$randlicenciaturas[0]] -> oe_descripcion, 0, 90).'...'?></p> -->
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="col-md-4 col-sm-6 col-xs-12">
                    <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[1]] -> oe_url?>">
                      <div class="kf_cur_catg_des transition-all-5 color-1">
                        <span>
                          <!-- <i> -->
                            <img src="<?=base_url()?>images/iconos/<?=$licenciaturas[$randlicenciaturas[1]] -> oe_icono?>" alt="<?=$licenciaturas[$randlicenciaturas[1]] -> oe_imagen_alt?>">
                          <!-- </i> -->
                        </span>
                        <br>
                        <div class="kf_cur_catg_capstion">
                          <h5><?=$licenciaturas[$randlicenciaturas[1]] -> oe_nombre?></h5>
                          <!-- <h6><?=$licenciaturas[$randlicenciaturas[1]] -> i_institucion?></h6> -->
                          <!-- <p class="ugj_text_left"><?php echo substr($licenciaturas[$randlicenciaturas[1]] -> oe_descripcion, 0, 90).'...'?></p> -->
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="col-md-4 col-sm-6 col-xs-12">
                    <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[2]] -> oe_url?>">
                      <div class="kf_cur_catg_des transition-all-5 color-1">
                        <span>
                          <!-- <i> -->
                            <img src="<?=base_url()?>images/iconos/<?=$licenciaturas[$randlicenciaturas[2]] -> oe_icono?>" alt="<?=$licenciaturas[$randlicenciaturas[2]] -> oe_imagen_alt?>">
                          <!-- </i> -->
                        </span>
                        <br>
                        <div class="kf_cur_catg_capstion">
                          <h5><?=$licenciaturas[$randlicenciaturas[2]] -> oe_nombre?></h5>
                          <!-- <h6><?=$licenciaturas[$randlicenciaturas[2]] -> i_institucion?></h6> -->
                          <!-- <p class="ugj_text_left"><?php echo substr($licenciaturas[$randlicenciaturas[2]] -> oe_descripcion, 0, 90).'...'?></p> -->
                        </div>
                      </div>
                    </a>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
        <div class="ugj_ctn_gray">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12">
                <h3 class="ugj_title_bb_doble">Becas Instituto Gauss Jordan</h3>
              </div>
            </div>
            <div class="row ugj_ctn_oa">
              <div class="col-md-7">
                <section>
                  <p class="ugj_text">Reconocemos el esfuerzo que es estudiar hoy en día, así como el talento de los jovenes en México. La <b>Instituto Gauss Jordan</b> cuenta con un amplio programa de becas de hasta el <b>70%.</b><br> <br>Para mayor información:</p>
                  <a href="<?=base_url()?>becas" class="btn_main">Becas Instituto Gauss Jordan <i class="fas fa-long-arrow-alt-right"></i></a>
                </section>
              </div>
              <div class="col-md-5">
                <img src="<?=base_url()?>images/backgrounds/becas.webp" alt="Instituto Gauss Jordan | Becas">
              </div>
            </div>
          </div>
        </div>
        <div id="licenciatura" class="col-md-12">
          <div class="row ugj_f_l_w_100 ugj_p_2_5_0">
            <div class="col-md-12">
              <h3 class="ugj_title_bb_doble">Admisión</h3>
            </div>
            <div class="row ugj_ctn_oa">
              <div class="col-md-5">
                <img src="<?=base_url()?>images/backgrounds/nuevo_ingreso.webp" alt="Admisión">
              </div>
              <div class="col-md-7">
                <section>
                  <p class="ugj_text">Ven y estudia en nuestro Bachillerato Tecnológico, contamos con planes de estudio incorporados al IPN y DGETI.</p>
                  <a href="<?=base_url()?>admision/nuevo-ingreso" class="btn_main">Nuevo ingreso <i class="fas fa-long-arrow-alt-right"></i></a>
                  <a href="<?=base_url()?>admision/reinscripcion" class="btn_main">Reinscripción <i class="fas fa-long-arrow-alt-right"></i></a>
                </section>
              </div>
            </div>
          </div>
        </div>
        <div class="ugj_ctn_gray">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12">
                <h3 class="ugj_title_bb_doble">Biblioteca Karl Friedrich Gauss</h3>
              </div>
            </div>
            <div class="row ugj_ctn_oa">
              <div class="col-md-7">
                <section>
                  <p class="ugj_text">Encuentra todos tus libros digitales en un solo lugar</p>
                  <a href="<?=base_url()?>alumnos/biblioteca" class="btn_main">Biblioteca Karl Friedrich Gauss <i class="fas fa-long-arrow-alt-right"></i></a>
                </section>
              </div>
              <div class="col-md-5">
                <img src="<?=base_url()?>images/backgrounds/biblioteca.webp" alt="Biblioteca Digital">
              </div>
            </div>
          </div>
        </div>
        <!-- <div class="edu2_ft_topbar_wrap">
          <div class="container ugj_w_100">
            <div class="row">
              <div class="col-md-6">
                <div class="edu2_ft_topbar_des">
                  <h5>Recibe más de Nuestras Noticias</h5>
                </div>
              </div>
              <div class="col-md-6">
                <div class="edu2_ft_topbar_des">
                  <form method="post" action="<?=base_url()?>newsletter">
                    <input type="email" name="ugj_new_email" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" required>
                    <input type="submit" name="" value="Suscribirse">
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div> -->
      </div>
    </div>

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
          <div class="col-md-6 col-sm-12 col-xs-12 aBIL animate__animated">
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
            <div class="ugj_ctn_img aZoom animate__animated">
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
                  <h3 class="ugj_title_bb_doble">Bachilleratos</h3>
                </div>
              </div>
              <div class="kf_edu2_tab_des">
                <div class="col-md-12">
                  <div class="tab-content lic-286">
                    <div class="row ugj_ctn_ofertas_flex">
                      <?php if (!empty($bachilleratos)){ ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[0]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>1.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[0]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$bachilleratos[$randbachilleratos[0]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[0]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[0]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[0]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                              <!-- <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[0]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[1]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>2.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[1]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$bachilleratos[$randbachilleratos[1]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[1]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[1]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[1]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                              <!-- <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[1]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[2]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>3.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[2]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$bachilleratos[$randbachilleratos[2]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[2]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[2]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($bachilleratos[$randbachilleratos[2]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                              <!-- <a href="<?=base_url()?>oferta_academica/bachilleratos/<?=$bachilleratos[$randbachilleratos[2]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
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
        </section>
        <section>
          <div class="container">
            <div class="row">
              <div class="col-md-4">
                <div class="kf_edu2_heading1">
                  <h3 class="ugj_title_bb_doble">Licenciaturas</h3>
                </div>
              </div>
              <div class="kf_edu2_tab_des">
                <div class="col-md-12">
                  <div class="tab-content lic-286">
                    <div class="row ugj_ctn_ofertas_flex">
                      <?php if (!empty($licenciaturas)){ ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[0]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>1.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[0]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$licenciaturas[$randlicenciaturas[0]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[0]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[0]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[0]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                              <!-- <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[0]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[1]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>2.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[1]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$licenciaturas[$randlicenciaturas[1]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[1]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[1]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[1]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                              <!-- <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[1]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/licenciaturas/<?=$licenciaturas[$randlicenciaturas[2]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>3.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[2]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$licenciaturas[$randlicenciaturas[2]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[2]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($licenciaturas[$randlicenciaturas[2]] -> oe_nombre, "UTF-8"))?>">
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
        </section>
        <section>
          <div class="container">
            <div class="row">
              <div class="col-md-4">
                <div class="kf_edu2_heading1">
                  <h3 class="ugj_title_bb_doble">Cursos</h3>
                </div>
              </div>
              <div class="kf_edu2_tab_des">
                <div class="col-md-12">
                  <div class="tab-content lic-286">
                    <div class="row ugj_ctn_ofertas_flex">
                      <?php if (!empty($cursos)){ ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$cursos[$randcursos[0]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>1.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($cursos[$randcursos[0]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$cursos[$randcursos[0]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($cursos[$randcursos[0]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($cursos[$randcursos[0]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($cursos[$randcursos[0]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                              <!-- <a href="<?=base_url()?>oferta_academica/cursos/<?=$cursos[$randcursos[0]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$cursos[$randcursos[1]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>2.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($cursos[$randcursos[1]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$cursos[$randcursos[1]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($cursos[$randcursos[1]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($cursos[$randcursos[1]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($cursos[$randcursos[1]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                              <!-- <a href="<?=base_url()?>oferta_academica/cursos/<?=$cursos[$randcursos[1]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$cursos[$randcursos[2]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <!-- <span><b>3.</b></span> -->
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($cursos[$randcursos[2]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$cursos[$randcursos[2]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($cursos[$randcursos[2]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($cursos[$randcursos[2]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($cursos[$randcursos[2]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                              <!-- <a href="<?=base_url()?>oferta_academica/cursos/<?=$cursos[$randcursos[2]] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a> -->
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
        </section>
        <!-- <section>
          <div class="container">
            <div class="row">
              <div class="col-md-4">
                <div class="kf_edu2_heading1">
                  <h3 class="ugj_title_bb_doble">Diplomados</h3>
                </div>
              </div>
              <div class="kf_edu2_tab_des">
                <div class="col-md-12">
                  <div class="tab-content lic-286">
                    <div class="row ugj_ctn_ofertas_flex">
                      <?php if (!empty($diplomados)){ ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$diplomados[$randdiplomados[0]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($diplomados[$randdiplomados[0]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$diplomados[$randdiplomados[0]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($diplomados[$randdiplomados[0]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($diplomados[$randdiplomados[0]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($diplomados[$randdiplomados[0]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$diplomados[$randdiplomados[1]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($diplomados[$randdiplomados[1]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$diplomados[$randdiplomados[1]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($diplomados[$randdiplomados[1]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($diplomados[$randdiplomados[1]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($diplomados[$randdiplomados[1]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$diplomados[$randdiplomados[2]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($diplomados[$randdiplomados[2]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$diplomados[$randdiplomados[2]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($diplomados[$randdiplomados[2]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($diplomados[$randdiplomados[2]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($diplomados[$randdiplomados[2]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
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
        </section> -->
        <!-- <section>
          <div class="container">
            <div class="row">
              <div class="col-md-4">
                <div class="kf_edu2_heading1">
                  <h3 class="ugj_title_bb_doble">Acuerdo 286</h3>
                </div>
              </div>
              <div class="kf_edu2_tab_des">
                <div class="col-md-12">
                  <div class="tab-content lic-286">
                    <div class="row ugj_ctn_ofertas_flex">
                      <?php if (!empty($acuerdo286)){ ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$acuerdo286[$randacuerdo286[0]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[0]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$acuerdo286[$randacuerdo286[0]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[0]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[0]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[0]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$acuerdo286[$randacuerdo286[1]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[1]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$acuerdo286[$randacuerdo286[1]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[1]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[1]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[1]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
                            </a>
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                          <div class="ugj_ctn_ofertas_item">
                            <a href="<?=base_url()?>oferta_academica/cursos/<?=$acuerdo286[$randacuerdo286[2]] -> oe_url?>" class="hvr-underline-from-center" title="Contaduría">
                              <p>
                                <span class="ugj_title2"><?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[2]] -> oe_nombre, "UTF-8"))?></span>
                              </p>
                              <div class="img">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$acuerdo286[$randacuerdo286[2]] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[2]] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[2]] -> oe_nombre, "UTF-8"))?>">
                              </div>
                              <p class="ugj_text_left"><?php echo substr(ucfirst(mb_strtolower($acuerdo286[$randacuerdo286[2]] -> oe_descripcion, "UTF-8")), 0, 100).'...'?></p>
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
        </section> -->
        <!-- <div class="wavesUp">
          <img src="<?=base_url()?>images/waves/waveUp.webp" alt="">
        </div> -->
        <div class="ugj_ctn_gray">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12">
                <h3 class="ugj_title_bb_doble">Becas Instituto Gauss Jordan</h3>
              </div>
            </div>
            <div class="row ugj_ctn_oa">
              <div class="col-md-7 aBIL animate__animated">
                <section>
                  <p class="ugj_text">Inicia tus estudios en el Instituto Gauss Jordan con una beca de hasta el <b>65%.</b><br><br><br><br></p>
                  <a href="<?=base_url()?>becas" class="btn_main">Becas Instituto Gauss Jordan</a>
                </section>
              </div>
              <div class="col-md-5 aZoom animate__animated">
                <img src="<?=base_url()?>images/backgrounds/becas.webp" alt="Instituto Gauss Jordan | Becas">
              </div>
            </div>
          </div>
        </div>
        <div id="licenciatura" class="col-md-12">
          <div class="container-fluid">
            <div class="row ugj_f_l_w_100 ugj_p_2_5_0">
              <div class="col-md-12">
                <h3 class="ugj_title_bb_doble">Admisión</h3>
              </div>
              <div class="row ugj_ctn_oa">
                <div class="col-md-5 aZoom animate__animated">
                  <img src="<?=base_url()?>images/backgrounds/nuevo_ingreso.webp" alt="Admisión">
                </div>
                <div class="col-md-7 aBIL animate__animated">
                  <section>
                    <p class="ugj_text">Conoce el proceso diseñado para que tu admisión en el nivel académico de tu elección sea una experiencia agradable y sencilla.</p>
                    <br><br><br>
                    <a href="<?=base_url()?>admision/nuevo-ingreso" class="btn_main">Nuevo ingreso</a>
                    <a href="<?=base_url()?>admision/reinscripcion" class="btn_main">Reinscripción</a>
                  </section>
                </div>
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

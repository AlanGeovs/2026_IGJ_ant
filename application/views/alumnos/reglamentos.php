      <div class="kf_inr_banner ugj_bann_reg">
        <div class="container ctn-breadcrumb">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h1>Reglamentos</h1>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li><a href="<?=base_url()?>"><i class="fas fa-home"></i></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>">Alumnos</a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>alumnos/reglamentos">Reglamentos</a></li>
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
                <h3 class="ugj_title_bb_doble">Reglamentos</h3>
                <p class="ugj_text">En esta sección podrás consultar los reglamentos que rigen nuestra vida universitaria.</p>
              </section>
            </div>
            <div class="col-md-5 aZoom animate__animated">
              <img src="<?=base_url()?>images/backgrounds/reglamentos.webp" alt="Reglamentos">
            </div>
          </div>
          <section id="diplomados">
            <div class="container">
              <div class="row ugj_f_l_w_100 ugj_p_2_5_0">
                <div class="col-md-12">
                  <h3 class="ugj_title_bb">Reglamentos</h3>
                </div>
                <div class="ugj_f_l_w_100 edu2_testemonial_slider_wrap ugj_ctn_reg">
                  <div id="owl-demo-9">
                    <?php if (!empty($reglamentos)){
                      foreach ($reglamentos as $reglamento) { ?>
                        <div class="item aZoom animate__animated">
                          <div class="edu_testemonial_wrap reglamentos">
                            <figure>
                              <a href="<?=base_url()."docs/reglamentos-2021-1/".$reglamento -> r_url?>" target="_blank">
                                <img src="<?=base_url()?>images/iconos/<?=$reglamento -> r_imagen?>" alt="<?=$reglamento -> r_imagen_alt?>"/>
                              </a>
                            </figure>
                            <div class="kode-text">
                              <a href="<?=base_url()."docs/reglamentos-2021-1/".$reglamento -> r_url?>" target="_blank">
                                <?=$reglamento -> r_nombre?>
                              </a>
                            </div>
                          </div>
                        </div>
                      <?php }
                    } ?>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>

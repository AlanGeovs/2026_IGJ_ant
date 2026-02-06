      <div class="kf_inr_banner <?=$oferta_academica -> oa_banner?>">
        <div class="container ctn-breadcrumb">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h1><?=$oferta_academica -> oa_titulo?></h1>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li><a href="<?=base_url()?>"><i class="fas fa-home"></i></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>">Oferta académica</a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>oferta_academica/<?=$oferta_academica -> oa_url?>"><?=$oferta_academica -> oa_titulo?></a></li>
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
            <div class="col-md-7">
              <section>
                <h3 class="ugj_title_bb_doble"><?=$oferta_academica -> oa_titulo?></h3>
                <p class="ugj_text"><?=$oferta_academica -> oa_descripcion?></p>
              </section>
            </div>
            <div class="col-md-5 aZoom animate__animated">
              <img src="<?=base_url()?>images/backgrounds/<?=$oferta_academica -> oa_imagen?>" alt="<?=$oferta_academica -> oa_imagen_alt?>">
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 text-center ugj_ctn_ofertas">
              <section>
                <div class="row ugj_ctn_ofertas_flex">
                  <?php if (!empty($carreras)){
                    $c_count = count($carreras);
                    $num = 1;
                    for ($i=0; $i < $c_count; $i++) { ?>
                      <div class="col-md-4 col-sm-6 col-xs-12 transition-all aZoom animate__animated">
                        <div class="ugj_ctn_ofertas_item">
                          <p>
                            <span><b><?=$num?>. </b></span>
                            <span class="ugj_title2"><?=$carreras[$i] -> oe_nombre?></span>
                          </p>
                          <div class="img">
                            <img src="<?=base_url()?>images/oferta_educativa/<?=$carreras[$i] -> oe_imagen?>" alt="<?=ucfirst(mb_strtolower($carreras[$i] -> oe_nombre, "UTF-8"))?>" title="<?=ucfirst(mb_strtolower($carreras[$i] -> oe_nombre, "UTF-8"))?>">
                          </div>
                          <p class="ugj_text_left"><?php echo substr($carreras[$i] -> oe_descripcion, 0, 100).'...'?></p>
                          <a href="<?=base_url()?>oferta_academica/<?=$oferta_academica -> oa_url?>/<?=$carreras[$i] -> oe_url?>" class="hvr-underline-from-center">CONOCER MÁS</a>
                        </div>
                      </div>
                    <?php $num = $num + 1;
                    }
                  } ?>
                </div>
              </section>
            </div>
          </div>
        </div>
      </div>
    </div>

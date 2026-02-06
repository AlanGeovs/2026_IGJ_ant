      <div class="kf_inr_banner <?=$oferta -> oa_banner?>">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h3><?=$oferta -> oa_titulo?></h3>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li><a href="<?=base_url()?>"><i class="fas fa-home"></i></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>">Oferta</a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>oferta/<?=$oferta -> oa_url?>"><?=$oferta -> oa_titulo?></a></li>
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
                <h3 class="ugj_title_bb_doble"><?=$oferta -> oa_titulo?></h3>
                <p class="ugj_text">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
              </section>
            </div>
            <div class="col-md-5">
              <img src="<?=base_url()?>images/galeria/galeria16.webp" alt="galeria">
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 text-center ugj_ctn_ofertas">
              <div class="row ugj_ctn_ofertas_flex">
                <?php if (!empty($carreras)){
                  $total_carreras = count($carreras);
                  $num = 1;
                  for ($i = 0; $i < $total_carreras; $i++) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12 ugj_ctn_ofertas_item">
                      <p>
                        <span><b><?=$num?>.</b></span>
                        <span class="ugj_title2"><?=$carreras[$i] -> c_carrera?></span>
                      </p>
                      <p class="ugj_text_left"><?php echo substr($carreras[$i] -> c_descripcion, 0, 90).'...'?></p>
                      <!-- <a href="<?=base_url()?>oferta/<?=$oferta -> oa_url?>/<?=$carreras[$i] -> c_url?>" class="hvr-underline-from-center">Conocer más</a> -->
                      <a href="#" class="hvr-underline-from-center">Conocer más</a>
                    </div>
                  <?php $num = $num + 1; }
                } else if(!empty($diplomados)){
                  $total_diplomados = count($diplomados);
                  $num = 1;
                  for ($i = 0; $i < $total_diplomados; $i++) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12 ugj_ctn_ofertas_item">
                      <p>
                        <span><b><?=$num?>. </b></span>
                        <span class="ugj_title2"><?=$diplomados[$i] -> dc_nombre?></span>
                      </p>
                      <p class="ugj_text_left"><?php echo substr($diplomados[$i] -> dc_descripcion, 0, 90).'...'?></p>
                      <!-- <a href="<?=base_url()?>oferta/<?=$oferta -> oa_url?>/<?=$diplomados[$i] -> dc_url?>" class="hvr-underline-from-center">Conocer más</a> -->
                      <a href="#" class="hvr-underline-from-center">Conocer más</a>
                    </div>
                  <?php $num = $num + 1; }
                } else if(!empty($cortas)){
                  $total_cortas = count($cortas);
                  $num = 1;
                  for ($i = 0; $i < $total_cortas; $i++) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12 ugj_ctn_ofertas_item">
                      <p>
                        <span><b><?=$num?>. </b></span>
                        <span class="ugj_title2"><?=$cortas[$i] -> cc_carrera?></span>
                      </p>
                      <p class="ugj_text_left"><?php echo substr($cortas[$i] -> cc_descripcion, 0, 90).'...'?></p>
                      <!-- <a href="<?=base_url()?>oferta/<?=$oferta -> oa_url?>/<?=$cortas[$i] -> cc_url?>" class="hvr-underline-from-center">Conocer más</a> -->
                      <a href="#" class="hvr-underline-from-center">Conocer más</a>
                    </div>
                  <?php $num = $num + 1; }
                } else { }?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

      <div class="kf_inr_banner ugj_bann_egr">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h3> <?=$oferta -> oe_titulo?> </h3>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li> <a href="<?=base_url()?>"> <i class="fas fa-home"> </i> </a> </li>
                    <li> <i class="fas fa-angle-right"> </i> </li>
                    <li> <a href="<?=base_url()?>nosotros"> <?=$oferta -> oe_titulo?> </a> </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="ugj_ctn_gray">
        <div class="container">
          <div class="row" style="margin-bottom:5%;">
            <div class="col-md-7">
              <section style="background-color: #fff; padding: 5% 2%;">
                <h3 class="ugj_title_bb_doble"> <?=$oferta -> oe_titulo?> </h3>
                <p class="ugj_text"> Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. </p>
              </section>
            </div>
            <div class="col-md-5">
              <img src="<?=base_url()?>images/galeria/ugj_gal_na3.Webp" alt="galeria">
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 text-center">
              <section style="background-color: #fff; padding: 5% 2%;">
                <div class="row">
                  <?php if (!empty($modalidades)){
                    $num = 1;
                    for ($i=0; $i < 3; $i++) { ?>
                      <div class="col-md-4">
                        <p>
                          <span style="font-size:35px;"> <b> <?=$num?>. </b> </span>
                          <span class="ugj_title2"> <?=$modalidades[$i] -> cc_carrera?> </span>
                        </p>
                        <p class="ugj_text_left"> <?php echo substr($modalidades[$i] -> cc_descripcion, 0, 100).'...'?> </p>
                        <a href="<?=base_url()?>oferta/carreras-cortas/<?=$modalidades[$i] -> cc_url?>" class="hvr-underline-from-center" style="color: #333; text-decoration: none;"> Conocer más </a>
                      </div>
                    <?php $num = $num + 1;
                    }
                  } ?>
                </div>
                <hr>
                <div class="row">
                  <?php if (!empty($modalidades)){
                    $num = 4;
                    for ($i=3; $i < 6; $i++) { ?>
                      <div class="col-md-4">
                        <p>
                          <span style="font-size:35px;"> <b> <?=$num?>. </b> </span>
                          <span class="ugj_title2"> <?=$modalidades[$i] -> cc_carrera?> </span>
                        </p>
                        <p class="ugj_text_left"> <?php echo substr($modalidades[$i] -> cc_descripcion, 0, 100).'...'?> </p>
                        <a href="<?=base_url()?>oferta/carreras-cortas/<?=$modalidades[$i] -> cc_url?>" class="hvr-underline-from-center" style="color: #333; text-decoration: none;"> Conocer más </a>
                      </div>
                    <?php $num = $num + 1;
                    }
                  } ?>
                </div>
                <hr>
                <div class="row">
                  <?php if (!empty($modalidades)){
                    $num = 7;
                    for ($i=6; $i < 9; $i++) { ?>
                      <div class="col-md-4">
                        <p>
                          <span style="font-size:35px;"> <b> <?=$num?>. </b> </span>
                          <span class="ugj_title2"> <?=$modalidades[$i] -> cc_carrera?> </span>
                        </p>
                        <p class="ugj_text_left"> <?php echo substr($modalidades[$i] -> cc_descripcion, 0, 100).'...'?> </p>
                        <a href="<?=base_url()?>oferta/carreras-cortas/<?=$modalidades[$i] -> cc_url?>" class="hvr-underline-from-center" style="color: #333; text-decoration: none;"> Conocer más </a>
                      </div>
                    <?php $num = $num + 1;
                    }
                  } ?>
                </div>
                <hr>
              </section>
            </div>
          </div>
        </div>
      </div>
    </div>

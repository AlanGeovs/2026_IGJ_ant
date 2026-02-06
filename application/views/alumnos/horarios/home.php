      <div class="kf_inr_banner <?=$oferta -> oe_banner?>">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h3> Horarios de <?=$oferta -> oe_titulo?></h3>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li><a href="<?=base_url()?>"><i class="fas fa-home"></i></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>"> Alumnos </a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>alumnos/horarios"> Horarios </a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>alumnos/horarios/<?=$oferta -> oe_url?>"><?=$oferta -> oe_titulo?></a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <section class="ugj_p_2_5_0">
				<div class="container">
					<div class="row">
						<div class="col-md-8">
							<h4 class="ugj_title_bb_doble"> Selecciona tu Especialidad </h4>
							<div class="course_detail_thumbnail">
								<figure>
									<img src="http://www.gaussjordan.edu.mx/images/horarios-licenciatura.jpg" alt="Horarios de Licicenciaturas"/>
								</figure>
							</div>
							<div class="kf_courses_tabs">
								<ul class="nav nav-tabs" role="tablist">
                  <?php if (!empty($carreras)){
                    foreach ($carreras as $carrera) { ?>
                      <li role="presentation" class="<?php if($carrera -> c_controls == "bacin" OR $carrera -> c_controls == "litur"){ echo "active"; } else { echo ""; } ?>">
    										<a href="#<?=$carrera -> c_controls?>" aria-controls="<?=$carrera -> c_controls?>" role="tab" data-toggle="tab" class="ugj_text"><?=$carrera -> c_carrera?></a>
    									</li>
                    <?php }
                  } ?>
								</ul>
								<div class="tab-content">
                  <?php if (!empty($carreras)){
                    foreach ($carreras as $carrera) {
                      print_r($carrera -> c_horarios);
                    }
                  } ?>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="kf-sidebar">
								<div class="widget widget-recent-posts">
									<h2> Oferta Educativa </h2>
									<ul>
                    <?php if (!empty($ofertas)){
                      foreach ($ofertas as $oferta) { ?>
                        <li>
                          <a href="<?=base_url()?>oferta/<?=$oferta -> oe_url?>">
                            <figure>
                              <img src="<?=base_url()?>images/oferta_academica/<?=$oferta -> oe_imagen?>" alt="<?=$oferta -> oe_imagen_alt?>">
                            </figure>
                          </a>
                          <div class="kode-text">
                            <h6>
                              <a href="<?=base_url()?>oferta/<?=$oferta -> oe_url?>"><?=$oferta -> oe_titulo?></a>
                            </h6>
                          </div>
                        </li>
                      <?php }
                    } ?>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
    </div>

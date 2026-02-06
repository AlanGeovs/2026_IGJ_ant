      <div class="kf_inr_banner <?=$oferta_educativa -> oe_banner?>">
        <div class="container ctn-breadcrumb">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h1><?=$oferta_educativa -> oe_nombre?></h1>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li><a href="<?=base_url()?>"><i class="fas fa-home"></i></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>">Oferta académica</a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>oferta_academica/<?=$oferta_academica -> oa_url?>"><?=$oferta_academica -> oa_titulo?></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>oferta_academica/<?=$oferta_academica -> oa_url?>/<?=$oferta_educativa -> oe_url?>"><?=$oferta_educativa -> oe_nombre?></a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="kf_content_wrap ugj_ctn_modalidad">
        <section>
          <div class="container">
            <div class="row">
              <div class="col-md-9">
                <?php if (!empty($oferta_educativa)){ ?>
                  <div class="kf_courses_detail_wrap">
                    <div class="course_detail_thumbnail">
                      <figure>
                        <img src="<?=base_url()?>images/<?=$oferta_educativa -> oe_imagen?>" alt="<?=$oferta_educativa -> oe_imagen_alt?>">
                      </figure>
                    </div>
                    <div class="kf_courses_tabs">
  										<ul class="nav nav-tabs" role="tablist">
                        <?php if(!empty($oferta_educativa -> oe_objetivo)){ ?>
                          <li role="presentation" class="active">
                            <a href="#objetivo" aria-controls="objetivo" role="tab" data-toggle="tab">Objetivo</a>
    											</li>
                        <?php }
                        if(!empty($oferta_educativa -> oe_perfil_ingreso)){ ?>
  											<li role="presentation">
  												<a href="#ingreso" aria-controls="ingreso" role="tab" data-toggle="tab">Perfil de Ingreso</a>
  											</li>
                        <?php }
                        if(!empty($oferta_educativa -> oe_perfil_egresado)){ ?>
  											<li role="presentation">
  												<a href="#egreso" aria-controls="egreso" role="tab" data-toggle="tab">Perfil de Egreso</a>
  											</li>
                        <?php }
                        if(!empty($oferta_educativa -> oe_campo_laboral)){ ?>
  											<li role="presentation">
  												<a href="#campo_laboral" aria-controls="campo_laboral" role="tab" data-toggle="tab">Campo laboral</a>
  											</li>
                        <?php }
                        if(!empty($oferta_educativa -> oe_horarios)){ ?>
  											<li role="presentation">
  												<a href="#horarios" aria-controls="horarios" role="tab" data-toggle="tab">Horarios</a>
  											</li>
                        <?php }
                        if(!empty($oferta_educativa -> oe_plan_estudios)){ ?>
                          <li role="presentation">
    												<a href="#plan" aria-controls="plan" role="tab" data-toggle="tab">Plan de Estudios</a>
    											</li>
                        <?php } ?>
  										</ul>
  										<div class="tab-content">
  											<!-- INICIO FILTER OBJETIVO --->
                        <?php if(!empty($oferta_educativa -> oe_objetivo)){ ?>
    											<div role="tabpanel" class="tab-pane active" id="objetivo">
    												<div class="kf_courses_detail_des">
    													<div class="course_heading">
    														<h3>Objetivo de la Carrera</h3>
    													</div>
    													<?=$oferta_educativa -> oe_objetivo?>
    												</div>
    											</div>
                        <?php }
                        if(!empty($oferta_educativa -> oe_perfil_ingreso)){ ?>
    											<div role="tabpanel" class="tab-pane" id="ingreso">
    												<div class="kf_courses_detail_des">
    													<div class="course_heading">
    														<h3>Perfil de Ingreso</h3>
    													</div>
                              <?=$oferta_educativa -> oe_perfil_ingreso?>
    												</div>
    											</div>
                        <?php }
                        if(!empty($oferta_educativa -> oe_perfil_egresado)){ ?>
    											<div role="tabpanel" class="tab-pane" id="egreso">
    												<div class="kf_courses_detail_des">
    													<div class="course_heading">
    														<h3>Perfil de Egreso</h3>
    													</div>
    													<?=$oferta_educativa -> oe_perfil_egresado?>
    												</div>
    											</div>
                        <?php }
                        if(!empty($oferta_educativa -> oe_campo_laboral)){ ?>
    											<div role="tabpanel" class="tab-pane" id="campo_laboral">
    												<div class="kf_courses_detail_des">
    													<div class="course_heading">
    														<h3>Campo Laboral</h3>
    													</div>
    													<?=$oferta_educativa -> oe_campo_laboral?>
    												</div>
    											</div>
                        <?php }
                        if(!empty($oferta_educativa -> oe_horarios)){ ?>
    											<div role="tabpanel" class="tab-pane" id="horarios">
                            <div class="study_table_wrap border_none">
    													<div class="widget widget-tag-cloud">
                                <div class="course_heading">
      														<h3>Horarios</h3>
      													</div>
                                <!-- <ul>
    															<li><a href="http://www.gaussjordan.edu.mx/docs/horarios-2022/licenciaturas/contador-publico/LCP-1401.pdf" target="_blank">LCP-1401</a></li>
                                </ul> -->
    														<?=$oferta_educativa -> oe_horarios?>
    													</div>
    												</div>
    											</div>
                        <?php }
                        if(!empty($oferta_educativa -> oe_plan_estudios)){ ?>
                          <div role="tabpanel" class="tab-pane" id="plan">
                            <div class="study_table_wrap border_none">
    													<div class="widget widget-tag-cloud">
                                <ul>
                                  <li><a href="<?=base_url()?>docs/plan-estudios-2022/<?=$oferta_academica -> oa_url?>/<?=$oferta_educativa -> oe_plan_estudios?>" target="_blank">Plan de estudios <i class="fas fa-arrow-down"></i></a></li>
                                </ul>
    													</div>
    												</div>
    											</div>
                        <?php } ?>
  										</div>
  									</div>
                  </div>
                <?php } ?>
              </div>
              <div class="col-md-3">
                <div class="kf-sidebar">
                  <div class="widget widget-categories">
                    <h3>Más <?=$oferta_academica -> oa_titulo?></h3>
                    <ul>
                      <?php if (!empty($menu)) {
                        foreach ($menu as $item) {
                          if ($oferta_educativa -> oe_id != $item -> oe_id) { ?>
                            <li>
                              <a href="<?=base_url()?>oferta_academica/<?=$oferta_academica -> oa_url?>/<?=$item -> oe_url?>" class="transition-all">
                                <i class="fas fa-angle-right"></i>
                                <?=$item -> oe_nombre?>
                              </a>
                            </li>
                          <?php }
                        }
                      } ?>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>

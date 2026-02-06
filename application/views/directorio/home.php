      <div class="kf_inr_banner ugj_bann_dir">
        <div class="container ctn-breadcrumb">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h1>Nuestro Directorio</h1>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li><a href="<?=base_url()?>"><i class="fas fa-home"></i></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?=base_url()?>directorio">Nuestro Directorio</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="ugj_f_l_w_100">
        <section>
          <div class="container">
            <div class="row">
              <div class="col-12">
                <!-- <div class="kf_courses_detail_wrap"> -->
                  <!-- <div class="kf_courses_tabs"> -->
                    <div class="ugj_p_2_5_0">
                      <div class="study_table_wrap">
                        <h6 class="ugj_title_bb_doble">DIRECTORIO</h6>
                        <div class="table-responsive aBIL animate__animated">
                          <table class="table table-bordered">
                            <thead>
                              <tr>
                                <th>Departamento</th>
                                <th>Responsable</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php if (!empty($directorio)) {
  															foreach ($directorio as $row){ ?>
  																<tr>
  													        <td class="ugj_text"><b><?=$row -> dep_departamento?></b></td>
  													        <td class="ugj_text"><a href="mailto:<?=$row -> dir_contacto?>"><?=$row -> dir_contacto?></a></td>
  													      </tr>
  															<?php }
  														} ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  <!-- </div> -->
                <!-- </div> -->
              </div>
              <!-- <div class="col-md-4">
                <div class="kf-sidebar">
                  <div class="widget widget-recent-posts">
                    <h2> Nuestros Cursos y Diplomados </h2>
                    <ul class="sidebar_rpost_des">
                      <ul class="sidebar_rpost_des">
                        <li>
                          <a href="/habilidades-gerenciales/">
                            <figure>
                              <img src="http://www.gaussjordan.edu.mx/inicio/extra-images/gj-dp-hg.jpg" alt="Habilidades gerenciales">
                            </figure>
                          </a>
                          <div class="kode-text">
                            <h6>
                              <a href="/habilidades-gerenciales/">Habilidades gerenciales</a>
                            </h6>
                            <span><i class="fa fa-clock-o"></i>Duración: 120 horas</span>
                          </div>
                        </li>
                    </ul>
                  </div>
                </div>
              </div> -->
            </div>
          </div>
        </section>
      </div>
    </div>

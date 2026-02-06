        <section class="card-mainOE">
            <div class="dflexWrap">
                <div class="cardOE upDown">
                    <div class="dflexWrap">
                        <div class="cardBeneficios aZoom animate__animated">
                            <h1 class="text-ginda">
                                <?php if ($oferta_academica -> oa_id == 1) {
                                    echo "Bachillerato";
                                  } else if ($oferta_academica -> oa_id == 2) {
                                    echo "Licenciatura";
                                  } else if ($oferta_academica -> oa_id == 3) {
                                    echo "Curso";
                                  } else if ($oferta_academica -> oa_id == 4) {
                                    echo "Diplomado";
                                  } else { }?>
                                  en 
                                <?=ucfirst(mb_strtolower($oferta_educativa -> oe_nombre, "UTF-8"))?></h1>
                            <br>
                            <p><?=$oferta_educativa -> oe_leyenda?></p>
                            <br>
                            <a href="<?=base_url()?>contacto">Inscríbete ahora</a>
                        </div>
                    </div>
                </div>
                <div class="parallax w100 <?=$oferta_educativa -> oe_banner?>"></div>
            </div>
        </section>
        <section class="cardCarac patrl-3">
            <div class="container">
                <div class="row upDown text-center">
                    <!-- <div class="dflexWrap "> -->
                        <div class="col-md-4 col-xs-12 cardBeneficios aSlideDown animate__animated">
                            <img data-src="<?=base_url()?>images/iconos/calendar.webp" alt="Modalidad" title="Modalidad" class="lazy">
                            <h3 class="text-ginda">Modalidad</h3>
                            <p><strong><?=(!empty($oferta_educativa -> oe_plan == 1))?"Semestral":"Cuatrimestral"?></strong></p>
                        </div>
                        <div class="col-md-4 col-xs-12 cardBeneficios aSlideDown animate__animated">
                            <img data-src="<?=base_url()?>images/iconos/clock.webp" alt="Duración" title="Duración" class="lazy">
                            <h3 class="text-ginda">Duración</h3>
                            <p><strong><?=$oferta_educativa -> oe_ciclos?> ciclos</strong></p>
                        </div>
                        <div class="col-md-4 col-xs-12 cardBeneficios aSlideDown animate__animated">
                            <img data-src="<?=base_url()?>images/iconos/calendarCheck.webp" alt="Inicio" title="Inicio" class="lazy">
                            <h3 class="text-ginda">Inicio</h3>
                            <p><strong><?=$oferta_educativa -> eo_inicioCiclo?></strong></p>
                        </div>
                    <!-- </div> -->
                </div>
            </div>
        </section>
        <section class="card-objet parbl-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 aBIR animate__animated">
                        <h3>Objetivo</h3>
                        <p><?=$oferta_educativa -> oe_objetivo?></p>
                    </div>
                </div>
            </div>
        </section>
        <section class="card-req pa-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 aBIL animate__animated">
                        <ul class="nav nav-tabs nav-justified">
                            <?php if (!empty($oferta_educativa -> oe_perfil_ingreso)){ ?>
                                <li class="active"><a data-toggle="tab" href="#ingreso">Perfil de ingreso</a></li>
                            <?php } if (!empty($oferta_educativa -> oe_perfil_egresado)){ ?>
                                <li><a data-toggle="tab" href="#egreso">Perfil de egreso</a></li>
                            <?php } if (!empty($oferta_educativa -> oe_campo_laboral)){ ?>
                                <li><a data-toggle="tab" href="#laboral">Campo laboral</a></li>
                            <?php } ?>
                        </ul>
                        <div class="tab-content">
                            <div id="ingreso" class="tab-pane fade in active">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <p>Para ingresar a la carrera es importante:</p>
                                            <p><?=$oferta_educativa -> oe_perfil_ingreso?></p>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <img src="<?=base_url()?>images/oferta_educativa/<?=$oferta_educativa -> oe_perfil_ingresoIMG?>" alt="Perfil de ingreso <?=ucwords(mb_strtolower($oferta_educativa -> oe_nombre, 'UTF-8'))?>" title="Perfil de ingreso <?=ucwords(mb_strtolower($oferta_educativa -> oe_nombre, 'UTF-8'))?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div id="egreso" class="tab-pane fade">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <p><?=$oferta_educativa -> oe_perfil_egresado?></p>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <img src="<?=base_url()?>images/oferta_educativa/<?=$oferta_educativa -> oe_perfil_egresadoIMG?>" alt="Perfil de egreso <?=ucwords(mb_strtolower($oferta_educativa -> oe_nombre, 'UTF-8'))?>" title="Perfil de egreso <?=ucwords(mb_strtolower($oferta_educativa -> oe_nombre, 'UTF-8'))?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="laboral" class="tab-pane fade">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <p><?=$oferta_educativa -> oe_campo_laboral?></p>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <img src="<?=base_url()?>images/oferta_educativa/<?=$oferta_educativa -> oe_campo_laboralIMG?>" alt="Campo laboral <?=ucwords(mb_strtolower($oferta_educativa -> oe_nombre, 'UTF-8'))?>" title="Campo laboral <?=ucwords(mb_strtolower($oferta_educativa -> oe_nombre, 'UTF-8'))?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php if (!empty($oferta_educativa -> oe_horarios)){ ?>
            <section class="card-horarios parbl-3">
                <div class="row">
                    <div class="col-md-12">
                        <h3 class="text-center">Horarios</h3>
                        <center class="">
                            <?=$oferta_educativa -> oe_horarios?>
                        </center>
                    </div>
                </div>
            </section>
        <?php } ?>
        <section class="card-planEstudios parbl-3">
            <div class="row">
                <div class="col-md-12">
                    <h3>Plan de estudios</h3>
                    <ul class="nav nav-tabs nav-justified">
                        <li class="active"><a data-toggle="tab" href="#plan1" class="aZoom animate__animated">1°</a></li>
                        <?php for ($i=1; $i < $oferta_educativa -> oe_ciclos; $i++) { ?>
                            <li><a data-toggle="tab" href="#plan<?=$i+1?>" class="aZoom animate__animated"><?=$i+1?>°</a></li>
                        <?php } ?>
                    </ul>
                    <?=$oferta_educativa -> oe_plan_estudios?>
                    <!-- <div class="tab-content aBIL animate__animated">
                        <div id="plan1" class="tab-pane fade in active">
                            <h4 class="text-ginda">Primer semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Introducción a la Comunicación</li>
                                <li><i class="fa-solid fa-angle-right"></i> Historia de los Medio Masivos de Comunicación</li>
                                <li><i class="fa-solid fa-angle-right"></i> Lingüística</li>
                                <li><i class="fa-solid fa-angle-right"></i> Antropología Filosófica</li>
                                <li><i class="fa-solid fa-angle-right"></i> Metodología de la Investigación I</li>
                                <li><i class="fa-solid fa-angle-right"></i> Informática</li>
                                <li><i class="fa-solid fa-angle-right"></i> Inglés I</li>
                            </ul>
                        </div>
                        <div id="plan2" class="tab-pane fade">
                            <h4 class="text-ginda">Segundo semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Teorías Clásicas de la Comunicación </li>
                                <li><i class="fa-solid fa-angle-right"></i> Historia Mundial</li>
                                <li><i class="fa-solid fa-angle-right"></i> Expresión Oral</li>
                                <li><i class="fa-solid fa-angle-right"></i> Sociología de la Comunicación</li>
                                <li><i class="fa-solid fa-angle-right"></i> Metodología de la Investigación II</li>
                                <li><i class="fa-solid fa-angle-right"></i> Inglés II</li>
                            </ul>
                        </div>
                        <div id="plan3" class="tab-pane fade">
                            <h4 class="text-ginda">Tercer semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Teorías Contemporáneas de la Comunicación</li>
                                <li><i class="fa-solid fa-angle-right"></i> Historia de México</li>
                                <li><i class="fa-solid fa-angle-right"></i> Redacción</li>
                                <li><i class="fa-solid fa-angle-right"></i> Filosofía de la Comunicación</li>
                                <li><i class="fa-solid fa-angle-right"></i> Estadística</li>
                                <li><i class="fa-solid fa-angle-right"></i> Inglés</li>
                            </ul>
                        </div>
                        <div id="plan4" class="tab-pane fade">
                            <h4 class="text-ginda">Cuarto semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Periodismo I</li>
                                <li><i class="fa-solid fa-angle-right"></i> Literatura I</li>
                                <li><i class="fa-solid fa-angle-right"></i> Semiótica</li>
                                <li><i class="fa-solid fa-angle-right"></i> Fotografía</li>
                                <li><i class="fa-solid fa-angle-right"></i> Guionismo</li>
                                <li><i class="fa-solid fa-angle-right"></i> Procesos Administrativos</li>
                            </ul>
                        </div>
                        <div id="plan5" class="tab-pane fade">
                            <h4 class="text-ginda">Quinto semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Periodismo II</li>
                                <li><i class="fa-solid fa-angle-right"></i> Literatura II</li>
                                <li><i class="fa-solid fa-angle-right"></i> Fotografía II</li>
                                <li><i class="fa-solid fa-angle-right"></i> Contexto Político, Social y Económico de México</li>
                                <li><i class="fa-solid fa-angle-right"></i> Psicología Social</li>
                                <li><i class="fa-solid fa-angle-right"></i> Planeación de la Comunicación</li>
                            </ul>
                        </div>
                        <div id="plan6" class="tab-pane fade">
                            <h4 class="text-ginda">Sexto semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Producción Editorial</li>
                                <li><i class="fa-solid fa-angle-right"></i> Comunicación Organizacional</li>
                                <li><i class="fa-solid fa-angle-right"></i> Producción en Radio I</li>
                                <li><i class="fa-solid fa-angle-right"></i> Historia del Cine</li>
                                <li><i class="fa-solid fa-angle-right"></i> Legislación de la Comunicación</li>
                                <li><i class="fa-solid fa-angle-right"></i> Mercadotecnia</li>
                            </ul>
                        </div>
                        <div id="plan7" class="tab-pane fade">
                            <h4 class="text-ginda">Séptimo semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Opinión Pública I</li>
                                <li><i class="fa-solid fa-angle-right"></i> Psicología de la Comunicación</li>
                                <li><i class="fa-solid fa-angle-right"></i> Producción en la Radio II</li>
                                <li><i class="fa-solid fa-angle-right"></i> Lenguaje Cinematográfico</li>
                                <li><i class="fa-solid fa-angle-right"></i> Administración de Recursos Humanos</li>
                                <li><i class="fa-solid fa-angle-right"></i> Publicidad</li>
                            </ul>
                        </div>
                        <div id="plan8" class="tab-pane fade">
                            <h4 class="text-ginda">Octavo semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Opinión Pública II</li>
                                <li><i class="fa-solid fa-angle-right"></i> Diseño y Producción Digital I</li>
                                <li><i class="fa-solid fa-angle-right"></i> Producción de Televisión I</li>
                                <li><i class="fa-solid fa-angle-right"></i> Crítica de Cine</li>
                                <li><i class="fa-solid fa-angle-right"></i> Crítica de Arte</li>
                                <li><i class="fa-solid fa-angle-right"></i> Relaciones Públicas</li>
                            </ul>
                        </div>
                        <div id="plan9" class="tab-pane fade">
                            <h4 class="text-ginda">Noveno semestre</h4>
                            <ul>
                                <li><i class="fa-solid fa-angle-right"></i> Seminario de Comunicación</li>
                                <li><i class="fa-solid fa-angle-right"></i> Diseño y Producción Digital II</li>
                                <li><i class="fa-solid fa-angle-right"></i> Producción de Televisión II</li>
                                <li><i class="fa-solid fa-angle-right"></i> Producción Cinematográfica</li>
                                <li><i class="fa-solid fa-angle-right"></i> Ética</li>
                                <li><i class="fa-solid fa-angle-right"></i> Seminario de Tesis</li>
                            </ul>
                        </div>
                    </div> -->
                </div>
            </div>
        </section>

<!-- <div class="tab-content aBIL animate__animated">
    <div id="plan1" class="tab-pane fade in active">
        <h4 class="text-ginda">Primer semestre</h4>
        <div class="dflexWrap">
            <span class="planEstudio">Matemáticas I</span>
        </div>
    </div>
</div> -->



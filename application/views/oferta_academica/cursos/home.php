        <section class="card-comipems">
            <div class="container-fluid">
                <div class="dflex">
                    <div class="text-cp text-center aBIL animate__animated">
                        <h1 class="text-blue">Curso en <?=$oferta_educativa -> oe_nombre?></h1>
                        <br>
                        <p>Curso registrado ante la Secretaria del Trabajo y Previsión Social.</p>
                    </div>
                    <div class="card-eva aZoom animate__animated">
                        <div class="card-icons card-cursosImg">
                            <div class="dflexWrap">
                                <img src="<?=base_url()?>images/oferta_educativa/<?=$oferta_educativa -> oe_imagen?>" alt="Curso en <?=$oferta_educativa -> oe_nombre?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="card-comCarac">
            <?=(!empty($oferta_educativa -> oe_perfil_ingreso))?$oferta_educativa -> oe_perfil_ingreso:""?>
            <!-- <div class="aBIL animate__animated">
                <h3 class="text-dorado">Contenidos</h3>
                <div class="dflexWrap">
                    <span class="planEstudio">Excepciones</span>
                </div>
            </div> -->
            <div class="dflexWrap">
                <div class="col-wd60 upDown">
                    <div class="dflexWrap aSlideDown animate__animated">
                        <div class="cardBeneficios">
                            <img data-src="<?=base_url()?>images/iconos/books.webp" alt="Material de ejercicios" title="Material de ejercicios" class="lazy">
                            <h3 class="text-dorado">Material de ejercicios</h3>
                            <p>Tendrás acceso a una guía de estudio que abarca todos los contenidos tratados en clase para que practiques a fondo.</p>
                        </div>
                        <div class="cardBeneficios">
                            <img data-src="<?=base_url()?>images/iconos/team.webp" alt="Grupos reducidos" title="Grupos reducidos" class="lazy">
                            <h3 class="text-dorado">Grupos reducidos</h3>
                            <p>Para garantizar una formación de alta calidad, cada grupo tendrá un límite máximo de participantes.</p>
                        </div>
                    </div>
                </div>
                <?=(!empty($oferta_educativa -> oe_perfil_egresado))?$oferta_educativa -> oe_perfil_egresado:""?>
                <!-- <div class="col-wd40 pa-5 aBIR animate__animated">
                    <p class="text-dorado">Modalidad</p>
                    <ol>
                        <li><i class="fa-solid fa-angle-right"></i> <strong>Presencial:</strong> Disfruta de nuestras instalaciones en el Instituto Gauss Jordan, diseñadas para ofrecer un ambiente de aprendizaje óptimo y cómodo.</li>
                        <li><i class="fa-solid fa-angle-right"></i> <strong>Virtual:</strong> Accede al curso desde cualquier lugar mediante la plataforma Microsoft Teams, con la misma calidad educativa que en la modalidad presencial.</li>
                    </ol>
                    <p class="text-dorado">Duración</p>
                    <ol>
                        <li><i class="fa-solid fa-angle-right"></i> <strong>20 horas de curso</strong></li>
                    </ol>
                </div> -->
            </div>
        </section>
        <section class="card-req pa-5">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4 aBIL animate__animated">
                        <h3>Requisitos</h3>
                        <ol>
                            <li><i class="fa-solid fa-angle-right"></i> Acta de nacimiento</li>
                            <li><i class="fa-solid fa-angle-right"></i> CURP</li>
                            <li><i class="fa-solid fa-angle-right"></i> Comprobante de domicilio</li>
                            <li><i class="fa-solid fa-angle-right"></i> Identificación con fotografía</li>
                        </ol>
                    </div>
                    <div class="col-md-5 cardProcess">
                        <h3 class="text-center">Proceso de admisión</h3>
                        <center>
                            <p>
                                <span>1</span>
                                Presentar la documentación
                            </p>
                            <img data-src="<?=base_url()?>images/iconos/arrowDown.webp" alt="Proceso de admisión" title="Proceso de admisión" class="lazy">
                            <p>
                                <span>2</span>
                                Llenar formato de registro
                            </p>
                            <img data-src="<?=base_url()?>images/iconos/arrowDown.webp" alt="Proceso de admisión" title="Proceso de admisión" class="lazy">
                            <p>
                                <span>3</span>
                                Entrega de registro o usuario para sesiones
                            </p>
                        </center>
                    </div>
                    <div class="col-md-3">
                        <img data-src="<?=base_url()?>images/iconos/process.webp" alt="Proceso de admisión" title="Proceso de admisión" class="lazy aZoom animate__animated">
                    </div>
                </div>
            </div>
        </section>
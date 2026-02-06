        <section class="card-Alian mb-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="aBIL animate__animated">
                            <h2 class="ugj_title_bb_doble_center">Galería</h2>
                            <div class="dflexWrapGalery mt-5">
                                <?php  if (!empty($galeria)) {
                                    foreach ($galeria as $photo) { ?>
                                        <div class="galeria aZoom animate__animated">
                                            <img src="<?=base_url()?>images/galeria/<?=$photo -> g_imagen?>" alt="<?=$photo -> g_nombre?>" title="<?=$photo -> g_nombre?>">
                                        </div>
                                    <?php }
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>  
        </section>
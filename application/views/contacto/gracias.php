<?php if(isset($enviado) && $enviado == true): ?>
    <script>
      // Este código le dice a Facebook: "¡Alguien acaba de registrarse!"
      fbq('track', 'Lead', {
        content_name: 'Registro Website',
        status: 'Exitoso'
      });
    </script>
<?php endif; ?>

    <!--<div class="row text-center">
      <img src="<?=base_url()?>images/banners/gracias.webp" alt="Instituto Gauss Jordan | Mensaje enviado" width="100%">
    </div>-->


<section style="padding: 80px 0; background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2 text-center">
                
                <?php if(isset($enviado) && $enviado == true): ?>
                    <div style="background: white; padding: 50px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <i class="fas fa-check-circle" style="font-size: 80px; color: #28a745; margin-bottom: 20px;"></i>
                        <h1 style="color: #124a77; font-weight: bold; margin-bottom: 15px;">¡Mensaje Recibido!</h1>
                        <p style="font-size: 18px; color: #666; line-height: 1.6;">
                            Muchas gracias por interesarte en el <strong>Instituto Gauss Jordan</strong>.<br>
                            Hemos recibido tu información correctamente y un asesor se pondrá en contacto contigo muy pronto.
                        </p>
                        <hr style="margin: 30px 0;">
                        <a href="<?=base_url()?>" class="btn btn-primary btn-lg" style="background-color: #124a77; border: none; padding: 12px 35px; border-radius: 50px;">
                            <i class="fas fa-home"></i> Volver al Inicio
                        </a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <img src="<?=base_url()?>images/banners/gracias.webp" alt="Gracias" class="img-responsive" style="margin: 0 auto; border-radius: 15px;">
                        <div style="margin-top: 30px;">
                             <a href="<?=base_url()?>" class="btn btn-default">Regresar</a>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>
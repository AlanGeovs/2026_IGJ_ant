<!--       <div class="kf_inr_banner ugj_bann_con">
        <div class="container ctn-breadcrumb">
          <div class="row">
            <div class="col-md-12">
              <div class="kf_inr_ban_des">
                <div class="inr_banner_heading">
                  <h1>Contáctanos</h1>
                </div>
                <div class="kf_inr_breadcrumb">
                  <ul>
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><i class="fas fa-angle-right"></i></li>
                    <li><a href="<?= base_url() ?>contacto">Contacto</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> -->
<div class="kf_location_wrap">
  <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15046.856640211534!2d-99.126765!3d19.467887!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x74d45f072569d819!2sInstituto+Especializado+en+Computaci%C3%B3n+y+Administraci%C3%B3n+Gauss+Jordan%2C+A.C.!5e0!3m2!1ses!2smx!4v1547745144147" class="ugj_map" frameborder="0" allowfullscreen></iframe>
  <!-- <div id="map_gaus" class="map-canvas"></div> -->
</div>
<section>
  <div class="container ugj_p_2_5_0 ugj_ctn_cont aZoom animate__animated">
    <div class="row">
      <div class="col-md-4 col-sm-6 col-xs-12">
        <h1 class="ugj_title_bb_doble ugj_title_contacto">Contáctanos -- </h1>
        <?php
        // CSRF (only relevant if enabled in CI config)
        $csrf_name = $this->security->get_csrf_token_name();
        $csrf_hash = $this->security->get_csrf_hash();
        ?>
        <form id="formContacto"
          action="javascript:void(0);"
          method="post"
          novalidate
          data-endpoint="<?= site_url('contacto_api/enviar') ?>">
          <input type="hidden" name="<?= $csrf_name ?>" value="<?= $csrf_hash ?>">
          <div class="inputs_des">
            <span>Nombre Completo</span>
            <input type="text" class="form-control" name="firstname" id="firstname" required minlength="3" maxlength="120" autocomplete="name">
          </div>
          <div class="inputs_des">
            <span>Correo electrónico</span>
            <input type="email" class="form-control" name="email" id="email" required maxlength="160" autocomplete="email">
          </div>
          <div class="inputs_des">
            <span>Número de Teléfono</span>
            <input type="tel" class="form-control" name="phone" id="phone" required minlength="8" maxlength="20" inputmode="tel" autocomplete="tel">
          </div>
          <div class="inputs_des">
            <span>¿Cómo te enteraste de nosotros?</span>
            <select class="form-control" name="branding" id="branding" required>
              <option value="Opcion" selected>Elige una opción</option>
              <option value="Facebook">Facebook</option>
              <option value="Twitter">Twitter</option>
              <option value="Cartel">Cartel</option>
              <option value="Volante">Volante</option>
              <option value="Recomendaciones">Recomendaciones</option>
              <option value="Metro">Metro</option>
              <option value="Visita al Instituto">Visita al Instituto</option>
              <option value="Página Web">Página Web</option>
              <option value="Otro">Otro</option>
            </select>
          </div>
          <div class="inputs_des">
            <span>Comentarios</span>
            <textarea rows="3" cols="80" class="form-control" name="message" id="message" required maxlength="2000"></textarea>
          </div>
          <?php
          // ================== reCAPTCHA DESHABILITADO TEMPORALMENTE ==================
          // Se volverá a habilitar cuando se configure correctamente site_key y secret_key
          // ==========================================================================
          ?>
          <div style="position:absolute;left:-9999px;top:-9999px;height:0;width:0;overflow:hidden;">
            <label>Website</label>
            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
          </div>
          <div class="inputs_des">
            <span id="ugj_con_error"></span>
          </div>
          <div class="inputs_des">
            <input type="submit" name="" value="Enviar" class="ugj_btn btn-block hvr-bounce-to-right ugjR">
          </div>
        </form>
        <script>
          document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formContacto');
            if (!form) return;

            function getField(name) {
              const el = form.querySelector('[name="' + name + '"]');
              return el ? (el.value || '').trim() : '';
            }

            function updateCsrf(data) {
              if (!data || !data.csrf_name || !data.csrf_hash) return;
              const csrfInput = form.querySelector('input[name="' + data.csrf_name + '"]');
              if (csrfInput) csrfInput.value = data.csrf_hash;
            }

            form.addEventListener('submit', async function(e) {
              e.preventDefault();

              const firstname = getField('firstname');
              const email = getField('email');
              const phone = getField('phone');
              const branding = getField('branding');
              const message = getField('message');
              const website = getField('website'); // honeypot

              if (!firstname || firstname.length < 3 || !email || !phone || phone.length < 8 || branding === 'Opcion' || !message) {
                if (window.Swal) Swal.fire({
                  icon: 'warning',
                  title: 'Faltan datos',
                  text: 'Por favor completa correctamente todos los campos.'
                });
                else alert('Por favor completa correctamente todos los campos.');
                return;
              }

              const endpoint = form.getAttribute('data-endpoint') || '';
              if (!endpoint) {
                if (window.Swal) Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: 'No se encontró el endpoint del formulario.'
                });
                else alert('No se encontró el endpoint del formulario.');
                return;
              }

              const fd = new FormData(form);
              fd.set('website', website);

              if (window.Swal) {
                Swal.fire({
                  title: 'Enviando...',
                  text: 'Por favor espera un momento.',
                  allowOutsideClick: false,
                  didOpen: () => Swal.showLoading()
                });
              }

              try {
                const res = await fetch(endpoint, {
                  method: 'POST',
                  body: fd,
                  credentials: 'same-origin',
                  headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                  }
                });

                const rawText = await res.text();
                let data = null;
                try {
                  data = rawText ? JSON.parse(rawText) : null;
                } catch (err) {
                  data = null;
                }

                // Actualizar CSRF si viene en la respuesta
                updateCsrf(data);

                if (!res.ok) {
                  const msg = (data && data.message) ? data.message : 'No se pudo enviar tu mensaje. Intenta nuevamente.';
                  if (window.Swal) Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: msg
                  });
                  else alert(msg);
                  return;
                }

                if (!data) {
                  if (window.Swal) Swal.fire({
                    icon: 'success',
                    title: '¡Listo!',
                    text: 'Tu mensaje fue enviado correctamente.'
                  });
                  else alert('Tu mensaje fue enviado correctamente.');
                  form.reset();
                  return;
                }

                if (data.success) {
                  if (window.Swal) Swal.fire({
                    icon: 'success',
                    title: '¡Listo!',
                    text: data.message || 'Tu mensaje fue enviado correctamente.'
                  });
                  else alert(data.message || 'Tu mensaje fue enviado correctamente.');
                  form.reset();
                  return;
                }

                const msg = data.message || 'No se pudo enviar tu mensaje. Intenta nuevamente.';
                if (window.Swal) Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: msg
                });
                else alert(msg);

              } catch (err) {
                const msg = 'Error de conexión. Intenta nuevamente.';
                if (window.Swal) Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: msg
                });
                else alert(msg);
              }
            });
          });
        </script>
      </div>
      <div class="col-md-4 col-sm-6 col-xs-12">
        <h4 class="ugj_title_bb_doble ugj_title_contacto">Información de Contacto</h4>
        <div class="contact_heading">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            <h6>Ubicación</h6>
            <ul class="contact_meta">
              <li>Dvorak 59, Vallejo, C.P 07870 ,Ciudad de México, México</li>
            </ul>
          </div>
        </div>
        <div class="contact_heading">
          <i class="fas fa-phone"></i>
          <div>
            <h6>Teléfonos</h6>
            <ul class="contact_meta">
              <li>
                <a href="tel:+5555374400">(55) 5537-4400</a>
              </li>
              <li>
                <a href="tel:+5555377009">(55) 5537-7009</a>
              </li>
              <li>
                <a href="tel:+5555372220">(55) 5537-2220</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="contact_heading">
          <!-- <i class="fas fa-phone"></i> -->
          <i class="fa-brands fa-whatsapp"></i>
          <div>
            <h6>WhatsApp</h6>
            <ul class="contact_meta">
              <li>
                <a href="https://wa.me/5532078759?text=Hola+*Instituto+Gauss+Jordan*+" target="__blank">(55) 3207-8759</a>
              </li>
              <li>
                <a href="https://wa.me/5544425705?text=Hola+*Instituto+Gauss+Jordan*+" target="__blank">(55) 4442-5705</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="contact_heading">
          <i class="fas fa-clock"></i>
          <div>
            <h6>Horario de Oficina<br></h6>
            <ul class="contact_meta">
              <li>Lun - Vie 8:00 am - 3:00 pm</li>
            </ul>
          </div>
        </div>
        <div class="contact_heading">
          <i class="fas fa-paper-plane"></i>
          <div>
            <h6>Email</h6>
            <ul class="contact_meta">
              <li><a href="#">contacto@gaussjordan.edu.mx</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-12 col-xs-12 ugj_contacto_rrss">
        <h4 class="ugj_title_bb_doble ugj_title_contacto">Síguenos en Facebook</h4>
        <!-- <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FInstitutoGaussJordan%2F&tabs=timeline&width=400&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe> -->
        <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FInstitutoGaussJordan%2F&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId=1182415409263594" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
        <!-- <h4 class="ugj_title_bb_doble ugj_title_contacto">Síguenos en Instagram</h4>
              <iframe src="https://www.instagram.com/p/CKhpm_un8gw/embed/captioned" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe> -->
      </div>
    </div>
  </div>
</section>
</div>
<!-- <script defer>function initMap(){map=new google.maps.Map(document.getElementById("map_gaus"),{zoom:15,center:new google.maps.LatLng(19.467936219394527, -99.12649003768945),mapId:'35da4ccc248edfa0'});var e={ugj:{icon:"images/iconos/maps.webp"}};[{position:new google.maps.LatLng(19.4678485,-99.12661359999998),type:"ugj"}].forEach(function(o){messageAlert(new google.maps.Marker({animation: google.maps.Animation.BOUNCE,position:o.position,icon:e[o.type].icon,map:map}),"<div><center><strong>Universidad Gauss Jordan</strong><p>Dvorak 59, Vallejo, Gustavo A. Madero, 07870 Ciudad de México, CDMX</p></center></div>")})}function messageAlert(e,o){var n=new google.maps.InfoWindow({content:o});e.addListener("click",function(){n.open(e.get("eco_map_marker"),e)})}var map;</script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBiCDHMhPL0A7Z5B0AejWbHvCl_ny6bhas&callback=initMap"></script> -->
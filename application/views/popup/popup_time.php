  <script type="text/javascript">
    let timerInterval
    Swal.fire({
      icon: '<?=$type?>',
      title: '<?=$title?>',
      html: '<?=$text?>',
      timer: 5000,
      timerProgressBar: false,
      didOpen: () => {
        Swal.showLoading()
        const b = Swal.getHtmlContainer().querySelector('b')
        timerInterval = setInterval(() => {
          b.textContent = Swal.getTimerLeft()
        }, 100)
      },
      willClose: () => {
        clearInterval(timerInterval)
      }
    }).then((result) => {
      /* Read more about handling dismissals below */
      if (result.dismiss === Swal.DismissReason.timer) {
        <?php if ($ruta == "base") { ?>
          window.location.replace("<?=base_url()?>");
        <?php } else { ?>
          window.location.replace(localStorage.getItem("ugj-ruta"));
         <?php } ?>
      }
    })
  </script>

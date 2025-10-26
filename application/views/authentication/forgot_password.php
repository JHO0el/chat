<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('authentication/includes/head.php'); ?>
<body class="authentication forgot-password">
  <div class="container">
      <div class="row flex-center min-vh-100 py-5">
        <div class="col-sm-10 col-md-8 col-lg-5 col-xl-5 col-xxl-3">
          <div class="text-center mb-5">
            <img src="<?php echo base_url('assets/img/logos/crm.png');?>" alt="phoenix" width="100" />
            <h3 class="text-1000 mt-2">
              <?php echo _l('admin_auth_forgot_password_heading'); ?>
            </h3>
          </div>
          <div>
            <?php $this->load->view('authentication/includes/alerts'); ?>
            <?php echo form_open($this->uri->uri_string(), ['id' => 'forgot-form']); ?>
              <?php echo validation_errors('<div class="mb-1 text-center p-2 fw-bold fs--1 alert23 alert-soft-danger">', '</div>'); ?>
              <?php $this->load->view('authentication/includes/alerts'); ?>
              <p style="color:gray;">Ingresa tu correo electrónico y te enviaremos el enlace para restablecer tu contraseña.</p>
              <?php echo render_input('email','admin_auth_forgot_password_email',set_value('email'),'email'); ?>
              <div class="form-group mt-4">
                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-share me-1"></i>Enviar enlace</button>
              </div>
            <?php echo form_close(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
<script src="<?php echo base_url('assets/vendors/fontawesome/all.min.js'); ?>"></script>
<script>
  $('#forgot-form').submit(function() {
        var errors = $('#forgot-form .text-danger').filter(function() {
        var style = $(this).attr('style');
        var id = $(this).attr('id');
        return $(this).is('p') && id && (!style || style.trim() === '');
      });

      if (errors.length === 0) {
            $(this).find('button[type="submit"]').prop('disabled', true).text('Enviando...');
      }
   });
</script>
</body>
</html>

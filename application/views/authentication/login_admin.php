<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('authentication/includes/head.php'); ?>

<body class="login_admin" <?php if (is_rtl()) {
  echo ' dir="rtl"';
} ?>>

  <div class="container">
    <div class="row flex-center min-vh-100 py-5">
      <div class="col-sm-10 col-md-8 col-lg-5 col-xl-5 col-xxl-3">
        <div class="text-center mb-5">
          <img src="<?php echo base_url('assets/img/logos/crm.png');?>" alt="phoenix" width="100" />
          <h3 class="text-1000 mt-2">
            <?php echo _l('admin_auth_login_heading'); ?>
          </h3>
        </div>
        <div>
          <?php $this->load->view('authentication/includes/alerts'); ?>
          <?php echo form_open($this->uri->uri_string(), ['id' => 'login-form']); ?>
          <?php echo validation_errors('<div class="mb-1 text-center p-2 fw-bold fs--1 alert23 alert-soft-danger">', '</div>'); ?>
          <?php hooks()->do_action('after_admin_login_form_start'); ?>
          <div class="mb-3 text-start"><label class="form-label" for="email">
             Correo ElectrÓnico
            </label>
            <div class="form-icon-container"><input class="form-control form-icon-input" id="email" type="email"
                name="email" placeholder="name@example.com" value="" />
                  <span class="fas fa-user text-900 fs--1 form-icon"></span>

                </div>
          </div>
          <div class="mb-3 text-start"><label class="form-label" for="password" >
              <?php echo _l('admin_auth_login_password'); ?>
            </label>
            <div class="form-icon-container">
              <input class="form-control form-icon-input" id="password" type="password" name="password"
                value=""
                placeholder="Password" />
                <span class="fas fa-key text-900 fs--1 form-icon"></span>
            </div>
          </div>
          <?php if (show_recaptcha()) { ?>
            <div class="g-recaptcha" data-sitekey="<?php echo get_option('recaptcha_site_key'); ?>"></div>
          <?php } ?>
          <div class="row flex-between-center mb-7">
            <div class="col-auto">
              <div class="form-check mb-0"><input class="form-check-input" id="remember" type="checkbox"
                  name="remember" /><label class="form-check-label mb-0" for="remember">
                  <?php echo _l('admin_auth_login_remember_me'); ?>
                </label>
              </div>
            </div>
            <div class="col-auto">
              <a class="fs--1 fw-semi-bold" href="<?php echo admin_url('authentication/forgot_password');?>">
                <?php echo _l('admin_auth_login_fp'); ?>
              </a>
            </div>
          </div>
          <button type="submit" class="btn btn-primary w-100 mb-3">
            <?php echo _l('admin_auth_login_button'); ?>
          </button>
          <a href="<?php echo site_url('admin/authentication/register'); ?>"  class="btn btn-phoenix-primary w-100 mb-3">
            Registrarse
          </a>
          <?php hooks()->do_action('before_admin_login_form_close'); ?>
          <?php echo form_close(); ?>
        </div>

      </div>
    </div>
  </div>
  <script src="<?php echo base_url('assets/vendors/fontawesome/all.min.js'); ?>"></script>
  <script>
    $('#login-form').submit(function() {
          var errors = $('#login-form .text-danger').filter(function() {
          var style = $(this).attr('style');
          var id = $(this).attr('id');
          return $(this).is('p') && id && (!style || style.trim() === '');
        });

        if (errors.length === 0) {
              $(this).find('button[type="submit"]').prop('disabled', true).text('Iniciando sesión...');
        }
    });
  </script>
</body>
</html>

<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('authentication/includes/head.php'); ?>

<body class="login_admin" <?php if (is_rtl()) {
  echo ' dir="rtl"';
} ?>>

  <div class="container">
    <div class="row flex-center min-vh-100 py-5">

      <div class="col-sm-10 col-md-8 col-lg-5 col-xl-5 col-xxl-3">
        <!-- <a class="d-flex flex-center text-decoration-none mb-4" href="../../../index.html">
            <div class="d-flex align-items-center fw-bolder fs-5 d-inline-block"><img
                  src="../../../assets/img/icons/logo.png" alt="phoenix" width="58" /></div>
         </a> -->
        <!-- <?php get_company_logo('', 'navbar-brand logo'); ?> -->
        <!-- <?php get_company_logo('','navbar-brand logo'); ?> -->




        <div class="text-center mb-5">
          <img src="<?php echo base_url('assets/img/logos/crm.png');?>" alt="phoenix" width="100" />
          <h3 class="text-1000 mt-2">
            <!-- <?php echo _l('admin_auth_login_heading'); ?> -->
            Registrarse
          </h3>
          <!-- <p class="text-700">Get access to your account</p> -->
        </div>
        <div>
          <?php $this->load->view('authentication/includes/alerts'); ?>

          <?php echo form_open('admin/authentication/register',['id' => 'register-form']); ?>
              <?php echo validation_errors('<div class="mb-1 text-center p-2 fw-bold fs--1 alert23 alert-soft-danger">', '</div>'); ?>
              <?php hooks()->do_action('after_admin_register_form_start'); ?>

              <label class="form-label  mb-2">Datos de la empresa</label>
              <div class="row g-3 mb-3 ">
                  <div class="col-sm-12"><label class="form-label" for="companyName">Nombre</label><input class="form-control form-icon-input" id="companyName" name="companyName" value="" placeholder="Nombre"></div>
              </div>
              <div class="row g-3 mb-3">
              <div class="col-sm-6"><label class="form-label" for="companyPosition">Cargo</label><input class="form-control form-icon-input" id="companyPosition" name="companyPosition" value=""  placeholder="Cargo"></div>
                  <div class="col-sm-6"><label class="form-label" for="companyIndustry">Rubro</label><input class="form-control form-icon-input" id="companyIndustry" name="companyIndustry"  value="" placeholder="Rubro" ></div>
              </div>
              <hr/>
              <label class="form-label mt-3 mb-2">Datos del usuario</label>
              <div class="row g-3 mb-3">
                  <div class="col-sm-6"><label class="form-label" for="firstname">Nombre </label><input class="form-control form-icon-input" id="firstname" name="firstname" placeholder="Nombre" value=""></div>
                  <div class="col-sm-6"><label class="form-label" for="lastname">Apellido </label><input class="form-control form-icon-input" id="lastname" name="lastname" placeholder="Apellido" value=""></div>
                  <div class="col-sm-6"><label class="form-label" for="email">Email address</label><input class="form-control" id="email"  name="email"  placeholder="name@example.com" value=""></div>
                  <div class="col-sm-6"><label class="form-label" for="phone">Teléfono</label><input class="form-control form-icon-input" id="phone" name="phonenumber" placeholder="Teléfono" value=""></div>
              </div>
              <div class="row g-3 mb-3">
                  <div class="col-sm-6"><label class="form-label" for="password">ContraseÑa </label><input class="form-control form-icon-input" id="password" type="password" name="password" placeholder="Contraseña" value="" aria-autocomplete="list"></div>
                  <div class="col-sm-6"><label class="form-label" for="password">Repetir ContraseÑa </label><input class="form-control form-icon-input" id="password" type="password" name="passwordr" placeholder="Repetir Contraseña" value="" aria-autocomplete="list"></div>
              </div>

              <button type="submit" class="btn btn-primary w-100 mb-3">
                Registrarse
              </button>
              <a href="<?php echo admin_url('authentication/'); ?>"  class="btn btn-phoenix-primary w-100 mb-3">
                Iniciar sesión
              </a>
              <?php hooks()->do_action('before_admin_register_form_close'); ?>
          <?php echo form_close(); ?>
        </div>

      </div>
    </div>
  </div>
  <script src="<?php echo base_url('assets/vendors/fontawesome/all.min.js'); ?>"></script>
  <script>
    $('#register-form').submit(function() {
          var errors = $('#register-form .text-danger').filter(function() {
          var style = $(this).attr('style');
          var id = $(this).attr('id');
          return $(this).is('p') && id && (!style || style.trim() === '');
        });

        if (errors.length === 0) {
              $(this).find('button[type="submit"]').prop('disabled', true).text('Registrando...');
        }
    });
  </script>
</body>

</html>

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
            Verificaci√≥n de Correo Electr√≥nico
          </h3>
        </div>
        <div>
          <?php echo form_open('admin/authentication/confirmation_email', array('id'=>'confirmation-form')); ?>
              <?php hooks()->do_action('after_admin_register_form_start'); ?>
              <?php echo validation_errors('<div class="alert alert-soft-danger text-center">', '</div>'); ?>
              <?php $this->load->view('authentication/includes/alerts'); ?>
              <?php if(isset($show_login)) {?>
                <a href="<?php echo site_url(); ?>" class="btn btn-phoenix-primary w-100 mb-3">
                  Ir a iniciar sesi®Æn
                </a>
              <?php }?>
              <?php hooks()->do_action('before_admin_register_form_close'); ?>
          <?php echo form_close(); ?>
        </div>

      </div>
    </div>
  </div>
  <script src="<?php echo base_url('assets/vendors/fontawesome/all.min.js'); ?>"></script>
</body>

</html>

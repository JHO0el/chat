<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="container">
   <div class="row flex-center min-vh-100 py-5">

      <div class="col-sm-10 col-md-8 col-lg-5 col-xl-5 col-xxl-3">
         <!-- <a class="d-flex flex-center text-decoration-none mb-4" href="../../../index.html">
            <div class="d-flex align-items-center fw-bolder fs-5 d-inline-block"><img
                  src="../../../assets/img/icons/logo.png" alt="phoenix" width="58" /></div>
         </a> -->
         <?php get_company_logo('','navbar-brand logo'); ?>
         <img src="<?php echo base_url('assets/img/logos/crm.png');?>" alt="phoenix" width="60" />

         <div class="text-center mb-7">
            <h3 class="text-1000">
               <?php
               echo _l(get_option('allow_registration') == 1 ? 'clients_login_heading_register' : 'clients_login_heading_no_register');
               ?>
            </h3>
            <!-- <p class="text-700">Get access to your account</p> -->
         </div>
         <div>
            <?php echo form_open($this->uri->uri_string(), array('class' => 'login-form')); ?>
            <?php hooks()->do_action('clients_login_form_start'); ?>

            <!-- <button class="btn btn-phoenix-secondary w-100 mb-3"><span
               class="fab fa-google text-danger me-2 fs--1"></span>Sign in with google</button><button
            class="btn btn-phoenix-secondary w-100"><span class="fab fa-facebook text-primary me-2 fs--1"></span>Sign in
            with facebook</button> -->
            <!-- <div class="position-relative">
               <hr class="bg-200 mt-5 mb-4" />
               <div class="divider-content-center">or use email</div>
            </div> -->
            <div class="mb-3 text-start"><label class="form-label" for="email">
                  <?php echo _l('clients_login_email'); ?>
               </label>
               <div class="form-icon-container"><input class="form-control form-icon-input" id="email" type="email"
                     name="email" placeholder="name@example.com" /><span class="fas fa-user text-900 fs--1 form-icon">
                     <?php echo form_error('email'); ?>
                  </span></div>
            </div>
            <div class="mb-3 text-start"><label class="form-label" for="password">
                  <?php echo _l('clients_login_password'); ?>
               </label>
               <div class="form-icon-container">
                  <input class="form-control form-icon-input" id="password" type="password" name="password"
                     placeholder="Password" /><span class="fas fa-key text-900 fs--1 form-icon">
                     <?php echo form_error('password'); ?>
                  </span>
               </div>
            </div>
            <div class="row flex-between-center mb-7">
               <div class="col-auto">
                  <div class="form-check mb-0"><input class="form-check-input" id="remember" type="checkbox"
                        name="remember" /><label class="form-check-label mb-0" for="remember">
                        <?php echo _l('clients_login_remember'); ?>
                     </label>
                  </div>
               </div>

               <div class="col-auto">
                  <a class="fs--1 fw-semi-bold" href="<?php echo site_url('authentication/forgot_password'); ?>">
                     <?php echo _l('customer_forgot_password'); ?>
                  </a>
               </div>

            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">
               <?php echo _l('clients_login_login_string'); ?>
            </button>
            <div class="text-center">
               <?php if (get_option('allow_registration') == 1) { ?>
                     <a href="<?php echo site_url('authentication/register'); ?>" class="fs--1 fw-bold">
                        <?php echo _l('clients_register_string'); ?>
                     </a>
               <?php } ?>
            </div>

            <!-- <div class="form-group">
               <button type="submit" class="btn btn-primary btn-block">
                  <?php echo _l('clients_login_login_string'); ?>
               </button>
               <?php if (get_option('allow_registration') == 1) { ?>
                  <a href="<?php echo site_url('authentication/register'); ?>" class="btn btn-primary btn-block">
                     <?php echo _l('clients_register_string'); ?>
                  </a>
               <?php } ?>
            </div> -->
            <?php hooks()->do_action('clients_login_form_end'); ?>
            <?php echo form_close(); ?>
         </div>

      </div>
   </div>
</div>
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="user-scalable=no, width=device-width, initial-scale=1, maximum-scale=1">
  <title>
    EasyCrm
  </title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/plugins/bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/theme-rtl.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/theme.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/user-rtl.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/user.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/index.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/index.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/index.css">
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&amp;display=swap"
    rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
  <script>
    var phoenixIsRTL = window.config.config.phoenixIsRTL;
    if (phoenixIsRTL) {
      var linkDefault = document.getElementById('style-default');
      var userLinkDefault = document.getElementById('user-style-default');
      linkDefault.setAttribute('disabled', true);
      userLinkDefault.setAttribute('disabled', true);
      document.querySelector('html').setAttribute('dir', 'rtl');
    } else {
      var linkRTL = document.getElementById('style-rtl');
      var userLinkRTL = document.getElementById('user-style-rtl');
      linkRTL.setAttribute('disabled', true);
      userLinkRTL.setAttribute('disabled', true);
    }
  </script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
        #map {
            height: 400px;
            width: 100%;
        }
        .text-800{
  color: #108ae0  !important;
}
.text-900{
  color: #108ae0  !important;
}
    </style>
  <?php hooks()->do_action('app_admin_authentication_head'); ?>
</head>
  <body>
    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main style="--phoenix-scroll-margin-top: 1.2rem;">
              <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">
                Launch demo modal
              </button>
              <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal">
                Launch demo modal
              </button> -->
              <!-- Modal -->
              <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                      <h5 class="modal-title" >Inicia sesión!</h5>
                    </div>
                    <div class="modal-body">
                      <div>
                        <!-- <div id="result-message"> -->
                        <div id="result-message" class="d-none text-center p-2 fw-bold fs--1 alert23 "></div>
                        <!-- </div> -->
                        <!-- <form id="login-form"> -->
                        <?php echo form_open('admin/authentication/auth', ['id' => 'login-form']); ?>
                          <div class="mb-3 text-start"><label class="form-label" for="email">
                            Correo ElectrÓnico
                            </label>
                            <div class="form-icon-container"><input class="form-control form-icon-input" id="email" type="email"
                                name="email" placeholder="name@example.com" value="" />
                                  <span class="fas fa-user text-800 fs--1 form-icon"></span>
                                </div>
                          </div>
                          <div class="mb-3 text-start"><label class="form-label" for="password" >
                              <?php echo _l('admin_auth_login_password'); ?>
                            </label>
                            <div class="form-icon-container">
                              <input class="form-control form-icon-input" id="password" type="password" name="password"
                                value=""
                                placeholder="Password" />
                                <span class="fas fa-key text-800 fs--1 form-icon"></span>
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
                          <div class="px-1">
                            <button type="submit" class="btn btn-primary btn-yellow  w-100 mb-3">
                              <span><?php echo _l('admin_auth_login_button'); ?></span>
                            </button>
                            <a id="show-register"  class="btn btn-phoenix-primary w-100 mb-3">
                              Registrarse
                            </a>
                          </div>
                        <!-- </form> -->
                        <?php echo form_close(); ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                      <h5 class="modal-title" >Regístrate!</h5>
                    </div>
                    <div class="modal-body">
                      <div id="result-message-register" class="d-none text-center p-2 fw-bold fs--1 alert23 "></div>
                      <form id="register-form">
                          <label class="form-label mb-2">Datos de la empresa</label>
                          <div class="row g-3 mb-3 ">
                              <div class="col-sm-12"><label class="form-label" for="companyName">Nombre</label><input class="form-control form-icon-input" id="companyName" name="companyName" value="" placeholder="Nombre"></div>
                          </div>
                          <div class="row g-3 mb-3">
                          <div class="col-6 col-md-6"><label class="form-label" for="companyPosition">Cargo</label><input class="form-control form-icon-input" id="companyPosition" name="companyPosition" value=""  placeholder="Cargo"></div>
                          <div class="col-6 col-md-6"><label class="form-label" for="companyIndustry">Rubro</label><input class="form-control form-icon-input" id="companyIndustry" name="companyIndustry"  value="" placeholder="Rubro" ></div>
                          </div>
                          <hr/>
                          <label class="form-label mt-3 mb-2">Datos del usuario</label>
                          <div class="row g-3 mb-3">
                              <div class="col-6 col-md-6"><label class="form-label" for="companyFirstname">Nombre </label><input class="form-control form-icon-input" id="companyFirstname" name="companyFirstname" placeholder="Nombre" value=""></div>
                              <div class="col-6 col-md-6"><label class="form-label" for="companyLastname">Apellido </label><input class="form-control form-icon-input" id="companyLastname" name="companyLastname" placeholder="Apellido" value=""></div>
                              <div class="col-6 col-md-6"><label class="form-label" for="companyEmail">Email address</label><input class="form-control" type="email" id="companyEmail"  name="companyEmail"  placeholder="name@example.com" value=""></div>
                              <div class="col-6 col-md-6"><label class="form-label" for="companyPhonenumber">Teléfono</label><input class="form-control form-icon-input" id="companyPhonenumber" name="companyPhonenumber" placeholder="Teléfono" value=""></div>
                          </div>
                          <div class="row g-3 mb-3">
                              <div class="col-6 col-md-6"><label class="form-label" for="companyPassword">ContraseÑa </label><input class="form-control form-icon-input" id="companyPassword" type="password" name="companyPassword" placeholder="Contraseña" value="" aria-autocomplete="list"></div>
                              <div class="col-6 col-md-6"><label class="form-label" for="companyPasswordr">Repetir ContraseÑa </label><input class="form-control form-icon-input" id="companyPasswordr" type="password" name="companyPasswordr" placeholder="Repetir contraseña" value="" aria-autocomplete="list"></div>
                          </div>
                          <div>
                            <button type="submit" class="btn btn-primary btn-yellow  w-100 mb-3">
                              <span>Registrarse</span>
                            </button>
                            <a id="show-login"  class="btn btn-phoenix-primary w-100 mb-3">
                              Iniciar sesión
                            </a>
                          </div>
                        </form>
                    </div>
                    </div>
                    <!-- <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div> -->
                  </div>
                </div>
              </div>
              <div class="modal fade" id="welcome-modal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-body">
                      <div class="f-right">
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="text-center">
                        <svg width="50" height="50" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <rect width="48" height="48" fill="white" fill-opacity="0.01"></rect> <path d="M24 4L29.2533 7.83204L35.7557 7.81966L37.7533 14.0077L43.0211 17.8197L41 24L43.0211 30.1803L37.7533 33.9923L35.7557 40.1803L29.2533 40.168L24 44L18.7467 40.168L12.2443 40.1803L10.2467 33.9923L4.97887 30.1803L7 24L4.97887 17.8197L10.2467 14.0077L12.2443 7.81966L18.7467 7.83204L24 4Z" fill="#2F88FF" stroke="#f3c41b" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M17 24L22 29L32 19" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                      </div>
                      <div>
                        <h3 class="fw-black text-blue text-center mt-3">¡Bienvenido a <span class="">EasyCrm!</span></h3>
                      </div>

                      <div class="d-flex gap-2 mt-4 align-items-start">

                           <div class="fw-semi-bold">
                            <p>¡Felicidades! Tu cuenta ha sido activada con una <b>prueba de 15 días</b>, lo que te permitirá explorar y experimentar todas las funcionalidades que ofrecemos sin restricciones.</p>
                            <p>Aprovecha este tiempo para descubrir <b>todas las herramientas y beneficios</b> que tenemos disponibles para ti.</p>
                            <p>Si necesitas ayuda en cualquier momento, nuestro equipo de soporte está aquí para asistirte.</p>
                          </div>
                      </div>

                      <button class="btn btn-success btn-blue w-100 mt-3 fs-0" id="btn-automatic-login" onclick="automatic_login()">Ingresar</button>

                    </div>
                  </div>
                </div>
              </div>


              <div class="bg-white sticky-top landing-navbar" data-navbar-shadow-on-scroll="data-navbar-shadow-on-scroll">
        <nav class="navbar navbar-expand-lg container px-3 px-lg-7 px-xxl-3"><a class="navbar-brand flex-1 flex-lg-grow-0" href="https://www.easycrm.top">
            <div class="d-flex align-items-center">
              <img src="<?php echo base_url('assets/img/logos/logocrmog.png');?>" alt="phoenix" width="80" style="
                  /* -webkit-filter: drop-shadow(5px 5px 5px #222); */
                  filter: drop-shadow(1px 5px 18px #22223455);
              ">
              <p class="logo-text ms-2"></p>
            </div>
          </a>
          <div class="d-lg-none">
            <div class="theme-control-toggle fa-icon-wait px-2">
              <input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggleSm" />
              <label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggleSm" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="moon"></span></label>
              <label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggleSm" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="sun"></span></label>
            </div>
          </div>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- <div class="border-bottom border-bottom-lg-0 mb-2">
              <div class="search-box d-inline d-lg-none">
                <form class="position-relative" data-bs-toggle="search" data-bs-display="static">
                  <input class="form-control search-input search rounded-pill my-4" type="search" placeholder="Search" aria-label="Search" />
                  <span class="fas fa-search search-box-icon"></span>
                </form>
              </div>
            </div> -->
            <ul class="navbar-nav me-auto mb-2 mx-2 mb-lg-0 menu menu-3">
              <li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2 active" aria-current="page" href="<?php echo site_url('landing') ; ?>">Inicio</a></li>
              <li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2" href="<?php echo site_url('landing') . '#feature'; ?>" >¿Por que nosotros?</a></li>
              <li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2" href="#">Precios</a></li>
              <li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2" href="#contacto">Contactanos!</a></li>
            </ul>
            <div class="d-grid d-lg-flex align-items-center">
              <div class="nav-item d-flex align-items-center d-none  pe-2">
                <div class="theme-control-toggle fa-icon-wait px-2">
                  <input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggle" />
                  <label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="moon"></span></label>
                  <label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="sun"></span></label>
                </div>
              </div>
              <a class="text-700 hover-text-1100 px-2 d-none d-lg-none lh-sm" href="#" data-bs-toggle="modal" data-bs-target="#searchBoxModal"><span data-feather="search" style="height: 20px; width: 20px;"></span></a><a class="btn btn-link text-900 order-1 order-lg-0 ps-4 me-lg-2" data-bs-toggle="modal" data-bs-target="#loginModal">Iniciar sesión</a><a class="btn btn-phoenix-primary btn-yellow order-0" data-bs-toggle="modal" data-bs-target="#registerModal" ><span class="fw-bold">Regístrate!</span></a>
            </div>
          </div>
        </nav>
      </div>


      <div class="position-relative">
        <div class="bg-holder world-map-bg" style="background-image:url(../../assets/img/bg/bg-13.png);">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder  opacity-25" style="background-image:url(../../assets/img/bg/bg-right-21.png);background-size:auto;background-position:right;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder  mt-9 opacity-25" style="background-image:url(../../assets/img/bg/bg-left-21.png);background-size:auto;background-position:left;">
        </div>
        <!--/.bg-holder-->
       <section id="precios" class="bg-white pt-lg-0 pt-xl-8">
        <div class="bg-holder d-none d-md-block" style="background-image:url(../../assets/img/bg/bg-left-15.png);background-position:left;background-size:auto;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder d-none d-md-block" style="background-image:url(../../assets/img/bg/bg-right-15.png);background-position:right;background-size:auto;">
        </div>
        <!--/.bg-holder-->
        <div class="container position-relative px-lg-7 px-xxl-3">
          <div class="row">
            <div class="col-12 mb-4 text-center text-sm-start">
              <h4 class="text-yellow fw-bolder mb-3">Precios</h4>
              <h2 class="text-blue">Elige la mejor oferta para ti              </h2>
            </div>
            <div class="col-md-6 text-center text-sm-start text-blue">
              <p>Nuestro CRM te permite segmentar a tus clientes, personalizar tus estrategias y
                automatizar tareas repetitivas para que puedas ahorrar tiempo y aumentar tu eficiencia. En Easy CRM
                puedes tener una vista completa de 360° de tus clientes y acceder a toda su información en un solo lugar.</p>
            </div>
            <div class="col-md-6 text-center text-sm-start text-blue">
              <p>Con nuestro CRM, puedes identificar las necesidades de tus clientes y ofrecerles soluciones relevantes,
                 lo que te ayuda a aumentar las ventas y la rentabilidad de tu negocio.</p>
            </div>
          </div>
          <div class="row pt-9 g-3 g-xl-0">
            <div class="col-md-6 col-xl-3">
              <div class="card h-100 rounded-xl-end-0 rounded-start">
                <div class="card-body px-2">
                  <div class="px-4">
                    <div class="text-center pt-5"><img src="../../assets/img/icons/illustrations/pie.png" width="48" height="48" alt="">
                      <h3 class="fw-semi-bold my-4 text-blue">Inicial</h3>
                    </div>
                    <div class="text-center">
                      <h1 class="fw-semi-bold text-yellow">$<span class="fw-bolder">5</span><span class="text-high-blue fs-1 ms-1 fw-bolder">Mes por usuario</span></h1>
                      <h5 class="mb-4 text-900 text-blue"></h5>
                        <button class="btn btn-lg mb-6 w-100 btn-yellow" onclick="buy_pack('Inicial')" style="
                            margin-bottom: 9px !important;
                            background-color: #ff8d07;
                            border-color: #ff8d07;
                            color: white;
                        ">Comprar</button><button class="btn btn-lg mb-6 w-100 btn-outline-primary" data-bs-toggle="modal" data-bs-target="#registerModal">Prueba gratis!</button>
                    </div>
                  </div>
                  <ul class="fa-ul pricing-list text-blue">
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Pipeline de Clientes Potenciales</span>
                    </li><li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Gestion de ventas</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Gestion de clientes</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Envíos de correos automatizados</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Control de gastos</span>
                    </li><li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Automatización de contratos</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Base de conocimiento</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Seguimiento de propuestas</span>
                    </li><li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Control de ventas, notas de crédito y pagos</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Gestion de equipos</span>
                    </li><li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Analítica de negocio básica</span>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-3">
              <div class="card h-100  rounded-top-0 rounded-xl-0 border border-2 border-primary dark__border-primary mt-5 mt-md-0">
                <div class="position-absolute d-flex flex-center bg-primary-100 rounded-top py-1 end-0 start-0 badge-pricing">
                  <p class="text-primary-600 mb-0 dark__text-primary-200">Más popular</p>
                </div>
                <div class="card-body px-2">
                  <div class="px-2" style="
">
                    <div class="text-center pt-5"><img src="../../assets/img/icons/illustrations/bolt.png" width="48" height="48" alt="">
                      <h3 class="fw-semi-bold my-4 text-blue">Estándar</h3>
                    </div>
                    <div class="text-center">
                      <h1 class="fw-semi-bold text-yellow">$<span class="fw-bolder">9</span><span class="text-high-blue fs-1 ms-1 fw-bolder">Mes por usuario</span></h1>
                      <h5 class="mb-4 text-900 text-blue"></h5>
                      <button class="btn btn-lg mb-6 w-100 btn-primary btn-yellow" style="margin-bottom: 9px !important;" onclick="buy_pack('Estándar')" >Comprar</button>
<button class="btn btn-lg mb-6 w-100 btn-outline-primary"  data-bs-toggle="modal" data-bs-target="#registerModal">Prueba gratis!</button>
                    </div>
                  </div>
                  <ul class="fa-ul pricing-list text-blue">
                    <li class="mb-4 d-flex align-items-center" style="font-weight: 800;"><span class="fa-li"><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="" style="--phoenix-text-opacity:1;">+ Plan Inicial</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Tickets de soporte</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Facturación en línea(200 fct.)</span><span class="badge badge-phoenix badge-phoenix-warning ms-2 fs--2">Nuevo</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Objetivos por ejectivo</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Comunicaciones generales</span><span class="badge badge-phoenix badge-phoenix-warning ms-2 fs--2"></span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Gestion de tareas</span>
                    </li><li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Recordatorios y notificaciones</span>
                    </li><li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Analítica avanzada del negocio</span>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-3">
              <div class="card h-100 rounded-start rounded-xl-start-0 mt-5 mt-md-0">
                <div class="card-body px-2">
                  <div class="px-2">
                    <div class="text-center pt-5"><img src="../../assets/img/icons/illustrations/edit.png" width="48" height="50" alt="">
                      <h3 class="fw-semi-bold my-4 text-blue">Empresarial</h3>
                    </div>
                    <div class="text-center text-blue">
                      <h1 class="fw-semi-bold text-yellow">$<span class="fw-bolder">15</span><span class="text-high-blue fs-1 ms-1 fw-bolder">Mes por usuario</span></h1>
                      <h5 class="mb-4 text-900"></h5>
                      <button class="btn btn-lg mb-6 w-100 btn-primary  btn-yellow" style="margin-bottom: 9px !important;" onclick="buy_pack('Empresarial')">Comprar</button>
                      <button class="btn btn-lg mb-6 w-100 btn-outline-primary"  data-bs-toggle="modal" data-bs-target="#registerModal">Prueba gratis!</button>
                    </div>
                  </div>
                  <ul class="fa-ul pricing-list text-blue">
                    <li class="mb-4 d-flex align-items-center"><span style="--phoenix-text-opacity:1;font-weight: 800;">+ Plan Estándar</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Integración con WhatsApp para envio de documentos y cobranza</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-check text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 105.4C451.1 117.9 451.1 138.1 438.6 150.6L182.6 406.6C170.1 419.1 149.9 419.1 137.4 406.6L9.372 278.6C-3.124 266.1-3.124 245.9 9.372 233.4C21.87 220.9 42.13 220.9 54.63 233.4L159.1 338.7L393.4 105.4C405.9 92.88 426.1 92.88 438.6 105.4H438.6z"></path></svg><!-- <span class="fas fa-check text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Integración para con Meta para obtencion de leads</span>
                    </li>
                    <li class="mb-4 d-flex align-items-center"><span class="fa-li"><svg class="svg-inline--fa fa-star text-yellow" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" data-fa-i2svg=""><path fill="currentColor" d="M381.2 150.3L524.9 171.5C536.8 173.2 546.8 181.6 550.6 193.1C554.4 204.7 551.3 217.3 542.7 225.9L438.5 328.1L463.1 474.7C465.1 486.7 460.2 498.9 450.2 506C440.3 513.1 427.2 514 416.5 508.3L288.1 439.8L159.8 508.3C149 514 135.9 513.1 126 506C116.1 498.9 111.1 486.7 113.2 474.7L137.8 328.1L33.58 225.9C24.97 217.3 21.91 204.7 25.69 193.1C29.46 181.6 39.43 173.2 51.42 171.5L195 150.3L259.4 17.97C264.7 6.954 275.9-.0391 288.1-.0391C300.4-.0391 311.6 6.954 316.9 17.97L381.2 150.3z"></path></svg><!-- <span class="fas fa-star text-primary"></span> Font Awesome fontawesome.com --></span><span class="text-800" style="--phoenix-text-opacity:1;">Bot con AI para atencion de clientes en WhatsApp, Web y Messenger</span>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3 ps-xl-3">
              <div class="row g-0 h-100 justify-content-center">
                <div class="col-xl-12">
                  <div class="card h-100 mt-5 mt-md-0">
                    <div class="card-body px-2">
                      <div class="px-2">
                        <div class="text-center pt-5"><img src="../../assets/img/icons/illustrations/shield.png" width="48" height="48" alt="">
                          <h3 class="fw-semi-bold my-4 text-blue">Avanzado</h3>
                        </div>
                        <div class="text-center">
                          <h5 class="mb-4 text-900"></h5>
                          <button class="btn btn-lg mb-6 w-100 btn-outline-primary">Solicitar una sesión</button>
                        </div>
                      </div>
                      <ul class="fa-ul pricing-list" style="
    margin: 0px;
">
                        <li class="mb-4 d-flex align-items-center"><span class="text-800" style="--phoenix-text-opacity:1;font-weight: 800;">+ Plan Empresarial</span>
                    </li>
                        <li class="mb-4 d-flex align-items-center"><span class="text-800" style="--phoenix-text-opacity:1;">Desarrollamos funcionalidades a la necesidad de tu empresa, contactanos para agendar una reunion y comentarte como podemos ayudarte a revolucionar tu empresa</span>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      </div>
      <section class="bg-white pb-lg-6 pb-xl-8">
        <div class="bg-holder d-dark-none" style="background-image:url(../../assets/img/bg/bg-5.png);background-size:auto;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder d-light-none" style="background-image:url(../../assets/img/bg/bg-dark-5.png);background-size:auto;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-left-5.png);background-position:left;background-size:auto;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-right-6.png);background-position:right;background-size:auto;">
        </div>
        <!--/.bg-holder-->
      </section>
      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <!-- <section class="bg-white" id="blog">
        <div class="container px-lg-7 px-xxl-3">
          <div class="row">
            <div class="col-12 mb-4 text-center text-sm-start">
              <h4 class="text-primary fw-bolder mb-3">Blog</h4>
              <h2>Últimos articulos</h2>
            </div>
            <div class="col-lg-6 text-center text-sm-start">
              <p>Entérate de los últimos artículos publicados sobre cómo optimizar tu gestión de clientes con un CRM:              </p>
            </div>
            <div class="col-lg-6 text-center text-sm-start">
              <p></p>
            </div>
          </div>
          <div class="row h-100 g-3 justify-content-center">
            <div class="col-sm-6 col-lg-3 mb-3 mb-md-0">
              <div class="card text-white h-100"><img class="rounded-top h-100 fit-cover" src="<?php echo base_url('assets/img/blog/blog-1.png');?>" alt="..." />
                <div class="card-body rounded-top">
                  <div class="d-flex align-items-cente mb-3">
                    <div class="d-flex align-items-center me-3"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-eye text-500 me-1"></span><span class="text-900 fs--2 lh-1">2563</span></a></div>
                    <div class="d-flex align-items-center me-3"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-heart text-500 me-1"></span><span class="text-900 fs--2 lh-1">125</span></a></div>
                    <div class="d-flex align-items-center"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-comment text-500 me-1"></span><span class="text-900 fs--2 lh-1">125</span></a></div>
                  </div><span class="badge badge-phoenix badge-phoenix-primary mb-2">SEO</span>
                  <h4 class="fw-bold mb-3 lh-sm line-clamp-2">Top 10 ways to Ace SEO for your business</h4><a class="btn-link px-0 d-flex align-items-center fs--1 fw-bold" href="#!" role="button">Read more<span class="fa-solid fa-angle-right ms-2"></span></a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3 mb-3 mb-md-0">
              <div class="card text-white h-100"><img class="rounded-top h-100 fit-cover" src="<?php echo base_url('assets/img/blog/blog-2.png');?>" alt="..." />
                <div class="card-body rounded-top">
                  <div class="d-flex align-items-cente mb-3">
                    <div class="d-flex align-items-center me-3"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-eye text-500 me-1"></span><span class="text-900 fs--2 lh-1">1256</span></a></div>
                    <div class="d-flex align-items-center me-3"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-heart text-500 me-1"></span><span class="text-900 fs--2 lh-1">325</span></a></div>
                    <div class="d-flex align-items-center"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-comment text-500 me-1"></span><span class="text-900 fs--2 lh-1">32</span></a></div>
                  </div><span class="badge badge-phoenix badge-phoenix-primary mb-2">Marketing</span>
                  <h4 class="fw-bold mb-3 lh-sm line-clamp-2">Top 12 Marketing strategies you can take</h4><a class="btn-link px-0 d-flex align-items-center fs--1 fw-bold" href="#!" role="button">Read more<span class="fa-solid fa-angle-right ms-2"></span></a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3 mb-3 mb-md-0">
              <div class="card text-white h-100"><img class="rounded-top h-100 fit-cover" src="<?php echo base_url('assets/img/blog/blog-3.png');?>" alt="..." />
                <div class="card-body rounded-top">
                  <div class="d-flex align-items-cente mb-3">
                    <div class="d-flex align-items-center me-3"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-eye text-500 me-1"></span><span class="text-900 fs--2 lh-1">142</span></a></div>
                    <div class="d-flex align-items-center me-3"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-heart text-500 me-1"></span><span class="text-900 fs--2 lh-1">123</span></a></div>
                    <div class="d-flex align-items-center"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-comment text-500 me-1"></span><span class="text-900 fs--2 lh-1">22</span></a></div>
                  </div><span class="badge badge-phoenix badge-phoenix-primary mb-2">Marketing</span>
                  <h4 class="fw-bold mb-3 lh-sm line-clamp-2">The top 7 methods to improve as a marketer</h4><a class="btn-link px-0 d-flex align-items-center fs--1 fw-bold" href="#!" role="button">Read more<span class="fa-solid fa-angle-right ms-2"></span></a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3 mb-3 mb-md-0">
              <div class="card text-white h-100"><img class="rounded-top h-100 fit-cover" src="<?php echo base_url('assets/img/blog/blog-4.png');?>" alt="..." />
                <div class="card-body rounded-top">
                  <div class="d-flex align-items-cente mb-3">
                    <div class="d-flex align-items-center me-3"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-eye text-500 me-1"></span><span class="text-900 fs--2 lh-1">2563</span></a></div>
                    <div class="d-flex align-items-center me-3"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-heart text-500 me-1"></span><span class="text-900 fs--2 lh-1">325</span></a></div>
                    <div class="d-flex align-items-center"><a class="btn-link text-decoration-none d-flex align-items-center" href="#!"><span class="fa-solid fa-comment text-500 me-1"></span><span class="text-900 fs--2 lh-1">112</span></a></div>
                  </div><span class="badge badge-phoenix badge-phoenix-primary mb-2">Tech</span>
                  <h4 class="fw-bold mb-3 lh-sm line-clamp-2">Best places for a tech job in U.S</h4><a class="btn-link px-0 d-flex align-items-center fs--1 fw-bold" href="#!" role="button">Read more<span class="fa-solid fa-angle-right ms-2"></span></a>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center mt-6"><a class="btn btn-outline-primary" href="#!">View All<span class="fa-solid fa-angle-right ms-2"></span></a></div>
        </div>
      </section> -->
      <!-- <section> close ============================-->
      <!-- ============================================-->
      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="bg-white">
        <div class="container px-lg-7 px-xxl-3">
          <div id="contacto"  class="row g-5 g-lg-5">
            <div class="col-md-6 mb-5 mb-md-0 text-center text-md-start">
              <h3 class="mb-3 text-blue">Estemos en contacto</h3>
              <p class="mb-5 text-blue">EasyCRM está disponible para tus necesidades en todo momento.</p>
              <div class="d-flex flex-column align-items-center align-items-md-start gap-3 gap-md-0">
                <div class="d-md-flex align-items-center">
                  <div class="icon-wrapper shadow-info"><span class="uil uil-phone text-yellow light fs-4 z-index-1 ms-2"></span></div>
                  <div class="flex-1 ms-3"><a class="link-900 text-blue" href="tel:+871406-7509">(591) 77807194</a></div>
                </div>
                <div class="d-md-flex align-items-center">
                  <div class="icon-wrapper shadow-info"><span class="uil uil-envelope text-yellow light fs-4 z-index-1 ms-2"></span></div>
                  <div class="flex-1 ms-3"><a class="fw-semi-bold text-900" href="mailto:phoenix@email.com">servicios@easycrm.company</a></div>
                </div>
                <div class="mb-6 d-md-flex align-items-center">
                  <div class="icon-wrapper shadow-info"><span class="uil uil-map-marker text-yellow light fs-4 z-index-1 ms-2"></span></div>
                  <div class="flex-1 ms-3"><a class="fw-semi-bold text-900" href="#!">Av. Roca y Coronado, C/Postrevalle 102</a></div>
                </div>
                <div class="d-flex"><a href="https://www.facebook.com/ControlFacilito"><span class="fa-brands fa-facebook fs-2 text-primary me-3"></span></a></a><a href="https://www.linkedin.com/company/controlfacilito/"><span class="fa-brands fa-linkedin-in fs-2 text-primary"></span></a></div>
              </div>
            </div>
            <div class="col-md-6 text-center text-md-start">
              <h3 class="mb-3 text-blue">Déjanos tu mensaje</h3>
              <p class="mb-7 text-blue">Si tienes alguna pregunta o sugerencia , estamos abiertos a aparender, hablanos en cualquier momento.</p>
              <form class="row g-4" id="contactForm">
                <div class="col-12">
                  <input class="form-control bg-white" type="text" name="contact_name" placeholder="Nombre" required="required" />
                </div>
                <div class="col-6">
                  <input class="form-control bg-white" type="email" name="contact_email" placeholder="Email" required="required" />
                </div>
                <div class="col-6">
                  <input class="form-control bg-white" type="text" name="contact_phone"  placeholder="Teléfono, Ej: 77123444" required="required" />
                </div>
                <div class="col-12">
                  <textarea class="form-control bg-white" rows="6" name="contact_message" placeholder="Mensaje" required="required"></textarea>
                </div>
                <div class="col-12 d-grid">
                  <button class="btn btn-outline-primary btn-outline-primary-custom" type="submit">Enviar mensaje</button>
                </div>
                <div class="feedback"></div>
              </form>
            </div>
          </div>
        </div>
        <!-- end of .container-->
      </section>
      <div class="position-relative">
        <div class="bg-holder footer-bg" style="background-image:url(../../assets/img/bg/bg-19.png);background-size:cover;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-right-20.png);background-position:right;background-size:auto;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-left-20.png);background-position:left;background-size:auto;">
        </div>
        <!--/.bg-holder-->
        <div class="position-relative">
          <!-- <svg class="w-100 text-white" preserveAspectRatio="none" viewBox="0 0 1920 368" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1920 0.44L0 367.74V0H1920V0.44Z" fill="currentColor"></path>
          </svg> -->
          <!-- ============================================-->
          <!-- <section> begin ============================-->
          <section class="">
            <div class="container px-lg-7 px-xxl-3">
              <div class="row position-relative pt-6">
                <div class="col-12 col-3 col-lg-3 mb-4 order-0 order-sm-0">
                  <a href="#"><img class="mb-3" src="assets/img/logos/logocrmog.png" height="100" alt=""></a>
                </div>
                <div class="col-lg-8 col-12">
                  <div class="row justify-content-between">
                    <div class="col-10 col-12 col-lg-10 mb-3 order-2 order-sm-1">
                      <div class="border-dashed border-start border-primary-light ps-3 mt-sm-3" style="--phoenix-border-opacity: .2;">
                        <h3 class="text-white">EasyCrm</h3>
                        <p class="text-white opacity-50 mb-1">El CRM más facil para cerrar ventas</p>
                        <p class="text-white opacity-50">Incrementa tus ventas con una gestion comercial impecable.</p>
                      </div>
                    </div>
                    <div class="col-2 col-12 col-lg-2 mb-3 order-3 order-sm-2">
                      <div class="border-dashed border-start border-primary-light ps-3" style="--phoenix-border-opacity: .2;">
                      <h5 class="lh-lg fw-bolder mb-2 text-light">Síguenos </h5>
                      <ul class="list-unstyled mb-2">
                        <li class="mb-1"><a class="text-body-quaternary fw-bold" href="https://www.facebook.com/ControlFacilito" data-bs-theme="light">Facebook</a></li>
                        <li class="mb-1"><a class="text-body-quaternary fw-bold" href="https://www.linkedin.com/company/controlfacilito/" data-bs-theme="light">Linkedin</a></li>
                      </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- end of .container-->
          </section>
          <!-- <section> close ============================-->
          <!-- ============================================-->
        </div>
      </div>
      <div class="support-chat-container">
        <div class="container-fluid support-chat">
          <div class="card bg-white">
            <div class="card-header d-flex flex-between-center px-4 py-3 border-bottom">
              <h5 class="mb-0 d-flex align-items-center gap-2">Demo widget<span class="fa-solid fa-circle text-success fs--3"></span></h5>
              <div class="btn-reveal-trigger">
                <button class="btn btn-link p-0 dropdown-toggle dropdown-caret-none transition-none d-flex" type="button" id="support-chat-dropdown" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h text-900"></span></button>
                <div class="dropdown-menu dropdown-menu-end py-2" aria-labelledby="support-chat-dropdown"><a class="dropdown-item" href="#!">Request a callback</a><a class="dropdown-item" href="#!">Search in chat</a><a class="dropdown-item" href="#!">Show history</a><a class="dropdown-item" href="#!">Report to Admin</a><a class="dropdown-item btn-support-chat" href="#!">Close Support</a></div>
              </div>
            </div>
            <div class="card-body chat p-0">
              <div class="d-flex flex-column-reverse scrollbar h-100 p-3">
                <div class="text-end mt-6"><a class="mb-2 d-inline-flex align-items-center text-decoration-none text-1100 hover-bg-soft rounded-pill border border-primary py-2 ps-4 pe-3" href="#!">
                    <p class="mb-0 fw-semi-bold fs--1">I need help with something</p><span class="fa-solid fa-paper-plane text-primary fs--1 ms-3"></span>
                  </a><a class="mb-2 d-inline-flex align-items-center text-decoration-none text-1100 hover-bg-soft rounded-pill border border-primary py-2 ps-4 pe-3" href="#!">
                    <p class="mb-0 fw-semi-bold fs--1">I can’t reorder a product I previously ordered</p><span class="fa-solid fa-paper-plane text-primary fs--1 ms-3"></span>
                  </a><a class="mb-2 d-inline-flex align-items-center text-decoration-none text-1100 hover-bg-soft rounded-pill border border-primary py-2 ps-4 pe-3" href="#!">
                    <p class="mb-0 fw-semi-bold fs--1">How do I place an order?</p><span class="fa-solid fa-paper-plane text-primary fs--1 ms-3"></span>
                  </a><a class="false d-inline-flex align-items-center text-decoration-none text-1100 hover-bg-soft rounded-pill border border-primary py-2 ps-4 pe-3" href="#!">
                    <p class="mb-0 fw-semi-bold fs--1">My payment method not working</p><span class="fa-solid fa-paper-plane text-primary fs--1 ms-3"></span>
                  </a>
                </div>
                <div class="text-center mt-auto">
                  <div class="avatar avatar-3xl status-online"><img class="rounded-circle border border-3 border-white" src="<?php echo base_url('assets/img/team/30.webp');?>" alt="" /></div>
                  <h5 class="mt-2 mb-3">Eric</h5>
                  <p class="text-center text-black mb-0">Ask us anything – we’ll get back to you here or by email within 24 hours.</p>
                </div>
              </div>
            </div>
            <div class="card-footer d-flex align-items-center gap-2 border-top ps-3 pe-4 py-3">
              <div class="d-flex align-items-center flex-1 gap-3 border rounded-pill px-4">
                <input class="form-control outline-none border-0 flex-1 fs--1 px-0" type="text" placeholder="Write message" />
                <label class="btn btn-link d-flex p-0 text-500 fs--1 border-0" for="supportChatPhotos"><span class="fa-solid fa-image"></span></label>
                <input class="d-none" type="file" accept="image/*" id="supportChatPhotos" />
                <label class="btn btn-link d-flex p-0 text-500 fs--1 border-0" for="supportChatAttachment"> <span class="fa-solid fa-paperclip"></span></label>
                <input class="d-none" type="file" id="supportChatAttachment" />
              </div>
              <button class="btn p-0 border-0 send-btn"><span class="fa-solid fa-paper-plane fs--1"></span></button>
            </div>
          </div>
        </div>
        <button class="btn p-0 border border-200 btn-support-chat"><span class="fs-0 btn-text text-primary text-nowrap">Chat demo</span><span class="fa-solid fa-circle text-success fs--1 ms-2"></span><span class="fa-solid fa-chevron-down text-primary fs-1"></span></button>
      </div>
    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->
    <!-- <div class="offcanvas offcanvas-end settings-panel border-0" id="settings-offcanvas" tabindex="-1" aria-labelledby="settings-offcanvas">
      <div class="offcanvas-header align-items-start border-bottom flex-column">
        <div class="pt-1 w-100 mb-6 d-flex justify-content-between align-items-start">
          <div>
            <h5 class="mb-2 me-2 lh-sm"><span class="fas fa-palette me-2 fs-0"></span>Theme Customizer</h5>
            <p class="mb-0 fs--1">Explore different styles according to your preferences</p>
          </div>
          <button class="btn p-1 fw-bolder" type="button" data-bs-dismiss="offcanvas" aria-label="Close"><span class="fas fa-times fs-0"> </span></button>
        </div>
        <button class="btn btn-phoenix-secondary w-100" data-theme-control="reset"><span class="fas fa-arrows-rotate me-2 fs--2"></span>Reset to default</button>
      </div>
      <div class="offcanvas-body scrollbar px-card" id="themeController">
        <div class="setting-panel-item mt-0">
          <h5 class="setting-panel-item-title">Color Scheme</h5>
          <div class="row gx-2">
            <div class="col-6">
              <input class="btn-check" id="themeSwitcherLight" name="theme-color" type="radio" value="light" data-theme-control="phoenixTheme" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="themeSwitcherLight"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype mb-0" src="../../assets/img/generic/default-light.png" alt=""/></span><span class="label-text">Light</span></label>
            </div>
            <div class="col-6">
              <input class="btn-check" id="themeSwitcherDark" name="theme-color" type="radio" value="dark" data-theme-control="phoenixTheme" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="themeSwitcherDark"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype mb-0" src="../../assets/img/generic/default-dark.png" alt=""/></span><span class="label-text"> Dark</span></label>
            </div>
          </div>
        </div>
        <div class="border rounded-3 p-4 setting-panel-item bg-white">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="setting-panel-item-title mb-1">RTL </h5>
            <div class="form-check form-switch mb-0">
              <input class="form-check-input ms-auto" type="checkbox" data-theme-control="phoenixIsRTL" />
            </div>
          </div>
          <p class="mb-0 text-700">Change text direction</p>
        </div>
        <div class="border rounded-3 p-4 setting-panel-item bg-white">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="setting-panel-item-title mb-1">Support Chat </h5>
            <div class="form-check form-switch mb-0">
              <input class="form-check-input ms-auto" type="checkbox" data-theme-control="phoenixSupportChat" />
            </div>
          </div>
          <p class="mb-0 text-700">Toggle support chat</p>
        </div>
        <div class="setting-panel-item">
          <h5 class="setting-panel-item-title">Navigation Type</h5>
          <div class="row gx-2">
            <div class="col-6">
              <input class="btn-check" id="navbarPositionVertical" name="navigation-type" type="radio" value="vertical" data-theme-control="phoenixNavbarPosition" data-page-url="../../documentation/layouts/vertical-navbar.html" disabled="disabled" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="navbarPositionVertical"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype d-dark-none" src="../../assets/img/generic/default-light.png" alt=""/><img class="img-fluid img-prototype d-light-none" src="../../assets/img/generic/default-dark.png" alt=""/></span><span class="label-text">Vertical</span></label>
            </div>
            <div class="col-6">
              <input class="btn-check" id="navbarPositionHorizontal" name="navigation-type" type="radio" value="horizontal" data-theme-control="phoenixNavbarPosition" data-page-url="../../documentation/layouts/horizontal-navbar.html" disabled="disabled" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="navbarPositionHorizontal"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype d-dark-none" src="../../assets/img/generic/top-default.png" alt=""/><img class="img-fluid img-prototype d-light-none" src="../../assets/img/generic/top-default-dark.png" alt=""/></span><span class="label-text"> Horizontal</span></label>
            </div>
            <div class="col-6">
              <input class="btn-check" id="navbarPositionCombo" name="navigation-type" type="radio" value="combo" data-theme-control="phoenixNavbarPosition" disabled="disabled" data-page-url="../../documentation/layouts/combo-navbar.html" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="navbarPositionCombo"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype d-dark-none" src="../../assets/img/generic/nav-combo-light.png" alt=""/><img class="img-fluid img-prototype d-light-none" src="../../assets/img/generic/nav-combo-dark.png" alt=""/></span><span class="label-text"> Combo</span></label>
            </div>
            <div class="col-6">
              <input class="btn-check" id="navbarPositionTopDouble" name="navigation-type" type="radio" value="dual-nav" data-theme-control="phoenixNavbarPosition" disabled="disabled" data-page-url="../../documentation/layouts/dual-nav.html" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="navbarPositionTopDouble"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype d-dark-none" src="../../assets/img/generic/dual-light.png" alt=""/><img class="img-fluid img-prototype d-light-none" src="../../assets/img/generic/dual-dark.png" alt=""/></span><span class="label-text"> Dual nav</span></label>
            </div>
          </div>
          <p class="text-warning-500 font-medium"> <span class="fa-solid fa-triangle-exclamation me-2 text-warning"></span>You can't update navigation type in this page</p>
        </div>
        <div class="setting-panel-item">
          <h5 class="setting-panel-item-title">Vertical Navbar Appearance</h5>
          <div class="row gx-2">
            <div class="col-6">
              <input class="btn-check" id="navbar-style-default" type="radio" name="config.name" value="default" data-theme-control="phoenixNavbarVerticalStyle" disabled="disabled" />
              <label class="btn d-block w-100 btn-navbar-style fs--1" for="navbar-style-default"> <img class="img-fluid img-prototype d-dark-none" src="../../assets/img/generic/default-light.png" alt="" /><img class="img-fluid img-prototype d-light-none" src="../../assets/img/generic/default-dark.png" alt="" /><span class="label-text d-dark-none"> Default</span><span class="label-text d-light-none">Default</span></label>
            </div>
            <div class="col-6">
              <input class="btn-check" id="navbar-style-dark" type="radio" name="config.name" value="darker" data-theme-control="phoenixNavbarVerticalStyle" disabled="disabled" />
              <label class="btn d-block w-100 btn-navbar-style fs--1" for="navbar-style-dark"> <img class="img-fluid img-prototype d-dark-none" src="../../assets/img/generic/vertical-darker.png" alt="" /><img class="img-fluid img-prototype d-light-none" src="../../assets/img/generic/vertical-lighter.png" alt="" /><span class="label-text d-dark-none"> Darker</span><span class="label-text d-light-none">Lighter</span></label>
            </div>
          </div>
          <p class="text-warning-500 font-medium"> <span class="fa-solid fa-triangle-exclamation me-2 text-warning"></span>You can't update vertical navbar appearance type in this page</p>
        </div>
        <div class="setting-panel-item">
          <h5 class="setting-panel-item-title">Horizontal Navbar Shape</h5>
          <div class="row gx-2">
            <div class="col-6">
              <input class="btn-check" id="navbarShapeDefault" name="navbar-shape" type="radio" value="default" data-theme-control="phoenixNavbarTopShape" data-page-url="../../documentation/layouts/horizontal-navbar.html" disabled="disabled" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="navbarShapeDefault"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype d-dark-none mb-0" src="../../assets/img/generic/top-default.png" alt=""/><img class="img-fluid img-prototype d-light-none mb-0" src="../../assets/img/generic/top-default-dark.png" alt=""/></span><span class="label-text">Default</span></label>
            </div>
            <div class="col-6">
              <input class="btn-check" id="navbarShapeSlim" name="navbar-shape" type="radio" value="slim" data-theme-control="phoenixNavbarTopShape" data-page-url="../../documentation/layouts/horizontal-navbar.html#horizontal-navbar-slim" disabled="disabled" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="navbarShapeSlim"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype d-dark-none mb-0" src="../../assets/img/generic/top-slim.png" alt=""/><img class="img-fluid img-prototype d-light-none mb-0" src="../../assets/img/generic/top-slim-dark.png" alt=""/></span><span class="label-text"> Slim</span></label>
            </div>
          </div>
          <p class="text-warning-500 font-medium"> <span class="fa-solid fa-triangle-exclamation me-2 text-warning"></span>You can't update vertical navbar appearance type in this page</p>
        </div>
        <div class="setting-panel-item">
          <h5 class="setting-panel-item-title">Horizontal Navbar Appearance</h5>
          <div class="row gx-2">
            <div class="col-6">
              <input class="btn-check" id="navbarTopDefault" name="navbar-top-style" type="radio" value="default" data-theme-control="phoenixNavbarTopStyle" disabled="disabled" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="navbarTopDefault"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype d-dark-none mb-0" src="../../assets/img/generic/top-default.png" alt=""/><img class="img-fluid img-prototype d-light-none mb-0" src="../../assets/img/generic/top-style-darker.png" alt=""/></span><span class="label-text">Default</span></label>
            </div>
            <div class="col-6">
              <input class="btn-check" id="navbarTopDarker" name="navbar-top-style" type="radio" value="darker" data-theme-control="phoenixNavbarTopStyle" disabled="disabled" />
              <label class="btn d-inline-block btn-navbar-style fs--1" for="navbarTopDarker"> <span class="mb-2 rounded d-block"><img class="img-fluid img-prototype d-dark-none mb-0" src="../../assets/img/generic/navbar-top-style-light.png" alt=""/><img class="img-fluid img-prototype d-light-none mb-0" src="../../assets/img/generic/top-style-lighter.png" alt=""/></span><span class="label-text d-dark-none">Darker</span><span class="label-text d-light-none">Lighter</span></label>
            </div>
          </div>
          <p class="text-warning-500 font-medium"> <span class="fa-solid fa-triangle-exclamation me-2 text-warning"></span>You can't update vertical navbar appearance type in this page</p>
        </div><a class="bun btn-primary d-grid mb-3 text-white dark__text-100 mt-5 btn btn-primary" href="https://themes.getbootstrap.com/product/phoenix-admin-dashboard-webapp-template/" target="_blank">Purchase template</a>
      </div>
    </div><a class="card setting-toggle" href="#settings-offcanvas" data-bs-toggle="offcanvas">
      <div class="card-body d-flex align-items-center px-2 py-1">
        <div class="position-relative rounded-start" style="height:34px;width:28px">
          <div class="settings-popover"><span class="ripple"><span class="fa-spin position-absolute all-0 d-flex flex-center"><span class="icon-spin position-absolute all-0 d-flex flex-center">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19.7369 12.3941L19.1989 12.1065C18.4459 11.7041 18.0843 10.8487 18.0843 9.99495C18.0843 9.14118 18.4459 8.28582 19.1989 7.88336L19.7369 7.59581C19.9474 7.47484 20.0316 7.23291 19.9474 7.03131C19.4842 5.57973 18.6843 4.28943 17.6738 3.20075C17.5053 3.03946 17.2527 2.99914 17.0422 3.12011L16.393 3.46714C15.6883 3.84379 14.8377 3.74529 14.1476 3.3427C14.0988 3.31422 14.0496 3.28621 14.0002 3.25868C13.2568 2.84453 12.7055 2.10629 12.7055 1.25525V0.70081C12.7055 0.499202 12.5371 0.297594 12.2845 0.257272C10.7266 -0.105622 9.16879 -0.0653007 7.69516 0.257272C7.44254 0.297594 7.31623 0.499202 7.31623 0.70081V1.23474C7.31623 2.09575 6.74999 2.8362 5.99824 3.25599C5.95774 3.27861 5.91747 3.30159 5.87744 3.32493C5.15643 3.74527 4.26453 3.85902 3.53534 3.45302L2.93743 3.12011C2.72691 2.99914 2.47429 3.03946 2.30587 3.20075C1.29538 4.28943 0.495411 5.57973 0.0322686 7.03131C-0.051939 7.23291 0.0322686 7.47484 0.242788 7.59581L0.784376 7.8853C1.54166 8.29007 1.92694 9.13627 1.92694 9.99495C1.92694 10.8536 1.54166 11.6998 0.784375 12.1046L0.242788 12.3941C0.0322686 12.515 -0.051939 12.757 0.0322686 12.9586C0.495411 14.4102 1.29538 15.7005 2.30587 16.7891C2.47429 16.9504 2.72691 16.9907 2.93743 16.8698L3.58669 16.5227C4.29133 16.1461 5.14131 16.2457 5.8331 16.6455C5.88713 16.6767 5.94159 16.7074 5.99648 16.7375C6.75162 17.1511 7.31623 17.8941 7.31623 18.7552V19.2891C7.31623 19.4425 7.41373 19.5959 7.55309 19.696C7.64066 19.7589 7.74815 19.7843 7.85406 19.8046C9.35884 20.0925 10.8609 20.0456 12.2845 19.7729C12.5371 19.6923 12.7055 19.4907 12.7055 19.2891V18.7346C12.7055 17.8836 13.2568 17.1454 14.0002 16.7312C14.0496 16.7037 14.0988 16.6757 14.1476 16.6472C14.8377 16.2446 15.6883 16.1461 16.393 16.5227L17.0422 16.8698C17.2527 16.9907 17.5053 16.9504 17.6738 16.7891C18.7264 15.7005 19.4842 14.4102 19.9895 12.9586C20.0316 12.757 19.9474 12.515 19.7369 12.3941ZM10.0109 13.2005C8.1162 13.2005 6.64257 11.7893 6.64257 9.97478C6.64257 8.20063 8.1162 6.74905 10.0109 6.74905C11.8634 6.74905 13.3792 8.20063 13.3792 9.97478C13.3792 11.7893 11.8634 13.2005 10.0109 13.2005Z" fill="#2A7BE4"></path>
                  </svg></span></span></span></div>
        </div><small class="text-uppercase text-700 fw-bold py-2 pe-2 ps-1 rounded-end">customize</small>
      </div>
    </a> -->
    <script src="<?php echo base_url('assets/vendors/fontawesome/all.min.js'); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- <script src="<?php echo base_url('assets/vendors/bootstrap/bootstrap.min.js'); ?>"></script> -->
    <script src="<?php echo base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- <script src="<?php echo base_url('assets/vendors/feather-icons/feather.min.js') ?>"></script> -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url("assets/js2/phoenix.js"); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url("assets/js2/config.js"); ?>"></script>
    <script type="text/javascript" id="app-js" src="<?php echo base_url("assets/js2/main.js?v=2.8.4"); ?>"></script>
  <script type="text/javascript" id="vendor-js" src="<?php echo base_url("assets/builds/vendor-admin.js?v=2.8.4"); ?>"></script>
  <script type="text/javascript" id="jquery-validation-js" src="<?php echo base_url("assets/plugins/jquery-validation/jquery.validate.min.js?v=2.8.4"); ?>"></script>
  <script type="text/javascript" id="jquery-validation-lang-js" src="<?php echo base_url("assets/plugins/jquery-validation/localization/messages_es.min.js?v=2.8.4"); ?>"></script>
  <script type="text/javascript" id="app-js" src="<?php echo base_url("assets/js2/main.js?v=2.8.4"); ?>"></script>
  <script type="text/javascript" id="common-js" src="<?php echo base_url("assets/builds/common.js?v=2.8.4"); ?>"></script>
  <script type="text/javascript" id="jquery-migrate-js" src="<?php echo base_url("assets/plugins/jquery/jquery-migrate.min.js?v=2.8.4"); ?>"></script>
  <script>(g=>{var h,a,k,p="The Google Maps JavaScript API",c="google",l="importLibrary",q="__ib__",m=document,b=window;b=b[c]||(b[c]={});var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement("script"));e.set("libraries",[...r]+"");for(k in g)e.set(k.replace(/[A-Z]/g,t=>"_"+t[0].toLowerCase()),g[k]);e.set("callback",c+".maps."+q);a.src=`https://maps.${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+" could not load."));a.nonce=m.querySelector("script[nonce]")?.nonce||"";m.head.append(a)}));d[l]?console.warn(p+" only loads once. Ignoring:",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})
        ({key: "AIzaSyCePFoT9zYSWpY3ndrdrpob0-cvYQbWZM4", v: "weekly"});</script>
    <script>
      const url = 'https://wa.me/59177807194?text=';

      // $('#welcome-modal').modal('show');
      appValidateForm($('#register-form'), {
          companyName: 'required',
          companyPosition: 'required',
          companyIndustry: 'required',
          companyFirstname: 'required',
          companyLastname: 'required',
          companyEmail: 'required',
          companyPassword: {
            required: true,
          },
          companyPasswordr: {
            required: true,
          },
          companyPhonenumber: 'required',
        }, manage_fetch_register);
        appValidateForm($('#login-form'), {
          email: 'required',
          password: 'required',
        }, manage_fetch_login);

      function manage_fetch_register(){
        event.preventDefault();
        const token = $('input[name="csrf_token_name"]').val();
        var formData = {
              companyName: $('#companyName').val(),
              companyPosition: $('#companyPosition').val(),
              companyIndustry: $('#companyIndustry').val(),
              firstname: $('#companyFirstname').val(),
              lastname: $('#companyLastname').val(),
              email: $('#companyEmail').val(),
              phonenumber: $('#companyPhonenumber').val(),
              password: $('#companyPassword').val(),
              passwordr: $('#companyPasswordr').val(),
              csrf_token_name : token
        };
        $('#register-form').find('button[type="submit"]').prop('disabled', true).find('span').text('Registrando...');
        $.post('<?php echo admin_url() . 'authentication/register_company'?>', formData).done(function (response) {
              var data = JSON.parse(response);
              const color = data.success ? 'success' : 'danger';
              if(data.success){
                clearFormData();
                // setTimeout(() => {
                  $('#registerModal').modal('hide');
                  $('#welcome-modal').modal('show');
                // }, 1500);
                if(data.redirect){
                  var redirectUrl = data.redirect.replace(/\\/g, '');
                  window.location.href = redirectUrl;
                }
              }
              if(data.message !== ''){
                $('#register-form').find('button[type="submit"]').prop('disabled', false).find('span').text('Registrarse');
                $('#result-message-register').addClass('d-block alert-soft-' + color );
                $('#result-message-register').removeClass('d-none');
                $('#result-message-register').html('<p style="margin-bottom:0px">'+data.message+'</p>');
              }
            }).fail(function (data) {
              alert_float('danger', data.responseText);
            });
      }
      function manage_fetch_login(){
        event.preventDefault();
        const token = $('input[name="csrf_token_name"]').val();
        var formData = {
            username: $('#email').val(),
            password: $('#password').val(),
            remember: $('#remember').val(),
            csrf_token_name : token
        };
        var $form = $(this);
        $('#login-form').find('button[type="submit"]').prop('disabled', true).find('span').text('Iniciando sesión...');
        $.post('<?php echo admin_url() . 'authentication/auth'?>', formData).done(function (response) {
          const data = JSON.parse(response);
          const color = data.success ? 'success' : 'danger';
          if(data.success){
            if(data.redirect){
              var redirectUrl = data.redirect.replace(/\\/g, '');
              window.location.href = redirectUrl;
              return;
            }
          }
          else{
            $('#login-form').find('button[type="submit"]').prop('disabled', false).find('span').text('Iniciar sesión');
          }
          $('#result-message').addClass('d-block alert-soft-' + color );
          $('#result-message').removeClass('d-none' );
          $('#result-message').html('<p style="margin-bottom:0px">'+data.message+'</p>');
        }).fail(function (data) {
            alert_float('danger', data.responseText);
        });
      }

      function automatic_login(){
        $('#btn-automatic-login').prop('disabled', true).text('Ingresando...');

        $.post('<?php echo admin_url() . 'authentication/auth'?>', {data:''}).done(function (response) {
          const data = JSON.parse(response);

          if(data.success){
            if(data.redirect){
              var redirectUrl = data.redirect.replace(/\\/g, '');
              window.location.href = redirectUrl;
              return;
            }
          }
          else{
            $('#btn-automatic-login').prop('disabled', false).text('Ingresar');

          }

        }).fail(function (data) {
            // alert_float('danger', data.responseText);
        });
      }

      $(document).ready(function() {
        feather.replace();
          $('#email, #password').on('input', function() {
            console.log('%capplication\views\landing_view.php:1358 object', 'color: #007acc;', 'object');
            validateInputs();
          });
          function validateInputs() {
            var username = $('#email').val().trim();
            var password = $('#password').val().trim();
            if (username === '' || password === '') {
              $('#login-form').find('button[type="submit"]').prop('disabled', true);
            } else {
              $('#login-form').find('button[type="submit"]').prop('disabled', false);
            }
          }
          $('#show-register').click(function() {
              $('#loginModal').modal('hide');
              setTimeout(function() {
                  $('#registerModal').modal('show');
              }, 300);
          });
          $('#show-login').click(function() {
              $('#registerModal').modal('hide');
              setTimeout(function() {
                  $('#loginModal').modal('show');
              }, 300);
          });
          $('#contactForm').on('submit', function(event) {
            event.preventDefault();
            var name = $('input[name="contact_name"]').val();
            var email = $('input[name="contact_email"]').val();
            var phone = $('input[name="contact_phone"]').val();
            var message = $('textarea[name="contact_message"]').val();
            var whatsappMessage = `Hola, mi nombre es ${name}, mi email es ${email}, mi teléfono es ${phone} y tengo la siguiente consulta: ${message}`;
            var whatsappUrl = url + encodeURIComponent(whatsappMessage);
            window.open(whatsappUrl, '_blank');
          });
        $('.request_demo').click(function() {
          var whatsappUrl = url + encodeURIComponent('Hola, solicito ver una demo del CRM.');
          window.open(whatsappUrl, '_blank');
        });
        AOS.init();
        function initMap() {
            var myLatLng = {lat: 40.7128, lng: -74.0060};
            var map = new google.maps.Map(document.getElementById('map'), {
                zoom: 12,
                center: myLatLng
            });
            var marker = new google.maps.Marker({
                position: myLatLng,
                map: map,
                title: 'Hello World!'
            });
        }
      });
      function buy_pack(plan){
          var whatsappUrl = url + encodeURIComponent(`Quiero comprar el plan ${plan}.`);
          window.open(whatsappUrl, '_blank');
      }
      function clearFormData() {
          $('#companyName').val('');
          $('#companyPosition').val('');
          $('#companyIndustry').val('');
          $('#companyFirstname').val('');
          $('#companyLastname').val('');
          $('#companyEmail').val('');
          $('#companyPhonenumber').val('');
          $('#companyPassword').val('');
          $('#companyPasswordr').val('');
      }
    </script>
  </body>
</html>

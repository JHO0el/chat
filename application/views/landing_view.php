<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="user-scalable=no, width=device-width, initial-scale=1, maximum-scale=1">
  <title>
    EasyCrm
  </title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/plugins/bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/theme.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/user.css">
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&amp;display=swap"
    rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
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
  <body  class="landing-container">
    <main style="--phoenix-scroll-margin-top: 1.2rem;">
              <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
              <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
          <!--<div class="d-lg-none">
            <div class="theme-control-toggle fa-icon-wait px-2">
              <input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggleSm" />
              <label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggleSm" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="moon"></span></label>
              <label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggleSm" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="sun"></span></label>
            </div>
          </div>-->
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
              <li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2 active" aria-current="page" href="#">Inicio</a></li>
              <li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2" href="#feature">¿Por que nosotros?</a></li>
              <li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2" href="#precios">Precios</a></li>
              <!--<li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2" href="<?php echo site_url('pricing'); ?>">Precios</a></li>-->
              <li class="nav-item border-bottom border-bottom-lg-0"><a class="nav-link lh-1 py-0 fs--1 fw-bold py-2" href="#contacto">Contactanos!</a></li>
            </ul>
            <div class="d-grid d-lg-flex align-items-center">
              <div class="nav-item d-flex align-items-center d-none  pe-2">
                <div class="theme-control-toggle fa-icon-wait px-2">
                  <input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggle" />
                  <!--<label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="moon"></span></label>-->
                  <!--<label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="sun"></span></label>-->
                </div>
              </div>
              <a class="text-700 hover-text-1100 px-2 d-none d-lg-none lh-sm" href="#" data-bs-toggle="modal" data-bs-target="#searchBoxModal"><span data-feather="search" style="height: 20px; width: 20px;"></span></a><a class="btn btn-link text-900 order-1 order-lg-0 ps-4 me-lg-2" data-bs-toggle="modal" data-bs-target="#loginModal">Iniciar sesión</a><a class="btn btn-phoenix-primary btn-yellow order-0" data-bs-toggle="modal" data-bs-target="#registerModal" ><span class="fw-bold">Regístrate!</span></a>
            </div>
          </div>
        </nav>
      </div>
      <div class="modal fade" id="searchBoxModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="true" data-phoenix-modal="data-phoenix-modal" style="--phoenix-backdrop-opacity: 1;">
        <div class="modal-dialog">
          <div class="modal-content mt-15 rounded-pill">
            <div class="modal-body p-0">
              <div class="search-box navbar-top-search-box" data-list='{"valueNames":["title"]}' style="width: auto;">
                <form class="position-relative" data-bs-toggle="search" data-bs-display="static">
                  <input class="form-control search-input fuzzy-search rounded-pill form-control-lg" type="search" placeholder="Search..." aria-label="Search" />
                  <span class="fas fa-search search-box-icon"></span>
                </form>
                <div class="btn-close position-absolute end-0 top-50 translate-middle cursor-pointer shadow-none" data-bs-dismiss="search">
                  <button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
                </div>
                <div class="dropdown-menu border border-300 font-base start-0 py-0 overflow-hidden w-100">
                  <div class="scrollbar-overlay" style="max-height: 30rem;">
                    <div class="list pb-3">
                      <h6 class="dropdown-header text-1000 fs--2 py-2">24 <span class="text-500">results</span></h6>
                      <hr class="text-200 my-0" />
                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Recently Searched </h6>
                      <div class="py-2"><a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"><span class="fa-solid fa-clock-rotate-left" data-fa-transform="shrink-2"></span> Store Macbook</div>
                          </div>
                        </a>
                        <a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"> <span class="fa-solid fa-clock-rotate-left" data-fa-transform="shrink-2"></span> MacBook Air - 13″</div>
                          </div>
                        </a>
                      </div>
                      <hr class="text-200 my-0" />
                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Products</h6>
                      <div class="py-2"><a class="dropdown-item py-2 d-flex align-items-center" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="file-thumbnail me-2"><img class="h-100 w-100 fit-cover rounded-3" src="<?php echo base_url('assets/img/products/60x60/3.png');?>" alt="" /></div>
                          <div class="flex-1">
                            <h6 class="mb-0 text-1000 title">MacBook Air - 13″</h6>
                            <p class="fs--2 mb-0 d-flex text-700"><span class="fw-medium text-600">8GB Memory - 1.6GHz - 128GB Storage</span></p>
                          </div>
                        </a>
                        <a class="dropdown-item py-2 d-flex align-items-center" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="file-thumbnail me-2"><img class="img-fluid" src="../../assets/img/products/60x60/3.png" alt="" /></div>
                          <div class="flex-1">
                            <h6 class="mb-0 text-1000 title">MacBook Pro - 13″</h6>
                            <p class="fs--2 mb-0 d-flex text-700"><span class="fw-medium text-600 ms-2">30 Sep at 12:30 PM</span></p>
                          </div>
                        </a>
                      </div>
                      <hr class="text-200 my-0" />
                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Quick Links</h6>
                      <div class="py-2"><a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"><span class="fa-solid fa-link text-900" data-fa-transform="shrink-2"></span> Support MacBook House</div>
                          </div>
                        </a>
                        <a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"> <span class="fa-solid fa-link text-900" data-fa-transform="shrink-2"></span> Store MacBook″</div>
                          </div>
                        </a>
                      </div>
                      <hr class="text-200 my-0" />
                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Files</h6>
                      <div class="py-2"><a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"><span class="fa-solid fa-file-zipper text-900" data-fa-transform="shrink-2"></span> Library MacBook folder.rar</div>
                          </div>
                        </a>
                        <a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"> <span class="fa-solid fa-file-lines text-900" data-fa-transform="shrink-2"></span> Feature MacBook extensions.txt</div>
                          </div>
                        </a>
                        <a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"> <span class="fa-solid fa-image text-900" data-fa-transform="shrink-2"></span> MacBook Pro_13.jpg</div>
                          </div>
                        </a>
                      </div>
                      <hr class="text-200 my-0" />
                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Members</h6>
                      <div class="py-2"><a class="dropdown-item py-2 d-flex align-items-center" href="../../pages/members.html">
                          <div class="avatar avatar-l status-online  me-2 text-900">
                            <img class="rounded-circle " src="../../assets/img/team/40x40/10.webp" alt="" />
                          </div>
                          <div class="flex-1">
                            <h6 class="mb-0 text-1000 title">Carry Anna</h6>
                            <p class="fs--2 mb-0 d-flex text-700">anna@technext.it</p>
                          </div>
                        </a>
                        <a class="dropdown-item py-2 d-flex align-items-center" href="../../pages/members.html">
                          <div class="avatar avatar-l  me-2 text-900">
                            <img class="rounded-circle " src="../../assets/img/team/40x40/12.webp" alt="" />
                          </div>
                          <div class="flex-1">
                            <h6 class="mb-0 text-1000 title">John Smith</h6>
                            <p class="fs--2 mb-0 d-flex text-700">smith@technext.it</p>
                          </div>
                        </a>
                      </div>
                      <hr class="text-200 my-0" />
                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Related Searches</h6>
                      <div class="py-2"><a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"><span class="fa-brands fa-firefox-browser text-900" data-fa-transform="shrink-2"></span> Search in the Web MacBook</div>
                          </div>
                        </a>
                        <a class="dropdown-item" href="../../apps/e-commerce/landing/product-details.html">
                          <div class="d-flex align-items-center">
                            <div class="fw-normal text-1000 title"> <span class="fa-brands fa-chrome text-900" data-fa-transform="shrink-2"></span> Store MacBook″</div>
                          </div>
                        </a>
                      </div>
                    </div>
                    <div class="text-center">
                      <p class="fallback fw-bold fs-1 d-none">No Result Found.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <section class="bg-white pb-8" id="home">
        <div class="container hero-header-container px-lg-7 px-xxl-3">
          <div class="row align-items-center">
            <div class="col-12 col-lg-auto order-0 order-md-1 text-end order-1">
              <div class="position-relative p-5 p-md-7 d-lg-none">
                <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-23.png);background-size:contain;">
                </div>
                <!--/.bg-holder-->
                <div class="position-relative"><img class="w-100 shadow-lg d-dark-none rounded-2" src="<?php echo base_url('assets/images/portrait/imagen-principal.png');?>"  alt="hero-header" /><img class="w-100 shadow-lg d-light-none rounded-2" src="<?php echo base_url('assets/img/bg/bg-30.png');?>" alt="hero-header" /></div>
              </div>
              <div class="hero-image-container position-absolute top-0 bottom-0 end-0 d-none d-lg-block "  data-aos="fade-left" data-aos-duration="1500">
                <div class="position-relative h-100 w-100">
                  <div class="position-absolute h-100 top-0 d-flex align-items-center end-0 hero-image-container-bg"><img class="pt-7 pt-md-0 w-100" src="<?php echo base_url('assets/img/bg/bg-1-2.png');?>" alt="hero-header" /></div>
                  <div class="position-absolute h-100 top-0 d-flex align-items-center end-0"><img class="pt-7 pt-md-0 w-100 principal-image shadow-lg d-dark-none rounded-2" src="<?php echo base_url('assets/images/portrait/imagen-principal.png');?>" alt="hero-header" /><img class="pt-7 pt-md-0 w-100 shadow-lg d-light-none rounded-2" src="<?php echo base_url('assets/images/portrait/imagen-principal.png');?>" alt="hero-header" /></div>
                </div>
              </div>
            </div>
            <div class="col-12 col-lg-6 text-lg-start text-center pt-8 pb-6 order-0 position-relative"  data-aos="fade-right" data-aos-duration="1500">
              <h1 class="fs-5 fs-lg-6 fs-md-7 fs-lg-6 fs-xl-7 fs fw-black text-blue mb-4"><span class="text-yellow me-3">El CRM</span>más fácil para<br />   cerrar ventas</h1>
              <p class="mb-5 text-blue">
                Potencia el rendimiento de tu equipo de ventas con nuestro CRM líder en la industria. Simplifica la gestión, impulsa la productividad y alcanza nuevos niveles de éxito en tus operaciones comerciales.
              </p><a class="btn btn-lg btn-primary btn-yellow rounded-pill me-3"  data-bs-toggle="modal" data-bs-target="#registerModal" role="button">Prueba gratis!</a><a class="btn btn-link me-2 fs-0 p-0 request_demo"  role="button">Solicita una demo<span class="fas fa-arrow-right ms-2 fs--1"></span></a>
            </div>
          </div>
        </div>
      </section>
      <section class="pt-15 pb-0" id="feature">
        <div class="container px-lg-7 px-xxl-3">
          <div class="position-relative ">
            <div class="row">
              <div class="col-lg-6 text-center text-lg-start pe-xxl-3" data-aos="fade-right" data-aos-duration="1500">
                <h4 class="text-yellow fw-bolder mb-4">Funcionalidades</h4>
                <h2 class="mb-3 text-high-blue lh-base">Maximiza tu potencial de equipo de ventas: <br class="d-md-none" />Un CRM integrado</h2>
                <p class="mb-5 text-blue">
                  Desbloquea el potencial de tu equipo de ventas con nuestra solución líder en la industria. Simplifica tus procesos, aumenta la productividad y alcanza nuevos niveles de éxito en tus operaciones comerciales.
                </p><a class="btn btn-lg btn-outline-primary rounded-pill me-2"  data-bs-toggle="modal" data-bs-target="#registerModal" role="button">Prueba gratis!<i class="fa-solid fa-angle-right ms-2"></i></a>
              </div>
              <div class="col-sm-6 col-lg-3 mt-7 text-center text-lg-start" data-aos="fade-left">
                <div class="h-100 d-flex flex-column justify-content-between">
                  <div class="border-start-lg border-dashed ps-4"><img class="mb-4" src="<?php echo base_url('assets/img/icons/illustrations/bolt.png');?>" width="48" height="48" alt="" />
                    <div>
                      <h5 class="fw-bolder text-blue mb-2"> Automatización de procesos</h5>
                      <p class="fw-semi-bold text-blue lh-sm">La automatización de procesos en el CRM agiliza las tareas repetitivas, permitiendo a los equipos centrarse en interacciones de alto valor y mejorar la eficiencia operativa.</p>
                    </div>
                    <div><a class="btn btn-link me-2 p-0 fs--1 request_demo" role="button">Solicitar una demo <span class="fa-solid fa-angle-right ms-2"></span></a></div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-lg-3 mt-7 text-center text-lg-start" data-aos="fade-left" data-aos-duration="1500">
                <div class="h-100 d-flex flex-column">
                  <div class="border-start-lg border-dashed ps-4"><img class="mb-4" src="<?php echo base_url('assets/img/icons/illustrations/pie.png');?>" width="48" height="48" alt="" />
                    <div>
                      <h5 class="fw-bolder mb-2 text-blue">Productividad y Análisis</h5>
                      <p class="fw-semi-bold lh-sm text-blue">
                        La combinación de productividad y análisis en nuestro CRM optimiza las operaciones diarias al mismo tiempo que proporciona insights valiosos para mejorar el rendimiento y la toma de decisiones de manera eficiente.
                      </p>
                    </div>
                    <div><a class="btn btn-link me-2 p-0 fs--1 request_demo" role="button">Solicitar una demo <i class="fa-solid fa-angle-right ms-2"></i></a></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mt-12 align-items-center justify-content-between text-center text-lg-start mb-6 mb-lg-0" data-aos-duration="1500" data-aos="fade-right">
              <div class="col-lg-5"><img class="feature-image img-fluid mb-9 mb-lg-0 d-dark-none" src="<?php echo base_url('assets/images/portrait/imagen-1.png');?>" alt="" /><img class="feature-image img-fluid mb-9 mb-lg-0 d-light-none" src="<?php echo base_url('assets/images/portrait/imagen-1.png');?>" alt="" /></div>
              <div class="col-lg-6">
                <h6 class="text-yellow mb-2 ls-2">Gestión de Contactos y Clientes</h6>
                <h3 class="fw-bolder text-blue mb-3">Productividad y optimización</h3>
                <p class="mb-4 px-md-7 px-lg-0 text-blue">
                  Almacenar y organizar información detallada sobre clientes y prospectos esencial para comprender las relaciones, personalizar interacciones y mejorar la satisfacción del cliente.
                </p><a class="btn btn-link me-2 p-0 fs--1 request_demo" role="button">Solicitar una demo <i class="fa-solid fa-angle-right ms-2"></i></a>
              </div>
            </div>
            <div class="row mt-6 align-items-center justify-content-between text-center text-lg-start mb-6 mb-lg-0" data-aos-duration="1500" data-aos="fade-left">
              <div class="col-lg-5 order-0 order-lg-1"><img class="feature-image img-fluid mb-9 mb-lg-0 d-dark-none" src="<?php echo base_url('assets/images/portrait/imagen-2.png');?>" height="394" alt="" /><img class="feature-image img-fluid mb-9 mb-lg-0 d-light-none" src="<?php echo base_url('assets/images/portrait/imagen-2.png');?>" height="394" alt="" /></div>
              <div class="col-lg-6">
                <h6 class="text-yellow mb-2 ls-2">Automatización de Procesos</h6>
                <h3 class="fw-bolder text-blue mb-3">Eficiencia</h3>
                <p class="mb-4 px-md-7 px-lg-0 text-blue">
                  La automatización de tareas repetitivas como seguimiento de clientes, correos electrónicos y asignación de tareas agiliza procesos y aumenta la productividad del equipo.
                </p><a class="btn btn-link me-2 p-0 fs--1 request_demo" role="button">Solicitar una demo <i class="fa-solid fa-angle-right ms-2"></i></a>
              </div>
            </div>
            <div class="row mt-6 mb-2 align-items-center justify-content-between text-center text-lg-start mb-6 mb-lg-0" data-aos-duration="1500" data-aos="fade-right">
              <div class="col-lg-5 mb-3"><img class="feature-image img-fluid mb-9 mb-lg-0 d-dark-none" src="<?php echo base_url('assets/images/portrait/imagen-3.png');?>" height="394" alt="" /><img class="feature-image img-fluid mb-9 mb-lg-0 d-light-none" src="<?php echo base_url('assets/images/portrait/imagen-3.png');?>" height="394" alt="" /></div>
              <div class="col-lg-6 text-center text-lg-start">
                <h6 class="text-yellow mb-2 ls-2">Análisis y Reportes</h6>
                <h3 class="fw-bolder text-blue mb-3">Precisión</h3>
                <p class="mb-4 px-md-7 px-lg-0 text-blue">
                  Herramientas robustas de análisis de datos permiten comprender el comportamiento del cliente, identificar tendencias y evaluar el rendimiento, facilitando la toma de decisiones informadas y la optimización de estrategias comerciales.
                  </p><a class="btn btn-link me-2 p-0 fs--1 request_demo" role="button">Solicitar una demo <i class="fa-solid fa-angle-right ms-2"></i></a>
              </div>
            </div>
          </div>
        </div>
        <!-- end of .container-->
      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->
      <div class="position-relative">
        <div class="bg-holder  d-none d-md-block" style="background-image:url(../../assets/img/bg/13.png);background-size:auto;background-position:right;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder  d-none d-md-block d-lg-none d-xl-block" style="background-image:url(../../assets/img/bg/bg-12.png);background-size:auto;background-position:left;">
        </div>
        <!--/.bg-holder-->
        <div class="bottom-0 start-0 end-0 bg-white">
          <svg class="w-100 text-soft" viewBox="0 0 1920 368" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1920 0.44L0 367.74V0H1920V0.44Z" fill="currentColor"></path>
          </svg>
        </div>
        <section class="pb-0 bg-white overflow-hidden position-static">
          <div class="container px-lg-7 px-xxl-3">
            <div class="row">
              <div class="col-lg-6 mb-6 text-center text-lg-start " data-aos="fade-down" data-aos-duration="1500" >
                <h4 class="text-yellow fw-bolder mb-3">Testimonios</h4>
                <h2 class="mb-3 text-blue">Más de 500 clientes satisfechos<br /></h2>
                <p class="mb-5 text-blue">
                <br class="d-none d-sm-block" />Mejora la gestión de tus clientes, aumenta la productividad de tu equipo,
                <br class="d-none d-sm-block" />ofrece una mejor atención al cliente, obtén información valiosa sobre tus clientes y tu mercado, mejora la toma de decisiones estratégicas y aumenta la rentabilidad de tu negocio.
                <br class="d-none d-sm-block" /></p>
              </div>
              <div class="col-lg-6 ">
                <div class="carousel slide" id="carouselExampleIndicators" data-bs-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                      <div class="row g-1 g-lg-0 g-xl-1 pb-lg-3 pb-xl-0 ps-lg-1 ps-xl-0">
                        <div class="col-lg-6 col-xl-5 text-center">
                          <div class="testimonial-avatar-container d-inline-block position-relative">
                            <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-2.png);background-size:contain;">
                            </div>
                            <!--/.bg-holder-->
                            <img class="rounded-3 mb-lg-0 opacity-100 position-relative" src="<?php echo base_url('assets/images/portrait/imagen-4.webp');?>" width="153" height="153" alt="" />
                          </div>
                        </div>
                        <div class="col-lg-6 col-xl-7 text-center text-lg-start">
                          <div class="mb-4 light"><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span>
                          </div>
                          <h3 class="fs-1 fs-xl-2 mb-5 lh-sm me-md-7 me-lg-0 text-blue">
                                Excelente CRM, definitivamente nos ayuda en el día a día
                          </h3>
                          <h6 class="text-blue">Monica Gomez Almada</h6>
                          <h6 class="fw-normal text-blue">Distribuidora Gomez, Gerente propietaria</h6>
                        </div>
                      </div>
                    </div>
                    <div class="carousel-item">
                      <div class="row g-1 g-lg-0 g-xl-1 pb-lg-3 pb-xl-0 ps-lg-1 ps-xl-0">
                        <div class="col-lg-6 col-xl-5 text-center">
                          <div class="testimonial-avatar-container d-inline-block position-relative">
                            <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-2.png);background-size:contain;">
                            </div>
                            <!--/.bg-holder-->
                            <img class="rounded-3 mb-lg-0 opacity-100 position-relative" src="<?php echo base_url('assets/images/portrait/imagen-4.webp');?>" width="154" alt="" />
                          </div>
                        </div>
                        <div class="col-lg-6 col-xl-7 text-center text-lg-start">
                          <div class="mb-4 light"><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span>
                          </div>
                          <h3 class="fs-1 fs-xl-2 mb-5 lh-sm me-md-7 me-lg-0 text-blue">
                            "Me ayudó mucho a organizar la información de mis clientes,
                            ahora pueden enfocarse en cerrar tratos."</h3>
                          <h6 class="text-blue">Carolina Adler Morales</h6>
                          <h6 class="fw-normal text-blue">De, Líder de ventas</h6>
                        </div>
                      </div>
                    </div>
                    <div class="carousel-item">
                      <div class="row g-1 g-lg-0 g-xl-1 pb-lg-3 pb-xl-0 ps-lg-1 ps-xl-0">
                        <div class="col-lg-6 col-xl-5 text-center">
                          <div class="testimonial-avatar-container d-inline-block position-relative">
                            <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-2.png);background-size:contain;">
                            </div>
                            <!--/.bg-holder-->
                            <img class="rounded-3 mb-lg-0 opacity-100 position-relative" src="<?php echo base_url('assets/images/portrait/imagen-4.webp');?>" width="154" alt="" />
                          </div>
                        </div>
                        <div class="col-lg-6 col-xl-7 text-center text-lg-start ">
                          <div class="mb-4 light"><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span><span class="fa fa-star text-primary"></span>
                          </div>
                          <h3 class="fs-1 fs-xl-2 mb-5 lh-sm me-md-7 me-lg-0 text-blue">
                            "EasyCrm es todo lo que necesito para tener mi equipo 100% enfocado en las ventas, es muy fácil de user
                            y mi equipo se enfoca en vender que es lo importante"</h3>
                          <h6 class="text-blue">Pedro Guzman</h6>
                          <h6 class="fw-normal text-blue">Terrenos del norte, Gerente de ventas</h6>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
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
      <section class="bg-white">
        <div class="container px-lg-7 px-xxl-3">
          <div class="row mb-3 text-center text-sm-start">
            <div class="col-12 mb-4">
              <h4 class="text-yellow fw-bolder mb-3">Dirección</h4>
              <h2 class="text-blue">Si necesitas encontrarnos:</h2>
            </div>
            <div class="col-md-6">
              <p class="text-blue">Mejora la colaboración entre tus equipos de ventas,
                 marketing y atención al cliente con nuestro CRM. Aumenta la satisfacción del cliente y
                 fidelizalos con un servicio más personalizado y eficiente.</p>
            </div>
            <div class="col-md-6">
              <p class="text-blue">
                Conoce mejor a tus clientes y sus necesidades para ofrecerles una experiencia personalizada.
                Registra todas las interacciones con tus clientes y mantén un historial completo de su relación con tu empresa.
              </p>
            </div>
          </div>
          <div class="row">
            <div class="col-12 mb-15">
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1899.558261364118!2d-63.199975!3d-17.78622!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93f1e802fe053a35%3A0x2491725834d52ff2!2sPostreval%20y%2C%20Santa%20Cruz%20de%20la%20Sierra!5e0!3m2!1sen!2sbo!4v1720478684924!5m2!1sen!2sbo" id="map" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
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
      </section>
      <div class="position-relative">
        <div class="bg-holder footer-bg" style="background-image:url(../../assets/img/bg/bg-19.png);background-size:cover;">
        </div>
        <!--/.bg-holder-->
        <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-right-20.png);background-position:right;background-size:auto;">
        </div>
        <div class="bg-holder" style="background-image:url(../../assets/img/bg/bg-left-20.png);background-position:left;background-size:auto;">
        </div>
        <div class="position-relative">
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


    <script src="<?php echo base_url('assets/vendors/fontawesome/all.min.js'); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="<?php echo base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url("assets/js2/phoenix.js"); ?>"></script>
    <script type="text/javascript" id="jquery-validation-js" src="<?php echo base_url("assets/plugins/jquery-validation/jquery.validate.min.js?v=2.8.4"); ?>"></script>
    <script type="text/javascript" id="jquery-validation-lang-js" src="<?php echo base_url("assets/plugins/jquery-validation/localization/messages_es.min.js?v=2.8.4"); ?>"></script>
    <script type="text/javascript" id="common-js" src="<?php echo base_url("assets/builds/common.js?v=2.8.4"); ?>"></script>

    <script>(g=>{var h,a,k,p="The Google Maps JavaScript API",c="google",l="importLibrary",q="__ib__",m=document,b=window;b=b[c]||(b[c]={});var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement("script"));e.set("libraries",[...r]+"");for(k in g)e.set(k.replace(/[A-Z]/g,t=>"_"+t[0].toLowerCase()),g[k]);e.set("callback",c+".maps."+q);a.src=`https://maps.${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+" could not load."));a.nonce=m.querySelector("script[nonce]")?.nonce||"";m.head.append(a)}));d[l]?console.warn(p+" only loads once. Ignoring:",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})
          ({key: "AIzaSyCePFoT9zYSWpY3ndrdrpob0-cvYQbWZM4", v: "weekly"});</script>

    <script> var admin_url = '<?php echo admin_url(); ?>';</script>

    <script type="text/javascript" src="<?php echo base_url("assets/js2/landing.js"); ?>"></script>

  </body>
</html>

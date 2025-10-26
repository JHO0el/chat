





<?php defined('BASEPATH') or exit('No direct script access allowed');

ob_start();



session_start();



// Verificación de la sesión activa del enlace

function isLinkActive($slug) {

    if (isset($_SESSION['active_link']) && $_SESSION['active_link'] === $slug) {

        return 'active';

    }

    return '';

}



?>







<div id="header" style="display:none">

  <ul>

    <li class="dropdown notifications-wrapper header-notifications" data-toggle="tooltip" title="<?php echo _l('nav_notifications'); ?>" data-placement="bottom">

        <?php $this->load->view('admin/includes/notifications'); ?>

    </li>

  </ul>

</div>

<div id="lead-loader">
  <div class="loader" style="backdrop-filter: blur(10px);"></div>
  <div class="loader-3" style="left: 45%;">
        <div class="pulse"></div>
        <div class="pulse"></div>
        <div class="pulse"></div>
     </div>
</div>

<div class="modal fade" id="trial-modal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">


    <div class="modal-body">

        <div class="text-center">
          <svg width="70" height="70" viewBox="0 -43.5 1111 1111" class="icon" version="1.1" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M972.8 548.571429c0-222.354286-179.931429-402.285714-402.285714-402.285715s-402.285714 179.931429-402.285715 402.285715 179.931429 402.285714 402.285715 402.285714 402.285714-179.931429 402.285714-402.285714z m-716.8 0c0-173.348571 141.165714-314.514286 314.514286-314.514286s314.514286 141.165714 314.514285 314.514286-141.165714 314.514286-314.514285 314.514285-314.514286-141.165714-314.514286-314.514285z" fill="#0C92F2"></path><path d="M526.628571 212.114286h87.771429v117.028571h-87.771429zM526.628571 768h87.771429v117.028571h-87.771429zM424.228571 102.4c-32.914286-32.182857-77.531429-49.737143-125.074285-49.005714-97.28 1.462857-174.08 81.92-172.617143 178.468571 0.731429 46.811429 20.48 91.428571 53.394286 122.88 8.045714 8.045714 17.554286 15.36 27.062857 21.211429l47.542857-73.874286c-5.12-2.925714-9.508571-6.582857-13.165714-10.971429-16.822857-16.091429-26.331429-38.034286-27.062858-61.44-0.731429-48.274286 38.034286-88.502857 86.308572-89.234285 23.405714-0.731429 46.08 8.777143 62.171428 24.868571 8.045714 8.045714 14.628571 17.554286 19.748572 27.794286l87.771428-35.108572c-8.777143-20.48-29.257143-39.497143-46.08-55.588571zM943.542857 373.028571c9.508571-6.582857 18.285714-13.897143 26.331429-21.942857 32.182857-32.914286 49.737143-77.531429 49.005714-125.074285-1.462857-97.28-81.92-174.08-178.468571-172.617143-46.811429 0.731429-91.428571 20.48-122.88 53.394285-10.24 10.24-31.451429 43.885714-37.302858 57.782858l81.92 32.182857c0.731429-0.731429 1.462857-2.194286 2.194286-3.657143 2.194286-2.925714 4.388571-7.314286 7.314286-10.971429 2.925714-4.388571 5.12-8.045714 7.314286-10.971428 0.731429-1.462857 2.194286-2.925714 2.194285-3.657143 16.091429-16.091429 38.034286-26.331429 61.44-26.331429 48.274286-0.731429 88.502857 38.034286 89.234286 86.308572 0.731429 23.405714-8.777143 46.08-24.868571 62.171428-3.657143 4.388571-8.045714 8.045714-13.165715 10.971429-2.194286 1.462857-5.12 2.925714-7.314285 4.388571l42.422857 76.8c5.12-2.194286 10.24-5.12 14.628571-8.777143z" fill="#0C92F2"></path><path d="M570.514286 548.571429m-131.657143 0a131.657143 131.657143 0 1 0 263.314286 0 131.657143 131.657143 0 1 0-263.314286 0Z" fill="#A8C8E6"></path><path d="M457.874286 480.548571c-1.462857 2.194286-7.314286 13.165714-8.777143 17.554286-6.582857 15.36-10.24 32.182857-10.24 50.468572 0 72.411429 59.245714 131.657143 131.657143 131.657142v-131.657142" fill="#61B6F2"></path><path d="M570.514286 680.228571c73.142857 0 131.657143-59.245714 131.657143-131.657142 0-17.554286-13.165714-58.514286-15.36-62.171429-0.731429-2.194286-2.194286-3.657143-2.925715-5.851429-0.731429-1.462857-112.64 68.022857-112.64 68.022858l-0.731428 131.657142z" fill="#FC830A"></path><path d="M310.857143 731.428571l62.171428 62.171429s0 4.388571-135.314285 135.314286c-54.857143 51.931429-113.371429-10.971429-113.371429-10.971429l186.514286-186.514286zM782.628571 808.96l62.171429-62.171429 171.885714 171.885715s-45.348571 52.662857-113.371428 10.971428c-120.685714-118.491429-120.685714-120.685714-120.685715-120.685714zM241.371429 504.685714h109.714285v87.771429h-109.714285zM789.942857 504.685714h117.028572v87.771429h-117.028572z" fill="#0C92F2"></path></g></svg>
        </div>
        <div>
          <h3 class="fw-black text-blue text-center mt-3">¡El período de prueba ha finalizado!!</h3>
        </div>
        <div class="d-flex gap-2 mt-4 align-items-start">
            <div class="fw-semi-bold">
              <p class="text-body-tertiary lh-lg fw-semi-bold fs mb-0">¡No te quedes sin acceso a todas nuestras increíbles funciones!</p>
              <p class="text-body-tertiary lh-lg fw-semi-bold mt-2 mb-0">Para seguir disfrutando plenamente de nuestro servicio y mantener el acceso a <b class="fw-bold">todas las funciones avanzadas</b> que ofrecemos, te invitamos a seleccionar uno de nuestros paquetes. </p>
              <p class="text-body-tertiary lh-lg fw-semi-bold mt-2 mb-0">¡<b class="fw-bold">Elige tu paquete ahora </b>y asegura tu acceso sin interrupciones a todas nuestras increíbles funciones!</p>
            </div>
        </div>

        <a class="btn btn-success btn-blue w-100 mt-5 fs-0" href="<?php echo site_url('pricing'); ?>">Ver paquetes</a>

      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog"  style="z-index:1000000000" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">

  <div class="modal-dialog" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close">

          <span aria-hidden="true">&times;</span>

        </button>

        <h5 class="modal-title" id="deleteConfirmModalLabel">Confirmación de eliminación</h5>

      </div>

      <div class="modal-body">

        ¿Estás seguro de que deseas realizar esta acción?

      </div>

      <div class="modal-footer">

        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>

        <button type="button" class="btn btn-danger" id="confirmDelete"><i class="fas fa-trash me-1"></i>Eliminar</button>

      </div>

    </div>

  </div>

</div>

<div class="modal fade" id="confirmMarkAsWonModal" tabindex="-1" aria-labelledby="confirmMarkAsWonModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <h5 class="modal-title" id="deleteConfirmModalLabel">Confirmación acción</h5>
        </div>
            <div class="modal-body">
                ¿Estás seguro de que quieres marcar este Lead como ganado?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmMarkAsWonBtn">Confirmar</button>
            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="deleteConfirmModal2" tabindex="-1" style="z-index:100000;" role="dialog" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border: 2px solid #cbd0dd;">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteConfirmModalLabel">Confirmación de eliminación</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ¿Estás seguro de que deseas realizar esta acción?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="confirmDelete2"><i class="fas fa-trash me-1"></i>Eliminar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="confirmChangesModal" tabindex="-1" style="z-index: 100000;" role="dialog" aria-labelledby="confirmChangesModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" >
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h5 class="modal-title" id="confirmChangesModalLabel">Confirmación de Cambios</h5>
      </div>
      <div class="modal-body">
        ¿Estás seguro de que deseas guardar los cambios realizados?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal" id="cancelChanges">Cancelar</button>
        <button type="button" class="btn btn-success" id="confirmChanges"><i class="fas fa-check me-1"></i><span>Confirmar</span></button>
      </div>
    </div>
  </div>
</div>


      <nav class="navbar navbar-vertical navbar-expand-lg" style="display:none;">

        <script>

          var navbarStyle = window.config.config.phoenixNavbarStyle;

          if (navbarStyle && navbarStyle !== 'transparent') {

            document.querySelector('body').classList.add(`navbar-${navbarStyle}`);

          }

        </script>

        <div class="collapse navbar-collapse" id="navbarVerticalCollapse" >

          <!-- scrollbar removed-->

          <div class="navbar-vertical-content">



            <ul class="navbar-nav flex-column" id="navbarVerticalNav">

              <li class="nav-item">



                <!-- <p class="navbar-vertical-label">Pages</p> -->

                <!-- <hr class="navbar-vertical-line" /> -->

                <?php foreach ($sidebar_menu as $key => $item) {

                  if ((isset($item['collapse']) && $item['collapse']) && count($item['children']) === 0) {

                    continue;

                  }

                  ?>

                      <?php if(count($item['children']) < 1){ ?>

                        <div class="nav-item-wrapper ">

                          <a style="font-size:14px" class="nav-link label-1  menu-item-<?php echo $item['slug']; ?>" href="<?php echo count($item['children']) > 0 ? '#' : $item['href']; ?>"  role="button" data-bs-toggle="" aria-expanded="false">

                            <div class="d-flex align-items-center">

                              <span class="nav-link-icon">

                              <?php if(!empty($item['icon'])){ ?>

                                <span data-feather="<?php echo $item['icon']; ?>" style="width: 16px;"></span>

                              <?php } ?>

                              </span>

                                <span  class="nav-link-text-wrapper">

                                  <span class="nav-link-text" id="<?php if(isset($item['id'])){ echo $item['id'];}?>">

                                    <?php echo _l($item['name'], '', false); ?>

                                  </span>

                                </span>

                            </div>

                          </a>

                        </div>

                      <?php } ?>

                      <?php if(count($item['children']) > 0){ ?>

                        <div class="nav-item-wrapper">

                          <a style="font-size:14px"  class="nav-link dropdown-indicator label-1" href="#nv-<?php echo _l($item['name'], '', false); ?>" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-.<?php echo _l($item['name'], '', false); ?>">

                            <div class="d-flex align-items-center">

                              <div class="dropdown-indicator-icon"><span class="fas fa-caret-right"></span></div>

                              <span class="nav-link-icon">

                                <?php if(!empty($item['icon'])){ ?>

                                  <span data-feather="<?php echo $item['icon']; ?>" style="width: 16px;"></span>

                                <?php } ?>

                                 <span class="nav-link-text" id="<?php if(isset($item['id'])){ echo $item['id'];}?>" >

                                <?php echo _l($item['name'], '', false); ?>

                              </span>

                              <!-- <span class="fa-solid fa-circle text-info ms-1 new-page-indicator" style="font-size: 6px"></span> -->

                            </div>

                          </a>

                          <div class="parent-wrapper label-1">

                            <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-<?php echo _l($item['name'], '', false); ?>">

                              <li class="collapsed-nav-item-title d-none"></li>

                              <?php foreach($item['children'] as $submenu){ ?>

                                <li class="nav-item"><a class="nav-link" href="<?php echo $submenu['href']; ?>" data-bs-toggle="" aria-expanded="false">

                                    <div class="d-flex align-items-center">

                                      <span style=""  class="nav-link-text link-button">

                                        <?php echo _l($submenu['name'],'',false); ?>

                                      </span>

                                    </div>

                                  </a><!-- more inner pages-->

                                </li>

                              <?php } ?>

                              <!-- <li class="nav-item"><a class="nav-link" href="pages/faq/faq-tab.html" data-bs-toggle="" aria-expanded="false">

                                  <div class="d-flex align-items-center"><span class="nav-link-text">Faq tab</span><span class="badge ms-2 badge badge-phoenix badge-phoenix-info ">New</span></div>

                                </a>

                              </li> -->

                            </ul>

                          </div>

                        </div>

                      <?php } ?>

                <?php } ?>

                <!-- <div class="nav-item-wrapper"><a class="nav-link label-1" href="pages/starter.html" role="button" data-bs-toggle="" aria-expanded="false">

                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="compass"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Starter</span></span></div>

                  </a></div> -->

                  <?php if(!is_superadmin()) { ?>

              </li>

                <!-- SETTINGSG -->



                <div class="nav-item-wrapper">

                  <a style="font-size:14px"  class="nav-link dropdown-indicator label-1" href="#nv-email" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-email">

                    <div class="d-flex align-items-center">

                      <div class="dropdown-indicator-icon"><span class="fas fa-caret-right"></span></div><span class="nav-link-icon"><span data-feather="settings"></span></span><span class="nav-link-text" id="step-7">Configuración</span>

                    </div>

                  </a>

                  <div class="parent-wrapper label-1">

                    <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-email">

                      <li class="collapsed-nav-item-title d-none">Configuración</li>



                      <?php

                        $totalSetupMenuItems = 0;

                        foreach($setup_menu as $key => $item){

                        if(isset($item['collapse']) && count($item['children']) === 0) {

                          continue;

                      }

                      $totalSetupMenuItems++;

                      ?>

                      <li class="nav-item menu-item-<?php echo $item['slug']; ?>">

                        <a   class="nav-link link-button dropdown-indicator" href="<?php echo count($item['children']) > 0 ?  '#'.$item['slug'] : $item['href']; ?>" <?php echo count($item['children']) > 0 ? 'data-bs-toggle="collapse" aria-expanded="false"':'' ?>>



                        <div class="d-flex align-items-center">

                            <?php if(count($item['children']) > 0){ ?>

                              <div class="dropdown-indicator-icon"> <span class="fas fa-caret-right"></span></div>

                            <?php } ?>

                            <span class="nav-link-text">

                                <?php echo _l($item['name'],'', false); ?>

                            </span>

                            <?php if (isset($item['badge'], $item['badge']['value']) && !empty($item['badge'])) {?>

                              <span class="nav-link-text badge pull-right

                              <?=isset($item['badge']['type']) &&  $item['badge']['type'] != '' ? "bg-{$item['badge']['type']}" : 'bg-info' ?>"

                              <?=(isset($item['badge']['type']) &&  $item['badge']['type'] == '') ||

                                        isset($item['badge']['color']) ? "style='background-color: {$item['badge']['color']}'" : '' ?>>

                              <?= $item['badge']['value'] ?>

                            </span>

                            <?php } ?>

                            </div>

                        </a>

                        <?php if(count($item['children']) > 0){ ?>

                          <div class="parent-wrapper">

                            <ul class="nav collapse parent" data-bs-parent="#multi-level" id="<?php echo $item['slug']; ?>">

                                <?php foreach($item['children'] as $submenu){

                                  ?>

                                  <li class="nav-item sub-menu-item-<?php echo $submenu['slug']; ?>">

                                  <a class="nav-link" href="<?php echo $submenu['href']; ?>">

                                    <div class="d-flex align-items-center"><span class="nav-link-text">

                                          <?php echo _l($submenu['name'],'',false); ?>

                                      </span></div>

                                      </a>

                                    <?php if (isset($submenu['badge'], $submenu['badge']['value']) && !empty($submenu['badge'])) {?>

                                    <span class="badge pull-right mright5

                                    <?=isset($submenu['badge']['type']) &&  $submenu['badge']['type'] != '' ? "bg-{$submenu['badge']['type']}" : 'bg-info' ?>"

                                    <?=(isset($submenu['badge']['type']) &&  $submenu['badge']['type'] == '') ||

                                        isset($submenu['badge']['color']) ? "style='background-color: {$submenu['badge']['color']}'" : '' ?>>

                                    <?= $submenu['badge']['value'] ?>

                                    </span>

                                    <?php } ?>

                              </li>

                          <?php } ?>

                      </ul>

                          </div>

                  <?php } ?>

                </li>

                <?php } ?>

                <?php hooks()->do_action('after_render_single_setup_menu', $item); ?>

                <?php } ?>

                    </ul>

                    <div class="clock ps-4 mt-2 clock-container-resp" id="clock">
                      <span class="badge text-bg-primary custom-trial-badge">
                          <div class="col-12 col-sm-12 " >
                            <div class="d-flex align-items-center justify-content-start">
                                <span class="me-1 mt-0" data-feather="clock" style="height:12px; width: 12px;"></span>
                                <span class="mt-0 me-2">PERIODO DE PRUEBA</span> <span id="trial-time"></span>
                            </div>
                            <!-- <div class="d-flex align-items-center justify-content-start mb-2">
                              <span class="fs--2">
                                <span class="me-1" data-feather="clock" style="height:13px; width: 13px;"></span>
                              <span class="mt-1">PERIODO DE PRUEBA</span>  </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-center mb-1">

                              <span class="badge badge-phoenix badge-phoenix-primary no-pointer">
                              <h6 class="mb-0 fs--2" ><span class="fs--3">TIEMPO RESTANTE:</span> <span id="trial-time"></span></h6>
                              </span>
                            </div> -->
                            </div>
                          </div>
                      </span>
                    </div>

                  </div>

                </div>



            </ul>

          </div>

        </div>

        <div class="navbar-vertical-footer"><button class="btn navbar-vertical-toggle border-0 fw-semi-bold w-100 white-space-nowrap d-flex align-items-center"><span class="uil uil-left-arrow-to-left fs-0"></span><span class="uil uil-arrow-from-right fs-0"></span><span class="navbar-vertical-footer-text ms-2">Desplegar</span></button></div>

      </nav>

      <nav class="navbar navbar-top fixed-top navbar-expand" id="navbarDefault" style="display:none;">

        <div class="collapse navbar-collapse justify-content-between">

          <div class="navbar-logo">

            <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>


              <div class="d-flex align-items-center">

                <div class="d-flex align-items-center">
                  <a class="navbar-brand me-1 me-sm-3" href="<?php echo admin_url('')?>">
                    <img src="<?php echo base_url('assets/img/logos/logocrmog.png');?>" alt="phoenix" width="65" style="
                    /* -webkit-filter: drop-shadow(5px 5px 5px #222); */
                    filter: drop-shadow(1px 1px 4px #22223455);">
                  </a>

                <div class="clock ps-4 mt-0 d-none clock-container" id="clock-2">
                    <span class="badge text-bg-primary custom-trial-badge">
                        <div class="col-12 col-sm-12 " >
                          <div class="d-flex align-items-center justify-content-start">
                              <span class="me-1 mt-0" data-feather="clock" style="height:12px; width: 12px;"></span>
                              <span class="mt-0 me-1">PERIODO DE PRUEBA</span> <span id="trial-time-2"></span>
                          </div>
                          <!-- <div class="d-flex align-items-center justify-content-center mb-1"> -->

                            <!-- <span class="badge badge-phoenix badge-phoenix-primary no-pointer">
                              <h6 class="mb-0 fs--2"> </h6>
                              </span> -->
                          <!-- </div> -->
                          </div>
                        </div>
                    </span>
                </div>

              </div>


          </div>

          <div class="search-box navbar-top-search-box d-none d-lg-block" data-list='{"valueNames":["title"]}' style="width:25rem;">
            <form class="position-relative" data-bs-toggle="search" data-bs-display="static">
              <input class="form-control search-input fuzzy-search rounded-pill form-control-sm" type="search" placeholder="Buscar..." aria-label="Search" id="search-input" />
              <span class="fas fa-search search-box-icon"></span>
            </form>
            <div class="btn-close position-absolute end-0 top-50 translate-middle cursor-pointer shadow-none" data-dismiss="search" id="close-button"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button></div>
            <div class="dropdown-menu border border-300 font-base start-0 py-0 overflow-hidden w-100">
              <p class="d-none text-center mt-3" id="search-loader"><svg width="30" height="30" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><radialGradient id="a3" cx=".66" fx=".66" cy=".3125" fy=".3125" gradientTransform="scale(1.5)"><stop offset="0" stop-color="#04A6FF"></stop><stop offset=".3" stop-color="#04A6FF" stop-opacity=".9"></stop><stop offset=".6" stop-color="#04A6FF" stop-opacity=".6"></stop><stop offset=".8" stop-color="#04A6FF" stop-opacity=".3"></stop><stop offset="1" stop-color="#04A6FF" stop-opacity="0"></stop></radialGradient><circle transform-origin="center" fill="none" stroke="url(#a3)" stroke-width="18" stroke-linecap="round" stroke-dasharray="200 1000" stroke-dashoffset="0" cx="100" cy="100" r="70"><animateTransform type="rotate" attributeName="transform" calcMode="spline" dur="2" values="360;0" keyTimes="0;1" keySplines="0 0 1 1" repeatCount="indefinite"></animateTransform></circle><circle transform-origin="center" fill="none" opacity=".2" stroke="#04A6FF" stroke-width="18" stroke-linecap="round" cx="100" cy="100" r="70"></circle></svg> </p>

              <div class="scrollbar-overlay" style="max-height: 30rem;" id="search-results-x">

              </div>
            </div>
          </div>

          <ul class="navbar-nav navbar-nav-icons flex-row user-image-container" style="margin-right: 5px">

            <li class="nav-item">

              <div class="theme-control-toggle fa-icon-wait px-2"><input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggle" /><label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="moon"></span></label><label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="sun"></span></label></div>

            </li>

            <li class="nav-item dropdown">

               <a class="nav-link" href="#" style="min-width: 2.5rem; margin-right:5px" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-auto-close="outside" class="position-relative"><span data-feather="bell" style="height:20px;width:20px;"></span>



                <?php if($current_user->total_unread_notifications > 0){ ?>

                  <!-- <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary-500">99+<span class="visually-hidden">unread messages</span></span> -->

                <?php } ?>

              </a>

               <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border border-300 navbar-dropdown-caret" id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication">

                  <?php $this->load->view('admin/includes/notifications'); ?>

              </div>

            </li>

            <li class="nav-item dropdown">

               <a class="nav-link" id="step-8" href="#" style="min-width: 2.5rem; margin-right:5px" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-auto-close="outside" class="position-relative"><span data-feather="help-circle" style="height:20px;width:20px;"></span></a>

               <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border border-300 navbar-dropdown-caret" id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication" style="min-width:250px !important;">
                  <ul class="nav d-flex flex-column mb-2 pb-1">

                    <li class="nav-item"><a class="nav-link px-3 pointer" style="color:black;"onclick="show_tutorial();return false;"><span data-feather="play-circle" style="height:15px;width:15px;margin-right:5px;"></span> <span>Ver tutorial</span></a></li>


                    <li class="nav-item"><a class="nav-link px-3 pointer" style="color:black;"href="<?php echo admin_url('faq');?>"><span data-feather="book-open" style="height:15px;width:15px;margin-right:5px;"></span>Centro de ayuda</a></li>

                  </ul>

               </div>

            </li>

            <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0 ml-2" id="navbarDropdownUser" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">

                <div class="avatar avatar-l ">

                  <?php echo staff_profile_image($current_user->staffid, array('rounded-circle')); ?>



                </div>

              </a>

              <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border border-300" aria-labelledby="navbarDropdownUser">

                <div class="card position-relative border-0">

                  <div class="card-body p-0">

                    <div class="text-center pt-4 pb-3">

                      <div class="avatar avatar-xl ">

                        <?php echo staff_profile_image($current_user->staffid, array('rounded-circle')); ?>

                        <!-- <img class="rounded-circle " src="assets/img/team/72x72/57.webp" alt="" /> -->

                      </div>

                      <h6 class="mt-2 text-black"><?php echo get_staff_full_name(); ?></h6>

                    </div>

                    <!-- <div class="mb-3 mx-3"><input class="form-control form-control-sm" id="statusUpdateInput" type="text" placeholder="Update your status" /></div> -->

                  </div>

                  <div class="overflow-auto scrollbar" style="height: 7rem;">

                    <ul class="nav d-flex flex-column mb-2 pb-1">

                      <li class="nav-item"><a class="nav-link px-3" href="<?php echo admin_url('profile'); ?>"> <span class="me-2 text-900" data-feather="user"></span><span><?php echo _l('nav_my_profile'); ?></span></a></li>

                      <?php if(!is_superadmin()){ ?>

                        <li class="nav-item"><a class="nav-link px-3" href="<?php echo admin_url('staff/timesheets'); ?>"><span class="me-2 text-900" data-feather="pie-chart"></span><?php echo _l('my_timesheets'); ?></a></li>

                      <?php } ?>

                      <li class="nav-item"><a class="nav-link px-3" href="<?php echo admin_url('staff/edit_profile'); ?>"> <span class="me-2 text-900" data-feather="lock"></span><?php echo _l('nav_edit_profile'); ?></a></li>

                    </ul>

                  </div>

                  <div class="card-footer p-0 border-top ">

                    <div class="px-3 my-3"> <a class="btn btn-phoenix-secondary d-flex flex-center w-100" onclick="logout(); return false;"> <span class="me-2" data-feather="log-out"> </span><?php echo _l('nav_logout'); ?></a></div>

                    <!-- <div class="my-2 text-center fw-bold fs--2 text-600"><a class="text-600 me-1" href="#!">Privacy policy</a>&bull;<a class="text-600 mx-1" href="#!">Terms</a>&bull;<a class="text-600 ms-1" href="#!">Cookies</a></div> -->

                  </div>

                </div>

              </div>

            </li>

          </ul>

        </div>

      </nav>

      <nav class="navbar navbar-top navbar-slim fixed-top navbar-expand" id="topNavSlim" style="display:none;">

        <div class="collapse navbar-collapse justify-content-between">

          <div class="navbar-logo">

            <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>

            <a class="navbar-brand navbar-brand" href="index.html">phoenix <span class="text-1000 d-none d-sm-inline">slim</span></a>

          </div>

          <ul class="navbar-nav navbar-nav-icons flex-row">

            <li class="nav-item">

              <div class="theme-control-toggle fa-ion-wait pe-2 theme-control-toggle-slim"><input class="form-check-input ms-0 theme-control-toggle-input" id="themeControlToggle" type="checkbox" data-theme-control="phoenixTheme" value="dark" /><label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon me-1 d-none d-sm-block" data-feather="moon"></span><span class="fs--1 fw-bold">Dark</span></label><label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon me-1 d-none d-sm-block" data-feather="sun"></span><span class="fs--1 fw-bold">Light</span></label></div>

            </li>

            <li class="nav-item"> <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#searchBoxModal"><span data-feather="search" style="height:12px;width:12px;"></span></a></li>

            <li class="nav-item dropdown">

              <a class="nav-link" id="navbarDropdownNotification" href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span data-feather="bell" style="height:12px;width:12px;"></span></a>

              <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border border-300 navbar-dropdown-caret" id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication">

                <div class="card position-relative border-0">

                  <div class="card-header p-2">

                    <div class="d-flex justify-content-between">

                      <h5 class="text-black mb-0">Notificatons</h5><button class="btn btn-link p-0 fs--1 fw-normal" type="button">Mark all as read</button>

                    </div>

                  </div>

                  <div class="card-body p-0">

                    <div class="scrollbar-overlay" style="height: 27rem;">

                      <div class="border-300">

                        <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read border-bottom">

                          <div class="d-flex align-items-center justify-content-between position-relative">

                            <div class="d-flex">

                              <div class="avatar avatar-m status-online me-3">

                              </div>

                              <div class="flex-1 me-sm-3">

                                <h4 class="fs--1 text-black">Jessie Samson</h4>

                                <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2">10m</span></p>

                                <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:41 AM </span>August 7,2021</p>

                              </div>

                            </div>

                            <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                              <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                            </div>

                          </div>

                        </div>

                        <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                          <div class="d-flex align-items-center justify-content-between position-relative">

                            <div class="d-flex">

                              <div class="avatar avatar-m status-online me-3">

                                <div class="avatar-name rounded-circle"><span>J</span></div>

                              </div>

                              <div class="flex-1 me-sm-3">

                                <h4 class="fs--1 text-black">Jane Foster</h4>

                                <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>📅</span>Created an event.<span class="ms-2 text-400 fw-bold fs--2">20m</span></p>

                                <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:20 AM </span>August 7,2021</p>

                              </div>

                            </div>

                            <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                              <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                            </div>

                          </div>

                        </div>

                        <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                          <div class="d-flex align-items-center justify-content-between position-relative">

                            <div class="d-flex">

                              <div class="avatar avatar-m status-online me-3"></div>

                              <div class="flex-1 me-sm-3">

                                <h4 class="fs--1 text-black">Jessie Samson</h4>

                                <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2">1h</span></p>

                                <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:30 AM </span>August 7,2021</p>

                              </div>

                            </div>

                            <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                              <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                            </div>

                          </div>

                        </div>

                      </div>

                      <div class="border-300">

                        <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                          <div class="d-flex align-items-center justify-content-between position-relative">

                            <div class="d-flex">

                              <div class="avatar avatar-m status-online me-3"></div>

                              <div class="flex-1 me-sm-3">

                                <h4 class="fs--1 text-black">Kiera Anderson</h4>

                                <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                                <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:11 AM </span>August 7,2021</p>

                              </div>

                            </div>

                            <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                              <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                            </div>

                          </div>

                        </div>

                        <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                          <div class="d-flex align-items-center justify-content-between position-relative">

                            <div class="d-flex">

                              <div class="avatar avatar-m status-online me-3"></div>

                              <div class="flex-1 me-sm-3">

                                <h4 class="fs--1 text-black">Herman Carter</h4>

                                <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👤</span>Tagged you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                                <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:58 PM </span>August 7,2021</p>

                              </div>

                            </div>

                            <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                              <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                            </div>

                          </div>

                        </div>

                        <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read ">

                          <div class="d-flex align-items-center justify-content-between position-relative">

                            <div class="d-flex">

                              <div class="avatar avatar-m status-online me-3"></div>

                              <div class="flex-1 me-sm-3">

                                <h4 class="fs--1 text-black">Benjamin Button</h4>

                                <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                                <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:18 AM </span>August 7,2021</p>

                              </div>

                            </div>

                            <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                              <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                            </div>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="card-footer p-0 border-top border-0">

                    <div class="my-2 text-center fw-bold fs--2 text-600"><a class="fw-bolder" href="pages/notifications.html">Notification history</a></div>

                  </div>

                </div>

              </div>

            </li>

            <li class="nav-item dropdown">

              <a class="nav-link" id="navbarDropdownNindeDots" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false"><svg width="10" height="10" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">

                  <circle cx="2" cy="2" r="2" fill="currentColor"></circle>

                  <circle cx="2" cy="8" r="2" fill="currentColor"></circle>

                  <circle cx="2" cy="14" r="2" fill="currentColor"></circle>

                  <circle cx="8" cy="8" r="2" fill="currentColor"></circle>

                  <circle cx="8" cy="14" r="2" fill="currentColor"></circle>

                  <circle cx="14" cy="8" r="2" fill="currentColor"></circle>

                  <circle cx="14" cy="14" r="2" fill="currentColor"></circle>

                  <circle cx="8" cy="2" r="2" fill="currentColor"></circle>

                  <circle cx="14" cy="2" r="2" fill="currentColor"></circle>

                </svg></a>

              <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-nide-dots shadow border border-300" aria-labelledby="navbarDropdownNindeDots">

                <div class="card bg-white position-relative border-0">

                  <div class="card-body pt-3 px-3 pb-0 overflow-auto scrollbar" style="height: 20rem;">

                  </div>

                </div>

              </div>

            </li>

            <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0 white-space-nowrap" id="navbarDropdownUser" href="#!" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false">Olivia <span class="fa-solid fa-chevron-down fs--2"></span></a>

              <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border border-300" aria-labelledby="navbarDropdownUser">

                <div class="card position-relative border-0">

                  <div class="card-body p-0">

                    <div class="text-center pt-4 pb-3">

                      <div class="avatar avatar-xl ">

                      </div>

                      <h6 class="mt-2 text-black">Jerry Seinfield</h6>

                    </div>

                    <div class="mb-3 mx-3"><input class="form-control form-control-sm" id="statusUpdateInput" type="text" placeholder="Update your status" /></div>

                  </div>

                  <div class="overflow-auto scrollbar" style="height: 10rem;">

                    <ul class="nav d-flex flex-column mb-2 pb-1">

                      <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user"></span><span>Profile</span></a></li>

                      <li class="nav-item"><a class="nav-link px-3" href="#!"><span class="me-2 text-900" data-feather="pie-chart"></span>Dashboard</a></li>

                      <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="lock"></span>Posts &amp; Activity</a></li>

                      <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="settings"></span>Settings &amp; Privacy </a></li>

                      <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="help-circle"></span>Help Center</a></li>

                      <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="globe"></span>Language</a></li>

                    </ul>

                  </div>

                  <div class="card-footer p-0 border-top">

                    <ul class="nav d-flex flex-column my-3">

                      <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user-plus"></span>Add another account</a></li>

                    </ul>

                    <hr />

                    <div class="px-3"> <a class="btn btn-phoenix-secondary d-flex flex-center w-100" href="#!"> <span class="me-2" data-feather="log-out"> </span>Sign out</a></div>

                    <div class="my-2 text-center fw-bold fs--2 text-600"><a class="text-600 me-1" href="#!">Privacy policy</a>&bull;<a class="text-600 mx-1" href="#!">Terms</a>&bull;<a class="text-600 ms-1" href="#!">Cookies</a></div>

                  </div>

                </div>

              </div>

            </li>

          </ul>

        </div>

      </nav>

      <nav class="navbar navbar-top fixed-top navbar-expand-lg" id="navbarTop" style="display:none;">

        <div class="navbar-logo">

          <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTopCollapse" aria-controls="navbarTopCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>

          <a class="navbar-brand me-1 me-sm-3" href="index.html">

            <div class="d-flex align-items-center">

              <div class="d-flex align-items-center">

                <p class="logo-text ms-2 d-none d-sm-block">phoenix</p>

              </div>

            </div>

          </a>

        </div>

        <div class="collapse navbar-collapse navbar-top-collapse order-1 order-lg-0 justify-content-center" id="navbarTopCollapse">

          <ul class="navbar-nav navbar-nav-top" data-dropdown-on-hover="data-dropdown-on-hover">

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-chart-pie"></span>Home</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="index.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</div>

                  </a></li>

                <li><a class="dropdown-item" href="dashboard/project-management.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clipboard"></span>Project management</div>

                  </a></li>

                <li><a class="dropdown-item" href="dashboard/crm.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="phone"></span>CRM</div>

                  </a></li>

                <li><a class="dropdown-item" href="apps/social/feed.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="share-2"></span>Social feed</div>

                  </a></li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-cube"></span>Apps</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="e-commerce" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="admin" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Admin</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/add-product.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add product</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/products.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/customers.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customers</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/customer-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customer details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/orders.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Orders</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/order-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/refund.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Refund</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="customer" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Customer</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/homepage.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Homepage</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Product details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/products-filter.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products filter</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/cart.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Cart</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/checkout.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Checkout</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/shipping-info.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Shipping info</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/profile.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/favourite-stores.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Favourite stores</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/wishlist.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Wishlist</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/order-tracking.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order tracking</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/invoice.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Invoice</div>

                          </a></li>

                      </ul>

                    </li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="CRM" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="phone"></span>CRM</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/crm/analytics.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Analytics</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/deals.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deals</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/deal-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deal details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/leads.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Leads</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/lead-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lead details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/reports.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/reports-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/add-contact.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add contact</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="project-management" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="clipboard"></span>Project management</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/project-management/create-new.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create new</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-list-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project list view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-card-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project card view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-board-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project board view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/todo-list.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Todo list</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project details</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="apps/chat.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="message-square"></span>Chat</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="email" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="mail"></span>Email</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/email/inbox.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Inbox</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/email/email-detail.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Email detail</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/email/compose.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Compose</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="events" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="bookmark"></span>Events</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/events/create-an-event.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create an event</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/events/event-detail.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Event detail</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="kanban" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="trello"></span>Kanban</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/kanban/kanban.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Kanban</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/kanban/boards.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Boards</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/kanban/create-kanban-board.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create board</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="social" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="share-2"></span>Social</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/social/profile.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/social/settings.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Settings</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="apps/calendar.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="calendar"></span>Calendar</div>

                  </a></li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-files-landscapes-alt"></span>Pages</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="pages/starter.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="compass"></span>Starter</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="faq" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="help-circle"></span>Faq</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/faq/faq-accordion.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq accordion</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/faq/faq-tab.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq tab</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="landing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="globe"></span>Landing</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/landing/default.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Default</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/landing/alternate.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Alternate</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="pricing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="tag"></span>Pricing</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/pricing/pricing-column.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing column</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/pricing/pricing-grid.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing grid</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="pages/notifications.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="bell"></span>Notifications</div>

                  </a></li>

                <li><a class="dropdown-item" href="pages/members.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="users"></span>Members</div>

                  </a></li>

                <li><a class="dropdown-item" href="pages/timeline.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clock"></span>Timeline</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="errors" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="alert-triangle"></span>Errors</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/errors/404.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>404</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/errors/403.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>403</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/errors/500.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>500</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="authentication" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="lock"></span>Authentication</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="simple" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Simple</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="split" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Split</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="Card" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Card</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="layouts" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="layout"></span>Layouts</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="demo/vertical-sidenav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical sidenav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/dark-mode.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/sidenav-collapse.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sidenav collapse</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/darknav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Darknav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/topnav-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Topnav slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/navbar-top-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/navbar-top.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/horizontal-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/combo-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/combo-nav-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/dual-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                      </a></li>

                  </ul>

                </li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-puzzle-piece"></span>Modules</a>

              <ul class="dropdown-menu navbar-dropdown-caret dropdown-menu-card py-0">

                <div class="border-0 scrollbar" style="max-height: 60vh;">

                  <div class="px-3 pt-4 pb-3 img-dropdown">

                    <div class="row gx-4 gy-5">

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="file-text" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Forms</h6>

                        </div><a class="dropdown-link" href="modules/forms/basic/form-control.html">Form control</a><a class="dropdown-link" href="modules/forms/basic/input-group.html">Input group</a><a class="dropdown-link" href="modules/forms/basic/select.html">Select</a><a class="dropdown-link" href="modules/forms/basic/checks.html">Checks</a><a class="dropdown-link" href="modules/forms/basic/range.html">Range</a><a class="dropdown-link" href="modules/forms/basic/floating-labels.html">Floating labels</a><a class="dropdown-link" href="modules/forms/basic/layout.html">Layout</a><a class="dropdown-link" href="modules/forms/advance/advance-select.html">Advance select</a><a class="dropdown-link" href="modules/forms/advance/date-picker.html">Date picker</a><a class="dropdown-link" href="modules/forms/advance/editor.html">Editor</a><a class="dropdown-link" href="modules/forms/advance/file-uploader.html">File uploader</a><a class="dropdown-link" href="modules/forms/advance/rating.html">Rating</a><a class="dropdown-link" href="modules/forms/advance/emoji-button.html">Emoji button</a><a class="dropdown-link" href="modules/forms/validation.html">Validation</a><a class="dropdown-link" href="modules/forms/wizard.html">Wizard</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="grid" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Icons</h6>

                        </div><a class="dropdown-link" href="modules/icons/feather.html">Feather</a><a class="dropdown-link" href="modules/icons/font-awesome.html">Font awesome</a><a class="dropdown-link" href="modules/icons/unicons.html">Unicons</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="bar-chart-2" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">ECharts</h6>

                        </div><a class="dropdown-link" href="modules/echarts/line-charts.html">Line charts</a><a class="dropdown-link" href="modules/echarts/bar-charts.html">Bar charts</a><a class="dropdown-link" href="modules/echarts/candlestick-charts.html">Candlestick charts</a><a class="dropdown-link" href="modules/echarts/geo-map.html">Geo map</a><a class="dropdown-link" href="modules/echarts/scatter-charts.html">Scatter charts</a><a class="dropdown-link" href="modules/echarts/pie-charts.html">Pie charts</a><a class="dropdown-link" href="modules/echarts/gauge-chart.html">Gauge chart</a><a class="dropdown-link" href="modules/echarts/radar-charts.html">Radar charts</a><a class="dropdown-link" href="modules/echarts/heatmap-charts.html">Heatmap charts</a><a class="dropdown-link" href="modules/echarts/how-to-use.html">How to use</a>

                      </div>

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="package" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Components</h6>

                        </div><a class="dropdown-link" href="modules/components/accordion.html">Accordion</a><a class="dropdown-link" href="modules/components/avatar.html">Avatar</a><a class="dropdown-link" href="modules/components/alerts.html">Alerts</a><a class="dropdown-link" href="modules/components/badge.html">Badge</a><a class="dropdown-link" href="modules/components/breadcrumb.html">Breadcrumb</a><a class="dropdown-link" href="modules/components/button.html">Buttons</a><a class="dropdown-link" href="modules/components/calendar.html">Calendar</a><a class="dropdown-link" href="modules/components/card.html">Card</a><a class="dropdown-link" href="modules/components/carousel/bootstrap.html">Bootstrap</a><a class="dropdown-link" href="modules/components/carousel/swiper.html">Swiper</a><a class="dropdown-link" href="modules/components/collapse.html">Collapse</a><a class="dropdown-link" href="modules/components/dropdown.html">Dropdown</a><a class="dropdown-link" href="modules/components/list-group.html">List group</a><a class="dropdown-link" href="modules/components/modal.html">Modals</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navs.html">Navs</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navbar.html">Navbar</a><a class="dropdown-link" href="modules/components/navs-and-tabs/tabs.html">Tabs</a><a class="dropdown-link" href="modules/components/offcanvas.html">Offcanvas</a><a class="dropdown-link" href="modules/components/progress-bar.html">Progress bar</a><a class="dropdown-link" href="modules/components/placeholder.html">Placeholder</a><a class="dropdown-link" href="modules/components/pagination.html">Pagination</a><a class="dropdown-link" href="modules/components/popovers.html">Popovers</a><a class="dropdown-link" href="modules/components/scrollspy.html">Scrollspy</a><a class="dropdown-link" href="modules/components/sortable.html">Sortable</a><a class="dropdown-link" href="modules/components/spinners.html">Spinners</a><a class="dropdown-link" href="modules/components/toast.html">Toast</a><a class="dropdown-link" href="modules/components/tooltips.html">Tooltips</a><a class="dropdown-link" href="modules/components/chat-widget.html">Chat widget</a>

                      </div>

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="columns" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Tables</h6>

                        </div><a class="dropdown-link" href="modules/tables/basic-tables.html">Basic tables</a><a class="dropdown-link" href="modules/tables/advance-tables.html">Advance tables</a><a class="dropdown-link" href="modules/tables/bulk-select.html">Bulk Select</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="tool" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Utilities</h6>

                        </div><a class="dropdown-link" href="modules/utilities/background.html">Background</a><a class="dropdown-link" href="modules/utilities/borders.html">Borders</a><a class="dropdown-link" href="modules/utilities/colors.html">Colors</a><a class="dropdown-link" href="modules/utilities/display.html">Display</a><a class="dropdown-link" href="modules/utilities/flex.html">Flex</a><a class="dropdown-link" href="modules/utilities/stacks.html">Stacks</a><a class="dropdown-link" href="modules/utilities/float.html">Float</a><a class="dropdown-link" href="modules/utilities/grid.html">Grid</a><a class="dropdown-link" href="modules/utilities/interactions.html">Interactions</a><a class="dropdown-link" href="modules/utilities/opacity.html">Opacity</a><a class="dropdown-link" href="modules/utilities/overflow.html">Overflow</a><a class="dropdown-link" href="modules/utilities/position.html">Position</a><a class="dropdown-link" href="modules/utilities/shadows.html">Shadows</a><a class="dropdown-link" href="modules/utilities/sizing.html">Sizing</a><a class="dropdown-link" href="modules/utilities/spacing.html">Spacing</a><a class="dropdown-link" href="modules/utilities/typography.html">Typography</a><a class="dropdown-link" href="modules/utilities/vertical-align.html">Vertical align</a><a class="dropdown-link" href="modules/utilities/visibility.html">Visibility</a>

                      </div>

                    </div>

                  </div>

                </div>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-document-layout-right"></span>Documentation</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="documentation/getting-started.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="life-buoy"></span>Getting started</div>

                  </a></li>

                <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="customization" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="settings"></span>Customization</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="documentation/customization/configuration.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Configuration</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/styling.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Styling</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/dark-mode.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/plugin.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Plugin</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="layouts-doc" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="table"></span>Layouts doc</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="documentation/layouts/vertical-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/horizontal-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/combo-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/dual-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="documentation/gulp.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 fa-brands fa-gulp ms-1 me-1 fa-lg"></span>Gulp</div>

                  </a></li>

                <li><a class="dropdown-item" href="documentation/design-file.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="figma"></span>Design file</div>

                  </a></li>

                <li><a class="dropdown-item active" href="changelog.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="git-merge"></span>Changelog</div>

                  </a></li>

                <li><a class="dropdown-item" href="showcase.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="monitor"></span>Showcase</div>

                  </a></li>

              </ul>

            </li>

          </ul>

        </div>

        <ul class="navbar-nav navbar-nav-icons flex-row">

          <li class="nav-item">

            <div class="theme-control-toggle fa-icon-wait px-2"><input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggle" /><label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="moon"></span></label><label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="sun"></span></label></div>

          </li>

          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#searchBoxModal"><span data-feather="search" style="height:19px;width:19px;margin-bottom: 2px;"></span></a></li>

          <li class="nav-item dropdown">

            <a class="nav-link" href="#" style="min-width: 2.5rem" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-auto-close="outside"><span data-feather="bell" style="height:20px;width:20px;"></span></a>

            <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border border-300 navbar-dropdown-caret" id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication">

              <div class="card position-relative border-0">

                <div class="card-header p-2">

                  <div class="d-flex justify-content-between">

                    <h5 class="text-black mb-0">Notifications</h5><button class="btn btn-link p-0 fs--1 fw-normal" type="button">Mark all as read</button>

                  </div>

                </div>

                <div class="card-body p-0">

                  <div class="scrollbar-overlay" style="height: 27rem;">

                    <div class="border-300">

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jessie Samson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2">10m</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:41 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3">

                              <div class="avatar-name rounded-circle"><span>J</span></div>

                            </div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jane Foster</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>📅</span>Created an event.<span class="ms-2 text-400 fw-bold fs--2">20m</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:20 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jessie Samson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2">1h</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:30 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="border-300">

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Kiera Anderson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:11 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Herman Carter</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👤</span>Tagged you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:58 PM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read ">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Benjamin Button</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:18 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

                <div class="card-footer p-0 border-top border-0">

                  <div class="my-2 text-center fw-bold fs--2 text-600"><a class="fw-bolder" href="pages/notifications.html">Notification history</a></div>

                </div>

              </div>

            </div>

          </li>

          <li class="nav-item dropdown">

            <a class="nav-link" id="navbarDropdownNindeDots" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false"><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">

                <circle cx="2" cy="2" r="2" fill="currentColor"></circle>

                <circle cx="2" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="2" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="2" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="2" r="2" fill="currentColor"></circle>

              </svg></a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-nide-dots shadow border border-300" aria-labelledby="navbarDropdownNindeDots">

              <div class="card bg-white position-relative border-0">



              </div>

            </div>

          </li>

          <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0" id="navbarDropdownUser" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">

              <div class="avatar avatar-l ">

              </div>

            </a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border border-300" aria-labelledby="navbarDropdownUser">

              <div class="card position-relative border-0">

                <div class="card-body p-0">

                  <div class="text-center pt-4 pb-3">

                    <div class="avatar avatar-xl ">

                    </div>

                    <h6 class="mt-2 text-black">Jerry Seinfield</h6>

                  </div>

                  <div class="mb-3 mx-3"><input class="form-control form-control-sm" id="statusUpdateInput" type="text" placeholder="Update your status" /></div>

                </div>

                <div class="overflow-auto scrollbar" style="height: 10rem;">

                  <ul class="nav d-flex flex-column mb-2 pb-1">

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user"></span><span>Profile</span></a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"><span class="me-2 text-900" data-feather="pie-chart"></span>Dashboard</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="lock"></span>Posts &amp; Activity</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="settings"></span>Settings &amp; Privacy </a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="help-circle"></span>Help Center</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="globe"></span>Language</a></li>

                  </ul>

                </div>

                <div class="card-footer p-0 border-top">

                  <ul class="nav d-flex flex-column my-3">

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user-plus"></span>Add another account</a></li>

                  </ul>

                  <hr />

                  <div class="px-3"> <a class="btn btn-phoenix-secondary d-flex flex-center w-100" href="#!"> <span class="me-2" data-feather="log-out"> </span>Sign out</a></div>

                  <div class="my-2 text-center fw-bold fs--2 text-600"><a class="text-600 me-1" href="#!">Privacy policy</a>&bull;<a class="text-600 mx-1" href="#!">Terms</a>&bull;<a class="text-600 ms-1" href="#!">Cookies</a></div>

                </div>

              </div>

            </div>

          </li>

        </ul>

      </nav>

      <nav class="navbar navbar-top navbar-slim justify-content-between fixed-top navbar-expand-lg" id="navbarTopSlim" style="display:none;">

        <div class="navbar-logo">

          <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTopCollapse" aria-controls="navbarTopCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>

          <a class="navbar-brand navbar-brand" href="index.html">phoenix <span class="text-1000 d-none d-sm-inline">slim</span></a>

        </div>

        <div class="collapse navbar-collapse navbar-top-collapse order-1 order-lg-0 justify-content-center" id="navbarTopCollapse">

          <ul class="navbar-nav navbar-nav-top" data-dropdown-on-hover="data-dropdown-on-hover">

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-chart-pie"></span>Home</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="index.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</div>

                  </a></li>

                <li><a class="dropdown-item" href="dashboard/project-management.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clipboard"></span>Project management</div>

                  </a></li>

                <li><a class="dropdown-item" href="dashboard/crm.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="phone"></span>CRM</div>

                  </a></li>

                <li><a class="dropdown-item" href="apps/social/feed.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="share-2"></span>Social feed</div>

                  </a></li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-cube"></span>Apps</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="e-commerce" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="admin" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Admin</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/add-product.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add product</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/products.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/customers.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customers</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/customer-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customer details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/orders.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Orders</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/order-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/refund.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Refund</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="customer" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Customer</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/homepage.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Homepage</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Product details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/products-filter.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products filter</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/cart.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Cart</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/checkout.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Checkout</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/shipping-info.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Shipping info</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/profile.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/favourite-stores.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Favourite stores</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/wishlist.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Wishlist</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/order-tracking.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order tracking</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/invoice.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Invoice</div>

                          </a></li>

                      </ul>

                    </li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="CRM" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="phone"></span>CRM</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/crm/analytics.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Analytics</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/deals.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deals</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/deal-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deal details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/leads.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Leads</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/lead-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lead details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/reports.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/reports-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/add-contact.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add contact</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="project-management" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="clipboard"></span>Project management</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/project-management/create-new.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create new</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-list-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project list view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-card-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project card view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-board-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project board view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/todo-list.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Todo list</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project details</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="apps/chat.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="message-square"></span>Chat</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="email" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="mail"></span>Email</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/email/inbox.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Inbox</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/email/email-detail.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Email detail</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/email/compose.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Compose</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="events" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="bookmark"></span>Events</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/events/create-an-event.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create an event</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/events/event-detail.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Event detail</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="kanban" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="trello"></span>Kanban</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/kanban/kanban.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Kanban</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/kanban/boards.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Boards</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/kanban/create-kanban-board.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create board</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="social" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="share-2"></span>Social</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/social/profile.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/social/settings.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Settings</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="apps/calendar.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="calendar"></span>Calendar</div>

                  </a></li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-files-landscapes-alt"></span>Pages</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="pages/starter.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="compass"></span>Starter</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="faq" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="help-circle"></span>Faq</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/faq/faq-accordion.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq accordion</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/faq/faq-tab.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq tab</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="landing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="globe"></span>Landing</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/landing/default.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Default</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/landing/alternate.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Alternate</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="pricing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="tag"></span>Pricing</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/pricing/pricing-column.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing column</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/pricing/pricing-grid.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing grid</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="pages/notifications.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="bell"></span>Notifications</div>

                  </a></li>

                <li><a class="dropdown-item" href="pages/members.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="users"></span>Members</div>

                  </a></li>

                <li><a class="dropdown-item" href="pages/timeline.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clock"></span>Timeline</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="errors" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="alert-triangle"></span>Errors</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/errors/404.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>404</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/errors/403.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>403</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/errors/500.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>500</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="authentication" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="lock"></span>Authentication</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="simple" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Simple</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="split" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Split</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="Card" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Card</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="layouts" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="layout"></span>Layouts</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="demo/vertical-sidenav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical sidenav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/dark-mode.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/sidenav-collapse.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sidenav collapse</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/darknav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Darknav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/topnav-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Topnav slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/navbar-top-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/navbar-top.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/horizontal-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/combo-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/combo-nav-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/dual-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                      </a></li>

                  </ul>

                </li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-puzzle-piece"></span>Modules</a>

              <ul class="dropdown-menu navbar-dropdown-caret dropdown-menu-card py-0">

                <div class="border-0 scrollbar" style="max-height: 60vh;">

                  <div class="px-3 pt-4 pb-3 img-dropdown">

                    <div class="row gx-4 gy-5">

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="file-text" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Forms</h6>

                        </div><a class="dropdown-link" href="modules/forms/basic/form-control.html">Form control</a><a class="dropdown-link" href="modules/forms/basic/input-group.html">Input group</a><a class="dropdown-link" href="modules/forms/basic/select.html">Select</a><a class="dropdown-link" href="modules/forms/basic/checks.html">Checks</a><a class="dropdown-link" href="modules/forms/basic/range.html">Range</a><a class="dropdown-link" href="modules/forms/basic/floating-labels.html">Floating labels</a><a class="dropdown-link" href="modules/forms/basic/layout.html">Layout</a><a class="dropdown-link" href="modules/forms/advance/advance-select.html">Advance select</a><a class="dropdown-link" href="modules/forms/advance/date-picker.html">Date picker</a><a class="dropdown-link" href="modules/forms/advance/editor.html">Editor</a><a class="dropdown-link" href="modules/forms/advance/file-uploader.html">File uploader</a><a class="dropdown-link" href="modules/forms/advance/rating.html">Rating</a><a class="dropdown-link" href="modules/forms/advance/emoji-button.html">Emoji button</a><a class="dropdown-link" href="modules/forms/validation.html">Validation</a><a class="dropdown-link" href="modules/forms/wizard.html">Wizard</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="grid" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Icons</h6>

                        </div><a class="dropdown-link" href="modules/icons/feather.html">Feather</a><a class="dropdown-link" href="modules/icons/font-awesome.html">Font awesome</a><a class="dropdown-link" href="modules/icons/unicons.html">Unicons</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="bar-chart-2" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">ECharts</h6>

                        </div><a class="dropdown-link" href="modules/echarts/line-charts.html">Line charts</a><a class="dropdown-link" href="modules/echarts/bar-charts.html">Bar charts</a><a class="dropdown-link" href="modules/echarts/candlestick-charts.html">Candlestick charts</a><a class="dropdown-link" href="modules/echarts/geo-map.html">Geo map</a><a class="dropdown-link" href="modules/echarts/scatter-charts.html">Scatter charts</a><a class="dropdown-link" href="modules/echarts/pie-charts.html">Pie charts</a><a class="dropdown-link" href="modules/echarts/gauge-chart.html">Gauge chart</a><a class="dropdown-link" href="modules/echarts/radar-charts.html">Radar charts</a><a class="dropdown-link" href="modules/echarts/heatmap-charts.html">Heatmap charts</a><a class="dropdown-link" href="modules/echarts/how-to-use.html">How to use</a>

                      </div>

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="package" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Components</h6>

                        </div><a class="dropdown-link" href="modules/components/accordion.html">Accordion</a><a class="dropdown-link" href="modules/components/avatar.html">Avatar</a><a class="dropdown-link" href="modules/components/alerts.html">Alerts</a><a class="dropdown-link" href="modules/components/badge.html">Badge</a><a class="dropdown-link" href="modules/components/breadcrumb.html">Breadcrumb</a><a class="dropdown-link" href="modules/components/button.html">Buttons</a><a class="dropdown-link" href="modules/components/calendar.html">Calendar</a><a class="dropdown-link" href="modules/components/card.html">Card</a><a class="dropdown-link" href="modules/components/carousel/bootstrap.html">Bootstrap</a><a class="dropdown-link" href="modules/components/carousel/swiper.html">Swiper</a><a class="dropdown-link" href="modules/components/collapse.html">Collapse</a><a class="dropdown-link" href="modules/components/dropdown.html">Dropdown</a><a class="dropdown-link" href="modules/components/list-group.html">List group</a><a class="dropdown-link" href="modules/components/modal.html">Modals</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navs.html">Navs</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navbar.html">Navbar</a><a class="dropdown-link" href="modules/components/navs-and-tabs/tabs.html">Tabs</a><a class="dropdown-link" href="modules/components/offcanvas.html">Offcanvas</a><a class="dropdown-link" href="modules/components/progress-bar.html">Progress bar</a><a class="dropdown-link" href="modules/components/placeholder.html">Placeholder</a><a class="dropdown-link" href="modules/components/pagination.html">Pagination</a><a class="dropdown-link" href="modules/components/popovers.html">Popovers</a><a class="dropdown-link" href="modules/components/scrollspy.html">Scrollspy</a><a class="dropdown-link" href="modules/components/sortable.html">Sortable</a><a class="dropdown-link" href="modules/components/spinners.html">Spinners</a><a class="dropdown-link" href="modules/components/toast.html">Toast</a><a class="dropdown-link" href="modules/components/tooltips.html">Tooltips</a><a class="dropdown-link" href="modules/components/chat-widget.html">Chat widget</a>

                      </div>

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="columns" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Tables</h6>

                        </div><a class="dropdown-link" href="modules/tables/basic-tables.html">Basic tables</a><a class="dropdown-link" href="modules/tables/advance-tables.html">Advance tables</a><a class="dropdown-link" href="modules/tables/bulk-select.html">Bulk Select</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="tool" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Utilities</h6>

                        </div><a class="dropdown-link" href="modules/utilities/background.html">Background</a><a class="dropdown-link" href="modules/utilities/borders.html">Borders</a><a class="dropdown-link" href="modules/utilities/colors.html">Colors</a><a class="dropdown-link" href="modules/utilities/display.html">Display</a><a class="dropdown-link" href="modules/utilities/flex.html">Flex</a><a class="dropdown-link" href="modules/utilities/stacks.html">Stacks</a><a class="dropdown-link" href="modules/utilities/float.html">Float</a><a class="dropdown-link" href="modules/utilities/grid.html">Grid</a><a class="dropdown-link" href="modules/utilities/interactions.html">Interactions</a><a class="dropdown-link" href="modules/utilities/opacity.html">Opacity</a><a class="dropdown-link" href="modules/utilities/overflow.html">Overflow</a><a class="dropdown-link" href="modules/utilities/position.html">Position</a><a class="dropdown-link" href="modules/utilities/shadows.html">Shadows</a><a class="dropdown-link" href="modules/utilities/sizing.html">Sizing</a><a class="dropdown-link" href="modules/utilities/spacing.html">Spacing</a><a class="dropdown-link" href="modules/utilities/typography.html">Typography</a><a class="dropdown-link" href="modules/utilities/vertical-align.html">Vertical align</a><a class="dropdown-link" href="modules/utilities/visibility.html">Visibility</a>

                      </div>

                    </div>

                  </div>

                </div>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-document-layout-right"></span>Documentation</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="documentation/getting-started.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="life-buoy"></span>Getting started</div>

                  </a></li>

                <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="customization" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="settings"></span>Customization</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="documentation/customization/configuration.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Configuration</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/styling.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Styling</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/dark-mode.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/plugin.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Plugin</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="layouts-doc" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="table"></span>Layouts doc</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="documentation/layouts/vertical-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/horizontal-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/combo-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/dual-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="documentation/gulp.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 fa-brands fa-gulp ms-1 me-1 fa-lg"></span>Gulp</div>

                  </a></li>

                <li><a class="dropdown-item" href="documentation/design-file.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="figma"></span>Design file</div>

                  </a></li>

                <li><a class="dropdown-item active" href="changelog.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="git-merge"></span>Changelog</div>

                  </a></li>

                <li><a class="dropdown-item" href="showcase.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="monitor"></span>Showcase</div>

                  </a></li>

              </ul>

            </li>

          </ul>

        </div>

        <ul class="navbar-nav navbar-nav-icons flex-row">

          <li class="nav-item">

            <div class="theme-control-toggle fa-ion-wait pe-2 theme-control-toggle-slim"><input class="form-check-input ms-0 theme-control-toggle-input" id="themeControlToggle" type="checkbox" data-theme-control="phoenixTheme" value="dark" /><label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon me-1 d-none d-sm-block" data-feather="moon"></span><span class="fs--1 fw-bold">Dark</span></label><label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon me-1 d-none d-sm-block" data-feather="sun"></span><span class="fs--1 fw-bold">Light</span></label></div>

          </li>

          <li class="nav-item"> <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#searchBoxModal"><span data-feather="search" style="height:12px;width:12px;"></span></a></li>

          <li class="nav-item dropdown">

            <a class="nav-link" id="navbarDropdownNotification" href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span data-feather="bell" style="height:12px;width:12px;"></span></a>

            <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border border-300 navbar-dropdown-caret" id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication">

              <div class="card position-relative border-0">

                <div class="card-header p-2">

                  <div class="d-flex justify-content-between">

                    <h5 class="text-black mb-0">Notificatons</h5><button class="btn btn-link p-0 fs--1 fw-normal" type="button">Mark all as read</button>

                  </div>

                </div>

                <div class="card-body p-0">

                  <div class="scrollbar-overlay" style="height: 27rem;">

                    <div class="border-300">

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jessie Samson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2">10m</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:41 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3">

                              <div class="avatar-name rounded-circle"><span>J</span></div>

                            </div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jane Foster</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>📅</span>Created an event.<span class="ms-2 text-400 fw-bold fs--2">20m</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:20 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jessie Samson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2">1h</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:30 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="border-300">

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Kiera Anderson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:11 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Herman Carter</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👤</span>Tagged you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:58 PM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read ">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Benjamin Button</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:18 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

                <div class="card-footer p-0 border-top border-0">

                  <div class="my-2 text-center fw-bold fs--2 text-600"><a class="fw-bolder" href="pages/notifications.html">Notification history</a></div>

                </div>

              </div>

            </div>

          </li>

          <li class="nav-item dropdown">

            <a class="nav-link" id="navbarDropdownNindeDots" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false"><svg width="10" height="10" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">

                <circle cx="2" cy="2" r="2" fill="currentColor"></circle>

                <circle cx="2" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="2" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="2" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="2" r="2" fill="currentColor"></circle>

              </svg></a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-nide-dots shadow border border-300" aria-labelledby="navbarDropdownNindeDots">

              <div class="card bg-white position-relative border-0">

                <div class="card-body pt-3 px-3 pb-0 overflow-auto scrollbar" style="height: 20rem;">



                </div>

              </div>

            </div>

          </li>

          <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0 white-space-nowrap" id="navbarDropdownUser" href="#!" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false">Olivia <span class="fa-solid fa-chevron-down fs--2"></span></a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border border-300" aria-labelledby="navbarDropdownUser">

              <div class="card position-relative border-0">

                <div class="card-body p-0">

                  <div class="text-center pt-4 pb-3">

                    <div class="avatar avatar-xl ">

                    </div>

                    <h6 class="mt-2 text-black">Jerry Seinfield</h6>

                  </div>

                  <div class="mb-3 mx-3"><input class="form-control form-control-sm" id="statusUpdateInput" type="text" placeholder="Update your status" /></div>

                </div>

                <div class="overflow-auto scrollbar" style="height: 10rem;">

                  <ul class="nav d-flex flex-column mb-2 pb-1">

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user"></span><span>Profile</span></a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"><span class="me-2 text-900" data-feather="pie-chart"></span>Dashboard</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="lock"></span>Posts &amp; Activity</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="settings"></span>Settings &amp; Privacy </a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="help-circle"></span>Help Center</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="globe"></span>Language</a></li>

                  </ul>

                </div>

                <div class="card-footer p-0 border-top">

                  <ul class="nav d-flex flex-column my-3">

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user-plus"></span>Add another account</a></li>

                  </ul>

                  <hr />

                  <div class="px-3"> <a class="btn btn-phoenix-secondary d-flex flex-center w-100" href="#!"> <span class="me-2" data-feather="log-out"> </span>Sign out</a></div>

                  <div class="my-2 text-center fw-bold fs--2 text-600"><a class="text-600 me-1" href="#!">Privacy policy</a>&bull;<a class="text-600 mx-1" href="#!">Terms</a>&bull;<a class="text-600 ms-1" href="#!">Cookies</a></div>

                </div>

              </div>

            </div>

          </li>

        </ul>

      </nav>

      <nav class="navbar navbar-top fixed-top navbar-expand-lg" id="navbarCombo" data-navbar-top="combo" data-move-target="#navbarVerticalNav" style="display:none;">

        <div class="navbar-logo">

          <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>

          <a class="navbar-brand me-1 me-sm-3" href="index.html">

            <div class="d-flex align-items-center">

              <div class="d-flex align-items-center">

                <p class="logo-text ms-2 d-none d-sm-block">phoenix</p>

              </div>

            </div>

          </a>

        </div>

        <div class="collapse navbar-collapse navbar-top-collapse order-1 order-lg-0 justify-content-center" id="navbarTopCollapse">

          <ul class="navbar-nav navbar-nav-top" data-dropdown-on-hover="data-dropdown-on-hover">

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-chart-pie"></span>Home</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="index.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</div>

                  </a></li>

                <li><a class="dropdown-item" href="dashboard/project-management.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clipboard"></span>Project management</div>

                  </a></li>

                <li><a class="dropdown-item" href="dashboard/crm.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="phone"></span>CRM</div>

                  </a></li>

                <li><a class="dropdown-item" href="apps/social/feed.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="share-2"></span>Social feed</div>

                  </a></li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-cube"></span>Apps</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="e-commerce" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="admin" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Admin</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/add-product.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add product</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/products.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/customers.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customers</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/customer-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customer details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/orders.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Orders</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/order-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/refund.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Refund</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="customer" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Customer</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/homepage.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Homepage</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Product details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/products-filter.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products filter</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/cart.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Cart</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/checkout.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Checkout</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/shipping-info.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Shipping info</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/profile.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/favourite-stores.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Favourite stores</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/wishlist.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Wishlist</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/order-tracking.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order tracking</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/invoice.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Invoice</div>

                          </a></li>

                      </ul>

                    </li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="CRM" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="phone"></span>CRM</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/crm/analytics.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Analytics</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/deals.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deals</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/deal-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deal details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/leads.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Leads</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/lead-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lead details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/reports.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/reports-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/add-contact.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add contact</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="project-management" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="clipboard"></span>Project management</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/project-management/create-new.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create new</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-list-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project list view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-card-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project card view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-board-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project board view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/todo-list.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Todo list</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project details</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="apps/chat.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="message-square"></span>Chat</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="email" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="mail"></span>Email</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/email/inbox.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Inbox</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/email/email-detail.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Email detail</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/email/compose.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Compose</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="events" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="bookmark"></span>Events</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/events/create-an-event.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create an event</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/events/event-detail.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Event detail</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="kanban" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="trello"></span>Kanban</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/kanban/kanban.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Kanban</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/kanban/boards.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Boards</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/kanban/create-kanban-board.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create board</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="social" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="share-2"></span>Social</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/social/profile.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/social/settings.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Settings</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="apps/calendar.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="calendar"></span>Calendar</div>

                  </a></li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-files-landscapes-alt"></span>Pages</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="pages/starter.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="compass"></span>Starter</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="faq" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="help-circle"></span>Faq</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/faq/faq-accordion.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq accordion</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/faq/faq-tab.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq tab</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="landing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="globe"></span>Landing</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/landing/default.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Default</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/landing/alternate.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Alternate</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="pricing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="tag"></span>Pricing</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/pricing/pricing-column.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing column</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/pricing/pricing-grid.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing grid</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="pages/notifications.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="bell"></span>Notifications</div>

                  </a></li>

                <li><a class="dropdown-item" href="pages/members.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="users"></span>Members</div>

                  </a></li>

                <li><a class="dropdown-item" href="pages/timeline.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clock"></span>Timeline</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="errors" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="alert-triangle"></span>Errors</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/errors/404.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>404</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/errors/403.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>403</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/errors/500.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>500</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="authentication" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="lock"></span>Authentication</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="simple" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Simple</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="split" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Split</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="Card" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Card</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="layouts" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="layout"></span>Layouts</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="demo/vertical-sidenav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical sidenav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/dark-mode.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/sidenav-collapse.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sidenav collapse</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/darknav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Darknav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/topnav-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Topnav slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/navbar-top-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/navbar-top.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/horizontal-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/combo-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/combo-nav-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/dual-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                      </a></li>

                  </ul>

                </li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-puzzle-piece"></span>Modules</a>

              <ul class="dropdown-menu navbar-dropdown-caret dropdown-menu-card py-0">

                <div class="border-0 scrollbar" style="max-height: 60vh;">

                  <div class="px-3 pt-4 pb-3 img-dropdown">

                    <div class="row gx-4 gy-5">

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="file-text" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Forms</h6>

                        </div><a class="dropdown-link" href="modules/forms/basic/form-control.html">Form control</a><a class="dropdown-link" href="modules/forms/basic/input-group.html">Input group</a><a class="dropdown-link" href="modules/forms/basic/select.html">Select</a><a class="dropdown-link" href="modules/forms/basic/checks.html">Checks</a><a class="dropdown-link" href="modules/forms/basic/range.html">Range</a><a class="dropdown-link" href="modules/forms/basic/floating-labels.html">Floating labels</a><a class="dropdown-link" href="modules/forms/basic/layout.html">Layout</a><a class="dropdown-link" href="modules/forms/advance/advance-select.html">Advance select</a><a class="dropdown-link" href="modules/forms/advance/date-picker.html">Date picker</a><a class="dropdown-link" href="modules/forms/advance/editor.html">Editor</a><a class="dropdown-link" href="modules/forms/advance/file-uploader.html">File uploader</a><a class="dropdown-link" href="modules/forms/advance/rating.html">Rating</a><a class="dropdown-link" href="modules/forms/advance/emoji-button.html">Emoji button</a><a class="dropdown-link" href="modules/forms/validation.html">Validation</a><a class="dropdown-link" href="modules/forms/wizard.html">Wizard</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="grid" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Icons</h6>

                        </div><a class="dropdown-link" href="modules/icons/feather.html">Feather</a><a class="dropdown-link" href="modules/icons/font-awesome.html">Font awesome</a><a class="dropdown-link" href="modules/icons/unicons.html">Unicons</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="bar-chart-2" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">ECharts</h6>

                        </div><a class="dropdown-link" href="modules/echarts/line-charts.html">Line charts</a><a class="dropdown-link" href="modules/echarts/bar-charts.html">Bar charts</a><a class="dropdown-link" href="modules/echarts/candlestick-charts.html">Candlestick charts</a><a class="dropdown-link" href="modules/echarts/geo-map.html">Geo map</a><a class="dropdown-link" href="modules/echarts/scatter-charts.html">Scatter charts</a><a class="dropdown-link" href="modules/echarts/pie-charts.html">Pie charts</a><a class="dropdown-link" href="modules/echarts/gauge-chart.html">Gauge chart</a><a class="dropdown-link" href="modules/echarts/radar-charts.html">Radar charts</a><a class="dropdown-link" href="modules/echarts/heatmap-charts.html">Heatmap charts</a><a class="dropdown-link" href="modules/echarts/how-to-use.html">How to use</a>

                      </div>

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="package" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Components</h6>

                        </div><a class="dropdown-link" href="modules/components/accordion.html">Accordion</a><a class="dropdown-link" href="modules/components/avatar.html">Avatar</a><a class="dropdown-link" href="modules/components/alerts.html">Alerts</a><a class="dropdown-link" href="modules/components/badge.html">Badge</a><a class="dropdown-link" href="modules/components/breadcrumb.html">Breadcrumb</a><a class="dropdown-link" href="modules/components/button.html">Buttons</a><a class="dropdown-link" href="modules/components/calendar.html">Calendar</a><a class="dropdown-link" href="modules/components/card.html">Card</a><a class="dropdown-link" href="modules/components/carousel/bootstrap.html">Bootstrap</a><a class="dropdown-link" href="modules/components/carousel/swiper.html">Swiper</a><a class="dropdown-link" href="modules/components/collapse.html">Collapse</a><a class="dropdown-link" href="modules/components/dropdown.html">Dropdown</a><a class="dropdown-link" href="modules/components/list-group.html">List group</a><a class="dropdown-link" href="modules/components/modal.html">Modals</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navs.html">Navs</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navbar.html">Navbar</a><a class="dropdown-link" href="modules/components/navs-and-tabs/tabs.html">Tabs</a><a class="dropdown-link" href="modules/components/offcanvas.html">Offcanvas</a><a class="dropdown-link" href="modules/components/progress-bar.html">Progress bar</a><a class="dropdown-link" href="modules/components/placeholder.html">Placeholder</a><a class="dropdown-link" href="modules/components/pagination.html">Pagination</a><a class="dropdown-link" href="modules/components/popovers.html">Popovers</a><a class="dropdown-link" href="modules/components/scrollspy.html">Scrollspy</a><a class="dropdown-link" href="modules/components/sortable.html">Sortable</a><a class="dropdown-link" href="modules/components/spinners.html">Spinners</a><a class="dropdown-link" href="modules/components/toast.html">Toast</a><a class="dropdown-link" href="modules/components/tooltips.html">Tooltips</a><a class="dropdown-link" href="modules/components/chat-widget.html">Chat widget</a>

                      </div>

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="columns" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Tables</h6>

                        </div><a class="dropdown-link" href="modules/tables/basic-tables.html">Basic tables</a><a class="dropdown-link" href="modules/tables/advance-tables.html">Advance tables</a><a class="dropdown-link" href="modules/tables/bulk-select.html">Bulk Select</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="tool" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Utilities</h6>

                        </div><a class="dropdown-link" href="modules/utilities/background.html">Background</a><a class="dropdown-link" href="modules/utilities/borders.html">Borders</a><a class="dropdown-link" href="modules/utilities/colors.html">Colors</a><a class="dropdown-link" href="modules/utilities/display.html">Display</a><a class="dropdown-link" href="modules/utilities/flex.html">Flex</a><a class="dropdown-link" href="modules/utilities/stacks.html">Stacks</a><a class="dropdown-link" href="modules/utilities/float.html">Float</a><a class="dropdown-link" href="modules/utilities/grid.html">Grid</a><a class="dropdown-link" href="modules/utilities/interactions.html">Interactions</a><a class="dropdown-link" href="modules/utilities/opacity.html">Opacity</a><a class="dropdown-link" href="modules/utilities/overflow.html">Overflow</a><a class="dropdown-link" href="modules/utilities/position.html">Position</a><a class="dropdown-link" href="modules/utilities/shadows.html">Shadows</a><a class="dropdown-link" href="modules/utilities/sizing.html">Sizing</a><a class="dropdown-link" href="modules/utilities/spacing.html">Spacing</a><a class="dropdown-link" href="modules/utilities/typography.html">Typography</a><a class="dropdown-link" href="modules/utilities/vertical-align.html">Vertical align</a><a class="dropdown-link" href="modules/utilities/visibility.html">Visibility</a>

                      </div>

                    </div>

                  </div>

                </div>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-document-layout-right"></span>Documentation</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="documentation/getting-started.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="life-buoy"></span>Getting started</div>

                  </a></li>

                <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="customization" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="settings"></span>Customization</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="documentation/customization/configuration.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Configuration</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/styling.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Styling</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/dark-mode.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/plugin.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Plugin</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="layouts-doc" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="table"></span>Layouts doc</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="documentation/layouts/vertical-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/horizontal-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/combo-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/dual-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="documentation/gulp.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 fa-brands fa-gulp ms-1 me-1 fa-lg"></span>Gulp</div>

                  </a></li>

                <li><a class="dropdown-item" href="documentation/design-file.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="figma"></span>Design file</div>

                  </a></li>

                <li><a class="dropdown-item active" href="changelog.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="git-merge"></span>Changelog</div>

                  </a></li>

                <li><a class="dropdown-item" href="showcase.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="monitor"></span>Showcase</div>

                  </a></li>

              </ul>

            </li>

          </ul>

        </div>

        <ul class="navbar-nav navbar-nav-icons flex-row">

          <li class="nav-item">

            <div class="theme-control-toggle fa-icon-wait px-2"><input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggle" /><label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="moon"></span></label><label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="sun"></span></label></div>

          </li>

          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#searchBoxModal"><span data-feather="search" style="height:19px;width:19px;margin-bottom: 2px;"></span></a></li>

          <li class="nav-item dropdown">

            <a class="nav-link" href="#" style="min-width: 2.5rem" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-auto-close="outside"><span data-feather="bell" style="height:20px;width:20px;"></span></a>

            <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border border-300 navbar-dropdown-caret" id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication">

              <div class="card position-relative border-0">

                <div class="card-header p-2">

                  <div class="d-flex justify-content-between">

                    <h5 class="text-black mb-0">Notificatons</h5><button class="btn btn-link p-0 fs--1 fw-normal" type="button">Mark all as read</button>

                  </div>

                </div>

                <div class="card-body p-0">

                  <div class="scrollbar-overlay" style="height: 27rem;">

                    <div class="border-300">

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jessie Samson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2">10m</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:41 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3">

                              <div class="avatar-name rounded-circle"><span>J</span></div>

                            </div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jane Foster</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>📅</span>Created an event.<span class="ms-2 text-400 fw-bold fs--2">20m</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:20 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jessie Samson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2">1h</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:30 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="border-300">

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Kiera Anderson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:11 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Herman Carter</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👤</span>Tagged you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:58 PM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read ">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Benjamin Button</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:18 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

                <div class="card-footer p-0 border-top border-0">

                  <div class="my-2 text-center fw-bold fs--2 text-600"><a class="fw-bolder" href="pages/notifications.html">Notification history</a></div>

                </div>

              </div>

            </div>

          </li>

          <li class="nav-item dropdown">

            <a class="nav-link" id="navbarDropdownNindeDots" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false"><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">

                <circle cx="2" cy="2" r="2" fill="currentColor"></circle>

                <circle cx="2" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="2" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="2" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="2" r="2" fill="currentColor"></circle>

              </svg></a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-nide-dots shadow border border-300" aria-labelledby="navbarDropdownNindeDots">

              <div class="card bg-white position-relative border-0">

                <div class="card-body pt-3 px-3 pb-0 overflow-auto scrollbar" style="height: 20rem;">



                </div>

              </div>

            </div>

          </li>

          <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0" id="navbarDropdownUser" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">

              <div class="avatar avatar-l ">



              </div>

            </a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border border-300" aria-labelledby="navbarDropdownUser">

              <div class="card position-relative border-0">

                <div class="card-body p-0">

                  <div class="text-center pt-4 pb-3">

                    <div class="avatar avatar-xl ">

                    </div>

                    <h6 class="mt-2 text-black">Jerry Seinfield</h6>

                  </div>

                  <div class="mb-3 mx-3"><input class="form-control form-control-sm" id="statusUpdateInput" type="text" placeholder="Update your status" /></div>

                </div>

                <div class="overflow-auto scrollbar" style="height: 10rem;">

                  <ul class="nav d-flex flex-column mb-2 pb-1">

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user"></span><span>Profile</span></a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"><span class="me-2 text-900" data-feather="pie-chart"></span>Dashboard</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="lock"></span>Posts &amp; Activity</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="settings"></span>Settings &amp; Privacy </a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="help-circle"></span>Help Center</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="globe"></span>Language</a></li>

                  </ul>

                </div>

                <div class="card-footer p-0 border-top">

                  <ul class="nav d-flex flex-column my-3">

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user-plus"></span>Add another account</a></li>

                  </ul>

                  <hr />

                  <div class="px-3"> <a class="btn btn-phoenix-secondary d-flex flex-center w-100" href="#!"> <span class="me-2" data-feather="log-out"> </span>Sign out</a></div>

                  <div class="my-2 text-center fw-bold fs--2 text-600"><a class="text-600 me-1" href="#!">Privacy policy</a>&bull;<a class="text-600 mx-1" href="#!">Terms</a>&bull;<a class="text-600 ms-1" href="#!">Cookies</a></div>

                </div>

              </div>

            </div>

          </li>

        </ul>

      </nav>

      <nav class="navbar navbar-top fixed-top navbar-slim justify-content-between navbar-expand-lg" id="navbarComboSlim" data-navbar-top="combo" data-move-target="#navbarVerticalNav" style="display:none;">

        <div class="navbar-logo">

          <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>

          <a class="navbar-brand navbar-brand" href="index.html">phoenix <span class="text-1000 d-none d-sm-inline">slim</span></a>

        </div>

        <div class="collapse navbar-collapse navbar-top-collapse order-1 order-lg-0 justify-content-center" id="navbarTopCollapse">

          <ul class="navbar-nav navbar-nav-top" data-dropdown-on-hover="data-dropdown-on-hover">

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-chart-pie"></span>Home</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="index.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</div>

                  </a></li>

                <li><a class="dropdown-item" href="dashboard/project-management.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clipboard"></span>Project management</div>

                  </a></li>

                <li><a class="dropdown-item" href="dashboard/crm.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="phone"></span>CRM</div>

                  </a></li>

                <li><a class="dropdown-item" href="apps/social/feed.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="share-2"></span>Social feed</div>

                  </a></li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-cube"></span>Apps</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="e-commerce" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="admin" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Admin</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/add-product.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add product</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/products.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/customers.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customers</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/customer-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customer details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/orders.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Orders</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/order-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/admin/refund.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Refund</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="customer" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Customer</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/homepage.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Homepage</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Product details</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/products-filter.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products filter</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/cart.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Cart</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/checkout.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Checkout</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/shipping-info.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Shipping info</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/profile.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/favourite-stores.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Favourite stores</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/wishlist.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Wishlist</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/order-tracking.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order tracking</div>

                          </a></li>

                        <li><a class="dropdown-item" href="apps/e-commerce/landing/invoice.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Invoice</div>

                          </a></li>

                      </ul>

                    </li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="CRM" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="phone"></span>CRM</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/crm/analytics.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Analytics</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/deals.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deals</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/deal-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deal details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/leads.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Leads</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/lead-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lead details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/reports.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/reports-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports details</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/crm/add-contact.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add contact</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="project-management" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="clipboard"></span>Project management</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/project-management/create-new.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create new</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-list-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project list view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-card-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project card view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-board-view.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project board view</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/todo-list.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Todo list</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/project-management/project-details.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project details</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="apps/chat.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="message-square"></span>Chat</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="email" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="mail"></span>Email</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/email/inbox.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Inbox</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/email/email-detail.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Email detail</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/email/compose.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Compose</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="events" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="bookmark"></span>Events</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/events/create-an-event.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create an event</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/events/event-detail.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Event detail</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="kanban" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="trello"></span>Kanban</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/kanban/kanban.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Kanban</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/kanban/boards.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Boards</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/kanban/create-kanban-board.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create board</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="social" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="share-2"></span>Social</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="apps/social/profile.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                      </a></li>

                    <li><a class="dropdown-item" href="apps/social/settings.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Settings</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="apps/calendar.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="calendar"></span>Calendar</div>

                  </a></li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-files-landscapes-alt"></span>Pages</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="pages/starter.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="compass"></span>Starter</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="faq" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="help-circle"></span>Faq</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/faq/faq-accordion.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq accordion</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/faq/faq-tab.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq tab</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="landing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="globe"></span>Landing</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/landing/default.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Default</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/landing/alternate.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Alternate</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="pricing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="tag"></span>Pricing</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/pricing/pricing-column.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing column</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/pricing/pricing-grid.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing grid</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="pages/notifications.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="bell"></span>Notifications</div>

                  </a></li>

                <li><a class="dropdown-item" href="pages/members.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="users"></span>Members</div>

                  </a></li>

                <li><a class="dropdown-item" href="pages/timeline.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clock"></span>Timeline</div>

                  </a></li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="errors" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="alert-triangle"></span>Errors</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="pages/errors/404.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>404</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/errors/403.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>403</div>

                      </a></li>

                    <li><a class="dropdown-item" href="pages/errors/500.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>500</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="authentication" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="lock"></span>Authentication</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="simple" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Simple</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/simple/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="split" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Split</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/split/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="Card" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                        <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Card</span></div>

                      </a>

                      <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-in.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-up.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/sign-out.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/forgot-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/reset-password.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/lock-screen.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                          </a></li>

                        <li><a class="dropdown-item" href="pages/authentication/card/2FA.html">

                            <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                          </a></li>

                      </ul>

                    </li>

                  </ul>

                </li>

                <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="layouts" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="layout"></span>Layouts</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="demo/vertical-sidenav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical sidenav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/dark-mode.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/sidenav-collapse.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sidenav collapse</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/darknav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Darknav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/topnav-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Topnav slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/navbar-top-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/navbar-top.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/horizontal-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/combo-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/combo-nav-slim.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav slim</div>

                      </a></li>

                    <li><a class="dropdown-item" href="demo/dual-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                      </a></li>

                  </ul>

                </li>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-puzzle-piece"></span>Modules</a>

              <ul class="dropdown-menu navbar-dropdown-caret dropdown-menu-card py-0">

                <div class="border-0 scrollbar" style="max-height: 60vh;">

                  <div class="px-3 pt-4 pb-3 img-dropdown">

                    <div class="row gx-4 gy-5">

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="file-text" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Forms</h6>

                        </div><a class="dropdown-link" href="modules/forms/basic/form-control.html">Form control</a><a class="dropdown-link" href="modules/forms/basic/input-group.html">Input group</a><a class="dropdown-link" href="modules/forms/basic/select.html">Select</a><a class="dropdown-link" href="modules/forms/basic/checks.html">Checks</a><a class="dropdown-link" href="modules/forms/basic/range.html">Range</a><a class="dropdown-link" href="modules/forms/basic/floating-labels.html">Floating labels</a><a class="dropdown-link" href="modules/forms/basic/layout.html">Layout</a><a class="dropdown-link" href="modules/forms/advance/advance-select.html">Advance select</a><a class="dropdown-link" href="modules/forms/advance/date-picker.html">Date picker</a><a class="dropdown-link" href="modules/forms/advance/editor.html">Editor</a><a class="dropdown-link" href="modules/forms/advance/file-uploader.html">File uploader</a><a class="dropdown-link" href="modules/forms/advance/rating.html">Rating</a><a class="dropdown-link" href="modules/forms/advance/emoji-button.html">Emoji button</a><a class="dropdown-link" href="modules/forms/validation.html">Validation</a><a class="dropdown-link" href="modules/forms/wizard.html">Wizard</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="grid" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Icons</h6>

                        </div><a class="dropdown-link" href="modules/icons/feather.html">Feather</a><a class="dropdown-link" href="modules/icons/font-awesome.html">Font awesome</a><a class="dropdown-link" href="modules/icons/unicons.html">Unicons</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="bar-chart-2" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">ECharts</h6>

                        </div><a class="dropdown-link" href="modules/echarts/line-charts.html">Line charts</a><a class="dropdown-link" href="modules/echarts/bar-charts.html">Bar charts</a><a class="dropdown-link" href="modules/echarts/candlestick-charts.html">Candlestick charts</a><a class="dropdown-link" href="modules/echarts/geo-map.html">Geo map</a><a class="dropdown-link" href="modules/echarts/scatter-charts.html">Scatter charts</a><a class="dropdown-link" href="modules/echarts/pie-charts.html">Pie charts</a><a class="dropdown-link" href="modules/echarts/gauge-chart.html">Gauge chart</a><a class="dropdown-link" href="modules/echarts/radar-charts.html">Radar charts</a><a class="dropdown-link" href="modules/echarts/heatmap-charts.html">Heatmap charts</a><a class="dropdown-link" href="modules/echarts/how-to-use.html">How to use</a>

                      </div>

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="package" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Components</h6>

                        </div><a class="dropdown-link" href="modules/components/accordion.html">Accordion</a><a class="dropdown-link" href="modules/components/avatar.html">Avatar</a><a class="dropdown-link" href="modules/components/alerts.html">Alerts</a><a class="dropdown-link" href="modules/components/badge.html">Badge</a><a class="dropdown-link" href="modules/components/breadcrumb.html">Breadcrumb</a><a class="dropdown-link" href="modules/components/button.html">Buttons</a><a class="dropdown-link" href="modules/components/calendar.html">Calendar</a><a class="dropdown-link" href="modules/components/card.html">Card</a><a class="dropdown-link" href="modules/components/carousel/bootstrap.html">Bootstrap</a><a class="dropdown-link" href="modules/components/carousel/swiper.html">Swiper</a><a class="dropdown-link" href="modules/components/collapse.html">Collapse</a><a class="dropdown-link" href="modules/components/dropdown.html">Dropdown</a><a class="dropdown-link" href="modules/components/list-group.html">List group</a><a class="dropdown-link" href="modules/components/modal.html">Modals</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navs.html">Navs</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navbar.html">Navbar</a><a class="dropdown-link" href="modules/components/navs-and-tabs/tabs.html">Tabs</a><a class="dropdown-link" href="modules/components/offcanvas.html">Offcanvas</a><a class="dropdown-link" href="modules/components/progress-bar.html">Progress bar</a><a class="dropdown-link" href="modules/components/placeholder.html">Placeholder</a><a class="dropdown-link" href="modules/components/pagination.html">Pagination</a><a class="dropdown-link" href="modules/components/popovers.html">Popovers</a><a class="dropdown-link" href="modules/components/scrollspy.html">Scrollspy</a><a class="dropdown-link" href="modules/components/sortable.html">Sortable</a><a class="dropdown-link" href="modules/components/spinners.html">Spinners</a><a class="dropdown-link" href="modules/components/toast.html">Toast</a><a class="dropdown-link" href="modules/components/tooltips.html">Tooltips</a><a class="dropdown-link" href="modules/components/chat-widget.html">Chat widget</a>

                      </div>

                      <div class="col-12 col-sm-6 col-md-4">

                        <div class="dropdown-item-group"><span class="me-2" data-feather="columns" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Tables</h6>

                        </div><a class="dropdown-link" href="modules/tables/basic-tables.html">Basic tables</a><a class="dropdown-link" href="modules/tables/advance-tables.html">Advance tables</a><a class="dropdown-link" href="modules/tables/bulk-select.html">Bulk Select</a>

                        <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="tool" style="stroke-width:2;"></span>

                          <h6 class="dropdown-item-title">Utilities</h6>

                        </div><a class="dropdown-link" href="modules/utilities/background.html">Background</a><a class="dropdown-link" href="modules/utilities/borders.html">Borders</a><a class="dropdown-link" href="modules/utilities/colors.html">Colors</a><a class="dropdown-link" href="modules/utilities/display.html">Display</a><a class="dropdown-link" href="modules/utilities/flex.html">Flex</a><a class="dropdown-link" href="modules/utilities/stacks.html">Stacks</a><a class="dropdown-link" href="modules/utilities/float.html">Float</a><a class="dropdown-link" href="modules/utilities/grid.html">Grid</a><a class="dropdown-link" href="modules/utilities/interactions.html">Interactions</a><a class="dropdown-link" href="modules/utilities/opacity.html">Opacity</a><a class="dropdown-link" href="modules/utilities/overflow.html">Overflow</a><a class="dropdown-link" href="modules/utilities/position.html">Position</a><a class="dropdown-link" href="modules/utilities/shadows.html">Shadows</a><a class="dropdown-link" href="modules/utilities/sizing.html">Sizing</a><a class="dropdown-link" href="modules/utilities/spacing.html">Spacing</a><a class="dropdown-link" href="modules/utilities/typography.html">Typography</a><a class="dropdown-link" href="modules/utilities/vertical-align.html">Vertical align</a><a class="dropdown-link" href="modules/utilities/visibility.html">Visibility</a>

                      </div>

                    </div>

                  </div>

                </div>

              </ul>

            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-document-layout-right"></span>Documentation</a>

              <ul class="dropdown-menu navbar-dropdown-caret">

                <li><a class="dropdown-item" href="documentation/getting-started.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="life-buoy"></span>Getting started</div>

                  </a></li>

                <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="customization" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="settings"></span>Customization</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="documentation/customization/configuration.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Configuration</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/styling.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Styling</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/dark-mode.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/customization/plugin.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Plugin</div>

                      </a></li>

                  </ul>

                </li>

                <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="layouts-doc" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                    <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="table"></span>Layouts doc</span></div>

                  </a>

                  <ul class="dropdown-menu">

                    <li><a class="dropdown-item" href="documentation/layouts/vertical-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/horizontal-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/combo-navbar.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo navbar</div>

                      </a></li>

                    <li><a class="dropdown-item" href="documentation/layouts/dual-nav.html">

                        <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                      </a></li>

                  </ul>

                </li>

                <li><a class="dropdown-item" href="documentation/gulp.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 fa-brands fa-gulp ms-1 me-1 fa-lg"></span>Gulp</div>

                  </a></li>

                <li><a class="dropdown-item" href="documentation/design-file.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="figma"></span>Design file</div>

                  </a></li>

                <li><a class="dropdown-item active" href="changelog.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="git-merge"></span>Changelog</div>

                  </a></li>

                <li><a class="dropdown-item" href="showcase.html">

                    <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="monitor"></span>Showcase</div>

                  </a></li>

              </ul>

            </li>

          </ul>

        </div>

        <ul class="navbar-nav navbar-nav-icons flex-row">

          <li class="nav-item">

            <div class="theme-control-toggle fa-ion-wait pe-2 theme-control-toggle-slim"><input class="form-check-input ms-0 theme-control-toggle-input" id="themeControlToggle" type="checkbox" data-theme-control="phoenixTheme" value="dark" /><label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon me-1 d-none d-sm-block" data-feather="moon"></span><span class="fs--1 fw-bold">Dark</span></label><label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon me-1 d-none d-sm-block" data-feather="sun"></span><span class="fs--1 fw-bold">Light</span></label></div>

          </li>

          <li class="nav-item"> <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#searchBoxModal"><span data-feather="search" style="height:12px;width:12px;"></span></a></li>

          <li class="nav-item dropdown">

            <a class="nav-link" id="navbarDropdownNotification" href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span data-feather="bell" style="height:12px;width:12px;"></span></a>

            <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border border-300 navbar-dropdown-caret" id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication">

              <div class="card position-relative border-0">

                <div class="card-header p-2">

                  <div class="d-flex justify-content-between">

                    <h5 class="text-black mb-0">Notificatons</h5><button class="btn btn-link p-0 fs--1 fw-normal" type="button">Mark all as read</button>

                  </div>

                </div>

                <div class="card-body p-0">

                  <div class="scrollbar-overlay" style="height: 27rem;">

                    <div class="border-300">

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jessie Samson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2">10m</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:41 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3">

                              <div class="avatar-name rounded-circle"><span>J</span></div>

                            </div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jane Foster</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>📅</span>Created an event.<span class="ms-2 text-400 fw-bold fs--2">20m</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:20 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Jessie Samson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2">1h</span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:30 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="border-300">

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Kiera Anderson</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:11 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Herman Carter</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👤</span>Tagged you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:58 PM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                      <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read ">

                        <div class="d-flex align-items-center justify-content-between position-relative">

                          <div class="d-flex">

                            <div class="avatar avatar-m status-online me-3"></div>

                            <div class="flex-1 me-sm-3">

                              <h4 class="fs--1 text-black">Benjamin Button</h4>

                              <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                              <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:18 AM </span>August 7,2021</p>

                            </div>

                          </div>

                          <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                            <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

                <div class="card-footer p-0 border-top border-0">

                  <div class="my-2 text-center fw-bold fs--2 text-600"><a class="fw-bolder" href="pages/notifications.html">Notification history</a></div>

                </div>

              </div>

            </div>

          </li>

          <li class="nav-item dropdown">

            <a class="nav-link" id="navbarDropdownNindeDots" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false"><svg width="10" height="10" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">

                <circle cx="2" cy="2" r="2" fill="currentColor"></circle>

                <circle cx="2" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="2" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="8" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="14" r="2" fill="currentColor"></circle>

                <circle cx="8" cy="2" r="2" fill="currentColor"></circle>

                <circle cx="14" cy="2" r="2" fill="currentColor"></circle>

              </svg></a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-nide-dots shadow border border-300" aria-labelledby="navbarDropdownNindeDots">

              <div class="card bg-white position-relative border-0">

                <div class="card-body pt-3 px-3 pb-0 overflow-auto scrollbar" style="height: 20rem;">



                </div>

              </div>

            </div>

          </li>

          <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0 white-space-nowrap" id="navbarDropdownUser" href="#!" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false">Olivia <span class="fa-solid fa-chevron-down fs--2"></span></a>

            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border border-300" aria-labelledby="navbarDropdownUser">

              <div class="card position-relative border-0">

                <div class="card-body p-0">

                  <div class="text-center pt-4 pb-3">

                    <div class="avatar avatar-xl ">

                    </div>

                    <h6 class="mt-2 text-black">Jerry Seinfield</h6>

                  </div>

                  <div class="mb-3 mx-3"><input class="form-control form-control-sm" id="statusUpdateInput" type="text" placeholder="Update your status" /></div>

                </div>

                <div class="overflow-auto scrollbar" style="height: 10rem;">

                  <ul class="nav d-flex flex-column mb-2 pb-1">

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user"></span><span>Profile</span></a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"><span class="me-2 text-900" data-feather="pie-chart"></span>Dashboard</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="lock"></span>Posts &amp; Activity</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="settings"></span>Settings &amp; Privacy </a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="help-circle"></span>Help Center</a></li>

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="globe"></span>Language</a></li>

                  </ul>

                </div>

                <div class="card-footer p-0 border-top">

                  <ul class="nav d-flex flex-column my-3">

                    <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user-plus"></span>Add another account</a></li>

                  </ul>

                  <hr />

                  <div class="px-3"> <a class="btn btn-phoenix-secondary d-flex flex-center w-100" href="#!"> <span class="me-2" data-feather="log-out"> </span>Sign out</a></div>

                  <div class="my-2 text-center fw-bold fs--2 text-600"><a class="text-600 me-1" href="#!">Privacy policy</a>&bull;<a class="text-600 mx-1" href="#!">Terms</a>&bull;<a class="text-600 ms-1" href="#!">Cookies</a></div>

                </div>

              </div>

            </div>

          </li>

        </ul>

      </nav>

      <nav class="navbar navbar-top fixed-top navbar-expand-lg" id="dualNav" style="display:none;">

        <div class="w-100">

          <div class="d-flex flex-between-center dual-nav-first-layer">

            <div class="navbar-logo">

              <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTopCollapse" aria-controls="navbarTopCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>

              <a class="navbar-brand me-1 me-sm-3" href="index.html">

                <div class="d-flex align-items-center">

                  <div class="d-flex align-items-center">

                    <p class="logo-text ms-2 d-none d-sm-block">phoenix</p>

                  </div>

                </div>

              </a>

            </div>

            <div class="search-box navbar-top-search-box d-none d-lg-block" data-list='{"valueNames":["title"]}' style="width:25rem;">

              <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input class="form-control search-input fuzzy-search rounded-pill form-control-sm" type="search" placeholder="Search..." aria-label="Search" />

                <span class="fas fa-search search-box-icon"></span>

              </form>

              <div class="btn-close position-absolute end-0 top-50 translate-middle cursor-pointer shadow-none" data-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button></div>

              <div class="dropdown-menu border border-300 font-base start-0 py-0 overflow-hidden w-100">

                <div class="scrollbar-overlay" style="max-height: 30rem;">

                  <div class="list pb-3">

                    <h6 class="dropdown-header text-1000 fs--2 py-2">24 <span class="text-500">results</span></h6>

                    <hr class="text-200 my-0" />

                    <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Recently Searched </h6>

                    <div class="py-2"><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                        <div class="d-flex align-items-center">

                          <div class="fw-normal text-1000 title"><span class="fa-solid fa-clock-rotate-left" data-fa-transform="shrink-2"></span> Store Macbook</div>

                        </div>

                      </a>

                      <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                        <div class="d-flex align-items-center">

                          <div class="fw-normal text-1000 title"> <span class="fa-solid fa-clock-rotate-left" data-fa-transform="shrink-2"></span> MacBook Air - 13″</div>

                        </div>

                      </a>

                    </div>

                    <hr class="text-200 my-0" />

                    <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Products</h6>

                    <div class="py-2"><a class="dropdown-item py-2 d-flex align-items-center" href="apps/e-commerce/landing/product-details.html">

                        <div class="file-thumbnail me-2"></div>

                        <div class="flex-1">

                          <h6 class="mb-0 text-1000 title">MacBook Air - 13″</h6>

                          <p class="fs--2 mb-0 d-flex text-700"><span class="fw-medium text-600">8GB Memory - 1.6GHz - 128GB Storage</span></p>

                        </div>

                      </a>

                      <a class="dropdown-item py-2 d-flex align-items-center" href="apps/e-commerce/landing/product-details.html">

                        <div class="file-thumbnail me-2"></div>

                        <div class="flex-1">

                          <h6 class="mb-0 text-1000 title">MacBook Pro - 13″</h6>

                          <p class="fs--2 mb-0 d-flex text-700"><span class="fw-medium text-600 ms-2">30 Sep at 12:30 PM</span></p>

                        </div>

                      </a>

                    </div>

                    <hr class="text-200 my-0" />

                    <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Quick Links</h6>

                    <div class="py-2"><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                        <div class="d-flex align-items-center">

                          <div class="fw-normal text-1000 title"><span class="fa-solid fa-link text-900" data-fa-transform="shrink-2"></span> Support MacBook House</div>

                        </div>

                      </a>

                      <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                        <div class="d-flex align-items-center">

                          <div class="fw-normal text-1000 title"> <span class="fa-solid fa-link text-900" data-fa-transform="shrink-2"></span> Store MacBook″</div>

                        </div>

                      </a>

                    </div>

                    <hr class="text-200 my-0" />

                    <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Files</h6>

                    <div class="py-2"><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                        <div class="d-flex align-items-center">

                          <div class="fw-normal text-1000 title"><span class="fa-solid fa-file-zipper text-900" data-fa-transform="shrink-2"></span> Library MacBook folder.rar</div>

                        </div>

                      </a>

                      <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                        <div class="d-flex align-items-center">

                          <div class="fw-normal text-1000 title"> <span class="fa-solid fa-file-lines text-900" data-fa-transform="shrink-2"></span> Feature MacBook extensions.txt</div>

                        </div>

                      </a>

                      <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                        <div class="d-flex align-items-center">

                          <div class="fw-normal text-1000 title"> <span class="fa-solid fa-image text-900" data-fa-transform="shrink-2"></span> MacBook Pro_13.jpg</div>

                        </div>

                      </a>

                    </div>

                    <hr class="text-200 my-0" />

                    <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Members</h6>

                    <div class="py-2"><a class="dropdown-item py-2 d-flex align-items-center" href="pages/members.html">

                        <div class="avatar avatar-l status-online  me-2 text-900">



                        </div>

                        <div class="flex-1">

                          <h6 class="mb-0 text-1000 title">Carry Anna</h6>

                          <p class="fs--2 mb-0 d-flex text-700">anna@technext.it</p>

                        </div>

                      </a>

                      <a class="dropdown-item py-2 d-flex align-items-center" href="pages/members.html">

                        <div class="avatar avatar-l  me-2 text-900">

                        </div>

                        <div class="flex-1">

                          <h6 class="mb-0 text-1000 title">John Smith</h6>

                          <p class="fs--2 mb-0 d-flex text-700">smith@technext.it</p>

                        </div>

                      </a>

                    </div>

                    <hr class="text-200 my-0" />

                    <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Related Searches</h6>

                    <div class="py-2"><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                        <div class="d-flex align-items-center">

                          <div class="fw-normal text-1000 title"><span class="fa-brands fa-firefox-browser text-900" data-fa-transform="shrink-2"></span> Search in the Web MacBook</div>

                        </div>

                      </a>

                      <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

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

            <ul class="navbar-nav navbar-nav-icons flex-row">

              <li class="nav-item">

                <div class="theme-control-toggle fa-icon-wait px-2"><input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggle" /><label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="moon"></span></label><label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon" data-feather="sun"></span></label></div>

              </li>

              <li class="nav-item dropdown">

                <a class="nav-link" href="#" style="min-width: 2.5rem" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-auto-close="outside"><span data-feather="bell" style="height:20px;width:20px;"></span></a>

                <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border border-300 navbar-dropdown-caret" id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication">

                  <div class="card position-relative border-0">

                    <div class="card-header p-2">

                      <div class="d-flex justify-content-between">

                        <h5 class="text-black mb-0">Notificatons</h5><button class="btn btn-link p-0 fs--1 fw-normal" type="button">Mark all as read</button>

                      </div>

                    </div>

                    <div class="card-body p-0">

                      <div class="scrollbar-overlay" style="height: 27rem;">

                        <div class="border-300">

                          <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read border-bottom">

                            <div class="d-flex align-items-center justify-content-between position-relative">

                              <div class="d-flex">

                                <div class="avatar avatar-m status-online me-3"></div>

                                <div class="flex-1 me-sm-3">

                                  <h4 class="fs--1 text-black">Jessie Samson</h4>

                                  <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2">10m</span></p>

                                  <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:41 AM </span>August 7,2021</p>

                                </div>

                              </div>

                              <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                                <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                              </div>

                            </div>

                          </div>

                          <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                            <div class="d-flex align-items-center justify-content-between position-relative">

                              <div class="d-flex">

                                <div class="avatar avatar-m status-online me-3">

                                  <div class="avatar-name rounded-circle"><span>J</span></div>

                                </div>

                                <div class="flex-1 me-sm-3">

                                  <h4 class="fs--1 text-black">Jane Foster</h4>

                                  <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>📅</span>Created an event.<span class="ms-2 text-400 fw-bold fs--2">20m</span></p>

                                  <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:20 AM </span>August 7,2021</p>

                                </div>

                              </div>

                              <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                                <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                              </div>

                            </div>

                          </div>

                          <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                            <div class="d-flex align-items-center justify-content-between position-relative">

                              <div class="d-flex">

                                <div class="avatar avatar-m status-online me-3"></div>

                                <div class="flex-1 me-sm-3">

                                  <h4 class="fs--1 text-black">Jessie Samson</h4>

                                  <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2">1h</span></p>

                                  <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:30 AM </span>August 7,2021</p>

                                </div>

                              </div>

                              <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                                <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                              </div>

                            </div>

                          </div>

                        </div>

                        <div class="border-300">

                          <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                            <div class="d-flex align-items-center justify-content-between position-relative">

                              <div class="d-flex">

                                <div class="avatar avatar-m status-online me-3"></div>

                                <div class="flex-1 me-sm-3">

                                  <h4 class="fs--1 text-black">Kiera Anderson</h4>

                                  <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>💬</span>Mentioned you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                                  <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">9:11 AM </span>August 7,2021</p>

                                </div>

                              </div>

                              <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                                <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                              </div>

                            </div>

                          </div>

                          <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative unread border-bottom">

                            <div class="d-flex align-items-center justify-content-between position-relative">

                              <div class="d-flex">

                                <div class="avatar avatar-m status-online me-3"></div>

                                <div class="flex-1 me-sm-3">

                                  <h4 class="fs--1 text-black">Herman Carter</h4>

                                  <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👤</span>Tagged you in a comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                                  <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:58 PM </span>August 7,2021</p>

                                </div>

                              </div>

                              <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                                <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                              </div>

                            </div>

                          </div>

                          <div class="px-2 px-sm-3 py-3 border-300 notification-card position-relative read ">

                            <div class="d-flex align-items-center justify-content-between position-relative">

                              <div class="d-flex">

                                <div class="avatar avatar-m status-online me-3"></div>

                                <div class="flex-1 me-sm-3">

                                  <h4 class="fs--1 text-black">Benjamin Button</h4>

                                  <p class="fs--1 text-1000 mb-2 mb-sm-3 fw-normal"><span class='me-1 fs--2'>👍</span>Liked your comment.<span class="ms-2 text-400 fw-bold fs--2"></span></p>

                                  <p class="text-800 fs--1 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold">10:18 AM </span>August 7,2021</p>

                                </div>

                              </div>

                              <div class="font-sans-serif d-none d-sm-block"><button class="btn fs--2 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent"><span class="fas fa-ellipsis-h fs--2 text-900"></span></button>

                                <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item" href="#!">Mark as unread</a></div>

                              </div>

                            </div>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="card-footer p-0 border-top border-0">

                      <div class="my-2 text-center fw-bold fs--2 text-600"><a class="fw-bolder" href="pages/notifications.html">Notification history</a></div>

                    </div>

                  </div>

                </div>

              </li>

              <li class="nav-item dropdown">

                <a class="nav-link" id="navbarDropdownNindeDots" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false"><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">

                    <circle cx="2" cy="2" r="2" fill="currentColor"></circle>

                    <circle cx="2" cy="8" r="2" fill="currentColor"></circle>

                    <circle cx="2" cy="14" r="2" fill="currentColor"></circle>

                    <circle cx="8" cy="8" r="2" fill="currentColor"></circle>

                    <circle cx="8" cy="14" r="2" fill="currentColor"></circle>

                    <circle cx="14" cy="8" r="2" fill="currentColor"></circle>

                    <circle cx="14" cy="14" r="2" fill="currentColor"></circle>

                    <circle cx="8" cy="2" r="2" fill="currentColor"></circle>

                    <circle cx="14" cy="2" r="2" fill="currentColor"></circle>

                  </svg></a>

                <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-nide-dots shadow border border-300" aria-labelledby="navbarDropdownNindeDots">

                  <div class="card bg-white position-relative border-0">

                    <div class="card-body pt-3 px-3 pb-0 overflow-auto scrollbar" style="height: 20rem;">



                    </div>

                  </div>

                </div>

              </li>

              <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0" id="navbarDropdownUser" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">

                  <div class="avatar avatar-l ">



                  </div>

                </a>

                <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border border-300" aria-labelledby="navbarDropdownUser">

                  <div class="card position-relative border-0">

                    <div class="card-body p-0">

                      <div class="text-center pt-4 pb-3">

                        <div class="avatar avatar-xl ">

                        </div>

                        <h6 class="mt-2 text-black">Jerry Seinfield</h6>

                      </div>

                      <div class="mb-3 mx-3"><input class="form-control form-control-sm" id="statusUpdateInput" type="text" placeholder="Update your status" /></div>

                    </div>

                    <div class="overflow-auto scrollbar" style="height: 10rem;">

                      <ul class="nav d-flex flex-column mb-2 pb-1">

                        <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user"></span><span>Profile</span></a></li>

                        <li class="nav-item"><a class="nav-link px-3" href="#!"><span class="me-2 text-900" data-feather="pie-chart"></span>Dashboard</a></li>

                        <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="lock"></span>Posts &amp; Activity</a></li>

                        <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="settings"></span>Settings &amp; Privacy </a></li>

                        <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="help-circle"></span>Help Center</a></li>

                        <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="globe"></span>Language</a></li>

                      </ul>

                    </div>

                    <div class="card-footer p-0 border-top">

                      <ul class="nav d-flex flex-column my-3">

                        <li class="nav-item"><a class="nav-link px-3" href="#!"> <span class="me-2 text-900" data-feather="user-plus"></span>Add another account</a></li>

                      </ul>

                      <hr />

                      <div class="px-3"> <a class="btn btn-phoenix-secondary d-flex flex-center w-100" href="#!"> <span class="me-2" data-feather="log-out"> </span>Sign out</a></div>

                      <div class="my-2 text-center fw-bold fs--2 text-600"><a class="text-600 me-1" href="#!">Privacy policy</a>&bull;<a class="text-600 mx-1" href="#!">Terms</a>&bull;<a class="text-600 ms-1" href="#!">Cookies</a></div>

                    </div>

                  </div>

                </div>

              </li>

            </ul>

          </div>

          <div class="collapse navbar-collapse navbar-top-collapse justify-content-center" id="navbarTopCollapse">

            <ul class="navbar-nav navbar-nav-top" data-dropdown-on-hover="data-dropdown-on-hover">

              <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-chart-pie"></span>Home</a>

                <ul class="dropdown-menu navbar-dropdown-caret">

                  <li><a class="dropdown-item" href="index.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</div>

                    </a></li>

                  <li><a class="dropdown-item" href="dashboard/project-management.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clipboard"></span>Project management</div>

                    </a></li>

                  <li><a class="dropdown-item" href="dashboard/crm.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="phone"></span>CRM</div>

                    </a></li>

                  <li><a class="dropdown-item" href="apps/social/feed.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="share-2"></span>Social feed</div>

                    </a></li>

                </ul>

              </li>

              <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-cube"></span>Apps</a>

                <ul class="dropdown-menu navbar-dropdown-caret">

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="e-commerce" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="shopping-cart"></span>E commerce</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="admin" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                          <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Admin</span></div>

                        </a>

                        <ul class="dropdown-menu">

                          <li><a class="dropdown-item" href="apps/e-commerce/admin/add-product.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add product</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/admin/products.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/admin/customers.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customers</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/admin/customer-details.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Customer details</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/admin/orders.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Orders</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/admin/order-details.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order details</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/admin/refund.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Refund</div>

                            </a></li>

                        </ul>

                      </li>

                      <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="customer" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                          <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Customer</span></div>

                        </a>

                        <ul class="dropdown-menu">

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/homepage.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Homepage</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Product details</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/products-filter.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Products filter</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/cart.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Cart</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/checkout.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Checkout</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/shipping-info.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Shipping info</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/profile.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/favourite-stores.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Favourite stores</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/wishlist.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Wishlist</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/order-tracking.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Order tracking</div>

                            </a></li>

                          <li><a class="dropdown-item" href="apps/e-commerce/landing/invoice.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Invoice</div>

                            </a></li>

                        </ul>

                      </li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="CRM" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="phone"></span>CRM</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="apps/crm/analytics.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Analytics</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/crm/deals.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deals</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/crm/deal-details.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Deal details</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/crm/leads.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Leads</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/crm/lead-details.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lead details</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/crm/reports.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/crm/reports-details.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reports details</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/crm/add-contact.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Add contact</div>

                        </a></li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="project-management" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="clipboard"></span>Project management</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="apps/project-management/create-new.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create new</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/project-management/project-list-view.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project list view</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/project-management/project-card-view.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project card view</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/project-management/project-board-view.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project board view</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/project-management/todo-list.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Todo list</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/project-management/project-details.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Project details</div>

                        </a></li>

                    </ul>

                  </li>

                  <li><a class="dropdown-item" href="apps/chat.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="message-square"></span>Chat</div>

                    </a></li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="email" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="mail"></span>Email</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="apps/email/inbox.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Inbox</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/email/email-detail.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Email detail</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/email/compose.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Compose</div>

                        </a></li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="events" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="bookmark"></span>Events</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="apps/events/create-an-event.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create an event</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/events/event-detail.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Event detail</div>

                        </a></li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="kanban" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="trello"></span>Kanban</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="apps/kanban/kanban.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Kanban</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/kanban/boards.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Boards</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/kanban/create-kanban-board.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Create board</div>

                        </a></li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="social" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="share-2"></span>Social</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="apps/social/profile.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Profile</div>

                        </a></li>

                      <li><a class="dropdown-item" href="apps/social/settings.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Settings</div>

                        </a></li>

                    </ul>

                  </li>

                  <li><a class="dropdown-item" href="apps/calendar.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="calendar"></span>Calendar</div>

                    </a></li>

                </ul>

              </li>

              <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-files-landscapes-alt"></span>Pages</a>

                <ul class="dropdown-menu navbar-dropdown-caret">

                  <li><a class="dropdown-item" href="pages/starter.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="compass"></span>Starter</div>

                    </a></li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="faq" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="help-circle"></span>Faq</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="pages/faq/faq-accordion.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq accordion</div>

                        </a></li>

                      <li><a class="dropdown-item" href="pages/faq/faq-tab.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Faq tab</div>

                        </a></li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="landing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="globe"></span>Landing</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="pages/landing/default.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Default</div>

                        </a></li>

                      <li><a class="dropdown-item" href="pages/landing/alternate.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Alternate</div>

                        </a></li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="pricing" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="tag"></span>Pricing</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="pages/pricing/pricing-column.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing column</div>

                        </a></li>

                      <li><a class="dropdown-item" href="pages/pricing/pricing-grid.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Pricing grid</div>

                        </a></li>

                    </ul>

                  </li>

                  <li><a class="dropdown-item" href="pages/notifications.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="bell"></span>Notifications</div>

                    </a></li>

                  <li><a class="dropdown-item" href="pages/members.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="users"></span>Members</div>

                    </a></li>

                  <li><a class="dropdown-item" href="pages/timeline.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="clock"></span>Timeline</div>

                    </a></li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="errors" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="alert-triangle"></span>Errors</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="pages/errors/404.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>404</div>

                        </a></li>

                      <li><a class="dropdown-item" href="pages/errors/403.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>403</div>

                        </a></li>

                      <li><a class="dropdown-item" href="pages/errors/500.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>500</div>

                        </a></li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="authentication" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="lock"></span>Authentication</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="simple" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                          <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Simple</span></div>

                        </a>

                        <ul class="dropdown-menu">

                          <li><a class="dropdown-item" href="pages/authentication/simple/sign-in.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/simple/sign-up.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/simple/sign-out.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/simple/forgot-password.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/simple/reset-password.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/simple/lock-screen.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/simple/2FA.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                            </a></li>

                        </ul>

                      </li>

                      <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="split" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                          <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Split</span></div>

                        </a>

                        <ul class="dropdown-menu">

                          <li><a class="dropdown-item" href="pages/authentication/split/sign-in.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/split/sign-up.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/split/sign-out.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/split/forgot-password.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/split/reset-password.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/split/lock-screen.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/split/2FA.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                            </a></li>

                        </ul>

                      </li>

                      <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="Card" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                          <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil"></span>Card</span></div>

                        </a>

                        <ul class="dropdown-menu">

                          <li><a class="dropdown-item" href="pages/authentication/card/sign-in.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign in</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/card/sign-up.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign up</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/card/sign-out.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sign out</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/card/forgot-password.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Forgot password</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/card/reset-password.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Reset password</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/card/lock-screen.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Lock screen</div>

                            </a></li>

                          <li><a class="dropdown-item" href="pages/authentication/card/2FA.html">

                              <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>2FA</div>

                            </a></li>

                        </ul>

                      </li>

                    </ul>

                  </li>

                  <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="layouts" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="layout"></span>Layouts</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="demo/vertical-sidenav.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical sidenav</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/dark-mode.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/sidenav-collapse.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Sidenav collapse</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/darknav.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Darknav</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/topnav-slim.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Topnav slim</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/navbar-top-slim.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top slim</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/navbar-top.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Navbar top</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/horizontal-slim.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal slim</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/combo-nav.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/combo-nav-slim.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo nav slim</div>

                        </a></li>

                      <li><a class="dropdown-item" href="demo/dual-nav.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                        </a></li>

                    </ul>

                  </li>

                </ul>

              </li>

              <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-puzzle-piece"></span>Modules</a>

                <ul class="dropdown-menu navbar-dropdown-caret dropdown-menu-card py-0">

                  <div class="border-0 scrollbar" style="max-height: 60vh;">

                    <div class="px-3 pt-4 pb-3 img-dropdown">

                      <div class="row gx-4 gy-5">

                        <div class="col-12 col-sm-6 col-md-4">

                          <div class="dropdown-item-group"><span class="me-2" data-feather="file-text" style="stroke-width:2;"></span>

                            <h6 class="dropdown-item-title">Forms</h6>

                          </div><a class="dropdown-link" href="modules/forms/basic/form-control.html">Form control</a><a class="dropdown-link" href="modules/forms/basic/input-group.html">Input group</a><a class="dropdown-link" href="modules/forms/basic/select.html">Select</a><a class="dropdown-link" href="modules/forms/basic/checks.html">Checks</a><a class="dropdown-link" href="modules/forms/basic/range.html">Range</a><a class="dropdown-link" href="modules/forms/basic/floating-labels.html">Floating labels</a><a class="dropdown-link" href="modules/forms/basic/layout.html">Layout</a><a class="dropdown-link" href="modules/forms/advance/advance-select.html">Advance select</a><a class="dropdown-link" href="modules/forms/advance/date-picker.html">Date picker</a><a class="dropdown-link" href="modules/forms/advance/editor.html">Editor</a><a class="dropdown-link" href="modules/forms/advance/file-uploader.html">File uploader</a><a class="dropdown-link" href="modules/forms/advance/rating.html">Rating</a><a class="dropdown-link" href="modules/forms/advance/emoji-button.html">Emoji button</a><a class="dropdown-link" href="modules/forms/validation.html">Validation</a><a class="dropdown-link" href="modules/forms/wizard.html">Wizard</a>

                          <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="grid" style="stroke-width:2;"></span>

                            <h6 class="dropdown-item-title">Icons</h6>

                          </div><a class="dropdown-link" href="modules/icons/feather.html">Feather</a><a class="dropdown-link" href="modules/icons/font-awesome.html">Font awesome</a><a class="dropdown-link" href="modules/icons/unicons.html">Unicons</a>

                          <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="bar-chart-2" style="stroke-width:2;"></span>

                            <h6 class="dropdown-item-title">ECharts</h6>

                          </div><a class="dropdown-link" href="modules/echarts/line-charts.html">Line charts</a><a class="dropdown-link" href="modules/echarts/bar-charts.html">Bar charts</a><a class="dropdown-link" href="modules/echarts/candlestick-charts.html">Candlestick charts</a><a class="dropdown-link" href="modules/echarts/geo-map.html">Geo map</a><a class="dropdown-link" href="modules/echarts/scatter-charts.html">Scatter charts</a><a class="dropdown-link" href="modules/echarts/pie-charts.html">Pie charts</a><a class="dropdown-link" href="modules/echarts/gauge-chart.html">Gauge chart</a><a class="dropdown-link" href="modules/echarts/radar-charts.html">Radar charts</a><a class="dropdown-link" href="modules/echarts/heatmap-charts.html">Heatmap charts</a><a class="dropdown-link" href="modules/echarts/how-to-use.html">How to use</a>

                        </div>

                        <div class="col-12 col-sm-6 col-md-4">

                          <div class="dropdown-item-group"><span class="me-2" data-feather="package" style="stroke-width:2;"></span>

                            <h6 class="dropdown-item-title">Components</h6>

                          </div><a class="dropdown-link" href="modules/components/accordion.html">Accordion</a><a class="dropdown-link" href="modules/components/avatar.html">Avatar</a><a class="dropdown-link" href="modules/components/alerts.html">Alerts</a><a class="dropdown-link" href="modules/components/badge.html">Badge</a><a class="dropdown-link" href="modules/components/breadcrumb.html">Breadcrumb</a><a class="dropdown-link" href="modules/components/button.html">Buttons</a><a class="dropdown-link" href="modules/components/calendar.html">Calendar</a><a class="dropdown-link" href="modules/components/card.html">Card</a><a class="dropdown-link" href="modules/components/carousel/bootstrap.html">Bootstrap</a><a class="dropdown-link" href="modules/components/carousel/swiper.html">Swiper</a><a class="dropdown-link" href="modules/components/collapse.html">Collapse</a><a class="dropdown-link" href="modules/components/dropdown.html">Dropdown</a><a class="dropdown-link" href="modules/components/list-group.html">List group</a><a class="dropdown-link" href="modules/components/modal.html">Modals</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navs.html">Navs</a><a class="dropdown-link" href="modules/components/navs-and-tabs/navbar.html">Navbar</a><a class="dropdown-link" href="modules/components/navs-and-tabs/tabs.html">Tabs</a><a class="dropdown-link" href="modules/components/offcanvas.html">Offcanvas</a><a class="dropdown-link" href="modules/components/progress-bar.html">Progress bar</a><a class="dropdown-link" href="modules/components/placeholder.html">Placeholder</a><a class="dropdown-link" href="modules/components/pagination.html">Pagination</a><a class="dropdown-link" href="modules/components/popovers.html">Popovers</a><a class="dropdown-link" href="modules/components/scrollspy.html">Scrollspy</a><a class="dropdown-link" href="modules/components/sortable.html">Sortable</a><a class="dropdown-link" href="modules/components/spinners.html">Spinners</a><a class="dropdown-link" href="modules/components/toast.html">Toast</a><a class="dropdown-link" href="modules/components/tooltips.html">Tooltips</a><a class="dropdown-link" href="modules/components/chat-widget.html">Chat widget</a>

                        </div>

                        <div class="col-12 col-sm-6 col-md-4">

                          <div class="dropdown-item-group"><span class="me-2" data-feather="columns" style="stroke-width:2;"></span>

                            <h6 class="dropdown-item-title">Tables</h6>

                          </div><a class="dropdown-link" href="modules/tables/basic-tables.html">Basic tables</a><a class="dropdown-link" href="modules/tables/advance-tables.html">Advance tables</a><a class="dropdown-link" href="modules/tables/bulk-select.html">Bulk Select</a>

                          <div class="dropdown-item-group mt-5"><span class="me-2" data-feather="tool" style="stroke-width:2;"></span>

                            <h6 class="dropdown-item-title">Utilities</h6>

                          </div><a class="dropdown-link" href="modules/utilities/background.html">Background</a><a class="dropdown-link" href="modules/utilities/borders.html">Borders</a><a class="dropdown-link" href="modules/utilities/colors.html">Colors</a><a class="dropdown-link" href="modules/utilities/display.html">Display</a><a class="dropdown-link" href="modules/utilities/flex.html">Flex</a><a class="dropdown-link" href="modules/utilities/stacks.html">Stacks</a><a class="dropdown-link" href="modules/utilities/float.html">Float</a><a class="dropdown-link" href="modules/utilities/grid.html">Grid</a><a class="dropdown-link" href="modules/utilities/interactions.html">Interactions</a><a class="dropdown-link" href="modules/utilities/opacity.html">Opacity</a><a class="dropdown-link" href="modules/utilities/overflow.html">Overflow</a><a class="dropdown-link" href="modules/utilities/position.html">Position</a><a class="dropdown-link" href="modules/utilities/shadows.html">Shadows</a><a class="dropdown-link" href="modules/utilities/sizing.html">Sizing</a><a class="dropdown-link" href="modules/utilities/spacing.html">Spacing</a><a class="dropdown-link" href="modules/utilities/typography.html">Typography</a><a class="dropdown-link" href="modules/utilities/vertical-align.html">Vertical align</a><a class="dropdown-link" href="modules/utilities/visibility.html">Visibility</a>

                        </div>

                      </div>

                    </div>

                  </div>

                </ul>

              </li>

              <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><span class="uil fs-0 me-2 uil-document-layout-right"></span>Documentation</a>

                <ul class="dropdown-menu navbar-dropdown-caret">

                  <li><a class="dropdown-item" href="documentation/getting-started.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="life-buoy"></span>Getting started</div>

                    </a></li>

                  <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="customization" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="settings"></span>Customization</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="documentation/customization/configuration.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Configuration</div>

                        </a></li>

                      <li><a class="dropdown-item" href="documentation/customization/styling.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Styling</div>

                        </a></li>

                      <li><a class="dropdown-item" href="documentation/customization/dark-mode.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dark mode</div>

                        </a></li>

                      <li><a class="dropdown-item" href="documentation/customization/plugin.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Plugin</div>

                        </a></li>

                    </ul>

                  </li>

                  <li class="dropdown dropdown-inside"><a class="dropdown-item dropdown-toggle" id="layouts-doc" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">

                      <div class="dropdown-item-wrapper"><span class="uil fs-0 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span class="me-2 uil" data-feather="table"></span>Layouts doc</span></div>

                    </a>

                    <ul class="dropdown-menu">

                      <li><a class="dropdown-item" href="documentation/layouts/vertical-navbar.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Vertical navbar</div>

                        </a></li>

                      <li><a class="dropdown-item" href="documentation/layouts/horizontal-navbar.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Horizontal navbar</div>

                        </a></li>

                      <li><a class="dropdown-item" href="documentation/layouts/combo-navbar.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Combo navbar</div>

                        </a></li>

                      <li><a class="dropdown-item" href="documentation/layouts/dual-nav.html">

                          <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Dual nav</div>

                        </a></li>

                    </ul>

                  </li>

                  <li><a class="dropdown-item" href="documentation/gulp.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 fa-brands fa-gulp ms-1 me-1 fa-lg"></span>Gulp</div>

                    </a></li>

                  <li><a class="dropdown-item" href="documentation/design-file.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="figma"></span>Design file</div>

                    </a></li>

                  <li><a class="dropdown-item active" href="changelog.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="git-merge"></span>Changelog</div>

                    </a></li>

                  <li><a class="dropdown-item" href="showcase.html">

                      <div class="dropdown-item-wrapper"><span class="me-2 uil" data-feather="monitor"></span>Showcase</div>

                    </a></li>

                </ul>

              </li>

            </ul>

          </div>

        </div>

      </nav>

      <div class="modal fade" id="searchBoxModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="true" data-phoenix-modal="data-phoenix-modal" style="--phoenix-backdrop-opacity: 1;">

        <div class="modal-dialog">

          <div class="modal-content mt-15 rounded-pill">

            <div class="modal-body p-0">

              <div class="search-box navbar-top-search-box" data-list='{"valueNames":["title"]}' style="width: auto;">

                <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input class="form-control search-input fuzzy-search rounded-pill form-control-lg" type="search" placeholder="Search..." aria-label="Search" />

                  <span class="fas fa-search search-box-icon"></span>

                </form>

                <div class="btn-close position-absolute end-0 top-50 translate-middle cursor-pointer shadow-none" data-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button></div>

                <div class="dropdown-menu border border-300 font-base start-0 py-0 overflow-hidden w-100">

                  <div class="scrollbar-overlay" style="max-height: 30rem;">

                    <div class="list pb-3">

                      <h6 class="dropdown-header text-1000 fs--2 py-2">24 <span class="text-500">results</span></h6>

                      <hr class="text-200 my-0" />

                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Recently Searched </h6>

                      <div class="py-2"><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                          <div class="d-flex align-items-center">

                            <div class="fw-normal text-1000 title"><span class="fa-solid fa-clock-rotate-left" data-fa-transform="shrink-2"></span> Store Macbook</div>

                          </div>

                        </a>

                        <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                          <div class="d-flex align-items-center">

                            <div class="fw-normal text-1000 title"> <span class="fa-solid fa-clock-rotate-left" data-fa-transform="shrink-2"></span> MacBook Air - 13″</div>

                          </div>

                        </a>

                      </div>

                      <hr class="text-200 my-0" />

                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Products</h6>

                      <div class="py-2"><a class="dropdown-item py-2 d-flex align-items-center" href="apps/e-commerce/landing/product-details.html">

                          <div class="file-thumbnail me-2"></div>

                          <div class="flex-1">

                            <h6 class="mb-0 text-1000 title">MacBook Air - 13″</h6>

                            <p class="fs--2 mb-0 d-flex text-700"><span class="fw-medium text-600">8GB Memory - 1.6GHz - 128GB Storage</span></p>

                          </div>

                        </a>

                        <a class="dropdown-item py-2 d-flex align-items-center" href="apps/e-commerce/landing/product-details.html">

                          <div class="file-thumbnail me-2"></div>

                          <div class="flex-1">

                            <h6 class="mb-0 text-1000 title">MacBook Pro - 13″</h6>

                            <p class="fs--2 mb-0 d-flex text-700"><span class="fw-medium text-600 ms-2">30 Sep at 12:30 PM</span></p>

                          </div>

                        </a>

                      </div>

                      <hr class="text-200 my-0" />

                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Quick Links</h6>

                      <div class="py-2"><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                          <div class="d-flex align-items-center">

                            <div class="fw-normal text-1000 title"><span class="fa-solid fa-link text-900" data-fa-transform="shrink-2"></span> Support MacBook House</div>

                          </div>

                        </a>

                        <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                          <div class="d-flex align-items-center">

                            <div class="fw-normal text-1000 title"> <span class="fa-solid fa-link text-900" data-fa-transform="shrink-2"></span> Store MacBook″</div>

                          </div>

                        </a>

                      </div>

                      <hr class="text-200 my-0" />

                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Files</h6>

                      <div class="py-2"><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                          <div class="d-flex align-items-center">

                            <div class="fw-normal text-1000 title"><span class="fa-solid fa-file-zipper text-900" data-fa-transform="shrink-2"></span> Library MacBook folder.rar</div>

                          </div>

                        </a>

                        <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                          <div class="d-flex align-items-center">

                            <div class="fw-normal text-1000 title"> <span class="fa-solid fa-file-lines text-900" data-fa-transform="shrink-2"></span> Feature MacBook extensions.txt</div>

                          </div>

                        </a>

                        <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                          <div class="d-flex align-items-center">

                            <div class="fw-normal text-1000 title"> <span class="fa-solid fa-image text-900" data-fa-transform="shrink-2"></span> MacBook Pro_13.jpg</div>

                          </div>

                        </a>

                      </div>

                      <hr class="text-200 my-0" />

                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Members</h6>

                      <div class="py-2"><a class="dropdown-item py-2 d-flex align-items-center" href="pages/members.html">

                          <div class="avatar avatar-l status-online  me-2 text-900">

                          </div>

                          <div class="flex-1">

                            <h6 class="mb-0 text-1000 title">Carry Anna</h6>

                            <p class="fs--2 mb-0 d-flex text-700">anna@technext.it</p>

                          </div>

                        </a>

                        <a class="dropdown-item py-2 d-flex align-items-center" href="pages/members.html">

                          <div class="avatar avatar-l  me-2 text-900">

                          </div>

                          <div class="flex-1">

                            <h6 class="mb-0 text-1000 title">John Smith</h6>

                            <p class="fs--2 mb-0 d-flex text-700">smith@technext.it</p>

                          </div>

                        </a>

                      </div>

                      <hr class="text-200 my-0" />

                      <h6 class="dropdown-header text-1000 fs--1 border-bottom border-200 py-2 lh-sm">Related Searches</h6>

                      <div class="py-2"><a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

                          <div class="d-flex align-items-center">

                            <div class="fw-normal text-1000 title"><span class="fa-brands fa-firefox-browser text-900" data-fa-transform="shrink-2"></span> Search in the Web MacBook</div>

                          </div>

                        </a>

                        <a class="dropdown-item" href="apps/e-commerce/landing/product-details.html">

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

      <script>

        var navbarTopShape = window.config.config.phoenixNavbarTopShape;

        var navbarPosition = window.config.config.phoenixNavbarPosition;

        var body = document.querySelector('body');

        var navbarDefault = document.querySelector('#navbarDefault');

        var navbarTop = document.querySelector('#navbarTop');

        var topNavSlim = document.querySelector('#topNavSlim');

        var navbarTopSlim = document.querySelector('#navbarTopSlim');

        var navbarCombo = document.querySelector('#navbarCombo');

        var navbarComboSlim = document.querySelector('#navbarComboSlim');

        var dualNav = document.querySelector('#dualNav');



        var documentElement = document.documentElement;

        var navbarVertical = document.querySelector('.navbar-vertical');



        if (navbarPosition === 'dual-nav') {

          topNavSlim.remove();

          navbarTop.remove();

          navbarVertical.remove();

          navbarTopSlim.remove();

          navbarCombo.remove();

          navbarComboSlim.remove();

          navbarDefault.remove();

          dualNav.removeAttribute('style');

          documentElement.classList.add('dual-nav');

        } else if (navbarTopShape === 'slim' && navbarPosition === 'vertical') {

          navbarDefault.remove();

          navbarTop.remove();

          navbarTopSlim.remove();

          navbarCombo.remove();

          navbarComboSlim.remove();

          topNavSlim.style.display = 'block';

          navbarVertical.style.display = 'inline-block';

          body.classList.add('nav-slim');

        } else if (navbarTopShape === 'slim' && navbarPosition === 'horizontal') {

          navbarDefault.remove();

          navbarVertical.remove();

          navbarTop.remove();

          topNavSlim.remove();

          navbarCombo.remove();

          navbarComboSlim.remove();

          navbarTopSlim.removeAttribute('style');

          body.classList.add('nav-slim');

        } else if (navbarTopShape === 'slim' && navbarPosition === 'combo') {

          navbarDefault.remove();

          //- navbarVertical.remove();

          navbarTop.remove();

          topNavSlim.remove();

          navbarCombo.remove();

          navbarTopSlim.remove();

          navbarComboSlim.removeAttribute('style');

          navbarVertical.removeAttribute('style');

          body.classList.add('nav-slim');

        } else if (navbarTopShape === 'default' && navbarPosition === 'horizontal') {

          navbarDefault.remove();

          topNavSlim.remove();

          navbarVertical.remove();

          navbarTopSlim.remove();

          navbarCombo.remove();

          navbarComboSlim.remove();

          navbarTop.removeAttribute('style');

          documentElement.classList.add('navbar-horizontal');

        } else if (navbarTopShape === 'default' && navbarPosition === 'combo') {

          topNavSlim.remove();

          navbarTop.remove();

          navbarTopSlim.remove();

          navbarDefault.remove();

          navbarComboSlim.remove();

          navbarCombo.removeAttribute('style');

          navbarVertical.removeAttribute('style');

          documentElement.classList.add('navbar-combo')



        } else {

          topNavSlim.remove();

          navbarTop.remove();

          navbarTopSlim.remove();

          navbarCombo.remove();

          navbarComboSlim.remove();

          navbarDefault.removeAttribute('style');

          navbarVertical.removeAttribute('style');

        }



        var navbarTopStyle = window.config.config.phoenixNavbarTopStyle;

        var navbarTop = document.querySelector('.navbar-top');

        if (navbarTopStyle === 'darker') {

          navbarTop.classList.add('navbar-darker');

        }



        var navbarVerticalStyle = window.config.config.phoenixNavbarVerticalStyle;

        var navbarVertical = document.querySelector('.navbar-vertical');

        if (navbarVerticalStyle === 'darker') {

          navbarVertical.classList.add('navbar-darker');

        }

      </script>

        <div class="content loader-content" id="loadx">

          <div class="loader-3-content">

              <div class="pulse"></div>

              <div class="pulse"></div>

              <div class="pulse"></div>

          </div>

      </div>


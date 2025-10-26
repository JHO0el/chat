<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<!-- <div id="wrapper" class="customer_profile"> -->
   <!-- <div class="content"> -->
   <div class="content " style="margin-right:0px !important;display:none">

      <div class="row <?php if(!isset($client)){echo 'bg-white-card';}  ?>">
         <div class="col-md-12" >
            <?php if(isset($client) && $client->registration_confirmed == 0 && is_admin()){ ?>
               <div class="alert alert-soft-warning">
                  <?php echo _l('customer_requires_registration_confirmation'); ?>
                  <br />
                  <a href="<?php echo admin_url('clients/confirm_registration/'.$client->userid); ?>"><?php echo _l('confirm_registration'); ?></a>
               </div>
            <?php } else if(isset($client) && $client->active == 0 && $client->registration_confirmed == 1){ ?>
            <div class="alert alert-soft-warning">
               <?php echo _l('customer_inactive_message'); ?>
               <br />
               <a href="<?php echo admin_url('clients/mark_as_active/'.$client->userid); ?>"><?php echo _l('mark_as_active'); ?></a>
            </div>
            <?php } ?>
            <?php if(isset($client) && (!has_permission('customers','','view') && is_customer_admin($client->userid))){?>
            <!-- <div class="alert alert-soft-info">
               <?php echo _l('customer_admin_login_as_client_message',get_staff_full_name(get_staff_user_id())); ?>
            </div> -->
            <?php } ?>
         </div>
         <?php if($group == 'profile'){ ?>
            <div class="footer position-fixed" style="z-index:99">
               <div class="row g-0 justify-content-between align-items-center h-100">
                  <div class="col-12 col-sm-auto text-end">
                  <!-- <p class="mb-0 mt-2 mt-sm-0 text-body">Thank you for creating with Phoenix<span class="d-none d-sm-inline-block"></span><span class="d-none d-sm-inline-block mx-1">|</span><br class="d-sm-none">2023 ©<a class="mx-1" href="https://themewagon.com">Themewagon</a></p> -->
                  </div>
                  <div class="col-12 col-sm-auto text-end">
                     <button class="btn btn-success only-save customer-form-submiter">
                        <i class="fas fa-save me-2"></i><?php echo _l( 'submit'); ?>
                     </button>
                     <?php if(!isset($client)){ ?>
                        <button class="btn btn-success save-and-add-contact customer-form-submiter">
                        <?php echo _l( 'save_customer_and_add_contact'); ?>
                        </button>
                     <?php } ?>
                  </div>
               </div>
            </div>
         <?php } ?>
         <?php if(isset($client)){ ?>
         <div class="col-md-3 mb-5">
            <div class="panel_s mbot5">
               <div class=" mb-2 padding-10 position-relative card" >
                  <div>
                  <?php if(has_permission('customers','','delete') || is_admin()){ ?>
                     <div class="btn-group position-absolute" style="right:14px">
                        <a href="#" class="dropdown-toggle fs-1 text-black" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-h"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                           <?php if(is_admin()){ ?>
                           <li>
                              <a href="<?php echo admin_url('clients/login_as_client/'.$client->userid); ?>" target="_blank">
                              <i class="far fa-share-square"></i> <?php echo _l('login_as_client'); ?>
                              </a>
                           </li>
                           <?php } ?>
                           <?php if(has_permission('customers','','delete')){ ?>
                           <li>
                              <a href="<?php echo admin_url('clients/delete/'.$client->userid); ?>" class="text-danger delete-text _delete"><i class="fas fa-trash"></i> <?php echo _l('delete'); ?>
                              </a>
                           </li>
                           <?php } ?>
                        </ul>
                     </div>
                     <?php } ?>
                  </div>
                  <div>
                     <h5 class="mt-3"> <span class="badge text-bg-secondary">#<?php echo $client->userid; ?></span> <?php echo $title; ?></h5>
                  </div>
                  <h4 class="">
                     <?php if(isset($client) && $client->leadid != NULL){ ?>
                        <div class="mt-3">
                           <span>
                              <p class="fs--1 fw-thin"><?php echo _l('customer_from_lead',_l('lead')); ?> <a href="<?php echo admin_url('leads/index/'.$client->leadid); ?>" class="fs--1 fw-bold" onclick="init_lead(<?php echo $client->leadid; ?>); return false;">
                                 <?php echo _l('view'); ?>
                              </a></p>
                     </span>
                        </div>
                    <?php } ?>
                  </h4>
               </div>
            </div>
            <?php $this->load->view('admin/clients/tabs'); ?>
         </div>
         <?php } ?>
         <div class="pt-3 pb-6 card col-md-<?php if(isset($client)){echo 9;} else {echo '12 ';} ?> " >
            <div class="">
               <div class="">
                  <?php if(isset($client)){ ?>
                  <?php echo form_hidden('isedit'); ?>
                  <?php echo form_hidden('userid', $client->userid); ?>
                  <div class="clearfix"></div>
                  <?php } ?>
                  <div>
                     <div class="tab-content">
                           <?php $this->load->view((isset($tab) ? $tab['view'] : 'admin/clients/groups/profile')); ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php if($group == 'profile'){ ?>
         <div class="btn-bottom-pusher"></div>
      <?php } ?>
   </div>
<!-- </div> -->
<?php init_tail(); ?>
<?php if(isset($client)){ ?>
<script>
   $(function(){
      init_rel_tasks_table(<?php echo $client->userid; ?>,'customer');
   });
</script>
<?php } ?>
<?php $this->load->view('admin/clients/client_js'); ?>
<script>
      var mainContent = $(".content:eq(1)");
      var loadContent = $("#loadx");
      loadContent.css("display","none")
      mainContent.css("display", "block");
      clearInterval(intervalID);
</script>
</body>
</html>

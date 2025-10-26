<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2 mx-lg-n2 px-lg-2">
   <div class="row">
      <div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
               <div class="col-auto mb-2">
                  <h2 class="mb-0"><?php echo _l('client_reminders_tab'); ?></h2>
               </div>
               <div class="col-auto">
                  <?php if(isset($client)){ ?>
                     <a href="#" data-toggle="modal" data-target=".reminder-modal-customer-<?php echo $client->userid; ?>" class="btn btn-primary"><i class="fas fa-bell"></i> <?php echo _l('set_reminder'); ?></a>
                  <?php } ?>
               </div>
            </div>
      </div>
   </div>
</div>
<?php if(isset($client)){ ?>
<div class="clearfix"></div>
<?php render_datatable(array( _l( 'reminder_description'), _l( 'reminder_date'), _l( 'reminder_staff'), _l( 'reminder_is_notified')), 'reminders');
$this->load->view('admin/includes/modals/reminder',array('id'=>$client->userid,'name'=>'customer','lead'=>$lead,'members'=>$members,'reminder_title'=>_l('set_reminder')));
} ?>

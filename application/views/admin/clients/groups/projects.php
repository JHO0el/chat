<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2 mx-lg-n2 px-lg-2">
   <div class="row">
      <div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
               <div class="col-auto mb-2">
                  <h2 class="mb-0"><?php echo _l('projects'); ?></h2>
               </div>
               <div class="col-auto">
                  <?php if(isset($client)){ ?>
                     <?php if(has_permission('projects','','create')){ ?>
                        <a href="<?php echo admin_url('projects/project?customer_id='.$client->userid); ?>" class="btn btn-primary <?php if($client->active == 0){echo ' disabled';} ?>"><span class="fas fa-plus fs--1 me-1"></span><?php echo _l('new_project'); ?></a>
                     <?php } ?>
                  <?php } ?>
               </div>
            </div>
      </div>
   </div>
</div>
<?php if(isset($client)){ ?>
<div class="d-flex justify-content-center mb-2 ">
   <div class="d-flex flex-row card  pb-2 pt-2 stats-container">
      <?php
         $_where = '';
         if(!has_permission('projects','','view')){
         $_where = 'id IN (SELECT project_id FROM '.db_prefix().'project_members WHERE staff_id='.get_staff_user_id().')';
         }
         ?>
      <?php foreach($project_statuses as $status){ ?>
         <div class="px-4 py-1 text-center"><span class="uil fs-3 lh-1 uil-envelopes text-primary"></span>
         <h1 class="fs-1 pt-3"><?php $where = ($_where == '' ? '' : $_where.' AND ').'status = '.$status['id']. ' AND clientid='.$client->userid; ?>
                  <?php echo total_rows(db_prefix().'projects',$where); ?></h1>
         <p class="fs--2 mb-0 fw-bold"><?php echo $status['name']; ?></p>
         </div>

      <?php } ?>
   </div>
</div>
<?php
   $this->load->view('admin/projects/table_html', array('class'=>'projects-single-client'));
}
?>

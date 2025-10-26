<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2 mx-lg-n2 px-lg-2">
   <div class="row">
      <div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
               <div class="col-auto mb-2">
                  <h2 class="mb-0">Oportunidades</h2>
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

<?php
   $this->load->view('admin/opportunities/table_html', array('class'=>'opportunities-single-client'));
}
?>

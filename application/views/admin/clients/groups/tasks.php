<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2 mx-lg-n2 px-lg-2">
   <div class="row">
      <div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
               <div class="col-auto mb-2">
                  <h2 class="mb-0"><?php echo _l('tasks'); ?></h2>
               </div>
            </div>
      </div>
   </div>
</div>
<?php if(isset($client)){
    init_relation_tasks_table(array('data-new-rel-id'=>$client->userid,'data-new-rel-type'=>'customer'));
} ?>

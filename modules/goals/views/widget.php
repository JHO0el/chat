<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$goals = [];
if (is_staff_member()) {
   $this->load->model('goals/goals_model');
   $goals = $this->goals_model->get_all_goals();
}
?>
<div class="widget<?php if(count($goals) == 0 || !is_staff_member()){echo ' hide';} ?>" id="widget-<?php echo create_widget_id('goals'); ?>">
   <?php if(is_staff_member()){ ?>
      <div class="row">
         <div class="col-md-12">
            <div class="panel_s mt-4">
               <div class="panel-body card p-3 padding-10">
                  <div class="widget-dragger"></div>
                  <div class="d-flex">
                     <div class="d-flex bg-info-100 rounded-circle flex-center me-2" style="width:24px; height:24px">
                        <span class="fab fa-font-awesome-flag fs--1" ></span>
                     </div>
                     <div>
                        <p class=" fw-bold">
                           <?php echo _l('goals'); ?>
                        </p>
                     </div>
                  </div>

                  <hr class="hr-panel-heading-dashboard">
                  <?php foreach($goals as $goal){
                     ?>
                     <div class="mt-2 no-padding-top">
                        <p class="pull-left  no-mtop fw-bold mb-1 " style="font-size:13px">
                           <?php echo $goal['goal_type_name']; ?>
                           <br />
                           <small class="badge badge-phoenix badge-phoenix-secondary fs--2 mt-1"><?php echo $goal['subject']; ?></small>
                        </p>
                        <h5 class="pull-right bold no-mtop text-success text-right fw-bold">
                           <?php echo $goal['achievement']['total']; ?>
                           <small><?php echo _l('goal_achievement'); ?></small>
                        </h5>
                        <div class="clearfix mt-4"></div>
                        <div class="progress no-margin progress-bar-mini mt-3">
                           <div class="mt-3 progress-bar progress-bar-danger no-percent-text not-dynamic" role="progressbar" aria-valuenow="<?php echo $goal['achievement']['percent']; ?>" aria-valuemin="0" aria-valuemax="100" style="width: 0%" data-percent="<?php echo $goal['achievement']['percent']; ?>">
                           </div>
                        </div>
                        <p class="text-muted fs--1 pull-left mtop5"><?php echo _l('goal_progress'); ?></p>
                        <p class="text-muted fs--1 pull-right mtop5"><?php echo $goal['achievement']['percent']; ?>%</p>
                     </div>
                  <?php } ?>
               </div>
            </div>
         </div>
      </div>
   <?php } ?>
</div>

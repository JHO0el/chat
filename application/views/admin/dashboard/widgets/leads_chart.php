<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget<?php if(!is_staff_member()){echo ' hide';} ?>" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('s_chart',_l('leads')); ?>">
   <?php if(is_staff_member()){ ?>
   <div class="row">
      <div class="col-md-12">
         <div class="panel_s">
            <div class="panel-body card p-3 mt-4 padding-10">
               <div class="widget-dragger"></div>
               <div class="d-flex">
                  <div class="d-flex bg-info-100 rounded-circle flex-center me-2" style="width:24px; height:24px">
                     <span class="far fa-chart-bar fs--1" ></span>
                  </div>
                  <div>
                     <p class="fw-bold"><?php echo _l('home_lead_overview'); ?></p>
                  </div>
               </div>
               <hr class="hr-panel-heading-dashboard">
               <div class="relative" style="height:250px">
                  <canvas class="chart" height="250" id="leads_status_stats"></canvas>
               </div>
            </div>
         </div>
      </div>
   </div>
   <?php } ?>
</div>

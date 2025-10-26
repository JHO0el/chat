<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('projects_chart'); ?>">
  <div class="row">
    <div class="col-md-12">
     <div class="panel_s mt-4">
       <div class="panel-body card p-3 padding-10">
        <div class="widget-dragger"></div>
          <div class="d-flex">
              <div class="d-flex bg-info-100 rounded-circle flex-center me-2" style="width:24px; height:24px">
                <span class="fas fa-chart-line fs--1" ></span>
              </div>
              <div>
                <p class="fw-bold"><?php echo _l('home_stats_by_project_status'); ?></p>
              </div>
          </div>

        <hr class="hr-panel-heading-dashboard">
        <div class="relative" style="height:250px">
         <canvas class="chart" height="250" id="projects_status_stats"></canvas>
       </div>
     </div>
   </div>
 </div>
</div>
</div>

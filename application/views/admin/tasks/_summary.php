<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- <h4 class="mbot15"><?php echo _l('tasks_summary'); ?></h4> -->
  <div class="d-flex justify-content-center ">
      <div class="d-flex flex-row card  pt-2 stats-container">
        <?php foreach(tasks_summary_data((isset($rel_id) ? $rel_id : null),(isset($rel_type) ? $rel_type : null)) as $summary){ ?>
          <div class="px-4 py-1 text-center ">
            <span class="uil fs-2 lh-1 <?php echo $summary['icon']; ?> text-primary"></span>
            <p class="fw-black no-mtop fs-2 mb-0 "><?php echo $summary['total_tasks']; ?></p>
            <p class="no-mbot fs--3 fw-bold px-2 rounded-2 text-uppercase opacity-75">
              <?php echo $summary['name']; ?>
            </p>
            <p class=" fs--2 fw-semi-bold muted mb-1">
              <?php echo _l('tasks_view_assigned_to_user'); ?>: <?php echo $summary['total_my_tasks']; ?>
            </p>
          </div>
        <?php } ?>
      </div>
  </div>
  <!-- <hr class="hr-panel-heading" /> -->

<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget<?php if(count($projects_activity) == 0){echo ' hide';} ?>" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('home_project_activity'); ?>">
  <div class="panel_s projects-activity">
   <div class="panel-body card p-3 mt-4 padding-10">
    <div class="widget-dragger"></div>
      <div class="d-flex">
        <div class="d-flex bg-info-100 rounded-circle flex-center me-2" style="width:24px; height:24px">
          <span class="far fa-clock fs--1" ></span>
        </div>
        <div>
          <p class="fw-bold"><?php echo _l('home_project_activity'); ?></p>
        </div>
    </div>
    <hr class="hr-panel-heading-dashboard">
          <div class="timeline-vertical timeline-with-details">
              <?php
              foreach($projects_activity as $activity){
                $name = $activity['fullname'];
                if($activity['staff_id'] != 0){
                $href = admin_url('profile/'.$activity['staff_id']);
              } else if($activity['contact_id'] != 0){
                $name = '<span class="label label-info inline-block mright5">'._l('is_customer_indicator') . '</span> - ' . $name;
                $href = admin_url('clients/client/'.get_user_id_by_contact_id($activity['contact_id']).'?contactid='.$activity['contact_id']);
              } else {
              $href = '';
              $name = '[CRON]';
            }
            ?>

                  <div class="timeline-item position-relative">
                    <div class="row g-md-3">
                      <div class="col-12 col-md-auto d-flex">
                        <div class="timeline-item-date order-1 order-md-0 me-md-4">
                          <p class="fs--1 fw-semibold text-body-tertiary text-opacity-85 text-end">   <?php echo _df($activity['dateadded'],false); ?></p>
                        </div>
                        <div class="timeline-item-bar position-md-relative me-3 me-md-0">
                          <div class="icon-item icon-item-sm rounded-7 shadow-none bg-primary-subtle"><span class="fas fa-circle-notch"></span></div><span class="timeline-bar border-end border-dashed"></span>
                        </div>
                      </div>
                      <div class="col">
                        <div class="timeline-item-content ps-6 ps-md-3">
                          <h5 class="fs--0 lh-sm"><?php echo $activity['description']; ?></h5>
                          <p class="fs--1 mb-0">por <a class="fw-bold" href="#!"><a href="<?php echo $href;?>" class="fw-bold"><?php echo $name; ?></a></a></p>
                          <p class="fs--1 text-body-secondary mb-5"><?php echo _l('project_name'); ?>: <a href="<?php echo admin_url('projects/view/'.$activity['project_id']); ?>" class="fw-bold"><?php echo $activity['project_name']; ?></a></p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php } ?>
                </div>
 </div>
</div>
</div>
</div>

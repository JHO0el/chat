<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget<?php if(count($upcoming_events) == 0 || !is_staff_member()){echo ' hide';} ?>" id="widget-<?php echo create_widget_id(); ?>">
   <?php if(count($upcoming_events) > 0 && is_staff_member()){ ?>
   <div class="row">
      <div class="col-md-12">
         <div class="panel_s events">
            <div class="panel-body card  p-3 mt-4  padding-10">
               <div class="widget-dragger"></div>
               <div class="d-flex">
                  <div class="d-flex bg-info-100 rounded-circle flex-center me-2" style="width:24px; height:24px">
                     <span class="fab fa-medapps fs--1" ></span>
                  </div>
                  <div>
                     <p class="pull-left fw-bold">
                     <?php echo _l('home_this_week_events'); ?>
                     </p>
                  </div>
               </div>
            <hr class="hr-panel-heading-dashboard">
            <?php foreach($upcoming_events as $event){ ?>
            <div class="event padding-5 mb-3">
               <span class="text-dark pull-left fs--1"><i class="fas fa-calendar-check me-1"></i> <?php echo _df($event['start']); ?></span>
               <?php if($event['public'] == 1) { ?>
               <span class="text-success pull-right fs--1"><?php echo _l('home_public_event'); ?></span>
               <?php } ?>
               <div class="clearfix"></div>
               <p class="event-title fs--1 fw-bold mb-1"><a href="#" onclick="view_event(<?php echo $event['eventid']; ?>); return false;"><?php echo $event['title']; ?></a></p>
               <p class="text-muted no-margin fs--1 fw-medium"><?php echo $event['description']; ?></p>
               <?php if($event['userid'] != get_staff_user_id()){ ?>
               <small class="display-block valign mtop5"><?php echo _l('home_event_added_by'); ?> <a href="<?php echo admin_url('profile/'.$event['userid']); ?>"><?php echo staff_profile_image($event['userid'],array('staff-profile-xs-image')); ?> <?php echo get_staff_full_name($event['userid']); ?></a></small>
               <?php } ?>
            </div>
            <?php } ?>
         </div>
         <div class="panel-footer fs--1 fw-semi-bold">
            <?php echo _l('home_upcoming_events_next_week'); ?> : <?php echo $upcoming_events_next_week; ?>
         </div>
      </div>
   </div>
</div>
<?php } ?>
</div>


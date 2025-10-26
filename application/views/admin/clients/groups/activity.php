<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if(isset($client)){ ?>
<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2  mx-lg-n2 px-lg-2">
   <div class="row">
      <div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
               <div class="col-auto mb-2">
                  <h2 class="mb-0">Actividad</h2>
               </div>
            </div>
      </div>
   </div>
</div>
</div>
 <div class="clearfix"></div>
<div class="mtop15">
   <div class="panel_s no-shadow">
      <div class="timeline-vertical timeline-with-detail mx-4">
         <span class="d-flex gap-2 fs--1 fw-semi-bold  ms-1 gap-4 text-uppercase mb-4">
            <?php foreach ($stats as $state ): ?>
               <p class="badge badge-phoenix badge-phoenix-primary m-0"><?php echo $state->name; ?>: <?php echo isset($state->count) ?  $state->count : 0 ?></p>
            <?php endforeach; ?>
         </span>
         <?php foreach($activity_log as $index => $log){  $hidden_class = $index >= 5 ? 'd-none' : ''; ?>
            <div class="timeline-item position-relative <?php echo $hidden_class; ?>" >
               <div class="row g-md-3">
                  <div class="col-12 col-md-auto d-flex">
                     <div class="timeline-item-date order-1 order-md-0 me-md-2">
                     <p class="fs--2 mt-1 fw-semibold text-body-tertiary text-opacity-85 text-end"><?php echo _df($log['date']); ?><br class="d-none d-md-block"></p>
                     </div>
                     <div class="timeline-item-bar position-md-relative me-3 me-md-0">
                     <div class="icon-item icon-item-sm rounded-7 shadow-none bg-primary-subtle"><i class="far fa-circle text-primary"></i></div><span class="timeline-bar border-end border-dashed"></span>
                     </div>
                  </div>
                  <div class="col">
                     <div class="timeline-item-content ps-3 ps-md-1  mb-3 ">
                        <h6 class="fs--0 lh-sm">
                           <?php if($log['staffid'] != 0){ ?>
                              <a href="<?php echo admin_url('profile/'.$log["staffid"]); ?>" class="me-1">
                                 <?php echo staff_profile_image($log['staffid'],array('staff-profile-xs-image pull-left mright5')); ?>
                              </a>
                              <?php }
                                 $additional_data = '';
                                 $additional_data = unserialize($log['additional_data']);
                                 echo $log['full_name'];
                                 if(!empty($additional_data[2]) && $log['custom_activity'] == 1){
                                    echo '<span class="fs--2 ms-2 fw-light">Se cambi車 de actividad</span>';
                                 }
                                 if(empty($additional_data[2])){
                                    echo '<span class="fs--2 ms-2 fw-light">Se agreg車 nuevo actividad</span>';
                                 }
                                 if($log['description']==='not_lead_activity_status_updated'){
                                    echo '<span class="fs--2 ms-2 fw-light">Se cambi車 de estado</span>';
                                 }
                                 // elseif($log['description']=== 'not_activity_new_reminder_created'){
                                 //    echo '<span class="fs--2 ms-2 fw-light">Se agreg車 un nuevo recordatorio</span>';
                                 // }
                              ?>
                        </h6>
                        <!-- <p class="fs--0">by <a class="fw-semibold" href="#!">Shantinon Mekalan</a></p> -->
                        <p class="fs--1 text-body-secondary mb-0" style=" text-align: justify;">
                           <?php
                              $additional_data = '';
                              if(!empty($log['additional_data'])){
                                 $additional_data = unserialize($log['additional_data']);

                                 if(!empty($additional_data[2])){
                                    echo '<span class="badge badge-phoenix badge-phoenix-primary">'.$additional_data[1].'</span><span class="fas fa-arrow-right fs--3 mx-2"></span><span class="badge badge-phoenix badge-phoenix-info">'.$additional_data[2].'</span>' ;
                                 }
                                 else{
                                    if($log['description']==='not_activity_new_reminder_created'){
                                       echo ($log['staffid'] == 0) ?_l($log['description'], $additional_data) :  '<span class="badge badge-phoenix fs-10 badge-phoenix-danger"><span class="badge-label"></span><span class="fas fa-clock fs--2 me-1" ></span>'._l($log['description'],$additional_data).' '._df($additional_data[1]).'</span>';
                                    }
                                    else{
                                       echo ($log['staffid'] == 0) ?_l($log['description'], $additional_data) :  '';
                                    }
                                 }
                              } else {
                                 if($log['custom_activity'] == 0){
                                    // echo '<span class="badge badge-phoenix fs-10 badge-phoenix-primary">'._l($log['description']).'<span class="ms-1" data-feather="package" style="height:12.8px;width:12.8px;"></span></span>';
                                    echo _l($log['description'],'',false);
                                 }
                                 //  else {
                                 //    // echo '<span class="badge badge-phoenix fs-10 badge-phoenix-primary me-2"><span class="fas fa-comment-alt fs--2"></span></span>'._l($log['description']);
                                 //    echo _l($log['description'],'',false);
                                 // }
                              }
                              ?>
                        </p>
                        <?php if($log['custom_activity'] == 1){ echo '<p class="my-0 fs--2 mt-2 me-10 me-10" style="text-align: justify;margin-left:30px">'.$log['description'].'</p>'; } ?>
                     </div>
                  </div>
               </div>
            </div>
         <?php } ?>
      </div>
      <div class="col-md-12 mt-5">
         <input type="hidden" name="leadid" value="<?php echo $lead->id; ?>">
         <input type="hidden" name="clientid" value="<?php echo $client->userid; ?>">
         <?php
            $selected = '';
            if(isset($lead)){
               $selected = $lead->activity_id;
            }
            else if(isset($activity_id)){
               $selected = $activity_id;
            }
            echo render_leads_activity_select($activities, $selected,'lead_add_edit_select_activity');
         ?>
         <label for="" class="danger-text d-none" id="activity_required">Actividad es requerido</label>
         <?php echo render_textarea('lead_activity_textarea','Agregar actividad','',array('placeholder'=>_l('enter_activity')),array(),'mtop15'); ?>
         <div class="text-right">
            <button id="client_lead_enter_activity" class="btn btn-success"><i class="fas fa-save me-1"></i><?php echo _l('submit'); ?></button>
         </div>
      </div>
      <div class="clearfix"></div>
   </div>
</div>
<?php } ?>

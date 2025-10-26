<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal-header">
   <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

   <h4 class="modal-title">
      <?php if(isset($lead)){
         if(!empty($lead->name)){
           $name = $lead->name;
         } else if(!empty($lead->company)){
           $name = $lead->company;
         } else {
           $name = _l('lead');
         }
         echo '<span class="badge text-bg-secondary me-2">#'.$lead->id . '</span> ' .  $name;
         } else {
         echo _l('add_new',_l('lead_lowercase'));
         }
         ?>
   </h4>
</div>
<div class="modal-body">
   <?php
      if(isset($lead)){
           if($lead->lost == 1){
              echo '<div class="ribbon danger"><span>'._l('lead_lost').'</span></div>';
           } else if($lead->junk == 1){
              echo '<div class="ribbon warning"><span>'._l('lead_junk').'</span></div>';
           } else {
              if (total_rows(db_prefix().'clients', array(
                'leadid' => $lead->id))) {
                echo '<div class="ribbon success"><span>'._l('lead_is_client').'</span></div>';
             }
          }
      }
      ?>
   <div class="row">
      <div class="col-md-12 mt-1">
         <?php if(isset($lead)){
            echo form_hidden('leadid',$lead->id);
            } ?>
         <div class="top-lead-menu mx-2">
            <div class="horizontal-scrollable-tabs preview-tabs-top">
               <div class="scroller arrow-left"><i class="fa fa-angle-left"></i></div>
               <div class="scroller arrow-right"><i class="fa fa-angle-right"></i></div>
               <div class="horizontal-tabs">
                  <ul class="nav-tabs-horizontal space nav nav-tabs<?php if(!isset($lead)){echo ' lead-new';} ?>" role="tablist">
                     <li role="presentation" class="active" >
                        <a href="#tab_lead_profile" aria-controls="tab_lead_profile" role="tab" data-toggle="tab">
                           <?php echo _l('lead_profile'); ?>
                        </a>
                     </li>
                     <?php if(isset($lead)){ ?>
                     <?php if(count($mail_activity) > 0 || isset($show_email_activity) && $show_email_activity){ ?>
                     <li role="presentation">
                        <a href="#tab_email_activity" aria-controls="tab_email_activity" role="tab" data-toggle="tab">
                        <?php echo hooks()->apply_filters('lead_email_activity_subject', _l('lead_email_activity')); ?>
                        </a>
                     </li>
                     <?php } ?>
                     <li role="presentation">
                        <a href="#tab_proposals_leads" onclick="initDataTable('.table-proposals-lead', admin_url + 'proposals/proposal_relations/' + <?php echo $lead->id; ?> + '/lead','undefined', 'undefined','undefined',[6,'desc']);" aria-controls="tab_proposals_leads" role="tab" data-toggle="tab">
                        <?php echo _l('proposals'); ?>
                        </a>
                     </li>
                     <li role="presentation">
                        <a href="#tab_tasks_leads" onclick="init_rel_tasks_table(<?php echo $lead->id; ?>,'lead','.table-rel-tasks-leads');" aria-controls="tab_tasks_leads" role="tab" data-toggle="tab">
                        <?php echo _l('tasks'); ?>
                        </a>
                     </li>
                     <li role="presentation">
                        <a href="#attachments" aria-controls="attachments" role="tab" data-toggle="tab">
                        <?php echo _l('lead_attachments'); ?>
                        </a>
                     </li>
                     <li role="presentation">
                        <a href="#lead_reminders" onclick="initDataTable('.table-reminders-leads', admin_url + 'misc/get_reminders/' + <?php echo $lead->id; ?> + '/' + 'lead', undefined, undefined,undefined,[1, 'asc']);
                                                           initDataTable('.table-last-reminders-leads', admin_url + 'misc/get_last_reminders/' + <?php echo $lead->id; ?> + '/' + 'lead', undefined, undefined,undefined,[1, 'asc']);
                        " aria-controls="lead_reminders" role="tab" data-toggle="tab">
                        <?php echo _l('leads_reminders_tab'); ?>
                        <?php
                           $total_reminders = total_rows(db_prefix().'reminders',
                              array(
                                 'isnotified'=>0,
                                 'staff'=>get_staff_user_id(),
                                 'rel_type'=>'lead',
                                 'rel_id'=>$lead->id,
                                 'companyid' => get_staff_company_id()
                                 )
                              );
                           if($total_reminders > 0){
                              echo '<span class="badge" style="background-color:#3874ff">'.$total_reminders.'</span>';
                           }
                           ?>
                        </a>
                     </li>
                     <li role="presentation">
                        <a href="#lead_notes" aria-controls="lead_notes" role="tab" data-toggle="tab">
                        <?php echo _l('lead_add_edit_notes'); ?>
                        </a>
                     </li>
                     <li role="presentation">
                        <a href="#lead_activity" aria-controls="lead_activity" role="tab" data-toggle="tab">
                        <?php echo _l('lead_add_edit_activity'); ?>
                        </a>
                     </li>
                     <?php if(is_gdpr() && (get_option('gdpr_enable_lead_public_form') == '1' || get_option('gdpr_enable_consent_for_leads') == '1')) { ?>
                     <li role="presentation">
                        <a href="#gdpr" aria-controls="gdpr" role="tab" data-toggle="tab">
                        <?php echo _l('gdpr_short'); ?>
                        </a>
                     </li>
                     <?php } ?>
                     <?php } ?>
                     <?php hooks()->do_action('after_lead_lead_tabs', $lead ?? null); ?>
                  </ul>
               </div>
            </div>
         </div>
         <!-- Tab panes -->
         <div class="tab-content mt-1">
            <!-- from leads modal -->
            <div role="tabpanel" class="tab-pane active" id="tab_lead_profile">
               <?php $this->load->view('admin/leads/profile'); ?>
            </div>
            <?php if(isset($lead)){ ?>
               <?php if(count($mail_activity) > 0 || isset($show_email_activity) && $show_email_activity){ ?>
                  <div role="tabpanel" class="tab-pane" id="tab_email_activity">
                     <?php hooks()->do_action('before_lead_email_activity', array('lead'=>$lead, 'email_activity'=>$mail_activity)); ?>
                        <?php foreach($mail_activity as $_mail_activity){ ?>
                           <div class="lead-email-activity">
                              <div class="media-left">
                                 <i class="fa fa-envelope"></i>
                              </div>
                              <div class="media-body">
                                 <h4 class="bold no-margin lead-mail-activity-subject">
                                    <?php echo $_mail_activity['subject']; ?>
                                    <br />
                                    <small class="text-muted display-block mtop5 font-medium-xs"><?php echo _dt($_mail_activity['dateadded']); ?></small>
                                 </h4>
                                 <div class="lead-mail-activity-body">
                                    <hr />
                                    <?php echo $_mail_activity['body']; ?>
                                 </div>
                                 <hr />
                              </div>
                           </div>
                           <div class="clearfix"></div>
                        <?php } ?>
                     <?php hooks()->do_action('after_lead_email_activity', array('lead_id'=>$lead->id, 'emails'=>$mail_activity)); ?>
                  </div>
               <?php } ?>
               <?php if(is_gdpr() && (get_option('gdpr_enable_lead_public_form') == '1' || get_option('gdpr_enable_consent_for_leads') == '1' || (get_option('gdpr_data_portability_leads') == '1') && is_admin())) { ?>
                  <div role="tabpanel" class="tab-pane" id="gdpr">
                     <?php if(get_option('gdpr_enable_lead_public_form') == '1') { ?>
                     <a href="<?php echo $lead->public_url; ?>" target="_blank" class="mtop5">
                     <?php echo _l('view_public_form'); ?>
                     </a>
                     <?php } ?>
                     <?php if(get_option('gdpr_data_portability_leads') == '1' && is_admin()){ ?>
                     <?php
                        if(get_option('gdpr_enable_lead_public_form') == '1') {
                           echo ' | ';
                        }
                        ?>
                     <a href="<?php echo admin_url('leads/export/'.$lead->id); ?>">
                     <?php echo _l('dt_button_export'); ?>
                     </a>
                     <?php } ?>
                     <?php if(get_option('gdpr_enable_lead_public_form') == '1' || (get_option('gdpr_data_portability_leads') == '1' && is_admin())) { ?>
                     <hr class="hr-margin-n-15" />
                     <?php } ?>
                     <?php if(get_option('gdpr_enable_consent_for_leads') == '1') { ?>
                     <h4 class="no-mbot">
                        <?php echo _l('gdpr_consent'); ?>
                     </h4>
                     <?php $this->load->view('admin/gdpr/lead_consent'); ?>
                     <hr />
                     <?php } ?>
                  </div>
               <?php } ?>
               <div role="tabpanel" class="tab-pane" id="lead_activity">
                  <div class="panel_s no-shadow">
                     <span class="d-flex gap-2 fs--1 fw-semi-bold  ms-1 gap-4 text-uppercase">
                        <?php foreach ($stats as $state ): ?>
                           <p class="badge badge-phoenix badge-phoenix-primary m-0"><?php echo $state->name; ?>: <?php echo isset($state->count) ?  $state->count : 0 ?></p>
                        <?php endforeach; ?>
                     </span>
                     <div class="col-md-12 mt-2">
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
                           <button id="lead_enter_activity"  class="btn btn-success"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span</button>
                        </div>
                     </div>

                     <div class="timeline-vertical timeline-with-detail mx-1 mt-4" >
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
                                                   echo '<span class="fs--2 ms-2 fw-light">Se cambió de actividad</span>';
                                                }
                                                if(empty($additional_data[2])){
                                                   echo '<span class="fs--2 ms-2 fw-light">Se agregó nuevo actividad</span>';
                                                }
                                                if($log['description']==='not_lead_activity_status_updated'){
                                                   echo '<span class="fs--2 ms-2 fw-light">Se cambió de estado</span>';
                                                }
                                                // elseif($log['description']=== 'not_activity_new_reminder_created'){
                                                //    echo '<span class="fs--2 ms-2 fw-light">Se agregó un nuevo recordatorio</span>';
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
                                                      echo ($log['staffid'] == 0) ?_l($log['description'], $additional_data) :  '<span class="badge badge-phoenix fs-10 badge-phoenix-success"><span class="badge-label"></span><span class="fas fa-clock fs--2 me-1" ></span>'._l($log['description'],$additional_data).' '._df($additional_data[1]).'</span>';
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
                        <?php if(!empty($activity_log) && count($activity_log) >= 5 ){ ?>
                           <button id="show-more-btn" class="btn btn-primary mt-3 py-2">Ver más</button>
                        <?php } ?>
                     </div>

                  </div>
               </div>
            <div role="tabpanel" class="tab-pane" id="tab_proposals_leads">
               <?php if(has_permission('proposals','','create')){ ?>
               <a href="<?php echo admin_url('proposals/proposal?rel_type=lead&rel_id='.$lead->id); ?>" class="btn btn-primary mbot25"><i class="fas fa-plus me-1"></i><?php echo _l('new_proposal'); ?></a>
               <?php } ?>
               <?php if(total_rows(db_prefix().'proposals',array('rel_type'=>'lead','rel_id'=>$lead->id))> 0 && (has_permission('proposals','','create') || has_permission('proposals','','edit'))){ ?>
               <a href="#" class="btn btn-primary mbot25" data-toggle="modal" data-target="#sync_data_proposal_data"><?php echo _l('sync_data'); ?></a>
               <?php $this->load->view('admin/proposals/sync_data',array('related'=>$lead,'rel_id'=>$lead->id,'rel_type'=>'lead')); ?>
               <?php } ?>
               <?php
                  $table_data = array(
                   _l('proposal') . ' #',
                   _l('proposal_subject'),
                   _l('proposal_total'),
                   _l('proposal_date'),
                   _l('proposal_open_till'),
                   _l('tags'),
                   _l('proposal_date_created'),
                   _l('proposal_status'));
                  $custom_fields = get_custom_fields('proposal',array('show_on_table'=>1));
                  foreach($custom_fields as $field){
                   array_push($table_data,$field['name']);
                  }
                  $table_data = hooks()->apply_filters('proposals_relation_table_columns', $table_data);
                  render_datatable($table_data,'proposals-lead',[], [
                      'data-last-order-identifier' => 'proposals-relation',
                      'data-default-order'         => get_table_last_order('proposals-relation'),
                  ]);
                  ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="tab_tasks_leads">
               <?php init_relation_tasks_table(array('data-new-rel-id'=>$lead->id,'data-new-rel-type'=>'lead')); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="lead_reminders">

               <a href="#" data-toggle="modal" class="btn btn-primary" data-target=".reminder-modal-lead-<?php echo $lead->id; ?>"><i class="fas fa-bell"></i> <?php echo _l('lead_set_reminder_title'); ?></a>
               <hr />
               <div class="d-flex justify-content-end">
                  <a id="toggle-reminders" class="fs--1 mb-2 pointer ">Mostrar todos los recordatorios</a>
               </div>

               <div id="reminders-table" class="display" style="display:none;">

               <?php render_datatable(array('Actividad', _l( 'reminder_description'), _l( 'reminder_date'), _l( 'reminder_staff'), _l( 'reminder_is_notified'), array(
								'name'=>'',
								'th_attrs'=>array('class'=>'unsorting')
							   ) ), 'reminders-leads'); ?>
               </div>
               <div id="last-reminders-table" class="display" >
                <?php render_datatable(array('Actividad', _l( 'reminder_description'), _l( 'reminder_date'), _l( 'reminder_staff'), _l( 'reminder_is_notified'), array(
								'name'=>'',
								'th_attrs'=>array('class'=>'unsorting')
							   ) ), 'last-reminders-leads'); ?>
               </div>

            </div>
            <div role="tabpanel" class="tab-pane" id="attachments">
               <?php echo form_open('admin/leads/add_lead_attachment',array('class'=>'dropzone mtop15 mbot15','id'=>'lead-attachment-upload')); ?>
               <?php echo form_close(); ?>
               <?php if(get_option('dropbox_app_key') != ''){ ?>
                  <hr />
                  <div class=" pull-left">
                     <?php if (count($lead->attachments) > 0) { ?>
                     <a href="<?php echo admin_url('leads/download_files/'.$lead->id); ?>" class="fw-bold fs--1">
                     <?php echo _l('download_all'); ?> (.zip)
                     </a>
                     <?php } ?>
                  </div>
                  <div class="pull-right">
                     <button class="gpicker">
                     <i class="fa fa-google" aria-hidden="true"></i>
                     <?php echo _l('choose_from_google_drive'); ?>
                     </button>
                     <div id="dropbox-chooser-lead"></div>
                  </div>
                  <div class=" clearfix"></div>
               <?php } ?>
               <?php if(count($lead->attachments) > 0) { ?>
               <div class="mtop20" id="lead_attachments">
                  <?php $this->load->view('admin/leads/leads_attachments_template', array('attachments'=>$lead->attachments)); ?>
               </div>
               <?php } ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="lead_notes">
               <?php echo form_open(admin_url('leads/add_note/'.$lead->id),array('id'=>'lead-notes')); ?>
               <div class="form-group">
                  <textarea id="lead_note_description" name="lead_note_description" class="form-control" rows="4"></textarea>
               </div>
               <div class="lead-select-date-contacted hide">
                  <?php echo render_datetime_input('custom_contact_date','lead_add_edit_datecontacted','',array('data-date-end-date'=>date('Y-m-d'))); ?>
               </div>
               <div class="radio radio-primary">
                  <input type="radio" name="contacted_indicator" id="contacted_indicator_yes" value="yes">
                  <label for="contacted_indicator_yes"><?php echo _l('lead_add_edit_contacted_this_lead'); ?></label>
               </div>
               <div class="radio radio-primary">
                  <input type="radio" name="contacted_indicator" id="contacted_indicator_no" value="no" checked>
                  <label for="contacted_indicator_no"><?php echo _l('lead_not_contacted'); ?></label>
               </div>
               <button type="submit" class="btn btn-primary pull-right"><i class="fas fa-plus me-1"></i><?php echo _l('lead_add_edit_add_note'); ?></button>
               <?php echo form_close(); ?>
               <div class="clearfix"></div>
               <hr />
               <div class="panel_s no-shadow">
                  <?php
                     $len = count($notes);
                     $i = 0;
                     foreach($notes as $note){ ?>
                  <div class="media lead-note">
                     <a href="<?php echo admin_url('profile/'.$note["addedfrom"]); ?>" target="_blank">
                     <?php echo staff_profile_image($note['addedfrom'],array('staff-profile-image-small','pull-left mright10')); ?>
                     </a>
                     <div class="media-body">
                        <?php if($note['addedfrom'] == get_staff_user_id() || is_admin()){ ?>
                        <a href="#" class="pull-right text-danger me-1" onclick="delete_lead_note(this,<?php echo $note['id']; ?>, <?php echo $lead->id; ?>);return false;"><i class="fas fa-trash mt-1"></i></a>
                        <a href="#" class="pull-right mright5" onclick="toggle_edit_note(<?php echo $note['id']; ?>);return false;"><i class="fas fa-pen fs--1"></i></a>
                        <?php } ?>
                        <?php if(!empty($note['date_contacted'])){ ?>
                        <span data-toggle="tooltip" data-title="<?php echo _dt($note['date_contacted']); ?>">
                        <i class="fa fa-phone-square text-success font-medium valign" aria-hidden="true"></i>
                        </span>
                        <?php } ?>
                        <small><?php echo _l('lead_note_date_added',_dt($note['dateadded'])); ?></small>
                        <a href="<?php echo admin_url('profile/'.$note["addedfrom"]); ?>" target="_blank">
                           <h5 class="media-heading fw-bold fs--1"><?php echo get_staff_full_name($note['addedfrom']); ?></h5>
                        </a>
                        <div data-note-description="<?php echo $note['id']; ?>" class="text-muted">
                           <?php echo check_for_links(app_happy_text($note['description'])); ?>
                        </div>
                        <div data-note-edit-textarea="<?php echo $note['id']; ?>" class="hide mtop15">
                           <?php echo render_textarea('note','',$note['description']); ?>
                           <div class="text-right">
                              <button type="button" class="btn btn-default" onclick="toggle_edit_note(<?php echo $note['id']; ?>);return false;"><?php echo _l('cancel'); ?></button>
                              <button type="button" class="btn btn-primary" onclick="edit_note(<?php echo $note['id']; ?>);"><?php echo _l('update_note'); ?></button>
                           </div>
                        </div>
                     </div>
                     <?php if ($i >= 0 && $i != $len - 1) {
                        echo '<hr />';
                        }
                        ?>
                  </div>
                  <?php $i++; } ?>
               </div>
            </div>
            <?php } ?>
            <?php hooks()->do_action('after_lead_tabs_content', $lead ?? null); ?>
         </div>
      </div>
   </div>
</div>
<?php hooks()->do_action('lead_modal_profile_bottom',(isset($lead) ? $lead->id : '')); ?>
<script>
    $(document).ready(function() {
      $('#toggle-reminders').click(function() {
         $('#reminders-table').toggle();
         $('#last-reminders-table').toggle();

         var buttonText = $('#reminders-table').is(':visible') ? 'Mostrar últimos recordatorios' : 'Mostrar todos los recordatorios';
         $(this).text(buttonText);
      });
    });
   document.getElementById('show-more-btn').addEventListener('click', function() {
      const hiddenLogs = document.querySelectorAll('.timeline-item.d-none');
      let count = 0;
      hiddenLogs.forEach(log => {
         if (count <10) {
               log.classList.remove('d-none');
               count++;
         }
      });
      if (hiddenLogs.length <= 10) {
         this.style.display = 'none'; // Ocultar el botón si no hay más elementos ocultos
      }
   });
</script>

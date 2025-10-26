<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="<?php if($openEdit == true){echo 'open-edit ';} ?>lead-wrapper" <?php if(isset($lead) && ($lead->junk == 1 || $lead->lost == 1)){ echo 'lead-is-junk-or-lost';} ?>>
   <?php if(isset($lead)){ ?>
   <div class="btn-group pull-left lead-actions-left" style="display:flex;align-items: center;">
      <a href="#" lead-edit style="" class="btn btn-warning  font-medium-xs fw-bold pull-left<?php if($lead_locked == true){echo ' hide';} ?>">
         <i class="fas fa-pencil fs--2 me-1"></i>
         <?php echo _l('edit'); ?>
      </a>
      <a href="#" class="font-medium-xs btn btn-warning dropdown-toggle fw-bold" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" id="lead-more-btn">
      <?php echo _l('more'); ?>
      <span class="caret"></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-left" id="lead-more-dropdown">
         <?php if($lead->junk == 0){
         if($lead->lost == 0 && (total_rows(db_prefix().'clients',array('leadid'=>$lead->id)) == 0)){ ?>
         <li>
            <a href="#" onclick="lead_mark_as_lost(<?php echo $lead->id; ?>); return false;">
              <i class="far fa-eye-slash"></i>
              <?php echo _l('lead_mark_as_lost'); ?>
            </a>
         </li>
         <?php } else if($lead->lost == 1){ ?>
         <li>
            <a href="#" onclick="lead_unmark_as_lost(<?php echo $lead->id; ?>); return false;">
              <i class="fas fa-refresh"></i>
              <!-- <?php echo _l('lead_unmark_as_lost'); ?> -->
              Restaurar a Cliente Potencial
            </a>
         </li>
         <?php } ?>
         <?php } ?>
         <!-- mark as junk -->
         <?php if($lead->lost == 0){
         if($lead->junk == 0 && (total_rows(db_prefix().'clients',array('leadid'=>$lead->id)) == 0)){ ?>
         <li>
            <a href="#" onclick="lead_mark_as_junk(<?php echo $lead->id; ?>); return false;">
              <i class="fas fa-trash"></i>
              <?php echo _l('lead_mark_as_junk'); ?>
            </a>
         </li>
         <?php } else if($lead->junk == 1){ ?>
         <li>
            <a href="#" onclick="lead_unmark_as_junk(<?php echo $lead->id; ?>); return false;">
              <i class="fas fa-refresh"></i>
              Restaurar a Cliente Potencial
              <!-- <?php echo _l('lead_unmark_as_junk'); ?> -->
            </a>
         </li>
         <?php } ?>
         <?php } ?>
         <?php if((has_permission('leads','','delete') && $lead_locked == false) || is_admin()){ ?>
         <li>
            <a href="<?php echo admin_url('leads/delete/'.$lead->id); ?>" class="text-danger delete-text _delete" data-toggle="tooltip" title="">
              <i class="fas fa-trash"></i>
              <?php echo _l('lead_edit_delete_tooltip'); ?>
            </a>
         </li>
         <?php } ?>
      </ul>
      <div>

         <div>
            <?php if(!$lead->won && !$lead->junk && !$lead->lost){ ?>
               <a class="ms-4 btn btn-primary font-medium-xs fw-bold" onclick="lead_mark_as_won(<?php echo $lead->id; ?>); return false;">
                  <i class="fas fa-check fs--2 me-1"></i>
                  Marcar como ganado
               </a>
            <?php } if($lead->won && is_admin()){ ?>
               <a class="ms-4 btn btn-primary font-medium-xs fw-bold" onclick="lead_unmark_as_won(<?php echo $lead->id; ?>); return false;">
                  <i class="fas fa-check fs--2 me-1"></i>
                  Desmarcar como ganado
               </a>
            <?php } ?>
         </div>
      </div>
   </div>
      <a data-toggle="tooltip" class="btn btn-default pull-right lead-print-btn lead-top-btn lead-view mleft5" onclick="print_lead_information(); return false;" data-placement="top" title="<?php echo _l('print'); ?>" href="#">
      <i class="fa fa-print"></i>
      </a>
       <?php
           $client = false;
           $convert_to_client_tooltip_email_exists = '';
           if(total_rows(db_prefix().'contacts',array('email'=>$lead->email)) > 0 && total_rows(db_prefix().'clients',array('leadid'=>$lead->id)) == 0){
             $convert_to_client_tooltip_email_exists = _l('lead_email_already_exists');
             $text = _l('lead_convert_to_client');
          } else if (total_rows(db_prefix().'clients',array('leadid'=>$lead->id))){
             $client = true;
          } else {
             $text = _l('lead_convert_to_client');
          }
      ?>
      <?php if($lead_locked == false){ ?>
      <div class="lead-edit<?php if(isset($lead)){echo ' hide';} ?>">
         <button type="button" class="btn btn-success pull-right mleft5 lead-top-btn lead-save-btn" onclick="document.getElementById('lead-form-submit').click();">
            <i class="fas fa-save me-1"></i>
            <?php echo _l('submit'); ?>
          </button>
      </div>
      <?php } ?>
      <?php if($client && (has_permission('customers','','view') || is_customer_admin(get_client_id_by_lead_id($lead->id)))){ ?>
      <a data-toggle="tooltip" class="btn btn-primary pull-right lead-top-btn lead-view" data-placement="top" title="<?php echo _l('lead_converted_edit_client_profile'); ?>" href="<?php echo admin_url('clients/client/'.get_client_id_by_lead_id($lead->id)); ?>">
      <i class="fas fa-user"></i>
      </a>
   <?php } ?>
   <?php if(total_rows(db_prefix().'clients',array('leadid'=>$lead->id)) == 0){ ?>
      <a href="#" data-toggle="tooltip" data-title="<?php echo $convert_to_client_tooltip_email_exists; ?>" class="btn btn-primary pull-right lead-convert-to-customer lead-top-btn lead-view" onclick="convert_lead_to_customer(<?php echo $lead->id; ?>); return false;">
            <i class="fas fa-user"></i>
            <?php echo $text; ?>
      </a>
   <?php } ?>
   <?php } ?>
   <div class="clearfix no-margin"></div>

   <?php if(isset($lead)){ ?>

   <div class=" mbot15">
      <hr class="no-margin" />
   </div>

   <div class="alert alert-soft-warning hide mtop20" role="alert" id="lead_proposal_warning">
      <?php echo _l('proposal_warning_email_change',array(_l('lead_lowercase'),_l('lead_lowercase'),_l('lead_lowercase'))); ?>
      <hr />
      <a href="#" onclick="update_all_proposal_emails_linked_to_lead(<?php echo $lead->id; ?>); return false;">
        <?php echo _l('update_proposal_email_yes'); ?>
        </a>
      <br />
      <a href="#" onclick="init_lead_modal_data(<?php echo $lead->id; ?>); return false;">
        <?php echo _l('update_proposal_email_no'); ?>
      </a>
   </div>
   <?php } ?>
   <?php echo form_open((isset($lead) ? admin_url('leads/lead/'.$lead->id) : admin_url('leads/lead')),array('id'=>'lead_form')); ?>
   <div class="row">
      <div class="lead-view<?php if(!isset($lead)){echo ' hide';} ?> row pe-0" id="leadViewWrapper">
         <div class="col-md-6 col-lg-6 col-xl-6 pe-0">
            <div class="card mb-3">
               <div class="card-body fs--1 d-flex gap-2 flex-column">
               <!-- <div class="d-flex align-items-center mb-5">
                  <h3>About lead</h3><button class="btn btn-link px-3" type="button">Edit</button>
               </div> -->
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-user">  </span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_add_edit_name'); ?></h6>
                  </div><p><?php echo (isset($lead) && $lead->name != '' ? $lead->name : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-envelope-alt">  </span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_title'); ?></h6>
                  </div><p><?php echo (isset($lead) && $lead->title != '' ? $lead->title : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-envelope-alt">  </span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_add_edit_email'); ?></h6>
                  </div><?php echo (isset($lead) && $lead->email != '' ? '<a href="mailto:'.$lead->email.'">' . $lead->email.'</a>' : '-') ?>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-phone"> </span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_add_edit_phonenumber'); ?></h6>
                  </div><?php echo (isset($lead) && $lead->phonenumber != '' ? '<a href="tel:'.$lead->phonenumber.'">' . $lead->phonenumber.'</a>' : '-') ?>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-globe"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_website'); ?></h6>
                  </div><?php echo (isset($lead) && $lead->website != '' ? '<a href="'.maybe_add_http($lead->website).'" target="_blank">' . $lead->website.'</a>' : '-') ?>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-dollar-alt"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_value'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->lead_value != 0 ? app_format_money($lead->lead_value , $base_currency->symbol): '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-building"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_company'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->company != '' ? $lead->company : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-estate"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_address'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->address != '' ? $lead->address : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-map-pin-alt"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_city'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->city != '' ? $lead->city : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-postcard"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_state'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->state != '' ? $lead->state : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-windsock"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_country'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->country != 0 ? get_country($lead->country)->short_name : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-postcard"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('lead_zip'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->zip != '' ? $lead->zip : '-') ?></p>
               </div>
               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-6 col-xl-6">
            <div class="card mb-3">
               <div class="card-body fs--1 d-flex flex-column gap-2">
                  <!-- <div class="d-flex align-items-center mb-5">
                     <h3>Address</h3><button class="btn btn-link" type="button">Edit</button>
                  </div> -->
                  <div class="mb-1">
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-check-circle"></span>
                        <h6 class="text-1000 mb-0"><?php echo _l('lead_add_edit_status'); ?></h6>
                     </div><span class="badge badge-phoenix badge-phoenix-primary"><?php echo (isset($lead) && $lead->status_name != '' ? $lead->status_name : '-') ?></span>
                  </div>
                  <?php if(!is_language_disabled()){ ?>
                     <div class="mb-1">
                        <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-estate"></span>
                        <h6 class="mb-0"><?php echo _l('localization_default_language'); ?></h6>
                        </div>
                        <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->default_language != '' ? ucfirst($lead->default_language) : _l('system_default_string')) ?></p>
                     </div>
                  <?php } ?>
                  <div class="mb-1">
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-file-check-alt"></span>
                     <h6 class="mb-0 text-1000"><?php echo _l('lead_add_edit_assigned'); ?></h6>
                     </div>
                     <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->assigned != 0 ? get_staff_full_name($lead->assigned) : '-') ?></p>
                  </div>
                  <div>
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-windsock"></span>
                     <h6 class="mb-0 text-1000"><?php echo _l('tags'); ?></h6>
                     </div>
                     <p class="mb-0 text-800">
                        <?php
                           if(isset($lead)){
                           $tags = get_tags_in($lead->id,'lead');
                           if(count($tags) > 0){
                              echo render_tags($tags);
                              echo '<div class="clearfix"></div>';
                           } else {
                              echo '-';
                           }
                           }
                        ?></p>
                  </div>
                  <div class="mb-1">
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-clock"></span>
                        <h6 class="text-1000 mb-0"><?php echo _l('leads_dt_datecreated'); ?></h6>
                     </div>
                     <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->dateadded != '' ? '<span class="text-has-action" data-toggle="tooltip" data-title="'._dt($lead->dateadded).'">' . _df($lead->dateadded) .'</span>' : '-') ?></p>
                  </div>
                  <div class="mb-1">
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-clock"></span>
                        <h6 class="text-1000 mb-0"><?php echo _l('leads_dt_last_contact'); ?></h6>
                     </div>
                     <p class="mb-0 text-800"><?php echo (isset($lead) && $lead->lastcontact != '' ? '<span class="text-has-action" data-toggle="tooltip" data-title="'._dt($lead->lastcontact).'">' . _df($lead->lastcontact) .'</span>' : '-') ?></p>
                  </div>
                  <div class="mb-1">
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-user-plus"></span>
                        <h6 class="text-1000 mb-0"><?php echo _l('lead_public'); ?></h6>
                     </div>
                     <p class="mb-0 text-800">
                        <?php if(isset($lead)){
                        if($lead->is_public == 1){
                           echo _l('lead_is_public_yes');
                        } else {
                           echo _l('lead_is_public_no');
                        }
                        } else {
                        echo '-';
                        }
                        ?>
                     </p>
                  </div>
                  <?php if($lead->won){ ?>
                     <div class="mb-1">
                        <span class="badge badge-phoenix badge-phoenix-success no-badge" disabled="true">
                           <i class="fas fa-check fs--2 me-1"></i>
                           Marcado como ganado
                        </span>
                     </div>
                  <?php } ?>
                  <?php if(isset($lead) && $lead->from_form_id != 0){ ?>
                     <div class="mb-1">
                        <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-clock"></span>
                           <h6 class="text-1000 mb-0"><?php echo _l('web_to_lead_form'); ?></h6>
                        </div>
                        <p class="mb-0 text-800"><?php echo $lead->form_data->name; ?></p>
                     </div>
                  <?php } ?>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-xs-12 lead-information-col">
            <?php if(total_rows(db_prefix().'customfields',array('fieldto'=>'leads','active'=>1)) > 0 && isset($lead)){ ?>
            <div class="lead-info-heading">
               <h4 class="no-margin font-medium-xs bold">
                  <?php echo _l('custom_fields'); ?>
               </h4>
            </div>
            <?php
            $custom_fields = get_custom_fields('leads');
            foreach ($custom_fields as $field) {
                $value = get_custom_field_value($lead->id, $field['id'], 'leads'); ?>
                <p class="text-muted lead-field-heading no-mtop"><?php echo $field['name']; ?></p>
                <p class="bold font-medium-xs"><?php echo ($value != '' ? $value : '-') ?></p>
            <?php } ?>
            <?php } ?>
         </div>
         <div class="clearfix"></div>
         <div class="col-md-12">
            <p class="text-muted lead-field-heading fs--1 fw-bold"><?php echo _l('lead_description'); ?></p>
            <p class="bold font-medium-xs fs--1"><?php echo (isset($lead) && $lead->description != '' ? $lead->description : '-') ?></p>
         </div>
      </div>
      <div class="clearfix"></div>
      <div class="row lead-edit<?php if(isset($lead)){echo ' hide';} ?>">
         <div class="col-md-4">
          <?php
            $selected = '';
            if(isset($lead)){
              $selected = $lead->status;
            } else if(isset($status_id)){
              $selected = $status_id;
            }
            echo render_leads_status_select($statuses, $selected,'lead_add_edit_status');
          ?>
         </div>
         <div class="col-md-4">
            <?php
               $selected = (isset($lead) ? $lead->source : get_option('leads_default_source'));
               echo render_leads_source_select($sources, $selected,'lead_add_edit_source');
            ?>
         </div>
         <div class="col-md-4">
            <?php
               $assigned_attrs = array();
               $selected = (isset($lead) ? $lead->assigned : get_staff_user_id());
               if(isset($lead)
                  && $lead->assigned == get_staff_user_id()
                  && $lead->addedfrom != get_staff_user_id()
                  && !is_admin($lead->assigned)
                  && !has_permission('leads','','view')
               ){
                 $assigned_attrs['disabled'] = true;
               }
               echo render_select('assigned',$members,array('staffid',array('firstname','lastname')),'lead_add_edit_assigned',$selected,$assigned_attrs); ?>
         </div>
         <div class="clearfix"></div>
            <hr class="mtop5 mbot10" />
             <div class="col-md-12">
                  <div class="form-group no-mbot" id="inputTagsWrapper">
                     <label for="tags" class="control-label"><i class="fa fa-tag" aria-hidden="true"></i> <?php echo _l('tags'); ?></label>
                     <input type="text" class="tagsinput" id="tags" name="tags" value="<?php echo (isset($lead) ? prep_tags_input(get_tags_in($lead->id,'lead')) : ''); ?>" data-role="tagsinput">
                  </div>
               </div>
         <div class="clearfix"></div>
         <hr class="no-mtop mbot15" />

         <div class="col-md-6">
            <?php $value = (isset($lead) ? $lead->name : ''); ?>
            <?php echo render_input('name','lead_add_edit_name',$value); ?>
            <?php $value = (isset($lead) ? $lead->title : ''); ?>
            <?php echo render_input('title','lead_title',$value); ?>
            <?php $value = (isset($lead) ? $lead->email : ''); ?>
            <?php echo render_input('email','lead_add_edit_email',$value); ?>
           <?php if((isset($lead) && empty($lead->website)) || !isset($lead)){
                 $value = (isset($lead) ? $lead->website : '');
                 echo render_input('website','lead_website',$value);
              } else { ?>
              <div class="form-group">
               <label for="website"><?php echo _l('lead_website'); ?></label>
               <div class="input-group">
                  <input type="text" name="website" id="website" value="<?php echo $lead->website; ?>" class="form-control">
                  <div class="input-group-addon">
                     <span>
                      <a href="<?php echo maybe_add_http($lead->website); ?>" target="_blank" tabindex="-1">
                        <i class="fa fa-globe"></i>
                      </a>
                    </span>
                  </div>
               </div>
            </div>
            <?php }
            $value = (isset($lead) ? $lead->phonenumber : ''); ?>
            <?php echo render_input('phonenumber','lead_add_edit_phonenumber',$value); ?>
            <div class="form-group">
                <label for="lead_value"><?php echo _l('lead_value'); ?></label>
                <div class="input-group" data-toggle="tooltip" title="<?php echo _l('lead_value_tooltip'); ?>">
                    <input type="number" class="form-control" name="lead_value" value="<?php if(isset($lead)){echo $lead->lead_value; }?>">
                    <div class="input-group-text">
                      <?php echo $base_currency->symbol; ?>
                    </div>
                </div>
               </label>
            </div>
            <?php $value = (isset($lead) ? $lead->company : ''); ?>
            <?php echo render_input('company','lead_company',$value); ?>
         </div>
         <div class="col-md-6">
            <?php $value = (isset($lead) ? $lead->address : ''); ?>
            <?php echo render_textarea('address','lead_address',$value,array('rows'=>1,'style'=>'height:36px;font-size:100%;')); ?>
            <?php $value = (isset($lead) ? $lead->city : ''); ?>
            <?php echo render_input('city','lead_city',$value); ?>
            <!-- <?php $value = (isset($lead) ? $lead->state : ''); ?> -->
            <!-- <?php echo render_input('state','lead_state',$value); ?> -->


            <?php
               $states= get_all_states();
               $customer_default_state = get_option('customer_default_state');
               $selected =( isset($lead) ? $lead->state_id : $customer_default_state);
               echo render_select( 'state_id',$states,array('id',array('name')), 'Departamento', $selected,array('data-none-selected-text'=>_l('dropdown_non_selected_tex')));
               ?>

            <?php
               $countries= get_all_countries();
               $customer_default_country = get_option('customer_default_country');
               $selected =( isset($lead) ? $lead->country : $customer_default_country);
               echo render_select( 'country',$countries,array( 'country_id',array( 'short_name')), 'lead_country',$selected,array('data-none-selected-text'=>_l('dropdown_non_selected_tex')));
               ?>

            <?php $value = (isset($lead) ? $lead->zip : ''); ?>
            <?php echo render_input('zip','lead_zip',$value); ?>
            <?php if(!is_language_disabled()){ ?>
            <div class="form-group">
               <label for="default_language" class="control-label"><?php echo _l('localization_default_language'); ?></label>
               <select name="default_language" data-live-search="true" id="default_language" class="form-control selectpicker" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                  <option value=""><?php echo _l('system_default_string'); ?></option>
                  <?php foreach($this->app->get_available_languages() as $availableLanguage){
                     $selected = '';
                     if(isset($lead)){
                       if($lead->default_language == $availableLanguage){
                         $selected = 'selected';
                      }
                     }
                     ?>
                  <option value="<?php echo $availableLanguage; ?>" <?php echo $selected; ?>><?php echo ucfirst($availableLanguage); ?></option>
                  <?php } ?>
               </select>
            </div>
            <?php } ?>
         </div>
         <div class="col-md-12">
            <?php $value = (isset($lead) ? $lead->description : ''); ?>
            <?php echo render_textarea('description','lead_description',$value); ?>
            <div class="row">
               <div class="col-md-12">
                  <?php if(!isset($lead)){ ?>
                  <div class="lead-select-date-contacted">
                     <?php echo render_datetime_input('custom_contact_date','lead_add_edit_datecontacted','',array('data-date-end-date'=>date('Y-m-d'))); ?>
                  </div>
                  <?php } else { ?>
                     <?php echo render_datetime_input('lastcontact','leads_dt_last_contact',_dt($lead->lastcontact),array('data-date-end-date'=>date('Y-m-d'))); ?>
                  <?php } ?>
                  <div class="checkbox-inline checkbox checkbox-primary<?php if(isset($lead)){echo ' hide';} ?><?php if(isset($lead) && (is_lead_creator($lead->id) || has_permission('leads','','edit'))){echo ' lead-edit';} ?>">
                 <input type="checkbox" name="is_public"
<?php
    if(!isset($lead) || (isset($lead) && $lead->is_public == 1)){
        echo 'checked';
    }
?>
id="lead_public">
                  <label for="lead_public"><?php echo _l('lead_public'); ?></label>
               </div>
                  <?php if(!isset($lead)){ ?>
                  <div class="checkbox-inline checkbox checkbox-primary">
                     <input type="checkbox" name="contacted_today" id="contacted_today">
                     <label for="contacted_today"><?php echo _l('lead_add_edit_contacted_today'); ?></label>
                  </div>
                <?php } ?>
               </div>
            </div>
         </div>
         <div class="col-md-12 mtop15">
            <?php $rel_id = (isset($lead) ? $lead->id : false); ?>
            <?php echo render_custom_fields('leads',$rel_id); ?>
         </div>
         <div class="clearfix"></div>
      </div>
   </div>
   <?php if(isset($lead)){ ?>
   <div class="lead-latest-activity lead-view">
      <div class="">
         <h4 class="no-margin fs--1 fw-bold"><?php echo _l('lead_latest_activity'); ?></h4>
      </div>
      <div id="lead-latest-activity" class="pleft5"></div>
   </div>
   <?php } ?>
   <?php if($lead_locked == false){ ?>
   <div class="lead-edit<?php if(isset($lead)){echo ' hide';} ?>">
      <hr />
      <button type="submit" class="btn btn-success pull-right lead-save-btn" id="lead-form-submit"><i class="fas fa-save me-1"></i><?php echo _l('submit'); ?></button>
      <button type="button" class="btn btn-default pull-right mright5" data-dismiss="modal"><?php echo _l('close'); ?></button>
   </div>
   <?php } ?>
   <div class="clearfix"></div>
   <?php echo form_close(); ?>
</div>
<?php if(isset($lead) && $lead_locked == true){ ?>
<script>
  $(function() {
      // Set all fields to disabled if lead is locked
      $.each($('.lead-wrapper').find('input, select, textarea'), function() {
          $(this).attr('disabled', true);
          if($(this).is('select')) {
              $(this).selectpicker('refresh');
          }
      });
  });
</script>
<?php } ?>

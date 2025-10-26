<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="<?php if($openEdit == true){echo 'open-edit ';} ?>opportunity-wrapper" <?php if(isset($opportunity) && ($opportunity->junk == 1 || $opportunity->lost == 1)){ echo 'opportunity-is-junk-or-lost';} ?>>
   <?php if(isset($opportunity)){ ?>
   <div class="btn-group pull-left opportunity-actions-left" style="display:flex;align-items: center;">
      <a href="#" opportunity-edit style="" class="btn btn-warning  font-medium-xs fw-bold pull-left<?php if($opportunity_locked == true){echo ' hide';} ?>">
         <i class="fas fa-pencil fs--2 me-1"></i>
         <?php echo _l('edit'); ?>
      </a>
      <a href="#" class="font-medium-xs btn btn-warning dropdown-toggle fw-bold" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" id="opportunity-more-btn">
      <?php echo _l('more'); ?>
      <span class="caret"></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-left" id="opportunity-more-dropdown">
         <?php if($opportunity->junk == 0){
         if($opportunity->lost == 0 && (total_rows(db_prefix().'clients',array('opportunityid'=>$opportunity->id)) == 0)){ ?>
         <li>
            <a href="#" onclick="opportunity_mark_as_lost(<?php echo $opportunity->id; ?>); return false;">
              <i class="far fa-eye-slash"></i>
              <?php echo _l('opportunity_mark_as_lost'); ?>
            </a>
         </li>
         <?php } else if($opportunity->lost == 1){ ?>
         <li>
            <a href="#" onclick="opportunity_unmark_as_lost(<?php echo $opportunity->id; ?>); return false;">
              <i class="fas fa-refresh"></i>
              <!-- <?php echo _l('opportunity_unmark_as_lost'); ?> -->
              Restaurar a Oportunidad
            </a>
         </li>
         <?php } ?>
         <?php } ?>
         <!-- mark as junk -->
         <?php if($opportunity->lost == 0){
         if($opportunity->junk == 0 && (total_rows(db_prefix().'clients',array('opportunityid'=>$opportunity->id)) == 0)){ ?>
         <li>
            <a href="#" onclick="opportunity_mark_as_junk(<?php echo $opportunity->id; ?>); return false;">
              <i class="fas fa-trash"></i>
              <?php echo _l('opportunity_mark_as_junk'); ?>
            </a>
         </li>
         <?php } else if($opportunity->junk == 1){ ?>
         <li>
            <a href="#" onclick="opportunity_unmark_as_junk(<?php echo $opportunity->id; ?>); return false;">
              <i class="fas fa-refresh"></i>
              Restaurar a Oportunidad
              <!-- <?php echo _l('opportunity_unmark_as_junk'); ?> -->
            </a>
         </li>
         <?php } ?>
         <?php } ?>
         <?php if((has_permission('opportunities','','delete') && $opportunity_locked == false) || is_admin()){ ?>
         <li>
            <a href="<?php echo admin_url('opportunities/delete/'.$opportunity->id); ?>" class="text-danger delete-text _delete" data-toggle="tooltip" title="">
              <i class="fas fa-trash"></i>
              <?php echo _l('opportunity_edit_delete_tooltip'); ?>
            </a>
         </li>
         <?php } ?>
      </ul>
   </div>
      <a data-toggle="tooltip" class="btn btn-default pull-right opportunity-print-btn opportunity-top-btn opportunity-view mleft5" onclick="print_opportunity_information(); return false;" data-placement="top" title="<?php echo _l('print'); ?>" href="#">
      <i class="fa fa-print"></i>
      </a>
       <?php
           $client = false;
           $convert_to_client_tooltip_email_exists = '';
           if(total_rows(db_prefix().'contacts',array('email'=>$opportunity->email)) > 0 && total_rows(db_prefix().'clients',array('opportunityid'=>$opportunity->id)) == 0){
             $convert_to_client_tooltip_email_exists = _l('opportunity_email_already_exists');
             $text = _l('opportunity_convert_to_client');
          } else if (total_rows(db_prefix().'clients',array('opportunityid'=>$opportunity->id))){
             $client = true;
          } else {
             $text = _l('opportunity_convert_to_client');
          }
      ?>
      <?php if($opportunity_locked == false){ ?>
      <div class="opportunity-edit<?php if(isset($opportunity)){echo ' hide';} ?>">
         <button type="button" class="btn btn-success pull-right mleft5 opportunity-top-btn opportunity-save-btn" onclick="document.getElementById('opportunity-form-submit').click();">
            <i class="fas fa-save me-1"></i>
            <?php echo _l('submit'); ?>
          </button>
      </div>
      <?php } ?>
      <?php if($client && (has_permission('customers','','view') || is_customer_admin(get_client_id_by_opportunity_id($opportunity->id)))){ ?>
      <a data-toggle="tooltip" class="btn btn-primary pull-right opportunity-top-btn opportunity-view" data-placement="top" title="<?php echo _l('opportunity_converted_edit_client_profile'); ?>" href="<?php echo admin_url('clients/client/'.get_client_id_by_opportunity_id($opportunity->id)); ?>">
      <i class="fas fa-user"></i>
      </a>
   <?php } ?>

   <?php } ?>
   <div class="clearfix no-margin pb-2"></div>

   <?php if(isset($opportunity)){ ?>

   <div class=" mbot15">
      <hr class="no-margin" />
   </div>

   <div class="alert alert-soft-warning hide mtop20" role="alert" id="opportunity_proposal_warning">
      <?php echo _l('proposal_warning_email_change',array(_l('opportunity_lowercase'),_l('opportunity_lowercase'),_l('opportunity_lowercase'))); ?>
      <hr />
      <a href="#" onclick="update_all_proposal_emails_linked_to_opportunity(<?php echo $opportunity->id; ?>); return false;">
        <?php echo _l('update_proposal_email_yes'); ?>
        </a>
      <br />
      <a href="#" onclick="init_opportunity_modal_data(<?php echo $opportunity->id; ?>); return false;">
        <?php echo _l('update_proposal_email_no'); ?>
      </a>
   </div>
   <?php } ?>
   <?php echo form_open((isset($opportunity) ? admin_url('opportunities/opportunity/'.$opportunity->id) : admin_url('opportunities/opportunity')),array('id'=>'opportunity_form')); ?>
   <div class="row">
      <div class="opportunity-view<?php if(!isset($opportunity)){echo ' hide';} ?> row pe-0" id="opportunityViewWrapper">
         <div class="col-md-6 col-lg-6 col-xl-6 pe-0">
            <div class="card mb-3">
               <div class="card-body fs--1 d-flex gap-2 flex-column">
               <!-- <div class="d-flex align-items-center mb-5">
                  <h3>About opportunity</h3><button class="btn btn-link px-3" type="button">Edit</button>
               </div> -->




               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-envelope-alt">  </span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_title'); ?></h6>
                  </div><p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->title != '' ? $opportunity->title : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-dollar-alt"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_value'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->opportunity_value != 0 ? app_format_money($opportunity->opportunity_value , $base_currency->symbol): '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-building"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_company'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->company != '' ? $opportunity->company : '-') ?></p>
               </div>
               <!-- <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-user">  </span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_add_edit_name'); ?></h6>
                  </div><p><?php echo (isset($opportunity) && $opportunity->name != '' ? $opportunity->name : '-') ?></p>
               </div> -->
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-envelope-alt">  </span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_add_edit_email'); ?></h6>
                  </div><?php echo (isset($opportunity) && $opportunity->email != '' ? '<a href="mailto:'.$opportunity->email.'">' . $opportunity->email.'</a>' : '-') ?>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-phone"> </span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_add_edit_phonenumber'); ?></h6>
                  </div><?php echo (isset($opportunity) && $opportunity->phonenumber != '' ? '<a href="tel:'.$opportunity->phonenumber.'">' . $opportunity->phonenumber.'</a>' : '-') ?>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-globe"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_website'); ?></h6>
                  </div><?php echo (isset($opportunity) && $opportunity->website != '' ? '<a href="'.maybe_add_http($opportunity->website).'" target="_blank">' . $opportunity->website.'</a>' : '-') ?>
               </div>

               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-estate"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_address'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->address != '' ? $opportunity->address : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-map-pin-alt"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_city'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->city != '' ? $opportunity->city : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-postcard"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_state'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->state != '' ? $opportunity->state : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-windsock"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_country'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->country != 0 ? get_country($opportunity->country)->short_name : '-') ?></p>
               </div>
               <div class="mb-1">
                  <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-postcard"></span>
                     <h6 class="text-1000 mb-0"><?php echo _l('opportunity_zip'); ?></h6>
                  </div>
                  <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->zip != '' ? $opportunity->zip : '-') ?></p>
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
                        <!-- <h6 class="text-1000 mb-0"><?php echo _l('opportunity_add_edit_status'); ?></h6> -->
                        <h6 class="text-1000 mb-0">Estado de la Oportunidad</h6>
                     </div><span class="badge badge-phoenix badge-phoenix-primary"><?php echo (isset($opportunity) && $opportunity->status_name != '' ? $opportunity->status_name : '-') ?></span>
                  </div>
                  <?php if(!is_language_disabled()){ ?>
                     <div class="mb-1">
                        <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-estate"></span>
                        <h6 class="mb-0"><?php echo _l('localization_default_language'); ?></h6>
                        </div>
                        <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->default_language != '' ? ucfirst($opportunity->default_language) : _l('system_default_string')) ?></p>
                     </div>
                  <?php } ?>
                  <div class="mb-1">
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-file-check-alt"></span>
                     <h6 class="mb-0 text-1000"><?php echo _l('opportunity_add_edit_assigned'); ?></h6>
                     </div>
                     <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->assigned != 0 ? get_staff_full_name($opportunity->assigned) : '-') ?></p>
                  </div>
                  <div>
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-windsock"></span>
                     <h6 class="mb-0 text-1000"><?php echo _l('tags'); ?></h6>
                     </div>
                     <p class="mb-0 text-800">
                        <?php
                           if(isset($opportunity)){
                           $tags = get_tags_in($opportunity->id,'opportunity');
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
                        <h6 class="text-1000 mb-0"><?php echo _l('opportunities_dt_datecreated'); ?></h6>
                     </div>
                     <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->dateadded != '' ? '<span class="text-has-action" data-toggle="tooltip" data-title="'._dt($opportunity->dateadded).'">' . _df($opportunity->dateadded) .'</span>' : '-') ?></p>
                  </div>
                  <div class="mb-1">
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-clock"></span>
                        <h6 class="text-1000 mb-0"><?php echo _l('opportunities_dt_last_contact'); ?></h6>
                     </div>
                     <p class="mb-0 text-800"><?php echo (isset($opportunity) && $opportunity->lastcontact != '' ? '<span class="text-has-action" data-toggle="tooltip" data-title="'._dt($opportunity->lastcontact).'">' . _df($opportunity->lastcontact) .'</span>' : '-') ?></p>
                  </div>
                  <div class="mb-1">
                     <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-user-plus"></span>
                        <h6 class="text-1000 mb-0"><?php echo _l('opportunity_public'); ?></h6>
                     </div>
                     <p class="mb-0 text-800">
                        <?php if(isset($opportunity)){
                        if($opportunity->is_public == 1){
                           echo _l('opportunity_is_public_yes');
                        } else {
                           echo _l('opportunity_is_public_no');
                        }
                        } else {
                        echo '-';
                        }
                        ?>
                     </p>
                  </div>
                  <?php if(isset($opportunity) && $opportunity->from_form_id != 0){ ?>
                     <div class="mb-1">
                        <div class="d-flex align-items-center mb-1"><span class="me-1 uil uil-clock"></span>
                           <h6 class="text-1000 mb-0"><?php echo _l('web_to_opportunity_form'); ?></h6>
                        </div>
                        <p class="mb-0 text-800"><?php echo $opportunity->form_data->name; ?></p>
                     </div>
                  <?php } ?>
               </div>
            </div>
         </div>
         <div class="col-md-4 col-xs-12 opportunity-information-col">
            <?php if(total_rows(db_prefix().'customfields',array('fieldto'=>'opportunities','active'=>1)) > 0 && isset($opportunity)){ ?>
            <div class="opportunity-info-heading">
               <h4 class="no-margin font-medium-xs bold">
                  <?php echo _l('custom_fields'); ?>
               </h4>
            </div>
            <?php
            $custom_fields = get_custom_fields('opportunities');
            foreach ($custom_fields as $field) {
                $value = get_custom_field_value($opportunity->id, $field['id'], 'opportunities'); ?>
                <p class="text-muted opportunity-field-heading no-mtop"><?php echo $field['name']; ?></p>
                <p class="bold font-medium-xs"><?php echo ($value != '' ? $value : '-') ?></p>
            <?php } ?>
            <?php } ?>
         </div>
         <div class="clearfix"></div>
         <div class="col-md-12">
            <p class="text-muted opportunity-field-heading fs--1 fw-bold"><?php echo _l('opportunity_description'); ?></p>
            <p class="bold font-medium-xs fs--1"><?php echo (isset($opportunity) && $opportunity->description != '' ? $opportunity->description : '-') ?></p>
         </div>
      </div>
      <div class="clearfix"></div>
      <div class="row opportunity-edit<?php if(isset($opportunity)){echo ' hide';} ?>">
         <div class="col-md-4">
          <?php
            $selected = '';
            if(isset($opportunity)){
              $selected = $opportunity->status;
            } else if(isset($status_id)){
              $selected = $status_id;
            }
            echo render_opportunities_status_select($statuses, $selected,'opportunity_add_edit_status');
          ?>
         </div>
         <div class="col-md-4">
            <?php
               $selected = (isset($opportunity) ? $opportunity->source : get_option('opportunities_default_source'));
               echo render_opportunities_source_select($sources, $selected,'opportunity_add_edit_source');
            ?>
         </div>

         <div class="col-md-4">
            <?php
               $assigned_attrs = array();
               $selected = (isset($opportunity) ? $opportunity->assigned : get_staff_user_id());
               if(isset($opportunity)
                  && $opportunity->assigned == get_staff_user_id()
                  && $opportunity->addedfrom != get_staff_user_id()
                  && !is_admin($opportunity->assigned)
                  && !has_permission('opportunities','','view')
               ){
                 $assigned_attrs['disabled'] = true;
               }
               echo render_select('assigned',$members,array('staffid',array('firstname','lastname')),'opportunity_add_edit_assigned',$selected,$assigned_attrs); ?>
         </div>
         <div class="clearfix"></div>
            <hr class="mtop5 mbot10" />
             <div class="col-md-12">
                  <div class="form-group no-mbot" id="inputTagsWrapper">
                     <label for="tags" class="control-label"><i class="fa fa-tag" aria-hidden="true"></i> <?php echo _l('tags'); ?></label>
                     <input type="text" class="tagsinput" id="tags" name="tags" value="<?php echo (isset($opportunity) ? prep_tags_input(get_tags_in($opportunity->id,'opportunity')) : ''); ?>" data-role="tagsinput">
                  </div>
               </div>
         <div class="clearfix"></div>
         <hr class="no-mtop mbot15" />

         <div class="col-md-6">

             <div class="f_oppo_client_id">
               <div class="form-group select-placeholder">
                  <label for="clientid" class="form-label"><?php echo _l('invoice_select_customer'); ?></label>
                  <select id="clientid" name="clientid" data-live-search="true" data-width="100%" class="ajax-search<?php if(isset($opportunity) && empty($opportunity->clientid)){echo ' customer-removed';} ?>" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                     <?php $selected = (isset($opportunity) ? $opportunity->client_id : '');
                     if($selected == ''){
                        $selected = (isset($customer_id) ? $customer_id: '');
                     }
                     if($selected != ''){
                        $rel_data = get_relation_data('customer',$selected);
                        $rel_val = get_relation_values($rel_data,'customer');
                        echo '<option value="'.$rel_val['id'].'" selected>'.$rel_val['name'].'</option>';
                     } ?>
                  </select>
               </div>
            </div>


            <?php $value = (isset($opportunity) ? $opportunity->title : ''); ?>
            <?php echo render_input('title','opportunity_title',$value); ?>

            <div class="form-group">
                <label for="opportunity_value"><?php echo _l('opportunity_value'); ?></label>
                <div class="input-group" data-toggle="tooltip" title="<?php echo _l('opportunity_value_tooltip'); ?>">
                    <input type="number" class="form-control" name="opportunity_value" value="<?php if(isset($opportunity)){echo $opportunity->opportunity_value; }?>">
                    <div class="input-group-text">
                      <?php echo $base_currency->symbol; ?>
                    </div>
                </div>
               </label>
            </div>

            <?php $value = (isset($opportunity) ? $opportunity->company : ''); ?>
            <?php echo render_input('company','opportunity_company',$value); ?>

            <?php $value = (isset($opportunity) ? $opportunity->email : ''); ?>
            <?php echo render_input('email','opportunity_add_edit_email',$value); ?>
           <?php if((isset($opportunity) && empty($opportunity->website)) || !isset($opportunity)){
                 $value = (isset($opportunity) ? $opportunity->website : '');
                 echo render_input('website','opportunity_website',$value);
              } else { ?>
              <div class="form-group">
               <label for="website"><?php echo _l('opportunity_website'); ?></label>
               <div class="input-group">
                  <input type="text" name="website" id="website" value="<?php echo $opportunity->website; ?>" class="form-control">
                  <div class="input-group-addon">
                     <span>
                      <a href="<?php echo maybe_add_http($opportunity->website); ?>" target="_blank" tabindex="-1">
                        <i class="fa fa-globe"></i>
                      </a>
                    </span>
                  </div>
               </div>
            </div>
            <?php }
            $value = (isset($opportunity) ? $opportunity->phonenumber : ''); ?>
            <?php echo render_input('phonenumber','opportunity_add_edit_phonenumber',$value); ?>


         </div>
         <div class="col-md-6">
            <?php $value = (isset($opportunity) ? $opportunity->address : ''); ?>
            <?php echo render_textarea('address','opportunity_address',$value,array('rows'=>1,'style'=>'height:36px;font-size:100%;')); ?>
            <?php $value = (isset($opportunity) ? $opportunity->city : ''); ?>
            <?php echo render_input('city','opportunity_city',$value); ?>
            <!-- <?php $value = (isset($opportunity) ? $opportunity->state : ''); ?> -->
            <!-- <?php echo render_input('state','opportunity_state',$value); ?> -->


            <?php
               $states= get_all_states();
               $customer_default_state = get_option('customer_default_state');
               $selected =( isset($opportunity) ? $opportunity->state_id : $customer_default_state);
               echo render_select( 'state_id',$states,array('id',array('name')), 'Departamento', $selected,array('data-none-selected-text'=>_l('dropdown_non_selected_tex')));
               ?>

            <?php
               $countries= get_all_countries();
               $customer_default_country = get_option('customer_default_country');
               $selected =( isset($opportunity) ? $opportunity->country : $customer_default_country);
               echo render_select( 'country',$countries,array( 'country_id',array( 'short_name')), 'opportunity_country',$selected,array('data-none-selected-text'=>_l('dropdown_non_selected_tex')));
               ?>

            <?php $value = (isset($opportunity) ? $opportunity->zip : ''); ?>
            <?php echo render_input('zip','opportunity_zip',$value); ?>
            <?php if(!is_language_disabled()){ ?>
            <div class="form-group">
               <label for="default_language" class="control-label"><?php echo _l('localization_default_language'); ?></label>
               <select name="default_language" data-live-search="true" id="default_language" class="form-control selectpicker" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                  <option value=""><?php echo _l('system_default_string'); ?></option>
                  <?php foreach($this->app->get_available_languages() as $availableLanguage){
                     $selected = '';
                     if(isset($opportunity)){
                       if($opportunity->default_language == $availableLanguage){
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
            <?php $value = (isset($opportunity) ? $opportunity->description : ''); ?>
            <?php echo render_textarea('description','opportunity_description',$value); ?>
            <div class="row">
               <div class="col-md-12">
                  <?php if(!isset($opportunity)){ ?>
                  <div class="opportunity-select-date-contacted">
                     <?php echo render_datetime_input('custom_contact_date','opportunity_add_edit_datecontacted','',array('data-date-end-date'=>date('Y-m-d'))); ?>
                  </div>
                  <?php } else { ?>
                     <?php echo render_datetime_input('lastcontact','opportunities_dt_last_contact',_dt($opportunity->lastcontact),array('data-date-end-date'=>date('Y-m-d'))); ?>
                  <?php } ?>
                  <div class="checkbox-inline checkbox checkbox-primary<?php if(isset($opportunity)){echo ' hide';} ?><?php if(isset($opportunity) && (is_opportunity_creator($opportunity->id) || has_permission('opportunities','','edit'))){echo ' opportunity-edit';} ?>">
                    <input type="checkbox" name="is_public" 
                    <?php 
                        if(!isset($opportunity) || (isset($opportunity) && $opportunity->is_public == 1)){
                            echo 'checked';
                        }
                    ?> 
                    id="opportunity_public">
                <label for="opportunity_public"><?php echo _l('opportunity_public'); ?></label>
               </div>
                  <?php if(!isset($opportunity)){ ?>
                  <div class="checkbox-inline checkbox checkbox-primary">
                     <input type="checkbox" name="contacted_today" id="contacted_today">
                     <label for="contacted_today"><?php echo _l('opportunity_add_edit_contacted_today'); ?></label>
                  </div>
                <?php } ?>
               </div>
            </div>
         </div>
         <div class="col-md-12 mtop15">
            <?php $rel_id = (isset($opportunity) ? $opportunity->id : false); ?>
            <?php echo render_custom_fields('opportunities',$rel_id); ?>
         </div>
         <div class="clearfix"></div>
      </div>
   </div>
   <?php if(isset($opportunity)){ ?>
   <div class="opportunity-latest-activity opportunity-view">
      <div class="">
         <h4 class="no-margin fs--1 fw-bold"><?php echo _l('opportunity_latest_activity'); ?></h4>
      </div>
      <div id="opportunity-latest-activity" class="pleft5"></div>
   </div>
   <?php } ?>
   <?php if($opportunity_locked == false){ ?>
   <div class="opportunity-edit<?php if(isset($opportunity)){echo ' hide';} ?>">
      <hr />
      <button type="submit" class="btn btn-success pull-right opportunity-save-btn" id="opportunity-form-submit"><i class="fas fa-save me-1"></i><?php echo _l('submit'); ?></button>
      <button type="button" class="btn btn-default pull-right mright5" data-dismiss="modal"><?php echo _l('close'); ?></button>
   </div>
   <?php } ?>
   <div class="clearfix"></div>
   <?php echo form_close(); ?>
</div>
<?php if(isset($opportunity) && $opportunity_locked == true){ ?>
<script>
  $(function() {
      // Set all fields to disabled if opportunity is locked
      $.each($('.opportunity-wrapper').find('input, select, textarea'), function() {
          $(this).attr('disabled', true);
          if($(this).is('select')) {
              $(this).selectpicker('refresh');
          }
      });
  });
</script>
<?php } ?>

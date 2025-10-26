<?php defined('BASEPATH') or exit('No direct script access allowed');
$lead_already_client_tooltip = '';
$lead_is_client = $lead['is_lead_client'] !== '0';
if ($lead_is_client) {
 $lead_already_client_tooltip = ' data-toggle="tooltip" title="' . _l('lead_have_client_profile') . '"';
}
if ($lead['status'] == $status['id']) { ?>
<li data-lead-id="<?php echo $lead['id']; ?>"<?php echo $lead_already_client_tooltip; ?> class="lead-kan-ban<?php if ($lead['assigned'] == get_staff_user_id()) {echo ' current-user-lead'; } ?><?php if($lead_is_client && get_option('lead_lock_after_convert_to_customer') == 1 && !is_admin()){echo ' not-sortable';} ?>">
   <div class="panel-body lead-body" >
      <div class="row">
         <div class="col-md-12 lead-name">
            <?php if ($lead['assigned'] != 0) { ?>
            <a href="<?php echo admin_url('profile/' . $lead['assigned']); ?>" data-placement="right" data-toggle="tooltip" title="<?php echo get_staff_full_name($lead['assigned']); ?>" class="pull-left mtop8 mright5">
               <?php echo staff_profile_image($lead['assigned'], array(
                  'staff-profile-image-xs'
                  )); ?></a>
                  <?php  } ?>
                  <a href="<?php echo admin_url('leads/index/'.$lead['id']); ?>" class="fw-bold fs--1" onclick="init_lead(<?php echo $lead['id']; ?>);return false;" class="pull-left">
                     <span class="inline-block mtop10 mbot10 "><span class="badge text-bg-primary me-1">#<?php echo $lead['id']; ?></span><?php echo $lead['lead_name']; ?> </span>
                  </a>
               </div>
               <div class="col-md-12 text-muted row mt-2">
                  <div class="col-12 col-sm-6 col-lg-12 mb-2">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-3 col-xl-3">
                        <h6 class="mb-0 me-0"><i class="far fa-file-alt me-1"></i>Fuente</h6>
                      </div>
                      <div class="col-auto col-lg-6 col-xl-7">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"> <span class="badge badge-phoenix badge-phoenix-noborder"> <?php echo $lead['source_name'];?></span></p>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-lg-12">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-3 col-xl-3">
                        <h6 class="mb-0 me-0"><i class="far fa-money-bill-alt"></i> Valor</h6>
                      </div>
                      <div class="col-auto col-lg-6 col-xl-7">
                         <?php $lead_value = $lead['lead_value'] != 0 ? app_format_money($lead['lead_value'], $base_currency->symbol) : '-'; ?>
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"> <span class="badge badge-phoenix badge-phoenix-noborder"> <?php echo $lead_value;?></span></p>
                      </div>
                    </div>
                  </div>
                  <!-- <p class="fs--1">Fuente:</p> -->
                  <!-- <p class="fs--1"> <span class="badge badge-phoenix badge-phoenix-secondary"> <?php echo $lead_value;?></span></p> -->
                  <!-- <small  class="text-dark fw-semi-bold fs--1"><?php echo _l('leads_canban_lead_value', $lead_value ); ?></small> -->
               </div>
               <!-- <div class="col-md-12 text-left text-muted mt-3">
                  <?php if(is_date($lead['lastcontact']) && $lead['lastcontact'] != '0000-00-00 00:00:00'){ ?>
                     <small class="text-dark fw-semi-bold fs--1">Ultimo contacto: <span class="fw-semi-bold ">
                        <span class="" data-bs-toggle="tooltip" data-title="Ultimo contacto <?php echo _dt($lead['lastcontact']); ?>">
                           <?php echo _df($lead['lastcontact'],false); ?>
                        </span>
                     </span>
                  </small><br />
                  <?php } ?>
                  <small class="text-dark fs--1 fw-semi-bold"><i class="far fa-calendar-plus me-1"></i>Creado: <span class="fw-semi-bold ">
                    <span class="" data-bs-toggle="tooltip" title="Creado <?php echo _dt($lead['dateadded']); ?>">
                       <?php echo _df($lead['dateadded'],false); ?>
                    </span>
                 </span>
              </small><br />
         </div> -->
            <?php if($lead['tags']){ ?>
            <div class="col-md-12 mt-2">
               <div class="mtop5 kanban-tags fs--1 ">
                  <?php echo render_tags($lead['tags']); ?>
               </div>
            </div>
            <?php } ?>
            <div class="row mt-3 ">
               <div class="col-md-8">
                  <p class="fs--1 text-muted mt-1"><i class="far fa-calendar-check me-1"></i> <?php echo _df($lead['lastcontact'],false); ?></p>
               </div>
               <div class="col-md-4 d-flex justify-content-end">
                  <?php hooks()->do_action('before_leads_kanban_card_icons', $lead); ?>
                  <span class="mright5 mtop5 inline-block text-muted fs--1" data-toggle="tooltip" data-placement="left" data-title="<?php echo _l('leads_canban_notes',$lead['total_notes']); ?>">
                     <i class="far fa-sticky-note"></i> <?php echo $lead['total_notes']; ?>
                  </span>
                  <span class="mtop5 inline-block text-muted fs--1 ms-2" data-placement="left" data-toggle="tooltip" data-title="<?php echo _l('lead_kan_ban_attachments',$lead['total_files']); ?>">
                     <i class="fa fa-paperclip"></i>
                     <?php echo $lead['total_files']; ?>
                  </span>
               </div>
            </div>
            <?php hooks()->do_action('after_leads_kanban_card_icons', $lead); ?>

         <a href="#" class="pull-right text-muted kan-ban-expand-top" onclick="slideToggle('#kan-ban-expand-<?php echo $lead['id']; ?>'); return false;">
            <i class="fa fa-expand" aria-hidden="true"></i>
         </a>
         <div class="clearfix no-margin"></div>
          <div id="kan-ban-expand-<?php echo $lead['id']; ?>" class="padding-10" style="display:none;">
            <div class="clearfix"></div>
            <hr class="hr-10" />
            <p class="text-muted lead-field-heading"><?php echo _l('lead_title'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['title'] != '' ? $lead['title'] : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_add_edit_email'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['email'] != '' ? '<a href="mailto:'.$lead['email'].'">' . $lead['email'].'</a>' : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_website'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['website'] != '' ? '<a href="'.maybe_add_http($lead['website']).'" target="_blank">' . $lead['website'].'</a>' : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_add_edit_phonenumber'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['phonenumber'] != '' ? '<a href="tel:'.$lead['phonenumber'].'">' . $lead['phonenumber'].'</a>' : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_company'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['company'] != '' ? $lead['company'] : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_address'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['address'] != '' ? $lead['address'] : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_city'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['city'] != '' ? $lead['city'] : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_state'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['state'] != '' ? $lead['state'] : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_country'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['country'] != 0 ? get_country($lead['country'])->short_name : '-') ?></p>
            <p class="text-muted lead-field-heading"><?php echo _l('lead_zip'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($lead['zip'] != '' ? $lead['zip'] : '-') ?></p>
          </div>
      </div>
   </div>
</li>
<?php }

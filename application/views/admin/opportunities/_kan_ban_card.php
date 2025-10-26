<?php defined('BASEPATH') or exit('No direct script access allowed');
$opportunity_already_client_tooltip = '';
$opportunity_is_client = $opportunity['is_opportunity_client'] !== '0';
if ($opportunity_is_client) {
 $opportunity_already_client_tooltip = ' data-toggle="tooltip" title="' . _l('opportunity_have_client_profile') . '"';
}
if ($opportunity['status'] == $status['id']) { ?>
<li data-opportunity-id="<?php echo $opportunity['id']; ?>"<?php echo $opportunity_already_client_tooltip; ?> class="opportunity-kan-ban<?php if ($opportunity['assigned'] == get_staff_user_id()) {echo ' current-user-opportunity'; } ?><?php if($opportunity_is_client && get_option('opportunity_lock_after_convert_to_customer') == 1 && !is_admin()){echo ' not-sortable';} ?>">
   <div class="panel-body opportunity-body" >
      <div class="row">
         <div class="col-md-12 opportunity-name">
            <?php if ($opportunity['assigned'] != 0) { ?>
            <a href="<?php echo admin_url('profile/' . $opportunity['assigned']); ?>" data-placement="right" data-toggle="tooltip" title="<?php echo get_staff_full_name($opportunity['assigned']); ?>" class="pull-left mtop8 mright5">
               <?php echo staff_profile_image($opportunity['assigned'], array(
                  'staff-profile-image-xs'
                  )); ?></a>
                  <?php  } ?>
                  <a href="<?php echo admin_url('opportunities/index/'.$opportunity['id']); ?>" class="fw-bold fs--1" onclick="init_opportunity(<?php echo $opportunity['id']; ?>);return false;" class="pull-left">
                     <span class="inline-block mtop10 mbot10 "><span class="badge text-bg-primary me-1">#<?php echo $opportunity['id']; ?></span><?php echo $opportunity['title']; ?> </span>
                  </a>
               </div>
               <div class="col-md-12 text-muted row mt-2">
                  <div class="col-12 col-sm-6 col-lg-12 mb-2">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-3 col-xl-3">
                        <h6 class="mb-0 me-0"><i class="far fa-user me-1"></i>Nombre</h6>
                      </div>
                      <div class="col-auto col-lg-6 col-xl-7">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"> <span class="badge badge-phoenix badge-phoenix-noborder"> <?php echo $opportunity['company'];?> </span></p>
                     </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-lg-12 mb-2">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-3 col-xl-3">
                        <h6 class="mb-0 me-0"><i class="far fa-file-alt me-1"></i>Fuente</h6>
                      </div>
                      <div class="col-auto col-lg-6 col-xl-7">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"> <span class="badge badge-phoenix badge-phoenix-noborder"> <?php echo $opportunity['source_name'];?></span></p>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-lg-12">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-3 col-xl-3">
                        <h6 class="mb-0 me-0"><i class="far fa-money-bill-alt"></i> Valor</h6>
                      </div>
                      <div class="col-auto col-lg-6 col-xl-7">
                         <?php $opportunity_value = $opportunity['opportunity_value'] != 0 ? app_format_money($opportunity['opportunity_value'], $base_currency->symbol) : '-'; ?>
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"> <span class="badge badge-phoenix badge-phoenix-noborder"> <?php echo $opportunity_value;?></span></p>
                      </div>
                    </div>
                  </div>
                  <!-- <p class="fs--1">Fuente:</p> -->
                  <!-- <p class="fs--1"> <span class="badge badge-phoenix badge-phoenix-secondary"> <?php echo $opportunity_value;?></span></p> -->
                  <!-- <small  class="text-dark fw-semi-bold fs--1"><?php echo _l('opportunities_canban_opportunity_value', $opportunity_value ); ?></small> -->
               </div>
               <!-- <div class="col-md-12 text-left text-muted mt-3">
                  <?php if(is_date($opportunity['lastcontact']) && $opportunity['lastcontact'] != '0000-00-00 00:00:00'){ ?>
                     <small class="text-dark fw-semi-bold fs--1">Ultimo contacto: <span class="fw-semi-bold ">
                        <span class="" data-bs-toggle="tooltip" data-title="Ultimo contacto <?php echo _dt($opportunity['lastcontact']); ?>">
                           <?php echo _df($opportunity['lastcontact'],false); ?>
                        </span>
                     </span>
                  </small><br />
                  <?php } ?>
                  <small class="text-dark fs--1 fw-semi-bold"><i class="far fa-calendar-plus me-1"></i>Creado: <span class="fw-semi-bold ">
                    <span class="" data-bs-toggle="tooltip" title="Creado <?php echo _dt($opportunity['dateadded']); ?>">
                       <?php echo _df($opportunity['dateadded'],false); ?>
                    </span>
                 </span>
              </small><br />
         </div> -->
            <?php if($opportunity['tags']){ ?>
            <div class="col-md-12 mt-2">
               <div class="mtop5 kanban-tags fs--1 ">
                  <?php echo render_tags($opportunity['tags']); ?>
               </div>
            </div>
            <?php } ?>
            <div class="row mt-3 ">
               <div class="col-md-8">
                  <p class="fs--1 text-muted mt-1"><i class="far fa-calendar-check me-1"></i> <?php echo _df($opportunity['lastcontact'],false); ?></p>
               </div>
               <div class="col-md-4 d-flex justify-content-end">
                  <?php hooks()->do_action('before_opportunities_kanban_card_icons', $opportunity); ?>
                  <span class="mright5 mtop5 inline-block text-muted fs--1" data-toggle="tooltip" data-placement="left" data-title="<?php echo _l('opportunities_canban_notes',$opportunity['total_notes']); ?>">
                     <i class="far fa-sticky-note"></i> <?php echo $opportunity['total_notes']; ?>
                  </span>
                  <span class="mtop5 inline-block text-muted fs--1 ms-2" data-placement="left" data-toggle="tooltip" data-title="<?php echo _l('opportunity_kan_ban_attachments',$opportunity['total_files']); ?>">
                     <i class="fa fa-paperclip"></i>
                     <?php echo $opportunity['total_files']; ?>
                  </span>
               </div>
            </div>
            <?php hooks()->do_action('after_opportunities_kanban_card_icons', $opportunity); ?>

         <a href="#" class="pull-right text-muted kan-ban-expand-top" onclick="slideToggle('#kan-ban-expand-<?php echo $opportunity['id']; ?>'); return false;">
            <i class="fa fa-expand" aria-hidden="true"></i>
         </a>
         <div class="clearfix no-margin"></div>
          <div id="kan-ban-expand-<?php echo $opportunity['id']; ?>" class="padding-10" style="display:none;">
            <div class="clearfix"></div>
            <hr class="hr-10" />
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_title'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['title'] != '' ? $opportunity['title'] : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_add_edit_email'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['email'] != '' ? '<a href="mailto:'.$opportunity['email'].'">' . $opportunity['email'].'</a>' : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_website'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['website'] != '' ? '<a href="'.maybe_add_http($opportunity['website']).'" target="_blank">' . $opportunity['website'].'</a>' : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_add_edit_phonenumber'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['phonenumber'] != '' ? '<a href="tel:'.$opportunity['phonenumber'].'">' . $opportunity['phonenumber'].'</a>' : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_company'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['company'] != '' ? $opportunity['company'] : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_address'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['address'] != '' ? $opportunity['address'] : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_city'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['city'] != '' ? $opportunity['city'] : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_state'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['state'] != '' ? $opportunity['state'] : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_country'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['country'] != 0 ? get_country($opportunity['country'])->short_name : '-') ?></p>
            <p class="text-muted opportunity-field-heading"><?php echo _l('opportunity_zip'); ?></p>
            <p class="bold font-medium-xs"><?php echo ($opportunity['zip'] != '' ? $opportunity['zip'] : '-') ?></p>
          </div>
      </div>
   </div>
</li>
<?php }

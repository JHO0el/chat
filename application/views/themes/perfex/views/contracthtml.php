<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="col-md-10 offset-md-1 pt-5">
   <div class="row">
      <div class="col-md-3">
         <div class="mb-4">
            <div class="contract-html-logo">
               <div class="row">
                  <div class="col-md-9">
                     <?php echo company_profile_image(get_staff_company_id(), array('img','img-responsive','staff-profile-image-thumb'),'thumb', ['style'=>'width:160px']); ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="clearfix"></div>
   </div>
   <div class="top ">
      <div class="container preview-sticky-container ps-0">
         <div class="row">
            <div class="col-md-8 mb-3 ">
               <h4 class="pull-left no-mtop contract-html-subject"><?php echo $contract->subject; ?><br />
                  <small><?php echo $contract->type_name; ?></small>
               </h4>
               <div class="visible-xs">
                  <div class="clearfix"></div>
               </div>
               <div class="d-flex gap-3 mt-3">
                  <div>
                     <?php if($contract->signed == 0 && $contract->marked_as_signed == 0) { ?>
                     <button type="submit" id="accept_action" class="btn btn-primary pull-right action-button"><?php echo _l('e_signature_sign'); ?></button>
                     <?php } else { ?>
                     <span class="success-bg content-view-status contract-html-is-signed"><?php echo _l('is_signed'); ?></span>
                     <?php } ?>
                  </div>
                  <div>
                     <?php echo form_open($this->uri->uri_string()); ?>
                     <button type="submit" class="btn btn-phoenix-secondary pull-right action-button mright5 contract-html-pdf">
                     <i class="fas fa-file-pdf"></i> <?php echo _l('clients_invoice_html_btn_download'); ?></button>
                     <?php echo form_hidden('action','contract_pdf'); ?>
                     <?php echo form_close(); ?>
                     <?php if(is_client_logged_in() && has_contact_permission('contracts')){ ?>
                     <a href="<?php echo site_url('clients/contracts/'); ?>" class="btn btn-default mright5 pull-right action-button go-to-portal">
                     <?php echo _l('client_go_to_dashboard'); ?>
                     </a>
                     <?php } ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="row mb-10">
   <div class="col-md-7 offset-md-1 mb-3">
      <div class="panel_s mtop20">
         <div class="panel-body card p-4 tc-content padding-30 contract-html-content">
            <?php echo $contract->content; ?>
         </div>
      </div>
   </div>
   <div class="col-md-3 contract-right">
      <div class="inner mtop20 contract-html-tabs card p-3">
         <ul class="nav nav-tabs space nav-tabs-flat mbot15 " role="tablist">
            <li role="presentation" class="<?php if(!$this->input->get('tab') || $this->input->get('tab') === 'summary'){echo 'active';} ?>">
               <a href="#summary" aria-controls="summary" role="tab" data-toggle="tab" class="fs--1">
               <i class="fas fa-file-text" aria-hidden="true"></i> <?php echo _l('summary'); ?></a>
            </li>
            <li role="presentation" class="<?php if($this->input->get('tab') === 'discussion'){echo 'active';} ?>">
               <a href="#discussion" class="fs--1" aria-controls="discussion" role="tab" data-toggle="tab" class="fs-0">
               <i class="fas fa-comment" aria-hidden="true"></i> <?php echo _l('discussion'); ?>
               </a>
            </li>
         </ul>
         <div class="tab-content">
            <div role="tabpanel" class="tab-pane<?php if(!$this->input->get('tab') || $this->input->get('tab') === 'summary'){echo ' active';} ?>" id="summary">
               <address class="contract-html-company-info fs--1">
                  <?php echo format_organization_info(); ?>
               </address>
               <div class="row mtop20">
                  <?php if($contract->contract_value != 0){ ?>
                  <div class="col-md-12 contract-value mb-3">
                     <h4 class="fw-bold  fs-0 mbot30">
                        <?php echo _l('contract_value'); ?>:
                        <?php echo app_format_money($contract->contract_value, get_base_currency()); ?>
                     </h4>
                  </div>
                  <?php } ?>
                  <div class="col-md-5 text-muted contract-number fs--1 mt-2">
                     # <?php echo _l('contract_number'); ?>
                  </div>
                  <div class="col-md-7 contract-number fs--1 mt-2">
                     <?php echo $contract->id; ?>
                  </div>
                  <div class="col-md-5 text-muted contract-start-date fs--1 mt-2">
                     <?php echo _l('contract_start_date'); ?>
                  </div>
                  <div class="col-md-7 contract-start-date fs--1 mt-2">
                     <?php echo _d($contract->datestart); ?>
                  </div>
                  <?php if(!empty($contract->dateend)){ ?>
                  <div class="col-md-5 text-muted contract-end-date fs--1 mt-2">
                     <?php echo _l('contract_end_date'); ?>
                  </div>
                  <div class="col-md-7 contract-end-date fs--1 mt-2">
                     <?php echo _d($contract->dateend); ?>
                  </div>
                  <?php } ?>
                  <?php if(!empty($contract->type_name)){ ?>
                  <div class="col-md-5 text-muted contract-type fs--1">
                     <?php echo _l('contract_type'); ?>
                  </div>
                  <div class="col-md-7 contract-type fs--1">
                     <?php echo $contract->type_name; ?>
                  </div>
                  <?php } ?>
                  <?php if($contract->signed == 1){ ?>
                  <div class="col-md-5 text-muted contract-type fs--1">
                     <?php echo _l('date_signed'); ?>
                  </div>
                  <div class="col-md-7 contract-type fs--1">
                     <?php echo _dt($contract->acceptance_date); ?>
                  </div>
                  <?php } ?>
               </div>
               <?php if(count($contract->attachments) > 0){ ?>
               <div class="contract-attachments">
                  <div class="clearfix"></div>
                  <hr />
                  <p class="fw-bold mbot15 fs--1"><?php echo _l('contract_files'); ?></p>
                  <?php foreach($contract->attachments as $attachment){
                     $attachment_url = site_url('download/file/contract/'.$attachment['attachment_key']);
                     if(!empty($attachment['external'])){
                      $attachment_url = $attachment['external_link'];
                     }
                     ?>
                  <div class="col-md-12 row mbot15">
                     <div class="pull-left fs--1"><i class="<?php echo get_mime_class($attachment['filetype']); ?>"></i></div>
                     <a href="<?php echo $attachment_url; ?>" class="fs--1"><?php echo $attachment['file_name']; ?></a>
                  </div>
                  <?php } ?>
               </div>
               <?php } ?>
               <?php if($contract->signed == 1){ ?>
               <div class="row mtop20">
                  <div class="col-md-12 contract-value">
                     <h4 class="fw-bold mbot30 fs--1">
                        <?php echo _l('signature'); ?>
                     </h4>
                  </div>
                  <div class="col-md-5 text-muted contract-signed-by fs--1">
                     <?php echo _l('contract_signed_by'); ?>
                  </div>
                  <div class="col-md-7 contract-contract-signed-by fs--1">
                     <?php echo "{$contract->acceptance_firstname} {$contract->acceptance_lastname}"; ?>
                  </div>

                  <div class="col-md-5 text-muted contract-signed-by fs--1">
                     <?php echo _l('contract_signed_date'); ?>
                  </div>
                  <div class="col-md-7 contract-contract-signed-by fs--1">
                     <?php echo _d(explode(' ', $contract->acceptance_date)[0]); ?>
                  </div>

                  <div class="col-md-5 text-muted contract-signed-by fs--1">
                     <?php echo _l('contract_signed_ip'); ?>
                  </div>
                  <div class="col-md-7 contract-contract-signed-by fs--1">
                     <?php echo $contract->acceptance_ip; ?>
                  </div>
               </div>
               <?php } ?>
            </div>
            <div role="tabpanel" class="tab-pane<?php if($this->input->get('tab') === 'discussion'){echo ' active';} ?>" id="discussion">
               <?php echo form_open($this->uri->uri_string());?>
                  <div class="contract-comment">
                     <textarea name="content" rows="4" class="form-control mt-3"></textarea>
                     <button type="submit" class="btn btn-success mt-2 f-right" data-loading-text="<?php echo _l('wait_text'); ?>"><i class="fas fa-plus me-1"></i><?php echo _l('proposal_add_comment'); ?></button>
                     <?php echo form_hidden('action','contract_comment'); ?>
                  </div>
               <?php echo form_close(); ?>
               <div class="clearfix"></div>
               <?php
                  $proposal_comments = '';
                  foreach ($comments as $comment) {
                     $proposal_comments .= '<div class="proposal_comment mt-3 mbot20" data-commentid="' . $comment['id'] . '">';

                     $proposal_comments .= '<div class="media">';

                     $proposal_comments .= '<div class="media-body valign-middle">';

                     $proposal_comments .= '<div class="d-flex align-items-center mtop5 fw-semibold fs--1">';

                     if ($comment['staffid'] != 0) {
                        $proposal_comments .= staff_profile_image($comment['staffid'], array(
                              'staff-profile-image-small', // Clase para imagen pequeña y redonda
                              'media-object img-circle pull-left me-2' // Clases adicionales para el estilo
                        ));
                     }
                     $proposal_comments .= '';
                     if ($comment['staffid'] != 0) {
                           $proposal_comments .= get_staff_full_name($comment['staffid']);
                     } else {
                           $proposal_comments .= _l('is_customer_indicator');
                     }
                     $proposal_comments .= '';
                     $proposal_comments .= ' <small class="mtop10  fw-light fs--2 text-muted ms-2"> ' . ' '.time_ago($comment['dateadded']) . '</small>';
                     $proposal_comments .= '</div>';

                     $proposal_comments .= '<p class="mtop10 fs--1 ms-7 fw-normal">' . check_for_links($comment['content']) . '</p>';

                     $proposal_comments .= '</div>';
                     $proposal_comments .= '</div>';
                  }
                  echo $proposal_comments; ?>
            </div>
         </div>
      </div>
   </div>
</div>
<?php
   get_template_part('identity_confirmation_form', array('formData' => form_hidden('action', 'sign_contract')));
   ?>
<script>
   $(function(){
      new Sticky('[data-sticky]');
      $(".contract-left table").wrap("<div class='table-responsive'></div>");
         // Create lightbox for contract content images
         $('.contract-html-content img').wrap( function(){ return '<a href="' + $(this).attr('src') + '" data-lightbox="contract"></a>'; });
      })
</script>

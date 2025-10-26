<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
   <div class="col-md-8 offset-md-2 pt-4">
      <div id="proposal-wrapper">
         <?php
            ob_start();
            $items = get_items_table_data($proposal, 'proposal')
            ->add_table_class('no-margin')
            ->set_headings('estimate');

            echo $items->table();
            ?>
         <div class="row mtop15">
            <div class="col-md-6 offset-md-6">
               <table class="table text-right">
                  <tbody>
                     <tr id="subtotal">
                        <td><span class="fw-bold"><?php echo _l('estimate_subtotal'); ?></span>
                        </td>
                        <td class="subtotal">
                           <?php echo app_format_money($proposal->subtotal, $proposal->currency_name); ?>
                        </td>
                     </tr>
                     <?php if(is_sale_discount_applied($proposal)){ ?>
                     <tr>
                        <td>
                           <span class="fw-bold"><?php echo _l('estimate_discount'); ?>
                           <?php if(is_sale_discount($proposal,'percent')){ ?>
                           (<?php echo app_format_number($proposal->discount_percent,true); ?>%)
                           <?php } ?></span>
                        </td>
                        <td class="discount">
                           <?php echo '-' . app_format_money($proposal->discount_total, $proposal->currency_name); ?>
                        </td>
                     </tr>
                     <?php } ?>
                     <?php
                        foreach($items->taxes() as $tax){
                        echo '<tr class="tax-area"><td class="fw-bold">'.$tax['taxname'].' ('.app_format_number($tax['taxrate']).'%)</td><td>'.app_format_money($tax['total_tax'], $proposal->currency_name).'</td></tr>';
                        }
                        ?>
                     <?php if((int)$proposal->adjustment != 0){ ?>
                     <tr>
                        <td>
                           <span class="fw-bold"><?php echo _l('estimate_adjustment'); ?></span>
                        </td>
                        <td class="adjustment">
                           <?php echo app_format_money($proposal->adjustment, $proposal->currency_name); ?>
                        </td>
                     </tr>
                     <?php } ?>
                     <tr>
                        <td><span class="fw-bold"><?php echo _l('estimate_total'); ?></span>
                        </td>
                        <td class="total">
                           <?php echo app_format_money($proposal->total, $proposal->currency_name); ?>
                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <?php
            if(get_option('total_to_words_enabled') == 1){ ?>
         <div class="col-md-12 text-center proposal-html-total-to-words">
            <p class="fw-bold"><?php echo  _l('num_word').': '.$this->numberword->convert($proposal->total,$proposal->currency_name); ?></p>
         </div>
         <?php }
            $items = ob_get_contents();
            ob_end_clean();
            $proposal->content = str_replace('{proposal_items}',$items,$proposal->content);
            ?>
         <div class="mtop15 preview-top-wrapper">
            <div class="row">
               <div class="col-md-3">
                  <div class="mbot30">
                     <div class="proposal-html-logo">
                        <?php echo company_profile_image(get_staff_company_id(), array('img','img-responsive','staff-profile-image-thumb'),'thumb', ['style'=>'width:130px']); ?>
                     </div>
                  </div>
               </div>
               <div class="clearfix"></div>
            </div>
            <div class="top">
               <div class="container">
                  <div class="row">
                     <div class="col-md-12 mt-4">
                        <div class="pull-left">
                           <h4 class="fw-bold no-mtop proposal-html-number fs-0"># <?php echo format_proposal_number($proposal->id); ?><br />
                              <small class="proposal-html-subject"><?php echo $proposal->subject; ?></small>
                           </h4>
                        </div>
                        <div class="visible-xs mb-3">
                           <div class="clearfix"></div>
                        </div>
                        <div class="d-flex mb-3 gap-2">
                           <?php if(($proposal->status != 2 && $proposal->status != 3)){
                              if(!empty($proposal->open_till) && date('Y-m-d',strtotime($proposal->open_till)) < date('Y-m-d')){
                              echo '<span class="badge badge-phoenix badge-phoenix-warning fs--1 content-view-status  mt-2" style="height:22px">'._l('proposal_expired').'</span>';
                              } else { ?>
                           <?php if($identity_confirmation_enabled == '1'){ ?>
                           <button type="button" id="accept_action" class="btn btn-primary pull-right action-button mleft5">
                           <i class="fas fa-save"></i> <?php echo _l('proposal_accept_info'); ?>
                           </button>
                           <?php } else { ?>
                           <?php echo form_open($this->uri->uri_string()); ?>
                           <button type="submit" data-loading-text="<?php echo _l('wait_text'); ?>" autocomplete="off" class="btn btn-primary pull-right action-button mleft5"><i class="fa fa-check"></i> <?php echo _l('proposal_accept_info'); ?></button>
                           <?php echo form_hidden('action','accept_proposal'); ?>
                           <?php echo form_close(); ?>
                           <?php } ?>
                           <?php echo form_open($this->uri->uri_string()); ?>
                           <button type="submit" data-loading-text="<?php echo _l('wait_text'); ?>" autocomplete="off" class="btn btn-phoenix-secondary pull-right action-button mleft5"><i class="fa fa-remove"></i> <?php echo _l('proposal_decline_info'); ?></button>
                           <?php echo form_hidden('action','decline_proposal'); ?>
                           <?php echo form_close(); ?>
                           <?php } ?>
                           <!-- end expired proposal -->
                           <?php } else {
                              if($proposal->status == 2){
                              echo '<span class="badge badge-phoenix badge-phoenix-danger fs--1 content-view-status mt-2" style="height:22px">'._l('proposal_status_declined').'</span>';
                              } else if($proposal->status == 3){
                              echo '<span class="badge badge-phoenix badge-phoenix-success fs--1 content-view-status mt-2" style="height:22px">'._l('proposal_status_accepted').'</span>';
                              }
                              } ?>
                           <?php echo form_open($this->uri->uri_string()); ?>
                           <button type="submit" class="btn btn-phoenix-secondary pull-right action-button mleft5"><i class="fas fa-file-pdf"></i> <?php echo _l('clients_invoice_html_btn_download'); ?></button>
                           <?php echo form_hidden('action','proposal_pdf'); ?>
                           <?php echo form_close(); ?>
                           <?php if(is_client_logged_in() && has_contact_permission('proposals')){ ?>
                           <a href="<?php echo site_url('clients/proposals/'); ?>" class="btn btn-default mleft5 pull-right action-button go-to-portal">
                           <?php echo _l('client_go_to_dashboard'); ?>
                           </a>
                           <?php } ?>
                        </div>
                        <div class="clearfix"></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-md-8 proposal-left mb-4">
               <div class="panel_s mtop20">
                  <div class="panel-body card p-4 proposal-content tc-content padding-30">
                     <?php echo $proposal->content; ?>
                  </div>
               </div>
            </div>
            <div class="col-md-4 proposal-right ">
               <div class="inner mtop20 proposal-html-tabs card p-4 mb-10">
                  <ul class="nav nav-tabs nav-tabs-flat space fs--1 mbot15" role="tablist">
                     <li role="presentation" class="<?php if(!$this->input->get('tab') || $this->input->get('tab') === 'summary'){echo 'active';} ?>">
                        <a href="#summary" aria-controls="summary" role="tab" data-toggle="tab">
                        <i class="fa fa-file-text-o" aria-hidden="true"></i> <?php echo _l('summary'); ?></a>
                     </li>
                     <?php if($proposal->allow_comments == 1){ ?>
                     <li role="presentation" class="<?php if($this->input->get('tab') === 'discussion'){echo 'active';} ?>">
                        <a href="#discussion" aria-controls="discussion" role="tab" data-toggle="tab">
                           <i class="fa fa-commenting-o" aria-hidden="true"></i> <?php echo _l('discussion'); ?>
                        </a>
                     </li>
                     <?php } ?>
                  </ul>
                  <div class="tab-content">
                     <div role="tabpanel" class="tab-pane<?php if(!$this->input->get('tab') || $this->input->get('tab') === 'summary'){echo ' active';} ?>" id="summary">
                        <address class="proposal-html-company-info">
                           <?php echo format_organization_info(); ?>
                        </address>
                        <hr />
                        <p class="fw-bold fs--1 proposal-html-information">
                           <?php echo _l('proposal_information'); ?>
                        </p>
                        <address class="no-margin proposal-html-info fs--1">
                           <?php echo format_proposal_info($proposal, 'html'); ?>
                        </address>
                        <div class="row mtop20">
                           <?php if($proposal->total != 0){ ?>
                           <div class="col-md-12 proposal-html-total">
                              <h4 class="fw-bold fs-0 mbot30"><?php echo _l('proposal_total_info',app_format_money($proposal->total, $proposal->currency_name)); ?></h4>
                           </div>
                           <?php } ?>
                           <div class="col-md-4 fs--1 mt-4 text-muted proposal-status">
                              <?php echo _l('proposal_status'); ?>
                           </div>
                           <div class="col-md-8 fs--1 mt-4 proposal-status">
                              <?php echo format_proposal_status($proposal->status,'', false); ?>
                           </div>
                           <div class="col-md-4 fs--1 text-muted proposal-date">
                              <?php echo _l('proposal_date'); ?>
                           </div>
                           <div class="col-md-8 fs--1 proposal-date">
                              <?php echo _d($proposal->date); ?>
                           </div>
                           <?php if(!empty($proposal->open_till)){ ?>
                           <div class="col-md-4 fs--1 text-muted proposal-open-till">
                              <?php echo _l('proposal_open_till'); ?>
                           </div>
                           <div class="col-md-8 fs--1 proposal-open-till">
                              <?php echo _d($proposal->open_till); ?>
                           </div>
                           <?php } ?>
                        </div>
                        <?php if(count($proposal->attachments) > 0 && $proposal->visible_attachments_to_customer_found == true){ ?>
                        <div class="proposal-attachments">
                           <hr />
                           <p class="fw-bold mbot15"><?php echo _l('proposal_files'); ?></p>
                           <?php foreach($proposal->attachments as $attachment){
                              if($attachment['visible_to_customer'] == 0){continue;}
                              $attachment_url = site_url('download/file/sales_attachment/'.$attachment['attachment_key']);
                              if(!empty($attachment['external'])){
                              $attachment_url = $attachment['external_link'];
                              }
                              ?>
                           <div class="col-md-12 row mbot15">
                              <div class="pull-left"><i class="<?php echo get_mime_class($attachment['filetype']); ?>"></i></div>
                              <a href="<?php echo $attachment_url; ?>"><?php echo $attachment['file_name']; ?></a>
                           </div>
                           <?php } ?>
                        </div>
                        <?php } ?>
                     </div>
                     <?php if($proposal->allow_comments == 1){ ?>
                     <div role="tabpanel" class="tab-pane<?php if($this->input->get('tab') === 'discussion'){echo ' active';} ?>" id="discussion">
                        <?php echo form_open($this->uri->uri_string()) ;?>
                        <div class="proposal-comment">
                           <textarea name="content" rows="4" class="form-control mt-4"></textarea>
                           <button type="submit" class="btn btn-success mt-3 f-right" data-loading-text="<?php echo _l('wait_text'); ?>"><?php echo _l('proposal_add_comment'); ?></button>
                           <?php echo form_hidden('action','proposal_comment'); ?>
                        </div>
                        <?php echo form_close(); ?>
                        <div class="clearfix"></div>
                        <?php
                           $proposal_comments = '';
                           foreach ($comments as $comment) {
                              // Inicia el contenedor del comentario
                              $proposal_comments .= '<div class="proposal_comment mt-3 mbot20" data-commentid="' . $comment['id'] . '">';

                              // Crea un contenedor flex para la imagen y el nombre
                              $proposal_comments .= '<div class="media">';

                              // Añade la imagen de perfil si el staffid no es 0


                              // Añade el cuerpo del comentario
                              $proposal_comments .= '<div class="media-body valign-middle">';

                              // Añade el nombre del staff o el indicador de cliente y la fecha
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

                              // Añade el contenido del comentario
                              $proposal_comments .= '<p class="mtop10 fs--1 ms-7 fw-normal">' . check_for_links($comment['content']) . '</p>';

                              // Cierra el contenedor del comentario
                              $proposal_comments .= '</div>';
                              $proposal_comments .= '</div>';
                          }
                           echo $proposal_comments; ?>
                     </div>
                     <?php } ?>
                  </div>
                  <div style="margin-top:80px;"></div>
               </div>
            </div>
         </div>
      </div>
</div>
<?php
   if($identity_confirmation_enabled == '1'){
        get_template_part('identity_confirmation_form',array('formData'=>form_hidden('action','accept_proposal')));
   }
   ?>
<script>
   $(function(){
     new Sticky('[data-sticky]');
     $(".proposal-left table").wrap("<div class='table-responsive'></div>");
         // Create lightbox for proposal content images
         $('.proposal-content img').wrap( function(){ return '<a href="' + $(this).attr('src') + '" data-lightbox="proposal"></a>'; });
     });
</script>
</div>

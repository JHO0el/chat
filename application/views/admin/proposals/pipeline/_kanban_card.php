<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if ($proposal['status'] == $status) { ?>
<li data-proposal-id="<?php echo $proposal['id']; ?>" class="<?php if($proposal['invoice_id'] != NULL || $proposal['estimate_id'] != NULL){echo 'not-sortable';} ?>">
   <div class="panel-body">
      <div class="row">
         <div class="col-md-12">
            <h4 class="bold pipeline-heading">
               <a href="<?php echo admin_url('proposals/list_proposals/'.$proposal['id']); ?>" class="fw-bold fs--1" data-toggle="tooltip" data-title="<?php echo $proposal['subject']; ?>" onclick="proposal_pipeline_open(<?php echo $proposal['id']; ?>); return false;"><?php echo format_proposal_number($proposal['id']); ?></a>
               <?php if(has_permission('estimates','','edit')){ ?>
               <a href="<?php echo admin_url('proposals/proposal/'.$proposal['id']); ?>" target="_blank" class="pull-right"><small><i class="fas fa-pencil-alt" aria-hidden="true"></i></small></a>
               <?php } ?>
            </h4>
            <span class="mbot10 inline-block full-width">
            <?php
               if($proposal['rel_type'] == 'lead'){
                 echo '<a href="'.admin_url('leads/index/'.$proposal['rel_id']).'" class="fw-bold fs--1" onclick="init_lead('.$proposal['rel_id'].'); return false;" data-toggle="tooltip" data-title="'._l('lead').'"><i class="far fa-address-book me-1 fs--1"></i>' .$proposal['proposal_to'].'</a><br />';
               } else if($proposal['rel_type'] == 'customer'){
                 echo '<a href="'.admin_url('clients/client/'.$proposal['rel_id']).'" class="fw-bold fs--1" data-toggle="tooltip" data-title="'._l('client').'"><i class="far fa-address-book me-1 fs--1"></i>' .$proposal['proposal_to'].'</a><br />';
               }
               ?>
            </span>
         </div>
         <div class="col-md-12">
            <div class="row">
                  <?php if($proposal['total'] != 0){?>
                  <div class="col-12 col-sm-6 col-lg-12 mt-1">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-4 col-xl-4">
                        <h6 class="me-3"><?php echo _l('proposal_total')?></h6>
                      </div>
                      <div class="col-auto col-lg-8 col-xl-8">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"><?php echo  app_format_money($proposal['total'], get_currency($proposal['currency'])); ?></p>
                      </div>
                    </div>
                  </div>
                  <?php } ?>
                  <div class="col-12 col-sm-6 col-lg-12 mt-3">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-4 col-xl-4">
                        <p class="me-3 fs--1 p-0 m-0 fw-semi-bold"><i class="far fa-calendar-plus me-1"></i><?php echo _l('proposal_date')?></p>
                      </div>
                      <div class="col-auto col-lg-8 col-xl-8">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"><?php echo _df($proposal['date'],false); ?></p>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-lg-12 ">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-4 col-xl-4">
                        <p class="me-3 fs--1 p-0 m-0 fw-semi-bold"><i class="far fa-calendar-minus me-1"></i><?php echo _l('proposal_open_till')?></p>
                      </div>
                      <div class="col-auto col-lg-8 col-xl-8">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"><?php echo _df($proposal['open_till'],false); ?></p>
                      </div>
                    </div>
                  </div>

               <!-- <div class="col-md-8">
                  <?php if($proposal['total'] != 0){
                     ?>
                  <span class="bold"><?php echo _l('proposal_total'); ?>:
                     <?php echo app_format_money($proposal['total'], get_currency($proposal['currency'])); ?>
                  </span>
                  <br />
                  <?php } ?>
                  <?php echo _l('proposal_date'); ?>: <?php echo _d($proposal['date']); ?>
                  <?php if(is_date($proposal['open_till'])){ ?>
                  <br />
                  <?php echo _l('proposal_open_till'); ?>: <?php echo _d($proposal['open_till']); ?>
                  <?php } ?>
                  <br />
               </div> -->
               <div class="col-md-12 text-right  mt-3">
               <!-- <i class="fa fa-comments" aria-hidden="true"></i> -->
                  <small class="pull-right text-muted fs--1 "><i class="far fa-comment-alt me-1"></i><?php echo total_rows(db_prefix().'proposal_comments', array(
                     'proposalid' => $proposal['id']
                     )); ?></small>
               </div>
               <?php $tags = get_tags_in($proposal['id'],'proposal');
                  if(count($tags) > 0){ ?>
               <div class="col-md-12 ">
                  <div class="mtop5 kanban-tags pull-right">
                     <?php echo render_tags($tags); ?>
                  </div>
               </div>
               <?php } ?>
            </div>
         </div>
      </div>
   </div>
</li>
<?php } ?>

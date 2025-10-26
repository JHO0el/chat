<?php defined('BASEPATH') or exit('No direct script access allowed');
   if ($estimate['status'] == $status) { ?>
<li data-estimate-id="<?php echo $estimate['id']; ?>" class="<?php if($estimate['invoiceid'] != NULL){echo 'not-sortable';} ?>">
   <div class="panel-body">
      <div class="row">
         <div class="col-md-12">
            <h4 class="fw-bold pipeline-heading">
               <a class="fw-fw-bold fs--0" href="<?php echo admin_url('estimates/list_estimates/'.$estimate['id']); ?>" onclick="estimate_pipeline_open(<?php echo $estimate['id']; ?>); return false;"><?php echo format_estimate_number($estimate['id']); ?></a>
               <?php if(has_permission('estimates','','edit')){ ?>
               <a href="<?php echo admin_url('estimates/estimate/'.$estimate['id']); ?>"  target="_blank" class="pull-right"><small><i class="far fa-edit fs--0" aria-hidden="true"></i></small></a>
               <?php } ?>
            </h4>
            <span class="inline-block full-width mbot10">
            <a href="<?php echo admin_url('clients/client/'.$estimate['clientid']); ?>" target="_blank" class="fs--1 fw-bold" >
            <?php echo $estimate['company']; ?>
            </a>
            </span>
         </div>
         <div class="col-md-12">
            <div class="row">
                  <div class="col-12 col-sm-6 col-lg-12 mt-1">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-6 col-xl-6">
                        <h6 class="me-3"><?php echo _l('estimate_total')?></h6>
                      </div>
                      <div class="col-auto col-lg-6 col-xl-6">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"><?php echo app_format_money($estimate['total'], $estimate['currency_name']); ?></p>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-lg-12 mt-3">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-6 col-xl-6">
                        <p class="me-3 fs--1 p-0 m-0 fw-semi-bold"><i class="far fa-calendar-plus me-1"></i><?php echo _l('estimate_data_date')?></p>
                      </div>
                      <div class="col-auto col-lg-6 col-xl-6">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0"><?php echo _df($estimate['date'],false); ?></p>
                      </div>
                    </div>
                  </div>
                  <?php if(is_date($estimate['expirydate']) || !empty($estimate['expirydate'])){
                  echo '<div class="col-12 col-sm-6 col-lg-12 mt-1">
                    <div class="row align-items-center g-0">
                      <div class="col-auto col-lg-6 col-xl-6">
                        <p class="me-3 fs--1 p-0 m-0 fw-semi-bold"> <i class="far fa-calendar-minus me-1"></i>';
                  echo _l('estimate_data_expiry_date');
                  echo '</p>
                      </div>
                      <div class="col-auto col-lg-4 col-xl-4">
                        <p class="fs--1 text-body-secondary fw-semibold mb-0">';
                  echo  _df($estimate['expirydate'],false);
                  echo '</p>
                      </div>
                    </div>
                  </div>';
                  } ?>
               <!-- <span class="">
                  <?php echo _l('estimate_total') . ':' . app_format_money($estimate['total'], $estimate['currency_name']); ?>
                  </span>
                  <br />
                  <?php echo _l('estimate_data_date') . ': ' . _d($estimate['date']); ?>
                  <?php if(is_date($estimate['expirydate']) || !empty($estimate['expirydate'])){
                     echo '<br />';
                     echo _l('estimate_data_expiry_date') . ': ' . _d($estimate['expirydate']);
                  } ?> -->

               <?php $tags = get_tags_in($estimate['id'],'estimate');
                  if(count($tags) > 0){ ?>
               <div class="col-md-12 mt-2">
                  <div class="mtop5 kanban-tags fs--1">
                     <?php echo render_tags($tags); ?>
                  </div>
               </div>
               <?php } ?>

               <div class="col-md-12 mt-2 ">
                  <small class="pull-right fs--1"><i class="far fa-sticky-note"></i> <?php echo total_rows(db_prefix().'notes', array(
                     'rel_id' => $estimate['id'],
                     'rel_type' => 'estimate',
                     'companyid' => get_staff_company_id()
                     )); ?></small>
               </div>

            </div>
         </div>
      </div>
   </div>
</li>
<?php } ?>

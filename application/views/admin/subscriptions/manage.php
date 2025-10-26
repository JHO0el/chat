<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
  <div class="content fit">
    <div class="row">
      <div class="col-md-12">
        <div class="row align-items-center justify-content-between g-2 mb-6">
          <div class="col-auto mb-2">
              <h3 class="mb-0">Subscripciones</h3>
          </div>
          <div class="col-auto">
            <?php if(has_permission('subscriptions','','create')){ ?>
            <a href="<?php echo admin_url('subscriptions/create'); ?>" class="btn btn-primary pull-left display-block">
              <i class="fas fa-plus me-1"></i><?php echo _l('new_subscription'); ?>
            </a>
            <?php } ?>
          </div>
      </div>
     <div class="col-md-12">
      <div class="panel_s">
       <div class="_filters _hidden_inputs">
        <?php
        foreach(get_subscriptions_statuses() as $status) {
          $val = '';
          if(!$this->input->get('status') || $this->input->get('status') && $this->input->get('status') == $status['id']) {
            $val = $status['id'];
          }
          if(!$this->input->get('status') && $status['id'] == 'canceled') {
            $val = '';
          }
          echo form_hidden('subscription_status_'.$status['id'], $val);
        }
        echo form_hidden('not_subscribed',!$this->input->get('status') || $this->input->get('status') && $this->input->get('status') == 'not_subscribed' ?'not_subscribed' : '');
        ?>
      </div>
      <div class="panel-body">
                <!-- <p class="mbot15 fs--1 fw-bold"> <?php echo _l('subscriptions_summary'); ?></p> -->
                <div class="d-flex justify-content-center ">
                  <div class="d-flex flex-row card  stats-container">
                    <?php foreach(subscriptions_summary() as $summary){ ?>
                      <div class="px-4 py-3 text-center  ">
                        <span class="uil fs-2 lh-1 <?php echo $summary['icon']; ?> text-primary"></span>
                        <p class="fw-black no-mtop fs-2 mb-0 "><?php echo $summary['total']; ?></p>
                        <p class="no-mbot fs--3 fw-bold px-2 rounded-2 text-uppercase opacity-75"    > <?php echo _l('subscription_'.$summary['id']); ?></p>
                        <!-- <p class="no-mbot fs--3 fw-bold px-2 rounded-2 text-uppercase opacity-75"  style="color: <?php echo $summary['color']; ?>"   > <?php echo _l('subscription_'.$summary['id']); ?></p> -->

                      </div>
                      <?php } ?>
                  </div>
              </div>
              <div class="_buttons mb-3 d-flex justify-content-end">
                <div class="btn-group mleft4  btn-with-tooltip-group _filter_data mt-4" data-toggle="tooltip" data-title="<?php echo _l('filter_by'); ?>">
                  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-filter" aria-hidden="true"></i>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-right width300">
                    <li>
                      <a href="#" data-cview="all" onclick="dt_custom_view('','.table-subscriptions',''); return false;">
                        <?php echo _l('all'); ?>
                      </a>
                    </li>
                    <li class="divider"></li>
                    <li class="<?php if(!$this->input->get('status') || $this->input->get('status') && $this->input->get('status') == 'not_subscribed'){echo 'active';} ?>">
                      <a href="#" data-cview="not_subscribed" onclick="dt_custom_view('not_subscribed','.table-subscriptions','not_subscribed'); return false;">
                        <?php echo _l('subscription_not_subscribed'); ?>
                      </a>
                    </li>
                    <?php foreach(get_subscriptions_statuses() as $status){ ?>
                      <li class="<?php if($status['filter_default'] == true && !$this->input->get('status') || $this->input->get('status') == $status['id']){echo 'active';} ?>">
                        <a href="#" data-cview="<?php echo 'subscription_status_'.$status['id']; ?>" onclick="dt_custom_view('subscription_status_<?php echo $status['id']; ?>','.table-subscriptions','subscription_status_<?php echo $status['id']; ?>'); return false;">
                          <?php echo _l('subscription_'.$status['id']); ?>
                        </a>
                      </li>
                      <?php } ?>
                    </ul>
                  </div>
                </div>
              <?php hooks()->do_action('before_subscriptions_table'); ?>
              <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            <div class="">
              <?php $this->load->view('admin/subscriptions/table_html',array('url'=>admin_url('subscriptions/table'))); ?>
            </div>
            </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php init_tail(); ?>
</body>
</html>

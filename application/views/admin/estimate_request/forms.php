<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
  <div class="content fit">
    <div class="row">
      <div class="col-md-12">
          <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
              <div class="col-md-auto col-2 mb-2">
                  <h2 class="mb-0">Tiempos estimados</h2>
              </div>
              <div class="col-auto">
                <a href="<?php echo admin_url('estimate_request/form'); ?>" class="btn btn-primary pull-left"><i class="fas fa-plus me-2"></i><?php echo _l('new_form'); ?></a>

              </div>
          </div>
      </div>
      <div class="col-md-12">
        <div class="panel_s">
          <div class="panel-body">

            <div class="mt-8"></div>
            <?php hooks()->do_action('forms_table_start'); ?>
            <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
                <div class="">
                <?php render_datatable(array(
                  _l('id'),
                  _l('form_name'),
                  _l('total_submissions'),
                  _l('estimate_request_dt_datecreated'),
                  array(
                    'name'=>'',
                    'th_attrs'=>array('class'=>'unsorting')
                     )
                ), 'estimate-request-forms'); ?>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php init_tail(); ?>
<script>
  $(function() {
    initDataTable('.table-estimate-request-forms', window.location.href);
  });
</script>
</body>

</html>

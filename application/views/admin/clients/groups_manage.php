<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
<div>
        <div class="row">
        <div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
              <div class="col-auto mb-2">
                  <h3 class="mb-0">Tipos de cliente</h3>
               </div>
               <div class="col-auto">
                    <a href="#" class="btn btn-primary pull-left" data-toggle="modal" data-target="#customer_group_modal"><i class="fas fa-plus me-1"></i><?php echo _l('new_customer_group'); ?></a>
               </div>
            </div>
         </div>
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                     <div class="_buttons">
                    </div>
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>
                    <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            				<div class="">
                    <?php render_datatable(array(
                        _l('customer_group_name'),
                        _l('options'),
                        ),'customer-groups'); ?>
                    </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('admin/clients/client_group'); ?>
<?php init_tail(); ?>
<script>
   $(function(){
        initDataTable('.table-customer-groups', window.location.href, [1], [1]);
   });
</script>
</body>
</html>

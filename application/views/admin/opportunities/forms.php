<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
<div>
  <div class="row">
  <div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-12 col-md-auto mb-2">
					<h3 class="mb-0">Integración de Email</h3>
				</div>
				<div class="col-auto">
            <a href="<?php echo admin_url('opportunities/form'); ?>" class="btn btn-primary pull-left"><i class="fas fa-plus me-1"></i><?php echo _l('new_form'); ?></a>
				</div>
				</div>
			</div>
   <div class="col-md-12">
    <div class="panel_s">
     <div class="panel-body">
       <div class="_buttons">
      </div>
      <?php hooks()->do_action('forms_table_start'); ?>
      <div class="clearfix"></div>
      <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            				<div class="">
      <?php render_datatable(array(
       _l('id'),
       _l('form_name'),
       _l('total_submissions'),
       _l('opportunities_dt_datecreated'),
       ),'web-to-opportunity'); ?>
     </div>
     </div>
     </div>
   </div>
 </div>
</div>
</div>
</div>
<?php init_tail(); ?>
<script>
$(function(){
    initDataTable('.table-web-to-opportunity', window.location.href);
});
</script>
</body>
</html>

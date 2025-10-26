<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
	<div class="content">
		<div class="row align-items-center justify-content-between g-2 mb-6">
			<div class="col-auto mb-2">
				<h2 class="mb-0">Pagos</h2>
			</div>
			<div class="col-auto">

			</div>
		</div>
		<div class="panel_s">
			<div class="panel-body card p-3 panel-body-resp">
				<?php $this->load->view('admin/payments/table_html'); ?>
			</div>
		</div>
	</div>
<?php init_tail(); ?>
<script>
	$(function(){
		initDataTable('.table-payments', admin_url+'payments/table', undefined, undefined,'undefined',<?php echo hooks()->apply_filters('payments_table_default_order', json_encode(array(0,'desc'))); ?>);
	});
</script>
</body>
</html>

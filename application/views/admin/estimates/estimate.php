<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content" style="margin-right:0px !important;display:none">
	<div class="row bg-white-card mx-2">
			<h3 class="mb-4 mt-3">Crear Presupuesto</h3>
		<?php
		echo form_open($this->uri->uri_string(),array('id'=>'estimate-form','class'=>'_transaction_form'));
		if(isset($estimate)){
			echo form_hidden('isedit');
		}
		?>
		<div class="col-md-12">
			<?php $this->load->view('admin/estimates/estimate_template'); ?>
		</div>
		<?php echo form_close(); ?>
		<?php $this->load->view('admin/invoice_items/item'); ?>
	</div>
</div>
</div>
<?php init_tail(); ?>
<script>
	$(function(){

	});
</script>
</body>
</html>

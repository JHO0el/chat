<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
	<div>
		<div class="row">
		<div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-auto mb-2">
					<h3 class="mb-0">Modos de pago</h3>
				</div>
				<div class="col-auto">
					<a href="#" class="btn btn-primary pull-left" data-toggle="modal" data-target="#payment_mode_modal">
						<i class="fas fa-plus me-2"></i><?php echo _l('new_payment_mode'); ?>
					</a>
				</div>
				</div>
			</div>
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">
						<div class="clearfix"></div>
						<hr class="hr-panel-heading" />
						<p class="text-warning mtop5 fs--1 fs-semi-bold"><?php echo _l('payment_modes_add_edit_announcement'); ?></p>
						<div class="clearfix"></div>
						<div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            				<div class="">
								<?php render_datatable(array(
									_l('payment_modes_dt_name'),
									_l('payment_modes_dt_description'),
									_l('payment_modes_dt_active'),
									_l('options')
									),'payment-modes'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php $this->load->view('admin/paymentmodes/paymentmode'); ?>
	<?php init_tail(); ?>
	<script>
		$(function(){
			initDataTable('.table-payment-modes', window.location.href, [3], [3]);
		});
	</script>
</body>
</html>

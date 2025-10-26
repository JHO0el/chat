<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if(isset($client)){ ?>
	<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2  mx-lg-n2 px-lg-2">
		<div class="row">
			<div class="col-xl-12">
				<div class="d-sm-flex justify-content-between  align-items-center">
					<h3 class=""><?php echo _l('estimates'); ?></h3>
					<div class="d-flex">
						<?php if(has_permission('estimates','','create')){ ?>
							<a href="<?php echo admin_url('estimates/estimate?customer_id='.$client->userid); ?>" class="btn btn-primary me-2  <?php if($client->active == 0){echo ' disabled';} ?>"><span class="fas fa-plus fs--1 me-1"></span><?php echo _l('create_new_estimate'); ?></a>
						<?php } ?>
						<?php if(has_permission('estimates','','view') || has_permission('estimates','','view_own') || get_option('allow_staff_view_estimates_assigned') == '1'){ ?>
							<a href="#" class="btn btn-phoenix-primary " data-toggle="modal" data-target="#client_zip_estimates"><?php echo _l('zip_estimates'); ?></a>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="estimates_total"></div>
	<?php
	$this->load->view('admin/estimates/table_html', array('class'=>'estimates-single-client'));
	$this->load->view('admin/clients/modals/zip_estimates');
	?>
<?php } ?>

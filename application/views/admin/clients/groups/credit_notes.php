<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if(isset($client)){ ?>
	<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2  mx-lg-n2 px-lg-2">
		<div class="row">
			<div class="col-md-12">
                <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                    <div class="col-auto mb-2">
                        <h2 class="mb-0"><?php echo _l('credit_notes'); ?></h2>
                    </div>
                    <div class="col-auto">
						<?php if(has_permission('credit_notes','','create')){ ?>
							<a href="<?php echo admin_url('credit_notes/credit_note?customer_id='.$client->userid); ?>" class="btn btn-primary  me-2<?php if($client->active == 0){echo ' disabled';} ?>">
							<span class="fas fa-plus fs--1 me-1"></span><?php echo _l('new_credit_note'); ?>
							</a>
						<?php } ?>
						<?php if(has_permission('credit_notes','','view') || has_permission('credit_notes','','view_own')){ ?>
							<a href="#" class="btn btn-phoenix-primary" data-toggle="modal" data-target="#client_zip_credit_notes"><?php echo _l('zip_credit_notes'); ?></a>
						<?php } ?>
                    </div>
                </div>
            </div>
		</div>
	</div>
	<div class="alert alert-soft-info">
		<?php echo _l('x_credits_available',app_format_money($credits_available, $customer_currency)); ?>
	</div>
	<?php
	$this->load->view('admin/credit_notes/table_html');
	$this->load->view('admin/clients/modals/zip_credit_notes');
	?>
<?php } ?>

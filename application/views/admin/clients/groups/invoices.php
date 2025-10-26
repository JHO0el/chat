<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if(isset($client)){ ?>
	<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2 mx-lg-n2 px-lg-2">
		<div class="row">
			<div class="col-md-12">
                <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                    <div class="col-auto mb-2">
                        <h2 class="mb-0"><?php echo _l('client_invoices_tab'); ?></h2>
                    </div>
                    <div class="col-auto">
						<?php if(has_permission('invoices','','create')){ ?>
							<a href="<?php echo admin_url('invoices/invoice?customer_id='.$client->userid); ?>" class="btn btn-primary  me-2 <?php if($client->active == 0){echo ' disabled';} ?>">
								<span class="fas fa-plus fs--1 me-1"></span><?php echo _l('create_new_invoice'); ?>
							</a>
						<?php } ?>
						<?php if(has_permission('invoices','','view') || has_permission('invoices','','view_own') || get_option('allow_staff_view_invoices_assigned') == '1'){ ?>
							<a href="#" class="btn btn-phoenix-primary " data-toggle="modal" data-target="#client_zip_invoices">
								<?php echo _l('zip_invoices'); ?>
							</a>
						<?php } ?>
                    </div>
                </div>
            </div>
		</div>
	</div>
	<?php if(has_permission('invoices','','view') || has_permission('invoices','','view_own') || get_option('allow_staff_view_invoices_assigned') == '1'){ ?>
		<div id="invoices_total" class="mbot20"></div>
		<?php
		$this->load->view('admin/invoices/table_html', array('class'=>'invoices-single-client'));
		$this->load->view('admin/clients/modals/zip_invoices');
		?>
	<?php } ?>
<?php } ?>

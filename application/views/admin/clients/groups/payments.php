<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if(isset($client)){ ?>
	<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2  mx-lg-n2 px-lg-2">
		<div class="row">
			<div class="col-md-12">
                <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                    <div class="col-auto mb-2">
                        <h2 class="mb-0"><?php echo _l('client_payments_tab'); ?></h2>
                    </div>
                    <div class="col-auto">
						<a href="#" class="btn btn-primary " data-toggle="modal" data-target="#client_zip_payments"><span class="fas fa-plus fs--1 me-1"></span><?php echo _l('zip_payments'); ?></a>
                    </div>
                </div>
            </div>
		</div>
	</div>
	<?php
	$this->load->view('admin/payments/table_html', array('class'=>'payments-single-client'));
	$this->load->view('admin/clients/modals/zip_payments');
	?>
<?php } ?>

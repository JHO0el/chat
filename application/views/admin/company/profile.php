<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
	<div>
		<div class="row">
			<div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
					<div class="col-auto mb-2">
						<h3 class="mb-0">Configuración de la Empresa</h3>
						<!-- <h1><?php echo ''.get_staff_company_name().' '.get_staff_company_logo() .' '.$this->uri->uri_string()?></h1> -->
					</div>
					<div class="col-auto">
					</div>
				</div>
			</div>
			<div class="col-md-12">

						<div class="col-md-7">
						<div class="panel_s">
					<div class="panel-body card p-4 mb-8">
						<?php echo form_open_multipart($this->uri->uri_string(), array('id'=>'company-send-form','class'=>'company-form','autocomplete'=>'off')); ?>

							<?php echo form_hidden('company_id', get_staff_company_id()); ?>

							<?php $company_logo = $company->logo ?>
							<?php if($company_logo != ''){ ?>
								<div class="row">
									<div class="col-md-9">
										<?php echo company_profile_image(get_staff_company_id(), array('img','img-responsive','staff-profile-image-thumb'),'thumb'); ?>
									</div>
									<!-- <?php if(has_permission('settings','','delete')){ ?> -->
										<div class="col-md-3 text-right">
											<a href="<?php echo admin_url('company/remove_company_logo/'.get_staff_company_id()); ?>" data-toggle="tooltip" title="<?php echo _l('settings_general_company_remove_logo_tooltip'); ?>" class="_delete text-danger"><i class="fa fa-remove"></i></a>
										</div>
									<!-- <?php } ?> -->
								</div>
								<div class="clearfix"></div>
							<?php } else { ?>
								<div class="form-group">
									<label for="logo" class="control-label"><?php echo _l('settings_general_company_logo'); ?></label>
									<input type="file" name="logo" class="form-control" value="" data-toggle="tooltip" title="<?php echo _l('settings_general_company_logo_tooltip'); ?>">
								</div>
							<?php } ?>
							<hr />
							<?php $attrs = (get_option('companyname') != '' ? array() : array('autofocus'=>true)); ?>
							<!-- <?php echo render_input('settings[companyname]','settings_general_company_name',get_option('companyname'),'text',$attrs); ?> -->

							<p class="text-muted fs--1"><?php echo _l('settings_sales_company_info_note'); ?></p>
							<?php $value = (isset($company) ? $company->name : '');?>
							<?php echo render_input('name','Nombre de la empresa', $value); ?>
							<?php $value = (isset($company) ? $company->position : ''); ?>
							<?php echo render_input('position','Cargo', $value); ?>
							<?php $value = (isset($company) ? $company->industry : ''); ?>
							<?php echo render_input('industry','Rubro', $value); ?>
							<?php $value = (isset($company) ? $company->address : ''); ?>
							<?php echo render_input('address','settings_sales_address',$value); ?>
							<?php $value = (isset($company) ? $company->city : ''); ?>
							<?php echo render_input('city','settings_sales_city',$value); ?>
							<?php $value = (isset($company) ? $company->state : ''); ?>
							<?php echo render_input('state','billing_state',$value); ?>


							<!-- <?php $value = (isset($company) ? $company->country : ''); ?>
							<?php echo render_input('country','settings_sales_country_code',get_option('invoice_company_country_code')); ?> -->

							<?php
								$countries = get_all_countries();
								$customer_default_country = get_option('customer_default_country');
								$selected =( isset($company) ? $company->country_id : $customer_default_country);
								echo render_select( 'country_id',$countries,array( 'country_id',array( 'short_name')), 'lead_country',$selected,array('data-none-selected-text'=>_l('dropdown_non_selected_tex')));
							?>

							<?php $value = (isset($company) ? $company->phonenumber : ''); ?>
							<?php echo render_input('phonenumber','settings_sales_phonenumber',$value); ?>

							<!-- <?php $value = (isset($company) ? $company->industry : ''); ?> -->
							<!-- <?php echo render_input('settings[company_vat]','company_vat_number',get_option('company_vat')); ?>
							<?php $value = (isset($company) ? $company->industry : ''); ?>
							<?php echo render_custom_fields('company',0); ?> -->

						<div class="footer position-fixed" style="z-index:99">
							<div class="row g-0 justify-content-between align-items-center h-100">
								<div class="col-12 col-sm-auto text-end">
								</div>
								<div class="col-12 col-sm-auto text-end">
									<button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span></button>
								</div>
							</div>
						</div>
						<?php echo form_close(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
<?php init_tail(); ?>
<script>
	appValidateForm($('.company-form'), {
		position: 'required',
		industry: 'required',
		name: {
			required: true,
			remote: {
				url: admin_url + "misc/company_name_exists",
				type: 'post',
				data: {
					name: function() {
						return $('input[name="name"]').val();
					}
				},
				messages: {
				remote: "Este nombre de empresa ya está en uso."
				}
			}
		}
	});

	$('#company-send-form').submit(function() {
		var errors = $('#company-send-form .text-danger').filter(function() {
			var style = $(this).attr('style');
			var id = $(this).attr('id');
			return $(this).is('p') && id && (!style || style.trim() === '');
		});

		if (errors.length === 0) {
				$(this).find('button[type="submit"]').prop('disabled', true).find('span').text('Guardando...');
		}
    });

</script>
</body>
</html>

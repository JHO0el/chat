<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
		<div >
		<div class="row">
			<div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
					<div class="col-12 col-md-auto mb-2">
						<h3 class="mb-0">Oportunidades Perdidas</h3>
					</div>
					<div class="col-auto">

					</div>
				</div>
			</div>

			<div class="col-md-12">
                <div class="row">
                    <div class="col-md-2 opportunities-filter-column">
                        <?php echo render_select('view_assigned_lost',$staff,array('staffid',array('firstname','lastname')),'Asignado',get_staff_user_id(),array('data-width'=>'100%','data-none-selected-text'=>_l('opportunities_dt_assigned')),array(),'no-mbot'); ?>
                    </div>
					<div class="col-md-2 col-xl-3 opportunities-filter-column">
						<div class="form-group" id="view-added">
							<label for="months-report" class="form-label"><?php echo _l('period_datepicker'); ?></label><br />
							<select class="selectpicker" id="selectform" name="view-added" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
								<option value="this_week">Esta semana</option>
								<option value="last_week">Ultima semana</option>
								<option value="today">Hoy</option>
								<option value="this_month"><?php echo _l('this_month'); ?></option>
								<option value="last_month"><?php echo _l('last_month'); ?></option>
								<option value="this_year"><?php echo _l('this_year'); ?></option>
								<option value="last_year"><?php echo _l('last_year'); ?></option>
								<option value="custom"><?php echo _l('period_datepicker'); ?></option>
							</select>
						</div>
						<div id="date-range" class="hide mbot15">
							<div class="row">
								<div class="col-md-6">
									<label for="view-added-start" class="form-label"><?php echo _l('report_sales_from_date'); ?></label>
									<div class="input-group date">
										<input type="text" class="form-control datepicker" id="view-added-start" name="view-added-start">
										<div class="input-group-text">
										<i class="fa fa-calendar calendar-icon"></i>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<label for="view-added-end" class="form-label"><?php echo _l('report_sales_to_date'); ?></label>
									<div class="input-group date">
										<input type="text" class="form-control datepicker" id="view-added-end" name="view-added-end">
										<div class="input-group-text">
										<i class="fa fa-calendar calendar-icon"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
                </div>
            </div>

			<div class="col-md-12 mt-3">
				<div class="panel_s">
					<div class="panel-body">
						<div class="_buttons">

						</div>
						<div class="clearfix"></div>
						<?php if(count($opportunities) > 0){ ?>
							<div class="mx-n3 ms-2 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1 c-table" style="min-height:350px;">
								<div class="">
									<?php
										$table_data = array();
										$_table_data = array(
										array(
											'name'=> 'N',
											'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:2%', 'id'=>'th-name')
											),
										// '<span class="d-none"></span><div class="" style=""><input class="form-check-input" type="checkbox" id="mass_select_all" data-to-table="opportunities"><label></label></div>',

										// '<span class="d-none"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="opportunities"><label></label></div>',
										// array(
										//    'name'=>_l('the_number_sign'),
										//    'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-number')
										// ),
										array(
										'name'=>_l('opportunities_dt_name'),
										'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:17%', 'id'=>'th-name')
										),
										);
										if(is_gdpr() && get_option('gdpr_enable_consent_for_opportunities') == '1') {
										$_table_data[] = array(
											'name'=>_l('gdpr_consent') .' ('._l('gdpr_short').')',
											'th_attrs'=>array('id'=>'th-consent', 'class'=>'not-export')
										);
										}
										$_table_data[] = array(
										'name'=>_l('opportunity_company'),
										'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:14%','id'=>'th-company')
										);
										$_table_data[] =   array(
										'name'=>_l('opportunities_dt_email'),
										'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:10%', 'id'=>'th-email')
										);
										$_table_data[] =  array(
										'name'=>_l('opportunities_dt_phonenumber'),
										'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-phone')
										);
										// $_table_data[] =  array(
										// 'name'=>_l('opportunities_dt_opportunity_value'),
										// 'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-opportunity-value')
										// );
										// $_table_data[] =  array(
										// 'name'=>_l('tags'),
										// 'th_attrs'=>array('class'=>'toggleable sort align-middle','style'=>'width:32%','id'=>'th-tags')
										// );
										$_table_data[] = array(
										'name'=>_l('opportunities_dt_assigned'),
										'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:15%', 'id'=>'th-assigned')
										);
										// $_table_data[] = array(
										// 'name'=>_l('opportunities_dt_status'),
										// 'th_attrs'=>array('class'=>'toggleable sort align-middle','id'=>'th-status')
										// );
										// $_table_data[] = array(
										// 'name'=>_l('opportunities_source'),
										// 'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-source')
										// );
										$_table_data[] = array(
										'name'=> 'Fecha',
										'th_attrs'=>array('class'=>'toggleable sort align-middle','style'=>'width:14%', 'id'=>'th-last-contact')
										);
										// $_table_data[] = array(
										// 'name'=>_l('opportunities_dt_datecreated'),
										// 'th_attrs'=>array('class'=>'date-created toggleable sort align-middle','id'=>'th-date-created')
										// );
										$_table_data[] = array(
										'name'=>'Tipo',
										'th_attrs'=>array('class'=>'unsorting')
										);
										$_table_data[] = array(
										'name'=>'',
										'th_attrs'=>array('class'=>'unsorting')
										);
										foreach($_table_data as $_t){
										array_push($table_data,$_t);
										}
										$custom_fields = get_custom_fields('opportunities',array('show_on_table'=>1));
										foreach($custom_fields as $field){
										array_push($table_data,$field['name']);
										}
										$table_data = hooks()->apply_filters('opportunities_table_columns', $table_data);
										render_datatable($table_data,'lost_opportunities',
										array('customizable-table'),
										array(
										'id'=>'table-lost_opportunities',
										'data-last-order-identifier'=>'lost_opportunities',
										'data-default-order'=>get_table_last_order('lost_opportunities'),
										)); ?>
								<!-- <?php
									$table_data = array(
										'N',
										'Nombre',
										'Telefono',
										'Email',
										'Ultima cambio',
										'Asignado'

										// array(
										// 	'name'=>'',
										// 	'th_attrs'=>array('class'=>'unsorting')
										//    )
										);
									// $custom_fields = get_custom_fields('company',array('show_on_table'=>1));
									// foreach($custom_fields as $field){
									// 	array_push($table_data,$field['name']);
									// }
									render_datatable($table_data,'lost_opportunities');
									?> -->

							</div>
						<?php } else { ?>
							<p class="mt-4 text-center">No se encontraron opportunities borrados o perdidos.</p>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php init_tail(); ?>

<script>
	$(function(){
		initDataTable('.table-lost_opportunities', window.location.href);
	});
	</script>
</body>
</html>

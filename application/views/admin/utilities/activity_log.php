<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
	<div>
		<div class="row">
			<div class="col-md-12">
                <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                    <div class="col-auto mb-2">
                        <h2 class="mb-0">Registro de Actividades</h2>
                    </div>
                    <div class="col-auto">
                    	<a class="btn btn-danger _delete" href="<?php echo admin_url('utilities/clear_activity_log'); ?>"><i class="fas fa-trash me-1"></i><?php echo _l('clear_activity_log'); ?></a>
                    </div>
                </div>
            </div>
			<div class="col-md-12 mt-6">
				<div class="panel_s">
					<div class="panel-body">
						<div class="row">
							<div class="col-md-4">
								<?php echo render_date_input('activity_log_date','utility_activity_log_filter_by_date','',array(),array(),'','activity-log-date'); ?>
							</div>
							<div class="col-md-8 text-right mtop20">
							</div>
						</div>
						<div class="clearfix"></div>
						<div class="clearfix"></div>
						<div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            				<div class="">

								<?php render_datatable(array(
									_l('utility_activity_log_dt_description'),
									_l('utility_activity_log_dt_date'),
									_l('utility_activity_log_dt_staff'),
									),'activity-log'); ?>
							</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php init_tail(); ?>
</body>
</html>

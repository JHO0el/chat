<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
	<div class="content fit">
		<div class="row">
			<div class="col-md-12">
                <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                    <div class="col-auto mb-2">
                        <h2 class="mb-0">Roles</h2>
                    </div>
                    <div class="col-auto">
						<a href="<?php echo admin_url('roles/role'); ?>" class="btn btn-primary pull-left display-block"><i class="fas fa-plus me-2"></i><?php echo _l('new_role'); ?></a>
                    </div>
                </div>
            </div>
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">
						<div id="" class="mt-6 table-leads-custom">
							<div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
								<?php render_datatable(array(
									_l('roles_dt_name'),
									_l('options')
									),'roles'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php init_tail(); ?>
	<script>
		initDataTable('.table-roles', window.location.href, [1], [1]);
	</script>
</body>
</html>

<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
		<div>
		<div class="row">
			<div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-12 col-md-auto mb-2">
					<h3 class="mb-0">Tipos de Actividades</h3>

				</div>
				<div class="col-auto">
					<a href="#" onclick="new_activity(); return false;" class="btn btn-primary pull-left display-block">
						<i class="fas fa-plus me-2"></i><?php echo _l('lead_new_activity'); ?>
					</a>
				</div>
				</div>
			</div>
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">
						<div class="clearfix"></div>
						<?php if(count($activities) > 0){ ?>
							<div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            			<div class="">

						<table class="table dt-table fs--1" data-order-col="1" data-order-type="asc">
							<thead>
								<th><?php echo _l('id'); ?></th>
								<th><?php echo _l('leads_activity_table_name'); ?></th>
								<th><?php echo _l('options'); ?></th>
							</thead>
							<tbody>
								<?php foreach($activities as $activity){ ?>
							<tr>
									<td>
										<?php echo $activity['id']; ?>
									</td>
										<td>
											<a href="#" class="fw-bold" onclick="edit_activity(this,<?php echo $activity['id']; ?>);return false;" data-color="<?php echo $activity['color']; ?>" data-name="<?php echo $activity['name']; ?>" data-order="<?php echo $activity['activityorder']; ?>"><?php echo $activity['name']; ?></a><br />
										</td>
										<td >
											<div class="d-flex" style="border-bottom:0px">
											<a href="#" onclick="edit_activity(this,<?php echo $activity['id']; ?>);return false;" data-color="<?php echo $activity['color']; ?>" data-name="<?php echo $activity['name']; ?>" data-order="<?php echo $activity['activityorder']; ?>" class="btn btn-outline-warning btn-icon"><i class="fas fa-pencil fs--2"></i></a>
											<?php if($activity['isdefault'] == 0){ ?>
											<a href="<?php echo admin_url('opportunities/delete_activity/'.$activity['id']); ?>" class="btn btn-outline-danger btn-icon _delete ms-2"><i class="fas fa-trash fs--2"></i></a>
											<?php } ?>
											</div>
										</td>
									</tr>
									<?php } ?>
								</tbody>
							</table>
											</div>
											</div>

							<?php } else { ?>
							<p class="no-margin"><?php echo _l('lead_statuses_not_found'); ?></p>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php include_once(APPPATH.'views/admin/opportunities/activity.php'); ?>
	<?php init_tail(); ?>
</body>
</html>

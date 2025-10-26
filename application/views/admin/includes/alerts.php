<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $_announcements = get_announcements_for_user();
if(sizeof($_announcements) > 0 && isset($dashboard) && is_staff_member()){ ?>
<div class="col-lg-12">
	<div class="panel_s mt-4">
		<?php foreach($_announcements as $__announcement){ ?>
		<div class="panel-body card p-4 announcement mbot15 tc-content">
			<div class="text-info alert-dismissible d-flex justify-content-between" role="alert">
				<div class="d-flex">
					<div class="d-flex bg-info-100 rounded-circle flex-center me-2" style="width:24px; height:24px">
						<span class="fas fa-exclamation-triangle fs--1" ></span>
					</div>
					<div>
						<h5 class="no-margin pull-left">
							<?php echo _l('announcement'); ?>! <?php if($__announcement['showname'] == 1){ echo '<br /><small class="font-medium-xs">'._l('announcement_from').' '. $__announcement['userid']; } ?></small><br />
							<small><?php echo _l('announcement_date',_df($__announcement['dateadded'])); ?></small>
						</h5>
					</div>
				</div>
				<div>
					<a href="<?php echo admin_url('misc/dismiss_announcement/'.$__announcement['announcementid']); ?>" class="close fs-2 opacity-100	">
						<span aria-hidden="true">&times;</span>
					</a>
					<?php if(is_admin()){ ?>
					<a href="<?php echo admin_url('announcements/announcement/'.$__announcement['announcementid']); ?>" class="fs--1 fw-bold">
					Editar
					</a>
					<?php } ?>
				</div>



			</div>
			<hr class="hr-panel-heading" />

				<div>
				<h5 class="fw-bold mb-0 fs--1"><?php echo $__announcement['name']; ?></h5>
				<a class="fs--1">
				<?php echo check_for_links($__announcement['message']); ?></a>
				</div>
		</div>
		<?php } ?>
	</div>
</div>
<?php } ?>
<?php hooks()->do_action('before_start_render_content'); ?>

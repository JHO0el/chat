<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
		<div class="row">
			<div class="col-md-12">
                <div class="row align-items-center justify-content-between g-2 mb-3">
					<div class="col-auto mb-2">
						<h3 class="mb-0">Anuncios</h3>
                    </div>
                    <div class="col-auto">
						<?php if(is_admin()) { ?>
							<a href="<?php echo admin_url('announcements/announcement'); ?>" class="btn btn-primary pull-left display-block"><i class="fas fa-plus me-1"></i><?php echo _l('new_announcement'); ?></a>
							<?php } else { echo '<h4 class="no-margin bold">'._l('announcements').'</h4>';} ?>
                    </div>
                </div>
            </div>
			<div class="col-md-12 mt-8">
				<div class="panel_s">
					<div class="panel-body">
						<div class="clearfix"></div>
						<div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
							<div class="">
								<?php render_datatable(array(_l('name'),_l('announcement_date_list'),
							  array(
								'name'=>'',
								'th_attrs'=>array('class'=>'unsorting')
							   )),'announcements');  ?>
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

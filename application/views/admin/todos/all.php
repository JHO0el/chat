<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
<div>
		<div class="row">
		<div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
              <div class="col-auto mb-2">
                  <h2 class="mb-0">Todos</h2>
               </div>
               <div class="col-auto">
			   		<a href="#__todo" data-toggle="modal" class="btn btn-primary">
								<i class="fas fa-plus me-1"></i><?php echo _l('new_todo'); ?>
							</a>
				</div>
            </div>
         </div>
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">
						<div class="clearfix"></div>
						<hr class="hr-panel-heading" />
						<div class="row">
							<div class="col-md-6">
								<div class="panel_s events animated fadeIn">
									<div class="panel-body todo-body">
										<h4 class="todo-title warning-bg"><i class="fa fa-warning"></i>
											<?php echo _l('unfinished_todos_title'); ?></h4>
											<ul class="list-unstyled todo unfinished-todos todos-sortable">
												<li class="padding no-todos hide opacity-50 fs--1 fw-bold">
													<?php echo _l('no_unfinished_todos_found'); ?>
												</li>
											</ul>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 text-center padding">
											<a href="#" class="btn btn-primary text-center unfinished-loader"><?php echo _l('load_more'); ?></a>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="panel_s animated fadeIn">
										<div class="panel-body todo-body">
											<h4 class="todo-title info-bg"><i class="fa fa-check"></i>
												<?php echo _l('finished_todos_title'); ?></h4>
												<ul class="list-unstyled todo finished-todos todos-sortable">
													<li class="padding no-todos hide  opacity-50 fs--1 fw-bold">
														<?php echo _l('no_finished_todos_found'); ?>
													</li>
												</ul>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12 text-center padding">
												<a href="#" class="btn btn-primary text-center finished-loader">
													<?php echo _l('load_more'); ?>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('admin/todos/_todo.php'); ?>
<?php init_tail(); ?>
<script>
	$(function(){
		var total_pages_unfinished = '<?php echo $total_pages_unfinished; ?>';
		var total_pages_finished = '<?php echo $total_pages_finished; ?>';
		var page_unfinished = 0;
		var page_finished = 0;
		$('.unfinished-loader').on('click', function(e) {
			e.preventDefault();
			if (page_unfinished <= total_pages_unfinished) {
				$.post(window.location.href, {
					finished: 0,
					todo_page: page_unfinished
				}).done(function(response) {
					response = JSON.parse(response);
					if (response.length == 0) {
						$('.unfinished-todos .no-todos').removeClass('hide');
					}

					$.each(response, function(i, obj) {
						$('.unfinished-todos').append(render_li_items(0, obj));
					});
					page_unfinished++;
				});

				if (page_unfinished >= total_pages_unfinished - 1) {
					$(".unfinished-loader").addClass("disabled");
				}
			}
		});

		$('.finished-loader').on('click', function(e) {
			e.preventDefault();
			if (page_finished <= total_pages_finished) {
				$.post(window.location.href, {
					finished: 1,
					todo_page: page_finished
				}).done(function(response) {
					response = JSON.parse(response);

					if (response.length == 0) {
						$('.finished-todos .no-todos').removeClass('hide');
					}
					$.each(response, function(i, obj) {
						$('.finished-todos').append(render_li_items(1, obj));
					});

					page_finished++;
				});

				if (page_finished >= total_pages_finished - 1) {
					$(".finished-loader").addClass("disabled");
				}
			}
		});
		$('.unfinished-loader').click();
		$('.finished-loader').click();
	});

	function render_li_items(finished, obj) {
		var todo_finished_class = '';
		var checked = '';
		if (finished == 1) {
			todo_finished_class = ' line-throught';
			checked = 'checked';
		}
		return '<li><div class="media"><div class="media-left no-padding-right"><div class="dragger todo-dragger"></div> <input type="hidden" value="' + finished + '" name="finished"><input type="hidden" value="' + obj.item_order + '" name="todo_order"><div class="checkbox checkbox-default todo-checkbox"><input type="checkbox" name="todo_id" value="' + obj.todoid + '" '+checked+'><label></label></div></div> <div class="media-body"><p class="todo-description' + todo_finished_class + ' no-padding-left">' + obj.description + '<a href="#" onclick="delete_todo_item(this,' + obj.todoid + '); return false;" class="pull-right text-muted"><i class="fa fa-remove"></i></a><a href="#" onclick="edit_todo_item('+obj.todoid+'); return false;" class="pull-right text-muted mright5"><i class="fa fa-pencil-square"></i></a></p><small class="todo-date">' + obj.dateadded + '</small></div></div></li>';
	}
</script>
</body>
</html>

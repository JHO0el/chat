<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
<div >
		<div class="row">
			<div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-auto mb-2">
					<h3 class="mb-0">Prioridad de tickets</h3>
				</div>
				<div class="col-auto">
					<a href="#" onclick="new_priority(); return false;" class="btn btn-primary pull-left display-block"><i class="fas fa-plus me-1"></i><?php echo _l('new_ticket_priority'); ?></a>
				</div>
			</div>
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">
						<?php if(count($priorities) > 0){ ?>

							<div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            				<div class="">
						<table class="table dt-table fs--1">
							<thead>
								<th><?php echo _l('id'); ?></th>
								<th><?php echo _l('ticket_priority_dt_name'); ?></th>
								<th><?php echo _l('options'); ?></th>
							</thead>
							<tbody>
								<?php foreach($priorities as $priority){ ?>
								<tr>
									<td><?php echo $priority['priorityid']; ?></td>
									<td><a href="#" onclick="edit_priority(this,<?php echo $priority['priorityid']; ?>);return false;" data-name="<?php echo $priority['name']; ?>"><?php echo $priority['name']; ?></a></td>
									<td class="d-flex gap-2">
										<a href="#" onclick="edit_priority(this,<?php echo $priority['priorityid']; ?>); return false" data-name="<?php echo $priority['name']; ?>" class="btn btn-outline-warning btn-icon"><i class="fas fa-pencil"></i></a>
										<a href="<?php echo admin_url('tickets/delete_priority/'.$priority['priorityid']); ?>" class="btn btn-outline-danger btn-icon _delete"><i class="fas fa-trash"></i></a>
									</td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
							</div></div>
						<?php } else { ?>
						<p class="no-margin"><?php echo _l('no_ticket_priorities_found'); ?></p>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="priority" tabindex="-1" role="dialog">
	<div class="modal-dialog">
		<?php echo form_open(admin_url('tickets/priority'), ['id' => 'priority-form']); ?>
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">
					<span class="edit-title"><?php echo _l('ticket_priority_edit'); ?></span>
					<span class="add-title"><?php echo _l('ticket_priority_add'); ?></span>
				</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<div id="additional"></div>
						<?php echo render_input('name','ticket_priority_add_edit_name'); ?>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
				<button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span></button>
			</div>
		</div><!-- /.modal-content -->
		<?php echo form_close(); ?>
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php init_tail(); ?>
<script>
	$(function(){
		appValidateForm($('form'),{name:'required'},manage_ticket_priorities);
		$('#priority').on('hidden.bs.modal', function(event) {
			$('#additional').html('');
			$('#priority input[name="name"]').val('');
			$('.add-title').removeClass('hide');
			$('.edit-title').removeClass('hide');
		});

		$('#priority-form').submit(function() {
			var errors = $('#priority-form .text-danger').filter(function() {
				var style = $(this).attr('style');
				var id = $(this).attr('id');
				return $(this).is('p') && id && (!style || style.trim() === '');
			});

			if (errors.length === 0) {
					$(this).find('button[type="submit"]').prop('disabled', true).find('span').text('Guardando...');
			}
		});
	});
	function manage_ticket_priorities(form) {
		var data = $(form).serialize();
		var url = form.action;
		$.post(url, data).done(function(response) {
			window.location.reload();
		});
		return false;
	}
	function new_priority(){
		$('#priority').modal('show');
		$('.edit-title').addClass('hide');
	}
	function edit_priority(invoker,id){
		var name = $(invoker).data('name');
		$('#additional').append(hidden_input('id',id));
		$('#priority input[name="name"]').val(name);
		$('#priority').modal('show');
		$('.add-title').addClass('hide');
	}
</script>
</body>
</html>

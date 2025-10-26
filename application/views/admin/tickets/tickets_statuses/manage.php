<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
<div>
		<div class="row">
		<div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-auto mb-2">
					<h3 class="mb-0">Estados de tickets</h3>
				</div>
				<div class="col-auto">
					<a href="#" onclick="new_status(); return false;" class="btn btn-primary pull-left display-block">
						<i class="fas fa-plus me-1"></i><?php echo _l('new_ticket_status'); ?>
					</a>
				</div>
			</div>
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">
						<?php if(count($statuses) > 0){ ?>
							<div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            				<div class="">

						<table class="table dt-table fs--1">
							<thead>
								<th><?php echo _l('id'); ?></th>
								<th><?php echo _l('ticket_statuses_dt_name'); ?></th>
								<th><?php echo _l('options'); ?></th>
							</thead>
							<tbody>
								<?php foreach($statuses as $status){ ?>
								<tr>
									<td><?php echo $status['ticketstatusid']; ?></td>
									<td><a href="#" class="fw-bold" onclick="edit_status(this,<?php echo $status['ticketstatusid']; ?>); return false" data-name="<?php echo $status['name']; ?>" data-color="<?php echo $status['statuscolor']; ?>" data-order="<?php echo $status['statusorder']; ?>"><?php echo $status['name']; ?></a><br />
										<?php echo _l('ticket_statuses_table_total',total_rows(db_prefix().'tickets',array('status'=>$status['ticketstatusid']))); ?>
									</td>
									<td class="">
										<div class="d-flex gap-2">
											<a href="#" onclick="edit_status(this,<?php echo $status['ticketstatusid']; ?>); return false" data-name="<?php echo $status['name']; ?>" data-color="<?php echo $status['statuscolor']; ?>" data-order="<?php echo $status['statusorder']; ?>" class="btn btn-outline-warning btn-icon"><i class="fas fa-pencil"></i></a>
											<?php if ($status['isdefault'] == 0) { ?>
												<a href="<?php echo admin_url('tickets/delete_ticket_status/'.$status['ticketstatusid']); ?>" class="btn btn-outline-danger btn-icon _delete"><i class="fa fa-trash"></i></a>
												<?php } ?>
										</div>
									</td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
							</div></div>
						<?php } else { ?>
						<p class="no-margin"><?php echo _l('no_ticket_statuses_found'); ?></p>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="ticket_status" tabindex="-1" role="dialog">
	<div class="modal-dialog">
		<?php echo form_open(admin_url('tickets/status')); ?>
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">
					<span class="edit-title"><?php echo _l('ticket_status_edit'); ?></span>
					<span class="add-title"><?php echo _l('new_ticket_status'); ?></span>
				</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<div id="additional"></div>
						<?php echo render_input('name','ticket_status_add_edit_name'); ?>
						<?php echo render_color_picker('statuscolor',_l('ticket_status_add_edit_color')); ?>
						<?php echo render_input('statusorder','ticket_status_add_edit_order','','number'); ?>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
				<button type="submit" id="ticket-status-form" class="btn btn-success"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span></button>
			</div>
		</div><!-- /.modal-content -->
		<?php echo form_close(); ?>
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php init_tail(); ?>
<script>
	$(function(){
		appValidateForm($('form'),{name:'required'},manage_ticket_statuses);
		$('#ticket_status').on('hidden.bs.modal', function(event) {
			$('#additional').html('');
			$('#ticket_status input[name="name"]').val('');
			$('#ticket_status .colorpicker-input').colorpicker('setValue','');
			$('#ticket_status input[name="statusorder"]').val('');
			$('.add-title').removeClass('hide');
			$('.edit-title').removeClass('hide');
		});
	});
	function manage_ticket_statuses(form) {
		var data = $(form).serialize();
		var url = form.action;
		$('#ticket-status-form').prop('disabled', true).find('span').text('Guardando...');

		$.post(url, data).done(function(response) {
			window.location.reload();
		});
		return false;
	}
	function new_status(){
		$('#ticket_status').modal('show');
		$('.edit-title').addClass('hide');
	}
	function edit_status(invoker,id){
		var name = $(invoker).data('name');
		var color = $(invoker).data('color');
		var statusorder = $(invoker).data('order');
		$('#additional').append(hidden_input('id',id));
		$('#ticket_status input[name="name"]').val(name);
		$('#ticket_status .colorpicker-input').colorpicker('setValue',color);
		$('#ticket_status input[name="statusorder"]').val(statusorder);
		$('#ticket_status').modal('show');
		$('.add-title').addClass('hide');
	}
</script>
</body>
</html>

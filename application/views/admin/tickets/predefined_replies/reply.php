<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
	<div>
		<div class="row">
			<div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-auto mb-2">
					<h3 class="mb-0">Respuestas predefinidas</h3>
				</div>

			</div>
			<div class="col-md-8 col-md-offset-2">
				<div class="panel_s">
					<div class="panel-body card p-4">
					<h6 class="no-margin">
					<?php echo $title; ?>
					</h6>
					  <hr class="hr-panel-heading" />

						<?php echo form_open($this->uri->uri_string(),['id'=>'reply-form']); ?>

						<?php $value = (isset($predefined_reply) ? $predefined_reply->name : ''); ?>
						<?php $attrs = (isset($predefined_reply) ? array() : array('autofocus'=>true)); ?>
						<?php echo render_input('name','predefined_reply_add_edit_name',$value,'text',$attrs); ?>
						<?php $contents = ''; if(isset($predefined_reply)){$contents = $predefined_reply->message;} ?>
						<?php echo render_textarea('message','',$contents,array(),array(),'','tinymce'); ?>
						<button type="submit" class="btn btn-success pull-right"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span></button>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php init_tail(); ?>
<script>
	$(function(){
		appValidateForm($('form'),{name:'required'});

		$('#reply-form').submit(function() {
            var errors = $('#reply-form .text-danger').filter(function() {
                var style = $(this).attr('style');
                var id = $(this).attr('id');
                return $(this).is('p') && id && (!style || style.trim() === '');
            });

            if (errors.length === 0) {
				$(this).find('button[type="submit"]').prop('disabled', true).find('span').text('Guardando...');
            }
        });
	});
</script>
</body>
</html>

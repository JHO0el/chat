<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade modal-reminder reminder-modal-<?php echo $name; ?>-<?php echo $id; ?>" id="modal-reminder" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog <?php echo $name == 'lead' || $name =='opportunity' ? 'modal-lg':'' ?>" role="document">
    <div class="modal-content">
      <?php echo form_open('admin/misc/add_reminder/'.$id . '/'.$name, array('id'=>'form-reminder-'.$name, ' class' => 'reminder-form-lead')); ?>
      <div class="modal-header">
        <button type="button" class="close close-reminder-modal" data-rel-id="<?php echo $id; ?>" data-rel-type="<?php echo $name; ?>" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-question-circle" data-toggle="tooltip" title="<?php echo _l('set_reminder_tooltip'); ?>" data-placement="bottom"></i> <?php echo $reminder_title; ?></h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <?php $this->load->view('admin/includes/reminder_fields'); ?>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default close-reminder-modal" data-rel-id="<?php echo $id; ?>" data-rel-type="<?php echo $name; ?>"><?php echo _l('close'); ?></button>
        <button type="submit" id="button-submit-form-reminder" class="btn btn-success"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span></button>
      </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>
<script>
     $(function() {
        $('.reminder-form-lead').submit(function() {

             var errors = $('.reminder-form-lead .text-danger').filter(function() {
                var style = $(this).attr('style');
                var id = $(this).attr('id');
                return $(this).is('p') && id && (!style || style.trim() === '');
             });

             if (errors.length === 0) {
                   $(this).find('button[type="submit"]').prop('disabled', true).find('span').text('Guardando...');
             }

             setTimeout(() => {
              $(this).find('button[type="submit"]').prop('disabled', false).find('span').text('Guardar');

             }, 2000);
        });
     });
</script>

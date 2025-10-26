<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="activity" tabindex="-1" role="dialog">
   <div class="modal-dialog">
      <?php echo form_open(admin_url('opportunities/activity'), array('id'=>'opportunities-activity-form')); ?>
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">
               <span class="edit-title">Editar tipo de actividad</span>
               <span class="add-title">Agregar tipo de actividad</span>
            </h4>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-12">
                  <div id="additional"></div>
                  <?php echo render_input('name', 'opportunities_status_add_edit_name'); ?>
                  <?php echo render_color_picker('color', _l('opportunities_status_color')); ?>
                  <?php echo render_input('activityorder', 'opportunities_status_add_edit_order', total_rows(db_prefix().'opportunities_activity') + 1, 'number'); ?>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
            <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i><?php echo _l('submit'); ?></button>
         </div>
      </div>
      <!-- /.modal-content -->
      <?php echo form_close(); ?>
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<script>
  window.addEventListener('load', function () {
    appValidateForm($("body").find('#opportunities-activity-form'), {
        name: 'required'
    }, manage_opportunities_activities);
    $('#activity').on("hidden.bs.modal", function (event) {
        $('#additional').html('');
        $('#activity input[name="name"]').val('');
        $('#activity input[name="color"]').val('');
        $('#activity input[name="activityorder"]').val('');
        $('.add-title').removeClass('hide');
        $('.edit-title').removeClass('hide');
        $('#activity input[name="activityorder"]').val($('table tbody tr').length + 1);
    });

    $('#opportunities-activity-form').submit(function() {
      var errors = $('#opportunities-activity-form .text-danger').filter(function() {
        var style = $(this).attr('style');
        var id = $(this).attr('id');
        return $(this).is('p') && id && (!style || style.trim() === '');
      });

      if (errors.length === 0) {
         $(this).find('button[type="submit"]').prop('disabled', true).text('Guardando...');
      }
   });
});

// Create opportunity new activity
function new_activity() {
    $('#activity').modal('show');
    $('.edit-title').addClass('hide');
}

// Edit activity function which init the data to the modal
function edit_activity(invoker, id) {
    $('#additional').append(hidden_input('id', id));
    $('#activity input[name="name"]').val($(invoker).data('name'));
    $('#activity .colorpicker-input').colorpicker('setValue', $(invoker).data('color'));
    $('#activity input[name="activityorder"]').val($(invoker).data('order'));
    $('#activity').modal('show');
    $('.add-title').addClass('hide');
}

// Form handler function for opportunities activity
function manage_opportunities_activities(form) {
    var data = $(form).serialize();
    var url = form.action;
    $.post(url, data).done(function (response) {
        window.location.reload();
    });
    return false;
}
</script>

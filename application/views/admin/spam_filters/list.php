<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
  <div>
    <div class="row">
    <div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-auto mb-2">
					<h3 class="mb-0">Filtros de SPAM</h3>
				</div>
				<div class="col-auto">
            <a href="#" class="btn btn-primary pull-left display-block" onclick="new_spam_filter(); return false">
              <i class="fas fa-plus me-1"></i>  <?php echo _l('new_spam_filter'); ?>
            </a>
					</div>
				</div>
			</div>
      <div class="col-md-12">
        <div class="panel_s">
          <div class="panel-body">
          <ul class="nav nav-tabs space" role="tablist" id="filters_types">
            <li role="presentation" class="active"><a href="#sender" aria-controls="sender" role="tab" data-toggle="tab"><?php echo _l('spam_filter_blocked_senders'); ?></a></li>
            <li role="presentation"><a href="#subject" aria-controls="subject" role="tab" data-toggle="tab"><?php echo _l('spam_filter_blocked_subjects'); ?></a></li>
            <li role="presentation"><a href="#phrase" aria-controls="phrase" role="tab" data-toggle="tab"><?php echo _l('spam_filter_blocked_phrases'); ?></a></li>
          </ul>
          <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="sender">
            <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            	<div class="">
                  <?php render_datatable(array(_l('spam_filter_content'),_l('options')),'sender'); ?>
                </div></div>
            </div>
            <div role="tabpanel" class="tab-pane" id="subject">
              <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            		<div class="">
                 <?php render_datatable(array(_l('spam_filter_content'),_l('options')),'subject'); ?>
                </div></div>

           </div>
           <div role="tabpanel" class="tab-pane" id="phrase">
              <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            		<div class="">
                <?php render_datatable(array(_l('spam_filter_content'),_l('options')),'phrase'); ?>
              </div></div>

            </div>
         </div>
       </div>
     </div>
   </div>
 </div>
</div>
</div>
<div class="modal fade" id="spam_filter" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <?php echo form_open(admin_url('spam_filters/filter/'.$rel_type), ['id' => 'spam-form']); ?>
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">
          <span class="edit-title"><?php echo _l('spamfilter_edit_heading'); ?></span>
          <span class="add-title"><?php echo _l('spamfilter_add_heading'); ?></span>
        </h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <div id="spam_filter_additional"></div>
            <div class="form-group">
              <label for="type" class="form-label"><?php echo _l('spamfilter_type'); ?></label>
              <select name="type" id="type" class="selectpicker" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                <option value=""></option>
                <option value="sender"><?php echo _l('spamfilter_type_sender'); ?></option>
                <option value="subject"><?php echo _l('spamfilter_type_subject'); ?></option>
                <option value="phrase"><?php echo _l('spamfilter_type_phrase'); ?></option>
              </select>
            </div>
            <?php echo render_textarea('value','spam_filter_content'); ?>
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
   initDataTable('.table-sender', '<?php echo admin_url('spam_filters/view/'.$rel_type); ?>/sender', [1], [1]);
   initDataTable('.table-subject', '<?php echo admin_url('spam_filters/view/'.$rel_type); ?>/subject', [1], [1]);
   initDataTable('.table-phrase', '<?php echo admin_url('spam_filters/view/'.$rel_type); ?>/phrase', [1], [1]);
   appValidateForm($('form'),{value:'required',type:'required'},manage_spam_filters);

   $('#spam-form').submit(function() {
			var errors = $('#spam-form .text-danger').filter(function() {
				var style = $(this).attr('style');
				var id = $(this).attr('id');
				return $(this).is('p') && id && (!style || style.trim() === '');
			});

			if (errors.length === 0) {
					$(this).find('button[type="submit"]').prop('disabled', true).find('span').text('Guardando...');
			}
      setTimeout(() => {
        $(this).find('button[type="submit"]').prop('disabled', false).find('span').text('Guardar');

      }, 1000);
		});

   $('#spam_filter').on('hidden.bs.modal', function(event) {
    $('#spam_filter select').selectpicker('val','');
    $('#spam_filter textarea').val('');
    $('#spam_filter #spam_filter_additional').html('');
    $('.add-title').removeClass('hide');
    $('.edit-title').removeClass('hide');
  });
 });
  function manage_spam_filters(form) {
    var original_type = $('input[name="original_type"]').val();

    $('input[name="original_type"]').remove();
    var data = $(form).serialize();
    var url = form.action;
    $.post(url, data).done(function(response) {

      response = JSON.parse(response);

      if (response.success) {

        var type = $('select[name="type"]').selectpicker('val');
        $('.table-'+type).DataTable().ajax.reload();
        if(type != original_type){
          $('.table-'+original_type).DataTable().ajax.reload();
        }
        alert_float('success', response.message);
      }

      $('a[href="#'+type+'"]').click();

      $(form).trigger('reinitialize.areYouSure');
      $('#spam_filter').modal('hide');

    });
    return false;
  }

  function new_spam_filter(){
    $('#spam_filter').modal('show');
    $('.edit-title').addClass('hide');

    // Set the default select type selected by the active tab
    var activeTab = $('#filters_types').find('li.active a');
    var activeType = activeTab.attr('href');
     // Remove the # attribute, e.q. #subject
    activeType = activeType.substr(1);
    if(activeType) {
        $('select[name="type"]').selectpicker('val', activeType);
    }
  }

  function edit_spam_filter(invoker,id){
    var type = $(invoker).data('type');
    var value = $(invoker).data('value');
    $('#spam_filter_additional').append(hidden_input('id',id));
    $('#spam_filter_additional').append(hidden_input('original_type',type));
    $('#spam_filter select').selectpicker('val',type);
    $('#spam_filter textarea').val(value);
    $('#spam_filter').modal('show');
    $('.add-title').addClass('hide');
  }

</script>
</body>
</html>

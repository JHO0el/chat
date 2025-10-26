<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
    <div>
        <div class="row">
         <div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-12 col-md-auto mb-2">
					<h3 class="mb-0">Fuentes</h3>
				</div>
				<div class="col-auto">
                   <a href="#" onclick="new_source(); return false;" class="btn btn-primary pull-left display-block"><i class="fas fa-plus me-1"></i><?php echo _l('opportunity_new_source'); ?></a>
				</div>
				</div>
			</div>
            <div class="col-md-12">
                <div class="panel_s">
                    <?php if(count($sources) > 0){ ?>
                        <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            				<div class="">
                    <table class="table dt-table fs--1" data-order-col="1" data-order-type="asc">
                        <thead>
                            <th><?php echo _l('id'); ?></th>
                            <th><?php echo _l('opportunities_sources_table_name'); ?></th>
                            <th><?php echo _l('options'); ?></th>
                        </thead>
                        <tbody>
                            <?php foreach($sources as $source){ ?>
                            <tr>
                                <td><?php echo $source['id']; ?></td>
                                <td><a href="#" class="fw-bold" onclick="edit_source(this,<?php echo $source['id']; ?>); return false" data-name="<?php echo $source['name']; ?>"><?php echo $source['name']; ?></a><br />
                                    <span class="text-muted">
                                        <?php echo _l('opportunities_table_total',total_rows(db_prefix().'opportunities',array('source'=>$source['id']))); ?>
                                    </span>
                                </td>
                                <td >
                                    <div class="d-flex gap-2">
                                        <a href="#" onclick="edit_source(this,<?php echo $source['id']; ?>); return false" data-name="<?php echo $source['name']; ?>" class="btn btn-outline-warning btn-icon fs--2"><i class="fas fa-pencil"></i></a>
                                        <a href="<?php echo admin_url('opportunities/delete_source/'.$source['id']); ?>" class="btn btn-outline-danger btn-icon _delete"><i class="fas fa-trash fs--2"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                            </div></div>
                    <?php } else { ?>
                    <p class="no-margin"><?php echo _l('opportunities_sources_not_found'); ?></p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="source" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('opportunities/source'), ['id' => 'sources-form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('edit_source'); ?></span>
                    <span class="add-title"><?php echo _l('opportunity_new_source'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                        <?php echo render_input('name','opportunities_source_add_edit_name'); ?>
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
<?php init_tail(); ?>
<script>
    $(function(){
    	appValidateForm($('form'),{name:'required'},manage_opportunities_sources);
    	$('#source').on('hidden.bs.modal', function(event) {
    		$('#additional').html('');
    		$('#source input[name="name"]').val('');
    		$('.add-title').removeClass('hide');
    		$('.edit-title').removeClass('hide');
    	});

        $('#sources-form').submit(function() {
            var errors = $('#sources-form .text-danger').filter(function() {
                var style = $(this).attr('style');
                var id = $(this).attr('id');
                return $(this).is('p') && id && (!style || style.trim() === '');
            });

            if (errors.length === 0) {
                $(this).find('button[type="submit"]').prop('disabled', true).text('Guardando...');
            }
        });
    });
    function manage_opportunities_sources(form) {
    	var data = $(form).serialize();
    	var url = form.action;
    	$.post(url, data).done(function(response) {
    		window.location.reload();
    	});
    	return false;
    }
    function new_source(){
    	$('#source').modal('show');
    	$('.edit-title').addClass('hide');
    }
    function edit_source(invoker,id){
    	var name = $(invoker).data('name');
    	$('#additional').append(hidden_input('id',id));
    	$('#source input[name="name"]').val(name);
    	$('#source').modal('show');
    	$('.add-title').addClass('hide');
    }
</script>
</body>
</html>

<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="type" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <?php echo form_open(admin_url('contracts/type'), array('id'=>'contract-type-form')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('contract_type_edit'); ?></span>
                    <span class="add-title"><?php echo _l('new_contract_type'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                        <?php echo render_input('name', 'contract_type_name'); ?>
                    </div>
                    <div class="col-md-12">
                        <?php if(isset($contract_merge_fields)){ ?>
                           <p class="fs--1 mtop10 text-right py-0 my-0"><a href="#" class="fw-bold " onclick="slideToggle('.avilable_merge_fields'); return false;"><?php echo _l('available_merge_fields'); ?></a></p>
                           <div class=" avilable_merge_fields mtop15 d-none mb-2 mt-2" >
                              <ul class="list-group fs--1" style="height:300px !important; overflow-y: scroll !important;">
                                 <?php
                                 foreach($contract_merge_fields as $field){
                                   foreach($field as $f){
                                      echo '<li class="list-group-item"><b>'.$f['name'].'</b>  <a href="#" class="pull-right" onclick="insert_merge_field(this); return false">'.$f['key'].'</a></li>';
                                   }
                                }
                                ?>
                             </ul>
                          </div>
                       <?php } ?>
                    </div>
                    <div class="col-sm-12">
                        <?php echo render_textarea('template', 'template');?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" id="contract-type-form-btn" class="btn btn-success"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span></button>
            </div>
        </div><!-- /.modal-content -->
        <?php echo form_close(); ?>
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script>
  window.addEventListener('load',function(){
    //   appValidateForm($('#contract-type-form'),{name:'required', template: 'required'}, manage_contract_types);

      $('#type').on('hidden.bs.modal', function(event) {
        $('#additional').html('');

        tinymce.remove('#template');
        $('#type input[name="name"]').val('');
        $('textarea[name="template"]').val('');
        $('.add-title').removeClass('hide');
        $('.edit-title').removeClass('hide');
    });

    $('#contract-type-form').on('submit', function(e){
        e.preventDefault();

        tinymce.get('template').save();

        var data = $(this).serialize();
        var url = $(this).attr('action');
        if(data.name ===''){
            alert_float('danger', 'El nombre es un campo requerido');
            return;
        }
        else{

            $('#contract-type-form-btn').prop('disabled', true).find('span').text('Guardando...');
            $.post(url, data).done(function(response) {
                response = JSON.parse(response);
                if(response.success == true){
                    alert_float('success',response.message);
                    if($('body').hasClass('contract') && typeof(response.id) != 'undefined') {
                        var ctype = $('#contract_type');
                        ctype.find('option:first').after('<option value="'+response.id+'">'+response.name+'</option>');
                        ctype.selectpicker('val',response.id);
                        ctype.selectpicker('refresh');
                    }
                    $('#type').modal('hide');
                }
                else{
                    alert_float('danger',response.message);
                }
                if($.fn.DataTable.isDataTable('.table-contract-types')){
                    $('.table-contract-types').DataTable().ajax.reload();
                }

                setTimeout(() => {
                    $('#contract-type-form-btn').prop('disabled', false).find('span').text('Guardar');
                }, 500);
            });
        }

    });
  });

  function new_type(){
    $('#type').modal('show');
    $('.edit-title').addClass('hide');
    tinymce.remove('#template');
    init_editor('#template');
  }

  function edit_type(invoker,id){

    var name = $(invoker).data('name');
    var template = $(invoker).data('template');

    $('#additional').html(hidden_input('id', id));
    $('#type input[name="name"]').val(name);

    tinymce.remove('#template');

    $('#type textarea[name="template"]').val(template);

    init_editor('#template');

    $('#type').modal('show');
    $('.add-title').addClass('hide');
  }

  function insert_merge_field(field) {
    var key = $(field).text();
    tinymce.activeEditor.execCommand('mceInsertContent', false, key);
    }

</script>

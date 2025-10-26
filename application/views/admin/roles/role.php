<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
   <div class="row">
      <div class="col-md-7">
         <div class="panel_s">
            <div class="panel-body card p-4">
               <h4 class="no-margin">
                  <?php echo $title; ?>
               </h4>
               <hr class="hr-panel-heading" />
               <?php if(isset($role)){ ?>
               <a href="<?php echo admin_url('roles/role'); ?>" class="btn btn-primary pull-right mbot20 display-block"><i class="fas fa-plus me-1"></i><?php echo _l('new_role'); ?></a>
               <div class="clearfix"></div>
               <?php } ?>
               <?php echo form_open($this->uri->uri_string(),['id' => 'role-form']); ?>
               <?php if(isset($role)){ ?>
               <?php if(total_rows(db_prefix().'staff',array('role'=>$role->roleid)) > 0){ ?>
               <div class="alert alert-soft-warning bold">
                  <?php echo _l('change_role_permission_warning'); ?>
                  <div class="checkbox">
                     <input type="checkbox" name="update_staff_permissions" id="update_staff_permissions">
                     <label for="update_staff_permissions"><?php echo _l('role_update_staff_permissions'); ?></label>
                  </div>
               </div>
               <?php } ?>
               <?php } ?>
               <?php $attrs = (isset($role) ? array() : array('autofocus'=>true)); ?>
               <?php $value = (isset($role) ? $role->name : ''); ?>
               <?php echo render_input('name','role_add_edit_name',$value,'text',$attrs); ?>
                <?php
                  $permissionsData = [ 'funcData' => ['role'=> isset($role) ? $role : null ] ];
                  $this->load->view('admin/staff/permissions', $permissionsData);
               ?>
               <hr />
                  <button type="submit" class="btn btn-success pull-right"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span></button>
                  <?php echo form_close(); ?>
            </div>
         </div>
      </div>
      <?php if(isset($role_staff)) { ?>
      <div class="col-md-5">
         <div class="panel_s">
            <div class="panel-body card p-4">
               <h4 class="no-margin">
                  <?php echo _l('staff_which_are_using_role'); ?>
               </h4>
               <hr class="hr-panel-heading" />
               <div class="table-responsive">
                  <table class="table dt-table fs--1">
                     <thead>
                        <tr>
                           <th><?php echo _l('staff_dt_name'); ?></th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php foreach($role_staff as $staff) { ?>
                        <tr>
                           <td>
                              <?php
                                 echo '<a class="me-2" href="' . admin_url('staff/profile/' . $staff['staffid']) . '">' . staff_profile_image($staff['staffid'], [
                                   'staff-profile-image-small',
                                 ]) . '</a>';
                                 echo ' <a href="' . admin_url('staff/member/' . $staff['staffid']) . '">' . $staff['firstname'] . ' ' . $staff['lastname'] . '</a>';
                                 ?>
                           </td>
                        </tr>
                        <?php } ?>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
      <?php } ?>
   </div>
<?php init_tail(); ?>
<script>
   $(function(){
     appValidateForm($('form'),{name:'required'});

     $('#role-form').submit(function() {
            var errors = $('#role-form .text-danger').filter(function() {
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

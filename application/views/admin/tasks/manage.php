<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
   <div class="content fit">
      <div class="row">
         <div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
               <div class="col-auto mb-2">
                  <h2 class="mb-0">Tareas</h2>
               </div>
               <div class="col-auto">
                  <div class="row _buttons">
                     <div class="">
                        <?php if(has_permission('tasks','','create')){ ?>
                        <a href="#" onclick="new_task(<?php if($this->input->get('project_id')){ echo admin_url('tasks/task?rel_id='.$this->input->get('project_id').'&rel_type=project');} ?>); return false;" class="btn btn-primary pull-left new"><i class="fas fa-plus me-1"></i><?php echo _l('new_task'); ?></a>
                        <?php } ?>
                        <a href="<?php if(!$this->input->get('project_id')){ echo admin_url('tasks/switch_kanban/'.$switch_kanban); } else { echo admin_url('projects/view/'.$this->input->get('project_id').'?group=project_tasks'); }; ?>" class="btn btn-default mleft10 pull-left hidden-xs">
                           <?php if($switch_kanban == 1){ echo _l('switch_to_list_view');}else{echo _l('leads_switch_to_kanban');}; ?>
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-12">
            <div class="panel_s">
               <div class="panel-body">
                  <?php
                  if($this->session->has_userdata('tasks_kanban_view') && $this->session->userdata('tasks_kanban_view') == 'true') { ?>
                  <div class="col-3 offset-9">
                    <div data-toggle="tooltip" data-placement="bottom" data-title="<?php echo _l('search_by_tags'); ?>">
                         <div class="mb-0 row align-items-end">
                            <div class="col-9">
                               <label class="form-label" for="exampleFormControlInput">Buscar </label>
                               <input class="form-control" onkeyup="check_enter_search_task_kanban(event)" style="height: 38px !important;" name="search" id="exampleFormControlInput" type="text" placeholder="" />
                            </div>
                            <a class="btn btn-primary col-3" style="height:36px; width:50px" onclick="tasks_kanban()"><i class="fas fa-search"></i></a>
                         </div>
                     </div></div>
                  <div class="kan-ban-tab mt-3" id="kan-ban-tab">
                     <div class="row">
                        <div id="kanban-params">
                           <?php echo form_hidden('project_id',$this->input->get('project_id')); ?>
                        </div>
                        <div class="row mt-3 kanban-container-g" id="wrapper-kanban">
                           <div id="kan-ban" class="kanban-row"></div>
                        </div>
                        <div class="custom-scrollbar" id="custom-scrollbar">
                           <div id="scroll-track"></div>
                        </div>
                     </div>
                  </div>
                  <?php } else { ?>
                  <?php $this->load->view('admin/tasks/_summary',array('table'=>'.table-tasks')); ?>
                  <div class="row mt-2">
                     <div class="offset-xl-8 col-md-4 mt-4">
                        <?php if($this->session->has_userdata('tasks_kanban_view') && $this->session->userdata('tasks_kanban_view') == 'true') { ?>

                        <?php } else { ?>
                        <?php $this->load->view('admin/tasks/tasks_filter_by',array('view_table_name'=>'.table-tasks')); ?>
                           <a href="<?php echo admin_url('tasks/detailed_overview'); ?>" class="btn btn-default pull-right mright5"><?php echo _l('detailed_overview'); ?></a>
                        <?php } ?>
                     </div>
                  </div>
                  <a href="#" data-toggle="modal" data-target="#tasks_bulk_actions" class="hide bulk-actions-btn table-btn" data-table=".table-tasks"><?php echo _l('bulk_actions'); ?></a>
                  <div class="mx-n3 pt-3 mt-2 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1">
                     <?php $this->load->view('admin/tasks/_table',array('bulk_actions'=>true)); ?>
                  </div>
               <?php $this->load->view('admin/tasks/_bulk_actions'); ?>
               <?php } ?>
            </div>
         </div>
      </div>
   </div>
</div>
<?php init_tail(); ?>
<script>
   taskid = '<?php echo $taskid; ?>';
   $(function(){
       tasks_kanban();
   });
</script>
</body>
</html>

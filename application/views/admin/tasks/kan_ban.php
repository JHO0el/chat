<?php defined('BASEPATH') or exit('No direct script access allowed');

$where = array();
if($this->input->get('project_id')){
  $where['rel_id'] = $this->input->get('project_id');
  $where['rel_type'] = 'project';
}
foreach ($task_statuses as $status) {
  $total_pages = ceil($this->tasks_model->do_kanban_query($status['id'],$this->input->get('search'),1,true,$where)/get_option('tasks_kanban_limit'));
  ?>
  <ul class="col-11 col-lg-3 tasks-kanban" data-col-status-id="<?php echo $status['id']; ?>" data-total-pages="<?php echo $total_pages; ?>">
    <li class="kan-ban-col-wrapper">
      <div class="border-right panel_s">
        <div class="panel-heading-bg px-4 " >

          <!-- <div class="kan-ban-step-indicator<?php if($status['id'] == Tasks_model::STATUS_COMPLETE){ echo ' kan-ban-step-indicator-full'; } ?>"></div> -->
          <div class="d-flex align-items-center border-bottom py-3  fw-bold" style="border-bottom: 3px solid <?php echo $status['color']; ?> !important; " data-status-id="<?php echo $status['id']; ?>">
            <?php echo format_task_status($status['id'],false,true); ?>
          </div>
          <a href="#" onclick="return false;" class="pull-right color-white">
          </a>
        </div>
        <div class="kan-ban-content-wrapper"  style="max-height: auto !important;border-radius: 0px 0px 10px 10px;">
          <div class="kan-ban-content">
            <ul class="status tasks-status sortable relative" data-task-status-id="<?php echo $status['id']; ?>">
              <?php
              $tasks = $this->tasks_model->do_kanban_query($status['id'],$this->input->get('search'),1,false,$where);
              $total_tasks = count($tasks);
              foreach ($tasks as $task) {
                if ($task['status'] == $status['id']) {
                  $this->load->view('admin/tasks/_kan_ban_card',array('task'=>$task,'status'=>$status['id']));
                } } ?>
                <?php if($total_tasks > 0 ){ ?>
                <li class="text-center not-sortable kanban-load-more" data-load-status="<?php echo $status['id']; ?>">
                 <a href="#" class="btn btn-default  my-3 btn-block<?php if($total_pages <= 1){echo ' disabled';} ?>" data-page="1" onclick="kanban_load_more(<?php echo $status['id']; ?>,this,'tasks/tasks_kanban_load_more',265,360); return false;";><?php echo _l('load_more'); ?></a>
               </li>
               <?php } ?>
               <li class="text-center not-sortable mb-5  kanban-empty<?php if($total_tasks > 0){echo ' hide';} ?>">
                <h5 class=" my-3 fs--0 pb-3">
                  <i class="fas fa-question-circle" aria-hidden="true"></i><br /><br />
                  <?php echo _l('no_tasks_found'); ?></h5>
                </li>
              </ul>
            </div>
          </div>
        </li>
      </ul>
      <?php } ?>

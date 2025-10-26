<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row mt-3 justify-content-center">
 <?php
 $statuses = $this->tickets_model->get_ticket_status();
 ?>
 <div class="_filters _hidden_inputs hidden tickets_filters">
  <?php
  echo form_hidden('my_tickets');
  echo form_hidden('contacts_view');
  if(is_admin()){
    $ticket_assignees = $this->tickets_model->get_tickets_assignes_disctinct();
    foreach($ticket_assignees as $assignee){
      echo form_hidden('ticket_assignee_'.$assignee['assigned']);
    }
  }
  foreach($statuses as $status){
    $val = '';
    if($chosen_ticket_status != ''){
      if($chosen_ticket_status == $status['ticketstatusid']){
        $val = $chosen_ticket_status;
      }
    } else {
      if(in_array($status['ticketstatusid'], $default_tickets_list_statuses)){
        $val = 1;
      }
    }
    echo form_hidden('ticket_status_'.$status['ticketstatusid'],$val);
  } ?>
</div>
<div class="col-md-12">
  <!-- <h4 class="no-margin"><?php echo _l('tickets_summary'); ?></h4> -->
  </div>
  <div class="d-flex justify-content-center ">
                  <div class="d-flex flex-row card  pb-2 pt-2 stats-container" >
  <?php
  $where = '';
  if (!is_admin()) {
    if (get_option('staff_access_only_assigned_departments') == 1) {
      $departments_ids = array();
      if (count($staff_deparments_ids) == 0) {
        $departments = $this->departments_model->get();
        foreach($departments as $department){
          array_push($departments_ids,$department['departmentid']);
        }
      } else {
       $departments_ids = $staff_deparments_ids;
     }
     if(count($departments_ids) > 0){
      $where = 'AND department IN (SELECT departmentid FROM '.db_prefix().'staff_departments WHERE departmentid IN (' . implode(',', $departments_ids) . ') AND staffid="'.get_staff_user_id().'")';
    }
  }
}
$icon_names = [
  1 => 'uil-file-bookmark-alt',
  2 => 'uil-file-export',
  3 => 'uil-file-check-alt',
  4 => 'uil-file-exclamation-alt',
  5 => 'uil-file-shield-alt',
];
foreach($statuses as $status){
  $_where = '';
  if($where == ''){
    $_where = 'status='.$status['ticketstatusid'];
  } else{
    $_where = 'status='.$status['ticketstatusid'] . ' '.$where;
  }
  if(isset($project_id)){
    $_where = $_where . ' AND project_id='.$project_id;
  }

  if(get_staff_company_id()){
    $_where .='   AND companyid='. get_staff_company_id();
  }

  ?>
  <div class="px-4 py-1 text-center">
    <a href="#" data-cview="ticket_status_<?php echo $status['ticketstatusid']; ?>" onclick="dt_custom_view('ticket_status_<?php echo $status['ticketstatusid']; ?>','.tickets-table','ticket_status_<?php echo $status['ticketstatusid']; ?>',true); return false;">
      <span class="uil fs-2 lh-1 <?php echo isset($icon_names[$status['ticketstatusid']]) ? $icon_names[$status['ticketstatusid']] : ''; ?> text-primary"></span>
      <p class="fs-2 mb-0 fw-bolder pt-0 text-black"><?php echo total_rows(db_prefix().'tickets',$_where); ?></p>
      <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark">
        <?php echo ticket_status_translate($status['ticketstatusid']); ?>
      </p>
    </a>
  </div>
  <?php } ?>
</div>
</div>
</div>

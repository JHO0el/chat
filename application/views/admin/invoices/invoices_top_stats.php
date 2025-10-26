<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div id="stats-top" class="d-none">
  <!-- <div class="col-8 col-md-4 col-xl-3 leads-filter-column">
      <div class="form-group" id="report-time">
         <label for="months-report" class="form-label"><?php echo _l('period_datepicker'); ?></label><br />
         <select class="selectpicker" name="invoices_total_years" onchange="init_invoices_total();" id="select-form-invoice" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
               <option value="this_week">Esta semana</option>
               <option value="last_week">Ultima semana</option>
               <option value="today">Hoy</option>
               <option value="this_month"><?php echo _l('this_month'); ?></option>
               <option value="last_month"><?php echo _l('last_month'); ?></option>
               <option value="this_year"><?php echo _l('this_year'); ?></option>
               <option value="last_year"><?php echo _l('last_year'); ?></option>
               <option value="custom"><?php echo _l('period_datepicker'); ?></option>
         </select>
      </div>
      <div id="date-range-invoice" class="hide mbot15">
         <div class="row">
               <div class="col-md-6">
                  <label for="report-from" class="form-label"><?php echo _l('report_sales_from_date'); ?></label>
                  <div class="input-group date">
                     <input type="text" class="form-control datepicker"onchange="init_invoices_total();" id="report-from" name="start_date">
                     <div class="input-group-text">
                     <i class="fa fa-calendar calendar-icon"></i>
                     </div>
                  </div>
               </div>
               <div class="col-md-6">
                  <label for="report-to" class="form-label"><?php echo _l('report_sales_to_date'); ?></label>
                  <div class="input-group date">
                     <input type="text" class="form-control datepicker"onchange="init_invoices_total();"  id="report-to" name="end_date">
                     <div class="input-group-text">
                     <i class="fa fa-calendar calendar-icon"></i>
                     </div>
                  </div>
               </div>
         </div>
      </div>
   </div> -->
  <div id="invoices_total"></div>
  <div class="panel_s mtop20">
    <div class="panel-body card px-4 py-2">
      <?php
      $where_all = '';
      $has_permission_view = has_permission('invoices','','view');

      if(get_staff_company_id()){
        $where_all .= 'companyid='.get_staff_company_id() . ' AND ';
      }
      if(isset($project)){
        $where_all .= 'project_id='.$project->id . ' AND ';
      }
      if(!$has_permission_view){
        $where_all .= get_invoices_where_sql_for_staff(get_staff_user_id());
      }
      $where_all = trim($where_all);
      if(endsWith($where_all,' AND')) {
        $where_all = substr_replace($where_all, '', -4);
      }
      $total_invoices = total_rows(db_prefix().'invoices',$where_all);
      ?>
      <div class="row text-left quick-top-stats">
        <?php foreach($invoices_statuses as $status){
            if($status == Invoices_model::STATUS_CANCELLED){
              continue;
            }

            $where = array('status'=>$status);
            if(get_staff_company_id()){
              $where['companyid'] = get_staff_company_id();
            }
            if(isset($project)){
            $where['project_id'] = $project->id;
          }
          if(!$has_permission_view){
            $where['addedfrom'] = get_staff_user_id();
          }
          $total_by_status = total_rows(db_prefix().'invoices',$where);
          $percent = ($total_invoices > 0 ? number_format(($total_by_status * 100) / $total_invoices,2) : 0);
          ?>
          <div class="col-lg-5ths col-md-5ths mb-2">
            <div class="row">
              <div class="col-12 col-md-12 mt-1">
                <div class="d-flex justify-content-between">
                  <a href="#" class="fs--1 fw-bold" data-cview="invoices_<?php echo $status; ?>" onclick="dt_custom_view('invoices_<?php echo $status; ?>','.table-invoices','invoices_<?php echo $status; ?>',true); return false;">
                  <?php echo format_invoice_status($status,'',false); ?>
                  </a>
                  <div class="text-right fs--2">
                  <p class="fw-bold fs--1 mb-0"><?php echo $total_by_status; ?> / <?php echo $total_invoices; ?></p>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-12 mt-1">
                <div class="progress no-margin">
                  <div class="progress-bar progress-bar-<?php echo get_invoice_status_label($status); ?>" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 0%" data-percent="<?php echo $percent; ?>">
                  </div>
                </div>
              </div>
            </div>
          </div>
      <?php } ?>
    </div>
  </div>
</div>
<hr />
</div>

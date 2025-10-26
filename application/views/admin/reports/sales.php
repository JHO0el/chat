<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
   <div id="wrapper ">
      <div class="row ms-2">
         <div class="col-md-12 card py-4 px-4">
            <div class="panel_s ">
               <div class="panel-body report-buttons">
                  <div class="row">
                     <div class="col-md-4 border-right">
                        <div class="d-flex align-items-center">
                           <div class="d-flex bg-info-100 rounded-circle flex-center me-2" style="width:24px; height:24px">
                              <span class="fa fa-balance-scale fs--1" ></span>
                           </div>
                           <div>
                           <h4 class="no-margin fw-bold fs-0"> <?php echo _l('sales_report_heading'); ?></h4>
                           </div>
                        </div>
                      <hr />
                        <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'invoices-report'); return false;"><i class="fas fa-file-invoice me-1" aria-hidden="true"></i> <?php echo _l('invoice_report'); ?></a>
                        <hr class="hr-10" />
                        <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'items-report'); return false;"><i class="far fa-check-square me-1" aria-hidden="true"></i> <?php echo _l('items_report'); ?></a>
                      <hr class="hr-10" />
                        <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'payments-received'); return false;"><i class="fas fa-money-bill-wave-alt me-1" aria-hidden="true"></i> <?php echo _l('payments_received'); ?></a>
                      <hr class="hr-10" />
                        <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'credit-notes'); return false;"><i class="far fa-clipboard me-1" aria-hidden="true"></i> <?php echo _l('credit_notes_report'); ?></a>
                      <hr class="hr-10" />
                      <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'proposals-report'); return false;"><i class="far fa-file-archive me-1" aria-hidden="true"></i> <?php echo _l('proposals_report'); ?></a></p>
                      <hr class="hr-10" />
                        <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'estimates-report'); return false;"><i class="far fa-file-alt me-1" aria-hidden="true"></i> <?php echo _l('estimates_report'); ?></a>
                      <hr class="hr-10" />
                        <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'customers-report'); return false;"><i class="fas fa-user-tag me-1" aria-hidden="true"></i> <?php echo _l('report_sales_type_customer'); ?></a>

                      <?php if(total_rows(db_prefix().'invoices',array('status'=>5)) > 0){ ?>
                      <hr class="hr-10" />
                      <p class="text-danger">
                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i> <?php echo _l('sales_report_cancelled_invoices_not_included'); ?>
                     </p>
                     <?php } ?>
                  </div>
                  <div class="col-md-4 border-right">
                     <div class="d-flex align-items-center">
                        <div class="d-flex bg-info-100 rounded-circle flex-center me-2" style="width:24px; height:24px">
                           <span class="fa fa-area-chart fs--1" ></span>
                        </div>
                        <div>
                           <h4 class="no-margin fw-bold fs-0"> <?php echo _l('charts_based_report'); ?></h4>
                        </div>
                     </div>
                    <hr />
                    <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'total-income'); return false;"><i class="far fa-map me-1" aria-hidden="true"></i> <?php echo _l('report_sales_type_income'); ?></a>
                    <hr class="hr-10" />
                    <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'payment-modes'); return false;"><i class="fas fa-table me-1" aria-hidden="true"></i> <?php echo _l('payment_modes_report'); ?></a>
                    <hr class="hr-10" />
                    <a href="#" class="fw-medium  fs--1 me-1" onclick="init_report(this,'customers-group'); return false;"><i class="fas fa-receipt me-1" aria-hidden="true"></i> <?php echo _l('report_by_customer_groups'); ?></a>
                 </div>
                 <div class="col-md-4">
                      <div class="border-radius-4">
                        <div class="p8">
                             <?php if(isset($currencies)){ ?>
                  <div id="currency" class="form-group hide">
                     <label for="currency" class="form-label"><i class="fa fa-question-circle" data-toggle="tooltip" title="<?php echo _l('report_sales_base_currency_select_explanation'); ?>"></i> <?php echo _l('currency'); ?></label><br />
                     <select class="selectpicker" name="currency" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                        <?php foreach($currencies as $currency){
                           $selected = '';
                           if($currency['isdefault'] == 1){
                              $selected = 'selected';
                           }
                           ?>
                           <option value="<?php echo $currency['id']; ?>" <?php echo $selected; ?>><?php echo $currency['name']; ?></option>
                           <?php } ?>
                        </select>
                     </div>
                     <?php } ?>
                     <div id="income-years" class="hide mbot15">
                        <label for="payments_years"c  class="form-label"><?php echo _l('year'); ?></label><br />
                        <select class="selectpicker" name="payments_years" data-width="100%" onchange="total_income_bar_report();" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                           <?php foreach($payments_years as $year) { ?>
                           <option value="<?php echo $year['year']; ?>"<?php if($year['year'] == date('Y')){echo 'selected';} ?>>
                              <?php echo $year['year']; ?>
                           </option>
                           <?php } ?>
                        </select>
                     </div>
                     <div class="form-group hide" id="report-time">
                        <label for="months-report" class="form-label"><?php echo _l('period_datepicker'); ?></label><br />
                        <select class="selectpicker" name="months-report" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                           <option value=""><?php echo _l('report_sales_months_all_time'); ?></option>
                           <option value="this_month"><?php echo _l('this_month'); ?></option>
                           <option value="1"><?php echo _l('last_month'); ?></option>
                           <option value="this_year"><?php echo _l('this_year'); ?></option>
                           <option value="last_year"><?php echo _l('last_year'); ?></option>
                           <option value="3" data-subtext="<?php echo _d(date('Y-m-01', strtotime("-2 MONTH"))); ?> - <?php echo _d(date('Y-m-t')); ?>"><?php echo _l('report_sales_months_three_months'); ?></option>
                           <option value="6" data-subtext="<?php echo _d(date('Y-m-01', strtotime("-5 MONTH"))); ?> - <?php echo _d(date('Y-m-t')); ?>"><?php echo _l('report_sales_months_six_months'); ?></option>
                           <option value="12" data-subtext="<?php echo _d(date('Y-m-01', strtotime("-11 MONTH"))); ?> - <?php echo _d(date('Y-m-t')); ?>"><?php echo _l('report_sales_months_twelve_months'); ?></option>
                           <option value="custom"><?php echo _l('period_datepicker'); ?></option>
                        </select>
                     </div>
                     <div id="date-range" class="hide mbot15">
                        <div class="row">
                           <div class="col-md-6">
                              <label for="report-from" class="control-label"><?php echo _l('report_sales_from_date'); ?></label>
                              <div class="input-group date">
                                 <input type="text" class="form-control datepicker" id="report-from" name="report-from">
                                 <div class="input-group-addon">
                                    <i class="fa fa-calendar calendar-icon"></i>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <label for="report-to" class="control-label"><?php echo _l('report_sales_to_date'); ?></label>
                              <div class="input-group date">
                                 <input type="text" class="form-control datepicker" disabled="disabled" id="report-to" name="report-to">
                                 <div class="input-group-addon">
                                    <i class="fa fa-calendar calendar-icon"></i>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                        </div>
                      </div>
                  </div>
               </div>
               <div id="report" class="hide">
               <hr class="hr-panel-heading" />
               <h5 class="no-mtop fs--0"><?php echo _l('reports_sales_generated_report'); ?></h5>
               <hr class="hr-panel-heading" />
               <?php $this->load->view('admin/reports/includes/sales_income'); ?>
               <?php $this->load->view('admin/reports/includes/sales_payment_modes'); ?>
               <?php $this->load->view('admin/reports/includes/sales_customers_groups'); ?>
               <?php $this->load->view('admin/reports/includes/sales_customers'); ?>
               <?php $this->load->view('admin/reports/includes/sales_invoices'); ?>
               <?php $this->load->view('admin/reports/includes/sales_credit_notes'); ?>
               <?php $this->load->view('admin/reports/includes/sales_items'); ?>
               <?php $this->load->view('admin/reports/includes/sales_estimates'); ?>
               <?php $this->load->view('admin/reports/includes/sales_payments'); ?>
               <?php $this->load->view('admin/reports/includes/sales_proposals'); ?>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<?php init_tail(); ?>
<?php $this->load->view('admin/reports/includes/sales_js'); ?>
<script>
      var mainContent = $(".content:eq(1)");
      var loadContent = $("#loadx");
      loadContent.css("display","none")
      mainContent.css("display", "block");
      clearInterval(intervalID);
</script>
</body>
</html>

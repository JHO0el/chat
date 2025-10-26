<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row">
   <div class="col-md-12 simple-bootstrap-select mbot5">
      <!-- <select data-show-subtext="true" data-width="auto" class="selectpicker" name="total_currency" onchange="init_invoices_total();">
         <?php foreach($invoices_total_currencies as $currency){
            $selected = '';
            if(!$this->input->post('currency')){
              if($currency['isdefault'] == 1 || isset($_currency) && $_currency == $currency['id']){
                $selected = 'selected';
              }
            } else {
              if($this->input->post('currency') == $currency['id']){
                  $selected = 'selected';
              }
            }
            ?>
         <option value="<?php echo $currency['id']; ?>" <?php echo $selected; ?> data-subtext="<?php echo $currency['name']; ?>">
          <?php echo $currency['symbol']; ?>
          </option>
         <?php } ?>
      </select> -->
      <!-- <select data-none-selected-text="<?php echo date('Y'); ?>" data-width="auto" class="selectpicker" name="invoices_total_years" onchange="init_invoices_total();" multiple="true" id="invoices_total_years">
         <?php foreach($invoices_years as $year){ ?>
         <option value="<?php echo $year['year']; ?>"<?php if($this->input->post('years') && in_array($year['year'], $this->input->post('years')) || !$this->input->post('years') && date('Y') == $year['year']){echo ' selected'; } ?>><?php echo $year['year']; ?></option>
         <?php } ?>
      </select> -->
   </div>

   <div class="col-8 col-sm-12 col-md-9 leads-filter-column mb-4">
      <div class="row">

         <div class="form-group col-md-4" id="report-time">
            <label for="months-report" class="form-label"><?php echo _l('period_datepicker'); ?></label><br />
            <select class="selectpicker" name="invoices_total_years" onchange="init_invoices_total();" id="select-form-invoice" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                  <option value="this_week"  <?php if($this->input->post('range')==='this_week'){ echo 'selected';} ?> >Esta semana</option>
                  <option value="last_week"  <?php if($this->input->post('range')==='last_week'){ echo 'selected';} ?> >Ultima semana</option>
                  <option value="today" <?php if($this->input->post('range')==='today'){ echo 'selected';} ?>>Hoy</option>
                  <option value="this_month" <?php if($this->input->post('range')==='this_month'){ echo 'selected';} ?>><?php echo _l('this_month'); ?></option>
                  <option value="last_month" <?php if($this->input->post('range')==='last_month'){ echo 'selected';} ?>><?php echo _l('last_month'); ?></option>
                  <option value="this_year" <?php if($this->input->post('range')==='this_year'){ echo 'selected';} ?>><?php echo _l('this_year'); ?></option>
                  <option value="last_year" <?php if($this->input->post('range')=== 'last_year'){ echo 'selected';} ?>><?php echo _l('last_year'); ?></option>
                  <option value="custom" <?php if($this->input->post('range')=== 'custom'){ echo 'selected';} ?>><?php echo _l('period_datepicker'); ?></option>
            </select>
         </div>
         <div id="date-range-invoice" class="<?php if($this->input->post('range')!=='custom'){ echo 'hide';} ?>  mbot15 col-md-8">
            <div class="row">
                  <div class="col-md-6">
                     <label for="report-from" class="form-label"><?php echo _l('report_sales_from_date'); ?></label>
                     <div class="input-group date">
                        <input type="text" class="form-control datepicker" style="height: 40px; !important" onchange="init_invoices_total();" value="<?php echo $this->input->post('start_date') ?>" id="report-from" name="start_date" autocomplete="off">
                        <div class="input-group-text">
                        <i class="fa fa-calendar calendar-icon"></i>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <label for="report-to" class="form-label"><?php echo _l('report_sales_to_date'); ?></label>
                     <div class="input-group date">
                        <input type="text" class="form-control datepicker" style="height: 40px; !important" onchange="init_invoices_total();"  value="<?php echo $this->input->post('end_date') ?>"  id="report-to" name="end_date" autocomplete="off">
                        <div class="input-group-text">
                        <i class="fa fa-calendar calendar-icon"></i>
                        </div>
                     </div>
                  </div>
            </div>
         </div>
      </div>

   </div>

   <div class="clearfix"></div>

   <div class="px-3 mb-0  d-flex justify-content-center mb-3">
      <div class="d-flex flex-row card  pb-2 pt-2 stats-container" >
         <div class="px-4 py-1 text-center">
            <span class="uil fs-2 lh-1 uil-file-upload-alt text-primary"></span>
            <p class="fs-1 mb-0 fw-bolder pt-0"><?php echo app_format_money($total_result['due'], $total_result['currency']); ?></p>
            <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark">Facturas pendientes</p>
         </div>
         <div class="px-4 py-1 text-center">
            <span class="uil fs-2 lh-1 uil-file-info-alt text-primary"></span>
            <p class="fs-1 mb-0 fw-bolder pt-0"><?php echo app_format_money($total_result['overdue'], $total_result['currency']); ?></p>
            <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark">Facturas vencidas</p>
         </div>
         <div class="px-4 py-1 text-center">
            <span class="uil fs-2 lh-1 uil-file-check-alt text-primary"></span>
            <p class="fs-1 mb-0 fw-bolder pt-0"><?php echo app_format_money($total_result['paid'], $total_result['currency']); ?></p>
            <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark">Facturas pagadas</p>
         </div>
         <div class="px-4 py-1 text-center">
            <span class="uil fs-2 lh-1 uil-file-graph text-primary"></span>
            <p class="fs-1 mb-0 fw-bolder pt-0"><?php echo app_format_money($total_result['total'], $total_result['currency']); ?></p>
            <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark">Total facturado</p>
         </div>
      </div>
   </div>
</div>

<script>
   (function() {
     if(typeof(init_selectpicker) == 'function'){
        init_selectpicker();
      }
      init_datepicker();

   })();

   $('select[id="select-form-invoice"]').on('change', function () {
    var val = $(this).val();
    var date_range = $('#date-range-invoice');
    if (val == 'custom') {
        date_range.addClass('fadeIn').removeClass('hide');
        return;
    } else {
        if (!date_range.hasClass('hide')) {
            date_range.removeClass('fadeIn').addClass('hide');
        }
    }
});

</script>

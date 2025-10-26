<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="row align-items-center justify-content-between g-2 mb-6">
                   <div class="col-auto mb-2">
                        <h3 class="mb-0">Oportunidades - Actividades por Asesor</h3>
                    </div>
                    <div class="col-auto">
                    <a href="<?php echo admin_url('reports/opportunities'); ?>" class="btn btn-primary"><i class="fas fa-table me-1"></i><?php echo _l('switch_to_general_report'); ?></a>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
        </div>
        <div class="col-md-12 animated fadeIn">
            <div class="panel_s">
                <div class="panel-body card p-3">
                    <div class="">
                        <div class="row align-items-start ">
                            <div class="col-8 col-md-4 col-xl-2 opportunities-filter-column">
                                <label for="months-report" class="form-label">Asesor</label></label><br />
                                <?php echo render_select('staff-chart',$staff,array('staffid',array('firstname','lastname')),null,null,array('data-width'=>'100%','data-none-selected-text'=>_l('opportunities_dt_assigned')),array(),'no-mbot'); ?>

                            </div>
                            <div class="col-8 col-md-4 col-xl-3 opportunities-filter-column">
                                <div class="form-group" id="report-time">
                                    <label for="months-report" class="form-label"><?php echo _l('period_datepicker'); ?></label><br />
                                    <select class="selectpicker" id="selectform" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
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
                                <div id="date-range" class="hide mbot15">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="report-from" class="form-label"><?php echo _l('report_sales_from_date'); ?></label>
                                            <div class="input-group date">
                                                <input type="text" class="form-control datepicker" id="report-from" name="report-from">
                                                <div class="input-group-text">
                                                <i class="fa fa-calendar calendar-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="report-to" class="form-label"><?php echo _l('report_sales_to_date'); ?></label>
                                            <div class="input-group date">
                                                <input type="text" class="form-control datepicker" disabled="disabled" id="report-to" name="report-to">
                                                <div class="input-group-text">
                                                <i class="fa fa-calendar calendar-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 col-md-2 col-md-5 " style="margin-bottom:2px">
                                <button class="btn btn-primary mb-sm-0 mt-4 "  id="search-button" onclick="showStaffByCreatedOpportunitiesChart()"><i class="fas fa-search me-2"></i>Buscar</button>
                            </div>
                        </div>
                        <figure class="highcharts-figure">
                            <div id="container4" class="mt-5"></div>
                        </figure>

                        <figure class="highcharts-figure">
                            <div id="container3" class="mt-5"></div>
                        </figure>
                        <figure class="highcharts-figure">
                            <div id="container" class="mt-5"></div>
                        </figure>
                        <!---->
                        <!-- <div>
                            <div class="col-md-3 opportunities-filter-column">
                                <label for="months-report" class="form-label">Asesor</label></label><br />
                                <?php echo render_select('staff-chart',$staff,array('staffid',array('firstname','lastname')),null,null,array('data-width'=>'100%','data-none-selected-text'=>_l('opportunities_dt_assigned')),array(),'no-mbot'); ?>
                                <div class="form-group" id="report-time">
                                    <label for="months-report" class="form-label"><?php echo _l('period_datepicker'); ?></label><br />
                                    <select class="selectpicker" id="selectform2" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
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
                                <div id="date-range2" class="hide mbot15">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="report-from" class="form-label"><?php echo _l('report_sales_from_date'); ?></label>
                                            <div class="input-group date">
                                                <input type="text" class="form-control datepicker" id="report-from2" name="report-from2">
                                                <div class="input-group-text">
                                                <i class="fa fa-calendar calendar-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="report-to" class="form-label"><?php echo _l('report_sales_to_date'); ?></label>
                                            <div class="input-group date">
                                                <input type="text" class="form-control datepicker" disabled="disabled" id="report-to2" name="report-to2">
                                                <div class="input-group-text">
                                                <i class="fa fa-calendar calendar-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-phoenix-primary mb-2 mb-sm-0 mt-3" onclick="showStaffByActivityOpportunitiesChart ()">Buscar</button>
                            </div>

                        </div> -->
                        <figure class="highcharts-figure">
                            <div id="container2" class="mt-5"></div>
                        </figure>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php init_tail(); ?>
<script>
  $('#search-button').click(function(){
    $(this).prop('disabled', true).text('Buscando...');
  });
  getActivityOpportunitiesStats();
  getGeneralOpportunitiesStats();
  showStaffByCreatedOpportunitiesChart();
  showStaffByActivityOpportunitiesChart();
</script>
</body>
</html>

<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="row align-items-center justify-content-between g-2 mb-6">
                   <div class="col-auto mb-2">
                        <h3 class="mb-0">Clientes potenciales</h3>
                    </div>
                    <div class="col-auto">
                        <a href="<?php echo admin_url('reports/leads?type=staff'); ?>" class="btn btn-primary"><i class="far fa-hdd me-1"></i><?php echo _l('switch_to_general_report'); ?></a>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                    </div>
                </div>
            </div>
            <div class="col-md-6 animated fadeIn ">
                <div class="panel_s card">
                    <div class="panel-heading">
                        <h5>
                            <?php echo _l('report_this_week_leads_conversions'); ?>
                        </h5>
                    </div>
                    <div class="panel-body mt-3">
                        <canvas class="leads-this-week" height="150" id="leads-this-week"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animated fadeIn">
                <div class="panel_s card">
                    <div class="panel-heading">
                    <h5>
                        <?php echo _l('report_leads_sources_conversions'); ?>
                        </h5>
                    </div>
                    <div class="panel-body mt-3">
                       <canvas class="leads-sources-report" height="150" id="leads-sources-report"></canvas>
                   </div>
               </div>
           </div>
           <div class="col-md-12 animated fadeIn">
            <div class="panel_s">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3 mt-3">
                            <label for="report-from"  class="form-label"><?php echo _l('report_leads_monthly_conversions'); ?></label>
                            <?php
                            echo '<select name="month" id="report-from" class="selectpicker" data-none-selected-text="'._l('dropdown_non_selected_tex').'">' . PHP_EOL;
                            for ($m=1; $m<=12; $m++) {
                             $_selected = '';
                             if($m == date('m')){
                              $_selected  = ' selected';
                          }
                          echo '  <option value="' . $m . '"'.$_selected.'>' . _l(date('F', mktime(0,0,0,$m,1))) . '</option>' . PHP_EOL;
                      }
                      echo '</select>' . PHP_EOL;
                      ?>
                  </div>
              </div>
              <div class="relative" style="max-height:400px;">
                <canvas class="leads-monthly chart mtop20" id="leads-monthly" height="400"></canvas>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<?php init_tail(); ?>
<script>
    var MonthlyLeadsChart;
    $(function(){
        $.get(admin_url + 'reports/leads_monthly_report/' + $('select[name="month"]').val(), function(response) {
            var ctx = $('#leads-monthly').get(0).getContext('2d');
            MonthlyLeadsChart = new Chart(ctx,{
                'type':'bar',
                data:response,
                options:{
                    responsive:true,
                    legend: {
                        display: false,
                    },
                    scales: {
                        yAxes: [{
                          ticks: {
                            beginAtZero: true,
                        }
                    }]
                },
            },
        });
        }, 'json');
        $('select[name="month"]').on('change', function() {
            MonthlyLeadsChart.destroy();
            $.get(admin_url + 'reports/leads_monthly_report/' + $('select[name="month"]').val(), function(response) {
                var ctx = $('#leads-monthly').get(0).getContext('2d');
                MonthlyLeadsChart = new Chart(ctx,{
                    'type':'bar',
                    data:response,
                    options:{
                        responsive:true,
                        maintainAspectRatio:false,
                        legend: {
                            display: false,
                        },
                        scales: {
                            yAxes: [{
                              ticks: {
                                beginAtZero: true,
                            }
                        }]
                    },
                },
            });
            }, 'json');
        });

        new Chart($("#leads-this-week"),{
            type:'pie',
            data:<?php echo $leads_this_week_report; ?>,
            option:{responsive:true}
        });

        new Chart($('#leads-sources-report'),{
            type:'bar',
            data:<?php echo $leads_sources_report; ?>,
            options:{
                responsive:true,
                legend: {
                    display: false,
                },
                scales: {
                    yAxes: [{
                      ticks: {
                        beginAtZero: true,
                    }
                }]
            },
        },
    });
    });
</script>
</body>
</html>

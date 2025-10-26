<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
    <div class="content fit">
        <div class="row ">
            <div class="col-xl-12">
                <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                    <div class="col-auto mb-2">
                        <h2 class="mb-0">Contratos</h2>
                    </div>
                    <div class="col-auto">
                        <a href="#" onclick="slideToggle('.stats-contract'); return false;" class="pull-right btn btn-default mleft5 btn-with-tooltip" data-toggle="tooltip" aria-label="Ver estadísticas rápidas" data-bs-original-title="Ver estadísticas rápidas"><svg class="svg-inline--fa fa-chart-bar" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chart-bar" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M32 32C49.67 32 64 46.33 64 64V400C64 408.8 71.16 416 80 416H480C497.7 416 512 430.3 512 448C512 465.7 497.7 480 480 480H80C35.82 480 0 444.2 0 400V64C0 46.33 14.33 32 32 32zM128 128C128 110.3 142.3 96 160 96H352C369.7 96 384 110.3 384 128C384 145.7 369.7 160 352 160H160C142.3 160 128 145.7 128 128zM288 192C305.7 192 320 206.3 320 224C320 241.7 305.7 256 288 256H160C142.3 256 128 241.7 128 224C128 206.3 142.3 192 160 192H288zM416 288C433.7 288 448 302.3 448 320C448 337.7 433.7 352 416 352H160C142.3 352 128 337.7 128 320C128 302.3 142.3 288 160 288H416z"></path></svg><!-- <i class="fa fa-bar-chart"></i> Font Awesome fontawesome.com --></a>
                        <?php if(has_permission('contracts','','create')){ ?>
                            <a href="<?php echo admin_url('contracts/contract'); ?>" class="btn btn-primary pull-left display-block"><i class="fas fa-plus me-1"></i><?php echo _l('new_contract'); ?></a>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body _buttons mt-0">
                        <div class="row justify-content-center" id="contract_summary">
                            <div class="d-flex justify-content-center">
                                <div class="d-flex flex-row card pb-2 pt-2 stats-container">
                                    <div class="px-4 py-1 text-center ">
                                        <span class="uil fs-2 lh-1 uil-file-check text-primary"></span>
                                        <p class="fs-2 mb-0 fw-bolder pt-0"><?php echo $count_active; ?></p>
                                        <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"><?php echo _l('contract_summary_active'); ?></p>
                                    </div>
                                    <div class="px-4 py-1 text-center ">
                                        <span class="uil fs-2 lh-1 uil-file-exclamation-alt text-primary"></span>
                                        <p class="fs-2 mb-0 fw-bolder pt-0"><?php echo $count_expired; ?></p>
                                        <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"><?php echo _l('contract_summary_expired'); ?></p>
                                    </div>
                                    <div class="px-4 py-1 text-center ">
                                        <span class="uil fs-2 lh-1 uil-file-redo-alt text-primary"></span>
                                        <p class="fs-2 mb-0 fw-bolder pt-0"><?php echo count($expiring); ?></p>
                                        <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"><?php echo _l('contract_summary_about_to_expire'); ?></p>
                                        </div>
                                    <div class="px-4 py-1 text-center ">
                                        <span class="uil fs-2 lh-1 uil-file-upload-alt text-primary"></span>
                                        <p class="fs-2 mb-0 fw-bolder pt-0"><?php echo $count_recently_created; ?></p>
                                        <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"><?php echo _l('contract_summary_recently_added'); ?></p>
                                    </div>
                                    <div class="px-4 py-1 text-center ">
                                        <span class="uil fs-2 lh-1 uil-file-times-alt text-primary"></span>
                                        <p class="fs-2 mb-0 fw-bolder pt-0"><?php echo $count_trash; ?></p>
                                        <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"><?php echo _l('contract_summary_trash'); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="d-flex justify-content-end mt-2">
                                    <?php $this->load->view('admin/contracts/filters'); ?>
                                </div>
                            </div>
                                    <div class="row stats-contract" style="display:none">
                                        <div class="col-md-6 border-right text-center">
                                            <h6><?php echo _l('contract_summary_by_type'); ?></h6>
                                            <div class="relative" style="max-height:400px">
                                                <canvas class="chart" height="300" style="display:inline"  id="contracts-by-type-chart"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>
                                                <?php echo _l('contract_summary_by_type_value'); ?>
                                                (<span data-toggle="tooltip"
                                                    data-title="<?php echo _l('base_currency_string'); ?>"
                                                    class="text-has-action">
                                                <?php echo $base_currency->name; ?></span>)
                                            </h6>
                                            <div class="relative" style="max-height:400px">
                                                <canvas class="chart" height="300" style="display:inline" id="contracts-value-by-type-chart"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <div class="panel_s mt-2">
                        <?php echo form_hidden('custom_view'); ?>
                        <div class="panel-body mx-n3 pt-3 mt-2 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1">
                            <?php $this->load->view('admin/contracts/table_html'); ?>
                        </div>
                    </div>
               </div>
           </div>
       </div>
   <?php init_tail(); ?>
   <script>
    $(function(){

        var ContractsServerParams = {};
        $.each($('._hidden_inputs._filters input'),function(){
            ContractsServerParams[$(this).attr('name')] = '[name="'+$(this).attr('name')+'"]';
        });

        initDataTable('.table-contracts', admin_url+'contracts/table', undefined, undefined, ContractsServerParams,<?php echo hooks()->apply_filters('contracts_table_default_order', json_encode(array(6,'asc'))); ?>);

        new Chart($('#contracts-by-type-chart'), {
            type: 'bar',
            data: <?php echo $chart_types; ?>,
            options: {
                legend: {
                    display: false,
                },
                responsive: true,
                maintainAspectRatio:false,
                scales: {
                    yAxes: [{
                        display: true,
                        ticks: {
                            suggestedMin: 0,
                        }
                    }]
                }
            }
        });
        new Chart($('#contracts-value-by-type-chart'), {
            type: 'line',
            data: <?php echo $chart_types_values; ?>,
            options: {
                responsive: true,
                legend: {
                    display: false,
                },
                maintainAspectRatio:false,
                scales: {
                    yAxes: [{
                        display: true,
                        ticks: {
                            suggestedMin: 0,
                        }
                    }]
                }
            }
        });
    });
</script>
</body>
</html>

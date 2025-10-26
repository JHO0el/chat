<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content">
    <div class="row">
            <!-- <div class="col-md-12">
                <?php if(has_permission('estimates','','create')){
                        $this->load->view('admin/estimates/estimates_top_stats');
                    } ?>
            </div> -->
            <div class="col-md-12 mb-3  px-5 mx-lg-n2">
                <div class=" px-4 mx-lg-n2 row align-items-center justify-content-between g-2 mb-6">
                   <div class="col-auto mb-2">
                        <h3 class="mb-0">Pipeline de Presupuesto</h3>
                    </div>
                    <div class="col-auto">
                        <?php if(has_permission('estimates','','create')){ ?>
                            <a href="<?php echo admin_url('estimates/estimate'); ?>" class="btn btn-primary pull-left new"><i class="fas fa-plus me-1"></i><?php echo _l('create_new_estimate'); ?></a>
                            <div class="display-block pull-left mleft5">
                                <a href="#" class="btn btn-default estimates-total" onclick="slideToggle('#stats-top'); init_estimates_total(true); return false;" data-toggle="tooltip" title="<?php echo _l('view_stats_tooltip'); ?>"><i class="fa fa-bar-chart"></i></a>
                            </div>
                            <?php } ?>
                        <a href="<?php echo admin_url('estimates/pipeline/'.$switch_pipeline); ?>" class="btn btn-default mleft5 pull-left"><?php echo _l('switch_to_list_view'); ?></a>

                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="panel_s no-margin">
                    <div class="panel-body _buttons">
                       <?php if(has_permission('estimates','','create')){
                        $this->load->view('admin/estimates/estimates_top_stats');
                    } ?>
                    <div class="row align-items-center mx-3">
                        <div class="col-md-8">
                            <label class="form-label"><?php echo _l('estimates_pipeline_sort'); ?>: </label>
                        <div class="kanban-leads-sort fs--1 d-flex gap-2" >
                                 <a class="fw-bold" href="#" onclick="estimates_pipeline_sort('datecreated'); return false" class="datecreated">
                                    <?php if(get_option('default_estimates_pipeline_sort') == 'datecreated'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_estimates_pipeline_sort_type')).'"></i> ';} ?>
                                    <?php echo _l('estimates_sort_datecreated'); ?>
                                    </a>
                                <a class="fw-bold" href="#" onclick="estimates_pipeline_sort('date'); return false" class="date">
                                    <?php if(get_option('default_estimates_pipeline_sort') == 'date'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_estimates_pipeline_sort_type')).'"></i> ';} ?>
                                    <?php echo _l('estimates_sort_estimate_date'); ?>
                                    </a>
                                <a class="fw-bold" href="#" onclick="estimates_pipeline_sort('pipeline_order');return false;" class="pipeline_order">
                                    <?php if(get_option('default_estimates_pipeline_sort') == 'pipeline_order'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_estimates_pipeline_sort_type')).'"></i> ';} ?>
                                    <?php echo _l('estimates_sort_pipeline'); ?>
                                    </a>
                                <a class="fw-bold" href="#" onclick="estimates_pipeline_sort('expirydate');return false;" class="expirydate">
                                    <?php if(get_option('default_estimates_pipeline_sort') == 'expirydate'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_estimates_pipeline_sort_type')).'"></i> ';} ?>
                                    <?php echo _l('estimates_sort_expiry_date'); ?>
                                    </a>
                            </div>
                        </div>
                        <div class="col-md-4" data-toggle="tooltip" data-placement="bottom" data-title="<?php echo _l('search_by_tags'); ?>">
                            <div class="mb-0 row align-items-end">
                                <div class="col-9">
                                    <label class="form-label" for="exampleFormControlInput">Buscar </label>
                                    <input class="form-control" onkeyup="check_enter_search_estimate_kanban(event)" style="height: 38px !important;" name="search" id="exampleFormControlInput" type="text" placeholder="" />
                                </div>
                                <a class="btn btn-primary col-3" style="height:36px; width:50px" onclick="estimate_pipeline()"><i class="fas fa-search"></i></a>
                            </div>
                            <?php echo form_hidden('sort_type'); ?>
                            <?php echo form_hidden('sort',(get_option('default_estimates_pipeline_sort') != '' ? get_option('default_estimates_pipeline_sort_type') : '')); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel_s animated mtop5 fadeIn">
                <?php echo form_hidden('estimateid',$estimateid); ?>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">

                        </div>
                    </div>
                    <div class="row">
                        <div id="estimate-pipeline">
                            <div class="row mt-3 kanban-container-g" id="wrapper-kanban">
                                <div id="kan-ban" class="kanban-row"></div>
                            </div>
                            <div class="custom-scrollbar" id="custom-scrollbar">
                                <div id="scroll-track"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="estimate">
</div>
<?php $this->load->view('admin/includes/modals/sales_attach_file'); ?>
<?php init_tail(); ?>
<script>
    $(function(){
      estimate_pipeline();
  });
</script>
</body>
</html>

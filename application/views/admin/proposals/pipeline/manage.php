<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
    <div class="content fit">
        <div class="row " style="padding-bottom:0px !important;">
            <div class="border-translucent mb-3  px-5 mx-lg-n2">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-4 mt-3">Pipeline de Propuestas</h3>
                            <div class="d-flex">
                                <?php if(has_permission('proposals','','create')){ ?>
                                    <a href="<?php echo admin_url('proposals/proposal'); ?>" class="btn btn-primary pull-left new"><span class="fas fa-plus me-1"></span>Nueva propuesta</a>
                                <?php } ?>
                                <a href="<?php echo admin_url('proposals/pipeline/'.$switch_pipeline); ?>" class="btn btn-default mleft5 pull-left"><span class="far fa-list-alt me-1"></span>Ver como lista</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="panel_s animated mtop5 fadeIn">
                    <?php echo form_hidden('proposalid',$proposalid); ?>
                    <div class="panel-body mt- mx-4">
                        <div class="row">
                            <div class="col-md-8">
                                <span class="form-label" ><?php echo _l('proposals_pipeline_sort'); ?>: </span>
                                <div class="kanban-leads-sort kanban-filters fw-bold">
                                    <a class="fs--1" href="#" onclick="proposal_pipeline_sort('datecreated'); return false" class="datecreated fw-bold">
                                        <?php if(get_option('default_proposals_pipeline_sort') == 'datecreated'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_proposals_pipeline_sort_type')).'"></i> ';} ?><?php echo _l('proposals_sort_datecreated'); ?>
                                        </a>
                                    <a class="fs--1" href="#" onclick="proposal_pipeline_sort('date'); return false" class="date fw-bold">
                                       <?php if(get_option('default_proposals_pipeline_sort') == 'date'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_proposals_pipeline_sort_type')).'"></i> ';} ?><?php echo _l('proposals_sort_proposal_date'); ?>
                                        </a>
                                    <a class="fs--1" href="#" onclick="proposal_pipeline_sort('pipeline_order');return false;" class="pipeline_order fw-bold">
                                        <?php if(get_option('default_proposals_pipeline_sort') == 'pipeline_order'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_proposals_pipeline_sort_type')).'"></i> ';} ?><?php echo _l('proposals_sort_pipeline'); ?>
                                        </a>
                                    <a class="fs--1" href="#" onclick="proposal_pipeline_sort('open_till');return false;" class="open_till fw-bold">
                                       <?php if(get_option('default_proposals_pipeline_sort') == 'open_till'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_proposals_pipeline_sort_type')).'"></i> ';} ?><?php echo _l('proposals_sort_open_till'); ?>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4  align-items-start" data-toggle="tooltip" data-placement="bottom" data-title="<?php echo _l('search_by_tags'); ?>">
                                 <div class="mb-0 row align-items-end">
                                    <div class="col-9">
                                        <label class="form-label" for="exampleFormControlInput">Buscar </label>
                                        <input class="form-control" onkeyup="check_enter_search_proposal_kanban(event)" style="height: 38px !important;" name="search" id="exampleFormControlInput" type="text" placeholder="" />
                                    </div>
                                    <a class="btn btn-primary col-3" style="height:36px; width:50px" onclick="proposals_pipeline()"><i class="fas fa-search"></i></a>
                                </div>
                            
                                <?php echo form_hidden('sort_type'); ?>
                                <?php echo form_hidden('sort',(get_option('default_proposals_pipeline_sort') != '' ? get_option('default_proposals_pipeline_sort_type') : '')); ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="row  mt-5">
            <div id="proposals-pipeline">
                <div class="row mt-3 kanban-container-g" id="wrapper-kanban">
                    <div id="kan-ban" class="kanban-row"></div>
                </div>
                <div class="custom-scrollbar" id="custom-scrollbar">
                    <div id="scroll-track"></div>
                </div>
            </div>
        </div>
</div>
<div id="proposal">
</div>
<?php $this->load->view('admin/includes/modals/sales_attach_file'); ?>
<?php init_tail(); ?>
<div id="convert_helper"></div>
<script>
   $(function(){
      proposals_pipeline();
  });
</script>
</body>
</html>

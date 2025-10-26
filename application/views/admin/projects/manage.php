<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

  <div class="content fit">
    <div class="row">

      <div class="col-xl-12">
        <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
          <div class="col-auto mb-2">
              <h2 class="mb-0">Proyectos</h2>
            </div>
            <div class="col-auto">
            <?php if(has_permission('projects','','create')){ ?>
                  <a href="<?php echo admin_url('projects/project'); ?>" class="btn btn-primary pull-left display-block mright5">
                    <i class="fas fa-plus me-1"></i><?php echo _l('new_project'); ?>
                  </a>
                <?php } ?>
                <!--<a href="<?php echo admin_url('projects/gantt'); ?>" data-toggle="tooltip" title="<?php echo _l('project_gant'); ?>" class="btn btn-default"><i class="fa fa-align-left" aria-hidden="true"></i></a>-->
            </div>
        </div>
      </div>
      <div class="col-md-12">
            <div class="panel_s">
              <div class="panel-body">
              <div class="_buttons">

              </div>
               <div class="row mbot15">
                      <div class="col-md-12 mt-6">
                        <!-- <h4 class="no-margin"><?php echo _l('projects_summary'); ?></h4> -->
                        <?php
                        $_where = '';
                        if(!has_permission('projects','','view')){
                          $_where = 'id IN (SELECT project_id FROM '.db_prefix().'project_members WHERE staff_id='.get_staff_user_id().')';
                        }
                        ?>
                      </div>
                      <div class="_filters _hidden_inputs row justify-content-center">
                        <div class="d-flex justify-content-center ">
                        <div class="d-flex flex-row card justify-content-center stats-container" >
                        <?php
                        echo form_hidden('my_projects');
                        foreach($statuses as $status){
                        $value = $status['id'];
                          if($status['filter_default'] == false && !$this->input->get('status')){
                              $value = '';
                          } else if($this->input->get('status')) {
                              $value = ($this->input->get('status') == $status['id'] ? $status['id'] : "");
                          }
                          echo form_hidden('project_status_'.$status['id'],$value);
                          ?>
                        <div class="px-1 py-3 text-center ">
                          <?php $where = ($_where == '' ? '' : $_where.' AND ').'status = '.$status['id'].' AND companyid=' .get_staff_company_id(); ?>
                          <span class="uil fs-2 lh-1 <?php echo $status['icon']; ?> text-primary"></span>
                          <a href="#" class="fw-bold text-black" onclick="dt_custom_view('project_status_<?php echo $status['id']; ?>','.table-projects','project_status_<?php echo $status['id']; ?>',true); return false;">
                          <p class="fw-black no-mtop fs-2 mb-0 "><?php echo total_rows(db_prefix().'projects',$where); ?></p>
                          <p class="no-mbot fs--3 fw-bold px-2 rounded-2 text-uppercase opacity-75"  project-status-<?php echo $status['id']; ?>">
                            <?php echo $status['name']; ?>
                          </p>
                        </a>
                      </div>
                      <?php } ?>
                    </div>
                    </div>
               </div>
             </div>
             <div class="btn-group pull-right mleft4 btn-with-tooltip-group _filter_data mb-3" data-toggle="tooltip" data-title="<?php echo _l('filter_by'); ?>">
                  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-filter" aria-hidden="true"></i>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-right width300">
                    <li>
                      <a href="#" data-cview="all" onclick="dt_custom_view('','.table-projects',''); return false;">
                        <?php echo _l('expenses_list_all'); ?>
                      </a>
                    </li>
                    <?php
                    // Only show this filter if user has permission for projects view otherwise wont need this becuase by default this filter will be applied
                    if(has_permission('projects','','view')){ ?>
                    <li>
                      <a href="#" data-cview="my_projects" onclick="dt_custom_view('my_projects','.table-projects','my_projects'); return false;">
                        <?php echo _l('home_my_projects'); ?>
                      </a>
                    </li>
                    <?php } ?>
                    <li class="divider"></li>
                    <?php foreach($statuses as $status){ ?>
                      <li class="<?php if($status['filter_default'] == true && !$this->input->get('status') || $this->input->get('status') == $status['id']){echo 'active';} ?>">
                        <a href="#" data-cview="<?php echo 'project_status_'.$status['id']; ?>" onclick="dt_custom_view('project_status_<?php echo $status['id']; ?>','.table-projects','project_status_<?php echo $status['id']; ?>'); return false;">
                          <?php echo $status['name']; ?>
                        </a>
                      </li>
                      <?php } ?>
                    </ul>
                </div>
             <div class="clearfix mt-4"></div>
             <?php echo form_hidden('custom_view'); ?>
             <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:240px;">
            <div class="">
             <?php $this->load->view('admin/projects/table_html'); ?>
              </div>
             </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php $this->load->view('admin/projects/copy_settings'); ?>
<?php init_tail(); ?>
<script>
$(function(){
     var ProjectsServerParams = {};

     $.each($('._hidden_inputs._filters input'),function(){
         ProjectsServerParams[$(this).attr('name')] = '[name="'+$(this).attr('name')+'"]';
     });

     initDataTable('.table-projects', admin_url+'projects/table', undefined, undefined, ProjectsServerParams, <?php echo hooks()->apply_filters('projects_table_default_order', json_encode(array(5,'asc'))); ?>);

     init_ajax_search('customer', '#clientid_copy_project.ajax-search');
});
</script>
</body>
</html>
t

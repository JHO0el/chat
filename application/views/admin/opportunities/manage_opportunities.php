<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content" style="margin-right:0px !important;display:none">

   <div class="row align-items-center justify-content-between g-2 mb-6 header-opportunities">
        <div class="col-12 col-md-auto mb-2">
           <h2 class="mb-0">Oportunidades</h2>


<!-- Modal -->

         </div>
         <div class="col-auto">
            <a class="btn btn-primary mb-2 mb-sm-0" href="#" onclick="init_opportunity(); return false;"><span class="fas fa-plus me-1"></span>Nueva Oportunidad</a>
            <a href="#" class="btn btn-phoenix-primary mb-2 mb-sm-0" onclick="slideToggle('.opportunities-overview'); return false;">
               <span class="fa-solid fa-bar-chart fs--1"></span>
            </a>
            <a href="<?php echo admin_url('opportunities/switch_kanban/'.$switch_kanban); ?>" class="btn btn-phoenix-primary mb-2 mb-sm-0">
               <span class="fa-solid fa-file-export fs--1 me-2"></span><?php if($switch_kanban == 1){ echo _l('opportunities_switch_to_kanban');}else{echo _l('switch_to_list_view');}; ?>
            </a>
         </div>
      </div>
      <div class="row">
         <?php if(is_admin()){?>
            <div class="row opportunities-overview d-none">
               <div class="col-md-12">
                  <!-- <h4 class="no-margin"><?php echo _l('opportunities_summary'); ?></h4> -->
               </div>
               <div class="d-flex justify-content-center  mb-4">
                     <div class="d-flex flex-row justify-content-center flex-wrap card" style="width:90%;">
                  <?php
                     foreach($summary as $status) { ?>
                        <div class="px-4 py-3 text-center ">
                           <p class="fw-black no-mtop fs-1 mb-0">
                              <?php
                                 if(isset($status['percent'])) {
                                    echo '<span data-toggle="tooltip" data-title="'.$status['total'].'">'.$status['percent'].'%</span>';
                                 } else {
                                    // Is regular status
                                    echo $status['total'];
                                 }
                              ?>
                           </p>
                           <p class="no-mbot fs--3 fw-bold px-2 rounded-2 text-uppercase opacity-75"  ><?php echo $status['name']; ?></p>
                           <!-- <p class="no-mbot fs--3 fw-bold px-2 rounded-2 text-upp1ercase opacity-75"  style="color: <?php echo $status['color']; ?>"   ><?php echo $status['name']; ?></p> -->
                        </div>
                  <?php } ?>
               </div>
               </div>
            </div>
         <?php } ?>
         <?php if(is_staff_member() && !is_admin()){?>

            <div class="row opportunities-overview d-none">
               <div class="col-md-12">
                  <!-- <h4 class="no-margin"><?php echo _l('opportunities_summary'); ?></h4> -->
               </div>
               <div class="d-flex justify-content-center  mb-4">
                  <div class="card" style="width:90%;">
                     <h6 class="ms-2 mt-2 form-label">Estadisticas del día</h6>
                     <div class="d-flex flex-row justify-content-center flex-wrap" >

                           <?php
                              foreach($sumary_staff_statuses as $status) { ?>
                                 <div class="px-4 pt-1 mb-3 text-center ">
                                    <p class="fw-black no-mtop fs-2 mb-0">
                                       <?php
                                          if(isset($status['percent'])) {
                                             echo '<span data-toggle="tooltip" data-title="'.$status['total'].'">'.$status['percent'].'%</span>';
                                          } else {
                                             // Is regular status
                                             echo $status['total'];
                                          }
                                       ?>
                                    </p>
                                    <p class="no-mbot fs--3 fw-bold px-2 rounded-2 text-uppercase opacity-75"><?php echo $status['name']; ?></p>
                                    <!-- <p class="no-mbot fs--3 fw-bold px-2 rounded-2 text-uppercase opacity-75"  style="color: <?php echo $status['color']; ?>"   ><?php echo $status['name']; ?></p> -->
                                 </div>
                           <?php } ?>
                     </div>
               </div>
            </div>
         <?php } ?>
      </div>
      <div class="tab-content" id="kanban-content-custom">
         <?php
            if($this->session->has_userdata('opportunities_kanban_view') && $this->session->userdata('opportunities_kanban_view') == 'true') { ?>
               <div class="active kan-ban-tab" id="kan-ban-tab">
                 <div class="row">
                  <div class="col-12 col-xl-8">
                     <div class="row">
                        <div class="col-md-4 opportunities-search">
                           <?php if($this->session->userdata('opportunities_kanban_view') == 'true') { ?>
                           <div data-toggle="tooltip" data-placement="bottom" data-title="<?php echo _l('search_by_tags'); ?>">

                               <div class="mb-0 row align-items-end">
                                 <div class="col-9">
                                    <label class="form-label" for="exampleFormControlInput">Buscar </label>
                                    <input class="form-control" onkeyup="check_enter_search_kanban(event)" style="height: 38px !important;" name="search" id="exampleFormControlInput" type="text" placeholder="" />
                                 </div>
                                 <a class="btn btn-primary col-3" style="height:36px; width:50px" onclick="opportunities_kanban()"><i class="fas fa-search"></i></a>
                              </div>

                              <!-- <input onkeyup="opportunities_kanban()" name="search" placeholder="fefe"/> -->
                              <!-- <?php echo render_input('search','Buscar','','search',array('data-name'=>'search','onkeyup'=>'console.log("^^^");opportunities_kanban();','placeholder'=>_l('opportunities_search')),array(),'no-margin') ?> -->
                           </div>
                           <?php } ?>
                           <?php echo form_hidden('sort_type'); ?>
                           <?php echo form_hidden('sort',(get_option('default_opportunities_kanban_sort') != '' ? get_option('default_opportunities_kanban_sort_type') : '')); ?>
                        </div>
                        <div class="col-md-3 opportunities-filter-column">
                           <?php echo render_select('view_assigned',$staff,array('staffid',array('firstname','lastname')),'Asignado',get_staff_user_id(),array('data-width'=>'100%','data-none-selected-text'=>_l('opportunities_dt_assigned')),array(),'no-mbot opportunity-assigned'); ?>
                        </div>
                     </div>
                  </div>
                  <div class="col-12 col-xl-4">
                     <label class="form-label"><?php echo _l('opportunities_sort_by'); ?>: </label>
                     <div class="kanban-opportunities-sort d-flex gap-3 fs--1 fw-bold">
                        <a href="#" onclick="opportunities_kanban_sort('dateadded'); return false" class="dateadded">
                        <?php if(get_option('default_opportunities_kanban_sort') == 'dateadded'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_opportunities_kanban_sort_type')).'"></i> ';} ?><?php echo _l('opportunities_sort_by_datecreated'); ?>
                        </a>
                        <a href="#" onclick="opportunities_kanban_sort('opportunityorder');return false;" class="opportunityorder">
                        <?php if(get_option('default_opportunities_kanban_sort') == 'opportunityorder'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_opportunities_kanban_sort_type')).'"></i> ';} ?><?php echo _l('opportunities_sort_by_kanban_order'); ?>
                        </a>
                        <a href="#" onclick="opportunities_kanban_sort('lastcontact');return false;" class="lastcontact">
                        <?php if(get_option('default_opportunities_kanban_sort') == 'lastcontact'){echo '<i class="kanban-sort-icon fa fa-sort-amount-'.strtolower(get_option('default_opportunities_kanban_sort_type')).'"></i> ';} ?><?php echo _l('opportunities_sort_by_lastcontact'); ?>
                        </a>
                     </div>
                  </div>
               </div>

                <div class="row mt-3 kanban-container-g" id="wrapper-kanban">
                      <div id="lead-loader">
                          <div class="loader" style="backdrop-filter: blur(10px);"></div>
                          <div class="loader-3" style="left: 45%;">
                                <div class="pulse"></div>
                                <div class="pulse"></div>
                                <div class="pulse"></div>
                             </div>
                      </div>
                    <div id="kan-ban" class="kanban-row"></div>
                </div>
                <div class="custom-scrollbar" id="custom-scrollbar">
                    <div id="scroll-track"></div>
                </div>
               </div>
         <?php } else { ?>

         <div>
            <!-- FILTERS -->
             <div class="row">
                     <div class="col-md-12 d-flex justify-content-end">
                           <a class="btn btn-default mb-2 mb-sm-0" href="<?php echo admin_url('opportunities/import'); ?>"><span class="fas fa-file-import me-1"></span>
                           Importar</a>
                     </div>
                     <?php if(has_permission('opportunities','','view')){ ?>
                        <div class="col-md-2 opportunities-filter-column">
                           <?php echo render_select('view_assigned',$staff,array('staffid',array('firstname','lastname')),'Asignado',get_staff_user_id(),array('data-width'=>'100%','data-none-selected-text'=>_l('opportunities_dt_assigned')),array(),'no-mbot'); ?>
                        </div>
                     <?php } ?>
                     <div class="col-md-2 opportunities-filter-column">
                        <?php
                           $selected = array();
                           if($this->input->get('status')) {
                              $selected[] = $this->input->get('status');
                           } else {
                              foreach($statuses as $key => $status) {
                                 if($status['name'] === 'Nuevo') {
                                    $selected[] = $status['id'];
                                 } else {
                                    // $statuses[$key]['option_attributes'] = array('data-subtext'=>_l('opportunities_converted_to_client'));
                                 }
                              }
                           }
                           echo '<div id="opportunities-filter-status">';
                           echo render_select('view_status[]',$statuses,array('id','name'),'Estado',$selected,array('data-width'=>'100%','data-none-selected-text'=>_l('opportunities_all'),'multiple'=>true,'data-actions-box'=>true),array(),'no-mbot','',false);
                           echo '</div>';
                           ?>
                     </div>
                     <div class="col-md-2 opportunities-filter-column">
                        <?php
                           echo render_select('view_source',$sources,array('id','name'),'Fuente','',array('data-width'=>'100%','data-none-selected-text'=>_l('opportunities_source')),array(),'no-mbot');
                           ?>
                     </div>
                     <div class="col-md-2 opportunities-filter-column">
                        <?php
                           $states = get_all_states();
                           echo render_select('view_state',$states,array('id','name'),'Ciudad','',array('data-width'=>'100%','data-none-selected-text'=>'Ciudad'),array(),'no-mbot');
                           ?>
                     </div>

                     <div class="col-md-2 opportunities-filter-column">
                        <div class="select-placeholder form-group" style="position:relative">
                           <label for="custom_view" class="form-label" style="padding:0" >Filtros Adicionales</label>
                           <select name="custom_view" title="<?php echo _l('additional_filters'); ?>" id="custom_view" class="selectpicker form-control " data-width="100%">
                              <option value=""></option>
                              <option value="lost"><?php echo _l('opportunity_lost'); ?></option>
                              <option value="junk"><?php echo _l('opportunity_junk'); ?></option>
                              <option value="public"><?php echo _l('opportunity_public'); ?></option>
                              <option value="contacted_today"><?php echo _l('opportunity_add_edit_contacted_today'); ?></option>
                              <option value="created_today"><?php echo _l('created_today'); ?></option>
                              <?php if(has_permission('opportunities','','edit')){ ?>
                              <option value="not_assigned"><?php echo _l('opportunities_not_assigned'); ?></option>
                              <?php } ?>
                              <?php if(isset($consent_purposes)) { ?>
                                 <optgroup label="<?php echo _l('gdpr_consent'); ?>">
                                    <?php foreach($consent_purposes as $purpose) { ?>
                                    <option value="consent_<?php echo $purpose['id']; ?>">
                                       <?php echo $purpose['name']; ?>
                                    </option>
                                    <?php } ?>
                                 </optgroup>
                              <?php } ?>
                           </select>
                        </div>
                     </div>

            </div>
            <a href="#" data-toggle="modal" data-table=".table-opportunities" data-target="#opportunities_bulk_actions" class="hide bulk-actions-btn table-btn"><?php echo _l('bulk_actions'); ?></a>
            <div class="modal fade bulk_actions" id="opportunities_bulk_actions" tabindex="-1" role="dialog">
               <div class="modal-dialog" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title"><?php echo _l('bulk_actions'); ?></h4>
                     </div>
                     <div class="modal-body">
                        <?php if(has_permission('opportunities','','delete')){ ?>
                        <div class="checkbox checkbox-danger">
                           <input type="checkbox" name="mass_delete" id="mass_delete">
                           <label for="mass_delete"><?php echo _l('mass_delete'); ?></label>
                        </div>
                        <hr class="mass_delete_separator" />
                        <?php } ?>
                        <div id="bulk_change">
                        <div class="form-group">
                                 <div class="checkbox checkbox-primary checkbox-inline">
                                 <input type="checkbox" name="opportunities_bulk_mark_lost" id="opportunities_bulk_mark_lost" value="1">
                                 <label for="opportunities_bulk_mark_lost">
                                 <?php echo _l('opportunity_mark_as_lost'); ?>
                                 </label>
                              </div>
                           </div>
                           <?php
                           echo render_select(
                              'move_to_status_opportunities_bulk',
                              $statuses,
                              array('id', 'name'),
                              'ticket_single_change_status',
                              '',
                              [],
                              [],
                              '',
                              '',
                              false
                           );
                           ?>

                           <?php
                              echo render_select('move_to_source_opportunities_bulk',$sources,array('id','name'),'opportunity_source');
                              if(has_permission('opportunities','','edit')){
                                 echo render_select('assign_to_opportunities_bulk',$staff,array('staffid',array('firstname','lastname')),'opportunities_dt_assigned');
                              }
                              ?>
                           <hr />
                           <div class="form-group no-mbot">
                              <div class="radio radio-primary radio-inline">
                                 <input type="radio" name="opportunities_bulk_visibility" id="opportunities_bulk_public" value="public">
                                 <label for="opportunities_bulk_public">
                                 <?php echo _l('opportunity_public'); ?>
                                 </label>
                              </div>
                              <div class="radio radio-primary radio-inline">
                                 <input type="radio" name="opportunities_bulk_visibility" id="opportunities_bulk_private" value="private">
                                 <label for="opportunities_bulk_private">
                                 <?php echo _l('private'); ?>
                                 </label>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                        <a href="#" class="btn btn-success " id="save_bulk_action" onclick="opportunities_bulk_action(this); return false;"><span><?php echo _l('confirm'); ?></span></a>
                     </div>
                  </div>
                  <!-- /.modal-content -->
               </div>
               <!-- /.modal-dialog -->
            </div>
            <!--FILTERS -->
            <div id="" class="mt-2">
               <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1 c-table" style="min-height:350px;">
               <!-- <div class=""> -->
                     <?php
                        $table_data = array();
                        $_table_data = array(
                           '<span class="d-none"></span><div class="" style=""><input class="form-check-input" type="checkbox" id="mass_select_all" data-to-table="opportunities"><label></label></div>',

                        // '<span class="d-none"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="opportunities"><label></label></div>',
                        // array(
                        //    'name'=>_l('the_number_sign'),
                        //    'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-number')
                        // ),
                        array(
                           'name'=>_l('opportunity_title'),
                           'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:12%', 'id'=>'th-name')
                        ),
                        );
                        if(is_gdpr() && get_option('gdpr_enable_consent_for_opportunities') == '1') {
                        $_table_data[] = array(
                              'name'=>_l('gdpr_consent') .' ('._l('gdpr_short').')',
                              'th_attrs'=>array('id'=>'th-consent', 'class'=>'not-export')
                           );
                        }
                        $_table_data[] = array(
                        'name'=>_l('opportunity_company'),
                        'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:20%','id'=>'th-company')
                        );
                        // $_table_data[] =   array(
                        // 'name'=>_l('opportunities_dt_email'),
                        // 'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:10%', 'id'=>'th-email')
                        // );
                        // $_table_data[] =  array(
                        // 'name'=>_l('opportunities_dt_phonenumber'),
                        // 'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-phone')
                        // );
                        $_table_data[] =  array(
                           'name'=>_l('opportunities_dt_opportunity_value'),
                           'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-opportunity-value')
                        );
                        // $_table_data[] =  array(
                        // 'name'=> 'Ciudad',
                        // 'th_attrs'=>array('class'=>'toggleable sort align-middle','style'=>'width:12%','id'=>'th-state')
                        // );
                        $_table_data[] = array(
                        'name'=>_l('opportunities_dt_assigned'),
                        'th_attrs'=>array('class'=>'toggleable sort align-middle', 'style'=>'width:15%', 'id'=>'th-assigned')
                        );
                        $_table_data[] = array(
                        'name'=>_l('opportunities_dt_status'),
                        'th_attrs'=>array('class'=>'toggleable sort align-middle','id'=>'th-status')
                        );
                        $_table_data[] = array(
                        'name'=>_l('opportunities_source'),
                        'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-source')
                        );
                        $_table_data[] = array(
                        'name'=>_l('opportunities_dt_last_contact'),
                        'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-last-contact')
                        );
                        $_table_data[] = array(
                        'name'=>_l('opportunities_dt_datecreated'),
                        'th_attrs'=>array('class'=>'date-created toggleable sort align-middle','id'=>'th-date-created')
                        );
                        $_table_data[] = array(
                        'name'=>'',
                        'th_attrs'=>array('class'=>'unsorting')
                        );
                        foreach($_table_data as $_t){
                           array_push($table_data,$_t);
                        }
                        $custom_fields = get_custom_fields('opportunities',array('show_on_table'=>1));
                        foreach($custom_fields as $field){
                           array_push($table_data,$field['name']);
                        }
                        $table_data = hooks()->apply_filters('opportunities_table_columns', $table_data);
                        render_datatable($table_data,'opportunities',
                        array('customizable-table'),
                        array(
                        'id'=>'table-opportunities',
                        'data-last-order-identifier'=>'opportunities',
                        'data-default-order'=>get_table_last_order('opportunities'),
                        )); ?>
                  <!-- </div> -->
               </div>
            </div>
         </div>
      <?php } ?>
      </div>
</div>
<script id="hidden-columns-table-opportunities" type="text/json">
   <?php echo get_staff_meta(get_staff_user_id(), 'hidden-columns-table-opportunities'); ?>
</script>
<?php include_once(APPPATH.'views/admin/opportunities/status.php'); ?>
<?php init_tail(); ?>
<script>
   var openOpportunityID = '<?php echo $opportunityid; ?>';

   $(function(){

      opportunities_kanban();
      $('#opportunities_bulk_mark_lost').on('change', function(){
          $('#move_to_status_opportunities_bulk').prop('disabled', $(this).prop('checked') == true);
          $('#move_to_status_opportunities_bulk').selectpicker('refresh')
       });
      $('#move_to_status_opportunities_bulk').on('change', function(){
        if($(this).selectpicker('val') != '') {
         $('#opportunities_bulk_mark_lost').prop('disabled', true);
         $('#opportunities_bulk_mark_lost').prop('checked', false);
      } else {
         $('#opportunities_bulk_mark_lost').prop('disabled', false);
      }
   });
   });
</script>
</body>
</html>

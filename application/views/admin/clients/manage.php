<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php init_head(); ?>



   <div class="content" style="margin-right:0px !important;display:none">

      <div class="_filters _hidden_inputs hidden">

         <?php

            echo form_hidden('my_customers');

            echo form_hidden('requires_registration_confirmation');

            foreach($groups as $group){

               echo form_hidden('customer_group_'.$group['id']);

            }

            foreach($contract_types as $type){

               echo form_hidden('contract_type_'.$type['id']);

            }

            foreach($invoice_statuses as $status){

               echo form_hidden('invoices_'.$status);

            }

            foreach($estimate_statuses as $status){

               echo form_hidden('estimates_'.$status);

            }

            foreach($project_statuses as $status){

            echo form_hidden('projects_'.$status['id']);

            }

            foreach($proposal_statuses as $status){

            echo form_hidden('proposals_'.$status);

            }

            foreach($customer_admins as $cadmin){

            echo form_hidden('responsible_admin_'.$cadmin['staff_id']);

            }

            foreach($countries as $country){

            echo form_hidden('country_'.$country['country_id']);

            }

            ?>

      </div>



      <div class="row align-items-center justify-content-between g-2 mb-6">
         <div class="col-auto mb-2">
            <h2 class="mb-0">Clientes</h2>
         </div>
         <div class="col-auto">
            <?php if (has_permission('customers','','create')) { ?>
               <a class="btn btn-primary mb-2 mb-sm-0" href="<?php echo admin_url('clients/client'); ?>"><span class="fas fa-plus me-1"></span>
                  <?php echo _l('new_client'); ?></a>
            <?php } ?>
            <a href="<?php echo admin_url('clients/all_contacts'); ?>" class="btn btn-phoenix-primary me-2 mb-2 mb-sm-0"><span
                  class="fa-solid fa-users fs--1 me-2"></span><?php echo _l('customer_contacts'); ?></a>
            <!-- <?php if (has_permission('customers','','create')) { ?>
               <a href="<?php echo admin_url('clients/import'); ?>" class="btn btn-phoenix-primary mb-2 mb-sm-0"><span

                  class="fa-solid fa-file-export fs--1 me-2"></span>

                  <?php echo _l('import_customers'); ?></a>

            <?php } ?> -->

         </div>

      </div>

    <div class="px-2 mt-6">

         <?php if (has_permission('customers', '', 'view') || have_assigned_customers()) {

               $where_summary = '';

               $join = [

                  'LEFT JOIN ' . db_prefix() . 'leads ON ' . db_prefix() . 'leads.id = ' . db_prefix() . 'clients.leadid',

                  'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'leads.assigned',

               ];

               if (!has_permission('customers', '', 'view')) {

                  $where_summary =' AND userid IN (SELECT customer_id FROM ' . db_prefix() . 'customer_admins WHERE staff_id=' . get_staff_user_id() . ')';

               }



         ?>

            <div class="d-flex justify-content-center ">

               <div class="d-flex flex-row card  pb-2 pt-2 stats-container">



                  <div class="px-4 py-1 text-center">

                     <span class="uil fs-2 lh-1 uil-user-check text-primary"></span>

                     <p class="fs-1 mb-0 fw-bolder pt-0"><?php echo total_rows(db_prefix() . 'clients',  db_prefix() . 'clients.companyid='. get_staff_company_id().' AND active=1' . $where_summary, $join); ?></p>

                     <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"> <?php echo _l('active_customers'); ?></p>

                  </div>

                  <div class="px-4 py-1 text-center ">

                     <span class="uil fs-2 lh-1 uil-user-minus text-primary"></span>

                     <p class="fs-1 mb-0 fw-bolder pt-0"><?php echo total_rows(db_prefix() . 'clients',  db_prefix() . 'clients.companyid='. get_staff_company_id().' AND active=0' . $where_summary, $join); ?></p>

                     <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"><?php echo _l('inactive_active_customers'); ?></p>

                  </div>

                  <div class="px-4 py-1 text-center">

                     <span class="uil fs-2 lh-1 uil-file-check-alt text-primary"></span>

                     <p class="fs-1 mb-0 fw-bolder pt-0"><?php echo total_rows(db_prefix() . 'contacts', db_prefix() . 'contacts.companyid='. get_staff_company_id().' AND active=1' . $where_summary, $join); ?></p>

                     <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"><?php echo _l('customers_summary_active'); ?></p>

                  </div>

                  <div class="px-4 py-1 text-center ">

                     <span class="uil fs-2 lh-1 uil-file-block-alt text-primary"></span>

                     <p class="fs-1 mb-0 fw-bolder pt-0"> <?php echo total_rows(db_prefix() . 'contacts', db_prefix() . 'contacts.companyid='. get_staff_company_id().' AND active=0' . $where_summary, $join); ?></p>

                     <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-dark"><?php echo _l('customers_summary_inactive'); ?></p>

                  </div>

                  <div class="px-4 py-1 text-center ">

                     <span class="uil fs-2 lh-1 uil-file-network text-primary"></span>

                     <p class="fs-1 mb-0 fw-bolder pt-0"><?php echo total_rows(db_prefix() . 'contacts',  db_prefix() . 'contacts.companyid='. get_staff_company_id().' AND last_login LIKE "' . date('Y-m-d') . '%"' . $where_summary); ?></p>

                     <p class="opacity-75 fs--3 fw-bold mb-0 text-uppercase text-mutted"> <?php

                                 $contactsTemplate = '';

                                 if (count($contacts_logged_in_today) > 0) {

                                    foreach ($contacts_logged_in_today as $contact) {

                                       $url = admin_url('clients/client/' . $contact['userid'] . '?contactid=' . $contact['id']);

                                       $fullName = $contact['firstname'] . ' ' . $contact['lastname'];

                                       $dateLoggedIn = _dt($contact['last_login']);

                                       $html = "<a href='$url' target='_blank'>$fullName</a><br /><small>$dateLoggedIn</small><br />";

                                       $contactsTemplate .= html_escape('<p class="mbot5">' . $html . '</p>');

                                    }

                                    ?>

                                 <?php } ?>

                                 <span <?php if ($contactsTemplate != '') { ?> class="pointer text-has-action"

                                             data-toggle="popover" data-title="<?php echo _l('customers_summary_logged_in_today'); ?>"

                                             data-html="true" data-content="<?php echo $contactsTemplate; ?>" data-placement="bottom"

                                    <?php } ?>>

                                    <?php echo _l('customers_summary_logged_in_today'); ?></p>

                  </div>

               </div>

            </div>

         <?php } ?>

      </div>




      <div>



         <div class="d-flex justify-content-end mt-4 mb-2  btn-with-tooltip-group _filter_data dropend" data-toggle="tooltip" data-title="<?php echo _l('filter_by'); ?>">

               <button class="btn btn-phoenix-secondary dropdown-toggle" id="dropdownMenuButton" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-filter me-2"></i> Filtros</button>

               <ul class="dropdown-menu dropdown-menu-right " style="width:240px;padding:0px">

                  <li class="active dropdown-item"><a href="#" data-cview="all" onclick="dt_custom_view('','.table-clients',''); return false;"><?php echo _l('customers_sort_all'); ?></a>

                  </li>

                  <?php if(get_option('customer_requires_registration_confirmation') == '1' || total_rows(db_prefix().'clients','registration_confirmed=0') > 0) { ?>

                  <li class="divider"></li>

                  <li class="dropdown-item">

                     <a href="#" data-cview="requires_registration_confirmation" onclick="dt_custom_view('requires_registration_confirmation','.table-clients','requires_registration_confirmation'); return false;">

                     <?php echo _l('customer_requires_registration_confirmation'); ?>

                     </a>

                  </li>

                  <?php } ?>

                  <li class="divider"></li>

                  <li class="dropdown-item">

                     <a href="#" data-cview="my_customers" onclick="dt_custom_view('my_customers','.table-clients','my_customers'); return false;">

                     <?php echo _l('customers_assigned_to_me'); ?>

                     </a>

                  </li>

                  <li class="divider"></li>

                  <?php if(count($groups) > 0){ ?>

                  <li class="dropdown-submenu pull-left groups dropdown-item">

                     <a href="#" tabindex="-1"><?php echo _l('customer_groups'); ?></a>

                     <ul class="dropdown-menu dropdown-menu-left">

                        <?php foreach($groups as $group){ ?>

                        <li class="dropdown-item"><a href="#" data-cview="customer_group_<?php echo $group['id']; ?>" onclick="dt_custom_view('customer_group_<?php echo $group['id']; ?>','.table-clients','customer_group_<?php echo $group['id']; ?>'); return false;"><?php echo $group['name']; ?></a></li>

                        <?php } ?>

                     </ul>

                  </li>

                  <div class="clearfix"></div>

                  <li class="divider"></li>

                  <?php } ?>

                  <?php if(count($countries) > 1){ ?>

                  <li class="dropdown-submenu pull-left countries dropdown-item">

                     <a href="#" tabindex="-1"><?php echo _l('clients_country'); ?></a>

                     <ul class="dropdown-menu dropdown-menu-left">

                        <?php foreach($countries as $country){ ?>

                        <li class="dropdown-item"><a href="#" data-cview="country_<?php echo $country['country_id']; ?>" onclick="dt_custom_view('country_<?php echo $country['country_id']; ?>','.table-clients','country_<?php echo $country['country_id']; ?>'); return false;"><?php echo $country['short_name']; ?></a></li>

                        <?php } ?>

                     </ul>

                  </li>

                  <div class="clearfix"></div>

                  <li class="divider"></li>

                  <?php } ?>

                  <li class="dropdown-submenu pull-left invoice dropdown-item">

                     <a href="#" tabindex="-1"><?php echo _l('invoices'); ?></a>

                     <ul class="dropdown-menu dropdown-menu-left">

                        <?php foreach($invoice_statuses as $status){ ?>

                        <li class="dropdown-item">

                           <a href="#" data-cview="invoices_<?php echo $status; ?>" onclick="dt_custom_view('invoices_<?php echo $status; ?>','.table-clients','invoices_<?php echo $status; ?>'); return false;"><?php echo _l('customer_have_invoices_by',format_invoice_status($status,'',false)); ?></a>

                        </li>

                        <?php } ?>

                     </ul>

                  </li>

                  <div class="clearfix"></div>

                  <li class="divider"></li>

                  <li class="dropdown-submenu pull-left estimate dropdown-item">

                     <a href="#" tabindex="-1"><?php echo _l('estimates'); ?></a>

                     <ul class="dropdown-menu dropdown-menu-left">

                        <?php foreach($estimate_statuses as $status){ ?>

                        <li class="dropdown-item">

                           <a href="#" data-cview="estimates_<?php echo $status; ?>" onclick="dt_custom_view('estimates_<?php echo $status; ?>','.table-clients','estimates_<?php echo $status; ?>'); return false;">

                           <?php echo _l('customer_have_estimates_by',format_estimate_status($status,'',false)); ?>

                           </a>

                        </li>

                        <?php } ?>

                     </ul>

                  </li>

                  <div class="clearfix"></div>

                  <li class="divider"></li>

                  <li class="dropdown-submenu pull-left project dropdown-item">

                     <a href="#" tabindex="-1"><?php echo _l('projects'); ?></a>

                     <ul class="dropdown-menu dropdown-menu-left">

                        <?php foreach($project_statuses as $status){ ?>

                        <li class="dropdown-item">

                           <a href="#" data-cview="projects_<?php echo $status['id']; ?>" onclick="dt_custom_view('projects_<?php echo $status['id']; ?>','.table-clients','projects_<?php echo $status['id']; ?>'); return false;">

                           <?php echo _l('customer_have_projects_by',$status['name']); ?>

                           </a>

                        </li>

                        <?php } ?>

                     </ul>

                  </li>

                  <div class="clearfix"></div>

                  <li class="divider"></li>

                  <li class="dropdown-submenu pull-left proposal dropdown-item">

                     <a href="#" tabindex="-1"><?php echo _l('proposals'); ?></a>

                     <ul class="dropdown-menu dropdown-menu-left">

                        <?php foreach($proposal_statuses as $status){ ?>

                        <li class="dropdown-item">

                           <a href="#" data-cview="proposals_<?php echo $status; ?>" onclick="dt_custom_view('proposals_<?php echo $status; ?>','.table-clients','proposals_<?php echo $status; ?>'); return false;">

                           <?php echo _l('customer_have_proposals_by',format_proposal_status($status,'',false)); ?>

                           </a>

                        </li>

                        <?php } ?>

                     </ul>

                  </li>

                  <div class="clearfix"></div>

                  <?php if(count($contract_types) > 0) { ?>

                  <li class="divider"></li>

                  <li class="dropdown-submenu pull-left contract_types dropdown-item">

                     <a href="#" tabindex="-1"><?php echo _l('contract_types'); ?></a>

                     <ul class="dropdown-menu dropdown-menu-left">

                        <?php foreach($contract_types as $type){ ?>

                        <li>

                           <a href="#" data-cview="contract_type_<?php echo $type['id']; ?>" onclick="dt_custom_view('contract_type_<?php echo $type['id']; ?>','.table-clients','contract_type_<?php echo $type['id']; ?>'); return false;">

                           <?php echo _l('customer_have_contracts_by_type',$type['name']); ?>

                           </a>

                        </li>

                        <?php } ?>

                     </ul>

                  </li>

                  <?php } ?>

                  <?php if(count($customer_admins) > 0 && (has_permission('customers','','create') || has_permission('customers','','edit'))){ ?>

                  <div class="clearfix"></div>

                  <li class="divider"></li>

                  <li class="dropdown-submenu pull-left responsible_admin dropdown-item">

                     <a href="#" tabindex="-1"><?php echo _l('responsible_admin'); ?></a>

                     <ul class="dropdown-menu dropdown-menu-left">

                        <?php foreach($customer_admins as $cadmin){ ?>

                        <li class="dropdown-item">

                           <a href="#" data-cview="responsible_admin_<?php echo $cadmin['staff_id']; ?>" onclick="dt_custom_view('responsible_admin_<?php echo $cadmin['staff_id']; ?>','.table-clients','responsible_admin_<?php echo $cadmin['staff_id']; ?>'); return false;">

                           <?php echo get_staff_full_name($cadmin['staff_id']); ?>

                           </a>

                        </li>

                        <?php } ?>

                     </ul>

                  </li>

                  <?php } ?>

               </ul>

            </div>

         </div>



                  <a href="#" data-toggle="modal" data-target="#customers_bulk_action" class="bulk-actions-btn table-btn d-none" data-table=".table-clients"><?php echo _l('bulk_actions'); ?></a>

                  <div class="modal fade" id="customers_bulk_action" tabindex="-1" role="dialog">

                     <div class="modal-dialog" role="document">

                        <div class="modal-content">

                           <div class="modal-header">

                              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

                              <h4 class="modal-title"><?php echo _l('bulk_actions'); ?></h4>

                           </div>

                           <div class="modal-body">

                              <?php if(has_permission('customers','','delete')){ ?>

                              <div class="checkbox checkbox-danger">

                                 <input type="checkbox" name="mass_delete" id="mass_delete">

                                 <label for="mass_delete"><?php echo _l('mass_delete'); ?></label>

                              </div>

                              <hr class="mass_delete_separator" />

                              <?php } ?>

                              <div id="bulk_change">

                                 <?php echo render_select('move_to_groups_customers_bulk[]',$groups,array('id','name'),'customer_groups','', array('multiple'=>true),array(),'','',false); ?>

                              </div>

                           </div>

                           <div class="modal-footer">

                              <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>

                              <a href="#" class="btn btn-primary" onclick="customers_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>

                           </div>

                        </div>

                        <!-- /.modal-content -->

                     </div>

                     <!-- /.modal-dialog -->

                  </div>

         <div id="">

            <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">

            <div class="">



                  <?php

                     $table_data = array();

                     $_table_data = array(

                      '<span class="hide"></span><div class=" mass_select_all_wrap" style=""><input class="form-check-input " type="checkbox" id="mass_select_all" data-to-table="clients"><label></label></div>',

                     //  '<span class="hide"></span><div class="form-check mass_select_all_wrap" style="padding-top:2px"><input class="form-check-input" type="checkbox" id="mass_select_all" data-to-table="clients"><label></label></div>',

                        // array(

                        //  'name'=>_l('the_number_sign'),

                        //  'th_attrs'=>array('class'=>'toggleable sort align-middle','style'=>'width:10%', 'id'=>'th-number')

                        // ),

                         array(

                         'name'=>_l('clients_list_company'),

                         'th_attrs'=>array('class'=>'toggleable sort', 'style'=>'width:10px','id'=>'th-company')

                        ),

                         array(

                         'name'=>_l('contact_primary'),

                         'th_attrs'=>array('class'=>'toggleable sort ' ,'style'=>'width:10%', 'id'=>'th-primary-contact')

                        ),

                         array(

                         'name'=>_l('company_primary_email'),

                         'th_attrs'=>array('class'=>'toggleable sort ','style'=>'width:8%', 'id'=>'th-primary-contact-email')

                        ),

                        array(

                         'name'=>_l('clients_list_phone'),

                         'th_attrs'=>array('class'=>'toggleable sort ', 'id'=>'th-phone')

                        ),

                         array(

                         'name'=>_l('customer_active'),

                         'th_attrs'=>array('class'=>'toggleable sort', 'id'=>'th-active')

                        ),

                        array(

                         'name'=>_l('customer_groups'),

                         'th_attrs'=>array('class'=>'toggleable  tags sort', 'style'=>'width:10%', 'id'=>'th-groups')

                        ),

                        array(

                         'name'=>_l('date_created'),

                         'th_attrs'=>array('class'=>'toggleable sort', 'id'=>'th-date-created')

                        ),



                      );

                     foreach($_table_data as $_t){

                      array_push($table_data,$_t);

                     }



                     $custom_fields = get_custom_fields('customers',array('show_on_table'=>1));

                     foreach($custom_fields as $field){

                      array_push($table_data,$field['name']);

                      array_push($table_data,array(

                        'name'=>'',

                        'th_attrs'=>array('class'=>'unsorting')

                       ));

                     }



                     $table_data = hooks()->apply_filters('customers_table_columns', $table_data);



                     render_datatable($table_data,'clients',[],[

                           'data-last-order-identifier' => 'customers',

                           'data-default-order'         => get_table_last_order('customers'),

                     ]);

                     ?>

                </div>

              </div>

            </div>

            </div>

          </div>

      </div>

   </div>

<?php init_tail(); ?>

<script>

    $(function(){

       var CustomersServerParams = {};

       $.each($('._hidden_inputs._filters input'),function(){

          CustomersServerParams[$(this).attr('name')] = '[name="'+$(this).attr('name')+'"]';

      });

       CustomersServerParams['exclude_inactive'] = '[name="exclude_inactive"]:checked';



       var tAPI = initDataTable('.table-clients', admin_url+'clients/table', [0], [0], CustomersServerParams,<?php echo hooks()->apply_filters('customers_table_default_order', json_encode(array(2,'asc'))); ?>);

       $('input[name="exclude_inactive"]').on('change',function(){

           tAPI.ajax.reload();

       });

   });

   function customers_bulk_action(event) {

       var r = confirm(app.lang.confirm_action_prompt);

       if (r == false) {

           return false;

       } else {

           var mass_delete = $('#mass_delete').prop('checked');

           var ids = [];

           var data = {};

           if(mass_delete == false || typeof(mass_delete) == 'undefined'){

               data.groups = $('select[name="move_to_groups_customers_bulk[]"]').selectpicker('val');

               if (data.groups.length == 0) {

                   data.groups = 'remove_all';

               }

           } else {

               data.mass_delete = true;

           }

           var rows = $('.table-clients').find('tbody tr');

           $.each(rows, function() {

               var checkbox = $($(this).find('td').eq(0)).find('input');

               if (checkbox.prop('checked') == true) {

                   ids.push(checkbox.val());

               }

           });

           data.ids = ids;

           $(event).addClass('disabled');

           setTimeout(function(){

             $.post(admin_url + 'clients/bulk_action', data).done(function() {

              window.location.reload();

          });

         },50);

       }

   }

</script>

</body>

</html>


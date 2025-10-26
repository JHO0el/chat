<?php defined('BASEPATH') or exit('No direct script access allowed');



 $table_data = array();
 $_table_data = array(
    '<span class="d-none"></span><div class="" style=""><input class="form-check-input" type="checkbox" id="mass_select_all" data-to-table="opportunities"><label></label></div>',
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
  $_table_data[] =  array(
      'name'=>_l('opportunities_dt_opportunity_value'),
      'th_attrs'=>array('class'=>'toggleable sort align-middle', 'id'=>'th-opportunity-value')
  );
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

  render_datatable($table_data, isset($class) ?  $class : 'opportunities',
                    array('customizable-table'),
                    array(
                    'id'=>'table-opportunities',
                    'data-last-order-identifier'=>'opportunities',
                    'data-default-order'=>get_table_last_order('opportunities'),
                  ));


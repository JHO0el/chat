<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if(isset($client)){ ?>
<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2  mx-lg-n2 px-lg-2">
    <div class="row">
        <div class="col-xl-12">
            <div class="d-sm-flex justify-content-between  align-items-center">
                <h3 class=""><?php echo _l('proposals'); ?></h3>
                <div class="d-flex">
                    <?php if(has_permission('proposals','','create')){ ?>
                        <a href="<?php echo admin_url('proposals/proposal?rel_type=customer&rel_id='.$client->userid); ?>" class="btn btn-primary me-2<?php if($client->active == 0){echo ' disabled';} ?>"><span class="fas fa-plus fs--1 me-1"></span><?php echo _l('new_proposal'); ?></a>
                        <?php } ?>
                        <?php if(total_rows(db_prefix().'proposals',array('rel_type'=>'customer','rel_id'=>$client->userid))> 0 && (has_permission('proposals','','create') || has_permission('proposals','','edit'))){ ?>
                        <a href="#" class="btn btn-phoenix-primary " data-toggle="modal" data-target="#sync_data_proposal_data"><?php echo _l('sync_data'); ?></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if(total_rows(db_prefix().'proposals',array('rel_type'=>'customer','rel_id'=>$client->userid))> 0 && (has_permission('proposals','','create') || has_permission('proposals','','edit'))){ ?>
<?php $this->load->view('admin/proposals/sync_data',array('related'=>$client,'rel_id'=>$client->userid,'rel_type'=>'customer')); ?>
<?php } ?>
<?php
$table_data = array(
 _l('proposal') . ' #',
 _l('proposal_subject'),
 _l('proposal_total'),
 _l('proposal_date'),
 _l('proposal_open_till'),
 _l('tags'),
 _l('proposal_date_created'),
 _l('proposal_status'),
 array(
    'name'=>'',
    'th_attrs'=>array('class'=>'unsorting')
 ));
$custom_fields = get_custom_fields('proposal',array('show_on_table'=>1));
foreach($custom_fields as $field){
 array_push($table_data,$field['name']);
}

$table_data = hooks()->apply_filters('proposals_relation_table_columns', $table_data);

render_datatable($table_data,'proposals-client-profile',[],[
    'data-last-order-identifier' => 'proposals-relation',
    'data-default-order'         => get_table_last_order('proposals-relation'),
]);
?>
<?php } ?>

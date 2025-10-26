<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<ul class="search-box" id="top_search_dropdown">
    <?php
    $total = 0;
    foreach($result as $data){
       if(count($data['result']) > 0){
           $total++;
           ?>
           <li role="separator" class="divider"></li>
           <li class="dropdown-header"><?php echo $data['search_heading']; ?></li>
       <?php } ?>
       <?php foreach($data['result'] as $_result){
        $output = '';
        switch($data['type']){
            case 'clients':
            $output = '<a href="'.admin_url('clients/client/'.$_result['userid']).'">'.$_result['company'] .'</a>';
            break;
            case 'contacts':
            $output = '<a href="'.admin_url('clients/client/'.$_result['userid'].'?contactid='.$_result['id']).'">'.$_result['firstname'] .' ' . $_result['lastname'] .' <small>'.get_company_name($_result['userid']).'</small></a>';
            break;
            case 'leads':
            $output = '<a href="#" onclick="init_lead('.$_result['id'].');return false;">'.$_result['name'].'</a>';
            break;
            case 'lost_leads':
            $output = '<a href="#" onclick="init_lead('.$_result['id'].');return false;">'.$_result['name'].'</a>';
            break;
            case 'opportunities':
            $output = '<a href="#" onclick="init_opportunity('.$_result['id'].');return false;">'.$_result['title'].'</a>';
            break;
            case 'lost_opportunities':
            $output = '<a href="#" onclick="init_opportunity('.$_result['id'].');return false;">'.$_result['title'].'</a>';
            break;
        }
        ?>
        <li><?php echo hooks()->apply_filters('', $output, ['result'=>$_result, 'type'=>$data['type']]); ?></li>
    <?php } ?>
<?php } ?>
<?php if($total == 0){ ?>
    <li class="padding-5 text-center search-no-results"><?php echo _l('not_results_found'); ?></li>
<?php } ?>
</ul>

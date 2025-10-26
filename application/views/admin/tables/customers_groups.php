<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = ['name'];

$sIndexColumn = 'id';
$sTable       = db_prefix().'customers_groups';
$where        = [];

if(get_staff_company_id()){
    array_push($where, 'AND '.db_prefix().'customers_groups.companyid=' . get_staff_company_id());
}

$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, [], $where, ['id']);
$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    for ($i = 0 ; $i < count($aColumns) ; $i++) {
        $_data = '<a href="#" data-toggle="modal" class="fw-bold" data-target="#customer_group_modal" data-id="' . $aRow['id'] . '">' . $aRow[$aColumns[$i]] . '</a>';

        $row[] = $_data;
    }
    $options = icon_btn('#', 'pencil', 'btn-outline-warning fs--2', ['data-toggle' => 'modal', 'data-target' => '#customer_group_modal', 'data-id' => $aRow['id']]);
    $row[]   ='<span class="d-flex gap-2">'. $options .= icon_btn('clients/delete_group/' . $aRow['id'], 'trash', 'btn-outline-danger _delete fs--2').'</span>';

    $output['aaData'][] = $row;
}

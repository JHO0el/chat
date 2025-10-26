<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'name',
    'description',
    ];
$sIndexColumn = 'id';
$sTable       = db_prefix().'expenses_categories';
$where = [];

if(get_staff_company_id()){
    array_push($where, 'AND ' .db_prefix() . 'expenses_categories.companyid=' . get_staff_company_id());
}

$result       = data_tables_init($aColumns, $sIndexColumn, $sTable, [], $where, [
    'id',
    ]);
$output  = $result['output'];
$rResult = $result['rResult'];
foreach ($rResult as $aRow) {
    $row = [];
    for ($i = 0; $i < count($aColumns); $i++) {
        $_data = $aRow[$aColumns[$i]];
        if ($aColumns[$i] == 'name') {
            $_data = '<a href="#" class="fw-bold" onclick="edit_category(this,' . $aRow['id'] . '); return false;" data-name="' . $aRow['name'] . '" data-description="' . clear_textarea_breaks($aRow['description']) . '">' . $_data . '</a>';
        }
        $row[] = $_data;
    }
    $options = icon_btn('#', 'pencil', 'btn-outline-warning fs--2', [
        'onclick'          => 'edit_category(this,' . $aRow['id'] . '); return false;',
        'data-name'        => $aRow['name'],
        'data-description' => clear_textarea_breaks($aRow['description']),
        ]);
    $options .= icon_btn('expenses/delete_category/' . $aRow['id'], 'trash', 'btn-outline-danger fs--2 _delete');
    $row[]              = '<div class="d-flex gap-1">'.$options.'</div>';
    $output['aaData'][] = $row;
}

<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'name',
    'template',
];
$sIndexColumn = 'id';
$sTable       = db_prefix().'contracts_types';

$where = [];

if(get_staff_company_id()){
    array_push($where, 'AND ' .db_prefix() . 'contracts_types.companyid=' . get_staff_company_id());
}

$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, [], $where, ['id']);
$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    for ($i = 0; $i < count($aColumns); $i++) {
        $_data = $aRow[$aColumns[$i]];
        if ($aColumns[$i] == 'name') {
            $_data = '<span class="fw-bold m-0 p-0">' . $_data . '</span> ' . '<span class="badge pull-right">' . total_rows(db_prefix().'contracts', ['contract_type' => $aRow['id'], 'companyid' => get_staff_company_id()]) . '</span>';
            // $_data = '<a href="#" class="fw-bold" onclick="edit_type(this,' . $aRow['id'] . '); return false;" data-name="' . htmlspecialchars($aRow['name'], ENT_QUOTES) . '">' . $_data . '</a> ' . '<span class="badge pull-right">' . total_rows(db_prefix().'contracts', ['contract_type' => $aRow['id'], 'companyid' => get_staff_company_id()]) . '</span>';
        } else if ($aColumns[$i] == 'template') {
            $options = icon_btn('#', 'pencil', 'btn-outline-warning fs--2', [
                'onclick' => 'edit_type(this ,' . $aRow['id'] . '); return false;',
                'data-name' => htmlspecialchars($aRow['name'], ENT_QUOTES),
                'data-template' => htmlspecialchars($aRow['template'], ENT_QUOTES),
            ]);
            $options .= icon_btn('contracts/delete_contract_type/' . $aRow['id'], 'trash', 'btn-outline-danger fs--2 _delete');
            $_data = '<div class="d-flex gap-1">'.$options.'</div>';
        }
        $row[] = $_data;
    }

    $output['aaData'][] = $row;
}
?>

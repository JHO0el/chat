<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = ['id', 'name', '(SELECT COUNT(id) FROM ' . db_prefix() . 'estimate_requests WHERE ' . db_prefix() . 'estimate_requests.from_form_id = ' . db_prefix() . 'estimate_request_forms.id)', 'dateadded'];

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'estimate_request_forms';
$where        = [];

if(get_staff_company_id()){
    array_push($where, 'AND ' .db_prefix() . 'estimate_request_forms.companyid=' . get_staff_company_id());
}

$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, [], $where, ['form_key', 'id']);
$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    for ($i = 0; $i < count($aColumns); $i++) {
        $_data = $aRow[$aColumns[$i]];
        if ($aColumns[$i] == 'name') {
            $_data = '<a href="' . admin_url('estimate_request/form/' . $aRow['id']) . '">' . $_data . '</a>';
            // $_data .= '<div class="row-options">';
            // $_data .= '<a href="' . site_url('forms/quote/' . $aRow['form_key']) . '" target="_blank">' . _l('view') . '</a>';
            // $_data .= ' | <a href="' . admin_url('estimate_request/form/' . $aRow['id']) . '">' . _l('edit') . '</a>';
            // $_data .= ' | <a href="' . admin_url('estimate_request/delete_form/' . $aRow['id']) . '" class="text-danger _delete">' . _l('delete') . '</a>';
            // $_data .= '</div>';



            // $_data = $rowOption;
            $_data = $_data;

        } elseif ($aColumns[$i] == 'dateadded') {
            $_data = '<span class="text-has-action is-date" data-toggle="tooltip" data-title="' . _dt($_data) . '">' . time_ago($_data) . '</span>';
        }

        $row[] = $_data;
    }

    $rowOption = '<div class="btn-group">
                <a href="#" class="dropdown-toggle fs-1 text-black me-1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-h"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                <li>
                    <a href="' . site_url('forms/quote/' . $aRow['form_key'])  . '" target="_blank" class="fw-semi-bold"> <i class="far fa-eye me-1"></i>' . _l('view') . '</a>
                <li>
                <li>
                    <a href="' . admin_url('estimate_request/form/' . $aRow['id']) . '" target="_blank" class="fw-semi-bold"> <i class="fas fa-pencil me-1"></i>' . _l('edit') . '</a>
                <li>
                <li>
                    <a href="' . admin_url('estimate_request/delete_form/' . $aRow['id']) . '" target="_blank" class="fw-semi-bold"> <i class="fas fa-trash me-1"></i>' . _l('delete') . '</a>
                <li>
                ';

    $rowOption .='</div>';
    $row[] = $rowOption;

    $row['DT_RowClass'] = 'has-row-options';

    $output['aaData'][] = $row;
}

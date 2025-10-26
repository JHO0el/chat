<?php

defined('BASEPATH') or exit('No direct script access allowed');

// $has_permission_delete = has_permission('companies', '', 'delete');

$aColumns = [
    'name',
    'position',
    'industry',
    'logo',
    'address',
    'state',
    'phonenumber',
    // 'email',
    // db_prefix() . 'roles.name',
    // 'last_login',
    // 'active',
    ];

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'companies';

$where = hooks()->apply_filters('company_table_sql_where', []);

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    for ($i = 0; $i < count($aColumns); $i++) {
        if (strpos($aColumns[$i], 'as') !== false && !isset($aRow[$aColumns[$i]])) {
            $_data = $aRow[strafter($aColumns[$i], 'as ')];
        } else {
            $_data = $aRow[$aColumns[$i]];
        }
        if ($aColumns[$i] == 'name') {
                $_data ='<div style="display:flex;gap:7px;align-items: center;"> <img src="'. base_url('uploads/company/'.$aRow['logo']) .'" class="staff-profile-image-small">';
                $_data .= '<p class="fw-bold mb-0 pb-0">'. $aRow['name'] .'</p> </div>';
        }
        elseif ($aColumns[$i] == 'position') {
                $_data = '<p>'. $_data .'</p>';
        }
        if ($aColumns[$i] == 'industry') {
                $_data = '<p>'. $aRow['industry'] .'</p>';
        }
        if ($aColumns[$i] == 'address') {
                $_data = '<p>'. $aRow['address'] .'</p>';
        }
        if ($aColumns[$i] == 'state') {
                $_data = '<p>'. $aRow['state'] .'</p>';
        }
        if ($aColumns[$i] == 'phonenumber') {
                $_data = '<p>'. $aRow['phonenumber'] .'</p>';
        }
        // elseif ($aColumns[$i] == 'email') {
        //     $_data = '<a href="mailto:' . $_data . '" class="fw-bold">' . $_data . '</a>';
        // } else {
        //     if (strpos($aColumns[$i], 'date_picker_') !== false) {
        //         $_data = (strpos($_data, ' ') !== false ? _dt($_data) : _d($_data));
        //     }
        // }

        $row[] = $_data;
    }
    // $rowOption = '<div class="btn-group">
    // <a href="#" class="dropdown-toggle fs-1 text-black me-1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    //     <i class="fas fa-ellipsis-h"></i>
    // </a>
    // <ul class="dropdown-menu dropdown-menu-right">
    // ';
    // $rowOption .= '<li><a href="' . admin_url('staff/member/' . $aRow['staffid']) . '" class="fw-bold">' . _l('view') . '</a></li>';
    // if (($has_permission_delete && ($has_permission_delete && !is_admin($aRow['staffid']))) || is_admin()) {
    //     if ($has_permission_delete && $output['iTotalRecords'] > 1 && $aRow['staffid'] != get_staff_user_id()) {
    //         $_data .= '<li><a href="#" onclick="delete_staff_member(' . $aRow['staffid'] . '); return false;" class="text-danger">' . _l('delete') . '</a></li>';
    //     }
    // }

    // $rowOption .='</ul></div>';

    // $row[] = $rowOption;

    // $row['DT_RowClass'] = 'has-row-options';

    $row = hooks()->apply_filters('company_table_row', $row, $aRow);

    $output['aaData'][] = $row;
}

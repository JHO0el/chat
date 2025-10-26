<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'description',
    'date',
    'staff',
    'isnotified',
    ];

$sIndexColumn = 'id';

if($rel_type === 'lead' || $rel_type === 'opportunity'){
    array_unshift($aColumns, 'title');
}

$sTable       = db_prefix().'reminders';
$where        = [
    'AND rel_id=' . $id . ' AND rel_type="' . $rel_type . '"',
    ];


if(get_staff_company_id()){
    array_push($where, ' AND '.  db_prefix() . 'reminders.companyid =' . get_staff_company_id());
}
$join = [
    'JOIN '.db_prefix().'staff ON '.db_prefix().'staff.staffid = '.db_prefix().'reminders.staff',
    ];

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [
    'firstname',
    'lastname',
    'id',
    'creator',
    'rel_type',
    ]);
$output  = $result['output'];
$rResult = $result['rResult'];

function compareDates($a, $b) {
    // Convierte las fechas a objetos DateTime para compararlas
    $dateA = new DateTime($a['date']);
    $dateB = new DateTime($b['date']);

    // Compara las fechas y devuelve el resultado en orden descendente
    if ($dateA == $dateB) {
        return 0;
    }
    return ($dateA > $dateB) ? -1 : 1;
}

// Ordena el array usando la funci��n de comparaci��n
usort($rResult, 'compareDates');
foreach ($rResult as $aRow) {
    $row = [];
    $rowOption='';
    for ($i = 0; $i < count($aColumns); $i++) {
        $_data = $aRow[$aColumns[$i]];
        if ($aColumns[$i] == 'staff') {
            $_data = '<a href="' . admin_url('staff/profile/' . $aRow['staff']) . '">' . staff_profile_image($aRow['staff'], [
                'staff-profile-image-small',
                ]) . ' ' . $aRow['firstname'] . ' ' . $aRow['lastname'] . '</a>';
        } elseif ($aColumns[$i] == 'description') {
            if ($aRow['creator'] == get_staff_user_id() || is_admin()) {
                // $_data .= '<div class="row-options">';
                // if ($aRow['isnotified'] == 0) {
                //     $_data .= '<a href="#" onclick="edit_reminder(' . $aRow['id'] . ',this); return false;" class="edit-reminder">' . _l('edit') . '</a> | ';
                // }
                // $_data .= '<a href="' . admin_url('misc/delete_reminder/' . $id . '/' . $aRow['id'] . '/' . $aRow['rel_type']) . '" class="text-danger delete-reminder">' . _l('delete') . '</a>';
                // $_data .= '</div>';

                $rowOption = '<div class="btn-group">
                <a href="#" class="dropdown-toggle fs-1 text-black me-1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-h"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                ';
                // if ($aRow['isnotified'] == 0) {
                    $rowOption .= '<li><a href="#" onclick="edit_reminder(' . $aRow['id'] . ',this); return false;" class="edit-reminder">' . _l('edit') . '</a></li> ';
                // }
                $rowOption .= '<li><a href="' . admin_url('misc/delete_reminder/' . $id . '/' . $aRow['id'] . '/' . $aRow['rel_type']) . '" class="text-danger delete-reminder">' . _l('delete') . '</a></li>';
                $rowOption .='</ul></div>';
            }
        } elseif ($aColumns[$i] == 'isnotified') {
            if ($_data == 1) {
                $_data = _l('reminder_is_notified_boolean_yes');
            } else {
                $_data = _l('reminder_is_notified_boolean_no');
            }
        }
        elseif ($aColumns[$i] == 'date') {
            $_data = _dt($_data);
        }

        $row[] = $_data;
    }
    $row[] = $rowOption;

    $row['DT_RowClass'] = 'has-row-options';
    $output['aaData'][] = $row;
}

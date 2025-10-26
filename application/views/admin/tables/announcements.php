<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'name',
    'dateadded',
    ];

$sIndexColumn = 'announcementid';
$sTable       = db_prefix().'announcements';
$where        = [];
$is_admin     = is_admin();

if (!is_admin()) {
    $where = ['AND showtostaff=1'];
}

if(get_staff_user_id()){
    array_push($where, 'AND '.db_prefix().'announcements.companyid=' . get_staff_user_id());
}

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, [], $where, [
    'announcementid',
    'showtostaff',
    '(SELECT COUNT(*) FROM '.db_prefix().'dismissed_announcements WHERE announcementid='.db_prefix().'announcements.announcementid AND staff=1 AND userid='.get_staff_user_id().') as is_dismissed'
    ]);

$output   = $result['output'];
$rResult  = $result['rResult'];
$is_admin = is_admin();
foreach ($rResult as $aRow) {
    $row = [];
    for ($i = 0; $i < count($aColumns); $i++) {
        $_data = $aRow[$aColumns[$i]];
        if ($aColumns[$i] == 'name') {
            if ($is_admin) {
                $_data = '<a href="' . admin_url('announcements/announcement/' . $aRow['announcementid']) . '" class="fs--1 fw-bold">' . $_data . '</a>';
            } else {
                $_data = '<a href="' . admin_url('announcements/view/' . $aRow['announcementid']) . '" class="fs--1 fw-bold">' . $_data . '</a>';
            }
        } elseif ($aColumns[$i] == 'dateadded') {
            $_data = _df($_data,false);
        }
        $row[] = $_data;
    }

    $row['DT_RowClass'] = '';

    $rowOption = '<div class="btn-group">
    <a href="#" class="dropdown-toggle fs-1 text-black me-1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-ellipsis-h"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-right">
    <li>
        <a href="' . admin_url('announcements/view/' . $aRow['announcementid']) . '">' . _l('view') . '</a>
    <li>';

    if (!$aRow['is_dismissed'] && $aRow['showtostaff'] == '1') {
        $rowOption .= '<li><a href="' . admin_url('misc/dismiss_announcement/' . $aRow['announcementid']) . '"><b>' . _l('dismiss_announcement') . '</b></a></li>';
    }

    if (is_admin()) {
        $rowOption .= '<li><a href="' . admin_url('announcements/announcement/' . $aRow['announcementid']) . '">' . _l('edit') . '</a></li>';
        $rowOption .= '<li><a href="' . admin_url('announcements/delete/' . $aRow['announcementid']) . '" class="text-danger _delete">' . _l('delete') . '</a></li>';
    }

    $rowOption .='</ul></div>';

    $row[] = $rowOption;

    if (!$aRow['is_dismissed'] && $aRow['showtostaff'] == '1') {
        $row['DT_RowClass'] .= ' ';
    }

    $output['aaData'][] = $row;
}

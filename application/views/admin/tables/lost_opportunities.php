<?php

defined('BASEPATH') or exit('No direct script access allowed');

$this->ci->load->model('gdpr_model');
$lockAfterConvert      = get_option('opportunity_lock_after_convert_to_customer');
$has_permission_delete = has_permission('opportunities', '', 'delete');
$custom_fields         = get_table_custom_fields('opportunities');
$consentOpportunities          = get_option('gdpr_enable_consent_for_opportunities');
$statuses              = $this->ci->opportunities_model->get_status();

$aColumns = [
    '1',
    db_prefix() . 'opportunities.id as id',
    db_prefix() . 'opportunities.name as name',
    ];
if (is_gdpr() && $consentOpportunities == '1') {
    $aColumns[] = '1';
}
$aColumns = array_merge($aColumns, ['company',
    db_prefix() . 'opportunities.email as email',
    db_prefix() . 'opportunities.phonenumber as phonenumber',
    'opportunity_value',
    '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'opportunities.id and rel_type="opportunity" ORDER by tag_order ASC LIMIT 1) as tags',
    'firstname as assigned_firstname',
    db_prefix() . 'opportunities_status.name as status_name',
    db_prefix() . 'opportunities_sources.name as source_name',
    'lastcontact',
    'dateadded',
]);

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'opportunities';

$join = [
    'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'opportunities.assigned',
    'LEFT JOIN ' . db_prefix() . 'opportunities_status ON ' . db_prefix() . 'opportunities_status.id = ' . db_prefix() . 'opportunities.status',
    'JOIN ' . db_prefix() . 'opportunities_sources ON ' . db_prefix() . 'opportunities_sources.id = ' . db_prefix() . 'opportunities.source',
];

foreach ($custom_fields as $key => $field) {
    $selectAs = (is_cf_date($field) ? 'date_picker_cvalue_' . $key : 'cvalue_' . $key);
    array_push($customFieldsColumns, $selectAs);
    array_push($aColumns, 'ctable_' . $key . '.value as ' . $selectAs);
    array_push($join, 'LEFT JOIN ' . db_prefix() . 'customfieldsvalues as ctable_' . $key . ' ON ' . db_prefix() . 'opportunities.id = ctable_' . $key . '.relid AND ctable_' . $key . '.fieldto="' . $field['fieldto'] . '" AND ctable_' . $key . '.fieldid=' . $field['id']);
}

$where  = [];
$filter = false;

if ($this->ci->input->post('custom_view')) {
    $filter = $this->ci->input->post('custom_view');
    if ($filter == 'lost') {
        array_push($where, 'AND lost = 1');
    } elseif ($filter == 'junk') {
        array_push($where, 'AND junk = 1');
    } elseif ($filter == 'not_assigned') {
        array_push($where, 'AND assigned = 0');
    } elseif ($filter == 'contacted_today') {
        array_push($where, 'AND lastcontact LIKE "' . date('Y-m-d') . '%"');
    } elseif ($filter == 'created_today') {
        array_push($where, 'AND dateadded LIKE "' . date('Y-m-d') . '%"');
    } elseif ($filter == 'public') {
        array_push($where, 'AND is_public = 1');
    } elseif (startsWith($filter, 'consent_')) {
        array_push($where, 'AND ' . db_prefix() . 'opportunities.id IN (SELECT opportunity_id FROM ' . db_prefix() . 'consents WHERE purpose_id=' . $this->ci->db->escape_str(strafter($filter, 'consent_')) . ' and action="opt-in" AND date IN (SELECT MAX(date) FROM ' . db_prefix() . 'consents WHERE purpose_id=' . $this->ci->db->escape_str(strafter($filter, 'consent_')) . ' AND opportunity_id=' . db_prefix() . 'opportunities.id))');
    }
}

if(get_staff_company_id()){
    array_push($where, 'AND ' . db_prefix() . 'opportunities.companyid=' . get_staff_company_id());
}

// array_push($where, 'AND status IS NOT NULL ');

// if (!$filter || ($filter && $filter != 'lost' && $filter != 'junk')) {
//     array_push($where, 'AND lost = 0 AND junk = 0');
// }

// if (has_permission('opportunities', '', 'view') && $this->ci->input->post('assigned')) {
    array_push($where, 'AND assigned =' . $this->ci->db->escape_str($this->ci->input->post('assigned')));
// }

if ($this->ci->input->post('added')) {

    $filter = $this->ci->input->post('added');
    $start_date = $this->ci->input->post('added_start');
    $end_date = $this->ci->input->post('added_end');

    switch ($filter) {
        case 'this_week':
            array_push($where, ' AND '. db_prefix().'opportunities.last_status_change >= "' . date('Y-m-d', strtotime('Monday this week')) . '"');
            array_push($where, ' AND '. db_prefix().'opportunities.last_status_change < "' . date('Y-m-d', strtotime('Monday next week')) . '"');
            break;
        case 'last_week':
            array_push($where, ' AND '. db_prefix().'opportunities.last_status_change >= "' . date('Y-m-d', strtotime('-1 week Monday')) . '"');
            array_push($where, ' AND '. db_prefix().'opportunities.last_status_change < "' . date('Y-m-d', strtotime('Monday')) . '"');
            break;
        case 'today':
            array_push($where, ' AND DATE('.db_prefix().'opportunities.last_status_change) = "' . date('Y-m-d') . '"');
            break;
        case 'this_month':
            array_push($where, ' AND MONTH('.db_prefix().'opportunities.last_status_change) = ' . date('m'));
            array_push($where, ' AND YEAR('.db_prefix().'opportunities.last_status_change) = ' . date('Y'));
            break;
        case 'last_month':
            $this_month = date('m');
            $this_year = date('Y');
            if ($this_month == 1) {
                $last_month = 12;
                $last_year = $this_year - 1;
            } else {
                $last_month = $this_month - 1;
                $last_year = $this_year;
            }
            array_push($where, ' AND MONTH('.db_prefix().'opportunities.last_status_change) = ' . $last_month);
            array_push($where, ' AND YEAR('.db_prefix().'opportunities.last_status_change) = ' . $last_year);
            break;
        case 'this_year':
            array_push($where, ' AND YEAR('.db_prefix().'opportunities.last_status_change) = ' . date('Y'));
            break;
        case 'last_year':
            array_push($where, ' AND YEAR('.db_prefix().'opportunities.last_status_change) = ' . (date('Y') - 1));
            break;
        case 'custom':
            array_push($where, ' AND DATE('.db_prefix().'opportunities.last_status_change) >= "' . date('Y-m-d', strtotime($start_date)) . '"');
            array_push($where, ' AND DATE('.db_prefix().'opportunities.last_status_change) <= "' . date('Y-m-d', strtotime($end_date)) . '"');
            break;
        default:
            break;
    }
}


// array_push($where, 'AND junk = 1');
// array_push($where, 'AND lost = 1');
// array_push($where, 'OR junk = 1');

if ($this->ci->input->post('status')
    && count($this->ci->input->post('status')) > 0
    && ($filter != 'lost' && $filter != 'junk')) {
    array_push($where, 'AND status IN (' . implode(',', $this->ci->db->escape_str($this->ci->input->post('status'))) . ')');
}

if ($this->ci->input->post('state_id')) {
    array_push($where, 'AND state_id =' . $this->ci->db->escape_str($this->ci->input->post('state_id')));
}

if ($this->ci->input->post('source')) {
    array_push($where, 'AND source =' . $this->ci->db->escape_str($this->ci->input->post('source')));
}

if (!has_permission('opportunities', '', 'view')) {
    array_push($where, 'AND (assigned =' . get_staff_user_id() . ' OR addedfrom = ' . get_staff_user_id() . ' OR is_public = 1)');
}


$aColumns = hooks()->apply_filters('opportunities_table_sql_columns', $aColumns);

// Fix for big queries. Some hosting have max_join_limit
if (count($custom_fields) > 4) {
    @$this->ci->db->query('SET SQL_BIG_SELECTS=1');
}

$additionalColumns = hooks()->apply_filters('opportunities_table_additional_columns_sql', [
    'junk',
    'lost',
    'color',
    'status',
    'state_id',
    'assigned',
    'last_status_change',
    'lastname as assigned_lastname',
    db_prefix() . 'opportunities.addedfrom as addedfrom',
    '(SELECT count(opportunityid) FROM ' . db_prefix() . 'clients WHERE ' . db_prefix() . 'clients.opportunityid=' . db_prefix() . 'opportunities.id) as is_converted',
    'zip',
]);

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, $additionalColumns);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {

    $row = [];

    // $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';
    $row[] = '<div class="form-check" style="padding-left: 23px;"><input class="form-check-input" type="checkbox" value="' . $aRow['userid'] . '"><label></label></div>';

    $hrefAttr = 'href="' . admin_url('opportunities/index/' . $aRow['id']) . '" onclick="init_opportunity(' . $aRow['id'] . ');return false;"';
    // $row[]    = '<a ' . $hrefAttr . ' class="text-1100 fw-bold">' . $aRow['id'] . '</a>';

    $nameRow = '<a ' . $hrefAttr . ' class="fw-bold">' . $aRow['name'] . '</a>';

    $row[] = $nameRow;

    if (is_gdpr() && $consentOpportunities == '1') {
        $consentHTML = '<p class="bold"><a href="#" onclick="view_opportunity_consent(' . $aRow['id'] . '); return false;">' . _l('view_consent') . '</a></p>';
        $consents    = $this->ci->gdpr_model->get_consent_purposes($aRow['id'], 'opportunity');

        foreach ($consents as $consent) {
            $consentHTML .= '<p style="margin-bottom:0px;">' . $consent['name'] . (!empty($consent['consent_given']) ? '<i class="fa fa-check text-success pull-right"></i>' : '<i class="fa fa-remove text-danger pull-right"></i>') . '</p>';
        }
        $row[] = $consentHTML;
    }

    $companycc = isset($aRow['company']) ? $aRow['company'] : '';
    $row[] = !empty($companycc) ? substr($companycc, 0, 10) : '';

    $row[] = ($aRow['email'] != '' ? '<a  class="fw-bold" href="mailto:' . $aRow['email'] . '">' . $aRow['email'] . '</a>' : '');

    $row[] = ($aRow['phonenumber'] != '' ? '<a href="tel:' . $aRow['phonenumber'] . '" class="text-1100 fw-bold">' . $aRow['phonenumber'] . '</a>' : '');

    $assignedOutput = '';
    if ($aRow['assigned'] != 0) {
        $full_name = $aRow['assigned_firstname'] . ' ' . $aRow['assigned_lastname'];

        $assignedOutput = '<a data-toggle="tooltip" data-title="' . $full_name . '" href="' . admin_url('profile/' . $aRow['assigned']) . '">' . staff_profile_image($aRow['assigned'], [
            'staff-profile-image-small',
            ]) . '</a>';

        // For exporting
        $assignedOutput .= '<span class="fw-semi-bold ml-2" style="margin-left:10px">' . $full_name . '</span>';
    }

    $row[] = $assignedOutput;
    $row[] = '<span data-toggle="tooltip" data-title="' . _dt($aRow['last_status_change']) . '" class="fw-semi-bold is-date">' . _df($aRow['last_status_change']) . '</span>';

    // $row[] = ($aRow['lastcontact'] == '0000-00-00 00:00:00' || !is_date($aRow['lastcontact']) ? '' : '<span data-toggle="tooltip" data-title="' . _dt($aRow['lastcontact']) . '" class=" fw-semi-boldis-date">' . _df($aRow['lastcontact']) . '</span>');

    if ($aRow['lost'] == 1) {
        $outputStatus = '<span class="label label-info inline-block">' . _l('opportunity_lost') . '</span>';
    } elseif ($aRow['junk'] == 1) {
        $outputStatus = '<span class="label label-warning inline-block">' . _l('opportunity_junk') . '</span>';
    }

    $row[] = $outputStatus;

    $locked = false;

    if ($aRow['is_converted'] > 0) {
        $locked = ((!is_admin() && $lockAfterConvert == 1) ? true : false);
    }

    $option = '<div class="d-flex gap-2">' . icon_btn('opportunities/restore_opportunity/' . $aRow['id'], 'refresh', 'btn-outline-primary fs--2', ['data-toggle' => "tooltip", 'aria-label' => "Ver estadísticas rápidas", 'data-bs-original-title' => "Restaurar opportunity"]) . '</div>';
    $row[] = $option;

// Custom fields add values
    foreach ($customFieldsColumns as $customFieldColumn) {
        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);
    }

    $row['DT_RowId'] = 'opportunity_' . $aRow['id'];

    if ($aRow['assigned'] == get_staff_user_id()) {
        $row['DT_RowClass'] = 'alert-info';
    }

    if (isset($row['DT_RowClass'])) {
        $row['DT_RowClass'] .= ' has-row-options';
    } else {
        $row['DT_RowClass'] = 'has-row-options';
    }

    $row = hooks()->apply_filters('opportunities_table_row_data', $row, $aRow);

    $output['aaData'][] = $row;
}

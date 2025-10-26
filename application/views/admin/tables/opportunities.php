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

$aColumns = array_merge($aColumns, [
    // 'company',
    // 'opportunity_value',
    // 'firstname as assigned_firstname',

    db_prefix() . 'staff.firstname as assigned_firstname',
    db_prefix() . 'clients.company as company',
    db_prefix() . 'opportunities.email as email',
    db_prefix() . 'opportunities.phonenumber as phonenumber',
    db_prefix() . 'opportunities.assigned as assigned',
    db_prefix() . 'opportunities.status as status',
    db_prefix() . 'opportunities.opportunity_value as opportunity_value',
    '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'opportunities.id and rel_type="opportunity" ORDER by tag_order ASC LIMIT 1) as tags',
    db_prefix() . 'opportunities_status.name as status_name',
    db_prefix() . 'opportunities_sources.name as source_name',
    db_prefix() . 'opportunities.lastcontact as lastcontact',
    db_prefix() . 'opportunities.dateadded as dateadded',
]);

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'opportunities';

$join = [
    'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'opportunities.assigned',
    'LEFT JOIN ' . db_prefix() . 'opportunities_status ON ' . db_prefix() . 'opportunities_status.id = ' . db_prefix() . 'opportunities.status',
    'JOIN ' . db_prefix() . 'opportunities_sources ON ' . db_prefix() . 'opportunities_sources.id = ' . db_prefix() . 'opportunities.source',
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'opportunities.client_id',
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


if ($clientid != '') {
    array_push($where, ' AND client_id=' . $this->ci->db->escape_str($clientid));
}


if(get_staff_company_id()){
    array_push($where, 'AND ' . db_prefix() . 'opportunities.companyid=' . get_staff_company_id());
}

array_push($where, 'AND status IS NOT NULL ');

if (!$filter || ($filter && $filter != 'lost' && $filter != 'junk')) {
    array_push($where, 'AND lost = 0 AND junk = 0');
}

if (has_permission('opportunities', '', 'view') && $this->ci->input->post('assigned')) {
    array_push($where, 'AND assigned =' . $this->ci->db->escape_str($this->ci->input->post('assigned')));
}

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
    // 'junk',
    // 'lost',
    // 'color',
    // 'status',
    'title',
    // 'state_id',
    // 'assigned',
    // 'zip',
]);

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, $additionalColumns);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {


    $row = [];

    // $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';
    $row[] = '<div class="form-check" style="padding-left: 23px;"><input class="form-check-input" type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';

    $hrefAttr = 'href="' . admin_url('opportunities/index/' . $aRow['id']) . '" onclick="init_opportunity(' . $aRow['id'] . ');return false;"';
    // $row[]    = '<a ' . $hrefAttr . ' class="text-1100 fw-bold">' . $aRow['id'] . '</a>';

    $nameRow = '<a ' . $hrefAttr . ' class="fw-bold">' . $aRow['title'] . '</a>';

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
    $row[] = !empty($companycc) ? substr($companycc, 0, 20) : '';

   // $row[] = ($aRow['email'] != '' ? '<a  class="f-bold" href="mailto:' . $aRow['email'] . '">' . $aRow['email'] . '</a>' : '');

   // $row[] = ($aRow['phonenumber'] != '' ? '<a href="tel:' . $aRow['phonenumber'] . '" class="text-1100 fw-bold">' . $aRow['phonenumber'] . '</a>' : '');

    $base_currency = get_base_currency();
    $row[] = ($aRow['opportunity_value'] != 0 ? app_format_money($aRow['opportunity_value'],$base_currency->symbol) : '');

    //$row[] = render_tags($aRow['tags']);
    // $row[] = get_state_name($aRow['state_id']);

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

    if ($aRow['status_name'] == null) {
        if ($aRow['lost'] == 1) {
            $outputStatus = '<span class="label label-danger inline-block">' . _l('opportunity_lost') . '</span>';
        } elseif ($aRow['junk'] == 1) {
            $outputStatus = '<span class="label label-warning inline-block">' . _l('opportunity_junk') . '</span>';
        }
    } else {

        $outputStatus = '<span class="badge badge-phoenix  opportunity-status-'.$aRow['status'].'  badge-phoenix-'.$aRow['color'].'  label label-' . (empty($aRow['color']) ? 'default': '') . '" style="">' . $aRow['status_name'];
        if (!$locked) {
            $outputStatus .= '<div class="dropdown inline-block mleft5 table-export-exclude">';
            $outputStatus .= '<a href="#" style="vertical-align:middle;" class="dropdown-toggle text-dark" id="tableOpportunitiesStatus-' . $aRow['id'] . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">';
            $outputStatus .= '<span class="fas fas fa-caret-down fs--2" style="color:gray"></span> ';

            $outputStatus .= '</a>';

            $outputStatus .= '<ul class="dropdown-menu dropdown-menu-right" aria-labelledby="tableOpportunitiesStatus-' . $aRow['id']   . '">';
            foreach ($statuses as $opportunityChangeStatus) {
                if ($aRow['status'] != $opportunityChangeStatus['id']) {
                    $outputStatus .= '<li >
                  <a href="#" onclick="opportunity_mark_as(' . $opportunityChangeStatus['id'] . ',' . $aRow['id'] . '); return false;">
                     ' . $opportunityChangeStatus['name'] . '
                  </a>
               </li>';
                }
            }
            $outputStatus .= '</ul>';
            $outputStatus .= '</div>';
        }
        $outputStatus .= '</span>';
    }

    $row[] = $outputStatus;

    $row[] = $aRow['source_name'];

    $row[] = ($aRow['lastcontact'] == '0000-00-00 00:00:00' || !is_date($aRow['lastcontact']) ? '' : '<span data-toggle="tooltip" data-title="' . _dt($aRow['lastcontact']) . '" class=" fw-semi-boldis-date">' . _df($aRow['lastcontact']) . '</span>');

    $row[] = '<span data-toggle="tooltip" data-title="' . _dt($aRow['dateadded']) . '" class="fw-semi-bold is-date">' . _df($aRow['dateadded']) . '</span>';

    $locked = false;

    if ($aRow['is_converted'] > 0) {
        $locked = ((!is_admin() && $lockAfterConvert == 1) ? true : false);
    }

    $rowOption = '<div class="btn-group">
        <a href="#" class="dropdown-toggle fs-1 text-black me-1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-ellipsis-h"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-right">
       ';

    if (!$locked) {
        $rowOption .= '<li><a href="' . admin_url('opportunities/index/' . $aRow['id'] . '?edit=true') . '" onclick="init_opportunity(' . $aRow['id'] . ', true);return false;">' . _l('edit') . '</a></li>';
    }

    if ($aRow['addedfrom'] == get_staff_user_id() || $has_permission_delete) {
        $rowOption .= '<li><a href="' . admin_url('opportunities/delete/' . $aRow['id']) . '" class="_delete text-danger">' . _l('delete') . '</a></li>';
    }
    $rowOption .= '</div>';

    $row[] = $rowOption;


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

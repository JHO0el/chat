<?php

defined('BASEPATH') or exit('No direct script access allowed');

hooks()->add_action('app_admin_head', 'opportunities_app_admin_head_data');

function opportunities_app_admin_head_data()
{
    ?>
    <script>
        var opportunityUniqueValidationFields = <?php echo json_decode(json_encode(get_option('opportunity_unique_validation'))); ?>;
        var opportunityAttachmentsDropzone;
    </script>
    <?php
}

/**
 * Check if the user is opportunity creator
 * @since  Version 1.0.4
 * @param  mixed  $opportunityid opportunityid
 * @param  mixed  $staff_id staff id (Optional)
 * @return boolean
 */

function is_opportunity_creator($opportunity_id, $staff_id = '')
{
    if (!is_numeric($staff_id)) {
        $staff_id = get_staff_user_id();
    }

    return total_rows(db_prefix() . 'opportunities', [
        'addedfrom' => $staff_id,
        'id'        => $opportunity_id,
    ]) > 0;
}

/**
 * Opportunity consent URL
 * @param  mixed $id opportunity id
 * @return string
 */
function opportunity_consent_url($id)
{
    return site_url('consent/l/' . get_opportunity_hash($id));
}

/**
 * Opportunity public form URL
 * @param  mixed $id opportunity id
 * @return string
 */
function opportunities_public_url($id)
{
    return site_url('forms/l/' . get_opportunity_hash($id));
}

/**
 * Get and generate opportunity hash if don't exists.
 * @param  mixed $id  opportunity id
 * @return string
 */
function get_opportunity_hash($id)
{
    $CI   = &get_instance();
    $hash = '';

    $CI->db->select('hash');
    $CI->db->where('id', $id);
    $opportunity = $CI->db->get(db_prefix() . 'opportunities')->row();
    if ($opportunity) {
        $hash = $opportunity->hash;
        if (empty($hash)) {
            $hash = app_generate_hash() . '-' . app_generate_hash();
            $CI->db->where('id', $id);
            $CI->db->update(db_prefix() . 'opportunities', ['hash' => $hash]);
        }
    }

    return $hash;
}

/**
 * Get opportunities summary
 * @return array
 */
function get_opportunities_summary()
{
    $CI = &get_instance();
    if (!class_exists('opportunities_model')) {
        $CI->load->model('opportunities_model');
    }
    $statuses = $CI->opportunities_model->get_status();

    $totalStatuses         = count($statuses);
    $has_permission_view   = has_permission('opportunities', '', 'view');
    $sql                   = '';
    $whereNoViewPermission = '(addedfrom = ' . get_staff_user_id() . ' OR assigned=' . get_staff_user_id() . ' OR is_public = 1)';

    $statuses[] = [
        'lost'  => true,
        'name'  => _l('lost_opportunities'),
        'color' => '#fc2d42',
    ];

/*    $statuses[] = [
        'junk'  => true,
        'name'  => _l('junk_opportunities'),
        'color' => '',
    ];*/

    foreach ($statuses as $status) {
        $sql .= ' SELECT COUNT(*) as total';
        $sql .= ',SUM(opportunity_value) as value';
        $sql .= ' FROM ' . db_prefix() . 'opportunities';
        $sql .= ' JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'opportunities.assigned = ' . db_prefix() . 'staff.staffid';

        if (isset($status['lost'])) {
            $sql .= ' WHERE lost=1';
        } elseif (isset($status['junk'])) {
            $sql .= ' WHERE junk=1';
        } else {
            $sql .= ' WHERE status=' . $status['id'];
        }

        if(get_staff_company_id()){
            $sql .= ' AND ' . db_prefix() . 'staff.companyid = '. get_staff_company_id();
        }
        if (!$has_permission_view) {
            $sql .= ' AND ' . $whereNoViewPermission;
        }
        $sql .= ' UNION ALL ';
        $sql = trim($sql);
    }

    $result = [];

    // Remove the last UNION ALL
    $sql    = substr($sql, 0, -10);
    $result = $CI->db->query($sql)->result();

    if (!$has_permission_view) {
        $CI->db->where($whereNoViewPermission);
    }

    $CI->db->join(db_prefix() . 'staff', db_prefix() . 'opportunities.assigned = ' . db_prefix() . 'staff.staffid');

    if(get_staff_company_id()){
        $CI->db->where(db_prefix() . 'opportunities.companyid', get_staff_company_id());
    }

    $total_opportunities = $CI->db->count_all_results(db_prefix() . 'opportunities');

    foreach ($statuses as $key => $status) {
        if (isset($status['lost']) || isset($status['junk'])) {
            $statuses[$key]['percent'] = ($total_opportunities > 0 ? number_format(($result[$key]->total * 100) / $total_opportunities, 2) : 0);
        }

        $statuses[$key]['total'] = $result[$key]->total;
        $statuses[$key]['value'] = $result[$key]->value;
    }

    return $statuses;
}


function get_opportunities_summary_by_search($search = '', $assigned = '')
{
    $CI = &get_instance();
    if (!class_exists('opportunities_model')) {
        $CI->load->model('opportunities_model');
    }
    $statuses = $CI->opportunities_model->get_status();

    $totalStatuses         = count($statuses);
    $has_permission_view   = has_permission('opportunities', '', 'view');
    $sql                   = '';
    $whereNoViewPermission = '(addedfrom = ' . get_staff_user_id() . ' OR assigned=' . get_staff_user_id() . ' OR is_public = 1)';

    $statuses[] = [
        'lost'  => true,
        'name'  => _l('lost_opportunities'),
        'color' => '#fc2d42',
    ];

/*    $statuses[] = [
        'junk'  => true,
        'name'  => _l('junk_opportunities'),
        'color' => '',
    ];*/

    foreach ($statuses as $status) {
        $sql .= ' SELECT COUNT(*) as total';
        $sql .= ',SUM(opportunity_value) as value';
        $sql .= ' FROM ' . db_prefix() . 'opportunities';
        $sql .= ' JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'opportunities.assigned = ' . db_prefix() . 'staff.staffid';

        if (isset($status['lost'])) {
            $sql .= ' WHERE lost=1';
        } elseif (isset($status['junk'])) {
            $sql .= ' WHERE junk=1';
        } else {
            $sql .= ' WHERE status=' . $status['id'];
        }


        if (isset($assigned) && !empty($assigned)) {
            $sql .= ' AND ' . db_prefix() . 'opportunities.assigned = ' . $assigned;
        }

        if (isset($search) && !empty($search)) {
            $escaped_search = $search;
            $sql .= ' AND (' . db_prefix() . 'opportunities.name LIKE "%' . $escaped_search . '%" ';
            $sql .= ' OR ' . db_prefix() . 'opportunities.email LIKE "%' . $escaped_search . '%" ESCAPE \'!\'';
            $sql .= ' OR ' . db_prefix() . 'opportunities.phonenumber LIKE "%' . $escaped_search . '%" ESCAPE \'!\'';
            $sql .= ' OR ' . db_prefix() . 'opportunities.company LIKE "%' . $escaped_search . '%" ESCAPE \'!\' )';
        }

        if(get_staff_company_id()){
            $sql .= ' AND ' . db_prefix() . 'staff.companyid = '. get_staff_company_id();
        }


        if (!$has_permission_view) {
            $sql .= ' AND ' . $whereNoViewPermission;
        }
        $sql .= ' UNION ALL ';
        $sql = trim($sql);
    }

    $result = [];

    // Remove the last UNION ALL
    $sql    = substr($sql, 0, -10);


    $result = $CI->db->query($sql)->result();

    $CI->db->join(db_prefix() . 'staff', db_prefix() . 'opportunities.assigned = ' . db_prefix() . 'staff.staffid');

    if(assigned != ''){
        $CI->db->where(db_prefix() . 'opportunities.assigned', $assigned);
    }

    if(get_staff_company_id()){
        $CI->db->where(db_prefix() . 'opportunities.companyid', get_staff_company_id());
    }

    $total_opportunities = $CI->db->count_all_results(db_prefix() . 'opportunities');

    foreach ($statuses as $key => $status) {
        if (isset($status['lost']) || isset($status['junk'])) {
            $statuses[$key]['percent'] = ($total_opportunities > 0 ? number_format(($result[$key]->total * 100) / $total_opportunities, 2) : 0);
        }

        $statuses[$key]['total'] = $result[$key]->total;
        $statuses[$key]['value'] = $result[$key]->value;
    }

    return $statuses;
}

/**
 * Get opportunities summary
 * @return array
 */
function get_staff_opportunities_summary()
{
    $CI = &get_instance();
    if (!class_exists('opportunities_model')) {
        $CI->load->model('opportunities_model');
    }
    $statuses = $CI->opportunities_model->get_status();

    $totalStatuses         = count($statuses);
    $has_permission_view   = has_permission('opportunities', '', 'view');
    $sql                   = '';
    $whereNoViewPermission = '(addedfrom = ' . get_staff_user_id() . ' OR assigned=' . get_staff_user_id() . ' OR is_public = 1)';

    $statuses[] = [
        'lost'  => true,
        'name'  => _l('lost_opportunities'),
        'color' => '#fc2d42',
    ];

/*    $statuses[] = [
        'junk'  => true,
        'name'  => _l('junk_opportunities'),
        'color' => '',
    ];*/

    foreach ($statuses as $status) {
        $sql .= ' SELECT COUNT(*) as total';
        $sql .= ',SUM(opportunity_value) as value';
        $sql .= ' FROM ' . db_prefix() . 'opportunities';


        if (isset($status['lost'])) {
            $sql .= ' WHERE lost=1';
        } elseif (isset($status['junk'])) {
            $sql .= ' WHERE junk=1';
        } else {
            $sql .= ' WHERE status=' . $status['id'];
        }
        if (!$has_permission_view) {
            $sql .= ' AND ' . $whereNoViewPermission;
        }
        $sql .= ' AND  assigned = ' .  get_staff_user_id();
        $sql .= ' AND DATE(last_status_change) = CURDATE()';


        $sql .= ' UNION ALL ';
        $sql = trim($sql);
    }
    //get_staff_user_id
    $result = [];

    // Remove the last UNION ALL
    $sql    = substr($sql, 0, -10);
    $result = $CI->db->query($sql)->result();

    if (!$has_permission_view) {
        $CI->db->where($whereNoViewPermission);
    }

    if(get_staff_company_id()){
        $CI->db->where(db_prefix() . 'opportunities.companyid', get_staff_company_id());
    }

    $total_opportunities = $CI->db->count_all_results(db_prefix() . 'opportunities');

    foreach ($statuses as $key => $status) {
        if (isset($status['lost']) || isset($status['junk'])) {
            $statuses[$key]['percent'] = ($total_opportunities > 0 ? number_format(($result[$key]->total * 100) / $total_opportunities, 2) : 0);
        }

        $statuses[$key]['total'] = $result[$key]->total;
        $statuses[$key]['value'] = $result[$key]->value;
    }

    $newStatuses = array();

    foreach ($statuses as $status) {
        $statusName = $status['name'];

        if ( $statusName ==='Asistió a Sesión' || $statusName === 'Sesión Agendada' || $statusName === 'Asistió a Sesión' || $statusName === 'Descartado' || $statusName === 'Nuevo' || $statusName === 'Contactado' || $statusName === 'Volver a llamar') {
            $newStatuses[] = $status;
        }
    }

    return $newStatuses;

    // return [];
}



/**
 * Render opportunity status select field with ability to create inline statuses with + sign
 * @param  array  $statuses         current statuses
 * @param  string  $selected        selected status
 * @param  string  $lang_key        the label of the select
 * @param  string  $name            the name of the select
 * @param  array   $select_attrs    additional select attributes
 * @param  boolean $exclude_default whether to exclude default Client status
 * @return string
 */
function render_opportunities_status_select($statuses, $selected = '', $lang_key = '', $name = 'status', $select_attrs = [], $exclude_default = false)
{
    foreach ($statuses as $key => $status) {
        if ($status['isdefault'] == 1) {
            if ($exclude_default == false) {
                $statuses[$key]['option_attributes'] = ['data-subtext' => ''];
            } else {
                unset($statuses[$key]);
            }

            break;
        }
    }

    if (is_admin() || get_option('staff_members_create_inline_opportunity_status') == '1') {
        return render_select_with_input_group($name, $statuses, ['id', 'name'], $lang_key, $selected, '<a href="#" onclick="new_opportunity_status_inline();return false;" class="inline-field-new"><i class="fa fa-plus"></i></a>', $select_attrs, [], '', '', false);
    }

    return render_select($name, $statuses, ['id', 'name'], $lang_key, $selected, $select_attrs, [], '', '', false);
}

/**
 * Render opportunity status select field with ability to create inline statuses with + sign
 * @param  array  $statuses         current statuses
 * @param  string  $selected        selected status
 * @param  string  $lang_key        the label of the select
 * @param  string  $name            the name of the select
 * @param  array   $select_attrs    additional select attributes
 * @param  boolean $exclude_default whether to exclude default Client status
 * @return string
 */
function render_opportunities_activity_select($activities, $selected = '', $lang_key = '', $name = 'activity_id', $select_attrs = [], $exclude_default = false)
{
    foreach ($activities as $key => $activity) {
        if ($activity['isdefault'] == 1) {
            // if ($exclude_default == false) {
            //     $activities[$key]['option_attributes'] = ['data-subtext' => _l('opportunities_converted_to_client')];
            // } else {
            //     unset($activities[$key]);
            // }

            break;
        }
    }

    // if (is_admin() || get_option('staff_members_create_inline_opportunity_status') == '1') {
    //     return render_select_with_input_group($name, $activities, ['id', 'name'], $lang_key, $selected, '<a href="#" onclick="new_opportunity_status_inline();return false;" class="inline-field-new"><i class="fa fa-plus"></i></a>', $select_attrs);
    // }

    return render_select($name, $activities, ['id', 'name'], $lang_key, $selected, $select_attrs, [], '', '', false);
}


/**
 * Render opportunity source select field with ability to create inline source with + sign
 * @param  array   $sources         current sourcees
 * @param  string  $selected        selected source
 * @param  string  $lang_key        the label of the select
 * @param  string  $name            the name of the select
 * @param  array   $select_attrs    additional select attributes
 * @return string
 */
function render_opportunities_source_select($sources, $selected = '', $lang_key = '', $name = 'source', $select_attrs = [])
{
    if (is_admin() || get_option('staff_members_create_inline_opportunity_source') == '1') {
        echo render_select_with_input_group($name, $sources, ['id', 'name'], $lang_key, $selected, '<a href="#" onclick="new_opportunity_source_inline();return false;" class="inline-field-new"><i class="fa fa-plus"></i></a>', $select_attrs, [], '', '', false);
    } else {
        echo render_select($name, $sources, ['id', 'name'], $lang_key, $selected, $select_attrs, [], '', '', false);
    }
}

/**
 * Load opportunity language
 * Used in public GDPR form
 * @param  string $opportunity_id
 * @return string return loaded language
 */
function load_opportunity_language($opportunity_id)
{
    $CI = & get_instance();
    $CI->db->where('id', $opportunity_id);
    $opportunity = $CI->db->get(db_prefix() . 'opportunities')->row();

    // Opportunity not found or default language already loaded
    if (!$opportunity || empty($opportunity->default_language)) {
        return false;
    }

    $language = $opportunity->default_language;

    if (!file_exists(APPPATH . 'language/' . $language)) {
        return false;
    }

    $CI->lang->is_loaded = [];
    $CI->lang->language  = [];

    $CI->lang->load($language . '_lang', $language);
    if (file_exists(APPPATH . 'language/' . $language . '/custom_lang.php')) {
        $CI->lang->load('custom_lang', $language);
    }

    return true;
}

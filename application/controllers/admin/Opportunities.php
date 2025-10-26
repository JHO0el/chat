<?php

use app\services\imap\Imap;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class Opportunities extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('opportunities_model');
        $this->load->model('clients_model');
    }

    /* List all opportunities */
    public function index($id = '')
    {
        add_calendar_assets();
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('Opportunities');
        }

        $data['switch_kanban'] = true;

        if ($this->session->userdata('opportunities_kanban_view') == 'true') {
            $data['switch_kanban'] = false;
            $data['bodyclass']     = 'kan-ban-body';
        }

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        if (is_gdpr() && get_option('gdpr_enable_consent_for_opportunities') == '1') {
            $this->load->model('gdpr_model');
            $data['consent_purposes'] = $this->gdpr_model->get_consent_purposes();
        }
        $data['summary']  = get_opportunities_summary();
        $data['sumary_staff_statuses']  =  get_staff_opportunities_summary();
        $data['statuses'] = $this->opportunities_model->get_status();
        $data['sources']  = $this->opportunities_model->get_source();
        $data['title']    = _l('opportunities');
        $data['members']       = $this->staff_model->get('', ['is_not_staff' => 0, 'active' => 1]);
        // in case accesed the url opportunities/index/ directly with id - used in search
        $data['opportunityid'] = $id;
        $this->load->view('admin/opportunities/manage_opportunities', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('opportunities');
    }

    public function kanban()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $data['statuses']      = $this->opportunities_model->get_status();
        $data['base_currency'] = get_base_currency();
        $data['summary'] = get_opportunities_summary();
        echo $this->load->view('admin/opportunities/kan-ban', $data, true);
    }

    public function get_client($id = ''){

        $client  = $this->clients_model->get($id);

        echo json_encode($client
        );
    }


    /* Add or update opportunity */
    public function opportunity($id = '')
    {
        add_calendar_assets();
        if (!is_staff_member() || ($id != '' && !$this->opportunities_model->staff_can_access_opportunity($id))) {
            ajax_access_denied();
        }

        if ($this->input->post()) {
            if ($id == '') {
                $id      = $this->opportunities_model->add($this->input->post());
                $message = $id ? _l('added_successfully', _l('opportunity')) : '';

                echo json_encode([
                    'success'  => $id ? true : false,
                    'id'       => $id,
                    'message'  => $message,
                    'opportunityView' => $id ? $this->_get_opportunity_data($id) : [],
                ]);
            } else {
                $emailOriginal   = $this->db->select('email')->where('id', $id)->get(db_prefix() . 'opportunities')->row()->email;
                $proposalWarning = false;
                $message         = 'Guardado exitosamente';
                $success         = $this->opportunities_model->update($this->input->post(), $id);

                if ($success) {
                    $emailNow = $this->db->select('email')->where('id', $id)->get(db_prefix() . 'opportunities')->row()->email;

                    $proposalWarning = (total_rows(db_prefix() . 'proposals', [
                        'rel_type' => 'opportunity',
                        'rel_id'   => $id, ]) > 0 && ($emailOriginal != $emailNow) && $emailNow != '') ? true : false;

                    $message = _l('updated_successfully', _l('opportunity'));
                }
                echo json_encode([
                    'success'          => $success,
                    'message'          => $message,
                    'id'               => $id,
                    'proposal_warning' => $proposalWarning,
                    'opportunityView'  => $this->_get_opportunity_data($id),
                ]);
            }
            die;
        }

        echo json_encode([
            'opportunityView' => $this->_get_opportunity_data($id),
        ]);
    }

    private function _get_opportunity_data($id = '')
    {
        $reminder_data         = '';
        $data['opportunity_locked']   = false;
        $data['openEdit']      = $this->input->get('edit') ? true : false;
        $data['members']       = $this->staff_model->get('', ['is_not_staff' => 0, 'active' => 1]);
        $data['status_id']     = $this->input->get('status_id') ? $this->input->get('status_id') : get_option('opportunities_default_status');
        $data['activity_id']   = $this->input->get('activity_id') ? $this->input->get('activity_id') : get_option('opportunities_default_activity');
        $data['base_currency'] = get_base_currency();
        $data['activities'] = $this->opportunities_model->get_activity();
        $data['statuses'] = $this->opportunities_model->get_status();

        if (is_numeric($id)) {

            $opportunity = $this->opportunities_model->get($id, []);

            if (!$opportunity) {
                header('HTTP/1.0 404 Not Found');
                echo _l('opportunity_not_found');
                die;
            }

            $opportunityWhere = '(tblopportunities.assigned = ' . get_staff_user_id() . ' OR tblopportunities.addedfrom=' . get_staff_user_id() . ' OR tblopportunities.is_public=1)';

            $opportunity = $this->opportunities_model->get($id, $opportunityWhere);

            if (!$opportunity) {
                header('HTTP/1.0 403 Not Found');
                echo 'Acceso denegado a la oportunidad';
                die;
            }

            if (total_rows(db_prefix() . 'clients', ['opportunityid' => $id ]) > 0) {
                $data['opportunity_locked'] = ((!is_admin() && get_option('opportunity_lock_after_convert_to_customer') == 1) ? true : false);
            }


            $reminder_data = $this->load->view('admin/includes/modals/reminder', [
                    'id'             => $opportunity->id,
                    'name'           => 'opportunity',
                    'opportunity'           => $opportunity,
                    'members'        => $data['members'],
                    'activities'        => $data['activities'],
                    'reminder_title' => _l('opportunity_set_reminder_title'),
                ], true);

            $data['opportunity']          = $opportunity;
            $data['mail_activity'] = $this->opportunities_model->get_mail_activity($id);
            $data['notes']         = $this->misc_model->get_notes($id, 'opportunity');
            $data['activity_log']  = $this->opportunities_model->get_opportunity_activity_log($id);
            $data['stats'] = $this->opportunities_model->get_opportunity_activity_log_stats($id); //+

            if (is_gdpr() && get_option('gdpr_enable_consent_for_opportunities') == '1') {
                $this->load->model('gdpr_model');
                $data['purposes'] = $this->gdpr_model->get_consent_purposes($opportunity->id, 'opportunity');
                $data['consents'] = $this->gdpr_model->get_consents(['opportunity_id' => $opportunity->id]);
            }
        }



        $data['sources']  = $this->opportunities_model->get_source();

        $data = hooks()->apply_filters('opportunity_view_data', $data);

        return [
            'data'          => $this->load->view('admin/opportunities/opportunity', $data, true),
            'reminder_data' => $reminder_data,
        ];
    }

    public function general_activity_opportunities_stats($id = ''){
        if ($this->input->post()) {
            $opportunities  = $this->opportunities_model->general_activity_opportunities_stats( $this->input->post());
            echo json_encode($opportunities);
        }
    }

    public function general_opportunities_stats($id = ''){
        if ($this->input->post()) {
            $opportunities  = $this->opportunities_model->general_opportunities_stats( $this->input->post());
            echo json_encode($opportunities);
        }
    }

    public function opportunities_filter_chart($id = ''){
        if ($this->input->post()) {
            $opportunities  = $this->opportunities_model->get_opportunities_filter_chart($id, $this->input->post());
            echo json_encode($opportunities);
        }
    }

    public function opportunities_by_activity_filter_chart($id = ''){
        if ($this->input->post()) {
            $opportunities  = $this->opportunities_model->opportunities_by_activity_filter_chart($id, $this->input->post());
            echo json_encode($opportunities);
        }
    }

    public function opportunities_reminder_chart($id = ''){
        if ($this->input->post()) {
            $opportunities  = $this->opportunities_model->get_opportunities_reminder_filter_chart($id, $this->input->post());
            echo json_encode($opportunities);
        }
    }

    public function opportunities_activity_chart($id = ''){
        if ($this->input->post()) {
            $opportunities  = $this->opportunities_model->get_opportunities_activity_filter_chart($id, $this->input->post());
            echo json_encode($opportunities);
        }
    }

    public function opportunities_kanban_load_more()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        $status = $this->input->get('status');
        $page   = $this->input->get('page');

        $this->db->where('id', $status);

        if(get_staff_company_id()){
            $this->db->where(db_prefix(). 'opportunities_status.companyid', get_staff_company_id());
        }

        $status = $this->db->get(db_prefix() . 'opportunities_status')->row_array();

        $opportunities = $this->opportunities_model->do_kanban_query($status['id'], $this->input->get('search'), $this->input->get('assigned'), $page, [
            'sort_by' => $this->input->get('sort_by'),
            'sort'    => $this->input->get('sort'),
        ]);

        foreach ($opportunities as $opportunity) {
            $this->load->view('admin/opportunities/_kan_ban_card', [
                'opportunity'   => $opportunity,
                'status' => $status,
            ]);
        }
    }

    public function switch_kanban($set = 0)
    {
        if ($set == 1) {
            $set = 'true';
        } else {
            $set = 'false';
        }
        $this->session->set_userdata([
            'opportunities_kanban_view' => $set,
        ]);
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function export($id)
    {
        if (is_admin()) {
            $this->load->library('gdpr/gdpr_opportunity');
            $this->gdpr_opportunity->export($id);
        }
    }

    /* Delete opportunity from database */
    public function delete($id)
    {
        if (!$id) {
            redirect(admin_url('opportunities'));
        }

        if (!has_permission('opportunities', '', 'delete')) {
            access_denied('Delete Opportunity');
        }

        $response = $this->opportunities_model->delete($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', _l('opportunity_lowercase')));
        } elseif ($response === true) {
            set_alert('success', _l('deleted', _l('opportunity')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('opportunity_lowercase')));
        }

        $ref = $_SERVER['HTTP_REFERER'];

        // if user access opportunities/inded/ID to prevent redirecting on the same url because will throw 404
        if (!$ref || strpos($ref, 'index/' . $id) !== false) {
            redirect(admin_url('opportunities'));
        }

        redirect($ref);
    }

    public function mark_as_lost($id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($id)) {
            ajax_access_denied();
        }
        $message = '';
        $success = $this->opportunities_model->mark_as_lost($id);
        if ($success) {
            $message = _l('opportunity_marked_as_lost');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message,
            'opportunityView' => $this->_get_opportunity_data($id),
            'id'       => $id,
        ]);
    }

    public function unmark_as_lost($id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($id)) {
            ajax_access_denied();
        }
        $message = '';
        $success = $this->opportunities_model->unmark_as_lost($id);
        if ($success) {
            $message = _l('opportunity_unmarked_as_lost');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message,
            'opportunityView' => $this->_get_opportunity_data($id),
            'id'       => $id,
        ]);
    }

    public function mark_as_junk($id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($id)) {
            ajax_access_denied();
        }
        $message = '';
        $success = $this->opportunities_model->mark_as_junk($id);
        if ($success) {
            $message = _l('opportunity_marked_as_junk');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message,
            'opportunityView' => $this->_get_opportunity_data($id),
            'id'       => $id,
        ]);
    }

    public function unmark_as_junk($id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($id)) {
            ajax_access_denied();
        }
        $message = '';
        $success = $this->opportunities_model->unmark_as_junk($id);
        if ($success) {
            $message = _l('opportunity_unmarked_as_junk');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message,
            'opportunityView' => $this->_get_opportunity_data($id),
            'id'       => $id,
        ]);
    }

    public function add_activity()
    {
        $opportunityid = $this->input->post('opportunityid');
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($opportunityid)) {
            ajax_access_denied();
        }
        if ($this->input->post()) {

            $data = $this->input->post();

            $message  = $this->input->post('activity');
            $activityId = $this->input->post('activityId');

            $opportunity = $this->opportunities_model->get($opportunityid);

            $current_status = $this->opportunities_model->get_activity($opportunity->activity_id)->name;
            $new_status_name = $this->opportunities_model->get_activity($activityId)->name;

            if(!isset($opportunity->activity_id)){
                $current_status = '';
            }

            $success = $this->opportunities_model->update(['activity_id'=>$activityId,
                                                    'lastcontact' => date('Y-m-d H:i:s'),
                                                  'last_activity_change' => date('Y-m-d H:i:s')], $opportunityid);

            $aId = $this->opportunities_model->log_opportunity_activity($opportunityid, $message,false,serialize([
                get_staff_full_name(),
                $current_status,
                $new_status_name,
            ]));

            if ($aId) {
                $this->db->where('id', $aId);

                $this->db->update(db_prefix() . 'opportunity_activity_log', ['custom_activity' => 1]);
            }
            echo json_encode(['opportunityView' => $this->_get_opportunity_data($opportunityid), 'id' => $opportunityid]);
        }
    }

    public function get_convert_data($id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($id)) {
            ajax_access_denied();
        }
        if (is_gdpr() && get_option('gdpr_enable_consent_for_contacts') == '1') {
            $this->load->model('gdpr_model');
            $data['purposes'] = $this->gdpr_model->get_consent_purposes($id, 'opportunity');
        }
        $data['opportunity'] = $this->opportunities_model->get($id);
        $this->load->view('admin/opportunities/convert_to_customer', $data);
    }

    /**
     * Convert opportunity to client
     * @since  version 1.0.1
     * @return mixed
     */
    public function convert_to_customer()
    {
        if (!is_staff_member()) {
            access_denied('Opportunity Convert to Customer');
        }

        if ($this->input->post()) {
            $default_country  = get_option('customer_default_country');
            $data             = $this->input->post();
            $data['password'] = $this->input->post('password', false);

            $original_opportunity_email = $data['original_opportunity_email'];
            unset($data['original_opportunity_email']);

            if (isset($data['transfer_notes'])) {
                $notes = $this->misc_model->get_notes($data['opportunityid'], 'opportunity');
                unset($data['transfer_notes']);
            }

            if (isset($data['transfer_consent'])) {
                $this->load->model('gdpr_model');
                $consents = $this->gdpr_model->get_consents(['opportunity_id' => $data['opportunityid']]);
                unset($data['transfer_consent']);
            }

            if (isset($data['merge_db_fields'])) {
                $merge_db_fields = $data['merge_db_fields'];
                unset($data['merge_db_fields']);
            }

            if (isset($data['merge_db_contact_fields'])) {
                $merge_db_contact_fields = $data['merge_db_contact_fields'];
                unset($data['merge_db_contact_fields']);
            }

            if (isset($data['include_opportunities_custom_fields'])) {
                $include_opportunities_custom_fields = $data['include_opportunities_custom_fields'];
                unset($data['include_opportunities_custom_fields']);
            }

            if ($data['country'] == '' && $default_country != '') {
                $data['country'] = $default_country;
            }

            $data['billing_street']  = $data['address'];
            $data['billing_city']    = $data['city'];
            $data['billing_state']   = $data['state'];
            $data['billing_zip']     = $data['zip'];
            $data['billing_country'] = $data['country'];

            $data['is_primary'] = 1;
            $id                 = $this->clients_model->add($data, true);
            if ($id) {
                $primary_contact_id = get_primary_contact_user_id($id);

                if (isset($notes)) {
                    foreach ($notes as $note) {
                        $this->db->insert(db_prefix() . 'notes', [
                            'rel_id'         => $id,
                            'rel_type'       => 'customer',
                            'dateadded'      => $note['dateadded'],
                            'addedfrom'      => $note['addedfrom'],
                            'description'    => $note['description'],
                            'date_contacted' => $note['date_contacted'],
                            'companyid'      =>  get_staff_company_id(),
                            ]);
                    }
                }
                if (isset($consents)) {
                    foreach ($consents as $consent) {
                        unset($consent['id']);
                        unset($consent['purpose_name']);
                        $consent['opportunity_id']    = 0;
                        $consent['contact_id'] = $primary_contact_id;
                        $this->gdpr_model->add_consent($consent);
                    }
                }
                if (!has_permission('customers', '', 'view') && get_option('auto_assign_customer_admin_after_opportunity_convert') == 1) {
                    $this->db->insert(db_prefix() . 'customer_admins', [
                        'date_assigned' => date('Y-m-d H:i:s'),
                        'customer_id'   => $id,
                        'staff_id'      => get_staff_user_id(),
                    ]);
                }
                $this->opportunities_model->log_opportunity_activity($data['opportunityid'], 'not_opportunity_activity_converted', false, serialize([
                    get_staff_full_name(),
                ]));
                $default_status = $this->opportunities_model->get_status('', [
                    'isdefault' => 1,
                ]);
                $this->db->where('id', $data['opportunityid']);
                $this->db->update(db_prefix() . 'opportunities', [
                    'date_converted' => date('Y-m-d H:i:s'),
                    'status'         => $default_status[0]['id'],
                    'junk'           => 0,
                    'lost'           => 0,
                ]);
                // Check if opportunity email is different then client email
                $contact = $this->clients_model->get_contact(get_primary_contact_user_id($id));
                if ($contact->email != $original_opportunity_email) {
                    if ($original_opportunity_email != '') {
                        $this->opportunities_model->log_opportunity_activity($data['opportunityid'], 'not_opportunity_activity_converted_email', false, serialize([
                            $original_opportunity_email,
                            $contact->email,
                        ]));
                    }
                }
                if (isset($include_opportunities_custom_fields)) {
                    foreach ($include_opportunities_custom_fields as $fieldid => $value) {
                        // checked don't merge
                        if ($value == 5) {
                            continue;
                        }
                        // get the value of this opportunities custom fiel
                        $this->db->where('relid', $data['opportunityid']);
                        $this->db->where('fieldto', 'opportunities');
                        $this->db->where('fieldid', $fieldid);

                        if(get_staff_company_id()){
                            $this->db->where(db_prefix() . 'customfieldsvalues.companyid', get_staff_company_id());
                        }

                        $opportunity_custom_field_value = $this->db->get(db_prefix() . 'customfieldsvalues')->row()->value;
                        // Is custom field for contact ot customer
                        if ($value == 1 || $value == 4) {
                            if ($value == 4) {
                                $field_to = 'contacts';
                            } else {
                                $field_to = 'customers';
                            }
                            $this->db->where('id', $fieldid);
                            $field = $this->db->get(db_prefix() . 'customfields')->row();
                            // check if this field exists for custom fields
                            $this->db->where('fieldto', $field_to);
                            $this->db->where('name', $field->name);
                            $exists               = $this->db->get(db_prefix() . 'customfields')->row();
                            $copy_custom_field_id = null;
                            if ($exists) {
                                $copy_custom_field_id = $exists->id;
                            } else {
                                // there is no name with the same custom field for opportunities at the custom side create the custom field now
                                $this->db->insert(db_prefix() . 'customfields', [
                                    'fieldto'        => $field_to,
                                    'name'           => $field->name,
                                    'required'       => $field->required,
                                    'type'           => $field->type,
                                    'options'        => $field->options,
                                    'display_inline' => $field->display_inline,
                                    'field_order'    => $field->field_order,
                                    'slug'           => slug_it($field_to . '_' . $field->name, [
                                        'separator' => '_',
                                    ]),
                                    'active'        => $field->active,
                                    'only_admin'    => $field->only_admin,
                                    'show_on_table' => $field->show_on_table,
                                    'bs_column'     => $field->bs_column,
                                    'companyid'     => get_staff_company_id()
                                ]);
                                $new_customer_field_id = $this->db->insert_id();
                                if ($new_customer_field_id) {
                                    $copy_custom_field_id = $new_customer_field_id;
                                }
                            }
                            if ($copy_custom_field_id != null) {
                                $insert_to_custom_field_id = $id;
                                if ($value == 4) {
                                    $insert_to_custom_field_id = get_primary_contact_user_id($id);
                                }
                                $this->db->insert(db_prefix() . 'customfieldsvalues', [
                                    'relid'   => $insert_to_custom_field_id,
                                    'fieldid' => $copy_custom_field_id,
                                    'fieldto' => $field_to,
                                    'value'   => $opportunity_custom_field_value,
                                ]);
                            }
                        } elseif ($value == 2) {
                            if (isset($merge_db_fields)) {
                                $db_field = $merge_db_fields[$fieldid];
                                // in case user don't select anything from the db fields
                                if ($db_field == '') {
                                    continue;
                                }
                                if ($db_field == 'country' || $db_field == 'shipping_country' || $db_field == 'billing_country') {
                                    $this->db->where('iso2', $opportunity_custom_field_value);
                                    $this->db->or_where('short_name', $opportunity_custom_field_value);
                                    $this->db->or_like('long_name', $opportunity_custom_field_value);
                                    $country = $this->db->get(db_prefix() . 'countries')->row();
                                    if ($country) {
                                        $opportunity_custom_field_value = $country->country_id;
                                    } else {
                                        $opportunity_custom_field_value = 0;
                                    }
                                }
                                $this->db->where('userid', $id);
                                $this->db->update(db_prefix() . 'clients', [
                                    $db_field => $opportunity_custom_field_value,
                                ]);
                            }
                        } elseif ($value == 3) {
                            if (isset($merge_db_contact_fields)) {
                                $db_field = $merge_db_contact_fields[$fieldid];
                                if ($db_field == '') {
                                    continue;
                                }
                                $this->db->where('id', $primary_contact_id);
                                $this->db->update(db_prefix() . 'contacts', [
                                    $db_field => $opportunity_custom_field_value,
                                ]);
                            }
                        }
                    }
                }
                // set the opportunity to status client in case is not status client
                $this->db->where('isdefault', 1);
                $status_client_id = $this->db->get(db_prefix() . 'opportunities_status')->row()->id;
                $this->db->where('id', $data['opportunityid']);
                $this->db->update(db_prefix() . 'opportunities', [
                    'status' => $status_client_id,
                ]);

                set_alert('success', _l('opportunity_to_client_base_converted_success'));

                if (is_gdpr() && get_option('gdpr_after_opportunity_converted_delete') == '1') {
                    // When opportunity is deleted
                    // move all proposals to the actual customer record
                    $this->db->where('rel_id', $data['opportunityid']);
                    $this->db->where('rel_type', 'opportunity');
                    $this->db->update('proposals', [
                        'rel_id'   => $id,
                        'rel_type' => 'customer',
                    ]);

                    $this->opportunities_model->delete($data['opportunityid']);

                    $this->db->where('userid', $id);
                    $this->db->update(db_prefix() . 'clients', ['opportunityid' => null]);
                }

                log_activity('Created Opportunity Client Profile [OpportunityID: ' . $data['opportunityid'] . ', ClientID: ' . $id . ']');
                hooks()->do_action('opportunity_converted_to_customer', ['opportunity_id' => $data['opportunityid'], 'customer_id' => $id]);
                redirect(admin_url('clients/client/' . $id));
            }
        }
    }

    /* Used in kanban when dragging and mark as */
    public function update_opportunity_status()
    {
        if ($this->input->post() && $this->input->is_ajax_request()) {
            $this->opportunities_model->update_opportunity_status($this->input->post());
        }
    }

    public function update_status_order()
    {
        if ($post_data = $this->input->post()) {
            $this->opportunities_model->update_status_order($post_data);
        }
    }

    public function add_opportunity_attachment()
    {
        $id       = $this->input->post('id');
        $lastFile = $this->input->post('last_file');

        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($id)) {
            ajax_access_denied();
        }

        handle_opportunity_attachments($id);
        echo json_encode(['opportunityView' => $lastFile ? $this->_get_opportunity_data($id) : [], 'id' => $id]);
    }

    public function add_external_attachment()
    {
        if ($this->input->post()) {
            $this->opportunities_model->add_attachment_to_database(
                $this->input->post('opportunity_id'),
                $this->input->post('files'),
                $this->input->post('external')
            );
        }
    }

    public function delete_attachment($id, $opportunity_id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($opportunity_id)) {
            ajax_access_denied();
        }
        echo json_encode([
            'success' => $this->opportunities_model->delete_opportunity_attachment($id),
        ]);
    }

    public function delete_note($id, $opportunity_id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($opportunity_id)) {
            ajax_access_denied();
        }
        echo json_encode([
            'success' => $this->misc_model->delete_note($id),
        ]);
    }

    public function update_all_proposal_emails_linked_to_opportunity($id)
    {
        $success = false;
        $email   = '';
        if ($this->input->post('update')) {
            $this->load->model('proposals_model');

            $this->db->select('email');
            $this->db->where('id', $id);
            $email = $this->db->get(db_prefix() . 'opportunities')->row()->email;

            $proposals = $this->proposals_model->get('', [
                'rel_type' => 'opportunity',
                'rel_id'   => $id,
            ]);
            $affected_rows = 0;

            foreach ($proposals as $proposal) {
                $this->db->where('id', $proposal['id']);
                $this->db->update(db_prefix() . 'proposals', [
                    'email' => $email,
                ]);
                if ($this->db->affected_rows() > 0) {
                    $affected_rows++;
                }
            }

            if ($affected_rows > 0) {
                $success = true;
            }
        }

        echo json_encode([
            'success' => $success,
            'message' => _l('proposals_emails_updated', [
                _l('opportunity_lowercase'),
                $email,
            ]),
        ]);
    }

    public function save_form_data()
    {
        $data = $this->input->post();

        // form data should be always sent to the request and never should be empty
        // this code is added to prevent losing the old form in case any errors
        if (!isset($data['formData']) || isset($data['formData']) && !$data['formData']) {
            echo json_encode([
                'success' => false,
            ]);
            die;
        }

        // If user paste with styling eq from some editor word and the Codeigniter XSS feature remove and apply xss=remove, may break the json.
        $data['formData'] = preg_replace('/=\\\\/m', "=''", $data['formData']);

        $this->db->where('id', $data['id']);
        $this->db->update(db_prefix() . 'web_to_opportunity', [
            'form_data' => $data['formData'],
        ]);
        if ($this->db->affected_rows() > 0) {
            echo json_encode([
                'success' => true,
                'message' => _l('updated_successfully', _l('web_to_opportunity_form')),
            ]);
        } else {
            echo json_encode([
                'success' => false,
            ]);
        }
    }

    public function form($id = '')
    {
        if (!is_admin()) {
            access_denied('Web To Opportunity Access');
        }
        if ($this->input->post()) {
            if ($id == '') {
                $data = $this->input->post();
                $id   = $this->opportunities_model->add_form($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('web_to_opportunity_form')));
                    redirect(admin_url('opportunities/form/' . $id));
                }
            } else {
                $success = $this->opportunities_model->update_form($id, $this->input->post());
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('web_to_opportunity_form')));
                }
                redirect(admin_url('opportunities/form/' . $id));
            }
        }

        $data['formData'] = [];
        $custom_fields    = get_custom_fields('opportunities', 'type != "link"');

        $cfields       = format_external_form_custom_fields($custom_fields);
        $data['title'] = _l('web_to_opportunity');

        if ($id != '') {
            $data['form'] = $this->opportunities_model->get_form([
                'id' => $id,
            ]);
            $data['title']    = $data['form']->name . ' - ' . _l('web_to_opportunity_form');
            $data['formData'] = $data['form']->form_data;
        }

        $this->load->model('roles_model');
        $data['roles']    = $this->roles_model->get();
        $data['sources']  = $this->opportunities_model->get_source();
        $data['statuses'] = $this->opportunities_model->get_status();

        $data['members'] = $this->staff_model->get('', [
            'active'       => 1,
            'is_not_staff' => 0,
        ]);

        $data['languages'] = $this->app->get_available_languages();
        $data['cfields']   = $cfields;

        $db_fields = [];
        $fields    = [
            'name',
            'title',
            'email',
            'phonenumber',
            'opportunity_value',
            'company',
            'address',
            'city',
            'state',
            'country',
            'zip',
            'description',
            'website',
        ];

        $fields = hooks()->apply_filters('opportunity_form_available_database_fields', $fields);

        $className = 'form-control';

        foreach ($fields as $f) {
            $_field_object = new stdClass();
            $type          = 'text';
            $subtype       = '';
            if ($f == 'email') {
                $subtype = 'email';
            } elseif ($f == 'description' || $f == 'address') {
                $type = 'textarea';
            } elseif ($f == 'country') {
                $type = 'select';
            }

            if ($f == 'name') {
                $label = _l('opportunity_add_edit_name');
            } elseif ($f == 'email') {
                $label = _l('opportunity_add_edit_email');
            } elseif ($f == 'phonenumber') {
                $label = _l('opportunity_add_edit_phonenumber');
            } elseif ($f == 'opportunity_value') {
                $label = _l('opportunity_add_edit_opportunity_value');
                $type  = 'number';
            } else {
                $label = _l('opportunity_' . $f);
            }

            $field_array = [
                'subtype'   => $subtype,
                'type'      => $type,
                'label'     => $label,
                'className' => $className,
                'name'      => $f,
            ];

            if ($f == 'country') {
                $field_array['values'] = [];

                $field_array['values'][] = [
                    'label'    => '',
                    'value'    => '',
                    'selected' => false,
                ];

                $countries = get_all_countries();
                foreach ($countries as $country) {
                    $selected = false;
                    if (get_option('customer_default_country') == $country['country_id']) {
                        $selected = true;
                    }
                    array_push($field_array['values'], [
                        'label'    => $country['short_name'],
                        'value'    => (int) $country['country_id'],
                        'selected' => $selected,
                    ]);
                }
            }

            if ($f == 'name') {
                $field_array['required'] = true;
            }

            $_field_object->label    = $label;
            $_field_object->name     = $f;
            $_field_object->fields   = [];
            $_field_object->fields[] = $field_array;
            $db_fields[]             = $_field_object;
        }
        $data['bodyclass'] = 'web-to-opportunity-form';
        $data['db_fields'] = $db_fields;
        $this->load->view('admin/opportunities/formbuilder', $data);
    }

    public function forms($id = '')
    {
        if (!is_admin()) {
            access_denied('Web To Opportunity Access');
        }

        if ($this->input->is_ajax_request()) {
            $this->app->get_table_data('web_to_opportunity');
        }

        $data['title'] = _l('web_to_opportunity');
        $this->load->view('admin/opportunities/forms', $data);
    }

    public function delete_form($id)
    {
        if (!is_admin()) {
            access_denied('Web To Opportunity Access');
        }

        $success = $this->opportunities_model->delete_form($id);
        if ($success) {
            set_alert('success', _l('deleted', _l('web_to_opportunity_form')));
        }

        redirect(admin_url('opportunities/forms'));
    }

    // Sources
    /* Manage opportunities sources */
    public function sources()
    {
        if (!is_admin()) {
            access_denied('Opportunities Sources');
        }
        $data['sources'] = $this->opportunities_model->get_source();
        $data['title']   = 'Opportunities sources';
        $this->load->view('admin/opportunities/manage_sources', $data);
    }

    /* Add or update opportunities sources */
    public function source()
    {
        if (!is_admin() && get_option('staff_members_create_inline_opportunity_source') == '0') {
            access_denied('Opportunities Sources');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $inline = isset($data['inline']);
                if (isset($data['inline'])) {
                    unset($data['inline']);
                }

                $id = $this->opportunities_model->add_source($data);

                if (!$inline) {
                    if ($id) {
                        set_alert('success', _l('added_successfully', _l('opportunity_source')));
                    }
                } else {
                    echo json_encode(['success' => $id ? true : fales, 'id' => $id]);
                }
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->opportunities_model->update_source($data, $id);
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('opportunity_source')));
                }
            }
        }
    }

    /* Delete opportunities source */
    public function delete_source($id)
    {
        if (!is_admin()) {
            access_denied('Delete Opportunity Source');
        }
        if (!$id) {
            redirect(admin_url('opportunities/sources'));
        }
        $response = $this->opportunities_model->delete_source($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', _l('opportunity_source_lowercase')));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', _l('opportunity_source')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('opportunity_source_lowercase')));
        }
        redirect(admin_url('opportunities/sources'));
    }

    // Activities
    /* View opportunities activities */
    public function activities()
    {
        if (!is_admin()) {
            access_denied('Opportunities Activities');
        }
        $data['activities'] = $this->opportunities_model->get_activity();
        $data['title']    = 'Opportunities activities';
        $this->load->view('admin/opportunities/manage_activities', $data);
    }

    /* Add or update opportunities activity */
    public function activity()
    {
        if (!is_admin() && get_option('staff_members_create_inline_opportunity_activity') == '0') {
            access_denied('Opportunities Activities');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $inline = isset($data['inline']);
                if (isset($data['inline'])) {
                    unset($data['inline']);
                }
                $id = $this->opportunities_model->add_activity($data);
                if (!$inline) {
                    if ($id) {
                        set_alert('success', _l('added_successfully', _l('opportunity_activity')));
                    }
                } else {
                    echo json_encode(['success' => $id ? true : fales, 'id' => $id]);
                }
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->opportunities_model->update_activity($data, $id);
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('opportunity_activity')));
                }
            }
        }
    }

    /* Delete opportunities status from databae */
    public function delete_activity($id)
    {
        if (!is_admin()) {
            access_denied('Opportunities Activities');
        }
        if (!$id) {
            redirect(admin_url('opportunities/activities'));
        }
        $response = $this->opportunities_model->delete_activity($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', _l('opportunity_activity_lowercase')));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', _l('opportunity_activity')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('opportunity_activity_lowercase')));
        }
        redirect(admin_url('opportunities/activities'));
    }

    /* View lost opportunities*/
    public function losts()
    {
        // if (!is_admin()) {
        //     access_denied('Opportunities Statuses');
        // }
        // if ($this->input->is_ajax_request()) {
        if ($this->input->is_ajax_request()) {
            $this->app->get_table_data('lost_opportunities');
        }

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        $data['opportunities'] = $this->opportunities_model->get('', ['lost' => 1]);
        $data['title']    = 'Opportunities perdidos';
        $this->load->view('admin/opportunities/manage_losts', $data);
    }

    public function losts_table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('lost_opportunities');
    }


    // Statuses
    /* View opportunities statuses */
    public function statuses()
    {
        if (!is_admin()) {
            access_denied('Opportunities Statuses');
        }
        $data['statuses'] = $this->opportunities_model->get_status();
        $data['title']    = 'Opportunities statuses';
        $this->load->view('admin/opportunities/manage_statuses', $data);
    }

    /* Add or update opportunities status */
    public function status()
    {
        if (!is_admin() && get_option('staff_members_create_inline_opportunity_status') == '0') {
            access_denied('Opportunities Statuses');
        }
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!$this->input->post('id')) {
                $inline = isset($data['inline']);
                if (isset($data['inline'])) {
                    unset($data['inline']);
                }
                $id = $this->opportunities_model->add_status($data);
                if (!$inline) {
                    if ($id) {
                        set_alert('success', _l('added_successfully', _l('opportunity_status')));
                    }
                } else {
                    echo json_encode(['success' => $id ? true : fales, 'id' => $id]);
                }
            } else {
                $id = $data['id'];
                unset($data['id']);
                $success = $this->opportunities_model->update_status($data, $id);
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('opportunity_status')));
                }
            }
        }
    }

    /* Delete opportunities status from databae */
    public function delete_status($id)
    {
        if (!is_admin()) {
            access_denied('Opportunities Statuses');
        }
        if (!$id) {
            redirect(admin_url('opportunities/statuses'));
        }
        $response = $this->opportunities_model->delete_status($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', _l('opportunity_status_lowercase')));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', _l('opportunity_status')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('opportunity_status_lowercase')));
        }
        redirect(admin_url('opportunities/statuses'));
    }

    /* Add new opportunity note */
    public function add_note($rel_id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($rel_id)) {
            ajax_access_denied();
        }

        if ($this->input->post()) {
            $data = $this->input->post();

            if ($data['contacted_indicator'] == 'yes') {
                $contacted_date         = to_sql_date($data['custom_contact_date'], true);
                $data['date_contacted'] = $contacted_date;
            }

            unset($data['contacted_indicator']);
            unset($data['custom_contact_date']);

            // Causing issues with duplicate ID or if my prefixed file for opportunity.php is used
            $data['description'] = isset($data['opportunity_note_description']) ? $data['opportunity_note_description'] : $data['description'];

            if (isset($data['opportunity_note_description'])) {
                unset($data['opportunity_note_description']);
            }

            $note_id = $this->misc_model->add_note($data, 'opportunity', $rel_id);

            if ($note_id) {
                if (isset($contacted_date)) {
                    $this->db->where('id', $rel_id);
                    $this->db->update(db_prefix() . 'opportunities', [
                        'lastcontact' => $contacted_date,
                    ]);
                    if ($this->db->affected_rows() > 0) {
                        $this->opportunities_model->log_opportunity_activity($rel_id, 'not_opportunity_activity_contacted', false, serialize([
                            get_staff_full_name(get_staff_user_id()),
                            _dt($contacted_date),
                        ]));
                    }
                }
            }
        }
        echo json_encode(['opportunityView' => $this->_get_opportunity_data($rel_id), 'id' => $rel_id]);
    }

    public function restore_opportunity($id = ''){

        $mail = $this->opportunities_model->restore_opportunity($id);

        if($mail){
            set_alert('success', 'Opportunity restaurado exitosamente');
        }
        else{
            set_alert('success', 'Eror al restaurar el opportunity');
        }
        redirect(admin_url('opportunities/losts'));

    }

    public function email_integration_folders()
    {
       if (!is_admin()) {
            ajax_access_denied('Opportunities Test Email Integration');
        }

        app_check_imap_open_function();

        $imap = new Imap(
           $this->input->post('email'),
           $this->input->post('password', false),
           $this->input->post('imap_server'),
           $this->input->post('encryption')
        );

        try {
            echo json_encode($imap->getSelectableFolders());
        } catch (ConnectionErrorException $e) {
            echo json_encode([
                'alert_type' => 'warning',
                'message'    => $e->getMessage(),
            ]);
        }
    }

    public function test_email_integration()
    {
        if (!is_admin()) {
            access_denied('Opportunities Test Email Integration');
        }

        app_check_imap_open_function(admin_url('opportunities/email_integration'));

        $mail     = $this->opportunities_model->get_email_integration();
        $password = $mail->password;

        if (false == $this->encryption->decrypt($password)) {
            set_alert('danger', _l('failed_to_decrypt_password'));
            redirect(admin_url('opportunities/email_integration'));
        }

        $imap = new Imap(
           $mail->email,
           $this->encryption->decrypt($password),
           $mail->imap_server,
           $mail->encryption
        );

        try {
            $connection = $imap->testConnection();

            try {
                $connection->getMailbox($mail->folder);
                set_alert('success', _l('opportunity_email_connection_ok'));
            } catch (MailboxDoesNotExistException $e) {
                set_alert('danger', str_replace(["\n", 'Mailbox'], ['<br />', 'Folder'], addslashes($e->getMessage())));
            }
        } catch (ConnectionErrorException $e) {
            $error = str_replace("\n", '<br />', addslashes($e->getMessage()));
            set_alert('danger', _l('opportunity_email_connection_not_ok') . '<br /><br /><b>' . $error . '</b>');
        }

        redirect(admin_url('opportunities/email_integration'));
    }

    public function email_integration()
    {
        if (!is_admin()) {
            access_denied('Opportunities Email Intregration');
        }
        if ($this->input->post()) {
            $data             = $this->input->post();
            $data['password'] = $this->input->post('password', false);

            if (isset($data['fakeusernameremembered'])) {
                unset($data['fakeusernameremembered']);
            }
            if (isset($data['fakepasswordremembered'])) {
                unset($data['fakepasswordremembered']);
            }

            $success = $this->opportunities_model->update_email_integration($data);
            if ($success) {
                set_alert('success', _l('opportunities_email_integration_updated'));
            }
            redirect(admin_url('opportunities/email_integration'));
        }
        $data['roles']    = $this->roles_model->get();
        $data['sources']  = $this->opportunities_model->get_source();
        $data['statuses'] = $this->opportunities_model->get_status();

        $data['members'] = $this->staff_model->get('', [
            'active'       => 1,
            'is_not_staff' => 0,
        ]);

        $data['title']      = _l('opportunities_email_integration');
        $data['mail']       = $this->opportunities_model->get_email_integration();

        $data['bodyclass'] = 'opportunities-email-integration';
        $this->load->view('admin/opportunities/email_integration', $data);
    }

    public function change_status_color()
    {
        if ($this->input->post() && is_admin()) {
            $this->opportunities_model->change_status_color($this->input->post());
        }
    }

    public function import()
    {
        // if (!is_admin() && get_option('allow_non_admin_members_to_import_opportunities') != '1') {
        //     access_denied('Opportunities Import');
        // }

        $dbFields = $this->db->list_fields(db_prefix() . 'opportunities');
        array_push($dbFields, 'tags');

        $this->load->library('import/import_opportunities', [], 'import');
        $this->import->setDatabaseFields($dbFields)
        ->setCustomFields(get_custom_fields('opportunities'));

        if ($this->input->post('download_sample') === 'true') {
            $staff  = $this->staff_model->get('', ['is_not_staff' => 0, 'active' => 1,'role!=' => 0]);
            array_multisort(array_column($staff, 'staffid'), SORT_ASC, $staff);
            $this->import->downloadSample($staff);
        }

        if ($this->input->post()
            && isset($_FILES['file_csv']['name']) && $_FILES['file_csv']['name'] != '') {
            $this->import->setSimulation($this->input->post('simulate'))
                          ->setTemporaryFileLocation($_FILES['file_csv']['tmp_name'])
                          ->setFilename($_FILES['file_csv']['name'])
                          ->perform();

            $data['total_rows_post'] = $this->import->totalRows();

            if (!$this->import->isSimulation()) {
                set_alert('success', _l('import_total_imported', $this->import->totalImported()));
            }
        }

        $data['statuses'] = $this->opportunities_model->get_status();
        $data['sources']  = $this->opportunities_model->get_source();
        $data['members']  = $this->staff_model->get('', ['is_not_staff' => 0, 'active' => 1]);

        $data['title'] = _l('import');
        $this->load->view('admin/opportunities/import', $data);
    }

    public function validate_unique_field()
    {
        if ($this->input->post()) {

            // First we need to check if the field is the same
            $opportunity_id = $this->input->post('opportunity_id');
            $field   = $this->input->post('field');
            $value   = $this->input->post($field);

            if ($opportunity_id != '') {
                $this->db->select($field);
                $this->db->where('id', $opportunity_id);

                if(get_staff_company_id()){
                    $this->db->where(db_prefix() . 'opportunities.companyid', get_staff_company_id());
                }

                $row = $this->db->get(db_prefix() . 'opportunities')->row();
                if ($row->{$field} == $value) {
                    echo json_encode(true);
                    die();
                }
            }

            if(get_staff_company_id()){
                $this->db->where(db_prefix() . 'opportunities.companyid', get_staff_company_id());
            }

            echo total_rows(db_prefix() . 'opportunities', [ $field => $value ]) > 0 ? 'false' : 'true';
        }
    }

    public function bulk_action()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        hooks()->do_action('before_do_bulk_action_for_opportunities');
        $total_deleted = 0;
        if ($this->input->post()) {
            $ids                   = $this->input->post('ids');
            $status                = $this->input->post('status');
            $source                = $this->input->post('source');
            $assigned              = $this->input->post('assigned');
            $visibility            = $this->input->post('visibility');
            $tags                  = $this->input->post('tags');
            $last_contact          = $this->input->post('last_contact');
            $lost                  = $this->input->post('lost');
            $has_permission_delete = has_permission('opportunities', '', 'delete');
            if (is_array($ids)) {
                foreach ($ids as $id) {
                    if ($this->input->post('mass_delete')) {
                        if ($has_permission_delete) {
                            if ($this->opportunities_model->delete($id)) {
                                $total_deleted++;
                            }
                        }
                    } else {
                        if ($status || $source || $assigned || $last_contact || $visibility) {
                            $update = [];
                            if ($status) {
                                // We will use the same function to update the status
                                $this->opportunities_model->update_opportunity_status([
                                    'status' => $status,
                                    'opportunityid' => $id,
                                ]);
                            }
                            if ($source) {
                                $update['source'] = $source;
                            }
                            if ($assigned) {
                                $update['assigned'] = $assigned;
                            }
                            if ($last_contact) {
                                $last_contact          = to_sql_date($last_contact, true);
                                $update['lastcontact'] = $last_contact;
                            }

                            if ($visibility) {
                                if ($visibility == 'public') {
                                    $update['is_public'] = 1;
                                } else {
                                    $update['is_public'] = 0;
                                }
                            }

                            if (count($update) > 0) {
                                $this->db->where('id', $id);
                                $this->db->update(db_prefix() . 'opportunities', $update);
                            }
                        }
                        if ($tags) {
                            handle_tags_save($tags, $id, 'opportunity');
                        }
                        if ($lost == 'true') {
                            $this->opportunities_model->mark_as_lost($id);
                        }
                    }
                }
            }
        }

        if ($this->input->post('mass_delete')) {
            set_alert('success', _l('total_opportunities_deleted', $total_deleted));
        }
    }

    public function download_files($opportunity_id)
    {
        if (!is_staff_member() || !$this->opportunities_model->staff_can_access_opportunity($opportunity_id)) {
            ajax_access_denied();
        }

        $files = $this->opportunities_model->get_opportunity_attachments($opportunity_id);

        if (count($files) == 0) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = get_upload_path_by_type('opportunity') . $opportunity_id;

        $this->load->library('zip');

        foreach ($files as $file) {
            $this->zip->read_file($path . '/' . $file['file_name']);
        }

        $this->zip->download('files.zip');
        $this->zip->clear_data();
    }
}

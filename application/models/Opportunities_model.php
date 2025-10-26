<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Opportunities_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get opportunity
     * @param  string $id Optional - opportunityid
     * @return mixed
     */
    public function get($id = '', $where = [])
    {

        $this->db->select('*,' . db_prefix() . 'opportunities.title, '  . db_prefix() . 'opportunities.name, ' . db_prefix() . 'opportunities.id,' . db_prefix() . 'opportunities_status.name as status_name,' .db_prefix() . 'opportunities_activity.name as activity_name,' . db_prefix() . 'opportunities_sources.name as source_name,' . db_prefix() . 'contacts.firstname as contact_name');
        $this->db->join(db_prefix() . 'opportunities_status', db_prefix() . 'opportunities_status.id=' . db_prefix() . 'opportunities.status', 'left');
        $this->db->join(db_prefix() . 'opportunities_activity', db_prefix() . 'opportunities_activity.id=' . db_prefix() . 'opportunities.activity_id', 'left');
        $this->db->join(db_prefix() . 'opportunities_sources', db_prefix() . 'opportunities_sources.id=' . db_prefix() . 'opportunities.source', 'left');
        $this->db->join(db_prefix() . 'clients', db_prefix() . 'clients.userid=' . db_prefix() . 'opportunities.client_id', 'left');
        $this->db->join(db_prefix() . 'contacts', db_prefix() . 'contacts.userid=' . db_prefix() . 'clients.userid', 'left');


        $this->db->where($where);
        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'opportunities.id', $id);
            $opportunity = $this->db->get(db_prefix() . 'opportunities')->row();
            // return $this->db->last_query();

            if ($opportunity) {
                if ($opportunity->from_form_id != 0) {
                    $opportunity->form_data = $this->get_form([
                        'id' => $opportunity->from_form_id,
                    ]);
                }
                $opportunity->attachments = $this->get_opportunity_attachments($id);
                $opportunity->public_url  = opportunities_public_url($id);
            }

            return $opportunity;
        }
        if(get_staff_company_id()){
            $this->db->where(db_prefix() . 'opportunities.companyid', get_staff_company_id());
        }
        $dd= $this->db->get(db_prefix() . 'opportunities')->result_array();
        //echo $this->db->last_query();
        return $dd;
    }

    /**
     * Get opportunity by given email
     *
     * @since 2.8.0
     *
     * @param  string $email
     *
     * @return \strClass|null
     */
    public function get_opportunity_by_email($email)
    {
        $this->db->where('email', $email);
        $this->db->limit(1);

        return $this->db->get('opportunities')->row();
    }

    public function xxx($id = '', $data){
        hooks()->do_action('before_filter_opportunity', [
            'data' => $data,
            'id'   => $id,
        ]);

        $filter = $data['report_range'];
        $start_date = $data['report_from'];
        $end_date = $data['report_to'];

        $this->db->select(db_prefix() . 'opportunities_activity.name AS name, COUNT(' . db_prefix() . 'opportunities.id) AS opportunity_count');
        $this->db->where(db_prefix() . 'opportunities_activity.companyid', get_staff_company_id());


        switch ($filter) {
            case 'this_week':
                $this->db->where(db_prefix().'opportunities.dateadded >=', date('Y-m-d', strtotime('Monday this week')));
                $this->db->where(db_prefix().'opportunities.dateadded <', date('Y-m-d', strtotime('Monday next week')));
                break;
            case 'last_week':
                $this->db->where(db_prefix().'opportunities.dateadded >=', date('Y-m-d', strtotime('-1 week Monday')));
                $this->db->where(db_prefix().'opportunities.dateadded <', date('Y-m-d', strtotime('Monday')));
                break;
            case 'today':
                $this->db->where('DATE('.db_prefix().'opportunities.dateadded)', date('Y-m-d'));
                break;
            case 'this_month':
                $this->db->where('MONTH('.db_prefix().'opportunities.dateadded)', date('m'));
                $this->db->where('YEAR('.db_prefix().'opportunities.dateadded)', date('Y'));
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
                $this->db->where('MONTH('.db_prefix().'opportunities.dateadded)', $last_month);
                $this->db->where('YEAR('.db_prefix().'opportunities.dateadded)', $last_year);
                break;
            case 'this_year':
                $this->db->where('YEAR('.db_prefix().'opportunities.dateadded)', date('Y'));
                break;
            case 'last_year':
                $this->db->where('YEAR('.db_prefix().'opportunities.dateadded)', date('Y') - 1);
                break;
            case 'custom':
                $this->db->where('DATE('.db_prefix().'opportunities.dateadded) >=', date('Y-m-d', strtotime($start_date)));
                $this->db->where('DATE('.db_prefix().'opportunities.dateadded) <=', date('Y-m-d', strtotime($end_date)));
                break;
            default:
                break;
        }

        $this->db->from(db_prefix() . 'opportunities');
        $this->db->join(db_prefix() . 'opportunities_activity', db_prefix() . 'opportunities_activity.id = ' . db_prefix() . 'opportunities.activity_id', 'left');
        $this->db->group_by(db_prefix() . 'opportunities_activity.name');
        $activities = $this->db->get()->result_array();

        $result = array();
        foreach ($activities as $row) {
            $result[] = array(
                'name' => $row['name'],
                'opportunity_count' => (int) $row['opportunity_count']
            );
        }

        return $result;
    }

    public function general_activity_opportunities_stats($data) {
        hooks()->do_action('before_filter_opportunity', [
            'data' => $data,
        ]);

        $filter = $data['report_range'];
        $start_date = $data['report_from'];
        $end_date = $data['report_to'];
        $sorting = hooks()->apply_filters('opportunity_activity_log_default_sort', 'DESC');

        $this->db->from(db_prefix() . 'opportunity_activity_log');
        // Crear condiciones del filtro
        $this->db->group_start();
        switch ($filter) {
            case 'this_week':
                $this->db->where('date >=', date('Y-m-d', strtotime('Monday this week')));
                $this->db->where('date <', date('Y-m-d', strtotime('Monday next week')));
                break;
            case 'last_week':
                $this->db->where('date >=', date('Y-m-d', strtotime('-1 week Monday')));
                $this->db->where('date <', date('Y-m-d', strtotime('Monday')));
                break;
            case 'today':
                $this->db->where('DATE(date)', date('Y-m-d'));
                break;
            case 'this_month':
                $this->db->where('MONTH(date)', date('m'));
                $this->db->where('YEAR(date)', date('Y'));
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
                $this->db->where('MONTH(date)', $last_month);
                $this->db->where('YEAR(date)', $last_year);
                break;
            case 'this_year':
                $this->db->where('YEAR(date)', date('Y'));
                break;
            case 'last_year':
                $this->db->where('YEAR(date)', date('Y') - 1);
                break;
            case 'custom':
                $this->db->where('DATE(date) >=', date('Y-m-d', strtotime($start_date)));
                $this->db->where('DATE(date) <=', date('Y-m-d', strtotime($end_date)));
                break;
            default:
                break;
        }
        if(get_staff_company_id()){
            $this->db->where(db_prefix(). 'opportunity_activity_log.companyid', get_staff_company_id());
        }
        $this->db->group_end();

        $this->db->group_start();
        $this->db->group_start();
        $this->db->where('description!=', 'not_opportunity_activity_activity_updated');
        $this->db->group_end();

        $this->db->or_group_start();
        $this->db->where('custom_activity', 1);
        $this->db->where('additional_data !=', '');
        $this->db->group_end();
        $this->db->group_end();

        if (get_staff_company_id()) {
            $this->db->where(db_prefix() . 'opportunity_activity_log.companyid', get_staff_company_id());
        }

        $logs = $this->db->get()->result_array();

        $activityCounts = [];


        $this->db->select('name');
        $this->db->where(db_prefix() . 'opportunities_activity.companyid', get_staff_company_id());
        $this->db->from(db_prefix() . 'opportunities_activity');
        $activities = $this->db->get()->result_array();

        // Crear un array con los nombres de actividades existentes para facilitar la búsqueda
        $activityNames = array_column($activities, 'name');

        foreach ($logs as $log) {
            $additionalData = unserialize($log['additional_data']);
            $activityName = $additionalData[2];

            if (is_array($additionalData) && isset($additionalData[2])) {
                if (in_array($activityName, $activityNames)) {
                    if (!isset($activityCounts[$activityName])) {
                        $activityCounts[$activityName] = 0;
                    }
                    $activityCounts[$activityName]++;
                }
            }
        }
        $formattedActivityCounts = [];
        foreach ($activityCounts as $name => $count) {
            $formattedActivityCounts[] = [
                'name' => $name,
                'opportunity_count' => $count
            ];
        }

        return $formattedActivityCounts;
    }


    public function general_opportunities_stats($data) {
        hooks()->do_action('before_filter_opportunity', [
            'data' => $data,
        ]);

        $filter = $data['report_range'];
        $start_date = $data['report_from'];
        $end_date = $data['report_to'];

        $this->db->select('tblopportunities_status.name as status_name, COUNT(tblopportunities.id) as opportunity_count');
        $this->db->from(db_prefix() . 'opportunities');
        $this->db->join(db_prefix() . 'opportunities_status', db_prefix() . 'opportunities.status = ' . db_prefix() . 'opportunities_status.id', 'left');

        switch ($filter) {
            case 'this_week':
                $this->db->where('tblopportunities.dateadded >=', date('Y-m-d', strtotime('Monday this week')));
                $this->db->where('tblopportunities.dateadded <', date('Y-m-d', strtotime('Monday next week')));
                break;
            case 'last_week':
                $this->db->where('tblopportunities.dateadded >=', date('Y-m-d', strtotime('-1 week Monday')));
                $this->db->where('tblopportunities.dateadded <', date('Y-m-d', strtotime('Monday')));
                break;
            case 'today':
                $this->db->where('DATE(tblopportunities.dateadded)', date('Y-m-d'));
                break;
            case 'this_month':
                $this->db->where('MONTH(tblopportunities.dateadded)', date('m'));
                $this->db->where('YEAR(tblopportunities.dateadded)', date('Y'));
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
                $this->db->where('MONTH(tblopportunities.dateadded)', $last_month);
                $this->db->where('YEAR(tblopportunities.dateadded)', $last_year);
                break;
            case 'this_year':
                $this->db->where('YEAR(tblopportunities.dateadded)', date('Y'));
                break;
            case 'last_year':
                $this->db->where('YEAR(tblopportunities.dateadded)', date('Y') - 1);
                break;
            case 'custom':
                $this->db->where('DATE(tblopportunities.dateadded) >=', date('Y-m-d', strtotime($start_date)));
                $this->db->where('DATE(tblopportunities.dateadded) <=', date('Y-m-d', strtotime($end_date)));
                break;
            default:
                break;
        }

        if (get_staff_company_id()) {
            $this->db->where(db_prefix() . 'opportunities.companyid', get_staff_company_id());
        }
        if (get_staff_company_id()) {
            $this->db->where(db_prefix() . 'opportunities_status.companyid', get_staff_company_id());
        }

        $this->db->group_by(db_prefix() . 'opportunities.status');

        $results = $this->db->get()->result_array();

        $formattedActivityCounts = [];
        foreach ($results as $result) {
            $formattedActivityCounts[] = [
                'name' => $result['status_name'],
                'opportunity_count' => (int) $result['opportunity_count']
            ];
        }

        return $formattedActivityCounts;
    }
    public function get_opportunities_filter_chart($id = '', $data){

        hooks()->do_action('before_filter_opportunity', [
            'data' => $data,
            'id'   => $id,
        ]);

        $filter = $data['report_range'];
        $start_date = $data['report_from'];
        $end_date = $data['report_to'];

        $this->db->select(db_prefix() . 'staff.staffid, ' .
                            db_prefix() . 'staff.firstname, ' .
                            db_prefix() . 'staff.lastname, ' .
                            db_prefix() . 'opportunities.dateadded, ' .
                            'COUNT(' . db_prefix() . 'opportunities.id) AS opportunity_count');

        $this->db->from(db_prefix() . 'staff');
        $this->db->join(db_prefix() . 'opportunities', db_prefix() . 'staff.staffid = ' . db_prefix() . 'opportunities.assigned', 'left');
        $this->db->where(db_prefix() . 'staff.companyid', get_staff_company_id());
        $this->db->group_by(db_prefix() . 'staff.staffid, ' .
            db_prefix() . 'staff.firstname, ' .
            db_prefix() . 'staff.lastname');

        switch ($filter) {
            case 'this_week':
                $this->db->where('dateadded >=', date('Y-m-d', strtotime('Monday this week')));
                $this->db->where('dateadded <', date('Y-m-d', strtotime('Monday next week')));
                break;
            case 'last_week':
                $this->db->where('dateadded >=', date('Y-m-d', strtotime('-1 week Monday')));
                $this->db->where('dateadded <', date('Y-m-d', strtotime('Monday')));
                break;
            case 'today':
                $this->db->where('DATE(dateadded)', date('Y-m-d'));
                break;
            case 'this_month':
                $this->db->where('MONTH(dateadded)', date('m'));
                $this->db->where('YEAR(dateadded)', date('Y'));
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
                $this->db->where('MONTH(dateadded)', $last_month);
                $this->db->where('YEAR(dateadded)', $last_year);
                break;
            case 'this_year':
                $this->db->where('YEAR(dateadded)', date('Y'));
                break;
            case 'last_year':
                $this->db->where('YEAR(dateadded)', date('Y') - 1);
                break;
            case 'custom':
                $this->db->where('DATE(dateadded) >=', date('Y-m-d', strtotime($start_date)));
                $this->db->where('DATE(dateadded) <=', date('Y-m-d', strtotime($end_date)));
                break;
            default:
                break;
        }

        $result = $this->db->get()->result_array();
        return $result;

    }

    public function opportunities_by_activity_filter_chart($id = '', $data){
        hooks()->do_action('before_filter_opportunity', [
            'data' => $data,
            'id'   => $id,
        ]);

        $filter = $data['report_range'];
        $start_date = $data['report_from'];
        $end_date = $data['report_to'];

        $sorting = hooks()->apply_filters('opportunity_activity_log_default_sort', 'DESC');

        // $this->db->join(db_prefix() . 'opportunities_status', db_prefix() . 'opportunities_status.id=' . db_prefix() . 'opportunities.status', 'left');
        $this->db->from(db_prefix() . 'opportunity_activity_log');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'opportunity_activity_log.staffid=' . db_prefix() . 'staff.staffid', 'left');
        // $this->db->where('description', 'not_opportunity_activity_activity_updated');

        switch ($filter) {
            case 'this_week':
                $this->db->where('date >=', date('Y-m-d', strtotime('Monday this week')));
                $this->db->where('date <', date('Y-m-d', strtotime('Monday next week')));
                break;
            case 'last_week':
                $this->db->where('date >=', date('Y-m-d', strtotime('-1 week Monday')));
                $this->db->where('date <', date('Y-m-d', strtotime('Monday')));
                break;
            case 'today':
                $this->db->where('DATE(date)', date('Y-m-d'));
                break;
            case 'this_month':
                $this->db->where('MONTH(date)', date('m'));
                $this->db->where('YEAR(date)', date('Y'));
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
                $this->db->where('MONTH(date)', $last_month);
                $this->db->where('YEAR(date)', $last_year);
                break;
            case 'this_year':
                $this->db->where('YEAR(date)', date('Y'));
                break;
            case 'last_year':
                $this->db->where('YEAR(date)', date('Y') - 1);
                break;
            case 'custom':
                $this->db->where('DATE(date) >=', date('Y-m-d', strtotime($start_date)));
                $this->db->where('DATE(date) <=', date('Y-m-d', strtotime($end_date)));
                break;
            default:
                break;
        }

        if($id != ''){
            $this->db->where(db_prefix() . 'staff.staffid', $id);
        }

        $this->db->where('description!=', 'not_opportunity_activity_activity_updated');
        $this->db->where('custom_activity', 1);
        $this->db->where('additional_data !=', '');


        if(get_staff_company_id()){
            $this->db->where(db_prefix(). 'opportunity_activity_log.companyid', get_staff_company_id());
        }

        $logs = $this->db->get()->result_array();

        $last_query_staff = $this->db->last_query();


        $this->db->select('id, name');
        $this->db->where(db_prefix() . 'opportunities_activity.companyid', get_staff_company_id());
        $this->db->from(db_prefix() . 'opportunities_activity');
        $activities = $this->db->get()->result_array();

        $this->db->select('staffid,firstname, lastname');
        $this->db->from(db_prefix() . 'staff');
        if (!empty($id)) {
            $this->db->where('staffid', $id);
        }
        $this->db->where(db_prefix() . 'staff.companyid', get_staff_company_id());
        $staff = $this->db->get()->result_array();

        $stateCounts = [];

        $staffActivities = [];

        foreach ($staff as $staffMember) {
            $staffId = $staffMember['staffid'];
            $staffName = $staffMember['firstname'] . ' ' . $staffMember['lastname'];

            $staffActivities[$staffId] = [
                'name' => $staffName,
                'activities' => []
            ];

            foreach ($logs as $log) {
                if ($log['staffid'] == $staffId) {
                    $additionalData = unserialize($log['additional_data']);
                    $activityName = $additionalData[2];
                    if (is_array($additionalData) && isset($additionalData[2])) {
                        $activityIndex = array_search($activityName, array_column($staffActivities[$staffId]['activities'], 'name'));
                        if ($activityIndex !== false) {
                            $staffActivities[$staffId]['activities'][$activityIndex]['count']++;
                        } else {
                            $staffActivities[$staffId]['activities'][] = [
                                'name' => $activityName,
                                'count' => 1
                            ];
                        }
                    }
                }
            }
        }
        $filteredStaffActivities = $staffActivities;
        if(!isset($id) || $id === ''){
            $filteredStaffActivities = array_filter($staffActivities, function($staff) {
                foreach ($staff['activities'] as $activity) {
                    if ($activity['count'] > 0) {
                        return true;
                    }
                }
                return false;
            });
        }
        $filteredStaffActivities = array_values($filteredStaffActivities);

        return $filteredStaffActivities;
    }

    public function get_opportunities_reminder_filter_chart($id = '', $data){

        hooks()->do_action('before_filter_opportunity', [
            'data' => $data,
            'id'   => $id,
        ]);

        $filter = $data['report_range'];
        $start_date = $data['report_from'];
        $end_date = $data['report_to'];

        $this->db->select('tblstaff.staffid, tblstaff.firstname, tblstaff.lastname, COUNT(tblreminders.id) AS reminder_count');
        $this->db->from('tblreminders');
        $this->db->join('tblstaff', 'tblreminders.staff = tblstaff.staffid', 'left');
        $this->db->where('tblstaff.companyid', get_staff_company_id());
        $this->db->group_by('tblstaff.staffid, tblstaff.firstname, tblstaff.lastname');

        // $this->db->select(db_prefix() . 'staff.staffid, ' .
        //                     db_prefix() . 'staff.firstname, ' .
        //                     db_prefix() . 'staff.lastname, ' .
        //                     db_prefix() . 'opportunities.dateadded, ' .
        //                     'COUNT(' . db_prefix() . 'opportunities.id) AS opportunity_count');

        // $this->db->from(db_prefix() . 'staff');
        // $this->db->join(db_prefix() . 'opportunities', db_prefix() . 'staff.staffid = ' . db_prefix() . 'opportunities.assigned', 'left');
        // $this->db->where(db_prefix() . 'staff.companyid', get_staff_company_id());
        // $this->db->group_by(db_prefix() . 'staff.staffid, ' .
        //     db_prefix() . 'staff.firstname, ' .
        //     db_prefix() . 'staff.lastname');

        switch ($filter) {
            case 'this_week':
                $this->db->where('date >=', date('Y-m-d', strtotime('Monday this week')));
                $this->db->where('date <', date('Y-m-d', strtotime('Monday next week')));
                break;
            case 'last_week':
                $this->db->where('date >=', date('Y-m-d', strtotime('-1 week Monday')));
                $this->db->where('date <', date('Y-m-d', strtotime('Monday')));
                break;
            case 'today':
                $this->db->where('DATE(date)', date('Y-m-d'));
                break;
            case 'this_month':
                $this->db->where('MONTH(date)', date('m'));
                $this->db->where('YEAR(date)', date('Y'));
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
                $this->db->where('MONTH(date)', $last_month);
                $this->db->where('YEAR(date)', $last_year);
                break;
            case 'this_year':
                $this->db->where('YEAR(date)', date('Y'));
                break;
            case 'last_year':
                $this->db->where('YEAR(date)', date('Y') - 1);
                break;
            case 'custom':
                $this->db->where('DATE(date) >=', date('Y-m-d', strtotime($start_date)));
                $this->db->where('DATE(date) <=', date('Y-m-d', strtotime($end_date)));
                break;
            default:
                break;
        }

        $result = $this->db->get()->result_array();
        return $result;

    }

    public function restore_opportunity($id = ''){

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'opportunities', ['lost' => 0, 'junk' => 0]);

        if ($this->db->affected_rows() > 0) {
            log_activity('Opportunities Source Updated [SourceID: ' . $id . ', Name: ' . $data['name'] . ']');

            return true;
        }

        return false;

    }

    public function do_kanban_query($status, $search = '', $assigned = '', $page = 1, $sort = [], $count = false)
    {
        $limit                          = get_option('opportunities_kanban_limit');
        $default_opportunities_kanban_sort      = get_option('default_opportunities_kanban_sort');
        $default_opportunities_kanban_sort_type = get_option('default_opportunities_kanban_sort_type');
        $has_permission_view            = has_permission('opportunities', '', 'view');

        $this->db->select(db_prefix() . 'contacts.firstname, ' .db_prefix() . 'contacts.lastname, ' .db_prefix() . 'opportunities.title, ' . db_prefix() . 'opportunities.website, ' . db_prefix() . 'opportunities.opportunity_value, ' . db_prefix() . 'opportunities.address, ' . db_prefix() . 'opportunities.city, ' . db_prefix() . 'opportunities.state, ' . db_prefix() . 'opportunities.country, ' . db_prefix() . 'opportunities.zip, ' . db_prefix() . 'opportunities.name as opportunity_name,' . db_prefix() . 'opportunities_sources.name as source_name,' . db_prefix() . 'opportunities.id as id,' . db_prefix() . 'opportunities.assigned,' . db_prefix() . 'opportunities.email,' . db_prefix() . 'opportunities.phonenumber,' . db_prefix() . 'opportunities.company,' . db_prefix() . 'opportunities.dateadded,' . db_prefix() . 'opportunities.status,' . db_prefix() . 'opportunities.lastcontact,(SELECT COUNT(*) FROM ' . db_prefix() . 'clients WHERE opportunityid=' . db_prefix() . 'opportunities.id) as is_opportunity_client, (SELECT COUNT(id) FROM ' . db_prefix() . 'files WHERE rel_id=' . db_prefix() . 'opportunities.id AND rel_type="opportunity") as total_files, (SELECT COUNT(id) FROM ' . db_prefix() . 'notes WHERE rel_id=' . db_prefix() . 'opportunities.id AND rel_type="opportunity") as total_notes,(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'opportunities.id and rel_type="opportunity" ORDER by tag_order ASC) as tags');
        $this->db->from(db_prefix() . 'opportunities');
        $this->db->join(db_prefix() . 'opportunities_sources', db_prefix() . 'opportunities_sources.id=' . db_prefix() . 'opportunities.source');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'opportunities.assigned', 'left');

        $this->db->join(db_prefix() . 'clients', db_prefix() . 'clients.userid=' . db_prefix() . 'opportunities.client_id', 'left');
        $this->db->join(db_prefix() . 'contacts', db_prefix() . 'contacts.userid=' . db_prefix() . 'clients.userid', 'left');

        $this->db->where(db_prefix() . 'opportunities.status', $status);
        // $this->db->where('staff.companyid', get_staff_company_id());
        if(get_staff_company_id()){
            $this->db->where(db_prefix() . 'opportunities.companyid', get_staff_company_id());
        }
        // if (!$has_permission_view) {
        //     $this->db->where('(assigned = ' . get_staff_user_id() . ' OR addedfrom=' . get_staff_user_id() . ' OR is_public=1)');
        // }
        if ($assigned != '') {
            $this->db->where(db_prefix() . 'opportunities.assigned', $assigned);
            // $this->db->where('(assigned = ' . $assigned . ' OR addedfrom=' . $assigned. ' OR is_public=1)');
        }
        // if ($assigned != '') {
        //     $this->db->where('(assigned = ' . $assigned . ' OR addedfrom=' . $assigned. ' OR is_public=1)');
        // }
        if ($search != '') {
            if (!startsWith($search, '#')) {
                $this->db->where('(' . db_prefix() . 'opportunities.name LIKE "%' . $this->db->escape_like_str($search) . '%" ESCAPE \'!\' OR ' . db_prefix() . 'opportunities_sources.name LIKE "%' . $this->db->escape_like_str($search) . '%" ESCAPE \'!\' OR ' . db_prefix() . 'opportunities.email LIKE "%' . $this->db->escape_like_str($search) . '%" ESCAPE \'!\' OR ' . db_prefix() . 'opportunities.phonenumber LIKE "%' . $this->db->escape_like_str($search) . '%" ESCAPE \'!\' OR ' . db_prefix() . 'opportunities.company LIKE "%' . $this->db->escape_like_str($search) . '%" ESCAPE \'!\' OR CONCAT(' . db_prefix() . 'staff.firstname, \' \', ' . db_prefix() . 'staff.lastname) LIKE "%' . $this->db->escape_like_str($search) . '%" ESCAPE \'!\')');
            } else {
                $this->db->where(db_prefix() . 'opportunities.id IN
                (SELECT rel_id FROM ' . db_prefix() . 'taggables WHERE tag_id IN
                (SELECT id FROM ' . db_prefix() . 'tags WHERE name="' . $this->db->escape_str(strafter($search, '#')) . '")
                AND ' . db_prefix() . 'taggables.rel_type=\'opportunity\' GROUP BY rel_id HAVING COUNT(tag_id) = 1)
                ');
            }
        }

        if (isset($sort['sort_by']) && $sort['sort_by'] && isset($sort['sort']) && $sort['sort']) {
            $this->db->order_by($sort['sort_by'], $sort['sort']);
        } else {
            $this->db->order_by($default_opportunities_kanban_sort, $default_opportunities_kanban_sort_type);
        }

        if ($count == false) {
            if ($page > 1) {
                $page--;
                $position = ($page * $limit);
                $this->db->limit($limit, $position);
            } else {
                $this->db->limit($limit);
            }
        }

        if ($count == false) {
            return $this->db->get()->result_array();
        }

        return $this->db->count_all_results();
    }
    /**
     * Add new opportunity to database
     * @param mixed $data opportunity data
     * @return mixed false || opportunityid
     */
    public function add($data)
    {
        if (isset($data['custom_contact_date']) || isset($data['custom_contact_date'])) {
            if (isset($data['contacted_today'])) {
                $data['lastcontact'] = date('Y-m-d H:i:s');
                unset($data['contacted_today']);
            } else {
                $data['lastcontact'] = to_sql_date($data['custom_contact_date'], true);
            }
        }

        if (isset($data['is_public']) && ($data['is_public'] == 1 || $data['is_public'] === 'on')) {
            $data['is_public'] = 1;
        } else {
            $data['is_public'] = 0;
        }

        if (!isset($data['country']) || isset($data['country']) && $data['country'] == '') {
            $data['country'] = 0;
        }

        if(isset($data['clientid'])){
            // $data['client_id'] =  9;
            $data['client_id'] =  $data['clientid'];
            unset($data['clientid']);
        }

        if (isset($data['custom_contact_date'])) {
            unset($data['custom_contact_date']);
        }

        $data['description'] = nl2br($data['description']);
        $data['dateadded']   = date('Y-m-d H:i:s');
        $data['addedfrom']   = get_staff_user_id();
        $data['companyid']   = get_staff_company_id();
        $data['assigned']    = get_staff_user_id();

        $data = hooks()->apply_filters('before_opportunity_added', $data);

        $tags = '';
        if (isset($data['tags'])) {
            $tags = $data['tags'];
            unset($data['tags']);
        }

        if (isset($data['custom_fields'])) {
            $custom_fields = $data['custom_fields'];
            unset($data['custom_fields']);
        }

        $data['address'] = trim($data['address']);
        $data['address'] = nl2br($data['address']);

        $data['email'] = trim($data['email']);
        $this->db->insert(db_prefix() . 'opportunities', $data);

        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            log_activity('New Opportunity Added [ID: ' . $insert_id . ']');
            $this->log_opportunity_activity($insert_id, 'not_opportunity_activity_created');

            handle_tags_save($tags, $insert_id, 'opportunity');

            if (isset($custom_fields)) {
                handle_custom_fields_post($insert_id, $custom_fields);
            }

            //$this->opportunity_assigned_member_notification($insert_id, $data['assigned']);
            //hooks()->do_action('opportunity_created', $insert_id);

            return $insert_id;
        }

        return false;
    }

    public function opportunity_assigned_member_notification($opportunity_id, $assigned, $integration = false)
    {
        if ((!empty($assigned) && $assigned != 0)) {
            if ($integration == false) {
                if ($assigned == get_staff_user_id()) {
                    return false;
                }
            }

            $name = $this->db->select('name')->from(db_prefix() . 'opportunities')->where('id', $opportunity_id)->get()->row()->name;

            $notification_data = [
                'description'     => ($integration == false) ? 'not_assigned_opportunity_to_you' : 'not_opportunity_assigned_from_form',
                'touserid'        => $assigned,
                'link'            => '#opportunityid=' . $opportunity_id,
                'additional_data' => ($integration == false ? serialize([
                    $name,
                ]) : serialize([])),
            ];

            if ($integration != false) {
                $notification_data['fromcompany'] = 1;
            }

            if (add_notification($notification_data)) {
                pusher_trigger_notification([$assigned]);
            }

            $this->db->select('email');
            $this->db->where('staffid', $assigned);
            $email = $this->db->get(db_prefix() . 'staff')->row()->email;

            send_mail_template('opportunity_assigned', $opportunity_id, $email);

            $this->db->where('id', $opportunity_id);
            $this->db->update(db_prefix() . 'opportunities', [
                'dateassigned' => date('Y-m-d'),
            ]);

            $not_additional_data = [
                get_staff_full_name(),
                '<a href="' . admin_url('profile/' . $assigned) . '" target="_blank">' . get_staff_full_name($assigned) . '</a>',
            ];

            if ($integration == true) {
                unset($not_additional_data[0]);
                array_values(($not_additional_data));
            }

            $not_additional_data = serialize($not_additional_data);

            $not_desc = ($integration == false ? 'not_opportunity_activity_assigned_to' : 'not_opportunity_activity_assigned_from_form');
            $this->log_opportunity_activity($opportunity_id, $not_desc, $integration, $not_additional_data);
        }
    }

    /**
     * Update opportunity
     * @param  array $data opportunity data
     * @param  mixed $id   opportunityid
     * @return boolean
     */
    public function update($data, $id)
    {
        $current_opportunity_data = $this->get($id);

        if(isset($data['date'])){
            // $current_activity  = $this->get_activity($current_opportunity_data->activity_id);
            // if ($current_activity) {
            //     $current_activity_id = $current_activity->id;
            //     $current_activity    = $current_activity->name;
            // }

            // unset($data['rel_id']);
            // unset($data['rel_type']);
            // unset($data['date']);
            // unset($data['description']);

            // $this->db->where('id', $id);
            // $this->db->update(db_prefix() . 'opportunities', $data);
            // // if ($this->db->affected_rows() > 0) {
            // //     $affectedRows++;
            //     if (isset($data['activity_id'])) {
            //         // && $current_activity_id != $data['activity_id']
            //         $this->db->where('id', $id);
            //         $this->db->update(db_prefix() . 'opportunities', [
            //             'last_activity_change' => date('Y-m-d H:i:s'),
            //         ]);

            //         $new_activity_name = $this->get_activity($data['activity_id'])->name;
            //         // echo '<h1>'. $data['activity_id'].''.$current_activity.'</h1>';

            //         $this->log_opportunity_activity($id, 'not_opportunity_activity_activity_updatedcc', false, serialize([
            //             get_staff_full_name(),
            //             $current_activity,
            //             $new_activity_name,
            //         ]));

            //         hooks()->do_action('opportunity_status_changed', [
            //             'opportunity_id'    => $id,
            //             'old_status' => $current_activity_id,
            //             'new_status' => $data['activity_id'],
            //         ]);
            //     }
            //     log_activity('Opportunity Updated [ID: ' . $id . ']');
            //     return true;
            // // }
            // // if ($affectedRows > 0) {
            // //     return true;
            // // }

            // return false;
        }
        else{

            $current_status    = $this->get_status($current_opportunity_data->status);
            if ($current_status) {
                $current_status_id = $current_status->id;
                $current_status    = $current_status->name;
            } else {
                if ($current_opportunity_data->junk == 1) {
                    $current_status = _l('opportunity_junk');
                } elseif ($current_opportunity_data->lost == 1) {
                    $current_status = _l('opportunity_lost');
                } else {
                    $current_status = '';
                }
                $current_status_id = 0;
            }

            $affectedRows = 0;
            if (isset($data['custom_fields'])) {
                $custom_fields = $data['custom_fields'];
                if (handle_custom_fields_post($id, $custom_fields)) {
                    $affectedRows++;
                }
                unset($data['custom_fields']);
            }
            if (!defined('API')) {
                if (isset($data['is_public'])) {
                    $data['is_public'] = 1;
                } else {
                    $data['is_public'] = 0;
                }

                if (!isset($data['country']) || isset($data['country']) && $data['country'] == '') {
                    $data['country'] = 0;
                }

                if (isset($data['description'])) {
                    $data['description'] = nl2br($data['description']);
                }
            }

            if (isset($data['lastcontact']) && $data['lastcontact'] == '' || isset($data['lastcontact']) && $data['lastcontact'] == null) {
                $data['lastcontact'] = null;
            } elseif (isset($data['lastcontact'])) {
                $data['lastcontact'] = to_sql_date($data['lastcontact'], true);
            }

            if (isset($data['tags'])) {
                if (handle_tags_save($data['tags'], $id, 'opportunity')) {
                    $affectedRows++;
                }
                unset($data['tags']);
            }

            if (isset($data['remove_attachments'])) {
                foreach ($data['remove_attachments'] as $key => $val) {
                    $attachment = $this->get_opportunity_attachments($id, $key);
                    if ($attachment) {
                        $this->delete_opportunity_attachment($attachment->id);
                    }
                }
                unset($data['remove_attachments']);
            }

            $data['address'] = trim($data['address']);
            $data['address'] = nl2br($data['address']);

            $data['email'] = trim($data['email']);
            
            if(isset($data['clientid'])){
                $data['client_id'] =  $data['clientid'];
                unset($data['clientid']);
            }


            $this->db->where('id', $id);
            $this->db->update(db_prefix() . 'opportunities', $data);
            if ($this->db->affected_rows() > 0) {
                $affectedRows++;
                // if (isset($data['activity_id']) ) {
                //     //&& $current_activity_id != $data['activity_id']
                //     $this->db->where('id', $id);
                //     $this->db->update(db_prefix() . 'opportunities', [
                //         'last_activity_change' => date('Y-m-d H:i:s'),
                //     ]);
                //     $new_activity_name = $this->get_activity()($data['activity_id'])->name;
                //     $this->log_opportunity_activity($id, 'not_opportunity_activity_updated', false, serialize([
                //         get_staff_full_name(),
                //         $current_activity,
                //         $new_activity_name,
                //     ]));

                //     hooks()->do_action('opportunity_status_changed', [
                //         'opportunity_id'    => $id,
                //         'old_status' => $current_activity_id,
                //         'new_status' => $data['activity_id'],
                //     ]);
                // }
                if (isset($data['status']) && $current_status_id != $data['status']) {
                    $this->db->where('id', $id);
                    $this->db->update(db_prefix() . 'opportunities', [
                        'last_status_change' => date('Y-m-d H:i:s'),
                    ]);
                    $new_status_name = $this->get_status($data['status'])->name;
                    $this->log_opportunity_activity($id, 'not_opportunity_activity_status_updated', false, serialize([
                        get_staff_full_name(),
                        $current_status,
                        $new_status_name,
                    ]));

                    hooks()->do_action('opportunity_status_changed', [
                        'opportunity_id'    => $id,
                        'old_status' => $current_status_id,
                        'new_status' => $data['status'],
                    ]);
                }

                if (($current_opportunity_data->junk == 1 || $current_opportunity_data->lost == 1) && $data['status'] != 0) {
                    $this->db->where('id', $id);
                    $this->db->update(db_prefix() . 'opportunities', [
                        'junk' => 0,
                        'lost' => 0,
                    ]);
                }

                if (isset($data['assigned'])) {
                    if ($current_opportunity_data->assigned != $data['assigned'] && (!empty($data['assigned']) && $data['assigned'] != 0)) {
                        $this->opportunity_assigned_member_notification($id, $data['assigned']);
                    }
                }
                log_activity('Opportunity Updated [ID: ' . $id . ']');

                return true;
            }
            if ($affectedRows > 0) {
                return true;
            }

            return false;
        }
    }

    /**
     * Delete opportunity from database and all connections
     * @param  mixed $id opportunityid
     * @return boolean
     */
    public function delete($id)
    {
        $affectedRows = 0;

        hooks()->do_action('before_opportunity_deleted', $id);

        $opportunity = $this->get($id);

        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'opportunities');
        if ($this->db->affected_rows() > 0) {
            log_activity('Opportunity Deleted [Deleted by: ' . get_staff_full_name() . ', ID: ' . $id . ']');

            $attachments = $this->get_opportunity_attachments($id);
            foreach ($attachments as $attachment) {
                $this->delete_opportunity_attachment($attachment['id']);
            }

            // Delete the custom field values
            $this->db->where('relid', $id);
            $this->db->where('fieldto', 'opportunities');
            $this->db->delete(db_prefix() . 'customfieldsvalues');

            $this->db->where('opportunityid', $id);
            $this->db->delete(db_prefix() . 'opportunity_activity_log');

            $this->db->where('opportunityid', $id);
            $this->db->delete(db_prefix() . 'opportunity_integration_emails');

            $this->db->where('rel_id', $id);
            $this->db->where('rel_type', 'opportunity');
            $this->db->delete(db_prefix() . 'notes');

            $this->db->where('rel_type', 'opportunity');
            $this->db->where('rel_id', $id);
            $this->db->delete(db_prefix() . 'reminders');

            $this->db->where('rel_type', 'opportunity');
            $this->db->where('rel_id', $id);
            $this->db->delete(db_prefix() . 'taggables');

            $this->load->model('proposals_model');
            $this->db->where('rel_id', $id);
            $this->db->where('rel_type', 'opportunity');
            $proposals = $this->db->get(db_prefix() . 'proposals')->result_array();

            foreach ($proposals as $proposal) {
                $this->proposals_model->delete($proposal['id']);
            }

            // Get related tasks
            $this->db->where('rel_type', 'opportunity');
            $this->db->where('rel_id', $id);
            $tasks = $this->db->get(db_prefix() . 'tasks')->result_array();
            foreach ($tasks as $task) {
                $this->tasks_model->delete_task($task['id']);
            }

            if (is_gdpr()) {
                $this->db->where('(description LIKE "%' . $opportunity->email . '%" OR description LIKE "%' . $opportunity->name . '%" OR description LIKE "%' . $opportunity->phonenumber . '%")');
                $this->db->delete(db_prefix() . 'activity_log');
            }

            $affectedRows++;
        }
        if ($affectedRows > 0) {
            return true;
        }

        return false;
    }

    /**
     * Mark opportunity as lost
     * @param  mixed $id opportunity id
     * @return boolean
     */
    public function mark_as_lost($id)
    {
        $this->db->select('status');
        $this->db->from(db_prefix() . 'opportunities');
        $this->db->where('id', $id);
        $last_opportunity_status = $this->db->get()->row()->status;

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'opportunities', [
            'lost'               => 1,
            'status'             => 0,
            'last_status_change' => date('Y-m-d H:i:s'),
            'last_opportunity_status'   => $last_opportunity_status,
        ]);

        if ($this->db->affected_rows() > 0) {
            $this->log_opportunity_activity($id, 'not_opportunity_activity_marked_lost');

            log_activity('Opportunity Marked as Lost [ID: ' . $id . ']');

            hooks()->do_action('opportunity_marked_as_lost', $id);

            return true;
        }

        return false;
    }

    /**
     * Unmark opportunity as lost
     * @param  mixed $id opportunityid
     * @return boolean
     */
    public function unmark_as_lost($id)
    {
        $this->db->select('last_opportunity_status');
        $this->db->from(db_prefix() . 'opportunities');
        $this->db->where('id', $id);
        $last_opportunity_status = $this->db->get()->row()->last_opportunity_status;

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'opportunities', [
            'lost'   => 0,
            'status' => $last_opportunity_status,
        ]);
        if ($this->db->affected_rows() > 0) {
            $this->log_opportunity_activity($id, 'not_opportunity_activity_unmarked_lost');

            log_activity('Opportunity Unmarked as Lost [ID: ' . $id . ']');

            return true;
        }

        return false;
    }

    /**
     * Mark opportunity as junk
     * @param  mixed $id opportunity id
     * @return boolean
     */
    public function mark_as_junk($id)
    {
        $this->db->select('status');
        $this->db->from(db_prefix() . 'opportunities');
        $this->db->where('id', $id);
        $last_opportunity_status = $this->db->get()->row()->status;

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'opportunities', [
            'junk'               => 1,
            'status'             => 0,
            'last_status_change' => date('Y-m-d H:i:s'),
            'last_opportunity_status'   => $last_opportunity_status,
        ]);

        if ($this->db->affected_rows() > 0) {
            $this->log_opportunity_activity($id, 'not_opportunity_activity_marked_junk');

            log_activity('Opportunity Marked as Junk [ID: ' . $id . ']');

            hooks()->do_action('opportunity_marked_as_junk', $id);

            return true;
        }

        return false;
    }

    /**
     * Unmark opportunity as junk
     * @param  mixed $id opportunityid
     * @return boolean
     */
    public function unmark_as_junk($id)
    {
        $this->db->select('last_opportunity_status');
        $this->db->from(db_prefix() . 'opportunities');
        $this->db->where('id', $id);
        $last_opportunity_status = $this->db->get()->row()->last_opportunity_status;

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'opportunities', [
            'junk'   => 0,
            'status' => $last_opportunity_status,
        ]);
        if ($this->db->affected_rows() > 0) {
            $this->log_opportunity_activity($id, 'not_opportunity_activity_unmarked_junk');
            log_activity('Opportunity Unmarked as Junk [ID: ' . $id . ']');

            return true;
        }

        return false;
    }

    /**
     * Get opportunity attachments
     * @since Version 1.0.4
     * @param  mixed $id opportunity id
     * @return array
     */
    public function get_opportunity_attachments($id = '', $attachment_id = '', $where = [])
    {
        $this->db->where($where);
        $idIsHash = !is_numeric($attachment_id) && strlen($attachment_id) == 32;
        if (is_numeric($attachment_id) || $idIsHash) {
            $this->db->where($idIsHash ? 'attachment_key' : 'id', $attachment_id);

            return $this->db->get(db_prefix() . 'files')->row();
        }
        $this->db->where('rel_id', $id);
        $this->db->where('rel_type', 'opportunity');
        $this->db->order_by('dateadded', 'DESC');

        return $this->db->get(db_prefix() . 'files')->result_array();
    }

    public function add_attachment_to_database($opportunity_id, $attachment, $external = false, $form_activity = false)
    {
        $this->misc_model->add_attachment_to_database($opportunity_id, 'opportunity', $attachment, $external);

        if ($form_activity == false) {
            $this->opportunities_model->log_opportunity_activity($opportunity_id, 'not_opportunity_activity_added_attachment');
        } else {
            $this->opportunities_model->log_opportunity_activity($opportunity_id, 'not_opportunity_activity_log_attachment', true, serialize([
                $form_activity,
            ]));
        }

        // No notification when attachment is imported from web to opportunity form
        if ($form_activity == false) {
            $opportunity         = $this->get($opportunity_id);
            $not_user_ids = [];
            if ($opportunity->addedfrom != get_staff_user_id()) {
                array_push($not_user_ids, $opportunity->addedfrom);
            }
            if ($opportunity->assigned != get_staff_user_id() && $opportunity->assigned != 0) {
                array_push($not_user_ids, $opportunity->assigned);
            }
            $notifiedUsers = [];
            foreach ($not_user_ids as $uid) {
                $notified = add_notification([
                    'description'     => 'not_opportunity_added_attachment',
                    'touserid'        => $uid,
                    'link'            => '#opportunityid=' . $opportunity_id,
                    'additional_data' => serialize([
                        $opportunity->name,
                    ]),
                ]);
                if ($notified) {
                    array_push($notifiedUsers, $uid);
                }
            }
            pusher_trigger_notification($notifiedUsers);
        }
    }

    /**
     * Delete opportunity attachment
     * @param  mixed $id attachment id
     * @return boolean
     */
    public function delete_opportunity_attachment($id)
    {
        $attachment = $this->get_opportunity_attachments('', $id);
        $deleted    = false;

        if ($attachment) {
            if (empty($attachment->external)) {
                unlink(get_upload_path_by_type('opportunity') . $attachment->rel_id . '/' . $attachment->file_name);
            }
            $this->db->where('id', $attachment->id);
            $this->db->delete(db_prefix() . 'files');
            if ($this->db->affected_rows() > 0) {
                $deleted = true;
                log_activity('Opportunity Attachment Deleted [ID: ' . $attachment->rel_id . ']');
            }

            if (is_dir(get_upload_path_by_type('opportunity') . $attachment->rel_id)) {
                // Check if no attachments left, so we can delete the folder also
                $other_attachments = list_files(get_upload_path_by_type('opportunity') . $attachment->rel_id);
                if (count($other_attachments) == 0) {
                    // okey only index.html so we can delete the folder also
                    delete_dir(get_upload_path_by_type('opportunity') . $attachment->rel_id);
                }
            }
        }

        return $deleted;
    }

    // Sources

    /**
     * Get opportunities sources
     * @param  mixed $id Optional - Source ID
     * @return mixed object if id passed else array
     */
    public function get_source($id = false)
    {


        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'opportunities_sources')->row();
        }

        if(get_staff_company_id()){
            $this->db->where(db_prefix() . 'opportunities_sources.companyid', get_staff_company_id());
        }

        $this->db->order_by('name', 'asc');

        return $this->db->get(db_prefix() . 'opportunities_sources')->result_array();
    }

    /**
     * Add new opportunity source
     * @param mixed $data source data
     */
    public function add_source($data)
    {
        $data['companyid'] = get_staff_company_id();
        $this->db->insert(db_prefix() . 'opportunities_sources', $data);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            log_activity('New Opportunities Source Added [SourceID: ' . $insert_id . ', Name: ' . $data['name'] . ']');
        }

        return $insert_id;
    }

    /**
     * Update opportunity source
     * @param  mixed $data source data
     * @param  mixed $id   source id
     * @return boolean
     */
    public function update_source($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'opportunities_sources', $data);
        if ($this->db->affected_rows() > 0) {
            log_activity('Opportunities Source Updated [SourceID: ' . $id . ', Name: ' . $data['name'] . ']');

            return true;
        }

        return false;
    }

    /**
     * Delete opportunity source from database
     * @param  mixed $id source id
     * @return mixed
     */
    public function delete_source($id)
    {
        $current = $this->get_source($id);
        // Check if is already using in table
        if (is_reference_in_table('source', db_prefix() . 'opportunities', $id) || is_reference_in_table('opportunity_source', db_prefix() . 'opportunities_email_integration', $id)) {
            return [
                'referenced' => true,
            ];
        }
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'opportunities_sources');
        if ($this->db->affected_rows() > 0) {
            if (get_option('opportunities_default_source') == $id) {
                update_option('opportunities_default_source', '');
            }
            log_activity('Opportunities Source Deleted [SourceID: ' . $id . ']');

            return true;
        }

        return false;
    }
    // Actvities

        /**
     * Get opportunity activities
     * @param  mixed $id activity id
     * @return mixed      object if id passed else array
     */
    public function get_activity($id = '', $where = [])
    {
        $this->db->where($where);
        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'opportunities_activity')->row();
        }

        $activities = $this->app_object_cache->get('opportunities-all-activities');

        if (!$activities) {
            if(get_staff_company_id()){
                $this->db->where(db_prefix() . 'opportunities_activity.companyid', get_staff_company_id());
            }
            $this->db->order_by('activityorder', 'asc');
            $activities = $this->db->get(db_prefix() . 'opportunities_activity')->result_array();
            $this->app_object_cache->add('opportunities-all-activities', $activities);
        }

        return $activities;
    }

     /**
     * Add new opportunity status
     * @param array $data opportunity status data
     */
    public function add_activity($data)
    {
        if (isset($data['color']) && $data['color'] == '') {
            $data['color'] = hooks()->apply_filters('default_opportunity_activity_color', '#757575');
        }

        if (!isset($data['activityorder'])) {
            $data['activityorder'] = total_rows(db_prefix() . 'opportunities_activity') + 1;
        }
        $data['companyid'] = get_staff_company_id();
        $this->db->insert(db_prefix() . 'opportunities_activity', $data);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            log_activity('New Opportunities Activity Type Added [StatusID: ' . $insert_id . ', Name: ' . $data['name'] . ']');

            return $insert_id;
        }

        return false;
    }

    public function update_activity($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'opportunities_activity', $data);
        if ($this->db->affected_rows() > 0) {
            log_activity('Opportunities Status Updated [StatusID: ' . $id . ', Name: ' . $data['name'] . ']');

            return true;
        }

        return false;
    }

    /**
     * Delete opportunity status from database
     * @param  mixed $id status id
     * @return boolean
     */
    public function delete_activity($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'opportunities_activity');
        if ($this->db->affected_rows() > 0) {
            if (get_option('opportunities_default_activity') == $id) {
                update_option('opportunities_default_activity', '');
            }
            log_activity('Opportunities Activity Deleted [ActivityID: ' . $id . ']');

            return true;
        }

        return false;
    }

    // Statuses

    /**
     * Get opportunity statuses
     * @param  mixed $id status id
     * @return mixed      object if id passed else array
     */
    public function get_status($id = '', $where = [])
    {

        if(get_staff_company_id()){
            $this->db->where(db_prefix() . 'opportunities_status.companyid', get_staff_company_id());
        }

        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'opportunities_status')->row();
        }

        // $statuses = $this->app_object_cache->get('opportunities-all-statuses');

        // if (!$statuses) {

        $this->db->where($where);

        $this->db->order_by('statusorder', 'asc');

        $statuses = $this->db->get(db_prefix() . 'opportunities_status')->result_array();
            // $this->app_object_cache->add('opportunities-all-statuses', $statuses);
        // }

        return $statuses;
    }

    /**
     * Add new opportunity status
     * @param array $data opportunity status data
     */
    public function add_status($data)
    {
        if (isset($data['color']) && $data['color'] == '') {
            $data['color'] = hooks()->apply_filters('default_opportunity_status_color', '#757575');
        }

        if (!isset($data['statusorder'])) {
            $data['statusorder'] = total_rows(db_prefix() . 'opportunities_status') + 1;
        }

        $data['companyid'] = get_staff_company_id();

        $this->db->insert(db_prefix() . 'opportunities_status', $data);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            log_activity('New Opportunities Status Added [StatusID: ' . $insert_id . ', Name: ' . $data['name'] . ']');

            return $insert_id;
        }

        return false;
    }

    public function update_status($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'opportunities_status', $data);
        if ($this->db->affected_rows() > 0) {
            log_activity('Opportunities Status Updated [StatusID: ' . $id . ', Name: ' . $data['name'] . ']');

            return true;
        }

        return false;
    }

    /**
     * Delete opportunity status from database
     * @param  mixed $id status id
     * @return boolean
     */
    public function delete_status($id)
    {
        $current = $this->get_status($id);
        // Check if is already using in table
        if (is_reference_in_table('status', db_prefix() . 'opportunities', $id) || is_reference_in_table('opportunity_status', db_prefix() . 'opportunities_email_integration', $id)) {
            return [
                'referenced' => true,
            ];
        }

        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'opportunities_status');
        if ($this->db->affected_rows() > 0) {
            if (get_option('opportunities_default_status') == $id) {
                update_option('opportunities_default_status', '');
            }
            log_activity('Opportunities Status Deleted [StatusID: ' . $id . ']');

            return true;
        }

        return false;
    }

    /**
     * Update canban opportunity status when drag and drop
     * @param  array $data opportunity data
     * @return boolean
     */
    public function update_opportunity_status($data)
    {
        $this->db->select('status');
        $this->db->where('id', $data['opportunityid']);
        $_old = $this->db->get(db_prefix() . 'opportunities')->row();

        $old_status = '';

        if ($_old) {
            $old_status = $this->get_status($_old->status);
            if ($old_status) {
                $old_status = $old_status->name;
            }
        }

        $affectedRows   = 0;
        $current_status = $this->get_status($data['status'])->name;

        $this->db->where('id', $data['opportunityid']);
        $this->db->update(db_prefix() . 'opportunities', [
            'status' => $data['status'],
        ]);

        $_log_message = '';

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
            if ($current_status != $old_status && $old_status != '') {
                $_log_message    = 'not_opportunity_activity_status_updated';
                $additional_data = serialize([
                    get_staff_full_name(),
                    $old_status,
                    $current_status,
                ]);

                hooks()->do_action('opportunity_status_changed', [
                    'opportunity_id'    => $data['opportunityid'],
                    'old_status' => $old_status,
                    'new_status' => $current_status,
                ]);
            }
            $this->db->where('id', $data['opportunityid']);
            $this->db->update(db_prefix() . 'opportunities', [
                'last_status_change' => date('Y-m-d H:i:s'),
            ]);
        }
        if (isset($data['order'])) {
            foreach ($data['order'] as $order_data) {
                $this->db->where('id', $order_data[0]);
                $this->db->update(db_prefix() . 'opportunities', [
                    'opportunityorder' => $order_data[1],
                ]);
            }
        }
        if ($affectedRows > 0) {
            if ($_log_message == '') {
                return true;
            }
            $this->log_opportunity_activity($data['opportunityid'], $_log_message, false, $additional_data);

            return true;
        }

        return false;
    }

    /* Ajax */

    /**
     * All opportunity activity by staff
     * @param  mixed $id opportunity id
     * @return array
     */
    public function get_opportunity_activity_log($id)
    {
        $sorting = hooks()->apply_filters('opportunity_activity_log_default_sort', 'DESC');

        $excluded_descriptions = array(
            'not_opportunity_activity_contacted',
            'not_opportunity_activity_assigned_to',
            'not_opportunity_activity_created',
            'not_opportunity_activity_activity_updated'
        );

        $sorting = hooks()->apply_filters('opportunity_activity_log_sort_exclude_description', $sorting, $excluded_descriptions);

        $this->db->where('opportunityid', $id);
        $this->db->where_not_in('description', $excluded_descriptions);
        $this->db->order_by('date', $sorting);

        if(get_staff_company_id()){
            $this->db->where(db_prefix(). 'opportunity_activity_log.companyid', get_staff_company_id());
        }

        return $this->db->get(db_prefix() . 'opportunity_activity_log')->result_array();
    }

    public function get_opportunity_activity_log_stats($id)
    {
        $sorting = hooks()->apply_filters('opportunity_activity_log_default_sort', 'DESC');



        $this->db->where('opportunityid', $id);

        $this->db->where('custom_activity', 1);
        $this->db->where('additional_data !=', '');

        // $this->db->where('description', 'not_opportunity_activity_activity_updated');
        // $this->db->where('custom_activity', 1);
        // $this->db->where('additional_data', '');
        $this->db->order_by('date', $sorting);

        if(get_staff_company_id()){
            $this->db->where(db_prefix(). 'opportunity_activity_log.companyid', get_staff_company_id());
        }

        $activityLogs = $this->db->get(db_prefix() . 'opportunity_activity_log')->result_array();

        $stateCounts = [];

        foreach ($activityLogs as $log) {
            if (!empty($log['additional_data'])) {
                $additionalData = unserialize($log['additional_data']);
                if (isset($additionalData[2]) && !empty($additionalData[2])) {
                    $name = $additionalData[2]; // Nombre de la actividad

                    if (!isset($stateCounts[$name])) {
                        $stateCounts[$name] = (object) [
                            'name' => $name,
                            'count' => 1
                        ];
                    } else {
                        $stateCounts[$name]->count++;
                    }
                }
            }
        }

        return $stateCounts;
    }

    public function staff_can_access_opportunity($id, $staff_id = '')
    {
        $staff_id = $staff_id == '' ? get_staff_user_id() : $staff_id;

        if (has_permission('opportunities', $staff_id, 'view')) {
            return true;
        }

        $CI = &get_instance();

        if (total_rows(db_prefix() . 'opportunities', 'id="' . $CI->db->escape_str($id) . '" AND (assigned=' . $CI->db->escape_str($staff_id) . ' OR is_public=1 OR addedfrom=' . $CI->db->escape_str($staff_id) . ')') > 0) {
            return true;
        }

        return false;
    }

    /**
     * Add opportunity activity from staff
     * @param  mixed  $id          opportunity id
     * @param  string  $description activity description
     */
    public function log_opportunity_activity($id, $description, $integration = false, $additional_data = '')
    {
        $log = [
            'date'            => date('Y-m-d H:i:s'),
            'description'     => $description,
            'opportunityid'          => $id,
            'staffid'         => get_staff_user_id(),
            'additional_data' => $additional_data,
            'full_name'       => get_staff_full_name(get_staff_user_id()),
            'companyid'       => get_staff_company_id()
        ];
        if ($integration == true) {
            $log['staffid']   = 0;
            $log['full_name'] = '[CRON]';
        }

        $this->db->insert(db_prefix() . 'opportunity_activity_log', $log);

        return $this->db->insert_id();
    }

    /**
     * Get email integration config
     * @return object
     */
    public function get_email_integration()
    {
        $this->db->where('id', 1);

        return $this->db->get(db_prefix() . 'opportunities_email_integration')->row();
    }

    /**
     * Get opportunity imported email activity
     * @param  mixed $id opportunityid
     * @return array
     */
    public function get_mail_activity($id)
    {
        $this->db->where('opportunityid', $id);
        $this->db->order_by('dateadded', 'asc');

        return $this->db->get(db_prefix() . 'opportunity_integration_emails')->result_array();
    }

    /**
     * Update email integration config
     * @param  mixed $data All $_POST data
     * @return boolean
     */
    public function update_email_integration($data)
    {
        $this->db->where('id', 1);
        $original_settings = $this->db->get(db_prefix() . 'opportunities_email_integration')->row();

        $data['create_task_if_customer']        = isset($data['create_task_if_customer']) ? 1 : 0;
        $data['active']                         = isset($data['active']) ? 1 : 0;
        $data['delete_after_import']            = isset($data['delete_after_import']) ? 1 : 0;
        $data['notify_opportunity_imported']           = isset($data['notify_opportunity_imported']) ? 1 : 0;
        $data['only_loop_on_unseen_emails']     = isset($data['only_loop_on_unseen_emails']) ? 1 : 0;
        $data['notify_opportunity_contact_more_times'] = isset($data['notify_opportunity_contact_more_times']) ? 1 : 0;
        $data['mark_public']                    = isset($data['mark_public']) ? 1 : 0;
        $data['responsible']                    = !isset($data['responsible']) ? 0 : $data['responsible'];

        if ($data['notify_opportunity_contact_more_times'] != 0 || $data['notify_opportunity_imported'] != 0) {
            if (isset($data['notify_type']) && $data['notify_type'] == 'specific_staff') {
                if (isset($data['notify_ids_staff'])) {
                    $data['notify_ids'] = serialize($data['notify_ids_staff']);
                    unset($data['notify_ids_staff']);
                } else {
                    $data['notify_ids'] = serialize([]);
                    unset($data['notify_ids_staff']);
                }
                if (isset($data['notify_ids_roles'])) {
                    unset($data['notify_ids_roles']);
                }
            } else {
                if (isset($data['notify_ids_roles'])) {
                    $data['notify_ids'] = serialize($data['notify_ids_roles']);
                    unset($data['notify_ids_roles']);
                } else {
                    $data['notify_ids'] = serialize([]);
                    unset($data['notify_ids_roles']);
                }
                if (isset($data['notify_ids_staff'])) {
                    unset($data['notify_ids_staff']);
                }
            }
        } else {
            $data['notify_ids']  = serialize([]);
            $data['notify_type'] = null;
            if (isset($data['notify_ids_staff'])) {
                unset($data['notify_ids_staff']);
            }
            if (isset($data['notify_ids_roles'])) {
                unset($data['notify_ids_roles']);
            }
        }

        // Check if not empty $data['password']
        // Get original
        // Decrypt original
        // Compare with $data['password']
        // If equal unset
        // If not encrypt and save
        if (!empty($data['password'])) {
            $or_decrypted = $this->encryption->decrypt($original_settings->password);
            if ($or_decrypted == $data['password']) {
                unset($data['password']);
            } else {
                $data['password'] = $this->encryption->encrypt($data['password']);
            }
        }

        $this->db->where('id', 1);
        $this->db->update(db_prefix() . 'opportunities_email_integration', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }

    public function change_status_color($data)
    {
        $this->db->where('id', $data['status_id']);
        $this->db->update(db_prefix() . 'opportunities_status', [
            'color' => $data['color'],
        ]);
    }

    public function update_status_order($data)
    {
        foreach ($data['order'] as $status) {
            $this->db->where('id', $status[0]);
            $this->db->update(db_prefix() . 'opportunities_status', [
                'statusorder' => $status[1],
            ]);
        }
    }

    public function get_form($where)
    {
        $this->db->where($where);

        return $this->db->get(db_prefix() . 'web_to_opportunity')->row();
    }

    public function add_form($data)
    {
        $data                       = $this->_do_opportunity_web_to_form_responsibles($data);
        $data['success_submit_msg'] = nl2br($data['success_submit_msg']);
        $data['form_key']           = app_generate_hash();

        $data['create_task_on_duplicate'] = (int) isset($data['create_task_on_duplicate']);
        $data['mark_public']              = (int) isset($data['mark_public']);

        if (isset($data['allow_duplicate'])) {
            $data['allow_duplicate']           = 1;
            $data['track_duplicate_field']     = '';
            $data['track_duplicate_field_and'] = '';
            $data['create_task_on_duplicate']  = 0;
        } else {
            $data['allow_duplicate'] = 0;
        }

        $data['dateadded'] = date('Y-m-d H:i:s');

        $this->db->insert(db_prefix() . 'web_to_opportunity', $data);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            log_activity('New Web to Opportunity Form Added [' . $data['name'] . ']');

            return $insert_id;
        }

        return false;
    }

    public function update_form($id, $data)
    {
        $data                       = $this->_do_opportunity_web_to_form_responsibles($data);
        $data['success_submit_msg'] = nl2br($data['success_submit_msg']);

        $data['create_task_on_duplicate'] = (int) isset($data['create_task_on_duplicate']);
        $data['mark_public']              = (int) isset($data['mark_public']);

        if (isset($data['allow_duplicate'])) {
            $data['allow_duplicate']           = 1;
            $data['track_duplicate_field']     = '';
            $data['track_duplicate_field_and'] = '';
            $data['create_task_on_duplicate']  = 0;
        } else {
            $data['allow_duplicate'] = 0;
        }

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'web_to_opportunity', $data);

        return ($this->db->affected_rows() > 0 ? true : false);
    }

    public function delete_form($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'web_to_opportunity');

        $this->db->where('from_form_id', $id);
        $this->db->update(db_prefix() . 'opportunities', [
            'from_form_id' => 0,
        ]);

        if ($this->db->affected_rows() > 0) {
            log_activity('Opportunity Form Deleted [' . $id . ']');

            return true;
        }

        return false;
    }

    private function _do_opportunity_web_to_form_responsibles($data)
    {
        if (isset($data['notify_opportunity_imported'])) {
            $data['notify_opportunity_imported'] = 1;
        } else {
            $data['notify_opportunity_imported'] = 0;
        }

        if ($data['responsible'] == '') {
            $data['responsible'] = 0;
        }
        if ($data['notify_opportunity_imported'] != 0) {
            if ($data['notify_type'] == 'specific_staff') {
                if (isset($data['notify_ids_staff'])) {
                    $data['notify_ids'] = serialize($data['notify_ids_staff']);
                    unset($data['notify_ids_staff']);
                } else {
                    $data['notify_ids'] = serialize([]);
                    unset($data['notify_ids_staff']);
                }
                if (isset($data['notify_ids_roles'])) {
                    unset($data['notify_ids_roles']);
                }
            } else {
                if (isset($data['notify_ids_roles'])) {
                    $data['notify_ids'] = serialize($data['notify_ids_roles']);
                    unset($data['notify_ids_roles']);
                } else {
                    $data['notify_ids'] = serialize([]);
                    unset($data['notify_ids_roles']);
                }
                if (isset($data['notify_ids_staff'])) {
                    unset($data['notify_ids_staff']);
                }
            }
        } else {
            $data['notify_ids']  = serialize([]);
            $data['notify_type'] = null;
            if (isset($data['notify_ids_staff'])) {
                unset($data['notify_ids_staff']);
            }
            if (isset($data['notify_ids_roles'])) {
                unset($data['notify_ids_roles']);
            }
        }

        return $data;
    }
}

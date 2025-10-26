<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Authentication extends App_Controller
{
    public function __construct()
    {
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        parent::__construct();

        if ($this->app->is_db_upgrade_required()) {
            redirect(admin_url());
        }

        load_admin_language();
        $this->load->model('Authentication_model');
        $this->load->library('form_validation');

        $this->form_validation->set_message('required', _l('form_validation_required'));
        $this->form_validation->set_message('valid_email', _l('form_validation_valid_email'));
        $this->form_validation->set_message('matches', _l('form_validation_matches'));

        hooks()->do_action('admin_auth_init');
    }

    public function index()
    {
        $this->admin();
    }

    public function admin()
    {
        if (is_staff_logged_in()) {
            redirect(admin_url());
        }

        $this->form_validation->set_rules('password', _l('admin_auth_login_password'), 'required');
        $this->form_validation->set_rules('email', _l('admin_auth_login_email'), 'trim|required|valid_email');
        if (show_recaptcha()) {
            $this->form_validation->set_rules('g-recaptcha-response', 'Captcha', 'callback_recaptcha');
        }
        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $email    = $this->input->post('email');
                $password = $this->input->post('password', false);
                $remember = $this->input->post('remember');

                $data = $this->Authentication_model->login($email, $password, $remember, true);

                if (is_array($data) && isset($data['memberinactive'])) {
                    set_alert('danger', _l('admin_auth_inactive_account'));
                    // redirect(admin_url('authentication'));
                    redirect(site_url());
                }
                elseif (is_array($data) && isset($data['is_not_verified'])) {
                    set_alert('danger', 'Correo electrónico no verificado. Por favor, revisa tu correo y sigue las instrucciones para verificar tu cuenta y acceder.');
                    // redirect(admin_url('authentication'));
                    redirect(site_url());

                } elseif (is_array($data) && isset($data['two_factor_auth'])) {
                    if ($data['user']->two_factor_auth_enabled == 1) {
                        $this->Authentication_model->set_two_factor_auth_code($data['user']->staffid);
                        $sent = send_mail_template('staff_two_factor_auth_key', $data['user']);

                        if (!$sent) {
                            set_alert('danger', _l('two_factor_auth_failed_to_send_code'));
                            // redirect(admin_url('authentication'));
                            redirect(site_url());
                        } else {
                            set_alert('success', _l('two_factor_auth_code_sent_successfully', $email));
                            redirect(admin_url('authentication/two_factor'));
                        }
                    } else {
                        set_alert('success', _l('enter_two_factor_auth_code_from_mobile'));
                        redirect(admin_url('authentication/two_factor/app'));
                    }
                } elseif ($data == false) {
                    set_alert('danger', _l('admin_auth_invalid_email_or_password'));
                    // redirect(admin_url('authentication'));
                    redirect(site_url());
                }

                $this->load->model('announcements_model');
                $this->announcements_model->set_announcements_as_read_except_last_one(get_staff_user_id(), true);

                // is logged in
                maybe_redirect_to_previous_url();

                hooks()->do_action('after_staff_login');
                if(!get_staff_company_id()){
                    redirect(admin_url() . 'company');
                }
                redirect(admin_url());
            }
        }

        $data['title'] = _l('admin_auth_login_heading');
        // $CI = &get_instance();

        // get_instance()->session->set_flashdata('', '$message');

        $this->load->view('authentication/login_admin', $data);
    }

     public function auth()
    {

        if (is_staff_logged_in()) {

            echo json_encode([
                'success' => true,
                'message' => '',
                'redirect' => admin_url()]);
                return;
        }

        if ($this->input->post()) {

            $formData  =$this->input->post();

            // $postData = file_get_contents('php://input');
            // $formData = json_decode($postData);




            $email = isset($formData['username']) ? $formData['username'] : '';
            $password = isset($formData['password']) ? $formData['password'] : '';
            $remember = isset($formData['remember']) ? $formData['remember'] : true;

            $data_temp = get_temporal_credentials();

            if(isset($data_temp )){
                $email = $data_temp['email_temp'];
                $password = $data_temp['password_temp'];
            }


            $data = $this->Authentication_model->login($email, $password, $remember, true);

            // if (($data['is_inactive'] == true)) {
            //     echo json_encode([
            //         'success' => false,
            //         'message' => 'El período de prueba ha finalizado! <a href="'.site_url('pricing').'">Ver Paquetes</a>',
            //         ]);
            //     return;
            // }

            if (is_array($data) && isset($data['memberinactive'])) {
                echo json_encode([
                    'success' => false,
                    'message' => _l('admin_auth_inactive_account'),
                   ]);
                return;

            }
            elseif (is_array($data) && isset($data['is_not_verified'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Correo electrónico no verificado. Por favor, revisa tu correo y sigue las instrucciones para verificar tu cuenta y acceder.',
                    ]);
                return;

            } elseif (is_array($data) && isset($data['two_factor_auth'])) {
                if ($data['user']->two_factor_auth_enabled == 1) {
                    $this->Authentication_model->set_two_factor_auth_code($data['user']->staffid);
                    $sent = send_mail_template('staff_two_factor_auth_key', $data['user']);

                    if (!$sent) {
                        set_alert('danger', _l('two_factor_auth_failed_to_send_code'));
                        // redirect(admin_url('authentication'));
                        redirect(site_url());
                    } else {
                        set_alert('success', _l('two_factor_auth_code_sent_successfully', $email));
                        redirect(admin_url('authentication/two_factor'));
                    }
                } else {
                    set_alert('success', _l('enter_two_factor_auth_code_from_mobile'));
                    redirect(admin_url('authentication/two_factor/app'));
                }
            } elseif ($data == false) {

                echo json_encode([
                    'success' => false,
                    'message' => _l('admin_auth_invalid_email_or_password'),
                    ]);
                    return;

            }

            $this->load->model('announcements_model');
            $this->announcements_model->set_announcements_as_read_except_last_one(get_staff_user_id(), true);

            if(!get_staff_company_id()){
                echo json_encode([
                    'success' => true,
                    'message' => '',
                    'redirect' => admin_url() . 'company']);
                    return;
            }

            echo json_encode([
                'success' => true,
                'message' => '',
                'redirect' => admin_url()]);
                return;
        }
    }

    public function two_factor($type = 'email')
    {
        $this->form_validation->set_rules('code', _l('two_factor_authentication_code'), 'required');

        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $code = $this->input->post('code');
                $code = trim($code);
                if ($this->Authentication_model->is_two_factor_code_valid($code) && $type = 'email') {
                    $user = $this->Authentication_model->get_user_by_two_factor_auth_code($code);
                    $this->Authentication_model->clear_two_factor_auth_code($user->staffid);
                    $this->Authentication_model->two_factor_auth_login($user);

                    $this->load->model('announcements_model');
                    $this->announcements_model->set_announcements_as_read_except_last_one(get_staff_user_id(), true);

                    maybe_redirect_to_previous_url();

                    hooks()->do_action('after_staff_login');
                    redirect(admin_url());
                } elseif ($this->Authentication_model->is_google_two_factor_code_valid($code) && $type = 'app') {
                    $user = get_staff($this->session->userdata('tfa_staffid'));
                    $this->Authentication_model->two_factor_auth_login($user);
                    $this->load->model('announcements_model');
                    $this->announcements_model->set_announcements_as_read_except_last_one(get_staff_user_id(), true);

                    maybe_redirect_to_previous_url();

                    hooks()->do_action('after_staff_login');
                    redirect(admin_url());
                } else {
                    set_alert('danger', _l('two_factor_code_not_valid'));
                    redirect(admin_url('authentication/two_factor/' . $type));
                }
            }
        }
        $this->load->view('authentication/set_two_factor_auth_code');
    }

    public function register()
    {
        $this->load->model('company_model');
        $this->load->model('authentication_model');

        // if ($this->input->post()) {
        //     $user = $this->staff_model->get(52);

        //     echo $user;

        //     $this->authentication_model->send_confirmation_email($user);
        // }
        // if (get_option('allow_registration') != 1 || is_client_logged_in()) {
        //     redirect(site_url());
        // }

        // if (get_option('company_is_required') == 1) {
        //     $this->form_validation->set_rules('company', _l('client_company'), 'required');
        // }

        // if (is_gdpr() && get_option('gdpr_enable_terms_and_conditions') == 1) {
        //     $this->form_validation->set_rules(
        //         'accept_terms_and_conditions',
        //         _l('terms_and_conditions'),
        //         'required',
        //             ['required' => _l('terms_and_conditions_validation')]
        //     );
        // }


        $this->form_validation->set_rules('companyName', 'Nombre de Empresa', 'trim|required|is_unique[' . db_prefix() . 'companies.name]',
                                        array(
                                            'required' => 'El campo %s es obligatorio.',
                                            'is_unique' => 'El nombre de empresa ya está en uso.'
                                        ));
        $this->form_validation->set_rules('companyPosition', _l('client_email'), 'required');
        $this->form_validation->set_rules('companyIndustry', _l('client_lastname'), 'required');
        $this->form_validation->set_rules('firstname', _l('client_firstname'), 'required');
        $this->form_validation->set_rules('lastname', _l('client_lastname'), 'required');
        $this->form_validation->set_rules('email', _l('client_email'), 'trim|required|is_unique[' . db_prefix() . 'staff.email]|valid_email',
                                        array(
                                            'required' => 'El campo %s es obligatorio.',
                                            'is_unique' => 'El correo electrónico ya está en uso.',
                                            'valid_email' => 'El campo %s debe contener una dirección de correo válida.'
                                        ));
        $this->form_validation->set_rules('password', _l('clients_register_password'), 'required');
        $this->form_validation->set_rules('passwordr', _l('clients_register_password_repeat'), 'required|matches[password]',
                                        array(
                                            'required' => 'El campo %s es obligatorio.',
                                            'matches' => 'Las contraseñas no coinciden.'
                                        ));

        if ($this->input->post()) {

            if ($this->form_validation->run() !== false) {
                $data = $this->input->post();

                define('CONTACT_REGISTERING', true);

                $companyId = $this->company_model->add([
                    'name'       => $data['companyName'],
                    'position'   => $data['companyPosition'],
                    'industry'   => $data['companyIndustry'],
                ]);

                if($companyId){
                    $staffid = $this->staff_model->add([
                        'firstname'       => $data['firstname'],
                        'lastname'        => $data['lastname'],
                        'phonenumber'     => $data['phonenumber'],
                        'email'           => $data['email'],
                        'password'        => $data['password'],
                        'is_admin'        => true,
                        'companyid'       => $companyId,
                        'confirm_token'   => $this->generateToken()
                    ]);

                    send_mail_template('company_created',  $data['email'], $staffid, '');

                    if($staffid){
                        set_alert('success', _l('company_register_account_confirmation_approval_notice'));
                        // redirect(admin_url('authentication'));
                        redirect(site_url());
                    }
                }
            }
            else{
                // set_alert('danger', _l('customer_register_account_confirmation_approval_notice'));
            }
        }

        $this->load->view('authentication/register_admin');
    }

     public function register_company()
    {
        $this->load->model('company_model');
        $this->load->model('authentication_model');



        // if (get_option('allow_registration') != 1 || is_client_logged_in()) {
        //     redirect(site_url());
        // }

        // if ($this->input->is_ajax_request()) {
        //     $postData = file_get_contents('php://input');
        //     $formData = json_decode($postData);

        //     $email = isset($formData->username) ? $formData->username : '';
        //     $password = isset($formData->password) ? $formData->password : '';



        if ($this->input->post()) {

            $data  = $this->input->post();

        // if ($this->input->is_ajax_request()) {

            // $postData = file_get_contents('php://input');
            // $formData = json_decode($postData);


            $min_length = 8;
            $max_length = 20;

            $password_length = strlen($data['password']);

            if ($password_length < $min_length || $password_length > $max_length) {
                echo json_encode(['success'=> false,
                'message' => 'La contraseña debe tener entre '.$min_length.' y '.$max_length.' caracteres.']);
                die;
            }

            if($data['password'] !== $data['passwordr']){
                echo json_encode(['success'=> false,
                'message' => 'Las contraseñas no coinciden']);
                die;
            }

            $this->db->where('email', $data['email']);
            $emailExist = $this->db->get(db_prefix() . 'staff')->row();

            $this->db->where('name', $data['companyName']);
            $name_exist = $this->db->get(db_prefix() . 'companies')->row();

            if($name_exist){
                echo json_encode(['success'=> false,
                           'message' => 'El nombre de la empresa ya está en uso.']);
                die;
            }
            if($emailExist){
                echo json_encode(['success'=> false,
                'message' => 'El correo electrónico ya está en uso.']);
                die;
            }

            $companyId = $this->company_model->add([
                'name'       => $data['companyName'],
                'position'   => $data['companyPosition'],
                'industry'   => $data['companyIndustry'],
            ]);

            if($companyId){
                $staffid = $this->staff_model->add([
                    'firstname'       => $data['firstname'],
                    'lastname'        => $data['lastname'],
                    'phonenumber'     => $data['phonenumber'],
                    'email'           => $data['email'],
                    'password'        => $data['password'],
                    'is_admin'        => true,
                    'companyid'       => $companyId,
                    'confirm_token'   => $this->generateToken()
                ]);

                // send_mail_template('company_created',  $data['email'], $staffid, '');

                // define('CONTACT_REGISTERING', true);

                if($staffid){

                     $temp_data = [
                        'email_temp'           => $data['email'],
                        'password_temp'        => $data['password'],
                    ];

                    $this->session->set_userdata($temp_data);

                    echo json_encode(
                        ['success'=> true,
                        'message' =>  '',
                        // 'message' =>  _l('company_register_account_confirmation_approval_notice'),
                        'redirect' => '',]);
                    return;
                }
            }
        }
    }

    function generateToken() {
        $bytes = ceil(64 / 2);
        return bin2hex(random_bytes($bytes));
    }

    public function forgot_password()
    {
        if (is_staff_logged_in()) {
            redirect(admin_url());
        }
        $this->form_validation->set_rules('email', _l('admin_auth_login_email'), 'trim|required|valid_email|callback_email_exists');
        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $success = $this->Authentication_model->forgot_password($this->input->post('email'), true);
                // set_alert('danger', $success);


                if (is_array($success) && isset($success['memberinactive'])) {
                    set_alert('danger', _l('inactive_account'));
                    redirect(admin_url('authentication/forgot_password'));
                } elseif ($success == true) {
                    set_alert('success', _l('check_email_for_resetting_password'));
                    // redirect(admin_url('authentication'));
                    redirect(site_url());
                } else {
                    set_alert('danger', _l('error_setting_new_password_key'));
                    redirect(admin_url('authentication/forgot_password'));
                }
            }
        }
        $this->load->view('authentication/forgot_password');
    }


    public function confirmation_email($userid = '', $token = '')
    {
        // if (!$this->Authentication_model->can_reset_password($staff, $userid, $new_pass_key)) {
        //     set_alert('danger', _l('password_reset_key_expired'));
        //     redirect(site_url('authentication/login'));
        // }

        $this->load->model('authentication_model');

        $isSuccess = $this->authentication_model->confirmation_email($userid, $token);

        if ($isSuccess) {
            $data['show_login'] = true;
            set_alert('success', '¡Tu correo ha sido confirmado exitosamente!. Ahora puedes acceder a nuestro sistema.');
        } else {
            // set_alert('danger', 'La confirmación del correo falló. El token es inválido o ya ha sido utilizado.');
            redirect(site_url('admin/authentication'));
        }

        $this->load->view('authentication/confirmation_email',$data);
    }

    public function reset_password($staff, $userid, $new_pass_key)
    {
        if (!$this->Authentication_model->can_reset_password($staff, $userid, $new_pass_key)) {
            set_alert('danger', _l('password_reset_key_expired'));
            // redirect(admin_url('authentication'));
            redirect(site_url());
        }
        $this->form_validation->set_rules('password', _l('admin_auth_reset_password'), 'required');
        $this->form_validation->set_rules('passwordr', _l('admin_auth_reset_password_repeat'), 'required|matches[password]');
        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                hooks()->do_action('before_user_reset_password', [
                    'staff'  => $staff,
                    'userid' => $userid,
                ]);
                $success = $this->Authentication_model->reset_password($staff, $userid, $new_pass_key, $this->input->post('passwordr', false));
                if (is_array($success) && $success['expired'] == true) {
                    set_alert('danger', _l('password_reset_key_expired'));
                } elseif ($success == true) {
                    hooks()->do_action('after_user_reset_password', [
                        'staff'  => $staff,
                        'userid' => $userid,
                    ]);
                    set_alert('success', _l('password_reset_message'));
                } else {
                    set_alert('danger', _l('password_reset_message_fail'));
                }
                // redirect(admin_url('authentication'));
                redirect(site_url());
            }
        }
        $this->load->view('authentication/reset_password');
    }

    public function set_password($staff, $userid, $new_pass_key)
    {
        if (!$this->Authentication_model->can_set_password($staff, $userid, $new_pass_key)) {
            set_alert('danger', _l('password_reset_key_expired'));
            if ($staff == 1) {
                // redirect(admin_url('authentication'));
                redirect(site_url());
            } else {
                // redirect(site_url('authentication'));
                redirect(site_url());
            }
        }
        $this->form_validation->set_rules('password', _l('admin_auth_set_password'), 'required');
        $this->form_validation->set_rules('passwordr', _l('admin_auth_set_password_repeat'), 'required|matches[password]');
        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $success = $this->Authentication_model->set_password($staff, $userid, $new_pass_key, $this->input->post('passwordr', false));
                if (is_array($success) && $success['expired'] == true) {
                    set_alert('danger', _l('password_reset_key_expired'));
                } elseif ($success == true) {
                    set_alert('success', _l('password_reset_message'));
                } else {
                    set_alert('danger', _l('password_reset_message_fail'));
                }
                if ($staff == 1) {
                    // redirect(admin_url('authentication'));
                    redirect(site_url());
                } else {
                    redirect(site_url());
                }
            }
        }
        $this->load->view('authentication/set_password');
    }

    public function logout()
    {
        $this->Authentication_model->logout();
        hooks()->do_action('after_user_logout');
        redirect(site_url(''));
    }

    public function email_exists($email)
    {
        $total_rows = total_rows(db_prefix() . 'staff', [
            'email' => $email,
        ]);
        if ($total_rows == 0) {
            $this->form_validation->set_message('email_exists', _l('auth_reset_pass_email_not_found'));

            return false;
        }

        return true;
    }

    public function recaptcha($str = '')
    {
        return do_recaptcha_validation($str);
    }

    public function get_qr()
    {
        if (!is_staff_logged_in()) {
            ajax_access_denied();
        }

        $company_name = preg_replace('/:/', '-', get_option('companyname'));

        if ($company_name == '') {
            // Colons is not allowed in the issuer name
            $company_name = rtrim(preg_replace('/^https?:\/\//', '', site_url()), '/') . ' - CRM';
        }

        $data = $this->authentication_model->get_qr($company_name);
        $this->load->view('admin/includes/google_two_factor', $data);
    }
}

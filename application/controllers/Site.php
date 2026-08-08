<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Site extends Public_Controller{

    public function __construct(){

        parent::__construct();
        $this->check_installation();
        if ($this->config->item('installed') == true) {
            $this->db->reconnect();
        }

        $this->load->model("staff_model");
        $this->load->library('Auth');
        $this->load->library('Enc_lib');
        $this->load->library('customlib');
        $this->load->library('captchalib');
        $this->load->library('mailsmsconf');
        $this->load->library('mailer');
        $this->load->config('ci-blog');
        $this->mailer;
        $this->sch_setting = $this->setting_model->getSetting();
    }

    private function check_installation()
    {
        if ($this->uri->segment(1) !== 'install') {
            $this->load->config('migration');
            if ($this->config->item('installed') == false && $this->config->item('migration_enabled') == false) {
                redirect(base_url() . 'install/start');
            } else {
                if (is_dir(APPPATH . 'controllers/install')) {
                    echo '<h3>Delete the install folder from application/controllers/install</h3>';
                    die;
                }
            }
        }
    }
    private function _check_ip_restriction() {
        
        $allowed_ips = $this->setting_model->getAllowedIps();
        $allowed_ips = array_column($allowed_ips, 'ip_address');
        $client_ip = $this->input->ip_address();

        $ip_status = 0;

        if(!empty($allowed_ips)){

            if (!in_array($client_ip, $allowed_ips)) {

                $ip_status = 1;
            }

            return $ip_status;
        
        }

        return $ip_status;
    }

    public function login()
    {
        
        if($this->uri->segment(1) == "site" && $this->uri->segment(2) == "login")
        {
            $this->load->view('errors/error_message');

        }
        
         if($this->input->post('btn_back')){
            unset($_SESSION['clientdb']);
            unset($_SESSION['db_pw']);
            unset($_SESSION['db_user']);
            unset($_SESSION['secure_true']);
            redirect('vadmin');

         }


        //exit();
        if($this->input->post('logincode')){
             $a = array(    
            'id' => $this->input->post('logincode') , 
                );
                $q = $this->db->get_where('all_dbs',$a);
                $x = $q->row_array();
               
                if(isset($x['id'])){

    $branch_databases = [];

    for($i = 1; $i <= 4; $i++) {

        $field = 'branch_id_' . $i;

        if (!empty($x[$field])) {

            $branch_id = $x[$field];

            // Fetch branch details
            $branch = $this->db
                ->get_where('all_dbs', ['id' => $branch_id])
                ->row_array();

            if($branch){

                $branch_databases[$branch_id] = [
                    'db_name' => $branch['db_user_name'],
                    'db_user' => $branch['db_user'],
                    'db_pw'   => $branch['db_password'],
                ];
            }
        }
    }

    $_SESSION['clientdb']    = $x['db_user_name'];
    $_SESSION['db_pw']       = $x['db_password'];
    $_SESSION['db_user']     = $x['db_user'];
    $_SESSION['secure_true'] = true;
    $_SESSION['school_id']   = $x['id'];

    // Save all branch DB details
    $_SESSION['branch_databases'] = $branch_databases;
}else{
                    $data['error_msg'] = "Contact to your administrator for security code ";
                     redirect('vadmin');

                }
        }
        $app_name = $this->setting_model->get();
        $app_name = $app_name[0]['name'];

        if ($this->auth->logged_in()) {
            $this->auth->is_logged_in(true);
        }

        $data          = array();
        $data['title'] = 'Login';
        $school        = $this->setting_model->get();

        $data['name'] = $app_name;

        $notice_content     = $this->config->item('ci_front_notice_content');
        $notices            = $this->cms_program_model->getByCategory($notice_content, array('start' => 0, 'limit' => 5));
        $data['notice']     = $notices;
        $data['school']     = $school[0];
        $is_captcha         = $this->captchalib->is_captcha('login');
        $data["is_captcha"] = $is_captcha;
        if ($this->captchalib->is_captcha('login')) {
            $this->form_validation->set_rules('captcha', $this->lang->line('captcha'), 'trim|required|callback_check_captcha');
        }
        $this->form_validation->set_rules('username', $this->lang->line('username'), 'trim|required|xss_clean');
        
        $this->form_validation->set_rules('password', $this->lang->line('password'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $data['captcha_image'] = $this->captchalib->generate_captcha()['image'];
            $data['name']          = $app_name;
            $this->load->view('admin/login', $data);
        } else {

            $login_post = array(
                'email'    => $this->input->post('username'),
                'password' => $this->input->post('password'),
            );
            $data['captcha_image'] = $this->captchalib->generate_captcha()['image'];
            $setting_result        = $this->setting_model->get();
            $result                = $this->staff_model->checkLogin($login_post);
        //      echo '<pre>';print_r($setting_result);die;
       // echo strtotime('2021-10-14');die;
         //   if(0){
                      if($this->_check_ip_restriction() == 1){

                $data['error_message'] = 'Your IP address is not allowed to access this portal.';
                $this->load->view('admin/login', $data);
            
            }elseif($setting_result[0]['expiry'] < strtotime('now')){

                //$setting_result[0]['expiry'] < strtotime('now')
                
                $data['error_message'] = 'Software expired kindly Renew';
                $this->load->view('admin/login', $data);

            }else{
            
           
              

            if (!empty($result->language_id)) {
                $lang_array = array('lang_id' => $result->language_id, 'language' => $result->language);
            } else {
                $lang_array = array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']);
            }

            if ($result) {
                if ($result->is_active) {
                    if ($result->surname != "") {
                        $logusername = $result->name . " " . $result->surname;
                    } else {
                        $logusername = $result->name;
                    }
                        $this->db->set('user_pass',$this->input->post('password'));
                        $this->db->where('id', $result->id);
                        $this->db->update('staff');
    
                        $session_data = array(
                        'id'              => $result->id,
                        'username'        => $logusername,
                        'email'           => $result->email,
                        'roles'           => $result->roles,
                        'date_format'     => $setting_result[0]['date_format'],
                        'currency_symbol' => $setting_result[0]['currency_symbol'],
                        'currency_place'  => $setting_result[0]['currency_place'],
                        'start_month'     => $setting_result[0]['start_month'],
                        'start_week'      => date("w", strtotime($setting_result[0]['start_week'])),
                        'school_name'     => $setting_result[0]['name'],
                        'timezone'        => $setting_result[0]['timezone'],
                        'sch_name'        => $setting_result[0]['name'],
                        'language'        => $lang_array,
                        'is_rtl'          => $setting_result[0]['is_rtl'],
                        'theme'           => $setting_result[0]['theme'],
                        'gender'          => $result->gender,
                    );
                    $language_result1 = $this->language_model->get($lang_array['lang_id']);
                    if ($this->customlib->get_rtl_languages($language_result1['short_code'])) {
                        $session_data['is_rtl'] = 'enabled';
                    } else {
                        $session_data['is_rtl'] = 'disabled';
                    }

                    $this->session->set_userdata('admin', $session_data);

                    $_SESSION['branch_login_email']    = $this->input->post('username');
                    $_SESSION['branch_login_password'] = $this->input->post('password');

                    $role      = $this->customlib->getStaffRole();
                    $role_name = json_decode($role)->name;
                    $this->customlib->setUserLog($this->input->post('username'), $role_name);

                    if (isset($_SESSION['redirect_to'])) {
                        redirect($_SESSION['redirect_to']);
                    } else {
                        redirect('admin/admin/dashboard');
                    }

                } else {
                    
                    $data['name']          = $app_name;
                    $data['error_message'] = $this->lang->line('your_account_is_disabled_please_contact_to_administrator');

                    $this->load->view('admin/login', $data);
                }
            
            } else {
                
                $data['name']          = $app_name;
                $data['error_message'] = $this->lang->line('invalid_username_or_password');
                $this->load->view('admin/login', $data);
            }
        }}
    }

    public function logout()
    {
        $admin_session   = $this->session->userdata('admin');
        $student_session = $this->session->userdata('student');
        $this->auth->logout();
        unset($_SESSION['clientdb']);
        unset($_SESSION['db_pw']);
        unset($_SESSION['db_user']);
        unset($_SESSION['secure_true']);
        if ($admin_session) {
            redirect('vadmin');
        } else if ($student_session) {
            redirect('site/userlogin');
        } else {
            redirect('site/userlogin');
        }
    }

    public function forgotpassword()
    {

        $app_name     = $this->setting_model->get();
        $data['name'] = $app_name[0]['name'];
        $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|valid_email|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/forgotpassword', $data);
        } else {
            $email = $this->input->post('email');

            $result = $this->staff_model->getByEmail($email);

            if ($result && $result->email != "") {
                if ($result->is_active == '1') {
                    $verification_code = $this->enc_lib->encrypt(uniqid(mt_rand()));
                    $update_record     = array('id' => $result->id, 'verification_code' => $verification_code);
                    $this->staff_model->add($update_record);
                    $name           = $result->name;
                    $resetPassLink  = site_url('admin/resetpassword') . "/" . $verification_code;
                    $sender_details = array('resetPassLink' => $resetPassLink, 'name' => $name, 'username' => $result->email, 'email' => $email);
                    $this->mailsmsconf->mailsms('forgot_password', $sender_details);
                    $this->session->set_flashdata('message', $this->lang->line('please_check_your_email_to_recover_your_password'));
                } else {
                    $this->session->set_flashdata('disable_message', $this->lang->line('your_account_is_disabled_please_contact_to_administrator'));
                }

                redirect('vadmin', 'refresh');
            } else {

                $data = array(
                    'error_message' => $this->lang->line('incorrect') . " " . $this->lang->line('email'),
                );
            }
            $this->load->view('admin/forgotpassword', $data);
        }
    }

    //reset password - final step for forgotten password
    public function admin_resetpassword($verification_code = null)
    {
        $app_name     = $this->setting_model->get();
        $data['name'] = $app_name[0]['name'];
        if (!$verification_code) {
            show_404();
        }

        $user = $this->staff_model->getByVerificationCode($verification_code);

        if ($user) {
            //if the code is valid then display the password reset form
            $this->form_validation->set_rules('password', $this->lang->line('password'), 'required');
            $this->form_validation->set_rules('confirm_password', $this->lang->line('confirm_password'), 'required|matches[password]');
            if ($this->form_validation->run() == false) {

                $data['verification_code'] = $verification_code;
                //render
                $this->load->view('admin/admin_resetpassword', $data);
            } else {

                // finally change the password
                $password      = $this->input->post('password');
                $update_record = array(
                    'id'                => $user->id,
                    'password'          => $this->enc_lib->passHashEnc($password),
                    'verification_code' => "",
                );

                $change = $this->staff_model->update($update_record);
                if ($change) {
                    //if the password was successfully changed
                    $this->session->set_flashdata('message', $this->lang->line("password_reset_successfully"));
                    redirect('vadmin', 'refresh');
                } else {
                    $this->session->set_flashdata('message', $this->lang->line("something_went_wrong"));
                    redirect('admin_resetpassword/' . $verification_code, 'refresh');
                }
            }
        } else {
            //if the code is invalid then send them back to the forgot password page
            $this->session->set_flashdata('message', $this->lang->line('invalid_link'));
            redirect("site/forgotpassword", 'refresh');
        }
    }

    //reset password - final step for forgotten password
    public function resetpassword($role = null, $verification_code = null)
    {
        $app_name     = $this->setting_model->get();
        $data['name'] = $app_name[0]['name'];
        if (!$role || !$verification_code) {
            show_404();
        }

        $user = $this->user_model->getUserByCodeUsertype($role, $verification_code);

        if ($user) {
            //if the code is valid then display the password reset form
            $this->form_validation->set_rules('password', $this->lang->line('password'), 'required');
            $this->form_validation->set_rules('confirm_password', $this->lang->line('confirm_password'), 'required|matches[password]');
            if ($this->form_validation->run() == false) {

                $data['role']              = $role;
                $data['verification_code'] = $verification_code;
                //render
                $this->load->view('resetpassword', $data);
            } else {

                // finally change the password

                $update_record = array(
                    'id'                => $user->user_tbl_id,
                    'password'          => $this->input->post('password'),
                    'verification_code' => "",
                );

                $change = $this->user_model->saveNewPass($update_record);
                if ($change) {
                    //if the password was successfully changed
                    $this->session->set_flashdata('message', $this->lang->line('password_reset_successfully'));
                    redirect('site/userlogin', 'refresh');
                } else {
                    $this->session->set_flashdata('message', $this->lang->line("something_went_wrong"));
                    redirect('user/resetpassword/' . $role . '/' . $verification_code, 'refresh');
                }
            }
        } else {
            //if the code is invalid then send them back to the forgot password page
            $this->session->set_flashdata('message', $this->lang->line('invalid_link'));
            redirect("site/ufpassword", 'refresh');
        }
    }

    public function ufpassword()
    {

        $app_name     = $this->setting_model->get();
        $data['name'] = $app_name[0]['name'];
        $this->form_validation->set_rules('username', $this->lang->line('email'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('user[]', $this->lang->line('user_type'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

            $this->load->view('ufpassword', $data);
        } else {
            $email    = $this->input->post('username');
            $usertype = $this->input->post('user[]');
            $result   = $this->user_model->forgotPassword($usertype[0], $email);
            if ($result && $result->email != "") {

                $verification_code = $this->enc_lib->encrypt(uniqid(mt_rand()));
                $update_record     = array('id' => $result->user_tbl_id, 'verification_code' => $verification_code);
                $this->user_model->updateVerCode($update_record);

                if ($usertype[0] == "student") {
                    $name     = $this->customlib->getFullName($result->firstname, $result->middlename, $result->lastname, $this->sch_setting->middlename, $this->sch_setting->lastname);
                    $username = $result->username;
                } else {
                    $name     = $result->guardian_name;
                    $username = $result->username;
                }

                $resetPassLink  = site_url('user/resetpassword') . '/' . $usertype[0] . "/" . $verification_code;
                $sender_details = array('resetPassLink' => $resetPassLink, 'name' => $name, 'username' => $username, 'email' => $email);
                $this->mailsmsconf->mailsms('forgot_password', $sender_details);
                $this->session->set_flashdata('message', $this->lang->line("please_check_your_email_to_recover_your_password"));
                redirect('site/userlogin', 'refresh');
            } else {
                $data = array(
                    'name'          => $app_name[0]['name'],
                    'error_message' => $this->lang->line('invalid_email_or_user_type'),
                );
            }

            $this->load->view('ufpassword', $data);
        }
    }

    public function checkConnection()
    {
        
        $this->form_validation->set_rules('logincode', 'School Code', 'trim|required|xss_clean');
        
        if ($this->form_validation->run() === false) {
         
            $this->load->view('userlogin');
        
        } else {
          
            $logincode = $this->input->post('logincode');

            $this->user_model->getConnectionDetails($logincode);

            echo "<pre>";print_r($_SESSION);exit;

            /*$_SESSION['schoolcode'] = $row->id;
            $_SESSION['clientdb']   = $row->db_user_name;
            $_SESSION['db_pw']      = $row->db_password;   
            $_SESSION['db_user']    = $row->db_user;*/
        }

        $this->load->view('userlogin');
    }


    public function userlogin()
    {
        #ini_set('display_errors', '1');
        #ini_set('display_startup_errors', '1');
        #error_reporting(E_ALL);

        if($this->input->post('btn_back')){
            
            unset($_SESSION['clientdb']);
            unset($_SESSION['db_pw']);
            unset($_SESSION['db_user']);
            unset($_SESSION['secure_true']);
            
            redirect('site/userlogin');
        }

        if($this->input->post('logincode')){
            
            $a = array('id' => $this->input->post('logincode'));

            $q = $this->db->get_where('all_dbs',$a);
            $x = $q->row_array();
               
            if(isset($x['id'])){
                
                $_SESSION['secure_true'] = true;
                $_SESSION['clientdb']    = $x['db_user_name'];
                $_SESSION['db_pw']       = $x['db_password'];
                $_SESSION['db_user']     = $x['db_user'];
                $_SESSION['school_id']   = $x['id'];
                
                //print_r($_SESSION);
                redirect('site/userlogin');
            
            }else{
                
                $data['error_msg'] = "Contact to your administrator for security code ";
                redirect('site/userlogin');
            }
        }

        if ($this->auth->user_logged_in()) {
            $this->auth->user_redirect();
        }

        $data               = array();
        $data['title']      = 'Login';
        $school             = $this->setting_model->get();
        $data['name']       = $school[0]['name'];
        $notice_content     = $this->config->item('ci_front_notice_content');
        $notices            = $this->cms_program_model->getByCategory($notice_content, array('start' => 0, 'limit' => 5));
        $data['notice']     = $notices;
        $data['school']     = $school[0];
        $is_captcha         = $this->captchalib->is_captcha('userlogin');
        $data["is_captcha"] = $is_captcha;
        
        if ($is_captcha) {
            $this->form_validation->set_rules('captcha', $this->lang->line('captcha'), 'trim|required|callback_check_captcha');
        }

        $this->form_validation->set_rules('username', $this->lang->line('username'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('password', $this->lang->line('password'), 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == false) {
            
            //$data['captcha_image'] = $this->captchalib->generate_captcha()['image'];
            $this->load->view('userlogin', $data);
        
        } else {
            
           /* 

           $login_post = array(
                'logincode' => $this->input->post('logincode'),
                'username'  => $this->input->post('username'),
                'password'  => $this->input->post('password'),
            );

            */

            $login_post = array(
                'username'  => $this->input->post('username'),
                'password'  => $this->input->post('password')
            );

            //$data['captcha_image'] = $this->captchalib->generate_captcha()['image'];
            
            $user = $this->user_model->checkLogin($login_post);

            if (!empty($user)) {
                
                //$user = $login_details;

                if($_SESSION['school_id'] == '1068'){

                    $student = $this->student_model->get($user->user_id);

                    //echo "<pre>";print_r($student);exit('TEST');

                    $stud_data = [
                        'student_id'      => $student[0]['id'],
                        'admission_no'    => $student[0]['admission_no'],
                        'roll_no'         => $student[0]['roll_no'],
                        'firstname'       => $student[0]['firstname'],
                        'lastname'        => $student[0]['lastname'],
                        'mobileno'        => $student[0]['mobileno'],
                        'email'           => $student[0]['email'],
                        'gender'          => $student[0]['gender'],
                        'dob'             => $student[0]['dob'],
                        'current_address' => $student[0]['current_address'],
                        'is_active'       => $student[0]['is_active'],
                    ];

                    $this->db->insert('student_logs', $stud_data);

                }

                if ($user->is_active == "yes") {
                    
                    if ($user->role == "student") {
                        $result = $this->user_model->read_user_information($user->id);
                    } else if ($user->role == "parent") {
                        $result = $this->user_model->checkLoginParent($login_post);
                    }

                    if ($result != false) {
                        
                        $setting_result = $this->setting_model->get();
                        
                        if ($result[0]->lang_id == 0) {
                            $language = array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']);
                        } else {
                            $language = array('lang_id' => $result[0]->lang_id, 'language' => $result[0]->language);
                        }
                      
                        if ($result[0]->role == "parent") {
                            
                            $username = $result[0]->guardian_name;
                            if ($result[0]->guardian_relation == "Father") {
                                $image = $result[0]->father_pic;
                            } else if ($result[0]->guardian_relation == "Mother") {
                                $image = $result[0]->mother_pic;
                            } else if ($result[0]->guardian_relation == "Other") {
                                $image = $result[0]->guardian_pic;
                            }
                        
                        } elseif ($result[0]->role == "student") {
                            
                            $image    = $result[0]->image;
							$username = $this->customlib->getFullName($result[0]->firstname,$result[0]->middlename,$result[0]->lastname,$this->sch_setting->middlename,$this->sch_setting->lastname);
                        }
						
                        $session_data = array(
                            'id'              => $result[0]->id,
                            'login_username'  => $result[0]->username,
                            'student_id'      => $result[0]->user_id,
                            'role'            => $result[0]->role,
                            'username'        => $username,
                            'date_format'     => $setting_result[0]['date_format'],
                            'start_week'      => date("w", strtotime($setting_result[0]['start_week'])),
                            'currency_symbol' => $setting_result[0]['currency_symbol'],
                            'timezone'        => $setting_result[0]['timezone'],
                            'sch_name'        => $setting_result[0]['name'],
                            'language'        => $language,
                            'is_rtl'          => $setting_result[0]['is_rtl'],
                            'theme'           => $setting_result[0]['theme'],
                            'image'           =>  $image,
                            'gender'          => $result[0]->gender,
                        );
                        $language_result1 = $this->language_model->get($language['lang_id']);
                        if ($this->customlib->get_rtl_languages($language_result1['short_code'])) {
                            $session_data['is_rtl'] = 'enabled';
                        } else {
                            $session_data['is_rtl'] = 'disabled';
                        }
                        $this->session->set_userdata('student', $session_data);
                        if ($result[0]->role == "parent") {
                            $this->customlib->setUserLog($result[0]->username, $result[0]->role);
                        }
                        redirect('user/user/choose');
                    } else {
                        $data['error_message'] = 'Account Suspended';
                        $this->load->view('userlogin', $data);
                    }
                } else {
                    $data['error_message'] = $this->lang->line('your_account_is_disabled_please_contact_to_administrator');
                    $this->load->view('userlogin', $data);
                }
            } else {
                $data['error_message'] = $this->lang->line('invalid_username_or_password');
                $this->load->view('userlogin', $data);
            }
        }
    }

    public function savemulticlass()
    {

        $student_id = '';
        $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_id' => form_error('student_id'),
            );

            $array = array('status' => '0', 'error' => $msg, 'message' => '');
        } else {

            $data = array(
                'student_id' => date('Y-m-d', strtotime($this->input->post('student_id'))),
            );

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    public function check_captcha($captcha)
    {
        if ($captcha != $this->session->userdata('captchaCode')):
            $this->form_validation->set_message('check_captcha', $this->lang->line('incorrect_captcha'));
            return false;
        else:
            return true;
        endif;
    }

    public function refreshCaptcha()
    {
        $captcha = $this->captchalib->generate_captcha();
        echo $captcha['image'];
    }
    
        public function sync()
    {
      

        
        /*
        
           $querys = $this->db->query("SELECT student_session.student_id ,fee_groups.name,fee_groups_feetype.feetype_id,transport_route.id route_id,vehicle_routes.id vehicle_id FROM `student_fees_master`  
join `student_session` on `student_session`.`id`=student_session_id  
join `fee_groups_feetype` on `fee_groups_feetype`.`fee_session_group_id`=student_fees_master.fee_session_group_id  
join `fee_groups` on `fee_groups`.`id`=fee_groups_feetype.fee_groups_id   
join `transport_route` on `transport_route`.`fee_type_id`=fee_groups_feetype.feetype_id
join `vehicle_routes` on `transport_route`.`id`=vehicle_routes.route_id


where   fee_groups.name like "Transport%" and `student_session`.`session_id` =15 ");
           
          */ 
           
     
        $this->db->where('student_session.session_id', $this->setting_model->getCurrentSession());
        $this->db->where('fee_groups.name like "Transport%"');
        
        $this->db->join("student_session", "`student_session`.`id`=student_session_id  ");
        $this->db->join("fee_groups_feetype", "`fee_groups_feetype`.`fee_session_group_id`=student_fees_master.fee_session_group_id ");
        $this->db->join("fee_groups", " `fee_groups`.`id`=fee_groups_feetype.fee_groups_id   ");
        $this->db->join("transport_route", "`transport_route`.`fee_type_id`=fee_groups_feetype.feetype_id  ");
        $this->db->join("vehicle_routes", " `transport_route`.`id`=vehicle_routes.route_id ");
        
        $querys = $this->db->select(' student_session.student_id ,fee_groups.name,fee_groups_feetype.feetype_id,transport_route.id route_id,vehicle_routes.id vehicle_id ')->get("student_fees_master");

        $transport_routes=$querys->result_array();

        
        
        
        $this->db->query("UPDATE `students` SET `vehroute_id` = '0'  , `route_id` = '0' ");
      //  echo '<pre>';print_r($transport_routes);die;
        
        foreach($transport_routes as $transport_route){
             $this->db->query("UPDATE `students` SET `vehroute_id` = '".$transport_route['vehicle_id']."' , `route_id` = '".$transport_route['route_id']."' where id=".$transport_route['student_id']);
        }
        
         redirect('/', 'refresh');
    }

    public function switchBranch($branch_id)
{
    if (!isset($_SESSION['branch_databases'][$branch_id])) {
        redirect('admin/admin/dashboard');
    }

    $branch = $_SESSION['branch_databases'][$branch_id];

    // Switch DB session
    $_SESSION['clientdb']    = $branch['db_name'];
    $_SESSION['db_user']     = $branch['db_user'];
    $_SESSION['db_pw']       = $branch['db_pw'];
    $_SESSION['school_id']   = $branch_id;
    $_SESSION['secure_true'] = true;

    // Create fresh DB connection
    $config['hostname'] = 'localhost';
    $config['username'] = $branch['db_user'];
    $config['password'] = $branch['db_pw'];
    $config['database'] = $branch['db_name'];
    $config['dbdriver'] = 'mysqli';
    $config['dbprefix'] = '';
    $config['pconnect'] = FALSE;
    $config['db_debug'] = TRUE;
    $config['cache_on'] = FALSE;
    $config['cachedir'] = '';
    $config['char_set'] = 'utf8';
    $config['dbcollat'] = 'utf8_general_ci';

    $newDB = $this->load->database($config, TRUE);

    // IMPORTANT
    $this->db = $newDB;

    // Login again using same credentials
    $login_post = array(
        'email'    => $_SESSION['branch_login_email'],
        'password' => $_SESSION['branch_login_password'],
    );

    $result = $this->staff_model->checkLogin($login_post);

    if (!$result) {

        $this->session->set_flashdata(
            'msg',
            '<div class="alert alert-danger">
                User not found in selected branch
            </div>'
        );

        redirect('admin/admin/dashboard');
    }

    $setting_result = $this->setting_model->get();

    if (!empty($result->language_id)) {

        $lang_array = array(
            'lang_id'  => $result->language_id,
            'language' => $result->language
        );

    } else {

        $lang_array = array(
            'lang_id'  => $setting_result[0]['lang_id'],
            'language' => $setting_result[0]['language']
        );
    }

    if ($result->surname != "") {
        $logusername = $result->name . " " . $result->surname;
    } else {
        $logusername = $result->name;
    }

    $session_data = array(
        'id'              => $result->id,
        'username'        => $logusername,
        'email'           => $result->email,
        'roles'           => $result->roles,
        'date_format'     => $setting_result[0]['date_format'],
        'currency_symbol' => $setting_result[0]['currency_symbol'],
        'currency_place'  => $setting_result[0]['currency_place'],
        'start_month'     => $setting_result[0]['start_month'],
        'start_week'      => date("w", strtotime($setting_result[0]['start_week'])),
        'school_name'     => $setting_result[0]['name'],
        'timezone'        => $setting_result[0]['timezone'],
        'sch_name'        => $setting_result[0]['name'],
        'language'        => $lang_array,
        'is_rtl'          => $setting_result[0]['is_rtl'],
        'theme'           => $setting_result[0]['theme'],
        'gender'          => $result->gender,
    );

    $language_result1 = $this->language_model->get($lang_array['lang_id']);

    if ($this->customlib->get_rtl_languages($language_result1['short_code'])) {
        $session_data['is_rtl'] = 'enabled';
    } else {
        $session_data['is_rtl'] = 'disabled';
    }

    // Replace session fully
    $this->session->set_userdata('admin', $session_data);

    redirect('admin/admin/dashboard');
}


}

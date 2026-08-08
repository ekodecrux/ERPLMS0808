<?php #ipathi

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
 
class Mailsms extends Admin_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('pushnotification');
        $this->load->helper('custom_helper');
        $this->load->model("classteacher_model");
        $this->mailer;
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->smsconfig_detail = $this->smsconfig_model->get();
        $this->load->model("student_model");
        $this->load->model("notification_model");
        $this->load->model("staff_model");
    }

    public function index() {
        
        if (!$this->rbac->hasPrivilege('email_sms_log', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Communicate');
        $this->session->set_userdata('sub_menu', 'mailsms/index');
        $data['title'] = 'Add Mailsms';
        $listMessage = $this->messages_model->get();
        $data['listMessage'] = $listMessage;
        $this->load->view('layout/header');
        $this->load->view('admin/mailsms/index', $data);
        $this->load->view('layout/footer');
    }

    public function search() {
        $keyword = $this->input->post('keyword');
        $category = $this->input->post('category');
        $result = array();
        $sch_setting     = $this->setting_model->getSetting();
        if ($keyword != "" and $category != "") {
            if ($category == "student") {
                $result = $this->student_model->searchNameLike($keyword);
                foreach ($result as $key => $value) {
                  $result[$key]['fullname']=$this->customlib->getFullName($value['firstname'],$value['middlename'],$value['lastname'],$sch_setting->middlename,$sch_setting->lastname);;
                }
            } elseif ($category == "student_guardian") {
                $result = $this->student_model->searchNameLike($keyword);
                foreach ($result as $key => $value) {
                  $result[$key]['fullname']=$this->customlib->getFullName($value['firstname'],$value['middlename'],$value['lastname'],$sch_setting->middlename,$sch_setting->lastname);;
                }
            } elseif ($category == "parent") {

                $result = $this->student_model->searchGuardianNameLike($keyword);
            } elseif ($category == "staff") {
                $result = $this->staff_model->searchNameLike($keyword);
            } else {
                
            }
        }
        
        echo json_encode($result);
    }

    public function compose() {
        if (!$this->rbac->hasPrivilege('email', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Communicate');
        $this->session->set_userdata('sub_menu', 'Communicate/mailsms/compose');
        $data['title'] = 'Add Mailsms';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $carray = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
        $date = date('Y-m-d');
        $birthDaysList = array();
        $birthStudents = $this->student_model->getBirthDayStudents($date, true);
        $birthStaff = $this->staff_model->getBirthDayStaff($date, 1, true);

        if (!empty($birthStudents)) {
            $array = array();
            foreach ($birthStudents as $student_key => $student_value) {

                $array[] = array('name' => $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$this->sch_setting_detail->middlename,$this->sch_setting_detail->lastname), 'email' => $student_value['email']);
            }
            $birthDaysList['students'] = $array;
        }
        if (!empty($birthStaff)) {
            $array = array();
            foreach ($birthStaff as $staff_key => $staff_value) {

                $array[] = array('name' => $staff_value['name'], 'email' => $staff_value['email']);
            }
            $birthDaysList['staff'] = $array;
        } 

        $data['roles'] = $this->role_model->get();
        $data['birthDaysList'] = $birthDaysList;
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header');
        $this->load->view('admin/mailsms/compose', $data);
        $this->load->view('layout/footer');
    }

    public function compose_sms() {
        
        if (!$this->rbac->hasPrivilege('sms', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Communicate');
        $this->session->set_userdata('sub_menu', 'mailsms/compose_sms');

        $data['title'] = 'Add Mailsms';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $carray = array();
        $date = date('Y-m-d');
        $birthDaysList = array();
        $birthStudents = $this->student_model->getBirthDayStudents($date, false, false);
        $birthStaff = $this->staff_model->getBirthDayStaff($date, 1, false, false);

        $t = $this->db->get('message_template');
        $data['t'] = $t->result_array();

        if (!empty($birthStudents)) {
            
            $array = array();
            foreach ($birthStudents as $student_key => $student_value) {

                $array[] = array('name' => $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$this->sch_setting_detail->middlename,$this->sch_setting_detail->lastname),
                    'contact_no' => $student_value['mobileno'],
                    'app_key' => $student_value['app_key'],
                );
            }
            
            $birthDaysList['students'] = $array;
        }

        if (!empty($birthStaff)) {
            $array = array();
            foreach ($birthStaff as $staff_key => $staff_value) {

                $array[] = array('name' => $staff_value['name'], 'contact_no' => $staff_value['contact_no']);
            }
            $birthDaysList['staff'] = $array;
        }

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $data['roles'] = $this->role_model->get();
        $data['birthDaysList'] = $birthDaysList;
        $data['sch_setting'] = $this->sch_setting_detail;

        $this->load->view('layout/header');
        $this->load->view('admin/mailsms/compose_sms', $data);
        $this->load->view('layout/footer');
    }

    public function edit_template($id){

        $t = $this->db->get_where('message_template',array('id' => $id ));
        $data['t_edit'] = $t->row_array();
         if (!$this->rbac->hasPrivilege('sms', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Communicate');
        $this->session->set_userdata('sub_menu', 'mailsms/compose_sms');
        $data['title'] = 'Add Mailsms';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $carray = array();
        $date = date('Y-m-d');
        $birthDaysList = array();
        $birthStudents = $this->student_model->getBirthDayStudents($date, false, false);
        $birthStaff = $this->staff_model->getBirthDayStaff($date, 1, false, false);

        if(isset($_POST['submit'])){
            $array  = array(
                'temp_name' => $_POST['temp_name'] , 
                'template' => $_POST['template'] , 
                'temp_id' => $_POST['temp_id'] , 
                'type' => $_POST['type'] , 
                'temp_header' => $_POST['temp_header'] , 
                'priority' => $_POST['priority'] , 
                'stype' => $_POST['stype'] , 
                'variable_1' => $_POST['variable_1'] , 
                'variable_2' => $_POST['variable_2'] , 
                'variable_3' => $_POST['variable_3'] , 
                'variable_4' => $_POST['variable_4'] , 
                'variable_5' => $_POST['variable_5'] , 
                'variable_6' => $_POST['variable_6'] , 
            );
            $this->db->insert('message_template',$array);
        }

        $t = $this->db->get('message_template');
        $data['t'] = $t->result_array();

        if (!empty($birthStudents)) {
            $array = array();
            foreach ($birthStudents as $student_key => $student_value) {

                $array[] = array('name' => $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$this->sch_setting_detail->middlename,$this->sch_setting_detail->lastname),
                    'contact_no' => $student_value['mobileno'],
                    'app_key' => $student_value['app_key'],
                );
            }
            $birthDaysList['students'] = $array;
        }
        if (!empty($birthStaff)) {
            $array = array();
            foreach ($birthStaff as $staff_key => $staff_value) {

                $array[] = array('name' => $staff_value['name'], 'contact_no' => $staff_value['contact_no']);
            }
            $birthDaysList['staff'] = $array;
        }

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
        // }
        $data['roles'] = $this->role_model->get();
        $data['birthDaysList'] = $birthDaysList;
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header');
        $this->load->view('admin/mailsms/add_msg_template', $data);
        $this->load->view('layout/footer');
    }

    public function add_msg_template() {
        
        if (!$this->rbac->hasPrivilege('sms', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Communicate');
        $this->session->set_userdata('sub_menu', 'mailsms/compose_sms');
        $data['title'] = 'Add Mailsms';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $carray = array();
        $date = date('Y-m-d');
        $birthDaysList = array();
        $birthStudents = $this->student_model->getBirthDayStudents($date, false, false);
        $birthStaff = $this->staff_model->getBirthDayStaff($date, 1, false, false);

        if(isset($_POST['btnedit'])){

            $array  = array(
                'temp_name' => $_POST['temp_name'] , 
                'template' => $_POST['template'] , 
                'temp_id' => $_POST['temp_id'] , 
                'type' => $_POST['type'] , 
                'route_id' => $_POST['route_id'],
                'priority' => $_POST['priority'] , 
                'temp_header' => $_POST['temp_header'],
                'stype' => $_POST['stype'],
                'variable_1' => $_POST['variable_1'],
                'variable_2' => $_POST['variable_2'],
                'variable_3' => $_POST['variable_3'],
                'variable_4' => $_POST['variable_4'],
                'variable_5' => $_POST['variable_5'],
                'variable_6' => $_POST['variable_6']
            );
            
            $this->db->where('id',$_POST['eid']);
            $this->db->update('message_template',$array); 
        }

        if(isset($_POST['submit'])){

            $array  = array(
                'temp_name' => $_POST['temp_name'], 
                'template' => $_POST['template'], 
                'temp_id' => $_POST['temp_id'], 
                'type' => $_POST['type'], 
                'route_id' => $_POST['route_id'],
                
                'temp_header' => $_POST['temp_header'],
                'priority' => $_POST['priority'],
                'stype' => $_POST['stype'],
                'variable_1' => $_POST['variable_1'],
                'variable_2' => $_POST['variable_2'],
                'variable_3' => $_POST['variable_3'],
                'variable_4' => $_POST['variable_4'],
                'variable_5' => $_POST['variable_5'],
                'variable_6' => $_POST['variable_6']
            );
            $this->db->insert('message_template',$array);
        }

        $t = $this->db->get('message_template');
        $data['t'] = $t->result_array();

        if (!empty($birthStudents)) {
            $array = array();
            foreach ($birthStudents as $student_key => $student_value) {

                $array[] = array('name' => $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$this->sch_setting_detail->middlename,$this->sch_setting_detail->lastname),
                    'contact_no' => $student_value['mobileno'],
                    'app_key' => $student_value['app_key'],
                );
            }
            $birthDaysList['students'] = $array;
        }
        if (!empty($birthStaff)) {
            $array = array();
            foreach ($birthStaff as $staff_key => $staff_value) {

                $array[] = array('name' => $staff_value['name'], 'contact_no' => $staff_value['contact_no']);
            }
            $birthDaysList['staff'] = $array;
        }

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
        // }

        $data['roles']         = $this->role_model->get();
        $data['birthDaysList'] = $birthDaysList;
        $data['sch_setting']   = $this->sch_setting_detail;

        $this->load->view('layout/header');
        $this->load->view('admin/mailsms/add_msg_template', $data);
        $this->load->view('layout/footer');
    }



    public function edit($id) {
        $data['title'] = 'Add Vehicle';
        $data['id'] = $id;
        $editvehicle = $this->vehicle_model->get($id);
        $data['editvehicle'] = $editvehicle;
        $listVehicle = $this->vehicle_model->get();
        $data['listVehicle'] = $listVehicle;
        $this->form_validation->set_rules('vehicle_no', $this->lang->line('vehicle_no'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

            $this->load->view('layout/header');
            $this->load->view('admin/mailsms/edit', $data);
            $this->load->view('layout/footer');
        } else {
            $manufacture_year = $this->input->post('manufacture_year');
            $data = array(
                'id' => $this->input->post('id'),
                'vehicle_no' => $this->input->post('vehicle_no'),
                'vehicle_model' => $this->input->post('vehicle_model'),
                'driver_name' => $this->input->post('driver_name'),
                'driver_licence' => $this->input->post('driver_licence'),
                'driver_contact' => $this->input->post('driver_contact'),
                'note' => $this->input->post('note'),
            );
            ($manufacture_year != "") ? $data['manufacture_year'] = $manufacture_year : '';
            $this->vehicle_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/mailsms/index');
        }
    }

    public function delete($id) {
        $data['title'] = 'Fees Master List';
        $this->vehicle_model->remove($id);
        redirect('admin/mailsms/index');
    }

     public function delete_template($id) {
        $data['title'] = 'Fees Master List';
       $this->db->delete('message_template',['id' => $id] );
        redirect('admin/mailsms/add_msg_template');
    }



    public function send_individual() {

        $this->form_validation->set_error_delimiters('<li>', '</li>');
        $this->form_validation->set_rules('individual_title', $this->lang->line('title'), 'required');
        $this->form_validation->set_rules('individual_message', $this->lang->line('message'), 'required');
        $this->form_validation->set_rules('user_list', $this->lang->line('recipient'), 'required');
        $this->form_validation->set_rules('individual_send_by', $this->lang->line('send_through'), 'required');
        if ($this->form_validation->run()) {

            $userlisting = json_decode($this->input->post('user_list'));
            $user_array = array();
            foreach ($userlisting as $userlisting_key => $userlisting_value) {
                $array = array(
                    'category' => $userlisting_value[0]->category,
                    'user_id' => $userlisting_value[0]->record_id,
                    'email' => $userlisting_value[0]->email,
                    'guardianEmail' => $userlisting_value[0]->guardianEmail,
                    'mobileno' => $userlisting_value[0]->mobileno,
                );
                $user_array[] = $array;
            }

            $sms_mail = $this->input->post('individual_send_by');
            if ($sms_mail == "sms") {
                $send_sms = 1;
                $send_mail = 0;
            } else {
                $send_sms = 0;
                $send_mail = 1;
            }
            $message = $this->input->post('individual_message');
            $message_title = $this->input->post('individual_title');
            $data = array(
                'is_individual' => 1,
                'title' => $message_title,
                'message' => $message,
                'template_id'=>$this->input->post('template_id'),
                'send_mail' => $send_mail,
                'send_sms' => $send_sms,
                'user_list' => json_encode($user_array),
                'created_at' => date('Y-m-d H:i:s'),
            );

            $this->messages_model->add($data);
            if (!empty($user_array)) {
                if ($send_mail) {
                    if (!empty($this->mail_config)) {
                        foreach ($user_array as $user_mail_key => $user_mail_value) {

                            if ($user_mail_value['email'] != "") {

                                $this->mailer->send_mail($user_mail_value['email'], $message_title, $message, $_FILES, $user_mail_value['guardianEmail']);
                            }
                        }
                    }
                }
                if ($send_sms) {
                    foreach ($user_array as $user_mail_key => $user_mail_value) {
                        if ($user_mail_value['mobileno'] != "") {

                            $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                        }
                    }
                }
            }
            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        } else {

            $data = array(
                'individual_title' => form_error('individual_title'),
                'individual_message' => form_error('individual_message'),
                'individual_send_by' => form_error('individual_send_by'),
                'user_list' => form_error('user_list'),
            );

            echo json_encode(array('status' => 1, 'msg' => $data));
        }
    }

    public function send_birthday() {
        
        $this->form_validation->set_error_delimiters('<li>', '</li>');
        $this->form_validation->set_rules('user[]', $this->lang->line('recipient'), 'required');
        $this->form_validation->set_rules('birthday_title', $this->lang->line('title'), 'required');
        $this->form_validation->set_rules('birthday_message', $this->lang->line('message'), 'required');
        $this->form_validation->set_rules('birthday_send_by', $this->lang->line('send_through'), 'required');
        if ($this->form_validation->run()) {
            $user_array = array();

            $sms_mail = $this->input->post('birthday_send_by');
            if ($sms_mail == "sms") {
                $send_sms = 1;
                $send_mail = 0;
            } else {
                $send_sms = 0;
                $send_mail = 1;
            }
            $message = $this->input->post('birthday_message');
            $message_title = $this->input->post('birthday_title');
            $data = array(
                'is_group' => 1,
                'title' => $message_title,
                'message' => $message,
                  'template_id'=>$this->input->post('template_id'),
              
                'send_mail' => $send_mail,
                'send_sms' => $send_sms,
                'group_list' => json_encode(array()),
            );
            // $this->messages_model->add($data);

            $userlisting = $this->input->post('user[]');

            foreach ($userlisting as $users_key => $users_value) {
                $array = array(
                    'email' => $users_value,
                    'mobileno' => $users_value,
                );
                $user_array[] = $array;
            }

            if (!empty($user_array)) {
                if ($send_mail) {
                    if (!empty($this->mail_config)) {
                        foreach ($user_array as $user_mail_key => $user_mail_value) {
                            if ($user_mail_value['email'] != "") {
                                $this->mailer->send_mail($user_mail_value['email'], $message_title, $message, $_FILES);
                            }
                        }
                    }
                }
                if ($send_sms) {
                    foreach ($user_array as $user_mail_key => $user_mail_value) {
                        if ($user_mail_value['mobileno'] != "") {
                                              $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
          
                        }
                    }
                }
            }

            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        } else {

            $data = array(
                'birthday_title' => form_error('birthday_title'),
                'birthday_message' => form_error('birthday_message'),
                'birthday_send_by' => form_error('birthday_send_by'),
                'user[]' => form_error('user[]'),
            );

            echo json_encode(array('status' => 1, 'msg' => $data));
        }
    }

    public function send_group() {
        $this->form_validation->set_error_delimiters('<li>', '</li>');
        $this->form_validation->set_rules('group_title', $this->lang->line('title'), 'required');
        $this->form_validation->set_rules('group_message', $this->lang->line('message'), 'required');
        $this->form_validation->set_rules('user[]', $this->lang->line('message') . " " . $this->lang->line('to'), 'required');
        $this->form_validation->set_rules('group_send_by', $this->lang->line('send_through'), 'required');
        if ($this->form_validation->run()) {
            $user_array = array();

            $sms_mail = $this->input->post('group_send_by');
            if ($sms_mail == "sms") {
                $send_sms = 1;
                $send_mail = 0;
            } else {
                $send_sms = 0;
                $send_mail = 1;
            }
            $message = $this->input->post('group_message');
            $message_title = $this->input->post('group_title');
            
            $data = array(
                'is_group'    => 1,
                'title'       => $message_title,
                'message'     => $message,
                'template_id' => $this->input->post('template_id'),
                'send_mail'   => $send_mail,
                'send_sms'    => $send_sms,
                'group_list'  => json_encode(array()),
                'created_at'  => date('Y-m-d H:i:s'),
            );

            $this->messages_model->add($data);

            $userlisting = $this->input->post('user[]');
            foreach ($userlisting as $users_key => $users_value) {
                if ($users_value == "student") {
                    $student_array = $this->student_model->get();
                    if (!empty($student_array)) {
                        foreach ($student_array as $student_key => $student_value) {

                            $array = array(
                                'user_id' => $student_value['id'],
                                'email' => $student_value['email'],
                                'mobileno' => $student_value['mobileno'],
                            );
                            $user_array[] = $array;
                        }
                    }
                } else if ($users_value == "parent") {
                    $parent_array = $this->student_model->get();
                    if (!empty($parent_array)) {
                        foreach ($parent_array as $parent_key => $parent_value) {
                            $array = array(
                                'user_id' => $parent_value['id'],
                                'email' => $parent_value['guardian_email'],
                                'mobileno' => $parent_value['guardian_phone'],
                            );
                            $user_array[] = $array;
                        }
                    }
                } else if (is_numeric($users_value)) {

                    $staff = $this->staff_model->getEmployeeByRoleID($users_value);
                    if (!empty($staff)) {
                        foreach ($staff as $staff_key => $staff_value) {
                            $array = array(
                                'user_id' => $staff_value['id'],
                                'email' => $staff_value['email'],
                                'mobileno' => $staff_value['contact_no'],
                            );
                            $user_array[] = $array;
                        }
                    }
                }
            }

            if (!empty($user_array)) {
                if ($send_mail) {
                    if (!empty($this->mail_config)) {
                        foreach ($user_array as $user_mail_key => $user_mail_value) {
                            if ($user_mail_value['email'] != "") {
                                $this->mailer->send_mail($user_mail_value['email'], $message_title, $message, $_FILES);
                            }
                        }
                    }
                }
                if ($send_sms) {
                    foreach ($user_array as $user_mail_key => $user_mail_value) {
                        if ($user_mail_value['mobileno'] != "") {
                                    $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                        }
                    }
                }
            }

            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        } else {

            $data = array(
                'group_title' => form_error('group_title'),
                'group_message' => form_error('group_message'),
                'group_send_by' => form_error('group_send_by'),
                'user[]' => form_error('user[]'),
            );

            echo json_encode(array('status' => 1, 'msg' => $data));
        }
    }

    public function send_login_to_whatsapp()
    {
        
        $this->form_validation->set_error_delimiters('<li>', '</li>');
     
        $this->form_validation->set_rules('stud_ids', 'Student id', 'required');


        /*

        if ($this->form_validation->run() === FALSE) {

            echo json_encode(array('status' => 1, 'msg' => 'Student ID required.'));exit();
        }

        */


        $stud_ids = $this->input->post('stud_ids');

        $students = $this->student_model->get_student_login($stud_ids);

        $db2con = $this->load->database('u997020467_dialerp', TRUE);

        $loginDetailTemplate = $this->notification_model->getTemplateMessageById(5);

        foreach ($students as $student) {
            
            $studentData = array(
                'display_name' => $student['firstname'],
                'url'          => site_url('site/userlogin'),
                'username'     => $student['username'],
                'password'     => $student['password']
            );

            $txtMessage = $this->notification_model->generateTemplateMessage($studentData, $loginDetailTemplate);

            $insert_data = array(
                'school_id'         => $_SESSION['school_id'],
                'mobileno'          => '91' . $student['mobileno'],
                'message'           => $txtMessage,
                'whatsapp_appkey'   => $this->smsconfig_detail[0]->wa_instance_id,
                'whatsapp_authkey'  => $this->smsconfig_detail[0]->wa_access_token,
                'sent_time'         => date('Y-m-d H:i:s', strtotime('+10 seconds')),
                'scheduled_time'    => date('Y-m-d H:i:s', strtotime('+10 seconds'))
            );

            $db2con->insert('schedule', $insert_data);
        }

        
        echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
    }


    public function send_group_sms() {

        $this->form_validation->set_error_delimiters('<li>', '</li>');
        $this->form_validation->set_rules('group_title', $this->lang->line('title'), 'required');
        $this->form_validation->set_rules('group_message', $this->lang->line('message'), 'required');
        $this->form_validation->set_rules('user[]', $this->lang->line('message') . " " . $this->lang->line('to'), 'required');
        $this->form_validation->set_rules('group_send_by[]', $this->lang->line('send_through'), 'required');
        
        if ($this->form_validation->run()) {
            
            $user_array = array();

            $sms_mail = $this->input->post('group_send_by');

            $message = $this->input->post('group_message');
            
            $message_title = $this->input->post('group_title');

            $temp_id = $this->input->post('template_id'); //added on 10/01/26
            
            $data = array(
                'is_group'    => 1,
                'title'       => $message_title,
                'message'     => $message,
                'template_id' => $this->input->post('template_id'),
                'send_mail'   => 0,
                'send_sms'    => 1,
                'group_list'  => json_encode(array()),
                'created_at'  => date('Y-m-d H:i:s'),
            );

            $this->messages_model->add($data);

            $userlisting = $this->input->post('user[]');
            
            foreach ($userlisting as $users_key => $users_value) {
                
                if ($users_value == "student") {
                    
                    $student_array = $this->student_model->get();

                    if (!empty($student_array)) {
                        
                        foreach ($student_array as $student_key => $student_value) {

                            $array = array(
                                'user_id'  => $student_value['id'],
                                'email'    => $student_value['email'],
                                'mobileno' => $student_value['mobileno'],
                                'app_key'  => $student_value['app_key'],
                            );

                            $user_array[] = $array;
                        }
                    }

                } else if ($users_value == "parent") {
                    
                    $parent_array = $this->student_model->get();
                    
                    if (!empty($parent_array)) {
                        
                        foreach ($parent_array as $parent_key => $parent_value) {
                            
                            $array = array(
                                'user_id'  => $parent_value['id'],
                                'email'    => $parent_value['guardian_email'],
                                'mobileno' => $parent_value['guardian_phone'],
                                'app_key'  => $parent_value['parent_app_key'],
                            );
                            
                            $user_array[] = $array;
                        }
                    }
                
                } else if (is_numeric($users_value)) {

                    $staff = $this->staff_model->getEmployeeByRoleID($users_value);
                    
                    if (!empty($staff)) {
                        
                        foreach ($staff as $staff_key => $staff_value) {
                            
                            $array = array(
                                'user_id'  => $staff_value['id'],
                                'email'    => $staff_value['email'],
                                'mobileno' => $staff_value['contact_no'],
                            );

                            $user_array[] = $array;
                        }
                    }
                }
            }

            if (!empty($user_array)) {

            	$scheduled_time = date('Y-m-d H:i:s', strtotime('+10 seconds'));

                foreach ($user_array as $user_mail_key => $user_mail_value) {

                	$scheduled_time = date('Y-m-d H:i:s', strtotime($scheduled_time . ' +10 seconds'));
                    
                    if (in_array("sms", $sms_mail)) {
                        
                        if ($user_mail_value['mobileno'] != "") {
                            
                            $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                        }
                    }

                    if (in_array("push", $sms_mail)) {

                        // send push notification

                        $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
                        
                        $push_array = array(
                            'title' => $message_title,
                            'body' => $message,
                        );
                        
                        if ($user_mail_value['app_key'] != "") {
                            
                            $this->pushnotification->sendPushNotification($user_mail_value['app_key'],$push_array,"mail_sms",$API_ACCESS_KEY);
                        }

                        // send push notification
                    }

                    if (in_array("whatsapp", $sms_mail)) {

                        if (!empty($user_mail_value['mobileno'])) {

                            /*
                            
                            $post_data = array(
                                "number"       => "91".$user_mail_value['mobileno'],
                                "type"         => "text",
                                "message"      => $message,
                                "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                                "access_token" => $this->smsconfig_detail[0]->wa_access_token
                            );
                            
                            */


                            // new connection

                            $db2con = $this->load->database('u997020467_dialerp', TRUE);

                            $insert_data = array(
                                        'school_id'        => $_SESSION['school_id'],
                                        'mobileno'         => '91'.$user_mail_value['mobileno'],
                                        'message'          => $message,
                                        'whatsapp_appkey' => $this->smsconfig_detail[0]->wa_instance_id,
                                        'whatsapp_authkey'  => $this->smsconfig_detail[0]->wa_access_token,
                                        'sent_time'        => date('Y-m-d H:i:s', strtotime('+10 seconds')),
                                        'scheduled_time'   => $scheduled_time
                                        
                                    );

                            $db2con->insert('schedule', $insert_data);

                            //$this->pushnotification->sendWhatsappMessage($post_data);
                            //send whatsapp message
                        }
                    }
                    //added on 10/01/26
                    if (in_array("meta", $sms_mail)) {
                        
                        $tempMetaData = $this->notification_model->getMessageTemplateDataById($temp_id);
                        // print_r($tempMetaData);exit;
                                
                        if (!empty($user_mail_value['mobileno'])) {
                                         $metaData = array(
                        "mobileno"          => $user_mail_value['mobileno'],
                        "url"  => $this->smsconfig_detail[0]->meta_api_url,
                        "user"  => $this->smsconfig_detail[0]->meta_username,
                        "pass"  => $this->smsconfig_detail[0]->meta_password,
                        "sender"  => $this->smsconfig_detail[0]->meta_sendername,
                        'temp_header'  => $tempMetaData->temp_header,
                        'priority'  => $tempMetaData->priority,
                        'stype'  => $tempMetaData->stype,
                        'variable_1' => $tempMetaData->variable_1,
                        'variable_2' => $tempMetaData->variable_2,
                        'variable_3' => $tempMetaData->variable_3,
                        'variable_4' => $tempMetaData->variable_4,
                        'variable_5' => $tempMetaData->variable_5,
                        'variable_6' => $tempMetaData->variable_6,
                    );
                        
                        $res = $this->pushnotification->sendMetaMessage($metaData);
                        // print_r($res);exit;
                            }
                }
                //end
                }
            }

            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        
        } else {

            $data = array(
                'group_title'     => form_error('group_title'),
                'group_send_by[]' => form_error('group_send_by[]'),
                'group_message'   => form_error('group_message'),
                'user[]'          => form_error('user[]'),
            );

            echo json_encode(array('status' => 1, 'msg' => $data));
        }
    }

    public function send_fees_sms() {

       
            $user_array = array();

            $td = $this->db->get_where('message_template',['temp_id' => $this->input->post('template_id')]);
            $tdt = $td->row_array();
            $message = $tdt['template'];

            $data = array(
                'is_group' => 0,
                'title' => $tdt['temp_name'],
                'message' => $tdt['template'],
                'template_id'=>$this->input->post('template_id'),
              
                'send_mail' => 0,
                'send_sms' => 1,
                'group_list' => json_encode(array()),
                'created_at' => date('Y-m-d H:i:s'),
            );
            $this->messages_model->add($data);

            $userlisting = $this->input->post('stud_ids[]');
            foreach ($userlisting as $stud) {

                // stud due total fees.

                $student_due_fee = $this->studentfeemaster_model->getStudentFees($stud);


       
                                    $total_amount = 0;
                                    $total_deposite_amount = 0; 
                                    $total_fine_amount = 0;
                                    $total_fees_fine_amount = 0;
                              
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;

                                    foreach ($student_due_fee as $key => $fee) {

                                        foreach ($fee->fees as $fee_key => $fee_value) {
                                            $fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
                                            $fees_fine_amount = 0;
                                            if (!empty($fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    if(!$fee_deposits_value->accepted){
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                              }
                                            }
                                            if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != NULL) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) {
                                                $fees_fine_amount=$fee_value->fine_amount;
                                                $total_fees_fine_amount=$total_fees_fine_amount+$fee_value->fine_amount;
                                           }

                                            $total_amount = $total_amount + $fee_value->amount;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                            
                                    }
                                }
                                   
                    //echo $total_balance_amount;


                // end total fees code

            $ar  = array('id' => $stud  );

            $q = $this->db->get_where('students', $ar );

            $student_value = $q->row_array();



            $array = array(
                'user_id' => $student_value['id'],
                'email' => $student_value['email'],
                'mobileno' => $student_value['mobileno'],
                'app_key' => $student_value['app_key'],
            );
            
            $user_array[] = $array;
                        
        }
        
        if (!empty($user_array)) {

            foreach ($user_array as $user_mail_key => $user_mail_value) {
                        
                if ($user_mail_value['mobileno'] != "") {
                    
                    $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                }
                
                $push_array = array('title' => $message_title,'body' => $message);
                        
                if ($user_mail_value['app_key'] != "") {

                    //send push notification

                    $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');

                    $this->pushnotification->sendPushNotification($user_mail_value['app_key'], $push_array, 'mail_sms', $API_ACCESS_KEY);

                    //send push notification
                    
                    //$this->pushnotification->send($user_mail_value['app_key'], $push_array, "mail_sms");
                }
                    
            }
        }

        echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
    
    }

    public function send_sms_fee_reminder(){

        $userlisting = $this->input->post('stud_ids[]');
        
        foreach ($userlisting as $stud) {

            // stud due total fees.

            $student_sessionID = $this->student_model->getStudentSessionID($stud);

            $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_sessionID);

            $total_amount = $total_deposite_amount = $total_fine_amount = $total_fees_fine_amount = $total_discount_amount = $total_balance_amount = $alot_fee_discount = $fee_group_due_date = 0;

            foreach ($student_due_fee as $key => $fee) {

                $fee_group_due_date = date('d M Y',strtotime($fee_group_due_date));

                foreach ($fee->fees as $fee_key => $fee_value) {

                    $fee_paid = $fee_discount = $fee_fine = $fees_fine_amount = 0;

                    if (!empty($fee_value->amount_detail)) {
                        
                        $fee_deposits = json_decode(($fee_value->amount_detail));

                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                            
                            if(!$fee_deposits_value->accepted){
                                
                                $fee_paid     = $fee_paid + $fee_deposits_value->amount;
                                $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                $fee_fine     = $fee_fine + $fee_deposits_value->amount_fine;
                            }
                        }
                    }
                    
                    if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != NULL) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) {
                        
                        $fees_fine_amount = $fee_value->fine_amount;
                        $total_fees_fine_amount = $total_fees_fine_amount + $fee_value->fine_amount;
                    }

                    $total_amount          = $total_amount + $fee_value->amount;
                    $total_discount_amount = $total_discount_amount + $fee_discount;
                    $total_deposite_amount = $total_deposite_amount + $fee_paid;
                    $total_fine_amount     = $total_fine_amount + $fee_fine;
                    $feetype_balance       = $fee_value->amount - ($fee_paid + $fee_discount);
                    $total_balance_amount  = $total_balance_amount + $feetype_balance;
                                            
                }
        
            }
                    
            //echo $total_balance_amount;

            // end total fees code

            $ar  = array('id' => $stud  );

            $q = $this->db->get_where('students', $ar );

            $student_value = $q->row_array();

            if ($total_balance_amount != 0) {
                
                $array = array(
                    'firstname'             => $student_value['firstname'],
                    'email'                 => $student_value['email'],
                    'mobileno'              => $parent_detail[0]['tel_number'],
                    'parent_app_key'        => $student_value['parent_app_key'],
                    'total_due_amount'      => $total_balance_amount,
                    'total_deposite_amount' => $total_deposite_amount,
                    'total_amount'          => $total_amount,
                );
                
                $user_array[] = $array;
            }
                        
        }
        
        if (!empty($user_array)) {

            foreach($user_array as $user_mail_key => $user_mail_value) {

                $feeReminderTemplate = $this->notification_model->getTemplateMessageById(7);

                $studentData = array(
                                    "firstname"      => $user_mail_value['firstname'],
                                    "deposit_amount" => $user_mail_value['total_deposite_amount'],
                                    "fee_amount"     => $user_mail_value['total_amount'],
                                    "due_amount"     => $user_mail_value['total_due_amount'],
                                    "due_date"       => $fee_group_due_date,
                                    "fee_type"       => "Due Fee Reminder"
                                );

                $messageBody = $this->notification_model->generateTemplateMessage($studentData,$feeReminderTemplate);

                $messageData = ['title' => 'Fee Due Reminder','body'  => $messageBody];

                if (!empty($user_mail_value['parent_app_key'])) {

                    $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');

                    $this->pushnotification->sendPushNotification($user_mail_value['parent_app_key'], $messageData, 'mail_sms', $API_ACCESS_KEY);
                }
                    
            }
        }

        echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));

    }

    public function send_sms_fee_reminder_whatsapp() {

      $stud_ids   = $this->input->post('stud_ids');
$studentFee = $this->input->post('studentFee');

if (empty($stud_ids)) {
    echo json_encode(['status' => 0, 'msg' => 'No students selected']);
    return;
}

        $user_array = [];
        foreach ($studentDataPost as $studRow) {
            $stud = $studRow['id'];
            $head_due = $studRow['head_due'];

            $student_sessionID = $this->student_model->getStudentSessionID($stud);
            $student_due_fee   = $this->studentfeemaster_model->getStudentFees($student_sessionID);

            $total_amount = $total_deposite_amount = $total_discount_amount = $total_balance_amount = 0;
            foreach ($student_due_fee as $fee) {
                foreach ($fee->fees as $fee_value) {
                    $fee_paid = $fee_discount = 0;

                    if (!empty($fee_value->amount_detail)) {
                        $fee_deposits = json_decode($fee_value->amount_detail);
                        foreach ($fee_deposits as $deposit) {
                            if (!$deposit->accepted) {
                                $fee_paid     += $deposit->amount;
                                $fee_discount += $deposit->amount_discount;
                            }
                        }
                    }
                    $total_amount          += $fee_value->amount;
                    $total_discount_amount += $fee_discount;
                    $total_deposite_amount += $fee_paid;
                    $feetype_balance        = $fee_value->amount - ($fee_paid + $fee_discount);
                    $total_balance_amount  += $feetype_balance;
                }
            }

            $student_value = $this->db->get_where('students', ['id' => $stud])->row_array();

            if ($total_balance_amount != 0) {
                $array = array(
                    'id'                    => $student_value['id'],
                    'firstname'             => $student_value['firstname'],
                    'email'                 => $student_value['email'],
                    'mobileno'              => $student_value['mobileno'],
                    'parent_app_key'        => $student_value['parent_app_key'],
                    'total_due_amount'      => $total_balance_amount,
                    'total_deposite_amount' => $total_deposite_amount,
                    'total_amount'          => $total_amount,
                    'head_due'              => $head_due // <-- add head_due from checkbox
                );
                $user_array[] = $array;
            }
        }

        if (!empty($user_array)) {
            $scheduled_time = date('Y-m-d H:i:s', strtotime('+10 seconds'));

            foreach ($user_array as $user_mail_value) {
                $scheduled_time = date('Y-m-d H:i:s', strtotime($scheduled_time . ' +10 seconds'));

                $feeReminderTemplate = $this->notification_model->getTemplateMessageById(7);

                $studentData = array(
                    "firstname"      => $user_mail_value['firstname'],
                    "deposit_amount" => $user_mail_value['total_deposite_amount'],
                    "fee_amount"     => $user_mail_value['total_amount'],
                    "due_amount"     => $user_mail_value['total_due_amount'],
                    "head_due"       => $user_mail_value['head_due'], // <-- add to template
                    "fee_type"       => "Due Fee Reminder"
                );

                $messageBody = $this->notification_model->generateTemplateMessage($studentData, $feeReminderTemplate);

                $messageData = array('title' => 'Fee Due Reminder','body' => $messageBody);

                if (!empty($user_mail_value['mobileno'])) {
                    $db2con = $this->load->database('u997020467_dialerp', TRUE);

                    $insert_data = array(
                        "school_id"         => $_SESSION['school_id'],
                        "mobileno"          => "91".$user_mail_value['mobileno'],
                        "message"           => $messageBody,
                        "whatsapp_authkey"  => $this->smsconfig_detail[0]->wa_access_token,
                        "whatsapp_appkey"   => $this->smsconfig_detail[0]->wa_instance_id,
                        'sent_time'         => date('Y-m-d H:i:s', strtotime('+10 seconds')),
                        'scheduled_time'    => $scheduled_time
                    );

                    $db2con->insert('schedule', $insert_data);
                }
            }
        }
        echo json_encode([
            'status' => 1,
            'msg'    => $this->lang->line('message_sent_successfully')
        ]);
    }

    public function send_sms_fee_reminder_meta() {

//adding data to send meta whatsapp reminder 07-07-26
        // $studentDataPost = $this->input->post('stud_data'); // <-- receive both id & head_due

        // if (empty($studentDataPost)) {
        //     echo json_encode(['status' => 0, 'msg' => 'No students selected']);
        //     return;
        // }
       $stud_ids   = $this->input->post('stud_ids');
$studentFee = $this->input->post('studentFee');

if (empty($stud_ids)) {
    echo json_encode(['status' => 0, 'msg' => 'No students selected']);
    return;
}

$studentDataPost = [];

foreach ($stud_ids as $stud) {

    $studentDataPost[] = [
        'id'       => $stud,
        'head_due' => isset($studentFee[$stud]) ? $studentFee[$stud] : ''
    ];
}
//end

        $user_array = [];
        foreach ($studentDataPost as $studRow) {
            $stud = $studRow['id'];
            $head_due = $studRow['head_due'];

            $student_sessionID = $this->student_model->getStudentSessionID($stud);
            $student_due_fee   = $this->studentfeemaster_model->getStudentFees($student_sessionID);
            
            $total_amount = $total_deposite_amount = $total_discount_amount = $total_balance_amount = 0;
            foreach ($student_due_fee as $fee) {
                foreach ($fee->fees as $fee_value) {
                    $fee_paid = $fee_discount = 0;

                    if (!empty($fee_value->amount_detail)) {
                        $fee_deposits = json_decode($fee_value->amount_detail);
                        foreach ($fee_deposits as $deposit) {
                            if (!$deposit->accepted) {
                                $fee_paid     += $deposit->amount;
                                $fee_discount += $deposit->amount_discount;
                            }
                        }
                    }
                    $total_amount          += $fee_value->amount;
                    $total_discount_amount += $fee_discount;
                    $total_deposite_amount += $fee_paid;
                    $feetype_balance        = $fee_value->amount - ($fee_paid + $fee_discount);
                    $total_balance_amount  += $feetype_balance;
                }
            }

            $student_value = $this->db->get_where('students', ['id' => $stud])->row_array();

            if ($total_balance_amount != 0) {
                $array = array(
                    'id'                    => $student_value['id'],
                    'firstname'             => $student_value['firstname'],
                    'email'                 => $student_value['email'],
                    'mobileno'              => $student_value['mobileno'],
                    'parent_app_key'        => $student_value['parent_app_key'],
                    'total_due_amount'      => $total_balance_amount,
                    'total_deposite_amount' => $total_deposite_amount,
                    'total_amount'          => $total_amount,
                    'head_due'              => $head_due // <-- add head_due from checkbox
                );
                $user_array[] = $array;
            }
        }

        if (!empty($user_array)) {

            foreach ($user_array as $user_mail_value) {

                $firstname = $user_mail_value['firstname'];
                $deposit_amount = $user_mail_value['total_deposite_amount'];
                $fee_amount    = $user_mail_value['total_amount'];
                $due_amount     = $user_mail_value['total_due_amount'];
                $head_due      = $user_mail_value['head_due'];  
                $fee_type       = "Due Fee Reminder";

                $variable_array = ['{{firstname}}' => $firstname, '{{deposit_amount}}' => $deposit_amount, '{{fee_amount}}' => $fee_amount, '{{due_amount}}' => $due_amount, '{{head_due}}' => $head_due, '{{fee_type}}' => $fee_type, '{{due_date}}' => date('Y-m-d') ];

                        $tempMetaData = $this->notification_model->getTemplateMetaDataById(7);
                                
                        if (!empty($user_mail_value['mobileno'])) {
                                         $metaData = array(
                        "mobileno"          => $user_mail_value['mobileno'],
                        "url"  => $this->smsconfig_detail[0]->meta_api_url,
                        "user"  => $this->smsconfig_detail[0]->meta_username,
                        "pass"  => $this->smsconfig_detail[0]->meta_password,
                        "sender"  => $this->smsconfig_detail[0]->meta_sendername,
                        'temp_header'  => $tempMetaData->temp_header,
                        'priority'  => $tempMetaData->priority,
                        'stype'  => $tempMetaData->stype,
                        'variable_1' => resolveVariable($tempMetaData->variable_1, $variable_array),
                        'variable_2' => resolveVariable($tempMetaData->variable_2, $variable_array),
                        'variable_3' => resolveVariable($tempMetaData->variable_3, $variable_array),
                        'variable_4' => resolveVariable($tempMetaData->variable_4, $variable_array),
                        'variable_5' => resolveVariable($tempMetaData->variable_5, $variable_array),
                        'variable_6' => resolveVariable($tempMetaData->variable_6, $variable_array),
                    );
                    // print_r($metaData);exit;
                        
                        $this->pushnotification->sendMetaMessage($metaData);
                            
                    }
                

               
            }
        }
        echo json_encode([
            'status' => 1,
            'msg'    => $this->lang->line('message_sent_successfully')
        ]);
    }


    public function send_marks_sms() {

       
            $user_array = array();


           $td = $this->db->get_where('message_template',['temp_id' => $this->input->post('template_id')]);
           $tdt = $td->row_array();
                $message = $tdt['template'];

            $data = array(
                'is_group' => 0,
                'title' => $tdt['temp_name'],
                'message' => $tdt['template'],
                'template_id'=>$this->input->post('template_id'),
                'send_mail' => 0,
                'send_sms' => 1,
                'group_list' => json_encode(array()),
                'created_at' => date('Y-m-d H:i:s'),
            );
            $this->messages_model->add($data);

            $userlisting = $this->input->post('stud_ids[]');
            
            foreach ($userlisting as $stud) {

                // stud marks total .

               $p =  array('student_id' => $stud , 'session_id' => $this->setting_model->getCurrentSession() );
                $kt = $this->db->get_where('student_session',$p);
                $kkk = $kt->row_array();

                $total_marks = $kkk['got_marks'];
                $out_of = $kkk['total_marks'];

                // end total marks code

                $ar  = array('id' => $stud  );

                $q = $this->db->get_where('students', $ar );

                $student_value = $q->row_array();

                $array = array(
                                'user_id' => $student_value['id'],
                                'email' => $student_value['email'],
                                'mobileno' => $student_value['mobileno'],
                                'app_key' => $student_value['app_key'],
                            );
                            
                $user_array[] = $array;
                        
            }
        
            if (!empty($user_array)) {

                foreach ($user_array as $user_mail_key => $user_mail_value) {
                        
                    if ($user_mail_value['mobileno'] != "") {
                            
                        $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                    }

                    $push_array = array(
                        'title' => $message_title,
                        'body' => $message,
                    );

                    if ($user_mail_value['app_key'] != "") {

                        //send push notification

                        $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
                            
                        // $fcmToken = $this->stuattendence_model->getStudentDeviceToken($user_mail_value->user_id);

                        // $examResultTemplate = $this->notification_model->getTemplateMessageById(2);

                        // $template_data = array(
                        //                     'student_name' => $student->firstname,
                        //                     'exam_roll_no' => $student->exam_roll_no,
                        //                     'exam'         => $exam_group_id,
                        //                 );

                        // $messageBody = $this->notification_model->generateTemplateMessage($template_data,$examResultTemplate);

                        // $msg = [
                        //         'title' => $message_title,
                        //         'body'  => $message,
                        //     ];

                        $this->pushnotification->sendPushNotification($user_mail_value['app_key'], $push_array, 'Marksheet Summary', $API_ACCESS_KEY);

                        //send push notification

                        //$this->pushnotification->send($user_mail_value['app_key'], $push_array, "mail_sms");
                    }
                    
                }
            }

            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        
    }

    public function send_birthday_sms() {
        
        $this->form_validation->set_error_delimiters('<li>', '</li>');
        $this->form_validation->set_rules('user[]', $this->lang->line('recipient'), 'required');
        $this->form_validation->set_rules('birthday_title', $this->lang->line('title'), 'required');
        $this->form_validation->set_rules('birthday_message', $this->lang->line('message'), 'required');
        $this->form_validation->set_rules('birthday_send_by[]', $this->lang->line('send_through'), 'required');
        
        if ($this->form_validation->run()) {
            $user_array = array();
            $user_push_array = array();

            $sms_mail = $this->input->post('birthday_send_by');

            $message = $this->input->post('birthday_message');
            $message_title = $this->input->post('birthday_title');

            $temp_id = $this->input->post('template_id'); //added on 10/01/26

            $data = array(
                'is_group' => 1,
                'title' => $message_title,
                'message' => $message,
                'send_mail' => 0,
                'send_sms' => 1,
                'group_list' => json_encode(array()),
            );
            // $this->messages_model->add($data);

            $userlisting = $this->input->post('user[]');
            $userpushlisting = $this->input->post('app-key');

            foreach ($userlisting as $users_key => $users_value) {
                $array = array(
                    'email'    => $users_value,
                    'mobileno' => $users_value,
                );
                $user_array[] = $array;
            }

            foreach ($userpushlisting as $user_push_key => $user_push_value) {
                $array = array(
                    'app-key' => $user_push_value,
                );
                $user_push_array[] = $array;
            }

            if (!empty($user_array)) {

                foreach ($user_array as $user_mail_key => $user_mail_value) {
                    if (in_array("sms", $sms_mail)) {
                        if ($user_mail_value['mobileno'] != "" && $user_mail_value['mobileno'] != 0) {
                            
                            $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                        }
                    }
                }
            }

            $scheduled_time = date('Y-m-d H:i:s', strtotime('+10 seconds'));

            if (!empty($user_array)) {

                $scheduled_time = date('Y-m-d H:i:s', strtotime($scheduled_time . ' +10 seconds'));
                
                if (in_array("push", $sms_mail)) {

                    foreach ($user_array as $user_wa_key => $user_wa_value) {

                        // $post_data = array(
                        //         "number"       => "91".$user_wa_value['mobileno'],
                        //         "type"         => "text",
                        //         "message"      => $message,
                        //         "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                        //         "access_token" => $this->smsconfig_detail[0]->wa_access_token
                        //     );

                        //$this->pushnotification->sendWhatsappMessage($post_data);

                        $dbconn2 = $this->load->database('u997020467_dialerp', TRUE);

                        $insert_data = array(
                                        'school_id'        => $_SESSION['school_id'],
                                        'mobileno'         => "91".$user_wa_value['mobileno'],
                                        'message'          => $message,
                                        'whatsapp_appkey'  => $this->smsconfig_detail[0]->wa_instance_id,
                                        'whatsapp_authkey' => $this->smsconfig_detail[0]->wa_access_token,
                                        'sent_time'        => date('Y-m-d H:i:s', strtotime('+10 seconds')),
                                        'scheduled_time'   => $scheduled_time
                                        
                                    );

                        $dbconn2->insert('schedule', $insert_data);
                    }
                
                }

            }


            if (!empty($user_push_array)) {

            	$scheduled_time = date('Y-m-d H:i:s', strtotime('+10 seconds'));

                foreach ($user_push_array as $user_push_sms_key => $user_push_sms_value) {

                	$scheduled_time = date('Y-m-d H:i:s', strtotime($scheduled_time . ' +10 seconds'));
                    
                    if (in_array("push", $sms_mail)) {

                        // send push notification

                        $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
                        
                        $push_array = array(
                            'title' => $message_title,
                            'body' => $message,
                        );
                        
                        if ($user_push_sms_value['app-key'] != "") {
                            
                            $this->pushnotification->sendPushNotification($user_push_sms_value['app-key'],$push_array,"mail_sms",$API_ACCESS_KEY);
                        }

                        // send push notification
                    }

                    if (in_array("whatsapp", $sms_mail)) {

                        if (!empty($user_push_sms_value['mobileno'])) {

                            $db2con = $this->load->database('u997020467_dialerp', TRUE);

                            $insert_data = array(
                                        'school_id'        => $_SESSION['school_id'],
                                        'mobileno'         => '91'.$user_push_sms_value['mobileno'],
                                        'message'          => $message,
                                        'whatsapp_authkey' => $this->smsconfig_detail[0]->wa_instance_id,
                                        'whatsapp_appkey'  => $this->smsconfig_detail[0]->wa_access_token,
                                        'sent_time'        => date('Y-m-d H:i:s', strtotime('+10 seconds')),
                                        'scheduled_time'   => $scheduled_time
                                        
                                    );

                            $db2con->insert('schedule', $insert_data);


                            /*

                            $post_data = array(
                                "number"       => "91".$user_push_sms_value['mobileno'],
                                "type"         => "text",
                                "message"      => $message,
                                "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                                "access_token" => $this->smsconfig_detail[0]->wa_access_token
                            );

                            $this->pushnotification->sendWhatsappMessage($post_data);

                            */
                        }

                        // send push whatsapp
                    }
                    //added on 10/01/26
                    if (in_array("meta", $sms_mail)) {
                        
                        $tempMetaData = $this->notification_model->getMessageTemplateDataById($temp_id);
                        // print_r($tempMetaData);exit;
                                
                        if (!empty($user_push_sms_value['mobileno'])) {
                                         $metaData = array(
                        "mobileno"          => $user_push_sms_value['mobileno'],
                        "url"  => $this->smsconfig_detail[0]->meta_api_url,
                        "user"  => $this->smsconfig_detail[0]->meta_username,
                        "pass"  => $this->smsconfig_detail[0]->meta_password,
                        "sender"  => $this->smsconfig_detail[0]->meta_sendername,
                        'temp_header'  => $tempMetaData->temp_header,
                        'priority'  => $tempMetaData->priority,
                        'stype'  => $tempMetaData->stype,
                        'variable_1' => $tempMetaData->variable_1,
                        'variable_2' => $tempMetaData->variable_2,
                        'variable_3' => $tempMetaData->variable_3,
                        'variable_4' => $tempMetaData->variable_4,
                        'variable_5' => $tempMetaData->variable_5,
                        'variable_6' => $tempMetaData->variable_6,
                    );
                        
                        $res = $this->pushnotification->sendMetaMessage($metaData);
                        // print_r($res);exit;
                            }
                }
                //end
                }
            }

            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        
        } else {

            $data = array(
                'birthday_title' => form_error('birthday_title'),
                'birthday_send_by[]' => form_error('birthday_send_by[]'),
                'birthday_message' => form_error('birthday_message'),
                'user[]' => form_error('user[]'),
            );

            echo json_encode(array('status' => 1, 'msg' => $data));
        }
    }

    public function send_individual_sms() {

        $this->form_validation->set_error_delimiters('<li>', '</li>');
        $this->form_validation->set_rules('individual_title', $this->lang->line('title'), 'required');
        $this->form_validation->set_rules('individual_message', $this->lang->line('message'), 'required');
        $this->form_validation->set_rules('user_list', $this->lang->line('recipient'), 'required');
        $this->form_validation->set_rules('individual_send_by[]', $this->lang->line('send_through'), 'required');
        if ($this->form_validation->run()) {

            $userlisting = json_decode($this->input->post('user_list'));
            $user_array = array();
            foreach ($userlisting as $userlisting_key => $userlisting_value) {
                $array = array(
                    'category' => $userlisting_value[0]->category,
                    'user_id' => $userlisting_value[0]->record_id,
                    'email' => $userlisting_value[0]->email,
                    'guardianEmail' => $userlisting_value[0]->guardianEmail,
                    'mobileno' => $userlisting_value[0]->mobileno,
                    'app_key' => $userlisting_value[0]->app_key,
                );
                $user_array[] = $array;
            }

            $sms_mail = $this->input->post('individual_send_by');

            $message = $this->input->post('individual_message');
            $message_title = $this->input->post('individual_title');

            $temp_id = $this->input->post('template_id'); //added on 10/01/26

            $data = array(
                'is_individual' => 1,
                'title' => $message_title,
                'message' => $message,
                    'template_id'=>$this->input->post('template_id'),
              
                'send_mail' => 0,
                'send_sms' => 1,
                'user_list' => json_encode($user_array),
                'created_at' => date('Y-m-d H:i:s'),
            );

            $this->messages_model->add($data);
            if (!empty($user_array)) {

            	$scheduled_time = date('Y-m-d H:i:s', strtotime('+10 seconds'));

                foreach ($user_array as $user_mail_key => $user_mail_value) {

                	$scheduled_time = date('Y-m-d H:i:s', strtotime($scheduled_time . ' +10 seconds'));
                    
                    if (in_array("sms", $sms_mail)) {

                        if ($user_mail_value['mobileno'] != "") {
                            
                            $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                        }
                    }
                    
                    if (in_array("push", $sms_mail)) {

                        // send push notification

                        $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
                        
                        $push_array = array(
                            'title' => $message_title,
                            'body' => $message,
                        );
                        
                        if ($user_mail_value['app_key'] != "") {
                            
                            $this->pushnotification->sendPushNotification($user_mail_value['app_key'],$push_array,"mail_sms",$API_ACCESS_KEY);
                        }

                        // send push notification
                    }

                    if (in_array("whatsapp", $sms_mail)) {

                        // send whatsapp

                        $dbconn2 = $this->load->database('u997020467_dialerp', TRUE);

                        $insert_data = array(
                                    'school_id'        => $_SESSION['school_id'],
                                    'mobileno'         => '91'.$user_mail_value['mobileno'],
                                    'message'          => $message,
                                    'whatsapp_appkey'  => $this->smsconfig_detail[0]->wa_instance_id,
                                    'whatsapp_authkey' => $this->smsconfig_detail[0]->wa_access_token,
                                    'sent_time'        => date('Y-m-d H:i:s', strtotime('+10 seconds')),
                                    'scheduled_time'   => $scheduled_time
                                    
                                );

                        $dbconn2->insert('schedule', $insert_data);

                        /*

                        if (!empty($user_mail_value['mobileno'])) {

                            $post_data = array(
                                "number"       => "91".$user_mail_value['mobileno'],
                                "type"         => "text",
                                "message"      => $message,
                                "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                                "access_token" => $this->smsconfig_detail[0]->wa_access_token
                            );

                            $this->pushnotification->sendWhatsappMessage($post_data);
                            //send whatsapp message
                        }

                        */

                        // send push whatsapp
                    }
                    ///added on 10/01/26
                     if (in_array("meta", $sms_mail)) {

                        
                        $tempMetaData = $this->notification_model->getMessageTemplateDataById($temp_id);
                        // print_r($user_mail_value['mobileno']);exit;
                                
                        if (!empty($user_mail_value['mobileno'])) {
                                         $metaData = array(
                        "mobileno"          => $user_mail_value['mobileno'],
                        "url"  => $this->smsconfig_detail[0]->meta_api_url,
                        "user"  => $this->smsconfig_detail[0]->meta_username,
                        "pass"  => $this->smsconfig_detail[0]->meta_password,
                        "sender"  => $this->smsconfig_detail[0]->meta_sendername,
                        'temp_header'  => $tempMetaData->temp_header,
                        'priority'  => $tempMetaData->priority,
                        'stype'  => $tempMetaData->stype,
                        'variable_1' => $tempMetaData->variable_1,
                        'variable_2' => $tempMetaData->variable_2,
                        'variable_3' => $tempMetaData->variable_3,
                        'variable_4' => $tempMetaData->variable_4,
                        'variable_5' => $tempMetaData->variable_5,
                        'variable_6' => $tempMetaData->variable_6,
                    );
                        
                        $this->pushnotification->sendMetaMessage($metaData);
                        // print_r($res);exit;
                            }
                }
                //end
                }
            }
            
            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        
        } else {

            $data = array(
                'individual_title' => form_error('individual_title'),
                'individual_send_by[]' => form_error('individual_send_by[]'),
                'individual_message' => form_error('individual_message'),
                'user_list' => form_error('user_list'),
            );

            echo json_encode(array('status' => 1, 'msg' => $data));
        }
    }

    public function send_class_sms() {

        $this->form_validation->set_error_delimiters('<li>', '</li>');

        $this->form_validation->set_rules('class_title', $this->lang->line('title'), 'required');
        $this->form_validation->set_rules('class_message', $this->lang->line('message'), 'required');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required');
        $this->form_validation->set_rules('user[]', $this->lang->line('recipient'), 'required');
        $this->form_validation->set_rules('class_send_by[]', $this->lang->line('send_through'), 'required');
        
        if ($this->form_validation->run()) {

            //echo '<pre>';print_r($this->input->post());exit();

            $sms_mail = $this->input->post('class_send_by');

            $message = $this->input->post('class_message');
            $message_title = $this->input->post('class_title');
            $section = $this->input->post('user');
            $students = $this->input->post('student');
            $class_id = $this->input->post('class_id');

            $temp_id = $this->input->post('template_id'); //added on 10/01/26

            $user_array = array();

            foreach ($students as $key => $studentID) {
                
                $studentlisting = $this->student_model->getStudentDetailByID($studentID);

                if (!empty($studentlisting)) {
                    
                    foreach ($studentlisting as $userlisting_key => $userlisting_value) {
                        
                        $array = array(
                            'user_id'  => $userlisting_value['id'],
                            'email'    => $userlisting_value['email'],
                            'mobileno' => $userlisting_value['mobileno'],
                            'app_key'  => $userlisting_value['app_key'],
                        );
                        
                        $user_array[] = $array;
                    }
                }
            }
            
            // foreach ($section as $section_key => $section_value) {
                
            //     $userlisting = $this->student_model->searchByClassSection($class_id, $section_value);
                
            //     if (!empty($userlisting)) {
                    
            //         foreach ($userlisting as $userlisting_key => $userlisting_value) {
                        
            //             $array = array(
            //                 'user_id'  => $userlisting_value['id'],
            //                 'email'    => $userlisting_value['email'],
            //                 'mobileno' => $userlisting_value['mobileno'],
            //                 'app_key'  => $userlisting_value['app_key'],
            //             );
                        
            //             $user_array[] = $array;
            //         }
            //     }
            // }

            $data = array(
                'is_class'    => 1,
                'title'       => $message_title,
                'message'     => $message,
                'template_id' => $this->input->post('template_id'),
                'send_mail'   => 0,
                'send_sms'    => 1,
                'user_list'   => json_encode($user_array),
                'created_at'  => date('Y-m-d H:i:s'),
            );

            $this->messages_model->add($data);
            
            if (!empty($user_array)) {

            	$scheduled_time = date('Y-m-d H:i:s', strtotime('+10 seconds'));
                $tempMetaData = $this->notification_model->getMessageTemplateDataById($temp_id);

                foreach ($user_array as $user_mail_key => $user_mail_value) {

                	$scheduled_time = date('Y-m-d H:i:s', strtotime($scheduled_time . ' +10 seconds'));
                	// add 5 minutes in every minutes
                    
                    if (in_array("sms", $sms_mail)) {
                        
                        if ($user_mail_value['mobileno'] != "") {
                            $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                        }
                    }

                    if (in_array("push", $sms_mail)) {

                        // send push notification

                        $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
                        
                        $push_array = array(
                            'title' => $message_title,
                            'body' => $message,
                        );
                        
                        if ($user_mail_value['app_key'] != "") {
                            
                            $this->pushnotification->sendPushNotification($user_mail_value['app_key'],$push_array,"mail_sms",$API_ACCESS_KEY);
                        }

                        // send push notification
                    }

                    if (in_array("whatsapp", $sms_mail)) {

                        // send whatsapp

                        if (!empty($user_mail_value['mobileno'])) {


                            $dbconn2 = $this->load->database('u997020467_dialerp', TRUE);

                            $insert_data = array(
                                        'school_id'        => $_SESSION['school_id'],
                                        'mobileno'         => '91'.$user_mail_value['mobileno'],
                                        'message'          => $message,
                                        'whatsapp_appkey'  => $this->smsconfig_detail[0]->wa_instance_id,
                                        'whatsapp_authkey' => $this->smsconfig_detail[0]->wa_access_token,
                                        'sent_time'        => date('Y-m-d H:i:s', strtotime('+10 seconds')),
                                        'scheduled_time'   => $scheduled_time
                                        
                                    );

                            $dbconn2->insert('schedule', $insert_data);

                            /*
                            
                            $post_data = array(
                                "number"       => "91".$user_mail_value['mobileno'],
                                "type"         => "text",
                                "message"      => $message,
                                "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                                "access_token" => $this->smsconfig_detail[0]->wa_access_token
                            );

                            $this->pushnotification->sendWhatsappMessage($post_data);

                            */
                            //send whatsapp message
                        }

                        // send push whatsapp
                    }
                    //added on 10/01/26
                     if (in_array("meta", $sms_mail)) {
                        
                        
                        // print_r($user_mail_value['mobileno']);exit;
                                
                        if (!empty($user_mail_value['mobileno'])) {
                                         $metaData = array(
                        "mobileno"          => $user_mail_value['mobileno'],
                        "url"  => $this->smsconfig_detail[0]->meta_api_url,
                        "user"  => $this->smsconfig_detail[0]->meta_username,
                        "pass"  => $this->smsconfig_detail[0]->meta_password,
                        "sender"  => $this->smsconfig_detail[0]->meta_sendername,
                        'temp_header'  => $tempMetaData->temp_header,
                        'priority'  => $tempMetaData->priority,
                        'stype'  => $tempMetaData->stype,
                        'variable_1' => $tempMetaData->variable_1,
                        'variable_2' => $tempMetaData->variable_2,
                        'variable_3' => $tempMetaData->variable_3,
                        'variable_4' => $tempMetaData->variable_4,
                        'variable_5' => $tempMetaData->variable_5,
                        'variable_6' => $tempMetaData->variable_6,
                    );
                        
                        $this->pushnotification->sendMetaMessage($metaData);
                        // print_r($res);exit;
                            }
                }
                //end
                }
            }

            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        
        } else {

            $data = array(
                'class_title' => form_error('class_title'),
                'class_send_by[]' => form_error('class_send_by[]'),
                'class_message' => form_error('class_message'),
                'class_id' => form_error('class_id'),
                'user[]' => form_error('user[]'),
            );

            echo json_encode(array('status' => 1, 'msg' => $data));
        }
    }

    public function send_class() {

        $this->form_validation->set_error_delimiters('<li>', '</li>');

        $this->form_validation->set_rules('class_title', $this->lang->line('title'), 'required');
        $this->form_validation->set_rules('class_message', $this->lang->line('message'), 'required');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required');
        $this->form_validation->set_rules('user[]', $this->lang->line('recipient'), 'required');
        $this->form_validation->set_rules('class_send_by', $this->lang->line('send_through'), 'required');
        if ($this->form_validation->run()) {

            $sms_mail = $this->input->post('class_send_by');
            if ($sms_mail == "sms") {
                $send_sms = 1;
                $send_mail = 0;
            } else {
                $send_sms = 0;
                $send_mail = 1;
            }
            $message = $this->input->post('class_message');
            $message_title = $this->input->post('class_title');
            $section = $this->input->post('user[]');
            $class_id = $this->input->post('class_id');

            $user_array = array();
            foreach ($section as $section_key => $section_value) {
                $userlisting = $this->student_model->searchByClassSection($class_id, $section_value);
                if (!empty($userlisting)) {
                    foreach ($userlisting as $userlisting_key => $userlisting_value) {
                        $array = array(
                            'user_id' => $userlisting_value['id'],
                            'email' => $userlisting_value['email'],
                            'mobileno' => $userlisting_value['mobileno'],
                        );
                        $user_array[] = $array;
                    }
                }
            }

            $data = array(
                'is_class' => 1,
                'title' => $message_title,
                'message' => $message,
                    'template_id'=>$this->input->post('template_id'),
              
                'send_mail' => $send_mail,
                'send_sms' => $send_sms,
                'user_list' => json_encode($user_array),
                'created_at' => date('Y-m-d H:i:s'),
            );
            $this->messages_model->add($data);
            if (!empty($user_array)) {
                if ($send_mail) {
                    if (!empty($this->mail_config)) {
                        foreach ($user_array as $user_mail_key => $user_mail_value) {
                            if ($user_mail_value['email'] != "") {
                                $this->mailer->send_mail($user_mail_value['email'], $message_title, $message, $_FILES);
                            }
                        }
                    }
                }
                if ($send_sms) {
                    foreach ($user_array as $user_mail_key => $user_mail_value) {
                        if ($user_mail_value['mobileno'] != "") {
                             $this->smsgateway->sendSMStemplate($user_mail_value['mobileno'], "", ($message),$data['template_id']);
                        }
                    }
                }
            }

            echo json_encode(array('status' => 0, 'msg' => $this->lang->line('message_sent_successfully')));
        } else {

            $data = array(
                'class_title' => form_error('class_title'),
                'class_message' => form_error('class_message'),
                'class_id' => form_error('class_id'),
                'class_send_by' => form_error('class_send_by'),
                'user[]' => form_error('user[]'),
            );

            echo json_encode(array('status' => 1, 'msg' => $data));
        }
    }

    public function test_sms() {
        $this->form_validation->set_rules('mobile', $this->lang->line('mobile_number'), 'required');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'mobile' => form_error('mobile'),
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            $this->smsgateway->sendSMStemplate($this->input->post('mobile'), ('Vilsa School SMS Test Successful.'),$data['template_id']);
          
            $array = array('status' => 'success', 'error' => '', 'message' => 'Test SMS Sent Successfully. Please check your mobile if you have received.');
        }
        echo json_encode($array);
    }

}

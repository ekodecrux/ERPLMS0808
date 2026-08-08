<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Notification extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->load->library('pushnotification');
        $this->load->model("notification_model");
        $this->load->model("studentsession_model");

    }

    public function index()
    {

        
        if (!$this->rbac->hasPrivilege('notice_board', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Communicate');
        $this->session->set_userdata('sub_menu', 'notification/index');
        $data['title'] = 'Notifications';

        $notifications = $this->notification_model->get();

        $user_role           = json_decode($this->customlib->getStaffRole());
        $userdata            = $this->customlib->getUserData();
        $role_id             = $userdata["role_id"];
        $user_id             = $userdata["id"];
        $data["user_id"]     = $user_id;
        $notification_status = false;
        
        if (!empty($notifications)) {
            
            foreach ($notifications as $key => $value) {
                
                $created_by_name = $this->notification_model->getcreatedByName($value["created_id"]);
                $roles           = $value["roles"];
                $arr             = explode(",", $roles);
                
                if($notifications[$key]['visible_student']  == 'Yes'){
                    
                    if($notifications[$key]['class_id'] == 10000 ){
                        
                        $notifications[$key]['class'] = "All Class";
                        $notifications[$key]['section'] = "All Section";
                    
                    }else{

                        $c = $this->class_model->get($notifications[$key]['class_id']);
                        $s = $this->section_model->get($notifications[$key]['section_id']);
                           $notifications[$key]['class'] = $c['class'];
                        $notifications[$key]['section'] = $s['section'];
                    }
                }
                
                if ($user_role->name == "Super Admin") {

                    $rname                                            = $this->notification_model->getRole($arr);
                    $data['notificationlist'][$key]                   = $notifications[$key];
                    $data['notificationlist'][$key]["role_name"]      = $rname;
                    $data['notificationlist'][$key]["createdby_name"] = $created_by_name["name"] . " " . $created_by_name["surname"];
                    $notification_status                              = true;
                } elseif ((in_array($role_id, $arr)) && ($value["created_id"] == $user_id)) {

                    $notification_status                              = true;
                    $rname                                            = $this->notification_model->getRole($arr);
                    $data['notificationlist'][$key]                   = $notifications[$key];
                    $data['notificationlist'][$key]["role_name"]      = $rname;
                    $data['notificationlist'][$key]["createdby_name"] = $created_by_name["name"] . " " . $created_by_name["surname"];
                } elseif ((in_array($role_id, $arr)) && (date($this->customlib->getSchoolDateFormat()) >= date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value['publish_date'])))) {

                    $notification_status                              = true;
                    $rname                                            = $this->notification_model->getRole($arr);
                    $data['notificationlist'][$key]                   = $notifications[$key];
                    $data['notificationlist'][$key]["role_name"]      = $rname;
                    $data['notificationlist'][$key]["createdby_name"] = $created_by_name["name"] . " " . $created_by_name["surname"];
                }
            }
        }
        if (!$notification_status) {
            $data['notificationlist'] = array();
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/notification/notificationList', $data);
        $this->load->view('layout/footer', $data);
    }

    // public function add()
    // {
    //     if (!$this->rbac->hasPrivilege('notice_board', 'can_add')) {
    //         access_denied();
    //     }

    //     $this->session->set_userdata('top_menu', 'Communicate');
    //     $this->session->set_userdata('sub_menu', 'notification/add');
    //     $data['title']      = 'Add Notification';
    //     $data['title_list'] = 'Notification List';
    //     $data['roles']      = $this->role_model->get();

    //     $class              = $this->class_model->get();
    //     $data['classlist']  = $class;


    //     $this->form_validation->set_rules('title', $this->lang->line('title'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('message', $this->lang->line('message'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('publish_date', $this->lang->line('publish_date'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('visible[]', $this->lang->line('message_to'), 'trim|required|xss_clean');
        
    //     if ($this->form_validation->run() == false) {

    //     } else {

    //         $userdata    = $this->customlib->getUserData();
    //         $student     = "No";
    //         $staff       = "No";
    //         $parent      = "No";
    //         $staff_roles = array();
    //         $visible     = $this->input->post('visible');
            
    //         foreach ($visible as $key => $value) {

    //             if ($value == "student") {
                    
    //                 $student = "Yes";
                
    //             } else if ($value == "parent") {
                    
    //                 $parent = "Yes";
                
    //             } else if (is_numeric($value)) {

    //                 $staff_roles[] = array('role_id' => $value, 'send_notification_id' => '');
    //                 $staff         = "Yes";
    //             }
    //         }

    //         $class_id = $section_id = null;
            
    //         if($this->input->post('class_id')){
                
    //             $class_id = $this->input->post('class_id');
    //         }

    //         if($this->input->post('section_id')){
                
    //             $section_id = $this->input->post('section_id');
    //         }

    //         if($class_id == '10000'){

    //             $data = array(
    //                 'class_id'        => '10000',
    //                 'section_id'      => '0',
    //                 'message'         => strip_tags( $this->input->post('message') ),
    //                 'title'           => $this->input->post('title'),
    //                 'date'            => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
    //                 'created_by'      => $userdata["user_type"],
    //                 'created_id'      => $this->customlib->getStaffID(),
    //                 'visible_student' => $student,
    //                 'visible_staff'   => $staff,
    //                 'visible_parent'  => $parent,
    //                 'publish_date'    => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('publish_date'))),
    //                 'session_id'      => $this->current_session
    //             );

    //         }else{

    //             $data = array(
    //                 'class_id'        => $class_id,
    //                 'section_id'      => $section_id,
    //                 'message'         => strip_tags( $this->input->post('message') ),
    //                 'title'           => $this->input->post('title'),
    //                 'date'            => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
    //                 'created_by'      => $userdata["user_type"],
    //                 'created_id'      => $this->customlib->getStaffID(),
    //                 'visible_student' => $student,
    //                 'visible_staff'   => $staff,
    //                 'visible_parent'  => $parent,
    //                 'publish_date'    => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('publish_date'))),
    //                 'session_id'      => $this->current_session
    //             );
    //         }

    //         if($class_id == '10000'){
    //             $studentList = $this->studentsession_model->get_Students_By_Class_Section();
    //         }else{
    //             $studentList = $this->studentsession_model->getStudentsByClassSection($class_id,$section_id); 
    //         }

    //         // send push notification

    //         $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');

    //         //$students = $this->student_model->getStudentByClassID($this->input->post('class_id'));

    //         $notificationTemplate = $this->notification_model->getTemplateMessageById(17);

    //         $notificationData = array(
    //                                     'title'          => $this->input->post('title'),
    //                                     'message'        => $this->input->post('message'),
    //                                     'notice_date'    => $this->input->post('date'),
    //                                     'published_date' => $this->input->post('publish_date'),
    //                                 );

    //         $messageBody = $this->notification_model->generateTemplateMessage($notificationData,$notificationTemplate);

    //         foreach ($studentList as $key => $student) {

    //             $messge = ['title' => $this->input->post('title'),'body'  => $messageBody];

    //             if(!empty($student['app_key'])){

    //                 $this->pushnotification->sendPushNotification($student['app_key'], $messge, $this->input->post('title'), $API_ACCESS_KEY);
    //             }

    //             if(!empty($student['parent_app_key'])){

    //                 $this->pushnotification->sendPushNotification($student['parent_app_key'], $messge, $this->input->post('title'), $API_ACCESS_KEY);
    //             }
            
    //         }

    //         // send push notification

    //         $this->notification_model->insertBatch($data, $staff_roles);
            
    //         $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
            
    //         redirect('admin/notification/index');
    //     }

    //     $exam_result      = $this->exam_model->get();
    //     $data['examlist'] = $exam_result;
    //     $this->load->view('layout/header', $data);
    //     $this->load->view('admin/notification/notificationAdd', $data);
    //     $this->load->view('layout/footer', $data);
    // }
    //ADDING DATA FOR MESSAGE UP CODE IS ORIGINAL CODE DOWN CODE IS ADDED ON 07-10
    public function add()
{
    if (!$this->rbac->hasPrivilege('notice_board', 'can_add')) {
        access_denied();
    }

    $this->session->set_userdata('top_menu', 'Communicate');
    $this->session->set_userdata('sub_menu', 'notification/add');
    $data['title']      = 'Add Notification';
    $data['title_list'] = 'Notification List';
    $data['roles']      = $this->role_model->get();

    $class              = $this->class_model->get();
    $data['classlist']  = $class;

    $this->form_validation->set_rules('title', $this->lang->line('title'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('message', $this->lang->line('message'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('publish_date', $this->lang->line('publish_date'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('visible[]', $this->lang->line('message_to'), 'trim|required|xss_clean');

    if ($this->form_validation->run() == false) {
        // Validation failed, just reload view
    } else {
        $userdata    = $this->customlib->getUserData();
        $student     = "No";
        $staff       = "No";
        $parent      = "No";
        $staff_roles = array();
        $visible     = $this->input->post('visible');

        foreach ($visible as $value) {
            if ($value == "student") $student = "Yes";
            else if ($value == "parent") $parent = "Yes";
            else if (is_numeric($value)) {
                $staff_roles[] = array('role_id' => $value, 'send_notification_id' => '');
                $staff = "Yes";
            }
        }

        $class_id   = $this->input->post('class_id') ?? null;
        $section_id = $this->input->post('section_id') ?? null;

        $dataArray = array(
            'class_id'        => $class_id ?? '10000',
            'section_id'      => $section_id ?? 0,
            'message'         => strip_tags($this->input->post('message')),
            'title'           => $this->input->post('title'),
            'date'            => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
            'created_by'      => $userdata["user_type"],
            'created_id'      => $this->customlib->getStaffID(),
            'visible_student' => $student,
            'visible_staff'   => $staff,
            'visible_parent'  => $parent,
            'publish_date'    => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('publish_date'))),
            'session_id'      => $this->current_session
        );

        // Get students
        if ($class_id == '10000') {
            $studentList = $this->studentsession_model->get_Students_By_Class_Section();
        } else {
            $studentList = $this->studentsession_model->getStudentsByClassSection($class_id, $section_id);
        }

        // Send push notification
        $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
        $messageBody = strip_tags($this->input->post('message')); // direct typed message

        foreach ($studentList as $student) {
            $messge = ['title' => $this->input->post('title'), 'body' => $messageBody];

            if (!empty($student['app_key'])) {
                $this->pushnotification->sendPushNotification($student['app_key'], $messge, $this->input->post('title'), $API_ACCESS_KEY);
            }

            if (!empty($student['parent_app_key'])) {
                $this->pushnotification->sendPushNotification($student['parent_app_key'], $messge, $this->input->post('title'), $API_ACCESS_KEY);
            }
        }

        // Insert into DB
        $this->notification_model->insertBatch($dataArray, $staff_roles);

        $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
        redirect('admin/notification/index');
    }

    $exam_result      = $this->exam_model->get();
    $data['examlist'] = $exam_result;
    $this->load->view('layout/header', $data);
    $this->load->view('admin/notification/notificationAdd', $data);
    $this->load->view('layout/footer', $data);
}
//END
    public function edit($id)
    {

        $userdata         = $this->customlib->getUserData();
        $user_id          = $userdata["id"];
        $usernotification = $this->notification_model->get($id);
        if ((!$this->rbac->hasPrivilege('notice_board', 'can_edit'))) {
            if ($usernotification['created_id'] != $user_id) {

                access_denied();
            }
        }
        $data['id']   = $id;
        $notification = $this->notification_model->get($id);

        $data['notification'] = $notification;
        $data['roles']        = $this->role_model->get();
        $data['title']        = 'Edit Notification';
        $data['title_list']   = 'Notification List';

        $class              = $this->class_model->get();
        $data['classlist']  = $class;

        $section              = $this->section_model->get();
        $data['sectionlist']  = $section;

        $this->form_validation->set_rules('title', $this->lang->line('title'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('message', $this->lang->line('message'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('publish_date', $this->lang->line('publish_date'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('visible[]', $this->lang->line('message_to'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

        } else {


             $class_id = NULL;
            if($this->input->post('class_id')){
                $class_id = $this->input->post('class_id');
            }

            $section_id = Null;

             if($this->input->post('section_id')){
                $section_id = $this->input->post('section_id');
            }

            $userdata    = $this->customlib->getUserData();
            $student     = "No";
            $staff       = "No";
            $parent      = "No";
            $prev_roles  = $this->input->post('prev_roles');
            $visible     = $this->input->post('visible');
            $staff_roles = array();
            $inst_staff  = array();
            foreach ($visible as $key => $value) {

                if ($value == "student") {
                    $student = "Yes";
                } else if ($value == "parent") {
                    $parent = "Yes";
                } else if (is_numeric($value)) {
                    $inst_staff[]  = $value;
                    $staff_roles[] = array('role_id' => $value, 'send_notification_id' => '');
                    $staff         = "Yes";
                }
            }

            $to_be_del    = array_diff($prev_roles, $inst_staff);
            $to_be_insert = array_diff($inst_staff, $prev_roles);
            $insert       = array();

            if (!empty($to_be_insert)) {

                foreach ($to_be_insert as $to_insert_key => $to_insert_value) {
                    $insert[] = array('role_id' => $to_insert_value, 'send_notification_id' => '');
                }
            }

            $data = array(
                'id'              => $id,
                'message'         => $this->input->post('message'),
                'title'           => $this->input->post('title'),
                'date'            => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
                'created_by'      => $userdata["user_type"],
                'created_id'      => $this->customlib->getStaffID(),
                'visible_student' => $student,
                'visible_staff'   => $staff,
                'visible_parent'  => $parent,
                'publish_date'    => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('publish_date'))),
                'class_id'        => $class_id,
                'section_id'      => $section_id,
            );
            $this->notification_model->insertBatch($data, $insert, $to_be_del);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/notification/index');
        }
        $exam_result      = $this->exam_model->get();
        $data['examlist'] = $exam_result;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/notification/notificationEdit', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id)
    {
        $userdata         = $this->customlib->getUserData();
        $user_id          = $userdata["id"];
        $usernotification = $this->notification_model->get($id);
        if ((!$this->rbac->hasPrivilege('notice_board', 'can_edit'))) {
            if ($usernotification['created_id'] != $user_id) {

                access_denied();
            }
        }
        $this->notification_model->remove($id);
        redirect('admin/notification');
    }

    public function setting(){
        
        if (!$this->rbac->hasPrivilege('notification_setting', 'can_view')) {
            access_denied();
        }
        
        $this->session->set_userdata('top_menu', 'System Settings');
        $this->session->set_userdata('sub_menu', 'notification/setting');
        
        $data                     = array();
        $data['title']            = 'Email Config List';
        $notificationlist         = $this->notificationsetting_model->get();
        $data['notificationlist'] = $notificationlist;
        
        $this->form_validation->set_rules('email_type', $this->lang->line('email_type'), 'required');
        
        if ($this->input->server('REQUEST_METHOD') == "POST") {

            $ids          = $this->input->post('ids');
            $update_array = array();
            
            foreach ($ids as $id_key => $id_value) {
                
                $array = array(
                                'id'           => $id_value,
                                'is_mail'      => 0,
                                'is_sms'       => 0,
                                'is_whatsapp'  => 0,
                                'is_meta'  => 0,
                            );
                
                $mail         = $this->input->post('mail_' . $id_value);
                $sms          = $this->input->post('sms_' . $id_value);
                $whatsapp     = $this->input->post('whatsapp_' . $id_value);
                $meta     = $this->input->post('meta_' . $id_value);
                $notification = $this->input->post('notification_' . $id_value);
                
                if (isset($mail)) {
                    $array['is_mail'] = $mail;
                }
                
                if (isset($sms)) {
                    $array['is_sms'] = $sms;
                }

                if (isset($whatsapp)) {
                    $array['is_whatsapp'] = $whatsapp;
                }
                if (isset($meta)) {
                    $array['is_meta'] = $meta;
                }
                
                if (isset($notification)) {
                    $array['is_notification'] = $notification;
                } else {
                    $array['is_notification'] = 0;
                }

                $update_array[] = $array;
            }


            $this->notificationsetting_model->updatebatch($update_array);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/notification/setting');
        }

        $data['title'] = 'Email Config List';
        $this->load->view('layout/header', $data);
        $this->load->view('admin/notification/setting', $data);
        $this->load->view('layout/footer', $data);
    }

    public function read()
    {
        $array           = array('status' => "fail", 'msg' => $this->lang->line('somthing_wrong'));
        $notification_id = $this->input->post('notice');
        if ($notification_id != "") {
            $staffid = $this->customlib->getStaffID();
            $data    = $this->notification_model->updateStatusforStaff($notification_id, $staffid);
            $array   = array('status' => "success", 'data' => $data, 'msg' => $this->lang->line('update_message'));
        }

        echo json_encode($array);
    }

    public function gettemplate()
    {

        $id             = $this->input->post('id');
        $data['record'] = $this->notificationsetting_model->get($id);

        $template = $this->load->view('admin/notification/gettemplate', $data, true);
        $response = array('status' => 1, 'template' => $template);
        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }

    public function savetemplate()
    {
        $response = array();
        $this->form_validation->set_rules('temp_id', $this->lang->line('template_id'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('template_message', $this->lang->line('template_message'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'temp_id'          => form_error('temp_id'),
                'template_message' => form_error('template_message'),
            );
            $response = array('status' => 0, 'error' => $data);
        } else {

            $data_update = array(
                'id'       => $this->input->post('temp_id'),
                'template' => $this->input->post('template_message'),
                'template_id' => $this->input->post('template_id'),
                'temp_header'      => $this->input->post('temp_header'),
                            'variable_1'    => $this->input->post('variable_1'),
            'variable_2'    => $this->input->post('variable_2'),
            'variable_3'    => $this->input->post('variable_3'),
            'variable_4'    => $this->input->post('variable_4'),
            'variable_5'    => $this->input->post('variable_5'),
            'variable_6'    => $this->input->post('variable_6'),
            );
            $this->notificationsetting_model->update($data_update);
            $response = array('status' => 1, 'message' => $this->lang->line('update_message'));
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }

}

<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Stuattendence extends Admin_Controller {

    function __construct() {
        parent::__construct();

        $this->config->load("mailsms");
        $this->load->library('mailsmsconf');
        $this->load->library('pushnotification');
        $this->load->library('firebase');
        $this->load->helper('custom_helper');
        $this->firebase->init();
        $this->config_attendance = $this->config->item('attendence');
        $this->load->model("classteacher_model");
        $this->load->model("notification_model");
        $this->load->model("class_model");
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->smsconfig_detail = $this->smsconfig_model->get();
    }

    // function index() {
        
    //     if (!$this->rbac->hasPrivilege('student_attendance', 'can_view')) {
    //         access_denied();
    //     }

    //     $this->session->set_userdata('top_menu', 'Attendance');
    //     $this->session->set_userdata('sub_menu', 'stuattendence/index');
        
    //     $data['title'] = 'Add Fees Type';
    //     $data['title_list'] = 'Fees Type List';
    //     $sch_setting = $this->setting_model->getSchoolDetail();
    //     $data['sch_setting'] = $this->sch_setting_detail;
    //     $class = $this->class_model->get('','yes');
    //     $userdata = $this->customlib->getUserData();
    //     $carray = array();

    //     if (!empty($data["classlist"])) {
            
    //         foreach ($data["classlist"] as $ckey => $cvalue) {

    //             $carray[] = $cvalue["id"];
    //         }
    //     }

    //     $userdata = $this->customlib->getUserData();
    //     $role_id = $userdata["role_id"];
        
    //     /*
        
    //     if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
    //         if ($userdata["class_teacher"] == 'yes') {
    //             $carray = array();
    //             $class = array();
    //            $class = $this->teacher_model->get_daywiseattendanceclass($userdata["id"]);
         
    //         }
    //     }
        
    //     */

    //     $data['class_id'] = "";
    //     $data['section_id'] = "";
    //     $classes = array();
        
    //     $assignteacherlist = $this->class_model->getClassTeacher();

    //     foreach ($assignteacherlist as $key => $value) {
                
    //         $class_id = $value["class_id"];
    //         $section_id = $value["section_id"];
    //         $class_byteacher = $this->classteacher_model->teacherByClassSection($class_id, $section_id);

    //         if (!empty($class_byteacher)) {
                
    //             if(($class_byteacher[0]['id'] == $this->session->userdata['admin']['id'] && ($userdata["role_id"] == 2) || $userdata["role_id"] == 7 || $userdata["role_id"] == 1 || $userdata["role_id"] == 3 || $userdata["role_id"] == 4 || $userdata["role_id"] == 6) ){
                
    //                 $data["tlist"][] = $class_byteacher[0];
                
    //                 $classes[] = array(
    //                                     'id'  => $class_byteacher[0]['class_id'],
    //                                     'class' => $class_byteacher[0]['class']
    //                                 );

    //                 $data['class_id']   = $class_byteacher[0]['class_id'];
    //                 $data['section_id'] = $class_byteacher[0]['section_id'];
               
    //             }

    //         }
    //     }

    //     //echo '<pre>';print_r($classes );die;
    //     //echo '<pre>';print_r($data["tlist"]);
    //     // echo '<pre>a';print_r($data["tlist"] );die;

    //     $data['classlist'] = $this->class_model->getAll();
       
    //     $data['date'] = "";
    //     $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        
    //     if ($this->form_validation->run() == FALSE) {
            
    //         $this->load->view('layout/header', $data);
    //         $this->load->view('admin/stuattendence/attendenceList', $data);
    //         $this->load->view('layout/footer', $data);
        
    //     } else {

    //         $class = $this->input->post('class_id');
    //         $section = $this->input->post('section_id');
    //         $date = $this->input->post('date');
    //         $student_list = $this->stuattendence_model->get();
    //         $data['studentlist'] = $student_list;
    //         $data['class_id'] = $class;
    //         $data['section_id'] = $section;
    //         $data['date'] = $date;
            
    //         $search = $this->input->post('search');
    //         $holiday = $this->input->post('holiday');
            
    //         if ($search == "saveattendence") {
                
    //             $session_ary = $this->input->post('student_session');
    //             $absent_student_list = array();

    //             foreach ($session_ary as $key => $value) {
                    
    //                 $checkForUpdate = $this->input->post('attendendence_id' . $value);

    //                 if ($checkForUpdate != 0) {
                        
    //                     if (isset($holiday)) {
                            
    //                         $arr = array(
    //                             'id' => $checkForUpdate,
    //                             'student_session_id' => $value,
    //                             'attendence_type_id' => 5,
    //                             'remark' => $this->input->post("remark" . $value),
    //                             'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
    //                         );
                        
    //                     } else {
                            
    //                         $arr = array(
    //                             'id' => $checkForUpdate,
    //                             'student_session_id' => $value,
    //                             'attendence_type_id' => $this->input->post('attendencetype' . $value),
    //                             'remark' => $this->input->post("remark" . $value),
    //                             'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
    //                         );
    //                     }
                        
    //                     $insert_id = $this->stuattendence_model->add($arr);
                    
    //                 } else {
                        
    //                     if (isset($holiday)) {
                            
    //                         $arr = array(
    //                             'student_session_id' => $value,
    //                             'attendence_type_id' => 5,
    //                             'remark' => $this->input->post("remark" . $value),
    //                             'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
    //                         );
                        
    //                     } else {

    //                         $arr = array(
    //                             'student_session_id' => $value,
    //                             'attendence_type_id' => $this->input->post('attendencetype' . $value),
    //                             'remark' => $this->input->post("remark" . $value),
    //                             'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
    //                         );
    //                     }
                        
    //                     $insert_id = $this->stuattendence_model->add($arr);
                        
    //                 }

    //                 $absent_config = $this->config_attendance['absent'];
                        
    //                 if ($arr['attendence_type_id'] == $absent_config) 
    //                 {
    //                     $absent_student_list[] = $value;
    //                 }
    //             }    

    //             if (!empty($absent_student_list)) {

    //                 //send push notification

    //                 $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
                    
    //                 $get_student_list = $this->stuattendence_model->getStudentIdBySession($absent_student_list);

    //                 foreach ($get_student_list as $key => $student_data) {
                        
    //                     $students = $this->stuattendence_model->getStudentColumns($student_data['student_id']);

    //                     $absentNotificationTemplate = $this->notification_model->getTemplateMessageById(4);

    //                     foreach ($students as $key => $student) {

    //                         $attendanceData = array(
    //                                     "firstname" => $student['firstname'],
    //                                     "date"      => date('Y-m-d'),
    //                                 );

    //                         $messageBody = $this->notification_model->generateTemplateMessage($attendanceData,$absentNotificationTemplate);

    //                         $message = [
    //                             'title' => 'Absent Notice.',
    //                             'body'  => $messageBody,
    //                         ];

    //                         $this->pushnotification->sendPushNotification($student['app_key'], $message, 'Student Attendance', $API_ACCESS_KEY);

    //                         if (!empty($student['mobileno'])) {

    //                             $post_data = array(
    //                                 "number"       => "91".$student['mobileno'], // Replace with the recipient's phone number
    //                                 "type"         => "text",
    //                                 "message"      => $messageBody,
    //                                 "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id, // Replace with your instance ID
    //                                 "access_token" => $this->smsconfig_detail[0]->wa_access_token
    //                             );

    //                             $this->pushnotification->sendWhatsappMessage($post_data);
    //                             //send whatsapp message
    //                         }
    //                     }
    //                 }            

    //                 //send push notification

    //                 $this->mailsmsconf->mailsms('absent_attendence', $absent_student_list, $date);
    //             }

    //             $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                
    //             redirect('admin/stuattendence/index', 'refresh');
    //         }

    //         $attendencetypes = $this->attendencetype_model->get();
    //         $data['attendencetypeslist'] = $attendencetypes;
    //         $resultlist = $this->stuattendence_model->searchAttendenceClassSection($class, $section, date('Y-m-d', $this->customlib->datetostrtotime($date)));
    //         $data['resultlist'] = $resultlist;

    //         $this->load->view('layout/header', $data);
    //         $this->load->view('admin/stuattendence/attendenceList', $data);
    //         $this->load->view('layout/footer', $data);
    //     }
    // }
     function index() {
        
        if (!$this->rbac->hasPrivilege('student_attendance', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Attendance');
        $this->session->set_userdata('sub_menu', 'stuattendence/index');
        
        $data['title'] = 'Student Attendance';
        $data['title_list'] = 'Attendance List';
        $sch_setting = $this->setting_model->getSchoolDetail();
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['classlist'] = $this->class_model->getAll();
       
        $data['date'] = "";
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == FALSE) {
            
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/attendenceList', $data);
            $this->load->view('layout/footer', $data);
        
        } else {

            $class   = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $date    = $this->input->post('date');
            $student_list = $this->stuattendence_model->get();
            $data['studentlist'] = $student_list;
            $data['class_id'] = $class;
            $data['section_id'] = $section;
            $data['date'] = $date;
            
            $search  = $this->input->post('search');
            $holiday = $this->input->post('holiday');
            
            if ($search == "saveattendence") {
                
                $session_ary = $this->input->post('student_session');
                $absent_student_list = array();
                $late_student_list   = array();

                foreach ($session_ary as $key => $value) {
                    
                    $checkForUpdate = $this->input->post('attendendence_id' . $value);

                    if ($checkForUpdate != 0) {
                        $arr = array(
                            'id'                 => $checkForUpdate,
                            'student_session_id' => $value,
                            'attendence_type_id' => isset($holiday) ? 5 : $this->input->post('attendencetype' . $value),
                            'remark'             => $this->input->post("remark" . $value),
                            'date'               => date('Y-m-d', $this->customlib->datetostrtotime($date))
                        );
                    } else {
                        $arr = array(
                            'student_session_id' => $value,
                            'attendence_type_id' => isset($holiday) ? 5 : $this->input->post('attendencetype' . $value),
                            'remark'             => $this->input->post("remark" . $value),
                            'date'               => date('Y-m-d', $this->customlib->datetostrtotime($date))
                        );
                    }
                    
                    $insert_id = $this->stuattendence_model->add($arr);

                    // classify absent / late
                    if ($arr['attendence_type_id'] == $this->config_attendance['absent']) {
                        $absent_student_list[] = $value;
                    }
                    if ($arr['attendence_type_id'] == $this->config_attendance['late']) {
                        $late_student_list[] = $value;
                    }
                }    

                // --------- ABSENT NOTIFICATION ----------
                if (!empty($absent_student_list)) {
                    $this->_sendAttendanceNotification($absent_student_list, $date, 'absent_attendence', 4, 'Absent Notice');
                }

                // --------- LATE NOTIFICATION ----------
                if (!empty($late_student_list)) {
                    $this->_sendAttendanceNotification($late_student_list, $date, 'late_attendence', 18, 'Late Notice');
                }

                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                redirect('admin/stuattendence/index', 'refresh');
            }

            $attendencetypes = $this->attendencetype_model->get();
            $data['attendencetypeslist'] = $attendencetypes;
            $resultlist = $this->stuattendence_model->searchAttendenceClassSection(
                $class,
                $section,
                date('Y-m-d', $this->customlib->datetostrtotime($date))
            );
            $data['resultlist'] = $resultlist;

            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/attendenceList', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    /**
     * Send Attendance Notifications (Absent / Late)
     */
    private function _sendAttendanceNotification($student_session_list, $date, $template_type, $template_id, $title) {
        $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
        $get_student_list = $this->stuattendence_model->getStudentIdBySession($student_session_list);

        $template = $this->notification_model->getTemplateMessageById($template_id);

$tempMetaData = $this->notification_model->getTemplateMetaDataById($template_id);

        foreach ($get_student_list as $student_data) {
            $students = $this->stuattendence_model->getStudentColumns($student_data['student_id']);

            foreach ($students as $student) {
                $attendanceData = array(
                    "firstname" => $student['firstname'],
                    "lastname"  => $student['lastname'],
                    "date"      => date('Y-m-d'),
                    "class"     => $student['class'],
                    "section"   => $student['section'],
                    "mobileno"  => $student['mobileno'],
                    "email"     => $student['email']
                );

                $messageBody = $this->notification_model->generateTemplateMessage($attendanceData, $template);

                // push notification
                $message = [
                    'title' => $title,
                    'body'  => $messageBody,
                ];
                $this->pushnotification->sendPushNotification($student['app_key'], $message, 'Student Attendance', $API_ACCESS_KEY);

                if (checkNotificationStatus('absent_attendence','is_whatsapp') == 1) {

                // whatsapp
                if (!empty($student['mobileno'])) {
                    $post_data = array(
                        "number"       => "91" . $student['mobileno'],
                        "type"         => "text",
                        "message"      => $messageBody,
                        "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                        "access_token" => $this->smsconfig_detail[0]->wa_access_token
                    );
                    $this->pushnotification->sendWhatsappMessage($post_data);
                }

                }
                //added on 10/01/26
                $firstname = $student['firstname'];
                    $lastname = $student['lastname'];
                    $date = date('d-m-Y');

                     $variable_array = ['{{firstname}}' => $firstname, '{{lastname}}' => $lastname, '{{date}}' => $date, '{{attendanc_type}}' => $attendencetype ];

                    if (checkNotificationStatus('absent_attendence','is_meta') == 1) {
                        
                                
                        if (!empty($student['mobileno'])) {
                                         $metaData = array(
                        "mobileno"          => "91".$student['mobileno'],
                        "url"  => $this->smsconfig_detail[0]->meta_api_url,
                        "temp_header"  => $tempMetaData->temp_header,
                        'variable_1' => resolveVariable($tempMetaData->variable_1, $variable_array),
                        'variable_2' => resolveVariable($tempMetaData->variable_2, $variable_array),
                        'variable_3' => resolveVariable($tempMetaData->variable_3, $variable_array),
                        'variable_4' => resolveVariable($tempMetaData->variable_4, $variable_array),
                        'variable_5' => resolveVariable($tempMetaData->variable_5, $variable_array),
                        'variable_6' => resolveVariable($tempMetaData->variable_6, $variable_array),
                    );
                        
                        $this->pushnotification->sendMetaMessage($metaData);
                }
                }
                //end
            }
        }

        // mailsms system trigger
        $this->mailsmsconf->mailsms($template_type, $student_session_list, $date);
    }

//     function attendencereport() {

//         if (!$this->rbac->hasPrivilege('attendance_by_date', 'can_view')) {
//             access_denied();
//         }

//         $this->session->set_userdata('top_menu', 'Attendance');
//         $this->session->set_userdata('sub_menu', 'stuattendence/attendenceReport');
//         $data['title'] = 'Add Fees Type';
//         $data['title_list'] = 'Fees Type List';
//         $class = $this->class_model->get();
//         $userdata = $this->customlib->getUserData();

//         $role_id = $userdata["role_id"];

// /*
//         if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
//             if ($userdata["class_teacher"] == 'yes') {
//                 $carray = array();
//                 $class = array();
//                 $class = $this->teacher_model->get_daywiseattendanceclass($userdata["id"]);
//             }
//         }
//         */
        
//         $data['class_id'] = "";
//         $data['section_id'] = "";
//          $assignteacherlist = $this->class_model->getClassTeacher();
//             foreach ($assignteacherlist as $key => $value) {
//                 $class_id = $value["class_id"];
//                 $section_id = $value["section_id"];
//                 $class_byteacher=$this->classteacher_model->teacherByClassSection($class_id, $section_id);
//                   if (!empty($class_byteacher)) {
//                     if(($class_byteacher[0]['id']==$this->session->userdata['admin']['id']&&($userdata["role_id"] == 2)||$userdata["role_id"] == 7) ){
//                 $data["tlist"] []= $class_byteacher[0];
//                 $classes[]=array(
//                                'id'=>$class_byteacher[0]['class_id'],
//                                'class'=>$class_byteacher[0]['class']
//                                );
//                 $data['class_id'] = $class_byteacher[0]['class_id'];
//         $data['section_id'] = $class_byteacher[0]['section_id'];
               
//             }}
    
             
//             }
//             $data['classlist'] = $classes;
            
//         $data['date'] = "";
//         $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
//         $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
//         $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');
//         if ($this->form_validation->run() == FALSE) {

//             $this->load->view('layout/header', $data);
//             $this->load->view('admin/stuattendence/attendencereport', $data);
//             $this->load->view('layout/footer', $data);
//         } else {
//             $class = $this->input->post('class_id');
//             $section = $this->input->post('section_id');
//             $date = $this->input->post('date');
//             $student_list = $this->stuattendence_model->get();
//             $data['studentlist'] = $student_list;
//             $data['class_id'] = $class;
//             $data['section_id'] = $section;
//             $data['date'] = $date;
//             $search = $this->input->post('search');
//             if ($search == "saveattendence") {
//                 $session_ary = $this->input->post('student_session');
//                 foreach ($session_ary as $key => $value) {
//                     $checkForUpdate = $this->input->post('attendendence_id' . $value);
//                     if ($checkForUpdate != 0) {
//                         $arr = array(
//                             'id' => $checkForUpdate,
//                             'student_session_id' => $value,
//                             'attendence_type_id' => $this->input->post('attendencetype' . $value),
//                             'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
//                         );
//                         $insert_id = $this->stuattendence_model->add($arr);
//                     } else {
//                         $arr = array(
//                             'student_session_id' => $value,
//                             'attendence_type_id' => $this->input->post('attendencetype' . $value),
//                             'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
//                         );
//                         $insert_id = $this->stuattendence_model->add($arr);
//                     }
//                 }
//             }
//             $attendencetypes = $this->attendencetype_model->get();
//             $data['attendencetypeslist'] = $attendencetypes;

//             //adding data for holiday report first 2 lines are actuall code 508 and 509.

//             // $resultlist = $this->stuattendence_model->searchAttendenceClassSectionPrepare($class, $section, date('Y-m-d', $this->customlib->datetostrtotime($date)));
//             // $data['resultlist'] = $resultlist;




//             $search_date = date('d-m-Y', $this->customlib->datetostrtotime($date));
// $session_id  = $this->setting_model->getCurrentSession();

// // check in off_days table
// $this->db->where('session_id', $session_id);
// $this->db->like('off_date', $search_date);
// $holiday = $this->db->get('off_days')->row();

// if ($holiday) {
//     // force holiday attendance
//     $student_list = $this->student_model->searchByClassSection($class, $section);
//     $holiday_result = array();
//     foreach ($student_list as $student) {
//         $holiday_result[] = array(
//             'student_session_id'  => $student['student_session_id'],
//             'std_id'              => $student['id'],
//             'firstname'           => $student['firstname'],
//             'middlename'          => $student['middlename'],
//             'lastname'            => $student['lastname'],
//             'admission_no'        => $student['admission_no'],
//             'roll_no'             => $student['roll_no'],
//             'date'                => $search_date,
//             'attendence_type_id'  => 5, // Holiday id
//             'remark'              => 'Holiday',
//             'attendence_id'       => 0
//         );
//     }
//     $data['resultlist'] = $holiday_result;
// } else {
//     // normal attendance
//     $resultlist = $this->stuattendence_model->searchAttendenceClassSectionPrepare(
//         $class,
//         $section,
//         date('Y-m-d', $this->customlib->datetostrtotime($date))
//     );
//     $data['resultlist'] = $resultlist;
// }
// //end
//             $data['sch_setting'] =$this->sch_setting_detail;
//             $this->load->view('layout/header', $data);
//             $this->load->view('admin/stuattendence/attendencereport', $data);
//             $this->load->view('layout/footer', $data);
//         }
//     }


//adding data for attendencereport 16-9
public function attendencereport()
{
    if (!$this->rbac->hasPrivilege('attendance_by_date', 'can_view')) {
        access_denied();
    }

    $this->session->set_userdata('top_menu', 'Attendance');
    $this->session->set_userdata('sub_menu', 'stuattendence/attendenceReport');
    $data['title'] = 'Add Fees Type';
    $data['title_list'] = 'Fees Type List';
    $class = $this->class_model->get();
    $userdata = $this->customlib->getUserData();
    $role_id = $userdata["role_id"];

    $data['class_id'] = "";
    $data['section_id'] = "";
    $assignteacherlist = $this->class_model->getClassTeacher();
    $classes = [];
    foreach ($assignteacherlist as $key => $value) {
        $class_id = $value["class_id"];
        $section_id = $value["section_id"];
        $class_byteacher = $this->classteacher_model->teacherByClassSection($class_id, $section_id);
        if (!empty($class_byteacher)) {
            if (($class_byteacher[0]['id'] == $this->session->userdata['admin']['id'] && ($userdata["role_id"] == 2) || $userdata["role_id"] == 7)) {
                $data["tlist"][] = $class_byteacher[0];
                $classes[] = array(
                    'id' => $class_byteacher[0]['class_id'],
                    'class' => $class_byteacher[0]['class']
                );
                $data['class_id'] = $class_byteacher[0]['class_id'];
                $data['section_id'] = $class_byteacher[0]['section_id'];
            }
        }
    }
    $data['classlist'] = $classes;

    $data['date'] = "";
    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('layout/header', $data);
        $this->load->view('admin/stuattendence/attendencereport', $data);
        $this->load->view('layout/footer', $data);
    } else {
        $class = $this->input->post('class_id');
        $section = $this->input->post('section_id');
        $date = $this->input->post('date');
        $student_list = $this->stuattendence_model->get();
        $data['studentlist'] = $student_list;
        $data['class_id'] = $class;
        $data['section_id'] = $section;
        $data['date'] = $date;
        $search = $this->input->post('search');
        if ($search == "saveattendence") {
            $session_ary = $this->input->post('student_session');
            foreach ($session_ary as $key => $value) {
                $checkForUpdate = $this->input->post('attendendence_id' . $value);
                if ($checkForUpdate != 0) {
                    $arr = array(
                        'id' => $checkForUpdate,
                        'student_session_id' => $value,
                        'attendence_type_id' => $this->input->post('attendencetype' . $value),
                        'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
                    );
                    $insert_id = $this->stuattendence_model->add($arr);
                } else {
                    $arr = array(
                        'student_session_id' => $value,
                        'attendence_type_id' => $this->input->post('attendencetype' . $value),
                        'date' => date('Y-m-d', $this->customlib->datetostrtotime($date))
                    );
                    $insert_id = $this->stuattendence_model->add($arr);
                }
            }
        }
        $attendencetypes = $this->attendencetype_model->get();
        $data['attendencetypeslist'] = $attendencetypes;

        // Holiday check logic
        $search_date = date('d-m-Y', $this->customlib->datetostrtotime($date));
        $session_id = $this->setting_model->getCurrentSession();

        // Check in off_days table
        $this->db->where('session_id', $session_id);
        $this->db->where('off_date', date('d-m-Y', $this->customlib->datetostrtotime($date))); // Changed from like to exact match
        $holiday = $this->db->get('off_days')->row();

        if ($holiday) {
            // Force holiday attendance
            $student_list = $this->student_model->searchByClassSection($class, $section);
            $holiday_result = array();
            foreach ($student_list as $student) {
                $holiday_result[] = array(
                    'student_session_id' => $student['student_session_id'],
                    'std_id' => $student['id'],
                    'firstname' => $student['firstname'],
                    'middlename' => $student['middlename'],
                    'lastname' => $student['lastname'],
                    'admission_no' => $student['admission_no'],
                    'roll_no' => $student['roll_no'],
                    'date' => $search_date,
                    'attendence_type_id' => 5, // Holiday id
                    'remark' => '', // Set to empty string to avoid showing in note column
                    'attendence_id' => 0
                );
            }
            $data['resultlist'] = $holiday_result;
        } else {
            // Normal attendance
            $resultlist = $this->stuattendence_model->searchAttendenceClassSectionPrepare(
                $class,
                $section,
                date('Y-m-d', $this->customlib->datetostrtotime($date))
            );
            $data['resultlist'] = $resultlist;
        }

        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/stuattendence/attendencereport', $data);
        $this->load->view('layout/footer', $data);
    }
}
//end

    function classattendencereport() {

        if (!$this->rbac->hasPrivilege('attendance_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/attendance');
        $this->session->set_userdata('subsub_menu', 'Reports/attendance/attendance_report');
        $attendencetypes = $this->attendencetype_model->getAttType();
        $data['attendencetypeslist'] = $attendencetypes;
        $data['title'] = 'Add Fees Type';
        $data['title_list'] = 'Fees Type List';
        $class = $this->class_model->get();
        $userdata = $this->customlib->getUserData();

        $role_id = $userdata["role_id"];


        if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if ($userdata["class_teacher"] == 'yes') {
                $carray = array();
                $class = array();
                $class = $this->teacher_model->get_daywiseattendanceclass($userdata["id"]);
            }
        }
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();

        $data['monthlist'] = $this->customlib->getMonthDropdown();
        $data['yearlist'] = $this->stuattendence_model->attendanceYearCount();
        $data['class_id'] = "";
        $data['section_id'] = "";
        $data['date'] = "";
        $data['month_selected'] = "";
        $data['year_selected'] = "";
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('month', $this->lang->line('month'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/classattendencereport', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $resultlist = array();
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $month = $this->input->post('month');
            $data['class_id'] = $class;
            $data['section_id'] = $section;
            $data['month_selected'] = $month;
            $studentlist = $this->student_model->searchByClassSection($class, $section);
            $session_current = $this->setting_model->getCurrentSessionName();
            $startMonth = $this->setting_model->getStartMonth();
            $centenary = substr($session_current, 0, 2); //2017-18 to 2017
            $year_first_substring = substr($session_current, 2, 2); //2017-18 to 2017
            $year_second_substring = substr($session_current, 5, 2); //2017-18 to 18
            $month_number = date("m", strtotime($month));
            $year = $this->input->post('year');
            $data['year_selected'] = $year;
            if (!empty($year)) {

                $year = $this->input->post("year");
            } else {

                if ($month_number >= $startMonth && $month_number <= 12) {
                    $year = $centenary . $year_first_substring;
                } else {
                    $year = $centenary . $year_second_substring;
                }
            }


            $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_number, $year);
            $attr_result = array();
            $attendence_array = array();
            $student_result = array();
            $data['no_of_days'] = $num_of_days;
            $date_result = array();
              //adding data for month wise report repaced this code with that 16-9
            // for ($i = 1; $i <= $num_of_days; $i++) {
            //     $att_date = $year . "-" . $month_number . "-" . sprintf("%02d", $i);
            //     $attendence_array[] = $att_date;

            //     $res = $this->stuattendence_model->searchAttendenceReport($class, $section, $att_date);
            //     $student_result = $res;
            //     $s = array();
            //     foreach ($res as $result_k => $result_v) {
            //         $s[$result_v['student_session_id']] = $result_v;
            //     }
            //     $date_result[$att_date] = $s;
            // }
          
            for ($i = 1; $i <= $num_of_days; $i++) {
    $att_date = $year . "-" . $month_number . "-" . sprintf("%02d", $i);
    $attendence_array[] = $att_date;

    
                $search_date = date('d-m-Y', strtotime($att_date));
                $holiday = $this->db->where('session_id', $this->setting_model->getCurrentSession())
                                    ->like('off_date', $search_date)
                                    ->get('off_days')
                                    ->row();

                if ($holiday) {
                    $s = array();
                    foreach ($studentlist as $student) {
                        $s[$student['student_session_id']] = array(
                            'student_session_id' => $student['student_session_id'],
                            'std_id'             => $student['id'],
                            'firstname'          => $student['firstname'],
                            'middlename'         => $student['middlename'],
                            'lastname'           => $student['lastname'],
                            'admission_no'       => $student['admission_no'],
                            'roll_no'            => $student['roll_no'],
                            'date'               => $att_date,
                            'attendence_type_id' => 5, // Holiday
                            'remark'             => $holiday->name, // Holiday Name
                            'attendence_id'      => 0
                        );
                    }
                    $date_result[$att_date] = $s;
                } else {
                    $res = $this->stuattendence_model->searchAttendenceReport($class, $section, $att_date);
                    $student_result = $res;
                    $s = array();
                    foreach ($res as $result_k => $result_v) {
                        $s[$result_v['student_session_id']] = $result_v;
                    }
                    $date_result[$att_date] = $s;
    }
}
//end

            $monthAttendance = array();
            foreach ($res as $result_k => $result_v) {


                $date = $year . "-" . $month;
                $newdate = date('Y-m-d', strtotime($date));
                $monthAttendance[] = $this->monthAttendance($newdate, 1, $result_v['student_session_id']);
            }
            $data['monthAttendance'] = $monthAttendance;

            $data['resultlist'] = $date_result;
            $data['attendence_array'] = $attendence_array;
            $data['student_array'] = $student_result;

            $this->load->view('layout/header', $data);
            $this->load->view('admin/stuattendence/classattendencereport', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    function monthAttendance($st_month, $no_of_months, $student_id) {

        $record = array();

        $r = array();
        $month = date('m', strtotime($st_month));
        $year = date('Y', strtotime($st_month));

        foreach ($this->config_attendance as $att_key => $att_value) {

            $s = $this->stuattendence_model->count_attendance_obj($month, $year, $student_id, $att_value);


            $attendance_key = $att_key;


            $r[$attendance_key] = $s;
        }

        $record[$student_id] = $r;

        return $record;
    }

}

?>
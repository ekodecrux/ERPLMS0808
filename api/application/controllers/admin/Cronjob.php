<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Cronjob extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('pushnotification');
        $this->load->model("student_model");
        $this->load->model("notification_model");
        $this->load->model('stuattendence_model');
        $this->load->model('Feegrouptype_model');

        $this->search_type        = $this->config->item('search_type');
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    public function due_fee_before_reminder(){

        $due_fee_records = $this->feegrouptype_model->get_FeeType_Before_DueDate_Reminder();

        if(!empty($due_fee_records)){

            foreach ($due_fee_records as $key => $due_record) {


                // send push notification

                $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');

                $feeDueReminderTemplate = $this->notification_model->getTemplateMessageById(7);

                //$student_session = $this->studentsession_model->searchStudentsBySession( $due_record['student_session_id'] );

                $student_detail = $this->stuattendence_model->getStudentDetailIdBy($due_record['student_id']);

                $studentData = array(
                                        "firstname"  => $student_detail->firstname,
                                        "due_amount" => $due_record['amount'],
                                        "fee_type"   => $due_record['type'],
                                        "due_date"   => $due_record['due_date'],
                                    );

                $messageBody = $this->notification_model->generateTemplateMessage($studentData,$feeDueReminderTemplate);

                $msg = ['title' => 'Fee Reminder','body'  => $messageBody];


                $this->pushnotification->sendPushNotification($due_record['app_key'], $msg, 'Fee Reminder', $API_ACCESS_KEY);

                // send push notification
            }
        
        }else{

            exit('No record found...');
        }

    }

    public function due_fee_after_reminder(){
        
        $due_fee_records = $this->feegrouptype_model->get_FeeType_After_DueDate_Reminder();

        if(!empty($due_fee_records)){

            foreach ($due_fee_records as $key => $due_record) {


                // send push notification

                $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');

                $feeDueReminderTemplate = $this->notification_model->getTemplateMessageById(7);

                //$student_session = $this->studentsession_model->searchStudentsBySession( $due_record['student_session_id'] );

                $student_detail = $this->stuattendence_model->getStudentDetailIdBy($due_record['student_id']);

                $studentData = array(
                                        "firstname"  => $student_detail->firstname,
                                        "due_amount" => $due_record['amount'],
                                        "fee_type"   => $due_record['type'],
                                        "due_date"   => $due_record['due_date'],
                                    );

                $messageBody = $this->notification_model->generateTemplateMessage($studentData,$feeDueReminderTemplate);

                $msg = ['title' => 'Fee Reminder','body'  => $messageBody];


                $this->pushnotification->sendPushNotification($due_record['app_key'], $msg, 'Fee Reminder', $API_ACCESS_KEY);

                // send push notification
            }

        }else{

            exit('No record found....');
        }
    }
}

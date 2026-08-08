<?php

if (!defined('BASEPATH')) {
    
    exit('No direct script access allowed');
}

class Machineattendance extends Public_Controller {

    public function __construct() {
        
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->smsconfig_detail = $this->smsconfig_model->get();
        $this->load->database();
    }


    public function cronjob_data_sync() {

        $db3 = $this->load->database('db3');

        $mdata = $this->stuattendence_model->get_machine_data();
        
        echo "<pre>";print_r( $mdata );exit();
    }

    public function update_cronjob() {

        //exit('TEST');
    
        //ini_set('display_errors', '1');
        //ini_set('display_startup_errors', '1');
        //error_reporting(E_ALL);

        $main_db = $this->load->database('maindb', TRUE);

        $all_dbs_query = $main_db->query("SELECT id as school_id,db_user_name,db_password,db_user,wa_sms FROM all_dbs WHERE wa_sms='No'");

        if (!$all_dbs_query) {
            
            echo "Database Error: " . $this->db->error()['message'];
            exit;
        }

        if ($all_dbs_query->num_rows() > 0) {

            foreach ($all_dbs_query->result_array() as $row) {
                
                $school_id    = $row['school_id'];
                $db_user_name = $row['db_user_name'];
                $db_password  = $row['db_password'];
                $db_user      = $row['db_user'];

                // Load a new database connection dynamically
                $config = [
                    'dsn'      => '',
                    'hostname' => 'localhost',
                    'username' => $db_user_name,
                    'password' => $db_password,
                    'database' => $db_user,
                    'dbdriver' => 'mysqli',
                    'dbprefix' => '',
                    'pconnect' => FALSE,
                    'db_debug' => (ENVIRONMENT !== 'production'),
                    'cache_on' => FALSE,
                    'cachedir' => '',
                    'char_set' => 'utf8',
                    'dbcollat' => 'utf8_general_ci',
                    'swap_pre' => '',
                    'encrypt'  => FALSE,
                    'compress' => FALSE,
                    'stricton' => FALSE,
                    'failover' => [],
                    'save_queries' => TRUE
                ];

                $db_conn = $this->load->database($config, TRUE);

                   $confignew = [
                    'dsn'      => '',
                    'hostname' => 'localhost',
                    'username' => 'u517617940_crmeudsd',
                    'password' => '?u1J(h6F@mY:J',
                    'database' => 'u517617940_crmeudsd',
                    'dbdriver' => 'mysqli',
                    'dbprefix' => '',
                    'pconnect' => FALSE,
                    'db_debug' => (ENVIRONMENT !== 'production'),
                    'cache_on' => FALSE,
                    'cachedir' => '',
                    'char_set' => 'utf8',
                    'dbcollat' => 'utf8_general_ci',
                    'swap_pre' => '',
                    'encrypt'  => FALSE,
                    'compress' => FALSE,
                    'stricton' => FALSE,
                    'failover' => [],
                    'save_queries' => TRUE
                ];


                $db_conn2 = $this->load->database('confignew', TRUE);

                if (!$db_conn->conn_id) {
                    echo "Connection to $db_user failed: " . $db_conn->error(); 
                    continue;
                }

                $today = date('Y-m-d');

                $sms_config = $db_conn->query("SELECT * FROM sms_config");
                $wa_info = $sms_config->result_array();

                if (empty($wa_info)) {
                    echo "No WhatsApp configuration found for $db_user.\n";
                    continue;
                }

                $wa_instance_id  = $wa_info[0]['wa_instance_id'];
                $wa_access_token = $wa_info[0]['wa_access_token'];

                $attend_sql = "SELECT student_attendences.*, student_session.student_id, students.mobileno, students.firstname, students.lastname
                               FROM student_attendences
                               INNER JOIN student_session ON student_session.id = student_attendences.student_session_id
                               INNER JOIN students ON students.id = student_session.student_id
                               WHERE student_attendences.date = '$today' AND student_attendences.attendence_type_id='4' AND student_session.session_id = '$this->current_session'";

                $attendance_query = $db_conn->query($attend_sql);

                // for todaybirthday records

                $stud_birth_sql = "
                    SELECT students.*, student_session.student_id 
                    FROM students
                    INNER JOIN student_session ON student_session.student_id = students.id
                    WHERE DAY(students.dob) = DAY(CURDATE()) 
                    AND MONTH(students.dob) = MONTH(CURDATE()) 
                    AND student_session.session_id = '$this->current_session'";

                $astudBirthquery = $db_conn->query($stud_birth_sql);

                if ($astudBirthquery->num_rows() > 0) {

                    $scheduledTimeB = date('Y-m-d H:i:s', strtotime('+5 minutes'));
                    
                    foreach ($astudBirthquery->result_array() as $studBirth) {
                        
                        $birthdayTemplate = $this->notification_model->getTemplateMessageById(16);

                        $txtmsgData = [
                            "title"     => 'Happy Birthday.',
                            "firstname" => $studBirth['firstname'],
                            "lastname"  => $studBirth['lastname'],
                            "date"      => date('d M Y')
                        ];

                        $messageBody = $this->notification_model->generateTemplateMessage($txtmsgData, $birthdayTemplate);

                        $txtmessage = array('title' => 'Happy Birthday.','body' => $messageBody);

                        $combineidstudid = $school_id . '-' . $studBirth['id'];

                        $scheduledTimeB = date('Y-m-d H:i:s', strtotime($scheduledTimeB . ' +5 minutes'));

                        $birthdayData = [
                            'school_id'        => $combineidstudid,
                            'whatsapp_appkey'  => $wa_instance_id,
                            'whatsapp_authkey' => $wa_access_token,
                            'message'          => $txtmessage['body'],
                            'mobileno'         => '91' . $studBirth['mobileno'],
                            'scheduled_time'   => $scheduledTimeB,
                            'sent_time'        => date('Y-m-d H:i:s', strtotime('+5 minutes'))
                            
                        ];

                        $checkExistEntry = $db_conn2->query("SELECT * FROM schedule WHERE school_id = '$combineidstudid' AND DATE(sent_time) = '" . date('Y-m-d') . "'");

                        if ($checkExistEntry->num_rows() == 0) {
                            
                            $db_conn2->insert('schedule', $birthdayData);
                        }
                    }
                }

                //echo "<pre>";print_r($birthdayData);exit('T');

                // for todaybirthday records

                if ($attendance_query->num_rows() > 0) {

                    $scheduledTimeA = date('Y-m-d H:i:s', strtotime('+5 minutes'));
                    
                    foreach ($attendance_query->result_array() as $attendance) {

                        $scheduledTimeA = date('Y-m-d H:i:s', strtotime($scheduledTimeA . ' +5 minutes'));
                        
                        $absentNotificationTemplate = $this->notification_model->getTemplateMessageById(4);

                        $attendanceData = [
                            "firstname" => $attendance['firstname'],
                            "lastname"  => $attendance['lastname'],
                            "date"      => date('d M Y')
                        ];

                        $messageBody = $this->notification_model->generateTemplateMessage($attendanceData, $absentNotificationTemplate);
                        
                        if (!is_string($messageBody)) {
                            
                            echo "Error: Generated message is not a string for student ID {$attendance['student_id']}.\n";
                            continue;
                        }

                        $message = array('title' => 'Absent Notice.','body'  => $messageBody);

                        $student_id = $attendance['student_id'];
                        $attendance_date = $attendance['date'];

                        $insert_data = array(
                            'school_id'        => $school_id, //$student_id
                            'whatsapp_appkey'  => $wa_instance_id,
                            'whatsapp_authkey' => $wa_access_token,
                            'message'          => $message['body'],
                            'mobileno'         => '91'.$attendance['mobileno'],
                            'scheduled_time'   => $scheduledTimeA,
                            'sent_time'        => date('Y-m-d H:i:s', strtotime('+5 minutes'))
                            
                        );

                        if (!$db_conn2->conn_id) {
                            
                            echo "Connection 2 to $db_user failed: " . $db_conn->error(); 
                            continue;
                        }

                        //echo "<pre>";print_r($insert_data);exit;

                        $existing_entry = $db_conn2->query("SELECT * FROM schedule WHERE school_id = '".$student_id."' AND DATE(sent_time) = '".date('Y-m-d')."'");

                        if ($existing_entry->num_rows() > 0) {
                            
                            continue; // Skip to the next iteration
                        
                        } else {

                            if ($db_conn2->insert('schedule', $insert_data)) {
                                
                                //$update_query = "UPDATE student_attendences SET wa_status = 'Yes' WHERE student_id = '".$student_id."' AND date = '".$attendance_date."'";
                                
                                //$db_conn2->query($update_query);
                            
                            } else {

                                $error2 = $db_conn2->error();

                                //echo "<pre>";print_r( $error2['message'] );exit;
                                
                                echo "Error inserting record2: " . $error2['message'];
                            }

                        }
                    }
                }

                echo "Record insert success.";

                $db_conn->close();
            }
        
        } else {
            
            echo "No databases found in the 'all_dbs' table with 'wa_sms' = 'Yes'.\n";
        }
    }

}
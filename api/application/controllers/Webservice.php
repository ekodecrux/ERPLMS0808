<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Webservice extends MY_Controller{

    public $school_id;

    public function __construct()
    {
        parent::__construct();
        
        date_default_timezone_set('Asia/Calcutta');
        
        $this->load->library('mailer');
        $this->load->library('firebase');
        $this->load->library(array('customlib', 'enc_lib'));
        
        $this->load->model(array('auth_model', 'route_model', 'student_model', 'setting_model', 'attendencetype_model', 'studentfeemaster_model', 'feediscount_model', 'teachersubject_model', 'timetable_model', 'user_model', 'examgroup_model', 'webservice_model', 'grade_model', 'librarymember_model', 'bookissue_model', 'homework_model', 'event_model', 'vehroute_model', 'timeline_model', 'module_model', 'paymentsetting_model', 'customfield_model', 'subjecttimetable_model', 'onlineexam_model', 'leave_model', 'chatuser_model', 'conference_model', 'syllabus_model', 'gmeet_model', 'category_model', 'student_edit_field_model', 'filetype_model','cms_program_model','chatuser_model'));
        
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->banner_content = $this->config->item('ci_front_banner_content');

        if (!empty($_POST)) {
            
            $school_id = $_POST['schoolId'];

            $this->school_id = $school_id;

            if($school_id != 1000){

                $this->switchDatabase($school_id);
            }

        }else{

            $input_data = file_get_contents('php://input');

            $params = json_decode($input_data, true);

            $school_id = $params['schoolId'];

            $this->school_id = $school_id;

            if($school_id != 1000){

                $this->switchDatabase($school_id);
            }
        }
    
    }
    
    public function getMessage() {
        
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                $params     = json_decode(file_get_contents('php://input'), true);
                $school_id = $params['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
          
            $chat_connection_id = $params['chat_connection_id'];
            $limit = $params['limit'];
            $offset = $params['offset'];
          $query = $this->db->query("SELECT id,message,chat_user_id,created_at FROM chat_messages   WHERE created_at  IS NOT NULL  and  chat_connection_id='".  $chat_connection_id."' ORDER BY chat_messages.created_at DESC  limit ".$offset .','.  $limit); 
                    // yyyy-MM-dd HH:mm:ss
                    $users=$query->result_array();
                     echo json_encode($users);
                 //   echo '<pre>';print_r($users);die;
                  }}}
         }
    
    public function newMessage() {
        
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $params     = json_decode(file_get_contents('php://input'), true);
                $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
                    
                    
                    
                   $chat_connection_id = $params['chat_connection_id'];
                   $chat_to_user = $params['chat_to_user'];
                   $message = $params['message'];
                   $insert_record = array(
                       'chat_user_id' => $chat_to_user,
                       'message' => trim($message),
                       'chat_connection_id' => $chat_connection_id,
                       'created_at' => date('Y-m-d H:i:s', time()),
                   );



        $last_insert_id = $this->chatuser_model->addMessage($this->security->xss_clean($insert_record));

        $array = array('status' => '1', 'last_insert_id' => $last_insert_id, 'error' => '', 'message' => $this->lang->line('inserted'));
        echo json_encode($array);
                }}}
    }
  	
  	public function AddTeacher_to_chat()
    {
        
          $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
                    $params     = json_decode(file_get_contents('php://input'), true);
                    
         $student_id = $params['user_id'];
         $user_id = $params['staff_id'];
          $query = $this->db->query("SELECT * FROM chat_users  WHERE  staff_id='".$staff_id."' and student_id ='".$student_id."' "); 
                    // yyyy-MM-dd HH:mm:ss
                    $users=$query->result_array();
                    if(empty($users)){
                
                      // if staff not found
            
                        $first_entry = array(
                            'user_type' => "student",
                            'student_id' => $student_id,
                        );
                        $insert_data = array('user_type' => strtolower('Staff'), 'create_student_id' => null);
            
                            $insert_data['staff_id'] = $user_id;
                      
                        
                        $insert_message = array(
                            'message' => 'you are now connected on chat',
                            'chat_user_id' => 0,
                            'is_first' => 1,
                            'chat_connection_id' => 0,
                        );
            
                        //===================
                        $new_user_record = $this->chatuser_model->addNewUserForStudent($first_entry, $insert_data, 'student', $student_id, $insert_message);
                       $json_record = json_decode($new_user_record);
                       $chat_connection_id = $json_record->new_user_chat_connection_id;
                        $chat_connection = $this->chatuser_model->getChatConnectionByID($chat_connection_id);
                        if (!empty($chat_connection)) {
                            $chat_connection_id = $chat_connection->id;
                            }
                        $chat_user = $this->chatuser_model->getMyID($student_id, 'student');
                       $this->chatuser_model->myChatAndUpdate($chat_connection_id, $chat_user->id);
                          $data['status']="Success";
                          $data['connection_id']=$chat_connection_id;
                    }else{
                          $data['status']="Failed";
                    }
          echo json_encode(array('data'=>  $data));
                }}}
    }
    
    public function studentchatusers()
    {
               $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
                    $params     = json_decode(file_get_contents('php://input'), true);   
     
                      
                               
                    $student_id = $params['user_id'];
                  
                   $chat_user = $this->chatuser_model->getMyID($student_id, 'student');
                   $data['chat_id'] = '';
                   $data['userList'] = array();
           
                   if (!empty($chat_user)) {
                     
                       $data['chat_id'] = $chat_user->id;
                       $asd= json_decode($this->chatuser_model->myUser($student_id, $chat_user->id, 'student'),true);
                  
                        foreach($asd['chat_users'] as $chat_user){
                          $data['userList'][]=array('connection_id'=>$chat_user['id'],'staff_id'=>$chat_user['user_details']['staff_id']);
                        }
                  }
                  
                   //echo '<pre>';print_r($data);die;
                     echo json_encode($data);
                 }}}
    }
    

    public function appdetail()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $_POST = json_decode(file_get_contents("php://input"), true);
                    
                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $setting_result = $this->setting_model->getSetting();

                    $baseurl = "https://school.eduacademy.in/uploads/school_content/logo/app_logo/";

                    //site_url();

                    return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(200)
                    ->set_output(json_encode(array(
                        'url'                      => $setting_result->mobile_api_url,
                        'site_url'                 => "https://school.eduacademy.in/",
                        'app_logo'                 => $baseurl . $setting_result->app_logo,
                        'app_primary_color_code'   => $setting_result->app_primary_color_code,
                        'app_secondary_color_code' => $setting_result->app_secondary_color_code,
                        'lang_code'                => $setting_result->language_code,
                    )));

                }
            }
        }
    }

    public function getComplaint(){

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params     = json_decode(file_get_contents('php://input'), true);

                    $school_id = $params['schoolId'];

                    // if($school_id != 1000){

                    //     $this->switchDatabase($school_id);
                    // }
                    
                    //   $params['user_id']=1955;
                    //    $_POST['tomorrow_date']=date('Y-m-d');
                    // echo '<pre>';print_r($params );
                    $query = $this->db->query("SELECT users.user_id FROM users  WHERE  users.user_id ='".$params['user_id']."' "); 
                    // yyyy-MM-dd HH:mm:ss
                    $users=$query->result_array();
                    
                    if(!empty($users)){
                    
                        $query = $this->db->select('*')->where('user_id',$params['user_id'])->get("complaint");
                        $complaint['complaints']=$query->result_array();
                        $query = $this->db->select('complaint_type')->get("complaint_type");
                    
                        //$complaint['complaint_types']=$query->result_array();
                        $complaint_types=$query->result_array();
                    
                        foreach($complaint_types as $complaint_type){
                        
                            $complaint['complaint_types'][]=$complaint_type['complaint_type'];
                        }
                    
                        $query = $this->db->select('source')->get("source");
                        $sources=$query->result_array();
                    
                        foreach($sources as $source){
                            
                            $complaint['sources'][]=$source['source'];
                        }
                        
                        //  $complaint['sources']=$query->result_array();
                    
                        echo json_encode(array('complaint'=>  $complaint));
                    
                    
                    
                    }else{
                        echo json_encode(['errors' => ['id' => ['child not exists']]]);
                    }
                }}}
    }
    
    public function AddComplaint()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
                        
                        $params  = json_decode(file_get_contents('php://input'), true);
                        
                        $school_id = $params['schoolId'];

                        if($school_id != 1000){

                            $this->switchDatabase($school_id);
                        }

                        $query = $this->db->query("SELECT * FROM students  WHERE  students.id ='".$params['user_id']."' "); 
                        // yyyy-MM-dd HH:mm:ss
                        $users=$query->row_array();
                        //    echo '<pre>';print_r($users );
                        if(!empty($users)){
                        if(!empty($params['description'])){
                        $complaint = array(
                        
                            'user_id'        => $params['user_id'],
                            'complaint_type' => $params['complaint_type'],
                            'source'         => $params['source'],
                            'name'           => $users['firstname'].' '.$users['middlename'].' '.$users['lastname'],
                            'contact'        => $users['mobileno'],
                            'date'           => date('Y-m-d', time()),
                            'description'    => $params['description'] ,
                        
                        );
                        //             echo '<pre>';print_r($data );die;
                        $this->db->insert('complaint', $complaint);
                        echo json_encode(['success' => ['Complaint saved  successfully']]);
                        }else{
                        echo json_encode(['errors' => ['id' => ['complaint not found']]]);
                        }
                        
                        
                        }else{
                        echo json_encode(['errors' => ['id' => ['child not exists']]]);
                        }
                }
            }
        }
    }
    
    public function verifyParentTelNumber()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, array(
            'status'  => 400,
            'message' => 'Bad request.'
        ));
        return;
    }

    $check_auth_client = $this->auth_model->check_auth_client();

    if ($check_auth_client == true) {

        $params = json_decode(file_get_contents('php://input'), true);

        $school_id = $params['schoolId'] ?? 1000;

        if ($school_id != 1000) {
            $this->switchDatabase($school_id);
        }

        $response = $this->auth_model->auth();

        if ($response['status'] == 200) {

            $user_id = $params['user_id'] ?? '';

            // =====================================================
            // Parent + Student Basic Details
            // =====================================================
            $this->db->select("
                students.id as student_id,
                students.father_name as name,
                IFNULL(users.address_latitude,'') as address_latitude,
                IFNULL(users.address_longitude,'') as address_longitude,
                users.tel_number,
                users.country_code,
                users.zone_alert_distance,
                users.arrived_school,
                users.left_school,
                users.arrived_home,
                users.left_home
            ");

            $this->db->from('users');
            $this->db->join('students', 'students.id = users.user_id');
            $this->db->where('users.user_id', $user_id);
            $this->db->where('users.role', 'parent');

            $query = $this->db->get();
            $users = $query->row_array();

            if (!empty($users)) {

                // =====================================================
                // DRIVER DETAILS
                // =====================================================
                $this->db->select("
                    vehicles.staff_id as driver_id,
                    vehicles.driver_name as name,
                    vehicles.channel,
                    vehicles.last_latitude,
                    vehicles.last_longitude,
                    vehicles.id as bus_id,
                    vehicles.driver_contact as tel_number,
                    vehicles.verified,
                    vehicles.verified as active
                ");

                $this->db->from('students');
                $this->db->join('student_session', 'students.id = student_session.student_id', 'inner');
                $this->db->join('sections', 'sections.id = student_session.section_id', 'inner');
                $this->db->join('classes', 'classes.id = student_session.class_id', 'inner');
                $this->db->join('vehicle_routes', 'student_session.vehroute_id = vehicle_routes.id', 'inner');
                $this->db->join('vehicles', 'vehicle_routes.vehicle_id = vehicles.id', 'inner');

                $this->db->where('students.is_active', 'yes');
                $this->db->where('students.id', $user_id);

                $query = $this->db->get();

                if (empty($query->row_array())) {

                    $users['driver'] = array(
                        'driver_id'      => "0",
                        'name'           => "",
                        'channel'        => "",
                        'last_latitude'  => "",
                        'last_longitude' => "",
                        'bus_id'         => "0",
                        'tel_number'     => "",
                        'verified'       => "0",
                        'active'         => "0"
                    );

                } else {

                    $users['driver'] = $query->row_array();
                }

                // =====================================================
                // BUS DETAILS
                // =====================================================
                $this->db->select("
                    vehicles.vehicle_no as license,
                    vehicles.vehicle_model,
                    vehicles.id as bus_id,
                    vehicles.verified as active,
                    vehicles.channel
                ");

                $this->db->from('students');
                $this->db->join('student_session', 'students.id = student_session.student_id', 'inner');
                $this->db->join('sections', 'sections.id = student_session.section_id', 'inner');
                $this->db->join('classes', 'classes.id = student_session.class_id', 'inner');
                $this->db->join('vehicle_routes', 'student_session.vehroute_id = vehicle_routes.id', 'inner');
                $this->db->join('vehicles', 'vehicle_routes.vehicle_id = vehicles.id', 'inner');

                $this->db->where('students.is_active', 'yes');
                $this->db->where('students.id', $user_id);

                $query = $this->db->get();

                if (empty($query->row_array())) {

                    $users['driver']['bus'] = array(
                        'license'      => "0",
                        'vehicle_model'=> "",
                        'bus_id'       => "0",
                        'active'       => "0",
                        'channel'      => ""
                    );

                } else {

                    $users['driver']['bus'] = $query->row_array();
                }

                // =====================================================
                // SCHOOL DETAILS
                // =====================================================
                $query = $this->db->query("
                    SELECT id,name,email,channel,address,latitude,longitude
                    FROM sch_settings
                ");

                $users['school'] = $query->row_array() ?? "";

                // =====================================================
                // STUDENT SESSION ID
                // =====================================================
                $this->db->select('id,pickup_point_id');
                $this->db->where('student_id', $user_id);
                $this->db->where('session_id', $this->current_session);

                $query1 = $this->db->get('student_session');

                $session = $query1->row_array();

                $student_session_id = $session['id'] ?? 0;
                $pickup_point_id    = $session['pickup_point_id'] ?? 0;

                // =====================================================
                // PICKUP POINT DETAILS
                // =====================================================
                $this->db->select("
                    name as pickup_point_name,
                    latitude as pickup_latitude,
                    longitude as pickup_longitude
                ");

                $this->db->where('id', $pickup_point_id);

                $pickup = $this->db->get('pickup_point')->row_array();

                $users['pickup_point_name'] = $pickup['pickup_point_name'] ?? '';
                $users['pickup_latitude']   = $pickup['pickup_latitude'] ?? '';
                $users['pickup_longitude']  = $pickup['pickup_longitude'] ?? '';

                // Fallback if parent lat/long blank
                if (empty($users['address_latitude'])) {
                    $users['address_latitude'] = $users['pickup_latitude'];
                }

                if (empty($users['address_longitude'])) {
                    $users['address_longitude'] = $users['pickup_longitude'];
                }

                // =====================================================
                // LEAVE DETAILS
                // =====================================================
                // changing to show leave details of the student in parent app 27-04
                // $this->db->where('student_session_id', $student_session_id);
                // $this->db->order_by('id', 'DESC');
                // $this->db->limit(1);
                $today = date('Y-m-d');

$this->db->where('student_session_id', $student_session_id);
$this->db->where('to_date >=', $today);
$this->db->order_by('id', 'DESC');
$this->db->limit(1);

$query = $this->db->get('student_applyleave');
// end
                // $query = $this->db->get('student_applyleave');

                if (!empty($query->row_array())) {
                    $users['leave'] = $query->row_array();
                } else {
                    $users['leave'] = (object)[];
                }

                echo json_encode(array('parent' => $users));

            } else {

                echo json_encode(array(
                    'errors' => array(
                        'verification code is not correct'
                    )
                ));
            }
        }
    }
}
     
    public function updatePosition(){

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params = json_decode(file_get_contents('php://input'), true);

                    $query = $this->db->query("SELECT users.user_id FROM users  WHERE role ='parent' and users.user_id ='".$params['user_id']."' "); 
        
                    $users = $query->result_array();
                    
                    if(!empty($users)){
                    
                        if(isset($params['address_latitude'])&&isset($params['address_longitude'])){
            
                            $data = array(
                                            'address_latitude' => $params['address_latitude'],
                                            'address_longitude' => $params['address_longitude']
                                        );
                 
                            $this->db->where('user_id', $params['user_id']);
                            $this->db->where('role', 'parent');
                            $this->db->update('users', $data);
                            echo json_encode(['success' => ['parent location updated successfully']]);
                        }
        
        
                    }else{
                        
                        echo json_encode(['errors' => ['id' => ['parent not exists']]]);
                    }
                }
            }
        }
    }
    
    // public function updateChildAbsent()
    // {
    //      $method = $this->input->server('REQUEST_METHOD');

    //     if ($method != 'POST') {
    //         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
    //     } else {
    //         $check_auth_client = $this->auth_model->check_auth_client();
    //         if ($check_auth_client == true) {
    //             $response = $this->auth_model->auth();
    //             if ($response['status'] == 200) {
                    
    //       $params     = json_decode(file_get_contents('php://input'), true);

    //       $user_id = $params['user_id'] ?? '';
    //         $date    = $params['tomorrow_date'] ?? '';
    //         $school_id = $params['schoolId'] ?? 1000;
          
    //      //   $_POST['user_id']=1955;
    //     //    $_POST['tomorrow_date']=date('Y-m-d');
    //    // echo '<pre>';print_r($params );
    //         // $query = $this->db->query("SELECT users.user_id FROM users  WHERE  users.user_id ='".$params['user_id']."' "); 
    //         // yyyy-MM-dd HH:mm:ss
    //  $users=$this->db
    //             ->where('user_id', $user_id)
    //             ->get('users')
    //             ->row();

    // $session = $this->db
    //             ->where('student_id', $user_id)
    //             ->where('session_id', $this->current_session)
    //             ->get('student_session')
    //             ->row();

    //         if (!$session) {
    //             json_output(404, ['status' => 404, 'message' => 'Student session not found']);
    //             return;
    //         }

    //  if(!empty($users)){
    //     if(isset($date)){
    //                     $data = array(
    //                  'student_session_id' => $session->id,
    //                  'from_date' => $date,
    //                  'to_date' => $date,
    //                  'apply_date' =>date('Y-m-d'),
    //                  'status' => 1,
    //                  'reason' => 'added from Transport Settings',
    //                  'request_type' => '0'
    //          );
    //          $this->db->insert('student_applyleave', $data);
    //          echo json_encode(['success' => ['Leave applied successfully']]);
    //     }
        
        
    //  }else{
    //     echo json_encode(['errors' => ['id' => ['child not exists']]]);
    //  }
    //             }}}
    // }

    public function updateChildAbsent()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, ['status' => 400, 'message' => 'Bad request.']);
        return;
    }

    $check_auth_client = $this->auth_model->check_auth_client();

    if ($check_auth_client == true) {
        $response = $this->auth_model->auth();

        if ($response['status'] == 200) {

            $params = json_decode(file_get_contents('php://input'), true);

            $user_id   = $params['user_id'] ?? '';
            $date      = $params['tomorrow_date'] ?? '';
            $school_id = $params['schoolId'] ?? 1000;
            $is_delete = $params['delete'] ?? false; // 👈 NEW PARAM

            $users = $this->db
                ->where('user_id', $user_id)
                ->get('users')
                ->row();

            $session = $this->db
                ->where('student_id', $user_id)
                ->where('session_id', $this->current_session)
                ->get('student_session')
                ->row();

            if (!$session) {
                json_output(404, ['status' => 404, 'message' => 'Student session not found']);
                return;
            }

            if (!empty($users)) {

                if (!empty($date)) {

                    if ($is_delete) {
                        // ✅ DELETE LOGIC
                        $this->db->where('student_session_id', $session->id);
                        $this->db->where('from_date <=', $date);
                        $this->db->where('to_date >=', $date);
                        $this->db->like('reason', 'added from Transport Settings');

                        $this->db->delete('student_applyleave');

                        echo json_encode(['success' => ['Leave deleted successfully']]);
                    } else {
                        // ✅ INSERT LOGIC

                        // Optional: prevent duplicate
                        $exists = $this->db
                            ->where('student_session_id', $session->id)
                            ->where('from_date <=', $date)
                            ->where('to_date >=', $date)
                            ->like('reason', 'added from Transport Settings')
                            ->get('student_applyleave')
                            ->row();

                        if (!$exists) {
                            $data = [
                                'student_session_id' => $session->id,
                                'from_date'          => $date,
                                'to_date'            => $date,
                                'apply_date'         => date('Y-m-d'),
                                'status'             => 1,
                                'reason'             => 'added from Transport Settings',
                                'request_type'       => '0'
                            ];

                            $this->db->insert('student_applyleave', $data);
                        }

                        echo json_encode(['success' => ['Leave applied successfully']]);
                    }

                } else {
                    echo json_encode(['errors' => ['date' => ['Date is required']]]);
                }

            } else {
                echo json_encode(['errors' => ['id' => ['Child not exists']]]);
            }
        }
    }
}



              public function setZoneAlertDistance()
    {
         $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
           $params     = json_decode(file_get_contents('php://input'), true);
         //     $_POST['user_id']=1955;
        //    $_POST['zone_alert_distance']=73;
          
            $query = $this->db->query("SELECT users.user_id FROM users  WHERE role ='parent' and users.user_id ='".$params['user_id']."' "); 
        
     $users=$query->result_array();
     if(!empty($users)){
        if(isset($params['zone_alert_distance'])&&isset($params['user_id'])){
            
                        $data = array(
                     'zone_alert_distance' => $params['zone_alert_distance'],
             );
             
             $this->db->where('user_id', $params['user_id']);
             $this->db->where('role', 'parent');
             $this->db->update('users', $data);
             echo json_encode(['success' => ['zone alert distance updated successfully']]);
        }
        
        
     }else{
        echo json_encode(['errors' => ['id' => ['parent not exists']]]);
     }
                }}}
    }

    public function getApplyLeave()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();

                if ($response['status'] == 200) {

                    $params = json_decode(file_get_contents('php://input'), true);

                    //$school_id = $params['schoolId'];

                    $school_id = $this->school_id;

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $data       = array();
                    
                    $student_id = $params['student_id'];
                    $student    = $this->student_model->get($student_id);

                    $result               = $this->leave_model->get($student->student_session_id);
                    $data['result_array'] = $result;
                    //$data['result_array'] = $result;

                    json_output($response['status'], $data);
                }
            }
        }
    }

    public function addLeave(){

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();

                if ($response['status'] == 200) {

                    $data = $this->input->POST();

                    $this->form_validation->set_data($data);
                    $this->form_validation->set_error_delimiters('', '');
                    $this->form_validation->set_rules('from_date', 'From', 'required|trim');
                    $this->form_validation->set_rules('to_date', 'To', 'required|trim');
                    $this->form_validation->set_rules('apply_date', 'Apply Date', 'required|trim');
                    $this->form_validation->set_rules('student_id', 'Student ID', 'required|trim');
                    $this->form_validation->set_rules('reason', 'Reason', 'required|trim');
                    $this->form_validation->set_rules('file', 'File', 'callback_handle_upload_file');
                    
                    if ($this->form_validation->run() == false) {

                        $sss = array(
                            'from_date'  => form_error('from_date'),
                            'to_date'    => form_error('to_date'),
                            'apply_date' => form_error('apply_date'),
                            'student_id' => form_error('student_id'),
                            'reason'     => form_error('reason'),
                            'file'       => form_error('file'),
                        );
                        
                        $array = array('status' => '0', 'error' => $sss);

                    
                    } else {

                        //$school_id = $this->school_id;
                        
                        $student = $this->student_model->get($this->input->post('student_id'));

                        $data = array(
                                        'from_date'          => $this->input->post('from_date'),
                                        'to_date'            => $this->input->post('to_date'),
                                        'apply_date'         => $this->input->post('apply_date'),
                                        'reason'             => $this->input->post('reason'),
                                        'student_session_id' => $student->student_session_id,
                                    );

                        $leave_id    = $this->leave_model->add($data);
                        
                        $upload_path = $this->config->item('upload_path') . "/student_leavedocuments/";

                        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                            
                            $fileInfo = pathinfo($_FILES["file"]["name"]);
                            $img_name = $leave_id . '.' . $fileInfo['extension'];
                            move_uploaded_file($_FILES["file"]["tmp_name"], $upload_path . $img_name);
                            $data = array('id' => $leave_id, 'docs' => $img_name);
                            $this->leave_model->add($data);
                        }

                        $result               = $this->leave_model->get($student->student_session_id);
                    	$data['result_array'] = $result;

                        $array = array('status' => '1', 'msg' => 'Success','result_array' => $result);
                    }
                    
                    json_output(200, $array);
                }
            }
        }
    }

    public function handle_upload_file()
    {

        $image_validate = $this->config->item('file_validate');
        $result         = $this->filetype_model->get();
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {

            $file_type         = $_FILES["file"]['type'];
            $file_size         = $_FILES["file"]["size"];
            $file_name         = $_FILES["file"]["name"];
            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->file_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->file_mime)));
            $ext               = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if ($files = filesize($_FILES['file']['tmp_name'])) {

                if (!in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload_file', 'File Type Not Allowed');
                    return false;
                }
                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload_file', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $result->file_size) {
                    $this->form_validation->set_message('handle_upload_file', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->file_size / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_upload_file', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function handle_upload_file_compulsory()
    {

        $image_validate = $this->config->item('file_validate');
        $result         = $this->filetype_model->get();
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {

            $file_type         = $_FILES["file"]['type'];
            $file_size         = $_FILES["file"]["size"];
            $file_name         = $_FILES["file"]["name"];
            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->file_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->file_mime)));
            $ext               = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if ($files = filesize($_FILES['file']['tmp_name'])) {

                if (!in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload_file_compulsory', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload_file_compulsory', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $result->file_size) {
                    $this->form_validation->set_message('handle_upload_file_compulsory', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->file_size / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_upload_file_compulsory', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        } else {

            $this->form_validation->set_message('handle_upload_file_compulsory', "The File Field is required");
            return false;
        }
        return true;
    }

    public function updateLeave()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {

                    $data = $this->input->POST();
                    $this->form_validation->set_data($data);
                    $this->form_validation->set_error_delimiters('', '');
                    $this->form_validation->set_rules('id', 'From', 'required|trim');
                    $this->form_validation->set_rules('from_date', 'From', 'required|trim');
                    $this->form_validation->set_rules('to_date', 'To', 'required|trim');
                    $this->form_validation->set_rules('apply_date', 'Apply Date', 'required|trim');

                    if ($this->form_validation->run() == false) {

                        $sss = array(
                            'id'         => form_error('id'),
                            'from_date'  => form_error('from_date'),
                            'to_date'    => form_error('to_date'),
                            'apply_date' => form_error('apply_date'),
                        );
                        $array = array('status' => '0', 'error' => $sss);
                    } else {
                        //==================
                        $leave_id = $this->input->post('id');
                        $data     = array(
                            'id'         => $this->input->post('id'),
                            'from_date'  => $this->input->post('from_date'),
                            'to_date'    => $this->input->post('to_date'),
                            'apply_date' => $this->input->post('apply_date'),
                            'reason'     => $this->input->post('reason'),
                        );
                        $upload_path = $this->config->item('upload_path') . "/student_leavedocuments/";

                        $this->leave_model->add($data);
                        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                            $fileInfo = pathinfo($_FILES["file"]["name"]);
                            $img_name = $leave_id . '.' . $fileInfo['extension'];
                            move_uploaded_file($_FILES["file"]["tmp_name"], $upload_path . $img_name);
                            $data = array('id' => $leave_id, 'docs' => $img_name);
                            $this->leave_model->add($data);
                        }

                        $array = array('status' => '1', 'msg' => 'Success');
                    }
                    json_output(200, $array);
                }
            }
        }
    }

    public function deleteLeave()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params   = json_decode(file_get_contents('php://input'), true);

                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $leave_id = $params['leave_id'];
                    
                    $this->leave_model->delete($leave_id);

                    $array = array('status' => '1', 'result' => 'Success');

                    json_output($response['status'], $array);
                }
            }
        }
    }

    public function getSchoolDetails()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {

                    $result                   = $this->setting_model->getSchoolDisplay();
                    $result->start_month_name = ucfirst($this->customlib->getMonthList($result->start_month));

                    json_output($response['status'], $result);
                }
            }
        }
    }

    public function getStudentProfile(){

        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params    = json_decode(file_get_contents('php://input'), true);
                    $studentId = $params['student_id'];

                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $student_fields = $this->setting_model->student_fields();
                    $custom_fields  = $this->customfield_model->student_fields();

                    $student_array                   = array();
                    $student_result                  = $this->student_model->get($studentId);

// adding data to show admission date 15-07-2026
if (!empty($student_result)) {
    $student_result->admission_date = !empty($student_result->admission_date)
        ? $student_result->admission_date
        : "-";
}
//end
                    $student_array['student_result'] = $student_result;
                    $student_array['student_fields'] = $student_fields;

                    //echo "<pre>";print_r($student_array['student_result']);exit;

                    if (!empty($custom_fields)) {
                        
                        foreach ($custom_fields as $custom_key => $custom_value) {

                            $custom_fields[$custom_key] = $student_result->{$custom_key};
                        }
                    }
                    
                    //$student_array['custom_fields'] = $custom_fields;

                    json_output($response['status'], $student_array);
                }
            }
        }
    }

    public function addTask()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {

                $_POST = json_decode(file_get_contents("php://input"), true);
                
                $this->form_validation->set_data($_POST);
                $this->form_validation->set_error_delimiters('', '');
                $this->form_validation->set_rules('event_title', 'Title', 'required|trim');
                $this->form_validation->set_rules('date', 'Date', 'required|trim');
                $this->form_validation->set_rules('user_id', 'user login id', 'required|trim');

                if ($this->form_validation->run() == false) {

                    $sss = array(
                        'event_title' => form_error('event_title'),
                        'date'        => form_error('date'),
                        'user_id'     => form_error('user_id'),
                    );
                    $array = array('status' => '0', 'error' => $sss);
                
                } else {
                    
                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $data = array(
                        'event_title' => $this->input->post('event_title'),
                        'start_date'  => $this->input->post('date'),
                        'end_date'    => $this->input->post('date'),
                        'event_type'  => 'task',
                        'is_active'   => 'no',
                        'event_for'   => $this->input->post('user_id'),
                        'event_color' => '#000',
                    );
                    $this->event_model->saveEvent($data);
                    $array = array('status' => '1', 'msg' => 'Success');
                }
                json_output(200, $array);
            }
        }
    }

    public function updatetask()
    {

        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {

                $_POST = json_decode(file_get_contents("php://input"), true);
                $this->form_validation->set_data($_POST);
                $this->form_validation->set_error_delimiters('', '');
                $this->form_validation->set_rules('task_id', 'Task ID', 'required|trim');
                $this->form_validation->set_rules('status', 'Status', 'required|trim');

                if ($this->form_validation->run() == false) {
                    $errors = array(
                        'task_id' => form_error('task_id'),
                        'status'  => form_error('status'),
                    );
                    $array = array('status' => '0', 'error' => $errors);
                } else {
                    //==================
                    $data = array(
                        'id'        => $this->input->post('task_id'),
                        'is_active' => $this->input->post('status'),
                    );
                    $this->event_model->saveEvent($data);
                    $array = array('status' => '1', 'msg' => 'Success');
                }
                json_output(200, $array);
            }
        }
    }

    public function deletetask()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {

                $_POST = json_decode(file_get_contents("php://input"), true);
                $this->form_validation->set_data($_POST);
                $this->form_validation->set_error_delimiters('', '');
                $this->form_validation->set_rules('task_id', 'Task ID', 'required|trim');

                if ($this->form_validation->run() == false) {

                    $errors = array(
                        'task_id' => form_error('task_id'),
                    );
                    $array = array('status' => '0', 'error' => $errors);
                } else {
                    //==================

                    $id = $this->input->post('task_id');
                    $this->event_model->deleteEvent($id);
                    $array = array('status' => '1', 'msg' => 'Success');
                }
                json_output(200, $array);
            }
        }
    }

    public function logout()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
                        // $check_auth_client = $this->auth_model->check_auth_client();
            // if ($check_auth_client == true) {
            $response = $this->auth_model->logout();
            json_output($response['status'], $response);
            // }
        }
    }

    public function forgot_password()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {

            $_POST = json_decode(file_get_contents("php://input"), true);
            
            $this->form_validation->set_error_delimiters('', '');
            $this->form_validation->set_data($_POST);
            $this->form_validation->set_rules('site_url', 'URL', 'trim|required');
            $this->form_validation->set_rules('email', 'Email', 'trim|required');
            $this->form_validation->set_rules('usertype', 'User Type', 'trim|required');
            
            if ($this->form_validation->run() == false) {
                
                $errors = validation_errors();
            }

            if (isset($errors)) {
                
                $respStatus = 400;
                
                $errors     = array(
                    'email'    => form_error('email'),
                    'usertype' => form_error('usertype'),
                    'site_url' => form_error('site_url'),
                );
                
                $resp = array('status' => 400, 'message' => $errors);
            
            } else {
                
                $email    = $this->input->post('email');
                $usertype = $this->input->post('usertype');
                $site_url = $this->input->post('site_url');
                $result   = $this->user_model->forgotPassword($usertype, $email);

                if ($result && $result->email != "") {

                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $template = $this->setting_model->getTemplate('forgot_password');
                    
                    if (!empty($template) && $template->is_mail && $template->template != "") {
                        
                        $verification_code = $this->enc_lib->encrypt(uniqid(mt_rand()));
                        $update_record     = array('id' => $result->user_tbl_id, 'verification_code' => $verification_code);
                        $this->user_model->updateVerCode($update_record);
                        
                        if ($usertype == "student") {
                            
                            $name = $result->firstname . " " . $result->lastname;
                        
                        } else {
                            
                            $name = $result->guardian_email;
                        }

                        $resetPassLink = $site_url . '/user/resetpassword' . '/' . $usertype . "/" . $verification_code;

                        $body       = $this->forgotPasswordBody($name, $resetPassLink, $template->template);
                        $body_array = json_decode($body);

                        if (!empty($this->mail_config)) {
                            
                            $result = $this->mailer->send_mail($email, $body_array->subject, $body_array->body);
                            
                            if ($result) {
                                
                                $respStatus = 200;
                                $resp  = array('status' => 200, 'message' => "Please check your email to recover your password");
                            
                            } else {
                                
                                $respStatus = 200;
                                $resp = array('status' => 200,'message' => "Sending of message failed, Please contact to Admin.");
                            }
                        }

                    } else {
                        
                        $respStatus = 200;
                        $resp       = array('status' => 200, 'message' => "Sending of message failed, Please contact to Admin.");
                    }

                } else {
                    
                    $respStatus = 401;
                    $resp       = array('status' => 401, 'message' => "Invalid Email or User Type");
                }
            }

            json_output($respStatus, $resp);
        }
    }

    public function forgotPasswordBody($name, $resetPassLink, $template)
    {

        $mail_detail['name']          = $name;
        $mail_detail['school_name']   = $this->customlib->getSchoolName();
        $mail_detail['resetPassLink'] = $resetPassLink;
        foreach ($mail_detail as $key => $value) {
            $template = str_replace('{{' . $key . '}}', $value, $template);
        }
        //===============
        $subject = "Password Update Request";
        $body    = $template;
        //======================
        return json_encode(array('subject' => $subject, 'body' => $body));
    }

    public function dashboard()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();

            if ($check_auth_client == true) {

                $response = $this->auth_model->auth();

                if ($response['status'] == 200) {

                    $params = json_decode(file_get_contents('php://input'), true);

                    /*$school_id = $this->school_id;

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }*/
                    
                    $date_list  = array();
                    
                    $student_id = $params['student_id'];
                    $date_from  = $params['date_from'];
                    $date_to    = $params['date_to'];
                    $role       = $params['role'];

                    $student       = $this->student_model->get($student_id);
                    $student_login = $this->user_model->getUserLoginDetails($student_id);


                    $user_role_id = $student_login['id'];
                    
                    if ($role == "parent") {
                        
                        $user_role_id = $params['user_id'];
                    }
                    
                    $attendence_percentage = 0;
                    $resp                  = array();
                    $student_session_id    = $student->student_session_id;
                    $student_attendence    = $this->attendencetype_model->getAttendencePercentage($date_from, $date_to, $student_session_id);
                    $student_homework      = $this->homework_model->getStudentHomeworkPercentage($student_session_id, $student->class_id, $student->section_id);

                    
                    if ($student_attendence->present_attendance > 0 && $student_attendence->total_count > 0) {

                        $attendence_percentage = $student_attendence->present_attendance / $student_attendence->total_count * 100;
                    }

                    $school_setting                = $this->setting_model->getSchoolDetail();
                    
                    $attendence_type               = $school_setting->attendence_type;
                    $class_id                      = $student->class_id;
                    $section_id                    = $student->section_id;
                    $student_attendence_percentage = round($attendence_percentage);
                    $student_homework_incomplete   = round($student_homework->total_homework - $student_homework->completed);
                    $student_incomplete_task       = $this->event_model->incompleteStudentTaskCounter($user_role_id);
                    $public_events                 = $this->event_model->getPublicEvents($user_role_id, $date_from, $date_to);

                    $evt_array = array();

                    if(!empty($resp['public_events'])){

                        foreach ($resp['public_events'] as $ev_tsk_value) {
                            
                            if ($ev_tsk_value->event_type == "public") {
                                
                                $start = strtotime($ev_tsk_value->start_date);
                                $end   = strtotime($ev_tsk_value->end_date);

                                for ($st = $start; $st <= $end; $st += 86400) {
                                    
                                    if ($st >= strtotime($date_from) && $st <= strtotime($date_to)) {

                                        $date_list[date('Y-m-d', $st)] = date('Y-m-d', $st);
                                        $evt_array[]                   = date('Y-m-d', $st);
                                    }
                                }

                                $ev_tsk_value->events_lists = implode(",", $evt_array);
                            
                            } elseif ($ev_tsk_value->event_type == "task") {

                                $date_list[date('Y-m-d', strtotime($ev_tsk_value->start_date))] = date('Y-m-d', strtotime($ev_tsk_value->start_date));
                                $evt_array[]                                                    = date('Y-m-d', strtotime($ev_tsk_value->start_date));
                                $ev_tsk_value->events_lists                                     = implode(",", $evt_array);
                            }
                        }

                    }

                    $date_lists = implode(",", $date_list);

                    $result = $this->cms_program_model->getByCategory($this->banner_content);

                    $banner = $this->cms_program_model->front_cms_program_photos($result[0]['id']);
                    
                    //$resp['banner'] = $this->cms_program_model->front_cms_program_photos('5');

                    $bannerKeys = ['image', 'thumb_path', 'dir_path','img_name','thumb_name','file_type','file_size'];

                    $this->replaceNullWithBlank($banner, $bannerKeys);

       
                    $notice = $this->cms_program_model->getByCategory('notice');
                    $gallery = $this->cms_program_model->getByCategory('gallery');
                    $events = $this->cms_program_model->getByCategory('events');

                    // Keys for which you want to replace null with blank
                    $noticeKeys = ['event_start', 'event_end', 'event_venue','sidebar'];

                    $this->replaceNullWithBlank($notice, $noticeKeys);

                    $galleryKeys = ['slug','url','date', 'event_start', 'event_end', 'event_start','event_venue','sidebar'];

                    $this->replaceNullWithBlank($gallery, $galleryKeys);

                    $eventKeys = ['date','sidebar'];

                    $this->replaceNullWithBlank($events, $eventKeys);

                    //$this->replaceNullWithBlank($notice);
                    //$this->replaceNullWithBlank($gallery);
                    //$this->replaceNullWithBlank($events);

                    if(empty($attendence_type)) {

                        $resp['attendence_type'] = ''; 

                    } else { 

                        $resp['attendence_type'] = $attendence_type; 
                    }

                    if(empty($class_id)) {

                        $resp['class_id'] = ''; 

                    } else { 

                        $resp['class_id'] = $class_id; 
                    }

                    if(empty($section_id)) {

                        $resp['section_id'] = ''; 

                    } else { 

                        $resp['section_id'] = $section_id; 
                    }

                    if(empty($student_attendence_percentage)) {

                        $resp['student_attendence_percentage'] = ''; 

                    } else { 

                        $resp['student_attendence_percentage'] = $student_attendence_percentage; 
                    }

                    if(empty($student_homework_incomplete)) {

                        $resp['student_homework_incomplete'] = ''; 

                    } else { 

                        $resp['student_homework_incomplete'] = $student_homework_incomplete; 
                    }

                    if(empty($student_incomplete_task)) {

                        $resp['student_incomplete_task'] = ''; 

                    } else { 

                        $resp['student_incomplete_task'] = $student_incomplete_task; 
                    }

                    if(empty($public_events)) {

                        $resp['public_events'] = ''; 

                    } else { 

                        $resp['public_events'] = $public_events; 
                    }

                    //if(empty($date_lists)) {

                        $resp['date_lists'] = ''; 

                    //} else { 

                        //$resp['date_lists'] = $date_lists; 
                    //}
                    
                    if(empty($banner)) { 

                        $resp['banner'] = ''; 

                    } else { 

                        $resp['banner'] = $banner; 

                    }
                    
                    if(empty($notice)) { 

                        $resp['notice'] = ''; 

                    } else { 

                        $resp['notice'] = $notice; 

                    }
                    
                    if(empty($gallery)) { 

                        $resp['gallery'] = ''; 

                    } else { 

                        $resp['gallery'] = $gallery; 
                    }
                    
                    if(empty($events)) { 

                        $resp['events'] = ''; 
                    
                    } else { 

                        $resp['events'] = $events; 
                    }

                    //print_r($resp['gallery']);exit();

                    //$galleryImages = array();

                    if(!empty($resp['gallery'])){

                        foreach ($resp['gallery'] as $key => $gallery) {

                            $gallery_img = $this->cms_program_model->get_gallery_images( $gallery['id'] );

                            if (empty($gallery_img)) {

                                $resp['gallery'][$key]['gallery_images'] = array();
                            
                            }else{

                                $resp['gallery'][$key]['gallery_images'] = $gallery_img;
                            }

                        }
                    }

                    //print_r( $galleryIds );exit();

                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function getTask()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
                    
                    $params  = json_decode(file_get_contents('php://input'), true);

                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $user_id = $params['user_id'];
                    $resp    = array();

                    $resp['tasks'] = $this->event_model->getTask($user_id);
                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function getDocument()
    {
       
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $_POST     = json_decode(file_get_contents("php://input"), true);
                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $student_id  = $this->input->post('student_id');
                    $student_doc = $this->student_model->getstudentdoc($student_id);
                    json_output($response['status'], $student_doc);
                }
            }
        }
    }

    public function getHomework()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $_POST = json_decode(file_get_contents("php://input"), true);
                    
                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $homework_file_url = "https://school.eduacademy.in/uploads/homework/";

                    $originalURL = site_url('/uploads/homework/assignment/');
                    $modifiedURL = str_replace('/api', '', $originalURL);

                    $student_id   = $this->input->post('student_id');
                    $result       = $this->student_model->get($student_id);

                    $class_id     = $result->class_id;
                    $section_id   = $result->section_id;
                    $section_id   = $result->section_id;
                    $homeworklist = $this->homework_model->getStudentHomework($class_id, $section_id, $result->student_session_id);
                    
                    $data["homeworklist"] = $homeworklist;
                    $data["class_id"]     = $class_id;
                    $data["section_id"]   = $section_id;
                    $data["subject_id"]   = "";
                    $data["document_url"] = $modifiedURL;
                    $data["homework_file"] = $homework_file_url;


                    //echo "<pre>";print_r($data);exit;

                    json_output($response['status'], $data);

                }
            }
        }
    }

    public function addaa()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    $data = $this->input->POST();

                    $this->form_validation->set_data($data);
                    $this->form_validation->set_error_delimiters('', '');
                    $this->form_validation->set_rules('student_id', 'Student', 'required|trim');
                    $this->form_validation->set_rules('homework_id', 'Homework', 'required|trim');
                    $this->form_validation->set_rules('message', 'Message', 'required|trim');

                    if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                        $this->form_validation->set_rules('file', 'File', 'callback_handle_upload_file');
                    }

                    if ($this->form_validation->run() == false) {

                        $sss = array(
                            'student_id'  => form_error('student_id'),
                            'homework_id' => form_error('homework_id'),
                            'message'     => form_error('message'),
                            'file'        => form_error('file'),
                        );
                        
                        $array = array('status' => '0', 'error' => $sss);
                    
                    } else {

                        $upload_path = $this->config->item('upload_path') . "/homework/assignment/";

                        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                            
                            $time     = md5($_FILES["file"]['name'] . microtime());
                            $fileInfo = pathinfo($_FILES["file"]["name"]);
                            $img_name = $time . '.' . $fileInfo['extension'];
                            
                            move_uploaded_file($_FILES["file"]["tmp_name"], $upload_path . $img_name);
                            
                            $data_insert = array(
                                'homework_id' => $this->input->post('homework_id'),
                                'student_id'  => $this->input->post('student_id'),
                                'message'     => $this->input->post('message'),
                                'docs'        => $img_name,
                                'file_name'   => $_FILES['file']['name'],
                            );

                            //$this->homework_model->add($data_insert);
                            $this->homework_model->save_homework($data_insert);
                        
                        }else {
                            
                            $data_insert = array(
                                'homework_id' => $this->input->post('homework_id'),
                                'student_id' => $this->input->post('student_id'),
                                'message' => $this->input->post('message')
                            );

                            //$this->homework_model->add($data_insert);
                            $this->homework_model->save_homework($data_insert);
                        }

                        $array = array('status' => '1', 'msg' => 'Success');
                    }
                    
                    json_output(200, $array);
                }
            }
        }
    }

    public function getTimeline()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $params = json_decode(file_get_contents('php://input'), true);

                    $school_id = $params['schoolId'];
                    $student_id = $params['studentId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $timeline   = $this->timeline_model->getTimeline($student_id);
                    
                    json_output($response['status'], $timeline);
                }
            }
        }
    }

     public function getOnlineExam()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $params     = json_decode(file_get_contents('php://input'), true);

                $school_id = $params['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }

                $response = $this->auth_model->auth();
                
                if($response['status'] == 200) {
                    
                    $student_id = $params['student_id'];
                    $result     = $this->student_model->get($student_id);
                    $respdata   = $this->onlineexam_model->getStudentexam($result->student_session_id);

                    $question = array();
                    
                    foreach ($respdata as $key => $value) {

                        $question = $this->onlineexam_model->getquestiondetails($value->id);
                        
                        if (!empty($question)) {
                            
                            $value->total_question    = $question->total_question;
                            $value->total_descriptive = $question->total_descriptive;
                        
                        } else {
                            
                            $value->total_question    = "0";
                            $value->total_descriptive = "0";
                        }
                        
                        $resp['onlineexam'][] = $value;
                    }

                    json_output($response['status'], $resp);
                }
            }
        }
    }
//ADDING DATA FOR TO REMOVE CODE 24-10
    // public function getOnlineExamQuestion()
    // {
    //     $method = $this->input->server('REQUEST_METHOD');
    //     if ($method != 'POST') {
    //         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
    //     } else {
            
    //         $check_auth_client = $this->auth_model->check_auth_client();
            
    //         if ($check_auth_client == true) {
                
    //             $params    = json_decode(file_get_contents('php://input'), true);
    //             $school_id = $params['schoolId'];

    //             if($school_id != 1000){

    //                 $this->switchDatabase($school_id);
    //             }

    //             $response = $this->auth_model->auth();
    //             if ($response['status'] == 200) {
                    
    //                 $student_id                    = $params['student_id'];
    //                 $recordid                      = $params['online_exam_id'];
    //                 $result                        = $this->student_model->get($student_id);
    //                 $onlineexam                    = array();
    //                 $exam                          = $this->onlineexam_model->get($recordid);
    //                 $onlineexam_student            = $this->onlineexam_model->examstudentsID($result->student_session_id, $exam['id']);
    //                 $exam['onlineexam_student_id'] = $onlineexam_student->id;
    //                 $exam['student_session_id']    = $onlineexam_student->student_session_id;
    //                 $exam['is_submitted']          = $onlineexam_student->is_submitted;

    //                 $exam['questions']                        = $this->onlineexam_model->getExamQuestions($exam['id'], $exam['is_random_question']);
    //                 $getStudentAttemts                        = $this->onlineexam_model->getStudentAttemts($onlineexam_student->id);
    //                 $onlineexam['exam_result_publish_status'] = $exam['publish_result'];
    //                 $onlineexam['exam_attempt_status']        = 0;

    //                 if (($exam['auto_publish_date'] != "0000-00-00" && $exam['auto_publish_date'] != null) && strtotime(date('Y-m-d')) >= strtotime($exam['auto_publish_date'])) {
    //                     $question_status                          = 1;
    //                     $onlineexam['exam_result_publish_status'] = 1;

    //                 } else if (strtotime(date('Y-m-d H:i:s')) >= strtotime(date($exam['exam_to']))) {

    //                     $question_status                   = 1;
    //                     $onlineexam['exam_attempt_status'] = 1;
    //                 } else if ($exam['attempt'] > $getStudentAttemts) {

    //                     $this->onlineexam_model->addStudentAttemts(array('onlineexam_student_id' => $onlineexam_student->id));
    //                 } else {

    //                     $question_status                   = 1;
    //                     $onlineexam['exam_attempt_status'] = 1;
    //                 }

    //                 $exam['status']             = $onlineexam;
    //                 $total_remaining_seconds    = round((strtotime($exam['exam_to']) - strtotime(date('Y-m-d H:i:s'))) / 3600 * 60 * 60, 1);
    //                 $exam_duration              = ($total_remaining_seconds < getSecondsFromHMS($exam['duration'])) ? getHMSFromSeconds($total_remaining_seconds) : $exam['duration'];
    //                 $exam['remaining_duration'] = $exam_duration;					
	// 				$total_descriptive=0;
	// 				$question = $this->onlineexam_model->getquestiondetails($exam['id']);
    //                     if (!empty($question)) {
    //                         $total_descriptive = $question->total_descriptive;
    //                     } else {
    //                         $total_descriptive = "0";
    //                     }
    //                     $exam['descriptive'] =$total_descriptive;				
					
    //                 json_output($response['status'], array('exam' => $exam));
    //             }
    //         }
    //     }
    // }
public function getOnlineExamQuestion()
{
    $method = $this->input->server('REQUEST_METHOD');
    if ($method != 'POST') {
        json_output(400, array('status' => 400, 'message' => 'Bad request.'));
    } else {

        $check_auth_client = $this->auth_model->check_auth_client();

        if ($check_auth_client == true) {

            $params    = json_decode(file_get_contents('php://input'), true);
            $school_id = $params['schoolId'];

            if ($school_id != 1000) {
                $this->switchDatabase($school_id);
            }

            $response = $this->auth_model->auth();

            if ($response['status'] == 200) {

                $student_id = $params['student_id'];
                $recordid   = $params['online_exam_id'];

                $result             = $this->student_model->get($student_id);
                $onlineexam         = array();
                $exam               = $this->onlineexam_model->get($recordid);
                $onlineexam_student = $this->onlineexam_model->examstudentsID($result->student_session_id, $exam['id']);

                $exam['onlineexam_student_id'] = $onlineexam_student->id;
                $exam['student_session_id']    = $onlineexam_student->student_session_id;
                $exam['is_submitted']          = $onlineexam_student->is_submitted;

                // 🔹 Fetch questions
                $exam['questions'] = $this->onlineexam_model->getExamQuestions($exam['id'], $exam['is_random_question']);

                // ✅ Decode HTML so the mobile app shows formatted text correctly
                if (!empty($exam['questions'])) {
                    foreach ($exam['questions'] as &$q) {
                        $q->question = strip_tags(html_entity_decode($q->question));
                        $q->opt_a = strip_tags(html_entity_decode($q->opt_a));
                        $q->opt_b = strip_tags(html_entity_decode($q->opt_b));
                        $q->opt_c = strip_tags(html_entity_decode($q->opt_c));
                        $q->opt_d = strip_tags(html_entity_decode($q->opt_d));
                        $q->opt_e = strip_tags(html_entity_decode($q->opt_e));


                        // ✅ Ensure image URLs are accessible in the mobile app
                        if (!empty($q->image)) {
                            $q->image = base_url('uploads/onlineexam_question_image/' . $q->image);
                        }
                    }
                }

                // 🔹 Student attempts logic
                $getStudentAttemts                        = $this->onlineexam_model->getStudentAttemts($onlineexam_student->id);
                $onlineexam['exam_result_publish_status'] = $exam['publish_result'];
                $onlineexam['exam_attempt_status']        = 0;

                if (($exam['auto_publish_date'] != "0000-00-00" && $exam['auto_publish_date'] != null) &&
                    strtotime(date('Y-m-d')) >= strtotime($exam['auto_publish_date'])) {
                    
                    $question_status                          = 1;
                    $onlineexam['exam_result_publish_status'] = 1;

                } else if (strtotime(date('Y-m-d H:i:s')) >= strtotime(date($exam['exam_to']))) {

                    $question_status                   = 1;
                    $onlineexam['exam_attempt_status'] = 1;
                } else if ($exam['attempt'] > $getStudentAttemts) {

                    $this->onlineexam_model->addStudentAttemts(array('onlineexam_student_id' => $onlineexam_student->id));
                } else {

                    $question_status                   = 1;
                    $onlineexam['exam_attempt_status'] = 1;
                }

                // 🔹 Remaining time calculation
                $exam['status'] = $onlineexam;

                $total_remaining_seconds = round((strtotime($exam['exam_to']) - strtotime(date('Y-m-d H:i:s'))) / 3600 * 60 * 60, 1);
                $exam_duration           = ($total_remaining_seconds < getSecondsFromHMS($exam['duration']))
                    ? getHMSFromSeconds($total_remaining_seconds)
                    : $exam['duration'];

                $exam['remaining_duration'] = $exam_duration;

                // 🔹 Descriptive question count
                $total_descriptive = 0;
                $question           = $this->onlineexam_model->getquestiondetails($exam['id']);
                if (!empty($question)) {
                    $total_descriptive = $question->total_descriptive;
                }
                $exam['descriptive'] = $total_descriptive;

                json_output($response['status'], array('exam' => $exam));
            }
        }
    }
}
//END
    // public function getOnlineExamResult()
    // {
    //     $method = $this->input->server('REQUEST_METHOD');
        
    //     if ($method != 'POST') {
            
    //         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
    //     } else {
            
    //         $check_auth_client = $this->auth_model->check_auth_client();
            
    //         if ($check_auth_client == true) {

    //             $params = json_decode(file_get_contents('php://input'), true);

    //             $school_id = $params['schoolId'];

    //             if($school_id != 1000){

    //                 $this->switchDatabase($school_id);
    //             }
                
    //             $response = $this->auth_model->auth();
                
    //             if ($response['status'] == 200) {
                    
    //                 $onlineexam_student_id = $params['onlineexam_student_id'];
                    
    //                 $exam_id = $params['exam_id'];

    //                 $exam = $this->onlineexam_model->get($exam_id);

    //                 $resp['question_result'] = $this->onlineexam_model->getResultByStudent($onlineexam_student_id,$exam_id);

    //                 $onlineexamStudent = $this->onlineexam_model->getExamByOnlineexamStudent($onlineexam_student_id);
    //                 $dispaly_negative_marks = $exam['is_neg_marking'];
                    
    //                 $exam_total_scored = 0;
    //                 $exam_total_marks = 0;
    //                 $exam_total_neg_marks = 0;
    //                 $correct_ans = 0;
    //                 $wrong_ans = 0;
    //                 $not_attempted = 0;
    //                 $total_question = 0;
    //                 $total_descriptive = 0;

    //                 if (!empty($resp['question_result'])) {
                        
    //                     $total_question = count($resp['question_result']);

    //                     foreach ($resp['question_result'] as $result_key => $question_value) {

    //                         $total_marks_json  = $this->getMarks($question_value);
    //                         $total_marks_array = json_decode($total_marks_json);
                            
    //                         $exam_total_marks  = $exam_total_marks + $total_marks_array->get_marks;
    //                         $exam_total_scored = $exam_total_scored + $total_marks_array->scr_marks;
                            
    //                         if ($question_value->question_type == "descriptive") {
                                
    //                             $total_descriptive++;
    //                         }

    //                         if ($question_value->select_option != null) {
                                
    //                             if ($question_value->question_type == "singlechoice" || $question_value->question_type == "true_false") {
                                    
    //                                 if ($question_value->select_option == $question_value->correct) {
                                        
    //                                     $correct_ans++;
                                    
    //                                 } else {
                                        
    //                                     $exam_total_neg_marks = $exam_total_neg_marks + $question_value->neg_marks;
    //                                     $wrong_ans++;
    //                                 }
                                
    //                             } elseif ($question_value->question_type == "multichoice") {

    //                                 if ($this->array_equal(json_decode($question_value->correct), json_decode($question_value->select_option))) {
                                        
    //                                     $correct_ans++;
                                    
    //                                 } else {
                                        
    //                                     $exam_total_neg_marks = $exam_total_neg_marks + $question_value->neg_marks;
    //                                     $wrong_ans++;
    //                                 }

    //                             }
                            
    //                         } else {
                                
    //                             $not_attempted++;
    //                         }

    //                     }
    //                 }
                    
    //                 if (!$dispaly_negative_marks) {
                        
    //                     $exam_total_neg_marks = 0;
    //                 }
                    
    //                 if ($exam_total_marks > 0) {
                        
    //                     $score = number_format(((($exam_total_scored - $exam_total_neg_marks) * 100) / $exam_total_marks), 2, '.', '');
                    
    //                 } else {
                        
    //                     $score = 0;
    //                 }

    //                 $exam['rank'] = $onlineexamStudent->rank;
    //                 $exam['correct_ans'] = $correct_ans;
    //                 $exam['wrong_ans'] = $wrong_ans;
    //                 $exam['not_attempted'] = $not_attempted;
    //                 $exam['total_question'] = $total_question;
    //                 $exam['total_descriptive'] = $total_descriptive;
    //                 $exam['exam_total_marks'] = $exam_total_marks;
    //                 $exam['exam_total_neg_marks'] = $exam_total_neg_marks;
    //                 $exam['exam_total_scored'] = $exam_total_scored - $exam_total_neg_marks;
    //                 $exam['score'] = $score;
    //                 $resp['exam'] = $exam;

    //                 json_output($response['status'], array('result' => $resp));
    //             }
    //         }
    //     }
    // }
    //adding data down code is original code 24-10 up code is original
// public function getOnlineExamResult()
// {
//     $method = $this->input->server('REQUEST_METHOD');

//     if ($method != 'POST') {
//         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
//     } else {
//         $check_auth_client = $this->auth_model->check_auth_client();

//         if ($check_auth_client == true) {
//             $params = json_decode(file_get_contents('php://input'), true);
//             $school_id = $params['schoolId'];

//             if ($school_id != 1000) {
//                 $this->switchDatabase($school_id);
//             }

//             $response = $this->auth_model->auth();

//             if ($response['status'] == 200) {
//                 $onlineexam_student_id = $params['onlineexam_student_id'];
//                 $exam_id = $params['exam_id'];

//                 $exam = $this->onlineexam_model->get($exam_id);
//                 $resp['question_result'] = $this->onlineexam_model->getResultByStudent($onlineexam_student_id, $exam_id);
//                 $onlineexamStudent = $this->onlineexam_model->getExamByOnlineexamStudent($onlineexam_student_id);

//                 $dispaly_negative_marks = $exam['is_neg_marking'];

//                 $exam_total_scored = 0;
//                 $exam_total_marks = 0;
//                 $exam_total_neg_marks = 0;
//                 $correct_ans = 0;
//                 $wrong_ans = 0;
//                 $not_attempted = 0;
//                 $total_question = 0;
//                 $total_descriptive = 0;

//                 if (!empty($resp['question_result'])) {
//                     $total_question = count($resp['question_result']);

//                     foreach ($resp['question_result'] as $result_key => $question_value) {
//                         $total_marks_json  = $this->getMarks($question_value);
//                         $total_marks_array = json_decode($total_marks_json);

//                         $exam_total_marks  += $total_marks_array->get_marks;
//                         $exam_total_scored += $total_marks_array->scr_marks;

//                         if ($question_value->question_type == "descriptive") {
//                             $total_descriptive++;
//                         }

//                         if (!empty($question_value->select_option)) {
//                             // Decode correct answers from DB (JSON array or string)
//                             $correct = json_decode($question_value->correct, true);
//                             if (!is_array($correct)) {
//                                 $correct = [$question_value->correct];
//                             }

//                             // Student selected option
//                             $selected = [$question_value->select_option];

//                             // Single choice / True False
//                             if ($question_value->question_type == "singlechoice" || $question_value->question_type == "true_false") {
//                                 if ($correct == $selected) {
//                                     $correct_ans++;
//                                     $resp['question_result'][$result_key]->is_correct = true;
//                                     $resp['question_result'][$result_key]->answer_status = "Correct";
//                                 } else {
//                                     $exam_total_neg_marks += $question_value->neg_marks;
//                                     $wrong_ans++;
//                                     $resp['question_result'][$result_key]->is_correct = false;
//                                     $resp['question_result'][$result_key]->answer_status = "Incorrect";
//                                 }
//                             }
//                             // Multi choice
//                             elseif ($question_value->question_type == "multichoice") {
//                                 sort($correct);
//                                 sort($selected);

//                                 if ($correct == $selected) {
//                                     $correct_ans++;
//                                     $resp['question_result'][$result_key]->is_correct = true;
//                                     $resp['question_result'][$result_key]->answer_status = "Correct";
//                                 } else {
//                                     $exam_total_neg_marks += $question_value->neg_marks;
//                                     $wrong_ans++;
//                                     $resp['question_result'][$result_key]->is_correct = false;
//                                     $resp['question_result'][$result_key]->answer_status = "Incorrect";
//                                 }
//                             }
//                         } else {
//                             // Not attempted
//                             $not_attempted++;
//                             $resp['question_result'][$result_key]->is_correct = false;
//                             $resp['question_result'][$result_key]->answer_status = "Not Attempted";
//                         }

//                         // 🔹 Mobile app compatibility
//                         $resp['question_result'][$result_key]->status = $resp['question_result'][$result_key]->answer_status;

//                         // Student selected option key
//                         $resp['question_result'][$result_key]->student_answer = $question_value->select_option;

//                         // Correct option keys
//                         $resp['question_result'][$result_key]->correct_answer = $correct;

//                         // Student answer text
//                         $resp['question_result'][$result_key]->student_answer_text =
//                             isset($question_value->{$question_value->select_option}) ? $question_value->{$question_value->select_option} : null;

//                         // Correct answer(s) text
//                         $resp['question_result'][$result_key]->correct_answer_text = array_map(function ($optKey) use ($question_value) {
//                             return isset($question_value->{$optKey}) ? $question_value->{$optKey} : $optKey;
//                         }, $correct);

//                         // 🔹 EXTRA fields for mobile app (fallback support)
//                         $resp['question_result'][$result_key]->Answer = $resp['question_result'][$result_key]->student_answer_text;
//                         $resp['question_result'][$result_key]->Correct_Answer = $resp['question_result'][$result_key]->correct_answer_text;
//                         $resp['question_result'][$result_key]->Answer_Status = $resp['question_result'][$result_key]->answer_status;
//                     }
//                 }

//                 if (!$dispaly_negative_marks) {
//                     $exam_total_neg_marks = 0;
//                 }

//                 if ($exam_total_marks > 0) {
//                     $score = number_format(((($exam_total_scored - $exam_total_neg_marks) * 100) / $exam_total_marks), 2, '.', '');
//                 } else {
//                     $score = 0;
//                 }

//                 // Exam summary
//                 $exam['rank'] = $onlineexamStudent->rank;
//                 $exam['correct_ans'] = $correct_ans;
//                 $exam['wrong_ans'] = $wrong_ans;
//                 $exam['not_attempted'] = $not_attempted;
//                 $exam['total_question'] = $total_question;
//                 $exam['total_descriptive'] = $total_descriptive;
//                 $exam['exam_total_marks'] = $exam_total_marks;
//                 $exam['exam_total_neg_marks'] = $exam_total_neg_marks;
//                 $exam['exam_total_scored'] = $exam_total_scored - $exam_total_neg_marks;
//                 $exam['score'] = $score;

//                 $resp['exam'] = $exam;

//                 json_output($response['status'], array('result' => $resp));
//             }
//         }
//     }
// }
public function getOnlineExamResult()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, array('status' => 400, 'message' => 'Bad request.'));
    } else {
        $check_auth_client = $this->auth_model->check_auth_client();

        if ($check_auth_client == true) {
            $params = json_decode(file_get_contents('php://input'), true);
            $school_id = $params['schoolId'];

            if ($school_id != 1000) {
                $this->switchDatabase($school_id);
            }

            $response = $this->auth_model->auth();

            if ($response['status'] == 200) {
                $onlineexam_student_id = $params['onlineexam_student_id'];
                $exam_id = $params['exam_id'];

                $exam = $this->onlineexam_model->get($exam_id);
                $resp['question_result'] = $this->onlineexam_model->getResultByStudent($onlineexam_student_id, $exam_id);
                $onlineexamStudent = $this->onlineexam_model->getExamByOnlineexamStudent($onlineexam_student_id);

                $dispaly_negative_marks = $exam['is_neg_marking'];

                $exam_total_scored = 0;
                $exam_total_marks = 0;
                $exam_total_neg_marks = 0;
                $correct_ans = 0;
                $wrong_ans = 0;
                $not_attempted = 0;
                $total_question = 0;
                $total_descriptive = 0;

                if (!empty($resp['question_result'])) {
                    $total_question = count($resp['question_result']);

                    foreach ($resp['question_result'] as $result_key => $question_value) {
                        $total_marks_json  = $this->getMarks($question_value);
                        $total_marks_array = json_decode($total_marks_json);

                        $exam_total_marks  += $total_marks_array->get_marks;
                        $exam_total_scored += $total_marks_array->scr_marks;

                        if ($question_value->question_type == "descriptive") {
                            $total_descriptive++;
                        }

                        if (!empty($question_value->select_option)) {
                            // Decode correct answers from DB (JSON array or string)
                            $correct = json_decode($question_value->correct, true);
                            if (!is_array($correct)) {
                                $correct = [$question_value->correct];
                            }

                            // Student selected option
                            $selected = [$question_value->select_option];

                            // Single choice / True False
                            if ($question_value->question_type == "singlechoice" || $question_value->question_type == "true_false") {
                                if ($correct == $selected) {
                                    $correct_ans++;
                                    $resp['question_result'][$result_key]->is_correct = true;
                                    $resp['question_result'][$result_key]->answer_status = "Correct";
                                } else {
                                    $exam_total_neg_marks += $question_value->neg_marks;
                                    $wrong_ans++;
                                    $resp['question_result'][$result_key]->is_correct = false;
                                    $resp['question_result'][$result_key]->answer_status = "Incorrect";
                                }
                            }
                            // Multi choice
                            elseif ($question_value->question_type == "multichoice") {
                                sort($correct);
                                sort($selected);

                                if ($correct == $selected) {
                                    $correct_ans++;
                                    $resp['question_result'][$result_key]->is_correct = true;
                                    $resp['question_result'][$result_key]->answer_status = "Correct";
                                } else {
                                    $exam_total_neg_marks += $question_value->neg_marks;
                                    $wrong_ans++;
                                    $resp['question_result'][$result_key]->is_correct = false;
                                    $resp['question_result'][$result_key]->answer_status = "Incorrect";
                                }
                            }
                        } else {
                            // Not attempted
                            $not_attempted++;
                            $resp['question_result'][$result_key]->is_correct = false;
                            $resp['question_result'][$result_key]->answer_status = "Not Attempted";
                        }

                        // ✅✅✅ CRITICAL FIX: PROPER HTML CLEANING ✅✅✅
                        // First, let's check what fields actually exist
                        $question_fields = ['question', 'opt_a', 'opt_b', 'opt_c', 'opt_d', 'opt_e', 'opt_f', 'option_a', 'option_b', 'option_c', 'option_d', 'option_e', 'option_f'];
                        
                        foreach ($question_fields as $field) {
                            if (isset($question_value->$field) && !empty($question_value->$field)) {
                                // Debug: Log original value
                                error_log("Before cleaning - $field: " . $question_value->$field);
                                
                                // Clean the HTML
                                $cleaned_value = $this->cleanHtmlContent($question_value->$field);
                                
                                // Debug: Log cleaned value
                                error_log("After cleaning - $field: " . $cleaned_value);
                                
                                $resp['question_result'][$result_key]->$field = $cleaned_value;
                            }
                        }

                        // Also clean student answer text if it exists
                        if (isset($question_value->select_option) && isset($question_value->{$question_value->select_option})) {
                            $option_field = $question_value->select_option;
                            if (isset($question_value->$option_field)) {
                                $resp['question_result'][$result_key]->student_answer_text = $this->cleanHtmlContent($question_value->$option_field);
                            }
                        }

                        // Clean correct answer text
                       // Clean correct answer text (handles True/False too)
                if (isset($correct) && is_array($correct)) {
                    $cleaned_correct_answers = [];

                    foreach ($correct as $correct_key) {
                        // ✅ For True/False type, correct answers may be stored as "True" or "False"
                        if ($question_value->question_type == "true_false") {
                            if (strtolower($correct_key) == "true") {
                                $cleaned_correct_answers[] = "True";
                            } elseif (strtolower($correct_key) == "false") {
                                $cleaned_correct_answers[] = "False";
                            } else {
                                $cleaned_correct_answers[] = $correct_key;
                            }
                        } 
                        // ✅ For other question types, get option text (opt_a, opt_b, etc.)
                        elseif (isset($question_value->$correct_key)) {
                            $cleaned_correct_answers[] = $this->cleanHtmlContent($question_value->$correct_key);
                        } else {
                            $cleaned_correct_answers[] = $correct_key;
                        }
                    }

                    // Ensure correct_answer_text always has at least one clean string (not N/A)
                    if (empty($cleaned_correct_answers)) {
                        $cleaned_correct_answers[] = "N/A";
                    }

                    $resp['question_result'][$result_key]->correct_answer_text = $cleaned_correct_answers;
                }


                        // 🔹 Mobile app compatibility
                        $resp['question_result'][$result_key]->status = $resp['question_result'][$result_key]->answer_status;
                        $resp['question_result'][$result_key]->student_answer = $question_value->select_option;
                        $resp['question_result'][$result_key]->correct_answer = $correct;
                        $resp['question_result'][$result_key]->Answer = $resp['question_result'][$result_key]->student_answer_text;
                        $resp['question_result'][$result_key]->Correct_Answer = $resp['question_result'][$result_key]->correct_answer_text;
                        $resp['question_result'][$result_key]->Answer_Status = $resp['question_result'][$result_key]->answer_status;
                    }
                }

                if (!$dispaly_negative_marks) {
                    $exam_total_neg_marks = 0;
                }

                if ($exam_total_marks > 0) {
                    $score = number_format(((($exam_total_scored - $exam_total_neg_marks) * 100) / $exam_total_marks), 2, '.', '');
                } else {
                    $score = 0;
                }

                // Exam summary
                $exam['rank'] = $onlineexamStudent->rank;
                $exam['correct_ans'] = $correct_ans;
                $exam['wrong_ans'] = $wrong_ans;
                $exam['not_attempted'] = $not_attempted;
                $exam['total_question'] = $total_question;
                $exam['total_descriptive'] = $total_descriptive;
                $exam['exam_total_marks'] = $exam_total_marks;
                $exam['exam_total_neg_marks'] = $exam_total_neg_marks;
                $exam['exam_total_scored'] = $exam_total_scored - $exam_total_neg_marks;
                $exam['score'] = $score;

                $resp['exam'] = $exam;

                json_output($response['status'], array('result' => $resp));
            }
        }
    }
}

private function cleanHtmlContent($text)
{
    if (empty($text)) {
        return $text;
    }
    
    // If it's already clean, return as is
    if (strip_tags($text) === $text) {
        return $text;
    }
    
    // Multiple passes to ensure all HTML is cleaned
    $cleaned = $text;
    
    // First: Decode HTML entities
    $cleaned = html_entity_decode($cleaned, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
    // Second: Remove all HTML tags
    $cleaned = strip_tags($cleaned);
    
    // Third: Decode again in case there were nested entities
    $cleaned = html_entity_decode($cleaned, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
    // Fourth: Remove any remaining special characters
    $cleaned = preg_replace('/<[^>]*>/', '', $cleaned);
    
    // Trim whitespace
    $cleaned = trim($cleaned);
    
    return $cleaned;
}
//end

//answer, status, answer_status  check this all for incorrect to correct
    //end

    // public function saveOnlineExam()
    // {
    //     $method = $this->input->server('REQUEST_METHOD');
        
    //     if ($method != 'POST') {
            
    //         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
    //     } else {
            
    //         $check_auth_client = $this->auth_model->check_auth_client();
            
    //         if ($check_auth_client == true) {
                
    //             $response = $this->auth_model->auth();
                
    //             if ($response['status'] == 200) {

    //                 $params = json_decode(file_get_contents('php://input'), true);

    //                 $_POST = $params;

    //                 $question_rows = $this->input->post('rows');

    //                 foreach ($question_rows as $question_key => $question_value) {
                        
    //                     if ($question_value->question_type == "descriptive") {
                            
    //                         $qid = $question_value->onlineexam_question_id;
                            
    //                         if ((isset($_FILES["attachment_" . $qid]) && !empty($_FILES["attachment_" . $qid]['name']))) {
                
    //                             $file_name        = $_FILES["attachment_" . $qid]["name"];
    //                             $fileInfo         = pathinfo($_FILES["attachment_" . $qid]["name"]);
    //                             $upload_file_name = time() . uniqid(rand()) . '.' . $fileInfo['extension'];
    //                             $upload_path = $this->config->item('upload_path') . "/onlinexam_images/";

    //                             move_uploaded_file($_FILES["attachment_" . $qid]["tmp_name"], $upload_path.$upload_file_name);
    //                             $question_value->attachment_name        = $file_name;
    //                             $question_value->attachment_upload_name = $upload_file_name;
                    
    //                         }else{
                                
    //                             $question_value->attachment_name        = "";
    //                             $question_value->attachment_upload_name = "";    
    //                         }
                        
    //                     }else{
                            
    //                         $question_value->attachment_name        = "";
    //                         $question_value->attachment_upload_name = "";
    //                     }

    //                     unset($question_value->question_type);
    //                 }

    //                 $onlineexam_student_id = $this->input->post('onlineexam_student_id');

    //                 $resp = array();
                    
    //                 if (!empty($question_rows)) {
                        
    //                     $save_result = array();

    //                     $insert_result = $this->onlineexam_model->add($question_rows, $onlineexam_student_id);
                        
    //                     $this->onlineexam_model->updateExamSubmitted($onlineexam_student_id);
                        
    //                     if ($insert_result == 1) {
                            
    //                         $resp = array('status' => 1, 'msg' => 'record inserted');
                        
    //                     } else if ($insert_result == 2) {
                            
    //                         $resp = array('status' => 2, 'msg' => 'record already submitted');
                        
    //                     } else if ($insert_result == 0) {
                            
    //                         $resp = array('status' => 2, 'msg' => 'something wrong');
    //                     }
                    
    //                 } else {
                        
    //                     $this->onlineexam_model->updateExamSubmitted($onlineexam_student_id);
                        
    //                     $resp = array('status' => 1, 'msg' => 'record inserted');
    //                 }

    //                 json_output($response['status'], $resp);
    //             }
    //         }
    //     }
    // }
    //adding
//     public function saveOnlineExam()
// {
//     $method = $this->input->server('REQUEST_METHOD');

//     if ($method != 'POST') {
//         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
//     } else {
//         $check_auth_client = $this->auth_model->check_auth_client();

//         if ($check_auth_client == true) {
//             $response = $this->auth_model->auth();

//             if ($response['status'] == 200) {

//                 $params = json_decode(file_get_contents('php://input'), true);

//                 $_POST = $params;

//                 $question_rows = $this->input->post('rows');

//                 if (!empty($question_rows)) {
//                     foreach ($question_rows as $question_key => $question_value) {

//                         // ✅ Ensure $question_value is treated as object
//                         $question_value = (object)$question_value;

//                         // ✅ Auto-detect question_type if missing
//                         if (!isset($question_value->question_type)) {
//                             if (isset($question_value->descriptive_answer) && $question_value->descriptive_answer != "") {
//                                 $question_value->question_type = "descriptive";
//                             } elseif (isset($question_value->select_option)) {
//                                 // Assume MCQ/True-False both come as select_option
//                                 $question_value->question_type = "mcq";  
//                             } else {
//                                 $question_value->question_type = "unknown";
//                             }
//                         }

//                         // ✅ Handle descriptive type (with optional attachment)
//                         if ($question_value->question_type == "descriptive") {
//                             $qid = $question_value->onlineexam_question_id;

//                             if ((isset($_FILES["attachment_" . $qid]) && !empty($_FILES["attachment_" . $qid]['name']))) {

//                                 $file_name        = $_FILES["attachment_" . $qid]["name"];
//                                 $fileInfo         = pathinfo($file_name);
//                                 $upload_file_name = time() . uniqid(rand()) . '.' . $fileInfo['extension'];
//                                 $upload_path      = $this->config->item('upload_path') . "/onlinexam_images/";

//                                 if (!is_dir($upload_path)) {
//                                     mkdir($upload_path, 0777, true);
//                                 }

//                                 move_uploaded_file($_FILES["attachment_" . $qid]["tmp_name"], $upload_path . $upload_file_name);

//                                 $question_value->attachment_name        = $file_name;
//                                 $question_value->attachment_upload_name = $upload_file_name;

//                             } else {
//                                 $question_value->attachment_name        = "";
//                                 $question_value->attachment_upload_name = "";
//                             }
//                         } else {
//                             $question_value->attachment_name        = "";
//                             $question_value->attachment_upload_name = "";
//                         }

//                         // ✅ Remove question_type before saving
//                         unset($question_value->question_type);

//                         // Replace back in rows
//                         $question_rows[$question_key] = $question_value;
//                     }
//                 }

//                 $onlineexam_student_id = $this->input->post('onlineexam_student_id');

//                 $resp = array();

//                 if (!empty($question_rows)) {
//                     $insert_result = $this->onlineexam_model->add($question_rows, $onlineexam_student_id);

//                     $this->onlineexam_model->updateExamSubmitted($onlineexam_student_id);

//                     if ($insert_result == 1) {
//                         $resp = array('status' => 1, 'msg' => 'record inserted');
//                     } elseif ($insert_result == 2) {
//                         $resp = array('status' => 2, 'msg' => 'record already submitted');
//                     } else {
//                         $resp = array('status' => 0, 'msg' => 'something went wrong');
//                     }
//                 } else {
//                     $this->onlineexam_model->updateExamSubmitted($onlineexam_student_id);
//                     $resp = array('status' => 1, 'msg' => 'record inserted');
//                 }

//                 json_output($response['status'], $resp);
//             }
//         }
//     }
// }

    //end 
    //ADDING DATA FOR DESPRITIVE TO WORK TOTAL UP CODE IS ORIGINAL SECOND CODE IS MODIFYED THIS IS NEW CODE 31-10-25
    public function saveOnlineExam()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        return;
    }

    $check_auth_client = $this->auth_model->check_auth_client();
    if ($check_auth_client != true) {
        json_output(401, array('status' => 401, 'message' => 'Unauthorized'));
        return;
    }

    $response = $this->auth_model->auth();
    if ($response['status'] != 200) {
        json_output($response['status'], array('status' => $response['status'], 'message' => 'Auth failed'));
        return;
    }

    $params = json_decode(file_get_contents('php://input'), true);
    // Allow both JSON body and $_FILES for attachments
    if (is_array($params)) {
        $_POST = $params;
    }

    $question_rows = $this->input->post('rows');
    $onlineexam_student_id = $this->input->post('onlineexam_student_id');

    $resp = array();

    if (!empty($question_rows) && is_array($question_rows)) {
        // Normalize and sanitize each row
        foreach ($question_rows as $k => $row) {
            // ensure object for convenience
            $q = (object)$row;

            // Required DB fields
            $normalized = array();

            // ensure question id exists
            $normalized['onlineexam_question_id'] = isset($q->onlineexam_question_id) ? intval($q->onlineexam_question_id) : 0;

            // select_option: for MCQ use provided value, for descriptive keep empty or set 'descriptive'
            $normalized['select_option'] = isset($q->select_option) && $q->select_option !== null ? $this->db->escape_str($q->select_option) : '';

            // marks: numeric (if provided)
            $normalized['marks'] = isset($q->marks) ? floatval($q->marks) : 0.00;

            // remark: use descriptive_answer if present (student's text answer)
            if (isset($q->descriptive_answer)) {
                // strip dangerous HTML but preserve text
                $normalized['remark'] = $this->db->escape_str(strip_tags(html_entity_decode($q->descriptive_answer)));
            } elseif (isset($q->remark)) {
                $normalized['remark'] = $this->db->escape_str(strip_tags(html_entity_decode($q->remark)));
            } else {
                $normalized['remark'] = '';
            }

            // Attachment handling: mobile clients may send:
            // - multipart file in $_FILES["attachment_<qid>"]
            // - or base64 in a field 'attachment_base64'
            $normalized['attachment_name'] = '';
            $normalized['attachment_upload_name'] = '';

            $qid = $normalized['onlineexam_question_id'];

            // 1) Check multipart files (traditional web)
            if (isset($_FILES["attachment_" . $qid]) && !empty($_FILES["attachment_" . $qid]['name'])) {
                $file_name = $_FILES["attachment_" . $qid]["name"];
                $fileInfo = pathinfo($file_name);
                $upload_file_name = time() . uniqid(rand()) . '.' . $fileInfo['extension'];
                $upload_path = FCPATH . "uploads/onlinexam_images/";

                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }

                if (move_uploaded_file($_FILES["attachment_" . $qid]["tmp_name"], $upload_path . $upload_file_name)) {
                    $normalized['attachment_name'] = $this->db->escape_str($file_name);
                    $normalized['attachment_upload_name'] = $this->db->escape_str($upload_file_name);
                }
            }
            // 2) Check base64 payload (mobile)
            elseif (isset($q->attachment_base64) && !empty($q->attachment_base64)) {
                // expected structure: data:<mime>;base64,<payload> OR plain base64
                $b64 = $q->attachment_base64;
                if (preg_match('/^data:(.*?);base64,(.*)$/', $b64, $m)) {
                    $payload = $m[2];
                    $mime = $m[1];
                    // attempt to determine extension
                    $ext = '';
                    if ($mime == 'image/jpeg' || $mime == 'image/jpg') $ext = 'jpg';
                    elseif ($mime == 'image/png') $ext = 'png';
                    elseif ($mime == 'image/gif') $ext = 'gif';
                    else $ext = 'bin';
                } else {
                    // unknown mime, try jpeg
                    $payload = $b64;
                    $ext = 'jpg';
                }

                $upload_file_name = time() . uniqid(rand()) . '.' . $ext;
                $upload_path = FCPATH . "uploads/onlinexam_images/";
                if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

                $decoded = base64_decode($payload);
                if ($decoded !== false) {
                    file_put_contents($upload_path . $upload_file_name, $decoded);
                    $normalized['attachment_name'] = $this->db->escape_str(isset($q->attachment_name) ? $q->attachment_name : 'attachment.' . $ext);
                    $normalized['attachment_upload_name'] = $this->db->escape_str($upload_file_name);
                }
            }

            // store additional meta if present
            $normalized['created_at'] = date('Y-m-d H:i:s');

            // keep original indices (so mapping is easy in model)
            $question_rows[$k] = $normalized;
        }

        // call model to insert
        $insert_result = $this->onlineexam_model->add($question_rows, $onlineexam_student_id);

        // if model returns success codes keep same behavior
        $this->onlineexam_model->updateExamSubmitted($onlineexam_student_id);

        if ($insert_result === 1) {
            $resp = array('status' => 1, 'msg' => 'record inserted');
        } elseif ($insert_result === 2) {
            $resp = array('status' => 2, 'msg' => 'record already submitted');
        } else {
            $resp = array('status' => 0, 'msg' => 'something went wrong');
        }
    } else {
        // no rows submitted - still mark submitted
        $this->onlineexam_model->updateExamSubmitted($onlineexam_student_id);
        $resp = array('status' => 1, 'msg' => 'record inserted');
    }

    json_output($response['status'], $resp);
}
    //END

    public function getExamList(){

        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $params    = json_decode(file_get_contents('php://input'), true);
                $school_id = $params['schoolId'];
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $student_id           = $params['student_id'];
                    $result               = $this->student_model->get($student_id);
                    $examSchedule         = $this->examgroup_model->studentExams($result->student_session_id);
                    $data['examSchedule'] = $examSchedule;
                    json_output($response['status'], $data);
                }
            }
        }
    }

    public function getExamSchedule()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params = json_decode(file_get_contents('php://input'), true);
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $exam_id               = $params['exam_group_class_batch_exam_id'];
                    $exam_subjects         = $this->examgroup_model->getExamSubjects($exam_id);
                    $data['exam_subjects'] = $exam_subjects;

                    json_output($response['status'], $data);
                }
            }
        }
    }

    public function getNotifications()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params = json_decode(file_get_contents('php://input'), true);

                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $type = $params['type'];
                    $student_id = $params['student_id'];
                    $resp = $this->webservice_model->getNotifications($type,$student_id);
                    
                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function getSubjectList()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
                    
                    $params     = json_decode(file_get_contents('php://input'), true);

                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $class_id   = $params['class_id'];
                    $section_id = $params['section_id'];
                    $resp       = $this->subjecttimetable_model->getSubjects($class_id, $section_id);
                    $subjects   = array();
                    
                    if (!empty($resp)) {

                        foreach ($resp as $res_key => $res_value) {

                            $subjects[] = array(
                                'subject_id' => $res_value->subject_id,
                                'subject'    => $res_value->subject_name,
                                'code'       => $res_value->code,
                                'type'       => $res_value->type,
                            );
                        }
                    }

                    json_output($response['status'], array('result_list' => $subjects));
                }
            }
        }
    }

    public function getSubjectTimetable()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params     = json_decode(file_get_contents('php://input'), true);
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $class_id   = $params['class_id'];
                    $section_id = $params['section_id'];
                    $subject_id = $params['subject_id'];
                    $resp       = $this->subjecttimetable_model->getSubjectTimetable($class_id, $section_id, $subject_id);
                    $subjects   = array();

                    json_output($response['status'], array('result_list' => $resp));
                }
            }
        }
    }

    // public function getTeachersList()
    // {
    //     $method = $this->input->server('REQUEST_METHOD');
    //     if ($method != 'POST') {
    //         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
    //     } else {
    //         $check_auth_client = $this->auth_model->check_auth_client();
    //         if ($check_auth_client == true) {
                
    //             $params = json_decode(file_get_contents('php://input'), true);

    //             $school_id = $params['schoolId'];

    //             $response = $this->auth_model->auth();

    //             if ($response['status'] == 200) {

    //                 if($school_id != 1000){

    //                     $this->switchDatabase($school_id);
    //                 }

    //                 $user_id    = $params['user_id'];
    //                 $class_id   = $params['class_id'];
    //                 $section_id = $params['section_id'];
                    
    //                 $users_id = $this->input->get_request_header('User-ID', true);
    //                 $query = "SELECT student_session . class_id,student_session . section_id FROM `users` JOIN student_session ON student_session.student_id = user_id WHERE users.id ='" . $users_id . "' and session_id=".$this->current_session;
    //                 $querys = $this->db->query($query);
    //                 $res=  $querys->row();
                    
    //                 if (empty($class_id)) {

    //                     $class_id = $res->class_id;
    //                 }

    //                 if (empty($section_id)) {

    //                     $section_id =  $res->section_id;
                 
    //                 }  if (empty($user_id)) {

    //                     $user_id = $users_id;
    //                 }
        
    //                 $resp = $this->subjecttimetable_model->getTeachers($class_id, $section_id);
                    

    //                 $class_teacher = array();
                    
    //                 if (!empty($resp)) {

    //                     foreach ($resp as $res_key => $res_value) {
    //                         $is_duplicate = false;
    //                         $rating       = $this->subjecttimetable_model->user_rating($user_id, $res_value->staff_id);
    //                         $rate         = 0;
    //                         if ($rating) {
    //                             $rate = $rating->rate;
    //                         }

    //                         if (is_null($res_value->day)) {
    //                             $total_row = checkDuplicateTeacher($resp, $res_value->staff_id);
    //                             if ($total_row > 1) {
    //                                 $is_duplicate = true;
    //                             }
    //                         }
    //                         if (!$is_duplicate) {
    //                             if (array_key_exists($res_value->staff_id, $class_teacher)) {

    //                                 $class_teacher[$res_value->staff_id]['subjects'][] = array(
    //                                     'subject_id'   => $res_value->subject_id,
    //                                     'subject_name' => $res_value->subject_name,
    //                                     'code'         => $res_value->code,
    //                                     'type'         => $res_value->type,
    //                                     'day'          => $res_value->day,
    //                                     'time_from'    => $res_value->time_from,
    //                                     'time_to'      => $res_value->time_to,
    //                                     'room_no'      => $res_value->room_no,
    //                                 );
    //                             } else {

    //                                 $class_teacher[$res_value->staff_id] = array(
    //                                     'employee_id'      => $res_value->employee_id,
    //                                     'staff_id'         => $res_value->staff_id,
    //                                     'staff_name'       => $res_value->staff_name,
    //                                     'staff_surname'    => $res_value->staff_surname,
    //                                     'contact_no'       => '',
    //                                     'email'            => $res_value->email,
    //                                     'class_teacher_id' => $res_value->class_teacher_id,
    //                                     'rate'             => $rate,
    //                                     'subjects'         => array(),
    //                                 );
    //                                 if (!is_null($res_value->day)) {
    //                                     $class_teacher[$res_value->staff_id]['subjects'][] = array(
    //                                         'subject_id'   => $res_value->subject_id,
    //                                         'subject_name' => $res_value->subject_name,
    //                                         'code'         => $res_value->code,
    //                                         'type'         => $res_value->type,
    //                                         'day'          => $res_value->day,
    //                                         'time_from'    => $res_value->time_from,
    //                                         'time_to'      => $res_value->time_to,
    //                                         'room_no'      => $res_value->room_no,
    //                                     );
    //                                 }
    //                             }
    //                         }
    //                     }
    //                 }
                    
    //                 json_output($response['status'], array('result_list' => $class_teacher,'school_id' => $school_id));
    //             }
    //         }
    //     }
    // }

//ADDING DATA FOR getTeacher function 10-10 UP CODE IS ORIGINAL CODE 2619-2732 
//TO CHNAGE FOR RATING CODE IS IN NOTES - TEXTS.
public function getTeachersList()
{
    $method = $this->input->server('REQUEST_METHOD');
    if ($method != 'POST') {
        json_output(400, array('status' => 400, 'message' => 'Bad request.'));
    } else {
        $check_auth_client = $this->auth_model->check_auth_client();
        if ($check_auth_client == true) {
            
            $params = json_decode(file_get_contents('php://input'), true);
            $school_id = $params['schoolId'];

            $response = $this->auth_model->auth();

            if ($response['status'] == 200) {

                if($school_id != 1000){
                    $this->switchDatabase($school_id);
                }

                $student_id = $params['student_id']; // Get student_id from params
                
                // Get student details to find class and section
                $student_result = $this->student_model->get($student_id);
                $class_id = $student_result->class_id;
                $section_id = $student_result->section_id;
                
                // You'll need to add this function to your model
                $resp = $this->subjecttimetable_model->getTeachers($class_id, $section_id);
                
                $class_teacher = array();
                
                if (!empty($resp)) {
                    foreach ($resp as $res_key => $res_value) {
                        $is_duplicate = false;
                        $rating       = $this->subjecttimetable_model->user_rating($student_id, $res_value->staff_id);
                        $rate         = 0;
                        if ($rating) {
                            $rate = $rating->rate;
                        }

                        if (is_null($res_value->day)) {
                            $total_row = checkDuplicateTeacher($resp, $res_value->staff_id);
                            if ($total_row > 1) {
                                $is_duplicate = true;
                            }
                        }
                        if (!$is_duplicate) {
                            if (array_key_exists($res_value->staff_id, $class_teacher)) {
                                $class_teacher[$res_value->staff_id]['subjects'][] = array(
                                    'subject_id'   => $res_value->subject_id,
                                    'subject_name' => $res_value->subject_name,
                                    'code'         => $res_value->code,
                                    'type'         => $res_value->type,
                                    'day'          => $res_value->day,
                                    'time_from'    => $res_value->time_from,
                                    'time_to'      => $res_value->time_to,
                                    'room_no'      => $res_value->room_no,
                                );
                            } else {
                                $class_teacher[$res_value->staff_id] = array(
                                    'employee_id'      => $res_value->employee_id,
                                    'staff_id'         => $res_value->staff_id,
                                    'staff_name'       => $res_value->staff_name,
                                    'staff_surname'    => $res_value->staff_surname,
                                    'contact_no'       => '',
                                    'email'            => $res_value->email,
                                    'class_teacher_id' => $res_value->class_teacher_id,
                                    'rate'             => $rate,
                                    'subjects'         => array(),
                                );
                                if (!is_null($res_value->day)) {
                                    $class_teacher[$res_value->staff_id]['subjects'][] = array(
                                        'subject_id'   => $res_value->subject_id,
                                        'subject_name' => $res_value->subject_name,
                                        'code'         => $res_value->code,
                                        'type'         => $res_value->type,
                                        'day'          => $res_value->day,
                                        'time_from'    => $res_value->time_from,
                                        'time_to'      => $res_value->time_to,
                                        'room_no'      => $res_value->room_no,
                                    );
                                }
                            }
                        }
                    }
                }
                
                json_output($response['status'], array('result_list' => $class_teacher,'school_id' => $school_id));
            }
        }
    }
}
//END
    public function getClassTimetable()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params     = json_decode(file_get_contents('php://input'), true);
                    
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $user_id    = $params['user_id'];
                    $class_id   = $params['class_id'];
                    $section_id = $params['section_id'];
                    $resp       = $this->subjecttimetable_model->getTeachers($class_id, $section_id);

                    $class_teacher = array();
                   
                    if (!empty($resp)) {

                        foreach ($resp as $res_key => $res_value) {
                            $is_duplicate = false;
                            $rating       = $this->subjecttimetable_model->user_rating($user_id, $res_value->staff_id);
                            $rate         = 0;
                            if ($rating) {
                                $rate = $rating->rate;
                            }

                            if (is_null($res_value->day)) {
                                $total_row = checkDuplicateTeacher($resp, $res_value->staff_id);
                                if ($total_row > 1) {
                                    $is_duplicate = true;
                                }
                            }
                            if (!$is_duplicate) {

                                $class_teacher[] = array(
                                    'staff_id'         => $res_value->staff_id,
                                    'staff_name'       => $res_value->staff_name,
                                    'staff_surname'    => $res_value->staff_surname,
                                    'contact_no'       => $res_value->contact_no,
                                    'class_teacher_id' => $res_value->class_teacher_id,
                                    'subject_id'       => $res_value->subject_id,
                                    'subject_name'     => $res_value->subject_name,
                                    'code'             => $res_value->code,
                                    'type'             => $res_value->type,
                                    'day'              => $res_value->day,
                                    'time_from'        => $res_value->time_from,
                                    'time_to'          => $res_value->time_to,
                                    'room_no'          => $res_value->room_no,
                                    'rate'             => $rate,
                                );
                            }
                        }
                    }

                    json_output($response['status'], array('result_list' => $class_teacher));
                }
            }
        }
    }

    public function getTeacherSubject()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params = json_decode(file_get_contents('php://input'), true);
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $staff_id   = $params['staff_id'];
                    $class_id   = $params['class_id'];
                    $section_id = $params['section_id'];
                    $resp       = $this->subjecttimetable_model->getTeacherSubject($class_id, $section_id, $staff_id);

                    json_output($response['status'], array('result_list' => $resp));
                }
            }
        }
    }

    public function addStaffRating()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params = json_decode(file_get_contents('php://input'), true);
                    
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $data   = array(
                        'user_id'  => $params['user_id'],
                        'staff_id' => $params['staff_id'],
                        'rate'     => $params['rate'],
                        'comment'  => $params['comment'],
                        'role'     => 'student',
                    );

                    $insert_result = $this->subjecttimetable_model->add_rating($data);
                    
                    if ($insert_result) {
                        
                        $resp = array('status' => 1, 'msg' => 'Inserted');
                    
                    } else {
                        
                        $resp = array('status' => 0, 'msg' => 'Rating Submited Successfully');
                    }

                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function getLibraryBooks()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'GET') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $params    = json_decode(file_get_contents('php://input'), true);
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $resp = $this->webservice_model->getLibraryBooks();
                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function getLibraryBookIssued()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $params  = json_decode(file_get_contents('php://input'), true);

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $studentId   = $params['studentId'];
                    $member_type = "student";
                    $resp        = $this->librarymember_model->checkIsMember($member_type, $studentId);

                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function getTransportroute()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $params = json_decode(file_get_contents('php://input'), true);

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $student_id   = $params['student_id'];
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $student      = $this->student_model->get($student_id);
                    $vec_route_id = $student->vehroute_id;
                    $listroute    = $this->vehroute_model->listroute();

                    if ($vec_route_id != "") {
                        
                        if (!empty($listroute)) {
                            
                            foreach ($listroute as $listroute_key => $listroute_value) {

                                if (!empty($listroute_value['vehicles'])) {
                                    
                                    foreach ($listroute_value['vehicles'] as $route_key => $route_value) {
                                        
                                        if ($route_value->vec_route_id == $vec_route_id) {
                                            $route_value->assigned = "yes";
                                            break;
                                        } else {
                                            $route_value->assigned = "no";
                                        }
                                    }
                                }
                            }
                        }
                    }

                    json_output($response['status'], $listroute);
                }
            }
        }
    }
    //added data to show only assigned route 17-04
public function getAssignedRouteOnly()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, array(
            'status'  => 400,
            'message' => 'Bad request.'
        ));
        return;
    }

    $check_auth_client = $this->auth_model->check_auth_client();

    if ($check_auth_client == true) {

        $params   = json_decode(file_get_contents('php://input'), true);
        $response = $this->auth_model->auth();

        if ($response['status'] == 200) {

            $student_id = $params['student_id'] ?? '';
            $school_id  = $params['schoolId'] ?? 1000;

            // ✅ Validation
            if (empty($student_id)) {
                json_output(400, array(
                    'status'  => 400,
                    'message' => 'Student ID is required'
                ));
                return;
            }

            // ✅ Switch School DB
            if (!empty($school_id) && $school_id != 1000) {
                $this->switchDatabase($school_id);
            }

            // =====================================================
            // Get Student Route + Pickup Point
            // =====================================================
            $this->db->select('vehroute_id, pickup_point_id');
            $this->db->from('student_session');
            $this->db->where('student_id', $student_id);
            $this->db->where('session_id', $this->current_session);

            $student = $this->db->get()->row();

            // No Route Assigned
            if (empty($student) || empty($student->vehroute_id)) {

                json_output(200, array(
                    'route_id'        => '',
                    'route_title'     => '',
                    'driver_number'   => '',
                    'vehicle_no'      => '',
                    'vehicle_model'   => '',
                    'pickup_assigned' => 0,
                    'pickup_point_id' => '',
                    'pickup_points'   => array()
                ));
                return;
            }

            $vehroute_id      = $student->vehroute_id;
            $pickup_point_id  = $student->pickup_point_id;

            $pickup_assigned = (!empty($pickup_point_id) && $pickup_point_id > 0) ? 1 : 0;

            // =====================================================
            // Get Route + Vehicle + Driver Details
            // =====================================================
            $this->db->select('
                tr.id as route_id,
                tr.route_title,
                v.driver_contact,
                v.vehicle_no,
                v.vehicle_model
            ');
            $this->db->from('vehicle_routes vr');
            $this->db->join('transport_route tr', 'tr.id = vr.route_id', 'left');
            $this->db->join('vehicles v', 'v.id = vr.vehicle_id', 'left');

            $this->db->where('vr.id', $vehroute_id);
            $this->db->where('vr.session_id', $this->current_session);

            $route = $this->db->get()->row_array();

            $route_id = $route['route_id'] ?? '';

            // =====================================================
            // Get Pickup Points
            // =====================================================
            $this->db->select('
                rpp.pickup_point_id,
                pp.name as pickup_point,
                pp.latitude,
                pp.longitude,
                rpp.fees,
                rpp.pickup_time
            ');
            $this->db->from('route_pickup_point rpp');
            $this->db->join('pickup_point pp', 'pp.id = rpp.pickup_point_id', 'left');

            $this->db->where('rpp.transport_route_id', $route_id);
            $this->db->where('rpp.session_id', $this->current_session);

            $pickup_points = $this->db->get()->result_array();

            // Mark Selected Pickup Point
            foreach ($pickup_points as &$point) {
                $point['is_selected'] = ($point['pickup_point_id'] == $pickup_point_id) ? 1 : 0;
            }

            // =====================================================
            // Final Response
            // =====================================================
            $result = array(
                'route_id'        => $route_id,
                'route_title'     => $route['route_title'] ?? '',
                'driver_number'   => $route['driver_contact'] ?? '',
                'vehicle_no'      => $route['vehicle_no'] ?? '',
                'vehicle_model'   => $route['vehicle_model'] ?? '',
                'pickup_assigned' => $pickup_assigned,
                'pickup_point_id' => $pickup_point_id,
                'pickup_points'   => $pickup_points
            );

            json_output(200, $result);
        }
    }
}
//end
    public function getHostelList()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'GET') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $params     = json_decode(file_get_contents('php://input'), true);
                    
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $resp = $this->webservice_model->getHostelList();
                    
                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function getHostelDetails()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $params    = json_decode(file_get_contents('php://input'), true);
                    
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $hostelId   = $params['hostelId'];
                    $student_id = $params['student_id'];
                    $resp       = $this->webservice_model->getHostelDetails($hostelId, $student_id);
                    json_output($response['status'], $resp);
                }
            }
        }
    }

//    public function getDownloadsLinks()
// {
//     $method = $this->input->server('REQUEST_METHOD');

//     if ($method != 'POST') {
//         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
//         return;
//     }

//     $check_auth_client = $this->auth_model->check_auth_client();

//     if (!$check_auth_client) return;

//     $params = json_decode(file_get_contents('php://input'), true);

//     if (empty($params['schoolId'])) {
//         json_output(400, array('status' => 400, 'message' => 'School ID is required.'));
//         return;
//     }

//     $school_id = $params['schoolId'];
//     if ($school_id != 1000) {
//         $this->switchDatabase($school_id);
//     }

//     $response = $this->auth_model->auth();
//     if ($response['status'] != 200) return;

//     // Get parameters
//     $tag       = isset($params['tag']) ? $params['tag'] : '';
//     $classId   = isset($params['classId']) ? $params['classId'] : '';
//     $sectionId = isset($params['sectionId']) ? $params['sectionId'] : '';
//     $studentId = isset($params['studentId']) ? $params['studentId'] : $this->input->get_request_header('User-ID', true);

//     // Fetch correct class/section for the student if not provided
//     $res = $this->db->select('class_id, section_id')
//                     ->from('student_session')
//                     ->where('student_id', $studentId)
//                     ->where('session_id', $this->current_session)
//                     ->get()
//                     ->row();

//     if (!$res) {
//         json_output(404, array('status' => 404, 'message' => 'Student session not found.'));
//         return;
//     }

//     if (empty($classId)) $classId = $res->class_id;
//     if (empty($sectionId)) $sectionId = $res->section_id;

//     // Fetch data from model
//     $resp = $this->webservice_model->getDownloadsLinks($classId, $sectionId, $tag, $studentId);

//     json_output($response['status'], $resp);
// }
//ADDING DATA FOR GETDOWNLOADLINKS 31-10 UP CODE IS ORIGINAL CODE
public function getDownloadsLinks()
{
    $method = $this->input->server('REQUEST_METHOD');
    if ($method != 'POST') {
        json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        return;
    }

    $check_auth_client = $this->auth_model->check_auth_client();
    if (!$check_auth_client) return;

    $params = json_decode(file_get_contents('php://input'), true);
    if (empty($params['schoolId'])) {
        json_output(400, array('status' => 400, 'message' => 'School ID is required.'));
        return;
    }

    $school_id = $params['schoolId'];
    if ($school_id != 1000) {
        $this->switchDatabase($school_id);
    }

    $response = $this->auth_model->auth();
    if ($response['status'] != 200) return;

    $tag       = isset($params['tag']) ? $params['tag'] : '';
    $classId   = isset($params['classId']) ? $params['classId'] : '';
    $sectionId = isset($params['sectionId']) ? $params['sectionId'] : '';
    $studentId = isset($params['studentId']) ? $params['studentId'] : $this->input->get_request_header('User-ID', true);

    // 🧩 Fetch student's class/section if missing
    $res = $this->db->select('class_id, section_id')
        ->from('student_session')
        ->where('student_id', $studentId)
        ->where('session_id', $this->current_session)
        ->get()
        ->row();

    if ($res) {
        if (empty($classId)) $classId = $res->class_id;
        if (empty($sectionId)) $sectionId = $res->section_id;
    }

    // ✅ Call the model
    $resp = $this->webservice_model->getDownloadsLinks($classId, $sectionId, $tag);

    json_output($response['status'], $resp);
}
//END

    public function getTransportVehicleDetails(){

        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
           
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $params    = json_decode(file_get_contents('php://input'), true);

                $school_id = $params['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $vehicleId = $params['vehicleId'];
                    $resp      = $this->webservice_model->getTransportVehicleDetails($vehicleId);
                    //$resp['school_id'] = $school_id;
                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function getAttendenceRecords1()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
                   
                    $_POST = json_decode(file_get_contents("php://input"), true);
                    
                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }

                    $year                 = $this->input->post('year');
                    $month                = $this->input->post('month');
                    $student_id           = $this->input->post('student_id');
                    $student              = $this->student_model->get($student_id);
                    $student_session_id   = $student['student_session_id'];
                    $result               = array();
                    $new_date             = "01-" . $month . "-" . $year;
                    $totalDays            = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                    $first_day_this_month = date('01-m-Y');
                    $fst_day_str          = strtotime(date($new_date));
                    $array                = array();
                    
                    for ($day = 2; $day <= $totalDays; $day++) {
                        
                        $fst_day_str        = ($fst_day_str + 86400);
                        $date               = date('Y-m-d', $fst_day_str);
                        $student_attendence = $this->attendencetype_model->getStudentAttendence($date, $student_session_id);
                        
                        if (!empty($student_attendence)) {
                            
                            $s         = array();
                            $s['date'] = $date;
                            $type      = $student_attendence->type;
                            $s['type'] = $type;
                            $array[]   = $s;
                        }
                    }

                    $data['status'] = 200;
                    $data['data']   = $array;
                    json_output($response['status'], $data);

                }
            }
        }
    }

    public function getAttendenceRecords()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $_POST  = json_decode(file_get_contents("php://input"), true);

                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $school_setting = $this->setting_model->getSchoolDetail();

                    $_POST                   = json_decode(file_get_contents("php://input"), true);
                    $year                    = $this->input->post('year');
                    $month                   = $this->input->post('month');
                    $student_id              = $this->input->post('student_id');
                    $date                    = $this->input->post('date');
                    $student                 = $this->student_model->get($student_id);
                    $student_session_id      = $student->student_session_id;
                    $data                    = array();
                    $data['attendence_type'] = $school_setting->attendence_type;
                    if ($school_setting->attendence_type) {
                        $timestamp         = strtotime($date);
                        $day               = date('l', $timestamp);
                        $attendence_result = $this->attendencetype_model->studentAttendanceByDate($student->class_id, $student->section_id, $day, $date, $student_session_id);
                        $data['data']      = $attendence_result;
                    } else {

                        $result               = array();
                        $new_date             = "01-" . $month . "-" . $year;
                        $totalDays            = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                        $first_day_this_month = date('01-m-Y');
                        $fst_day_str          = strtotime(date($new_date));
                        $array                = array();

                        for ($day = 1; $day <= $totalDays; $day++) {
                            $date               = date('Y-m-d', $fst_day_str);
                            $student_attendence = $this->attendencetype_model->getStudentAttendence($date, $student_session_id);
                            if (!empty($student_attendence)) {
                                $s         = array();
                                $s['date'] = $date;
                                $type      = $student_attendence->type;
                                $s['type'] = $type;
                                $array[]   = $s;
                            }
                            $fst_day_str = ($fst_day_str + 86400);
                        }

                        $data['data'] = $array;
                    }

                    json_output($response['status'], $data);

                    //======================
                }
            }
        }
    }

    public function examSchedule()
    {

        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $_POST     = json_decode(file_get_contents("php://input"), true);

                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $student_id           = $this->input->post('student_id');
                    $data                 = array();
                    $stu_record           = $this->student_model->getRecentRecord($student_id);
                    $data['status']       = "200";
                    $data['class_id']     = $stu_record['class_id'];
                    $data['section_id']   = $stu_record['section_id'];
                    $examSchedule         = $this->examschedule_model->getExamByClassandSection($data['class_id'], $data['section_id']);
                    $data['examSchedule'] = $examSchedule;
                    
                    json_output($response['status'], $data);
                }
            }
        }
    }

    public function getexamscheduledetail()
    {

        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $_POST = json_decode(file_get_contents("php://input"), true);
                    
                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                   
                    $this->form_validation->set_data($_POST);
                    $exam_id      = $this->input->post('exam_id');
                    $section_id   = $this->input->post('section_id');
                    $class_id     = $this->input->post('class_id');
                    $examSchedule = $this->examschedule_model->getDetailbyClsandSection($class_id, $section_id, $exam_id);
                    json_output($response['status'], $examSchedule);
                }
            }
        }
    }

    public function getlessonplan()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $_POST = json_decode(file_get_contents("php://input"), true);
                    
                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $this->form_validation->set_data($_POST);
                    
                    $student_id = $this->input->post('student_id');
                    $date_from  = $this->input->post('date_from');
                    $date_to    = $this->input->post('date_to');
                    $student    = $this->student_model->get($student_id);
                    $class_id   = $student->class_id;
                    $section_id = $student->section_id;
                    $result     = $this->syllabus_model->getLessonPlanBwDate($class_id, $section_id, $date_from, $date_to);

                    $syllabus['data'] = array();
                    $start            = strtotime($date_from);
                    $end              = strtotime($date_to);
                    
                    for ($i = $start; $i <= $end; $i += 86400) {
                        
                        $syllabus['data'][date('l', $i)] = array();
                    }

                    if (!empty($result)) {
                        
                        foreach ($result as $result_key => $result_value) {
                            $syllabus['data'][date('l', strtotime($result_value->date))][] = $result_value;
                        }
                    }
                    
                    $data['timetable'] = $syllabus['data'];
                    $data['status']    = "200";
                    json_output($response['status'], $data);
                }
            }
        }
    }

    public function getsyllabus()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $_POST = json_decode(file_get_contents("php://input"), true);
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $this->form_validation->set_data($_POST);
                    $this->form_validation->set_data($_POST);
                   
                    $subject_group_subject_id        = $this->input->post('subject_group_subject_id');
                    $subject_group_class_sections_id = $this->input->post('subject_group_class_sections_id');
                    $time_from                       = $this->input->post('time_from');
                    $time_to                         = $this->input->post('time_to');
                    $date                            = $this->input->post('date');
                    
                    $syllabus['data'] = $details= $this->syllabus_model->getDetailbyDateandTime($subject_group_subject_id, $subject_group_class_sections_id, $time_from, $time_to, $date);

                                       
                    json_output($response['status'], $syllabus);
                }
            }
        }
    }
    
    public function getsyllabusitem()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $_POST = json_decode(file_get_contents("php://input"), true);

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $this->form_validation->set_data($_POST);
                    $this->form_validation->set_data($_POST);
                   
                    $subject_group_subject_id        = $this->input->post('subject_group_subject_id');
                    $subject_group_class_sections_id = $this->input->post('subject_group_class_sections_id');
                    $time_from                       = $this->input->post('time_from');
                    $time_to                         = $this->input->post('time_to');
                    $date                            = $this->input->post('date');
                    
                    $syllabus['data']            =$details= $this->syllabus_model->getDetailbyDateandTimeLog($subject_group_subject_id, $subject_group_class_sections_id, $time_from, $time_to, $date);

                                       // mark as lesson seen chinmay
                                       if(isset($details[0]->id)){
                                            $user_id = $this->input->get_request_header('User-ID', true);
                                              $data = array(
                                                        'lesson_id' => $details[0]->id,
                                                        'session_id' => $details[0]->session_id,
                                                        'student_id' =>$user_id
                                                );
                                                
                                                $this->db->insert('student_video_seen', $data);
                                       }
                    json_output($response['status'], $syllabus);
                }
            }
        }
    }

    public function getsyllabussubjects()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $_POST = json_decode(file_get_contents("php://input"), true);
                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $this->form_validation->set_data($_POST);
                    $student_id           = $this->input->post('student_id');
                    $stu_record           = $this->student_model->getRecentRecord($student_id);
                    $data['class_id']     = $stu_record['class_id'];
                    $data['section_id']   = $stu_record['section_id'];
                    $subjects['subjects'] = $this->syllabus_model->getSyllabusSubjects($data['class_id'], $data['section_id']);
                    json_output($response['status'], $subjects);
                }
            }
        }
    }

    public function getSubjectsLessons()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $_POST = json_decode(file_get_contents("php://input"), true);
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $school_id = $_POST['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $this->form_validation->set_data($_POST);
                    $subject_group_subject_id        = $this->input->post('subject_group_subject_id');
                    $subject_group_class_sections_id = $this->input->post('subject_group_class_sections_id');

                    $subjects = $this->syllabus_model->getSubjectsLesson($subject_group_subject_id, $subject_group_class_sections_id);
                    json_output($response['status'], $subjects);
                }
            }
        }
    }

    public function fees(){

        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $_POST = json_decode(file_get_contents("php://input"), true);

                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }

                $response = $this->auth_model->auth();

                $response['school_id'] = $school_id;

                if ($response['status'] == 200) {
                    $data       = array();
                    $pay_method = $this->paymentsetting_model->getActiveMethod();
                    
                    $student_id = $this->input->post('student_id');
                    $student    = $this->student_model->get($student_id);

                    $student_due_fee        = $this->studentfeemaster_model->getStudentFees($student->student_session_id);
                    $student_discount_fee   = $this->feediscount_model->getStudentFeesDiscount($student->student_session_id);
                    $init_amt               = 0;
                    $grand_amt              = 0;
                    $grand_total_paid       = 0;
                    $grand_total_discount   = 0;
                    $grand_total_fine       = 0;
                    $fees_fine_amount       = 0;
                    $total_fees_fine_amount = 0;

                    if (!empty($student_due_fee)) {

                        foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {

                            foreach ($student_due_fee_value->fees as $each_fees_key => $each_fees_value) {

                                $amt                                     = 0;
                                $total_paid                              = 0;
                                $total_discount                          = 0;
                                $total_fine                              = 0;
                                $each_fees_value->total_amount_paid      = number_format((float) $amt, 2, '.', '');
                                $each_fees_value->total_amount_discount  = number_format((float) $amt, 2, '.', '');
                                $each_fees_value->total_amount_fine      = number_format((float) $amt, 2, '.', '');
                                $each_fees_value->total_amount_display   = number_format((float) $amt, 2, '.', '');
                                $each_fees_value->total_amount_remaining = number_format((float) $each_fees_value->amount, 2, '.', '');
                                $each_fees_value->status                 = 'unpaid';

                                $grand_amt = $grand_amt + $each_fees_value->amount;
                                
                                if (($each_fees_value->due_date != "0000-00-00" && $each_fees_value->due_date != null) && (strtotime($each_fees_value->due_date) < strtotime(date('Y-m-d')))) {

                                    $fees_fine_amount       = $each_fees_value->fine_amount;
                                    $total_fees_fine_amount = $total_fees_fine_amount + $each_fees_value->fine_amount;
                                }

                                $each_fees_value->fees_fine_amount = $fees_fine_amount;

                                if (is_string($each_fees_value->amount_detail) && is_array(json_decode($each_fees_value->amount_detail, true)) && (json_last_error() == JSON_ERROR_NONE)) {
                                    $fess_list = json_decode($each_fees_value->amount_detail);

                                    foreach ($fess_list as $fee_key => $fee_value) {

                                        $grand_total_paid = $grand_total_paid + $fee_value->amount;
                                        $total_paid       = $total_paid + $fee_value->amount;

                                        $grand_total_discount = $grand_total_discount + $fee_value->amount_discount;
                                        $total_discount       = $total_discount + $fee_value->amount_discount;

                                        $grand_total_fine = $grand_total_fine + $fee_value->amount_fine;
                                        $total_fine       = $total_fine + $fee_value->amount_fine;
                                    }

                                    $each_fees_value->total_amount_paid     = number_format((float) $total_paid, 2, '.', '');
                                    $each_fees_value->total_amount_discount = number_format((float) $total_discount, 2, '.', '');
                                    $each_fees_value->total_amount_fine     = number_format((float) $total_fine, 2, '.', '');

                                    $each_fees_value->total_amount_display   = number_format((float) ($total_paid + $total_discount), 2, '.', '');
                                    $each_fees_value->total_amount_remaining = number_format((float) ($each_fees_value->amount - (($total_paid + $total_discount))), 2, '.', '');

                                    if ($each_fees_value->total_amount_remaining <= '0.00') {
                                        $each_fees_value->status = 'paid';
                                    } elseif ($each_fees_value->total_amount_remaining == number_format((float) $each_fees_value->amount, 2, '.', '')) {
                                        $each_fees_value->status = 'unpaid';
                                    } else {
                                        $each_fees_value->status = 'partial';
                                    }
                                }

                                if (($each_fees_value->amount - ($each_fees_value->total_amount_paid + $each_fees_value->total_amount_discount)) == 0) {
                                    $each_fees_value->status = 'paid';
                                }
                            }
                        }
                    }

                    $grand_fee = array('amount' => number_format((float) $grand_amt, 2, '.', ''), 'amount_discount' => number_format((float) $grand_total_discount, 2, '.', ''), 'amount_fine' => number_format((float) $grand_total_fine, 2, '.', ''), 'amount_paid' => number_format((float) $grand_total_paid, 2, '.', ''), 'amount_remaining' => number_format((float) ($grand_amt - ($grand_total_paid + $grand_total_discount)), 2, '.', ''), 'fee_fine' => $total_fees_fine_amount);

                    $data['pay_method']           = empty($pay_method) ? 0 : 1;
                    $data['student_due_fee']      = $student_due_fee;
                    $data['student_discount_fee'] = $student_discount_fee;
                    $data['grand_fee']            = $grand_fee;
                    $data['eazypay']              = $this->paymentsetting_model->getActiveMethod();

                    json_output($response['status'], $data);
                }
            }
        }
    }

    public function class_schedule()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $_POST = json_decode(file_get_contents("php://input"), true);

                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    /* api start here */

                    $student_id = $this->input->post('student_id');
                    $student = $this->student_model->get($student_id);
                    $class_id = $student->class_id;
                    $section_id = $student->section_id;

                    $days = $this->customlib->getDaysname();
                    $days_record = array();
                    
                    foreach ($days as $day_key => $day_value) {

                        $days_record[$day_key] = $this->subjecttimetable_model->getSubjectByClassandSectionDay($class_id, $section_id, $day_key);
                    }

                    $data['timetable'] = $days_record;
                    $data['status'] = "200";
                    
                    json_output($response['status'], $data);
                }
            }
        }
    }

    protected function number_format($number){

       $formattedNumber = number_format($number, 2, '.', '');

        return $formattedNumber;

    }

    // public function getExamResult()
    // {

    //     $method = $this->input->server('REQUEST_METHOD');
        
    //     if ($method != 'POST') {
            
    //         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
    //     } else {
            
    //         $check_auth_client = $this->auth_model->check_auth_client();
            
    //         if ($check_auth_client == true) {
                
    //             $response = $this->auth_model->auth();
                
    //             if ($response['status'] == 200) {
                    
    //                 $_POST = json_decode(file_get_contents("php://input"), true);

    //                 $school_id = $_POST['schoolId'];

    //                 if($school_id != 1000){

    //                     $this->switchDatabase($school_id);
    //                 }

    //                 $exam_group_class_batch_exam_id = $this->input->post('exam_group_class_batch_exam_id');
    //                 $student_id                     = $this->input->post('student_id');
    //                 $student                        = $this->student_model->get($student_id);

    //                 $dt          = array();
    //                 $exam_result = $this->examgroup_model->searchExamResult($student->student_session_id, $exam_group_class_batch_exam_id, true, true);

    //                 $exam_grade = $this->grade_model->getGradeDetails();

    //                 if (!empty($exam_result->exam_result)) {
                        
    //                     $exam                                 = new stdClass;
    //                     $exam->exam_group_class_batch_exam_id = $exam_result->exam_group_class_batch_exam_id;
    //                     $exam->exam_group_id                  = $exam_result->exam_group_id;
    //                     $exam->exam                           = $exam_result->exam;
    //                     $exam->exam_group                     = $exam_result->name;
    //                     $exam->description                    = $exam_result->description;
    //                     $exam->exam_type                      = $exam_result->exam_type;
    //                     $exam->subject_result                 = array();
    //                     $exam->total_max_marks                = "0";
    //                     $exam->total_get_marks                = "0";
    //                     $exam->total_exam_points              = "0";
    //                     $exam->exam_quality_points            = "0";
    //                     $exam->exam_credit_hour               = "0";
    //                     //$exam->exam_credit_hour               = 0;
    //                     $exam->min_passing_percentage         = $exam_result->min_passing_percentage;
    //                     $exam->exam_result_status             = "pass";
                        
    //                     if ($exam_result->exam_result['exam_connection'] == 0) {
                            
    //                         $exam->is_consolidate = "0";
                            
    //                         foreach ($exam_result->exam_result['result'] as $exam_result_key => $exam_result_value) {

    //                             $get_percentage = ($exam_result_value->get_marks / $exam_result_value->max_marks) * 100;

    //                             $subject_array = array();
                                
    //                             if ($exam_result_value->attendence != "present") {
                                    
    //                                 $exam->exam_result_status = "fail";
                                
    //                             } elseif ($get_percentage < $exam_result->min_passing_percentage) {

    //                                 $exam->exam_result_status = "fail";
    //                             }

    //                             $exam->total_max_marks                            = strval($exam->total_max_marks + $exam_result_value->max_marks);
    //                             $exam->total_get_marks                            = strval($exam->total_get_marks + $exam_result_value->get_marks);
    //                             $percentage                                       = ($exam_result_value->get_marks * 100) / $exam_result_value->max_marks;
    //                             $subject_array['name']                            = $exam_result_value->name;
    //                             $subject_array['code']                            = strval($exam_result_value->code);
    //                             $subject_array['exam_group_class_batch_exams_id'] = $exam_result_value->exam_group_class_batch_exams_id;
    //                             $subject_array['room_no']                         = $exam_result_value->room_no;
    //                             $subject_array['max_marks']                       = strval($exam_result_value->max_marks);

    //                             $min_passing_marks = ($exam_result->min_passing_percentage / 100) * $exam_result_value->max_marks;
                                
    //                             if(!empty($min_passing_marks)){

    //                                 $subject_array['min_marks'] = strval($min_passing_marks);

    //                             }else{

    //                                 $subject_array['min_marks'] = "0";
    //                             }

    //                             $subject_array['subject_id']                      = $exam_result_value->subject_id;
    //                             $subject_array['attendence']                      = $exam_result_value->attendence;
    //                             $subject_array['get_marks']                       = strval($exam_result_value->get_marks);
    //                             $subject_array['exam_group_exam_results_id']      = $exam_result_value->exam_group_exam_results_id;
    //                             $subject_array['note']                            = $exam_result_value->note;
    //                             $subject_array['duration']                        = $exam_result_value->duration;
    //                             $subject_array['credit_hours']                    = strval($exam_result_value->credit_hours);
    //                             $subject_array['exam_grade']                      = findExamGrade($exam_grade, $exam_result->exam_type, $percentage);

    //                             if ($exam_result->exam_type == "gpa") {

    //                                 $point                                = findGradePoints($exam_grade, $exam_result->exam_type, $percentage);
    //                                 $exam->exam_quality_points            = strval($exam->exam_quality_points + ($exam_result_value->credit_hours * $point));
    //                                 $exam->exam_credit_hour               = strval($exam->exam_credit_hour + $exam_result_value->credit_hours);
    //                                 $exam->total_exam_points              = strval($exam->total_exam_points + $point);
    //                                 $subject_array['exam_grade_point']    = number_format($point, 2, '.', '');
    //                                 $subject_array['exam_quality_points'] = strval($exam_result_value->credit_hours * $point);
    //                             }

    //                             $exam->subject_result[] = $subject_array;
    //                         }
    //                         $exam->percentage = number_format(($exam->total_get_marks * 100) / $exam->total_max_marks,2);
    //                         $exam->division   = getExamDivision($exam->percentage);
    //                         $exam->exam_grade = findExamGrade($exam_grade, $exam_result->exam_type, $exam->percentage);
                        
    //                     } else {
                            
    //                         $exam->is_consolidate = "1";
    //                         $exam_connected_exam  = ($exam_result->exam_result['exam_result']['exam_result_' . $exam_result->exam_group_class_batch_exam_id]);

    //                         if (!empty($exam_connected_exam)) {
                                
    //                             foreach ($exam_connected_exam as $exam_result_key => $exam_result_value) {

    //                                 $subject_array = array();
                                    
    //                                 if ($exam_result_value->attendence != "present") {
                                        
    //                                     $exam->exam_result_status = "fail";
                                    
    //                                 } elseif ($exam_result_value->get_marks < $exam_result_value->min_marks) {

    //                                     $exam->exam_result_status = "fail";
    //                                 }

    //                                 if (!empty($exam->total_max_marks) && !empty($exam_result_value->max_marks)) {
                                        
    //                                     $exam->total_max_marks = $exam->total_max_marks + $exam_result_value->max_marks;
                                    
    //                                 }else{

    //                                     $exam->total_max_marks = "0";
    //                                 }   

    //                                 $exam->total_get_marks                            = $exam->total_get_marks + $exam_result_value->get_marks;
    //                                 $percentage                                       = ($exam_result_value->get_marks * 100) / $exam_result_value->max_marks;
    //                                 $subject_array['name']                            = $exam_result_value->name;
    //                                 $subject_array['code']                            = $exam_result_value->code;
    //                                 $subject_array['exam_group_class_batch_exams_id'] = $exam_result_value->exam_group_class_batch_exams_id;
    //                                 $subject_array['room_no']                         = $exam_result_value->room_no;
                                    
    //                                 if (!empty($exam_result_value->max_marks)) {

    //                                     $subject_array['max_marks'] = strval($exam_result_value->max_marks);
                                    
    //                                 }else{

    //                                     $subject_array['max_marks'] = "0";
    //                                 }
                                    
    //                                 if(!empty($exam_result_value->min_marks)){

    //                                     $subject_array['min_marks'] = strval($exam_result_value->min_marks);

    //                                 }else{

    //                                     $subject_array['min_marks'] = "0";
    //                                 }
                                    
    //                                 $subject_array['subject_id']                      = $exam_result_value->subject_id;
    //                                 $subject_array['attendence']                      = $exam_result_value->attendence;
    //                                 $subject_array['get_marks']                       = strval($exam_result_value->get_marks);

    //                                 $subject_array['exam_group_exam_results_id'] = $exam_result_value->exam_group_exam_results_id;
    //                                 $subject_array['note']                       = $exam_result_value->note;
    //                                 $subject_array['duration']                   = $exam_result_value->duration;
    //                                 $subject_array['credit_hours']               = strval($exam_result_value->credit_hours);
    //                                 $subject_array['exam_grade']                 = findExamGrade($exam_grade, $exam_result->exam_type, $percentage);


    //                                 if ($exam_result->exam_type == "gpa") {

    //                                     $point                             = findGradePoints($exam_grade, $exam_result->exam_type, $percentage);
    //                                     $exam->exam_quality_points         = strval($exam->exam_quality_points + ($exam_result_value->credit_hours * $point));
    //                                     $exam->exam_credit_hour            = strval($exam->exam_credit_hour + $exam_result_value->credit_hours);
    //                                     $exam->total_exam_points           = strval($exam->total_exam_points + $point);
    //                                     $subject_array['exam_grade_point'] = number_format($point, 2, '.', '');
    //                                 }
                                    
    //                                 $exam->subject_result[] = $subject_array;
    //                             }
                                
    //                             $exam->percentage = ($exam->total_get_marks * 100) / $exam->total_max_marks;
    //                             $exam->division   = getExamDivision($exam->percentage);
    //                             $exam->exam_grade = findExamGrade($exam_grade, $exam_result->exam_type, $exam->percentage);
    //                         }
                            
    //                         $consolidate_result                     = new stdClass;
    //                         $consolidate_get_total                  = 0;
    //                         $consolidate_total_points               = 0;
    //                         $consolidate_max_total                  = 0;
    //                         $consolidate_subjects_total             = 0;
    //                         $consolidate_result->exam_array         = array();
    //                         $consolidate_result->consolidate_result = array();
    //                         $consolidate_result_status              = "pass";
                            
    //                         if (!empty($exam_result->exam_result['exams'])) {
                                
    //                             $consolidate_exam_result = "pass";
                                
    //                             foreach ($exam_result->exam_result['exams'] as $each_exam_key => $each_exam_value) {
                                    
    //                                 if ($exam_result->exam_type != "gpa") {
                                        
    //                                     $consolidate_each = getCalculatedExam($exam_result->exam_result['exam_result'], $each_exam_value->id);

    //                                     if ($consolidate_each->exam_status == "fail") {
    //                                         $consolidate_result_status = "fail";
    //                                     }

    //                                     $consolidate_get_percentage_mark = getConsolidateRatio($exam_result->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_each->get_marks);

    //                                     $each_exam_value->percentage = $consolidate_get_percentage_mark;
    //                                     $consolidate_get_total       = $consolidate_get_total + ($consolidate_get_percentage_mark);
    //                                     $consolidate_max_total       = $consolidate_max_total + ($consolidate_each->max_marks);
    //                                 }

    //                                 if ($exam_result->exam_type == "gpa") {
                                        
    //                                     $consolidate_each = getCalculatedExamGradePoints($exam_result->exam_result['exam_result'], $each_exam_value->id, $exam_grade, $exam_result->exam_type);

    //                                     $each_exam_value->total_points = $consolidate_each->total_points;
    //                                     $each_exam_value->total_exams  = $consolidate_each->total_exams;

    //                                     $consolidate_exam_result         = ($consolidate_each->total_points / $consolidate_each->total_exams);
    //                                     $consolidate_get_percentage_mark = getConsolidateRatio($exam_result->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_exam_result);
    //                                     $each_exam_value->percentage     = $consolidate_get_percentage_mark;
    //                                     $consolidate_get_total           = $consolidate_get_total + ($consolidate_get_percentage_mark);

    //                                     $consolidate_subjects_total = $consolidate_subjects_total + $consolidate_each->total_exams;

    //                                     $each_exam_value->exam_result = number_format($consolidate_exam_result, 2, '.', '');
    //                                 }

    //                                 $consolidate_result->exam_array[] = $each_exam_value;
    //                             }

    //                             $consolidate_result->consolidate_result['marks_obtain'] = strval($consolidate_get_total);
    //                             $consolidate_result->consolidate_result['marks_total']  = strval($consolidate_max_total);

    //                             $consolidate_result->consolidate_result['percentage'] = ($consolidate_get_total * 100) / $consolidate_max_total;

    //                             $consolidate_result->consolidate_result['division']   = getExamDivision($consolidate_result->consolidate_result['percentage']);
                                
    //                             if ($exam_result->exam_type != "gpa") {

    //                                 $consolidate_percentage_grade                            = ($consolidate_get_total * 100) / $consolidate_max_total;
    //                                 $consolidate_result->consolidate_result['result']        = $consolidate_get_total . "/" . $consolidate_max_total;
    //                                 $consolidate_result->consolidate_result['grade']         = findExamGrade($exam_grade, $exam_result->exam_type, $consolidate_percentage_grade);
    //                                 $consolidate_result->consolidate_result['result_status'] = $consolidate_result_status;
                                
    //                             } elseif ($exam_result->exam_type == "gpa") {
                                    
    //                                 $consolidate_percentage_grade = ($consolidate_get_total * 100) / $consolidate_subjects_total;

    //                                 $consolidate_result->consolidate_result['result'] = $consolidate_get_total . "/" . $consolidate_subjects_total;

    //                                 $consolidate_result->consolidate_result['grade'] = findExamGrade($exam_grade, $exam_result->exam_type, $consolidate_percentage_grade);
    //                             }

    //                             $consolidate_exam_result_percentage = $consolidate_percentage_grade;
    //                         }
                            
    //                         $exam->consolidated_exam_result = $consolidate_result;
    //                     }

    //                     //$exam->percentage = (int)$percentage;
    //                     $percentage = $exam->percentage;
    //                     $exam->percentage = strval($percentage);
                        
    //                     $data['exam'] = $exam;
    //                 }

    //                 $data['status'] = "200";
    //                 json_output($response['status'], $data);
    //             }
    //         }
    //     }
    // }
    //adding data down code is new code up code is original code 06-10 to display all subjects 
//     public function getExamResult()
// {
//     $method = $this->input->server('REQUEST_METHOD');
    
//     if ($method != 'POST') {
//         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
//     } else {
//         $check_auth_client = $this->auth_model->check_auth_client();
        
//         if ($check_auth_client == true) {
//             $response = $this->auth_model->auth();
            
//             if ($response['status'] == 200) {
//                 $_POST = json_decode(file_get_contents("php://input"), true);

//                 $school_id = $_POST['schoolId'];

//                 if ($school_id != 1000) {
//                     $this->switchDatabase($school_id);
//                 }

//                 $exam_group_class_batch_exam_id = $this->input->post('exam_group_class_batch_exam_id');
//                 $student_id = $this->input->post('student_id');
//                 $student = $this->student_model->get($student_id);

//                 $dt = array();
//                 $exam_result = $this->examgroup_model->searchExamResult($student->student_session_id, $exam_group_class_batch_exam_id, true, true);

//                 $exam_grade = $this->grade_model->getGradeDetails();

//                 if (!empty($exam_result->exam_result)) {
//                     $exam = new stdClass;
//                     $exam->exam_group_class_batch_exam_id = $exam_result->exam_group_class_batch_exam_id;
//                     $exam->exam_group_id = $exam_result->exam_group_id;
//                     $exam->exam = $exam_result->exam;
//                     $exam->exam_group = $exam_result->name;
//                     $exam->description = $exam_result->description;
//                     $exam->exam_type = $exam_result->exam_type;
//                     $exam->subject_result = array();
//                     $exam->total_max_marks = "0";
//                     $exam->total_get_marks = "0";
//                     $exam->total_exam_points = "0";
//                     $exam->exam_quality_points = "0";
//                     $exam->exam_credit_hour = "0";
//                     $exam->min_passing_percentage = $exam_result->min_passing_percentage;
//                     $exam->exam_result_status = "pass";
                    
//                     if ($exam_result->exam_result['exam_connection'] == 0) {
//                         $exam->is_consolidate = "0";
                        
//                         foreach ($exam_result->exam_result['result'] as $exam_result_key => $exam_result_value) {
//                             $get_percentage = ($exam_result_value->get_marks / $exam_result_value->max_marks) * 100;

//                             $subject_array = array();
                            
//                             if ($exam_result_value->attendence != "present") {
//                                 $exam->exam_result_status = "fail";
//                             } elseif ($get_percentage < $exam_result->min_passing_percentage) {
//                                 $exam->exam_result_status = "fail";
//                             }

//                             $exam->total_max_marks = strval($exam->total_max_marks + $exam_result_value->max_marks);
//                             $exam->total_get_marks = strval($exam->total_get_marks + $exam_result_value->get_marks);
//                             $percentage = ($exam_result_value->get_marks * 100) / $exam_result_value->max_marks;
//                             $subject_array['name'] = $exam_result_value->name;
//                             $subject_array['code'] = strval($exam_result_value->code);
//                             $subject_array['exam_group_class_batch_exams_id'] = $exam_result_value->exam_group_class_batch_exams_id;
//                             $subject_array['room_no'] = $exam_result_value->room_no;
//                             $subject_array['max_marks'] = strval($exam_result_value->max_marks);

//                             $min_passing_marks = ($exam_result->min_passing_percentage / 100) * $exam_result_value->max_marks;
//                             $subject_array['min_marks'] = strval($min_passing_marks ?: "0");

//                             $subject_array['subject_id'] = $exam_result_value->subject_id;
//                             $subject_array['attendence'] = $exam_result_value->attendence;
//                             $subject_array['get_marks'] = strval($exam_result_value->get_marks);
//                             $subject_array['exam_group_exam_results_id'] = $exam_result_value->exam_group_exam_results_id;
//                             $subject_array['note'] = $exam_result_value->note;
//                             $subject_array['duration'] = $exam_result_value->duration;
//                             $subject_array['credit_hours'] = strval($exam_result_value->credit_hours);
//                             $subject_array['exam_grade'] = findExamGrade($exam_grade, $exam_result->exam_type, $percentage);

//                             // NEW: Add assessment type breakdown (Practical, Project, Written, Project Activity)
//                             $subject_array['assessments'] = array(
//                                 array(
//                                     'type' => 'Practical',
//                                     'get_marks' => strval($exam_result_value->practical_marks ?? 0),
//                                     'max_marks' => strval($exam_result_value->assessment_max_marks_practical ?? 10), // Adjust max based on ERP setup
//                                     'attendance' => $exam_result_value->practical_marks_attendance ?? 'absent'
//                                 ),
//                                 array(
//                                     'type' => 'Project',
//                                     'get_marks' => strval($exam_result_value->project_marks ?? 0),
//                                     'max_marks' => strval($exam_result_value->assessment_max_marks_project ?? 10),
//                                     'attendance' => $exam_result_value->project_marks_attendance ?? 'absent'
//                                 ),
//                                 array(
//                                     'type' => 'Written',
//                                     'get_marks' => strval($exam_result_value->written_marks ?? 0),
//                                     'max_marks' => strval($exam_result_value->assessment_max_marks_written ?? 10),
//                                     'attendance' => $exam_result_value->written_marks_attendance ?? 'absent'
//                                 ),
//                                 array(
//                                     'type' => 'Project Activity',
//                                     'get_marks' => strval($exam_result_value->project_activity_marks ?? 0),
//                                     'max_marks' => strval($exam_result_value->assessment_max_marks_project_activity ?? 10),
//                                     'attendance' => $exam_result_value->project_activity_marks_attendance ?? 'absent'
//                                 )
//                             );

//                             // Validate total matches sum of components
//                             $total_assess_marks = ($exam_result_value->practical_marks ?? 0) +
//                                                  ($exam_result_value->project_marks ?? 0) +
//                                                  ($exam_result_value->written_marks ?? 0) +
//                                                  ($exam_result_value->project_activity_marks ?? 0);
//                             if ($total_assess_marks != $exam_result_value->get_marks) {
//                                 // Optional: Log mismatch for debugging
//                                 log_message('error', "Marks mismatch for subject {$exam_result_value->name}: get_marks={$exam_result_value->get_marks}, sum=$total_assess_marks");
//                             }

//                             if ($exam_result->exam_type == "gpa") {
//                                 $point = findGradePoints($exam_grade, $exam_result->exam_type, $percentage);
//                                 $exam->exam_quality_points = strval($exam->exam_quality_points + ($exam_result_value->credit_hours * $point));
//                                 $exam->exam_credit_hour = strval($exam->exam_credit_hour + $exam_result_value->credit_hours);
//                                 $exam->total_exam_points = strval($exam->total_exam_points + $point);
//                                 $subject_array['exam_grade_point'] = number_format($point, 2, '.', '');
//                                 $subject_array['exam_quality_points'] = strval($exam_result_value->credit_hours * $point);
//                             }

//                             $exam->subject_result[] = $subject_array;
//                         }
//                         $exam->percentage = number_format(($exam->total_get_marks * 100) / $exam->total_max_marks, 2);
//                         $exam->division = getExamDivision($exam->percentage);
//                         $exam->exam_grade = findExamGrade($exam_grade, $exam_result->exam_type, $exam->percentage);
                    
//                     } else {
//                         $exam->is_consolidate = "1";
//                         $exam_connected_exam = ($exam_result->exam_result['exam_result']['exam_result_' . $exam_result->exam_group_class_batch_exam_id]);

//                         if (!empty($exam_connected_exam)) {
//                             foreach ($exam_connected_exam as $exam_result_key => $exam_result_value) {
//                                 $subject_array = array();
                                
//                                 if ($exam_result_value->attendence != "present") {
//                                     $exam->exam_result_status = "fail";
//                                 } elseif ($exam_result_value->get_marks < $exam_result_value->min_marks) {
//                                     $exam->exam_result_status = "fail";
//                                 }

//                                 $exam->total_max_marks = strval($exam->total_max_marks + ($exam_result_value->max_marks ?? 0));
//                                 $exam->total_get_marks = strval($exam->total_get_marks + $exam_result_value->get_marks);
//                                 $percentage = ($exam_result_value->get_marks * 100) / $exam_result_value->max_marks;
//                                 $subject_array['name'] = $exam_result_value->name;
//                                 $subject_array['code'] = $exam_result_value->code;
//                                 $subject_array['exam_group_class_batch_exams_id'] = $exam_result_value->exam_group_class_batch_exams_id;
//                                 $subject_array['room_no'] = $exam_result_value->room_no;
//                                 $subject_array['max_marks'] = strval($exam_result_value->max_marks ?? "0");
//                                 $subject_array['min_marks'] = strval($exam_result_value->min_marks ?? "0");
//                                 $subject_array['subject_id'] = $exam_result_value->subject_id;
//                                 $subject_array['attendence'] = $exam_result_value->attendence;
//                                 $subject_array['get_marks'] = strval($exam_result_value->get_marks);
//                                 $subject_array['exam_group_exam_results_id'] = $exam_result_value->exam_group_exam_results_id;
//                                 $subject_array['note'] = $exam_result_value->note;
//                                 $subject_array['duration'] = $exam_result_value->duration;
//                                 $subject_array['credit_hours'] = strval($exam_result_value->credit_hours);
//                                 $subject_array['exam_grade'] = findExamGrade($exam_grade, $exam_result->exam_type, $percentage);

//                                 // NEW: Add assessment type breakdown for consolidated exams
//                                 $subject_array['assessments'] = array(
//                                     array(
//                                         'type' => 'Practical',
//                                         'get_marks' => strval($exam_result_value->practical_marks ?? 0),
//                                         'max_marks' => strval($exam_result_value->assessment_max_marks_practical ?? 10),
//                                         'attendance' => $exam_result_value->practical_marks_attendance ?? 'absent'
//                                     ),
//                                     array(
//                                         'type' => 'Project',
//                                         'get_marks' => strval($exam_result_value->project_marks ?? 0),
//                                         'max_marks' => strval($exam_result_value->assessment_max_marks_project ?? 10),
//                                         'attendance' => $exam_result_value->project_marks_attendance ?? 'absent'
//                                     ),
//                                     array(
//                                         'type' => 'Written',
//                                         'get_marks' => strval($exam_result_value->written_marks ?? 0),
//                                         'max_marks' => strval($exam_result_value->assessment_max_marks_written ?? 10),
//                                         'attendance' => $exam_result_value->written_marks_attendance ?? 'absent'
//                                     ),
//                                     array(
//                                         'type' => 'Project Activity',
//                                         'get_marks' => strval($exam_result_value->project_activity_marks ?? 0),
//                                         'max_marks' => strval($exam_result_value->assessment_max_marks_project_activity ?? 10),
//                                         'attendance' => $exam_result_value->project_activity_marks_attendance ?? 'absent'
//                                     )
//                                 );

//                                 // Validate total
//                                 $total_assess_marks = ($exam_result_value->practical_marks ?? 0) +
//                                                      ($exam_result_value->project_marks ?? 0) +
//                                                      ($exam_result_value->written_marks ?? 0) +
//                                                      ($exam_result_value->project_activity_marks ?? 0);
//                                 if ($total_assess_marks != $exam_result_value->get_marks) {
//                                     log_message('error', "Marks mismatch for subject {$exam_result_value->name}: get_marks={$exam_result_value->get_marks}, sum=$total_assess_marks");
//                                 }

//                                 if ($exam_result->exam_type == "gpa") {
//                                     $point = findGradePoints($exam_grade, $exam_result->exam_type, $percentage);
//                                     // $exam->exam_quality_points = strval($exam->exam_quality_points + ($exam_result_value-strand->credit_hours * $point));
//                                     $exam->exam_quality_points = strval($exam->exam_quality_points + ($exam_result_value->credit_hours * $point));
//                                     $exam->exam_credit_hour = strval($exam->exam_credit_hour + $exam_result_value->credit_hours);
//                                     $exam->total_exam_points = strval($exam->total_exam_points + $point);
//                                     $subject_array['exam_grade_point'] = number_format($point, 2, '.', '');
//                                 }
                                
//                                 $exam->subject_result[] = $subject_array;
//                             }
                            
//                             $exam->percentage = ($exam->total_get_marks * 100) / $exam->total_max_marks;
//                             $exam->division = getExamDivision($exam->percentage);
//                             $exam->exam_grade = findExamGrade($exam_grade, $exam_result->exam_type, $exam->percentage);
//                         }
                        
//                         $consolidate_result = new stdClass;
//                         $consolidate_get_total = 0;
//                         $consolidate_total_points = 0;
//                         $consolidate_max_total = 0;
//                         $consolidate_subjects_total = 0;
//                         $consolidate_result->exam_array = array();
//                         $consolidate_result->consolidate_result = array();
//                         $consolidate_result_status = "pass";
                        
//                         if (!empty($exam_result->exam_result['exams'])) {
//                             $consolidate_exam_result = "pass";
                            
//                             foreach ($exam_result->exam_result['exams'] as $each_exam_key => $each_exam_value) {
//                                 if ($exam_result->exam_type != "gpa") {
//                                     $consolidate_each = getCalculatedExam($exam_result->exam_result['exam_result'], $each_exam_value->id);

//                                     if ($consolidate_each->exam_status == "fail") {
//                                         $consolidate_result_status = "fail";
//                                     }

//                                     $consolidate_get_percentage_mark = getConsolidateRatio($exam_result->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_each->get_marks);
//                                     $each_exam_value->percentage = $consolidate_get_percentage_mark;
//                                     $consolidate_get_total = $consolidate_get_total + ($consolidate_get_percentage_mark);
//                                     $consolidate_max_total = $consolidate_max_total + ($consolidate_each->max_marks);
//                                 }

//                                 if ($exam_result->exam_type == "gpa") {
//                                     $consolidate_each = getCalculatedExamGradePoints($exam_result->exam_result['exam_result'], $each_exam_value->id, $exam_grade, $exam_result->exam_type);
//                                     $each_exam_value->total_points = $consolidate_each->total_points;
//                                     $each_exam_value->total_exams = $consolidate_each->total_exams;
//                                     $consolidate_exam_result = ($consolidate_each->total_points / $consolidate_each->total_exams);
//                                     $consolidate_get_percentage_mark = getConsolidateRatio($exam_result->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_exam_result);
//                                     $each_exam_value->percentage = $consolidate_get_percentage_mark;
//                                     $consolidate_get_total = $consolidate_get_total + ($consolidate_get_percentage_mark);
//                                     $consolidate_subjects_total = $consolidate_subjects_total + $consolidate_each->total_exams;
//                                     $each_exam_value->exam_result = number_format($consolidate_exam_result, 2, '.', '');
//                                 }

//                                 $consolidate_result->exam_array[] = $each_exam_value;
//                             }

//                             $consolidate_result->consolidate_result['marks_obtain'] = strval($consolidate_get_total);
//                             $consolidate_result->consolidate_result['marks_total'] = strval($consolidate_max_total);
//                             $consolidate_result->consolidate_result['percentage'] = ($consolidate_get_total * 100) / $consolidate_max_total;
//                             $consolidate_result->consolidate_result['division'] = getExamDivision($consolidate_result->consolidate_result['percentage']);
                            
//                             if ($exam_result->exam_type != "gpa") {
//                                 $consolidate_percentage_grade = ($consolidate_get_total * 100) / $consolidate_max_total;
//                                 $consolidate_result->consolidate_result['result'] = $consolidate_get_total . "/" . $consolidate_max_total;
//                                 $consolidate_result->consolidate_result['grade'] = findExamGrade($exam_grade, $exam_result->exam_type, $consolidate_percentage_grade);
//                                 $consolidate_result->consolidate_result['result_status'] = $consolidate_result_status;
//                             } elseif ($exam_result->exam_type == "gpa") {
//                                 $consolidate_percentage_grade = ($consolidate_get_total * 100) / $consolidate_subjects_total;
//                                 $consolidate_result->consolidate_result['result'] = $consolidate_get_total . "/" . $consolidate_subjects_total;
//                                 $consolidate_result->consolidate_result['grade'] = findExamGrade($exam_grade, $exam_result->exam_type, $consolidate_percentage_grade);
//                             }

//                             $consolidate_exam_result_percentage = $consolidate_percentage_grade;
//                         }
                        
//                         $exam->consolidated_exam_result = $consolidate_result;
//                     }

//                     $exam->percentage = strval($exam->percentage);
//                     $data['exam'] = $exam;
//                 }

//                 $data['status'] = "200";
//                 json_output($response['status'], $data);
//             }
//         }
//     }
// }
    //end
// ADDING DATA FOR ONCE AGAIN 14-10 FOR GRAND TOTAL class_schedule UP CODE IS MINE TOTAL UP CODE IS ORIGINAL CODE 

public function getExamResult()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        return;
    }

    $check_auth_client = $this->auth_model->check_auth_client();

    if ($check_auth_client != true) {
        json_output(401, array('status' => 401, 'message' => 'Unauthorized.'));
        return;
    }

    $response = $this->auth_model->auth();

    if ($response['status'] != 200) {
        json_output($response['status'], $response);
        return;
    }

    $_POST = json_decode(file_get_contents("php://input"), true);

    $school_id = $_POST['schoolId'] ?? null;
    $exam_group_class_batch_exam_id = $_POST['exam_group_class_batch_exam_id'] ?? null;
    $student_id = $_POST['student_id'] ?? null;

    if (empty($school_id) || empty($exam_group_class_batch_exam_id) || empty($student_id)) {
        json_output(400, array('status' => 400, 'message' => 'Missing required parameters (schoolId, exam_group_class_batch_exam_id, or student_id).'));
        return;
    }

    if ($school_id != 1000) {
        $this->switchDatabase($school_id);
    }

    $student = $this->student_model->get($student_id);

    if (empty($student)) {
        json_output(404, array('status' => 404, 'message' => 'Student not found.'));
        return;
    }
    //ADDING DATA FOR TO BLOCK STUDENTS 06-11

    // $student_session = $this->db->select('id')
    //     ->from('student_session')
    //     ->where('student_id', $student_id)
    //     ->get()
    //     ->row();

    // if (empty($student_session)) {
    //     json_output(404, array('status' => 404, 'message' => 'Student session not found.'));
    //     return;
    // }

    // $student_session_id = $student_session->id;

    // // ✅ Apply Result Fee Blocking Rule
    // $school_settings = $this->db->get_where('sch_settings', ['id' => $school_id])->row_array();

    // if (!empty($school_settings) && intval($school_settings['result_by_fee']) === 1) {

    //     // Check if any fee assigned
    //     $fee_assigned = $this->db->where('student_session_id', $student_session_id)
    //                              ->from('student_fees_master')
    //                              ->count_all_results();

    //     // Get pending fee using model
    //     $due_amount = $this->studentfee_model->getDueAmountByStudent($student_session_id);

    //     // ✅ Block if:
    //     // 1) Fee is assigned and due > 0
    //     // 2) No fee assigned at all
    //     if ($due_amount > 0 || $fee_assigned == 0) {
    //         json_output(200, array(
    //             'status' => '403',
    //             'message' => 'Access to your result has been restricted as your fee payment is due. Please complete the payment to unlock your result.',
    //             'due_amount' => strval($due_amount)
    //         ));
    //         return;
    //     }
    // }
    // END
    $exam_result = $this->examgroup_model->searchExamResult(
        $student->student_session_id,
        $exam_group_class_batch_exam_id,
        true,
        true
    );

    $exam_grade = $this->grade_model->getGradeDetails();

    $data = array('status' => '200', 'exam' => new stdClass);

    if (empty($exam_result->exam_result)) {
        json_output(200, $data);
        return;
    }

    $exam = new stdClass;
    $exam->exam_group_class_batch_exam_id = $exam_result->exam_group_class_batch_exam_id;
    $exam->exam_group_id = $exam_result->exam_group_id;
    $exam->exam = $exam_result->exam;
    $exam->exam_group = $exam_result->name;
    $exam->description = $exam_result->description;
    $exam->exam_type = $exam_result->exam_type;
    $exam->subject_result = array();
    $exam->total_max_marks = 0;
    $exam->total_get_marks = 0;
    $exam->total_exam_points = "0";
    $exam->exam_quality_points = 0;
    $exam->exam_credit_hour = 0;
    $exam->min_passing_percentage = $exam_result->min_passing_percentage ?? 0;
    $exam->exam_result_status = "pass";
    $exam->is_consolidate = strval($exam_result->exam_result['exam_connection'] == 0 ? "0" : "1");

    $g_details = $this->db->select('subject_heading_1, subject_heading_2, subject_heading_3, subject_heading_4')
        ->from('exam_groups')
        ->where('id', $exam_result->exam_group_id)
        ->get()
        ->row_array();

    if ($exam_result->exam_result['exam_connection'] == 0) {
        foreach ($exam_result->exam_result['result'] as $exam_result_value) {
            $subject_marks_query = $this->db->select('max_marks, theory_marks,practical_marks, project_marks , written_marks')
                ->from('exam_group_class_batch_exam_subjects')
                ->where('exam_group_class_batch_exams_id', $exam_result_value->exam_group_class_batch_exams_id)
                ->where('subject_id', $exam_result_value->subject_id)
                ->get()
                ->row_array();

          $result_marks_query = $this->db->select('get_marks, practical_marks, project_marks, written_marks, get_marks_attendance, practical_marks_attendance, project_marks_attendance, written_marks_attendance')
    ->from('exam_group_exam_results')
    ->where('id', $exam_result_value->exam_group_exam_results_id)  // Changed this line
    ->get()
    ->row_array();

     
            $max_theory = floatval($subject_marks_query['theory_marks'] ?? $subject_marks_query['max_marks'] ?? 0);
            $max_oral = floatval($subject_marks_query['practical_marks'] ?? 0);
            $max_practical = floatval($subject_marks_query['project_marks'] ?? 0);
            $max_written = floatval($subject_marks_query['written_marks'] ?? 0);

            $theory_marks = floatval($result_marks_query['get_marks'] ?? $exam_result_value->get_marks ?? 0);
            // Align oral, practical, and written marks with theory marks if they match max marks (indicating potential data error)
            $oral_marks = floatval($result_marks_query['practical_marks'] ?? $exam_result_value->practical_marks?? 0);
            // if ($oral_marks == $max_oral && $theory_marks < $max_theory) {
            //     $oral_marks = $theory_marks;
            // }
            $practical_marks = floatval($result_marks_query['project_marks'] ?? $exam_result_value->project_marks ?? 0);
            // if ($practical_marks == $max_practical && $theory_marks < $max_theory) {
            //     $practical_marks = $theory_marks;
            // }
            $written_marks = floatval($result_marks_query['written_marks'] ?? $exam_result_value->written_marks ?? 0);
            // if ($written_marks == $max_written && $theory_marks < $max_theory) {
            //     $written_marks = $theory_marks;
            // } adding data for values

            $subject_get_marks = $theory_marks + $oral_marks + $practical_marks + $written_marks;
            $subject_max_marks = $max_theory + $max_oral + $max_practical + $max_written;

            $percentage = ($subject_max_marks > 0) ? ($subject_get_marks / $subject_max_marks) * 100 : 0;

            $exam->total_max_marks += $subject_max_marks;
            $exam->total_get_marks += $subject_get_marks;

            if ($exam_result_value->attendence != "present" || $percentage < $exam->min_passing_percentage) {
                $exam->exam_result_status = "fail";
            }

            $min_passing_marks = ($exam->min_passing_percentage / 100) * $subject_max_marks;

            $theory_attendance = ($theory_marks > 0 || (isset($result_marks_query['get_marks_attendance']) && $result_marks_query['get_marks_attendance'] == 'present')) ? 'present' : 'absent';
            $oral_attendance = ($oral_marks > 0 || (isset($result_marks_query['practical_marks_attendance']) && $result_marks_query['practical_marks_attendance'] == 'present')) ? 'present' : 'absent';
            $practical_attendance = ($practical_marks > 0 || (isset($result_marks_query['project_marks_attendance']) && $result_marks_query['project_marks_attendance'] == 'present')) ? 'present' : 'absent';
            $written_attendance = ($written_marks > 0 || (isset($result_marks_query['written_marks_attendance']) && $result_marks_query['written_marks_attendance'] == 'present')) ? 'present' : 'absent';

            $subject_array = array(
                'name' => $exam_result_value->name ?? 'Unknown Subject',
                'code' => strval($exam_result_value->code ?? ''),
                'exam_group_class_batch_exams_id' => $exam_result_value->exam_group_class_batch_exams_id ?? '',
                'room_no' => $exam_result_value->room_no ?? '',
                'max_marks' => strval($subject_max_marks),
                'min_marks' => strval(number_format($min_passing_marks, 2, '.', '') ?: "0"),
                'subject_id' => $exam_result_value->subject_id ?? '',
                'attendence' => $exam_result_value->attendence ?? 'present',
                'get_marks' => strval($subject_get_marks),
                'exam_group_exam_results_id' => $exam_result_value->exam_group_exam_results_id ?? '',
                'note' => $exam_result_value->note ?? '',
                'duration' => $exam_result_value->duration ?? '',
                'credit_hours' => strval($exam_result_value->credit_hours ?? 0),
                'exam_grade' => findExamGrade($exam_grade, $exam_result->exam_type, $percentage),
                'assessments' => array(
                    array(
                        'type' => !empty($g_details['subject_heading_1']) ? $g_details['subject_heading_1'] : 'Theory Marks',
                        'get_marks' => strval($theory_marks),
                        'max_marks' => strval($max_theory),
                        'attendance' => $theory_attendance
                    ),
                    array(
                        'type' => !empty($g_details['subject_heading_2']) ? $g_details['subject_heading_2'] : 'Oral Marks',
                        'get_marks' => strval($oral_marks),
                        'max_marks' => strval($max_oral),
                        'attendance' => $oral_attendance
                    ),
                    array(
                        'type' => !empty($g_details['subject_heading_3']) ? $g_details['subject_heading_3'] : 'Practical Marks',
                        'get_marks' => strval($practical_marks),
                        'max_marks' => strval($max_practical),
                        'attendance' => $practical_attendance
                    ),
                    array(
                        'type' => !empty($g_details['subject_heading_4']) ? $g_details['subject_heading_4'] : 'Written Marks',
                        'get_marks' => strval($written_marks),
                        'max_marks' => strval($max_written),
                        'attendance' => $written_attendance
                    )
                )
            );

            if ($exam_result->exam_type == "gpa") {
                $point = findGradePoints($exam_grade, $exam_result->exam_type, $percentage);
                $exam->exam_quality_points += ($exam_result_value->credit_hours * $point);
                $exam->exam_credit_hour += $exam_result_value->credit_hours;
                $exam->total_exam_points += $point;
                $subject_array['exam_grade_point'] = number_format($point, 2, '.', '');
                $subject_array['exam_quality_points'] = strval($exam_result_value->credit_hours * $point);
            }

            $exam->subject_result[] = $subject_array;
        }

        $exam->total_max_marks = strval($exam->total_max_marks);
        $exam->total_get_marks = strval($exam->total_get_marks);
        $exam->percentage = ($exam->total_max_marks > 0) ? strval(number_format(($exam->total_get_marks * 100) / $exam->total_max_marks, 2)) : "0.00";
        $exam->division = getExamDivision($exam->percentage);
        $exam->exam_grade = findExamGrade($exam_grade, $exam_result->exam_type, floatval($exam->percentage));
    } else {
        $exam_connected_exam = $exam_result->exam_result['exam_result']['exam_result_' . $exam_result->exam_group_class_batch_exam_id] ?? [];

        if (!empty($exam_connected_exam)) {
            foreach ($exam_connected_exam as $exam_result_value) {
                $subject_marks_query = $this->db->select('max_marks, theory_marks,practical_marks, project_marks,  written_marks')
                    ->from('exam_group_class_batch_exam_subjects')
                    ->where('exam_group_class_batch_exams_id', $exam_result_value->exam_group_class_batch_exams_id)
                    ->where('subject_id', $exam_result_value->subject_id)
                    ->get()
                    ->row_array();

               $result_marks_query = $this->db->select('get_marks, practical_marks, project_marks, written_marks, get_marks_attendance, practical_marks_attendance, project_marks_attendance, written_marks_attendance')
    ->from('exam_group_exam_results')
    ->where('id', $exam_result_value->exam_group_exam_results_id)  // Changed this line
    ->get()
    ->row_array();

              
                $max_theory = floatval($subject_marks_query['theory_marks'] ?? $subject_marks_query['max_marks'] ?? 0);
                $max_oral = floatval($subject_marks_query['practical_marks'] ?? 0);
                $max_practical = floatval($subject_marks_query['project_marks'] ?? 0);
                $max_written = floatval($subject_marks_query['written_marks'] ?? 0);

                  $theory_marks = floatval($result_marks_query['get_marks'] ?? $exam_result_value->get_marks ?? 0);
                $oral_marks = floatval($result_marks_query['practical_marks'] ?? $exam_result_value->practical_marks ?? 0);
                // if ($oral_marks == $max_oral && $theory_marks < $max_theory) {
                //     $oral_marks = $theory_marks;
                // }
                $practical_marks = floatval($result_marks_query['project_marks'] ?? $exam_result_value->project_marks ?? 0);
                // if ($practical_marks == $max_practical && $theory_marks < $max_theory) {
                //     $practical_marks = $theory_marks;
                // }
                $written_marks = floatval($result_marks_query['written_marks'] ?? $exam_result_value->written_marks ?? 0);
                // if ($written_marks == $max_written && $theory_marks < $max_theory) {
                //     $written_marks = $theory_marks;
                // }

                $subject_get_marks = $theory_marks + $oral_marks + $practical_marks + $written_marks;
                $subject_max_marks = $max_theory + $max_oral + $max_practical + $max_written;

                $percentage = ($subject_max_marks > 0) ? ($subject_get_marks / $subject_max_marks) * 100 : 0;

                $exam->total_max_marks += $subject_max_marks;
                $exam->total_get_marks += $subject_get_marks;

                if ($exam_result_value->attendence != "present" || $subject_get_marks < ($exam_result_value->min_marks ?? 0)) {
                    $exam->exam_result_status = "fail";
                }

                $theory_attendance = ($theory_marks > 0 || (isset($result_marks_query['get_marks_attendance']) && $result_marks_query['get_marks_attendance'] == 'present')) ? 'present' : 'absent';
                $oral_attendance = ($oral_marks > 0 || (isset($result_marks_query['practical_marks_attendance']) && $result_marks_query['practical_marks_attendance'] == 'present')) ? 'present' : 'absent';
                $practical_attendance = ($practical_marks > 0 || (isset($result_marks_query['project_marks_attendance']) && $result_marks_query['project_marks_attendance'] == 'present')) ? 'present' : 'absent';
                $written_attendance = ($written_marks > 0 || (isset($result_marks_query['written_marks_attendance']) && $result_marks_query['written_marks_attendance'] == 'present')) ? 'present' : 'absent';

                $subject_array = array(
                    'name' => $exam_result_value->name ?? 'Unknown Subject',
                    'code' => strval($exam_result_value->code ?? ''),
                    'exam_group_class_batch_exams_id' => $exam_result_value->exam_group_class_batch_exams_id ?? '',
                    'room_no' => $exam_result_value->room_no ?? '',
                    'max_marks' => strval($subject_max_marks),
                    'min_marks' => strval($exam_result_value->min_marks ?? "0"),
                    'subject_id' => $exam_result_value->subject_id ?? '',
                    'attendence' => $exam_result_value->attendence ?? 'present',
                    'get_marks' => strval($subject_get_marks),
                    'exam_group_exam_results_id' => $exam_result_value->exam_group_exam_results_id ?? '',
                    'note' => $exam_result_value->note ?? '',
                    'duration' => $exam_result_value->duration ?? '',
                    'credit_hours' => strval($exam_result_value->credit_hours ?? 0),
                    'exam_grade' => findExamGrade($exam_grade, $exam_result->exam_type, $percentage),
                    'assessments' => array(
                        array(
                            'type' => !empty($g_details['subject_heading_1']) ? $g_details['subject_heading_1'] : 'Theory Marks',
                            'get_marks' => strval($theory_marks),
                            'max_marks' => strval($max_theory),
                            'attendance' => $theory_attendance
                        ),
                        array(
                            'type' => !empty($g_details['subject_heading_2']) ? $g_details['subject_heading_2'] : 'Oral Marks',
                            'get_marks' => strval($oral_marks),
                            'max_marks' => strval($max_oral),
                            'attendance' => $oral_attendance
                        ),
                        array(
                            'type' => !empty($g_details['subject_heading_3']) ? $g_details['subject_heading_3'] : 'Practical Marks',
                            'get_marks' => strval($practical_marks),
                            'max_marks' => strval($max_practical),
                            'attendance' => $practical_attendance
                        ),
                        array(
                            'type' => !empty($g_details['subject_heading_4']) ? $g_details['subject_heading_4'] : 'Written Marks',
                            'get_marks' => strval($written_marks),
                            'max_marks' => strval($max_written),
                            'attendance' => $written_attendance
                        )
                    )
                );

                if ($exam_result->exam_type == "gpa") {
                    $point = findGradePoints($exam_grade, $exam_result->exam_type, $percentage);
                    $exam->exam_quality_points += ($exam_result_value->credit_hours * $point);
                    $exam->exam_credit_hour += $exam_result_value->credit_hours;
                    $exam->total_exam_points += $point;
                    $subject_array['exam_grade_point'] = number_format($point, 2, '.', '');
                }

                $exam->subject_result[] = $subject_array;
            }

            $exam->total_max_marks = strval($exam->total_max_marks);
            $exam->total_get_marks = strval($exam->total_get_marks);
            $exam->percentage = ($exam->total_max_marks > 0) ? strval(number_format(($exam->total_get_marks * 100) / $exam->total_max_marks, 2)) : "0.00";
            $exam->division = getExamDivision($exam->percentage);
            $exam->exam_grade = findExamGrade($exam_grade, $exam_result->exam_type, floatval($exam->percentage));
        }

        $consolidate_result = new stdClass;
        $consolidate_result->exam_array = array();
        $consolidate_result->consolidate_result = array();
        $consolidate_get_total = 0;
        $consolidate_max_total = 0;
        $consolidate_subjects_total = 0;
        $consolidate_result_status = "pass";

        if (!empty($exam_result->exam_result['exams'])) {
            foreach ($exam_result->exam_result['exams'] as $each_exam_value) {
                if ($exam_result->exam_type != "gpa") {
                    $consolidate_each = getCalculatedExam($exam_result->exam_result['exam_result'], $each_exam_value->id);
                    if ($consolidate_each->exam_status == "fail") {
                        $consolidate_result_status = "fail";
                    }
                    $consolidate_get_percentage_mark = getConsolidateRatio($exam_result->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_each->get_marks);
                    $each_exam_value->percentage = $consolidate_get_percentage_mark;
                    $consolidate_get_total += $consolidate_get_percentage_mark;
                    $consolidate_max_total += $consolidate_each->max_marks;
                } else {
                    $consolidate_each = getCalculatedExamGradePoints($exam_result->exam_result['exam_result'], $each_exam_value->id, $exam_grade, $exam_result->exam_type);
                    $each_exam_value->total_points = $consolidate_each->total_points;
                    $each_exam_value->total_exams = $consolidate_each->total_exams;
                    $consolidate_exam_result = ($consolidate_each->total_points / $consolidate_each->total_exams);
                    $consolidate_get_percentage_mark = getConsolidateRatio($exam_result->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_exam_result);
                    $each_exam_value->percentage = $consolidate_get_percentage_mark;
                    $consolidate_get_total += $consolidate_get_percentage_mark;
                    $consolidate_subjects_total += $consolidate_each->total_exams;
                    $each_exam_value->exam_result = number_format($consolidate_exam_result, 2, '.', '');
                }
                $consolidate_result->exam_array[] = $each_exam_value;
            }

            $consolidate_result->consolidate_result['marks_obtain'] = strval($consolidate_get_total);
            $consolidate_result->consolidate_result['marks_total'] = strval($consolidate_max_total);
            $consolidate_result->consolidate_result['percentage'] = ($consolidate_max_total > 0) ? strval(number_format(($consolidate_get_total * 100) / $consolidate_max_total, 2)) : "0.00";
            $consolidate_result->consolidate_result['division'] = getExamDivision($consolidate_result->consolidate_result['percentage']);

            if ($exam_result->exam_type != "gpa") {
                $consolidate_percentage_grade = $consolidate_result->consolidate_result['percentage'];
                $consolidate_result->consolidate_result['result'] = $consolidate_get_total . "/" . $consolidate_max_total;
                $consolidate_result->consolidate_result['grade'] = findExamGrade($exam_grade, $exam_result->exam_type, floatval($consolidate_percentage_grade));
                $consolidate_result->consolidate_result['result_status'] = $consolidate_result_status;
            } else {
                $consolidate_percentage_grade = ($consolidate_subjects_total > 0) ? ($consolidate_get_total * 100) / $consolidate_subjects_total : 0;
                $consolidate_result->consolidate_result['result'] = $consolidate_get_total . "/" . $consolidate_subjects_total;
                $consolidate_result->consolidate_result['grade'] = findExamGrade($exam_grade, $exam_result->exam_type, $consolidate_percentage_grade);
            }
        }

        $exam->consolidated_exam_result = $consolidate_result;
    }

    $data['exam'] = $exam;
    json_output(200, $data);
}

//END




    public function getGradeByMarks($marks = 0)
    {
        $gradeList = $this->grade_model->get();
        if (empty($gradeList)) {
            return "empty list";
        } else {

            foreach ($gradeList as $grade_key => $grade_value) {
                if (round($marks) >= $grade_value['mark_from'] && round($marks) <= $grade_value['mark_upto']) {
                    return $grade_value['name'];
                    break;
                }
            }
            return "no record found";
        }
    }

    public function Parent_GetStudentsList()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $_POST = json_decode(file_get_contents("php://input"), true);

                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $array = array();
                    $parent_id       = $this->input->post('parent_id');
                    $students_array  = $this->student_model->read_siblings_students($parent_id);
                    $array['childs'] = $students_array;
                    
                    json_output($response['status'], $array);
                }
            }
        }
    }

    public function getModuleStatus()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $_POST     = json_decode(file_get_contents("php://input"), true);
                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $user                = $this->input->post('user');
                    $resp['module_list'] = $this->module_model->get($user);
                    
                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function searchuser()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $params     = json_decode(file_get_contents('php://input'), true);
                    
                $school_id = $params['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $data = array();

                    $student_id = $params['student_id'];

                    $keyword = $params['keyword'];

                    $chat_user    = $this->chatuser_model->getMyID($student_id, 'student');
                    $chat_user_id = 0;
                    if (!empty($chat_user)) {
                        $chat_user_id = $chat_user->id;
                    }

                    $resp['chat_user'] = $this->chatuser_model->searchForUser($keyword, $chat_user_id, 'student', $student_id);
                    json_output($response['status'], $resp);
                }
            }
        }
    }

    public function addChatUser()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $params     = json_decode(file_get_contents('php://input'), true);
                $school_id = $params['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                   
                    $user_type   = $params['user_type'];
                    $user_id     = $params['user_id'];
                    $student_id  = $params['student_id'];
                    
                    $first_entry = array(
                                            'user_type'  => "student",
                                            'student_id' => $student_id,
                                        );
                    
                    $insert_data = array('user_type' => strtolower($user_type), 'create_student_id' => null);

                    if ($user_type == "Student") {
                        
                        $insert_data['student_id'] = $user_id;
                    
                    } elseif ($user_type == "Staff") {
                        
                        $insert_data['staff_id'] = $user_id;
                    }
                    
                    $insert_message = array(
                        'message'            => 'you are now connected on chat',
                        'chat_user_id'       => 0,
                        'is_first'           => 1,
                        'chat_connection_id' => 0,
                    );

                    //===================
                    $new_user_record = $this->chatuser_model->addNewUserForStudent($first_entry, $insert_data, 'student', $student_id, $insert_message);
                    $json_record     = json_decode($new_user_record);

                    //==================

                    $new_user           = $this->chatuser_model->getChatUserDetail($json_record->new_user_id);
                    $chat_user          = $this->chatuser_model->getMyID($student_id, 'student');
                    $data['chat_user']  = $chat_user;
                    $chat_connection_id = $json_record->new_user_chat_connection_id;
                    $chat_to_user       = 0;
                    $user_last_chat     = $this->chatuser_model->getLastMessages($chat_connection_id);

                    $chat_connection = $this->chatuser_model->getChatConnectionByID($chat_connection_id);
                    if (!empty($chat_connection)) {
                        $chat_to_user       = $chat_connection->chat_user_one;
                        $chat_connection_id = $chat_connection->id;
                        if ($chat_connection->chat_user_one == $chat_user->id) {
                            $chat_to_user = $chat_connection->chat_user_two;
                        }
                    }

                    $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'), 'new_user' => $new_user, 'chat_connection_id' => $json_record->new_user_chat_connection_id, 'chat_records' => $chat_records, 'user_last_chat' => $user_last_chat);
                    
                    json_output($response['status'], $array);
                }
            }
        }
    }

    public function liveclasses()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {

            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $_POST     = json_decode(file_get_contents('php://input'), true);
                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                if ($response['status'] == 200) {
                    
                    $student_id   = $this->input->post('student_id');
                    $result       = $this->student_model->get($student_id);
                    $class_id     = $result->class_id;
                    $section_id   = $result->section_id;
                    $live_classes = $this->conference_model->getByStudentClassSection($class_id, $section_id);
                    
                    if (!empty($live_classes)) {
                        
                        foreach ($live_classes as $lc_key => $lc_value) {
                            
                            $live_url                            = json_decode($lc_value->return_response);
                            $live_classes[$lc_key]->{'join_url'} = $live_url->join_url;
                            unset($lc_value->return_response);
                        }
                    }

                    $data["live_classes"] = $live_classes;
                    json_output($response['status'], $data);
                }
            }
        }
    }

    public function livehistory()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $_POST     = json_decode(file_get_contents('php://input'), true);
                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $insert_data = array(
                                            'student_id'    => $this->input->post('student_id'),
                                            'conference_id' => $this->input->post('conference_id'),
                                        );
                    
                    $this->conference_model->updatehistory($insert_data);
                    $array = array('status' => '1', 'msg' => 'Success');
                    json_output($response['status'], $array);
                }
            }
        }
    }

    public function gmeetclasses()
    {
        $method = $this->input->server('REQUEST_METHOD');
        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $check_auth_client = $this->auth_model->check_auth_client();
            if ($check_auth_client == true) {
                
                $_POST     = json_decode(file_get_contents('php://input'), true);
                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }

                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $student_id   = $this->input->post('student_id');
                    $result       = $this->student_model->get($student_id);
                    $class_id     = $result->class_id;
                    $section_id   = $result->section_id;
                    $live_classes = $this->gmeet_model->getByStudentClassSection($class_id, $section_id);

                    $data["live_classes"] = $live_classes;
                    json_output($response['status'], $data);
                }
            }
        }
    }

    public function gmeethistory()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $_POST = json_decode(file_get_contents("php://input"), true);
                
                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    $insert_data = array(
                        'student_id' => $this->input->post('student_id'),
                        'gmeet_id'   => $this->input->post('gmeet_id'),
                    );
                    
                    $this->gmeet_model->updatehistory($insert_data);
                    $array = array('status' => '1', 'msg' => 'Success');

                    json_output($response['status'], $array);
                }
            }
        }
    }

    public function checkProfileUpdate()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $params     = json_decode(file_get_contents('php://input'), true);
                $school_id = $params['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $school_setting = $this->setting_model->getSchoolDetail()->student_profile_edit;
                    $array          = array('status' => '1', 'student_profile_edit' => $school_setting);
                    json_output($response['status'], $array);
                }
            }
        }
    }

    public function profileUpdateFields()
    {
        $method = $this->input->server('REQUEST_METHOD');
        
        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                $_POST = json_decode(file_get_contents("php://input"), true);

                $school_id = $_POST['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {

                    
                    $student_id = $this->input->post('student_id');

                    $inserted_fields        = $this->student_edit_field_model->get();
                    $result['id']           = $student_id;
                    $student                = $this->student_model->get($student_id);
                    $genderList             = $this->customlib->getGender();
                    $result['student']      = $student;
                    $result['genderList']   = $genderList;
                    $vehroute_result        = $this->vehroute_model->get();
                    $result['vehroutelist'] = $vehroute_result;
                    $category               = $this->category_model->get();
                    $result['categorylist'] = $category;
                    $result["bloodgroup"]   = $this->config->item('bloodgroup');
                    $array                  = array();
                    $sch_setting_detail     = $this->setting_model->getSetting();
                    
                    if (!empty($inserted_fields)) {
                        
                        foreach ($inserted_fields as $field_key => $field_value) {
                            
                            $obj         = new stdClass();
                            $obj->name   = $field_value->name;
                            $obj->status = check_student_field_status($sch_setting_detail, $field_value);
                            $array[]     = $obj;
                        }
                    }

                    $result['student_details'] = $array;
                    $array                     = array('status' => '1', 'result' => $result);
                    json_output($response['status'], $array);
                }
            }
        }
    }

    public function editprofile()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                /*$params    = json_decode(file_get_contents('php://input'), true);
                $school_id = $params['schoolId'];

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }*/
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $post_data = $this->input->POST();

                    $this->form_validation->set_error_delimiters('', '');
                    $student_id = $this->input->post('student_id');
                    $data['id'] = $student_id;
                    $post_data  = $this->input->post();
                    if (isset($post_data['firstname'])) {
                        $this->form_validation->set_rules('firstname', 'first_name', 'trim|required|xss_clean');
                    }
                    if (isset($post_data['guardian_is'])) {
                        $this->form_validation->set_rules('guardian_is', 'guardian', 'trim|required|xss_clean');
                    }
                    if (isset($post_data['dob'])) {
                        $this->form_validation->set_rules('dob', 'date_of_birth', 'trim|required|xss_clean');
                    }
                    if (isset($post_data['gender'])) {
                        $this->form_validation->set_rules('gender', 'gender', 'trim|required|xss_clean');
                    }
                    if (isset($post_data['guardian_name'])) {
                        $this->form_validation->set_rules('guardian_name', 'guardian_name', 'trim|required|xss_clean');
                    }

                    if (isset($post_data['guardian_phone'])) {
                        $this->form_validation->set_rules('guardian_phone', 'guardian_phone', 'trim|required|xss_clean');
                    }

                    if ($this->form_validation->run() == false) {

                        $validation_error = array();

                        if (isset($post_data['firstname'])) {
                            $validation_error['firstname'] = form_error('firstname');
                        }
                        if (isset($post_data['guardian_is'])) {
                            $validation_error['guardian_is'] = form_error('guardian_is');
                        }
                        if (isset($post_data['dob'])) {
                            $validation_error['dob'] = form_error('dob');
                        }
                        if (isset($post_data['gender'])) {
                            $validation_error['gender'] = form_error('gender');
                        }
                        if (isset($post_data['guardian_name'])) {
                            $validation_error['guardian_name'] = form_error('guardian_name');
                        }

                        if (isset($post_data['guardian_phone'])) {
                            $validation_error['guardian_phone'] = form_error('guardian_phone');
                        }

                        $array = array('status' => '0', 'error' => $validation_error);
                    } else {

                        $student_id = $student_id;
                        $data       = array(
                            'id' => $student_id,
                        );

                        $firstname = $this->input->post('firstname');
                        if (isset($firstname)) {
                            $data['firstname'] = $this->input->post('firstname');
                        }
                        $rte = $this->input->post('rte');
                        if (isset($rte)) {
                            $data['rte'] = $this->input->post('rte');
                        }
                        $pincode = $this->input->post('pincode');
                        if (isset($pincode)) {
                            $data['pincode'] = $this->input->post('pincode');
                        }
                        $cast = $this->input->post('cast');
                        if (isset($cast)) {
                            $data['cast'] = $this->input->post('cast');
                        }
                        $guardian_is = $this->input->post('guardian_is');
                        if (isset($guardian_is)) {
                            $data['guardian_is'] = $this->input->post('guardian_is');
                        }
                        $previous_school = $this->input->post('previous_school');
                        if (isset($previous_school)) {
                            $data['previous_school'] = $this->input->post('previous_school');
                        }
                        $dob = $this->input->post('dob');
                        if (isset($dob)) {
                            $data['dob'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob')));
                        }
                        $current_address = $this->input->post('current_address');
                        if (isset($current_address)) {
                            $data['current_address'] = $this->input->post('current_address');
                        }
                        $permanent_address = $this->input->post('permanent_address');
                        if (isset($permanent_address)) {
                            $data['permanent_address'] = $this->input->post('permanent_address');
                        }
                        $bank_account_no = $this->input->post('bank_account_no');
                        if (isset($bank_account_no)) {
                            $data['bank_account_no'] = $this->input->post('bank_account_no');
                        }
                        $bank_name = $this->input->post('bank_name');
                        if (isset($bank_name)) {
                            $data['bank_name'] = $this->input->post('bank_name');
                        }
                        $ifsc_code = $this->input->post('ifsc_code');
                        if (isset($ifsc_code)) {
                            $data['ifsc_code'] = $this->input->post('ifsc_code');
                        }
                        $guardian_occupation = $this->input->post('guardian_occupation');
                        if (isset($guardian_occupation)) {
                            $data['guardian_occupation'] = $this->input->post('guardian_occupation');
                        }
                        $guardian_email = $this->input->post('guardian_email');
                        if (isset($guardian_email)) {
                            $data['guardian_email'] = $this->input->post('guardian_email');
                        }
                        $gender = $this->input->post('gender');
                        if (isset($gender)) {
                            $data['gender'] = $this->input->post('gender');
                        }
                        $guardian_name = $this->input->post('guardian_name');
                        if (isset($guardian_name)) {
                            $data['guardian_name'] = $this->input->post('guardian_name');
                        }
                        $guardian_relation = $this->input->post('guardian_relation');
                        if (isset($guardian_relation)) {
                            $data['guardian_relation'] = $this->input->post('guardian_relation');
                        }
                        $guardian_phone = $this->input->post('guardian_phone');
                        if (isset($guardian_phone)) {
                            $data['guardian_phone'] = $this->input->post('guardian_phone');
                        }
                        $guardian_address = $this->input->post('guardian_address');
                        if (isset($guardian_address)) {
                            $data['guardian_address'] = $this->input->post('guardian_address');
                        }
                        $adhar_no = $this->input->post('adhar_no');
                        if (isset($adhar_no)) {
                            $data['adhar_no'] = $this->input->post('adhar_no');
                        }
                        $samagra_id = $this->input->post('samagra_id');
                        if (isset($samagra_id)) {
                            $data['samagra_id'] = $this->input->post('samagra_id');
                        }

                        $house             = $this->input->post('house');
                        $blood_group       = $this->input->post('blood_group');
                        $measurement_date  = $this->input->post('measure_date');
                        $roll_no           = $this->input->post('roll_no');
                        $lastname          = $this->input->post('lastname');
                        $category_id       = $this->input->post('category_id');
                        $religion          = $this->input->post('religion');
                        $mobileno          = $this->input->post('mobileno');
                        $email             = $this->input->post('email');
                        $admission_date    = $this->input->post('admission_date');
                        $height            = $this->input->post('height');
                        $weight            = $this->input->post('weight');
                        $father_name       = $this->input->post('father_name');
                        $father_phone      = $this->input->post('father_phone');
                        $father_occupation = $this->input->post('father_occupation');
                        $mother_name       = $this->input->post('mother_name');
                        $mother_phone      = $this->input->post('mother_phone');
                        $mother_occupation = $this->input->post('mother_occupation');

                        if (isset($measurement_date)) {
                            $data['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
                        }

                        if (isset($house)) {
                            $data['school_house_id'] = $this->input->post('house');
                        }
                        if (isset($blood_group)) {

                            $data['blood_group'] = $this->input->post('blood_group');
                        }

                        if (isset($lastname)) {

                            $data['lastname'] = $this->input->post('lastname');
                        }

                        if (isset($category_id)) {

                            $data['category_id'] = $this->input->post('category_id');
                        }

                        if (isset($religion)) {

                            $data['religion'] = $this->input->post('religion');
                        }

                        if (isset($mobileno)) {

                            $data['mobileno'] = $this->input->post('mobileno');
                        }

                        if (isset($email)) {

                            $data['email'] = $this->input->post('email');
                        }

                        if (isset($admission_date)) {

                            $data['admission_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('admission_date')));
                        }

                        if (isset($height)) {

                            $data['height'] = $this->input->post('height');
                        }

                        if (isset($weight)) {

                            $data['weight'] = $this->input->post('weight');
                        }

                        if (isset($father_name)) {

                            $data['father_name'] = $this->input->post('father_name');
                        }

                        if (isset($father_phone)) {

                            $data['father_phone'] = $this->input->post('father_phone');
                        }

                        if (isset($father_occupation)) {

                            $data['father_occupation'] = $this->input->post('father_occupation');
                        }

                        if (isset($mother_name)) {

                            $data['mother_name'] = $this->input->post('mother_name');
                        }

                        if (isset($mother_phone)) {

                            $data['mother_phone'] = $this->input->post('mother_phone');
                        }

                        if (isset($mother_occupation)) {

                            $data['mother_occupation'] = $this->input->post('mother_occupation');
                        }

                        $this->student_model->add($data);

                        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                            $fileInfo = pathinfo($_FILES["file"]["name"]);
                            $img_name = $student_id . '.' . $fileInfo['extension'];
                            move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/student_images/" . $img_name);
                            $data_img = array('id' => $student_id, 'image' => 'uploads/student_images/' . $img_name);
                            $this->student_model->add($data_img);
                        }

                        if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                            $fileInfo = pathinfo($_FILES["father_pic"]["name"]);
                            $img_name = $student_id . "father" . '.' . $fileInfo['extension'];
                            move_uploaded_file($_FILES["father_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                            $data_img = array('id' => $student_id, 'father_pic' => 'uploads/student_images/' . $img_name);
                            $this->student_model->add($data_img);
                        }

                        if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                            $fileInfo = pathinfo($_FILES["mother_pic"]["name"]);
                            $img_name = $student_id . "mother" . '.' . $fileInfo['extension'];
                            move_uploaded_file($_FILES["mother_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                            $data_img = array('id' => $student_id, 'mother_pic' => 'uploads/student_images/' . $img_name);
                            $this->student_model->add($data_img);
                        }

                        if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
                            $fileInfo = pathinfo($_FILES["guardian_pic"]["name"]);
                            $img_name = $student_id . "guardian" . '.' . $fileInfo['extension'];
                            move_uploaded_file($_FILES["guardian_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                            $data_img = array('id' => $student_id, 'guardian_pic' => 'uploads/student_images/' . $img_name);
                            $this->student_model->add($data_img);
                        }

                        $array = array('status' => '1', 'msg' => 'Record Updated Successfully');
                    }
                    json_output(200, $array);
                }
            }
        }
    }

    public function edit_handle_upload($value, $field_name)
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES[$field_name]) && !empty($_FILES[$field_name]['name'])) {

            $file_type         = $_FILES[$field_name]['type'];
            $file_size         = $_FILES[$field_name]["size"];
            $file_name         = $_FILES[$field_name]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES[$field_name]['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('edit_handle_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('edit_handle_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('edit_handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('edit_handle_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }
    public function getMarks($question)
    {

        if ($question->select_option != null) {

            if ($question->question_type == "singlechoice" || $question->question_type == "true_false") {

                if ($question->correct == $question->select_option) {
                    return json_encode(array('get_marks' => $question->marks, 'scr_marks' => $question->marks));
                }

            } elseif ($question->question_type == "descriptive") {

                return json_encode(array('get_marks' => $question->marks, 'scr_marks' => $question->score_marks));

            } elseif ($question->question_type == "multichoice") {
                $cr_ans  = json_decode($question->correct);
                $sel_ans = json_decode($question->select_option);
                if ($this->array_equal($cr_ans, $sel_ans)) {
                    return json_encode(array('get_marks' => $question->marks, 'scr_marks' => $question->marks));
                }

            }
        }

        return json_encode(array('get_marks' => $question->marks, 'scr_marks' => 0));
    }
    
    public function array_equal($a, $b)
    {
        return (
            is_array($a) && is_array($b) && count($a) == count($b) && array_diff($a, $b) === array_diff($b, $a)
        );
    }

    public function uploadDocument()
    {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();
                
                if ($response['status'] == 200) {
                    
                    $data = $this->input->POST();

                    $this->form_validation->set_data($data);
                    $this->form_validation->set_error_delimiters('', '');
                    $this->form_validation->set_rules('student_id', 'Student ID', 'required|trim');
                    $this->form_validation->set_rules('school_id', 'School ID', 'required|trim');
                    $this->form_validation->set_rules('title', 'Title', 'required|trim');
                    $this->form_validation->set_rules('file', 'File', 'callback_handle_upload_file_compulsory');
                    
                    if ($this->form_validation->run() == false) {

                        $form_error = array(

                            'student_id' => form_error('student_id'),
                            'school_id'  => form_error('school_id'),
                            'title'      => form_error('title'),
                            'file'       => form_error('file'),
                        );
                        
                        $array = array('status' => '0', 'error' => $form_error);
                    
                    } else {
                        
                        //==================
                        $student_id  = $this->input->post('student_id');
                        $title       = $this->input->post('title');
                        $upload_path = $this->config->item('upload_path') . "/student_documents/" . $student_id . "/";

                        $school_id   = $this->input->post('school_id');

                        if($school_id != 1000){

                            $this->switchDatabase($school_id);
                        }
                        
                        if (!is_dir($upload_path) && !mkdir($upload_path)) {
                            
                            die("Error creating folder $upload_path");
                        }

                        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                            
                            $fileInfo  = pathinfo($_FILES["file"]["name"]);
                            $file_name = $_FILES['file']['name'];
                            $exp       = explode(' ', $file_name);
                            $imp       = implode('_', $exp);
                            $img_name  = $upload_path . basename($imp);
                            
                            move_uploaded_file($_FILES["file"]["tmp_name"], $img_name);
                            
                            $data_img = array('student_id' => $student_id, 'title' => $title, 'doc' => $imp);
                            
                            $this->student_model->adddoc($data_img);
                        }

                        $array = array('status' => '1', 'msg' => 'Success');
                    }
                    
                    json_output(200, $array);
                }
            }
        }
    }

    protected function aes128Encrypt($plaintext,$key){
        
        $cipher = 'aes-128-ecb';
        
        in_array($cipher, openssl_get_cipher_methods(true));
        
        $ivlen = openssl_cipher_iv_length($cipher);
        //echo ""ivlen ["". $ivlen . ""]"";
        $iv = openssl_random_pseudo_bytes(1);
        // echo ""iv ["". $iv . ""]"";
        $ciphertext = openssl_encrypt($plaintext, $cipher, $key, $options=0, "");
        
        return $ciphertext;
    }

    protected function generatePaymentNumber($student_id,$student_session_id,$student_fees_master_id,$fee_groups_feetype_id,$school_id) {
        
        $reference = time() . '_' . $student_id .'_'. $student_session_id .'_'. $student_fees_master_id .'_'. $fee_groups_feetype_id .'_'. $school_id;
        
        return $reference;
    }

    public function create_payment() {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();

                if ($response['status'] == 200) {

                    $input_data = file_get_contents('php://input');

                    $params = json_decode($input_data, true);

                    $school_id = $params['schoolId'];

                    $_POST = $params;

                    $data = $this->input->POST();

                    $this->form_validation->set_data($data);
                    $this->form_validation->set_error_delimiters('', '');
                    $this->form_validation->set_rules('merchant_id', 'Merchant ID', 'required|trim');
                    $this->form_validation->set_rules('encryption_key', 'Encryption Key', 'required|trim');
                    $this->form_validation->set_rules('sub_merchant_id', 'Sub Merchant ID', 'required|trim');
                    $this->form_validation->set_rules('student_id', 'Student ID', 'required|trim');
                    $this->form_validation->set_rules('amount', 'Amount', 'required|trim');
                    $this->form_validation->set_rules('return_url', 'Return url', 'required|trim');
                    $this->form_validation->set_rules('student_name', 'Student Name', 'required|trim');
                    $this->form_validation->set_rules('student_roll', 'Student RollNo', 'required|trim');
                    $this->form_validation->set_rules('class_name', 'Class Name', 'required|trim');
                    $this->form_validation->set_rules('student_fees_master_id', 'Student Fees Master ID', 'required|trim');
                    $this->form_validation->set_rules('fee_groups_feetype_id', 'Fee Groups Feetype ID', 'required|trim');
                    
                    if ($this->form_validation->run() == false) {

                        $fields = array(
                            'merchant_id'            => form_error('merchant_id'),
                            'encryption_key'         => form_error('encryption_key'),
                            'sub_merchant_id'        => form_error('sub_merchant_id'),
                            'student_id'             => form_error('student_id'),
                            'amount'                 => form_error('amount'),
                            'student_name'           => form_error('student_name'),
                            'student_roll'           => form_error('student_roll'),
                            'class_name'             => form_error('class_name'),
                            'student_fees_master_id' => form_error('student_fees_master_id'),
                            'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id')
                        );
                        
                        $array = array('status' => 200,'error' => $fields);

                    }else{

                        $student_id                = $this->input->post('student_id');
                        $student_session_id        = $this->student_model->getStudentSessionID($student_id);
                        $student_fees_master_id    = $this->input->post('student_fees_master_id');
                        $fee_groups_feetype_id     = $this->input->post('fee_groups_feetype_id');

                        $data['merchant_id']       = $this->input->post('merchant_id');
                        $data['key']               = $this->input->post('encryption_key');
                        $data['ref_no']            = $this->generatePaymentNumber($student_id,$student_session_id,$student_fees_master_id,$fee_groups_feetype_id,$school_id);
                        $data['sub_mer_id']        = $this->input->post('sub_merchant_id');
                        $data['amount']            = $this->input->post('amount');
                        $data['return_url']        = "https://school.eduacademy.in/students/eazypay/callback";
                        $data['paymode']           = "9";
                        $data['opt_fields']        = "";
                        $data['name']              = $this->input->post('student_name');
                        $data['id_no']             = $this->input->post('student_roll');
                        $data['course']            = $this->input->post('class_name');
                        $data['upi_vpa']           = "0";

                        $data['mandatory_fields']  = $data['ref_no'] ."|". $data['sub_mer_id'] ."|". $data['amount'] ."|". $data['name'] ."|". $data['id_no'] ."|". $data['course'] ."|". $data['upi_vpa'];

                        $plain_redirect_url = 'https://eazypay.icicibank.com/EazyPG?merchantid='.$data['merchant_id'].'&mandatory fields='.$data['mandatory_fields'].'&optional fields='.$data['opt_fields'].'&returnurl='.$data['return_url'].'&Reference No='.$data['ref_no'].'&submerchantid='.$data['sub_mer_id'].'&transaction amount='.$data['amount'].'&paymode='.$data['paymode'];


                        $e_sub_merchant_id  = $this->aes128Encrypt($data['sub_mer_id'], $data['key']);
                        $e_reference_no     = $this->aes128Encrypt($data['ref_no'], $data['key']);
                        $e_amount           = $this->aes128Encrypt($data['amount'], $data['key']);
                        $e_return_url       = $this->aes128Encrypt($data['return_url'], $data['key']);
                        $e_paymode          = $this->aes128Encrypt($data['paymode'], $data['key']);
                        $e_name             = $this->aes128Encrypt($data['name'], $data['key']);
                        $e_id_no            = $this->aes128Encrypt($data['id_no'], $data['key']);
                        $e_course           = $this->aes128Encrypt($data['course'], $data['key']);
                        $e_upi_vpa          = $this->aes128Encrypt($data['upi_vpa'], $data['key']);
                        $e_mandatory_fields = $this->aes128Encrypt($data['mandatory_fields'], $data['key']);


                        $redirect_url = 'https://eazypay.icicibank.com/EazyPG?merchantid='.$data['merchant_id'].'&mandatory fields='.$e_mandatory_fields.'&optional fields='.$data['opt_fields'].'&returnurl='.$e_return_url.'&Reference No='.$e_reference_no.'&submerchantid='.$e_sub_merchant_id.'&transaction amount='.$e_amount.'&paymode='.$e_paymode.'&name='.$e_name.'&course='.$e_course.'&id no='.$e_id_no.'&upivpa='.$e_upi_vpa;

                        //$redirect_url = 'https://eazypay.icicibank.com/EazyPG?merchantid='.$data['merchant_id'].'&mandatory fields='.$e_mandatory_fields.'&optional fields=&returnurl='.$e_return_url.'&Reference No='.$e_reference_no.'&submerchantid='.$e_sub_merchant_id.'&transaction amount='.$e_amount.'&paymode='.$e_paymode;

                        $array = array(
                            'status'       => 200,
                            'payment_type' => 'eazypay',
                            'data'         => $redirect_url,
                            'plain_url'    => $plain_redirect_url
                        );

                    }

                    json_output(200, $array);

                }
            }

        }
                
    }
    
    protected function replaceNullWithBlank(&$array, $keysToReplace = []) {
        
        foreach ($array as &$item) {
            
            foreach ($item as $key => &$value) {
                
                if (in_array($key, $keysToReplace) && $value === null) {
                    
                    $value = ''; // Replace null with an empty string
                }
            }
        }
    }


    public function get_active_payment_method()
    {
        $input_data = file_get_contents('php://input');
        $params = json_decode($input_data, true);


        $data = $this->paymentsetting_model->getActiveMethod();

        // API Response
        $response = [
            'status' => true,
            'message' => 'payment details.',
            'data' => $data
        ];

        // Send JSON response
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }


    public function process_payment() {

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $response = $this->auth_model->auth();

                if ($response['status'] == 200) {

                    $input_data = file_get_contents('php://input');

                    $params = json_decode($input_data, true);

                    $school_id = $params['schoolId'];

                    $_POST = $params;

                    $data = $this->input->POST();

                    $this->form_validation->set_data($data);
                    $this->form_validation->set_error_delimiters('', '');
                    $this->form_validation->set_rules('merchant_id', 'Merchant ID', 'required|trim');
                    $this->form_validation->set_rules('merchant_key','Merchant Key', 'required|trim');
                    $this->form_validation->set_rules('terminal_id', 'Terminal ID', 'required|trim');
                    $this->form_validation->set_rules('password', 'Terminal Password', 'required|trim');
                    //$this->form_validation->set_rules('order_id', 'Order ID', 'required|trim');
                    $this->form_validation->set_rules('student_id', 'Student ID', 'required|trim');
                    $this->form_validation->set_rules('amount', 'Amount', 'required|trim');                    
                    $this->form_validation->set_rules('student_fees_master_id', 'Student Fees Master ID', 'required|trim');
                    $this->form_validation->set_rules('fee_groups_feetype_id', 'Fee Groups Feetype ID', 'required|trim');
                    
                    if ($this->form_validation->run() == false) {

                        $fields = array(
                            'merchant_id'            => form_error('merchant_id'),
                            'encryption_key'         => form_error('encryption_key'),
                            'terminal_id'            => form_error('terminal_id'),
                            'password'               => form_error('password'),
                            'student_id'             => form_error('student_id'),
                            'amount'                 => form_error('amount'),
                            'student_fees_master_id' => form_error('student_fees_master_id'),
                            'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id')
                        );
                        
                        $array = array('status' => 200,'error' => $fields);

                    }else{

                        $student_id              = $this->input->post('student_id');
                        $student_fees_master_id  = $this->input->post('student_fees_master_id');
                        $fee_groups_feetype_id   = $this->input->post('fee_groups_feetype_id');
                        $student_session_id      = $this->student_model->getStudentSessionID($student_id);

                        //adding  Fetch admission number 20-01
                        $student = $this->student_model->get($student_id);
                        $admission_no = !empty($student->admission_no) ? $student->admission_no : '';
                        //end
                        // --- VegaaH Credentials ---
                        $merchantID  = $this->input->post('student_id'); //"MER000001544";
                        $terminalId  = $this->input->post('terminal_id'); //"TER8749447";
                        $password    = $this->input->post('password'); //"TER25102771064295199921";
                        $merchantKey = $this->input->post('merchant_key'); //"6bd279c42ebebb07f899b77fdab52b5c7a9f170c26ad24fd721e20fa65dcfd92";
                        $requestUrl  = "https://checkout.vegaah.com/vegaahpayments/v2/payments/pay-request";
                        $returnUrl   = base_url('students/vegapay/callback');

                        // --- Transaction Details ---

                        $prefix = "ORDER" . '_' . $params['schoolId'];

                        $unique = strtoupper(uniqid());
                        
                        $orderId = $prefix . '_' . date('YmdHis') . '_' . $student_id . '_' . $student_session_id . '_' . $student_fees_master_id . '_' . $fee_groups_feetype_id . '_' . substr($unique, -5);

                        // $orderId  = $params['order']['orderId'] ?? ("ORDER" . time());
                        $amount   = $params['amount'] ?? "0.00";
                        $currency = "INR";
                        $customerEmail = $params['customer']['customerEmail'] ?? "";

                        // --- Message Format (as per VegaaH docs) ---
                        // orderId|terminalId|password|merchantID|amount|currency
                        $message = $orderId . "|" . $terminalId . "|" . $password . "|" . $merchantKey . "|" . $amount . "|" . $currency;

                        // --- Generate HMAC-SHA256 signature using Secret Key ---
                        $signature = hash('sha256', $message);

                        // --- Prepare Payload ---
                        $payload = [
                            "terminalId"  => $terminalId,
                            "password"    => $password,
                            "signature"   => $signature,
                            "paymentType" => "1",
                            "amount"      => $amount,
                            "currency"    => $currency,
                            "order" => [
                                "orderId" => $orderId,
                                "description" => "School Fee payment"
                            ],
                            "customer" => [
                                "customerEmail" => $customerEmail,
                                "billingAddressStreet" => "R.B. Street",
                                "billingAddressCity" => "MUMBAI",
                                "billingAddressState" => "MAHARASHTRA",
                                "billingAddressPostalCode" => "400075",
                                "billingAddressCountry" => "IN"
                            ],
                            "additionalDetails" => [
                                "userData" => json_encode([
                                                "entryone" => $merchantKey,
                                                 "admission_no" => $admission_no, //adding 20-01
                                                "entrytwo"   => "def",
                                                "entrythree" => "xyz",
                                                "receiptUrl" => ""
                                            ])
                            ]
                        ];

                        // --- Send API Request ---
                        $ch = curl_init($requestUrl);
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        $response = curl_exec($ch);
                        curl_close($ch);

                        $result = json_decode($response, true);

                        $resp = array(
                            'status'       => 200,
                            'payment_type' => 'vegapay',
                            'data'         => $result,
                            'other'        => ''
                        );
                  

                        json_output(200, $resp);

                    }

                }
            }
        }

    }
    
        public function send_notification()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, [
            'status' => 400,
            'message' => 'Bad request.'
        ]);
        return;
    }

    // 🔹 Read JSON input
    $params = json_decode(file_get_contents("php://input"), true);

    $user_id = $params['user_id'] ?? '';
    // $receiver_id = $params['receiver_id'] ?? '';
    $role        = $params['role'] ?? '';
    $title       = $params['title'] ?? 'Notification';
    $message     = $params['message'] ?? '';
    $school_id   = $params['schoolId'] ?? 1000;

    // 🔹 Switch DB
    if ($school_id != 1000) {
        $this->switchDatabase($school_id);
    }

    // 🔹 Auth check
    $check_auth_client = $this->auth_model->check_auth_client();
    if (!$check_auth_client) {
        json_output(401, ['status' => 401, 'message' => 'Unauthorized']);
        return;
    }

    $response = $this->auth_model->auth();
    if ($response['status'] != 200) {
        json_output(401, ['status' => 401, 'message' => 'Unauthorized']);
        return;
    }

    // 🔹 Validation
    if (empty($user_id)) {
        json_output(400, ['status' => 400, 'message' => 'User ID is required']);
        return;
    }
    // if (empty($receiver_id)) {
    //     json_output(400, ['status' => 400, 'message' => 'Receiver ID is required']);
    //     return;
    // }

    if (!in_array($role, ['student', 'parent', 'driver'])) {
        json_output(400, ['status' => 400, 'message' => 'Invalid role']);
        return;
    }

    // 🔹 Get token based on role
    $deviceToken = '';

    if ($role == 'student') {

        $user = $this->db->select('app_key')
            ->from('students')
            ->where('id', $user_id)
            ->get()->row();

        $deviceToken = $user->app_key ?? '';

    } elseif ($role == 'parent') {

        $user = $this->db->select('parent_app_key')
            ->from('students')
            ->where('id', $user_id)
            ->get()->row();

        // $tokens = [];
        // foreach ($user as $u) {
        //     if (!empty($u->parent_app_key)) {
        //         $tokens[] = $u->parent_app_key;
        //     }
        // }

        $deviceToken = $user->parent_app_key ?? '';

    } elseif ($role == 'driver') {

        $user = $this->db->select('fcm_token')
            ->from('staff') // 🔹 confirm table name
            ->where('id', $user_id)
            ->get()->row();

        $deviceToken = $user->fcm_token ?? '';
    }

    if (empty($deviceToken)) {
        json_output(400, [
            'status' => 400,
            'message' => 'Device token not available'
        ]);
        return;
    }

    // 🔹 Send notification
    $result = send_fcm_notification($deviceToken, $title, $message);

    if ($result['status']) {
        json_output(200, [
            'status' => 200,
            'message' => 'Notification sent successfully',
            'data' => $result['response']
        ]);
    } else {
        json_output(500, [
            'status' => 500,
            'message' => 'Failed to send notification',
            'error' => $result
        ]);
    }
}


}

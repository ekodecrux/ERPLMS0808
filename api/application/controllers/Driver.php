<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Driver extends MY_Controller{

    public function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Calcutta');

        $this->load->model('auth_model');
        $this->load->model('staff_model');
        $this->load->model('vehicle_model');
        $this->load->model('setting_model');
        
        $this->load->helper('custom');
        $this->load->database();
        $this->current_session = $this->setting_model->getCurrentSession();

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
//adding data new feilds 20-04
    // public function all()
    // {
    //     $method = $this->input->server('REQUEST_METHOD');

    //     if ($method != 'POST') {
            
    //         json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
    //     } else {

    //         $params = json_decode(file_get_contents('php://input'), true);

    //         $username   = $params['username'];
    //         $password   = $params['password'];
    //         $driver_id  = $params['driver_id'];
    //         $school_id  = $params['schoolId'];

    //         $check_auth_client = $this->auth_model->check_auth_client();
            
    //         if ($check_auth_client == true) {

    //             if($school_id != 1000){

    //                 $this->switchDatabase($school_id);
    //             }
                    
    //             $response = $this->auth_model->getDriverWithStudents($driver_id);

    //             $jsonData = array();

    //             // foreach ($response as $key => $data) {

    //             //     $attendance = $this->auth_model->getTodayStudentAttendance($data['student_session_id']);
                       
    //             //     $jsonData[$key]['name']               = ($data['firstname']) ?? "";
    //             //     $jsonData[$key]['student_id']         = ($data['student_id']) ?? "";
    //             //     $jsonData[$key]['student_mobile']     = ($data['mobileno']) ?? "";
    //             //     $jsonData[$key]['student_session_id'] = ($data['student_session_id']) ?? "";
    //             //     $jsonData[$key]['attendance']         = ($attendance) ?? "";
    //             //     $jsonData[$key]['profile_pic']        = ($data['image']) ?? "";
    //             //     $jsonData[$key]['latitude']           = ($data['latitude']) ?? "";
    //             //     $jsonData[$key]['longitude']          = ($data['longitude']) ?? "";
    //             //     $jsonData[$key]['current_address']    = ($data['current_address']) ?? "";
    //             //     $jsonData[$key]['student_mobile']     = ($data['mobileno']) ?? "";
    //             //     $jsonData[$key]['student_fcm_token']  = ($data['app_key']) ?? '';
    //             //     $jsonData[$key]['parent_fcm_token']   = ($data['parent_app_key']) ?? '';
    //             // }

    //             foreach ($response as $key => $data) {

    //                 $attendance = $this->auth_model->getTodayStudentAttendance($data['student_session_id']);

    //                 $jsonData[$key]['name']               = $data['firstname'] ?? "";
    //                 $jsonData[$key]['student_id']         = $data['student_id'] ?? "";
    //                 $jsonData[$key]['student_session_id'] = $data['student_session_id'] ?? "";
    //                 $jsonData[$key]['student_mobile']     = $data['mobileno'] ?? "";
    //                 $jsonData[$key]['attendance']         = $attendance ?? "";
    //                 $jsonData[$key]['profile_pic']        = $data['image'] ?? "";
    //                 $jsonData[$key]['latitude']           = $data['latitude'] ?? "";
    //                 $jsonData[$key]['longitude']          = $data['longitude'] ?? "";
    //                 $jsonData[$key]['current_address']    = $data['current_address'] ?? "";
    //                 $jsonData[$key]['student_fcm_token']  = $data['app_key'] ?? '';
    //                 $jsonData[$key]['parent_fcm_token']   = $data['parent_app_key'] ?? '';
    //                 $jsonData[$key]['father_name']   = $data['father_name'] ?? '';
    //                 $jsonData[$key]['father_phone']   = $data['father_phone'] ?? '';
    //                 $jsonData[$key]['mother_name']   = $data['mother_name'] ?? '';
    //                 $jsonData[$key]['mother_phone']   = $data['mother_phone'] ?? '';

    //                 // ✅ DIRECT FROM QUERY (FAST 🚀)
    //                 $jsonData[$key]['driver_id']   = $data['driver_id'] ?? "";
    //                 $jsonData[$key]['vehicle_no']  = $data['vehicle_no'] ?? "";
    //                 $jsonData[$key]['route_id']    = $data['route_id'] ?? "";
    //                 $jsonData[$key]['route_title'] = $data['route_title'] ?? "";
    //                 $jsonData[$key]['fare']        = $data['fare'] ?? "";
    //             }

    //             $query = $this->db->query("SELECT id,name,email,channel,address,latitude,longitude FROM sch_settings "); 
                    
    //             $school['school'] = $query->row_array();

    //             //$returnJson = json_encode(array('status' => 200,'message' => 'success','driver_id' => $driver_id,'data' => $jsonData));
                    
    //             json_output(200, array('status' => 200, 'message' => 'success.','school_id' => $school_id,'school' => $school['school'],'driver_id' => $driver_id,'data' => $jsonData));
    //         }

    //     }
    // }
public function all()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, array(
            'status'  => 400,
            'message' => 'Bad request.'
        ));
        return;
    }

    $params = json_decode(file_get_contents('php://input'), true);

    $username        = $params['username'] ?? '';
    $password        = $params['password'] ?? '';
    $driver_id       = $params['driver_id'] ?? '';
    $pickup_point_id = $params['pickup_point_id'] ?? null;
    $school_id       = $params['schoolId'] ?? '';

    $check_auth_client = $this->auth_model->check_auth_client();

    if ($check_auth_client == true) {

        if ($school_id != 1000) {
            $this->switchDatabase($school_id);
        }

        $response = $this->auth_model->getDriverWithStudents($driver_id, $pickup_point_id);

        $jsonData = array();

        foreach ($response as $key => $data) {

            $attendance = $this->auth_model->getTodayStudentAttendance($data['student_session_id']);

            // ✅ Absent Status
            // $pickup_absent_status = 0;
            // $leave_absent_status  = 0;

            // if (!empty($data['leave_id'])) {
            //     $pickup_absent_status = 1;
            //     $leave_absent_status  = 1;
            // }

            $jsonData[$key]['name']               = $data['firstname'] ?? "";
            $jsonData[$key]['student_id']         = $data['student_id'] ?? "";
            $jsonData[$key]['student_session_id'] = $data['student_session_id'] ?? "";
            $jsonData[$key]['student_mobile']     = $data['mobileno'] ?? "";
            $jsonData[$key]['attendance']         = $attendance ?? "";
            $jsonData[$key]['profile_pic']        = $data['image'] ?? "";
            // $jsonData[$key]['latitude']           = $data['latitude'] ?? "";
            // $jsonData[$key]['longitude']          = $data['longitude'] ?? "";
            $jsonData[$key]['current_address']    = $data['current_address'] ?? "";

            $jsonData[$key]['student_fcm_token'] = $data['app_key'] ?? "";
            $jsonData[$key]['parent_fcm_token']  = $data['parent_app_key'] ?? "";

            $jsonData[$key]['father_name']  = $data['father_name'] ?? "";
            $jsonData[$key]['father_phone'] = $data['father_phone'] ?? "";
            $jsonData[$key]['mother_name']  = $data['mother_name'] ?? "";
            $jsonData[$key]['mother_phone'] = $data['mother_phone'] ?? "";

            $jsonData[$key]['driver_id']   = $data['driver_id'] ?? "";
            $jsonData[$key]['vehicle_no']  = $data['vehicle_no'] ?? "";
            $jsonData[$key]['route_id']    = $data['route_id'] ?? "";
            $jsonData[$key]['route_title'] = $data['route_title'] ?? "";
            $jsonData[$key]['fare']        = $data['fare'] ?? "";

            // Pickup Point Fields
            $jsonData[$key]['pickup_point_id']  = $data['pickup_point_id'] ?? "";
            $jsonData[$key]['pickup_point']     = $data['pickup_point'] ?? "";
            $jsonData[$key]['pickup_latitude']  = $data['pickup_latitude'] ?? "";
            $jsonData[$key]['pickup_longitude'] = $data['pickup_longitude'] ?? "";
            
            $jsonData[$key]['arrival_time'] = $data['arrival_time'] ?? "";

            // ✅ New Status Fields
            $jsonData[$key]['absent_status'] = $data['today_status'];
            // $jsonData[$key]['leave_absent_status']  = $leave_absent_status;
        }

        $query = $this->db->query("
            SELECT id,name,email,channel,address,latitude,longitude
            FROM sch_settings
        ");

        $school['school'] = $query->row_array();

        json_output(200, array(
            'status'          => 200,
            'message'         => 'success.',
            'school_id'       => $school_id,
            'school'          => $school['school'],
            'driver_id'       => $driver_id,
            'pickup_point_id' => $pickup_point_id,
            'data'            => $jsonData
        ));
    }
}
//end
    public function start(){

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {

            $check_auth_client = $this->auth_model->check_auth_client();

            if ($check_auth_client == true) {

                $params = json_decode(file_get_contents('php://input'), true);

                $driver_id  = $params['driver_id'];
                $student_id = $params['student_id'];
                $strip_status = 2; //trip started

                $check_trip_status = $this->auth_model->checkDriverPickupDrop($driver_id,$student_id,$strip_status);

                if(!empty( $check_trip_status )){

                    $jsonData['trip_text']   = 'trip already started success.';
                    $jsonData['trip_detail'] = $check_trip_status;

                }else{

                    $insertData = array(
                                    'driver_id' => $driver_id,
                                    'child_id'  => $student_id,
                                    'case_id'   => 2
                                );

                    $tripdata = $this->auth_model->driverCheckInCheckOut( $insertData );

                    $jsonData['trip_text']   = 'trip started success.';
                    $jsonData['trip_detail'] = $tripdata;
                }

                json_output(200, array('status' => 200, 'message' => 'success.','data' => $jsonData));
            }

        }
    }

    public function stop(){

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {

            $check_auth_client = $this->auth_model->check_auth_client();

            if ($check_auth_client == true) {

                $params = json_decode(file_get_contents('php://input'), true);

                $data['driver_id']  = $params['driver_id'];
                $data['student_id'] = $params['student_id'];
                $data['strip_status'] = 1; // trip end

                $check_exits_trip = $this->auth_model->checkDriverPickupDrop($data['driver_id'],$data['student_id'],$data['strip_status']);

                if(!empty( $check_exits_trip )){

                    $check_exits_ended_trip = $this->auth_model->checkExitsTrip($data['driver_id'],$data['student_id']);

                    if(count($check_exits_ended_trip)==1){

                        $insertData = array(
                                    'driver_id' => $data['driver_id'],
                                    'child_id'  => $data['student_id'],
                                    'case_id'   => 1
                                );

                        $tripdata = $this->auth_model->driverCheckInCheckOut( $insertData );

                        $jsonData['trip_text']   = 'trip ended success.';
                        $jsonData['trip_detail'] = $tripdata;
                    
                    }else{

                        $jsonData['trip_text']   = 'trip already ended.';
                        $jsonData['trip_detail'] = $check_exits_trip;
                    }

                }else{

                    $jsonData['trip_text']   = 'trip not found.';
                    $jsonData['trip_detail'] = $check_exits_trip;
                }

                json_output(200, array('status' => 200, 'message' => 'success.','data' => $jsonData));
            
            }

        }
    }

    public function pickup(){

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $params = json_decode(file_get_contents('php://input'), true);

                $student_id = $params['student_id'];
                $driver_id = $params['driver_id'];

                $check_status = $this->auth_model->checkDriverPickupDrop($driver_id,$student_id);

                if(empty($check_status)){

                    $insertData = array(
                                    'driver_id' => $driver_id,
                                    'child_id'  => $student_id,
                                    'case_id'   => 2
                                );

                    $this->auth_model->driverCheckInCheckOut( $insertData );

                    $jsonData['status']             = 200;
                    $jsonData['message']            = 'success';
                    $jsonData['student_id']         = $student_id;
                    $jsonData['pickup_drop_status'] = 1;

                }else{

                    $jsonData['status']             = 200;
                    $jsonData['message']            = 'success';
                    $jsonData['student_id']         = $student_id;
                    $jsonData['pickup_drop_status'] = 3;
                }

                $returnJson = json_encode($jsonData);
                
                // Return the JSON response
                echo $returnJson;exit();
            }
        }
    }

    public function drop(){
        
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $params = json_decode(file_get_contents('php://input'), true);

                $student_id = $params['student_id'];

                $jsonData['status']     = 200;
                $jsonData['message']    = 'success';
                $jsonData['student_id'] = $student_id;

                $returnJson = json_encode($jsonData);
                
                // Return the JSON response
                echo $returnJson;exit();
            }
        }
    }

    public function getDriverProfile(){

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {

            $params = json_decode(file_get_contents('php://input'), true);

            $driver_id  = $params['driver_id'];
            $school_id  = $params['schoolId'];

            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }

                $staff_detail = $this->staff_model->get($driver_id);

                if(!empty($staff_detail)){

                    $jsonData['driver_id']          = $staff_detail['id'];
                    $jsonData['name']               = $staff_detail['name'];
                    $jsonData['surname']            = $staff_detail['surname'];
                    $jsonData['father_name']        = $staff_detail['father_name'];
                    $jsonData['mother_name']        = $staff_detail['mother_name'];
                    $jsonData['contact_no']         = $staff_detail['contact_no'];
                    $jsonData['emergency_contact_no'] = $staff_detail['emergency_contact_no'];
                    $jsonData['email']              = $staff_detail['email'];
                    $jsonData['image']              = $staff_detail['image'];
                    $jsonData['role_id']            = $staff_detail['role_id'];
                    $jsonData['is_active']          = $staff_detail['is_active'];

                    json_output(200, array('status' => 200, 'message' => 'success.','school_id' => $school_id,'data' => $jsonData)); 
                
                }else{

                    json_output(200, array('status' => 200, 'message' => 'success.','school_id' => $school_id,'data' => ''));
                }
            }
        }
    }

    public function getDriverRoute(){

        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {

            $params = json_decode(file_get_contents('php://input'), true);

            $driver_id  = $params['driver_id'];
            $school_id  = $params['schoolId'];

            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                if($school_id != 1000){

                    $this->switchDatabase($school_id);
                }

                $driver_route = $this->vehicle_model->getDriverRoute($driver_id);
                
                if (!empty($driver_route)) {
                    
                    json_output(200, array('status' => 200, 'message' => 'success.','school_id' => $school_id,'data' => $driver_route));

                }else{

                    json_output(200, array('status' => 200, 'message' => 'success.','school_id' => $school_id,'data' => ''));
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

    public function getDriverRoutes()
{
    $method = $this->input->server('REQUEST_METHOD');

    if ($method != 'POST') {
        json_output(400, array('status' => 400, 'message' => 'Bad request.'));
    } else {

        $params = json_decode(file_get_contents('php://input'), true);

        $staff_id = $params['staff_id'] ?? '';
        $school_id = $params['schoolId'] ?? 1000;

        $check_auth_client = $this->auth_model->check_auth_client();

        if ($check_auth_client == true) {

            if (empty($staff_id)) {
                json_output(400, array('status' => 400, 'message' => 'staff_id required'));
            }

            if ($school_id != 1000) {
                $this->switchDatabase($school_id);
            }

            // ✅ CALL MODEL
            $result = $this->auth_model->getDriverRoutesModel($staff_id);

            if (!empty($result)) {

                json_output(200, array(
                    'status' => 200,
                    'message' => 'Routes fetched successfully',
                    'data' => $result
                ));

            } else {

                json_output(200, array( // ✅ better than 404
                    'status' => 200,
                    'message' => 'No routes found',
                    'data' => []
                ));
            }
        }
    }
}

public function updateChildAbsent()
{
    // ✅ Allow only POST
    if ($this->input->server('REQUEST_METHOD') !== 'POST') {
        return json_output(405, [
            'status'  => 405,
            'message' => 'Method Not Allowed'
        ]);
    }

    // ✅ Auth check
    if (!$this->auth_model->check_auth_client()) {
        return json_output(401, [
            'status'  => 401,
            'message' => 'Unauthorized client'
        ]);
    }

    $response = $this->auth_model->auth();
    if ($response['status'] !== 200) {
        return json_output($response['status'], $response);
    }

    // ✅ Get JSON input
    $params = json_decode(file_get_contents('php://input'), true);

    if (empty($params)) {
        return json_output(400, [
            'status'  => 400,
            'message' => 'Invalid JSON input'
        ]);
    }

    // ✅ Extract params
    $student_id = $params['student_id'] ?? null;
    $driver_id  = $params['driver_id'] ?? null;
    $status     = $params['status'] ?? null;
    $school_id  = $params['schoolId'] ?? 1000;
    $absent_date = date('Y-m-d');

    // ✅ Validate required fields
    if (empty($student_id) || empty($driver_id) || $status === null) {
        return json_output(422, [
            'status'  => 422,
            'message' => 'student_id, driver_id and status are required'
        ]);
    }

    // ✅ Valid status mapping
    $student_location = ['Home', 'Enroute to School', 'Reached School', 'Enroute to Home'];
    $absent_status    = ['Pick Up', 'Reached', 'Check Out', 'Drop'];

    if (!isset($student_location[$status]) || !isset($absent_status[$status])) {
        return json_output(422, [
            'status'  => 422,
            'message' => 'Invalid status value'
        ]);
    }

    // ✅ Switch DB if needed
    if ($school_id != 1000) {
        $this->switchDatabase($school_id);
    }

    // ✅ Get student session
    $session = $this->db
        ->where('student_id', $student_id)
        ->where('session_id', $this->current_session)
        ->get('student_session')
        ->row();

    if (!$session) {
        return json_output(404, [
            'status'  => 404,
            'message' => 'Student session not found'
        ]);
    }

    // ✅ Insert data
    $data = [
        'student_session_id' => $session->id,
        'driver_id'          => $driver_id,
        'vehroute_id'        => $session->vehroute_id,
        'pickup_point_id'    => $session->pickup_point_id,
        'student_location'   => $student_location[$status],
        'absent_status'      => $absent_status[$status],
        'session_id'         => $this->current_session,
        'absent_date'        => $absent_date,
        'created_at'         => date('Y-m-d H:i:s')
    ];

    $insert = $this->db->insert('driver_absents', $data);

    if (!$insert) {
        return json_output(500, [
            'status'  => 500,
            'message' => 'Failed to mark absent',
            'error'   => $this->db->error()
        ]);
    }

    // ✅ Success
    return json_output(201, [
        'status'  => 201,
        'message' => 'Absent marked successfully',
        'data'    => $data
    ]);
}

}

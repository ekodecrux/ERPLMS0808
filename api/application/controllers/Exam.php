<?php defined('BASEPATH') or exit('No direct script access allowed');

class Exam extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth_model');
        $this->load->helper('custom');
        $this->load->database();

    }

    public function all()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {

            $params = json_decode(file_get_contents('php://input'), true);

            $username   = $params['username'];
            $password   = $params['password'];
            $driver_id  = $params['driver_id'];
            $school_id  = $params['school_id'];

            //print_r( $params );exit();
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {

                if($school_id != 1000){

                    $this->db = $this->load->database('database_'.$school_id, True);
                }
                    
                $response = $this->auth_model->getDriverWithStudents($driver_id);

                $jsonData = array();

                foreach ($response as $key => $data) {

                    $attendance = $this->auth_model->getTodayStudentAttendance($data['student_session_id']);
                       
                    $jsonData[$key]['name']               = $data['firstname'];
                    $jsonData[$key]['student_id']         = $data['student_id'];
                    $jsonData[$key]['student_session_id'] = $data['student_session_id'];
                    $jsonData[$key]['attendance']         = $attendance;
                    $jsonData[$key]['profile_pic']        = $data['image'];
                    $jsonData[$key]['latitude']           = $data['latitude'];
                    $jsonData[$key]['longitude']          = $data['longitude'];
                    $jsonData[$key]['current_address']    = $data['current_address'];
                    $jsonData[$key]['student_mobile']     = $data['mobileno'];
                    $jsonData[$key]['student_fcm_token']  = $data['app_key'] ?? '';
                    $jsonData[$key]['parent_fcm_token']   = $data['parent_app_key'] ?? '';
                }

                $query = $this->db->query("SELECT id,name,email,channel,address,latitude,longitude FROM sch_settings "); 
                    
                $school['school'] = $query->row_array();

                //$returnJson = json_encode(array('status' => 200,'message' => 'success','driver_id' => $driver_id,'data' => $jsonData));
                    
                json_output(200, array('status' => 200, 'message' => 'success.','school_id' => $school_id,'school' => $school['school'],'driver_id' => $driver_id,'data' => $jsonData));
            }

        }
    }

}

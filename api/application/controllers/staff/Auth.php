<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth_model');
        $this->load->library('Enc_lib');

    }

    public function login()
    {
        $method = $this->input->server('REQUEST_METHOD');
	
	       // tables vehv - staff - student_session - students

        if ($method != 'POST') 
        {
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        }else {

            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) 
            {

                $params   = json_decode(file_get_contents('php://input'), true);

                if (isset($params['username'], $params['password'], $params['schoolId'])) {
                    
                    $username  = $params['username'];
                    $password  = $params['password'];
                    $app_key   = $params['deviceToken'];
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->db = $this->load->database('database_'.$school_id, True);
                    }

                    $response = $this->auth_model->staff_login($username, $password, $app_key);

                    $response['school_id'] = $school_id;

                    if(!empty($response)){

                        echo json_output($response['status'], $response);

                    }else{

                        $response = [
                            'status' => 200,
                            'message' => 'record not found',
                        ];
                    }

                    

                } else {
                    
                    // Return an error response if the required fields are missing
                    $response = [
                        'status' => 'error',
                        'message' => 'Required fields are missing in the JSON data',
                    ];
                    
                    $this->output
                        ->set_status_header(400)
                        ->set_content_type('application/json')
                        ->set_output(json_encode($response));
                }
            }
        }
    }

}

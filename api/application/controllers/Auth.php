<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends MY_Controller{

    public function __construct()
    {
        parent::__construct();
        
        $this->load->model('auth_model');
        
        $this->load->library('form_validation');
        $this->load->database();

        // $input_data = file_get_contents('php://input');

        // $params = json_decode($input_data, true);

        // $school_id = $params['schoolId'];

        // if($school_id != 1000){

        //     $this->switchDatabase($school_id);
        // }
    }

    public function login()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            
            json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        
        } else {
            
            $check_auth_client = $this->auth_model->check_auth_client();
            
            if ($check_auth_client == true) {
                
                $params = json_decode(file_get_contents('php://input'), true);

                if (isset($params['username'], $params['password'], $params['schoolId'])) {
                    
                    $username  = $params['username'];
                    $password  = $params['password'];
                    $app_key   = $params['deviceToken'] ?? '';
                    $school_id = $params['schoolId'];

                    if($school_id != 1000){

                        $this->switchDatabase($school_id);
                    }
                    
                    $response = $this->auth_model->login($username, $password, $app_key, $school_id);

                    $response['school_id'] = $school_id;
                    
                    json_output($response['status'], $response);
                
                } else {
                    
                    // Return an error response if the required fields are missing
                    $response = [
                        'status' => 'error',
                        'message' => 'Required fields are missing in the JSON data'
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

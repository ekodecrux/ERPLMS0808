<?php


defined('BASEPATH') or exit('No direct script access allowed');

class Roles extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('Rbac');
        
    }

    public function check_permission()
    {
        //  if ($method != 'POST') 
        // {
        //     json_output(400, array('status' => 400, 'message' => 'Bad request.'));
        // } 
        // else 
        {
           
                $params   = json_decode(file_get_contents('php://input'), true);
                // $action = $params['activity'];
                // $action = $params['action'];
                // $staff_id  = $params['staff_id'];
                $action = 'complaint';
                $action = 'can_view';
                $staff_id  =35;
                if (!$this->rbac->hasPrivilege($activity, $action,$staff_id)) {
                        json_output(400, array('status' => 400, 'message' => 'Access Denied'));

                     }else{
                        json_output(200, array('status' => 200, 'message' => 'true'));

                     }
            }
    }

}

<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MY_Controller extends CI_Controller {
    
    private $school_id;

    public function __construct() {
        
        parent::__construct();

        //$this->school_id = $school_id;
        
        //$this->switchDatabase( $school_id );
    }
    
    // Define your common function here
    protected function switchDatabase( $school_id ) {


        $this->db = $this->load->database('database_'.$school_id, True);


    }
}

class Admin_Controller extends MY_Controller
{

    protected $aaaa = false;

    public function __construct()
    {
        parent::__construct();

        $this->load->model(array('paymentsetting_model', 'setting_model', 'studentfeemaster_model', 'student_model', 'feegrouptype_model', 'customfield_model'));
    }

}

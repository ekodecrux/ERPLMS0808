<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Adminlogin extends Public_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('admin_model');
        $this->load->library('Enc_lib');

        session_start();
    }

    public function index() {
     
        $this->load->view('admin/admin_site/login');
    }

    public function login(){
        if($this->input->post('submit')){

            $data   = array(
                'username' => $this->input->post('username') , 
                'password' => $this->input->post('password') , 
            );

            $result = $this->admin_model->checkLogin($data);

            if($result){

                $_SESSION['super_admin_username'] = $result->username;
                redirect('admin/adminlogin/addschool');

            }else{
                $error = "Invalid Details";
                $data['error'] = $error;
               
                $this->load->view('admin/admin_site/login',$data);

            }
        }else{
                $this->load->view('admin/admin_site/login');

        }
    }

    public function addschool(){

        if(isset($_SESSION['super_admin_username'])){
            $this->load->view('admin/admin_site/add_school_form');

        }else{
                redirect('admin/adminlogin/login');

        }
    }

    public function save_school(){
        if(isset($_SESSION['super_admin_username'])){
            $data  = array(
                'school_name' => $this->input->post('school_name'),
                'school_user_id' => $this->input->post('school_user_id'),
                 );

            $this->db->insert('school',$data);
            $school_id =  $this->db->insert_id();
              $this->db->select('*');
                    $this->db->order_by('created_at','desc');
                    $this->db->limit('1');
                     $session = $this->db->get('sessions');

            $laetst_session = $session->row_array();
            //print_r($laetst_session);
            $setting_data = array(
                 'email' => $this->input->post('email'),
                 'phone' => $this->input->post('phone'),
                 'name' => $this->input->post('school_name'),
                 'address' => $this->input->post('address'),
                 'expiry' => strtotime($this->input->post('expiry')),
                 'mobile_api_url' => $this->input->post('mobile_api_url'),
                 'school_id' => $school_id,
                 'lang_id' => 4,
                 'languages' => '["4","82"]',
                 'date_format' => 'd-m-Y',
                 'time_format' => '12-hour',
                 'currency' => '₹',
                 'timezone' => 'Asia/Kolkata',
                 'session_id' => $laetst_session['id'],
                 'start_month' => 4,
 
            );

            $this->db->insert('sch_settings',$setting_data);

            $staff_data  = array(
                'employee_id' => rand(1000,100000) , 
                'name' => $this->input->post('name') , 
                'email' => $this->input->post('staff_email') , 
                'password' => $this->enc_lib->passHashEnc($this->input->post('password')) , 
                'contact_no' => $this->input->post('contact_no') , 
                 'school_id' => $school_id,
                 'user_pass' => $this->input->post('password'),
                 'is_active' => 1,

            );

            $k =   $this->db->insert('staff',$staff_data);
            $st_id = $this->db->insert_id();

            echo $this->db->last_query();

            echo "School Added Successfully!";
            print_r($staff_data);
            $role  = array(
                'role_id' => 7  , 
                'staff_id' => $st_id  , 
            );
            $k =   $this->db->insert('staff_roles',$role);

            exit();
        }
        else{
                redirect('admin/adminlogin/login');
            
        }
    }
  
}

?>
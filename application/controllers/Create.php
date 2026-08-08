<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Create extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('student_model', 'customfield_model', 'setting_model'));
    }


        public function verifyParentTelNumber()
    {
        if(!isset($_POST['user_id'])){
        //    $_POST['user_id']=1955;
        }
      /*
        if(!isset($_POST['user_id'])){
            $user_id=$this->uri->segment(3);
        //   $_POST['user_id']=1955;
        }else{
                   $user_id=$_POST['user_id'];
        }
        */
      $user_id=$this->uri->segment(3);
//        $user_id=1955;

// SELECT students.father_name name,users.address_latitude,users.address_longitude,users.tel_number,users.country_code,users.zone_alert_distance,users.arrived_school,users.left_school,users.arrived_home,users.left_home FROM users join students on students.id=users.user_id WHERE `users`.`user_id` = 1955 AND `role` = 'parent' 

//                $this->db->where('students.id', $user_id);
 //               $this->db->where('role', 'parent');
         $query = $this->db->query("SELECT students.father_name name,users.address_latitude,users.address_longitude,users.tel_number,users.country_code,users.zone_alert_distance,users.arrived_school,users.left_school,users.arrived_home,users.left_home FROM users join students on students.id=users.user_id WHERE `users`.`user_id` = '".$user_id."' AND `role` = 'parent' "); 
        
     $users=$query->row_array();
     if(!empty($users)){

                $this->db->where('students.is_active', 'yes');
                $this->db->where('students.id', $user_id);
        $query = $this->db->select('vehicles.driver_name name , vehicles.channel,vehicles.last_latitude,vehicles.last_longitude, vehicles.id bus_id,  vehicles.driver_contact tel_number,vehicles.verified,vehicles.verified active')->join('student_session', 'students.id = student_session.student_id')->join('sections', 'sections.id = student_session.section_id')->join('classes', 'classes.id = student_session.class_id')->join("vehicle_routes", "students.vehroute_id = vehicle_routes.id")->join("vehicles", "vehicle_routes.vehicle_id = vehicles.id")->join("transport_route", "vehicle_routes.route_id = transport_route.id")->get("students");
     $users['driver']=$query->row_array();

                $this->db->where('students.is_active', 'yes');
                $this->db->where('students.id', $user_id);
        $query = $this->db->select('vehicles.vehicle_no license, vehicles.id bus_id,  vehicles.verified active')->join('student_session', 'students.id = student_session.student_id')->join('sections', 'sections.id = student_session.section_id')->join('classes', 'classes.id = student_session.class_id')->join("vehicle_routes", "students.vehroute_id = vehicle_routes.id")->join("vehicles", "vehicle_routes.vehicle_id = vehicles.id")->join("transport_route", "vehicle_routes.route_id = transport_route.id")->get("students");
     $users['driver']['bus']=$query->row_array();
       $query = $this->db->query("SELECT id,name,email,channel,address,latitude,longitude FROM sch_settings "); 
     $users['school']=$query->row_array();
     
       echo json_encode(array('parent'=>  $users));
     }else{
        echo json_encode(['errors' => ['verification code is not correct']]);
     }
    }
       public function verify()
    {
        $user_id=$this->input->post('user_id');
        echo $user_id.'user id';
        echo '<pre>';print_r($_REQUEST);die;
        if(!isset($_POST['user_id'])){
        //    $_POST['user_id']=1955;
        }
      
        if(!isset($_POST['user_id'])){
            $user_id=$this->uri->segment(3);
        //   $_POST['user_id']=1955;
        }else{
                   $user_id=$_POST['user_id'];
        }
        
      //$user_id=$this->uri->segment(3);
//        $user_id=1955;

// SELECT students.father_name name,users.address_latitude,users.address_longitude,users.tel_number,users.country_code,users.zone_alert_distance,users.arrived_school,users.left_school,users.arrived_home,users.left_home FROM users join students on students.id=users.user_id WHERE `users`.`user_id` = 1955 AND `role` = 'parent' 

//                $this->db->where('students.id', $user_id);
 //               $this->db->where('role', 'parent');
         $query = $this->db->query("SELECT students.father_name name,users.address_latitude,users.address_longitude,users.tel_number,users.country_code,users.zone_alert_distance,users.arrived_school,users.left_school,users.arrived_home,users.left_home FROM users join students on students.id=users.user_id WHERE `users`.`user_id` = '".$user_id."' AND `role` = 'parent' "); 
        
     $users=$query->row_array();
     if(!empty($users)){

                $this->db->where('students.is_active', 'yes');
                $this->db->where('students.id', $user_id);
        $query = $this->db->select('vehicles.driver_name name , vehicles.channel,vehicles.last_latitude,vehicles.last_longitude, vehicles.id bus_id,  vehicles.driver_contact tel_number,vehicles.verified,vehicles.verified active')->join('student_session', 'students.id = student_session.student_id')->join('sections', 'sections.id = student_session.section_id')->join('classes', 'classes.id = student_session.class_id')->join("vehicle_routes", "students.vehroute_id = vehicle_routes.id")->join("vehicles", "vehicle_routes.vehicle_id = vehicles.id")->join("transport_route", "vehicle_routes.route_id = transport_route.id")->get("students");
     $users['driver']=$query->row_array();

                $this->db->where('students.is_active', 'yes');
                $this->db->where('students.id', $user_id);
        $query = $this->db->select('vehicles.vehicle_no license, vehicles.id bus_id,  vehicles.verified active')->join('student_session', 'students.id = student_session.student_id')->join('sections', 'sections.id = student_session.section_id')->join('classes', 'classes.id = student_session.class_id')->join("vehicle_routes", "students.vehroute_id = vehicle_routes.id")->join("vehicles", "vehicle_routes.vehicle_id = vehicles.id")->join("transport_route", "vehicle_routes.route_id = transport_route.id")->get("students");
     $users['driver']['bus']=$query->row_array();
       $query = $this->db->query("SELECT id,name,email,channel,address,latitude,longitude FROM sch_settings "); 
     $users['school']=$query->row_array();
     
       echo json_encode(array('parent'=>  $users));
     }else{
        echo json_encode(['errors' => ['verification code is not correct']]);
     }
    }
        public function updatePosition()
    {
         
       //     $_POST['user_id']=1955;
      //      $_POST['address_latitude']=73;
    //        $_POST['address_longitude']=74;
        
            $query = $this->db->query("SELECT users.user_id FROM users  WHERE role ='parent' and users.user_id ='".$_POST['user_id']."' "); 
        
     $users=$query->result_array();
     if(!empty($users)){
        if(isset($_POST['address_latitude'])&&isset($_POST['address_longitude'])){
            
                        $data = array(
                     'address_latitude' => $_POST['address_latitude'],
                     'address_longitude' => $_POST['address_longitude']
             );
             
             $this->db->where('user_id', $_POST['user_id']);
             $this->db->where('role', 'parent');
             $this->db->update('users', $data);
             echo json_encode(['success' => ['parent location updated successfully']]);
        }
        
        
     }else{
        echo json_encode(['errors' => ['id' => ['parent not exists']]]);
     }
    }
          public function updateChildAbsent()
    {
         
         //   $_POST['user_id']=1955;
        //    $_POST['tomorrow_date']=date('Y-m-d');
        
             $query = $this->db->query("SELECT users.user_id FROM users  WHERE  users.user_id ='".$_POST['user_id']."' "); 
       
     $users=$query->result_array();
     if(!empty($users)){
        if(isset($_POST['tomorrow_date'])&&isset($_POST['user_id'])){
            
                        $data = array(
                     'student_session_id' => $_POST['id'],
                     'from_date' => date('Y-m-d'),
                     'to_date' => $_POST['tomorrow_date'],
                     'apply_date' =>date('Y-m-d'),
                     'status' => 1,
                     'reason' => 'added by parent app',
                     'request_type' => '0'
             );
             $this->db->insert('student_applyleave', $data);
             echo json_encode(['success' => ['Leave applied successfully']]);
        }
        
        
     }else{
        echo json_encode(['errors' => ['id' => ['child not exists']]]);
     }
    }
              public function setZoneAlertDistance()
    {
         
         //     $_POST['user_id']=1955;
        //    $_POST['zone_alert_distance']=73;
          
            $query = $this->db->query("SELECT users.user_id FROM users  WHERE role ='parent' and users.user_id ='".$_POST['user_id']."' "); 
        
     $users=$query->result_array();
     if(!empty($users)){
        if(isset($_POST['zone_alert_distance'])&&isset($_POST['user_id'])){
            
                        $data = array(
                     'zone_alert_distance' => $_POST['zone_alert_distance'],
             );
             
             $this->db->where('user_id', $_POST['user_id']);
             $this->db->where('role', 'parent');
             $this->db->update('users', $data);
             echo json_encode(['success' => ['zone alert distance updated successfully']]);
        }
        
        
     }else{
        echo json_encode(['errors' => ['id' => ['parent not exists']]]);
     }
    }
    
    
    

}

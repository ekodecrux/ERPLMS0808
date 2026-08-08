<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Userhostel extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model("classteacher_model");
         $this->sch_setting_detail = $this->setting_model->getSetting();
         $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function index($id=0) {
        if (!$this->rbac->hasPrivilege('routes', 'can_view')) {
           access_denied();
        }
        if(!$id){
         redirect('student/search');
        }
      //  echo $id;die;
        $this->session->set_userdata('top_menu', 'Hostel');
        $this->session->set_userdata('sub_menu', 'hostelroom/index');
        $listroute = $this->hostelroom_model->listsroom();
        $data['customer_id'] = $id;
        $data['listroute'] = $listroute;


        $this->load->view('layout/header');
        $this->load->view('admin/route/searchhostel', $data);
        $this->load->view('layout/footer');
    }

    function reset() {
      //   $this->db->query("delete from feetype where id>1");
      //   $this->db->query("delete from fee_groups where id>1");
      //   $this->db->query("delete from fee_groups_feetype where id>1");
      //   $this->db->query("delete from student_fees_master where id>1");
    }

    public function remove_student_hostel( $post_data ){

        /* remove hostel */

        $_POST = $post_data;

        //echo "<pre>";print_r($_POST);exit;

        $current_session = $this->setting_model->getCurrentSession();

        foreach($listroute as $lis){
                
            if($_POST['hostel_room_id'] == $lis['hostel_id']){
                
                break;
            }
        }

        if(isset($_POST['customer_id'])){

            $query = $this->db->query("SELECT * FROM fee_groups_feetype WHERE student_id='" . $_POST['customer_id'] . "' AND session_id = " . $current_session . " AND transport='2'");

            $fee_groups_feetype = $query->result_array();
          

            // Fetch the fee group ID
            $query = $this->db->query("SELECT id FROM fee_groups WHERE name = '".$_POST['customer_id']." ".$lis['hostel_name']." ".$lis['room_no']."'");
            
            $fee_group = $query->row_array();

            echo $this->db->last_query();
            echo "<pre>";print_r($fee_group);
            echo "<pre>";print_r($fee_groups_feetype);
            exit;

            if ($fee_group) {
                
                $fee_group_id = $fee_group['id'];

                $stud_query = $this->db->query("SELECT  * from student_session where student_id='".$_POST['customer_id']."' and session_id='".$this->setting_model->getCurrentSession()."' ");
    
                $student_session = $stud_query->row_array();

                // 1. Delete from student_fees_master

                $this->db->where('student_session_id', $student_session['student_session_id']);
                $this->db->where('fee_session_group_id', $fee_groups['id']);
                $this->db->delete('student_fees_master');

            }


            // $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Student Hostel removed success.</div>');

            // redirect('admin/userhostel/index/' . $_POST['customer_id']);
        }

        /* remove hostel */
    }

    public  function create() {
     
        if (!$this->rbac->hasPrivilege('routes', 'can_add')) {
            access_denied();
        }
        
        $data['customer_id'] = $_POST['customer_id'];
        $this->form_validation->set_rules('hostel_room_id', 'Route', 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == FALSE) {
            
            redirect('admin/userhostel/index/'.$_POST['customer_id']);
        
        } else {

            $current_session  = $this->setting_model->getCurrentSession();
            
            $listroute = $this->hostelroom_model->listsroom();
            
            foreach($listroute as $lis){
                
                if($_POST['hostel_room_id'] == $lis['hostel_id']){
                    
                    break;
                }
            }


            /* remove hostel fee */

            if(isset($_POST['reset'])){

                $this->remove_student_hostel($_POST);

                // $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Student Hostel removed success.</div>');

                // redirect('admin/userhostel/index/' . $_POST['customer_id']);
            }

            /* remove hostel fee */

             
            $querys = $this->db->query("SELECT  * from fee_groups_feetype join  feetype as aa on fee_groups_feetype.feetype_id= aa.id where student_id='".$_POST['customer_id']."' and  aa.code like  '%".' Hostel '.$lis['hostel_name'].' '.$lis['room_no'].' '.$_POST['customer_id']."%'  ");
            
            $new_fee_groups = $querys->row_array();
            
            if(!isset($new_fee_groups['student_id'])){
              
                $querys = $this->db->query("INSERT INTO `fee_groups` (`name`, `is_system`, `description`, `is_active`, `created_at`) VALUES ( '".$_POST['customer_id'].' '.$lis['hostel_name'].' '.$lis['room_no']."', '0', '".$lis['hostel_name'].' '.$lis['room_no']."', 'no', current_timestamp());");
                
                $querys = $this->db->query("SELECT  * from fee_groups where name='".$_POST['customer_id'].' '.$lis['hostel_name'].' '.$lis['room_no']."' ");
                
                $fee_groups = $querys->row_array();
                
                $querys = $this->db->query("SELECT  * from student_session where student_id='".$_POST['customer_id']."' and session_id='".$this->setting_model->getCurrentSession()."' ");
                
                $student_session = $querys->row_array();
           
           
                foreach($_POST['busrent'] as $month){

                    if(empty($_POST['busdate'][$month])){
                      
                        $_POST['busdate'][$month]=date('Y-m-d');
                    }
                    
                    $datas = array(
                        'type' => $month,
                        'code' =>  $month.' Hostel '.$lis['hostel_name'].' '.$lis['room_no'].' '.$_POST['customer_id'],
                        'description' => $lis['cost_per_bed'],
                    );

                    $fee_type_id = $this->feetype_model->add($datas);
                  
                   
                    $insert_array = array(
                       'fee_groups_id'   => $fee_groups['id'],
                       'feetype_id'      => $fee_type_id,
                       'amount'          => $_POST['busfare'][$month],
                       'due_date'        => $_POST['busdate'][$month],
                       'session_id'      => $this->setting_model->getCurrentSession(),
                       'fine_type'       => 'none',
                       'student_id'      => $_POST['customer_id'],
                       'transport'       => 2,
                       'fine_percentage' => 0,
                       'fine_amount'     => $_POST['buslate'][$month],
                    ); 
       
                    $feegroup_result = $this->feesessiongroup_model->add($insert_array);
          
                    $inserted_array = array(
                        'student_session_id'   => $student_session['id'],
                        'fee_session_group_id' => $this->feesessiongroup_model->group_exists($insert_array['fee_groups_id']),
                    );
                    
                    $inserted_id = $this->studentfeemaster_model->add($inserted_array);
                
                }
              
                $this->db->query("update  `students`  set `hostel_room_id`= '".$this->input->post('hostel_room_id')."'  where id='".$_POST['customer_id']."'");

                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                
                redirect('admin/userhostel/index/'.$_POST['customer_id']);
            
            }else{
                  $querys = $this->db->query("SELECT  * from fee_groups where name='".$_POST['customer_id'].' '.$lis['hostel_name'].' '.$lis['room_no']."' ");
                $fee_groups=$querys->row_array();
                if(isset($fee_groups['name'])){
                    // route not changed
                    
                      $querys = $this->db->query("SELECT  type,id from feetype where code like '%".' Hostel '.$lis['hostel_name'].' '.$lis['room_no'].' '.$_POST['customer_id']."%' ");
           $new_fee_group_codes=$querys->result_array();
                    //echo '<pre>';print_r($new_fee_group_codes);die;
                    $monthlist=array();
                    foreach($new_fee_group_codes as $new_fee_group){
                        $monthlist[]=$new_fee_group['type'];
                    }
                //    echo '<pre>';print_r($monthlist);
                      foreach($_POST['busrent'] as $month){
                 //      echo '<pre>a';print_r($monthlist);
if(!in_array($month,$monthlist)){
                if(empty($_POST['busdate'][$month])){
                   $_POST['busdate'][$month]=date('Y-m-d');
                }
                
                    $datas = array(
                       'type' => $month,
                       'code' => $month.' Hostel '.$lis['hostel_name'].' '.$lis['room_no'].' '.$_POST['customer_id'],
                       'description' => $lis['cost_per_bed'],
                   );
                   $fee_type_id=$this->feetype_model->add($datas);
                
               
                           $insert_array = array(
                   'fee_groups_id' => $fee_groups['id'],
                   'feetype_id' => $fee_type_id,
                   'amount' => $_POST['busfare'][$month],
                   'due_date' =>  $_POST['busdate'][$month],
                   'session_id' => $this->setting_model->getCurrentSession(),
                   'fine_type' => 'none',
                   'student_id'=>$_POST['customer_id'],
                   'transport'=>2,
                   'fine_percentage' =>0,
                   'fine_amount' =>  $_POST['buslate'][$month],
               ); 
               $feegroup_result = $this->feesessiongroup_model->add($insert_array);
            
            }else{
                if (($key = array_search(  $month,$monthlist)) !== false) {
                    unset($monthlist[$key]);
                }
                 $insert_array = array(
                   'amount' => $_POST['busfare'][$month],
                   'due_date' =>  $_POST['busdate'][$month],
                   'session_id' => $this->setting_model->getCurrentSession(),
                   'fine_type' => 'none',
                   'student_id'=>$_POST['customer_id'],
                   'transport'=>2,
                   'fine_percentage' =>0,
                   'fine_amount' =>  $_POST['buslate'][$month],
               );
                   foreach($new_fee_group_codes as $new_fee_group){
                    if($new_fee_group['type']==$month){
                        $this->db->where('feetype_id', $new_fee_group['id']);
                        $this->db->update('fee_groups_feetype', $insert_array);
                    }
                       
                    }
            }
           //   echo '<pre>G';print_r($monthlist);
                }
              //    echo '<pre>g';print_r($monthlist);

                // delete fees from not selected months of same route
                if(count($monthlist)){
                 foreach($monthlist as $monthli){
                      $querys = $this->db->query("SELECT  type,id from feetype where code = '".$monthli.' Hostel '.$lis['hostel_name'].' '.$lis['room_no'].' '.$_POST['customer_id']."' ");
                 
           $new_fee_group_codes=$querys->row_array();
             $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id = '".$new_fee_group_codes['id']."' and student_id='".$_POST['customer_id']."' ");
           $fee_groups_feetype=$querys->row_array();
           
            $querys = $this->db->query("SELECT  * from student_fees_deposite where fee_groups_feetype_id = '".$fee_groups_feetype['id']."' ");
           $fee_groups_feetypes=$querys->result_array();
           
           if(count($fee_groups_feetypes)==0){
           
        // echo '<pre>';print_r($fee_groups_feetype);die;
                if(!empty($fee_groups_feetype['id'])){
                    
                    $this->db->select('s.firstname, s.lastname');
$this->db->from('student_session ss');
$this->db->join('students s', 's.id = ss.student_id');
$this->db->where('ss.student_id', $_POST['customer_id']);
$this->db->where('ss.session_id', $this->current_session);

$student = $this->db->get()->row();
                    
                    $this->db->where('id', $fee_groups_feetype['id']);
                    $this->db->delete('fee_groups_feetype');
                     $this->db->where('id', $new_fee_group_codes['id']);
                    $this->db->delete('feetype');

    $message = DELETE_RECORD_CONSTANT .
        " On Room " .$room['room_no']. "for" .$student->firstname. " ".$student->lastname. "for fee group feetype id ".$fgf['id']. "and feetype id ".$ft['id'];

    $action    = "Delete";
    $record_id = $fee_session_groups;

    $this->studentfeemaster_model->log($message, $record_id, $action);
                 
                }
                
                }else{
                    $this->session->set_flashdata('msg', '<div class="alert alert-error text-left">Fee already paid and that can not be changed.</div>');
                    }}}
                     redirect('admin/userhostel/index/'.$_POST['customer_id']);
                
                   /*   
                }else{
                 //changing route
                  $querys = $this->db->query("SELECT  * from feetype where code like '".'% Hostel % '.$_POST['customer_id']."' ");
                  
                  $new_fee_group_codes=$querys->result_array();
                    $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id = '".$new_fee_group_codes[0]['id']."' and student_id='".$_POST['customer_id']."' ");
                    $fee_group_feetype=$querys->row_array();
                  
                     $querys = $this->db->query("SELECT  * from student_fees_deposite where fee_groups_feetype_id = '".$fee_group_feetype['id']."' ");
                    $fee_groups_feetypes=$querys->result_array();
                    
                    if(count($fee_groups_feetypes)==0){
                 //echo '<pre>aa';print_r($new_fee_group_codes);//die;
                 //$i=0;
                  foreach($new_fee_group_codes as $new_fee_group_code){
                   
                    $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id = '".$new_fee_group_code['id']."' and student_id='".$_POST['customer_id']."' ");
                    $fee_groups_feetype=$querys->row_array();
                    
                    
                    
              //      echo '<pre>'.$i;print_r($new_fee_group_code);                    $i++; 
                      $this->db->where('id',$fee_groups_feetype['fee_groups_id']);
                        $this->db->delete('fee_groups');
                        
                        $this->db->where('fee_session_group_id', $fee_groups_feetype['fee_session_group_id']);
                        $this->db->delete('student_fees_master');
                        
                        $this->db->where('id', $fee_groups_feetype['fee_session_group_id']);
                        $this->db->delete('fee_session_groups');
                        
                            $this->db->where('id', $fee_groups_feetype['id']);
                        $this->db->delete('fee_groups_feetype');
                        
                        $this->db->where('id', $new_fee_group_code['id']);
                        $this->db->delete('feetype');
                        
                    
                        
                        
                        
                       
                        
                        
                       
                      
                      
                      
                    }
                  }
                  
                   
                   $querys = $this->db->query("SELECT  type,id from feetype where code like '".'% '.' Hostel '.$lis['hostel_name'].' '.$lis['room_no'].' '.$_POST['customer_id']."' ");
                  
                  $new_fee_group_codes=$querys->result_array();
                 if(count($new_fee_group_codes)==0)
                  {
                    
                   $querys = $this->db->query("SELECT  * from student_session where student_id='".$_POST['customer_id']."' and session_id='".$this->setting_model->getCurrentSession()."' ");
                     $student_session=$querys->row_array();
                     
                     
                    $this->db->where('student_session_id',$student_session['id']);
                    $this->db->delete('student_fees_master');
                    $this->db->where('name like "%'.$_POST['customer_id'].'%"');
                    $this->db->delete('fee_groups');
                        
                  */
                     //add entry
                     /*
                     
                     $querys = $this->db->query("INSERT INTO `fee_groups` (`name`, `is_system`, `description`, `is_active`, `created_at`) VALUES ( '".$_POST['customer_id'].' '.$lis['hostel_name'].' '.$lis['room_no']."', '0', '".$lis['hostel_name'].' '.$lis['room_no']."', 'no', current_timestamp());");
                     $querys = $this->db->query("SELECT  * from fee_groups where name='".$_POST['customer_id'].' '.$lis['hostel_name'].' '.$lis['room_no']."' ");
                     $fee_groups=$querys->row_array();
                     
                     
                     
                     
                     foreach($_POST['busrent'] as $month){
                       
                       if(empty($_POST['busdate'][$month])){
                         $_POST['busdate'][$month]=date('Y-m-d');
                       }
                       $datas = array(
                       'type' => $month,
                       'code' => $month.' Hostel '.$lis['hostel_name'].' '.$lis['room_no'].' '.$_POST['customer_id'],
                       'description' => $lis['cost_per_bed'],
                       );
                       $fee_type_id=$this->feetype_model->add($datas);
                       
                       
                       $insert_array = array(
                         'fee_groups_id' => $fee_groups['id'],
                         'feetype_id' => $fee_type_id,
                         'amount' => $_POST['busfare'][$month],
                         'due_date' =>  $_POST['busdate'][$month],
                         'session_id' => $this->setting_model->getCurrentSession(),
                         'fine_type' => 'none',
                         'student_id'=>$_POST['customer_id'],
                         'transport'=>2,
                         'fine_percentage' =>0,
                         'fine_amount' =>  $_POST['buslate'][$month],
                       ); 
                       
                       $feegroup_result = $this->feesessiongroup_model->add($insert_array);
                       //        echo '<pre>1b';print_r($feegroup_result);
                       $inserted_array = array(
                         'student_session_id'   => $student_session['id'],
                         'fee_session_group_id' => $this->feesessiongroup_model->group_exists($insert_array['fee_groups_id']),
                       );
                       $inserted_id = $this->studentfeemaster_model->add($inserted_array);
                       
                     }
                     */
                     
                     
                     
                     $this->db->query("update  `students`  set `hostel_room_id`= '".$this->input->post('hostel_room_id')."'  where id='".$_POST['customer_id']."'");
                     
                     $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                     redirect('admin/userhostel/index/'.$_POST['customer_id']);
                //  }else{
                //      $this->session->set_flashdata('msg', '<div class="alert alert-error text-left">Fee already paid and that can not be changed.</div>');
                //      redirect('admin/userhostel/index/'.$_POST['customer_id']);
                  
                }
                //delete rows
                // select people who paid fees
                //SELECT * FROM `student_fees_deposite` where `student_fees_deposite`.`fee_groups_feetype_id`=0
              // $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
       //     redirect('admin/usertransport/index');
            }
        }
    }
}

?>
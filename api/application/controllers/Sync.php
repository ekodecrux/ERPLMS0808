<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

defined('BASEPATH') or exit('No direct script access allowed');

class Sync extends Front_Controller
{

    public function __construct()
    {
  	   parent::__construct();
      //  $this->load->library('database');
        $this->load->library('smsgateway');


    }

   

    public function index()
    {
	$last_record = $this->db->order_by('id','desc')->limit('1')->get('temp_data_store');
      $last_id = $last_record->row_array();
      $l_id = $last_id['last_id'];
        
       $q = "select * from iclock_transaction where iclock_transaction.id > '$l_id'  order by iclock_transaction.id desc ";
      $query = $this->db->query($q);

     
   // exit();
      $res_array =  $query->result_array();
      $i=0;
      foreach ($res_array as  $value) {
        if($i==0){
          $ll_id = $value['id'];

        } 
        $i++;
          //check if it is emp or stud
        $p = "select * from iclock_terminal where id =".$value['terminal_id'];
        $pq = $this->db->query($p);
        $p_p = $pq->row_array();
        if($p_p['area_id'] != 1){
          // stud

          echo  $q = "select * from students where id =  ".$value['emp_code'];
            $data = $this->db->query($q);
        

            $stud_data=$data->row_array();

            $mobile_no = $stud_data['mobileno'];
            $name = $stud_data['firstname'];
            $message = '';
             // insert into attendnace 
            $current_session =  $this->setting_model->getCurrentSession();
           echo $m = "select * from student_session where student_id ='".$value['emp_code']."'  and session_id = '$current_session' ";
            $m1 = $this->db->query($m);

            $m_data = $m1->row_array();
            print_r($m_data);
            echo  $insert  = "insert into student_attendences values(NULL,'".$m_data['id']."',0,now(),1,'',NULL,'no',NOW(),NULL)";
            $this->db->query($insert);
        }
        else{
          // emp 

            $q = "select * from staff where id =  ".$value['emp_code'];
            $data = $this->db->query($q);
        

            $stud_data=$data->row_array();

            $mobile_no = $stud_data['contact_no'];
            $name = $stud_data['name'];
            $message = '';
             // insert into attendnace 
            $insert  = "insert into staff_attendance values(NULL,now(),'".$value['emp_code']."',1,'',0,now(),NULL)";
            $this->db->query($insert);

        }
        //send sms
       
        $sms_q  = "select * from notification_setting where id=4";
        $sms = $this->db->query($sms_q);
        $s = $sms->row_array();
        echo $this->db->last_query();
        print_r($s);
        $message = $s['template'];
        $template_id = $s['template_id'];
        echo  $this->smsgateway->sendSMStemplate($mobile_no, "", ($message),$template_id);


       

          //update last_id
        echo $update  = "update temp_data_store set last_id = '$ll_id' where id = 1";
        $this->db->query($update);
    
   // exit();

        
      }
    }

  

}

<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Sync_model extends CI_Model {

    public function __construct() {
        parent::__construct();
      
    }
   

    public function db_connect_fun() {
 
      $last_record = $this->db->order_by('id','desc')->limit('1')->get('temp_data_store');
      $last_id = $last_record->row_array();
      $l_id = $last_id['last_id'];
        
       $q = "select * from iclock_transaction join iclock_terminal on  iclock_transaction.terminal_id=iclock_terminal.id where iclock_transaction.id >= '$l_id' and iclock_terminal.area_id <= 2 order by iclock_transaction.id desc ";
      $query = $this->db->query($q);

     
   // exit();
      $res_array =  $query->result_array();

      foreach ($res_array as  $value) {
          
        //send sms
        $q = "select * from students where admission_no =  ".$value['emp_code'];
      $data = $this->db->query($q);
        

        $stud_data=$data->row_array();

        $mobile_no = $stud_data['mobileno'];
        $name = $stud_data['firstname'];

       echo  $url = "http://account.vilsasms.com/app/smsapi/index.php?key=45D5689EBEB2D1&campaign=0&routeid=13&type=text&contacts=".$mobile_no."&senderid=MVILSA&msg=Hello%20Dear%20".$name."%20Your%20Vilsa%20software%20is%20expiring%20on%20mayapintu.%20Kindly%20Call%209784435350%20to%20new%20it%20now.%20Vilsa%20Technologies%20Pvt%20Ltd&template_id=1507163170229411618";

    echo $response = file_get_contents($url);


        // insert into attendnace 

        //update last_id
        $this->db->update('temp_data_store', array('last_id' => $l_id));
    exit();

        
      }
        


    mysqli_close($con); 
    }

}

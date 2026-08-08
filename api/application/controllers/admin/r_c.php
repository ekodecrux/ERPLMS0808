<?php
function create() {
    $data['customer_id'] = $_POST['customer_id'];
    $data['title'] = 'Add transport Fees';
    $this->form_validation->set_rules('vehroute_id', 'Route', 'trim|required|xss_clean');
    if ($this->form_validation->run() == TRUE) {
            
        $listroute = $this->route_model->listroutevehicle();
        foreach($listroute as $lis){
        if($_POST['vehroute_id']==$lis['vehicle_routes_id']){break;}
    }
             
    $querys = $this->db->query("SELECT  * from fee_groups_feetype where student_id='".$data['customer_id']."' ");
    $new_fee_groups=$querys->row_array();
    if(!isset($new_fee_groups['student_id'])){
              
        $querys = $this->db->query("INSERT INTO `fee_groups` (`name`, `is_system`, `description`, `is_active`, `created_at`) VALUES ( '".$_POST['customer_id'].' '.$lis['route_title']."', '0', '".$lis['route_title']."', 'no', current_timestamp());");
        $querys = $this->db->query("SELECT  * from fee_groups where name='".$data['customer_id'].' '.$lis['route_title']."' ");
        $fee_groups=$querys->row_array();
                
        $querys = $this->db->query("SELECT  * from student_session where student_id='".$data['customer_id']."' and session_id='".$this->setting_model->getCurrentSession()."' ");
        $student_session=$querys->row_array();
              
        foreach($_POST['busrent'] as $month){
            if(empty($_POST['busdate'][$month])){
                  $_POST['busdate'][$month]=date('Y-m-d');
               }
                $datas = array(
                'type' => $month,
                'code' => $month.' Transport '.$lis['route_title'].' '.$data['customer_id'],
                'description' => $lis['fare'],
                );
            $fee_type_id=$this->feetype_model->add($datas);
              
               
                $insert_array = array(
                   'fee_groups_id' => $fee_groups['id'],
                   'feetype_id' => $fee_type_id,
                   'amount' => $_POST['busfare'][$month],
                   'due_date' =>  $_POST['busdate'][$month],
                   'session_id' => $this->setting_model->getCurrentSession(),
                   'fine_type' => 'none',
                   'student_id'=>$data['customer_id'],
                   'transport'=>1,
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
              
            
                    
        $this->db->query("update  `students`  set `vehroute_id`= '".$this->input->post('vehroute_id')."'  where id='".$data['customer_id']."'");

           
    }
    else
    {
        $querys = $this->db->query("SELECT  * from fee_groups where name='".$data['customer_id'].' '.$lis['route_title']."' ");
        $fee_groups=$querys->row_array();
        if(isset($fee_groups['name'])){
                    // route not changed
            $querys = $this->db->query("SELECT  type,id from feetype where code like '% Transport ".$lis['route_title'].' '.$data['customer_id']."%' ");
           $new_fee_group_codes=$querys->result_array();
            $monthlist=array();
            foreach($new_fee_group_codes as $new_fee_group){
                $monthlist[]=$new_fee_group['type'];
            }
            foreach($_POST['busrent'] as $month){
                 
                if(!in_array($month,$monthlist)){
                    
                    if(empty($_POST['busdate'][$month])){
                        $_POST['busdate'][$month]=date('Y-m-d');
                    }
                
                    $datas = array(
                       'type' => $month,
                       'code' => $month.' Transport '.$lis['route_title'].' '.$_POST['customer_id'],
                       'description' => $lis['fare'],
                   );
                   $fee_type_id=$this->feetype_model->add($datas);
                
               
                           $insert_array = array(
                               'fee_groups_id' => $fee_groups['id'],
                               'feetype_id' => $fee_type_id,
                               'amount' => $_POST['busfare'][$month],
                               'due_date' =>  $_POST['busdate'][$month],
                               'session_id' => $this->setting_model->getCurrentSession(),
                               'fine_type' => 'none',
                               'student_id'=>$data['customer_id'],
                               'transport'=>1,
                               'fine_percentage' =>0,
                               'fine_amount' =>  $_POST['buslate'][$month],
                            ); 
                            $feegroup_result = $this->feesessiongroup_model->add($insert_array);
            
                }
                else
                {
                    if (($key = array_search(  $month,$monthlist)) !== false) {
                        unset($monthlist[$key]);
                    }
                     $insert_array = array(
                       'amount' => $_POST['busfare'][$month],
                       'due_date' =>  $_POST['busdate'][$month],
                       'session_id' => $this->setting_model->getCurrentSession(),
                       'fine_type' => 'none',
                       'student_id'=>$_POST['customer_id'],
                       'transport'=>1,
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
            }


        }
               
        
    }   
}


 ?>
<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Usertransport extends Admin_Controller{

    function __construct(){
        
        parent::__construct();
        $this->load->model("classteacher_model");
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function index($id = 0){

        if (!$this->rbac->hasPrivilege('routes', 'can_view')){
            
            access_denied();
        }
        
        if (!$id){
            
            redirect('student/search');
        }
        
        $this->session->set_userdata('top_menu', 'Transport');
        $this->session->set_userdata('sub_menu', 'route/index');
        
        $listroute           = $this->route_model->listroutevehicle();
        $data['customer_id'] = $id;
        $data['listroute']   = $listroute;
        $curr                = $this->setting_model->getCurrentSession();
        $data['session_id']  = $curr;
        
        $this->load->view('layout/header');
        $this->load->view('admin/route/searchtransport', $data);
        $this->load->view('layout/footer');
    }

    public function reset()
    {
        //   $this->db->query("delete from feetype where id>1");
        //   $this->db->query("delete from fee_groups where id>1");
        //   $this->db->query("delete from fee_groups_feetype where id>1");
        //   $this->db->query("delete from student_fees_master where id>1");
        
    }
    
    public function create(){

        if (!$this->rbac->hasPrivilege('routes', 'can_add'))
        {
            access_denied();
        }

        //echo '<pre>';print_r( $this->input->post() );exit('SAVE');

        $query = $this->db->get_where('student_session', array('student_id' => $_POST['customer_id'],'session_id' => $this->current_session));
        $student_session_detail = $query->row();

        $student_session_id = $student_session_detail->id;

        // print_r($student_session_id);exit;
        
        $data['customer_id'] = $_POST['customer_id'];
        $data['title'] = 'Add transport Fees';
        
        $this->form_validation->set_rules('vehroute_id', 'Route', 'trim|required|xss_clean');
        
        if($this->form_validation->run() == false){
            
            redirect('admin/usertransport/index/' . $_POST['customer_id']);
        
        }else{

            $curr = $this->setting_model->getCurrentSession();

            $listroute = $this->route_model->listroutevehicle();

            foreach ($listroute as $lis){

                if ($_POST['vehroute_id'] == $lis['vehicle_routes_id']){

                    break;
                }
            }

            $querys = $this->db->query("SELECT  * from fee_groups_feetype where student_id='" . $_POST['customer_id'] . "' and session_id = '$curr' ");

            $new_fee_groups = $querys->row_array();

            
            if (!isset($new_fee_groups['student_id'])){

                $this->db->query("INSERT INTO `fee_groups` (`name`, `is_system`, `description`, `is_active`, `created_at`,`session_id`) VALUES ( '" . $_POST['customer_id'] . ' ' . $lis['route_title'] . "', '0', '" . $lis['route_title'] . "', 'no', current_timestamp(),'$curr' );");
                
                $querys = $this->db->query("SELECT  * from fee_groups where name='" . $_POST['customer_id'] . ' ' . $lis['route_title'] . "' and session_id = '$curr' ");
                
                $fee_groups = $querys->row_array();

                $_querys = $this->db->query("SELECT  * from student_session where student_id='" . $_POST['customer_id'] . "' and session_id='" . $this->setting_model->getCurrentSession() . "' ");
                
                $student_session = $_querys->row_array();

                foreach ($_POST['busrent'] as $month){

                    if (empty($_POST['busdate'][$month])){

                        $_POST['busdate'][$month] = date('Y-m-d');
                    }
                    
                    $datas = array(
                        'type' => $month,
                        'code' => $month . ' Transport ' . $lis['route_title'] . ' ' . $_POST['customer_id'],
                        'description' => $lis['fare'],
                        'session_id' => $curr,
                    );
                    
                    $fee_type_id = $this->feetype_model->add($datas);

                    $insert_array = array(
                        'fee_groups_id' => $fee_groups['id'],
                        'feetype_id'    => $fee_type_id,
                        'amount'        => $_POST['busfare'][$month],
                        'due_date'      => $_POST['busdate'][$month],
                        'session_id'    => $this->setting_model->getCurrentSession() ,
                        'fine_type'     => 'none',
                        'student_id'    => $_POST['customer_id'],
                        'transport'     => 1,
                        'fine_percentage' => 0,
                        'fine_amount'   => $_POST['buslate'][$month],
                    );

                    $feegroup_result = $this->feesessiongroup_model->add($insert_array);
                    
                    $inserted_array = array(
                        'student_session_id' => $student_session['id'],
                        'fee_session_group_id' => $this->feesessiongroup_model->group_exists($insert_array['fee_groups_id']) ,
                    );
                    
                    $inserted_id = $this->studentfeemaster_model->add($inserted_array);

                    $transportData = array('vehroute_id' => $this->input->post('vehroute_id'), 'pickup_point_id' => $this->input->post('pickup_point_id'));

                    $this->db->where('id', $student_session_id);
                    $this->db->update('student_session', $transportData);


                    $this->db->where('id', $_POST['customer_id']);
                    $this->db->update('students', $transportData);

                    //$this->db->query("update  `student_session`  set `vehroute_id`= '" . $this->input->post('vehroute_id') . "'  where id='" . $_POST['customer_id'] . "'");

                }

                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                
                redirect('admin/usertransport/index/' . $_POST['customer_id']);
            
            }else{

                $querys = $this->db->query("SELECT  * from fee_groups where name='" . $_POST['customer_id'] . ' ' . $lis['route_title'] . "' and session_id = '$curr' ");
                $fee_groups = $querys->row_array();


                if(isset($fee_groups['name'])){

                    // route not changed
                    $querys = $this->db->query("SELECT  type,id from feetype where code like '% Transport " . $lis['route_title'] . ' ' . $_POST['customer_id'] . "%' ");
                    
                    $new_fee_group_codes = $querys->result_array();
                    
                    //echo '<pre>';print_r($new_fee_group_codes);die;
                    
                    $monthlist = array();
                    
                    foreach ($new_fee_group_codes as $new_fee_group){

                        $monthlist[] = $new_fee_group['type'];
                    }
                    
          
                    foreach ($_POST['busrent'] as $month){

 
                        if (!in_array($month, $monthlist)){

                            if (empty($_POST['busdate'][$month])){

                                $_POST['busdate'][$month] = date('Y-m-d');
                            }

                            $datas = array(
                                'type' => $month,
                                'code' => $month . ' Transport ' . $lis['route_title'] . ' ' . $_POST['customer_id'],
                                'description' => $lis['fare'],
                                'session_id' => $curr,

                            );

                            $fee_type_id = $this->feetype_model->add($datas);

                            $insert_array = array(
                                'fee_groups_id' => $fee_groups['id'],
                                'feetype_id' => $fee_type_id,
                                'amount' => $_POST['busfare'][$month],
                                'due_date' => $_POST['busdate'][$month],
                                'session_id' => $this->setting_model->getCurrentSession(),
                                'fine_type' => 'none',
                                'student_id' => $_POST['customer_id'],
                                'transport' => 1,
                                'fine_percentage' => 0,
                                'fine_amount' => $_POST['buslate'][$month],
                            );

                            $feegroup_result = $this->feesessiongroup_model->add($insert_array);

                        }else{
                            
                            if (($key = array_search($month, $monthlist)) !== false){
                                
                                unset($monthlist[$key]);
                            }
                            
                            $insert_array = array(
                                'amount' => $_POST['busfare'][$month],
                                'due_date' => $_POST['busdate'][$month],
                                'session_id' => $this
                                    ->setting_model
                                    ->getCurrentSession() ,
                                'fine_type' => 'none',
                                'student_id' => $_POST['customer_id'],
                                'transport' => 1,
                                'fine_percentage' => 0,
                                'fine_amount' => $_POST['buslate'][$month],
                            );
                            
                            foreach ($new_fee_group_codes as $new_fee_group){

                                if ($new_fee_group['type'] == $month){
                                    
                                    $this->db->where('feetype_id', $new_fee_group['id']);
                                    $this->db->update('fee_groups_feetype', $insert_array);
                                }

                            }
                        }
                        
                    }
                    
                    if (count($monthlist)){

                        foreach ($monthlist as $monthli){

                            $querys = $this->db->query("SELECT  type,id from feetype where code = '" . $monthli . ' Transport ' . $lis['route_title'] . ' ' . $_POST['customer_id'] . "' and session_id = '$curr'  ");
                            
                            $new_fee_group_codes = $querys->row_array();
                            //echo $this->db->last_query();

                            $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id = '" . $new_fee_group_codes['id'] . "' and student_id='" . $_POST['customer_id'] . "' and session_id = '$curr' ");
                            $fee_groups_feetype = $querys->row_array();
                            //echo $this->db->last_query();

                            $querys = $this->db->query("SELECT  * from student_fees_deposite where fee_groups_feetype_id = '" . $fee_groups_feetype['id'] . "'  ");

                            $fee_groups_feetypes = $querys->result_array();
                            //echo $this->db->last_query();
                            
                            if (count($fee_groups_feetypes) == 0){

       $this->db->select('s.firstname, s.lastname');
$this->db->from('student_session ss');
$this->db->join('students s', 's.id = ss.student_id');
$this->db->where('ss.student_id', $_POST['customer_id']);
$this->db->where('ss.session_id', $this->current_session);

$student = $this->db->get()->row();
                                
                                if (!empty($fee_groups_feetype['id'])){

                                    $this->db->where('id', $fee_groups_feetype['id']);
                                    $this->db->delete('fee_groups_feetype');
                                    $this->db->where('id', $new_fee_group_codes['id']);
                                    $this->db->delete('feetype');
                                    if (!empty($student_session_id)) {
    $this->db->where('id', $student_session_id);
    $this->db->update('student_session', [
        'vehroute_id' => null,
        'pickup_point_id' => null
    ]);
}
                                    $message = DELETE_RECORD_CONSTANT .
        " On Route " .$lis['route_title']. " for " .$student->firstname. " ".$student->lastname. " for fee group feetype id ".$fee_groups_feetype['id']. " and feetype id ".$new_fee_group_codes['id'];

    $action    = "Delete";
    $record_id = $fee_session_groups;

    $this->studentfeemaster_model->log($message, $record_id, $action);
                                }
                            
                            }else{

                                $this->session->set_flashdata('msg', '<div class="alert alert-error text-left">Fee already paid and that can not be changed.</div>');

                            }
                        }
                    }
                    
                    redirect('admin/usertransport/index/' . $_POST['customer_id']);
                
                }else{

                    //changing route
                    $querys = $this->db->query("SELECT  * from feetype where code like '" . '% Transport % ' . $_POST['customer_id'] . "' and session_id = '$curr' ");

                    $new_fee_group_codes = $querys->result_array();
                    
                    $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id = '" . $new_fee_group_codes[0]['id'] . "' and student_id='" . $_POST['customer_id'] . "' and session_id = '$curr'  ");
                    
                    $fee_group_feetype = $querys->row_array();
                    
                    /*
                     $querys = $this->db->query("SELECT  * from student_fees_deposite where fee_groups_feetype_id = '".$fee_group_feetype['id']."' ");
                    $fee_groups_feetypes=$querys->result_array();
                    
                    //  if(count($fee_groups_feetypes)==0){
                        if(0){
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
                    */
                    $querys = $this
                        ->db
                        ->query("SELECT  type,id from feetype where code like '" . '% Transport % ' . $_POST['customer_id'] . "' and session_id = '$curr'  ");

                    $new_fee_group_codes = $querys->result_array();
                    //if(count($new_fee_group_codes)==0)
                    if (1)
                    {
                        $querys = $this->db->query("SELECT  * from student_session where student_id='" . $_POST['customer_id'] . "' and session_id='" . $this->setting_model->getCurrentSession() . "' ");

                        $student_session = $querys->row_array();

                        //   $this->db->whereIN('id',array());
                        ///  $this->db->where('student_session_id',$student_session['id']);
                        // $this->db->delete('student_fees_master');
                        //bulk clear
                        //     $this->db->where('name like "%'.$_POST['customer_id'].'%"');
                        //    $this->db->delete('fee_groups');
                        

                        //add entry
                        

                        $this->db->query("INSERT INTO `fee_groups` (`name`, `is_system`, `description`, `is_active`, `created_at`,`session_id`) VALUES ( '" . $_POST['customer_id'] . ' ' . $lis['route_title'] . "', '0', '" . $lis['route_title'] . "', 'no', current_timestamp() , '$curr' );");
                        
                        $querys = $this->db->query("SELECT  * from fee_groups where name='" . $_POST['customer_id'] . ' ' . $lis['route_title'] . "' and session_id = '$curr'  ");
                        
                        $fee_groups = $querys->row_array();

                        foreach ($_POST['busrent'] as $month)
                        {

                            if (empty($_POST['busdate'][$month]))
                            {
                                $_POST['busdate'][$month] = date('Y-m-d');
                            }
                            $datas = array(
                                'type' => $month,
                                'code' => $month . ' Transport ' . $lis['route_title'] . ' ' . $_POST['customer_id'],
                                'description' => $lis['fare'],
                                'session_id' => $curr,

                            );
                            $fee_type_id = $this
                                ->feetype_model
                                ->add($datas);

                            $insert_array = array(
                                'fee_groups_id' => $fee_groups['id'],
                                'feetype_id' => $fee_type_id,
                                'amount' => $_POST['busfare'][$month],
                                'due_date' => $_POST['busdate'][$month],
                                'session_id' => $this
                                    ->setting_model
                                    ->getCurrentSession() ,
                                'fine_type' => 'none',
                                'student_id' => $_POST['customer_id'],
                                'transport' => 1,
                                'fine_percentage' => 0,
                                'fine_amount' => $_POST['buslate'][$month],
                            );

                            $feegroup_result = $this
                                ->feesessiongroup_model
                                ->add($insert_array);
                            //        echo '<pre>1b';print_r($feegroup_result);
                            $inserted_array = array(
                                'student_session_id' => $student_session['id'],
                                'fee_session_group_id' => $this
                                    ->feesessiongroup_model
                                    ->group_exists($insert_array['fee_groups_id']) ,
                            );
                            
                            $inserted_id = $this->studentfeemaster_model->add($inserted_array);


                            $transportData = array('vehroute_id' => $this->input->post('vehroute_id'), 'pickup_point_id' => $this->input->post('pickup_point_id'));

                            $this->db->where('id', $student_session_id);
                            $this->db->update('student_session', $transportData);


                            $this->db->where('id', $_POST['customer_id']);
                            $this->db->update('students', $transportData);

                        }

                        //$this->db->query("update  `vehroute_id`  set `vehroute_id`= '" . $this->input->post('vehroute_id') . "'  where id='" . $_POST['customer_id'] . "'");

                        $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                        redirect('admin/usertransport/index/' . $_POST['customer_id']);
                    }
                }
                //delete rows
                // select people who paid fees
                //SELECT * FROM `student_fees_deposite` where `student_fees_deposite`.`fee_groups_feetype_id`=0
                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
                
                redirect('admin/usertransport/index');
                
            }

        }
    }

    public function getPickupPoints()
{
    $vehroute_id = $this->input->post('vehroute_id');

    $this->db->select('route_id');
    $this->db->from('vehicle_routes');
    $this->db->where('id', $vehroute_id);
    $this->db->where('session_id', $this->current_session);
    $query1 = $this->db->get();

    $route_id = $query1->row_array()['route_id'] ?? 0;

    $this->db->select('pickup_point.id, pickup_point.name');
    $this->db->from('route_pickup_point');
    $this->db->join('pickup_point', 'pickup_point.id = route_pickup_point.pickup_point_id', 'left');
    $this->db->where('route_pickup_point.transport_route_id', $route_id);

    $query = $this->db->get();

    echo json_encode($query->result_array());
}

}

?>

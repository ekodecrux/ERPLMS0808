<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Route extends Admin_Controller {

    private $sch_current_session = "";

    function __construct() {
        parent::__construct();
        $this->load->model("classteacher_model");
         $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->sch_current_session = $this->setting_model->getCurrentSession();

    }

    public function index() {
        
        if (!$this->rbac->hasPrivilege('routes', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Transport');
        $this->session->set_userdata('sub_menu', 'route/index');

        $listtransport = $this->db->get_where('transport_route',array('session_id' => $this->sch_current_session ));
        $listroute =  $listtransport->result_array();

        $data['listroute'] = $listroute;
        $this->load->view('layout/header');
        $this->load->view('admin/route/createroute', $data);
        $this->load->view('layout/footer');
    }

    public function create() {
        if (!$this->rbac->hasPrivilege('routes', 'can_add')) {
            access_denied();
        }
        $data['title'] = 'Add Route';
        $this->form_validation->set_rules('route_title', $this->lang->line('route_title'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $listroute = $this->route_model->listroute();
            $data['listroute'] = $listroute;
            $this->load->view('layout/header');
            $this->load->view('admin/route/createroute', $data);
            $this->load->view('layout/footer');
        } else {
            /*
            $datas = array(
                'type' => $this->input->post('route_title'),
                'code' => $this->input->post('route_title'),
                'description' => $this->input->post('fare'),
            );
            $fee_type_id=$this->feetype_model->add($datas);
            
           
            
            foreach(MONTH_LIST as $month){

                $querys = $this->db->query("INSERT INTO `fee_groups` (`name`, `is_system`, `description`, `is_active`, `created_at`) VALUES ( '".$month.' '.$this->input->post('route_title')."', '0', '".$this->input->post('route_title')."', 'no', current_timestamp());");
               $querys = $this->db->query("SELECT  * from fee_groups where name='".$month.' '.$this->input->post('route_title')."' ");
           $fee_groups=$querys->row_array();
           
               $date = new DateTime('now');
               $date->modify('last day of this month');
               
                           $insert_array = array(
                   'fee_groups_id' => $fee_groups['id'],
                   'feetype_id' => $fee_type_id,
                   'amount' => $this->input->post('fare'),
                   'due_date' => $this->customlib->dateFormatToYYYYMMDD($date->format('d-m-Y')),
                   'session_id' => $this->setting_model->getCurrentSession(),
                   'fine_type' => 'none',
                   'fine_percentage' =>0,
                   'fine_amount' =>  $this->input->post('fare'),
               ); 
   
               $feegroup_result = $this->feesessiongroup_model->add($insert_array);
            
            }
            */
            $fee_type_id=0;
             $data = array(
                'fee_type_id' => $fee_type_id,
                'route_title' => $this->input->post('route_title'),
                'no_of_vehicle' => $this->input->post('no_of_vehicle'),
                'fare' => $this->input->post('fare'),
                'session_id' => $this->sch_current_session ,

            );
            $this->route_model->add($data);
            
            
            
            
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/route/index');
        }
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('routes', 'can_edit')) {
            access_denied();
        }
        $data['title'] = 'Add Route';
        $data['id'] = $id;
        $editroute = $this->route_model->get($id);
        $data['editroute'] = $editroute;
        $this->form_validation->set_rules('route_title', $this->lang->line('route_title'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $listroute = $this->route_model->listroute();
            $data['listroute'] = $listroute;
            $this->load->view('layout/header');
            $this->load->view('admin/route/editroute', $data);
            $this->load->view('layout/footer');
        } else {
            $data = array(
                'id' => $this->input->post('id'),
                'route_title' => $this->input->post('route_title'),
                'no_of_vehicle' => $this->input->post('no_of_vehicle'),
                'fare' => $this->input->post('fare'),
                'session_id' => $this->sch_current_session ,

            );
           
            $this->route_model->add($data);
            /*
            $querys = $this->db->query("SELECT  * from fee_groups where id='".$editroute['fee_type_id']."' ");
        $fee_groups=$querys->row_array();

            $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id='".$editroute['fee_type_id']."' ");
        $fee_group=$querys->row_array();
             
             $querys = $this->db->query("update  `fee_groups`  set `name`= '".$this->input->post('route_title')."'  where id='".$fee_group['fee_groups_id']."'");

             
            $querys = $this->db->query("SELECT  * from fee_groups_feetype where fee_groups_id='".$fee_groups['fee_groups_id']."' and  feetype_id='".$editroute['fee_type_id']."' ");
        $fee_group_type=$querys->row_array();
        
            
                        $insert_array = array(
                'id' => $fee_group_type['id'],
                'fee_groups_id' => $fee_groups['id'],
                'feetype_id' => $fee_type_id,
                'amount' => $this->input->post('fare'),
                'fine_type' => 'none',
                'fine_percentage' =>0,
                'fine_amount' =>  $this->input->post('fare'),
            );
                        
 

            $feegroup_result = $this->feesessiongroup_model->add($insert_array);
            
             $datas = array(
                'id' =>$editroute['fee_type_id'],
                'type' => $this->input->post('route_title'),
                'code' => $this->input->post('route_title'),
                'description' => $this->input->post('fare'),
            );
            $this->feetype_model->add($datas);
          
            */
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/route/index');
        }
    }
    
    //added on 23/02/26

    // function delete($id) {
    //     if (!$this->rbac->hasPrivilege('routes', 'can_delete')) {
    //         access_denied();
    //     }
    //        $editroute = $this->route_model->get($id);
     
    //     $data['title'] = 'Fees Master List';
       
    //      //   echo '<pre>';print_r($fee_group);die;
          
    //       /*
    //           $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id='".$editroute['fee_type_id']."' ");
    //     $fee_groups=$querys->result_array();
    
    //     foreach($fee_groups as $fee_group){
            
    //       $this->feegroup_model->remove($fee_group['fee_groups_id']);
            
    //       $this->feegrouptype_model->remove($fee_group['id']);
    //     }
    //       $this->feetype_model->remove($editroute['fee_type_id']);
    //       */
          
    //     $this->route_model->remove($id);
    //     redirect('admin/route/index');
    // }

   public function delete($id) {

    if (!$this->rbac->hasPrivilege('routes', 'can_delete')) {
        access_denied();
    }

    // Check if route exists in vehicle_routes
    $query = $this->db->where('route_id', $id)
                      ->where('session_id', $this->sch_current_session)
                      ->limit(1)
                      ->get('vehicle_routes');

    if ($query->num_rows() > 0) {

        // Set flash message
        $this->session->set_flashdata(
            'ermsg',
            'This route exists in Vehicle Routes. Please remove it first.'
        );

        redirect('admin/route/index');
        return;
    }

    // Delete route
    $this->route_model->remove($id);

    redirect('admin/route/index');
}
//end

    public function studenttransportdetails() {

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'reports/studenttransportdetails');
        
        $data['title'] = 'Student Hostel Details';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $carray = array();

        if (!empty($data["classlist"])) {
            
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $listroute = $this->route_model->listroute();
        $data['listroute'] = $listroute;

        $listvehicle = $this->route_model->listvehicles();
        $data['listvehicle'] = $listvehicle;

        $section_id = $this->input->post("section_id");
        $class_id = $this->input->post("class_id");
        $route_title = $this->input->post("route_title");
        $vehicle_no = $this->input->post("vehicle_no");
        
        //$this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
  
        if (isset($_POST["search"])) {

            $details = $this->route_model->searchTransportDetails($section_id, $class_id, $route_title, $vehicle_no);
            
        } else {

            $details = $this->route_model->searchTransportDetails($carray);
        }

        $data["resultlist"] = $details;

        $data['sch_setting'] = $this->sch_setting_detail;
        
        $this->load->view("layout/header", $data);
        $this->load->view("admin/route/studentroutedetails", $data);
        $this->load->view("layout/footer", $data);
    }

    public function search_student_transport_details()
    {

        $class_id    = $this->input->post('class_id');
        $section_id  = $this->input->post('section_id');
        $route_title = $this->input->post('route_title');
        $vehicle_no  = $this->input->post('vehicle_no');

        /*$search_results = $this->route_model->search_Transport_Details($section_id, $class_id, $route_title, $vehicle_no);

        print_r($search_results);exit();

        //header('Content-Type: application/json');

        $data["resultlist"]  = $search_results;*/

        $data['sch_setting'] = $this->sch_setting_detail;

        $data['section_id']  = $section_id ?? '';
        $data['class_id']    = $class_id ?? '';
        $data['is_route_title'] = $route_title ?? '';
        $data['vehicle_no']  = $vehicle_no ?? '';

        //echo json_encode($data);exit();
        
        $this->load->view("admin/route/search_transport_details_render", $data);
        
    }
    
    public function getusertransfer() {
            $sql="SELECT fee_groups_feetype.student_id,fee_groups.name ,fee_groups.description FROM `fee_groups` join fee_session_groups on fee_session_groups.fee_groups_id = fee_groups.id join fee_groups_feetype on fee_session_groups.id=fee_groups_feetype.fee_session_group_id WHERE fee_groups_feetype.transport = 1 and fee_groups_feetype.session_id =17 group by student_id;";
         $querys = $this->db->query($sql);
        $fee_groups=$querys->result_array();
        echo '<pre>';print_r($fee_groups);die;
    }

}

?>
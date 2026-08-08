<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Hostelroom extends Admin_Controller {

    private $sch_current_session = "";

    function __construct() {
        parent::__construct();

        $this->load->library('Customlib');
        $this->load->model("classteacher_model");
         $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->sch_current_session = $this->setting_model->getCurrentSession();

    }

    public function index() {
        if (!$this->rbac->hasPrivilege('hostel_rooms', 'can_view')) {
            access_denied();
        }
        $roomtypelist = $this->roomtype_model->get();
        $data['roomtypelist'] = $roomtypelist;
        $hostellist = $this->hostel_model->get();
        $data['hostellist'] = $hostellist;
        $this->session->set_userdata('top_menu', 'Hostel');
        $this->session->set_userdata('sub_menu', 'hostelroom/index');
        $hostelroomlist = $this->hostelroom_model->lists();
        $data['hostelroomlist'] = $hostelroomlist;
        $this->load->view('layout/header');
        $this->load->view('admin/hostelroom/create', $data);
        $this->load->view('layout/footer');
    }

    function create() {
        if (!$this->rbac->hasPrivilege('hostel_rooms', 'can_add')) {
            access_denied();
        }
        $roomtypelist = $this->roomtype_model->get();
        $data['roomtypelist'] = $roomtypelist;
        $hostellist = $this->hostel_model->get();
        $data['hostellist'] = $hostellist;
        $data['title'] = 'Add Library';
        $hostelroomlist = $this->hostelroom_model->lists();
        $data['hostelroomlist'] = $hostelroomlist;
        $this->form_validation->set_rules('hostel_id', $this->lang->line('hostel'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('room_type_id', $this->lang->line('room_type'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('room_no', $this->lang->line('room_no'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('no_of_bed', $this->lang->line('no_of_bed'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('cost_per_bed', $this->lang->line('cost_per_bed'), 'trim|required|xss_clean');
        $hostellist = $this->hostel_model->get();
        $data['hostellist'] = $hostellist;
        $roomtypelist = $this->roomtype_model->get();
        $data['roomtypelist'] = $roomtypelist;
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header');
            $this->load->view('admin/hostelroom/create', $data);
            $this->load->view('layout/footer');
        } else {
            /*
            $datas = array(
                'type' => $this->input->post('room_no'),
                'code' => $this->input->post('room_no'),
                'description' => $this->input->post('cost_per_bed'),
            );
            $fee_type_id=$this->feetype_model->add($datas);
            
           
            
            foreach(MONTH_LIST as $month){

                $querys = $this->db->query("INSERT INTO `fee_groups` (`name`, `is_system`, `description`, `is_active`, `created_at`) VALUES ( '".$month.' '.$this->input->post('room_no')."', '0', '".$this->input->post('room_no')."', 'no', current_timestamp());");
               $querys = $this->db->query("SELECT  * from fee_groups where name='".$month.' '.$this->input->post('room_no')."' ORDER BY `id` DESC ");
           $fee_groups=$querys->row_array();
           
               $date = new DateTime('now');
               $date->modify('last day of this month');
               
                           $insert_array = array(
                   'fee_groups_id' => $fee_groups['id'],
                   'feetype_id' => $fee_type_id,
                   'amount' => $this->input->post('cost_per_bed'),
                   'due_date' => $this->customlib->dateFormatToYYYYMMDD($date->format('d-m-Y')),
                   'session_id' => $this->setting_model->getCurrentSession(),
                   'fine_type' => 'none',
                   'fine_percentage' =>0,
                   'fine_amount' =>  $this->input->post('cost_per_bed'),
               ); 
   
               $feegroup_result = $this->feesessiongroup_model->add($insert_array);
            
            }
            */
            $fee_type_id=0;
            $data = array(
                  'fee_type_id' => $fee_type_id,
                'hostel_id' => $this->input->post('hostel_id'),
                'room_type_id' => $this->input->post('room_type_id'),
                'room_no' => $this->input->post('room_no'),
                'no_of_bed' => $this->input->post('no_of_bed'),
                'cost_per_bed' => $this->input->post('cost_per_bed'),
                'description' => $this->input->post('description'),
                'session_id' => $this->sch_current_session,

            );
            $this->hostelroom_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/hostelroom/index');
        }
    }

    function getRoom() {
        $hosel_id = $this->input->get('hostel_id');
        $data = $this->hostelroom_model->getRoomByHoselID($hosel_id);
        echo json_encode($data);
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('hostel_rooms', 'can_edit')) {
            access_denied();
        }
        $data['title'] = 'Add Hostel';
        $data['id'] = $id;
        $hostellist = $this->hostel_model->get();
        $data['hostellist'] = $hostellist;
        $roomtypelist = $this->roomtype_model->get();
        $data['roomtypelist'] = $roomtypelist;
        $hostelroom = $this->hostelroom_model->get($id);
        $data['hostelroom'] = $hostelroom;
        $hostelroomlist = $this->hostelroom_model->lists();
        $data['hostelroomlist'] = $hostelroomlist;
        $this->form_validation->set_rules('hostel_id', $this->lang->line('hostel'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('room_type_id', $this->lang->line('room_type'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('room_no', $this->lang->line('room_no'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('no_of_bed', $this->lang->line('no_of_bed'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('cost_per_bed', $this->lang->line('cost_per_bed'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header');
            $this->load->view('admin/hostelroom/edit', $data);
            $this->load->view('layout/footer');
        } else {
            $data = array(
                'id' => $this->input->post('id'),
                'hostel_id' => $this->input->post('hostel_id'),
                'room_type_id' => $this->input->post('room_type_id'),
                'room_no' => $this->input->post('room_no'),
                'no_of_bed' => $this->input->post('no_of_bed'),
                'cost_per_bed' => $this->input->post('cost_per_bed'),
                'description' => $this->input->post('description'),
                'session_id' => $this->sch_current_session,
                
            );
            $this->hostelroom_model->add($data);
            
            /*
             $querys = $this->db->query("SELECT  * from fee_groups where id='".$hostelroom['fee_type_id']."' ");
        $fee_groups=$querys->row_array();

            $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id='".$hostelroom['fee_type_id']."' ");
        $fee_group=$querys->row_array();
             
             $querys = $this->db->query("update  `fee_groups`  set `name`= '".$this->input->post('room_no')."'  where id='".$fee_group['fee_groups_id']."'");

             
            $querys = $this->db->query("SELECT  * from fee_groups_feetype where fee_groups_id='".$fee_groups['fee_groups_id']."' and  feetype_id='".$hostelroom['fee_type_id']."' ");
        $fee_group_type=$querys->row_array();
        
            
                        $insert_array = array(
                'id' => $fee_group_type['id'],
                'fee_groups_id' => $fee_groups['id'],
                'feetype_id' => $fee_type_id,
                'amount' => $this->input->post('cost_per_bed'),
                'fine_type' => 'none',
                'fine_percentage' =>0,
                'fine_amount' =>  $this->input->post('cost_per_bed'),
            );
                        
 

            $feegroup_result = $this->feesessiongroup_model->add($insert_array);
            
             $datas = array(
                'id' =>$editroute['fee_type_id'],
                'type' => $this->input->post('room_no'),
                'code' => $this->input->post('room_no'),
                'description' => $this->input->post('cost_per_bed'),
            );
            $this->feetype_model->add($datas);
            */
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/hostelroom/index');
        }
    }

    function delete($id) {
        if (!$this->rbac->hasPrivilege('hostel_rooms', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
          $hostelroom = $this->hostelroom_model->get($id);

                  //added on 23/02/26

            $query = $this->db->where('hostel_room_id', $id)
                      ->limit(1)
                      ->get('students');

    if ($query->num_rows() > 0) {

        // Set flash message
        $this->session->set_flashdata(
            'ermsg',
            'This romm is assigned to some students. Please remove them first.'
        );

        redirect('admin/hostelroom/index');
        return;
    }

    //end
          /*
       $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id='".$hostelroom['fee_type_id']."' ");
        $fee_groups=$querys->result_array();
    
        foreach($fee_groups as $fee_group){
            
          $this->feegroup_model->remove($fee_group['fee_groups_id']);
            
          $this->feegrouptype_model->remove($fee_group['id']);
        }
          $this->feetype_model->remove($hostelroom['fee_type_id']);
        */
        
        $this->hostelroom_model->remove($id);
        redirect('admin/hostelroom/index');
    }

    function studenthosteldetails() {

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'reports/studenthosteldetails');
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


        $hostellist = $this->hostel_model->get();
        $data['hostellist'] = $hostellist;
        $section_id = $this->input->post("section_id");
        $class_id = $this->input->post("class_id");
        $hostel_name = $this->input->post("hostel_name");

     //   $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
      //  $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

//        if ($this->form_validation->run() == FALSE) {
  if (empty($_POST['class_id'])) {

            $details = $this->hostelroom_model->studentHostelDetails($carray);
            $data["resultlist"] = $details;
        } else {

            $details = $this->hostelroom_model->searchHostelDetails($section_id, $class_id, $hostel_name);
            $data["resultlist"] = $details;
        }
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view("layout/header", $data);
        $this->load->view("admin/hostelroom/studenthosteldetails", $data);
        $this->load->view("layout/footer", $data);
    }

} 

?>
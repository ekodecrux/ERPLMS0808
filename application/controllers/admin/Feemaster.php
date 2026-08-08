<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feemaster extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    function index() {

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['title'] = 'Feemaster List';
        $feegroup = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup;
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;
 
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup();
        $data['feemasterList'] = $feegroup_result;

        $this->form_validation->set_rules('feetype_id', $this->lang->line('feetype'), 'required');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|numeric');

        $this->form_validation->set_rules(
            'fee_groups_id', $this->lang->line('feegroup'), array('required',
                array('check_exists', array($this->feesessiongroup_model, 'valid_check_exists'))
            )
        );

        if(isset($_POST['account_type'] ) && $_POST['account_type'] =='fix'){
            
            $this->form_validation->set_rules('fine_amount', $this->lang->line('fine') . " " . $this->lang->line('amount'), 'required|numeric');
            $this->form_validation->set_rules('due_date', $this->lang->line('due_date'), 'trim|required|xss_clean');

        }elseif(isset($_POST['account_type']) && ($_POST['account_type']=='percentage')){
            
            $this->form_validation->set_rules('fine_percentage', $this->lang->line('percentage'), 'required|numeric');
            $this->form_validation->set_rules('fine_amount', $this->lang->line('fine') . " " . $this->lang->line('amount'), 'required|numeric');
             $this->form_validation->set_rules('due_date', $this->lang->line('due_date'), 'trim|required|xss_clean');
        }

        if ($this->form_validation->run() == FALSE) { 
            
        } else {


            $insert_array = array(
                'fee_groups_id' => $this->input->post('fee_groups_id'),
                'feetype_id' => $this->input->post('feetype_id'),
                'amount' => $this->input->post('amount'),
                'due_date' => !empty($this->input->post('due_date'))
    ? DateTime::createFromFormat('d/m/Y', $this->input->post('due_date'))->format('Y-m-d')
    : '1970-01-01',
                'session_id' => $this->setting_model->getCurrentSession(),
                'fine_type' => $this->input->post('account_type'),
                'fine_percentage' => $this->input->post('fine_percentage'),
                'fine_amount' => $this->input->post('fine_amount'),
            ); 

            $feegroup_result = $this->feesessiongroup_model->add($insert_array);
            
        $this->db->where('fee_groups.name like "Transport%"');
        $this->db->where('feetype.id',$this->input->post('feetype_id'));

        $this->db->join("fee_groups", " `fee_groups`.`id`=fee_groups_feetype.fee_groups_id   ");
        $this->db->join("feetype", " `feetype`.`id`=fee_groups_feetype.feetype_id   ");

        
        $querys = $this->db->select(' * ')->get("fee_groups_feetype");

        $querys=$querys->result_array();
//        echo '<pre.>';print_r($querys);die;
        if(count($querys)>0){
            
            //    $querys = $this->db->query("SELECT  * from feetype where id='".$this->input->post('feetype_id')."' ");
             //   $fee_groups=$querys->row_array();
     
                $data = array(
                       'fee_type_id' => $this->input->post('feetype_id'),
                       'route_title' =>$querys[0]['type'],
                       'no_of_vehicle' =>0,
                       'fare' =>$this->input->post('amount')
                   );
                   $this->route_model->add($data);
        }
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/feemaster/index');
        }
 
        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feemasterList', $data);
        $this->load->view('layout/footer', $data);
    }

    function delete($id) {
        if (!$this->rbac->hasPrivilege('fees_master', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
        
         
              $querys = $this->db->query("SELECT  * from fee_groups_feetype where id='".$id."' ");
        $fee_group=$querys->row_array();

               //added on 23/02/26


if (!empty($fee_group)) {

    $exists = $this->db->where(
            'fee_session_group_id', $fee_group['fee_session_group_id'])
        ->count_all_results('student_fees_master');

    if ($exists > 0) {

        $this->session->set_flashdata(
            'ermsg',
            'This fee master is assigned to some students. Please unassign them first.'
        );

        redirect('admin/feemaster');
        return;
    }
}

//end
          

        $this->route_model->remove($fee_group['fee_groups_id']);
        
        $this->feegrouptype_model->remove($id);
        redirect('admin/feemaster/index');
    }

    function deletegrp($id) {
        $data['title'] = 'Fees Master List';

          //added on 23/02/26


    $exists = $this->db->where( 'fee_session_group_id', $id)
        ->count_all_results('student_fees_master');

    if ($exists > 0) {

        $this->session->set_flashdata(
            'ermsg',
            'This fee master is assigned to some students. Please unassign them first.'
        );

        redirect('admin/feemaster');
        return;
    }


//end

        $this->feesessiongroup_model->remove($id);
        redirect('admin/feemaster');
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('fees_master', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['id'] = $id;
        $feegroup_type = $this->feegrouptype_model->get($id);
        $data['feegroup_type'] = $feegroup_type;
        $feegroup = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup;
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup();
        $data['feemasterList'] = $feegroup_result;
        $this->form_validation->set_rules('feetype_id', $this->lang->line('feetype'), 'required');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required');
        $this->form_validation->set_rules(
                'fee_groups_id', $this->lang->line('feegroup'), array(
            'required',
            array('check_exists', array($this->feesessiongroup_model, 'valid_check_exists'))
                )
        );

        if(isset($_POST['account_type'] ) && $_POST['account_type'] =='fix'){
            $this->form_validation->set_rules('fine_amount', $this->lang->line('fine') . " " . $this->lang->line('amount'), 'required|numeric');
            $this->form_validation->set_rules('due_date', $this->lang->line('due_date'), 'trim|required|xss_clean');

        }elseif(isset($_POST['account_type']) && ($_POST['account_type']=='percentage')){
            $this->form_validation->set_rules('fine_percentage', $this->lang->line('percentage'), 'required|numeric');
            $this->form_validation->set_rules('fine_amount', $this->lang->line('fine') . " " . $this->lang->line('amount'), 'required|numeric');
             $this->form_validation->set_rules('due_date', $this->lang->line('due_date'), 'trim|required|xss_clean');
        }
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feemaster/feemasterEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $insert_array = array(
                'id' => $this->input->post('id'),
                'feetype_id' => $this->input->post('feetype_id'),
                'due_date' => !empty($this->input->post('due_date'))
    ? DateTime::createFromFormat('d/m/Y', $this->input->post('due_date'))->format('Y-m-d')
    : '1970-01-01',
                'amount' => $this->input->post('amount'),
                'fine_type' => $this->input->post('account_type'),
                'fine_percentage' => $this->input->post('fine_percentage'),
                'fine_amount' => $this->input->post('fine_amount'),
            );
            
            $feegroup_result = $this->feegrouptype_model->add($insert_array);
            
             $querys = $this->db->query("SELECT  * from feetype where id='".$this->input->post('feetype_id')."' ");
                $fee_groups=$querys->row_array();
        
                $data = array(
                       'id' => $fee_groups['id'],
                       'fee_type_id' => $this->input->post('feetype_id'),
                       'route_title' =>$fee_groups['type'],
                       'no_of_vehicle' =>0,
                       'fare' =>$this->input->post('amount')
                   );
                   $this->route_model->add($data);
                   

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/feemaster/index');
        }
    }

    function assign($id) {
        if (!$this->rbac->hasPrivilege('fees_group_assign', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['id'] = $id;
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup($id);
        $data['feegroupList'] = $feegroup_result;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting'] = $this->sch_setting_detail;

        $genderList = $this->customlib->getGender();
        $data['genderList'] = $genderList;
        $RTEstatusList = $this->customlib->getRteStatus();
        $data['RTEstatusList'] = $RTEstatusList;

        $category = $this->category_model->get();
        $data['categorylist'] = $category;


        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $data['category_id'] = $this->input->post('category_id');
            $data['gender'] = $this->input->post('gender');
            $data['rte_status'] = $this->input->post('rte');
            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');

            $resultlist = $this->studentfeemaster_model->searchAssignFeeByClassSection($data['class_id'], $data['section_id'], $id, $data['category_id'], $data['gender'], $data['rte_status']);

              //added on 23/02/26
      foreach ($resultlist as $key => $student) {

    // Get student_session_id correctly
    $student_session_id = $student['student_session_id'];

    $fee_master = $this->db
        ->where('student_session_id', $student_session_id)
        ->where('fee_session_group_id', $id)
        ->get('student_fees_master')
        ->row_array(); // important

    if ($fee_master) {

        $deposit_exists = $this->db
            ->where('student_fees_master_id', $fee_master['id'])
            ->limit(1)
            ->get('student_fees_deposite')
            ->num_rows();

        $resultlist[$key]['paid'] = $deposit_exists > 0 ? 1 : 0;

    } else {
        $resultlist[$key]['paid'] = 0;
    }
}

    //end

            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/assign', $data);
        $this->load->view('layout/footer', $data);
    }

}

?>
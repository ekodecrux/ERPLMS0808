<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class FeeGroup extends Admin_Controller {
    private $sch_current_session = "";

    function __construct() {
        parent::__construct();
        $this->sch_current_session = $this->setting_model->getCurrentSession();


    }

    function index() {
        if (!$this->rbac->hasPrivilege('fees_group', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feegroup');
        $data['title'] = 'Add FeeGroup';
        $data['title_list'] = 'Recent FeeGroups';

        $this->form_validation->set_rules(
                'name', $this->lang->line('name'), array(
            'required',
            array('check_exists', array($this->feegroup_model, 'check_exists'))
                )
        );
        if ($this->form_validation->run() == FALSE) {
            
        } else {
            $data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'is_tuitionfee' => $this->input->post('is_tuitionfee'),
                'session_id' => $this->sch_current_session,

            );
           
            $this->feegroup_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/feegroup/index');
        }
        $feegroup_result = $this->feegroup_model->getnotransport();
        $data['feegroupList'] = $feegroup_result;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feegroup/feegroupList', $data);
        $this->load->view('layout/footer', $data);
    }
    
    function delete($id) {
        if (!$this->rbac->hasPrivilege('fees_group', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';

         //added on 23/02/26
         $query = $this->db->where('fee_groups_id', $id)
                      ->get('fee_groups_feetype');

    if ($query->num_rows() > 0) {

        // Set flash message
        $this->session->set_flashdata(
            'ermsg',
            'This Fee Group is assigned in Fee Master. Please remove from there first.'
        );

        redirect('admin/feegroup/index');
        return;
    }
        //end

        $this->feegroup_model->remove($id);
        redirect('admin/feegroup/index');
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('fees_group', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feegroup');
        $data['id'] = $id;
        $feegroup = $this->feegroup_model->get($id);
        $data['feegroup'] = $feegroup;
        $feegroup_result = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup_result;
        $this->form_validation->set_rules(
                'name', $this->lang->line('name'), array(
            'required',
            array('check_exists', array($this->feegroup_model, 'check_exists'))
                )
        );

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feegroup/feegroupEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'session_id' => $this->sch_current_session,

            );
            $this->feegroup_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/feegroup/index');
        }
    }

    function challan(){
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feegroup');
        $data['title'] = 'Add FeeGroup';
        $data['title_list'] = 'Recent FeeGroups';

        $feegroup = $this->feegroup_model->getnotransport();
        $data['feegroupList'] = $feegroup;
        $this->form_validation->set_rules('fee_groups_id', $this->lang->line('Fee Group '), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('fee_type_id', $this->lang->line('Fee Type '), 'trim|required|xss_clean');
       
        

        if ($this->form_validation->run() == false) {
            
        } else{
             $f_id = $_POST['fee_session_group_id'];
          //   $types = $_POST['types'];
              $s = implode("," ,$_POST['fee_type_id']);
                 $s = "(".$s.")";
                 
             $data['f_id'] = $f_id;
             $data['types'] = $s;
             $data['fee_groups_id'] = $_POST['fee_groups_id'];
           // $k= substr($types, 0, -2).")";


            $data['studentList'] = $this->studentfee_model->getstudentpaidfees($f_id,$s);
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feegroup/challan', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getfees_type()
    {
        $f_id  = $_POST['f_id'];
        $where  = array('fee_groups_id' => $f_id , 'session_id' => $this->sch_current_session   );
        $q = $this->db->get_where('fee_session_groups',$where);
        $g_session_id = $q->row_array();
        $feegroup_result = $this->feesessiongroup_model->getfeeTypeByGroup($f_id,$g_session_id['id']);
        //echo $this->db->last_query();
        $data = $feegroup_result;
        echo json_encode($data);
    }

    public function print_challan(){
      
        $this->form_validation->set_rules('fee_session_group_id', $this->lang->line('Fee Group '), 'trim|required|xss_clean');
        $this->form_validation->set_rules('types', $this->lang->line('Fee Type '), 'trim|required|xss_clean');
        $this->form_validation->set_rules('student_session_id', $this->lang->line('Fee Type '), 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == false) {

                $feegroup = $this->feegroup_model->get();
                $data['feegroupList'] = $feegroup;
                $s = implode("," ,$_POST['student_session_id']);
                 $s = "(".$s.")";
                 $types = $_POST['types'];
                  $f_id = $_POST['fee_session_group_id'];
                     $type = str_replace(")","",str_replace("(","",$_POST['types']));
                
          //       $k= substr($types, 0, -2).")";
            $data['studentList'] = $this->studentfee_model->getchallan($f_id,$types,$s);
            $data['session'] = $this->setting_model->getCurrentSessionName(); 


            $where  = array('id' => $_POST['fee_session_group_id']);
            $q = $this->db->get_where('fee_session_groups',$where);
            $g_session_id = $q->row_array();
            $feegroup_result = $this->feesessiongroup_model->getfeeTypeByGroup(null,$g_session_id['id'],$type);
            $data['fees_installments'] = $feegroup_result;
            $feegroup = $this->feegroup_model->getnotransport($_POST['fee_session_group_id']);
            $data['fee'] = $feegroup['name'];

            $this->db->where('is_default', 1); // Replace 'column_name' with the column you want to check
            $query = $this->db->get('banks');

            $data['default_bank'] = $query->row();

            $challan_page =  $this->load->view('admin/feegroup/print_challan', $data,true);

            $array = array('status' => '1', 'error' => '', 'page' => $challan_page);
            $a  = array( 'mode' => 'utf-8','format' => 'A3-L','orientation' => 'L');

            $mpdf = new \Mpdf\Mpdf($a);                                   
            $mpdf->WriteHTML($challan_page);
            $mpdf->Output();
        } 
    }

}

?>
<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feetype extends Admin_Controller {

    private $sch_current_session = "";
    function __construct() {
        parent::__construct();
        $this->sch_current_session = $this->setting_model->getCurrentSession();

    }

    function index() {
        
        if (!$this->rbac->hasPrivilege('fees_type', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'feetype/index');
        $data['title'] = 'Add Feetype';
        $data['title_list'] = 'Recent FeeType';

        $this->form_validation->set_rules('name', $this->lang->line('name'), 'required');
        $this->form_validation->set_rules('code', $this->lang->line('code'), 'required');

        /*$this->form_validation->set_rules(
            'code', $this->lang->line('code'), array('required',
                array('check_exists', array($this->feetype_model, 'check_exists'))
            )
        );*/
        
        
        if ($this->form_validation->run() == FALSE) {
            
        } else {
            
            $data = array(
                'type' => $this->input->post('name'),
                'code' => $this->input->post('code'),
                'description' => $this->input->post('description'),
                'is_tuitionfee' => $this->input->post('is_tuitionfee'),
                'session_id' => $this->sch_current_session ,
            );
            
            $this->feetype_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            
            redirect('admin/feetype/index');
        }
        
        $feegroup_result = $this->feetype_model->getnontransport();
        $data['feetypeList'] = $feegroup_result;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feetype/feetypeList', $data);
        $this->load->view('layout/footer', $data);
    }

    function delete($id) {
        if (!$this->rbac->hasPrivilege('fees_type', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';

          //added on 23/02/26
         $query = $this->db->where('feetype_id', $id)
                      ->where('session_id', $this->sch_current_session)
                      ->get('fee_groups_feetype');

    if ($query->num_rows() > 0) {

        // Set flash message
        $this->session->set_flashdata(
            'ermsg',
            'This feetype is assigned to some Fee Groups. Please remove from there first.'
        );

        redirect('admin/feetype/index');
        return;
    }

        //end

        $this->feetype_model->remove($id);
        redirect('admin/feetype/index');
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('fees_type', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'feetype/index');
        $data['id'] = $id;
        $feetype = $this->feetype_model->get($id);
        $data['feetype'] = $feetype;
        $feegroup_result = $this->feetype_model->get();
        $data['feetypeList'] = $feegroup_result;
        $this->form_validation->set_rules(
                'name', $this->lang->line('name'), array(
            'required',
            array('check_exists', array($this->feetype_model, 'check_exists'))
                )
        );
        $this->form_validation->set_rules('code', $this->lang->line('code'), 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feetype/feetypeEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'type' => $this->input->post('name'),
                'code' => $this->input->post('code'),
                'description' => $this->input->post('description'),
                'session_id' => $this->sch_current_session ,
                
            );
            $this->feetype_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/feetype/index');
        }
    }

}

?>
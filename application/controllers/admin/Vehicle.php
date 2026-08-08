<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Vehicle extends Admin_Controller {

    private $sch_current_session = "";

    function __construct() {

        parent::__construct();
        $this->sch_current_session = $this->setting_model->getCurrentSession();

        $this->load->model("vehicle_model");
        $this->load->model("vehroute_model");

    }

    public function index() {


        if (!$this->rbac->hasPrivilege('vehicle', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Transport');
        $this->session->set_userdata('sub_menu', 'vehicle/index');

        $data['title'] = 'Add Vehicle';
        $listVehicle = $this->vehicle_model->get();
        $data['listVehicle'] = $listVehicle;

        $data['drivers'] = $this->vehicle_model->get_drivers();


        #echo "<pre>";print_r($data['drivers']);exit;
        #echo "<pre>";print_r( $this->db->last_query() );exit;
        
        $this->form_validation->set_rules('vehicle_no', $this->lang->line('vehicle_no'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {

            $this->load->view('layout/header');
            $this->load->view('admin/vehicle/index', $data);
            $this->load->view('layout/footer');
        
        } else {
            
            $manufacture_year = $this->input->post('manufacture_year');

            $data = array(
                'vehicle_no'     => $this->input->post('vehicle_no'),
                'staff_id'       => $this->input->post('driver_id'),
                'vehicle_model'  => $this->input->post('vehicle_model'),
                'driver_name'    => $this->input->post('driver_name'),
                'driver_licence' => $this->input->post('driver_licence'),
                'driver_contact' => $this->input->post('driver_contact'),
                'note'           => $this->input->post('note'),
                'session_id'     => $this->sch_current_session,

            );

            ($manufacture_year != "") ? $data['manufacture_year'] = $manufacture_year : '';
            
            $this->vehicle_model->add($data);

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');

            redirect('admin/vehicle/index',$data);
        }
    }

    public function edit($id) {

        if (!$this->rbac->hasPrivilege('vehicle', 'can_edit')) {
            access_denied();
        }

        $data['title'] = 'Add Vehicle';
        $data['id'] = $id;
        $editvehicle = $this->vehicle_model->get($id);

        $data['editvehicle'] = $editvehicle;
        $listVehicle = $this->vehicle_model->get();
        $data['listVehicle'] = $listVehicle;
        $data['drivers'] = $this->vehicle_model->get_drivers();

        $this->form_validation->set_rules('vehicle_no', $this->lang->line('vehicle_no'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {

            $this->load->view('layout/header');
            $this->load->view('admin/vehicle/edit', $data);
            $this->load->view('layout/footer');
        
        } else {

            $manufacture_year = $this->input->post('manufacture_year');
            
            $data = array(
                'id' => $this->input->post('id'),
                'vehicle_no' => $this->input->post('vehicle_no'),
                'vehicle_model' => $this->input->post('vehicle_model'),
                'staff_id' => $this->input->post('driver_id'),
                'driver_name' => $this->input->post('driver_name'),
                'driver_licence' => $this->input->post('driver_licence'),
                'driver_contact' => $this->input->post('driver_contact'),
                'note' => $this->input->post('note'),
                'session_id' => $this->sch_current_session ,
                
            );

            ($manufacture_year != "") ? $data['manufacture_year'] = $manufacture_year : '';
            $this->vehicle_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/vehicle/index');
        }
    }

    public function map($id){

        $data['title'] = 'Drivers locations';
        $data['id'] = $id;

        $this->load->view('layout/header');
        $this->load->view('admin/vehicle/maps', $data);
        $this->load->view('layout/footer');
    }

    public function history($id){

        $data['title'] = 'Driver Logs';
        $data['id'] = $id;

        $this->load->view('layout/header');
        $this->load->view('admin/vehicle/history', $data);
        $this->load->view('layout/footer');
    }

    //added on 23/02/26

    // function delete($id) {

    //     if (!$this->rbac->hasPrivilege('vehicle', 'can_delete')) {
    //         access_denied();
    //     }
    //     $data['title'] = 'Fees Master List';
    //     $this->vehicle_model->remove($id);
    //     redirect('admin/vehicle/index');
    // }

    function delete($id) {

        if (!$this->rbac->hasPrivilege('vehicle', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';

          // Check if route exists in vehicle_routes
    $query = $this->db->where('vehicle_id', $id)
                      ->where('session_id', $this->sch_current_session)
                      ->limit(1)
                      ->get('vehicle_routes');

    if ($query->num_rows() > 0) {

        // Set flash message
        $this->session->set_flashdata(
            'ermsg',
            'This vehicle exists in Vehicle Routes. Please remove it first.'
        );

        redirect('admin/vehicle/index');
        return;
    }

        $this->vehicle_model->remove($id);
        redirect('admin/vehicle/index');
    }
//end

    public function driver(){

        if (!$this->rbac->hasPrivilege('driver', 'can_view')) {
            
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Transport');
        $this->session->set_userdata('sub_menu', 'vehicle/index');
        
        $data['title'] = 'Driver List';
        $data['vehicle_list'] = $this->vehicle_model->getVehicles();

        $data['get_drivers'] = $this->vehroute_model->get();


        $data['drivers'] = $this->vehicle_model->get_drivers();

        $this->load->view('layout/header');
        $this->load->view('admin/vehicle/drivers', $data);
        $this->load->view('layout/footer');
    }

}

?>
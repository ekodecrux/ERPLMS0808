<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Vehroute extends Admin_Controller {

    private $sch_current_session = "";

    function __construct() {
        
        parent::__construct();
        $this->sch_current_session = $this->setting_model->getCurrentSession();
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    public function generate_transport_pass(){
        if (!$this->rbac->hasPrivilege('generate_id_card', 'can_view')) {
            access_denied();
        }
                $this->session->set_userdata('top_menu', 'Transport');

        $this->session->set_userdata('sub_menu', 'admin/vehroute/generate_transport_pass');
        $idcardlist         = $this->Generateidcard_model->getstudentidcard();
        $data['idcardlist'] = $idcardlist;
        $class              = $this->class_model->get();
        $data['classlist']  = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/certificate/generate_transport_pass', $data);
        $this->load->view('layout/footer', $data);
    }

    public function generate_transport_pass_action(){
        
        $this->session->set_userdata('top_menu', 'Transport');

        $this->session->set_userdata('sub_menu', 'admin/vehroute/generate_transport_pass');

        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $idcardlist              = $this->Generateidcard_model->getstudentidcard();
        $data['idcardlist']      = $idcardlist;
        $button                  = $this->input->post('search');

        if ($this->input->server('REQUEST_METHOD') == "GET") {
            
            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/generate_transport_pass', $data);
            $this->load->view('layout/footer', $data);
        
        } else {
            
            $class   = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search  = $this->input->post('search');
            
            if (isset($search)) {
                
                $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

                if ($this->form_validation->run() == false) {

                } else {
                    
                    $data['searchby']     = "filter";
                    $data['class_id']     = $this->input->post('class_id');
                    $data['section_id']   = $this->input->post('section_id');
                    $resultlist           = $this->student_model->searchByClassSection_with_vhroute($class, $section);
                    $data['resultlist']   = $resultlist;
                    $title                = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                    $data['title']        = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                }
            }

            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/generate_transport_pass', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function generate($student, $class)
    {

        $this->load->view('admin/certificate/student_trasport_pass', $data);
    }

    // public function generatemultiple(){

    //     $studentid           = $this->input->post('data');
    //     $student_array       = json_decode($studentid);
    //     $class               = $this->input->post('class_id');
    //     $data                = array();
    //     $results             = array();
    //     $std_arr             = array();
    //     $data['sch_setting'] = $this->setting_model->get();

    //     $c = $this->db->get_where('classes',['id'=> $class]);
    //     $class = $c->row_array();
    //     $data['class'] = $class;


    //     $c1 = $this->db->get_where('sections',['id'=> $this->input->post('section_id')]);
    //     $sec = $c1->row_array();
    //     $data['section'] = $sec;


    //     $data['session'] = $this->sch_current_session;
        
    //     foreach ($student_array as $key => $value) {
            
    //         $std_arr[] = $value->student_id;
    //     }

    //     /* generate trasport pass */

    //     $this->db->select('students.*')->from('students');
        
    //     $this->db->join('student_session', 'student_session.student_id = students.id');
    //     $this->db->join('classes', 'student_session.class_id = classes.id');
    //     $this->db->join('sections', 'sections.id = student_session.section_id');
    //     $this->db->join('categories', 'students.category_id = categories.id', 'left');
       
    //     $this->db->join('userresults_log', 'students.id = userresults_log.userid', 'left');

    //     //$this->db->where('student_session.session_id', $this->current_session);
    //     $this->db->where_in('students.id', $std_arr);
    //     $this->db->where('students.vehroute_id != ',"0");

    //     $this->db->where('students.is_active', "yes");

    //     $this->db->order_by('students.firstname','asc');
    //     $this->db->group_by('students.admission_no');

    //     $query = $this->db->get();

    //     $students = $query->result_array();


    //     //echo '<pre>';print_r( $students );exit('STUDENT_TRANSPORT_PASS');

    //     /* generate trasnport pass */

    //     /*

    //     $this->db->select('students.*');
    //     $this->db->from('students');
    //     $this->db->join('vehicle_routes', 'students.vehroute_id = vehicle_routes.route_id');
    //     $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id');
    //     $this->db->where_in('students.id', $std_arr);

    //     $query = $this->db->get();
    //     $result = $query->result_array();

    //     */

    //     //$ids = implode(',', $std_arr);
    //     // $q = "select students.*, transport_route.route_title from students,vehicle_routes,transport_route where students.vehroute_id = vehicle_routes.id and vehicle_routes.route_id = transport_route.id and students.id IN ($ids) ";
    //     // $d = $this->db->query($q);
    //     // $p = $d->result_array();

    //     $data['students']        = $students;
    //     $data['sch_settingdata'] = $this->sch_setting_detail;
    //     $data['valid_upto']      = $this->input->post('valid_upto');

    //     //echo '<pre>';print_r($data);exit('CARD');

    //     $id_cards = $this->load->view('admin/certificate/generatemultiple_transport_pass', $data, true);
    //     echo $id_cards;
    // }

    public function generatemultiple()
{
    $studentid = $this->input->post('data');
    $student_array = json_decode($studentid);

    if (empty($student_array)) {
        echo "No Record Selected";
        exit;
    }

    $class_id   = $this->input->post('class_id');
    $section_id = $this->input->post('section_id');

    $data = array();
    $std_arr = array();

    foreach ($student_array as $value) {
        if (isset($value->student_id)) {
            $std_arr[] = $value->student_id;
        }
    }

    if (empty($std_arr)) {
        echo "No Record Selected";
        exit;
    }

    $data['sch_setting'] = $this->setting_model->get();

    $data['class'] = $this->db->get_where('classes', array('id'=>$class_id))->row_array();
    $data['section'] = $this->db->get_where('sections', array('id'=>$section_id))->row_array();

    $this->db->select("
        students.*,
        classes.class,
        sections.section,

        student_session.vehroute_id as ss_route,
        student_session.pickup_point_id,

        transport_route.route_title,
        pickup_point.name as pickup_name
    ");

    $this->db->from('students');

    $this->db->join('student_session', 'student_session.student_id = students.id', 'left');
    $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
    $this->db->join('sections', 'sections.id = student_session.section_id', 'left');

    $this->db->join('transport_route', 'transport_route.id = student_session.vehroute_id', 'left');
    $this->db->join('pickup_point', 'pickup_point.id = student_session.pickup_point_id', 'left');

    $this->db->where_in('students.id', $std_arr);
    $this->db->where('students.is_active', 'yes');

    $this->db->group_by('students.id');
    $this->db->order_by('students.firstname', 'ASC');

    $query = $this->db->get();
    $students = $query->result_array();

    $data['students'] = $students;
    $data['sch_settingdata'] = $this->sch_setting_detail;
    $data['valid_upto'] = $this->input->post('valid_upto');

    $id_cards = $this->load->view(
        'admin/certificate/generatemultiple_transport_pass',
        $data,
        true
    );

    echo $id_cards;
}

    public function index() {

        if (!$this->rbac->hasPrivilege('assign_vehicle', 'can_view')) {
            access_denied();
        }
        
        $this->session->set_userdata('top_menu', 'Transport');
        $this->session->set_userdata('sub_menu', 'vehroute/index');
        $data['title'] = 'Add Vehicle Route';
        $data['title_list'] = 'Recent Vehicle Routes';

        $this->form_validation->set_rules(
                'route_id', $this->lang->line('route'), array(
                    'required',
                    array('route_exists', array($this->vehroute_model, 'route_exists'))
                )
        );
        $this->form_validation->set_rules('vehicle[]', $this->lang->line('vehicle'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {
            
        } else {


            $vehicle = $this->input->post('vehicle');
            $route_id = $this->input->post('route_id');
            
            $vehicle_batch_array = array();
            
            foreach ($vehicle as $vec_key => $vec_value) {

                $vehicle_array = array(
                    'route_id'   => $route_id,
                    'vehicle_id' => $vec_value,
                    'session_id' => $this->sch_current_session,
                );

                $vehicle_batch_array[] = $vehicle_array;
            }


            $this->vehroute_model->add($vehicle_batch_array);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            
            redirect('admin/vehroute/index');
        }
        
        $vehicle_result = $this->vehicle_model->get();
        $data['vehiclelist'] = $vehicle_result;

        $routeList = $this->route_model->get();
        $data['routelist'] = $routeList;
        
        $vehroute_result = $this->vehroute_model->get();
        $data['vehroutelist'] = $vehroute_result;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/vehroute/vehrouteList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id) {

     //added on 23/02/26
    $query = $this->db->where('vehroute_id', $id)
                      ->limit(1)
                      ->get('students');

    if ($query->num_rows() > 0) {

        // Set flash message
        $this->session->set_flashdata(
            'ermsg',
            'This Vehroute is assigned to some students. Please remove it first.'
        );

        redirect('admin/vehroute');
        return;
    }
//end
      
        $this->vehroute_model->removeByroute($id);
        
        redirect('admin/vehroute');
    }

    public function edit($id) {


        $data['title'] = 'Edit Fees Master';
        $data['id'] = $id;
        $vehroute = $this->vehroute_model->get($id);

        $data['vehroute'] = $vehroute;
        $data['title_list'] = 'Fees Master List';

        $this->form_validation->set_rules(
                'route_id', $this->lang->line('route'), array(
            'required',
            array('route_exists', array($this->vehroute_model, 'route_exists'))
                )
        );
        $this->form_validation->set_rules('vehicle[]', $this->lang->line('vehicle'), 'trim|required|xss_clean');


        if ($this->form_validation->run() == FALSE) {

            $vehicle_result       = $this->vehicle_model->get();
            $data['vehiclelist']  = $vehicle_result;
            $routeList            = $this->route_model->get();
            $data['routelist']    = $routeList;
            $vehroute_result      = $this->vehroute_model->get();
            $data['vehroutelist'] = $vehroute_result;
            
            $this->load->view('layout/header', $data);
            $this->load->view('admin/vehroute/vehrouteEdit', $data);
            $this->load->view('layout/footer', $data);
        
        } else {

            $vehicle        = $this->input->post('vehicle');
            $prev_vec_route = $this->input->post('prev_vec_route');
            $pre_route_id   = $this->input->post('pre_route_id');
            $route_id       = $this->input->post('route_id');

            $add_result    = array_diff($vehicle, $prev_vec_route);
            $delete_result = array_diff($prev_vec_route, $vehicle);


            if ($pre_route_id != $route_id) {
                
                $this->vehroute_model->removeByroute($pre_route_id);
                
                $vehicle_batch_array = array();
                
                foreach ($vehicle as $vec_key => $vec_value) {

                    $vehicle_array = array(
                                            'route_id'   => $route_id,
                                            'vehicle_id' => $vec_value,
                                            'session_id' => $this->sch_current_session,
                                        );

                    $vehicle_batch_array[] = $vehicle_array;
                }


                $this->vehroute_model->add($vehicle_batch_array);
            
            } else {

                if (!empty($add_result)) {
                    
                    $vehicle_batch_array = array();
                    
                    foreach ($add_result as $vec_add_key => $vec_add_value) {

                        $vehicle_array = array(
                                                'route_id'   => $pre_route_id,
                                                'vehicle_id' => $vec_add_value,
                                                'session_id' => $this->sch_current_session,
                                            );

                        $vehicle_batch_array[] = $vehicle_array;
                    }

                    $this->vehroute_model->add($vehicle_batch_array);
                }

                if (!empty($delete_result)) {
                    
                    $vehicle_delete_array = array();
                    
                    foreach ($delete_result as $vec_delete_key => $vec_delete_value) {

                        $vehicle_delete_array[] = $vec_delete_value;
                    }

                    $this->vehroute_model->remove($pre_route_id, $vehicle_delete_array);
                }
            }



            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/vehroute/index');
        }
    }

}

?>
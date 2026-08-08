<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Generatecertificate extends Admin_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->library('Customlib');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function index() {
        if (!$this->rbac->hasPrivilege('generate_certificate', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Certificate');
        $this->session->set_userdata('sub_menu', 'admin/generatecertificate');

        $certificateList = $this->Certificate_model->getstudentcertificate();
        $data['certificateList'] = $certificateList;
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/certificate/generatecertificate', $data);
        $this->load->view('layout/footer', $data);
    }

    public function search() {
        
        $this->session->set_userdata('top_menu', 'Certificate');
        $this->session->set_userdata('sub_menu', 'admin/generatecertificate');

        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $certificateList = $this->Certificate_model->getstudentcertificate();
        $data['certificateList'] = $certificateList;
        $button = $this->input->post('search');
        
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            
            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/generatecertificate', $data);
            $this->load->view('layout/footer', $data);
        
        } else {
            
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');
            $certificate = $this->input->post('certificate_id');
            
            if (isset($search)) {
                
                $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

                $this->form_validation->set_rules('certificate_id', $this->lang->line('certificate'), 'trim|required|xss_clean');
               
                if ($this->form_validation->run() == false) {
                    
                } else {
                   
                    $data['searchby'] = "filter";
                    $data['class_id'] = $this->input->post('class_id');
                    $data['section_id'] = $this->input->post('section_id');
                    $certificate = $this->input->post('certificate_id');
                    $certificateResult = $this->Generatecertificate_model->getcertificatebyid($certificate);
                    $data['certificateResult'] = $certificateResult;
                    $resultlist = $this->student_model->searchByClassSection($class, $section);
                    $data['resultlist'] = $resultlist;
                    $title = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                    $data['title'] = $this->lang->line('std_dtl_for') . ' ' . $title['class'] . "(" . $title['section'] . ")";
                }
            }
            
            $data['sch_setting'] = $this->sch_setting_detail;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/generatecertificate', $data);
            $this->load->view('layout/footer', $data);
        }
    }

     public function genratedcerti() {
        if (!$this->rbac->hasPrivilege('generate_certificate', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Certificate');
        $this->session->set_userdata('sub_menu', 'admin/genratedcerti');

        $certificateList = $this->Certificate_model->getstudentcertificate();
        $data['certificateList'] = $certificateList;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/certificate/generatedcertificates', $data);
        $this->load->view('layout/footer', $data);
    }

    public function generatedsearch() {
        $this->session->set_userdata('top_menu', 'Certificate');
        $this->session->set_userdata('sub_menu', 'admin/genratedcerti');

        $certificateList = $this->Certificate_model->getstudentcertificate();
        $data['certificateList'] = $certificateList;
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $data['certi_id'] = $this->input->post('certificate_id');
            $data['certi'] = $this->Generatecertificate_model->generated_certificate($data['certi_id']);

            $this->load->view('layout/header', $data);
            $this->load->view('admin/certificate/generatedcertificates', $data);
            $this->load->view('layout/footer', $data);
        } 
    }

    public function generate($student, $class, $certificate) {
        $certificateResult = $this->Generatecertificate_model->getcertificatebyid($certificate);
        $data['certificateResult'] = $certificateResult;
        $resultlist = $this->student_model->searchByClassStudent($class, $student);
        $data['resultlist'] = $resultlist;

        $this->load->view('admin/certificate/transfercertificate', $data);
    }

    // public function generatemultipledd() {
    //     $studentid = $this->input->post('data');
    //     $student_array = json_decode($studentid);
    //     $class = $this->input->post('class_id');
    //     $results = array();
    //     foreach ($student_array as $key => $value) {
    //         $student = $value->student_id;
    //         $result = $this->student_model->searchByClassStudent($class, $student);
    //         $results[] = $result;
    //         $certificate = $this->input->post('certificate_id');
    //         $certificateResult = $this->Generatecertificate_model->getcertificatebyid($certificate);
    //         $data['certificateResult'] = $certificateResult;
    //     }
    //     $data['resultlist'] = $results;
    //     $this->load->view('admin/certificate/stugeneratecertificate', $data);
    // }
 
    public function generatemultiple() {

        $studentid = $this->input->post('data');
        $student_array = json_decode($studentid);
        $certificate_id = $this->input->post('certificate_id');
        $class = $this->input->post('class_id');
        $data = array();
        $results = array();
        $std_arr = array();
        $data['sch_setting'] = $this->setting_model->get();
        $data['certificate'] = $this->Generatecertificate_model->getcertificatebyid($certificate_id);


        foreach ($student_array as $key => $value) {

            $check = $this->db->get_where('userresults_log',array('userid' => $value->student_id , 'certi_id' => $certificate_id ))->row_array();

            $certificate = $this->db->select_max('certificateno')->where('certi_id', $certificate_id)->get('userresults_log')->row_array();

            if (!empty($certificate['certificateno'])) {
                
                $certificate_no = $certificate['certificateno'] + 1;
            
            } else if(!empty($data['sch_setting'][0]['certificate_start_from'])) {
                
                $certificate_no = $data['sch_setting'][0]['certificate_start_from']; // Start from 1 if none exists
            
            }else{

                $certificate_no = 1;
            }
            
            if(empty($check)){

                
                $data_cert = array(
                                    'userid'   => $value->student_id,
                                    'class_id' => $class,
                                    'certi_id' => $certificate_id,
                                    'published_date' => date('d-m-Y'),
                                    'certificateno' => $certificate_no,
                                );
            
                    $this->db->insert('userresults_log', $data_cert);
                    
                    if($certificate_id == 100){
                        
                        $a = array('userid' => $value->student_id , 'class_id' => $class_id );
                        $d = array('tc_issued' => 1 );
                        
                        $this->db->where($a);
                        $this->db->update('student_session',$d);
                    }
            }
            
            $std_arr[] = $value->student_id;
                      
        }
     

        $data['students'] = $this->student_model->getStudentsByArray($std_arr);
        
        foreach ($data['students'] as $key => $value) {
            
            $session=$this->current_session-1;
            $this->db->select('classes.*')->from('student_session');
            $this->db->join('classes', 'student_session.class_id = classes.id');
            $this->db->where('student_id', $value->id);
            $this->db->where('session_id',  $session);
            $query = $this->db->get();
            $last_session = $query->row();

            $certi = $this->db->where(['userid' => $value->id,'certi_id' => $certificate_id])->get('userresults_log')->row_array();

            
            $data['students'][$key]->name=$this->customlib->getFullName($value->firstname,$value->middlename,$value->lastname,$this->sch_setting_detail->middlename,$this->sch_setting_detail->lastname);
            $data['students'][$key]->previous_class=$last_session->class;

            $data['students'][$key]->{'Sl No'} = $certi['certificateno'];
            $data['students'][$key]->{'SL No'} = $certi['certificateno'];
            $data['students'][$key]->{'current_date'} = date('d/m/Y');
            
            if($certificate_id == 100){
                
                $datass = array(
                                'dis_reason' => 100,
                                'dis_note'   => '',
                                'id'         => $value->id,
                                'disable_at' => date('Y-m-d'),
                                'is_active'  => 'no',
                            );
        
                $this->student_model->add($datass);
            }
        }
      
        $data['sch_setting'] = $this->sch_setting_detail;

        $certificates = $this->load->view('admin/certificate/printcertificate', $data, true);
        
        echo $certificates;
    }

    public function certi_delete($stud_id,$g,$class_id,$certi_id){
            $arr  = array('id' => $g );
            $this->db->where($arr);
            $this->db->delete('userresults_log');   
            echo $this->db->last_query();
            if($certificate_id == 100){
                
                    $a = array('userid' => $stud_id , 'class_id' => $class_id );
                        $d  = array('tc_issued' => 0 );
                        $this->db->where($a);
                        $this->db->update('student_session',$d);
            }

            redirect('admin/generatecertificate/genratedcerti');

        }

    public function generateone(){


        $studentid = $this->input->post('sid');
        $certificate_id = $this->input->post('certificate_id');
        $class = $this->input->post('class_id');
        $data = array();
        $results = array();
        $std_arr = array();
        $data['sch_setting'] = $this->setting_model->get();
        $data['certificate'] = $this->Generatecertificate_model->getcertificatebyid($certificate_id);




        

        $data['students'] = $this->student_model->getStudentsById($studentid);
        foreach ($data['students'] as $key => $value) {
            $session=$this->current_session-1;
            $this->db->select('classes.*')->from('student_session');
            $this->db->join('classes', 'student_session.class_id = classes.id');
            $this->db->where('student_id', $value->id);
            $this->db->where('session_id',  $session);
            $query = $this->db->get();
            $last_session = $query->row();
            
           $data['students'][$key]->name=$this->customlib->getFullName($value->firstname,$value->middlename,$value->lastname,$this->sch_setting_detail->middlename,$this->sch_setting_detail->lastname);
           $data['students'][$key]->previous_class=$last_session->class;
            if($certificate_id==100){
                    $datass = array(
                        'dis_reason' => 100,
                        'dis_note'   => 'tc_issued',
                        'id'         =>$value->id,
                        'disable_at' => date('Y-m-d'),
                        'is_active'  => 'no',
                    );
        
                    $this->student_model->add($datass);

                    $update = array(
                        'dis_reason' => 4  );
                    $this->db->where('id', $value->id);
                    $this->db->update('students', $update);
        }}
      
        
        $data['sch_setting'] = $this->sch_setting_detail;
         $certificates = $this->load->view('admin/certificate/printcertificate', $data, true);
        echo $certificates;
    }

}

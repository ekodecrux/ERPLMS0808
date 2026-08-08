<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Exam_schedule extends Admin_Controller {

    private $sch_current_session = "";

    public function __construct() {
        parent::__construct();
        $this->load->library('encoding_lib');
        $this->exam_type = $this->config->item('exam_type');
        $this->sch_current_session = $this->setting_model->getCurrentSession();
    }

    public function index() {

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/Examschedule');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            
        } else {

            $id = $_POST['exam_id'];
            $data['exam_id'] = $id;
            $data['exam_group_id'] = $_POST['exam_group_id'];
            $data['examgroupDetail'] = $this->examgroup_model->getExamByID($id);

            $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);

            $class = $this->class_model->get();
            $data['classlist'] = $class;
            $session = $this->session_model->get();
            $data['sessionlist'] = $session;
            $data['current_session'] = $this->sch_current_session;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/exam_schedule/exam_schedule', $data);
        $this->load->view('layout/footer', $data);
    }

    public function print_all(){

            $id = $_POST['exam_id'];
            $data['exam_id'] = $id;
            $data['exam_group_id'] = $_POST['exam_group_id'];
            
            $q1 = $this->db->get_where('exam_group_class_batch_exams',['id' => $id]);
            $res= $q1->row_array();
            $data['exam'] = $res['exam'];

             $q = "select e.id,c.class from exam_group_class_batch_exams e join classes c on e.class_id = c.id where exam = '".$res['exam']."' and e.session_id = ".$this->sch_current_session;
            $cp = $this->db->query($q);
            $cps = $cp->result_array();
            $data['classlist'] = $cps;

            $session = $this->session_model->get();
            $data['sessionlist'] = $session;
            $data['current_session'] = $this->sch_current_session;

            $student_exam_page = $this->load->view('admin/exam_schedule/print_all', $data, true);
            
            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            $mpdf = new \Mpdf\Mpdf();                                   
            $mpdf->WriteHTML($student_exam_page);
            $mpdf->Output(); 
    }

}

?>
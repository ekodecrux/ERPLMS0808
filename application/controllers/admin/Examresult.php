<?php //vilsa

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examresult extends Admin_Controller {

    public $exam_type = array();

    public function __construct() {
        
        parent::__construct();
        $this->exam_type = $this->config->item('exam_type');
        $this->attendence_exam = $this->config->item('attendence_exam');
        $this->sch_setting_detail = $this->setting_model->getSetting();

        $this->current_session = $this->setting_model->getCurrentSession();
        $this->load->library('pushnotification');
        $this->load->model("notification_model");
        $this->load->model("examgroupstudent_model");
        $this->load->helper('custom_helper');
    }

    public function printCard() {
        
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('admitcard_template', $this->lang->line('template'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {
            
            $data = array(
                'admitcard_template' => form_error('admitcard_template'),
                'post_exam_id' => form_error('post_exam_id'),
                'post_exam_group_id' => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            
            $array = array('status' => 0, 'error' => $data);
            
            echo json_encode($array);
        
        } else {
            
            $post_exam_id       = $this->input->post('post_exam_id');
            $post_exam_group_id = $this->input->post('post_exam_group_id');
            $post_rollnumber    = $this->input->post('post_rollnumber');
            $students_array     = $this->input->post('exam_group_class_batch_exam_student_id');
            
            
            $exam = $this->examgroup_model->getExamByID($post_exam_id);
            $data['exam'] = $exam;
            
            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
            
            $data['exam_grades']     = $exam_grades;
            $data['admitcard']       = $this->admitcard_model->get($this->input->post('admitcard_template'));
            $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($post_exam_id);
            $data['student_details'] = $this->examstudent_model->getStudentsAdmitCardByExamAndStudentID_new($students_array, $post_exam_id,$post_rollnumber);
            $data['sch_setting']     = $this->sch_setting_detail;

            $student_admit_cards = $this->load->view('admin/admitcard/_printadmitcard', $data, true);

            $array = array('status' => '1', 'error' => '', 'page' => $student_admit_cards);

            echo json_encode($array);exit;

            $a = array( 'mode' => 'utf-8','format' => 'A4-L','orientation' => 'L');


            $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8','format' => 'A4','orientation' => 'P']);                             
            $mpdf->WriteHTML($student_admit_cards);
            $mpdf->SetMargins(0, 0, 0, 0);
            $mpdf->AddPage('L');
            $mpdf->Output();

        }
    }

    public function submit_roll_no() {
               $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('admitcard_template', $this->lang->line('template'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {
            $data = array(
                'admitcard_template' => form_error('admitcard_template'),
                'post_exam_id' => form_error('post_exam_id'),
                'post_exam_group_id' => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $post_exam_id = $this->input->post('post_exam_id');
            $post_exam_group_id = $this->input->post('post_exam_group_id');
            $post_rollnumber = $this->input->post('post_rollnumber');
            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
            if ($post_rollnumber) {

              //  $post_rollnumber = $post_rollnumber-1;
            }
            $exam = $this->examgroup_model->getExamByID($post_exam_id);
            $data['exam'] = $exam;
           // echo '<pre>';print_r($students_array);die;
           
//            echo $this->input->post('post_rollnumber');
         //   echo 'ss';die;
            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['admitcard'] = $this->admitcard_model->get($this->input->post('admitcard_template'));
            $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($post_exam_id);
            $data['student_details'] = $this->examstudent_model->getStudentsAdmitCardByExamAndStudentID_new($students_array, $post_exam_id,$post_rollnumber);
            $data['sch_setting']= $this->sch_setting_detail;
             $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/generate_roll_no', $data);
        $this->load->view('layout/footer', $data);
             redirect('/admin/examresult/generate_roll_no', 'refresh');
            exit();
           //   $student_admit_cards = $this->load->view('admin/admitcard/_printadmitcard', $data, true);
           // $array = array('status' => '1', 'error' => '', 'page' => $student_admit_cards);
           // echo json_encode($array);
        }
    }

    public function admitcard() {
        
        if (!$this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/admitcard');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $admitcard_result = $this->admitcard_model->get();
        $data['admitcardlist'] = $admitcard_result;
        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        $data['classlist'] = $class;

    
   
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('admitcard', $this->lang->line('admit') . " " . $this->lang->line('card') . " " . $this->lang->line('template'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {

            $row_data = $this->examgroup_model->getBatch($this->input->post('exam_id'));
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $row_data->session_id;
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $admitcard_template = $this->input->post('admitcard');
            $data['admitcard_template'] = $admitcard_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudentsAdmitCard($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
    

            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);
 
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }
        
        $data['sch_setting'] = $this->sch_setting_detail;
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/admitcard', $data);
        $this->load->view('layout/footer', $data);
    }


    public function generate_roll_no() {
        if (!$this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/generate_roll_no');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $admitcard_result = $this->admitcard_model->get();
        $data['admitcardlist'] = $admitcard_result;
        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        $data['classlist'] = $class;

    
   
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('admitcard', $this->lang->line('admit') . " " . $this->lang->line('card') . " " . $this->lang->line('template'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {

            $row_data = $this->examgroup_model->getBatch($this->input->post('exam_id'));
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $row_data->session_id;
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $admitcard_template = $this->input->post('admitcard');
            $data['admitcard_template'] = $admitcard_template;

            if(isset($_POST['generate'])){

                $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('admitcard_template', $this->lang->line('template'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {
            $data = array(
                'admitcard_template' => form_error('admitcard_template'),
                'post_exam_id' => form_error('post_exam_id'),
                'post_exam_group_id' => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
         


            $post_exam_id = $this->input->post('post_exam_id');
            $post_exam_group_id = $this->input->post('post_exam_group_id');
            $post_rollnumber = $this->input->post('post_rollnumber');
            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
            if ($post_rollnumber) {

              //  $post_rollnumber = $post_rollnumber-1;
            }
            
            $exam = $this->examgroup_model->getExamByID($post_exam_id);
            $data['exam'] = $exam;
            
            // echo '<pre>';print_r($students_array);die;
           
            // echo $this->input->post('post_rollnumber');
            // echo 'ss';die;
            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
            
        }
                
            }
            $data['studentList'] = $this->examgroupstudent_model->searchExamStudentsAdmitCard($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
    

            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);
 
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
            $data['msg'] = "Roll Number Generated Successfully";


        }
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/generate_roll_no', $data);
        $this->load->view('layout/footer', $data);
    }

    public function marksheet() {
        
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/marksheet');
        
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        
        $this->form_validation->set_rules('marksheet', $this->lang->line('marksheet'), 'trim|required|xss_clean');
       
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {

            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');

            $g = "SELECT * from exam_groups where id = ".$exam_group_id;
            $g_data = $this->db->query($g);
            $row_data =  $g_data->row_array();
            $session_id = $row_data['session_id'];

            $g1 = "SELECT * from exam_group_class_batch_exams where exam_group_id = ".$exam_group_id. " AND id =".$exam_id;
            $g1_data = $this->db->query($g1);
            $row_data1 =  $g1_data->row_array();
            $class_id = $row_data1['class_id'];

            $data['session_id'] = $session_id;
            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $class_id ,$session_id);
            //there is error on this line

            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id ,true);

            $data['exam_group_id'] = $exam_group_id;

            $data['exam_id'] = $exam_id;
        }

        $data['sch_setting'] = $this->sch_setting_detail;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/marksheet', $data);
        $this->load->view('layout/footer', $data);
    }

    public function add_remarks(){

        $student_session_id = $this->input->post('student_id');

        $student_session = $this->studentsession_model->getStudentByStudentId($student_session_id);
            
        $data['id'] = $student_session['id'];
        $data['class_teacher_remarks'] = $this->input->post('remark');

        $this->studentsession_model->updateById($data);

        $response = array('status' => true,'message' => $this->lang->line('success_message'));
            
        echo json_encode($response);exit;

        /*$this->form_validation->set_rules('student_remark', $this->lang->line('remarks'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {

            $data = array(
                'student_remark' => form_error('student_remark'),
            );

            $array = array('status' => 0, 'error' => $data);
            
            echo json_encode($array);

        } else {



        }*/

    }

    public function printmarksheet() {

        
        ini_set("pcre.backtrack_limit", "50000000");
        ini_set("memory_limit", "800M");
        
        // $this->form_validation->set_error_del
        // $this->form_validation->set_rules('exam_connection_id', $this->lang->line('group'), 'required|trim|xss_clean');
      
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        
        $data = array();

        if ($this->form_validation->run() == false) {
            
            $data = array(
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            
            $array = array('status' => 0, 'error' => $data);
            
            echo json_encode($array);

        } else {

            //echo "<pre>";print_r($this->input->post());

            //$exam_group_class_batch_exam_student_id = $_POST['exam_group_class_batch_exam_student_id'][0];

            $data['total_stud']       = $this->input->post('total_stud');
            $data['exam_group_id_id'] = $this->input->post('exam_group_id_id');
            $selected_exam_id         = $this->input->post('exam_id');
            $data['selexam_id']       = $selected_exam_id;
            $group_id                 = $this->input->post('exam_group_id_id');
            $data['template']         = $this->marksheet_model->get($this->input->post('marksheet_template'));
            $exam_connection_id       = 1;

            $g = "SELECT * FROM exam_groups where id = ".$group_id;
            $g_data = $this->db->query($g);
            $data['g_data_set'] =  $g_data->row_array();

            $grade = "SELECT * FROM grades where exam_type = '".$data['g_data_set']['exam_type']."' ";
            $grade_data = $this->db->query($grade);
            $data['grade_data_set'] =  $grade_data->result_array();


            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
            $s = implode("," ,$students_array);
           
            $qs = "SELECT students.*, school_houses.house_name FROM students 
                    LEFT JOIN school_houses ON students.school_house_id = school_houses.id 
                    WHERE students.id IN ($s)";

            $students_data = $this->db->query($qs);
            $students =  $students_data->result_array();

            $data['students']        = $students;
            $data['current_session'] = $this->current_session;
            
            foreach($students_array as $stud){
                
                // $data_cert = array(
                //                      'userid' => $stud,
                //                      'exam_id' => $post_exam_id,
                //                      'published_date' => date('d-m-Y')
                //                 );
                
                // $this->db->insert('userresult_marksheet_log', $data_cert);
            }
            
            $q = "SELECT id,exam_group_id,exam,exam_type FROM `exam_group_class_batch_exams` WHERE `exam_group_id` = '$group_id' AND id='$selected_exam_id' and is_active = 1 ORDER BY sort ASC";
            
            $query = $this->db->query($q);

            $exams_ids           = $query->result_array();
            $data['exams']       = $exams_ids;

            /*

            $basicExams = array();
            $mainExams  = array();

            foreach ($exams_ids as $exams_id) {
                
                if ($exams_id['exam_type'] == 1) {

                    $basicExams[] = $exams_id;

                }elseif($exams_id['exam_type'] == 2){

                    $basicExams[] = $exams_id;

                    break;
                }
            }

            */

            $basicExams = array_slice($exams_ids, 0, 3);
            $mainExams  = array_slice($exams_ids, 3);

            $data['main_exams']  = $basicExams;
            $data['basic_exams'] = $mainExams;
            
            
            

            //added for the subjects order on the exam wise marksheet
            $q1 = "SELECT subjects.name, subjects.id, exam_group_class_batch_exam_subjects.default_subject,
              exam_group_class_batch_exams.id as exam_group_class_batch_exam_id, 
              exam_group_class_batch_exam_subjects.max_marks 
        FROM subjects 
        JOIN exam_group_class_batch_exam_subjects 
            ON subjects.id = exam_group_class_batch_exam_subjects.subject_id 
        JOIN exam_group_class_batch_exams 
            ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id  
        WHERE exam_group_class_batch_exam_subjects.max_marks != '' 
          AND exam_group_class_batch_exam_subjects.add_to_result = 1  
          AND exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = ". $selected_exam_id ." 
          AND exam_group_class_batch_exams.exam_group_id = ". $group_id ." 
        ORDER BY exam_group_class_batch_exam_subjects.order_id ASC";


           /* $q1 = "SELECT DISTINCT(subjects.name), subjects.id,exam_group_class_batch_exams.id as exam_group_class_batch_exam_id,exam_group_class_batch_exam_subjects.max_marks FROM subjects 
                    JOIN exam_group_class_batch_exam_subjects ON subjects.id = exam_group_class_batch_exam_subjects.subject_id 
                    JOIN exam_group_class_batch_exams ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id  
                    WHERE exam_group_class_batch_exam_subjects.max_marks != '' AND exam_group_class_batch_exam_subjects.add_to_result = 1  AND exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = ". $selected_exam_id ."
                    AND exam_group_class_batch_exams.exam_group_id = ". $group_id ." GROUP BY subjects.name ORDER BY subjects.id ASC"; */


            $query1 = $this->db->query($q1);

            $data['subjects'] = $query1->result_array();
            
            //added for the subjects order on the exam wise marksheet
            $aq1 = "SELECT subjects.name, subjects.id, exam_group_class_batch_exam_subjects.add_to_result 
        FROM subjects 
        JOIN exam_group_class_batch_exam_subjects 
            ON subjects.id = exam_group_class_batch_exam_subjects.subject_id 
        JOIN exam_group_class_batch_exams 
            ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id  
        WHERE exam_group_class_batch_exam_subjects.max_marks != '' 
          AND exam_group_class_batch_exams.exam_group_id = ". $group_id ."  
        ORDER BY exam_group_class_batch_exam_subjects.order_id ASC";



           /* $aq1 = "SELECT DISTINCT(subjects.name), subjects.id,exam_group_class_batch_exam_subjects.add_to_result FROM subjects 
                    JOIN exam_group_class_batch_exam_subjects ON subjects.id = exam_group_class_batch_exam_subjects.subject_id 
                    JOIN exam_group_class_batch_exams ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id  
                    where exam_group_class_batch_exam_subjects.max_marks != '' AND exam_group_class_batch_exams.exam_group_id = ". $group_id ."  GROUP BY subjects.name ORDER BY subjects.id ASC"; */

            $aquery1 = $this->db->query($aq1);

            $data['all_subjects'] = $aquery1->result_array();

            $q2 = "SELECT DISTINCT(subjects.name),subjects.id FROM subjects JOIN exam_group_class_batch_exam_subjects ON subjects.id = exam_group_class_batch_exam_subjects.subject_id JOIN exam_group_class_batch_exams ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id WHERE exam_group_class_batch_exam_subjects.max_marks != '' AND exam_group_class_batch_exam_subjects.add_to_result = 0 AND exam_group_class_batch_exams.exam_group_id =  ".$group_id;
            
            $query2 = $this->db->query($q2);

            $data['skill_subjects'] = $query2->result_array();

            $sq2 = "SELECT DISTINCT(subjects.name),subjects.id FROM subjects JOIN exam_group_class_batch_exam_subjects ON subjects.id = exam_group_class_batch_exam_subjects.subject_id JOIN exam_group_class_batch_exams ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id WHERE exam_group_class_batch_exam_subjects.max_marks != '' AND exam_group_class_batch_exam_subjects.add_to_result = 4 AND exam_group_class_batch_exams.exam_group_id =  ".$group_id;
            
            $sq_query2 = $this->db->query($sq2);

            $data['social_qualities'] = $sq_query2->result_array();

            $sp2 = "SELECT DISTINCT(subjects.name),subjects.id FROM subjects JOIN exam_group_class_batch_exam_subjects ON subjects.id = exam_group_class_batch_exam_subjects.subject_id JOIN exam_group_class_batch_exams ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id WHERE exam_group_class_batch_exam_subjects.max_marks != '' AND exam_group_class_batch_exam_subjects.add_to_result = 3 AND exam_group_class_batch_exams.exam_group_id =  ".$group_id;

            $sp_query2 = $this->db->query($sp2);

            $data['sports_arts'] = $sp_query2->result_array();

            $q3 = "SELECT DISTINCT(subjects.name),subjects.id FROM subjects JOIN exam_group_class_batch_exam_subjects ON subjects.id = exam_group_class_batch_exam_subjects.subject_id JOIN exam_group_class_batch_exams ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id WHERE exam_group_class_batch_exam_subjects.max_marks != '' AND exam_group_class_batch_exam_subjects.add_to_result = 0 AND exam_group_class_batch_exams.exam_group_id =  ".$group_id;

            $query3 = $this->db->query($q3);

            $data['evaluation_subjects'] = $query3->result_array();

            $q4 = "SELECT DISTINCT(subjects.name),subjects.id FROM subjects JOIN exam_group_class_batch_exam_subjects ON subjects.id = exam_group_class_batch_exam_subjects.subject_id JOIN exam_group_class_batch_exams ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id WHERE exam_group_class_batch_exam_subjects.max_marks != '' AND exam_group_class_batch_exam_subjects.add_to_result = 2 AND exam_group_class_batch_exams.exam_group_id =  ".$group_id;

            $query4 = $this->db->query($q4);

            $data['nonscholastics'] = $query4->result_array();
            
          
            $data['sch_setting'] = $this->sch_setting_detail;
            $data['session_id'] = $this->input->post('session_id');


            $q = "SELECT * from exam_groups where id = ".$group_id;
            $k = $this->db->query($q);
            $k2 = $k->row_array();

            $data['examgroup'] = $k2;
            $data['working_days'] = $k2;
            $data['min_pass_percent'] = $k2['min_passing_percentage'];


            $g_total_arr = array();

            $g1 = "SELECT * FROM exam_group_class_batch_exams WHERE exam_group_id = ".$group_id." AND id=".$selected_exam_id;
            $g1_data = $this->db->query($g1);
            $row_data1 =  $g1_data->row_array();
            $class_id = $row_data1['class_id'];

            $studentList = $this->examgroupstudent_model->searchExamStudents($group_id,$class_id ,$data['session_id']);

            foreach($studentList as $student_value){
                
                $g_total = 0;
                
                foreach ($data['exams'] as  $e) {
                    
                    foreach ($data['subjects'] as $s1) {

                         $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value->student_id."' and exam_group_class_batch_exam_id  =  '".$e['id']."' ";

                        $x_m = $this->db->query($x);

                        $x_m_result =  $x_m->row_array();
                        $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                        $y = "SELECT id from exam_group_class_batch_exam_subjects WHERE max_marks != '' AND subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$e['id']."'";

                        $y_m = $this->db->query($y);

                        $y_m_result = $y_m->row_array();

                        if(isset($y_m_result['id'])){
                            
                            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];
                            
                            $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                            
                            $ob_marks= $this->db->query($q_ob_marks);
                            $ob_mark =  $ob_marks->row_array();

                                                                
                            $t = $ob_mark['get_marks'] + $ob_mark['practical_marks']+$ob_mark['project_marks'];
                                                                
                            $g_total = $g_total + $t;
                        }

                    } 
                     
                } 

                array_push($g_total_arr,array('stud_id' => $student_value->student_id, 'g_total' => $g_total ));
            }

            function sortByAmount($x, $y) {
                
                return $x['g_total'] - $y['g_total'];
            }

            usort($g_total_arr, 'sortByAmount');
            
            $rank = array_reverse($g_total_arr);
            $ranks = array();
            
            foreach ($rank as $r) {

                $ranks[$r['stud_id']] = $r['g_total'];
            }
            
            $data['ranks'] = $ranks;

            $mpdf = new \Mpdf\Mpdf();

            if($_SESSION['school_id'] == 1000){

               //$mpdf->AddPage('L');
                $mpdf->AddPageByArray([
                    'orientation'   => 'L',
                    'margin-left'   => '2mm',
                    'margin-right'  => '2mm',
                    'margin-top'    => '2mm',
                    'margin-bottom' => '2mm',
                ]);
               
                //$student_exam_page = $this->load->view('admin/examresult/zms_marksheet_1000', $data, true); 
                $student_exam_page = $this->load->view('admin/examresult/examwise_printmarksheet', $data, true);
            
            }elseif ($_SESSION['school_id'] == 1021 || $_SESSION['school_id'] == 1007) {

                //$mpdf->AddPage('L');
                $mpdf->AddPageByArray([
                    'orientation'   => 'L',
                    'margin-left'   => '2mm',
                    'margin-right'  => '2mm',
                    'margin-top'    => '2mm',
                    'margin-bottom' => '2mm',
                ]);
                
                $student_exam_page = $this->load->view('admin/examresult/zms_marksheet_1000', $data, true);

                //$student_exam_pagee = $this->load->view('admin/examresult/zms_marksheet_2', $data, true);
            
            }elseif($_SESSION['school_id'] == 1010){

                //$student_exam_page = $this->load->view('admin/examresult/jainprintmarksheet', $data, true);
                $student_exam_page = $this->load->view('admin/examresult/jainprintmarksheet', $data, true);
            
            }else{

                #echo "<pre>";exit('T');

                $student_exam_page = $this->load->view('admin/examresult/examwise_printmarksheet', $data, true);
                //echo $student_exam_page;exit;
            }

            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
                                                     
            $mpdf->WriteHTML($student_exam_page);
            
            $mpdf->Output();
        }
    }

    public function printmarksheet_2(){

        //error_reporting(E_ALL);
        //ini_set('display_errors', 1);

        $data = "TBSE Marksheet";

        //echo $student_exam_page = $this->load->view('admin/examresult/tbse_marksheet_2', $data, true);exit();
        echo $student_exam_page = $this->load->view('admin/examresult/zms_marksheet_3', $data, true);exit();

        $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            
        $mpdf = new \Mpdf\Mpdf(); 
            
        // Set the page margins (adjust these values as needed)
        $mpdf->SetMargins(5, 0, 5, 0);                                 
        $mpdf->WriteHTML($student_exam_page);
        $mpdf->Output();
    }

    public function printmarksheet_3(){

        //error_reporting(E_ALL);
        //ini_set('display_errors', 1);

        $data = "Jain Marksheet";

        echo $student_exam_page = $this->load->view('admin/examresult/printmarksheet3', $data, true);exit();

        $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            
        $mpdf = new \Mpdf\Mpdf(); 
            
        // Set the page margins (adjust these values as needed)
        $mpdf->SetMargins(5, 0, 5, 0);                                 
        $mpdf->WriteHTML($student_exam_page);
        $mpdf->Output();
    }

    public function printmarksheet_old() {

        
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {
            
            $data = array(
                'post_exam_id' => form_error('post_exam_id'),
                'post_exam_group_id' => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        
        } else {
            
            $data['template'] = $this->marksheet_model->get($this->input->post('marksheet_template'));
            $post_exam_id = $this->input->post('post_exam_id');
            $post_exam_group_id = $this->input->post('post_exam_group_id');
         

            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
            
            foreach($students_array as $stud){
                
                $data_cert = array(
                                    'userid'=>$stud,
                                    'exam_id'=>$post_exam_id,
                                    'published_date'=>date('d-m-Y')
                                );
            
            
                $this->db->insert('userresult_marksheet_log', $data_cert);
            }
           
            $exam = $this->examgroup_model->getExamByID($post_exam_id);
            $data['exam'] = $exam;

            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['marksheet'] = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
            $data['sch_setting'] = $this->sch_setting_detail;
            $student_exam_page = $this->load->view('admin/examresult/_printmarksheet', $data, true);

            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }

    public function index() {

        if (!$this->rbac->hasPrivilege('exam_result', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/Examresult');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {
            
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details = $this->examgroup_model->getExamByID($exam_id);

            $studentList = $this->examgroupstudent_model->searchExamStudents_examID($exam_group_id, $class_id, $session_id,$exam_id);
            
            // $studentList = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);

            //evalation subjects

            $q2 = "select DISTINCT(subjects.name),subjects.id from subjects join exam_group_class_batch_exam_subjects on subjects.id = exam_group_class_batch_exam_subjects.subject_id join exam_group_class_batch_exams on exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id where exam_group_class_batch_exam_subjects.add_to_result = 0 and exam_group_class_batch_exams.exam_group_id =  ".$exam_group_id;
            
            $query2 = $this->db->query($q2);

            $data['skill_subjects'] = $query2->result_array();

            //evalation subjects

            $exam_subjects = $this->batchsubject_model->getExamSubjects($exam_id);
            $data['subjectList'] = $exam_subjects;

            if (!empty($studentList)) {
                
                foreach ($studentList as $student_key => $student_value) {
                    
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                }
            }

            $data['studentList'] = $studentList;

            $exam_grades = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['exam_details'] = $exam_details;
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        } 

        $data['sch_setting'] = $this->sch_setting_detail;
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getStudentByClassBatch() {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $session_id = $this->input->post('session_id');
        $data['studentList'] = $this->examgroupstudent_model->searchStudentByClassSectionSession($class_id, $section_id, $session_id);
        echo json_encode($data);
    }

    public function getExamGroupByStudent() {
        $student_id = $this->input->post('student_id');

        $data['examgrouplist'] = $this->examgroup_model->getExamGroupByStudent($student_id);
        echo $this->db->last_query();
        die;
        echo json_encode($data);
    }

    public function studentresult() {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_id', 'exam_group_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_id', 'student_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_id' => form_error('exam_group_id'),
                'student_id' => form_error('student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $student_id = $this->input->post('student_id');
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_group_exam_id = $this->input->post('exam_id');

            $examresult = array();
            $exam_grades = array();
            if ($exam_group_exam_id != "") {
                $examresult = $this->examgroup_model->getExamResultDetailStudent($exam_group_exam_id, $exam_group_id, $student_id);

                $data['examresult'] = $examresult;
                $exam_grades = $this->grade_model->getByExamType($examresult->exam_type);
                $data['exam_grades'] = $exam_grades;
                $examresult = $this->load->view('admin/examresult/_getExam', $data, true);
            } else {
                $exam_group = $this->examgroup_model->get($exam_group_id);
                $data['exam_group'] = $exam_group;

                $exam_grades = $this->grade_model->getByExamType($exam_group->exam_type);
                $data['exam_grades'] = $exam_grades;

                $exam_result = $this->examgroup_model->getExamGroupExamsResultByStudentID($exam_group_id, $student_id);
                $data['examresult'] = $exam_result;
                $exam_connections = $this->examgroup_model->getExamGroupConnection($exam_group_id);
                $data['exam_connections'] = $exam_connections;
                $examresult = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            }

            $data['exam_grades'] = $exam_grades;

            $array = array('status' => '1', 'result' => $examresult, 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function getStudentCurrentResult() {
        $this->form_validation->set_rules('student_session_id', $this->lang->line('student') . " " . $this->lang->line('id'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_session_id' => form_error('student_session_id'),
            );

            $array = array('status' => 0, 'error' => $msg);
        } else {
            $student_session_id = $this->input->post('student_session_id');
            $data['exam_grades'] = $this->grade_model->get();
            $exam_groups_attempt = $this->examgroup_model->getExamGroupByStudentSession($student_session_id);

            $data['exam_groups_attempt'] = $exam_groups_attempt;
            $examresult = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            $array = array('status' => 1, 'error' => '', 'result' => $examresult);
        }
        echo json_encode($array);
    }

    public function generatemarksheet() {
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam') . " " . $this->lang->line('id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('check[]', $this->lang->line('students'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'exam_id' => form_error('exam_id'),
                'check' => form_error('check'),
            );

            $array = array('status' => 0, 'error' => $msg);
        } else {
            echo "<pre/>";
            $exam_id = $this->input->post('exam_id');
            $students = $this->input->post('check');
            $exam = $this->examgroup_model->getExamByID($exam_id);
            $exam_id = $exam->id;
            $students_result = array();
            if (!empty($students)) {
                foreach ($students as $student_key => $student_value) {
                    print_r($student_value);
                    exit();

                    $students_result[] = $this->examresult_model->getStudentExamResult($exam_id, $student_value);
                }
            }
            print_r($students_result);
            exit();

            exit();
        }
        echo json_encode($array);
    }

    public function rankreport() {
        
        if (!$this->rbac->hasPrivilege('rank_report', 'can_view')) {
            
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/examinations');
        $this->session->set_userdata('subsub_menu', 'Reports/examinations/rankreport');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {
            
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details = $this->examgroup_model->getExamByID($exam_id);


            $studentList = $this->examgroupstudent_model->searchExamStudents_examID($exam_group_id, $class_id, $session_id,$exam_id);
            // $studentList = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
            
            $exam_subjects = $this->batchsubject_model->getExamSubjects($exam_id);
            $data['subjectList'] = $exam_subjects;

            if (!empty($studentList)) {
                
                foreach ($studentList as $student_key => $student_value) {
                    
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                }
            }

            $data['studentList'] = $studentList;

            $exam_grades = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['exam_details'] = $exam_details;
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }
        
        $data['sch_setting'] = $this->sch_setting_detail;

        //echo "<pre>";print_r($data);exit();
        //student_list_array

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/rankreport', $data);
        $this->load->view('layout/footer', $data);
    }
//adding data commented lines are original 26/11/25
//     public function print_final_marksheet() {

        
//         ini_set("pcre.backtrack_limit", "5000000");
        
//         // $this->form_validation->set_error_del
//         // $this->form_validation->set_rules('exam_connection_id', $this->lang->line('group'), 'required|trim|xss_clean');
      
//         // $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        
//         $data = array();

//         // if ($this->form_validation->run() == false) {
//         //     $data = array(
                
//         //     );
//         //     $array = array('status' => 0, 'error' => $data);
//         //     echo json_encode($array);
//         // } else 
//         {

//             $data['total_stud'] = $this->input->post('total_stud');
//             $group_id = $this->input->post('exam_group_id_id');
//             $data['template'] = $this->marksheet_model->get($this->input->post('marksheet_template'));
//             $exam_connection_id = 1;


//             $g = "select * from exam_groups where id = ".$group_id;
//             $g_data = $this->db->query($g);
//             $data['g_data_set'] =  $g_data->row_array();

//             $grade = "select * from grades where exam_type = '".$data['g_data_set']['exam_type']."' ";
//             $grade_data = $this->db->query($grade);
//             $data['grade_data_set'] =  $grade_data->result_array();

//             $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
//             $s = implode("," ,$students_array);
           
//             $qs = "SELECT students.*, school_houses.house_name 
//                     FROM students 
//                     LEFT JOIN school_houses ON students.school_house_id = school_houses.id 
//                     WHERE students.id IN ($s)";

//             $students_data = $this->db->query($qs);
//             $students =  $students_data->result_array();

//             $data['students'] = $students;
            
//             foreach($students_array as $stud){
                
//                 // $data_cert = array(
//                 //                      'userid' => $stud,
//                 //                      'exam_id' => $post_exam_id,
//                 //                      'published_date' => date('d-m-Y')
//                 //                 );
                
//                 // $this->db->insert('userresult_marksheet_log', $data_cert);
//             }
            
//             $q = "SELECT * FROM `exam_group_class_batch_exams` WHERE `exam_group_id` = '$group_id' and is_active = 1 ORDER BY sort ASC";
            
//             $query = $this->db->query($q);

//             $exams_ids =  $query->result_array();
//             $data['exams'] = $exams_ids;
        

//             // $q1 = "SELECT DISTINCT(subjects.name),subjects.id,exam_group_exam_results.is_available, exam_group_class_batch_exam_subjects.default_subject FROM subjects 
//             //         JOIN exam_group_class_batch_exam_subjects on subjects.id = exam_group_class_batch_exam_subjects.subject_id 
//             //         JOIN exam_group_class_batch_exams on exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
//             //         JOIN exam_group_exam_results ON exam_group_class_batch_exam_subjects.id = exam_group_exam_results.exam_group_class_batch_exam_subject_id
//             //         WHERE exam_group_class_batch_exam_subjects.add_to_result = 1 and exam_group_class_batch_exams.exam_group_id =  ".$group_id;
// //added on 20/11/25
//               $q1 = "SELECT 
//             subjects.id,
//             subjects.name,
//             exam_group_class_batch_exam_subjects.default_subject,
//             exam_group_class_batch_exam_subjects.order_id
//         FROM subjects
//         JOIN exam_group_class_batch_exam_subjects 
//             ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
//         JOIN exam_group_class_batch_exams 
//             ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
//         WHERE exam_group_class_batch_exam_subjects.add_to_result = 1
//           AND exam_group_class_batch_exams.exam_group_id = $group_id
//         GROUP BY subjects.id
//         ORDER BY 
//             COALESCE(exam_group_class_batch_exam_subjects.order_id, 9999) ASC,
//             subjects.name ASC";
//  //end
            
//             $query1 = $this->db->query($q1);

//             $data['subjects']  =  $query1->result_array();

//             // $q2 = "select DISTINCT(subjects.name),subjects.id from subjects join exam_group_class_batch_exam_subjects on subjects.id = exam_group_class_batch_exam_subjects.subject_id join exam_group_class_batch_exams on exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id where exam_group_class_batch_exam_subjects.add_to_result = 0 and exam_group_class_batch_exams.exam_group_id=".$group_id;
// //added on 20/11/25
//              $q2 = "SELECT 
//             subjects.id,
//             subjects.name,
//             exam_group_class_batch_exam_subjects.order_id
//         FROM subjects
//         JOIN exam_group_class_batch_exam_subjects 
//             ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
//         JOIN exam_group_class_batch_exams 
//             ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
//         WHERE exam_group_class_batch_exam_subjects.add_to_result = 0
//           AND exam_group_class_batch_exams.exam_group_id = $group_id
//         GROUP BY subjects.id
//         ORDER BY 
//             COALESCE(exam_group_class_batch_exam_subjects.order_id, 9999) ASC,
//             subjects.name ASC";
//    //end         
//             $query2 = $this->db->query($q2);

//             $data['skill_subjects'] = $query2->result_array();
            
          
//             $data['sch_setting'] = $this->sch_setting_detail;
//             $data['session_id'] = $this->input->post('session_id');


//             $q = "SELECT * from exam_groups where id = ".$group_id;
//             $k = $this->db->query($q);
//             $k2 = $k->row_array();

//             $data['examgroup'] = $k2;
//             $data['working_days'] = $k2['description'];
//             $data['min_pass_percent'] = $k2['min_passing_percentage'];

//             #echo "<pre>";print_r( $data['examgroup'] );exit;


//             $g_total_arr = array();

//             $g1 = "SELECT * from exam_group_class_batch_exams where exam_group_id = ".$group_id;
//             $g1_data = $this->db->query($g1);
//             $row_data1 =  $g1_data->row_array();
//             $class_id = $row_data1['class_id'];

//             $studentList = $this->examgroupstudent_model->searchExamStudents($group_id,$class_id ,$data['session_id']);


//             foreach($studentList as $student_value){
                
//                 $g_total = 0;
                
//                 foreach ($data['exams'] as  $e) {
                    
//                     foreach ($data['subjects'] as $s1) {

//                          $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value->student_id."' and exam_group_class_batch_exam_id  =  '".$e['id']."' ";

//                         $x_m = $this->db->query($x);

//                         $x_m_result =  $x_m->row_array();
//                         $exam_group_class_batch_exam_students_id = $x_m_result['id'];

//                         $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$e['id']."'";

//                         $y_m = $this->db->query($y);

//                         $y_m_result = $y_m->row_array();

//                         if(isset($y_m_result['id'])){
                            
//                             $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];
                            
//                             $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                            
//                             $ob_marks= $this->db->query($q_ob_marks);
//                             $ob_mark =  $ob_marks->row_array();


//                             $t = $ob_mark['get_marks'] + $ob_mark['practical_marks']+$ob_mark['project_marks'];
                                                                
//                             $g_total = $g_total + $t;
//                         }

//                     } 
                     
//                 } 

//                 array_push($g_total_arr,array('stud_id' => $student_value->student_id, 'g_total' => $g_total ));
//             }

//             function sortByAmount($x, $y) {
                
//                 return $x['g_total'] - $y['g_total'];
//             }

//             usort($g_total_arr, 'sortByAmount');
            
//             $rank = array_reverse($g_total_arr);
//             $ranks = array();
            
//             foreach ($rank as $r) {

//                 $ranks[$r['stud_id']] = $r['g_total'];
//             }
            
//             $data['ranks'] = $ranks;

//             if($data['g_data_set']['exam_type'] == "coll_grade_system"){ 
//                 //exit('1');
//                 $student_exam_page = $this->load->view('admin/examresult/tbse_print_marksheet', $data, true);

//             }elseif($data['g_data_set']['exam_type'] == "gpa"){ 
//                 //exit('2');
//                 $student_exam_page = $this->load->view('admin/examresult/_upmsp_printmarksheet', $data, true);

//             }else{

//                 //echo "<pre>";print_r( $data['template']->marksheet_type );exit;
//                 //exit('3');
                
//                 if($data['template']->marksheet_type == 'sa1'){

//                     $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);

//                 }else if($data['template']->marksheet_type == 'sa2'){

//                     $student_exam_page = $this->load->view('admin/examresult/sa2_printmarksheet', $data, true);

//                 }else{
//                     //added on 14/11/25
//                     $student_exam_page = $this->load->view('admin/examresult/term1_annual_report', $data, true);
//                     //end
//                     //$student_exam_page = $this->load->view('admin/examresult/jainprintmarksheet', $data, true);
//                 }
            
//             }

//             //echo $student_exam_page;exit();

//             $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            
//             $mpdf = new \Mpdf\Mpdf(); 
            
//             // Set the page margins (adjust these values as needed)
//             $mpdf->SetMargins(5, 0, 5, 0);                                 
//             $mpdf->WriteHTML($student_exam_page);
            
//             $mpdf->Output('student_exam_result.pdf', 'I'); 

//             //echo $student_exam_page;exit();
           
//             //print_r($data);
//         }
//     }

    public function print_final_marksheet() {
    
    ini_set("pcre.backtrack_limit", "5000000");
    
    $data = array();

    $data['total_stud'] = $this->input->post('total_stud');
    $group_id = $this->input->post('exam_group_id_id');
    $data['template'] = $this->marksheet_model->get($this->input->post('marksheet_template'));
    $term = $this->input->post('term'); // Get the selected term

    // added on 11/04/26
    $is_term_extra_enabled = $this->input->post('is_term_extra_enabled');
    if($is_term_extra_enabled === null) {
        // If not in POST, get from template (database)
        $is_term_extra_enabled = isset($data['template']->is_term_extra_enabled) ? $data['template']->is_term_extra_enabled : 0;
    }
    $data['is_term_extra_enabled'] = $is_term_extra_enabled;

    //end
    
    $g = "select * from exam_groups where id = ".$group_id;
    $g_data = $this->db->query($g);
    $data['g_data_set'] =  $g_data->row_array();

    $grade = "select * from grades where exam_type = '".$data['g_data_set']['exam_type']."' ";
    $grade_data = $this->db->query($grade);
    $data['grade_data_set'] =  $grade_data->result_array();

    $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
    $s = implode("," ,$students_array);
   
    $qs = "SELECT students.*, school_houses.house_name 
            FROM students 
            LEFT JOIN school_houses ON students.school_house_id = school_houses.id 
            WHERE students.id IN ($s)";

    $students_data = $this->db->query($qs);
    $students =  $students_data->result_array();

    $data['students'] = $students;
    
    foreach($students_array as $stud){
        // Your existing code for logging
    }
    if($term == 'term1' || $term =='term1_avg'){
    $q = "SELECT * FROM exam_group_class_batch_exams WHERE exam_group_id = '$group_id' and is_active = 1 ORDER BY sort ASC limit 3";
    }elseif($term == 'term2' || $term == 'term2_avg'){
            $q = "SELECT * FROM exam_group_class_batch_exams WHERE exam_group_id = '$group_id' and is_active = 1 ORDER BY sort ASC LIMIT 3 OFFSET 3";
  
    }else{
        $q = "SELECT * FROM exam_group_class_batch_exams WHERE exam_group_id = '$group_id' and is_active = 1 ORDER BY sort ASC";

    }
    
    $query = $this->db->query($q);

    $exams_ids =  $query->result_array();
    $data['exams'] = $exams_ids;

   $q1 = "SELECT 
    subjects.id,
    subjects.name,
    exam_group_class_batch_exam_subjects.default_subject,
    exam_group_class_batch_exam_subjects.order_id
        FROM subjects
        JOIN exam_group_class_batch_exam_subjects 
            ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
        JOIN exam_group_class_batch_exams 
            ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
        WHERE exam_group_class_batch_exam_subjects.add_to_result = 1
        AND exam_group_class_batch_exams.exam_group_id = $group_id
        GROUP BY subjects.id
        ORDER BY 
            COALESCE(exam_group_class_batch_exam_subjects.order_id, 9999) ASC,
            subjects.name ASC";

    $query1 = $this->db->query($q1);

    $data['subjects']  =  $query1->result_array();

    $q2 = "SELECT 
        subjects.id,
        subjects.name,
        exam_group_class_batch_exam_subjects.order_id
    FROM subjects
    JOIN exam_group_class_batch_exam_subjects 
        ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
    JOIN exam_group_class_batch_exams 
        ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
    WHERE exam_group_class_batch_exam_subjects.add_to_result = 0
      AND exam_group_class_batch_exams.exam_group_id = $group_id
    GROUP BY subjects.id
    ORDER BY 
        COALESCE(exam_group_class_batch_exam_subjects.order_id, 9999) ASC,
        subjects.name ASC";
    
    $query2 = $this->db->query($q2);

    $data['skill_subjects'] = $query2->result_array();

    // [2026-07-14] Added for school 2114 CBSE report card: fetch co-scholastic
    // (add_to_result 2/3) and other-scholastic (add_to_result 4) subjects,
    // used by views/admin/examresult/report_card_2114.php.
    $q_co = "SELECT
        subjects.id,
        subjects.name,
        exam_group_class_batch_exam_subjects.order_id
    FROM subjects
    JOIN exam_group_class_batch_exam_subjects
        ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
    JOIN exam_group_class_batch_exams
        ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
    WHERE exam_group_class_batch_exam_subjects.add_to_result IN (2,3)
      AND exam_group_class_batch_exams.exam_group_id = $group_id
    GROUP BY subjects.id
    ORDER BY
        COALESCE(exam_group_class_batch_exam_subjects.order_id, 9999) ASC,
        subjects.name ASC";

    $query_co = $this->db->query($q_co);

    $data['co_scholastic_subjects'] = $query_co->result_array();

    $q_other = "SELECT
        subjects.id,
        subjects.name,
        exam_group_class_batch_exam_subjects.order_id
    FROM subjects
    JOIN exam_group_class_batch_exam_subjects
        ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
    JOIN exam_group_class_batch_exams
        ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
    WHERE exam_group_class_batch_exam_subjects.add_to_result = 4
      AND exam_group_class_batch_exams.exam_group_id = $group_id
    GROUP BY subjects.id
    ORDER BY
        COALESCE(exam_group_class_batch_exam_subjects.order_id, 9999) ASC,
        subjects.name ASC";

    $query_other = $this->db->query($q_other);

    $data['other_scholastic_subjects'] = $query_other->result_array();

    $data['sch_setting'] = $this->sch_setting_detail;
    $data['session_id'] = $this->input->post('session_id');


    $q = "SELECT * from exam_groups where id = ".$group_id;
    $k = $this->db->query($q);
    $k2 = $k->row_array();

    $data['examgroup'] = $k2;
    $data['working_days'] = $k2['description'];
    $data['min_pass_percent'] = $k2['min_passing_percentage'];

    $g_total_arr = array();

    $g1 = "SELECT * from exam_group_class_batch_exams where exam_group_id = ".$group_id;
    $g1_data = $this->db->query($g1);
    $row_data1 =  $g1_data->row_array();
    $class_id = $row_data1['class_id'];
    $section_id = $row_data1['section_id'];

    // [2026-07-14] Added for school 2114 CBSE report card: resolve class/section
    // display name ("I - A") for the student-info block.
    $data['class_name'] = '';
    $data['section_name'] = '';

    $cls_q = "SELECT classes.class, sections.section
        FROM class_sections
        JOIN classes ON classes.id = class_sections.class_id
        JOIN sections ON sections.id = class_sections.section_id
        WHERE class_sections.class_id = '$class_id' AND class_sections.section_id = '$section_id'
        LIMIT 1";
    $cls_row = $this->db->query($cls_q)->row_array();

    if (!empty($cls_row)) {
        $data['class_name'] = $cls_row['class'];
        $data['section_name'] = $cls_row['section'];
    }

    $studentList = $this->examgroupstudent_model->searchExamStudents($group_id,$class_id ,$data['session_id']);

    foreach($studentList as $student_value){
        
        $g_total = 0;
        
        foreach ($data['exams'] as  $e) {
            
            foreach ($data['subjects'] as $s1) {

                 $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value->student_id."' and exam_group_class_batch_exam_id  =  '".$e['id']."' ";

                $x_m = $this->db->query($x);

                $x_m_result =  $x_m->row_array();
                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$e['id']."'";

                $y_m = $this->db->query($y);

                $y_m_result = $y_m->row_array();

                if(isset($y_m_result['id'])){
                    
                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];
                    
                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                    
                    $ob_marks= $this->db->query($q_ob_marks);
                    $ob_mark =  $ob_marks->row_array();

                    $t = $ob_mark['get_marks'] + $ob_mark['practical_marks']+$ob_mark['project_marks'];
                                                        
                    $g_total = $g_total + $t;
                }

            } 
             
        } 

        array_push($g_total_arr,array('stud_id' => $student_value->student_id, 'g_total' => $g_total ));
    }

    function sortByAmount($x, $y) {
        
        return $x['g_total'] - $y['g_total'];
    }

    usort($g_total_arr, 'sortByAmount');
    
    $rank = array_reverse($g_total_arr);
    $ranks = array();
    
    foreach ($rank as $r) {

        $ranks[$r['stud_id']] = $r['g_total'];
    }
    
    $data['ranks'] = $ranks;

    // Determine which view to load based on term and exam type
    if($data['g_data_set']['exam_type'] == "coll_grade_system"){
        $student_exam_page = $this->load->view('admin/examresult/tbse_print_marksheet', $data, true);
    } elseif($data['g_data_set']['exam_type'] == "gpa"){
        $student_exam_page = $this->load->view('admin/examresult/_upmsp_printmarksheet', $data, true);
    } else {
        // Load different views based on selected term
        switch($term) {
            // [2026-07-14] New selectable report option (all schools): CBSE-style
            // Scholastic/Co-Scholastic/Other-Scholastic report card, originally
            // built for school 2114 (Sujatha School - Moinabad). Does not replace
            // or disable any existing report option below.
            case 'cbse_scholastic_report':
                $student_exam_page = $this->load->view('admin/examresult/report_card_2114', $data, true);
                break;
            case 'term1':
                // $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                 $student_exam_page = $this->load->view('admin/examresult/term1_annual_report', $data, true);
                break;
            case 'term1_avg':
                // $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                 $student_exam_page = $this->load->view('admin/examresult/term1_avg_report', $data, true);
                break;
            case 'term2':
                // $student_exam_page = $this->load->view('admin/examresult/sa2_printmarksheet', $data, true);
                 $student_exam_page = $this->load->view('admin/examresult/term2_annual_report', $data, true);
                break;
            case 'term2_avg':
                // $student_exam_page = $this->load->view('admin/examresult/sa2_printmarksheet', $data, true);
                 $student_exam_page = $this->load->view('admin/examresult/term2_avg_report', $data, true);
                break;
            case 'annual':
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet', $data, true);
                //  $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                break;
            case 'annual_avg':
                $student_exam_page = $this->load->view('admin/examresult/annual_avg_report', $data, true);
                //  $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                break;
            case 'annual_tot':
                $student_exam_page = $this->load->view('admin/examresult/annual_tot_report', $data, true);
                //  $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                break;
            case 'annual_tot_avg':
                $student_exam_page = $this->load->view('admin/examresult/annual_tot_avg_report', $data, true);
                //  $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                break;
            case 'all_fa_avg_sa2':
                $student_exam_page = $this->load->view('admin/examresult/all_fa_avg_sa2_report', $data, true);
                //  $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                break;
            case 'annual_all_fa_avg':
                $student_exam_page = $this->load->view('admin/examresult/annual_all_fas_with_avg_report', $data, true);
                //  $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                break;
            default:
                // Fallback to default view
                if($data['template']->marksheet_type == 'sa1'){
                    $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                } else if($data['template']->marksheet_type == 'sa2'){
                    $student_exam_page = $this->load->view('admin/examresult/sa2_printmarksheet', $data, true);
                } else {
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet', $data, true);
                }
                break;
        }
    }

    $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
    
    $mpdf = new \Mpdf\Mpdf(); 
    
    // Set the page margins (adjust these values as needed)
    $mpdf->SetMargins(5, 0, 5, 0);                                 
    $mpdf->WriteHTML($student_exam_page);
    
    $mpdf->Output('student_exam_result.pdf', 'I'); 
}
//end

    public function final_marksheet() {
        
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/final_marksheet');
        
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        
        $this->form_validation->set_rules('marksheet', $this->lang->line('marksheet'), 'trim|required|xss_clean');
       
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {

            $exam_group_id = $this->input->post('exam_group_id');

            $g = "select * from exam_groups where id = ".$exam_group_id;
            $g_data = $this->db->query($g);
            $row_data =  $g_data->row_array();
            $session_id = $row_data['session_id'];

            $g1 = "select * from exam_group_class_batch_exams where exam_group_id = ".$exam_group_id;
            $g1_data = $this->db->query($g1);
            $row_data1 =  $g1_data->row_array();
            $class_id = $row_data1['class_id'];

            $data['session_id'] = $session_id;
            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $class_id ,$session_id);
            //there is error on this line

            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id ,true);

            $data['exam_group_id'] = $exam_group_id;
        }

        $data['sch_setting'] = $this->sch_setting_detail;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/final_marksheet', $data);
        $this->load->view('layout/footer', $data);
    }

    public function marksheet_summary() {
        
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/marksheet_summary');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;


        $t = $this->db->get('message_template');
        $data['t'] = $t->result_array();


        $this->form_validation->set_rules('marksheet', $this->lang->line('marksheet'), 'trim|required|xss_clean');
       
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {

            $exam_group_id = $this->input->post('exam_group_id');

            $g = "select * from exam_groups where id = ".$exam_group_id;
            $g_data = $this->db->query($g);
            $row_data =  $g_data->row_array();
            $session_id = $row_data['session_id'];

            $g1 = "select * from exam_group_class_batch_exams where exam_group_id = ".$exam_group_id;
            $g1_data = $this->db->query($g1);
            $row_data1 =  $g1_data->row_array();
            $class_id = $row_data1['class_id'];

            $data['session_id'] = $session_id;
            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudents($exam_group_id,$class_id ,$session_id);

            //echo '<pre>';print_r($data['studentList']);exit();

            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id ,true);

            $data['exam_group_id'] = $exam_group_id;

        }
        $data['sch_setting'] = $this->sch_setting_detail;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/marksheet_summary', $data);
        $this->load->view('layout/footer', $data);
    }


    public function print_marksheet_summary() {
        
        // $this->form_validation->set_error_delimiters('', '');
        // $this->form_validation->set_rules('exam_connection_id', $this->lang->line('group'), 'required|trim|xss_clean');
      
        // $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        
        $data = array();

        // if ($this->form_validation->run() == false) {
        //     $data = array(
                
        //     );
        //     $array = array('status' => 0, 'error' => $data);
        //     echo json_encode($array);
        // } else 
        {


            $data['total_stud'] = $this->input->post('total_stud');
            $group_id = $this->input->post('exam_group_id_id');

             $g1 = "select * from exam_group_class_batch_exams where exam_group_id = ".$group_id;
            $g1_data = $this->db->query($g1);
            $row_data1 =  $g1_data->row_array();
            $class_id = $row_data1['class_id'];

            $data['template'] = $this->marksheet_model->get($this->input->post('marksheet_template'));
            $exam_connection_id = 1;

            $g = "select * from exam_groups where id = ".$group_id;
            $g_data = $this->db->query($g);
            $data['g_data_set'] =  $g_data->row_array();

            $grade = "select * from grades where exam_type = '".$data['g_data_set']['exam_type']."' ";
            $grade_data = $this->db->query($grade);
            $data['grade_data_set'] =  $grade_data->result_array();


            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
            $s = implode("," ,$students_array);
           
            $qs = "select * from students where id IN ($s)";
            $students_data = $this->db->query($qs);
            $students =  $students_data->result_array();

            $data['students'] = $students;
              $q = "SELECT id,exam_group_id,exam FROM `exam_group_class_batch_exams` WHERE `exam_group_id` = '$group_id' and is_active = 1 ";
            
            $query = $this->db->query($q);

            $exams_ids =  $query->result_array();
            $data['exams'] = $exams_ids;
            
            
            $q1 = "select DISTINCT(subjects.name),subjects.id from subjects join exam_group_class_batch_exam_subjects on subjects.id = exam_group_class_batch_exam_subjects.subject_id join exam_group_class_batch_exams on exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id where exam_group_class_batch_exam_subjects.add_to_result = 1 and exam_group_class_batch_exams.exam_group_id =  ".$group_id;
             $query1 = $this->db->query($q1);

            $data['subjects']  =  $query1->result_array();

            $q2 = "select DISTINCT(subjects.name),subjects.id from subjects join exam_group_class_batch_exam_subjects on subjects.id = exam_group_class_batch_exam_subjects.subject_id join exam_group_class_batch_exams on exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id where exam_group_class_batch_exam_subjects.add_to_result = 0 and exam_group_class_batch_exams.exam_group_id =  ".$group_id;
             $query2 = $this->db->query($q2);

            $data['skill_subjects']  =  $query2->result_array();
            

          
            $data['sch_setting'] = $this->sch_setting_detail;
            $data['session_id'] = $this->input->post('session_id');


             $g_total_arr = array();


            $studentList = $this->examgroupstudent_model->searchExamStudents($group_id,$class_id ,$data['session_id']);


            foreach($studentList as $student_value){
                $g_total = 0;
                foreach ($data['exams'] as  $e) {
                    foreach ($data['subjects'] as $s1) {

                         $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value->student_id."' and exam_group_class_batch_exam_id  =  '".$e['id']."' ";

                                                    $x_m= $this->db->query($x);

                                                    $x_m_result =  $x_m->row_array();
                                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];



                                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$e['id']."'";

                                                    $y_m= $this->db->query($y);

                                                    $y_m_result =  $y_m->row_array();

                                                    

                                                    if(isset($y_m_result['id'])){
                                                        $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];
                                                         $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    $ob_marks= $this->db->query($q_ob_marks);
                                                    $ob_mark =  $ob_marks->row_array();

                                                                
                                                                    $t = $ob_mark['get_marks'] + $ob_mark['practical_marks']+$ob_mark['project_marks'];
                                                                
                                                                 $g_total = $g_total + $t;
                                                    }

                                                     
                                                            
                    } 
                     
                } 
            
            array_push($g_total_arr,array('stud_id' => $student_value->student_id, 'g_total' => $g_total ));
            
             // $data_cert=array(
             //                 'userid'=>$stud,
             //                 'exam_id'=>$post_exam_id,
             //                 'published_date'=>date('d-m-Y')
             //                 );
            
            
             // $this->db->insert('userresult_marksheet_log', $data_cert);
            }

            //print_r($g_total_arr);

            // $rank = array_column($g_total_arr, 'g_total');
            // array_multisort($rank, SORT_DESC, $g_total_arr);
            // print_r($rank);
            
            function sortByAmount($x, $y) {
                
                return $x['g_total'] - $y['g_total'];
            }

            usort($g_total_arr, 'sortByAmount');
            $rank = array_reverse($g_total_arr);
            $ranks =array();
            
            foreach ($rank as $r) {

                $ranks[$r['stud_id']] = $r['g_total'];
            }
            
            $data['ranks'] = $ranks;

            $student_exam_page = $this->load->view('admin/examresult/print_marksheet_summary', $data, true);
          
            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            
            $a = array( 'mode' => 'utf-8','format' => 'A4-L','orientation' => 'L');
            
            $mpdf = new \Mpdf\Mpdf($a);                                   
            $mpdf->WriteHTML($student_exam_page);
            $mpdf->Output(); 

            //echo $student_exam_page;
           
            //print_r($data);
            
        }
    }

    public function submit_scholer_form(){
        if(isset($_POST['stud_id'])){
            $crr = $this->current_session;
            $q  = array(
                'working_days' => $_POST['w'] ,
                'present_days' => $_POST['p'] ,
                'conduct' => $_POST['c'] ,
            );

            $where  = array('session_id' => $crr , 'student_id' => $_POST['stud_id'] );
            $this->db->where($where);
            $this->db->update('student_session',$q);

            echo "Successfully Added";
        }
    }

    public function scholar_register_form()
    {
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/scholar_register_form');
        $data['title']           = 'Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['fields']          = $this->customfield_model->get_custom_fields('students', 1);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;

        $userdata = $this->customlib->getUserData();
        $carray   = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
      
        $button = $this->input->post('search');
//        if ($this->input->server('REQUEST_METHOD') == "GET") {
     if(0){
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearch', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = '';//$this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                   if(!empty($this->input->post('class_id'))){
                        $data['searchby']    = "filter";
                        $data['class_id']    = $this->input->post('class_id');
                        $data['section_id']  = $this->input->post('section_id');
                        $data['search_text'] = $this->input->post('search_text');
                        $resultlist          = $this->student_model->searchByClassSection($class, $section);
                        $data['resultlist']  = $resultlist;
                        $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                   }else{
                     $data['search_text'] = '';
                     
                        $data['resultlist']  = $this->student_model->searchByClassSection('', '');
                        $data['title']       = 'Student Details for all Students';
                   }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    $resultlist          = $this->student_model->searchFullText($data['search_text'], $carray);
                    $data['resultlist']  = $resultlist;
                    $data['title']       = 'Search Details: ' . $data['search_text'];
                }
            }

            $this->load->view('layout/header', $data);
            $this->load->view('admin/examresult/scholar_register_form', $data);
            $this->load->view('layout/footer', $data);
        }
    }

}

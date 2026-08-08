 <?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examgroup extends Admin_Controller {

    public $exam_type = array();
    private $sch_current_session = "";

    public function __construct() {
        parent::__construct();
        $this->load->library('encoding_lib');
        $this->load->library('mailsmsconf');
        $this->load->library('pushnotification');
        $this->load->model("student_model");
        $this->load->model("notification_model");
        $this->exam_type = $this->config->item('exam_type');
        $this->sch_current_session = $this->setting_model->getCurrentSession();
        $this->attendence_exam = $this->config->item('attendence_exam');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->smsconfig_detail = $this->smsconfig_model->get();
    }

    public function exportformat() {
        $this->load->helper('download');
        $filepath = "./backend/import/import_marks_sample_file.csv";
        $data = file_get_contents($filepath);
        $name = 'import_marks_sample_file.csv';
        force_download($name, $data);
    }

    public function uploadfile() {

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        if ($this->form_validation->run() == false) {
            $data = array(
                'file' => form_error('file'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $return_array = array();
//====================
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {

                $fileName = $_FILES["file"]["tmp_name"];
                if (isset($_FILES["file"]) && !empty($_FILES['file']['name']) && $_FILES["file"]["size"] > 0) {

                    $file = fopen($fileName, "r");
                    $flag = true;
                    while (($column = fgetcsv($file, 10000, ",")) !== false) {
                        if ($flag) {
                            $flag = false;
                            continue;
                        }
                        if (trim($column['0']) != "" && trim($column['1']) != "" && trim($column['2']) != "" && trim($column['3']) != "") {
                            $return_array[] = json_encode(
                                    array(
                                        'adm_no' => $column['0'],
                                        'attendence' => $column['1'],
                                        'marks' => number_format($column['2'], 2, '.', ''),
                                        'practical_marks' => number_format($column['3'], 3, '.', ''),
                                        'project_marks' => number_format($column['4'], 4, '.', ''),
                                        'note' => $this->encoding_lib->toUTF8($column['5']),
                                    )
                            );
                        }
                    }
                }

                $array = array('status' => '1', 'error' => '', 'student_marks' => $return_array);
                echo json_encode($array);
            }
            //=============
        }
    }

    public function handle_upload() {

        $image_validate = $this->config->item('csv_validate');

        if (isset($_FILES["file"]) && !empty($_FILES['file']['name']) && $_FILES["file"]["size"] > 0) {

            $file_type = $_FILES["file"]['type'];
            $file_size = $_FILES["file"]["size"];
            $file_name = $_FILES["file"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mtype = finfo_file($finfo, $_FILES['file']['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mtype, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_upload', 'File Type Not Allowed');
                return false;
            }

            if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_upload', 'Extension Not Allowed');
                return false;
            }
            if ($file_size > $image_validate['upload_size']) {
                $this->form_validation->set_message('handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                return false;
            }

            return true;
        } else {
            $this->form_validation->set_message('handle_upload', 'Please choose a file to upload.');
            return false;
        }
    }

    public function index() {

        if (!$this->rbac->hasPrivilege('exam_group', 'can_view')) {
            
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examgroup');
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_type', $this->lang->line('exam') . " " . $this->lang->line('type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            
        } else {
            
            $is_active = 0;

            if (!empty($_FILES['signature']['name'])) {
                
                $config['upload_path'] = 'uploads/marksheet/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';

                $file_name = $_FILES['signature']['name'];

                $config['file_name'] = $_SESSION['school_id'].'_'."marksheet" . $insert_id;
                
                //Load upload library and initialize configuration
                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('signature')) {
                    
                    $uploadData = $this->upload->data();
                    $signature = $uploadData['file_name'];
                
                } else {
                    $signature = '';
                }
            }

            $data = array(
                'name' => $this->input->post('name'),
                'exam_type' => $this->input->post('exam_type'),
                'min_passing_percentage' => $this->input->post('min_passing_percentage'),
                'is_active' => $is_active,
                'description' => $this->input->post('description'),
                'session_id' => $this->sch_current_session,
                'class_teacher_signature' => $signature ?? '',

            );

            $insert_id = $this->examgroup_model->add($data);

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            
            redirect('admin/examgroup/index');
        }

        $session_id = $this->setting_model->getCurrentSession();
        $examgroup_result = $this->examgroup_model->get(null,$session_id);
//added on 10/12/25
        foreach ($examgroup_result as &$eg) {
    $eg->total_working_days =
        (int)$eg->description +                 // January
        (int)$eg->february_working_days +
        (int)$eg->march_working_days +
        (int)$eg->april_working_days +
        (int)$eg->may_working_days +
        (int)$eg->june_working_days +
        (int)$eg->july_working_days +
        (int)$eg->august_working_days +
        (int)$eg->september_working_days +
        (int)$eg->october_working_days +
        (int)$eg->november_working_days +
        (int)$eg->december_working_days;
}
//end
        $data['examgrouplist'] = $examgroup_result;

        $class = $this->class_model->get();
        $data['classlist'] = $class;

        $session = $this->session_model->get();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/examgroupList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getExamByExamgroup() {
        $exam_group_id = $this->input->post('exam_group_id');
        $data = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);
        echo json_encode($data);
    }

    public function deleteExam() {

        $data['title'] = 'deleteExam';
        $id = $this->input->post('id');
        if (!$this->examgroup_model->delete_exam($id)) {
            echo json_encode(array('status' => 0, 'message' => $this->lang->line('something_wrong')));
        } else {
            echo json_encode(array('status' => 1, 'message' => $this->lang->line('record_deleted_successfully')));
        }
    }

    public function exam($id) {
        $data = array();
        $data['examgroupDetail'] = $this->examgroup_model->getExamByID($id);
        $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        $data['current_session'] = $this->sch_current_session;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/exam', $data);
        $this->load->view('layout/footer', $data);
    }

    public function examresult($id) {
        $data = array();

        $data['id'] = $id;
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $exam_subject_id = $this->input->post('exam_group_class_batch_exam_subject_id');
            $class_id = $this->input->post('class_id');
            $batch_id = $this->input->post('batch_id');
            $data['class_id'] = $this->input->post('class_id');
            $data['batch_id'] = $this->input->post('batch_id');
            $data['exam_group_class_batch_exam_subject_id'] = $this->input->post('exam_group_class_batch_exam_subject_id');

            $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);
            $resultlist = $this->batchsubject_model->examGroupExamResult($class_id, $batch_id, $id);

            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/examresult', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addmark($id) {
        $data = array();

        $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);
        $data['id'] = $id;
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $exam_subject_id = $this->input->post('exam_group_class_batch_exam_subject_id');
            $data['exam_group_class_batch_exam_subject_id'] = $this->input->post('exam_group_class_batch_exam_subject_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $session_id = $this->input->post('session_id');
            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');
            $data['session_id'] = $this->input->post('session_id');
            $resultlist = $this->examgroupstudent_model->examGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id);
            $subject_detail = $this->batchsubject_model->getExamSubject($exam_subject_id);
            $data['subject_detail'] = $subject_detail;
            $data['attendence_exam'] = $this->attendence_exam;
            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/addmark', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id) {
        if (!$this->rbac->hasPrivilege('exam_group', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Delete Batch';
        $this->examgroup_model->remove($id);
        redirect('admin/examgroup');
    }

     public function edit($id) {
        
        if (!$this->rbac->hasPrivilege('exam', 'can_edit')) {
            access_denied();
        }
        
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;

        $class = $this->class_model->get();
        $data['classlist'] = $class;


        $data['id'] = $id;
        $examgroup = $this->examgroup_model->get($id);
        $data['examgroup'] = $examgroup;
        $data['examType'] = $this->exam_type;
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required|xss_clean');
        //    $this->form_validation->set_rules('session_id', $this->lang->line('name'), 'trim|required|xss_clean');
        //added on 10/12/25
        $examgrouplist = $this->examgroup_model->get();
        foreach ($examgrouplist as &$eg) {
            $eg->total_working_days =
                (int)$eg->description +
                (int)$eg->february_working_days +
                (int)$eg->march_working_days +
                (int)$eg->april_working_days +
                (int)$eg->may_working_days +
                (int)$eg->june_working_days +
                (int)$eg->july_working_days +
                (int)$eg->august_working_days +
                (int)$eg->september_working_days +
                (int)$eg->october_working_days +
                (int)$eg->november_working_days +
                (int)$eg->december_working_days;
        }
        $data['examgrouplist'] = $examgrouplist;

        //end

        if ($this->form_validation->run() == false) {
            
            $this->load->view('layout/header', $data);
            $this->load->view('admin/examgroup/examgroupEdit', $data);
            $this->load->view('layout/footer', $data);
        
        } else {
            
            $is_active = 0;

            if (!empty($_FILES['signature']['name'])) {
                
                $config['upload_path'] = 'uploads/marksheet/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';

                $file_name = $_FILES['signature']['name'];

                $config['file_name'] = $_SESSION['school_id'].'_'."marksheet" . $insert_id;
                
                //Load upload library and initialize configuration
                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('signature')) {
                    
                    $uploadData = $this->upload->data();
                    $signature = $uploadData['file_name'];
                
                } else {
                    
                    $signature = '';
                }
            }

            // $data = array(
            //     'id' => $this->input->post('id'),
            //     'name' => $this->input->post('name'),
            //     'exam_type' => $this->input->post('exam_type'),
            //     'is_active' => $is_active,
            //     'description' => $this->input->post('description'),
            //     'class_teacher_signature' => $signature ?? '',
            //     'min_passing_percentage' => $this->input->post('min_passing_percentage'),
            //     // 'session_id' => $this->input->post('session_id'),
            // );  
            
            //ADDING DATA FOR MONTHWISE REPORT TO SHOW ONLY THAT MONTH UP CODE IS ORIGINAL 22-09(DATE)
//             $data = array(
//     'id' => $this->input->post('id'),
//     'name' => $this->input->post('name'),
//     'exam_type' => $this->input->post('exam_type'),
//     'is_active' => $is_active,
//     'description' => $this->input->post('january_working_days'), // January
//     'february_working_days' => $this->input->post('february_working_days'),
//     'march_working_days' => $this->input->post('march_working_days'),
//     'april_working_days' => $this->input->post('april_working_days'),
//     'may_working_days' => $this->input->post('may_working_days'),
//     'june_working_days' => $this->input->post('june_working_days'),
//     'july_working_days' => $this->input->post('july_working_days'),
//     'august_working_days' => $this->input->post('august_working_days'),
//     'september_working_days' => $this->input->post('september_working_days'),
//     'october_working_days' => $this->input->post('october_working_days'),
//     'november_working_days' => $this->input->post('november_working_days'),
//     'december_working_days' => $this->input->post('december_working_days'),
//     'class_teacher_signature' => $signature ?? '',
//     'min_passing_percentage' => $this->input->post('min_passing_percentage'),
// );

$data = array(
    'id' => $this->input->post('id'),
    'name' => $this->input->post('name'),
    'exam_type' => $this->input->post('exam_type'),
    'is_active' => $is_active,
    'description' => $this->input->post('january_working_days'), // January
    'february_working_days' => $this->input->post('february_working_days'),
    'march_working_days' => $this->input->post('march_working_days'),
    'april_working_days' => $this->input->post('april_working_days'),
    'may_working_days' => $this->input->post('may_working_days'),
    'june_working_days' => $this->input->post('june_working_days'),
    'july_working_days' => $this->input->post('july_working_days'),
    'august_working_days' => $this->input->post('august_working_days'),
    'september_working_days' => $this->input->post('september_working_days'),
    'october_working_days' => $this->input->post('october_working_days'),
    'november_working_days' => $this->input->post('november_working_days'),
    'december_working_days' => $this->input->post('december_working_days'),
    'subject_heading_1' => $this->input->post('subject_type_title_1'),
    'subject_heading_2' => $this->input->post('subject_type_title_2'),
    'subject_heading_3' => $this->input->post('subject_type_title_3'),
    'subject_heading_4' => $this->input->post('subject_type_title_4'),
    'class_teacher_signature' => $signature ?? '',
    'min_passing_percentage' => $this->input->post('min_passing_percentage'),
);


            //END


            $insert_id = $this->examgroup_model->add($data);

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/examgroup/index');
        }
    }

    public function getByClassSection() {
        $section_id = $this->input->post('section_id');
        $data = $this->examgroup_model->getStudentBatch($section_id);
        echo json_encode($data);
    }

    public function addexam($id) {

        if (!$this->rbac->hasPrivilege('exam', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examgroup');
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';

        $class = $this->class_model->get();
        $data['classlist'] = $class;

        $data['examType'] = $this->exam_type;
        $session = $this->session_model->get();

        $data['sessionlist'] = $session;
        $subjectlist = $this->subject_model->get();
        $data['subjectlist'] = $subjectlist;

        $data['current_session'] = $this->sch_current_session;
        $data['examgroup'] = $this->examgroup_model->get($id);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/addexam', $data);
        $this->load->view('layout/footer', $data);
    }
//export excel code adding
// public function exportmarks($exam_group_class_batch_exam_subject_id)
// {
//     if (!$this->rbac->hasPrivilege('exam_marks', 'can_view')) {
//         access_denied();
//     }

//     $this->load->model('examgroupstudent_model');
//     $this->load->library('excel'); 

//     $resultlist = $this->examgroupstudent_model->getMarksBySubject($exam_group_class_batch_exam_subject_id);

//     if (empty($resultlist)) {
//         show_error('No marks found for this subject.');
//     }

//     $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
//     $sheet = $spreadsheet->getActiveSheet();

//     $headers = ['Admission No','Roll No','Student Name','Theory','O.Marks','P.Marks','W.Marks','PA.Marks','Attendance','Is Available','Note','Father Name','Category','Gender'];
//     $col = 'A';
//     foreach ($headers as $header) {
//         $sheet->setCellValue($col.'1', $header);
//         $col++;
//     }

 
//     $row = 2;
//     foreach ($resultlist as $student) {
//         $sheet->setCellValue('A'.$row, $student['admission_no']);
//         $sheet->setCellValue('B'.$row, $student['roll_no']);
//         $sheet->setCellValue('C'.$row, $student['student_name']);
//         $sheet->setCellValue('D'.$row, $student['exam_group_exam_result_get_marks']);
//         $sheet->setCellValue('E'.$row, $student['exam_group_exam_result_practical_marks']);
//         $sheet->setCellValue('F'.$row, $student['exam_group_exam_result_project_marks']);
//         $sheet->setCellValue('G'.$row, $student['exam_group_exam_result_written_marks']);
//         $sheet->setCellValue('H'.$row, $student['exam_group_exam_result_project_activity_marks']);
//         $sheet->setCellValue('I'.$row, $student['exam_group_exam_result_attendance']);
//         $sheet->setCellValue('J'.$row, ($student['exam_group_exam_result_is_available']==1 ? 'Yes' : 'No'));
//         $sheet->setCellValue('K'.$row, $student['exam_group_exam_result_note']);
//         $sheet->setCellValue('L'.$row, $student['father_name']);
//         $sheet->setCellValue('M'.$row, $student['category']);
//         $sheet->setCellValue('N'.$row, $student['gender']);
//         $row++;
//     }

//     $filename = 'Marks_Report_'.$exam_group_class_batch_exam_subject_id.'.xlsx';
//     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//     header("Content-Disposition: attachment; filename=\"$filename\"");
//     header('Cache-Control: max-age=0');

//     $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
//     $writer->save('php://output');
//     exit;
// }

//end
    public function getNotAppliedDiscount($student_session_id) {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }

    public function subjectstudent() {
        
        $this->form_validation->set_error_delimiters('<p>', '</p>');
        $this->form_validation->set_rules('recordid', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('subject_id', $this->lang->line('subject'), 'required|trim|xss_clean');
        
        $userdata = $this->customlib->getUserData();
        $role_id = $userdata["role_id"];
        $can_edit = 1;
        
        if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            
            $myclasssubjects = $this->subjecttimetable_model->canAddExamMarks($userdata["id"], $this->input->post('class_id'), $this->input->post('section_id'), $this->input->post('teachersubject_id'));
            
            $can_edit = $myclasssubjects;
        }


        if ($this->form_validation->run() == false) {
            
            $data = array(
                'recordid' => form_error('class_id'),
                'subject_id' => form_error('subject_id'),
            );
            
            $array = array('status' => 0, 'error' => $data);
            
            echo json_encode($array);
        
        } elseif ($can_edit == 0) {
            
            $msg = array('lesson' => $this->lang->line('not_authoried'));
            $array = array('status' => 0, 'error' => $msg);
            echo json_encode($array);
        
        } else {

            $other_data = $this->examgroup_model->getBatch($this->input->post('recordid'));

            $exam_subject_id = $this->input->post('subject_id');
            $data['exam_group_class_batch_exam_subject_id'] = $exam_subject_id;
            $class_id = $other_data->class_id;
            $section_id = $other_data->section_id;
            $session_id = $other_data->session_id;
            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');
            $data['session_id'] = $this->input->post('session_id');
            //added on 17/11/25
            // $data['th_max_marks'] = $this->input->post('th_max_marks');
            // $data['practical_marks'] = $this->input->post('practical_marks');
            // $data['project_marks'] = $this->input->post('project_marks');
            // $data['written_marks'] = $this->input->post('written_marks');
            // $data['project_activity'] = $this->input->post('project_activity');
            //end
            $resultlist = $this->examgroupstudent_model->examGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id);

            $subject_detail = $this->batchsubject_model->getExamSubject($exam_subject_id);
 
            $data['subject_detail']  = $subject_detail;
            $data['attendence_exam'] = $this->attendence_exam;
            $data['resultlist']      = $resultlist;
            $data['sch_setting']     = $this->sch_setting_detail;


            $student_exam_page = $this->load->view('admin/examgroup/_partialstudentmarkEntry', $data, true);

            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }

    public function examstudent() {

        $this->form_validation->set_error_delimiters('<li>', '</li>');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'required|trim|xss_clean');
      
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting'] = $this->sch_setting_detail;
        if ($this->form_validation->run() == false) {
            $msg = array(
                'class_id' => form_error('class_id'),
                'section_id' => form_error('section_id'),
                    // 'exam_id'    => form_error('exam_id'),
            );
            $array = array('status' => 0, 'error' => $msg);
            echo json_encode($array);
        } else {

            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');
            if($this->input->post('exam_id')){
                $e_id = $this->input->post('exam_id');
            }
            else{
                $group_id = $this->input->post('group_id');
                $g = "select * from exam_group_class_batch_exams where exam_group_id = ".$group_id;
                $g_data = $this->db->query($g);
                $exam =  $g_data->row_array();

                $e_id = $exam['id'];
                if($e_id == ""){
                    $array = array('status' => '0', 'error' => 'please add exam first');
                    echo json_encode($array);
                    exit();
                }
            }
            $data['exam_id'] = $e_id;
            $resultlist = $this->examstudent_model->searchExamStudents($data['class_id'], $data['section_id'], $data['exam_id']);

            $data['resultlist'] = $resultlist;
            
            $student_exam_page = $this->load->view('admin/examgroup/_partialexamstudent', $data, true);

            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }
 
    public function ajax_add_exam(){


        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam', $this->lang->line('exam'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            
            $data = array('exam' => form_error('exam'));
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        
        } else {
            
            $exam_id = $this->input->post('exam_id');
            $is_active = $this->input->post('is_active') ? 1 : 0;
            $is_publish = $this->input->post('is_publish') ? 1 : 0;

            $session_data = $this->examgroup_model->get($this->input->post('exam_group_id'));

            $postarray = array(
                'exam' => $this->input->post('exam'),
                'exam_group_id' => $this->input->post('exam_group_id'),
                'session_id' => $session_data->session_id,
                'is_active' => $is_active,
                'is_publish' => $is_publish,
                'description' => $this->input->post('description'),
            );

            if ($exam_id != 0) {
                $postarray['id'] = $exam_id;
            }

            $inserted_id = $this->examgroup_model->add_exam($postarray);
            $exam_data = $this->examgroup_model->getExamByID($inserted_id);

            if ($is_publish) {
                
                $exam_students = $this->examgroupstudent_model->searchExamStudentsByExam($inserted_id);
                $student_exams = array('exam' => $exam_data, 'exam_result' => $exam_students);
                $s = $this->mailsmsconf->mailsms('exam_result', $student_exams);


                // send push notifications
                
                $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
                $notificationTemplate = $this->notification_model->getTemplateMessageById(2);

                foreach ($exam_students as $student) {
                    
                    $exmData = array(
                        'student_name' => $student->firstname,
                        'exam_roll_no' => $student->exam_roll_no,
                        'exam' => $this->input->post('exam'),
                    );
                    
                    $messageBody = $this->notification_model->generateTemplateMessage($exmData, $notificationTemplate);
                    $messageArr = ['title' => 'Exam Result', 'body' => $messageBody];

                    $this->pushnotification->sendPushNotification($student->app_key, $messageArr, 'Exam Result', $API_ACCESS_KEY);

                    if (!empty($student->mobileno)) {

                        $post_data = array(
                            "number"       => "91".$student->mobileno, // Replace with the recipient's phone number
                            "type"         => "text",
                            "message"      => $messageBody,
                            "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id, // Replace with your instance ID
                            "access_token" => $this->smsconfig_detail[0]->wa_access_token
                        );

                        $this->pushnotification->sendWhatsappMessage($post_data);
                        //send whatsapp message
                    }
                }
                // send push notifications
            }

            $message = ($exam_id != 0) ? $this->lang->line('update_message') : $this->lang->line('success_message');
            $array = array('status' => '1', 'error' => '', 'message' => $message);
            echo json_encode($array);
        }
    }
    
//adding data to show stu automatically 08-06-26
    // public function ajaxaddexam() {


    //     $this->form_validation->set_error_delimiters('', '');
    //     $this->form_validation->set_rules('exam', $this->lang->line('exam'), 'required|trim|xss_clean');

    //     if ($this->form_validation->run() == false) {
            
    //         $data = array('exam' => form_error('exam'));
            
    //         $array = array('status' => 0, 'error' => $data);
    //         echo json_encode($array);

    //     } else {

    //         $exam_id = $this->input->post('exam_id');
    //         $is_active = $this->input->post('is_active');
    //         $is_publish = $this->input->post('is_publish');

    //         if (isset($is_active)) {
    //             $is_active = 1;
    //         } else {
    //             $is_active = 0;
    //         }

    //         if (isset($is_publish)) {
    //             $is_publish = 1;
    //         } else {
    //             $is_publish = 0;
    //         }

    //         $session_data = $this->examgroup_model->get($this->input->post('exam_group_id'));

    //         $postarray = array(
    //             'exam' => $this->input->post('exam'),
    //             'exam_group_id' => $this->input->post('exam_group_id'),
    //             'session_id' => $session_data->session_id,
    //             'is_active' => $is_active,
    //             'is_publish' => $is_publish,
    //             'description' => $this->input->post('description'),
    //         );

    //         if ($exam_id != 0) {
                
    //             $postarray['id'] = $exam_id;
    //         }

    //         $inserted_id = $this->examgroup_model->add_exam($postarray);
    //         $exam_data = $this->examgroup_model->getExamByID($exam_id);
            
    //         if ($is_publish) {

    //             $exam_students = $this->examgroupstudent_model->searchExamStudentsByExam($exam_id);
    //             $student_exams = array('exam' => $exam_data, 'exam_result' => $exam_students);


    //             if (!empty($exam_students)) {
                    

    //                 // send push notifications
                
    //                 $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
    //                 $notificationTemplate = $this->notification_model->getTemplateMessageById(2);

    //                 foreach ($exam_students as $student) {
                        
    //                     $exmData = array(
    //                         'student_name' => $student->firstname,
    //                         'exam_roll_no' => $student->exam_roll_no,
    //                         'exam'         => $this->input->post('exam'),
    //                     );
                        
    //                     $messageBody = $this->notification_model->generateTemplateMessage($exmData, $notificationTemplate);
    //                     $messageArr = ['title' => 'Exam Result', 'body' => $messageBody];

    //                     $this->pushnotification->sendPushNotification($student->app_key, $messageArr, 'Exam Result', $API_ACCESS_KEY);
    //                 }
                    
    //                 // send push notifications

    //             }
        
    //             $s = $this->mailsmsconf->mailsms('exam_result', $student_exams);
    //         }

    //         if ($exam_id != 0) {
    //             $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('update_message'));
    //         } else {
    //             $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
    //         }

    //         echo json_encode($array);
    //     }
    // }
      public function ajaxaddexam() {

    $this->form_validation->set_error_delimiters('', '');
    $this->form_validation->set_rules('exam', $this->lang->line('exam'), 'required|trim|xss_clean');

    if ($this->form_validation->run() == false) {
        
        $data = array('exam' => form_error('exam'));
        
        $array = array('status' => 0, 'error' => $data);
        echo json_encode($array);

    } else {

        $exam_id = $this->input->post('exam_id');
        $is_active = $this->input->post('is_active');
        $is_publish = $this->input->post('is_publish');
        $exam_group_id = $this->input->post('exam_group_id');

        if (isset($is_active)) {
            $is_active = 1;
        } else {
            $is_active = 0;
        }

        if (isset($is_publish)) {
            $is_publish = 1;
        } else {
            $is_publish = 0;
        }

        $session_data = $this->examgroup_model->get($exam_group_id);
        
        // Get class_id and section_id from any existing exam in this group
        $existing_exam = $this->db->select('class_id, section_id')
            ->from('exam_group_class_batch_exams')
            ->where('exam_group_id', $exam_group_id)
            ->where('class_id IS NOT NULL')
            ->limit(1)
            ->get()
            ->row();
        
        $class_id = isset($existing_exam->class_id) ? $existing_exam->class_id : null;
        $section_id = isset($existing_exam->section_id) ? $existing_exam->section_id : null;

        $postarray = array(
            'exam' => $this->input->post('exam'),
            'exam_group_id' => $exam_group_id,
            'session_id' => $session_data->session_id,
            'class_id' => $class_id,
            'section_id' => $section_id,
            'is_active' => $is_active,
            'is_publish' => $is_publish,
            'description' => $this->input->post('description'),
        );

        if ($exam_id != 0) {
            $postarray['id'] = $exam_id;
        }

        $inserted_id = $this->examgroup_model->add_exam($postarray);
        
        // ========== AUTO-ASSIGN STUDENTS TO NEW EXAM ==========
        if ($exam_id == 0 && $inserted_id && $class_id && $section_id) {
            
            // Get all students from student_session for this class and section
            $this->db->select('student_session.id as student_session_id, student_session.student_id');
            $this->db->from('student_session');
            $this->db->join('students', 'students.id = student_session.student_id', 'inner');
            $this->db->where('student_session.class_id', $class_id);
            $this->db->where('student_session.section_id', $section_id);
            $this->db->where('student_session.session_id', $session_data->session_id);
            $this->db->where('students.is_active', 'yes');
            $students = $this->db->get()->result();
            
            if (!empty($students)) {
                $use_exam_roll_no = isset($session_data->use_exam_roll_no) ? $session_data->use_exam_roll_no : 0;
                $student_data = array();
                $roll_counter = 1;
                
                foreach ($students as $student) {
                    $student_data[] = array(
                        'exam_group_class_batch_exam_id' => $inserted_id,
                        'student_id' => $student->student_id,
                        'student_session_id' => $student->student_session_id,
                        'roll_no' => ($use_exam_roll_no) ? $roll_counter++ : 0,
                        'teacher_remark' => NULL,
                        'is_active' => 1,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    );
                }
                
                if (!empty($student_data)) {
                    $this->db->insert_batch('exam_group_class_batch_exam_students', $student_data);
                }
            }
        }
        // ======================================================
        
        $exam_data = $this->examgroup_model->getExamByID($exam_id);
        
        if ($is_publish) {

            $exam_students = $this->examgroupstudent_model->searchExamStudentsByExam($exam_id);
            $student_exams = array('exam' => $exam_data, 'exam_result' => $exam_students);

            if (!empty($exam_students)) {
                
                $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');
                $notificationTemplate = $this->notification_model->getTemplateMessageById(2);

                foreach ($exam_students as $student) {
                    
                    $exmData = array(
                        'student_name' => $student->firstname,
                        'exam_roll_no' => $student->exam_roll_no,
                        'exam'         => $this->input->post('exam'),
                    );
                    
                    $messageBody = $this->notification_model->generateTemplateMessage($exmData, $notificationTemplate);
                    $messageArr = ['title' => 'Exam Result', 'body' => $messageBody];

                    $this->pushnotification->sendPushNotification($student->app_key, $messageArr, 'Exam Result', $API_ACCESS_KEY);
                }
            }
    
            $s = $this->mailsmsconf->mailsms('exam_result', $student_exams);
        }

        if ($exam_id != 0) {
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('update_message'));
        } else {
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }
}
//end

    public function getExamsByExamGroup() {
        $exam_group_id = $this->input->post('exam_group_id');
        $exams = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);

        $array = array('status' => '1', 'error' => '', 'result' => $exams);
        echo json_encode($array);
    }

    public function entrymarks() {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_class_batch_exam_subject_id', 'Subject', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_class_batch_exam_subject_id' => form_error('exam_group_class_batch_exam_subject_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $exam_group_student_id = $this->input->post('exam_group_student_id');
            $insert_array = array();
            $update_array = array();
            if (!empty($exam_group_student_id)) {
                foreach ($exam_group_student_id as $exam_group_student_key => $exam_group_student_value) {
                    $attendance_post = $this->input->post('exam_group_student_attendance_' . $exam_group_student_value);
                    if (isset($attendance_post)) {
                        $attendance = $this->input->post('exam_group_student_attendance_' . $exam_group_student_value);
                    } else {
                        $attendance = "present";
                    }
                    $th_attendance_post = $this->input->post('exam_group_student_th_attendance_' . $exam_group_student_value);
                    if (isset($th_attendance_post)) {
                        $th_attendance = $this->input->post('exam_group_student_th_attendance_' . $exam_group_student_value);
                    } else {
                        $th_attendance = "present";
                    }
                    $pr_attendance_post = $this->input->post('exam_group_student_pr_attendance_' . $exam_group_student_value);
                    if (isset($pr_attendance_post)) {
                        $pr_attendance = $this->input->post('exam_group_student_pr_attendance_' . $exam_group_student_value);
                    } else {
                        $pr_attendance = "present";
                    }
                    $pro_attendance_post = $this->input->post('exam_group_student_pro_attendance_' . $exam_group_student_value);
                    if (isset($pro_attendance_post)) {
                        $pro_attendance = $this->input->post('exam_group_student_pro_attendance_' . $exam_group_student_value);
                    } else {
                        $pro_attendance = "present";
                    }
                    $wr_attendance_post = $this->input->post('exam_group_student_wr_attendance_' . $exam_group_student_value);
                    if (isset($wr_attendance_post)) {
                        $wr_attendance = $this->input->post('exam_group_student_wr_attendance_' . $exam_group_student_value);
                    } else {
                        $wr_attendance = "present";
                    }
                    $pa_attendance_post = $this->input->post('exam_group_student_pa_attendance_' . $exam_group_student_value);
                    if (isset($pa_attendance_post)) {
                        $pa_attendance = $this->input->post('exam_group_student_pa_attendance_' . $exam_group_student_value);
                    } else {
                        $pa_attendance = "present";
                    }
                    // $array = array(
                    //     'exam_group_class_batch_exam_subject_id' => $this->input->post('exam_group_class_batch_exam_subject_id'),
                    //     'exam_group_class_batch_exam_student_id' => $exam_group_student_value,
                    //     'attendence' => $attendance,
                    //     'get_marks' => $this->input->post('exam_group_student_mark_' . $exam_group_student_value),
                    //     'practical_marks' => $this->input->post('exam_group_student_practical_marks_' . $exam_group_student_value),
                    //      'project_marks' => $this->input->post('exam_group_student_project_marks_' . $exam_group_student_value),
                    //     'note' => $this->input->post('exam_group_student_note_' . $exam_group_student_value),
                    // );
                    
                    $array = array(
    'exam_group_class_batch_exam_subject_id' => $this->input->post('exam_group_class_batch_exam_subject_id'),
    'exam_group_class_batch_exam_student_id' => $exam_group_student_value,
    'attendence' => $attendance,
    'get_marks' => $this->input->post('exam_group_student_mark_' . $exam_group_student_value),
    'practical_marks' => $this->input->post('exam_group_student_practical_marks_' . $exam_group_student_value),
    'project_marks' => $this->input->post('exam_group_student_project_marks_' . $exam_group_student_value),
    'written_marks' => $this->input->post('exam_group_student_written_marks_' . $exam_group_student_value), // W.Marks added
    'project_activity_marks' => $this->input->post('exam_group_student_project_activity_marks_' . $exam_group_student_value), // PA marks
    'note' => $this->input->post('exam_group_student_note_' . $exam_group_student_value),
    'get_marks_attendance'                   => $th_attendance,
    'practical_marks_attendance'                   => $pr_attendance,
    'project_marks_attendance'                   => $pro_attendance,
    'written_marks_attendance'                   => $wr_attendance,
    'project_activity_marks_attendance'                   => $pa_attendance
);
                    $insert_array[] = $array;
                }

//added on 21/11/25
// foreach ($exam_group_student_id as $exam_group_student_key => $exam_group_student_value) {

//                         $get = floatval($this->input->post('exam_group_student_mark_' . $exam_group_student_value));
//                         $p   = floatval($this->input->post('exam_group_student_practical_marks_' . $exam_group_student_value));
//                         $prj = floatval($this->input->post('exam_group_student_project_marks_' . $exam_group_student_value));
//                         $w   = floatval($this->input->post('exam_group_student_written_marks_' . $exam_group_student_value));
//                         $pa  = floatval($this->input->post('exam_group_student_project_activity_marks_' . $exam_group_student_value));

//                         // VALIDATION CHECKS
//                         if ($get > $max->max_marks) {
//                             echo json_encode(['status'=>0, 'error'=>"Theory marks cannot be more than ".$max->max_marks]);
//                             exit;
//                         }
//                         if ($p > $max->practical_marks) {
//                             echo json_encode(['status'=>0, 'error'=>"Oral Marks cannot be more than ".$max->practical_marks]);
//                             exit;
//                         }
//                         if ($prj > $max->project_marks) {
//                             echo json_encode(['status'=>0, 'error'=>"Practical Marks cannot be more than ".$max->project_marks]);
//                             exit;
//                         }
//                         if ($w > $max->written_marks) {
//                             echo json_encode(['status'=>0, 'error'=>"Written Marks cannot be more than ".$max->written_marks]);
//                             exit;
//                         }
//                         if ($pa > $max->project_activity) {
//                             echo json_encode(['status'=>0, 'error'=>"Project Activity Marks cannot be more than ".$max->project_activity]);
//                             exit;
//                         }

//                         // SAVE IF VALID
//                         $array = array(
//                             'exam_group_class_batch_exam_subject_id' => $this->input->post('exam_group_class_batch_exam_subject_id'),
//                             'exam_group_class_batch_exam_student_id' => $exam_group_student_value,
//                             'attendence'   => $attendance,
//                             'get_marks'    => $get,
//                             'practical_marks' => $p,
//                             'project_marks'   => $prj,
//                             'written_marks'   => $w,
//                             'project_activity_marks' => $pa,
//                             'note' => $this->input->post('exam_group_student_note_' . $exam_group_student_value),
//                         );

//                         $insert_array[] = $array;
//                     }
//                     //end
            }

            $this->examgroupstudent_model->add_result($insert_array);
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function getexam() {
        
        $examgroup_id = $this->input->post('examgroup_id');
        $data['examList'] = $this->examgroup_model->getExamByExamGroup($examgroup_id);

        $data['exam_page'] = $this->load->view('admin/examgroup/_partialexamList', $data, true);

        echo json_encode($data);
    }

    public function getexam_ajax(){
        
        $examgroup_id = $this->input->post('exam_group_id');
        $x = $this->input->post('x');
        $exams = $this->examgroup_model->getExamByExamGroup($examgroup_id);
        $output = '';
        
        foreach ($exams as  $value) {
            
            $output.= '<td class=""><input type="number" name="max_marks_'.$x.'_'.$value->id.'" class="form-control max_marks" /></td>';
            $output.= '<td class=""><input type="number" name="practical_marks_'.$x.'_'.$value->id.'" class="form-control practical_marks" /></td>';
            $output.= '<td class=""><input name="rows[]" type="hidden" value="'.$x.'"><input type="number" name="project_marks_'.$x.'_'.$value->id.'" class="form-control project_marks" /></td>';
            //$output.= '<td class=""> <input name="rows[]" type="hidden" value="'.$x.'"><input type="number" name="min_marks_'.$x.'_'.$value->id.'" class="form-control min_marks" /></td>';

        }
         
        echo $output;

    }

    public function connectexams() {
        
        $examgroup_id = $this->input->post('examgroup_id');
        $data['examList'] = $this->examgroup_model->getExamByExamGroupConnection($examgroup_id);
        $data['examgroup_id'] = $examgroup_id;

        $data['exam_page'] = $this->load->view('admin/examgroup/_partialexamListConnection', $data, true);
        echo json_encode($data);
    }

    public function getExamByID() {
        
        $exam_id = $this->input->post('exam_id');
        $result = $this->examgroup_model->getExamByID($exam_id);
        
        if (!empty($result)) {
            $result->date_from = $this->customlib->dateformat($result->date_from);
            $result->date_to = $this->customlib->dateformat($result->date_to);
        }
        
        $data['exam'] = $result;
        echo json_encode($data);
    }

    public function getexamSubjects() {
        
        $exam_id = $this->input->post('exam_id');
        $class_batch_id = $this->input->post('class_batch_id');
        $exam_group_ids = $this->input->post('exam_group_id');
        
        $data['examgroupDetail'] = $this->examgroup_model->getExamByID($exam_id);
        $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($exam_id);
        $data['batch_subjects']  = $this->subject_model->get();

        $data['exam_id']             = $exam_id;
        $data['exam_subjects_count'] = count($data['exam_subjects']);

        $data['batch_subject_dropdown'] = $this->load->view('admin/examgroup/_partialexamSubjectDropdown', $data, true);

        $data['subject_page'] = $this->load->view('admin/examgroup/_partialexamSubjects', $data, true);

        echo json_encode($data);
    }

    public function getexamSubjects_for_all() {
        
        $exam_group_ids = $this->input->post('exam_group_id');

        $g = "select * from exam_groups where id = ".$exam_group_ids;
        
        $g_data = $this->db->query($g);
        $g_details =  $g_data->row_array();

        $data['g_details'] = $g_details;

        $g_q = "select id from exam_group_class_batch_exams where exam_group_id = ".$g_details['id'];
        
        $gq_data = $this->db->query($g_q);
        $gq_ids =  $gq_data->row_array();

        $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($gq_ids['id']);
        $data['batch_subjects'] = $this->subject_model->get();

        $data['exam_subjects_count'] = count($data['exam_subjects']);

        $data['batch_subject_dropdown'] = $this->load->view('admin/examgroup/_partialexamSubjectDropdown', $data, true);
        
        $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_ids);

        $data['subject_page'] = $this->load->view('admin/examgroup/_partialexamSubjects_for_all', $data, true);

        //echo '<pre>';print_r($data);exit();

        echo json_encode($data);exit();
    }

    

    public function getSubjectByExam() {
        
        $data = array();
        $id = $this->input->post('recordid');
        $data['examgroupDetail'] = $this->examgroup_model->getExamByID($id);

        $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);

        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        $data['current_session'] = $this->sch_current_session;
        $data['subject_page'] = $this->load->view('admin/examgroup/_getSubjectByExam', $data, true);
        echo json_encode($data);
    }

    public function addexamsubject() {

        $student_id = '';
        $this->form_validation->set_rules('examgroup_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_id', $this->lang->line('exam') . " " . $this->lang->line('id'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('rows[]', $this->lang->line('subject'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'examgroup_id' => form_error('examgroup_id'),
                'exam_group_class_batch_exam_id' => form_error('exam_group_class_batch_exam_id'),
                'rows' => form_error('rows[]'),
            );

            $array = array('status' => '0', 'error' => $msg, 'message' => '');
        } else {
            $insert_array = array();
            $update_array = array();
            $subject_array = array();

            $not_be_del = array();

            $rows = $this->input->post('rows');
            foreach ($rows as $row_key => $row_value) {

                $update_id = $this->input->post('prev_row[' . $row_value . ']');
                if ($update_id == 0) {

                    if ($this->input->post('exam_group_class_batch_exam_id') != "" && $this->input->post('subject_' . $row_value) != "" && $this->input->post('add_to_result_' . $row_value) != "" && $this->input->post('date_from_' . $row_value) != "" && $this->input->post('time_from' . $row_value) != "" && $this->input->post('time_to' . $row_value) != "" && $this->input->post('duration' . $row_value) != "" && $this->input->post('max_marks_' . $row_value) != ""  && $this->input->post('practical_marks_' . $row_value) != ""  && $this->input->post('project_marks_' . $row_value) != "" && $this->input->post('min_marks_' . $row_value) != "" && $this->input->post('syllabus' . $row_value) != "") {

                        $insert_array[] = array(
                            'exam_group_class_batch_exams_id' => $this->input->post('exam_group_class_batch_exam_id'),
                            'subject_id' => $this->input->post('subject_' . $row_value),
                            'add_to_result' => $this->input->post('add_to_result_' . $row_value),
                            'credit_hours' => $this->input->post('credit_hours' . $row_value),
                            'date_from' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_from_' . $row_value))),
                            'time_from' => $this->input->post('time_from' . $row_value),
                            'time_to' => $this->input->post('time_to' . $row_value),
                            'duration' => $this->input->post('duration' . $row_value),
                            'room_no' => $this->input->post('room_no_' . $row_value),
                            'max_marks' => $this->input->post('max_marks_' . $row_value),
                            'practical_marks' => $this->input->post('practical_marks_' . $row_value),
                            'project_marks' => $this->input->post('project_marks_' . $row_value),
                            'min_marks' => $this->input->post('min_marks_' . $row_value),
                            'syllabus' => $this->input->post('syllabus_' . $row_value),
                        );
                        
//                         $insert_array = array(
//     'exam_group_class_batch_exams_id' => $eid,
//     'subject_id'      => $this->input->post('subject_' . $row_value),
//     'add_to_result'   => $this->input->post('add_to_result_' . $row_value),
//     'max_marks'       => $this->input->post('max_marks_' . $row_value.'_'.$eid),
//     'practical_marks' => $this->input->post('practical_marks_' . $row_value.'_'.$eid),
//     'project_marks'   => $this->input->post('project_marks_' . $row_value.'_'.$eid),
//     'written_marks'   => $this->input->post('written_marks_' . $row_value.'_'.$eid),   // 
//     'project_activity'=> $this->input->post('project_activity_marks_' . $row_value.'_'.$eid), // 
//     'min_marks'       => $this->input->post('min_marks_' . $row_value.'_'.$eid),
//     'syllabus'        => $this->input->post('syllabus' . $row_value.'_'.$eid),
// );
                    }
                } else {
                    $not_be_del[] = $update_id;
                    $update_array[] = array(
                        'id' => $update_id,
                        'credit_hours' => $this->input->post('credit_hours_' . $row_value),
                        'exam_group_class_batch_exams_id' => $this->input->post('exam_group_class_batch_exam_id'),
                        'subject_id' => $this->input->post('subject_' . $row_value),
                        'add_to_result' => $this->input->post('add_to_result_' . $row_value),
                        'date_from' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_from_' . $row_value))),
                        'time_from' => $this->input->post('time_from' . $row_value),
                        'time_to' => $this->input->post('time_to' . $row_value),
                        'duration' => $this->input->post('duration' . $row_value),
                        'room_no' => $this->input->post('room_no_' . $row_value),
                        'max_marks' => $this->input->post('max_marks_' . $row_value),
                        'practical_marks' => $this->input->post('practical_marks_' . $row_value),
                        'project_marks' => $this->input->post('project_marks_' . $row_value),
                        'min_marks' => $this->input->post('min_marks_' . $row_value),
                        'syllabus' => $this->input->post('syllabus_' . $row_value),
                    );
                }
            }

            $this->examsubject_model->add($insert_array, $update_array, $not_be_del, $this->input->post('exam_group_class_batch_exam_id'));

            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }

//      public function addexamsubject_for_all() {

//         $student_id = '';
//         $this->form_validation->set_rules('group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');

//         $this->form_validation->set_rules('rows[]', $this->lang->line('subject'), 'trim|required|xss_clean');

//         if ($this->form_validation->run() == false) {

//             $msg = array(
//                 'examgroup_id' => form_error('group_id'),
//                 'rows' => form_error('rows[]'),
//             );

//             $array = array('status' => '0', 'error' => $msg, 'message' => '');
//         } else {
          

//             $rows = $this->input->post('rows');
//             $group_id = $this->input->post('group_id');
//             $g_q = "select id from exam_group_class_batch_exams where exam_group_id = ".$group_id;
//             $gq_data = $this->db->query($g_q);
//             $gq_ids =  $gq_data->result_array();
//             foreach ($gq_ids as $key => $value) {
//                 foreach ($rows as $row_key => $row_value) {
//                     $eid = $value['id'];
//                  if (1) {

//                         // $insert_array = array(
//                         //     'exam_group_class_batch_exams_id' => $eid,
//                         //     'subject_id' => $this->input->post('subject_' . $row_value),
//                         //     'add_to_result' => $this->input->post('add_to_result_' . $row_value),
//                         //     'max_marks' => $this->input->post('max_marks_' . $row_value.'_'.$eid),
//                         //     'practical_marks' => $this->input->post('practical_marks_' . $row_value.'_'.$eid),
//                         //     'project_marks' => $this->input->post('project_marks_' . $row_value.'_'.$eid),
//                         //     'min_marks' => $this->input->post('min_marks_' . $row_value.'_'.$eid),
//                         //     'syllabus' => $this->input->post('syllabus' . $row_value.'_'.$eid),
//                         // );
                        
//    $insert_array = array(
//     'exam_group_class_batch_exams_id' => $eid,
//     'subject_id'      => $this->input->post('subject_' . $row_value),
//     'add_to_result'   => $this->input->post('add_to_result_' . $row_value),
//     'max_marks'       => $this->input->post('max_marks_' . $row_value.'_'.$eid),
//     'practical_marks' => $this->input->post('practical_marks_' . $row_value.'_'.$eid),
//     'project_marks'   => $this->input->post('project_marks_' . $row_value.'_'.$eid),
//     'written_marks'   => $this->input->post('written_marks_' . $row_value.'_'.$eid),   // ✅ add this
//     'project_activity'=> $this->input->post('project_activity_marks_' . $row_value.'_'.$eid), // ✅ add this too
//     'min_marks'       => $this->input->post('min_marks_' . $row_value.'_'.$eid),
//     'syllabus'        => $this->input->post('syllabus' . $row_value.'_'.$eid),
// );
                        
                        
//                        // print_r($insert_array);
//                         $g_q_check = "select id from exam_group_class_batch_exam_subjects where subject_id = '".$insert_array['subject_id']."' and  exam_group_class_batch_exams_id = '".$insert_array['exam_group_class_batch_exams_id']."' ";
//                         $gq_data_check = $this->db->query($g_q_check);
//                         $gq_status =  $gq_data_check->row_array();
//                         if(!isset($gq_status['id'])){
//                             $this->db->insert('exam_group_class_batch_exam_subjects', $insert_array);
//                             echo "insert";

//                         }else{
//                             echo "update";
//                             $this->db->where(['id' => $gq_status['id'] ]);
//                             $this->db->update('exam_group_class_batch_exam_subjects',$insert_array);
//                         }

//                     }
//                 }
//             }

//             $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
//         }

//         echo json_encode($array);
//         redirect('admin/examgroup/index');

//     }

//Added on 15/10/25
// public function addexamsubject_for_all()
// {
//     $student_id = '';

//     $this->form_validation->set_rules(
//         'group_id',
//         $this->lang->line('exam') . " " . $this->lang->line('group'),
//         'trim|required|xss_clean'
//     );
//     $this->form_validation->set_rules(
//         'rows[]',
//         $this->lang->line('subject'),
//         'trim|required|xss_clean'
//     );

//     if ($this->form_validation->run() == false) {

//         $msg = array(
//             'examgroup_id' => form_error('group_id'),
//             'rows' => form_error('rows[]'),
//         );

//         $array = array('status' => '0', 'error' => $msg, 'message' => '');
//     } else {

//         $rows = $this->input->post('rows');
//         $group_id = $this->input->post('group_id');

//         // Fetch all exams linked to this exam group
//         $g_q = "SELECT id FROM exam_group_class_batch_exams WHERE exam_group_id = " . $group_id;
//         $gq_data = $this->db->query($g_q);
//         $gq_ids = $gq_data->result_array();

//         foreach ($gq_ids as $key => $value) {
//             foreach ($rows as $row_key => $row_value) {
//                 $eid = $value['id'];

//                 // ✅ Get checkbox value (1 if checked, else 0)
//                 $is_default = $this->input->post('is_default_' . $row_value) ? 1 : 0;

//                 // ✅ Prepare insert/update data
//                 $insert_array = array(
//                     'exam_group_class_batch_exams_id' => $eid,
//                     'subject_id'       => $this->input->post('subject_' . $row_value),
//                     'add_to_result'    => $this->input->post('add_to_result_' . $row_value),
//                     'max_marks'        => $this->input->post('max_marks_' . $row_value . '_' . $eid),
//                     'practical_marks'  => $this->input->post('practical_marks_' . $row_value . '_' . $eid),
//                     'project_marks'    => $this->input->post('project_marks_' . $row_value . '_' . $eid),
//                     'written_marks'    => $this->input->post('written_marks_' . $row_value . '_' . $eid),
//                     'project_activity' => $this->input->post('project_activity_marks_' . $row_value . '_' . $eid),
//                     'min_marks'        => $this->input->post('min_marks_' . $row_value . '_' . $eid),
//                     'syllabus'         => $this->input->post('syllabus' . $row_value . '_' . $eid),
//                     'default_subject'  => $is_default, // ✅ Added new field
//                 );

//                 // ✅ Optional: If one subject is marked as default, uncheck all others for same exam
//                 if ($is_default == 1) {
//                     $this->db->where('exam_group_class_batch_exams_id', $eid)
//                              ->update('exam_group_class_batch_exam_subjects', ['default_subject' => 0]);
//                 }

//                 // ✅ Check if subject already exists
//                 $g_q_check = "SELECT id FROM exam_group_class_batch_exam_subjects 
//                               WHERE subject_id = '" . $insert_array['subject_id'] . "' 
//                               AND exam_group_class_batch_exams_id = '" . $insert_array['exam_group_class_batch_exams_id'] . "'";
//                 $gq_data_check = $this->db->query($g_q_check);
//                 $gq_status = $gq_data_check->row_array();

//                 if (!isset($gq_status['id'])) {
//                     // Insert new
//                     $this->db->insert('exam_group_class_batch_exam_subjects', $insert_array);
//                     echo "insert";
//                 } else {
//                     // Update existing
//                     $this->db->where(['id' => $gq_status['id']]);
//                     $this->db->update('exam_group_class_batch_exam_subjects', $insert_array);
//                     echo "update";
//                 }
//             }
//         }

//         $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
//     }

//     echo json_encode($array);
//     redirect('admin/examgroup/index');
// }
//end

//added on 16/10/25
public function addexamsubject_for_all()
{
    $this->form_validation->set_rules(
        'group_id',
        $this->lang->line('exam') . " " . $this->lang->line('group'),
        'trim|required|xss_clean'
    );
    $this->form_validation->set_rules(
        'rows[]',
        $this->lang->line('subject'),
        'trim|required|xss_clean'
    );

    if ($this->form_validation->run() == false) {
        $msg = array(
            'examgroup_id' => form_error('group_id'),
            'rows' => form_error('rows[]'),
        );

        $array = array('status' => '0', 'error' => $msg, 'message' => '');
    } else {

        $rows = $this->input->post('rows');
        $group_id = $this->input->post('group_id');

        // Fetch all exams linked to this exam group
        $g_q = "SELECT id FROM exam_group_class_batch_exams WHERE exam_group_id = " . $group_id;
        $gq_data = $this->db->query($g_q);
        $gq_ids = $gq_data->result_array();

        foreach ($gq_ids as $key => $value) {
            foreach ($rows as $row_key => $row_value) {
                $eid = $value['id'];

                // Get checkbox value (1 if checked, else 0)
                $is_default = $this->input->post('is_default_' . $row_value) ? 1 : 0;

                // ✅ Get order number value
                $order_number = $this->input->post('order_number_' . $row_value);

                // Prepare insert/update data
                $insert_array = array(
                    'exam_group_class_batch_exams_id' => $eid,
                    'subject_id'       => $this->input->post('subject_' . $row_value),
                    'add_to_result'    => $this->input->post('add_to_result_' . $row_value),
                    'max_marks'        => $this->input->post('max_marks_' . $row_value . '_' . $eid),
                    'practical_marks'  => $this->input->post('practical_marks_' . $row_value . '_' . $eid),
                    'project_marks'    => $this->input->post('project_marks_' . $row_value . '_' . $eid),
                    'written_marks'    => $this->input->post('written_marks_' . $row_value . '_' . $eid),
                    'project_activity' => $this->input->post('project_activity_marks_' . $row_value . '_' . $eid),
                    'min_marks'        => $this->input->post('min_marks_' . $row_value . '_' . $eid),
                    'syllabus'         => $this->input->post('syllabus' . $row_value . '_' . $eid),
                    'default_subject'  => $is_default,
                    'order_id'         => $order_number, // ✅ Added order_id field
                );

                // Optional: If one subject is default, uncheck others
                if ($is_default == 1) {
                    $this->db->where('exam_group_class_batch_exams_id', $eid)
                             ->update('exam_group_class_batch_exam_subjects', ['default_subject' => 0]);
                }

                // Check if subject already exists
                $g_q_check = "SELECT id FROM exam_group_class_batch_exam_subjects 
                              WHERE subject_id = '" . $insert_array['subject_id'] . "' 
                              AND exam_group_class_batch_exams_id = '" . $insert_array['exam_group_class_batch_exams_id'] . "'";
                $gq_data_check = $this->db->query($g_q_check);
                $gq_status = $gq_data_check->row_array();

                if (!isset($gq_status['id'])) {
                    // Insert new
                    $this->db->insert('exam_group_class_batch_exam_subjects', $insert_array);
                } else {
                    // Update existing
                    $this->db->where(['id' => $gq_status['id']]);
                    $this->db->update('exam_group_class_batch_exam_subjects', $insert_array);
                }
            }
        }

        $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
    }

    echo json_encode($array);
    redirect('admin/examgroup/index');
} 
//end


    public function delete_sub(){
        $batch_id= $this->input->post('batch_id');
        $sub_id= $this->input->post('sub_id');
         $group_id = $this->input->post('group_id');
            $g_q = "select id from exam_group_class_batch_exams where exam_group_id = ".$group_id;
            $gq_data = $this->db->query($g_q);
            $gq_ids =  $gq_data->result_array();
            foreach ($gq_ids as $key => $value) {
                $g_q_check = "delete from exam_group_class_batch_exam_subjects where subject_id = '$sub_id' and  exam_group_class_batch_exams_id = '". $value['id']."' ";
                        
                echo $gq_data_check = $this->db->query($g_q_check);
            }
        
    }

    public function assign($id) {
        if (!$this->rbac->hasPrivilege('fees_group_assign', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Batch');
        $this->session->set_userdata('sub_menu', 'examgroup/index');
        $data['id'] = $id;
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $examgroup = $this->examgroup_model->getExamGroupDetailByID($id);

        $data['examgroup'] = $examgroup;
        $session_result = $this->session_model->get();
        $data['sessionlist'] = $session_result;

        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');
            $data['session_id'] = $this->input->post('session_id');
            $data['examgroup_id'] = $this->input->post('examgroup_id');

            $resultlist = $this->examgroupstudent_model->searchExamGroupStudents($data['examgroup_id'], $data['class_id'], $data['section_id'], $data['session_id']);

            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/assign', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addstudent() {
        $this->form_validation->set_rules('exam_group', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group' => form_error('exam_group'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $array_insert = array();
            $array_delete = array();
            $exam_group = $this->input->post('exam_group');

            $students_id = $this->input->post('students_id');
            $all_students = $this->input->post('all_students');
            $students = array();
            if (!isset($students_id)) {
                $students_id = array();
            }
            if (!empty($all_students)) {
                foreach ($all_students as $all_students_key => $all_students_value) {
                    if (in_array($all_students_value, $students_id)) {

                        $array_insert[] = array(
                            'exam_group_id' => $exam_group,
                            'student_id' => $all_students_value,
                            'student_session_id' => $all_students_value,
                        );
                    } else {
                        $array_delete[] = $all_students_value;
                    }
                }
            }

            $this->examgroupstudent_model->add($array_insert, $array_delete, $exam_group);

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function ajaxConnectForm() {
        if (isset($_POST['action'])) {
            if ($this->input->post('action') == "reset") {
                $exam_group_id = $this->input->post('examgroup_id');
                $this->examgroup_model->deleteExamGroupConnection($exam_group_id);
                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('update_message'));
                echo json_encode($array);
            } elseif ($this->input->post('action') == "save") {

                $this->form_validation->set_error_delimiters('', '');
                $this->form_validation->set_rules('examgroup_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');

                if ($this->form_validation->run() == false) {
                    $data = array(
                        'examgroup_id' => form_error('examgroup_id'),
                    );
                    $array = array('status' => 0, 'error' => $data);
                    echo json_encode($array);
                } else {
                    $array = array();
                    $exam_array = $this->input->post('exam[]');
                    if (!empty($exam_array)) {
                        if (count($exam_array) <= 1) {
                            $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_select_atleast_two_or_more_exams'));
                        } else {

                            $exam_group = $this->examgroup_model->verifyExamConnection($exam_array);

                            if ($exam_group['no_record']) {
                                if (count($exam_group['exam_subject_array']) != count($exam_array)) {
                                    $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                    $insert_success = 0;
                                } else {

                                    reset($exam_group['exam_subject_array']);
                                    $result = key($exam_group['exam_subject_array']);

                                    $insert_success = 1;
                                    foreach ($exam_group['exam_subject_array'] as $exam_subject_key => $exam_subject_value) {

                                        $compair_result = $this->compare_multi_Arrays($exam_group['exam_subject_array'][$result], $exam_group['exam_subject_array'][$exam_subject_key]);

                                        if ($compair_result) {

                                            if (!empty($compair_result['more']) || !empty($compair_result['less']) || !empty($compair_result['diff'])) {
                                                $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                                $insert_success = 0;
                                                break;
                                            }
                                        } else {
                                            $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                            $insert_success = 0;
                                            break;
                                        }
                                    }
                                }
                            } else {
                                $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('exams_subject_may_be_empty_please_check_exam_subjects'));
                                $insert_success = 0;
                            }

                            if ($insert_success) {
                                $insert_array = array();
                                $exam_group_id = $this->input->post('examgroup_id');
                                if (!empty($exam_array)) {
                                    foreach ($exam_array as $exam_key => $exam_value) {

                                        $insert_array[] = array(
                                            'exam_group_id' => $exam_group_id,
                                            'exam_group_class_batch_exams_id' => $exam_value,
                                            'exam_weightage' => $this->input->post('exam_' . $exam_value),
                                        );
                                    }
                                }

                                $this->examgroup_model->connectExam($insert_array, $exam_group_id);
                                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('exam_connected_successfully'));
                            }
                        }
                    } else {
                        $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('no_exams_selected'));
                    }

                    echo json_encode($array);
                }
            }
        }
    }

    public function compare_multi_Arrays($array1, $array2) {
        if (!empty($array1) && !empty($array2)) {
            $result = array("more" => array(), "less" => array(), "diff" => array());
            foreach ($array1 as $k => $v) {
                if (is_array($v) && isset($array2[$k]) && is_array($array2[$k])) {
                    $sub_result = compare_multi_Arrays($v, $array2[$k]);

                    foreach (array_keys($sub_result) as $key) {
                        if (!empty($sub_result[$key])) {
                            $result[$key] = array_merge_recursive($result[$key], array($k => $sub_result[$key]));
                        }
                    }
                } else {
                    if (isset($array2[$k])) {
                        if ($v !== $array2[$k]) {
                            $result["diff"][$k] = array("from" => $v, "to" => $array2[$k]);
                        }
                    } else {
                        $result["more"][$k] = $v;
                    }
                }
            }
            foreach ($array2 as $k => $v) {
                if (!isset($array1[$k])) {
                    $result["less"][$k] = $v;
                }
            }
            return $result;
        }
        return false;
    }

    public function getExamGroupByClassSection() {
        $exam_group = array();
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $session_id = $this->input->post('session_id');
        $exam_group = $this->examgroup_model->getExamGroupByClassSection($class_id, $section_id, $session_id);
        echo json_encode(array('status' => 1, 'exam_group' => $exam_group));
    }

    // public function entrystudents() {
    //     $this->form_validation->set_error_delimiters('', '');
    //     $this->form_validation->set_rules('exam_group_class_batch_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
    //     $this->form_validation->set_rules('class_id', $this->lang->line('exam'), 'required|trim|xss_clean');
    //     $this->form_validation->set_rules('section_id', $this->lang->line('exam'), 'required|trim|xss_clean');

    //     if ($this->form_validation->run() == false) {

    //         $data = array(
    //             'exam_group_class_batch_exam_id' => form_error('exam_group_class_batch_exam_id'),
    //         );

    //         $array = array('status' => 0, 'error' => $data);
    //         echo json_encode($array);
    //     } else {
    //         $check_alreay_inserted_students = array();
    //         $state = 1;

    //         if($this->input->post('all_exam')){
    //              $clue_id =  $this->input->post('exam_group_class_batch_exam_id');
    //             $g = "select * from exam_group_class_batch_exams where id = ".$clue_id;
    //             $g_data = $this->db->query($g);
    //             $g_id =  $g_data->row_array();

    //             $group_id = $g_id['exam_group_id'];

    //             $g_q = "select id from exam_group_class_batch_exams where exam_group_id = ".$group_id;
    //             $gq_data = $this->db->query($g_q);
    //             $gq_ids =  $gq_data->result_array();

    //             foreach ($gq_ids as  $value) {
    //                  $exam_group_class_batch_exam_id = $value['id'];
    //                 $student_session = $this->input->post('student_session_id');
    //                 $all_students = $this->input->post('all_students');
    //                 $insert_array = array();
    //                 if (isset($student_session) && !empty($student_session)) {
    //                     foreach ($student_session as $student_key => $student_value) {


    //                         $q = "update student_session set present_days = '".$_POST['persent_days_'.$student_value]."' where id =  ".$student_value;
    //                         $this->db->query($q);

    //                         $check_alreay_inserted_students[] = $this->input->post('student_' . $student_value);
    //                         $insert_array[] = array(
    //                             'exam_group_class_batch_exam_id' => $exam_group_class_batch_exam_id,
    //                             'student_id' => $this->input->post('student_' . $student_value),
    //                             'student_session_id' => $student_value,
                                
    //                         );
    //                     }
    //                 }

    //                 $update_data = array(
    //                     'id' => $exam_group_class_batch_exam_id,
    //                     'class_id' =>   $this->input->post('class_id'),
    //                     'section_id' => $this->input->post('section_id')
    //                 );

    //                 $this->examgroup_model->add_exam($update_data);

    //                 // if (!empty($check_alreay_inserted_students)) {
    //                 //     $student_exists = $this->examstudent_model->checkStudentExists($check_alreay_inserted_students, $exam_group_class_batch_exam_id);
    //                 //     if (!empty($student_exists)) {
    //                 //         $state = 0;
    //                 //                 // }
    //                 // if ($state) {
    //                 $this->examstudent_model->add_student($insert_array, $exam_group_class_batch_exam_id, $all_students);
    //             }
    //         }
    //         else
    //         {

    //              $exam_group_class_batch_exam_id = $this->input->post('exam_group_class_batch_exam_id');
    //             $student_session = $this->input->post('student_session_id');
    //             $all_students = $this->input->post('all_students');
    //             $insert_array = array();
    //             if (isset($student_session) && !empty($student_session)) {
    //                 foreach ($student_session as $student_key => $student_value) {
    //                     $check_alreay_inserted_students[] = $this->input->post('student_' . $student_value);
    //                     $insert_array[] = array(
    //                         'exam_group_class_batch_exam_id' => $exam_group_class_batch_exam_id,
    //                         'student_id' => $this->input->post('student_' . $student_value),
    //                         'student_session_id' => $student_value,
                            
    //                     );
    //                 }
    //             }

    //             $update_data = array(
    //                 'id' => $exam_group_class_batch_exam_id,
    //                 'class_id' =>   $this->input->post('class_id'),
    //                 'section_id' => $this->input->post('section_id')
    //             );

    //             $this->examgroup_model->add_exam($update_data);

    //             // if (!empty($check_alreay_inserted_students)) {
    //             //     $student_exists = $this->examstudent_model->checkStudentExists($check_alreay_inserted_students, $exam_group_class_batch_exam_id);
    //             //     if (!empty($student_exists)) {
    //             //         $state = 0;
    //             //                 // }
    //             // if ($state) {
    //             $this->examstudent_model->add_student($insert_array, $exam_group_class_batch_exam_id, $all_students);
    //         }
         
           

           
    //         $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
    //         // } else {
    //         //     $array = array('status' => '0', 'error' => '', 'message' => $this->lang->line('some_students_are_already_added_in_other_session'));
    //         // }

    //         echo json_encode($array);
    //     }
    // }
    //ADDING DATA FOR TO SAVE ATTENDENCE 09-10
// public function entrystudents() {
//     $form_type = $this->input->post('form_type');
//     $this->form_validation->set_error_delimiters('', '');
//     $this->form_validation->set_rules('exam_group_class_batch_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
//     $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
//     $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'required|trim|xss_clean');

//     if ($this->form_validation->run() == false) {
//         echo json_encode(array('status' => 0, 'error' => array(
//             'exam_group_class_batch_exam_id' => form_error('exam_group_class_batch_exam_id'),
//             'class_id' => form_error('class_id'),
//             'section_id' => form_error('section_id')
//         )));
//         return;
//     }

//     $student_session = $this->input->post('student_session_id');
//     $all_students = $this->input->post('all_students');

//     if (empty($student_session)) {
//         echo json_encode(array('status' => 0, 'error' => '', 'message' => 'No students selected'));
//         return;
//     }

//     // Determine exams
//     $exam_ids = array();
//     if ($this->input->post('all_exam')) {
//         $exam_group_class_batch_exam_id = $this->input->post('exam_group_class_batch_exam_id');
//         $g_id = $this->db->get_where('exam_group_class_batch_exams', array('id' => $exam_group_class_batch_exam_id))->row_array();
//         $exams = $this->db->get_where('exam_group_class_batch_exams', array('exam_group_id' => $g_id['exam_group_id']))->result_array();
//         foreach ($exams as $ex) {
//             $exam_ids[] = $ex['id'];
//         }
//     } else {
//         $exam_ids[] = $this->input->post('exam_group_class_batch_exam_id');
//     }

//     foreach ($exam_ids as $exam_id) {
//         $insert_array = array();
//         foreach ($student_session as $student_value) {
//             // Prepare month data from frontend
//             $months = ['january','february','march','april','may','june','july','august','september','october','november','december'];
//             $update_data = array();
//             //added on 06/02/26
//             // foreach ($months as $month) {
//             //     $field_name = $month.'_days_'.$student_value;
//             //     $update_data[$month.'_days'] = $this->input->post($field_name);
//             // }

//             // // Update student_session table
//             // $this->db->where('id', $student_value);
//             // $this->db->update('student_session', $update_data);

//     foreach ($months as $month) {
//         $field_name = $month.'_days_'.$student_value;

//         $update_data[$month.'_days'] =
//             (int)$this->input->post($field_name);
//     }
// if ($form_type == "form1") {

//     $this->db->where('id', $student_value);
//     $this->db->update('student_session', $update_data);

// }
// //end
//             // Prepare exam_student insertion
//             $insert_array[] = array(
//                 'exam_group_class_batch_exam_id' => $exam_id,
//                 'student_id' => $this->input->post('student_'.$student_value),
//                 'student_session_id' => $student_value
//             );
//         }

//         // Update exam group details
//         $update_exam = array(
//             'id' => $exam_id,
//             'class_id' => $this->input->post('class_id'),
//             'section_id' => $this->input->post('section_id')
//         );
//         $this->examgroup_model->add_exam($update_exam);

//         // Insert students into exam_student
//         $this->examstudent_model->add_student($insert_array, $exam_id, $all_students);
//     }

//     echo json_encode(array('status' => 1, 'error' => '', 'message' => $this->lang->line('success_message')));
// }
//END

public function entrystudents() {

    $this->form_validation->set_error_delimiters('', '');
    $this->form_validation->set_rules('exam_group_class_batch_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
    $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'required|trim|xss_clean');

    if ($this->form_validation->run() == false) {
        echo json_encode(array(
            'status' => 0,
            'error'  => array(
                'exam_group_class_batch_exam_id' => form_error('exam_group_class_batch_exam_id'),
                'class_id'  => form_error('class_id'),
                'section_id'=> form_error('section_id')
            )
        ));
        return;
    }

    $student_session = $this->input->post('student_session_id');
    $all_students    = $this->input->post('all_students');

    if (empty($student_session)) {
        echo json_encode(array(
            'status' => 0,
            'message'=> 'No students selected'
        ));
        return;
    }

    // Get exam ids
    $exam_ids = array();

    if ($this->input->post('all_exam')) {

        $exam_group_class_batch_exam_id = $this->input->post('exam_group_class_batch_exam_id');

        $g_id = $this->db
            ->get_where('exam_group_class_batch_exams', array('id' => $exam_group_class_batch_exam_id))
            ->row_array();

        $exams = $this->db
            ->get_where('exam_group_class_batch_exams', array('exam_group_id' => $g_id['exam_group_id']))
            ->result_array();

        foreach ($exams as $ex) {
            $exam_ids[] = $ex['id'];
        }

    } else {
        $exam_ids[] = $this->input->post('exam_group_class_batch_exam_id');
    }

    foreach ($exam_ids as $exam_id) {

        $insert_array = array();

        foreach ($student_session as $student_value) {

            // Prepare month data
            $months = ['january','february','march','april','may','june',
                       'july','august','september','october','november','december'];

            $update_data = array();

            foreach ($months as $month) {
                $field_name = $month.'_days_'.$student_value;
                $update_data[$month.'_days'] =
                    (int)$this->input->post($field_name);
            }

            // ✅ ALWAYS update (manual form)
            $this->db->where('id', $student_value);
            $this->db->update('student_session', $update_data);

            // Prepare exam student insert
            $insert_array[] = array(
                'exam_group_class_batch_exam_id' => $exam_id,
                'student_id' => $this->input->post('student_'.$student_value),
                'student_session_id' => $student_value
            );
        }

        // Update exam group details
        $update_exam = array(
            'id' => $exam_id,
            'class_id' => $this->input->post('class_id'),
            'section_id' => $this->input->post('section_id')
        );

        $this->examgroup_model->add_exam($update_exam);

        // Insert students
        $this->examstudent_model->add_student($insert_array, $exam_id, $all_students);
    }

    echo json_encode(array(
        'status' => 1,
        'message'=> $this->lang->line('success_message')
    ));
}



public function update_exam_order()
{
    $orders = $this->input->post('orders');

    if (!empty($orders)) {
        foreach ($orders as $order) {
            $id = $order['id'];
            $value = $order['value'];

            $this->db->where('id', $id);
            $this->db->update('exam_group_class_batch_exams', ['sort' => $value]);
        }

        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}


}

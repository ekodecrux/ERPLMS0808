<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->config('form-builder');
        $this->load->config('app-config');
        $this->load->library(array('mailer', 'form_builder'));
        $this->load->model(array('frontcms_setting_model', 'complaint_Model', 'Visitors_model', 'onlinestudent_model','filetype_model'));
        $this->blood_group = $this->config->item('bloodgroup');
        $this->load->library('Ajax_pagination');
        $this->load->library('module_lib');
        $this->load->library('captchalib');
        $this->banner_content         = $this->config->item('ci_front_banner_content');
        $this->perPage                = 12;
        $ban_notice_type              = $this->config->item('ci_front_notice_content');
        $this->sch_setting_detail     = $this->setting_model->getSetting();
        $this->data['banner_notices'] = $this->cms_program_model->getByCategory($ban_notice_type, array('start' => 0, 'limit' => 5));

        $this->current_session = $this->setting_model->getCurrentSession();
        
        
        
    static $bus_arrived = 1;
    static $bus_left = 2;
    static $maxDistance = 50; //in meteres

    }
        private function getDistance(
        $latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371000) {
        // convert from degrees to radians
        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $lonTo = deg2rad($longitudeTo);
        // compute the lat and lng differences
        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;
        // compute the distance using Haversine formula
        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        return $angle * $earthRadius;
    }
     public function showmap()
    {$GOOGLE_MAPS_API_KEY='';//settings table
      echo '<script src="https://maps.googleapis.com/maps/api/js?key='.$GOOGLE_MAPS_API_KEY.'&libraries=places&callback="></script><drivers-map></drivers-map>';
    }
     public function showAllMap()
    {
      echo '<script src="https://maps.googleapis.com/maps/api/js?key='.$GOOGLE_MAPS_API_KEY.'&libraries=places&callback="></script><drivers-map></drivers-map>';
    }

    public function show_404()
    {
        $this->load->view('errors/error_message');
    }

    public function index()
    {

        $setting                     = $this->frontcms_setting_model->get();
        $this->data['active_menu']   = 'home';
        $this->data['page_side_bar'] = $setting->is_active_sidebar;
        $home_page                   = $this->config->item('ci_front_home_page_slug');
        $result                      = $this->cms_program_model->getByCategory($this->banner_content);
        $this->data['page']          = $this->cms_page_model->getBySlug($home_page);
        if (!empty($result)) {
            $this->data['banner_images'] = $this->cms_program_model->front_cms_program_photos($result[0]['id']);
        }

        $this->load_theme('home');
    }

    public function generate_tc(){
        if($_POST['generate_tc']){
           // print_r($_POST);
        }
        
    }

    public function page($slug)
    {

        $data['base_url'] = base_url();
        if($slug == "generate-tc" && isset($_POST['generate_tc'])){
    
            $ad = $_POST['stud_no'];

            $this->db->where('admission_no',  $ad);
            $query = $this->db->get('students');
            $students = $query->row();
            $sid = $students->id;

             $check = $this->db->get_where('userresults_log',array('userid' => $sid, 'certi_id' => '100' ))->row_array();
              if(empty($check)){
                echo "TC NOT FOUND";
              }else{
                   
                    $session=$this->current_session-1;

                    $this->db->where('student_id', $sid);
                    $this->db->where('session_id',  $session);
                    $query = $this->db->get('student_session');
                    $class_d = $query->row();

                    $class_id = $class_d->class_id;
                    $class = $class_id;

                     $data = array();
        $results = array();
        $std_arr = array();
        $data['sch_setting'] = $this->setting_model->get();
        $data['certificate'] = $this->Generatecertificate_model->getcertificatebyid('100');



                $data['students'] = $this->student_model->getStudentsById($sid);

                foreach ($data['students'] as $key => $value) {
                    
                    $this->db->select('classes.*')->from('student_session');
                    $this->db->join('classes', 'student_session.class_id = classes.id');
                    $this->db->where('student_id', $value->id);
                    $this->db->where('session_id',  $session);
                    $query = $this->db->get();
                    $last_session = $query->row();
                   $data['students'][$key]->name=$this->customlib->getFullName($value->firstname,$value->middlename,$value->lastname,$this->sch_setting_detail->middlename,$this->sch_setting_detail->lastname);
                   $data['students'][$key]->previous_class=$last_session->class;
                   }
              
                
                $data['sch_setting'] = $this->sch_setting_detail;
                 $certificates = $this->load->view('admin/certificate/printcertificate', $data, true);
                echo "<style type='text/css' >td{top:100px !important}</style><center><div style='height:auto;margin-right:300px;margin-left:300px;margin-top:80px'  >".$certificates."</div></center>";
                exit();
              }
        }
        $page = $this->cms_page_model->getBySlug(urldecode($slug));
        if (!$page) {
            $this->data['page'] = $this->cms_page_model->getBySlug('404-page');
        } else {

            $this->data['page'] = $page;
        }

        if ($page['is_homepage']) {
            redirect('frontend');
        }
        $this->data['active_menu']       = $slug;
        $this->data['page_side_bar']     = $this->data['page']['sidebar'];
        $this->data['page_content_type'] = "";
        if (!empty($this->data['page']['category_content'])) {
            $content_array = $this->data['page']['category_content'];
            reset($content_array);
            $first_key            = key($content_array);
            $totalRec             = count($this->cms_program_model->getByCategory($content_array[$first_key]));
            $config['target']     = '#postList';
            $config['base_url']   = base_url() . 'welcome/ajaxPaginationData';
            $config['total_rows'] = $totalRec;
            $config['per_page']   = $this->perPage;
            $config['link_func']  = 'searchFilter';
            $this->ajax_pagination->initialize($config);
            //get the posts data
            $this->data['page']['category_content'][$first_key] = $this->cms_program_model->getByCategory($content_array[$first_key], array('limit' => $this->perPage));

            $this->data['page_content_type'] = $content_array[$first_key];
            //load the view
        }
        $this->data['page_form'] = false;

        if (strpos($page['description'], '[form-builder:') !== false) {
            $this->data['page_form'] = true;
            $start                   = '[form-builder:';
            $end                     = ']';

            $form_name = $this->customlib->getFormString($page['description'], $start, $end);

            $form = $this->config->item($form_name);

            $this->data['form_name'] = $form_name;
            $this->data['form']      = $form;

            if (!empty($form)) {
                foreach ($form as $form_key => $form_value) {

                    if (isset($form_value['validation'])) {
                        $display_string = ucfirst(preg_replace('/[^A-Za-z0-9\-]/', ' ', $form_value['id']));
                        if ($form_value['id'] == "captcha") {
                            $this->form_validation->set_rules($form_value['id'], $display_string, $form_value['validation']);
                        } else {
                            $this->form_validation->set_rules($form_value['id'], $display_string, $form_value['validation']);
                        }
                    }
                }

                if ($this->form_validation->run() == false) {

                } else {
                    $setting = $this->frontcms_setting_model->get();

                    $response_message = $form['email_title']['mail_response'];
                    $record           = $this->input->post();

                    if ($record['form_name'] == 'contact_us') {
                        $email     = $this->input->post('email');
                        $name      = $this->input->post('name');
                        $cont_data = array(
                            'name'    => $name . " <a href='mailto:$email'>(" . $email . ")</a>",
                            'source'  => 'Online',
                            'email'   => $this->input->post('email'),
                            'purpose' => $this->input->post('subject'),
                            'date'    => date('Y-m-d'),
                            'note'    => $this->input->post('description') . " (Sent from online front site)",
                        );
                        $visitor_id = $this->Visitors_model->add($cont_data);
                    }

                    if ($record['form_name'] == 'complain') {
                        $complaint_data = array(
                            'complaint_type' => 'General',
                            'source'         => 'Online',
                            'name'           => $this->input->post('name'),
                            'email'          => $this->input->post('email'),
                            'contact'        => $this->input->post('contact_no'),
                            'date'           => date('Y-m-d'),
                            'description'    => $this->input->post('description'),
                        );
                        $complaint_id = $this->complaint_Model->add($complaint_data);
                    }

                    $email_subject = $record['email_title'];
                    $mail_body     = "";
                    unset($record['email_title']);
                    unset($record['submit']);
                    foreach ($record as $fetch_k_record => $fetch_v_record) {
                        $mail_body .= ucwords($fetch_k_record) . ": " . $fetch_v_record;
                        $mail_body .= "<br/>";
                    }
                    if (!empty($setting) && $setting->contact_us_email != "") {

                        $this->mailer->send_mail($setting->contact_us_email, $email_subject, $mail_body);
                    }

                    $this->session->set_flashdata('msg', $response_message);
                    redirect('page/' . $slug, 'refresh');
                }
            }
        }

        $this->load_theme('pages/page');
    }

    public function ajaxPaginationData()
    {
        $page              = $this->input->post('page');
        $page_content_type = $this->input->post('page_content_type');
        if (!$page) {
            $offset = 0;
        } else {
            $offset = $page;
        }
        $data['page_content_type'] = $page_content_type;
        //total rows count
        $totalRec = count($this->cms_program_model->getByCategory($page_content_type));
        //pagination configuration
        $config['target']     = '#postList';
        $config['base_url']   = base_url() . 'welcome/ajaxPaginationData';
        $config['total_rows'] = $totalRec;
        $config['per_page']   = $this->perPage;
        $config['link_func']  = 'searchFilter';
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data['category_content'] = $this->cms_program_model->getByCategory($page_content_type, array('start' => $offset, 'limit' => $this->perPage));
        //load the view
        $this->load->view('themes/default/pages/ajax-pagination-data', $data, false);
    }

    public function read($slug)
    {

        $this->data['active_menu'] = 'home';
        $page                      = $this->cms_program_model->getBySlug(urldecode($slug));

        $this->data['page_side_bar']  = $page['sidebar'];
        $this->data['featured_image'] = $page['feature_image'];
        $this->data['page']           = $page;
        $this->load_theme('pages/read');
    }

    public function getSections()
    {

        $class_id = $this->input->post('class_id');
        $data     = $this->section_model->getClassBySectionAll($class_id);
        echo json_encode($data);
    }

    public function admission()
    {

        if ($this->module_lib->hasActive('online_admission')) {
            $this->data['active_menu'] = 'online-admission';
            $page                      = array('title' => 'Online Admission Form', 'meta_title' => 'online admission form', 'meta_keyword' => 'online admission form', 'meta_description' => 'online admission form');

            $this->data['page_side_bar']  = false;
            $this->data['featured_image'] = false;
            $this->data['page']           = $page;
            ///============
            $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();

            ///////===
            $genderList               = $this->customlib->getGender();
            $this->data['genderList'] = $genderList;
            $this->data['title']      = 'Add Student';
            $this->data['title_list'] = 'Recently Added Student';

            $data["student_categorize"] = 'class';
            $session                    = $this->setting_model->getCurrentSession();

            $class                     = $this->class_model->getAll();
            $this->data['classlist']   = $class;
            $userdata                  = $this->customlib->getUserData();
            $this->data['sch_setting'] = $this->sch_setting_detail;

            $category                   = $this->category_model->get();
            $this->data['categorylist'] = $category;
            if ($this->captchalib->is_captcha('admission')) {
                $this->form_validation->set_rules('captcha', 'Captcha', 'trim|required|callback_check_captcha');
            }
            $this->form_validation->set_rules(
            'email', $this->lang->line('email'), array(
                'valid_email','required',
                array('check_student_email_exists', array($this->student_model, 'check_student_email_exists')),
            )
        ); 
            $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');

            if ($this->form_validation->run() == false) {

                $this->load_theme('pages/admission');
            } else { 
                //==============
                $document_validate = true;
                $image_validate    = $this->config->item('file_validate');
                $result            = $this->filetype_model->get();
                if (isset($_FILES["document"]) && !empty($_FILES['document']['name'])) {

                    $file_type = $_FILES["document"]['type'];
                    $file_size = $_FILES["document"]["size"];
                    $file_name = $_FILES["document"]["name"];

                    $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->file_extension)));
                    $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->file_mime)));
                    $ext               = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    if ($files = filesize($_FILES['document']['tmp_name'])) {

                        if (!in_array($file_type, $allowed_mime_type)) {
                            $this->data['error_message'] = 'File Type Not Allowed';
                            $document_validate           = false;
                        }

                        if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                            $this->data['error_message'] = 'Extension Not Allowed';
                            $document_validate           = false;
                        }
                        if ($file_size > $result->file_size) {
                            $this->data['error_message'] = 'File should be less than' . number_format($image_validate['upload_size'] / 1048576, 2) . " MB";
                            $document_validate           = false;
                        }
                    }
                }
                //=====================
                if ($document_validate) {

                    $class_id   = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');

                    $data = array(
                        'roll_no'             => $this->input->post('roll_no'),
                        'mobileno'            => $this->input->post('mobileno'),
                        'email'               => $this->input->post('email'),
                        'firstname'           => $this->input->post('firstname'),
                        'lastname'            => $this->input->post('lastname'),
                        'mobileno'            => $this->input->post('mobileno'),
                        'class_section_id'    => $this->input->post('section_id'),
                        'guardian_is'         => $this->input->post('guardian_is'),
                        'dob'                 => date('Y-m-d', strtotime($this->input->post('dob'))),
                        'current_address'     => $this->input->post('current_address'),
                        'permanent_address'   => $this->input->post('permanent_address'),
                        'father_name'         => $this->input->post('father_name'),
                        'father_phone'        => $this->input->post('father_phone'),
                        'father_occupation'   => $this->input->post('father_occupation'),
                        'mother_name'         => $this->input->post('mother_name'),
                        'mother_phone'        => $this->input->post('mother_phone'),
                        'mother_occupation'   => $this->input->post('mother_occupation'),
                        'guardian_occupation' => $this->input->post('guardian_occupation'),
                        'guardian_email'      => $this->input->post('guardian_email'),
                        'gender'              => $this->input->post('gender'),
                        'guardian_name'       => $this->input->post('guardian_name'),
                        'guardian_relation'   => $this->input->post('guardian_relation'),
                        'guardian_phone'      => $this->input->post('guardian_phone'),
                        'guardian_address'    => $this->input->post('guardian_address'),
                        'admission_date'      => date('Y/m/d'),
                        'measurement_date'    => date('Y/m/d'),
                    ); 
                    if (isset($_FILES["document"]) && !empty($_FILES['document']['name'])) {
                        $time     = md5($_FILES["document"]['name'] . microtime());
                        $fileInfo = pathinfo($_FILES["document"]["name"]);
                        $doc_name = $time . '.' . $fileInfo['extension'];
                        move_uploaded_file($_FILES["document"]["tmp_name"], "./uploads/student_documents/online_admission_doc/" . $doc_name);

                        $data['document'] = $doc_name;
                    }

                    $insert_id = $this->onlinestudent_model->add($data);

                    $this->session->set_flashdata('msg', '<div class="alert alert-success">Thanks for registration. Please note your reference number ' . $insert_id . ' for further communication.</div>');

                    redirect($_SERVER['HTTP_REFERER'], 'refresh');
                }

                $this->load_theme('pages/admission');
            }
        }
    }

    public function check_captcha($captcha)
    {
        if ($captcha != $this->session->userdata('captchaCode')):
            $this->form_validation->set_message('check_captcha', $this->lang->line('incorrect_captcha'));
            return false;
        else:
            return true;
        endif;
    }

    public function logout_superadmin(){
        unset($_SESSION['login_db']);
        redirect('/welcome/add_db_login');
    }

    public function update_db(){
        if($this->input->post()){
                //echo "hi";
                 $a = array(    
                    'school_name' => $this->input->post('school_name') , 
                );
                $q = $this->db->get_where('all_dbs',$a);
                $x = $q->row_array();
               
                if(isset($x['id'])){
                    $data['error_school_name'] = "School name already exit!"; 
                    redirect('/welcome/add_db',$data);

                }

                $q  = array(
                    'school_name' =>  $this->input->post('school_name') , 
                    'db_password' =>  $this->input->post('db_password') , 
                    'db_user_name' =>  $this->input->post('db_user_name') , 
                    'db_user' =>  $this->input->post('db_user') , 
                );
                $d  = array('id' => $_POST['did'] );
                $this->db->where($d);
                $this->db->update('all_dbs',$q);
                //echo  $this->db->last_query();
                redirect('/welcome/add_db');
            }

    }
    public function add_db(){

      
            if(!isset($_SESSION['login_db'])){
                  
                redirect('/welcome/add_db_login');

            }
             
            if(isset($_GET['did'])){
              $a = array(    
                    'id' => $_GET['did'], 
                );
                $q = $this->db->get_where('all_dbs',$a);
                $x = $q->row_array();
                   $data['one_db'] = $x;
            }

            if($this->input->post()){

                 $a = array(    
                    'school_name' => $this->input->post('school_name') , 
                );
                $q = $this->db->get_where('all_dbs',$a);
                $x = $q->row_array();
               
                if(isset($x['id'])){
                    $data['error_school_name'] = "School name already exit!"; 
                    redirect('/welcome/add_db',$data);

                }

                $q  = array(
                    'school_name' =>  $this->input->post('school_name') , 
                    'db_password' =>  $this->input->post('db_password') , 
                    'db_user_name' =>  $this->input->post('db_user_name') , 
                    'db_user' =>  $this->input->post('db_user') , 
                );

                $this->db->insert('all_dbs',$q);
                redirect('/welcome/add_db');
            }
            $this->db->order_by('id','desc');
            $a  = $this->db->get('all_dbs');
            $data['dbs'] = $a->result_array();
            $this->load->view('add_db',$data);
    }

    public function add_db_login(){

        if($this->input->post()){
            if($this->input->post('login') == "iamowner"){
                $_SESSION['login_db'] = true;
                redirect('/welcome/add_db');
            }
        }
        $this->load->view('add_db_login');
    }

}

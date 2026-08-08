<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Studentfee extends Admin_Controller{

    public function __construct(){

        parent::__construct();
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('pushnotification');
        $this->load->model("student_model");
        $this->load->model("notification_model");
        $this->load->model("staff_model");
        $this->load->model('stuattendence_model');
        $this->load->model('setting_model');

        $this->load->helper('custom_helper');
        $this->search_type        = $this->config->item('search_type');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->smsconfig_detail = $this->smsconfig_model->get();
        $this->mailer;
    }

    public function index(){
        
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', $this->lang->line('fees_collection'));
        $this->session->set_userdata('sub_menu', 'studentfee/index');
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeSearch', $data);
        $this->load->view('layout/footer', $data);
    }

//     public function collection_report(){

//         if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
//             access_denied();
//         }

//         $data['collect_by']  = $this->studentfeemaster_model->get_feesreceived_by();
//         $data['searchlist']  = $this->customlib->get_searchtype();
//         $data['group_by']    = $this->customlib->get_groupby();
//         $feetype             = $this->feetype_model->get();
//         $data['feetypeList'] = $feetype;

//         $this->session->set_userdata('top_menu', 'Reports');
//         $this->session->set_userdata('sub_menu', 'Reports/finance');
//         $this->session->set_userdata('subsub_menu', 'Reports/finance/collection_report');
        
//         $subtotal = false;
        
//         if (isset($_POST['search_type']) && $_POST['search_type'] != '') {
            
//             $dates               = $this->customlib->get_betweendate($_POST['search_type']);
//             $data['search_type'] = $_POST['search_type'];
        
//         } else {
            
//             $dates               = $this->customlib->get_betweendate('this_year');
//             $data['search_type'] = '';
//         }

//         if (isset($_POST['collect_by']) && $_POST['collect_by'] != '') {
            
//             $data['received_by'] = $received_by = $_POST['collect_by'];
           
//         } else {
            
//             $data['received_by'] = $received_by = '';
//         }

//         // if (isset($_POST['feetype_id']) && $_POST['feetype_id'] != '') {
            
//         //     $feetype_id = $_POST['feetype_id'];
           
//         // } else {
           
//         //    $feetype_id="";
//         // }
//         //adding data 12-9-25
// if (!empty($_POST['feetype_id'])) {
//     $feetype_id = $_POST['feetype_id'];  // will be array if multiple selected
// } else {
//     $feetype_id = null;
// }
// //end

//         if (isset($_POST['group']) && $_POST['group'] != '') {
            
//             $data['group_byid'] = $group = $_POST['group'];
//             $subtotal=true;
        
//         } else {
            
//             $data['group_byid'] = $group = '';
//         }

//         $collect_by = array();
//         $collection = array();
//         $start_date = date('Y-m-d', strtotime($dates['from_date']));
//         $end_date   = date('Y-m-d', strtotime($dates['to_date']));
//         $data['collectlist'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date);

//         $this->form_validation->set_rules('search_type', $this->lang->line('search') . " " . $this->lang->line('type'), 'trim|required|xss_clean');
//         $this->form_validation->set_rules('group', $this->lang->line('group') . " " . $this->lang->line('by'), 'trim|required|xss_clean');

//         if ($this->form_validation->run() == false) {

//             $data['results'] = array();
//         } else {
            
//             $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date,$feetype_id, $received_by, $group);
            
//             if ($group != '') {

//                 if ($group == 'class') {

//                     $group_by = 'class_id';
//                 } elseif ($group == 'collection') {

//                     $group_by = 'received_by';
//                 } elseif ($group == 'mode') {

//                     $group_by = 'payment_mode';
//                 }

//                 foreach ($data['results'] as $key => $value) {

//                     $collection[$value[$group_by]][] = $value;
//                 }
//             } else {

//                 $s = 0;
//                 foreach ($data['results'] as $key => $value) {

//                     $collection[$s++] = array($value);
//                 }
//             }

//             $data['results'] = $collection;
//         }

//         $data['sch_setting'] = $this->sch_setting_detail;
        
//         $this->load->view('layout/header', $data);
//         $this->load->view('studentfee/collection_report', $data);
//         $this->load->view('layout/footer', $data);
//     }

//added on 30/10/25
public function collection_report() {

    if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
        access_denied();
    }

    // Ensure required models are loaded
    $this->load->model('feegroup_model');
    $this->load->model('feetype_model');
    $this->load->model('studentfeemaster_model');

    // Data for form dropdowns
    $data['collect_by']  = $this->studentfeemaster_model->get_feesreceived_by();
    $data['searchlist']  = $this->customlib->get_searchtype();
    $data['group_by']    = $this->customlib->get_groupby();
    $data['feetypeList'] = $this->feetype_model->get();
    $data['feegroupList']= $this->feegroup_model->get();

    // UI context
    $this->session->set_userdata('top_menu', 'Reports');
    $this->session->set_userdata('sub_menu', 'Reports/finance');
    $this->session->set_userdata('subsub_menu', 'Reports/finance/collection_report');

    $subtotal = false;

    // Dates
    if (isset($_POST['search_type']) && $_POST['search_type'] != '') {
        $dates               = $this->customlib->get_betweendate($_POST['search_type']);
        $data['search_type'] = $_POST['search_type'];
    } else {
        $dates               = $this->customlib->get_betweendate('this_year');
        $data['search_type'] = '';
    }

    // Fee group (optional)
    if (isset($_POST['fee_groups_id']) && $_POST['fee_groups_id'] !== '') {
        $fee_groups_id = $_POST['fee_groups_id'];
    } else {
        $fee_groups_id = null;
    }
    $data['fee_groups_id'] = $fee_groups_id; // keep selected in view

    // Received by
    if (isset($_POST['collect_by']) && $_POST['collect_by'] != '') {
        $data['received_by'] = $received_by = $_POST['collect_by'];
    } else {
        $data['received_by'] = $received_by = null;
    }

    // feetype: can be single or array (multiple select)
    if (!empty($_POST['feetype_id'])) {
        $feetype_id = $_POST['feetype_id'];  // array or scalar
    } else {
        $feetype_id = null;
    }
    $data['feetype_id'] = $feetype_id;

    // grouping
    if (isset($_POST['group']) && $_POST['group'] != '') {
        $data['group_byid'] = $group = $_POST['group'];
        $subtotal = true;
    } else {
        $data['group_byid'] = $group = '';
    }

    $collect_by = array();
    $collection = array();
    $start_date = date('Y-m-d', strtotime($dates['from_date']));
    $end_date   = date('Y-m-d', strtotime($dates['to_date']));

    // For initial load (not searching) you may want the collectlist — keep as before
    $data['collectlist'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date);

    // Validation
    $this->form_validation->set_rules('search_type', $this->lang->line('search') . " " . $this->lang->line('type'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('group', $this->lang->line('group') . " " . $this->lang->line('by'), 'trim|required|xss_clean');

    if ($this->form_validation->run() == false) {
        $data['results'] = array();
    } else {
        // Pass fee_groups_id and feetype_id down to model
        $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport(
            $start_date,
            $end_date,
            $feetype_id,
            $received_by,
            $group,
            $fee_groups_id
        );

        if ($group != '') {

            if ($group == 'class') {
                $group_by = 'class_id';
            } elseif ($group == 'collection') {
                $group_by = 'received_by';
            } elseif ($group == 'mode') {
                $group_by = 'payment_mode';
            } else {
                $group_by = $group;
            }

            foreach ($data['results'] as $key => $value) {
                // safety: if index exists
                if (isset($value[$group_by])) {
                    $collection[$value[$group_by]][] = $value;
                } else {
                    $collection['others'][] = $value;
                }
            }
        } else {
            $s = 0;
            foreach ($data['results'] as $key => $value) {
                $collection[$s++] = array($value);
            }
        }

        $data['results'] = $collection;
    }
//added on 31/03/26
      if (!empty($data['results'])) {
        foreach ($data['results'] as $group_key => $group_values) {
            foreach ($group_values as $index => $collect) {
                if (isset($collect['student_id']) && !empty($collect['student_id'])) {
                    // Get student details with student_session
                    $student = $this->student_model->getRecentRecord($collect['student_id']);
                    
                    // Initialize
                    $transport_assigned = 'No';
                    $hostel_assigned = 'No';
                    
                    if (!empty($student['student_session_id'])) {
                        // Check if transport/hostel is assigned in fee structure
                        $transport_hostel = $this->studentfeemaster_model->getStudentTransportFee($student['student_session_id']);
                        
                        if (!empty($transport_hostel)) {
                            foreach ($transport_hostel as $item) {
                                if (isset($item->transport)) {
                                    if ($item->transport == 1) {
                                        $transport_assigned = 'Yes';
                                    }
                                    if ($item->transport == 2) {
                                        $hostel_assigned = 'Yes';
                                    }
                                }
                            }
                        }
                    }
                    
                    // Add to the collection array
                    $data['results'][$group_key][$index]['transport_assigned'] = $transport_assigned;
                    $data['results'][$group_key][$index]['hostel_assigned'] = $hostel_assigned;
                } else {
                    $data['results'][$group_key][$index]['transport_assigned'] = 'No';
                    $data['results'][$group_key][$index]['hostel_assigned'] = 'No';
                }
            }
        }
    }

    //end

    $data['sch_setting'] = $this->sch_setting_detail;

    $this->load->view('layout/header', $data);
    $this->load->view('studentfee/collection_report', $data);
    $this->load->view('layout/footer', $data);
}
//end

    public function discount_collection_report()
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }

        $data['collect_by'] = $this->studentfeemaster_model->get_feesreceived_by();
        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['group_by']   = $this->customlib->get_groupby();

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'studentfee/discount_collection_report');

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {

            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {

            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }
        //  $dates               = $this->customlib->get_betweendate('this_year');
         //  $received_by = '';//$_POST['collect_by'];
              

      


        $collect_by = array();
        $collection = array();
        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));
        //  $data['collectlist'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date);

        //        $this->form_validation->set_rules('search_type', $this->lang->line('search') . " " . $this->lang->line('type'), 'trim|required|xss_clean');
      

            $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date);
          //          $collection[$value[$group_by]][] = $value;
                $s = 0;
                foreach ($data['results'] as $key => $value) {
                    $collection[$value['student_id']][] = $value;
                }
            $data['results'] = $collection;
        
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/discount_report', $data);
        $this->load->view('layout/footer', $data);
    }
        public function collection_report_month()
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
            $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport_month();//array();
            
            //ADDING DATA FOR DATE WISE COLLECTION REPORT 14-10-2025
            $data['date_results'] = $this->studentfeemaster_model->getFeeCollectionReport_date();
            //END
            
         $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'studentfee/collection_report_month');
        
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/collection_report_month', $data);
        $this->load->view('layout/footer', $data);
    }
    
    // public function detailed_report_group(){
    //     //addingg
    //     // 🔹 Prevent timeout/memory error for large schools
    // ini_set('memory_limit', '1024M');     // you can try 512M first
    // ini_set('max_execution_time', 900);   // 5 minutes
    // //end

    //     if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            
    //         access_denied();
    //     }
        
    //     $data['class_id']   = $this->input->post('class_id');
    //     $data['section_id'] = $this->input->post('section_id');
        
    //     $this->session->set_userdata('top_menu', 'Reports');
    //     $this->session->set_userdata('sub_menu', 'Reports/finance');
    //     $this->session->set_userdata('subsub_menu', 'studentfee/detailed_report_group');
        
    //     $data['results']     = $this->studentfeemaster_model->getFeeCollectionReport_detailed($data['class_id'],$data['section_id']);

    //     //added on 30/03/26
    //     if (!empty($data['results'])) {
    //     foreach ($data['results'] as $student_id => $student_data) {
    //         // Get student details
    //         $student = $this->student_model->getRecentRecord($student_id);
            
    //         // Initialize transport/hostel status
    //         $data['results'][$student_id]['transport_assigned'] = 'No';
    //         $data['results'][$student_id]['hostel_assigned'] = 'No';
            
    //         // Check transport/hostel assignment
    //         if (!empty($student['student_session_id'])) {
    //             $transport_hostel = $this->studentfeemaster_model->getStudentTransportFee($student['student_session_id']);
                
    //             if (!empty($transport_hostel)) {
    //                 foreach ($transport_hostel as $item) {
    //                     if (isset($item->transport)) {
    //                         if ($item->transport == 1) {
    //                             $data['results'][$student_id]['transport_assigned'] = 'Yes';
    //                         }
    //                         if ($item->transport == 2) {
    //                             $data['results'][$student_id]['hostel_assigned'] = 'Yes';
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // }
    // //end

    //     $data['classlist']   = $this->class_model->get();
    //     $data['sch_setting'] = $this->sch_setting_detail;
        
    //     $this->load->view('layout/header', $data);
    //     $this->load->view('studentfee/detailed_report_group', $data);
    //     $this->load->view('layout/footer', $data);
    // }

public function detailed_report_group()
{
    ini_set('memory_limit', '1024M');
    ini_set('max_execution_time', 900);

    if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
        access_denied();
    }

    $this->load->library('pagination');

    $data['class_id'] = $this->input->post('class_id');
    $data['section_id'] = $this->input->post('section_id');

    // keep filters during pagination
    if (empty($data['class_id'])) {
        $data['class_id'] = $this->input->get('class_id');
    }

    if (empty($data['section_id'])) {
        $data['section_id'] = $this->input->get('section_id');
    }

    $this->session->set_userdata('top_menu', 'Reports');
    $this->session->set_userdata('sub_menu', 'Reports/finance');
    $this->session->set_userdata('subsub_menu', 'studentfee/detailed_report_group');

    $per_page = 50;
    $offset = $this->input->get('per_page') ? (int)$this->input->get('per_page') : 0;

    // get all data only for total count
    $all_results = $this->studentfeemaster_model->getFeeCollectionReport_detailed(
        $data['class_id'],
        $data['section_id']
    );

    $total_rows = count($all_results);

    if (isset($all_results['category'])) {
        $total_rows = $total_rows - 1;
    }

    $config['base_url'] = base_url('studentfee/detailed_report_group') . '?' . http_build_query([
        'class_id'   => $data['class_id'],
        'section_id' => $data['section_id']
    ]);

    $config['total_rows'] = $total_rows;
    $config['per_page'] = $per_page;
    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'per_page';
    $config['reuse_query_string'] = true;

    $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
    $config['full_tag_close'] = '</ul>';

    $config['first_tag_open'] = '<li>';
    $config['first_tag_close'] = '</li>';

    $config['last_tag_open'] = '<li>';
    $config['last_tag_close'] = '</li>';

    $config['next_tag_open'] = '<li>';
    $config['next_tag_close'] = '</li>';

    $config['prev_tag_open'] = '<li>';
    $config['prev_tag_close'] = '</li>';

    $config['cur_tag_open'] = '<li class="active"><a href="#">';
    $config['cur_tag_close'] = '</a></li>';

    $config['num_tag_open'] = '<li>';
    $config['num_tag_close'] = '</li>';

    $this->pagination->initialize($config);

    // remove category before slicing
    $category = [];
    if (isset($all_results['category'])) {
        $category = $all_results['category'];
        unset($all_results['category']);
    }

    $student_results = array_values($all_results);

    $paged_results = array_slice($student_results, $offset, $per_page);

    $results = [];
    $results['category'] = $category;

    foreach ($paged_results as $student_data) {
        if (isset($student_data['student_id'])) {
            $results[$student_data['student_id']] = $student_data;
        } else {
            $results[] = $student_data;
        }
    }

    $data['results'] = $results;
$data['pagination'] = $this->pagination->create_links();
$data['total_records'] = $config['total_rows'];
$data['per_page'] = $per_page;

    $data['classlist'] = $this->class_model->get();
    $data['sch_setting'] = $this->sch_setting_detail;

    $this->load->view('layout/header', $data);
    $this->load->view('studentfee/detailed_report_group', $data);
    $this->load->view('layout/footer', $data);
}

public function export_all_excel()
{
    $class_id   = $this->input->get('class_id');
    $section_id = $this->input->get('section_id');

    $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport_detailed($class_id, $section_id);
    $data['months'] = MONTH_LIST;

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=all_fee_collection_report.xls");

    $this->load->view('studentfee/export_all_excel', $data);
}

public function export_all_pdf()
{
    $class_id   = $this->input->get('class_id');
    $section_id = $this->input->get('section_id');

    $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport_detailed($class_id, $section_id);
    $data['months'] = MONTH_LIST;
    $data['class_id'] = $class_id;
    $data['section_id'] = $section_id;

    $this->load->view('studentfee/export_all_pdf', $data);
}
    

    public function pdf()
    {
        $this->load->helper('pdf_helper');
    }

    public function search()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title']           = 'Student Search';
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $button                  = $this->input->post('search');
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeSearch', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {

                    } else {
                        $resultlist         = $this->student_model->searchByClassSection($class, $section);
                        $data['resultlist'] = $resultlist;
                    }
                } else if ($search == 'search_full') {
                    $resultlist         = $this->student_model->searchFullText($search_text);
                    $data['resultlist'] = $resultlist;
                }
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/studentfeeSearch', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    function ajaxsearch(){
            $search_text = $this->input->post('search_text');
            if($search_text != ""){

                $resultlist = $this->student_model->searchFullText($search_text);
                $response = '<div style="margin-left:20px;margin-right:20px">';
                foreach ($resultlist as $value) {
                    if($value['image'] != ""){
                        $image = '<img  src="'.base_url($value['image']).'"  style="height:90px;width:90px;padding-top:10px">';
                    }
                    else{
                        $image = '<i class="fa fa-user"  style="font-size:90px"></i>';

                    }
                    $response.='<div  data_name="'.$value['student_session_id'].'" class=" search_stud row ml-5 mr-5" style="height:100px;border:2px solid grey;border-radius:10px;border-collapse: separate; margin-top:20px;cursor:pointer "><div class="col-md-4" >'.$image.'</div><div class="col-md-8" ><h5 style="color:red">'.$value['firstname'].' </h5><h5>'.$value['father_name'].' , '.$value['class'].','.$value['section'].'</h5></div></div>';
                    
                }

            }

            echo $response.='</div>';
        
    }

    public function feesearch(){


        if (!$this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
            
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/feesearch');
        
        $data['title']       = 'student fees';
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['sch_setting'] = $this->sch_setting_detail;
        $feesessiongroup     = $this->feesessiongroup_model->getFeesByGroup();

        $data['feesessiongrouplist'] = $feesessiongroup;
        $data['fees_group']          = "";

        //$student_due_fee = $this->studentfeemaster_model->getStudentFees($id);
        
        if (isset($_POST['feegroup_id']) && $_POST['feegroup_id'] != '') {
            
            $data['fees_group'] = $_POST['feegroup_id'];
        }

        $this->form_validation->set_rules('feegroup_id', $this->lang->line('fee_group'), 'trim|required|xss_clean');

        //  $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == false) {
            
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        
        } else {
            
            $data['student_due_fee'] = array();
            $feegroup_id             = $this->input->post('feegroup_id');
            $feegroup                = explode("-", $feegroup_id);
            $feegroup_id             = $feegroup[0];
            $fee_groups_feetype_id   = $feegroup[1];
            $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $classwise_id            = $this->input->post('classwise_id');
            
            if($classwise_id == 0){
                
                $class_id = 0;
            }

            $student_due_fee = $this->studentfee_model->getDueStudentFees($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id);

            // if (!empty($student_due_fee)) {
                
            //     foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {

            //         $student_due_fees= $this->studentfeemaster_model->getStudentFees($student_due_fee_value['student_session_id']);

            //         $total_amount = 0; // Initialize total_amount here

            //         /* due fee */

            //         foreach ($student_due_fees as $key => $fee) {

            //             foreach ($fee->fees as $fee_key => $fee_value) {

            //                 $total_amount = $total_amount + $fee_value->amount;
            //             }

            //         }

            //         /* due fee */

            //         //$amt_due = $student_due_fee_value[$student_due_fee_key]['amount'];
            //         $total_amount = $student_due_fee_value[$student_due_fee_key]['amount'];

            //         $student_due_fee[$student_due_fee_key]['amount_discount'] = 0;
            //         $student_due_fee[$student_due_fee_key]['amount_fine']     = 0;
            //         $a = json_decode($student_due_fee_value['amount_detail']);

            //         $total_due_amount = array('total_due_amount' => $total_amount);
            //         array_push($total_due_amount,$student_due_fee[$student_due_fee_key]);
                   
            //         if (!empty($a)) {
                        
            //             $amount          = 0;
            //             $amount_discount = 0;
            //             $amount_fine     = 0;

            //             foreach ($a as $a_key => $a_value) {
                            
            //                 $amount          = $amount + $a_value->amount;
            //                 $amount_discount = $amount_discount + $a_value->amount_discount;
            //                 $amount_fine     = $amount_fine + $a_value->amount_fine;
            //             }
                        
            //             if ($total_amount <= $amount) {

            //                 unset($student_due_fee[$student_due_fee_key]);
                        
            //             } else {

            //                 $student_due_fee[$student_due_fee_key]['amount']          = $total_amount;
            //                 $student_due_fee[$student_due_fee_key]['amount_detail']   = $amount;
            //                 $student_due_fee[$student_due_fee_key]['amount_discount'] = $amount_discount;
            //                 $student_due_fee[$student_due_fee_key]['amount_fine']     = $amount_fine;
            //             }
            //         }
            //     }

            // }
//added on 02/12/25
            if (!empty($student_due_fee)) {
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {

                    $student_due_fees = $this->studentfeemaster_model->getStudentFees($student_due_fee_value['student_session_id']);

                $total_amount = 0;
                    foreach ($student_due_fees as $fee) {
                        foreach ($fee->fees as $fee_value) {
                            if ($fee_value->fee_groups_feetype_id == $fee_groups_feetype_id) {   // take only selected fee group
                                $total_amount += $fee_value->amount;
                            }
                        }
                    }


                        $amount_paid     = 0;
                        $amount_discount = 0;
                        $amount_fine     = 0;

                        $a = json_decode($student_due_fee_value['amount_detail']);
                        if (!empty($a)) {
                            foreach ($a as $pd) {
                                $amount_paid     += $pd->amount;
                                $amount_discount += $pd->amount_discount;
                                $amount_fine     += $pd->amount_fine;
                            }
                        }

                        // Calculate pending balance
                        $balance = $total_amount - ($amount_paid + $amount_discount);

                        // If no balance, remove student from due list
                    // hide student if fee fully paid OR overpaid
                        if ($balance > 0) {
                            $student_due_fee[$student_due_fee_key]['amount']          = $total_amount;      // actual total fee
                            $student_due_fee[$student_due_fee_key]['amount_detail']   = $amount_paid;       // paid amount
                            $student_due_fee[$student_due_fee_key]['amount_discount'] = $amount_discount;
                            $student_due_fee[$student_due_fee_key]['amount_fine']     = $amount_fine;
                            $student_due_fee[$student_due_fee_key]['balance']         = $balance;           // NEW FIELD
                        } else {
                            unset($student_due_fee[$student_due_fee_key]);
                        }

                        }
        }
//end
            $t = $this->db->get('message_template');
            $data['t'] = $t->result_array();
            $data['student_due_fee'] = $student_due_fee;

            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        }
    }
    
    public function feesearch_full()
    {
        if (!$this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/feesearch_full');
        $data['title']       = 'student due fees';
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['sch_setting'] = $this->sch_setting_detail;
        $feesessiongroup     = $this->feesessiongroup_model->getFeesByGroup();

        $data['feesessiongrouplist'] = $feesessiongroup;
        $data['fees_group']          = "";
        if (isset($_POST['feegroup_id']) && $_POST['feegroup_id'] != '') {
            $data['fees_group'] = $_POST['feegroup_id'];
        }

        $this->form_validation->set_rules('classwise_id', $this->lang->line('fee_group'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/previous_session_fee_search', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data['student_due_fee'] = array();
            $feegroup_id             = $this->input->post('feegroup_id');
            $feegroup                = explode("-", $feegroup_id);
            $feegroup_id             = $feegroup[0];
            $fee_groups_feetype_id   = $feegroup[1];
             $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $classwise_id               = $this->input->post('classwise_id');
            
            if($classwise_id == 0){
                
                $class_id = 0;
            }
            
            $student_due_fee = $this->studentfee_model->getStudentdueFee( $class_id, $section_id);
            
            //$student_due_fees = $this->studentfee_model->getDueStudentFees($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id);
            
            if (!empty($student_due_fee)) {
                
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {
                    
                    $amt_due = $student_due_fee_value['amount'];
                    $student_due_fee[$student_due_fee_key]['amount_discount'] = 0;
                    $student_due_fee[$student_due_fee_key]['amount_fine']     = 0;
                    $a = json_decode($student_due_fee_value['amount_detail']);
                    
                    if (!empty($a)) {
                        
                        $amount          = 0;
                        $amount_discount = 0;
                        $amount_fine     = 0;

                        foreach ($a as $a_key => $a_value) {
                            
                            $amount          = $amount + $a_value->amount;
                            $amount_discount = $amount_discount + $a_value->amount_discount;
                            $amount_fine     = $amount_fine + $a_value->amount_fine;
                        }
                        
                        if ($amt_due <= $amount) {
                            
                            unset($student_due_fee[$student_due_fee_key]);
                        
                        } else {

                            $student_due_fee[$student_due_fee_key]['amount_detail']   = $amount;
                            $student_due_fee[$student_due_fee_key]['amount_discount'] = $amount_discount;
                            $student_due_fee[$student_due_fee_key]['amount_fine']     = $amount_fine;
                        }
                    }
                }
            }

            $data['student_due_fee'] = $student_due_fee;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function reportbyname()
    {
        if (!$this->rbac->hasPrivilege('fees_statement', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/reportbyname');
        $data['title']       = 'student fees';
        $data['title']       = 'student fees';
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['sch_setting'] = $this->sch_setting_detail;

        if ($this->input->server('REQUEST_METHOD') == "GET") {

            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByName', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|required|xss_clean');

            if ($this->form_validation->run() == false) {

                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);
            } else {

                $data['student_due_fee'] = array();
                $class_id                = $this->input->post('class_id');
                $section_id              = $this->input->post('section_id');
                $student_id              = $this->input->post('student_id');
                $student                 = $this->student_model->get($student_id);
                $data['student']         = $student;

                $student_due_fee              = $this->studentfeemaster_model->getStudentFees($student['student_session_id']);
                $student_discount_fee         = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
                $data['student_discount_fee'] = $student_discount_fee;
                $data['student_due_fee']      = $student_due_fee;
                $data['class_id']             = $class_id;
                $data['section_id']           = $section_id;
                $data['student_id']           = $student_id;
                $category                     = $this->category_model->get();
                $data['categorylist']         = $category;
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    public function reportbyclass()
    {
        $data['title']     = 'student fees';
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $student_fees_array      = array();
            $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $student_result          = $this->student_model->searchByClassSection($class_id, $section_id);
            $data['student_due_fee'] = array();
            if (!empty($student_result)) {
                foreach ($student_result as $key => $student) {
                    $student_array                      = array();
                    $student_array['student_detail']    = $student;
                    $student_session_id                 = $student['student_session_id'];
                    $student_id                         = $student['id'];
                    $student_due_fee                    = $this->studentfee_model->getDueFeeBystudentSection($class_id, $section_id, $student_session_id);
                    $student_array['fee_detail']        = $student_due_fee;
                    $student_fees_array[$student['id']] = $student_array;
                }
            }
            $data['class_id']           = $class_id;
            $data['section_id']         = $section_id;
            $data['student_fees_array'] = $student_fees_array;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function view($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        $data['title']      = 'studentfee List';
        $studentfee         = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeShow', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteFee()
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_delete')) {
            access_denied();
        }
        $invoice_id  = $this->input->post('main_invoice');
        $sub_invoice = $this->input->post('sub_invoice');
        if (!empty($invoice_id)) {
            $this->studentfee_model->remove($invoice_id, $sub_invoice);
        }
        $array = array('status' => 'success', 'result' => 'success',);
        echo json_encode($array);
    }

    public function canceltransactions()
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', $this->lang->line('fees_collection'));
        $this->session->set_userdata('sub_menu', 'studentfee/canceltransactions');
        
       
       
          
           $data['transactions'] = $this->studentfee_model->canceltransactions();
        
        
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/revert_transactions.php', $data);
        $this->load->view('layout/footer', $data);
    }

    public function updateFee($student_fees_master_id,$fee_groups_feetype_id,$sub_invoice)
    {

        if (!$this->rbac->hasPrivilege('collect_fees', 'can_delete')) {
            access_denied();
        }

        $this->db->select('student_fees_deposite.*,student_fees_master.student_session_id');
        $this->db->join('student_fees_master','student_fees_master.id=student_fees_master_id');
          $this->db->where('student_fees_master_id', $student_fees_master_id);
        $this->db->where('fee_groups_feetype_id', $fee_groups_feetype_id);
        $q = $this->db->get('student_fees_deposite');
        if ($q->num_rows() > 0) {
              $row = $q->row();
       
            $a                               = json_decode($row->amount_detail, true);
            $new_arr=array();
            foreach($a as $asss){
                if($asss['inv_no']==$sub_invoice){
                    $asss['accepted']=0;
                }
                $new_arr[]=$asss;
            }
         //    echo '<pre>';print_r($new_arr);die;
            
           
              
        
            $this->db->where('id', $row->id);

            $data['amount_detail']           = json_encode($new_arr);

            $this->db->update('student_fees_deposite', $data);
          
            
        }
         redirect('studentfee/addfee/'.$row->student_session_id);
    }


    public function deleteStudentDiscount()
    {

        $discount_id = $this->input->post('discount_id');
        if (!empty($discount_id)) {
            $data = array('id' => $discount_id, 'status' => 'assigned', 'payment_id' => "");
            $this->feediscount_model->updateStudentDiscount($data);
        }
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    public function getcollectfee(){

        $setting_result      = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $record              = $this->input->post('data');
        $record_array        = json_decode($record);

        $fees_array = array();

        $selected_fee_master_id = 0;
        
        foreach ($record_array as $key => $value) {
            
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id         = $value->fee_master_id;
            $fee_session_group_id  = $value->fee_session_group_id;
            $feeList               = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            
            $fees_array[]          = $feeList;

            $selected_fee_master_id = $fee_master_id;
        }
        
        $data['feearray'] = $fees_array;
        $data['selected_fee_master_id'] = $selected_fee_master_id;
        $data['fee_session_group_id']   = $fee_session_group_id;
        
        $result           = array(
            'view' => $this->load->view('studentfee/getcollectfee', $data, true),
        );

        $this->output->set_output(json_encode($result));
    }


    public function get_due_total($id){
      
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($id);
        
      

         $total_amount = 0;
                                    $total_deposite_amount = 0; 
                                    $total_fine_amount = 0;
                                    $total_fees_fine_amount = 0;
                              
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;

                                    foreach ($student_due_fee as $key => $fee) {

                                        foreach ($fee->fees as $fee_key => $fee_value) {
                                            $fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
                                            $fees_fine_amount = 0;
                                            if (!empty($fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    if(!$fee_deposits_value->accepted){
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                              }
                                            }
                                            if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != NULL) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) {
                                                $fees_fine_amount=$fee_value->fine_amount;
                                                $total_fees_fine_amount=$total_fees_fine_amount+$fee_value->fine_amount;
                                           }

                                            $total_amount = $total_amount + $fee_value->amount;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                            
                                    }
                                }
                                   
        echo $total_balance_amount;
    }

    public function addfee($id){
        
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_add')) {
            
            access_denied();
        }

        $data['sch_setting'] = $this->sch_setting_detail;
        $data['title']       = 'Student Detail';
        $student             = $this->student_model->getByStudentSession($id);
        $data['student']     = $student;
        $student_due_fee     = $this->studentfeemaster_model->getStudentFees($id);
        
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($id);

        $siblings = $this->student_model->getMySiblings($student['parent_id'], $student['id']);

        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee']      = $student_due_fee;
        $category                     = $this->category_model->get();
        $data['categorylist']         = $category;
        $class_section                = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"]        = $class_section;
        $session                      = $this->setting_model->getCurrentSession();
        $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;
        $data['siblings']             = $siblings;

        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentAddfee', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteTransportFee()
    {
        $id = $this->input->post('feeid');
        $this->studenttransportfee_model->remove($id);
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    public function delete($id)
    {
        $data['title'] = 'studentfee List';
        $this->studentfee_model->remove($id);
        redirect('studentfee/index');
    }

    public function create()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
        
        $data['title'] = 'Add studentfee';
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">' . $this->lang->line('success_message') . '</div>');
            redirect('studentfee/index');
        }
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_edit')) {
            access_denied();
        }
        $data['title']      = 'Edit studentfees';
        $data['id']         = $id;
        $studentfee         = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->form_validation->set_rules('category', $this->lang->line('category'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id'       => $id,
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">' . $this->lang->line('update_message') . '</div>');
            redirect('studentfee/index');
        }
    }

    

    public function printFeesByName()
    {
        $data                   = array('payment' => "0");
        $record                 = $this->input->post('data');
        $invoice_id             = $this->input->post('main_invoice');
        $sub_invoice_id         = $this->input->post('sub_invoice');
        $student_session_id     = $this->input->post('student_session_id');
        $setting_result         = $this->setting_model->get();
        $data['settinglist']    = $setting_result;
        $data['student_due_fee'] = $this->studentfeemaster_model->getStudentFees($student_session_id);

        $student                = $this->studentsession_model->searchStudentsBySession($student_session_id);
        $fee_record             = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
        $data['student']        = $student;
        $data['sub_invoice_id'] = $sub_invoice_id;
        $data['feeList']        = $fee_record;
        $data['sch_setting']    = $this->sch_setting_detail;
        $data['invoice_setting'] = $this->setting_model->get_invoice_setting();
        
        $this->load->view('print/printFeesByName', $data);
    }

    public function printFeesByGroup(){

        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
        $fee_master_id         = $this->input->post('fee_master_id');
        $fee_session_group_id  = $this->input->post('fee_session_group_id');
        $setting_result        = $this->setting_model->get();

        $data['invoice_setting'] = $this->setting_model->get_invoice_setting();
        $data['settinglist']     = $setting_result;
        $data['student_due_fee'] = $this->studentfeemaster_model->getStudentFees($fee_master_id);
        $data['feeList']         = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
        $data['sch_setting']     = $this->sch_setting_detail;
        
        $this->load->view('print/printFeesByGroup', $data);
    }

    public function printFeesByGroupArray()
    {

        $data['sch_setting'] = $this->sch_setting_detail;
        $record              = $this->input->post('data');
        $record_array        = json_decode($record);
        $fees_array          = array();
        $rec                 = array();

        foreach ($record_array as $key => $value) {

            if(isset($value->fee_groups_feetype_id)){

                $fee_groups_feetype_id = $value->fee_groups_feetype_id;
                $fee_master_id         = $value->fee_master_id;
                $fee_session_group_id  = $value->fee_session_group_id;
                $feeList               = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
                
                $fees_array[]          = $feeList;
            }
          
            if(isset($value->rec_no) && $value->rec_no != ""){
                
                $rec[] = $value->rec_no;
            }

        }

        $data['feearray'] = $fees_array;
        $data['rec'] = $rec;
        $data['invoice_setting'] = $this->setting_model->get_invoice_setting();

        $this->load->view('print/printFeesByGroupArray', $data);
    }

    public function searchpayment()
    {
        if (!$this->rbac->hasPrivilege('search_fees_payment', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/searchpayment');
        $data['title'] = 'Edit studentfees';

        $this->form_validation->set_rules('paymentid', $this->lang->line('payment_id'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

        } else {
            $paymentid = $this->input->post('paymentid');
         /*
                $invoice   = explode("/", $paymentid);

            if (array_key_exists(0, $invoice) && array_key_exists(1, $invoice)) {
                $invoice_id             = $invoice[0];
                $sub_invoice_id         = $invoice[1];
                $feeList                = $this->studentfeemaster_model->getFeeByInvoiceid($invoice_id, $sub_invoice_id);
                $data['feeList']        = $feeList;
                $data['sub_invoice_id'] = $sub_invoice_id;
            } else {
                */
                 $feeList                = $this->studentfeemaster_model->getFeeByInvoiceid($paymentid);
                // echo '<pre>';print_r($feeList );die;
                $data['feeListArr']        = $feeList;
                $data['sub_invoice_id'] = $paymentid;
//                $data['feeList'] = array();
            
        }
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/searchpayment', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addfeegroup()
    {
        $this->form_validation->set_rules('fee_session_groups', $this->lang->line('fee_group'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_session_groups' => form_error('fee_session_groups'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $student_session_id     = $this->input->post('student_session_id');
            $fee_session_groups     = $this->input->post('fee_session_groups');
            $student_sesssion_array = isset($student_session_id) ? $student_session_id : array();
            $student_ids            = $this->input->post('student_ids');
            $delete_student         = array_diff($student_ids, $student_sesssion_array);

            $preserve_record = array();
            if (!empty($student_sesssion_array)) {
                foreach ($student_sesssion_array as $key => $value) {
                    $insert_array = array(
                        'student_session_id'   => $value,
                        'fee_session_group_id' => $fee_session_groups,
                    );
                    $inserted_id = $this->studentfeemaster_model->add($insert_array);

                    $preserve_record[] = $inserted_id;
                }
            }
            if (!empty($delete_student)) {
                $this->studentfeemaster_model->delete($fee_session_groups, $delete_student);
            }

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function geBalanceFee()
    {
        $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('fee_groups_feetype_id'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_fees_master_id', 'student_fees_master_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_session_id', 'student_session_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $data                   = array();
            $student_session_id     = $this->input->post('student_session_id');
            $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
            $student_fees_master_id = $this->input->post('student_fees_master_id');
            $remain_amount_object   = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
            $discount_not_applied   = $this->getNotAppliedDiscount($student_session_id);
            $remain_amount          = json_decode($remain_amount_object)->balance;
            $remain_amount_fine     = json_decode($remain_amount_object)->fine_amount;

            $array = array('status' => 'success', 'error' => '', 'balance' => $remain_amount, 'discount_not_applied' => $discount_not_applied, 'remain_amount_fine' => $remain_amount_fine);
            echo json_encode($array);
        }
    }

    public function getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id)
    {
        $data                           = array();
        $data['fee_groups_feetype_id']  = $fee_groups_feetype_id;
        $data['student_fees_master_id'] = $student_fees_master_id;
        $result                         = $this->studentfeemaster_model->studentDeposit($data);
        $amount_balance                 = 0;
        $amount                         = 0;
        $amount_fine                    = 0;
        $amount_discount                = 0;
        $fine_amount                    = 0;
        $fee_fine_amount                = 0;
        $due_amt                        = $result->amount;
        if (strtotime($result->due_date) < strtotime(date('Y-m-d'))) {
            $fee_fine_amount = $result->fine_amount;
        }

        if ($result->is_system) {
            $due_amt = $result->student_fees_master_amount;
        }

        $amount_detail = json_decode($result->amount_detail);
        if (is_object($amount_detail)) {

            foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                $amount          = $amount + $amount_detail_value->amount;
                $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
                $amount_fine     = $amount_fine + $amount_detail_value->amount_fine;
            }
        }

        $amount_balance = $due_amt - ($amount + $amount_discount);
        $fine_amount    = abs($amount_fine - $fee_fine_amount);
        $array          = array('status' => 'success', 'error' => '', 'balance' => $amount_balance, 'fine_amount' => $fine_amount);
        return json_encode($array);
    }

    public function check_deposit($amount)
    {
        if (is_numeric($this->input->post('amount')) && is_numeric($this->input->post('amount_discount'))) {
            if ($this->input->post('amount') != "" && $this->input->post('amount_discount') != "") {
                if ($this->input->post('amount') < 0) {
                    $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_less_than_zero'));
                    return false;
                } else {
                    $student_fees_master_id = $this->input->post('student_fees_master_id');
                    $fee_groups_feetype_id  = $this->input->post('fee_groups_feetype_id');
                    $deposit_amount         = $this->input->post('amount') + $this->input->post('amount_discount');
                    $remain_amount          = $this->getStuFeetypeBalance($fee_groups_feetype_id, $student_fees_master_id);
                    $remain_amount          = json_decode($remain_amount)->balance;
                    if ($remain_amount < $deposit_amount) {
                        $this->form_validation->set_message('check_deposit', $this->lang->line('deposit_amount_can_not_be_greater_than_remaining'));
                        return false;
                    } else {
                        return true;
                    }
                }
                return true;
            }
        } elseif (!is_numeric($this->input->post('amount'))) {

            $this->form_validation->set_message('check_deposit', $this->lang->line('amount') . " " . $this->lang->line('field_must_contain_only_numbers'));

            return false;
        } elseif (!is_numeric($this->input->post('amount_discount'))) {

            return true;
        }

        return true;
    }

    public function getNotAppliedDiscount($student_session_id)
    {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }

//     public function addstudentfee(){
        
//         $this->form_validation->set_rules('student_fees_master_id', $this->lang->line('fee_master'), 'required|trim|xss_clean');
//         $this->form_validation->set_rules('fee_groups_feetype_id',$this->lang->line('student'), 'required|trim|xss_clean');
//         $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|trim|xss_clean|numeric|callback_check_deposit');
//         $this->form_validation->set_rules('amount_discount', $this->lang->line('discount'), 'required|numeric|trim|xss_clean');
//         $this->form_validation->set_rules('amount_fine', $this->lang->line('fine'), 'required|trim|numeric|xss_clean');
//         $this->form_validation->set_rules('payment_mode', $this->lang->line('payment_mode'), 'required|trim|xss_clean');

//         if ($this->form_validation->run() == false) {
            
//             $data = array(
//                 'amount'                 => form_error('amount'),
//                 'student_fees_master_id' => form_error('student_fees_master_id'),
//                 'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id'),
//                 'amount_discount'        => form_error('amount_discount'),
//                 'amount_fine'            => form_error('amount_fine'),
//                 'payment_mode'           => form_error('payment_mode'),
//             );
            
//             $array = array('status' => 'fail', 'error' => $data);
//             echo json_encode($array);
        
//         } else {

//             $staff_record = $this->staff_model->get($this->customlib->getStaffID());

//             $collected_by = " Collected By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";
            
//             $student_fees_discount_id = $this->input->post('student_fees_discount_id');
//             $accepted = 0;
            
//             if('Cheque' == $this->input->post('payment_mode')){
                
//                 $accepted=1;
//             }
//             // ✅ Safe date handling (fix for 01/01/1970 issue)
//         $input_date = $this->input->post('date');
//         $timestamp = $this->customlib->datetostrtotime($input_date);
//         if (!$timestamp) {
//             $timestamp = time(); // fallback to current date
//         }


//             $json_array = array(
//                 'date'            => date('Y-m-d', $timestamp),
//                 'amount'          => $this->input->post('amount'),
//                 'amount_discount' => $this->input->post('amount_discount'),
//                 'amount_fine'     => $this->input->post('amount_fine'),
//                 'description'     => $this->input->post('description'),
//                 'collected_by'    => $this->input->post('collected_by'),
//                 'payment_mode'    => $this->input->post('payment_mode'),
//                 'accepted'        => $accepted,
//                 'received_by'     => $staff_record['id'],
//             );

//             $data = array(
//                 'student_fees_master_id' => $this->input->post('student_fees_master_id'),
//                 'fee_groups_feetype_id'  => $this->input->post('fee_groups_feetype_id'),
//                 'amount_detail'          => $json_array,
//             );

//             $action             = $this->input->post('action');
//             $send_to            = $this->input->post('guardian_phone');
//             $email              = $this->input->post('guardian_email');
//             $parent_app_key     = $this->input->post('parent_app_key');
//             $student_session_id = $this->input->post('student_session_id');
            
//             $inserted_id        = $this->studentfeemaster_model->fee_deposit($data, $send_to, $student_fees_discount_id);
//             $mailsms_array      = $this->feegrouptype_model->getFeeGroupByID($this->input->post('fee_groups_feetype_id'));
//             $print_record       = array();
            
//             if ($action == "print") {
                
//                 $receipt_data = json_decode($inserted_id);
//                 $data['sch_setting']    = $this->sch_setting_detail;
//                 $fee_record             = $this->studentfeemaster_model->getFeeByInvoice($receipt_data->invoice_id, $receipt_data->sub_invoice_id);
//                 $student                = $this->studentsession_model->searchStudentsBySession($student_session_id);
//                 $data['student']        = $student;
//                 $data['sub_invoice_id'] = $receipt_data->sub_invoice_id;
//                 $data['feeList']        = $fee_record;
//                 $print_record           = $this->load->view('print/printFeesByName', $data, true);
//             }

//             $mailsms_array->invoice        = $inserted_id;
//             $mailsms_array->contact_no     = $send_to;
//             $mailsms_array->email          = $email;
//             $mailsms_array->parent_app_key = $parent_app_key;

//             // send push notification

//             $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');

//             $feeSubmissionTemplate = $this->notification_model->getTemplateMessageById(3);

//             $student_session = $this->studentsession_model->searchStudentsBySession( $this->input->post('student_session_id') );

//             $student_detail = $this->stuattendence_model->getStudentDetailIdBy($student_session['student_id']);

//             // $studentData = array(
//             //                         "firstname" => $student_detail->firstname,
//             //                         "amount" => $this->input->post('amount'),
//             //                     );

//             //Adding data 08/10/25

//             $studentData = array(
//     "firstname"       => $student_detail->firstname,
//     "amount"          => $this->input->post('amount'),
//     "discount"        => $discount,
//     "total_amount"    => $total_amount,
//     "paid_amount"     => $paid_amount,
//     "due_amount"      => $remaining,
//     "date"            => date('m-d-Y', strtotime($this->input->post('date')))
// );
// //end
//             $messageBody = $this->notification_model->generateTemplateMessage($studentData,$feeSubmissionTemplate);

//             $msg = ['title' => 'Fee submission','body'  => $messageBody];

//             if (checkNotificationStatus('fee_submission','is_notification') == 1) {

//                 $this->pushnotification->sendPushNotification($student_detail->app_key, $msg, 'fee submission', $API_ACCESS_KEY);

//             }

//             // send push notification

//             if (checkNotificationStatus('fee_submission','is_whatsapp') == 1) {

//                 if (!empty($student_detail->mobileno)) {

//                     $post_data = array(
//                         "number"       => "91".$student_detail->mobileno,
//                         "type"         => "text",
//                         "message"      => $messageBody,
//                         "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
//                         "access_token" => $this->smsconfig_detail[0]->wa_access_token
//                     );

//                     $this->pushnotification->sendWhatsappMessage($post_data);
//                     //send whatsapp message
//                 }

//             }

//             if (checkNotificationStatus('fee_submission','is_mail') == 1) {

//                 $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);
//             }

//             $array = array('status' => 'success', 'error' => '', 'print' => $print_record);
//             echo json_encode($array);
//         }
//     }

//added on 25/10/25

public function addstudentfee()
{
    $this->form_validation->set_rules('student_fees_master_id', $this->lang->line('fee_master'), 'required|trim|xss_clean');
    $this->form_validation->set_rules('fee_groups_feetype_id', $this->lang->line('student'), 'required|trim|xss_clean');
    $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|trim|xss_clean|numeric|callback_check_deposit');
    $this->form_validation->set_rules('amount_discount', $this->lang->line('discount'), 'required|numeric|trim|xss_clean');
    $this->form_validation->set_rules('amount_fine', $this->lang->line('fine'), 'required|trim|numeric|xss_clean');
    $this->form_validation->set_rules('payment_mode', $this->lang->line('payment_mode'), 'required|trim|xss_clean');

    if ($this->form_validation->run() == false) {

        $data = array(
            'amount'                 => form_error('amount'),
            'student_fees_master_id' => form_error('student_fees_master_id'),
            'fee_groups_feetype_id'  => form_error('fee_groups_feetype_id'),
            'amount_discount'        => form_error('amount_discount'),
            'amount_fine'            => form_error('amount_fine'),
            'payment_mode'           => form_error('payment_mode'),
        );

        $array = array('status' => 'fail', 'error' => $data);
        echo json_encode($array);

    } else {

        $staff_record = $this->staff_model->get($this->customlib->getStaffID());
        $collected_by = "Collected By: " . $this->customlib->getAdminSessionUserName() . "(" . $staff_record['employee_id'] . ")";

        $payment_mode = $this->input->post('payment_mode');
        $upi_app = $this->input->post('upi_app');

        if ($payment_mode == 'upi' && !empty($upi_app)) {
            $payment_mode = "UPI - " . $upi_app;
        }

        $student_fees_discount_id = $this->input->post('student_fees_discount_id');
        $accepted = 0;
        if ('Cheque' == $this->input->post('payment_mode')) {
            $accepted = 1;
        }

        // ✅ Safe date handling (fix for 01/01/1970 issue)
        $input_date = $this->input->post('date');
        $timestamp = $this->customlib->datetostrtotime($input_date);
        if (!$timestamp) {
            $timestamp = time(); // fallback to current date
        }

        $json_array = array(
            'date'            => date('Y-m-d', $timestamp),
            'amount'          => $this->input->post('amount'),
            'amount_discount' => $this->input->post('amount_discount'),
            'amount_fine'     => $this->input->post('amount_fine'),
            'description'     => $this->input->post('description'),
            'collected_by'    => $collected_by,
            'payment_mode'    => $payment_mode,
            'accepted'        => $accepted,
            'received_by'     => $staff_record['id'],
        );

        $data = array(
            'student_fees_master_id' => $this->input->post('student_fees_master_id'),
            'fee_groups_feetype_id'  => $this->input->post('fee_groups_feetype_id'),
            'amount_detail'          => $json_array,
        );

        $action             = $this->input->post('action');
        $send_to            = $this->input->post('guardian_phone');
        $email              = $this->input->post('guardian_email');
        $parent_app_key     = $this->input->post('parent_app_key');
        $student_session_id = $this->input->post('student_session_id');

        // ✅ Get GRAND TOTAL due balance across ALL fee groups BEFORE payment
        $grand_total_before = $this->getGrandTotalDueBalance($student_session_id);
        
        $paid_amount = $this->input->post('amount');
        $discount_amount = $this->input->post('amount_discount');
        $fine_amount = $this->input->post('amount_fine');
        
        // ✅ Calculate GRAND TOTAL due balance AFTER this payment
        $grand_due_after = $grand_total_before - ($paid_amount + $discount_amount);
        
        // Ensure due amount doesn't go negative
        if ($grand_due_after < 0) {
            $grand_due_after = 0;
        }

        $inserted_id        = $this->studentfeemaster_model->fee_deposit($data, $send_to, $student_fees_discount_id);
        $mailsms_array      = $this->feegrouptype_model->getFeeGroupByID($this->input->post('fee_groups_feetype_id'));
        $print_record       = array();

        if ($action == "print") {
            $receipt_data = json_decode($inserted_id);
            $data['sch_setting']    = $this->sch_setting_detail;
            $fee_record             = $this->studentfeemaster_model->getFeeByInvoice($receipt_data->invoice_id, $receipt_data->sub_invoice_id);
            $student                = $this->studentsession_model->searchStudentsBySession($student_session_id);
            $data['student']        = $student;
            $data['sub_invoice_id'] = $receipt_data->sub_invoice_id;
            $data['feeList']        = $fee_record;
            $print_record           = $this->load->view('print/printFeesByName', $data, true);
        }

        $mailsms_array->invoice        = $inserted_id;
        $mailsms_array->contact_no     = $send_to;
        $mailsms_array->email          = $email;
        $mailsms_array->parent_app_key = $parent_app_key;

        // ✅ Notifications
        $API_ACCESS_KEY        = $this->notification_model->get_sch_settings('fcm_api_access_key');
        $feeSubmissionTemplate = $this->notification_model->getTemplateMessageById(3);
        $student_session       = $this->studentsession_model->searchStudentsBySession($student_session_id);
        $student_detail        = $this->stuattendence_model->getStudentDetailIdBy($student_session['student_id']);

        // ✅ Student data for message templates - using GRAND TOTALS
        $studentData = array(
            "firstname"    => $student_detail->firstname,
            "amount"       => $paid_amount,
            "discount"     => $discount_amount,
            "fine"         => $fine_amount,
            "total_amount" => $grand_total_before, // Grand total of all fees
            "paid_amount"  => $paid_amount + $discount_amount, // Current payment + discount
            "due_amount"   => $grand_due_after, // Grand due balance after this payment
            "date"         => date('d-m-Y', $timestamp)
        );

        $messageBody = $this->notification_model->generateTemplateMessage($studentData, $feeSubmissionTemplate);
        $msg = ['title' => 'Fee submission', 'body' => $messageBody];

        // ✅ Push Notification
        if (checkNotificationStatus('fee_submission', 'is_notification') == 1) {
            $this->pushnotification->sendPushNotification($student_detail->app_key, $msg, 'fee submission', $API_ACCESS_KEY);
        }

        // ✅ WhatsApp Notification
        if (checkNotificationStatus('fee_submission', 'is_whatsapp') == 1) {
            if (!empty($student_detail->mobileno)) {
                $post_data = array(
                    "number"       => "91" . $student_detail->mobileno,
                    "type"         => "text",
                    "message"      => $messageBody,
                    "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                    "access_token" => $this->smsconfig_detail[0]->wa_access_token
                );
                $this->pushnotification->sendWhatsappMessage($post_data);
            }
        }
//added on 10/01/26
         $firstname = $student_detail->firstname;
        //  print_r($firstname);exit;
         $message_paid_amount = $paid_amount + $discount_amount;
         $date = date('d-m-Y', $timestamp);
            $variable_array = ['{{firstname}}' => $firstname, '{{amount}}' => $paid_amount, '{{discount}}' => $discount, '{{fine}}' => $fine, '{{total_amount}}' => $grand_total_before, '{{paid_amount}}' => $message_paid_amount, '{{due_amount}}' => $grand_due_after, '{{date}}' => $date, ];

            

             if (checkNotificationStatus('fee_submission','is_meta') == 1) {

                        $tempMetaData = $this->notification_model->getTemplateMetaDataById(3);
                                
                        if (!empty($student_detail->mobileno)) {
                                         $metaData = array(
                        "mobileno"          => "91".$student_detail->mobileno,
                        "url"  => $this->smsconfig_detail[0]->meta_api_url,
                        'temp_header'  => $tempMetaData->temp_header,
                        'variable_1' => resolveVariable($tempMetaData->variable_1, $variable_array),
                        'variable_2' => resolveVariable($tempMetaData->variable_2, $variable_array),
                        'variable_3' => resolveVariable($tempMetaData->variable_3, $variable_array),
                        'variable_4' => resolveVariable($tempMetaData->variable_4, $variable_array),
                        'variable_5' => resolveVariable($tempMetaData->variable_5, $variable_array),
                        'variable_6' => resolveVariable($tempMetaData->variable_6, $variable_array),
                    );
                        
                        $this->pushnotification->sendMetaMessage($metaData);
                            }
                }
                //end

        // ✅ Email Notification
        if (checkNotificationStatus('fee_submission', 'is_mail') == 1) {
            $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);
        }

        $array = array('status' => 'success', 'error' => '', 'print' => $print_record);
        echo json_encode($array);
    }
}

/**
 * Get GRAND TOTAL due balance across ALL fee groups for a student
 */
private function getGrandTotalDueBalance($student_session_id)
{
    $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id);
    
    $total_balance_amount = 0;

    foreach ($student_due_fee as $key => $fee) {
        foreach ($fee->fees as $fee_key => $fee_value) {
            $fee_paid = 0;
            $fee_discount = 0;
            
            if (!empty($fee_value->amount_detail)) {
                $fee_deposits = json_decode(($fee_value->amount_detail));
                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                    if(!$fee_deposits_value->accepted){
                        $fee_paid = $fee_paid + $fee_deposits_value->amount;
                        $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                    }
                }
            }
            
            $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount);
            $total_balance_amount = $total_balance_amount + $feetype_balance;
        }
    }
    
    return $total_balance_amount;
}

//end 


    public function addfeegrp(){

        $staff_record = $this->session->userdata('admin');

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('row_counter[]', $this->lang->line('fees_list'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('collected_date', $this->lang->line('date'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            
            $data = array(
                'row_counter'    => form_error('row_counter'),
                'collected_date' => form_error('collected_date'),
            );
            
            $array = array('status' => 0, 'error' => $data);
            
            echo json_encode($array);

        } else {


            $collected_array = array();
            $collected_by    = " Collected By: " . $this->customlib->getAdminSessionUserName();

            $send_to              = $this->input->post('guardian_phone');
            $email                = $this->input->post('guardian_email');
            $parent_app_key       = $this->input->post('parent_app_key');
            $student_session_id   = $this->input->post('student_session_id');
            $total_amount         = $this->input->post('total_amount');
            $total_deposit_amount = $this->input->post('total_deposit_amount');
            $discount_amount      = $this->input->post('discount_amount');
            $amount_fine          = $this->input->post('amount_fine');

            $total_row = $this->input->post('row_counter');
            $c = count($total_row);
            
            if($total_amount > $total_deposit_amount ){
                
                $due_amt = ($total_amount - $discount_amount + $amount_fine)  - $total_deposit_amount;
            }

            $fine_amt = 0; $flag = 0;

            $total_paid_amount = 0;
            
            foreach ($total_row as $total_row_key => $total_row_value) {

                $this->input->post('student_fees_master_id_' . $total_row_value);
                $this->input->post('fee_groups_feetype_id_' . $total_row_value);
                
                $amt_gona_paid  = $this->input->post('fee_amount_' . $total_row_value);
                
                $dd  = $this->input->post($total_row_value.'_discount_amount');
                
                //$amt_gona_paid  = $this->input->post($total_row_value.'_am_goona_pay');

                if($total_row_value == 1 && $amount_fine != ''){
                    
                    $amt_gona_paid = $amt_gona_paid + $amount_fine;
                    $fine_amt = $amount_fine;
                }

                $total_paid_amount = $amt_gona_paid;

                //if($amt_gona_paid > 0){

                    //$this->input->post('collected_date');

                    $collected_date = $this->input->post('collected_date');
                    
                    $json_array = array(
                            
                        'date'            => $collected_date,
                        'amount'          => $amt_gona_paid,
                        'amount_discount' => $dd,
                        'amount_fine'     => $fine_amt,
                        'description'     => $this->input->post('fee_gupcollected_note'),
                        'collected_by'    => $collected_by,
                        'payment_mode'    => $this->input->post('payment_mode_fee'),
                        'received_by'     => $staff_record['id'],
                    );

                    $collected_array[] = array(
                        'student_fees_master_id' => $this->input->post('student_fees_master_id_' . $total_row_value),
                        'fee_groups_feetype_id'  => $this->input->post('fee_groups_feetype_id_' . $total_row_value),
                        'amount_detail'          => $json_array,
                    );
                //}
            }

            //echo "<pre>";print_r($collected_array);exit;

            $deposited_fees = $this->studentfeemaster_model->fee_deposit_collections($collected_array);
            $fees_record    = json_decode($deposited_fees);

            foreach ($total_row as $total_row_key => $total_row_value) {

                $mailsms_array                 = $this->feegrouptype_model->getFeeGroupByID($this->input->post('fee_groups_feetype_id_' . $total_row_value));
                $mailsms_array->invoice        = json_encode($fees_record[$total_row_key]);
                $mailsms_array->contact_no     = $send_to;
                $mailsms_array->email          = $email;
                $mailsms_array->parent_app_key = $parent_app_key;

                // send push notification

                $API_ACCESS_KEY = $this->notification_model->get_sch_settings('fcm_api_access_key');

                $feeSubmissionTemplate = $this->notification_model->getTemplateMessageById(3);

                $student_session = $this->studentsession_model->searchStudentsBySession( $student_session_id );

                $student_detail = $this->stuattendence_model->getStudentDetailIdBy($student_session['student_id']);

                $studentData = array("firstname" => $student_detail->firstname,"amount" => $total_paid_amount);

                $messageBody = $this->notification_model->generateTemplateMessage($studentData,$feeSubmissionTemplate);

                $message = ['title' => 'Fee submission','body' => $messageBody];

                if (checkNotificationStatus('fee_submission','is_notification') == 1) {

                    $res = $this->pushnotification->sendPushNotification($parent_app_key, $message, 'Fee submission', $API_ACCESS_KEY);
                }

                // send whatsapp

                if (checkNotificationStatus('fee_submission','is_whatsapp') == 1) {

                    if (!empty($student_detail->mobileno)) {

                        $post_data = array(
                                        "number"       => "91".$student_detail->mobileno,
                                        "type"         => "text",
                                        "message"      => $messageBody,
                                        "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                                        "access_token" => $this->smsconfig_detail[0]->wa_access_token
                                    );

                        $this->pushnotification->sendWhatsappMessage($post_data);

                        //send to super admin
                        
                        $msg_data = array(
                                        "number"       => "91".$this->sch_setting_detail->phone,
                                        "type"         => "text",
                                        "message"      => $messageBody,
                                        "instance_id"  => $this->smsconfig_detail[0]->wa_instance_id,
                                        "access_token" => $this->smsconfig_detail[0]->wa_access_token
                                    );

                        $this->pushnotification->sendWhatsappMessage($msg_data);

                    }
                
                }

                //added on 19/05/26
         $firstname = $student_detail->firstname;
         
         $message_paid_amount = $total_paid_amount;
         $date = date('d-m-Y', $timestamp);
            $variable_array = ['{{firstname}}' => $firstname, '{{amount}}' => $total_paid_amount, '{{discount}}' => $discount, '{{fine}}' => $fine, '{{total_amount}}' => $grand_total_before, '{{paid_amount}}' => $message_paid_amount, '{{due_amount}}' => $due_amt, '{{date}}' => $date, ];

            

             if (checkNotificationStatus('fee_submission','is_meta') == 1) {

                        $tempMetaData = $this->notification_model->getTemplateMetaDataById(3);
                                
                        if (!empty($student_detail->mobileno)) {
                                         $metaData = array(
                        "mobileno"          => "91".$student_detail->mobileno,
                        "url"  => $this->smsconfig_detail[0]->meta_api_url,
                        'temp_header'  => $tempMetaData->temp_header,
                        'variable_1' => resolveVariable($tempMetaData->variable_1, $variable_array),
                        'variable_2' => resolveVariable($tempMetaData->variable_2, $variable_array),
                        'variable_3' => resolveVariable($tempMetaData->variable_3, $variable_array),
                        'variable_4' => resolveVariable($tempMetaData->variable_4, $variable_array),
                        'variable_5' => resolveVariable($tempMetaData->variable_5, $variable_array),
                        'variable_6' => resolveVariable($tempMetaData->variable_6, $variable_array),
                    );
                        
                        $this->pushnotification->sendMetaMessage($metaData);
                            }
                }
                //end

                // send push notification

                if (checkNotificationStatus('fee_submission','is_mail') == 1) {
                
                    $this->mailsmsconf->mailsms('fee_submission', $mailsms_array);

                }
            }
            
            $array = array('status' => 1, 'error' => '0', 'data' => $fees_record);
           
            echo json_encode($array);exit();
        }
    }


    public function edit_transcation(){
        
        $student_fees_master_id = $this->input->post('student_fees_master_id_edit');
        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id_edit');

        $array  = array(
            'student_fees_master_id' =>  $student_fees_master_id , 
            'fee_groups_feetype_id' =>  $fee_groups_feetype_id , 
        );

        $this->db->where($array);
        $get = $this->db->get('student_fees_deposite');
        $d = $get->row_array();

        $dt = json_decode($d['amount_detail']);

           $d = 0;
            $f= 0;
          if($this->input->post('amount_discount_edit') != ""){
            $d = $this->input->post('amount_discount_edit');
          }
          if($this->input->post('amount_fine_edit') != ""){
            $f = $this->input->post('amount_fine_edit') ;
          }
      
       
        $k = array();
        

        foreach ($dt as $value) {

            if($value->inv_no == $this->input->post('inv_no')){
                
                $json_array = array(
                    'amount'          => $this->input->post('amount_edit'),
                    'date'            => date('Y-m-d', strtotime($this->input->post('date_edit'))),
                    'description'     => $this->input->post('description_edit'),
                    'amount_discount' => $d,
                    'amount_fine'     => $f,
                    'payment_mode'    => $this->input->post('payment_mode_fee'),
                    'received_by'     => $value->received_by,
                    'accepted'     => $value->accepted,
                    'inv_no'     => $value->inv_no,
                );

            }else{
                
                $json_array = array(
                    'amount'          =>  $value->amount,
                    'date'            =>  $value->date,
                    'description'     => $value->description,
                    'amount_discount' =>  $value->amount_discount,
                    'amount_fine'     =>  $value->amount_fine,
                    'payment_mode'    => $value->payment_mode,
                    'received_by'     => $value->received_by,
                    'accepted'        => $value->accepted,
                    'inv_no'          => $value->inv_no,
                );

            }

            array_push($k,$json_array);

        }
      

        $edit = json_encode($k);
        $update  = array('amount_detail' => $edit );
        $this->db->where($array);
        $this->db->update('student_fees_deposite',$update);
        //echo $this->db->last_query();

    }

}

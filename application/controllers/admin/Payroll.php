<?php

class Payroll extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('file');
        $this->config->load("mailsms");
        $this->config->load("payroll");
        $this->load->library('mailsmsconf');
        $this->config_attendance = $this->config->item('attendence');
        $this->staff_attendance  = $this->config->item('staffattendance');
        $this->payment_mode      = $this->config->item('payment_mode');
        $this->load->model("payroll_model");
        $this->load->model("staff_model");
        $this->load->model('staffattendancemodel');
        $this->payroll_status     = $this->config->item('payroll_status');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $banklll=array('','bankname a','bankname b');
        unset($banklll[0]);
        $this->session->set_userdata('bank',$banklll);
    }

     public function index(){

        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/payroll');
        $data["staff_id"]            = "";
        $data["name"]                = "";
        $data["month"]               = date("F", strtotime("-1 month"));
        $data["year"]                = date("Y");
        $data["present"]             = 0;
        $data["absent"]              = 0;
        $data["late"]                = 0;
        $data["half_day"]            = 0;
        $data["holiday"]             = 0;
        $data["leave_count"]         = 0;
        $data["alloted_leave"]       = 0;
        $data["basic"]               = 0;
        $data["payment_mode"]        = $this->payment_mode;
        $user_type                   = $this->staff_model->getStaffRole();
        $data['classlist']           = $user_type;
        $data['monthlist']           = $this->customlib->getMonthDropdown();
        $data['sch_setting']         = $this->sch_setting_detail;
        $data['staffid_auto_insert'] = $this->sch_setting_detail->staffid_auto_insert;
        $submit                      = $this->input->post("search");
        
        if (isset($submit) && $submit == "search") {

           $start = $this->input->post("start_date");
$end   = $this->input->post("end_date");
$emp_name = $this->input->post("name");
$role     = $this->input->post("role");

$total_days = (strtotime($end) - strtotime($start)) / 86400 + 1;

$searchEmployee = $this->payroll_model
    ->searchEmployeeByDate($start, $emp_name, $role);

$data["resultlist"] = $searchEmployee;
$data["start"] = $start;
$data["end"]   = $end;
$data["days"]  = $total_days;
        }

        $data["payroll_status"] = $this->payroll_status;

        $this->load->view("layout/header", $data);
        $this->load->view("admin/payroll/stafflist", $data);
        $this->load->view("layout/footer", $data);
    }

    public function create($month, $year, $id)
    {

        $data["staff_id"]            = "";
        $data["basic"]               = "";
        $data["name"]                = "";
        $data["month"]               = "";
        $data["year"]                = "";
        $data["present"]             = 0;
        $data["absent"]              = 0;
        $data["late"]                = 0;
        $data["half_day"]            = 0;
        $data["holiday"]             = 0;
        $data["leave_count"]         = 0;
        $data["alloted_leave"]       = 0;
        $data['sch_setting']         = $this->sch_setting_detail;
        $data['staffid_auto_insert'] = $this->sch_setting_detail->staffid_auto_insert;
        $user_type                   = $this->staff_model->getStaffRole();
        $data['classlist']           = $user_type;

        $date = $year . "-" . $month;

        $searchEmployee = $this->payroll_model->searchEmployeeById($id);

        $data['result'] = $searchEmployee;
        $data["staff_id"] = $id;
        $data["month"]  = $month;
        $data["year"]   = $year;

        $alloted_leave = $this->staff_model->alloted_leave($id);

        $newdate = date('Y-m-d', strtotime($date . " +1 month"));

        $data['monthAttendance'] = $this->monthAttendance($newdate, 3, $id);
        $data['monthLeaves']     = $this->monthLeaves($newdate, 3, $id);

        $data["attendanceType"] = $this->staffattendancemodel->getStaffAttendanceType();

        $data["alloted_leave"] = $alloted_leave[0]["alloted_leave"];

        $this->load->view("layout/header", $data);
        $this->load->view("admin/payroll/create", $data);
        $this->load->view("layout/footer", $data);
    }

    public function create_date($id, $start, $end, $days)
{
    $data["staff_id"]      = $id;
    $data["start"]        = $start;
    $data["end"]          = $end;
    $data["days"]         = $days;
    $data['sch_setting']  = $this->sch_setting_detail;
    $data['staffid_auto_insert'] = $this->sch_setting_detail->staffid_auto_insert;

    
    $data["attendanceType"] = $this->staffattendancemodel->getStaffAttendanceType();
    
    
    // Staff basic info
    $staff = $this->payroll_model->searchEmployeeById($id);
    $data['result'] = $staff;
    
    // Attendance between dates
    $rows = $this->staffattendancemodel
    ->getAttendanceBetween($id, $start, $end);
    // print_r($data['attendance']);
    $attendance = [
    'Present'  => 0,
    'Late'     => 0,
    'Absent'   => 0,
    'Half Day' => 0,
    'Holiday'  => 0
];

foreach ($rows as $row) {
    $attendance[$row['type']] = (int)$row['total'];
}

    // Leave between dates
   $alloted_leave = $this->staff_model->alloted_leave($id);
   $data["alloted_leave"] = $alloted_leave[0]["alloted_leave"];

    // Salary calculation
    $monthly = $staff['basic_salary'];
    $daily   = $monthly / $days;
    $payable = round($daily * $days, 2);

    $data['attendance'] = $attendance;
    $data['monthly_salary'] = $monthly;
    $data['daily_salary']   = $daily;
    $data['payable_salary'] = $payable;

    $this->load->view("layout/header", $data);
    $this->load->view("admin/payroll/create", $data);
    $this->load->view("layout/footer", $data);
}

    public function deductions($start, $end, $days, $id) {

        $data["staff_id"] = "";
         $data["start"]        = $start;
    $data["end"]          = $end;
    $data["days"]         = $days;

        $data["basic"] = "";

        $data["name"] = "";

        $data["month"] = "";

        $data["year"] = "";

        $data["present"] = 0;

        $data["absent"] = 0;

        $data["late"] = 0;

        $data["half_day"] = 0;

        $data["holiday"] = 0;

        $data["leave_count"] = 0;

        $data["alloted_leave"] = 0;

        $data['sch_setting']        = $this->sch_setting_detail;

        $data['staffid_auto_insert'] = $this->sch_setting_detail->staffid_auto_insert;

        $user_type = $this->staff_model->getStaffRole();

        $data['classlist'] = $user_type;


 $data["attendanceType"] = $this->staffattendancemodel->getStaffAttendanceType();
    
    
    // Staff basic info
    $staff = $this->payroll_model->searchEmployeeById($id);
    $data['result'] = $staff;
    
    // Attendance between dates
    $rows = $this->staffattendancemodel
    ->getAttendanceBetween($id, $start, $end);
    // print_r($data['attendance']);
    $attendance = [
    'Present'  => 0,
    'Late'     => 0,
    'Absent'   => 0,
    'Half Day' => 0,
    'Holiday'  => 0
];

foreach ($rows as $row) {
    $attendance[$row['type']] = (int)$row['total'];
}

    // Leave between dates
   $alloted_leave = $this->staff_model->alloted_leave($id);
   $data["alloted_leave"] = $alloted_leave[0]["alloted_leave"];

    // Salary calculation
    $monthly = $staff['basic_salary'];
    $daily   = $monthly / $days;
    $payable = round($daily * $days, 2);

    $data['attendance'] = $attendance;
    $data['monthly_salary'] = $monthly;
    $data['daily_salary']   = $daily;
    $data['payable_salary'] = $payable;



        $this->load->view("layout/header", $data);

        $this->load->view("admin/payroll/deductions", $data);

        $this->load->view("layout/footer", $data);

    }

    public function monthAttendance($st_month, $no_of_months, $emp)
    {
        $record = array();
        for ($i = 1; $i <= $no_of_months; $i++) {

            $r     = array();
            $month = date('m', strtotime($st_month . " -$i month"));
            $year  = date('Y', strtotime($st_month . " -$i month"));

            foreach ($this->staff_attendance as $att_key => $att_value) {

                $s = $this->payroll_model->count_attendance_obj($month, $year, $emp, $att_value);

                $r[$att_key] = $s;
            }

            $record['01-' . $month . '-' . $year] = $r;
        }
        return $record;
    }

    public function monthLeaves($st_month, $no_of_months, $emp)
    {
        $record = array();
        for ($i = 1; $i <= $no_of_months; $i++) {

            $r           = array();
            $month       = date('m', strtotime($st_month . " -$i month"));
            $year        = date('Y', strtotime($st_month . " -$i month"));
            $leave_count = $this->staff_model->count_leave($month, $year, $emp);
            if (!empty($leave_count["tl"])) {
                $l = $leave_count["tl"];
            } else {
                $l = "0";
            }

            $record[$month] = $l;
        }

        return $record;
    }

    public function payslip(){

        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_add')) {
            access_denied();
        }

        $basic           = $this->input->post("basic");
        $total_allowance = $this->input->post("total_allowance");
        $total_deduction = $this->input->post("total_deduction");
        $total_advance   = $this->input->post("total_advance");
        $total_payable   = $this->input->post("total_payable");
        $net_salary      = $this->input->post("net_salary");
        $status          = $this->input->post("status");
        $staff_id        = $this->input->post("staff_id");
        $name            = $this->input->post("name");
        $month           = $this->input->post("month");
        $year            = $this->input->post("year");
        $start           = $this->input->post("start");
        $end            = $this->input->post("end");
        $days            = $this->input->post("days");
        $tax             = $this->input->post("tax");
        $leave_deduction = $this->input->post("leave_deduction");
        $this->form_validation->set_rules('net_salary', 'Net Salary', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

            $this->create_date($start, $end, $staff_id, $days);
        } else {

            $data = array('staff_id' => $staff_id,
                'basic'                  => $basic,
                'total_allowance'        => $total_allowance,
                'total_deduction'        => $total_deduction,
                'net_salary'             => $net_salary,
                'payment_date'           => date("Y-m-d"),
                'status'                 => $status,
                'month'                  => $month,
                'tax'                    => $tax,
                'leave_deduction'        => '0',
                'start_date'        => $start,
                'end_date'        => $end,
            );

            $checkForUpdate = $this->payroll_model->checkPayslip($start, $staff_id);

            if ($checkForUpdate == true) {

                $insert_id        = $this->payroll_model->createPayslip($data);
                $payslipid        = $insert_id;
                $allowance_type   = $this->input->post("allowance_type");
                $deduction_type   = $this->input->post("deduction_type");
                $advance_type     = $this->input->post("advance_type");
                $allowance_amount = $this->input->post("allowance_amount");
                $deduction_amount = $this->input->post("deduction_amount");
                $advance_amount   = $this->input->post("advance_amount");

                if (!empty($allowance_type)) {

                    $i = 0;
                    foreach ($allowance_type as $key => $all) {

                        $all_data = array(
                            'payslip_id'     => $payslipid,
                            'allowance_type' => $allowance_type[$i],
                            'amount'         => $allowance_amount[$i],
                            'staff_id'       => $staff_id,
                            'cal_type'       => "positive",
                        );

                        $insert_payslip_allowance = $this->payroll_model->add_allowance($all_data);

                        $i++;
                    }
                }

                if (!empty($deduction_type)) {
                    $j = 0;
                    foreach ($deduction_type as $key => $type) {

                        $type_data = array('payslip_id' => $payslipid,
                            'allowance_type'                => $deduction_type[$j],
                            'amount'                        => $deduction_amount[$j],
                            'staff_id'                      => $staff_id,
                            'cal_type'                      => "negative",
                        );

                        $insert_payslip_allowance = $this->payroll_model->add_allowance($type_data);

                        $j++;
                    }
                }

                redirect('admin/payroll');
            } else {

                $this->session->set_flashdata("msg", $this->lang->line('payslip_already_generated'));
                redirect('admin/payroll');
            }
        }
    }

    public function deduct() {

        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_add')) {

            access_denied();
        }

        $staff_id = $this->input->post("staff_id");
        $start = $this->input->post("start");
        $end = $this->input->post("end");
                
        $deduction_type = $this->input->post("deduction_type");
        $deduction_method = $this->input->post("deduction_method");
                
        $deduction_amount = $this->input->post("deduction_amount");
                
        $checkForUpdate = $this->payroll_model->delete_deductions($month, $year, $staff_id);
            
        $this->db->where('deduction_key', $start.'@'.$staff_id);
        $this->db->delete('bank_transfer_details');
    
        foreach($deduction_type as $k=> $deduct){
                
            $data = array(
                            'staff_id'  => $staff_id,
                            'detail'    => $deduct,
                            'type'      =>  $deduction_method[$k],
                            'total_deduction' => $deduction_amount[$k],
                            'start_date'     => $start,
                            'end_date'      => $end,
                        );
     

            if($deduction_amount[$k] > 0){
                
                $searchEmployee = $this->payroll_model->searchEmployeeById($staff_id);
                
                if($deduction_method[$k] == 1 || $deduction_method[$k] == 2){
                    
                    $datas['bank'] =  $deduction_method[$k];
                    $datas['type'] = '1';

                }else{               

                    $datas['bank'] = 0; 
                    $datas['type'] = '2';
                }
             
                $datas['amount'] = $deduction_amount[$k];
                $datas['detail'] = 'given to staff id '. $searchEmployee['name'] .'('.$searchEmployee['employee_id'].')'.' for '.$deduct;
                $datas['name'] = 'Salary Advance';
                $datas['date'] = date('Y-m-d');
                $datas['deduction_key'] = $start.'@'.$staff_id;
                       
                $this->db->insert('bank_transfer_details', $datas);

            }
         
            $checkForUpdate = $this->payroll_model->save_deductions($data);
        }
        
        redirect("admin/payroll");
    }

    
    public function search($month, $year, $role = '')
    {

        $user_type         = $this->staff_model->getStaffRole();
        $data['classlist'] = $user_type;
        $data['monthlist'] = $this->customlib->getMonthDropdown();

        $searchEmployee = $this->payroll_model->searchEmployee($month, $year, $emp_name = '', $role);

        $data["resultlist"]     = $searchEmployee;
        $data["name"]           = $emp_name;
        $data["month"]          = $month;
        $data["year"]           = $year;
        $data['sch_setting']    = $this->sch_setting_detail;
        $data["payroll_status"] = $this->payroll_status;
        $data["resultlist"]     = $searchEmployee;
        $data["payment_mode"]   = $this->payment_mode;
        
        $this->load->view("layout/header", $data);
        $this->load->view("admin/payroll/stafflist", $data);
        $this->load->view("layout/footer", $data);
    }

    // public function paymentRecord()
    // {

    //     $start          = $this->input->get_post("start_date");
    //     // $year           = $this->input->get_post("year");
    //     $id             = $this->input->get_post("staffid");
    //     $searchEmployee = $this->payroll_model->searchPayment($id, $start);
    //     $data['result'] = $searchEmployee;
    //     $data["month"]  = $month;
    //     $data["year"]   = $year;
    //     echo json_encode($data);
    // }

    public function paymentRecord()
{
    $staff_id  = $this->input->get_post("staffid");
    $start     = $this->input->get_post("start_date");
    $end       = $this->input->get_post("end_date");

    // Check if payroll already exists for this date range
    $payslip = $this->payroll_model
        ->searchPaymentByDate($staff_id, $start, $end);

    if ($payslip) {
        echo json_encode([
            'status' => 'exists',
            'result' => $payslip
        ]);
        return;
    }
}

    public function paymentStatus($status)
    {

        $id          = $this->input->get('id');
        $updateStaus = $this->payroll_model->updatePaymentStatus($status, $id);
        redirect("admin/payroll");
    }

    public function paymentSuccess(){

        ///$payment_method = $this->input->post("payment_method");
        $payment_mode = $this->input->post("payment_mode");
        $date         = $this->input->post("payment_date");
        $payment_date = date('Y-m-d', strtotime($date));
        $remark       = $this->input->post("remarks");
        $status       = 'paid';
        $payslipid    = $this->input->post("paymentid");
        
        $this->form_validation->set_rules('payment_mode', $this->lang->line('payment') . " " . $this->lang->line('mode'), 'trim|required|xss_clean');

        //$this->form_validation->set_rules('payment_method','Payment Method', 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == false) {

            $msg = array(
                'payment_mode'   => form_error('payment_mode'),
            );
            
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');

        } else {

            $data = array(
                        'payment_mode' => $payment_mode,
                        'payment_date' => $payment_date,
                        'remark'       => $remark,
                        'status' => $status
                    );
            
            $getpayslip = $this->payroll_model->getPayslip($payslipid);
            //   echo '<pre>';print_r($getpayslip);die;
                    
            if($getpayslip['net_salary']>0){
                    
                   
       
        $searchEmployee = $this->payroll_model->searchEmployeeById($getpayslip['staff_id']);
        
          if($payment_mode==1||$payment_mode==2){
        $datas['bank']=  $payment_mode;
        $datas['type']='1';
           $banklists=        $this->session->userdata('bank');  
        $payment_mode_name=$banklists[$payment_mode];
     }else{               $datas['bank']=0; $datas['type']='2';
        $payment_mode_name='Cash';}
    
     
                    $datas['amount']=$getpayslip['net_salary'];
               $datas['detail']='given to staff id '. $getpayslip['name'] .'('.$getpayslip['employee_id'].')'.' for payment of rest of monthly salary by mode of  '.$payment_mode_name.'  Payment remarks: '.$remark;
               $datas['name']='Salary payment';
               $datas['date']=date('Y-m-d');
               $datas['deduction_key']=$getpayslip['start_date'].'@'.$getpayslip['staff_id'];
               

    
     $this->db->insert('bank_transfer_details', $datas);

     }
     
            $this->payroll_model->paymentSuccess($data, $payslipid);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    public function payslipView()
    {
        if (!$this->rbac->hasPrivilege('staff', 'can_view')) {
            access_denied();
        }
        $data["payment_mode"] = $this->payment_mode;
        $this->load->model("setting_model");
        $setting_result      = $this->setting_model->get();
        $data['settinglist'] = $setting_result[0];
        $id                  = $this->input->post("payslipid");
        $result              = $this->payroll_model->getPayslip($id);
        $data['sch_setting'] = $this->sch_setting_detail;

        $data['staffid_auto_insert'] = $this->sch_setting_detail->staffid_auto_insert;
        if (!empty($result)) {
            $allowance                  = $this->payroll_model->getAllowance($result["id"]);
            $data["allowance"]          = $allowance;
            $positive_allowance         = $this->payroll_model->getAllowance($result["id"], "positive");
            $data["positive_allowance"] = $positive_allowance;
            $negative_allowance         = $this->payroll_model->getAllowance($result["id"], "negative");
            $data["negative_allowance"] = $negative_allowance;
            $data["result"]             = $result;
            $this->load->view("admin/payroll/payslipview", $data);
        } else {
            echo "<div class='alert alert-info'>No Record Found.</div>";
        }
    }

    public function payslippdf()
    {

        $this->load->model("setting_model");
        $setting_result             = $this->setting_model->get();
        $data['settinglist']        = $setting_result[0];
        $id                         = 15;
        $result                     = $this->payroll_model->getPayslip($id);
        $allowance                  = $this->payroll_model->getAllowance($result["id"]);
        $data["allowance"]          = $allowance;
        $positive_allowance         = $this->payroll_model->getAllowance($result["id"], "positive");
        $data["positive_allowance"] = $positive_allowance;
        $negative_allowance         = $this->payroll_model->getAllowance($result["id"], "negative");
        $data["negative_allowance"] = $negative_allowance;
        $data["result"]             = $result;
        $this->load->view("admin/payroll/payslippdf", $data);
    }

    public function payrollreport()
    {
        if (!$this->rbac->hasPrivilege('payroll_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/human_resource');
        $this->session->set_userdata('subsub_menu', 'Reports/attendance/attendance_report');
        $start                = $this->input->post("start_date");
        // $year                 = $this->input->post("year");
        $role                 = $this->input->post("role");
        $data["start"]        = $start;
        // $data["year"]         = $year;
        $data["role_select"]  = $role;
        // $data['monthlist']    = $this->customlib->getMonthDropdown();
        // $data['yearlist']     = $this->payroll_model->payrollYearCount();
        $staffRole            = $this->staff_model->getStaffRole();
        $data["role"]         = $staffRole;
        $data["payment_mode"] = $this->payment_mode;

        // $this->form_validation->set_rules('year', $this->lang->line('year'), 'trim|required|xss_clean');
        // 
        // if ($this->form_validation->run() == false) {

        //     $this->load->view("layout/header", $data);
        //     $this->load->view("admin/payroll/payrollreport", $data);
        //     $this->load->view("layout/footer", $data);

        // } else {

            $result         = $this->payroll_model->getpayrollReport($start, $role);
            $data["result"] = $result;

            $this->load->view("layout/header", $data);
            $this->load->view("admin/payroll/payrollreport", $data);
            $this->load->view("layout/footer", $data);
        // }
    }

    public function deletepayroll($payslipid, $start, $end, $role = '')
    {
        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_delete')) {
            access_denied();
        }
        if (!empty($payslipid)) {

            $this->payroll_model->deletePayslip($payslipid);
        }

        redirect('admin/payroll/search/' . $start . "/" . $end . "/" . $role);
    }

    public function revertpayroll($payslipid, $start, $end, $role = '')
    {

        if (!$this->rbac->hasPrivilege('staff_payroll', 'can_delete')) {
            access_denied();
        }
        if (!empty($payslipid)) {

            $this->payroll_model->revertPayslipStatus($payslipid);
        }
        redirect('admin/payroll/search/' . $start . "/" . $end . "/" . $role);

    }

}

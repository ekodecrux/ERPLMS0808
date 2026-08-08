<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Biometric_cron extends CI_Controller {

    public function __construct() {
        
        parent::__construct();
        // Load any required models, libraries, etc.
        $this->load->model('staff_model');
        $this->load->model('iclock_transaction_model');
    }

    public function staff_attendance() {

        error_reporting(E_ALL);

        // Display errors on the browser
        ini_set('display_errors', 1);
    
        $staffs = $this->staff_model->get();

        $current_date = date('Y-m-d');
        $present_data = $absent_data = [];

        foreach ($staffs as $staff) {

            $present_staff = $this->iclock_transaction_model->get_punchout_record($staff['employee_id']);

            echo "<pre>";print_r( $present_staff );exit;

            if ($staff['employee_id'] === $present_staff['emp_code']) {

                $punchout_time = strtotime($present_staff['punch_time']);
                
                $present_data[] = [
                    'date'     => $current_date,
                    'staff_id' => $staff['id'],
                    'staff_attendance_type_id' => '1'
                ];
            
            }
        }

        if (!empty($present_data)) {
            
            $this->iclock_transaction_model->insert_batch($present_data);
        }

        echo "Cron Controller is working!";
    }


    public function your_cron_method() {

        // Example output
        echo "Cron job executed!";
    }
}

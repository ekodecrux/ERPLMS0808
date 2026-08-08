<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Customlib {

    // api ver: 3.0

    public $CI;

    public function __construct() {
        $this->CI = &get_instance();
        $this->CI->load->model('Setting_model');
    }

    public function getMonthList($month = 0) {
        $months = array(
            0 => '',
            1 => 'january',
            2 => 'february',
            3 => 'march',
            4 => 'april',
            5 => 'may',
            6 => 'june',
            7 => 'july',
            8 => 'august',
            9 => 'september',
            10 => 'october',
            11 => 'november',
            12 => 'decmber');

        return $months[$month];
    }

    public function getDaysname() {
        $status = array();
        $status['Monday'] = 'Monday';
        $status['Tuesday'] = 'Tuesday';
        $status['Wednesday'] = 'Wednesday';
        $status['Thursday'] = 'Thursday';
        $status['Friday'] = 'Friday';
        $status['Saturday'] = 'Saturday';
        $status['Sunday'] = 'Sunday';
        return $status;
    }

    public function getSchoolName() {
        $admin = $this->CI->Setting_model->getSetting();
        return $admin->name;
    }

    public function getGender() {
        $gender = array();
        $gender['Male'] = 'male';
        $gender['Female'] = 'female';
        return $gender;
    } 

     public function getFullName($firstname, $middlename, $lastname, $is_middlename,$is_lastname)
    {
        $name="";
        if ($is_middlename) {
            $name= ($middlename == "") ? $firstname : $firstname . " " . $middlename;
        } else {
            $name= $firstname;
        }

       if ($is_lastname) {
            $name= ($lastname == "") ? $name : $name . " " . $lastname;
        } 

        return $name;
    }

     public function getStaffRole($user_id)
    {

        $this->CI->db->select('staff_roles.*,roles.name');
        $this->CI->db->from('staff_roles');
        $this->CI->db->join('roles', 'roles.id=staff_roles.role_id', 'inner');
        $this->CI->db->where('staff_roles.staff_id', $user_id);
        $query = $this->CI->db->get();
        
        $r =  $query->result();
        $roles = array($r[0]->name => $r[0]->role_id);
     
        if ($user_id) {
            $role_key = key($roles);
            return json_encode(array('id' => $roles[$role_key], 'name' => $role_key));
        }
    }

    public function getSchoolDateFormat($date_only = true, $time = false)
    {

        $setting_result     = $this->CI->setting_model->get();
        return $date_format = $setting_result[0]['date_format'];
        // $hi_format = ' h:i A';
        // $Hi_format = ' H:i';

        // $admin = $this->CI->session->userdata('admin');
        // if ($admin) {
        //     if ($date_only && !$time) {

        //         return $admin['date_format'];
        //     } elseif ($time_format == "24-hour") {

        //         return $admin['date_format'] . $Hi_format;
        //     } elseif ($time_format == "12-hour") {

        //         return $admin['date_format'] . $hi_format;
        //     }
        // } else if ($this->CI->session->userdata('student')) {

        //     $student = $this->CI->session->userdata('student');
        //     if ($date_only && !$time) {

        //         return $student['date_format'];
        //     } elseif ($time_format == "24-hour") {

        //         return $student['date_format'] . $Hi_format;
        //     } elseif ($time_format == "12-hour") {

        //         return $student['date_format'] . $hi_format;
        //     }
        // }
    }

    public function dateyyyymmddTodateformat($date)
    {
        if ($date == "" || substr($date, 0, 10) == '0000-00-00') {
            return "";
        }
        $format = $this->getSchoolDateFormat();

        if ($format == 'd-m-Y') {
            list($month, $day, $year) = explode('-', $date);
        }

        if ($format == 'd/m/Y') {
            list($month, $day, $year) = explode('-', $date);
        }

        if ($format == 'd-M-Y') {
            list($month, $day, $year) = explode('-', $date);
        }

        if ($format == 'd.m.Y') {
            list($month, $day, $year) = explode('-', $date);
        }

        if ($format == 'm-d-Y') {
            list($month, $day, $year) = explode('-', $date);
        }

        if ($format == 'm/d/Y') {
            list($month, $day, $year) = explode('-', $date);
        }

        if ($format == 'm.d.Y') {
            list($month, $day, $year) = explode('-', $date);
        }

        if ($format == 'Y/m/d') {
            list($month, $day, $year) = explode('-', $date);
        }

        $date = $year . "-" . $day . "-" . $month;

        return strtotime($date);
    }

}

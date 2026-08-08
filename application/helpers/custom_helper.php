<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

if (!function_exists('is_subAttendence')) {

    function is_subAttendence() {

        $CI = &get_instance();
        $CI->db->select('sch_settings.id,sch_settings.lang_id,sch_settings.attendence_type,sch_settings.is_rtl,sch_settings.timezone,
          sch_settings.name,sch_settings.email,sch_settings.biometric,sch_settings.biometric_device,sch_settings.phone,languages.language,
          sch_settings.address,sch_settings.dise_code,sch_settings.date_format,sch_settings.currency,sch_settings.currency_symbol,sch_settings.start_month,sch_settings.session_id,sch_settings.image,sch_settings.theme,sessions.session'
        );
        $CI->db->from('sch_settings');
        $CI->db->join('sessions', 'sessions.id = sch_settings.session_id');
        $CI->db->join('languages', 'languages.id = sch_settings.lang_id');
        $CI->db->order_by('sch_settings.id');
        $query = $CI->db->get();
        $result = $query->row();

        if ($result->attendence_type) {
            return true;
        }
        return false;
    }

}

if (!function_exists('get_subjects')) {

    function get_subjects($class_batch_id) {
        $CI = &get_instance();
        $CI->db->select('class_batch_subjects.*,subjects.name as `subject_name`');
        $CI->db->from('class_batch_subjects');
        $CI->db->join('subjects', 'subjects.id = class_batch_subjects.subject_id');
        $CI->db->where('class_batch_id', $class_batch_id);
        $CI->db->order_by('class_batch_subjects.id', 'asc');

        $query = $CI->db->get();
        $return_string = '<option value="">--Select--</option>';
        $result = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {
                $return_string .= '<option value="' . $result_value->id . '">' . $result_value->subject_name . '</option>';
            }
        }
        return $return_string;
    }

}

if (!function_exists('readmorelink')) {

    function readmorelink($string, $link = false) {
        $string = strip_tags($string);
        if (strlen($string) > 150) {

            // truncate string
            $stringCut = substr($string, 0, 150);
            $endPoint = strrpos($stringCut, ' ');

            //if the string doesn't contain any space then it will cut without word basis.
            $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
            $string .= ($link) ? "<a href='" . $link . "' target='_blank'>Read more...</a>" : "....";
        }

        return $string;
    }

}

if (!function_exists('readmorelinkUser')) {

    function readmorelinkUser($string, $link = false) {
        $string = strip_tags($string);
        if (strlen($string) > 150) {

            // truncate string
            $stringCut = substr($string, 0, 150);
            $endPoint = strrpos($stringCut, ' ');

            //if the string doesn't contain any space then it will cut without word basis.
            $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);

            $string .= ($link) ? "<a href='#" . $link . "' data-toggle='collapse' aria-expanded='false' aria-controls='" . $link . "' >Read more...</a>" : "....";
        }

        return $string;
    }

}

function expensegraphColors($color = null) {

    $colors = array(
        '1' => "#9966ff",
        '2' => "#36a2eb",
        '3' => "#ff9f40",
        '4' => "#715d20",
        '5' => "#c9cbcf",
        '6' => "#4bc0c0",
        '7' => "#ffcd56",
        '8' => "#66aa18",
    );
    if ($color == null) {
        return $colors;
    } else {
        return $colors[$color];
    }
}

function incomegraphColors($color = null) {

    $colors = array(
        '1' => "#66aa18",
        '2' => "#ffcd56",
        '3' => "#4bc0c0",
        '4' => "#c9cbcf",
        '5' => "#715d20",
        '6' => "#ff9f40",
        '7' => "#36a2eb",
        '8' => "#9966ff",
    );
    if ($color == null) {
        return $colors;
    } else {
        return $colors[$color];
    }
}

function isJSON($string) {
    return is_string($string) && is_array(json_decode($string, true)) && (json_last_error() == JSON_ERROR_NONE) ? true : false;
}

function currentTime() {
    return date("d/m/y : H:i:s", time());
}

function markSheetDigit() {
    $number = 190908100.25;
    $no = floor($number);
    $point = round($number - $no, 2) * 100;
    $hundred = null;
    $digits_1 = strlen($no);
    $i = 0;
    $str = array();
    $words = array('0' => '', '1' => 'one', '2' => 'two',
        '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
        '7' => 'seven', '8' => 'eight', '9' => 'nine',
        '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
        '13' => 'thirteen', '14' => 'fourteen',
        '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
        '18' => 'eighteen', '19' => 'nineteen', '20' => 'twenty',
        '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
        '60' => 'sixty', '70' => 'seventy',
        '80' => 'eighty', '90' => 'ninety');
    $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
    while ($i < $digits_1) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str[] = ($number < 21) ? $words[$number] .
                    " " . $digits[$counter] . $plural . " " . $hundred :
                    $words[floor($number / 10) * 10]
                    . " " . $words[$number % 10] . " "
                    . $digits[$counter] . $plural . " " . $hundred;
        } else {
            $str[] = null;
        }
    }
    $str = array_reverse($str);
    $result = implode('', $str);
    $points = ($point) ?
            "." . $words[$point / 10] . " " .
            $words[$point = $point % 10] : '';
    return $result . $points;
}

function getSecondsFromHMS($time) {
    $timeArr = array_reverse(explode(":", $time));    
    $seconds = 0;
    foreach ($timeArr as $key => $value) {
        if ($key > 2)
            break;
        $seconds += pow(60, $key) * $value;
    }
    return $seconds;
}

function getHMSFromSeconds($seconds) {
  $t = round($seconds);
  return sprintf('%02d:%02d:%02d', ($t/3600),($t/60%60), $t%60);
}


function array_insert(&$array, $position, $insert)
{
    if (is_int($position)) {
        array_splice($array, $position, 0, $insert);
    } else {
        $pos   = array_search($position, array_keys($array));
        $array = array_merge(
            array_slice($array, 0, $pos),
            $insert,
            array_slice($array, $pos)
        );
    }
}

if (!function_exists('checkNotificationStatus')) {
    
    function checkNotificationStatus($type, $column_name) {
        
        // Assuming you have loaded the database library in CodeIgniter
        
        $CI = &get_instance(); // Get CodeIgniter instance
        
        // Retrieve a single record from the 'notification_setting' table
        $CI->db->where('type', $type);
        
        $query = $CI->db->get('notification_setting');
        
        if ($query->num_rows() > 0) {
            
            $row = $query->row(); // Return the single record

            return $row->$column_name;

        } else {
            
            return null; // No matching record found
        }
    }
}


if (!function_exists('get_student_fees')) {

    function get_student_fees( $student_session_id ){


        echo $sql = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        
        $query  = $this->db->query($sql);
        
        $result = $query->result();
        
        if (!empty($result)) {
            
            foreach ($result as $result_key => $result_value) {

                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = getdue_feebyfee_session_group($fee_session_group_id, $student_fees_master_id);

                if ($result_value->is_system != 0) {
                    
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }

        }

        return $result;
    }
}

if (!function_exists('getdue_feebyfee_session_group')) {

    function getdue_feebyfee_session_group($fee_session_groups_id, $student_fees_master_id){

            $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, fee_groups_feetype.transport,fee_groups_feetype.amount as total_amount, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " order by fee_groups_feetype.due_date ASC";

            $query = $this->db->query($sql);
            return $query->result();
    }

}

if (!function_exists('get_month_transport_fee')) {

    function get_month_transport_fee($student_session_id=null,$month=null,$type=null){

        
        $ssql = "SELECT `student_fees_master`.*,fee_groups.name,student_session.student_id, student_session.id as student_session_id FROM `student_fees_master`
                    INNER JOIN fee_session_groups ON student_fees_master.fee_session_group_id = fee_session_groups.id
                    INNER JOIN fee_groups ON fee_groups.id = fee_session_groups.fee_groups_id
                    INNER JOIN `student_session` ON `student_session`.`id` = student_session_id
                    INNER JOIN `students` ON `student_session`.`student_id` = students.id
                    WHERE `students`.`is_active` = 'yes' AND `student_session`.`id`=".$student_session_id;    
                    
        $query        = $this->db->query($ssql);
        $result       = $query->result();
        $return_array = array();

        
        if (!empty($result)) {
            
            foreach ($result as $result_key => $result_value) {

                $student_session_id     = $result_value->student_session_id;
                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = $this->get_DueFee_ByFeeSessionGroup($fee_session_group_id,$student_fees_master_id);

                if ($result_value->is_system != 0) {
                    
                    $result_value->fees[0]->amount = $result_value->amount;
                }
       
                if (!empty($result_value)) {
                    
                    foreach($result_value->fees as $results){
                        
                        if($result_value->student_id){
                            
                            $month = $result_value->student_id;

                            if(empty($return_array[$month])){

                                $studentTransportDueFees = $this->studentfeemaster_model->getStudentFees($result_value->student_session_id);
                                
                                $return_array[$month] = array(
                                                                
                                                            'transport_due_fee' => $studentTransportDueFees,
                                                            'transport'         => 0,
                                                            'hostel'            => 0,
                                                            'fine'              => 0,
                                                            'discount'          => 0,
                                                            'due'               => array('transport' => 0,'hostel' => 0)
                                                        );
                           
                            }

                            if($results->transport==1){

                                $return_array[$month]['due']['transport'] += $results->total_amount;

                                if(isset($results->amount_detail)){
                                    
                                    $amounts=json_decode($results->amount_detail);
                                    
                                    foreach($amounts as $amount){
                                        
                                        $return_array[$month]['transport']+=$amount->amount;
                                        $return_array[$month]['fine']+=$amount->amount_fine;
                                        $return_array[$month]['discount']+=$amount->amount_discount;
                                        $return_array[$month]['due']['transport']-=$amount->amount+$amount->amount_discount;

                                    }
                                }
                                  
                            }elseif($results->transport==2){
                                
                                //hostel fees
                     
                                $return_array[$month]['due']['hostel']+=$results->total_amount;
                               
                             
                                if(isset($results->amount_detail)){
                                    
                                    $amounts=json_decode($results->amount_detail);
                              
                                    foreach($amounts as $amount){
                                    
                                        $return_array[$month]['hostel']+=$amount->amount;
                                        $return_array[$month]['fine']+=$amount->amount_fine;
                                        $return_array[$month]['discount']+=$amount->amount_discount;
                                        $return_array[$month]['due']['hostel']-=$amount->amount+$amount->amount_discount;
                                    }
                                }
                                  
                            }else{
                            
                                $return_array[$month]['due'][$results->type] += $results->amount;
                           
                                $return_array['category'][$results->type] = $results->type;
                                
                                if(isset($results->amount_detail)){
                                    
                                    $amounts = json_decode($results->amount_detail);
                                    
                                    foreach($amounts as $amount){
                                 
                                        $return_array[$month][$results->type] += $amount->amount;
                                        $return_array[$month]['fine']         += $amount->amount_fine;
                                        $return_array[$month]['discount']     += $amount->amount_discount;
                                        $return_array[$month]['due'][$results->type]-=$amount->amount+$amount->amount_discount;
                              
                                    }
                                }
                            }
                        }
                    }               

                }  
        
            }
        }

        if (!empty($return_array)) {
            
            return $return_array;
        
        } else {
            
            return null;
        }
    }
}

function getdue_feeByFee_SessionGroup($fee_session_groups_id, $student_fees_master_id){

    $CI = &get_instance();

    $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, fee_groups_feetype.transport,fee_groups_feetype.amount as total_amount, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE fee_groups_feetype.transport=1 AND student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " order by fee_groups_feetype.due_date ASC";

        $query = $CI->db->query($sql);
        return $query->result();
}


function get_month_wise_due_transport_fee($student_session_id,$month,$type){

    $CI = &get_instance();

    $CI->db->select('student_fees_master.*, fee_groups.name');
    $CI->db->from('student_fees_master');
    $CI->db->join('fee_session_groups', 'student_fees_master.fee_session_group_id = fee_session_groups.id');
    $CI->db->join('fee_groups', 'fee_groups.id = fee_session_groups.fee_groups_id');
    $CI->db->where('student_session_id', $student_session_id);
    $CI->db->order_by('student_fees_master.id');

    $query = $CI->db->get();
    $result = $query->result();

    if (!empty($result)) {
            
        foreach ($result as $result_key => $result_value) {

            $fee_session_group_id   = $result_value->fee_session_group_id;
            $student_fees_master_id = $result_value->id;
            $result_value->fees     = getdue_feeByFee_SessionGroup($fee_session_group_id, $student_fees_master_id);

            if ($result_value->is_system != 0) {
                    
                $result_value->fees[0]->amount = $result_value->amount;
            }
        }

    }


    $transportValues = [];

    foreach ($result as $key => $item) {

        if(isset($item->fees) && !empty($item->fees)){

            foreach ($item->fees as $fee_key => $fee_value) {

                $transportValues[] = $fee_value;
            }
        }
    }

    $total_amount = 0; $total_paid_amount = 0;

    foreach ($transportValues as $t_key => $trans) {

        if (strtoupper($trans->type) == strtoupper($month)) {
            
            $total_amount = $trans->total_amount;
            $amount_detail = json_decode($trans->amount_detail);

            $total_paid = 0;

            foreach ($amount_detail as $item) {

                $total_paid += $item->amount;
            }

            $total_paid_amount = $total_paid;

        }
    }


    if($type=="paid"){

        $return_amount = $total_paid_amount;

    }else{

        $amount = $total_amount-$total_paid_amount;

        $return_amount = $amount;
    }

    return $return_amount;

}

function check_subject_is_availables($student_id, $group_id,$subject_name) {
    
    $CI = &get_instance();

    $subjects_query = $CI->db
        ->distinct()
        ->select('subjects.id as subject_id,subjects.name,exam_group_class_batch_exam_students.id as student_id,exam_group_class_batch_exam_subjects.id as exam_group_class_batch_exam_subject_id,exam_group_exam_results.is_available')
        ->from('subjects')
        ->join('exam_group_class_batch_exam_subjects', 'subjects.id = exam_group_class_batch_exam_subjects.subject_id')
        ->join('exam_group_class_batch_exams', 'exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id')
        
        ->join('exam_group_class_batch_exam_students', 'exam_group_class_batch_exams.id = exam_group_class_batch_exam_students.exam_group_class_batch_exam_id')

        ->join('exam_group_exam_results', 'exam_group_class_batch_exam_subjects.id = exam_group_exam_results.exam_group_class_batch_exam_subject_id')

        ->where('exam_group_class_batch_exams.exam_group_id', $group_id)
        ->where('exam_group_class_batch_exam_students.student_id', $student_id)
        ->group_by('subjects.name')
        ->get();

    $subjectLists = $subjects_query->result_array();

    $is_available = 0;

    foreach ($subjectLists as $element) {
        
        // Replace 'YOUR_CONDITION' with your specific condition
        
        if (strtoupper($element['name']) == strtoupper($subject_name) && $element['is_available'] == 1) {
            // Perform your action when 'name' is 'ENGLISH' and 'is_available' is 1
            // For example:
            $is_available = $element['is_available'];


            return $is_available;
        
        }
    }
                
    return $is_available;
}

function matchByName($subjectArray, $subjectName) {
    
    foreach ($subjectArray as $element) {
        
        if (strtoupper($element['name']) == strtoupper($subjectName)) {
            
            return $element['is_available'];
        }
    }
    
    return null; // Return null if the name is not found
}

/*function pr($data){

    echo "<pre>";print_r($data);exit;
}*/

if (!function_exists('get_month_days')) {

    function get_month_days($no_of_month){

        $year  = date('Y');
        $month = $no_of_month; //2; // February

        return $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    }

}
//adding for amount in words in print Recepit printFeesByName.php line no 720
if (!function_exists('convert_number_to_words')) {
    function convert_number_to_words($number) {
        $hyphen      = '-';
        $conjunction = ' and ';
        $separator   = ', ';
        $negative    = 'negative ';
        $decimal     = ' point ';
        $dictionary  = array(
            0                   => 'zero',
            1                   => 'one',
            2                   => 'two',
            3                   => 'three',
            4                   => 'four',
            5                   => 'five',
            6                   => 'six',
            7                   => 'seven',
            8                   => 'eight',
            9                   => 'nine',
            10                  => 'ten',
            11                  => 'eleven',
            12                  => 'twelve',
            13                  => 'thirteen',
            14                  => 'fourteen',
            15                  => 'fifteen',
            16                  => 'sixteen',
            17                  => 'seventeen',
            18                  => 'eighteen',
            19                  => 'nineteen',
            20                  => 'twenty',
            30                  => 'thirty',
            40                  => 'forty',
            50                  => 'fifty',
            60                  => 'sixty',
            70                  => 'seventy',
            80                  => 'eighty',
            90                  => 'ninety',
            100                 => 'hundred',
            1000                => 'thousand',
            1000000             => 'million',
            1000000000          => 'billion',
        );

        if (!is_numeric($number)) {
            return false;
        }

        if ($number < 0) {
            return $negative . convert_number_to_words(abs($number));
        }

        $string = $fraction = null;

        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens   = ((int) ($number / 10)) * 10;
                $units  = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds  = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . convert_number_to_words($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= convert_number_to_words($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string) $fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        return ucfirst($string);
    }
    //added on 10/01/26
        function resolveVariable($templateValue, $variableArray)
{
    return isset($variableArray[$templateValue])
        ? $variableArray[$templateValue]
        : $templateValue; // fallback to default
}
//end

//added on 19/04/26
function convertBaseAmountCurrencyFormat($amount)
{
    $CI              = &get_instance();
    $currency_price  = $CI->customlib->getSchoolCurrencyPrice();
    $amount = ($amount * $currency_price);
    return two_digit_float($amount);
}

function two_digit_float($number)
{

    if (!IsNullOrEmptyString($number)) {
        $number = number_format($number, 2, ".", "");
    }elseif (IsNullOrEmptyString($number)) {
        $number = number_format(0, 2, ".", "");
    }
    return $number;
}

function IsNullOrEmptyString($str)
{
    return ($str === null || trim($str) === '');
}

function convertCurrencyFormatToBaseAmount($amount)
{
    $CI              = &get_instance();
    $currency_price  = $CI->customlib->getSchoolCurrencyPrice();
    $amount = floatval($amount / $currency_price);
    return $amount;
}

function amountFormat($amount)
{
    $CI              = &get_instance();
    $currency_format = $CI->customlib->getCurrencyFormat();
    $currency_price = $CI->customlib->getSchoolCurrencyPrice();
    $amount = ($amount * $currency_price);
    if ($currency_format == "#,###.##") {
        $return_amt = number_format($amount, 2, '.', ',');
    } elseif ($currency_format == "#.###,##") {
        $return_amt = number_format($amount, 2, ',', '.');
    } elseif ($currency_format == "# ###.##") {
        $return_amt = number_format($amount, 2, '.', ' ');
    } elseif ($currency_format == "#.###.##") {
        $return_amt = number_format($amount, 2, '.', '.');
    } elseif ($currency_format == "#,###.###") {
        $return_amt = number_format($amount, 3, '.', ',');
    } elseif ($currency_format == "####.##") {
        $return_amt = number_format($amount, 2, '.', '');
    } elseif ($currency_format == "#,##,###.##") {
        $return_amt = indian_money_format($amount);
    }
    return $return_amt;
}
//end


}

//end





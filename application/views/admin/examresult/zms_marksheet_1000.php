<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZMS - <?php echo $template->exam_name; ?></title>
</head>
<body>

<?php 

function get_percentage($total_Marks,$obtained_Marks){

    $percentage = ($obtained_Marks / $total_Marks) * 100;

    return round($percentage, 2);
}

function get_average($number) {
    
    // $numbers = [10, 20, 30, 40, 50];

    if (empty($numbers)) {
        
        return 0; // Return 0 for an empty array or handle it as needed
    }

    $sum = array_sum($numbers);
    $count = count($numbers);

    $average = $sum / $count;

    return $average;
}

function formatTwoDigits($number) {
    
    return str_pad($number, 2, '0', STR_PAD_LEFT);
}

function grading_system($percent,$type){

    foreach ($grade_data_set as  $gr) {
                                                        
        if($gr['mark_from'] >= $percent && $gr['mark_upto'] <= $percent){

            if($type=="name"){

                return $gr['name'];
            }

            if($type == "point"){

                return $gr['point'];
            }   
                                                        
        }
                                    
    }
}

?>

<?php if (empty($students)) { ?>
    
    <div class="alert alter-info">
        
        <?php echo $this->lang->line('no_record_found'); ?>
    
    </div> 

<?php } else{

    foreach ($students as $key => $student_value) { 

        $this->db->select('classes.class_number,student_session.*');
        $this->db->from('student_session');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->where('student_session.student_id', $student_value['id']);
        $this->db->where('student_session.session_id', $current_session);
        $stud_d = $this->db->get();

        $class_number =  $stud_d->row_array();
        
        $x = "SELECT * from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."'";

        $x_m = $this->db->query($x);

        $x_m_result =  $x_m->result_array();

        $exam_group_class_batch_exam_students_id = $x_m_result['id'];

        $subjectListArr = array();

        foreach ($x_m_result as $key => $x_m) {

            $subjects_query = $this->db
                ->select('subjects.id as subject_id,subjects.name,exam_group_class_batch_exam_students.id as student_id,exam_group_class_batch_exam_subjects.id as exam_group_class_batch_exam_subject_id,exam_group_exam_results.is_available,exam_group_exam_results.id as exam_group_exam_result_id,exam_group_class_batch_exams.exam_type,exam_group_class_batch_exams.exam')
                ->from('subjects')
                ->join('exam_group_class_batch_exam_subjects','subjects.id=exam_group_class_batch_exam_subjects.subject_id')
                ->join('exam_group_class_batch_exams', 'exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id')
                ->join('exam_group_class_batch_exam_students', 'exam_group_class_batch_exams.id = exam_group_class_batch_exam_students.exam_group_class_batch_exam_id')
                ->join('exam_group_exam_results', 'exam_group_class_batch_exam_subjects.id = exam_group_exam_results.exam_group_class_batch_exam_subject_id')
                ->where('exam_group_exam_results.exam_group_class_batch_exam_student_id', $x_m['id'])
                ->group_by('subjects.name')
                ->get();

            $subjectLists = $subjects_query->result_array();

            $subjectListArr[$x_m['exam_group_class_batch_exam_id']] = $subjectLists;

        }


        $ses_stud_id = array('student_id' => $student_value['id'] , 'session_id' => $session_id);

        $ss_id_ar = $this->db->get_where('student_session',$ses_stud_id);
                            
        $ss_id = $ss_id_ar->row_array(); ?>
        
        <style type="text/css">
            
            @page{ padding: 0; margin:20px 20px 20px 20px; }
            @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width:100%;margin:0 auto;border:1px solid #011d66;">
            
            <table width="100%">
                
                <tr style="margin-top:100pt;border:0px solid lightgrey">
                        <td style="width:100px;" >
                            
                            <?php if ($template->left_logo) { ?>
                                                
                            <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"  style="height:70px;width:70px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                        <td colspan="2" >
                            <table width="100%" style="margin-top:8px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr>
                                   <td style="text-align: center;">

                                        <h2 style="<?php if($template->school_font_color != "") echo 'color:'.$template->school_font_color.' !important'; else echo 'color: #812b2a !important' ?>;text-align: center;font-size:<?php echo $template->school_font_size; ?>px;" >

                                             <?php if($template->school_name != "") echo $template->school_name; ?>
                                        </h2>
                                       
                                   </td>
                                </tr>
                             </table>
                            
                             <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr style="margin-top:150px; padding-bottom: 10px;">
                                   <td style="text-align: center;">
                                        <h6 style="color:#000;text-align: center;font-size:10pt" >
                                             <?php if($template->heading != "") echo $template->heading; ?>
                                        </h6>
                                        <h6 style="color:#000;text-align: center;font-size:10pt" >
                                             <?php if($template->title != "") echo $template->title; ?>
                                        </h6>
                                       
                                   </td>
                                </tr>
                             
                            </table>
                            
                        </td>
                        <td style="width:100px;" >
                            
                            <?php if ($template->right_logo) { ?>
                                                
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"  style="height:70px;width:70px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                </tr>

            </table>
            
            <table width="100%" border="1" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:9pt;">
             
                <tr>
                    
                    <td width="9%;" style="padding:2px 2px;text-transform:uppercase;"><b>Admission No.:</b></td>
                    <td width="9%;" style="padding:2px 2px;"><?php echo $student_value['admission_no']; ?></td>
                    <td width="30%;" rowspan="5" align="center">
                        <h3 style="font-size:17px;color:#c00000;text-align:center;font-weight:bold;text-transform:uppercase;">
                            <?php if($template->exam_session == "1"){ ?>
                                
                                <?php echo $template->exam_name; ?>

                            <?php } ?>
                        </h3>
                    </td>
                    <td width="10%;" style="padding:2px 2px;text-transform:uppercase;"><b>Class & Sec :</b></td>
                    <td width="10%;" style="padding:2px 2px;"><?php echo $g_data_set['name'] ?></td>
                    <td width="10%;" rowspan="5" align="center">
                        <?php if($template->is_photo){ ?>
                                
                        <img src="<?php echo base_url($student_value['image'])?>"  style="height:80px;width:80px;border:0px solid grey">
                            
                        <?php } ?>
                    </td>
                        
                </tr>
                <tr>
                    
                    <td style="padding:2px 2px;text-transform:uppercase;"><b>Student Name:</b></td>
                    <td style="padding:2px 2px;">
                        <?php echo ucwords($this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname));  ?>
                    </td>
                    <td style="padding:2px 2px;text-transform:uppercase;"><b>Medi & StuHouse</b></td>
                    <td style="padding:2px 2px;"><?php echo $student_value['house_name']; ?></td>
                        
                </tr>
                <tr>
                    
                    <td style="padding:2px 2px;text-transform:uppercase;"><b>Date of birth:</b></td>
                    <td style="padding:2px 2px;">
                        <?php echo date($this->customlib->dateformat($student_value['dob'])); ?>
                    </td>
                    <td style="padding:2px 2px;text-transform:uppercase;"><b>Roll number:</b></td>
                    <td style="padding:2px 2px;"><?php echo $student_value['roll_no']; ?></td>
                        
                </tr>
                <tr>
                    <td style="padding:2px 2px;text-transform:uppercase;"><b>Father Name:</b></td>
                    <td style="padding:2px 2px;"><?php echo ucwords($student_value['father_name']); ?></td>
                    <td style="padding:2px 2px;text-transform:uppercase;"><b>Mobile no:</b></td>
                    <td style="padding:2px 2px;"><?php echo $student_value['mobileno']; ?></td>
                </tr>
                <tr>
                    
                    <td style="padding:2px 2px;text-transform:uppercase;"><b>Mother Name:</b></td>
                    <td style="padding:2px 2px;"><?php echo ucwords($student_value['mother_name']); ?></td>
                    <td style="padding:2px 2px;text-transform:uppercase;"><b>Aadhar No:</b></td>
                    <td>
                        <div class="student-photo"></div>
                    </td>
                        
                </tr>
            
            </table>

            <table width="100%" width="100%" cellspacing="0" cellpadding="1" border="0">
                
                <tr style="margin-top:0px">
                    <td style="text-align: center;background-color:#001c66;">
                        <h3 style="color:#fff;text-align:center;font-size:17px;">SCHOLASCTIC/ACADEMIC RECORD</h3>
                    </td>
                </tr>
            
            </table>

            <!-- PAGE 1 START -->

            <!-- First Block -->
                
            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                <tr style="background-color:#9bc2e6;">
                            
                    <th rowspan="2" width="160px">SUBJECT</th>

                        <?php $res_colspan1 = 0;
                            
                        $g_total = $max_total = $overall_percentage = 0; $maxMarkList = array();

                        foreach ($main_exams as $e) {

                            $colspan1 = 8;
                                   
                            $q_max_marks = "SELECT subjects.*, results.is_available 
                                            FROM exam_group_class_batch_exam_subjects AS subjects
                                            JOIN exam_group_exam_results AS results 
                                            ON subjects.id = results.exam_group_class_batch_exam_subject_id
                                            WHERE subjects.exam_group_class_batch_exams_id = '".$e["id"]."'";

                            $query_max_marks = $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->result_array();

                            $v = 0; $v1 = 0; $v2 = 0;
                                                    
                            foreach ($max_marks as  $m_m_x) {
                                        
                                if($m_m_x['max_marks'] != '0.00'){
                                    $v = $m_m_x['max_marks'];

                                }
                                    
                                if($m_m_x['practical_marks'] != '0.00'){

                                }

                                if($m_m_x['project_marks'] != '0.00'){
                                    $v2 = $m_m_x['project_marks'];

                                }

                                if($m_m_x['written_marks'] != '0.00'){
                                    $v3 = $m_m_x['written_marks'];

                                }
                            }

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                            $query_max_marks= $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->row_array();

                            if ($e['exam_type'] == 1) {

                                if(floatval($m_m_x['max_marks']) == 0){

                                    $colspan1--;
                                }

                                if(floatval($m_m_x['practical_marks']) == 0){

                                    $colspan1--;
                                }

                                if(floatval($m_m_x['project_marks']) == 0){

                                    $colspan1--;
                                }

                                if(floatval($m_m_x['written_marks']) == 0){

                                    $colspan1--;
                                }
                            
                            }elseif ($e['exam_type'] == 2) {
                                
                                if($class_number['class_number'] < 6){

                                    $colspan1 = 7;
                                }else{

                                    $colspan1 = 6;
                                }
                                
                            }

                            

                        ?>
                                
                    <th colspan="<?php echo $colspan1; ?>" style="text-align:center;padding:2px 2px;">
                        
                        <?php 
                            
                            $exam_name = str_replace("-", " ", $e['exam']);
                            echo strtoupper($exam_name);

                            $result_col1[strtoupper($exam_name)] = $colspan1; 
                        ?>

                    </th>

                    <?php 

                    $colspan1 = 8;
                                
                    } ?>
                          
                </tr>

                <tr style="background-color:#9bc2e6;">

                    <?php 
                        
                    foreach ($main_exams as  $e) {
                                   
                        $q_max_marks = "SELECT subjects.*, results.is_available 
                                        FROM exam_group_class_batch_exam_subjects AS subjects
                                        JOIN exam_group_exam_results AS results 
                                        ON subjects.id = results.exam_group_class_batch_exam_subject_id
                                        WHERE subjects.exam_group_class_batch_exams_id = '".$e["id"]."'";

                        $query_max_marks = $this->db->query($q_max_marks);

                        $max_marks =  $query_max_marks->result_array();

                        $v = $v1 = $v2 = $v3 = 0;
                                                    
                        foreach ($max_marks as  $m_m_x) {
                                        
                            if($m_m_x['max_marks'] != '0.00'){
                                $v = $m_m_x['max_marks'];
                            }
                                    
                            if($m_m_x['practical_marks'] != '0.00'){
                                $v1 = $m_m_x['practical_marks'];
                            }

                            if($m_m_x['project_marks'] != '0.00'){
                                $v2 = $m_m_x['project_marks'];
                            }

                            if($m_m_x['written_marks'] != '0.00'){
                                $v3 = $m_m_x['written_marks'];
                            }
                        }

                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                        $query_max_marks= $this->db->query($q_max_marks);

                        $max_marks =  $query_max_marks->row_array();

                        if($e['exam_type'] == 1){ ?>

                            <?php if(floatval($v) != 0){ ?>
                            
                            <th style="text-align:center;padding:2px 2px;">SE</th>

                            <?php }

                            if(floatval($v2) != 0){ ?>

                            <th style="text-align:center;padding:2px 2px;">HW</th>

                            <?php }
                            
                            if(floatval($v3) != 0){ ?>

                            <th style="text-align:center;padding:2px 2px;">WT</th>

                            <?php }

                            if(floatval($v1) != 0){ ?>
                            
                            <th style="text-align:center;padding:2px 2px;">OR</th>

                            <?php } ?>

                            <th style="text-align:center;padding:2px 2px;background-color:#dd4f4f;">TT</th>
                            <td style="background-color:#f4b084;text-align:center;border-right:1px solid black;padding:2px 2px;">
                                GD
                            </td>
                            <td style="background-color:#ffe699;text-align:center;border-right:1px solid black;padding:2px 2px;">GP
                            </td>
                            <td style="background-color:#a9d08e;text-align:center;padding:2px 2px;">%</td>

                            <?php 

                        }elseif($e['exam_type'] == 2){ ?>

                            <?php if($class_number['class_number'] == 3 || $class_number['class_number'] == 4 || $class_number['class_number'] == 5){ ?>

                            <th style="text-align:center;padding:2px 2px;">FA1+FA2</th>

                            <?php }else{ ?>

                                <th style="text-align:center;padding:2px 2px;">AVG</th>
                            
                            <?php } ?>
                            
                            <?php if($class_number['class_number'] < 6){ ?>
                            
                            <th style="text-align:center;padding:2px 2px;">PA</th>
                            
                            <?php } ?>
                            
                            <th style="text-align:center;padding:2px 2px;">
                                <?php $exam_name = str_replace("-", " ", $e['exam']);
                                echo strtoupper($exam_name); ?>
                            </th>
                            <th style="text-align:center;padding:2px 2px;background-color: #dd4f4f;">TM</th>
                            <th style="background-color:#f4b084;text-align:center;padding:2px 2px;">GD</th>
                            <th style="background-color:#ffe699;text-align:center;padding:2px 2px;">GP</th>
                            <th style="background-color:#a9d08e;text-align:center;padding:2px 2px;">%</span></th>

                            <?php 

                        }  
                    
                    } ?>
                          
                </tr>

                <tr style="background-color:#9bc2e6">
                        
                    <th style="padding:2px 2px;text-align:center;">MARKS</th>

                    <?php 

                    $_subject_wise_total_marks = $subjectWiseTotalObtainedMarks = 0;

                    foreach ($main_exams as $e) {
                                    
                        $f = $f1 = $f2 = $f3 = 0; $term1_total = array();

                        foreach ($subjects as $s_for_total) {

                            $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE exam_group_class_batch_exams_id ='".$e["id"]."' and subject_id = ".$s_for_total['id'];
                    
                            $query_max_marks = $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->result_array();

                            foreach ($max_marks as  $m_m_x) {

                                if($m_m_x['max_marks'] != '0.00'){
                                        
                                    $f = $m_m_x['max_marks'];
                                }
                                    
                                if($m_m_x['practical_marks'] != '0.00'){
                                        
                                    $f1 = $m_m_x['practical_marks'];
                                }
                                                                
                                if($m_m_x['project_marks'] != '0.00'){
                                        
                                    $f2 = $m_m_x['project_marks'];
                                }

                                if($m_m_x['written_marks'] != '0.00'){
                                        
                                    $f3 = $m_m_x['written_marks'];
                                }

                                if($e['exam_type'] == 2){

                                    if($m_m_x['project_activity'] != '0.00'){
                                        
                                        $f4 = $m_m_x['project_activity'];
                                    }
                                }

                            }
                        }
                                                       

                        $max_total = $max_total + $f + $f2;

                        $_subject_wise_total_marks = $f + $f1 + $f2 + $f3;

                        if($e['exam_type'] == 1){

                            $maxMarkList[] = $_subject_wise_total_marks;
                        
                        }else{

                            $mmaxMarkList += $_subject_wise_total_marks;
                        }

                        //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                    
                        $query_max_marks= $this->db->query($q_max_marks);

                        $max_marks =  $query_max_marks->row_array();

                        if($e['exam_type'] == 1){ ?>
                             
                            <?php if(floatval($f) != '00' || floatval($f) != 'AB'){ ?>

                            <td style="text-align:center;">
                                
                                <?php echo floatval($f); ?>
                            
                            </td>

                            <?php } ?>

                            <?php if(floatval($f2) != '00' || floatval($f2) != 'AB'){ ?>

                            <td style="text-align:center;"><?php echo floatval($f2); ?></td>

                            <?php } ?>

                            <?php if(floatval($f3) != '00' || floatval($f3) != 'AB'){  ?>
                            
                            <td style="text-align:center;"><?php echo floatval($f3); ?></td>

                            <?php } ?>

                            <?php if(floatval($f1) != '00' || floatval($f1) != 'AB'){ ?>
                            
                            <td style="text-align:center;">

                                <?php echo floatval($f1); ?>

                            </td>

                            <?php } ?>
                            
                            <td style="text-align:center;background-color:#dd4f4f;">

                                <?php echo $_subject_wise_total_marks; ?>
                            
                            </td>

                            <td style="background-color:#f4b084;text-align:center;padding:2px 5px;">
                                
                                <?php $be_percent1 = 100;

                                foreach ($grade_data_set as  $gr) {
                                                    
                                    if($gr['mark_from'] >= $be_percent1 && $gr['mark_upto'] <= $be_percent1){
                                                        
                                        echo $gr['name'];
                                    }
                                }

                                ?>

                            </td>
                            <td style="background-color:#ffe699;text-align:center;padding:2px 5px;">

                                <?php

                                foreach ($grade_data_set as  $gr) {
                                                    
                                    if($gr['mark_from'] >= $be_percent1 && $gr['mark_upto'] <= $be_percent1){
                                                        
                                        echo (int)$gr['point'];
                                    }
                                }

                                ?>

                            </td>
                            <td style="background-color:#a9d08e;text-align:center;padding:2px 5px;">
                                <?php echo $be_percent1; ?>
                            </td>

                        <?php }else{ ?>

                            <td style="text-align:center;">
                                
                                <?php 

                                if ($class_number['class_number'] == 3 || $class_number['class_number'] == 4 || $class_number['class_number'] == 5) {

                                    echo $avgs = array_sum($maxMarkList);

                                }else{

                                    echo $avgs = array_sum($maxMarkList) / count($maxMarkList);
                                    
                                } ?>

                            </td>
                            
                            <?php if($class_number['class_number'] < 6){ ?>
                            
                            <td style="text-align:center;"><?php echo floatval($f4); ?></td>
                            
                            <?php } ?>
                            
                            <td style="text-align:center;">
                                
                                <?php echo $me_max_marks = $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['practical_marks']; ?>
                            </td>
                            
                            <td style="text-align:center;background-color:#dd4f4f;">
                                
                                <?php 
                                
                                if($class_number['class_number'] > 5){

                                    $f4 = 0;
                                }

                                echo $avgs + $me_max_marks + floatval($f4);

                                $term1_total[] = $avgs;
                                $term1_total[] = $me_max_marks; 

                                ?>

                            </td>

                            <td style="background-color:#f4b084;text-align:center;padding:2px 5px;">
                                <?php $me_percent1 = 100;

                                foreach ($grade_data_set as  $gr) {
                                                    
                                    if($gr['mark_from'] >= $me_percent1 && $gr['mark_upto'] <= $me_percent1){
                                                        
                                        echo $gr['name'];
                                    }
                                }

                                ?>
                            </td>

                            <td style="background-color:#ffe699;text-align:center;padding:2px 5px;">
                                <?php $me_percent1 = 100;

                                foreach ($grade_data_set as  $gr) {
                                                    
                                    if($gr['mark_from'] >= $me_percent1 && $gr['mark_upto'] <= $me_percent1){
                                                        
                                        echo (int)$gr['point'];
                                    }
                                }

                                ?>
                            </td>

                            <td style="background-color:#a9d08e;text-align:center;padding:2px 5px;">
                                <?php echo $me_percent1; ?>
                            </td>

                        <?php } ?>
                        
                        <?php  

                    } ?>                      
                        
                </tr>
                    
                <!-- MAIN SUBJECT -->
                
                <?php $g_total = 0; $exam_wise_total = 0;
                    
                    $exam_group_id = $exam_group_id_id; $avgListT1 = $totalListT1 = $TTListT1 = array();

                    $basicExmTTList1 = $basicAvgList = $mainExmpaList = $basicMExmList = $basicExmTotalList = $be_ExamTotalMark = $tme_max_mark_list = array();

                    $exam_wise_percent_list1 = $exam_wise_percent_list2 = array();

                    //echo "<pre>";print_r($subjects);exit;
                   
                    foreach ($subjects as $s) {
                   
                        $is_available = matchByName($subjectLists,$s['name']);
                   
                        if($is_available == 0){ ?>

                        <tr>
                            <th style="padding:2px 2px;"><?php echo $s['name'] ?></th>
                            
                            <?php 

                            foreach ($main_exams as $ex) {

                                if($ex['exam_type'] == 1){

                                    $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$ex['id']."' ";
                                         
                                    $x_m = $this->db->query($x);
                                         
                                    $x_m_result =  $x_m->row_array();
                                    
                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];
                                         
                                    $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";
                                         
                                    $y_m = $this->db->query($y);
                                         
                                    $y_m_result = $y_m->row_array();

                                    $be_ExamTotalMark = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];

                                    //exam total marks

                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];
                                         
                                    $q_ob_marks = "SELECT * FROM exam_group_exam_results WHERE exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' AND exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                     
                                    $ob_marks = $this->db->query($q_ob_marks);
                                         
                                    $ob_mark  =  $ob_marks->row_array();  
                                        
                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
                                         
                                    $query_max_marks = $this->db->query($q_max_marks);
                                         
                                    $max_marks =  $query_max_marks->row_array();
                                                     
                                    if($ob_mark['attendence'] == "absent"){
                                             
                                        $get_marks = "AB";
                                         
                                    }else{ 
                                            
                                        $get_marks = formatTwoDigits(floatval($ob_mark['get_marks']));
                                    }
                                        
                                    $be_subject_wise_total = floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['written_marks']);

                                    $basicExmTTList1[] = $be_subject_wise_total; ?>

                                    <td style="text-align:center;">
                                        
                                        <?php echo $get_marks; ?>

                                    </td>

                                    <?php

                                    if(floatval($ob_mark['project_marks']) != 0){ ?>
                                    
                                    <td style="text-align:center;">
                                        
                                        <?php 
                                        if($ob_mark['attendence'] != "absent"){
                                            echo formatTwoDigits(floatval($ob_mark['project_marks']));
                                        }else{ 
                                            echo "AB"; 
                                        } ?>
                                    
                                    </td>
                                    
                                    <?php }

                                    if(floatval($ob_mark['written_marks']) != 0){ ?>

                                    <td style="text-align:center;">
                                      
                                      <?php 

                                        if($ob_mark['attendence'] != "absent"){
                                            echo formatTwoDigits(floatval($ob_mark['written_marks'])); 
                                        }else{ 
                                            echo "AB"; 
                                        } ?>
                                    
                                    </td>

                                    <?php }

                                    if(floatval($ob_mark['practical_marks']) != 0){ ?>
                                    
                                    <td style="text-align:center;">
                                      
                                        <?php 
                                        if($ob_mark['attendence'] != "absent"){
                                            
                                            echo formatTwoDigits(floatval($ob_mark['practical_marks'])); 
                                
                                        }else{ 
                                            echo "AB"; 
                                        } ?>
                                    
                                    </td>
                                    
                                    <?php } ?>

                                    <td style="text-align:center;background-color:#dd4f4f;">
                                      
                                        <?php 
                                        
                                        if($ob_mark['attendence'] != "absent"){
                                            
                                            echo formatTwoDigits($be_subject_wise_total); 
                                        
                                        }else{
                                            
                                            echo "AB";
                                        
                                        } ?>
                                    
                                    </td>
                                    <td style="background-color:#f4b084;text-align:center;">
                                        
                                        <?php 

                                        if($ob_mark['attendence'] != "absent"){

                                            $per_markss = get_percentage($be_ExamTotalMark,$be_subject_wise_total);

                                            if($per_markss != 0){

                                                $exam_wise_percent_list1[$ex['id']][] = $per_markss;
                                            }

                                            foreach ($grade_data_set as  $gr) {
                                                                    
                                                if($gr['mark_from'] >= $per_markss && $gr['mark_upto'] <= $per_markss){
                                                                        
                                                    echo $gr['name'];
                                                }
                                                
                                            } 

                                        }else{ 

                                            echo "AB";

                                            $exam_wise_percent_list1[$ex['id']][] = "AB";

                                        } ?>

                                    </td>
                                    <td style="background-color:#ffe699;text-align:center;">
                                        
                                        <?php 
                                        
                                        if($ob_mark['attendence'] != "absent"){

                                            foreach ($grade_data_set as  $gr) {
                                                                
                                                if($gr['mark_from'] >= $per_markss && $gr['mark_upto'] <= $per_markss){
                                                                        
                                                    echo (int)$gr['point'];
                                                }
                                                
                                            }

                                        }else{ 

                                            echo "AB"; 

                                        } ?>

                                    </td>
                                    <td style="background-color:#a9d08e;text-align:center;">
                                        
                                        <?php 

                                        if($ob_mark['attendence'] != "absent"){
                                            
                                            echo $per_markss;
                                        
                                        }else{ 
                                            
                                            echo "AB";
                                        
                                        } ?>       
                                    
                                    </td>

                                    <?php 

                                }else{


                                    $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$ex['id']."' ";
                                         
                                    $x_m = $this->db->query($x);
                                         
                                    $x_m_result =  $x_m->row_array();
                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];
                                         
                                    $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";
                                         
                                    $y_m = $this->db->query($y);
                                         
                                    $y_m_result = $y_m->row_array();

                                    $me_ExamTotalMark += $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];

                                    //exam total marks

                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];
                                         
                                    $q_ob_marks = "SELECT * FROM exam_group_exam_results WHERE exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' AND exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                     
                                    $ob_marks = $this->db->query($q_ob_marks);
                                         
                                    $ob_mark  =  $ob_marks->row_array();

                                        
                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
                                         
                                    $query_max_marks = $this->db->query($q_max_marks);
                                         
                                    $max_marks =  $query_max_marks->row_array();

                                        
                                    $me_subject_wise_total = $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'] + $ob_mark['written_marks'];

                                    $me_subject_wise_max_m = $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];

                                    //$max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks']

                                    ?>

                                    <td style="text-align:center;">
                                        
                                        <?php

                                        $ExmTTListSum1 = array_sum($basicExmTTList1);

                                        $Exm_TT_AVG_1 = $ExmTTListSum1 / count($basicExmTTList1);

                                        $avg_1 = number_format($Exm_TT_AVG_1,2); 
                                        
                                        #$basicAvgList[] = $avg_1; 

                                        $avgListT1[$s['name']] = $avg_1;

                                        if ($class_number['class_number'] == 3 || $class_number['class_number'] == 4 || $class_number['class_number'] == 5) {

                                            echo $ExmTTListSum1;
                                            $basicAvgList[] = $ExmTTListSum1;

                                        }else{

                                            echo $avg_1;
                                            $basicAvgList[] = $avg_1;
                                            
                                        }

                                        ?>
                                    
                                    </td>
                                    
                                    <?php if($class_number['class_number'] < 6){ ?>
                                    
                                    <td style="text-align:center;">

                                        <?php echo $project_activity_marks = formatTwoDigits(floatval($ob_mark['project_activity_marks']));

                                            $mainExmpaList[] = $project_activity_marks;
                                        ?>

                                    </td>
                                    
                                    <?php } ?>

                                    <td style="text-align:center;">
                                        
                                        <?php 

                                        if($ob_mark['attendence'] != "absent"){

                                            echo $subject_wise_total1 = formatTwoDigits($me_subject_wise_total); 

                                            $basicMExmList[] = $subject_wise_total1;
                                            $totalListT1[$s['name']] = $subject_wise_total1;

                                        }else{ 

                                            echo "AB"; 

                                        } ?>
                                    
                                    </td>
                                    <td style="text-align:center;background-color:#dd4f4f;">
                                        
                                        <?php 

                                        if($ob_mark['attendence'] != "absent"){

                                            if ($class_number['class_number'] == 3 || $class_number['class_number'] == 4 || $class_number['class_number'] == 5) {

                                                
                                                echo $ExmTTListSum1 + formatTwoDigits($me_subject_wise_total) + $project_activity_marks;

                                            }else{
                                                
                                                echo $avg_1 + formatTwoDigits($me_subject_wise_total) + $project_activity_marks;
                                            }
                                            
                                            

                                            $tme_max_mark_list[] = $avg_1 + $me_subject_wise_max_m; //avg + max marks

                                            $basicExmTotalList[] = $avg_1 + formatTwoDigits($me_subject_wise_total);

                                            $TTListT1[$s['name']] = $avg_1 + formatTwoDigits($me_subject_wise_total);

                                        }else{

                                            echo "AB";

                                        } ?>
                                    
                                    </td>
                                    <td style="background-color:#f4b084;text-align:center;padding:2px 5px;">
                                        
                                        <?php //echo $me_ExamTotalMark.'/'.$me_subject_wise_total;

                                        if($ob_mark['attendence'] != "absent"){

                                            $sub_ob_marks = $avg_1 + $me_subject_wise_total;

                                            //echo array_sum($term1_total).'/'.$sub_ob_marks;

                                            $per_marks = get_percentage(array_sum($term1_total),$sub_ob_marks);

                                            if($per_marks != 0){

                                                $exam_wise_percent_list2[$ex['id']][] = $per_marks;
                                            }

                                            foreach ($grade_data_set as  $gr) {
                                                                
                                                if($gr['mark_from'] >= $per_marks && $gr['mark_upto'] <= $per_marks){
                                                                    
                                                    echo $gr['name'];
                                                }
                                            
                                            }

                                        }else{

                                            echo "AB";

                                            $exam_wise_percent_list2[$ex['id']][] = "AB";

                                        } ?>

                                    </td>
                                    <td style="background-color:#ffe699;text-align:center;padding:2px 5px;">
                                        
                                        <?php

                                        if($ob_mark['attendence'] != "absent"){ 
                                        
                                            foreach ($grade_data_set as  $gr) {
                                                                
                                                if($gr['mark_from'] >= $per_marks && $gr['mark_upto'] <= $per_marks){
                                                                    
                                                    echo (int)$gr['point'];
                                                }
                                            
                                            }

                                        }else{
                                            echo "AB";
                                        } ?>

                                    </td>
                                    <td style="background-color:#a9d08e;text-align:center;padding:2px 5px;">
                                        
                                        <?php 
                                        if($ob_mark['attendence'] != "absent"){ 
                                            echo $per_marks;
                                        }else{
                                            echo "AB";
                                        } ?> 
                                        
                                    </td>

                                    <?php $basicExmTTList1 = array();
                                }

                            } ?>
                        
                        </tr>

                    <?php } ?>
                
                <?php } ?>

                <!-- MAIN SUBJECT -->

                <!-- TOTAL -->

                <tr style="background-color:#9bc2e6">

                    <th style="padding:2px 2px;text-align:center;">TOTAL</th>
                            
                    <?php $total_zero_count = 0; $gtt_max_marks1 = 0; //GPA 

                    $r_subject_th_totals = $r_subject_pr_totals = $r_subject_wr_totals = $r_subject_or_totals = array();

                    $rme_subjectMaxTotalmarks = $rme_subject_MaxTotalmarks = array();

                    foreach ($main_exams as  $exa) { 
                                    
                        $r_sub_wise_total = 0; $exam_subjects_total_marks = 0;

                        if($exa['exam_type'] == 1){
                                
                            foreach ($subjects as $sub) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result = $x_m->row_array();
                                                
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();


                                $rme_subjectMaxTotalmarks[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                                    
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark =  $ob_marks->row_array();

                                if($y_m_result['add_to_result'] == 1){

                                    $r_subject_th_totals[] = $ob_mark['get_marks'];
                                    $r_subject_pr_totals[] = $ob_mark['project_marks'];
                                    $r_subject_wr_totals[] = $ob_mark['written_marks'];
                                    $r_subject_or_totals[] = $ob_mark['practical_marks'];
                                }
                                         
                            } ?>

                            <?php if(array_sum($r_subject_th_totals) != 0){ ?>

                            <td style="text-align:center;" name="TH">
                                <?php echo array_sum($r_subject_th_totals); ?>
                            </td>
                            
                            <?php }

                            if(array_sum($r_subject_pr_totals) != 0){ ?>

                            <td style="text-align:center;" name="PR">
                                <?php echo array_sum($r_subject_pr_totals); ?>
                            </td>
                            
                            <?php }

                            if(array_sum($r_subject_wr_totals) != 0){ ?>

                            <td style="text-align:center;" name="WR">
                                <?php echo array_sum($r_subject_wr_totals); ?>
                            </td>

                            <?php }
                            
                            if(array_sum($r_subject_or_totals) != 0){ ?>

                            <td style="text-align:center;" name="OR">
                                <?php echo array_sum($r_subject_or_totals); ?>
                            </td>
                            
                            <?php } ?>

                            <td style="text-align:center;background-color:#9bc2e6;" name="TT">
                                
                                <?php echo $r_g_th_pr_wr_or = array_sum($r_subject_th_totals) + array_sum($r_subject_pr_totals) + array_sum($r_subject_wr_totals) + array_sum($r_subject_or_totals); ?>
            
                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="GD">
                                
                                <?php 

                                $r_gper_marks = get_percentage(array_sum($rme_subjectMaxTotalmarks),$r_g_th_pr_wr_or);

                                    foreach ($grade_data_set as  $gr) {
                                                                        
                                        if($gr['mark_from'] >= $r_gper_marks && $gr['mark_upto'] <= $r_gper_marks){
                                                                            
                                            echo $gr['name'];
                                        }
                                    } 

                                ?>

                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="GP">
                                        
                                <?php 

                                    foreach ($grade_data_set as  $gr) {
                                                                        
                                        if($gr['mark_from'] >= $r_gper_marks && $gr['mark_upto'] <= $r_gper_marks){
                                                                            
                                            echo (int)$gr['point'];
                                        }
                                                    
                                    } 

                                ?>

                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="%">
                                <?php echo $r_gper_marks; ?>
                            </td>

                            <?php
                        
                        }else{

                            foreach ($subjects as $sub) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result = $x_m->row_array();
                                                
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();


                                $rme_subject_MaxTotalmarks[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                                    
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark =  $ob_marks->row_array();
                            }

                            ?>

                            <td style="text-align:center;">
                                <?php echo array_sum($basicAvgList); ?>
                            </td>
                            
                            <?php if($class_number['class_number'] < 6){ ?>
                            
                            <td style="text-align:center;">
                                <?php echo array_sum($mainExmpaList); ?>
                            </td>
                            
                            <?php } ?>
                            
                            <td style="text-align:center;">
                                <?php echo array_sum($basicMExmList); ?>
                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="TT">
                                <?php echo $g_total = array_sum($basicAvgList) + array_sum($basicMExmList) + array_sum($mainExmpaList); ?>
                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="GD">
                                <?php $tt_maxMaks = array_sum($term1_total) * count($subjects);


                                $gtt_max_marks1 = array_sum($rme_subject_MaxTotalmarks);

                                $g_total.'/'.array_sum($tme_max_mark_list);

                                //echo $g_total.'/'.array_sum($rme_subject_MaxTotalmarks);

                                $permarks12 = get_percentage($tt_maxMaks,$g_total);

                                foreach ($grade_data_set as  $gr) {
                                                                        
                                    if($gr['mark_from'] >= $permarks12 && $gr['mark_upto'] <= $permarks12){
                                                                            
                                        echo $gr['name'];
                                    }
                                                    
                                } ?>

                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="GP">
                                
                                <?php 

                                foreach ($grade_data_set as  $gr) {
                                                                        
                                    if($gr['mark_from'] >= $permarks12 && $gr['mark_upto'] <= $permarks12){
                                                                            
                                        echo (int)$gr['point'];
                                    }
                                                    
                                } ?>

                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="%">
                                <?php echo $permarks12; ?>
                            </td>
                                      
                            <?php 

                        } 

                        $r_subject_th_totals = $r_subject_pr_totals = $r_subject_wr_totals = $r_subject_or_totals = array(); $rme_subjectMaxTotalmarks = array();
                    } ?>

                </tr>

                <!-- TOTAL -->

                <!-- RESULT -->

                <tr style="background-color:#9bc2e6;">

                    <th style="padding:2px 2px;text-align:center;">RESULT</th>
                            
                    <?php

                    $r_subject_th_totals = $r_subject_pr_totals = $r_subject_wr_totals = $r_subject_or_totals = array();

                    $rme_subjectMaxTotalmarks = $rme_subject_MaxTotalmarks = array();

                    foreach ($main_exams as $exa) { 
                                    
                        $r_sub_wise_total = 0; $exam_subjects_total_marks = 0;

                        $examname = strtoupper(str_replace("-", " ", $exa['exam']));

                        $rcolspan1 = $result_col1[$examname];

                        if($exa['exam_type'] == 1){
                                
                            foreach ($subjects as $sub) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result = $x_m->row_array();
                                                
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();

                                $rme_subjectMaxTotalmarks[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                                    
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark =  $ob_marks->row_array();

                                if($y_m_result['add_to_result'] == 1){

                                    $r_subject_th_totals[] = $ob_mark['get_marks'];
                                    $r_subject_pr_totals[] = $ob_mark['project_marks'];
                                    $r_subject_wr_totals[] = $ob_mark['written_marks'];
                                    $r_subject_or_totals[] = $ob_mark['practical_marks'];
                                }
                            }

                            $r_g_th_pr_wr_or = array_sum($r_subject_th_totals) + array_sum($r_subject_pr_totals) + array_sum($r_subject_wr_totals) + array_sum($r_subject_or_totals); ?>
            
                            <td colspan="<?php echo $rcolspan1; ?>" style="text-align:center;background-color:#9bc2e6;">
                                
                                <?php #echo array_sum($rme_subjectMaxTotalmarks);

                                $r_gper_marks = get_percentage(array_sum($rme_subjectMaxTotalmarks),$r_g_th_pr_wr_or);

                                $existing_keys = array();

                                foreach ($exam_wise_percent_list1 as $key => $value) {
                                    
                                    if($key == $exa['id']){

                                        $existing_keys = $value;
                                    }
                                }

                                #print_r($existing_keys);
                                $result_status1 = true;

                                foreach ($existing_keys as $per_exist) {

                                    if($per_exist < $min_pass_percent || $per_exist == "AB"){

                                        $result_status1 = false;
                                        break;
                                    }
                                }

                                if ($result_status1) {

                                    echo "PASS";
                                
                                } else {
                                    
                                    echo "FAIL";
                                }

                                /*if($r_gper_marks > $min_pass_percent){
                                    
                                    echo "PASS";
                                
                                }else{
                                    
                                    echo "FAIL";
                                }*/

                                ?>

                            </td>

                            <?php
                        
                        }else{

                            foreach ($subjects as $sub) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result = $x_m->row_array();
                                                
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();


                                $rme_subject_MaxTotalmarks[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                                    
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark =  $ob_marks->row_array();
                                         
                            } ?>

                            <td style="text-align:center;background-color:#9bc2e6;" colspan="<?php echo $class_number['class_number'] < 6 ? '7' : '6'; ?>">
                                
                                <?php $g_total = array_sum($basicAvgList) + array_sum($basicMExmList);

                                //echo $g_total.'/'.array_sum($rme_subject_MaxTotalmarks);

                                #print_r($basicAvgList);

                                $permarks12 = get_percentage(array_sum($rme_subject_MaxTotalmarks),$g_total);

                                $existing_keys2 = array();

                                foreach ($exam_wise_percent_list2 as $tkey => $value2) {
                                    
                                    if($tkey == $exa['id']){

                                        $existing_keys2 = $value2;
                                    }
                                }

                                $result_status2 = true;

                                foreach ($existing_keys2 as $per_exist2) {

                                    if($per_exist2 < $min_pass_percent || $per_exist2 == "AB"){

                                        $result_status2 = false;
                                        break;
                                    }
                                }

                                if ($result_status2) {

                                    echo "PASS";
                                
                                } else {
                                    
                                    echo "FAIL";
                                }

                                // if($permarks12 > $min_pass_percent){

                                //     echo "PASS";
                                // }else{
                                //     echo "FAIL";
                                // }

                                ?>

                            </td>
                                      
                            <?php 

                        } 

                        $r_subject_th_totals = $r_subject_pr_totals = $r_subject_wr_totals = $r_subject_or_totals = array(); $rme_subjectMaxTotalmarks = array();
                    } ?>

                </tr>

                <!-- RESULT -->
                    
            </table>

            <!-- first Block -->
            
            <!-- Second Block -->

            <table style="font-size:9pt;margin-top:7px;" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                <tr style="background-color:#9bc2e6">
                            
                    <th rowspan="2" width="160px">SUBJECT</th>

                        <?php $res_colspan2 = 0;
                            
                        $g_total = 0; $max_total = 0; $second_overall_percentage = 0;

                        foreach ($basic_exams as $e) {

                            $colspan2 = 8;
                                   
                            $q_max_marks = "SELECT subjects.*, results.is_available 
                                            FROM exam_group_class_batch_exam_subjects AS subjects
                                            JOIN exam_group_exam_results AS results 
                                            ON subjects.id = results.exam_group_class_batch_exam_subject_id
                                            WHERE subjects.exam_group_class_batch_exams_id = '".$e["id"]."'";

                            $query_max_marks = $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->result_array();

                            $v = 0; $v1 = 0; $v2 = 0;
                                                    
                            foreach ($max_marks as  $m_m_x) {
                                        
                                if($m_m_x['max_marks'] != '0.00'){
                                    $v = $m_m_x['max_marks'];
                                }
                                    
                                if($m_m_x['practical_marks'] != '0.00'){
                                    $v1 = $m_m_x['practical_marks'];
                                }

                                if($m_m_x['project_marks'] != '0.00'){
                                    $v2 = $m_m_x['project_marks'];
                                }

                                if($m_m_x['written_marks'] != '0.00'){
                                    $v3 = $m_m_x['written_marks'];
                                }
                            }

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                            $query_max_marks= $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->row_array();

                            if ($e['exam_type'] == 1) {

                                if(floatval($m_m_x['max_marks']) == 0){

                                    $colspan2--;
                                }

                                if(floatval($m_m_x['practical_marks']) == 0){

                                    $colspan2--;
                                }

                                if(floatval($m_m_x['project_marks']) == 0){

                                    $colspan2--;
                                }

                                if(floatval($m_m_x['written_marks']) == 0){

                                    $colspan2--;
                                }


                            }

                            if($e['exam_type'] == 2){

                                if ($class_number['class_number'] < 6) {
                                    
                                    $colspan2 = 7;
                                
                                }else{

                                    $colspan2 = 6;
                                }
                            }

                        ?>
                                
                        <th colspan="<?php echo $colspan2; ?>" style="text-align:center;padding:2px 2px;">
                            
                            <?php 
                                
                                $exam_name = str_replace("-", " ", $e['exam']);
                                echo strtoupper($exam_name);

                                $result_col2[strtoupper($exam_name)] = $colspan2; 
                            ?>

                        </th>
                                
                        <?php } ?>
                          
                </tr>

                <tr style="background-color:#9bc2e6">

                    <?php
                        
                    foreach ($basic_exams as  $e) {
                                   
                        $q_max_marks = "SELECT subjects.*, results.is_available 
                                        FROM exam_group_class_batch_exam_subjects AS subjects
                                        JOIN exam_group_exam_results AS results 
                                        ON subjects.id = results.exam_group_class_batch_exam_subject_id
                                        WHERE subjects.exam_group_class_batch_exams_id = '".$e["id"]."'";

                        $query_max_marks = $this->db->query($q_max_marks);

                        $max_marks =  $query_max_marks->result_array();

                        $v = 0; $v1 = 0; $v2 = 0;
                                                    
                        foreach ($max_marks as $m_m_x) {
                                        
                            if($m_m_x['max_marks'] != '0.00'){
                                $v = $m_m_x['max_marks'];
                            }
                                    
                            if($m_m_x['practical_marks'] != '0.00'){
                                $v1 = $m_m_x['practical_marks'];
                            }

                            if($m_m_x['project_marks'] != '0.00'){
                                $v2 = $m_m_x['project_marks'];
                            }

                            if($m_m_x['written_marks'] != '0.00'){
                                $v3 = $m_m_x['written_marks'];
                            }
                        }

                                    
                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                        $query_max_marks= $this->db->query($q_max_marks);

                        $max_marks =  $query_max_marks->row_array();

                        if($e['exam_type'] == 1){ ?>
                        
                           <?php if(!empty($v) && floatval($v) != 0){ ?>
                            
                            <th style="text-align:center;padding:2px 2px;">SE</th>

                            <?php }

                            if(!empty($v2) && floatval($v2) != 0){ ?>

                            <th style="text-align:center;padding:2px 2px;">HW</th>

                            <?php }
                            
                            if(!empty($v3) && floatval($v3) != 0){ ?>

                            <th style="text-align:center;padding:2px 2px;">WT</th>

                            <?php }

                            if(!empty($v1) && floatval($v1) != 0){ ?>
                            
                            <th style="text-align:center;padding:2px 2px;">OR</th>

                            <?php } ?>

                            <th style="text-align:center;padding:2px 2px;background-color:#dd4f4f;">TT</th>
                            <th style="background-color:#f4b084;text-align:center;padding:2px 2px;">GD</th>
                            <th style="background-color:#ffe699;text-align:center;padding:2px 2px;">GP</th>
                            <th style="background-color:#a9d08e;text-align:center;padding:2px 2px;">%</th>
                                
                        <?php 
                        
                        }else{ ?>

                        <?php if($class_number['class_number'] == 3 || $class_number['class_number'] == 4 || $class_number['class_number'] == 5){ ?>

                            <th style="text-align:center;padding:2px 2px;">FA3+FA4</th>

                        <?php }else{ ?>

                            <th style="text-align:center;padding:2px 2px;">AVG</th>
                            
                        <?php } ?>
                        
                        <?php if($class_number['class_number'] < 6){ ?>
                        
                        <th style="text-align:center;padding:2px 2px;">PA</th>
                        
                        <?php } ?>
                        
                        <th style="text-align:center;padding:2px 2px;">
                            <?php $exam_name = str_replace("-", " ", $e['exam']);
                                echo strtoupper($exam_name); ?>
                        </th>
                        <th style="text-align:center;padding:2px 2px;background-color: #dd4f4f;">TM</th>
                        <th style="background-color:#f4b084;text-align:center;padding:2px 2px;">GD</th>
                        <th style="background-color:#ffe699;text-align:center;padding:2px 2px;">GP</th>
                        <th style="background-color:#a9d08e;text-align:center;padding:2px 2px;">%</span></th>

                        <?php 

                        } 

                    } ?>
                          
                </tr>

                <tr style="background-color: #9bc2e6" >
                        
                    <th style="padding:2px 2px;text-align:center;">MARKS</th>

                        <?php

                        $maxMarklList2 = $term2_total = array();

                        foreach ($basic_exams as  $e) {
                                    
                            $f = $f1 = $f2 = $f4 = 0;

                            $_subject_wise_total_marks2 = 0;

                            foreach ($subjects as $s_for_total) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE exam_group_class_batch_exams_id= '".$e["id"]."' and subject_id = ".$s_for_total['id'];
                    
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->result_array();


                                foreach ($max_marks as  $m_m_x) {
                                                                
                                    if($m_m_x['max_marks'] != '0.00'){
                                        
                                        $f = $m_m_x['max_marks'];
                                    }
                                    
                                    if($m_m_x['practical_marks'] != '0.00'){
                                        
                                        $f1 = $m_m_x['practical_marks'];
                                    }
                                                                
                                    if($m_m_x['project_marks'] != '0.00'){
                                        
                                        $f2 = $m_m_x['project_marks'];
                                    }

                                    if($m_m_x['written_marks'] != '0.00'){
                                        
                                        $f3 = $m_m_x['written_marks'];
                                    }

                                    if($e['exam_type'] == 2){

                                        if($m_m_x['project_activity'] != '0.00'){
                                            
                                            $f4 = $m_m_x['project_activity'];
                                        }
                                    }
                                }
                            }
                                                       

                            $max_total = $max_total + $f + $f2;

                            $_subject_wise_total_marks2 = $f + $f1 + $f2 + $f3;

                            //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                    
                            $query_max_marks= $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->row_array();
                                               
                        if($e['exam_type'] == 1){ ?>
                            
                            <?php if(!empty($f) && floatval($f) != 0){ ?> 
                            
                            <td style="text-align: center;"><?php echo floatval($f); ?></td>

                            <?php }

                            if(!empty($f2) && floatval($f2) != 0){ ?>
                            
                            <td style="text-align: center;"><?php echo floatval($f2); ?></td>
                            
                            <?php }

                            if(!empty($f3) && floatval($f3) != 0){ ?>
                            
                            <td style="text-align: center;"><?php echo floatval($f3); ?></td>

                            <?php }

                            if(!empty($f1) && floatval($f1) != 0){ ?>

                            <td style="text-align: center;"><?php echo floatval($f1); ?></td>
                            
                            <?php } ?>

                            <td style="text-align: center;background-color:#dd4f4f;">
                                
                                <?php echo $_subject_wise_total_marks2;

                                $maxMarklList2[] = $_subject_wise_total_marks2; ?>
                                    
                            </td>
                            <td style="background-color:#f4b084;text-align:center;padding:2px 2px;">
                                <?php $me_percent2 = 100;

                                foreach ($grade_data_set as  $gr) {
                                                    
                                    if($gr['mark_from'] >= $me_percent2 && $gr['mark_upto'] <= $me_percent2){
                                                        
                                        echo $gr['name'];
                                    }
                                }

                                ?>
                            </td>
                            <td style="background-color:#ffe699;text-align:center;padding:2px 2px;">

                                <?php

                                foreach ($grade_data_set as  $gr) {
                                                    
                                    if($gr['mark_from'] >= $me_percent2 && $gr['mark_upto'] <= $me_percent2){
                                                        
                                        echo (int)$gr['point'];
                                    }
                                }

                                ?>
                            </td>
                            <td style="background-color:#a9d08e;text-align:center;padding:2px 2px;">
                                <?php echo $me_percent2; ?>
                            </td>
                        
                        <?php }else{ ?>

                            <td style="text-align:center;">

                                <?php
                                 
                                if ($class_number['class_number'] == 3 || $class_number['class_number'] == 4 || $class_number['class_number'] == 5) {

                                    echo $mavg2 = array_sum($maxMarklList2);

                                }else{
                                    
                                    echo $mavg2 = array_sum($maxMarklList2) / count($maxMarklList2);
                                } 
                                
                                ?>
                            
                            </td>

                            <?php if($class_number['class_number'] < 6){ ?>

                            <td style="text-align:center;">
                                <?php echo floatval($f4); ?>
                            </td>
                            
                            <?php } ?>
                            
                            <td style="text-align:center;">
                                <?php echo $_subject_wise_total_marks2; ?>
                            </td>
                            
                            <td style="text-align:center;background-color:#dd4f4f;">
                                <?php 

                                if($class_number['class_number'] > 5){

                                    $f4 = 0;
                                }

                                echo $mavg2 + $_subject_wise_total_marks2 + floatval($f4);

                                $term2_total[] = $mavg2; 
                                $term2_total[] = $_subject_wise_total_marks2; ?>
                            </td>

                            <td style="background-color:#f4b084;text-align:center;padding:2px 5px;">
                                <?php

                                foreach ($grade_data_set as  $gr) {
                                                    
                                    if($gr['mark_from'] >= $me_percent2 && $gr['mark_upto'] <= $me_percent2){
                                                        
                                        echo $gr['name'];
                                    }
                                }

                                ?>
                            </td>
                            <td style="background-color:#ffe699;text-align:center;padding:2px 5px;">
                                <?php

                                foreach ($grade_data_set as  $gr) {
                                                    
                                    if($gr['mark_from'] >= $me_percent2 && $gr['mark_upto'] <= $me_percent2){
                                                        
                                        echo (int)$gr['point'];
                                    }
                                }

                                ?>
                            </td>
                            <td style="background-color:#a9d08e;text-align:center;padding:2px 5px;">
                                <?php echo $me_percent2; ?>
                            </td>

                        <?php } } ?>
                        
                </tr>
                    
                <!-- MAIN SUBJECT -->

                <?php $g_total2 = $exam_wise_total2 = 0;

                    $basicExmList2 = $basicAvgList2 = $mainExmpaList2 = $basicMExmList2 = $basicExmTotalList2 = $avgListT2 = $totalListT2 = $TTListT2 = array();

                    $exam_group_id = $exam_group_id_id;

                    $exam_wise_percent_list3 = $exam_wise_percent_list4 = array();

                    foreach ($subjects as $s) {

                        $is_available2 = matchByName($subjectLists,$s['name']);

                        if($is_available2 == 0){ ?>

                            <tr>
                                        
                                <th style="padding:2px 2px;"><?php echo $s['name'] ?></th>
                                        
                                <?php

                                foreach ($basic_exams as $ex) { 

                                    if($ex['exam_type'] == 1){

                                        $x2 = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                        $x_m2 = $this->db->query($x2);

                                        $x_m_result2 =  $x_m2->row_array();
                                        
                                        $exam_group_class_batch_exam_students_id2 = $x_m_result2['id'];

                                        $y2 = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                        $y_m2 = $this->db->query($y2);

                                        $y_m_result2 = $y_m2->row_array();

                                        $be_wise_totalmarks2 = $y_m_result2['max_marks'] + $y_m_result2['project_marks'] + $y_m_result2['practical_marks'] + $y_m_result2['written_marks'];

                                        $exam_group_class_batch_exam_subjects_id2 = $y_m_result2['id'];

                                        $q_ob_marks2 = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id2' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id2' ";
                                                            
                                        $ob_marks2 = $this->db->query($q_ob_marks2);

                                        $ob_mark2  =  $ob_marks2->row_array();

                                        $q_max_marks2 = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
                    
                                        $query_max_marks2 = $this->db->query($q_max_marks2);

                                        $max_marks2 =  $query_max_marks2->row_array();
                                                            
                                        if($ob_mark2['attendence'] == "absent"){
                                                    
                                            $get_marks2 = "AB";
                                                
                                        }else{ 
                                                              
                                            $get_marks2 = formatTwoDigits(floatval($ob_mark2['get_marks']));
                                                                
                                        }

                                        $subject_wise_total2 = floatval($ob_mark2['get_marks']) + floatval($ob_mark2['practical_marks']) + floatval($ob_mark2['project_marks']) + floatval($ob_mark2['written_marks']);

                                        $basicExmList2[]  = $subject_wise_total2; ?>

                                        <td style="text-align: center;"><?php echo $get_marks2; ?></td>

                                        <?php

                                        if(!empty($ob_mark2['project_marks']) && floatval($ob_mark2['project_marks']) != 0){ ?>
                                        
                                        <td style="text-align:center;">

                                            <?php echo formatTwoDigits(floatval($ob_mark2['project_marks'])); ?>
                                                
                                        </td>

                                        <?php }

                                        if(!empty($ob_mark2['written_marks']) && floatval($ob_mark2['written_marks']) != 0){ ?>

                                        <td style="text-align:center;">
                                            <?php echo formatTwoDigits(floatval($ob_mark2['written_marks'])); ?>
                                        </td>
                                        
                                        <?php }

                                        if(!empty($ob_mark2['practical_marks']) && floatval($ob_mark2['practical_marks']) != 0){ ?>

                                        <td style="text-align:center;">
                                            <?php echo formatTwoDigits(floatval($ob_mark2['practical_marks'])); ?>
                                        </td>
                                        
                                        <?php } ?>

                                        <td style="text-align:center;background-color: #dd4f4f;">
                                            
                                            <?php echo formatTwoDigits( $subject_wise_total2 ); 

                                            $basicExmTotalList2[] = formatTwoDigits( $subject_wise_total2 );

                                            ?>
                                        
                                        </td>
                                        <td style="text-align:center;background-color:#f4b084;">
                                            
                                            <?php 

                                            if($ob_mark2['attendence'] != "absent"){

                                                $per_marks2 = get_percentage($be_wise_totalmarks2,$subject_wise_total2);

                                                if($per_marks2 != 0){

                                                    $exam_wise_percent_list3[$ex['id']][] = $per_marks2;
                                                }

                                                foreach ($grade_data_set as  $gr) {
                                                                    
                                                    if($gr['mark_from'] >= $per_marks2 && $gr['mark_upto'] <= $per_marks2){
                                                                        
                                                        echo $gr['name'];
                                                    }
                                                
                                                }

                                            }else{

                                                echo "AB";

                                                $exam_wise_percent_list3[$ex['id']][] = "AB";
                                            
                                            } ?>

                                        </td>
                                        <td style="text-align:center;background-color:#ffe699;">
                                            <?php 

                                            foreach ($grade_data_set as  $gr) {
                                                                
                                                if($gr['mark_from'] >= $per_marks2 && $gr['mark_upto'] <= $per_marks2){
                                                                    
                                                    echo (int)$gr['point'];
                                                }
                                            
                                            } ?>
                                        </td>
                                        <td style="text-align:center;background-color:#a9d08e;">
                                            <?php echo $per_marks2; ?>
                                        </td>

                                        <?php 

                                    }else{

                                        $x2 = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$ex['id']."' ";

                                        $x_m2 = $this->db->query($x2);

                                        $x_m_result2 =  $x_m2->row_array();
                                        $exam_group_class_batch_exam_students_id2 = $x_m_result2['id'];

                                        $y2 = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                        $y_m2 = $this->db->query($y2);

                                        $y_m_result2 = $y_m2->row_array();

                                        $mexam_wise_totalmarks2 = $y_m_result2['max_marks'] + $y_m_result2['project_marks'] + $y_m_result2['practical_marks'] + $y_m_result2['written_marks'];

                                        $exam_group_class_batch_exam_subjects_id2 = $y_m_result2['id'];

                                        $q_ob_marks2 = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id2' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id2' ";
                                                            
                                        $ob_marks2 = $this->db->query($q_ob_marks2);

                                        $ob_mark2  =  $ob_marks2->row_array();

                                        $q_max_marks2 = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
                    
                                        $query_max_marks2 = $this->db->query($q_max_marks2);

                                        $max_marks2 =  $query_max_marks2->row_array();

                                        $mm2 = $max_marks2['max_marks'] + $mm2  + $max_marks2['practical_marks'];
                                                
                                        $sub_mm2 = $max_marks2['max_marks'] + $sub_mm2  + $max_marks2['practical_marks'];

                                        $subject_wise_total2 = floatval($ob_mark2['get_marks']) + floatval($ob_mark2['practical_marks']) + floatval($ob_mark2['project_marks']) + floatval($ob_mark2['written_marks']);
                                                            
                                        ?>

                                        <td style="text-align:center;">
                                        
                                            <?php

                                            $me_avg_sum_2 = array_sum($basicExmList2);

                                            $calcv2 = $me_avg_sum_2 / count($basicExmList2);

                                            $avg2 = number_format($calcv2,2); 
                                            
                                            //$basicAvgList2[] = $avg2;

                                            $avgListT2[$s['name']] = $avg2;


                                            if ($class_number['class_number'] == 3 || $class_number['class_number'] == 4 || $class_number['class_number'] == 5) {

                                                echo $me_avg_sum_2;
                                                $basicAvgList2[] = $me_avg_sum_2;
                                            
                                            }else{

                                                echo $avg2;
                                                $basicAvgList2[] = $avg2;
                                                
                                            } ?>
                                    
                                        </td>
                                        
                                        <?php if($class_number['class_number'] < 6){ ?>
                                        
                                        <td style="text-align:center;">
                                            <?php echo $project_activity_marks2 = formatTwoDigits( floatval($ob_mark2['project_activity_marks']) );

                                            $mainExmpaList2[] = $project_activity_marks2;  ?>
                                        </td>
                                        
                                        <?php } ?>

                                        <td style="text-align:center;">
                                        
                                            <?php echo $subject_wise_total21 = formatTwoDigits($subject_wise_total2); 

                                            $basicMExmList2[] = $subject_wise_total21;

                                            $totalListT2[$s['name']] = $subject_wise_total21; ?>
                                    
                                        </td>
                                    
                                        <td style="text-align:center;background-color:#dd4f4f;">
                                        
                                            <?php 

                                            if ($class_number['class_number'] == 3 || $class_number['class_number'] == 4 || $class_number['class_number'] == 5) {

                                                echo $me_avg_sum_2 + formatTwoDigits($subject_wise_total21) + $project_activity_marks2;

                                            }else{

                                                echo $avg2 + formatTwoDigits($subject_wise_total21) + $project_activity_marks2;
                                            }

                                            

                                            $basicExmTotalList2[] = $avg2 + formatTwoDigits($subject_wise_total21);

                                            $TTListT2[$s['name']] = $avg2 + formatTwoDigits($subject_wise_total21); ?>
                                    
                                        </td>

                                        <td style="background-color:#f4b084;text-align:center;padding:2px 5px;">
                                            
                                            <?php //echo $mainExamWiseTotalMark;

                                            if($ob_mark['attendence'] != "absent"){

                                                $per_marks2 = get_percentage($mexam_wise_totalmarks2,$subject_wise_total21);

                                                if($per_marks2 != 0){

                                                    $exam_wise_percent_list4[$ex['id']][] = $per_marks2;
                                                }

                                                foreach ($grade_data_set as  $gr) {
                                                                    
                                                    if($gr['mark_from'] >= $per_marks2 && $gr['mark_upto'] <= $per_marks2){
                                                                        
                                                        echo $gr['name'];
                                                    }
                                                
                                                }

                                            }else{

                                                $exam_wise_percent_list4[$ex['id']][] = "AB";

                                            } ?>

                                        </td>
                                        <td style="background-color:#ffe699;text-align:center;padding:2px 5px;">
                                            
                                            <?php 
                                            
                                            foreach ($grade_data_set as  $gr) {
                                                                
                                                if($gr['mark_from'] >= $per_marks2 && $gr['mark_upto'] <= $per_marks2){
                                                                    
                                                    echo (int)$gr['point'];
                                                }
                                            
                                            } ?>
                                        
                                        </td>
                                        <td style="background-color:#a9d08e;text-align:center;padding:2px 5px;">
                                            <?php echo $per_marks2; ?> 
                                        </td>

                                        <?php $basicExmList2 = array();
                                    
                                    } 

                                } ?>
                                         
                            </tr>

                            <?php 
                        }  
                    
                    } 

                ?>

                <!-- MAIN SUBJECT -->

                <!-- TOTAL -->

                <tr style="background-color:#9bc2e6">

                    <th style="padding:2px 2px;text-align:center;">TOTAL</th>
                            
                    <?php $gtt_max_marks2 = 0;

                    $r_subject_th_totals = $r_subject_pr_totals = $r_subject_wr_totals = $r_subject_or_totals = array();

                    $rme_subjectMaxTotalmarks = $rme_subject_MaxTotalmarks = $rme_subject_MaxTotalmarks2 = array();

                    foreach ($basic_exams as  $exa) { 
                                    
                        $r_sub_wise_total = 0; $exam_subjects_total_marks = 0;

                        if($exa['exam_type'] == 1){
                                
                            foreach ($subjects as $sub) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result = $x_m->row_array();
                                                
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();


                                $rme_subjectMaxTotalmarks[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];

                                $rme_subject_MaxTotalmarks2[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                                    
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark =  $ob_marks->row_array();

                                if($y_m_result['add_to_result'] == 1){

                                    $r_subject_th_totals[] = $ob_mark['get_marks'];
                                    $r_subject_pr_totals[] = $ob_mark['project_marks'];
                                    $r_subject_wr_totals[] = $ob_mark['written_marks'];
                                    $r_subject_or_totals[] = $ob_mark['practical_marks'];
                                }
                                         
                            } ?>

                            <?php if(array_sum($r_subject_th_totals) != 0){ ?>
                            
                            <td style="text-align:center;" name="TH">
                                <?php echo array_sum($r_subject_th_totals); ?>
                            </td>
                            
                            <?php }

                            if(array_sum($r_subject_pr_totals) != 0){ ?>

                            <td style="text-align:center;" name="PR">
                                <?php echo array_sum($r_subject_pr_totals); ?>
                            </td>
                            
                            <?php }

                            if(array_sum($r_subject_wr_totals) != 0){ ?>

                            <td style="text-align:center;" name="WR">
                                <?php echo array_sum($r_subject_wr_totals); ?>
                            </td>
                            
                            <?php }

                            if(array_sum($r_subject_or_totals) != 0){ ?>
                            
                            <td style="text-align:center;" name="OR">
                                <?php echo array_sum($r_subject_or_totals); ?>
                            </td>
                            
                            <?php } ?>

                            <td style="text-align:center;background-color:#9bc2e6;" name="TT">
                                
                                <?php echo $r_g_th_pr_wr_or = array_sum($r_subject_th_totals) + array_sum($r_subject_pr_totals) + array_sum($r_subject_wr_totals) + array_sum($r_subject_or_totals); ?>
            
                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="GD">
                                
                                <?php #echo array_sum($rme_subjectMaxTotalmarks);

                                $r_gper_marks = get_percentage(array_sum($rme_subjectMaxTotalmarks),$r_g_th_pr_wr_or);

                                    foreach ($grade_data_set as  $gr) {
                                                                        
                                        if($gr['mark_from'] >= $r_gper_marks && $gr['mark_upto'] <= $r_gper_marks){
                                                                            
                                            echo $gr['name'];
                                        }
                                                    
                                    } 

                                ?>

                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="GP">
                                        
                                <?php 

                                    foreach ($grade_data_set as  $gr) {
                                                                        
                                        if($gr['mark_from'] >= $r_gper_marks && $gr['mark_upto'] <= $r_gper_marks){
                                                                            
                                            echo (int)$gr['point'];
                                        }
                                                    
                                    } 

                                ?>

                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="%">
                                <?php echo $r_gper_marks; ?>
                            </td>

                            <?php
                        
                        }else{

                            foreach ($subjects as $sub) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result = $x_m->row_array();
                                                
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();


                                $rme_subject_MaxTotalmarks[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                                    
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark =  $ob_marks->row_array();
                                         
                            }

                            ?>

                            <td style="text-align:center;">
                                <?php echo array_sum($basicAvgList2); ?>
                            </td>
                            
                            <?php if($class_number['class_number'] < 6){ ?>
                            
                            <td style="text-align:center;">
                                <?php echo array_sum( $mainExmpaList2 ); ?>
                            </td>
                            
                            <?php } ?>

                            <td style="text-align:center;">
                                <?php echo array_sum($basicMExmList2); ?>
                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="TT">
                                <?php echo $gtotal = array_sum($basicAvgList2) + array_sum($basicMExmList2) + array_sum( $mainExmpaList2 ); ?>
                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="GD">
                                <?php $term2_max_marks = array_sum($term2_total) * count($subjects);

                                $gtt_max_marks2 = $rme_subject_MaxTotalmarks;

                                //echo $gtotal.'/'.array_sum($rme_subject_MaxTotalmarks);

                                $per_marks_12 = get_percentage($term2_max_marks,$gtotal);

                                foreach ($grade_data_set as  $gr) {
                                                                        
                                    if($gr['mark_from'] >= $per_marks_12 && $gr['mark_upto'] <= $per_marks_12){
                                                                            
                                        echo $gr['name'];
                                    }
                                                    
                                } ?>

                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="GP">
                                
                                <?php 

                                foreach ($grade_data_set as  $gr) {
                                                                        
                                    if($gr['mark_from'] >= $per_marks_12 && $gr['mark_upto'] <= $per_marks_12){
                                                                            
                                        echo (int)$gr['point'];
                                    }
                                                    
                                } ?>

                            </td>
                            <td style="text-align:center;background-color:#9bc2e6;" name="%">
                                <?php echo $per_marks_12; ?>
                            </td>
                                      
                            <?php 

                        } 

                        $r_subject_th_totals = $r_subject_pr_totals = $r_subject_wr_totals = $r_subject_or_totals = array(); //$rme_subjectMaxTotalmarks = array();
                    } ?>

                </tr>

                <!-- TOTAL -->

                <!-- RESULT -->

                <tr style="background-color:#9bc2e6">

                    <th style="padding:2px 2px;text-align:center;">RESULT</th>
                            
                    <?php 

                    $r_subject_th_totals = $r_subject_pr_totals = $r_subject_wr_totals = $r_subject_or_totals = array();

                    $rme_subjectMaxTotalmarks = $rme_subject_MaxTotalmarks = array();

                    foreach ($basic_exams as  $exa) { 
                                    
                        $r_sub_wise_total = 0; $exam_subjects_total_marks = 0;


                        $exname = strtoupper(str_replace("-", " ", $exa['exam']));

                        $colspan2 = $result_col2[$exname];

                        if($exa['exam_type'] == 1){

                                
                            foreach ($subjects as $sub) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result = $x_m->row_array();
                                                
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();


                                $rme_subjectMaxTotalmarks[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                                    
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                $q_ob_marks = "SELECT * FROM exam_group_exam_results WHERE exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' AND exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark =  $ob_marks->row_array();

                                if($y_m_result['add_to_result'] == 1){

                                    $r_subject_th_totals[] = $ob_mark['get_marks'];
                                    $r_subject_pr_totals[] = $ob_mark['project_marks'];
                                    $r_subject_wr_totals[] = $ob_mark['written_marks'];
                                    $r_subject_or_totals[] = $ob_mark['practical_marks'];
                                }
                                         
                            } ?>

                            <?php $r_g_th_pr_wr_or = array_sum($r_subject_th_totals) + array_sum($r_subject_pr_totals) + array_sum($r_subject_wr_totals) + array_sum($r_subject_or_totals); ?>
            
                            </td>
                            <td colspan="<?php echo $colspan2; ?>" style="text-align:center;background-color:#9bc2e6;">
                                
                                <?php #echo array_sum($rme_subjectMaxTotalmarks);

                                #print_r($exam_wise_percent_list3);

                                $existing_keys3 = array();

                                foreach ($exam_wise_percent_list3 as $keys => $value3) {
                                    
                                    if($keys == $exa['id']){

                                        $existing_keys3 = $value3;
                                    }
                                }

                                #print_r($existing_keys);
                                $result_status3 = true;

                                foreach ($existing_keys3 as $per_exist3) {

                                    if($per_exist3 < $min_pass_percent || $per_exist3 == "AB"){

                                        $result_status3 = false;
                                        break;
                                    }
                                }

                                if ($result_status3) {

                                    echo "PASS";
                                
                                } else {
                                    
                                    echo "FAIL";
                                }

                                //$rgper_marks = get_percentage(array_sum($rme_subjectMaxTotalmarks),$r_g_th_pr_wr_or);

                                /*if($rgper_marks > $min_pass_percent){

                                    echo "PASS";
                                }else{
                                    echo "FAIL";
                                }*/ 

                                ?>

                            </td>

                            <?php
                        
                        }else{

                            foreach ($subjects as $sub) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result = $x_m->row_array();
                                                
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();


                                $rme_subject_MaxTotalmarks[] = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                                    
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark =  $ob_marks->row_array();
                                         
                            }

                            $gtotal = array_sum($basicAvgList2) + array_sum($basicMExmList2); ?>
                            
                            <td style="text-align:center;background-color:#9bc2e6;" colspan="<?php echo $class_number['class_number'] < 6 ? '7' : '6'; ?>">
                                <?php 

                                //echo $gtotal.'/'.array_sum($rme_subject_MaxTotalmarks);

                                //$_permarks12 = get_percentage(array_sum($rme_subject_MaxTotalmarks),$gtotal);

                                $existing_keys4 = array();

                                foreach ($exam_wise_percent_list4 as $zkey => $value4) {
                                    
                                    if($zkey == $exa['id']){

                                        $existing_keys4 = $value4;
                                    }
                                }

                                $result_status4 = true;

                                foreach ($existing_keys4 as $per_exist4) {

                                    if($per_exist4 < $min_pass_percent || $per_exist4 == "AB"){

                                        $result_status4 = false;
                                        break;
                                    }
                                }

                                if ($result_status4) {

                                    echo "PASS";
                                
                                } else {
                                    
                                    echo "FAIL";
                                }

                                /*if($_permarks12 > $min_pass_percent){
                                    echo "PASS";
                                }else{
                                    echo "FAIL";
                                }*/ 

                                ?>

                            </td>
                                      
                            <?php 

                        } 

                        $r_subject_th_totals = $r_subject_pr_totals = $r_subject_wr_totals = $r_subject_or_totals = array(); $rme_subjectMaxTotalmarks = array();
                    } ?>

                </tr>

                <!-- RESULT -->
                    
            </table>

            <!-- Second Block -->
            
            <div style="page-break-after:always;padding: 20px;">
                <small>
                    <span style="display: inline;">SE : Subject Enrichment Activity |</span>
                    <span style="display: inline;">HW : Class Work / Home Work |</span>
                    <span style="display: inline;">WT : Written Test |</span>
                    <span style="display: inline;">OR : Oral / Slip test</span>
                </small>
            </div>

            
            <!-- PAGE 1 END HERE -->


            <!-- PAGE 2 START HERE -->

            <table width="100%" cellpadding="0" border="1" cellspacing="0" style="border-collapse:collapse;">
            
                <tr>
                    <td style="background-color:#001c66;text-align:center;padding:2px 2px;font-weight:bold;font-size:10pt;color:white;">
                        SCHOLASTIC GRAPHICAL RECORD
                    </td>
                    <td style="background-color:#001c66;text-align:center;padding:2px 2px;font-weight:bold;font-size:10pt;color:white;">
                        COCURRICULAM / NON-SCHOLASCTIC RECORD
                    </td>
                    <td style="background-color:#001c66;text-align:center;padding:2px 2px;font-weight:bold;font-size:10pt;color:white;">
                        GRADE SCALE
                    </td>
                </tr>

                <tr>
                    <td style="text-align:center;padding:0px;font-weight:bold;">
                        
                        <?php #print_r($TTListT1); #print_r($TTListT2);

                            #print_r( $totalListT1 ); #print_r( $totalListT2 );

                            /* TT1 + TT2 */

                            $avg_TT1_TT2 = array();

                            foreach ($TTListT1 as $key => $value) {
                                
                                if (isset($TTListT2[$key])) {
                                    
                                    // Calculate average
                                    $average = ($value + $TTListT2[$key]) / 2;
                                    $avg_TT1_TT2[$key] = $average;
                                }
                            }

                            $TT_avg_List = array_values($avg_TT1_TT2);

                            //$t1t2_data = str_replace('"', "'", json_encode($subValueListT1t2));

                            /* TT1 + TT2 */

                            /* Term 1 + Term 2 */

                            $avg_T1_T2 = array();

                            foreach ($totalListT1 as $key => $value) {
                                
                                if (isset($totalListT2[$key])) {
                                    
                                    // Calculate average
                                    $average = ($value + $totalListT2[$key]) / 2;
                                    $avg_T1_T2[$key] = $average;
                                }
                            }

                            $subjectListT1T2  = array_keys($avg_T1_T2);
                            $subValueListT1t2 = array_values($avg_T1_T2);

                            $t1t2_data = str_replace('"', "'", json_encode($subValueListT1t2));

                            #print_r( $t1t2_data );

                            /* Term 1 + Term 2 */
                            
                            #print_r($avgListT1);#print_r($avgListT2);

                            $averageArray = array();

                            foreach ($avgListT1 as $key => $value) {
                                
                                if (isset($avgListT2[$key])) {
                                    
                                    // Calculate average
                                    $average = ($value + $avgListT2[$key]) / 2;
                                    $averageArray[$key] = $average;
                                }
                            }

                            $averageSubList      = array_keys($averageArray);
                            $averageSubValueList = array_values($averageArray);

                            $subjectNameList  = array_values($averageSubList);
                            $subjectValueList = array_values($averageSubValueList);

                            $jsonSubjectNames = json_encode($subjectNameList);

                            // Convert double quotes to single quotes
                            $jsonSubjectList = str_replace('"', "'", $jsonSubjectNames);

                            /**/

                        ?>

                        <img src="https://quickchart.io/chart?c={type:'bar',data:{labels:<?php echo $jsonSubjectList; ?>, datasets:[{label:'FAs',data:<?php echo json_encode($subjectValueList); ?>},{label:'SAs',data:<?php echo $t1t2_data; ?>},{label:'TOTAL',data:<?php echo json_encode($TT_avg_List); ?>}]}}" height="180" />

                    </td>
                    <td style="text-align:center;padding:0px;font-weight:bold;">
                        
                        <!-- COCURRICULAM / BEHAVIOURS PERFORMANCE -->

                        <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                            <tr style="background-color:#9bc2e6;">
                                    
                                <th width="160px" style="padding:2px 2px;">SUBJECT NAME</th>

                                <?php
                                    
                                $g_total = 0; $max_total = 0;

                                foreach ($exams as  $e) {

                                    if($e['exam_type'] == 2){

                                    $colspan = 3;
                                           
                                    $q_max_marks = "SELECT subjects.*, results.is_available 
                                                    FROM exam_group_class_batch_exam_subjects AS subjects
                                                    JOIN exam_group_exam_results AS results 
                                                    ON subjects.id = results.exam_group_class_batch_exam_subject_id
                                                    WHERE subjects.exam_group_class_batch_exams_id = '".$e["id"]."'";

                                    $query_max_marks = $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->result_array();

                                    $v = 0; $v1 = 0; $v2 = 0;
                                                            
                                    foreach ($max_marks as  $m_m_x) {
                                                
                                        if($m_m_x['max_marks'] != '0.00'){
                                            $v = $m_m_x['max_marks'];
                                        }
                                            
                                        if($m_m_x['practical_marks'] != '0.00'){
                                            $v1 = $m_m_x['practical_marks'];
                                        }

                                        if($m_m_x['project_marks'] != '0.00'){
                                            $v2 = $m_m_x['project_marks'];
                                        }
                                    }

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
                    
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();

                                    if(floatval($v1) == 0){

                                        $colspan = 3;
                                    }

                                ?>
                                        
                                <th colspan="<?php echo $colspan; ?>" style="text-align:center;padding:2px 2px;">

                                    <?php echo strtoupper($e['exam']); ?> 
                                
                                </th>
                                        
                                <?php } } ?>

                                <th>TOTAL</th>
                                <th>GRADE</th>
                                  
                            </tr>

                            <tr style="background-color:#9bc2e6">

                                <?php 
                                
                                foreach ($exams as  $e) {

                                    if($e['exam_type'] == 2){
                                           
                                    $q_max_marks = "SELECT subjects.*, results.is_available 
                                                    FROM exam_group_class_batch_exam_subjects AS subjects
                                                    JOIN exam_group_exam_results AS results 
                                                    ON subjects.id = results.exam_group_class_batch_exam_subject_id
                                                    WHERE subjects.exam_group_class_batch_exams_id = '".$e["id"]."'";

                                    $query_max_marks = $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->result_array();

                                    $v = 0; $v1 = 0; $v2 = 0;
                                                            
                                    foreach ($max_marks as  $m_m_x) {
                                                
                                        if($m_m_x['max_marks'] != '0.00'){
                                            $v = $m_m_x['max_marks'];
                                        }
                                            
                                        if($m_m_x['practical_marks'] != '0.00'){
                                            $v1 = $m_m_x['practical_marks'];
                                        }

                                        if($m_m_x['project_marks'] != '0.00'){
                                            $v2 = $m_m_x['project_marks'];
                                        }
                                    }

                                            
                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
                    
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();

                                ?>
                                        
                                <?php } } ?>

                                  
                            </tr>
                        
                            <?php if($template->full_grade_marksheet == '0'){ ?>

                            <tr style="background-color: #9bc2e6" >
                                
                                <th style="padding:2px 2px;text-align:center;">MARKS</th>

                                <?php } 

                                foreach ($exams as  $e) {

                                    if($e['exam_type'] == 2){
                                            
                                    $f = $f1 = $f2 = 0;

                                    $_subject_wise_total_marks = 0;


                                    foreach ($nonscholastics as $s_for_total) {

                                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' and subject_id = ".$s_for_total['id'];
                            
                                        $query_max_marks = $this->db->query($q_max_marks);

                                        $max_marks =  $query_max_marks->result_array();

                                        foreach ($max_marks as  $m_m_x) {
                                                                        
                                            if($m_m_x['max_marks'] != '0.00'){
                                                
                                                $f = $m_m_x['max_marks'];
                                            }
                                            
                                            if($m_m_x['practical_marks'] != '0.00'){
                                                
                                                $f1 = $m_m_x['practical_marks'];
                                            }
                                                                        
                                            if($m_m_x['project_marks'] != '0.00'){
                                                
                                                $f2 = $m_m_x['project_marks'];
                                            }
                                        }
                                    }
                                                               

                                    $max_total = $max_total + $f + $f2;

                                    $_subject_wise_total_marks = $f + $f2;

                                    //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                            
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();
                                                       
                                if($template->full_grade_marksheet == '0'){ ?>
                                            
                                <td style="text-align:center;" colspan="3">
                                                                    
                                    <?php floatval($f); ?>
                                                                             
                                    <?php if( floatval($f2) != 0){ floatval($f2); } ?>
                                                                             
                                    
                                    <?php echo $_subject_wise_total_marks; ?>
                                        
                                </td>
                                
                                <?php } } } ?>

                                <td style="text-align:center;">
                                    
                                    <?php echo $max_total; ?>
                            
                                </td>
                                
                                <td style="text-align:center;"></td>
                                
                            </tr>

                            <!-- MAIN SUBJECTS -->
         
                            <?php $nonscholastics_subject_counter = 0; $g_total = 0; $mm = 0; $exam_wise_total = 0; $exam_wise_total_marks = 0; $examWiseNumber = 0; $exam_count = 0; $total_average = 0; $exam_list = array();

                                $exam_group_id = $exam_group_id_id;

                                foreach ($nonscholastics as $s) {

                                    if ($s['add_to_result'] == 0) {

                                    $is_available = matchByName($subjectLists,$s['name']);
                                        
                                    $sub_mm = $subject_wise_total = 0;

                                    if($is_available == 0){
                                    
                                        $nonscholastics_subject_counter++; 

                                    ?>

                                    <tr>
                                            
                                        <th style="padding:2px 2px;"><?php echo $s['name'] ?></th>
                                            
                                        <?php foreach ($exams as  $ex) {

                                        if($ex['exam_type'] == 2){

                                            $exam_count++; 

                                            $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                            $x_m = $this->db->query($x);

                                            $x_m_result =  $x_m->row_array();
                                            $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                            $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                            $y_m = $this->db->query($y);

                                            $y_m_result = $y_m->row_array();
                                            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."'  Limit 1";
                            
                                            $query_max_marks = $this->db->query($q_max_marks);

                                            $max_marks =  $query_max_marks->row_array();

                                            $examWiseNumber = $examWiseNumber + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                            //total marks

                                            $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                            
                                            $ob_marks = $this->db->query($q_ob_marks);

                                            $ob_mark  =  $ob_marks->row_array();

                                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
                    
                                            $query_max_marks = $this->db->query($q_max_marks);

                                            $max_marks =  $query_max_marks->row_array();

                                            $mm = $max_marks['max_marks'] + $mm  + $max_marks['practical_marks'];
                                                
                                            $sub_mm = $max_marks['max_marks'] + $sub_mm  + $max_marks['practical_marks'];
                                                            
                                            
                                                
                                                if($ob_mark['attendence'] == "absent"){
                                                    
                                                    echo "AB";
                                                
                                                }else{ ?>
                                                              
                                                <lable style="text-align: left;float: left;width:50px !important;display: inline-block;" >
                                                                     
                                                <?php 

                                                    if($template->full_grade_marksheet == '1'){

                                                        $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                                        
                                                        foreach ($grade_data_set as  $gr) {
                                                            
                                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                
                                                                $gr['name'];
                                                            }
                                                        } 

                                                    }else{
                                                        
                                                        if(floatval($ob_mark['get_marks']) != 0 ){

                                                            formatTwoDigits(floatval($ob_mark['get_marks']));
                                                        }

                                                    }  

                                                ?>
                                                                      
                                                </lable>
                                                                
                                                <?php }

                                                $subject_wise_total = floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);

                                                $exam_list[] = $subject_wise_total;

                                                $g_total = $g_total + $subject_wise_total;

                                                $exam_wise_total += $subject_wise_total;

                                                if ($s['add_to_result'] == 0) {

                                                    $exam_wise_total_marks = $exam_wise_total_marks + $subject_wise_total;

                                                }
                                                            
                                            ?>
                                                            
                                        
                                        <?php if(floatval($ob_mark['practical_marks']) != 0 ){ ?>

                                            
                                            <?php 

                                            if(floatval($ob_mark['practical_marks']) != 0 ){

                                                if($template->full_grade_marksheet == '1'){

                                                    $per_mark = $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                                            
                                                    foreach ($grade_data_set as  $gr) {
                                                                
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                            $gr['name'];
                                                        }
                                                    } 

                                                }else{

                                                    formatTwoDigits(floatval($ob_mark['practical_marks']));
                                                }
                                            
                                            } 

                                            ?>


                                        <?php } ?>
                                        

                                            <?php

                                            if( floatval($ob_mark['project_marks']) != 0){ ?>
                                                    
                                                <lable style="width:50px !important;display:inline-block;" >  
                                                
                                                <?php 

                                                    if($ob_mark['project_marks'] != NUll  && floatval($ob_mark['project_marks'] ) != 0 ){

                                                        $p_mark = $ob_mark['project_marks'];
                                                                       
                                                        if($template->full_grade_marksheet == '1'){

                                                            $per_mark = $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                            foreach ($grade_data_set as  $gr) {
                                                                
                                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                                    $gr['name'];
                                                                }
                                                            } 

                                                        }else{
                                                            
                                                            formatTwoDigits(floatval($ob_mark['project_marks']));
                                                        }
                                                ?>
                                                
                                                <?php

                                                    }else{
                                                        
                                                        $p_mark = 0;
                                                        
                                                        echo "";
                                                    }
                                                
                                                ?>
                                                                       
                                                </lable>
                                                
                                            <?php } ?>
                                            
                                        <td style="text-align:center;" colspan="3">
                                            
                                            <?php echo formatTwoDigits($subject_wise_total); ?>
                                        
                                        </td>

                                        <?php } } ?>
                                        
                                        
                                        <td style="text-align:center;">

                                            <?php //echo $class_number['class_number'].'.00';
                                    
                                                if ($class_number['class_number'] > 6) {
                                                    
                                                    $sum = array_sum($exam_list);
                                                    $count = count($exam_list);

                                                    echo $average = $sum / $count;

                                                    $total_average = $total_average + $average;
                                                
                                                } else {

                                                    echo formatTwoDigits($exam_wise_total);
                                                }
                                            
                                            ?>

                                        </td>

                                        <td style="text-align: center;" >
                                        
                                            <?php
                                                    
                                                $gr_match_value = ($subject_wise_total / $sub_mm) * 100;
                                                
                                                foreach ($grade_data_set as  $gr) {
                                                    
                                                    if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value ){
                                                        
                                                        echo $gr['name'];
                                                    }
                                                } 
                                            ?>
                                        
                                        </td>
                                             
                                    </tr>

                                    <?php $exam_wise_total = 0; $examWiseNumber = 0; $exam_count = 0; $exam_list = []; ?>

                                    <?php } ?>

                            <?php } } ?>

                            <!-- MAIN SUBJECTS -->

                            <!-- GRAND TOTAL -->
                                
                            <tr style="background-color: #9bc2e6" >

                                <th style="padding:2px 2px;text-align:center;">TOTAL</th>
                                    
                                    <?php $subjects_total_marks = 0;

                                    foreach ($exams as  $exa) { 

                                        if($exa['exam_type'] == 2){
                                            
                                        $sub_wise_total = 0; $sub_wise_prec_total = 0; $sub_wise_proj_total = 0; $exam_subjects_total_marks = 0; $over_all_max_marks = 0;
                                        
                                        $t_l = 0; $percentage = 0;

                                        foreach ($nonscholastics as $sub) {

                                            if ($sub['add_to_result'] == 0) {

                                                $is_available = matchByName($subjectLists,$sub['name']);

                                                if($is_available == 0){

                                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                                
                                                    $query_max_marks = $this->db->query($q_max_marks);

                                                    $max_marks =  $query_max_marks->row_array();


                                                    $subjects_total_marks += $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                                    $t_l           += $max_marks['max_marks'];
                                                    $t_l_practical += $max_marks['practical_marks'];
                                                    $t_l_project   += $max_marks['project_marks'];

                                                    $over_all_max_marks = $t_l + $t_l_project + $t_l_practical;

                                                    $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                                    $x_m = $this->db->query($x);

                                                    $x_m_result = $x_m->row_array();
                                                        
                                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                                    $y_m = $this->db->query($y);

                                                    $y_m_result =  $y_m->row_array();
                                                            
                                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                            
                                                    $ob_marks = $this->db->query($q_ob_marks);

                                                    $ob_mark =  $ob_marks->row_array();

                                                    $exam_subjects_total_marks = $exam_subjects_total_marks + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'];
                                                
                                                    if($ob_mark['attendence'] == "absent"){
                                                                
                                                        echo "A";
                                                            
                                                    }else{ 
                                                                               
                                                        $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'];

                                                        // subject wise grand total

                                                        $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                        $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                                    }

                                                }
                                        
                                            } 
                                        }

                                    ?>
                                    
                                    <td style="text-align: right; padding-right: 10px;" colspan="3">
                                        
                                        <?php 

                                            echo $exam_subjects_total_marks;
                                            
                                            $percentage = get_percentage($exam_subjects_total_marks,$sub_wise_total);

                                        ?>

                                    </td>
                                              
                                    <?php } } ?>
                                    
                                    <td style="text-align:center;">

                                        <?php 

                                         $g_total_max_marks = $max_total * $nonscholastics_subject_counter;

                                        echo formatTwoDigits($exam_wise_total_marks) .'/'. $g_total_max_marks; ?>

                                    </td>
                                    <td>
                                        <?php $percen_tage =  get_percentage($g_total_max_marks,$exam_wise_total_marks);

                                            foreach ($grade_data_set as  $gr) {
                                            
                                                if($gr['mark_from'] >= $percen_tage && $gr['mark_upto'] <= $percen_tage ){
                                                            
                                                    echo $gr['name'];
                                                }
                                            }
                                        ?>
                                    </td>

                            </tr>

                            <!-- GRAND TOTAL -->

                        </table>

                        <!-- COCURRICULAM / BEHAVIOURS PERFORMANCE -->

                    </td>
                    <td style="text-align:center;padding:0px;font-weight:bold;">
                        
                        <!-- GRADING SCALE -->
                        
                        <table width="100%" cellpadding="1" border="1" cellspacing="1" style="border-collapse:collapse;font-size:9pt;">
                            
                            <tr style="background-color:#9bc2e6;">
                                <th style="padding:2px 2px;text-align:center;">GRADE NAME</th>
                                <th style="padding:2px 2px;text-align:center;">PERCENT FROM / UPTO</th>
                                <th style="padding:2px 2px;text-align:center;">GRADE POINT</th>
                            </tr>
                            
                            <?php foreach ($grade_data_set as $key => $gr) { ?>
                                
                            <tr>
                                <td style="padding:2px 2px;text-align:center;"><?php echo $gr['name']; ?></td>
                                <td style="padding:2px 2px;text-align:center;">
                                    <?php echo $gr['mark_upto'] . '-' . $gr['mark_from']; ?>
                                </td>
                                <td style="padding:2px 2px;text-align:center;"><?php echo (int)$gr['point']; ?></td>
                            </tr>
                            
                            <?php } ?>
                        
                        </table>
                        
                        <!-- GRADING SCALE -->

                    </td>
                </tr>

            </table>

            <!-- NON SCHOLASCTIC RECORD -->

            <table width="100%" cellspacing="1" cellpadding="1" border="0" style="border-collapse:collapse;border:1px solid black;margin-top:5px;">
            
                <tr style="margin-top:0px">
                    
                    <td style="text-align:center;background-color:#001c66;padding-top:1px;padding-bottom:1px;">
                        <h3 style="color:#fff;text-align:center;font-size:12pt;text-transform:uppercase;">
                            Evaluation Subjects
                        </h3>
                    </td>

                </tr>

            </table>

            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                <tr style="background-color:#9bc2e6">
                            
                    <th width="160px" style="padding:2px 2px;">SUBJECT NAME</th>

                        <?php
                            
                        $g_total = 0; $max_total = 0; $no_of_exam = 0;

                        foreach ($exams as  $e) {

                            if($e['exam_type'] == 2){

                            $colspan = 6;
                                   
                            $q_max_marks = "SELECT subjects.*, results.is_available 
                                            FROM exam_group_class_batch_exam_subjects AS subjects
                                            JOIN exam_group_exam_results AS results 
                                            ON subjects.id = results.exam_group_class_batch_exam_subject_id
                                            WHERE subjects.exam_group_class_batch_exams_id = '".$e["id"]."'";

                            $query_max_marks = $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->result_array();

                            $v = 0; $v1 = 0; $v2 = 0;
                                                    
                            foreach ($max_marks as  $m_m_x) {
                                        
                                if($m_m_x['max_marks'] != '0.00'){
                                    $v = $m_m_x['max_marks'];
                                }
                                    
                                if($m_m_x['practical_marks'] != '0.00'){
                                    $v1 = $m_m_x['practical_marks'];
                                }

                                if($m_m_x['project_marks'] != '0.00'){
                                    $v2 = $m_m_x['project_marks'];
                                }
                            }

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                            $query_max_marks= $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->row_array(); ?>
                                
                        <th colspan="<?php echo $colspan; ?>" style="text-align:center;padding:2px 2px;">

                            <?php echo strtoupper($e['exam']); ?> 
                        
                        </th>
                                
                        <?php 
                        
                        } 
                    
                    } ?>
                          
                </tr>

                <tr style="background-color:#9bc2e6">

                    <?php 
                        
                    foreach ($exams as  $e) {

                        if($e['exam_type'] == 1 || $e['exam_type'] == 2){
                                   
                            $q_max_marks = "SELECT subjects.*, results.is_available 
                                            FROM exam_group_class_batch_exam_subjects AS subjects
                                            JOIN exam_group_exam_results AS results 
                                            ON subjects.id = results.exam_group_class_batch_exam_subject_id
                                            WHERE subjects.exam_group_class_batch_exams_id = '".$e["id"]."'";

                            $query_max_marks = $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->result_array();

                            $v = 0; $v1 = 0; $v2 = 0;
                                                    
                            foreach ($max_marks as  $m_m_x) {
                                        
                                if($m_m_x['max_marks'] != '0.00'){
                                    $v = $m_m_x['max_marks'];
                                }
                                    
                                if($m_m_x['practical_marks'] != '0.00'){
                                    $v1 = $m_m_x['practical_marks'];
                                }

                                if($m_m_x['project_marks'] != '0.00'){
                                    $v2 = $m_m_x['project_marks'];
                                }
                            }

                                    
                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                            $query_max_marks= $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->row_array();

                        } 

                    } ?>
                          
                </tr>

                <tr style="background-color:#9bc2e6;">
                        
                    <th style="padding:2px 2px;text-align:center;">MARKS</th>

                        <?php $exam_counter = 0;

                        foreach ($exams as  $e) {

                            $exam_counter++;

                            if($e['exam_type'] == 1 || $e['exam_type'] == 2){
                                        
                                $f = $f1 = $f2 = 0;

                                $_subject_wise_total_marks = 0;

                                foreach ($evaluation_subjects as $s_for_total) {

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' and subject_id = ".$s_for_total['id'];
                        
                                    $query_max_marks = $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->result_array();

                                    foreach ($max_marks as  $m_m_x) {
                                                                    
                                        if($m_m_x['max_marks'] != '0.00'){
                                            
                                            $f = $m_m_x['max_marks'];
                                        }
                                        
                                        if($m_m_x['practical_marks'] != '0.00'){
                                            
                                            $f1 = $m_m_x['practical_marks'];
                                        }
                                                                    
                                        if($m_m_x['project_marks'] != '0.00'){
                                            
                                            $f2 = $m_m_x['project_marks'];
                                        }
                                    }
                                }
                                                           

                                $max_total = $max_total + $f + $f2;

                                $_subject_wise_total_marks = $f + $f1 + $f2;

                                //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                        
                                $query_max_marks= $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array(); ?>
                                        
                                <th style="text-align:center;">
                                                                
                                <?php #floatval($f); ?>
                                                                         
                                <?php #if( floatval($f2) != 0){ floatval($f2); } ?>
                                                                         
                                <?php echo $e['exam']; ?>
                                    
                                </th>
                                
                                <?php 

                                if($exam_counter == 3){ ?>

                                <th style="text-align:center;background-color:#f4b084;">AVG FAs</th>
                                <th style="text-align:center;background-color:#f4b084;">Total Marks</th>
                                <th style="text-align:center;background-color:#f4b084;">Grade</th>

                                <?php

                                $exam_counter = 0;

                                }
                            
                            }

                        }

                    ?>

                </tr>

                <!-- main subjects -->
 
                <?php $g_total = 0; $exam_wise_total = 0; $exam_wise_total_marks = 0; $examWiseNumber = 0; $exam_count = 0; $total_average = 0; $exam_list = array(); $subject_wise_max_total = array();

                $fasMarkList = $fasAvgList = $fastTTMarks = $fasMaxMark = array();

                foreach ($evaluation_subjects as $s) {

                    if ($s['add_to_result'] == 0 || $s['add_to_result'] == 1) {

                        $is_available = matchByName($subjectLists,$s['name']);

                        if($is_available == 0){ ?>

                    <tr>
                                    
                        <th style="padding:2px 2px;"><?php echo $s['name'] ?></th>
                                    
                        <?php 

                        foreach ($exams as  $ex) {

                            $exam_counter++;

                            if($ex['exam_type'] == 1 || $ex['exam_type'] == 2){

                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                $x_m = $this->db->query($x);

                                $x_m_result =  $x_m->row_array();
                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                $y_m = $this->db->query($y);

                                $y_m_result = $y_m->row_array();
                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE exam_group_class_batch_exams_id = '".$ex["id"]."'  Limit 1";
                        
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $q_ob_marks = "SELECT * FROM exam_group_exam_results WHERE exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' AND exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                        
                                $ob_marks = $this->db->query($q_ob_marks);

                                $ob_mark  =  $ob_marks->row_array();

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE exam_group_class_batch_exams_id = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
                
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                $subject_wise_max_total[] =  $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];

                                //total marks
                                                        
                                if($ob_mark['attendence'] == "absent"){
                                                
                                echo "AB";
                                            
                                }else{ ?>
                                                          
                                    <lable style="text-align:left;float:left;width:50px!important;display:inline-block;" >
                                                                 
                                        <?php 

                                        if($template->full_grade_marksheet == '1'){

                                            $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                                    
                                            foreach ($grade_data_set as  $gr) {
                                                        
                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                    $gr['name'];
                                                }
                                            } 

                                        }else{
                                                    
                                            if(floatval($ob_mark['get_marks']) != 0 ){

                                                formatTwoDigits(floatval($ob_mark['get_marks']));
                                            }

                                        } ?>
                                                                  
                                    </lable>
                                                            
                                    <?php 
                                }

                                $subject_wise_total = floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['written_marks']);

                                $exam_list[] = $subject_wise_total;

                                $g_total = $g_total + $subject_wise_total;

                                $exam_wise_total += $subject_wise_total;

                                if ($s['add_to_result'] == 1) {

                                    $exam_wise_total_marks = $exam_wise_total_marks + $subject_wise_total;
                                }
                                                         

                                if(floatval($ob_mark['practical_marks']) != 0 ){

                                    if(floatval($ob_mark['practical_marks']) != 0 ){

                                        if($template->full_grade_marksheet == '1'){

                                            $per_mark = $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                                            
                                            foreach ($grade_data_set as  $gr) {
                                                                
                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                    $gr['name'];
                                                }
                                            } 

                                        }else{

                                            formatTwoDigits(floatval($ob_mark['practical_marks']));
                                        }
                                            
                                    } 

                                }

                                if( floatval($ob_mark['project_marks']) != 0){ ?>
                                                
                                    <lable style="width:50px !important;display:inline-block;" >  
                                            
                                        <?php 

                                        if($ob_mark['project_marks'] != NUll  && floatval($ob_mark['project_marks'] ) != 0 ){

                                            $p_mark = $ob_mark['project_marks'];
                                                                   
                                            if($template->full_grade_marksheet == '1'){

                                                $per_mark = $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                foreach ($grade_data_set as  $gr) {
                                                            
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                
                                                        $gr['name'];
                                                    }
                                                } 

                                            }else{
                                                        
                                                formatTwoDigits(floatval($ob_mark['project_marks']));
                                            }
                                            
                                        }else{
                                                    
                                            $p_mark = 0;
                                                    
                                            echo "";
                                                
                                        } ?>
                                                                   
                                    </lable>
                                            
                                    <?php 

                                } ?>

                                        
                                <td style="text-align:center;">
                                        
                                    <?php echo formatTwoDigits($subject_wise_total);

                                    $fasMarkList[] = $subject_wise_total; ?>
                                    
                                </td>

                                <?php if($exam_counter == 3){ ?>

                                <td style="text-align:center;background-color:#f4b084;">
                                    
                                    <?php $lastElement = array_pop($fasMarkList);

                                    echo $avg = array_sum($fasMarkList) / count($fasMarkList);

                                    $fasAvgList[] = $avg;

                                     // Remove and store the last element
                                    $avg_main_exam_total_marks = $lastElement + $avg;

                                    $fastTTMarks[] = $avg_main_exam_total_marks;

                                    $fasMarkList = array(); ?>

                                </td>
                                <td style="text-align:center;background-color:#f4b084;">
                                    <?php echo $avg_main_exam_total_marks; ?>
                                </td>
                                <td style="text-align:center;background-color:#f4b084;">
                                    
                                    <?php array_shift($subject_wise_max_total);

                                    $fasMaxMark[] = $subject_wise_max_total;

                                    //echo array_sum($subject_wise_max_total);

                                    $perce = get_percentage(array_sum($subject_wise_max_total),$avg_main_exam_total_marks);

                                    foreach ($grade_data_set as  $gr) {
                                                            
                                        if($gr['mark_from'] >= $perce && $gr['mark_upto'] <= $perce){
                                                                
                                            echo $gr['name'];
                                        }
                                    }

                                    ?>

                                </td>

                                <?php

                                $exam_counter = 0; $subject_wise_max_total = array();

                                }  

                            } 
                        
                        } ?>
                                
                    </tr>

                    <?php } ?>

                    <?php } } ?>

                    <!-- main subjects -->

                    <!-- TOTAL -->
                    
                    <tr>

                        <th style="padding:2px 2px;text-align:center;">TOTAL</th>
                                                
                            <?php $subjects_total_marks = $total_exam_count = 0;

                            $exam_subjects_obt_marks = $avgArray = array();

                            foreach ($exams as  $exa) {

                                $total_exam_count++; 

                                if($exa['exam_type'] == 1 || $exa['exam_type'] == 2){
                                                        
                                    $sub_wise_total = $exam_subjects_total_marks = $over_all_max_marks = 0;
                                                    
                                    $t_l = 0; $percentage = 0;

                                    foreach ($evaluation_subjects as $sub) {

                                        $is_available = matchByName($subjectLists,$sub['name']);

                                        if($is_available == 0){

                                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                                            
                                            $query_max_marks = $this->db->query($q_max_marks);

                                            $max_marks =  $query_max_marks->row_array();

                                            $x = "SELECT id FROM exam_group_class_batch_exam_students WHERE student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";

                                            $x_m = $this->db->query($x);

                                            $x_m_result = $x_m->row_array();
                                                                    
                                            $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                            $y = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                            $y_m = $this->db->query($y);

                                            $y_m_result =  $y_m->row_array();
                                                                        
                                            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                            $q_ob_marks = "SELECT * FROM exam_group_exam_results WHERE exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' AND exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                                        
                                            $ob_marks = $this->db->query($q_ob_marks);

                                            $obmarks =  $ob_marks->row_array();

                                            $exam_subjects_obt_marks[] = $obmarks['get_marks'] + $obmarks['practical_marks'] + $obmarks['project_marks'] + $obmarks['written_marks'];

                                            $avgArray[$sub['id']] = $obmarks['get_marks'] + $obmarks['practical_marks'] + $obmarks['project_marks'] + $obmarks['written_marks'];

                                        }
                                                    
                                    }

                                    ?>
                                                
                                    <td style="text-align:center;">
                                                    
                                        <?php $arrList = $exam_subjects_obt_marks;

                                        echo array_sum($exam_subjects_obt_marks);
                                                        
                                        $percentage = get_percentage($exam_subjects_total_marks,$sub_wise_total);

                                        #print_r( $avgArray );

                                        ?>

                                    </td>

                                    <?php if($total_exam_count == 3){ ?>

                                        <td style="text-align:center;background-color:#f4b084;">
                                            
                                            <?php #print_r($fasAvgList);
                                            
                                            $evenKeysArray = array();
                                            $oddKeysArray = array();

                                            foreach ($fasAvgList as $key => $value) {
                                                if ($key % 2 == 0) {
                                                    $evenKeysArray[$key] = $value;
                                                } else {
                                                    $oddKeysArray[$key] = $value;
                                                }
                                            }

                                            echo array_sum($evenKeysArray); ?>

                                        </td>
                                        <td style="text-align:center;background-color:#f4b084;">
                                            
                                            <?php #print_r($fastTTMarks);

                                            $evenTTArray = array();
                                            $oddTTArray = array();

                                            foreach ($fastTTMarks as $key => $value) {
                                                if ($key % 2 == 0) {
                                                    $evenTTArray[$key] = $value;
                                                } else {
                                                    $oddTTArray[$key] = $value;
                                                }
                                            }

                                            echo array_sum($evenTTArray);

                                            ?>
                                        
                                        </td>
                                        <td style="text-align:center;background-color:#f4b084;">
                                            
                                            <?php #print_r($fasMaxMark);

                                            $evenMaxArray = array();
                                            $oddMaxArray = array();

                                            foreach ($fasMaxMark as $key => $value) {
                                                if ($key % 2 == 0) {
                                                    $evenMaxArray[$key] = $value;
                                                } else {
                                                    $oddMaxArray[$key] = $value;
                                                }
                                            }

                                            $sum = 0;
                                            foreach ($evenMaxArray as $nestedArray) {
                                                $sum += array_sum($nestedArray);
                                            }

                                            //echo array_sum($evenTTArray) . '/' . $sum;

                                            $avgp = get_percentage($sum,array_sum($evenTTArray));

                                            foreach ($grade_data_set as  $gr) {
                                                        
                                                if($gr['mark_from'] >= $avgp && $gr['mark_upto'] <= $avgp){
                                                            
                                                    echo $gr['name'];
                                                }
                                            }

                                            ?>
                                        </td>
                                                          
                                        <?php $avgArray1 = $avgArray2 = $evenKeysArray = array();

                                    }

                                    if($total_exam_count == 6){ ?>

                                        <td style="text-align:center;background-color:#f4b084;">
                                            <?php echo array_sum($oddKeysArray); ?>
                                        </td>
                                        <td style="text-align:center;background-color:#f4b084;">
                                            <?php echo array_sum($oddTTArray); ?>
                                        </td>
                                        <td style="text-align:center;background-color:#f4b084;">
                                            <?php //echo array_sum($oddMaxArray);

                                            $sums = 0;
                                            foreach ($oddMaxArray as $nestedArray) {
                                                $sums += array_sum($nestedArray);
                                            }

                                            //echo array_sum($evenTTArray) . '/' . $sum;

                                            $oavgp = get_percentage($sums,array_sum($oddTTArray));

                                            foreach ($grade_data_set as  $gr) {
                                                        
                                                if($gr['mark_from'] >= $oavgp && $gr['mark_upto'] <= $oavgp){
                                                            
                                                    echo $gr['name'];
                                                }
                                            }

                                            ?>
                                        </td>
                                    
                                    <?php 
                                    
                                    }

                                    $exam_subjects_obt_marks = array();
                                } 
                            } 
                        ?>

                    </tr>

                    <!-- TOTAL -->

            </table>

            <!-- Attendance -->

            <?php //$ss_id['may_days']; //$working_days['may_working_days']

            $totalPresentDays = $ss_id['present_days'] + $ss_id['february_days'] + $ss_id['march_days'] + $ss_id['april_days'] + $ss_id['june_days'] + $ss_id['july_days'] + $ss_id['august_days'] + $ss_id['september_days'] + $ss_id['october_days'] + $ss_id['november_days'] + $ss_id['december_days'];

            $totalWorkingDays = $working_days['description'] + $working_days['february_working_days'] + $working_days['march_working_days'] + $working_days['april_working_days'] + $working_days['june_working_days'] + $working_days['july_working_days'] + $working_days['august_working_days'] + $working_days['september_working_days'] + $working_days['october_working_days'] + $working_days['november_working_days'] + $working_days['december_working_days']; ?>
                                
            <table width="100%" cellspacing="1" cellpadding="1" border="0" style="border-collapse:collapse;border:1px solid black;margin-top:5px;">
            
                <tr style="margin-top:0px">
                    
                    <td style="text-align:center;background-color:#001c66;padding-top:1px;padding-bottom:1px;">
                        <h3 style="color:#fff;text-align:center;font-size:12pt;">ATTENDANCE</h3>
                    </td>

                </tr>

            </table>

            <table width="100%" cellpadding="5" border="1" cellspacing="0" style="border-collapse:collapse;border:1px solid black;font-size:9pt;">
                
                <tr>
                    <th style="text-align:center;padding:2px 2px;background-color:#9bc2e6;" width="25%">MONTHS</th>
                    
                    <th style="text-align:center;padding:2px 2px;">June</th>
                    <th style="text-align:center;padding:2px 2px;">July</th>
                    <th style="text-align:center;padding:2px 2px;">August</th>
                    <th style="text-align:center;padding:2px 2px;">September</th>
                    <th style="text-align:center;padding:2px 2px;">October</th>
                    <th style="text-align:center;padding:2px 2px;">November</th>
                    <th style="text-align:center;padding:2px 2px;">December</th>
                    <th style="text-align:center;padding:2px 2px;">January</th>
                    <th style="text-align:center;padding:2px 2px;">February</th>
                    <th style="text-align:center;padding:2px 2px;">March</th>
                    <th style="text-align:center;padding:2px 2px;">April</th>
                    <!-- <th style="text-align:center;padding:2px 2px;">May</th> -->
                    <th style="text-align:center;padding:2px 2px;">Total</th>
                </tr>
                <tr>
                    <th style="text-align:center;padding:2px 2px;background-color:#9bc2e6;">WORKING DAYS</th>
                    
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['june_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['july_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['august_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['september_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['october_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['november_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['december_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['description']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['february_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['march_working_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $working_days['april_working_days']; ?></th>
                    <!-- <th style="text-align:center;padding:2px 2px;">
                        <?php #echo $working_days['may_working_days']; ?>
                    </th> -->
                    <th style="text-align:center;padding:2px 2px;"><?php echo $totalWorkingDays; ?></th>
                </tr>
                <tr>
                    <th style="text-align:center;padding:2px 2px;background-color:#9bc2e6;">PRESENT DAYS</th>
                    
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['june_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['july_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['august_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['september_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['october_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['november_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['december_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['present_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['february_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['march_days']; ?></th>
                    <th style="text-align:center;padding:2px 2px;"><?php echo $ss_id['april_days']; ?></th>
                    <!-- <th style="text-align:center;padding:2px 2px;">
                        <?php #echo $ss_id['may_days']; ?>
                    </th> -->
                    <th style="text-align:center;padding:2px 2px;"><?php echo $totalPresentDays; ?></th>
                </tr>
            
            </table>

            <!-- Attendance -->

            <table style="font-size:9pt;margin-top:5px;page-break-after:always;" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                <!-- GRADE -->

                <tr>

                    <th style="text-align:center;padding:2px 2px;" width="160px">GRADE</th>
                    <td style="text-align:center;padding:2px 2px">
                        
                        <?php //echo array_sum($TTListT1) . '/' . $gtt_max_marks;

                        $term1_tt_max = array_sum($term1_total) * count($subjects);
                        $term2_tt_max = array_sum($term2_total) * count($subjects);

                        $_TOTAL_T1_T2_MAX = ($term1_tt_max + $term2_tt_max) / 2;

                        $_TOTAL_T1_T2_OBT = (array_sum($TTListT1) + array_sum($TTListT2)) / 2;

                        $final_perc = get_percentage($_TOTAL_T1_T2_MAX,$_TOTAL_T1_T2_OBT);

                        foreach ($grade_data_set as  $gr) {
                                                        
                            if($gr['mark_from'] >= $final_perc && $gr['mark_upto'] <= $final_perc){

                                echo $gr['name'];   
                                                                            
                            }
                                                        
                        } 

                        ?>
                        
                    </td>
                    <th style="text-align:center;padding:2px 2px">GPA</th>
                    <td style="text-align:center;padding:2px 2px">
                        <?php echo $_TOTAL_T1_T2_OBT . '/' . $_TOTAL_T1_T2_MAX; ?>
                    </td>
                    <th style="text-align:center;padding:2px 2px">PERCENTAGE</th>
                    <td style="text-align:center;padding:2px 2px">
                        <?php echo $final_perc; ?>
                    </td>
                    <td rowspan="2" valign="top" align="left" width="200">Parent Remarks</td>
                    <td rowspan="2" valign="top" align="left" width="200">
                        Attendence Record : <?php echo $totalWorkingDays .' / '. $totalPresentDays; ?>

                        <img height="100" src="https://quickchart.io/chart?c={type:'pie',data:{labels:['Working days','Present Days'],datasets:[{data:[<?php echo $totalWorkingDays ?>,<?php echo $totalPresentDays ?>]}]}}">

                    </td>
                                        
                </tr>

                <!-- GRADE -->

                <!-- PASSED -->

                <tr>

                    <td style="text-align:center;height:80px;" valign="top" align="left" colspan="2">Passed</td>
                    <td style="text-align:center;height:80px;" valign="top" align="left" colspan="2">Promoted</td>
                    <td style="text-align:center;height:80px;" valign="top" align="left" colspan="2">Failed</td>     
                    
                </tr>

                <!-- PASSED -->

                <!-- SIGNATURE -->

                <tr>

                    <td style="text-align:center;height:80px;padding-bottom:5px;" valign="bottom" align="left" colspan="2">
                        Signature of Parent
                    </td>
                    <td style="text-align:center;height:80px;padding-bottom:5px;" valign="bottom" align="left" colspan="2">
                        Signature of Class Teacher 
                    </td>
                    <td style="text-align:center;height:80px;padding-bottom:5px;" valign="bottom" align="left" colspan="2">
                        Signature of Principal
                    </td>
                    <td valign="top" align="left">
                        Teacher Remarks: <?php echo $ss_id['class_teacher_remarks']; ?>
                    </td>
                    <td valign="top" align="left">School Stamp</td>
                    
                </tr>

                <!-- SIGNATURE -->

            </table>

            <!-- NON SCHOLASCTIC RECORD -->


            <!-- PAGE 2 END HERE -->

        </div>

    </div>

    <?php } ?>

<?php } ?>

</body>
</html>
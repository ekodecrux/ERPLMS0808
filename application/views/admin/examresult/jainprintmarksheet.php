<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jain International Marksheet</title>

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
            
            @page{padding: 0; margin:20px 20px 20px 20px; background-color:#FFF5EE; }
            @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width:100%;margin:0 auto;border:1px solid #011d66;">
            
            <table width="100%" style="height:40%; padding-top:10px;" >
                
                <tr>
                    <br>
                    <td>
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt">
                            DISE CODE:- <?php if($template->dise_code != "") echo $template->dise_code; ?>
                        </p>
                        <?php } ?>
                    </td>
                    <td style="text-align: center;">
                        <?php if($_SESSION['db_user'] !=='u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt;text-align: center;">
                            (<?php if($template->affiliated_title != "") echo $template->affiliated_title; ?>)
                        </p>
                        <?php } ?>
                    </td>
                    <td style="text-align: right;">
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt;float: right;">
                            Reg No:- <?php if($template->reg_no != "") echo $template->reg_no; ?>
                        <p>
                        <?php } ?>
                    </td>
                </tr>
                    
            </table>

            <table width="100%">
                
                <tr style="margin-top:100pt;border:0px solid lightgrey">
                        <td style="width:100px;" >
                            
                            <?php if ($template->left_logo) { ?>
                                                
                            <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                        <td colspan="2" >
                            <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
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
                                       
                                   </td>
                                </tr>
                             
                            </table>
                             <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr style="margin-top:150px; padding-bottom: 10px;">
                                   <td style="text-align: center;">
                                        <h6 style="color:#000;text-align: center;font-size:10pt" >
                                             <?php if($template->title != "") echo $template->title; ?>
                                        </h6>
                                       
                                   </td>
                                </tr>
                             
                            </table>
                            
                        </td>
                        <td style="width:100px;" >
                            
                            <?php if ($template->right_logo) { ?>
                                                
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                </tr>

            </table>
            
            <table width="100%"  width="100%" cellspacing="1" cellpadding="1" border="0">
                <tr style="margin-top:0px">
                    <td style="text-align: center;background-color: #001c66; padding-top: 2px; padding-bottom: 2px;">
                        <h3 style="color:#fff;text-align: center;" >
                                            
                            <?php if($template->exam_session == "1"){ ?>
                                
                                <?php echo $template->exam_name; ?>

                            <?php } ?>
                        
                        </h3>
                                       
                    </td>
                </tr>
            </table>
            
            <table width="100%" style="margin-top:8px;border-top:0px solid lightgrey ;" >
                    
                <tr>
                    <td style="padding-left:20px">
                        
                        <table>
                            
                            <?php if($template->is_admission_no == '1'){ ?>
                               
                                <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">SR No.</td>
                                    <td style="font-size: 9pt">: <?php echo $student_value['admission_no']; ?></td>
                                </tr>
                            
                            <?php  } ?>
                            
                            <?php if($template->is_name == '1'){ ?>
                                
                                <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>
                                    <td style="font-size: 9pt">: <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?>
                                    </td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_father_name == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Father's Name</td>
                                   <td style="font-size: 9pt">:  <?php echo $student_value['father_name']; ?></td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_mother_name == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Mother's Name</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['mother_name']; ?></td>
                               </tr>
                            
                            <?php } ?>

                            <?php if($template->is_student_house == '1'){ ?>
                                
                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Student House</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['house_name']; ?></td>
                               </tr>

                            <?php } ?>
                             
                        </table>
                    
                    </td>
                        <td style="padding-left:20px">
                           <table>
                             <?php if($template->exam_session == "1"){ ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Session</td>
                                   <td style="font-size: 9pt"><?php
                                     $q = "select * from sessions where id = '$session_id' ";
                                     $xx = $this->db->query($q);
                                     $xxx = $xx->row_array();
                                    ?> : <?php  echo $xxx['session']; ?>
                                     </td>
                               </tr>
                                <?php
                                                }  
                                            ?>
                           <?php
                                if($template->is_roll_no == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Roll No.</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['roll_no']; ?></td>
                               </tr>
                           <?php }  ?>
                                <?php
                                if($template->is_class == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Class</td>
                                   <td style="font-size: 9pt">: <?php echo $g_data_set['name'] ?> </td>
                               </tr>
                           <?php } ?>
                            <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Date Of Birth</td>
                                   <td style="font-size: 9pt">:  <?php echo date($this->customlib->dateformat($student_value['dob']))
                                    ?></td>
                               </tr>
                              
                          </table>
                        </td>
                        <td>
                            <?php if($template->is_photo){ ?>
                                
                                <img src="<?php echo base_url($student_value['image'])?>"  style="height:80px;width:80px;border:0px solid grey">
                            
                            <?php } ?>
                          
                        </td>
                </tr>
                   
            </table>

            <!-- First Block -->
                
            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                
                <tr style="background-color:#9bc2e6">
                            
                        <th rowspan="2" width="160px">SUBJECT NAME</th>

                        <?php
                            
                        $g_total = 0; $max_total = 0; $overall_percentage = 0;

                        foreach ($main_exams as  $e) {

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
                                
                        <th colspan="<?php echo $colspan; ?>" style="text-align:center;padding:2px 5px;">
                            <?php echo strtoupper($e['exam']); ?> 
                        </th>
                                
                        <?php } ?>

                        <?php if($template->is_grade == '1'){ ?>
                        
                        <th>GRADE</th>

                        <?php } ?>
                          
                </tr>

                <tr style="background-color:#9bc2e6">

                        <?php 
                        
                        foreach ($main_exams as  $e) {
                                   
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
                                
                        <th style="text-align:center;padding:2px 5px;">TH.</th>
                        
                        <th style="text-align:center;padding:2px 5px;">PR.</th>
                        
                        <th style="text-align:center;padding:2px 5px;">TOTAL</th>
                                
                        <?php } ?>

                        <?php if($template->is_grade == '1'){ ?>
                        
                        <th>GRADE</th>

                        <?php } ?>
                          
                </tr>
                        
                <?php if($template->full_grade_marksheet == '0'){ ?>

                <tr style="background-color:#9bc2e6">
                        
                        <th style="padding-bottom:7px;padding-top:7px;text-align:center;">MARKS</th>

                        <?php }

                        foreach ($main_exams as  $e) {
                                    
                            $f = $f1 = $f2 = 0;

                            $_subject_wise_total_marks = 0;

                            foreach ($subjects as $s_for_total) {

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
                                    
                        <td style="text-align: center;">
                                                            
                            <?php echo floatval($f); ?>
                                                                     
                        </td>

                        <td style="text-align: center;">
                            
                            <?php if( floatval($f2) != 0){ echo floatval($f2); } ?>
                                                                     
                        </td>
                        
                        <td style="text-align: center;">
                            
                            <?php echo $_subject_wise_total_marks; ?>
                                
                        </td>
                        
                        <?php } } ?>
                        
                        <?php

                        if($template->full_grade_marksheet == '0'){ ?>
                          
                        <?php if($template->is_grade == '1'){ ?>
                                
                        <td style="text-align: center;"> - </td>

                        <?php } ?>
                        
                </tr>
                    
                <?php } ?>

                <!-- main subjects -->

                <?php $g_total = 0; $mm = 0; $exam_wise_total = 0;

                    $exam_group_id = $exam_group_id_id;

                    foreach ($subjects as $s) {

                        $is_available = matchByName($subjectLists,$s['name']);
                                
                        $sub_mm = $subject_wise_total = 0;

                        if($is_available == 0){ ?>

                        <tr>
                                    
                                <th style="padding-bottom:7px;padding-top:7px;"><?php echo $s['name'] ?></th>
                                    
                                <?php foreach ($main_exams as  $ex) { ?>
                                            
                                <td style="text-align: center;">
                                    
                                    <?php

                                        $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                        $x_m = $this->db->query($x);

                                        $x_m_result =  $x_m->row_array();
                                        $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                        $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                        $y_m = $this->db->query($y);

                                        $y_m_result = $y_m->row_array();
                                        $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                        $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                        $ob_marks = $this->db->query($q_ob_marks);

                                        $ob_mark  =  $ob_marks->row_array();

                                    ?>

                                    <?php 
                                    
                                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
            
                                        $query_max_marks = $this->db->query($q_max_marks);

                                        $max_marks =  $query_max_marks->row_array();

                                        $mm = $max_marks['max_marks'] + $mm  + $max_marks['practical_marks'];
                                        
                                        $sub_mm = $max_marks['max_marks'] + $sub_mm  + $max_marks['practical_marks'];
                                                    
                                    ?>

                                    <?php
                                        
                                        if($ob_mark['attendence'] == "absent"){
                                            
                                            echo "AB";
                                        
                                        }else{ ?>
                                                      
                                        <lable style="text-align: left;float: left;width:50px !important;display: inline-block;" >
                                                             
                                        <?php 

                                            if($template->full_grade_marksheet == '1'){

                                                $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                                
                                                foreach ($grade_data_set as  $gr) {
                                                    
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                        
                                                        echo $gr['name'];
                                                    }
                                                } 

                                            }else{
                                                
                                                if(floatval($ob_mark['get_marks']) != 0 ){

                                                    echo formatTwoDigits(floatval($ob_mark['get_marks']));
                                                }

                                            }  

                                        ?>
                                                              
                                        </lable>
                                                        
                                        <?php }

                                        $subject_wise_total = floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);

                                        $g_total = $g_total + $subject_wise_total;

                                        $exam_wise_total = $exam_wise_total + $subject_wise_total;
                                                    
                                    ?>
                                                    
                                </td>
                                
                                <?php if(floatval($ob_mark['practical_marks']) != 0 ){ ?>

                                <td style="text-align:center;">
                                    
                                    <?php 

                                    if(floatval($ob_mark['practical_marks']) != 0 ){

                                        if($template->full_grade_marksheet == '1'){

                                            $per_mark = $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                                    
                                            foreach ($grade_data_set as  $gr) {
                                                        
                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                    echo $gr['name'];
                                                }
                                            } 

                                        }else{

                                            echo formatTwoDigits(floatval($ob_mark['practical_marks']));
                                        }
                                    
                                    } 

                                    ?>
                                </td>

                                <?php } ?>
                                
                                <td style="text-align:center;">

                                    <?php

                                        if( floatval($ob_mark['project_marks']) != 0){ ?>
                                            
                                        <lable style="width:50px !important;display: inline-block;" >  
                                        
                                        <?php 

                                            if($ob_mark['project_marks'] != NUll  && floatval($ob_mark['project_marks'] ) != 0 ){

                                                $p_mark = $ob_mark['project_marks'];
                                                               
                                                if($template->full_grade_marksheet == '1'){

                                                    $per_mark = $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                    foreach ($grade_data_set as  $gr) {
                                                        
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                            echo $gr['name'];
                                                        }
                                                    } 

                                                }else{
                                                    
                                                    echo formatTwoDigits(floatval($ob_mark['project_marks']));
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
                                    
                                </td>
                                
                                <td style="text-align:center;">
                                    
                                    <?php echo formatTwoDigits($subject_wise_total); ?>
                                
                                </td>

                                <?php } ?>
                                
                                <?php if($template->is_grade == '1'){ ?>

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
                            
                                <?php } ?>
                                     
                        </tr>

                        <?php } ?>

                <?php } ?>

                <!-- main subjects -->

                <!-- skill subjects -->
                        
                <?php
                            
                    $g_total_skill = $max_total_skill = $_skill_subject_wise_total_marks = $subject_wise_total_skill = $max_total_skill_1 = 0;

                    foreach ($skill_subjects as  $s1) {

                        $is_skill_available = matchByName($subjectLists,$s1['name']);

                        if($is_skill_available == 0){ ?>

                        <tr>
                                
                                <th style="padding-bottom:7px;padding-top:7px;text-align:center;">
                                    
                                    <?php echo $s1['name']; ?>

                                </th>
                                
                                <?php foreach ($main_exams as  $sex) { 

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$sex["id"]."' and subject_id = '".$s1['id']."'  order by id desc Limit 1";
                
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array(); ?>

                                <td style="text-align: center;">
                                    
                                    <?php

                                        $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$sex['id']."' ";

                                        $x_m = $this->db->query($x);

                                        $x_m_result =  $x_m->row_array();
                                        $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                        $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$sex['id']."'";

                                        $y_m = $this->db->query($y);

                                        $y_m_result =  $y_m->row_array();
                                        $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                        $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                        
                                        $ob_marks= $this->db->query($q_ob_marks);

                                        $ob_mark =  $ob_marks->row_array();
                                                        
                                        if($ob_mark['attendence'] == "absent"){
                                            
                                            echo "AB";
                                        
                                        }else{

                                            if(floatval($ob_mark['get_marks']) != 0 ){

                                                if($template->full_grade_marksheet == '1'){

                                                    $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                                    
                                                    foreach ($grade_data_set as  $gr) {
                                                        
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                            echo $gr['name'];
                                                        }
                                                    } 

                                                }else{
                                                    
                                                    if(floatval($ob_mark['get_marks']) != 0 ){

                                                        echo floatval($ob_mark['get_marks']);
                                                    }

                                                }
                                                               
                                            }else{
                                                                    
                                                echo "";
                                            }
                                                            
                                        if(isset($ob_mark['get_marks'])){
                                            
                                            $max_total_skill = $max_total_skill + $max_marks['max_marks'];
                                            
                                            $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'];
                                        }
                                                        

                                        $subject_wise_total_skill = floatval($ob_mark['get_marks']) + $subject_wise_total_skill;

                                        $_skill_subject_wise_total_marks = floatval($ob_mark['get_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['practical_marks']);
                                        
                                        ?>
                                                        
                                                                
                                        <?php } ?>
                                                        
                                    </td>                        

                                    <?php if(floatval($ob_mark['practical_marks']) != 0 ){ ?>

                                    <td style="text-align:center;">
                                            
                                        <?php 

                                        if(floatval($ob_mark['practical_marks']) != 0 ){

                                            if($template->full_grade_marksheet == '1'){

                                                $per_mark= $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                                            
                                                foreach ($grade_data_set as  $gr) {
                                                                
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                        echo $gr['name'];
                                                    }
                                                } 

                                            }else{

                                                echo floatval($ob_mark['practical_marks']);
                                            }
                                            
                                        } ?>
                                        
                                    </td>

                                    <?php } ?>
                                        
                                    <td style="text-align:center;">

                                        <?php

                                        if( floatval($ob_mark['project_marks']) != 0){  
                                                
                                            if($ob_mark['project_marks'] != NUll && floatval($ob_mark['project_marks']) != 0 ){

                                                $p_mark = $ob_mark['project_marks'];
                                                                       
                                                if($template->full_grade_marksheet == '1'){

                                                    $per_mark= $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                        
                                                    foreach ($grade_data_set as  $gr) {
                                                                
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                            echo $gr['name'];
                                                        }
                                                    } 

                                                }else{
                                                            
                                                    echo floatval($ob_mark['project_marks']);
                                                }
                                                
                                            }else{
                                                        
                                                $p_mark = 0;
                                                        
                                                echo "";
                                            }
                                                
                                        } ?>
                                            
                                    </td>
                                        
                                    <td style="text-align:center;">
                                        
                                        <?php echo $_skill_subject_wise_total_marks; ?>
                                    
                                    </td>

                                <?php } ?>
                                    
                                <?php if($template->is_grade == 1) { ?>
                                        
                                <td style="text-align: center;" >
                                    
                                    <?php
                                    
                                    $gr_match_value1 = 0;
                                             
                                    if($max_total_skill != 0){

                                        $gr_match_value1 = ($subject_wise_total_skill / $max_total_skill_1) * 100;
                                    }
                                           
                                    foreach ($grade_data_set as  $gr) {

                                        if($gr['mark_from'] >= $gr_match_value1 && $gr['mark_upto'] <= $gr_match_value1 ){
                                            
                                            echo $gr['name'];
                                        }
                                    } 
                                    

                                    ?>

                                </td>
                                        
                        </tr>
                                   
                    <?php } ?>
                
                <?php } } ?>    

                <!-- skill subjects -->

                <!-- GRAND TOTAL -->
                        
                <tr style="background-color: #9bc2e6" >

                            <th style="padding-bottom:7px;padding-top:7px;text-align:center;">GRAND TOTAL</th>
                            
                            <?php

                            foreach ($main_exams as  $exa) { 
                                    
                                $sub_wise_total = 0; $sub_wise_prec_total = 0; $sub_wise_proj_total = 0; $exam_subjects_total_marks = 0;
                                
                                $t_l = 0; $percentage = 0; $colspan = 3;

                                foreach ($all_subjects as $sub) {

                                    if($sub['add_to_result'] == 1){

                                    $is_available = matchByName($subjectLists,$sub['name']);

                                    if($is_available == 0){

                                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                    
                                        $query_max_marks = $this->db->query($q_max_marks);

                                        $max_marks =  $query_max_marks->row_array();

                                        if(floatval($max_marks['practical_marks'])==0){

                                            $colspan = 3;
                                        }

                                        $exam_subjects_total_marks = $exam_subjects_total_marks + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                         

                                            // add only main subjects and evalaution

                                            $t_l           += $max_marks['max_marks'];
                                            $t_l_practical += $max_marks['practical_marks'];
                                            $t_l_project   += $max_marks['project_marks'];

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
                                    
                                            if($ob_mark['attendence'] == "absent"){
                                                    
                                                echo "A";
                                                
                                            }else{ 
                                                                   
                                                $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'];

                                                // subject wise grand total

                                                $sub_wise_prec_total= $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                $sub_wise_proj_total= $sub_wise_proj_total + $ob_mark['project_marks'];
                                            }


                                        }

                                    }
                                
                                } 

                            ?>
                            
                            <td style="text-align: right; padding-right: 10px;" colspan="<?php echo $colspan; ?>">
                                
                                <?php 

                                if($template->full_grade_marksheet == '1'){
                                    
                                    $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                    foreach ($grade_data_set as  $gr) {
                                        
                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                            
                                            echo $gr['name'];
                                        }
                                    } 
                                
                                }else{

                                    //echo floatval($sub_wise_total) .'/'. $t_l;

                                    echo floatval($sub_wise_total) .'/'. $exam_subjects_total_marks;
                                    
                                    $percentage = get_percentage($exam_subjects_total_marks,$sub_wise_total);

                                } ?> 

                                <?php //echo $exam_subjects_total_marks; //echo $g_total .'/'. $mm;; ?>

                            </td>
                                      
                                    
                            <?php } ?>
                            
                            
                            <?php
                                
                                $ses_data  = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                
                                $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                
                                $this->db->where($ses_stud_id);
                                
                                $ll = $this->db->update('student_session',$ses_data);

                            ?>

                </tr>

                <!-- GRAND TOTAL -->

                <!-- PERCENTAGE -->

                <tr style="background-color: #9bc2e6" >

                    <th style="padding-bottom:7px;padding-top:7px;text-align:center;">PERCENTAGE</th>
                            
                    <?php
                                foreach ($main_exams as  $exa) {
                                    
                                    $sub_wise_total = $sub_wise_prec_total = $sub_wise_proj_total = $t_l = $_exam_subjects_total_marks = 0; $colspan = 3;
                                         
                                    foreach ($subjects as $sub) {

                                            $is_available = matchByName($subjectLists,$sub['name']);

                                            if($is_available == 0){

                                             $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
            
                                                $query_max_marks= $this->db->query($q_max_marks);

                                                $max_marks =  $query_max_marks->row_array();

                                                if(floatval($max_marks['practical_marks'])==0){

                                                    $colspan = 3;
                                                }

                                                $_exam_subjects_total_marks = $_exam_subjects_total_marks + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                                $t_l += $max_marks['max_marks'];
                                                $t_l_practical += $max_marks['practical_marks'];
                                                $t_l_project += $max_marks['project_marks'];

                                                

                                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$exa['id']."' ";

                                                    $x_m= $this->db->query($x);

                                                    $x_m_result =  $x_m->row_array();
                                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                                    $y_m= $this->db->query($y);

                                                    $y_m_result =  $y_m->row_array();
                                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];



                                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                                    $ob_marks= $this->db->query($q_ob_marks);

                                                    $ob_mark =  $ob_marks->row_array();

                                                    if($ob_mark['attendence'] == "absent"){
                                                        
                                                        echo "Absent";
                                                    
                                                    } else{ 
                                                       
                                                        $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'];

                                                        $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                        $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                                    
                                                    }
                                            }
                                        }
                                 ?>
                                    
                                        <td style="text-align:right;padding-right: 10px;" colspan="<?php echo $colspan; ?>">
                                            
                                            <lable>
                                            
                                            <?php 

                                                if($template->full_grade_marksheet == '1'){
                                                    
                                                    $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                                    foreach ($grade_data_set as  $gr) {
                                                        
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                            echo $gr['name'];
                                                        }
                                                    } 
                                                
                                                }else{
                                                            
                                                    $subwise_total =  floatval($sub_wise_total);

                                                    echo $first_percentage = get_percentage($_exam_subjects_total_marks,$subwise_total).'%';

                                                } ?>

                                            </lable>

                                        </td>
                                      
                                    
                                 <?php
                             } 

                            ?>
                             
                            <?php
                                
                                $ses_data = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                
                                $ses_stud_id = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                
                                $this->db->where($ses_stud_id);
                                
                                $ll = $this->db->update('student_session',$ses_data);

                            ?>
                                        
                </tr>

                <!-- PERCENTAGE -->
                    
            </table>

            <table width="100%" style="padding-bottom:60px;page-break-after:always;">
                
                <tr>
                        
                    <td style="font-size:9pt;padding-bottom:10px;padding-left:10px;text-align:left;" colspan="2">

                        <strong>Result :</strong> 
                        
                        <?php
                                
                            if($first_percentage > $min_pass_percent){

                                echo "Pass";
                                
                            }else{
                                    
                                echo "Failed";
                            } 
                        ?>
                        
                    </td>

                    <td style="font-size:9pt;padding-bottom:10px;padding-left:10px;text-align:right;" colspan="2">
                        
                        <strong>Percentage:</strong> : <?php echo $first_percentage; ?><br>
                    
                    </td>
                                   
                </tr>
            
            </table>

            <!-- first Block -->

            <!-- Second Block -->

            <table width="100%" style="height:40%; padding-top:10px;" >
                
                <tr>
                    <br>
                    <td>
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt">
                            DISE CODE:- <?php if($template->dise_code != "") echo $template->dise_code; ?>
                        </p>
                        <?php } ?>
                    </td>
                    <td style="text-align: center;">
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt;text-align: center;">
                            (<?php if($template->affiliated_title != "") echo $template->affiliated_title; ?>)
                        </p>
                    <?php } ?>
                    </td>
                    <td style="text-align: right;">
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt;float: right;">
                            Reg No:- <?php if($template->reg_no != "") echo $template->reg_no; ?>
                        <p>
                        <?php } ?>
                    </td>
                </tr>
                    
            </table>

            <table width="100%">
                
                <tr style="margin-top:100pt;border:0px solid lightgrey">
                        <td style="width:100px;" >
                            
                            <?php if ($template->left_logo) { ?>
                                                
                            <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                        <td colspan="2" >
                            <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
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
                                       
                                   </td>
                                </tr>
                             
                            </table>
                             <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr style="margin-top:150px; padding-bottom: 10px;">
                                   <td style="text-align: center;">
                                        <h6 style="color:#000;text-align: center;font-size:10pt" >
                                             <?php if($template->title != "") echo $template->title; ?>
                                        </h6>
                                       
                                   </td>
                                </tr>
                             
                            </table>
                            
                        </td>
                        <td style="width:100px;" >
                            
                            <?php if ($template->right_logo) { ?>
                                                
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                </tr>

            </table>
            
            <table width="100%"  width="100%" cellspacing="1" cellpadding="1" border="0">
                <tr style="margin-top:0px">
                    <td style="text-align: center;background-color: #001c66; padding-top: 2px; padding-bottom: 2px;">
                        <h3 style="color:#fff;text-align: center;" >
                                            
                            <?php if($template->exam_session == "1"){ ?>
                                
                                <?php echo $template->exam_name; ?>

                            <?php } ?>
                        
                        </h3>
                                       
                    </td>
                </tr>
            </table>
            
            <table width="100%" style="margin-top:8px;border-top:0px solid lightgrey ;" >
                    
                <tr>
                    <td style="padding-left:20px">
                        
                        <table>
                            
                            <?php if($template->is_admission_no == '1'){ ?>
                               
                                <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">SR No.</td>
                                    <td style="font-size: 9pt">: <?php echo $student_value['admission_no']; ?></td>
                                </tr>
                            
                            <?php  } ?>
                            
                            <?php if($template->is_name == '1'){ ?>
                                
                                <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>
                                    <td style="font-size: 9pt">: <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?>
                                    </td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_father_name == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Father's Name</td>
                                   <td style="font-size: 9pt">:  <?php echo $student_value['father_name']; ?></td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_mother_name == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Mother's Name</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['mother_name']; ?></td>
                               </tr>
                            
                            <?php } ?>

                            <?php if($template->is_student_house == '1'){ ?>
                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Student House</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['house_name']; ?></td>
                               </tr>
                            <?php } ?>
                             
                        </table>
                    
                    </td>
                        <td style="padding-left:20px">
                           <table>
                             <?php if($template->exam_session == "1"){ ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Session</td>
                                   <td style="font-size: 9pt"><?php
                                     $q = "select * from sessions where id = '$session_id' ";
                                     $xx = $this->db->query($q);
                                     $xxx = $xx->row_array();
                                    ?> : <?php  echo $xxx['session']; ?>
                                     </td>
                               </tr>
                                <?php
                                                }  
                                            ?>
                           <?php
                                if($template->is_roll_no == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Roll No.</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['roll_no']; ?></td>
                               </tr>
                           <?php }  ?>
                                <?php
                                if($template->is_class == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Class</td>
                                   <td style="font-size: 9pt">: <?php echo $g_data_set['name'] ?> </td>
                               </tr>
                           <?php } ?>
                            <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Date Of Birth</td>
                                   <td style="font-size: 9pt">:  <?php echo date($this->customlib->dateformat($student_value['dob']))
                                    ?></td>
                               </tr>
                              
                          </table>
                        </td>
                        <td>
                            <?php if($template->is_photo){ ?>
                                
                                <img src="<?php echo base_url($student_value['image'])?>"  style="height:80px;width:80px;border:0px solid grey">
                            
                            <?php } ?>
                          
                        </td>
                </tr>
                   
            </table>

            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                
                <tr style="background-color:#9bc2e6">
                            
                        <th rowspan="2" width="160px">SUBJECT NAME</th>

                        <?php
                            
                        $g_total = 0; $max_total = 0; $second_overall_percentage = 0;

                        foreach ($basic_exams as  $e) {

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
                                
                        <th colspan="<?php echo $colspan; ?>" style="text-align:center;padding:2px 5px;">
                            <?php echo strtoupper($e['exam']); ?> 
                        </th>
                                
                        <?php } ?>

                        <?php if($template->is_grade == '1'){ ?>
                        
                        <th>GRADE</th>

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
                                
                        <th style="text-align:center;padding:2px 5px;">TH.</th>
                        
                        <th style="text-align:center;padding:2px 5px;">PR.</th>
                        
                        <th style="text-align:center;padding:2px 5px;">TOTAL</th>
                                
                        <?php } ?>

                        <?php if($template->is_grade == '1'){ ?>
                        
                        <th>GRADE</th>

                        <?php } ?>
                          
                </tr>
                        
                <?php if($template->full_grade_marksheet == '0'){ ?>

                <tr style="background-color: #9bc2e6" >
                        
                        <th style="padding-bottom:7px;padding-top:7px;text-align:center;">MARKS</th>

                        <?php }

                        foreach ($basic_exams as  $e) {
                                    
                            $f = $f1 = $f2 = 0;

                            $_subject_wise_total_marks = 0;


                            foreach ($subjects as $s_for_total) {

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
                                    
                        <td style="text-align: center;">
                                                            
                            <?php echo floatval($f); ?>
                                                                     
                        </td>

                        <td style="text-align: center;">
                            
                            <?php if( floatval($f2) != 0){ echo floatval($f2); } ?>
                                                                     
                        </td>
                        
                        <td style="text-align: center;">
                            
                            <?php echo $_subject_wise_total_marks; ?>
                                
                        </td>
                        
                        <?php } } ?>
                        
                        <?php

                        if($template->full_grade_marksheet == '0'){ ?>
                          
                        <?php if($template->is_grade == '1'){ ?>
                                
                        <td style="text-align: center;"> - </td>

                        <?php } ?>
                        
                </tr>
                    
                <?php } ?>

                <!-- main subjects -->

                <?php $g_total = 0; $mm = 0; $exam_wise_total = 0;

                    $exam_group_id = $exam_group_id_id;

                    foreach ($subjects as $s) {

                        $is_available = matchByName($subjectLists,$s['name']);
                                
                        $sub_mm = $subject_wise_total = 0;

                        if($is_available == 0){ ?>

                        <tr>
                                    
                                <th style="padding-bottom:7px;padding-top:7px;"><?php echo $s['name'] ?></th>
                                    
                                <?php foreach ($basic_exams as  $ex) { ?>
                                            
                                <td style="text-align: center;">
                                    
                                    <?php

                                        $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                        $x_m = $this->db->query($x);

                                        $x_m_result =  $x_m->row_array();
                                        $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                        $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                        $y_m = $this->db->query($y);

                                        $y_m_result = $y_m->row_array();
                                        $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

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
                                                        
                                                        echo $gr['name'];
                                                    }
                                                } 

                                            }else{
                                                
                                                if(floatval($ob_mark['get_marks']) != 0 ){

                                                    echo formatTwoDigits(floatval($ob_mark['get_marks']));
                                                }

                                            }  

                                        ?>
                                                              
                                        </lable>
                                                        
                                        <?php }

                                        $subject_wise_total = floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);

                                        $g_total = $g_total + $subject_wise_total;

                                        $exam_wise_total = $exam_wise_total + $subject_wise_total;
                                                    
                                    ?>
                                                    
                                </td>
                                
                                <?php if(floatval($ob_mark['practical_marks']) != 0){ ?>

                                <td style="text-align:center;">
                                    
                                    <?php 

                                    if(floatval($ob_mark['practical_marks']) != 0){

                                        if($template->full_grade_marksheet == '1'){

                                            $per_mark = $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                                    
                                            foreach ($grade_data_set as  $gr) {
                                                        
                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                    echo $gr['name'];
                                                }
                                            } 

                                        }else{

                                            echo formatTwoDigits(floatval($ob_mark['practical_marks']));
                                        }
                                    
                                    } ?>

                                </td>

                                <?php } ?>
                                
                                <td style="text-align:center;">

                                    <?php

                                        if( floatval($ob_mark['project_marks']) != 0){ ?>
                                            
                                        <lable style="width:50px !important;display: inline-block;" >  
                                        
                                        <?php 

                                            if($ob_mark['project_marks'] != NUll  && floatval($ob_mark['project_marks'] ) != 0 ){

                                                $p_mark = $ob_mark['project_marks'];
                                                               
                                                if($template->full_grade_marksheet == '1'){

                                                    $per_mark = $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                    foreach ($grade_data_set as  $gr) {
                                                        
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                            echo $gr['name'];
                                                        }
                                                    } 

                                                }else{
                                                    
                                                    echo formatTwoDigits(floatval($ob_mark['project_marks']));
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
                                    
                                </td>
                                
                                <td style="text-align:center;">
                                    
                                    <?php echo formatTwoDigits($subject_wise_total); ?>
                                
                                </td>

                                <?php } ?>
                                
                                <?php if($template->is_grade == '1'){ ?>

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
                            
                                <?php } ?>
                                     
                        </tr>

                        <?php } ?>

                <?php } ?>

                <!-- main subjects -->

                <!-- skill subjects -->
                        
                <?php
                            
                    $g_total_skill = $max_total_skill = $_skill_subject_wise_total_marks = $subject_wise_total_skill = $max_total_skill_1 = 0;

                    foreach ($skill_subjects as  $s1) {

                        $is_skill_available = matchByName($subjectLists,$s1['name']);

                        if($is_skill_available == 0){ ?>

                        <tr>
                                
                                <th style="padding-bottom:7px;padding-top:7px;text-align:center;">
                                    
                                    <?php echo $s1['name']; ?>

                                </th>
                                
                                <?php foreach ($basic_exams as  $sex) { 

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$sex["id"]."' and subject_id = '".$s1['id']."'  order by id desc Limit 1";
                
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array(); ?>

                                <td style="text-align: center;">
                                    
                                    <?php

                                        $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$sex['id']."' ";

                                        $x_m = $this->db->query($x);

                                        $x_m_result =  $x_m->row_array();
                                        $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                        $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$sex['id']."'";

                                        $y_m = $this->db->query($y);

                                        $y_m_result =  $y_m->row_array();
                                        $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                        $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                        
                                        $ob_marks= $this->db->query($q_ob_marks);

                                        $ob_mark =  $ob_marks->row_array();
                                                        
                                        if($ob_mark['attendence'] == "absent"){
                                            
                                            echo "AB";
                                        
                                        }else{

                                            if(floatval($ob_mark['get_marks']) != 0 ){

                                                if($template->full_grade_marksheet == '1'){

                                                    $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                                    
                                                    foreach ($grade_data_set as  $gr) {
                                                        
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                            echo $gr['name'];
                                                        }
                                                    } 

                                                }else{
                                                    
                                                    if(floatval($ob_mark['get_marks']) != 0 ){

                                                        echo floatval($ob_mark['get_marks']);
                                                    }

                                                }
                                                               
                                            }else{
                                                                    
                                                echo "";
                                            }
                                                            
                                        if(isset($ob_mark['get_marks'])){
                                            
                                            $max_total_skill = $max_total_skill + $max_marks['max_marks'];
                                            
                                            $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'];
                                        }
                                                        

                                        $subject_wise_total_skill = floatval($ob_mark['get_marks']) + $subject_wise_total_skill;

                                        $_skill_subject_wise_total_marks = floatval($ob_mark['get_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['practical_marks']);
                                        
                                        ?>
                                                        
                                                                
                                        <?php } ?>
                                                        
                                    </td>                        

                                    <?php if(floatval($ob_mark['practical_marks']) != 0 ){ ?>

                                    <td style="text-align:center;">
                                            
                                        <?php 

                                        if(floatval($ob_mark['practical_marks']) != 0 ){

                                            if($template->full_grade_marksheet == '1'){

                                                $per_mark= $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                                            
                                                foreach ($grade_data_set as  $gr) {
                                                                
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                        echo $gr['name'];
                                                    }
                                                } 

                                            }else{

                                                echo floatval($ob_mark['practical_marks']);
                                            }
                                            
                                        } ?>
                                        
                                    </td>

                                    <?php } ?>
                                        
                                    <td style="text-align:center;">

                                        <?php

                                        if( floatval($ob_mark['project_marks']) != 0){  
                                                
                                            if($ob_mark['project_marks'] != NUll && floatval($ob_mark['project_marks']) != 0 ){

                                                $p_mark = $ob_mark['project_marks'];
                                                                       
                                                if($template->full_grade_marksheet == '1'){

                                                    $per_mark= $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                        
                                                    foreach ($grade_data_set as  $gr) {
                                                                
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                            echo $gr['name'];
                                                        }
                                                    } 

                                                }else{
                                                            
                                                    echo floatval($ob_mark['project_marks']);
                                                }
                                                
                                            }else{
                                                        
                                                $p_mark = 0;
                                                        
                                                echo "";
                                            }
                                                
                                        } ?>
                                            
                                    </td>
                                        
                                    <td style="text-align:center;">
                                        
                                        <?php echo $_skill_subject_wise_total_marks; ?>
                                    
                                    </td>

                                <?php } ?>
                                    
                                <?php if($template->is_grade == 1) { ?>
                                        
                                <td style="text-align: center;" >
                                    
                                    <?php
                                    
                                    $gr_match_value1 = 0;
                                             
                                    if($max_total_skill != 0){

                                        $gr_match_value1 = ($subject_wise_total_skill / $max_total_skill_1) * 100;
                                    }
                                           
                                    foreach ($grade_data_set as  $gr) {

                                        if($gr['mark_from'] >= $gr_match_value1 && $gr['mark_upto'] <= $gr_match_value1 ){
                                            
                                            echo $gr['name'];
                                        }
                                    } 
                                    

                                    ?>

                                </td>
                                        
                        </tr>
                                   
                    <?php } ?>
                
                <?php } } ?>    

                <!-- skill subjects -->

                <!-- GRAND TOTAL -->
                        
                <tr style="background-color: #9bc2e6" >

                            <th style="padding-bottom:7px;padding-top:7px;text-align:center;">GRAND TOTAL</th>
                            
                            <?php

                            foreach ($basic_exams as  $exa) { 
                                    
                                $sub_wise_total = $sub_wise_prec_total = $sub_wise_proj_total = $first_exam_subjects_total_marks = 0;
                                
                                $t_l = $percentage = 0; $colspan = 3;

                                foreach ($all_subjects as $sub) {

                                    if($sub['add_to_result'] == 1) {

                                        $is_available = matchByName($subjectLists,$sub['name']);

                                        if($is_available == 0){

                                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                            $query_max_marks = $this->db->query($q_max_marks);

                                            $max_marks =  $query_max_marks->row_array();

                                            if(floatval($max_marks['practical_marks'])==0){

                                                $colspan = 3;
                                            }

                                            $first_exam_subjects_total_marks = $first_exam_subjects_total_marks+$max_marks['max_marks']+$max_marks['practical_marks']+$max_marks['project_marks'];

                                                // add only main subjects and evalaution

                                                $t_l           += $max_marks['max_marks'];
                                                $t_l_practical += $max_marks['practical_marks'];
                                                $t_l_project   += $max_marks['project_marks'];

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
                                        
                                                if($ob_mark['attendence'] == "absent"){
                                                        
                                                    echo "A";
                                                    
                                                }else{ 
                                                                       
                                                    $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'];

                                                    // subject wise grand total

                                                    $sub_wise_prec_total= $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                    $sub_wise_proj_total= $sub_wise_proj_total + $ob_mark['project_marks'];
                                                }

                                        }
                                
                                    } 

                                }

                            ?>
                            
                            <td style="text-align: right; padding-right: 10px;" colspan="<?php echo $colspan; ?>">
                                
                                <?php 

                                if($template->full_grade_marksheet == '1'){
                                    
                                    $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                    foreach ($grade_data_set as  $gr) {
                                        
                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                            
                                            echo $gr['name'];
                                        }
                                    } 
                                
                                }else{

                                    echo floatval($sub_wise_total) .'/'. $first_exam_subjects_total_marks;
                                    
                                    $percentage = get_percentage($first_exam_subjects_total_marks,$sub_wise_total);

                                } ?> 

                            </td>
                                      
                            <?php } ?>
                            
                            <?php
                                
                                $ses_data  = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                
                                $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                
                                $this->db->where($ses_stud_id);
                                
                                $ll = $this->db->update('student_session',$ses_data);

                            ?>

                </tr>

                <!-- GRAND TOTAL -->

                <!-- PERCENTAGE -->

                <tr style="background-color: #9bc2e6" >

                            <th style="padding-bottom:7px;padding-top:7px;text-align:center;">PERCENTAGE</th>
                            
                            <?php
                                  foreach ($basic_exams as  $exa) {
                                    
                                    $sub_wise_total = 0; $sub_wise_prec_total = 0; $sub_wise_proj_total = 0;$t_l = 0;$exam_subjects_total_marks = 0; $colspan = 3;
                                         
                                    foreach ($subjects as $sub) {

                                            $is_available = matchByName($subjectLists,$sub['name']);

                                            if($is_available == 0){

                                             $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
            
                                                $query_max_marks= $this->db->query($q_max_marks);

                                                $max_marks =  $query_max_marks->row_array();

                                                if(floatval($max_marks['practical_marks'])==0){

                                                    $colspan = 3;
                                                }

                                                $exam_subjects_total_marks = $exam_subjects_total_marks + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                                $t_l += $max_marks['max_marks'];
                                                $t_l_practical += $max_marks['practical_marks'];
                                                $t_l_project += $max_marks['project_marks'];

                                                

                                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$exa['id']."' ";

                                                    $x_m= $this->db->query($x);

                                                    $x_m_result =  $x_m->row_array();
                                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];



                                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                                    $y_m= $this->db->query($y);

                                                    $y_m_result =  $y_m->row_array();
                                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];



                                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                                    $ob_marks= $this->db->query($q_ob_marks);

                                                    $ob_mark =  $ob_marks->row_array();

                                                    if($ob_mark['attendence'] == "absent"){
                                                        
                                                        echo "Absent";
                                                    
                                                    } else{ 
                                                       
                                                        $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'];

                                                        $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                        $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                                    
                                                    }
                                            }
                                        }
                                 ?>
                                    
                                        <td style="text-align:right;padding-right: 10px;" colspan="<?php echo $colspan; ?>">
                                            
                                            <lable>
                                            
                                            <?php 

                                                if($template->full_grade_marksheet == '1'){
                                                    
                                                    $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                                    foreach ($grade_data_set as  $gr) {
                                                        
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                            echo $gr['name'];
                                                        }
                                                    } 
                                                
                                                }else{
                                                            
                                                    $subwise_total =  floatval($sub_wise_total);

                                                    echo $first_overall_percentage = get_percentage($exam_subjects_total_marks,$subwise_total).'%';

                                                } ?>

                                            </lable>

                                        </td>
                                      
                                    
                                 <?php
                             } 

                            ?>
                             
                            <?php
                                
                                $ses_data = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                
                                $ses_stud_id = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                
                                $this->db->where($ses_stud_id);
                                
                                $ll = $this->db->update('student_session',$ses_data);

                            ?>
                                        
                </tr>

                <!-- PERCENTAGE -->
                    
            </table>

            <table width="100%" style="padding-bottom:60px;page-break-after: always;">
                
                <tr>
                        
                    <td style="font-size:9pt;padding-bottom:10px;padding-left:10px;text-align:left;" colspan="2">

                        <strong>Result :</strong> 
                        
                        <?php 
                                
                            if($first_percentage > $min_pass_percent){

                                echo "Pass";
                                
                            }else{
                                    
                                echo "Failed";
                            } 
                        ?>
                        
                    </td>

                    <td style="font-size:9pt;padding-bottom:10px;padding-left:10px;text-align:right;" colspan="2">
                        
                        <strong>Percentage:</strong> : <?php echo $percentage; ?><br>
                    
                    </td>
                                   
                </tr>
            
            </table>

            <!-- Second Block -->

            <!-- second marksheet start -->

            <table width="100%" style="height:40%; padding-top:10px;" >
                
                <tr>
                    <br>
                    <td>
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt">
                            DISE CODE:- <?php if($template->dise_code != "") echo $template->dise_code; ?>
                        </p>
                        <?php } ?>
                    </td>
                    <td style="text-align: center;">
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt;text-align: center;">
                            (<?php if($template->affiliated_title != "") echo $template->affiliated_title; ?>)
                        </p>
                        <?php } ?>
                    </td>
                    <td style="text-align: right;">
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt;float: right;">
                            Reg No:- <?php if($template->reg_no != "") echo $template->reg_no; ?>
                        <p>
                        <?php } ?>
                    </td>
                </tr>
                    
            </table>

            <table width="100%">
                
                <tr style="margin-top:100pt;border:0px solid lightgrey">
                        <td style="width:100px;" >
                            
                            <?php if ($template->left_logo) { ?>
                                                
                            <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                        <td colspan="2" >
                            <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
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
                                       
                                   </td>
                                </tr>
                             
                            </table>
                             <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr style="margin-top:150px; padding-bottom: 10px;">
                                   <td style="text-align: center;">
                                        <h6 style="color:#000;text-align: center;font-size:10pt" >
                                             <?php if($template->title != "") echo $template->title; ?>
                                        </h6>
                                       
                                   </td>
                                </tr>
                             
                            </table>
                            
                        </td>
                        <td style="width:100px;" >
                            
                            <?php if ($template->right_logo) { ?>
                                                
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                </tr>

            </table>
            
            <table width="100%"  width="100%" cellspacing="1" cellpadding="1" border="0">
                <tr style="margin-top:0px">
                    <td style="text-align: center;background-color: #001c66; padding-top: 2px; padding-bottom: 2px;">
                        <h3 style="color:#fff;text-align: center;" >
                                            
                            <?php if($template->exam_session == "1"){ ?>
                                
                                <?php echo $template->exam_name; ?>

                            <?php } ?>
                        
                        </h3>
                                       
                    </td>
                </tr>
            </table>
            
            <table width="100%" style="margin-top:8px;border-top:0px solid lightgrey ;" >
                    
                <tr>
                    <td style="padding-left:20px">
                        
                        <table>
                            
                            <?php if($template->is_admission_no == '1'){ ?>
                               
                                <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">SR No.</td>
                                    <td style="font-size: 9pt">: <?php echo $student_value['admission_no']; ?></td>
                                </tr>
                            
                            <?php  } ?>
                            
                            <?php if($template->is_name == '1'){ ?>
                                
                                <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>
                                    <td style="font-size: 9pt">: <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?>
                                    </td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_father_name == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Father's Name</td>
                                   <td style="font-size: 9pt">:  <?php echo $student_value['father_name']; ?></td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_mother_name == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Mother's Name</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['mother_name']; ?></td>
                               </tr>
                            
                            <?php } ?>

                            <?php if($template->is_student_house == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Student House</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['house_name']; ?></td>
                               </tr>

                            <?php } ?>
                             
                        </table>
                    
                    </td>
                        <td style="padding-left:20px">
                           <table>
                             <?php if($template->exam_session == "1"){ ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Session</td>
                                   <td style="font-size: 9pt"><?php
                                     $q = "select * from sessions where id = '$session_id' ";
                                     $xx = $this->db->query($q);
                                     $xxx = $xx->row_array();
                                    ?> : <?php  echo $xxx['session']; ?>
                                     </td>
                               </tr>
                                <?php
                                                }  
                                            ?>
                           <?php
                                if($template->is_roll_no == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Roll No.</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['roll_no']; ?></td>
                               </tr>
                           <?php }  ?>
                                <?php
                                if($template->is_class == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Class</td>
                                   <td style="font-size: 9pt">: <?php echo $g_data_set['name'] ?> </td>
                               </tr>
                           <?php } ?>
                            <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Date Of Birth</td>
                                   <td style="font-size: 9pt">:  <?php echo date($this->customlib->dateformat($student_value['dob']))
                                    ?></td>
                               </tr>
                              
                          </table>
                        </td>
                        <td>
                            <?php if($template->is_photo){ ?>
                                
                                <img src="<?php echo base_url($student_value['image'])?>"  style="height:80px;width:80px;border:0px solid grey">
                            
                            <?php } ?>
                          
                        </td>
                </tr>
                   
            </table>

            <table width="100%"  width="100%" cellspacing="1" cellpadding="1" border="0">
                <tr style="margin-top:0px">
                    <td style="text-align: center;background-color: #001c66;">
                        <h3 style="text-align:center;color:white;">Annual Report Card</h3>
                    </td>
                </tr>
            </table>

            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                    <tr style="background-color:#9bc2e6">
                            
                        <th width="160px" style="padding:8px;">SUBJECT NAME</th>

                        <?php
                            
                        $g_total = 0; $max_total = 0; $no_of_exam = 0;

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
                                
                        <th colspan="<?php echo $colspan; ?>" style="text-align:center;padding:2px 5px;">

                            <?php echo strtoupper($e['exam']); ?> 
                        
                        </th>
                                
                        <?php } } ?>

                        <?php if($template->is_grade == '1'){ ?>
                        
                        <th>GRADE</th>

                        <?php } ?>


                        <th>
                            <?php
                            
                            if ($class_number['class_number'] > 6) {
                                
                                echo "TOTAL (AVERAGE)";
                            
                            } else {
                                
                                echo "TOTAL";
                            }
                            
                            ?>
                            
                        </th>
                          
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

                        <?php if($template->is_grade == '1'){ ?>
                        
                        <th>GRADE</th>

                        <?php } ?>
                          
                    </tr>
                        
                    <?php if($template->full_grade_marksheet == '0'){ ?>

                    <tr style="background-color: #9bc2e6" >
                        
                        <th style="padding-bottom:7px;padding-top:7px;text-align:center;">MARKS</th>

                        <?php } 

                        foreach ($exams as  $e) {

                            if($e['exam_type'] == 2){

                                $no_of_exam++;
                                    
                            $f = $f1 = $f2 = 0;

                            $_subject_wise_total_marks = 0;


                            foreach ($subjects as $s_for_total) {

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
                            
                            <?php 

                            if ($class_number['class_number'] > 6) {

                                echo $max_total / $no_of_exam;

                            }else{

                                echo $max_total;

                            } ?>
                    
                        </td>
                        
                        <?php

                        if($template->full_grade_marksheet == '0'){ ?>
                          
                        <?php if($template->is_grade == '1'){ ?>
                                
                        <td style="text-align: center;"> - </td>

                        <?php } ?>
                        
                    </tr>
                    
                    <?php } ?>

                    <!-- main subjects -->
 
                    <?php $g_total = 0; $mm = 0; $exam_wise_total = 0; $exam_wise_total_marks = 0; $examWiseNumber = 0; $exam_count = 0; $total_average = 0; $exam_list = array();

                        $exam_group_id = $exam_group_id_id;

                        foreach ($all_subjects as $s) {

                            if ($s['add_to_result'] == 0 || $s['add_to_result'] == 1) {

                            $is_available = matchByName($subjectLists,$s['name']);
                                
                            $sub_mm = $subject_wise_total = 0;

                            if($is_available == 0){ ?>

                            <tr>
                                    
                                <th style="padding-bottom:7px;padding-top:7px;"><?php echo $s['name'] ?></th>
                                    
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

                                    ?>

                                    <?php 
                                    
                                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
            
                                        $query_max_marks = $this->db->query($q_max_marks);

                                        $max_marks =  $query_max_marks->row_array();

                                        $mm = $max_marks['max_marks'] + $mm  + $max_marks['practical_marks'];
                                        
                                        $sub_mm = $max_marks['max_marks'] + $sub_mm  + $max_marks['practical_marks'];
                                                    
                                    ?>

                                    <?php
                                        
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

                                        if ($s['add_to_result'] == 1) {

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
                                
                                <?php if($template->is_grade == '1'){ ?>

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
                            
                                <?php } ?>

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
                                     
                            </tr>

                            <?php $exam_wise_total = 0; $examWiseNumber = 0; $exam_count = 0; $exam_list = []; ?>

                            <?php } ?>

                    <?php } } ?>

                    <!-- main subjects -->

                    <!-- GRAND TOTAL -->
                        
                    <tr style="background-color: #9bc2e6" >

                            <th style="padding-bottom:7px;padding-top:7px;text-align:center;">
                                GRAND TOTAL
                            </th>
                            
                            <?php $subjects_total_marks = 0;

                            foreach ($exams as  $exa) { 

                                if($exa['exam_type'] == 2){
                                    
                                $sub_wise_total = 0; $sub_wise_prec_total = 0; $sub_wise_proj_total = 0; $exam_subjects_total_marks = 0; $over_all_max_marks = 0;
                                
                                $t_l = 0; $percentage = 0; $colspan = 3;

                                foreach ($all_subjects as $sub) {

                                    if ($sub['add_to_result'] == 1) {

                                        $is_available = matchByName($subjectLists,$sub['name']);

                                        if($is_available == 0){

                                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                        
                                            $query_max_marks = $this->db->query($q_max_marks);

                                            $max_marks =  $query_max_marks->row_array();

                                            if(floatval($max_marks['practical_marks'])==0){

                                                $colspan = 3;
                                            }

                                            $exam_subjects_total_marks = $exam_subjects_total_marks + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                            $subjects_total_marks += $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                            if($max_marks['add_to_result'] == 1){ 

                                            // add only main subjects and evalaution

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
                                }

                            ?>
                            
                            <td style="text-align: right; padding-right: 10px;" colspan="<?php echo $colspan; ?>">
                                
                                <?php 

                                if($template->full_grade_marksheet == '1'){
                                    
                                    $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                    foreach ($grade_data_set as  $gr) {
                                        
                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                            
                                            echo $gr['name'];
                                        }
                                    } 
                                
                                }else{

                                    //echo floatval($sub_wise_total) .'/'. $t_l;

                                    echo floatval($sub_wise_total) .'/'. $exam_subjects_total_marks;
                                    
                                    $percentage = get_percentage($exam_subjects_total_marks,$sub_wise_total);

                                } ?>

                            </td>
                                      
                            <?php } } ?>
                            
                            <td style="text-align:center;">

                                <?php 

                                if ($class_number['class_number'] > 6) {


                                    echo $total_average . '/' . ($subjects_total_marks / $count);

                                }else{

                                    echo formatTwoDigits($exam_wise_total_marks) .'/'. $subjects_total_marks;

                                } ?>

                            </td>
                            
                            <?php
                                
                                $ses_data  = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                
                                $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                
                                $this->db->where($ses_stud_id);
                                
                                $ll = $this->db->update('student_session',$ses_data);

                            ?>

                    </tr>

                    <!-- GRAND TOTAL -->

                    <!-- PERCENTAGE -->

                    <tr style="background-color: #9bc2e6" >

                            <th style="padding-bottom:7px;padding-top:7px;text-align:center;">PERCENTAGE</th>
                            
                            <?php
                                  foreach ($exams as  $exa) {

                                    if($exa['exam_type']==2){
                                    
                                    $sub_wise_total = 0; $sub_wise_prec_total = 0; $sub_wise_proj_total = 0;$t_l = 0;$exam_subjects_total_marks = 0; $colspan = 3;
                                         
                                    foreach ($subjects as $sub) {

                                        if ($sub['add_to_result'] == 0 || $sub['add_to_result'] == 1) {

                                            $is_available = matchByName($subjectLists,$sub['name']);

                                            if($is_available == 0){

                                             $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
            
                                                $query_max_marks= $this->db->query($q_max_marks);

                                                $max_marks =  $query_max_marks->row_array();

                                                if(floatval($max_marks['practical_marks'])==0){

                                                    $colspan = 3;
                                                }

                                                $exam_subjects_total_marks = $exam_subjects_total_marks + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                                                $t_l += $max_marks['max_marks'];
                                                $t_l_practical += $max_marks['practical_marks'];
                                                $t_l_project += $max_marks['project_marks'];

                                                
                                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$exa['id']."' ";

                                                $x_m = $this->db->query($x);

                                                $x_m_result =  $x_m->row_array();
                                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];
                                                
                                                $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                                $y_m = $this->db->query($y);

                                                $y_m_result =  $y_m->row_array();
                                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                                $ob_marks= $this->db->query($q_ob_marks);

                                                $ob_mark =  $ob_marks->row_array();

                                                if($ob_mark['attendence'] == "absent"){
                                                        
                                                    echo "Absent";
                                                    
                                                } else{ 
                                                       
                                                    $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'];

                                                    $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                    $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                                    
                                                }
                                            }
                                        }
                                    }
                                 ?>
                                    
                                    <td style="text-align:right;padding-right: 10px;" colspan="<?php echo $colspan; ?>">
                                            
                                        <lable>
                                            
                                            <?php 

                                            if($template->full_grade_marksheet == '1'){
                                                    
                                                $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                                foreach ($grade_data_set as  $gr) {
                                                        
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                            
                                                        echo $gr['name'];
                                                    }
                                                } 
                                                
                                            }else{
                                                            
                                                $subwise_total =  floatval($sub_wise_total);

                                                echo get_percentage($exam_subjects_total_marks,$subwise_total).'%';

                                            } ?>

                                        </lable>

                                    </td>
                                      
                                    
                                 <?php
                            } } 

                            ?>

                            <td style="text-align:center;">

                                <?php //echo formatTwoDigits($exam_wise_total_marks) .'/'. $subjects_total_marks; ?>
                             
                                <?php echo get_percentage($subjects_total_marks,$exam_wise_total_marks) . '%';
                                $overall_percentage = get_percentage($subjects_total_marks,$exam_wise_total_marks); ?>

                            </td>
                             
                            <?php
                                
                                $ses_data = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                
                                $ses_stud_id = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                
                                $this->db->where($ses_stud_id);
                                
                                $ll = $this->db->update('student_session',$ses_data);

                            ?>
                                        
                    </tr>

                    <!-- PERCENTAGE -->

                    
            </table>

            <table width="100%" style="padding-bottom:10px;">

                    <tr>
                        
                        <td style="font-size:9pt;padding-bottom:10px;padding-left:10px;">
                            <strong>Result Date</strong> : <?php  echo $template->date; ?>
                        </td>
                        
                        <td style="font-size:9pt;padding-bottom:10px;padding-left:10px;">

                            <strong>Result :</strong> 
                        
                            <?php 
                                
                                if($overall_percentage > '33.33'){

                                    echo "Pass";
                                
                                }else{
                                    
                                    echo "Failed";
                                } 
                            ?>
                        
                        </td>

                        <td style="font-size:9pt;padding-bottom:10px;">
                            <strong>Percentage:</strong> : <?php echo $overall_percentage.'%'; ?><br>
                        </td>
                        
                        <td style="font-size:9pt;padding-bottom:10px;text-align:right;padding-right:10px;">

                            <strong>Overall Grades</strong> : 

                            <?php
                                            
                                $gr_match_value = $overall_percentage;

                                #echo "<pre>";print_r($grade_data_set);
                                        
                                foreach ($grade_data_set as  $gr) {
                                            
                                    if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value ){
                                                
                                        echo $gr['name'];
                                    }
                                } 
                            ?>

                        </td>
                                   
                    </tr> 
                    
                </table>
                
                <table width="100%" style="page-break-after: always;">


                    <tr>
                        <td style="font-size:9pt;padding-bottom:10px;padding-left:10px;padding-bottom:100px;" colspan="3">
                        
                            <strong>Class Teacher's Remarks :</strong> 
                        
                            <?php echo $ss_id['class_teacher_remarks']; ?>
                        
                        </td>
                                   
                    </tr>
                    
                    <tr>
                        <td style="font-weight:bold;font-size:9pt;width:80px;text-align:left;padding-left:10px;">
                            
                            <?php if($g_data_set['class_teacher_signature'] != ""){ ?>
                                    
                                <img src="<?php echo base_url('uploads/marksheet/' . $g_data_set['class_teacher_signature']); ?>" width="100" height="50">  
                            
                            <?php  }  ?>

                            <br>
                            
                            Class Teacher Signature

                            <br>
                        
                        </td>
                        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align:center;">
                            
                            <?php if($template->middle_sign != "" ){ ?>

                                <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>" width="100" height="50">
                            
                            <?php } ?>

                            <br>
                            
                            Parent Signature

                            <br>
                        
                        </td>
                        <td style="font-weight:bold;font-size:9pt;width:80px;text-align:right;padding-right:10px;">
                            
                            <?php if($template->right_sign != "" ){ ?>

                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>" width="100" height="50">
                            
                            <?php } ?>
                        
                            <br>
                            
                            Principal Signatureew

                            <br>

                        </td>
                    </tr>
                   
                </table>

            <!-- second marksheet end -->

            <!-- second page start -->

            <div style="width:100%;margin:0 auto;border:1px solid #011d66;page-break-after:always;">

                <table width="100%" style="height:40%; padding-top:10px;" >
                
                <tr>
                    <br>
                    <td>
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt">
                            DISE CODE:- <?php if($template->dise_code != "") echo $template->dise_code; ?>
                        </p>
                        <?php } ?>
                    </td>
                    <td style="text-align: center;">
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt;text-align: center;">
                            (<?php if($template->affiliated_title != "") echo $template->affiliated_title; ?>)
                        </p>
                        <?php } ?>
                    </td>
                    <td style="text-align: right;">
                        <?php if($_SESSION['db_user'] !== 'u517617940_jaindhscholdj'){ ?>
                        <p style="color:grey;font-weight:bold;font-size:8pt;float: right;">
                            Reg No:- <?php if($template->reg_no != "") echo $template->reg_no; ?>
                        <p>
                        <?php } ?>
                    </td>
                </tr>
                    
            </table>

            <table width="100%">
                
                <tr style="margin-top:100pt;border:0px solid lightgrey">
                        <td style="width:100px;" >
                            
                            <?php if ($template->left_logo) { ?>
                                                
                            <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                        <td colspan="2" >
                            <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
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
                                       
                                   </td>
                                </tr>
                             
                            </table>
                             <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr style="margin-top:150px; padding-bottom: 10px;">
                                   <td style="text-align: center;">
                                        <h6 style="color:#000;text-align: center;font-size:10pt" >
                                             <?php if($template->title != "") echo $template->title; ?>
                                        </h6>
                                       
                                   </td>
                                </tr>
                             
                            </table>
                            
                        </td>
                        <td style="width:100px;" >
                            
                            <?php if ($template->right_logo) { ?>
                                                
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            
                            <?php } ?>
                           
                        </td>
                </tr>

            </table>
            
            <table width="100%"  width="100%" cellspacing="1" cellpadding="1" border="0">
                <tr style="margin-top:0px">
                    <td style="text-align: center;background-color: #001c66; padding-top: 2px; padding-bottom: 2px;">
                        <h3 style="color:#fff;text-align: center;" >
                                            
                            <?php if($template->exam_session == "1"){ ?>
                                
                                <?php echo $template->exam_name; ?>

                            <?php } ?>
                        
                        </h3>
                                       
                    </td>
                </tr>
            </table>
            
            <table width="100%" style="margin-top:8px;border-top:0px solid lightgrey ;" >
                    
                <tr>
                    <td style="padding-left:20px">
                        
                        <table>
                            
                            <?php if($template->is_admission_no == '1'){ ?>
                               
                                <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">SR No.</td>
                                    <td style="font-size: 9pt">: <?php echo $student_value['admission_no']; ?></td>
                                </tr>
                            
                            <?php  } ?>
                            
                            <?php if($template->is_name == '1'){ ?>
                                
                                <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>
                                    <td style="font-size: 9pt">: <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?>
                                    </td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_father_name == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Father's Name</td>
                                   <td style="font-size: 9pt">:  <?php echo $student_value['father_name']; ?></td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_mother_name == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Mother's Name</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['mother_name']; ?></td>
                               </tr>
                            
                            <?php } ?>

                            <?php if($template->is_student_house == '1'){ ?>

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Student House</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['house_name']; ?></td>
                               </tr>

                            <?php } ?>
                             
                        </table>
                    
                    </td>
                        <td style="padding-left:20px">
                           <table>
                             <?php if($template->exam_session == "1"){ ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Session</td>
                                   <td style="font-size: 9pt"><?php
                                     $q = "select * from sessions where id = '$session_id' ";
                                     $xx = $this->db->query($q);
                                     $xxx = $xx->row_array();
                                    ?> : <?php  echo $xxx['session']; ?>
                                     </td>
                               </tr>
                                <?php
                                                }  
                                            ?>
                           <?php
                                if($template->is_roll_no == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Roll No.</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['roll_no']; ?></td>
                               </tr>
                           <?php }  ?>
                                <?php
                                if($template->is_class == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Class</td>
                                   <td style="font-size: 9pt">: <?php echo $g_data_set['name'] ?> </td>
                               </tr>
                           <?php } ?>
                            <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Date Of Birth</td>
                                   <td style="font-size: 9pt">:  <?php echo date($this->customlib->dateformat($student_value['dob']))
                                    ?></td>
                               </tr>
                              
                          </table>
                        </td>
                        <td>
                            <?php if($template->is_photo){ ?>
                                
                                <img src="<?php echo base_url($student_value['image'])?>"  style="height:80px;width:80px;border:0px solid grey">
                            
                            <?php } ?>
                          
                        </td>
                </tr>
                   
            </table>
                <table width="100%" cellpadding="0" border="1" cellspacing="0" style="border-collapse: collapse;">
                    
                    <tr>
                        <td width="50%" style="background-color:#9bc2e6;text-align:center;padding:3px;font-weight:bold;">
                            <!-- COCURRICULAM / BEHAVIOURS PERFORMANCE -->
                            PERSONAL AND SOCIAL QUALITIES
                        </td>

                        <td width="50%" style="background-color:#9bc2e6;text-align:center;padding:3px;font-weight:bold;">
                            ATTENDANCE
                        </td>
                    </tr>

                    <tr>
                        <td style="text-align:center;padding:0px;font-weight:bold;">
                            
                            <!-- PERSONAL AND SOCIAL QUALITIES -->
                            
                            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                               
                                <tr style="background-color:#9bc2e6">
                                  <th width="160px" style="padding:5px;">SUBJECT NAME</th>
                                  <?php
                                     $g_total = 0; $max_total = 0; $no_of_exam = 0;
                                     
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
                                     
                                        $query_max_marks = $this->db->query($q_max_marks);
                                     
                                        $max_marks =  $query_max_marks->row_array();
                                     
                                        if(floatval($v1) == 0){
                                     
                                            $colspan = 3;
                                        }
                                     
                                    ?>
                                    
                                    <th colspan="<?php echo $colspan; ?>" style="text-align:center;padding:2px 5px;">
                                        <?php echo strtoupper($e['exam']); ?> 
                                    </th>
                                    
                                    <?php } } ?>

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

                               <!-- main subjects -->
                               
                                <?php $g_total = 0; $mm = 0; $exam_wise_total = 0; $exam_wise_total_marks = 0; $examWiseNumber = 0; $exam_count = 0; $total_average = 0; $exam_list = array();
                                  $exam_group_id = $exam_group_id_id;
                                  
                                foreach ($social_qualities as $s) {
                                  
                                    $is_available = matchByName($subjectLists,$s['name']);
                                          
                                    $sub_mm = $subject_wise_total = 0;
                                  
                                    if($is_available == 0){ ?>
                                
                                <tr>
                                  <th style="padding-bottom:7px;padding-top:7px;"><?php echo $s['name'] ?></th>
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
                                                 
                                     ?>
                                  <?php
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
                                     
                                     $exam_wise_total_marks = $exam_wise_total_marks + $subject_wise_total;
                                                 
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
                                  
                                  <?php if( floatval($ob_mark['project_marks']) != 0){ ?>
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
                                    
                                    <?php } ?>
                                    
                                    <td style="text-align:center;" colspan="3">
                                        
                                        <?php //echo formatTwoDigits($subject_wise_total); ?>

                                        <?php
                                            
                                        $gr_match_value = $subject_wise_total;
                                        
                                        foreach ($grade_data_set as  $gr) {
                                            
                                            if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value ){
                                                
                                                echo $gr['name'];
                                            }
                                        } 
                                        
                                        ?>
                                    
                                    </td>
                                  
                                    <?php } } ?>


                                </tr>
                               
                                <?php $exam_wise_total = 0; $examWiseNumber = 0; $exam_count = 0; $exam_list = []; ?>
                               
                                <?php } ?>
                               
                                <?php } ?>
                                
                                <!-- main subjects -->
                            
                            </table>

                            <!-- PERSONAL AND SOCIAL QUALITIES -->

                        </td>

                        <td style="text-align:center;padding:0px;">

                            <?php $totalPresentDays = $ss_id['present_days'] + $ss_id['february_days'] + $ss_id['march_days'] + $ss_id['april_days'] + $ss_id['may_days'] + $ss_id['june_days'] + $ss_id['july_days'] + $ss_id['august_days'] + $ss_id['september_days'] + $ss_id['october_days'] + $ss_id['november_days'] + $ss_id['december_days'];

                            $totalWorkingDays = $working_days['description'] + $working_days['february_working_days'] + $working_days['march_working_days'] + $working_days['april_working_days'] + $working_days['may_working_days'] + $working_days['june_working_days'] + $working_days['july_working_days'] + $working_days['august_working_days'] + $working_days['september_working_days'] + $working_days['october_working_days'] + $working_days['november_working_days'] + $working_days['december_working_days']; ?>
                            
                            <table width="100%" cellpadding="5" border="1" cellspacing="0" style="border-collapse: collapse;">
                                <tr style="background-color:#9bc2e6;">
                                    <th width="33.33%">Months</th>
                                    <th width="33.33%">Working Days</th>
                                    <th width="33.33%">Present Days</th>
                                </tr>
                                <tr>
                                    <th>January</th>
                                    <td><?php echo $working_days['description']; ?></td>
                                    <td><?php echo $ss_id['present_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>February</th>
                                    <td><?php echo $working_days['february_working_days']; ?></td>
                                    <td><?php echo $ss_id['february_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>March</th>
                                    <td><?php echo $working_days['march_working_days']; ?></td>
                                    <td><?php echo $ss_id['march_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>April</th>
                                    <td><?php echo $working_days['april_working_days']; ?></td>
                                    <td><?php echo $ss_id['april_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>May</th>
                                    <td><?php echo $working_days['may_working_days']; ?></td>
                                    <td><?php echo $ss_id['may_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>June</th>
                                    <td><?php echo $working_days['june_working_days']; ?></td>
                                    <td><?php echo $ss_id['june_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>July</th>
                                    <td><?php echo $working_days['july_working_days']; ?></td>
                                    <td><?php echo $ss_id['july_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>August</th>
                                    <td><?php echo $working_days['august_working_days']; ?></td>
                                    <td><?php echo $ss_id['august_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>September</th>
                                    <td><?php echo $working_days['september_working_days']; ?></td>
                                    <td><?php echo $ss_id['september_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>October</th>
                                    <td><?php echo $working_days['october_working_days']; ?></td>
                                    <td><?php echo $ss_id['october_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>November</th>
                                    <td><?php echo $working_days['november_working_days']; ?></td>
                                    <td><?php echo $ss_id['november_days']; ?></td>
                                </tr>
                                <tr>
                                    <th>December</th>
                                    <td><?php echo $working_days['december_working_days']; ?></td>
                                    <td><?php echo $ss_id['december_days']; ?></td>
                                </tr>
                                
                                <tr>
                                    <th>Total</th>
                                    <th><?php echo $totalWorkingDays; ?></th>
                                    <th><?php echo $totalPresentDays; ?></th>
                                </tr> 
                           
                            </table>

                        </td>
                    </tr>

                </table>

                <table width="100%" cellspacing="1" cellpadding="1" border="0" style="border-collapse:collapse;border:1px solid black">
                    
                    <tr style="margin-top:0px">
                        
                        <td style="text-align:center;background-color:#001c66;padding-top:2px;padding-bottom:2px;">
                            <h3 style="color:#fff;text-align:center;">
                                                    
                                <!-- NON-SCHOLASCTIC RECORD -->
                                SPORT AND PERFORMING ARTS
                                
                            </h3>
                        </td>

                    </tr>

                </table>

                <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                
                    <!-- first marksheet start -->

                    <tr style="background-color:#9bc2e6">

                        <?php
                                    
                            foreach ($exams as  $e) {
                                        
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

                                $max_marks = $query_max_marks->row_array();

                            ?>
                                            
                        <?php } ?>
                                      
                    </tr>
                                    
                    <?php if($template->full_grade_marksheet == '0'){ ?>

                    <tr style="background-color:#9bc2e6" >
                                    
                        <th style="padding-bottom:7px;padding-top:7px;text-align:center;">SUBJECTS</th>
                        <!-- MARKS -->

                        <?php }

                        foreach ($exams as  $e) {

                            if($e['exam_type'] == 2){

                                $f = $f1 = $f2 = 0;

                                $_subject_wise_total_marks = 0;

                                foreach ($subjects as $s_for_total) {

                                    $_is_available = matchByName($subjectLists,$s_for_total['name']);

                                    if($_is_available == 0){
                                    }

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
                                                        
                                <td style="text-align:center;padding:7px;" colspan="3">
                                                                                
                                    <?php //echo floatval($f); ?>
                                                                                         
                                                
                                    <?php if( floatval($f2) != 0){ 

                                        //echo floatval($f2); 

                                    } ?>
                                                                                       
                                    <b><?php echo strtoupper($e['exam']); ?></b>
                                                    
                                </td>

                                <?php
                                        
                            } } 

                        } ?>

                    </tr>

                    <!-- skill subjects -->
                                    
                    <?php 
                                        
                    $g_total_skill = $max_total_skill = $_skill_subject_wise_total_marks = $subject_wise_total_skill = $max_total_skill_1 = $total_obtained_marks = $exam_count = 0;

                    //echo "<pre>";print_r($sports_arts);
                    //echo "<pre>";print_r($subjectLists);
                    //exit;

                    foreach ($sports_arts as  $sports_arts) {

                        $is_sports_available = matchByName($subjectLists,$sports_arts['name']);

                        if($is_sports_available == 0){ ?>

                        <tr>
                                            
                            <th style="padding-bottom:7px;padding-top:7px;text-align:center;">
                                                
                                <?php echo $sports_arts['name']; ?>

                            </th>
                                            
                            <?php 

                            foreach ($exams as  $sex) {

                                if($sex['exam_type'] == 2){

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '" . $sex["id"] . "' and subject_id = '".$sports_arts['id']."'  order by id desc Limit 1";
                            
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array(); ?>

                                    <td style="text-align: center;" colspan="3">
                                                
                                    <?php

                                    $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$sex['id']."' ";

                                    $x_m = $this->db->query($x);

                                    $x_m_result =  $x_m->row_array();
                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$sports_arts['id']."' and exam_group_class_batch_exams_id = '".$sex['id']."'";

                                    $y_m = $this->db->query($y);

                                    $y_m_result =  $y_m->row_array();
                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                        
                                    $ob_marks= $this->db->query($q_ob_marks);

                                    $ob_mark =  $ob_marks->row_array();
                                                                    
                                    if($ob_mark['attendence'] == "absent"){
                                                            
                                        echo "AB";
                                                        
                                    }else{

                                        if(floatval($ob_mark['get_marks']) != 0 ){

                                            if($template->full_grade_marksheet == '1'){

                                                $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                                                    
                                                foreach ($grade_data_set as  $gr) {
                                                                        
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                            
                                                        echo $gr['name'];
                                                    }
                                                } 

                                            }else{
                                                                    
                                                if(floatval($ob_mark['get_marks']) != 0 ){

                                                    //echo floatval($ob_mark['get_marks']);
                                                }

                                            }
                                                                               
                                        }else{
                                                                                    
                                            echo "";
                                        }
                                                                            
                                        if(isset($ob_mark['get_marks'])){
                                                            
                                            $max_total_skill = $max_total_skill + $max_marks['max_marks'];
                                                            
                                            $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'];
                                        }
                                                        
                                        if ($sex['exam_type'] == 1) {
                                                                
                                            $exam_count++;
                                        }              

                                        $subject_wise_total_skill = floatval($ob_mark['get_marks']) + $subject_wise_total_skill;

                                        $_skill_subject_wise_total_marks = floatval($ob_mark['get_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['practical_marks']);

                                        $total_obtained_marks = $total_obtained_marks + $_skill_subject_wise_total_marks;

                                    } 

                                    if(floatval($ob_mark['practical_marks']) != 0 ){

                                                            
                                        if(floatval($ob_mark['practical_marks']) != 0 ){

                                            if($template->full_grade_marksheet == '1'){

                                                $per_mark= $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                                                            
                                                foreach ($grade_data_set as  $gr) {
                                                                                
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                                    
                                                        echo $gr['name'];
                                                    }
                                                } 

                                            }else{

                                                //echo floatval($ob_mark['practical_marks']);
                                            }
                                                            
                                        }  

                                    } 

                                    if( floatval($ob_mark['project_marks']) != 0){  
                                                                
                                        if($ob_mark['project_marks'] != NUll && floatval($ob_mark['project_marks']) != 0 ){

                                            $p_mark = $ob_mark['project_marks'];
                                                                                       
                                            if($template->full_grade_marksheet == '1'){

                                                $per_mark= $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                                        
                                                foreach ($grade_data_set as  $gr) {
                                                                                
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                                    
                                                        echo $gr['name'];
                                                    }
                                                } 

                                            }else{
                                                                            
                                                //echo floatval($ob_mark['project_marks']);
                                            }
                                                                
                                        }else{
                                                                        
                                            $p_mark = 0;
                                                                        
                                            echo "";
                                        }
                                                                
                                    } ?>

                                    <?php
                                                
                                        $gr_match_value = $_skill_subject_wise_total_marks;
                                            
                                        foreach ($grade_data_set as  $gr) {
                                                
                                            if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value ){
                                                    
                                                 echo $gr['name'];
                                            }
                                        } 
                                            
                                    ?>
                                                        
                                    <?php //echo $_skill_subject_wise_total_marks; ?>
                                                
                                </td>

                                <?php } ?>

                                <?php } ?>

                                <?php $total_obtained_marks = 0; ?>
                                                
                        </tr>
                                               
                    <?php } } ?>    

                    <!-- skill subjects -->

                    <!-- first marksheet end -->
                                
                </table>
                
                <?php $g_total = 0; ?>


            </table>

            </div>

            <!-- second Page end -->
        
        </div>

    <?php } ?>

<?php } ?>

</body>
</html>
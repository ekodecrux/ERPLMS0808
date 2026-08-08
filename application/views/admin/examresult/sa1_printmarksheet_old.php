<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SA1 AVG MARKSHEET</title>
    <style type="text/css">
    @media print {
        .pagebreak { page-break-before: always; } 
    }
    
    .background_img{ background-image: url('<?php echo base_url('uploads/marksheet/'.$template->background_img); ?>'); }

</style>
</head>
<body>

<?php $_total_exam_marks = 0; $total_obtained_marks = 0; $is_fail = ''; $check_final_result = 0; $failCount = 0;

    function get_percentage($total_number,$number){

        // Define the number and total
        $number = $number;  // The number you want to find the percentage of
        $total = $total_number;  // The total or the whole amount

        // Calculate the percentage
        $percentage = ($number / $total) * 100;

        return $percentage;
    }

    function formatTwoDigits($number) {
    
        return str_pad($number, 2, '0', STR_PAD_LEFT);
    }

    $gradeList = array();

    foreach ($grade_data_set as  $gr) {

        $gradeList[] = array('mark_upto' => $gr['mark_upto'],'name' => $gr['name']);

    }

    usort($gradeList, function($a, $b) {
        return $b['mark_upto'] <=> $a['mark_upto'];
    });

    $max_grade = $gradeList[0]['name'];

    if (empty($students)) { ?>

    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div> 

<?php } else{

    foreach ($students as $key => $student_value) {

        // Check if $key has changed
        if (isset($previousKey) && $previousKey !== $key) {
            
            unset($failCount); // Unset $failCount when $key changes
            
            $failCount = 0; // Optionally, you can reinitialize it to 0
        }
        
?>
        <style type="text/css">
                
            @page{padding: 0; margin:10px 10px 10px 10px; background-color:#FFF5EE; }
            @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width: 100%; margin: 0 auto;border:1px solid #011d66;"  class="<?php if($template->is_background_image==1){ if(!empty($template->background_img)){ echo "background_img"; } } ?>">
            
             <table width="100%"   style="height:40%; padding-top:10px;" >
                     <tr><br>
                        <td>
                           <p style="color:grey;font-weight:bold;font-size:8pt" >DISE CODE:- <?php if($template->dise_code != "") echo $template->dise_code; ?></p>
                        </td>
                        <td style="text-align: center;">
                            <p style="color:grey;font-weight:bold;font-size:8pt;text-align: center;" >(<?php if($template->affiliated_title != "") echo $template->affiliated_title; ?>)</p>
                        </td>
                        <td style="text-align: right;">
                            <p style="color:grey;font-weight:bold;font-size:8pt;float: right;" >Reg No:- <?php if($template->reg_no != "") echo $template->reg_no; ?><p>
                        </td>
                    </tr>
                    
                </table>
                 <table width="100%">
                    <tr style="margin-top:100pt;border:0px solid lightgrey">
                        <td style="width:100px;" >
                            <?php
                            if ($template->left_logo) {
                                ?>
                                
                                     <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                                <?php
                            }
                            ?>
                           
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
                            <?php
                                            if ($template->right_logo) {
                                                ?>
                                                
                                                     <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                                                <?php
                                            }
                                            ?>
                           
                        </td>
                      
                        
                        
                    </tr>
                </table>
                 <table width="100%"  width="100%" cellspacing="1" cellpadding="1" border="0" >
                                 <tr style="margin-top:0px">
                                   <td style="text-align: center;background-color: #001c66; padding-top: 2px; padding-bottom: 2px;">
                                        <h3 style="color:#fff;text-align: center;" >
                                            
                                            <?php
                                                if($template->exam_session == "1"){
                                                    ?>
                                                    <?php echo $template->exam_name ?>

                                                    <?php
                                                }  
                                            ?>
                                        </h3>
                                       
                                   </td>
                                </tr>
                            </table>
                <table width="100%" style="margin-top:8px;border-top:0px solid lightgrey ;" >
                    <tr  >
                        <td style="padding-left:20px">
                           <table>
                             <?php
                                if($template->is_admission_no == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">SR No.</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['admission_no']; ?></td>
                               </tr>
                           <?php  } ?>
                               <?php
                                if($template->is_name == '1'){
                                    ?>
                                     <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>
                                  
                                   <td style="font-size: 9pt">: <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?></td>

                               
                               </tr>
                                    <?php
                                } 
                               ?>
                                <?php
                                if($template->is_father_name == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Father's Name</td>
                                   <td style="font-size: 9pt">:  <?php echo $student_value['father_name']; ?></td>
                               </tr>
                           <?php } ?>
                            <?php
                                if($template->is_mother_name == '1'){
                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Mother's Name</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['mother_name']; ?></td>
                               </tr>
                           <?php } ?>
                             
                                <tr>

                                    <?php if($template->is_student_house == '1'){ ?>
                                            
                                    <td style="font-weight: bold;font-size: 9pt;width:150px">Student House</td>
                                    <td style="font-size: 9pt">: <?php echo $student_value['house_name']; ?></td>

                                    <?php } ?>

                                </tr>
                           
                            </table>
                        </td>
                         <td style="padding-left:20px">
                           <table>
                             <?php
                                                if($template->exam_session == "1"){
                                                    ?>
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
                            
                            <?php if($template->is_class == '1'){ ?>

                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Class</td>
                                   <td style="font-size: 9pt">: <?php  echo $g_data_set['name'] ?> </td>
                               </tr>
                            
                            <?php } ?>
                            
                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Date Of Birth</td>
                                   <td style="font-size: 9pt">:  
                                        <?php echo date($this->customlib->dateformat( $student_value['dob'] )); ?>
                                        
                                    </td>
                                </tr>
                              
                          </table>
                        </td>
                        <td>
                        
                            <?php if($template->is_photo){ ?>
                            
                            <img src="<?php echo base_url($student_value['image'])?>" style="height:80px;width:80px;border:0px solid grey">
                        
                            <?php } ?>
                          
                        </td>
                    </tr>
                   
                   
                </table>
                
                <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%"  style="width:100%;">
                    <thead>
                        <tr style="background-color:pink">
                            <th <?php if($template->full_grade_marksheet == '1') { ?>  style="width:41%" <?php } ?> <?php if($template->is_grade == 0) echo 'style="width:41%"'; ?> >
                                <br>&nbsp;<br/>SUBJECT NAME<br>&nbsp;
                            </th>
                            <?php
                                
                                //$exams = array_slice($exams, 3); //for sa1
                                $exam_i = 1;

                                //$exams = array_slice($exams, 3);

                                $exams = array_slice($exams, 0, 3); //for sa1

                                $g_total = $max_total = 0;

                                foreach ($exams as  $e) {

                                    //echo $e['exam_type'] . '_' . $e['examgroup_type'];exit();
                                   
                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  ";
            
                                    $query_max_marks= $this->db->query($q_max_marks);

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

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1";
            
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks = $query_max_marks->row_array();

                                    ?>

                                    <th <?php if($template->is_grade == 0) echo 'style="width:12%"'; ?> >
                                        
                                        <?php echo $e['exam'] ?> <br/><br/>

                                    <?php if($e['exam_type'] == '2' && $e['examgroup_type'] == 'sa1'){ ?>

                                    <lable style="width:50px !important;display:inline-block;border-left-style:1px;"> 
                                        Fa's Avg
                                    </lable>

                                    <?php } ?>

                                    <?php if($exam_i == '1' || $exam_i == '2' || $exam_i == '3'){ ?>
                                
                                    <lable style="width:50px !important;display:inline-block;border-left-style:1px;"> 
                                      
                                       <?php if (!empty($examgroup['subject_heading_1'])) {
                                            echo $examgroup['subject_heading_1'];
                                       }else{
                                            echo "TH.";
                                       } ?>
                                    
                                    </lable>

                                    <?php } ?>

                                    <?php if($exam_i == '1' || $exam_i == '2'){ ?> 
                                    
                                    <?php if( floatval($v1) != 0){ ?>
                                        
                                    <lable style="width:50px !important;display:inline-block;">
                                    
                                        <?php if (!empty($examgroup['subject_heading_2'])) {
                                           echo $examgroup['subject_heading_2'];
                                        }else{
                                            echo "O.";
                                        } ?>

                                    </lable>
                                    
                                    <?php } } ?> 

                                    <?php if($exam_i == '1' || $exam_i == '2'){

                                    if( floatval($v2) != 0){ ?>

                                        <lable style="width:50px !important;display:inline-block;">
                                            
                                            <?php if (!empty($examgroup['subject_heading_3'])) {
                                               echo $examgroup['subject_heading_3'];
                                            }else{
                                                echo "PR.";
                                            } ?>
                                        </lable> 
                                    
                                    <?php } } ?>

                                    <?php if($exam_i == '1' || $exam_i == '2'){

                                    if( floatval($v3) != 0){ ?>

                                    <lable style="width:50px !important;display: inline-block;">
                                        
                                        <?php if (!empty($examgroup['subject_heading_4'])) {
                                            echo $examgroup['subject_heading_4'];
                                        }else{
                                            echo "WR.";
                                        } ?>
                                    </lable>

                                    <?php } } ?> 
                                                                       
                                </th>
                                
                                <?php $exam_i++; } ?>
                            
                                <?php if($template->full_grade_marksheet == '0'){ ?>
                                    
                                    <th style="width: 11%">TOTAL</th>
                                
                                <?php }  ?>
                          
                            <?php if($template->is_grade == '1'){ ?>
                                
                                <th style="width: 9%">GRADE</th>

                            <?php } ?>
                          
                        </tr>
                        
                        <?php if($template->full_grade_marksheet == '0'){ ?>

                        <tr style="background-color: pink" >
                            
                            <th  style="padding-bottom: 7px; padding-top: 7px; text-align: center;">MARKS</th>

                        <?php }

                        $mmmax_marks = $fas_tot = $exam_count = $fasavg_max_tot = 0;

                        $exam_j = 1;

                        foreach ($exams as  $e) {
                                
                            $f = 0; $f1 = 0; $f2 = 0;

                            foreach ($subjects as $s_for_total) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' and subject_id =  ".$s_for_total['id'];
                
                                $query_max_marks = $this->db->query($q_max_marks);

                                $max_marks = $query_max_marks->result_array();

                                foreach ($max_marks as  $m_m_x) {

                                    //$_total_exam_marks = floatval($m_m_x['max_marks']);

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
                                }
                            }
                                                   
                            if($exam_j == '1' || $exam_j == '2'){
                                
                                $max_total = $max_total + $f + $f1 + $f2 + $f3;
                            
                            }else{
                                
                                $max_total = $max_total + $f;
                            }
                            

                            if($e['exam_type'] == '1' && $e['examgroup_type'] == 'sa1'){

                                $fas_tot = $fas_tot + $m_m_x['max_marks'] + $m_m_x['practical_marks'] + $m_m_x['project_marks'] + $m_m_x['written_marks'];
                            }

                            //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                
                            $query_max_marks= $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->row_array();

                            $mmmax_marks = $mmmax_marks + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                                  
                            //$_total_exam_marks = floatval( $max_marks['max_marks'] );
                                               
                            if($template->full_grade_marksheet == '0'){ ?>
                                    
                                <td style="text-align: center;">
                                
                                <?php if($e['exam_type'] == '2' && $e['examgroup_type'] == 'sa1'){ ?>

                                <lable style="width:50px !important;display:inline-block;border-left-style:1px;"> 
                                    <!-- Avg1 --> 
                                    <?php 

                                        echo $avg1 = $fas_tot / 2; 

                                    ?>
                                </lable>

                                <?php } ?>

                                <?php if($exam_j == '1' || $exam_j == '2' || $exam_j == '3'){ ?>
                                
                                <lable style="text-align: left;" >
                                    
                                    <?php 

                                        echo formatTwoDigits(floatval($f));
                                        
                                        if($e['exam_type'] == '2' && $exam_j == '3'){

                                            $fasavg_max_tot = $avg1 + floatval($f); 
                                        }

                                    ?>
                                
                                </lable>

                                <?php } ?>

                                <?php if($exam_j == '1' || $exam_j == '2'){ ?>

                                <lable style="text-align: left;" >
                                                            
                                    <?php if(floatval($f1) != 0 ){ echo formatTwoDigits(floatval($f1)); } ?>

                                </lable>

                                <?php } ?>

                                <?php if($exam_j == '1' || $exam_j == '2'){ ?>

                                <lable style="text-align: left;" >
                                                            
                                    <?php if( floatval($f2) != 0){ echo formatTwoDigits(floatval($f2)); } ?>
                                                                     
                                </lable>

                                <?php } ?>

                                <?php if($exam_j == '1' || $exam_j == '2'){ ?>

                                <lable style="text-align: left;" >
                                                            
                                    <?php if( floatval($f3) != 0){ echo formatTwoDigits(floatval($f3)); } ?>
                                                                     
                                </lable>

                                <?php } ?>
                            
                            </td>
                                       
                        <?php }  

                        $exam_j++;

                        } ?>

                        <?php if($template->full_grade_marksheet == '0'){ ?>

                            <td style="text-align: center;">
                                <!-- $avg1 -->
                                <?php echo $fasavg_max_tot; ?>
                                    
                            </td>
                        
                        <?php }  

                        if($template->full_grade_marksheet == '0'){ ?>
                          
                               
                            <?php if($template->is_grade == '1'){ ?>
                                
                                <td style="text-align: center;">
                                    <?php echo $max_grade; ?>
                                </td>


                            <?php } ?>

                        </tr>
                        
                        <?php } ?>

                        <?php
                            $g_total = $mm = $fas_avg_mark = $tot_avg_mark = 0;

                            $grandtot_avg = array();

                            foreach ($subjects as  $s) {

                            $sub_mm = 0; $subject_wise_total = 0; $subjectwise_max_marks_tot = $sub_fas_max_tot = 0;

                            if($s['is_available'] != 1){

                            ?>
                                <tr>
                                    <th style="padding-bottom: 7px; padding-top: 7px;">
                                       <?php echo $s['name'] ?>
                                    </th>
                                    <?php $exam_attendance_status = '';

                                    $exam_k = 1;

                                    foreach ($exams as $ex) { ?>
                                        
                                        <td style="text-align: center;">
                                            
                                            <?php

                                                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                                $x_m = $this->db->query($x);

                                                $x_m_result =  $x_m->row_array();
                                                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                                $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                                $y_m= $this->db->query($y);

                                                $y_m_result =  $y_m->row_array();
                                                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                                $subjectwise_max_marks_tot  = $subjectwise_max_marks_tot + $y_m_result['max_marks'] + $y_m_result['theory_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];


                                                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                $ob_marks= $this->db->query($q_ob_marks);

                                                $ob_mark =  $ob_marks->row_array();

                                                //$ob_mark['written_marks'];

                                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
            
                                                $query_max_marks= $this->db->query($q_max_marks);

                                                $max_marks =  $query_max_marks->row_array();
                                                    
                                                
                                                $mm = $sub_mm + $max_marks['max_marks'] + $mm  + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];

                                                $sub_mm = $sub_mm + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];

                                                if($ex['exam_type'] == '1' && $ex['examgroup_type'] == 'sa1'){

                                                    $fas_avg_mark = $fas_avg_mark + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'] + $ob_mark['written_marks'];
                                                
                                                    $tot_avg_mark = $tot_avg_mark + $fas_avg_mark;
                                                
                                                }

                                                if($ob_mark['attendence'] == "absent"){
                                                        
                                                    echo "Absent";

                                                    $exam_attendance_status = "Absent";
                                                    
                                                } else{ ?>
                                                        
                                                        <?php if($ex['exam_type'] == '2' && $ex['examgroup_type'] == 'sa1'){ ?>

                                                        <lable style="width:50px !important;display:inline-block;border-left-style:1px;"> 
                                                            
                                                            <?php echo $faavg = $fas_avg_mark / 2;

                                                            $grandtot_avg[] =  $fas_avg_mark / 2;

                                                            if($ex['exam_type'] == '2'){

                                                                //$sub_fas_max_tot = $fas_avg_mark + floatval($ob_mark['get_marks']);

                                                                $sub_fas_max_tot = $faavg + floatval($ob_mark['get_marks']);
                                                            }

                                                            //echo $faavg + floatval($ob_mark['get_marks']); 

                                                            ?>

                                                        </lable>

                                                        <?php $fas_avg_mark = 0; } ?>

                                                        <lable style="text-align:left;float:left;width:50px !important;display:inline-block;" >
                                                             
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
                                                                    //get marks value

                                                                    $total_obtained_marks = floatval($ob_mark['get_marks']);



                                                                    //$subject_tot_max_marks = floatval($ob_mark['get_marks']);

                                                                    $_total_exam_marks = floatval($max_marks['max_marks']);

                                                                    $percent = (int)get_percentage($_total_exam_marks,$total_obtained_marks);

                                                                    //echo '--'.$min_pass_percent .'--'. $percent;exit;

                                                                    if($min_pass_percent > $percent){

                                                                        $is_fail = 'Fail';
                                                                    }

                                                                    //echo '<br>'.$min_pass_percent.'-'.$percent;

                                                                    //echo '<br>'.$percent.'-'.$_total_exam_marks.'-'.$total_obtained_marks;
                                                                    //obtain marks
                                                                }

                                                            } 

                                                            ?>
                                                              
                                                       </lable> 
                                                       <lable style="width:50px !important;display: inline-block;" >  

                                                            <?php 

                                                            if($exam_k == '1' || $exam_k == '2'){
                                                            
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

                                                            } 

                                                            ?>
                                                               
                                                       </lable>
                                                        
                                                    <?php 

                                                    if($exam_k == '1' || $exam_k == '2'){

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



                                                            }
                                                            else{
                                                              echo formatTwoDigits(floatval($ob_mark['project_marks']));
                                                            }
                                                            ?>
                                                            <?php
                                                            }
                                                            else{
                                                                $p_mark = 0;
                                                                echo "";
                                                            } 


                                                        }

                                                        
                                                            ?>
                                                               

                                                       </lable>
                                                        <?php
                                                    } 
                                                    ?>

                                                    <?php if($exam_k == '1' || $exam_k == '2'){ 

                                                    if( floatval($ob_mark['written_marks']) != 0){ ?>

                                                        <lable style="width:50px !important;display: inline-block;" >  
                                                           <?php 

                                                            if($ob_mark['written_marks'] != NUll  && floatval($ob_mark['written_marks'] ) != 0 ){

                                                                $p_mark = $ob_mark['written_marks'];
                                                               

                                                             if($template->full_grade_marksheet == '1'){

                                                                 $per_mark = $ob_mark['written_marks'] * 100 / $max_marks['written_marks'];
                                                                foreach ($grade_data_set as  $gr) {
                                                                         if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                            echo $gr['name'];
                                                                         }
                                                                        } 



                                                            }
                                                            else{
                                                              echo formatTwoDigits(floatval($ob_mark['written_marks']));
                                                            }
                                                            ?>
                                                            <?php
                                                            }
                                                            else{
                                                                $p_mark = 0;
                                                                echo "";
                                                            }

                                                        }

                                                        
                                                            ?>
                                                               

                                                       </lable>

                                                    <?php } ?>
                                                      

                                                         
                                                            <?php
                                                    }

                                                    //$subject_wise_total = floatval($ob_mark['get_marks']) + $subject_wise_total + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['written_marks']);
                                                    
                                                    if ($exam_k == 1) {
                                                        
                                                        $subject_wise_total = $subject_wise_total + floatval($ob_mark['get_marks']) + $subject_wise_total + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['written_marks']);
                                                    }else{

                                                        $subject_wise_total = $subject_wise_total + floatval($ob_mark['get_marks']); 
                                                    }

                                                    
                                                    ?>
                                                    
                                                </td>

                                            <?php
                                        $exam_k++; } 
                                     ?>
                                     <?php
                                      $g_total = $g_total + $subject_wise_total;
                                          if($template->full_grade_marksheet == '0'){
                                            ?>
                                             <td style="text-align:center;" > <?php 
                                    
                                     if($subject_wise_total != 0){

                                       echo $sub_fas_max_tot;
                                        //echo $subject_wise_total .'/'. $subjectwise_max_marks_tot;
                                        $subwisepercent = (int)get_percentage($subjectwise_max_marks_tot,$subject_wise_total);
                                        

                                     }

                                      ?>
                                        </td>
                                            
                                            <?php

                                            $exam_k++;
                                          } 

                                          //$subjectwise_max_marks_tot = 0;

                                        ?>
                                      
                                        <?php if($template->is_grade == '1'){ ?>

                                        <td style="text-align:center;">
                                        
                                        <?php 

                                            if($exam_attendance_status != "Absent"){

                                                if($min_pass_percent > $subwisepercent){

                                                    echo "Fail";

                                                    $final_result = 'Fail';

                                                    unset($is_fail);

                                                    $failCount++; 

                                                }else{

                                                    $gr_match_value = ($subject_wise_total / $sub_mm) * 100;
                                                
                                                    foreach ($grade_data_set as  $gr) {
                                                        
                                                        if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value )
                                                        {
                                                            echo $gr['name'];
                                                        }
                                                    }
                                                }
                                            
                                            }else{

                                                echo "Fail";

                                                unset($is_fail);

                                                $failCount++;
                                            }
                                        
                                           
                                            ?>
                                        </td>
                                            <?php
                                          } 
                                      ?>
                                     
                                   
                                </tr>
                                   
                        <?php } } ?>
                        
                        <tr style="background-color: pink" >

                            <th>GRAND TOTAL</th>

                            <?php $max_mm_total = $maximum_exam_marks_total = $max_gtot_total = $fasavg_tot_max = 0;
                                
                                    $exam_l = 1;
                                    foreach ($exams as  $exa) {
                                        
                                        $sub_wise_total = 0;
                                        $sub_wise_prec_total = 0;
                                        $sub_wise_proj_total = 0;
                                        $sub_wise_written_total = 0;
                                        $t_l = 0;
                                        
                                        foreach ($subjects as  $sub) {

                                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
            
                                            $query_max_marks = $this->db->query($q_max_marks);

                                            $max_marks =  $query_max_marks->row_array();

                                            $t_l += $max_marks['max_marks'];
                                            $t_l_practical += $max_marks['practical_marks'];
                                            $t_l_project += $max_marks['project_marks'];
                                            $t_l_written += $max_marks['written_marks'];

                                            $maximum_exam_marks_total = $maximum_exam_marks_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];

                                          
                                            $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$exa['id']."' ";

                                            $x_m = $this->db->query($x);

                                            $x_m_result =  $x_m->row_array();
                                            $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                            $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                            $y_m = $this->db->query($y);

                                            $y_m_result =  $y_m->row_array();
                                            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                            //echo "<pre>";print_r($y_m_result);exit('TEST');
                                            $max_gtot_total = $max_gtot_total + $y_m_result['max_marks'] + $y_m_result['theory_marks'] + $y_m_result['practical_marks'] + $y_m_result['written_marks'];

                                            $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    $ob_marks= $this->db->query($q_ob_marks);

                                            $ob_mark =  $ob_marks->row_array();
                                                    
                                            if($ob_mark['attendence'] == "absent"){
                                                
                                                echo "Absent";
                                            
                                            }else{ 

                                                $max_mm_total = $max_mm_total + $y_m_result['get_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                                               
                                                $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'];

                                                $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                                
                                                $sub_wise_written_total = $sub_wise_written_total + $ob_mark['written_marks'];

                                            }
                                        
                                        }
                                        
                                        ?>
                                    
                                        <td style="text-align: center;">
                                            
                                            <?php if($exa['exam_type'] == '2' && $exa['examgroup_type'] == 'sa1'){ ?>
                                            
                                            <label>
                                                
                                                <?php echo $tot_avg_mark = array_sum($grandtot_avg); ?>
                                            
                                            </label>

                                            <?php } ?>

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
                                                    
                                                    echo floatval($sub_wise_total);
                                                }

                                                if($exam_l == 3){

                                                    $g_total = $tot_avg_mark + floatval($sub_wise_total);

                                                }
                                                
                                                ?> 
                                            
                                            </lable>
                                            <lable style="margin-left:10"> 

                                                <?php

                                                if($exam_l =='1' || $exam_l == '2'){

                                                if(floatval($sub_wise_prec_total) != 0){
                                                    
                                                    if($template->full_grade_marksheet == '1'){
                                                        
                                                        $per_mark = $sub_wise_total * 100 / $t_l_practical;
                                                        
                                                        foreach ($grade_data_set as  $gr) {
                                                            
                                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                echo $gr['name'];
                                                            }
                                                        } 
                                                    
                                                    }else{
                                                        
                                                        echo formatTwoDigits(floatval($sub_wise_prec_total));
                                                    }   
                                                }

                                                } 
                                                
                                                ?>

                                            </lable>
                                            <lable style="margin-left:10" > 
                                                        
                                            <?php
                                            
                                            if($exam_l == '1' || $exam_l == '2'){ 
                                                
                                                if(floatval($sub_wise_proj_total) != 0){
                                                    
                                                    if($template->full_grade_marksheet == '1'){
                                                        
                                                        $per_mark = $sub_wise_total * 100 / $t_l_project;
                                                        foreach ($grade_data_set as  $gr) {
                                                            
                                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                
                                                                echo $gr['name'];
                                                            }
                                                        } 
                                                    
                                                    }else{
                                                        
                                                        echo formatTwoDigits(floatval($sub_wise_proj_total));
                                                    }
                                                
                                                }
                                            } ?>

                                            </lable>
                                            <label>
                                                
                                                <?php 

                                            if($exam_l == '1' || $exam_l == '2'){
                                                
                                                if(floatval($sub_wise_written_total) != 0){
                                                    
                                                    if($template->full_grade_marksheet == '1'){
                                                        
                                                        $per_mark = $sub_wise_total * 100 / $t_l_project;
                                                        foreach ($grade_data_set as  $gr) {
                                                            
                                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                
                                                                echo $gr['name'];
                                                            }
                                                        } 
                                                    
                                                    }else{
                                                        
                                                        echo formatTwoDigits(floatval($sub_wise_written_total));
                                                    }
                                                
                                                } 
                                            }?>  
                                            
                                            </label>

                                        </td>
                                      
                                    
                                <?php
                            $exam_l++; } 

                            ?>
                             <?php
                                if($template->full_grade_marksheet == '0'){ ?>

                                        <td style="text-align:center;">
                                           
                                            <?php //echo $max_gtot_total;

                                            echo $g_total . '/' . $max_gtot_total; 

                                            $overall_per = $g_total * 100 / $max_gtot_total;

                                            ?>
                                        
                                        </td>
                                        
                                        <?php if($template->is_grade == 1) { ?>
                                        
                                        <td style="text-align:center;">
                                            
                                            <?php  $kkk = $mm; ?>
                                            <?php
                                                $per_mark = $g_total * 100 / $max_gtot_total;
                                                
                                                foreach ($grade_data_set as  $gr) {
                                                    
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                        
                                                        echo $gr['name'];
                                                    }
                                                }  
                                            ?>
                                         
                                        </td>

                                        <?php } ?>

                                    <?php
                                } else{
                                    ?>
                                       <?php if($template->is_grade == 1) { ?>

                                     <td style="text-align:center;">
                                            <?php  $kkk = $mm; ?>
                                            <?php
                                                $per_mark = $g_total * 100 / $kkk;
                                                   foreach ($grade_data_set as  $gr) {
                                                                         if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                                            echo $gr['name'];
                                                                         }
                                                                        }  
                                            ?>
                                         
                                       </td>
                                    <?php
                                    }
                                }
                            ?>
                               <?php
                                            $ses_data  = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                            $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                             $this->db->where($ses_stud_id);
                                              $ll = $this->db->update('student_session',$ses_data);

                                           ?>
                                        
                        </tr>
                       
                        <?php if(($template->show_evalution_with_mark == '1' || $template->show_evalution_with_grade == '1' ) && count($skill_subjects) > 0 ){
                        ?>
                        
                        <tr>
                          <th colspan="8" style="padding:10px 0;">EVALUATION</th>
                        </tr>
                         <tr style="background-color:pink">
                            
                            <th style="padding: 5px 5px 5px 5px;">SUBJECT NAME</th>
                            
                            <?php foreach ($exams as  $e) { ?>
                                
                                <th><?php echo $e['exam'] ?> <br><br></th>        
                            
                            <?php } ?>
                            
                            <?php
                                if($template->full_grade_marksheet == '0'){
                                    ?>
                                         <th>TOTAL</th>
                                    <?php
                                } 
                            ?>
                           <?php
                                    if($template->is_grade == 1) {

                           ?>
                            <th>GRADE</th>
                        <?php } ?>
                        </tr>
                        <?php
                            $g_total_skill = 0;
                            $max_total_skill=0;
                            
                            foreach ($skill_subjects as  $s1) {
                                
                                $subject_wise_total_skill = 0;
                                $max_total_skill_1 = 0; ?>

                                <tr>
                                     <th style="text-align:center;">
                                        <?php echo $s1['name'] ?>
                                     </th>
                                     <?php
                                        foreach ($exams as  $ex) {
                                            ?>

                                              <?php 
                                                   $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s1['id']."'  order by id desc Limit 1";
            
                                                    $query_max_marks= $this->db->query($q_max_marks);

                                                    $max_marks =  $query_max_marks->row_array();
                                                 
                                                    ?>

                                                <td style="text-align: center;">
                                                    <?php

                                                    $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                                    $x_m= $this->db->query($x);

                                                    $x_m_result =  $x_m->row_array();
                                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];



                                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                                    $y_m= $this->db->query($y);

                                                    $y_m_result =  $y_m->row_array();
                                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];



                                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    $ob_marks= $this->db->query($q_ob_marks);

                                                    $ob_mark =  $ob_marks->row_array();
                                                    if($ob_mark['attendence'] == "absent"){
                                                        echo "Absent";
                                                    }
                                                    else{ 
                                                         if(floatval($ob_mark['get_marks']) != 0 ){

                                                           // echo $ob_mark['get_marks'];
                                                            
                                                                if($template->show_evalution_with_grade == '1' || $template->full_grade_marksheet == '1' ){
                                                                  

                                                                      $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];

                                                                      foreach ($grade_data_set as  $gr) {
                                                                         if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                                            echo $gr['name'];
                                                                         }
                                                                        } 
                                                                }else{
                                                                     if($template->show_evalution_with_mark == '1'){
                                                                     echo floatval($ob_mark['get_marks']).'/'.
                                                                     floatval($max_marks['max_marks']);
                                                                    } 
                                                                    
                                                                }
                                                           

                                                         }else{
                                                           ?>
                                                        
                                                           <?php
                                                            echo '-';
                                                         }
                                                         
                                                         if(isset($ob_mark['get_marks'])){
                                                            
                                                            $max_total_skill = $max_total_skill + $max_marks['max_marks'];
                                                            $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'];
                                                         }
                                                    

                                                            $subject_wise_total_skill = floatval($ob_mark['get_marks'])  + $subject_wise_total_skill ;
                                                        ?>
                                                        
                                                        
                                                            
                                                        <?php

                                                    }

                                                    
                                                    ?>
                                                    
                                                </td>

                                            <?php
                                        } 
                                     ?>
                                      <?php
                                       $g_total_skill = $g_total_skill + $subject_wise_total_skill;
                                if($template->full_grade_marksheet == '0'){
                                    ?>
                                        <td style="text-align:center;" > <?php 
                                     
                                            echo $subject_wise_total_skill;
                                      ?></td>
                                    <?php
                                } 
                            ?>
                            <?php
                                    if($template->is_grade == 1) {

                                      ?>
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
                                   
                                 <?php
                             }
                             } 
                        ?>
                        <?php
                      


                        if(!empty($skill_subjects)){
                         ?>
                        
                        



                        <tr style="background-color: pink" >

                            <th>GRAND TOTAL</th>
                            
                                
                            <?php

                                  foreach ($exams as  $exa) {
                                      $sub_wise_total_skill = 0 ;
                                      $e_max = 0;
                                      

                                         foreach ($skill_subjects as  $sub) {


                                            $q_max_marks_1 = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."' and subject_id = '".$sub['id']."'  Limit 1";
            
                                        $query_max_marks_1= $this->db->query($q_max_marks_1);

                                        $max_marks_1 =  $query_max_marks_1->row_array();

                                        $e_max+=  $max_marks_1['max_marks'];
                                          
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
                                                    }else{ 
                                                        
                                                        $sub_wise_total_skill = $sub_wise_total_skill + $ob_mark['get_marks'];
                                                    }
                                         }
                                 ?>
                                    

                                        <td style="text-align: center;">

                                            <?php 
                                               
                                         
                                                 
                                                       $per_mark = $sub_wise_total_skill * 100 / $e_max;
                                                    
                                                  

                                                    foreach ($grade_data_set as  $gr) {
                                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                                            echo $gr['name'];
                                                                            

                                                        }
                                                    } 
                                                    if($e_max == 0){
                                                        echo '-';
                                                    }
                                                    //echo floatval($sub_wise_total_skill);

                                               
                                                        ?>
                                                      

                                        </td>
                                      
                                    
                                 <?php
                             } 

                            ?>
                             <?php if($template->full_grade_marksheet == '0'){ ?>

                                    <td style="text-align:center;">
                                        <?php echo $g_total_skill.'/'. $max_total_skill; ?>
                                    </td>

                            <?php } else { ?>
                                     
                                    <td style="text-align:center;">

                                        <?php 
                                            $per_mark =  $g_total_skill * 100 / $max_total_skill; 
                                            
                                            foreach ($grade_data_set as  $gr) {
                                                
                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                    
                                                    echo $gr['name'];
                                                }
                                            } 
                                        ?>
                                    
                                    </td>
                                    
                                    <?php
                                   } ?>
                                       <?php
                                       if($template->full_grade_marksheet == '0'){
                                    if($template->is_grade == 1) {

                                        ?>
                                        <td style="text-align:center;">

                                           <?php 
                                                 $per_mark =  $g_total_skill * 100 /
                                                                $max_total_skill; 
                                                 foreach ($grade_data_set as  $gr) {
                                                                         if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                            echo $gr['name'];
                                                                         }
                                                                        } 
                                           ?>
                                       </td>
                                        <?php
                                       } 
                                   }
                                       ?>
                                        
                            
                        </tr>
                        <?php
                        }
                         ?>
                            <?php
                        }
                        ?>
                    </thead>
                    
                </table>

                <!-- monthwise attendance -->
                
                <?php 


                

                if($template->is_monthwise_attendance == 1){

                $student_id = $student_value['id'];

                $student_sess_sql = "SELECT * FROM student_session 
                                    WHERE student_id = '$student_id' 
                                    AND session_id = '$session_id' ";

                $stud_sess = $this->db->query($student_sess_sql);
                $studsession = $stud_sess->row_array();


                $colspans = 0; // Start with zero and increment for each month with a non-zero value

                $workingdays = [
                    'present_days'   => $examgroup['description'],
                    'february_days'  => $examgroup['february_working_days'],
                    'march_days'     => $examgroup['march_working_days'],
                    'april_days'     => $examgroup['april_working_days'],
                    'may_days'       => $examgroup['may_working_days'],
                    'june_days'      => $examgroup['june_working_days'],
                    'july_days'      => $examgroup['july_working_days'],
                    'august_days'    => $examgroup['august_working_days'],
                    'september_days' => $examgroup['september_working_days'],
                    'october_days'   => $examgroup['october_working_days'],
                    'november_days'  => $examgroup['november_working_days'],
                    'december_days'  => $examgroup['december_working_days'],
                ];
                // List of month fields to iterate through
                $month_fields = [
                    'present_days' => 'January',
                    'february_days' => 'February',
                    'march_days' => 'March',
                    'april_days' => 'April',
                    'may_days' => 'May',
                    'june_days' => 'June',
                    'july_days' => 'July',
                    'august_days' => 'August',
                    'september_days' => 'September',
                    'october_days' => 'October',
                    'november_days' => 'November',
                    'december_days' => 'December',
                ];

                // Count the number of months with non-zero values to set the colspan
                foreach ($month_fields as $field => $month) {
                    if (!empty($studsession[$field]) && $studsession[$field] != 0) {
                        $colspans++;
                    }
                }
                ?>

                <?php if ($colspans > 0): ?>
                    <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%" style="width:100%;margin-top:20px;">
                        
                        <tr style="background-color:pink;">
                            <td align="center" colspan="<?php echo $colspans; ?>">Month Wise Attendance</td>
                        </tr>
                        
                        <tr style="background-color:pink;">
                            <?php foreach ($month_fields as $field => $month): ?>
                                <?php if (!empty($studsession[$field]) && $studsession[$field] != 0): ?>
                                    <td align="center"><?php echo $month; ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tr>

                        <tr>
                            <?php foreach ($month_fields as $field => $month): ?>
                                <?php if (!empty($studsession[$field]) && $studsession[$field] != 0): ?>
                                    <td align="center">
                                        <?php echo $studsession[$field] .'/'. $workingdays[$field]; ?>
                                    </td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tr>

                    </table>
                <?php endif; ?>

                <?php } ?>

                
                <table width="100%" style="margin-top:0px;border-top:1px solid lightgrey;">

                    <tr>
                       <td colspan="3" style="font-weight: bold;font-size: 9pt;"><br>&nbsp;Class Teacher's Remarks:  
                            
                            <?php
                            $k = $mm;
                            $per = $g_total / $k * 100;
                            foreach ($grade_data_set as  $gr) {

                                if($gr['mark_from'] >= $per && $gr['mark_upto'] <= $per ){
                                    
                                    echo $gr['description'];
                                }
                            } 
                            
                            ?>

                        </td>
                        
                        <?php if($template->is_attendance == '1'){
        
                         $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $session_id);

                         $ss_id_ar = $this->db->get_where('student_session',$ses_stud_id);
                         $ss_id = $ss_id_ar->row_array();

                       
                       ?>
                       <td style="font-size: 9pt;">
                            <br>&nbsp;<strong>&nbsp;&nbsp;Attendance &nbsp;&nbsp;&nbsp;&nbsp;:</strong>  <?php
                                //echo $this->db->last_query();
                                echo $ss_id['present_days'].'/'.$working_days;
                            ?>
                        </td>
                        
                        <?php } ?>
                                   
                    </tr>
                             
                    <tr>
                        <td >
                           <table>
                             
                               <tr >
                                   <td style="font-weight:bold;font-size:9pt;">&nbsp;Result</td>
                                   <td style="font-size:9pt;width:120px;">: 
                                        
                                        <?php 

                                        if($exam_attendance_status == ''){

                                            //$min_pass_percent > $percent
                                            //$is_fail != ''

                                            if($min_pass_percent > $overall_per){
                                                //$is_fail != ''
                                                echo "Fail";

                                            }else{

                                                if($failCount != 0){

                                                    echo "Fail";
                                                
                                                }else{

                                                    $overall_per = $g_total * 100 / $max_gtot_total;
                                                    $k = $mm;
                                                    //$perr = $g_total / $maximum_exam_marks_total * 100;
                                                    $per = $overall_per;
                                                
                                                    if( $per > 60 ){
                                                        
                                                        echo "First Division Pass";
                                                     
                                                    }elseif ($per <= 59.99  && $per >= 45) {
                                                        
                                                        echo "Second Division Pass";
                                                    
                                                    }elseif ($per <= 44.99  && $per >= 33) {
                                                        
                                                        echo "Third Division Pass";
                                                       
                                                    }elseif( $per < 33){
                                                        
                                                        echo "Fail";
                                                    }
                                                }

                                                
                                            }
                                        
                                        }else{

                                            echo 'Fail';
                                        }

                                        ?>
                                   </td>
                               </tr>
                              
                           </table>
                        </td>

                                <td  >
                                   <?php
                            if($template->is_percentage == '1'){
                                ?>
                       
                           <table>
                              <tr >
                                   <td style="font-weight: bold;font-size: 9pt;">Percentage</td>
                                   <td style="font-size: 9pt">:  
                                    <?php echo number_format($overall_per, 2, '.', '')."%"; ?>
                                    </td>
                               </tr>
                              
                              
                           </table>
                             <?php
                            } 
                        ?>
                        </td>
                              
                         

                         <td style="padding-left:10px" >
                           <table>
                             
                               <tr >
                                   <td style="font-weight:bold;font-size:9pt;width:110px;">Over All Grade</td>
                                   <td style="font-size:9pt">:   <?php

                                            foreach ($grade_data_set as  $gr) {

                                                 if($gr['mark_from'] >= $overall_per && $gr['mark_upto'] <= $overall_per ){
                                                    echo $gr['name'];
                                                 }
                                             } 
                                         ?> </td>
                               </tr>
                             
                           </table>
                        </td>

                        <td style="padding-left:10px">
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:90px">Result Date</td>
                                   <td style="font-size: 9pt">: <?php  echo $template->date ?></td>
                               </tr>
                             
                           </table>
                        </td>
                         
                   
                    </tr>
                   
                   
                </table>
                <?php 
                    if($template->is_grade == 1 && $template->is_grading_scale == 1 ) {
                 ?>
                <table width="100%" style="margin-top:0px;border:1px solid black ; background-color: #f7b0bb" >
                   <tr>
                          
                            <th style="font-size: 9pt;" colspan="6">
                                <?php if($template->gradring_scale_heading != "") echo $template->gradring_scale_heading; else echo "Grading scale for scholastic are as:- Grades are awarded on a grading scale as follows.";  ?>
                            </th>
                        </tr>
                       
                    <tr  >
                        <?php
                            if($template->is_grading_scale == "1"){
                                ?>
                                 <?php
                            foreach ($grade_data_set as  $gr) {
                                ?>
                                 <td >
                                   <table style="border:1px solid black;">
                                     
                                       <tr>
                                           <td style="font-size: 9pt;width:80;"><strong><?php  echo $gr['name'] ?> :</strong> <?php echo $gr['mark_from']  ?> - <?php echo $gr['mark_upto'] ?></td>
                                           
                                       </tr>
                                       
                                   </table>
                                </td>

                                <?php
                            } 
                        ?>
                                <?php
                            } 
                        ?>
                       
                       
                         
  
  
                        
   
                    </tr>
                   
                   
                </table>
            <?php } ?>
                 <?php 
                            $g_total = 0;
                        ?>
                 <table width="100%" style="margin-top:25px; margin-bottom: 25;" >
                    <tr>
                       
                        <td style="font-weight: bold;font-size: 9pt;width:120px;text-align: left;" >
                            
                            <?php if($examgroup['class_teacher_signature'] != ""){ ?>
                                
                                <img src="<?php echo base_url('uploads/marksheet/' . $examgroup['class_teacher_signature']); ?>" width="80" height="50">  
                            
                            <?php  }  ?>
                            
                            <br/><br/>
                            Class Teacher Signature
                        </td>
                        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                            
                            <?php if($template->middle_sign != "" ){ ?>

                                <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>" width="80" height="50">
                            
                            <?php } ?>
                            
                            <br/><br/>
                            Parent Signature
                        
                        </td>
                        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: right;">
                            
                            <?php if($template->right_sign != "" ){ ?>

                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>" width="80" height="50">
                            
                            <?php } ?>
                            
                            <br/><br/>
                            Principal Signature

                        </td>
                           
                       
                    </tr>
                   
                   
                </table>
            </div>
    
        <pagebreak />

        <?php

        // Perform some operations using $failCount
        $failCount++; // Increment $failCount as needed
    
        // Remember the current key for the next iteration
        $previousKey = $key;

        $is_fail = '';
    }

} ?>

</body>
</html>
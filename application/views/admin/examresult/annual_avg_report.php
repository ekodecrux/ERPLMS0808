<?php
$CI =& get_instance();
$CI->load->model('stuattendence_model');
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Annual (AVG) Marksheet</title>
    <style type="text/css">
    @media print {
        .pagebreak {
            page-break-before: always;
        }
    }

    .background_img {
        background-image: url('<?php echo base_url('uploads/marksheet/'.$template->background_img); ?>');
    }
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
    @page {
        padding: 0;
        margin: 10px 10px 10px 10px;
        background-color: #FFF5EE;
    }

    @media print {
        body {
            -webkit-print-color-adjust: exact;
        }
    }
    </style>

    <div style="width: 100%; margin: 0 auto;border:1px solid #011d66;"
        class="<?php if($template->is_background_image==1){ if(!empty($template->background_img)){ echo "background_img"; } } ?>">

       <table width="100%" style="height:40%; padding-top:10px;">
    <tr>
        <td>
            <?php if (!empty($template->dise_code)) { ?>
                <p style="color:grey;font-weight:bold;font-size:8pt">
                    DISE CODE:- <?php echo $template->dise_code; ?>
                </p>
            <?php } ?>
        </td>

        <td style="text-align: center;">
            <?php if (!empty($template->affiliated_title)) { ?>
                <p style="color:grey;font-weight:bold;font-size:8pt;text-align:center;">
                    (<?php echo $template->affiliated_title; ?>)
                </p>
            <?php } ?>
        </td>

        <td style="text-align: right;">
            <?php if (!empty($template->reg_no)) { ?>
                <p style="color:grey;font-weight:bold;font-size:8pt;float:right;">
                    Reg No:- <?php echo $template->reg_no; ?>
                </p>
            <?php } ?>
        </td>
    </tr>
</table>

        <table width="100%">
            <tr style="margin-top:100pt;border:0px solid lightgrey">
                <td style="width:100px;">
                    <?php
                            if ($template->left_logo) {
                                ?>

                    <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"
                        style="height:90px;width:90px;border:0px solid grey">
                    <?php
                            }
                            ?>

                </td>
                <td colspan="2">
                    <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0">
                        <tr>
                            <td style="text-align: center;">

                                <h2
                                    style="<?php if($template->school_font_color != "") echo 'color:'.$template->school_font_color.' !important'; else echo 'color: #812b2a !important' ?>;text-align: center;font-size:<?php echo $template->school_font_size; ?>px;">

                                    <?php if($template->school_name != "") echo $template->school_name; ?>
                                </h2>

                            </td>
                        </tr>
                    </table>

                    <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0">
                        <tr style="margin-top:150px; padding-bottom: 10px;">
                            <td style="text-align: center;">
                                <h6 style="color:#000;text-align: center;font-size:10pt">
                                    <?php if($template->heading != "") echo $template->heading; ?>
                                </h6>

                            </td>
                        </tr>

                    </table>
                    <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0">
                        <tr style="margin-top:150px; padding-bottom: 10px;">
                            <td style="text-align: center;">
                                <h6 style="color:#000;text-align: center;font-size:10pt">
                                    <?php if($template->title != "") echo $template->title; ?>
                                </h6>

                            </td>
                        </tr>

                    </table>




                </td>
                <td style="width:100px;">
                    <?php
                                            if ($template->right_logo) {
                                                ?>

                    <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"
                        style="height:90px;width:90px;border:0px solid grey">
                    <?php
                                            }
                                            ?>

                </td>



            </tr>
        </table>
        <table width="100%" width="100%" cellspacing="1" cellpadding="1" border="0">
            <tr style="margin-top:0px">
                <td style="text-align: center;background-color: #001c66; padding-top: 2px; padding-bottom: 2px;">
                    <h3 style="color:#fff;text-align: center;">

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
        <table width="100%" style="margin-top:8px;border-top:0px solid lightgrey ;">
            <tr>
                <td style="padding-left:20px">
                    <table>
                        <?php
                                if($template->is_admission_no == '1'){
                                    ?>
                        <tr>
                            <td style="font-weight: bold;font-size: 9pt;width:150px">Admission No.</td>
                            <td style="font-size: 9pt">: <?php echo $student_value['admission_no']; ?></td>
                        </tr>
                        <?php  } ?>
                        <?php
                                if($template->is_name == '1'){
                                    ?>
                        <tr>
                            <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>

                            <td style="font-size: 9pt">:
                                <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?>
                            </td>


                        </tr>
                        <?php
                                } 
                               ?>
                        <?php
                                if($template->is_father_name == '1'){
                                    ?>
                        <tr>
                            <td style="font-weight: bold;font-size: 9pt;width:150px">Father's Name</td>
                            <td style="font-size: 9pt">: <?php echo $student_value['father_name']; ?></td>
                        </tr>
                        <?php } ?>
                        <?php
                                if($template->is_mother_name == '1'){
                                    ?>
                        <tr>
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
                        <tr>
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
                        <tr>
                            <td style="font-weight: bold;font-size: 9pt;width:150px">Roll No.</td>
                            <td style="font-size: 9pt">: <?php echo $student_value['roll_no']; ?></td>
                        </tr>
                        <?php }  ?>

                        <?php if($template->is_class == '1'){ ?>

                        <tr>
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

                    <img src="<?php echo base_url($student_value['image'])?>"
                        style="height:80px;width:80px;border:0px solid grey">

                    <?php } ?>

                </td>
            </tr>


        </table>

    
<table style=" width:100%;" border="1" bordercolor="lightgrey" cellspacing="0" class="marks-table">
    <thead>
        <!-- FIRST HEADER ROW - EXAM NAMES -->
        <tr style="background-color:lightblue">
            <th rowspan="2" <?php if($template->full_grade_marksheet == '1') { ?> style="width:41%" <?php } ?> <?php if($template->is_grade == 0) echo 'style="width:41%"'; ?> >
                <br>&nbsp;<br/>SUBJECTS<br>&nbsp;
            </th>
            <?php
                $g_total = 0;
                $max_total = 0;
                $exam_count = 0;
                $exam_data = array();
                
                foreach ($exams as $e) {
                    $exam_data[$exam_count] = $e;
                    $exam_count++;
                    
                    $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE exam_group_class_batch_exams_id = '".$e["id"]."'  ";
                    $query_max_marks= $this->db->query($q_max_marks);
                    $max_marks = $query_max_marks->result_array();

                    $v = 0; $v1 = 0; $v2 = 0; $v3 = 0;
                        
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
                    
                    // Count columns for this exam
                    $colspan = 0;
                    if(floatval($v) != 0) $colspan++;
                    if(floatval($v1) != 0) $colspan++;
                    if(floatval($v2) != 0) $colspan++;
                    if(floatval($v3) != 0) $colspan++;
                    
                    // Add TOTAL column for all exams
                    $colspan++; // Add column for TOTAL
            ?>
                <th colspan="<?php echo $colspan; ?>" <?php if($template->is_grade == 0) echo 'style="width:12%"'; ?> >
                    <?php echo $e['exam'] ?>
                </th>
            
                <?php 
                    // Add AVG column after FA-2 and FA-4 (which are at index 1 and 4)
                    if($exam_count == 2 || $exam_count == 5) {
                ?>
                    <th rowspan="2" <?php if($template->is_grade == 0) echo 'style="width:8%;margin-top:2px"'; ?>>
                        AVG
                    </th>
                <?php
                    }
                ?>
                
            <?php } ?>
        
            <?php if($template->full_grade_marksheet == '0'){ ?>
                <th rowspan="2" style="width: 11%; border-left: 2px solid black;">TOTAL</th>
            <?php } ?>
      
            <?php if($template->is_grade == '1'){ ?>
                <th rowspan="2" style="width: 9%; border-left: 2px solid black;">GRADE</th>
            <?php } ?>
        </tr>
        
        <!-- SECOND HEADER ROW - MARK TYPES -->
        <tr style="background-color:lightblue">
            <?php
                foreach ($exams as $e_idx => $e) {
                    $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE exam_group_class_batch_exams_id = '".$e["id"]."'  ";
                    $query_max_marks= $this->db->query($q_max_marks);
                    $max_marks = $query_max_marks->result_array();

                    $v = 0; $v1 = 0; $v2 = 0; $v3 = 0;
                        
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
            ?>
                <?php if(floatval($v) != 0) { ?>
                    <th style="border-left: <?php echo ($e_idx > 0) ? '2px' : '1px'; ?> solid black;">
                        <?php if (!empty($examgroup['subject_heading_1'])) {
                            echo $examgroup['subject_heading_1'];
                        } else { echo "TH"; } ?>
                    </th>
                <?php } ?>
                
                <?php if(floatval($v1) != 0) { ?>
                    <th>
                        <?php if (!empty($examgroup['subject_heading_2'])) {
                            echo $examgroup['subject_heading_2'];
                        } else { echo "O"; } ?>
                    </th>
                <?php } ?>
                
                <?php if(floatval($v2) != 0) { ?>
                    <th>
                        <?php if (!empty($examgroup['subject_heading_3'])) {
                            echo $examgroup['subject_heading_3'];
                        } else { echo "PR"; } ?>
                    </th>
                <?php } ?>
                
                <?php if(floatval($v3) != 0) { ?>
                    <th>
                        <?php if (!empty($examgroup['subject_heading_4'])) {
                            echo $examgroup['subject_heading_4'];
                        } else { echo "WT"; } ?>
                    </th>
                <?php } ?>
                
                <!-- Add TOTAL column for all exams -->
                <th>TOTAL</th>
            <?php } ?>
        </tr>
    
        <!-- MARKS ROW -->

        <?php if($template->full_grade_marksheet == '0'){ ?>
        <tr style="background-color:lightblue" >
            <th style="padding-bottom: 7px; padding-top: 7px; text-align: center;">MARKS</th>

            <?php 
            $fa1_marks_total = 0;
            $fa2_marks_total = 0;
            $fa3_marks_total = 0;
            $fa4_marks_total = 0;
            $sa1_marks_only = 0;  // SA1 marks without average
            $sa2_marks_only = 0;  // SA2 marks without average
            $avg1_marks_total = 0;
            $avg2_marks_total = 0;
            $sa1_total_with_avg = 0;  // SA1 total including average
            $sa2_total_with_avg = 0;  // SA2 total including average

            foreach ($exams as $e_index => $e) {
                $f = 0; $f1 = 0; $f2 = 0; $f3 = 0;

                foreach ($subjects as $s_for_total) {
                    $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE exam_group_class_batch_exams_id = '".$e["id"]."' and subject_id =  ".$s_for_total['id'];
                    $query_max_marks = $this->db->query($q_max_marks);
                    $max_marks = $query_max_marks->result_array();

                    foreach ($max_marks as $m_m_x) {
                        if($m_m_x['max_marks'] != '0.00'){ $f = $m_m_x['max_marks']; }
                        if($m_m_x['practical_marks'] != '0.00'){ $f1 = $m_m_x['practical_marks']; }
                        if($m_m_x['project_marks'] != '0.00'){ $f2 = $m_m_x['project_marks']; }
                        if($m_m_x['written_marks'] != '0.00'){ $f3 = $m_m_x['written_marks']; }
                    }
                }

                $current_exam_total = $f + $f1 + $f2 + $f3;
                
                // Store totals for each exam
                if($e_index == 0) {
                    $fa1_marks_total = $current_exam_total;
                } else if($e_index == 1) {
                    $fa2_marks_total = $current_exam_total;
                } else if($e_index == 2) {
                    $sa1_marks_only = $current_exam_total;
                } else if($e_index == 3) {
                    $fa3_marks_total = $current_exam_total;
                } else if($e_index == 4) {
                    $fa4_marks_total = $current_exam_total;
                } else if($e_index == 5) {
                    $sa2_marks_only = $current_exam_total;
                }
            ?>
                <?php if(floatval($f) != 0) { ?>
                    <td style="text-align: center; padding: 5px;border-left: <?php echo ($e_index > 0) ? '2px' : '1px'; ?> solid black;">
                        <?php echo formatTwoDigits(floatval($f)); ?>
                    </td>
                <?php } ?>
                
                <?php if(floatval($f1) != 0) { ?>
                    <td style="text-align: center; padding: 5px;">
                        <?php echo formatTwoDigits(floatval($f1)); ?>
                    </td>
                <?php } ?>
                
                <?php if(floatval($f2) != 0) { ?>
                    <td style="text-align: center; padding: 5px;">
                        <?php echo formatTwoDigits(floatval($f2)); ?>
                    </td>
                <?php } ?>
                
                <?php if(floatval($f3) != 0) { ?>
                    <td style="text-align: center; padding: 5px;">
                        <?php echo formatTwoDigits(floatval($f3)); ?>
                    </td>
                <?php } ?>
                
                <!-- TOTAL column for all exams -->
                <td style="text-align: center;">
                    <?php 
                    // For SA1 and SA2, we need to calculate total including averages
                    if($e_index == 2) { // SA1
                        // Calculate average of FA1 and FA2 first
                        $avg1_marks_total = ($fa1_marks_total + $fa2_marks_total) / 2;
                        $sa1_total_with_avg = $current_exam_total + $avg1_marks_total;
                        echo formatTwoDigits(floatval($sa1_total_with_avg));
                    } else if($e_index == 5) { // SA2
                        // Calculate average of FA3 and FA4 first
                        $avg2_marks_total = ($fa3_marks_total + $fa4_marks_total) / 2;
                        $sa2_total_with_avg = $current_exam_total + $avg2_marks_total;
                        echo formatTwoDigits(floatval($sa2_total_with_avg));
                    } else {
                        echo formatTwoDigits(floatval($current_exam_total));
                    }
                    ?>
                </td>
                
                <?php 
                // Add AVG after FA2 (e_index == 1) - Term 1 average of FA1 and FA2
                if($e_index == 1) {
                    $avg1_marks_total = ($fa1_marks_total + $fa2_marks_total) / 2;
                ?>
                    <td style="text-align: center;">
                        <?php echo formatTwoDigits(floatval($avg1_marks_total)); ?>
                    </td>
                <?php
                }
                
                // Add AVG after FA4 (e_index == 4) - Term 2 average of FA3 and FA4
                if($e_index == 4) {
                    $avg2_marks_total = ($fa3_marks_total + $fa4_marks_total) / 2;
                ?>
                    <td style="text-align: center;">
                        <?php echo formatTwoDigits(floatval($avg2_marks_total)); ?>
                    </td>
                <?php
                }
                ?>
            <?php } ?>

            <?php 
            // Calculate final total: (SA1 total with avg + SA2 total with avg) / 2
            $marks_final_total = ($sa1_total_with_avg + $sa2_total_with_avg) / 2;
            ?>
            
            <td style="text-align: center; border-left: 2px solid black;"><?php echo formatTwoDigits(floatval($marks_final_total)); ?></td>

            <?php if($template->is_grade == '1'){ ?>
                <td style="text-align: center; border-left: 2px solid black;"><?php echo $max_grade; ?></td>
            <?php } ?>
        </tr>
        <?php } ?>
                <!-- //Subject row marks -->
    <?php
    $g_total = 0;
    $mm = 0;
    $subject_avgs = array();
    $subject_fa1_totals = array();
    $subject_fa2_totals = array();
    $subject_fa3_totals = array();
    $subject_fa4_totals = array();
    $subject_fa1_max = array();
    $subject_fa2_max = array();
    $subject_fa3_max = array();
    $subject_fa4_max = array();
    $subject_sa1_max = array();
    $subject_sa2_max = array();

    foreach ($subjects as $s) {
        $sub_mm = 0; 
        $subject_wise_total = 0; 
        $subjectwise_max_marks_tot = 0;
        $sa1_total = 0;
        $sa2_total = 0;
        $fa1_max_marks = 0;
        $fa2_max_marks = 0;
        $fa3_max_marks = 0;
        $fa4_max_marks = 0;
        $sa1_max_marks = 0;
        $sa2_max_marks = 0;

        if($s['is_available'] != 1){
    ?>
        <tr>
        <th style="padding-bottom: 7px; padding-top: 7px; border-top: 1px solid black;">
        <?php echo $s['name'] ?>
        </th>
        <?php 
        $exam_attendance_status = '';
        $exam_count = 0;
        $fa1_total = 0;
        $fa2_total = 0;
        $fa3_total = 0;
        $fa4_total = 0;
        $sa1_total_with_avg = 0;
        $sa2_total_with_avg = 0;
        $subject_avg1 = 0;
        $subject_avg2 = 0;

        foreach ($exams as $ex_index => $ex) { 
            $exam_count++;
            
            $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";
            $x_m = $this->db->query($x);
            $x_m_result = $x_m->row_array();
            $exam_group_class_batch_exam_students_id = $x_m_result['id'];

            $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";
            $y_m= $this->db->query($y);
            $y_m_result = $y_m->row_array();
            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

            $current_exam_max = $y_m_result['max_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
            
            // Store max marks for each exam type
            if($ex_index == 0) {
                $fa1_max_marks = $current_exam_max;
                $subject_fa1_max[$s['id']] = $fa1_max_marks;
            } else if($ex_index == 1) {
                $fa2_max_marks = $current_exam_max;
                $subject_fa2_max[$s['id']] = $fa2_max_marks;
            } else if($ex_index == 2) {
                $sa1_max_marks = $current_exam_max;
                $subject_sa1_max[$s['id']] = $sa1_max_marks;
            } else if($ex_index == 3) {
                $fa3_max_marks = $current_exam_max;
                $subject_fa3_max[$s['id']] = $fa3_max_marks;
            } else if($ex_index == 4) {
                $fa4_max_marks = $current_exam_max;
                $subject_fa4_max[$s['id']] = $fa4_max_marks;
            } else if($ex_index == 5) {
                $sa2_max_marks = $current_exam_max;
                $subject_sa2_max[$s['id']] = $sa2_max_marks;
            }

            $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
            $ob_marks= $this->db->query($q_ob_marks);
            $ob_mark = $ob_marks->row_array();

            $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE exam_group_class_batch_exams_id = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
            $query_max_marks= $this->db->query($q_max_marks);
            $max_marks = $query_max_marks->row_array();
                
            $mm = $sub_mm + $max_marks['max_marks'] + $mm + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
            $sub_mm = $sub_mm + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];

            if($ob_mark['attendence'] == "absent"){
                // Show "Absent" across all columns for this exam
                $colspan_count = 0;
                if(floatval($max_marks['max_marks']) != 0) $colspan_count++;
                if(floatval($max_marks['practical_marks']) != 0) $colspan_count++;
                if(floatval($max_marks['project_marks']) != 0) $colspan_count++;
                if(floatval($max_marks['written_marks']) != 0) $colspan_count++;
                
                // Add 1 for TOTAL column
                $colspan_count++;
        ?>
                <td colspan="<?php echo $colspan_count; ?>" style="text-align: center; border-top: 1px solid black; border-left: <?php echo ($ex_index > 0) ? '2px' : '1px'; ?> solid black;">
                    Absent
                </td>
        <?php
                $exam_attendance_status = "Absent";
            } else { 
                $current_exam_total = 0;
                
                // TH column
                if(floatval($max_marks['max_marks']) != 0) {
        ?>
                    <td style="text-align: center; border-top: 1px solid black; padding: 5px; border-left: <?php echo ($ex_index > 0) ? '2px' : '1px'; ?> solid black;">
                        <?php 
                        if($ob_mark['get_marks_attendance'] == "absent"){
                            echo 'Ab';
                        } else {
                            if($template->full_grade_marksheet == '1'){
                                $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                foreach ($grade_data_set as $gr) {
                                    if($gr['mark_from'] <= $per_mark && $gr['mark_upto'] >= $per_mark){
                                        echo $gr['name'];
                                    }
                                } 
                            } else {
                                if(floatval($ob_mark['get_marks']) != 0 ){
                                    echo formatTwoDigits(floatval($ob_mark['get_marks']));
                                    $total_obtained_marks = floatval($ob_mark['get_marks']);
                                    $current_exam_total += floatval($ob_mark['get_marks']);
                                    $_total_exam_marks = floatval($max_marks['max_marks']);
                                    $percent = (int)get_percentage($_total_exam_marks,$total_obtained_marks);
                                    if($min_pass_percent > $percent){
                                        $is_fail = 'Fail';
                                    }
                                } elseif(floatval($ob_mark['get_marks']) === ''){
                                    echo ' ';
                                } else {
                                    echo '0';
                                }
                            }
                        }
                        ?>
                    </td>
        <?php
                }
                
                // O column (Practical)
                if(floatval($max_marks['practical_marks']) != 0) {
        ?>
                    <td style="text-align: center; border-top: 1px solid black; padding: 5px;">
                        <?php
                        if($ob_mark['practical_marks_attendance'] == "absent"){
                            echo 'Ab';
                        } else {
                            if(floatval($ob_mark['practical_marks']) != 0 ){
                                if($template->full_grade_marksheet == '1'){
                                    $per_mark = $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                    foreach ($grade_data_set as $gr) {
                                        if($gr['mark_from'] <= $per_mark && $gr['mark_upto'] >= $per_mark){
                                            echo $gr['name'];
                                        }
                                    } 
                                } else {
                                    echo formatTwoDigits(floatval($ob_mark['practical_marks']));
                                    $current_exam_total += floatval($ob_mark['practical_marks']);
                                }
                            } elseif(floatval($ob_mark['practical_marks']) === ''){
                                echo ' ';
                            } else {
                                echo '0';
                            }
                        }
                        ?>
                    </td>
        <?php
                }
                
                // PR column (Project)
                if(floatval($max_marks['project_marks']) != 0) {
        ?>
                    <td style="text-align: center; border-top: 1px solid black; padding: 5px;">
                        <?php 
                        if($ob_mark['project_marks_attendance'] == "absent"){
                            echo 'Ab';
                        } else {
                            if($ob_mark['project_marks'] != NUll && floatval($ob_mark['project_marks']) != 0 ){
                                if($template->full_grade_marksheet == '1'){
                                    $per_mark = $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                    foreach ($grade_data_set as $gr) {
                                        if($gr['mark_from'] <= $per_mark && $gr['mark_upto'] >= $per_mark){
                                            echo $gr['name'];
                                        }
                                    } 
                                } else {
                                    echo formatTwoDigits(floatval($ob_mark['project_marks']));
                                    $current_exam_total += floatval($ob_mark['project_marks']);
                                }
                            } elseif(floatval($ob_mark['project_marks']) === ''){
                                echo ' ';
                            } else {
                                echo '0';
                            }
                        }
                        ?>
                    </td>
        <?php
                }
                
                // WT column (Written)
                if(floatval($max_marks['written_marks']) != 0) {
        ?>
                    <td style="text-align: center; border-top: 1px solid black; padding: 5px;">
                        <?php 
                        if($ob_mark['written_marks_attendance'] == "absent"){
                            echo 'Ab';
                        } else {
                            if($ob_mark['written_marks'] != NUll && floatval($ob_mark['written_marks']) != 0 ){
                                if($template->full_grade_marksheet == '1'){
                                    $per_mark = $ob_mark['written_marks'] * 100 / $max_marks['written_marks'];
                                    foreach ($grade_data_set as $gr) {
                                        if($gr['mark_from'] <= $per_mark && $gr['mark_upto'] >= $per_mark){
                                            echo $gr['name'];
                                        }
                                    } 
                                } else {
                                    echo formatTwoDigits(floatval($ob_mark['written_marks']));
                                    $current_exam_total += floatval($ob_mark['written_marks']);
                                }
                            } elseif(floatval($ob_mark['written_marks']) === ''){
                                echo ' ';
                            } else {
                                echo '0';
                            }
                        }
                        ?>
                    </td>
        <?php
                }
            }
            
            // Calculate totals with absence handling
            $get_marks_value = ($ob_mark['get_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['get_marks']);
            $practical_marks_value = ($ob_mark['practical_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['practical_marks']);
            $project_marks_value = ($ob_mark['project_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['project_marks']);
            $written_marks_value = ($ob_mark['written_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['written_marks']);
            
            $current_exam_obtained = $get_marks_value + $practical_marks_value + $project_marks_value + $written_marks_value;
            
            if($ex_index == 0) {
                $fa1_total = $current_exam_obtained;
                $subject_fa1_totals[$s['id']] = $fa1_total;
            } else if($ex_index == 1) {
                $fa2_total = $current_exam_obtained;
                $subject_fa2_totals[$s['id']] = $fa2_total;
            } else if($ex_index == 2) {
                $sa1_total = $current_exam_obtained;
            } else if($ex_index == 3) {
                $fa3_total = $current_exam_obtained;
                $subject_fa3_totals[$s['id']] = $fa3_total;
            } else if($ex_index == 4) {
                $fa4_total = $current_exam_obtained;
                $subject_fa4_totals[$s['id']] = $fa4_total;
            } else if($ex_index == 5) {
                $sa2_total = $current_exam_obtained;
            }
            
            $subject_wise_total = $current_exam_obtained + $subject_wise_total;
        ?>
            
            <!-- Add TOTAL column for each exam -->
            <td style="text-align: center; border-top: 1px solid black;">
                <?php 
                if($exam_attendance_status != "Absent") {
                    if($template->full_grade_marksheet == '1') {
                        if($current_exam_max > 0) {
                            $per_mark = ($current_exam_obtained / $current_exam_max) * 100;
                            foreach ($grade_data_set as $gr) {
                                if($per_mark >= $gr['mark_from'] && $per_mark <= $gr['mark_upto']) {
                                    echo $gr['name']; break;
                                }
                            } 
                        } else { echo "-"; }
                    } else {
                        // For SA1 and SA2, calculate total with average
                        if($ex_index == 2) { // SA1
                            $subject_avg1 = ($fa1_total + $fa2_total) / 2;
                            $sa1_total_with_avg = $sa1_total + $subject_avg1;
                            echo formatTwoDigits(floatval($sa1_total_with_avg));
                        } else if($ex_index == 5) { // SA2
                            $subject_avg2 = ($fa3_total + $fa4_total) / 2;
                            $sa2_total_with_avg = $sa2_total + $subject_avg2;
                            echo formatTwoDigits(floatval($sa2_total_with_avg));
                        } else {
                            echo formatTwoDigits(floatval($current_exam_obtained));
                        }
                    }  
                } else {
                    echo "Absent";
                }
                ?>
            </td>
            
            <?php
            // Add AVG after FA2 (ex_index == 1)
            if($ex_index == 1) {
                $subject_avg1 = ($fa1_total + $fa2_total) / 2;
                $subject_avgs[$s['id']] = $subject_avg1;
            ?>
                <td style="text-align: center; border-top: 1px solid black;">
                    <?php 
                    if($template->full_grade_marksheet == '1') {
                        $avg_max = ($fa1_max_marks + $fa2_max_marks) / 2;
                        if($avg_max > 0) {
                            $per_mark = ($subject_avg1 / $avg_max) * 100;
                            foreach ($grade_data_set as $gr) {
                                if($per_mark >= $gr['mark_from'] && $per_mark <= $gr['mark_upto']) {
                                    echo $gr['name']; break;
                                }
                            } 
                        } else { echo "-"; }
                    } else {
                        echo formatTwoDigits(floatval($subject_avg1));
                    }  
                    ?>
                </td>
            <?php
            }
            
            // Add AVG after FA4 (ex_index == 4)
            if($ex_index == 4) {
                $subject_avg2 = ($fa3_total + $fa4_total) / 2;
            ?>
                <td style="text-align: center; border-top: 1px solid black;">
                    <?php 
                    if($template->full_grade_marksheet == '1') {
                        $avg_max = ($fa3_max_marks + $fa4_max_marks) / 2;
                        if($avg_max > 0) {
                            $per_mark = ($subject_avg2 / $avg_max) * 100;
                            foreach ($grade_data_set as $gr) {
                                if($per_mark >= $gr['mark_from'] && $per_mark <= $gr['mark_upto']) {
                                    echo $gr['name']; break;
                                }
                            } 
                        } else { echo "-"; }
                    } else {
                        echo formatTwoDigits(floatval($subject_avg2));
                    }  
                    ?>
                </td>
            <?php
            }
            ?>
        <?php } 
        
        // Calculate final total using SA1+SA2 average
    // (SA1 total with FA1+FA2 avg) and (SA2 total with FA3+FA4 avg)
    $subject_final_total = 0;
    $subject_correct_max_marks = 0;

    // SA1 and SA2 totals with averages were set inside the exam loop
    // $sa1_total_with_avg and $sa2_total_with_avg

    $subject_final_total = ($sa1_total_with_avg + $sa2_total_with_avg) / 2;

    // Get correct max marks for SA1 and SA2 and average them
    $sa1_max = isset($subject_sa1_max[$s['id']]) ? $subject_sa1_max[$s['id']] : $sa1_max_marks;
    $sa2_max = isset($subject_sa2_max[$s['id']]) ? $subject_sa2_max[$s['id']] : $sa2_max_marks;
    $subject_correct_max_marks = ($sa1_max + $sa2_max) / 2;

    // Add to grand total
    $g_total += $subject_final_total;

    if($template->full_grade_marksheet == '0') {
    ?>
        <td style="text-align:center; border-top: 1px solid black; border-left: 2px solid black;"> 
            <?php 
            if($subject_final_total != 0) {
                echo formatTwoDigits($subject_final_total);
                $subwisepercent = (int)get_percentage($subject_correct_max_marks, $subject_final_total);
            }
            ?>
        </td>
    <?php } ?>

          
        <?php if($template->is_grade == '1') { ?>
            <td style="text-align: center; border-top: 1px solid black; border-left: 2px solid black;">
                <?php 
                if($exam_attendance_status != "Absent") {
                    if($min_pass_percent > $subwisepercent) {
                        echo "Fail";
                        $final_result = 'Fail';
                        unset($is_fail);
                        $failCount++; 
                    } else {
                        $gr_match_value = ($subject_wise_total / $sub_mm) * 100;
                $gr_match_value = round($gr_match_value, 2);
                $subject_grade = "-";

                foreach ($grade_data_set as $gr) {
                    if ( ($gr_match_value >= $gr['mark_from'] && $gr_match_value <= $gr['mark_upto'])
                    || ($gr_match_value <= $gr['mark_from'] && $gr_match_value >= $gr['mark_upto']) ) {
                        $subject_grade = $gr['name'];
                        break;
                    }
                }

            echo $subject_grade;

                    }
                } else {
                    echo "Fail";
                    unset($is_fail);
                    $failCount++;
                }
                ?>
            </td>
            <?php } ?>
    </tr>
    <?php } } ?>
                
                    <!-- GRAND TOTAL ROW -->
                <tr style="background-color:lightblue" >
        <th style="border-top: 1px solid black;">GRAND TOTAL</th>
        <?php 
        $max_mm_total = 0;
        $maximum_exam_marks_total = 0;
        $exam_avg_totals = array();
        $fa1_grand_total = 0;
        $fa2_grand_total = 0;
        $fa3_grand_total = 0;
        $fa4_grand_total = 0;
    $sa1_grand_total = 0;
    $sa2_grand_total = 0;
    $sa1_total_with_avg = 0;
    $sa2_total_with_avg = 0;
    $avg1_grand_total = 0;
    $avg2_grand_total = 0;

    foreach ($exams as $exa_index => $exa) {
        $sub_wise_total = 0;
        $sub_wise_prec_total = 0;
        $sub_wise_proj_total = 0;
        $sub_wise_written_total = 0;
        $t_l = 0;
        $t_l_practical = 0;
        $t_l_project = 0;
        $t_l_written = 0;
        
        foreach ($subjects as $sub) {
            
            $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE exam_group_class_batch_exams_id = '".$exa["id"]."' and subject_id = '".$sub['id']."' Limit 1";
            $query_max_marks = $this->db->query($q_max_marks);
            $max_marks = $query_max_marks->row_array();

            $t_l += $max_marks['max_marks'];
            $t_l_practical += $max_marks['practical_marks'];
            $t_l_project += $max_marks['project_marks'];
            $t_l_written += $max_marks['written_marks'];

            $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$exa['id']."' ";
            $x_m = $this->db->query($x);
            $x_m_result = $x_m->row_array();
            $exam_group_class_batch_exam_students_id = $x_m_result['id'];

            $y = "SELECT * from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";
            $y_m = $this->db->query($y);
            $y_m_result = $y_m->row_array();
            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

            $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
            $ob_marks= $this->db->query($q_ob_marks);
            $ob_mark = $ob_marks->row_array();
                    
            // Only add marks if student is NOT absent
            if($ob_mark['attendence'] != "absent") {
                // Handle individual component absences
                $get_marks_value = ($ob_mark['get_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['get_marks']);
                $practical_marks_value = ($ob_mark['practical_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['practical_marks']);
                $project_marks_value = ($ob_mark['project_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['project_marks']);
                $written_marks_value = ($ob_mark['written_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['written_marks']);
                
                $current_subject_total = $get_marks_value + $practical_marks_value + $project_marks_value + $written_marks_value;
                
                $sub_wise_total = $sub_wise_total + $get_marks_value;
                $sub_wise_prec_total = $sub_wise_prec_total + $practical_marks_value;
                $sub_wise_proj_total = $sub_wise_proj_total + $project_marks_value;
                $sub_wise_written_total = $sub_wise_written_total + $written_marks_value;
                
                // Store grand totals for each exam type
                if($exa_index == 0) {
                    $fa1_grand_total += $current_subject_total;
                } else if($exa_index == 1) {
                    $fa2_grand_total += $current_subject_total;
                } else if($exa_index == 2) {
                    $sa1_grand_total += $current_subject_total;
                } else if($exa_index == 3) {
                    $fa3_grand_total += $current_subject_total;
                } else if($exa_index == 4) {
                    $fa4_grand_total += $current_subject_total;
                } else if($exa_index == 5) {
                    $sa2_grand_total += $current_subject_total;
                }
            }
        }
        
        $exam_avg_totals[$exa_index] = $sub_wise_total + $sub_wise_prec_total + $sub_wise_proj_total + $sub_wise_written_total;
        
        // TH column
        if(floatval($t_l) != 0) {
    ?>
        <td style="text-align: center; border-top: 1px solid black; padding: 5px; border-left: <?php echo ($exa_index > 0) ? '2px' : '1px'; ?> solid black;">
            <?php echo floatval($sub_wise_total); ?>
        </td>
    <?php
        }
        
        // O column
        if(floatval($t_l_practical) != 0) {
    ?>
        <td style="text-align: center; border-top: 1px solid black; padding: 5px;">
            <?php echo formatTwoDigits(floatval($sub_wise_prec_total)); ?>
        </td>
    <?php
        }
        
        // PR column
        if(floatval($t_l_project) != 0) {
    ?>
        <td style="text-align: center; border-top: 1px solid black; padding: 5px;">
            <?php echo formatTwoDigits(floatval($sub_wise_proj_total)); ?>
        </td>
    <?php
        }
        
        // WT column
        if(floatval($t_l_written) != 0) {
    ?>
        <td style="text-align: center; border-top: 1px solid black; padding: 5px;">
            <?php echo formatTwoDigits(floatval($sub_wise_written_total)); ?>
        </td>
    <?php
        }
    ?>
        
        <!-- TOTAL column for all exams -->
        <td style="text-align: center; border-top: 1px solid black;">
            <?php 
            // For SA1 and SA2, calculate total with average
            if($exa_index == 2) { // SA1
                $avg1_grand_total = ($fa1_grand_total + $fa2_grand_total) / 2;
                $sa1_total_with_avg = $sa1_grand_total + $avg1_grand_total;
                echo formatTwoDigits(floatval($sa1_total_with_avg));
            } else if($exa_index == 5) { // SA2
                $avg2_grand_total = ($fa3_grand_total + $fa4_grand_total) / 2;
                $sa2_total_with_avg = $sa2_grand_total + $avg2_grand_total;
                echo formatTwoDigits(floatval($sa2_total_with_avg));
            } else {
                if($exa_index == 0) {
                    echo formatTwoDigits(floatval($fa1_grand_total));
                } else if($exa_index == 1) {
                    echo formatTwoDigits(floatval($fa2_grand_total));
                } else if($exa_index == 3) {
                    echo formatTwoDigits(floatval($fa3_grand_total));
                } else if($exa_index == 4) {
                    echo formatTwoDigits(floatval($fa4_grand_total));
                } else {
                    echo formatTwoDigits(floatval($exam_avg_totals[$exa_index]));
                }
            }
            ?>
        </td>
        
        <?php
        // Add AVG after FA2 (exa_index == 1)
        if($exa_index == 1) {
            $avg1_grand_total = ($fa1_grand_total + $fa2_grand_total) / 2;
        ?>
            <td style="text-align: center; border-top: 1px solid black;">
                <?php echo formatTwoDigits(floatval($avg1_grand_total)); ?>
            </td>
        <?php
        }
        
        // Add AVG after FA4 (exa_index == 4)
        if($exa_index == 4) {
            $avg2_grand_total = ($fa3_grand_total + $fa4_grand_total) / 2;
        ?>
            <td style="text-align: center; border-top: 1px solid black;">
                <?php echo formatTwoDigits(floatval($avg2_grand_total)); ?>
            </td>
        <?php
        }
        ?>
    <?php } ?>
    
    <?php
    if($template->full_grade_marksheet == '0') { 
        // Calculate final grand total: (SA1 total with avg + SA2 total with avg) / 2
        $grand_total_obtained = ($sa1_total_with_avg + $sa2_total_with_avg) / 2;
        
        // Calculate maximum marks using same logic
        $fa1_max_total = 0; $fa2_max_total = 0; $fa3_max_total = 0; $fa4_max_total = 0;
        $sa1_max_total = 0; $sa2_max_total = 0;
        
        // Calculate max marks for each exam
        foreach ($exams as $exa_index => $exa) {
            $current_exam_max = 0;
            foreach ($subjects as $sub) {
                if($sub['is_available'] != 1) {
                    $q_max = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE exam_group_class_batch_exams_id = '".$exa["id"]."' and subject_id = '".$sub['id']."' Limit 1";
                    $query_max = $this->db->query($q_max);
                    $max_data = $query_max->row_array();
                    $current_exam_max += $max_data['max_marks'] + $max_data['practical_marks'] + $max_data['project_marks'] + $max_data['written_marks'];
                }
            }
            
            if($exa_index == 0) $fa1_max_total = $current_exam_max;
            else if($exa_index == 1) $fa2_max_total = $current_exam_max;
            else if($exa_index == 2) $sa1_max_total = $current_exam_max;
            else if($exa_index == 3) $fa3_max_total = $current_exam_max;
            else if($exa_index == 4) $fa4_max_total = $current_exam_max;
            else if($exa_index == 5) $sa2_max_total = $current_exam_max;
        }
        
        // Calculate max marks using same formula
        $avg1_max_total = ($fa1_max_total + $fa2_max_total) / 2;
        $avg2_max_total = ($fa3_max_total + $fa4_max_total) / 2;
        $sa1_max_with_avg = $sa1_max_total + $avg1_max_total;
        $sa2_max_with_avg = $sa2_max_total + $avg2_max_total;
        $maximum_exam_marks_total = ($sa1_max_with_avg + $sa2_max_with_avg) / 2;
    ?>
        <td style="text-align:center; border-top: 1px solid black; border-left: 2px solid black;">
            <?php echo formatTwoDigits($grand_total_obtained) . '/' . formatTwoDigits($maximum_exam_marks_total); ?>
        </td>
        
       <?php
    if($template->is_grade == 1) { ?>
    <td style="text-align:center; border-top: 1px solid black; border-left: 2px solid black;">
        <?php
        if($maximum_exam_marks_total > 0) {
            $gr_match_value = ($grand_total_obtained / $maximum_exam_marks_total) * 100;

            foreach ($grade_data_set as $gr) {
                if (
                    ($gr_match_value >= $gr['mark_from'] && $gr_match_value <= $gr['mark_upto']) ||
                    ($gr_match_value <= $gr['mark_from'] && $gr_match_value >= $gr['mark_upto'])
                ) {
                    echo $gr['name'];
                    break;
                }
            }
    }
    ?>
    </td>
    <?php } ?>

        <?php } ?>
    </tr>
        </thead>
</table>
<!-- //adding data 10-02 subject graph  -->
<?php
/* =====================================================
   SUBJECT PERFORMANCE GRAPH - CORRECTED FOR 6 EXAMS (FA1, FA2, SA1, FA3, FA4, SA2)
   ===================================================== */

/* ---------- 1. COLLECT SUBJECT DATA ---------- */
$subjectNames = [];
$subjectPercentages = [];

foreach ($subjects as $subject) {

    $subject_id   = $subject['id'];
    $subject_name = $subject['name'];

    // Store marks for 6 exams
    $fa1_got = 0; $fa2_got = 0; $sa1_got = 0;
    $fa3_got = 0; $fa4_got = 0; $sa2_got = 0;
    
    $fa1_max = 0; $fa2_max = 0; $sa1_max = 0;
    $fa3_max = 0; $fa4_max = 0; $sa2_max = 0;

    foreach ($exams as $exam_index => $exam) {

        $student_exam = $this->db->query("
            SELECT id FROM exam_group_class_batch_exam_students
            WHERE student_id = '{$student_value['id']}'
            AND exam_group_class_batch_exam_id = '{$exam['id']}'
        ")->row_array();

        if (!$student_exam) continue;

        $exam_student_id = $student_exam['id'];

        $subject_exam = $this->db->query("
            SELECT * FROM exam_group_class_batch_exam_subjects
            WHERE exam_group_class_batch_exams_id = '{$exam['id']}'
            AND subject_id = '{$subject_id}'
        ")->row_array();

        if (!$subject_exam) continue;

        $exam_subject_id = $subject_exam['id'];

        $marks = $this->db->query("
            SELECT * FROM exam_group_exam_results
            WHERE exam_group_class_batch_exam_student_id = '$exam_student_id'
            AND exam_group_class_batch_exam_subject_id = '$exam_subject_id'
        ")->row_array();

        /* -------- MAX MARKS -------- */
        $exam_max = 0;
        if ($subject_exam['max_marks'] > 0)       $exam_max += $subject_exam['max_marks'];
        if ($subject_exam['practical_marks'] > 0) $exam_max += $subject_exam['practical_marks'];
        if ($subject_exam['project_marks'] > 0)   $exam_max += $subject_exam['project_marks'];
        if ($subject_exam['written_marks'] > 0)   $exam_max += $subject_exam['written_marks'];

        /* -------- OBTAINED MARKS -------- */
        $exam_got = 0;

        if (!$marks || (isset($marks['attendence']) && $marks['attendence'] === 'absent')) {
            $exam_got = 0;
        } else {

            if ($subject_exam['max_marks'] > 0) {
                $exam_got += (isset($marks['get_marks_attendance']) && $marks['get_marks_attendance'] === 'absent')
                    ? 0 : floatval($marks['get_marks'] ?? 0);
            }

            if ($subject_exam['practical_marks'] > 0) {
                $exam_got += (isset($marks['practical_marks_attendance']) && $marks['practical_marks_attendance'] === 'absent')
                    ? 0 : floatval($marks['practical_marks'] ?? 0);
            }

            if ($subject_exam['project_marks'] > 0) {
                $exam_got += (isset($marks['project_marks_attendance']) && $marks['project_marks_attendance'] === 'absent')
                    ? 0 : floatval($marks['project_marks'] ?? 0);
            }

            if ($subject_exam['written_marks'] > 0) {
                $exam_got += (isset($marks['written_marks_attendance']) && $marks['written_marks_attendance'] === 'absent')
                    ? 0 : floatval($marks['written_marks'] ?? 0);
            }
        }

        /* -------- STORE BY EXAM TYPE (6 exams: FA1, FA2, SA1, FA3, FA4, SA2) -------- */
        if ($exam_index == 0) {           // FA1
            $fa1_got = $exam_got;
            $fa1_max = $exam_max;
        }
        elseif ($exam_index == 1) {       // FA2
            $fa2_got = $exam_got;
            $fa2_max = $exam_max;
        }
        elseif ($exam_index == 2) {       // SA1
            $sa1_got = $exam_got;
            $sa1_max = $exam_max;
        }
        elseif ($exam_index == 3) {       // FA3
            $fa3_got = $exam_got;
            $fa3_max = $exam_max;
        }
        elseif ($exam_index == 4) {       // FA4
            $fa4_got = $exam_got;
            $fa4_max = $exam_max;
        }
        elseif ($exam_index == 5) {       // SA2
            $sa2_got = $exam_got;
            $sa2_max = $exam_max;
        }
    }

    /* ====================================================
       APPLY SAME FORMULA AS TABLE (6 EXAMS WITH AVG)
       ==================================================== */

    // Calculate Term 1: SA1 Total with AVG = SA1 + (FA1 + FA2)/2
    $term1_avg_got = ($fa1_got + $fa2_got) / 2;
    $term1_avg_max = ($fa1_max + $fa2_max) / 2;
    $term1_total_got = $sa1_got + $term1_avg_got;
    $term1_total_max = $sa1_max + $term1_avg_max;

    // Calculate Term 2: SA2 Total with AVG = SA2 + (FA3 + FA4)/2
    $term2_avg_got = ($fa3_got + $fa4_got) / 2;
    $term2_avg_max = ($fa3_max + $fa4_max) / 2;
    $term2_total_got = $sa2_got + $term2_avg_got;
    $term2_total_max = $sa2_max + $term2_avg_max;

    // FINAL TOTAL = (Term1 Total + Term2 Total) / 2
    $total_obtained = ($term1_total_got + $term2_total_got) / 2;
    $total_max      = ($term1_total_max + $term2_total_max) / 2;

    /* -------- CALCULATE PERCENT -------- */
    $percent = ($total_max > 0)
        ? round(($total_obtained / $total_max) * 100, 1)
        : 0;

    $percent = max(0, min(100, $percent));

    $subjectNames[]       = htmlspecialchars($subject_name, ENT_QUOTES);
    $subjectPercentages[] = $percent;
}

/* ---------- 2. RESPONSIVE UI CONTROL ---------- */
$count = count($subjectNames);

if ($count <= 5) {
    $barWidth = 0.6;  $fontSize = 9;  $rotate = 0;  $height = 220;
} elseif ($count <= 8) {
    $barWidth = 0.45; $fontSize = 8;  $rotate = 30; $height = 260;
} else {
    $barWidth = 0.35; $fontSize = 7;  $rotate = 45; $height = 300;
}

/* ---------- 3. NORMALIZE GRADING SCALE ---------- */
$grades = [];
foreach ($grade_data_set as $gr) {
    $grades[] = [
        'name' => $gr['name'],
        'from' => (float)$gr['mark_from'],
        'to'   => (float)$gr['mark_upto'],
    ];
}

/* Sort highest grade first */
usort($grades, function($a, $b) {
    return $b['from'] <=> $a['from'];
});

/* ---------- 4. GRADE → COLOR MAP ---------- */
$grade_color_map = [
    'A++' => '#27ae60',
    'A+'  => '#6FCF97',
    'A'   => '#3498db',
    'B'   => '#F2C94C',
    'C'   => '#F2994A',
    'D'   => '#E67E22',
    'E'   => '#EB5757',
];

/* ---------- 5. ASSIGN BAR COLORS & LABELS ---------- */
$colors = [];
$subjectGradeLabels = [];

foreach ($subjectPercentages as $percent) {

    $bar_color = '#EB5757';
    $gradeLabel = '';

    foreach ($grades as $g) {
        $min = min($g['from'], $g['to']);
        $max = max($g['from'], $g['to']);

        if ($percent >= $min && $percent <= $max) {
            $bar_color = $grade_color_map[$g['name']] ?? '#EB5757';
            $gradeLabel = $g['name'];
            break;
        }
    }

    $colors[] = '"' . $bar_color . '"';
    $subjectGradeLabels[] = $gradeLabel;
}

$grade_labels_json = json_encode($subjectGradeLabels);
$labels_json = json_encode($subjectNames);
$data_json   = json_encode($subjectPercentages);
$colors_json = '[' . implode(',', $colors) . ']';

/* ---------- 6. CHART CONFIG ---------- */
$chart_config = '{
    type: "bar",
    data: {
        labels: '.$labels_json.',
        datasets: [{
            data: '.$data_json.',
            backgroundColor: '.$colors_json.',
            barPercentage: '.$barWidth.',
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        legend: { display: false },
        layout: {
            padding: { top: 10, bottom: 10 }
        },
        scales: {
            yAxes: [{
                ticks: {
                    min: 0,
                    max: 100,
                    stepSize: 10,
                    callback: function(v){ return v + "%"; }
                },
                scaleLabel: {
                    display: true,
                    labelString: "Percentage (%)",
                    fontStyle: "bold"
                }
            }],
            xAxes: [{
                gridLines: { display: false },
                ticks: {
                    fontSize: '.$fontSize.',
                    maxRotation: '.$rotate.',
                    minRotation: '.$rotate.'
                }
            }]
        },
        plugins: {
            datalabels: {
                anchor: "center", 
                align: "center",
                formatter: function(value, ctx) {
                    var gradeLabels = '.$grade_labels_json.';
                    var grade = gradeLabels[ctx.dataIndex];
                    return value + "%\n" + grade;
                },
                color: "#ffffff",
                font: {
                    size: '.($fontSize + 1).',
                    weight: "bold"
                },
                textAlign: "center"
            }
        }
    }
}';

$chart_url = "https://quickchart.io/chart?width=600&height=$height&plugins=datalabels&c=" . urlencode($chart_config);
?>

<!-- ================= UI ================= -->
<!-- ================= UI (LIKE FIRST IMAGE) ================= -->
 <?php if(isset($is_term_extra_enabled) && $is_term_extra_enabled == 1): ?>
<div style="
    margin-top:2px;
    border:1px solid #eee;
    padding:12px;
    border-radius:8px;
    background:#fff;
">

    <!-- Title -->
    <div style="text-align:center;margin-bottom:8px;">
        <h4 style="margin:0;font-size:14px;color:#2c3e50;font-weight:700;">
            SUBJECT PERFORMANCE ANALYSIS
        </h4>
        <div style="font-size:11px;color:#777;">
            Academic Performance Overview
        </div>
    </div>

    <!-- Chart -->
    <div style="text-align:center;">
        <img src="<?php echo $chart_url; ?>"
             style="width:100%;max-width:650px;border-radius:6px;">
    </div>

    <!-- ===== GRADING SCALE BOX (LIKE IMAGE 1) ===== -->
    <div style="
        margin-top:8px;
        padding:8px 10px;
        border:1px solid #eee;
        border-radius:6px;
        background:#fafafa;
        font-size:10px;
        line-height:1.6;
        text-align:center;
    ">
        <div style="font-weight:600;color:#2c3e50;margin-bottom:4px;">
            Grading scale for scholastic subjects
        </div>

        <?php foreach ($grades as $g): ?>
            <span style="
                display:inline-block;
                margin:2px 8px;
                color:<?php echo $grade_color_map[$g['name']] ?? '#333'; ?>;
                font-weight:600;
            ">
                <?php echo $g['name']; ?> :
                <?php echo number_format($g['from'],2); ?> –
                <?php echo number_format($g['to'],2); ?>
            </span>
        <?php endforeach; ?>
    </div>

    <!-- ===== Overall Performance (LIKE IMAGE 1) ===== -->
    <?php 
        $avg = round(array_sum($subjectPercentages) / max(1, count($subjectPercentages)), 1);
    ?>

    <!-- <div style="margin-top:10px;text-align:center;">
        <div style="font-size:11px;color:#666;">
            Overall Performance
        </div>

        <div style="
            font-size:22px;
            font-weight:bold;
            color:#2c3e50;
        ">
            <?php echo $avg; ?>%
        </div>
    </div>

</div> -->

<pagebreak />
<?php endif; ?>
        <?php if(($template->show_evalution_with_mark == '1' || $template->show_evalution_with_grade == '1' ) && count($skill_subjects) > 0 ){
                        ?>

        <?php #echo "<pre>";print_r($exams);exit;

                        $BlankExmList = array();

                            foreach ($skill_subjects as  $s121) {

                                foreach ($exams as  $exx) {

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exx["id"]."' and subject_id = '".$s121['id']."'  order by id desc Limit 1";

                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();

                                    if (empty($max_marks['max_marks'])) {
                                        
                                        $BlankExmList[$exx["exam"]] = 1;
                                    }else{
                                        $BlankExmList[$exx["exam"]] = 0;
                                    }
                                }
                            }

                            # echo "<pre>";print_r($BlankExmList[]);exit;

                        ?>
                         <!-- //adding data for evalution to make fa3 in center 25-11 only added styles -->

        <style>
        /* Full table compact look */
        .evaluation-table {
            font-size: 10pt;
            border-collapse: collapse;
            width: 100%;
        }

        /* All cells same size + compact */
        .evaluation-table th,
        .evaluation-table td {
            border: 1px solid #000;
            padding: 3px 4px;      /* small compact padding */
            text-align: center;
            white-space: nowrap;
        }

        /* Header row background */
        .evaluation-table .head-blue {
            background: #b7e0f5;
            font-weight: bold;
        }

        /* Subject column */
        .evaluation-table .subject-col {
            text-align: left;
            padding-left: 6px;
            font-weight: bold;
        }

        /* Make exam columns equal width */
        .evaluation-table .exam-col {
            width: 8%;   /* adjust smaller or bigger */
        }

        /* Total & grade columns slightly smaller */
        .evaluation-table .total-col {
            width: 6%;
        }
        .evaluation-table .grade-col {
            width: 6%;
        }
        </style>
<!-- //end    and i have added class name extra (class="evaluation-table) in table tag  25-11 -->
        <table style="font-size:11pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%" class="evaluation-table">

            <tr>
                <th colspan="8" style="padding:10px 0;border:none">EVALUATION</th>
            </tr>

            <tr style="background-color:lightblue">

                <th style="padding: 5px 5px 5px 5px;">SUBJECTS</th>

                <?php foreach ($exams as  $e) { ?>

                <?php if($BlankExmList[$e['exam']] == 0){ ?>

                <th><?php echo strtoupper($e['exam']); ?> <br><br></th>

                <?php } } ?>

                <?php if($template->full_grade_marksheet == '0'){ ?>

                <th>TOTAL</th>

                <?php } ?>

                <?php if($template->is_grade == 1) { ?>

                <th>GRADE</th>

                <?php } ?>
            </tr>

            <?php 

                            $g_total_skill = $max_total_skill = $max_total_skill_1 = $max_total_skill_2 = 0;

                            foreach ($skill_subjects as  $s1) {

                                $subject_wise_total_skill = 0; ?>

            <tr>

                <?php if($BlankExmList[$s1['name']] == 0){ ?>

                <th style="text-align:center;" class="<?php echo $s1['name'] ?>">
                    <?php echo $s1['name'] ?>
                </th>

                <?php } ?>

                <?php
                                        foreach ($exams as  $ex) {

                                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s1['id']."'  order by id desc Limit 1";
            
                                            $query_max_marks= $this->db->query($q_max_marks);

                                            $max_marks =  $query_max_marks->row_array();


                                            $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                            $x_m = $this->db->query($x);

                                            $x_m_result = $x_m->row_array();
                                            $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                            $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                            $y_m = $this->db->query($y);

                                            $y_m_result = $y_m->row_array();
                                            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                            $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                
                                            $ob_marks = $this->db->query($q_ob_marks);

                                            $ob_mark = $ob_marks->row_array();

                                            //echo "<pre>";print_r($ob_mark);exit;

                                            if($BlankExmList[$ex['exam']] == 0){ ?>

                <td style="text-align: center;">
                    <?php

                                                    if($ob_mark['attendence'] == "absent"){
                                                        
                                                        echo "Absent";
                                                    
                                                    }else{ 

                                                        # echo "<pre>";print_r($template);
                                                        # echo "<pre>";print_r($ob_mark);
                                                        #exit;
                                                        $getmarks = $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'] + $ob_mark['written_marks'];

                                                        $maxmarks = $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                                                        //if(floatval($ob_mark['get_marks']) != 0){

                                                            if($template->show_evalution_with_grade == '1' || $template->full_grade_marksheet == '1' ){
                                                              
                                                                $per_mark = $getmarks * 100 / $maxmarks;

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
                                                           

                                                        //}else{

                                                            //echo '-';
                                                        //}

                                                        //echo "<pre>";print_r($max_marks);exit('T');
                                                         
                                                        //if(isset($ob_mark['get_marks'])){
                                                            

                                                        $get_marks_sk = ($ob_mark['get_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['get_marks']);
                $practical_sk = ($ob_mark['practical_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['practical_marks']);
                $project_sk = ($ob_mark['project_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['project_marks']);
                $written_sk = ($ob_mark['written_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['written_marks']);
                
                $max_total_skill = $max_total_skill + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                $max_total_skill_2 = $max_total_skill_2 + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                
                $subject_wise_total_skill = $subject_wise_total_skill + $get_marks_sk + $practical_sk + $project_sk + $written_sk;

                                                        // $max_total_skill = $max_total_skill + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                                                            
                                                        // $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];

                                                        // $max_total_skill_2 = $max_total_skill_2 + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                                                    
                                                        // $subject_wise_total_skill = $subject_wise_total_skill + floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['written_marks']);
                                                        

                                                    }

                                                    
                                                    ?>

                </td>

                <?php

                                            }
                                           
                                        } 
                                     
                                        $g_total_skill = $g_total_skill + $subject_wise_total_skill;
                                        
                                        if($template->full_grade_marksheet == '0'){ ?>

                <td style="text-align:center;">

                    <?php echo $subject_wise_total_skill; ?>

                </td>

                <?php
                                        
                                        } 
                                    
                                        if($template->is_grade == 1) { ?>

                <td style="text-align: center;">

                    <?php


                                            //echo $subject_wise_total_skill . '/' . $max_total_skill_2;
                                            
                                            $gr_match_value1 = 0;
                                            
                                            if($max_total_skill != 0){

                                               $gr_match_value1 = ($subject_wise_total_skill / $max_total_skill_2) * 100;
                                            }
                                       
                                            foreach ($grade_data_set as  $gr) {

                                                if($gr['mark_from'] >= $gr_match_value1 && $gr['mark_upto'] <= $gr_match_value1){

                                                    echo $gr['name'];
                                                }
                                            
                                            } 

                                            $max_total_skill_2 = 0;
                                         ?>
                </td>

            </tr>

            <?php
                             }
                        } 
                        
                        if(!empty($skill_subjects)){ ?>

            <tr style="background-color:lightblue">

                <th>GRAND TOTAL</th>

                <?php

                                foreach ($exams as  $exa) {
                                    
                                    $sub_wise_total_skill = 0 ;
                                    $e_max = 0;
                                      

                                         foreach ($skill_subjects as  $sub) {


                                            $q_max_marks_1 = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."' and subject_id = '".$sub['id']."'  Limit 1";
            
                                            $query_max_marks_1= $this->db->query($q_max_marks_1);

                                            $max_marks_1 = $query_max_marks_1->row_array();

                                            $e_max += $max_marks_1['max_marks'] + $max_marks_1['practical_marks'] + $max_marks_1['project_marks'] + $max_marks_1['written_marks'];

                                            #print_r($max_marks_1 );exit;
                                          
                                            $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$exa['id']."' ";

                                            $x_m = $this->db->query($x);

                                            $x_m_result = $x_m->row_array();
                                            $exam_group_class_batch_exam_students_id = $x_m_result['id'];



                                            $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";

                                            $y_m= $this->db->query($y);

                                            $y_m_result =  $y_m->row_array();
                                            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];



                                            $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                            $ob_marks= $this->db->query($q_ob_marks);

                                            $ob_mark =  $ob_marks->row_array();

                                            # echo "<pre>";print_r($ob_mark);exit;
                                            
                                            if($ob_mark['attendence'] == "absent"){
                                                
                                                echo "Absent";
                                            
                                            }else{ 
                                                
                                                 $get_marks_skill = ($ob_mark['get_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['get_marks']);
                $practical_skill = ($ob_mark['practical_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['practical_marks']);
                $project_skill = ($ob_mark['project_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['project_marks']);
                $written_skill = ($ob_mark['written_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['written_marks']);
                
                $sub_wise_total_skill = $sub_wise_total_skill + $get_marks_skill + $practical_skill + $project_skill + $written_skill;


                                                // $sub_wise_total_skill = $sub_wise_total_skill + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'] + $ob_mark['written_marks'];
                                            }
                                        }



                                        ?>

                <?php if($e_max != 0 && $BlankExmList[$exa['name']] == 0){ ?>

                <td style="text-align:center;">

                    <?php 
                                            
                                            // subjectwise total

                                            # echo $sub_wise_total_skill .'/'. $e_max;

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

                <?php } ?>


                <?php
                             } 

                            ?>
                <?php if($template->full_grade_marksheet == '0'){ ?>

                <td style="text-align:center;">

                    <?php echo $g_total_skill .'/'. $max_total_skill_1; ?>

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
                                    } 

                                    ?>
                <?php
                                    
                                    if($template->full_grade_marksheet == '0'){
                                    
                                    if($template->is_grade == 1) { ?>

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
                                       
                                    } 
                                    
                                    }
                                    
                                    ?>


            </tr>

            <?php
                        
                        }
                        
                        }
                        
                        ?>


            </thead>

        </table>

        <!-- monthwise attendance -->
 <?php

$student_id = $student_value['id']; // Student in loop
$session_id = $this->setting_model->getCurrentSession();

// Fetch student_session row
$student_sess = $this->db->get_where('student_session', [
    'student_id' => $student_id,
    'session_id' => $session_id
])->row_array();

$student_session_id = isset($student_sess['id']) ? $student_sess['id'] : 0;

/* ==========================================
   MONTH MAPPING
========================================== */
$months = [
    '6'  => 'june_days',
    '7'  => 'july_days',
    '8'  => 'august_days',
    '9'  => 'september_days',
    '10' => 'october_days',
    '11' => 'november_days',
    '12' => 'december_days',
    '1'  => 'january_days',
    '2'  => 'february_days',
    '3'  => 'march_days',
    '4'  => 'april_days',
    '5'  => 'may_days',
];

/* ==========================================
   MANUAL WORKING DAYS (FROM EXAMGROUP)
========================================== */
$working_days = [
    '6'  => $examgroup['june_working_days'],
    '7'  => $examgroup['july_working_days'],
    '8'  => $examgroup['august_working_days'],
    '9'  => $examgroup['september_working_days'],
    '10' => $examgroup['october_working_days'],
    '11' => $examgroup['november_working_days'],
    '12' => $examgroup['december_working_days'],
    '1'  => $examgroup['description'], // January stored here
    '2'  => $examgroup['february_working_days'],
    '3'  => $examgroup['march_working_days'],
    '4'  => $examgroup['april_working_days'],
    '5'  => $examgroup['may_working_days'],
];

$month_data = [];
$total_present = 0;
$total_working = 0;

/* ==========================================
   YEAR LOGIC (IMPORTANT)
========================================== */
$current_year = date('Y');

foreach ($months as $month_no => $col_name) {

    $present = 0;
    $working = 0;

    
    // 🎯 Academic Year Logic
    if ($month_no >= 6 && $month_no <= 12) {
        $year = $current_year - 1; // June–December
    } else {
        $year = $current_year;     // January–May
    }

    /* ==========================================
       MANUAL ATTENDANCE
    ========================================== */
    if ($template->show_attendance_type == 0) {

        $present = isset($student_sess[$col_name]) ? $student_sess[$col_name] : 0;
        $working = isset($working_days[$month_no]) ? $working_days[$month_no] : 0;

    }

    /* ==========================================
       AUTO ATTENDANCE
    ========================================== */
    else if ($template->show_attendance_type == 1 && $student_session_id > 0) {

        // Present count
        $present = $CI->stuattendence_model->count_attendance_obj(
            $month_no,
            $year,
            $student_session_id,
            1 // Present
        );

        // Holiday count
        $holidays = $CI->stuattendence_model->count_attendance_obj(
            $month_no,
            $year,
            $student_session_id,
            5 // Holiday
        );

        // Total days in month
        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month_no, $current_year);

        $working = $days_in_month - $holidays;
    }

    /* ==========================================
       ADD MONTH IF DATA EXISTS
    ========================================== */
    if ($working > 0 || $present > 0) {

        $month_data[$month_no] = [
            'label'   => date('F', mktime(0,0,0,$month_no,1)),
            'present' => $present,
            'working' => $working
        ];

        $total_present += $present;
        $total_working += $working;
    }
}

/* ==========================================
   DISPLAY TABLE
========================================== */
if ($template->is_monthwise_attendance == 1) {

    if (!empty($month_data)):

?>
<table border="1" width="100%" style="font-size:9pt; margin-top:5px;" cellspacing="0" cellpadding="3">

    <tr style="background-color:lightblue">
        <td align="center" colspan="<?php echo count($month_data) + 1; ?>">
            Month Wise Attendance
        </td>
    </tr>

    <tr style="background-color:lightblue">
        <?php foreach ($month_data as $month): ?>
            <td align="center"><?php echo $month['label']; ?></td>
        <?php endforeach; ?>
        <td align="center">Total</td>
    </tr>

    <tr>
        <?php foreach ($month_data as $month): ?>
            <td align="center">
                <?php echo $month['present'] . '/' . $month['working']; ?>
            </td>
        <?php endforeach; ?>
        <td align="center">
            <?php echo $total_present . '/' . $total_working; ?>
        </td>
    </tr>

</table>

<?php
    endif;
}
?>
<!-- //adding attendance analytics 10-02 -->
<?php
// ===== ATTENDANCE CALCULATION =====
// Use the calculated totals from your month_data loop
// $total_present and $total_working are already calculated above

// Ensure these variables exist (they should from your previous code)
if (!isset($total_present)) $total_present = 0;
if (!isset($total_working)) $total_working = 0;

$total_absent_days = $total_working - $total_present;
if ($total_absent_days < 0) $total_absent_days = 0;

// Avoid division by zero
$attendance_percentage = 0;
if ($total_working > 0) {
    $attendance_percentage = round(($total_present / $total_working) * 100, 1);
}

// STATUS
if ($attendance_percentage >= 90) {
    $status_text = "Excellent Record";
    $status_color = "#27ae60";
} elseif ($attendance_percentage >= 75) {
    $status_text = "Good Record";
    $status_color = "#2ecc71";
} elseif ($attendance_percentage >= 60) {
    $status_text = "Satisfactory";
    $status_color = "#f39c12";
} else {
    $status_text = "Needs Improvement";
    $status_color = "#e74c3c";
}

// ===== DONUT CHART CONFIG =====
$chart_config = [
    "type" => "doughnut",
    "data" => [
        "labels" => ["Present", "Absent"],
        "datasets" => [[
            "data" => [$total_present, $total_absent_days],
            "backgroundColor" => ["#7bd59c", "#f06a5c"],
            "borderWidth" => 2,
            "borderColor" => "#ffffff"
        ]]
    ],
    "options" => [
        "cutoutPercentage" => 70,
        "legend" => [
            "display" => false
        ],
        "plugins" => [
            "doughnutlabel" => [
                "labels" => [
                    [
                        "text" => $attendance_percentage . "%",
                        "font" => ["size" => 28, "weight" => "bold"],
                        "color" => "#2c3e50"
                    ],
                    [
                        "text" => "Overall Percentage",
                        "font" => ["size" => 11],
                        "color" => "#777"
                    ]
                ]
            ]
        ]
    ]
];

$chart_url = "https://quickchart.io/chart?width=260&height=260&plugins=doughnutlabel&c="
    . urlencode(json_encode($chart_config));
?>

<!-- ===== ATTENDANCE ANALYTICS UI ===== -->
 <?php if(isset($is_term_extra_enabled) && $is_term_extra_enabled == 1): ?>
<div style="
    width: 100%;
    border: 1px solid #eee;
    padding: 18px;
    border-radius: 10px;
    background: #fff;
    text-align: center;
    page-break-inside: avoid;
">

    <div style="font-size:16px;font-weight:600;color:#2c3e50;">
        Attendance Analytics
    </div>
    <!-- <div style="font-size:11px;color:#777;margin-bottom:10px;">
        Academic Session 2026–27
    </div> -->

    <img src="<?php echo $chart_url; ?>" style="width:240px;height:240px;" />

    <div style="margin-top:6px;font-size:12px;">
        <span style="color:#7bd59c;font-weight:bold;">●</span>
        <?php echo $total_present; ?> Present
        &nbsp;&nbsp;
        <span style="color:#f06a5c;font-weight:bold;">●</span>
        <?php echo $total_absent_days; ?> Absent
    </div>
    <!-- colors of status 10-02 down code related this -->
<!-- #27ae60 - Dark green (≥90% - Excellent)

#2ecc71 - Bright green (≥75% - Good Record) ← Your color

#f39c12 - Orange (≥60% - Satisfactory)

#e74c3c - Red (<60% - Needs Improvement) -->
    <div style="
        margin-top:12px;
        display:inline-block;
        padding:6px 14px;
        background:<?php echo $status_color; ?>;
        color:#fff;
        font-size:12px;
        border-radius:6px;
        font-weight:600;
    ">
         Status: <?php echo $status_text; ?>
    </div>
</div>
<?php endif; ?>
<!-- //end attendance analytics -->
<!-- added on 03/04/26 -->
        <!-- <table width="100%" style="margin-top:0px;border-top:1px solid lightgrey;background-color:lightblue">

            <tr>
                <td colspan="3" style="font-weight: bold;font-size: 9pt;"><br>&nbsp;Class Teacher's Remarks:

                    <?php
                            // $k = $mm;
                            //$per = $g_total / $k * 100;
                            // foreach ($grade_data_set as  $gr) {

                            //     if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                    
                            //         echo $gr['description'];
                            //     }
                            // } 
                            
                            ?>

                </td>

                <?php #echo "<pre>";print_r($template);exit('TEST');

                        
        
                        //  $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $session_id);

                        //  $ss_id_ar = $this->db->get_where('student_session',$ses_stud_id);
                        //  $ss_id = $ss_id_ar->row_array();

                       
                       ?>
               <td style="font-size: 9pt;">
    <br>&nbsp;<strong>&nbsp;&nbsp;Attendance &nbsp;&nbsp;&nbsp;&nbsp;:</strong>
    <?php
        // ✅ Use same totals as month-wise section
        // echo $total_present . '/' . $total_working;
    ?>
</td> -->

            <!-- </tr>

            <tr>
                <td>
                    <table>

                        <tr>
                            <td style="font-weight:bold;font-size:9pt;">&nbsp;Result</td> -->
                            <!-- <td style="font-size:9pt;width:120px;">:

                                <?php

                                        // if($exam_attendance_status == ''){

                                            //$min_pass_percent > $percent
                                            //$is_fail != ''

                                            // if($min_pass_percent > $per_mark){
                                            	//$is_fail != ''
                                                // echo "Fail";

                                            // }else{

                                            //     if($failCount != 0){

                                            //         echo "Fail";
                                                
                                                // }else{

                                                	// $per_mark = $g_total * 100 / $maximum_exam_marks_total;
                                                    // $k = $mm;
                                                    //$perr = $g_total / $maximum_exam_marks_total * 100;
                                            //         $per = $per_mark;
                                                
                                            //         if( $per > 60 ){
                                                        
                                            //             echo "First Division Pass";
                                                     
                                            //         }elseif ($per <= 59.99  && $per >= 45) {
                                                        
                                            //             echo "Second Division Pass";
                                                    
                                            //         }elseif ($per <= 44.99  && $per >= 33) {
                                                        
                                            //             echo "Third Division Pass";
                                                       
                                            //         }elseif( $per < 33){
                                                        
                                            //             echo "Fail";
                                            //         }
                                            //     }

                                                
                                            // }
                                        
                                        // }else{

                                            // echo 'Fail';
                                        // }

                                        ?>
                            </td> -->

                            <!-- <td style="font-size:9pt;width:120px; white-space:nowrap;">: -->
  <?php
        // if($exam_attendance_status == ''){

        //     if($min_pass_percent > $per_mark){
        //         echo "<span style='white-space:nowrap;'>Fail</span>";

        //     }else{

        //         if($failCount != 0){
        //             echo "<span style='white-space:nowrap;'>Fail</span>";

        //         }else{

        //             $per_mark = $g_total * 100 / $maximum_exam_marks_total;

        //             if($per_mark > 60){
        //                 echo "<span style='white-space:nowrap;'>First Division Pass</span>";

        //             }elseif ($per_mark <= 59.99 && $per_mark >= 45) {
        //                 echo "<span style='white-space:nowrap;'>Second Division Pass</span>";

        //             }elseif ($per_mark <= 44.99 && $per_mark >= 33) {
        //                 echo "<span style='white-space:nowrap;'>Third Division Pass</span>";

        //             }else{
        //                 echo "<span style='white-space:nowrap;'>Fail</span>";
        //             }
        //         }
        //     }
        // }else{
        //     echo "<span style='white-space:nowrap;'>Fail</span>";
        // }
    ?>
<!-- </td>
                        </tr>

                    </table>
                </td> -->
<!-- //showing worng percenatge and grade -->
               <?php
// Always calculate percentage from grand total
// $per_overall = 0;
// if (!empty($maximum_exam_marks_total) && $maximum_exam_marks_total > 0) {
//     $per_overall = ($grand_total_obtained / $maximum_exam_marks_total) * 100;
// }
?>

<!-- <td>
    <?php if ($template->is_percentage == '1') { ?>
    <table>
        <tr>
            <td style="font-weight: bold;font-size: 9pt;">Percentage</td>
            <td style="font-size: 9pt">:
                <?php echo number_format($per_overall, 2, '.', '') . "%"; ?>
            </td>
        </tr>
    </table>
    <?php } ?>
</td> -->

<!-- <td style="padding-left:10px">
    <table>
        <tr>
            <td style="font-weight:bold;font-size:9pt;width:110px;">Over All Grade</td>
            <td style="font-size:9pt">:
                <?php
                foreach ($grade_data_set as $gr) {
                    // correct grade range check
                    if ($per_overall <= $gr['mark_from'] && $per_overall >= $gr['mark_upto']) {
                        echo $gr['name'];
                        break;
                    }
                }
                ?>
            </td>
        </tr>
    </table>
</td>


                <td style="padding-left:10px">
                    <table>

                        <tr>
                            <td style="font-weight: bold;font-size: 9pt;width:90px">Result Date</td>
                            <td style="font-size: 9pt">: <?php  echo $template->date ?></td>
                        </tr>

                    </table>
                </td>


            </tr>


        </table> -->

        <?php
// ============================================
// CALCULATE OVERALL PERCENTAGE FOR ANNUAL REPORT
// ============================================

// Initialize totals for 6 exams
$fa1_total = 0; $fa2_total = 0; $sa1_total = 0;
$fa3_total = 0; $fa4_total = 0; $sa2_total = 0;

$fa1_max = 0; $fa2_max = 0; $sa1_max = 0;
$fa3_max = 0; $fa4_max = 0; $sa2_max = 0;

$failCount = 0;

// Loop through each subject
foreach ($subjects as $sub_calc) {
    if($sub_calc['is_available'] != 1) {
        
        // For each exam type
        foreach ($exams as $ex_idx => $ex_calc) {
            
            // Get student exam record
            $student_exam_q = $this->db->query("
                SELECT id FROM exam_group_class_batch_exam_students 
                WHERE student_id = '{$student_value['id']}' 
                AND exam_group_class_batch_exam_id = '{$ex_calc['id']}'
            ");
            $student_exam = $student_exam_q->row_array();
            
            if($student_exam) {
                // Get subject exam record
                $subject_exam_q = $this->db->query("
                    SELECT * FROM exam_group_class_batch_exam_subjects 
                    WHERE exam_group_class_batch_exams_id = '{$ex_calc['id']}' 
                    AND subject_id = '{$sub_calc['id']}'
                ");
                $subject_exam = $subject_exam_q->row_array();
                
                if($subject_exam) {
                    // Get marks
                    $marks_q = $this->db->query("
                        SELECT * FROM exam_group_exam_results 
                        WHERE exam_group_class_batch_exam_student_id = '{$student_exam['id']}' 
                        AND exam_group_class_batch_exam_subject_id = '{$subject_exam['id']}'
                    ");
                    $marks = $marks_q->row_array();
                    
                    // Calculate max marks
                    $subject_max = 0;
                    $subject_max += floatval($subject_exam['max_marks'] ?? 0);
                    $subject_max += floatval($subject_exam['practical_marks'] ?? 0);
                    $subject_max += floatval($subject_exam['project_marks'] ?? 0);
                    $subject_max += floatval($subject_exam['written_marks'] ?? 0);
                    
                    // Calculate obtained marks
                    $subject_obtained = 0;
                    $is_absent = false;
                    
                    if($marks && (!isset($marks['attendence']) || $marks['attendence'] != 'absent')) {
                        if(floatval($subject_exam['max_marks'] ?? 0) > 0) {
                            $subject_obtained += ($marks['get_marks_attendance'] == 'absent') ? 0 : floatval($marks['get_marks'] ?? 0);
                        }
                        if(floatval($subject_exam['practical_marks'] ?? 0) > 0) {
                            $subject_obtained += ($marks['practical_marks_attendance'] == 'absent') ? 0 : floatval($marks['practical_marks'] ?? 0);
                        }
                        if(floatval($subject_exam['project_marks'] ?? 0) > 0) {
                            $subject_obtained += ($marks['project_marks_attendance'] == 'absent') ? 0 : floatval($marks['project_marks'] ?? 0);
                        }
                        if(floatval($subject_exam['written_marks'] ?? 0) > 0) {
                            $subject_obtained += ($marks['written_marks_attendance'] == 'absent') ? 0 : floatval($marks['written_marks'] ?? 0);
                        }
                    } else {
                        $is_absent = true;
                    }
                    
                    // Check if subject failed (less than 33%)
                    if(!$is_absent && $subject_max > 0) {
                        $subject_percent = ($subject_obtained / $subject_max) * 100;
                        if($subject_percent < 33) {
                            $failCount++;
                        }
                    }
                    
                    // Add to respective exam totals
                    if($ex_idx == 0) { // FA1
                        $fa1_total += $subject_obtained;
                        $fa1_max += $subject_max;
                    } elseif($ex_idx == 1) { // FA2
                        $fa2_total += $subject_obtained;
                        $fa2_max += $subject_max;
                    } elseif($ex_idx == 2) { // SA1
                        $sa1_total += $subject_obtained;
                        $sa1_max += $subject_max;
                    } elseif($ex_idx == 3) { // FA3
                        $fa3_total += $subject_obtained;
                        $fa3_max += $subject_max;
                    } elseif($ex_idx == 4) { // FA4
                        $fa4_total += $subject_obtained;
                        $fa4_max += $subject_max;
                    } elseif($ex_idx == 5) { // SA2
                        $sa2_total += $subject_obtained;
                        $sa2_max += $subject_max;
                    }
                }
            }
        }
    }
}

// Calculate using Annual Report formula
$term1_avg_obtained = ($fa1_total + $fa2_total) / 2;
$term1_avg_max = ($fa1_max + $fa2_max) / 2;
$term1_total_obtained = $sa1_total + $term1_avg_obtained;
$term1_total_max = $sa1_max + $term1_avg_max;

$term2_avg_obtained = ($fa3_total + $fa4_total) / 2;
$term2_avg_max = ($fa3_max + $fa4_max) / 2;
$term2_total_obtained = $sa2_total + $term2_avg_obtained;
$term2_total_max = $sa2_max + $term2_avg_max;

$grand_total = ($term1_total_obtained + $term2_total_obtained) / 2;
$grand_max_total = ($term1_total_max + $term2_total_max) / 2;

// Calculate overall percentage
if($grand_max_total > 0) {
    $overall_percentage = ($grand_total / $grand_max_total) * 100;
    $overall_percentage = round($overall_percentage, 2);
} else {
    $overall_percentage = 0;
}
?>

<table width="100%" style="margin-top:0px;border-top:1px solid lightgrey;background-color:lightblue">
    <tr>
        <td colspan="3" style="font-weight: bold;font-size: 9pt;">
            <br>&nbsp;Class Teacher's Remarks:
            <?php
            $remark_found = false;

            // Sort grade data in descending order
            $grade_data_sorted = $grade_data_set;
            usort($grade_data_sorted, function($a, $b) {
                return $b['mark_from'] - $a['mark_from'];
            });

            foreach ($grade_data_sorted as $gr) {
                $from = floatval($gr['mark_from']);
                $to   = floatval($gr['mark_upto']);

                // Check if percentage falls within range
                if($overall_percentage >= $to && $overall_percentage <= $from){
                    echo $gr['description'];
                    $remark_found = true;
                    break;
                }
            }

            if(!$remark_found){
                echo "-";
            }
            ?>
        </td>
    </tr>
    
    <tr>
        <td>
            <table>
                <!-- <tr>
                    <td style="font-weight:bold;font-size:9pt;">&nbsp;Result</td>
                    <td style="font-size:9pt;width:150px;">: 
                        <?php 
                        // Check if any student is absent in any exam
                        $any_absent = false;
                        foreach ($subjects as $s) {
                            if($s['is_available'] != 1) {
                                foreach ($exams as $ex) {
                                    $x = "SELECT id FROM exam_group_class_batch_exam_students 
                                         WHERE student_id = '".$student_value['id']."' 
                                         AND exam_group_class_batch_exam_id = '".$ex['id']."'";
                                    $x_m = $this->db->query($x);
                                    $x_m_result = $x_m->row_array();
                                    if($x_m_result) {
                                        $exam_student_id = $x_m_result['id'];
                                        
                                        $attendance_check = "SELECT attendence FROM exam_group_exam_results 
                                                            WHERE exam_group_class_batch_exam_student_id = '$exam_student_id' 
                                                            LIMIT 1";
                                        $att_result = $this->db->query($attendance_check);
                                        $att_data = $att_result->row_array();
                                        
                                        if($att_data && $att_data['attendence'] == "absent") {
                                            $any_absent = true;
                                            break 2;
                                        }
                                    }
                                }
                            }
                        }

                        if($any_absent) {
                            echo "<span style='color:red;font-weight:bold;'>Fail</span>";
                        } else {
                            // Check pass/fail based on percentage and failCount
                            if($failCount > 0 || $overall_percentage < 33) {
                                echo "<span style='color:red;font-weight:bold;'>Fail</span>";
                            } else {
                                // Division logic
                                if($overall_percentage >= 60) {
                                    echo "<span style='color:green;font-weight:bold;'>First Division Pass</span>";
                                } elseif($overall_percentage >= 45 && $overall_percentage <= 59.99) {
                                    echo "<span style='color:green;font-weight:bold;'>Second Division Pass</span>";
                                } elseif($overall_percentage >= 33 && $overall_percentage <= 44.99) {
                                    echo "<span style='color:green;font-weight:bold;'>Third Division Pass</span>";
                                } else {
                                    echo "<span style='color:red;font-weight:bold;'>Fail</span>";
                                }
                            }
                        }
                        ?>
                    </td>
                </tr> -->
                <!-- added on 14/04/26 -->
                 <tr>
        <td style="font-weight:bold;font-size:9pt;">&nbsp;Result</th>
        <td style="font-size:9pt;width:150px;">: 
            <?php 
            $min_pass = isset($min_pass_percent) ? $min_pass_percent : 35;
            
            // Calculate correct overall percentage from grand total
            //
            $correct_percentage = 0;
            if(isset($maximum_exam_marks_total) && $maximum_exam_marks_total > 0 && isset($grand_total_obtained)) {
                $correct_percentage = ($grand_total_obtained / $maximum_exam_marks_total) * 100;
            } elseif(isset($overall_percentage)) {
                $correct_percentage = $overall_percentage;
            }
            $correct_percentage = round($correct_percentage, 2);
            
            // Check if any subject actually failed based on subject percentage
            // NOT using failCount because it's incorrect
            $has_failed_subject = false;
            
            foreach ($subjects as $s) {
                if($s['is_available'] != 1) {
                    // Get subject total and max from your stored values
                    // Use the same calculation as your subject row
                    $subj_total = 0;
                    $subj_max = 0;
                    
                    foreach ($exams as $ex_index => $ex) {
                        if($ex_index == 2) continue; // Skip SA1
                        
                        $q_max = "SELECT * FROM exam_group_class_batch_exam_subjects 
                                 WHERE exam_group_class_batch_exams_id = '".$ex["id"]."' 
                                 AND subject_id = '".$s['id']."' LIMIT 1";
                        $row = $this->db->query($q_max)->row_array();
                        
                        $x = "SELECT id FROM exam_group_class_batch_exam_students 
                             WHERE student_id = '".$student_value['id']."' 
                             AND exam_group_class_batch_exam_id = '".$ex['id']."'";
                        $x_m = $this->db->query($x);
                        $x_result = $x_m->row_array();
                        $exam_student_id = isset($x_result['id']) ? $x_result['id'] : 0;
                        
                        if($exam_student_id) {
                            $y = "SELECT * FROM exam_group_class_batch_exam_subjects 
                                 WHERE subject_id = '".$s['id']."' 
                                 AND exam_group_class_batch_exams_id = '".$ex['id']."'";
                            $y_m = $this->db->query($y);
                            $y_result = $y_m->row_array();
                            $exam_subject_id = isset($y_result['id']) ? $y_result['id'] : 0;
                            
                            if($exam_subject_id && $row) {
                                $q_ob = "SELECT * FROM exam_group_exam_results 
                                        WHERE exam_group_class_batch_exam_student_id = '$exam_student_id' 
                                        AND exam_group_class_batch_exam_subject_id = '$exam_subject_id'";
                                $ob = $this->db->query($q_ob);
                                $ob_mark = $ob->row_array();
                                
                                $exam_total = 0;
                                $exam_max = floatval($row['max_marks']) + floatval($row['practical_marks']) + 
                                           floatval($row['project_marks']) + floatval($row['written_marks']);
                                
                                if($ob_mark && (!isset($ob_mark['attendence']) || $ob_mark['attendence'] != "absent")) {
                                    if(floatval($row['max_marks']) > 0 && isset($ob_mark['get_marks_attendance']) && $ob_mark['get_marks_attendance'] != "absent") {
                                        $exam_total += floatval($ob_mark['get_marks']);
                                    }
                                    if(floatval($row['practical_marks']) > 0 && isset($ob_mark['practical_marks_attendance']) && $ob_mark['practical_marks_attendance'] != "absent") {
                                        $exam_total += floatval($ob_mark['practical_marks']);
                                    }
                                    if(floatval($row['project_marks']) > 0 && isset($ob_mark['project_marks_attendance']) && $ob_mark['project_marks_attendance'] != "absent") {
                                        $exam_total += floatval($ob_mark['project_marks']);
                                    }
                                    if(floatval($row['written_marks']) > 0 && isset($ob_mark['written_marks_attendance']) && $ob_mark['written_marks_attendance'] != "absent") {
                                        $exam_total += floatval($ob_mark['written_marks']);
                                    }
                                }
                                
                                $subj_total += $exam_total;
                                $subj_max += $exam_max;
                            }
                        }
                    }
                    
                    if($subj_max > 0) {
                        $subj_percentage = ($subj_total / $subj_max) * 100;
                        if($subj_percentage < $min_pass && $subj_total > 0) {
                            $has_failed_subject = true;
                            break;
                        }
                    }
                }
            }
            
            // Display result based on subject failures (NOT using failCount)
            if($has_failed_subject) {
                echo "<span style='color:red;font-weight:bold;'>Fail</span>";
            } else {
                if($correct_percentage >= 60) {
                    echo "<span style='color:green;font-weight:bold;'>First Division Pass</span>";
                } elseif($correct_percentage >= 45) {
                    echo "<span style='color:green;font-weight:bold;'>Second Division Pass</span>";
                } elseif($correct_percentage >= $min_pass) {
                    echo "<span style='color:green;font-weight:bold;'>Pass</span>";
                } else {
                    echo "<span style='color:red;font-weight:bold;'>Fail</span>";
                }
            }
            ?>
        </th>
    </tr>
    <!-- end -->
            </table>
        </td>

        <!-- Percentage -->
        <?php if ($template->is_percentage == '1') { ?>
            <td>
                <table>
                    <tr>
                        <td style="font-weight: bold;font-size: 9pt;">Percentage</td>
                        <td style="font-size: 9pt">: <?php echo number_format($overall_percentage, 2, '.', '') . "%"; ?></td>
                    </tr>
                </table>
            </td>
        <?php } ?>

        <!-- Overall Grade -->
        <td style="padding-left:10px">
            <table>
                <tr>
                    <td style="font-weight:bold;font-size:9pt;width:110px;">Over All Grade</td>
                    <td style="font-size:9pt">:  
                        <?php
                        $grade_found = false;
                        $grade_data_sorted = $grade_data_set;
                        usort($grade_data_sorted, function($a, $b) {
                            return $b['mark_from'] - $a['mark_from'];
                        });
                        
                        foreach ($grade_data_sorted as $gr) {
                            $from = floatval($gr['mark_from']);
                            $to = floatval($gr['mark_upto']);
                            
                            if($overall_percentage >= $to && $overall_percentage <= $from) {
                                echo "<span style='font-weight:bold;'>" . $gr['name'] . "</span>";
                                $grade_found = true;
                                break;
                            }
                        }
                        
                        if(!$grade_found) echo "-";
                        ?>
                    </td>
                </tr>
            </table>
        </td>

        <!-- Result Date -->
        <td style="padding-left:10px">
            <table>
                <tr>
                    <td style="font-weight: bold;font-size: 9pt;width:90px">Result Date</td>
                    <td style="font-size: 9pt">: <?php echo date('d/m/Y'); ?></td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<!-- end -->
        <!-- <?php 
                    if($template->is_grade == 1 && $template->is_grading_scale == 1 ) {
                 ?>
        <table width="100%" style="margin-top:0px;border:1px solid black ; background-color:lightblue;">
            <tr>

                <th style="font-size: 9pt;" colspan="6">
                    <?php if($template->gradring_scale_heading != "") echo $template->gradring_scale_heading; else echo "Grading scale for scholastic are as:- Grades are awarded on a grading scale as follows.";  ?>
                </th>
            </tr>

            <tr>
                <?php
                            if($template->is_grading_scale == "1"){
                                ?>
                <?php
                            foreach ($grade_data_set as  $gr) {
                                ?>
                <td>
                    <table style="border:1px solid black;">

                        <tr>
                            <td style="font-size: 9pt;width:80;"><strong><?php  echo $gr['name'] ?> :</strong>
                                <?php echo $gr['mark_from']  ?> - <?php echo $gr['mark_upto'] ?></td>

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
        <?php } ?> -->
        <?php 
                            $g_total = 0;
                        ?>
         <table width="100%" style="margin-top:25px; margin-bottom:25px;">
    <tr>

        <td style="font-weight: bold;font-size: 9pt;width:120px;text-align: left; vertical-align: bottom;">
            <?php if($examgroup['class_teacher_signature'] != ""){ ?>
                <img src="<?php echo base_url('uploads/marksheet/' . $examgroup['class_teacher_signature']); ?>"
                     width="80" height="50">
            <?php } ?>
            <br><br>
            Class Teacher Signature
        </td>

        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center; vertical-align: bottom;">
            <?php if($template->middle_sign != "" ){ ?>
                <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>"
                     width="80" height="50">
            <?php } ?>
            <br><br>
            Parent Signature
        </td>

        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: right; vertical-align: bottom;">
            <?php if($template->right_sign != "" ){ ?>
                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>"
                     width="80" height="50">
            <?php } ?>
            <br><br>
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





<!-- 
//adding backend code  -->




<!-- public function print_final_marksheet() {
    
    ini_set("pcre.backtrack_limit", "5000000");
    
    $data = array();

    $data['total_stud'] = $this->input->post('total_stud');
    $group_id = $this->input->post('exam_group_id_id');
    $data['template'] = $this->marksheet_model->get($this->input->post('marksheet_template'));
    $term = $this->input->post('term'); // Get the selected term
    
    $g = "select * from exam_groups where id = ".$group_id;
    $g_data = $this->db->query($g);
    $data['g_data_set'] =  $g_data->row_array();

    $grade = "select * from grades where exam_type = '".$data['g_data_set']['exam_type']."' ";
    $grade_data = $this->db->query($grade);
    $data['grade_data_set'] =  $grade_data->result_array();

    $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
    $s = implode("," ,$students_array);
   
    $qs = "SELECT students.*, school_houses.house_name 
            FROM students 
            LEFT JOIN school_houses ON students.school_house_id = school_houses.id 
            WHERE students.id IN ($s)";

    $students_data = $this->db->query($qs);
    $students =  $students_data->result_array();

    $data['students'] = $students;
    
    foreach($students_array as $stud){
        // Your existing code for logging
    }
    
    $q = "SELECT * FROM exam_group_class_batch_exams WHERE exam_group_id = '$group_id' and is_active = 1 ORDER BY sort ASC";
    
    $query = $this->db->query($q);

    $exams_ids =  $query->result_array();
    $data['exams'] = $exams_ids;

   $q1 = "SELECT 
    subjects.id,
    subjects.name,
    exam_group_class_batch_exam_subjects.default_subject,
    exam_group_class_batch_exam_subjects.order_id
        FROM subjects
        JOIN exam_group_class_batch_exam_subjects 
            ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
        JOIN exam_group_class_batch_exams 
            ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
        WHERE exam_group_class_batch_exam_subjects.add_to_result = 1
        AND exam_group_class_batch_exams.exam_group_id = $group_id
        GROUP BY subjects.id
        ORDER BY 
            COALESCE(exam_group_class_batch_exam_subjects.order_id, 9999) ASC,
            subjects.name ASC";

    $query1 = $this->db->query($q1);

    $data['subjects']  =  $query1->result_array();

    $q2 = "SELECT 
        subjects.id,
        subjects.name,
        exam_group_class_batch_exam_subjects.order_id
    FROM subjects
    JOIN exam_group_class_batch_exam_subjects 
        ON subjects.id = exam_group_class_batch_exam_subjects.subject_id
    JOIN exam_group_class_batch_exams 
        ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id
    WHERE exam_group_class_batch_exam_subjects.add_to_result = 0
      AND exam_group_class_batch_exams.exam_group_id = $group_id
    GROUP BY subjects.id
    ORDER BY 
        COALESCE(exam_group_class_batch_exam_subjects.order_id, 9999) ASC,
        subjects.name ASC";
    
    $query2 = $this->db->query($q2);

    $data['skill_subjects'] = $query2->result_array();
    
  
    $data['sch_setting'] = $this->sch_setting_detail;
    $data['session_id'] = $this->input->post('session_id');


    $q = "SELECT * from exam_groups where id = ".$group_id;
    $k = $this->db->query($q);
    $k2 = $k->row_array();

    $data['examgroup'] = $k2;
    $data['working_days'] = $k2['description'];
    $data['min_pass_percent'] = $k2['min_passing_percentage'];

    $g_total_arr = array();

    $g1 = "SELECT * from exam_group_class_batch_exams where exam_group_id = ".$group_id;
    $g1_data = $this->db->query($g1);
    $row_data1 =  $g1_data->row_array();
    $class_id = $row_data1['class_id'];

    $studentList = $this->examgroupstudent_model->searchExamStudents($group_id,$class_id ,$data['session_id']);

    foreach($studentList as $student_value){
        
        $g_total = 0;
        
        foreach ($data['exams'] as  $e) {
            
            foreach ($data['subjects'] as $s1) {

                 $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value->student_id."' and exam_group_class_batch_exam_id  =  '".$e['id']."' ";

                $x_m = $this->db->query($x);

                $x_m_result =  $x_m->row_array();
                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$e['id']."'";

                $y_m = $this->db->query($y);

                $y_m_result = $y_m->row_array();

                if(isset($y_m_result['id'])){
                    
                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];
                    
                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                    
                    $ob_marks= $this->db->query($q_ob_marks);
                    $ob_mark =  $ob_marks->row_array();

                    $t = $ob_mark['get_marks'] + $ob_mark['practical_marks']+$ob_mark['project_marks'];
                                                        
                    $g_total = $g_total + $t;
                }

            } 
             
        } 

        array_push($g_total_arr,array('stud_id' => $student_value->student_id, 'g_total' => $g_total ));
    }

    function sortByAmount($x, $y) {
        
        return $x['g_total'] - $y['g_total'];
    }

    usort($g_total_arr, 'sortByAmount');
    
    $rank = array_reverse($g_total_arr);
    $ranks = array();
    
    foreach ($rank as $r) {

        $ranks[$r['stud_id']] = $r['g_total'];
    }
    
    $data['ranks'] = $ranks;

    // Determine which view to load based on term and exam type
    if($data['g_data_set']['exam_type'] == "coll_grade_system"){ 
        $student_exam_page = $this->load->view('admin/examresult/tbse_print_marksheet', $data, true);
    } elseif($data['g_data_set']['exam_type'] == "gpa"){ 
        $student_exam_page = $this->load->view('admin/examresult/_upmsp_printmarksheet', $data, true);
    } else {
        // Load different views based on selected term
        switch($term) {
            case 'term1':
                // $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                 $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_mahesh', $data, true);
                break;
            case 'term2':
                // $student_exam_page = $this->load->view('admin/examresult/sa2_printmarksheet', $data, true);
                 $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_mahesh_term2', $data, true);
                break;
            case 'annual':
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet', $data, true);
                //  $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                break;
            default:
                // Fallback to default view
                if($data['template']->marksheet_type == 'sa1'){
                    $student_exam_page = $this->load->view('admin/examresult/sa1_printmarksheet', $data, true);
                } else if($data['template']->marksheet_type == 'sa2'){
                    $student_exam_page = $this->load->view('admin/examresult/sa2_printmarksheet', $data, true);
                } else {
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet', $data, true);
                }
                break;
        }
    }

    $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
    
    $mpdf = new \Mpdf\Mpdf(); 
    
    // Set the page margins (adjust these values as needed)
    $mpdf->SetMargins(5, 0, 5, 0);                                 
    $mpdf->WriteHTML($student_exam_page);
    
    $mpdf->Output('student_exam_result.pdf', 'I'); 
} -->


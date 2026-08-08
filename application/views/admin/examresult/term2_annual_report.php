<?php
$CI =& get_instance();
$CI->load->model('stuattendence_model');
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Term-1 Marksheet</title>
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

        


<table style="font-size:8pt; width:100%;" border="1" bordercolor="lightgrey" cellspacing="0">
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
                    
                    // Count columns for this exam (including TOTAL column)
                    $colspan = 0;
                    if(floatval($v) != 0) $colspan++;
                    if(floatval($v1) != 0) $colspan++;
                    if(floatval($v2) != 0) $colspan++;
                    if(floatval($v3) != 0) $colspan++;
                    
                    // Add 1 for the TOTAL column
                    if($exam_count == 1 || $exam_count == 2) {
                        $colspan++;
                    }
                    
            ?>
            <?php if($exam_count == 3) { $colspan++; } ?>
                <th colspan="<?php echo $colspan; ?>" <?php if($template->is_grade == 0) echo 'style="width:12%"'; ?> >
                    <?php echo $e['exam'] ?>
                </th>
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
                
                <!-- Add FA1(TOTAL) and FA2(TOTAL) in the same row as TH/O/PR/WT -->
                <?php if($e_idx == 0) { ?>
                    <th>TOTAL</th>
                <?php } ?>
                
                <?php if($e_idx == 1) { ?>
                    <th>TOTAL</th>
                <?php } ?>
                <?php if($e_idx == 2) { ?>
                <th>TOTAL</th>
            <?php } ?>
                        <?php } ?>
        </tr>
    
        <!-- MARKS ROW -->
        <?php if($template->full_grade_marksheet == '0'){ ?>
        <tr style="background-color:lightblue" >
            <th style="padding-bottom: 7px; padding-top: 7px; text-align: center;">MARKS</th>

            <?php 
            $marks_row_total = 0;
            $fa1_marks_total = 0;
            $fa2_marks_total = 0;
            $sa1_marks_total = 0;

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
                
                if($e_index == 0) {
                    $fa1_marks_total = $current_exam_total;
                } else if($e_index == 1) {
                    $fa2_marks_total = $current_exam_total;
                } else if($e_index == 2) {
                    $sa1_marks_total = $current_exam_total;
                }
                
            ?>
                <?php if(floatval($f) != 0) { ?>
                    <td style="text-align: center; padding: 5px;border-left: <?php echo ($e_index > 0 && $e_index != 2) ? '2px' : '1px'; ?> solid black;">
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
                
                <!-- Add FA1(TOTAL) column after FA1 -->
                <?php if($e_index == 0) { ?>
                    <td style="text-align: center;">
                        <?php echo formatTwoDigits(floatval($fa1_marks_total)); ?>
                    </td>
                <?php } ?>
                
                <!-- Add FA2(TOTAL) column after FA2 -->
                <?php if($e_index == 1) { ?>
                    <td style="text-align: center;">
                        <?php echo formatTwoDigits(floatval($fa2_marks_total)); ?>
                    </td>
                <?php } ?>
                        <?php if($e_index == 2) { ?>
            <td style="text-align: center;">
                <?php echo formatTwoDigits(floatval($sa1_marks_total)); ?>
            </td>
        <?php } ?>
            <?php } ?>

            <?php 
            // Changed logic: FA1 + FA2 + SA1
            $marks_final_total = $fa1_marks_total + $fa2_marks_total + $sa1_marks_total;
            ?>
            
            <td style="text-align: center; border-left: 2px solid black;"><?php echo $marks_final_total; ?></td>

            <?php if($template->is_grade == '1'){ ?>
                <td style="text-align: center; border-left: 2px solid black;"><?php echo $max_grade; ?></td>
            <?php } ?>
        </tr>
        <?php } ?>

        <!-- SUBJECT ROWS -->
        <?php
        $g_total = 0;
        $mm = 0;
        $subject_fa1_totals = array();
        $subject_fa2_totals = array();
        $subject_fa1_max = array();
        $subject_fa2_max = array();
        $subject_sa1_max = array();

        foreach ($subjects as $s) {
            $sub_mm = 0; 
            $subject_wise_total = 0; 
            $subjectwise_max_marks_tot = 0;
            $sa1_total = 0;
            $fa1_max_marks = 0;
            $fa2_max_marks = 0;
            $sa1_max_marks = 0;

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

                    $current_exam_max = $y_m_result['max_marks'] + $y_m_result['theory_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                    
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
                        if($ex_index == 0 || $ex_index == 1) {
                            $colspan_count++;
                        }
                ?>
                        <td colspan="<?php echo $colspan_count; ?>" style="text-align: center; border-top: 1px solid black; border-left: <?php echo ($ex_index > 0 && $ex_index != 2) ? '2px' : '1px'; ?> solid black;">
                            Absent
                        </td>
                <?php
                        $exam_attendance_status = "Absent";
                    } else { 
                        $current_exam_total = 0;
                        
                        // TH column
                        if(floatval($max_marks['max_marks']) != 0) {
                ?>
                            <td style="text-align: center; border-top: 1px solid black; padding: 5px; border-left: <?php echo ($ex_index > 0 && $ex_index != 2) ? '2px' : '1px'; ?> solid black;">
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
                    
                    if($ex_index == 0) {
                        $fa1_total = $get_marks_value + $practical_marks_value + $project_marks_value + $written_marks_value;
                        $subject_fa1_totals[$s['id']] = $fa1_total;
                    } else if($ex_index == 1) {
                        $fa2_total = $get_marks_value + $practical_marks_value + $project_marks_value + $written_marks_value;
                        $subject_fa2_totals[$s['id']] = $fa2_total;
                    } else if($ex_index == 2) {
                        $sa1_total = $get_marks_value + $practical_marks_value + $project_marks_value + $written_marks_value;
                    }
                    
                    $subject_wise_total = $get_marks_value + $subject_wise_total + $practical_marks_value + $project_marks_value + $written_marks_value;
                ?>
                    
                    <!-- Add FA1(TOTAL) column after FA1 -->
                    <?php if($ex_index == 0) { ?>
                        <td style="text-align: center; border-top: 1px solid black;">
                            <?php 
                            if($template->full_grade_marksheet == '1') {
                                if($fa1_max_marks > 0) {
                                    $per_mark = ($fa1_total / $fa1_max_marks) * 100;
                                    foreach ($grade_data_set as $gr) {
                                        if($per_mark >= $gr['mark_from'] && $per_mark <= $gr['mark_upto']) {
                                            echo $gr['name']; break;
                                        }
                                    } 
                                } else { echo "-"; }
                            } else {
                                echo formatTwoDigits(floatval($fa1_total));
                            }  
                            ?>
                        </td>
                    <?php } ?>
                    
                    <!-- Add FA2(TOTAL) column after FA2 -->
                    <?php if($ex_index == 1) { ?>
                        <td style="text-align: center; border-top: 1px solid black;">
                            <?php 
                            if($template->full_grade_marksheet == '1') {
                                if($fa2_max_marks > 0) {
                                    $per_mark = ($fa2_total / $fa2_max_marks) * 100;
                                    foreach ($grade_data_set as $gr) {
                                        if($per_mark >= $gr['mark_from'] && $per_mark <= $gr['mark_upto']) {
                                            echo $gr['name']; break;
                                        }
                                    } 
                                } else { echo "-"; }
                            } else {
                                echo formatTwoDigits(floatval($fa2_total));
                            }  
                            ?>
                        </td>
                    <?php } ?>
                    <!-- Add SA1(TOTAL) column after SA1 -->
            <?php if($ex_index == 2) { ?>
                <td style="text-align: center; border-top: 1px solid black;">
                    <?php 
        if($template->full_grade_marksheet == '1') {
            if($sa1_max_marks > 0) {
                $per_mark = ($sa1_total / $sa1_max_marks) * 100;
                foreach ($grade_data_set as $gr) {
                    if($per_mark >= $gr['mark_from'] && $per_mark <= $gr['mark_upto']) {
                        echo $gr['name']; break;
                    }
                } 
            } else { echo "-"; }
        } else {
            echo formatTwoDigits(floatval($sa1_total));
        }  
        ?>
    </td>
    <?php } ?>
                <?php } 
                
                // Changed logic: FA1 + FA2 + SA1
                $subject_final_total = $subject_fa1_totals[$s['id']] + $subject_fa2_totals[$s['id']] + $sa1_total;
                $subject_correct_max_marks = $fa1_max_marks + $fa2_max_marks + $sa1_max_marks;
                $g_total = $g_total + $subject_final_total;
                
                if($template->full_grade_marksheet == '0') {
                ?>
                 <td style="text-align:center; border-top: 1px solid black; border-left: 2px solid black;"> 
                    <?php 
                    if($subject_final_total != 0) {
                        echo $subject_final_total;
                        $subwisepercent = (int)get_percentage($subject_correct_max_marks, $subject_final_total);
                    } ?>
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
                            $gr_match_value = ($subject_final_total / $subject_correct_max_marks) * 100;
                            $grade_found = false;
                            
                            // Check grades from highest to lowest
                            if($gr_match_value >= 90.00 && $gr_match_value <= 100.00) {
                                echo "A++";
                                $grade_found = true;
                            } elseif($gr_match_value >= 80.00 && $gr_match_value <= 89.99) {
                                echo "A+";
                                $grade_found = true;
                            } elseif($gr_match_value >= 70.00 && $gr_match_value <= 79.99) {
                                echo "A";
                                $grade_found = true;
                            } elseif($gr_match_value >= 60.00 && $gr_match_value <= 69.99) {
                                echo "B";
                                $grade_found = true;
                            } elseif($gr_match_value >= 50.00 && $gr_match_value <= 59.99) {
                                echo "C";
                                $grade_found = true;
                            } elseif($gr_match_value >= 33.00 && $gr_match_value <= 49.99) {
                                echo "D";
                                $grade_found = true;
                            } elseif($gr_match_value >= 0.00 && $gr_match_value <= 32.99) {
                                echo "E";
                                $grade_found = true;
                            }
                            
                            if(!$grade_found) {
                                echo "-";
                            }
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
            $sa1_grand_total = 0;
            $fa1_grand_total = 0;
            $fa2_grand_total = 0;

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

                    if($exa_index == 0 || $exa_index == 1 || $exa_index == 2) {
                        $maximum_exam_marks_total = $maximum_exam_marks_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                    }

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
                        $max_mm_total = $max_mm_total + $y_m_result['get_marks'] + $y_m_result['practical_marks'] + $y_m_result['project_marks'] + $y_m_result['written_marks'];
                       
                        // Handle individual component absences
                        $get_marks_value = ($ob_mark['get_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['get_marks']);
                        $practical_marks_value = ($ob_mark['practical_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['practical_marks']);
                        $project_marks_value = ($ob_mark['project_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['project_marks']);
                        $written_marks_value = ($ob_mark['written_marks_attendance'] == "absent") ? 0 : floatval($ob_mark['written_marks']);
                        
                        $sub_wise_total = $sub_wise_total + $get_marks_value;
                        $sub_wise_prec_total = $sub_wise_prec_total + $practical_marks_value;
                        $sub_wise_proj_total = $sub_wise_proj_total + $project_marks_value;
                        $sub_wise_written_total = $sub_wise_written_total + $written_marks_value;
                        
                        if($exa_index == 0) {
                            $fa1_grand_total += $get_marks_value + $practical_marks_value + $project_marks_value + $written_marks_value;
                        } else if($exa_index == 1) {
                            $fa2_grand_total += $get_marks_value + $practical_marks_value + $project_marks_value + $written_marks_value;
                        } else if($exa_index == 2) {
                            $sa1_grand_total += $get_marks_value + $practical_marks_value + $project_marks_value + $written_marks_value;
                        }
                    }
                }
                
                // TH column
                if(floatval($t_l) != 0) {
            ?>
                <td style="text-align: center; border-top: 1px solid black; padding: 5px; border-left: <?php echo ($exa_index > 0 && $exa_index != 2) ? '2px' : '1px'; ?> solid black;">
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
                
                <!-- Add FA1(TOTAL) column after FA1 -->
                <?php if($exa_index == 0) { ?>
                    <td style="text-align: center; border-top: 1px solid black;">
                        <?php echo formatTwoDigits(floatval($fa1_grand_total)); ?>
                    </td>
                <?php } ?>
                
                <!-- Add FA2(TOTAL) column after FA2 -->
                <?php if($exa_index == 1) { ?>
                    <td style="text-align: center; border-top: 1px solid black;">
                        <?php echo formatTwoDigits(floatval($fa2_grand_total)); ?>
                    </td>
                <?php } ?>
                <!-- Add SA1(TOTAL) column after SA1 -->
        <?php if($exa_index == 2) { ?>
            <td style="text-align: center; border-top: 1px solid black;">
                <?php echo formatTwoDigits(floatval($sa1_grand_total)); ?>
            </td>
        <?php } ?>
            <?php } ?>
            
            <?php
            if($template->full_grade_marksheet == '0') { 
                // Changed logic: FA1 + FA2 + SA1
                $grand_total_obtained = $fa1_grand_total + $fa2_grand_total + $sa1_grand_total;
            ?>
                <td style="text-align:center; border-top: 1px solid black; border-left: 2px solid black;">
                    <?php echo formatTwoDigits($grand_total_obtained) . '/' . formatTwoDigits($maximum_exam_marks_total); ?>
                </td>
                
                <?php if($template->is_grade == 1) { ?>
                <td style="text-align:center; border-top: 1px solid black; border-left: 2px solid black;">
                    <?php
                    if($maximum_exam_marks_total > 0) {
                        $per_mark = ($grand_total_obtained / $maximum_exam_marks_total) * 100;
                        $grade_found = false;
                        
                        // Check grades from highest to lowest
                        if($per_mark >= 90.00 && $per_mark <= 100.00) {
                            echo "A++";
                            $grade_found = true;
                        } elseif($per_mark >= 80.00 && $per_mark <= 89.99) {
                            echo "A+";
                            $grade_found = true;
                        } elseif($per_mark >= 70.00 && $per_mark <= 79.99) {
                            echo "A";
                            $grade_found = true;
                        } elseif($per_mark >= 60.00 && $per_mark <= 69.99) {
                            echo "B";
                            $grade_found = true;
                        } elseif($per_mark >= 50.00 && $per_mark <= 59.99) {
                            echo "C";
                            $grade_found = true;
                        } elseif($per_mark >= 33.00 && $per_mark <= 49.99) {
                            echo "D";
                            $grade_found = true;
                        } elseif($per_mark >= 0.00 && $per_mark <= 32.99) {
                            echo "E";
                            $grade_found = true;
                        }
                        
                        if(!$grade_found) {
                            echo "-";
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
   SUBJECT PERFORMANCE GRAPH
   ===================================================== */

/* ---------- 1. COLLECT SUBJECT DATA ---------- */
$subjectNames = [];
$subjectPercentages = [];

foreach ($subjects as $subject) {

    $subject_id   = $subject['id'];
    $subject_name = $subject['name'];

    $total_obtained = 0;
    $total_max      = 0;

    foreach ($exams as $exam) {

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

        // Calculate max marks for this subject in this exam
        $exam_max = 0;
        if ($subject_exam['max_marks'] > 0) $exam_max += $subject_exam['max_marks'];
        if ($subject_exam['practical_marks'] > 0) $exam_max += $subject_exam['practical_marks'];
        if ($subject_exam['project_marks'] > 0) $exam_max += $subject_exam['project_marks'];
        if ($subject_exam['written_marks'] > 0) $exam_max += $subject_exam['written_marks'];
        
        $exam_got = 0;
        
        if (!$marks) {
            // If no marks record exists, student is absent - max marks still count
            $exam_got = 0;
        } else {
            // Check if student is completely absent for this exam
            if (isset($marks['attendence']) && $marks['attendence'] === 'absent') {
                // Student completely absent
                $exam_got = 0;
            } else {
                // Student is present (or partial attendance)
                if ($subject_exam['max_marks'] > 0) {
                    if (isset($marks['get_marks_attendance']) && $marks['get_marks_attendance'] === 'absent') {
                        $exam_got += 0;
                    } else {
                        $exam_got += floatval($marks['get_marks'] ?? 0);
                    }
                }

                if ($subject_exam['practical_marks'] > 0) {
                    if (isset($marks['practical_marks_attendance']) && $marks['practical_marks_attendance'] === 'absent') {
                        $exam_got += 0;
                    } else {
                        $exam_got += floatval($marks['practical_marks'] ?? 0);
                    }
                }

                if ($subject_exam['project_marks'] > 0) {
                    if (isset($marks['project_marks_attendance']) && $marks['project_marks_attendance'] === 'absent') {
                        $exam_got += 0;
                    } else {
                        $exam_got += floatval($marks['project_marks'] ?? 0);
                    }
                }

                if ($subject_exam['written_marks'] > 0) {
                    if (isset($marks['written_marks_attendance']) && $marks['written_marks_attendance'] === 'absent') {
                        $exam_got += 0;
                    } else {
                        $exam_got += floatval($marks['written_marks'] ?? 0);
                    }
                }
            }
        }
        
        // Add to overall totals (MAX MARKS ALWAYS COUNT, even if absent!)
        $total_obtained += $exam_got;
        $total_max += $exam_max;
    }

    // Calculate percentage
    $percent = ($total_max > 0) ? round(($total_obtained / $total_max) * 100, 1) : 0;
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

                        <tr><th colspan="8" style="padding:10px 0;border:none">EVALUATION</th></tr>
                        
                        <tr style="background-color:lightblue">
                            
                            <th style="padding: 5px 5px 5px 5px;">SUBJECTS</th>
                            
                            <?php foreach ($exams as  $e) { ?>

                            <?php if($BlankExmList[$e['exam']] == 0){ ?>
                                
                            <th><?php echo strtoupper($e['exam']); ?> </th>        
                            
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
                                                            
                                                        $max_total_skill = $max_total_skill + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                                                            
                                                        $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];

                                                        $max_total_skill_2 = $max_total_skill_2 + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                                                    
                                                        $subject_wise_total_skill = $subject_wise_total_skill + floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['written_marks']);
                                                        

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

                                        <td style="text-align: center;" >
                                            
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
                        
                        <tr style="background-color:lightblue" >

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
                                                
                                                $sub_wise_total_skill = $sub_wise_total_skill + $ob_mark['get_marks'] + $ob_mark['practical_marks'] + $ob_mark['project_marks'] + $ob_mark['written_marks'];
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

        <table width="100%" style="margin-top:0px;border-top:1px solid lightgrey;background-color:lightblue;" cellspacing="0" cellpadding="3">

            <tr>
                <td colspan="3" style="font-weight: bold;font-size: 9pt;"><br>&nbsp;Class Teacher's Remarks:

                    <?php
                            $k = $mm;
                            //$per = $g_total / $k * 100;
                            foreach ($grade_data_set as  $gr) {

                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                    
                                    echo $gr['description'];
                                }
                            } 
                            
                            ?>

                </td>

                <?php #echo "<pre>";print_r($template);exit('TEST');

                        
        
                         $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $session_id);

                         $ss_id_ar = $this->db->get_where('student_session',$ses_stud_id);
                         $ss_id = $ss_id_ar->row_array();

                       
                       ?>
                 <!-- <td style="font-size: 9pt;">
    <br>&nbsp;<strong>&nbsp;&nbsp;Attendance &nbsp;&nbsp;&nbsp;&nbsp;:</strong>
    <?php
        // ✅ Use same totals as month-wise section
        echo $total_present . '/' . $total_working;
    ?>
</td> -->

            </tr>

            <tr>
                <td>
                    <table>

                        <tr>
                            <td style="font-weight:bold;font-size:9pt;">&nbsp;Result</td>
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

                            <td style="font-size:9pt;width:120px; white-space:nowrap;">:
  <?php
        if($exam_attendance_status == ''){

            if($min_pass_percent > $per_mark){
                echo "<span style='white-space:nowrap;'>Fail</span>";

            }else{

                if($failCount != 0){
                    echo "<span style='white-space:nowrap;'>Fail</span>";

                }else{

                    $per_mark = $g_total * 100 / $maximum_exam_marks_total;

                    if($per_mark > 60){
                        echo "<span style='white-space:nowrap;'>First Division Pass</span>";

                    }elseif ($per_mark <= 59.99 && $per_mark >= 45) {
                        echo "<span style='white-space:nowrap;'>Second Division Pass</span>";

                    }elseif ($per_mark <= 44.99 && $per_mark >= 33) {
                        echo "<span style='white-space:nowrap;'>Third Division Pass</span>";

                    }else{
                        echo "<span style='white-space:nowrap;'>Fail</span>";
                    }
                }
            }
        }else{
            echo "<span style='white-space:nowrap;'>Fail</span>";
        }
    ?>
</td>
                        </tr>

                    </table>
                </td>

                <td>
                    <?php
                            if($template->is_percentage == '1'){
                                ?>

                    <table>
                        <tr>
                            <td style="font-weight: bold;font-size: 9pt;">Percentage</td>
                            <td style="font-size: 9pt">:
                                <?php echo number_format($per_mark, 2, '.', '')."%"; ?>
                            </td>
                        </tr>


                    </table>
                    <?php
                            } 
                        ?>
                </td>



                <td style="padding-left:10px">
                    <table>

                        <tr>
                            <td style="font-weight:bold;font-size:9pt;width:110px;">Over All Grade</td>
                            <td style="font-size:9pt">: <?php

                                            foreach ($grade_data_set as  $gr) {

                                                 if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                    echo $gr['name'];
                                                 }
                                             } 
                                         ?> </td>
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


        </table>
        <?php 
                    if($template->is_grade == 1 && $template->is_grading_scale == 1 ) {
                 ?>
        <!-- <table width="100%" style="margin-top:0px;border:1px solid black ; background-color:lightblue;">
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


        </table> -->
        <?php } ?>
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

    <!-- <?php

        $failCount++; 
    
        $previousKey = $key;

        $is_fail = '';
    }

} ?> -->
<!-- //adding graph data 13-01 -->
 <!-- Why percentage (not raw marks)

Different subjects have different max marks:

Science → 20

Maths → 100

Percentage puts all subjects on same scale (0–100)
➡️ That’s why graph comparison is correct. -->
<!-- Percentage = (Total marks obtained ÷ Total maximum marks) × 100
Science: 16 / 20 × 100 = 80% -->

            <!-- if you want clear graph go to examwise_marksheet_old.php file old you will find code 13-01 -->

<!-- <?php
        $subjectNames = [];
        $subjectPercentages = [];

        foreach ($subjects as $subject) {
            $subject_id = $subject['id'];
            $subject_name = $subject['name'];
            
            $subject_total_obtained = 0;
            $subject_total_max = 0;
            
            foreach ($exams as $exam) {
                $student_exam_q = "SELECT id FROM exam_group_class_batch_exam_students 
                                WHERE student_id = '{$student_value['id']}' 
                                AND exam_group_class_batch_exam_id = '{$exam['id']}'";
                $student_exam = $this->db->query($student_exam_q)->row_array();
                
                if ($student_exam) {
                    $exam_student_id = $student_exam['id'];
                    
                    $subject_exam_q = "SELECT * FROM exam_group_class_batch_exam_subjects 
                                    WHERE exam_group_class_batch_exams_id = '{$exam['id']}' 
                                    AND subject_id = '{$subject_id}'";
                    $subject_exam = $this->db->query($subject_exam_q)->row_array();
                    
                    if ($subject_exam) {
                        $exam_subject_id = $subject_exam['id'];
                        
                        $marks_q = "SELECT * FROM exam_group_exam_results 
                                WHERE exam_group_class_batch_exam_student_id = '{$exam_student_id}' 
                                AND exam_group_class_batch_exam_subject_id = '{$exam_subject_id}'";
                        $marks = $this->db->query($marks_q)->row_array();
                        
                        if ($marks && $marks['attendence'] != 'absent') {
                            $max_marks = 0;
                            $obtained_marks = 0;
                            
                            if (isset($subject_exam['max_marks']) && $subject_exam['max_marks'] > 0) {
                                $max_marks += floatval($subject_exam['max_marks']);
                                if (isset($marks['get_marks_attendance']) && $marks['get_marks_attendance'] != 'absent') {
                                    $obtained_marks += floatval($marks['get_marks']);
                                }
                            }
                            
                            if (isset($subject_exam['practical_marks']) && $subject_exam['practical_marks'] > 0) {
                                $max_marks += floatval($subject_exam['practical_marks']);
                                if (isset($marks['practical_marks_attendance']) && $marks['practical_marks_attendance'] != 'absent') {
                                    $obtained_marks += floatval($marks['practical_marks']);
                                }
                            }
                            
                            if (isset($subject_exam['project_marks']) && $subject_exam['project_marks'] > 0) {
                                $max_marks += floatval($subject_exam['project_marks']);
                                if (isset($marks['project_marks_attendance']) && $marks['project_marks_attendance'] != 'absent') {
                                    $obtained_marks += floatval($marks['project_marks']);
                                }
                            }
                            
                            if (isset($subject_exam['written_marks']) && $subject_exam['written_marks'] > 0) {
                                $max_marks += floatval($subject_exam['written_marks']);
                                if (isset($marks['written_marks_attendance']) && $marks['written_marks_attendance'] != 'absent') {
                                    $obtained_marks += floatval($marks['written_marks']);
                                }
                            }
                            
                            $subject_total_obtained += $obtained_marks;
                            $subject_total_max += $max_marks;
                        }
                    }
                }
            }
            
            if ($subject_total_max > 0) {
                $percentage = ($subject_total_obtained / $subject_total_max) * 100;
                $percentage = round($percentage, 1);
                
                if ($percentage > 100) $percentage = 100;
                if ($percentage < 0) $percentage = 0;
            } else {
                $percentage = 0;
            }
            
            $subjectNames[] = htmlspecialchars($subject_name, ENT_QUOTES, 'UTF-8') . " (R)";
            $subjectPercentages[] = $percentage;
        }

        if(isset($skill_subjects) && count($skill_subjects) > 0) {
            foreach ($skill_subjects as $s) {
                $skill_subject_id = $s['id'];
                $skill_subject_name = $s['name'];
                
                $skill_total_obtained = 0;
                $skill_total_max = 0;
                
                foreach ($exams as $exam) {
                    $stu_q = "SELECT id FROM exam_group_class_batch_exam_students
                            WHERE student_id = '{$student_value['id']}'
                            AND exam_group_class_batch_exam_id = '{$exam['id']}' LIMIT 1";
                    $stu_row = $this->db->query($stu_q)->row_array();
                    $exam_student_id = $stu_row['id'] ?? null;
                    
                    if ($exam_student_id) {
                        $subj_q = "SELECT * FROM exam_group_class_batch_exam_subjects
                                WHERE exam_group_class_batch_exams_id = '{$exam['id']}'
                                AND subject_id = '{$skill_subject_id}' LIMIT 1";
                        $subj_row = $this->db->query($subj_q)->row_array();
                        $exam_subj_id = $subj_row['id'] ?? null;
                        
                        if ($exam_subj_id) {
                            $res_q = "SELECT attendence,
                                            get_marks, get_marks_attendance,
                                            practical_marks, practical_marks_attendance,
                                            project_marks, project_marks_attendance,
                                            written_marks, written_marks_attendance
                                    FROM exam_group_exam_results
                                    WHERE exam_group_class_batch_exam_student_id = '$exam_student_id'
                                        AND exam_group_class_batch_exam_subject_id = '$exam_subj_id' LIMIT 1";
                            $res = $this->db->query($res_q)->row_array();
                            
                            if ($res && $res['attendence'] != 'absent') {
                                $max_th = floatval($subj_row['max_marks'] ?? 0);
                                $max_or = floatval($subj_row['practical_marks'] ?? 0);
                                $max_pr = floatval($subj_row['project_marks'] ?? 0);
                                $max_wt = floatval($subj_row['written_marks'] ?? 0);
                                
                                $max_marks = $max_th + $max_or + $max_pr + $max_wt;
                                
                                $obtained_marks = 0;
                                
                                if ($res['get_marks_attendance'] != 'absent') {
                                    $obtained_marks += floatval($res['get_marks'] ?? 0);
                                }
                                if ($res['practical_marks_attendance'] != 'absent') {
                                    $obtained_marks += floatval($res['practical_marks'] ?? 0);
                                }
                                if ($res['project_marks_attendance'] != 'absent') {
                                    $obtained_marks += floatval($res['project_marks'] ?? 0);
                                }
                                if ($res['written_marks_attendance'] != 'absent') {
                                    $obtained_marks += floatval($res['written_marks'] ?? 0);
                                }
                                
                                $skill_total_obtained += $obtained_marks;
                                $skill_total_max += $max_marks;
                            }
                        }
                    }
                }
                
                if ($skill_total_max > 0) {
                    $skill_percentage = ($skill_total_obtained / $skill_total_max) * 100;
                    $skill_percentage = round($skill_percentage, 1);
                    
                    if ($skill_percentage > 100) $skill_percentage = 100;
                    if ($skill_percentage < 0) $skill_percentage = 0;
                } else {
                    $skill_percentage = 0;
                }
                
                $subjectNames[] = htmlspecialchars($skill_subject_name, ENT_QUOTES, 'UTF-8') . " (E)";
                $subjectPercentages[] = $skill_percentage;
            }
        }

        if (empty($subjectNames)) {
            $subjectNames = ['Math (R)', 'Science (R)', 'English (R)'];
            $subjectPercentages = [75, 68, 82];
        }

        $labels_json = json_encode($subjectNames, JSON_HEX_APOS | JSON_HEX_QUOT);
        $data_json = json_encode($subjectPercentages);

        $colors = [];
        foreach ($subjectPercentages as $percent) {
            if ($percent >= 75) {
                $colors[] = '"#27ae60"';
            } elseif ($percent >= 50) {
                $colors[] = '"#f39c12"';
            } elseif ($percent >= 33) {
                $colors[] = '"#f1c40f"';
            } else {
                $colors[] = '"#e74c3c"';
            }
        }
        $colors_json = '[' . implode(',', $colors) . ']';

        $attendance_data_available = false;
        $total_present_days = 0;
        $total_working_days = 0;
        $total_absent_days = 0;
        $attendance_percentage = 0;

        if(isset($month_data) && !empty($month_data)) {
            $attendance_data_available = true;
            
            foreach ($month_data as $month) {
                $total_present_days += $month['present'];
                $total_working_days += $month['working'];
            }
            
            $total_absent_days = $total_working_days - $total_present_days;
            if ($total_absent_days < 0) $total_absent_days = 0;
            
            if ($total_working_days > 0) {
                $attendance_percentage = round(($total_present_days / $total_working_days) * 100, 1);
            }
        }
        ?>


<div style="margin-top: 30px; page-break-inside: avoid;"> -->
    
    <!-- Header -->
    <!-- <div style="text-align: center; margin-bottom: 20px;">
        <h4 style="font-size:14px;border-bottom:1px solid #ddd;display:inline-block;padding-bottom:5px;">
            PERFORMANCE ANALYTICS
        </h4>
    </div> -->
    
    <!-- Two Column Layout -->
            <!-- <div style="
                            display: flex;
                            flex-direction: row;
                            justify-content: space-between;
                            align-items: flex-start;
                            gap: 15px;
                            width: 100%;
                        ">

                                    <div style="
                                                        width: 65%;
                                                        border: 1px solid #eee;
                                                        padding: 10px;
                                                        border-radius: 6px;
                                                        background: #fff;
                                                ">

                                            <div style="text-align: center; margin-bottom: 10px;">
                                                <h5 style="font-size: 13px; color: #2c3e50; margin: 0;">
                                                SUBJECT PERFORMANCE (%)
                                                </h5>
                                                <span style="font-size:11px; color:#666; margin-left:10px;">
                            [Regular (R) & Evaluation (E) Subjects]
                        </span>
                                            </div>
            
                                        <?php
                                $chart_config = '{
                                    type: "bar",
                                    data: {
                                        labels: ' . $labels_json . ',
                                        datasets: [{
                                            label: "Score %",
                                            data: ' . $data_json . ',
                                            backgroundColor: ' . $colors_json . ',
                                            barPercentage: 0.6
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        legend: { display: false },
                                        layout: {
                                            padding: { top: 30 }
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
                                                    fontSize: 8,
                                                    maxRotation: 45,
                                                    minRotation: 0
                                                }
                                            }]
                                        },
                                        tooltips: {
                                            callbacks: {
                                                label: function(t){
                                                    var subjectType = t.xLabel.includes("(E)") ? "Evaluation" : "Regular";
                                                    return subjectType + " - " + t.yLabel + "%";
                                                }
                                            }
                                        },
                                        plugins: {
                                            datalabels: {
                                                anchor: "end",
                                                align: "top",
                                                formatter: function(v){ return v + "%"; },
                                                font: { size: 9, weight: "bold" }
                                            }
                                        }
                                    }
                                }';

                                    $chart_url = "https://quickchart.io/chart?width=450&height=240&plugins=datalabels&c=" . urlencode($chart_config);
                                        ?>
                                
                                                <div style="width: 100%; text-align: center;">
                                                    <img src="<?php echo $chart_url; ?>" 
                                                        style="width: 100%; max-width: 600px; height: auto; border: 1px solid #eee; border-radius: 4px;" 
                                                        alt="Performance Chart" />
                                                </div>
                                        
                                        <div style="text-align: center; margin-top: 10px; font-size: 9px;">
                                            <div style="display: inline-flex; flex-wrap: wrap; gap: 5px; justify-content: center;">
                                                <span style="background: #27ae60; color: white; padding: 2px 6px; border-radius: 2px;">≥75%</span>
                                                <span style="background: #f39c12; color: white; padding: 2px 6px; border-radius: 2px;">50-74%</span>
                                                <span style="background: #f1c40f; color: white; padding: 2px 6px; border-radius: 2px;">33-49%</span>
                                                <span style="background: #e74c3c; color: white; padding: 2px 6px; border-radius: 2px;">&lt;33%</span>
                                            </div>
                                        </div>
                                        
                    </div>
        
                                    <?php if($attendance_data_available): ?>
                        <div style="
                                            width: 32%;
                                            border: 1px solid #eee;
                                            padding: 10px;
                                            border-radius: 6px;
                                            background: #fff;
                                        ">

                            <div style="text-align: center; margin-bottom: 10px;">
                                <h5 style="font-size: 13px; color: #2c3e50; margin: 0;">
                                    ATTENDANCE SUMMARY
                                </h5>
                            </div>
                            
                            <?php
                                $attendance_chart = [
                                    'type' => 'pie',
                                    'data' => [
                                        'labels' => ['Present', 'Absent'],
                                        'datasets' => [[
                                            'data' => [$total_present_days, $total_absent_days],
                                            'backgroundColor' => ['#27ae60', '#e74c3c']
                                        ]]
                                    ],
                                    'options' => [
                                        'legend' => [
                                            'display' => true,
                                            'position' => 'bottom'
                                        ]
                                    ]
                                ];
                                
                                $attendance_chart_json = json_encode($attendance_chart);
                        $attendance_chart_url = "https://quickchart.io/chart?width=180&height=180&c=" . urlencode($attendance_chart_json);
                                ?>
                                
                                <div style="text-align: center;">
                                    <img src="<?php echo $attendance_chart_url; ?>" 
                                        style="width: 200px; height: 200px;" 
                                        alt="Attendance Chart" />
                                </div>
                                
                                <div style="margin-top: 15px; text-align: center; font-size: 11px;">
                                    <div style="margin-bottom: 5px;">
                                        <span style="color: #27ae60;">● Present: <?php echo $total_present_days; ?> days</span>
                                    </div>
                                    <div style="margin-bottom: 5px;">
                                        <span style="color: #e74c3c;">● Absent: <?php echo $total_absent_days; ?> days</span>
                                    </div>
                                    <div style="margin-bottom: 10px;">
                            <span style="color: #3498db;">● Total: <?php echo $total_working_days; ?> days</span>
                        </div>
                        <div style="padding: 8px; background: #f8f9fa; border-radius: 5px; display: inline-block;">
                            <div style="font-size: 10px; color: #666;">Attendance Rate</div>
                            <div style="font-size: 18px; font-weight: bold; color: #2c3e50;">
                                <?php echo $attendance_percentage; ?>%
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
            </div> -->
            
<!-- </div> -->
        <!-- ============ END TWO GRAPHS ============ -->
        <!-- //end -->
</body>

</html>


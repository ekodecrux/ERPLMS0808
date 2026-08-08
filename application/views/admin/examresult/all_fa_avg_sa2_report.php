<?php
$CI =& get_instance();
$CI->load->model('stuattendence_model');
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All FA's with SA2 Report mahesh</title>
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

        

<table style="width:100%; font-size:8pt" border="1" bordercolor="lightgrey" cellspacing="0" class="marks-table">
    <thead>
      <tr style="background-color:lightblue">
    <th style="width:30%">SUBJECTS</th>
    
    <?php
    // Calculate AVG of all FAs (FA1, FA2, FA3, FA4)
    $fa_names = array();
    $fa_count = 0;
    foreach ($exams as $ex_index => $ex) {
        // FA1, FA2, FA3, FA4 are at indices 0, 1, 3, 4
        if($ex_index == 0 || $ex_index == 1 || $ex_index == 3 || $ex_index == 4) {
            $fa_names[] = $ex['exam'];
            $fa_count++;
        }
    }
    $avg_label = "AVG (All FAs)";
    if($fa_count > 0) {
        $avg_label = "AVG (" . implode(" + ", $fa_names) . ")";
    }
    ?>
    
    <th style="width:20%"><?php echo $avg_label; ?></th>
    
    <?php
    // SA2 is at index 5
    $sa2_name = isset($exams[5]['exam']) ? $exams[5]['exam'] : 'SA2';
    ?>
    <th style="width:20%"><?php echo $sa2_name; ?></th>
    
    <th style="width:20%">TOTAL</th>
    <th style="width:10%">GRADE</th>
 </tr>
        
        <!-- MARKS ROW -->
        <tr style="background-color:lightblue">
            <th style="padding:7px; text-align:center;">MARKS</th>
            <?php
            // Calculate max marks for AVG of all FAs (FA1+FA2+FA3+FA4)/4
            $fa1_max_total = 0; $fa2_max_total = 0; $fa3_max_total = 0; $fa4_max_total = 0;
            $sa2_max_total = 0;
            
            // Get max marks for each exam from the first subject (or any subject)
            $selected_subject = null;
            foreach ($subjects as $s) {
                if($s['is_available'] != 1) {
                    $selected_subject = $s;
                    break;
                }
            }
            
            if($selected_subject) {
                foreach ($exams as $ex_index => $ex) {
                    $q = "SELECT * FROM exam_group_class_batch_exam_subjects 
                          WHERE exam_group_class_batch_exams_id = '".$ex["id"]."' 
                          AND subject_id = '".$selected_subject['id']."' LIMIT 1";
                    $row = $this->db->query($q)->row_array();
                    $exam_max = floatval($row['max_marks']) + floatval($row['practical_marks']) + 
                               floatval($row['project_marks']) + floatval($row['written_marks']);
                    
                    if($ex_index == 0) $fa1_max_total = $exam_max;
                    elseif($ex_index == 1) $fa2_max_total = $exam_max;
                    elseif($ex_index == 2) { /* SA1 - skip */ }
                    elseif($ex_index == 3) $fa3_max_total = $exam_max;
                    elseif($ex_index == 4) $fa4_max_total = $exam_max;
                    elseif($ex_index == 5) $sa2_max_total = $exam_max;
                }
            }
            
            $avg_fa_max = ($fa1_max_total + $fa2_max_total + $fa3_max_total + $fa4_max_total) / 4;
            $total_max = $avg_fa_max + $sa2_max_total;
            
            echo '<td style="text-align:center;">'.round($avg_fa_max).'</td>';
            echo '<td style="text-align:center;">'.round($sa2_max_total).'</td>';
            echo '<td style="text-align:center; font-weight:bold;">'.round($total_max).'</td>';
            
            // Grade for max marks row
            $grade_found = false;
            $grade_data_sorted = $grade_data_set;
            usort($grade_data_sorted, function($a, $b) {
                return $b['mark_from'] - $a['mark_from'];
            });
            $grade_display = "-";
            foreach ($grade_data_sorted as $gr) {
                if(100 >= $gr['mark_upto'] && 100 <= $gr['mark_from']) {
                    $grade_display = $gr['name'];
                    break;
                }
            }
            echo '<td style="text-align:center;">'.$grade_display.'</td>';
            ?>
        </tr>
    </thead>
    
    <tbody>
        <?php
        $grand_avg_fa = 0;
        $grand_sa2 = 0;
        $grand_total = 0;
        $grand_max_total = 0;
        $failCount = 0;
        $subject_count = 0;
        
        foreach ($subjects as $s) {
            if($s['is_available'] != 1) {
                $subject_count++;
                
                $fa1 = 0; $fa2 = 0; $fa3 = 0; $fa4 = 0;
                $sa2 = 0;
                $fa1_absent = false; $fa2_absent = false; $fa3_absent = false; $fa4_absent = false;
                $sa2_absent = false;
                
                foreach ($exams as $ex_index => $ex) {
                    // Get exam subject details
                    $q_max = "SELECT * FROM exam_group_class_batch_exam_subjects 
                             WHERE exam_group_class_batch_exams_id = '".$ex["id"]."' 
                             AND subject_id = '".$s['id']."' LIMIT 1";
                    $query_max = $this->db->query($q_max);
                    $max_data = $query_max->row_array();
                    
                    // Get student exam result
                    $x = "SELECT id FROM exam_group_class_batch_exam_students 
                         WHERE student_id = '".$student_value['id']."' 
                         AND exam_group_class_batch_exam_id = '".$ex['id']."'";
                    $x_m = $this->db->query($x);
                    $x_result = $x_m->row_array();
                    $exam_student_id = $x_result['id'];
                    
                    $y = "SELECT * FROM exam_group_class_batch_exam_subjects 
                         WHERE subject_id = '".$s['id']."' 
                         AND exam_group_class_batch_exams_id = '".$ex['id']."'";
                    $y_m = $this->db->query($y);
                    $y_result = $y_m->row_array();
                    $exam_subject_id = $y_result['id'];
                    
                    $q_ob = "SELECT * FROM exam_group_exam_results 
                            WHERE exam_group_class_batch_exam_student_id = '$exam_student_id' 
                            AND exam_group_class_batch_exam_subject_id = '$exam_subject_id'";
                    $ob = $this->db->query($q_ob);
                    $ob_mark = $ob->row_array();
                    
                    // Check if absent for all components
                    $all_absent = true;
                    if(floatval($max_data['max_marks']) > 0 && isset($ob_mark['get_marks_attendance']) && $ob_mark['get_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['practical_marks']) > 0 && isset($ob_mark['practical_marks_attendance']) && $ob_mark['practical_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['project_marks']) > 0 && isset($ob_mark['project_marks_attendance']) && $ob_mark['project_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['written_marks']) > 0 && isset($ob_mark['written_marks_attendance']) && $ob_mark['written_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    
                    // Calculate exam total
                    $exam_total = 0;
                    if(!$all_absent) {
                        if(floatval($max_data['max_marks']) > 0 && isset($ob_mark['get_marks_attendance']) && $ob_mark['get_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['get_marks']);
                        }
                        if(floatval($max_data['practical_marks']) > 0 && isset($ob_mark['practical_marks_attendance']) && $ob_mark['practical_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['practical_marks']);
                        }
                        if(floatval($max_data['project_marks']) > 0 && isset($ob_mark['project_marks_attendance']) && $ob_mark['project_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['project_marks']);
                        }
                        if(floatval($max_data['written_marks']) > 0 && isset($ob_mark['written_marks_attendance']) && $ob_mark['written_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['written_marks']);
                        }
                    }
                    
                    if($ex_index == 0) { $fa1 = $exam_total; $fa1_absent = $all_absent; }
                    else if($ex_index == 1) { $fa2 = $exam_total; $fa2_absent = $all_absent; }
                    else if($ex_index == 2) { /* SA1 - skip */ }
                    else if($ex_index == 3) { $fa3 = $exam_total; $fa3_absent = $all_absent; }
                    else if($ex_index == 4) { $fa4 = $exam_total; $fa4_absent = $all_absent; }
                    else if($ex_index == 5) { $sa2 = $exam_total; $sa2_absent = $all_absent; }
                }
                
                // Calculate AVG of all FAs = (FA1+FA2+FA3+FA4)/4
               // Calculate AVG of all FAs = (FA1+FA2+FA3+FA4)/4
// Always divide by 4, treat absent as 0
$fa1_mark = $fa1_absent ? 0 : $fa1;
$fa2_mark = $fa2_absent ? 0 : $fa2;
$fa3_mark = $fa3_absent ? 0 : $fa3;
$fa4_mark = $fa4_absent ? 0 : $fa4;

$total_fa_marks = $fa1_mark + $fa2_mark + $fa3_mark + $fa4_mark;
$avg_fa = $total_fa_marks / 4;  // ✅ ALWAYS DIVIDE BY 4
                
                // Check if SA2 is absent
                $sa2_display = $sa2_absent ? '<span style="color:red;">AB</span>' : round($sa2);
                
              // TOTAL = AVG of all FAs + SA2
$sa2_mark = $sa2_absent ? 0 : $sa2;

if($sa2_absent && $total_fa_marks == 0) {
    $total = "AB";
    $subject_failed = true;
} else {
    $total = round($avg_fa + $sa2_mark, 1);
    $subject_failed = false;
}
                // Calculate percentage for grade
                $percentage = 0;
                if($total !== "AB" && $total_max > 0) {
                    $percentage = ($total / $total_max) * 100;
                }
                
                // Check if failed based on minimum passing percentage
                if($total === "AB" || ($percentage > 0 && $percentage < $min_pass_percent)) {
                    $subject_failed = true;
                    $failCount++;
                }
                
                // Add to grand totals
                if($avg_fa > 0) $grand_avg_fa += $avg_fa;
                if(!$sa2_absent) $grand_sa2 += $sa2;
                if($total !== "AB") {
                    $grand_total += $total;
                    $grand_max_total += $total_max;
                }
        ?>
        <tr>
            <td style="padding:5px;"><?php echo $s['name']; ?></td>
            <td style="text-align:center;"><?php echo round($avg_fa, 1); ?></td>
            <td style="text-align:center;"><?php echo $sa2_display; ?></td>
            <td style="text-align:center; font-weight:bold;"><?php echo $total; ?></td>
            <td style="text-align:center;">
                <?php 
                if(!$subject_failed && $percentage > 0) {
                    $grade_found = false;
                    $grade_data_sorted = $grade_data_set;
                    usort($grade_data_sorted, function($a, $b) {
                        return $b['mark_from'] - $a['mark_from'];
                    });
                    
                    foreach ($grade_data_sorted as $gr) {
                        if($percentage >= $gr['mark_upto'] && $percentage <= $gr['mark_from']) {
                            echo $gr['name'];
                            $grade_found = true;
                            break;
                        }
                    }
                    if(!$grade_found) echo "-";
                } else {
                    echo "Fail";
                }
                ?>
            </td>
        </tr>
        <?php 
            }
        } 
        ?>
        
       
       <!-- GRAND TOTAL ROW -->
    <tr style="background-color:lightblue; font-weight:bold;">
    <td style="padding:5px;">GRAND TOTAL</th>
    
    <!-- AVG (All FAs) column - Show SUM of all subject FA averages -->
    <td style="text-align:center;">
        <?php echo round($grand_avg_fa, 1); ?>
    </td>
    
    <!-- SA2 column - Show SUM of all SA2 marks -->
    <td style="text-align:center;">
        <?php echo round($grand_sa2, 1); ?>
    </td>
    
    <!-- TOTAL column - Show SUM of all TOTAL marks / SUM of all MAX marks -->
    <td style="text-align:center;">
        <?php echo round($grand_total, 1) . '/' . round($grand_max_total); ?>
    </td>
    
    <!-- GRADE column -->
    <td style="text-align:center;">
        <?php 
        if($grand_max_total > 0 && $grand_total > 0) {
            $overall_percentage = ($grand_total / $grand_max_total) * 100;
            $overall_percentage = round($overall_percentage, 1);
            
            $grade_found = false;
            $grade_data_sorted = $grade_data_set;
            usort($grade_data_sorted, function($a, $b) {
                return $b['mark_from'] - $a['mark_from'];
            });
            
            foreach ($grade_data_sorted as $gr) {
                if($overall_percentage >= $gr['mark_upto'] && $overall_percentage <= $gr['mark_from']) {
                    echo $gr['name'];
                    $grade_found = true;
                    break;
                }
            }
            if(!$grade_found) echo "-";
        } else {
            echo "-";
        }
        ?>
    </td>
    </tr>
    </tbody>
</table>
<!-- //adding data 10-02 subject graph  -->
<?php
/* =====================================================
   SUBJECT PERFORMANCE GRAPH - CORRECTED (SAME AS TABLE)
   ===================================================== */

/* ---------- 1. COLLECT SUBJECT DATA ---------- */
$subjectNames = [];
$subjectPercentages = [];

foreach ($subjects as $subject) {
    if($subject['is_available'] != 1) {
        
        $subject_id   = $subject['id'];
        $subject_name = $subject['name'];
        
        $fa1 = 0; $fa2 = 0; $fa3 = 0; $fa4 = 0;
        $sa2 = 0;
        $fa1_absent = false; $fa2_absent = false; $fa3_absent = false; $fa4_absent = false;
        $sa2_absent = false;
        
        // Get max marks for calculations
        $fa1_max = 0; $fa2_max = 0; $fa3_max = 0; $fa4_max = 0;
        $sa2_max = 0;
        
        foreach ($exams as $ex_index => $ex) {
            // Get exam subject details
            $q_max = "SELECT * FROM exam_group_class_batch_exam_subjects 
                     WHERE exam_group_class_batch_exams_id = '".$ex["id"]."' 
                     AND subject_id = '".$subject_id."' LIMIT 1";
            $query_max = $this->db->query($q_max);
            $max_data = $query_max->row_array();
            
            // Get student exam result
            $x = "SELECT id FROM exam_group_class_batch_exam_students 
                 WHERE student_id = '".$student_value['id']."' 
                 AND exam_group_class_batch_exam_id = '".$ex['id']."'";
            $x_m = $this->db->query($x);
            $x_result = $x_m->row_array();
            $exam_student_id = isset($x_result['id']) ? $x_result['id'] : 0;
            
            if($exam_student_id) {
                $y = "SELECT * FROM exam_group_class_batch_exam_subjects 
                     WHERE subject_id = '".$subject_id."' 
                     AND exam_group_class_batch_exams_id = '".$ex['id']."'";
                $y_m = $this->db->query($y);
                $y_result = $y_m->row_array();
                $exam_subject_id = isset($y_result['id']) ? $y_result['id'] : 0;
                
                if($exam_subject_id) {
                    $q_ob = "SELECT * FROM exam_group_exam_results 
                            WHERE exam_group_class_batch_exam_student_id = '$exam_student_id' 
                            AND exam_group_class_batch_exam_subject_id = '$exam_subject_id'";
                    $ob = $this->db->query($q_ob);
                    $ob_mark = $ob->row_array();
                    
                    // Check if absent for all components
                    $all_absent = true;
                    if(floatval($max_data['max_marks']) > 0 && isset($ob_mark['get_marks_attendance']) && $ob_mark['get_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['practical_marks']) > 0 && isset($ob_mark['practical_marks_attendance']) && $ob_mark['practical_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['project_marks']) > 0 && isset($ob_mark['project_marks_attendance']) && $ob_mark['project_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['written_marks']) > 0 && isset($ob_mark['written_marks_attendance']) && $ob_mark['written_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    
                    // Calculate exam total
                    $exam_total = 0;
                    if(!$all_absent) {
                        if(floatval($max_data['max_marks']) > 0 && isset($ob_mark['get_marks_attendance']) && $ob_mark['get_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['get_marks']);
                        }
                        if(floatval($max_data['practical_marks']) > 0 && isset($ob_mark['practical_marks_attendance']) && $ob_mark['practical_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['practical_marks']);
                        }
                        if(floatval($max_data['project_marks']) > 0 && isset($ob_mark['project_marks_attendance']) && $ob_mark['project_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['project_marks']);
                        }
                        if(floatval($max_data['written_marks']) > 0 && isset($ob_mark['written_marks_attendance']) && $ob_mark['written_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['written_marks']);
                        }
                    }
                    
                    // Get max marks for this exam
                    $exam_max = floatval($max_data['max_marks']) + floatval($max_data['practical_marks']) + 
                               floatval($max_data['project_marks']) + floatval($max_data['written_marks']);
                    
                    // Store values
                    if($ex_index == 0) { $fa1 = $exam_total; $fa1_absent = $all_absent; $fa1_max = $exam_max; }
                    else if($ex_index == 1) { $fa2 = $exam_total; $fa2_absent = $all_absent; $fa2_max = $exam_max; }
                    else if($ex_index == 2) { /* SA1 - skip */ }
                    else if($ex_index == 3) { $fa3 = $exam_total; $fa3_absent = $all_absent; $fa3_max = $exam_max; }
                    else if($ex_index == 4) { $fa4 = $exam_total; $fa4_absent = $all_absent; $fa4_max = $exam_max; }
                    else if($ex_index == 5) { $sa2 = $exam_total; $sa2_absent = $all_absent; $sa2_max = $exam_max; }
                }
            }
        }
        
        // ========== CORRECTED CALCULATION (SAME AS TABLE) ==========
        // Calculate AVG of all FAs - ALWAYS divide by 4, treat absent as 0
        $fa1_mark = $fa1_absent ? 0 : $fa1;
        $fa2_mark = $fa2_absent ? 0 : $fa2;
        $fa3_mark = $fa3_absent ? 0 : $fa3;
        $fa4_mark = $fa4_absent ? 0 : $fa4;
        
        $total_fa_marks = $fa1_mark + $fa2_mark + $fa3_mark + $fa4_mark;
        $avg_fa = $total_fa_marks / 4;  // ALWAYS DIVIDE BY 4
        
        // SA2 mark (absent = 0)
        $sa2_mark = $sa2_absent ? 0 : $sa2;
        
        // TOTAL = AVG of all FAs + SA2
        $total_obtained = $avg_fa + $sa2_mark;
        
        // Calculate MAX AVG of all FAs (always divide by 4)
        $avg_fa_max = ($fa1_max + $fa2_max + $fa3_max + $fa4_max) / 4;
        
        // MAX TOTAL = AVG FA MAX + SA2 MAX
        $total_max = $avg_fa_max + $sa2_max;
        
        // Calculate percentage
        $percent = ($total_max > 0) ? round(($total_obtained / $total_max) * 100, 1) : 0;
        $percent = max(0, min(100, $percent));
        
        $subjectNames[] = htmlspecialchars($subject_name, ENT_QUOTES);
        $subjectPercentages[] = $percent;
    }
}

/* ---------- 2. RESPONSIVE UI CONTROL ---------- */
$count = count($subjectNames);

if ($count <= 5) {
    $barWidth = 0.6;  $fontSize = 10;  $rotate = 0;  $height = 260;
} elseif ($count <= 8) {
    $barWidth = 0.45; $fontSize = 9;  $rotate = 30; $height = 300;
} else {
    $barWidth = 0.35; $fontSize = 8;  $rotate = 45; $height = 340;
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
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        legend: { display: false },
        layout: {
            padding: { top: 30, bottom: 20 }
        },
        scales: {
            yAxes: [{
                ticks: {
                    min: 0,
                    max: 100,
                    stepSize: 10,
                    callback: function(v){ return v + "%"; },
                    fontSize: 11,
                    fontStyle: "bold"
                },
                scaleLabel: {
                    display: true,
                    labelString: "Percentage (%)",
                    fontStyle: "bold",
                    fontSize: 12
                }
            }],
            xAxes: [{
                gridLines: { display: false },
                ticks: {
                    fontSize: '.$fontSize.',
                    maxRotation: '.$rotate.',
                    minRotation: '.$rotate.',
                    fontStyle: "bold"
                }
            }]
        },
        plugins: {
            datalabels: {
                anchor: "end",
                align: "top",
                offset: 4,
                formatter: function(value, ctx) {
                    var gradeLabels = '.$grade_labels_json.';
                    var grade = gradeLabels[ctx.dataIndex];
                    return value + "%\\n" + grade;
                },
                color: "#2c3e50",
                font: {
                    size: '.($fontSize + 2).',
                    weight: "bold"
                },
                textAlign: "center"
            }
        }
    }
}';

$chart_url = "https://quickchart.io/chart?width=650&height=$height&plugins=datalabels&c=" . urlencode($chart_config);
?>

<?php if(isset($is_term_extra_enabled) && $is_term_extra_enabled == 1): ?>
<!-- ================= UI ================= -->
<div style="margin-top:2px; border:1px solid #eee; padding:12px; border-radius:8px; background:#fff;">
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
        <img src="<?php echo $chart_url; ?>" style="width:100%;max-width:700px;border-radius:6px;">
    </div>

    <!-- Grading Scale -->
    <div style="margin-top:18px; padding:8px 10px; border:1px solid #eee; border-radius:6px; background:#fafafa; font-size:10px; line-height:1.6; text-align:center;">
        <div style="font-weight:600;color:#2c3e50;margin-bottom:4px;">
            Grading scale for scholastic subjects
        </div>
        <?php foreach ($grades as $g): ?>
            <span style="display:inline-block; margin:2px 8px; color:<?php echo $grade_color_map[$g['name']] ?? '#333'; ?>; font-weight:600;">
                <?php echo $g['name']; ?> : <?php echo number_format($g['from'],2); ?> – <?php echo number_format($g['to'],2); ?>
            </span>
        <?php endforeach; ?>
    </div>

    <!-- Overall Performance -->
    <!-- <?php 
        $avg = round(array_sum($subjectPercentages) / max(1, count($subjectPercentages)), 1);
        // Get overall grade
        $overall_grade = '';
        foreach ($grades as $g) {
            if($avg >= $g['to'] && $avg <= $g['from']) {
                $overall_grade = $g['name'];
                break;
            }
        }
    ?>
    <div style="margin-top:10px; text-align:center;">
        <div style="font-size:11px;color:#666;">Overall Performance</div>
        <div style="display:flex; align-items:center; justify-content:center; gap:10px;">
            <div style="font-size:22px; font-weight:bold; color:#2c3e50;">
                <?php echo $avg; ?>%
            </div>
            <div style="background:<?php echo $grade_color_map[$overall_grade] ?? '#2c3e50'; ?>; color:#fff; padding:4px 12px; border-radius:6px; font-size:13px; font-weight:bold;">
                Grade: <?php echo $overall_grade; ?>
            </div>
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
        <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%" class="evaluation-table">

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
<?php if(isset($is_term_extra_enabled) && $is_term_extra_enabled == 1): ?>
<!-- ===== ATTENDANCE ANALYTICS UI ===== -->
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
<?php
// ============================================
// CALCULATE OVERALL PERCENTAGE FOR ANNUAL REPORT
// MATCHING MAIN TABLE LOGIC: AVG of all FAs + SA2
// ============================================

$grand_total = 0;
$grand_max_total = 0;
$subject_count = 0;
$failCount = 0;

foreach ($subjects as $s) {
    if($s['is_available'] != 1) {
        $subject_count++;
        
        $fa1 = 0; $fa2 = 0; $fa3 = 0; $fa4 = 0;
        $sa2 = 0;
        $fa1_absent = true; $fa2_absent = true; $fa3_absent = true; $fa4_absent = true;
        $sa2_absent = true;
        $fa1_max = 0; $fa2_max = 0; $fa3_max = 0; $fa4_max = 0;
        $sa2_max = 0;
        
        foreach ($exams as $ex_index => $ex) {
            $q_max = "SELECT * FROM exam_group_class_batch_exam_subjects 
                     WHERE exam_group_class_batch_exams_id = '".$ex["id"]."' 
                     AND subject_id = '".$s['id']."' LIMIT 1";
            $query_max = $this->db->query($q_max);
            $max_data = $query_max->row_array();
            
            if(!$max_data) continue;
            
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
                
                if($exam_subject_id) {
                    $q_ob = "SELECT * FROM exam_group_exam_results 
                            WHERE exam_group_class_batch_exam_student_id = '$exam_student_id' 
                            AND exam_group_class_batch_exam_subject_id = '$exam_subject_id'";
                    $ob = $this->db->query($q_ob);
                    $ob_mark = $ob->row_array();
                    
                    $all_absent = true;
                    if(floatval($max_data['max_marks']) > 0 && isset($ob_mark['get_marks_attendance']) && $ob_mark['get_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['practical_marks']) > 0 && isset($ob_mark['practical_marks_attendance']) && $ob_mark['practical_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['project_marks']) > 0 && isset($ob_mark['project_marks_attendance']) && $ob_mark['project_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    if(floatval($max_data['written_marks']) > 0 && isset($ob_mark['written_marks_attendance']) && $ob_mark['written_marks_attendance'] != "absent") {
                        $all_absent = false;
                    }
                    
                    $exam_total = 0;
                    if(!$all_absent) {
                        if(floatval($max_data['max_marks']) > 0 && isset($ob_mark['get_marks_attendance']) && $ob_mark['get_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['get_marks']);
                        }
                        if(floatval($max_data['practical_marks']) > 0 && isset($ob_mark['practical_marks_attendance']) && $ob_mark['practical_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['practical_marks']);
                        }
                        if(floatval($max_data['project_marks']) > 0 && isset($ob_mark['project_marks_attendance']) && $ob_mark['project_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['project_marks']);
                        }
                        if(floatval($max_data['written_marks']) > 0 && isset($ob_mark['written_marks_attendance']) && $ob_mark['written_marks_attendance'] != "absent") {
                            $exam_total += floatval($ob_mark['written_marks']);
                        }
                    }
                    
                    $exam_max = floatval($max_data['max_marks']) + floatval($max_data['practical_marks']) + 
                               floatval($max_data['project_marks']) + floatval($max_data['written_marks']);
                    
                    if($ex_index == 0) { $fa1 = $exam_total; $fa1_absent = $all_absent; $fa1_max = $exam_max; }
                    else if($ex_index == 1) { $fa2 = $exam_total; $fa2_absent = $all_absent; $fa2_max = $exam_max; }
                    else if($ex_index == 2) { /* SA1 - skip */ }
                    else if($ex_index == 3) { $fa3 = $exam_total; $fa3_absent = $all_absent; $fa3_max = $exam_max; }
                    else if($ex_index == 4) { $fa4 = $exam_total; $fa4_absent = $all_absent; $fa4_max = $exam_max; }
                    else if($ex_index == 5) { $sa2 = $exam_total; $sa2_absent = $all_absent; $sa2_max = $exam_max; }
                }
            }
        }
        
        // Calculate AVG of all FAs - ALWAYS divide by 4 (treat absent as 0)
        $fa1_mark = $fa1_absent ? 0 : $fa1;
        $fa2_mark = $fa2_absent ? 0 : $fa2;
        $fa3_mark = $fa3_absent ? 0 : $fa3;
        $fa4_mark = $fa4_absent ? 0 : $fa4;
        
        $total_fa_marks = $fa1_mark + $fa2_mark + $fa3_mark + $fa4_mark;
        $avg_fa = $total_fa_marks / 4;
        
        $sa2_mark = $sa2_absent ? 0 : $sa2;
        
        // Subject Total = AVG of all FAs + SA2
        $subject_total = $avg_fa + $sa2_mark;
        
        // Subject Max
        $avg_fa_max = ($fa1_max + $fa2_max + $fa3_max + $fa4_max) / 4;
        $subject_max = $avg_fa_max + $sa2_max;
        
        // Check if subject failed
        if($subject_max > 0 && $subject_total > 0) {
            $subject_percent = ($subject_total / $subject_max) * 100;
            if($subject_percent < 35) {
                $failCount++;
            }
        }
        
        $grand_total += $subject_total;
        $grand_max_total += $subject_max;
    }
}

$overall_percentage = ($grand_max_total > 0) ? ($grand_total / $grand_max_total) * 100 : 0;
$overall_percentage = round($overall_percentage, 2);
?>

<!-- Result and Percentage Section -->
<table width="100%" style="margin-top:0px;border-top:1px solid lightgrey;background-color:lightblue">
    <tr>
        <td colspan="3" style="font-weight: bold;font-size: 9pt;">
            <br>&nbsp;Class Teacher's Remarks:
            <?php
            $remark_found = false;
            $grade_data_sorted = $grade_data_set;
            usort($grade_data_sorted, function($a, $b) {
                return $b['mark_from'] - $a['mark_from'];
            });
            
            foreach ($grade_data_sorted as $gr) {
                $from = floatval($gr['mark_from']);
                $to   = floatval($gr['mark_upto']);
                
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
        <td style="padding-left:10px">
            <table width="100%">
                <tr>
                    <td style="font-weight:bold;font-size:9pt;">&nbsp;Result</td>
                    <td style="font-size:9pt;width:150px;">: 
                        <?php 
                        $min_pass = isset($min_pass_percent) ? $min_pass_percent : 35;
                        
                        if($failCount > 0) {
                            echo "<span style='color:red;font-weight:bold;'>Fail</span>";
                        } else {
                            if($overall_percentage >= 60) {
                                echo "<span style='color:green;font-weight:bold;'>First Division Pass</span>";
                            } elseif($overall_percentage >= 45) {
                                echo "<span style='color:green;font-weight:bold;'>Second Division Pass</span>";
                            } elseif($overall_percentage >= $min_pass) {
                                echo "<span style='color:green;font-weight:bold;'>Pass</span>";
                            } else {
                                echo "<span style='color:red;font-weight:bold;'>Fail</span>";
                            }
                        }
                        ?>
                    </th>
                </tr>
            </table>
        </th>

        <!-- Percentage -->
        <?php if ($template->is_percentage == '1') { ?>
        <td style="padding-left:10px">
            <table width="100%">
                <tr>
                    <td style="font-weight: bold;font-size: 9pt;">Percentage</th>
                    <td style="font-size: 9pt">: <?php echo number_format($overall_percentage, 2, '.', '') . "%"; ?></th>
                </tr>
            </table>
        </th>
        <?php } ?>

        <!-- Overall Grade -->
        <td style="padding-left:10px">
            <table width="100%">
                <tr>
                    <td style="font-weight:bold;font-size:9pt;width:110px;">Over All Grade</th>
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
                    </th>
                </tr>
            </table>
        </th>

        <!-- Result Date -->
        <td style="padding-left:10px">
            <table width="100%">
                <tr>
                    <td style="font-weight: bold;font-size: 9pt;width:90px">Result Date</th>
                    <td style="font-size: 9pt">: <?php echo date('d/m/Y'); ?></th>
                </tr>
            </table>
        </th>
    </tr>
</table>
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


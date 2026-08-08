<?php
$CI =& get_instance();
$CI->load->model('stuattendence_model');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Examwise Marksheet</title>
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
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Admission No.</td>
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
            <!-- added on 30/10/25 -->
              <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%" style="width:100%;">
     <thead>
   <tr style="background-color:lightblue">
            <th rowspan="2" <?php if($template->full_grade_marksheet == '1') { ?> style="width:41%" <?php } ?> <?php if($template->is_grade == 0) echo 'style="width:41%"'; ?> >
                <br>&nbsp;<br/>SUBJECT NAME<br>&nbsp;
            </th>
            <?php
                $g_total = 0;
                $max_total = 0;
                $v = 0; $v1 = 0; $v2 = 0; $v3 = 0;
                foreach ($exams as $e) {
                    foreach($subjects as $s){
                        $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE max_marks != '' AND exam_group_class_batch_exams_id = ". $e['id']." and subject_id = ".$s['id'];
                        $query_max_marks = $this->db->query($q_max_marks);
                        $max_marks = $query_max_marks->result_array();
                        foreach ($max_marks as $m_m_x) {
                            if($m_m_x['max_marks'] != '0.00') { $v = $m_m_x['max_marks']; }
                            if($m_m_x['practical_marks'] != '0.00') { $v1 = $m_m_x['practical_marks']; }
                            if($m_m_x['project_marks'] != '0.00') { $v2 = $m_m_x['project_marks']; }
                            if($m_m_x['written_marks'] != '0.00') { $v3 = $m_m_x['written_marks']; }
                        }
                    }
            ?>
                <th colspan="<?php 
                    // Calculate unique mark types across all subjects
                    $has_theory_col = false;
                    $has_practical_col = false;
                    $has_project_col = false;
                    $has_written_col = false;
                    
                    foreach($subjects as $s){
                        $q = "SELECT max_marks, practical_marks, project_marks, written_marks
                              FROM exam_group_class_batch_exam_subjects
                              WHERE exam_group_class_batch_exams_id = '{$e['id']}' and subject_id = '{$s['id']}'
                              AND max_marks != ''";
                        $row = $this->db->query($q)->row_array();
                        
                        if($row) {
                            if(floatval($row['max_marks'] ?? 0) > 0) $has_theory_col = true;
                            if(floatval($row['practical_marks'] ?? 0) > 0) $has_practical_col = true;
                            if(floatval($row['project_marks'] ?? 0) > 0) $has_project_col = true;
                            if(floatval($row['written_marks'] ?? 0) > 0) $has_written_col = true;
                        }
                    }
                    
                    $exam_columns = 0;
                    if($has_theory_col) $exam_columns++;
                    if($has_practical_col) $exam_columns++;
                    if($has_project_col) $exam_columns++;
                    if($has_written_col) $exam_columns++;
                    
                    echo $exam_columns;
                ?>" <?php if($template->is_grade == 0) echo 'style="width:12%"'; ?> >
                    <?php echo $e['exam'] ?> <br/><br/>
                </th>
            <?php } ?>
            
            <?php if($template->full_grade_marksheet == '0'){ ?>
                <th style="width: 11%" rowspan="2">TOTAL</th>
            <?php } ?>
            
            <?php if($template->is_grade == '1'){ ?>
                <th style="width: 9%" rowspan="2">GRADE</th>
            <?php } ?>
        </tr>
        
        <!-- DYNAMIC HEADINGS ROW -->
        <tr style="background-color:lightblue">
            <?php foreach ($exams as $e) { 
                $has_theory = false;
                $has_practical = false;
                $has_project = false;
                $has_written = false;
                
                // Check across all subjects to see if any have each mark type
                foreach($subjects as $s){
                    $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE max_marks != '' AND exam_group_class_batch_exams_id = ". $e['id']." and subject_id = ".$s['id'];
                    $query_max_marks = $this->db->query($q_max_marks);
                    $max_marks = $query_max_marks->result_array();
                    
                    foreach ($max_marks as $m_m_x) {
                        if($m_m_x['max_marks'] != '0.00' && $m_m_x['max_marks'] != null) $has_theory = true;
                        if($m_m_x['practical_marks'] != '0.00' && $m_m_x['practical_marks'] != null) $has_practical = true;
                        if($m_m_x['project_marks'] != '0.00' && $m_m_x['project_marks'] != null) $has_project = true;
                        if($m_m_x['written_marks'] != '0.00' && $m_m_x['written_marks'] != null) $has_written = true;
                    }
                }
            ?>
                <?php if($has_theory): ?>
                    <th style="text-align: center; border-right: 1px solid lightgrey;">
                        <?php echo !empty($examgroup['subject_heading_1']) ? $examgroup['subject_heading_1'] : 'TH.'; ?>
                    </th>
                <?php endif; ?>
                <?php if($has_practical): ?>
                    <th style="text-align: center; border-right: 1px solid lightgrey;">
                        <?php echo !empty($examgroup['subject_heading_2']) ? $examgroup['subject_heading_2'] : 'O.'; ?>
                    </th>
                <?php endif; ?>
                <?php if($has_project): ?>
                    <th style="text-align: center; border-right: 1px solid lightgrey;">
                        <?php echo !empty($examgroup['subject_heading_3']) ? $examgroup['subject_heading_3'] : 'PR.'; ?>
                    </th>
                <?php endif; ?>
                <?php if($has_written): ?>
                    <th style="text-align: center;">
                        <?php echo !empty($examgroup['subject_heading_4']) ? $examgroup['subject_heading_4'] : 'WR.'; ?>
                    </th>
                <?php endif; ?>
            <?php } ?>
        </tr>
        
        <?php if($template->full_grade_marksheet == '0'){ ?>
            <tr style="background-color: lightblue">
                <th style="padding-bottom: 7px; padding-top: 7px; text-align: center;">MARKS</th>
                <?php
                $mmmax_marks = 0;
                foreach ($exams as $e) {
                    // $f = 0; $f1 = 0; $f2 = 0; $f3 = 0;
                    // $max_subject_total = 0;
                    
                    // // Find the subject with highest total max marks
                    // foreach($subjects as $s){
                    //     $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE max_marks != '' AND exam_group_class_batch_exams_id = '".$e["id"]."' and subject_id = '".$s['id']."'";
                    //     $query_max_marks = $this->db->query($q_max_marks);
                    //     $max_marks_all = $query_max_marks->result_array();
                        
                    //     foreach ($max_marks_all as $m_m_x) {
                    //         $temp_theory = ($m_m_x['max_marks'] != '0.00' && $m_m_x['max_marks'] != null) ? floatval($m_m_x['max_marks']) : 0;
                    //         $temp_practical = ($m_m_x['practical_marks'] != '0.00' && $m_m_x['practical_marks'] != null) ? floatval($m_m_x['practical_marks']) : 0;
                    //         $temp_project = ($m_m_x['project_marks'] != '0.00' && $m_m_x['project_marks'] != null) ? floatval($m_m_x['project_marks']) : 0;
                    //         $temp_written = ($m_m_x['written_marks'] != '0.00' && $m_m_x['written_marks'] != null) ? floatval($m_m_x['written_marks']) : 0;
                            
                    //         $subject_total = $temp_theory + $temp_practical + $temp_project + $temp_written;
                            
                    //         // If this subject has higher total, use its marks
                    //         if($subject_total > $max_subject_total) {
                    //             $max_subject_total = $subject_total;
                    //             $f = $temp_theory;
                    //             $f1 = $temp_practical;
                    //             $f2 = $temp_project;
                    //             $f3 = $temp_written;
                    //         }
                    //     }
                    // }

                     $f = $f1 = $f2 = $f3 = 0;
$found_default = false;
$max_subject_total = 0;

foreach($subjects as $s){

    $q = "SELECT * FROM exam_group_class_batch_exam_subjects
          WHERE exam_group_class_batch_exams_id = '".$e["id"]."'
          AND subject_id = '".$s['id']."'
          LIMIT 1";

    $row = $this->db->query($q)->row_array();
    if(empty($row)) continue;

    $temp_theory    = floatval($row['max_marks']);
    $temp_practical = floatval($row['practical_marks']);
    $temp_project   = floatval($row['project_marks']);
    $temp_written   = floatval($row['written_marks']);

    $subject_total = $temp_theory + $temp_practical + $temp_project + $temp_written;

    // ✅ 1️⃣ CHECK CHECKBOX FIRST
    if($row['default_subject'] == 1){
        $f  = $temp_theory;
        $f1 = $temp_practical;
        $f2 = $temp_project;
        $f3 = $temp_written;
        $found_default = true;
        break; // checkbox wins → STOP
    }

    // ✅ 2️⃣ FALLBACK TO MAX MARKS
    if(!$found_default && $subject_total > $max_subject_total){
        $max_subject_total = $subject_total;
        $f  = $temp_theory;
        $f1 = $temp_practical;
        $f2 = $temp_project;
        $f3 = $temp_written;
    }
}
                    
                    $max_total = $max_total + $f + $f1 + $f2 + $f3;
                    
                    $has_theory = ($f > 0);
                    $has_practical = ($f1 > 0);
                    $has_project = ($f2 > 0);
                    $has_written = ($f3 > 0);
                ?>
                    <?php if($has_theory): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey;"><?php echo formatTwoDigits(floatval($f)); ?></td>
                    <?php endif; ?>
                    <?php if($has_practical): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey;"><?php echo ($f1 != 0) ? formatTwoDigits(floatval($f1)) : '-'; ?></td>
                    <?php endif; ?>
                    <?php if($has_project): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey;"><?php echo ($f2 != 0) ? formatTwoDigits(floatval($f2)) : '-'; ?></td>
                    <?php endif; ?>
                    <?php if($has_written): ?>
                        <td style="text-align:center;"><?php echo ($f3 != 0) ? formatTwoDigits(floatval($f3)) : '-'; ?></td>
                    <?php endif; ?>
                <?php } ?>
                <td style="text-align: center;"><?php echo $max_total; ?></td>
                
                <?php if($template->is_grade == '1'){ ?>
                    <td style="text-align: center;"><?php echo $max_grade; ?></td>
                <?php } ?>
            </tr>
        <?php } ?>

       <?php
        $g_total = $exmwise_max_marks_tott = 0;
        $mm = 0;
        $total_max_marks_all = 0;
        $failCount = 0;
        $is_fail = '';
        $final_result = '';
        foreach ($subjects as $s) {
            $sub_mm = 0;
            $subject_wise_total = 0;
            $subjectwise_max_marks_tot = 0;

           
        ?>
            <tr>
                <th style="padding-bottom: 7px; padding-top: 7px;"><?php echo $s['name'] ?> </th>
                <?php 
                $exam_attendance_status = '';
                foreach ($exams as $ex) { 
                    // Check which columns exist for this exam
                    $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE max_marks != '' AND exam_group_class_batch_exams_id = ". $ex['id']." AND exam_group_class_batch_exam_subjects.add_to_result = 1";
                    $query_max_marks = $this->db->query($q_max_marks);
                    $max_marks_check = $query_max_marks->result_array();
                    
                    $has_theory = false;
                    $has_practical = false;
                    $has_project = false;
                    $has_written = false;
                    
                    foreach ($max_marks_check as $m_m_x) {
                        if($m_m_x['max_marks'] != '0.00' && $m_m_x['max_marks'] != null) $has_theory = true;
                        if($m_m_x['practical_marks'] != '0.00' && $m_m_x['practical_marks'] != null) $has_practical = true;
                        if($m_m_x['project_marks'] != '0.00' && $m_m_x['project_marks'] != null) $has_project = true;
                        if($m_m_x['written_marks'] != '0.00' && $m_m_x['written_marks'] != null) $has_written = true;
                    }
                ?>
                    <?php if($has_theory): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey;" >
                            <?php
                            $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$ex['id']."' ";
                            $x_m = $this->db->query($x);
                            $x_m_result = $x_m->row_array();
                            $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                            $y = "SELECT * from exam_group_class_batch_exam_subjects WHERE max_marks != '' AND subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";
                            $y_m = $this->db->query($y);
                            $y_m_result = $y_m->row_array();
                            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                            // Calculate max marks for this subject
                            $subject_max_marks = floatval($y_m_result['max_marks']) + floatval($y_m_result['practical_marks']) + floatval($y_m_result['project_marks']) + floatval($y_m_result['written_marks']);
                            $subjectwise_max_marks_tot += $subject_max_marks;
                            $exmwise_max_marks_tott += $subject_max_marks;
                            $total_max_marks_all += $subject_max_marks;

                            $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                            $ob_marks = $this->db->query($q_ob_marks);
                            $ob_mark = $ob_marks->row_array();

                            $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE max_marks != '' AND exam_group_class_batch_exams_id = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
                            $query_max_marks = $this->db->query($q_max_marks);
                            $max_marks = $query_max_marks->row_array();
                            
                            $subject_max = floatval($max_marks['max_marks']) + floatval($max_marks['practical_marks']) + floatval($max_marks['project_marks']) + floatval($max_marks['written_marks']);
                            $mm += $subject_max;
                            $sub_mm += $subject_max;

                            if($ob_mark['attendence'] == "absent"){
                                echo "Absent";
                                $exam_attendance_status = "Absent";
                            } else { 
                                // CHECK FOR THEORY/GET_MARKS ABSENCE FIRST
                                if($ob_mark['get_marks_attendance'] == "absent"){
                                    echo "Ab";
                                    $is_fail = 'Fail';
                                } else {
                                    // Check if this subject has theory marks
                                    if($max_marks['max_marks'] == '0.00' || $max_marks['max_marks'] == null) {
                                        echo '-';
                                    } else {
                                        if($template->full_grade_marksheet == '1'){
                                            if(floatval($ob_mark['get_marks']) != 0){
                                                $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                                foreach ($grade_data_set as $gr) {
                                                    if($gr['mark_from'] <= $per_mark && $gr['mark_upto'] >= $per_mark){
                                                        echo $gr['name'];
                                                    }
                                                } 
                                            }
                                        } else {
                                            if(floatval($ob_mark['get_marks']) != 0 ){
                                                echo formatTwoDigits(floatval($ob_mark['get_marks']));
                                                $total_obtained_marks = floatval($ob_mark['get_marks']);
                                                $_total_exam_marks = floatval($max_marks['max_marks']);
                                                $percent = (int)get_percentage($_total_exam_marks,$total_obtained_marks);
                                                if($min_pass_percent > $percent){
                                                    $is_fail = 'Fail';
                                                }
                                            } else {
                                                echo '0';
                                            }
                                        }
                                    }
                                }
                            }
                            ?>
                        </td>
                    <?php endif; ?>
                    
                    <?php if($has_practical): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey;">
                            <?php
                            if($ob_mark['attendence'] != "absent"){
                                // CHECK FOR PRACTICAL ABSENCE FIRST
                                if($ob_mark['practical_marks_attendance'] == "absent"){
                                    echo "Ab";
                                    $is_fail = 'Fail';
                                } else {
                                    // Check if this subject has practical marks
                                    if($max_marks['practical_marks'] == '0.00' || $max_marks['practical_marks'] == null) {
                                        echo '-';
                                    } elseif(floatval($ob_mark['practical_marks']) != 0){
                                        if($template->full_grade_marksheet == '1'){
                                            $per_mark = $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                            foreach ($grade_data_set as $gr) {
                                                if($gr['mark_from'] <= $per_mark && $gr['mark_upto'] >= $per_mark){
                                                    echo $gr['name'];
                                                }
                                            } 
                                        } else {
                                            echo formatTwoDigits(floatval($ob_mark['practical_marks']));
                                        }
                                    } else {
                                        echo '0';
                                    }
                                }
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    <?php endif; ?>
                    
                    <?php if($has_project): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey;">
                            <?php
                            if($ob_mark['attendence'] != "absent"){
                                // CHECK FOR PROJECT ABSENCE FIRST
                                if($ob_mark['project_marks_attendance'] == "absent"){
                                    echo "Ab";
                                    $is_fail = 'Fail';
                                } else {
                                    // Check if this subject has project marks
                                    if($max_marks['project_marks'] == '0.00' || $max_marks['project_marks'] == null) {
                                        echo '-';
                                    } elseif(floatval($ob_mark['project_marks']) != 0){
                                        if($template->full_grade_marksheet == '1'){
                                            $per_mark = $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                            foreach ($grade_data_set as $gr) {
                                                if($gr['mark_from'] <= $per_mark && $gr['mark_upto'] >= $per_mark){
                                                    echo $gr['name'];
                                                }
                                            } 
                                        } else {
                                            echo formatTwoDigits(floatval($ob_mark['project_marks']));
                                        }
                                    } else {
                                        echo "0";
                                    }
                                }
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    <?php endif; ?>
                    
                    <?php if($has_written): ?>
                        <td style="text-align:center;">
                            <?php
                            if($ob_mark['attendence'] != "absent"){
                                // CHECK FOR WRITTEN ABSENCE FIRST
                                if($ob_mark['written_marks_attendance'] == "absent"){
                                    echo "Ab";
                                    $is_fail = 'Fail';
                                } else {
                                    // Check if this subject has written marks
                                    if($max_marks['written_marks'] == '0.00' || $max_marks['written_marks'] == null) {
                                        echo '-';
                                    } elseif(floatval($ob_mark['written_marks']) != 0){
                                        if($template->full_grade_marksheet == '1'){
                                            $per_mark = $ob_mark['written_marks'] * 100 / $max_marks['written_marks'];
                                            foreach ($grade_data_set as $gr) {
                                                if($gr['mark_from'] <= $per_mark && $gr['mark_upto'] >= $per_mark){
                                                    echo $gr['name'];
                                                }
                                            } 
                                        } else {
                                            echo formatTwoDigits(floatval($ob_mark['written_marks']));
                                        }
                                    } else {
                                        echo "0";
                                    }
                                }
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    <?php endif; ?>

                    <?php
                    // Only add to total if not absent AND if the subject has that mark type
                    if($ob_mark['get_marks_attendance'] != "absent" && $max_marks['max_marks'] != '0.00' && $max_marks['max_marks'] != null){
                        $subject_wise_total += floatval($ob_mark['get_marks']);
                    }
                    if($ob_mark['practical_marks_attendance'] != "absent" && $max_marks['practical_marks'] != '0.00' && $max_marks['practical_marks'] != null){
                        $subject_wise_total += floatval($ob_mark['practical_marks']);
                    }
                    if($ob_mark['project_marks_attendance'] != "absent" && $max_marks['project_marks'] != '0.00' && $max_marks['project_marks'] != null){
                        $subject_wise_total += floatval($ob_mark['project_marks']);
                    }
                    if($ob_mark['written_marks_attendance'] != "absent" && $max_marks['written_marks'] != '0.00' && $max_marks['written_marks'] != null){
                        $subject_wise_total += floatval($ob_mark['written_marks']);
                    }
                    ?>
                    
                <?php } ?>
                
                <?php if($template->full_grade_marksheet == '0'){ ?>
                    <td style="text-align:center;"> 
                        <?php 
                        if($subject_wise_total != 0){
                            echo $subject_wise_total;
                            $subwisepercent = (int)get_percentage($subjectwise_max_marks_tot,$subject_wise_total);
                        } else {
                            echo '0';
                        }
                        ?>
                    </td>
                <?php } ?>

                <?php if($template->is_grade == '1'){ ?>
                    <td style="text-align: center;">
                        <?php 
                        // Check if any component is absent
                        $has_absence = ($ob_mark['get_marks_attendance'] == "absent" || 
                                    $ob_mark['practical_marks_attendance'] == "absent" || 
                                    $ob_mark['project_marks_attendance'] == "absent" || 
                                    $ob_mark['written_marks_attendance'] == "absent");
                        
                        if($has_absence){
                            echo "Fail";
                            $final_result = 'Fail';
                            $failCount++; 
                        } elseif($exam_attendance_status != "Absent"){
                            if($min_pass_percent > $subwisepercent){
                                echo "Fail";
                                $final_result = 'Fail';
                                unset($is_fail);
                                $failCount++; 
                            } else {
                                $gr_match_value = ($subject_wise_total / $sub_mm) * 100;
                                foreach ($grade_data_set as $gr) {
                                    if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value ){
                                        echo $gr['name'];
                                    }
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
        <?php  } ?>
        
      <tr style="background-color: lightblue">
    <th>GRAND TOTAL</th>
    <?php 
    $max_mm_total = $maximum_exam_marks_total = 0;
    $max_gtot_total = 0;
    $g_total = 0; // Initialize g_total here
    
    foreach ($exams as $exa) {
        $sub_wise_total = 0;
        $sub_wise_prec_total = 0;
        $sub_wise_proj_total = 0;
        $sub_wise_written_total = 0;
        $t_l = 0; $t_l_practical = 0; $t_l_project = 0; $t_l_written = 0;
        
        
        $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE max_marks != '' AND exam_group_class_batch_exams_id = ". $exa['id']." AND exam_group_class_batch_exam_subjects.add_to_result = 1";
        $query_max_marks = $this->db->query($q_max_marks);
        $max_marks_check = $query_max_marks->result_array();
        
        $has_theory = false;
        $has_practical = false;
        $has_project = false;
        $has_written = false;
        
        foreach ($max_marks_check as $m_m_x) {
            if($m_m_x['max_marks'] != '0.00' && $m_m_x['max_marks'] != null) $has_theory = true;
            if($m_m_x['practical_marks'] != '0.00' && $m_m_x['practical_marks'] != null) $has_practical = true;
            if($m_m_x['project_marks'] != '0.00' && $m_m_x['project_marks'] != null) $has_project = true;
            if($m_m_x['written_marks'] != '0.00' && $m_m_x['written_marks'] != null) $has_written = true;
        }
        
        foreach ($subjects as $sub) {
            
                $q_max_marks = "SELECT * FROM exam_group_class_batch_exam_subjects WHERE max_marks != '' AND exam_group_class_batch_exams_id = '".$exa["id"]."'  Limit 1";
                $query_max_marks = $this->db->query($q_max_marks);
                $max_marks = $query_max_marks->row_array();

                $t_l += $max_marks['max_marks'];
                $t_l_practical += $max_marks['practical_marks'];
                $t_l_project += $max_marks['project_marks'];
                $t_l_written += $max_marks['written_marks'];

                $maximum_exam_marks_total = $maximum_exam_marks_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                
                $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id = '".$exa['id']."' ";
                $x_m = $this->db->query($x);
                $x_m_result = $x_m->row_array();
                $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                $y = "SELECT * from exam_group_class_batch_exam_subjects WHERE max_marks != '' AND subject_id = '".$sub['id']."' and exam_group_class_batch_exams_id = '".$exa['id']."'";
                $y_m = $this->db->query($y);
                $y_m_result = $y_m->row_array();
                $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                $max_gtot_total = $max_gtot_total + $y_m_result['max_marks'] + $y_m_result['theory_marks'] + $y_m_result['practical_marks'] + $y_m_result['written_marks'];

                $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                $ob_marks = $this->db->query($q_ob_marks);
                $ob_mark = $ob_marks->row_array();
                
                if($ob_mark['attendence'] == "absent"){
                    // Do nothing for absent students
                } else { 
                    // Accumulate marks into g_total
                    if($ob_mark['get_marks_attendance'] != "absent" && $max_marks['max_marks'] != '0.00' && $max_marks['max_marks'] != null){
                        $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'];
                        $g_total = $g_total + $ob_mark['get_marks']; // Add this line
                    }
                    if($ob_mark['practical_marks_attendance'] != "absent" && $max_marks['practical_marks'] != '0.00' && $max_marks['practical_marks'] != null){
                        $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];
                        $g_total = $g_total + $ob_mark['practical_marks']; // Add this line
                    }
                    if($ob_mark['project_marks_attendance'] != "absent" && $max_marks['project_marks'] != '0.00' && $max_marks['project_marks'] != null){
                        $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                        $g_total = $g_total + $ob_mark['project_marks']; // Add this line
                    }
                    if($ob_mark['written_marks_attendance'] != "absent" && $max_marks['written_marks'] != '0.00' && $max_marks['written_marks'] != null){
                        $sub_wise_written_total = $sub_wise_written_total + $ob_mark['written_marks'];
                        $g_total = $g_total + $ob_mark['written_marks']; // Add this line
                    }
                }
            
        }
    ?>
        <?php if($has_theory): ?>
            <td style="text-align: center; border-right: 1px solid lightgrey;">
                <label>
                    <?php 
                    if($max_marks['max_marks'] != '0.00' && $max_marks['max_marks'] != null){
                        if(floatval($sub_wise_total) != 0 ){
                            if($template->full_grade_marksheet == '1'){
                                $per_mark = $sub_wise_total * 100 / $t_l;
                                foreach ($grade_data_set as $gr) {
                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                        echo $gr['name'];
                                    }
                                } 
                            } else {
                                echo floatval($sub_wise_total);
                            }
                        } else {
                            echo "0";
                        }
                    }
                    ?> 
                </label>
            </td>
        <?php endif; ?>
        <?php if($has_practical): ?>
            <td style="text-align: center; border-right: 1px solid lightgrey;">
                <label>
                    <?php
                    if($max_marks['practical_marks'] != '0.00' && $max_marks['practical_marks'] != null){
                        if(floatval($sub_wise_prec_total) != 0){
                            if($template->full_grade_marksheet == '1'){
                                $per_mark = $sub_wise_total * 100 / $t_l_practical;
                                foreach ($grade_data_set as $gr) {
                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                        echo $gr['name'];
                                    }
                                } 
                            } else {
                                echo formatTwoDigits(floatval($sub_wise_prec_total));
                            }   
                        } else {
                            echo "0";
                        }
                    }
                    ?>
                </label>
            </td>
        <?php endif; ?>
        <?php if($has_project): ?>
            <td style="text-align: center; border-right: 1px solid lightgrey;">
                <label>
                    <?php 
                    if($max_marks['project_marks'] != '0.00' && $max_marks['project_marks'] != null){
                        if(floatval($sub_wise_proj_total) != 0){
                            if($template->full_grade_marksheet == '1'){
                                $per_mark = $sub_wise_total * 100 / $t_l_project;
                                foreach ($grade_data_set as $gr) {
                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                        echo $gr['name'];
                                    }
                                } 
                            } else {
                                echo formatTwoDigits(floatval($sub_wise_proj_total));
                            }
                        } else {
                            echo "0";
                        }
                    }
                    ?>
                </label>
            </td>
        <?php endif; ?>
        <?php if($has_written): ?>
            <td style="text-align: center;">
                <label>
                    <?php 
                    if($max_marks['written_marks'] != '0.00' && $max_marks['written_marks'] != null){
                        if(floatval($sub_wise_written_total) != 0){
                            if($template->full_grade_marksheet == '1'){
                                $per_mark = $sub_wise_total * 100 / $t_l_project;
                                foreach ($grade_data_set as $gr) {
                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                        echo $gr['name'];
                                    }
                                } 
                            } else {
                                echo formatTwoDigits(floatval($sub_wise_written_total));
                            }
                        } else {
                            echo "0";
                        }
                    }
                    ?>
                </label>
            </td>
        <?php endif; ?>
    <?php } ?>
    
    <?php if($template->full_grade_marksheet == '0'){ ?>
        <td style="text-align:center;">
            <?php 
            echo $g_total . '/' . $exmwise_max_marks_tott; 
            $overall_percentage = ($exmwise_max_marks_tott > 0) ? ($g_total / $exmwise_max_marks_tott) * 100 : 0;
            ?>
        </td>
        
        <?php if($template->is_grade == 1) { ?>
            <td style="text-align:center;">
                <?php 
                $kkk = $mm;
                foreach ($grade_data_set as $gr) {
                    if($gr['mark_from'] >= $overall_percentage && $gr['mark_upto'] <= $overall_percentage ){
                        echo $gr['name'];
                    }
                }  
                ?>
            </td>
        <?php } ?>
    <?php } else { ?>
        <?php if($template->is_grade == 1) { ?>
            <td style="text-align:center;">
                <?php 
                $kkk = $mm;
                $per_mark = ($kkk > 0) ? ($g_total / $kkk) * 100 : 0;
                foreach ($grade_data_set as $gr) {
                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                        echo $gr['name'];
                    }
                }  
                ?>
            </td>
        <?php } ?>
    <?php } ?>
    
</tr>



       
    </thead>
</table>
    <?php
    $ses_data = array('total_marks' => $kkk, 'got_marks' => $g_total);
    $ses_stud_id = array('student_id' => $student_value['id'], 'session_id' => $this->setting_model->getCurrentSession());
    $this->db->where($ses_stud_id);
    $ll = $this->db->update('student_session',$ses_data);
    ?>
<?php
                       foreach ($skill_subjects as  $s121) {
                    foreach ($exams as $e) {
                        $q = "SELECT max_marks, practical_marks, project_marks, written_marks
                              FROM exam_group_class_batch_exam_subjects
                              WHERE exam_group_class_batch_exams_id = '{$e['id']}' AND subject_id = '{$s121['id']}' 
                              AND max_marks != '' LIMIT 1";
                        $row = $this->db->query($q)->row_array();
                     
                        $assigned_max_marks = 0; // Always at least theory
                        if(floatval($row['max_marks'] ?? 0) > 0) $assigned_max_marks += $row['max_marks'];
                        if(floatval($row['practical_marks'] ?? 0) > 0) $assigned_max_marks += $row['practical_marks'];
                        if(floatval($row['project_marks'] ?? 0) > 0) $assigned_max_marks += $row['project_marks'];
                        if(floatval($row['written_marks'] ?? 0) > 0) $assigned_max_marks += $row['written_marks'];
                        $totalassigned_max_marks += $assigned_max_marks;
                    }
                }

?>
   <!-- end              -->
 <?php if(($template->show_evalution_with_mark == '1' || $template->show_evalution_with_grade == '1') && count($skill_subjects) > 0 && $totalassigned_max_marks > 0): ?>
    <?php
    /* ---------- PRE-CALCULATE which columns exist GLOBALLY and filter valid subjects ---------- */
    $global_has_th = false;
    $global_has_practical = false;
    $global_has_project = false;
    $global_has_written = false;
    
    // Track which subjects have at least one mark type defined
    $valid_subjects = [];
    
    foreach ($skill_subjects as $s) {
        $subject_has_marks = false;
        
        foreach ($exams as $e) {
            $q = "SELECT max_marks, practical_marks, project_marks, written_marks
                  FROM exam_group_class_batch_exam_subjects
                  WHERE exam_group_class_batch_exams_id = '{$e['id']}' AND subject_id = '{$s['id']}' 
                  AND max_marks != '' LIMIT 1";
            $row = $this->db->query($q)->row_array();
            
            $has_any = (floatval($row['max_marks'] ?? 0) > 0) ||
                       (floatval($row['practical_marks'] ?? 0) > 0) ||
                       (floatval($row['project_marks'] ?? 0) > 0) ||
                       (floatval($row['written_marks'] ?? 0) > 0);
            
            if($has_any) {
                $subject_has_marks = true;
                
                // Update global column flags
                if(floatval($row['max_marks'] ?? 0) > 0) $global_has_th = true;
                if(floatval($row['practical_marks'] ?? 0) > 0) $global_has_practical = true;
                if(floatval($row['project_marks'] ?? 0) > 0) $global_has_project = true;
                if(floatval($row['written_marks'] ?? 0) > 0) $global_has_written = true;
            }
        }
        
        // Only include subjects that have at least one mark type defined
        if($subject_has_marks) {
            $valid_subjects[] = $s;
        }
    }
    
    // Replace skill_subjects with valid_subjects for the rest of the code
    $skill_subjects = $valid_subjects;
    
    // Calculate columns per exam based on global availability
    $columns_per_exam = 0;
    if($global_has_th) $columns_per_exam++;
    if($global_has_practical) $columns_per_exam++;
    if($global_has_project) $columns_per_exam++;
    if($global_has_written) $columns_per_exam++;
    
    // Calculate total columns
    $total_columns = 1; // Subject name column
    $total_columns += count($exams) * $columns_per_exam; // All exam columns
    if($template->full_grade_marksheet == '0') $total_columns += 1; // TOTAL column
    if($template->is_grade == '1') $total_columns += 1; // GRADE column
    ?>
    
    <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%" style="width:100%;">
        <thead>
            <!-- EVALUATION SECTION -->
            <tr>
                <th colspan="<?php echo $total_columns; ?>" style="padding:10px 0;text-align:center;font-weight:bold;border:1px solid #fff">
                    EVALUATION
                </th>
            </tr>

            <!-- First Header Row - Exam Names -->
            <tr style="background-color:lightblue;">
                <th rowspan="2" style="width:41%;padding:5px;text-align:center;">SUBJECT NAME</th>
                
                <?php foreach ($exams as $e): ?>
                    <th colspan="<?php echo $columns_per_exam; ?>" style="text-align:center;padding:5px;">
                        <?php echo $e['exam']; ?>
                    </th>
                <?php endforeach; ?>

                <?php if($template->full_grade_marksheet == '0'): ?>
                    <th rowspan="2" style="text-align:center;padding:5px;">TOTAL</th>
                <?php endif; ?>
                <?php if($template->is_grade == '1'): ?>
                    <th rowspan="2" style="text-align:center;padding:5px;">GRADE</th>
                <?php endif; ?>
            </tr>

            <!-- Second Header Row - Column Types (TH, OR, PR, WR) -->
            <tr style="background-color:lightblue;">
                <?php foreach ($exams as $e): ?>
                    <!-- Theory Column -->
                    <?php if($global_has_th): ?>
                        <th style="text-align: center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php echo !empty($examgroup['subject_heading_1']) ? $examgroup['subject_heading_1'] : 'TH.'; ?>
                        </th>
                    <?php endif; ?>

                    <!-- Practical Column -->
                    <?php if($global_has_practical): ?>
                        <th style="text-align: center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php echo !empty($examgroup['subject_heading_2']) ? $examgroup['subject_heading_2'] : 'O.'; ?>
                        </th>
                    <?php endif; ?>
                    
                    <!-- Project Column -->
                    <?php if($global_has_project): ?>
                        <th style="text-align: center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php echo !empty($examgroup['subject_heading_3']) ? $examgroup['subject_heading_3'] : 'PR.'; ?>
                        </th>
                    <?php endif; ?>
                    
                    <!-- Written Column -->
                    <?php if($global_has_written): ?>
                        <th style="text-align: center; padding:2px;">
                            <?php echo !empty($examgroup['subject_heading_4']) ? $examgroup['subject_heading_4'] : 'WR.'; ?>
                        </th>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>

            <?php
            /* ---------- PRE-CALCULATE max marks for every skill-subject / exam ---------- */
            $skill_max = [];   // $skill_max[exam_id][subject_id] = [th,or,pr,wt]
            foreach ($exams as $e) {
                foreach ($skill_subjects as $s) {
                    $q = "SELECT max_marks, practical_marks, project_marks, written_marks
                        FROM exam_group_class_batch_exam_subjects
                        WHERE exam_group_class_batch_exams_id = '{$e['id']}'
                            AND subject_id = '{$s['id']}' LIMIT 1";
                    $row = $this->db->query($q)->row_array();
                    
                    $skill_max[$e['id']][$s['id']] = [
                        'th' => floatval($row['max_marks'] ?? 0),
                        'or' => floatval($row['practical_marks'] ?? 0),
                        'pr' => floatval($row['project_marks'] ?? 0),
                        'wt' => floatval($row['written_marks'] ?? 0)
                    ];
                }
            }
            $g_total_skill = 0;
            $max_total_skill = 0;
            ?>

            <!-- Subject Data Rows -->
            <?php foreach ($skill_subjects as $s):
                $sub_obtained = 0;
                $sub_maximum  = 0;
                $sub_absent   = false;
            ?>
            <tr>
                <th style="text-align:center;padding:5px;"><?php echo $s['name']; ?></th>
                
                <?php foreach ($exams as $ex):
                    $exam_id = $ex['id'];
                    $subj_id = $s['id'];

                    // ----- student-exam link -------------------------------------------------
                    $stu_q = "SELECT id FROM exam_group_class_batch_exam_students
                            WHERE student_id = '{$student_value['id']}'
                                AND exam_group_class_batch_exam_id = '$exam_id' LIMIT 1";
                    $stu_row = $this->db->query($stu_q)->row_array();
                    $exam_student_id = $stu_row['id'] ?? null;

                    // ----- subject-exam link -------------------------------------------------
                    $subj_q = "SELECT id FROM exam_group_class_batch_exam_subjects
                            WHERE exam_group_class_batch_exams_id = '$exam_id'
                                AND subject_id = '$subj_id' LIMIT 1";
                    $subj_row = $this->db->query($subj_q)->row_array();
                    $exam_subj_id = $subj_row['id'] ?? null;

                    // ----- result ------------------------------------------------------------
                    $res_q = "SELECT attendence,
                                    get_marks, get_marks_attendance,
                                    practical_marks, practical_marks_attendance,
                                    project_marks, project_marks_attendance,
                                    written_marks, written_marks_attendance
                            FROM exam_group_exam_results
                            WHERE exam_group_class_batch_exam_student_id = '$exam_student_id'
                                AND exam_group_class_batch_exam_subject_id = '$exam_subj_id' LIMIT 1";
                    $res = $this->db->query($res_q)->row_array();

                    $absent = ($res['attendence'] ?? '') == 'absent';
                    $ob_th = $absent ? null : ($res['get_marks_attendance'] == 'absent' ? null : floatval($res['get_marks'] ?? 0));
                    $ob_or = $absent ? null : ($res['practical_marks_attendance'] == 'absent' ? null : floatval($res['practical_marks'] ?? 0));
                    $ob_pr = $absent ? null : ($res['project_marks_attendance'] == 'absent' ? null : floatval($res['project_marks'] ?? 0));
                    $ob_wt = $absent ? null : ($res['written_marks_attendance'] == 'absent' ? null : floatval($res['written_marks'] ?? 0));

                    $max = $skill_max[$exam_id][$subj_id] ?? ['th'=>0,'or'=>0,'pr'=>0,'wt'=>0];

                    // Apply rule: Only count marks if max > 0
                    $th_ob = ($max['th'] > 0) ? ($ob_th ?? 0) : 0;
                    $or_ob = ($max['or'] > 0) ? ($ob_or ?? 0) : 0;
                    $pr_ob = ($max['pr'] > 0) ? ($ob_pr ?? 0) : 0;
                    $wt_ob = ($max['wt'] > 0) ? ($ob_wt ?? 0) : 0;

                    $obtained = $th_ob + $or_ob + $pr_ob + $wt_ob;
                    $maximum  = $max['th'] + $max['or'] + $max['pr'] + $max['wt'];

                    $sub_obtained += $obtained;
                    $sub_maximum  += $maximum;
                ?>
                    <!-- Theory Column -->
                    <?php if($global_has_th): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php 
                            if($max['th'] == 0) {
                                echo '-';
                            } elseif ($absent) {
                                echo 'Absent';
                            } else {
                                echo $ob_th !== null ? formatTwoDigits($ob_th) : 'Ab';
                            }
                            ?>
                        </td>
                    <?php endif; ?>

                    <!-- Practical Column -->
                    <?php if($global_has_practical): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php 
                            if($max['or'] == 0) {
                                echo '-';
                            } elseif ($absent) {
                                echo '-';
                            } else {
                                echo $ob_or !== null ? formatTwoDigits($ob_or) : 'Ab';
                            }
                            ?>
                        </td>
                    <?php endif; ?>
                    
                    <!-- Project Column -->
                    <?php if($global_has_project): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php 
                            if($max['pr'] == 0) {
                                echo '-';
                            } elseif ($absent) {
                                echo '-';
                            } else {
                                echo $ob_pr !== null ? formatTwoDigits($ob_pr) : 'Ab';
                            }
                            ?>
                        </td>
                    <?php endif; ?>
                    
                    <!-- Written Column -->
                    <?php if($global_has_written): ?>
                        <td style="text-align:center; padding:2px;">
                            <?php 
                            if($max['wt'] == 0) {
                                echo '-';
                            } elseif ($absent) {
                                echo '-';
                            } else {
                                echo $ob_wt !== null ? formatTwoDigits($ob_wt) : 'Ab';
                            }
                            ?>
                        </td>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if($template->full_grade_marksheet == '0'): ?>
                    <td style="text-align:center; border-left: 1px solid lightgrey;">
                        <?php echo $sub_obtained > 0 ? $sub_obtained : '-'; ?>
                    </td>
                <?php endif; ?>

                <?php if($template->is_grade == '1'):
                    if($sub_obtained > 0) {
                        $percent = $sub_maximum > 0 ? ($sub_obtained / $sub_maximum) * 100 : 0;
                        $grade   = $sub_absent ? 'Fail' : '-';
                        if (!$sub_absent) {
                            foreach ($grade_data_set as $gr) {
                                $from = floatval($gr['mark_from']);
                                $to   = floatval($gr['mark_upto']);
                                $lower = min($from, $to);
                                $upper = max($from, $to);
                                if ($percent >= $lower && $percent <= $upper) {
                                    $grade = $gr['name'];
                                    break;
                                }
                            }
                        }
                    } else {
                        $grade = '-';
                    }
                ?>
                    <td style="text-align:center; border-left: 1px solid lightgrey;"><?php echo $grade; ?></td>
                <?php endif; ?>
            </tr>
            <?php
                $g_total_skill   += $sub_obtained;
                $max_total_skill += $sub_maximum;
            endforeach; ?>

            <!-- Evaluation Grand Total Row -->
            <tr style="background-color:lightblue;">
                <th style="text-align:center;padding:5px;">GRAND TOTAL</th>
                
                <?php
                $grand_ob = array_fill_keys(array_column($exams, 'id'), ['th'=>0,'or'=>0,'pr'=>0,'wt'=>0]);
                $grand_max = array_fill_keys(array_column($exams, 'id'), ['th'=>0,'or'=>0,'pr'=>0,'wt'=>0]);

                foreach ($exams as $ex) {
                    foreach ($skill_subjects as $s) {
                        $exam_id = $ex['id'];
                        $subj_id = $s['id'];

                        $stu_q = "SELECT id FROM exam_group_class_batch_exam_students
                                WHERE student_id = '{$student_value['id']}'
                                    AND exam_group_class_batch_exam_id = '$exam_id' LIMIT 1";
                        $stu_row = $this->db->query($stu_q)->row_array();
                        $exam_student_id = $stu_row['id'] ?? null;

                        $subj_q = "SELECT id FROM exam_group_class_batch_exam_subjects
                                WHERE exam_group_class_batch_exams_id = '$exam_id'
                                    AND subject_id = '$subj_id' LIMIT 1";
                        $subj_row = $this->db->query($subj_q)->row_array();
                        $exam_subj_id = $subj_row['id'] ?? null;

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
                            if ($res['get_marks_attendance'] != 'absent') $grand_ob[$exam_id]['th'] += floatval($res['get_marks'] ?? 0);
                            if ($res['practical_marks_attendance'] != 'absent') $grand_ob[$exam_id]['or'] += floatval($res['practical_marks'] ?? 0);
                            if ($res['project_marks_attendance'] != 'absent') $grand_ob[$exam_id]['pr'] += floatval($res['project_marks'] ?? 0);
                            if ($res['written_marks_attendance'] != 'absent') $grand_ob[$exam_id]['wt'] += floatval($res['written_marks'] ?? 0);
                        }

                        $max = $skill_max[$exam_id][$subj_id] ?? ['th'=>0,'or'=>0,'pr'=>0,'wt'=>0];
                        $grand_max[$exam_id]['th'] += $max['th'];
                        $grand_max[$exam_id]['or'] += $max['or'];
                        $grand_max[$exam_id]['pr'] += $max['pr'];
                        $grand_max[$exam_id]['wt'] += $max['wt'];
                    }
                }
                
                foreach ($exams as $ex):
                    $ob = $grand_ob[$ex['id']];
                    $mx = $grand_max[$ex['id']];
                ?>
                    <!-- Theory Column -->
                    <?php if($global_has_th): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php echo $mx['th'] > 0 ? formatTwoDigits($ob['th']) : '-'; ?>
                        </td>
                    <?php endif; ?>
                    
                    <!-- Practical Column -->
                    <?php if($global_has_practical): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php echo $mx['or'] > 0 ? formatTwoDigits($ob['or']) : '-'; ?>
                        </td>
                    <?php endif; ?>
                    
                    <!-- Project Column -->
                    <?php if($global_has_project): ?>
                        <td style="text-align:center; border-right: 1px solid lightgrey; padding:2px;">
                            <?php echo $mx['pr'] > 0 ? formatTwoDigits($ob['pr']) : '-'; ?>
                        </td>
                    <?php endif; ?>
                    
                    <!-- Written Column -->
                    <?php if($global_has_written): ?>
                        <td style="text-align:center; padding:2px;">
                            <?php echo $mx['wt'] > 0 ? formatTwoDigits($ob['wt']) : '-'; ?>
                        </td>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if($template->full_grade_marksheet == '0'): ?>
                    <td style="text-align:center; border-left: 1px solid lightgrey;">
                        <?php echo $max_total_skill > 0 ? ($g_total_skill . '/' . $max_total_skill) : '-'; ?>
                    </td>
                <?php endif; ?>

                <?php if($template->is_grade == '1'):
                    if($max_total_skill > 0) {
                        $overall_pct = ($g_total_skill / $max_total_skill) * 100;
                        $overall_grade = '-';
                        foreach ($grade_data_set as $gr) {
                            $from = floatval($gr['mark_from']);
                            $to   = floatval($gr['mark_upto']);
                            $lower = min($from, $to);
                            $upper = max($from, $to);
                            if ($overall_pct >= $lower && $overall_pct <= $upper) {
                                $overall_grade = $gr['name'];
                                break;
                            }
                        }
                ?>
                    <td style="text-align:center; border-left: 1px solid lightgrey;">
                        <?php echo $overall_grade; ?>
                    </td>
                <?php } endif; ?>
            </tr>
        </thead>
    </table>
<?php endif; ?>

                <!-- monthwise attendance -->
                
                <!-- <?php 

                if($template->is_monthwise_attendance == 1){

                $student_id = $student_value['id'];

                $student_sess_sql = "SELECT * FROM student_session 
                                    WHERE student_id = '$student_id' 
                                    AND session_id = '$session_id' ";

                $stud_sess = $this->db->query($student_sess_sql);
                $studsession = $stud_sess->row_array();

                //echo "<pre>";print_r($studsession);exit;
                //echo "<pre>";print_r($examgroup);exit;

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
                        
                        <tr style="background-color:lightblue;">
                            <td align="center" colspan="<?php echo $colspans + 1; ?>">Month Wise Attendance</td>
                        </tr>
                        
                        <tr style="background-color:lightblue;">
                            <?php //echo "<pre>";print_r($month_fields);exit; ?>
                            <?php foreach ($month_fields as $field => $month): ?>
                                <?php if (!empty($studsession[$field]) && $studsession[$field] != 0): ?>
                                    <td align="center"><?php echo $month; ?></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <td align="center">Total</td>

                        </tr>

                        <tr>
                            
                            <?php $total_days = $totalworkingdays = 0; foreach ($month_fields as $field => $month): ?>
                                <?php if (!empty($studsession[$field]) && $studsession[$field] != 0): ?>
                                    <td align="center">
                                        <?php 
                                        
                                        $total_days += $studsession[$field];
                                        $totalworkingdays += $workingdays[$field];
                                        echo $studsession[$field] .'/'. $workingdays[$field]; 
                                        
                                        ?>
                                    </td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <td align="center">
                                <?php echo $total_days . '/' . $totalworkingdays ?>
                            </td>

                        </tr>

                </table>
                
                <?php endif; ?>

                <?php } ?> -->
                

                <!-- //ADDING DATA FOR PRINTMARKSHEET SHOWS WHICH MONTH HAS VALUES UP CODE IS ORIGINAL 1582-1688 22:09(DATE) -->



<!-- <?php
if ($template->is_monthwise_attendance == 1) {

    $student_id = $student_value['id'];
    $session_id = $this->setting_model->getCurrentSession();
    $year = date('Y');

    // Month labels
    $month_labels = [
        '1'  => 'January',
        '2'  => 'February',
        '3'  => 'March',
        '4'  => 'April',
        '5'  => 'May',
        '6'  => 'June',
        '7'  => 'July',
        '8'  => 'August',
        '9'  => 'September',
        '10' => 'October',
        '11' => 'November',
        '12' => 'December',
    ];

    // Working days from examgroup
    $workingdays = [
        '1'  => $examgroup['description'],
        '2'  => $examgroup['february_working_days'],
        '3'  => $examgroup['march_working_days'],
        '4'  => $examgroup['april_working_days'],
        '5'  => $examgroup['may_working_days'],
        '6'  => $examgroup['june_working_days'],
        '7'  => $examgroup['july_working_days'],
        '8'  => $examgroup['august_working_days'],
        '9'  => $examgroup['september_working_days'],
        '10' => $examgroup['october_working_days'],
        '11' => $examgroup['november_working_days'],
        '12' => $examgroup['december_working_days'],
    ];

    // Prepare month data
    $month_data = [];
    foreach ($workingdays as $month_no => $total_working) {
        // Count present days
        $present = $this->stuattendence_model->count_attendance_obj($month_no, $year, $student_id, 1);

        // Only include months if working days > 0 OR student has present > 0
        if ($total_working > 0 || $present > 0) {
            $month_data[$month_no] = [
                'label'   => $month_labels[$month_no],
                'present' => $present,
                'working' => $total_working
            ];
        }
    }

    if (!empty($month_data)):
        $total_present = $total_working = 0;
        ?>
        <table style="font-size:9pt; margin-top:5px;" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
            <tr style="background-color:lightblue;">
                <td align="center" colspan="<?php echo count($month_data) + 1; ?>">Month Wise Attendance</td>
            </tr>

            <tr style="background-color:lightblue;">
                <?php foreach ($month_data as $month): ?>
                    <td align="center"><?php echo $month['label']; ?></td>
                <?php endforeach; ?>
                <td align="center">Total</td>
            </tr>

            <tr>
                <?php foreach ($month_data as $month):
                    $total_present += $month['present'];
                    $total_working += $month['working'];
                    ?>
                    <td align="center"><?php echo $month['present'] . '/' . $month['working']; ?></td>
                <?php endforeach; ?>
                <td align="center"><?php echo $total_present . '/' . $total_working; ?></td>
            </tr>
        </table>
    <?php endif;
}
?> -->
<!-- //adding data on 09-10 TOTAL UP CODE IS ORIGINAL SECOND CODE IS MODIFYED CODE -->
<?php


//     $student_id = $student_value['id']; // Student in the loop
//     $session_id = $this->setting_model->getCurrentSession(); // Current session

//     // Fetch saved student session
//     $student_sess = $this->db->get_where('student_session', [
//         'student_id' => $student_id,
//         'session_id' => $session_id
//     ])->row_array();

//     // Month columns
//  $months = [
//     '6'  => 'june_days',
//     '7'  => 'july_days',
//     '8'  => 'august_days',
//     '9'  => 'september_days',
//     '10' => 'october_days',
//     '11' => 'november_days',
//     '12' => 'december_days',
//     '1'  => 'january_days',
//     '2'  => 'february_days',
//     '3'  => 'march_days',
//     '4'  => 'april_days',
//     '5'  => 'may_days',
// ];


//     // Working days from examgroup
// $working_days = [
//     '6'  => $examgroup['june_working_days'],
//     '7'  => $examgroup['july_working_days'],
//     '8'  => $examgroup['august_working_days'],
//     '9'  => $examgroup['september_working_days'],
//     '10' => $examgroup['october_working_days'],
//     '11' => $examgroup['november_working_days'],
//     '12' => $examgroup['december_working_days'],
//     '1'  => $examgroup['description'], // January working days stored here
//     '2'  => $examgroup['february_working_days'],
//     '3'  => $examgroup['march_working_days'],
//     '4'  => $examgroup['april_working_days'],
//     '5'  => $examgroup['may_working_days'],
// ];

//     // Prepare month data
//     $month_data = [];
//     $total_present = $total_working = 0;
//     foreach ($months as $month_no => $col_name) {
//         $present = isset($student_sess[$col_name]) ? $student_sess[$col_name] : 0;
//         $working = isset($working_days[$month_no]) ? $working_days[$month_no] : 0;

//         // Include month if working days > 0 OR present days > 0
//         if ($working > 0 || $present > 0) {
//             $month_data[$month_no] = [
//                 'label'   => date('F', mktime(0,0,0,$month_no,1)),
//                 'present' => $present,
//                 'working' => $working
//             ];
//             $total_present += $present;
//             $total_working += $working;
//         }
//     }
// if ($template->is_monthwise_attendance == 1) {
//     if (!empty($month_data)):
        ?>
        <!-- <table border="1" width="100%" style="font-size:9pt; margin-top:5px;" cellspacing="0" cellpadding="3">
            <tr style="background-color:lightblue;">
                <td align="center" colspan="<?php echo count($month_data) + 1; ?>">Month Wise Attendance</td>
            </tr>
            <tr style="background-color:lightblue;">
                <?php foreach ($month_data as $month): ?>
                    <td align="center"><?php echo $month['label']; ?></td>
                <?php endforeach; ?>
                <td align="center">Total</td>
            </tr>
            <tr>
                <?php foreach ($month_data as $month): ?>
                    <td align="center"><?php echo $month['present'] . '/' . $month['working']; ?></td>
                <?php endforeach; ?>
                <td align="center"><?php echo $total_present . '/' . $total_working; ?></td>
            </tr>
        </table> -->
    <?php
//     endif;
// }
?>
<!-- //END -->
<!-- //END -->
                
<!-- //added on 18/02/26 -->

<!-- update in examwise report also  -->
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

    // ✅ Working days ONLY from examgroup
    $working = isset($working_days[$month_no]) ? (int)$working_days[$month_no] : 0;

    // ✅ If working days not entered → skip month completely
    if ($working <= 0) {
        continue;
    }

    // 🎯 Academic Year Logic
    if ($month_no >= 6 && $month_no <= 12) {
        $year = $current_year - 1;
    } else {
        $year = $current_year;
    }

    /* ==========================================
       MANUAL ATTENDANCE
    ========================================== */
    if ($template->show_attendance_type == 0) {

        $present = isset($student_sess[$col_name]) ? (int)$student_sess[$col_name] : 0;
    }

    /* ==========================================
       AUTO ATTENDANCE
    ========================================== */
    else if ($template->show_attendance_type == 1 && $student_session_id > 0) {

        $present = $CI->stuattendence_model->count_attendance_obj(
            $month_no,
            $year,
            $student_session_id,
            1 // Present
        );
    }

    /* ==========================================
       STORE MONTH DATA
    ========================================== */
    $month_data[$month_no] = [
        'label'   => date('F', mktime(0,0,0,$month_no,1)),
        'present' => $present,
        'working' => $working
    ];

    $total_present += $present;
    $total_working += $working;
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
<!-- end -->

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
                       <!-- <td style="font-size: 9pt;">
                            <br>&nbsp;<strong>&nbsp;&nbsp;Attendance &nbsp;&nbsp;&nbsp;&nbsp;:</strong>  
                            
                            <?php

                                //echo "<pre>";print_r($working_days);
                                //echo "<pre>";print_r($working_days);
                                
                                $totworking_days = $working_days['description'] + $working_days['february_working_days'] + $working_days['march_working_days'] + $working_days['april_working_days'] + $working_days['may_working_days'] + $working_days['june_working_days'] + $working_days['july_working_days'] + $working_days['august_working_days'] + $working_days['september_working_days'] + $working_days['october_working_days'] + $working_days['november_working_days'] + $working_days['december_working_days'];

                                $totpresent_days = $ss_id['present_days'] + $ss_id['january_days'] + $ss_id['february_days'] + $ss_id['march_days'] + $ss_id['april_days'] + $ss_id['may_days'] + $ss_id['june_days'] + $ss_id['july_days'] + $ss_id['august_days'] + $ss_id['september_days'] + $ss_id['october_days'] + $ss_id['november_days'] + $ss_id['december_days'];

                                echo  $totpresent_days .'/'. $totworking_days;
                            
                            ?>

                        </td> -->
                        
                        <!-- //adding data for attendence 09-10 -->
                        <td style="font-size: 9pt;">
    <br>&nbsp;<strong>&nbsp;&nbsp;Attendance &nbsp;&nbsp;&nbsp;&nbsp;:</strong>
    <?php
        // ✅ Use same totals as month-wise section
        echo $total_present . '/' . $total_working;
    ?>
</td>
<!-- //end -->
                        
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

                                            if($min_pass_percent > $overall_percentage){
                                                //$is_fail != ''
                                                echo "Fail";
                                                
                                            }else{

                                                if($failCount != 0){

                                                    echo "Fail";
                                                
                                                }else{

                                                    //echo $g_total . '/' . $maximum_exam_marks_total;

                                                    $per = $g_total / $maximum_exam_marks_total * 100;
                                                    //HELLO

                                                    //$overall_per = $g_total * 100 . '/' . $maximum_exam_marks_total;
                                                    $k = $mm;
                                                    
                                                    //$per = $perr;
                                                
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

                                <!-- <td  >
                                   <?php
                            if($template->is_percentage == '1'){
                                ?>
                       
                           <table>
                              <tr >
                                   <td style="font-weight: bold;font-size: 9pt;">Percentage</td>
                                   <td style="font-size: 9pt">:  
                                    <?php echo number_format($per, 2, '.', '')."%"; ?>
                                    </td>
                               </tr>
                              
                              
                           </table>
                             <?php
                            } 
                        ?>
                        </td> -->
                        <!-- //adding data for percenatge old code is up new code 19-09 -->
                         <td  > 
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
                        </td>
                        <!-- //end -->
                              
                         

                         <td style="padding-left:10px" >
                           <table>
                             
                               <tr >
                                   <td style="font-weight:bold;font-size:9pt;width:110px;">Over All Grade</td>
                                   <td style="font-size:9pt">:   <?php

                                            foreach ($grade_data_set as  $gr) {

                                                 if($gr['mark_from'] >= $overall_percentage && $gr['mark_upto'] <= $overall_percentage ){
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
                <table width="100%" style="margin-top:0px;border:1px solid black ; background-color: lightblue" >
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
                 <table width="100%" style="margin-top:25px; margin-bottom: 25px; border-collapse: collapse;">
                    <tr>
                        <td style="font-weight: bold; font-size: 9pt; text-align: left; vertical-align: bottom;">
                            <?php if($template->left_sign != "") { ?>
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->left_sign); ?>" width="80" height="50">
                            <?php } ?>
                            <div style="text-align: center; margin-top: 50px;">
                                <span style="display: block;">Class Teacher Signature</span>
                            </div>
                        </td>
                        
                        <td style="font-weight: bold; font-size: 9pt; text-align: center; vertical-align: bottom;">
                            <?php if($template->middle_sign != "") { ?>
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>" width="80" height="50">
                            <?php } ?>
                            <div style="text-align: center; margin-top: 50px;">
                                <span style="display: block;">Parent Signature</span>
                            </div>
                        </td>
                        
                        <td style="font-weight: bold; font-size: 9pt; text-align: right; vertical-align: bottom;">
                            <?php if($template->right_sign != "") { ?>
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>" width="80" height="50">
                            <?php } ?>
                            <div style="text-align: center; margin-top: 50px;">
                                <span style="display: block;">Principal Signature</span>
                            </div>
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
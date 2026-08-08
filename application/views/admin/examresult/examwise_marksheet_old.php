<style type="text/css">
    @media print { .pagebreak { page-break-before: always; } }
</style>

<?php 

function get_percentage($total_Marks,$obtained_Marks){


    $totalMarks = $total_Marks;
    $obtainedMarks = $obtained_Marks;

    $percentage = ($obtainedMarks / $totalMarks) * 100;

    return number_format($percentage, 2);
}

?>

<?php if (empty($students)) { ?>
    
    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div> 

<?php } else {

    foreach ($students as $key => $student_value) { ?>

        <style type="text/css">
            
            @page{padding: 0; margin:20px 20px 20px 20px; background-color:#FFF5EE }
            @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width:100%; margin:0 auto;border:1px solid #011d66;">
            
            <table width="100%" style="height:40%; padding-top:10px;">
                
                <tr>
                    <br>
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
                             <?php //exit(); ?>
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
                            <?php  if ($template->right_logo) {  ?>
                                                
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"  style="height:90px;width:90px;border:0px solid grey">
                            <?php }  ?>
                           
                        </td>
                </tr>

            </table>
            <table width="100%"  width="100%" cellspacing="1" cellpadding="1" border="0" >
                <tr style="margin-top:0px">
                    <td style="text-align: center;background-color: #001c66; padding-top: 2px; padding-bottom: 2px;">
                        <h3 style="color:#fff;text-align: center;" >
                                            
                            <?php if($template->exam_session == "1"){ ?>
                                
                                <?php echo $template->exam_name ?>

                            <?php } ?>
                        </h3>
                                       
                    </td>
                </tr>
            </table>
            
            <table width="100%" style="margin-top:8px;border-top:0px solid lightgrey ;" >
                <tr >
                    <td style="padding-left:20px">
                        <table>
                            
                            <?php if($template->is_admission_no == '1'){  ?>
                                
                                <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">SR No.</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['admission_no']; ?></td>
                                </tr>
                            
                            <?php  } ?>
                            
                            <?php if($template->is_name == '1'){ ?>
                                
                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>
                                    <td style="font-size: 9pt">: <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?></td>
                                </tr>
                                
                            <?php } ?>
                            
                            <?php if($template->is_father_name == '1'){ ?>
                                
                                <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Father's Name</td>
                                   <td style="font-size: 9pt">:  <?php echo $student_value['father_name']; ?></td>
                                </tr>
                            
                            <?php } ?>
                            
                            <?php if($template->is_mother_name == '1'){ ?>
                                
                                <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Mother's Name</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['mother_name']; ?></td>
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
                            
                            <?php } ?>
                            
                            <?php if($template->is_roll_no == '1'){ ?>
                                
                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Roll No.</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['roll_no']; ?></td>
                                </tr>
                            
                            <?php }  ?>
                            
                            <?php if($template->is_class == '1'){  ?>
                               
                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Class</td>
                                   <td style="font-size: 9pt">: <?php  echo $g_data_set['name'] ?> </td>
                                </tr>
                            
                            <?php } ?>
                            
                            <tr>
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
                
            <table style="font-size:9pt" border="1" bordercolor="lightgrey"  cellspacing="0" width="100%"  style="width:100%;">
                    
                <thead>
                    
                    <tr style="background-color:pink">
                            
                        <th rowspan="2" <?php if($template->full_grade_marksheet == '1') { ?>  style="width:41%" <?php } ?> <?php if($template->is_grade == 0) echo 'style="width:41%"'; ?>  ><br>&nbsp;<br/>SUBJECT NAME<br>&nbsp;</th>
                            <?php
                            $g_total = 0; $max_total = 0;

                            foreach ($exams as  $e) {
                                   
                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` 
                                        WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  ";
            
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
                                }

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                                $query_max_marks= $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                            ?>
                                   
                            <th colspan="3" <?php if($template->is_grade == 0) echo 'style="width:12%"'; ?>  ><?php echo $e['exam'] ?></th>
                                
                        <?php } ?>
                            
                        <?php if($template->full_grade_marksheet == '0'){ ?>
                                
                            <th style="width: 11%" rowspan="2">TOTAL</th>
                            
                        <?php } ?>
                          
                        <?php if($template->is_grade == '1'){ ?>
                                
                            <th style="width: 9%" rowspan="2">GRADE</th>

                        <?php } ?>
                          
                    </tr>

                    <tr style="background-color:pink">
                           
                        <?php foreach ($exams as  $e) {
                                   
                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` 
                                        WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  ";
            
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
                                }

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                                $query_max_marks= $this->db->query($q_max_marks);

                                $max_marks =  $query_max_marks->row_array();

                                //echo "<pre>";print_r($max_marks);exit();

                            ?>
                            
                            <th>TH.</th>
                            <th>PR.</th>
                            <th>TOTAL</th>

                            <?php } ?>
                        
                    </tr>
                    
                    <!-- marks -->

                    <?php if($template->full_grade_marksheet == '0'){ ?>
                    
                    <tr style="background-color: pink" >
                            
                        <th  style="padding-bottom: 7px; padding-top: 7px; text-align: center;">MARKS</th>
                        
                        <?php  }

                        foreach ($exams as  $e) {
                                
                            $f = 0; $f1 = 0; $f2 = 0;

                            foreach ($subjects as $s_for_total) {

                                $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' and subject_id =  ".$s_for_total['id'];
                    
                                $query_max_marks= $this->db->query($q_max_marks);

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

                                    if($m_m_x['theory_marks'] != '0.00'){

                                        $f3 = $m_m_x['theory_marks'];
                                    }
                                }
                            }
                                                

                            $max_total = $max_total + $f + $f1 + $f2;

                            //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                
                            $query_max_marks= $this->db->query($q_max_marks);

                            $max_marks =  $query_max_marks->row_array();
                                
                            if($template->full_grade_marksheet == '0'){  ?>
                                    
                            <td style="text-align: center;">

                                <lable style="text-align: left;" ><?php echo floatval($f); ?></lable>
                                <lable style="text-align: left;" >
                                                            
                                    <?php //if(floatval($f1) != 0 ){ echo floatval($f1); } ?>

                                </lable>

                                <lable style="text-align: left;" >
                                                            
                                    <?php //if( floatval($f2) != 0){ echo floatval($f2); } ?>
                                                                     
                                </lable>

                            </td>
                            <td style="text-align: center;"><?php if( floatval($f2) != 0){ echo floatval($f2); } ?></td>
                            <td style="text-align: center;"><?php echo floatval($f) + floatval($f2); ?></td>
                                       
                            <?php } } ?>
                        
                            <?php if($template->full_grade_marksheet == '0'){ ?>
                            
                            <td style="text-align: center;"><?php echo $max_total; ?></td>
                        
                            <?php  } 

                            if($template->full_grade_marksheet == '0'){ ?>
                          
                               
                            <?php if($template->is_grade == '1'){ ?>
                                
                                <td style="text-align: center;"> - </td>

                            <?php } ?>

                    </tr>
                    
                    <?php } ?>

                    <!-- marks -->

                    <?php
                        
                        $g_total = 0; $mm = 0; $sub_obtained_total=0;
                        
                        foreach ($subjects as  $s) { 
                            
                            $sub_mm = 0; $subject_wise_total = 0; 

                            if($s['is_available'] != 1){

                            ?>
                                <tr>
                                    <th style="padding-bottom: 7px; padding-top: 7px;"><?php echo $s['name'] ?></th>
                                    
                                    <?php foreach ($exams as  $ex) { ?>
                                                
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
                                        $ob_marks= $this->db->query($q_ob_marks);

                                        $ob_mark =  $ob_marks->row_array();

                                        ?>

                                        <?php 
                                        
                                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
            
                                        $query_max_marks= $this->db->query($q_max_marks);

                                        $max_marks =  $query_max_marks->row_array();


                                        
                                        //$max_marks['practical_marks'];
                                        // echo $max_marks['max_marks']   + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                        // echo "<br/>";
                                        
                                        $mm = $max_marks['max_marks'] + $mm  + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                        
                                        $sub_mm = $max_marks['max_marks'] + $sub_mm  + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                        ?>
                                        
                                        <?php
                                        
                                        if($ob_mark['attendence'] == "absent"){
                                            
                                            echo "Absent";
                                        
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

                                                        echo floatval($ob_mark['get_marks']);
                                                    }

                                                } ?>
                                                              
                                            </lable> 
                                            
                                                        
                                            <?php if( floatval($ob_mark['project_marks']) != 0){ ?>
                                            
                                            <lable style="width:50px !important;display: inline-block;" >  
                                            
                                                <?php 

                                                if($ob_mark['project_marks'] != NUll  && floatval($ob_mark['project_marks'] ) != 0 ){

                                                    $p_mark = $ob_mark['project_marks'];
                                                                   
                                                    if($template->full_grade_marksheet == '1'){

                                                        $per_mark = $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                        
                                                        foreach ($grade_data_set as  $gr) {
                                                            
                                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                
                                                                //echo $gr['name'];
                                                            }
                                                        } 

                                                    }else{
                                                        
                                                        //echo floatval($ob_mark['project_marks']);
                                                    } ?>
                                                    
                                                    <?php
                                                    
                                                }else{
                                                        
                                                    $p_mark = 0;
                                                    //echo "";

                                                } ?>
                                                               

                                            </lable>
                                            
                                            <?php } ?>
                                                      
                                        <?php }

                                            $subject_wise_total = floatval($ob_mark['get_marks']) + $subject_wise_total + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);

                                        ?>
                                                    
                                        </td>
                                        <td style="text-align: center;">
                                            <lable style="width:50px !important;display: inline-block;" >  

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

                                                        echo floatval($ob_mark['practical_marks']);
                                                    }
                                                
                                                } ?>
                                                               
                                            </lable>
                                        </td>
                                        <td style="text-align: center;">
                                            <?php echo floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']); ?>
                                        </td>

                                    <?php } ?>
                                    <?php
                                        
                                        $g_total = $g_total + $subject_wise_total;
                                        
                                        if($template->full_grade_marksheet == '0'){ ?>

                                        <td style="text-align:center;" > <?php 
                                    
                                            if($subject_wise_total != 0){

                                                echo $subject_wise_total;
                                        
                                            }

                                      ?>
                                          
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
                                   
                    <?php } } ?>
                        
                        <tr style="background-color:pink">

                            <th>GRAND TOTAL</th>
                            
                            <?php foreach ($exams as  $exa) { 

                                $sub_wise_total=0 ; $sub_wise_prec_total = 0; $sub_wise_proj_total = 0; $t_l = 0; $sub_obtained_total = 0;

                                foreach ($subjects as  $sub) {

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
            
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();

                                    $t_l           += $max_marks['max_marks'];
                                    $t_l_practical += $max_marks['practical_marks'];
                                    $t_l_project   += $max_marks['project_marks'];



                                    $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$exa['id']."' ";

                                    $x_m = $this->db->query($x);

                                    $x_m_result = $x_m->row_array();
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
                                                    
                                    }else{ 
                                                       
                                        $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'];

                                        $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                        $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                    }
                                
                                } ?>
                                    
                                <td colspan="3" style="text-align: center;">

                                    <?php echo $sub_obtained_total; ?> 

                                    <!-- obtained_marks / total_marks -->

                                    
                                    
                                    <!-- <lable>
                                        <?php 

                                        if($template->full_grade_marksheet == '1'){
                                                        
                                            $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                            foreach ($grade_data_set as  $gr) {
                                                            
                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                
                                                    echo $gr['name'];
                                                }
                                            } 
                                                    
                                        }else{
                                                        
                                            echo floatval($ob_mark['practical_marks']) + floatval($ob_mark['practical_marks']);
                                        
                                        } ?>

                                    </lable>
                                    <lable style="margin-left:10"> 

                                        <?php 

                                        if(floatval($sub_wise_prec_total) != 0){
                                                        
                                            if($template->full_grade_marksheet == '1'){
                                                            
                                                $per_mark = $sub_wise_total * 100 / $t_l_practical;
                                                
                                                foreach ($grade_data_set as  $gr) {
                                                                
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                        echo $gr['name'];
                                                    }
                                                } 
                                                        
                                            }else{
                                                
                                                echo floatval($sub_wise_prec_total);
                                            }   
                                        
                                        } ?>

                                    </lable>
                                    <lable style="margin-left:10"> 
                                        
                                        <?php 
                                        
                                        if(floatval($sub_wise_proj_total) != 0){
                                            
                                            if($template->full_grade_marksheet == '1'){
                                                
                                                $per_mark = $sub_wise_total * 100 / $t_l_project;
                                                
                                                foreach ($grade_data_set as  $gr) {
                                                    
                                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                        echo $gr['name'];
                                                    }
                                                } 
                                            
                                            }else{
                                                    
                                                echo floatval($sub_wise_proj_total);
                                            }
                                        
                                        } ?>

                                    </lable> -->
                                    
                                    

                                </td>
                                      
                                    
                            <?php } ?>
                            
                            <?php if($template->full_grade_marksheet == '0'){ ?>
                                
                                <td style="text-align:center;">
                                    
                                    <?php echo $g_total; ?> / <?php  echo $mm; ?>

                                </td>
                                
                                <?php if($template->is_grade == 1) { ?>
                                
                                <td style="text-align:center;">
                                    
                                    <?php $kkk = $mm; ?>
                                    <?php $per_mark = $g_total * 100 / $kkk;
                                        
                                        foreach ($grade_data_set as  $gr) {
                                            
                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                
                                                echo $gr['name'];
                                            }
                                        }  
                                    ?>
                                         
                                </td>
                                <?php } ?>
                                
                                <?php
                                
                                } else{ ?>
                                    
                                    <?php if($template->is_grade == 1) { ?>

                                    <td style="text-align:center;">
                                        <?php  $kkk = $mm; ?>
                                        <?php $per_mark = $g_total * 100 / $kkk;
                                        
                                        foreach ($grade_data_set as  $gr) {
                                            
                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                
                                                echo $gr['name'];
                                            }
                                        
                                        } ?>
                                         
                                    </td>
                                
                                <?php }
                                
                                } ?>
                                
                            <?php
                                
                                $ses_data  = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                
                                $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                
                                $this->db->where($ses_stud_id);
                                
                                $ll = $this->db->update('student_session',$ses_data);

                            ?>
                                        
                        </tr>

                        <tr style="background-color:pink">

                            <th>PERCENTAGE</th>
                            
                            <?php foreach ($exams as  $exa) {
                                
                                $sub_wise_total = 0; $sub_wise_prec_total = 0; $sub_wise_proj_total = 0; $t_l = 0;
                                
                                foreach ($subjects as  $sub) {

                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
            
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();

                                    $t_l           += $max_marks['max_marks'];
                                    $t_l_practical += $max_marks['practical_marks'];
                                    $t_l_project   += $max_marks['project_marks'];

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
                                    
                                    }else{ 
                                                       
                                        $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'];

                                        $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                        $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                    }
                                
                            } ?>
                                    
                            <td colspan="3" style="text-align: center;">

                                <?php echo get_percentage(210,160); ?>
                                
                                <!--
                                <lable>
                                            
                                    <?php if($template->full_grade_marksheet == '1'){
                                                        
                                        $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                        foreach ($grade_data_set as  $gr) {
                                                            
                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                
                                                echo $gr['name'];
                                            }
                                        } 
                                                    
                                    }else{
                                                        
                                        echo floatval($sub_wise_total);
                                    
                                    } ?> 
                                
                                </lable>
                                <lable style="margin-left:10"> 

                                    <?php if(floatval($sub_wise_prec_total) != 0){
                                                        
                                        if($template->full_grade_marksheet == '1'){
                                                            
                                            $per_mark = $sub_wise_total * 100 / $t_l_practical;
                                            
                                            foreach ($grade_data_set as  $gr) {
                                                                
                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                    
                                                    echo $gr['name'];
                                                }
                                            } 
                                                        
                                        }else{
                                            
                                            echo floatval($sub_wise_prec_total);
                                        }   
                                    
                                    } ?>
                                
                                </lable>
                                <lable style="margin-left:10"> 
                                    <?php 

                                    if(floatval($sub_wise_proj_total) != 0){
                                        
                                        if($template->full_grade_marksheet == '1'){
                                            
                                            $per_mark = $sub_wise_total * 100 / $t_l_project;
                                            
                                            foreach ($grade_data_set as  $gr) {
                                                
                                                if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                    
                                                    echo $gr['name'];
                                                }
                                            }

                                        }else{
                                            
                                            echo floatval($sub_wise_proj_total);
                                        }

                                    } ?>
                                </lable>
                                -->

                            </td>
                                      
                            <?php } ?>
                            
                            <?php if($template->full_grade_marksheet == '0'){ ?>
                            
                            <td style="text-align:center;">
                                
                                <?php echo $g_total; ?> / <?php  echo $mm; ?>

                            </td>
                            
                            <?php if($template->is_grade == 1) { ?>
                            
                            <td style="text-align:center;">
                                
                                <?php $kkk = $mm; ?>
                                
                                <?php $per_mark = $g_total * 100 / $kkk;
                                    
                                    foreach ($grade_data_set as  $gr) {
                                        
                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                            
                                            echo $gr['name'];
                                        }
                                    
                                    } ?>
                                         
                            </td>
                            
                            <?php } ?>
                            
                        <?php } else{ ?>
                            
                            <?php if($template->is_grade == 1) { ?>

                            <td style="text-align:center;">
                                
                                <?php $kkk = $mm; ?>
                                <?php $per_mark = $g_total * 100 / $kkk;
                                
                                foreach ($grade_data_set as  $gr) {
                                    
                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                        
                                        echo $gr['name'];
                                    }
                                }  
                                
                                ?>
                                         
                            </td>
                            
                            <?php }
                                }
                            ?>
                            <?php
                                
                                $ses_data  = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                
                                $this->db->where($ses_stud_id);
                                
                                $ll = $this->db->update('student_session',$ses_data);

                            ?>
                                        
                        </tr>                        
                       
                       <?php
                        if(($template->show_evalution_with_mark == '1' || $template->show_evalution_with_grade == '1' ) && count($skill_subjects) > 0 ){
                            ?>
                             <tr>
                          <th colspan="18">&nbsp;<br/>EVALUATION<br/>&nbsp;</th>
                        </tr>
                         <tr style="background-color:pink">
                            <th style="padding: 5px 5px 5px 5px;">SUBJECT NAME</th>
                            <?php
                                foreach ($exams as  $e) {
                              
                                  ?>
                                  <th><?php echo $e['exam'] ?> <br/><br/>
                                   
                                                                  
                               </th>        
                                  <?php
                                }
                                 
                            ?>
                            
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
                                     $max_total_skill_1=0;


                                 ?>
                                 <tr >
                                     <th>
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
                                                         &nbsp; &nbsp; &nbsp; 
                                                           <?php
                                                            echo '-';
                                                         }
                                                         if(isset($ob_mark['get_marks'])){
                                                   $max_total_skill = $max_total_skill + $max_marks['max_marks'];
                                                     $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'];
                                                         }
                                                    

                                                            $subject_wise_total_skill = floatval($ob_mark['get_marks'])  + $subject_wise_total_skill ;
                                                        ?>
                                                        
                                                              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                            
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
                                                    }
                                                    else{ 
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
                             <?php
                                       if($template->full_grade_marksheet == '0'){
                                        ?>

                                       <td style="text-align:center;">

                                           <?php echo $g_total_skill.'/'. $max_total_skill; ?>
                                       </td>
                                   <?php } 
                                   else 
                                   {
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
                
            <table width="100%" style="margin-top:0px;border-top:1px solid lightgrey ;" >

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
                                   <?php 
                   if($template->is_attendance == '1'){
                    
                    $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $session_id);

                    $ss_id_ar = $this->db->get_where('student_session',$ses_stud_id);
                    $ss_id = $ss_id_ar->row_array();

                   
                   ?>
                    
                    <td style="font-size: 9pt;"><br>&nbsp;<strong>&nbsp;&nbsp;Attendance &nbsp;&nbsp;&nbsp;&nbsp;:</strong> 
                        <?php
                            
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
                                   <td style="font-weight: bold;font-size: 9pt;">&nbsp;Result</td>
                                   <td style="font-size: 9pt">: 
                                     <?php
                                         $k = $mm;
                                        $per = $g_total / $k * 100;
                                        
                                        if( $per > 60 ){
                                            echo "First Division Pass";
                                         
                                        }
                                        elseif ($per <= 59.99  && $per >= 45) {
                                            echo "Second Division Pass";
                                        }
                                        elseif ($per <= 44.99  && $per >= 33) {
                                            echo "Third Division Pass";
                                           
                                        }
                                        elseif( $per < 33){
                                            echo "Fail";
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
                                    <?php
                                        
                                        echo number_format($per, 2, '.', '')."%";  
                                     ?>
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
                                   <td style="font-weight: bold;font-size: 9pt;width:125px">Over All Grade</td>
                                   <td style="font-size: 9pt">:   <?php

                                            foreach ($grade_data_set as  $gr) {

                                                 if($gr['mark_from'] >= $per && $gr['mark_upto'] <= $per ){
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
            
            <?php if($template->is_grade == 1 && $template->is_grading_scale == 1 ) { ?>

            <table width="100%" style="margin-top:0px;border:1px solid black ; background-color: #f7b0bb" >
                
                <tr>
                          
                    <th  style="font-size: 9pt;" colspan="6"><?php  if($template->gradring_scale_heading != "") echo $template->gradring_scale_heading; else echo "Grading scale for scholastic are as:- Grades are awarded on a grading scale as follows.";  ?></th>
                </tr>
                       
                <tr>
                    <?php if($template->is_grading_scale == "1"){ ?>
                        
                        <?php foreach ($grade_data_set as  $gr) { ?>
                        
                        <td >
                            <table style="border:1px solid black;">
                                     
                                <tr>
                                    <td style="font-size: 9pt;width:80;">
                                        <strong><?php  echo $gr['name'] ?> :</strong> <?php echo $gr['mark_from']  ?> - <?php echo $gr['mark_upto'] ?>
                                    </td>
                                           
                                </tr>
                                       
                            </table>
                        </td>

                        <?php } ?>
                    
                    <?php } ?>
                       
                </tr>
                   
                   
            </table>
            
            <?php } ?>
            
            <?php $g_total = 0; ?>

            <table width="100%" style="margin-top:25px; margin-bottom: 25;" >
                
                <tr>
                       
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                        <?php if($template->left_sign != ""){ ?>
                                     <br> &nbsp;<br> &nbsp;<br> &nbsp;<br> &nbsp;<br> &nbsp;<br> &nbsp;<br>
                        <?php } ?>
                            
                        &nbsp;<br> &nbsp;
                        Class Teacher Signature
                    </td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                        
                        <?php if($template->middle_sign != "" ){ ?>
                            
                            <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>" width="80" height="50">
                        
                        <?php } ?>
                        <br/>
                        Exam Incharge Signature
                    </td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                        
                        <?php if($template->right_sign != "" ){ ?>

                            <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>" width="80" height="50">
                        
                        <?php } ?>

                        <br/>
                        Principal Signature
                    </td>
                           
                </tr>
                   
                   
            </table>
        
        </div>
    
        <pagebreak />

    <?php } ?>

<?php } ?>

<!-- New Marksheet end -->


<!-- old marksheet -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Examwise Marksheet</title>
    <style type="text/css">
        
        @media print {
            .pagebreak { page-break-before: always; } /* page-break-after works, as well */
        }

    </style>
</head>
<body>

<?php 

function get_percentage($total_Marks,$obtained_Marks){

    $percentage = ($obtained_Marks / $total_Marks) * 100;

    $rounded_number = number_format($percentage, 2); 

    return $rounded_number;
}

?>

<?php if (empty($students)) { ?>
    
    <div class="alert alter-info">
        
        <?php echo $this->lang->line('no_record_found'); ?>
    
    </div> 

<?php } else{

    foreach ($students as $key => $student_value) { ?>
        
        <style type="text/css">
            
            @page{padding: 0; margin:20px 20px 20px 20px; background-color:#FFF5EE; }
            @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width: 100%; margin: 0 auto;border:1px solid #011d66;  "  >
            
            <table width="100%" style="height:40%; padding-top:10px;" >
                
                <tr>
                    <br>
                    <td>
                        <p style="color:grey;font-weight:bold;font-size:8pt">
                            DISE CODE:- <?php if($template->dise_code != "") echo $template->dise_code; ?>
                        </p>
                    </td>
                    <td style="text-align: center;">
                        <p style="color:grey;font-weight:bold;font-size:8pt;text-align: center;">
                            (<?php if($template->affiliated_title != "") echo $template->affiliated_title; ?>)
                        </p>
                    </td>
                    <td style="text-align: right;">
                        <p style="color:grey;font-weight:bold;font-size:8pt;float: right;">
                            Reg No:- <?php if($template->reg_no != "") echo $template->reg_no; ?>
                        <p>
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
                             <?php //exit(); ?>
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
            
            <table width="100%"  width="100%" cellspacing="1" cellpadding="1" border="0" >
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

                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Student House</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['house_name']; ?></td>
                               </tr>
                             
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
                                   <td style="font-size: 9pt">: <?php  echo $g_data_set['name'] ?> </td>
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
                          <?php
                            if($template->is_photo){
                                ?>
                                  <img src="<?php echo base_url($student_value['image'])?>"  style="height:80px;width:80px;border:0px solid grey">
                                <?php

                            }
                           ?>
                          
                        </td>
                </tr>
                   
            </table>
                
            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%">
                <thead>
                    
                    <tr style="background-color:pink">
                            
                        <th rowspan="2">SUBJECT NAME</th>

                        <?php
                            
                        $g_total = 0; $max_total = 0;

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

                            $max_marks =  $query_max_marks->row_array();

                        ?>
                                
                        <th colspan="4" <?php if($template->is_grade == 0) echo 'style="width:12%"'; ?>>
                            <?php echo $e['exam'] ?> 
                        </th>
                                
                        <?php } ?>
                            
                          
                        <?php if($template->is_grade == '1'){ ?>
                        
                        <th>GRADE</th>

                        <?php } ?>
                          
                    </tr>

                    <tr style="background-color:pink">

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

                            $max_marks =  $query_max_marks->row_array();

                        ?>
                                
                        <th>TH.</th>
                        <th>O.</th>
                        <th>PR.</th>
                        <th>TOTAL</th>
                                
                        <?php } ?>
                            
                          
                        <?php if($template->is_grade == '1'){ ?>
                        
                        <th>GRADE</th>

                        <?php } ?>
                          
                    </tr>
                        
                    <?php if($template->full_grade_marksheet == '0'){ ?>

                    <tr style="background-color: pink" >
                        
                        <th style="padding-bottom:7px;padding-top:7px;text-align:center;">MARKS</th>

                    <?php }

                    foreach ($exams as  $e) {
                                
                        $f = 0; $f1 = 0; $f2 = 0;

                        $_subject_wise_total_marks = 0;

                        foreach ($subjects as $s_for_total) {

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' and subject_id =  ".$s_for_total['id'];
                
                            $query_max_marks= $this->db->query($q_max_marks);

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
                                                   

                        $max_total = $max_total + $f + $f1 + $f2;

                        $_subject_wise_total_marks = $f + $f1 + $f2;

                        //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                
                        $query_max_marks= $this->db->query($q_max_marks);

                        $max_marks =  $query_max_marks->row_array();
                                               
                        if($template->full_grade_marksheet == '0'){ ?>
                                    
                        <td style="text-align: center;">
                            <lable style="text-align: center;" >
                                                            
                                <?php echo floatval($f); ?>
                                                                     
                            </lable>
                        </td>
                        <td>
                            <lable style="text-align: center;" >
                                                            
                                <?php if(floatval($f1) != 0 ){ echo floatval($f1); }  ?>
                            
                            </lable>
                        </td>
                        <td>
                            <lable style="text-align: center;">
                                                            
                                <?php if( floatval($f2) != 0){ echo floatval($f2); } ?>
                                                                     
                            </lable>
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

                    <?php $g_total = 0; $mm = 0;

                        foreach ($subjects as  $s) {
                                
                            $sub_mm = 0; $subject_wise_total = 0; ?>

                            <?php if($s['is_available'] == 0){ ?>
                                
                                <tr>
                                    <th style="padding-bottom: 7px; padding-top: 7px;"><?php echo $s['name'] ?></th>
                                    
                                    <?php foreach ($exams as  $ex) { ?>
                                            
                                    <td style="text-align: center;">
                                    
                                    <?php


                                        $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                        $x_m = $this->db->query($x);

                                        $x_m_result =  $x_m->row_array();
                                        $exam_group_class_batch_exam_students_id = $x_m_result['id'];


                                        $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                        $y_m = $this->db->query($y);

                                        $y_m_result =  $y_m->row_array();
                                        $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];


                                        $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    
                                        $ob_marks = $this->db->query($q_ob_marks);

                                        $ob_mark =  $ob_marks->row_array();

                                    ?>


                                    <?php 
                                    
                                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
            
                                        $query_max_marks= $this->db->query($q_max_marks);

                                        $max_marks =  $query_max_marks->row_array();

                                        $mm = $max_marks['max_marks'] + $mm  + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                        
                                        $sub_mm = $max_marks['max_marks'] + $sub_mm  + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                                    
                                    ?>

                                    <?php
                                        
                                        if($ob_mark['attendence'] == "absent"){
                                            
                                            echo "A";
                                        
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

                                                    echo floatval($ob_mark['get_marks']);
                                                }

                                            }  

                                        ?>
                                                              
                                        </lable>
                                                        
                                        <?php }

                                        $subject_wise_total = floatval($ob_mark['get_marks']) + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);
                                                    
                                    ?>
                                                    
                                </td>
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

                                            echo floatval($ob_mark['practical_marks']);
                                        }
                                    
                                    } 

                                ?>
                                </td>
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
                                                    
                                                    echo floatval($ob_mark['project_marks']);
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
                                <td style="text-align:center;"><?php echo $subject_wise_total; ?></td>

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

                        <!-- skill subjects -->
                        
                        <?php
                            
                            $g_total_skill = 0; $max_total_skill = 0; $_subject_wise_total_marks = 0;
                            
                            foreach ($skill_subjects as  $s1) {
                            
                                $subject_wise_total_skill = 0; $max_total_skill_1 = 0;


                        ?>
                        
                        <tr>
                            
                            <th style="padding-bottom:7px;padding-top:7px;text-align:center;"><?php echo $s1['name'] ?></th>
                            
                            <?php foreach ($exams as  $ex) { ?>

                                <?php 
                                
                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s1['id']."'  order by id desc Limit 1";
            
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();
                                                 
                                ?>

                                <td style="text-align: center;">
                                
                                <?php

                                    $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                    $x_m = $this->db->query($x);

                                    $x_m_result =  $x_m->row_array();
                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                    $y_m = $this->db->query($y);

                                    $y_m_result =  $y_m->row_array();
                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                    
                                    $ob_marks= $this->db->query($q_ob_marks);

                                    $ob_mark =  $ob_marks->row_array();
                                                    
                                    if($ob_mark['attendence'] == "absent"){
                                        
                                        echo "A";
                                    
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

                                    $_subject_wise_total_marks = floatval($ob_mark['get_marks']) + floatval($ob_mark['project_marks']) + floatval($ob_mark['practical_marks']);

                                    
                                    ?>
                                                    
                                                            
                                    <?php } ?>
                                                    
                                    </td>                        

                                    <!-- test -->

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

                                                echo floatval($ob_mark['practical_marks']);
                                            }
                                        
                                        } 

                                        ?>
                                    
                                    </td>
                                    <td style="text-align:center;">

                                        <?php

                                        if( floatval($ob_mark['project_marks']) != 0){  
                                            
                                            if($ob_mark['project_marks'] != NUll && floatval($ob_mark['project_marks']) != 0 ){

                                                $p_mark = $ob_mark['project_marks'];
                                                                   
                                                if($template->full_grade_marksheet == '1'){

                                                    $per_mark = $ob_mark['project_marks'] * 100 / $max_marks['project_marks'];
                                                    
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
                                            
                                        } 

                                        ?>
                                        
                                    </td>
                                    <td style="text-align:center;">
                                        <?php echo $_subject_wise_total_marks; ?>
                                    </td>

                                    <!-- test -->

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
                                   
                        <?php } } ?>    

                        <!-- skill subjects -->

                        <!-- GRAND TOTAL -->
                        
                        <tr style="background-color: pink" >

                            <th style="padding-bottom:7px;padding-top:7px;text-align:center;">GRAND TOTAL</th>
                            
                            <?php
                                
                            foreach ($exams as  $exa) { 
                                    
                                $sub_wise_total = 0 ;
                                $sub_wise_prec_total = 0;
                                $sub_wise_proj_total = 0;
                                $t_l = 0;
                                $percentage = 0;
                                    
                                foreach ($subjects as $sub) {

                                    if($sub['is_available'] == 0){

                                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
                
                                        $query_max_marks= $this->db->query($q_max_marks);

                                        $max_marks =  $query_max_marks->row_array();

                                        if($max_marks['add_to_result'] == 1){ // add only main subjects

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
                                                               
                                                $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'];

                                                $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                            
                                            }

                                        }

                                    }
                                
                                } 

                            ?>
                            
                            <td style="text-align: right; padding-right: 10px;" colspan="4">
                                
                                <?php 

                                if($template->full_grade_marksheet == '1'){
                                    
                                    $per_mark = $sub_wise_total * 100 / $t_l;
                                                            
                                    foreach ($grade_data_set as  $gr) {
                                        
                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                            
                                            echo $gr['name'];
                                        }
                                    } 
                                
                                }else{

                                    echo floatval($sub_wise_total) .'/'. $t_l;
                                    $percentage = ($sub_wise_total / $t_l) * 100;

                                } ?> 

                                <?php //echo $g_total .'/'. $mm;; ?>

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

                        <tr style="background-color: pink" >

                             <th style="padding-bottom:7px;padding-top:7px;text-align:center;">PERCENTAGE</th>
                            
                            <?php
                                  foreach ($exams as  $exa) {
                                      $sub_wise_total = 0 ;
                                            $sub_wise_prec_total = 0;
                                            $sub_wise_proj_total = 0;
                                            $t_l = 0;
                                         foreach ($subjects as  $sub) {

                                            if($sub['is_available'] == 0){

                                             $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$exa["id"]."'  Limit 1";
            
                                                $query_max_marks= $this->db->query($q_max_marks);

                                                $max_marks =  $query_max_marks->row_array();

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
                                                       
                                                        $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'];

                                                        $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                        $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                                    
                                                    }
                                            }
                                        }
                                 ?>
                                    
                                        <td style="text-align:right;padding-right: 10px;" colspan="4">
                                            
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

                                                    echo get_percentage($t_l,$subwise_total);

                                                } ?>

                                            </lable>

                                        </td>
                                      
                                    
                                 <?php
                             } 

                            ?>
                             
                               <?php
                                            $ses_data  = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                                            $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                                             $this->db->where($ses_stud_id);
                                              $ll = $this->db->update('student_session',$ses_data);

                                           ?>
                                        
                        </tr>

                        <!-- PERCENTAGE -->

                    </thead>
                    
                </table>
                
                <table width="100%" style="margin-top:0px;border-top:1px solid lightgrey ;" >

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
                        
                        <?php 

                        if($template->is_attendance == '1'){
                    
                            $ses_stud_id = array('student_id' => $student_value['id'] , 'session_id' => $session_id);

                            $ss_id_ar = $this->db->get_where('student_session',$ses_stud_id);
                            
                            $ss_id = $ss_id_ar->row_array(); ?>
                        
                        <td style="font-size: 9pt;">

                            <br><strong>&nbsp;&nbsp;&nbsp;Attendance&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</strong>


                            <?php echo $ss_id['present_days'].'/'.$working_days; ?>

                        </td>
                        
                        <?php } ?>
                                   
                    </tr>
                             
                    <tr style="margin-top:30px;">
                        <td>
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;">Result</td>
                                   <td style="font-size: 9pt">: 
                                     <?php 

                                        $k = $mm;
                                        $per = $g_total / $k * 100;
                                        
                                        if( $per > 60 ){
                                            echo "First Division Pass";
                                         
                                        }
                                        elseif ($per <= 59.99  && $per >= 45) {
                                            echo "Second Division Pass";
                                        }
                                        elseif ($per <= 44.99  && $per >= 33) {
                                            echo "Third Division Pass";
                                           
                                        }
                                        elseif( $per < 33){
                                            echo "Fail";
                                        }
                                        ?>
                                   </td>
                               </tr>
                              
                           </table>
                        </td>
                        <td>
                        
                            <?php if($template->is_percentage == '1'){ ?>
                       
                            <table>
                                
                                <tr>
                                   <td style="font-weight: bold;font-size: 9pt;">Percentage</td>
                                   <td style="font-size: 9pt">:  
                                    <?php echo number_format($per, 2, '.', '')."%"; ?>
                                    </td>
                               </tr>
                              
                            </table>
                            
                            <?php } ?>
                        
                        </td>
                              
                        <td style="padding-left:10px" >
                            
                            <table>
                             
                               <tr>
                                    <td style="font-weight: bold;font-size: 9pt;width:125px">Over All Grade</td>
                                    <td style="font-size: 9pt">:   

                                    <?php 

                                    foreach ($grade_data_set as  $gr) {

                                        if($gr['mark_from'] >= $per && $gr['mark_upto'] <= $per ){
                                            
                                            echo $gr['name'];
                                        }
                                    
                                    } ?> 

                                    </td>
                               </tr>
                             
                           </table>
                        </td>

                        <td style="padding-left:10px;">
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:90px">Result Date</td>
                                   <td style="font-size: 9pt">: <?php  echo $template->date ?></td>
                               </tr>
                             
                           </table>
                        </td>
                         
                   
                    </tr>
                   
                </table>

                
                <table width="100%" style="margin-top:0px; background-color:#f7b0bb;border:2px solid black;">
                    
                    <tr>
                        <th style="font-size:9pt;padding-top: 7px;padding-bottom:7px;border-bottom: 2px solid black;" colspan="7">Grading Scale</th>
                    </tr>
                       
                    <tr>
                        
                        <?php if($template->is_grading_scale == "1"){ ?>
                        
                            <?php foreach ($grade_data_set as  $gr) { ?>
                                
                                <td>
                                    <table>
                                     
                                        <tr>
                                            <td style="font-size: 9pt;">
                                                <strong><?php echo $gr['name'] ?> :</strong> 
                                                <?php echo (int)$gr['mark_from']  ?> - <?php echo (int)$gr['mark_upto'] ?>
                                            </td>
                                        </tr>
                                       
                                    </table>
                                </td>

                            <?php } ?>
                        
                        <?php } ?>
                       
                    </tr>
                   
                   
                </table>
                
                <?php $g_total = 0; ?>

                 <table width="100%" style="margin-top:25px; margin-bottom: 25;" >
                    <tr  >
                       
                        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: left;" >
                            
                            <?php if($template->left_sign != ""){ ?>
                                
                                <img src="<?php echo base_url('uploads/marksheet/' . $template->left_sign); ?>" width="80" height="50">  
                            
                            <?php  }  ?>
                            
                        
                         <br/><br/>
                       Class Teacher Signature</td>
                        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                              <?php
                                if($template->middle_sign != "" ){
                                    ?>
                                     <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>" width="80" height="50">
                                    <?php
                                }
                             ?>
                        <br/><br/>
                        Parent Signature</td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: right;">
                         <?php
                                if($template->right_sign != "" ){
                                    ?>

                                     <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>" width="80" height="50">
                                    <?php
                                }
                             ?>
                        <br/><br/>
                    Principal Signature</td>
                           
                       
                    </tr>
                   
                   
                </table>
            </div>
    <pagebreak />

        <?php
    }
    ?>
    <?php

} ?>

</body>
</html>

<!-- old marksheet -->
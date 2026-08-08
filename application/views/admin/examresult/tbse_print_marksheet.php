<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Marksheet</title>

    <style type="text/css">
        
        @media print { v.pagebreak { page-break-before: always; } /* page-break-after works, as well */
        @page{padding: 0; margin:0 0 0 0; background-color:#FFF5EE }
        @media print { body {-webkit-print-color-adjust: exact;} }
        .no-page-break {page-break-before: avoid;}

        .background_img{
            background-image: url('<?php echo base_url('uploads/marksheet/'.$template->background_img); ?>');
        }

    </style>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- <script type="text/javascript" src="https://parall.ax/js/jspdf.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script> -->

</head>
<body>

<?php if (empty($students)) { ?>

    <div class="alert alter-info">
        
        <?php echo $this->lang->line('no_record_found'); ?>
    
    </div> 

<?php } else{

    foreach ($students as $key => $student_value) {

        $examArr = array();
        $labelsArr = array();

        $total_mxx_marks = 0;

        foreach ($exams as $exam_key => $e) {

            $examArr['datasets'][$exam_key]['label'] = $e['exam'];
        }

        foreach ($subjects as $sub_key => $s) {

            $labelsArr = $s['name'];

            $examArr['labels'][] = $s['name'];
            //$examArr['datasets'][$sub_key]['data'][] = 10;
            
        }

        foreach ($grade_data_set as $gkey => $gr) {

            $examArr['datasets'][$gkey]['data'][] = $gr['point'];
                                            
        }

        $labelsJson = json_encode($labelsArr);
        $examJson = json_encode($examArr);

        ?>

        <div style="width: 100%; margin: 0 auto;border:1px solid #011d66;" class="no-page-break <?php if($template->is_background_image == 1){ 

            if(!empty($template->background_img)){ echo "background_img"; } } ?>">
            
            <table width="100%" style="height:40%; padding-top:5px;" >
                
                <tr>
                    <br>
                    <td>
                        <p style="color:black;font-weight:bold;font-size:7pt" >
                            DISE CODE: <?php if($template->dise_code != "") echo $template->dise_code; ?>
                        </p>
                    </td>
                    <td style="text-align: center;">
                        <p style="color:black;font-weight:bold;font-size:7pt;text-align: center;" >
                            Affiliate Code : <?php if($template->affiliated_title != "") echo $template->affiliated_title; ?>
                        </p>
                    </td>
                    <td style="text-align: right;">
                        <h3 style="color:black;font-weight:bold;font-size:7pt;float:right;">
                            Reg No: <?php if($template->reg_no != "") echo $template->reg_no; ?>
                        <h3>
                    </td>
                </tr>
                    
            </table>
                 
            <table width="100%">
                <tr style="border:0px solid lightgrey">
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
                            
                    </td>
                    <td style="width:100px;" >
                            
                        <?php if ($template->right_logo) { ?>
                                                
                            <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"  style="height:90px;width:90px;border:0px solid grey;">
                            
                        <?php } ?>
                           
                    </td>
                    
                </tr>
            </table>
                
            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" cellpadding="5" width="100%"  style="width:100%;border-radius: 5px;margin: 5px;">

                <tr style="margin-top:0px">
                    <td style="text-align:center;background-color:#001c66;padding-top:5px;padding-bottom:5px;" colspan="4">
                            
                        <h3 style="color:#fff;text-align:center;"> STUDENT PROFILE </h3>
                                       
                    </td>
                </tr>
                    
                <tr>

                    <?php if($template->is_name == '1'){ ?>

                        <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>
                        <td style="font-size: 9pt">
                            <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?>
                        </td>

                    <?php } ?>

                    <?php if($template->is_class == '1'){ ?>

                        <td style="font-weight: bold;font-size: 9pt;width:150px">Class</td>
                        <td style="font-size: 9pt"><?php  echo $g_data_set['name'] ?> </td>

                    <?php } ?>
                        
                </tr>
                    
                <tr>

                    <?php if($template->is_father_name == '1'){ ?>

                        <td style="font-weight: bold;font-size: 9pt;width:150px">Father's Name</td>
                        <td style="font-size: 9pt"><?php echo $student_value['father_name']; ?></td>

                    <?php } ?>

                    <?php if($template->is_roll_no == '1'){ ?>

                        <td style="font-weight: bold;font-size: 9pt;width:150px">Roll No.</td>
                        <td style="font-size: 9pt"><?php echo $student_value['roll_no']; ?></td>

                    <?php }  ?>

                </tr>
                                
                <tr>

                    <?php if($template->is_mother_name == '1'){ ?>
                            
                    <td style="font-weight: bold;font-size: 9pt;width:150px">Mother's Name</td>
                    <td style="font-size: 9pt"><?php echo $student_value['mother_name']; ?></td>

                    <?php } ?>

                    <?php if($template->is_admission_no == '1'){ ?>

                    <td style="font-weight: bold;font-size: 9pt;width:150px">Admission No.</td>
                    <td style="font-size: 9pt"><?php echo $student_value['admission_no']; ?></td>

                    <?php  } ?>

                </tr>
                            
                <tr>

                    <?php if($template->is_dob == '1'){ ?>

                    <td style="font-weight: bold;font-size: 9pt;width:150px">Date Of Birth</td>
                    <td style="font-size: 9pt"><?php echo date($this->customlib->dateformat($student_value['dob']))?></td>

                    <?php  } ?>

                    
                    <?php if($template->is_student_house == '1'){ ?>
                            
                    <td style="font-weight: bold;font-size: 9pt;width:150px">Student House</td>
                    <td style="font-size: 9pt"><?php echo $student_value['house_name']; ?></td>

                    <?php } ?>

                </tr>

                <tr>

                    <?php if($template->exam_session == "1"){ ?>

                    <td style="font-weight: bold;font-size: 9pt;width:150px">Academic Year</td>
                    <td style="font-size: 9pt" colspan="3">
                        <?php $q = "select * from sessions where id = '$session_id' ";
                            $xx = $this->db->query($q);
                            $xxx = $xx->row_array();
                        ?> <?php  echo $xxx['session']; ?>
                    </td>

                    <?php } ?>


                </tr>
                                
            </table>
                
            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%"  style="width:100%;margin: 5px;">

                <thead>
                    <tr style="margin-top:0px">
                        <td style="text-align:center;background-color:#001c66;padding-top:5px;padding-bottom:5px;" colspan="9">
                            
                            <h3 style="color:#fff;text-align:center;"> <?php echo $template->exam_name; ?> </h3>
                                       
                        </td>
                    </tr>

                    <tr style="background-color:#f2f2f4;color:white;">
                            
                        <th 
                            <?php if($template->full_grade_marksheet == '1') { ?>  style="width:41%" <?php } ?> <?php if($template->is_grade == 0) echo 'style="width:41%"'; ?>  ><br>SUBJECTS<br>&nbsp;
                        </th>
                        
                        <!-- add to result -->

                        <?php $g_total = 0; $max_total = 0; 

                            foreach ($exams as  $e) {                                      
                                    
                                    $q_max_marks = "SELECT exam_group_class_batch_exam_subjects.*,exam_group_exam_results.is_available FROM `exam_group_class_batch_exam_subjects` JOIN exam_group_exam_results ON exam_group_class_batch_exam_subjects.id = exam_group_exam_results.exam_group_class_batch_exam_subject_id WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  ";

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
                                
                                    <th <?php if($template->is_grade == 0) echo 'style="width:12%"'; ?> >
                                        
                                        <?php echo $e['exam']; ?>
                                    
                                    </th>
                                
                        <?php } ?>
                            
                        <?php if($template->full_grade_marksheet == '0'){ ?>
                            
                        <th style="width:11%">TOTAL</th>

                        <?php } ?>
                          
                        <?php if($template->is_grade == '1'){ ?>
                            
                        <th style="width:9%">GRADE</th>

                        <?php } ?>

                        <th>GRADE POINT</th>
                          
                    </tr>
                        
                    <?php if($template->full_grade_marksheet == '0'){ ?>
                            
                    <tr style="background-color:#f2f2f4;color: white;" >
                        <th  style="padding-bottom: 7px; padding-top: 7px; text-align: center;">MARKS</th>


                    <?php } ?>

                    <?php foreach ($exams as  $e) {
                                
                        $f = 0; $f1 = 0; $f2 = 0;

                        foreach ($subjects as $s_for_total) {

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' and subject_id =  ".$s_for_total['id'];
                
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
                                                   

                        $max_total = $max_total + $f + $f1 + $f2;

                        $total_mxx_marks = $max_total;

                        //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                
                        $query_max_marks = $this->db->query($q_max_marks);

                        $max_marks =  $query_max_marks->row_array();
                                  
                        if($template->full_grade_marksheet == '0'){ ?>
                                    
                        <td style="text-align: center;">

                            <lable style="text-align: left;"><?php echo floatval($f); ?></lable>
                            
                            <lable style="text-align: left;"><?php if(floatval($f1) != 0 ){ echo floatval($f1); } ?></lable>
                            
                            <lable style="text-align: left;"><?php if( floatval($f2) != 0){ echo floatval($f2); } ?></lable>

                        </td>
                                       
                        <?php }  } ?>

                        <?php if($template->full_grade_marksheet == '0'){ ?>
                        
                            <td style="text-align: center;"><?php echo $max_total; ?></td>
                        
                        <?php } ?>

                        <?php if($template->full_grade_marksheet == '0'){ ?>
                          
                            <?php if($template->is_grade == '1'){ ?>

                                <td style="text-align: center;"> - </td>

                            <?php } ?>

                        <?php } ?>

                        <td style="text-align: center;">10</td>
                        
                    </tr>

                    <?php $g_total = 0; $mm = 0; 
                        
                        foreach ($subjects as  $s) {

                            $sub_mm = 0; $subject_wise_total = 0;

                            if($s['is_available']!=1){
                    ?>
                            <tr>
                                <th style="padding-bottom: 5px; padding-top: 5px;"><?php echo $s['name'] ?></th>
                                
                                <?php foreach ($exams as $ex) { ?>
                                
                                <td style="text-align: center;">
                                
                                <?php $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                    $x_m= $this->db->query($x);

                                    $x_m_result =  $x_m->row_array();
                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                    $y_m= $this->db->query($y);

                                    $y_m_result =  $y_m->row_array();
                                    
                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                    
                                    $ob_marks= $this->db->query($q_ob_marks);

                                    $ob_mark =  $ob_marks->row_array();

                                    ?>

                                    <?php 
                                    
                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id`='".$ex["id"]."' and subject_id = '".$s['id']."' Limit 1";
            
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();
                                    
                                    //$max_marks['practical_marks'];
                                    // echo $max_marks['max_marks']   + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                    //  echo "<br/>";
                                    
                                    $mm = $max_marks['max_marks'] + $mm  + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                    
                                    $sub_mm = $max_marks['max_marks'] + $sub_mm  + $max_marks['practical_marks'] + $max_marks['project_marks'] + $max_marks['written_marks'];
                                    ?>

                                    <?php if($ob_mark['attendence'] == "absent"){
                                                        
                                        echo "Absent";

                                        //$ob_mark['is_available']==1
                                                    
                                    } else{ ?>
                                                      
                                    <lable style="text-align:left;float:left;width:50px !important;display:inline-block;">
                                                             
                                    <?php if($template->full_grade_marksheet == '1'){

                                        $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                        foreach ($grade_data_set as  $gr) {

                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                
                                                echo $gr['point'];
                                            }
                                        } 

                                    }else{


                                        if(floatval($ob_mark['get_marks']) != 0 ){

                                            echo floatval($ob_mark['get_marks']);
                                        }

                                    }  

                                                                 ?>
                                    </lable> 
                                    <lable style="width:50px !important;display: inline-block;" >  

                                    <?php if(floatval($ob_mark['practical_marks']) != 0 ){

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
                                                        
                                    <?php if( floatval($ob_mark['project_marks']) != 0){ ?>
                                                         
                                    <lable style="width:50px !important;display: inline-block;" >  
                                    
                                    <?php if($ob_mark['project_marks'] != NUll  && floatval($ob_mark['project_marks'] ) != 0 ){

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
                                        
                                        } ?>
                                        
                                        <?php
                                        
                                        }else{
                                            
                                            $p_mark = 0;
                                            echo "";

                                        } ?>
                                                               

                                        </lable>
                                        
                                        <?php } }

                                            $subject_wise_total = floatval($ob_mark['get_marks']) + $subject_wise_total + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);

                                                    
                                        ?>
                                                    
                                </td>

                                <?php } ?>

                                <?php $g_total = $g_total + $subject_wise_total;
                                        
                                    if($template->full_grade_marksheet == '0'){
                                
                                ?>
                                    <td style="text-align:center;" > 

                                    <?php if($subject_wise_total != 0){

                                       echo $subject_wise_total;
                                        
                                    } ?>
                                        
                                    </td>

                                    <?php } ?>
                                      
                                    <?php if($template->is_grade == '1'){  ?>

                                        
                                    <td style="text-align: center;">

                                        <?php $gr_match_value = ($subject_wise_total / $sub_mm) * 100;
                                            
                                        foreach ($grade_data_set as  $gr) {
                                                
                                            if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value ){
                                                        
                                                echo $gr['name'];
                                            }
                                            
                                        } ?>
                                    
                                    </td>

                                    <td style="text-align: center;">
                                        <?php foreach ($grade_data_set as $gr) {

                                            if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value ){
                                                        
                                                echo $gr['point'];
                                            }
                                            
                                        } ?>
                                    </td>
                                    
                                <?php } ?>

                            </tr>
                                   
                    <?php } } ?>
                       
                </thead>
                    
            </table>

            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" width="100%"  style="width:100%;margin: 5px;">
                    
                <thead>
                    
                    <tr style="margin-top:0px">
                        <td style="text-align:center;background-color:#001c66;padding-top:5px;padding-bottom:5px;">
                            <h3 style="color:#fff;text-align:center;"> SUBJECTWISE ANALYSIS </h3>
                        </td>
                    </tr>            
                
                </thead>
                <tbody>

                    <tr>
                        <td>
                             <?php
                          $subjects_name = '';
                             foreach ($subjects as  $s) {
                                  $s = $s['name'];
                                $r = substr($s, 0, 3);
                                $subjects_name.= "'".$r."'".',';
                             }
                             $subjects_name = rtrim($subjects_name, ",");

                             $exma_data = '';
                         foreach ($exams as  $e) {

                        $chart_marks = '';                        
                        foreach ($subjects as $s) {

                            $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$e['id']."' ";

                                    $x_m= $this->db->query($x);

                                    $x_m_result =  $x_m->row_array();
                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s['id']."' and exam_group_class_batch_exams_id = '".$e['id']."'";

                                    $y_m= $this->db->query($y);

                                    $y_m_result =  $y_m->row_array();
                                    
                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                    
                                    $ob_marks= $this->db->query($q_ob_marks);

                                    $ob_mark =  $ob_marks->row_array();
                                     $chart_total = floatval($ob_mark['get_marks'])  + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);
                                   //echo "<br/>";
                                    $chart_marks = $chart_marks.','.$chart_total;
                                    

                        }
                                                   

                            $chart_marks = ltrim($chart_marks,',');

                            $exma_data = $exma_data."{label:"."'".$e['exam']."'".",data:[".$chart_marks."]}".",";

                    }
                            $exma_data = rtrim($exma_data,',');

                            //echo $exma_data;
                    
                    ?>
                    
                            <img src="https://quickchart.io/chart?width=400&height=280&chart={type:'bar',data:{labels:[<?php echo $subjects_name ?>],datasets:[<?php echo $exma_data ?>]},options: {
                                plugins: {
                                  datalabels: {
                                    anchor: 'top',
                                    align: 'top',
                                    font:{
                                        size:8,

                                    }
                                  },

                                },
                              },}" / style="height:150px;">

                        </td>
                    </tr>
                
                </tbody>
                    
            </table>


            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" cellpadding="5" width="100%"  style="width:100%;margin: 5px;">
                    
                <thead>
                        
                    <tr style="margin-top:0px">
                        <td style="text-align:center;background-color:#001c66;padding-top:10px;padding-bottom:10px;" colspan="4">
                            <h3 style="color:#fff;text-align:center;"> OVERALL PERFORMANCE </h3>
                        </td>
                    </tr>

                    <tr style="background-color:#f2f2f4;color:black;">
                        <td style="text-align:center;">MARKS</td>
                        <td style="text-align:center;">PERCENTAGE</td>
                        <td style="text-align:center;">GRADE</td>
                        <td style="text-align:center;">GRADE POINTS</td>
                    </tr>

                     <tr style="background-color: pink" >
                            
                            <?php foreach ($exams as  $exa) {
                                
                                $sub_wise_total = 0 ; $sub_wise_prec_total = 0; $sub_wise_proj_total = 0; $t_l = 0;
                                    
                                    foreach ($subjects as  $sub) {
                              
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
                                                
                                        }else{ 
                                                   
                                            $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'];
                              
                                            $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];
                              
                                            $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];
                                                    
                                        }
                                    }
                            ?>

                            
                            <?php } ?>
                           
                            <?php if($template->full_grade_marksheet == '0'){ ?>
                            
                            <td style="text-align:center;">
                              
                              <?php echo $g_total; ?> / <?php  echo $mm; ?>
                            
                            </td>
                            
                            <td style="text-align:center;">
                                <?php $percentage = ($g_total / $mm) * 100;

                                // Display the result
                                echo number_format($percentage,2)."%";
                                ?>
                            </td>
                            
                            <?php if($template->is_grade == 1) { ?>
                            
                            <td style="text-align:center;">
                              <?php  $kkk = $mm; ?>
                              <?php
                                 $per_mark = $g_total * 100 / $kkk;
                                    foreach ($grade_data_set as  $gr) {
                                        
                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                            echo $gr['name'];
                                            //grade
                                        }
                                    }  
                                 ?>
                            </td>
                           
                            <?php } ?>


                            <?php } else{  ?>
                            
                            <?php if($template->is_grade == 1) { ?>
                            
                            <td style="text-align:center;">
                                
                                <?php  $kkk = $mm; ?>
                                <?php $per_mark = $g_total * 100 / $kkk;
                                    
                                    foreach ($grade_data_set as  $gr) {
                                        
                                        if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                            
                                            echo $gr['name'];
                                        }
                                    }  
                                 ?>
                           </td>
                           
                           <?php } } ?>

                           <td style="text-align:center;">
                                
                                <?php foreach ($grade_data_set as $gr) {

                                    if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                        
                                        echo $gr['point'];
                                    }
                                            
                                } ?>

                           </td>
                           
                           <?php $ses_data  = array('total_marks' => $kkk , 'got_marks' => $g_total  );
                            
                            $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $this->setting_model->getCurrentSession() );
                            
                            $this->db->where($ses_stud_id);
                            
                            $ll = $this->db->update('student_session',$ses_data);
                              
                            ?>
                    </tr>
                       
                </thead>
                    
            </table>

                <?php 



                if($template->is_monthwise_attendance == 1){

                $student_id = $student_value['id'];

                $student_sess_sql = "SELECT * FROM student_session 
                                    WHERE student_id = '$student_id' 
                                    AND session_id = '$session_id' ";

                $stud_sess = $this->db->query($student_sess_sql);
                $studsession = $stud_sess->row_array();


                #echo "<pre>";print_r($examgroup);exit;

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

                
            <table width="100%" style="margin-top:30px; margin-bottom:15;" >
                    
                <tr>
                       
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;" >
                            
                        <?php if($template->left_sign != ""){ ?>
                                
                            <br> &nbsp;<br> &nbsp;<br> &nbsp;
                            
                        <?php } ?>
                            
                        <br>
                        Class Teacher Signature
                    </td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                            
                        <!-- 

                        <?php if($template->middle_sign != "" ){ ?>
                                
                            <img src="<?php echo base_url('uploads/marksheet/'.$template->middle_sign); ?>" width="80" height="50">
                            
                        <?php } ?> 

                        -->

                        <br/>
                        Parent Signature

                    </td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                            
                        <?php if($template->right_sign != "" ){ ?>

                            <img src="<?php echo base_url('uploads/marksheet/'.$template->right_sign); ?>" width="80" height="50">
                            
                        <?php } ?>
                            
                        <br/>
                        Principal Signature
                    
                    </td>
                           
                </tr>
                   
            </table>

        </div>

        <pagebreak />

        <div style="width: 100%; margin: 0 auto;border:1px solid #011d66;" class="<?php if($template->is_background_image==1){ 

            if(!empty($template->background_img)){ echo "background_img"; } } ?>">
            
            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" cellpadding="10" width="100%"  style="width:100%;margin: 10px;">
                    
                <thead>
                        
                    <tr style="margin-top:0px">
                        <td style="text-align:center;background-color:#001c66;padding-top:10px;padding-bottom:10px;">
                            <h3 style="color:#fff;text-align:center;"> NON SCHOLASTIC </h3>
                        </td>
                        <td style="text-align:center;background-color:#001c66;padding-top:10px;padding-bottom:10px;">
                            <h3 style="color:#fff;text-align:center;"> ATTENDENCE </h3>
                        </td>
                    </tr>

                    <tr>
                        
                        <td>
                            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" cellpadding="10" width="100%"  style="width:100%;margin: 10px;">

                                 <?php $g_total = 0; $max_total = 0; 

                                foreach ($exams as  $e) {  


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
                                    }

                                    
                                    $_q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                                    $_query_max_marks= $this->db->query($_q_max_marks);

                                    $max_marks =  $_query_max_marks->row_array();

                                    //echo '<pre>';print_r($max_marks); 

                                } ?>

                                <tr style="background-color:#f2f2f4;color:black;">
                                    <th>SUBJECT</th>
                                    <th>SECURED</th>
                                    <th>GRADE</th>
                                </tr>

                                <tr>
                                    <td>ALL</td>
                                    <td>
                                        <?php //echo '<pre>';print_r($grade_data_set); 

                                        foreach ($grade_data_set as  $gr) {

                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                
                                                echo $gr['point'];
                                            }
                                        } ?>
                                    </td>
                                    <td>
                                        <?php foreach ($grade_data_set as  $gr) {

                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                
                                                echo $gr['name'];
                                            }
                                        } ?>
                                    </td>
                                </tr>

                            </table>
                        </td>
                        <td>
                            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" cellpadding="10" width="100%" style="width:100%;margin: 10px;">
                                
                                <tr style="background-color:pink;color:black;">
                                    <th></th>
                                    <th>TOTAL</th>
                                    <th>PRESENT</th>
                                    <th>ABSENT</th>
                                </tr>
                                
                                <?php 

                                if($template->is_attendance == '1'){

                                    $ses_stud_id  = array('student_id' => $student_value['id'] , 'session_id' => $session_id);

                                    $ss_id_ar = $this->db->get_where('student_session',$ses_stud_id);

                                    $ss_id = $ss_id_ar->row_array();
                                }

                                ?>
                                
                                <tr>
                                    <td>Yearly</td>
                                    <td><?php echo $working_days; ?></td>
                                    <td><?php echo $ss_id['present_days']; ?></td>
                                    <td><?php echo $working_days-$ss_id['present_days']; ?></td>
                                </tr>

                            </table>
                        </td>

                    </tr>
                       
                </thead>
                    
            </table>

            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" cellpadding="10" width="100%"  style="width:100%;margin: 10px;">
                    
                <thead>
                        
                    <tr style="margin-top:0px">
                        <td style="text-align:center;background-color:#001c66;padding-top:10px;padding-bottom:10px;">
                            <h3 style="color:#fff;text-align:center;"> BEHAVIOURS PERFORMANCE </h3>
                        </td>
                        <td style="text-align:center;background-color:#001c66;padding-top:10px;padding-bottom:10px;">
                            <h3 style="color:#fff;text-align:center;"> BEHAVIOURS PERFORMANCE </h3>
                        </td>
                    </tr>

                    <tr>
                        
                        <td>
                            <img src="https://quickchart.io/chart?c={type:'pie',data:{labels:['Q1','Q2','Q3','Q4'], datasets:[{label:'Users',data:[50,60,70,180]},{label:'Revenue',data:[100,200,300,400]}]}}" style="width:300px;">
                        </td>
                        <td>
                            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" cellpadding="10" width="100%" style="width:100%;">
                                
                                <tr style="background-color:#f2f2f4;color:pink;">
                                    <th>Grade</th>
                                    <th>Grade Point</th>
                                    <th>Total Grade</th>
                                    <th>Over All</th>
                                </tr>

                                


                    <?php foreach ($exams as  $e) {
                                
                        $f = 0; $f1 = 0; $f2 = 0;

                        foreach ($subjects as $s_for_total) {

                            $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' and subject_id =  ".$s_for_total['id'];
                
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
                                                   

                        $max_total = $max_total + $f + $f1 + $f2;

                        $total_mxx_marks = $max_total;

                        //$max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];

                        $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."' Limit 1 ";
                
                        $query_max_marks = $this->db->query($q_max_marks);

                        $max_marks =  $query_max_marks->row_array();
                                  
            
                        } ?>


                                <?php //echo '<pre>';print_r($exams); ?>
                                
                                <?php $g_total_skill = 0; $max_total_skill = 0;
                            
                                    foreach ($skill_subjects as  $s1) {
                                    
                                    $subject_wise_total_skill = 0;$max_total_skill_1 = 0; $total_maxi_marks = 0;

                                        foreach ($exams as  $ex) { 
                                    ?>
                                    
                                        <?php $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."' and subject_id = '".$s1['id']."'  order by id desc Limit 1";
                
                                            $query_max_marks= $this->db->query($q_max_marks);

                                            $max_marks =  $query_max_marks->row_array();
                                                     
                                        ?>

                                        <?php $x = "SELECT id FROM exam_group_class_batch_exam_students WHERE student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

                                            $x_m = $this->db->query($x);

                                            $x_m_result =  $x_m->row_array();
                                            
                                            $exam_group_class_batch_exam_students_id = $x_m_result['id'];

                                            $y = "SELECT id FROM exam_group_class_batch_exam_subjects WHERE subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$ex['id']."'";

                                            $y_m = $this->db->query($y);

                                            $y_m_result =  $y_m->row_array();
                                            $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];

                                            $q_ob_marks = "SELECT * FROM exam_group_exam_results WHERE exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                            
                                            $ob_marks = $this->db->query($q_ob_marks);

                                            $ob_mark =  $ob_marks->row_array();
                                            
                                            if($ob_mark['attendence'] == "absent"){
                                                
                                                echo "Absent";
                                            
                                            }else{ 
                                                
                                                if(floatval($ob_mark['get_marks']) != 0 ){

                                                    // echo $ob_mark['get_marks'];
                                                            
                                                    if($template->show_evalution_with_grade == '1' || $template->full_grade_marksheet == '1' ){
                                                                  

                                                        $per_mark= $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];

                                                        foreach ($grade_data_set as  $gr) {
                                                                        
                                                            if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark ){
                                                                
                                                                echo $gr['name'];
                                                            }
                                                        } 
                                                                
                                                    }else{
                                                                     
                                                        if($template->show_evalution_with_mark == '1'){
                                                            
                                                            echo floatval($ob_mark['get_marks']).'/'.floatval($max_marks['max_marks']);
                                                        } 
                                                                    
                                                    }
                                                           

                                                }else{ ?>
                                                            
                                                    <?php echo '-';
                                                }
                                                        
                                                if(isset($ob_mark['get_marks'])){
                                                            
                                                    $max_total_skill = $max_total_skill + $max_marks['max_marks'];
                                                    $max_total_skill_1 = $max_total_skill_1 + $max_marks['max_marks'];
                                                }
                                                    

                                                $subject_wise_total_skill = floatval($ob_mark['get_marks']) + $subject_wise_total_skill;
                                                
                                            } ?>

                                    <?php } ?>

                                ?>
                                
                                <tr>

                                    <?php if($template->is_grade == 1) { ?>

                                    <td style="text-align: center;" >
                                        
                                        <?php
                                         
                                        if($max_total_skill != 0){

                                            $gr_match_value1 = ($subject_wise_total_skill / $max_total_skill_1) * 100;
                                        }
                                       
                                        foreach ($grade_data_set as  $gr) {

                                            if($gr['mark_from'] >= $gr_match_value1 && $gr['mark_upto'] <= $gr_match_value1 ){
                                                
                                                echo $gr['name'];
                                            }
                                        
                                        } ?>

                                    </td>

                                    <?php } ?>
                                    
                                    <?php $g_total_skill = $g_total_skill + $subject_wise_total_skill;
                                    
                                    if($template->full_grade_marksheet == '0'){ ?>

                                    <td style="text-align:center;"><?php echo $subject_wise_total_skill; ?></td>
                                    
                                    <?php } ?>

                                    <?php if($template->full_grade_marksheet == '0'){ ?>
                        
                                    <td style="text-align: center;"><?php echo $max_total; ?></td>
                                    
                                    <?php } ?>

                                    <td><?php echo $s1['name'] ?></td>
                                    
                                </tr>
                                   
                                <?php  } ?>

                            </table>
                        </td>
                        
                    </tr>
                       
                </thead>
                    
            </table>

            <table style="font-size:9pt" border="0" bordercolor="lightgrey" cellspacing="0" cellpadding="10" width="100%"  style="width:100%;margin: 10px;">
                
                <tr>

                    <td><input type="checbox" name=""> <span style="color:red;">DETAINED</span></td>
                    <td><input type="checbox" name=""> <span style="color: blue;">PROMOTED</span></td>
                    <td><input type="checbox" name=""> <span style="color:green;">PASSED</span></td>

                </tr>

            </table>

            <?php if($template->is_teacher_remark==1){ ?>

            <table style="font-size:9pt" border="1" bordercolor="lightgrey" cellspacing="0" cellpadding="10" width="100%"  style="width:100%;margin: 10px;margin-bottom:80px;">
                    
                <tr style="margin-top:0px">
                        <td style="text-align:center;background-color:#001c66;padding-top:10px;padding-bottom:10px;">
                            <h3 style="color:#fff;text-align:center;"> TEACHER'S ( REMARKS ) </h3>
                        </td>
                    </tr>
                    
                    <tr>
                        <td style="font-weight: bold;font-size: 9pt; text-align:center;">
                              
                            <?php $k = $mm; $per = $g_total / $k * 100;
                                
                                foreach ($grade_data_set as  $gr) {

                                    if($gr['mark_from'] >= $per && $gr['mark_upto'] <= $per ){
                                                    
                                        echo $gr['description'];
                                    
                                    }
                                } 
                            ?>
                        </td>
                                   
                </tr>

            </table>

            <?php } ?>

            <table width="100%" style="margin-top:50px; margin-bottom:25;" >
                    
                <tr>
                         v4
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                            
                        <!-- <?php if($template->left_sign != ""){ ?>
                                
                            <br> &nbsp;<br> &nbsp;<br> &nbsp;
                            
                        <?php } ?> -->

                        <?php if($g_data_set['class_teacher_signature'] != ""){ ?>

                        <img src="<?php echo base_url('uploads/marksheet/'.$g_data_set['class_teacher_signature']); ?>" height="50px" width="80">

                        <?php } ?>
                            
                        <br>

                        Class Teacher Signature
                    </td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                            
                     <!--   <?php if($template->middle_sign != "" ){ ?>
                                
                            <img src="<?php echo base_url('uploads/marksheet/'.$template->middle_sign); ?>" width="80" height="50">
                            
                        <?php } ?> -->

                        <br/>
                        Parent Signature

                    </td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                            
                        <?php if($template->right_sign != "" ){ ?>

                            <img src="<?php echo base_url('uploads/marksheet/'.$template->right_sign); ?>" width="80" height="50">
                            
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

</body>
</html>
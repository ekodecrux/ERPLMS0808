<style type="text/css">
    @media print {
        .pagebreak { page-break-before: always; } /* page-break-after works, as well */
    }
</style>
<?php
if (empty($students)) 
{
    ?>
    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div> 
    <?php
} 
else
{

    foreach ($students as $key => $student_value) {
        // code...
        ?>
        <style type="text/css">
                @page{padding: 0; margin:10px 10px 10px 10px;}
                @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width: 100%; margin: 0 auto;border:1px solid #000; "  >
            
             <table width="100%"  style="height:40%;" >
                     <tr>
                        <td>
                            <p style="color:grey;font-weight:bold;font-size:6pt" >DISE CODE:- <?php if($template->dise_code != "") echo $template->dise_code; ?></p>
                        </td>
                        <td style="text-align: center;">
                            <p style="color:grey;font-weight:bold;font-size:6pt;text-align: center;" >(<?php if($template->affiliated_title != "") echo $template->affiliated_title; ?>)</p>
                        </td>
                        <td style="text-align: right;">
                            <p style="color:grey;font-weight:bold;font-size:6pt;float: right;" >Reg No:- <?php if($template->reg_no != "") echo $template->reg_no; ?><p>
                        </td>
                    </tr>
                    
                </table>
                 <table width="100%"  >
                    <tr style="margin-top:100pt;border:1px solid lightgrey">
                        <td style="width:80px;" >
                            <?php
                                            if ($template->left_logo) {
                                                ?>
                                                
                                                     <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"  style="height:60px;width:80px;border:1px solid grey">
                                                <?php
                                            }
                                            ?>
                           
                        </td>
                        <td colspan="2" >
                            <table width="100%" style="margin-top:-10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr style="background-color:#FFF5EE;">
                                   <td style="text-align: center;">
                                        <h2 style="color:blue;text-align: center;" >
                                             <?php if($template->heading != "") echo $template->heading; ?>
                                        </h2>
                                       
                                   </td>
                                </tr>
                                  
                                <tr style="">
                                   <td style="text-align: center;">
                                        <h6 style="color:#000;text-align: center;font-size:8pt" >
                                             <?php if($template->title != "") echo $template->title; ?>
                                        </h6>
                                       
                                   </td>
                                </tr>
                                 <tr style="">
                                   <td style="text-align: center;background-color: pink">
                                        <h3 style="color:blue;text-align: center;" >
                                             ANNUAL PROGRESS REPORT : <?php echo $template->exam_name ?>
                                        </h3>
                                       
                                   </td>
                                </tr>
                            </table>
                           
                            
                            
                        </td>
                    </tr>
                </table>
                <table width="100%" style="margin-top:10px;border-top:1px solid lightgrey ;" >
                    <tr  >
                        <td style="padding-left:20px">
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Name</td>
                                   <td style="font-size: 9pt">: <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?></td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Mother's Name</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['mother_name']; ?></td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Class</td>
                                   <td style="font-size: 9pt">: <?php  echo $g_data_set['name'] ?> </td>
                               </tr>
                           </table>
                        </td>
                         <td style="padding-left:20px">
                           <table>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Roll No.</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['roll_no']; ?></td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Father Name</td>
                                   <td style="font-size: 9pt">:  <?php echo $student_value['father_name']; ?></td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Date Of Birth</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['dob'] ?></td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">FACULTY</td>
                                   <td style="font-size: 9pt">: <?php echo $student_value['section'] ?></td>
                               </tr>
                           </table>
                        </td>
                        <td>
                          <?php
                            if($template->is_photo){
                                ?>
                                  <img src="<?php echo base_url($student_value['image'])?>"  style="height:60px;width:80px;border:1px solid grey">
                                <?php

                            }
                           ?>
                          
                        </td>
                    </tr>
                   
                   
                </table>
                 <table style="font-size:9pt" border="1" bordercolor="lightgrey"  cellspacing="0" width="100%" >
                    <thead>
                        <tr style="background-color:pink">
                            <th>SUBJECT NAME</th>
                            <?php
                            $g_total = 0;
                                foreach ($exams as  $e) {
                                  
                                      
                                  
                                  ?>
                                  <th><?php echo $e['exam'] ?> <br/>
                                   
                                    <lable style="width:50px !important;display: inline-block;" > 
                                       T.
                                         &nbsp;&nbsp;&nbsp;
                                   </lable> 
                                   <lable style="width:50px !important;display: inline-block;" >O.
                                     &nbsp;&nbsp;&nbsp;
                                   <lable style="width:50px !important;display: inline-block;" >P.
                                     &nbsp;&nbsp;&nbsp;
                                        </lable>                                     
                               </th>
                                  <?php
                                }
                                 
                            ?>
                            
                            
                            <th>GRADE</th>
                            <th>
                                TOTAL
                            </th>
                        </tr>
                        <tr style="background-color: pink" >
                            <th>MARKS

                            </th>
                            <?php
                                    $max_total = 0;

                            foreach ($exams as  $e) {
                                
                                 ?>
                                    
                                        <td style="text-align: center;">

                                            <?php 
                                                   $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                                                    $query_max_marks= $this->db->query($q_max_marks);

                                                    $max_marks =  $query_max_marks->row_array();
                                                    $max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                                    ?>

                                                     <lable style="text-align: left;" >
                                                            
                                                           <?php 
                                                                 echo floatval($max_marks['max_marks']);

                                                                 ?>
                                                                     &nbsp;&nbsp;&nbsp; 
                                                                     
                                                                     
                                                       </lable>
                                                        <lable style="text-align: left;" >
                                                            
                                                           <?php 
                                                            if(floatval($max_marks['practical_marks']) != 0 ){

                                                                 echo floatval($max_marks['practical_marks']);
                                                            }
                                                                

                                                                 ?>
                                                                     &nbsp;&nbsp;&nbsp;
                                                                     
                                                       </lable>

                                                        <lable style="text-align: left;" >
                                                            
                                                           <?php 
                                                                if( floatval($max_marks['project_marks']) != 0){
                                                                    
                                                                 echo floatval($max_marks['project_marks']);


                                                                }

                                                                 ?>
                                                                     &nbsp;&nbsp;&nbsp;  
                                                                     
                                                       </lable>


                                            
                                        </td>
                                       
                                       
                                    
                                 <?php
                             } 
                        ?>
                            <td></td>
                            <td> &nbsp;&nbsp;&nbsp;<?php echo $max_total; ?></td>
                        </tr>
                        <?php
                            $g_total = 0;
                            foreach ($subjects as  $s) {
                            $subject_wise_total = 0;

                                 ?>
                                 <tr >
                                     <th>
                                        <?php echo $s['name'] ?>
                                     </th>
                                     <?php
                                        foreach ($exams as  $ex) {
                                            ?>
                                                <td style="text-align: center;">
                                                    <?php


                                                    $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$ex['id']."' ";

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
                                                    if($ob_mark['attendence'] == "absent"){
                                                        echo "Absent";
                                                    }
                                                    else{ 
                                                    
                                                        ?>
                                                      
                                                         <lable style="text-align: left;float: left;width:50px !important;display: inline-block;" >
                                                             
                                                           <?php 
                                                            if(floatval($ob_mark['get_marks']) != 0 ){

                                                                echo floatval($ob_mark['get_marks']);
                                                            }
                                                                

                                                                 ?>
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                 
                                                       </lable> 
                                                       <lable style="width:50px !important;display: inline-block;" >  <?php
                                                       if(floatval($ob_mark['practical_marks']) != 0 ){

                                                             echo floatval($ob_mark['practical_marks']);
                                                       }
                                                        ?>
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                           
                                                       </lable>
                                                       <lable style="width:50px !important;display: inline-block;" >  
                                                           <?php 
                                                            if($ob_mark['project_marks'] != NUll  && floatval($ob_mark['project_marks'] ) != 0 ){

                                                                $p_mark = $ob_mark['project_marks'];
                                                              echo floatval($ob_mark['project_marks']);
                                                            ?>
                                                            <?php
                                                            }
                                                            else{
                                                                $p_mark = 0;
                                                                echo "";
                                                            }
                                                        
                                                            ?>
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                                       </lable>

                                                         
                                                            <?php
                                                    }

                                                    $subject_wise_total = floatval($ob_mark['get_marks']) + $subject_wise_total + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);

                                                    
                                                    ?>
                                                    
                                                </td>

                                            <?php
                                        } 
                                     ?>
                                     <td style="text-align: center;" >
                                         <?php
                                         $gr_match_value = $subject_wise_total / (count($exams));

                                            foreach ($grade_data_set as  $gr) {
                                                 if($gr['mark_from'] >= $gr_match_value && $gr['mark_upto'] <= $gr_match_value ){
                                                    echo $gr['name'];
                                                 }
                                             } 
                                         ?>
                                     </td>
                                     <td style="text-align:center;" > <?php 
                                     $g_total = $g_total + $subject_wise_total;
                                     if($subject_wise_total != 0){
                                        echo $subject_wise_total;

                                     }

                                      ?></td>
                                 </tr>
                                   
                                 <?php
                             } 
                        ?>
                        
                        <tr style="background-color: pink" >

                            <th>
                                GRAND TOTAL
                            </th>
                            
                                
                            <?php
                                  foreach ($exams as  $exa) {
                                      $sub_wise_total = 0 ;
                                            $sub_wise_prec_total = 0;
                                            $sub_wise_proj_total = 0;
                                         foreach ($subjects as  $sub) {
                                          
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
                                                        $sub_wise_total = $sub_wise_total + $ob_mark['get_marks'];

                                                        $sub_wise_prec_total = $sub_wise_prec_total + $ob_mark['practical_marks'];

                                                        $sub_wise_proj_total = $sub_wise_proj_total + $ob_mark['project_marks'];


                                                    }
                                         }
                                 ?>
                                    
                                        <td style="text-align: center;">
                                                <lable>
                                            <?php 
                                              echo floatval($sub_wise_total);
                                                        ?>
                                                                   &nbsp;&nbsp;&nbsp;
                                                                   
                                                                   
                                                                    </lable>
                                                        <lable style="margin-left:10" > <?php
                                                        if(floatval($sub_wise_prec_total) != 0){
                                                            echo floatval($sub_wise_prec_total);   
                                                        } 
                                                             ?>
                                                                   &nbsp;&nbsp;
                                                            
                                                        </lable>
                                                        <lable style="margin-left:10" > <?php 
                                                            if(floatval($sub_wise_proj_total) != 0){
                                                                
                                                                echo floatval($sub_wise_proj_total);

                                                            }
                                                             ?>
                                                                   &nbsp;&nbsp;
                                                            
                                                        </lable>

                                        </td>
                                      
                                    
                                 <?php
                             } 

                            ?>
                             <td></td>
                                       <td style="text-align:center;">
                                           <?php echo $g_total; ?> / <?php echo $max_total * count($subjects); ?>
                                       </td>
                        </tr>
                        <?php
                            $g_total_skill = 0;
                            foreach ($skill_subjects as  $s1) {
                            $subject_wise_total_skill = 0;

                                 ?>
                                 <tr >
                                     <th>
                                        <?php echo $s1['name'] ?>
                                     </th>
                                     <?php
                                        foreach ($exams as  $ex) {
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
                                                            echo floatval($ob_mark['get_marks']);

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
                                     <td style="text-align: center;" >
                                         <?php
                                         $gr_match_value1 = $subject_wise_total_skill / count($exams); 
                                            foreach ($grade_data_set as  $gr) {

                                                 if($gr['mark_from'] >= $gr_match_value1 && $gr['mark_upto'] <= $gr_match_value1 ){
                                                    echo $gr['name'];
                                                 }
                                             } 
                                         ?>
                                     </td>
                                     <td style="text-align:center;" > <?php 
                                      $g_total_skill = $g_total_skill + $subject_wise_total_skill;
                                     echo $subject_wise_total_skill;
                                      ?></td>
                                 </tr>
                                   
                                 <?php
                             } 
                        ?>
                        <?php
                        if(!empty($skill_subjects)){
                         ?>
                        
                        <tr style="background-color: pink" >

                            <th>
                                GRAND TOTAL
                            </th>
                            
                                
                            <?php
                                  foreach ($exams as  $exa) {
                                      $sub_wise_total_skill = 0 ;
                                         foreach ($skill_subjects as  $sub) {
                                          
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
                                              echo floatval($sub_wise_total_skill);
                                                        ?>
                                                        <lable style="margin-left:10" > <?php //echo floatval($sub_wise_prec_total_skill) ?>
                                                            
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                            
                                                        </lable>

                                        </td>
                                      
                                    
                                 <?php
                             } 

                            ?>
                             <td></td>
                                       <td style="text-align:center;">
                                           <?php echo $g_total_skill; ?>
                                       </td>
                        </tr>
                        <?php
                        }
                         ?>
                    </thead>
                    
                </table>
                 <table width="100%" style="margin-top:10px;border-top:1px solid lightgrey ;" >
                    <tr  >
                        <td >
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:80px">Result</td>
                                   <td style="font-size: 9pt">: 
                                     <?php

                                        $sub = count($subjects);
                                        $k = $sub * $max_total;
                                        $per = $g_total / $k * 100;
                                        
                                        if( $per > 60 ){
                                            echo "First Division Pass";
                                         
                                        }
                                        elseif (59.99 < $per && $per > 45) {
                                            echo "Second Division Pass";
                                        }
                                        elseif (44.99 <  $per && $per > 33) {
                                            echo "Third Division Pass";
                                           
                                        }
                                        elseif( $per < 33){
                                            echo "Fail";
                                        }
                                        ?>
                                   </td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:80">Attendance</td>
                                   <td style="font-size: 9pt">: -</td>
                               </tr>
                             
                           </table>
                        </td>

                         <td  >
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:120px">No. of Students</td>
                                   <td style="font-size: 9pt">: <?php echo count($students); ?> </td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:90px">Percentage</td>
                                   <td style="font-size: 9pt">:  
                                    <?php
                                        
                                        echo number_format($per, 2, '.', '')."%";  
                                     ?>
                                    </td>
                               </tr>
                             
                           </table>
                        </td>

                         <td style="padding-left:10px" >
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:120px"> Rank in Class </td>
                                   <td style="font-size: 9pt">: 22</td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:120px">Over All Grade</td>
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
                 <?php 
                            $g_total = 0;
                        ?>
                 <table width="100%" style="margin-top:10px;" >
                    <tr  >
                       
                        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;" >
                            <?php
                                if($template->left_sign != ""){
                                    ?>
                                     <img src="<?php echo base_url('uploads/marksheet/' . $template->left_sign); ?>" width="80" height="50">
                                    <?php
                                }
                             ?>
                            
                        <br/>
                        CLass Teacher Signature</td>
                        <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                              <?php
                                if($template->middle_sign != "" ){
                                    ?>
                                     <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>" width="80" height="50">
                                    <?php
                                }
                             ?>
                        <br/>
                        Exam Incharge Signature</td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px;text-align: center;">
                         <?php
                                if($template->right_sign != "" ){
                                    ?>

                                     <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>" width="80" height="50">
                                    <?php
                                }
                             ?>
                        <br/>
                    Principal Signature</td>
                           
                       
                    </tr>
                   
                   
                </table>
            </div>
    <pagebreak />

        <?php
    }
    ?>
    <?php

}
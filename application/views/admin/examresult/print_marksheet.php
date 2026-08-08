<style type="text/css">
    @media print {
        .pagebreak { page-break-before: always; } /* page-break-after works, as well */
    }
</style>

<?php if (empty($students)) { ?>

    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div> 

<?php } else{

    foreach ($students as $key => $student_value) {

?>
        <style type="text/css">
                @page{padding: 0; margin:20px 40px 20px 40px; background-color:#FFF5EE }
                @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width: 100%; margin: 0 auto;border:1px solid #011d66;  "  >
            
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

                                        <h2 style="<?php if($template->school_font_color != "") echo 'color:'.$template->school_font_color.' !important'; else echo 'color: #812b2a !important' ?>;text-align: center;font-size:30px;" >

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
                                
                                <?php if($template->is_admission_no == '1'){ ?>
                                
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
                             <?php
                                                if($template->exam_session == "1"){
                                                    ?>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:150px">Session:</td>
                                   <td style="font-size: 9pt">: 
                                    <?php
                                  

                                     $q = "select * from sessions where id = '$session_id' ";
                                     $xx = $this->db->query($q);
                                     $xxx = $xx->row_array();
                                    ?>
                                        <?php  echo $xxx['session']; ?>
                                                   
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
                
                 <table style="font-size:9pt" border="1" bordercolor="lightgrey"  cellspacing="0" width="100%"  style="width:100%;">
                    <thead>
                        <tr style="background-color:pink">
                            <th <?php if($template->full_grade_marksheet == '1') { ?>  style="width:37%" <?php } ?> <?php if($template->is_grade == 0) echo 'style="width:41%"'; ?>   ><br>&nbsp;<br/>SUBJECT NAME<br>&nbsp;</th>
                                
                                <?php $g_total = 0; $max_total = 0;

                                foreach ($exams as  $e) {
                                  
                                    $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                                    $query_max_marks= $this->db->query($q_max_marks);

                                    $max_marks =  $query_max_marks->row_array();
                                                  
                                ?>
                                <th <?php if($template->is_grade == 0) echo 'style="width:14%"'; ?>  style="width: 12%"><?php echo $e['exam'] ?> <br/><br/>
                                    
                                    <lable style="width:50px !important;display: inline-block;" > 
                                       TH.
                                    </lable> 
                                    
                                    <?php if( floatval($max_marks['practical_marks']) != 0){ ?>
                                        
                                        <lable style="width:50px !important;display: inline-block;" >O.
                                    
                                    <?php } ?> 

                                    <?php if( floatval($max_marks['project_marks']) != 0){ ?>

                                        <lable style="width:50px !important;display: inline-block;" >INT.</lable> 
                                    
                                    <?php } ?> 
                                                                       
                               </th>
                                
                                <?php } ?>
                            
                            <?php
                                if($template->full_grade_marksheet == '0'){
                                    ?>
                                        <th style="width: 11%">
                                TOTAL
                            </th>
                                    <?php
                                } 
                            ?>
                          
                            
                           
                            <?php
                                if($template->is_grade == '1'){
                                    ?>
                                        <th style="width: 8%">GRADE</th>

                                    <?php
                                } 
                            ?>
                          
                        </tr>
                        <?php 
                            if($template->full_grade_marksheet == '0'){
                                ?>
                                                        <tr style="background-color: pink" >
                            <th  style="padding-bottom: 7px; padding-top: 7px; text-align: center;">
                                MARKS

                            </th>


                            <?php
                        }


                            foreach ($exams as  $e) {
                                
                                 $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
            
                                                    $query_max_marks= $this->db->query($q_max_marks);

                                                    $max_marks =  $query_max_marks->row_array();
                                                     $max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                                
                            if($template->full_grade_marksheet == '0'){
                                
                                 ?>
                                    
                                        <td style="text-align: center;">

                                          

                                                     <lable style="text-align: left;" >
                                                            
                                                           <?php 
                                                                 echo floatval($max_marks['max_marks']);

                                                                 ?>
                                                                     
                                                                     
                                                       </lable>
                                                        <lable style="text-align: left;" >
                                                            
                                                           <?php 
                                                            if(floatval($max_marks['practical_marks']) != 0 ){

                                                                 echo floatval($max_marks['practical_marks']);
                                                            }
                                                                

                                                                 ?>
                                                       </lable>

                                                        <lable style="text-align: left;" >
                                                            
                                                           <?php 
                                                                if( floatval($max_marks['project_marks']) != 0){
                                                                    
                                                                 echo floatval($max_marks['project_marks']);


                                                                }

                                                                 ?>
                                                                     
                                                                     
                                                       </lable>


                                            
                                        </td>
                                       
                                       
                                    
                                 <?php
                             }  }
                        ?>
                        <?php
                                if($template->full_grade_marksheet == '0'){
                                    ?>
                                        <td style="text-align: center;"><?php echo $max_total; ?></td>
                                    <?php
                                } 

                                 if($template->full_grade_marksheet == '0'){
                                    ?>
                            ?>
                          
                               
                            <?php
                                if($template->is_grade == '1'){
                                    ?>
                                    <td style="text-align: center;"> - </td>


                                    <?php
                                } 
                            ?>
                        </tr>
                                <?php
                            }
                        ?>

                        <?php
                            $g_total = 0;
                            $mm = 0;
                            foreach ($subjects as  $s) {
                            $subject_wise_total = 0;

                                 ?>
                                 <tr >
                                     <th style="padding-bottom: 7px; padding-top: 7px;">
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

                                                    ?>


                                                     <?php 
                                                   $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$ex["id"]."'  Limit 1";
            
                                                    $query_max_marks= $this->db->query($q_max_marks);

                                                    $max_marks =  $query_max_marks->row_array();
                                                     $mm = $max_marks['max_marks'] + $mm + $max_marks['theory_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                                    ?>


                                                    <?php
                                                    if($ob_mark['attendence'] == "absent"){
                                                        echo "Absent";
                                                    }
                                                    else{ 
                                                    
                                                        ?>
                                                      
                                                         <lable style="text-align: left;float: left;width:50px !important;display: inline-block;" >
                                                             
                                                           <?php 

                                                            if($template->full_grade_marksheet == '1'){

                                                                 $per_mark = $ob_mark['get_marks'] * 100 / $max_marks['max_marks'];
                                                                foreach ($grade_data_set as  $gr) {
                                                                         if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                            echo $gr['name'];
                                                                         }
                                                                        } 



                                                            }
                                                            else{


                                                                if(floatval($ob_mark['get_marks']) != 0 ){

                                                                    echo floatval($ob_mark['get_marks']);
                                                                }

                                                            }  

                                                                 ?>
                                                              
                                                       </lable> 
                                                       <lable style="width:50px !important;display: inline-block;" >  <?php
                                                       if(floatval($ob_mark['practical_marks']) != 0 ){

                                                             if($template->full_grade_marksheet == '1'){

                                                                 $per_mark = $ob_mark['practical_marks'] * 100 / $max_marks['practical_marks'];
                                                                foreach ($grade_data_set as  $gr) {
                                                                         if($gr['mark_from'] >= $per_mark && $gr['mark_upto'] <= $per_mark){
                                                                            echo $gr['name'];
                                                                         }
                                                                        } 



                                                            }
                                                            else{

                                                             echo floatval($ob_mark['practical_marks']);
                                                         }
                                                       }
                                                        ?>
                                                               
                                                       </lable>
                                                        
                                                    <?php

                                                    if( floatval($ob_mark['project_marks']) != 0){

                                                        ?>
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
                                                              echo floatval($ob_mark['project_marks']);
                                                            }
                                                            ?>
                                                            <?php
                                                            }
                                                            else{
                                                                $p_mark = 0;
                                                                echo "";
                                                            }

                                                        
                                                            ?>
                                                               

                                                       </lable>
                                                        <?php
                                                    } 
                                                    ?>
                                                      

                                                         
                                                            <?php
                                                    }

                                                    $subject_wise_total = floatval($ob_mark['get_marks']) + $subject_wise_total + floatval($ob_mark['practical_marks']) + floatval($ob_mark['project_marks']);

                                                    
                                                    ?>
                                                    
                                                </td>

                                            <?php
                                        } 
                                     ?>
                                     <?php
                                      $g_total = $g_total + $subject_wise_total;
                                          if($template->full_grade_marksheet == '0'){
                                            ?>
                                             <td style="text-align:center;" > <?php 
                                    
                                     if($subject_wise_total != 0){

                                       

                                        echo $subject_wise_total;
                                        

                                     }

                                      ?></td>
                                            <?php
                                          } 
                                     ?>
                                      
                                      <?php
                                          if($template->is_grade == '1'){
                                            ?>
                                             <td style="text-align: center;" >
                                         <?php
                                        
             
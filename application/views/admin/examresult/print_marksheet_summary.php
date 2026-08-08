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

    foreach ($students as $key => $student_value) { ?>

        <style type="text/css">
                @page{padding: 0; margin:10px 10px 10px 10px;}
                @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width: 100%; margin: 0 auto; "  >
            <table width="100%"  border="1"  style="margin-top:10px;border-collapse: collapse;text-align: center;" >
                <tr>
                    <th >
                        STUDENT NAME
                    </th>
                    <th >
                        Subject
                    </th>
                    <?php
                    $max_total = 0;

                        foreach ($exams as  $value) {
                             ?>
                                <th >
                                    <h5 style="height:900px;"><?php echo $value['exam'] ?>
                                    </h5>
                        
                                    <table border="1" style="border-collapse: collapse;" >
                                        <thead>
                                             
                                            <tr>
                                                 <?php 
                                                   $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$value["id"]."'  Limit 1";
            
                                                    $query_max_marks= $this->db->query($q_max_marks);

                                                    $max_marks =  $query_max_marks->row_array();
                                                    $max_total = $max_total + $max_marks['max_marks'] + $max_marks['practical_marks'] + $max_marks['project_marks'];
                                                    ?>

                                                    <td>
                                                        T
                                                        <lable style="text-align: left;" >
                                                            
                                                           <?php 
                                                                 echo floatval($max_marks['max_marks']);

                                                                 ?>
                                                                     
                                                                     
                                                       </lable>
                                                    </td>
                                                    <td>

                                                        O
                                                         <lable style="text-align: left;" >
                                                            
                                                           <?php 
                                                            if(floatval($max_marks['practical_marks']) != 0 ){

                                                                 echo floatval($max_marks['practical_marks']);
                                                            }
                                                                

                                                                 ?>
                                                                     
                                                       </lable>
                                                    </td>
                                                     <?php
                                                        if( floatval($max_marks['project_marks']) != 0){
                                                                    
                                                                 ?>
                                                                  <td>
                                                                    P
                                                                    <lable style="text-align: left;" >
                                                            
                                                                   <?php 
                                                                         echo floatval($max_marks['project_marks']);
                                                                         ?>
                                                                     
                                                                   </lable>
                                                                   </td>
                                                                             <?php


                                                                            }
                                                      ?>
                                                      

                                                      
                                               
                                                <td >
                                                    Total
                                                    <label>
                                                        <?php echo $max_marks['max_marks']+$max_marks['project_marks'] + $max_marks['practical_marks']; ?>
                                                    </label>
                                                </td>
                                       
                                            </tr>
                                        </thead>
                                    </table>
                       
                                </th>
                             <?php
                         } 
                    ?>
                    <th>
                        Grand Total
                    </th>
                    <th>
                        Result
                    </th>
                </tr>
                <tr>
                    <td>
                        <table border="0" style="text-align:left;" >
                            <tr>
                                <td>
                                    S.R NO.    &nbsp; <span style="color:blue" >
                                        <!--<?php echo $key+1 ?>-->
                                            <?php echo $student_value['admission_no']; ?>
                                        </span> 
                                </td>
                                <td>
                                     &nbsp;&nbsp;&nbsp; D.O.B    &nbsp; <span  style="color:blue" ><?php echo $student_value['dob'] ?></span> 
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Name Of Student
                                </td>
                                <td  style="color:blue">
                                    &nbsp;&nbsp;&nbsp;
                                    <?php echo $student_value['firstname'].$student_value['lastname'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Father's Name
                                </td>
                                <td  style="color:blue">
                                    &nbsp;&nbsp;
                                    <?php echo $student_value['father_name']?>
                                </td>
                            </tr>
                             <tr>
                                <td >
                                    Mother's Name
                                </td>
                                <td  style="color:blue">
                                    &nbsp;&nbsp;
                                    <?php echo $student_value['mother_name'] ?>
                                </td>
                            </tr>

                             <tr>
                                <td>
                                    Class
                                </td>
                                <td  style="color:blue" > 
                                    &nbsp;&nbsp;
                                     <?php  echo $g_data_set['name'] ?> 
                                </td>
                            </tr>

                        </table>
                        
                    </td>
                    <td>
                        <table style="text-align:left;border-collapse: collapse;" border="1">
                            <?php
                                foreach ($subjects as $s1) {
                                     ?>
                                     <tr>
                                         <td style="padding:10px 4px 4px 4px;height:30px;"><?php echo $s1['name'] ?></td>
                                     </tr>
                                     <?php
                                 } 
                            ?>
                             <?php
                                foreach ($skill_subjects as $s) {
                                     ?>
                                     <tr>
                                         <td style="padding:1px 4px 1px 4px;height:30px;" ><?php echo $s['name'] ?></td>
                                     </tr>
                                     <?php
                                 } 
                            ?>
                        </table>
                    </td>
                    <?php
                            $g_total = 0;
                         foreach ($exams as  $e) {

                           ?>
                            <td>
                                <table style="text-align:left;border-collapse: collapse;" border="1"> 
                                    <?php
                                        foreach ($subjects as $s1) {
                                               $x = "SELECT id from exam_group_class_batch_exam_students where student_id = '".$student_value['id']."' and exam_group_class_batch_exam_id  =  '".$e['id']."' ";

                                                    $x_m= $this->db->query($x);

                                                    $x_m_result =  $x_m->row_array();
                                                    $exam_group_class_batch_exam_students_id = $x_m_result['id'];



                                                    $y = "SELECT id from exam_group_class_batch_exam_subjects where subject_id = '".$s1['id']."' and exam_group_class_batch_exams_id = '".$e['id']."'";

                                                    $y_m= $this->db->query($y);

                                                    $y_m_result =  $y_m->row_array();
                                                    $exam_group_class_batch_exam_subjects_id = $y_m_result['id'];



                                                    $q_ob_marks = "SELECT * from exam_group_exam_results where exam_group_class_batch_exam_student_id = '$exam_group_class_batch_exam_students_id' and exam_group_class_batch_exam_subject_id = '$exam_group_class_batch_exam_subjects_id' ";
                                                    $ob_marks= $this->db->query($q_ob_marks);
                                                    $ob_mark =  $ob_marks->row_array();

                                             ?>
                                             <tr>
                                                 <td style="padding:10px 4px 4px 4px;border:1px solid black;height:30px;">
                                                    <lable style="border-right:1px solid;width:40px; ">
                                                         <?php
                                                        if(floatval($ob_mark['get_marks']) != 0 ){

                                                            if($ob_mark['get_marks'] > 10){

                                                                echo floatval($ob_mark['get_marks']);
                                                            }
                                                            else{
                                                                echo floatval($ob_mark['get_marks']);
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                            }  
                                                            else{
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                     ?>
                                                    </lable>
                                                    <lable style="border-right:1px solid;width:40px; ">
                                                          <?php
                                                                if(floatval($ob_mark['practical_marks']) != 0 ){

                                                             if($ob_mark['practical_marks'] > 10){

                                                                echo floatval($ob_mark['practical_marks']);
                                                            }
                                                            else{
                                                                 echo floatval($ob_mark['practical_marks']);
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                       }
                                                        else{
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                     
                                                        ?>
                                                        
                                                    </lable>&nbsp;

                                                    <?php 
                                                           $q_max_marks = "SELECT * FROM `exam_group_class_batch_exam_subjects` WHERE `exam_group_class_batch_exams_id` = '".$e["id"]."'  Limit 1";
                    
                                                            $query_max_marks= $this->db->query($q_max_marks);

                                                            $max_marks =  $query_max_marks->row_array();
                                                         
                                                            ?>

                                                    <?php
                                                        if($max_marks['project_marks'] != 0 ){
                                                            ?>
                                                             <lable style="border-right:1px solid; ">
                                                        
                                                          <?php
                                                            if(floatval($ob_mark['project_marks']) != 0 ){

                                                                if($ob_mark['project_marks'] > 10){

                                                                echo floatval($ob_mark['project_marks']);
                                                            }
                                                            else{
                                                                echo floatval($ob_mark['project_marks']);
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                            }
                                                             else{
                                                                ?>
                                                                &nbsp;
                                                                &nbsp;
                                                                <?php
                                                            }
                                                     ?>
                                                        
                                                    </lable>&nbsp;
                                                            <?php

                                                        }
                                                        else{
                                                            ?>
                                                            &nbsp;
                                                                &nbsp;
                                                            <?php
                                                        }
                                                     ?>
                                                    
                                                    <label style="border-right:1px solid;width:100px; ">
                                                         <?php
                                                                    $t = $ob_mark['get_marks'] + $ob_mark['practical_marks']+$ob_mark['project_marks'];
                                                                ?>
                                                                <?php if($t != 0) { echo $t; }else { ?> &nbsp;
                                                                &nbsp; &nbsp;
                                                                &nbsp;&nbsp;
                                                                &nbsp; <?php }  ?>
                                                                <?php $g_total = $g_total + $t; ?>
                                                    </label>

                                                    
                                                 </td>

                                             </tr>
                                             <?php
                                        } 
                                    ?>
                                    <?php
                                        foreach ($skill_subjects as $s) {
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

                                             ?>
                                              <tr>
                                                <td style="padding:10px 4px 4px 4px;border:1px solid black;height:30px;">
                                                    <lable style="border-right:1px solid;width:40px; ">

                                                          <?php
                                                            if(floatval($ob_mark['get_marks']) != 0 ){

                                                                if($ob_mark['get_marks'] > 10){

                                                                echo floatval($ob_mark['get_marks']);
                                                            }
                                                            else{
                                                                echo floatval($ob_mark['get_marks']);
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                            }
                                                            else
                                                            {
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                        ?>
                                                        
                                                    </lable>&nbsp;&nbsp;
                                                    <lable style="border-right:1px solid;width:40px; ">

                                                          <?php
                                                            if(floatval($ob_mark['practical_marks']) != 0 ){

                                                                if($ob_mark['practical_marks'] > 10){

                                                                echo floatval($ob_mark['practical_marks']);
                                                            }
                                                            else{
                                                                echo floatval($ob_mark['practical_marks']);
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                            }
                                                            else
                                                            {
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                        ?>
                                                        
                                                    </lable>&nbsp;&nbsp;
                                                    <lable style="border-right:1px solid;width:40px; ">

                                                          <?php
                                                            if(floatval($ob_mark['project_marks']) != 0 ){

                                                                if($ob_mark['project_marks'] > 10){

                                                                echo floatval($ob_mark['project_marks']);
                                                            }
                                                            else{
                                                                echo floatval($ob_mark['project_marks']);
                                                                ?>
                                                                &nbsp;
                                                                <?php
                                                            }
                                                            }
                                                            else
                                                            {
                                                                ?>
                                                                &nbsp;
                                                                &nbsp;
                                                                <?php
                                                            }
                                                        ?>
                                                        
                                                    </lable>&nbsp;
                                                    <label style="border-right:1px solid;width:40px; " >
                                                        <?php
                                                                    $t = $ob_mark['get_marks'] + $ob_mark['practical_marks']+$ob_mark['project_marks'];
                                                                ?>
                                                                <?php if($t != 0) { echo $t; }  ?>
                                                    </label>
                                                </td>

                                             </tr>
                                             <?php
                                        } 
                                    ?>
                                </table>
                            </td>

                           <?php 
                         } 
                    ?>
                    <td>
                        <?php echo $g_total; ?> / <?php echo $max_total * count($subjects); ?>
                        
                    </td>
                    <td>
                         <?php

                                        $sub = count($subjects);
                                        $k = $sub * $max_total;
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
                                        <br/>
                                        <br/>
                                         <?php
                                        
                                        echo number_format($per, 2, '.', '')."%";  
                                     ?>
                                     <br/>
                                     <br/>
                         <?php


                                            foreach ($grade_data_set as  $gr) {

                                                 if($gr['mark_from'] >= $per && $gr['mark_upto'] <= $per ){
                                                    echo $gr['name'];
                                                 }
                                             } 

                                         ?>
                                         <br/><br/>
                                         
                    </td>

                </tr>
            </table>
            
        </div>
        <?php
            if((($key+1) % 2) == 0){
                ?>
                <pagebreak />

                <?php
            }
         ?>

        <?php
    }
    ?>
    <?php

}
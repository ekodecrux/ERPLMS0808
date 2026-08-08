<style type="text/css">
    @media print {
        .pagebreak { page-break-before: always; } /* page-break-after works, as well */
    }
</style>
<?php
if (empty($marksheet)) 
{
    ?>
    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div> 
    <?php
} 
{


    if ($marksheet['exam_connection'] == 0) {
        $i = 0 ;
        foreach ($marksheet['students'] as $student_key => $student_value) {
            $i++;

            $percentage_total = 0;
            ?>
            <style type="text/css">
                @page{padding: 0; margin:0;}
                @media print {body {-webkit-print-color-adjust: exact;}}
               .even-margin{
                margin-top: 20px !important;
               }
            </style>
            <div style="width: 100%; margin: 0 auto;border:2px solid #000; "  <?php if($i % 2 ==0) echo "class='even-margin'" ?>>
                <?php
                if ($template->background_img != "") {
                    ?> 
                    <img src="<?php echo base_url('uploads/marksheet/' . $template->background_img); ?>" class="tcmybg" width="100%" height="100%" />
                    <?php
                }
                ?>
                <table width="100%" style="" >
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
                                             <?php if($template->address != "") echo $template->address; ?>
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
                                   <td style="font-size: 9pt">:  <?php  print_r($exam_connection_list); $exam_connection_list[0]['exam_sheet_name'] ?> </td>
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
                            <img src="https://media.istockphoto.com/vectors/education-symbol-design-template-pencil-and-book-icon-stylized-vector-id1171617683?k=20&m=1171617683&s=612x612&w=0&h=E2wEAH0mQ2j-MT_i0sHj_6OUWoJKlD-3Pt7_Y8WhzD0="  style="height:60px;width:80px;border:1px solid grey">
                        </td>
                    </tr>
                   
                   
                </table>
                <table style="font-size:9pt" border="1" bordercolor="lightgrey"  cellspacing="0" width="100%" >
                    <thead>
                        <tr style="background-color:pink">
                            <th>SUBJECT NAME</th>
                            <?php
                            $exam_array=array();
                            $g_total = 0;
                                foreach ($exams as  $value) {
                                  
                                        $exam = $this->examgroup_model->getExamByID($value['exam_group_class_batch_exams_id']);
                                        $data['exam'] = $exam;
                                       
                                        array_push($exam_array,$exam->id);
                                  
                                  ?>
                                  <th><?php echo $exam->exam ?> <br/> <h6>TH. <span style="margin-left:10px" >PR.</span></h6>  </th>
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
                            foreach ($exams as  $e) {
                                  $exam = $this->examgroup_model->getExamByID($e['exam_group_class_batch_exams_id']);
                                 ?>
                                    
                                        <td>

                                            <?php echo "20"; ?>
                                        </td>
                                       
                                    
                                 <?php
                             } 
                        ?>
                            
                        </tr>
                        <?php
                                        
                            foreach ($exam_subjects as  $sub) {
                               // echo $student_value['id'];
                                
                               
                                 ?>
                                    <tr>
                                        <th>
                                            <?php echo $sub->subject_name ?>
                                        </th>
                                        <?php
                                            $exams_total_subject_marks = 0;
                                           
                                            foreach ($exam_array as  $value) {
                                                 $exam_r = $this->examgroup_model->get_stud_marks($student_value['student_id'],$sub->id,$value);
                                                 
                                             ?>
                                              <td>
                                                <?php $exams_total_subject_marks =  $exams_total_subject_marks + $exam_r[0]['get_marks'] ?>
                                                <?php 
                                                if($exam_r[0]['attendence'] == "absent"){
                                                    echo "Absent";
                                                }
                                                else{
                                                    echo $exam_r[0]['get_marks'];
                                                }

                                                ?>
                                            </td>
                                             <?php    
                                             } 
                                        ?>
                                            <td>
                                                <?php 
                                                        $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
                                                       
                                                        foreach ($exam_grades as $g) {
                                                            if($g->mark_from <= 
                                                                $exams_total_subject_marks  && $exams_total_subject_marks <= $g->mark_upto){

                                                                echo $g->name;
                                                                break;
                                                            }
                                                            
                                                        }
                                                ?>
                                            </td>
                                            <td>
                                                <?php $g_total = $exams_total_subject_marks + $g_total ?>
                                                <?php echo $exams_total_subject_marks; ?>
                                            </td>

                                    </tr>
                                 <?php
                             } 
                        ?>
                       
                        <tr style="background-color: pink" >

                            <th>
                                GRAND TOTAL
                            </th>
                            
                                <?php
                                    foreach ($exam_array as  $value) {
                                        $total = 0;
                                        foreach ($exam_subjects as  $sub) {
                                              $exam_r = $this->examgroup_model->get_stud_marks($student_value['student_id'],$sub->id,$value);
                                            $total = $exam_r[0]['get_marks'] +  $total;   
                                        }
                                        ?>
                                        <td>
                                            <?php  echo $total;  ?>
                                        </td>
                                        <?php
                                    }
                                ?>
                                <td>
                                    
                                </td>
                                <td>
                                    <?php echo $g_total; ?>
                                </td>
                        </tr>
                    </thead>
                     <?php 
                            unset($exam_array);
                        ?>
                </table>
                 <table width="100%" style="margin-top:10px;border-top:1px solid lightgrey ;" >
                    <tr  >
                        <td >
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:80px">Result</td>
                                   <td style="font-size: 9pt">: <?php
                                     if ($g_total >= 60) {
                                                echo $this->lang->line('first');
                                            } elseif ($g_total >= 50 && $g_total < 60) {
                                                echo $this->lang->line('second');
                                            } elseif ($g_total >= 0 && $g_total < 50) {
                                                echo $this->lang->line('third');
                                            } else {
                                                
                                            }
                                            ?> Class</td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:80">Attendance</td>
                                   <td style="font-size: 9pt">: 100 out of 90</td>
                               </tr>
                             
                           </table>
                        </td>

                         <td  >
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:120px">No. of Students</td>
                                   <td style="font-size: 9pt">: 22</td>
                               </tr>
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:90px">Percentage</td>
                                   <td style="font-size: 9pt">:  <?php
                                                        echo number_format((($g_total * 100) / 40), 2, '.', '');
                                                        $percentage_total = (($g_total * 100) / 40);
                                                        ?> </td>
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
                                   <td style="font-size: 9pt">: A </td>
                               </tr>
                             
                           </table>
                        </td>

                        <td style="padding-left:10px">
                           <table>
                             
                               <tr >
                                   <td style="font-weight: bold;font-size: 9pt;width:90px">Result Date</td>
                                   <td style="font-size: 9pt">: <?php  echo date('Y-m-d') ?></td>
                               </tr>
                             
                           </table>
                        </td>
                         
                   
                    </tr>
                   
                   
                </table>
                 <table width="100%" style="margin-top:10px;border-top:1px solid lightgrey ;" >
                    <tr  >
                       
                        <td style="font-weight: bold;font-size: 9pt;width:80px">
                            <?php
                                if($template->left_logo != ""){
                                    ?>
                                     <img src="<?php echo base_url() . $template->left_logo ?>" width="80" height="50">
                                    <?php
                                }
                             ?>
                            
                        <br/>
                        CLass Teacher Signature</td>
                        <td style="font-weight: bold;font-size: 9pt;width:80px">
                              <?php
                                if($template->left_logo != "" ){
                                    ?>
                                     <img src="<?php echo base_url() . $template->left_logo ?>" width="80" height="50">
                                    <?php
                                }
                             ?>
                        <br/>
                        Exam Incharge Signature</td>
                    <td style="font-weight: bold;font-size: 9pt;width:80px">
                         <?php
                                if($template->left_logo != "" ){
                                    ?>
                                     <img src="<?php echo base_url() . $template->left_logo ?>" width="80" height="50">
                                    <?php
                                }
                             ?>
                        <br/>
                    Principal Signature</td>
                           
                       
                    </tr>
                   
                   
                </table>
            </div>
           
            <?php
        }
    } else {
        
    }
}
?>
<?php

function findGrade($exam_grades, $percentage) {

    if (!empty($exam_grades)) {
        foreach ($exam_grades as $exam_grade_key => $exam_grade_value) {

            if ($exam_grade_value->mark_from >= $percentage && $exam_grade_value->mark_upto <= $percentage) {
                return $exam_grade_value->name;
            }
        }
    }

    return "-";
}

function findGradePoints($exam_grades, $percentage) {

    if (!empty($exam_grades)) {
        foreach ($exam_grades as $exam_grade_key => $exam_grade_value) {

            if ($exam_grade_value->mark_from >= $percentage && $exam_grade_value->mark_upto <= $percentage) {
                return $exam_grade_value->point;
            }
        }
    }

    return 0;
}

function examTotalResult($array) {
    $return_array = array('max_marks' => 0, 'min_marks' => 0, 'credit_hours' => 0, 'get_marks' => 0, 'exam_result' => true);
    if (!empty($array)) {
        $max_marks = 0;
        $min_marks = 0;
        $credit_hours = 0;
        $get_marks = 0;
        $exam_result = true;
        foreach ($array as $array_key => $array_value) {
            if ($array_value->attendence == "absent") {
                $exam_result = false;
            }
            $max_marks = $max_marks + $array_value->max_marks;
            $min_marks = $min_marks + $array_value->min_marks;
            $credit_hours = $credit_hours + $array_value->credit_hours;
            $get_marks = $get_marks + $array_value->get_marks;
        }
        $return_array = array('max_marks' => $max_marks, 'min_marks' => $min_marks, 'credit_hours' => $credit_hours, 'get_marks' => $get_marks, 'exam_result' => $exam_result);
    }
    return json_encode($return_array);
}

function getWeightageExam($exam_connection_list, $examid, $get_marks) {

    foreach ($exam_connection_list as $exam_connection_key => $exam_connection_value) {
        if ($exam_connection_value->exam_group_class_batch_exams_id == $examid) {
            return ($get_marks * $exam_connection_value->exam_weightage) / 100;
        }
    }
    return "";
}
?>
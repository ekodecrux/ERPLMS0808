
<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Admit Card</title>
   <style type="text/css">
       @media print {
        .pagebreak { page-break-before: always; } /* page-break-after works, as well */
    }

    *{padding: 0; margin:0;}
    /*body{padding: 0; margin:0; font-family: arial; color: #000; font-size: 14px; line-height: normal;}*/
    .tableone{}
    .tableone td{padding:5px 10px}
    table.denifittable  {border: 1px solid #999;border-collapse: collapse;}
    .denifittable th {padding: 10px 10px; font-weight: normal;  border-collapse: collapse;border-right: 1px solid #999; border-bottom: 1px solid #999;}
    .denifittable td {padding: 10px 10px; font-weight: bold;border-collapse: collapse;border-left: 1px solid #999;}

    .mark-container{
        width: 1000px;position: relative;z-index: 2; margin: 0 auto; padding: 20px 30px;}

    .tcmybg {
        background:top center;
        background-size: 100% 100%;
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 1;
    }
    .tablemain{position: relative;z-index: 2}
</style>
</head>
<body>

   <!-- vilsa technologies -->

<?php if (!empty($student_details)) {

   $count = 0;
    
   foreach ($student_details as $student_key => $student_value) {
   
?>

<?php if ($admitcard->background_img != "") { ?>

<div class="mark-container" style="border: 2px solid gray; background-image:url('uploads/admit_card/<?php echo $admitcard->background_img; ?>');">

<?php }else{ ?>

<div class="mark-container" style="border:2px solid gray;">

<?php } ?>

   <table cellpadding="0" cellspacing="0" width="100%" class="tablemain">


        <?php if ($admitcard->title != "" || $admitcard->heading != "" || $admitcard->left_logo != "") { ?>
        
        <tr>
            <td valign="top">
               
               <table cellpadding="0" cellspacing="0" width="100%">
                  <tr>
                     <td valign="top" align="left">
                        <?php 

                        if ($admitcard->is_header == 1) { ?>

                           <?php if (!empty($admitcard->left_logo)) { ?>

                              <img src="<?php echo base_url('uploads/admit_card/').$admitcard->left_logo; ?>" width="80" height="80" id="admit_card_left_logo">
                        
                           <?php } 

                        }else{

                           echo "<br><br><br><br><br>";

                        } ?>

                     </td>

                     <td valign="top" align="center">

                        <?php if($admitcard->is_header==1){ ?>

                        <table cellpadding="0" cellspacing="0" width="100%" align="center">
                           
                           <?php if ($admitcard->heading != "") { ?>
                           
                           <tr>
                              <td valign="top" align="center" style="font-size: 35px; font-weight: bold; text-align: center; text-transform: uppercase; padding-top: 10px;"><?php echo $admitcard->heading; ?></td>
                           </tr>
                           
                           <?php } ?>
                           
                           <tr>
                              <td valign="top" height="5"></td>
                           </tr>
                           
                           <?php if ($admitcard->title != "") { ?>
                           
                           <tr>
                               <td valign="top" align="center" style="font-size: 14px;text-align:center;text-transform: uppercase;">
                             <!-- <td valign="top" align="center" style="font-size: 14px;text-align:center;text-transform: uppercase; text-decoration: underline;"> -->
                                 <?php echo $admitcard->title; ?>
                              </td>
                           </tr>
                           
                           <?php } ?>
                        
                        </table>

                        <?php } ?>
                     
                     </td>
                     <td valign="top" align="right">
                        
                        <?php if ($admitcard->is_header == 1) { 

                           if(!empty($admitcard->right_logo)){ ?>

                              <img src="<?php echo base_url('uploads/admit_card/' . $admitcard->right_logo); ?>" width="80" height="80" >
                        
                        <?php } }else{

                           echo "<br><br><br><br><br>";

                        } ?>
                     
                     </td>
                  
                  </tr>
               
               </table>
            
            </td>
         
         </tr>
        
         <?php } ?>
        
         <?php if ($admitcard->exam_name) { ?>
        
         <tr>
            <td valign="top" style="text-align:center;text-transform:capitalize;text-decoration:underline;font-weight:bold; padding-top:5px;font-size:18px;">
                <?php echo $admitcard->exam_name; ?>
            </td>
        </tr>
        
      <?php } ?>

      <tr><td valign="top" height="10"></td></tr>

      <tr>
         <td valign="top">
            <table cellpadding="0" cellspacing="0" width="100%" style="text-transform: uppercase;">
               <tr>
                  <td valign="top">
                     <table cellpadding="0" cellspacing="0" width="100%" style="line-height: 1;">
                        <tr>
                           <?php if ($admitcard->is_roll_no) { ?>

                           <td valign="top" width="25%" style="padding-bottom:10px;"><?php echo $this->lang->line('roll_no') ?>:</td>
                           <td valign="top" width="30%" style="font-weight:bold;padding-bottom:10px;font-size:14px;">
                              <?php echo $student_value->roll_no; ?>
                           </td>
                           
                           <?php } ?>
                           
                           <?php if ($admitcard->is_admission_no) { ?>

                           <td valign="top" width="20%" style="padding-bottom:10px;">
                              <?php echo $this->lang->line('admission_no') ?>:
                           </td>
                           <td valign="top" width="25%" style="font-weight:bold;padding-bottom:10px;font-size:14px;">
                              <?php echo $student_value->admission_no; ?>
                           </td>
                           
                           <?php } ?>
                        </tr>
                        <?php if($admitcard->is_name) { ?>
                        <tr>
                           <td valign="top" style="padding-bottom:10px; ">
                              <?php echo $this->lang->line('candidates') . " " . $this->lang->line('name') ?>
                           </td>
                           <td valign="top" style="text-transform:uppercase;font-weight:bold;padding-bottom:10px;font-size:14px;">
                              <?php echo $this->customlib->getFullName($student_value->firstname, $student_value->middlename, $student_value->lastname, $sch_setting->middlename, $sch_setting->lastname); ?>
                           </td>
                           <?php if ($admitcard->is_class || $admitcard->is_section) { ?>
                           <td valign="top" style="padding-bottom: 10px;"> <?php echo $this->lang->line('class'); ?></td>
                           <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;">
                              <?php if ($admitcard->is_class && $admitcard->is_section) {
                                 
                                       echo $student_value->class . " (" . $student_value->section . ")";
                                    
                                    } elseif ($admitcard->is_class) {
                                       echo $student_value->class;
                                    } elseif ($admitcard->is_section) {
                                       echo $student_value->section;
                                    }
                              ?>
                           </td>
                           <?php } ?>
                        </tr>
                        <?php } ?>
                        <tr>
                           <?php
                              if ($admitcard->is_dob) {
                                          ?>
                           <td valign="top" style="padding-bottom: 10px;"><?php echo $this->lang->line('d_o_b'); ?></td>
                           <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo date($this->customlib->getSchoolDateFormat(), strtotime($student_value->dob)); ?></td>
                           <?php
                              }
                                      ?>
                           <?php
                              if ($admitcard->is_gender) {
                                          ?>
                           <td valign="top" style="padding-bottom: 10px;"><?php echo $this->lang->line('gender'); ?></td>
                           <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $student_value->gender; ?></td>
                           <?php
                              }
                                      ?>
                        </tr>
                        <tr>
                           <?php if ($admitcard->is_father_name) { ?>
                           <td valign="top" style="padding-bottom:10px;">
                              <?php echo $this->lang->line('fathers') . " " . $this->lang->line('name') ?>
                           </td>
                           <td valign="top" style="text-transform:uppercase;font-weight:bold;padding-bottom:10px;">
                              <?php echo $student_value->father_name; ?>
                           </td>
                           
                           <?php } ?>
                           
                           <?php if ($admitcard->is_mother_name) { ?>

                           <td valign="top" style="padding-bottom:10px;">
                              <?php echo $this->lang->line('mother') . " " . $this->lang->line('name'); ?>
                           </td>
                           <td valign="top" style="text-transform:uppercase;font-weight:bold;padding-bottom:10px;">
                              <?php echo $student_value->mother_name; ?>
                           </td>

                           <?php } ?>
                        </tr>
                        
                        <?php if ($admitcard->is_address) { ?>
                        <tr>
                           <td valign="top" style="padding-bottom: 10px;"><?php echo $this->lang->line('address'); ?></td>
                           <td colspan="3" valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $student_value->current_address; ?></td>
                        </tr>
                        <?php } ?>
                        
                        <?php if ($admitcard->school_name != "") { ?>
                        
                        <tr>
                           <td valign="top" style="padding-bottom: 10px;"><?php echo $this->lang->line('school_name') ?></td>
                           <td valign="top" colspan="3" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $admitcard->school_name; ?></td>
                        </tr>
                        
                        <?php } ?>

                        <?php if ($admitcard->exam_center != "") { ?>
                        
                        <tr>
                           <td valign="top" style="padding-bottom: 10px;"><?php echo $this->lang->line('exam') . " " . $this->lang->line('center'); ?></td>
                           <td valign="top" colspan="3" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $admitcard->exam_center; ?></td>
                        </tr>
                        
                        <?php } ?>

                     </table>
                  </td>
                  
                  <?php if ($admitcard->is_photo == 1) { ?>
                  
                  <td valign="top" width="15%" align="right">
                     
                     <?php if (!empty($student_value->image)) {  ?>
                        
                        <img src="<?php echo base_url() . $student_value->image; ?>" width="120" height="120" style="border: 2px solid #fff;
                        outline: 1px solid #000000;">
                     
                     <?php } ?>
                  
                  </td>
                  
                  <?php } ?>

               </tr>
            </table>
         </td>
      </tr>
      
      <tr>
         <td valign="top" height="10"></td>
      </tr>

      <tr>
         <td valign="top">
            <table cellpadding="0" cellspacing="0" width="100%" class="denifittable">
               <tr>
                     <th valign="top" style="text-align: center; font-weight:800; text-transform: uppercase; ">
                     <?php echo $this->lang->line('theory_exam_date_time'); ?>
                     </th>
                     <!-- <th valign="top" style="text-align: center; text-transform: uppercase;">
                        <?php echo $this->lang->line('paper_code') ?>
                     </th> -->
                     <th valign="top" style="text-align: center; font-weight:800; text-transform: uppercase; ">
                        <?php echo $this->lang->line('subject'); ?>
                     </th>
                     <th valign="top" style="text-align: center; font-weight:800; text-transform: uppercase;">
                        <?php echo $this->lang->line('obted_by_student') ?>
                     </th>
                    
                    <?php if($admitcard->is_syllabus == 1){ ?>
                    
                    <th valign="top" style="text-align: center; font-weight:800; text-transform: uppercase;">Syllabus</th>
                    
                    <?php } ?>
                    
                    <?php if ($admitcard->is_teacher_sign == 1) { ?>
            <th valign="top" style="text-align: center; font-weight:800; text-transform: uppercase;">Teacher Signature</th>
        <?php } ?>
                
                </tr>
                

                <?php foreach ($exam_subjects as $subject_key => $subject_value) {

                  if ($subject_value->date_from != '0000-00-00') { ?>

                <tr>
                    <td valign="top" style="text-align:center;font-size:13px; border-bottom: 1px solid #bcbcbc;">
                        
                     <?php echo date($this->customlib->getSchoolDateFormat(), strtotime($subject_value->date_from)) . " " . $subject_value->time_from . " To " . $subject_value->time_to; ?>
                       
                    </td>
                    
                    <!-- <td style="text-align: center;text-transform: uppercase;"><?php echo $subject_value->subject_code; ?></td> -->
                    <td style="text-align: center; font-size:13px;text-transform: uppercase; border-bottom: 1px solid #bcbcbc;"><?php echo $subject_value->subject_name; ?></td>
                    <td style="text-align: center; font-size:13px;text-transform: uppercase; border-bottom: 1px solid #bcbcbc;">
                        
                        <?php //echo $subject_value->add_to_result; ?>

                        <?php if($subject_value->add_to_result==1){
                           
                           echo "Main Subject";   
                        
                        }elseif($subject_value->add_to_result==0){
                           
                           echo "Evaluation Subject";   
                        
                        }elseif($subject_value->add_to_result==2){
                           
                           echo "Non-Scholastic";
                        
                        }else{
                           
                           echo "Oral";
                        
                        } ?>
                    </td>
                    
                    <?php if($admitcard->is_syllabus==1){ ?>
                    
                    <td style="text-align: center;text-transform: uppercase;border-bottom: 1px solid #bcbcbc;"><?php echo $subject_value->syllabus; ?></td>
                    
                    <?php } ?>
                   <!-- //adding -->
                   <?php if ($admitcard->is_teacher_sign == 1) { ?>
    <td style="text-align: center; border-bottom: 1px solid #bcbcbc;">
        <?php if (!empty($admitcard->sign)) { ?>
            <!-- Empty space instead of image -->
        <?php } else { ?>
            <!-- Empty space -->
        <?php } ?>
    </td>
<?php } ?>
                   <!-- //end -->
                </tr>
               
                <?php } } ?>
                

            </table>
         </td>
      </tr>
      
            <?php if ($admitcard->content_footer != "") { ?>
      
      <tr>
         <td valign="top" style="padding-bottom:15px;line-height:normal;padding-top:2px;"> 
            <small><?php echo htmlspecialchars_decode($admitcard->content_footer); ?></small>
         </td>
      </tr>
      
      <?php } ?>
      
      <?php if ($admitcard->sign != "") { ?>
      
      <tr>
         <td align="right" valign="top">
            <table cellpadding="0" cellspacing="0" width="100%" style="text-align: center;">
               <tr>
               </tr>
            </table>
         </td>
      </tr>
      
      <?php } ?>
      <tr>
      <td valign="top">
         
         <table style="width: 100%; margin-top:35px; ">
    <tr>
        <!-- Left-aligned cell -->
        
        <td align="left" valign="top">
            
            
            <?php if ($admitcard->is_footer == 1) {  
              
                if (!empty($admitcard->sign)) { ?>
                    <img src="<?php echo base_url('uploads/admit_card/' . $admitcard->sign); ?>" width="80" height="50" />
                <?php } 
            } ?>

            <?php if ($admitcard->is_footer == 1) { ?>
                <div>
                    <p>
                        <?php 
                        if (!empty($admitcard->left_logo_heading)) {
                            echo $admitcard->left_logo_heading; 
                        } else {
                            echo "Principal Signature";
                        } ?>
                    </p>
                </div>
            <?php } ?>
        </td>

        <!-- Right-aligned cell -->
        <td align="right" valign="bottom">
            <?php if ($admitcard->is_footer == 1) {  
                if (!empty($admitcard->sign_right)) { ?>
                    <img src="<?php echo base_url('uploads/admit_card/' . $admitcard->sign_right); ?>" width="80" height="50" />
                <?php } 
            } ?>

            <?php if (!empty($admitcard->exam_incharge)) { ?>
                <img src="<?php echo base_url('uploads/admit_card/' . $admitcard->exam_incharge); ?>" width="80" height="50" />
            <?php } ?>

            <p>
                <?php 
                if (!empty($admitcard->right_logo_heading)) {
                    echo $admitcard->right_logo_heading; 
                } else {
                    echo "Exam Incharge Signature";
                } ?>
            </p>
        </td>
    </tr>
</table>

      
      </td>

      </tr>
   </table>
</div>

<div class="pagebreak"> </div>

<?php
   }
   }
   ?>

</body>
</html>
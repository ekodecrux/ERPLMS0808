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
$student_value = $students;
        // code...
        ?>
        <style type="text/css">
                @page{padding: 0; margin:40px 40px 40px 40px; background-color:#FFF5EE }
                @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width: 100%; margin: 0 auto;border:1px solid #011d66;  "  >
            
            <!--  <table width="100%"   style="height:40%; padding-top:10px;" >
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
                    
                </table> -->

                 <table width="100%" style="border-bottom:1px solid lightgrey">
                    <tr style="margin-top:100pt;border:0px solid lightgrey">
                        <td style="width:100px;" >
                            <?php
                                            if ($sch_setting->image) {
                                                ?>
                                                
                                                     <img src="<?php echo base_url('uploads/school_content/logo/' . $sch_setting->image); ?>"  style="height:60px;width:180;border:0px solid grey">
                                                <?php
                                            }
                                            ?>
                           
                        </td>
                        <td colspan="2" >
                            <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr>
                                   <td style="text-align: center;">
                                        <h2 style="<?php if($template->school_font_color != "") echo 'color:'.$template->school_font_color.' !important'; else echo 'color: #812b2a !important' ?>;text-align: center;" >

                                             <?php if($sch_setting->name != "") echo $sch_setting->name; ?>
                                        </h2>
                                       
                                   </td>
                                </tr>
                             </table>
                             <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr style="margin-top:150px; padding-bottom: 10px;">
                                   <td style="text-align: center;">
                                        <h6 style="color:#000;text-align: center;font-size:10pt" >
                                             <?php if($sch_setting->address != "") echo $sch_setting->address; ?>, <?php echo $sch_setting->phone; ?> 
                                        </h6>
                                       
                                   </td>
                                </tr>
                             
                            </table>
                            
                           
                            
                            
                        </td>
                        
                    </tr>
                   
                </table>


                             <table width="100%" style="margin-top:10px" width="100%" cellspacing="1" cellpadding="1" border="0" >
                                <tr  >
                                     <td style="text-align:right" >
                                         <h3><center>
                                <u>GATE PASS FOR STUDENT</u>
                            </center></h3>
                            <div style="text-align:right;" >
                                <h6>Date : <?php echo  date("d/m/Y", strtotime($date)); ?></h6>
                            </div>
                                     </td>
                                </tr>
                                  <tr>
                        <td style="text-align:center;margin-left:20px;margin-right:20px;">

                            <br/><br/>
                        <div style="margin-left:20px;margin-right:20px;font-size:16px;font-weight:bold;text-align: center;">
                            Mr/Miss. <span style="border-bottom:1px solid grey;">  <?php echo $student_value['firstname']." ".$student_value['middlename']." ".$student_value['lastname']  ?></span> Branch <span style="border-bottom:1px solid grey;" ><?php echo  $template->heading ?></span> <br/> 
                            Class : <span style="border-bottom:1px solid grey;" >
                                <?php echo $student_value['class'] ?> </span>

                                 Div : <span style="border-bottom:1px solid grey;" >
                                <?php echo $student_value['section'] ?> </span> 

                                 Roll No. <span style="border-bottom:1px solid grey;" >
                                <?php echo $student_value['roll_no'] ?> </span> 

                                Contact No.(parent)  <span style="border-bottom:1px solid grey;" >
                                <?php echo $student_value['mobileno'] ?> </span> 

                                is allowed  <br/> to
                                 go out for the reason <?php echo $reason; ?> Time out <?php echo $time ?> with <?php echo $with  ?> Only. 
                        </div>    
                        <div>
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                          
                        </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                             <table style="width:100%;font-weight:bold;font-size:16px;" >
                            <tr>
                                <td>
                                    Sign of the student</td>
                                <td> Security Guard</td>
                                <td>  Class Teacher </td>
                                <td> HOD </td>
                            </tr>
                        </table>
                        </td>
                       
                    </tr>
                            </table>

      
    <?php

}
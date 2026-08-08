<?php

function getIndianCurrency(float $number)
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $decimal_part = $decimal;
    $hundred = null;
    $hundreds = null;
    $digits_length = strlen($no);
    $decimal_length = strlen($decimal);
    $i = 0;
    $str = array();
    $str2 = array();
    $words = array(0 => '', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
        7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
        13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Sighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
    $digits = array('', 'Hundred','Thousand','Lakh', 'Crore');

    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }

    $d = 0;
    while( $d < $decimal_length ) {
        $divider = ($d == 2) ? 10 : 100;
        $decimal_number = floor($decimal % $divider);
        $decimal = floor($decimal / $divider);
        $d += $divider == 10 ? 1 : 2;
        if ($decimal_number) {
            $plurals = (($counter = count($str2)) && $decimal_number > 9) ? 's' : null;
            $hundreds = ($counter == 1 && $str2[0]) ? ' and ' : null;
            @$str2 [] = ($decimal_number < 21) ? $words[$decimal_number].' '. $digits[$decimal_number]. $plural.' '.$hundred:$words[floor($decimal_number / 10) * 10].' '.$words[$decimal_number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str2[] = null;
    }

    $Rupees = implode('', array_reverse($str));
    $paise = implode('', array_reverse($str2));
    $paise = ($decimal_part > 0) ? $paise . ' Paise' : '';
    return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
}
?>
<style type="text/css">
    @media print {
        .pagebreak { page-break-before: always; } /* page-break-after works, as well */
    }
</style>
<?php
if (empty($studentList)) 
{
    ?>
    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div> 
    <?php
} 
else
{
    foreach ($studentList as $key => $student_value) {
       
        ?>
        <style type="text/css">
                @page{padding: 0; margin:10px 10px 10px 10px;background-color:#FFE4C4}
                @media print {body {-webkit-print-color-adjust: exact;}}

               
        </style>

       
        <div class="" style="width: 100%; margin: 0 auto; "  >
            <?php // print_r($student_value); ?>

          <table  width="100%" >
              <tr  >
                 <td style="padding-right:20px " >
                      <div style="padding:5px 5px 5px 5px;" >
                            <div >
                                <table  width="100%"  style="border:2px solid;border-style: dotted;">
                                  <tr style="text-align:center;">
                                      <td  >
                                        <center>
                                            <br/>
                                             <h2 style="border:1px solid;border-radius: 60%;">&nbsp;  Student Copy &nbsp;</h2>
                                             <br/>
                                             <p style="font-size:16px;" >Challan For Payment (<?php echo "Session: " .$session ?>)</p>
                                             <table  width="100%" >
                                                 <tr>
                                                     <td width="20%" >
                                                         <img src="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>">
                                                     </td>
                                                     <td width="80%" > 
                                                         <h1>
                                                            <?php echo $this->setting_model->getCurrentSchoolName(); ?>
                                                         </h1> 
                                                         <p style="font-size:12px;" >
                                                              <?php echo $this->setting_model->getCurrentSchoolAddress(); ?>
                                                         </p>
                                                          <p style="font-size:12px;" >
                                                              Contact : <?php echo $this->setting_model->getCurrentSchoolContact(); ?>
                                                         </p>

                                                     </td>
                                                    
                                                 </tr>
                                             </table>
                                        </center>
                                           
                                              <fieldset style="background-color: black;color:white;padding: 5px;">
                                                <legend> Bank : <?php echo $default_bank->Name; ?> | A/C : <?php echo $default_bank->account_no; ?> | IFSC Code : <?php echo $default_bank->ifsc; ?> </legend>
                                              </fieldset>
                                      </td>
                                  </tr>
                                  
                              </table>
                              
                              <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Date
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                     
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        SR.NO
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->admission_no ?>
                                                      
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Student Name
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">

                                                      <?php echo $student_value->firstname." ".$student_value->middlename." ".$student_value->lastname ?>
                                                      
                                                  </td>
                                              </tr>
                                               <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Father Name
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">

                                                      <?php echo $student_value->father_name ?>
                                                      
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Contact No
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->mobileno ?>
                                                      
                                                  </td>
                                              </tr>
                                                <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Class
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->class ?> <?php echo $student_value->section ?>
                                                      
                                                  </td>
                                              </tr>
                                           
                                </table>
                                <br/>
                                <table border="1" width="100%">
                                  <tr  >
                                        <td colspan="1"  style="text-align:center;border:0px">
                                           <h3> Fee Particulars: <?php echo $fee; ?></h3>
                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                              <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                    
                                              <tr>
                                                  <td style="width:70%;padding: 10px;font-size:18px;">
                                                        Class
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     Fee
                                                  </td>
                                              </tr>
                                              <?php
                                              $t = 0 ;
                                                foreach ($fees_installments as $v) {
                                                  $t = $v->amount + $t;
                                                  ?>
                                                  <tr>
                                                    <td style="padding: 5px;font-size:16px;">
                                                      <?php echo $v->type ?>
                                                    </td>
                                                    <td style="padding: 5px;font-size:16px;" >
                                                      <?php echo $v->amount ?>

                                                    </td>
                                                  </tr>
                                                  <?php
                                                 } 
                                              ?>

                                           <tr>
                                               <td style="padding: 5px;font-size:18px;font-weight: bold;">Total Amount</td>
                                             <td style="padding: 5px;font-size:18px;font-weight: bold;" >
                                               <?php echo $t; ?>
                                             </td>
                                           </tr>
                                </table>

                                 <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;">
                                           <label style="font-size:18px;" >
                                            <b>Amount In Words:</b> <?php echo getIndianCurrency($t); ?>
                                           </label>
                                          

                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                                <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;font-size:18px">
                                           
                                          Nature Of Payment - Only Cash
                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                                

                                <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                    
                                              <tr>
                                                  <td style="width:70%;padding-left:100px;font-size:18px;">
                                                        2000 X
                                                  </td>
                                                   <td style="width:30%;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        500 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        200 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        100 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        50 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        20 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        10 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        Total
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                </table>

                                <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;font-size:18px">
                                           
                                          Sign Of Depositor
                                        </td>
                                       
                                    </tr>
                                </table>
                                  <table border="1" width="100%">
                                  <tr  >
                                        <td  style="border:0px;padding-left:10px;font-size:18px">
                                           
                                          <h4 style="text-align:center;" >For Bank Use Only</h4>
                                         
                                        </td>
                                       
                                    </tr>
                                    <tr>
                                      <td style="text-align:left;border: 0px;" >
                                        <label>DC No. </label>
                                            <br/>
                                            Seal /Date
                                      </td>
                                      <td style="text-align:right;border: 0px;" >
                                          Authorized Sign.
                                      </td>
                                    </tr>

                                </table>

                                  <table border="1" width="100%">
                                  <tr  >
                                        <td  style="border:0px;padding-left:10px;font-size:12px">
                                           <pr>1. The School Copy of fee deposited challan must be produced to the school account officer to update your word free records.
                                           </pr>
                                           <br/>
                                           <pr>
                                            2. IF the fee  as indicated  above is not paid within due date <ul>15 Nov , 2022</ul> a late fee fine of rs 5 per day will be levied for a period of 30 days.
                                             </pr>

                                        
                                        </td>
                                       
                                    </tr>

                                </table>

                            </div>
                              
                      </div>
                </td>
                <td style="padding-right:20px " >
                      <div style="padding:5px 5px 5px 5px;" >
                            <div >
                                <table  width="100%"  style="border:2px solid;border-style: dotted;">
                                  <tr style="text-align:center;">
                                      <td  >
                                        <center>
                                            <br/>
                                             <h2 style="border:1px solid;border-radius: 60%;">&nbsp;  School Copy &nbsp;</h2>
                                             <br/>
                                             <p style="font-size:16px;" >Challan For Payment (<?php echo "Session: " .$session ?>)</p>
                                             <table  width="100%" >
                                                 <tr>
                                                     <td width="20%" >
                                                         <img src="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>">
                                                     </td>
                                                     <td width="80%" > 
                                                         <h1>
                                                            <?php echo $this->setting_model->getCurrentSchoolName(); ?>
                                                         </h1> 
                                                         <p style="font-size:12px;" >
                                                              <?php echo $this->setting_model->getCurrentSchoolAddress(); ?>
                                                         </p>
                                                          <p style="font-size:12px;" >
                                                              Contact : <?php echo $this->setting_model->getCurrentSchoolContact(); ?>
                                                         </p>

                                                     </td>
                                                 </tr>
                                             </table>
                                        </center>
                                           
                                              <fieldset style="background-color: black;color:white" >
                                                <legend>Bank : <?php echo $default_bank->Name; ?> | A/C : <?php echo $default_bank->account_no; ?> | IFSC Code : <?php echo $default_bank->ifsc; ?></legend>
                                              </fieldset>
                                      </td>
                                  </tr>
                                  
                              </table>
                              
                              <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Date
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                     
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        SR.NO
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->admission_no ?>
                                                      
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Student Name
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">

                                                      <?php echo $student_value->firstname." ".$student_value->middlename." ".$student_value->lastname ?>
                                                      
                                                  </td>
                                              </tr>
                                               <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Father Name
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">

                                                      <?php echo $student_value->father_name ?>
                                                      
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Contact No
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->mobileno ?>
                                                      
                                                  </td>
                                              </tr>
                                                <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Class
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->class ?> <?php echo $student_value->section ?>
                                                      
                                                  </td>
                                              </tr>
                                           
                                </table>
                                <br/>
                                <table border="1" width="100%">
                                  <tr  >
                                        <td colspan="1"  style="text-align:center;border:0px">
                                           <h3> Fee Particulars: <?php echo $fee; ?></h3>
                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                              <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                    
                                              <tr>
                                                  <td style="width:70%;padding: 10px;font-size:18px;">
                                                        Class
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     Fee
                                                  </td>
                                              </tr>
                                              <?php
                                              $t = 0 ;
                                                foreach ($fees_installments as $v) {
                                                  $t = $v->amount + $t;
                                                  ?>
                                                  <tr>
                                                    <td style="padding: 5px;font-size:16px;">
                                                      <?php echo $v->type ?>
                                                    </td>
                                                    <td style="padding: 5px;font-size:16px;" >
                                                      <?php echo $v->amount ?>

                                                    </td>
                                                  </tr>
                                                  <?php
                                                 } 
                                              ?>

                                           <tr>
                                               <td style="padding: 5px;font-size:18px;font-weight: bold;">Total Amount</td>
                                             <td style="padding: 5px;font-size:18px;font-weight: bold;" >
                                               <?php echo $t; ?>
                                             </td>
                                           </tr>
                                </table>

                                 <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;">
                                           <label style="font-size:18px;" >
                                            <b>Amount In Words:</b> <?php echo getIndianCurrency($t); ?>
                                           </label>
                                           

                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                                <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;font-size:18px">
                                           
                                          Nature Of Payment - Only Cash
                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                                

                                <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                    
                                              <tr>
                                                  <td style="width:70%;padding-left:100px;font-size:18px;">
                                                        2000 X
                                                  </td>
                                                   <td style="width:30%;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        500 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        200 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        100 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        50 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        20 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        10 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        Total
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                </table>

                                <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;font-size:18px">
                                           
                                          Sign Of Depositor
                                        </td>
                                       
                                    </tr>
                                </table>
                                  <table border="1" width="100%">
                                  <tr  >
                                        <td  style="border:0px;padding-left:10px;font-size:18px">
                                           
                                          <h4 style="text-align:center;" >For Bank Use Only</h4>
                                         
                                        </td>
                                       
                                    </tr>
                                    <tr>
                                      <td style="text-align:left;border: 0px;" >
                                        <label>DC No. </label>
                                            <br/>
                                            Seal /Date
                                      </td>
                                      <td style="text-align:right;border: 0px;" >
                                          Authorized Sign.
                                      </td>
                                    </tr>

                                </table>

                                  <table border="1" width="100%">
                                  <tr  >
                                        <td  style="border:0px;padding-left:10px;font-size:12px">
                                           <pr>1. The School Copy of fee deposited challan must be produced to the school account officer to update your word free records.
                                           </pr>
                                           <br/>
                                           <pr>
                                            2. IF the fee  as indicated  above is not paid within due date <ul>15 Nov , 2022</ul> a late fee fine of rs 5 per day will be levied for a period of 30 days.
                                             </pr>

                                        
                                        </td>
                                       
                                    </tr>

                                </table>

                            </div>
                              
                      </div>
                </td>
                 <td style="padding-right:20px " >
                      <div style="padding:5px 5px 5px 5px;" >
                            <div >
                                <table  width="100%"  style="border:2px solid;border-style: dotted;">
                                  <tr style="text-align:center;">
                                      <td  >
                                        <center>
                                            <br/>
                                             <h2 style="border:1px solid;border-radius: 60%;">&nbsp;  Bank Copy &nbsp;</h2>
                                             <br/>
                                             <p style="font-size:16px;" >Challan For Payment (<?php echo "Session: " .$session ?>)</p>
                                             <table  width="100%" >
                                                 <tr>
                                                     <td width="20%" >
                                                         <img src="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>">
                                                     </td>
                                                    
                                                     <td width="80%" > 
                                                         <h1>
                                                            <?php echo $this->setting_model->getCurrentSchoolName(); ?>
                                                         </h1> 
                                                         <p style="font-size:12px;" >
                                                              <?php echo $this->setting_model->getCurrentSchoolAddress(); ?>
                                                         </p>
                                                          <p style="font-size:12px;" >
                                                              Contact : <?php echo $this->setting_model->getCurrentSchoolContact(); ?>
                                                         </p>

                                                     </td>
                                                 </tr>
                                             </table>
                                        </center>
                                           
                                              <fieldset style="background-color: black;color:white">
                                                <legend>Bank : <?php echo $default_bank->Name; ?> | A/C : <?php echo $default_bank->account_no; ?> | IFSC Code : <?php echo $default_bank->ifsc; ?></legend>
                                              </fieldset>
                                      </td>
                                  </tr>
                                  
                              </table>
                              
                              <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Date
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                     
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        SR.NO
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->admission_no ?>
                                                      
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Student Name
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">

                                                      <?php echo $student_value->firstname." ".$student_value->middlename." ".$student_value->lastname ?>
                                                      
                                                  </td>
                                              </tr>
                                               <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Father Name
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">

                                                      <?php echo $student_value->father_name ?>
                                                      
                                                  </td>
                                              </tr>
                                              <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Contact No
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->mobileno ?>
                                                      
                                                  </td>
                                              </tr>
                                                <tr>
                                                  <td style="width:30%;padding: 5px;font-size:18px;">
                                                        Class
                                                  </td>
                                                   <td style="width:70%;padding: 5px;font-size:18px;">
                                                      <?php echo $student_value->class ?> <?php echo $student_value->section ?>
                                                      
                                                  </td>
                                              </tr>
                                           
                                </table>
                                <br/>
                                <table border="1" width="100%">
                                  <tr  >
                                        <td colspan="1"  style="text-align:center;border:0px">
                                           <h3> Fee Particulars: <?php echo $fee; ?></h3>
                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                              <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                    
                                              <tr>
                                                  <td style="width:70%;padding: 10px;font-size:18px;">
                                                        Class
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     Fee
                                                  </td>
                                              </tr>
                                              <?php
                                              $t = 0 ;
                                                foreach ($fees_installments as $v) {
                                                  $t = $v->amount + $t;
                                                  ?>
                                                  <tr>
                                                    <td style="padding: 5px;font-size:16px;">
                                                      <?php echo $v->type ?>
                                                    </td>
                                                    <td style="padding: 5px;font-size:16px;" >
                                                      <?php echo $v->amount ?>

                                                    </td>
                                                  </tr>
                                                  <?php
                                                 } 
                                              ?>

                                           <tr>
                                               <td style="padding: 5px;font-size:18px;font-weight: bold;">Total Amount</td>
                                             <td style="padding: 5px;font-size:18px;font-weight: bold;" >
                                               <?php echo $t; ?>
                                             </td>
                                           </tr>
                                </table>

                                 <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;">
                                           <label style="font-size:18px;" >
                                           <b>Amount In Words:</b> <?php echo getIndianCurrency($t); ?>
                                           </label>
                                          

                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                                <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;font-size:18px">
                                           
                                          Nature Of Payment - Only Cash
                                        </td>
                                        <?php
                                          
                                         ?>
                                    </tr>
                                </table>
                                

                                <table width="100%" border="1" style="border-collapse:collapse;text-align: left;">
                                    
                                              <tr>
                                                  <td style="width:70%;padding-left:100px;font-size:18px;">
                                                        2000 X
                                                  </td>
                                                   <td style="width:30%;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        500 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        200 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        100 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        50 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        20 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        10 X
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td style="width:70%;padding-left: 100px;font-size:18px;">
                                                        Total
                                                  </td>
                                                   <td style="width:30%;padding: 10px;font-size:18px;">
                                            
                                                     
                                                  </td>
                                             </tr>
                                </table>

                                <table border="1" width="100%">
                                  <tr  >
                                        <td  style="text-align:left;border:0px;padding-left:10px;font-size:18px">
                                           
                                          Sign Of Depositor
                                        </td>
                                       
                                    </tr>
                                </table>
                                  <table border="1" width="100%">
                                  <tr  >
                                        <td  style="border:0px;padding-left:10px;font-size:18px">
                                           
                                          <h4 style="text-align:center;" >For Bank Use Only</h4>
                                         
                                        </td>
                                       
                                    </tr>
                                    <tr>
                                      <td style="text-align:left;border: 0px;" >
                                        <label>DC No. </label>
                                            <br/>
                                            Seal /Date
                                      </td>
                                      <td style="text-align:right;border: 0px;" >
                                          Authorized Sign.
                                      </td>
                                    </tr>

                                </table>

                                  <table border="1" width="100%">
                                  <tr  >
                                        <td  style="border:0px;padding-left:10px;font-size:12px">
                                           <pr>1. The School Copy of fee deposited challan must be produced to the school account officer to update your word free records.
                                           </pr>
                                           <br/>
                                           <pr>
                                            2. IF the fee  as indicated  above is not paid within due date <ul>15 Nov , 2022</ul> a late fee fine of rs 5 per day will be levied for a period of 30 days.
                                             </pr>

                                        
                                        </td>
                                       
                                    </tr>

                                </table>

                            </div>
                              
                      </div>
                </td> 

                 
              </tr>
          </table>
           
           
        </div>
        <pagebreak />

      
        

        <?php
    }
    ?>
    <?php

}
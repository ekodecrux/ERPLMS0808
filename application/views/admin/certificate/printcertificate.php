<style type="text/css">

    *{padding: 0; margin:0;}
    body{ font-family: 'arial';}
    .tc-container{width: 100%;position: relative; text-align: center;padding: 2%;}
    .tc-container tr td{vertical-align: bottom;}
    /*.tc-container{
        width: 100%;
        padding: 2%;
        position: relative;
        z-index: 2;
    }*/
    .tcmybg {
        background:top center;
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 1;
    }
    .tc-container tr td h1, h2 ,h3{margin-top: 0; font-weight: normal;}
    /*@media (max-width:210mm) and (min-width:297mm){
        .tc-container{
            margin-top: 200px;
            margin-bottom: 100px;}
    }*/
    @media print {
        body * {
           -webkit-print-color-adjust: exact !important; // not necessary use if colors not visible
        }
    }
</style>

<?php

$certificate[0]->certificate_text = str_replace('[name]', '[name]', $certificate[0]->certificate_text);
// $certificate[0]->certificate_text = str_replace('[cast]', '[category]', $certificate[0]->certificate_text);
// $certificate[0]->certificate_text = str_replace('[cast]', '[category]', $certificate[0]->certificate_text);
$certificate[0]->certificate_text = str_replace('[present_address]','[current_address]', $certificate[0]->certificate_text);
$certificate[0]->certificate_text = str_replace('[guardian]', '[guardian_name]', $certificate[0]->certificate_text);
$certificate[0]->certificate_text = str_replace('[phone]', '[mobileno]', $certificate[0]->certificate_text);


foreach ($students as $student) {
    
    #echo '<pre>'; print_r($student); exit();
    
    $certificate_body = "";
    $certificate_body = $certificate[0]->certificate_text;

    foreach ($student as $std_key => $std_value) {

        if ($std_key == "dob") {

            if ($std_value != "0000-00-00") {
                $std_value = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($std_value));
            }
        }
        
        if ($std_key == "admission_date") {

            if ($std_value != "0000-00-00") {
                
                $std_value = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($std_value));
            }
        }
        
        if ($std_key == "created_at") {

            if ($std_value != "0000-00-00") {
                
                $std_value = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($std_value));
            }
        }

        if ($std_key == "SL No" || $std_key == "Sl No") {

            $std_value = $std_value;
        }

        if ($std_key == "aadharno") {

            $std_value = $std_value;
        }

        if ($std_key == "penno") {

            $std_value = $std_value;
        }
        
        $certificate_body = str_replace('[' . $std_key . ']', $std_value, $certificate_body);
    }
        
    $id = $student->student_session_id;
    $total = 0;
    $student_due = $this->studentfeemaster_model->getStudentFees($id);
    
    $total_amount = $total_deposite_amount = $total_fine_amount = $total_discount_amount = $total_balance_amount = $alot_fee_discount = 0;

    foreach ($student_due as $key => $fee) {

        foreach ($fee->fees as $fee_key => $fee_value) {
                                            
            $fee_paid = $fee_discount = $fee_fine = 0;

            if (!empty($fee_value->amount_detail)) {
                                                
                $fee_deposits = json_decode(($fee_value->amount_detail));

                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                        
                    if(!$fee_deposits_value->accepted){
                                                    
                        $fee_paid = $fee_paid + $fee_deposits_value->amount;
                        $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                        $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                    }
                }
            }

            $total_amount = $total_amount + $fee_value->amount;
            $total_discount_amount = $total_discount_amount + $fee_discount;
            $total_deposite_amount = $total_deposite_amount + $fee_paid;
            $total_fine_amount = $total_fine_amount + $fee_fine;
            $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount);
            $total_balance_amount = $total_balance_amount + $feetype_balance;}}
                                            
            $certificate_body = str_replace('[' . 'fee_total' . ']',  number_format($total_amount, 2, '.', '') , $certificate_body);
            $certificate_body = str_replace('[' . 'fee_paid' . ']',  number_format($total_deposite_amount, 2, '.', '') , $certificate_body);
            $certificate_body = str_replace('[' . 'fee_due' . ']',  number_format($total_balance_amount - $alot_fee_discount, 2, '.', ''), $certificate_body);
                                        
    ?>


    <div class="" style="background-color:lightgrey;position:relative;text-align:center;font-family:'arial';">
        
        <?php if (!empty($certificate[0]->background_image)) { ?>
            
            <img src="<?php echo base_url('uploads/certificate/' . $certificate[0]->background_image); ?>" style="width:100%; height:100vh;" />
        
        <?php } ?>

        <table width="100%" cellspacing="0" cellpadding="0" style="position:absolute;top:0;margin-left:auto;margin-right:auto;left:0;right:0;<?php echo "width:" . $certificate[0]->content_width . "px" ?>">
            
            <tr>
                <td style="position:absolute;right:0;">
                    
                    <?php if ($certificate[0]->enable_student_image == 1) { ?>
                        
                        <img style="position:relative; <?php echo "top:" . $certificate[0]->enable_image_height . "px" ?>;" src="<?php echo base_url($student->image); ?>" width="100" height="auto">
                    
                    <?php } ?>
                
                </td>
            </tr>
            
            <tr>
                <td valign="top" style="text-align:left;position:relative; <?php echo "top:" . $certificate[0]->header_height . "px" ?>">
                    <?php echo $certificate[0]->left_header ?>
                </td>
                <td valign="top" style="text-align:center;position:relative; <?php echo "top:" . $certificate[0]->header_height . "px" ?>">
                    <?php echo $certificate[0]->center_header ?>
                </td>
                <td valign="top" style="text-align:right;position:relative; <?php echo "top:" . $certificate[0]->header_height . "px" ?>">
                    <?php echo $certificate[0]->right_header ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="3" valign="top" style="position:relative;<?php echo "top:" . $certificate[0]->content_height . "px" ?>">
                    <p style="font-size:16px;line-height:30px;text-align:left;">
                        
                        <?php echo $certificate_body; ?>
                    
                    </p>
                </td>
            </tr>

            <!-- 
            <tr>
                <td valign="top" style="text-align:right;position: relative;">
                    <img style="height:50px;width:70px" src="<?php //echo base_url('uploads/certificate/' . $certificate[0]->sign); ?>">
                </td>
            </tr> 
            -->
            
            <tr>
                <td valign="top" style="text-align:left;position: relative; <?php echo "top:" . $certificate[0]->footer_height . "px" ?>">
                    <?php echo $certificate[0]->left_footer; ?>
                </td>
                <td valign="top" style="text-align:center;position: relative; <?php echo "top:" . $certificate[0]->footer_height . "px" ?>">
                    <?php echo $certificate[0]->center_footer; ?>
                </td>
                <td valign="top" style="text-align:right;position: relative; <?php echo "top:" . $certificate[0]->footer_height . "px" ?>">
                    <?php echo $certificate[0]->right_footer; ?>
                </td>
            </tr>
        
        </table>
    </div>

<?php } ?>



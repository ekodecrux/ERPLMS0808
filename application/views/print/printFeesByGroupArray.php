<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); 

function numberToWords($num) {
    $ones = array(
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
        14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
        18 => 'Eighteen', 19 => 'Nineteen'
    );
    
    $tens = array(
        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'
    );
    
    $crore = 10000000;
    $lakh = 100000;
    $thousand = 1000;
    $hundred = 100;
    
    if ($num == 0) {
        return 'Zero';
    }
    
    $result = '';
    
    // Crores
    if ($num >= $crore) {
        $crores = floor($num / $crore);
        $result .= numberToWords($crores) . ' Crore ';
        $num %= $crore;
    }
    
    // Lakhs
    if ($num >= $lakh) {
        $lakhs = floor($num / $lakh);
        $result .= numberToWords($lakhs) . ' Lakh ';
        $num %= $lakh;
    }
    
    // Thousands
    if ($num >= $thousand) {
        $thousands = floor($num / $thousand);
        $result .= numberToWords($thousands) . ' Thousand ';
        $num %= $thousand;
    }
    
    // Hundreds
    if ($num >= $hundred) {
        $hundreds = floor($num / $hundred);
        $result .= numberToWords($hundreds) . ' Hundred ';
        $num %= $hundred;
    }
    
    // Tens and Ones
    if ($num > 0) {
        if ($num < 20) {
            $result .= $ones[$num];
        } else {
            $tensDigit = floor($num / 10);
            $onesDigit = $num % 10;
            $result .= $tens[$tensDigit];
            if ($onesDigit > 0) {
                $result .= ' ' . $ones[$onesDigit];
            }
        }
    }
    
    return trim($result);
}

// For decimal values (Rupees and Paise)
function amountToWords($amount) {
    $rupees = floor($amount);
    $paise = round(($amount - $rupees) * 100);
    
    $rupeesWords = numberToWords($rupees);
    $result = ucfirst($rupeesWords) . ' Rupees';
    
    if ($paise > 0) {
        $paiseWords = numberToWords($paise);
        $result .= ' and ' . ucfirst($paiseWords) . ' Paise';
    }
    
    return $result;
}
?>
<style type="text/css">
   @media print {
   .page-break { display: block; page-break-before: always; }
   }
   @media print {
   .page-break { display: block; page-break-before: always; }
   .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {float: left; } .col-sm-12 {width: 100%; } .col-sm-11 {width: 91.66666667%; } .col-sm-10 {width: 83.33333333%; } .col-sm-9 {width: 75%; } .col-sm-8 {width: 66.66666667%; } .col-sm-7 {width: 58.33333333%; } .col-sm-6 {width: 50%; } .col-sm-5 {width: 41.66666667%; } .col-sm-4 {width: 33.33333333%; } .col-sm-3 {width: 25%; } .col-sm-2 {width: 16.66666667%; } .col-sm-1 {width: 8.33333333%; } .col-sm-pull-12 {right: 100%; } } 
</style>
<html lang="en">
   <head>
      <title><?php echo $this->lang->line('fees_receipt'); ?></title>
      <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">
      <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/AdminLTE.min.css">
   </head>
   <body>
      <div class="container">
      <div class="row">
         
        <div id="content" class="col-lg-12 col-sm-12 ">
            <div class="invoice"  style="width: 100%;  padding:15px; border: 2px ridge black; ">
                <div class="row header ">
                    <div class="col-sm-12">
                        
                        <?php $img = ''; $footer = '';
                            
                        $mm = $this->db->select('is_tuitionfee')->from('fee_groups')->where('id', $feearray[1]->fee_group_id)->get()->row_array();
                              
                        if($mm['is_tuitionfee'] == 0){
                                
                            $img = $this->setting_model->get_otherfeeheader();
                            $footer = $this->setting_model->get_otherfeefooter(); 
                            
                        }else{
                                
                            $img = $this->setting_model->get_receiptheader();
                            $footer = $this->setting_model->get_receiptfooter();
                        
                        } ?>
                        
                        <img  src="<?php echo base_url(); ?>/uploads/print_headerfooter/student_receipt/<?php echo $img; ?>" style="height: 90px;width: 100%;">
                    
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-left">
                        <div class="col-md-12 text text-center" style="text-decoration: underline;">
                            <strong>FEE RECEIPT</strong> (STUDENT COPY)
                            <br>
                        </div>
                    </div>
                </div>
                <div class="row header text-center">
                  <div class="row">
                     <div class="col-xs-6 text-left">
                        <address>
                           <!-- commented on 20/01/26 -->
                           <!-- <?php if($invoice_setting['is_student_name'] == 1){ ?>
                           
                           <strong>Name:</strong> <?php  
                              echo $this->customlib->getFullName($feearray[0]->firstname, $feearray[0]->middlename,$feearray[0]->lastname,$sch_setting->middlename,$sch_setting->lastname);
                              
                              ?>
                           <br>
                           <?php } ?> -->
                           <!-- end -->
                           
                           <?php if($invoice_setting['is_father_name'] == 1){ ?>
                           
                           <strong>
                           Father Name:</strong> <?php echo $feearray[0]->father_name; ?>
                           
                           <?php } ?>

                           <?php if($invoice_setting['is_mother_name'] == 1){ ?>
                           <strong> <br>
                           Mother Name:</strong> <?php echo $feearray[0]->mother_name; ?>

                           <?php } ?>

                        </address>
                     </div>
                     <!-- commented on 20/01/26 -->
                     <!-- <div class="col-xs-6 text-left">
                        <address>
                           
                           <?php if($invoice_setting['is_admission_no'] == 1){ ?>
                           
                           <strong>Adm.No:</strong> <?php echo $feearray[0]->admission_no; ?>
                           <br>
                           <?php } ?>

                           
                           <strong><?php echo $this->lang->line('class'); ?>:</strong> <?php echo $feearray[0]->class; ?> ( <?php echo $feearray[0]->section; ?> )
                        </address>
                     </div> -->
                     <!-- end -->
                  </div>
                  <hr style="margin-top: 0px;margin-bottom: 0px;" />
                  <div class="row">
                     
                     <?php if (!empty($feearray)) { ?>
                     <!-- added on 29/01/26 -->
                     
                  <table class="table table-striped table-responsive" style="font-size:8pt;">
    <thead>
        <tr>
            <th>Name</th>
            <th>Admission No</th>
            <th>Class</th>
            <th><?php echo $this->lang->line('fees_group'); ?></th>
            <th>Fees Code</th>
            <th class="text-center">Rec.No.</th>
            <th class="text-center"><?php echo $this->lang->line('mode'); ?></th>
            <!-- <th class="text-center"><?php echo $this->lang->line('note'); ?></th> -->
            <th class="text-center"><?php echo $this->lang->line('date'); ?></th>
            <th>Discount</th>
            <th class="text-right"><?php echo $this->lang->line('paid'); ?></th>
        </tr>
    </thead>

    <tbody>
<?php
$total_amount = 0;
$total_deposite_amount = 0;
$total_fine_amount = 0;
$total_discount_amount = 0;
$total_balance_amount = 0;
$student_latest_notes = array(); // Array to store latest note for each student

if (empty($feearray)) {
?>
        <tr>
            <td colspan="11" class="text-danger text-center">
                <?php echo $this->lang->line('no_transaction_found'); ?>
            </td>
        </tr>
<?php
} else {

    /* ===============================
       GROUP FEES BY STUDENT
    =============================== */
    $studentWiseFees = [];
    foreach ($feearray as $f) {
        $studentWiseFees[$f->student_session_id][] = $f;
    }

    /* ===============================
       LOOP STUDENT WISE
    =============================== */
    foreach ($studentWiseFees as $studentFees) {

        $student = $studentFees[0];

        // Get student full name for notes
        $student_full_name = $this->customlib->getFullName(
            $student->firstname,
            $student->middlename,
            $student->lastname,
            $sch_setting->middlename,
            $sch_setting->lastname
        );

        foreach ($studentFees as $feeList) {

            if ($feeList->is_system) {
                $feeList->amount = $feeList->student_fees_master_amount;
            }

            $fee_paid = $fee_discount = $fee_fine = 0;

            if (!empty($feeList->amount_detail)) {
                $fee_deposits = json_decode($feeList->amount_detail);
                foreach ($fee_deposits as $d) {
                    $fee_paid += $d->amount;
                    $fee_discount += $d->amount_discount;
                    $fee_fine += $d->amount_fine;
                }
            }

            $feetype_balance = $feeList->amount - ($fee_paid + $fee_discount);

            $total_amount += $feeList->amount;
            $total_discount_amount += $fee_discount;
            $total_fine_amount += $fee_fine;
            $total_deposite_amount += $fee_paid;
            $total_balance_amount += $feetype_balance;

            /* ===============================
               PAYMENT ROWS
            =============================== */
            if (!empty($feeList->amount_detail)) {
                foreach ($fee_deposits as $pay) {

                    if (!in_array($pay->inv_no, $rec)) {
                        continue;
                    }
                    
                    // Collect note text with student name if it exists
                    // Store only the latest note for each student
                    if (!empty($pay->description)) {
                        // Get the transaction timestamp properly
                        $transaction_timestamp = strtotime($pay->date);
                        
                        // Format the date for display
                        $formatted_date = date(
                            $this->customlib->getSchoolDateFormat(),
                            $transaction_timestamp
                        );
                        
                        // Debug: Check if date is valid
                        if ($transaction_timestamp === false || $transaction_timestamp <= 0) {
                            // If date is invalid, use current date
                            $transaction_timestamp = time();
                            $formatted_date = date($this->customlib->getSchoolDateFormat(), $transaction_timestamp);
                        }
                        
                        // If student already has a note, check if this one is newer
                        if (isset($student_latest_notes[$student_full_name])) {
                            $existing_timestamp = $student_latest_notes[$student_full_name]['timestamp'];
                            
                            // Compare timestamps to keep only the latest
                            if ($transaction_timestamp > $existing_timestamp) {
                                $student_latest_notes[$student_full_name] = array(
                                    'note' => $pay->description,
                                    'timestamp' => $transaction_timestamp,
                                    'formatted_date' => $formatted_date,
                                    'admission_no' => $student->admission_no,
                                    'class' => $student->class . ' ' . $student->section
                                );
                            }
                        } else {
                            // First note for this student
                            $student_latest_notes[$student_full_name] = array(
                                'note' => $pay->description,
                                'timestamp' => $transaction_timestamp,
                                'formatted_date' => $formatted_date,
                                'admission_no' => $student->admission_no,
                                'class' => $student->class . ' ' . $student->section
                            );
                        }
                    }
?>
        <tr>
            <!-- NAME -->
            <td>
                <?php echo $student_full_name; ?>
            </td>

            <!-- ADMISSION NO -->
            <td><?php echo $student->admission_no; ?></td>

            <!-- CLASS -->
            <td><?php echo $student->class . ' ' . $student->section; ?></td>
            <!-- FEES code ICON -->
            <td class="text-left">
                <?php echo $feeList->name; ?>
                <?php if (!empty($feeList->code)) { ?>
                <?php } ?>
            </td>
            <!-- FEES GROUP ICON -->
            <!-- Fees Code -->
            <td class="text-left">
                <?php echo !empty($feeList->code) ? $feeList->code : '-'; ?>
            </td>

            <!-- RECEIPT NO -->
            <td class="text-center"><?php echo $pay->inv_no; ?></td>

            <!-- PAYMENT MODE -->
            <td class="text-center"><?php echo $pay->payment_mode; ?></td>

            <!-- NOTE -->
            <!-- <td class="text-center"><?php echo $pay->description; ?></td> -->

            <!-- DATE -->
            <td class="text-center">
                <?php
                // Format the date for display in table
                $display_date = date(
                    $this->customlib->getSchoolDateFormat(),
                    strtotime($pay->date)
                );
                echo $display_date;
                ?>
            </td>
            <!-- DISCOUNT -->
            <td class="text-right">
                <?php
                if (!empty($pay->amount_discount) && $pay->amount_discount > 0) {
                    echo $currency_symbol . number_format($pay->amount_discount, 2);
                } else {
                    echo '-';
                }
                ?>
            </td>

            <!-- PAID AMOUNT -->
            <td class="text-right">
                <?php echo $currency_symbol . number_format($pay->amount, 2); ?>
            </td>
        </tr>
<?php
                }
            }
        }
    }
}
?>

<?php if ($sch_setting->is_invoice_extra_option == 1) { ?>
    <!-- TOTALS ROW -->
    <tr style="font-weight:bold; border-top:2px solid #000;">
        <td colspan="11" class="text-left" style="padding-top:5px;padding-bottom:5px;">
            <span style="margin-right: 25px;">
                <strong>Total Paid:</strong>
                <?php echo $currency_symbol . number_format($total_deposite_amount, 2); ?>
            </span>

            <span style="margin-right: 25px;">
                <strong>Total Discount:</strong>
                <?php echo $currency_symbol . number_format($total_discount_amount, 2); ?>
            </span>

            <span>
                <strong>Total Due:</strong>
                <?php echo $currency_symbol . number_format($total_balance_amount, 2); ?>
            </span>
        </td>
    </tr>

    <!-- AMOUNT IN WORDS -->
    <tr style="font-style:italic;">
        <td colspan="11" class="text-left" style="padding-bottom: 5px;">
            <strong>Amount in Words:</strong> <?php echo amountToWords($total_deposite_amount); ?> Only
        </td>
    </tr>

    <!-- FIRST NOTE SECTION (After Amount in Words) - Show latest note for each student -->
    <?php if (!empty($student_latest_notes)): ?>
    <tr>
        <td colspan="11" class="text-left" style="padding-bottom: 5px;">
            <strong>Latest Notes:</strong><br>
            <?php foreach ($student_latest_notes as $student_name => $note_data): ?>
                • <strong><?php echo htmlspecialchars($student_name); ?> 
                (<?php echo htmlspecialchars($note_data['admission_no']); ?> - 
                <?php echo htmlspecialchars($note_data['class']); ?>):</strong> 
                <?php echo htmlspecialchars($note_data['note']); ?>
                <span style="color: #666; font-size: 7pt;">(Latest on <?php echo $note_data['formatted_date']; ?>)</span>
                <br>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php endif; ?>
<?php } ?>
    </tbody>
</table>
<!-- end -->
                     <?php } ?>
                  
                  </div>
                  <div class="row header ">
                     <div class="col-sm-12" style="text-align:right;">
                        <hr style="border-top: 2px solid black; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                     </div>
                     <div class="col-sm-12" style="text-align:left;">
                        <br><br>
                        <?php echo $footer; ?> 
                     </div>
                     <div class="col-sm-12" style="text-align:right;">
                        <strong style="text-align: right; padding-right: 50px;">   Cashier Sign</strong>
                        <br>
                     </div>
                  </div>
               </div>
            </div>
            <div id="content" class="col-lg-6 col-sm-12 " >
               <div class="invoice"  style="width: 100%; ">
                  <div class="row header ">
                     <div class="col-sm-12">
                        &nbsp; <br>
                        <hr style="border-top: 2px dotted red; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                        <br>
                     </div>
                  </div>
               </div>
            </div>
         </div>



        <!-- is_duplicate_fees_invoice -->
         
        <?php if ($settinglist[0]['is_duplicate_fees_invoice']==0) {  ?>
         
         <div id="content" class="col-lg-12 col-sm-12 ">
            <div class="invoice"  style="width: 100%;  padding:15px; border: 2px ridge black; ">
                <div class="row header ">
                    <div class="col-sm-12">
                        
                        <?php $img = ''; $footer = '';
                            
                        $mm = $this->db->select('is_tuitionfee')->from('fee_groups')->where('id', $feearray[1]->fee_group_id)->get()->row_array();
                              
                        if($mm['is_tuitionfee'] == 0){
                                
                            $img = $this->setting_model->get_otherfeeheader();
                            $footer = $this->setting_model->get_otherfeefooter(); 
                            
                        }else{
                                
                            $img = $this->setting_model->get_receiptheader();
                            $footer = $this->setting_model->get_receiptfooter();
                        
                        } ?>
                        
                        <img  src="<?php echo base_url(); ?>/uploads/print_headerfooter/student_receipt/<?php echo $img; ?>" style="height: 90px;width: 100%;">
                    
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-left">
                        <div class="col-md-12 text text-center" style="text-decoration: underline;">
                            <strong>FEE RECEIPT</strong> (OFFICE COPY)
                            <br>
                        </div>
                    </div>
                </div>
                <div class="row header text-center">
                  <div class="row">
                     <div class="col-xs-6 text-left">
                        <address>
                           <!-- commented on 20/01/26 -->
                           <!-- <?php if($invoice_setting['is_student_name'] == 1){ ?>

                           <strong>Name:</strong> 
                           <?php echo $this->customlib->getFullName($feearray[0]->firstname, $feearray[0]->middlename,$feearray[0]->lastname,$sch_setting->middlename,$sch_setting->lastname); ?>
                           <br>
                           <?php } ?> -->
                           <!-- end -->
                           
                           <?php if($invoice_setting['is_father_name'] == 1){ ?>
                           
                           <strong>Father Name:</strong> <?php echo $feearray[0]->father_name; ?>
                           
                           <?php } ?>

                           <?php if($invoice_setting['is_mother_name'] == 1){ ?>
                           
                           <strong> <br>
                           Mother Name:</strong> <?php echo $feearray[0]->mother_name; ?>
                           
                           <?php } ?>

                        </address>
                     </div>
                     <!-- commented on 20/01/26 -->
                     <!-- <div class="col-xs-6 text-left">
                        <address>
                           
                           <?php if($invoice_setting['is_admission_no'] == 1){ ?>
                           
                           <strong>Adm.No:</strong> <?php echo $feearray[0]->admission_no; ?>
                           <br>
                           <?php } ?>

                           
                           <strong><?php echo $this->lang->line('class'); ?>:</strong> <?php echo $feearray[0]->class; ?> ( <?php echo $feearray[0]->section; ?> )
                        </address>
                     </div> -->
                     <!-- end -->
                  </div>
                  <hr style="margin-top: 0px;margin-bottom: 0px;" />
                  <div class="row">
                     <?php if (!empty($feearray)) { ?>
                     <!-- added on 29/01/26 -->
                     <table class="table table-striped table-responsive" style="font-size:8pt;">
    <thead>
        <tr>
            <th>Name</th>
            <th>Admission No</th>
            <th>Class</th>
            <th><?php echo $this->lang->line('fees_group'); ?></th>
            <th>Fees Code</th>
            <th class="text-center">Rec.No.</th>
            <th class="text-center"><?php echo $this->lang->line('mode'); ?></th>
            <!-- <th class="text-center"><?php echo $this->lang->line('note'); ?></th> -->
            <th class="text-center"><?php echo $this->lang->line('date'); ?></th>
            <th>Discount</th>
            <th class="text-right"><?php echo $this->lang->line('paid'); ?></th>
        </tr>
    </thead>

    <tbody>
<?php
$total_amount = 0;
$total_deposite_amount = 0;
$total_fine_amount = 0;
$total_discount_amount = 0;
$total_balance_amount = 0;
$student_latest_notes = array(); // Array to store latest note for each student

if (empty($feearray)) {
?>
        <tr>
            <td colspan="11" class="text-danger text-center">
                <?php echo $this->lang->line('no_transaction_found'); ?>
            </td>
        </tr>
<?php
} else {

    /* ===============================
       GROUP FEES BY STUDENT
    =============================== */
    $studentWiseFees = [];
    foreach ($feearray as $f) {
        $studentWiseFees[$f->student_session_id][] = $f;
    }

    /* ===============================
       LOOP STUDENT WISE
    =============================== */
    foreach ($studentWiseFees as $studentFees) {

        $student = $studentFees[0];

        // Get student full name for notes
        $student_full_name = $this->customlib->getFullName(
            $student->firstname,
            $student->middlename,
            $student->lastname,
            $sch_setting->middlename,
            $sch_setting->lastname
        );

        foreach ($studentFees as $feeList) {

            if ($feeList->is_system) {
                $feeList->amount = $feeList->student_fees_master_amount;
            }

            $fee_paid = $fee_discount = $fee_fine = 0;

            if (!empty($feeList->amount_detail)) {
                $fee_deposits = json_decode($feeList->amount_detail);
                foreach ($fee_deposits as $d) {
                    $fee_paid += $d->amount;
                    $fee_discount += $d->amount_discount;
                    $fee_fine += $d->amount_fine;
                }
            }

            $feetype_balance = $feeList->amount - ($fee_paid + $fee_discount);

            $total_amount += $feeList->amount;
            $total_discount_amount += $fee_discount;
            $total_fine_amount += $fee_fine;
            $total_deposite_amount += $fee_paid;
            $total_balance_amount += $feetype_balance;

            /* ===============================
               PAYMENT ROWS
            =============================== */
            if (!empty($feeList->amount_detail)) {
                foreach ($fee_deposits as $pay) {

                    if (!in_array($pay->inv_no, $rec)) {
                        continue;
                    }
                    
                    // Collect note text with student name if it exists
                    // Store only the latest note for each student
                    if (!empty($pay->description)) {
                        // Get the transaction timestamp properly
                        $transaction_timestamp = strtotime($pay->date);
                        
                        // Format the date for display
                        $formatted_date = date(
                            $this->customlib->getSchoolDateFormat(),
                            $transaction_timestamp
                        );
                        
                        // Debug: Check if date is valid
                        if ($transaction_timestamp === false || $transaction_timestamp <= 0) {
                            // If date is invalid, use current date
                            $transaction_timestamp = time();
                            $formatted_date = date($this->customlib->getSchoolDateFormat(), $transaction_timestamp);
                        }
                        
                        // If student already has a note, check if this one is newer
                        if (isset($student_latest_notes[$student_full_name])) {
                            $existing_timestamp = $student_latest_notes[$student_full_name]['timestamp'];
                            
                            // Compare timestamps to keep only the latest
                            if ($transaction_timestamp > $existing_timestamp) {
                                $student_latest_notes[$student_full_name] = array(
                                    'note' => $pay->description,
                                    'timestamp' => $transaction_timestamp,
                                    'formatted_date' => $formatted_date,
                                    'admission_no' => $student->admission_no,
                                    'class' => $student->class . ' ' . $student->section
                                );
                            }
                        } else {
                            // First note for this student
                            $student_latest_notes[$student_full_name] = array(
                                'note' => $pay->description,
                                'timestamp' => $transaction_timestamp,
                                'formatted_date' => $formatted_date,
                                'admission_no' => $student->admission_no,
                                'class' => $student->class . ' ' . $student->section
                            );
                        }
                    }
?>
        <tr>
            <!-- NAME -->
            <td>
                <?php echo $student_full_name; ?>
            </td>

            <!-- ADMISSION NO -->
            <td><?php echo $student->admission_no; ?></td>

            <!-- CLASS -->
            <td><?php echo $student->class . ' ' . $student->section; ?></td>
            <!-- FEES code ICON -->
            <td class="text-left">
                <?php echo $feeList->name; ?>
                <?php if (!empty($feeList->code)) { ?>
                <?php } ?>
            </td>
            <!-- FEES GROUP ICON -->
            <!-- Fees Code -->
            <td class="text-left">
                <?php echo !empty($feeList->code) ? $feeList->code : '-'; ?>
            </td>

            <!-- RECEIPT NO -->
            <td class="text-center"><?php echo $pay->inv_no; ?></td>

            <!-- PAYMENT MODE -->
            <td class="text-center"><?php echo $pay->payment_mode; ?></td>

            <!-- NOTE -->
            <!-- <td class="text-center"><?php echo $pay->description; ?></td> -->

            <!-- DATE -->
            <td class="text-center">
                <?php
                // Format the date for display in table
                $display_date = date(
                    $this->customlib->getSchoolDateFormat(),
                    strtotime($pay->date)
                );
                echo $display_date;
                ?>
            </td>
            <!-- DISCOUNT -->
            <td class="text-right">
                <?php
                if (!empty($pay->amount_discount) && $pay->amount_discount > 0) {
                    echo $currency_symbol . number_format($pay->amount_discount, 2);
                } else {
                    echo '-';
                }
                ?>
            </td>

            <!-- PAID AMOUNT -->
            <td class="text-right">
                <?php echo $currency_symbol . number_format($pay->amount, 2); ?>
            </td>
        </tr>
<?php
                }
            }
        }
    }
}
?>

<?php if ($sch_setting->is_invoice_extra_option == 1) { ?>
    <!-- TOTALS ROW -->
    <tr style="font-weight:bold; border-top:2px solid #000;">
        <td colspan="11" class="text-left" style="padding-top:5px;padding-bottom:5px;">
            <span style="margin-right: 25px;">
                <strong>Total Paid:</strong>
                <?php echo $currency_symbol . number_format($total_deposite_amount, 2); ?>
            </span>

            <span style="margin-right: 25px;">
                <strong>Total Discount:</strong>
                <?php echo $currency_symbol . number_format($total_discount_amount, 2); ?>
            </span>

            <span>
                <strong>Total Due:</strong>
                <?php echo $currency_symbol . number_format($total_balance_amount, 2); ?>
            </span>
        </td>
    </tr>

    <!-- AMOUNT IN WORDS -->
    <tr style="font-style:italic;">
        <td colspan="11" class="text-left" style="padding-bottom: 5px;">
            <strong>Amount in Words:</strong> <?php echo amountToWords($total_deposite_amount); ?> Only
        </td>
    </tr>

    <!-- FIRST NOTE SECTION (After Amount in Words) - Show latest note for each student -->
    <?php if (!empty($student_latest_notes)): ?>
    <tr>
        <td colspan="11" class="text-left" style="padding-bottom: 5px;">
            <strong>Latest Notes:</strong><br>
            <?php foreach ($student_latest_notes as $student_name => $note_data): ?>
                • <strong><?php echo htmlspecialchars($student_name); ?> 
                (<?php echo htmlspecialchars($note_data['admission_no']); ?> - 
                <?php echo htmlspecialchars($note_data['class']); ?>):</strong> 
                <?php echo htmlspecialchars($note_data['note']); ?>
                <span style="color: #666; font-size: 7pt;">(Latest on <?php echo $note_data['formatted_date']; ?>)</span>
                <br>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php endif; ?>
<?php } ?>
    </tbody>
</table>
<!-- end -->
                     <?php
                        }
                        ?>
                  </div>
                  <div class="row header ">
                     <div class="col-sm-12" style="text-align:right;">
                        <hr style="border-top: 2px solid black; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                     </div>
                     <div class="col-sm-12" style="text-align:left;">
                        <br><br>
                        <?php echo $footer; ?> 
                     </div>
                     <div class="col-sm-12" style="text-align:right;">
                        <strong style="text-align: right; padding-right: 50px;">   Cashier Sign</strong>
                        <br>
                     </div>
                  </div>
               </div>
            </div>
            <div id="content" class="col-lg-6 col-sm-12 " >
               <div class="invoice"  style="width: 100%; ">
                  <div class="row header ">
                     <div class="col-sm-12">
                        &nbsp; <br>
                        <hr style="border-top: 2px dotted red; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                        <br>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         
        <?php } ?>

        <!-- is_duplicate_fees_invoice -->

      </div>
   </body>
</html>
<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<style type="text/css">
   .page-break  { display: block; page-break-before: always; }
   @media print {
   .page-break  { display: block; page-break-before: always; }
   .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
   float: left;
   }
   .col-sm-12 {
   width: 100%;
   }
   .col-sm-11 {
   width: 91.66666667%;
   }
   .col-sm-10 {
   width: 83.33333333%;
   }
   .col-sm-9 {
   width: 75%;
   }
   .col-sm-8 {
   width: 66.66666667%;
   }
   .col-sm-7 {
   width: 58.33333333%;
   }
   .col-sm-6 {
   width: 50%;
   }
   .col-sm-5 {
   width: 41.66666667%;
   }
   .col-sm-4 {
   width: 33.33333333%;
   }
   .col-sm-3 {
   width: 25%;
   }
   .col-sm-2 {
   width: 16.66666667%;
   }
   .col-sm-1 {
   width: 8.33333333%;
   }
   .col-sm-pull-12 {
   right: 100%;
   }
   .col-sm-pull-11 {
   right: 91.66666667%;
   }
   .col-sm-pull-10 {
   right: 83.33333333%;
   }
   .col-sm-pull-9 {
   right: 75%;
   }
   .col-sm-pull-8 {
   right: 66.66666667%;
   }
   .col-sm-pull-7 {
   right: 58.33333333%;
   }
   .col-sm-pull-6 {
   right: 50%;
   }
   .col-sm-pull-5 {
   right: 41.66666667%;
   }
   .col-sm-pull-4 {
   right: 33.33333333%;
   }
   .col-sm-pull-3 {
   right: 25%;
   }
   .col-sm-pull-2 {
   right: 16.66666667%;
   }
   .col-sm-pull-1 {
   right: 8.33333333%;
   }
   .col-sm-pull-0 {
   right: auto;
   }
   .col-sm-push-12 {
   left: 100%;
   }
   .col-sm-push-11 {
   left: 91.66666667%;
   }
   .col-sm-push-10 {
   left: 83.33333333%;
   }
   .col-sm-push-9 {
   left: 75%;
   }
   .col-sm-push-8 {
   left: 66.66666667%;
   }
   .col-sm-push-7 {
   left: 58.33333333%;
   }
   .col-sm-push-6 {
   left: 50%;
   }
   .col-sm-push-5 {
   left: 41.66666667%;
   }
   .col-sm-push-4 {
   left: 33.33333333%;
   }
   .col-sm-push-3 {
   left: 25%;
   }
   .col-sm-push-2 {
   left: 16.66666667%;
   }
   .col-sm-push-1 {
   left: 8.33333333%;
   }
   .col-sm-push-0 {
   left: auto;
   }
   .col-sm-offset-12 {
   margin-left: 100%;
   }
   .col-sm-offset-11 {
   margin-left: 91.66666667%;
   }
   .col-sm-offset-10 {
   margin-left: 83.33333333%;
   }
   .col-sm-offset-9 {
   margin-left: 75%;
   }
   .col-sm-offset-8 {
   margin-left: 66.66666667%;
   }
   .col-sm-offset-7 {
   margin-left: 58.33333333%;
   }
   .col-sm-offset-6 {
   margin-left: 50%;
   }
   .col-sm-offset-5 {
   margin-left: 41.66666667%;
   }
   .col-sm-offset-4 {
   margin-left: 33.33333333%;
   }
   .col-sm-offset-3 {
   margin-left: 25%;
   }
   .col-sm-offset-2 {
   margin-left: 16.66666667%;
   }
   .col-sm-offset-1 {
   margin-left: 8.33333333%;
   }
   .col-sm-offset-0 {
   margin-left: 0%;
   }
   .visible-xs {
   display: none !important;
   }
   .hidden-xs {
   display: block !important;
   }
   table.hidden-xs {
   display: table;
   }
   tr.hidden-xs {
   display: table-row !important;
   }
   th.hidden-xs,
   td.hidden-xs {
   display: table-cell !important;
   }
   .hidden-xs.hidden-print {
   display: none !important;
   }
   .hidden-sm {
   display: none !important;
   }
   .visible-sm {
   display: block !important;
   }
   table.visible-sm {
   display: table;
   }
   tr.visible-sm {
   display: table-row !important;
   }
   th.visible-sm,
   td.visible-sm {
   display: table-cell !important;
   }
   }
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
            
            <div id="content" class="col-lg-6 col-sm-12 " >
               <div class="invoice"  style="width: 100%;  padding:5px; border: 2px ridge black; ">
                  <div class="row header ">
                     <div class="col-sm-12">
                        <?php
                           $img = '';
                               $footer = '';
                                $mm = $this->db->select('is_tuitionfee')->from('fee_groups')->where('id', $feeList->fee_group_id)->get()->row_array();
                               if($mm['is_tuitionfee'] == 0){
                                  $img = $this->setting_model->get_otherfeeheader();
                                  $footer = $this->setting_model->get_otherfeefooter(); 
                               }else{
                                  $img = $this->setting_model->get_receiptheader();
                                  $footer = $this->setting_model->get_receiptfooter();
                           
                               }
                           ?>
                        <img  src="<?php echo base_url(); ?>/uploads/print_headerfooter/student_receipt/<?php echo $img ?>" style="height: 100px;width: 100%;">
                        <?php
                           ?>
                     </div>
                  </div>
                  <?php   
                     $total_amount = 0;
                     $total_deposite_amount = 0;
                     $total_fine_amount = 0;
                     $total_discount_amount = 0;
                     $total_balance_amount = 0;
                     $alot_fee_discount = 0;
                     
                     foreach ($student_due_fee as $key => $fee) {
                     
                         foreach ($fee->fees as $fee_key => $fee_value) {
                             $fee_paid = 0;
                             $fee_discount = 0;
                             $fee_fine = 0;
                     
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
                         ?> 
                  <div class="row">
                     <div class="col-xs-12 text-left">
                        <div class="col-md-12 text text-center" style="text-decoration: underline;">
                           <strong>FEE RECEIPT</strong> (STUDENT COPY) <?php echo $this->setting_model->getCurrentSessionName();   ?>
                           <br>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-xs-6 text-left">
                        <address>
                           
                           <?php if($invoice_setting['is_student_name'] == 1){ ?>
                           
                           <strong>Name:</strong> <?php  echo $this->customlib->getFullName($feeList->firstname,$feeList->middlename,$feeList->lastname,$sch_setting->middlename,$sch_setting->lastname);  ?>
                           
                           <?php } ?>

                           <br>
                           <strong>
                           
                           <?php if($invoice_setting['is_father_name'] == 1){ ?>
                           
                           Father Name:</strong> <?php echo $student['father_name']; ?>
                           <br>
                           <?php } ?>
                           
                           <?php if($invoice_setting['is_mother_name'] == 1){ ?>
                           
                           <strong> Mother Name:</strong> <?php echo $student['mother_name']; ?>
                           
                           <?php } ?>

                        </address>
                     </div>
                     <div class="col-xs-6 text-left">
                        <address>
                           <strong><?php echo $this->lang->line('payment_id'); ?># </strong><?php echo $sub_invoice_id; ?>
                           <br>
                           
                           <?php if($invoice_setting['is_admission_no'] == 1){ ?>
                           
                           <strong>Adm.No:</strong> <?php echo $student['admission_no']; ?>
                           <br>                           
                           <?php } ?>

                           <strong><?php echo $this->lang->line('class'); ?>:</strong> <?php echo $feeList->class; ?> <?php echo $feeList->section; ?>
                        </address>
                     </div>
                  </div>
                  <div class="row">
                     <?php
                        if (!empty($feeList)) {
                            ?>
                     <table class="table table-striped table-responsive" style="font-size: 8pt;">
                        <thead>
                           <tr>
                              <th class="text text-left"><?php echo $this->lang->line('fees_code'); ?></th>
                              <th class="text text-left"><?php echo $this->lang->line('date'); ?></th>
                              <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th>
                              <th class="text text-left"><?php echo $this->lang->line('note'); ?></th>
                              <!--    <th class="text text-left"><?php echo $this->lang->line('discount'); ?></th> -->
                              <th class="text text-left"><?php echo $this->lang->line('fine'); ?></th>
                              <th class="text text-left">Paid <?php echo $this->lang->line('amount'); ?></th>
                              <!-- <th><?php echo $this->lang->line('fees_group'); ?></th>
                                 -->
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $amount = 0;
                              $discount = 0;
                              $fine = 0;
                              $total = 0;
                              $grd_total = 0;
                              if (empty($feeList)) {
                                  ?>
                           <tr>
                              <td colspan="11" class="text-danger text-center">
                                 <?php echo $this->lang->line('no_transaction_found'); ?>
                              </td>
                           </tr>
                           <?php
                              } else {
                                  $count = 1;
                              
                                  $a = json_decode($feeList->amount_detail);
                                  foreach($a as $ass){
                                      if($ass->inv_no==$sub_invoice_id){
                                          $record = $ass;
                                          
                                      }
                                  }
                                  
                                  
                                  
                                  ?>
                           <tr>
                              <hr style="border-top: 2px solid black; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                           </tr>
                           <tr>
                              <td class="text text-left">
                                 <?php echo rtrim($feeList->code,$feeList->student_id); ?>
                              </td>
                              <td class="text text-left">
                                 <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($record->date)); ?>
                              </td>
                              <td class="text text-left">
                                 <?php echo $record->payment_mode; ?>
                              </td>
                              <td class="text text-left">
                                 <?php echo $record->description; ?>
                              </td>
                              <!--    <td class="text text-left">
                                 <?php
                                    $amount_discount = number_format($record->amount_discount, 2, '.', '');
                                    echo $currency_symbol . $amount_discount;
                                    ?>
                                 </td> -->
                              <td class="text text-left">
                                 <?php
                                    $amount_fine = number_format($record->amount_fine, 2, '.', '');
                                    echo $currency_symbol . $amount_fine;
                                    ?>
                              </td>
                              <td class="text text-left">
                                 <?php
                                    $amount = number_format($record->amount, 2, '.', '');
                                    echo $currency_symbol . $amount;
                                    ?>
                              </td>
                              <!--                 <td>
                                 <?php echo ltrim($feeList->name,$feeList->student_id); ?>
                                 </td>
                                 -->
                           </tr>
                           <tr>
                              <hr style="border-top: 2px solid black; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                           </tr>
                           <?php
                              }
                              //      echo '<pre>';print_r($feeList);die;
                              $report=$this->studentfeemaster_model->getStudentFees($feeList->student_session_id);;
                              //  echo '<pre>';print_r($report);die;
                              $TotalPaid=$TotalDisc=$TotalFee=array();
                              
                              foreach($report as $collect){
                                   
                                   
                                  foreach($collect->fees as $coll){
                                       if($feeList->fee_group_id == $coll->fee_groups_id)
                                  {
                                      //echo '<pre>';print_r($coll);die;
                                  $TotalFee[] = $coll->amount;
                                    if (!empty($coll->amount_detail)) {
                                      $fee_deposits = json_decode(($coll->amount_detail));
                                      //echo '<pre>';print_r($fee_deposits);die;
                                      foreach($fee_deposits as $colls){
                                      $TotalDisc[] = $colls->amount_discount;
                                      $TotalPaid[] = $colls->amount;
                                      }}
                                  }
                                  }
                                    
                              
                              }
                              //  echo '<pre>';print_r($TotalFee);die;
                              ?>
                           <?php
 ?><?php if ($sch_setting->is_invoice_extra_option == 1) { ?>
  <tr>
                              <td><strong>Total Fee:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalFee), 2, '.', '')) ?></td>
                              <!--   <td>
                                 <strong>Discount:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalDisc), 2, '.', '')) ?></td> -->
                              <td>
                                 <strong>Total Paid:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalPaid), 2, '.', ''))?>
                              </td>
                              <td >
                                 <strong>Total Due:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalFee) - array_sum($TotalPaid)-array_sum($TotalDisc), 2, '.', '')) ?>
                              </td>
                           </tr>
                         <?php }?>
                        </tbody>
                     </table>
                     <?php
                        }
                        ?>
                  </div>
                  <div class="row header ">
                     <div class="col-sm-12" style="text-align:right;">
                        <hr style="border-top: 2px solid black; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                     </div>
                     <div class="col-sm-12">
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
            
            <?php if ($settinglist[0]['is_duplicate_fees_invoice']) { ?>

            <div id="content" class="col-lg-6 col-sm-12 " >
               <div class="invoice"  style="width: 100%;  padding:5px; border: 2px ridge black; ">
                  <div class="row header ">
                     <div class="col-sm-12">
                        <?php
                           $img = '';
                               $footer = '';
                                $mm = $this->db->select('is_tuitionfee')->from('fee_groups')->where('id', $feeList->fee_group_id)->get()->row_array();
                               if($mm['is_tuitionfee'] == 0){
                                  $img = $this->setting_model->get_otherfeeheader();
                                  $footer = $this->setting_model->get_otherfeefooter(); 
                               }else{
                                  $img = $this->setting_model->get_receiptheader();
                                  $footer = $this->setting_model->get_receiptfooter();
                           
                               }
                           ?>
                        <img  src="<?php echo base_url(); ?>/uploads/print_headerfooter/student_receipt/<?php echo $img ?>" style="height: 100px;width: 100%;">
                        <?php
                           ?>
                     </div>
                  </div>
                  <?php   
                     $total_amount = 0;
                     $total_deposite_amount = 0;
                     $total_fine_amount = 0;
                     $total_discount_amount = 0;
                     $total_balance_amount = 0;
                     $alot_fee_discount = 0;
                     
                     foreach ($student_due_fee as $key => $fee) {
                     
                         foreach ($fee->fees as $fee_key => $fee_value) {
                             $fee_paid = 0;
                             $fee_discount = 0;
                             $fee_fine = 0;
                     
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
                         ?> 
                  <div class="row">
                     <div class="col-xs-12 text-left">
                        <div class="col-md-12 text text-center" style="text-decoration: underline;">
                           <strong>FEE RECEIPT</strong> (OFFICE COPY) <?php echo $this->setting_model->getCurrentSessionName();   ?>
                           <br>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-xs-6 text-left">
                        <address>
                           <strong><?php echo $this->lang->line('payment_id'); ?># </strong><?php echo $sub_invoice_id; ?>
                           <br>
                           <?php if($invoice_setting['is_admission_no'] == 1){ ?>
                           <strong>Adm.No:</strong> <?php echo $student['admission_no']; ?>
                           <br>
                           <?php } ?>
                           
                           <strong><?php echo $this->lang->line('class'); ?>:</strong> <?php echo $feeList->class; ?> <?php echo $feeList->section; ?>
                        </address>
                     </div>
                     <div class="col-xs-6 text-left">
                        <address>
                           <?php if($invoice_setting['is_student_name'] == 1){ ?>

                           <strong>Name:</strong> <?php  echo $this->customlib->getFullName($feeList->firstname,$feeList->middlename,$feeList->lastname,$sch_setting->middlename,$sch_setting->lastname);  ?>
                           <br>
                           
                           <?php } ?>

                           <?php if($invoice_setting['is_father_name'] == 1){ ?>
                           
                           <strong>
                           Father Name:</strong> <?php echo $student['father_name']; ?>
                           
                           <?php } ?>

                           <?php if($invoice_setting['is_mother_name'] == 1){ ?>
                           <strong>
                           <br>  Mother Name:</strong> <?php echo $student['mother_name']; ?>
                           
                           <?php } ?>

                        </address>
                     </div>
                  </div>
                  <div class="row">
                     <?php
                        if (!empty($feeList)) {
                            ?>
                     <table class="table table-striped table-responsive" style="font-size: 8pt;">
                        <thead>
                           <tr>
                              <th class="text text-left"><?php echo $this->lang->line('fees_code'); ?></th>
                              <th class="text text-left"><?php echo $this->lang->line('date'); ?></th>
                              <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th>
                              <th class="text text-left"><?php echo $this->lang->line('note'); ?></th>
                              <!-- <th class="text text-left"><?php echo $this->lang->line('discount'); ?></th> -->
                              <th class="text text-left"><?php echo $this->lang->line('fine'); ?></th>
                              <th class="text text-left">Paid <?php echo $this->lang->line('amount'); ?></th>
                              <!-- <th><?php echo $this->lang->line('fees_group'); ?></th>
                                 -->
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $amount = 0;
                              $discount = 0;
                              $fine = 0;
                              $total = 0;
                              $grd_total = 0;
                              if (empty($feeList)) {
                                  ?>
                           <tr>
                              <td colspan="11" class="text-danger text-center">
                                 <?php echo $this->lang->line('no_transaction_found'); ?>
                              </td>
                           </tr>
                           <?php
                              } else {
                                  $count = 1;
                              
                                  $a = json_decode($feeList->amount_detail);
                                  foreach($a as $ass){
                                      if($ass->inv_no==$sub_invoice_id){
                                          $record = $ass;
                                          
                                      }
                                  }
                                  
                                  
                                  
                                  ?>
                           <tr>
                              <hr style="border-top: 2px solid black; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                           </tr>
                           <tr>
                              <td class="text text-left">
                                 <?php echo rtrim($feeList->code,$feeList->student_id); ?>
                              </td>
                              <td class="text text-left">
                                 <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($record->date)); ?>
                              </td>
                              <td class="text text-left">
                                 <?php echo $record->payment_mode; ?>
                              </td>
                              <td class="text text-left">
                                 <?php echo $record->description; ?>
                              </td>
                              <!--   <td class="text text-left">
                                 <?php
                                    $amount_discount = number_format($record->amount_discount, 2, '.', '');
                                    echo $currency_symbol . $amount_discount;
                                    ?>
                                 </td>-->
                              <td class="text text-left">
                                 <?php
                                    $amount_fine = number_format($record->amount_fine, 2, '.', '');
                                    echo $currency_symbol . $amount_fine;
                                    ?>
                              </td>
                              <td class="text text-left">
                                 <?php
                                    $amount = number_format($record->amount, 2, '.', '');
                                    echo $currency_symbol . $amount;
                                    ?>
                              </td>
                              <!--                 <td>
                                 <?php echo ltrim($feeList->name,$feeList->student_id); ?>
                                 </td>
                                 -->
                           </tr>
                           <tr>
                              <hr style="border-top: 2px solid black; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                           </tr>
                           <?php
                              }
                              //      echo '<pre>';print_r($feeList);die;
                              $report=$this->studentfeemaster_model->getStudentFees($feeList->student_session_id);;
                              //  echo '<pre>';print_r($report);die;
                              $TotalPaid=$TotalDisc=$TotalFee=array();
                              
                              foreach($report as $collect){
                                   
                                   
                                  foreach($collect->fees as $coll){
                                       if($feeList->fee_group_id == $coll->fee_groups_id)
                                  {
                                      //echo '<pre>';print_r($coll);die;
                                  $TotalFee[] = $coll->amount;
                                    if (!empty($coll->amount_detail)) {
                                      $fee_deposits = json_decode(($coll->amount_detail));
                                      //echo '<pre>';print_r($fee_deposits);die;
                                      foreach($fee_deposits as $colls){
                                      $TotalDisc[] = $colls->amount_discount;
                                      $TotalPaid[] = $colls->amount;
                                      }}
                                  }
                                  }
                                    
                              
                              }
                              //  echo '<pre>';print_r($TotalFee);die;
                              ?>
                            <?php
 ?><?php if ($sch_setting->is_invoice_extra_option == 1) { ?>
  <tr>
                              <td><strong>Total Fee:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalFee), 2, '.', '')) ?></td>
                              <!--     <td>
                                 <strong>Discount:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalDisc), 2, '.', '')) ?></td> -->
                              <td>
                                 <strong>Total Paid:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalPaid), 2, '.', ''))?>
                              </td>
                              <td >
                                 <strong>Total Due:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalFee) - array_sum($TotalPaid)-array_sum($TotalDisc), 2, '.', '')) ?>
                              </td>
                           </tr>
                         <?php }?>
                        </tbody>
                     </table>
                     <?php
                        }
                        ?>
                  </div>
                  <div class="row header ">
                     <div class="col-sm-12" style="text-align:right;">
                        <hr style="border-top: 2px solid black; margin-top: 0px;margin-bottom: 0px;width:100%;" />
                     </div>
                     <div class="col-sm-12">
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

            <?php } ?>
         
         </div>
      </div>
      </div>
      <div class="clearfix"></div>
      <footer>           
      </footer>
   </body>
</html>
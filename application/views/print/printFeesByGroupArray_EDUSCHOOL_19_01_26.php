<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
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
                           
                           <?php if($invoice_setting['is_student_name'] == 1){ ?>
                           
                           <strong>Name:</strong> <?php  
                              echo $this->customlib->getFullName($feearray[0]->firstname, $feearray[0]->middlename,$feearray[0]->lastname,$sch_setting->middlename,$sch_setting->lastname);
                              
                              ?>
                           <br>
                           <?php } ?>
                           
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
                     <div class="col-xs-6 text-left">
                        <address>
                           
                           <?php if($invoice_setting['is_admission_no'] == 1){ ?>
                           
                           <strong>Adm.No:</strong> <?php echo $feearray[0]->admission_no; ?>
                           <br>
                           <?php } ?>

                           
                           <strong><?php echo $this->lang->line('class'); ?>:</strong> <?php echo $feearray[0]->class; ?> ( <?php echo $feearray[0]->section; ?> )
                        </address>
                     </div>
                  </div>
                  <hr style="margin-top: 0px;margin-bottom: 0px;" />
                  <div class="row">
                     
                     <?php if (!empty($feearray)) { ?>
                     
                     <table class="table table-striped table-responsive" style="font-size: 8pt;">
                        <thead>
                           <th><?php echo $this->lang->line('fees_group'); ?></th>
                           <th  class="text text-center">Rec.No.</th>
                           <th  class="text text-center"><?php echo $this->lang->line('mode'); ?></th>
                           <th  class="text text-center"><?php echo $this->lang->line('note'); ?></th>
                           <th  class=""><?php echo $this->lang->line('date'); ?></th>
                           <th  class="text text-right"><?php echo $this->lang->line('paid'); ?></th>
                           <!-- <th><?php echo $this->lang->line('fees_code'); ?></th>
                              <th  class=""><?php echo $this->lang->line('due_date'); ?></th>
                              <th class=""><?php echo $this->lang->line('status'); ?></th>
                              <th  class="text text-right"><?php echo $this->lang->line('amount'); ?></th>
                              <th  class="text text-right"><?php echo $this->lang->line('fine'); ?></th>
                              <th class="text text-right" ><?php echo $this->lang->line('discount'); ?></th>
                              <th  class="text text-right"><?php echo $this->lang->line('balance'); ?></th>
                              <th></th>-->    
                        </thead>
                        <tbody>
                           <?php
                              $total_amount = 0;
                              $total_deposite_amount = 0;
                              $total_fine_amount = 0;
                              $total_discount_amount = 0;
                              $total_balance_amount = 0;
                              $alot_fee_discount = 0;
                              if (empty($feearray)) {
                                  ?>
                           <tr>
                              <td colspan="11" class="text-danger text-center">
                                 <?php echo $this->lang->line('no_transaction_found'); ?>
                              </td>
                           </tr>
                           <?php
                              } else {
                              
                              
                                  $arr = array();
                                  foreach ($feearray as $fee_key => $feeList) {
                                      array_push($arr, $feeList->fee_groups_id);
                                      if ($feeList->is_system) {
                                          $feeList->amount = $feeList->student_fees_master_amount;
                                      }
                              
                                      $fee_discount = 0;
                                      $fee_paid = 0;
                                      $fee_fine = 0;
                                      if (!empty($feeList->amount_detail)) {
                                          $fee_deposits = json_decode(($feeList->amount_detail));
                              
                                          foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                              $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                              $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                              $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                          }
                                      }
                                      $feetype_balance = $feeList->amount - ($fee_paid + $fee_discount);
                                      $total_amount = $total_amount + $feeList->amount;
                                      $total_discount_amount = $total_discount_amount + $fee_discount;
                                      $total_fine_amount = $total_fine_amount + $fee_fine;
                                      $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                      $total_balance_amount = $total_balance_amount + $feetype_balance;
                                      ?>
                           <tr  class="dark-gray">

                           <!-- // changing data  -->

                             <td>
  <strong>
    <?php
      $code = $feeList->code;

      // Extract fee month/type (e.g., Half_Yearly_Fee_1)
      preg_match('/^[^\d]*?_Fee_\d+|^[A-Za-z_]+_Fee/', $code, $matches);
      $month = isset($matches[0]) ? $matches[0] : '';

      // Extract Class (e.g., Class - 1)
      preg_match('/Class\s*-\s*\d+/', $code, $classMatch);
      $class = isset($classMatch[0]) ? $classMatch[0] : '';

      echo trim("$month $class");
    ?>
  </strong>
</td>



                                                                                 <!-- //end data -->


                              <td>
                                 <strong>
                                    <!-- Total Due -->
                                 </strong>
                              </td>
                              <td><strong style="color:red !important" > <?php if($feetype_balance != 0){
                                 // echo ($currency_symbol . number_format($feetype_balance, 2, '.', ''));
                                 }else{
                                 // echo "";
                                 }
                                  
                                  ?></strong></td>
                              <td>
                                 <strong>
                                    <!-- Total Paid -->
                                 </strong>
                              </td>
                              <td class="text text-right"><strong  > <?php
                                 // echo ($currency_symbol . number_format($fee_paid, 2, '.', ''));
                                  ?></strong></td>
                              <!--     <td><?php
                                 echo $feeList->name;
                                 ?></td>
                                 <td class="">
                                 
                                 <?php
                                    if ($feeList->due_date == "0000-00-00") {
                                        
                                    } else {
                                    
                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($feeList->due_date));
                                    }
                                    ?>
                                 </td>
                                 <td class="">
                                 <?php
                                    if ($feetype_balance == 0) {
                                        echo $this->lang->line('paid');
                                    } else if (!empty($feeList->amount_detail)) {
                                        ?><?php echo $this->lang->line('partial'); ?><?php
                                    } else {
                                        echo $this->lang->line('unpaid');
                                    }
                                    ?>
                                 
                                 </td>
                                 <td class="text text-right"><?php echo $currency_symbol . $feeList->amount; ?></td>
                                 
                                 <td colspan="3"></td>
                                 <td class="text text-right"><?php
                                    echo ($currency_symbol . number_format($fee_fine, 2, '.', ''));
                                    ?></td>
                                 <td class="text text-right"><?php
                                    echo ($currency_symbol . number_format($fee_discount, 2, '.', ''));
                                    ?></td>
                                 <td class="text text-right"><?php
                                    $display_none = "ss-none";
                                    if ($feetype_balance > 0) {
                                        $display_none = "";
                                    
                                    
                                        echo ($currency_symbol . number_format($feetype_balance, 2, '.', ''));
                                    }
                                    ?>
                                 
                                 </td>
                                 -->
                           </tr>
                           <?php
                              $fee_deposits = json_decode(($feeList->amount_detail));
                              if (is_object($fee_deposits)) {
                                  foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                      if(in_array($fee_deposits_value->inv_no,$rec)){
                                      ?>
                           <tr class="white-td">
                              <td class="text-left"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" /></td>
                              <td class="text text-center">
                                 <?php echo $fee_deposits_value->inv_no; ?>
                              </td>
                              <td class="text text-center"><?php echo $fee_deposits_value->payment_mode; ?></td>
                              <td class="text text-center"><?php echo $fee_deposits_value->description; ?></td>
                              <td class="text text-center">
                                 <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>
                              </td>
                              <td class="text text-right"><?php echo ($currency_symbol . number_format($fee_deposits_value->amount, 2, '.', '')); ?></td>
                              <!--       <td class="text text-right"><?php echo ($currency_symbol . number_format($fee_deposits_value->amount_fine, 2, '.', '')); ?></td>
                                 <td class="text text-right"><?php echo ($currency_symbol . number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?></td>
                                 <td></td>
                                 -->
                           </tr>
                           <?php
                              }
                              }
                              }
                              }
                              }
                              ?>
                           <!--           <tr class="success">
                              <td align="left" ></td>
                              <td align="left" ></td>
                              <td align="left" ></td>
                              
                              <td align="left" class="text text-left" >
                                  <b>    <?php echo $this->lang->line('grand_total'); ?></b>
                              </td>
                              <td class="text text-right">
                                  <b>    <?php
                                 echo ($currency_symbol . number_format($total_amount, 2, '.', ''));
                                 ?></b>
                              </td>
                              <td class="text text-left"></td>
                              <td class="text text-left"></td>
                              <td class="text text-left"></td>
                              
                              <td class="text text-right"> <b>  <?php
                                 echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', ''));
                                 ?></b></td>
                              <td class="text text-right"> <b>  <?php
                                 echo ($currency_symbol . number_format($total_fine_amount, 2, '.', ''));
                                 ?></b></td>
                              <td class="text text-right"> <b>  <?php
                                 echo ($currency_symbol . number_format($total_discount_amount, 2, '.', ''));
                                 ?></b></td>
                              
                              
                              
                              <td class="text text-right"> <b>  <?php
                                 echo ($currency_symbol . number_format($total_balance_amount, 2, '.', ''));
                                 ?></b></td>  <td class="text text-right"></td>
                              </tr> -->
                           <?php 
                              $report=$this->studentfeemaster_model->getStudentFees($feeList->student_session_id);;
                              //echo '<pre>';print_r($report);die;
                              $TotalPaid=$TotalDisc=$TotalFee=array();
                              //print_r($arr);
                              foreach($report as $collect){
                                  
                                  
                                 foreach($collect->fees as $coll){
                                       if(in_array($coll->fee_groups_id,$arr ))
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
                              <td>
                                 <!-- <strong>Total Fee:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalFee), 2, '.', '')) ?><br>
                                    <strong>Discount:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalDisc), 2, '.', '')) ?><br>
                                    <br>
                                    -->
                              </td>
                              <td><strong>Total Paid:</strong> </td>
                              <td><?php  echo ($currency_symbol . number_format(array_sum($TotalPaid), 2, '.', ''))?> </td>
                              <td ><strong>Total Due:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalFee) - array_sum($TotalPaid)-array_sum($TotalDisc), 2, '.', '')) ?>
                              </td>
                           </tr>
                         <?php }?>
                        </tbody>
                     </table>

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
                           
                           <?php if($invoice_setting['is_student_name'] == 1){ ?>

                           <strong>Name:</strong> 
                           <?php echo $this->customlib->getFullName($feearray[0]->firstname, $feearray[0]->middlename,$feearray[0]->lastname,$sch_setting->middlename,$sch_setting->lastname); ?>
                           <br>
                           <?php } ?>

                           
                           <?php if($invoice_setting['is_father_name'] == 1){ ?>
                           
                           <strong>Father Name:</strong> <?php echo $feearray[0]->father_name; ?>
                           
                           <?php } ?>

                           <?php if($invoice_setting['is_mother_name'] == 1){ ?>
                           
                           <strong> <br>
                           Mother Name:</strong> <?php echo $feearray[0]->mother_name; ?>
                           
                           <?php } ?>

                        </address>
                     </div>
                     <div class="col-xs-6 text-left">
                        <address>
                           
                           <?php if($invoice_setting['is_admission_no'] == 1){ ?>
                           
                           <strong>Adm.No:</strong> <?php echo $feearray[0]->admission_no; ?>
                           <br>
                           <?php } ?>

                           
                           <strong><?php echo $this->lang->line('class'); ?>:</strong> <?php echo $feearray[0]->class; ?> ( <?php echo $feearray[0]->section; ?> )
                        </address>
                     </div>
                  </div>
                  <hr style="margin-top: 0px;margin-bottom: 0px;" />
                  <div class="row">
                     <?php if (!empty($feearray)) { ?>
                     <table class="table table-striped table-responsive" style="font-size: 8pt;">
                        <thead>
                           <th><?php echo $this->lang->line('fees_group'); ?></th>
                           <th  class="text text-center">Rec.No.</th>
                           <th  class="text text-center"><?php echo $this->lang->line('mode'); ?></th>
                           <th  class="text text-center"><?php echo $this->lang->line('note'); ?></th>
                           <th  class=""><?php echo $this->lang->line('date'); ?></th>
                           <th  class="text text-right"><?php echo $this->lang->line('paid'); ?></th>
                           <!-- <th><?php echo $this->lang->line('fees_code'); ?></th>
                              <th  class=""><?php echo $this->lang->line('due_date'); ?></th>
                              <th class=""><?php echo $this->lang->line('status'); ?></th>
                              <th  class="text text-right"><?php echo $this->lang->line('amount'); ?></th>
                              <th  class="text text-right"><?php echo $this->lang->line('fine'); ?></th>
                              <th class="text text-right" ><?php echo $this->lang->line('discount'); ?></th>
                              <th  class="text text-right"><?php echo $this->lang->line('balance'); ?></th>
                              <th></th>-->    
                        </thead>
                        <tbody>
                           <?php
                              $total_amount = 0;
                              $total_deposite_amount = 0;
                              $total_fine_amount = 0;
                              $total_discount_amount = 0;
                              $total_balance_amount = 0;
                              $alot_fee_discount = 0;
                              if (empty($feearray)) {
                                  ?>
                           <tr>
                              <td colspan="11" class="text-danger text-center">
                                 <?php echo $this->lang->line('no_transaction_found'); ?>
                              </td>
                           </tr>
                           <?php
                              } else {
                              
                              
                                  $arr = array();
                                  foreach ($feearray as $fee_key => $feeList) {
                                      array_push($arr, $feeList->fee_groups_id);
                                      if ($feeList->is_system) {
                                          $feeList->amount = $feeList->student_fees_master_amount;
                                      }
                              
                                      $fee_discount = 0;
                                      $fee_paid = 0;
                                      $fee_fine = 0;
                                      if (!empty($feeList->amount_detail)) {
                                          $fee_deposits = json_decode(($feeList->amount_detail));
                              
                                          foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                              $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                              $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                              $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                          }
                                      }
                                      $feetype_balance = $feeList->amount - ($fee_paid + $fee_discount);
                                      $total_amount = $total_amount + $feeList->amount;
                                      $total_discount_amount = $total_discount_amount + $fee_discount;
                                      $total_fine_amount = $total_fine_amount + $fee_fine;
                                      $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                      $total_balance_amount = $total_balance_amount + $feetype_balance;
                                      ?>
                           <tr  class="dark-gray">
                               <!-- // changing data  -->


                          <td>
  <strong>
    <?php
      $code = $feeList->code;

      // Extract fee month/type (e.g., Half_Yearly_Fee_1)
      preg_match('/^[^\d]*?_Fee_\d+|^[A-Za-z_]+_Fee/', $code, $matches);
      $month = isset($matches[0]) ? $matches[0] : '';

      // Extract Class (e.g., Class - 1)
      preg_match('/Class\s*-\s*\d+/', $code, $classMatch);
      $class = isset($classMatch[0]) ? $classMatch[0] : '';

      echo trim("$month $class");
    ?>
  </strong>
</td>

                                          <!-- //end data -->


                              <td>
                                 <strong>
                                    <!-- Total Due -->
                                 </strong>
                              </td>
                              <td><strong style="color:red !important" > <?php if($feetype_balance != 0){
                                 // echo ($currency_symbol . number_format($feetype_balance, 2, '.', ''));
                                 }else{
                                 // echo "";
                                 }
                                  
                                  ?></strong></td>
                              <td>
                                 <strong>
                                    <!-- Total Paid -->
                                 </strong>
                              </td>
                              <td class="text text-right"><strong  > <?php
                                 // echo ($currency_symbol . number_format($fee_paid, 2, '.', ''));
                                  ?></strong></td>
                              <!--     <td><?php
                                 echo $feeList->name;
                                 ?></td>
                                 <td class="">
                                 
                                 <?php
                                    if ($feeList->due_date == "0000-00-00") {
                                        
                                    } else {
                                    
                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($feeList->due_date));
                                    }
                                    ?>
                                 </td>
                                 <td class="">
                                 <?php
                                    if ($feetype_balance == 0) {
                                        echo $this->lang->line('paid');
                                    } else if (!empty($feeList->amount_detail)) {
                                        ?><?php echo $this->lang->line('partial'); ?><?php
                                    } else {
                                        echo $this->lang->line('unpaid');
                                    }
                                    ?>
                                 
                                 </td>
                                 <td class="text text-right"><?php echo $currency_symbol . $feeList->amount; ?></td>
                                 
                                 <td colspan="3"></td>
                                 <td class="text text-right"><?php
                                    echo ($currency_symbol . number_format($fee_fine, 2, '.', ''));
                                    ?></td>
                                 <td class="text text-right"><?php
                                    echo ($currency_symbol . number_format($fee_discount, 2, '.', ''));
                                    ?></td>
                                 <td class="text text-right"><?php
                                    $display_none = "ss-none";
                                    if ($feetype_balance > 0) {
                                        $display_none = "";
                                    
                                    
                                        echo ($currency_symbol . number_format($feetype_balance, 2, '.', ''));
                                    }
                                    ?>
                                 
                                 </td>
                                 -->
                           </tr>
                           <?php
                              $fee_deposits = json_decode(($feeList->amount_detail));
                              if (is_object($fee_deposits)) {
                                  foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                      if(in_array($fee_deposits_value->inv_no,$rec)){
                                      ?>
                           <tr class="white-td">
                              <td class="text-left"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" /></td>
                              <td class="text text-center">
                                 <?php echo $fee_deposits_value->inv_no; ?>
                              </td>
                              <td class="text text-center"><?php echo $fee_deposits_value->payment_mode; ?></td>
                              <td class="text text-center"><?php echo $fee_deposits_value->description; ?></td>
                              <td class="text text-center">
                                 <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>
                              </td>
                              <td class="text text-right"><?php echo ($currency_symbol . number_format($fee_deposits_value->amount, 2, '.', '')); ?></td>
                              <!--       <td class="text text-right"><?php echo ($currency_symbol . number_format($fee_deposits_value->amount_fine, 2, '.', '')); ?></td>
                                 <td class="text text-right"><?php echo ($currency_symbol . number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?></td>
                                 <td></td>
                                 -->
                           </tr>
                           <?php
                              }
                              }
                              }
                              }
                              }
                              ?>
                           <!--           <tr class="success">
                              <td align="left" ></td>
                              <td align="left" ></td>
                              <td align="left" ></td>
                              
                              <td align="left" class="text text-left" >
                                  <b>    <?php echo $this->lang->line('grand_total'); ?></b>
                              </td>
                              <td class="text text-right">
                                  <b>    <?php
                                 echo ($currency_symbol . number_format($total_amount, 2, '.', ''));
                                 ?></b>
                              </td>
                              <td class="text text-left"></td>
                              <td class="text text-left"></td>
                              <td class="text text-left"></td>
                              
                              <td class="text text-right"> <b>  <?php
                                 echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', ''));
                                 ?></b></td>
                              <td class="text text-right"> <b>  <?php
                                 echo ($currency_symbol . number_format($total_fine_amount, 2, '.', ''));
                                 ?></b></td>
                              <td class="text text-right"> <b>  <?php
                                 echo ($currency_symbol . number_format($total_discount_amount, 2, '.', ''));
                                 ?></b></td>
                              
                              
                              
                              <td class="text text-right"> <b>  <?php
                                 echo ($currency_symbol . number_format($total_balance_amount, 2, '.', ''));
                                 ?></b></td>  <td class="text text-right"></td>
                              </tr> -->
                           <?php 
                              $report=$this->studentfeemaster_model->getStudentFees($feeList->student_session_id);;
                              //echo '<pre>';print_r($report);die;
                              $TotalPaid=$TotalDisc=$TotalFee=array();
                              //print_r($arr);
                              foreach($report as $collect){
                                  
                                  
                                 foreach($collect->fees as $coll){
                                       if(in_array($coll->fee_groups_id,$arr ))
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
                              <td>
                                 <!-- <strong>Total Fee:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalFee), 2, '.', '')) ?><br>
                                    <strong>Discount:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalDisc), 2, '.', '')) ?><br>
                                    <br>
                                    -->
                              </td>
                              <td><strong>Total Paid:</strong> </td>
                              <td><?php  echo ($currency_symbol . number_format(array_sum($TotalPaid), 2, '.', ''))?> </td>
                              <td ><strong>Total Due:</strong> <?php  echo ($currency_symbol . number_format(array_sum($TotalFee) - array_sum($TotalPaid)-array_sum($TotalDisc), 2, '.', '')) ?>
                              </td>
                           </tr>
                         <?php } ?>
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
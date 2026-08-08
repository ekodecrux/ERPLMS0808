<style type="text/css">
    
.checkbox-inline+.checkbox-inline, .radio-inline+.radio-inline {margin-left: 8px;}
.red-border { border: 1px solid red; /* Set the border color to red */ }
.border-red{ border-color: #58151c;}
#listCollectionModal{z-index: 10000;}
.error{color: red;}

</style>

<?php 

$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$language        = $this->customlib->getLanguage();
$language_name   = $language["short_code"];

?>

<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12">
            
            <section class="content-header">
                <h1>
                    <i class="fa fa-money"></i> 
                    <?php echo $this->lang->line('fees_collection'); ?>
                    <small><?php echo $this->lang->line('student_fee'); ?></small>
                </h1>
            </section>

        </div> 
        <div>
            <a id="sidebarCollapse" class="studentsideopen"><i class="fa fa-navicon"></i></a>
            <aside class="studentsidebar">
                <div class="stutop" id="">
                    <!-- Create the tabs -->
                    <div class="studentsidetopfixed">
                        <p class="classtap"><?php echo $student["class"]; ?> <a href="#" data-toggle="control-sidebar" class="studentsideclose"><i class="fa fa-times"></i></a></p>
                        <ul class="nav nav-justified studenttaps">
                            <?php foreach ($class_section as $skey => $svalue) { ?>
                                <li <?php
                                if ($student["section_id"] == $svalue["section_id"]) {
                                    echo "class='active'";
                                }
                                ?> ><a href="#section<?php echo $svalue["section_id"] ?>" data-toggle="tab"></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <?php foreach ($class_section as $skey => $snvalue) {
                            ?>
                            <div class="tab-pane <?php
                            if ($student["section_id"] == $snvalue["section_id"]) {
                                echo "active";
                            }
                            ?>" id="section<?php echo $snvalue["section_id"]; ?>">
                                 <?php
                                 foreach ($studentlistbysection as $stkey => $stvalue) {
                                     if ($stvalue['section_id'] == $snvalue["section_id"]) {
                                         ?>
                                        <div class="studentname">
                                            <a class="" href="<?php echo base_url() . "studentfee/addfee/" . $stvalue["id"] ?>">
                                                <div class="icon">
                                                    <img src="<?php
                                                                if (!empty($stvalue["image"])) {
                                                                  echo base_url() . $student["image"];
                                                                } else {
                                                              
                                                                  if($student['gender']== 'Female'){
                                                                       echo base_url() . "uploads/student_images/default_female.jpg";
                                                                  }else{
                                                                       echo base_url() . "uploads/student_images/default_male.jpg";
                                                                  }
                                                                 
                                                                  }
                                                                  ?>" alt="User Image">
                                                </div>
                                                <div class="student-tittle"><?php echo $stvalue["firstname"] . " " . $stvalue["lastname"]; ?></div></a>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                        <?php } ?>
                        <div class="tab-pane" id="sectionB">
                            <h3 class="control-sidebar-heading">Recent Activity 2</h3>
                        </div>

                        <div class="tab-pane" id="sectionC">
                            <h3 class="control-sidebar-heading">Recent Activity 3</h3>
                        </div>
                        <div class="tab-pane" id="sectionD">
                            <h3 class="control-sidebar-heading">Recent Activity 3</h3>
                        </div>
                        <!-- /.tab-pane -->
                    </div>
                </div>
            </aside>
        </div></div>
    <!-- /.control-sidebar -->
    <section class="content">
        
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-4">
                                <h3 class="box-title"><?php echo $this->lang->line('student_fees'); ?></h3>
                            </div>
                            <div class="col-md-8">
                                <div class="btn-group pull-right">
                                    <a href="<?php echo base_url() ?>studentfee" type="button" class="btn btn-primary btn-xs">
                                        <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('back'); ?></a>
                                </div>
                            </div>

                        </div>
                    </div><!--./box-header-->
                    <div class="box-body" style="padding-top:0;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="sfborder">
                                    <div class="col-md-2">
                                        <img width="115" height="115" class="round5" src="<?php
                                        if (!empty($student['image'])) {
                                            echo base_url() . $student['image'];
                                        } else {
                                            echo base_url() . "uploads/student_images/no_image.png";
                                        }
                                        ?>" alt="No Image">
                                    </div>

                                    <div class="col-md-10">
                                        <div class="row">
                                            <table class="table table-striped mb0 font13">
                                                <tbody>
                                                    <tr>
                                                        <th class="bozero"><?php echo $this->lang->line('name'); ?></th>
                                                        <td class="bozero"><?php echo $this->customlib->getFullName($student['firstname'],$student['middlename'],$student['lastname'],$sch_setting->middlename,$sch_setting->lastname); ?></td>

                                                        <th class="bozero"><?php echo $this->lang->line('class_section'); ?></th>
                                                        <td class="bozero"><?php echo $student['class'] . " (" . $student['section'] . ")" ?> </td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('father_name'); ?></th>
                                                        <td><?php echo $student['father_name']; ?></td>
                                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                        <td><?php echo $student['admission_no']; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                                        <td><?php echo $student['mobileno']; ?></td>
                                                        <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                        <td> <?php echo $student['roll_no']; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('category'); ?></th>
                                                        <td>
                                                            <?php
                                                            foreach ($categorylist as $value) {
                                                                if ($student['category_id'] == $value['id']) {
                                                                    echo $value['category'];
                                                                }
                                                            }
                                                            ?>
                                                        </td>
                                                        <?php if ($sch_setting->rte) { ?> 
                                                            <th><?php echo $this->lang->line('rte'); ?></th>
                                                            <td><b class="text-danger"> <?php echo $student['rte']; ?> </b>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div></div>
                            <div class="col-md-12">
                                <div style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;"></div>
                            </div>
                        </div>
                        <div class="row no-print">
                            <div class="col-md-12 mDMb10">
                                <a href="javascript:void(0);" class="btn btn-sm btn-info printSelected">
                                    <i class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?> 
                                </a>

                                <button type="button" class="btn btn-sm btn-warning collectSelected" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> <?php echo $this->lang->line('please_wait')?>">
                                    <i class="fa fa-money"></i> 
                                    <?php echo $this->lang->line('collect') . " " . $this->lang->line('selected') ?>
                                </button>

                                <span class="pull-right"><?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat()); ?></span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <?php //echo '<pre>';print_r($student['id']);die;?>
                            <div class="download_label "><?php echo $this->lang->line('student_fees') . ": " . $student['firstname'] . " " . $student['lastname'] ?> </div>
                            <table class="table table-striped table-bordered table-hover example table-fixed-header">
                                <thead class="header">
                                    <tr>
                                        <th style="width: 10px"><input type="checkbox" id="select_all"/></th>
                                        <th align="left"><?php echo $this->lang->line('fees_group'); ?></th>
                                        <th align="left"><?php echo $this->lang->line('fees_code'); ?></th>
                                        
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('due_date'); ?></th>
                                        
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('status'); ?></th>
                                        <th class="text text-right">
                                            <?php echo $this->lang->line('amount'); ?> 
                                            <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                        </th>
                                        <th class="text text-left"><?php echo $this->lang->line('payment_id'); ?></th>
                                        <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th>
                                        <th  class="text text-left"><?php echo $this->lang->line('date'); ?></th>
                                        <th class="text text-right" ><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('paid'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('action'); ?></th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $feeTypePriority = function ($feeItem) {
                                        if (isset($feeItem->is_tuitionfee) && (int)$feeItem->is_tuitionfee === 1) {
                                            return 0;
                                        }

                                        if (isset($feeItem->transport)) {
                                            if ((int)$feeItem->transport === 0) {
                                                return 0;
                                            }

                                            if ((int)$feeItem->transport === 1) {
                                                return 1;
                                            }

                                            if ((int)$feeItem->transport === 2) {
                                                return 2;
                                            }
                                        }

                                        return 3;
                                    };

                                    $feeGroupPriority = function ($feeGroup) use ($feeTypePriority) {
                                        if (!empty($feeGroup->fees)) {
                                            $priorities = array_map($feeTypePriority, $feeGroup->fees);
                                            return min($priorities);
                                        }

                                        return 3;
                                    };

                                    if (!empty($student_due_fee)) {
                                        usort($student_due_fee, function ($a, $b) use ($feeGroupPriority) {
                                            $aPriority = $feeGroupPriority($a);
                                            $bPriority = $feeGroupPriority($b);

                                            if ($aPriority === $bPriority) {
                                                return ((int)$a->id) <=> ((int)$b->id);
                                            }

                                            return $aPriority <=> $bPriority;
                                        });

                                        foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {
                                            if (!empty($student_due_fee_value->fees)) {
                                                usort($student_due_fee_value->fees, function ($a, $b) use ($feeTypePriority) {
                                                    $aPriority = $feeTypePriority($a);
                                                    $bPriority = $feeTypePriority($b);

                                                    if ($aPriority === $bPriority) {
                                                        $aDate = (!empty($a->due_date) && $a->due_date !== '0000-00-00') ? strtotime($a->due_date) : PHP_INT_MAX;
                                                        $bDate = (!empty($b->due_date) && $b->due_date !== '0000-00-00') ? strtotime($b->due_date) : PHP_INT_MAX;

                                                        if ($aDate === $bDate) {
                                                            return ((int)$a->fee_groups_feetype_id) <=> ((int)$b->fee_groups_feetype_id);
                                                        }

                                                        return $aDate <=> $bDate;
                                                    }

                                                    return $aPriority <=> $bPriority;
                                                });
                                            }
                                        }
                                    }

                                    $total_amount = 0;
                                    $total_deposite_amount = 0; 
                                    $total_fine_amount = 0;
                                    $total_fees_fine_amount = 0;
                              
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;
                                    $i = 0;
                                    foreach ($student_due_fee as $key => $fee) {

                                        if($i > 0 && (!empty($fee->fees))){
                                            // echo "<script type=\"text/javascript\">console.log('fee value (main loop):', {i: " . (int)$i . ", fee: " . json_encode($fee, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "});</script>";
                                            ?>
                                               <tr class="box box-solid total-bg">
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" class="text text-left" ><?php echo $this->lang->line('total'); ?></td>
                                        <td class="text text-right">
                                            <?php
                                            echo $currency_symbol . number_format($total_amount, 2, '.', '')."<span class='text text-danger'>+".  number_format($total_fees_fine_amount, 2, '.', '')."</span>";
                                            ?>
                                                
                                            </td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>

                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_discount_amount + $alot_fee_discount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_fine_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_balance_amount - $alot_fee_discount, 2, '.', ''));
                                            ?></td>  <td class="text text-right"></td>
                                        </tr>
                                            <?php
                                        }
                                        
                                        if (!empty($fee->fees)) {
                                            $i++;
                                        }

                                        foreach ($fee->fees as $fee_key => $fee_value) {
                                     
                                            //echo $next = $fee_value['fee_groups_id'];
                                            //print_r($fee_value);
                                            
                                            $fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
                                            $fees_fine_amount = 0;
                                            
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

                                            if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != NULL) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) {
                                                
                                                $fees_fine_amount=$fee_value->fine_amount;
                                                $total_fees_fine_amount=$total_fees_fine_amount+$fee_value->fine_amount;
                                            }

                                            $total_amount = $total_amount + $fee_value->amount;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                            ?>
                                            <?php if ($feetype_balance > 0 && date('Y-m-d',strtotime($fee_value->due_date)) < strtotime(date('Y-m-d'))) { ?>

                                                    <tr class="danger font12">
                                                
                                                <?php } else { ?>
                                                
                                                    <tr class="dark-gray">
                                                
                                                <?php } ?>

                                                <td><input id="<?php echo $fee_value->fee_groups_feetype_id ?>" class="group_check checkbox" type="checkbox" name="fee_checkbox" data-fee_master_id="<?php echo $fee_value->id ?>"  data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"></td>
                                                <!-- //changing data -->
                                             <td align="left">
    <?php 
        $name = $fee_value->name;
        preg_match('/Class\s*[-]?\s*\d+/i', $name, $classMatch);
        $class = isset($classMatch[0]) ? trim($classMatch[0]) : '';
        $name = preg_replace('/^\d+\s*/', '', $name);
        $name = preg_replace('/\b(Extra|Book Fee|School\s*-\s*Fee)\b/i', '', $name);
        $name = preg_replace('/Class\s*[-]?\s*\d+/i', '', $name);
        echo trim($name) . ' ' . $class . " (" . $fee_value->type . ")";
    ?>
</td>


<td align="left">
    <?php 
        $code = $fee_value->code;
        preg_match('/Class\s*[-]?\s*\d+/i', $code, $classMatchCode);
        $classCode = isset($classMatchCode[0]) ? trim($classMatchCode[0]) : '';
        $code = preg_replace('/^\d+\s*/', '', $code);
        $code = preg_replace('/\b(Extra|Book Fee|School\s*-\s*Fee)\b/i', '', $code);
        $code = preg_replace('/Class\s*[-]?\s*\d+/i', '', $code);
        $code = preg_replace('/\d+$/', '', $code);
        echo trim($code) . ' ' . $classCode;
    ?>
</td>





                                                <!-- //end data -->

                                                <td align="left" class="text text-left">

                                                    <?php if ($fee_value->due_date == "0000-00-00") {

                                                    } else {

                                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_value->due_date));
                                                    } ?>

                                                </td>
                                                <td align="left" class="text text-left width85">
                                                    
                                                    <?php if ($feetype_balance == 0) { ?>
                                                        
                                                        <span class="label label-success">
                                                            <?php echo $this->lang->line('paid'); ?>
                                                        </span>
                                                    
                                                    <?php } else if (!empty($fee_value->amount_detail)) { ?>

                                                        <span class="label label-warning">
                                                            <?php echo $this->lang->line('partial'); ?>
                                                        </span>
                                                    
                                                    <?php } else { ?>
                                                        
                                                        <span class="label label-danger">
                                                            <?php echo $this->lang->line('unpaid'); ?>
                                                        </span>

                                                    <?php } ?>

                                                </td>
                                                <td class="text text-right">
                                                    
                                                    <?php echo $fee_value->amount;
                                                     
                                                    if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != NULL) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) { ?>
                                                        
                                                        <span class="text text-danger">
                                                            <?php echo " + ".($fee_value->fine_amount); ?>
                                                        </span>
                                                    
                                                    <?php } ?>
                                                        
                                                </td>

                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_discount, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_fine, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_paid, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    $display_none = "ss-none";
                                                    if ($feetype_balance > 0) {
                                                        $display_none = "";

                                                        echo (number_format($feetype_balance, 2, '.', ''));
                                                    }
                                                    ?>
                                                </td>
                                                <td width="100">
                                                    <div class="btn-group">
                                                      <div class="pull-right">  
                                                        <button style="background-color:green;" type="button" data-student_session_id="<?php echo $fee->student_session_id; ?>" data-student_fees_master_id="<?php echo $fee->id; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"
                                                                data-group="
                                                                <?php echo rtrim($fee_value->name,$student['id']); ?>
                                                                "
                                                                data-type="<?php echo rtrim($fee_value->code,$student['id']); ?>"
                                                                data-amount="<?php  echo $feetype_balance; ?>"
                                                                class="btn btn-xs btn-default myCollectFeeBtn <?php echo $display_none; ?>"
                                                                title="<?php echo $this->lang->line('add_fees'); ?>" data-toggle="modal" data-target="#myFeesModal"
                                                                ><i class="fa fa-plus"> Deposit Fee</i></button>


                                                        <button  class="btn btn-xs btn-default printInv" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"
                                                                 title="<?php echo $this->lang->line('print'); ?>"
                                                                 ><i class="fa fa-print"> Print</i> </button>
                                                    </div>
                                                  </div>
                                                </td>


                                            </tr>

                                            <?php
                                            if (!empty($fee_value->amount_detail)) {

                                                $fee_deposits = json_decode(($fee_value->amount_detail));

                                                //echo '<pre>';print_r($fee_deposits);exit('SAVE');

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    ?>
                                                    <tr class="white-td">
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td class="text-right">
                                                            <input  multiple="" ch="<?php echo $fee_value->fee_groups_feetype_id ?>" class="checkbox tra <?php echo $fee_value->fee_groups_feetype_id ?>"type="checkbox"  value="<?php echo  $fee_deposits_value->inv_no; ?>" name="tra[]">
                                                        </td>
                                                        <td class="text-right"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" /></td>
                                                        <td class="text text-left">


                                                            <a href="#" data-toggle="popover" class="detail_popover" > 
                                                                <?php echo  $fee_deposits_value->inv_no; ?>
                                                            </a>
                                                            <div class="fee_detail_popover" style="display: none">
                                                                <?php
                                                                if ($fee_deposits_value->description == "") {
                                                                    ?>
                                                                    <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <p class="text text-info"><?php echo $fee_deposits_value->description; ?></p>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>


                                                        </td>
                                                        <td class="text text-left"><?php echo $fee_deposits_value->payment_mode; ?></td>
                                                        <td class="text text-left">

                                                            <!-- 11/10/2023 transcation date -->

                                                            <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>

                                                            <?php //echo $fee_deposits_value->date; ?>
                                                        
                                                        </td>
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?></td>
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount_fine, 2, '.', '')); ?></td>
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount, 2, '.', '')); ?></td>
                                                        <td></td>
                                                        <td class="text text-right">
                                                            <div class="btn-group ">
                                                               <div class="pull-right">                          
                                                                <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                    <button style="background-color:red;" class="btn btn-default btn-xs" data-invoiceno="<?php echo  $fee_deposits_value->inv_no; ?>" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>" data-toggle="modal" data-target="#confirm-delete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                        <i class="fa fa-undo"> Revert </i>
                                                                    </button>
                                                                <?php } ?>
                                                               
                                                                 <?php 
                                                                 if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                     <button  amount_discount= "<?php echo $fee_deposits_value->amount_discount ?>"  amount_fine="<?php echo $fee_deposits_value->amount_fine ?>" date="<?php echo $fee_deposits_value->date ?>" inv_no="<?php echo $fee_deposits_value->inv_no ?>" amount="<?php echo $fee_deposits_value->amount ?>" style="background-color:green;" type="button" data-amount_detail="<?php 
                                                                     echo $fee->student_session_id ?>"  payment_mode = "<?php echo $fee_deposits_value->payment_mode; ?>"
                                                                     student_session_id="<?php echo $fee->student_session_id; ?>" student_fees_master_id="<?php echo $fee->id; ?>" fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"
                                                                     amount_total = "<?php echo $fee_value->amount ?>"
                                                                    data-group="<?php echo rtrim($fee_value->name,$student['id']); ?>"
                                                                    data-type="<?php echo rtrim($fee_value->code,$student['id']); ?>"
                                                                    class="btn btn-xs btn-default myCollectFeeBtn_Edit " desc = "<?php echo $fee_deposits_value->description ?>"
                                                                    title="Edit Fees" data-toggle="modal" data-target="#myFeesModal_Edit"
                                                                    ><i class="fa fa-pencil"> Edit</i></button>

                                                                <?php } ?>
                                                                <?php if($fee_deposits_value->accepted){?>
                                                                <a  href="/studentfee/updateFee/<?php echo $fee_value->id.'/'.$fee_value->fee_groups_feetype_id . "/" . $fee_deposits_value->inv_no; ?>"  >Received </a>
                                                                <?php }?>
                                                                <button  class="btn btn-xs btn-default printDoc" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>"  title="<?php echo $this->lang->line('print'); ?>"><i class="fa fa-print"> Print Receipt</i> </button>
                                                            </div>
                                                          </div>  
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <?php
                                        }
                                    }
                                    ?>
                                    <?php
                                    if (!empty($student_discount_fee)) {

                                        foreach ($student_discount_fee as $discount_key => $discount_value) {
                                            ?>
                                            <tr class="dark-light">
                                                <td></td>
                                                <td align="left"> <?php echo $this->lang->line('discount'); ?> </td>
                                                <td align="left">
                                                    <?php echo $discount_value['code']; ?>
                                                </td>
                                                <td align="left"></td>
                                                <td align="left" class="text text-left">
                                                    <?php
                                                    if ($discount_value['status'] == "applied") {
                                                        ?>
                                                        <a href="#" data-toggle="popover" class="detail_popover" >

                                                            <?php echo $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']) . " : " . $discount_value['payment_id']; ?>

                                                        </a>
                                                        <div class="fee_detail_popover" style="display: none">
                                                            <?php
                                                            if ($discount_value['student_fees_discount_description'] == "") {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $discount_value['student_fees_discount_description'] ?></p>
                                                                <?php
                                                            }
                                                            ?>

                                                        </div>
                                                        <?php
                                                    } else {
                                                        echo '<p class="text text-danger">' . $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']);
                                                    }
                                                    ?>

                                                </td>
                                                <td></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td  class="text text-right">
                                                    <?php
                                                    $alot_fee_discount = $alot_fee_discount;
                                                    ?>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    <div class="btn-group ">
                                                        <div class="pull-right">
                                                        <?php
                                                        if ($discount_value['status'] == "applied") {
                                                            ?>

                                                            <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                <button class="btn btn-default btn-xs" data-discounttitle="<?php echo $discount_value['code']; ?>" data-discountid="<?php echo $discount_value['id']; ?>" data-toggle="modal" data-target="#confirm-discountdelete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                    <i class="fa fa-undo"> </i>
                                                                </button>
                                                                <?php
                                                            }
                                                        }
                                                        ?>

                                                        <button type="button" data-modal_title="<?php echo $this->lang->line('discount') . " : " . $discount_value['code']; ?>" data-student_fees_discount_id="<?php echo $discount_value['id']; ?>"
                                                                class="btn btn-xs btn-default applydiscount"
                                                                title="<?php echo $this->lang->line('apply_discount'); ?>"
                                                                ><i class="fa fa-check"></i>
                                                        </button>

                                                    </div>
                                                   </div> 
                                                </td>
                                            </tr>
                                            <?php
                                           
                                        }
                                    }
                                    ?>
 

                                    <tr class="box box-solid total-bg">
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" class="text text-left">
                                            <?php echo $this->lang->line('grand_total'); ?>
                                        </td>
                                        <td class="text text-right">
                                            <?php
                                            echo $currency_symbol . number_format($total_amount, 2, '.', '')."<span class='text text-danger'>+".  number_format($total_fees_fine_amount, 2, '.', '')."</span>";
                                            ?>
                                                
                                        </td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>

                                        <td class="text text-right total_discount_amount">
                                            <?php echo ($currency_symbol . number_format($total_discount_amount + $alot_fee_discount, 2, '.', '')); ?>
                                        </td>
                                        <td class="text text-right total_fine_amount">
                                            <?php echo ($currency_symbol . number_format($total_fine_amount, 2, '.', '')); ?>
                                        </td>
                                        <td class="text text-right total_deposite_amount">
                                            <?php echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', '')); ?>
                                        </td>
                                        <td class="text text-right">
                                            <?php echo ($currency_symbol . number_format($total_balance_amount - $alot_fee_discount, 2, '.', '')); ?>
                                        </td>  
                                        <td class="text text-right"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>


            </div>
            <!--/.col (left) -->

        </div>
        
        <!-- siblings -->

        <?php if(!empty($siblings)){

        foreach ($siblings as $key => $sib_detail) {

        ?>

        <div class="row">
            
            <!-- left column -->
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-12">
                                <h3 class="box-title"><?php echo $this->lang->line('student_fees'); ?></h3>
                            </div>
                        </div>
                    </div><!--./box-header-->
                    <div class="box-body" style="padding-top:0;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="sfborder">
                                    <div class="col-md-2">
                                        <img width="115" height="115" class="round5" src="<?php
                                        if (!empty($sib_detail->image)) {
                                            echo base_url() . $sib_detail->image;
                                        } else {
                                            echo base_url() . "uploads/student_images/no_image.png";
                                        }
                                        ?>" alt="No Image">
                                    </div>

                                    <div class="col-md-10">
                                        <div class="row">
                                            <table class="table table-striped mb0 font13">
                                                <tbody>
                                                    <tr>
                                                        <th class="bozero"><?php echo $this->lang->line('name'); ?></th>
                                                        <td class="bozero">
                                                            <?php echo $this->customlib->getFullName($sib_detail->firstname,$sib_detail->middlename,$sib_detail->lastname,$sch_setting->middlename,$sch_setting->lastname); ?></td>

                                                        <th class="bozero"><?php echo $this->lang->line('class_section'); ?></th>
                                                        <td class="bozero">
                                                            <?php echo $sib_detail->class. " (" . $sib_detail->section . ")" ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('father_name'); ?></th>
                                                        <td><?php echo $sib_detail->father_name; ?></td>
                                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                        <td><?php echo $sib_detail->admission_no; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                                        <td><?php echo $sib_detail->mobileno; ?></td>
                                                        <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                        <td> <?php echo $sib_detail->roll_no; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('category'); ?></th>
                                                        <td>
                                                            <?php foreach ($categorylist as $value) {
                                                                
                                                                if ($sib_detail->category_id == $value['id']) {
                                                                    echo $value['category'];
                                                                }
                                                            } ?>
                                                        </td>
                                                        
                                                        <?php if ($sch_setting->rte) { ?> 
                                                            
                                                            <th><?php echo $this->lang->line('rte'); ?></th>
                                                            <td>
                                                                <b class="text-danger"> 
                                                                    <?php echo $sib_detail->rte; ?> 
                                                                </b>
                                                            </td>
                                                        
                                                        <?php } ?>
                                                    
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div></div>
                            <div class="col-md-12">
                                <div style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;"></div>
                            </div>
                        </div>
                        <div class="row no-print">
                            <div class="col-md-12 mDMb10">
                                <a href="javascript:void(0);" class="btn btn-sm btn-info printSelected">
                                    <i class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?> 
                                </a>

                                <button type="button" class="btn btn-sm btn-warning collectSelected" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> <?php echo $this->lang->line('please_wait')?>">
                                    <i class="fa fa-money"></i> 
                                    <?php echo $this->lang->line('collect') . " " . $this->lang->line('selected') ?>
                                </button>

                                <span class="pull-right"><?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat()); ?></span>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            
                            <?php //echo '<pre>';print_r( $sib_detail->id );exit(); ?>
                            
                            <div class="download_label ">
                                <?php echo $this->lang->line('student_fees') . ": " . $sib_detail->firstname . " " . $sib_detail->lastname; ?> 
                            </div>
                            
                            <table class="table table-striped table-bordered table-hover example table-fixed-header">
                                <thead class="header">
                                    <tr>
                                        <th style="width: 10px"><input type="checkbox" id="select_all"/></th>
                                        <th align="left"><?php echo $this->lang->line('fees_group'); ?></th>
                                        <th align="left"><?php echo $this->lang->line('fees_code'); ?></th>
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('due_date'); ?></th>
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('status'); ?></th>
                                        <th class="text text-right"><?php echo $this->lang->line('amount') ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-left"><?php echo $this->lang->line('payment_id'); ?></th>
                                        <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th>
                                        <th  class="text text-left"><?php echo $this->lang->line('date'); ?></th>
                                        <th class="text text-right" ><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('paid'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
// $student_sibling_due_fee = $this->studentfeemaster_model->getStudentFees($sib_detail->student_id);
$student_sibling_due_fee = $this->studentfeemaster_model->getStudentFees($sib_detail->student_session_id);

                                    if (!empty($student_sibling_due_fee)) {
                                        usort($student_sibling_due_fee, function ($a, $b) use ($feeGroupPriority) {
                                            $aPriority = $feeGroupPriority($a);
                                            $bPriority = $feeGroupPriority($b);

                                            if ($aPriority === $bPriority) {
                                                return ((int)$a->id) <=> ((int)$b->id);
                                            }

                                            return $aPriority <=> $bPriority;
                                        });

                                        foreach ($student_sibling_due_fee as $student_sibling_due_fee_key => $student_sibling_due_fee_value) {
                                            if (!empty($student_sibling_due_fee_value->fees)) {
                                                usort($student_sibling_due_fee_value->fees, function ($a, $b) use ($feeTypePriority) {
                                                    $aPriority = $feeTypePriority($a);
                                                    $bPriority = $feeTypePriority($b);

                                                    if ($aPriority === $bPriority) {
                                                        $aDate = (!empty($a->due_date) && $a->due_date !== '0000-00-00') ? strtotime($a->due_date) : PHP_INT_MAX;
                                                        $bDate = (!empty($b->due_date) && $b->due_date !== '0000-00-00') ? strtotime($b->due_date) : PHP_INT_MAX;

                                                        if ($aDate === $bDate) {
                                                            return ((int)$a->fee_groups_feetype_id) <=> ((int)$b->fee_groups_feetype_id);
                                                        }

                                                        return $aDate <=> $bDate;
                                                    }

                                                    return $aPriority <=> $bPriority;
                                                });
                                            }
                                        }
                                    }

                                    $student_sibling_discount_fee = $this->feediscount_model->getStudentFeesDiscount($sib_detail->student_session_id);

                                    // echo '<pre>';print_r($student_sibling_due_fee);
                                    // echo '<pre>';print_r($student_sibling_discount_fee);

                                    // exit();

                                    $total_amount = 0;
                                    $total_deposite_amount = 0; 
                                    $total_fine_amount = 0;
                                    $total_fees_fine_amount = 0;
                              
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;
                                    $i = 0;
                                    foreach ($student_sibling_due_fee as $key => $fee) {

                                        if($i > 0 && (!empty($fee->fees))){
                                            // echo "<script type=\"text/javascript\">console.log('fee value (sibling loop):', {i: " . (int)$i . ", fee: " . json_encode($fee, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "});</script>";
                                            ?>
                                               <tr class="box box-solid total-bg">
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" class="text text-left" ><?php echo $this->lang->line('total'); ?></td>
                                        <td class="text text-right">
                                            <?php
                                            echo $currency_symbol . number_format($total_amount, 2, '.', '')."<span class='text text-danger'>+".  number_format($total_fees_fine_amount, 2, '.', '')."</span>";
                                            ?>
                                                
                                            </td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>

                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_discount_amount + $alot_fee_discount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_fine_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($total_balance_amount - $alot_fee_discount, 2, '.', ''));
                                            ?></td>  <td class="text text-right"></td>
                                        </tr>
                                            <?php
                                        }
                                        
                                        if (!empty($fee->fees)) {
                                            $i++;
                                        }

                                        foreach ($fee->fees as $fee_key => $fee_value) {
                                     
                                      //  echo $next = $fee_value['fee_groups_id'];
                                        //print_r($fee_value);
                                            $fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
                                            $fees_fine_amount = 0;
                                            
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

                                            if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != NULL) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) {
                                                $fees_fine_amount=$fee_value->fine_amount;
                                                $total_fees_fine_amount=$total_fees_fine_amount+$fee_value->fine_amount;
                                           }

                                            $total_amount = $total_amount + $fee_value->amount;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                            ?>
                                            <?php
                                            if ($feetype_balance > 0 && strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))) {
                                                ?>
                                                <tr class="danger font12">
                                                    <?php
                                                } else {
                                                    ?>
                                                <tr class="dark-gray">
                                                    <?php
                                                }
                                                ?>
                                                <td><input id="<?php echo $fee_value->fee_groups_feetype_id ?>" class="group_check checkbox" type="checkbox" name="fee_checkbox" data-fee_master_id="<?php echo $fee_value->id ?>"  data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"></td>
                                                
                                                <td align="left"><?php
                                                    echo ltrim($fee_value->name,$student['id']) . " (" . $fee_value->type . ")";
                                                    ?></td>
                                                <td align="left"><?php echo rtrim($fee_value->code,$student['id']); ?></td>
                                                
                                                <td align="left" class="text text-left">

                                                    <?php
                                                    if ($fee_value->due_date == "0000-00-00") {
                                                        
                                                    } else {

                                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_value->due_date));
                                                    }
                                                    ?>
                                                </td>
                                                <td align="left" class="text text-left width85">
                                                    <?php
                                                    if ($feetype_balance == 0) {
                                                        ?><span class="label label-success"><?php echo $this->lang->line('paid'); ?></span><?php
                                                    } else if (!empty($fee_value->amount_detail)) {
                                                        ?><span class="label label-warning"><?php echo $this->lang->line('partial'); ?></span><?php
                                                    } else {
                                                        ?><span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span><?php
                                                        }
                                                        ?>

                                                </td>
                                                <td class="text text-right">
                                                    <?php echo $fee_value->amount;
                                                     if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != NULL) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) {
                                                        ?>
                                                    <span class="text text-danger"><?php echo " + ".($fee_value->fine_amount); ?></span>
                                                        <?php          
                                                                }
                                                     ?>
                                                        

                                                    </td>

                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_discount, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_fine, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    echo (number_format($fee_paid, 2, '.', ''));
                                                    ?></td>
                                                <td class="text text-right"><?php
                                                    $display_none = "ss-none";
                                                    if ($feetype_balance > 0) {
                                                        $display_none = "";

                                                        echo (number_format($feetype_balance, 2, '.', ''));
                                                    }
                                                    ?>
                                                </td>
                                                <td width="100">
                                                    <div class="btn-group">
                                                      <div class="pull-right">  
                                                        <button style="background-color:green;" type="button" data-student_session_id="<?php echo $fee->student_session_id; ?>" data-student_fees_master_id="<?php echo $fee->id; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"
                                                                data-group="<?php echo rtrim($fee_value->name,$student['id']); ?>"
                                                                data-type="<?php echo rtrim($fee_value->code,$student['id']); ?>"
                                                                data-amount="<?php  echo $feetype_balance; ?>"
                                                                class="btn btn-xs btn-default myCollectFeeBtn <?php echo $display_none; ?>"
                                                                title="<?php echo $this->lang->line('add_fees'); ?>" data-toggle="modal" data-target="#myFeesModal"
                                                                ><i class="fa fa-plus"> Deposit Fee</i></button>


                                                        <button  class="btn btn-xs btn-default printInv" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"
                                                                 title="<?php echo $this->lang->line('print'); ?>"
                                                                 ><i class="fa fa-print"> Print</i> </button>
                                                    </div>
                                                  </div>
                                                </td>


                                            </tr>

                                            <?php
                                            if (!empty($fee_value->amount_detail)) {

                                                $fee_deposits = json_decode(($fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    ?>
                                                    <tr class="white-td">
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td align="left"></td>
                                                        <td class="text-right">
                                                            <input  multiple="" ch="<?php echo $fee_value->fee_groups_feetype_id ?>" class="checkbox tra <?php echo $fee_value->fee_groups_feetype_id ?>"type="checkbox"  value="<?php echo  $fee_deposits_value->inv_no; ?>" name="tra[]">
                                                        </td>
                                                        <td class="text-right"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" /></td>
                                                        <td class="text text-left">


                                                            <a href="#" data-toggle="popover" class="detail_popover" > <?php echo  $fee_deposits_value->inv_no; ?></a>
                                                            <div class="fee_detail_popover" style="display: none">
                                                                <?php
                                                                if ($fee_deposits_value->description == "") {
                                                                    ?>
                                                                    <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <p class="text text-info"><?php echo $fee_deposits_value->description; ?></p>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>


                                                        </td>
                                                        <td class="text text-left"><?php echo $fee_deposits_value->payment_mode; ?></td>
                                                        <td class="text text-left">

                                                            <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date)); ?>
                                                        </td>
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount_discount, 2, '.', '')); ?></td>
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount_fine, 2, '.', '')); ?></td>
                                                        <td class="text text-right"><?php echo (number_format($fee_deposits_value->amount, 2, '.', '')); ?></td>
                                                        <td></td>
                                                        <td class="text text-right">
                                                            <div class="btn-group ">
                                                               <div class="pull-right">                          
                                                                <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                    <button style="background-color:red;" class="btn btn-default btn-xs" data-invoiceno="<?php echo  $fee_deposits_value->inv_no; ?>" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>" data-toggle="modal" data-target="#confirm-delete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                        <i class="fa fa-undo"> Revert </i>
                                                                    </button>
                                                                <?php } ?>
                                                               
                                                                 <?php 
                                                                 if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                     <button  amount_discount= "<?php echo $fee_deposits_value->amount_discount ?>"  amount_fine="<?php echo $fee_deposits_value->amount_fine ?>" date="<?php echo $fee_deposits_value->date ?>" inv_no="<?php echo $fee_deposits_value->inv_no ?>" amount="<?php echo $fee_deposits_value->amount ?>" style="background-color:green;" type="button" data-amount_detail="<?php 
                                                                     echo $fee->student_session_id ?>"  payment_mode = "<?php echo $fee_deposits_value->payment_mode; ?>"
                                                                     student_session_id="<?php echo $fee->student_session_id; ?>" student_fees_master_id="<?php echo $fee->id; ?>" fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"
                                                                     amount_total = "<?php echo $fee_value->amount ?>"
                                                                    data-group="<?php echo rtrim($fee_value->name,$student['id']); ?>"
                                                                    data-type="<?php echo rtrim($fee_value->code,$student['id']); ?>"
                                                                    class="btn btn-xs btn-default myCollectFeeBtn_Edit " desc = "<?php echo $fee_deposits_value->description ?>"
                                                                    title="Edit Fees" data-toggle="modal" data-target="#myFeesModal_Edit"
                                                                    ><i class="fa fa-pencil"> Edit</i></button>

                                                                <?php } ?>
                                                                <?php if($fee_deposits_value->accepted){?>
                                                                <a  href="/studentfee/updateFee/<?php echo $fee_value->id.'/'.$fee_value->fee_groups_feetype_id . "/" . $fee_deposits_value->inv_no; ?>"  >Received </a>
                                                                <?php }?>
                                                                <button  class="btn btn-xs btn-default printDoc" data-main_invoice="<?php echo $fee_value->student_fees_deposite_id ?>" data-sub_invoice="<?php echo $fee_deposits_value->inv_no ?>"  title="<?php echo $this->lang->line('print'); ?>"><i class="fa fa-print"> Print Receipt</i> </button>
                                                            </div>
                                                          </div>  
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <?php
                                        }
                                    }
                                    ?>
                                    <?php 
                                    if (!empty($student_sibling_discount_fee)) {

                                        foreach ($student_sibling_discount_fee as $discount_key => $discount_value) {
                                            ?>
                                            <tr class="dark-light">
                                                <td></td>
                                                <td align="left"> <?php echo $this->lang->line('discount'); ?> </td>
                                                <td align="left">
                                                    <?php echo $discount_value['code']; ?>
                                                </td>
                                                <td align="left"></td>
                                                <td align="left" class="text text-left">
                                                    <?php
                                                    if ($discount_value['status'] == "applied") {
                                                        ?>
                                                        <a href="#" data-toggle="popover" class="detail_popover" >

                                                            <?php echo $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']) . " : " . $discount_value['payment_id']; ?>

                                                        </a>
                                                        <div class="fee_detail_popover" style="display: none">
                                                            <?php
                                                            if ($discount_value['student_fees_discount_description'] == "") {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $discount_value['student_fees_discount_description'] ?></p>
                                                                <?php
                                                            }
                                                            ?>

                                                        </div>
                                                        <?php
                                                    } else {
                                                        echo '<p class="text text-danger">' . $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']);
                                                    }
                                                    ?>

                                                </td>
                                                <td></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td  class="text text-right">
                                                    <?php
                                                    $alot_fee_discount = $alot_fee_discount;
                                                    ?>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    <div class="btn-group ">
                                                        <div class="pull-right">
                                                        <?php
                                                        if ($discount_value['status'] == "applied") {
                                                            ?>

                                                            <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_delete')) { ?>
                                                                <button class="btn btn-default btn-xs" data-discounttitle="<?php echo $discount_value['code']; ?>" data-discountid="<?php echo $discount_value['id']; ?>" data-toggle="modal" data-target="#confirm-discountdelete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                    <i class="fa fa-undo"> </i>
                                                                </button>
                                                                <?php
                                                            }
                                                        }
                                                        ?>

                                                        <button type="button" data-modal_title="<?php echo $this->lang->line('discount') . " : " . $discount_value['code']; ?>" data-student_fees_discount_id="<?php echo $discount_value['id']; ?>"
                                                                class="btn btn-xs btn-default applydiscount"
                                                                title="<?php echo $this->lang->line('apply_discount'); ?>"
                                                                ><i class="fa fa-check"></i>
                                                        </button>

                                                    </div>
                                                   </div> 
                                                </td>
                                            </tr>
                                            <?php
                                           
                                        }
                                    }
                                    ?>
 

                                    <tr class="box box-solid total-bg">
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" class="text text-left">
                                            <?php echo $this->lang->line('grand_total'); ?>
                                        </td>
                                        <td class="text text-right">
                                            <?php
                                            echo $currency_symbol . number_format($total_amount, 2, '.', '')."<span class='text text-danger'>+".  number_format($total_fees_fine_amount, 2, '.', '')."</span>";
                                            ?>
                                                
                                        </td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>
                                        <td class="text text-left"></td>

                                        <td class="text text-right total_discount_amount">
                                            <?php echo ($currency_symbol . number_format($total_discount_amount + $alot_fee_discount, 2, '.', '')); ?>
                                        </td>
                                        <td class="text text-right total_fine_amount">
                                            <?php echo ($currency_symbol . number_format($total_fine_amount, 2, '.', '')); ?>
                                        </td>
                                        <td class="text text-right total_deposite_amount">
                                            <?php echo ($currency_symbol . number_format($total_deposite_amount, 2, '.', '')); ?>
                                        </td>
                                        <td class="text text-right">
                                            <?php echo ($currency_symbol . number_format($total_balance_amount - $alot_fee_discount, 2, '.', '')); ?>
                                        </td>  
                                        <td class="text text-right"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <!-- /.box-body -->
                </div>


            </div>
            <!--/.col (left) -->

        </div>

        <?php } } ?>

        <!-- siblings -->

    </section>

</div>
<div class="modal fade" id="myFeesModal_Edit" role="dialog">
    <form method="post" >
        
    
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                    <div class="box-body">

                        <input  type="hidden" class="form-control" name="student_fees_master_id_edit" id="student_fees_master_id_edit" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" name="total_amount_edit" id="total_amount_edit" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" name="inv_no" id="inv_no" />
                        <input  type="hidden" class="form-control" name="fee_groups_feetype_id_edit" id="fee_groups_feetype_id_edit" value="0" readonly="readonly"/>
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input name="date_edit" placeholder="" type="date" class="form-control" id="date_edit" >
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3"  class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> *</small></label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" name="amount_edit" class="form-control "  id="amount_edit" value="0"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>
                        
                        <!--  <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('discount'); ?> <?php echo $this->lang->line('group'); ?></label>
                            <div class="col-sm-9">
                                <select class="form-control modal_discount_group" id="discount_group">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div> -->

                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('discount'); ?><small class="req"> *</small></label>
                            <div class="col-sm-9">
                                <div class="row">  
                                    <div class="col-md-5 col-sm-5">
                                        <div class="">
                                            <input type="text" name="amount_discount_edit" class="form-control" id="amount_discount_edit"  value="0">
                                            <span class="text-danger" id="amount_discount_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-2 ltextright">
                                        <label for="inputPassword3" class="control-label"><?php echo $this->lang->line('fine'); ?><small class="req">*</small></label>
                                    </div>
                                    <div class="col-md-5 col-sm-5">
                                        <div class="">
                                            <input type="text" name="amount_fine_edit" class="form-control" id="amount_fine_edit" value="0">

                                            <span class="text-danger" id="amount_fine_error"></span>
                                        </div>
                                    </div>
                                </div>  
                            </div><!--./col-sm-9-->
                        </div>

                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label">
                                <?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?>
                            </label>
                            <div class="col-sm-9">
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Cash" ><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>

                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div> 
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="description_edit" name="description_edit" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">
                    <?php echo $this->lang->line('cancel'); ?>
                </button>
                <button type="button" class="btn cfees edit_button" id="load" data-action="collect" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> Edit </button>
            
            </div>
        </div> 

    </div>
    </form>
</div>


<div class="modal fade" id="myFeesModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal balanceformpopup">
                    <div class="box-body">

                        <input  type="hidden" class="form-control" id="std_id" value="<?php echo $student["student_session_id"]; ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="parent_app_key" value="<?php echo $student['app_key'] ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="guardian_phone" value="<?php echo $student['guardian_phone'] ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="guardian_email" value="<?php echo $student['guardian_email'] ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/>
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="date" name="admission_date" placeholder="" type="text" class="form-control date_fee"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>" readonly="readonly"/>
                                 <!-- // changed data -->
                                 <!-- <input id="payment_date" name="payment_date" placeholder="" type="text" class="form-control date_fee" value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>" readonly="readonly" /> -->
                                    <!-- //end data -->
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('amount'); ?><small class="req"> *</small></label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" class="form-control modal_amount" id="amount" value="0"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('discount'); ?> <?php echo $this->lang->line('group'); ?></label>
                            <div class="col-sm-9">
                                <select class="form-control modal_discount_group" id="discount_group">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label">
                                <?php echo $this->lang->line('discount'); ?>
                                <small class="req"> *</small>
                            </label>
                            <div class="col-sm-9">
                                <div class="row">  
                                    <div class="col-md-5 col-sm-5">
                                        <div class="">
                                            <input type="text" class="form-control" id="amount_discount"  value="0">

                                            <span class="text-danger" id="amount_discount_error"></span></div>
                                    </div>
                                    <div class="col-md-2 col-sm-2 ltextright">

                                        <label for="inputPassword3" class="control-label"><?php echo $this->lang->line('fine'); ?><small class="req">*</small></label>
                                    </div>
                                    <div class="col-md-5 col-sm-5">
                                        <div class="">
                                            <input type="text" name="amount_fine" class="form-control" id="amount_fine" value="0">

                                            <span class="text-danger" id="amount_fine_error"></span>
                                        </div>
                                    </div>
                                </div>  
                            </div><!--./col-sm-9-->
                        </div>

                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label">
                                <?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?>
                            </label>
                            <div class="col-sm-9">
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" checked="" value="Cash" ><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="bank_transfer"><?php echo $this->lang->line('bank_transfer'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="upi"><?php echo $this->lang->line('upi'); ?>
                                </label>
                                                                <!-- added on 16/03/26 -->
                                <div class="form-group upi_apps_section" style="display:none;">
<label class="col-sm-3 control-label">UPI App</label>

<div class="col-sm-9">

<label class="radio-inline">
<input type="radio" name="upi_app" value="PhonePe"> PhonePe
</label>

<label class="radio-inline">
<input type="radio" name="upi_app" value="GooglePay"> Google Pay
</label>

<label class="radio-inline">
<input type="radio" name="upi_app" value="Paytm"> Paytm
</label>

</div>
</div>
<!-- end -->
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="card"><?php echo $this->lang->line('card'); ?>
                                </label>
                                <span class="text-danger" id="payment_mode_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">
                    <?php echo $this->lang->line('cancel'); ?>
                </button>

                <button type="button" class="btn cfees save_button" id="load" data-action="collect" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> 
                    <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> 
                </button>

                <button type="button" class="btn cfees save_button" id="load" data-action="print" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> 
                    <?php echo $currency_symbol; ?> 
                    <?php echo $this->lang->line('collect') . " & " . $this->lang->line('print'); ?>
                </button>

            </div>
        </div> 

    </div>
</div>



<div class="modal fade" id="myDisApplyModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center discount_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal">
                    <div class="box-body">
                        <input  type="hidden" class="form-control" id="student_fees_discount_id"  value=""/>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment_id'); ?> <small class="req">*</small></label>
                            <div class="col-sm-9">

                                <input type="text" class="form-control" id="discount_payment_id" >

                                <span class="text-danger" id="discount_payment_id_error"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('description'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="dis_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <button type="button" class="btn cfees dis_apply_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('apply_discount'); ?></button>
            </div>
        </div>

    </div>
</div>


<div class="delmodal modal fade" id="confirm-discountdelete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p><?php echo $this->lang->line('are_you_sure_want_to_revert'); ?> <b class="discount_title"></b> <?php echo $this->lang->line('discount_this_action_is_irreversible');?></p>
                <p><?php echo $this->lang->line('do_you_want_to_proceed')?></p>
                <p class="debug-url"></p>
                <input type="hidden" name="discount_id"  id="discount_id" value="">

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-discountdel"><?php echo $this->lang->line('revert'); ?></a>
            </div>
        </div>
    </div>
</div>


<div class="delmodal modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p><?php echo $this->lang->line('are_you_sure_want_to_delete'); ?> <b class="invoice_no"></b> <?php echo $this->lang->line('invoice_this_action_is_irreversible')?></p>
                 <p><?php echo $this->lang->line('do_you_want_to_proceed')?></p>
                <p class="debug-url"></p>
                <input type="hidden" name="main_invoice"  id="main_invoice" value="">
                <input type="hidden" name="sub_invoice" id="sub_invoice"  value="">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-ok"><?php echo $this->lang->line('revert'); ?></a>
            </div>
        </div>
    </div>
</div>


<div class="norecord modal fade" id="confirm-norecord" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">


                <p><?php echo $this->lang->line('no_record_found'); ?></p>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>

            </div>
        </div>
    </div>
</div>



<div id="listCollectionModal" class="modal fade">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="collect_fee_group">
            <div class="modal-content">
            <!-- //================ -->
            <input  type="hidden" class="form-control" id="group_std_id" name="student_session_id" value="<?php echo $student["student_session_id"]; ?>" readonly="readonly"/>
            <input  type="hidden" class="form-control" id="group_parent_app_key" name="parent_app_key" value="<?php echo $student['parent_app_key'] ?>" readonly="readonly"/>
            <input  type="hidden" class="form-control" id="group_guardian_phone" name="guardian_phone" value="<?php echo $student['guardian_phone'] ?>" readonly="readonly"/>

            <input  type="hidden" class="form-control" id="group_guardian_email" name="guardian_email" value="<?php echo $student['guardian_email'] ?>" readonly="readonly"/>
            <!-- //================ -->
                <div class="modal-header">
                    <a href="javascript:void(0);" class="close" data-dismiss="modal" aria-hidden="true">&times;</a>
                    <h4 class="modal-title"><?php echo $this->lang->line('collect') . " " . $this->lang->line('fees'); ?></h4>
                </div>
                <div class="alert alert-success success_msg_box" style="display:none;"></div>
                <div class="modal-body">


                </div>
                <div class="modal-footer">
                    
                    <button type="button" action="pay" class="btn btn-primary payment_collect" data-loading-text="<i class='fa fa-spinner fa-spin '></i><?php echo $this->lang->line('processing')?>">
                        <i class="fa fa-money"></i> <?php echo $this->lang->line('pay'); ?>
                    </button>

                    <button type="button" action="pay_and_print" class="btn btn-primary" data-loading-text="<i class='fa fa-spinner fa-spin '></i><?php echo $this->lang->line('processing'); ?>">
                        <i class="fa fa-money"></i>
                        <?php echo $this->lang->line('pay') . " & " . $this->lang->line('print'); ?>
                    </button>

                    <!-- pay_and_print -->

                </div>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">

    $(document).ready(function () {

        /*$('#collect_fee_group').submit(function(event) {
            
            event.preventDefault(); // Prevents the default form submission
            
            $.ajax({
                    url: 'https://jsonplaceholder.typicode.com/posts/1', // Sample API endpoint
                    method: 'GET',
                    dataType: 'json', // Expected data type
                    success: function(data) {
                        // Display response data in the 'result' div
                        $('#result').html('<h2>Title: ' + data.title + '</h2><p>Body: ' + data.body + '</p>');
                    },
                    error: function(xhr, status, error) {
                        // Handle errors if any
                        console.error('Error:', error);
                    }
            });
            
            // Then submit the form using jQuery
            $(this).unbind('submit').submit(); // Unbind any existing submit event handlers and submit the form
        });*/

                
        $(document).on('click', '.printDoc', function () {
            
            var main_invoice = $(this).data('main_invoice');
            var sub_invoice = $(this).data('sub_invoice');
            var student_session_id = '<?php echo $student['student_session_id'] ?>';

            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByName") ?>',
                type: 'post',
                data: {'student_session_id': student_session_id, 'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
                success: function (response) {
                    Popup(response,'true');
                }
            });
        });
        
        $(document).on('click', '.printInv', function () {
            var fee_master_id = $(this).data('fee_master_id');
            var fee_session_group_id = $(this).data('fee_session_group_id');
            var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByGroup") ?>',
                type: 'post',
                data: {'fee_groups_feetype_id': fee_groups_feetype_id, 'fee_master_id': fee_master_id, 'fee_session_group_id': fee_session_group_id},
                success: function (response) {
                     Popup(response,'true');
                }
            });
        });
    });

</script>


<!-- <script type="text/javascript">
    
    $(document).on('click', '.save_button', function (e) {
        
        var $this = $(this);
        var action = $this.data('action');
        $this.button('loading');
        var form = $(this).attr('frm');
        var feetype = $('#feetype_').val();
        var date = $('#date').val();
        var student_session_id = $('#std_id').val();
        var amount = $('#amount').val();
        var amount_discount = $('#amount_discount').val();
        var amount_fine = $('#amount_fine').val();
        var description = $('#description').val();
        var parent_app_key = $('#parent_app_key').val();
        var guardian_phone = $('#guardian_phone').val();
        var guardian_email = $('#guardian_email').val();
        var student_fees_master_id = $('#student_fees_master_id').val();
        var fee_groups_feetype_id = $('#fee_groups_feetype_id').val();
        var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
        
        if(payment_mode == undefined){
            
            alert("select payment_mode");
            return false;
        }

        var student_fees_discount_id = $('#discount_group').val();
        
        $.ajax({
                url: '<?php echo site_url("studentfee/addstudentfee") ?>',
                type: 'post',
                data: {action: action, student_session_id: student_session_id, date: date, type: feetype, amount: amount, amount_discount: amount_discount, amount_fine: amount_fine, description: description, student_fees_master_id: student_fees_master_id, fee_groups_feetype_id: fee_groups_feetype_id, payment_mode: payment_mode, guardian_phone: guardian_phone, guardian_email: guardian_email, student_fees_discount_id: student_fees_discount_id, parent_app_key: parent_app_key},
                dataType: 'json',
                success: function (response) {
                    
                    $this.button('reset');
                    
                    if (response.status === "success") {
                        
                        if (action === "collect") {
                            
                            location.reload(true);
                        
                        } else if (action === "print") {
                            
                            Popup(response.print, true);
                        }
                    
                    } else if (response.status === "fail") {
                        
                        $.each(response.error, function (index, value) {
                            
                            var errorDiv = '#' + index + '_error';
                            $(errorDiv).empty().append(value);
                        });
                    }
                }
        });
    });
</script> -->


<script>
    
    var base_url = '<?php echo base_url() ?>';

    function Popup(data, winload = false){

        var frame1 = $('<iframe />').attr("id", "printDiv");
        frame1[0].name = "frame1";
        frame1.css({"position": "absolute", "top": "-1000000px"});
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html>');
        frameDoc.document.write('<head>');
        frameDoc.document.write('<title></title>');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/bootstrap/css/bootstrap.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/font-awesome.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/ionicons.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/AdminLTE.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/skins/_all-skins.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/iCheck/flat/blue.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/morris/morris.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/datepicker/datepicker3.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/daterangepicker/daterangepicker-bs3.css">');
        frameDoc.document.write('</head>');
        frameDoc.document.write('<body>');
        frameDoc.document.write(data);
        frameDoc.document.write('</body>');
        frameDoc.document.write('</html>');
        frameDoc.document.close();
        setTimeout(function () {
        document.getElementById('printDiv').contentWindow.focus();
        document.getElementById('printDiv').contentWindow.print();
            // frame1.remove();
            if (winload) {
                window.location.reload(true);
            }
        }, 500);


        return true;
    }
    
    $(document).ready(function () {
        $('.delmodal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });
        $('#listCollectionModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });

        $('#confirm-delete').on('show.bs.modal', function (e) {
            
            $('.invoice_no', this).text("");
            $('#main_invoice', this).val("");
            $('#sub_invoice', this).val("");

            $('.invoice_no', this).text($(e.relatedTarget).data('invoiceno'));
            $('#main_invoice', this).val($(e.relatedTarget).data('main_invoice'));
            $('#sub_invoice', this).val($(e.relatedTarget).data('sub_invoice'));
        });

        $('#confirm-discountdelete').on('show.bs.modal', function (e) {
            $('.discount_title', this).text("");
            $('#discount_id', this).val("");
            $('.discount_title', this).text($(e.relatedTarget).data('discounttitle'));
            $('#discount_id', this).val($(e.relatedTarget).data('discountid'));
        });

        $('#confirm-delete').on('click', '.btn-ok', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var main_invoice = $('#main_invoice').val();
            var sub_invoice = $('#sub_invoice').val();
            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });

        $('#confirm-discountdelete').on('click', '.btn-discountdel', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var discount_id = $('#discount_id').val();


            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteStudentDiscount") ?>',
                dataType: 'JSON',
                data: {'discount_id': discount_id},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });


       
        $('.detail_popover').popover({
            placement: 'right',
            title: '',
            trigger: 'hover',
            container: 'body', 
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });
    });
    var fee_amount = 0;
</script>

<script type="text/javascript">
    
    $("#myFeesModal").on('shown.bs.modal', function (e) {
        
        e.stopPropagation();
        
        var discount_group_dropdown = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        var data = $(e.relatedTarget).data();
        var modal = $(this);
        var type = data.type;
        var amount = data.amount;
        var group = data.group;
        var fee_groups_feetype_id = data.fee_groups_feetype_id;
        var student_fees_master_id = data.student_fees_master_id;
        var student_session_id = data.student_session_id;

        $('.fees_title').html("");
        $('.fees_title').html("<b>" + group + ":</b> " + type);
        $('#fee_groups_feetype_id').val(fee_groups_feetype_id);
        $('#student_fees_master_id').val(student_fees_master_id);



        $.ajax({ 
            type: "post",
            url: '<?php echo site_url("studentfee/geBalanceFee") ?>',
            dataType: 'JSON',
            data: {'fee_groups_feetype_id': fee_groups_feetype_id,
                'student_fees_master_id': student_fees_master_id,
                'student_session_id': student_session_id
            },
            beforeSend: function () {
                $('#discount_group').html("");
                $("span[id$='_error']").html("");
                $('#amount').val("");
                $('#amount_discount').val("0");
                $('#amount_fine').val("0");
                modal.addClass('modal_loading');
            },
            success: function (data) {

                if (data.status === "success") {
                    fee_amount = data.balance;

                    //$('#amount').val(data.balance);
                    $('#amount').val(amount);

                    $('#amount_fine').val(data.remain_amount_fine);


                    $.each(data.discount_not_applied, function (i, obj)
                    {
                        discount_group_dropdown += "<option value=" + obj.student_fees_discount_id + " data-disamount=" + obj.amount + ">" + obj.code + "</option>";
                    });
                    $('#discount_group').append(discount_group_dropdown);




                }
            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");

            },
            complete: function () {
                modal.removeClass('modal_loading');
            }
        });


    });

</script>

<script type="text/javascript">
    
    $(document).ready(function () {
        $.extend($.fn.dataTable.defaults, {
            searching: false,
            ordering: false,
            paging: false,
            bSort: false,
            info: false
        });
    });

    $(document).ready(function () {
        $('.table-fixed-header').fixedHeader();
    });

    //  $(window).on('resize', function () {
    //    $('.header-copy').width($('.table-fixed-header').width())
    //});

    (function ($) {

        $.fn.fixedHeader = function (options) {
            var config = {
                topOffset: 50
                        //bgColor: 'white'
            };
            if (options) {
                $.extend(config, options);
            }

            return this.each(function () {
                var o = $(this);

                var $win = $(window);
                var $head = $('thead.header', o);
                var isFixed = 0;
                var headTop = $head.length && $head.offset().top - config.topOffset;

                function processScroll() {
                    if (!o.is(':visible')) {
                        return;
                    }
                    if ($('thead.header-copy').size()) {
                        $('thead.header-copy').width($('thead.header').width());
                    }
                    var i;
                    var scrollTop = $win.scrollTop();
                    var t = $head.length && $head.offset().top - config.topOffset;
                    if (!isFixed && headTop !== t) {
                        headTop = t;
                    }
                    if (scrollTop >= headTop && !isFixed) {
                        isFixed = 1;
                    } else if (scrollTop <= headTop && isFixed) {
                        isFixed = 0;
                    }
                    isFixed ? $('thead.header-copy', o).offset({
                        left: $head.offset().left
                    }).removeClass('hide') : $('thead.header-copy', o).addClass('hide');
                }
                $win.on('scroll', processScroll);

                // hack sad times - holdover until rewrite for 2.1
                $head.on('click', function () {
                    if (!isFixed) {
                        setTimeout(function () {
                            $win.scrollTop($win.scrollTop() - 47);
                        }, 10);
                    }
                });

                $head.clone().removeClass('header').addClass('header-copy header-fixed').appendTo(o);
                var header_width = $head.width();
                o.find('thead.header-copy').width(header_width);
                o.find('thead.header > tr:first > th').each(function (i, h) {
                    var w = $(h).width();
                    o.find('thead.header-copy> tr > th:eq(' + i + ')').width(w);
                });
                $head.css({
                    margin: '0 auto',
                    width: o.width(),
                    'background-color': config.bgColor
                });
                processScroll();
            });
        };

    })(jQuery);


    $(".applydiscount").click(function () {
        $("span[id$='_error']").html("");
        $('.discount_title').html("");
        $('#student_fees_discount_id').val("");
        var student_fees_discount_id = $(this).data("student_fees_discount_id");
        var modal_title = $(this).data("modal_title");


        $('.discount_title').html("<b>" + modal_title + "</b>");

        $('#student_fees_discount_id').val(student_fees_discount_id);
        $('#myDisApplyModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    });

    $(document).on('click', '.dis_apply_button', function (e) {
        var $this = $(this);
        $this.button('loading');

        var discount_payment_id = $('#discount_payment_id').val();
        var student_fees_discount_id = $('#student_fees_discount_id').val();
        var dis_description = $('#dis_description').val();

        $.ajax({
            url: '<?php echo site_url("admin/feediscount/applydiscount") ?>',
            type: 'post',
            data: {
                discount_payment_id: discount_payment_id,
                student_fees_discount_id: student_fees_discount_id,
                dis_description: dis_description
            },
            dataType: 'json',
            success: function (response) {
                $this.button('reset');
                if (response.status === "success") {
                    location.reload(true);
                } else if (response.status === "fail") {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            }
        });
    });

</script>

<script type="text/javascript">
    

    function validateDiscountAmountPairs() {
                
        const discountInputs = document.querySelectorAll('.modal_dis_am');
        const amountInputs = document.querySelectorAll('.amount_to_be_pay');

        for (let i = 0; i < discountInputs.length; i++) {

            const totalAmount = parseFloat($(amountInputs[i]).attr('data-amount'));

            const discountValue = parseFloat($(discountInputs[i]).val());
            const amountValue   = parseFloat($(amountInputs[i]).val());
            const payAmount     = discountValue + amountValue;

            if (isNaN(discountValue) || isNaN(amountValue) || discountValue > totalAmount || payAmount > totalAmount) {
                        
                //alert(`Invalid discount for pair ${i + 1}`);
                var errorMessage = '<span class="error-txt">Please enter valid amount or discount.</span>';
                
                $(`<div class="error-message">${errorMessage}</div>`).insertBefore(`.row_counter-${i + 1}`);
                
                return false; // Validation failed
            }
        }
                
        console.log('All discount and amount pairs are valid.');
        return true; // Validation passed
    }


</script>

<script type="text/javascript">


    function print_invoice(array_to_print){

        $.ajax({
                
                url: '<?php echo site_url("studentfee/printFeesByGroupArray") ?>',
                type: 'post',
                data: {'data': JSON.stringify(array_to_print)},
                success: function (response) {
                            
                    Popup(response,'true');
                }
        });
    }
    
    $(document).ready(function () {
        
        $(document).on('click', '.printSelected', function () {
            
            var array_to_print = [];
            
            $.each($("input[name='fee_checkbox']:checked"), function () {
                
                var fee_session_group_id  = $(this).data('fee_session_group_id');
                var fee_master_id         = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
                
                item = {};
                item ["fee_session_group_id"]  = fee_session_group_id;
                item ["fee_master_id"]         = fee_master_id;
                item ["fee_groups_feetype_id"] = fee_groups_feetype_id;

               array_to_print.push(item);
            
            });

            $.each($("input[name='tra[]']:checked"), function () {
               
                it = {};
                it["rec_no"]= $(this).val();
                array_to_print.push(it);
            });

            if (array_to_print.length === 0) {
                
                alert("<?php echo $this->lang->line('no_record_selected'); ?>");
            
            } else {

                //print_invoice(array_to_print);

                $.ajax({
                
                    url: '<?php echo site_url("studentfee/printFeesByGroupArray") ?>',
                    type: 'post',
                    data: {'data': JSON.stringify(array_to_print)},
                    success: function (response) {
                                
                        Popup(response,'true');
                    }
                });
            }
        
        });


        $(document).on('click', '.collectSelected', function () {
            
            var $this = $(this);
            var array_to_collect_fees = [];

            $.each($("input[name='fee_checkbox']:checked"), function () {
                
                var fee_session_group_id = $(this).data('fee_session_group_id');
                var fee_master_id = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');

                item = {};
                item ["fee_session_group_id"] = fee_session_group_id;
                item ["fee_master_id"] = fee_master_id;
                item ["fee_groups_feetype_id"] = fee_groups_feetype_id;

                array_to_collect_fees.push(item);
            });

            $.ajax({
                    type: 'POST',
                    url: base_url + "studentfee/getcollectfee",
                    data: {'data': JSON.stringify(array_to_collect_fees)},
                    dataType: "JSON",
                    beforeSend: function () {
                        $this.button('loading');
                    },
                    success: function (data) {

                        $("#listCollectionModal .modal-body").html(data.view);
                     
                        $("#listCollectionModal").modal('show');
                        
                        $this.button('reset');
                    },
                    error: function (xhr) { // if error occured
                        
                        alert("Error occured.please try again");

                    },
                    complete: function () {
                        
                        $this.button('reset');
                    }
            });

        });

    });


    $(function () {
        $(document).on('change', "#discount_group", function () {
            
            var amount = $('option:selected', this).data('disamount');
            var balance_amount = (parseFloat(fee_amount) - parseFloat(amount)).toFixed(2);
            
            if (typeof amount !== typeof undefined && amount !== false) {
                
                $('div#myFeesModal').find('input#amount_discount').prop('readonly', true).val(amount);
                $('div#myFeesModal').find('input#amount').val(balance_amount);

            } else {
                
                $('div#myFeesModal').find('input#amount').val(fee_amount);
                $('div#myFeesModal').find('input#amount_discount').prop('readonly', false).val(0);
            }

        });
    });

    
    "strict mode";

    $('#collect_fee_group button[type="button"]').click(function (e) {

        e.preventDefault(); // avoid to execute the actual submit of the form.

        // Validate discount and amount pairs
        const isValid = validateDiscountAmountPairs();

        var action = $(this).attr('action'); //pay_and_print

        //console.log( $("#collect_fee_group").serialize() );

        if (isValid) {
            
            // If validation passed, you can proceed with the form submission

            var t_m      = $("#total_amount").val();
            var first_em = $("#fee_amount_1").val();
            var totalrow = $("#total_row").val();
            
            totalrow = Number(totalrow) - 1;
            
            var last_em = $("#fee_amount_"+totalrow).val();
            
            t_m = Number(t_m).toFixed(2);
            f_m = Number(first_em).toFixed(2);
           
            var actual = $("#total_amount_actual").val();
            var d = $("#discount_amount").val();

            f_m = f_m - Number(d);

            actual = Number(actual) - Number(d);

            var macth_am = Number(actual) - Number(t_m);
        
            var form = $(this);
            var url = "<?php echo site_url('studentfee/addfeegrp'); ?>"; //form.attr('action');

            var smt_btn = $(this).find("button[type=button]");

            
            var array_to_print = [];

            var selected_fee_master_id = $("#selected_fee_master_id").val();
            var selected_fee_session_group_id = $("#selected_fee_session_group_id").val();
            
            $.each($("input[name='fee_checkbox']:checked"), function () {

                var fee_session_group_id  = $(this).data('fee_session_group_id');
                var fee_master_id         = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');

                item = {};
                item ["fee_session_group_id"]  = fee_session_group_id;
                item ["fee_master_id"]         = fee_master_id;
                item ["fee_groups_feetype_id"] = fee_groups_feetype_id;

                array_to_print.push(item);
                
            });

            $.each($("input[name='tra[]']:checked"), function () {
                   
                it = {};
                it["rec_no"] = $(this).val();
                
                array_to_print.push(it);
            });

            $.ajax({
                    type: "POST",
                    url: "<?php echo site_url('studentfee/addfeegrp'); ?>",
                    //dataType: 'JSON',
                    data: $("#collect_fee_group").serialize(), // serializes the form's elements.
                    beforeSend: function () {
                        smt_btn.button('loading');
                    },
                    success: function (response) {

                        var obj = JSON.parse(response);

                        var responseData = obj.data;

                        if(obj.status==1){

                            var successMessage = "<div class='alert alert-success'>Fee paid successfully.</div>";

                            $("#listCollectionModal .modal-header").after(successMessage);

                            //$(`<div class="alert alert-success">${successMessage}</div>`).insertBefore('#date');

                            if (action != "pay_and_print") {

                                setTimeout(function() {

                                    window.location.reload();
                                
                                }, 3000); // 3000 milliseconds = 3 seconds

                            }
                        }

                        $.each(responseData, function(index, item) {

                            itemArr = {};
                            itemArr["rec_no"] = item.recipt_no;

                            array_to_print.push(itemArr);
                        });

                        if (action == "pay_and_print") {

                            $.ajax({
                                    url: '<?php echo site_url("studentfee/printFeesByGroupArray") ?>',
                                    type: 'post',
                                    data: {'data': JSON.stringify(array_to_print)},
                                    success: function (response) {
                                                    
                                        Popup(response,'true');
                                    }
                            });

                            //print and pay
                        
                        } else if (response.status === 0) {
                            
                            $.each(response.error, function (index, value) {
                                var errorDiv = '#form_collection_' + index + '_error';
                                $(errorDiv).empty().append(value);
                            });
                        }
                    },
                    error: function (xhr) { 

                        // if error occured

                        alert("Error occured.please try again");

                    },
                    complete: function () {
                        
                        smt_btn.button('reset');
                    }
            });

        } else {
            
            // If validation failed, you can handle it here
            //alert('Please enter valid amount !!!');
            //const errorMessage = '<span class="error-txt">Please Enter Correct value.</span>';
                
            //$(`<div class="error-message">${errorMessage}</div>`).insertBefore(`.row_counter-${i + 1}`);
                
            return false;
        }
        
    });

    $("#select_all").change(function () {  //"select all" change 
        
        $('input:checkbox').not(this).prop('checked', this.checked);
        // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
    });

    $(".group_check").change(function () {  //"select all" change 
        
        var ch = $(this).attr('id');
        // $("#" + ch).prop('checked', true);
        $('.'+ ch).not(this).prop('checked', this.checked);
        // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
    });

    $(".tra").change(function () {  //"select all" change 
        
        var ch = $(this).attr('ch');
        $("#" + ch).prop('checked', true);
        //$('#'+ ch).not(this).prop('checked', this.checked);
        // $(".checkbox").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
    });

    $(function () {
        
        $(document).on('keyup', "#total_amount", function () {
            
            var amount = $(this).val();
            $("#total_deposit_amount").val(amount);

        });

    });

    $(function () {
        
        $(document).on('blur', "#discount_amount", function () {
            var t_m = $("#total_amount").val();
            var d = $("#discount_amount").val();
            t_m = Number(t_m).toFixed(2);
            var amount = t_m - Number(d);
            amount = Number(amount).toFixed(2);
            $("#total_deposit_amount").val(amount);
            $("#total_amount").val(amount);

        });
    });


    $(document).on('change', ".amount_to_be_pay", function () {

            var c = $(this).attr('c');
            
            var data_amount = $(this).attr('data-amount');

            var discount_amount = $("#" + c + '_discount_amount').val();
            
            var fee_amount = $("#fee_amount_" + c).val();

            var feeamount = parseFloat(fee_amount).toString();

            var fine_amount = parseInt(feeamount) - parseInt(discount_amount);

            /*if (data_amount < fee_amount) {

                alert('Fee amount is greator then EMI amount.');

                var amount = fine_amount - discount_amount;

                $("#fee_amount_" + c).val(amount);

                return false;
            }

            if(feeamount == discount_amount){

                var amount = feeamount - discount_amount;

                alert(amount);

                $("#fee_amount_" + c).val(amount);

            }*/

            // var amount  = $("input[name='" + name + "']").val();
            // var fee_amount = parseFloat(amount).toString();
            // var discount_value = $("input[name='" + d_name + "']").val();

            // var FixedDiscountValue = parseInt(data_amount) - parseInt(fee_amount);

            // var f_amount = parseInt(discount_value) - parseInt(fee_amount);

            // $("input[name='" + d_name + "']").val(FixedDiscountValue);
            // $('#discount_amount').val(FixedDiscountValue);

    });

    $(function () {


        $(document).on('change', ".modal_dis_am", function () {
            
            var t_m = $(this).attr('amount');
            var c = $(this).attr('c');
            var d = $(this).val();
            
            var amount = $(this).val();
            var actual_amount = $(this).attr('data-amount');
            var f_discount = $('#discount_amount').val();

            var fee_amount = $("#fee_amount_" + c).val();
            var discount_amount = $("#" + c + '_discount_amount').val();

            if (parseInt(d) > parseInt(t_m)) {

                //alert("Discount cannot be greater than the amount.");
                const errorMessage = '<span class="error-txt">Discount cannot be greater than the amount.</span>';
                $(`<div class="error-message" style="margin-top:5px;">${errorMessage}</div>`).insertAfter(this);
                $(this).addClass('border-red');
                return false;
            
            }
            
            t_m = Number(t_m).toFixed(2);
            
            var amount = t_m - Number(d);
            
            amount = Number(amount).toFixed(2);

            //$("#"+c+'_am_pay').html(amount);
            
            $("#"+c+'_am_goona_pay').val(amount);
            $("#fee_amount_"+c).val(amount);
            
            var amm = 0;
            
            $('.modal_dis_am').each(function(i, obj) {
                
                amm = parseInt(amm) + parseInt($(obj).val());
            });
            
            $("#discount_amount").val(amm);
            

            var t_m = $("#total_amount_actual").val();
            var d = $("#discount_amount").val();
            t_m = Number(t_m).toFixed(2);
            var amount = t_m - Number(d);
            amount = Number(amount).toFixed(2);
            
            $("#total_deposit_amount").val(amount);
            $("#total_amount").val(amount);

            var c = $(this).attr('c');
            var d = $(this).val();
            

            var amm = 0;
            
            $('.amount_to_be_pay').each(function(i, obj) {
                amm = parseInt(amm) + parseInt($(obj).val());
            });
            
            amount = Number(amm).toFixed(2);

            $("#total_deposit_amount").val(amount);
            $("#total_amount").val(amount);

        });

        
        $(document).on('blur',".amount_to_be_pay", function () {
            
            var c = $(this).attr('c');
            var d = $(this).val();
            var amm = 0;

            $('.amount_to_be_pay').each(function(i, obj) {
                amm = parseInt(amm) + parseInt($(obj).val());
            });
            
            $("#"+c+'_am_goona_pay').val(d)

            amount = Number(amm).toFixed(2);
          
            $("#total_deposit_amount").val(amount);
            $("#total_amount").val(amount);

        });
    });



    $(".myCollectFeeBtn_Edit").click(function(){
        var amount = $(this).attr('amount');
        var amount_total = $(this).attr('amount_total');
        var date = $(this).attr('date');
        var discount = $(this).attr('amount_discount');
        var fine = $(this).attr('amount_fine');
        var inv_no = $(this).attr('inv_no');
        var payment_mode = $(this).attr('payment_mode');
        var desc = $(this).attr('desc');

        //var total = parseInt(amount) + parseInt(fine) + parseInt(discount);

        var student_fees_master_id = $(this).attr('student_fees_master_id');
        var fee_groups_feetype_id = $(this).attr('fee_groups_feetype_id');

        $("input[name=payment_mode_fee][value='"+payment_mode+"']").prop("checked",true);
        

        $("#amount_edit").val(amount);
        $("#date_edit").val(date);
        $("#amount_discount_edit").val(discount);
        $("#amount_fine_edit").val(fine);
        $("#amount_fine_edit").val(fine);
        $("#student_fees_master_id_edit").val(student_fees_master_id);
        $("#total_amount_edit").val(amount_total);

        $("#fee_groups_feetype_id_edit").val(fee_groups_feetype_id);
        $("#inv_no").val(inv_no);
        $("#description_edit").val(desc);



    });

    $(".edit_button").click(function(){
        
        var thisBtn = $(this);
        var thisForm = thisBtn.closest("form");
        var formData = new FormData(thisForm[0]);
        var total = parseInt($("#amount_edit").val()) + parseInt($("#amount_fine_edit").val()) + parseInt($("#amount_discount_edit").val());

        if($("#total_amount_edit").val()  < total ){
            
            alert('Invalid Entry pls check values');
            return false;
        }
        
        var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
        
        if(payment_mode == undefined){
            
            alert("select payment_mode");
            return false;
        }
        
        $.ajax({
                url: '<?php echo site_url("studentfee/edit_transcation") ?>',
                type: 'post',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    
                    window.location.reload();
                }
            });
    });

</script>

<!-- //adding data to show 13-03 -->
<script>
var show_upi_apps = true;
</script>
<!-- //end -->
<script type="text/javascript">
    
    $(document).on('click', '.save_button', function (e) {
        
        var $this = $(this);
        var action = $this.data('action');
        $this.button('loading');
        var form = $(this).attr('frm');
        var feetype = $('#feetype_').val();
        var date = $('#date').val();
        var student_session_id = $('#std_id').val();
        var amount = $('#amount').val();
        var amount_discount = $('#amount_discount').val();
        var amount_fine = $('#amount_fine').val();
        var description = $('#description').val();
        var parent_app_key = $('#parent_app_key').val();
        var guardian_phone = $('#guardian_phone').val();
        var guardian_email = $('#guardian_email').val();
        var student_fees_master_id = $('#student_fees_master_id').val();
        var fee_groups_feetype_id = $('#fee_groups_feetype_id').val();
        //adding data 13-03 to show upi types
        // var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
var upi_app = $('input[name="upi_app"]:checked').val();

if(payment_mode == 'upi' && upi_app){
payment_mode = "UPI - " + upi_app;
}        
//end
        if(payment_mode == undefined){
            
            alert("select payment_mode");
            return false;
        }

        var student_fees_discount_id = $('#discount_group').val();
        
        $.ajax({
                url: '<?php echo site_url("studentfee/addstudentfee") ?>',
                type: 'post',
                data: {action: action, student_session_id: student_session_id, date: date, type: feetype, amount: amount, amount_discount: amount_discount, amount_fine: amount_fine, description: description, student_fees_master_id: student_fees_master_id, fee_groups_feetype_id: fee_groups_feetype_id, payment_mode: payment_mode, guardian_phone: guardian_phone, guardian_email: guardian_email, student_fees_discount_id: student_fees_discount_id, parent_app_key: parent_app_key},
                dataType: 'json',
                success: function (response) {
                    
                    $this.button('reset');
                    
                    if (response.status === "success") {
                        
                        if (action === "collect") {
                            
                            location.reload(true);
                        
                        } else if (action === "print") {
                            
                            Popup(response.print, true);
                        }
                    
                    } else if (response.status === "fail") {
                        
                        $.each(response.error, function (index, value) {
                            
                            var errorDiv = '#' + index + '_error';
                            $(errorDiv).empty().append(value);
                        });
                    }
                }
        });
    });
    //adding data to show UPI optoins 13-03
    $(document).on('click','input[name="payment_mode_fee"]',function(){

var mode=$(this).val();

if(mode=='upi'){

if(show_upi_apps==false){
$('.upi_apps_section').hide();
return;
}

if($('.upi_apps_section').is(':visible')){
$('.upi_apps_section').slideUp();
$('input[name="upi_app"]').prop('checked',false);
}
else{
$('.upi_apps_section').slideDown();
}

}
else{

$('.upi_apps_section').slideUp();
$('input[name="upi_app"]').prop('checked',false);

}

});
$(document).on('click','input[name="upi_app"]',function(){

    var previouslyChecked = $(this).data('checked');

    $('input[name="upi_app"]').data('checked', false);

    if(previouslyChecked){
        $(this).prop('checked', false);
    } else {
        $(this).prop('checked', true);
        $(this).data('checked', true);
    }

});
//end
//adding data 13-03
// var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
var upi_app = $('input[name="upi_app"]:checked').val();

if(payment_mode == 'upi' && upi_app){
payment_mode = "UPI - " + upi_app;
}
//end
</script>




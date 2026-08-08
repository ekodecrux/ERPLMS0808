<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
    td{
        height: 70px;
    }
</style>

<div class="content-wrapper">
    <section class="content-header"></section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_finance'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header ">
                        <h3 class="box-title"><i class="fa fa-search"></i> Fee Collection Report</h3>
                    </div>
                    <form role="form" action="<?php echo site_url('studentfee/collection_report') ?>" method="post" class="">
                        <div class="box-body row">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="col-sm-3 col-lg-3 col-md-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('search') . " " . $this->lang->line('duration'); ?><small class="req"> *</small></label>
                                    <select class="form-control" name="search_type" onchange="showdate(this.value)">

                                        <?php foreach ($searchlist as $key => $search) {
                                            ?>
                                            <option value="<?php echo $key ?>" <?php
                                            if ((isset($search_type)) && ($search_type == $key)) {
                                                echo "selected";
                                            }
                                            ?>><?php echo $search ?></option>
                                                <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('search_type'); ?></span>
                                </div>
                            </div>
                            <!-- //ADDIND DATA FOR FEES GROUP 30-10 -->
                            <div class="col-sm-3 col-lg-3 col-md-3">
                                 <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_group'); ?></label> 

                                           <select id="fee_groups_id" name="fee_groups_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php foreach ($feegroupList as $feegroup): ?>
                                                <option value="<?php echo $feegroup['id']; ?>" <?php echo set_value('fee_groups_id') == $feegroup['id'] ? 'selected' : ''; ?>>
                                                    <?php echo $feegroup['name']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                            <span class="text-danger"><?php echo form_error('fee_groups_id'); ?></span>
                                        </div>
                            </div>
                            <!-- //END -->
                            <!-- <div class="col-sm-3 col-lg-3 col-md-3">

                               <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_type'); ?></label>

                                            <select  id="feetype_id" name="feetype_id" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php foreach ($feetypeList as $feetype) { ?>
                                                <option value="<?php echo $feetype['id'] ?>"<?php
                                                    if (set_value('feetype_id') == $feetype['id']) {
                                                        echo "selected =selected";
                                                    }
                                                    ?>><?php echo strtoupper($feetype['type']); ?></option>

                                                    <?php
                                                    $count++;
                                                }
                                                ?>
                                                <?php foreach (MONTH_LIST as $month) { ?>
                                                
                                                <option value="<?php echo $month; ?>">
                                                    <?php echo $month.' BUS RENT'; ?>
                                                </option>

                                                <?php } ?>
                                                
                                            </select>
                                            <span class="text-danger"><?php echo form_error('feetype_id'); ?></span>
                                        </div>
                            </div> -->
                            <!-- //adding -->
                          <div class="col-sm-3 col-lg-3 col-md-3">
    <div class="form-group">
        <label for="feetype_id"><?php echo $this->lang->line('fees_type'); ?></label>

        <!-- Multiple select -->
        <select id="feetype_id" name="feetype_id[]" class="form-control select2" multiple="multiple">
            <?php foreach ($feetypeList as $feetype) { ?>
                <option value="<?php echo $feetype['id']; ?>"
                    <?php echo (is_array(set_value('feetype_id')) && in_array($feetype['id'], set_value('feetype_id'))) ? "selected" : ""; ?>>
                    <?php echo strtoupper($feetype['type']); ?>
                </option>
            <?php } ?>
             <!--//hidding this block for to show only acctuall fee types not all 10-06-26-->
            <!--<?php foreach (MONTH_LIST as $month) { ?>-->
            <!--    <option value="<?php echo $month; ?>"-->
            <!--        <?php echo (is_array(set_value('feetype_id')) && in_array($month, set_value('feetype_id'))) ? "selected" : ""; ?>>-->
            <!--        <?php echo $month . ' BUS RENT'; ?>-->
            <!--    </option>-->
            <!--<?php } ?>-->
            <!--//end-->
        </select>

        <span class="text-danger"><?php echo form_error('feetype_id'); ?></span>
    </div>
</div>

<!-- Select2 JS -->
<script>
$(document).ready(function() {
    $('#feetype_id').select2({
        placeholder: "Select", // Placeholder
        allowClear: true,      // Clear button
        width: '100%',
        dropdownCssClass: "custom-dropdown" // Custom dropdown class for arrow
    }).val(null).trigger("change");
});
</script>

<style>
/* Remove border radius and add down arrow */
#feetype_id + .select2-container .select2-selection--multiple {
    border-radius: 0 !important;
    border: 1px solid #ccc;
    min-height: 28px;
    padding: 2px 5px;
    position: relative;
}

/* Add down arrow inside placeholder */
#feetype_id + .select2-container--default .select2-selection--multiple::after {
    content: "▼";
    position: absolute;
    right: 10px;
    top: 7px;
    pointer-events: none;
    font-size: 10px;
    color: #555;
}

/* Style selected tags */
#feetype_id + .select2-container .select2-selection__choice {
    background-color: #000 !important;
    color: #fff !important;
    border: none !important;
    border-radius: 0 !important; /* Remove tag border radius */
    margin-top: 2px !important; /* Updated margin-top */
}

/* Style the × remove button */
#feetype_id + .select2-container .select2-selection__choice__remove {
    color: #fff !important;
}
</style>

<!-- //end -->
                            <div class="col-sm-3 col-lg-3 col-md-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('collect') . " " . $this->lang->line('by'); ?></label>
                                    <select class="form-control"  name="collect_by" >
                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                        <?php
                                        foreach ($collect_by as $key => $value) {
                                            ?>
                                            <option value="<?php echo $key ?>" <?php
                                            if ((isset($received_by)) && ($received_by == $key)) {
                                                echo "selected";
                                            }
                                            ?> ><?php echo $value ?></option> 
                                                <?php } ?>
                                    </select> 
                                    <span class="text-danger"><?php echo form_error('collect_by'); ?></span>
                                </div>
                            </div> 
                            <div id='date_result'>
                            </div>
                            <div class="col-sm-3 col-lg-3 col-md-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('group') . " " . $this->lang->line('by'); ?></label>
                                    <select class="form-control" name="group" >
                                        <?php foreach ($group_by as $key => $value) {
                                            ?>
                                            <option value="<?php echo $key ?>" <?php
                                            if ((isset($group_byid)) && ($group_byid == $key)) {
                                                echo "selected";
                                            }
                                            ?> ><?php echo $value ?></option> 
                                                <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('group'); ?></span>
                                </div>
                            </div> 
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <?php if (empty($results)) { ?>
                                                            
                    <div class="alert alert-info">
                       <?php echo $this->lang->line('no_record_found'); ?>
                    </div>
                    
                    <?php } else { ?>
                    
                    <div class="">
                        <div class="box-header ptbnull"></div>
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-money"></i> <?php ?> <?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report'); ?></h3> 
                        </div>
                        <div class="box-body table-responsive" id="transfee">
                        <div id="printhead"><center><h5><?php ?> <?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report') . "<br>";
                                                $this->customlib->get_postmessage();
                                                ?></h5></center></div>      
                            <div class="download_label"><?php ?> <?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report') . "<br>";
                                                $this->customlib->get_postmessage();
                                                ?></div>
										
                             <a class="btn btn-default btn-xs pull-right" id="print" onclick="printDiv()" ><i class="fa fa-print"></i></a> 
							<a class="btn btn-default btn-xs pull-right" id="btnExport" onclick="exportToExcel();"> <i class="fa fa-file-excel-o"></i> </a> 
                            <a class="btn btn-default btn-xs pull-right" id="btnPdf" onclick="exportToPDF()">
    <i class="fa fa-file-pdf-o"></i>
</a>
							
                    <table class="table table-striped table-bordered table-hover example" id="headerTable">
                                <thead class="header">
                                    <tr>
                                        <th><?php echo $this->lang->line('payment_id'); ?></th>
                                        <th><?php echo $this->lang->line('date'); ?></th>
                                        <th><?php echo $this->lang->line('name'); ?></th>
                                        <th>Father Name</th>
                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                        <th><?php echo $this->lang->line('class'); ?></th>
                                        <th><?php echo $this->lang->line('fee_type'); ?></th>
                                        <th>Transport</th>
            <th>Hostel</th>
                                        <th><?php echo $this->lang->line('collect_by'); ?></th>
                                        <th><?php echo $this->lang->line('mode'); ?></th>
                                        <th><?php echo $this->lang->line('note'); ?></th>
                                        <th style="mso-number-format:'\@'" class="text text-right"><span><?php echo "Paid_" ?></span><?php echo $this->lang->line('amount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th style="mso-number-format:'\@'" class="text text-right"><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th style="mso-number-format:'\@'" class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th style="mso-number-format:'\@'" class="text text-right"><?php echo $this->lang->line('total'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                    </tr>
                                </thead>
                            <!-- <tbody>

                                   <?php

                                        $count = 1;
                                        $grdamountLabel = array();
                                        $grddiscountLabel = array();
                                        $grdfineLabel = array();
                                        $grdTotalLabel = array();
                                        $sum_amt_prev = 0 ;
                                         $mode_totals = array();//adding data for cash and upi 07-02


                                        #echo "<pre>";print_r($results);exit;

                                        foreach ($results as $key => $value) {


                                            $payment_id = $date = $student_name = $father_name = $admission_no = $student_class = $fees_type = $pay_mode = $description = $collection_by = $amountLabel = $discountLabel = $fineLabel = $TotalLabel = $admission_no = array();

                                            foreach ($value as $collect) {
                                                
                                                $p_id = $collect['inv_no'];
                                                
                                                if($p_id == $previous_pid){
                                                   
                                                    $collect['amount'] = $collect['amount'] + $sum_amt_prev;
                                                    $sum_amt_prev      = $collect['amount'];
                                                    
                                                    $c = count($amountLabel);
                                                    $k = $c - 1;
                                                    $amountLabel[$k] = number_format($sum_amt_prev, 2, '.', '');
                                                    $TotalLabel[$k]  = number_format($sum_amt_prev, 2, '.', '');
                                                    
                                                    continue;
                                                
                                                }else{
                                                    
                                                }

                                                $payment_id[] = $collect['inv_no'];
                                                $date[]       = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($collect['date']));

                                                $student_name[] = $this->customlib->getFullName($collect['firstname'],$collect['middlename'],$collect['lastname'],$sch_setting->middlename,$sch_setting->lastname);

                                                $father_name[] = $collect['father_name'];
                                               
                                                $admission_no[] =   $collect['admission_no'];
                                                
                                                $student_class[] = $collect['class'] . " (" . $collect['section'] . ")";
                                                $fees_type[]     = $collect['type'];
                                                $pay_mode[]      = $collect['payment_mode'];
                                                $description[]   = $collect['description'];
                                                
                                                if(is_array($collect['received_byname'])){
                                                    
                                                    $collection_by[] = $collect['received_byname']['name'] . " (" . $collect['received_byname']['employee_id'] . ")";   
                                                }
                                             //adding data for cash and upi 07-02
                                $current_mode = $collect['payment_mode'];
                                if (!isset($mode_totals[$current_mode])) {
                                    $mode_totals[$current_mode] = array(
                                        'amount' => 0,
                                        'discount' => 0,
                                        'fine' => 0,
                                        'total' => 0
                                    );
                                }

                                // Add the actual amounts to mode totals
                                $mode_totals[$current_mode]['amount'] += $collect['amount'];
                                $mode_totals[$current_mode]['discount'] += $collect['amount_discount'];
                                $mode_totals[$current_mode]['fine'] += $collect['amount_fine'];
                                $mode_totals[$current_mode]['total'] += ($collect['amount'] + $collect['amount_discount'] + $collect['amount_fine']);

                                                                            //end
                                                                                $amountLabel[] = number_format($collect['amount'], 2, '.', '');
                                                                                $discountLabel[] = number_format($collect['amount_discount'], 2, '.', '');
                                                                                $fineLabel[] = number_format($collect['amount_fine'], 2, '.', '');
                                                                                //adding to take discount and fine in total 07-02
                                                                                // $t = $collect['amount'] + $collect['amount_fine'];
                                $t = $collect['amount'] + $collect['amount_discount'] + $collect['amount_fine'];      
                                //end                                          //end
                                                $TotalLabel[] = number_format($t, 2, '.', '');

                                                $previous_pid = $collect['inv_no'];
                                                $sum_amt_prev = $collect['amount'];
                                            
                                            } ?>
                                            
                                            <tr>
                                                <td>
                                                    <table width="100%">
                                                        
                                                        <?php foreach ($payment_id as $p_ides) { ?>
                                                        
                                                        <tr>
                                                            <td style="mso-number-format:'\@'"  class="text-left-md payment_id"><?php echo $p_ides; ?>

                                                            </td>
                                                        </tr>
                                                        
                                                        <?php } ?>

                                                    </table>
                                                </td>
                                                <td>
                                                    <table width="100%">
                                                    
                                                        <?php foreach ($date as $date_val) { ?>
                                                        
                                                        <tr>
                                                            <td class="text-left-md"><?php echo $date_val; ?></td>
                                                        </tr>
                                                        
                                                        <?php } ?>

                                                    </table>
                                                </td>
                                                <td>
                                                    <table width="100%">
                                                        <?php foreach ($student_name as $student_name_val) { ?>
                                                        <tr>
                                                                <td class="text-left-md"><?php echo $student_name_val; ?>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                    </table>
                                                </td>
                                                <td>
                                                    <table width="100%">
                                                        <?php foreach ($father_name as $father_name_val) { ?>
                                                        <tr>
                                                            <td class="text-left-md">
                                                                <?php echo $father_name_val; ?>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                    </table>
                                                </td>
                                                <td>
                                                    <table width="100%">
                                                        <?php foreach ($admission_no as $admission_no_val) { ?>
                                                        <tr>
                                                            <td class="text-left-md">
                                                                <?php echo $admission_no_val; ?>
                                                            
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                    </table>
                                                </td>
                                                <td>
                                                    <table width="100%"><?php
                                                        foreach ($student_class as $student_class_val) {
                                                            ?>
                                                            <tr><td class="text-left-md"><?php echo $student_class_val; ?></td></tr>
                                                        <?php }
                                                        ?>
                                                    </table>
                                                </td>
                                                <td>
                                                    <table width="100%">
                                                        
                                                        <?php foreach ($fees_type as $fees_type_val) { ?>
                                                        
                                                        <tr>
                                                            <td class="text-left-md">
                                                                <?php echo $fees_type_val; ?>
                                                            </td>
                                                        </tr>
                                                        
                                                        <?php } ?>

                                                    </table>
                                                </td>
                                                <td ><table width="100%">

                                                    <?php foreach ($collection_by as $collection_by_val) {
                                                            ?>
                                                            <tr><td class="text-left-md"><?php echo $collection_by_val; ?></td></tr>

                                                        <?php }
                                                        ?>
                                                    </table></td>
                                                <td >
                                                    <table width="100%"><?php foreach ($pay_mode as $pay_mode_val) {
                                                            ?>
                                                            <tr><td class="text-left-md"><?php echo $pay_mode_val; ?></td></tr>
                                                        <?php }
                                                        ?>
                                                    </table>
                                                </td>
                                                <td >
                                                    <table width="100%"><?php foreach ($description as $description_val) {
                                                            ?>
                                                            <tr><td class="text-left-md"><?php echo $description_val; ?></td></tr>
                                                        <?php }
                                                        ?>
                                                    </table>
                                                </td>
                                                <td class="text text-right">
                                                    <table width="100%"><?php foreach ($amountLabel as $amountLabel_val) {
                                                            ?>
                                                            <tr><td><?php echo $amountLabel_val; ?></td></tr>
                                                        <?php }
                                                        ?>
                                                    </table>
                                                </td>
                                                <td class="text text-right">
                                                    <table width="100%"><?php foreach ($discountLabel as $discountLabel_val) {
                                                            ?>
                                                            <tr><td><?php echo $discountLabel_val; ?></td></tr>
                                                        <?php }
                                                        ?>
                                                    </table>

                                                </td>
                                                <td class="text text-right">
                                                    <table width="100%"><?php foreach ($fineLabel as $fineLabel_val) {
                                                            ?>
                                                            <tr><td><?php echo $fineLabel_val; ?></td></tr>
                                                        <?php }
                                                        ?>
                                                    </table>

                                                </td>
                                                <td class="text text-right">
                                                    <table width="100%"><?php 
                                                    $m = 0;
                                                    $tt = 0;
                                                        foreach ($TotalLabel as $TotalLabel_val) {

                                                            ?>
                                                              <?php
                                                                    $previous_class = $student_class[$m];
                                                                    $previous_mode = $pay_mode[$m];
                                                                    $previous_class = substr($previous_class, 0, 6);
                                                                    $tt= $TotalLabel_val + $tt;
                                                                    ?>
                                                            <tr><td>
                                                                    <?php echo $TotalLabel_val; 

                                                                    if($group_byid == "class" && $previous_class != substr($student_class[$m + 1], 0, 6)  ){
                                                                        ?>
                                                                         <br/>
                                                                         <tr><td>
                                                                            <label style="font-weight:bold;font-size:25px;">
                                                                            <?php 

                                                                            echo $tt; 
                                                                            $tt = 0;
                                                                            ?>
                                                                            
                                                                            
                                                                            </label>
                                                                        </td></tr>
                                                                                <?php
                                                                    }
                                                                            ?>

                                                                            <?php 
                                                                             if($group_byid == "mode" && $previous_mode != $pay_mode[$m + 1] ){
                                                                        ?>
                                                                         <br/>
                                                                         <tr><td>
                                                                            <label style="font-weight:bold;font-size:25px;">
                                                                            <?php 

                                                                            echo $tt; 
                                                                            $tt = 0;
                                                                            ?>
                                                                            
                                                                            
                                                                            </label>
                                                                        </td></tr>
                                                                                <?php
                                                                    }
                                                                            ?>

                                                                   
                                                                   
                                                            </td></tr>
                                                        <?php 
                                                            $m++;

                                                        }
                                                        ?>
                                                    </table>
                                                </td>
                                            </tr>


                                            <?php
                                            $count++;
                                            if($subtotal){
                                            ?> 
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td style="font-weight:bold"><?php echo $this->lang->line('sub') . " " . $this->lang->line('total') ?></td>
                                                <td class="text text-right" style="font-weight:bold"><?php echo array_sum($amountLabel); ?></td>
                                                <td class="text text-right" style="font-weight:bold" ><?php echo array_sum($discountLabel); ?></td>
                                                <td class="text text-right" style="font-weight:bold" ><?php echo array_sum($fineLabel); ?></td>
                                                <td class="text text-right " style="font-weight:bold" ><?php echo array_sum($TotalLabel); ?></td>                                                
                                            </tr>
                                            <?php
                                        }
                                            $grdamountLabel[] = array_sum($amountLabel);
                                            $grddiscountLabel[] = array_sum($discountLabel);
                                            $grdfineLabel[] = array_sum($fineLabel);
                                            $grdTotalLabel[] = array_sum($TotalLabel);
                                        }
                                        //adding data for cash and upi 07-02
                                        if (!empty($mode_totals)) {
                                foreach ($mode_totals as $mode => $mode_data) {
                                    ?>
                                    <tr style="background-color: #e8f4fd;">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td colspan="2" style="font-weight:bold; text-align: right;">
                                            <?php echo ucfirst($mode); ?> Total:
                                        </td>
                                        <td class="text text-right" style="font-weight:bold">
                                            <?php echo number_format($mode_data['amount'], 2, '.', ''); ?>
                                        </td>
                                        <td class="text text-right" style="font-weight:bold">
                                            <?php echo number_format($mode_data['discount'], 2, '.', ''); ?>
                                        </td>
                                        <td class="text text-right" style="font-weight:bold">
                                            <?php echo number_format($mode_data['fine'], 2, '.', ''); ?>
                                        </td>
                                        <td class="text text-right" style="font-weight:bold">
                                            <?php echo number_format($mode_data['total'], 2, '.', ''); ?>
                                        </td>
                                    </tr>
                                            <?php
                                        }
                                    }
                                                            //end
                                                            ?>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                
                                                                <td colspan="2" style="font-weight:bold">Grand Total</td>
                                                                <td class="text text-right" style="font-weight:bold">
                                                                    <?php echo array_sum($grdamountLabel); ?>
                                                                </td>
                                                                <td class="text text-right" style="font-weight:bold">
                                                                    <?php echo array_sum($grddiscountLabel); ?>
                                                                </td>
                                                                <td class="text text-right" style="font-weight:bold">
                                                                    <?php echo array_sum($grdfineLabel); ?>
                                                                </td>
                                                                <td class="text text-right " style="font-weight:bold">
                                                                    <?php echo array_sum($grdTotalLabel); ?>
                                                                </td>                                                
                                                            </tr>
                                                        

                                                    </tbody> -->

                                                    <tbody>
<?php
$grdamountLabel   = [];
$grddiscountLabel = [];
$grdfineLabel     = [];
$grdTotalLabel    = [];

$mode_totals = [];

foreach ($results as $key => $value) {

    $payment_id    = [];
    $date          = [];
    $student_name  = [];
    $father_name   = [];
    $admission_no  = [];
    $student_class = [];
    $fees_type     = [];
    $transport     = [];
            $hostel        = [];
    $pay_mode      = [];
    $description   = [];
    $collection_by = [];

    $amountLabel   = [];
    $discountLabel = [];
    $fineLabel     = [];
    $TotalLabel    = [];

    foreach ($value as $collect) {

        $payment_id[]   = $collect['inv_no'];
        $date[]         = date("d-m-Y", strtotime($collect['date']));
        $student_name[] = $collect['firstname'];
        $father_name[]  = $collect['father_name'];
        $admission_no[] = $collect['admission_no'];

        $student_class[] = $collect['class'] . " (" . $collect['section'] . ")";
        $fees_type[]     = $collect['type'];
                 $transport_status = isset($collect['transport_assigned']) ? $collect['transport_assigned'] : 'No';
                $hostel_status = isset($collect['hostel_assigned']) ? $collect['hostel_assigned'] : 'No';
                
                if ($transport_status == 'Yes') {
                    $transport[] = '<span class="label label-success">Yes</span>';
                } else {
                    $transport[] = '<span class="label label-danger">No</span>';
                }
                
                if ($hostel_status == 'Yes') {
                    $hostel[] = '<span class="label label-success">Yes</span>';
                } else {
                    $hostel[] = '<span class="label label-danger">No</span>';
                }
        $pay_mode[]      = $collect['payment_mode'];
        $description[]   = $collect['description'];

        if (is_array($collect['received_byname'])) {
            $collection_by[] = $collect['received_byname']['name'];
        }

        $amount   = $collect['amount'];
        $discount = $collect['amount_discount'];
        $fine     = $collect['amount_fine'];

        $total = ($amount + $discount + $fine);

        $amountLabel[]   = number_format($amount, 2);
        $discountLabel[] = number_format($discount, 2);
        $fineLabel[]     = number_format($fine, 2);
        $TotalLabel[]    = number_format($total, 2);

        /* ================= Mode Totals ================= */
        $mode = $collect['payment_mode'];

        if (!isset($mode_totals[$mode])) {
            $mode_totals[$mode] = [
                'amount'   => 0,
                'discount' => 0,
                'fine'     => 0,
                'total'    => 0
            ];
        }

        $mode_totals[$mode]['amount']   += $amount;
        $mode_totals[$mode]['discount'] += $discount;
        $mode_totals[$mode]['fine']     += $fine;
        $mode_totals[$mode]['total']    += $total;

        $grdamountLabel[]   = $amount;
        $grddiscountLabel[] = $discount;
        $grdfineLabel[]     = $fine;
        $grdTotalLabel[]    = $total;
    }
?>
    <tr>
        <td><?php echo implode("<br>", $payment_id); ?></td>
        <td><?php echo implode("<br>", $date); ?></td>
        <td><?php echo implode("<br>", $student_name); ?></td>
        <td><?php echo implode("<br>", $father_name); ?></td>
        <td><?php echo implode("<br>", $admission_no); ?></td>
        <td><?php echo implode("<br>", $student_class); ?></td>
        <td><?php echo implode("<br>", $fees_type); ?></td>
        <td><?php echo implode("<br>", $transport); ?></td>
        <td><?php echo implode("<br>", $hostel); ?></td>
        <td><?php echo implode("<br>", $collection_by); ?></td>
        <td><?php echo implode("<br>", $pay_mode); ?></td>
        <td><?php echo implode("<br>", $description); ?></td>

        <td class="text-right"><?php echo implode("<br>", $amountLabel); ?></td>
        <td class="text-right"><?php echo implode("<br>", $discountLabel); ?></td>
        <td class="text-right"><?php echo implode("<br>", $fineLabel); ?></td>
        <td class="text-right"><?php echo implode("<br>", $TotalLabel); ?></td>
    </tr>

<?php } ?>
</tbody>
<!--//adding data before 22/6/26 this data tfoot was top of tbody i have changed this to down of tbody bz missing cal-->
<tfoot>

    <?php foreach ($mode_totals as $mode => $mode_data) { ?>
        <tr style="font-weight:bold;">

            <td></td><td></td><td></td><td></td>
            <td></td><td></td><td></td><td></td><td></td>
<td></td>
            <td colspan="2" class="text-right">
                <?php echo ucfirst($mode); ?> Total:
            </td>

            <td class="text-right"><?php echo number_format($mode_data['amount'], 2); ?></td>
            <td class="text-right"><?php echo number_format($mode_data['discount'], 2); ?></td>
            <td class="text-right"><?php echo number_format($mode_data['fine'], 2); ?></td>
            <td class="text-right"><?php echo number_format($mode_data['total'], 2); ?></td>
        </tr>
    <?php } ?>


    <tr style="font-weight:bold;">

        <td></td><td></td><td></td><td></td>
        <td></td><td></td><td></td><td></td>
<td></td><td></td>
        <td colspan="2" class="text-right">
            Grand Total:
        </td>

        <td class="text-right"><?php echo number_format(array_sum($grdamountLabel), 2); ?></td>
        <td class="text-right"><?php echo number_format(array_sum($grddiscountLabel), 2); ?></td>
        <td class="text-right"><?php echo number_format(array_sum($grdfineLabel), 2); ?></td>
        <td class="text-right"><?php echo number_format(array_sum($grdTotalLabel), 2); ?></td>
    </tr>

</tfoot>
<!-- //added code here 24-02 -->
<!-- <tfoot>

<?php
$grand_amount   = 0;
$grand_discount = 0;
$grand_fine     = 0;
$grand_total    = 0;

foreach ($mode_totals as $mode_data) {
    $grand_amount   += $mode_data['amount'];
    $grand_discount += $mode_data['discount'];
    $grand_fine     += $mode_data['fine'];
    $grand_total    += $mode_data['total'];
}
?>

<?php foreach ($mode_totals as $mode => $mode_data) { ?>
<tr style="font-weight:bold;">

    <td></td><td></td><td></td><td></td>
    <td></td><td></td><td></td><td></td>

    <td colspan="2" class="text-right">
        <?php echo ucfirst($mode); ?> Total:
    </td>

    <td class="text-right">
        <?php echo number_format($mode_data['amount'], 2); ?>
    </td>

    <td class="text-right">
        <?php echo number_format($mode_data['discount'], 2); ?>
    </td>

    <td class="text-right">
        <?php echo number_format($mode_data['fine'], 2); ?>
    </td>

    <td class="text-right">
        <?php echo number_format($mode_data['total'], 2); ?>
    </td>

</tr>
<?php } ?>


<tr style="font-weight:bold;">

    <td></td><td></td><td></td><td></td>
    <td></td><td></td><td></td><td></td>

    <td colspan="2" class="text-right">
        Grand Total:
    </td>

    <td class="text-right">
        <?php echo number_format($grand_amount, 2); ?>
    </td>

    <td class="text-right">
        <?php echo number_format($grand_discount, 2); ?>
    </td>

    <td class="text-right">
        <?php echo number_format($grand_fine, 2); ?>
    </td>

    <td class="text-right">
        <?php echo number_format($grand_total, 2); ?>
    </td>

</tr>

</tfoot> -->
<!-- //end -->
                                                     
                            </table>
                            <!-- //adding data for print recepit -->
                            <!-- PRINT VERSION (Hidden) -->
<div id="printArea" style="display:none;">
    <h4 style="text-align: center;"><?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report'); ?></h4>
    
    <!-- Date Range -->
    <?php if (isset($start_date) && isset($end_date)) { ?>
        <div style="text-align: center; margin-bottom: 15px;">
            <strong><?php echo $this->lang->line('period'); ?>:</strong> 
            <?php echo date($this->customlib->getSchoolDateFormat(), strtotime($start_date)); ?> 
            <?php echo $this->lang->line('to'); ?> 
            <?php echo date($this->customlib->getSchoolDateFormat(), strtotime($end_date)); ?>
        </div>
    <?php } ?>
     <!-- Student-wise Summary -->
    <h5 style="margin-top: 30px; margin-bottom: 15px;"><?php echo $this->lang->line('student') . " " . $this->lang->line('summary'); ?></h5>
    
   <table class="table table-bordered" style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
               <th><?php echo $this->lang->line('receipt_no'); ?></th>  <!-- ADDED RECEIPT NO -->
            <th><?php echo $this->lang->line('date'); ?></th>
            <th><?php echo $this->lang->line('name'); ?></th>
            <th><?php echo $this->lang->line('father_name'); ?></th>
            <th><?php echo $this->lang->line('admission_no'); ?></th>
            <th><?php echo $this->lang->line('class'); ?></th>
            <th><?php echo $this->lang->line('fee_type'); ?></th>
            <th><?php echo $this->lang->line('mode'); ?></th>
            <th><?php echo $this->lang->line('note'); ?></th>  
            <th class="text-right"><span><?php echo "Paid_" ?></span><?php echo $this->lang->line('amount'); ?> (<?php echo $currency_symbol; ?>)</th>
            <th class="text-right"><?php echo $this->lang->line('discount'); ?> (<?php echo $currency_symbol; ?>)</th>
            <th class="text-right"><?php echo $this->lang->line('total'); ?> (<?php echo $currency_symbol; ?>)</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Collect unique student transactions for summary
        $student_summary = array();
        
        foreach ($results as $key => $value) {
            foreach ($value as $collect) {
                // Create a unique key for each transaction
                $unique_key = $collect['inv_no'] . '_' . $collect['student_id'];
                
                if (!isset($student_summary[$unique_key])) {
                    $student_name = $this->customlib->getFullName(
                        $collect['firstname'],
                        $collect['middlename'],
                        $collect['lastname'],
                        $sch_setting->middlename,
                        $sch_setting->lastname
                    );
                    
                    $student_summary[$unique_key] = array(
                         'receipt_no' => $collect['inv_no'],  // ADDED RECEIPT NO
                        'date' => date($this->customlib->getSchoolDateFormat(), strtotime($collect['date'])),
                        'name' => $student_name,
                        'father_name' => $collect['father_name'],  // ADDED FATHER NAME
                        'admission_no' => $collect['admission_no'],
                        'class' => $collect['class'] . " (" . $collect['section'] . ")",
                        'fee_type' => $collect['type'],
                        'mode' => $collect['payment_mode'],
                         'note' => $collect['description'],  
                        'amount' => $collect['amount'],
                        'discount' => $collect['amount_discount'],
                        'total' => ($collect['amount'] - $collect['amount_discount'] + $collect['amount_fine'])
                    );
                }
            }
        }
        
        // Display student summary
        foreach ($student_summary as $transaction) {
            ?>
            <tr>
                 <td><?php echo $transaction['receipt_no']; ?></td>  <!-- ADDED THIS CELL -->
                <td><?php echo $transaction['date']; ?></td>
                <td><?php echo $transaction['name']; ?></td>
                <td><?php echo $transaction['father_name']; ?></td>  <!-- ADDED THIS CELL -->
                <td><?php echo $transaction['admission_no']; ?></td>
                <td><?php echo $transaction['class']; ?></td>
                <td><?php echo $transaction['fee_type']; ?></td>
                <td><?php echo $transaction['mode']; ?></td>
                 <!-- <td><?php echo $transaction['note']; ?></td>  -->
        <td class="note-col">

    <!-- UI Full Note -->
    <span class="note-full">
        <?php 
        $note = trim($transaction['note']);
        echo empty($note) ? '-' : $note;
        ?>
    </span>

    <!-- Print Short Note -->
    <span class="note-print">
        <?php
        if (!empty($note)) {
            $clean_note = preg_replace('/\s+/', ' ', $note);
            echo (strlen($clean_note) > 12)
                ? substr($clean_note, 0, 12)
                : $clean_note;
        } else {
            echo "-";
        }
        ?>
    </span>

</td>


                <td class="text-right"><?php echo number_format($transaction['amount'], 2, '.', ''); ?></td>
                <td class="text-right"><?php echo number_format($transaction['discount'], 2, '.', ''); ?></td>
                <td class="text-right"><?php echo number_format($transaction['total'], 2, '.', ''); ?></td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    </table>
<h4 style="text-align: center;">
    <?php echo $this->lang->line('over_all') . " " . $this->lang->line('payment') . " " . $this->lang->line('summary'); ?>
</h4>    <!-- Summary Totals Table -->
    <table class="table table-bordered" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <thead>
            <tr>
                <th><?php echo $this->lang->line('payment') . " " . $this->lang->line('mode'); ?></th>
                <th class="text-right"><span><?php echo "Paid_" ?></span><?php echo $this->lang->line('amount'); ?> (<?php echo $currency_symbol; ?>)</th>
                <th class="text-right"><?php echo $this->lang->line('discount'); ?> (<?php echo $currency_symbol; ?>)</th>
                <th class="text-right"><?php echo $this->lang->line('fine'); ?> (<?php echo $currency_symbol; ?>)</th>
                <th class="text-right"><?php echo $this->lang->line('total'); ?> (<?php echo $currency_symbol; ?>)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Calculate grand totals
            $grand_amount = 0;
            $grand_discount = 0;
            $grand_fine = 0;
            $grand_total = 0;
            
            // Show mode totals
            if (!empty($mode_totals)) {
                foreach ($mode_totals as $mode => $mode_data) {
                    $grand_amount += $mode_data['amount'];
                    $grand_discount += $mode_data['discount'];
                    $grand_fine += $mode_data['fine'];
                    $grand_total += $mode_data['total'];
                    ?>
                    <tr>
                        <td style="font-weight: bold;"><?php echo ucfirst($mode); ?> <?php echo $this->lang->line('total'); ?></td>
                        <td class="text-right" style="font-weight: bold;"><?php echo number_format($mode_data['amount'], 2, '.', ''); ?></td>
                        <td class="text-right" style="font-weight: bold;"><?php echo number_format($mode_data['discount'], 2, '.', ''); ?></td>
                        <td class="text-right" style="font-weight: bold;"><?php echo number_format($mode_data['fine'], 2, '.', ''); ?></td>
                        <td class="text-right" style="font-weight: bold;"><?php echo number_format($mode_data['total'], 2, '.', ''); ?></td>
                    </tr>
                    <?php
                }
            }
            
            // Grand Total row
            ?>
            <tr style="background-color: #f2f2f2;">
                <td style="font-weight: bold; font-size: 14px;"><?php echo $this->lang->line('grand') . " " . $this->lang->line('total'); ?></td>
                <td class="text-right" style="font-weight: bold; font-size: 14px;"><?php echo number_format($grand_amount, 2, '.', ''); ?></td>
                <td class="text-right" style="font-weight: bold; font-size: 14px;"><?php echo number_format($grand_discount, 2, '.', ''); ?></td>
                <td class="text-right" style="font-weight: bold; font-size: 14px;"><?php echo number_format($grand_fine, 2, '.', ''); ?></td>
                <td class="text-right" style="font-weight: bold; font-size: 14px;"><?php echo number_format($grand_total, 2, '.', ''); ?></td>
            </tr>
        </tbody>
    </table>
    
   
    
    <!-- Footer with timestamp -->
    <div style="margin-top: 30px; text-align: center; font-size: 12px; color: #666;">
        <?php echo $this->lang->line('generated_on'); ?>Generated on: <?php echo date($this->customlib->getSchoolDateFormat() . ' H:i:s'); ?>
    </div>
</div>
<!-- //end -->

                        </div>
                    </div>
                     <?php
                                    }
                                    ?>
                </div>
            </div> 
        </div>   
</div>  
</section>
</div>
<iframe id="txtArea1" style="display:none"></iframe>

<script>
<?php
if ($search_type == 'period') {
    ?>

        $(document).ready(function () {
            showdate('period');
        });

    <?php
}
?>


    document.getElementById("print").style.display = "block";
    document.getElementById("btnExport").style.display = "block";
    document.getElementById("btnPdf").style.display = "block";
    document.getElementById("printhead").style.display = "none";
    
    // function printDiv() {
    //     document.getElementById("print").style.display = "none";
    //     document.getElementById("btnExport").style.display = "none";
    //      document.getElementById("printhead").style.display = "block";
    //     var divElements = document.getElementById('transfee').innerHTML;
    //     var oldPage = document.body.innerHTML;
    //     document.body.innerHTML =
    //             "<html><head><title>Fee Collection Report</title><style type='text/css'>td{height: 100px;}</style></head><body>" +
    //             divElements + "</body>";
    //     window.print();
    //     document.body.innerHTML = oldPage;
    //     document.getElementById("printhead").style.display = "none";
    //     location.reload(true);
    // }
    //adding data for print table 12-09
function printDiv() {

    var tableClone = document.querySelector("#headerTable").cloneNode(true);

    // Remove DataTables added classes
    tableClone.classList.remove("dataTable");

    // Remove sorting arrows
    tableClone.querySelectorAll("th").forEach(function(th){
        th.removeAttribute("aria-sort");
        th.className = "";
    });

    // Move footer totals into body for print
    var tfoot = tableClone.querySelector("tfoot");
    var tbody = tableClone.querySelector("tbody");
    if (tfoot) {
        tbody.append(...tfoot.querySelectorAll("tr"));
        tfoot.remove();
    }

    // Print Page
    var oldPage = document.body.innerHTML;

    document.body.innerHTML =
        "<html><head><title>Fee Collection Report</title></head><body>" +
        "<h3>Fee Collection Report</h3>" +
        tableClone.outerHTML +
        "</body></html>";

    window.print();
    document.body.innerHTML = oldPage;
}


//end
    function fnExcelReport()
    {
exportToExcel();
  
        
    }




function exportToExcel() {

    var tableClone = document.querySelector("#headerTable").cloneNode(true);

    /* ✅ Remove tfoot issue */
    var tfoot = tableClone.querySelector("tfoot");
    var tbody = tableClone.querySelector("tbody");
    if (tfoot) {
        tbody.append(...tfoot.querySelectorAll("tr"));
        tfoot.remove();
    }

    /* ✅ Remove hidden columns */
    var hiddenIndexes = [];
    $("#headerTable thead th").each(function (i) {
        if ($(this).css("display") == "none") {
            hiddenIndexes.push(i);
        }
    });

    hiddenIndexes.reverse().forEach(function (index) {
        tableClone.querySelectorAll("tr").forEach(function (row) {
            if (row.children[index]) {
                row.children[index].remove();
            }
        });
    });

    /* ✅ FIX HEADER TEXT (Remove span + currency symbol garbage) */
    tableClone.querySelectorAll("thead th").forEach(function (th) {
        th.innerHTML = th.innerText; // removes span tags and weird encoding
    });

    /* Export */
    var html = tableClone.outerHTML;

    var uri = 'data:application/vnd.ms-excel;base64,';
    var template = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:x="urn:schemas-microsoft-com:office:excel"
              xmlns="http://www.w3.org/TR/REC-html40">
        <head><meta charset="UTF-8"></head>
        <body>${html}</body>
        </html>
    `;

    var base64 = function (s) {
        return window.btoa(unescape(encodeURIComponent(s)));
    };

    var link = document.createElement("a");
    link.download = "fee_collection_report.xls";
    link.href = uri + base64(template);
    link.click();
}

function exportToPDF() {

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l', 'mm', 'a4'); // Landscape

    var tableClone = document.querySelector("#headerTable").cloneNode(true);

    // Move footer into tbody
    var tfoot = tableClone.querySelector("tfoot");
    var tbody = tableClone.querySelector("tbody");

    if (tfoot) {
        tbody.append(...tfoot.querySelectorAll("tr"));
        tfoot.remove();
    }

    // Remove hidden columns
    var hiddenIndexes = [];
    $("#headerTable thead th").each(function (i) {
        if ($(this).css("display") == "none") {
            hiddenIndexes.push(i);
        }
    });

    hiddenIndexes.reverse().forEach(function (index) {
        tableClone.querySelectorAll("tr").forEach(function (row) {
            if (row.children[index]) {
                row.children[index].remove();
            }
        });
    });

    // Remove sorting classes
    tableClone.querySelectorAll("th").forEach(function(th){
        th.innerHTML = th.innerText;
        th.className = "";
    });

    doc.setFontSize(14);
    doc.text("Fee Collection Report", 14, 15);

    doc.autoTable({
        html: tableClone,
        startY: 22,
        theme: 'grid',
        styles: {
            fontSize: 8
        },
        headStyles: {
            fillColor: [41, 128, 185]
        }
    });

    doc.save("fee_collection_report.pdf");
}
</script>
<style>
    /* Hide only Excel and Print buttons from DataTables */
.dt-buttons .buttons-excel,
.dt-buttons .buttons-print {
    display: none !important;
}

/* If you want to hide the entire button container when it's empty */
.dt-buttons:empty {
    display: none;
}

/* Your custom buttons remain visible */
#print, #btnExport {
    display: inline-block !important;
}
tfoot {
    display: table-footer-group !important;
}
.dataTables_wrapper {
    overflow-x: auto;
}
.note-print {
    display: none;
}

@media print {
    .note-full {
        display: none !important;
    }
    .note-print {
        display: inline !important;
    }
}
/* ===================== UI TABLE CLEAN LOOK ===================== */

#headerTable {
    width: 100% !important;
    border-collapse: collapse !important;
    font-size: 13px;
}

#headerTable th {
    background: #f8f9fa;
    font-weight: bold;
    text-align: center;
    padding: 8px;
    border: 1px solid #ddd;
    white-space: nowrap;
}

#headerTable td {
    padding: 6px 8px;
    border: 1px solid #ddd;
    vertical-align: middle;
    font-size: 13px;
}

/* Alternate row color */
#headerTable tbody tr:nth-child(even) {
    background: #f9f9f9;
}

/* Hover effect */
/* Disable hover background completely */
#headerTable tbody tr:hover {
    background: transparent !important;
}

/* Right align amount columns */
#headerTable td.text-right {
    text-align: right;
    font-weight: 500;
}

/* Fix wrapping issue */
#headerTable td {
    white-space: nowrap;
}

/* Note column wrap properly */
.note-col {
    max-width: 150px;
    white-space: normal !important;
    word-break: break-word;
}

/* ===================== PRINT STYLE ===================== */

@media print {

    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        color: #000;
    }

    #headerTable {
        width: 100% !important;
        border: 1px solid black !important;
        border-collapse: collapse !important;
    }

    #headerTable th,
    #headerTable td {
        border: 1px solid black !important;
        padding: 6px !important;
        font-size: 11px !important;
        text-align: center;
    }

    /* Amount alignment */
    #headerTable td.text-right {
        text-align: right !important;
    }

    /* Remove DataTables search + pagination */
    .dataTables_filter,
    .dataTables_info,
    .dataTables_paginate,
    .dt-buttons {
        display: none !important;
    }

    /* Print heading center */
    h3 {
        text-align: center;
        margin-bottom: 15px;
    }
}
.note-print {
    display: none;
}

@media print {
    .note-full {
        display: none !important;
    }

    .note-print {
        display: inline !important;
    }
}
@media print {

    body {
        font-family: Arial, sans-serif !important;
        font-size: 12px !important;
        margin: 0;
        padding: 0;
    }

    /* Remove DataTables icons/arrows */
    th:after,
    th:before {
        display: none !important;
        content: "" !important;
    }

    /* Hide search box, pagination, buttons */
    .dataTables_filter,
    .dataTables_info,
    .dataTables_paginate,
    .dt-buttons {
        display: none !important;
    }

    /* Table full width fit */
    #headerTable {
        width: 100% !important;
        border-collapse: collapse !important;
        table-layout: fixed !important;
    }

    /* Borders + Clean Print */
    #headerTable th,
    #headerTable td {
        border: 1px solid #000 !important;
        padding: 5px !important;
        font-size: 11px !important;
        text-align: center !important;
        word-wrap: break-word !important;
    }

    /* Header background */
    #headerTable th {
        background: #f2f2f2 !important;
        font-weight: bold !important;
    }

    /* Amount alignment */
    #headerTable td.text-right {
        text-align: right !important;
    }

    /* Prevent huge spacing */
    #headerTable td {
        white-space: normal !important;
    }

    /* Note column short */
    .note-col {
        max-width: 80px !important;
        overflow: hidden !important;
    }

    /* Page Title Center */
    h3 {
        text-align: center !important;
        font-size: 18px !important;
        margin-bottom: 15px !important;
    }

    /* Fit table inside page */
    @page {
        size: A4 landscape;   /* ✅ Best for wide tables */
        margin: 10mm;
    }
}

</style>
<!-- <script>
$(document).ready(function() {
    // Build column toggle menu
    var menu = '';
    $('#headerTable thead th').each(function(index) {
        var colName = $(this).text().trim();
        menu += '<li>';
        menu += '<a href="#" onclick="toggleColumn('+index+'); return false;">';
        menu += '<i class="fa fa-check-square-o" id="col-icon-'+index+'"></i> ';
        menu += colName;
        menu += '</a>';
        menu += '</li>';
    });
    
    $('#column-toggle-menu').html(menu);
});

function toggleColumn(index) {
    // Toggle column visibility
    $('#headerTable tr').each(function() {
        $(this).find('td:eq('+index+'), th:eq('+index+')').toggle();
    });
    
    // Toggle icon
    var icon = $('#col-icon-'+index);
    if (icon.hasClass('fa-check-square-o')) {
        icon.removeClass('fa-check-square-o').addClass('fa-square-o');
    } else {
        icon.removeClass('fa-square-o').addClass('fa-check-square-o');
    }
}
</script> -->
<!-- //adding for downarrow  -->
<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
// Custom sorting plugin for natural sorting (handles numeric and alphanumeric IDs)
jQuery.extend(jQuery.fn.dataTableExt.oSort, {
    "natural-asc": function(a, b) {
        return naturalSort(a, b);
    },
    "natural-desc": function(a, b) {
        return naturalSort(a, b) * -1;
    }
});

// Natural sorting function
function naturalSort(a, b) {
    var re = /(^-?[0-9]+(\.?[0-9]*)[df]?|^-?[0-9]+|[a-zA-Z]*$)/g;
    var sre = /\s+/g;
    var ore = /\./;
    var a = String(a).replace(sre, '').toLowerCase();
    var b = String(b).replace(sre, '').toLowerCase();
    var aParts = a.match(re);
    var bParts = b.match(re);
    for (var i = 0; aParts[i] && bParts[i]; i++) {
        if (aParts[i] !== bParts[i]) {
            var aNum = parseFloat(aParts[i]);
            var bNum = parseFloat(bParts[i]);
            if (isNaN(aNum) || isNaN(bNum)) {
                return aParts[i] > bParts[i] ? 1 : -1;
            }
            return aNum - bNum;
        }
    }
    return aParts.length - bParts.length;
}

$(document).ready(function() {
    $('#headerTable').DataTable({
        destroy: true,
        order: [[0, 'desc']], 
        paging: true,
        searching: true,
        info: true,
        autoWidth: false,
        columnDefs: [
            {
                targets: 0,
                type: 'natural', 
                render: function(data, type, row) {
                    if (type === 'sort' || type === 'type') {
                        // Extract the first payment_id from the nested table
                        var paymentId = $(data).find('.payment_id').first().text().trim();
                        console.log('Sorting payment_id:', paymentId); // Debug output
                        return paymentId;
                    }
                    return data; // Return original data for display
                }
            }
        ]
    });
});
</script> -->
<!-- //end -->
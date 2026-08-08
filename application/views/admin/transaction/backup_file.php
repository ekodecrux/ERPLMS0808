<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/r/dt/jq-2.1.4,jszip-2.5.0,pdfmake-0.1.18,dt-1.10.9,af-2.0.0,b-1.0.3,b-colvis-1.0.3,b-html5-1.0.3,b-print-1.0.3,se-1.0.1/datatables.min.css"/>
 
<script type="text/javascript" src="https://cdn.datatables.net/r/dt/jq-2.1.4,jszip-2.5.0,pdfmake-0.1.18,dt-1.10.9,af-2.0.0,b-1.0.3,b-colvis-1.0.3,b-html5-1.0.3,b-print-1.0.3,se-1.0.1/datatables.min.js"></script>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> 
            <small> <?php echo $this->lang->line('filter_by_name1'); ?></small>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_finance'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> Search Due List</h3>
                    </div>
                    <form action="<?php echo site_url('admin/transaction/studentacademicreport') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Filter<small class="req"> </small></label>
                                        <select name="filter" class="form-control" >
                                            <option value="a">All</option>
                                            <option value="d">Due</option>
                                            <option value="p">Paid</option>
                                          
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?><small class="req"> </small></label>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('all_classes'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                                <?php
                                                $count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($section_list as $value) {
                                                ?>
                                                <option  <?php
                                                if ($value['section_id'] == $section_id) {
                                                    echo "selected";
                                                }
                                                ?> value="<?php echo $value['section_id']; ?>"><?php echo $value['section']; ?></option>
                                                    <?php
                                                }
                                                ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">

                            <button type="submit" class="btn btn-primary btn-sm pull-right">
                                <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?>
                            </button>   
                        </div>
                    
                    </form>
                    
                    <div class="row">

                        <?php if (isset($student_due_fee) && !empty($student_due_fee)) { ?>

                            <div class="" id="transfee">
                                <div class="box-header ptbnull">
                                    <h3 class="box-title titlefix">
                                        <i class="fa fa-users"></i> 
                                        <?php echo $this->lang->line('balance_fees_report'); ?>
                                    </h3>
                                </div>                              
                                <div class="box-body table-responsive">
                                    <div class="download_label">
                                        <?php echo $this->lang->line('balance_fees_report') . "<br>";
                                        $this->customlib->get_postmessage(); ?>
                                    </div> 
                                    
                                    <!-- <a class="btn btn-default btn-xs pull-right" id="print" onclick="printDiv()">
                                        <i class="fa fa-print"></i>
                                    </a> 

                                    <button class="btn btn-default btn-xs pull-right" id="btnExport" onclick="fnExcelReport();"> 
                                        <i class="fa fa-file-excel-o"></i> 
                                    </button> -->

                                    <!-- <table id="parentTable" class="table table-striped table-hover example dataTable no-footer" role="grid"> -->

                                    <table id="parentTable" class="table table-striped table-hover example dataTable no-footer" role="grid">
                                        <thead>
                                            <tr>
                                                <th>Sr.</th>
                                                <th class="text-left"><?php echo $this->lang->line('class'); ?></th>
                                                <th class="text-left"><?php echo $this->lang->line('section'); ?></th>
                                                <th class="text text-left">
                                                    <?php echo $this->lang->line('student_name'); ?>
                                                </th>
                                                <th class="text text-left"><?php echo $this->lang->line('admission_no'); ?></th>
                                                <th class="text text-left">Phone number</th>
                                                
                                                <?php if ($sch_setting->roll_no) { ?>
                                                    
                                                <th class="text text-left"><?php echo $this->lang->line('roll_no'); ?></th>
                                                
                                                <?php } if ($sch_setting->father_name) { ?>
                                                
                                                <th class="text text-left"><?php echo $this->lang->line('father_name'); ?></th>
                                                
                                                <?php } ?>
                                                
                                                <th class="text-right">
                                                    <?php echo $this->lang->line('total_fees'); ?> 
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>
                                                <th  style="color:green;"class="text-right">
                                                    <?php echo $this->lang->line('paid_fees'); ?> 
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>

                                                <th class="text text-right">
                                                    <?php echo $this->lang->line('discount'); ?> 
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>
                                                <th class="text text-right">
                                                    <?php echo $this->lang->line('fine'); ?> 
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>

                                                <th  style="color:red;" class="text-right">
                                                    <?php echo $this->lang->line('due'); ?> 
                                                    <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                                </th>
                                            </tr>
                                        </thead>  
                                        <tbody> 
                                            <?php if (!empty($resultarray)) {
                                              
                                                $grand_total = array();
                                                $grand_depositfee = array();
                                                $grand_discount = array();
                                                $grand_fine = array();
                                                $grand_balance = array();
                                                //$grand_total = array();
                                                $kt = 1;
                                                
                                                foreach ($resultarray as $key => $value) {


                                                    $class = $value[0]['class_name'];
                                                    foreach ($value as $key => $section) {

                                                        $name = array();
                                                        $admission_no = array();
                                                        $roll_no = array();
                                                        $father_name = array();
                                                        $totalfeelabel = array();
                                                        $depositfeelabel = array();
                                                        $discountlabel = array();
                                                        $finelabel = array();
                                                        $balancelabel = array();
                                                        $mobileno=array();
                                                        $i=0;
                                                        $j=0;
                                                        
                                                        foreach ($section['result'] as $students) {
                                                            
                                                            $name[$i] = $students->name;
                                                            $admission_no[$i] = $students->admission_no;
                                                            if(empty($students->mobileno)){
                                                                $mobileno[$i] = '0';
                                                            }else{
                                                                $mobileno[$i] = $students->mobileno;
                                                            }
                                                            
                                                            if(empty($students->roll_no)){
                                                                $roll_no[$i] = '0';
                                                            }else{
                                                                $roll_no[$i] = $students->roll_no;
                                                            }
                                                            
                                                            //$roll_no[$i] = $students->roll_no;
                                                            $father_name[$i] = $students->father_name;
//                                                          $mobileno[$i] = $students->mobileno;

                                                            $totalfeelabel[$i] = number_format($students->totalfee, 2, '.', '');

                                                            $depositfeelabel[$i] = number_format($students->deposit, 2, '.', '');

                                                            $discountlabel[$i] = number_format($students->discount, 2, '.', '');

                                                            $finelabel[$i] = number_format($students->fine, 2, '.', '');

                                                            $balancelabel[$i] = $students->balance;
                                                            $i++;
                                                        }

                                                        if (!empty($balancelabel)) {
                                                        
                                                            $j++;
                                                        
                                                        ?>
                                                            <tr>

                                                                <td>
                                                                    <table class="nestedTable">
                                                                        <?php foreach ($name as $detail) { ?>
                                                                        <tr>
                                                                            <td class="text-left-md">
                                                                                <?php echo $kt; $kt++; ?>
                                                                            </td>
                                                                        <tr>
                                                                        <?php } ?>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table class="nestedTable">
                                                                        <?php foreach ($name as $detail) { ?>
                                                                        <tr>
                                                                            <td class="text-left-md">
                                                                                <?php echo $class; ?>
                                                                            </td>
                                                                        <tr>
                                                                        <?php } ?>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table class="nestedTable">
                                                                        <?php foreach ($name as $detail) { ?>
                                                                        <tr>
                                                                            <td class="text-left-md">
                                                                                <?php echo $section['section_name']; ?>
                                                                            </td>
                                                                        <tr>
                                                                        <?php } ?>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table class="nestedTable">
                                                                        <?php foreach ($name as $detail) { ?>
                                                                        <tr>
                                                                            <td class="text-left-md"><?php echo $detail; ?></td>
                                                                        <tr>
                                                                        <?php } ?>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table class="nestedTable">
                                                                    <?php foreach ($admission_no as $admission_detail) { ?>
                                                                        <tr>
                                                                            <td class="text-left-md">
                                                                                <?php echo $admission_detail; ?>
                                                                            </td>
                                                                        <tr>
                                                                    <?php } ?>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table class="nestedTable">
                                                                        <?php foreach ($mobileno as $admission_detail) { ?>
                                                                            <tr>
                                                                                <td class="text-left-md">
                                                                                    <?php echo $admission_detail; ?>
                                                                                </td>
                                                                            <tr>
                                                                        <?php } ?>
                                                                    </table>
                                                                </td>
                                                                
                                                                <?php if ($sch_setting->roll_no) { ?>
                                                                
                                                                <td>
                                                                    <table class="nestedTable">
                                                                        <?php foreach ($roll_no as $roll_no_detail) { ?>
                                                                        
                                                                        <tr>
                                                                            <td><?php echo $roll_no_detail; ?></td>
                                                                        <tr>

                                                                        <?php } ?>
                                                                    </table>
                                                                </td>
                                                                <?php } if ($sch_setting->father_name) { ?>
                                                                <td>
                                                                    <table class="nestedTable">
                                                                        <?php foreach ($father_name as $father_name_detail) {?>
                                                                            <tr>
                                                                                <td class="text-left-md">
                                                                                    <?php echo $father_name_detail; ?>
                                                                                </td>
                                                                            <tr>
                                                                        <?php } ?>
                                                                    </table>
                                                                </td>
                                                                <?php } ?>
                                                                <td class="text-right"><table width="100%" class="nestedTable"><?php foreach ($totalfeelabel as $totalfeelabel_detail) { ?>
                                                                            <tr ><td ><?php echo $totalfeelabel_detail; ?></td><tr>
                                                                            <?php }
                                                                            ?></table></td>
                                                                <td  style="color:green;"class="text-right">
                                                                    <table width="100%" class="nestedTable"><?php foreach ($depositfeelabel as $depositfeelabel_detail) { ?>
                                                                            <tr><td  style="color:green;"><?php echo $depositfeelabel_detail; ?></td><tr>
                                                                            <?php }
                                                                            ?></table></td>
                                                                <td class="text-right">
                                                                    <table width="100%" class="nestedTable"><?php foreach ($discountlabel as $discountlabel_detail) { ?>
                                                                            <tr><td ><?php echo $discountlabel_detail; ?></td><tr>
                                                                            <?php }
                                                                            ?></table>
                                                                        </td>
                                                                <td class="text-right">
                                                                    <table width="100%" class="nestedTable"><?php foreach ($finelabel as $finelabel_detail) { ?>
                                                                            <tr><td><?php echo $finelabel_detail; ?></td><tr>
                                                                            <?php }
                                                                            ?></table></td>
                                                                <td  style="color:red;"class="text-right">
                                                                    <table width="100%" class="nestedTable">
                                                                        <?php foreach ($balancelabel as $balancelabel_detail) { ?>
                                                                            <tr>
                                                                                <td style="color:red;">

                                                                                <?php if($balancelabel_detail == 0){?>
                                                                                
                                                                                <a  target="_blank" style="margin-left:15px;color:red;font-weight: bold;font-size:16px" href="<?php echo base_url() ?>admin/transaction/print_no_due/<?php echo $students->stud_id ?>" >Print</a>

                                                                                <?php }else{ echo $balancelabel_detail; }  ?>
                                                                            </td>
                                                                        <tr>
                                                                        <?php } ?>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            
                                                            <tr class="box box-solid total-bg nestedTable">
                                                                <td>
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td>
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td><?php echo $this->lang->line('total'); ?></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td class="text-right">
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td><?php echo array_sum($totalfeelabel); ?></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td  style="color:green;"class="text-right">
                                                                    
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td><?php echo array_sum($depositfeelabel); ?></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td class="text-right">
                                                                    
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td><?php echo array_sum($discountlabel); ?></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td class="text-right">
                                                                    
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td><?php echo array_sum($finelabel); ?></td><tr>
                                                                    </table>
                                                                </td>
                                                                <td  style="color:red;" class="text-right">
                                                                    <table width="100%" class="nestedTable">
                                                                        <tr><td><?php echo array_sum($balancelabel); ?></td><tr>
                                                                    </table>
                                                                    
                                                                </td>
                                                            </tr>
                                                            <?php
                                                            $class = '';
                                                            $grand_total[] = array_sum($totalfeelabel);
                                                            $grand_depositfee[] = array_sum($depositfeelabel);
                                                            $grand_discount[] = array_sum($discountlabel);
                                                            $grand_fine[] = array_sum($finelabel);
                                                            $grand_balance[] = array_sum($balancelabel);
                                                        }
                                                    }
                                                    ?>

                                                    <?php ?>
                                                    
                                                    <tr class="box box-solid total-bg nestedTable">
                                                        <td>
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td></td><tr>
                                                            </table>
                                                        </td>
                                                        <td>
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td></td><tr>
                                                            </table>
                                                        </td>
                                                        <td>
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td></td><tr>
                                                            </table>
                                                        </td>
                                                        <td>
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td></td><tr>
                                                            </table>
                                                        </td>
                                                        <td>
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td></td><tr>
                                                            </table>
                                                        </td>
                                                        <td>
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td></td><tr>
                                                            </table>
                                                        </td>
                                                        <td>
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td></td><tr>
                                                            </table>
                                                        </td>
                                                        <td>
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td><?php echo $this->lang->line('grand_total'); ?></td><tr>
                                                            </table>
                                                        </td>
                                                        <td class="text-right">
                                                            
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td><?php echo array_sum($grand_total); ?></td><tr>
                                                            </table>
                                                        </td>
                                                        <td  style="color:green;"class="text-right">
                                                            
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td><?php echo array_sum($grand_depositfee); ?></td><tr>
                                                            </table>
                                                        </td>
                                                        <td class="text-right">
                                                            
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td><?php echo array_sum($grand_discount); ?></td><tr>
                                                            </table>
                                                        </td>
                                                        <td class="text-right">
                                                            
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td><?php echo array_sum($grand_fine); ?></td><tr>
                                                            </table>
                                                        </td>
                                                        <td  style="color:red;"class="text-right">
                                                            <table width="100%" class="nestedTable">
                                                                <tr><td><?php echo array_sum($grand_balance); ?></td><tr>
                                                            </table>
                                                            
                                                        </td>
                                                    </tr>
                                                
                                                <?php } ?>
                                            
                                            </tbody> 
                                        </table>
                                    </div>                            
                                </div>                 
                            </div>

                            <?php

                        }

                    } else {
                        ?>
                        <div class="box-body table-responsive">
                            <div class="tab-pane active table-responsive no-padding" >
                                <div class="download_label"><?php
                        echo $this->lang->line('balance_fees_report') . "<br>";
                        $this->customlib->get_postmessage();
                        ?></div>
                                <table class="table table-striped table-bordered table-hover example" id="parentTable" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-left"><?php echo $this->lang->line('class'); ?></th>
                                            <th class="text-left"><?php echo $this->lang->line('section'); ?></th>
                                            <th class="text text-left"><?php echo $this->lang->line('student_name'); ?></th>

                                            <th class="text text-left"><?php echo $this->lang->line('admission_no'); ?></th>
                                            <th class="text text-left">Phone number</th>
                                            <?php if ($sch_setting->roll_no) { ?>
                                            <th class="text text-left"><?php echo $this->lang->line('roll_no'); ?></th>
                                            <?php } if ($sch_setting->father_name) { ?>
                                            <th class="text text-left"><?php echo $this->lang->line('father_name'); ?></th>
                                            <?php } ?>
                                            <th class="text-right"><?php echo $this->lang->line('total_fees'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text-right"><?php echo $this->lang->line('paid_fees'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>

                                            <th class="text text-right"><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="13">
                                                <table width="100%" class="nestedTable">
                                                    <tr><td><?php echo array_sum($grand_balance); ?></td><tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    <?php } ?>

                </div>
            </div>
    </section>
</div>
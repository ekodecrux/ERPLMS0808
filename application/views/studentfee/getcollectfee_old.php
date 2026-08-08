<style type="text/css">
    .collect_grp_fees{
        font-size: 15px;
        font-weight: 600;
    }

    .fees-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .fees-list>.item {
        /*border-radius: 3px;
        -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        padding: 10px 0;
        background: #fff;*/
    }
    .fees-list>.item:before, .fees-list>.item:after {
        content: " ";
        display: table;
    }
    .fees-list>.item:after {
        clear: both;
    }
    .fees-list .product-img {
        float: left;
    }
    .fees-list .product-img img {
        width: 50px;
        height: 50px;
    }
    .fees-list .product-info {
        margin-left: 0px;
    }
    .fees-list .product-title {
        font-weight: 600;
        font-size: 15px;
        display: inline;
    }
    .fees-list .product-title span{

        font-size: 15px;
        display: inline;
        font-weight: 100 !important;
    }
    .fees-list .product-description {
        display: inline-grid;
        color: #999;
        /*overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;*/
    }
    .fees-list-in-box>.item {
        -webkit-box-shadow: none;
        box-shadow: none;
        border-radius: 0;
        border-bottom: 1px solid #f4f4f4;
    }
    .fees-list-in-box>.item:last-of-type {
        border-bottom-width: 0;
    }
    .collect_grp_fees {
    margin-top: 20px;
}
.row.total-amount-row {
    margin-top: 40px;
}
</style>
<div class="col-lg-12">
    <div class="form-horizontal">
        
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-3 control-label">
                <?php echo $this->lang->line('date'); ?> <small class="req"> *</small>
            </label>
            <div class="col-sm-9">
                <input id="date" name="collected_date"  placeholder="" type="text" class="form-control date_fee" value="<?php echo date('d-m-Y') ?>" readonly="readonly" autocomplete="off">
                <input type="hidden" name="selected_fee_master_id" id="selected_fee_master_id" value="<?php echo $selected_fee_master_id; ?>">
                <input type="hidden" name="selected_fee_session_group_id" id="selected_fee_session_group_id" value="<?php echo $fee_session_group_id; ?>">
                <span id="form_collection_collected_date_error" class="text text-danger"></span>
            </div>
        </div>

        <div class="form-group">
            <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('payment') . " " . $this->lang->line('mode'); ?></label>
            <div class="col-sm-9">
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee" value="Cash" checked="checked"> <?php echo $this->lang->line('cash'); ?></label>
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee" value="Cheque"> <?php echo $this->lang->line('cheque'); ?></label>
                <label class="radio-inline">
                    <input type="radio" name="payment_mode_fee" value="DD"><?php echo $this->lang->line('dd'); ?></label>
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
            <span id="form_collection_payment_mode_fee_error" class="text text-danger"></span>
        </div>
        <div class="form-group">
            <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('note') ?></label>

            <div class="col-sm-9">
                <textarea class="form-control" rows="3" name="fee_gupcollected_note" id="description" placeholder=""></textarea>
                <span id="form_collection_fee_gupcollected_note_error" class="text text-danger"></span>
            </div>
        </div>

    </div>
</div>
<ul class="fees-list">
    <?php
    $row_counter = 1;
    $total_amount = 0;
    foreach ($feearray as $fee_key => $fee_value) {
        $amount_prev_paid = 0;
        $fees_fine_amount = 0;
        $fine_amount_status = false;
        $amount_to_be_pay = $fee_value->amount;

        if ($fee_value->is_system) {
            $amount_to_be_pay = $fee_value->student_fees_master_amount;
        }

        if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != NULL) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) {
         $fees_fine_amount=$fee_value->fine_amount;
         $total_amount=$total_amount+$fee_value->fine_amount;
         $fine_amount_status=true;
        }

        if (is_string(($fee_value->amount_detail)) && is_array(json_decode(($fee_value->amount_detail), true))) {

            $amount_data = json_decode($fee_value->amount_detail);

            foreach ($amount_data as $amount_data_key => $amount_data_value) {
                $amount_prev_paid = $amount_prev_paid + ($amount_data_value->amount + $amount_data_value->amount_discount);
            }

            if ($fee_value->is_system) {
                $amount_to_be_pay = $fee_value->student_fees_master_amount - $amount_prev_paid;
            } else {

                $amount_to_be_pay = $fee_value->amount - $amount_prev_paid;
            }
        }
        
        $total_amount = $total_amount + $amount_to_be_pay;
        
        if ($amount_to_be_pay > 0) {
?>

            <li class="item">
                 
                <input name="row_counter[]" type="hidden" value="<?php echo $row_counter; ?>">
                <input name="student_fees_master_id_<?php echo $row_counter; ?>" type="hidden" value="<?php echo $fee_value->id; ?>">
                <input name="fee_groups_feetype_id_<?php echo $row_counter; ?>" type="hidden" value="<?php echo $fee_value->fee_groups_feetype_id; ?>">
                 <input name="fee_groups_feetype_fine_amount_<?php echo $row_counter; ?>" type="hidden" value="<?php echo $fees_fine_amount; ?>">

                <div class="product-info">
                   <!--  <a href="#"  onclick="return false;" class="product-title"><?php echo $fee_value->name; ?>
                        <span class="pull-right" id="<?php //echo $row_counter; ?>_am_pay"><?php //echo $amount_to_be_pay; ?></span></a> -->
                    <div class="form-group">
                        <label for="inputPassword3" class="col-sm-3 control-label"> 
                            <?php echo $fee_value->code; ?>
                        </label>
                
                        <input type="hidden" name="<?php echo $row_counter; ?>_am_goona_pay" value='<?php echo $amount_to_be_pay; ?>' id="<?php echo $row_counter; ?>_am_goona_pay">

                        <span class="pull-right fee_amount">
                            <label for="inputPassword3" class="col-sm-3 control-label"> Amount</label>
                            <div class="col-sm-9">
                                <input c="<?php echo $row_counter; ?>" name="fee_amount_<?php echo $row_counter; ?>" id="fee_amount_<?php echo $row_counter; ?>" type="text" class="form-control amount_to_be_pay pull-right demo" value="<?php echo $amount_to_be_pay; ?>" data-amount="<?php echo $amount_to_be_pay; ?>">
                            </div>
                        </span>
                        <span class="pull-right discount_box">
                            <label for="inputPassword3" class="col-sm-3 control-label"> Discount</label>
                            <div class="col-sm-9">
                                <input type="text" c="<?php echo $row_counter; ?>" id="<?php echo $row_counter; ?>_discount_amount" amount="<?php echo $amount_to_be_pay ?>" name="<?php echo $row_counter; ?>_discount_amount" autofocus="" placeholder="discount amount" class="form-control modal_dis_am" value="0">
                            </div>
                        </span>
                    
                    </div>
                        
                    <?php if($fine_amount_status){ ?>
                                          
                                            <!-- <span class="pull-right">
                                                <?php //echo $fees_fine_amount; ?>                                
                                            </span> -->
                        </a>

                    <?php } ?>
                </div>
            
            </li>

            <?php
        }

        $row_counter++;
    }
    ?>
</ul>



<div class="row collect_grp_fees">
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"> <?php echo $this->lang->line('discount'); ?> <?php echo $this->lang->line('group'); ?></label>
                            <div class="col-sm-9">
                                <select class="form-control modal_discount_group" id="discount_group">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                        <br/>

                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('discount'); ?><small class="req"> *</small></label>
                            <div class="col-sm-9">
                                <div class="row">  
                                    <div class="col-md-5 col-sm-5">
                                        <div class="">
                                            <input type="text" readonly name="discount_amount" class="form-control" id="discount_amount"  value="0">

                                            <span class="text-danger" id="discount_amount_error"></span></div>
                                    </div>
                                    <div class="col-md-2 col-sm-2 ltextright">

                                        <label for="inputPassword3" class="control-label"><?php echo $this->lang->line('fine'); ?><small class="req">*</small></label>
                                    </div>
                                    <div class="col-md-5 col-sm-5">
                                        <div class="">
                                            <input type="text" class="form-control" id="amount_fine" value="0">

                                            <span class="text-danger" id="amount_fine_error"></span>
                                        </div>
                                    </div>
                                </div>  
                            </div><!--./col-sm-9-->
                        </div>
                        
                        <div class="row total-amount-row">
    
                            <div class="col-md-8">
                                <span class="pull-right">
                                    <?php echo $this->lang->line('total') . " " . $this->lang->line('pay'); ?>
                                </span>
                            </div>
                            <div class="col-md-4">
                                <span class="pull-right">
                                    <input type="hidden" id="total_row" value="<?php echo $row_counter; ?>">
                                    <input readonly value="<?php echo number_format((float) $total_amount, 2, '.', ''); ?>" type="text" readonly name="total_amount" id="total_amount" class="form-control" >
                                        <input name="total_amount" type="hidden" value="<?php echo number_format((float) $total_amount, 2, '.', ''); ?>">

                                        <input name="total_amount_actual" id="total_amount_actual" type="hidden" value="<?php echo number_format((float) $total_amount, 2, '.', ''); ?>">


                                        <input  type="hidden" class="form-control" id="total_deposit_amount" name="total_deposit_amount" value="<?php echo number_format((float) $total_amount, 2, '.', ''); ?>" readonly="readonly"/>
                                </span>

                            </div>

                        </div>
</div>
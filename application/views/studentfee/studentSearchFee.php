<style type="text/css">
    @media print
    {
        .no-print, .no-print *{ display: none !important;}
        .print, .print *{display: block;}
    }
    .print, .print *{display: none;}
</style>

<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>

<div class="content-wrapper" style="min-height: 946px;">
    <!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">SEND SMS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form  id="group_form">
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Template Id</label> <small class="req">*</small>
                                               
                                                <select class="form-control" id="template_id" name="template_id" required >
                                                    <option value=""  >
                                                        Select Template
                                                    </option>
                                                     <?php
                                                     foreach ($t as $value) {
                                                         ?>
                                                         <option type="<?php echo $value['type'] ?>" temp_name="<?php echo $value['temp_name'] ?>" temp_id="<?php echo $value['temp_id'] ?>" msg="<?php echo $value['template'] ?>" value="<?php echo $value['temp_id'] ?>" >
                                                             <?php echo $value['temp_name'] ?>
                                                         </option>
                                                         <?php
                                                     }
                                                ?>
                                                </select>
                                               
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('title'); ?></label> <small class="req">*</small>
                                                <input type="text" autofocus="" id="temp_name" class="form-control" name="group_title">
                                            </div>
                                            <div class="form-group">
                                                <label id="type" ></label> 
                                            </div>
                                             <div class="form-group">
                                                <label id="temp_id" ></label> 
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="pr20"><?php echo $this->lang->line('send_through'); ?><small class="req"> *</small></label>

                                                <label class="checkbox-inline">
                                                    <input type="checkbox" value="sms" name="group_send_by[]"><?php echo $this->lang->line('sms'); ?>
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" value="push" name="group_send_by[]"><?php echo $this->lang->line('mobile_app'); ?>
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" value="whatsapp" name="group_send_by[]">Whatsapp</label>
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" value="meta" name="group_send_by[]">Meta</label>
                                                </label>

                                                <span class="text-danger"><?php echo form_error('message'); ?></span>
                                            </div>
                                             
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('message'); ?></label><small class="req"> *</small>
                                                <textarea id="group_msg_text" name="group_message" class="form-control compose-textarea" rows="12"><?php echo set_value('message'); ?></textarea>
                                                <span class="text-muted tot_count_group_msg_text pull-right word_counter"><?php echo $this->lang->line('character') . " " . $this->lang->line('count') ?>: 0</span>
                                            </div>

                                        </div>
                                       
                                    </div>

                                </div>
                                <!-- /.box-body -->
                                
                                <!-- /.box-footer -->
                            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button  id="send_sms" type="button" class="btn btn-primary" >SEND SMS</button>
      </div>
    </div>
  </div>
</div>
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> Send Due Fee SMS</h3>
                    </div>
                  
                    
                    <form action="<?php echo site_url('studentfee/feesearch') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                        
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_group'); ?></label><small class="req"> *</small>
                                        <select autofocus="" id="feegroup_id" name="feegroup_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($feesessiongrouplist as $feecategory) {
                                                ?>
                                                <optgroup label="<?php echo $feecategory->group_name; ?>">
                                                    <?php
                                                    if (!empty($feecategory->feetypes)) {
                                                        foreach ($feecategory->feetypes as $fee_key => $fee_value) {
                                                            ?>
                                                            <option <?php
                                                            if ($feecategory->id . "-" . $fee_value->id == $fees_group) {
                                                                echo 'selected="selected"';
                                                            }
                                                            ?>  value="<?php echo $feecategory->id . "-" . $fee_value->id; ?>"><?php echo $fee_value->code; ?></option>
                                                                <?php
                                                            }
                                                        }
                                                        ?>
                                                        <!-- // ADDED DATA -->
                                                          <!-- <option value="carryforward-<?php echo $feecategory->id; ?>">Previous Session Balance Fee</option> -->
                                                          <!-- // END DATA -->
                                                </optgroup>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('feegroup_id'); ?></span>
                                    </div>
                                </div>
                                <?php /*?>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                        <select  id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php
                                                if (set_value('class_id') == $class['id']) {
                                                    echo "selected=selected";
                                                }
                                                ?>><?php echo $class['class'] ?></option>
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
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                                <?php */?>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-primary pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>

                    <?php if (isset($student_due_fee)) { ?>

                        <div class="" id="duefee">
                            <div class="box-header ptbnull"></div>
                            <div class="box-header ptbnull">
                                <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('student_lists'); ?></h3>
                                <div class="box-tools pull-right">
                                    <button type="submit" name="send_msg"  data-toggle="modal" data-target="#exampleModal"  class="btn btn-primary pull-right btn-sm send_sms_get_due_total">
                                        <i class="fa fa-envelope"></i> Send SMS
                                    </button>
                                    <button type="button" id="send_due_sms" class="btn btn-primary pull-right btn-sm send_sms_fee_reminder" style="margin-right:10px;">
                                        <i class="fa fa-envelope"></i> Send App Notification<!-- Send Fee Reminder SMS -->
                                    </button>
                                    <button type="button" id="send_whatsapp" class="btn btn-primary pull-right btn-sm send_fee_whatsapp_reminder" style="margin-right:10px;">
                                        <i class="fa fa-envelope"></i> Send Fee Whatsapp Reminder
                                    </button>
                                    <button type="button" id="send_meta" class="btn btn-primary pull-right btn-sm send_fee_meta_reminder" style="margin-right:10px;">
                                        <i class="fa fa-envelope"></i> Send Fee Meta Reminder
                                    </button>
                                    <!-- <button type="button" id="send_app_notification" class="btn btn-primary pull-right btn-sm send_app_notification_reminder" style="margin-right:10px;">
                                        <i class="fa fa-envelope"></i> Send App Notification
                                    </button> -->
                                </div>
                            </div>
                            
                            <br/>
                            <div class="box-body table-responsive">
                                <div class="row print" >
                                    <div class="col-md-12">
                                        <div class="col-md-4">
                                            <b><?php echo $this->lang->line('class'); ?>: </b> <span class="cls"></span>
                                        </div>
                                        <div class="col-md-4">
                                            <b><?php echo $this->lang->line('fees_category'); ?>: </b><span class="fcat"></span>
                                        </div><div class="col-md-4">
                                            <b><?php echo $this->lang->line('fees_type'); ?>: </b> <span class="ftype"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="download_label"><?php echo $this->lang->line('student_lists'); ?></div>
                                <table class="table table-striped table-bordered table-hover example">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" name="checkall" id="select_all" ></th>
                                            <th><?php echo $this->lang->line('admission_no'); ?></th>
                                            <th><?php echo $this->lang->line('roll_no'); ?></th>
                                            <th><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('name'); ?> </th>
                                            <th>Mobile</th>
                                            <th><?php echo $this->lang->line('date_of_birth'); ?></th>

                                            <th><?php echo $this->lang->line('due_date'); ?></th>
                                            <th class="text text-right"><?php echo $this->lang->line('amount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text text-right"><?php echo $this->lang->line('deposit'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text text-right"><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>

                                            <th class="text text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
<!--
                                            <th class="text text-right"> Total Due Balance <span><?php echo "(" . $currency_symbol . ")"; ?></span></th> -->

                                            <th class="text text-right"><?php echo $this->lang->line('action'); ?> </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($student_due_fee)) { 
                                        
                                        } else {
                                            
                                            $count = 1;
                                            
                                            foreach ($student_due_fee as $student) {

                                            //echo "<pre>";print_r($student);
                                        
                                        ?>
                                            <tr>
                                                <td class="text-center">
                                                    
                                                    <input type="checkbox" class="checkbox center-block"  name="student[]" data-student_id="<?php echo $student['id'] ?>" student-fee-data="" value="<?php echo $student['id']; ?>">

                                                    <?php $feeID = $student['fee_master_id'] .'-'. $student['feetype_id']; ?>

                                                    <input type="hidden" name="studentids[<?php echo $student['id'] ?>][]" value="<?php echo $feeID; ?>">
                                                
                                                </td>

                                                <td><?php echo $student['admission_no']; ?></td>
                                                <td><?php echo $student['roll_no']; ?></td>
                                                <td>
                                                    <?php echo $this->customlib->getFullName($student['firstname'],$student['middlename'],$student['lastname'],$sch_setting->middlename,$sch_setting->lastname); ?>
                                                </td>
                                                <td><?php echo $student['mobileno']; ?></td>
                                                <td>
                                                    <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob'])); ?>
                                                </td>
                                                <td><?php echo $this->customlib->dateformat($student['due_date']); ?></td>
                                                <td class="text text-right">
                                                    <?php echo (number_format($student['amount'], 2, '.', '')); ?>  
                                                </td>
                                                <td class="text text-right">
                                                    <?php echo (number_format($student['amount_detail'], 2, '.', '')); ?>
                                                </td>
                                                <td class="text text-right">
                                                    <?php echo (number_format($student['amount_discount'], 2, '.', '')); ?>  
                                                </td>
                                                <td class="text text-right">
                                                    <?php echo (number_format($student['amount_fine'], 2, '.', '')); ?>  
                                                </td>
                                                <td class="text text-right">
                                                    <?php echo (number_format(($student['amount'] - ($student['amount_detail'] + $student['amount_discount'])), 2, '.', '')); ?>  
                                                </td>
                                                <td class="text text-right">
                                                    
                                                    <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) { ?>
                                                        
                                                        <a href="<?php echo base_url(); ?>studentfee/addfee/<?php echo $student['student_session_id'] ?>" class="btn btn-info btn-xs">
                                                            <?php echo $currency_symbol; ?> <?php echo $this->lang->line('add_fees'); ?>
                                                        </a>

                                                    <?php } ?>

                                                </td>
                                            </tr>
                                        
                                        <?php }
                                            
                                            $count++;
                                                
                                        } ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        } else {
            
        }
        ?>

    </section>
</div>

<script type="text/javascript">
    
    function getSectionByClass(class_id, section_id) {
        
        if (class_id != "" && section_id != "") {
            
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected=selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                    $('#section_ids').append(div_data);
                }
            });
        }
    }

    $(document).ready(function () {
        
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
        
        $(document).on('change', '#class_id', function (e) {
            
            $('#section_id').html("");
            
            var class_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                    });
                    
                    $('#section_id').append(div_data);
                }
            });
        });

        $(document).on('change', '#class_ids', function (e) {
            $('#section_ids').html("");
            var class_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                    });
                    $('#section_ids').append(div_data);
                }
            });
        });

        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';

        $('#dob,#admission_date').datepicker({
            format: date_format,
            autoclose: true
        });
    });

</script>
<script type="text/javascript">
    
    var base_url = '<?php echo base_url() ?>';
    
    function printDiv(elem) {
        
        var fcat = $("#feecategory_id option:selected").text();
        var ftype = $("#feetype_id option:selected").text();
        var cls = $("#class_id option:selected").text();
        var sec = $("#section_id option:selected").text();
        $('.fcat').html(fcat);
        $('.ftype').html(ftype);
        $('.cls').html(cls + '(' + sec + ')');
        Popup(jQuery(elem).html());
    }

    function Popup(data){

        var frame1 = $('<iframe />');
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
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 500);


        return true;
    }
    
    $(document).on('click', '#select_all', function (e) {

        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    $("#template_id").change(function(){
       // alert("ko");
        var temp_id = $(this).find(':selected').attr('temp_id');
        var temp_name = $(this).find(':selected').attr('temp_name');
        var template = $(this).find(':selected').attr('msg');
        var type = $(this).find(':selected').attr('type');
        //alert(temp_id);
        $("#group_msg_text").val(template);
        $("#temp_name").val(temp_name);
        $('#temp_id').html("Template ID : "+temp_id);
        $("#type").html("Template Type : "+type);
    });

    $("#send_sms").click(function(){
        
        var temp_id = $("#template_id").find(':selected').attr('temp_id');
        var template_id = $("#template_id").val();
        var stud_ids = $("input[name='student[]']:checked:enabled").map(function(i, e) {return e.value}).toArray();
        
        console.log(stud_ids);
           
        $.ajax({
                url:base_url + "admin/mailsms/send_fees_sms",
                method:'post',
                data:{temp_id:temp_id,template_id:template_id,stud_ids:stud_ids},
                success:function(response){

                    console.log(response);
                    
                    $('#exampleModal').modal('hide');
                    
                    alert('SMS sent Successfully');
                }
        });
    
    });

    "use strict";

    $(".send_sms_fee_reminder").click(function(){
        
        var stud_ids = $("input[name='student[]']:checked:enabled").map(function(i, e) {return e.value}).toArray();

        
        if (stud_ids == "") {
            
            alert('Please select students !!!');
            return false;
        }
        var seltype =  $('#feegroup_id option:selected').text();  //added on 03/12/25
           
        $.ajax({
                url:base_url + "admin/mailsms/send_sms_fee_reminder",
                method:'POST',
                data:{stud_ids:stud_ids, seltype:seltype},  //added on 03/12/25
                success:function(response){

                    console.log(response);
                    
                    //$('#exampleModal').modal('hide');
                    
                    alert('SMS sent Successfully');
                }
        });
    
    });


    // send whatsapp reminder

    $(".send_fee_whatsapp_reminder").click(function(){
        
        var stud_ids = $("input[name='student[]']:checked:enabled").map(function(i, e) {return e.value}).toArray();
        //var studFees = $("input[name='studentids[]']").val();
        var seltype =  $('#feegroup_id option:selected').text(); 
        

        let checkedStudentFee = {};

        $('input[name="student[]"]:checked').each(function() {
            let studentId = $(this).val();
            let feeData = $('input[name="studentids[' + studentId + '][]"]').val();
            
            if (feeData !== '') {
                checkedStudentFee[studentId] = feeData;
            }
        });

        //console.log( checkedStudentFee );

        if (stud_ids == "") {

            alert('Please select students !!!');
            return false;
        }
           
        $.ajax({
                url:base_url + "admin/mailsms/send_sms_fee_whatsapp_reminder",
                method:'POST',
                data:{
                    stud_ids:stud_ids,
                    seltype:seltype,
                    studentFee:checkedStudentFee
                },
                success:function(response){

                    console.log(response);
                    
                    //$('#exampleModal').modal('hide');
                    
                    alert('SMS sent Successfully');
                }
        });
    
    });
    $(".send_fee_meta_reminder").click(function(){
        
        var stud_ids = $("input[name='student[]']:checked:enabled").map(function(i, e) {return e.value}).toArray();
        //var studFees = $("input[name='studentids[]']").val();
        var seltype =  $('#feegroup_id option:selected').text(); 
        

        let checkedStudentFee = {};

        $('input[name="student[]"]:checked').each(function() {
            let studentId = $(this).val();
            let feeData = $('input[name="studentids[' + studentId + '][]"]').val();
            
            if (feeData !== '') {
                checkedStudentFee[studentId] = feeData;
            }
        });

        //console.log( checkedStudentFee );

        if (stud_ids == "") {

            alert('Please select students !!!');
            return false;
        }
           
        $.ajax({
                url:base_url + "admin/mailsms/send_sms_fee_reminder_meta",
                method:'POST',
                data:{
                    stud_ids:stud_ids,
                    seltype:seltype,
                    studentFee:checkedStudentFee
                },
                success:function(response){

                    console.log(response);
                    
                    //$('#exampleModal').modal('hide');
                    
                    alert('SMS sent Successfully');
                }
        });
    
    });

    // send app notification reminder


</script>
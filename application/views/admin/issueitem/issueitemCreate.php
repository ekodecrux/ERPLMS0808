<style type="text/css">
    #div_avail{
        display: none;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1><i class="fa fa-building-o"></i> <?php echo $this->lang->line('inventory'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('issue_item'); ?></h3>
                    </div><!-- /.box-header -->
                    <!-- form start -->

                  <form action="<?php echo site_url('admin/issueitem/add') ?>" id="issueitem" name="employeeform" method="post" accept-charset="utf-8">
    <div class="box-body">
        <div class="row">
            <?php if ($this->session->flashdata('msg')) { ?>
                <?php echo $this->session->flashdata('msg') ?>
            <?php } ?>
            <?php
            if (isset($error_message)) {
                echo "<div class='alert alert-danger'>" . $error_message . "</div>";
            }
            ?>      
            <?php echo $this->customlib->getCSRF(); ?>                     

            <!-- User Type -->
            <div class="form-group col-md-4 col-sm-4">
                <label><?php echo $this->lang->line('user_type'); ?></label><small class="req"> *</small>
                <select name="account_type" onchange="getIssueUser(this.value)" id="input-type-student" class="form-control ac_type">
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                    <?php foreach ($roles as $role_key => $role_value) { ?>
                        <option value="<?php echo $role_value['id']; ?>"><?php echo $role_value['name'] ?></option>
                    <?php } ?>
                </select>
                <span class="text-danger"><?php echo form_error('Items'); ?></span>
            </div>

            <!-- Student Class & Section (hidden by default) -->
            <div class="form-group col-md-4 col-sm-4 student-fields" style="display:none;">
                <label><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                <select id="class_id" name="class_id" class="form-control">
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                    <?php foreach ($classlist as $class) { ?>
                        <option value="<?php echo $class['id']; ?>"><?php echo $class['class']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group col-md-4 col-sm-4 student-fields" style="display:none;">
                <label><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                <select id="section_id" name="section_id" class="form-control">
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                </select>
            </div>

<!-- //added on 05/11/25 -->
            <div class="form-group col-md-4 col-sm-4 student-fields" style="display:none;">
        <label><?php echo $this->lang->line('student'); ?></label><small class="req"> *</small>
        <select id="student_id" name="student_id" class="form-control">
            <option value=""><?php echo $this->lang->line('select'); ?></option>
        </select>
    </div>

<!-- end -->
            <!-- Issue To -->
            <div class="form-group col-md-4 col-sm-4">
                <label><?php echo $this->lang->line('issue_to'); ?></label><small class="req"> *</small>
                <select id="issue_to" name="issue_to" class="form-control">
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                </select>
                <span class="text-danger"><?php echo form_error('Items'); ?></span>
            </div>

            <!-- Issue By -->
            <div class="form-group col-md-4 col-sm-4">
                <label><?php echo $this->lang->line('issue_by'); ?></label><small class="req"> *</small>
                <select class="form-control " name="issue_by">
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                    <?php foreach ($staff as $key => $value) { ?>
                        <option value="<?php echo $value['name'] . ' (' . $value['employee_id'] . ')'; ?>">
                            <?php echo $value['name'] . ' (' . $value['employee_id'] . ')'; ?>
                        </option> 
                    <?php } ?>
                </select>
                <span class="text-danger"><?php echo form_error('issue_by'); ?></span>
            </div>

            <!-- Dates -->
            <div class="form-group col-md-4 col-sm-4">
                <label><?php echo $this->lang->line('issue_date'); ?></label><small class="req"> *</small>
                <input id="issue_date" name="issue_date" type="text" class="form-control date"  
                    value="<?php if(set_value('issue_date')) echo set_value('issue_date'); else echo date('Y-m-d'); ?>" readonly />
                <span class="text-danger"><?php echo form_error('issue_date'); ?></span>
            </div>

            <div class="form-group col-md-4 col-sm-4">
                <label><?php echo $this->lang->line('return_date'); ?></label>
                <input id="return_date" name="return_date" type="text" class="form-control date"  
                    value="<?php echo set_value('return_date'); ?>" readonly/>
                <span class="text-danger"><?php echo form_error('return_date'); ?></span>
            </div>

            <!-- Note -->
            <div class="form-group col-md-4 col-sm-4">
                <label><?php echo $this->lang->line('note'); ?></label>
                <textarea name="note" class="form-control" id="note"/><?php echo set_value('note'); ?></textarea>
                <span class="text-danger"><?php echo form_error('note'); ?></span>
            </div>
            <div class="clearfix"></div>

            <hr>

            <!-- Item Details -->
            <div class="col-md-12">
                <div class="row">
                    <div class="form-group col-sm-4">
                        <label><?php echo $this->lang->line('item_category'); ?></label><small class="req"> *</small>
                        <select id="item_category_id" name="item_category_id" class="form-control">
                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                            <?php foreach ($itemcatlist as $item_category) { ?>
                                <option value="<?php echo $item_category['id'] ?>" <?php if (set_value('item_category_id') == $item_category['id']) echo "selected"; ?>>
                                    <?php echo $item_category['item_category'] ?>
                                </option>
                            <?php } ?>
                        </select>
                        <span class="text-danger"><?php echo form_error('item_category_id'); ?></span>
                    </div>

                    <div class="form-group col-sm-4">
                        <label><?php echo $this->lang->line('item'); ?></label><small class="req"> *</small>
                        <select id="item_id" name="item_id" class="form-control">
                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                        </select>
                        <span class="text-danger"><?php echo form_error('item_id'); ?></span>
                    </div>

                    <div class="form-group col-md-4">
                        <label><?php echo $this->lang->line('quantity'); ?></label><small class="req"> *</small>
                        <input class="form-control" name="quantity"/>
                        <div id="div_avail">
                            <span>Available Quantity : </span>
                            <span id="item_available_quantity">0</span>
                        </div>
                    </div>
                </div>
            </div> 

        </div>       
    </div><!-- /.box-body -->

    <div class="box-footer">
        <button type="submit" class="allot-fees btn btn-primary btn-sm pull-right" 
            id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait..">
            <?php echo $this->lang->line('submit'); ?>
        </button>
    </div>
</form>

                </div>

            </div><!--/.col (right) -->
        </div>
        <div class="row">
            <div class="col-md-12">
            </div><!--/.col (right) -->
        </div>   <!-- /.row -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->


<script type="text/javascript">


    var base_url = '<?php echo base_url() ?>';
    function populateItem(item_id_post, item_category_id_post) {
        if (item_category_id_post != "") {
            $('#item_id').html("");
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "admin/itemstock/getItemByCategory",
                data: {'item_category_id': item_category_id_post},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var select = "";
                        if (item_id_post == obj.id) {
                            var select = "selected=selected";
                        }
                        div_data += "<option value=" + obj.id + " " + select + ">" + obj.name + "</option>";
                    });
                    $('#item_id').append(div_data);
                }

            });
        }
    }


    $(document).on('change', '#item_category_id', function (e) {
        $('#item_id').html("");
        var item_category_id = $(this).val();
        populateItem(0, item_category_id);
    });
    $(document).on('change', '#item_id', function (e) {
        $('#div_avail').hide();
        var item_id = $(this).val();
        availableQuantity(item_id);

    });

    function availableQuantity(item_id) {
        if (item_id != "") {
            $('#item_available_quantity').html("");
            var div_data = '';
            $.ajax({
                type: "GET",
                url: base_url + "admin/item/getAvailQuantity",
                data: {'item_id': item_id},
                dataType: "json",
                success: function (data) {

                    $('#item_available_quantity').html(data.available);
                    $('#div_avail').show();
                }

            });
        }
    }

    $("input[name=account_type]:radio").change(function () {
        var user = $('input[name=account_type]:checked').val();
        getIssueUser(user);



    });
    // function getIssueUser(usertype) {
    //     $('#issue_to').html("");
    //     var div_data = "";
    //     $.ajax({
    //         type: "POST",
    //         url: base_url + "admin/issueitem/getUser",
    //         data: {'usertype': usertype},
    //         dataType: "json",
    //         success: function (data) {

    //             $.each(data.result, function (i, obj)
    //             {
    //                 if (data.usertype == "admin") {
    //                     name = obj.username;
    //                 } else {
    //                     name = obj.name + " " + obj.surname + " (" + obj.employee_id + ")";

    //                 }
    //                 div_data += "<option value=" + obj.id + ">" + name + "</option>";
    //             });
    //             $('#issue_to').append(div_data);
    //         }

    //     });
    // }
    //adding
    function getIssueUser(usertype) {
    $('#issue_to').html("");
    var div_data = "";

    if (usertype == "13") { // assuming 13 is Student role id
        $('.student-fields').show(); // show class & section
        return; // wait for user to select class & section
    } else {
        $('.student-fields').hide(); // hide class/section if not student
    }

    $.ajax({
        type: "POST",
        url: base_url + "admin/issueitem/getUser",
        data: {'usertype': usertype},
        dataType: "json",
        success: function (data) {
            $.each(data.result, function (i, obj) {
                var name = (data.usertype == "admin") ? obj.username : obj.name + " " + obj.surname + " (" + obj.employee_id + ")";
                div_data += "<option value=" + obj.id + ">" + name + "</option>";
            });
            $('#issue_to').append(div_data);
        }
    });
}
 
    //end

    $("#issueitem").submit(function (e)
    {
        var data = $(this).serializeArray();
        var issue_to = $('#issue_to option:selected').text();
        data.push({name: 'issue_to_name', value: issue_to});

        var $this = $('.allot-fees');
        $this.button('loading');
        e.preventDefault();
        var postData = data;
        var formURL = $(this).attr("action");
        $.ajax(
                {
                    url: formURL,
                    type: "POST",
                    data: postData,
                    dataType: 'Json',
                    success: function (data, textStatus, jqXHR)
                    {
                        if (data.status == "fail") {
                            var message = "";
                            $.each(data.error, function (index, value) {

                                message += value;
                            });
                            errorMsg(message);
                        } else {
                            $('#item_available_quantity').html("");
                            $('#div_avail').css('display', 'none');
                            document.getElementById("issueitem").reset();
                            successMsg(data.message);
                        }

                        $this.button('reset');
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        $this.button('reset');
                    }
                });

    });
</script>
<script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/savemode.js"></script>


                    <!-- adding data -->
                     <!-- <script>
                        $(document).on('change', '#class_id', function () {
    var class_id = $(this).val();
    $('#section_id').html("");
    $.ajax({
        url: base_url + "admin/issueitem/getSections",
        type: "POST",
        data: {class_id: class_id},
        dataType: 'json',
        success: function (data) {
            var options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.each(data, function (i, obj) {
                options += "<option value='" + obj.id + "'>" + obj.section + "</option>";
            });
            $('#section_id').html(options);
        }
    });
});

$(document).on('change', '#section_id', function () {
    var class_id = $('#class_id').val();
    var section_id = $(this).val();
    $('#issue_to').html("");
    $.ajax({
        url: base_url + "admin/issueitem/getStudents",
        type: "POST",
        data: {class_id: class_id, section_id: section_id},
        dataType: 'json',
        success: function (data) {
            var options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.each(data, function (i, obj) {
                options += "<option value='" + obj.id + "'>" + obj.firstname + " " + obj.lastname + " (" + obj.admission_no + ")</option>";
            });
            $('#issue_to').html(options);
        }
    });
});

                     </script> -->
<!-- added on 05/11/25 -->
                     <script>
                        $(document).on('change', '#class_id', function () {
    var class_id = $(this).val();
    $('#section_id').html("");
    $.ajax({
        url: base_url + "admin/issueitem/getSections",
        type: "POST",
        data: {class_id: class_id},
        dataType: 'json',
        success: function (data) {
            var options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.each(data, function (i, obj) {
                options += "<option value='" + obj.id + "'>" + obj.section + "</option>";
            });
            $('#section_id').html(options);
        }
    });
});

$(document).on('change', '#section_id', function () {
    var class_id = $('#class_id').val();
    var section_id = $(this).val();
    $('#student_id').html("");

    $.ajax({
        url: base_url + "admin/issueitem/getStudents",
        type: "POST",
        data: {class_id: class_id, section_id: section_id},
        dataType: 'json',
        success: function (data) {
            var options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.each(data, function (i, obj) {
                options += "<option value='" + obj.id + "'>" + obj.firstname + " (" + obj.admission_no + ")</option>";
            });
            $('#student_id').html(options);
        }
    });
});
$(document).on('change', '#student_id', function () {
    var studentOptions = $('#student_id').html();
    $('#issue_to').html(studentOptions);
    $('#issue_to').val($(this).val()); 
});


                     </script>
<!-- //end -->


                   
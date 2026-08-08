<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-gears"></i> <?php echo $this->lang->line('system_settings'); ?><small><?php echo $this->lang->line('setting1'); ?></small>

        <small class="pull-right">
                     <a type="button" onclick="sms_test()" class="btn btn-primary btn-sm">SMS Test--r</a>
                </small></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom theme-shadow">
                    <ul class="nav nav-tabs pull-right">
                      
                        <li class="active"><a href="#tab_7" data-toggle="tab">Vilsa Sms</a></li>
                      
                       

                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_7">

                            <form role="form" id="clickatell" action="<?php echo site_url('smsconfig/vilsasms') ?>" class="form-horizontal" method="post" enctype="multipart/form-data">

                                <div class="box-body">

                                    <div class="row">

                                        <div class="col-md-12 minheight170">

                                            <div class="col-md-7">

                                                <?php

                                                $vilsasms_result = check_in_array('vilsasms', $smslist);

                                                ?>



                                                <div class="form-group">

                                                    <label class="col-sm-5 control-label">VIlsa Sender id<small class="req"> *</small></label>

                                                    <div class="col-sm-7">

                                                        <input autofocus="" type="text" class="form-control" name="vilsa_sender" value="<?php echo $vilsasms_result->username; ?>">

                                                        <span class=" text text-danger vilsa_user_error"></span>

                                                    </div>

                                                </div>

                                               

                                                <div class="form-group">

                                                    <label class="col-sm-5 control-label">Vilsa Api key<small class="req"> *</small></label>

                                                    <div class="col-sm-7">

                                                        <input type="text" class="form-control" name="vilsa_api_id"  value="<?php echo $vilsasms_result->api_id; ?>">

                                                        <span class=" text text-danger vilsa_api_id_error"></span>

                                                    </div>

                                                </div>

                                                <div class="form-group">

                                                    <label class="col-sm-5 control-label">Whatsapp App Key</label>

                                                    <div class="col-sm-7">

                                                        <input type="text" class="form-control" name="wa_instance_id" value="<?php echo $vilsasms_result->wa_instance_id; ?>">

                                                        <span class=" text text-danger vilsa_api_id_error"></span>

                                                    </div>

                                                </div>
                                                <div class="form-group">

                                                    <label class="col-sm-5 control-label">Whatsapp Auth Key</label>

                                                    <div class="col-sm-7">

                                                        <input type="text" class="form-control" name="wa_access_token" value="<?php echo $vilsasms_result->wa_access_token; ?>">

                                                        <span class=" text text-danger vilsa_api_id_error"></span>

                                                    </div>

                                                </div>
                                                <div class="form-group">
    <label class="col-sm-5 control-label">Meta API URL</label>
    <div class="col-sm-7">
        <input type="text" class="form-control" name="meta_api_url"
               value="<?php echo $vilsasms_result->meta_api_url; ?>">
        <span class="text text-danger meta_api_url_error"></span>
    </div>
</div>


                                                <div class="form-group">

                                                    <label class="col-sm-5 control-label">Firebase Json Name</label>

                                                    <div class="col-sm-7">

                                                        <div class="form-group">
                                                            <div><input class="form-control" type='text' name='firebase_json' id="firebase_json" placeholder="demo.json" accept=".json" value="<?php echo $vilsasms_result->firebase_json; ?>" />
                                                            </div>
                                                            <span class="text-danger error_firebase_json"><?php echo form_error('firebase_json'); ?></span>
                                                        </div>

                                                    </div>

                                                </div>
                                              
                                                <div class="form-group">

                                                    <label class="col-sm-5 control-label"><?php echo $this->lang->line('status'); ?><small class="req"> *</small></label>

                                                    <div class="col-sm-7">



                                                        <select class="form-control" name="vilsa_status">

                                                            <?php

                                                            foreach ($statuslist as $s_key => $s_value) {

                                                                ?>

                                                                <option 

                                                                    value="<?php echo $s_key; ?>"

                                                                    <?php

                                                                    if ($vilsasms_result->is_active == $s_key) {

                                                                        echo "selected=selected";

                                                                    }

                                                                    ?>

                                                                    ><?php echo $s_value; ?></option>

                                                                    <?php

                                                                }

                                                                ?>

                                                        </select>

                                                        <span class=" text text-danger clickatell_api_id_error"></span>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-md-5 text text-center disblock">

                                                <a href="https://vilsasms.com/transactional-sms/" target="_blank"><img src="/uploads/school_content/admin_logo/1.png" height="68px;"><br><p>Click Here to Buy SMS</p></a>

                                            </div>

                                        </div>



                                    </div>



                                </div>

                                <!-- /.box-body -->



                                <div class="box-footer">

                                     <?php if($this->rbac->hasPrivilege('sms_setting','can_edit')){

                                        ?>

                                    <button type="submit" class="btn btn-primary col-md-offset-3"><?php echo $this->lang->line('save'); ?></button>&nbsp;&nbsp;<span class="clickatell_loader"></span>

                                <?php } ?>

                                </div>

                            </form>

                        </div>
                        
                    </div>
                    <!-- /.tab-content -->
                </div>
            </div>
        </div>  
    </section>
</div>
<div id="myModal" class="modal fade in" role="dialog" aria-hidden="true" >
    <div class="modal-dialog modal-dialog2">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Test SMS --r</h4>
            </div>
            <div class="modal-body pt0 pb0">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 paddlr">
                           <div class="">
                                       <form id="sendform" action="<?php echo base_url() ?>emailconfig/test_mail"   name="employeeform" class="form-horizontal form-label-left" method="post" accept-charset="utf-8"> 
                                        <div class="">
                                    
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="pwd">Mobile Number --r</label><small class="req"> *</small>  
                                            <input type="text" id="title" autocomplete="off" class="form-control" value="" name="mobile">
                                            <span id="name_add_error" class="text-danger"></span>
                                        </div>

                                    </div>
                                        </div>

                                </div><!--./row--> 
 <div class="box-footer">
                    <div class="pull-right paddA10">

                        <button type="submit" class="btn btn-info pull-right">Send --r</button>
                    </div>
                </div>
                            </form>  
                            </div>                     
                        </div><!--./col-md-12-->       

                    </div><!--./row--> 

                </div>
            </div>
        </div>
    </div>
</div>
<?php

function check_in_array($find, $array) {

    foreach ($array as $element) {
        if ($find == $element->type) {
            return $element;
        }
    }
    $object = new stdClass();
    $object->id = "";
    $object->type = "";
    $object->api_id = "";
    $object->username = "";
    $object->url = "";
    $object->name = "";
    $object->contact = "";
    $object->password = "";
    $object->authkey = "";
    $object->senderid = "";
    $object->is_active = "";
    return $object;
}
?>


<script type="text/javascript">
     function sms_test(){
        $('#myModal').modal('show');
    }

     $(document).ready(function (e) {
$("#sendform").on('submit', (function (e) {
e.preventDefault();
    $.ajax({
    url: '<?php echo base_url() ?>admin/mailsms/test_sms',
    type: "POST",
    data: new FormData(this),
    dataType: 'json',
    contentType: false,
    cache: false,
    processData: false,
    success: function (data) {
    if (data.status == "fail") {
    var message = "";
    $.each(data.error, function (index, value) {
    message += value;
    });
    errorMsg(message);
    } else {
    successMsg(data.message);
    window.location.reload(true);
    }
    },
    error: function () {}
    });
}));
});
    var img_path = "<?php echo base_url() . '/backend/images/loading.gif' ?>";
    $("#clickatell").submit(function (e) {
        $("[class$='_error']").html("");

        $(".clickatell_loader").html('<img src="' + img_path + '">');
        var url = $(this).attr('action'); // the script where you handle the form input.

        $.ajax({
            type: "POST",
            url: url,
            data: $("#clickatell").serialize(), // serializes the form's elements.
            success: function (data, textStatus, jqXHR)
            {
                if (data.st === 1) {
                    $.each(data.msg, function (key, value) {
                        $('.' + key + "_error").html(value);
                    });
                } else {
                    successMsg(data.msg);
                }
                $(".clickatell_loader").html("");

            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                $(".clickatell_loader").html("");
                //if fails      
            }
        });

        e.preventDefault(); // avoid to execute the actual submit of the form.
    });

    $("#twilio").submit(function (e) {
        $("[class$='_error']").html("");

        $(".twilio_loader").html('<img src="' + img_path + '">');
        var url = $(this).attr('action'); // the script where you handle the form input.

        $.ajax({
            type: "POST",
            dataType: 'JSON',
            url: url,
            data: $("#twilio").serialize(), // serializes the form's elements.
            success: function (data, textStatus, jqXHR)
            {
                if (data.st === 1) {
                    $.each(data.msg, function (key, value) {
                        $('.' + key + "_error").html(value);
                    });
                } else {
                    successMsg(data.msg);
                }
                $(".twilio_loader").html("");

            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                $(".twilio_loader").html("");
                //if fails      
            }
        });

        e.preventDefault(); // avoid to execute the actual submit of the form.
    });


    $("#custom").submit(function (e) {
        $("[class$='_error']").html("");

        $(".custom_loader").html('<img src="' + img_path + '">');
        var url = $(this).attr('action'); // the script where you handle the form input.

        $.ajax({
            type: "POST",
            dataType: 'JSON',
            url: url,
            data: $("#custom").serialize(), // serializes the form's elements.
            success: function (data, textStatus, jqXHR)
            {
                if (data.st === 1) {
                    $.each(data.msg, function (key, value) {
                        $('.' + key + "_error").html(value);
                    });
                } else {
                    successMsg(data.msg);
                }
                $(".custom_loader").html("");

            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                $(".custom_loader").html("");
                //if fails      
            }
        });

        e.preventDefault(); // avoid to execute the actual submit of the form.
    });

    $("#msg_nineone").submit(function (e) {
        $("[class$='_error']").html("");

        $(".msg_nineone_loader").html('<img src="' + img_path + '">');
        var url = $(this).attr('action'); // the script where you handle the form input.

        $.ajax({
            type: "POST",
            dataType: 'JSON',
            url: url,
            data: $("#msg_nineone").serialize(), // serializes the form's elements.
            success: function (data, textStatus, jqXHR)
            {
                if (data.st === 1) {
                    $.each(data.msg, function (key, value) {
                        $('.' + key + "_error").html(value);
                    });
                } else {
                    successMsg(data.msg);
                }
                $(".msg_nineone_loader").html("");

            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                $(".msg_nineone_loader").html("");
                //if fails      
            }
        });

        e.preventDefault(); // avoid to execute the actual submit of the form.
    });

    $("#smscountry").submit(function (e) {
        $("[class$='_error']").html("");

        $(".smscountry_loader").html('<img src="' + img_path + '">');
        var url = $(this).attr('action'); // the script where you handle the form input.

        $.ajax({
            type: "POST",
            dataType: 'JSON',
            url: url,
            data: $("#smscountry").serialize(), // serializes the form's elements.
            success: function (data, textStatus, jqXHR)
            {
                if (data.st === 1) {
                    $.each(data.msg, function (key, value) {
                        $('.' + key + "_error").html(value);
                    });
                } else {
                    successMsg(data.msg);
                }
                $(".smscountry_loader").html("");

            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                $(".msg_nineone_loader").html("");
                //if fails      
            }
        });

        e.preventDefault(); // avoid to execute the actual submit of the form.
    });


    $("#text_local").submit(function (e) {
        $("[class$='_error']").html("");
        $(".text_local_loader").html('<img src="' + img_path + '">');
        var url = $(this).attr('action'); // the script where you handle the form input.
        $.ajax({
            type: "POST",
            dataType: 'JSON',
            url: url,
            data: $("#text_local").serialize(), // serializes the form's elements.
            success: function (data, textStatus, jqXHR)
            {
                if (data.st === 1) {
                    $.each(data.msg, function (key, value) {
                        $('.' + key + "_error").html(value);
                    });
                } else {
                    successMsg(data.msg);
                }
                $(".text_local_loader").html("");

            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                $(".text_local_loader").html("");
                //if fails      
            }
        });

        e.preventDefault(); // avoid to execute the actual submit of the form.
    });


</script>



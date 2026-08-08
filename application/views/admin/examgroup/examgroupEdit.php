<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <?php
            if ($this->rbac->hasPrivilege('exam_group', 'can_edit')) {
                ?>
                <div class="col-md-4">
                    <!-- Horizontal Form -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('edit') . " " . $this->lang->line('exam') . " " . $this->lang->line('group') ?></h3>
                        </div><!-- /.box-header -->
                        <form id="form1" action="<?php echo site_url('admin/examgroup/edit/' . $examgroup->id) ?>"  id="examgroupform" name="examgroupform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                            <div class="box-body">
                                <?php if ($this->session->flashdata('msg')) { ?>
                                    <?php echo $this->session->flashdata('msg') ?>
                                <?php } ?>
                                <?php
                                if (isset($error_message)) {
                                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                }
                                ?>
                                <?php echo $this->customlib->getCSRF(); ?>

                                <input type="hidden" name="id" value="<?php echo set_value('id', $examgroup->id); ?>">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Class <?php echo $this->lang->line('name'); ?></label> <small class="req">*</small>
                                    <input id="name" name="name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('name', $examgroup->name); ?>" />
                                    <span class="text-danger"><?php echo form_error('name'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('exam') . " " . $this->lang->line('type') ?></label> <small class="req">*</small>
                                    <select id="name" name="exam_type" placeholder="" type="text" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($examType as $examType_key => $examType_value) {
                                            ?>
                                            <option value="<?php echo $examType_key; ?>"  <?php echo set_select('exam_type', $examType_key, (set_value('exam_type', $examgroup->exam_type) == $examType_key ) ? TRUE : FALSE ); ?>><?php echo $examType_value; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>

                                    <span class="text-danger"><?php echo form_error('exam_type'); ?></span>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">1st Subject Type Heading</label></label>
                                    <input type="text" class="form-control" name="subject_type_title_1" id="subject_type_title_1" value="<?php echo set_value('subject_type_title_1', $examgroup->subject_heading_1); ?>">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">2nd Subject Type Heading</label></label>
                                    <input type="text" class="form-control" name="subject_type_title_2" id="subject_type_title_2" value="<?php echo set_value('subject_type_title_2', $examgroup->subject_heading_2); ?>">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">3rd Subject Type Heading</label>
                                    <input type="text" class="form-control" name="subject_type_title_3" id="subject_type_title_3" value="<?php echo set_value('subject_type_title_3', $examgroup->subject_heading_3); ?>">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">4th Subject Type Heading</label>
                                    <input type="text" class="form-control" name="subject_type_title_4" id="subject_type_title_4" value="<?php echo set_value('subject_type_title_4', $examgroup->subject_heading_4); ?>">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">January Working Days</label>
                                    <input type="text" class="form-control" name="january_working_days" value="<?php echo set_value('description', $examgroup->description); ?>" >
                                    
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> February Working Days</label>

                                    <input type="text"  class="form-control" name="february_working_days"
                                     value="<?php echo set_value('february_working_days',$examgroup->february_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> March Working Days</label>

                                    <input type="text"  class="form-control" name="march_working_days"
                                     value="<?php echo set_value('march_working_days',$examgroup->march_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> April Working Days</label>

                                    <input type="text"  class="form-control" name="april_working_days"
                                     value="<?php echo set_value('april_working_days',$examgroup->april_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> May Working Days</label>

                                    <input type="text"  class="form-control" name="may_working_days"
                                     value="<?php echo set_value('may_working_days',$examgroup->may_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> June Working Days</label>

                                    <input type="text"  class="form-control" name="june_working_days"
                                     value="<?php echo set_value('june_working_days',$examgroup->june_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> July Working Days</label>

                                    <input type="text"  class="form-control" name="july_working_days"
                                     value="<?php echo set_value('july_working_days',$examgroup->july_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> August Working Days</label>

                                    <input type="text"  class="form-control" name="august_working_days"
                                     value="<?php echo set_value('august_working_days',$examgroup->august_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> September Working Days</label>

                                    <input type="text"  class="form-control" name="september_working_days"
                                     value="<?php echo set_value('september_working_days',$examgroup->september_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> October Working Days</label>

                                    <input type="text"  class="form-control" name="october_working_days"
                                     value="<?php echo set_value('october_working_days',$examgroup->october_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> November Working Days</label>

                                    <input type="text"  class="form-control" name="november_working_days"
                                     value="<?php echo set_value('november_working_days',$examgroup->november_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> December Working Days</label>

                                    <input type="text"  class="form-control" name="december_working_days"
                                     value="<?php echo set_value('december_working_days',$examgroup->december_working_days); ?>">
                                    <span class="text-danger"></span>
                                </div>

                                 <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('min').' '.$this->lang->line('passing').' '.$this->lang->line('percentage') ?></label> <small class="req">*</small></label>

                                    <input type="text"  class="form-control" name="min_passing_percentage" id="min_passing_percentage"
                                     value="<?php echo set_value('min_passing_percentage',$examgroup->min_passing_percentage); ?>">
                                    <span class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('class').' '.$this->lang->line('teacher').' '.$this->lang->line('signature') ?></label>
                                    <input id="signature" placeholder="" type="file" class="filestyle form-control" data-height="40"  name="signature"><span class="text-danger"><?php echo form_error('signature'); ?></span>
                                </div>
                                <div class="form-group">
                                    <img src="<?php echo base_url('uploads/marksheet/').$examgroup->class_teacher_signature; ?>" height="80px" width="250px">
                                </div>
                            </div><!-- /.box-body -->

                            <div class="box-footer">
                                <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                            </div>
                        </form>
                    </div>

                </div><!--/.col (right) -->
                <!-- left column -->
            <?php } ?>
            <div class="col-md-<?php
            if ($this->rbac->hasPrivilege('exam_group', 'can_edit')) {
                echo "8";
            } else {
                echo "12";
            }
            ?>">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('exam') . " " . $this->lang->line('group') . " " . $this->lang->line('list'); ?></h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo $this->lang->line('expense_list'); ?></div>
                            <table class="table table-hover table-striped table-bordered example">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('name'); ?></th>
                                        <th><?php echo $this->lang->line('no_of_exams') ?></th>
                                        <th><?php echo $this->lang->line('exam') . " " . $this->lang->line('type'); ?></th>
                                        <th>Working Days</th>
                                        <th>Passing %</th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (empty($examgrouplist)) {
                                        
                                    } else {
                                        foreach ($examgrouplist as $examgroup) {
                                            ?>
                                            <tr>
                                                <td class="mailbox-name">
                                                    <a href="#" data-toggle="popover" class="detail_popover"><?php echo $examgroup->name; ?></a>

                                                    <div class="fee_detail_popover" style="display: none">
                                                        <?php
                                                        if ($examgroup->description == "") {
                                                            ?>
                                                            <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                            <?php
                                                        } else {
                                                            ?>
                                                            <p class="text text-info"><?php echo $examgroup->description; ?></p>
                                                            <?php
                                                        }
                                                        ?>
                                                    </div>

                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $examgroup->counter; ?>

                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $examType[$examgroup->exam_type]; ?>

                                                </td>

                                                  <!-- <td class="mailbox-name">
                                                    <?php echo $examgroup->description; ?> Days

                                                </td> -->
<!-- added on 10/12/25 -->
                                                <td class="mailbox-name">
    <?php echo $examgroup->total_working_days; ?> Days
</td>
<!-- //end -->
  													  <td class="mailbox-name">
                                                    <?php echo $examgroup->min_passing_percentage; ?>%

                                                </td>

                                                <td class="mailbox-date pull-right">

                                                    <?php if ($this->rbac->hasPrivilege('exam', 'can_view')) { ?>
                                                        <a href="<?php echo base_url(); ?>admin/examgroup/addexam/<?php echo $examgroup->id ?>"
                                                           class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('add') . " " . $this->lang->line('exam') ?>">
                                                              <i class="fa fa-plus"> Add/View Exam</i>
                                                        </a>
                                                        <?php
                                                    }
                                                    ?>
                                                    <?php
                                        if ($this->rbac->hasPrivilege('exam_subject', 'can_view')) {
                                            ?>
                                                <button class="btn btn-default btn-xs" id="subjectModalButton" data-toggle="tooltip"   data-group_id="<?php echo $examgroup->id ?>"  title="<?php echo $this->lang->line('exam') . " " . $this->lang->line('subjects') ?>"><i class="fa fa-book" aria-hidden="true"> Subjects</i></button>
                                            <?php
                                                }
                                            ?>  

                                                     <?php
                                                     if ($this->rbac->hasPrivilege('exam_assign_view_student', 'can_view')) {
                                    ?>
                                    <button type="button" data-toggle="tooltip"
                                            title = "<?php echo $this->lang->line('assign / view'); ?>" class="btn btn-default btn-xs assignStudent"  id="load" data-groupid="<?php echo $examgroup->id; ?>" data-examid="<?php //echo $exam_value->id; ?>" ><i class="fa fa-tag"> Assign Student</i></button>
                                            <?php
                                        } ?>

                                                <?php

                                                    if ($this->rbac->hasPrivilege('exam_group', 'can_edit')) {
                                                        ?>
                                                        <a data-placement="left" href="<?php echo site_url('admin/examgroup/edit/' . $examgroup->id); ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                            <i class="fa fa-pencil"> Edit</i>
                                                        </a>
                                                        <?php
                                                    }
                                                    if ($this->rbac->hasPrivilege('exam_group', 'can_delete')) {
                                                        ?>
                                                        <a data-placement="left" href="<?php echo site_url('admin/examgroup/delete/' . $examgroup->id); ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                            <i class="fa fa-remove"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>

                                </tbody>
                            </table><!-- /.table -->



                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->
                </div>
            </div><!--/.col (left) -->

        </div>

    </section><!-- /.content -->
</div><!-- /.content-wrapper -->
<div id="allotStudentModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xl">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"> <?php echo $this->lang->line('exam') . " " . $this->lang->line('students') ?></h4>
            </div>
            <div class="modal-body">
                <form role="form" id="allotStudentForm" action="<?php echo site_url('admin/examgroup/examstudent') ?>" method="post" >
                    <input type="hidden" name="exam_id" value="0" class="exam_group_class_batch_exam_id">
                    <input type="hidden" name="group_id" value="" id="group_id">
                    <div class="row">
                        <div class="col-sm-6">
                                <div class="form-group">
                            <label><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                            <select autofocus="" id="class_id" name="class_id" class="form-control" >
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
        }
        ?>
                            </select>
                            <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                        </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                <select  id="section_id" name="section_id" class="form-control" >
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                        </div>
                    </div>
                </form>
                <div class="studentAllotForm">

                </div>
            </div>
        </div>
    </div>
</div>
<div id="addSubject" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xl">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('add') . " " . $this->lang->line('subjects') ?></h4>
            </div>
            <div class="modal-body subject-body">
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
     $('#allotStudentModal').on('hidden.bs.modal', function () {
        $('form#allotStudentForm').find('select#class_id').prop("selectedIndex", 0);
        $('form#allotStudentForm').find('select#section_id').find('option:not(:first)').remove();
        $('#allotStudentModal').find('div.studentAllotForm').html("");
        $("span[id$='_error']").html("");
    });

     $(document).on('submit', 'form#allot_exam_student', function (e) {

        e.preventDefault(); // avoid to execute the actual submit of the form.
        var form = $(this);
        var $this = form.find("button[type=submit]:focus");
        var url = form.attr('action');
        $.ajax({
            url: url,
            type: "POST",
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function () {
                $this.button('loading');
            },
            success: function (res)
            {
                if (res.status == 1) {
                    successMsg(res.message);
                    $('#allotStudentModal').modal('hide');

                } else {
                    errorMsg(res.message);
                }

                $this.button('reset');
            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");
                $this.button('reset');
            },
            complete: function () {
                $this.button('reset');
            }

        });
    }
    );
     $(document).on('change', '#class_id', function (e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        var selector = $(this).closest("div.modal-body").find('#section_id');

        getSectionByClass(class_id, section_id, selector);
    });

    function getSectionByClass(class_id, section_id, selector) {
        if (class_id != "") {
            selector.html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                beforeSend: function () {
                    selector.addClass('dropdownloading');
                },
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    selector.append(div_data);
                },
                complete: function () {
                    selector.removeClass('dropdownloading');
                }
            });
        }
    }
    $(document).ready(function () {
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';


        $('.detail_popover').popover({
            placement: 'right',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });
    });

      $(document).ready(function () {
        $('#examconnectModal,#subjectmarkModal,#allotStudentModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });

        $('.date').datepicker({
            format: date_format,
            autoclose: true
        });

        $('.datetime').datetimepicker();
        $('#examModalButton').click(function () {
            $('#examModal').modal({
                backdrop: 'static',
                keyboard: false
            });
        });

        $('#examModal').on('hidden.bs.modal', function () {
            reset_exm_form();
            $("span[id$='_error']").html("");
        });


        function reset_exm_form() {
            var current_session = $('#current_session').val();
            console.log(current_session);
            $('#formadd')[0].reset();
            $("#class_id").prop("selectedIndex", 0);
            $("#section_id,#batch_id").find('option:not(:first)').remove();
            $("#formadd input[name=exam_id]").val(0);
            $('#session_id').val(current_session);

        }
        $(document).on('click', '.editexamModalButton', function (e) {

            reset_exm_form();
            var exam_id = $(this).data('exam_id');
            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getExamByID",
                data: {'exam_id': exam_id},
                dataType: "json",
                beforeSend: function () {
                    $('#formadd')[0].reset();
                },
                success: function (data) {
                    $("#formadd select[name=session_id] [value=" + data.exam.session_id + "]").attr('selected', 'true');
                    $("#formadd input[name=exam]").val(data.exam.exam);
                    $("#formadd input[name=date_from]").val(data.exam.date_from);
                    $("#formadd input[name=exam_id]").val(data.exam.id);
                    $("#formadd input[name=date_to]").val(data.exam.date_to);
                    $("#formadd input[name=add_to_result]").val(data.exam.add_to_result);
                    $("#formadd input[name=get_marks]").val(data.exam.get_marks);
                    $("#formadd input[name=practical_marks]").val(data.exam.practical_marks);
                    $("#formadd input[name=project_marks]").val(data.exam.project_marks);
                    $("#formadd input[name=syllabus]").val(data.exam.syllabus);
                    $("#formadd select[name=class_id] [value=" + data.exam.class_id + "]").attr('selected', 'true');
                    $("#formadd textarea[name=description]").val(data.exam.description);

                    if (data.exam.is_active == 1) {

                        $("#formadd input[name=is_active]").prop('checked', true);
                    }
                    if (data.exam.is_publish == 1) {

                        $("#formadd input[name=is_publish]").prop('checked', true);
                    }

                    getSectionByClass(data.exam.class_id, data.exam.class_section_id);
                    getBatchByClassSection(data.exam.class_section_id, data.exam.batch_id);
                    $('#examModal').modal('show');
                },
                complete: function () {

                }
            });
        });

       
      
        function getBatchByClassSection(section_id, batch_id) {
            if (section_id != "") {
                $('#batch_id').html("");
                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';

                $.ajax({
                    type: "POST",
                    url: base_url + "admin/batchsubject/getBatchByClassSection",
                    data: {'class_section_id': section_id},
                    dataType: "JSON",
                    beforeSend: function () {
                        $('#batch_id').addClass('dropdownloading');
                    },
                    success: function (data) {
                        $.each(data, function (i, obj)
                        {
                            var sel = "";
                            if (batch_id == obj.batch_id) {
                                sel = "selected";
                            }
                            div_data += "<option value=" + obj.id + " " + sel + ">" + obj.batch_name + "</option>";
                        });
                        $('#batch_id').append(div_data);
                    },
                    complete: function () {
                        $('#batch_id').removeClass('dropdownloading');
                    }
                });
            }
        }
    });

 $(document).on('click', '.assignStudent', function () {
        var examid = $(this).data('examid');
    var gid = $(this).data('groupid');
        $('.exam_group_class_batch_exam_id').val(examid);
    $("#group_id").val(gid);
        $('#allotStudentModal').modal('show');
    });

  $("form#allotStudentForm").on('submit', (function (e) {
        e.preventDefault(); // avoid to execute the actual submit of the form.
        var form = $(this);
        var $this = form.find("button[type=submit]:focus");
        var url = form.attr('action');
        $.ajax({
            url: url,
            type: "POST",
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function () {
                $this.button('loading');
            },
            success: function (res)
            {                

            if (res.status == 1) {
            $('.studentAllotForm').html(res.page);         


            } else {
        var message = "";
            $.each(res.error, function (index, value) {

            message += value;

            });
         errorMsg(message);
           

            }

            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");
                $this.button('reset');
            },
            complete: function () {
                $this.button('reset');
            }

        });
    }
    ));

</script>
<script>
    $(document).on('click', '.add', function () {

        var html = '';
        html += '<tr>';
        html += '<td class="text-center" style="vertical-align: middle; cursor: pointer;"><span class="text text-danger remove fa fa-times mt5"></span></td>';
        html += '<td width="150"><select name="subject_' + x + '" class="form-control item_unit tddm200">' + batch_subjects + '</select></td>';

        html += '<td class=""><select class="form-control item_unit tddm200" name="add_to_result_'+ x +'"> <option value="">select</option> <option  value="1">Yes</option><option  value="0">No</option></select></td>';

        var exam_group_id = $("#group_id_for_exam").val();

          $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getexam_ajax",
                data: {'exam_group_id': exam_group_id,'x':x},
                success: function (data) {
                   html += data;
                    var tmp_row = $('#item_table').append(html);
                }
            });
        

       



      
        x++;
    });

    $(document).on('click', '.remove', function () {
        $(this).closest('tr').remove();
    });

    $('#insert_form').on('submit', function (event) {
        event.preventDefault();
        var error = '';
        $('.item_name').each(function () {
            var count = 1;
            if ($(this).val() == '')
            {
                error += "<p>Enter Item Name at " + count + " Row</p>";
                return false;
            }
            count = count + 1;
        });

        $('.item_quantity').each(function () {
            var count = 1;
            if ($(this).val() == '')
            {
                error += "<p>Enter Item Quantity at " + count + " Row</p>";
                return false;
            }
            count = count + 1;
        });

        $('.item_unit').each(function () {
            var count = 1;
            if ($(this).val() == '')
            {
                error += "<p>Select Unit at " + count + " Row</p>";
                return false;
            }
            count = count + 1;
        });
        var form_data = $(this).serialize();
        if (error == '')
        {
            $.ajax({
                url: "insert.php",
                method: "POST",
                data: form_data,
                success: function (data)
                {
                    if (data == 'ok')
                    {
                        $('#item_table').find("tr:gt(0)").remove();
                        $('#error').html('<div class="alert alert-success">Item Details Saved</div>');
                    }
                }
            });
        } else
        {
            $('#error').html('<div class="alert alert-danger">' + error + '</div>');
        }
    });

     $(document).on('click', '#subjectModalButton', function (e) {
            batch_subjects = "";
            x = 1;
            $('.subject-body').html('');
            var exam_group_id = $(this).data('group_id');

            $('#addSubject').modal({
                backdrop: 'static',
                keyboard: false
            });
            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getexamSubjects_for_all",
                data: {'exam_group_id': exam_group_id,},
                dataType: "json",
                beforeSend: function () {
                    $('.subject-body').html();
                },
                success: function (data) {
                    var s = data.subject_page;
                    $('.subject-body').html("").html(s);

                    var tmp_row = $('#item_table');

                    batch_subjects = data.batch_subject_dropdown;
                    if (data.exam_subjects_count > 0) {
                        x = data.exam_subjects_count + 1;
                    }

                },
                complete: function () {

                }
            });
        });


     
</script>
<script type="text/javascript">
    $(document).on('click', '.select_all', function (e) {

        $('input:checkbox').not(this).prop('checked', this.checked);
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';


        $('.detail_popover').popover({
            placement: 'right',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });
    });
</script>
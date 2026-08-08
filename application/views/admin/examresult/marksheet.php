
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?> 
            <small><?php echo $this->lang->line('student_fee1'); ?></small>  
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> Exam Wise Marksheet</h3>
                    </div>
                    <div class="box-body">

                        <form role="form" action="<?php echo site_url('admin/examresult/marksheet') ?>" method="post" class="row">

                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="col-sm-6 col-lg-4 col-md-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('exam') . " " . $this->lang->line('group'); ?></label><small class="req"> *</small>
                                    <select autofocus="" id="exam_group_id" name="exam_group_id" class="form-control select2" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($examgrouplist as $ex_group_key => $ex_group_value) {
                                            ?>
                                            <option value="<?php echo $ex_group_value->id ?>" <?php
                                            if (set_value('exam_group_id') == $ex_group_value->id) {
                                                echo "selected=selected";
                                            }
                                            ?>><?php echo $ex_group_value->name; ?></option>
                                                    <?php
                                                }
                                                ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('exam_group_id'); ?></span>
                                </div>  
                            </div><!--./col-md-3-->
                            
                            <div class="col-sm-6 col-lg-4 col-md-4">
                                <div class="form-group">   
                                    <label><?php echo $this->lang->line('exam'); ?></label><small class="req"> *</small>
                                    <select  id="exam_id" name="exam_id" class="form-control select2" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                </div>  
                            </div>

                            <!--./col-md-3-->
                          

                            <div class="col-sm-6 col-lg-4 col-md-4">

                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('marksheet') . " " . $this->lang->line('template') ?></label><small class="req"> *</small>
                                    <select  id="marksheet" name="marksheet" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($marksheetlist as $marksheet) {
                                            ?>
                                            <option value="<?php echo $marksheet->id ?>" <?php
                                            if (set_value('marksheet') == $marksheet->id) {
                                                echo "selected=selected";
                                            }
                                            ?>><?php echo $marksheet->template; ?></option>
                                                    <?php
                                                }
                                                ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('marksheet'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </form>

                    </div>

                    <?php if (isset($studentList)) { ?>

                        <form method="post" target=_blank action="<?php echo base_url('admin/examresult/printmarksheet') ?>" id="printMarksheet">
                            
                            <div class="box-header ptbnull"></div>  
                            <div class="box-header ptbnull">
                                <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('list'); ?></h3>
                                <button  class="btn btn-info btn-sm printSelected pull-right" type="submit" name="generate" title="generate multiple certificate"><?php echo $this->lang->line('generate'); ?></button>
                            </div>
                            <div class="box-body">

                                <!-- <input type="hidden" name="marksheet_template" value="<?php //echo $marksheet_template; ?>"> -->
                                <input type="hidden" name="marksheet_template" value="<?php echo $marksheet_template; ?>">
                                <input type="hidden" name="post_exam_id" value="<?php echo $exam_id; ?>">
                                <input type="hidden" name="exam_group_id_id" value="<?php echo $exam_group_id; ?>">
                                <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                                <input type="hidden" name="total_stud" value="<?php echo count( $studentList ); ?>">
                                <input type="hidden" name="session_id"  value="<?php echo $session_id; ?>">
                                
                                <div class="tab-pane active table-responsive no-padding" id="tab_1">
                                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="select_all" /></th>
                                                <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                <th><?php echo $this->lang->line('student_name'); ?></th>
                                                <th><?php echo $this->lang->line('father_name'); ?></th>
                                                <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                                <th><?php echo $this->lang->line('gender'); ?></th>
                                                <th><?php echo $this->lang->line('category'); ?></th>
                                                <th class=""><?php echo $this->lang->line('mobile_no'); ?></th>
                                                <th class="">Generated Date</th>
                                                <th class="">Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (empty($studentList)) {
                                                ?>

                                                <?php
                                            } else {
                                                $count = 1;
                                                foreach ($studentList as $student_key => $student_value) { ?>
                                                    <tr>
                                                        <td class="text-center"><input type="checkbox" class="checkbox center-block"  name="exam_group_class_batch_exam_student_id[]" data-student_id="<?php echo $student_value->student_id; ?>" value="<?php echo $student_value->student_id; ?>">

                                                        </td>
                                                        <td><?php echo $student_value->admission_no; ?></td>
                                                        <td>
                                                            <a href="<?php echo base_url(); ?>student/view/<?php echo $student_value->student_id; ?>"><?php echo $this->customlib->getFullName($student_value->firstname,$student_value->middlename,$student_value->lastname,$sch_setting->middlename,$sch_setting->lastname); ?>
                                                            </a>
                                                        </td>

                                                        <td><?php echo $student_value->father_name; ?></td>
                                                        <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student_value->dob)); ?></td>
                                                        <td><?php echo $student_value->gender; ?></td>
                                                        <td><?php echo $student_value->category; ?></td>
                                                        <td><?php echo $student_value->mobileno; ?></td>
                                                        <td><?php echo $student_value->published_date; ?></td>
                                                        <td>
                                                            <button type="button" data-placement="left" data-student-id="<?php echo $student_value->student_id; ?>" class="btn btn-default btn-xs add-remark" id="add-remark-<?php echo $student_value->student_id; ?>" data-toggle="tooltip" title="" data-original-title="Add" autocomplete="off">
                                                                Add Remark
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <div class="modal fade" id="addRemarkModal-<?php echo $student_value->student_id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <button type="button" class="close modal-close-btn-<?php echo $student_value->student_id; ?>" aria-label="Close">
                                                                      <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                    <h4 class="modal-title" id="addRemarkModalLabel">Add Remarks</h4>
                                                                </div>
                                                                <div class="modal-body">

                                                                    <!-- content goes here -->
                                                                    <form id="addRemarkForm-<?php echo $student_value->student_id; ?>">

                                                                        <input type="hidden" name="student_id_<?php echo $student_value->student_id; ?>" value="0" id="student_id-<?php echo $student_value->student_id; ?>">

                                                                        <div class="form-group">
                                                                            <label for="exampleInputEmail1">Class Teacher Remarks</label>
                                                                            <textarea rows="5" class="form-control" id="student_remark_<?php echo $student_value->student_id; ?>" name="student_remark_<?php echo $student_value->student_id; ?>"><?php echo $student_value->class_teacher_remarks; ?></textarea>

                                                                            <span class="text-danger" id="library_card_no_error"></span>
                                                                        </div>
                                                                        <button type="button" onclick="saveRemarkForm('<?php echo $student_value->student_id; ?>');" class="btn btn-primary btn-sm add-member" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait..">
                                                                            <?php echo $this->lang->line('save'); ?>
                                                                        </button>
                                                                    
                                                                    </form>
                                                                    
                                                                    <div id="addRemarkResponse-<?php echo $student_value->student_id; ?>" style="margin-top:5px;"></div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <script type="text/javascript">
                                                        $("#add-remark-<?php echo $student_value->student_id; ?>").click(function () {
                                                            var studentID = $(this).attr('data-student-id');
                                                            $('#student_id-<?php echo $student_value->student_id; ?>').val(studentID);
                                                            $('#addRemarkModal-<?php echo $student_value->student_id; ?>').modal('show');
                                                        });
                                                        $(".modal-close-btn-<?php echo $student_value->student_id; ?>").click(function(){
                                                            // code to close the modal
                                                            $("#addRemarkModal-<?php echo $student_value->student_id; ?>").modal('hide');
                                                        });

                                                    </script>
                                                    <?php
                                                    $count++;
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>                                                                           
                            </div>                                           

                        </form>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
</div>



<script type="text/javascript">

    function saveRemarkForm(studentID) {
        
        // Get form data
        //var formData = $('#addRemarkForm-'+studentID).serialize();
        var remark   = $("#student_remark_"+studentID).val();

        // Make a POST request using jQuery.ajax()
        $.ajax({
                type: 'POST',
                url: '<?php echo site_url('admin/examresult/add_remarks') ?>',
                data: {
                    "student_id":studentID,
                    "remark":remark,
                },
                success: function(data) {
                    
                    // Parse JSON string into a JavaScript object
                    var obj = JSON.parse(data);

                    if (obj.status==true) {

                        $('#addRemarkResponse-'+studentID).html('').html('<div class="alert alert-success">Student Remark added successfully.</div>');

                        setTimeout(function() {
                            $("#addRemarkModal-"+studentID).modal('hide');
                            $('#addRemarkResponse-'+studentID).html('');
                        }, 1000);


                        
                    }
                }
        });
    }

    $(document).ready(function () {
        $("#addRemarkModal").modal({
            show: false,
            backdrop: 'static'
        });

    });

    

    

    $(document).ready(function () {
        $('.select2').select2();

    });
    var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
    var class_id = '<?php echo set_value('class_id') ?>';
    var section_id = '<?php echo set_value('section_id') ?>';
    var session_id = '<?php echo set_value('session_id') ?>';
    var exam_group_id = '<?php echo set_value('exam_group_id') ?>';
    if(exam_group_id != ''){

        getExamByExamgroup(exam_group_id, 0);
    }
    
    getSectionByClass(class_id, section_id);
    $(document).on('change', '#exam_group_id', function (e) {
        $('#exam_id').html("");
        var exam_group_id = $(this).val();
        getExamByExamgroup(exam_group_id, 0);
    });

    $(document).on('change', '#class_id', function (e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        getSectionByClass(class_id, 0);
    });

    function getSectionByClass(class_id, section_id) {
        if (class_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';

            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                beforeSend: function () {
                    $('#section_id').addClass('dropdownloading');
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
                    $('#section_id').append(div_data);
                },
                complete: function () {
                    $('#section_id').removeClass('dropdownloading');
                }
            });
        }
    }

    function getExamByExamgroup(exam_group_id, exam_id) {

        if (exam_group_id != "") {
            $('#exam_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getExamByExamgroup",
                data: {'exam_group_id': exam_group_id},
                dataType: "json",
                beforeSend: function () {
                    $('#exam_id').addClass('dropdownloading');
                },
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (exam_id == obj.id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.id + " " + sel + ">" + obj.exam + "</option>";
                    });
                    $('#exam_id').append(div_data);
                },
                complete: function () {
                    
                    $('#exam_id').removeClass('dropdownloading');
                }
            });
        }
    }
</script>

<script type="text/javascript">
    
    $(document).on('click', '#select_all', function (e) {

        $('input:checkbox').not(this).prop('checked', this.checked);

        // Get all checkboxes with the class "checkbox"
        var checkboxes = document.querySelectorAll('.checkbox');

        // Initialize an array to store the checked values
        var checkedValues = [];

        // Iterate through each checkbox and check if it is checked
        checkboxes.forEach(function(checkbox) {
            
            if (checkbox.checked) {
                checkedValues.push(checkbox.value);
            }
        
        });

        //alert( checkedValues );
    
    });

</script>
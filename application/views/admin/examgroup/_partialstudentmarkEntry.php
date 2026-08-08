<?php if ($this->rbac->hasPrivilege('marks_import', 'can_view')) { ?>

<!--
<div class="row">   
    <div class="col-md-9"> 
        <form method="POST" enctype="multipart/form-data" id="fileUploadForm">

            <div class="input-group mb10">
                <input id="my-file-selector" data-height="34" class="dropify" type="file">
                <div class="input-group-btn">
                    <input type="submit" class="btn btn-primary" value="<?php echo $this->lang->line('submit') ?>" id="btnSubmit"/>
                </div>
            </div>
        </form>
    </div>  
    
    <div class="col-md-3"> 
        <a class="btn btn-primary pull-right" href="<?php echo site_url('admin/examgroup/exportformat') ?>" target="_blank"><i class="fa fa-download"></i> <?php echo $this->lang->line('export') . " " . $this->lang->line('sample'); ?></a>
    </div>
</div>    
-->

<?php } ?>


<form method="post" action="<?php echo site_url('admin/examgroup/entrymarks') ?>" id="assign_form1111">
    <input type="hidden" id="max_mark" value="<?php echo $subject_detail->max_marks; ?>">
    <?php
    if (isset($resultlist) && !empty($resultlist)) {


        ?>
        <div class="row">

            <div class="col-md-12">



                <input type="hidden" name="exam_group_class_batch_exam_subject_id" value="<?php echo $exam_group_class_batch_exam_subject_id; ?>">
                <div class="table-responsive">
<!-- //in table class i have added (table-bordered table-hover example_marks ) this for excel button's all 22-09 and at end added script -->
 <!-- // <table class="table table-striped"> original line -->
                    <table class="table table-striped table-bordered table-hover example_marks">
                        <thead>

                            <tr>
                                <th><?php echo $this->lang->line('admission_no'); ?></th>
                                <th><?php echo $this->lang->line('roll_no'); ?></th>
                                <th><?php echo $this->lang->line('student_name'); ?></th> 
                                <th>TH.<?php echo $this->lang->line('marks') ?></th>
                                <th>TH. Attendance</th>
                                <th>O.Marks</th>
                                <th>O. Attendance</th>
                                <th>P.Marks</th>
                                <th>P. Attendance</th>
                                <th>W.Marks</th>
                                <th>W. Attendance</th>
                                <th>PA.Marks</th>
                                <th>PA. Attendance</th>
                                <!-- <th><?php echo $this->lang->line('attendence'); ?></th> -->
                                <th>Is Available</th>
                                <th><?php echo $this->lang->line('note') ?></th>
                                <th><?php echo $this->lang->line('father_name'); ?></th>
                                <th><?php echo $this->lang->line('category'); ?></th>
                                <th><?php echo $this->lang->line('gender'); ?></th>
                                
                            </tr>
                        
                        </thead>
                        <tbody>
                            
                            <?php if (empty($resultlist)) { ?>
                                
                                <tr>
                                    <td colspan="7" class="text-danger text-center"><?php echo $this->lang->line('no_record_found'); ?></td>
                                </tr>
                            
                            <?php } else {

                                foreach ($resultlist as $student) { ?>

                                <tr class="std_adm_<?php echo $student['admission_no']; ?>">
                                    <input type="hidden" name="prev_id[<?php echo $student['exam_group_class_batch_exam_students_id'] ?>]" value="<?php echo $student['exam_group_exam_result_id'] ?>">
                                    <input type="hidden" name="exam_group_student_id[]" value="<?php echo $student['exam_group_class_batch_exam_students_id'] ?>">
                                <td><?php echo $student['admission_no']; ?></td>
                                <td><?php echo ($student['roll_no'] != 0) ? $student['roll_no'] : '-'; ?></td>
                                <td><?php echo $this->customlib->getFullName($student['firstname'],$student['middlename'],$student['lastname'],$sch_setting->middlename,$sch_setting->lastname);?></td>

                                <td> 
                                    <input type="text" class="marksssss form-control absent_value" name="exam_group_student_mark_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" value="<?php echo $student['exam_group_exam_result_get_marks']; ?>" step="any">
                                </td>
                                <td width="90px">
    <label class="checkbox-inline">
        <input type="checkbox" 
               name="exam_group_student_th_attendance_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" 
               value="absent"
               <?php echo ($student['exam_group_exam_result_get_marks_attendance'] === 'absent') ? 'checked' : ''; ?>>
        Absent
    </label>
</td>
                                <td> 
                                    <input type="text" class="form-control absent_value" name="exam_group_student_practical_marks_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" value="<?php echo $student['exam_group_exam_result_practical_marks']; ?>" step="any">
                                </td>
                                <td width="90px">
    <label class="checkbox-inline">
        <input type="checkbox" 
               name="exam_group_student_pr_attendance_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" 
               value="absent"
               <?php echo ($student['exam_group_exam_result_practical_marks_attendance'] === 'absent') ? 'checked' : ''; ?>>
        Absent
    </label>
</td>
                                <td> 
                                    <input type="text" class="form-control absent_value" name="exam_group_student_project_marks_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" value="<?php echo $student['exam_group_exam_result_project_marks']; ?>" step="any">
                                </td>
                                <td width="90px">
    <label class="checkbox-inline">
        <input type="checkbox" 
               name="exam_group_student_pro_attendance_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" 
               value="absent"
               <?php echo ($student['exam_group_exam_result_project_marks_attendance'] === 'absent') ? 'checked' : ''; ?>>
        Absent
    </label>
</td>
                                <td> 
                                    <input type="text" class="form-control absent_value" name="exam_group_student_written_marks_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" value="<?php echo $student['exam_group_exam_result_written_marks']; ?>" step="any">
                                </td>
                                <td width="90px">
    <label class="checkbox-inline">
        <input type="checkbox" 
               name="exam_group_student_wr_attendance_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" 
               value="absent"
               <?php echo ($student['exam_group_exam_result_written_marks_attendance'] === 'absent') ? 'checked' : ''; ?>>
        Absent
    </label>
</td>
                                <td> 
                                    <input type="text" class="form-control absent_value" name="exam_group_student_project_activity_marks_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" value="<?php echo $student['exam_group_exam_result_project_activity_marks']; ?>" step="any">
                                </td>
                                <td width="90px">
    <label class="checkbox-inline">
        <input type="checkbox" 
               name="exam_group_student_pa_attendance_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" 
               value="absent"
               <?php echo ($student['exam_group_exam_result_project_activity_marks_attendance'] === 'absent') ? 'checked' : ''; ?>>
        Absent
    </label>
</td>
                                <!-- <td>
                                    <div>

                                        <?php
                                        foreach ($attendence_exam as $attendence_key => $attendence_value) {
                                            $chk = ($student['exam_group_exam_result_attendance'] == $attendence_value) ? "checked='checked'" : "";
                                            ?>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="attendance_chk mark_absent" name="exam_group_student_attendance_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" value="<?php echo $attendence_value; ?>" <?php echo $chk; ?>>
                                                <?php echo $this->lang->line($attendence_value); ?></label>
                                            <?php
                                        }
                                        ?>

                                    </div>
                                </td> -->
                                <td>
                                    <div>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="exam_group_student_is_available_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" value="1" <?php if ($student['exam_group_exam_result_is_available']==1){ echo 'checked'; } ?>>
                                            NA
                                        </label>

                                    </div>
                                </td>
                                <td> 
                                    <input type="text" class="form-control note absent_value" name="exam_group_student_note_<?php echo $student['exam_group_class_batch_exam_students_id']; ?>" value="<?php echo $student['exam_group_exam_result_note']; ?>">
                                </td>
                                 <td><?php echo $student['father_name']; ?></td>
                                <td><?php echo $student['category']; ?></td>
                                <td><?php echo $student['gender']; ?></td>
                                
                                </tr>
                                <?php
                            }
                        }
                        ?>
                        </tbody></table>

                </div>
                

                <?php if ($this->rbac->hasPrivilege('exam_marks', 'can_edit')) { ?>
                    <button type="submit" class="allot-fees btn btn-primary btn-sm pull-right" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><?php echo $this->lang->line('save'); ?>
                    </button>
                    <!-- //adding excel button -->
                    <!-- <a href="<?php echo site_url('admin/examgroup/exportmarks/'.$exam_group_class_batch_exam_subject_id); ?>" 
   class="btn btn-success btn-sm pull-right" 
   style="margin-right: 10px;">Export to Excel</a> -->
   <!-- <a href="#" 
   class="btn btn-success btn-sm pull-right" 
   style="margin-right: 10px;">Export to Excel</a> -->
           <!-- //end -->

                <?php } ?>

                <br/>
                <br/>

            </div>
        </div>
        <?php
    } else {
        ?>

        <div class="alert alert-info">
            <?php echo $this->lang->line('no_record_found'); ?>
        </div>
        <?php
    }
    ?>
</form>

<!-- adding data for excel print all icons 22-09 added extra code check table name again chnaged on 24-09-->

<style>
/* Make buttons small and aligned */
.dt-buttons .dt-button {
    background-color: #28a745; /* green like Bootstrap success */
    color: #fff;
    border: none;
    border-radius: 5px;
    padding: 5px 12px;
    margin-right: 5px;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
}

/* Hover effect */
.dt-buttons .dt-button:hover {
    background-color: #218838; /* darker green */
    color: #fff;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.2);
}

/* Optional: make icon and text aligned */
.dt-button .fa {
    margin-right: 5px;
}

/* Adjust the container */
div.dataTables_wrapper div.dataTables_buttons {
    margin-bottom: 10px;
}
</style>

<script>
$('.example_marks').DataTable({
    dom: 'Bfrtip',
    paging: false,
    searching: false,
    ordering: false,
    buttons: [
        {
            extend: 'excelHtml5',
            text: '<i class="fa fa-file-excel-o"></i> Excel',
            title: 'Exam Marks',
            exportOptions: {
                columns: ':visible',
                format: {
                    body: function (data, row, column, node) {
                        var $input = $('input', node);
                        if ($input.length) return $input.val();

                        var $chk = $('input[type="checkbox"]', node);
                        if ($chk.length) return $chk.is(':checked') ? $chk.val() : '';

                        return data;
                    }
                }
            }
        },
        {
            extend: 'copyHtml5',
            text: '<i class="fa fa-copy"></i> Copy',
            title: 'Exam Marks',
            exportOptions: {
                columns: ':visible',
                format: {
                    body: function (data, row, column, node) {
                        var $input = $('input', node);
                        if ($input.length) return $input.val();

                        var $chk = $('input[type="checkbox"]', node);
                        if ($chk.length) return $chk.is(':checked') ? $chk.val() : '';

                        return data;
                    }
                }
            }
        },
        {
            extend: 'csvHtml5',
            text: '<i class="fa fa-file-text-o"></i> CSV',
            title: 'Exam Marks',
            exportOptions: {
                columns: ':visible',
                format: {
                    body: function (data, row, column, node) {
                        var $input = $('input', node);
                        if ($input.length) return $input.val();

                        var $chk = $('input[type="checkbox"]', node);
                        if ($chk.length) return $chk.is(':checked') ? $chk.val() : '';

                        return data;
                    }
                }
            }
        },
        {
            extend: 'pdfHtml5',
            text: '<i class="fa fa-file-pdf-o"></i> PDF',
            title: 'Exam Marks',
            orientation: 'landscape',
            pageSize: 'A4',
            exportOptions: {
                columns: ':visible',
                format: {
                    body: function (data, row, column, node) {
                        var $input = $('input', node);
                        if ($input.length) return $input.val();

                        var $chk = $('input[type="checkbox"]', node);
                        if ($chk.length) return $chk.is(':checked') ? $chk.val() : '';

                        return data;
                    }
                }
            }
        },
        {
            extend: 'print',
            text: '<i class="fa fa-print"></i> Print',
            title: 'Exam Marks',
            exportOptions: {
                columns: ':visible',
                format: {
                    body: function (data, row, column, node) {
                        var $input = $('input', node);
                        if ($input.length) return $input.val();

                        var $chk = $('input[type="checkbox"]', node);
                        if ($chk.length) return $chk.is(':checked') ? $chk.val() : '';

                        return data;
                    }
                }
            }
        }
    ]
});


</script>
<!-- //end -->
 <!-- added on 21/11/25 -->
  <script>
$(document).ready(function(){

    let max_marks = parseFloat($("#max_mark").val());

    $(".absent_value").on("input", function(){
        let val = parseFloat($(this).val());

        if(val > max_marks){
           alert("Obtained marks cannot be more than max marks " + max_marks + "");
            $(this).val("");
        }
    });

});

</script>    
<!-- end -->
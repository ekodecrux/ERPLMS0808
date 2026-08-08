<!-- added on 02/01/26 -->
<?php
$session_id  = $this->setting_model->getCurrentSession();
$session_row = $this->db->get_where('sessions', ['id' => $session_id])->row();
$academic_year = (int) substr($session_row->session, 0, 4);
?>
<!-- end -->
<!-- Buttons to toggle forms -->
<div class="row">
    <div class="col-md-12">
        <button type="button" class="btn btn-primary" id="showForm1" style="background-color: green; border-color: green;">Manual</button>
        <button type="button" class="btn btn-primary" id="showForm2" style="background-color: #412780; border-color: #412780;">Auto</button>
    </div>
</div>

<!-- Form 1: Original Form -->
<div id="form1Container" style="display: block;">
    <form method="post" action="<?php echo site_url('admin/examgroup/entrystudents') ?>" id="allot_exam_student_form1">
        <input type="hidden" name="exam_group_class_batch_exam_id" value="<?php echo $exam_id; ?>">
        <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
        <input type="hidden" name="section_id" value="<?php echo $section_id; ?>">
        <input type="hidden" name="all_exam" value="true">
        <input type="hidden" name="form_type" value="form1">
        <?php if (isset($resultlist) && !empty($resultlist)) { ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive ptt10">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th width="60">
                                        <label class="checkbox-inline bolds">
                                            <input type="checkbox" class="select_all"/> 
                                            <?php echo $this->lang->line('all'); ?>
                                        </label>
                                    </th>
                                    <th>January Present Days</th>
                                    <th>February Present Days</th>
                                    <th>March Present Days</th>
                                    <th>April Present Days</th>
                                    <th>May Present Days</th>
                                    <th>June Present Days</th>
                                    <th>July Present Days</th>
                                    <th>August Present Days</th>
                                    <th>September Present Days</th>
                                    <th>October Present Days</th>
                                    <th>November Present Days</th>
                                    <th>December Present Days</th>
                                    <th><?php echo $this->lang->line('admission_no'); ?></th>
                                    <th><?php echo $this->lang->line('student_name'); ?></th> 
                                    <th><?php echo $this->lang->line('father_name'); ?></th>
                                    <?php if ($sch_setting->category) { ?>
                                        <th><?php echo $this->lang->line('category'); ?></th>
                                    <?php } ?>
                                    <th><?php echo $this->lang->line('gender'); ?></th>
                                </tr>
                                <?php
                                if (empty($resultlist)) { ?>
                                    <tr>
                                        <td colspan="7" class="text-danger text-center"><?php echo $this->lang->line('no_record_found'); ?></td>
                                    </tr>
                                <?php } else {
                                    $counter = 1; 
                                    foreach ($resultlist as $student) {
                                        $q = "SELECT * FROM student_session where id=".$student['student_session_id']; 
                                        $m = $this->db->query($q);
                                        $m1 = $m->row_array();
                                        ?>
                                        <tr>
                                            <td>
                                                <input type="hidden" name="all_students[]" value="<?php echo $student['student_session_id']; ?>">
                                                <input type="hidden" name="student_<?php echo $student['student_session_id']; ?>" value="<?php echo $student['id']; ?>">
                                                <input class="checkbox" type="checkbox" name="student_session_id[]" value="<?php echo $student['student_session_id']; ?>" <?php echo ($student['onlineexam_student_id'] != 0) ? "checked" : ""; ?> />
                                            </td>
                                            <td><input value="<?php echo $m1['present_days'] ?>" type="text" name="january_days_<?php echo $student['student_session_id'] ?>" class="form-control"></td>
                                            <td><input value="<?php echo $m1['february_days'] ?>" type="text" name="february_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="February" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['march_days'] ?>" type="text" name="march_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="March" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['april_days'] ?>" type="text" name="april_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="April" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['may_days'] ?>" type="text" name="may_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="May" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['june_days'] ?>" type="text" name="june_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="June" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['july_days'] ?>" type="text" name="july_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="July" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['august_days'] ?>" type="text" name="august_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="August" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['september_days'] ?>" type="text" name="september_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="September" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['october_days'] ?>" type="text" name="october_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="October" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['november_days'] ?>" type="text" name="november_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="November" style="margin-bottom:3px;"></td>
                                            <td><input value="<?php echo $m1['december_days'] ?>" type="text" name="december_days_<?php echo $student['student_session_id'] ?>" class="form-control" placeholder="December"></td>
                                            <td><?php echo $student['admission_no']; ?></td>
                                            <td><?php echo $this->customlib->getFullName($student['firstname'], $student['middlename'], $student['lastname'], $sch_setting->middlename, $sch_setting->lastname); ?></td>
                                            <td><?php echo $student['father_name']; ?></td>
                                            <?php if ($sch_setting->category) { ?>
                                                <td><?php echo $student['category']; ?></td>
                                            <?php } ?>
                                            <td><?php echo $student['gender']; ?></td>
                                        </tr>
                                        <?php
                                    }
                                } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($this->rbac->hasPrivilege('exam_assign_view_student', 'can_edit')) { ?>
                        <button type="submit" class="btn btn-primary btn-sm pull-right" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><?php echo $this->lang->line('save'); ?></button>
                    <?php } ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="alert alert-danger"><?php echo $this->lang->line('no_record_found'); ?></div>
        <?php } ?>
    </form>
</div>

<!-- Form 2: Attendance-Based Form -->
<div id="form2Container" style="display: none;">
    <form method="post" action="<?php echo site_url('admin/examgroup/entrystudents') ?>" id="allot_exam_student_form2">
        <input type="hidden" name="exam_group_class_batch_exam_id" value="<?php echo $exam_id; ?>">
        <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
        <input type="hidden" name="section_id" value="<?php echo $section_id; ?>">
        <input type="hidden" name="all_exam" value="true">
        <input type="hidden" name="form_type" value="form2">
        <?php if (isset($resultlist) && !empty($resultlist)) { ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive ptt10">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th width="60">
                                        <label class="checkbox-inline bolds">
                                            <input type="checkbox" class="select_all"/> 
                                            <?php echo $this->lang->line('all'); ?>
                                        </label>
                                    </th>
                                    <th>January Present Days</th>
                                    <th>February Present Days</th>
                                    <th>March Present Days</th>
                                    <th>April Present Days</th>
                                    <th>May Present Days</th>
                                    <th>June Present Days</th>
                                    <th>July Present Days</th>
                                    <th>August Present Days</th>
                                    <th>September Present Days</th>
                                    <th>October Present Days</th>
                                    <th>November Present Days</th>
                                    <th>December Present Days</th>
                                    <th><?php echo $this->lang->line('admission_no'); ?></th>
                                    <th><?php echo $this->lang->line('student_name'); ?></th> 
                                    <th><?php echo $this->lang->line('father_name'); ?></th>
                                    <?php if ($sch_setting->category) { ?>
                                        <th><?php echo $this->lang->line('category'); ?></th>
                                    <?php } ?>
                                    <th><?php echo $this->lang->line('gender'); ?></th>
                                </tr>
                                <?php
                                if (!empty($resultlist)) {
                                    foreach ($resultlist as $student) { ?>
                                        <tr>
                                            <td>
                                                <input type="hidden" name="all_students[]" value="<?php echo $student['student_session_id']; ?>">
                                                <input type="checkbox" name="student_session_id[]" value="<?php echo $student['student_session_id']; ?>" <?php echo ($student['onlineexam_student_id'] != 0) ? "checked" : ""; ?> />
                                            </td>
                                            <?php
                                            // for ($m = 1; $m <= 12; $m++) {
                                            //     //added $academic_year on 03/01/26
                                            //     $present_days = $this->stuattendence_model->count_attendance_obj($m, $academic_year, $student['student_session_id'], 1);
                                                //end
                                                ?>
                                                <!-- <td>
                                                    <input type="text" value="<?php echo $present_days; ?>" name="<?php echo strtolower(date('F', mktime(0,0,0,$m,1))).'_days_'.$student['student_session_id']; ?>" class="form-control" readonly>
                                                </td> -->
                                            <?php 
                                            // } 
                                            ?>
<!-- added on 12/01/26 -->
                                            <?php
for ($m = 1; $m <= 12; $m++) {

    // Academic session spans two calendar years
    if ($m >= 6) {
        // June–December → start year (2025)
        $year = $start_year;
    } else {
        // January–March → end year (2026)
        $year = $end_year;
    }

    $present_days = $this->stuattendence_model
        ->count_attendance_obj($m, $year, $student['student_session_id'], 1);
?>
    <td>
        <input type="text"
               value="<?php echo $present_days; ?>"
               name="<?php echo strtolower(date('F', mktime(0,0,0,$m,1))).'days'.$student['student_session_id']; ?>"
               class="form-control"
               readonly>
    </td>
<?php } ?>     <?php
$session_id  = $this->setting_model->getCurrentSession();
$session_row = $this->db->get_where('sessions', ['id' => $session_id])->row();

// Example: "2025-26"
list($start_year, $end_year) = explode('-', $session_row->session);
$start_year = (int) $start_year;          // 2025
$end_year   = (int) ('20' . $end_year);   // 26 → 2026
?>
<!-- end -->



                                            <td><?php echo $student['admission_no']; ?></td>
                                            <td><?php echo $this->customlib->getFullName($student['firstname'], $student['middlename'], $student['lastname'], $sch_setting->middlename, $sch_setting->lastname); ?></td>
                                            <td><?php echo $student['father_name']; ?></td>
                                            <?php if ($sch_setting->category) { ?>
                                                <td><?php echo $student['category']; ?></td>
                                            <?php } ?>
                                            <td><?php echo $student['gender']; ?></td>
                                        </tr>
                                    <?php }
                                } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($this->rbac->hasPrivilege('exam_assign_view_student', 'can_edit')) { ?>
                        <button type="submit" class="btn btn-primary btn-sm pull-right" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><?php echo $this->lang->line('save'); ?></button>
                    <?php } ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="alert alert-danger"><?php echo $this->lang->line('no_record_found'); ?></div>
        <?php } ?>
    </form>
</div>

<!-- JavaScript to toggle forms and handle form submission -->
<script>
document.getElementById('showForm1').addEventListener('click', function() {
    document.getElementById('form1Container').style.display = 'block';
    document.getElementById('form2Container').style.display = 'none';
    this.style.backgroundColor = 'green';
    this.style.borderColor = 'green';
    document.getElementById('showForm2').style.backgroundColor = '#412780';
    document.getElementById('showForm2').style.borderColor = '#412780';
});

document.getElementById('showForm2').addEventListener('click', function() {
    document.getElementById('form1Container').style.display = 'none';
    document.getElementById('form2Container').style.display = 'block';
    this.style.backgroundColor = 'green';
    this.style.borderColor = 'green';
    document.getElementById('showForm1').style.backgroundColor = '#412780';
    document.getElementById('showForm1').style.borderColor = '#412780';
});

// Handle select all checkbox
document.querySelectorAll('.select_all').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const form = this.closest('form');
        form.querySelectorAll('input[name="student_session_id[]"]').forEach(cb => {
            cb.checked = this.checked;
        });
    });
});

// Handle form submission with AJAX
document.getElementById('allot_exam_student_form1').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission
    if (confirm('Are you sure you want to SAVE THE MANUAL ATTENDANCE data?')) {
        submitForm(this);
    }
});

document.getElementById('allot_exam_student_form2').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission
    if (confirm('Are you sure you want to SAVE THE AUTO ATTENDANCE  data?')) {
        submitForm(this);
    }
});

function submitForm(form) {
    const formData = new FormData(form);
    const submitButton = form.querySelector('button[type="submit"]');
    const originalButtonText = submitButton.innerHTML;

    // Show loading state
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Please Wait..';

    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Restore button state
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;

        // Create a message container if it doesn't exist
        let messageContainer = form.querySelector('.form-message');
        if (!messageContainer) {
            messageContainer = document.createElement('div');
            messageContainer.className = 'form-message';
            form.prepend(messageContainer);
        }

        // Display the response message
        if (data.status == 1) {
            messageContainer.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
        } else {
            messageContainer.innerHTML = `<div class="alert alert-danger">${data.error || 'An error occurred'}</div>`;
        }

        // Optionally, remove the message after a few seconds
        setTimeout(() => {
            messageContainer.innerHTML = '';
        }, 5000);
    })
    .catch(error => {
        // Restore button state
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;

        // Display error message
        let messageContainer = form.querySelector('.form-message');
        if (!messageContainer) {
            messageContainer = document.createElement('div');
            messageContainer.className = 'form-message';
            form.prepend(messageContainer);
        }
        messageContainer.innerHTML = `<div class="alert alert-danger">An error occurred: ${error.message}</div>`;

        // Optionally, remove the message after a few seconds
        setTimeout(() => {
            messageContainer.innerHTML = '';
        }, 5000);
    });
}
</script>

<!-- Optional CSS for styling the message -->
<style>
.form-message {
    margin-bottom: 15px;
}
.alert {
    padding: 10px;
    border-radius: 4px;
}
.alert-success {
    background-color: #dff0d8;
    color: #3c763d;
    border: 1px solid #d6e9c6;
}
.alert-danger {
    background-color: #f2dede;
    color: #a94442;
    border: 1px solid #ebccd1;
}
</style>
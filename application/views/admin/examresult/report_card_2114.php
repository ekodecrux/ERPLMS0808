<?php
// [2026-07-14] New file: custom CBSE-style report card for school 2114
// (Sujatha School - Moinabad), built to match client-supplied "2114 marksheet.jpeg".
// Loaded from Examresult::print_final_marksheet() when $_SESSION['school_id'] == 2114.
$CI =& get_instance();
$CI->load->model('stuattendence_model');

function report2114_grade($percent, $grade_data_set) {

    if ($percent === null) {
        return '-';
    }

    foreach ($grade_data_set as $gr) {
        if ($percent >= $gr['mark_from'] && $percent <= $gr['mark_upto']) {
            return $gr['name'];
        }
    }

    return '-';
}

function report2114_subject_percent($db, $student_id, $subject_id, $exams) {

    $obtained = 0;
    $max = 0;

    foreach ($exams as $e) {

        $exam_student = $db->query("SELECT id FROM exam_group_class_batch_exam_students WHERE student_id = '$student_id' AND exam_group_class_batch_exam_id = '".$e['id']."'")->row_array();

        $exam_subject = $db->query("SELECT * FROM exam_group_class_batch_exam_subjects WHERE subject_id = '$subject_id' AND exam_group_class_batch_exams_id = '".$e['id']."'")->row_array();

        if (empty($exam_student) || empty($exam_subject)) {
            continue;
        }

        $result = $db->query("SELECT * FROM exam_group_exam_results WHERE exam_group_class_batch_exam_student_id = '".$exam_student['id']."' AND exam_group_class_batch_exam_subject_id = '".$exam_subject['id']."'")->row_array();

        if (!empty($result)) {
            $obtained += floatval($result['get_marks']) + floatval($result['practical_marks']) + floatval($result['project_marks']);
        }

        $max += floatval($exam_subject['max_marks']) + floatval($exam_subject['practical_marks']) + floatval($exam_subject['project_marks']) + floatval($exam_subject['written_marks']);
    }

    if ($max <= 0) {
        return null;
    }

    return ($obtained / $max) * 100;
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Report Card</title>
    <style type="text/css">
    @media print {
        .pagebreak {
            page-break-before: always;
        }
    }

    .background_img {
        background-image: url('<?php echo base_url('uploads/marksheet/'.$template->background_img); ?>');
    }

    table.grade-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 9pt;
    }

    table.grade-table th,
    table.grade-table td {
        border: 1px solid #333;
        padding: 3px 6px;
    }

    table.grade-table th.section-heading {
        background-color: #dbe9f7;
        text-align: center;
        font-size: 9.5pt;
    }

    table.grade-table th.col-heading {
        background-color: #eef4fb;
    }
    </style>
</head>

<body>

<?php if (empty($students)) { ?>

    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div>

<?php } else {

    foreach ($students as $key => $student_value) {
?>
    <style type="text/css">
    @page {
        margin: 10px 10px 10px 10px;
    }

    @media print {
        body {
            -webkit-print-color-adjust: exact;
        }
    }
    </style>

    <div style="width: 100%; margin: 0 auto; border:1px solid #011d66;"
        class="<?php if ($template->is_background_image == 1) { if (!empty($template->background_img)) { echo "background_img"; } } ?>">

        <table width="100%" style="padding-top:10px;">
            <tr>
                <td style="width:100px; text-align:center;">
                    <?php if ($template->left_logo) { ?>
                        <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>"
                            style="height:90px;width:90px;border:0px solid grey">
                    <?php } ?>
                </td>
                <td style="text-align:center;">
                    <h2 style="<?php if ($template->school_font_color != "") echo 'color:'.$template->school_font_color.' !important'; else echo 'color: #812b2a !important'; ?>;text-align:center;font-size:<?php echo $template->school_font_size; ?>px;margin-bottom:0;">
                        <?php if ($template->school_name != "") echo $template->school_name; ?>
                    </h2>
                    <?php if ($template->heading != "") { ?>
                    <p style="text-align:center;font-size:10pt;margin-top:2px;">
                        <?php echo $template->heading; ?>
                    </p>
                    <?php } ?>
                </td>
                <td style="width:100px; text-align:center;">
                    <?php if ($template->right_logo) { ?>
                        <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>"
                            style="height:90px;width:90px;border:0px solid grey">
                    <?php } ?>
                </td>
            </tr>
        </table>

        <table width="100%" style="margin-top:4px;">
            <tr>
                <td style="text-align:center; background-color:#001c66; padding:4px 0;">
                    <h3 style="color:#fff;text-align:center;margin:0;">
                        REPORT CARD FOR ACADEMIC SESSION:
                        <?php
                            $sess_q = $this->db->query("SELECT * FROM sessions WHERE id = '$session_id'")->row_array();
                            echo isset($sess_q['session']) ? $sess_q['session'] : '';
                        ?>
                        : <?php echo isset($examgroup['name']) ? strtoupper($examgroup['name']) : ''; ?>
                    </h3>
                </td>
            </tr>
        </table>

        <table width="100%" style="margin-top:8px;">
            <tr>
                <td style="padding-left:15px; vertical-align:top;">
                    <table>
                        <tr>
                            <td style="font-weight:bold;font-size:9pt;width:150px;">STUDENT'S NAME</td>
                            <td style="font-size:9pt;">: <?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname); ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:bold;font-size:9pt;">CLASS - SECTION</td>
                            <td style="font-size:9pt;">: <?php echo $class_name; if ($class_name != '' && $section_name != '') echo ' - '; echo $section_name; ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:bold;font-size:9pt;">ADMISSION NO</td>
                            <td style="font-size:9pt;">: <?php echo $student_value['admission_no']; ?></td>
                        </tr>
                    </table>
                </td>
                <td style="padding-left:15px; vertical-align:top;">
                    <table>
                        <tr>
                            <td style="font-weight:bold;font-size:9pt;width:150px;">FATHER'S NAME</td>
                            <td style="font-size:9pt;">: <?php echo $student_value['father_name']; ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:bold;font-size:9pt;">MOTHER'S NAME</td>
                            <td style="font-size:9pt;">: <?php echo $student_value['mother_name']; ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:bold;font-size:9pt;">DATE OF BIRTH</td>
                            <td style="font-size:9pt;">: <?php echo date($this->customlib->dateformat($student_value['dob'])); ?></td>
                        </tr>
                    </table>
                </td>
                <td style="width:90px; text-align:center; vertical-align:top;">
                    <?php if ($template->is_photo) { ?>
                        <img src="<?php echo base_url($student_value['image']); ?>"
                            style="height:80px;width:80px;border:1px solid grey">
                    <?php } ?>
                </td>
            </tr>
        </table>

        <?php
        // ---------- SCHOLASTIC AREAS ----------
        ?>
        <table class="grade-table" style="margin-top:8px;">
            <tr>
                <th class="section-heading" colspan="2">SCHOLASTIC AREAS</th>
            </tr>
            <tr>
                <th class="col-heading">SUBJECTS</th>
                <th class="col-heading" style="width:150px;text-align:center;">GRADE OBTAINED</th>
            </tr>
            <?php foreach ($subjects as $sub) {
                $percent = report2114_subject_percent($this->db, $student_value['id'], $sub['id'], $exams);
            ?>
            <tr>
                <td><?php echo strtoupper($sub['name']); ?></td>
                <td style="text-align:center;"><?php echo report2114_grade($percent, $grade_data_set); ?></td>
            </tr>
            <?php } ?>
        </table>

        <?php if (!empty($co_scholastic_subjects)) { ?>
        <table class="grade-table" style="margin-top:8px;">
            <tr>
                <th class="section-heading" colspan="2">CO-SCHOLASTIC AREA</th>
            </tr>
            <tr>
                <th class="col-heading">&nbsp;</th>
                <th class="col-heading" style="width:150px;text-align:center;">GRADE</th>
            </tr>
            <?php foreach ($co_scholastic_subjects as $sub) {
                $percent = report2114_subject_percent($this->db, $student_value['id'], $sub['id'], $exams);
            ?>
            <tr>
                <td><?php echo strtoupper($sub['name']); ?></td>
                <td style="text-align:center;"><?php echo report2114_grade($percent, $grade_data_set); ?></td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>

        <?php if (!empty($other_scholastic_subjects)) { ?>
        <table class="grade-table" style="margin-top:8px;">
            <tr>
                <th class="section-heading" colspan="2">OTHER SCHOLASTIC AREA</th>
            </tr>
            <tr>
                <th class="col-heading">&nbsp;</th>
                <th class="col-heading" style="width:150px;text-align:center;">GRADE</th>
            </tr>
            <?php foreach ($other_scholastic_subjects as $sub) {
                $percent = report2114_subject_percent($this->db, $student_value['id'], $sub['id'], $exams);
            ?>
            <tr>
                <td><?php echo strtoupper($sub['name']); ?></td>
                <td style="text-align:center;"><?php echo report2114_grade($percent, $grade_data_set); ?></td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>

        <?php
        // ---------- MONTH WISE ATTENDANCE ----------
        $student_id = $student_value['id'];
        $curr_session_id = $this->setting_model->getCurrentSession();

        $student_sess = $this->db->get_where('student_session', [
            'student_id' => $student_id,
            'session_id' => $curr_session_id
        ])->row_array();

        $student_session_id = isset($student_sess['id']) ? $student_sess['id'] : 0;

        $months = [
            '6'  => 'june_days',
            '7'  => 'july_days',
            '8'  => 'august_days',
            '9'  => 'september_days',
            '10' => 'october_days',
            '11' => 'november_days',
            '12' => 'december_days',
            '1'  => 'january_days',
            '2'  => 'february_days',
            '3'  => 'march_days',
            '4'  => 'april_days',
            '5'  => 'may_days',
        ];

        $working_days_map = [
            '6'  => $examgroup['june_working_days'],
            '7'  => $examgroup['july_working_days'],
            '8'  => $examgroup['august_working_days'],
            '9'  => $examgroup['september_working_days'],
            '10' => $examgroup['october_working_days'],
            '11' => $examgroup['november_working_days'],
            '12' => $examgroup['december_working_days'],
            '1'  => $examgroup['description'],
            '2'  => $examgroup['february_working_days'],
            '3'  => $examgroup['march_working_days'],
            '4'  => $examgroup['april_working_days'],
            '5'  => $examgroup['may_working_days'],
        ];

        $month_data = [];
        $total_present = 0;
        $total_working = 0;
        $current_year = date('Y');

        foreach ($months as $month_no => $col_name) {

            $present = 0;
            $working = 0;

            $year = ($month_no >= 6 && $month_no <= 12) ? $current_year - 1 : $current_year;

            if ($template->show_attendance_type == 0) {

                $present = isset($student_sess[$col_name]) ? $student_sess[$col_name] : 0;
                $working = isset($working_days_map[$month_no]) ? $working_days_map[$month_no] : 0;

            } elseif ($template->show_attendance_type == 1 && $student_session_id > 0) {

                $present = $CI->stuattendence_model->count_attendance_obj($month_no, $year, $student_session_id, 1);
                $holidays = $CI->stuattendence_model->count_attendance_obj($month_no, $year, $student_session_id, 5);
                $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month_no, $current_year);
                $working = $days_in_month - $holidays;
            }

            if ($working > 0 || $present > 0) {

                $month_data[$month_no] = [
                    'label'   => strtoupper(date('M', mktime(0, 0, 0, $month_no, 1))),
                    'present' => $present,
                    'working' => $working,
                ];

                $total_present += $present;
                $total_working += $working;
            }
        }

        if ($template->is_monthwise_attendance == 1 && !empty($month_data)) {
        ?>
        <table class="grade-table" style="margin-top:8px;text-align:center;">
            <tr>
                <th class="section-heading" colspan="<?php echo count($month_data) + 1; ?>">ATTENDANCE</th>
            </tr>
            <tr>
                <th class="col-heading">&nbsp;</th>
                <?php foreach ($month_data as $month) { ?>
                <th class="col-heading"><?php echo $month['label']; ?></th>
                <?php } ?>
            </tr>
            <tr>
                <td style="font-weight:bold;">PRESENT DAYS</td>
                <?php foreach ($month_data as $month) { ?>
                <td><?php echo $month['present']; ?></td>
                <?php } ?>
            </tr>
            <tr>
                <td style="font-weight:bold;">WORKING DAYS</td>
                <?php foreach ($month_data as $month) { ?>
                <td><?php echo $month['working']; ?></td>
                <?php } ?>
            </tr>
            <tr>
                <td style="font-weight:bold;">OVER ALL PRESENT %</td>
                <td colspan="<?php echo count($month_data); ?>">
                    <?php echo $total_working > 0 ? number_format(($total_present / $total_working) * 100, 2) : '0.00'; ?>
                </td>
            </tr>
        </table>
        <?php } ?>

        <?php
        // ---------- PHYSICAL EVALUATION ----------
        ?>
        <table class="grade-table" style="margin-top:8px;text-align:center;">
            <tr>
                <th class="section-heading" colspan="2">PHYSICAL EVALUATION</th>
            </tr>
            <tr>
                <th class="col-heading">Height (in cm)</th>
                <th class="col-heading">Weight (in kg)</th>
            </tr>
            <tr>
                <td><?php echo !empty($student_value['height']) ? $student_value['height'] : '-'; ?></td>
                <td><?php echo !empty($student_value['weight']) ? $student_value['weight'] : '-'; ?></td>
            </tr>
        </table>

        <?php
        // ---------- OVERALL REMARK ----------
        $ss_row = $this->db->get_where('student_session', [
            'student_id' => $student_value['id'],
            'session_id' => $session_id
        ])->row_array();
        ?>
        <table width="100%" style="margin-top:8px;font-size:9pt;">
            <tr>
                <td style="font-weight:bold;">OVERALL REMARK :</td>
                <td><?php echo isset($ss_row['class_teacher_remarks']) ? $ss_row['class_teacher_remarks'] : ''; ?></td>
            </tr>
            <tr>
                <td style="font-weight:bold;padding-top:6px;">RESULT :</td>
                <td style="padding-top:6px;">Passed / Promoted / with held</td>
            </tr>
        </table>

        <table width="100%" style="margin-top:25px;margin-bottom:15px;">
            <tr>
                <td style="font-weight:bold;font-size:9pt;width:33%;text-align:left;vertical-align:bottom;">
                    <?php if (!empty($examgroup['class_teacher_signature'])) { ?>
                        <img src="<?php echo base_url('uploads/marksheet/' . $examgroup['class_teacher_signature']); ?>" width="80" height="50">
                    <?php } ?>
                    <br><br>
                    CLASS TEACHER'S SIGNATURE
                </td>
                <td style="font-weight:bold;font-size:9pt;width:34%;text-align:center;vertical-align:bottom;">
                    <?php if (!empty($template->middle_sign)) { ?>
                        <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>" width="80" height="50">
                    <?php } ?>
                    <br><br>
                    PARENT'S SIGNATURE
                </td>
                <td style="font-weight:bold;font-size:9pt;width:33%;text-align:right;vertical-align:bottom;">
                    <?php if (!empty($template->right_sign)) { ?>
                        <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>" width="80" height="50">
                    <?php } ?>
                    <br><br>
                    PRINCIPAL'S SIGNATURE
                </td>
            </tr>
        </table>
    </div>

    <?php if ($key != array_key_last($students)) { ?>
    <div class="pagebreak"></div>
    <?php } ?>

<?php } } ?>

</body>

</html>

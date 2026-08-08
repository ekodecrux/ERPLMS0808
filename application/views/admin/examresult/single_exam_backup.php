
    if ($marksheet['exam_connection'] == 0) {
        if (!empty($marksheet['students'])) {
            foreach ($marksheet['students'] as $student_key => $student_value) {
                $result_status = 1;
                $absent_status = false;
                $percentage_total = 0;
                ?>
                <style type="text/css">
                    @page{padding: 0; margin:0;}
                    body{padding: 0; margin:0; font-family: arial; color: #000; font-size: 14px; line-height: normal;}
                    .tableone{}
                    .tableone td{border:1px solid #000; padding: 5px 0}
                    .denifittable th{border-top: 1px solid #999;}
                    .denifittable th,
                    .denifittable td {border-bottom: 1px solid #999;
                                      border-collapse: collapse;border-left: 1px solid #999;}
                    .denifittable tr th {padding: 10px 10px; font-weight: normal;}
                    .denifittable tr td {padding: 10px 10px; font-weight: bold;}
                    .tcmybg {
                        background:top center;
                        background-size: 100% 100%;
                        position: absolute;
                        top: 0;
                        left: 0;
                        bottom: 0;
                        z-index: 1;
                        width: 100%;height: 100%;
                    }
                    .tablemain{position: relative;z-index: 1;border:1px solid #000; padding: 5px;}
                </style>
                <div style="margin: 0 auto; padding: 10px 5px 5px;position: relative; z-index: 0;">
                    <?php
                    if ($template->background_img != "") {
                        ?> 
                        <img src="<?php echo base_url('uploads/marksheet/' . $template->background_img); ?>" class="tcmybg" width="100%" height="100%" />
                        <?php
                    }
                    ?>
                    <table cellpadding="0" cellspacing="0" width="100%"  class="tablemain">
                        <?php
                        if ($template->heading != "" || $template->title != "") {
                            ?>
                            <tr>
                                <td valign="top">
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <?php
                                        if ($template->heading != "") {
                                            ?>
                                            <tr>
                                                <td valign="top" style="font-size: 42px; font-weight: bold; text-align: center;"><?php echo $template->heading; ?></td>
                                            </tr>
                                            <?php 
                                        }
                                        if ($template->title != "") {
                                            ?>
                                            <tr>
                                                <td valign="top" style="font-size: 20px; font-weight: 900; text-align: center; text-transform: uppercase;"><?php echo $template->title; ?></td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        <tr>
                                            <td valign="top" height="5"></td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        <tr>
                            <td valign="top">
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td width="100" valign="top" align="center" style="padding-left: 20px;">
                                            <?php
                                            if ($template->left_logo) {
                                                ?>
                                                <img src="<?php echo base_url('uploads/marksheet/' . $template->left_logo); ?>" width="100" height="100">
                                                <?php
                                            }
                                            ?>
                                        </td>
                                        <td valign="top">
                                            <table cellpadding="0" cellspacing="0" width="100%">
                                                <tr>
                                                    <td valign="top" style="font-size: 20px; font-weight: bold; text-align: center; text-transform: uppercase;">
                                                        <?php echo $template->exam_name; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td valign="top" height="5"></td>
                                                </tr>
                                                <?php
                                                if ($template->exam_session) {
                                                    ?>
                                                    <tr>
                                                        <td valign="top" style="font-weight: bold; text-align: center; text-transform: uppercase;">
                                                            <?php echo $exam->session; ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>
                                            </table>
                                        </td>
                                        <td width="100" valign="top" align="right" style="padding-right: 20px;">
                                            <?php
                                            if ($template->right_logo) {
                                                ?>
                                                <img src="<?php echo base_url('uploads/marksheet/' . $template->right_logo); ?>" width="100" height="100">
                                                <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                        if ($template->is_admission_no || $template->is_roll_no || $template->is_photo) {
                            ?>
                            <tr>
                                <td valign="top">
                                    <table cellpadding="0" cellspacing="0" width="100%" class="">
                                        <tr>
                                            <td valign="top" height="10"></td>
                                        </tr>
                                        <tr>
                                            <td valign="top">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="denifittable">
                                                    <tr>
                                                        <?php
                                                        if ($template->is_admission_no) {
                                                            ?>
                                                            <th valign="top" style="text-align: center; text-transform: uppercase;">
                                                                <?php echo $this->lang->line('admission_no') ?>
                                                            </th>
                                                            <?php
                                                        }
                                                        if ($template->is_roll_no) {
                                                            ?>
                                                            <th valign="top" style="text-align: center; text-transform: uppercase; border-right:1px solid #999"><?php echo $this->lang->line('roll_no') ?></th>
                                                            <?php
                                                        }
                                                        ?>
                                                    </tr>
                                                    <tr>
                                                        <?php
                                                        if ($template->is_admission_no) {
                                                            ?>
                                                            <td valign="" style="text-transform: uppercase;text-align: center;"><?php echo $student_value['admission_no']; ?></td>
                                                            <?php
                                                        }
                                                        if ($template->is_roll_no) {
                                                            ?>
                                                            <td valign="" style="text-transform: uppercase;text-align: center;border-right:1px solid #999"><?php echo $student_value['exam_roll_no']; ?></td>
                                                            <?php
                                                        }
                                                        ?>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top" colspan="5" style="text-align: center; text-transform: uppercase; border:0">
                                                            <?php echo $this->lang->line('certificated_that') ?>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                            <?php
                                            if ($template->is_photo) {
                                                ?>
                                                <td valign="top" align="center"><?php if ($student_value['image'] != '') { ?><img src="<?php echo base_url() . $student_value['image']; ?>" width="100" height="100">
                                                    <?php } ?>
                                                </td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        <tr>
                            <td valign="top">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <?php
                                    if ($template->is_name) {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('name_prefix'); ?><span style="padding-left: 30px; font-weight: bold;"><?php echo $this->customlib->getFullName($student_value['firstname'],$student_value['middlename'],$student_value['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?></span></td>
                                        </tr>
                                        <?php
                                    }

                                    if ($template->is_father_name) {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('marksheet_father_name') ?><span style="padding-left: 30px; font-weight: bold;"><?php echo $student_value['father_name']; ?></span></td>
                                        </tr>
                                        <?php
                                    }

                                    if ($template->is_mother_name) {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('exam_mother_name'); ?><span style="padding-left: 30px; font-weight: bold;"><?php echo $student_value['mother_name']; ?></span></td>
                                        </tr>
                                        <?php
                                    }
                                    if ($template->is_class && $template->is_section) {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?><span style="padding-left: 30px; font-weight: bold;"><?php echo $student_value['class'] . " (" . $student_value['section'] . ")"; ?> </span></td>
                                        </tr>
                                        <?php
                                    } elseif ($template->is_class) {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?><span style="padding-left: 30px; font-weight: bold;"><?php echo $student_value['class_id']; ?> </span></td>
                                        </tr>
                                        <?php
                                    } elseif ($template->is_section) {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?><span style="padding-left: 30px; font-weight: bold;"><?php echo $student_value['section']; ?> </span></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if ($template->school_name != "") {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"> <?php echo $this->lang->line('school_name'); ?><span style="padding-left: 30px; font-weight: bold;"><?php echo $template->school_name; ?></span></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if ($template->exam_center != "") {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('exam') . " " . $this->lang->line('center') ?><span style="text-transform: uppercase; padding-top: 15px; font-weight: bold; padding-bottom: 20px; padding-left: 30px;"><?php echo $template->exam_center; ?></span></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if ($template->content != "") {
                                        ?>
                                        <tr>
                                            <td valign="top" style="text-transform: uppercase; padding-bottom: 15px; line-height: normal;"><?php echo $template->content ?></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td valign="top">
                                <?php
                                if (!empty($student_value['exam_result'])) {
                                    ?>
                                    <table cellpadding="0" cellspacing="0" width="100%" class="denifittable" style="text-align: center;">
                                        <thead>
                                            <tr>
                                                <th><?php echo $this->lang->line('subjects') ?></th>
                                                <?php
                                                if ($exam->exam_group_type != "gpa") {
                                                    ?>
                                                    <th valign="middle" rowspan="2"><?php echo $this->lang->line('max') . " " . $this->lang->line('marks') ?></th>
                                                    <th valign="middle" rowspan="2"><?php echo $this->lang->line('min') . " " . $this->lang->line('marks') ?></th>
                                                    <th valign="middle" rowspan="2"><?php echo $this->lang->line('marks') . " " . $this->lang->line('obtained') ?></th>
                                                    <?php
                                                } else if ($exam->exam_group_type == "gpa") {
                                                    ?>
                                                    <th valign="middle" rowspan="2"><?php echo $this->lang->line('grade') . " " . $this->lang->line('point'); ?></th>
                                                    <th valign="middle" rowspan="2"><?php echo $this->lang->line('credit') . " " . $this->lang->line('hours') ?></th>
                                                    <th valign="middle" rowspan="2"><?php echo $this->lang->line('quality') . " " . $this->lang->line('point') ?></th>
                                                    <?php
                                                }

                                                if ($exam->exam_group_type == "school_grade_system" || $exam->exam_group_type == "coll_grade_system") {
                                                    ?>
                                                    <th><?php echo $this->lang->line('grade'); ?></th>
                                                    <?php
                                                }
                                                ?>
                                                <th valign="top" style="text-align: left;border-right:1px solid #999"><?php echo $this->lang->line('note') ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total_max_marks = 0;
                                            $total_obtain_marks = 0;
                                            $total_points = 0;
                                            $total_hours = 0;
                                            $total_quality_point = 0;
                                            
                                            foreach ($student_value['exam_result'] as $exam_result_key => $exam_result_value) {
                                                $total_max_marks = $total_max_marks + $exam_result_value->max_marks;
                                                $total_obtain_marks = $total_obtain_marks + $exam_result_value->get_marks;
                                                ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $exam_result_value->name . "(" . $exam_result_value->code . ")"; ?>
                                                    </td>
                                                    <?php
                                                    if ($exam->exam_group_type != "gpa") {
                                                        ?>
                                                        <td>
                                                            <?php echo $exam_result_value->max_marks; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $exam_result_value->min_marks; ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            echo $exam_result_value->get_marks;
                                                            if ($exam_result_value->attendence == "absent") {
                                                                echo "&nbsp;" . $this->lang->line('exam_absent');
                                                                $absent_status = true;
                                                            }
                                                            if ($exam_result_value->get_marks < $exam_result_value->min_marks) {
                                                                $result_status = 0;
                                                            }
                                                            ?>
                                                        </td>
                                                        <?php
                                                    } else if ($exam->exam_group_type == "gpa") {
                                                        ?>
                                                        <td class="text-center">
                                                            <?php
                                                            $percentage_grade = ($exam_result_value->get_marks * 100) / $exam_result_value->max_marks;
                                                            $point = findGradePoints($exam_grades, $percentage_grade);

                                                            $total_points = $total_points + $point;
                                                            echo $point;
                                                            ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php
                                                            $total_hours = $total_hours + $exam_result_value->credit_hours;
                                                            echo ($exam_result_value->credit_hours);
                                                            ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php
                                                            echo ($exam_result_value->credit_hours * $point);
                                                            $total_quality_point = $total_quality_point + ($exam_result_value->credit_hours * $point);
                                                            ?>
                                                        </td>
                                                        <?php
                                                    }

                                                    if ($exam->exam_group_type == "school_grade_system" || $exam->exam_group_type == "coll_grade_system") {
                                                        ?>
                                                        <td style="border-right:0">
                                                            <?php
                                                            $percentage_grade = ($exam_result_value->get_marks * 100) / $exam_result_value->max_marks;
                                                            echo findGrade($exam_grades, $percentage_grade);
                                                            ?>
                                                        </td>
                                                        <?php
                                                    }
                                                    ?>
                                                    <td valign="top" style="text-align: left;border-right:1px solid #999">
                                                        <?php
                                                        if ($exam->exam_group_type == "basic_system") {
                                                            if ($exam_result_value->get_marks < $exam_result_value->min_marks) {
                                                                $result_status = 0;
                                                                echo "(F) ";
                                                            }
                                                        }
                                                        echo $exam_result_value->note;
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                          
                                        </tbody>
                                    </table>
                                    <?php
                                }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td valign="top" height="30"></td>
                        </tr>
                        <?php
                        if ($exam->exam_group_type != "gpa") {
                            ?>
                            <tr>
                                <td valign="top" colspan="5" width="20%" style="font-weight: normal; text-align: left; border-top:0">
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" colspan="5" width="20%" style="font-weight: normal; text-align: left; border-top:0">
                                   <?php echo $this->lang->line('result') ?>
                                    <span style="border-left:0;text-align: left;font-weight: bold; padding-left: 30px;">
                                        <?php
                                        if ($result_status == 0 || $absent_status) {
                                            echo $this->lang->line('fail');
                                        } else {

                                            if ($percentage_total > 40) {
                                                echo $this->lang->line('pass');
                                            } else {
                                                echo $this->lang->line('fail');
                                            }
                                        }
                                        ?>
                                    </span>
                                </td>
                            </tr>
                            <?php
                            if ($template->is_division) {
                                ?>
                                <tr>
                                    <td valign="top" colspan="5" width="20%" style="font-weight: normal; text-align: left; border-top:0">
                                        <?php echo $this->lang->line('division'); ?>
                                        <span style="border-left:0;text-align: left;font-weight: bold; padding-left: 30px;">
                                            <?php
                                            if ($percentage_total >= 60) {
                                                echo $this->lang->line('first');
                                            } elseif ($percentage_total >= 50 && $percentage_total < 60) {
                                                echo $this->lang->line('second');
                                            } elseif ($percentage_total >= 0 && $percentage_total < 50) {
                                                echo $this->lang->line('third');
                                            } else {
                                                
                                            }
                                            ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                            <tr>
                                <td valign="top" style="font-weight: bold; padding-left: 30px; padding-top: 10px;"><?php echo $template->date; ?></td>
                            </tr>
                            <?php
                        }
                        ?>
                        <tr>
                            <td valign="top" height="30"></td>
                        </tr>
                        <?php
                        if ($template->content_footer != "") {
                            ?>
                            <tr>
                                <td valign="top" style="text-transform: uppercase; padding-bottom: 15px; line-height: normal;"><?php echo $template->content_footer ?></td>
                            </tr>
                            <?php
                        }
                        ?>
                        <?php
                        if ($template->left_sign != "" || $template->middle_sign != "" || $template->right_sign != "") {
                            ?>
                            <tr>
                                <td valign="top">
                                    <table cellpadding="0" cellspacing="0" width="100%" class="">
                                        <tr>
                                            <td valign="bottom" style="font-size: 12px;">
                                            </td>
                                            <?php
                                            if ($template->left_sign != "") {
                                                ?>
                                                <td valign="bottom" align="center" style="text-transform: uppercase;">
                                                    <img src="<?php echo base_url('uploads/marksheet/' . $template->left_sign); ?>"  width="100" height="50">
                                                </td>
                                                <?php
                                            }
                                            ?>
                                            <?php
                                            if ($template->middle_sign != "") {
                                                ?>
                                                <td valign="bottom" align="center" style="text-transform: uppercase;">
                                                    <img src="<?php echo base_url('uploads/marksheet/' . $template->middle_sign); ?>" width="100" height="50">
                                                </td>
                                                <?php
                                            }
                                            ?>
                                            <?php
                                            if ($template->right_sign != "") {
                                                ?>
                                                <td valign="bottom" align="center" style="text-transform: uppercase;">
                                                    <img src="<?php echo base_url('uploads/marksheet/' . $template->right_sign); ?>" width="100" height="50">
                                                </td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        <tr>
                            <td valign="top" height="20"></td>
                        </tr>
                    </table>
                </div>
                <div class="pagebreak"> </div>
                <?php
            }
        }
    }
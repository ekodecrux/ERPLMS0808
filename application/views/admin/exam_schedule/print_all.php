<style type="text/css">
    @media print {
        .pagebreak { page-break-before: always; } /* page-break-after works, as well */
    }
</style>
<?php
if (empty($classlist)) 
{
    ?>
    <div class="alert alter-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div> 
    <?php
} 
else
{

    foreach ($classlist as $key => $c) {
         $examgroupDetail = $this->examgroup_model->getExamByID($c['id']);

            $exam_subjects= $this->batchsubject_model->getExamSubjects($c['id']);
        // code...
        ?>
        <style type="text/css">
                @page{padding: 0; margin:10px 10px 10px 10px;}
                @media print {body {-webkit-print-color-adjust: exact;}}
               
        </style>

        <div style="width: 100%; margin: 0 auto; "  >
            <center>
                <h2>Exam Schedule for <?php echo $exam; ?></h2>
                <h3>Class : <?php echo $c['class'] ?> </h3>
            </center>
            <table width="100%"  border="1"  style="margin-top:10px;border-collapse: collapse;text-align: center;" >
                <thead>
                    <tr>
                          <th><?php echo $this->lang->line('subject') ?></th>
                                        <th><?php echo $this->lang->line('date') . " " . $this->lang->line('from') ?></th>
                                        <th><?php echo $this->lang->line('start') . " " . $this->lang->line('time'); ?></th>
                                        <th><?php echo $this->lang->line('end') . " " . $this->lang->line('time'); ?></th>
                                        <th><?php echo $this->lang->line('duration') ?></th>
                                        <th><?php echo $this->lang->line('room') . " " . $this->lang->line('no') ?></th>
                                       <!--  <th><?php echo $this->lang->line('marks') . " (" . $this->lang->line('max') . ".)"; ?></th>
                                        <th><?php echo $this->lang->line('marks') . " (" . $this->lang->line('min') . ".)"; ?></th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($exam_subjects as $exam_subject_key => $exam_subject_value) {
                             // code...
                            ?>
                             <tr>

                                                <td><?php echo $exam_subject_value->subject_name; ?></td>
                                                <td><?php echo date($this->customlib->getSchoolDateFormat(), strtotime($exam_subject_value->date_from)); ?></td>
                                                <td><?php echo $exam_subject_value->time_from; ?></td>
                                                <td><?php echo $exam_subject_value->time_to; ?></td>
                                                <td><?php echo $exam_subject_value->duration; ?></td>

                                                <td><?php echo $exam_subject_value->room_no; ?></td>
                                               <!--  <td><?php echo $exam_subject_value->max_marks; ?></td>
                                                <td><?php echo $exam_subject_value->min_marks; ?></td>
                                                <td><?php echo $exam_subject_value->syllabus; ?></td> -->

                                            </tr>
                            <?php
                         } 
                    ?>
                </tbody>
            </table>
            
        </div>
       
                <pagebreak />
                <?php

    }
    ?>
    <?php

}
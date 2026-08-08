<div class="row pb10">
    <div class="col-lg-10 col-md-9 col-sm-12">   
        <p class="examinfo">
            <span><?php echo $this->lang->line('exam')." ".$this->lang->line('group'); ?></span>
            <?php echo $g_details['name']; ?>
        </p>
    </div> 
</div>    
<div class="divider2"></div>
   
<div class="row">
    <div class="col-md-12 pt5">
        <button type="button" name="add" class="btn btn-primary btn-sm add pull-right add-exam-subject-btn" autocomplete="off">
            <span class="fa fa-plus"></span> 
            <?php echo $this->lang->line('add')." ".$this->lang->line('exam')." ".$this->lang->line('subject'); ?>
        </button>
    </div>
</div>
<form action="<?php echo site_url('admin/examgroup/addexamsubject_for_all') ?>" method="POST" class="ssaddSubject ptt10 autoscroll">
    <input type="hidden" id="group_id_for_exam" name="group_id" value="<?php echo $g_details['id']; ?>">
    <div class="">
      <table class="table table-bordered" id="item_table" style="display:block;overflow-x:auto;white-space:nowrap;">
        <thead>
            <tr>
                <th colspan="5"></th>
                <?php foreach ($examList as $e){ ?>
                
                <th colspan="5"><?php echo $e->exam; ?></th>
                
                <?php } ?>
            </tr>
            <tr>
                <th></th>
                <th class="">Select <?php echo $this->lang->line('subject'); ?></th>
                <th class="">Is Default Subject</th>
                <th class="">Is Main Subject?</th>
                <th class="">Set Order</th>

                <?php foreach ($examList as $e){ ?>
                
                <th class="tddm150">
                    <?php 
                    if(!empty($g_details['subject_heading_1'])){
                        echo $g_details['subject_heading_1'];
                    }else{
                        echo "Theory Marks";
                    }
                    ?>
                </th>
                <th class="tddm150">
                    <?php 
                    if(!empty($g_details['subject_heading_2'])){
                        echo $g_details['subject_heading_2'];
                    }else{
                        echo "Oral Marks";
                    }
                    ?>
                </th>
                <th class="tddm150">
                    <?php 
                    if(!empty($g_details['subject_heading_3'])){
                        echo $g_details['subject_heading_3'];
                    }else{
                        echo "Practical Marks";
                    }
                    ?>
                </th>
                <th class="tddm150">
                    <?php 
                    if(!empty($g_details['subject_heading_4'])){
                        echo $g_details['subject_heading_4'];
                    }else{
                        echo "Written Marks";
                    }
                    ?>
                </th>
                <th class="tddm150">Project Activity Marks</th>
                
                <?php } ?>
                
                
                <?php if ($g_details['exam_type'] == "coll_grade_system") { ?>
                
                <th class="text-center"><?php echo $this->lang->line('action'); ?></th>
                
                <?php } ?>
               
            </tr>
        </thead>
        
        <?php if (!empty($exam_subjects)) {
   
            $count = 1;

            foreach ($exam_subjects as $exam_subject_key => $exam_subject_value) {
               
                ?>
                <tr>
                     <td class="text-center" style="vertical-align: middle; cursor: pointer;">
                        <span class="text text-danger remove fa fa-times" batch_id = "<?php echo $exam_subject_value->exam_group_class_batch_exams_id ?>" sub_id="<?php echo $exam_subject_value->subject_id  ?>" group_id = '<?php echo $g_details['id']; ?>'></span>
                    </td>
                    <td width="160">
                        <select style="width:130px" class="form-control item_unit tddm200" name="subject_<?php echo $count; ?>">
                            <option value=""><?php echo $this->lang->line('select')?></option>

                            <?php if (!empty($batch_subjects)) {
                                foreach ($batch_subjects as $subject_key => $subject_value) {
                                    ?>
                                    <option value="<?php echo $subject_value['id'] ?>" <?php echo set_select('subject_' . $count, $subject_value['id'], ($exam_subject_value->subject_id == $subject_value['id']) ? true : false); ?>>
                                        <?php $sub_code = ($subject_value['code'] != "") ? " (".$subject_value['code'].")":"";
                                        
                                        echo $subject_value['name'].$sub_code; ?>
                                            
                                        </option>

                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </td>
                    <td class="text-center">
                        <input type="checkbox" name="is_default_<?php echo $count; ?>" class="isdefault-chkbox" value="1"
                         <?php if($exam_subject_value->default_subject == '1'){ echo 'checked'; } ?>>
                    </td>
                    <td>
                        <select class="form-control item_unit" style="width:70px" name="add_to_result_<?php echo $count; ?>" >
                            <option value=""><?php echo $this->lang->line('select')?></option>

                                <option  value="1" <?php if(isset($exam_subject_value->add_to_result) && $exam_subject_value->add_to_result == 1 ) echo "selected" ?>>
                                    Main Subject    
                                </option>
                                <option value="0" <?php if(isset($exam_subject_value->add_to_result) && $exam_subject_value->add_to_result == 0) echo "selected" ?> >
                                    Evaluation Subject    
                                </option>

                                <option value="2" <?php if(isset($exam_subject_value->add_to_result) && $exam_subject_value->add_to_result == 2) echo "selected" ?> >
                                    Non-Scholastic    
                                </option>
                                <option value="3" <?php if(isset($exam_subject_value->add_to_result) && $exam_subject_value->add_to_result == 3) echo "selected" ?> >
                                    Sport and Performing Arts    
                                </option>
                                <option value="4" <?php if(isset($exam_subject_value->add_to_result) && $exam_subject_value->add_to_result == 4) echo "selected" ?> >
                                    Personal and Social Qualities   
                                </option>
                        </select>
                    </td>
                    <td>
                        <?php #echo "<pre>";print_r($exam_subject_value); ?>
                        <input type="text" name="order_number_<?php echo $count; ?>" class="form-control tddm150" value="<?php echo $exam_subject_value->order_id; ?>">
                    </td>
                   <?php foreach ($examList as $ex) {

                        $exam_marks = $this->batchsubject_model->getExamSubjects_marks($ex->id,$exam_subject_value->subject_id);
                    ?>
                    <!--<td width="100" >-->
                    <!--    <input class="form-control max_marks tddm150" name="max_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" type="text" value="<?php echo $exam_marks->max_marks; ?>"/>-->
                    <!--</td>-->
                    <!--<td width="100">-->
                    <!--    <input class="form-control practical_marks tddm150" name="practical_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" type="text" value="<?php echo $exam_marks->practical_marks; ?>"/>-->
                    <!--</td>-->
                    <!--<td width="100">-->
                        
                    <!--    <input class="form-control project_marks tddm150" name="project_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" type="text" value="<?php echo $exam_marks->project_marks; ?>" data-name="test"/>-->
                        
                    <!--    <input name="rows[]" type="hidden" value="<?php echo $count; ?>">-->
                    <!--    <input name="prev_row[<?php echo $count; ?>]" type="hidden" value="<?php echo $exam_marks->id; ?>">-->
                      
                    <!--</td>-->
                    <!--<td width="100">-->
                    <!--    <input class="form-control written_marks tddm150" name="written_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" type="text" value="<?php echo $exam_marks->written_marks; ?>"/> -->

                    <!--</td>-->
                    <!--<td width="100px" style="border-right:2px solid" >-->
                    <!--    <input class="form-control project_activity tddm150" name="project_activity_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" type="text" value="<?php echo $exam_marks->project_activity; ?>"/> -->

                    <!--</td>-->
                    
                    <td width="200">
    <input class="form-control form-control-lg max_marks" 
           style="width:100px; font-size:16px;" 
           name="max_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" 
           type="text" 
           value="<?php echo $exam_marks->max_marks; ?>"/>
</td>

<td width="200">
    <input class="form-control form-control-lg practical_marks" 
           style="width:100px; font-size:16px;" 
           name="practical_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" 
           type="text" 
           value="<?php echo $exam_marks->practical_marks; ?>"/>
</td>

<td width="200">
    <input class="form-control form-control-lg project_marks" 
           style="width:100px; font-size:16px;" 
           name="project_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" 
           type="text" 
           value="<?php echo $exam_marks->project_marks; ?>" 
           data-name="test"/>

    <input name="rows[]" type="hidden" value="<?php echo $count; ?>">
    <input name="prev_row[<?php echo $count; ?>]" type="hidden" value="<?php echo $exam_marks->id; ?>">
</td>

<td width="200">
    <input class="form-control form-control-lg written_marks" 
           style="width:100px; font-size:16px;" 
           name="written_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" 
           type="text" 
           value="<?php echo $exam_marks->written_marks; ?>"/> 
</td>

<td width="200" style="border-right:2px solid">
    <input class="form-control form-control-lg project_activity" 
           style="width:100px; font-size:16px;" 
           name="project_activity_marks_<?php echo $count; ?>_<?php echo $ex->id ?>" 
           type="text" 
           value="<?php echo $exam_marks->project_activity; ?>"/> 
</td>
                    
                    
                    
                    <!--  <td width="100">
                        <input class="form-control syllabus tddm150" name="syllabus_<?php //echo $count; ?>_<?php //echo $ex->id ?>" type="text" value="<?php //echo $exam_marks->syllabus; ?>"/>
                    </td> -->
                    
                    <?php } ?>
                    
                </tr>

                <?php
                $count++;
            }
        }

        ?>
    </table>
    </div>  
    <div class="modal-footer"> 
        <div class="row"> 
            <?php if($this->rbac->hasPrivilege('exam_subject','can_edit')){ ?>
                <button type="submit" class="btn btn-primary pull-right" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Saving...."><?php echo $this->lang->line('save')?></button>
            <?php } ?>
    
        </div>  
    </div>

</form>

<script>
    
    $('.isdefault-chkbox').on('click', function() {
        
        $('.isdefault-chkbox').not(this).prop('checked', false);
    
    });

</script>
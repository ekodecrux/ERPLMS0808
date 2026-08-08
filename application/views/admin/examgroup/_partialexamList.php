<?php

foreach ($examList as $exam_key => $exam_value) { ?>

    <tr>
        <td>
            <?php echo $exam_value->exam; ?>
        </td>
        <td>
            <?php 
            if($exam_value->exam_type == 1){
                echo "Basic Exam";
            }else{
                echo "Main Exam";
            } ?>
        </td>
        <td>
            <?php echo $exam_value->session; ?>
        </td>

        <td>
            <?php echo $exam_value->total_subjects; ?>
        </td>

        <td class="text text-center">
            <?php echo ($exam_value->is_active == 1) ? "<i class='fa fa-check-square-o'></i>" : "<i class='fa fa-exclamation-circle'></i>"; ?>
        </td>
        <td class="text text-center">
            <?php echo ($exam_value->is_publish == 1) ? "<i class='fa fa-check-square-o'></i>" : "<i class='fa fa-exclamation-circle'></i>"; ?>
        </td>
        <td>
            <?php echo $exam_value->description; ?>
        </td>

        <td width="100px">
            <input type="text" name="order" class="form-control exam-order-input" data-id="<?php echo $exam_value->id; ?>" placeholder="" value="<?php echo $exam_value->sort; ?>">
        </td>

        <td class="text-right">

            <?php
            if ($this->rbac->hasPrivilege('exam_assign_view_student', 'can_view')) {
                ?>
                    <!--   

                    <button type="button" data-toggle="tooltip"
                        title = "<?php echo $this->lang->line('assign / view'); ?>" class="btn btn-default btn-xs assignStudent"  id="load" data-examid="<?php echo $exam_value->id; ?>" ><i class="fa fa-tag"> Assign Student</i></button>  
                    -->
                    
                    <?php
                    }
                    if ($this->rbac->hasPrivilege('exam_subject', 'can_view')) {
                        ?>
                <button type="button" class="btn btn-default btn-xs" id="subjectModalButton" data-toggle="tooltip"   data-exam_id="<?php echo $exam_value->id; ?>"  title="<?php echo $this->lang->line('exam') . " " . $this->lang->line('subjects') ?>"><i class="fa fa-book" aria-hidden="true"> Time Table</i></button>
                <?php
            }
            
            if ($this->rbac->hasPrivilege('exam_marks', 'can_view')) { ?>

                <button type="button" class="btn btn-default btn-xs examMarksSubject" id="load" data-toggle="tooltip"  data-recordid="<?php echo $exam_value->id; ?>" title="<?php echo $this->lang->line('exam_marks'); ?>" data-loading-text="<i class='fa fa-spinner fa-spin'></i>">
                    <i class="fa fa-newspaper-o"> Enter Marks</i>
                </button>
                
                <?php
            }

            if ($this->rbac->hasPrivilege('exam', 'can_edit')) { ?>

                <a href="javascript:void(0);" class="btn btn-default btn-xs editexamModalButton" data-toggle="tooltip" data-exam_id="<?php echo $exam_value->id; ?>"  title="<?php echo $this->lang->line('edit') ?>">
                    <i class="fa fa-pencil" aria-hidden="true"> Edit</i>
                </a>
                
                <?php
            }
            
            if ($this->rbac->hasPrivilege('exam', 'can_delete')) { ?>

                <span data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>">
                    <a href="#" class="btn btn-default btn-xs"  data-id="<?php echo $exam_value->id; ?>" data-exam="<?php echo $exam_value->exam; ?>" id="deleteItem" data-toggle="modal" data-target="#confirm-delete"><i class="fa fa-remove"></i></a>
                </span>
            
            <?php } ?>

        </td>
    </tr>
    <?php
}
?>


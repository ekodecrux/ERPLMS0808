<table class="table table-hover example table-striped  all-list"> 
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="check_all" ></th>
                                        <th>Image</th>
                                        <th><?php echo $this->lang->line('q_id'); ?></th>
                                        <th><?php echo $this->lang->line('subject') ?></th>
                                        <th><?php echo $this->lang->line('lesson') ?></th>
                                        <th><?php echo $this->lang->line('topic') ?></th>
                                        <th><?php echo $this->lang->line('class') ?></th>
                                        <th><?php echo $this->lang->line('section') ?></th>
                                        <th><?php echo $this->lang->line('question_type')?></th>
                                        <th><?php echo $this->lang->line('level');?></th>
                                        <th><?php echo $this->lang->line('question') ?></th>
                                        <th class="pull-right no-print"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody> 

                                    <?php if(!empty($questionList)){

                                        $count = 1;
                                    
                                    foreach ($questionList as $key => $question) { ?>
                                        
                                        <tr>
                                            <td><input type="checkbox" value="<?php echo $question->id; ?>" name="question" class="check"></td>
                                            <td>
                                                <img style="height:80px" src="<?php echo base_url('../uploads/'.$question->image) ?>" >
                                            </td>
                                            <td><?php echo $question->id; ?></td>
                                            <td><?php echo $question->name; ?></td>
                                            <td><?php echo $question->lesson_name; ?></td>
                                            <td><?php echo $question->topic_name; ?></td>
                                            <td><?php echo $question->class_name; ?></td>
                                            <td><?php echo $question->section_name; ?></td>
                                            <td>
                                                <?php if($question->question_type != ""){

                                                    echo $question_type[$question->question_type];

                                                }else{

                                                    '';

                                                } ?>
                                                    
                                            </td>
                                            <td><?php echo $question->level; ?></td>
                                            <td>
                                                <?php echo readmorelink($question->question,site_url('admin/question/read/'.$question->id)); ?>
                                            </td>
                                            <td>
                                                <?php if ($this->rbac->hasPrivilege('question_bank', 'can_edit')) { ?>
                                                    
                                                    <button type="button" data-placement="left" class="btn btn-default btn-xs question-btn-edit" data-toggle="tooltip" id="load" data-recordid="<?php echo $question->id; ?>" title="<?php echo $this->lang->line("edit"); ?>" ><i class="fa fa-pencil"></i></button>
                                                <?php } ?>

                                                <?php if ($this->rbac->hasPrivilege('question_bank', 'can_delete')) { ?>
        
                                                <a data-placement="left" href="<?php echo base_url('admin/question/delete/'.$question->id); ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="delete" onclick="return confirm(\'Are you sure \');">
                                                    <i class="fa fa-remove"></i>
                                                </a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    
                                    <?php $count++;

                                    } }else{ ?>

                                        <tr><td colspan="12"> No record found...</td></tr>
                                    
                                    <?php } ?>
                                    
                                </tbody>  
                                
                            </table>
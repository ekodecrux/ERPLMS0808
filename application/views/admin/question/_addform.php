<input type="hidden" name="recordid" value="<?php echo $recordid; ?>">
<div class="row">
   <div class="form-group col-md-6">
      <label for="subject_id"><?php echo $this->lang->line('subject') ?></label><small class="req"> *</small>
      <select class="form-control" id="form_sb_id" name="subject_id">
         <option value=""><?php echo $this->lang->line('select'); ?></option>
         <?php
            foreach ($subjectlist as $subject_key => $subject_value) {
                ?>
         <option value="<?php echo $subject_value['id']; ?>"><?php echo $subject_value['name']; ?> <?php if($subject_value['code']){ echo '('.$subject_value['code'].')'; } ?>  </option>
         <?php
            }
            ?>
      </select>
      <span class="text text-danger subject_id_error"></span>
   </div>
   <div class="form-group col-md-3">
      <label for="question_type"><?php echo $this->lang->line('question_type'); ?></label><small class="req"> *</small>
      <select class="form-control" name="question_type" id="question_type">
         <option value=""><?php echo $this->lang->line('select'); ?></option>
         <?php
            foreach ($question_type as $question_type_key => $question_type_value) {
                ?>
         <option value="<?php echo $question_type_key; ?>"><?php echo $question_type_value; ?></option>
         <?php
            }
            ?>
      </select>
      <span class="text text-danger question_type_error"></span>
   </div>
   <div class="form-group col-md-3">
      <label for="question_level"><?php echo $this->lang->line('question_level'); ?></label><small class="req"> *</small>
      <select class="form-control" name="question_level">
         <option value=""><?php echo $this->lang->line('select'); ?></option>
         <?php
            foreach ($question_level as $question_level_key => $question_level_value) {
                ?>
         <option value="<?php echo $question_level_key; ?>"><?php echo $question_level_value; ?></option>
         <?php
            }
            ?>
      </select>
      <span class="text text-danger question_level_error"></span>
   </div>
</div>
<div class="row">
   <div class="form-group col-md-6">
      <label for="class_id"><?php echo $this->lang->line('class') ?></label><small class="req"> *</small>
      <select class="form-control" name="class_id" id="form_class_id">
         <option value=""><?php echo $this->lang->line('select'); ?></option>
         <?php
            foreach ($classList as $class_key => $class_value) {
                ?>
         <option value="<?php echo $class_value['id']; ?>"><?php echo $class_value['class']; ?></option>
         <?php
            }
            ?>
      </select>
      <span class="text text-danger class_id_error"></span>
   </div>
   <div class="form-group col-md-6">
      <label for="section_id"><?php echo $this->lang->line('section'); ?></label>
      <select class="form-control" id="form_section_id" name="section_id">
         <option value=""><?php echo $this->lang->line('select'); ?></option>
      </select>
      <span class="text-danger"><?php echo form_error('section_id'); ?></span>
   </div>
   <div class="form-group col-md-6">
      <label for="lesson_id">Lesson</label>
      <select  id="form_lession_id" name="lesson_id" class="form-control" >
         <option value=""><?php echo $this->lang->line('select'); ?></option>
      </select>
      <span class="text-danger"><?php echo form_error('lession_id'); ?></span>
   </div>
   
   <div class="form-group col-md-6">
        <label for="topic_id">Topic</label>
        <select  id="form_topic_id" name="topic_id" class="form-control" >
            <option value=""><?php echo $this->lang->line('select'); ?></option>
        </select>
        <span class="text-danger"><?php echo form_error('topic_id'); ?></span>
   </div>

   <div class="form-group col-md-6">
      <label for="image">Upload Image</label>
      <div class="dropify-wrapper">
         <div class="dropify-message">
            <p><i class="fa fa-cloud-upload dropi18"></i>Drag and drop a file here or click</p>
            <p class="dropify-error">Ooops, something wrong appended.</p>
         </div>
         <div class="dropify-loader"></div>
         <div class="dropify-errors-container">
            <ul></ul>
         </div>
         <input class="filestyle form-control" type="file" name="image" id="file" size=""><button type="button" class="dropify-clear">Remove</button>
         <div class="dropify-preview">
            <span class="dropify-render"></span>
            <div class="dropify-infos">
               <div class="dropify-infos-inner">
                  <p class="dropify-filename"><span class="file-icon"></span> <span class="dropify-filename-inner"></span></p>
                  <p class="dropify-infos-message">Drag and drop or click to replace</p>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="form-group">
   <label><?php echo $this->lang->line('question') ?></label><small class="req"> *</small>
   <!--  <button class="btn btn-primary pull-right btn-xs" type="button" id="question" data-toggle="modal" data-location="question" data-target="#myimgModal"><i class="fa fa-plus"></i> <?php echo $this->lang->line('add_image'); ?></button> -->
   <textarea class="form-control ckeditor" id="question_textbox" name="question"></textarea>
   <span class="text text-danger question_error"></span>
</div>
<div class="option_list">
   <?php
      foreach ($questionOpt as $question_opt_key => $question_opt_value) {
          ?>
   <div class="form-group">
      <label for="<?php echo $question_opt_key; ?>"><?php echo $this->lang->line('option_' . $question_opt_value); ?><?php if ($question_opt_value != 'E' && $question_opt_value != 'D' && $question_opt_value != 'C') {?><small class="req"> *</small><?php }?></label>
      <!-- <button class="btn btn-primary pull-right btn-xs" type="button" data-location="<?php echo $question_opt_key; ?>" id="<?php echo $question_opt_key; ?>" data-toggle="modal" data-target="#myimgModal"><i class="fa fa-plus"></i> <?php echo $this->lang->line('add_image'); ?></button> -->
      <textarea class="form-control ckeditor" name="<?php echo $question_opt_key; ?>" id="<?php echo $question_opt_key . "_textbox"; ?>" onkeypress="maxLength()"></textarea>
      <span class="text text-danger <?php echo $question_opt_key; ?>_error"></span>
   </div>
   <?php
      }
      ?>
</div>
<div class="form-group ans">
   <label for="subject_id"><?php echo $this->lang->line('answer') ?></label><small class="req"> *</small>
   <select class="form-control" name="correct">
      <option value=""><?php echo $this->lang->line('select'); ?></option>
      <?php
         foreach ($questionOpt as $question_opt_key => $question_opt_value) {
             ?>
      <option value="<?php echo $question_opt_key; ?>"><?php echo $question_opt_value; ?></option>
      <?php
         }
         ?>
   </select>
   <span class="text text-danger correct_error"></span>
</div>
<div class="form-group ans_true_false">
   <label for="subject_id"><?php echo $this->lang->line('answer') ?></label><small class="req"> *</small>
   <select class="form-control" name="correct_true_false">
      <option value=""><?php echo $this->lang->line('select'); ?></option>
      <?php
         foreach ($question_true_false as $question_true_false_key => $question_true_false_value) {
             ?>
      <option value="<?php echo $question_true_false_key; ?>"><?php echo $question_true_false_value; ?></option>
      <?php
         }
         ?>
   </select>
   <span class="text text-danger correct_true_false_error"></span>
</div>
<div class="form-group ans_checkbox">
   <label for="subject_id"><?php echo $this->lang->line('answer') ?></label><small class="req"> *</small>
   <div>
      <?php
         foreach ($questionOpt as $question_opt_key => $question_opt_value) {
             ?>
      <label class="checkbox-inline">
      <input type="checkbox" name="ans[]" value="<?php echo $question_opt_key; ?>"><?php echo $question_opt_value; ?>
      </label>
      <?php
         }
         ?>
   </div>
   <span class="text text-danger ans_error"></span>
</div>

<script type="text/javascript">

    function getSectionByClass(class_id, section_id) {

        // Alert for debugging purposes to check if class_id is received correctly.

        if (class_id !== "") {
            // Clear the current content of the section dropdown.
            $('#form_section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '';

            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                beforeSend: function () {
                    // Add a loading class to show a loading spinner if desired.
                    $('#form_section_id').addClass('dropdownloading');
                },
                success: function (data) {

                    // Parse the JSON string into a JavaScript object
                    var jsonObject = JSON.parse(data);
                    
                    // Initialize the options with a default "Select" option.
                    div_data += '<option value=""><?php echo addslashes($this->lang->line('select')); ?></option>';
                    
                    // Loop through the data and populate the dropdown options.
                    $.each(jsonObject, function (i, obj) {
                        
                        var sel = "";
                        if (section_id == obj.section_id) { sel = "selected"; }

                        div_data += "<option value='" + obj.section_id + "' " + sel + ">" + obj.section + "</option>";
                    });
                    
                    // Append the generated options to the section dropdown.
                    $('#form_section_id').append(div_data);
                },
                error: function(xhr, textStatus, errorThrown) {
                    // Handle errors here, you can add appropriate error handling logic.
                    console.error("Error:", errorThrown);
                },
                complete: function () {
                    // Remove the loading class when the AJAX request is complete.
                    $('#form_section_id').removeClass('dropdownloading');
                }
            });
        }
    }


    $(document).ready(function(){

        $(document).on('change', '#form_class_id', function (e) {
        
            $('#form_section_id').html("");
            var class_id = $(this).val();
            var section_id = '';

            getSectionByClass(class_id, section_id);

        });

        $(document).on('change', '#form_section_id', function (e) {
            
            class_id = $("#form_class_id").val();
            section_id = $("#form_section_id").val();
            subject_id = $("#form_sb_id").val();
   
            if (class_id != "" && section_id != "" && subject_id != "" ) {
                           
                $('#form_lession_id').html("");
                var base_url = '<?php echo base_url() ?>';
                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
   
   
                $.ajax({
                        type: "GET",
                        url: base_url + "admin/lessonplan/getBySubject",
                        data: {'class_id': class_id, 'section_id': section_id, 'subject_id': subject_id},
                        dataType: "json",
                        beforeSend: function () {
                            $('#form_lession_id').addClass('dropdownloading');
                        },
                        success: function (data) {
                            // Parse the JSON response into a JavaScript array of objects
                            var jsonObj = data; // No need to parse it again

                            $.each(jsonObj, function (i, obj) {
                                
                                div_data += '<option value="' + obj.id + '">' + obj.name + '</option>';
                            });

                            $('#form_lession_id').append(div_data);
                        },
                        complete: function () {
                            
                            $('#form_lession_id').removeClass('dropdownloading');
                        }
                    });

            }
        
        });

        $(document).on('change', '#form_lession_id', function (e) {
       
            lesson_id = $('#form_lession_id').val();

            if (lesson_id != ""  ) {
               
               $('#form_topic_id').html("");
               var base_url = '<?php echo base_url() ?>';
               var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
       
       
               $.ajax({
                       type: "GET",
                       url: base_url + "admin/lessonplan/getByLesson",
                       data: {'lesson_id': lesson_id},
                       dataType: "json",
                       beforeSend: function () {
                           $('#form_topic_id').addClass('dropdownloading');
                       },
                       success: function (data) {
                           
                           $.each(data, function (i, obj){
       
                               div_data += "<option value=" + obj.id + ">" + obj.name + "</option>";
                           });
                           
                           $('#form_topic_id').append(div_data);
                       },
                       complete: function () {
                           
                           $('#form_topic_id').removeClass('dropdownloading');
                       }
               });
           }
       
       });
    
    });



</script>
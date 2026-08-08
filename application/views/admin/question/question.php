<style type="text/css">
   .loading-overlay {
   display: none;
   position: absolute;
   left: 0;
   top: 0;
   right: 0;
   bottom: 0;
   z-index: 2;
   background: rgba(255,255,255,0.7);
   }
   .overlay-content {
   position: absolute;
   transform: translateY(-50%);
   -webkit-transform: translateY(-50%);
   -ms-transform: translateY(-50%);
   top: 50%;
   left: 0;
   right: 0;
   text-align: center;
   color: #555;
   }
   .div_load{position: relative;}
   .ans_checkbox{
   display: none;
   }
   .option_list{
   display: none;
   }
   .ans{
   display: none;
   }
   .ans_true_false{
   display: none;
   }
</style>
<script src="<?php echo base_url(); ?>backend/plugins/ckeditor/ckeditor.js"></script>
<script src="<?php echo base_url(); ?>backend/js/ckeditor_config.js"></script>
<div class="content-wrapper">
   <section class="content-header">
      <h1><i class="fa fa-bus"></i> <?php echo $this->lang->line('question'); ?></h1>
   </section>
   <section class="content">
      <div class="row">
         <div class="col-md-12">
            <div class="box box-primary" id="route">
               <div class="box-header ptbnull">
                  <h3 class="box-title titlefix pt5"><?php echo $this->lang->line('question') . " " . $this->lang->line('bank'); ?></h3>
                  <form id="delete_all_form" action="<?php echo base_url() ?>admin/question/delete_questions" method="POST"  >
                     <input class="btn btn-primary btn-sm submit_btn" type="button" value="Delete All Selected" >
                  </form>
                  <div class="pull-right">  
                     <?php 
                        if ($this->rbac->hasPrivilege('question_bank', 'can_add')) {
                        ?>
                     <button class="btn btn-primary btn-sm import-question" data-toggle="modal" data-target="#myQuesImportModal" ><i class="fa fa-plus"></i> <?php echo $this->lang->line('import'); ?></button>
                     <?php }
                        if ($this->rbac->hasPrivilege('question_bank', 'can_add')) {
                           ?>
                     <button class="btn btn-primary btn-sm question-btn" data-recordid="0" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please wait..."><i class="fa fa-plus"></i> <?php echo $this->lang->line('add') . " " . $this->lang->line('question'); ?></button>
                     <?php } ?>
                  </div>
               </div>
               <div class="box-body">
                  <div class="mailbox-controls">
                     <div class="pull-right">
                     </div>
                  </div>
                  <div class="row">
                     <form method="POST" id="searchFilterForm">
                        <div class="col-md-3 col-sm-6">
                           <div class="form-group">
                              <label><?php echo $this->lang->line('subject') ?></label>
                              <select class="form-control" name="search_box" id="search_box" style="display: inline-block;">
                                 <option value=""><?php echo $this->lang->line('select') ?></option>
                                 <?php
                                    foreach ($subjectlist as $subject_key => $subject_value) {
                                        ?>
                                 <option value="<?php echo $subject_value['id']; ?>"><?php echo $subject_value['name']; ?></option>
                                 <?php
                                    }
                                    ?>
                              </select>
                           </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                           <div class="form-group">
                              <label><?php echo $this->lang->line('class') ?></label>
                              <select class="form-control" name="class_id" id="class_id">
                                 <option value=""><?php echo $this->lang->line('select'); ?></option>
                                 <?php
                                    foreach ($classlist as $class_key => $class_value) {
                                        ?>
                                 <option value="<?php echo $class_value['id']; ?>"><?php echo $class_value['class']; ?></option>
                                 <?php
                                    }
                                    ?>
                              </select>
                           </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                           <div class="form-group">
                              <label><?php echo $this->lang->line('section') ?></label>
                              <select  id="section_id" name="section_id" class="form-control" >
                                 <option value=""><?php echo $this->lang->line('select'); ?></option>
                              </select>
                           </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                           <div class="form-group">
                              <label>Lesson</label>
                              <select  id="lesson_id" name="lesson_id" class="form-control" >
                                 <option value=""><?php echo $this->lang->line('select'); ?></option>
                              </select>
                           </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                           <div class="form-group">
                              <label>Topic</label>
                              <select  id="topic_id" name="topic_id" class="form-control" >
                                 <option value=""><?php echo $this->lang->line('select'); ?></option>
                              </select>
                           </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                           <label style="display: block; visibility:hidden;">
                           <?php echo $this->lang->line('search'); ?>
                           </label>
                           <button type="button" class="btn btn-info btn-sm post_search_submit">
                           <?php echo $this->lang->line('search'); ?>
                           </button>
                        </div>
                     </form>
                  </div>
                  <div class="mailbox-messages table-responsive">
                     <div class="download_label"><?php echo $this->lang->line('question') . " " . $this->lang->line('bank'); ?></div>
                     <!-- <textarea class="form-control question" id="question" name="question"></textarea> -->
                     <div id="ajax-result">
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
                              <!-- <?php if(!empty($questionList)){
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
                                    
                                    <button type="button" data-placement="left" class="btn btn-default btn-xs question-btn-edit" data-toggle="tooltip" id="load" data-recordid="<?php echo $question->id; ?>" title="<?php echo $this->lang->line("edit"); ?>">
                                       <i class="fa fa-pencil"></i>
                                    </button>
                                    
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
                              <tr>
                                 <td colspan="12"> No record found...</td>
                              </tr>
                              <?php } ?> -->
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<?php
   function findOption($questionOpt, $find)
   {
   
       foreach ($questionOpt as $quet_opt_key => $quet_opt_value) {
           if ($quet_opt_key == $find) {
               return $quet_opt_value;
           }
       }
       return false;
   }
   
   ?>
<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
   <div class="modal-dialog modal-xl">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><?php echo $this->lang->line('question') ?></h4>
         </div>
         <form enctype="multipart/form-data" action="<?php echo site_url('admin/question/add'); ?>" method="POST" id="formsubject">
            <div class="modal-body add_question_body">
            </div>
            <div class="modal-footer">
               <button type="submit" class="btn btn-primary" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Saving..."><?php echo $this->lang->line('save') ?></button>
            </div>
      </div>
      </form>
   </div>
</div>
<!-- Modal -->
<div id="myimgModal" class="modal fade" role="dialog">
   <div class="modal-dialog modal-xl">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title imgModal-title"><?php echo $this->lang->line('images'); ?> </h4>
         </div>
         <div class="modal-body imgModal-body pupscroll">
            <div class="form-group">
               <input type="text" name="search_box" id="search_box" class="form-control" placeholder="<?php echo $this->lang->line('search')?>..." />
            </div>
            <div class="div_load">
               <div class="loading-overlay">
                  <div class="overlay-content"> <?php echo $this->lang->line('loading'); ?> </div>
               </div>
               <label class="total displaynone"></label>
               <div class="row" id="media_div">
               </div>
               <div class="row" id="pagination">
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?> </button>
            <button type="button" class="btn btn-primary add_media"><?php echo $this->lang->line('add'); ?></button>
         </div>
      </div>
   </div>
</div>
<div id="myQuesImportModal" class="modal fade" role="dialog">
   <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <a class="btn btn-primary pull-right btn-xs mt5" href="<?php echo site_url('admin/question/exportformat');?>" target="_blank"><i class="fa fa-download"></i>  </a>
            <h4 class="modal-title"> <?php echo $this->lang->line('import_question'); ?></h4>
         </div>
         <form action="<?php echo site_url('admin/question/uploadfile'); ?>" method="POST" id="formimportquestion">
            <div class="modal-body add_question_import_body">
               <div class="form-group">
                  <label><?php echo $this->lang->line('subject'); ?></label><small class="req"> *</small>
                  <select autofocus="" id="subject_id_i" name="subject_id" class="form-control" >
                     <option value=""><?php echo $this->lang->line('select'); ?></option>
                     <?php
                        foreach ($subjectlist as $subject) {
                            $sub_code=($subject['code'] != "") ? " (".$subject['code'].")":"";
                            ?>
                     <option value="<?php echo $subject['id'] ?>" <?php
                        if (set_value('subject_id') == $subject['id']) {
                                echo "selected=selected";
                            }
                            ?>><?php echo $subject['name'].$sub_code; ?></option>
                     <?php
                        }
                        ?>
                  </select>
                  <span class="text-danger"><?php echo form_error('class_id'); ?></span>
               </div>
               <div class="form-group">
                  <label><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                  <select autofocus="" id="class_id_i" name="class_id" class="form-control" >
                     <option value=""><?php echo $this->lang->line('select'); ?></option>
                     <?php
                        foreach ($classlist as $class) {
                            ?>
                     <option value="<?php echo $class['id'] ?>" <?php
                        if (set_value('class_id') == $class['id']) {
                                echo "selected=selected";
                            }
                            ?>><?php echo $class['class'] ?></option>
                     <?php
                        }
                        ?>
                  </select>
                  <span class="text-danger"><?php echo form_error('class_id'); ?></span>
               </div>
               <div class="form-group">
                  <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                  <select  id="section_id_i" name="section_id" class="form-control" >
                     <option value=""><?php echo $this->lang->line('select'); ?></option>
                  </select>
                  <span class="text-danger"><?php echo form_error('section_id'); ?></span>
               </div>
               <div class="form-group">
                  <label for="exampleInputEmail1">Lesson</label><small class="req"> *</small>
                  <select  id="lesson_id_i" name="lesson_id" class="form-control" >
                     <option value=""><?php echo $this->lang->line('select'); ?></option>
                  </select>
                  <span class="text-danger"><?php echo form_error('lesson_id'); ?></span>
               </div>
               <div class="form-group">
                  <label for="exampleInputEmail1">Topic</label><small class="req"> *</small>
                  <select  id="topic_id_i" name="topic_id" class="form-control" >
                     <option value=""><?php echo $this->lang->line('select'); ?></option>
                  </select>
                  <span class="text-danger"><?php echo form_error('topic_id'); ?></span>
               </div>
               <div class="form-group">
                  <label for="exampleInputEmail1"> <?php echo $this->lang->line('attach_file'); ?></label>
                  <input id="my-file-selector" name="file" placeholder="" type="file" class="filestyle form-control"  value="<?php echo set_value('file'); ?>" />
                  <span class="text-danger"><?php echo form_error('file'); ?></span>
               </div>
            </div>
            <div class="modal-footer">
               <button type="submit" class="btn btn-primary" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Saving..."><?php echo $this->lang->line('upload') ?></button>
            </div>
      </div>
      </form>
   </div>
</div>
<script type="text/javascript">
   function getSectionByClass(class_id, section_id) {
   
       // Alert for debugging purposes to check if class_id is received correctly.
   
       if (class_id !== "") {
           // Clear the current content of the section dropdown.
           $('#section_id').html("");
           var base_url = '<?php echo base_url() ?>';
           var div_data = '';
   
           $.ajax({
               type: "GET",
               url: base_url + "sections/getByClass",
               data: {'class_id': class_id},
               beforeSend: function () {
                   // Add a loading class to show a loading spinner if desired.
                   $('#section_id').addClass('dropdownloading');
               },
               success: function (data) {
   
                   // Parse the JSON string into a JavaScript object
                   //var jsonObject = JSON.parse(data);
                   
                   // Initialize the options with a default "Select" option.
                   div_data += '<option value=""><?php echo addslashes($this->lang->line('select')); ?></option>';
                   
                   // Loop through the data and populate the dropdown options.
                   $.each(jsonObject, function (i, obj) {
                       
                       var sel = "";
                       if (section_id == obj.section_id) { sel = "selected"; }
   
                       div_data += "<option value='" + obj.section_id + "' " + sel + ">" + obj.section + "</option>";
                   });
                   
                   // Append the generated options to the section dropdown.
                   $('#section_id').append(div_data);
               },
               error: function(xhr, textStatus, errorThrown) {
                   // Handle errors here, you can add appropriate error handling logic.
                   console.error("Error:", errorThrown);
               },
               complete: function () {
                   // Remove the loading class when the AJAX request is complete.
                   $('#section_id').removeClass('dropdownloading');
               }
           });
       }
   }
   
   
   function getSectionByClass_import(class_id, section_id) {
   
       if (class_id != "") {
           $('#section_id_i').html("");
           var base_url = '<?php echo base_url() ?>';
           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
   
   
           $.ajax({
               type: "GET",
               url: base_url + "sections/getByClass",
               data: {'class_id': class_id},
               dataType: "json",
               beforeSend: function () {
                   $('#section_id_i').addClass('dropdownloading');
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
                   $('#section_id_i').append(div_data);
               },
               complete: function () {
                   $('#section_id_i').removeClass('dropdownloading');
               }
           });
       }
   }
   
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
   
   function getQuestionByExam(page, exam_id,is_quiz) {
   
       var search = $("#search_box").val();
       var keyword = $('#form_search #keyword').val();
       var question_type = $('#form_search #question_type').val();
       var question_level = $('#form_search #question_level').val();
       var class_id = $('#form_search #class_id').val();
       var section_id = $('#form_search #section_id').val();
       var topic_id = $('#form_search #topic_id').val();
       var lesson_id = $('#form_search #lesson_id').val();
       $.ajax({
           type: "POST",
           url: base_url + 'admin/onlineexam/searchQuestionByExamID',
           data: {'page': page, 'exam_id': exam_id, 'search': search,'keyword':keyword,'question_type':question_type,'question_level': question_level,'class_id':class_id,'section_id':section_id,'is_quiz':is_quiz,'lesson_id' : lesson_id,'topic_id' : topic_id}, // serializes the form's elements.
           dataType: "JSON", // serializes the form's elements.
           beforeSend: function () {
               // $("[class$='_error']").html("");
               // submit_button.button('loading');
           },
           success: function (data)
           {
   
               $('.search_box_result').html(data.content);
               $('.search_box_pagination').html(data.navigation);
               $('.row_from').html(data.show_from);
               $('.row_to').html(data.show_to);
               $('.row_count').html(data.total_display);
   
           },
           error: function (xhr) { // if error occured
               // submit_button.button('reset');
               alert("Error occured.please try again");
   
           },
           complete: function () {
               // submit_button.button('reset');
           }
       });
   
   }
   
   $(document).ready(function () {
       
       $('#myModal,#myQuesImportModal').modal({
           backdrop: 'static',
           keyboard: false,
           show: false
       })
   
    
       $(document).on('click', '.question-btn', function () {
           var $this=$(this);
           var recordid = $(this).data('recordid');
           $('input[name=recordid]').val(recordid);
           $.ajax({
               type: 'POST',
               url: baseurl + "admin/question/addform",
               data: {'recordid': recordid},
               dataType: 'JSON',
               beforeSend: function () {
                   $this.button('loading');
               },
               success: function (data) {
   
                   var ck= $('#myModal .add_question_body').html(data.page);
                   var elem = $('#myModal .add_question_body').find('.ckeditor');
                   
                   $(elem).each(function(_, ckeditor) {
   
                       CKEDITOR.replace(ckeditor, {
                         toolbar: 'Ques',    
                         allowedContent : true,              
                         extraPlugins: 'ckeditor_wiris',
                         enterMode : CKEDITOR.ENTER_BR,
                         shiftEnterMode: CKEDITOR.ENTER_P,
                         customConfig: baseurl+'/backend/js/ckeditor_config.js'
                       });
                   });
                   
                   $('#myModal').modal('show');
                   $this.button('reset');
               },
               error: function (xhr) { // if error occured
                   alert("Error occured.please try again");
                   $this.button('reset');
               },
               complete: function () {
                   $this.button('reset');
               }
           });
   
   
       });
   
       $(document).on('click', '.question-btn-edit', function () {
            
            var $this = $(this);
            var recordid = $this.data('recordid');
           
            $('input[name=recordid]').val(recordid);

            $.ajax({
               type: 'POST',
               url: baseurl + "admin/question/editform",
               data: {'recordid': recordid},
               dataType: 'JSON',
               beforeSend: function () {
                   $this.button('loading');
               },
               success: function (data) {
                   
                //    console.log(data);
                   
                   if (data.status) {
                   
                       var ck= $('#myModal .add_question_body').html(data.page);
                       
                       var elem = $('#myModal .add_question_body').find('.ckeditor');
                       
                       $(elem).each(function(_, ckeditor) {
   
                           CKEDITOR.replace(ckeditor, {
                               toolbar: 'Ques',   
                               allowedContent : true,                
                               extraPlugins: 'ckeditor_wiris',
                               enterMode : CKEDITOR.ENTER_BR,
                               shiftEnterMode: CKEDITOR.ENTER_P,
                               customConfig: baseurl+'/backend/js/ckeditor_config.js'
                           });
                       });
                       
                       $('#myModal').modal('show');
                   }
   
                   $this.button('reset');
               },
               error: function (xhr) { // if error occured
                   alert("Error occured.please try again");
                   $this.button('reset');
               },
               complete: function () {
                   $this.button('reset');
               }
           });
   
       });
   
   
   
   });
   
   $("form#formimportquestion").submit(function (e) {    
    //stop submit the form, we will post it manually.
           event.preventDefault();
           var form = $(this);
           var url = form.attr('action');
           var submit_button = form.find(':submit');
           var form_record = $('#formimportquestion')[0];
           // var file_data = $('#my-file-selector').prop('files')[0];
           var form_data = new FormData(form_record);
           // form_data.append('file', file_data);
           $.ajax({
               url: form.attr('action'),
               type: 'POST',
               dataType: 'JSON',
               data: form_data,
               contentType: false,
               cache: false,
               processData:false,
               beforeSend: function () {
   
                 
              },
               success: function (data) {
         
            if (data.status == "0") {
            var message = "";
            $.each(data.error, function (index, value) {
             message += value;
           });
           errorMsg(message);
            } else {
           $('#formimportquestion')[0].reset();
            successMsg(data.message);
            location.reload();
           }
               },
           error: function (xhr) { // if error occured
               alert("Error occured.please try again");
   
           },
           complete: function () {
         
          
           }
           });
   });
   
   $("form#formsubject1").submit(function (e) {
   
       e.preventDefault(); // avoid to execute the actual submit of the form.
       // $("span[id$='_error']").html("");
    
       var form =    new FormData($(this)[0]);
       var url = form.attr('action');
       var submit_button = form.find(':submit');
       var post_params = form.serialize();
   
       for (instance in CKEDITOR.instances) {
               CKEDITOR.instances[instance].updateElement();
           }
       $.ajax({
           type: "POST",
           url: url,
           data: form.serialize(), // serializes the form's elements.
           beforeSend: function () {
               $("[class$='_error']").html("");
               submit_button.button('loading');
           },
           success: function (data)
           {
               
   
           if (!data.status) {
           var message = "";
           $.each(data.error, function (index, value) {
   
           message += value;
   
           });
        errorMsg(message);
               } else {
                   location.reload();
               }
           },
           error: function (xhr) { // if error occured
               submit_button.button('reset');
               alert("Error occured.please try again");
   
           },
           complete: function () {
               submit_button.button('reset');
           }
       });
   
   
   });
   
</script>
<script>
   $(document).ready(function(){
       var target_textbox="";
       $(document).on('click','#question,#opt_a,#opt_b,#opt_c,#opt_d,#opt_e',function(){
        getImages(1);
       });
   });
   
   function getImages(page,query=""){
            $.ajax({
               type: "POST",
               url: baseurl+'admin/question/getimages',
              data:{page:page, query:query},
               dataType: "JSON", // serializes the form's elements.
               beforeSend: function () {
                   $('.loading-overlay').css("display", "block");
               },
               success: function (data)
               {
   
                   $('label.total').html("").html("<?php echo $this->lang->line('total_record'); ?>: "+data.count).css("display", "block");
   
                   $('.imgModal-body #media_div').html("").html(data.page);
                   $('.imgModal-body #pagination').html("").html(data.pagination);
                   $('.loading-overlay').css("display", "none");
               },
               error: function (xhr) { // if error occured
   
                   alert("Error occured.please try again");
                   $('.loading-overlay').css("display", "none");
               },
               complete: function () {
                   $('.loading-overlay').css("display", "none");
               }
           });
   }
   
   
           $(document).on('click', '.img_div_modal', function (event) {
               $('.img_div_modal div.fadeoverlay').removeClass('active');
               $(this).closest('.img_div_modal').find('.fadeoverlay').addClass('active');
   
           });
   
    $(document).on('click', '.add_media', function (event) {
   
               var content_html = $('div#media_div').find('.fadeoverlay.active').find('img').data('img');
               var is_image = $('div#media_div').find('.fadeoverlay.active').find('img').data('is_image');
               var content_name = $('div#media_div').find('.fadeoverlay.active').find('img').data('content_name');
               var content_type = $('div#media_div').find('.fadeoverlay.active').find('img').data('content_type');
               var vid_url = $('div#media_div').find('.fadeoverlay.active').find('img').data('vid_url');
               var content = "";
   
   
                   if (typeof content_html !== "undefined") {
                       if (is_image === 1) {
                           content = '<img src="' + content_html + '">';
                       }
                       InsertHTML(content);
                       $('#myimgModal').modal('hide');
                   }
   
           });
   
   function InsertHTML(content_html) {
           
       var aaa=target_textbox+"_textbox";
       // Get the editor instance that we want to interact with.
       var editor = CKEDITOR.instances[aaa];
    //    console.log(editor);
   
   
       // Check the active editing mode.
       if (editor.mode == 'wysiwyg'){
   
           editor.insertHtml(content_html);
       
       } else{
   
           alert('You must be in WYSIWYG mode!');
       }
   }
   
   $('#myimgModal').on('shown.bs.modal', function (event) {
       button = $(event.relatedTarget);
       target_textbox = button.data('location');
    //    console.log(target_textbox);
   })
   
   $('.modal').on("hidden.bs.modal", function (e) { //fire on closing modal box
   
       if ($('.modal:visible').length) { // check whether parent modal is opend after child modal close
           $('body').addClass('modal-open'); // if open mean length is 1 then add a bootstrap css class to body of the page
       }
   });
   
   function CKupdate(){
       for ( instance in CKEDITOR.instances ){
           // CKEDITOR.instances[instance].updateElement();
       CKEDITOR.instances[instance].setData('');
       }
   }
   
    $(document).on('keyup', '#search_box', function (event) {
       var query = $('#search_box').val();
       getImages(1, query);
   });
   
   $(document).on('click', '.page-link', function(){
       var page = $(this).data('page_number');
       var query = $('#search_box').val();
       getImages(page, query);
   });
   
   $(document).on('change', '#class_id', function (e) {
       
       $('#section_id').html("");
       var class_id = $(this).val();
       var section_id = '';
   
       getSectionByClass(class_id, section_id);
   
   });
   
   $(document).on('change', '#class_id_i', function (e) {
           $('#section_id_i').html("");
           var class_id = $(this).val();
           getSectionByClass_import(class_id, '');
       });
   
   
       $(document).on('change','#question_type',function(){
         if($(this).val() == "singlechoice"){
           $('.ans').show();
           $('.ans_true_false').hide();
           $('.ans_checkbox').hide();
           $('.option_list').show();
         }else if($(this).val() == "true_false"){
           $('.ans').hide();
           $('.ans_true_false').show();
           $('.ans_checkbox').hide();
           $('.option_list').hide();
   
         }else if($(this).val() == "multichoice"){
           $('.ans_true_false').hide();
           $('.ans_checkbox').show();
           $('.option_list').show();
           $('.ans').hide();
         }else if($(this).val() == "descriptive"){
           $('.ans_true_false').hide();
           $('.ans_checkbox').hide();
           $('.option_list').hide();
           $('.ans').hide();
   
         }
       });
   
       $(document).ready(function(){
           $(document).on('change', '#section_id', function (e) {
               class_id = $("#class_id").val();
               section_id = $("#section_id").val();
               subject_id = $("#search_box").val();
   
   
                       if (class_id != "" && section_id != "" && subject_id != "" ) {
                           $('#lession_id').html("");
                           var base_url = '<?php echo base_url() ?>';
                           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
   
   
                           $.ajax({
                               type: "GET",
                               url: base_url + "admin/lessonplan/getBySubject",
                               data: {'class_id': class_id,'section_id' : section_id,'subject_id':subject_id},
                               dataType: "json",
                               beforeSend: function () {
                                   $('#lession_id').addClass('dropdownloading');
                               },
                               success: function (data) {
                                   $.each(data, function (i, obj)
                                   {
                                       var sel = "";
                                       if (lession_id == obj.id) {
                                           sel = "selected";
                                       }
                                       div_data += "<option value=" + obj.id + " " + sel + ">" + obj.name + "</option>";
                                   });
                                   $('#lession_id').append(div_data);
                               },
                               complete: function () {
                                   $('#lession_id').removeClass('dropdownloading');
                               }
                           });
                       }
           });
   
           $(document).on('change', '#section_id_i', function (e) {
               class_id = $("#class_id_i").val();
               section_id = $("#section_id_i").val();
               subject_id = $("#subject_id_i").val();
   
   
                       if (class_id != "" && section_id != "" && subject_id != "" ) {
                           $('#lesson_id_i').html("");
                           var base_url = '<?php echo base_url() ?>';
                           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
   
   
                           $.ajax({
                               type: "GET",
                               url: base_url + "admin/lessonplan/getBySubject",
                               data: {'class_id': class_id,'section_id' : section_id,'subject_id':subject_id},
                               dataType: "json",
                               beforeSend: function () {
                                   $('#lesson_id_i').addClass('dropdownloading');
                               },
                               success: function (data) {
                                   $.each(data, function (i, obj)
                                   {
                                       var sel = "";
                                       
                                       div_data += "<option value=" + obj.id + " " + sel + ">" + obj.name + "</option>";
                                   });
                                   $('#lesson_id_i').append(div_data);
                                //    console.log()
                               },
                               complete: function () {
                                   $('#lesson_id_i').removeClass('dropdownloading');
                               }
                           });
                       }
           });
   
           $(document).on('change', '#lesson_id_i', function (e) {
               lesson_id = $('#lesson_id_i').val();
               
   
                       if (lesson_id != ""  ) {
                           $('#topic_id_i').html("");
                           var base_url = '<?php echo base_url() ?>';
                           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
   
   
                           $.ajax({
                               type: "GET",
                               url: base_url + "admin/lessonplan/getByLesson",
                               data: {'lesson_id': lesson_id},
                               dataType: "json",
                               beforeSend: function () {
                                   $('#topic_id').addClass('dropdownloading');
                               },
                               success: function (data) {
                                   $.each(data, function (i, obj)
                                   {
                                       var sel = "";
                                       
                                       div_data += "<option value=" + obj.id + " " + sel + ">" + obj.name + "</option>";
                                   });
                                   $('#topic_id_i').append(div_data);
                               },
                               complete: function () {
                                   $('#topic_id_i').removeClass('dropdownloading');
                               }
                           });
                       }
           });
       });
   
</script>
<script type="text/javascript">
   $(document).on('click','#masterCheck',function(){
       
       if ($(this).prop("checked")) {
           
           $("input:checkbox[name^='question_']").prop("checked", true);
       
       } else {
           
           $("input:checkbox[name^='question_']").prop("checked", false);
       }
   });
   
   $(document).on('click', '.deleteSelected', function () {
           
       var array_delete = [];
       var $this = $(this);
           
       $.each($("input[name^='question_']:checked"), function () {
           var question_id = $(this).data('questionId');
   
           array_delete.push(question_id);
       });
           
           if (array_delete.length === 0) {
               alert("<?php echo $this->lang->line('no_record_selected'); ?>");
           } else {
               
               if(confirm("<?php echo $this->lang->line('delete_confirm') ?>")) {
               $.ajax({
               type: 'POST',
               url: baseurl + "admin/question/bulkdelete",
               data: {'recordid': array_delete},
               dataType: 'JSON',
               beforeSend: function () {
                   $this.button('loading');
               },
               success: function (data) {
                   if(data.status){
                       successMsg(data.message);
                    table.ajax.reload( null, false );
                   }
                   $this.button('reset');
               },
               error: function (xhr) { // if error occured
                   alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                   $this.button('reset');
               },
               complete: function () {
                   $this.button('reset');
               }
           });
   }
           }
       });
   
    $("#check_all").click(function(){
       $('input:checkbox').not(this).prop('checked', this.checked);
   });
   
    $(".submit_btn").click(function(){
        var input = '';
      $("input:checkbox[name=question]:checked").each(function(){
          // console.log($(this).val());
         input = $("<input>").attr({"type":"hidden","name":"que[]"}).val($(this).val());
           $('#delete_all_form').append(input);    
   });
    //  console.log(input);
       $("#delete_all_form").submit();
    });
   
   
   
</script>
<script type="text/javascript">
   
   
  function initDatatable_que(tableId, ajaxUrl, columns, pageLen, lengthMenu, columnDefs) {

    if ($.fn.DataTable.isDataTable('#' + tableId)) {
        return; // STOP here
    }

    $('#' + tableId).DataTable({
        processing: true,
        serverSide: true,
        ajax: ajaxUrl,
        pageLength: pageLen,
        lengthMenu: lengthMenu,
        columnDefs: columnDefs
    });
}

   
   
   
   /*$(document).on('change', '#class_id', function (e) {
       $('#section_id').html("");
       var class_id = $(this).val();
       getSectionByClass(class_id, section_id);
   });*/
   
   $(document).on('change', '#section_id', function (e) {
           
       class_id   = $("#class_id").val();
       section_id = $("#section_id").val();
       subject_id = $("#search_box").val();
   
       if (class_id != "" && section_id != "" && subject_id != "" ) {
                       
           $('#lesson_id').html("");
           
           var base_url = '<?php echo base_url() ?>';
           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
   
   
           $.ajax({
                   type: "GET",
                   url: base_url + "admin/lessonplan/getBySubject",
                   data: {'class_id': class_id,'section_id' : section_id,'subject_id':subject_id},
                   dataType: "json",
                   beforeSend: function () {
                       
                       $('#lesson_id').addClass('dropdownloading');
                   },
                   success: function (data) {
                       
                       $.each(data, function (i, obj)
                       {
                           var sel = "";
                           if (lesson_id == obj.id) {
                               sel = "selected";
                           }
                           div_data += "<option value=" + obj.id + " " + sel + ">" + obj.name + "</option>";
                       });
                       
                       $('#lesson_id').append(div_data);
                   },
                   complete: function () {
                       
                       $('#lesson_id').removeClass('dropdownloading');
                   }
           });
       }
   });
   
   $(document).on('change', '#lesson_id', function (e) {
       
       lesson_id = $('#lesson_id').val();

       if (lesson_id != ""  ) {
           
           $('#topic_id').html("");
           var base_url = '<?php echo base_url() ?>';
           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
   
   
           $.ajax({
                   type: "GET",
                   url: base_url + "admin/lessonplan/getByLesson",
                   data: {'lesson_id': lesson_id},
                   dataType: "json",
                   beforeSend: function () {
                       $('#topic_id').addClass('dropdownloading');
                   },
                   success: function (data) {
                       
                       $.each(data, function (i, obj){
   
                           var sel = "";
                           if (topic_id == obj.id) {
                               
                               sel = "selected";
                           }
   
                           div_data += "<option value=" + obj.id + " " + sel + ">" + obj.name + "</option>";
                       });
                       
                       $('#topic_id').append(div_data);
                   },
                   complete: function () {
                       
                       $('#topic_id').removeClass('dropdownloading');
                   }
           });
       }
   
   });
   
   $(document).on('click', '.post_search_submit', function (event) {
   
       event.preventDefault();
   
       var formData = $('#searchFilterForm').serialize();
   
       $.ajax({
                   type: "POST",
                   url: base_url + "admin/question/getFilterQuestions",
                   data: formData,
                   beforeSend: function () {
                       
                       $('.post_search_submit').addClass('dropdownloading');
                   },
                   success: function (response) {
                       
                    //    console.log( response );
   
                       $("#ajax-result").html('').html(response);
   
                       /*var questionList = response.questionList;
   
                       var dataTable = $('.example').DataTable();
   
                       // Loop through the data using a forEach loop
                       questionList.forEach(function (item) {
                           
                           var rowData = [
                               item.image,
                               item.id,
                               item.subject_id,
                               item.lesson_name,
                               item.topic_id,
                               item.class_id,
                               item.section_id,
                               item.question_type,
                               item.level,
                               item.question,
                           ];
   
                           dataTable.row.add(rowData).draw(false);
                       });*/
                   },
                   complete: function () {
                       
                       $('.post_search_submit').removeClass('dropdownloading');
                   }
       });
   
   });
   
</script>
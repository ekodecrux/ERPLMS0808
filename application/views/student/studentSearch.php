<?php
   $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
   ?>
<style type="text/css">
   @media print{ .no-print, .no-print * {display: none !important;} }
   button#send-login-details { margin-top: 6px; }
</style>
<div class="content-wrapper">
   <!-- Modal -->
   <div class="modal fade" id="exampleModal_4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
         <div class="modal-content">
            <form >
               <input type="hidden" id="stud_id_for_scholler_form" value=""  name="stud_id">
               <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Schooler Form</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                  </button>
               </div>
               <div class="modal-body">
                  <div class="form-group">
                     <label>Working Days</label>
                     <input type="text" name="working_days" class="form-control" required id="working_days">
                  </div>
                  <div class="form-group">
                     <label>Present Days</label>
                     <input type="text" name="present_days" class="form-control" required  id="present_days" >
                  </div>
                  <div class="form-group">
                     <label>Conduct </label>
                     <input type="text" name="conduct" class="form-control" required id="conduct" >
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="button" id="add_scholler_form" class="btn btn-primary">Save changes</button>
               </div>
            </form>
         </div>
      </div>
   </div>
   <div class="modal fade" id="exampleModal_5" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
         <div class="modal-content">
            <form action="generate_gate_pass" method="post">
               <input type="hidden" name="g_sid" id="g_sid" value="">
               <input type="hidden" id="stud_id_for_scholler_form" value=""  name="stud_id">
               <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel"> Generate GatePass </h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                  </button>
               </div>
               <div class="modal-body">
                  <div class="form-group">
                     <label>Date</label>
                     <input type="date"  required name="g_date" class="form-control" required id=g_date>
                  </div>
                  <div class="form-group">
                     <label>Time</label>
                     <input type="time" required name="g_time" class="form-control" required  id="g_time" >
                  </div>
                  <div class="form-group">
                     <label>Reason </label>
                     <input type="text" required name="g_reason" class="form-control" required id="g_reason" >
                  </div>
                  <div class="form-group">
                     <label>Allow With (Person Name) </label>
                     <input type="text" required name="g_with" class="form-control" required id="g_reason" >
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <input type="submit" id="" class="btn btn-primary" value="Generate" />
               </div>
            </form>
         </div>
      </div>
   </div>
   <!-- Modal -->
   <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
         <div class="modal-content">
            <form >
               <input type="hidden" id="stud_id" value=""  name="stud_id">
               <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                  </button>
               </div>
               <div class="modal-body">
                  <div class="form-group">
                     <label>New Password</label>
                     <input type="text" name="new_password" class="form-control" id="new_password">
                  </div>
                  <div class="form-group">
                     <label>Repeat Password</label>
                     <input type="text" name="rep_password" class="form-control"  id="rep_password" >
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="button" id="sbmit_change" class="btn btn-primary">Save changes</button>
               </div>
            </form>
         </div>
      </div>
   </div>
   <div class="modal fade" id="exampleModal_1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
         <div class="modal-content">
            <form >
               <input type="hidden" id="stud_id_1" value=""  name="stud_id_1">
               <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                  </button>
               </div>
               <div class="modal-body">
                  <div class="form-group">
                     <label>New Password</label>
                     <input type="text" name="new_password_1" class="form-control" id="new_password_1">
                  </div>
                  <div class="form-group">
                     <label>Repeat Password</label>
                     <input type="text" name="rep_password_1" class="form-control"  id="rep_password_1" >
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="button" id="sbmit_change_1" class="btn btn-primary">Save changes</button>
               </div>
            </form>
         </div>
      </div>
   </div>
   <section class="content-header">
      <h1>
         <i class="fa fa-user-plus"></i> 
         <?php echo $this->lang->line('student_information'); ?> 
         <small><?php echo $this->lang->line('student1'); ?></small>
      </h1>
   </section>
   <!-- Main content -->
   <section class="content">
      <div class="row">
         <div class="col-md-12">
            <div class="box box-primary">
               <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-search"></i> Student Details:</h3>
               </div>
               <div class="box-body">
                  <?php if ($this->session->flashdata('msg')) { ?> 
                  <div class="alert alert-success">  <?php echo $this->session->flashdata('msg') ?> </div>
                  <?php } ?>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="row">
                           <form role="form" action="<?php echo site_url('student/search') ?>" method="post" class="">
                              <?php echo $this->customlib->getCSRF(); ?>
                              <div class="col-sm-6">
                                 <div class="form-group">
                                    <label><?php echo $this->lang->line('class'); ?></label> 
                                    <small class="req"> </small> 
                                    <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                       <option value=""><?php echo $this->lang->line('all_classes'); ?></option>
                                       <?php
                                          foreach ($classlist as $class) {
                                              ?>
                                       <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                       <?php
                                          $count++;
                                          }
                                          ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                 </div>
                              </div>
                              <div class="col-sm-6">
                                 <div class="form-group">
                                    <label><?php echo $this->lang->line('section'); ?></label>
                                    <select  id="section_id" name="section_id" class="form-control" >
                                       <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                 </div>
                              </div>
                              <div class="col-sm-12">
                                 <div class="form-group">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>
                     <!--./col-md-6-->
                     <div class="col-md-6">
                        <div class="row">
                           <form role="form" action="<?php echo site_url('student/search') ?>" method="post" class="">
                              <?php echo $this->customlib->getCSRF(); ?>
                              <div class="col-sm-12">
                                 <div class="form-group">
                                    <label><?php echo $this->lang->line('search_by_keyword'); ?></label>
                                    <input type="text" name="search_text" class="form-control" value="<?php  echo set_value('search_text'); ?>"   placeholder="<?php echo $this->lang->line('search_by_student_name'); ?>">
                                 </div>
                              </div>
                              <div class="col-sm-12">
                                 <div class="form-group">
                                    <button type="submit" name="search" value="search_full" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>
                     <!--./col-md-6-->
                  </div>
                  <!--./row-->
               </div>
               <?php
                  if (isset($resultlist)) {
                      ?>
               <div class="nav-tabs-custom border0 navnoshadow">
                  <div class="box-header ptbnull"></div>
                  <ul class="nav nav-tabs">
                     <li class="active">
                        <a href="#tab_1" data-toggle="tab" aria-expanded="true">
                        <i class="fa fa-list"></i> 
                        <?php echo $this->lang->line('list'); ?>  
                        <?php echo $this->lang->line('view'); ?>
                        </a>
                     </li>
                     <li class="">
                        <a href="#tab_2" data-toggle="tab" aria-expanded="false">
                        <i class="fa fa-newspaper-o"></i> 
                        <?php echo $this->lang->line('details'); ?> 
                        <?php echo $this->lang->line('view'); ?>
                        </a>
                     </li>
                     <li>
                        <button id="send-login-details" class="btn btn-primary pull-right btn-sm">
                        Send Login Detail
                        </button>
                     </li>
                  </ul>
                  <div class="tab-content">
                     <div class="download_label"><?php echo $title; ?></div>
                     <div class="tab-pane active table-responsive no-padding" id="tab_1">
                        <table class="table table-striped table-bordered table-hover example" cellspacing="0" width="100%">
                           <thead>
                              <tr>
                                 <th><input type="checkbox" id="checkAll" name="">Select All</th>
                                 <th>Sr.</th>
                                 <th><?php echo $this->lang->line('admission_no'); ?></th>
                                 <th><?php echo $this->lang->line('student_name'); ?></th>
                                 <th><?php echo $this->lang->line('class'); ?></th>
                                 <?php if ($sch_setting->father_name) {  ?>
                                 <th><?php echo $this->lang->line('father_name'); ?></th>
                                 <?php } ?>
                                 <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                 <th><?php echo $this->lang->line('gender'); ?></th>
                                 <?php if ($sch_setting->category) {
                                    ?>
                                 <?php if ($sch_setting->category) {  ?>
                                 <th><?php echo $this->lang->line('category'); ?></th>
                                 <?php }
                                    } if ($sch_setting->mobile_no) {
                                      ?>
                                 <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                 <th><?php echo "Aadhar No"; ?></th>
                                 <th><?php echo "Apaar Id"; ?></th>
                                 <th><?php echo "Pen No."; ?></th>
                                 <th><?php echo $this->lang->line('transport'); ?></th>   <!-- ADD THIS LINE 26-03-->
                                 <th><?php echo $this->lang->line('hostel'); ?></th>       <!-- ADD THIS LINE 26-03-->
                                 <?php 
                                    }
                                        if (!empty($fields)) {
                                    
                                            foreach ($fields as $fields_key => $fields_value) {
                                                ?>
                                 <th><?php echo $fields_value->name; ?></th>
                                 <?php
                                    } 
                                    }
                                    ?>
                                 <th class="text-right" width="300px"><?php echo $this->lang->line('action'); ?></th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 if (empty($resultlist)) {
                                      ?>
                              <?php
                                 } else {
                                     
                                     $count = 1;
                                     foreach ($resultlist as $student) { 
                                 ?>
                              <tr>
                                 <td><input type="checkbox" class="checkbox" value="<?php echo $student['id']; ?>"></td>
                                 <td><?php echo $count; ?></td>
                                 <td><?php echo $student['admission_no']; ?></td>
                                 <td> 
                                    <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>" target="_blank"><?php echo $this->customlib->getFullName($student['firstname'],$student['middlename'],$student['lastname'],$sch_setting->middlename,$sch_setting->lastname); ?>
                                    </a>
                                 </td>
                                 <td><?php echo $student['class'] . "(" . $student['section'] . ")" ?></td>
                                 <?php if ($sch_setting->father_name) {  ?>
                                 <td><?php echo $student['father_name']; ?></td>
                                 <?php }?>
                                 <td><?php
                                    if ($student["dob"] != null && $student["dob"]!='0000-00-00') {
                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob']));
                                    }
                                    ?></td>
                                 <td><?php echo $student['gender']; ?></td>
                                 <?php if ($sch_setting->category) {  ?>
                                 <td><?php echo $student['category']; ?></td>
                                 <?php } if ($sch_setting->mobile_no) {  ?>
                                 <td><?php echo $student['mobileno']; ?></td>
                                 <td><?php echo $student['aadhaarno']; ?></td>
                                 <td><?php echo $student['aapaarid']; ?></td>
                                 <td><?php echo $student['penno']; ?></td>
                                 <!-- added on 30/03/26 -->
                                 <td><?php echo isset($student['transport_status']) ? $student['transport_status'] : 'No'; ?></td>   
                                 <td><?php echo isset($student['hostel_status']) ? $student['hostel_status'] : 'No'; ?></td>
                                 <!-- end -->
                                 <?php }
                                    if (!empty($fields)) {
                                    
                                        foreach ($fields as $fields_key => $fields_value) {
                                              $display_field=$student[$fields_value->name];
                                      if($fields_value->type == "link"){
                                    $display_field= "<a href=".$student[$fields_value->name]." target='_blank'>".$student[$fields_value->name]."</a>";
                                    
                                    }
                                            ?>
                                 <td>
                                    <?php echo $display_field; ?>
                                 </td>
                                 <?php
                                    }
                                    }
                                    ?>
                                 <td class="">
                                    <!--
                                       <a aria-expanded="true" data-toggle="modal" data-target="#exampleModal_4" class="btn btn-xs schooler_form" stud_id = "<?php //echo $student['id'] ?>"  title="Schooler Form" >
                                          <p style="background-color: #008CBA; color: white;border-radius: 12px;border: none;padding: 2px 6px 3px 6px;" class="button">Schooler Form</p>
                                       </a>
                                       -->
                                    <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>" class="btn btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('show'); ?>"  target="_blank" style="background-color:#008CBA;color:white;border-radius:12px;border:none;padding:2px 8px 3px 8px;margin:3px;">
                                       View
                                    </a>
                                    <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) { ?>

                                    <a href="<?php echo base_url(); ?>studentfee/addfee/<?php echo $student['student_session_id'] ?>" class="btn btn-xs" data-toggle="tooltip" title="" data-original-title="<?php echo $this->lang->line('add_fees'); ?>" target="_blank" style="background-color: red; color: white;border-radius: 12px;border: none;padding:2px 8px 3px 8px;margin:3px;">
                                        Deposit Fee <?php echo $currency_symbol; ?>
                                    </a>
                                    
                                    <?php }
                                    
                                    if ($this->rbac->hasPrivilege('routes', 'can_view')) { ?>

                                    <a href="<?php echo base_url(); ?>admin/usertransport/index/<?php echo $student['id'] ?>" class="btn btn-xs" data-toggle="tooltip" title="" target="_blank" style="background-color: black; color: white;border-radius: 12px;border: none;padding:2px 8px 3px 8px;margin:3px;">
                                        Transport Assign
                                    </a>

                                    <a href="<?php echo base_url(); ?>admin/userhostel/index/<?php echo $student['id'] ?>" class="btn btn-xs" data-toggle="tooltip" title="" target="_blank" style="background-color:orange;color:white;border-radius:12px;border:none;padding:2px 8px 3px 8px;margin:3px;">
                                        Hostel Assign
                                        <!--Hostel Assign -->
                                    </a>
                                    
                                    <?php } ?> 

                                    <a aria-expanded="true"  data-toggle="modal" data-target="#exampleModal_5" class="btn btn-xs generate_gate_pass_btn" stud_id = "<?php echo $student['id'] ?>"  title="Schooler Form" style="background-color:#008CBA;color:white;border-radius:12px;border:none;padding:2px 8px 3px 8px;margin:3px;">
                                       Gatepass
                                    </a>
                                    
                                    <?php if ($this->rbac->hasPrivilege('student', 'can_edit')) { ?>
                                    
                                    <a href="<?php echo base_url(); ?>student/edit/<?php echo $student['id'] ?>" class="btn btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>" target="_blank" style="background-color: green; color: white;border-radius: 12px;border: none;padding:2px 8px 3px 8px;margin:3px;">
                                        Edit
                                    </a>
                                    
                                    <?php } ?>
<!-- added on 18/12/25 -->
                                    <!-- <a  aria-expanded="true" data-toggle="modal" data-target="#exampleModal" class="btn btn-xs parent_password" stud_id = "<?php echo $student['id'] ?>"  title="Change Parent Password" style="background-color: #008CBA; color: white;border-radius: 12px;border: none;padding:2px 8px 3px 8px;margin:3px;">
                                       Change Password
                                    </a> -->
                                    <a  aria-expanded="true" data-toggle="modal" data-target="#exampleModal" class="btn btn-xs parent_password" stud_id = "<?php echo $student['id'] ?>"  title="Change Parent Password" style="background-color: #008CBA; color: white;border-radius: 12px;border: none;padding:2px 8px 3px 8px;margin:3px;">
                                       Change Student Password
                                    </a>
                                    
                                       <a aria-expanded="true" data-toggle="modal" data-target="#exampleModal_1" class="btn btn-xs stud_password" stud_id = "<?php echo $student['id'] ?>"
  title="Change Student Password" >
                                           <p style="background-color: #008CBA; color: white;border-radius: 12px;border: none;padding: 2px 6px 3px 6px;" class="button">Change parent Password</p>
                                       </a>
                                       <!-- //end -->
                                    <!--
                                       <a aria-expanded="true" data-toggle="modal" data-target="#exampleModal_1" class="btn btn-xs stud_password" stud_id = "<?php //echo $student['id'] ?>"  title="Change Student Password" >
                                           <p style="background-color: #008CBA; color: white;border-radius: 12px;border: none;padding: 2px 6px 3px 6px;" class="button">Change Student Password</p>
                                       </a> -->
                                 </td>
                              </tr>
                              <?php
                                 $count++;
                                 }
                                 }
                                 ?>
                           </tbody>
                        </table>
                     </div>
                     <div class="tab-pane" id="tab_2">
                        <?php if (empty($resultlist)) {
                           ?>
                        <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?></div>
                        <?php
                           } else {
                               $count = 1;
                               foreach ($resultlist as $student) {
                           
                                   if (empty($student["image"])) {
                                       if($student['gender']=='Female'){
                                                        $image= "uploads/student_images/default_female.jpg";
                                                   }else{
                                                        $image ="uploads/student_images/default_male.jpg";
                                                   }
                                   } else {
                                       $image = $student['image'];
                                   }
                                   ?>
                        <div class="carousel-row">
                           <div class="slide-row">
                              <div id="carousel-2" class="carousel slide slide-carousel" data-ride="carousel">
                                 <div class="carousel-inner">
                                    <div class="item active">
                                       <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>"> 
                                       <?php if($sch_setting->student_photo){ ?><img class="img-responsive img-thumbnail width150" alt="<?php echo $student["firstname"] . " " . $student["lastname"] ?>" src="<?php echo base_url() . $image; ?>" alt="Image"><?php } ?></a>
                                    </div>
                                 </div>
                              </div>
                              <div class="slide-content">
                                 <h4><a href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>"> <?php echo $this->customlib->getFullName($student['firstname'],$student['middlename'],$student['lastname'],$sch_setting->middlename,$sch_setting->lastname); ?></a></h4>
                                 <div class="row">
                                    <div class="col-xs-6 col-md-6">
                                       <address>
                                          <strong><b><?php echo $this->lang->line('class'); ?>: </b><?php echo $student['class'] . "(" . $student['section'] . ")" ?></strong><br>
                                          <b><?php echo $this->lang->line('admission_no'); ?>: </b><?php echo $student['admission_no'] ?><br/>
                                          <b><?php echo $this->lang->line('date_of_birth'); ?>:
                                          <?php if ($student["dob"] != null && $student["dob"]!='0000-00-00') { echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob'])); } ?><br>
                                          <b><?php echo $this->lang->line('gender'); ?>:&nbsp;</b><?php echo $student['gender'] ?><br>
                                       </address>
                                    </div>
                                    <div class="col-xs-6 col-md-6">
                                       <b><?php echo $this->lang->line('local_identification_no'); ?>:&nbsp;</b><?php echo $student['samagra_id'] ?><br>
                                       <?php if($sch_setting->guardian_name){ ?>
                                       <b><?php echo $this->lang->line('guardian_name'); ?>:&nbsp;</b><?php echo $student['guardian_name'] ?><br>
                                       <?php } if($sch_setting->guardian_name){ ?>
                                       <b><?php echo $this->lang->line('guardian_phone'); ?>: </b> <abbr title="Phone"><i class="fa fa-phone-square"></i>&nbsp;</abbr> <?php echo $student['guardian_phone'] ?><br> <?php } ?>
                                       <b><?php echo $this->lang->line('current_address'); ?>:&nbsp;</b><?php echo $student['current_address'] ?> <?php echo $student['city'] ?><br>
                                    </div>
                                 </div>
                              </div>
                              <div class="slide-footer">
                                 <span class="pull-right buttons">
                                 <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('show'); ?>" >
                                 <i class="fa fa-reorder"></i>
                                 </a>
                                 <?php
                                    if ($this->rbac->hasPrivilege('student', 'can_edit')) {
                                        ?>
                                 <a href="<?php echo base_url(); ?>student/edit/<?php echo $student['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                 <i class="fa fa-pencil"></i>
                                 </a>
                                 <?php
                                    }
                                    if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) {
                                        ?>
                                 <a href="<?php echo base_url(); ?>studentfee/addfee/<?php echo $student['id'] ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="" data-original-title="<?php echo $this->lang->line('add_fees'); ?>">    
                                 <?php echo $currency_symbol; ?>
                                 </a>
                                 <?php } ?>
                                 </span>
                              </div>
                           </div>
                        </div>
                        <?php
                           }
                           $count++;
                           }
                           ?>
                     </div>
                  </div>
               </div>
            </div>
            <!--./box box-primary -->   
            
            <?php } ?>

         </div>
      </div>
   </section>
</div>
<script type="text/javascript">
    
    function getSectionByClass(class_id, section_id) {
        
        if (class_id != "" && section_id != "") {
           
           $('#section_id').html("");
           var base_url = '<?php echo base_url() ?>';
           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            
            $.ajax({
                    type: "GET",
                    url: base_url + "sections/getByClass",
                    data: {'class_id': class_id},
                    dataType: "json",
                    success: function (data) {
                       
                        $.each(data, function (i, obj){
                            
                            var sel = "";
                            if (section_id == obj.section_id) {
                               sel = "selected";
                            }
                            
                            div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                        
                        });
                        
                        $('#section_id').append(div_data);
                    }
            });
       }
    }
    
    $(document).ready(function () {
   
        $("#generate_gate_pass").click(function(){
            var g_date = $("#g_date").val();
            var g_time = $("#g_time").val();
            var g_reason = $("#g_reason").val();
        });
   
        $(".schooler_form").click(function(){
            
            var stud_id = $(this).attr('stud_id');
            $("#stud_id_for_scholler_form").val(stud_id);
   
            $.ajax({
                    type: "POST",
                    url: base_url + "student/check_schooler_form",
                    dataType: "json",
                    data: {'stud_id': stud_id},
                    success: function (data) {
   
                        if(data != ""){
                      
                            $("#working_days").val(data.working_days);
                            $("#present_days").val(data.present_days);
                            $("#conduct").val(data.conduct);
                        }
                    }
            });
        })
   
        $("#add_scholler_form").click(function(){
   
            var stud_id      = $("#stud_id_for_scholler_form").val();
            var conduct      = $("#conduct").val();
            var working_days = $("#working_days").val();
            var present_days = $("#present_days").val();
   
            $.ajax({
                    type: "POST",
                    url: base_url + "student/save_schooler_form",
                    data: {'stud_id': stud_id,conduct:conduct,working_days:working_days,present_days:present_days},
                    success: function (data) {
                        
                        location.reload(true);
                    }
            });
        });
   
   
        $(".generate_gate_pass_btn").click(function(){
            var g_sid = $(this).attr('stud_id');
            $("#g_sid").val(g_sid);
        });
     
        $(".parent_password").click(function(){
            var stud_id = $(this).attr('stud_id');
            $("#stud_id").val(stud_id);
        });
   
        $("#sbmit_change").click(function(){
           
           var new_p = $("#new_password").val();
           var rep_p = $("#rep_password").val();
           var student_id = $("#stud_id").val();
           base_url = '<?php echo base_url() ?>';
           var url = base_url + "student/change_stud_password";
        
           if(rep_p == new_p){
               
               $.ajax({
                        type:"POST",
                        url: url ,
                        data:{new_p:new_p,student_id:student_id},
                        success:function(data){
                       
                            alert("password change successfully!");
                            $('#exampleModal').modal('hide');
                        }
               });
           
            }else{
               
               alert('Password and Repeat password are not same...!!!');
            }
   
        });
   
        $(".stud_password").click(function(){
            var stud_id = $(this).attr('stud_id');
            $("#stud_id_1").val(stud_id);
        });
   
        $("#sbmit_change_1").click(function(){
           
           var new_p = $("#new_password_1").val();
           var rep_p = $("#rep_password_1").val();
           var student_id = $("#stud_id_1").val();
           base_url = '<?php echo base_url() ?>';
           //var url = base_url + "student/change_stud_password";
            var url = base_url + "student/change_parent_password";
        
           if(rep_p == new_p){
                
                $.ajax({
                        type:"POST",
                        url: url ,
                        data:{new_p:new_p,student_id:student_id},
                        success:function(data){
                            alert("password change successfully!");
                            $('#exampleModal_1').modal('hide');
                        }
               });
           
            }else{
               
               alert('Password and Repeat password are not same');
            }
   
   
        });
   
   
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        
        getSectionByClass(class_id, section_id);
        
        $(document).on('change', '#class_id', function (e) {
           
           $('#section_id').html("");
           
           var class_id = $(this).val();
           var base_url = '<?php echo base_url() ?>';
           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                   $.each(data, function (i, obj)
                   {
                       div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                   });
                   $('#section_id').append(div_data);
                }
            });
        });
   
   
    });

</script>
<script type="text/javascript">
    
    $(document).ready(function() {
   
       // When the "Check All" checkbox is clicked
       $("#checkAll").click(function() {
           // Check or uncheck all checkboxes with the class "checkbox" based on the "Check All" checkbox's state
           $(".checkbox").prop("checked", $(this).prop("checked"));
       });
       
       // When any checkbox with the class "checkbox" is clicked
       $(".checkbox").click(function() {
           // If all checkboxes with the class "checkbox" are checked, check the "Check All" checkbox; otherwise, uncheck it
           if ($(".checkbox:checked").length === $(".checkbox").length) {
               $("#checkAll").prop("checked", true);
           } else {
               $("#checkAll").prop("checked", false);
           }
       });
   
       $("#send-login-details").click(function() {
           
           var checkedItems = []; // Initialize an empty array to store checked items
           
           // Iterate through each checkbox with the class "checkbox"
           $(".checkbox:checked").each(function() {
               
               checkedItems.push($(this).val()); // Add the value of each checked checkbox to the array
           });
   
   
           // Convert the array to a JSON string
               var jsonData = JSON.stringify(checkedItems);
   
               var base_url = '<?php echo base_url() ?>';
   
               $.ajax({
                       url: base_url + "student/send_bulk_detail", // Replace with your server-side script
                       method: "POST",
                       data: {studentList: jsonData}, // Send the JSON data as 'data' parameter
                       dataType: "json",
                       success: function(response) {
                           
                           console.log(response.status); // Handle the server's response
   
                           if (response.status==true) {
   
                               successMsg('<?php echo $this->lang->line('message_successfully_sent'); ?>');
   
                           }else{
   
                               alert('Message sending failed.');
                           }
                       },
                       error: function(xhr, status, error) {
                           //console.error(status, error); // Handle errors
                       }
               });
   
       });
   
   });
   
   function send_detail_ajax(checkedStudentIds){
   
       // Convert the array to a JSON string
       //var jsonArray = JSON.stringify(checkedStudentIds);
   
       // $.ajax({
       //         url: "<?php //echo base_url('student/send_bulk_detail'); ?>", // Replace with your API endpoint
       //         method: "POST",
       //         data : {"studentIds" : jsonArray}
       //         success: function(data) {
   
       //                 console.log(data);
                       
       //                 // Handle the successful response
       //                 //$("#result").html("<h2>Title: " + data.title + "</h2><p>Body: " + data.body + "</p>");
       //         },
       //         error: function(xhr, status, error) {
                       
       //                 // Handle errors
       //                 //$("#result").html("<p>Error: " + status + "</p><p>" + error + "</p>");
       //         }
       // });
   }
   
</script>
<style type="text/css">
    span.label.label-success { text-transform: uppercase; }
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="pull-right box-tools impbtntitle">
                        
                        <?php if ($this->rbac->hasPrivilege('import_student', 'can_view')) { ?>
                            
                            <!-- <a href="javascript:void(0);" class="print-blank-selected">
                                <button class="btn btn-primary btn-sm">
                                    <i class="fa fa-download"></i> 
                                    Download Admission Form
                                </button>
                            </a> -->

                            <a href="<?php echo site_url('student/import') ?>">
                                <button class="btn btn-primary btn-sm">
                                    <i class="fa fa-upload"></i> 
                                    <?php echo $this->lang->line('import_student'); ?>
                                </button>
                            </a>
                            
                        <?php } ?>

                    </div>
                    <form id="form1" action="<?php echo site_url('student/create') ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">    
                                           

                        <div class="">
                            <div class="bozero">
                                <h4 class="pagetitleh-whitebg"><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('admission'); ?> </h4>
                                <div class="around10">
                                    <?php if ($this->session->flashdata('msg')) { ?>
                                        <?php echo $this->session->flashdata('msg') ?>
                                    <?php } ?>
                                    <?php if (isset($error_message)) { ?>
                                        <div class="alert alert-warning"><?php echo $error_message; ?></div>
                                        
                                    <?php } ?>
                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <input type="hidden" name="sibling_name" value="<?php echo set_value('sibling_name'); ?>" id="sibling_name_next">
                                    <div id="hidden-inputs"></div>
                                    <!-- <input type="text" name="sibling_id" value="<?php //echo set_value('sibling_id', 0); ?>" id="sibling_id"> -->

                                    <div class="row">
                                        <?php if (!$adm_auto_insert) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('admission_no'); ?></label> <small class="req"> *</small>

                                                    <input autofocus="" id="admission_no" name="admission_no" placeholder="" type="text" class="form-control"  value="<?php echo set_value('admission_no'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('admission_no'); ?></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if ($sch_setting->roll_no) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('roll_no'); ?></label>
                                                    <input id="roll_no" name="roll_no" placeholder="" type="text" class="form-control"  value="<?php echo set_value('roll_no'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('roll_no'); ?></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                                <select  id="class_id" name="class_id" class="form-control"  >
                                                     <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($classlist as $class) {
                                                        ?>
                                                        <option value="<?php echo $class['id'] ?>"<?php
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
                                        </div>
                                        <div class="col-md-3">

                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                                <select  id="section_id" name="section_id" class="form-control" >
                                                    <option value=""   ><?php echo $this->lang->line('select'); ?></option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('first_name'); ?></label><small class="req"> *</small>
                                                <input id="firstname" name="firstname" placeholder="" type="text" class="form-control"  value="<?php echo set_value('firstname'); ?>" />
                                                <span class="text-danger"><?php echo form_error('firstname'); ?></span>
                                            </div>
                                        </div>
                                        <?php if ($sch_setting->middlename) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('middle_name'); ?></label>
                                                    <input id="middlename" name="middlename" placeholder="" type="text" class="form-control"  value="<?php echo set_value('middlename'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('middlename'); ?></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if ($sch_setting->lastname) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('last_name'); ?></label>
                                                    <input id="lastname" name="lastname" placeholder="" type="text" class="form-control"  value="<?php echo set_value('lastname'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('lastname'); ?></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputFile"> <?php echo $this->lang->line('gender'); ?></label>
                                                <select class="form-control" name="gender">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($genderList as $key => $value) {
                                                        ?>
                                                        <option value="<?php echo $key; ?>" <?php
                                                        if (set_value('gender') == $key) {
                                                            echo "selected";
                                                        }
                                                        ?>><?php echo $value; ?></option>
                                                                <?php
                                                            }
                                                            ?>
                                                </select>
                                                <!-- <span class="text-danger"><?php //echo form_error('gender'); ?></span> -->
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('date_of_birth'); ?></label>
                                                <input id="dob" name="dob" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('dob'); ?>" />
                                                <span class="text-danger"><?php echo form_error('dob'); ?></span>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Aadhaar no.</label>
                                                <input id="aadhaarno" name="aadhaarno" placeholder="" type="text" class="form-control "  value="<?php echo set_value('aadhaarno'); ?>" />
                                                <span class="text-danger"><?php echo form_error('aadhaarno'); ?></span>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Pen No.</label>
                                                <input id="penno" name="penno" placeholder="" type="text" class="form-control "  value="<?php echo set_value('penno'); ?>" />
                                                <span class="text-danger"><?php echo form_error('penno'); ?></span>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Aapaar ID</label>
                                                <input id="aapaarid" name="aapaarid" placeholder="" type="text" class="form-control "  value="<?php echo set_value('aapaarid'); ?>" />
                                                <span class="text-danger"><?php echo form_error('aapaarid'); ?></span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <?php if ($sch_setting->category) { ?>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('category'); ?></label>
                                                    <select  id="category_id" name="category_id" class="form-control" >
                                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                        <?php foreach ($categorylist as $category) { ?>
                                                            <option value="<?php echo $category['id'] ?>" <?php
                                                            if (set_value('category_id') == $category['id']) {
                                                                echo "selected=selected";
                                                            }
                                                            ?>><?php echo $category['category'] ?></option>
        <?php $count++;
    }
    ?>
    
                                                    </select>
                                                    <span class="text-danger"><?php echo form_error('category_id'); ?></span>
                                                </div>
                                            </div>

                                             <!-- added on 29/05/26 -->
<!--                                            <?php } if ($sch_setting->cast) { ?>-->
                                            
<!--                                           <div class="col-md-2">-->
<!--    <div class="form-group">-->
<!--        <label for="exampleInputEmail1"><?php echo $this->lang->line('cast'); ?></label>-->

<!--        <select id="cast" name="cast" class="form-control">-->
<!--            <option value="">Select</option>-->
<!--        </select>-->

<!--        <span class="text-danger"><?php echo form_error('cast'); ?></span>-->
<!--    </div>-->
<!--</div>-->

                                            <!-- <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('cast'); ?></label>
                                                    <input id="cast" name="cast" placeholder="" type="text" class="form-control"  value="<?php echo set_value('cast'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('cast'); ?></span>
                                                </div>
                                            </div> -->
  <?php } if ($sch_setting->cast) { ?>
                                            
                                           <div class="col-md-2">
    <div class="form-group">
        <label for="exampleInputEmail1"><?php echo $this->lang->line('cast'); ?></label>
        <select id="cast" name="cast" class="form-control">
            <option value="">Select</option>
        </select>

        <span class="text-danger"><?php echo form_error('cast'); ?></span>
    </div>
</div>
<div class="col-md-2">
    <div class="form-group">
        <label>Sub Caste</label>
        <input type="text"
               name="sub_caste"
               id="sub_caste"
               class="form-control"
               value="<?php echo set_value('sub_caste'); ?>">

        <span class="text-danger">
            <?php echo form_error('sub_caste'); ?>
        </span>
    </div>
</div>
<div class="col-md-2">
    <div class="form-group">
        <label>Mother Tongue</label>

        <select name="mother_tongue" id="mother_tongue" class="form-control">
            <option value="">Select</option>
            <option value="Telugu">Telugu</option>
            <option value="Hindi">Hindi</option>
            <option value="English">English</option>
            <option value="Tamil">Tamil</option>
            <option value="Kannada">Kannada</option>
            <option value="Malayalam">Malayalam</option>
            <option value="Marathi">Marathi</option>
            <option value="Urdu">Urdu</option>
            <option value="Punjabi">Punjabi</option>
            <option value="Bengali">Bengali</option>
            <option value="Gujarati">Gujarati</option>
            <option value="Other">Other</option>
        </select>
    </div>
</div>
<div class="col-md-2">
    <div class="form-group">
        <label>Identification Mark 1</label>
        <input type="text"
               name="identification_mark1"
               class="form-control"
               value="<?php echo set_value('identification_mark1'); ?>">
    </div>
</div>
<div class="col-md-2">
    <div class="form-group">
        <label>Identification Mark 2</label>
        <input type="text"
               name="identification_mark2"
               class="form-control"
               value="<?php echo set_value('identification_mark2'); ?>">
    </div>

</div>
<div class="col-md-2">
    <div class="form-group">
        <label>First Language</label>
        <select name="first_language" class="form-control">
            <option value="">Select</option>
            <option value="Telugu">Telugu</option>
            <option value="Hindi">Hindi</option>
            <option value="English">English</option>
            <option value="Tamil">Tamil</option>
            <option value="Kannada">Kannada</option>
            <option value="Urdu">Urdu</option>
        </select>
    </div>
</div>
<div class="col-md-2">
    <div class="form-group">
        <label>Second Language</label>
        <select name="second_language" class="form-control">
            <option value="">Select</option>
            <option value="Telugu">Telugu</option>
            <option value="Hindi">Hindi</option>
            <option value="English">English</option>
            <option value="Tamil">Tamil</option>
            <option value="Kannada">Kannada</option>
            <option value="Urdu">Urdu</option>
        </select>
    </div>
</div>


                                            <!-- end -->
                                             <?php } ?>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">State</label>
                                                    
                                                    <select  id="state_id" name="state_id" class="form-control" >
                                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                        <?php
                                                            foreach ($state as $value) {
                                                                ?>
                                                                    <option value="<?php echo $value['id'] ?>">
                                                                        <?php echo $value['state_name'] ?>
                                                                    </option>

                                                                <?php
                                                            }
                                                         ?>
                                                    </select>




                                                    <span class="text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">City</label>
                                                    
                                                    <select  id="city_id" name="city_id" class="form-control" >
                                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                       
                                                    </select>




                                                    <span class="text-danger"></span>
                                                </div>
                                            </div>

                                            <?php if ($sch_setting->religion) { ?>
                                            
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('religion'); ?></label>
                                                    
                                                    <select  id="religion" name="religion" class="form-control" >
                                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                        <option value="Hindus">Hindus</option>
                                                        <option value="Muslims">Muslims</option>
                                                        <option value="Christians">Christians</option>
                                                        <option value="Sikhs">Sikhs</option>
                                                        <option value="Buddhists">Buddhists</option>
                                                        <option value="Jains">Jains</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                    <span class="text-danger"><?php echo form_error('religion'); ?></span>
                                                </div>
                                            </div>
                                            <!--//adding data nationality 05-06-2026-->
                                           <div class="col-md-2">
    <div class="form-group">
        <label>Nationality</label>
        <input type="text"
               name="nationality"
               class="form-control"
               value="Indian">
    </div>
</div>
<!--//end-->
                                            <?php } if ($sch_setting->mobile_no) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('mobile_no'); ?></label>
                                                    <input id="mobileno" name="mobileno" placeholder="" type="text" class="form-control"  value="<?php echo set_value('mobileno'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
                                                </div>
                                            </div>
                                            <?php } if ($sch_setting->student_email) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('email'); ?></label>
                                                    <input id="email" name="email" placeholder="" type="text" class="form-control"  value="<?php echo set_value('email'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('email'); ?></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="row">
<?php if ($sch_setting->admission_date) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('admission_date'); ?></label>
                                                    <input id="admission_date" name="admission_date" placeholder="" type="text" class="form-control date" />
                                                    <span class="text-danger"><?php echo form_error('admission_date'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->student_photo) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile"><?php echo $this->lang->line('student') . " " . $this->lang->line('photo'); ?></label>
                                                    <div><input class="filestyle form-control" type='file' name='file' id="file" size='20' />
                                                    </div>
                                                    <span class="text-danger"><?php echo form_error('file'); ?></span></div>
                                            </div>
                                            <?php
                                        }
                                        if ($sch_setting->is_blood_group) {
                                            ?>
                                            <div class="col-md-3 col-xs-12">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('blood_group'); ?></label>
                                                        <?php
                                                        ?>
                                                    <select class="form-control" rows="3" placeholder="" name="blood_group">
                                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                                        <?php foreach ($bloodgroup as $bgkey => $bgvalue) {
                                                            ?>
                                                            <option value="<?php echo $bgvalue ?>"><?php echo $bgvalue ?></option>

    <?php } ?>
                                                    </select>

                                                    <span class="text-danger"><?php echo form_error('blood_group'); ?></span>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        if ($sch_setting->is_student_house) {
                                            ?>
                                            <div class="col-md-3 col-xs-12">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('house') ?></label>
                                                    <select class="form-control" rows="3" placeholder="" name="house">
                                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                                        <?php foreach ($houses as $hkey => $hvalue) {
                                                            ?>
                                                            <option value="<?php echo $hvalue["id"] ?>"><?php echo $hvalue["house_name"] ?></option>

    <?php } ?>
                                                    </select>
                                                    <span class="text-danger"><?php echo form_error('house'); ?></span>
                                                </div>
                                            </div>

    <?php
}
?>


                                                <?php if ($sch_setting->student_height) { ?>
                                            <div class="col-md-3 col-xs-12">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('height'); ?></label>
    <?php ?>
                                                    <input type="text" name="height" class="form-control" value="<?php echo set_value('height'); ?>" >
                                                    <span class="text-danger"><?php echo form_error('height'); ?></span>
                                                </div>
                                            </div>
                                                <?php } if ($sch_setting->student_weight) { ?>
                                            <div class="col-md-3 col-xs-12">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('weight'); ?></label>
    <?php ?>
                                                    <input type="text" name="weight" class="form-control" value="<?php echo set_value('weight'); ?>">
                                                    <span class="text-danger"><?php echo form_error('weight'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->measurement_date) { ?>
                                            <div class="col-md-3 col-xs-12">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('measurement_date'); ?></label>
    <?php ?>
                                                    <input type="text" id="measure_date" value="<?php echo set_value('measure_date', date($this->customlib->getSchoolDateFormat())); ?>" name="measure_date" class="form-control date">
                                                    <span class="text-danger"><?php echo form_error('measure_date'); ?></span>
                                                </div>
                                            </div>
<?php } ?>
                                        <div class="col-md-3" style="display:none;">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_discount'); ?></label>
                                                <input id="fees_discount" name="fees_discount" placeholder="" type="text" class="form-control"  value="<?php echo set_value('fees_discount', 0); ?>"  />
                                                <span class="text-danger"><?php echo form_error('fees_discount'); ?></span>
                                            </div>
                                        </div>

                                        <div class="col-md-3 pt25">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <button type="button" class="btn btn-sm mysiblings anchorbtn "><i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?> <?php echo $this->lang->line('sibling'); ?></button>
                                                </div>
                                                <div class="col-md-6">
                                                    <div id='sibling_id' class="pt6">
                                                        <span id="sibling_name">
                                                            <span id="sibling-txt" class="sibling-txt" style="display: none;">Sibling:</span>
                                                            <?php echo set_value('sibling_name'); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <?php echo display_custom_fields('students'); ?>
                                    </div>

                                </div>
                            </div>
                           <?php  if(($sch_setting->father_name) || ($sch_setting->father_phone) || ($sch_setting->father_occupation) || ($sch_setting->father_pic) || ($sch_setting->mother_name) || ($sch_setting->mother_phone) || ($sch_setting->mother_occupation) || ($sch_setting->mother_pic) || ($sch_setting->guardian_name) || ($sch_setting->guardian_occupation) || ($sch_setting->guardian_relation) || ($sch_setting->guardian_phone) || ($sch_setting->guardian_email) || ($sch_setting->guardian_pic) || ($sch_setting->guardian_address)){ ?>
                            <div class="bozero">
                                <h4 class="pagetitleh2"><?php echo $this->lang->line('parent_guardian_detail'); ?></h4>
                                <div class="around10">
                                    <div class="row">
<?php if ($sch_setting->father_name) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('father_name'); ?></label>
                                                    <input id="father_name" name="father_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('father_name'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('father_name'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->father_phone) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('father_phone'); ?></label>
                                                    <input id="father_phone" name="father_phone" placeholder="" type="text" class="form-control"  value="<?php echo set_value('father_phone'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('father_phone'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->father_occupation) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('father_occupation'); ?></label>
                                                    <input id="father_occupation" name="father_occupation" placeholder="" type="text" class="form-control"  value="<?php echo set_value('father_occupation'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('father_occupation'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->father_pic) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile"><?php echo $this->lang->line('father'); ?> <?php echo $this->lang->line('photo'); ?></label>
                                                    <div><input class="filestyle form-control" type='file' name='father_pic' id="file" size='20' />
                                                    </div>
                                                    <span class="text-danger"><?php echo form_error('file'); ?></span></div>
                                            </div>
<?php } ?>
                                    </div>
                                    <div class="row">
<?php if ($sch_setting->mother_name) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('mother_name'); ?></label>
                                                    <input id="mother_name" name="mother_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('mother_name'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('mother_name'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->mother_phone) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('mother_phone'); ?></label>
                                                    <input id="mother_phone" name="mother_phone" placeholder="" type="text" class="form-control"  value="<?php echo set_value('mother_phone'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('mother_phone'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->mother_occupation) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('mother_occupation'); ?></label>
                                                    <input id="mother_occupation" name="mother_occupation" placeholder="" type="text" class="form-control"  value="<?php echo set_value('mother_occupation'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('mother_occupation'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->mother_pic) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile"><?php echo $this->lang->line('mother'); ?> <?php echo $this->lang->line('photo'); ?></label>
                                                    <div><input class="filestyle form-control" type='file' name='mother_pic' id="file" size='20' />
                                                    </div>
                                                    <span class="text-danger"><?php echo form_error('file'); ?></span></div>
                                            </div>
<?php } ?>
                                    </div>
                                    <?php 
                                    if($sch_setting->guardian_name){
                                        ?>
                                        <div class="row">
                                        <div class="form-group col-md-12">
                                            <label><?php echo $this->lang->line('if_guardian_is'); ?>&nbsp;&nbsp;&nbsp;</label>
                                            <label class="radio-inline">
                                                <input type="radio" name="guardian_is" <?php
                                                       echo set_value('guardian_is') == "father" ? "checked" : "";
                                                       ?>   value="father"> <?php echo $this->lang->line('father'); ?>
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="guardian_is" <?php
                                                       echo set_value('guardian_is') == "mother" ? "checked" : "";
                                                       ?>   value="mother"> <?php echo $this->lang->line('mother'); ?>
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="guardian_is" <?php
                                                       echo set_value('guardian_is') == "other" ? "checked" : "";
                                                       ?>   value="other"> <?php echo $this->lang->line('other'); ?>
                                            </label>
                                            <span class="text-danger"><?php echo form_error('guardian_is'); ?></span>
                                        </div>
                                    </div>
                                        <?php
                                    }
                                    ?>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="row">
                                                 <?php 
                                    if($sch_setting->guardian_name){
                                        ?>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_name'); ?></label>
                                                        <input id="guardian_name" name="guardian_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_name'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('guardian_name'); ?></span>
                                                    </div>
                                                </div>
<?php } if ($sch_setting->guardian_relation) { ?>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_relation'); ?></label>
                                                            <input id="guardian_relation" name="guardian_relation" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_relation'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('guardian_relation'); ?></span>
                                                        </div>
                                                    </div>
                                    <?php } ?>
                                            </div>
                                            <div class="row">
                                                <?php 
                                    if($sch_setting->guardian_phone){
                                        ?>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_phone'); ?></label>
                                                        <input id="guardian_phone" name="guardian_phone" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_phone'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('guardian_phone'); ?></span>
                                                    </div>
                                                </div>
                                            <?php } 
                                    if($sch_setting->guardian_occupation){
                                        ?>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_occupation'); ?></label>
                                                        <input id="guardian_occupation" name="guardian_occupation" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_occupation'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('guardian_occupation'); ?></span>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            </div>
                                        </div>
                                    <?php if ($sch_setting->guardian_email) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_email'); ?></label>
                                                    <input id="guardian_email" name="guardian_email" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_email'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_email'); ?></span>
                                                </div>
                                            </div>
<?php } if ($sch_setting->guardian_pic) { ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile"><?php echo $this->lang->line('guardian'); ?> <?php echo $this->lang->line('photo'); ?></label>
                                                    <div><input class="filestyle form-control" type='file' name='guardian_pic' id="file" size='20' />
                                                    </div> 
                                                    <span class="text-danger"><?php echo form_error('file'); ?></span></div>
                                            </div>
<?php } if ($sch_setting->guardian_address) { ?>
                                            <div class="col-md-6">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_address'); ?></label>
                                                <textarea id="guardian_address" name="guardian_address" placeholder="" class="form-control" rows="2"><?php echo set_value('guardian_address'); ?></textarea>
                                                <span class="text-danger"><?php echo form_error('guardian_address'); ?></span>
                                            </div>
<?php } ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>
                            <div class="box-group collapsed-box">
                                <div class="panel box collapsed-box border0 mb0">
                                    <div class="addmoredetail-title">

                                        <a data-widget="collapse" data-original-title="Collapse" class="collapsed btn boxplus">
                                            <i class="fa fa-fw fa-plus"></i><?php echo $this->lang->line('add_more_details'); ?>
                                        </a>

                                    </div>
                                    <div class="box-body">
                                        <div class="mb25 bozero">
                                            <h4 class="pagetitleh2"><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('address'); ?> <?php echo $this->lang->line('details'); ?></h4>

                                            <div class="row around10">
<?php if ($sch_setting->current_address) { ?>
                                                    <div class="col-md-6">
                                                        <div class="checkbox">
                                                            <label>
                                                                <input type="checkbox" id="autofill_current_address" onclick="return auto_fill_guardian_address();">
    <?php echo $this->lang->line('if_guardian_address_is_current_address'); ?>
                                                            </label>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('current_address'); ?></label>
                                                            <textarea id="current_address" name="current_address" placeholder=""  class="form-control" ><?php echo set_value('current_address'); ?><?php echo set_value('current_address'); ?></textarea>
                                                            <span class="text-danger"><?php echo form_error('current_address'); ?></span>
                                                        </div>
                                                    </div>
<?php } if ($sch_setting->permanent_address) { ?>
                                                    <div class="col-md-6">
                                                        <div class="checkbox">
                                                            <label>
                                                                <input type="checkbox" id="autofill_address"onclick="return auto_fill_address();">
    <?php echo $this->lang->line('if_permanent_address_is_current_address'); ?>
                                                            </label>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('permanent_address'); ?></label>
                                                            <textarea id="permanent_address" name="permanent_address" placeholder="" class="form-control"></textarea>
                                                            <span class="text-danger"><?php echo form_error('permanent_address'); ?></span>
                                                        </div>
                                                    </div>
<?php } ?>
                                            </div>

                                        </div>
                                         <div class="tshadow mb25 bozero">
                                                        <h4 class="pagetitleh2">Fee</label> <?php echo $this->lang->line('details'); ?></label>
                                                        </h4>

                                                        <div class="row around10">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('Fee'); ?></label>
                                                                      <select style="background-color:black" class="form-control select2" multiple id="fee_session_groups" name="fee_session_groups[]">

                                                                    <option value="">
                                                                        <?php echo $this->lang->line('select'); ?>
                                                                    </option>
                                                                    
                                                                    <?php
                                                                    foreach ($feemasterList as $feegroup) {
                                                                        ?>
                                                                        <option value="<?php echo $feegroup->id; ?>">
                                                                            <h6><?php echo $feegroup->group_name; ?></h6>
                                                                            <br/>
                                                                            <?php
                                                                         
                                                                          {
                                                                                foreach ($feegroup->feetypes as $feetype_key => $feetype_value) {
                                                                                    ?>

                                                                                    <optgroup label=" <?php echo $feetype_value->code . " " . $currency_symbol . $feetype_value->amount; ?> "  >
                                                                                   
                                                                                    </optgroup>
                                                                                    <?php
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </option>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                                   
                                                                    
                                                                </div>
                                                            </div>
                                                         


                                                        </div>
                                                    </div>
                                                
                                        <?php if ($sch_setting->route_list) { ?>
                                            <?php
                                            if ($this->module_lib->hasActive('transport')) {
                                                ?>
                                                <div class="tshadow mb25 bozero">
                                                    <h4 class="pagetitleh2">
                                        <?php echo $this->lang->line('transport') . " " . $this->lang->line('details'); ?>
                                                    </h4>

                                                    <div class="row around10">
                                                        <div class="col-md-5">
                                                            <div class="form-group">
                                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('route_list'); ?></label>
                                                                <select class="form-control" id="vehroute_id" name="vehroute_id">

                                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                                    <?php
                                                                    foreach ($vehroutelist as $vehroute) {
                                                                        ?>
                                                                        <optgroup label=" <?php echo $vehroute->route_title; ?>">
                                                                            <?php
                                                                            $vehicles = $vehroute->vehicles;
                                                                            if (!empty($vehicles)) {
                                                                                foreach ($vehicles as $key => $value) {
                                                                                    ?>

                                                                                    <option value="<?php echo $value->vec_route_id ?>" <?php echo set_select('vehroute_id', $value->vec_route_id); ?> rel_val="<?php echo $vehroute->fare; ?>">
                                                                                    <?php echo $value->vehicle_no ?>
                                                                                    </option>
                                                                                    <?php
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </optgroup>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <span class="text-danger"><?php echo form_error('transport_fees'); ?></span>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <table>
                                    <tr>
                                        <td>Select</td>
                                        <td>Fee Name</td>
                                        <td>FeeAmount</td>
                                        <td>Late Fee</td>
                                        <td>Due Date(DD/MM/YYYY)</td>
                                    </tr>
                                    <?php  foreach(MONTH_LIST as $month){
                                         $querys = $this->db->query("SELECT  * from fee_groups_feetype join  feetype as aa on fee_groups_feetype.feetype_id= aa.id where student_id='".$customer_id."' and  aa.code like '".$month." Transport ".$selected['route_title'].' '.$customer_id."%'  ");

                                   
                                        $fee_groups_feetype=$querys->row_array();           ?>
                                    <tr>
                                         <td><input type="checkbox" name="busrent[<?php echo $month?>]" value="<?php echo $month?>" <?php if($fee_groups_feetype['amount']){echo 'checked';}?>></td>
                                        <td><?php echo $month?> Bus Rent</td>
                                        <td><input type="text" class="form-control busfare" name="busfare[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['amount']?>"></td>
                                        <td><input type="text" name="buslate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['fine_amount']?>" class="latefee form-control"></td>
                                        <td><input type="date"  name="busdate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['due_date']?>" class="form-control" value=""></td>
                                    </tr>
                                    <?php }?>
                                </table>
                                                        </div>
                                                    </div>

                                                </div>
                                            <?php } ?>
                                            <?php
                                            if ($this->module_lib->hasActive('hostel')) {
                                                ?>
                            <?php if ($sch_setting->hostel_id) { ?>
                                                                        <div class="tshadow mb25 bozero">
                                                                            <h4 class="pagetitleh2">
                                <?php echo $this->lang->line('hostel'); ?></label> <?php echo $this->lang->line('details'); ?></label>
                             
                                                        </h4>

                                                        <div class="row around10">
                                                            <div class="col-md-5">
                                                                <div class="form-group">
                                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('hostel'); ?></label>

                                                                     <select class="form-control" name="hostel_room_id" id="hostel_room_id" autocomplete="off">
                                                <option value="">Select </option>
                                                <?php 
                                                    foreach ($listroom as $key => $listr) {
                                                        
                                                    ?>
                                                <option rel_val="<?php echo $listr['cost_per_bed']?>" value="<?php echo $listr['hostel_id']?>">
                                                   
                                                    <?php echo $listr['hostel_name'].' '.$listr['room_type']?> (<?php echo $listr['room_no']?>)
                                                </option>
                                                <?php }?>
                                               
                                        </select>
                                                                    <span class="text-danger"><?php echo form_error('hostel_id'); ?></span>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="col-md-6" >
                                                                <table>
                                    <tr>
                                        <td>Select</td>
                                        <td>Fee Name</td>
                                        <td>FeeAmount</td>
                                        <td>Late Fee</td>
                                        <td>Due Date(DD/MM/YYYY)</td>
                                    </tr>
                                    <!-- <?php  foreach(MONTH_LIST as $month){
                                         $querys = $this->db->query("SELECT  * from fee_groups_feetype join  feetype as aa on fee_groups_feetype.feetype_id= aa.id where student_id='".$customer_id."' and  aa.code like '".$month." Hostel % ".$customer_id."%'");
                                     
                                          $fee_groups_feetype=$querys->row_array();           ?>
                                    <tr>
                                         <td><input type="checkbox" name="roomrent[<?php echo $month?>]" value="<?php echo $month?>" <?php if($fee_groups_feetype["amount"]) {echo 'checked';}?>></td>
                                        <td><?php echo $month?> Room Rent</td>
                                        <td><input type="text" class="form-control roomfare" name="roomfare[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['amount']?>"></td>
                                        <td><input type="text" name="roomlate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['fine_amount']?>" class="form-control roomlate"></td>
                                        <td><input type="date"  name="roomdate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['due_date']?>" class="form-control" value=""></td>
                                    </tr>
                                    <?php }?> -->
                                    <!-- //adding same as extra fee -->
                                     <!-- <?php  foreach(MONTH_LIST_HOST as $month){
                                      
                                       
                                       $querys = $this->db->query("SELECT  * from fee_groups_feetype join  feetype as aa on fee_groups_feetype.feetype_id= aa.id where student_id='".$customer_id."' and  aa.code like '".$month." Extra % ".$customer_id."%'");
                                     
                                          $fee_groups_feetype=$querys->row_array();           ?>
                                    <tr>
                                         <td><input type="checkbox" name="busrent[<?php echo $month?>]" value="<?php echo $month?>" <?php if($fee_groups_feetype["amount"]) {echo 'checked';}?>></td>
                                        <td><?php echo $month?> </td>
                                        <td><input type="text" class="form-control busfare" name="busfare[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['amount']?>"></td>
                                        <td><input type="text" name="buslate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['fine_amount']?>" class="form-control latefee"></td>
                                        <td><input type="date"  name="busdate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['due_date']?>" class="form-control" value=""></td>
                                    </tr>
                                    <?php }?> -->

                                     <?php  foreach(MONTH_LIST_HOST as $month){
                                         $querys = $this->db->query("SELECT  * from fee_groups_feetype join  feetype as aa on fee_groups_feetype.feetype_id= aa.id where student_id='".$customer_id."' and  aa.code like '".$month." Extra % ".$customer_id."%'");
                                     
                                          $fee_groups_feetype=$querys->row_array();           ?>
                                    <tr>
                                         <td><input type="checkbox" name="roomrent[<?php echo $month?>]" value="<?php echo $month?>" <?php if($fee_groups_feetype["amount"]) {echo 'checked';}?>></td>
                                        <td><?php echo $month?> </td>
                                        <td><input type="text" class="form-control roomfare" name="roomfare[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['amount']?>"></td>
                                        <td><input type="text" name="roomlate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['fine_amount']?>" class="form-control roomlate"></td>
                                        <td><input type="date"  name="roomdate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['due_date']?>" class="form-control" value=""></td>
                                    </tr>
                                    <?php }?>
                                    <!-- //end -->
                                </table>
                                                            </div>

                                                        </div>
                                                    </div>
                                                <?php } ?> <?php }
                                }
                                        ?>
                                                 <div class="bozero">

                                <h4 class="pagetitleh2">Subjects</h4>

                                <div class="around10">

                                  

                                    

                                    <div class="row">

                                        
                                            <?php   $subject_result = $this->subject_model->get();
                                       //     echo '<pre>';print_r($subject_result);?>
                                            <?php foreach($subject_result as $sub){ ?>

                                           <div class="form-group col-md-3">

                                            <label class="radio-inline">

                                                <input type="checkbox" name="subjects[]" value="<?php echo $sub['id']?>">

                                            </label>
                                             <label><?php echo $sub['name'].' ('.$sub['type'].')'; ?></label>
                                              </div>
                                            <?php }?>

                                            

                                       

                                    </div>

                                    

                                </div>

                            </div>
                                        <div class="tshadow mb25 bozero">
                                            <h4 class="pagetitleh2"><?php echo $this->lang->line('miscellaneous_details'); ?>
                                            </h4>

                                                <div class="row around10">
                                                    <?php if ($sch_setting->bank_account_no) { ?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('bank_account_no'); ?></label>
                                                            <input id="bank_account_no" name="bank_account_no" placeholder="" type="text" class="form-control"  value="<?php echo set_value('bank_account_no'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('bank_account_no'); ?></span>
                                                        </div>
                                                    </div><?php } if ($sch_setting->bank_name) { ?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('bank_name'); ?></label>
                                                            <input id="bank_name" name="bank_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('bank_name'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('bank_name'); ?></span>
                                                        </div>
                                                    </div><?php } if ($sch_setting->ifsc_code) { ?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('ifsc_code'); ?></label>
                                                            <input id="ifsc_code" name="ifsc_code" placeholder="" type="text" class="form-control"  value="<?php echo set_value('ifsc_code'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('ifsc_code'); ?></span>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                </div>
                                          
                                            <div class="row around10">
<?php if ($sch_setting->national_identification_no) { ?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1">
    <?php echo $this->lang->line('national_identification_no'); ?>
                                                            </label>
                                                            <input id="adhar_no" name="adhar_no" placeholder="" type="text" class="form-control"  value="<?php echo set_value('adhar_no'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('adhar_no'); ?></span>
                                                        </div>
                                                    </div>
<?php } if ($sch_setting->local_identification_no) { ?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1">
    <?php echo $this->lang->line('local_identification_no'); ?>
                                                            </label>
                                                            <input id="samagra_id" name="samagra_id" placeholder="" type="text" class="form-control"  value="<?php echo set_value('samagra_id'); ?>" />
                                                            <span class="text-danger"><?php echo form_error('samagra_id'); ?></span>
                                                        </div>
                                                    </div>
<?php } if ($sch_setting->rte) { ?>
                                                    <div class="col-md-4">
                                                        <label><?php echo $this->lang->line('rte'); ?></label>
                                                        <div class="radio" style="margin-top: 2px;">
                                                            <label><input class="radio-inline" type="radio" name="rte" value="Yes"  <?php
    echo set_value('rte') == "yes" ? "checked" : "";
    ?>  ><?php echo $this->lang->line('yes'); ?></label>
                                                            <label><input class="radio-inline" checked="checked" type="radio" name="rte" value="No" <?php
                                                            echo set_value('rte') == "no" ? "checked" : "";
                                                            ?>  ><?php echo $this->lang->line('no'); ?></label>
                                                        </div>
                                                        <span class="text-danger"><?php echo form_error('rte'); ?></span>
                                                    </div>
<?php } if ($sch_setting->previous_school_details) { ?>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('previous_school_details'); ?></label>
                                                            <textarea class="form-control" rows="3" placeholder="" name="previous_school"></textarea>
                                                            <span class="text-danger"><?php echo form_error('previous_school'); ?></span>
                                                        </div>
                                                    </div>
<?php } if ($sch_setting->student_note) { ?>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('note'); ?></label>
                                                            <textarea class="form-control" rows="3" placeholder="" name="note"></textarea>
                                                            <span class="text-danger"><?php echo form_error('note'); ?></span>
                                                        </div>
                                                    </div>
<?php } ?>


                                            </div>
                                        </div>
                                        <div id='upload_documents_hide_show'>
<?php if ($sch_setting->upload_documents) { ?>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="tshadow bozero">
                                                            <h4 class="pagetitleh2"><?php echo $this->lang->line('upload_documents'); ?></h4>

                                                            <div class="row around10">
                                                                <div class="col-md-6">
                                                                    <table class="table">
                                                                        <tbody><tr>
                                                                                <th style="width: 10px">#</th>
                                                                                <th><?php echo $this->lang->line('title'); ?></th>
                                                                                <th><?php echo $this->lang->line('documents'); ?></th>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>1.</td>
                                                                                <td><input type="text" name='first_title' class="form-control" placeholder=""></td>
                                                                                <td>
                                                                                    <input class="filestyle form-control" type='file' name='first_doc' id="doc1" >
                                                                                </td>
                                                                              

                                                                               

                                                                               
                                                                            </tr>
                                                                            <tr>
                                                                                <td>2.</td>
                                                                                <td><input type="text" name='second_title' class="form-control" placeholder=""></td>
                                                                                <td>
                                                                                    <input class="filestyle form-control" type='file' name='second_doc' id="doc1" >
                                                                                </td>
                                                                            </tr>

                                                                        </tbody></table>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <table class="table">
                                                                        <tbody><tr>
                                                                                <th style="width: 10px">#</th>
                                                                                <th><?php echo $this->lang->line('title'); ?></th>
                                                                                <th><?php echo $this->lang->line('documents'); ?></th>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>3.</td>
                                                                                <td><input type="text" name='fourth_title' class="form-control" placeholder=""></td>
                                                                                <td>
                                                                                    <input class="filestyle form-control" type='file' name='fourth_doc' id="doc1" >
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>4.</td>
                                                                                <td><input type="text" name='fifth_title' class="form-control" placeholder=""></td>
                                                                                <td>
                                                                                    <input class="filestyle form-control" type='file' name='fifth_doc' id="doc1" >
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
<?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-footer">
<!--                                 
                                <button type="submit" class="btn btn-info pull-right">
                                    <?php echo $this->lang->line('save').' & '.$this->lang->line('print');; ?>
                                </button> -->
                                <button type="submit" class="btn btn-primary">Save</button>


                                <button type="submit" class="btn btn-info pull-right" style="margin-right:5px;">
                                    <?php echo $this->lang->line('save'); ?>
                                </button>
                                
                            </div>
                    </form>
                </div>
            </div>
        </div>
</div>
</section>
</div>



<div class="modal fade" id="mySiblingModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title modal_title"></h4>
            </div>
            <div class="modal-body">
                <div class="form-horizontal">
                    <div class="box-body">
                        
                        <input  type="hidden" class="form-control" id="transport_student_session_id"  value="0" readonly="readonly"/>
                        <div class="form-group">
                            <div class="sibling_msg">

                        </div>
                            <label for="inputEmail3" class="col-sm-2 control-label"><?php echo $this->lang->line('class'); ?></label>
                            <div class="col-sm-10">
                                <select  id="sibiling_class_id" name="sibiling_class_id" class="form-control"  >
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php foreach ($classlist as $class) { ?>
                                        <option value="<?php echo $class['id'] ?>"<?php
                                        if (set_value('sibiling_class_id') == $class['id']) {
                                            echo "selected=selected";
                                        }
                                        ?>><?php echo $class['class'] ?></option>
                                                <?php
                                                $count++;
                                            }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-2 control-label"><?php echo $this->lang->line('section'); ?></label>
                            <div class="col-sm-10">
                                <select  id="sibiling_section_id" name="sibiling_section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger" id="transport_amount_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-2 control-label"><?php echo $this->lang->line('student'); ?>
                            </label>

                            <div class="col-sm-10">
                                <select  id="sibiling_student_id" name="sibiling_student_id" class="form-control" >
                                    <option value=""   ><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger" id="transport_amount_fine_error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-primary add_sibling" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><i class="fa fa-user"></i> <?php echo $this->lang->line('add'); ?></button>
            </div>
        </div>
    </div>
</div>



<script type="text/javascript">

    function Popup(data, winload = false)
    {
        var frame1 = $('<iframe />').attr("id", "printDiv");
        frame1[0].name = "frame1";
        frame1.css({"position": "absolute", "top": "-1000000px"});
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html>');
        frameDoc.document.write('<head>');
        frameDoc.document.write('<title></title>');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/bootstrap/css/bootstrap.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/font-awesome.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/ionicons.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/AdminLTE.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/skins/_all-skins.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/iCheck/flat/blue.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/morris/morris.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/datepicker/datepicker3.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/daterangepicker/daterangepicker-bs3.css">');
        frameDoc.document.write('</head>');
        frameDoc.document.write('<body>');
        frameDoc.document.write(data);
        frameDoc.document.write('</body>');
        frameDoc.document.write('</html>');
        frameDoc.document.close();
        setTimeout(function () {

            document.getElementById('printDiv').contentWindow.focus();
            document.getElementById('printDiv').contentWindow.print();
            
            // frame1.remove();
            if (winload) {
                
                window.location.reload(true);
            }
        
        }, 500);


        return true;
    }

    $(document).ready(function () {
        $(document).on('click', '.print-blank-selected', function () {
            
            $.ajax({
                    url: '<?php echo site_url("student/print_admission_form") ?>',
                    success: function (response) {

                        Popup(response);
                    }
                });
        });
    });


    $(document).ready(function () {
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id', 0) ?>';
            function getSectionByClass(class_id, section_id) {

            if (class_id != "") {
                $('#section_id').html("");
                var base_url = '<?php echo base_url() ?>';
                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                var url = "<?php
                                            $userdata = $this->customlib->getUserData();
                                            if (($userdata["role_id"] == 2)) {
                                                echo "getClassTeacherSection";
                                            } else {
                                                echo "getByClass";
                                            }
                                            ?>";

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


        $(document).on('change', '#class_id', function (e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            getSectionByClass(class_id, 0);
        });



        $('.datetime').datetimepicker({

        });
        $(".color").colorpicker();

        $("#btnreset").click(function () {
            $("#form1")[0].reset();
        });


        $(document).on('change', '#hostel_room_id', function (e) {
            var element = $(this).find('option:selected'); 
                var myTag = element.attr("rel_val"); 
                  $( ".roomfare" ).each(function() {
                
                 if($(this).parents('tr').find('.roomlate').val()==''){
                   $(this).val(myTag);
                   }

        });

    

        function getHostel(hostel_id, hostel_room_id) {
            if (hostel_room_id == "") {
                hostel_room_id = 0;
            }

            if (hostel_id != "") {

                $('#hostel_room_id').html("");


                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                $.ajax({
                    type: "GET",
                    url: baseurl + "admin/hostelroom/getRoom",
                    data: {'hostel_id': hostel_id},
                    dataType: "json",
                    beforeSend: function () {
                        $('#hostel_room_id').addClass('dropdownloading');
                    },
                    success: function (data) {
                        $.each(data, function (i, obj)
                        {
                            var sel = "";
                            if (hostel_room_id == obj.id) {
                                sel = "selected";
                            }

                            div_data += "<option value=" + obj.id + " " + sel + ">" + obj.room_no + " (" + obj.room_type + ")" + "</option>";

                        });
                        $('#hostel_room_id').append(div_data);
                    },
                    complete: function () {
                        $('#hostel_room_id').removeClass('dropdownloading');
                    }
                });
            }
        }

    });
    function auto_fill_guardian_address() {
        if ($("#autofill_current_address").is(':checked'))
        {
            $('#current_address').val($('#guardian_address').val());
        }
    }
    function auto_fill_address() {
        if ($("#autofill_address").is(':checked'))
        {
            $('#permanent_address').val($('#current_address').val());
        }
    }
    $('input:radio[name="guardian_is"]').change(
            function () {
                if ($(this).is(':checked')) {
                    var value = $(this).val();
                    if (value == "father") {
                        $('#guardian_name').val($('#father_name').val());
                        $('#guardian_phone').val($('#father_phone').val());
                        $('#guardian_occupation').val($('#father_occupation').val());
                        $('#guardian_relation').val("Father")
                    } else if (value == "mother") {
                        $('#guardian_name').val($('#mother_name').val());
                        $('#guardian_phone').val($('#mother_phone').val());
                        $('#guardian_occupation').val($('#mother_occupation').val());
                        $('#guardian_relation').val("Mother")
                    } else {
                        $('#guardian_name').val("");
                        $('#guardian_phone').val("");
                        $('#guardian_occupation').val("");
                        $('#guardian_relation').val("");
                    }
                }
            });

});
</script>

<script type="text/javascript">
    $(".mysiblings").click(function () {
        $('.sibling_msg').html("");
        $('.modal_title').html('<b>' + "<?php echo $this->lang->line('sibling'); ?>" + '</b>');
        $('#mySiblingModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    });
</script>

<script type="text/javascript">

    $(document).on('change', '#sibiling_class_id', function (e) {
        $('#sibiling_section_id').html("");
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
                $('#sibiling_section_id').append(div_data);
            }
        });
    });

    $(document).on('change', '#sibiling_section_id', function (e) {
        getStudentsByClassAndSection();
    });

    function getStudentsByClassAndSection() {

        $('#sibiling_student_id').html("");
        var class_id = $('#sibiling_class_id').val();
        var section_id = $('#sibiling_section_id').val();
        var student_id = '<?php echo set_value('student_id') ?>';
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $.ajax({
            type: "GET",
            url: base_url + "student/getByClassAndSection",
            data: {'class_id': class_id, 'section_id': section_id},
            dataType: "json",
            success: function (data) {
                $.each(data, function (i, obj)
                {
                    var sel = "";
                    if (section_id == obj.section_id) {
                        sel = "selected=selected";
                    }
 

                    if (obj.roll_no == null) {

                        div_data += "<option value=" + obj.id + ">" + obj.full_name +  "</option>";


                    } else {
                        div_data += "<option value=" + obj.id + ">" + obj.full_name +  " (" + obj.roll_no + ") " + "</option>";
                    }

                });
                $('#sibiling_student_id').append(div_data);
            }
        });
    }

    $(document).on('click', '.add_sibling', function () {
        var student_id = $('#sibiling_student_id').val();
        var base_url = '<?php echo base_url() ?>';
        if (student_id.length > 0) {
            $.ajax({
                type: "GET",
                url: base_url + "student/getStudentRecordByID",
                data: {'student_id': student_id},
                dataType: "json",
                success: function (data) {
                    
                    //$('#sibling_name').text("Sibling: " + data.full_name);
                    $("#sibling-txt").show()
                    $('#sibling_name').append("<span class='label label-success'>" + data.full_name + ",</span>");

                    // Create the HTML input box
                    var inputBox = $('<input/>', {
                      type: 'hidden',
                      name: 'sibling_id[]',
                      value: student_id,
                    });

                    // Append the input box to the desired container
                    $('#hidden-inputs').append(inputBox);

                    $('#sibling_name_next').val(data.firstname + " " + data.lastname);
                    //$('#sibling_id').val(student_id);
                    //$('#hidden-inputs').html(inputBox);
                    $('#father_name').val(data.father_name);
                    $('#father_phone').val(data.father_phone);
                    $('#father_occupation').val(data.father_occupation);
                    $('#mother_name').val(data.mother_name);
                    $('#mother_phone').val(data.mother_phone);
                    $('#mother_occupation').val(data.mother_occupation);
                    $('#guardian_name').val(data.guardian_name);
                    $('#guardian_relation').val(data.guardian_relation);
                    $('#guardian_address').val(data.guardian_address);
                    $('#guardian_phone').val(data.guardian_phone);
                    $('#state').val(data.state);
                    $('#city').val(data.city);
                    $('#pincode').val(data.pincode); 
                    $('#current_address').val(data.current_address);
                    $('#permanent_address').val(data.permanent_address);
                    $('#guardian_occupation').val(data.guardian_occupation);
                    $("input[name=guardian_is][value='" + data.guardian_is + "']").prop("checked", true);
                    $('#mySiblingModal').modal('hide');
                }
            });
        
        } else {
            
            $('.sibling_msg').html("<div class='alert alert-danger text-center'><?php echo $this->lang->line('no_student_selected')?></div>");
        }

    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
      
        $("#btnreset").click(function () {
            $("#form1")[0].reset();
        });
        $("#vehroute_id").change(function () {
                var element = $(this).find('option:selected'); 
                var myTag = element.attr("rel_val"); 
          
                  $( ".busfare" ).each(function() {
                
                 if($(this).parents('tr').find('.latefee').val()==''){
                   $(this).val(myTag);
                   }
           
              });
                  
        });

        $("#state_id").change(function(){

            var url = '<?php echo base_url(); ?>';
            var state_id = $(this).val();

            $.ajax({
                url:url+"student/get_city",
                method:"post",
                data:{state_id:state_id},
                success:function(da){
                    $("#city_id").html(da);
                }
            });

        });
    });
</script>

<!-- added on 29/05/26 -->
 <script>
$(document).ready(function () {

    $('#category_id').on('change', function () {

        var category = $(this).val();
        var html = '<option value="">Select</option>';

        // OBC
        if (category == '2') {
            html += '<option value="BC-A">BC-A</option>';
            html += '<option value="BC-B">BC-B</option>';
            html += '<option value="BC-C">BC-C</option>';
            html += '<option value="BC-D">BC-D</option>';
            html += '<option value="BC-E">BC-E</option>';
        }

        // ST
        else if (category == '3') {
            html += '<option value="Lambada">Lambada</option>';
            html += '<option value="Koya">Koya</option>';
            html += '<option value="Gond">Gond</option>';
        }

        // SC
        else if (category == '4') {
            html += '<option value="Mala">Mala</option>';
            html += '<option value="Madiga">Madiga</option>';
            html += '<option value="Relli">Relli</option>';
        }

        // SBC
        else if (category == '5') {
            html += '<option value="SBC">SBC</option>';
        }

        // Minority
        else if (category == '6') {
            html += '<option value="Muslim">Muslim</option>';
            html += '<option value="Christian">Christian</option>';
        }

        // General
        else if (category == '1') {
            html += '<option value="General">General</option>';
        }

        $('#cast').html(html);
    });

});
</script>
<!-- end -->

<script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/savemode.js"></script>
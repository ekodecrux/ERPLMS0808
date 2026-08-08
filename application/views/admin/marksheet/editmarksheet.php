<style type="text/css">
    @media print
    {
        .no-print, .no-print *
        {
            display: none !important;
        }
    }

    .img-holder-box{margin-top: 5px;}
</style>

<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>

<div class="content-wrapper">

    <section class="content-header">
        <h1><i class="fa fa-newspaper-o"></i> <?php echo $this->lang->line('certificate'); ?></h1>
    </section>

    <section class="content">
        <div class="row">
            
            <?php if ($this->rbac->hasPrivilege('design_marksheet', 'can_edit')) { ?>

                <div class="col-md-4">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('edit'); ?> <?php echo $this->lang->line('marksheet'); ?></h3>
                        </div><!-- /.box-header -->

                        <form  enctype="multipart/form-data" action="<?php echo site_url('admin/marksheet/edit/' . $marksheet->id) ?>"  id="editform" name="editform" method="post" accept-charset="utf-8">
                            <div class="box-body">
                                <?php echo validation_errors(); ?>
                                <input type="hidden" name="id" value="<?php echo $marksheet->id; ?>">
                                <?php if ($this->session->flashdata('msg')) { ?>
                                    <?php echo $this->session->flashdata('msg') ?>
                                <?php } ?>
                                <?php
                                if (isset($error_message)) {
                                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                }
                                ?>
                                <div class="form-group">
                                    <label>Marksheet Type <small class="req"> *</small></label>
                                    <div class="material-switch">
                                        <select class="form-control" name="marksheet_type" required="true">
                                            <option value="">Select Type</option>
                                            <option value="common" <?php if($marksheet->marksheet_type=='common'){ echo 'selected'; } ?>>Common</option>
                                            <option value="sa1" <?php if($marksheet->marksheet_type=='sa1'){ echo 'selected'; } ?>>SA1</option>
                                            <option value="sa2" <?php if($marksheet->marksheet_type=='sa2'){ echo 'selected'; } ?>>Sa2</option>
                                        </select>
                                    </div>
                                </div>                           
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('template'); ?></label><small class="req"> *</small>
                                    <input autofocus="" id="template" name="template" placeholder="" type="text" class="form-control" value="<?php echo set_value('template', $marksheet->template); ?>"/>
                                    <span class="text-danger"><?php echo form_error('template'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('heading'); ?></label>
                                    <input autofocus="" id="heading" name="heading" placeholder="" type="text" class="form-control" value="<?php echo set_value('heading', $marksheet->heading); ?>"/>
                                    <span class="text-danger"><?php echo form_error('heading'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label> School Address</label>
                                    <input autofocus="" id="title" name="title" placeholder="" type="text" class="form-control" value="<?php echo set_value('title', $marksheet->title); ?>"/>
                                    <span class="text-danger"><?php echo form_error('title'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('exam') . " " . $this->lang->line('name') ?></label>
                                    <input autofocus="" id="exam_name" name="exam_name" placeholder="" type="text" class="form-control" value="<?php echo set_value('exam_name', $marksheet->exam_name); ?>"/>
                                    <span class="text-danger"><?php echo form_error('exam_name'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('school_name'); ?></label>
                                    <input autofocus="" id="school_name" name="school_name" placeholder="" type="text" class="form-control" value="<?php echo set_value('school_name', $marksheet->school_name); ?>"/>
                                    <span class="text-danger"><?php echo form_error('school_name'); ?></span>
                                </div>
                                   <div class="form-group">
                                    <label>School Font Size</label>
                                    
                                     <input autofocus="" id="school_font_size" name="school_font_size" placeholder="" min="10" type="number" class="form-control" value="<?php echo set_value('school_font_size', $marksheet->school_font_size); ?>"/>
                                    <span class="text-danger"><?php echo form_error('school_font_size'); ?></span>

                                </div>
                                <div class="form-group">
                                    <label>School Font Color</label>
                                    <input autofocus="" id="school_font_color" name="school_font_color" placeholder=""  type="color"  class="form-control" value="<?php echo set_value('school_font_color', $marksheet->school_font_color); ?>" />
                                    <span class="text-danger"><?php echo form_error('school_font_color'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('exam') . " " . $this->lang->line('center') ?></label>
                                    <input autofocus="" id="exam_center" name="exam_center" placeholder="" type="text" class="form-control" value="<?php echo set_value('exam_center', $marksheet->exam_center); ?>"/>
                                    <span class="text-danger"><?php echo form_error('exam_center'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('body_text'); ?></label>
                                    <textarea name="content" type="text" class="form-control"><?php echo set_value('content', $marksheet->content); ?></textarea>

                                    <span class="text-danger"><?php echo form_error('content'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('footer_text'); ?></label>
                                    <textarea name="content_footer" type="text" class="form-control"><?php echo set_value('content_footer', $marksheet->content_footer); ?></textarea>

                                    <span class="text-danger"><?php echo form_error('content_footer'); ?></span>
                                </div>
                                <div class="form-group">
                                     <label>Result Date</label>
                                    <input autofocus="" id="date" name="date" placeholder="" type="text" class="form-control date" value="<?php echo set_value('date', $marksheet->date); ?>"/>
                                    <span class="text-danger"><?php echo form_error('date'); ?></span>
                                </div>
                                <!-- added on 02/02/26 -->
                                <!-- <div class="form-group">
                                    <label>School Logo</label>
                                    <input id="documents" name="left_logo" placeholder="" type="file" class="filestyle form-control" data-height="40"  name="background_image">
                                    <span class="text-danger"><?php echo form_error('left_logo'); ?></span>
                                    <div class="img-holder-box">
                                        <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->left_logo); ?>" title="School Logo" height="100">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Board Logo</label>
                                    <input id="documents" name="right_logo" placeholder="" type="file" class="filestyle form-control" data-height="40"  name="background_image">
                                    <span class="text-danger"><?php echo form_error('right_logo'); ?></span>
                                    <div class="img-holder-box">
                                        <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->right_logo); ?>" title="School Logo" height="100">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Class Teacher Sign</label>
                                    <input id="documents" name="left_sign" placeholder="" type="file" class="filestyle form-control" data-height="40"  name="left_sign">
                                    <span class="text-danger"><?php echo form_error('left_sign'); ?></span>
                                    <div class="img-holder-box">
                                        <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->left_sign); ?>" title="School Logo" height="100">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Exam Incharge Signature</label>
                                    <input id="documents" name="middle_sign" placeholder="" type="file" class="filestyle form-control" data-height="40"  name="middle_sign">
                                    <span class="text-danger"><?php echo form_error('middle_sign'); ?></span>
                                    <div class="img-holder-box">
                                        <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->middle_sign); ?>" title="School Logo" height="100">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Parent Signature</label>
                                    <input id="documents" name="parent_sign" placeholder="" type="file" class="filestyle form-control" data-height="40">
                                    <span class="text-danger"><?php echo form_error('parent_sign'); ?></span>
                                    <div class="img-holder-box">
                                        <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->parent_sign); ?>" title="School Logo" height="100">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Principal Signature</label>
                                    <input id="documents" name="right_sign" placeholder="" type="file" class="filestyle form-control" data-height="40"  name="right_sign">
                                    <span class="text-danger"><?php echo form_error('right_sign'); ?></span>
                                    <div class="img-holder-box">
                                        <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->right_sign); ?>" title="School Logo" height="100">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('background') . " " . $this->lang->line('image'); ?></label>
                                    <input id="documents" name="background_img" placeholder="" type="file" class="filestyle form-control" data-height="40"  name="background_image">
                                    <span class="text-danger"><?php echo form_error('background_img'); ?></span>
                                    <div class="img-holder-box">
                                        <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->background_img); ?>" title="School Logo" height="100">
                                    </div>
                                </div> -->

   <div class="form-group">
    <label>School Logo</label>

    <?php if (!empty($marksheet->left_logo)) { ?>

        <!-- WRAPPER BELOW LABEL -->
        <div class="mt-2">
            <div class="img-holder-box"
                 style="position:relative; display:inline-block;">

                <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->left_logo); ?>"
                     height="100"
                     style="border:1px solid #ddd; padding:2px;">

                <button type="button"
                    class="btn btn-xs btn-danger delete-image"
                    data-id="<?php echo $marksheet->id; ?>"
                    data-field="left_logo"
                    data-file="<?php echo $marksheet->left_logo; ?>"
                    style="
                        position:absolute;
                        top:0;
                        right:0;
                        width:20px;
                        height:20px;
                        padding:0;
                        line-height:18px;
                    ">
                     ✕
                </button>
            </div>
        </div>

        <!-- HIDDEN INPUT -->
        <input type="file" name="left_logo" style="display:none;">

    <?php } else { ?>

        <input type="file"
               name="left_logo"
               class="filestyle form-control"
               data-height="40">

    <?php } ?>

    <span class="text-danger"><?php echo form_error('left_logo'); ?></span>
</div>

<div class="form-group">
    <label>Board Logo</label>

    <?php if (!empty($marksheet->right_logo)) { ?>

        <div class="img-holder-box" style="position:relative; display:inline-block;">
            <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->right_logo); ?>" height="100">

            <button type="button"
                class="btn btn-xs btn-danger delete-image"
                data-id="<?php echo $marksheet->id; ?>"
                data-field="right_logo"
                data-file="<?php echo $marksheet->right_logo; ?>"
                style="position:absolute; top:2px; right:2px; padding:2px 6px;">
                ✕
            </button>
        </div>

        <input type="file" name="right_logo" class="form-control" style="display:none;">

    <?php } else { ?>

        <input type="file" name="right_logo" class="filestyle form-control" data-height="40">

    <?php } ?>

    <span class="text-danger"><?php echo form_error('right_logo'); ?></span>
</div>
<div class="form-group">
    <label>Class Teacher Sign</label>

    <?php if (!empty($marksheet->left_sign)) { ?>

        <div class="img-holder-box" style="position:relative; display:inline-block;">
            <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->left_sign); ?>" height="100">

            <button type="button"
                class="btn btn-xs btn-danger delete-image"
                data-id="<?php echo $marksheet->id; ?>"
                data-field="left_sign"
                data-file="<?php echo $marksheet->left_sign; ?>"
                style="position:absolute; top:2px; right:2px; padding:2px 6px;">
                ✕
            </button>
        </div>

        <input type="file" name="left_sign" class="form-control" style="display:none;">

    <?php } else { ?>

        <input type="file" name="left_sign" class="filestyle form-control" data-height="40">

    <?php } ?>

    <span class="text-danger"><?php echo form_error('left_sign'); ?></span>
</div>
<div class="form-group">
    <label>Exam Incharge Signature</label>

    <?php if (!empty($marksheet->middle_sign)) { ?>

        <div class="img-holder-box" style="position:relative; display:inline-block;">
            <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->middle_sign); ?>" height="100">

            <button type="button"
                class="btn btn-xs btn-danger delete-image"
                data-id="<?php echo $marksheet->id; ?>"
                data-field="middle_sign"
                data-file="<?php echo $marksheet->middle_sign; ?>"
                style="position:absolute; top:2px; right:2px; padding:2px 6px;">
                ✕
            </button>
        </div>

        <input type="file" name="middle_sign" class="form-control" style="display:none;">

    <?php } else { ?>

        <input type="file" name="middle_sign" class="filestyle form-control" data-height="40">

    <?php } ?>

    <span class="text-danger"><?php echo form_error('middle_sign'); ?></span>
</div>
<div class="form-group">
    <label>Parent Signature</label>

    <?php if (!empty($marksheet->parent_sign)) { ?>

        <div class="img-holder-box" style="position:relative; display:inline-block;">
            <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->parent_sign); ?>" height="100">

            <button type="button"
                class="btn btn-xs btn-danger delete-image"
                data-id="<?php echo $marksheet->id; ?>"
                data-field="parent_sign"
                data-file="<?php echo $marksheet->parent_sign; ?>"
                style="position:absolute; top:2px; right:2px; padding:2px 6px;">
                ✕
            </button>
        </div>

        <input type="file" name="parent_sign" class="form-control" style="display:none;">

    <?php } else { ?>

        <input type="file" name="parent_sign" class="filestyle form-control" data-height="40">

    <?php } ?>

    <span class="text-danger"><?php echo form_error('parent_sign'); ?></span>
</div>
<div class="form-group">
    <label>Principal Signature</label>

    <?php if (!empty($marksheet->right_sign)) { ?>

        <div class="img-holder-box" style="position:relative; display:inline-block;">
            <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->right_sign); ?>" height="100">

            <button type="button"
                class="btn btn-xs btn-danger delete-image"
                data-id="<?php echo $marksheet->id; ?>"
                data-field="right_sign"
                data-file="<?php echo $marksheet->right_sign; ?>"
                style="position:absolute; top:2px; right:2px; padding:2px 6px;">
                ✕
            </button>
        </div>

        <input type="file" name="right_sign" class="form-control" style="display:none;">

    <?php } else { ?>

        <input type="file" name="right_sign" class="filestyle form-control" data-height="40">

    <?php } ?>

    <span class="text-danger"><?php echo form_error('right_sign'); ?></span>
</div>
<div class="form-group">
    <label><?php echo $this->lang->line('background') . " " . $this->lang->line('image'); ?></label>

    <?php if (!empty($marksheet->background_img)) { ?>
        
        <div class="img-holder-box" style="position:relative; display:inline-block;">
            <img src="<?php echo base_url('uploads/marksheet/'.$marksheet->background_img); ?>" height="100">
            
            <button type="button" 
                class="btn btn-xs btn-danger delete-image" 
                data-id="<?php echo $marksheet->id; ?>" 
                data-field="background_img" 
                data-file="<?php echo $marksheet->background_img; ?>" 
                style="position:absolute; top:2px; right:2px; padding:2px 6px;">
                ✕
            </button>
        </div>

        <input type="file" name="background_img" class="form-control" style="display:none;">

    <?php } else { ?>

        <input id="documents" name="background_img" type="file" class="filestyle form-control" data-height="40">

    <?php } ?>

    <span class="text-danger"><?php echo form_error('background_img'); ?></span>
</div>

<!-- end -->

                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('name'); ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_name" name="is_name" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_name', '1', (set_value('is_name', $marksheet->is_name) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_name" class="label-success"></label>
                                    </div>
                                </div>
                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('father') . " " . $this->lang->line('name'); ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_father_name" name="is_father_name" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_father_name', '1', (set_value('is_father_name', $marksheet->is_father_name) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_father_name" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('mother') . " " . $this->lang->line('name') ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_mother_name" name="is_mother_name" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_mother_name', '1', (set_value('is_mother_name', $marksheet->is_mother_name) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_mother_name" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('exam') . " " . $this->lang->line('session'); ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="exam_session" name="exam_session" type="checkbox" class="chk" value="1" <?php echo set_checkbox('exam_session', '1', (set_value('exam_session', $marksheet->exam_session) == 1) ? TRUE : FALSE); ?>>
                                        <label for="exam_session" class="label-success"></label>
                                    </div>
                                </div> 
                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('admission') . " " . $this->lang->line('no'); ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_admission_no" name="is_admission_no" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_admission_no', '1', (set_value('is_admission_no', $marksheet->is_admission_no) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_admission_no" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('division'); ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_division" name="is_division" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_division', '1', (set_value('is_division', $marksheet->is_division) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_division" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('roll') . " " . $this->lang->line('no') ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_roll_no" name="is_roll_no" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_roll_no', '1', (set_value('is_roll_no', $marksheet->is_roll_no) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_roll_no" class="label-success"></label>
                                    </div>
                                </div>


                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('photo'); ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_photo" name="is_photo" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_photo', '1', (set_value('is_photo', $marksheet->is_photo) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_photo" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('class'); ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_class" name="is_class" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_class', '1', (set_value('is_class', $marksheet->is_class) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_class" class="label-success"></label>
                                    </div>
                                </div>
                                <div class="form-group switch-inline">
                                    <label><?php echo $this->lang->line('section'); ?></label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_section" name="is_section" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_section', '1', (set_value('is_section', $marksheet->is_section) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_section" class="label-success"></label>
                                    </div>
                                </div>
                                    

                                    <div class="form-group switch-inline">
                                    <label>Grade Heading</label>
                                     <input autofocus="" id="gradring_scale_heading" name="gradring_scale_heading" placeholder="" type="text" class="form-control" value="<?php echo set_value('school_name', $marksheet->gradring_scale_heading); ?>"/>
                                    <span class="text-danger"><?php echo form_error('gradring_scale_heading'); ?></span>
                                </div>
                                   

                                <div class="form-group switch-inline">
                                    <label>DISE Code</label>
                                         <input autofocus="" id="dise_code" name="dise_code" placeholder="" type="text" class="form-control" value="<?php echo set_value('dise_code', $marksheet->dise_code); ?>"/>
                                    <span class="text-danger"><?php echo form_error('dise_code'); ?></span>
                                </div>
                                <div class="form-group switch-inline">
                                    <label>Affiliated  To</label>
                                     <input autofocus="" id="affiliated_title" name="affiliated_title" placeholder="" type="text" class="form-control" value="<?php echo set_value('affiliated_title', $marksheet->affiliated_title); ?>"/>
                                    <span class="text-danger"><?php echo form_error('affiliated_title'); ?></span>

                                </div>
                                 <div class="form-group switch-inline">
                                    <label>Reg No.</label>
                                      <input autofocus="" id="reg_no" name="reg_no" placeholder="" type="text" class="form-control" value="<?php echo set_value('reg_no', $marksheet->reg_no); ?>"/>
                                    <span class="text-danger"><?php echo form_error('reg_no'); ?></span>
                                </div>

                              
                                <div class="form-group switch-inline">
                                    <label>Grade</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_grade" name="is_grade" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_grade', '1', (set_value('is_grade', $marksheet->is_grade) == 1) ? TRUE : FALSE); ?>  >
                                        <label for="is_grade" class="label-success"></label>
                                    </div>
                                </div>

                                 
                                 <div class="form-group switch-inline">
                                    <label>Rank</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_rank" name="is_rank" type="checkbox" class="chk" value="1"  <?php echo set_checkbox('is_rank', '1', (set_value('is_rank', $marksheet->is_rank) == 1) ? TRUE : FALSE); ?> >
                                        <label for="is_rank" class="label-success"></label>
                                    </div>
                                </div>

                                 <div class="form-group switch-inline">
                                    <label>Percentage</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_percentage" name="is_percentage" type="checkbox" class="chk" value="1"  <?php echo set_checkbox('is_percentage', '1', (set_value('is_rank', $marksheet->is_percentage) == 1) ? TRUE : FALSE); ?> >
                                        <label for="is_percentage" class="label-success"></label>
                                    </div>
                                </div>

                         

                                <div class="form-group switch-inline">
                                    <label>Attendance</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_attendance" name="is_attendance" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_attendance', '1', (set_value('is_attendance', $marksheet->is_attendance) == 1) ? TRUE : FALSE); ?>  >
                                        <label for="is_attendance" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label>Grading scale</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_grading_scale" name="is_grading_scale" type="checkbox" class="chk" value="1" <?php echo set_checkbox('is_grading_scale', '1', (set_value('is_grading_scale', $marksheet->is_grading_scale) == 1) ? TRUE : FALSE); ?> >
                                        <label for="is_grading_scale" class="label-success"></label>
                                    </div>
                                </div>

                                
                                <div class="form-group switch-inline">
                                    <label>Grading scale With Marks</label>
                                    <div class="material-switch switchcheck">
                                        <input id="show_evalution_with_mark" name="show_evalution_with_mark" type="checkbox" class="chk" <?php echo set_checkbox('show_evalution_with_mark', '1', (set_value('show_evalution_with_mark', $marksheet->show_evalution_with_mark) == 1) ? TRUE : FALSE); ?>>
                                        <label for="show_evalution_with_mark" class="label-success"></label>
                                    </div>
                                </div>

                                 <div class="form-group switch-inline">
                                    <label>Grading scale With Grade</label>
                                    <div class="material-switch switchcheck">
                                        <input id="show_evalution_with_grade"  <?php echo set_checkbox('show_evalution_with_grade', '1', (set_value('show_evalution_with_grade', $marksheet->show_evalution_with_grade) == 1) ? TRUE : FALSE); ?> name="show_evalution_with_grade" type="checkbox" class="chk" value="1">
                                        <label for="show_evalution_with_grade" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label>Full Grade Marksheet</label>
                                    <div class="material-switch switchcheck">
                                        <input id="full_grade_marksheet"  <?php echo set_checkbox('full_grade_marksheet', '1', (set_value('full_grade_marksheet', $marksheet->full_grade_marksheet) == 1) ? TRUE : FALSE); ?> name="full_grade_marksheet" type="checkbox" class="chk" value="1">
                                        <label for="full_grade_marksheet" class="label-success"></label>
                                    </div>
                                </div>

                                 
                                <div class="form-group switch-inline">
                                    <label>Student House</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_student_house"  <?php echo set_checkbox('is_student_house', '1', (set_value('is_student_house', $marksheet->is_student_house) == 1) ? TRUE : FALSE); ?> name="is_student_house" type="checkbox" class="chk" value="1">
                                        <label for="is_student_house" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label>Monthwise Attendance</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_monthwise_attendance" name="is_monthwise_attendance" type="checkbox" class="chk" value="1"  <?php echo set_checkbox('is_student_house', '1', (set_value('is_student_house', $marksheet->is_monthwise_attendance) == 1) ? TRUE : FALSE); ?>>
                                        <label for="is_monthwise_attendance" class="label-success"></label>
                                    </div>
                                </div>

                                <div class="form-group switch-inline">
                                    <label>Background Image</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_background_image"  <?php echo set_checkbox('is_background_image', '1', (set_value('is_background_image', $marksheet->is_background_image) == 1) ? TRUE : FALSE); ?> name="is_background_image" type="checkbox" class="chk" value="1">
                                        <label for="is_background_image" class="label-success"></label>
                                    </div>
                                </div>
                                <div class="form-group switch-inline">
                                    <label>Show Graph & Attendance Pie Chart in Term/Annual Reports</label>
                                    <div class="material-switch switchcheck">
                                        <input id="is_term_extra_enabled"  <?php echo set_checkbox('is_term_extra_enabled', '1', (set_value('is_term_extra_enabled', $marksheet->is_term_extra_enabled) == 1) ? TRUE : FALSE); ?> name="is_term_extra_enabled" type="checkbox" class="chk" value="1">
                                        <label for="is_term_extra_enabled" class="label-success"></label>
                                    </div>
</div>

                                <!-- added on 09/04/26 -->
                                <!-- <div class="form-group switch-inline">
    <label>Show Graph & Attendance Pie Chart in Term/Annual Reports</label>
    <div class="material-switch switchcheck">
        <input id="is_term_extra_enabled"
               name="is_term_extra_enabled"
               type="checkbox"
               value="1"
               <?php echo set_checkbox(
                   'is_term_extra_enabled',
                   '1',
                   (set_value('is_term_extra_enabled', $marksheet->is_term_extra_enabled) == 1)
               ); ?>>
        <label for="is_term_extra_enabled" class="label-success"></label>
    </div>
</div> -->
<!-- end -->

                                <div class="form-group switch-inline">
    <label>Show Attendance (Auto/Manual)</label>
    <div class="material-switch switchcheck">
        <input id="show_attendance_type"
               name="show_attendance_type"
               type="checkbox"
               class="chk"
               value="1"
               <?php echo set_checkbox(
                   'show_attendance_type',
                   '1',
                   (set_value('show_attendance_type', $marksheet->show_attendance_type) == 1) ? TRUE : FALSE
               ); ?>>

        <label for="show_attendance_type" class="label-success"></label>
    </div>

    <small style="color:gray;">
        ON = Auto Attendance, OFF = Manual Attendance
    </small>
</div>

                            </div><!-- /.box-body -->
                            <div class="box-footer">
                                <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                            </div>
                        </form>
                    </div>

                </div><!--/.col (right) -->
                <!-- left column -->
            <?php } ?>
            <div class="col-md-<?php
            if ($this->rbac->hasPrivilege('design_marksheet', 'can_edit')) {
                echo "8";
            } else {
                echo "12";
            }
            ?>">
                <!-- general form elements -->
                <div class="box box-primary" id="hroom">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('marksheet'); ?> <?php echo $this->lang->line('list'); ?></h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('certificate'); ?> <?php echo $this->lang->line('list'); ?></div>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('certificate'); ?> <?php echo $this->lang->line('name'); ?></th>

                                        <th><?php echo $this->lang->line('background_image'); ?></th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($certificateList)) {
                                        ?>

                                        <?php
                                    } else {
                                        $count = 1;
                                        foreach ($certificateList as $certificate) {
                                            ?>
                                            <tr>
                                                <td class="mailbox-name">
                                                    <a style="cursor: pointer;" class="view_data" id="<?php echo $certificate->id ?>" data-toggle="popover" class="detail_popover" ><?php echo $certificate->template; ?></a>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php if ($certificate->background_img != '' && !is_null($certificate->background_img)) { ?>
                                                        <img src="<?php echo base_url('uploads/marksheet/') ?><?php echo $certificate->background_img ?>" width="40">
                                                    <?php } else { ?>
                                                        <i class="fa fa-picture-o fa-3x" aria-hidden="true"></i>
                                                    <?php } ?>

                                                </td>
                                                <td class="mailbox-date text-right no-print">
                                                    <a data-placement="left" id="<?php echo $certificate->id ?>" class="btn btn-default btn-xs view_data" title="<?php echo $this->lang->line('view'); ?>">
                                                        <i class="fa fa-reorder"></i>
                                                    </a>
                                                    <?php
                                                    if ($this->rbac->hasPrivilege('design_marksheet', 'can_edit')) {
                                                        ?>
                                                        <a data-placement="left" href="<?php echo site_url('admin/marksheet/edit/' . $certificate->id); ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>
                                                        <?php
                                                    }
                                                    if ($this->rbac->hasPrivilege('design_marksheet', 'can_delete')) {
                                                        ?>
                                                        <a data-placement="left" href="<?php echo base_url(); ?>admin/marksheet/delete/<?php echo $certificate->id ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                            <i class="fa fa-remove"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        $count++;
                                    }
                                    ?>
                                </tbody>
                            </table><!-- /.table -->
                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->
                </div>
            </div><!--/.col (left) -->
            <!-- right column -->
        </div>
        <div class="row">
            <div class="col-md-12">
            </div><!--/.col (right) -->
        </div>   <!-- /.row -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->
<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog" style="width: 100%;" >
    <div class="modal-dialog modal-lg" style="width: 90%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('view'); ?> <?php echo $this->lang->line('marksheet'); ?></h4>
            </div>
            <div class="modal-body" id="certificate_detail">

            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {

        $("#btnreset").click(function () {
            $("#form1")[0].reset();
        });
    });
</script>
<script type="text/javascript">
    var base_url = '<?php echo base_url() ?>';
    function printDiv(elem) {
        Popup(jQuery(elem).html());
    }

    function Popup(data)
    {

        var frame1 = $('<iframe />');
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
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 500);


        return true;
    }
</script>
<script>
    $(document).ready(function () {
        $('.detail_popover').popover({
            placement: 'right',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.view_data').click(function () {
            var certificateid = $(this).attr("id");
            $.ajax({
                url: "<?php echo base_url('admin/marksheet/view') ?>",
                method: "post",
                data: {certificateid: certificateid},
                dataType: 'JSON',
                success: function (data) {
                    $('#certificate_detail').html(data.page);
                    $('#myModal').modal("show");
                }
            });
        });
    });
</script>
<script type="text/javascript">
    function valueChanged()
    {
        if ($('#enable_student_img').is(":checked"))
            $("#enableImageDiv").show();
        else
            $("#enableImageDiv").hide();
    }
</script>
<!-- added on 02/02/26 -->
 <script>
$(document).on('click', '.delete-image', function () {

    if (!confirm('Are you sure you want to delete this image?')) {
        return false;
    }

    var btn = $(this);

    $.ajax({
        url: "<?php echo site_url('admin/marksheet/deleteImage'); ?>",
        type: "POST",
        data: {
            id: btn.data('id'),
            field: btn.data('field'),
            file: btn.data('file'),
            '<?php echo $this->security->get_csrf_token_name(); ?>':
            '<?php echo $this->security->get_csrf_hash(); ?>'
        },
        dataType: "json",
      success: function (res) {
    if (res.status === 1) {
        btn.closest('.form-group').find('.img-holder-box').remove();
        btn.closest('.form-group').find('input[type="file"]').show();
    } else {
        alert(res.message);
    }
}

    });
});
</script>
<!-- end -->
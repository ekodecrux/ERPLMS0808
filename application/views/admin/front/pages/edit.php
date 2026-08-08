<script src="<?php echo base_url(); ?>backend/plugins/ckeditor/ckeditor.js"></script>
<style type="text/css">
    .material-switch > input[type="checkbox"] {
        display: none;   
    }

    .material-switch > label {
        cursor: pointer;
        height: 0px;
        position: relative; 
        width: 40px;  
    }

    .material-switch > label::before {
        background: rgb(0, 0, 0);
        box-shadow: inset 0px 0px 10px rgba(0, 0, 0, 0.5);
        border-radius: 8px;
        content: '';
        height: 16px;
        margin-top: -8px;
        position:absolute;
        opacity: 0.3;
        transition: all 0.4s ease-in-out;
        width: 40px;
    }
    .material-switch > label::after {
        background: rgb(255, 255, 255);
        border-radius: 16px;
        box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.3);
        content: '';
        height: 24px;
        left: -4px;
        margin-top: -8px;
        position: absolute;
        top: -4px;
        transition: all 0.3s ease-in-out;
        width: 24px;
    }
    .material-switch > input[type="checkbox"]:checked + label::before {
        background: inherit;
        opacity: 0.5;
    }
    .material-switch > input[type="checkbox"]:checked + label::after {
        background: inherit;
        left: 20px;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-empire"></i> <?php echo $this->lang->line('front_cms'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <form id="form1" action="<?php echo site_url('admin/front/page/edit/' . $result['slug']) ?>" enctype="multipart/form-data" id="employeeform" name="employeeform" method="post" accept-charset="utf-8">
                <div class="col-md-9">
                    <!-- Horizontal Form -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('edit_page'); ?></h3>

                        </div><!-- /.box-header -->
                        <!-- form start -->

                        <div class="box-body">

                            <?php if ($this->session->flashdata('msg')) { ?>
                                <?php echo $this->session->flashdata('msg') ?>
                            <?php } ?>
                            <?php
                            if (isset($error_message)) {
                                echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                            }
                            ?>      
                            <?php echo $this->customlib->getCSRF(); ?>  

                            <input type="hidden" name="id" value="<?php echo $result['id'] ?>"/>
                            <div class="form-group">
                                <span><a href="<?php echo site_url() . $result['url']; ?>" target="_blank"><i class="fa fa-globe" aria-hidden="true"></i> <?php echo site_url() . $result['url']; ?></a></span>

                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1"><?php echo $this->lang->line('title'); ?></label><small class="req"> *</small>
                                <input id="title" name="title" placeholder="" type="text" class="form-control"  value="<?php echo set_value('title', $result['title']); ?>" />
                                <span class="text-danger"><?php echo form_error('title'); ?></span>
                            </div>
                            <div class="form-group">

                                <label class="pr20"><?php echo $this->lang->line('page_type'); ?></label>
                                <?php
                                foreach ($category as $cat_key => $cat_value) {
                                    ?>

                                    <label class="radio-inline">
                                        <input type="radio" value="<?php echo $cat_key ?>" name="content_category" <?php echo set_checkbox('content_category', $cat_key, set_value('content_category', in_array($cat_key, $result['category_content'])) ? TRUE : FALSE); ?> > <?php echo $this->lang->line($cat_key); ?></label>
                                    <?php
                                }
                                ?>

                                <span class="text-danger"></span>
                            </div>
                            <div class="dividerhr"></div>
                            <div class="formgroup10 mb10"> <!-- Submit button !-->
                                <label for="exampleInputEmail1"><?php echo $this->lang->line('description'); ?></label>
                                <button type="button" class="btn btn-primary btn-sm pull-right" id="media_images" data-toggle="modal" data-target="#mediaModal"><i class="fa fa-plus"></i>
                                    <?php echo $this->lang->line('add_media'); ?>
                                </button>
                            </div>  



                            <div class="form-group">  
                                <textarea id="editor1" name="description" placeholder="" type="text" class="form-control ss" >
                                    <?php echo set_value('description', $result['description']); ?>
                                </textarea>   
                                <span class="text-danger"><?php echo form_error('description'); ?></span>
                            </div>
                            <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Activate Home Page Section 1 </label>
                                <input type="radio" id="html" name="home_section1_active" value="1">
                                <label for="html">Active</label>
                                <input type="radio" id="css" name="home_section1_active" value="0">
                                <label for="css">Inactive</label>
                                
                               
                                <span class="text-danger"><?php echo form_error('home_section1_active'); ?></span>
                            </div> 
                             <div class="form-group">
                                <label for="exampleInputEmail1">Section 1 Title</label>
                                <textarea id="editor1" name="home_section1_title" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section1_title', $result['home_section1_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section1_title'); ?></span>
                            </div> 
                            <div class="form-group">
                                <label for="exampleInputEmail1">Point 1</label>
                                <textarea id="editor1" name="home_section1_pt1" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section1_pt1', $result['home_section1_pt1']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section1_pt1'); ?></span>
                            </div> 
                            <div class="form-group">
                                <label for="exampleInputEmail1">Point 2</label>
                                <textarea id="editor1" name="home_section1_pt2" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section1_pt2', $result['home_section1_pt2']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section1_pt2'); ?></span>
                            </div> 
                            <div class="form-group">
                                <label for="exampleInputEmail1">Point 3</label>
                                <textarea id="editor1" name="home_section1_pt3" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section1_pt3', $result['home_section1_pt3']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section1_pt3'); ?></span>
                            </div> 
                            <div class="form-group">
                                <label for="exampleInputEmail1">Point 4</label>
                                <textarea id="editor1" name="home_section1_pt4" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section1_pt4', $result['home_section1_pt4']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section1_pt4'); ?></span>
                            </div> 
                        </div>
                        </div><!-- /.box-body -->
                    </div>     
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Home Page Section 2<i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Status</label>
                                <input type="radio" id="html" name="home_section2_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="home_section2_active" value="0">
                                <label for="css">Hide</label>
                                
                                <span class="text-danger"><?php echo form_error('home_section2_active'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Title</label>
                                <textarea id="editor1" name="home_section2_title" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_title', $result['home_section2_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_title'); ?></span>
                            </div> 
                        </div>
                            <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Description</label>
                                <textarea id="editor1" name="home_section2_description" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_description', $result['home_section2_description']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_description'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 image</label>
                                <textarea id="editor1" name="home_section2_image" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_image', $result['home_section2_image']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_image'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Point 1 Heading</label>
                                <textarea id="editor1" name="home_section2_pt1head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_pt1head', $result['home_section2_pt1head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_pt1head'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Point 1 Description</label>
                                <textarea id="editor1" name="home_section2_pt1desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_pt1desc', $result['home_section2_pt1desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_pt1desc'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Point 2 Heading</label>
                                <textarea id="editor1" name="home_section2_pt2head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_pt2head', $result['home_section2_pt2head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_pt2head'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Point 2 Description</label>
                                <textarea id="editor1" name="home_section2_pt2desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_pt2desc', $result['home_section2_pt2desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_pt2desc'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Point 3 Heading</label>
                                <textarea id="editor1" name="home_section2_pt3head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_pt3head', $result['home_section2_pt3head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_pt3head'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Point 3 Description</label>
                                <textarea id="editor1" name="home_section2_pt3desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_pt3desc', $result['home_section2_pt3desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_pt3desc'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Point 4 Heading</label>
                                <textarea id="editor1" name="home_section2_pt4head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_pt4head', $result['home_section2_pt4head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_pt4head'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Section 2 Point 4 Description</label>
                                <textarea id="editor1" name="home_section2_pt4desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_section2_pt4desc', $result['home_section2_pt4desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_section2_pt4desc'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Teachers <i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Home Page Show Teachers</label>
                                <input type="radio" id="html" name="home_teachers_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="home_teachers_active" value="0">
                                <label for="css">Hide</label>
                                
                                <span class="text-danger"><?php echo form_error('home_teachers_active'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Events<i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show Events </label>
                                <input type="radio" id="html" name="events_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="events_active" value="0">
                                <label for="css">Hide</label>
                                <span class="text-danger"><?php echo form_error('events_active'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">News<i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show News</label>
                                <input type="radio" id="html" name="news_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="news_active" value="0">
                                <label for="css">Hide</label>
                                <span class="text-danger"><?php echo form_error('news_active'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Gallery <i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show Gallery</label>
                                <input type="radio" id="html" name="gallery_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="gallery_active" value="0">
                                <label for="css">Hide</label>
                                
                                <span class="text-danger"><?php echo form_error('gallery_active'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse"> Facilities <i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show Facilities</label>
                                <input type="radio" id="html" name="home_facilities_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="home_facilities_active" value="0">
                                <label for="css">Hide</label>
                                <span class="text-danger"><?php echo form_error('home_facilities_active'); ?></span>
                            </div> 
                        </div>
                          <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Title</label>
                                <textarea id="editor1" name="home_facilities_title" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_title', $result['home_facilities_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_title'); ?></span>
                            </div> 
                        </div>
                             <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 1 Heading</label>
                                <textarea id="editor1" name="home_facilities_pt1head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt1head', $result['home_facilities_pt1head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt1head'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 1 Description</label>
                                <textarea id="editor1" name="home_facilities_pt1desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt1desc', $result['home_facilities_pt1desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt1desc'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 2 Heading</label>
                                <textarea id="editor1" name="home_facilities_pt2head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt2head', $result['home_facilities_pt2head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt2head'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 2 Description</label>
                                <textarea id="editor1" name="home_facilities_pt2desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt2desc', $result['home_facilities_pt2desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt2desc'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 3 Heading</label>
                                <textarea id="editor1" name="home_facilities_pt3head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt3head', $result['home_facilities_pt3head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt3head'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 3 Description</label>
                                <textarea id="editor1" name="home_facilities_pt3desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt3desc', $result['home_facilities_pt3desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt3desc'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 4 Heading</label>
                                <textarea id="editor1" name="home_facilities_pt4head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt4head', $result['home_facilities_pt4head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt4head'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 4 Description</label>
                                <textarea id="editor1" name="home_facilities_pt4desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt4desc', $result['home_facilities_pt4desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt4desc'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 5 Heading</label>
                                <textarea id="editor1" name="home_facilities_pt5head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt5head', $result['home_facilities_pt5head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt5head'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 5 Description</label>
                                <textarea id="editor1" name="home_facilities_pt5desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt5desc', $result['home_facilities_pt5desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt5desc'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 6 Heading</label>
                                <textarea id="editor1" name="home_facilities_pt6head" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt6head', $result['home_facilities_pt6head']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt6head'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Facilities Point 6 Description</label>
                                <textarea id="editor1" name="home_facilities_pt6desc" placeholder="" type="text" class="form-control" ><?php echo set_value('home_facilities_pt6desc', $result['home_facilities_pt6desc']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_facilities_pt6desc'); ?></span>
                            </div> 
                        </div>
                    
                    </div>
                    <!-- /.Section -->
                       <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Teachers<i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show Teachers</label>
                                <input type="radio" id="html" name="home_teachers_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="home_teachers_active" value="0">
                                <label for="css">Hide</label>
                               
                                <span class="text-danger"><?php echo form_error('home_testimo_active'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Teacher Name 1</label>
                                <textarea id="editor1" name="teacher_name1" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_name1', $result['teacher_name1']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_name1'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Teacher Photo 1</label>
                                <textarea id="editor1" name="teacher_photo1" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_photo1', $result['teacher_photo1']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_photo1'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Teacher Position 1</label>
                                <textarea id="editor1" name="teacher_subject1" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_subject1', $result['teacher_subject1']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_subject1'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Teacher Name 2</label>
                                <textarea id="editor1" name="teacher_name2" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_name2', $result['teacher_name2']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_name2'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Teacher Photo 2</label>
                                <textarea id="editor1" name="teacher_photo2" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_photo2', $result['teacher_photo2']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_photo2'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Teacher Position 2</label>
                                <textarea id="editor1" name="teacher_subject2" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_subject2', $result['teacher_subject2']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_subject2'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Teacher Name 3</label>
                                <textarea id="editor1" name="teacher_name3" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_name3', $result['teacher_name3']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_name3'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Teacher Photo 3</label>
                                <textarea id="editor1" name="teacher_photo3" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_photo3', $result['teacher_photo3']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_photo3'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Subject Position 3</label>
                                <textarea id="editor1" name="teacher_subject3" placeholder="" type="text" class="form-control" ><?php echo set_value('teacher_subject3', $result['teacher_subject3']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('teacher_subject3'); ?></span>
                            </div> 
                        </div>
                        
                    </div>
                    <!-- /.Section -->
                <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Testimonial<i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show Testimonial</label>
                                <input type="radio" id="html" name="home_testimo_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="home_testimo_active" value="0">
                                <label for="css">Hide</label>
                               
                                <span class="text-danger"><?php echo form_error('home_testimo_active'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Name 1</label>
                                <textarea id="editor1" name="home_testimo1_name" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo1_name', $result['home_testimo1_name']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo1_name'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Photo 1</label>
                                <textarea id="editor1" name="home_testimo1_pic" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo1_pic', $result['home_testimo1_pic']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo1_pic'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Position 1</label>
                                <textarea id="editor1" name="home_testimo1_title" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo1_title', $result['home_testimo1_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo1_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Words 1</label>
                                <textarea id="editor1" name="home_testimo1_descri" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo1_descri', $result['home_testimo1_descri']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo1_descri'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Name 2</label>
                                <textarea id="editor1" name="home_testimo2_name" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo2_name', $result['home_testimo2_name']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo2_name'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Photo 2</label>
                                <textarea id="editor1" name="home_testimo2_pic" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo2_pic', $result['home_testimo2_pic']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo2_pic'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Position 2</label>
                                <textarea id="editor1" name="home_testimo2_title" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo2_title', $result['home_testimo2_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo2_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Words 2</label>
                                <textarea id="editor1" name="home_testimo2_descri" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo2_descri', $result['home_testimo2_descri']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo2_descri'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Name 3</label>
                                <textarea id="editor1" name="home_testimo3_name" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo3_name', $result['home_testimo3_name']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo3_name'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Photo 3</label>
                                <textarea id="editor1" name="home_testimo3_pic" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo3_pic', $result['home_testimo3_pic']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo3_pic'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Words 3</label>
                                <textarea id="editor1" name="home_testimo3_title" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo3_title', $result['home_testimo3_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo3_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Parent Position 3</label>
                                <textarea id="editor1" name="home_testimo3_descri" placeholder="" type="text" class="form-control" ><?php echo set_value('home_testimo3_descri', $result['home_testimo3_descri']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('home_testimo3_descri'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Stats<i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show Stats</label>
                                <input type="radio" id="html" name="stats_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="stats_active" value="0">
                                <label for="css">Hide</label>
                               
                                <span class="text-danger"><?php echo form_error('stats_active'); ?></span>
                            </div> 
                        </div>
                           <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Stats Title 1</label>
                                <textarea id="editor1" name="stats1_title" placeholder="" type="text" class="form-control" ><?php echo set_value('stats1_title', $result['stats1_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('stats1_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Stats Number 1</label>
                                <textarea id="editor1" name="stats1_number" placeholder="" type="text" class="form-control" ><?php echo set_value('stats1_number', $result['stats1_number']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('stats1_number'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Stats Title 2</label>
                                <textarea id="editor1" name="stats2_title" placeholder="" type="text" class="form-control" ><?php echo set_value('stats2_title', $result['stats2_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('stats2_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Stats Number 2</label>
                                <textarea id="editor1" name="stats2_number" placeholder="" type="text" class="form-control" ><?php echo set_value('stats2_number', $result['stats2_number']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('stats2_number'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Stats Title 3</label>
                                <textarea id="editor1" name="stats3_title" placeholder="" type="text" class="form-control" ><?php echo set_value('stats3_title', $result['stats3_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('stats3_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Stats Number 3</label>
                                <textarea id="editor1" name="stats3_number" placeholder="" type="text" class="form-control" ><?php echo set_value('stats3_number', $result['stats3_number']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('stats3_number'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Stats Title 4</label>
                                <textarea id="editor1" name="stats4_title" placeholder="" type="text" class="form-control" ><?php echo set_value('stats4_title', $result['stats4_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('stats4_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Stats Number 4</label>
                                <textarea id="editor1" name="stats4_number" placeholder="" type="text" class="form-control" ><?php echo set_value('stats4_number', $result['stats4_number']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('stats4_number'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">About Us Page <i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show About Section 1</label>
                                <input type="radio" id="html" name="about_section1_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="about_section1_active" value="0">
                                <label for="css">Hide</label>
                               
                                <span class="text-danger"><?php echo form_error('about_section1_active'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">about_section1_title</label>
                                <textarea id="editor1" name="about_section1_title" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section1_title', $result['about_section1_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section1_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">about_section1_description</label>
                                <textarea id="editor1" name="about_section1_description" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section1_description', $result['about_section1_description']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section1_description'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">About Section 1 Image</label>
                                <textarea id="editor1" name="about_section1_image" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section1_image', $result['about_section1_image']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section1_image'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">About Point 1</label>
                                <textarea id="editor1" name="about_section1_pt1" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section1_pt1', $result['about_section1_pt1']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section1_pt1'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">About Point 2</label>
                                <textarea id="editor1" name="about_section1_pt2" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section1_pt2', $result['about_section1_pt2']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section1_pt2'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">About Point 3</label>
                                <textarea id="editor1" name="about_section1_pt3" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section1_pt3', $result['about_section1_pt3']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section1_pt3'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">About Point 4</label>
                                <textarea id="editor1" name="about_section1_pt4" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section1_pt4', $result['about_section1_pt4']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section1_pt4'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show About Section 2</label>
                                 <input type="radio" id="html" name="about_section2_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="about_section2_active" value="0">
                                <label for="css">Hide</label>
                               
                                <span class="text-danger"><?php echo form_error('about_section2_active'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">About Section 2 Title</label>
                                <textarea id="editor1" name="about_section2_title" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section2_title', $result['about_section2_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section2_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">About Section 2 Description</label>
                                <textarea id="editor1" name="about_section2_description" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section2_description', $result['about_section2_description']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section2_description'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">About Section 2 Image</label>
                                <textarea id="editor1" name="about_section2_image" placeholder="" type="text" class="form-control" ><?php echo set_value('about_section2_image', $result['about_section2_image']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('about_section2_image'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                    <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Director's page <i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show Director's Page</label>
                                 <input type="radio" id="html" name="dir_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="dir_active" value="0">
                                <label for="css">Hide</label>
                               
                                <span class="text-danger"><?php echo form_error('dir_active'); ?></span>
                            </div> 
                        </div>
                         <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Heading</label>
                                <textarea id="editor1" name="dir_title" placeholder="" type="text" class="form-control" ><?php echo set_value('dir_title', $result['dir_title']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('dir_title'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Director Message</label>
                                <textarea id="editor1" name="dir_message" placeholder="" type="text" class="form-control" ><?php echo set_value('dir_message', $result['dir_message']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('dir_message'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Director Name</label>
                                <textarea id="editor1" name="dir_name" placeholder="" type="text" class="form-control" ><?php echo set_value('dir_name', $result['dir_name']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('dir_name'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Dirctor Email</label>
                                <textarea id="editor1" name="dir_email" placeholder="" type="text" class="form-control" ><?php echo set_value('dir_email', $result['dir_email']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('dir_email'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Dictor Photo</label>
                                <textarea id="editor1" name="dir_photo" placeholder="" type="text" class="form-control" ><?php echo set_value('dir_photo', $result['dir_photo']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('dir_photo'); ?></span>
                            </div> 
                        </div>
                       
                    </div>
                    <!-- /.Section -->
                     <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Timetable Page <i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Show Timetable </label>
                                  <input type="radio" id="html" name="timetable_active" value="1">
                                <label for="html">Show</label>
                                <input type="radio" id="css" name="timetable_active" value="0">
                                <label for="css">Hide</label>
                               
                                <span class="text-danger"><?php echo form_error('timetable_active'); ?></span>
                            </div> 
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Timetable Image Link</label>
                                <textarea id="editor1" name="timetable" placeholder="" type="text" class="form-control" ><?php echo set_value('timetable', $result['timetable']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('timetable'); ?></span>
                            </div> 
                        </div>
                    </div>
                    <!-- /.Section -->
                       <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Footer Description <i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Footer Description</label>
                                <textarea id="editor1" name="footer_description" placeholder="" type="text" class="form-control" ><?php echo set_value('footer_description', $result['footer_description']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('footer_description'); ?></span>
                            </div> 
                        </div>
                        
                    </div>
                    <!-- /.Section -->
                   
                       <!-- Section -->
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse">Google MAP Location URL <i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Enter iFrame URL Only</label>
                                <textarea id="editor1" name="map_url" placeholder="" type="text" class="form-control" ><?php echo set_value('map_url', $result['map_url']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('map_url'); ?></span>
                            </div> 
                        </div>
                        
                    </div>
                    <!-- /.Section -->
                   
                    <div class="panel box box-primary">     
                        <div class="box-header with-border">
                            <a class="btn boxplus" data-widget="collapse" data-original-title="Collapse"><?php echo $this->lang->line('seo_detail'); ?><i class="fa fa-plus"></i>
                            </a>
                        </div> 
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1"><?php echo $this->lang->line('meta_title'); ?></label>
                                <input id="meta_title" name="meta_title" placeholder="" type="text" class="form-control"  value="<?php echo set_value('meta_title', $result['meta_title']); ?>" />
                                <span class="text-danger"><?php echo form_error('meta_title'); ?></span>
                            </div> 
                            <div class="form-group">
                                <label for="exampleInputEmail1"><?php echo $this->lang->line('meta_keyword'); ?></label>
                                <input id="meta_keywords" name="meta_keywords" placeholder="" type="text" class="form-control"  value="<?php echo set_value('meta_keywords', $result['meta_keyword']); ?>" />
                                <span class="text-danger"><?php echo form_error('meta_keywords'); ?></span>
                            </div> 
                            <div class="form-group">
                                <label for="exampleInputEmail1"><?php echo $this->lang->line('meta_description'); ?></label>
                                <textarea id="editor1" name="meta_description" placeholder="" type="text" class="form-control" ><?php echo set_value('meta_description', $result['meta_description']); ?></textarea>
                                <span class="text-danger"><?php echo form_error('meta_description'); ?></span>
                            </div> 
                        </div>
                    </div>



                </div><!--/.col (right) -->
                <!-- left column -->
                <div class="col-md-3 col-sm-12">
                    <!-- page settings -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('sidebar_setting'); ?></h3>
                            <div class="box-tools pull-right">
                                <!-- Buttons, labels, and many other things can be placed here! -->
                                <!-- Here is a label for example -->
                                <button class="btn btn-box-tool" data-placement="left" data-widget="collapse" data-toggle="tooltip"  title="Collapse"><i class="fa fa-minus"></i></button>
                            </div><!-- /.box-tools -->
                        </div><!-- /.box-header -->

                        <div class="box-body">



                            <div class="form-group">
                                <label for="exampleInputEmail1"><?php echo $this->lang->line('sidebar'); ?></label>
                                <div class="material-switch pull-right">
                                    <input id="sidebar" name="sidebar" type="checkbox" class="chk"  <?php echo set_checkbox('sidebar', '1', (set_value('sidebar', $result['sidebar']) == 1) ? TRUE : FALSE); ?> value="1"  />
                                    <label for="sidebar" class="label-success"></label>
                                </div>
                            </div>                      

                        </div><!-- /.box-body -->
                    </div><!-- /.box -->              

                    <!-- page image -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('featured_image'); ?></h3>
                            <div class="box-tools pull-right">
                                <!-- Buttons, labels, and many other things can be placed here! -->
                                <!-- Here is a label for example -->
                                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" data-placement="left" title="Collapse"><i class="fa fa-minus"></i></button>
                            </div><!-- /.box-tools -->
                        </div><!-- /.box-header -->

                        <div class="box-body">
                            <div class="form-group">
                                <div class="input-group input-group-sm">
                                    <input class="form-control iframe-btn" placeholder="<?php echo $this->lang->line('select_image'); ?>" type="text" name="image" id="image" value="<?php echo $result['feature_image']; ?>">
                                    <span class="input-group-btn">
                                        <a href="#" class="btn cfees feture_image_btn" id="feture_image" data-toggle="tooltip" data-title="<?php echo $this->lang->line('select_image'); ?>" type="button" ><i class="fa fa-folder-open"></i></a>
                                        <a  href="#" class="btn removegraybtn delete_media" id="image" data-toggle="tooltip" data-title="<?php echo $this->lang->line('delete'); ?>" type="button"><i class="fa fa-trash"></i></a>

                                    </span>
                                </div>
                                <?php
                                $image_display = " display: none";
                                if ($result['feature_image'] != "") {
                                    $image_display = "";
                                }
                                ?>
                                <div id="image_preview" class="thumbnail" style="margin-top: 10px; <?php echo $image_display; ?>">
                                    <img src="<?php echo $result['feature_image']; ?>" class="img-responsive feature_image_url" >
                                </div>
                            </div>
                        </div>
                      <!-- /.box-body -->
                    </div><!-- /.box -->

                     <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('featured_image2'); ?></h3>
                            <div class="box-tools pull-right">
                                <!-- Buttons, labels, and many other things can be placed here! -->
                                <!-- Here is a label for example -->
                                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" data-placement="left" title="Collapse"><i class="fa fa-minus"></i></button>
                            </div><!-- /.box-tools -->
                        </div><!-- /.box-header -->

                        <div class="box-body">
                            <div class="form-group">
                                <div class="input-group input-group-sm">
                                    <input class="form-control iframe-btn" placeholder="<?php echo $this->lang->line('select_image'); ?>" type="text" name="image2" id="image2" value="<?php echo $result['feature_image2']; ?>">
                                    <span class="input-group-btn">
                                        <a href="#" class="btn cfees feture_image_btn" id="feture_image2" data-toggle="tooltip" data-title="<?php echo $this->lang->line('select_image'); ?>" type="button" ><i class="fa fa-folder-open"></i></a>
                                        <a  href="#" class="btn removegraybtn delete_media" id="image2" data-toggle="tooltip" data-title="<?php echo $this->lang->line('delete'); ?>" type="button"><i class="fa fa-trash"></i></a>

                                    </span>
                                </div>
                                <?php
                                $image_display = " display: none";
                                if ($result['feature_image2'] != "") {
                                    $image_display = "";
                                }
                                ?>
                                <div id="image_preview" class="thumbnail" style="margin-top: 10px; <?php echo $image_display; ?>">
                                    <img src="<?php echo $result['feature_image2']; ?>" class="img-responsive feature_image_url" >
                                </div>
                            </div>
                        </div>
                      <!-- /.box-body -->
                    </div>
                   
                    <!-- Save button -->
                    <div class="box box-primary">
                        <div class="box-body">
                            <button type="submit" class="btn cfees btn-block"><i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>
                        </div><!-- /.box-body -->
                    </div><!-- /.box -->
                </div><!-- /.col-md-4 -->

            </form>
        </div>

    </section><!-- /.content -->
</div><!-- /.content-wrapper -->
<script>

    $(document).ready(function () {
        var popup_target = 'media_images';
    
        CKEDITOR.replace('editor1',
                {
                    entities: false//

                });
        $('#mediaModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });
        $(document).on('click', '.feture_image_btn', function (event) {
//          $('#mediaModal').modal("show");
            $("#mediaModal").modal('toggle', $(this));
        });
        $('#mediaModal').on('show.bs.modal', function (event) {
            var a = $(event.relatedTarget) // Button that triggered the modal
            popup_target = a[0].id;
            var button = $(event.relatedTarget) // Button that triggered the modal
            console.log(button);
            var $modalDiv = $(event.delegateTarget);
            $('.modal-media-body').html("");
            $.ajax({
                type: "POST",
                url: baseurl + "admin/front/media/getMedia",
                dataType: 'text',
                data: {},
                beforeSend: function () {

                    $modalDiv.addClass('modal_loading');
                },
                success: function (data) {
                    $('.modal-media-body').html(data);
                },
                error: function (xhr) { // if error occured
                    $modalDiv.removeClass('modal_loading');
                },
                complete: function () {
                    $modalDiv.removeClass('modal_loading');
                },
            });
        });

        $('.detail_popover').popover({
            placement: 'right',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });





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

            if (popup_target === "media_images") {
                if (typeof content_html !== "undefined") {
                    if (is_image === 1) {
                        content = '<img src="' + content_html + '">';
                    } else if (content_type == "video") {

                        var youtubeID = YouTubeGetID(vid_url);


                        content = '<iframe id="video" width="420" height="315" src="//www.youtube.com/embed/' + youtubeID + '?rel=0" frameborder="0" allowfullscreen></iframe>';

                    } else {
                        content = '<a href="' + content_html + '">' + content_name + '</a>';

                    }
                    InsertHTML(content);
                    $('#mediaModal').modal('hide');
                }
            } else {
                if (is_image === 1) {


                    addImage(content_html);
                } else {
                    //error show  
                }
                $('#mediaModal').modal('hide');
            }

        });
        function YouTubeGetID(url) {
            var ID = '';
            url = url.replace(/(>|<)/gi, '').split(/(vi\/|v=|\/v\/|youtu\.be\/|\/embed\/)/);
            if (url[2] !== undefined) {
                ID = url[2].split(/[^0-9a-z_\-]/i);
                ID = ID[0];
            } else {
                ID = url;
            }
            return ID;
        }
        $(document).on("click", ".pagination li a", function (event) {
            event.preventDefault();
            var page = $(this).data("ci-pagination-page");
            load_country_data(page);
        });
    });
    function addImage(content_html) {
        $('.feature_image_url').attr('src', content_html);
        $('#image').val(content_html);
        $('#image_preview').css("display", "block");
    }

    $(document).on('click', '.delete_media', function () {
        $('.feature_image_url').attr('src', '');
        $('#image').val('');
        $('#image_preview').css("display", "none");
    });

    function InsertHTML(content_html) {
        // Get the editor instance that we want to interact with.
        var editor = CKEDITOR.instances.editor1;


        // Check the active editing mode.
        if (editor.mode == 'wysiwyg')
        {
            editor.insertHtml(content_html);
        } else
            alert('You must be in WYSIWYG mode!');
    }



</script>



<!-- Modal -->
<div class="modal fade" id="mediaModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog pup100" role="document">
        <div class="modal-content modal-media-content">
            <div class="modal-header modal-media-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title modal-media-title" id="myModalLabel"><?php echo $this->lang->line('media_manager'); ?></h4>
            </div>
            <div class="modal-body modal-media-body pupscroll">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <button type="button" class="btn btn-primary add_media"><?php echo $this->lang->line('add'); ?></button>
            </div>
        </div>
    </div>
</div>
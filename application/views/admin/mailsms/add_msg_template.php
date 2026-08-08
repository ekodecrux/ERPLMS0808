<style type="text/css">
    .scrollit {
        height:210px;
        overflow-y:scroll;
        list-style-type: none;
    }
    .dual-list .list-group {
        margin-top: 8px;
    }

    .list-left li, .list-right li {
        cursor: pointer;
    }

    .list-arrows {
        padding-top: 100px;
    }

    .list-arrows button {
        margin-bottom: 20px;
    }
</style>

<script src="<?php echo base_url(); ?>backend/plugins/ckeditor/ckeditor.js"></script>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-bullhorn"></i> <?php echo $this->lang->line('communicate'); ?></h1>
    </section>
    <section class="content">

        <div class="row">
            <div class="col-md-12">

                <!-- Custom Tabs (Pulled to the right) -->
                <div class="nav-tabs-custom theme-shadow">
                   
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_group">
                             <div class="box-header ptbnull"></div>
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-search"></i> Add Message Template</h3>
                
                            </div>
                             <form action="<?php echo site_url('admin/mailsms/add_msg_template') ?>" method="post" id="group_form">

                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('title'); ?></label><small class="req"> *</small>
                                                <input autofocus="" value="<?php if(isset($t_edit)) { echo $t_edit['temp_name']; } ?>" class="form-control" name="temp_name">
                                            </div>

                                            <div class="form-group">
                                                <label>Template Id</label><small class="req"> *</small>
                                                <input autofocus="" value="<?php if(isset($t_edit)) { echo $t_edit['temp_id']; } ?>" class="form-control" name="temp_id">
                                            </div>
                                             <div class="form-group">
                                                <label>Route Id</label><small class="req"> *</small>
                                                <input autofocus="" value="<?php if(isset($t_edit)) { echo $t_edit['route_id']; } ?>" class="form-control" name="route_id">
                                            </div>
                                              <div class="form-group">
                                                <label>Template Type</label><small class="req"> *</small>
                                                <select class="form-control" name="type" >
                                                    <option disabled="" value="" >Select</option>
                                                    <option value="text" <?php if(isset($t_edit) && $t_edit['type']==
                                                    "text") echo "selected=''"; ?> >Text</option>
                                                    <option <?php if(isset($t_edit) && $t_edit['type']=="unicode") echo "selected=''"; ?>   value="unicode" >Unicode</option>
                                                </select>
                                            </div>
                                        
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('message'); ?></label><small class="req"> *</small>


                                                <textarea id="group_msg_text" name="template" class="form-control " cols="10" rows="10"><?php if(isset($t_edit)) { echo $t_edit['template']; } ?></textarea>

                                            </div>
                                             <h3>For Meta SMS Only</h3>
                                             <div class="form-group">
    <label>Meta Template ID</label>
    <input class="form-control"
           name="temp_header"
           value="<?php if(isset($t_edit)) { echo $t_edit['temp_header']; } ?>">
</div>
<div class="form-group">
    <label>Variable 1</label>
    <input class="form-control"
           name="variable_1"
           value="<?php if(isset($t_edit)) { echo $t_edit['variable_1']; } ?>">
</div>

<div class="form-group">
    <label>Variable 2</label>
    <input class="form-control"
           name="variable_2"
           value="<?php if(isset($t_edit)) { echo $t_edit['variable_2']; } ?>">
</div>

<div class="form-group">
    <label>Variable 3</label>
    <input class="form-control"
           name="variable_3"
           value="<?php if(isset($t_edit)) { echo $t_edit['variable_3']; } ?>">
</div>

<div class="form-group">
    <label>Variable 4</label>
    <input class="form-control"
           name="variable_4"
           value="<?php if(isset($t_edit)) { echo $t_edit['variable_4']; } ?>">
</div>

<div class="form-group">
    <label>Variable 5</label>
    <input class="form-control"
           name="variable_5"
           value="<?php if(isset($t_edit)) { echo $t_edit['variable_5']; } ?>">
</div>

<div class="form-group">
    <label>Variable 6</label>
    <input class="form-control"
           name="variable_6"
           value="<?php if(isset($t_edit)) { echo $t_edit['variable_6']; } ?>">
</div>
                                        </div>
                                        <div class="col-md-8">

                                           <table class="table table-striped table-bordered table-hover example" >
                                               <thead>
                                                    <tr>
                                                        <th>
                                                            Title
                                                        </th>
                                                        <th>
                                                            Template Id
                                                        </th>
                                                        <th>
                                                            Type
                                                        </th>
                                                        <th>
                                                            Template
                                                        </th>
                                                        <th>
                                                            Meta Header
                                                        </th>
                                                        <th>Variable 1</th>
            <th>Variable 2</th>
            <th>Variable 3</th>
            <th>Variable 4</th>
            <th>Variable 5</th>
            <th>Variable 6</th>
                                                        <th>
                                                            Action
                                                        </th>
                                                    </tr>  
                                               </thead>
                                               <tbody>
                                                   <?php 
                                                    foreach ($t as $value) {
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <?php echo $value['temp_name'] ?>
                                                            </td>
                                                             <td>
                                                                <?php echo $value['temp_id'] ?>
                                                            </td>
                                                             <td>
                                                                <?php echo $value['type'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $value['template'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $value['temp_header'] ?>
                                                            </td>
                                                            <td><?php echo $value['variable_1']; ?></td>
                <td><?php echo $value['variable_2']; ?></td>
                <td><?php echo $value['variable_3']; ?></td>
                <td><?php echo $value['variable_4']; ?></td>
                <td><?php echo $value['variable_5']; ?></td>
                <td><?php echo $value['variable_6']; ?></td>
                                                            <td>    
                                                                     <a href="<?php echo base_url(); ?>admin/mailsms/edit_template/<?php echo $value['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>
                                                       
                                                        <a href="<?php echo base_url(); ?>admin/mailsms/delete_template/<?php echo $value['id'] ?>"class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                            <i class="fa fa-remove"></i>
                                                        </a>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                   ?>
                                               </tbody>
                                           </table>
                                        </div>
                                    </div>

                                </div>
                                <!-- /.box-body -->
                                <div class="box-footer">
                                    <div class="">
                                        <?php
                                            if(isset($t_edit)){
                                                ?>
                                                <input type="hidden" name="eid" value="<?php echo $t_edit['id'] ?>" >
                                                  <button type="submit" name="btnedit" class="btn btn-primary submit_group" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Sending" ><i class="fa fa-envelope-o"></i> Update</button>
                                                <?php
                                            }  
                                            else{
                                                ?>
                                                  <button type="submit" name="submit" class="btn btn-primary submit_group" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Sending" ><i class="fa fa-envelope-o"></i> Add</button>
                                                <?php
                                            }  
                                        ?>
                                      

                                    </div>

                                </div>
                                <!-- /.box-footer -->
                            </form>
                        </div>
                        <!-- /.tab-pane -->
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>



<script>
    $(document).ready(function () {
        CKEDITOR.replaceClass = 'ckeditor';
    });
</script>
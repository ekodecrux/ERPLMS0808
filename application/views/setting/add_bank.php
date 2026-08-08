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
                                    <h3 class="box-title"><i class="fa fa-search"></i> Add Bank Accounts</h3>
                    
                                </div>
                                                
                            <?php
                                if(isset($t_edit)){
                                    ?>
                                       <form action="<?php echo site_url('schsettings/bank_edit/'.$t_edit['id']) ?>" method="post" id="group_form">
                                    <?php
                                }
                                else{
                                    ?>
                                       <form action="<?php echo site_url('schsettings/bank') ?>" method="post" id="group_form">
                                    <?php
                                }
                             ?>
                         

                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Name</label><small class="req"> *</small>
                                                <input autofocus="" value="<?php if(isset($t_edit)) { echo $t_edit['Name']; } ?>" class="form-control" name="Name">
                                            </div>

                                            <div class="form-group">
                                                <label>Account No</label><small class="req"> *</small>
                                                <input autofocus="" value="<?php if(isset($t_edit)) { echo $t_edit['account_no']; } ?>" class="form-control" name="account_no">
                                            </div>
                                             <div class="form-group">
                                                <label>IFSC</label><small class="req"> *</small>
                                                <input autofocus="" value="<?php if(isset($t_edit)) { echo $t_edit['ifsc']; } ?>" class="form-control" name="ifsc">
                                            </div>
                                              
                                            <div class="form-group">
                                                <label>Branch </label><small class="req"> *</small>
                                                <input autofocus="" value="<?php if(isset($t_edit)) { echo $t_edit['branch']; } ?>" class="form-control" name="branch">
                                            </div>
                                              
                                         

                                        </div>
                                        <div class="col-md-8">

                                           <table class="table table-striped table-bordered table-hover example" >
                                               <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Account No</th>
                                                        <th>IFSC</th>
                                                        <th>Branch</th>
                                                        <th>Default</th>
                                                        <th>Action</th>
                                                    </tr>  
                                               </thead>
                                               <tbody>
                                                    
                                                    <?php foreach ($banks as $value) { ?>
                                                    
                                                    <tr>
                                                        
                                                        <td><?php echo $value['Name']; ?></td>
                                                        <td><?php echo $value['account_no']; ?></td>
                                                        <td><?php echo $value['ifsc']; ?></td>
                                                        <td><?php echo $value['branch']; ?></td>
                                                        <td>
                                                            <?php if($value['is_default']==1){ ?>
                                                                
                                                                <span class="label label-success">Active</span>
                                                            
                                                            <?php }else{ ?>
                                                                
                                                                <a href="<?php echo base_url('schsettings/default_bank/'.$value['id']); ?>">
                                                                    <span class="label label-primary">In Active</span>
                                                                </a>
                                                            
                                                            <?php } ?>
                                                        
                                                        </td>
                                                        <td>    
                                                            <a href="<?php echo base_url(); ?>schsettings/bank_edit/<?php echo $value['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                       
                                                            <a href="<?php echo base_url(); ?>schsettings/delete_bank/<?php echo $value['id'] ?>"class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                                <i class="fa fa-remove"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                
                                                <?php } ?>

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
                                                  <button type="submit" name="btnedit" class="btn btn-primary submit_group" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Sending" > Update</button>
                                                <?php
                                            }  
                                            else{
                                                ?>
                                                  <button type="submit" name="submit" class="btn btn-primary submit_group" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Sending" > Add</button>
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
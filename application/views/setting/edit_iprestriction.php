<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">  

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <?php
            if ($this->rbac->hasPrivilege('exam_group', 'can_add')) { ?>
                <div class="col-md-4">
                    <!-- Horizontal Form -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"> Add IP Address</h3>
                        </div><!-- /.box-header -->
                        <form action="<?php echo site_url('schsettings/edit_iprestriction/'.$edit_ip['id']); ?>" method="post">
                            <div class="box-body">
                                
                                <?php if ($this->session->flashdata('msg')) {
                                    
                                    echo $this->session->flashdata('msg');
                                }

                                if (isset($error_message)) {
                                    
                                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                
                                } ?>
                                
                                <?php echo $this->customlib->getCSRF(); ?>
                                
                                <input autofocus="" name="id" placeholder="" type="hidden" class="form-control"  value="<?php echo $edit_ip['id']; ?>" />

                                <div class="form-group">
                                    <label for="ipaddress">Ip Address <small class="req">*</small></label> 
                                    <input autofocus="" name="ip_address" placeholder="" type="text" class="form-control"  value="<?php echo $edit_ip['ip_address']; ?>" />
                                    <span class="text-danger"><?php echo form_error('ip_address'); ?></span>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label> 
                                    <textarea name="desc" placeholder="" type="text" class="form-control"  value="<?php echo set_value('desc'); ?>" /><?php echo $edit_ip['description']; ?></textarea>
                                    <span class="text-danger"><?php echo form_error('desc'); ?></span>
                                </div>
                                
                                <div class="form-group">
                                    <label for="restriction_type">Restriction Type</label> <small class="req">*</small>
                                    <select name="restriction_type" id="restriction_type" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <option value="ALLOW" <?php echo set_select('restriction_type', 'ALLOW', $edit_ip['restriction_type'] == 'ALLOW'); ?>>Allow</option>
                                        <option value="DENY" <?php echo set_select('restriction_type', 'DENY', $edit_ip['restriction_type'] == 'DENY'); ?>>Block</option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('restriction_type'); ?></span>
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
            if ($this->rbac->hasPrivilege('exam_group', 'can_add')) {
                echo "8";
            } else {
                echo "12";
            }
            ?>">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">IP Restriction List</h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="mailbox-messages table-responsive">
                            <div class="download_label"> <?php echo $this->lang->line('exam') . " " . $this->lang->line('group') . " " . $this->lang->line('list') ?></div>
                            <table class="table table-hover table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>IP Address</th>
                                        <th>Desctiption</th>
                                        <th>Restriction Type</th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <?php
                                    if (!empty($ips)) { 

                                        foreach ($ips as $ip) { ?>
                                            
                                            <tr>
                                                <td class="mailbox-name"><?php echo $ip['ip_address']; ?></td>
                                                <td class="mailbox-name"><?php echo $ip['description']; ?></td>
                                                <td class="mailbox-name">
                                                    
                                                    <?php if($ip['restriction_type']=='ALLOW'){ ?>
                                                        
                                                        <span class="label label-success">
                                                        <?php echo $ip['restriction_type']; ?>
                                                        </span>

                                                    <?php }else{ ?>

                                                        <span class="label label-danger">
                                                        <?php echo $ip['restriction_type']; ?>
                                                        </span>

                                                    <?php } ?>
                                                    
                                                    
                                                </td>
                                                <td class="mailbox-date pull-right">
                                                
                                                    <a data-placement="left" href="<?php echo site_url('schsettings/edit_iprestriction/' . $ip['id']); ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                        
                                                    <a data-placement="left" href="<?php echo site_url('schsettings/remove_ip_restriction/' . $ip['id']); ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                        <i class="fa fa-remove"></i>
                                                    </a>
                                                
                                                </td>

                                            </tr>
                                            
                                            <?php
                                        }
                                    
                                    }else{ ?>

                                        <tr><td colspan="4">No record found...</td></tr>
                                    
                                    <?php } ?>

                                </tbody>
                            </table><!-- /.table -->



                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->
                </div>
            </div><!--/.col (left) -->

        </div>

    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

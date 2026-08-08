<div class="content-wrapper" style="min-height: 946px;">
   <section class="content-header">
      <h1>
         <i class="fa fa-gears"></i> <?php echo $this->lang->line('system_settings'); ?><small><?php echo $this->lang->line('setting1'); ?></small>
         <small class="pull-right">
         <a type="button" onclick="sms_test()" class="btn btn-primary btn-sm">SMS Test--r</a>
         </small>
      </h1>
   </section>
   <!-- Main content -->
   <section class="content">
      <div class="row">
         <div class="col-md-12">
            <div class="nav-tabs-custom theme-shadow">
                <ul class="nav nav-tabs pull-right">
                    <li class="active"><a href="#tab_7" data-toggle="tab">Vilsa Sms</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="tab_7">
                     
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12 minheight170">
                                    <div class="col-md-7">
                                        
                                        <div id="data-container">
                                            <img src="<?php echo $qr_image; ?>">
                                        </div>
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                           
                           <?php if($this->rbac->hasPrivilege('sms_setting','can_edit')){ ?>

                            <a href="javascript:void(0);" class="btn btn-primary col-md-offset-3 generate-code">
                                <?php echo $this->lang->line('save'); ?>
                            </a>
                           
                           <?php } ?>
                        
                        </div>
                    
                  </div>
                
                </div>
                <!-- /.tab-content -->
            </div>
         </div>
      </div>
   </section>
</div>

<script>

"use strict"; // Enable strict mode

$(document).ready(function() {
    $(".generate-code").click(function() {
        
        alert('ok');

        $.ajax({
                url: '<?php echo base_url('whatsapp/generate_qr'); ?>',
                method: 'POST',
                data: {
                    "instance_id":"<?php echo $instance_id; ?>",
                    "access_token":"<?php echo $wa_access_token; ?>"
                }
                dataType: 'json',
                success: function(data) {
                    
                    // Handle the successful response here
                    // $("#data-container").html("User ID: " + data.userId + "<br>Title: " + data.title);
                },
                error: function() {
                    
                    // Handle any errors that occur
                    // $("#data-container").html("An error occurred while loading data.");
                }
        });
    });
});

</script>



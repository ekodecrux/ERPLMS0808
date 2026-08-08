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
                                    <h3 class="box-title"><i class="fa fa-search"></i> Create Holiday Calendar</h3>
                    
                                </div>
                                                
                            
                            <?php
                                if(isset($t_edit)){
                                    ?>
                                       <form action="<?php echo site_url('schsettings/holiday_edit/'.$t_edit['id']) ?>" method="post" id="group_form">
                                    <?php
                                }
                                else{
                                    ?>
                                       <form action="<?php echo site_url('schsettings/holiday_list') ?>" method="post" id="group_form">
                                    <?php
                                }
                             ?>
                         

                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="row" style="margin-top:50px">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Name</label><small class="req"> *</small>
                                                <input autofocus="" type="text" value="<?php if(isset($t_edit)) { echo $t_edit['name']; } ?>" class="form-control" name="name">
                                            </div>
                                            </div>
                                        <div class="col-md-4">

                                            <div class="form-group">
                                                <label>Date</label><small class="req"> *</small>
                                                <input autofocus="" type="text" multiple="" value="<?php if(isset($t_edit)) { echo $t_edit['off_date']; } ?>" class="form-control date" name="off_date[]">
                                            </div>
                                        </div>

                                        <div class="col-md-1">

                                          <?php
                                            if(isset($t_edit)){
                                                ?>
                                                <input type="hidden" style="margin-top:20px;" name="eid" value="<?php echo $t_edit['id'] ?>" >
                                                  <button type="submit" name="btnedit" class="btn btn-primary submit_group" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Sending" > Update</button>
                                                <?php
                                            }  
                                            else{
                                                ?>
                                                  <button type="submit" style="margin-top:20px;"  name="submit" class="btn btn-primary submit_group" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Sending" > Add</button>
                                                <?php
                                            }  
                                        ?>
                                        </div>
                                         </form>
                                       
                                        <div class="col-md-12" style="margin-top:80px">
                                             <div class="col-md-12" >
                                            <a style="float:right;" target="_blank" href="<?php echo site_url('schsettings/holiday_pdf') ?>"  class="btn btn-success " >Print</a>
                                            </div>
                                           <table class="table table-striped table-bordered table-hover example" >
                                               <thead>
                                                    <tr>
                                                        <th>
                                                            Name
                                                        </th>
                                                        <th>
                                                            Date
                                                        </th>
                                                        <th>
                                                            Day
                                                        </th>
                                                        <th>
                                                            Days
                                                        </th>
                                                        <th>
                                                            Action
                                                        </th>
                                                    </tr>  
                                               </thead>
                                               <tbody>
                                                   <?php 
                                                    foreach ($holiday as $value) {
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <?php echo $value['name'] ?>
                                                            </td>
                                                             <td>
                                                                <?php echo $value['off_date'] ?>
                                                            </td>
                                                             <td>
                                                                <?php echo $value['day'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $value['total_offdays'] ?>
                                                            </td>
                                                            <td>    
                                                                     <a href="<?php echo base_url(); ?>schsettings/holiday_edit/<?php echo $value['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>
                                                       
                                                        <a href="<?php echo base_url(); ?>schsettings/delete_holiday/<?php echo $value['id'] ?>"class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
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
                              
                                <!-- /.box-footer -->
                           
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

        $('.date').datepicker({
          multidate: true,
            format: 'dd-mm-yyyy'
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        $("#print").click(function(){
                $.ajax({
                    url: '<?php echo site_url("schsettings/holiday_pdf") ?>',
                    type: 'post',
                    dataType: "html",
                    data: {status:true},
                    success: function (response) {

                        Popup(response);
                    }
                });
        });
            
        });

</script>
<script type="text/javascript">

    var base_url = '<?php echo base_url() ?>';
    function Popup(data)
    {

        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";

        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
//Create a new HTML document.
        frameDoc.document.write('<html>');
        frameDoc.document.write('<head>');
        frameDoc.document.write('<title></title>');
// frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/idcard.css">');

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
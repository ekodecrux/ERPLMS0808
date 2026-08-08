<style type="text/css">
    @media print
    {
        .no-print, .no-print *
        {
            display: none !important;
        }
    }
    .reset-btn {
        margin-right: 5px;
    }
</style>
<?php
//$customer_id=865;
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-bus"></i> <?php echo $this->lang->line('transport'); ?> Assign</h1>
    </section>
    <section class="content">
        <div class="row">
            
                <div class="col-md-12">
                    <div class="box box-primary" >
                        <div class="box-header with-border">
                            <h3 class="box-title"> Hostel Fee setup</h3>
                        </div>
                        <form id="form1" action="<?php echo site_url('admin/userhostel/create') ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8">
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
                                <?php //echo '<pre>';print_r($listroute);die;?>
                                <input type="hidden" name ="customer_id" value="<?php echo $customer_id?>">
                                <?php   $querys = $this->db->query("SELECT  * from students where id='".$customer_id."' ");
           $student=$querys->row_array();?>
                                <div class="form-group">
                                        <label for="route">Student Name</label>
                                        <p><?php echo $student['firstname'].' '.$student['lastname']?></p>

                                    </div>
                                <div class="form-group">
                                        <label for="route">Hostel(Room Number)<small class="req"> *</small></label>
                                        <select class="form-control" name="hostel_room_id" id="vehroute_id" autocomplete="off">
                                                <option value="">Select</option>
                                                <?php foreach($listroute as $list){?>
                                                <option rel_val="<?php echo $list['cost_per_bed']?>" value="<?php echo $list['hostel_id']?>" <?php if($student['hostel_room_id']==$list['hostel_id']){echo 'selected="selected"'; $selected=$list;}?>><?php echo $list['hostel_name'].' '.$list['room_type']?> (<?php echo $list['room_no']?>)</option>
                                                <?php }?>
                                               
                                        </select>

                                    </div>
                                <table>
                                    <tr>
                                        <td>Select </td>
                                        <td>Fee Name</td>
                                        <td>Fee Amount</td>
                                        <td>Late Fee</td>
                                        <td>Due Date(DD/MM/YYYY)</td>
                                    </tr>
                                    <?php  foreach(MONTH_LIST_HOST as $month){
                                       /*
                                            $querys = $this->db->query("SELECT  id from feetype where code like '".$month." Hostel % ".$customer_id."' ");
                 
                                        $new_fee_group_codes=$querys->row_array();
                                          $querys = $this->db->query("SELECT  * from fee_groups_feetype where feetype_id = '".$new_fee_group_codes['id']."'  and student_id='".$customer_id."' ");
                                     */
//                                       echo $sql="SELECT  * from fee_groups_feetype join  feetype as aa on fee_groups_feetype.feetype_id= aa.id where student_id='".$customer_id."' and  aa.code like '".$month." Hostel ".$selected['hostel_name'].' '.$selected['room_no'].' '.$customer_id."%'  ";
                                       
                                       $querys = $this->db->query("SELECT  * from fee_groups_feetype join  feetype as aa on fee_groups_feetype.feetype_id= aa.id where student_id='".$customer_id."' and  aa.code like '".$month." Hostel % ".$customer_id."%'");
                                     
                                          $fee_groups_feetype=$querys->row_array();           ?>
                                    <tr>
                                         <td><input type="checkbox" name="busrent[<?php echo $month?>]" value="<?php echo $month?>" <?php if($fee_groups_feetype["amount"]) {echo 'checked';}?>></td>
                                        <td><?php echo $month?> </td>
                                        <td><input type="text" class="form-control busfare" name="busfare[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['amount']?>"></td>
                                        <td><input type="text" name="buslate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['fine_amount']?>" class="form-control latefee"></td>
                                        <td><input type="date"  name="busdate[<?php echo $month?>]" value="<?php echo $fee_groups_feetype['due_date']?>" class="form-control" value=""></td>
                                    </tr>
                                    <?php }?>
                                </table>
                                

                            </div>
                            
                            <div class="box-footer">
                                
                                <input type="submit" name="save" value="Save" class="btn btn-info pull-right" value="Save">
                                
                                <input type="submit" name="reset" value="Reset" class="btn btn-warning pull-right reset-btn">

                            </div>
                        
                        </form>

                    </div>
                </div>   
                
            

        </div>
        <div class="row">           
            <div class="col-md-12">
            </div>
        </div> 

    </section>
</div>
<script type="text/javascript">
    
    $(document).ready(function () {
      
        $("#btnreset").click(function () {
            $("#form1")[0].reset();
        });
        
        $("#vehroute_id").change(function () {

            var element = $(this).find('option:selected'); 
            var myTag = element.attr("rel_val"); 
            // alert(myTag);

            $( ".busfare" ).each(function() {
                // alert($(this).parents('tr').find('.latefee').html());
                if($(this).parents('tr').find('.latefee').val()==''){
                    
                    $(this).val(myTag);
                }
           
              });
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
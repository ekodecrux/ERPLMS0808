<style type="text/css">
    .checkbox-inline+.checkbox-inline, .radio-inline+.radio-inline {
    margin-left: 8px;}
</style>

<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">  
            <form id='feesforward' action="<?php echo site_url('studentfee/canceltransactions') ?>"  method="post" accept-charset="utf-8">
                <div class="col-md-12">
                    <div class="box box-primary">
                       
                      

                        <?php
                        if (isset($transactions)) {
                            ?>
                            <div class="box-header ptbnull"></div>   
                            <div class="">
                                <div class="box-header with-border">
                                   <h3 class="box-title"><i class="fa fa-search"></i> Cancelled Receipt List</h3>
                                  
                                </div>
                                <div class="box-body">
                               
                                        <div class="row">
                                          

                                            <div class="col-xs-12 table-responsive">
                                                <div class="download_label"><?php echo $this->lang->line('previous_session_balance_fees'); ?></div>
                                                <table class="table table-striped example">
                                                    <thead>
                                                        <tr>
                                                             <th class="text text-left">Receipt No</th> 
                                                            <th class="text text-left"><?php echo $this->lang->line('student_name'); ?></th> 

                                                            <th class="text text-left"><?php echo $this->lang->line('father_name'); ?></th>
                                                          
                                                                <th class="text text-left">Class
                                                                </th>

                                                            <th class="text text-left">Deposit Date</th>
                                                             <th class="text text-left">Cancel Date</th>

                                                             <th class="text text-left">Amount</th>


                                                              <th class="text text-left">Discount</th>
                                                              <th class="text text-left">Description</th>

                                                         

                                                       
                                                        </tr>

                                                    </thead> 
                                                    <tbody>
                                                        <?php
                                                        $i = 1;
                                                        foreach ($transactions as $t) {

                                                            ?>
                                                            <tr>
                                                                <td>
                                                                  
                                                                    <?php echo $t['receipt_no'] ?>
                                                                        
                                                                    </td>  

                                                               <td>
                                                                    <?php echo $t['firstname'].' '.$t['lastname'] ?>
                                                                        
                                                                   
                                                               </td>
                                                               <td>
                                                                    <?php echo $t['father_name'] ?> 
                                                                   
                                                               </td>
                                                                <td>
                                                                    <?php 
                                                                    $q = $this->db->query('select * from classes where id ='.$t['class_id']);
                                                                    $qq = $q->row_array();
                                                                    echo $qq['class']; ?> 
                                                                   
                                                               </td>
                                                                <td>
                                                                    <?php echo date('Y-m-d',strtotime($t['dep_date'])); ?> 
                                                                   
                                                               </td>
                                                               <td>
                                                                    <?php   
                                                                   $dateTime = new DateTime($t['created_on'], new DateTimeZone('UTC'));

                                                                    // Set the desired timezone to Indian Standard Time (IST)
                                                                    $dateTime->setTimezone(new DateTimeZone('Asia/Kolkata'));

                                                                    // Format the date and time in the new timezone
                                                                    $indianTime = $dateTime->format('Y-m-d H:i:s');

                                                                    echo $indianTime; // Output will be in IST
                                                                ?>
                                                               </td>
                                                                <td>
                                                                    <?php echo $t['total_fees'] ?> 
                                                                   
                                                               </td>
                                                                <td>
                                                                    <?php echo $t['discount'] ?> 
                                                                   
                                                               </td>
                                                                <td>
                                                                    <?php echo $t['reason'] ?> 
                                                                   
                                                               </td>
                                                            </tr>
                                                            <?php
                                                            $i++;
                                                        }
                                                        ?>
                                                    </tbody>

                                                </table>

                                            </div>
                                        </div>
                                      

                                      
                                </div>

                            </div>
                        </div> 
                       <?php }?>
                </div>
            </form>
        </div>
    </section>
</div>

<script type="text/javascript">

      $(document).ready(function () {

        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id', 0) ?>';

        getSectionByClass(class_id, section_id);
    });

       function getSectionByClass(class_id, section_id) {
        if (class_id != "") {
            $('#section_id').html("");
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

    $(document).on('change', '#class_id', function (e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        getSectionByClass(class_id, 0);

    });



</script>


<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> 
            <small> <?php echo $this->lang->line('filter_by_name1'); ?></small>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        
        <?php $this->load->view('reports/_finance'); ?>
        
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> Search Due List</h3>
                    </div>
                    
                    <form action="<?php echo site_url('admin/transaction/studentacademicreport') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Filter<small class="req"> </small></label>
                                        <select name="filter" class="form-control" >
                                            <option value="a">All</option>
                                            <option value="d">Due</option>
                                            <option value="p">Paid</option>
                                          
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?><small class="req"> </small></label>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('all_classes'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                                <?php
                                                $count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($section_list as $value) {
                                                ?>
                                                <option  <?php
                                                if ($value['section_id'] == $section_id) {
                                                    echo "selected";
                                                }
                                                ?> value="<?php echo $value['section_id']; ?>"><?php echo $value['section']; ?></option>
                                                    <?php
                                                }
                                                ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">

                            <button type="submit" class="btn btn-primary btn-sm pull-right">
                                <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?>
                            </button>   
                        </div>
                    
                    </form>
                    
                    <div class="row">

                    <?php if (isset($student_due_fee) && !empty($student_due_fee)) { ?>

                        <div class="" id="transfee">
                            
                            <div class="box-header ptbnull">
                                <h3 class="box-title titlefix">
                                    <i class="fa fa-users"></i> 
                                    <?php echo $this->lang->line('balance_fees_report'); ?>
                                </h3>
                            </div>

                            <div class="box-body table-responsive">
                                    <div class="download_label">
                                      <?php echo $this->lang->line('balance_fees_report') . "<br>";
                                         $this->customlib->get_postmessage(); ?>
                                    </div>
                                    <!-- <a class="btn btn-default btn-xs pull-right" id="print" onclick="printDiv()">
                                      <i class="fa fa-print"></i>
                                      </a> 
                                      
                                      <button class="btn btn-default btn-xs pull-right" id="btnExport" onclick="fnExcelReport();"> 
                                      <i class="fa fa-file-excel-o"></i> 
                                      </button> 
                                    -->
                                   <table class="table table-striped table-hover example dataTable no-footer" role="grid">
                                      <thead>
                                         <tr>
                                            <th>Sr No</th>
                                            <th class="text-left"><?php echo $this->lang->line('class'); ?></th>
                                            <th class="text-left"><?php echo $this->lang->line('section'); ?></th>
                                            <th class="text text-left">
                                               <?php echo $this->lang->line('student_name'); ?>
                                            </th>
                                            <th class="text text-left"><?php echo $this->lang->line('admission_no'); ?></th>
                                            <th class="text text-left">Phone number</th>
                                            <?php if ($sch_setting->roll_no) { ?>
                                            <th class="text text-left"><?php echo $this->lang->line('roll_no'); ?></th>
                                            <?php } if ($sch_setting->father_name) { ?>
                                            <th class="text text-left"><?php echo $this->lang->line('father_name'); ?></th>
                                            <?php } ?>
                                            <th class="text-right">
                                               <?php echo $this->lang->line('total_fees'); ?> 
                                               <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                            <th  style="color:green;"class="text-right">
                                               <?php echo $this->lang->line('paid_fees'); ?> 
                                               <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                            <th class="text text-right">
                                               <?php echo $this->lang->line('discount'); ?> 
                                               <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                            <th class="text text-right">
                                               <?php echo $this->lang->line('fine'); ?> 
                                               <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                            <th  style="color:red;" class="text-right">
                                               <?php echo $this->lang->line('due'); ?> 
                                               <span><?php echo "(" . $currency_symbol . ")"; ?></span>
                                            </th>
                                         </tr>
                                      </thead>
                                      <tbody>

                                        <?php if (!empty($student_data)) {

                                            foreach ($student_data as $key => $student) {

                                                $class_id = $student['class_id'];

                                                $grand_total      = 0;
                                                $grand_depositfee = 0;
                                                $grand_discount   = 0;
                                                $grand_fine       = 0;
                                                $grand_balance    = 0;

                                                foreach ($student['students'] as $skey => $data) { 

                                                    $grand_total      += $data->totalfee;
                                                    $grand_depositfee += $data->deposit;
                                                    $grand_discount   += $data->discount;
                                                    $grand_fine       += $data->fine;
                                                    $grand_balance    += $data->balance;

                                                ?>

                                                <tr>
                                                    <td><?php echo $skey+1; ?></td>
                                                    <td><?php echo $data->class; ?></td>
                                                    <td><?php echo $data->section; ?></td>
                                                    <td><?php echo $data->name; ?></td>
                                                    <td><?php echo $data->admission_no; ?></td>
                                                    <td><?php echo $data->mobileno; ?></td>
                                                    <td><?php echo $data->roll_no; ?></td>
                                                    <td><?php echo $data->father_name; ?></td>
                                                    <td class="text-right"><?php echo $data->totalfee; ?></td>
                                                    <td class="text-right"><?php echo $data->deposit; ?></td>
                                                    <td class="text-right"><?php echo $data->discount; ?></td>
                                                    <td class="text-right"><?php echo $data->fine; ?></td>
                                                    <td class="text-right"><?php echo $data->balance; ?></td>
                                                </tr>

                                            <?php } ?> 

                                                <tr class="box box-solid total-bg nestedTable">
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td><?php echo $this->lang->line('total'); ?></td>
                                                    <td class="text-right">
                                                        <?php echo $grand_total; ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo $grand_depositfee; ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo $grand_discount; ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo $grand_fine; ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo $grand_balance; ?>
                                                    </td>
                                                </tr>

                                                <tr class="box box-solid total-bg nestedTable">
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td><?php echo $this->lang->line('grand_total'); ?></td>
                                                    <td class="text-right"><?php echo $grand_total; ?></td>
                                                    <td class="text-right">
                                                        <?php echo $grand_depositfee; ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo $grand_discount; ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo $grand_fine; ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo $grand_balance; ?>
                                                    </td>
                                                </tr>

                                            <?php } } ?>
                                        
                                      </tbody>
                                   </table>
                                </div>                            
                                                        
                        </div>                 
                    </div>

                    <?php } else { ?>
                        
                    <div class="box-body table-responsive">
                            <div class="tab-pane active table-responsive no-padding" >
                                <div class="download_label">
                                    <?php echo $this->lang->line('balance_fees_report') . "<br>";
                                         $this->customlib->get_postmessage();
                                    ?>
                                        
                                </div>
                                <table class="table table-striped table-bordered table-hover example" id="parentTable" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-left"><?php echo $this->lang->line('class'); ?></th>
                                            <th class="text-left"><?php echo $this->lang->line('section'); ?></th>
                                            <th class="text text-left"><?php echo $this->lang->line('student_name'); ?></th>

                                            <th class="text text-left"><?php echo $this->lang->line('admission_no'); ?></th>
                                            <th class="text text-left">Phone number</th>
                                            <?php if ($sch_setting->roll_no) { ?>
                                                <th class="text text-left"><?php echo $this->lang->line('roll_no'); ?></th>
                                            <?php } if ($sch_setting->father_name) { ?>
                                                <th class="text text-left"><?php echo $this->lang->line('father_name'); ?></th>
                                            <?php } ?>
                                            <th class="text-right"><?php echo $this->lang->line('total_fees'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text-right"><?php echo $this->lang->line('paid_fees'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>

                                            <th class="text text-right"><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>



                                            <th class="text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                    </div>

            <?php } ?>

            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    
    function removeElement() {
        document.getElementById("imgbox1").style.display = "block";
    }

    function getSectionByClass(class_id, section_id) {
        if (class_id != "" && section_id != "") {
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
                    $('#section_id').html(div_data);
                }
            });
        }
    }
    
    $(document).ready(function () {
        $(document).on('change', '#class_id', function (e) {
            $('#section_id').html("");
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

                    $('#section_id').html(div_data);
                }
            });
        });
        $(document).on('change', '#section_id', function (e) {
            getStudentsByClassAndSection();
        });
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
    });
    
    function getStudentsByClassAndSection() {
        
        $('#student_id').html("");
        var class_id = $('#class_id').val();
        var section_id = $('#section_id').val();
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
                    div_data += "<option value=" + obj.id + ">" + obj.firstname + " " + obj.lastname + "</option>";
                });
                $('#student_id').append(div_data);
            }
        });
    }

    $(document).ready(function () {
        $("ul.type_dropdown input[type=checkbox]").each(function () {
            $(this).change(function () {
                var line = "";
                $("ul.type_dropdown input[type=checkbox]").each(function () {
                    if ($(this).is(":checked")) {
                        line += $("+ span", this).text() + ";";
                    }
                });
                $("input.form-control").val(line);
            });
        });
    });

    $(document).ready(function () {
        $.extend($.fn.dataTable.defaults, {
            ordering: false,
            paging: false,
            bSort: false,
            info: false
        });
    });

</script>

<!--
<script type="text/javascript">
    
    $(document).ready(function() {
        
        var parentTable = $('#parentTable').DataTable({
            dom: 'Bfrtip',

            buttons: [
                {
                    extend: 'csv', // Enable CSV export
                    text: 'CSV', // Button text
                    exportOptions: {
                        columns: ':visible', // Include all visible columns
                        orthogonal: 'nested',
                    }
                },
                {
                    extend: 'excel', // Enable Excel export
                    text: 'Excel', // Button text
                    exportOptions: {
                        columns: ':visible', // Include all visible columns
                        orthogonal: 'nested'
                    }
                },
                {
                    extend: 'print', // Enable Print button
                    text: 'Print', // Button text
                    exportOptions: {
                        columns: ':visible', // Include all visible columns
                        orthogonal: 'nested'
                    }
                }
            ]
        });

        // Initialize nested DataTables
        var nestedTables = $('.nestedTable').DataTable({
            // Your configuration options for the nested DataTables here
        });

        // Optional: Add column visibility toggle for the parent DataTable
        new $.fn.dataTable.Buttons(parentTable, {
            buttons: ['colvis']
        });

        parentTable.buttons(1, null).containers().appendTo( $('#parentTable_wrapper .dataTables_length') );
    });

</script>

<script>

    document.getElementById("print").style.display = "block";
    document.getElementById("btnExport").style.display = "block";

    function printDiv() {
        document.getElementById("print").style.display = "none";
        document.getElementById("btnExport").style.display = "none";
        var divElements = document.getElementById('transfee').innerHTML;
        var oldPage = document.body.innerHTML;
        document.body.innerHTML =
                "<html><head><title></title></head><body>" +
                divElements + "</body>";
        window.print();
        document.body.innerHTML = oldPage;

        location.reload(true);
    }

    function fnExcelReport()
    {
        var tab_text = "<table border='2px'><tr >";
        var textRange;
        var j = 0;
        tab = document.getElementById('headerTable'); // id of table

        for (j = 0; j < tab.rows.length; j++)
        {
            tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
            //tab_text=tab_text+"</tr>";
        }

        tab_text = tab_text + "</table>";
        tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
        tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

        var ua = window.navigator.userAgent;
        var msie = ua.indexOf("MSIE ");

        if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))      // If Internet Explorer
        {
            txtArea1.document.open("txt/html", "replace");
            txtArea1.document.write(tab_text);
            txtArea1.document.close();
            txtArea1.focus();
            sa = txtArea1.document.execCommand("SaveAs", true, "Say Thanks to Sumit.xls");
        } else                 //other browser not tested on IE 11
            sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));

        return (sa);
    }

</script>

-->


<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$months = MONTH_LIST;

?>
<style type="text/css">
    .row.printing-btns {
    display: inline-table;
    margin-left: 14px;
}
</style>
<div class="content-wrapper">
    <section class="content-header"></section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('reports/_finance'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    
                    <div class="">
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-money"></i> Paid/Due Head Wise <?php echo $this->lang->line('collection') . " " . $this->lang->line('report'); ?></h3> 
                        </div>
                        <form action="<?php echo site_url('studentfee/detailed_report_group') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> </small>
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> </small>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-12">
                                    <div class="form-group">  
                                        <button type="submit" class="btn btn-primary btn-sm pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                    </div>  
                                </div>
                            </div>
                        </div>

                    </form>

                        <div class="row printing-btns">
<?php
$total_pages = ceil($total_records / $per_page);
?>

<?php if ($total_pages > 1) { ?>
    <a class="btn btn-success btn-xs pull-right" 
       style="margin-left:5px;"
       title="Download All Excel"
       href="<?php echo base_url('studentfee/export_all_excel?class_id=' . $class_id . '&section_id=' . $section_id); ?>">
        <i class="fa fa-file-excel-o"></i> All Excel
    </a>

   <a class="btn btn-danger btn-xs pull-right" 
   style="margin-left:5px;"
   title="Download All PDF"
   target="_blank"
   href="<?php echo base_url('studentfee/export_all_pdf?class_id=' . $class_id . '&section_id=' . $section_id); ?>">
    <i class="fa fa-file-pdf-o"></i> All PDF
</a>
<?php } ?>
                                
                            <a class="btn btn-default btn-xs pull-right" id="print" title="Print" onclick="printDiv()">
                                <i class="fa fa-print"></i>
                            </a> 
                            
                            <a class="btn btn-default btn-xs pull-right" title="Download Excel" id="btnExport" onclick="fnExcelReport();"> 
                                <i class="fa fa-file-excel-o"></i> 
                            </a>
                                                <!-- // adding date -->
                                                 <a class="btn btn-default btn-xs pull-right" title="Hide/Show Columns" onclick="toggleColumnPanel()">
    <i class="fa fa-eye-slash"></i>
</a>

                                                <!-- // end data -->
                            </div>
                        <div class="box-body table-responsive" id="transfee">
                            <div class="download_label">
                                <?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report') . "<br>";
                                    $this->customlib->get_postmessage();
                                ?>
                            </div>
                            
                            <div class="table-responsive">
                                 <!-- // adding data -->
                                <div id="columnTogglePanel" style="display:none; padding:10px; border:1px solid #ddd; margin-bottom:10px; background:#f9f9f9;">
    <strong>Toggle columns:</strong>
    <div id="columnCheckboxes" style="max-height:150px; overflow-y:auto; padding:5px;"></div>
</div>
<!-- // end data -->
                                <table class="table table-bordered datatable" id="headerTable">
                                    <thead class="header">
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Student name</th>
                                            <th>Father name</th>
                                            <th>Mobile No.</th>
                                            <th>Address</th>
                                            <th>Class</th>
                                            <th>Section</th>
                                            <!-- added on 30/03/26 -->
                                            <th>Transport</th>   
                                            <th>Hostel</th>
                                            <!-- end -->
                                            <?php
                                            $total_paid = $total_due = 0;
                                            
                                            if (!empty($results)) {
                                                
                                                $cat  = $results['category'];
                                                $cat2 = $results['category'];

                                                unset($results['category']);
                                                
                                                foreach($cat as $ca){
                                                    
                                                    echo '<th style="color:green;">'.$ca.'(Paid)</th>';
                                                    echo '<th style="color:red;">'.$ca.'(Due)</th>';
                                                }
                                            } 

                                            ?>
                                            
                                            <th style="color:green;">Transport(Paid)</th>
                                            <th style="color:red;">Transport(Due)</th>
                                            <th style="color:green;">Hostel(Paid)</th>
                                            <th style="color:red;">Hostel(Due)</th>  

                                            <?php foreach ($months as $key => $month) { ?>
                                            
                                            <th style="color:green;"> <?php echo $month; ?> (Paid) </th>
                                            <th style="color:red;">   <?php echo $month; ?> (Due)  </th>
                                            
                                            <?php } ?>

                                            <th style="color:green;"> Total(Paid) </th>
                                            <th style="color:red;">   Total(Due)  </th>
                                            <th style="color:black;"> Total fees  </th>
                                        </tr>
                                    </thead>
                                   <tbody>
    <?php 
    if (!empty($results)) {
        $page_offset = $this->input->get('per_page') ? (int)$this->input->get('per_page') : 0;
$count = $page_offset + 1;
        $month_total = array();
        $total_feess = $total_paids = $total_dues = 0;
        $monthly_transport_totals = array(); // To store monthly transport paid/due totals
        
        foreach ($results as $key => $types) {

    if ($key === 'category') {
        continue;
    }

    $student_id = $types['student_id'];
            $total_paid = $total_due = 0;
            $due = $types['due'] ?? array();
            unset($types['due']);
            
            $student = $this->student_model->getRecentRecord($student_id); 
            $studentTransportDueFees = $this->studentfeemaster_model->getStudentFees($student['student_session_id']);

            /*
            // Commented-out transport fee filtering
            foreach ($studentTransportDueFees as $item) {
                foreach ($item->fees as $key => $fee) {
                    if ($fee->transport == 0) {
                        unset($item->fees[$key]);
                    }
                }
            }
            foreach ($studentTransportDueFees as $item) {
                $item->fees = array_values($item->fees);
            }
            */

            // Optional: Calculate yearly as sum of term and school_fee (uncomment if needed)
            /*
            $types['yearly'] = ($types['term'] ?? 0) + ($types['school_fee'] ?? 0);
            $due['yearly'] = ($due['term'] ?? 0) + ($due['school_fee'] ?? 0);
            */
            ?>
            <tr>
                <td><?php echo $count; ?></td>
                <?php $count++; ?>
                <td> 
                    <a href="<?php echo base_url('student/view/'.$student_id); ?>">
                        <?php echo ($student['firstname'] ?? '') . ' ' . ($student['middlename'] ?? '') . ' ' . ($student['lastname'] ?? ''); ?>
                    </a>
                </td>
                <td><?php echo $student['father_name'] ?? ''; ?></td>
                <td><?php echo $student['mobileno'] ?? ''; ?></td>
                <td><?php echo $student['current_address'] ?? ''; ?></td>
                <td><?php echo $student['class'] ?? ''; ?></td>
                <td><?php echo $student['section'] ?? ''; ?></td>
                <!-- added on 30/03/26 -->
                <td>
                    <?php 
                    echo isset($types['transport_assigned']) ? $types['transport_assigned'] : 'No';
                    ?>
                </td>
                <td>
                    <?php 
                    echo isset($types['hostel_assigned']) ? $types['hostel_assigned'] : 'No';
                    ?>
                </td>
                <!-- end -->
                <?php  
                foreach ($cat as $ca) {
                    echo '<td style="color:green;">';
                    if (isset($types[$ca])) {
                        echo $types[$ca];
                        $month_total[$ca.'_paid'] = ($month_total[$ca.'_paid'] ?? 0) + $types[$ca];
                        $total_paid += $types[$ca];
                    } else {
                        echo '0';
                        $month_total[$ca.'_paid'] = ($month_total[$ca.'_paid'] ?? 0) + 0;
                    }
                    echo '</td>';
                    echo '<td style="color:red;">';
                    if (isset($due[$ca])) {
                        echo $due[$ca];
                        $month_total[$ca.'_due'] = ($month_total[$ca.'_due'] ?? 0) + $due[$ca];
                        $total_due += $due[$ca];
                    } else {
                        echo '0';
                        $month_total[$ca.'_due'] = ($month_total[$ca.'_due'] ?? 0) + 0;
                    }
                    echo '</td>';
                }
                ?>
                <!-- Transport -->
                <td style="color:green;">
                    <?php 
                    $transport_paid = $types['transport'] ?? 0;
                    echo $transport_paid;
                    $month_total['transport'] = ($month_total['transport'] ?? 0) + $transport_paid;
                    $total_paid += $transport_paid;
                    ?>
                </td>
                <td style="color:red;">
                    <?php 
                    $transport_due = $due['transport'] ?? 0;
                    echo $transport_due;
                    $month_total['transport_due'] = ($month_total['transport_due'] ?? 0) + $transport_due;
                    $total_due += $transport_due;
                    ?>
                </td>
                <!-- Hostel -->
                <td style="color:green;">
                    <?php 
                    $hostel_paid = $types['hostel'] ?? 0;
                    echo $hostel_paid;
                    $month_total['hostel'] = ($month_total['hostel'] ?? 0) + $hostel_paid;
                    $total_paid += $hostel_paid;
                    ?>
                </td>
                <td style="color:red;">
                    <?php 
                    $hostel_due = $due['hostel'] ?? 0;
                    echo $hostel_due;
                    $month_total['hostel_due'] = ($month_total['hostel_due'] ?? 0) + $hostel_due;
                    $total_due += $hostel_due;
                    ?>
                </td>
                <!-- Monthly transport fees -->
                <?php 
                foreach ($months as $month) { 
                    $month_paid = get_month_wise_due_transport_fee($student['student_session_id'], $month, 'paid');
                    $month_due = get_month_wise_due_transport_fee($student['student_session_id'], $month, 'due');
                    $monthly_transport_totals[$month.'_paid'] = ($monthly_transport_totals[$month.'_paid'] ?? 0) + $month_paid;
                    $monthly_transport_totals[$month.'_due'] = ($monthly_transport_totals[$month.'_due'] ?? 0) + $month_due;
                    ?>
                    <th style="color:green;" id="green-transport-<?php echo $month; ?>">
                        <?php echo $month_paid; ?>
                    </th>
                    <th style="color:red;" id="red-transport-<?php echo $month; ?>">
                        <?php echo $month_due; ?>
                    </th>
                <?php } ?>
                <!-- Total for this student -->
                <td style="color:green;"><?php echo $total_paid; ?></td>
                <td style="color:red;">
                    <?php 
                    echo $total_due;
                    $discount = $types['discount'] ?? 0;
                    $total_feess += $total_paid + $total_due + $discount;
                    $total_paids += $total_paid;
                    $total_dues += $total_due;
                    ?>
                </td>
                <td><?php echo $total_paid + $total_due + $discount; ?></td>
            </tr>
            <?php 
        }
        ?>
        <!-- Total Row -->
         <!-- added on 14/02/26 -->
        <!-- <tr class="box box-solid total-bg">
            <td colspan="6"></td>
            <th>Total</th>
            <?php 
            foreach ($cat as $ca) {
                echo '<td style="color:green;">' . ($month_total[$ca.'_paid'] ?? 0) . '</td>';
                echo '<td style="color:red;">' . ($month_total[$ca.'_due'] ?? 0) . '</td>';
            } 
            ?>
            <td style="font-weight:bold"><?php echo $month_total['transport'] ?? 0; ?></td>
            <td style="font-weight:bold;color:red;"><?php echo $month_total['transport_due'] ?? 0; ?></td>
            <td style="font-weight:bold"><?php echo $month_total['hostel'] ?? 0; ?></td>
            <td style="font-weight:bold;color:red;"><?php echo $month_total['hostel_due'] ?? 0; ?></td>
            <?php 
            foreach ($months as $month) { 
                echo '<td style="color:green;">' . ($monthly_transport_totals[$month.'_paid'] ?? 0) . '</td>';
                echo '<td style="color:red;">' . ($monthly_transport_totals[$month.'_due'] ?? 0) . '</td>';
            } 
            ?>
            <td style="font-weight:bold;color:green;"><?php echo $total_paids ?? 0; ?></td>
            <td style="font-weight:bold;color:red;"><?php echo $total_dues ?? 0; ?></td>
            <td style="font-weight:bold"><?php echo $total_paids + $total_dues; ?></td>
        </tr> -->

        <tr class="box box-solid total-bg total-row">

    <!-- FIXED 7 columns -->
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td style="font-weight:bold;">Total</td>

    <?php foreach ($cat as $ca) { ?>
        <td style="color:green;font-weight:bold;">
            <?php echo $month_total[$ca.'_paid'] ?? 0; ?>
        </td>
        <td style="color:red;font-weight:bold;">
            <?php echo $month_total[$ca.'_due'] ?? 0; ?>
        </td>
    <?php } ?>

    <td style="font-weight:bold;color:green;">
        <?php echo $month_total['transport'] ?? 0; ?>
    </td>
    <td style="font-weight:bold;color:red;">
        <?php echo $month_total['transport_due'] ?? 0; ?>
    </td>

    <td style="font-weight:bold;color:green;">
        <?php echo $month_total['hostel'] ?? 0; ?>
    </td>
    <td style="font-weight:bold;color:red;">
        <?php echo $month_total['hostel_due'] ?? 0; ?>
    </td>

    <?php foreach ($months as $month) { ?>
        <td style="color:green;font-weight:bold;">
            <?php echo $monthly_transport_totals[$month.'_paid'] ?? 0; ?>
        </td>
        <td style="color:red;font-weight:bold;">
            <?php echo $monthly_transport_totals[$month.'_due'] ?? 0; ?>
        </td>
    <?php } ?>

    <td style="font-weight:bold;color:green;"><?php echo $total_paids ?? 0; ?></td>
    <td style="font-weight:bold;color:red;"><?php echo $total_dues ?? 0; ?></td>
    <td style="font-weight:bold;"><?php echo $total_paids + $total_dues; ?></td>

</tr>
<!-- end -->
        <?php 
    }
    ?>
</tbody>
                                </table>
                               
                            <div class="text-center" style="margin-top:20px;">
    <?php echo $pagination; ?>
</div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div> 
        </div>   
</div>  
</section>
</div>
<iframe id="txtArea1" style="display:none"></iframe>
<script type="text/javascript">
    function getSectionByClass(class_id, section_id) {
        if (class_id !== "" && section_id !== "") {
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
                        if (section_id === obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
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
                    $('#section_id').append(div_data);
                }
            });
        });
var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
        
    });
   

</script>
<script>



    document.getElementById("print").style.display = "block";
    document.getElementById("btnExport").style.display = "block";
    // document.getElementById("heading").style.display = "none";

    // added on 14/02/26

    function printDiv() {
    // Clone the table to avoid messing with the live UI
    var table = document.getElementById('headerTable').cloneNode(true);
    
    // Find all cells that have the 'hide-col' class and remove them from the clone
    var hiddenCells = table.querySelectorAll('.hide-col');
    hiddenCells.forEach(cell => cell.remove());

    var newWin = window.open("");
    newWin.document.write('<html><head><title>Print Report</title>');
    // Add basic styling for the print-out
    newWin.document.write('<style>table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #000; padding: 5px; font-size: 12px; } .total-row { font-weight: bold; background-color: #eee !important; }</style>');
    newWin.document.write('</head><body>');
    newWin.document.write('<h3>Fees Collection Report</h3>'); // Optional Heading
    newWin.document.write(table.outerHTML);
    newWin.document.write('</body></html>');
    
    newWin.document.close();
    
    // Give the browser a moment to render before opening print dialog
    setTimeout(function() {
        newWin.print();
        newWin.close();
    }, 500);
}
function fnExcelReport() {
    var tab = document.getElementById('headerTable');
    var tab_text = '<table border="2px"><tr>';
    
    for (var j = 0; j < tab.rows.length; j++) {
        var row = tab.rows[j];
        var row_content = "";
        
        for (var k = 0; k < row.cells.length; k++) {
            var cell = row.cells[k];
            
            // Get computed style to check if the column is hidden
            var isHidden = window.getComputedStyle(cell).display === 'none' || cell.classList.contains('hide-col');
            
            if (!isHidden) {
                // Get the text, remove extra spaces/newlines
                var cellData = cell.innerText || cell.textContent;
                row_content += "<td>" + cellData.trim() + "</td>";
            }
        }
        
        if (row_content !== "") {
            tab_text += row_content + "</tr><tr>";
        }
    }

    tab_text = tab_text + "</tr></table>";
    
    // Cleanup: remove links, inputs, and images from the exported text
    tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, ""); 
    tab_text = tab_text.replace(/<img[^>]*>/gi, ""); 
    tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); 

    var fileName = 'paid_due_head_wise_collection_report.xls';
    var blob = new Blob([tab_text], { type: 'application/vnd.ms-excel' });

    // Handle Download
    if (window.navigator.msSaveOrOpenBlob) {
        window.navigator.msSaveOrOpenBlob(blob, fileName);
    } else {
        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = fileName;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

    // function printDiv() {
      
    //     var divElements = document.getElementById('transfee').innerHTML;
       
    //     newWin = window.open("");
    //     newWin.document.write(divElements);
    //     newWin.print();
    //     //newWin.close();
    // }

    // function fnExcelReport() {
    
    //     var tab_text = '<table border="2px">';
    //     var textRange;
    //     var j = 0;

    //     var tab = document.getElementById('headerTable'); // id of table

    //     for (j = 0; j < tab.rows.length; j++) {
    //         tab_text = tab_text + tab.rows[j].innerHTML + '</tr>';
    //     }

    //     tab_text = tab_text + '</table>';
    //     tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, ''); // remove if you want links in your table
    //     tab_text = tab_text.replace(/<img[^>]*>/gi, ''); // remove if you want images in your table
    //     tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ''); // removes input params

    //     var ua = window.navigator.userAgent;
    //     var msie = ua.indexOf('MSIE ');

    //     if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./)) {
    //         // If Internet Explorer
    //         var txtArea1 = document.createElement('textarea');
    //         txtArea1.document.open('txt/html', 'replace');
    //         txtArea1.document.write(tab_text);
    //         txtArea1.document.close();
    //         txtArea1.focus();
    //         sa = txtArea1.document.execCommand('SaveAs', true, 'paid_due_head_wise_collection_report.xls');
    //     } else {
    //         // Other browsers
    //         var link = document.createElement('a');
    //         link.setAttribute('href', 'data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));
    //         link.setAttribute('download', 'paid_due_head_wise_collection_report.xls');
    //         link.style.display = 'none';
    //         document.body.appendChild(link);
    //         link.click();
    //         document.body.removeChild(link);
    //     }

    //     return sa;
    // }
// end
</script>

<script type="text/javascript">
    
    $(document).ready(function () {
        $('.table-fixed-header').fixedHeader();
    });

    //  $(window).on('resize', function () {
    //    $('.header-copy').width($('.table-fixed-header').width())
    //});

    (function ($) {

        $.fn.fixedHeader = function (options) {
            var config = {
                topOffset: 50
                        //bgColor: 'white'
            };
            if (options) {
                $.extend(config, options);
            }

            return this.each(function () {
                var o = $(this);

                var $win = $(window);
                var $head = $('thead.header', o);
                var isFixed = 0;
                var headTop = $head.length && $head.offset().top - config.topOffset;

                function processScroll() {
                    if (!o.is(':visible')) {
                        return;
                    }
                    if ($('thead.header-copy').size()) {
                        $('thead.header-copy').width($('thead.header').width());
                    }
                    var i;
                    var scrollTop = $win.scrollTop();
                    var t = $head.length && $head.offset().top - config.topOffset;
                    if (!isFixed && headTop !== t) {
                        headTop = t;
                    }
                    if (scrollTop >= headTop && !isFixed) {
                        isFixed = 1;
                    } else if (scrollTop <= headTop && isFixed) {
                        isFixed = 0;
                    }
                    isFixed ? $('thead.header-copy', o).offset({
                        left: $head.offset().left
                    }).removeClass('hide') : $('thead.header-copy', o).addClass('hide');
                }
                $win.on('scroll', processScroll);

                // hack sad times - holdover until rewrite for 2.1
                $head.on('click', function () {
                    if (!isFixed) {
                        setTimeout(function () {
                            $win.scrollTop($win.scrollTop() - 47);
                        }, 10);
                    }
                });

                $head.clone().removeClass('header').addClass('header-copy header-fixed').appendTo(o);
                var header_width = $head.width();
                o.find('thead.header-copy').width(header_width);
                o.find('thead.header > tr:first > th').each(function (i, h) {
                    var w = $(h).width();
                    o.find('thead.header-copy> tr > th:eq(' + i + ')').width(w);
                });
                $head.css({
                    margin: '0 auto',
                    width: o.width(),
                    'background-color': config.bgColor
                });
                processScroll();
            });
        };

    })(jQuery);

</script>
<!-- // adding date -->
<script>
function toggleColumnPanel() {
    const panel = document.getElementById("columnTogglePanel");
    panel.style.display = (panel.style.display === "none") ? "block" : "none";
}

document.addEventListener("DOMContentLoaded", function () {
    const table = document.getElementById("headerTable");
    const headerCells = table.querySelectorAll("thead tr th");
    const checkboxContainer = document.getElementById("columnCheckboxes");

    headerCells.forEach((th, index) => {
        const colText = th.textContent.trim();
        if (colText !== "") {
            const checkbox = document.createElement("input");
            checkbox.type = "checkbox";
            checkbox.checked = true;
            checkbox.dataset.index = index;
            checkbox.onchange = function () {
                toggleColumn(index, this.checked);
            };

            const label = document.createElement("label");
            label.style.marginRight = "10px";
            label.style.display = "inline-block";
            label.appendChild(checkbox);
            label.append(" " + colText);

            checkboxContainer.appendChild(label);
        }
    });
});

function toggleColumn(index, show) {
    const table = document.getElementById("headerTable");
    const rows = table.querySelectorAll("tr");
    rows.forEach(row => {
        const cells = row.querySelectorAll("th, td");
        if (cells[index]) {
            cells[index].style.display = show ? "" : "none";
        }
    });
}
</script>



<!-- // end data -->




<!-- replaced tbody data 143 -->
 <!-- <table class="table table-bordered datatable" id="headerTable">
                                    <thead class="header">
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Student name</th>
                                            <th>Father name</th>
                                            <th>Mobile No.</th>
                                            <th>Address</th>
                                            <th>Class</th>
                                            <th>Section</th>
                                            <?php
                                            $total_paid = $total_due = 0;
                                            
                                            if (!empty($results)) {
                                                
                                                $cat  = $results['category'];
                                                $cat2 = $results['category'];

                                                unset($results['category']);
                                                
                                                foreach($cat as $ca){
                                                    
                                                    echo '<th style="color:green;">'.$ca.'(Paid)</th>';
                                                    echo '<th style="color:red;">'.$ca.'(Due)</th>';
                                                }
                                            } 

                                            ?>
                                            
                                            <th style="color:green;">Transport(Paid)</th>
                                            <th style="color:red;">Transport(Due)</th>
                                            <th style="color:green;">Hostel(Paid)</th>
                                            <th style="color:red;">Hostel(Due)</th>  

                                            <?php foreach ($months as $key => $month) { ?>
                                            
                                            <th style="color:green;"> <?php echo $month; ?> (Paid) </th>
                                            <th style="color:red;">   <?php echo $month; ?> (Due)  </th>
                                            
                                            <?php } ?>

                                            <th style="color:green;"> Total(Paid) </th>
                                            <th style="color:red;">   Total(Due)  </th>
                                            <th style="color:black;"> Total fees  </th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php if (!empty($results)) {
                                            
                                            $count = 1;
                                            $month_total = array();
                                            $total_feess = $total_paids = $total_dues = 0;
                                            
                                            foreach ($results as $student_id => $types) {
                                                
                                                $total_paid = $total_due = 0;
                                                
                                                $due = $types['due'];
                                                
                                                unset($types['due']);
                                                
                                                $student = $this->student_model->getRecentRecord($student_id); 

                                                $studentTransportDueFees = $this->studentfeemaster_model->getStudentFees( $student['student_session_id'] );


                                                /*

                                                foreach ($studentTransportDueFees as $item) {
                                                    foreach ($item->fees as $key => $fee) {
                                                        if ($fee->transport == 0) {
                                                            unset($item->fees[$key]);
                                                        }
                                                    }
                                                }

                                                // To reindex the 'fees' array after removing elements
                                                foreach ($studentTransportDueFees as $item) {
                                                    
                                                    $item->fees = array_values($item->fees);
                                                }

                                                */

                                        ?>
                                                
                                        <tr>
                                            <td><?php echo $count; ?></td>
                                            <?php $count++; ?>
                                            <td> 
                                                <a href="<?php echo base_url('student/view/'.$student_id); ?>">
                                                    <?php echo $student['firstname']; ?> 
                                                    <?php echo $student['middlename']; ?> 
                                                    <?php echo $student['lastname']; ?>
                                                </a>
                                            </td>
                                            <td><?php echo $student['father_name']?></td>
                                            <td><?php echo $student['mobileno']?></td>
                                            <td><?php echo $student['current_address']?></td>
                                            <td><?php echo $student['class']?></td>
                                            <td><?php echo $student['section']?></td>
                                                    
                                            <?php  

                                            foreach($cat as $ca){
                                                        
                                                echo '<td style="color:green;">';
                                                        
                                                    if(isset($types[$ca])){

                                                        echo $types[$ca];
                                                        $month_total[$ca.'_paid'] += $types[$ca];
                                                        $total_paid += $types[$ca];

                                                    }else {
                                                                
                                                        echo '0'; $month_total[$ca.'_paid']+=0;
                                                    } 

                                                echo '</td>';
                                                echo '<td style="color:red;">';

                                                    if(isset($due[$ca])){

                                                        echo $due[$ca];
                                                        $month_total[$ca.'_due'] += $due[$ca];
                                                        $total_due += $due[$ca];

                                                    }else {
                                                        
                                                        echo '0'; $month_total[$ca.'_due']+=0;
                                                    } 

                                                echo '</td>';
                                                        
                                            } ?>

                                            <td style="color:green;">

                                                <?php if(isset($types['transport'])){
                                                            
                                                    echo $types['transport'];
                                                    $total_paid+=$types['transport'];
                                                    $month_total['transport']+=$types['transport'];
                                                        
                                                }else{
                                                    echo '0';
                                                } ?>
                                                            
                                            </td>
                                            <td style="color:red;">

                                                <?php if(isset($due['transport'])){
                                                            
                                                    echo $due['transport'];
                                                    $total_due+=$due['transport'];
                                                    $month_total['transport_due']+=$due['transport'];
                                                        
                                                }else{
                                                            
                                                    echo '0';
                                                        
                                                } ?>
                                                            
                                            </td>
                                            <td style="color:green;">

                                                <?php if(isset($types['hostel'])){
                                                        
                                                    echo $types['hostel'];
                                                    $total_paid+=$types['hostel'];
                                                    $month_total['hostel']+=$types['hostel'];
                                                        
                                                }else{
                                                        echo '0';
                                                } ?>
                                                            
                                            </td>
                                            <td style="color:red;">
                                                    
                                                <?php if(isset($due['hostel'])){
                                                        
                                                    echo $due['hostel'];
                                                    $total_due+=$due['hostel'];
                                                    $month_total['hostel_due']+=$due['hostel'];

                                                }else{
                                                        
                                                    echo '0';

                                                } ?>
                                                            
                                            </td>
                                                
                                            <?php foreach ($months as $month) { ?>
                                            
                                            <th style="color:green;" id="green-transport-<?php echo $month; ?>">
                                                
                                                <?php echo get_month_wise_due_transport_fee($student['student_session_id'],$month,'paid'); ?>
                                            </th>
                                            <th style="color:red;" id="red-transport-<?php echo $month; ?>">
                                                
                                                <?php echo get_month_wise_due_transport_fee($student['student_session_id'],$month,'due'); ?>
                                            </th>

                                            <?php } ?>

                                            <td style="color:green;"><?php echo $total_paid;?></td>
                                            <td style="color:red;">
                                                <?php

                                                    echo $total_due;
                                                    $total_feess += $total_paid + $total_due + $types['discount'];
                                                    $total_paids += $total_paid;
                                                    $total_dues  += $total_due;
                                               
                                                ?>
                                            </td>
                                            <td><?php echo $total_paid + $total_due + $types['discount']; ?></td>
                                                  
                                        </tr>
                                                
                                        <?php } ?>

                                                                                     <tr class="box box-solid total-bg">
                                                <td colspan="6"></td>
                                                <th>Total</th>
                                                

                                                <?php foreach($cat as $ca){

                                                echo '<td style="color:green;">'.$month_total[$ca.'_paid'].'</td>';
                                                echo '<td style="color:red;">'.$month_total[$ca.'_due'].'</td>';
                                                
                                                
                                                } ?>
                                                   
                                                <td style="font-weight:bold">
                                                    <?php echo $month_total['transport']; ?>
                                                </td>
                                                <td style="font-weight:bold;color:red;">
                                                    <?php echo $month_total['transport_due']; ?>
                                                </td>
                                                <td style="font-weight:bold">
                                                    <?php echo $month_total['hostel']; ?>
                                                 </td>
                                                <td style="font-weight:bold;color:red;">
                                                    <?php echo $month_total['hostel_due']; ?>
                                                </td> 
                                                <td><?php echo $hostel_dis; ?></td>
                                                <?php foreach ($totalHeadList as $Hkey => $Headvalue) { ?>

                                                <td class="Monthly"><?php echo $Headvalue ?></td>

                                                <?php } ?>

                                                <?php 

                                                if($type == "Yearly"){
                                                    $colspan = 4;
                                                } 
                                                
                                                if($type == "Monthly"){
                                                    $colspan = 46;
                                                }

                                                if($type == "Both"){
                                                    $colspan = 49;
                                                } 
                                                
                                                ?>
                                                
                                               

                                                <td style="font-weight:bold;color:green;">
                                                    <?php //echo $total_paids; ?>
                                                </td>
                                                <td style="font-weight:bold;color:red;">
                                                    <?php //echo $total_dues; ?>
                                                </td>
                                                <td style="font-weight:bold">
                                                    <?php //echo $total_feess; ?>
                                                </td>
                                                <td style="font-weight:bold">
                                                    <?php //echo $total_discount; ?>
                                                </td>
                                            </tr> -->
                                             <!-- 
                                                <td colspan="<?php //echo $colspan; ?>"></td> add in line no370 removed from there add there top of  <td style="font-weight:bold;color:green;">
                                                -->  

                                                <!-- // adding dataaaaa -->
                         

<!-- <tr class="box box-solid total-bg">
    <td colspan="6"></td>
    <th>Total</th> -->

    <?php 
    // Display each category total (paid and due)
    // foreach($cat as $ca){
    //     echo '<td style="color:green;">' . ($month_total[$ca.'_paid'] ?? 0) . '</td>';
    //     echo '<td style="color:red;">' . ($month_total[$ca.'_due'] ?? 0) . '</td>';
    // } 
    ?>

    <!-- Transport and Hostel -->
    <!-- <td style="font-weight:bold"><?php echo $month_total['transport'] ?? 0; ?></td>
    <td style="font-weight:bold;color:red;"><?php echo $month_total['transport_due'] ?? 0; ?></td>
    <td style="font-weight:bold"><?php echo $month_total['hostel'] ?? 0; ?></td>
    <td style="font-weight:bold;color:red;"><?php echo $month_total['hostel_due'] ?? 0; ?></td> -->

    <!-- Monthly transport paid/due -->
    <?php 
    // foreach ($months as $month) { 
        // echo '<td style="color:green;">' . get_month_wise_due_transport_fee($student['student_session_id'], $month, 'paid') . '</td>';
        // echo '<td style="color:red;">' . get_month_wise_due_transport_fee($student['student_session_id'], $month, 'due') . '</td>';
    // } 
    ?>

    <!-- Final total amounts -->
    <!-- <td style="font-weight:bold;color:green;"><?php echo $total_paids ?? 0; ?></td>
    <td style="font-weight:bold;color:red;"><?php echo $total_dues ?? 0; ?></td>
    <td style="font-weight:bold"><?php echo $total_feess ?? 0; ?></td>
</tr> -->




                                                <!-- // end data -->
                                        
                                        <?php } ?>
                                    
                                    <!-- </tbody>
                                </table>  -->

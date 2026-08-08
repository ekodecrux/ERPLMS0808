<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
    td{
        height: 70px;
    }
    
    /* Remove border radius and add down arrow */
    #feetype_id + .select2-container .select2-selection--multiple {
        border-radius: 0 !important;
        border: 1px solid #ccc;
        min-height: 28px;
        padding: 2px 5px;
        position: relative;
    }

    /* Add down arrow inside placeholder */
    #feetype_id + .select2-container--default .select2-selection--multiple::after {
        content: "▼";
        position: absolute;
        right: 10px;
        top: 7px;
        pointer-events: none;
        font-size: 10px;
        color: #555;
    }

    /* Style selected tags */
    #feetype_id + .select2-container .select2-selection__choice {
        background-color: #000 !important;
        color: #fff !important;
        border: none !important;
        border-radius: 0 !important;
        margin-top: 2px !important;
    }

    /* Style the × remove button */
    #feetype_id + .select2-container .select2-selection__choice__remove {
        color: #fff !important;
    }

    /* Column toggle styles */
    .column-toggle {
        background: #f8f9fa;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }
    .column-toggle label {
        margin-right: 15px;
        cursor: pointer;
    }
    .column-toggle input[type="checkbox"] {
        margin-right: 5px;
    }
    .hidden-column {
        display: none !important;
    }

    /* Print styles */
    @media print {
        .no-print {
            display: none !important;
        }
        .column-toggle {
            display: none !important;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-right {
            text-align: right;
        }
        /* Show all columns in print */
        th, td {
            display: table-cell !important;
        }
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
                    <div class="box-header ">
                        <h3 class="box-title"><i class="fa fa-search"></i> Fee Collection Report</h3>
                    </div>
                    <form role="form" action="<?php echo site_url('studentfee/collection_report') ?>" method="post" class="">
                        <div class="box-body row">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="col-sm-3 col-lg-3 col-md-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('search') . " " . $this->lang->line('duration'); ?><small class="req"> *</small></label>
                                    <select class="form-control" name="search_type" onchange="showdate(this.value)">
                                        <?php foreach ($searchlist as $key => $search) { ?>
                                            <option value="<?php echo $key ?>" <?php
                                            if ((isset($search_type)) && ($search_type == $key)) {
                                                echo "selected";
                                            }
                                            ?>><?php echo $search ?></option>
                                        <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('search_type'); ?></span>
                                </div>
                            </div>
                            
                            <div class="col-sm-3 col-lg-3 col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_group'); ?></label> 
                                    <select id="fee_groups_id" name="fee_groups_id" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php foreach ($feegroupList as $feegroup): ?>
                                            <option value="<?php echo $feegroup['id']; ?>" <?php echo set_value('fee_groups_id') == $feegroup['id'] ? 'selected' : ''; ?>>
                                                <?php echo $feegroup['name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('fee_groups_id'); ?></span>
                                </div>
                            </div>

                            <div class="col-sm-3 col-lg-3 col-md-3">
                                <div class="form-group">
                                    <label for="feetype_id"><?php echo $this->lang->line('fees_type'); ?></label>
                                    <select id="feetype_id" name="feetype_id[]" class="form-control select2" multiple="multiple">
                                        <?php foreach ($feetypeList as $feetype) { ?>
                                            <option value="<?php echo $feetype['id']; ?>"
                                                <?php echo (is_array(set_value('feetype_id')) && in_array($feetype['id'], set_value('feetype_id'))) ? "selected" : ""; ?>>
                                                <?php echo strtoupper($feetype['type']); ?>
                                            </option>
                                        <?php } ?>

                                        <?php foreach (MONTH_LIST as $month) { ?>
                                            <option value="<?php echo $month; ?>"
                                                <?php echo (is_array(set_value('feetype_id')) && in_array($month, set_value('feetype_id'))) ? "selected" : ""; ?>>
                                                <?php echo $month . ' BUS RENT'; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('feetype_id'); ?></span>
                                </div>
                            </div>

                            <div class="col-sm-3 col-lg-3 col-md-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('collect') . " " . $this->lang->line('by'); ?></label>
                                    <select class="form-control"  name="collect_by" >
                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                        <?php
                                        foreach ($collect_by as $key => $value) {
                                            ?>
                                            <option value="<?php echo $key ?>" <?php
                                            if ((isset($received_by)) && ($received_by == $key)) {
                                                echo "selected";
                                            }
                                            ?> ><?php echo $value ?></option> 
                                        <?php } ?>
                                    </select> 
                                    <span class="text-danger"><?php echo form_error('collect_by'); ?></span>
                                </div>
                            </div> 
                            
                            <div id='date_result'></div>
                            
                            <div class="col-sm-3 col-lg-3 col-md-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('group') . " " . $this->lang->line('by'); ?></label>
                                    <select class="form-control" name="group" >
                                        <?php foreach ($group_by as $key => $value) { ?>
                                            <option value="<?php echo $key ?>" <?php
                                            if ((isset($group_byid)) && ($group_byid == $key)) {
                                                echo "selected";
                                            }
                                            ?> ><?php echo $value ?></option> 
                                        <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('group'); ?></span>
                                </div>
                            </div> 
                            
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <?php if (isset($results) && empty($results)) { ?>
                        <div class="alert alert-info">
                            <?php echo $this->lang->line('no_record_found'); ?>
                        </div>
                    <?php } elseif (isset($results) && !empty($results)) { ?>
                        <div class="">
                            <div class="box-header ptbnull"></div>
                            <div class="box-header ptbnull">
                                <h3 class="box-title titlefix"><i class="fa fa-money"></i> <?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report'); ?></h3> 
                            </div>
                            <div class="box-body table-responsive" id="transfee">
                                <!-- Column Toggle Options -->
                                <div class="column-toggle no-print">
                                    <strong>Select Columns to Show:</strong><br>
                                    <label><input type="checkbox" name="col_toggle" value="0" checked> Receipt No</label>
                                    <label><input type="checkbox" name="col_toggle" value="1" checked> Date</label>
                                    <label><input type="checkbox" name="col_toggle" value="2" checked> Student Name</label>
                                    <label><input type="checkbox" name="col_toggle" value="3" checked> Father Name</label>
                                    <label><input type="checkbox" name="col_toggle" value="4" checked> Admission No</label>
                                    <label><input type="checkbox" name="col_toggle" value="5" checked> Class</label>
                                    <label><input type="checkbox" name="col_toggle" value="6" checked> Fee Type</label>
                                    <label><input type="checkbox" name="col_toggle" value="7" checked> Collect By</label>
                                    <label><input type="checkbox" name="col_toggle" value="8" checked> Mode</label>
                                    <label><input type="checkbox" name="col_toggle" value="9" checked> Note</label>
                                    <label><input type="checkbox" name="col_toggle" value="10" checked> Amount (₹)</label>
                                    <label><input type="checkbox" name="col_toggle" value="11" checked> Discount (₹)</label>
                                    <label><input type="checkbox" name="col_toggle" value="12" checked> Fine (₹)</label>
                                    <label><input type="checkbox" name="col_toggle" value="13" checked> Total (₹)</label>
                                </div>

                                <div id="printhead"><center><h5><?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report') . "<br>";
                                    $this->customlib->get_postmessage();
                                ?></h5></center></div>      
                                
                                <div class="download_label"><?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report') . "<br>";
                                    $this->customlib->get_postmessage();
                                ?></div>
                                        
                                <a class="btn btn-default btn-xs pull-right no-print" id="print" onclick="printDiv()" ><i class="fa fa-print"></i> Print</a> 
                                <a class="btn btn-default btn-xs pull-right no-print" id="btnExport" onclick="exportToExcel();"> <i class="fa fa-file-excel-o"></i> Export to Excel</a> 
                                
                                <table class="table table-striped table-bordered table-hover example" id="headerTable">
                                    <thead class="header">
                                        <tr>
                                            <th class="col-0"><?php echo $this->lang->line('payment_id'); ?></th>
                                            <th class="col-1"><?php echo $this->lang->line('date'); ?></th>
                                            <th class="col-2"><?php echo $this->lang->line('name'); ?></th>
                                            <th class="col-3">Father Name</th>
                                            <th class="col-4"><?php echo $this->lang->line('admission_no'); ?></th>
                                            <th class="col-5"><?php echo $this->lang->line('class'); ?></th>
                                            <th class="col-6"><?php echo $this->lang->line('fee_type'); ?></th>
                                            <th class="col-7"><?php echo $this->lang->line('collect_by'); ?></th>
                                            <th class="col-8"><?php echo $this->lang->line('mode'); ?></th>
                                            <th class="col-9"><?php echo $this->lang->line('note'); ?></th>
                                            <th class="col-10 text-right">Amount (₹)</th>
                                            <th class="col-11 text-right">Discount (₹)</th>
                                            <th class="col-12 text-right">Fine (₹)</th>
                                            <th class="col-13 text-right">Total (₹)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $count = 1;
                                        $grdamountLabel = 0;
                                        $grddiscountLabel = 0;
                                        $grdfineLabel = 0;
                                        $grdTotalLabel = 0;

                                        foreach ($results as $key => $value) {
                                            foreach ($value as $collect) {
                                                ?>
                                                <tr>
                                                    <td class="col-0" style="mso-number-format:'\@'"><?php echo $collect['inv_no']; ?></td>
                                                    <td class="col-1"><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($collect['date'])); ?></td>
                                                    <td class="col-2"><?php echo $this->customlib->getFullName($collect['firstname'],$collect['middlename'],$collect['lastname'],$sch_setting->middlename,$sch_setting->lastname); ?></td>
                                                    <td class="col-3"><?php echo $collect['father_name']; ?></td>
                                                    <td class="col-4"><?php echo $collect['admission_no']; ?></td>
                                                    <td class="col-5"><?php echo $collect['class'] . " (" . $collect['section'] . ")"; ?></td>
                                                    <td class="col-6"><?php echo $collect['type']; ?></td>
                                                    <td class="col-7">
                                                        <?php 
                                                        if(is_array($collect['received_byname'])){
                                                            echo $collect['received_byname']['name'] . " (" . $collect['received_byname']['employee_id'] . ")";   
                                                        } else {
                                                            echo "0";
                                                        }
                                                        ?>
                                                    </td>
                                                    <td class="col-8"><?php echo $collect['payment_mode']; ?></td>
                                                    <td class="col-9"><?php echo $collect['description']; ?></td>
                                                    <td class="col-10 text-right"><?php echo number_format($collect['amount'], 2, '.', ''); ?></td>
                                                    <td class="col-11 text-right"><?php echo number_format($collect['amount_discount'], 2, '.', ''); ?></td>
                                                    <td class="col-12 text-right"><?php echo number_format($collect['amount_fine'], 2, '.', ''); ?></td>
                                                    <td class="col-13 text-right"><?php echo number_format(($collect['amount'] + $collect['amount_fine']), 2, '.', ''); ?></td>
                                                </tr>
                                                <?php
                                                
                                                // Add to grand totals
                                                $grdamountLabel += $collect['amount'];
                                                $grddiscountLabel += $collect['amount_discount'];
                                                $grdfineLabel += $collect['amount_fine'];
                                                $grdTotalLabel += ($collect['amount'] + $collect['amount_fine']);
                                                
                                                $count++;
                                            }
                                        }
                                        ?>
                                        
                                        <!-- Grand Total Row - Fixed without colspan -->
                                        <tr style="background-color: #e9e9e9;">
                                            <td class="col-0" style="font-weight:bold; text-align: right;">Grand Total</td>
                                            <td class="col-1"></td>
                                            <td class="col-2"></td>
                                            <td class="col-3"></td>
                                            <td class="col-4"></td>
                                            <td class="col-5"></td>
                                            <td class="col-6"></td>
                                            <td class="col-7"></td>
                                            <td class="col-8"></td>
                                            <td class="col-9"></td>
                                            <td class="col-10 text-right" style="font-weight:bold"><?php echo number_format($grdamountLabel, 2, '.', ''); ?></td>
                                            <td class="col-11 text-right" style="font-weight:bold"><?php echo number_format($grddiscountLabel, 2, '.', ''); ?></td>
                                            <td class="col-12 text-right" style="font-weight:bold"><?php echo number_format($grdfineLabel, 2, '.', ''); ?></td>
                                            <td class="col-13 text-right" style="font-weight:bold"><?php echo number_format($grdTotalLabel, 2, '.', ''); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div> 
        </div>   
    </section>
</div>
<iframe id="txtArea1" style="display:none"></iframe>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('#feetype_id').select2({
        placeholder: "Select",
        allowClear: true,
        width: '100%',
        dropdownCssClass: "custom-dropdown"
    }).val(null).trigger("change");

    // Column toggle functionality
    $('input[name="col_toggle"]').on('change', function() {
        var colIndex = $(this).val();
        var isChecked = $(this).is(':checked');
        
        if (isChecked) {
            $('.col-' + colIndex).removeClass('hidden-column');
        } else {
            $('.col-' + colIndex).addClass('hidden-column');
        }
    });
});

function printDiv() {
    // Store current column visibility state
    var hiddenColumns = [];
    $('input[name="col_toggle"]:not(:checked)').each(function() {
        hiddenColumns.push($(this).val());
    });

    // Show all columns temporarily for printing
    $('.col-0, .col-1, .col-2, .col-3, .col-4, .col-5, .col-6, .col-7, .col-8, .col-9, .col-10, .col-11, .col-12, .col-13').removeClass('hidden-column');

    var printContents = document.getElementById('transfee').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = 
        '<html><head><title>Fee Collection Report</title>' +
        '<style>' +
        'body { font-family: Arial, sans-serif; margin: 20px; }' +
        'table { width: 100%; border-collapse: collapse; border: 1px solid #000; }' +
        'th, td { border: 1px solid #000; padding: 8px; text-align: left; }' +
        'th { background-color: #f2f2f2; font-weight: bold; }' +
        '.text-right { text-align: right; }' +
        '.no-print, .column-toggle { display: none !important; }' +
        'h5 { text-align: center; margin-bottom: 20px; }' +
        '</style>' +
        '</head><body>' +
        '<h4 style="text-align:center; margin-bottom: 20px;">Fee Collection Report</h4>' +
        printContents +
        '</body></html>';

    window.print();
    
    // Restore original page content
    document.body.innerHTML = originalContents;
    
    // Restore column visibility state
    hiddenColumns.forEach(function(colIndex) {
        $('.col-' + colIndex).addClass('hidden-column');
    });
    
    // Re-initialize event listeners
    $('input[name="col_toggle"]').on('change', function() {
        var colIndex = $(this).val();
        var isChecked = $(this).is(':checked');
        
        if (isChecked) {
            $('.col-' + colIndex).removeClass('hidden-column');
        } else {
            $('.col-' + colIndex).addClass('hidden-column');
        }
    });
}

function fnExcelReport() {
    exportToExcel();
}

function exportToExcel(){
    // Show all columns for export
    $('.col-0, .col-1, .col-2, .col-3, .col-4, .col-5, .col-6, .col-7, .col-8, .col-9, .col-10, .col-11, .col-12, .col-13').removeClass('hidden-column');

    // Create a temporary table for export
    var tab = document.getElementById('headerTable');
    var tempTable = tab.cloneNode(true);
    
    var tab_text = "<html xmlns:o=\"urn:schemas-microsoft-com:office:office\" xmlns:x=\"urn:schemas-microsoft-com:office:excel\" xmlns=\"http://www.w3.org/TR/REC-html40\">";
    tab_text += "<head>";
    tab_text += "<meta charset=\"UTF-8\">";
    tab_text += "<!--[if gte mso 9]>";
    tab_text += "<xml>";
    tab_text += "<x:ExcelWorkbook>";
    tab_text += "<x:ExcelWorksheets>";
    tab_text += "<x:ExcelWorksheet>";
    tab_text += "<x:Name>Fee Collection Report</x:Name>";
    tab_text += "<x:WorksheetOptions>";
    tab_text += "<x:DisplayGridlines/>";
    tab_text += "</x:WorksheetOptions>";
    tab_text += "</x:ExcelWorksheet>";
    tab_text += "</x:ExcelWorksheets>";
    tab_text += "</x:ExcelWorkbook>";
    tab_text += "</xml>";
    tab_text += "<![endif]-->";
    tab_text += "</head>";
    tab_text += "<body>";
    tab_text += tempTable.outerHTML;
    tab_text += "</body>";
    tab_text += "</html>";

    // Create blob with proper MIME type and encoding
    var blob = new Blob([tab_text], {
        type: "application/vnd.ms-excel;charset=UTF-8"
    });
    
    // Create download link
    var link = document.createElement("a");
    link.download = "fee_collection_report.xls";
    link.href = window.URL.createObjectURL(blob);
    link.click();
    
    // Clean up
    setTimeout(function() {
        window.URL.revokeObjectURL(link.href);
    }, 100);

    // Restore column visibility after export
    var hiddenColumns = [];
    $('input[name="col_toggle"]:not(:checked)').each(function() {
        hiddenColumns.push($(this).val());
    });
    hiddenColumns.forEach(function(colIndex) {
        $('.col-' + colIndex).addClass('hidden-column');
    });
}
</script>
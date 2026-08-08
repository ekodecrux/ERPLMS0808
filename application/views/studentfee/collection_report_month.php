<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
//print_r();die;
?>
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
                            <h3 class="box-title titlefix"><i class="fa fa-money"></i> Month Wise Collection Report</h3> 
                        </div>
                        <div class="box-body table-responsive" id="transfee">
                            <div class="download_label"><?php ?> <?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report') . "<br>";
                                                $this->customlib->get_postmessage();
                                                ?></div>
                          <!--   <a class="btn btn-default btn-xs pull-right" id="print" onclick="printDiv()" ><i class="fa fa-print"></i></a> <a class="btn btn-default btn-xs pull-right" id="btnExport" onclick="fnExcelReport();"> <i class="fa fa-file-excel-o"></i> </a> -->
                            <table class="table table-striped example table-hover " id="">
                                <thead class="header">
                                    <tr>
                                        <th>Month</th>
                                        <th>Type</th>
                                         <?php
                                    if (!empty($results)) {
                                        
                                        $cat=$results['category'];
                                        unset($results['category']);
                                        //echo '<pre>';print_r($cat);die;
                                        foreach($cat as $ca){echo '<th>'.$ca.'</th>';}}
                                        ?>
                                        <th>Transport</th>
                                        <th>Hostel</th>
                                        <th>Fine</th>
                                        <th>Discount</th>
                                       <th>Total</th>
                                       
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    if (!empty($results)) {
                                   $year_totals=array();
                                        foreach ($results as $month => $payment_modes) {
                                            if(!empty($payment_modes)){
                                               
                                            $month_total=array();
                                            foreach ($payment_modes as $payment_mode => $types) {
                                          
                                               // $amountLabel[] = number_format($collect['amount'], 2, '.', '');
                                         //   echo '<pre>';print_r($types);die;
                                            $total=0;
                                            ?>
                                            <tr>
                                                <td><?php echo date('F-Y',$month)?></td>
                                                <td><?php echo $payment_mode?></td>
                                                <?php    foreach($cat as $ca){echo '<td>';if(isset($types[$ca])){
                                                        echo $types[$ca];
                                                        $month_total[$month][$ca]+=$types[$ca];
                                                        $total+=$types[$ca];
                                                    }else {echo '0';} echo '</td>';}
                                                ?>
                                                <td><?php if(isset($types['transport'])){
                                                        echo $types['transport'];
                                                        $total+=$types['transport'];
                                                        $month_total[$month]['transport']+=$types['transport'];
                                                    }else{echo '0';}?></td>
                                                <td><?php if(isset($types['hostel'])){
                                                        echo $types['hostel'];
                                                        $total+=$types['hostel'];
                                                        $month_total[$month]['hostel']+=$types['hostel'];
                                                        

                                                    }else{echo '0';
                                                    $month_total[$month]['hostel']+=0;}?></td>
                                                <td><?php echo $types['fine'];
                                                $month_total[$month]['fine']+=$types['fine'];?></td>
                                                <td><?php echo $types['discount'];
                                                $month_total[$month]['discount']+=$types['discount'];?></td>
                                                
                                                  <td><?php  $month_total[$month]['total']+=$total; echo $total;?></td>
                                              
                                            </tr>
                                            <?php }?>
                                            <tr class="box box-solid total-bg">
                                                <td><b>Month Totals</b></td>
                                                <td></td>
                                                <?php  foreach($cat as $ca){$year_totals[$ca]+=$month_total[$month][$ca] ;echo '<td>'.$month_total[$month][$ca].'</td>';}?>
                                                <td  style="font-weight:bold"><?php $year_totals['transport']+=$month_total[$month]['transport']; echo $month_total[$month]['transport']; ?></td>
                                                <td  style="font-weight:bold"><?php $year_totals['hostel']+= $month_total[$month]['hostel']; echo $month_total[$month]['hostel']; ?></td>
                                                <td  style="font-weight:bold"><?php $year_totals['fine']+= $month_total[$month]['fine']; echo $month_total[$month]['fine']; ?></td>
                                                <td  style="font-weight:bold"><?php $year_totals['discount']+= $month_total[$month]['discount']; echo $month_total[$month]['discount']; ?></td>                                         
                                                <td  style="font-weight:bold"><?php $year_totals['total']+= $month_total[$month]['total']; echo $month_total[$month]['total']; ?></td>                                         
                                               </tr>
                                            <?php //echo '<pre>';print_r($month_total);die;
                                            }}
                                            ?>
                                            <tr class="box box-solid total-bg">
                                                <td><b>Year Totals</b></td>
                                                <td></td>
                                                <?php  foreach($cat as $ca){echo '<td>'.$year_totals[$ca].'</td>';}?>
                                                <td  style="font-weight:bold"><?php echo $year_totals['transport']; ?></td>
                                                <td  style="font-weight:bold"><?php echo $year_totals['hostel']; ?></td>
                                                <td  style="font-weight:bold"><?php echo $year_totals['fine']; ?></td>
                                                <td  style="font-weight:bold"><?php echo $year_totals['discount']; ?></td>                                         
                                                <td  style="font-weight:bold"><?php echo $year_totals['total']; ?></td>                                         
                                           </tr>
                                            <?php }?>
                                            
                                        

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> 
        </div>   
</div>  
</section>
</div>
<!-- //adding data for date wise collection report 14-10-2025 -->
<div class="">
    <div class="box-header ptbnull">
        <h3 class="box-title titlefix"><i class="fa fa-money"></i> Date Wise Collection Report</h3> 
    </div>
    <div class="box-body table-responsive" id="transfee_date">
        <div class="download_label"><?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report'); ?></div>
        <table class="table table-striped example table-hover">
            <thead class="header">
                  <tr>
                    <th>Date</th>
                    <th>Payment Mode</th>
                    <?php
                    // Define all possible fee types based on the month-wise report
                    $fee_types = array(
                        'SCHOOL FEE',
                        'term',
                        'edxq',
                        'Term 1',
                        'Previous Session Balance',
                        'july',
                        'august'
                    );
                    // Merge with dynamic categories from data
                    if (!empty($date_results['category'])) {
                        $cat = array_unique(array_merge($fee_types, $date_results['category']));
                        unset($date_results['category']);
                    } else {
                        $cat = $fee_types;
                    }
                    foreach ($cat as $ca) {
                        echo '<th>' . htmlspecialchars($ca) . '</th>';
                    }
                    ?>
                    <th>Transport</th>
                    <th>Hostel</th>
                    <th>Fine</th>
                    <th>Discount</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($date_results)) {
                    $year_totals = array();
                    foreach ($date_results as $date => $payment_modes) {
                        if ($date !== 'category' && !empty($payment_modes)) {
                            $date_total = array();
                            foreach ($payment_modes as $payment_mode => $types) {
                                ?>
                                <tr>
                                    <td><?php echo date('d-m-Y', $date); ?></td>
                                    <td><?php echo htmlspecialchars($payment_mode); ?></td>
                                    <?php
                                    $row_total = 0;
                                    foreach ($cat as $ca) {
                                        $amount = isset($types[$ca]) ? $types[$ca] : 0;
                                        echo '<td>' . number_format($amount, 2) . '</td>';
                                        $date_total[$ca] = isset($date_total[$ca]) ? $date_total[$ca] + $amount : $amount;
                                        $year_totals[$ca] = isset($year_totals[$ca]) ? $year_totals[$ca] + $amount : $amount;
                                        $row_total += $amount;
                                    }
                                    $transport = isset($types['transport']) ? $types['transport'] : 0;
                                    $hostel = isset($types['hostel']) ? $types['hostel'] : 0;
                                    $fine = isset($types['fine']) ? $types['fine'] : 0;
                                    $discount = isset($types['discount']) ? $types['discount'] : 0;
                                    ?>
                                    <td><?php echo number_format($transport, 2); ?></td>
                                    <td><?php echo number_format($hostel, 2); ?></td>
                                    <td><?php echo number_format($fine, 2); ?></td>
                                    <td><?php echo number_format($discount, 2); ?></td>
                                    <td>
    <?php
    // exclude discount from total
    $row_total += $transport + $hostel + $fine;
    echo number_format($row_total, 2);

    $date_total['transport'] = ($date_total['transport'] ?? 0) + $transport;
    $date_total['hostel']    = ($date_total['hostel'] ?? 0) + $hostel;
    $date_total['fine']      = ($date_total['fine'] ?? 0) + $fine;
    $date_total['discount']  = ($date_total['discount'] ?? 0) + $discount; // show but not subtract
    $date_total['total']     = ($date_total['total'] ?? 0) + $row_total;

    $year_totals['transport'] = ($year_totals['transport'] ?? 0) + $transport;
    $year_totals['hostel']    = ($year_totals['hostel'] ?? 0) + $hostel;
    $year_totals['fine']      = ($year_totals['fine'] ?? 0) + $fine;
    $year_totals['discount']  = ($year_totals['discount'] ?? 0) + $discount; // show but not subtract
    $year_totals['total']     = ($year_totals['total'] ?? 0) + $row_total;
    ?>
</td>

                                </tr>
                                <?php
                            }
                            ?>
                            <tr class="box box-solid total-bg">
                                <td><b><?php echo date('d-m-Y', $date); ?> Total</b></td>
                                <td></td>
                                <?php
                                foreach ($cat as $ca) {
                                    echo '<td>' . number_format($date_total[$ca] ?? 0, 2) . '</td>';
                                }
                                ?>
                                <td><?php echo number_format($date_total['transport'] ?? 0, 2); ?></td>
                                <td><?php echo number_format($date_total['hostel'] ?? 0, 2); ?></td>
                                <td><?php echo number_format($date_total['fine'] ?? 0, 2); ?></td>
                                <td><?php echo number_format($date_total['discount'] ?? 0, 2); ?></td>
                                <td><?php echo number_format($date_total['total'] ?? 0, 2); ?></td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                    <tr class="box box-solid total-bg">
                        <td><b>Grand Totals</b></td>
                        <td></td>
                        <?php
                        foreach ($cat as $ca) {
                            echo '<td>' . number_format($year_totals[$ca] ?? 0, 2) . '</td>';
                        }
                        ?>
                        <td><?php echo number_format($year_totals['transport'] ?? 0, 2); ?></td>
                        <td><?php echo number_format($year_totals['hostel'] ?? 0, 2); ?></td>
                        <td><?php echo number_format($year_totals['fine'] ?? 0, 2); ?></td>
                        <td><?php echo number_format($year_totals['discount'] ?? 0, 2); ?></td>
                        <td><?php echo number_format($year_totals['total'] ?? 0, 2); ?></td>
                    </tr>
                    <?php
                } else {
                    ?>
                    <tr>
                        <td colspan="<?php echo count($cat) + 6; ?>" class="text-center">No results found for current month</td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<!-- //END -->

<iframe id="txtArea1" style="display:none"></iframe>

<script>



    document.getElementById("print").style.display = "block";
    document.getElementById("btnExport").style.display = "block";
    document.getElementById("heading").style.display = "none";

    function printDiv() {
        document.getElementById("print").style.display = "none";
        document.getElementById("btnExport").style.display = "none";
        document.getElementById("heading").style.display = "block";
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
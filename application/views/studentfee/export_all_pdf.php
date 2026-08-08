 <style>
    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 12px;
    }

    th, td {
        border: 1px solid #000;
        padding: 5px;
        white-space: nowrap;
    }

    th {
        background: #f2f2f2;
        font-weight: bold;
        text-align: center;
    }

    td > a{
        color:black;
        text-decoration:none;
    }

    .green-text {
        color: green;
        font-weight: bold;
    }

    .red-text {
        color: red;
        font-weight: bold;
    }

    .total-row td {
        font-weight: bold;
        background: #e9ecef;
    }
</style>
 <div class="box-body table-responsive" id="transfee">
                            <div class="download_label">
                                <?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report') . "<br>";
                                    $this->customlib->get_postmessage();
                                ?>
                            </div>
                            
                            <div class="table-responsive">
                                 <!-- // adding data -->
                                <!-- <div id="columnTogglePanel" style="display:none; padding:10px; border:1px solid #ddd; margin-bottom:10px; background:#f9f9f9;">
    <strong>Toggle columns:</strong>
    <div id="columnCheckboxes" style="max-height:150px; overflow-y:auto; padding:5px;"></div>
</div> -->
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
                        <?php echo ($student['firstname'] ?? '') . ' ' . ($student['middlename'] ?? '') . ' ' . ($student['lastname'] ?? ''); ?>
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

<script>
window.onload = function () {
    window.print();
}
</script>
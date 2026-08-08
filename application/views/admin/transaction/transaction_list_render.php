<?php if (!empty($resultarray)) {
                                            
                                            $grand_total = array();
                                            $grand_depositfee = array();
                                            $grand_discount = array();
                                            $grand_fine = array();
                                            $grand_balance = array();
                                            // $grand_total=array();
                                            $kt =1 ;
                                            foreach ($resultarray as $key => $value) {
                                            
                                            
                                                $class = $value[0]['class_name'];
                                                foreach ($value as $key => $section) {
                                            
                                                    $name = array();
                                                    $admission_no = array();
                                                    $roll_no = array();
                                                    $father_name = array();
                                                    $totalfeelabel = array();
                                                    $depositfeelabel = array();
                                                    $discountlabel = array();
                                                    $finelabel = array();
                                                    $balancelabel = array();
                                                    $mobileno=array();
                                                    $i=0;
                                                    $j=0;
                                                    foreach ($section['result'] as $students) {
                                                        
                                                        $name[$i] = $students->name;
                                                        $admission_no[$i] = $students->admission_no;
                                                        if(empty($students->mobileno)){
                                                              $mobileno[$i] = '0';
                                                        }else{
                                                                $mobileno[$i] = $students->mobileno;
                                                        }
                                                         if(empty($students->roll_no)){
                                                              $roll_no[$i] = '0';
                                                        }else{
                                                                $roll_no[$i] = $students->roll_no;
                                                        }
                                                        
                                                        // $roll_no[$i] = $students->roll_no;
                                                        
                                                        $father_name[$i] = $students->father_name;
                                                        
                                                        //  $mobileno[$i] = $students->mobileno;
                                            
                                                        $totalfeelabel[$i] = number_format($students->totalfee, 2, '.', '');
                                            
                                                        $depositfeelabel[$i] = number_format($students->deposit, 2, '.', '');
                                            
                                                        $discountlabel[$i] = number_format($students->discount, 2, '.', '');
                                            
                                                        $finelabel[$i] = number_format($students->fine, 2, '.', '');
                                            
                                                        $balancelabel[$i] = $students->balance;
                                                        $i++;
                                                    }
                                            
                                                    if (!empty($balancelabel)) {
                                                        $j++;
                                                        ?>
                                         <tr>
                                            <td>
                                               <table>
                                                  <?php foreach ($name as $detail) { ?>
                                                  <tr>
                                                     <td class="text-left-md">
                                                        <?php echo $kt; $kt++; ?>
                                                     </td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                            <td>
                                               <table>
                                                  <?php foreach ($name as $detail) { ?>
                                                  <tr>
                                                     <td class="text-left-md">
                                                        <?php echo $class; ?>
                                                     </td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                            <td>
                                               <table>
                                                  <?php foreach ($name as $detail) { ?>
                                                  <tr>
                                                     <td class="text-left-md">
                                                        <?php echo $section['section_name']; ?>
                                                     </td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                            <td>
                                               <table>
                                                  <?php foreach ($name as $detail) { ?>
                                                  <tr>
                                                     <td class="text-left-md"><?php echo $detail; ?></td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                            <td>
                                               <table>
                                                  <?php foreach ($admission_no as $admission_detail) { ?>
                                                  <tr>
                                                     <td class="text-left-md">
                                                        <?php echo $admission_detail; ?>
                                                     </td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                            <td>
                                               <table>
                                                  <?php foreach ($mobileno as $admission_detail) { ?>
                                                  <tr>
                                                     <td class="text-left-md">
                                                        <?php echo $admission_detail; ?>
                                                     </td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                            <?php if ($sch_setting->roll_no) { ?>
                                            <td>
                                               <table>
                                                  <?php foreach ($roll_no as $roll_no_detail) { ?>
                                                  <tr>
                                                     <td><?php echo $roll_no_detail; ?></td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                            <?php } if ($sch_setting->father_name) { ?>
                                            <td>
                                               <table>
                                                  <?php foreach ($father_name as $father_name_detail) { ?>
                                                  <tr>
                                                     <td class="text-left-md">
                                                        <?php echo $father_name_detail; ?>
                                                     </td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                            <?php } ?>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <?php foreach ($totalfeelabel as $totalfeelabel_detail) { ?>
                                                  <tr >
                                                     <td ><?php echo $totalfeelabel_detail; ?></td>
                                                  <tr>
                                                     <?php }
                                                        ?>
                                               </table>
                                            </td>
                                            <td  style="color:green;"class="text-right">
                                               <table width="100%">
                                                  <?php foreach ($depositfeelabel as $depositfeelabel_detail) { ?>
                                                  <tr>
                                                     <td  style="color:green;"><?php echo $depositfeelabel_detail; ?></td>
                                                  <tr>
                                                     <?php }
                                                        ?>
                                               </table>
                                            </td>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <?php foreach ($discountlabel as $discountlabel_detail) { ?>
                                                  <tr>
                                                     <td ><?php echo $discountlabel_detail; ?></td>
                                                  <tr>
                                                     <?php }
                                                        ?>
                                               </table>
                                            </td>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <?php foreach ($finelabel as $finelabel_detail) { ?>
                                                  <tr>
                                                     <td><?php echo $finelabel_detail; ?></td>
                                                  <tr>
                                                     <?php }
                                                        ?>
                                               </table>
                                            </td>
                                            <td  style="color:red;"class="text-right">
                                               <table width="100%">
                                                  <?php foreach ($balancelabel as $balancelabel_detail) { ?>
                                                  <tr>
                                                     <td style="color:red;">
                                                        <?php if($balancelabel_detail == 0){?>
                                                        <a  target="_blank" style="margin-left:15px;color:red;font-weight: bold;font-size:16px" href="<?php echo base_url() ?>admin/transaction/print_no_due/<?php echo $students->stud_id ?>" >Print</a>
                                                        <?php }else{ echo $balancelabel_detail; }  ?>
                                                     </td>
                                                  <tr>
                                                     <?php } ?>
                                               </table>
                                            </td>
                                         </tr>
                                         <tr class="box box-solid total-bg nestedTable">
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo $this->lang->line('total'); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($totalfeelabel); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td  style="color:green;"class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($depositfeelabel); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($discountlabel); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($finelabel); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td  style="color:red;" class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($balancelabel); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                         </tr>
                                         <?php
                                            $class = '';
                                            $grand_total[] = array_sum($totalfeelabel);
                                            $grand_depositfee[] = array_sum($depositfeelabel);
                                            $grand_discount[] = array_sum($discountlabel);
                                            $grand_fine[] = array_sum($finelabel);
                                            $grand_balance[] = array_sum($balancelabel);
                                            }
                                            }
                                            ?>
                                         <?php ?>
                                         <tr class="box box-solid total-bg nestedTable">
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td>
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo $this->lang->line('grand_total'); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($grand_total); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td  style="color:green;"class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($grand_depositfee); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($grand_discount); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($grand_fine); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                            <td  style="color:red;"class="text-right">
                                               <table width="100%">
                                                  <tr>
                                                     <td><?php echo array_sum($grand_balance); ?></td>
                                                  <tr>
                                               </table>
                                            </td>
                                         </tr>
                                         <?php } ?>




                                         
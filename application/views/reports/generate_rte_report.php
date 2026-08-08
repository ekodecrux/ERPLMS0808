

<div style="border: 2px solid  grey;padding:20px" >
    <table  >
        <tr>
            <td style="width:20%;">
                   
                <img src="<?php echo base_url() ?>uploads/<?php echo $sch_setting->image  ?>" style="width:100px;height: 100px;border:1px lightgray;"  >
            </td>
            <td style="width:30%;text-align:center;" >
                <h2 style="color:red;" >
                    <?php echo $sch_setting->name;
                     ?>
                </h2>
                <div>
                    Affliated To : <?php  echo $sch_setting->board ?>
                </div>
                <h5 style="color:red" >    <?php echo "Ph.No :".$sch_setting->phone ?></h5>
                <div>
                    Session : <?php echo $this->setting_model->getCurrentSessionName(); ?>
                </div>
                <h4><?php echo "RTE SUMMARY SESSION : -".$this->setting_model->getCurrentSessionName(); ?></h4>
            </td>
            <td style="width: 20%;" >
                
            </td>
        </tr>
    </table>
    <br/><br/>
    <style type="text/css">
    .example td {
  min-width: 100px;
  border: 1px solid lightgrey;
}
</style>
<?php 
    $cat = $this->db->get_where('categories',['is_active' => 'yes' ]);
    $cat_data = $cat->result_array();
?>
    <table class="table table-striped table-bordered table-hover example" cellspacing="0"  style="text-align: center;font-size:13px;letter-spacing: 1px;border:1px  lightgrey;" border="1"  width="90%">
                            <thead style="border:1px solid lightgrey;"  >
                                <tr  style="background-color:lightblue;" >
                                    <th>
                                        Class
                                    </th>
                                    <?php
                                        foreach ($cat_data as  $value) {
                                            ?>
                                            <th colspan="3">
                                                <?php echo $value['category']  ?>
                                            </th>
                                            <?php
                                         } 
                                    ?>
                                   
                                
                                    <th>Total</th>
                                </tr>
                                <tr  style="background-color:lightblue;" >
                                    <th></th>

                                   <?php
                                     foreach ($cat_data as  $value) {
                                        ?>
                                        <th>Boys</th>
                                        <th>Girls</th>
                                        <th>Total</th>

                                        <?php
                                     } 
                                   ?>
                                   <th></th>
                                   
                                   

                                </tr>
                            </thead>
                            <tbody style="text-align:center;">
                                <?php if (empty($resultlist)) { ?>
                                <?php } else { $count = 1;

                                    foreach ($classlist as $student) {
                                                $tt=0;$tt1=0;
                                      
                                    ?>

                                    <tr>
                                        <td><?php echo $student['class'] ?></td>
                                        <?php
                                            foreach ($cat_data as  $value) {
                                                ?>
                                                    <td>
                                                        <?php
                                                               $d = "select count(students.id) as total_male_stud from students join student_session on students.id = student_session.student_id  where students.is_active = 'yes' and rte = 'Yes' and gender = 'Male' and student_session.class_id = '".$student['id']."'  and  student_session.session_id = '$session' and category_id =  ".$value['id'];

                                                            $dt = $this->db->query($d);
                                                            $dt_data = $dt->row_array();
                                                            $tt = $tt + $dt_data['total_male_stud'];
                                                            if($dt_data['total_male_stud'] == "") echo '0'; else echo $dt_data['total_male_stud'];

                                                            $m = $dt_data['total_male_stud'];
                                                         ?>
                                                    </td>
                                                     <td>
                                                        <?php
                                                              $d = "select count(students.id) as total_female_stud from students join student_session on students.id = student_session.student_id  where students.is_active = 'yes' and rte = 'Yes' and gender = 'Female' and  student_session.class_id = '".$student['id']."'  and  student_session.session_id = '$session'   and  category_id =  ".$value['id'];

                                                            $dt = $this->db->query($d);
                                                            $dt_data = $dt->row_array();
                                                            $tt1 = $tt1 + $dt_data['total_female_stud'];

                                                            if($dt_data['total_female_stud'] == "") echo '0'; else echo $dt_data['total_female_stud'];
                                                         ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $dt_data['total_female_stud'] + $m ?>
                                                    </td>
                                                <?php
                                             } 
                                        ?>
                                        <td><?php echo $tt + $tt1;  ?> </td>
                                    </tr>
                                
                                <?php   $count++;
                                    }
                                }

                                ?>
                             
                            </tbody>
                        </table>

                        <br/>
                        <br/>
                        <br/>
                        <br/>
                        <table class="table table-striped table-bordered table-hover " cellspacing="0"  style="text-align: center;font-size:13px;letter-spacing: 1px;border:1px  lightgrey;" border="1"  width="100%">
                            <thead style="border:1px solid lightgrey;"  >
                               
                                <tr  style="background-color:lightblue;" >


                                   <th>S No.</th>
                                     <th>Sr No.</th>
                                     <th>NAME</th>
                                    <th> Father Name</th>

                                    <th>Class/Faculty</th>
                                     <th>Mobile No</th>
                                    <th> Address</th>
                                   
                                   
                                  
                                  
                                </tr>
                            </thead>
                            <tbody style="text-align:center;">
                             <?php
                             $c=0;
                              $st = "select * from students join student_session on students.id = student_session.student_id join classes on classes.id = student_session.class_id where students.is_active = 'yes' and rte = 'Yes' and student_session.session_id='$session'";
                             $st_d = $this->db->query($st);
                             $st_data=$st_d->result_array();

                                foreach ($st_data as  $value) {
                                    $c++;
                                     ?>
                                     <tr>
                                        <td><?php echo $c; ?></td>
                                         <td><?php echo $value['admission_no'] ?></td>
                                         <td><?php echo $value['firstname'] ?></td>
                                         <td><?php echo $value['father_name'] ?></td>
                                         <td><?php echo $value['class'] ?></td>
                                         <td><?php echo $value['mobileno'] ?></td>
                                         <td><?php echo $value['current_address'] ?></td>
                                     </tr>
                                     <?php
                                 } 
                             ?>
                            </tbody>
                        </table>
</div>
 
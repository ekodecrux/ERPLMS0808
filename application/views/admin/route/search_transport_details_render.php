<table class="table table-striped table-bordered table-hover example">
   <thead>
      <tr>
         <th><?php echo $this->lang->line('class') . " - " . $this->lang->line('section'); ?></th>
         <th><?php echo $this->lang->line('admission_no'); ?></th>
         <th><?php echo $this->lang->line('student_name'); ?></th>
         <th><?php echo $this->lang->line('mobile_no'); ?></th>
         <th><?php echo $this->lang->line('father_name'); ?></th>
         <th><?php echo $this->lang->line('father_phone'); ?></th>
         <th><?php echo $this->lang->line('mother_name'); ?></th>
         <th><?php echo $this->lang->line('mother_phone'); ?></th>
         <th><?php echo $this->lang->line('route_title'); ?></th>
         <th><?php echo $this->lang->line('vehicle_no'); ?></th>
         <th><?php echo $this->lang->line('driver_name'); ?></th>
         <th><?php echo $this->lang->line('driver_contact'); ?></th>
         <th class="text-right">
            <?php echo $this->lang->line('fare') . " (" . $currency_symbol . ")"; ?>
         </th>
      </tr>
   </thead>
   <tbody>
      
   <?php
         if(!empty($is_route_title)){

            $q = "SELECT fee_groups.* FROM fee_groups join fee_session_groups on fee_session_groups.fee_groups_id = fee_groups.id  WHERE fee_groups.is_tuitionfee = 0 and fee_groups.session_id = ".$this->setting_model->getCurrentSession()." AND fee_groups.name LIKE '%" . $this->db->escape_like_str($is_route_title) . "%'";

         }else{

            $q = "SELECT fee_groups.* FROM fee_groups join fee_session_groups on fee_session_groups.fee_groups_id = fee_groups.id  WHERE fee_groups.is_tuitionfee = 0 and fee_groups.session_id = ".$this->setting_model->getCurrentSession();
         }
         
         $det = $this->db->query($q);
         
         $r = $det->result_array();

         if (empty($r)) {
         
         } else {
            
            $count = 1;
            
            foreach ($r as $v) {
               
               $words = explode(' ', $v['name']);
            
               $route_title = '';
               $m = count($words);
               $m1 = 0;
               
               foreach($words as $w){
               
                  $m1++;
               
                  if($m1 > 1 ){
                     
                     if($m != $m1){

                        $w.=' ';
                     }
                  
                     $route_title.=$w;
                  
                  }
               
               }

               $k = "SELECT * FROM transport_route WHERE session_id = " . $this->setting_model->getCurrentSession() . " AND route_title = '" . $this->db->escape_like_str($route_title) . "'";

               $k1 = $this->db->query($k);
         
               $transport_data = $k1->row_array();

               if(isset($transport_data['id'])){
               
                  $k2 = "select *,students.id as stud_id from students join student_session on students.id = student_session.student_id join classes on student_session.class_id = classes.id join sections on student_session.section_id = sections.id where students.id = '".$words[0]."'and students.is_active = 'yes' and student_session.session_id = ".$this->setting_model->getCurrentSession();

                  if ($class_id !== null) {
                     
                     $k2 .= " AND student_session.class_id = ".$class_id;
                  }

                  if ($section_id !== null) {
                     
                     $k2 .= " AND student_session.section_id = ".$section_id;
                  }
               
                  $k12 = $this->db->query($k2);
               
                  $student_data = $k12->row_array();
               
                  if(isset($student_data['id'])){
               
                     $k_t = "select * from vehicle_routes where route_id = '".$transport_data['id']."' ";
               
                     $k1_t = $this->db->query($k_t);
               
                     $vehical_route = $k1_t->row_array();
               
                     if(isset($vehical_route['vehicle_id'])){
               
                        $vehical_query = "select * from vehicles where id = ".$vehical_route['vehicle_id'];
               
                        $v_d = $this->db->query($vehical_query);
               
                        $v_data = $v_d->row_array(); ?>
      
                        <tr>
                           <td><?php echo $student_data['class'] . " - " . $student_data["section"]; ?></td>
                           <td><?php echo $student_data['admission_no']; ?></td>
                           <td>
                              <a href="<?php echo base_url(); ?>student/view/<?php echo $student_data['stud_id']; ?>">
                              <?php echo $this->customlib->getFullName($student_data['firstname'],$student_data['middlename'],$student_data['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?>
                              </a>
                           </td>
                           <td><?php echo $student_data['mobileno']; ?></td>
                           <td><?php echo $student_data['father_name']; ?></td>
                           <td><?php echo $student_data['father_phone']; ?></td>
                           <td><?php echo $student_data['mother_name']; ?></td>
                           <td><?php echo $student_data['mother_phone']; ?></td>
                           <td><?php echo $transport_data['route_title']; ?></td>
                           <td><?php echo $v_data['vehicle_no']; ?></td>
                           <td><?php echo $v_data['driver_name']; ?></td>
                           <td><?php echo $v_data['driver_contact']; ?></td>
                           <td class="text-right"><?php echo $transport_data['fare']; ?></td>
                        </tr>
      
                        <?php 
                           
                           $count++;
                             
                           } } } } }
                           
                        ?>

   </tbody>
</table>
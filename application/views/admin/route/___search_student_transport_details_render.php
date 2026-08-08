<?php foreach ($search_results as $key => $student_data) { ?>

<tr>
   <td><?php echo $student_data['class'] . " - " . $student_data["section"]; ?></td>
   <td><?php echo $student_data['admission_no']; ?></td>
   <td>
      <a href="<?php echo base_url(); ?>student/view/<?php echo $student_data['stud_id']; ?>">
         <?php echo $this->customlib->getFullName($student_data['firstname'],$student_data['middlename'],$student_data['lastname']); ?>
      </a>
   </td>
   <td><?php echo $student_data['mobileno']; ?></td>
   <td><?php echo $student_data['father_name']; ?></td>
   <td><?php echo $student_data['father_phone']; ?></td>
   <td><?php echo $student_data['mother_name']; ?></td>
   <td><?php echo $student_data['mother_phone']; ?></td>
   <td><?php echo $student_data['route_title']; ?></td>
   <td><?php echo $student_data['vehicle_no']; ?></td>
   <td><?php echo $student_data['driver_name']; ?></td>
   <td><?php echo $student_data['driver_contact']; ?></td>
   <td class="text-right"><?php echo $student_data['fare']; ?></td>
</tr>

<?php } ?>
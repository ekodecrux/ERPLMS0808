<?php 

$this->db->select('fee_groups.*');
$this->db->from('fee_groups');
$this->db->join('fee_session_groups', 'fee_session_groups.fee_groups_id = fee_groups.id');
$this->db->where('fee_groups.is_tuitionfee', 0);
$this->db->where('fee_groups.session_id', $this->setting_model->getCurrentSession());
$det = $this->db->get();
$r = $det->result_array();

if (!empty($r)) {
    
    $count = 1;
    
    foreach ($r as $v) {
        
        $delimiter = ' ';
        $words = explode($delimiter, $v['name']);
        $route_title = '';
        $m = count($words);
        $m1 = 0;
        
        foreach ($words as $w) {
            
            $m1++;
            
            if ($m1 > 1) {
                
                if ($m != $m1) {
                    $w .= ' ';
                }
                
                $route_title .= $w;
            }
        }

        $this->db->select('*');
        $this->db->from('transport_route');
        $this->db->like('route_title', $route_title);
        $this->db->where('session_id', $this->setting_model->getCurrentSession());
        $k1 = $this->db->get();
        $transport_data = $k1->row_array();

        if (isset($transport_data['id'])) {
            
            $this->db->select('*');
            $this->db->from('students');
            $this->db->join('student_session', 'students.id = student_session.student_id');
            $this->db->join('classes', 'student_session.class_id = classes.id');
            $this->db->join('sections', 'student_session.section_id = sections.id');
            $this->db->where('students.id', $words[0]);
            $this->db->where('students.is_active', 'yes');
            $this->db->where('student_session.session_id', $this->setting_model->getCurrentSession());
            $k12 = $this->db->get();
            $student_data = $k12->row_array();

            if (isset($student_data['id'])) {
                
                $this->db->select('*');
                $this->db->from('vehicle_routes');
                $this->db->where('route_id', $transport_data['id']);
                $k1_t = $this->db->get();
                $vehical_route = $k1_t->row_array();

                if (isset($vehical_route['vehicle_id'])) {
                    
                    $this->db->select('*');
                    $this->db->from('vehicles');
                    $this->db->where('id', $vehical_route['vehicle_id']);
                    $v_d = $this->db->get();
                    $v_data = $v_d->row_array(); 

?>
                    
                    <tr>
                        <td><?php echo $student_data['class'] . " - " . $student_data["section"]; ?></td>
                        <td><?php echo $student_data['admission_no']; ?></td>
                        <td>
                            <a href="<?php echo base_url(); ?>student/view/<?php echo $student_data['stud_id']; ?>">
                                <?php echo $this->customlib->getFullName($student_data['firstname'], $student_data['middlename'], $student_data['lastname'], $sch_setting->middlename, $sch_setting->lastname); ?>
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
                }
            }
        }
    }
}

?>
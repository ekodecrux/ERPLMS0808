<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Studentfeemaster_model extends MY_Model
{

    protected $balance_group;
    protected $balance_type;

    public function __construct()
    {
        parent::__construct();
        $this->load->config('ci-blog');
        $this->balance_group   = $this->config->item('ci_balance_group');
        $this->balance_type    = $this->config->item('ci_balance_type');
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function searchAssignFeeByClassSection($class_id = null, $section_id = null, $fee_session_group_id = null, $category = null, $gender = null, $rte = null)
    {
        $sql = "SELECT IFNULL(`student_fees_master`.`id`, '0') as `student_fees_master_id`,`classes`.`id` AS `class_id`,"
        . " `student_session`.`id` as `student_session_id`, `students`.`id`, "
        . "`classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, "
        . "`students`.`id`, `students`.`admission_no`, `students`.`roll_no`,"
        . " `students`.`admission_date`, `students`.`firstname`, `students`.`middlename`,`students`.`lastname`,"
        . " `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`,"
        . " `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, "
        . "`students`.`current_address`, `students`.`permanent_address`,"
        . " IFNULL(students.category_id, 0) as `category_id`,"
        . " IFNULL(categories.category, '') as `category`,"
        . " `students`.`adhar_no`, `students`.`samagra_id`,"
        . " `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`,"
        . " `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`,"
        . " `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`,"
        . " `students`.`updated_at`, `students`.`father_name`, `students`.`rte`,"
        . " `students`.`gender` FROM `students` JOIN `student_session` "
        . "ON `student_session`.`student_id` = `students`.`id` JOIN `classes` "
        . "ON `student_session`.`class_id` = `classes`.`id` JOIN `sections` "
        . "ON `sections`.`id` = `student_session`.`section_id` LEFT JOIN `categories` "
        . "ON `students`.`category_id` = `categories`.`id` LEFT JOIN student_fees_master on"
        . " student_fees_master.student_session_id=student_session.id"
        . "  AND student_fees_master.fee_session_group_id=" . $this->db->escape($fee_session_group_id)
        . "WHERE `student_session`.`session_id` =  " . $this->current_session
            . " and `students`.`is_active` =  'yes'";

        if ($class_id != null) {
            $sql .= " AND `student_session`.`class_id` = " . $this->db->escape($class_id);
        }
        if ($section_id != null) {
            $sql .= " AND `student_session`.`section_id` =" . $this->db->escape($section_id);
        }
        if ($category != null) {
            $sql .= " AND `students`.`category_id` =" . $this->db->escape($category);
        }
        if ($gender != null) {
            $sql .= " AND `students`.`gender` =" . $this->db->escape($gender);
        }
        if ($rte != null) {
            $sql .= " AND `students`.`rte` =" . $this->db->escape($rte);
        }
        $sql .= " ORDER BY `students`.`firstname` asc";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function add($data)
    {

        $this->db->where('student_session_id', $data['student_session_id']);
        $this->db->where('fee_session_group_id', $data['fee_session_group_id']);
        
        $q = $this->db->get('student_fees_master');

        if ($q->num_rows() > 0) {
            return $q->row()->id;
        } else {
            $this->db->insert('student_fees_master', $data);
            $insert_id = $this->db->insert_id();

            $studentName = $this->getStudentNameByMaster($insert_id);
                $message = "FEE ASSIGN | Student: ".$studentName.
               " | FEEMasterID: ".$insert_id;
    
    $this->log($message, $insert_id, "Insert");
return $insert_id;
        }
    }

    public function addPTMEntry($student_data,$due_date){

        $this->db->trans_start();
        $this->db->trans_strict(false);
        
        $fee_group_exists = $this->feegroup_model->checkGroupExistsByName( $this->balance_group );
        $fee_type_exists  = $this->feetype_model->checkFeetypeByName( $this->balance_type );
        $fee_group_id     = 0;
        $fee_type_id      = 0;

        if (!$fee_group_exists) {
            
            $this->db->insert('fee_groups', array('name' => $this->balance_group, 'is_system' => 1));
            $fee_group_id = $this->db->insert_id();
        
        } else {
            
            $fee_group_id = $fee_group_exists->id;
        }

        if (!$fee_type_exists) {
            
            $this->db->insert('feetype', array('type' => $this->balance_type, 'code' => $this->balance_type, 'is_system' => 1));
            $fee_type_id = $this->db->insert_id();
        
        } else {
            
            $fee_type_id = $fee_type_exists->id;
        }
        
        $to_be_insert = array(
            'session_id'           => $this->current_session,
            'fee_groups_id'        => $fee_group_id,
            'feetype_id'           => $fee_type_id,
            'student_id'           => $student_data['student_id'],
            'fee_session_group_id' => 0,
            'due_date'             => $due_date,
            'month_id'             => $student_data['month'],
            'fine_amount'          => $student_data['amount'],
        );
        
        $parentid = $this->feesessiongroup_model->group_exists($to_be_insert['fee_groups_id']);

        $to_be_insert['fee_session_group_id'] = $parentid;

        $session_group_exists = $this->feesessiongroup_model->checkExists($to_be_insert);

        if (!$session_group_exists) {
            
            return $this->db->insert('student_ptm_fee_entries', $to_be_insert);
        
        } else {
            
            //$this->db->where('id', $session_group_exists);
            return $this->db->insert('student_ptm_fee_entries', $to_be_insert);
        }

    }

    public function addPreviousBal($student_data, $due_date)
    {
        $this->db->trans_start();
        $this->db->trans_strict(false);
        $fee_group_exists = $this->feegroup_model->checkGroupExistsByName($this->balance_group);
        $fee_type_exists  = $this->feetype_model->checkFeetypeByName($this->balance_type);
        $fee_group_id     = 0;
        $fee_type_id      = 0;
        
        if (!$fee_group_exists) {
            $this->db->insert('fee_groups', array('name' => $this->balance_group, 'is_system' => 1));
            $fee_group_id = $this->db->insert_id();
        } else {
            $fee_group_id = $fee_group_exists->id;
        }

        if (!$fee_type_exists) {
            $this->db->insert('feetype', array('type' => $this->balance_type, 'code' => $this->balance_type, 'is_system' => 1));
            $fee_type_id = $this->db->insert_id();
        } else {
            $fee_type_id = $fee_type_exists->id;
        }
        
        $to_be_insert = array(
            'session_id'           => $this->current_session,
            'fee_groups_id'        => $fee_group_id,
            'feetype_id'           => $fee_type_id,
            'fee_session_group_id' => 0,
            'due_date'             => $due_date,
        );
        
        $parentid = $this->feesessiongroup_model->group_exists($to_be_insert['fee_groups_id']);

        $to_be_insert['fee_session_group_id'] = $parentid;

        $session_group_exists = $this->feesessiongroup_model->checkExists($to_be_insert);
        
        if (!$session_group_exists) {
            $this->db->insert('fee_groups_feetype', $to_be_insert);
        } else {
            $this->db->where('id', $session_group_exists);
            $this->db->update('fee_groups_feetype', $to_be_insert);
        }

        $student_list = array();
        
        if (isset($student_data) && !empty($student_data)) {

            $total_rec = count($student_data);
            
            for ($i = 0; $i < $total_rec; $i++) {
                $student_list[]                           = $student_data[$i]['student_session_id'];
                $student_data[$i]['id']                   = 0;
                $student_data[$i]['fee_session_group_id'] = $parentid;
            }

            $check_insert_feemaster = $this->selectInArray($parentid, $student_list);
            
            if (!empty($check_insert_feemaster)) {
                
                $insert_new_student = array();
                
                foreach ($student_data as $student_key => $student_value) {
                    
                    $student_data[$student_key]['id'] = $this->findValueExists($check_insert_feemaster, $student_value['student_session_id']);
                    
                    if ($student_data[$student_key]['id'] == 0) {
                        $insert_new_student[] = $student_data[$student_key];
                        unset($student_data[$student_key]);
                    }
                }

                if (!empty($insert_new_student)) {
                    $this->db->insert_batch('student_fees_master', $insert_new_student);
                }
                
                $this->db->update_batch('student_fees_master', $student_data, 'id');
            
            } else {
                
                $this->db->insert_batch('student_fees_master', $student_data);
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function findValueExists($array, $find)
    {
        $id = 0;
        foreach ($array as $x => $x_value) {
            if ($x_value->student_session_id == $find) {
                return $x_value->id;
            }
        }
        return $id;
    }

    public function selectInArray($fee_session_groups, $student_session_array)
    {

        $this->db->where('fee_session_group_id', $fee_session_groups);
        $this->db->where_in('student_session_id', $student_session_array);
        $q      = $this->db->get('student_fees_master');
        $result = $q->result();
        return $result;
    }

    //added on 23/02/26
    
    // public function delete($fee_session_groups, $array)
    // {
    //     $this->db->trans_start(); # Starting Transaction
    //     $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
    //     //=======================Code Start===========================
    //     $this->db->where('fee_session_group_id', $fee_session_groups);
    //     $this->db->where_in('student_session_id', $array);
    //     $this->db->delete('student_fees_master');
    //     $message   = DELETE_RECORD_CONSTANT . " On  student fees master " . $fee_session_groups;
    //     $action    = "Delete";
    //     $record_id = $fee_session_groups;
    //     $this->log($message, $record_id, $action);
    //     //======================Code End==============================
    //     $this->db->trans_complete(); # Completing transaction
    //     /* Optional */
    //     if ($this->db->trans_status() === false) {
    //         # Something went wrong.
    //         $this->db->trans_rollback();
    //         return false;
    //     } else {
    //         //return $return_value;
    //     }
    // }

    public function delete($fee_session_groups, $array)
{
    $this->db->trans_start();
    $this->db->trans_strict(false);

    /* =====================================
       GET FEE GROUP NAME
    ===================================== */

    $this->db->select('fg.name as fee_group_name');
    $this->db->from('fee_session_groups fsg');
    $this->db->join('fee_groups fg', 'fg.id = fsg.fee_groups_id');
    $this->db->where('fsg.id', $fee_session_groups);
    $this->db->where('fsg.session_id', $this->current_session);
    $feeGroup = $this->db->get()->row();

    $fee_group_name = $feeGroup->fee_group_name ?? 'Unknown Fee Group';


    /* =====================================
       GET STUDENT NAMES
    ===================================== */

    $this->db->select('s.firstname, s.lastname');
    $this->db->from('student_session ss');
    $this->db->join('students s', 's.id = ss.student_id');
    $this->db->where_in('ss.id', $array);
    $this->db->where('ss.session_id', $this->current_session);
    $students = $this->db->get()->result();

    $student_names = [];

    foreach ($students as $student) {
        $student_names[] = $student->firstname . ' ' . $student->lastname;
    }

    $student_name_string = implode(", ", $student_names);


    /* =====================================
       DELETE RECORD
    ===================================== */

    $this->db->where('fee_session_group_id', $fee_session_groups);
    $this->db->where_in('student_session_id', $array);
    $this->db->delete('student_fees_master');

    $deleted_rows = $this->db->affected_rows();
    /* =====================================
       LOG MESSAGE
    ===================================== */
    if ($deleted_rows > 0) {
    $message = DELETE_RECORD_CONSTANT .
        " On student fee group $fee_group_name ($fee_session_groups) for student(s) $student_name_string";

    $action    = "Delete";
    $record_id = $fee_session_groups;

    $this->log($message, $record_id, $action);
    }
    $this->db->trans_complete();

    if ($this->db->trans_status() === false) {
        $this->db->trans_rollback();
        return false;
    }
}
//end

    public function getBalanceMasterRecord($group_name, $student_session_array)
    {
        $sql = "select * from student_fees_master where student_session_id in $student_session_array and fee_session_group_id=(SELECT id FROM `fee_session_groups` where fee_groups_id=(SELECT id FROM `fee_groups` WHERE name=" . "'" . $group_name . "'" . ") and session_id=$this->current_session)";

        $query  = $this->db->query($sql);
        $result = $query->result();
        return $result;
    }



    public function getStudentFees($student_session_id)
    {
        $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query  = $this->db->query($sql);
        $result = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {

                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }

        return $result;
    }

    public function getDueFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id){

        //fee_groups_feetype.fee_session_group_id,fee_groups_feetype.fee_groups_id,fee_groups_feetype.feetype_id,

        $sql = "SELECT student_fees_master.*,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, fee_groups_feetype.transport,fee_groups_feetype.amount as total_amount, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " order by fee_groups_feetype.due_date ASC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getDueFeeByFeeSessionGroupFeetype($fee_session_groups_id, $student_fees_master_id, $fee_groups_feetype_id)
    {

        $sql = "SELECT student_fees_master.id,student_fees_master.is_system,student_fees_master.student_session_id,student_fees_master.fee_session_group_id,student_fees_master.amount as `student_fees_master_amount`,fee_groups_feetype.id as `fee_groups_feetype_id`,students.id as student_id,students.firstname,students.middlename,students.admission_no,students.lastname,student_session.class_id,classes.class,sections.section,students.guardian_name,students.mother_name,students.father_name,student_session.section_id,student_session.student_id,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type,`fee_groups`.`id` as fee_group_id, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id INNER JOIN student_session on student_session.id= student_fees_master.student_session_id INNER JOIN classes on classes.id= student_session.class_id INNER JOIN sections on sections.id= student_session.section_id INNER JOIN students on students.id=student_session.student_id  WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " and fee_groups_feetype.id= " . $fee_groups_feetype_id;

        $query = $this->db->query($sql);
        return $query->row();
    }

    public function get_feesreceived_by()
    {
        $result = $this->db->select('CONCAT_WS(" ",staff.name,staff.surname) as name, staff.employee_id,staff.id')->from('staff')->join('staff_roles', 'staff.id=staff_roles.staff_id')->where('staff.is_active', '1')->get()->result_array();
        foreach ($result as $key => $value) {
            $data[$value['id']] = $value['name'] . " (" . $value['employee_id'] . ")";
        }
        return $data;
    }

    public function getFeeCollectionReport_month(){

        $this->db->select('*,feetype.type,fee_groups_feetype.amount as total_amount')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id', 'left');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->where('fee_groups_feetype.session_id', $this->current_session);
        // $this->db->where('fee_groups_feetype.transport', $transport);
     

        $this->db->order_by('student_fees_deposite.id');
        
        $query        = $this->db->get();
        $result_value = $query->result();
       // echo '<pre>';print_r($result_value);die;
        $return_array = array();
        if (!empty($result_value)) {
            foreach($result_value as $results){
                if($results->transport==1){
                    //transport fees
                    $amounts=json_decode($results->amount_detail);
                      foreach($amounts as $amount){
                        $month=strtotime(date('01-m-Y',strtotime($amount->date)));
                        $return_array[$month][$amount->payment_mode]['transport']+=$amount->amount;
                        $return_array[$month][$amount->payment_mode]['fine']+=$amount->amount_fine;
                        $return_array[$month][$amount->payment_mode]['discount']+=$amount->amount_discount;
                      }
                      
                }elseif($results->transport==2){
                    //hostel fees
                    $amounts=json_decode($results->amount_detail);
                      foreach($amounts as $amount){
                        $month=strtotime(date('01-m-Y',strtotime($amount->date)));
                        $return_array[$month][$amount->payment_mode]['hostel']+=$amount->amount;
                        $return_array[$month][$amount->payment_mode]['fine']+=$amount->amount_fine;
                        $return_array[$month][$amount->payment_mode]['discount']+=$amount->amount_discount;
                      }
                      
                }else{
                    //transport fees
                    $amounts=json_decode($results->amount_detail);
                      foreach($amounts as $amount){
                        if(!empty($amount->date)){
                        $return_array['category'][$results->type]=$results->type;
                        $month=strtotime(date('01-m-Y',strtotime($amount->date)));
                        $return_array[$month][$amount->payment_mode][$results->type]+=$amount->amount;
                        $return_array[$month][$amount->payment_mode]['fine']+=$amount->amount_fine;
                        $return_array[$month][$amount->payment_mode]['discount']+=$amount->amount_discount;

                      }}
                      
                }
            }
           //  echo '<pre>';print_r($return_array);die;
        }
        ksort($return_array);
      //  print_r($return_array);
           // echo $this->db->last_query();

        return $return_array;
    }
    
    
    // public function getFeeCollectionReport_detailed( $class_id=NULL,$section_id=NULL)
    // {
        

    //     $ssql="SELECT `student_fees_master` . * , fee_groups.name,student_session.student_id
    //     FROM `student_fees_master`
    //     INNER JOIN fee_session_groups ON student_fees_master.fee_session_group_id = fee_session_groups.id
    //     INNER JOIN fee_groups ON fee_groups.id = fee_session_groups.fee_groups_id

    //     INNER JOIN `student_session` ON `student_session`.`id` = student_session_id
    //     INNER JOIN `students` ON `student_session`.`student_id` = students.id

    //     WHERE `students`.`is_active` = 'yes' and `student_session`.`session_id` =  '".$this->current_session."'
    //     and  `fee_session_groups`.`session_id` =  '".$this->current_session."' ";

    //     if(!is_null($class_id)){
    //         $ssql .="and  student_session.class_id =  '".$class_id."' ";
    //     }

    //     if(!is_null($section_id)){
    //         $ssql .="and  student_session.section_id =  '".$section_id."' ";
    //     }
         
    //     $ssql .=" order by students.firstname ";     
                    
    //     $query  = $this->db->query($ssql);
    //     $result = $query->result();
    //     $return_array = array();
        
    //     if (!empty($result)) {
            
    //         foreach ($result as $result_key => $result_value) {
                
    //             $fee_session_group_id   = $result_value->fee_session_group_id;
    //             $student_fees_master_id = $result_value->id;
    //             $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

    //             if ($result_value->is_system != 0) {
    //                 $result_value->fees[0]->amount = $result_value->amount;
    //             }
       
    //             if (!empty($result_value)) {
                    
    //                 foreach($result_value->fees as $results){
               
    //                     if($result_value->student_id){
                            
    //                         $month=$result_value->student_id;
    //                         if(empty($return_array[$month])){
    //                           $return_array[$month]=array(
    //                                                      'transport'=>0,
    //                                                      'hostel'=>0,
    //                                                      'fine'=>0,
    //                                                      'discount'=>0,
    //                                                      'due'=>array(
    //                                                                     'transport'=>0,
    //                                                                     'hostel'=>0
    //                                                                  )
    //                                                      );
                           
    //                         }
                            
    //                     if($results->transport==1){
    //                         //transport fees

    //                               $return_array[$month]['due']['transport']+=$results->total_amount;
                           
    //                         if(isset($results->amount_detail)){
    //                         $amounts=json_decode($results->amount_detail);
    //                           foreach($amounts as $amount){
    //                             $return_array[$month]['transport']+=$amount->amount;
    //                             $return_array[$month]['fine']+=$amount->amount_fine;
    //                             $return_array[$month]['discount']+=$amount->amount_discount;
    //                              $return_array[$month]['due']['transport']-=$amount->amount+$amount->amount_discount;

    //                     }}
                              
    //                     }elseif($results->transport==2){
    //                         //hostel fees
                 
    //                   $return_array[$month]['due']['hostel']+=$results->total_amount;
                           
                         
    //                            if(isset($results->amount_detail)){
    //                         $amounts=json_decode($results->amount_detail);
                          
    //                           foreach($amounts as $amount){
    //                              $return_array[$month]['hostel']+=$amount->amount;
    //                             $return_array[$month]['fine']+=$amount->amount_fine;
    //                             $return_array[$month]['discount']+=$amount->amount_discount;
    //                                  $return_array[$month]['due']['hostel']-=$amount->amount+$amount->amount_discount;
    //                           }}
                              
    //                     }else{
                        
    //                    //       echo '<pre>';print_r($results);//die;
    //                               $return_array[$month]['due'][$results->type]+=$results->amount;
    //                     //    $return_array[$month]['due'][$results->type]+=$results->total_amount;
                       
    //                             $return_array['category'][$results->type]=$results->type;
    //                     //        echo '<pre>';print_r($results);//die;
    //                       if(isset($results->amount_detail)){
    //                         $amounts=json_decode($results->amount_detail);
                            
                          
    //                           foreach($amounts as $amount){
                             
    //                                    $return_array[$month][$results->type]+=$amount->amount;
    //                             $return_array[$month]['fine']+=$amount->amount_fine;
    //                             $return_array[$month]['discount']+=$amount->amount_discount;
    //                                   $return_array[$month]['due'][$results->type]-=$amount->amount+$amount->amount_discount;
                          
                           

    //                           }}
                              
    //                     }
    //                 }}               
    //               //   echo '<pre>';print_r($return_array);die;
    //             }  

    //         }
    //     }

    //     return $return_array;
    // }

    public function getFeeCollectionReport_detailed($class_id = NULL, $section_id = NULL, $limit = null, $offset = null)
{
    $ssql = "SELECT student_fees_master.*, 
                    fee_groups.name,
                    student_session.student_id
            FROM student_fees_master
            INNER JOIN fee_session_groups 
                ON student_fees_master.fee_session_group_id = fee_session_groups.id
            INNER JOIN fee_groups 
                ON fee_groups.id = fee_session_groups.fee_groups_id
            INNER JOIN student_session 
                ON student_session.id = student_fees_master.student_session_id
            INNER JOIN students 
                ON student_session.student_id = students.id
            WHERE students.is_active = 'yes'
            AND student_session.session_id = '".$this->current_session."'
            AND fee_session_groups.session_id = '".$this->current_session."' ";

    if (!empty($class_id)) {
        $ssql .= " AND student_session.class_id = '".$class_id."' ";
    }

    if (!empty($section_id)) {
        $ssql .= " AND student_session.section_id = '".$section_id."' ";
    }

    $ssql .= " ORDER BY students.firstname ASC ";

    if ($limit !== null) {
        $ssql .= " LIMIT ".$offset.", ".$limit;
    }

    $query = $this->db->query($ssql);
    $result = $query->result();

    $return_array = array();

    if (!empty($result)) {

        foreach ($result as $result_key => $result_value) {

            $fee_session_group_id   = $result_value->fee_session_group_id;
            $student_fees_master_id = $result_value->id;

            $result_value->fees = $this->getDueFeeByFeeSessionGroup(
                $fee_session_group_id,
                $student_fees_master_id
            );

            if ($result_value->is_system != 0) {
                $result_value->fees[0]->amount = $result_value->amount;
            }

            if (!empty($result_value)) {

                foreach ($result_value->fees as $results) {

                    if ($result_value->student_id) {

                        $month = $result_value->student_id;

                        if (empty($return_array[$month])) {
                            $return_array[$month] = array(
                                'student_id' => $month,
                                'transport' => 0,
                                'hostel' => 0,
                                'fine' => 0,
                                'discount' => 0,
                                'due' => array(
                                    'transport' => 0,
                                    'hostel' => 0
                                )
                            );
                        }

                        if ($results->transport == 1) {

                            $return_array[$month]['due']['transport'] += $results->total_amount;

                            if (isset($results->amount_detail)) {
                                $amounts = json_decode($results->amount_detail);

                                foreach ($amounts as $amount) {
                                    $return_array[$month]['transport'] += $amount->amount;
                                    $return_array[$month]['fine'] += $amount->amount_fine;
                                    $return_array[$month]['discount'] += $amount->amount_discount;
                                    $return_array[$month]['due']['transport'] -= ($amount->amount + $amount->amount_discount);
                                }
                            }

                        } elseif ($results->transport == 2) {

                            $return_array[$month]['due']['hostel'] += $results->total_amount;

                            if (isset($results->amount_detail)) {
                                $amounts = json_decode($results->amount_detail);

                                foreach ($amounts as $amount) {
                                    $return_array[$month]['hostel'] += $amount->amount;
                                    $return_array[$month]['fine'] += $amount->amount_fine;
                                    $return_array[$month]['discount'] += $amount->amount_discount;
                                    $return_array[$month]['due']['hostel'] -= ($amount->amount + $amount->amount_discount);
                                }
                            }

                        } else {

                            $return_array[$month]['due'][$results->type] += $results->amount;
                            $return_array['category'][$results->type] = $results->type;

                            if (isset($results->amount_detail)) {
                                $amounts = json_decode($results->amount_detail);

                                foreach ($amounts as $amount) {
                                    $return_array[$month][$results->type] += $amount->amount;
                                    $return_array[$month]['fine'] += $amount->amount_fine;
                                    $return_array[$month]['discount'] += $amount->amount_discount;
                                    $return_array[$month]['due'][$results->type] -= ($amount->amount + $amount->amount_discount);
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    return $return_array;
}

    


// new code 04/10/25

// public function getFeeCollectionReport($start_date, $end_date, $feetype_id= null,$received_by = null, $group = null){

//         $this->db->select('student_fees_deposite.*,students.firstname,students.father_name,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,fee_groups.name, feetype.type, feetype.code,student_fees_master.student_session_id,students.admission_no')->from('student_fees_deposite');
//         $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
//         $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
//         $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
//         $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
//         $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id', 'left');
//         $this->db->join('classes', 'classes.id= student_session.class_id');
//         $this->db->join('sections', 'sections.id= student_session.section_id');
//         $this->db->join('students', 'students.id=student_session.student_id');
        
//         if($feetype_id != null){

//             if (is_int($feetype_id) || (is_string($feetype_id) && ctype_digit($feetype_id))) {

//                 $this->db->where('fee_groups_feetype.feetype_id',(int)$feetype_id);
                
//             }else{

//                 $this->db->where('feetype.type',$feetype_id);
//             }
            
//         }
//         //adding
// //         if ($feetype_id != null) {
// //     if (is_array($feetype_id)) {
// //         $numeric = array_filter($feetype_id, 'is_numeric');
// //         $strings = array_diff($feetype_id, $numeric);

// //         if (!empty($numeric)) {
// //             $this->db->where_in('fee_groups_feetype.feetype_id', $numeric);
// //         }
// //         if (!empty($strings)) {
// //             $this->db->where_in('feetype.type', $strings);
// //         }
// //     } else {
// //         if (is_numeric($feetype_id)) {
// //             $this->db->where('fee_groups_feetype.feetype_id', (int)$feetype_id);
// //         } else {
// //             $this->db->where('feetype.type', $feetype_id);
// //         }
// //     }
// // }

//         //end
        
//         $this->db->order_by('student_fees_deposite.id','desc');

//         $query        = $this->db->get();
//         $result_value = $query->result();
//         $return_array = array();
        
//         if (!empty($result_value)) {
            
//             $st_date = strtotime($start_date);
//             $ed_date = strtotime($end_date);
            
//             foreach ($result_value as $key => $value) {
                
//                 if ($received_by != null) {

//                     $return = $this->findObjectByCollectId($value, $st_date, $ed_date, $received_by);
                
//                 } else {

//                     $return = $this->findObjectById($value, $st_date, $ed_date);
//                 }
                
//                 if (!empty($return)) {

//                     foreach ($return as $r_key => $r_value) {

//                         $a['id']                     = $value->id;
//                         $a['student_fees_master_id'] = $value->student_fees_master_id;
//                         $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
//                         $a['admission_no']           = $value->admission_no;
//                         $a['firstname']              = $value->firstname;
//                         $a['middlename']             = $value->middlename;
//                         $a['lastname']               = $value->lastname;
//                         $a['father_name']            = $value->father_name;
//                         $a['class_id']               = $value->class_id;
//                         $a['class']                  = $value->class;
//                         $a['section']                = $value->section;
//                         $a['section_id']             = $value->section_id;
//                         $a['student_id']             = $value->student_id;
//                         $a['name']                   = $value->name;
//                         $a['type']                   = $value->type;
//                         $a['code']                   = $value->code;
//                         $a['student_session_id']     = $value->student_session_id;
//                         $a['amount']                 = $r_value->amount;
//                         $a['date']                   = $r_value->date;
//                         $a['amount_discount']        = $r_value->amount_discount;
//                         $a['amount_fine']            = $r_value->amount_fine;
//                         $a['description']            = $r_value->description;
//                         $a['payment_mode']           = $r_value->payment_mode;
//                         $a['inv_no']                 = $r_value->inv_no;
//                         $a['received_by']            = $r_value->received_by;
//                       if (isset($r_value->received_by) && is_numeric($r_value->received_by)) {
//     $a['received_by']     = $r_value->received_by;
//     $a['received_byname'] = $this->staff_model->get_StaffNameById($r_value->received_by);
// } else {
//     $a['received_by']     = '';
//     $a['received_byname'] = array('name' => '', 'employee_id' => '', 'id' => '');
// }

//                              $return_array[] = $a;
                           

                       
//                     }
//                 }
//             }
//         }

//         return $return_array;
//     }

//added on 30/10/25
public function getFeeCollectionReport($start_date, $end_date, $feetype_id = null, $received_by = null, $group = null, $fee_groups_id = null) {

    $this->db->select('student_fees_deposite.*, students.firstname, students.father_name, students.middlename, students.lastname, student_session.class_id, classes.class, sections.section, student_session.section_id, student_session.student_id, fee_groups.name, feetype.type, feetype.code, student_fees_master.student_session_id, students.admission_no')
        ->from('student_fees_deposite');

    $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
    $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
    $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
    $this->db->join('student_fees_master', 'student_fees_master.id = student_fees_deposite.student_fees_master_id');
    $this->db->join('student_session', 'student_session.id = student_fees_master.student_session_id', 'left');
    $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
    $this->db->join('sections', 'sections.id = student_session.section_id', 'left');
    $this->db->join('students', 'students.id = student_session.student_id', 'left');

    // filter by fee group id (safe)
    if (!empty($fee_groups_id)) {
        $this->db->where('fee_groups.id', $fee_groups_id);
    }

    // handle feetype_id: it may be array of ids, single id, or textual type
    if ($feetype_id != null) {
        if (is_array($feetype_id)) {
            // if the array contains numeric ids, use where_in on feegroups_feetype.feetype_id
            $ids = array_filter($feetype_id, function($v) { return $v !== '' && $v !== null; });
            if (!empty($ids)) {
                $this->db->where_in('fee_groups_feetype.feetype_id', $ids);
            }
        } elseif (is_int($feetype_id) || (is_string($feetype_id) && ctype_digit($feetype_id))) {
            $this->db->where('fee_groups_feetype.feetype_id', (int)$feetype_id);
        } else {
            // treat as textual feetype type (like 'tuition' or other)
            $this->db->where('feetype.type', $feetype_id);
        }
    }

    // order

    //added on 04/11/25
   $this->db->order_by('student_fees_deposite.created_at', 'ASC');
   //end

    $query = $this->db->get();
    $result_value = $query->result();
    $return_array = array();

    if (!empty($result_value)) {

        $st_date = strtotime($start_date);
        $ed_date = strtotime($end_date);

        foreach ($result_value as $key => $value) {

            if ($received_by != null) {
                $return = $this->findObjectByCollectId($value, $st_date, $ed_date, $received_by);
            } else {
                $return = $this->findObjectById($value, $st_date, $ed_date);
            }

            if (!empty($return)) {

                foreach ($return as $r_key => $r_value) {

                    $a = array();

                    $a['id'] = $value->id;
                    $a['student_fees_master_id'] = $value->student_fees_master_id;
                    $a['fee_groups_feetype_id'] = $value->fee_groups_feetype_id;
                    $a['admission_no'] = $value->admission_no;
                    $a['firstname'] = $value->firstname;
                    $a['middlename'] = $value->middlename;
                    $a['lastname'] = $value->lastname;
                    $a['father_name'] = $value->father_name;
                    $a['class_id'] = $value->class_id;
                    $a['class'] = $value->class;
                    $a['section'] = $value->section;
                    $a['section_id'] = $value->section_id;
                    $a['student_id'] = $value->student_id;
                    $a['name'] = $value->name;
                    $a['type'] = $value->type;
                    $a['code'] = $value->code;
                    $a['student_session_id'] = $value->student_session_id;
                    $a['amount'] = isset($r_value->amount) ? $r_value->amount : 0;
                    $a['date'] = isset($r_value->date) ? $r_value->date : '';
                    $a['amount_discount'] = isset($r_value->amount_discount) ? $r_value->amount_discount : 0;
                    $a['amount_fine'] = isset($r_value->amount_fine) ? $r_value->amount_fine : 0;
                    $a['description'] = isset($r_value->description) ? $r_value->description : '';
                    $a['payment_mode'] = isset($r_value->payment_mode) ? $r_value->payment_mode : '';
                    $a['inv_no'] = isset($r_value->inv_no) ? $r_value->inv_no : '';
                    $a['received_by'] = isset($r_value->received_by) ? $r_value->received_by : '';
//added on 09/02/26
                    // Try to get staff name if staff_model exists
                    // if (isset($r_value->received_by) && is_numeric($r_value->received_by) && isset($this->staff_model)) {
                    //     // ensure staff_model is loaded
                    //     if (!method_exists($this->staff_model, 'get_StaffNameById')) {
                    //         $this->load->model('staff_model');
                    //     }
                    //     $a['received_byname'] = $this->staff_model->get_StaffNameById($r_value->received_by);
                    // } else {
                    //     $a['received_byname'] = array('name' => '', 'employee_id' => '', 'id' => '');
                    // }
                    if(isset($r_value->received_by) && is_numeric($r_value->received_by)) {
    // ensure staff_model is loaded
    if (!isset($this->staff_model)) {
        $this->load->model('staff_model');
    }
    
    if (method_exists($this->staff_model, 'get_StaffNameById')) {
        $staff_data = $this->staff_model->get_StaffNameById($r_value->received_by);
        
      
        
        // Check if staff_data is valid and has name
        if(!empty($staff_data) && is_array($staff_data)) {
            // Check multiple possible name fields
            if (!empty($staff_data['name'])) {
                $a['received_byname'] = $staff_data;
            } elseif (!empty($staff_data['firstname'])) {
                // If name is in firstname/lastname format
                $name = trim($staff_data['firstname'] . ' ' . (!empty($staff_data['lastname']) ? $staff_data['lastname'] : ''));
                $a['received_byname'] = array(
                    'name' => $name,
                    'employee_id' => !empty($staff_data['employee_id']) ? $staff_data['employee_id'] : '',
                    'id' => $r_value->received_by
                );
            } else {
                // If all name fields are empty, show user ID
                $a['received_byname'] = array(
                    'name' => 'User ID: ' . $r_value->received_by,
                    'employee_id' => !empty($staff_data['employee_id']) ? $staff_data['employee_id'] : '',
                    'id' => $r_value->received_by
                );
            }
        } else {
            // Staff data is empty or invalid
            $a['received_byname'] = array(
                'name' => 'User ID: ' . $r_value->received_by,
                'employee_id' => '',
                'id' => $r_value->received_by
            );
        }
    } else {
        // Method doesn't exist
        $a['received_byname'] = array(
            'name' => 'User ID: ' . $r_value->received_by,
            'employee_id' => '',
            'id' => $r_value->received_by
        );
    }
} else {
    $a['received_byname'] = array('name' => 'Not specified', 'employee_id' => '', 'id' => '');
}

                    $return_array[] = $a;
                }
            }
        }
    }
    //end

    return $return_array;


}

//end



    
//     public function getFeeCollectionReport($start_date, $end_date, $feetype_id= null,$received_by = null, $group = null){

//         $this->db->select('`student_fees_deposite`.*,students.firstname,students.father_name,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id,students.admission_no')->from('student_fees_deposite');
//         $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
//         $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
//         $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
//         $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
//         $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id', 'left');
//         $this->db->join('classes', 'classes.id= student_session.class_id');
//         $this->db->join('sections', 'sections.id= student_session.section_id');
//         $this->db->join('students', 'students.id=student_session.student_id');
        
//         // if($feetype_id != null){

//         //     if (is_int($feetype_id) || (is_string($feetype_id) && ctype_digit($feetype_id))) {

//         //         $this->db->where('fee_groups_feetype.feetype_id',(int)$feetype_id);
                
//         //     }else{

//         //         $this->db->where('feetype.type',$feetype_id);
//         //     }
            
//         // }
//         //adding data on 12-9-25
//         if ($feetype_id != null) {
//     if (is_array($feetype_id)) {
//         // Handle multiple selections (IDs or Names both possible)
//         $numeric = array_filter($feetype_id, 'is_numeric');
//         $strings = array_diff($feetype_id, $numeric);

//         if (!empty($numeric)) {
//             $this->db->where_in('fee_groups_feetype.feetype_id', $numeric);
//         }
//         if (!empty($strings)) {
//             $this->db->where_in('feetype.type', $strings);
//         }
//     } else {
//         // Single selection
//         if (is_numeric($feetype_id)) {
//             $this->db->where('fee_groups_feetype.feetype_id', (int)$feetype_id);
//         } else {
//             $this->db->where('feetype.type', $feetype_id);
//         }
//     }
// }
// //end
// //adding data for order-wise replaced line number 588 and added 590 591
//         // $this->db->order_by('student_fees_deposite.id','desc');
// $this->db->order_by('student_fees_deposite.id', 'ASC');
// $this->db->order_by('students.admission_no', 'ASC');
// //end 

//         $query        = $this->db->get();
        
//         $result_value = $query->result();
//         $return_array = array();
        
//         if (!empty($result_value)) {
            
//             $st_date = strtotime($start_date);
//             $ed_date = strtotime($end_date);
            
//             foreach ($result_value as $key => $value) {
                
//                 if ($received_by != null) {

//                     $return = $this->findObjectByCollectId($value, $st_date, $ed_date, $received_by);
                
//                 } else {

//                     $return = $this->findObjectById($value, $st_date, $ed_date);
//                 }
                
//                 if (!empty($return)) {

//                     foreach ($return as $r_key => $r_value) {

//                         $a['id']                     = $value->id;
//                         $a['student_fees_master_id'] = $value->student_fees_master_id;
//                         $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
//                         $a['admission_no']           = $value->admission_no;
//                         $a['firstname']              = $value->firstname;
//                         $a['middlename']             = $value->middlename;
//                         $a['lastname']               = $value->lastname;
//                         $a['father_name']            = $value->father_name;
//                         $a['class_id']               = $value->class_id;
//                         $a['class']                  = $value->class;
//                         $a['section']                = $value->section;
//                         $a['section_id']             = $value->section_id;
//                         $a['student_id']             = $value->student_id;
//                         $a['name']                   = $value->name;
//                         $a['type']                   = $value->type;
//                         $a['code']                   = $value->code;
//                         $a['student_session_id']     = $value->student_session_id;
//                         $a['amount']                 = $r_value->amount;
//                         $a['date']                   = $r_value->date;
//                         $a['amount_discount']        = $r_value->amount_discount;
//                         $a['amount_fine']            = $r_value->amount_fine;
//                         $a['description']            = $r_value->description;
//                         $a['payment_mode']           = $r_value->payment_mode;
//                         $a['inv_no']                 = $r_value->inv_no;
//                         $a['received_by']            = $r_value->received_by;
//                         if (isset($r_value->received_by)) {

//                             $a['received_by']     = $r_value->received_by;
//                             $a['received_byname'] = $this->staff_model->get_StaffNameById($r_value->received_by);
//                         } else {

//                             $a['received_by']     = '';
//                             $a['received_byname'] = array('name' => '', 'employee_id' => '', 'id' => '');
//                         }
//                              $return_array[] = $a;
                           

                       
//                     }
//                 }
//             }
//         }

//         return $return_array;
//     }

    public function getFeeBetweenDate($start_date, $end_date)
    {
        $this->db->select('`student_fees_deposite`.*,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->order_by('student_fees_deposite.id');
        $query        = $this->db->get();
        $result_value = $query->result();
        $return_array = array();
        if (!empty($result_value)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            foreach ($result_value as $key => $value) {
                $return = $this->findObjectById($value, $st_date, $ed_date);
                if (!empty($return)) {
                    foreach ($return as $r_key => $r_value) {
                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['firstname']              = $value->firstname;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['inv_no']                 = $r_value->inv_no;

                        $return_array[] = $a;
                    }
                }
            }
        }

        return $return_array;
    }

    public function getDepositAmountBetweenDate($start_date, $end_date)
    {

        $this->db->select('*')->from('student_fees_deposite');
        $this->db->order_by('student_fees_deposite.id');
        $query        = $this->db->get();
        $result_value = $query->result();
        $return_array = array();
        if (!empty($result_value)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            foreach ($result_value as $key => $value) {
                $return = $this->findObjectById($value, $st_date, $ed_date);

                if (!empty($return)) {
                    foreach ($return as $r_key => $r_value) {
                        $a                    = array();
                        $a['amount']          = $r_value->amount;
                        $a['date']            = $r_value->date;
                        $a['amount_discount'] = $r_value->amount_discount;
                        $a['amount_fine']     = $r_value->amount_fine;
                        $a['description']     = $r_value->description;
                        $a['payment_mode']    = $r_value->payment_mode;
                        $a['inv_no']          = $r_value->inv_no;
                        $return_array[]       = $a;
                    }
                }
            }
        }

        return $return_array;
    }

    public function findObjectAmount($array, $st_date, $ed_date)
    {

        $ar     = json_decode($array->amount_detail);
        $array  = array();
        $amount = 0;
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                if ($row_value->date == $find) {

                    $array[] = $row_value;
                }
            }
        }
        return $array;
    }

    public function findObjectById($array, $st_date, $ed_date)
    {

        $ar = json_decode($array->amount_detail);

        $array = array();
        
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            
            $find = date('Y-m-d', $i);
            
            foreach ($ar as $row_key => $row_value) {
                
                if (date('Y-m-d',strtotime($row_value->date)) == date('Y-m-d',strtotime($find))) {
                    
                    $array[] = $row_value;
                }
            }
        }

        return $array;
    }

    public function findObjectByCollectId($array, $st_date, $ed_date, $receivedBy)
    {

        $ar = json_decode($array->amount_detail);

        $array = array();
        
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            
            $find = date('Y-m-d', $i);
            
            foreach ($ar as $row_key => $row_value) {
                
                if (isset($row_value->received_by)) {
                    
                    if (date('Y-m-d',strtotime($row_value->date)) == date('Y-m-d',strtotime($find)) && $row_value->received_by == $receivedBy) {
                        
                        $array[] = $row_value;
                    }
                }
            }
        }

        return $array;
    }

   public function getFeeByInvoice($invoice_id, $sub_invoice_id)
    {
        $this->db->select('`student_fees_deposite`.*,students.id as std_id,students.firstname,students.middlename,students.lastname,students.admission_no,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`id` as fee_group_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->where('student_fees_deposite.id', $invoice_id);
        $this->db->like('student_fees_deposite.amount_detail', '"inv_no":'.$sub_invoice_id);
        $q = $this->db->get();

        if ($q->num_rows() > 0) {
            $result = $q->row();
            return $result;
        /*
            $res    = json_decode($result->amount_detail);
            $a      = (array) $res;

            foreach ($a as $key => $value) {
                if ($key == $sub_invoice_id) {

                    return $result;
                }
            }
            */
        }

        return false;
    }
       public function getFeeByInvoiceid($invoice_id)
    {
        $this->db->select('`student_fees_deposite`.*,students.id as std_id,students.firstname,students.middlename,students.lastname,students.admission_no,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->like('student_fees_deposite.amount_detail', '"inv_no":'.$invoice_id);
        $q = $this->db->get();

/*
        if ($q->num_rows() > 0) {
            $result = $q->row();
            return $result;
            $res    = json_decode($result->amount_detail);
            
        }
*/
        if ($q->num_rows() > 0) {
            
            foreach ($q->result() as $row){
                $result[] = $row;
            }
            return $result;
        }
        return false;
    }
   

    public function studentDeposit($data)
    {
        $sql = "SELECT fee_groups.is_system,student_fees_master.amount as `student_fees_master_amount`, fee_groups.name as `fee_group_name`,feetype.code as `fee_type_code`,fee_groups_feetype.amount,fee_groups_feetype.fine_percentage,fee_groups_feetype.fine_amount,fee_groups_feetype.due_date,IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` from student_fees_master
               INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id
              INNER JOIN fee_groups_feetype on fee_groups_feetype.fee_groups_id=fee_session_groups.fee_groups_id
              INNER JOIN fee_groups on fee_groups_feetype.fee_groups_id=fee_groups.id
              INNER JOIN feetype on fee_groups_feetype.feetype_id=feetype.id
         LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.id =" . $data['student_fees_master_id'] . " and fee_groups_feetype.id =" . $data['fee_groups_feetype_id'];
        $query = $this->db->query($sql);

        return $query->row();
    }

    public function getPreviousStudentFees($student_session_id)
    {
        $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query  = $this->db->query($sql);
        $result = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {
                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }

        return $result;
    }

    public function fee_deposit($data, $send_to, $student_fees_discount_id = null){
        
        $this->db->where('student_fees_master_id', $data['student_fees_master_id']);
        $this->db->where('fee_groups_feetype_id', $data['fee_groups_feetype_id']);
        $q = $this->db->get('student_fees_deposite');
        
        if ($q->num_rows() > 0) {
            
            $desc = $data['amount_detail']['description'];
            $this->db->trans_start(); // Query will be rolled back
            $row = $q->row();
            $a = json_decode($row->amount_detail, true);
            
            $datasss = array(
                                'student_fees_master_id' => $data['student_fees_master_id'],
                                'fee_groups_feetype_id'  => $data['fee_groups_feetype_id'],
                                'session'                => $this->current_session,
                            );

            $this->db->insert('student_fee_deposit_entry', $datasss);
            
            $inv_no = $this->db->insert_id();
            // student_fee_deposit_entry
            
            $recieptNums[1] = $inv_no;
            $inv_no_ids['student_fee_deposit_entry_id'] = json_encode($recieptNums);
            
            $this->db->insert('fee_receipt_no', $inv_no_ids);
            $recipt_no = $this->db->insert_id();
            //fee_receipt_no
            
            $data['amount_detail']['inv_no']   = $recipt_no;  
            $a[$recipt_no]                     = $data['amount_detail'];

            $amount = is_array($data['amount_detail'])
    ? ($data['amount_detail']['amount'] ?? 0)
    : 0;

            $data['amount_detail']             = json_encode($a);

            $this->db->where('id', $row->id);
            $this->db->update('student_fees_deposite', $data);
            // student_fees_deposite

            if ($student_fees_discount_id != null) {
                
                $this->db->where('id', $student_fees_discount_id);
                $this->db->update('student_fees_discounts', array('status' => 'applied', 'description' => $desc, 'payment_id' => $row->id . "//" . $inv_no));
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === false) {
                
                $this->db->trans_rollback();
                return false;

            } else {
                
                $this->db->trans_commit();
//added on 14/03/26
                $studentName = $this->getStudentNameByMaster($data['student_fees_master_id']);

                $message = "FEE DEPOSIT UPDATED | Student: ".$studentName.
                " | FeeMasterID: ".$data['student_fees_master_id'].
                " | FeeType: ".$data['fee_groups_feetype_id'].
                " | Amount: ".$amount.
                " | Receipt: ".$recipt_no;

                $this->log($message, $row->id, "Update");
//end
                return json_encode(array('invoice_id' => $row->id, 'sub_invoice_id' => $inv_no));
            }
        
        } else {

            $this->db->trans_start(); // Query will be rolled back
            $datasss['student_fees_master_id'] = $data['student_fees_master_id'];
            $datasss['fee_groups_feetype_id']  = $data['fee_groups_feetype_id'];
            $datasss['session']                = $this->current_session;
            
            $this->db->insert('student_fee_deposit_entry', $datasss);
            $inv_no = $this->db->insert_id();

            
            $recieptNums[1] = $inv_no;
            $inv_no_ids['student_fee_deposit_entry_id'] = json_encode($recieptNums);
            $this->db->insert('fee_receipt_no', $inv_no_ids);
            $recipt_no = $this->db->insert_id();

                        
            $data['amount_detail']['inv_no'] = $recipt_no;  //1;
            $amount = is_array($data['amount_detail'])
    ? ($data['amount_detail']['amount'] ?? 0)
    : 0;
             
            $desc                            = $data['amount_detail']['description'];
            $data['amount_detail']           = json_encode(array('1' => $data['amount_detail']));
            $this->db->insert('student_fees_deposite', $data);
            $inserted_id = $this->db->insert_id();
            
            if ($student_fees_discount_id != null) {
                
                $this->db->where('id', $student_fees_discount_id);
                $this->db->update('student_fees_discounts', array('status' => 'applied', 'description' => $desc, 'payment_id' => $inserted_id . "//" . "1"));
            }

            $this->db->trans_complete(); # Completing transaction

            if ($this->db->trans_status() === false) {

                $this->db->trans_rollback();
                return false;
            
            } else {
                
                $this->db->trans_commit();
//added on 14/03/26
                $studentName = $this->getStudentNameByMaster($data['student_fees_master_id']);

                $message = "FEE DEPOSIT CREATED | Student: ".$studentName.
                        " | FeeMasterID: ".$data['student_fees_master_id'].
                        " | FeeType: ".$data['fee_groups_feetype_id'].
                        " | Amount: ".$amount.
                        " | Receipt: ".$recipt_no;

                $this->log($message, $inserted_id, "Insert");
//end
                return json_encode(array('invoice_id' => $inserted_id, 'sub_invoice_id' => 1));
            }
        }
    }

    public function eazypay_fee_deposit($db2 = null, $data, $send_to, $student_fees_discount_id = null){
        
        $db2->where('student_fees_master_id', $data['student_fees_master_id']);
        $db2->where('fee_groups_feetype_id', $data['fee_groups_feetype_id']);
        $q = $db2->get('student_fees_deposite');
        
        if ($q->num_rows() > 0) {
            
            $desc = $data['amount_detail']['description'];
            $db2->trans_start(); // Query will be rolled back
            $row = $q->row();
            $a = json_decode($row->amount_detail, true);
            
            $datasss = array(
                                'student_fees_master_id' => $data['student_fees_master_id'],
                                'fee_groups_feetype_id'  => $data['fee_groups_feetype_id'],
                                'session'                => $this->current_session,
                            );

            $db2->insert('student_fee_deposit_entry', $datasss);
            
            $inv_no = $db2->insert_id();
            // student_fee_deposit_entry
            
            $recieptNums[1] = $inv_no;
            $inv_no_ids['student_fee_deposit_entry_id'] = json_encode($recieptNums);
            
            $db2->insert('fee_receipt_no', $inv_no_ids);
            $recipt_no = $db2->insert_id();
            //fee_receipt_no
            
            $data['amount_detail']['inv_no']   = $recipt_no;  
            $a[$recipt_no]                     = $data['amount_detail'];
            $data['amount_detail']             = json_encode($a);

            $db2->where('id', $row->id);
            $db2->update('student_fees_deposite', $data);
            // student_fees_deposite

            if ($student_fees_discount_id != null) {
                
                $db2->where('id', $student_fees_discount_id);
                $db2->update('student_fees_discounts', array('status' => 'applied', 'description' => $desc, 'payment_id' => $row->id . "//" . $inv_no));
            }

            $db2->trans_complete();

            if ($db2->trans_status() === false) {
                
                $db2->trans_rollback();
                return false;

            } else {
                
                $db2->trans_commit();
                return json_encode(array('invoice_id' => $row->id, 'sub_invoice_id' => $inv_no));
            }
        
        } else {

            $db2->trans_start(); // Query will be rolled back
            $datasss['student_fees_master_id'] = $data['student_fees_master_id'];
            $datasss['fee_groups_feetype_id']  = $data['fee_groups_feetype_id'];
            $datasss['session']                = $this->current_session;
            
            $db2->insert('student_fee_deposit_entry', $datasss);
            $inv_no = $db2->insert_id();

            
            $recieptNums[1] = $inv_no;
            $inv_no_ids['student_fee_deposit_entry_id'] = json_encode($recieptNums);
            $db2->insert('fee_receipt_no', $inv_no_ids);
            $recipt_no = $db2->insert_id();

                        
            $data['amount_detail']['inv_no'] = $recipt_no;  //1;
             
            $desc                            = $data['amount_detail']['description'];
            $data['amount_detail']           = json_encode(array('1' => $data['amount_detail']));
            $db2->insert('student_fees_deposite', $data);
            $inserted_id = $db2->insert_id();
            
            if ($student_fees_discount_id != null) {
                
                $db2->where('id', $student_fees_discount_id);
                $db2->update('student_fees_discounts', array('status' => 'applied', 'description' => $desc, 'payment_id' => $inserted_id . "//" . "1"));
            }

            $this->db->trans_complete(); # Completing transaction

            if ($db2->trans_status() === false) {

                $db2->trans_rollback();
                return false;
            
            } else {
                
                $this->db->trans_commit();
                return json_encode(array('invoice_id' => $inserted_id, 'sub_invoice_id' => 1));
            }
        }
    }

    public function fee_deposit_collections($data){


        if (!empty($data)) {
            
            $collected_fees = array();
            $i = 1;

            foreach ($data as $d_key => $d_value) {

                $this->db->where('student_fees_master_id', $data[$d_key]['student_fees_master_id']);
                $this->db->where('fee_groups_feetype_id', $data[$d_key]['fee_groups_feetype_id']);
                
                $q = $this->db->get('student_fees_deposite');

                if ($q->num_rows() > 0) {

                    $desc = $data[$d_key]['amount_detail']['description'];
                    $row  = $q->row();
                    $a    = json_decode($row->amount_detail, true);

                    $insertData = array(
                                    'student_fees_master_id' => $data[$d_key]['student_fees_master_id'],
                                    'fee_groups_feetype_id'  => $data[$d_key]['fee_groups_feetype_id'],
                                    'session'                => $this->current_session,
                                );
                    
                    $this->db->insert('student_fee_deposit_entry', $insertData);
                    $inv_no = $this->db->insert_id();

                    if($i == 1){

                        $recieptNums[$i] = $inv_no;

                        $inv_no_ids['student_fee_deposit_entry_id'] = json_encode($recieptNums);
                        
                        $this->db->insert('fee_receipt_no', $inv_no_ids);
                        
                        $recipt_no = $this->db->insert_id();
                    
                    }elseif($i > 1){
                        
                        $this->db->where('id', $recipt_no);
                        $q = $this->db->get('fee_receipt_no');
                        $row = $q->row();
                        
                        $recieptNums = json_decode($row->student_fee_deposit_entry_id, true);
                        $recieptNums[$i] = $inv_no;
                        
                        $this->db->where('id', $recipt_no);
                        $this->db->update('fee_receipt_no', array('student_fee_deposit_entry_id' => json_encode($recieptNums)));
                    }

                    $data[$d_key]['amount_detail']['inv_no'] = $recipt_no;
                    $a[$recipt_no]                           = $data[$d_key]['amount_detail'];
                    $data[$d_key]['amount_detail']           = json_encode($a);

                    $this->db->where('id', $row->id);
                    $this->db->update('student_fees_deposite', $data[$d_key]);
                    
                    $collected_fees[] = array('invoice_id' => $row->id, 'sub_invoice_id' => $inv_no, 'recipt_no' => $recipt_no);
                
                } else {
                    
                    $datasss = array(
                                    'student_fees_master_id' => $data[$d_key]['student_fees_master_id'],
                                    'fee_groups_feetype_id'  => $data[$d_key]['fee_groups_feetype_id'],
                                    'session'                => $this->current_session,
                                );
            
                    $this->db->insert('student_fee_deposit_entry', $datasss);
                    
                    $inv_no = $this->db->insert_id();
                    
                    if($i == 1){

                        $recieptNums[$i] = $inv_no;
                        $inv_no_ids['student_fee_deposit_entry_id'] = json_encode($recieptNums);
                        
                        $this->db->insert('fee_receipt_no', $inv_no_ids);
                        $recipt_no = $this->db->insert_id();
                    
                    }elseif($i > 1){
                        
                        $this->db->where('id', $recipt_no);
                        $q = $this->db->get('fee_receipt_no');
                        $row = $q->row();
                        
                        $recieptNums = json_decode($row->student_fee_deposit_entry_id, true);
                        $recieptNums[$i] = $inv_no;
                        
                        $this->db->where('id', $recipt_no);
                        $this->db->update('fee_receipt_no', array('student_fee_deposit_entry_id' => json_encode($recieptNums)));
                    }
                    
                    $data[$d_key]['amount_detail']['inv_no'] = $recipt_no;
                    $desc                                    = $data[$d_key]['amount_detail']['description'];
                    $data[$d_key]['amount_detail']           = json_encode(array('1' => $data[$d_key]['amount_detail']));
                    
                    $this->db->insert('student_fees_deposite', $data[$d_key]);
                    
                    $inserted_id      = $this->db->insert_id();
                    $collected_fees[] = array('invoice_id' => $inserted_id, 'sub_invoice_id' => 1,'recipt_no' => $recipt_no);
                
                }

                $i++;
//added on 14/03/26
                $studentName = $this->getStudentNameByMaster($d_value['student_fees_master_id']);
                $message = "FEE COLLECTION | Student: ".$studentName.
               " | FeeMasterID: ".$d_value['student_fees_master_id'].
               " | FeeType: ".$d_value['fee_groups_feetype_id'].
               " | Amount: ".$d_value['amount_detail']['amount'].
               " | Receipt: ".$recipt_no;

                $this->log($message, $student_fees_deposite_id ?? $inserted_id, $student_fees_deposite_id ? "Update" : "Insert");
                //end
            }
            
            return json_encode($collected_fees);
        }

    }

    public function findOnlineObjectById($jsonData, $st_date, $ed_date){
        
        $ar = json_decode($jsonData->amount_detail);
       
        $mode  = array('Cheque', 'Cash', 'DD');
        
        $array = array();
        
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            
            $find = date('Y-m-d', $i);
            
            foreach ($ar as $row_key => $row_value) {

                if (date('Y-m-d',strtotime($row_value->date)) == $find) {
                    
                    if (in_array($row_value->payment_mode, $mode, true)) {
                        
                        $array[] = $row_value;
                    }
                }
            }
        }
        
        return $array;
    }

    public function getOnlineFeeCollectionReport($start_date, $end_date)
    {

        $this->db->select('`student_fees_deposite`.*,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees_deposite.id');

        $query        = $this->db->get();
        $result_value = $query->result();

        $return_array = array();
        
        if (!empty($result_value)) {
            
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            
            foreach ($result_value as $key => $value) {

                $return = $this->findOnlineObjectById($value, $st_date, $ed_date);
                
                if (!empty($return)) {

                    foreach ($return as $r_key => $r_value) {
                        
                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['firstname']              = $value->firstname;
                        $a['middlename']             = $value->middlename;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['inv_no']                 = $r_value->inv_no;
                        $a['received_by']            = $r_value->received_by;
                        $a['received_byname']        = $this->staff_model->get_StaffNameById($r_value->received_by);
                        $return_array[]              = $a;
                    }
                }
            }
        }

        return $return_array;
    }

    public function getFeesAwaiting($start_date, $end_date)
    {
        $sql    = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id,student_fees_deposite.amount_detail,students.firstname,students.middlename,students.is_active FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id INNER JOIN student_session on student_session.id=student_fees_master.student_session_id INNER JOIN students on students.id=student_session.student_id inner join fee_groups on fee_groups.id=fee_session_groups.fee_groups_id INNER JOIN fee_groups_feetype on fee_groups.id=fee_groups_feetype.fee_groups_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_session.session_id='" . $this->current_session . "' and  fee_session_groups.session_id='" . $this->current_session . "' and fee_groups_feetype.due_date BETWEEN '" . $start_date . "' and '" . $end_date . "' and students.is_active='yes' order by fee_groups_feetype.due_date asc";
        $query  = $this->db->query($sql);
        $result = $query->result();

        return $result;
    }
    
    //ADDING DATA FOR DATE WISE COLLECTION 14-10-2025



public function getFeeCollectionReport_date()
{
    // Get current month and year
    $current_month = date('m');
    $current_year = date('Y');

    $this->db->select('*,feetype.type,fee_groups_feetype.amount as total_amount')
        ->from('student_fees_deposite')
        ->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id')
        ->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id')
        ->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id')
        ->join('student_fees_master', 'student_fees_master.id = student_fees_deposite.student_fees_master_id')
        ->join('student_session', 'student_session.id = student_fees_master.student_session_id', 'left')
        ->join('classes', 'classes.id = student_session.class_id')
        ->join('sections', 'sections.id = student_session.section_id')
        ->join('students', 'students.id = student_session.student_id')
        ->where('fee_groups_feetype.session_id', $this->current_session)
        ->where('MONTH(student_fees_deposite.created_at)', $current_month)
        ->where('YEAR(student_fees_deposite.created_at)', $current_year)
        ->order_by('student_fees_deposite.id');

    $query = $this->db->get();
    $result_value = $query->result();

    $return_array = array('category' => array());

    if (!empty($result_value)) {
        foreach ($result_value as $results) {
            $amounts = json_decode($results->amount_detail);

            if (!empty($amounts)) {
                foreach ($amounts as $amount) {
                    if (empty($amount->date) || strtotime($amount->date) === false) {
                        continue;
                    }

                    // Standardize date to Y-m-d
                    $date = strtotime(date('Y-m-d', strtotime($amount->date)));

                    // Initialize date and payment mode entry if not exists
                    if (!isset($return_array[$date])) {
                        $return_array[$date] = array();
                    }
                    if (!isset($return_array[$date][$amount->payment_mode])) {
                        $return_array[$date][$amount->payment_mode] = array(
                            'transport' => 0,
                            'hostel' => 0,
                            'fine' => 0,
                            'discount' => 0
                        );
                    }

                    // Handle fee types
                    if ($results->transport == 1) {
                        // Transport fees
                        $return_array[$date][$amount->payment_mode]['transport'] += $amount->amount;
                        $return_array[$date][$amount->payment_mode]['fine'] += $amount->amount_fine;
                        $return_array[$date][$amount->payment_mode]['discount'] += $amount->amount_discount;
                    } elseif ($results->transport == 2) {
                        // Hostel fees
                        $return_array[$date][$amount->payment_mode]['hostel'] += $amount->amount;
                        $return_array[$date][$amount->payment_mode]['fine'] += $amount->amount_fine;
                        $return_array[$date][$amount->payment_mode]['discount'] += $amount->amount_discount;
                    } else {
                        // Normal fees
                        $fee_type = $results->type;
                        $return_array['category'][$fee_type] = $fee_type;
                        if (!isset($return_array[$date][$amount->payment_mode][$fee_type])) {
                            $return_array[$date][$amount->payment_mode][$fee_type] = 0;
                        }
                        $return_array[$date][$amount->payment_mode][$fee_type] += $amount->amount;
                        $return_array[$date][$amount->payment_mode]['fine'] += $amount->amount_fine;
                        $return_array[$date][$amount->payment_mode]['discount'] += $amount->amount_discount;
                    }
                }
            }
        }
    }

    // Sort categories and dates
    $return_array['category'] = array_values($return_array['category']);
    ksort($return_array);

    return $return_array;
}



//END
//added on 14-03-26

    private function getStudentNameByMaster($student_fees_master_id)
{
    $this->db->select("CONCAT_WS(' ', s.firstname, s.lastname) as name");
    $this->db->from('student_fees_master sfm');
    $this->db->join('student_session ss', 'ss.id = sfm.student_session_id');
    $this->db->join('students s', 's.id = ss.student_id');
    $this->db->where('sfm.id', $student_fees_master_id);

    $row = $this->db->get()->row();

    return $row->name ?? 'Unknown Student';
}

//end

//added on 30/03/26
public function getStudentTransportFee($student_session_id) {
    $sql = "SELECT student_fees_master.*, fee_groups.name, fee_groups_feetype.transport 
            FROM student_fees_master 
            INNER JOIN fee_session_groups ON fee_session_groups.id = student_fees_master.fee_session_group_id 
            INNER JOIN fee_groups ON fee_groups.id = fee_session_groups.fee_groups_id 
            INNER JOIN fee_groups_feetype ON fee_groups_feetype.fee_session_group_id = fee_session_groups.id
            WHERE student_session_id = " . $student_session_id . " 
            ORDER BY student_fees_master.id";
    
    $query = $this->db->query($sql);
    return $query->result();
}
//end
       
}



<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Studentfee_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->current_date = $this->setting_model->getDateYmd();
    }

    public function getStudentFeesArray($ids = null, $student_session_id) {
        $query = "SELECT feemasters.id as feemastersid, feemasters.amount as amount,IFNULL(student_fees.id, 'xxx') as invoiceno,IFNULL(student_fees.payment_mode, 'xxx') as payment_mode,IFNULL(student_fees.amount_discount, 'xxx') as discount,IFNULL(student_fees.amount_fine, 'xxx') as fine, IFNULL(student_fees.date, 'xxx') as date,feetype.type ,feecategory.category FROM feemasters LEFT JOIN (select student_fees.id,student_fees.payment_mode,student_fees.feemaster_id,student_fees.amount_fine,student_fees.amount_discount,student_fees.date,student_fees.student_session_id from student_fees , student_session where student_fees.student_session_id=student_session.id and student_session.id=" . $this->db->escape($student_session_id) . ") as student_fees ON student_fees.feemaster_id=feemasters.id LEFT JOIN feetype ON feemasters.feetype_id = feetype.id LEFT JOIN feecategory ON feetype.feecategory_id = feecategory.id where feemasters.id IN (" . $ids . ")";

        $query = $this->db->query($query);
        return $query->result_array();
    }

    public function get_student_total_fee($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id, $student_id = null){

        $student_due_fee = $this->studentfee_model->getDueStudentFees($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id);

            if (!empty($student_due_fee)) {
                
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {

                    $student_due_fees= $this->studentfeemaster_model->getStudentFees($student_due_fee_value['student_session_id']);

                    $total_amount = 0; // Initialize total_amount here

                    /* due fee */

                    foreach ($student_due_fees as $key => $fee) {

                        foreach ($fee->fees as $fee_key => $fee_value) {

                            $total_amount = $total_amount + $fee_value->amount;
                        }

                    }

                    /* due fee */

                    //$amt_due = $student_due_fee_value[$student_due_fee_key]['amount'];
                    $total_amount = $student_due_fee_value[$student_due_fee_key]['amount'];

                    $student_due_fee[$student_due_fee_key]['amount_discount'] = 0;
                    $student_due_fee[$student_due_fee_key]['amount_fine']     = 0;
                    $a = json_decode($student_due_fee_value['amount_detail']);

                    $total_due_amount = array('total_due_amount' => $total_amount);
                    array_push($total_due_amount,$student_due_fee[$student_due_fee_key]);
                   
                    if (!empty($a)) {
                        
                        $amount          = 0;
                        $amount_discount = 0;
                        $amount_fine     = 0;

                        foreach ($a as $a_key => $a_value) {
                            
                            $amount          = $amount + $a_value->amount;
                            $amount_discount = $amount_discount + $a_value->amount_discount;
                            $amount_fine     = $amount_fine + $a_value->amount_fine;
                        }
                        
                        if ($total_amount <= $amount) {

                            unset($student_due_fee[$student_due_fee_key]);
                        
                        } else {

                            $student_due_fee[$student_due_fee_key]['amount']          = $total_amount;
                            $student_due_fee[$student_due_fee_key]['amount_detail']   = $amount;
                            $student_due_fee[$student_due_fee_key]['amount_discount'] = $amount_discount;
                            $student_due_fee[$student_due_fee_key]['amount_fine']     = $amount_fine;
                        }
                    }
                }

            }

        $data['student_due_fee'] = $student_due_fee;

        return $data['student_due_fee'];
    }

    public function getCollectBy() {       
        return $this->db->select('id,name,surname')->from('staff')->get()->result_array();
       
    }

    public function getTotalCollectionBydate($date) {
        $sql = "SELECT sum(amount) as `amount`, SUM(amount_discount) as `amount_discount` ,SUM(amount_fine) as `amount_fine` FROM `student_fees` where date=" . $this->db->escape($date);
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function getStudentFees($id = null) {
        $this->db->select('feecategory.category,student_fees.id as `invoiceno`,student_fees.date,student_fees.id,student_fees.amount,student_fees.amount_discount,student_fees.amount_fine,student_fees.created_at,feetype.type')->from('student_fees');
        $this->db->join('student_session', 'student_session.id = student_fees.student_session_id');
        $this->db->join('feemasters', 'feemasters.id = student_fees.feemaster_id');
        $this->db->join('feetype', 'feetype.id = feemasters.feetype_id');
        $this->db->join('feecategory', 'feetype.feecategory_id = feecategory.id');
        $this->db->where('student_session.student_id', $id);
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees.id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getFeeByInvoice($id = null) {
        $this->db->select('feecategory.category,student_fees.date,student_fees.payment_mode,student_fees.id as `student_fee_id`,student_fees.amount,student_fees.amount_discount,student_fees.amount_fine,student_fees.created_at,classes.class,sections.section,feetype.type,students.id,students.admission_no , students.roll_no,students.admission_date,students.firstname,students.middlename,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,students.dob ,students.current_address,    students.permanent_address,students.category_id,    students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active ,students.created_at ,students.updated_at,students.rte')->from('student_fees');
        $this->db->join('student_session', 'student_session.id = student_fees.student_session_id');
        $this->db->join('feemasters', 'feemasters.id = student_fees.feemaster_id');
        $this->db->join('feetype', 'feetype.id = feemasters.feetype_id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('feecategory', 'feetype.feecategory_id = feecategory.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->where('student_fees.id', $id);
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees.id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getTodayStudentFees() {
        $this->db->select('student_fees.date,student_fees.id,student_fees.amount,student_fees.amount_discount,student_fees.amount_fine,student_fees.created_at,classes.class,sections.section,students.firstname,students.middlename,students.lastname,students.admission_no,students.roll_no,students.dob,students.guardian_name,feetype.type')->from('student_fees');
        $this->db->join('student_session', 'student_session.id = student_fees.student_session_id');
        $this->db->join('feemasters', 'feemasters.id = student_fees.feemaster_id');
        $this->db->join('feetype', 'feetype.id = feemasters.feetype_id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->where('student_fees.date', $this->current_date);
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees.id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function canceltransactions(){
        $this->db->select('cancel_transaction.*,students.firstname,students.lastname,students.father_name,student_session.class_id');
        $this->db->from('cancel_transaction');
        $this->db->join('student_fees_master', 'cancel_transaction.student_fees_master_id = student_fees_master.id');
        $this->db->join('student_session', 'student_fees_master.student_session_id = student_session.id');
        $this->db->join('students', 'student_session.student_id = students.id');
      
        $this->db->where('student_session.session_id',$this->current_session);
        $this->db->order_by('cancel_transaction.id','desc');
        $query = $this->db->get();
        return $query->result_array();




    }

    public function remove($id, $sub_invoice) {
        $this->db->where('id', $id);
        $q = $this->db->get('student_fees_deposite');
        if ($q->num_rows() > 0) {
            $result = $q->row();
            $a = json_decode($result->amount_detail, true);
         //   unset($a[$sub_invoice]);
         foreach($a as $key=>$qw){
            if($qw['inv_no']==$sub_invoice){
                 $array  = array(
                    'student_fees_master_id' => $result->student_fees_master_id ,
                    'receipt_no' => $qw['inv_no'],
                    'dep_date' => $qw['date'],
                    'total_fees' => $qw['amount'],
                    'discount' => $qw['amount_discount'],
                    'reason' => $qw['description'],
                );
                unset($a[$key]);
            }
         }
            if (!empty($a)) {
                $data['amount_detail'] = json_encode($a);
                $this->db->where('id', $id);
                $this->db->update('student_fees_deposite', $data);
            } else {
                $this->db->where('id', $id);
                $this->db->delete('student_fees_deposite');
            }
//added on 21/03/26
            $studentName = $this->getStudentNameByMaster($result->student_fees_master_id );
                $message = "FEE REVERT | Student: ".$studentName.
               " | FEEMASTERID: ".$result->student_fees_master_id .
               " | RECEIPTNO.: ".$sub_invoice;
    
    $this->log($message, $result->student_fees_master_id, "Delete");
    //end
        }

       

        $this->db->insert('cancel_transaction',$array);
    }

    public function add($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('student_fees', $data);
        } else {
            $this->db->insert('student_fees', $data);
            return $this->db->insert_id();
        }
    }

    public function getDueStudentFees($feegroup_id = null, $fee_groups_feetype_id = null, $class_id = null, $section_id = null) {

        $classes=" `students`.`is_active` = 'yes' ";
        
        if($class_id !=0){
            
            //not all classes
            $classes = " `students`.`is_active` = 'yes'  AND  `student_session`.`class_id` = " . $this->db->escape($class_id) . " AND `student_session`.`section_id` = " . $this->db->escape($section_id) . " AND `students`.`is_active` = 'yes'";
        }
        
        $query = "SELECT IFNULL(student_fees_deposite.id, 0) as student_fees_deposite_id, IFNULL(student_fees_deposite.fee_groups_feetype_id, 0) as fee_groups_feetype_id, IFNULL(student_fees_deposite.amount_detail, 0) as amount_detail, student_fees_master.id as `fee_master_id`,fee_groups_feetype.feetype_id ,fee_groups_feetype.amount,fee_groups_feetype.due_date, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`,`students`.`middlename`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, '') as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`rte`, `students`.`gender`
                    FROM `students`
                    JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
                    JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
                    JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
                    LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
                    INNER JOIN student_fees_master on student_fees_master.student_session_id=student_session.id and student_fees_master.fee_session_group_id=" . $this->db->escape($feegroup_id) . "
                    LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=" . $this->db->escape($fee_groups_feetype_id) . "
                     JOIN fee_groups_feetype on fee_groups_feetype.id = " . $this->db->escape($fee_groups_feetype_id) . "
                    WHERE  " . $classes . " ORDER BY `students`.`firstname` asc";
        
        $query = $this->db->query($query);
        return $query->result_array();
    }
    
    public function getStudentdueFee($class_id = null, $section_id = nul)
    {
        
        $classes=" `students`.`is_active` = 'yes' ";
if($class_id !=0){
    //not all classes
    $classes=" `students`.`is_active` = 'yes'  AND  `student_session`.`class_id` = " . $this->db->escape($class_id) . " AND `student_session`.`section_id` = " . $this->db->escape($section_id) . " AND `students`.`is_active` = 'yes'";
}


        $sql    = "SELECT `student_fees_master`.*,fee_groups.name, IFNULL(student_fees_deposite.id, 0) as student_fees_deposite_id, IFNULL(student_fees_deposite.fee_groups_feetype_id, 0) as fee_groups_feetype_id, IFNULL(student_fees_deposite.amount_detail, 0) as amount_detail, student_fees_master.id as `fee_master_id`,fee_groups_feetype.feetype_id ,fee_groups_feetype.amount as amount_paid,fee_groups_feetype.due_date, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`,`students`.`middlename`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, '') as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`rte`, `students`.`gender`
        
        FROM `student_fees_master`
        LEFT JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id
        LEFT JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id
        
                 
        INNER JOIN student_session on student_fees_master.student_session_id=student_session.id 
        JOIN `students` ON `student_session`.`student_id` = `students`.`id`
        JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
        JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
        LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
              LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id
               LEFT JOIN fee_groups_feetype on fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id
                    
                    WHERE  " . $classes . " and fee_groups.name='Balance Master'
             
        
       ORDER BY `students`.`id`";
        $query  = $this->db->query($sql);
        $result = $query->result_array();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {
                $fee_session_group_id   = $result_value['fee_session_group_id'];
                $student_fees_master_id = $result_value['id'];
                $result_value['fees']     = $this->studentfeemaster_model->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

                if ($result_value['is_system'] != 0&& count(  $result_value['fees'])>0) {
//echo '<pre>';print_r($result_value);die;
                   $result[$result_key]['fees']=$result_value['fees'] ;
         //  $result[$result_key]['amount'] += $result_value['fees'][0]->amount;
                            }
        }
        }
        return $result;
    }

    public function getDueFeeBystudent($class_id = null, $section_id = null, $student_id = null) {
        $query = "SELECT feemasters.id as feemastersid, feemasters.amount as amount,IFNULL(student_fees.id, 'xxx') as invoiceno,IFNULL(student_fees.amount_discount, 'xxx') as discount,IFNULL(student_fees.amount_fine, 'xxx') as fine,IFNULL(student_fees.payment_mode, 'xxx') as payment_mode,IFNULL(student_fees.date, 'xxx') as date,feetype.type ,feecategory.category,student_fees.description FROM feemasters LEFT JOIN (select student_fees.id,student_fees.feemaster_id,student_fees.payment_mode,student_fees.amount_fine,student_fees.amount_discount,student_fees.date,student_fees.student_session_id,student_fees.description  from student_fees , student_session where student_fees.student_session_id=student_session.id and student_session.student_id=" . $this->db->escape($student_id) . " and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . ") as student_fees ON student_fees.feemaster_id=feemasters.id JOIN feetype ON feemasters.feetype_id = feetype.id JOIN feecategory ON feetype.feecategory_id = feecategory.id  where  feemasters.class_id=" . $this->db->escape($class_id) . " and feemasters.session_id=" . $this->db->escape($this->current_session);
        $query = $this->db->query($query);
        return $query->result_array();
    }

    public function getDueFeeBystudentSection($class_id = null, $section_id = null, $student_session_id = null) {
        $query = "SELECT feemasters.id as feemastersid, feemasters.amount as amount,IFNULL(student_fees.id, 'xxx') as invoiceno,IFNULL(student_fees.amount_discount, 'xxx') as discount,IFNULL(student_fees.amount_fine, 'xxx') as fine, IFNULL(student_fees.date, 'xxx') as date,feetype.type ,feecategory.category FROM feemasters LEFT JOIN (select student_fees.id,student_fees.feemaster_id,student_fees.amount_fine,student_fees.amount_discount,student_fees.date,student_fees.student_session_id from student_fees , student_session where student_fees.student_session_id=student_session.id and student_session.id=" . $this->db->escape($student_session_id) . " ) as student_fees ON student_fees.feemaster_id=feemasters.id LEFT JOIN feetype ON feemasters.feetype_id = feetype.id LEFT JOIN feecategory ON feetype.feecategory_id = feecategory.id  where  feemasters.class_id=" . $this->db->escape($class_id) . " and feemasters.session_id=" . $this->db->escape($this->current_session);
        $query = $this->db->query($query);
        return $query->result_array();
    }

    public function getFeesByClass($class_id = null, $section_id = null, $student_id = null) {
        $query = "SELECT feemasters.id as feemastersid, feemasters.amount as amount,IFNULL(student_fees.id, 'xxx') as invoiceno,IFNULL(student_fees.amount_discount, 'xxx') as discount,IFNULL(student_fees.amount_fine, 'xxx') as fine, IFNULL(student_fees.date, 'xxx') as date,feetype.type ,feecategory.category FROM feemasters LEFT JOIN (select student_fees.id,student_fees.feemaster_id,student_fees.amount_fine,student_fees.amount_discount,student_fees.date,student_fees.student_session_id from student_fees , student_session where student_fees.student_session_id=student_session.id and student_session.student_id=" . $this->db->escape($student_id) . " and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . ") as student_fees ON student_fees.feemaster_id=feemasters.id LEFT JOIN feetype ON feemasters.feetype_id = feetype.id LEFT JOIN feecategory ON feetype.feecategory_id = feecategory.id  where  feemasters.class_id=" . $this->db->escape($class_id) . " and feemasters.session_id=" . $this->db->escape($this->current_session);
        $query = $this->db->query($query);
        return $query->result_array();
    }

    public function getFeeBetweenDate($start_date, $end_date) {

        $this->db->select('student_fees.date,student_fees.id,student_fees.amount,student_fees.amount_discount,student_fees.amount_fine,student_fees.created_at,students.rte,classes.class,sections.section,students.firstname,students.middlename,students.lastname,students.admission_no,students.roll_no,students.dob,students.guardian_name,feetype.type')->from('student_fees');
        $this->db->join('student_session', 'student_session.id = student_fees.student_session_id');
        $this->db->join('feemasters', 'feemasters.id = student_fees.feemaster_id');
        $this->db->join('feetype', 'feetype.id = feemasters.feetype_id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->where('student_fees.date >=', $start_date);
        $this->db->where('student_fees.date <=', $end_date);
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees.id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getStudentTotalFee($class_id, $student_session_id) {
        $query = "SELECT a.totalfee,b.fee_deposit,b.payment_mode  FROM ( SELECT COALESCE(sum(amount),0) as totalfee FROM `feemasters` WHERE session_id =$this->current_session and class_id=" . $this->db->escape($class_id) . ") as a, (select COALESCE(sum(amount),0) as fee_deposit,payment_mode from student_fees WHERE student_session_id =" . $this->db->escape($student_session_id) . ") as b";
        $query = $this->db->query($query);
        return $query->row();
    }


    public function getstudentpaidfees($fee_session_groups_id,$fee_groups_feetype_id){
        
          $q = "SELECT fee_groups_feetype.id as feetype_id,student_fees_master.id as `fee_master_id`,fee_groups_feetype.feetype_id ,fee_groups_feetype.amount,fee_groups_feetype.due_date, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`,`students`.`middlename`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, '') as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`rte`, `students`.`gender`
                    FROM `students`
                    JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
                    JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
                    JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
                    INNER JOIN student_fees_master on student_fees_master.student_session_id=student_session.id and
                    student_fees_master.fee_session_group_id= '$fee_session_groups_id'
                    
                  
                                   
                     JOIN fee_groups_feetype on student_fees_master.fee_session_group_id =fee_groups_feetype.fee_session_group_id
                    LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
                     where  fee_groups_feetype.feetype_id IN ".$fee_groups_feetype_id."
                     GROUP by student_fees_master.student_session_id
                     ORDER BY `students`.`firstname` asc";

            $r = $this->db->query($q);
            return $r->result();
    }


    public function getchallan($fee_session_groups_id,$fee_groups_feetype_id,$student_session){
         $q = "SELECT student_fees_master.id as `fee_master_id`,fee_groups_feetype.feetype_id ,fee_groups_feetype.amount,fee_groups_feetype.due_date, `classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`,`students`.`middlename`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, '') as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`rte`, `students`.`gender`
                    FROM `students`
                    JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
                    JOIN `classes` ON `student_session`.`class_id` = `classes`.`id`
                    JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
                    LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`
                    INNER JOIN student_fees_master on student_fees_master.student_session_id=student_session.id and student_fees_master.fee_session_group_id= '$fee_session_groups_id'
                    
                     JOIN fee_groups_feetype on fee_groups_feetype.feetype_id IN ".$fee_groups_feetype_id." and student_session.id IN ".$student_session."
                     GROUP by student_fees_master.student_session_id
                     ORDER BY `students`.`firstname` asc";
            //echo $q;
            $r = $this->db->query($q);
            return $r->result();
    }

//added on 06/11/25
//     public function getDueAmountByStudent($student_session_id)
// {
//     $total_due = 0;

//     $fee_masters = $this->db->select('id, amount')
//         ->from('student_fees_master')
//         ->where('student_session_id', $student_session_id)
//         ->get()->result();

//     foreach ($fee_masters as $fee) {

//         $deposit = $this->db->select('amount_detail')
//             ->from('student_fees_deposite')
//             ->where('student_fees_master_id', $fee->id)
//             ->get()->result();

//         $paid = 0;
//         foreach ($deposit as $d) {
//             if (!empty($d->amount_detail)) {
//                 $amt = json_decode($d->amount_detail, true);
//                 if (is_array($amt)) {
//                     foreach ($amt as $v) {
//                         $paid += floatval($v['amount']);
//                     }
//                 }
//             }
//         }

//         $balance = floatval($fee->amount) - floatval($paid);

//         if ($balance > 0) {
//             $total_due += $balance;
//         }
//     }

//     return $total_due;
// }

public function getDueAmountByStudent($student_session_id)
{
    $total_due = 0;

    $fee_masters = $this->db->select('id, amount')
        ->from('student_fees_master')
        ->where('student_session_id', $student_session_id)
        ->get()->result();

    foreach ($fee_masters as $fee) {

        $deposit = $this->db->select('amount_detail')
            ->from('student_fees_deposite')
            ->where('student_fees_master_id', $fee->id)
            ->get()->result();

        $paid = 0;
        foreach ($deposit as $d) {
            if (!empty($d->amount_detail)) {
                $amt = json_decode($d->amount_detail, true);
                if (is_array($amt)) {
                    foreach ($amt as $v) {
                        $paid += floatval($v['amount']);
                    }
                }
            }
        }

        $balance = floatval($fee->amount) - floatval($paid);

        if ($balance > 0) {
            $total_due += $balance;
        }
    }

    return $total_due;
}



//end


public function getFeeTypeDetails($student_fees_master_id, $fee_groups_feetype_id) {
    $this->db->select('*');
    $this->db->from('student_fees_deposite');
    $this->db->where('student_fees_master_id', $student_fees_master_id);
    $this->db->where('fee_groups_feetype_id', $fee_groups_feetype_id);
    $query = $this->db->get();
    return $query->row();
}

//end
//added on 21/03/26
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
}

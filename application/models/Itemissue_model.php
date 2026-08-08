<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Itemissue_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    // public function get($id = null) {
    //     $sql = "SELECT item_issue.*,item.name as `item_name`,item.item_category_id,item_category.item_category ,staff.employee_id,staff.name as staff_name,staff.surname,roles.name FROM `item_issue` INNER JOIN item on item.id=item_issue.item_id INNER JOIN item_category on item_category.id=item.item_category_id INNER JOIN staff on staff.id=item_issue.issue_to INNER JOIN staff_roles on staff_roles.staff_id =staff.id INNER JOIN roles on roles.id= staff_roles.role_id";

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

//added on 05/11/25

    public function get($id = null)
{
    $sql = "SELECT 
                ii.*,
                i.name AS item_name,
                ic.item_category,

                -- Staff Info (when issued to staff)
                stf.id AS staff_id,
                stf.name AS staff_name,
                stf.surname AS staff_surname,
                stf.employee_id AS staff_employee_id,
                r.name AS staff_role,

                -- Student Info (when issued to student)
                stu.id AS student_id,
                stu.firstname AS student_firstname,
                stu.lastname AS student_lastname,
                stu.admission_no AS student_admission,
                c.class AS student_class,
                s.section AS student_section

            FROM item_issue ii
            LEFT JOIN item i ON i.id = ii.item_id
            LEFT JOIN item_category ic ON ic.id = i.item_category_id

            -- Join when issued to staff
            LEFT JOIN staff stf ON stf.id = ii.issue_to AND ii.issue_type != 13
            LEFT JOIN staff_roles sr ON sr.staff_id = stf.id
            LEFT JOIN roles r ON r.id = sr.role_id

            -- Join when issued to student
            LEFT JOIN students stu ON stu.id = ii.issue_to AND ii.issue_type = 13
            LEFT JOIN student_session ss ON ss.student_id = stu.id
            LEFT JOIN classes c ON c.id = ss.class_id
            LEFT JOIN sections s ON s.id = ss.section_id

            ORDER BY ii.id DESC";

    if ($id != null) {
        $sql .= " WHERE ii.id = " . (int)$id;
    }

    $query = $this->db->query($sql);
    return $query->result_array();
}

//end



    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('id', $id);
        $this->db->delete('item_issue');
        $message = DELETE_RECORD_CONSTANT . " On item issue id " . $id;
        $action = "Delete";
        $record_id = $id;
        $this->log($message, $record_id, $action);
        //======================Code End==============================
        $this->db->trans_complete(); # Completing transaction
        /* Optional */
        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
            //return $return_value;
        }
    }

    /**
     * This function will take the post data passed from the controller
     * If id is present, then it will do an update
     * else an insert. One function doing both add and edit.
     * @param $data
     */
    public function add($data) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('item_issue', $data);
            $message = UPDATE_RECORD_CONSTANT . " On  item issue id " . $data['id'];
            $action = "Update";
            $record_id = $data['id'];
            $this->log($message, $record_id, $action);
            //======================Code End==============================

            $this->db->trans_complete(); # Completing transaction
            /* Optional */

            if ($this->db->trans_status() === false) {
                # Something went wrong.
                $this->db->trans_rollback();
                return false;
            } else {
                //return $return_value;
            }
        } else {
            $this->db->insert('item_issue', $data);
            $insert_id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On item issue id " . $insert_id;
            $action = "Insert";
            $record_id = $insert_id;
            $this->log($message, $record_id, $action);
            //======================Code End==============================

            $this->db->trans_complete(); # Completing transaction
            /* Optional */

            if ($this->db->trans_status() === false) {
                # Something went wrong.
                $this->db->trans_rollback();
                return false;
            } else {
                //return $return_value;
            }
            return $insert_id;
        }
    }

    // public function get_IssueInventoryReport($start_date, $end_date) {

    //     $condition = " and date_format(item_issue.issue_date,'%Y-%m-%d') between '" . $start_date . "' and '" . $end_date . "'";

    //     $sql = "SELECT item_issue.*,item.name as `item_name`,item.item_category_id,item_category.item_category ,staff.employee_id,staff.name as staff_name,staff.surname,roles.name FROM `item_issue` INNER JOIN item on item.id=item_issue.item_id INNER JOIN item_category on item_category.id=item.item_category_id INNER JOIN staff on staff.id=item_issue.issue_to INNER JOIN staff_roles on staff_roles.staff_id =staff.id INNER JOIN roles on roles.id= staff_roles.role_id where 1 " . $condition;

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

//added on 05/11/25

    public function get_IssueInventoryReport($start_date, $end_date)
{
    $condition = "AND DATE_FORMAT(ii.issue_date, '%Y-%m-%d') BETWEEN '" . $start_date . "' AND '" . $end_date . "'";

    $sql = "
        SELECT 
            ii.*,
            i.name AS item_name,
            ic.item_category,

            -- Staff issued to
            stf.name AS staff_name,
            stf.surname AS staff_surname,
            stf.employee_id AS staff_employee_id,

            -- Student issued to
            stu.firstname AS student_firstname,
            stu.lastname AS student_lastname,
            stu.admission_no AS student_admission,

            -- Issued By
            sb.name AS issue_by_name,
            sb.employee_id AS issue_by_empid

        FROM item_issue ii
        LEFT JOIN item i ON i.id = ii.item_id
        LEFT JOIN item_category ic ON ic.id = i.item_category_id

        -- issue_to (staff or student)
        LEFT JOIN staff stf ON stf.id = ii.issue_to AND ii.issue_type != 13
        LEFT JOIN students stu ON stu.id = ii.issue_to AND ii.issue_type = 13

        -- issue_by (staff)
        LEFT JOIN staff sb ON sb.id = ii.issue_by

        WHERE 1 $condition
        ORDER BY ii.id DESC
    ";

    $query = $this->db->query($sql);
    return $query->result_array();
}

//end

}

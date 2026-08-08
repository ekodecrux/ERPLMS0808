<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class extrafeetype_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function get($id = null) {
        $this->db->select();
        $this->db->from('extrafee_types');
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
            $this->db->where('session_id', $this->current_session);

        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function remove($id) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('id', $id);
        $this->db->delete('extrafee_types');
        $message = DELETE_RECORD_CONSTANT . " On extrafee types id " . $id;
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

    public function add($data) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('extrafee_types', $data);
            $message = UPDATE_RECORD_CONSTANT . " On  extrafee types id " . $data['id'];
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
            $this->db->insert('extrafee_types', $data);
            $insert_id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On extrafee types id " . $insert_id;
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

    public function lists() {
        $this->db->select()->from('extrafee_types');
        $listextrafeetype = $this->db->get();
        return $listextrafeetype->result_array();
    }

//    public function searchAssignFeeByClassSection($class_id = null, $section_id = null)
// {
//     $sql = "SELECT `classes`.`id` AS `class_id`,"
//         . "`student_session`.`id` AS `student_session_id`,"
//         . "`students`.`id`,"
//         . "`classes`.`class`,"
//         . "`sections`.`id` AS `section_id`,"
//         . "`sections`.`section`,"
//         . "`students`.`admission_no`,"
//         . "`students`.`roll_no`,"
//         . "`students`.`admission_date`,"
//         . "`students`.`firstname`,"
//         . "`students`.`middlename`,"
//         . "`students`.`lastname`,"
//         . "`students`.`mobileno`,"
//         . "`students`.`is_active`,"
//         . "`students`.`created_at`,"
//         . "`students`.`updated_at`,"
//         . "`students`.`father_name` "
//         . "FROM `students`
//             JOIN `student_session`
//                 ON `student_session`.`student_id` = `students`.`id`
//             JOIN `classes`
//                 ON `student_session`.`class_id` = `classes`.`id`
//             JOIN `sections`
//                 ON `sections`.`id` = `student_session`.`section_id`
//            WHERE `student_session`.`session_id` = " . $this->db->escape($this->current_session) . "
//              AND `students`.`is_active` = 'yes'";

//     if (!empty($class_id)) {
//         $sql .= " AND `student_session`.`class_id` = " . $this->db->escape($class_id);
//     }

//     if (!empty($section_id)) {
//         $sql .= " AND `student_session`.`section_id` = " . $this->db->escape($section_id);
//     }

//     $sql .= " ORDER BY `students`.`firstname` ASC";

//     $query = $this->db->query($sql);
//     return $query->result_array();
// }

public function searchAssignFeeByClassSection($class_id, $section_id, $extra_fee_type_id)
{
    $session_id = $this->current_session;

    $sql = "
    SELECT
    ss.id AS student_session_id,
    s.id AS student_id,
    s.admission_no,
    s.firstname,
    s.middlename,
    s.lastname,
    s.father_name,
    c.class,
    sec.section,

    fg.id AS fee_group_id,
    fsg.id AS fee_session_group_id,
    ft.id AS feetype_id,
    fgf.id AS fee_groups_feetype_id,
    fgf.amount AS extra_fee_amount,

    GROUP_CONCAT(sfd.amount_detail SEPARATOR '||') AS payment_details

FROM students s
JOIN student_session ss ON ss.student_id = s.id
JOIN classes c ON c.id = ss.class_id
JOIN sections sec ON sec.id = ss.section_id

LEFT JOIN feetype ft
    ON ft.code = CONCAT('Extra Fee ', ?, ' ', ss.id)
   AND ft.session_id = ?

LEFT JOIN fee_groups_feetype fgf
    ON fgf.feetype_id = ft.id
   AND fgf.student_id = s.id
   AND fgf.session_id = ?

LEFT JOIN fee_groups fg
    ON fg.id = fgf.fee_groups_id

LEFT JOIN fee_session_groups fsg
    ON fsg.id = fgf.fee_session_group_id

LEFT JOIN student_fees_deposite sfd
    ON sfd.fee_groups_feetype_id = fgf.id

WHERE ss.session_id = ?
  AND s.is_active = 'yes'
  AND ss.class_id = ?
  AND ss.section_id = ?

GROUP BY ss.id
ORDER BY s.firstname ASC

    ";

     $result = $this->db->query(
        $sql,
        [
            $extra_fee_type_id,
            $session_id,
            $session_id,
            $session_id,
            $class_id,
            $section_id
        ]
    )->result_array();

    /* ===============================
       CALCULATE PAID / DUE AMOUNT
       =============================== */
    foreach ($result as &$row) {

        $paid = 0;

        if (!empty($row['payment_details'])) {

            // payment_details comes from GROUP_CONCAT
            $jsonRows = explode('||', $row['payment_details']);

            foreach ($jsonRows as $json) {
                $details = json_decode($json, true);

                if (is_array($details)) {
                    foreach ($details as $item) {
                        $paid += (float) ($item['amount'] ?? 0);
                    }
                }
            }
        }

        $assigned = (float) ($row['extra_fee_amount'] ?? 0);

        $row['paid_amount'] = $paid;
        $row['due_amount']  = max(0, $assigned - $paid);
        $row['is_paid']     = ($paid > 0);
    }

    return $result;
}



}

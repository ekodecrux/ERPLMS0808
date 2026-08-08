<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Iclock_transaction_model extends MY_Model {

    //protected $table_name = 'iclock_transaction';

    public function __construct()
    {
        parent::__construct();
        $this->load->database('u517617940_vishwavijethas');                                                                  
    }

    public function get($emp_code = null){

        $this->db->select('*');
        $this->db->from('iclock_transaction');
        $this->db->where('emp_code', $emp_code);
        $this->db->where('created', date('Y-m-d'));
        $this->db->where('punch_state', '0');
        $this->db->order_by('punch_time', 'ASC');
        $this->db->limit(1);

        $query = $this->db->get();

        if ($query === false) {
            // Log the error message
            log_message('error', 'Query failed: ' . $this->db->last_query());
            // Return null or handle the error as needed
            return null;
        }

        $result = $query->row_array() ?? null;

        return $result ? $result : null;
         // Return the entire result array
    }

    public function get_punchout_record($emp_code = null){

        $this->db->select('*');
        $this->db->from('iclock_transaction');
        $this->db->where('emp_code', $emp_code);
        $this->db->where('created', date('Y-m-d'));
        $this->db->where('punch_state', '1');
        $this->db->order_by('punch_time', 'ASC');
        $this->db->limit(1);

        $query = $this->db->get();

        $result = $query->row_array();

        return $result ? $result : null; // Return the entire result array
    }


    public function save($data) {
        
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        
        if (isset($data['id'])) {
            
            $this->db->where('id', $data['id']);
            $this->db->update('iclock_transaction', $data);
            $message = UPDATE_RECORD_CONSTANT . " On staff attendance id " . $data['id'];
            $action = "Update";
            $record_id = $data['id'];
            $this->log($message, $record_id, $action);
        
        } else {
            
            $this->db->insert('iclock_transaction', $data);
            $id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On staff attendance id " . $id;
            $action = "Insert";
            $record_id = $id;
            $this->log($message, $record_id, $action);
        }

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

    public function insert_batchs($data) {
        
        $this->db->insert_batch('staff_attendance', $data);
    }

    public function insert_batch($data) {
        
        // Array to hold data to be inserted
        $data_to_insert = [];

        // Iterate through the batch data
        foreach ($data as $record) {

            // Check if the record already exists
            $this->db->from('staff_attendance');
            $this->db->where('staff_id', $record['staff_id']);
            $this->db->where('date', date('Y-m-d'));
            $query = $this->db->get();

            // If the record does not exist, add it to the data to insert
            if ($query->num_rows() == 0) {
                
                $data_to_insert[] = $record;
            }
        }

        if (!empty($data_to_insert)) {
            
            $this->db->insert_batch('staff_attendance', $data_to_insert);
        }
    }


}

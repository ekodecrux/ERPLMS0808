<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Sch_settings_model extends MY_Model {

    public function __construct() {
        
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->current_date = $this->setting_model->getDateYmd();
    }

    public function get_sch_settings($column_name) {
        
        $this->db->select($column_name);
        
        $query = $this->db->get('sch_settings'); // 'sch_settings' is the table name

        if ($query->num_rows() > 0) {
            
            $row = $query->row();
            return $row->$column_name; // Return the value of the specified column

        } else {
            
            return null; // Return null if no matching rows are found
        }
    }

}


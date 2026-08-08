<?php

class Database_model extends MY_model {

    
    function connectDatabaseBySchoolID($school_ID) {

        $this->db->select('*');
        $this->db->from('all_dbs');
        $this->db->where('id', $school_ID);
        $query = $this->db->get();
        return $query->row_array();
    }

}

?>
<?php 

// application/models/Database_config_model.php
class Database_config_model extends CI_Model {
    
    public function getDatabaseConfig() {
        
        $query = $this->db->get('all_dbs');
        return $query->row();
    }
}


?>
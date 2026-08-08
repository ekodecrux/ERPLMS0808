<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Iprestriction_model extends MY_model{


    public function __construct() {
        
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }
    
    // Get all IP restrictions
    public function getAllRestrictions(){

        // Now you can use the model's methods
        try {
            $data = $this->ipRestrictionModel->getAllRestrictions();
            // Process the data as needed
        } catch (\Exception $e) {
            // Handle the exception
            log_message('error', $e->getMessage());
            // Display an error message or redirect as appropriate
        }
        
        $query = $this->db->select('*')
                      ->from('iprestrictions')
                      ->get();

        return $query->result_array();
    }
    
    // Get allowed IPs
    public function getAllowedIps()
    {
        return $this->where('restriction_type', 'ALLOW')->findAll();
    }
    
    // Get denied IPs
    public function getDeniedIps()
    {
        return $this->where('restriction_type', 'DENY')->findAll();
    }
    
    // Add a new IP restriction
    public function addRestriction($data)
    {
        return $this->insert($data);
    }
    
    // Update an existing IP restriction
    public function updateRestriction($id, $data)
    {
        return $this->update($id, $data);
    }
    
    // Delete an IP restriction
    public function deleteRestriction($id)
    {
        return $this->delete($id);
    }
}


<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * 
 */
class Generatecertificate_model extends CI_Model {

    function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function getcertificatebyid($certificate) {
        $this->db->select('*');
        $this->db->from('certificates');
        $this->db->where('id', $certificate);
        $query = $this->db->get();
        return $query->result();
    }

    public function generated_certificate($id){
         $this->db->select('students.*,userresults_log.certi_id,userresults_log.id as gcerti_id,userresults_log.class_id,userresults_log.published_date,categories.category');
        $this->db->from('students');
        $this->db->join('userresults_log','students.id = userresults_log.userid');
        $this->db->join('categories','students.category_id = categories.id');
        $this->db->where('userresults_log.certi_id', $id);
        $query = $this->db->get();
        return $query->result_array();
    }

}

?>
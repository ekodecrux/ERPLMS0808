<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Extrafeetype extends Admin_Controller {

    private $sch_current_session = "";

    function __construct() {
        parent::__construct();
        $this->sch_current_session = $this->setting_model->getCurrentSession();
        $this->load->model('extrafeetype_model');
        $this->sch_setting_detail = $this->setting_model->getSetting();

    }

    public function index() {
        if (!$this->rbac->hasPrivilege('extra_fee_type', 'can_view')) {
            access_denied();
        }
        $extrafeetypelist = $this->extrafeetype_model->get();
        $data['extrafeetypelist'] = $extrafeetypelist;
        $this->session->set_userdata('top_menu', 'Extra Fee');
        $this->session->set_userdata('sub_menu', 'extrafeetype/index');
        $listextrafeetype = $this->extrafeetype_model->lists();
        $data['listextrafeetype'] = $listextrafeetype;
        $ght = $this->customlib->getHostaltype();
        $data['ght'] = $ght;
        $this->load->view('layout/header');
        $this->load->view('admin/extrafeetype/create', $data);
        $this->load->view('layout/footer');
    }

    function create() {
        if (!$this->rbac->hasPrivilege('extra_fee_type', 'can_add')) {
            access_denied();
        }
        $data['title'] = 'Add Extra Fee Type';
        $this->form_validation->set_rules('extrafee_type', 'Extra Fee', 'trim|required|xss_clean');
        $extrafeetypelist = $this->extrafeetype_model->get();
        $data['extrafeetypelist'] = $extrafeetypelist;
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header');
            $this->load->view('admin/extrafeetype/create', $data);
            $this->load->view('layout/footer');
        } else {
            $data = array(
                'name' => $this->input->post('extrafee_type'),
                'description' => $this->input->post('description'),
                'session_id' => $this->sch_current_session,
                
            );
            $this->extrafeetype_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/extrafeetype/index');
        }
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('extra_fee_type', 'can_edit')) {
            access_denied();
        }
        $data['title'] = 'Edit Extra Fee Type';
        $data['id'] = $id;
        $extrafeetype = $this->extrafeetype_model->get($id);
        $data['extrafeetype'] = $this->extrafeetype_model->get($id);
        $extrafeetypelist = $this->extrafeetype_model->get();
        $data['extrafeetypelist'] = $extrafeetypelist;
        $this->form_validation->set_rules('extrafee_type', 'Extra Fee', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header');
            $this->load->view('admin/extrafeetype/edit', $data);
            $this->load->view('layout/footer');
        } else {
            $data = array(
                'id' => $this->input->post('id'),
                'name' => $this->input->post('extrafee_type'),
                'description' => $this->input->post('description'),
                'session_id' => $this->sch_current_session,

            );
            $this->extrafeetype_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/extrafeetype/index');
        }
    }

    function delete($id) {
        if (!$this->rbac->hasPrivilege('extra_fee_type', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
        $this->extrafeetype_model->remove($id);
        redirect('admin/extrafeetype/index');
    }

    public function assign($id) {

        if (!$this->rbac->hasPrivilege('extra_fee_type', 'can_view')) {
            access_denied();
        }
        
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/extrafeetype');
        $data['id'] = $id;
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        // $feegroup_result = $this->feesessiongroup_model->getFeesByGroup($id);
        // $data['feegroupList'] = $feegroup_result;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting'] = $this->sch_setting_detail;


        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');

            $resultlist = $this->extrafeetype_model
    ->searchAssignFeeByClassSection(
        $data['class_id'],
        $data['section_id'],
        $id // extrafeetype_id
    );

$data['resultlist'] = $resultlist;

        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/extrafeetype/assign', $data);
        $this->load->view('layout/footer', $data);
    }

//     public function create_extra_fee()
// {
//     // RBAC
//     if (!$this->rbac->hasPrivilege('routes', 'can_add')) {
//         access_denied();
//     }

//     $extra_fee_type_id = $this->input->post('extra_fee_type_id', true);
//     $student_sessions  = $this->input->post('student_session_id') ?? [];
//     $student_ids       = $this->input->post('student_ids') ?? [];
//     $amounts           = $this->input->post('extra_fee_amount') ?? [];

//     if (empty($extra_fee_type_id) || empty($student_sessions)) {
//         $this->session->set_flashdata('msg',
//             '<div class="alert alert-danger">Invalid request.</div>');
//         redirect($this->agent->referrer());
//     }

//     $session_id = $this->setting_model->getCurrentSession();

//     // Fetch Extra Fee Type
//     $extra_fee = $this->db->where('id', $extra_fee_type_id)
//                           ->get('extrafee_types')
//                           ->row_array();

//     if (!$extra_fee) {
//         $this->session->set_flashdata('msg',
//             '<div class="alert alert-danger">Invalid Extra Fee Type.</div>');
//         redirect($this->agent->referrer());
//     }

//     $this->db->trans_begin();

//     try {

//         foreach ($student_sessions as $student_session_id) {

//             if (!isset($student_ids[$student_session_id])) {
//                 continue;
//             }

//             $student_id = $student_ids[$student_session_id];
//             $amount     = isset($amounts[$student_session_id])
//                             ? floatval($amounts[$student_session_id])
//                             : 0;

//             if ($amount <= 0) {
//                 continue;
//             }

//             // =============================
//             // 1. Fee Group
//             // =============================
//             $fee_group_name = "{$student_session_id} Extra Fee {$extra_fee_type_id}";
//             $description    = "Extra Fee {$extra_fee_type_id}";

//             $fg = $this->db->where('name', $fee_group_name)
//                            ->get('fee_groups')
//                            ->row_array();

//             if (!$fg) {
//                 $this->db->insert('fee_groups', [
//                     'name'        => $fee_group_name,
//                     'description' => $description,
//                     'is_system'   => 0,
//                     'is_active'   => 'no',
//                     'created_at'  => date('Y-m-d H:i:s')
//                 ]);
//                 $fee_group_id = $this->db->insert_id();
//             } else {
//                 $fee_group_id = $fg['id'];
//             }

//             // =============================
//             // 2. Fee Session Group
//             // =============================
//             $fsg = $this->db->where([
//                         'fee_groups_id' => $fee_group_id,
//                         'session_id'    => $session_id
//                     ])
//                     ->get('fee_session_groups')
//                     ->row_array();

//             if (!$fsg) {
//                 $this->db->insert('fee_session_groups', [
//                     'fee_groups_id' => $fee_group_id,
//                     'session_id'    => $session_id
//                 ]);
//                 $fee_session_group_id = $this->db->insert_id();
//             } else {
//                 $fee_session_group_id = $fsg['id'];
//             }

//             // =============================
//             // 3. Student Fees Master
//             // =============================
//             $sfm = $this->db->where([
//                         'student_session_id'   => $student_session_id,
//                         'fee_session_group_id' => $fee_session_group_id
//                     ])
//                     ->get('student_fees_master')
//                     ->row();

//             if (!$sfm) {
//                 $this->db->insert('student_fees_master', [
//                     'student_session_id'   => $student_session_id,
//                     'fee_session_group_id' => $fee_session_group_id
//                 ]);
//             }

//             // =============================
//             // 4. Fee Type
//             // =============================
//             $code = "Extra Fee {$extra_fee_type_id} {$student_session_id}";

//             $ft = $this->db->where('code', $code)
//                            ->get('feetype')
//                            ->row_array();

//             if (!$ft) {
//                 $this->db->insert('feetype', [
//                     'type'        => $extra_fee['name'],
//                     'code'        => $code,
//                     'description' => $description,
//                     'session_id'  => $session_id
//                 ]);
//                 $feetype_id = $this->db->insert_id();
//             } else {
//                 $feetype_id = $ft['id'];
//             }

//             // =============================
//             // 5. Fee Group Fee Type
//             // =============================
//             $this->db->where([
//     'feetype_id'           => $feetype_id,
//     'student_id'           => $student_id,
//     'session_id'           => $session_id
// ]);

// $fgf = $this->db->get('fee_groups_feetype')->row_array();


//             $fgf_data = [
//                 'fee_groups_id'        => $fee_group_id,
//                 'fee_session_group_id' => $fee_session_group_id,
//                 'feetype_id'           => $feetype_id,
//                 'amount'               => $amount,
//                 'due_date'             => date('Y-m-d'),
//                 'session_id'           => $session_id,
//                 'fine_type'            => 'none',
//                 'transport'            => 3,
//                 'fine_percentage'      => 0,
//                 'fine_amount'          => 0,
//                 'student_id'           => $student_id
//             ];

// if ($fgf) {

//     // 🔒 Paid safety check
//     $this->db->select_sum('amount');
//     $this->db->where('fee_groups_feetype_id', $fgf['id']);
//     $paid_amount = (float) ($this->db->get('student_fees_deposite')->row()->amount ?? 0);

//     if ($amount < $paid_amount) {
//         throw new Exception('Fee amount cannot be less than paid amount.');
//     }

//     // ✅ UPDATE (NO DUPLICATE)
//     $this->db->where('id', $fgf['id'])->update('fee_groups_feetype', $fgf_data);

// } else {

//     // ✅ INSERT (ONLY ONCE)
//     $this->db->insert('fee_groups_feetype', $fgf_data);
// }

//         }

//         $this->db->trans_commit();
//         $this->session->set_flashdata('msg',
//             '<div class="alert alert-success">Extra Fee assigned successfully.</div>');

//     } catch (Exception $e) {
//         $this->db->trans_rollback();
//         $this->session->set_flashdata('msg',
//             '<div class="alert alert-danger">'.$e->getMessage().'</div>');
//     }

//     redirect($this->agent->referrer());
// }

public function create_extra_fee()
{
    if (!$this->rbac->hasPrivilege('extra_fee_type', 'can_add')) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Access denied'
        ]);
        exit;
    }

    $extra_fee_type_id = $this->input->post('extra_fee_type_id', true);
    $student_sessions  = $this->input->post('student_session_id') ?? [];
    $student_ids       = $this->input->post('student_ids') ?? [];
    $amounts           = $this->input->post('extra_fee_amount') ?? [];

    if (empty($extra_fee_type_id) || empty($student_sessions)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Invalid request'
        ]);
        exit;
    }

    $session_id = $this->setting_model->getCurrentSession();
    $changed = 0;

    $extra_fee = $this->db->where('id', $extra_fee_type_id)
                          ->get('extrafee_types')
                          ->row_array();

    if (!$extra_fee) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Invalid Extra Fee Type'
        ]);
        exit;
    }

    $this->db->trans_begin();

    try {

        foreach ($student_sessions as $student_session_id) {

            if (empty($student_ids[$student_session_id])) {
                continue;
            }

            $student_id = $student_ids[$student_session_id];
            $amount = isset($amounts[$student_session_id])
                ? (float)$amounts[$student_session_id]
                : 0;

            if ($amount <= 0) continue;

            /* ===== Fee Group ===== */
            $fee_group_name = "{$student_session_id} Extra Fee {$extra_fee_type_id}";

            $fg = $this->db->where('name', $fee_group_name)
                           ->get('fee_groups')
                           ->row_array();

            if (!$fg) {
                $this->db->insert('fee_groups', [
                    'name' => $fee_group_name,
                    'description' => "Extra Fee {$extra_fee_type_id}",
                    'is_system' => 0,
                    'is_active' => 'no',
                    'session_id' => $session_id,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                $fee_group_id = $this->db->insert_id();
            } else {
                $fee_group_id = $fg['id'];
            }

            /* ===== Fee Session Group ===== */
            $fsg = $this->db->where([
                        'fee_groups_id' => $fee_group_id,
                        'session_id' => $session_id
                    ])->get('fee_session_groups')->row_array();

            if (!$fsg) {
                $this->db->insert('fee_session_groups', [
                    'fee_groups_id' => $fee_group_id,
                    'session_id' => $session_id
                ]);
                $fee_session_group_id = $this->db->insert_id();
            } else {
                $fee_session_group_id = $fsg['id'];
            }

             // =============================
            // 3. Student Fees Master
            // =============================
            $sfm = $this->db->where([
                        'student_session_id'   => $student_session_id,
                        'fee_session_group_id' => $fee_session_group_id
                    ])
                    ->get('student_fees_master')
                    ->row();

            if (!$sfm) {
                $this->db->insert('student_fees_master', [
                    'student_session_id'   => $student_session_id,
                    'fee_session_group_id' => $fee_session_group_id
                ]);
            }

            /* ===== Fee Type ===== */
            $code = "Extra Fee {$extra_fee_type_id} {$student_session_id}";

            $ft = $this->db->where('code', $code)
                           ->where('session_id', $session_id)
                           ->get('feetype')
                           ->row_array();

            if (!$ft) {
                $this->db->insert('feetype', [
                    'type' => $extra_fee['name'],
                    'code' => $code,
                    'description' => "Extra Fee {$extra_fee_type_id}",
                    'session_id' => $session_id
                ]);
                $feetype_id = $this->db->insert_id();
            } else {
                $feetype_id = $ft['id'];
            }

            /* ===== Fee Group Fee Type ===== */
            $fgf = $this->db->where([
                        'feetype_id' => $feetype_id,
                        'student_id' => $student_id,
                        'session_id' => $session_id
                    ])->get('fee_groups_feetype')->row_array();

            if ($fgf) {
                // Paid safety
                $paid_amount = $this->getPaidAmountByFGF($fgf['id']);

if ($amount < $paid_amount) {
    throw new Exception(
        'Fee amount cannot be less than already paid amount (' . $paid_amount . ').'
    );
}

                $this->db->where('id', $fgf['id'])
                         ->update('fee_groups_feetype', [
                             'amount' => $amount,
                             'due_date' => date('Y-m-d')
                         ]);

                if ($this->db->affected_rows() > 0) $changed++;

            } else {

                $this->db->insert('fee_groups_feetype', [
                    'fee_groups_id' => $fee_group_id,
                    'fee_session_group_id' => $fee_session_group_id,
                    'feetype_id' => $feetype_id,
                    'amount' => $amount,
                    'session_id' => $session_id,
                    'student_id' => $student_id,
                    'fine_type' => 'none',
                    'transport' => 3
                ]);

                $changed++;
            }
        }

        if ($changed === 0) {
            throw new Exception('No changes were made.');
        }

        $this->db->trans_commit();

        echo json_encode([
            'status'  => 'success',
            'message' => 'Extra Fee saved successfully'
        ]);

    } catch (Exception $e) {
        $this->db->trans_rollback();
        echo json_encode([
            'status'  => 'error',
            'message' => $e->getMessage()
        ]);
    }
    exit;
}

private function getPaidAmountByFGF($fee_groups_feetype_id)
{
    $this->db->select('amount_detail');
    $this->db->where('fee_groups_feetype_id', $fee_groups_feetype_id);
    $query = $this->db->get('student_fees_deposite');

    $paid = 0;

    foreach ($query->result_array() as $row) {
        $details = json_decode($row['amount_detail'], true);

        if (is_array($details)) {
            foreach ($details as $item) {
                $paid += (float)($item['amount'] ?? 0);
            }
        }
    }

    return $paid;
}


}

?>
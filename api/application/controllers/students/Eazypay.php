<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Eazypay extends CI_Controller {

    public $api_config = "";

    function __construct() {
        
        parent::__construct();
        $this->api_config = $this->paymentsetting_model->getActiveMethod();
        $this->setting = $this->setting_model->get();
        $this->load->model('studentfeemaster_model');
        $this->load->model('student_model');
    }


    public function index() {

        $this->load->view('payment/index');
    }

    public function test_db2_connection() {
        $this->db2 = $this->load->database('db2', TRUE);
        $query = $this->db2->query('SELECT 1 as test');
        if ($query) {
            echo "Secondary database connection successful.";
        } else {
            echo "Failed to connect to secondary database.";
        }
    }


    public function callback() {

        //$params = $this->session->userdata('payment_data');


        //try {

            if (!empty($_REQUEST)) {
                
                $res = $_REQUEST;

                //1729514717_109_414_1370_54_1028

                $reference_no = explode('_', $res['ReferenceNo']);

                echo "<pre>";print_r( $reference_no );exit('T');

                $student_id             = $reference_no[1];
                $student_session_id     = $reference_no[2];
                $student_fees_master_id = $reference_no[3];
                $fee_groups_feetype_id  = $reference_no[4];
                $school_id              = $reference_no[5];

                //$this->db2 = $this->load->database('db2', TRUE);

                $student_detail = $this->student_model->get($student_id);

                $json_array = array(
                        'Response_Code'         => $res['Response_Code'],
                        'Unique_Ref_Number'     => $res['Unique_Ref_Number'],
                        'Service_Tax_Amount'    => $res['Service_Tax_Amount'],
                        'Processing_Fee_Amount' => $res['Processing_Fee_Amount'],
                        'Total_Amount'          => $res['Total_Amount'],
                        'Transaction_Amount'    => $res['Transaction_Amount'],
                        'Transaction_Date'      => date('Y-m-d',strtotime( $res['Transaction_Date'] )),
                        'Interchange_Value'     => $res['Interchange_Value'],
                        'TDR'                   => $res['TDR'],
                        'Payment_Mode'          => $res['Payment_Mode'],
                        'SubMerchantId'         => $res['SubMerchantId'],
                        'ReferenceNo'           => $res['ReferenceNo'],
                        'ID'                    => $res['ID'],
                        'RS'                    => $res['RS'],
                        'TPS'                   => $res['TPS'],
                        'mandatory_fields'      => $res['mandatory_fields'],
                        'optional_fields'       => $res['optional_fields'],
                        'RSV'                   => $res['Response_Code'],
                        '_policy'               => $res['_policy'],
                        'visitor'               => $res['visitor']
                    );

                    $json_data = array(
                        'date'            =>  date('Y-m-d', $this->customlib->datetostrtotime(date('d/m/Y'))),
                        'amount'          =>  $res['Total_Amount'], //$res['Total_Amount'],
                        'amount_discount' =>  0,
                        'amount_fine'     =>  $params['fine_amount_balance'],
                        'description'     =>  "Paid though eazypay",
                        'collected_by'    =>  0,
                        'payment_mode'    =>  $res['Payment_Mode'],
                        'accepted'        =>  0,
                        'received_by'     =>  "",
                    );


                    if($res['Response_Code'] == "E000"){

                        $data = array(
                                        'student_fees_master_id' => $student_fees_master_id,
                                        'fee_groups_feetype_id'  => $fee_groups_feetype_id,
                                        'amount_detail'          => $json_data
                                    );

                        $payment_detail = array(
                                            'admission_id'   => $student_detail->admission_no,
                                            'paid_amount'    => $res['Total_Amount'],
                                            'payment_mode'   => 'online',
                                            'payment_type'   => 'eazypay',
                                            'transaction_id' => $res['Unique_Ref_Number'],
                                            'date'           => date('Y-m-d'),
                                            'status'         => '1',
                                            'note'           => json_encode( $json_array ) 
                                        );

                        $send_to = $student_detail->guardian_phone;
                        
                        $inserted_id = $this->studentfeemaster_model->fee_deposit($data, $send_to);

                        echo "<pre>";print_r( $inserted_id );
                        echo "<pre>";print_r( $data );
                        exit('TEST');
                        
                        $invoice_detail = json_decode($inserted_id);
                       
                        $array = array('invoice_id' => $invoice_detail->invoice_id, 'sub_invoice_id' => $invoice_detail->sub_invoice_id);
                       
                        // Inserting data into the online admission payment table
                        
                        $this->db->insert('online_admission_payment', $payment_detail);

                        $redirect_url = base_url('students/eazypay/index?payment-status=success');

                        redirect($redirect_url);

                    }else{

                        $payment_status = 'failed';

                        $redirect_url = base_url('students/eazypay/index?payment-status=failed');

                        redirect($redirect_url);
                    }

            } else {
                
                // The 'parameter_name' does not exist in $_REQUEST or is empty
            }

        //} catch (Exception $e) {
            
            //echo 'Error: ' . $e->getMessage();exit('T');
        //}
    }

}

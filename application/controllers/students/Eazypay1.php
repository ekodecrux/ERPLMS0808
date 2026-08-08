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

        $this->db2 = $this->load->database('db2', TRUE);
        $this->db3 = $this->load->database('db3', TRUE);
        $this->db = $this->db2;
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

        //$this->db->query("ALTER TABLE online_admission_payment ADD COLUMN admission_id TINYINT(4) NOT NULL DEFAULT 0");
        //echo "Column added successfully!";exit;

        #ini_set('display_errors', '1');
        #ini_set('display_startup_errors', '1');
        #error_reporting(E_ALL);

        $params = $this->session->userdata('payment_data');


        //try {

            //if (!empty($_REQUEST)) {
                
                $res = $_REQUEST;


                //echo "<pre>";print_r($_REQUEST);exit;

                //1729514717_109_414_1370_54_1028

                $reference_no = explode('_', $res['ReferenceNo']);

                $schoolid = end($reference_no);

                $student_id             = $reference_no[1];
                $student_session_id     = $reference_no[2];
                $student_fees_master_id = $reference_no[3];
                $fee_groups_feetype_id  = $reference_no[4];
                $school_id              = $reference_no[5];

                //$this->db2 = $this->load->database('db2', TRUE);
               

                $student_detail = $this->student_model->find_student($this->db2,$student_id);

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
                        'amount_fine'     =>  $res['Transaction_Amount'], //$params['fine_amount_balance'],
                        'description'     =>  "Paid though eazypay",
                        'collected_by'    =>  0,
                        'payment_mode'    =>  $res['Payment_Mode'],
                        'accepted'        =>  0,
                        'received_by'     =>  "",
                    );

                    //echo "<pre>";print_r( $res );exit('T');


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
                                            'admission_id'   => '0',
                                            'note'           => json_encode( $json_array ) 
                                        );

                        $send_to = $student_detail->guardian_phone ?? null;
                        
                        $inserted_id = $this->studentfeemaster_model->eazypay_fee_deposit($this->db2, $data, $send_to);
                        
                        $invoice_detail = json_decode($inserted_id);
                       
                        $array = array('invoice_id' => $invoice_detail->invoice_id, 'sub_invoice_id' => $invoice_detail->sub_invoice_id);
                       
                        // Inserting data into the online admission payment table
                        
                        $this->db2->insert('online_admission_payment', $payment_detail);

                        $redirect_url = base_url('students/eazypay/index?payment-status=success');

                        redirect($redirect_url);

                    }else{

                        $payment_status = 'failed';

                        $redirect_url = base_url('students/eazypay/index?payment-status=failed');

                        redirect($redirect_url);
                    }

            //} else {
                
                // The 'parameter_name' does not exist in $_REQUEST or is empty
            //}

        //} catch (Exception $e) {
            
            //echo 'Error: ' . $e->getMessage();exit('T');
        //}
    }

    public function decryptData($encryptedResponse, $merKey)
    {
        // Convert hex key to binary
        $binaryKey = hex2bin($merKey);

        if ($binaryKey === false) {
            return "Invalid hex key";
        }

        // Decode base64 data
        $decodedData = base64_decode($encryptedResponse, true);

        if ($decodedData === false) {
            return "Invalid base64 input";
        }

        // AES decryption (most Java implementations use AES/ECB/PKCS5Padding)
        $decryptedData = openssl_decrypt(
            $decodedData,
            'AES-256-ECB',
            $binaryKey,
            OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING
        );

        if ($decryptedData === false) {
            return "Decryption failed: " . openssl_error_string();
        }

        // Remove PKCS padding manually (optional)
        $pad = ord(substr($decryptedData, -1));
        if ($pad > 0 && $pad <= 16) {
            $decryptedData = substr($decryptedData, 0, -$pad);
        }

        return $decryptedData;
    }

    public function response() {

        $res = $_REQUEST;

        $merKey = '6bd279c42ebebb07f899b77fdab52b5c7a9f170c26ad24fd721e20fa65dcfd92';

        $result = $this->decryptData($res['data'],$merKey);

        $pay_data = json_decode($result);

        $additionalDetails = json_decode($pay_data->additionalDetails->userData);

        $reference_no = explode('_', $pay_data->orderDetails->orderId);

        # echo "<pre>";print_r($pay_data);
        
        $school_id              = $reference_no[1];
        $student_id             = $reference_no[3];
        $student_session_id     = $reference_no[4];
        $student_fees_master_id = $reference_no[5];
        $fee_groups_feetype_id  = $reference_no[6];

        #echo "<pre>";print_r($pay_data);exit;

        
        if($pay_data->result == "SUCCESS"){

            $student_detail = $this->student_model->find_student($this->db3,$student_id);

            $json_data = array(
                        'date'            =>  date('Y-m-d', $this->customlib->datetostrtotime(date('d/m/Y'))),
                        'amount'          =>  $pay_data->amountDetails->amount, //$res['Total_Amount'],
                        'amount_discount' =>  0,
                        'amount_fine'     =>  0,
                        'description'     =>  "Paid though vegapay",
                        'collected_by'    =>  0,
                        'payment_mode'    =>  'online',
                        'accepted'        =>  0,
                        'received_by'     =>  "",
                    );
            
            #print_r($json_data);exit;


            $data = array(
                            'student_fees_master_id' => $student_fees_master_id,
                            'fee_groups_feetype_id'  => $fee_groups_feetype_id,
                            'amount_detail'          => $json_data
                        );

            $payment_detail = array(
                                'admission_id'   => $student_detail->admission_no,
                                'paid_amount'    => $pay_data->amountDetails->amount,
                                'payment_mode'   => 'online',
                                'payment_type'   => 'vegapay',
                                'transaction_id' => $pay_data->transactionId,
                                'date'           => date('Y-m-d'),
                                'status'         => '1',
                                'admission_id'   => '0',
                                'note'           => json_encode( $json_array ) 
                            );

            $send_to = $student_detail->guardian_phone ?? null;

            #echo "<pre>";print_r($this->db3);
            #echo "<pre>";print_r($data);
            #exit;
            
            $inserted_id = $this->studentfeemaster_model->eazypay_fee_deposit($this->db3, $data, $send_to);
            
            $invoice_detail = json_decode($inserted_id);
           
            $array = array('invoice_id' => $invoice_detail->invoice_id, 'sub_invoice_id' => $invoice_detail->sub_invoice_id);
           
            // Inserting data into the online admission payment table
            
            $this->db3->insert('online_admission_payment', $payment_detail);

            $redirect_url = base_url('students/eazypay/index?payment-status=success');

            redirect($redirect_url);

        }else{

            $payment_status = 'failed';

            $redirect_url = base_url('students/eazypay/index?payment-status=failed');

            redirect($redirect_url);
        }
        
    }

    private function connect_school_db($school_id)
    {
        /*
        
        // Fetch school database details from main DB
        $school = $this->db->where('id', $school_id)->get('schools')->row();

        if (!$school) {
            show_error("Invalid school ID: " . $school_id);
        }

        // Prepare dynamic DB configuration
        $db_config = [
            'dsn'      => '',
            'hostname' => $school->db_host,
            'username' => $school->db_user,
            'password' => $school->db_pass,
            'database' => $school->db_name,
            'dbdriver' => 'mysqli',
            'dbprefix' => '',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production'),
            'cache_on' => FALSE,
            'cachedir' => '',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'swap_pre' => '',
            'encrypt'  => FALSE,
            'compress' => FALSE,
            'stricton' => FALSE,
            'failover' => [],
            'save_queries' => TRUE
        ];

        */

        if($school_id == '1028'){
            
            return $this->load->database($this->db2, TRUE);
        }

        if($school_id == '1043'){

            return $this->load->database($this->db3, TRUE);
        }

        // Return new dynamic connection
        
    }


}

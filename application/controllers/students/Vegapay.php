<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Vegapay extends CI_Controller
{
    public $api_config = "";
    public $setting = "";

    function __construct()
    {
        parent::__construct();
        $this->api_config = $this->paymentsetting_model->getActiveMethod();
        $this->setting = $this->setting_model->get();

        $this->db3 = $this->load->database('db3', TRUE);
        $this->db = $this->db3;

        $this->load->model('studentfeemaster_model');
        $this->load->model('student_model');

    }

    public function index()
    {
        $this->load->view('payment/index');
    }

    /**
     * Dynamically connect to the school database
     */
    private function connect_school_db($school_id)
    {
        return $this->load->database('db3', TRUE);
    }


    public function callback()
    {
        $res = $_REQUEST;
        $merKey = '6bd279c42ebebb07f899b77fdab52b5c7a9f170c26ad24fd721e20fa65dcfd92';
        $result = $this->decryptData($res['data'], $merKey);

        $pay_data = json_decode($result);
        $additionalDetails = json_decode($pay_data->additionalDetails->userData);

        $reference_no = explode('_', $pay_data->orderDetails->orderId);

        #echo "<pre>";print_r($pay_data);exit;

        $school_id              = $reference_no[1];
        $student_id             = $reference_no[3];
        $student_session_id     = $reference_no[4];
        $student_fees_master_id = $reference_no[5];
        $fee_groups_feetype_id  = $reference_no[6];

        // dynamically connect based on school_id
        // $db = $this->connect_school_db($school_id);

        if ($pay_data->result == "SUCCESS") {

            $student_detail = $this->student_model->find_student($this->db3, $student_id);

            $json_data = [
                'date'            => date('Y-m-d', $this->customlib->datetostrtotime(date('d/m/Y'))),
                'amount'          => $pay_data->amountDetails->originalAmount,
                'amount_discount' => 0,
                'amount_fine'     => 0,
                'description'     => "Paid through vegapay",
                'collected_by'    => 0,
                'payment_mode'    => 'online',
                'accepted'        => 0,
                'received_by'     => "",
            ];

            $data = [
                'student_fees_master_id' => $student_fees_master_id,
                'fee_groups_feetype_id'  => $fee_groups_feetype_id,
                'amount_detail'          => $json_data
            ];

            #echo "<pre>";print_r($db);exit;
            //added on 22/01/26
            // get admission number from gateway callback
$admission_no = $additionalDetails->admission_no ?? $student_detail->admission_no;

$payment_detail = [
    'admission_id'   => $admission_no,   // ✅ saved correctly
    'paid_amount'    => $pay_data->amountDetails->amount,
    'payment_mode'   => 'online',
    'payment_type'   => 'vegapay',
    'transaction_id' => $pay_data->transactionId,
    'date'           => date('Y-m-d'),
    'status'         => '1',
    'note'           => json_encode($pay_data)
];

            // $payment_detail = [
            //     'admission_id'   => $student_detail->admission_no,
            //     'paid_amount'    => $pay_data->amountDetails->amount,
            //     'payment_mode'   => 'online',
            //     'payment_type'   => 'vegapay',
            //     'transaction_id' => $pay_data->transactionId,
            //     'date'           => date('Y-m-d'),
            //     'status'         => '1',
            //     'admission_id'   => '0',
            //     'note'           => json_encode($pay_data)
            // ];
            //end

            $send_to = $student_detail->guardian_phone ?? null;

            $inserted_id = $this->studentfeemaster_model->eazypay_fee_deposit($this->db3, $data, $send_to);

            $this->db3->insert('online_admission_payment', $payment_detail);

            redirect(base_url('students/eazypay/index?payment-status=success'));
        } else {
            redirect(base_url('students/eazypay/index?payment-status=failed'));
        }
    }

    public function decryptData($encryptedResponse, $merKey)
    {
        $binaryKey = hex2bin($merKey);
        $decodedData = base64_decode($encryptedResponse, true);

        $decryptedData = openssl_decrypt(
            $decodedData,
            'AES-256-ECB',
            $binaryKey,
            OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING
        );

        $pad = ord(substr($decryptedData, -1));
        if ($pad > 0 && $pad <= 16) {
            $decryptedData = substr($decryptedData, 0, -$pad);
        }

        return $decryptedData;
    }
}

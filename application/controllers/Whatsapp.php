<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Whatsapp extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('sms_setting', 'can_view')) {
            
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Whatsapp Settings');
        $this->session->set_userdata('sub_menu', 'whatsapp/index');
        
        $data['title']           = 'Connect Whatsapp';
        $sms_result              = $this->smsconfig_model->get();
        $data['whatsapp_config'] = $sms_result;
        $data['wa_access_token'] = $sms_result[0]->wa_access_token;
        $data['instance_id']     = $this->create_instance();

        $data['qr_image'] = $this->generate_qr();

        $this->load->view('layout/header', $data);
        $this->load->view('whatsapp/indexList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function create_instance(){

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://www.fawhatsap.com/api/create_instance?access_token=653a309f948be',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Cookie: stackpost_session=hg94ni46uf8ops6p48vagsgle4t3oeo8'
            ),
        ));

        $response = curl_exec($curl);

        $json = json_decode($response);

        if ($json->status=="success") {
            
            $instance_id = $json->instance_id;
        
        } else {
            
            $instance_id = '';
        }
        
        curl_close($curl);

        return $instance_id;
    }

    public function generate_qr(){

        $instance_id = $this->create_instance(); //$this->input->post('instance_id');
        $access_token = '653a309f948be'; //$this->input->post('access_token');

        $url = 'https://www.fawhatsap.com/api/get_qrcode?instance_id='.$instance_id.'&access_token='.$access_token;
        
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Cookie: stackpost_session=13l99mt0qgbh0c61m1826v6jjper8ag4'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $json = json_decode($response);

        if($json->status=="success"){

            $qr_image = $json->base64;

        }else{

            $qr_image = "";
        }
        
        return $qr_image;

    }

}
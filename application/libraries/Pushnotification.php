<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Pushnotification {

    public $CI;

    public function __construct() {

        $this->CI = &get_instance();

        $this->CI->load->database();
    }

    public function send($tokens, $msg, $action = "") {        

        $notificationData = [
            'title' => $msg['title'],
            'body' => $msg['body'],
            'action' => $action,
            'sound' => 'mySound',
        ];

        $fcmNotification = [
            'to' => $tokens, //single token
            'collapseKey' => "{$tokens}",
            'data' => $notificationData,
        ];

        $headers = [
            'Authorization: key=' . $this->API_ACCESS_KEY,
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->fcmUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
        $result = curl_exec($ch);
        curl_close($ch);

        return true;
    }

    public function sendPushNotificationOld($tokens, $msg, $action = null, $API_ACCESS_KEY = null) {
        
        //$device_Token = 'eXuletFfTEq_LMtVtAxNXw:APA91bFDWuVI3Zzp9gvAUnfdY97UVnA9xg-hW8ZG9ZnCxhYInbYtI9lEOZjeF0zQ3VqYRePJb5yN4aSbaEF7ofnZjitJbu8SXe35p0F-9nEWKqRiw4i62kXTADg-SaoSL3EwjquqBnCZ';
        
        // Set headers
        $headers = [
            'Authorization: key=' . $API_ACCESS_KEY,
            'Content-Type: application/json',
        ];

        if(!empty($tokens)){

                // Notification payload
            $notificationData = [
                'to' => $tokens,
                'data' => [
                    'title'  => $msg['title'],
                    'body'   => $msg['body'],
                    'action' => $action,
                ],
                'notification' => [
                    'title' => $msg['title'],
                    'body'  => $msg['body'],
                ],
                
            ];

            // Convert payload to JSON
            $jsonPayload = json_encode($notificationData);

            // Initialize cURL session
            $ch = curl_init();

            // Set cURL options
            curl_setopt($ch, CURLOPT_URL, $this->fcmUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);

            // Execute cURL session and get the result
            $result = curl_exec($ch);

            //return $result;

            if ($result === false) {
                    
                $result_noti = 0;
                
            } else {
                    
                $result_noti = 1;
            }

            // Close cURL session
            curl_close($ch);

            // You can return or handle the result here as needed
            return $result_noti;

            // Handle the result as needed (e.g., log, error handling)
            // $result contains the response from FCM server

            // Redirect or display a success message to the user
        }
        return 0;

    }

    public function getSmsConfig() {
        
        // Select all fields from the sms_config table
        $this->CI->db->select('*')->from('sms_config');

        $query = $this->CI->db->get();

        return $query->row_array();
    }

    public function base64UrlEncode($data) {
        
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public function generateAccessToken(){

        $smsconfig = $this->getSmsConfig();

        // Read service account details from the JSON file
        $serviceAccountPath = base_url('backend/'.$smsconfig['firebase_json']);

        $authConfig = json_decode(file_get_contents($serviceAccountPath),true);

        // Extract the private key and ensure it is correctly formatted
        $privateKey = openssl_pkey_get_private($authConfig['private_key']);

        // Check if the private key was successfully extracted
        if ($privateKey === false) {
            die('Error: Unable to read private key. Check your service account JSON.');
        }

        // Create the JWT token header
        $header = json_encode([
            'typ' => 'JWT',
            'alg' => 'RS256'
        ]);

        // Define the token's issued at (iat) and expiration (exp) times
        $currentTime = time();
        $issuedAt    = $currentTime - 60; // Allow a deviation of 1 minute
        $expiresAt   = $currentTime + 3600; // Token is valid for 1 hour

        // Create the JWT token payload
        $payload = json_encode([
            "iss"   => $authConfig['client_email'],
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud"   => "https://oauth2.googleapis.com/token",
            "exp"   => $expiresAt,
            "iat"   => $issuedAt
        ]);

        // Encode the header and payload using base64 URL encoding
        $base64UrlHeader  = $this->base64UrlEncode($header);
        $base64UrlPayload = $this->base64UrlEncode($payload);

        // Create the signature hash
        openssl_sign("$base64UrlHeader.$base64UrlPayload", $signature, $privateKey, OPENSSL_ALGO_SHA256);

        // Encode the signature to Base64 URL string
        $base64UrlSignature = $this->base64UrlEncode($signature);

        // Create the JWT
        $jwt = "$base64UrlHeader.$base64UrlPayload.$base64UrlSignature";

        // Make the token request
        $options = [
            'http' => [
                'method'  => 'POST',
                'content' => http_build_query(['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt]),
                'header'  => "Content-Type: application/x-www-form-urlencoded"
            ]
        ];

        $context  = stream_context_create($options);
        $responseText = file_get_contents("https://oauth2.googleapis.com/token", false, $context);

        // Decode the response to get the access token
        $response = json_decode($responseText);

        $data['access_token'] = $response->access_token;
        $data['project_id']   = $authConfig['project_id'];

        return $data;

    }

    public function sendPushNotification($device_tokens, $msg, $action = null, $API_ACCESS_KEY = null) {

        $firebase = $this->generateAccessToken();

        $access_token = $firebase['access_token'];
        $project_id   = $firebase['project_id'];

        if(!empty($device_tokens) && !empty($project_id)){

            $notification = [
                'message' => [
                    'token' => $device_tokens,
                    'notification' => [
                        'title' => $msg['title'],
                        'body'  => $msg['body'],
                    ],
                ],
            ];

            $jsonPayload = json_encode($notification);

            $ch = curl_init();

            $fcm_url = "https://fcm.googleapis.com/v1/projects/".$project_id."/messages:send";

            curl_setopt($ch, CURLOPT_URL, $fcm_url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $access_token,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);

            $result = curl_exec($ch);

            if ($result === false) {
                    
                $result_noti = 0;
                
            } else {
                    
                $result_noti = 1;
            }

            curl_close($ch);

            return $result_noti;
        }

    }

    public function sendWhatsappMessage($data) {

        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://sms.ipathi.com/api/create-message',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array(
            'appkey'  => $data['instance_id'],
            'authkey' => $data['access_token'],
            'to'      => $data['number'],
            'message' => $data['message']
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        
        return $response;

    }
//added on 10/01/26
    public function sendMetaMessage($metadata)
{
    // Build message params dynamically
    $paramsArray = [];

    for ($i = 1; $i <= 6; $i++) {
        if (!empty($metadata['variable_'.$i])) {
            $paramsArray[] = $metadata['variable_'.$i];
        }
    }

    // Comma-separated params
    $params = !empty($paramsArray) ? implode(',', $paramsArray) : '';

    // Query string
   $message = !empty($metadata['temp_header'])
    ? $metadata['temp_header'] . ',' . $params
    : $params;

$query = http_build_query([
    'number'  => $metadata['mobileno'],
    'message' => $message
]);

$finalUrl = rtrim($metadata['url'], '/')
            . '?' . $query;

// print_r($finalUrl);exit;
    // CURL
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $finalUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    return $response;
}
//end

}

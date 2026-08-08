<?php
require APPPATH . '../vendor/autoload.php';
use Google\Client;

function send_fcm_notification($deviceToken, $title, $body)
{
    $serviceAccountPath = APPPATH . 'config/firebase_service_account.json';
    

    $client = new Client();
    $client->setAuthConfig($serviceAccountPath);
    $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

    $accessToken = $client->fetchAccessTokenWithAssertion();
    
    if (isset($accessToken['error'])) {
        return [
            'status' => false,
            'error' => $accessToken
            ];
    }
    
    $token = $accessToken['access_token'];
    
    // Get project ID from JSON
    $json = json_decode(file_get_contents($serviceAccountPath), true);
    $projectId = $json['project_id'];
    
    $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
    
    // echo $url;exit;

    $message = [
        "message" => [
            "token" => $deviceToken,
            "notification" => [
                "title" => $title,
                "body" => $body
            ]
        ]
    ];

    $headers = [
        "Authorization: Bearer " . $token,
        "Content-Type: application/json"
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    return [
        'status' => $httpCode == 200,
        'response' => json_decode($response, true)
    ];
}
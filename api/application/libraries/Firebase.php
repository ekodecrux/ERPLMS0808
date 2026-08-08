<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Firebase {
    
    private $config;
    protected $ci;
    
    public function __construct($config = array()) {
        $this->config = $config;
    }
    
    public function init($config = array()) {
        if (empty($config)) {
            $config = $this->config;
        }

        // Initialize Firebase with the provided configuration
        // You'll need to use the Firebase SDK or a third-party library here
    }

    public function sendPushNotification($registrationToken, $message) {
        // Send a push notification using Firebase Cloud Messaging
        // You'll need to use the Firebase SDK or a third-party library here
        
    }

    public function fetchDataFromFirebase($path) {
        
        $firebaseConfig = ['databaseURL' => 'https://ipathi-erp-app.firebaseio.com','apiKey' => '
AIzaSyD8sAIZLCNFjb134ns-WXD6eiCX02c_frk'];

        $serviceAccountKey = APPPATH . 'config/firebase_credentials.json';
        
        //$serviceAccountKeys = json_decode(file_get_contents($filePath), true);

        #print_r($serviceAccountKeys);exit('TTT'); 

        //$serviceAccountKey = '/path/to/serviceAccountKey.json'; // Path to your service account key JSON file

        // Prepare the URL to fetch data from Firebase Realtime Database
        
        $url = "{$firebaseConfig['databaseURL']}/$path.json?key={$firebaseConfig['apiKey']}";

        print_r($url);exit();

        // Set up the authorization header with the service account key
        
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . json_encode(file_get_contents($serviceAccountKey))
        ];

        // Make a GET request to Firebase
        
        $response = $this->ci->curl->simple_get($url, [], ['headers' => $headers]);

        echo "<pre>";print_r($response);exit();

        return json_decode($response, true); // Decode the JSON response
    }


    public function getFirebaseData($path) {
        // Load Firebase credentials from the JSON file downloaded earlier
        $serviceAccount = ServiceAccount::fromJsonFile('firebase_credentials.json');

        $firebase = (new Factory)
            ->withServiceAccount($serviceAccount)
            ->create();

        $database = $firebase->getDatabase();

        // Reference to your database node
        $reference = $database->getReference($path);

        $snapshot = $reference->getSnapshot();

        if ($snapshot->exists()) {
            return $snapshot->getValue(); // Retrieve the data
        } else {
            return null;
        }
    }

}

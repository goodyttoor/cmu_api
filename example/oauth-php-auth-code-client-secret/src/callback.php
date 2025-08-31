<?php
session_start();

// Load environment variables
$data = [
    'grant_type' => 'authorization_code',
    'client_id' => getenv('CLIENT_ID'),
    'client_secret' => getenv('CLIENT_SECRET'),
    'redirect_uri' => getenv('CALLBACK_URL'),
    'scope' => getenv('SCOPE'),
    'code' => $_GET['code']
];


//get acess token
$options = [
    CURLOPT_URL => getenv('TOKEN_URL'),
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($data),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/x-www-form-urlencoded'
    ],
];

$ch = curl_init();
curl_setopt_array($ch, $options);
$response = curl_exec($ch);
curl_close($ch);

if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
} else {            
    //$json = json_decode($response);
    $_SESSION['access_token'] = $response;
    header('location: profile.php');
}

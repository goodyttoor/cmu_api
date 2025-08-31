<?php
session_start();

echo "<h1>id token</h1>";
echo $_SESSION['nonce'];
echo "<hr>";
$id_token = $_POST['id_token'];
echo $id_token;
echo "<hr>";

// Decode the ID token without using php-jwt
list($header, $payload, $signature) = explode('.', $id_token);

// Base64 decode the header and payload
$decoded_header = json_decode(base64_decode($header), true);
$decoded_payload = json_decode(base64_decode($payload), true);

echo '<pre>';
echo "Header:\n";
print_r($decoded_header);
echo "\nPayload:\n";
print_r($decoded_payload);
echo '</pre>';
echo "<hr>";

//auth  code 
echo "<h1>auth code</h1>";
echo $_POST['code'];

// Load environment variables
$data = [
    'grant_type' => 'authorization_code',
    'client_id' => getenv('CLIENT_ID'),
    'client_secret' => getenv('CLIENT_SECRET'),
    'redirect_uri' => getenv('CALLBACK_URL'),
    'scope' => getenv('SCOPE'),
    'code' => $_POST['code']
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
    echo "<hr>";
    echo "<pre>";
    $responseArray = json_decode($response, true); // Convert JSON string to array
    print_r($responseArray); // Print the array
    echo "</pre>";
    $_SESSION['access_token'] = $response;
    //header('location: profile.php');
    echo "<a href=\"profile.php\" target=\"_blank\" >Profile</a>";
}